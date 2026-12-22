<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\CattelSupplier;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\ItemStock;
use App\Models\PurchaseBill;
use App\Models\PurchaseBillPayment;
use App\Models\PurchaseBillPaymentDetails;
use App\Models\PurchaseMrr;
use App\Models\PurchaseMrrDetails;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class PurchaseMrrController extends Controller
{
    public function index()
    {
        // $data['main_menu']              = 'purchase_management';
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'purchase_mrr_list';
        return view('purchase_mrr.index', $data);
    }
    public function show($id)
    {

        $data = PurchaseMrr::with('details', 'purchaseOrder', 'supplier')->findOrFail($id);

        return view('purchase_mrr.show', compact('data'));
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseMrr::with(['purchaseOrder', 'supplier', 'details'])
                ->orderBy('created_at', 'desc')
                ->get();

            return DataTables::of($data)
                ->addColumn('po_no', function ($row) {
                    return $row->purchaseOrder ? $row->purchaseOrder->qunick_no : '';
                })
                ->addColumn('supplier', function ($row) {
                    return $row->supplier ? $row->supplier->name : '';
                })
                ->editColumn('total_amount', function ($row) {
                    return number_format((float) $row->total_amount, 2);
                })
                ->addColumn('paid_amount', function ($row) {
                    return number_format((float) $row->paid_amount, 2);
                })
                ->addColumn('due_amount', function ($row) {
                    return number_format((float) $row->due_amount, 2);
                })
                ->addColumn('payment_status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="badge bg-success">Paid</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="badge bg-warning text-dark">Partial Paid</span>';
                    }
                    return '<span class="badge bg-danger">Unpaid</span>';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = "";
                    $deleteBtn = "";
                    $printUrl = route('purchase-mrr.print', $row->id);

                    $printBtn = '<a href="' . $printUrl . '"
                                    target="_blank"
                                    class="btn btn-sm btn-primary mr-2 rounded">
                                    <i class="fa fa-print"></i>
                                </a>';

                    $detailsBtn = '<button
                                        data-id="' . $row->id . '"
                                        class="show btn btn-sm btn-success mr-2 rounded">
                                        <i class="fa fa-eye pr-2"></i>
                                    </button>';

                    if ($row->status == 0) {
                        $editBtn = '<a href="' . route('purchase.mrr.edit', $row->id) . '"
                                    class="btn btn-sm btn-info mr-2 rounded">
                                    <i class="fa fa-edit"></i>
                                </a>';
                        $deleteBtn = '<button data-id="' . $row->id . '"
                                    class="delete btn btn-sm btn-danger mr-2 rounded">
                                    <i class="fa fa-trash"></i>
                                </button>';
                    }




                    return '<div class="d-flex align-items-center mb-2">'
                        . $detailsBtn . $editBtn . $printBtn . $deleteBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'po_no', 'supplier', 'payment_status'])
                ->make(true);
        }
    }

    public function print($id)
    {
        $data = PurchaseMrr::with('details', 'purchaseOrder', 'supplier')->findOrFail($id);

        return view('purchase_mrr.print', compact('data'));
    }
    public function createMrr($id)
    {
        $data = [];
        $data['data']                   = PurchaseOrder::with(['details', 'supplier', 'details.item'])->findOrFail($id);
        $data['suppliers']              = CattelSupplier::where('status', 1)->get();

        // ---------------- Payment related data (commented) ----------------
        // $data['fund_data']              = Fund::where(['status' => 1])->get();
        // $data['accounts']               = BankAccount::all();
        // $data['banks']                  = Bank::get();

        return view('purchase_mrr.purchase_mrr', $data);
    }



    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $latestPurchase = PurchaseMrr::latest('id')->first();
            $today  = Carbon::now()->format('Ymd');
            $nextId = $latestPurchase ? $latestPurchase->id + 1 : 1;

            $ref_no =  $today . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $isSuperAdmin = auth()->user()->role == 'SuperAdmin';

            // ---------------- Paid / Due / Status calculation ----------------
            $totalAmount = (float) ($request->total_amount ?? 0);
            $paidAmount  = (float) ($request->total_payment_amount ?? 0);
            $dueAmount   = $totalAmount - $paidAmount;

            if ($paidAmount <= 0) {
                $paymentStatus = 0;                 // pay kora hoy nai
            } elseif ($dueAmount <= 0) {
                $paymentStatus = 1;                 // full pay
            } else {
                $paymentStatus = 2;                 // partial pay
            }

            $mrr = PurchaseMrr::create([
                'po_id'          => $request->po_id,
                'company_id'     => Session::get('company_id'),
                'supplier_id'    => $request->supplier_id,
                'qunick_no'      => $ref_no,
                'total_quantity' => $request->total_purchase_qty,
                'total_amount'   => $totalAmount,
                'paid_amount'    => $paidAmount,
                'due_amount'     => $dueAmount,
                'date'           => $request->date,
                'status'         => $paymentStatus,
                'created_by'     => auth()->user()->id,
            ]);

            $items      = $request->input('item_id', []);
            $qtys       = $request->input('purchase_qty', []);
            $prices     = $request->input('price', []);
            $detailsIds = $request->input('details_id', []);

            if (!empty($items)) {
                foreach ($items as $key => $itemId) {
                    $qty       = $qtys[$key] ?? 0;
                    $price     = $prices[$key] ?? 0;
                    $detailsId = $detailsIds[$key] ?? null;

                    if (!$itemId) {
                        continue;
                    }

                    PurchaseMrrDetails::create([
                        'mrr_no'      => $mrr->id,
                        'item_id'     => $itemId,
                        'quantity'    => $qty,
                        'price'       => $price,
                        'total_price' => $qty * $price,
                        'created_by'  => auth()->user()->id,
                    ]);

                    $stock = ItemStock::where('item_id', $itemId)->first();
                    if ($stock) {
                        $stock->stock += $qty;
                        $stock->update();
                    } else {
                        ItemStock::create([
                            'item_id'    => $itemId,
                            'company_id' => Session::get('company_id'),
                            'stock'      => $qty,
                            'created_by' => auth()->user()->id,
                        ]);
                    }

                    if ($detailsId) {
                        $details = PurchaseOrderDetails::find($detailsId);
                        if ($details) {
                            $details->receive_quantity += $qty;
                            $details->update();
                        }
                    }
                }
            }

            /*
        |--------------------------------------------------------------------------
        | Purchase Bill toiri (ager logic - ekhon comment kora)
        |--------------------------------------------------------------------------
        $purchaseBill = PurchaseBill::where('po_id', $request->po_id)->first();
        $latestPurchase = PurchaseBill::latest('id')->first();
        $nextId = $latestPurchase ? $latestPurchase->id + 1 : 1;
        $bill_no = 'PB' . $today . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        if ($purchaseBill) {
            $purchaseBill->total_amount += $request->total_amount;
            $purchaseBill->paid_amount  += $request->total_payment_amount ?? 0;
            $purchaseBill->due_amount   += $request->total_amount - ($request->total_payment_amount ?? 0);
            $purchaseBill->update();
        } else {
            $purchaseBill = PurchaseBill::create([
                'po_id'        => $request->po_id,
                'company_id'   => Session::get('company_id'),
                'bill_no'      => $bill_no,
                'supplier_id'  => $request->supplier_id,
                'total_amount' => $request->total_amount,
                'paid_amount'  => $request->total_payment_amount ?? 0,
                'due_amount'   => $request->total_amount - ($request->total_payment_amount ?? 0),
                'status'       => 1,
            ]);
        }
        */

            /*
            |--------------------------------------------------------------------------
            | Payments (MRR er against e) - ekhon comment kora
            |--------------------------------------------------------------------------
            $funds    = $request->input('fund_id', []);
            $banks    = $request->input('bank_id', []);
            $accounts = $request->input('account_id', []);
            $checkNo  = $request->input('check_no', []);
            $amounts  = $request->input('amount', []);
            $dates    = $request->input('payment_date', []);

            if (!empty($funds)) {
                foreach ($funds as $key => $fundId) {
                    $latestPayment = PurchaseBillPayment::latest('id')->first();

                    $pay_ref_no = $latestPayment
                        ? 'PP-' . str_pad($latestPayment->id + 1, 4, '0', STR_PAD_LEFT)
                        : 'PP-0001';

                    PurchaseBillPayment::create([
                        'mrr_id'     => $mrr->id,
                        'qunick_no'  => $pay_ref_no,
                        'fund_id'    => $fundId,
                        'bank_id'    => $banks[$key] ?? null,
                        'account_id' => $accounts[$key] ?? null,
                        'check_no'   => $checkNo[$key] ?? null,
                        'amount'     => $amounts[$key] ?? null,
                        'date'       => $dates[$key] ?? null,
                        'status'     => $isSuperAdmin ? 1 : 0,   // SuperAdmin hole 1, na hole 0
                        'created_by' => auth()->user()->id,
                    ]);

                    $bankAccount = !empty($accounts[$key])
                        ? BankAccount::where('id', $accounts[$key])->first()
                        : null;

                    if ($bankAccount) {
                        $bankAccount->current_balance -= (float) $amounts[$key];
                        $bankAccount->update();

                        $bank_fund = FundCurrentBalance::where([
                            'fund_id'    => $fundId,
                            'company_id' => Session::get('company_id'),
                            'status'     => 1,
                        ])
                            ->where('bank_id', $banks[$key] ?? null)
                            ->first();

                        if ($bank_fund) {
                            $bank_fund->amount -= $amounts[$key];
                            $bank_fund->updated_by = auth()->user()->id;
                            $bank_fund->update();
                        }
                    } else {
                        $fund = FundCurrentBalance::where([
                            'fund_id'    => $fundId,
                            'bank_id'    => null,
                            'company_id' => Session::get('company_id'),
                            'status'     => 1,
                        ])->first();

                        if ($fund) {
                            $fund->amount -= $amounts[$key];
                            $fund->updated_by = auth()->user()->id;
                            $fund->update();
                        }
                    }
                }
            }
            */

            $purchaseOrder = PurchaseOrder::find($request->po_id);
            $purchaseOrder->total_received_quantity += $request->total_purchase_qty;

            if ($purchaseOrder->total_quantity == $purchaseOrder->total_received_quantity) {
                $purchaseOrder->recived_status = 1;
                $purchaseOrder->status = 1;
            } elseif (!empty($purchaseOrder->total_received_quantity)) {
                $purchaseOrder->recived_status = 2;
            } else {
                $purchaseOrder->recived_status = 0;
            }
            $purchaseOrder->update();

            DB::commit();

            return redirect()->route('purchase.mrr.index')->with('status', 'Purchase bill created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $request->session()->flash('warning', 'Data Not Inserted' . $e);
            return redirect()->back();
        }
    }
    public function edit($id)
    {
        $mrr = PurchaseMrr::with('details')->findOrFail($id);

        $data = [];
        $data['mrr']        = $mrr;
        $data['data']       = PurchaseOrder::with(['details', 'supplier', 'details.item'])->findOrFail($mrr->po_id);
        $data['suppliers']  = CattelSupplier::where('status', 1)->get();
        $data['oldDetails'] = $mrr->details->keyBy('item_id');

        return view('purchase_mrr.edit', $data);
    }
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $mrr = PurchaseMrr::with('details')->findOrFail($id);
            $po  = PurchaseOrder::findOrFail($mrr->po_id);

            // ---------- 1) Purano MRR er effect ferot ----------
            foreach ($mrr->details as $old) {
                $stock = ItemStock::where('item_id', $old->item_id)->first();

                if (!$stock || $stock->stock < $old->quantity) {
                    throw new \Exception('Stock e porjapto quantity nei (item id: ' . $old->item_id . '), stock agei use hoye gese.');
                }
                $stock->stock -= $old->quantity;
                $stock->save();

                $pod = PurchaseOrderDetails::where('po_id', $po->id)
                    ->where('item_id', $old->item_id)
                    ->first();
                if ($pod) {
                    $pod->receive_quantity = max(0, $pod->receive_quantity - $old->quantity);
                    $pod->save();
                }
            }

            $po->total_received_quantity = max(0, $po->total_received_quantity - $mrr->total_quantity);
            PurchaseMrrDetails::where('mrr_no', $mrr->id)->delete();

            // ---------- 2) Notun data apply ----------
            $items  = $request->input('item_id', []);
            $qtys   = $request->input('purchase_qty', []);
            $prices = $request->input('price', []);

            $totalQty    = 0;
            $totalAmount = 0;

            foreach ($items as $key => $itemId) {
                $qty   = (float) ($qtys[$key] ?? 0);
                $price = (float) ($prices[$key] ?? 0);

                if (!$itemId || $qty <= 0) {
                    continue;
                }

                $pod = PurchaseOrderDetails::where('po_id', $po->id)
                    ->where('item_id', $itemId)
                    ->first();

                if (!$pod) {
                    throw new \Exception('Item PO te nei (item id: ' . $itemId . ').');
                }
                if ($qty > ($pod->quantity - $pod->receive_quantity)) {
                    throw new \Exception('Receive quantity PO quantity er beshi hoye gese (item id: ' . $itemId . ').');
                }

                PurchaseMrrDetails::create([
                    'mrr_no'      => $mrr->id,
                    'item_id'     => $itemId,
                    'quantity'    => $qty,
                    'price'       => $price,
                    'total_price' => $qty * $price,
                    'created_by'  => auth()->user()->id,
                ]);

                $stock = ItemStock::where('item_id', $itemId)->first();
                if ($stock) {
                    $stock->stock += $qty;
                    $stock->save();
                } else {
                    ItemStock::create([
                        'item_id'    => $itemId,
                        'company_id' => Session::get('company_id'),
                        'stock'      => $qty,
                        'created_by' => auth()->user()->id,
                    ]);
                }

                $pod->receive_quantity += $qty;
                $pod->save();

                $totalQty    += $qty;
                $totalAmount += $qty * $price;
            }

            if ($totalQty <= 0) {
                throw new \Exception('অন্তত একটি আইটেমের পরিমাণ দিতে হবে।');
            }
            if ($mrr->paid_amount > $totalAmount) {
                throw new \Exception('Paid amount মোট মূল্যের চেয়ে বেশি হতে পারবে না।');
            }

            // ---------- 3) MRR header update ----------
            $dueAmount = $totalAmount - $mrr->paid_amount;

            if ($mrr->paid_amount <= 0) {
                $paymentStatus = 0;
            } elseif ($dueAmount <= 0) {
                $paymentStatus = 1;
            } else {
                $paymentStatus = 2;
            }

            $mrr->total_quantity = $totalQty;
            $mrr->total_amount   = $totalAmount;
            $mrr->due_amount     = $dueAmount;
            $mrr->date           = $request->date;
            $mrr->status         = $paymentStatus;
            // $mrr->updated_by  = auth()->user()->id; // column thakle uncomment korun
            $mrr->save();

            // ---------- 4) PO status ----------
            $po->total_received_quantity += $totalQty;

            if ($po->total_quantity == $po->total_received_quantity) {
                $po->recived_status = 1;
                $po->status = 1;
            } elseif ($po->total_received_quantity > 0) {
                $po->recived_status = 2;
                $po->status = 0;
            } else {
                $po->recived_status = 0;
                $po->status = 0;
            }
            $po->save();

            DB::commit();

            return redirect()->route('purchase.mrr.index')->with('status', 'Purchase MRR updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $request->session()->flash('warning', 'Data Not Updated: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $mrr = PurchaseMrr::with('details')->findOrFail($id);

            if ($mrr->paid_amount > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'এই MRR এ পেমেন্ট করা আছে, ডিলিট করা যাবে না।',
                ], 422);
            }

            $po = PurchaseOrder::findOrFail($mrr->po_id);

            // Stock ar PO details ferot
            foreach ($mrr->details as $d) {
                $stock = ItemStock::where('item_id', $d->item_id)->first();

                if (!$stock || $stock->stock < $d->quantity) {
                    throw new \Exception('Stock e porjapto quantity nei (item id: ' . $d->item_id . '), stock agei use hoye gese.');
                }
                $stock->stock -= $d->quantity;
                $stock->save();

                $pod = PurchaseOrderDetails::where('po_id', $po->id)
                    ->where('item_id', $d->item_id)
                    ->first();
                if ($pod) {
                    $pod->receive_quantity = max(0, $pod->receive_quantity - $d->quantity);
                    $pod->save();
                }
            }

            // PO status ferot
            $po->total_received_quantity = max(0, $po->total_received_quantity - $mrr->total_quantity);

            if ($po->total_quantity == $po->total_received_quantity) {
                $po->recived_status = 1;
                $po->status = 1;
            } elseif ($po->total_received_quantity > 0) {
                $po->recived_status = 2;
                $po->status = 0;
            } else {
                $po->recived_status = 0;
                $po->status = 0;
            }
            $po->save();

            // MRR delete
            PurchaseMrrDetails::where('mrr_no', $mrr->id)->delete();
            $mrr->delete();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'MRR deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
    // public function store(Request $request)
    // {

    //     try {
    //         DB::beginTransaction();
    //         $latestPurchase = PurchaseMrr::latest('id')->first();
    //         $today = Carbon::now()->format('Ymd');
    //         $nextId = $latestPurchase ? $latestPurchase->id + 1 : 1;

    //         $ref_no = 'MRR' . $today . '' . str_pad($nextId, 4, '0', STR_PAD_LEFT);


    //         $mrr = PurchaseMrr::create([
    //             'po_id'            => $request->po_id,
    //             'company_id'       => Session::get('company_id'),
    //             'supplier_id'      => $request->supplier_id,
    //             'qunick_no'        => $ref_no,
    //             'total_quantity'   => $request->total_purchase_qty,
    //             'total_amount'     => $request->total_amount,
    //             'date'             => $request->date,
    //             'status'           => 1,
    //             'created_by'       => auth()->user()->id,
    //         ]);


    //         $items = $request->input('item_id', []);
    //         $qtys = $request->input('purchase_qty', []);
    //         $prices = $request->input('price', []);
    //         $detailsIds = $request->input('details_id', []);

    //         if (!empty($items)) {
    //             foreach ($items as $key => $itemId) {
    //                 // Safely get quantity, price, and details ID
    //                 $qty = $qtys[$key] ?? 0;
    //                 $price = $prices[$key] ?? 0;
    //                 $detailsId = $detailsIds[$key] ?? null;

    //                 // Skip if itemId is empty
    //                 if (!$itemId) {
    //                     continue;
    //                 }

    //                 PurchaseMrrDetails::create([
    //                     'mrr_no'      => $mrr->id,
    //                     'item_id'     => $itemId,
    //                     'quantity'    => $qty,
    //                     'price'       => $price,
    //                     'total_price' => $qty * $price,
    //                     'created_by'  => auth()->user()->id,
    //                 ]);


    //                 $stock = ItemStock::where('item_id', $itemId)->first();
    //                 if ($stock) {
    //                     $stock->stock += $qty;
    //                     $stock->update();
    //                 } else {
    //                     ItemStock::create([
    //                         'item_id'     => $itemId,
    //                         'company_id'  => Session::get('company_id'),
    //                         'stock'       => $qty,
    //                         'created_by'  => auth()->user()->id,
    //                     ]);
    //                 }
    //                 // Update details only if details ID exists
    //                 if ($detailsId) {
    //                     $details = PurchaseOrderDetails::find($detailsId);
    //                     if ($details) {
    //                         $details->receive_quantity += $qty;
    //                         $details->update();
    //                     }
    //                 }
    //             }
    //         }

    //         $purchaseBill = PurchaseBill::where('po_id', $request->po_id)->first();
    //         $latestPurchase = PurchaseBill::latest('id')->first();

    //         $nextId = $latestPurchase ? $latestPurchase->id + 1 : 1;

    //         $bill_no = 'PB' . $today . '' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    //         if ($purchaseBill) {
    //             $purchaseBill->total_amount +=  $request->total_amount;
    //             $purchaseBill->paid_amount  +=  $request->total_payment_amount ?? 0;
    //             $purchaseBill->due_amount   +=  $request->total_amount - $request->total_payment_amount ?? 0;
    //             $purchaseBill->update();
    //         } else {
    //             $purchaseBill = PurchaseBill::create([
    //                 'po_id'            => $request->po_id,
    //                 'company_id'       => Session::get('company_id'),
    //                 'bill_no'          => $bill_no,
    //                 'supplier_id'      => $request->supplier_id,
    //                 'total_amount'     => $request->total_amount,
    //                 'paid_amount'      => $request->total_payment_amount ?? 0,
    //                 'due_amount'       => $request->total_amount - $request->total_payment_amount ?? 0,
    //                 'status'           => 1
    //             ]);
    //         }

    //         $funds = $request->input('fund_id', []);
    //         $banks = $request->input('bank_id', []);
    //         $accounts = $request->input('account_id', []);
    //         $checkNo = $request->input('check_no', []);
    //         $amounts = $request->input('amount', []);
    //         $dates = $request->input('payment_date', []);
    //         if (!empty($funds)) {
    //             foreach ($funds as $key => $fundId) {
    //                 $latestPayment = PurchaseBillPayment::latest()->first();

    //                 $ref_no = $latestPayment
    //                     ? 'PP-' . str_pad($latestPayment->id + 1, 4, '0', STR_PAD_LEFT)
    //                     : 'PP-0001';
    //                 PurchaseBillPayment::create([
    //                     'bill_id'     =>  $purchaseBill->id,
    //                     'qunick_no'   =>  $ref_no,
    //                     'fund_id'     =>  $fundId,
    //                     'bank_id'     =>  $banks[$key] ?? null,
    //                     'account_id'  =>  $accounts[$key] ?? null,
    //                     'check_no'    =>  $checkNo[$key] ?? null,
    //                     'amount'      =>  $amounts[$key] ?? null,
    //                     'date'        =>  $dates[$key] ?? null,
    //                     'status'      =>  1,
    //                     'created_by'  =>  auth()->user()->id,
    //                 ]);


    //                 $bankAccount = BankAccount::where('id', $accounts[$key])->first();

    //                 if ($bankAccount) {
    //                     $bankAccount->current_balance -= (float) $amounts[$key];

    //                     $bankAccount->update();
    //                     $bank_fund = FundCurrentBalance::where(['fund_id' => $fundId, 'company_id' => Session::get('company_id'), 'status' => 1])->where('bank_id', $banks[$key] ?? null)->first();

    //                     if ($bank_fund) {
    //                         $bank_fund->amount -= $amounts[$key];
    //                         $bank_fund->update();
    //                         $bank_fund->updated_by = auth()->user()->id;
    //                     }
    //                 } else {

    //                     $fund = FundCurrentBalance::where(['fund_id' => $fundId, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
    //                     if ($fund != null) {


    //                         $fund->amount -= $amounts[$key];
    //                         $fund->updated_by = auth()->user()->id;
    //                         $fund->update();
    //                     }
    //                 }
    //             }
    //         }
    //         $purchaseOrder = PurchaseOrder::find($request->po_id);
    //         $purchaseOrder->total_received_quantity += $request->total_purchase_qty;

    //         if ($purchaseOrder->total_quantity ==  $purchaseOrder->total_received_quantity) {
    //             $purchaseOrder->recived_status = 1;
    //             $purchaseOrder->status = 1;
    //         } elseif ($purchaseOrder->total_quantity != $purchaseOrder->total_received_quantity && !empty($purchaseOrder->total_received_quantity)) {
    //             $purchaseOrder->recived_status = 2;
    //         } else {
    //             $purchaseOrder->recived_status = 0;
    //         }
    //         $purchaseOrder->update();

    //         DB::commit();

    //         $msg = "Mrr Added Successfully.";
    //         return redirect()->route('purchase.order.index')->with('status', $msg);
    //         // return response()->json(['success' => true, 'message' => 'Purchased Added Successfully.',]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         // return response()->json([
    //         //     'success' => false,
    //         //     'message' => 'Something went wrong! Please try again.',
    //         //     'error' => $e->getMessage() // optional, for debugging
    //         // ], 500);
    //         $msg = "Data Not Inserted" . $e;
    //         $request->session()->flash('warning', $msg);
    //         return redirect()->back();
    //     }
    // }
}
