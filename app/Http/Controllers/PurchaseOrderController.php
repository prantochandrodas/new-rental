<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\CattelSupplier;
use App\Models\Fund;
use App\Models\Purchase;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetails;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class PurchaseOrderController extends Controller
{
    public function details($id)
    {

        $data = PurchaseOrder::with('details', 'requisition', 'supplier')->findOrFail($id);

        return view('purchase_order.details', compact('data'));
    }
    public function index()
    {
        // $data['main_menu']              = 'purchase_management';
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'purchase_order_list';
        return view('purchase_order.index', $data);
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseOrder::with(['requisition', 'supplier', 'details'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    if ($row->status == 0) {
                        return '<span class="badge bg-warning">Open</span>';
                    } elseif ($row->status == 1) {
                        return '<span class="badge bg-success">Closed</span>';
                    }
                })
                ->editColumn('recived_status', function ($row) {
                    if ($row->recived_status == 0) {
                        return '<span class="badge bg-info">Not Purchased</span>';
                    } elseif ($row->recived_status == 1) {
                        return '<span class="badge bg-success">Fully Purchased</span>';
                    } elseif ($row->recived_status == 2) {
                        return '<span class="badge bg-warning">Partial Purchased</span>';
                    }
                })
                ->addColumn('requsition_no', function ($row) {
                    return $row->requisition ? $row->requisition->ref_no : '';
                })
                ->addColumn('supplier', function ($row) {
                    return $row->supplier ? $row->supplier->name : '';
                })
                ->addColumn('action', function ($row) {

                    $acceptBtn = "";
                    $toggleIcon = "";
                    $editBtn = "";
                    $deleteBtn  = "";
                    $printUrl = route('purchase-order.print', $row->id);

                    $printBtn = '<a href="' . $printUrl . '"
                                target="_blank"
                                class="btn btn-sm btn-primary mr-2 rounded">
                                <i class="fa fa-print"></i>
                            </a>';
                    $detailsBtn = '<button
                    data-id="' . $row->id . '"
                    class="details btn btn-sm btn-success mr-2 rounded">
                    <i class="fa fa-eye pr-2"></i>
                </button>';

                    // --------------------
                    // Edit Button
                    // --------------------
                    if ($row->status == 0 && $row->recived_status == 0) { // Open + Not Purchased
                        $editUrl = route('purchase.order.edit', $row->id);
                        $editBtn = '<a href="' . $editUrl . '"
                        class="btn btn-sm btn-warning mr-2 rounded">
                        <i class="fa fa-edit"></i>
                    </a>';

                        $deleteBtn = '<button
                                        data-id="' . $row->id . '"
                                        class="delete-po btn btn-sm btn-danger mr-2 rounded">
                                        <i class="fa fa-trash"></i>
                                    </button>';
                    }

                    // --------------------
                    // Create PO Button
                    // --------------------
                    if (
                        $row->status == 0 && // Open
                        in_array($row->recived_status, [0, 2]) // Not / Partial Purchased
                    ) {
                        $poUrl = route('create-mrr', $row->id);
                        $acceptBtn = '<a href="' . $poUrl . '"
                        class="accept btn btn-sm btn-success mr-2 rounded">
                        পণ্য গ্রহণ
                    </a>';
                    }

                    // --------------------
                    // Toggle Button
                    // --------------------
                    if ($row->recived_status != 1) { // Fully purchased হলে toggle না দেখাবে
                        $toggleIcon = $row->status == 1
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success mr-1">Open</button>'
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger mr-1">Close</button>';
                    }

                    return '<div class="d-flex align-items-center mb-2">'
                        . $acceptBtn . $editBtn . $deleteBtn . $toggleIcon . $detailsBtn . $printBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'requsted_by', 'recived_status'])
                ->make(true);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $po = PurchaseOrder::with('details')->lockForUpdate()->findOrFail($id);

            if ($po->status != 0 || $po->recived_status != 0) {
                throw new \Exception('এই ক্রয় আদেশটি ডিলিট করা যাবে না।');
            }

            $requisition = PurchaseRequisition::lockForUpdate()->findOrFail($po->requisition_id);

            // 1. Revert requisition detail quantities
            foreach ($po->details as $old) {
                $reqDetail = $requisition->details()->where('item_id', $old->item_id)->first();
                if ($reqDetail) {
                    $reqDetail->receive_quantity = max(0, $reqDetail->receive_quantity - $old->quantity);
                    $reqDetail->save();
                }
            }

            // 2. Revert requisition totals and status
            $requisition->purchase_quantity = max(0, $requisition->purchase_quantity - $po->total_quantity);

            if ($requisition->purchase_quantity >= $requisition->total_quantity) {
                $requisition->purchase_status = 1;
                $requisition->status = 1;
            } elseif ($requisition->purchase_quantity > 0) {
                $requisition->purchase_status = 2;
                $requisition->status = 0;
            } else {
                $requisition->purchase_status = 0;
                $requisition->status = 0;
            }
            $requisition->save();

            // 3. Delete PO details and PO
            PurchaseOrderDetails::where('po_id', $po->id)->delete();
            $po->delete();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Purchase Order Deleted Successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Data Not Deleted',
            ], 422);
        }
    }

    public function print($id)
    {
        $data = PurchaseOrder::with('details', 'requisition', 'supplier')->findOrFail($id);

        return view('purchase_order.print', compact('data'));
    }

    public function toggleStatus(Request $request)
    {

        $data = PurchaseOrder::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
    public function purchase_order($id)
    {
        $data = [];
        $data['data'] = PurchaseRequisition::with(['details', 'supplier', 'details.item'])->findOrFail($id);
        $data['suppliers'] = CattelSupplier::where('status', 1)->get();
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['accounts']               = BankAccount::all();
        $data['banks']                  = Bank::get();
        return view('purchase_order.purchase_order', $data);
    }


    public function edit($id)
    {
        $po = PurchaseOrder::with(['details', 'supplier'])->findOrFail($id);

        if ($po->status != 0 || $po->recived_status != 0) {
            return redirect()->route('purchase.order.index')
                ->with('warning', 'এই ক্রয় আদেশটি এডিট করা যাবে না।');
        }

        $requisition = PurchaseRequisition::with(['details', 'details.item', 'details.item.category'])
            ->findOrFail($po->requisition_id);

        $data = [
            'po'          => $po,
            'requisition' => $requisition,
            'existing'    => $po->details->keyBy('item_id'),
            'suppliers'   => CattelSupplier::where('status', 1)->get(),
        ];

        return view('purchase_order.edit', $data);
    }

    public function update(Request $request, $id)
    {


        $request->validate([
            'supplier_id'   => 'required',
            'purchase_date' => 'required|date',
            'item_id'       => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $po = PurchaseOrder::with('details')->lockForUpdate()->findOrFail($id);

            if ($po->status != 0 || $po->recived_status != 0) {
                throw new \Exception('এই ক্রয় আদেশটি এডিট করা যাবে না।');
            }

            $requisition = PurchaseRequisition::lockForUpdate()->findOrFail($po->requisition_id);

            // 1. Revert old quantities
            foreach ($po->details as $old) {
                $reqDetail = $requisition->details()->where('item_id', $old->item_id)->first();
                if ($reqDetail) {
                    $reqDetail->receive_quantity = max(0, $reqDetail->receive_quantity - $old->quantity);
                    $reqDetail->save();
                }
            }

            $requisition->purchase_quantity = max(0, $requisition->purchase_quantity - $po->total_quantity);
            // 2. Delete old details
            PurchaseOrderDetails::where('po_id', $po->id)->delete();

            // 3. Insert new details and apply quantities
            $items      = $request->input('item_id', []);
            $qtys       = $request->input('purchase_qty', []);
            $prices     = $request->input('price', []);
            $detailsIds = $request->input('details_id', []);

            $totalQty = 0;
            $totalAmount = 0;

            foreach ($items as $key => $itemId) {
                if (!$itemId) continue;

                $qty       = (float) ($qtys[$key] ?? 0);
                $price     = (float) ($prices[$key] ?? 0);
                $detailsId = $detailsIds[$key] ?? null;

                if ($qty <= 0) continue;

                if ($detailsId) {
                    $reqDetail = PurchaseRequisitionDetails::find($detailsId);
                    if ($reqDetail) {
                        $remaining = $reqDetail->quantity - $reqDetail->receive_quantity;
                        if ($qty > $remaining) {
                            throw new \Exception("সর্বোচ্চ {$remaining} পরিমাণ দেওয়া যাবে।");
                        }
                        $reqDetail->receive_quantity += $qty;
                        $reqDetail->save();
                    }
                }

                PurchaseOrderDetails::create([
                    'po_id'            => $po->id,
                    'item_id'          => $itemId,
                    'quantity'         => $qty,
                    'receive_quantity' => 0,
                    'price'            => $price,
                    'total_price'      => $qty * $price,
                    'created_by'       => auth()->user()->id,
                ]);

                $totalQty    += $qty;
                $totalAmount += $qty * $price;
            }

            if ($totalQty <= 0) {
                throw new \Exception('অন্তত একটি আইটেম নির্বাচন করুন।');
            }

            // 4. Update PO header
            $po->update([
                'supplier_id'    => $request->supplier_id,
                'total_quantity' => $totalQty,
                'total_amount'   => $totalAmount,
                'date'           => $request->purchase_date,
            ]);

            // 5. Recalculate requisition status
            $requisition->purchase_quantity += $totalQty;

            if ($requisition->purchase_quantity >= $requisition->total_quantity) {
                $requisition->purchase_status = 1;
                $requisition->status = 1;
            } elseif ($requisition->purchase_quantity > 0) {
                $requisition->purchase_status = 2;
                $requisition->status = 0;
            } else {
                $requisition->purchase_status = 0;
                $requisition->status = 0;
            }
            $requisition->save();

            DB::commit();

            return redirect()->route('purchase.order.index')->with('status', 'Purchase Order Updated Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $request->session()->flash('warning', $e->getMessage() ?: 'Data Not Updated');
            return redirect()->back()->withInput();
        }
    }

    public function store(Request $request)
    {

        try {
            DB::beginTransaction();
            $requsition = PurchaseRequisition::find($request->requisition_id);
            $today = Carbon::now()->format('Ymd'); // YYYYMMDD

            $latestPurchase = PurchaseOrder::latest('id')->first();

            $nextId = $latestPurchase ? $latestPurchase->id + 1 : 1;

            $ref_no = 'PO' . $today . '' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $purchase = PurchaseOrder::create([
                'requisition_id'   => $requsition->id,
                'company_id'       => Session::get('company_id'),
                'supplier_id'      => $request->supplier_id,
                'qunick_no'        => $ref_no,
                'total_quantity'   => $request->total_purchase_qty,
                'total_amount'     => $request->total_amount,
                'date'             => $request->purchase_date,
                'status'           => 0,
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

                    PurchaseOrderDetails::create([
                        'po_id'               => $purchase->id,
                        'item_id'             => $itemId,
                        'quantity'            => $qty,
                        'receive_quantity'    => 0,
                        'price'               => $price,
                        'total_price'         => $qty * $price,
                        'created_by'          => auth()->user()->id,
                    ]);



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
            return redirect()->route('purchase.order.index')->with('status', $msg);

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