<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\CattelSupplier;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\ItemStock;
use App\Models\Purchase;
use App\Models\PurchaseDetails;
use App\Models\PurchasePayment;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class ItemPurchaseController extends Controller
{



    public function index()
    {
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'purchase_list';
        return view('item_purchase.index', $data);
    }
    public function details($id)
    {

        $data = Purchase::with('purchase_details', 'payment_details', 'supplier')->findOrFail($id);

        return view('item_purchase.show', compact('data'));
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Purchase::with('supplier')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)

                ->addColumn('supplier', function ($row) {
                    return $row->supplier ? $row->supplier->name : '';
                })
                ->addColumn('action', function ($row) {

                    $showBtn = '<button data-id="' . $row->id . '" class="show btn btn-sm  btn-success mr-2 rounded" ><i class="fa fa-eye"></i></button>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $showBtn .
                        '</div>';
                })

                ->rawColumns(['action', 'status', 'supplier'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $requsition = PurchaseRequisition::find($request->requisition_id);
            $latestRequisition = Purchase::latest()->first();

            $ref_no = $latestRequisition
                ? 'PUR-' . str_pad($latestRequisition->id + 1, 4, '0', STR_PAD_LEFT)
                : 'PUR-0001';

            $purchase = Purchase::create([
                'requisition_id'   => $requsition->id,
                'company_id'       => Session::get('company_id'),
                'supplier_id'      => $request->supplier_id,
                'invoice_no'       => $ref_no,
                'total_quantity'   => $request->total_purchase_qty,
                'total_amount'     => $request->total_amount,
                'paid_amount'      => $request->total_payment_amount,
                'due_amount'       =>  $request->total_amount - $request->total_payment_amount,
                'purchase_date'    => $request->purchase_date,
                'status'           => 1,
                'created_by'       => auth()->user()->id,
            ]);


            $items = $request->input('item_id', []);
            $qtys = $request->input('purchase_qty', []);
            $prices = $request->input('price', []);
            $detailsIds = $request->input('details_id', []);

            if (!empty($items)) {
                foreach ($items as $key => $itemId) {
                    // Safely get quantity, price, and details ID
                    $qty = $qtys[$key] ?? 0;
                    $price = $prices[$key] ?? 0;
                    $detailsId = $detailsIds[$key] ?? null;

                    // Skip if itemId is empty
                    if (!$itemId) {
                        continue;
                    }

                    PurchaseDetails::create([
                        'purchase_id' => $purchase->id,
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
                            'item_id'     => $itemId,
                            'company_id'  => Session::get('company_id'),
                            'stock'       => $qty,
                            'created_by'  => auth()->user()->id,
                        ]);
                    }
                    // Update details only if details ID exists
                    if ($detailsId) {
                        $details = PurchaseRequisitionDetails::find($detailsId);
                        if ($details) {
                            $details->receive_quantity += $qty;
                            $details->update();
                        }
                    }
                }
            }
            $funds = $request->input('fund_id', []);
            $banks = $request->input('bank_id', []);
            $accounts = $request->input('account_id', []);
            $checkNo = $request->input('check_no', []);
            $amounts = $request->input('amount', []);
            $dates = $request->input('payment_date', []);
            if (!empty($funds)) {
                foreach ($funds as $key => $fundId) {
                    $latestPayment = PurchasePayment::latest()->first();

                    $ref_no = $latestPayment
                        ? 'PP-' . str_pad($latestPayment->id + 1, 4, '0', STR_PAD_LEFT)
                        : 'PP-0001';
                    PurchasePayment::create([
                        'purchase_id' =>  $purchase->id,
                        'qunick_no'   =>  $ref_no,
                        'fund_id'     =>  $fundId,
                        'bank_id'     =>  $banks[$key] ?? null,
                        'account_id'  =>  $accounts[$key] ?? null,
                        'check_no'    =>  $checkNo[$key] ?? null,
                        'amount'      =>  $amounts[$key] ?? null,
                        'date'        =>  $dates[$key] ?? null,
                        'status'      =>  1,
                        'created_by'  =>  auth()->user()->id,
                    ]);


                    $bankAccount = BankAccount::where('id', $accounts[$key])->first();

                    if ($bankAccount) {
                        $bankAccount->current_balance -= (float) $amounts[$key];

                        $bankAccount->update();
                        $bank_fund = FundCurrentBalance::where(['fund_id' => $fundId, 'company_id' => Session::get('company_id'), 'status' => 1])->where('bank_id', $banks[$key] ?? null)->first();

                        if ($bank_fund) {
                            $bank_fund->amount -= $amounts[$key];
                            $bank_fund->update();
                            $bank_fund->updated_by = auth()->user()->id;
                        }
                    } else {

                        $fund = FundCurrentBalance::where(['fund_id' => $fundId, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                        if ($fund != null) {


                            $fund->amount -= $amounts[$key];
                            $fund->updated_by = auth()->user()->id;
                            $fund->update();
                        }
                    }
                }
            }
            $requsition->purchase_quantity += $request->total_purchase_qty;

            if ($requsition->total_quantity ==  $requsition->purchase_quantity) {
                $requsition->purchase_status = 1;
                $requsition->status = 1;
            } elseif ($requsition->total_quantity != $requsition->purchase_quantity && !empty($requsition->purchase_quantity)) {
                $requsition->purchase_status = 2;
            } else {
                $requsition->purchase_status = 0;
            }
            $requsition->update();

            DB::commit();

            $msg = "Purchase Added Successfully.";
            return redirect()->route('item-purchase-requisition.index')->with('status', $msg);
            // return response()->json(['success' => true, 'message' => 'Purchased Added Successfully.',]);
        } catch (\Exception $e) {
            DB::rollBack();

            // return response()->json([
            //     'success' => false,
            //     'message' => 'Something went wrong! Please try again.',
            //     'error' => $e->getMessage() // optional, for debugging
            // ], 500);
            $msg = "Data Not Inserted";
            $request->session()->flash('warning', $msg);
            return redirect()->back();
        }
    }
}
