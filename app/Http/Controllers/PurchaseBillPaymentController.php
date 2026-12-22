<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\FundCurrentBalance;
use App\Models\PurchaseBillPayment;
use App\Models\PurchaseMrr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class PurchaseBillPaymentController extends Controller
{
    // Payment er sathe sob relation ek jaygay
    private function paymentWith(): array
    {
        return [
            'supplier',
            'fund',
            'bank',
            'account',
            'details.mrr.supplier',
            'details.mrr.purchaseOrder',
        ];
    }

    public function index()
    {
        $data['main_menu']  = 'inventory_management';
        $data['child_menu'] = 'purchase_bill_payment_list';
        return view('cow_farm.purchase_bill_payment.index', $data);
    }


    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = PurchaseBillPayment::with(['supplier', 'details.mrr.supplier'])
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addColumn('attachment', function ($row) {
                    if (empty($row->attachment)) {
                        return "<span class='text-muted'>-</span>";
                    }

                    $url = asset('purchase_bill_payment/attachment/' . $row->attachment);
                    $ext = strtolower(pathinfo($row->attachment, PATHINFO_EXTENSION));
                    // Image হলে thumbnail, অন্যথায় (pdf ইত্যাদি) icon
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        return '<a href="' . $url . '" target="_blank">
                                    <img src="' . $url . '" alt="attachment"
                                        style="width:40px;height:40px;object-fit:cover;border-radius:4px;border:1px solid #ddd;">
                                </a>';
                    }

                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-info rounded">
                                <i class="fa fa-paperclip"></i> দেখুন
                            </a>';
                })
                ->addColumn('supplier_name', function ($row) {
                    // Age payment er supplier_id, na thakle prothom MRR er supplier
                    return $row->supplier?->name
                        ?? $row->details->first()?->mrr?->supplier?->name
                        ?? '';
                })
                ->editColumn('date', function ($row) {
                    return $row->date ? \Carbon\Carbon::parse($row->date)->format('d M Y') : '';
                })
                ->editColumn('amount', function ($row) {
                    return number_format((float) $row->amount, 2) . ' Tk.';
                })
                ->addColumn('action', function ($row) {
                    $printUrl = route('purchase.bill.payment.print', $row->id);

                    $detailsBtn = '<button
                        data-id="' . $row->id . '"
                        class="show-payment btn btn-sm btn-success mr-2 rounded">
                        <i class="fa fa-eye"></i>
                    </button>';

                    $printBtn = '<a href="' . $printUrl . '"
                        target="_blank"
                        class="btn btn-sm btn-primary mr-2 rounded">
                        <i class="fa fa-print"></i>
                    </a>';

                    return '<div class="d-flex align-items-center justify-content-center">'
                        . $detailsBtn . $printBtn .
                        '</div>';
                })
                ->addColumn('status_label', function ($row) {
                    // 0 = Pending, 1 = Approved, 2 = Rejected
                    if ($row->status == 1) {
                        return '<span class="text-success fw-bold">Approved</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="text-danger fw-bold">Rejected</span>';
                    }

                    // SuperAdmin na hole Pending sudhu text, click kora jabe na
                    if (auth()->user()->role != 'SuperAdmin') {
                        return '<span class="text-warning fw-bold">Pending</span>';
                    }

                    // SuperAdmin: click korle modal open hobe
                    return '<a href="javascript:void(0)"
                        data-id="' . $row->id . '"
                        class="show-payment text-warning fw-bold"
                        style="cursor:pointer;">Pending</a>';
                })
                ->rawColumns(['action', 'attachment', 'status_label'])
                ->make(true);
        }
    }
    // Modal e load hobe
    public function show($id)
    {
        $payment = PurchaseBillPayment::with($this->paymentWith())->findOrFail($id);

        return view('cow_farm.purchase_bill_payment.show', compact('payment'));
    }

    public function print($id)
    {
        $payment = PurchaseBillPayment::with($this->paymentWith())->findOrFail($id);

        return view('cow_farm.purchase_bill_payment.print', compact('payment'));
    }

    // Approve (1) / Reject (2)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:1,2',
        ]);

        if (auth()->user()->role != 'SuperAdmin') {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to do this.',
            ], 403);
        }

        try {
            DB::beginTransaction();

            $payment = PurchaseBillPayment::where('id', $id)->lockForUpdate()->firstOrFail();

            // Sudhu pending payment e action hobe
            if ($payment->status != 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'This payment is already processed.',
                ], 422);
            }

            $newStatus = (int) $request->status;

            // ---------- Reject hole sob ulte dite hobe ----------
            if ($newStatus == 2) {

                // 1) Proti MRR er paid / due ferot (details table onujayi)
                foreach ($payment->details as $detail) {
                    $mrr = PurchaseMrr::lockForUpdate()->find($detail->mrr_id);
                    if (!$mrr) {
                        continue;
                    }

                    $detailAmount = (float) $detail->amount;

                    $mrr->paid_amount = (float) $mrr->paid_amount - $detailAmount;
                    $mrr->due_amount  = (float) $mrr->due_amount + $detailAmount;

                    if ($mrr->paid_amount <= 0) {
                        $mrr->paid_amount = 0;
                        $mrr->status = 0;       // unpaid
                    } elseif ($mrr->due_amount <= 0) {
                        $mrr->status = 1;       // full paid
                    } else {
                        $mrr->status = 2;       // partial
                    }

                    $mrr->updated_by = auth()->user()->id;
                    $mrr->update();
                }
            }

            $payment->status     = $newStatus;
            $payment->updated_by = auth()->user()->id;
            $payment->update();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $newStatus == 1 ? 'Payment approved successfully.' : 'Payment rejected successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! ' . $e->getMessage(),
            ], 500);
        }
    }
}
