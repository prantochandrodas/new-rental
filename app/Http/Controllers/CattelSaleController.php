<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Cattel;
use App\Models\CattelSale;
use App\Models\CattelSaleDetail;
use App\Models\CattelSalePayment;
use App\Models\CattelSalePaymentDetail;
use App\Models\CustomerType;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class CattelSaleController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'cattel_management';
        $data['child_menu']             = 'cattel_sale';
        $data['cattels']                = Cattel::where('status', 1)->get();
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['accounts']               = BankAccount::all();
        $data['banks']                  = Bank::get();
        return view('cattel_sale.index', $data);
    }
    public function create()
    {
        $data['main_menu']      = 'cattel_management';
        $data['child_menu']     = 'cattel_sale_create';
        $data['cattels']        = Cattel::where('status', 1)->where('booked_status', null)->get();
        $data['fund_data']      = Fund::where(['status' => 1])->get();
        $data['customers']      = CustomerType::where('distribution_party_id', 100)->get();

        // tomar project e superadmin check jevabe hoy sevabe likho, jemon:
        $data['is_super_admin'] = auth()->user()->role == 'SuperAdmin';
        // ba: auth()->user()->role_id == 1

        return view('cattel_sale.create', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = CattelSale::with('paymentDetails.payment')->orderBy('id', 'desc');

            return DataTables::of($data)
                ->addColumn('advance_receipt', function ($row) {
                    // Ekta sale er advance payment ekbar e create hoy, tai shudhu prothom approved advance payment ta nibo
                    $advanceDetail = $row->paymentDetails->first(function ($d) {
                        return $d->payment
                            && $d->payment->is_advance == 1
                            && $d->payment->status != 2;
                    });

                    if (!$advanceDetail) {
                        return '';
                    }

                    $url = route('cattel-sale.advance-receipt', $advanceDetail->payment->id);

                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-primary" title="অগ্রিম রিসিট প্রিন্ট">
                            <i class="fas fa-print"></i>
                        </a>';
                })
                ->addColumn('payment_status', function ($row) {
                    $total = (float) $row->total_amount;
                    $paid  = (float) $row->paid_amount;

                    if ($total > 0 && $paid >= $total) {
                        return '<span class="badge bg-success">Paid</span>';
                    } elseif ($paid > 0) {
                        return '<span class="badge bg-info">Partial Paid</span>';
                    }
                    return '<span class="badge bg-secondary">Unpaid</span>';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="badge bg-warning text-dark">Pending</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="badge bg-success">Confirmed</span>';
                    } elseif ($row->status == 3) {
                        return '<span class="badge bg-danger">Rejected</span>';
                    }
                    return '';
                })
                ->addColumn('action', function ($row) {
                    $isSuperAdmin = auth()->user()->role == 'SuperAdmin';
                    $invoiceUrl   = route('cattel.sale.invoice', $row->id);

                    $btn = '<a href="' . $invoiceUrl . '" target="_blank" class="btn btn-sm btn-primary mr-1">
                            <i class="fas fa-print"></i></a>';

                    if ($isSuperAdmin && $row->status == 1) {
                        $btn .= '<button data-id="' . $row->id . '" class="confirm-sale btn btn-sm btn-success mr-1">
                                <i class="fas fa-check"></i> Confirm Sale</button>';
                        $btn .= '<button data-id="' . $row->id . '" class="reject-sale btn btn-sm btn-danger">
                                <i class="fas fa-times"></i> Reject Sale</button>';
                    }

                    return '<div class="d-flex align-items-center justify-content-center">' . $btn . '</div>';
                })
                // Sob page er total (callback e kono argument ashe na, tai $data use diye nilam)
                ->with('totals', function () use ($data) {
                    $t = (clone $data)->reorder()
                        ->selectRaw('COALESCE(SUM(total_amount),0) as total_amount,
                                 COALESCE(SUM(paid_amount),0)  as paid_amount,
                                 COALESCE(SUM(due_amount),0)   as due_amount')
                        ->first();

                    return [
                        'total_amount' => (float) $t->total_amount,
                        'paid_amount'  => (float) $t->paid_amount,
                        'due_amount'   => (float) $t->due_amount,
                    ];
                })
                ->rawColumns(['advance_receipt', 'payment_status', 'status', 'action'])
                ->make(true);
        }
    }
    public function confirmSale($id)
    {
        try {
            DB::beginTransaction();

            $sale = CattelSale::lockForUpdate()->findOrFail($id);

            if ($sale->status != 1) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'এই বিক্রয় আগেই প্রসেস করা হয়েছে'], 422);
            }

            // 1. Cattel status 3 (sold), booked_status null
            $cattelIds = CattelSaleDetail::where('cattel_sale_id', $sale->id)->pluck('cattel_id');
            Cattel::whereIn('id', $cattelIds)->update([
                'status'        => 3,
                'booked_status' => null,
            ]);

            // 2. Sale confirm
            $sale->update([
                'status'            => 2,
                'sale_confirm_date' => now(),
                'sale_confirm_by'   => auth()->user()->id,
                'updated_by'        => auth()->user()->id,
            ]);



            DB::commit();
            return response()->json(['success' => true, 'message' => 'বিক্রয় কনফার্ম করা হয়েছে']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function rejectSale(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $sale = CattelSale::lockForUpdate()->findOrFail($id);

            if ($sale->status != 1) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'এই বিক্রয় আগেই প্রসেস করা হয়েছে'], 422);
            }

            // 1. Cattel abar free (status 1 e-i ache, shudhu booked_status null)
            $cattelIds = CattelSaleDetail::where('cattel_sale_id', $sale->id)->pluck('cattel_id');
            Cattel::whereIn('id', $cattelIds)->update(['booked_status' => null]);

            // 2. cattel_sale_payment_details theke payment khuje status 2 (reject)
            $paymentIds = CattelSalePaymentDetail::where('cattel_sale_id', $sale->id)
                ->pluck('cattel_sale_payment_id');


            CattelSalePayment::whereIn('id', $paymentIds)->update(['status' => 2]);

            // 3. Customer due ferot (store e increment hoyechilo)
            if ($sale->due_amount > 0) {
                CustomerType::where('id', $sale->customer_id)->decrement('due_amount', $sale->due_amount);
            }

            // 4. Sale reject
            $sale->update([
                'status'             => 3,
                'sale_reject_date'   => now(),
                'sale_reject_by'     => auth()->user()->id,
                'sale_reject_reason' => $request->reason,
                'updated_by'         => auth()->user()->id,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'বিক্রয় বাতিল করা হয়েছে']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function advanceReceipt($id)
    {
        $payment = CattelSalePayment::with([
            'customer',
            'details.sale.details.cattel',
        ])->where('is_advance', 1)->findOrFail($id);

        $detail = $payment->details->first();
        abort_if(!$detail || !$detail->sale, 404);

        $sale = $detail->sale;

        return view('cattel_sale.advance_receipt', compact('payment', 'sale'));
    }
    public function invoicePrint($id)
    {
        $sale = CattelSale::with([
            'customer',
            'details.cattel',
            'paymentDetails.payment',
        ])->findOrFail($id);

        return view('cattel_sale.invoice', compact('sale'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'customer_id'       => 'required|exists:customer_types,id',
            'date'              => 'required|date',
            'cattel_id'         => 'required|array|min:1',
            'cattel_id.*'       => 'required|distinct|exists:cattels,id',
            'price'             => 'required|array',
            'price.*'           => 'required|numeric|gt:0',
            'advance_amount'    => 'nullable|numeric|min:0',
            'fund_id'           => 'required_with:advance_amount|nullable|exists:funds,id',
            'payment_date'      => 'nullable|date',
            'bank_name'         => 'nullable|string|max:255',
            'account_no'        => 'nullable|string|max:255',
            'cheque_no'         => 'nullable|string|max:255',
            'cheque_issue_date' => 'nullable|date',
        ]);
        if (count($request->cattel_id) !== count($request->price)) {
            return back()->withInput()->withErrors(['price' => 'গবাদি পশু ও মূল্য মিলছে না']);
        }

        try {
            DB::beginTransaction();

            // ---------- 1. Cattel gulo ekhono available kina (lock kore) ----------
            $cattelIds = $request->cattel_id;
            $cattels   = Cattel::whereIn('id', $cattelIds)->where('status', 1)->lockForUpdate()->get();

            if ($cattels->count() !== count($cattelIds)) {
                DB::rollBack();
                return back()->withInput()->withErrors(['cattel_id' => 'নির্বাচিত কিছু গবাদি পশু আর বিক্রয়ের জন্য উপলব্ধ নেই']);
            }

            // ---------- 2. Total server side e hishab (hidden field trust kora hobe na) ----------
            $totalAmount   = 0;
            $totalQuantity = count($cattelIds);
            foreach ($request->price as $p) {
                $totalAmount += (float) $p;
            }


            $advance = (float) ($request->advance_amount ?? 0);

            if ($advance > $totalAmount) {
                DB::rollBack();
                return back()->withInput()->withErrors(['advance_amount' => 'অগ্রিম পরিমাণ মোট বিক্রয় মূল্যের চেয়ে বেশি হতে পারবে না']);
            }

            $dueAmount = $totalAmount - $advance;

            // ---------- 3. Sale number ----------
            $lastId     = CattelSale::lockForUpdate()->max('id');
            $nextNumber = ((int) $lastId) + 1;
            $saleNo     =  date('Y') . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $isSuperAdmin = auth()->user()->role == 'SuperAdmin';
            // ---------- 4. cattel_sales ----------
            $sale = CattelSale::create([
                'qunick_no'      => $saleNo,
                'customer_id'    => $request->customer_id,
                'date'           => $request->date,
                'total_quantity' => $totalQuantity,
                'total_amount'   => $totalAmount,
                'paid_amount'    => $advance,
                'due_amount'     => $dueAmount,
                'advance_amount' => $advance,
                'status'         => 1,
                'created_by'     => auth()->user()->id,
            ]);

            // ---------- 5. cattel_sale_details + cattel status update ----------
            foreach ($cattelIds as $i => $cattelId) {
                CattelSaleDetail::create([
                    'cattel_sale_id' => $sale->id,
                    'cattel_id'      => $cattelId,
                    'price'          => $request->price[$i],
                ]);
            }

            Cattel::whereIn('id', $cattelIds)->update(['booked_status' => 1]); // 3 = sold

            // ---------- 6. Advance payment (shudhu advance dile) ----------
            if ($advance > 0) {

                // payment date: superadmin na hole always ajker date
                $paymentDate = auth()->user()->role == 'SuperAdmin'
                    ? ($request->payment_date ?? date('Y-m-d'))
                    : date('Y-m-d');

                $fund   = Fund::find($request->fund_id);
                $isBank = $request->fund_id == 1; // 1 = Bank

                $payment = CattelSalePayment::create([
                    'fund_id'           => $request->fund_id,
                    'customer_id'       => $request->customer_id,
                    'payment_type'      => $fund ? $fund->name : null,
                    'bank_name'         => $isBank ? $request->bank_name : null,
                    'account_no'        => $isBank ? $request->account_no : null,
                    'cheque_no'         => $isBank ? $request->cheque_no : null,
                    'cheque_issue_date' => $isBank ? $request->cheque_issue_date : null,
                    'date'              => $paymentDate,
                    'amount'            => $advance,
                    'status'            =>  $isSuperAdmin ? 1 : 0,
                    'is_advance'        => 1,
                ]);

                $payment->receipt_no =  date('Y') . str_pad($payment->id, 4, '0', STR_PAD_LEFT);
                $payment->save();

                CattelSalePaymentDetail::create([
                    'cattel_sale_id'         => $sale->id,
                    'cattel_sale_payment_id' => $payment->id,
                    'amount'                 => $advance,
                ]);
            }

            // ---------- 7. Customer due update ----------
            if ($dueAmount > 0) {
                CustomerType::where('id', $request->customer_id)->increment('due_amount', $dueAmount);
            }

            DB::commit();

            return redirect()
                ->route('cattel-sale.index', ['added-successfully' => 'বিক্রয় সফলভাবে সম্পন্ন হয়েছে']);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'কিছু ভুল হয়েছে: ' . $e->getMessage()]);
        }
    }

    public function sale_payment(Request $request)
    {
        $data['main_menu']  = 'cattel_management';
        $data['child_menu'] = 'cattel_sale_payment';

        $data['customers'] = CustomerType::where('distribution_party_id', 100)->get();
        $data['fund_data'] = Fund::where(['status' => 1])->get();

        $sale_data = null;

        if ($request->filter_customer_id) {
            // paginate na, karon FIFO allocation shob due sale er upor hoy
            $sale_data = CattelSale::where('customer_id', $request->filter_customer_id)
                ->where('status', 2)            // confirmed sale
                ->where('due_amount', '>', 0)

                ->orderBy('id', 'asc')
                ->get();
        }

        $data['sale_data'] = $sale_data;

        return view('cattel_sale.sale_payment', $data);
    }

    public function sale_payment_store(Request $request)
    {
        $request->validate([
            'customer_id'       => 'required|exists:customer_types,id',
            'fund_id'           => 'required|exists:funds,id',
            'date'              => 'required|date',
            'payment_amount'    => 'required|numeric|min:0.01',
            'bank_name'         => 'nullable|string|max:255',
            'account_no'        => 'nullable|string|max:255',
            'cheque_no'         => 'nullable|string|max:255',
            'cheque_issue_date' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            $isSuperAdmin = auth()->user()->role == 'SuperAdmin';
            $amount       = round((float) $request->payment_amount, 2);

            // 1) Customer er confirmed + due sale gulo lock kore FIFO te ana
            $sales = CattelSale::where('customer_id', $request->customer_id)
                ->where('status', 2)
                ->where('due_amount', '>', 0)

                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            $totalDue = round((float) $sales->sum('due_amount'), 2);

            if ($sales->isEmpty()) {
                DB::rollBack();
                return redirect()->back()->with('warning', 'এই কাস্টমারের কোনো বকেয়া বিক্রয় নেই।');
            }

            if ($amount > $totalDue) {
                DB::rollBack();
                return redirect()->back()->withInput()
                    ->with('warning', 'পরিশোধের পরিমান মোট বকেয়ার চেয়ে বেশি হতে পারবে না।');
            }

            // 2) Main payment record
            $paymentDate = $isSuperAdmin
                ? ($request->date ?? date('Y-m-d'))
                : date('Y-m-d');

            $fund   = Fund::find($request->fund_id);
            $attachment = null;
            if ($request->attachment != null) {
                $newImageName = time() . '_sale_bill_payment.' . $request->attachment->extension();
                $request->attachment->move(public_path('sale_bill_payment/attachment'), $newImageName);
                $attachment = $newImageName;
            }
            $payment = CattelSalePayment::create([
                'fund_id'           => $request->fund_id,
                'customer_id'       => $request->customer_id,
                'payment_type'      => $fund ? $fund->name : null,
                'bank_name'         => $request->bank_name ?? null,
                'account_no'        => $request->account_no ?? null,
                'cheque_no'         => $request->cheque_no ?? null,
                'cheque_issue_date' => $request->cheque_issue_date ?? null,
                'date'              => $paymentDate,
                'amount'            => $amount,
                'attachment'        => $attachment,
                'status'            => $isSuperAdmin ? 1 : 0,
                'is_advance'        => 0,
            ]);

            $payment->receipt_no = date('Y') . str_pad($payment->id, 4, '0', STR_PAD_LEFT);
            $payment->save();

            // 3) FIFO allocation: protita sale er due theke kete neya
            $remaining = $amount;

            foreach ($sales as $sale) {
                if ($remaining <= 0) {
                    break;
                }

                $pay = round(min($remaining, (float) $sale->due_amount), 2);

                CattelSalePaymentDetail::create([
                    'cattel_sale_id'         => $sale->id,
                    'cattel_sale_payment_id' => $payment->id,
                    'amount'                 => $pay,
                ]);

                $sale->paid_amount = round($sale->paid_amount + $pay, 2);
                $sale->due_amount  = round($sale->due_amount - $pay, 2);
                $sale->updated_by  = auth()->user()->id;
                $sale->save();

                $remaining = round($remaining - $pay, 2);
            }

            // 4) Customer er total due komano (store e increment hoyechilo)
            CustomerType::where('id', $request->customer_id)->decrement('due_amount', $amount);

            DB::commit();

            return redirect()->route('cattel-sale.index', ['added-successfully' => 'পেমেন্ট সফলভাবে সম্পন্ন হয়েছে']);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('warning', 'Data Not Inserted: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data                           = [];

        $data['data']                   = CattelSale::with('cattel')->findOrFail($id);
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['accounts']               = BankAccount::all();
        $data['banks']                  = Bank::get();
        return view('cattel_sale.edit', $data);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'fund_id'       => 'required|exists:funds,id',
            'date'          => 'required|date',
            'price'         => 'required|numeric',
        ]);



        try {
            DB::beginTransaction();



            $find = CattelSale::find($id);


            $bankAccount = BankAccount::where('id', $find->account_id)->first();

            if ($bankAccount) {
                $bankAccount->current_balance -= (float) $find->price;

                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $find->fund_id, 'status' => 1])->where('bank_id', $find->bank_id)->first();

                if ($bank_fund) {
                    $bank_fund->amount -= $find->price;
                    $bank_fund->update();
                    $bank_fund->updated_by = auth()->user()->id;
                }
            } else {

                $fund = FundCurrentBalance::where(['fund_id' => $find->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();

                if ($fund != null) {


                    $fund->amount -= $find->price;
                    $fund->updated_by = auth()->user()->id;
                    $fund->update();
                }
            }





            $data = [
                'customer_name' =>  $request->customer_name,
                'customer_number' =>  $request->customer_number,
                'date'          =>  $request->date,
                'price'         =>  $request->price,
                'payment_type'  =>  $request->payment_type ?? null,
                'fund_id'       =>  $request->fund_id ?? null,
                'bank_id'       =>  $request->bank_id ?? null,
                'account_id'    =>  $request->account_id ?? null,
                'cheque_no'     =>  $request->cheque_no ?? null,
            ];
            $find->update($data);



            $bankAccount = BankAccount::where('id', $request->account_id)->first();

            if ($bankAccount) {
                $bankAccount->current_balance += (float) $request->price;

                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $request->fund_id, 'status' => 1])->where('bank_id', $request->bank_id)->first();

                if ($bank_fund) {
                    $bank_fund->amount += $request->price;
                    $bank_fund->update();
                    $bank_fund->updated_by = auth()->user()->id;
                }
            } else {

                $fund = FundCurrentBalance::where(['fund_id' => $request->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {


                    $fund->amount += $request->price;
                    $fund->updated_by = auth()->user()->id;
                    $fund->update();
                }
            }


            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data Updated Successfully!',]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }

    // public function toggleStatus(Request $request)
    // {

    //     $data = PurchaseItem::find($request->id);
    //     if ($data) {
    //         $data->status = !$data->status;
    //         $data->save();
    //         return response()->json(['success' => true, 'status' => $data->status]);
    //     }
    //     return response()->json(['success' => false], 404);
    // }
}