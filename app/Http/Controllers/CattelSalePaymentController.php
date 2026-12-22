<?php

namespace App\Http\Controllers;

use App\Models\CattelSale;
use App\Models\CattelSalePayment;
use App\Models\CustomerType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class CattelSalePaymentController extends Controller
{
    private function paymentWith(): array
    {
        return [
            'customer',
            'details.sale',
        ];
    }

    public function index()
    {
        $data['main_menu']  = 'cattel_management';
        $data['child_menu'] = 'cattel_sale_payment_list';
        return view('cow_farm.cattel_sale_payment.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = CattelSalePayment::with(['customer', 'details.sale'])
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addColumn('customer_name', function ($row) {
                    return $row->customer?->name ?? '';
                })
                ->addColumn('type_label', function ($row) {
                    return $row->is_advance == 1
                        ? '<span class="badge bg-info">অগ্রিম</span>'
                        : '<span class="badge bg-primary">বকেয়া আদায়</span>';
                })
                ->addColumn('sale_nos', function ($row) {
                    return $row->details
                        ->map(fn($d) => $d->sale?->qunick_no)
                        ->filter()
                        ->implode(', ');
                })
                ->addColumn('attachment', function ($row) {
                    if (empty($row->attachment)) {
                        return "<span class='text-muted'>-</span>";
                    }

                    $url = asset('sale_bill_payment/attachment/' . $row->attachment);
                    $ext = strtolower(pathinfo($row->attachment, PATHINFO_EXTENSION));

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
                ->editColumn('date', function ($row) {
                    return $row->date ? \Carbon\Carbon::parse($row->date)->format('d M Y') : '';
                })
                ->editColumn('amount', function ($row) {
                    return number_format((float) $row->amount, 2) . ' Tk.';
                })
                ->addColumn('action', function ($row) {
                    $printUrl = route('cattel.sale.payment.print', $row->id);

                    $detailsBtn = '<button data-id="' . $row->id . '"
                        class="show-payment btn btn-sm btn-success mr-2 rounded">
                        <i class="fa fa-eye"></i>
                    </button>';

                    $printBtn = '<a href="' . $printUrl . '" target="_blank"
                        class="btn btn-sm btn-primary mr-2 rounded">
                        <i class="fa fa-print"></i>
                    </a>';

                    return '<div class="d-flex align-items-center justify-content-center">'
                        . $detailsBtn . $printBtn . '</div>';
                })
                ->addColumn('status_label', function ($row) {
                    // 0 = Pending, 1 = Approved, 2 = Rejected
                    if ($row->status == 1) {
                        return '<span class="text-success fw-bold">Approved</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="text-danger fw-bold">Rejected</span>';
                    }

                    if (auth()->user()->role != 'SuperAdmin') {
                        return '<span class="text-warning fw-bold">Pending</span>';
                    }

                    return '<a href="javascript:void(0)" data-id="' . $row->id . '"
                        class="show-payment text-warning fw-bold"
                        style="cursor:pointer;">Pending</a>';
                })
                ->rawColumns(['action', 'attachment', 'status_label', 'type_label'])
                ->make(true);
        }
    }

    public function show($id)
    {
        $payment = CattelSalePayment::with($this->paymentWith())->findOrFail($id);

        return view('cow_farm.cattel_sale_payment.show', compact('payment'));
    }

    public function print($id)
    {
        $payment = CattelSalePayment::with($this->paymentWith())->findOrFail($id);

        return view('cow_farm.cattel_sale_payment.print', compact('payment'));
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

            $payment = CattelSalePayment::where('id', $id)->lockForUpdate()->firstOrFail();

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
                $totalReturn = 0;

                foreach ($payment->details as $detail) {
                    $sale = CattelSale::lockForUpdate()->find($detail->cattel_sale_id);
                    if (!$sale) {
                        continue;
                    }

                    $detailAmount = (float) $detail->amount;

                    $sale->paid_amount = max(0, round((float) $sale->paid_amount - $detailAmount, 2));
                    $sale->due_amount  = round((float) $sale->due_amount + $detailAmount, 2);
                    $sale->updated_by  = auth()->user()->id;
                    $sale->save();

                    $totalReturn += $detailAmount;
                }

                // Customer er total due abar barano (payment e komano hoyechilo)
                if ($totalReturn > 0) {
                    CustomerType::where('id', $payment->customer_id)->increment('due_amount', $totalReturn);
                }
            }

            $payment->status = $newStatus;
            $payment->save();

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
