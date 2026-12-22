<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\CattelSupplier;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\Property;
use App\Models\PurchaseBill;
use App\Models\PurchaseBillPayment;
use App\Models\PurchaseBillPaymentDetails;
use App\Models\PurchaseMrr;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class PurchaseBillController extends Controller
{
    public function index()
    {
        // $data['main_menu']              = 'purchase_management';
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'purchase_bill_list';
        return view('purchase_bill.index', $data);
    }

    public function bill_payment(Request $request)
    {
        $data['main_menu']  = 'purchase_management';
        $data['child_menu'] = 'bill_payment';

        $data['suppliers'] = CattelSupplier::where(['status' => 1])->get();
        $data['fund_data'] = Fund::where(['status' => 1])->get();
        $data['banks']     = Bank::get();
        $data['accounts']  = BankAccount::where('company_id', session()->get('company_id'))->get();

        $bill_data = null;

        if ($request->filter_supplier_id) {
            $bill_data = PurchaseMrr::where('supplier_id', $request->filter_supplier_id)
                ->where('due_amount', '>', 0)
                ->orderBy('id', 'asc')
                ->paginate(20);

            $bill_data->appends(['supplier_id' => $request->filter_supplier_id]);
        }

        $data['bill_data'] = $bill_data;

        return view('purchase_bill.bill_payment', $data);
    }

    public function bill_payment_store(Request $request)
    {
        $request->validate([
            'supplier_id'    => 'required',
            'payment'        => 'required|array',
            'fund_id'        => 'required',
            'date'           => 'required|date',
            'payment_amount' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $isSuperAdmin = auth()->user()->role == 'SuperAdmin';

            // 1) Je bill gulor jonno taka dewa hoise sheigulo ber kori
            $lines = [];
            foreach ($request->payment as $paymentData) {

                $amount = round((float) ($paymentData['new_paid_amount'] ?? 0), 2);
                if ($amount > 0) {
                    $lines[] = [
                        'mrr_id' => $paymentData['bill_id'],
                        'amount' => $amount,
                    ];
                }
            }

            if (empty($lines)) {
                DB::rollBack();
                return redirect()->back()->with('warning', 'কোনো বিলের জন্য পরিশোধের পরিমান পাওয়া যায়নি।');
            }

            $totalPaid = array_sum(array_column($lines, 'amount'));

            // 2) Ekta main payment record (total amount shoho)
            $latestPayment = PurchaseBillPayment::lockForUpdate()->latest('id')->first();
            $ref_no = $latestPayment
                ? 'PP-' . str_pad($latestPayment->id + 1, 4, '0', STR_PAD_LEFT)
                : 'PP-0001';

            $attachment = null;
            if ($request->attachment != null) {
                $newImageName = time() . '_purchase_bill_payment.' . $request->attachment->extension();
                $request->attachment->move(public_path('purchase_bill_payment/attachment'), $newImageName);
                $attachment = $newImageName;
            }

            $payment = PurchaseBillPayment::create([
                'qunick_no'   => $ref_no,
                'supplier_id' => $request->supplier_id,
                'fund_id'     => $request->fund_id,
                'bank_id'     => $request->bank_id ?? null,
                'account_id'  => $request->account_id ?? null,
                'check_no'    => $request->check_no ?? null,
                'amount'      => $totalPaid,
                'date'        => $request->date,
                'attachment'  =>  $attachment,
                'status'      => $isSuperAdmin ? 1 : 0,
                'created_by'  => auth()->user()->id,
            ]);

            // 3) Protita bill er jonno details + MRR update
            foreach ($lines as $line) {

                $purchaseMrr = PurchaseMrr::where('id', $line['mrr_id'])
                    ->where('supplier_id', $request->supplier_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Due er beshi payment hote dibo na
                if ($line['amount'] > $purchaseMrr->due_amount) {
                    throw new \Exception("Bill {$purchaseMrr->qunick_no} এর বকেয়ার চেয়ে বেশি পরিশোধ করা যাবে না।");
                }

                PurchaseBillPaymentDetails::create([
                    'payment_id' => $payment->id,
                    'mrr_id'     => $purchaseMrr->id,
                    'amount'     => $line['amount'],
                ]);

                $purchaseMrr->paid_amount += $line['amount'];
                $purchaseMrr->due_amount  -= $line['amount'];

                // 1 = full paid, 2 = partial, 0 = unpaid
                if ($purchaseMrr->due_amount <= 0) {
                    $purchaseMrr->status = 1;
                } elseif ($purchaseMrr->paid_amount > 0) {
                    $purchaseMrr->status = 2;
                } else {
                    $purchaseMrr->status = 0;
                }

                $purchaseMrr->save();
            }

            DB::commit();

            return redirect()->route('purchase.mrr.index')->with('status', 'Bill Payment Added Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('warning', 'Data Not Inserted: ' . $e->getMessage());
        }
    }
    // public function bill_payment_store(Request $request)
    // {

    //     try {
    //         DB::beginTransaction(); // Transaction শুরু



    //         $payment_amount = $request->payment_amount;
    //         foreach ($request->payment as $billId => $paymentData) {

    //             // dd($request->payment);
    //             $paidAmount = $paymentData['new_paid_amount'] ?? 0;
    //             $latestPayment = PurchaseBillPayment::latest()->first();

    //             $ref_no = $latestPayment
    //                 ? 'PP-' . str_pad($latestPayment->id + 1, 4, '0', STR_PAD_LEFT)
    //                 : 'PP-0001';
    //             // dd($paidAmount);
    //             PurchaseBillPayment::create([
    //                 'qunick_no'         => $ref_no,
    //                 'bill_id'           => $paymentData['bill_id'],
    //                 'fund_id'           => $request->fund_id,
    //                 'bank_id'           => $request->bank_id ?? null,
    //                 'account_id'        => $request->account_id ?? null,
    //                 'check_no'          => $request->check_no ?? null,
    //                 'amount'            => $paidAmount,
    //                 'date'              => $request->date,
    //                 'status'      =>  1,
    //                 'created_by'  =>  auth()->user()->id,

    //             ]);

    //             $purchaseBill = PurchaseBill::find($paymentData['bill_id']);
    //             $purchaseBill->paid_amount += $paidAmount;
    //             $purchaseBill->due_amount  -= $paidAmount;
    //             $purchaseBill->update();
    //         }





    //         $bankAccount = BankAccount::where('id', $request->account_id ?? null)->first();
    //         if ($bankAccount) {
    //             $bankAccount->current_balance -= (float) $payment_amount;
    //             $bankAccount->update();
    //             $bank_fund = FundCurrentBalance::where(['fund_id' => $request->fund_id, 'status' => 1])->where('bank_id', $request->bank_id)->first();
    //             if ($bank_fund) {
    //                 $bank_fund->amount -= $payment_amount;
    //                 $bank_fund->updated_by = auth()->user()->id;
    //                 $bank_fund->update();
    //             }
    //         } else {
    //             $fund = FundCurrentBalance::where(['fund_id' => $request->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();

    //             if ($fund != null) {
    //                 $fund->amount -= $payment_amount;
    //                 $fund->updated_by = auth()->user()->id;
    //                 // dd($fund);
    //                 $fund->update();
    //             }
    //         }

    //         DB::commit(); // সব ঠিকঠাক হলে commit হবে
    //         $msg = "Bill Added Successfully.";
    //         return redirect()->route('purchase-bill.index')->with('status', $msg);
    //     } catch (\Exception $e) {

    //         DB::rollBack(); // Error হলে আগের মতো rollback
    //         $msg = "Data Not Inserted" . $e;
    //         $request->session()->flash('warning', $msg);
    //         return redirect()->back();
    //     }
    // }
    // public function bill_payment(Request $request)
    // {
    //     $data['main_menu']              = 'purchase_management';
    //     $data['child_menu']             = 'bill_payment';

    //     $data['suppliers']  = CattelSupplier::where(['status' => 1])->get();
    //     $data['fund_data']  = Fund::where(['status' => 1])->get();
    //     $data['banks']      = Bank::get();
    //     $data['accounts']  = BankAccount::where('company_id', session()->get('company_id'))->get();


    //     $bill_data = null;








    //     if ($request->filter_supplier_id) {

    //         $bill_data        = PurchaseBill::where('supplier_id', $request->filter_supplier_id)->where('due_amount', '>', 0)->orderBy('id', 'asc');

    //         $where = array();
    //         if ($request->filter_supplier_id) {
    //             $where['supplier_id'] = $request->filter_supplier_id;
    //             $bill_data = $bill_data->where('supplier_id', '=', $request->filter_supplier_id);
    //         }

    //         $bill_data = $bill_data->orderBy('id', 'desc')->paginate(20);
    //         $bill_data->appends($where);
    //     }

    //     $data['bill_data'] = $bill_data;


    //     return view('purchase_bill.bill_payment', $data);
    // }


    public function details($id)
    {

        $data = PurchaseBill::with('supplier', 'purchaseOrder', 'payment')->findOrFail($id);

        return view('purchase_bill.show', compact('data'));
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseBill::with('supplier')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->addColumn('po_no', function ($row) {
                    return $row->purchaseOrder ? $row->purchaseOrder->qunick_no : '';
                })
                ->addColumn('supplier', function ($row) {
                    return $row->supplier ? $row->supplier->name : '';
                })
                ->editColumn('status', function ($row) {

                    if ($row->due_amount == 0) {
                        return '<span class="badge bg-success">Fully Paid</span>';
                    } elseif ($row->paid_amount > 0 && $row->due_amount > 0) {
                        return '<span class="badge bg-warning text-dark">Partially Paid</span>';
                    } else {
                        return '<span class="badge bg-danger">Unpaid</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $printUrl = route('purchase-bill.print', $row->id);

                    $printBtn = '<a href="' . $printUrl . '"
                        target="_blank"
                        class="btn btn-sm btn-primary mr-2 rounded">
                        <i class="fa fa-print"></i>
                    </a>';
                    $showBtn = '<button data-id="' . $row->id . '" class="show btn btn-sm  btn-success mr-2 rounded" ><i class="fa fa-eye"></i></button>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $showBtn . $printBtn .
                        '</div>';
                })

                ->rawColumns(['action', 'status', 'supplier', 'po_no'])
                ->make(true);
        }
    }

    public function print($id)
    {

        $data = PurchaseBill::with('payment', 'purchaseOrder', 'supplier')->findOrFail($id);

        return view('purchase_bill.print', compact('data'));
    }
}
