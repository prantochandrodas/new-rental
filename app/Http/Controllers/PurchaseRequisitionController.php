<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\CattelSupplier;
use App\Models\Fund;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Purchase;
use App\Models\PurchaseDetails;
use App\Models\PurchaseItem;
use App\Models\PurchaseItemCategory;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionDetails;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class PurchaseRequisitionController extends Controller
{
    public function penddingList()
    {
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'purchase_pendding_requsition';
        return view('purchase_requisition.pendding_requsition_list', $data);
    }

    public function penddingListGetdata(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseRequisition::with('requstedBy')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    if ($row->status == 0) {
                        return '<span class="badge bg-success">Open</span>';
                    } elseif ($row->status == 1) {
                        return '<span class="badge bg-danger">Closed</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="badge bg-warning">Pendding</span>';
                    }
                })
                ->editColumn('purchase_status', function ($row) {
                    if ($row->purchase_status == 0) {
                        return '<span class="badge bg-info">Not Purchased</span>';
                    } elseif ($row->purchase_status == 1) {
                        return '<span class="badge bg-success">Fully Purchased</span>';
                    } elseif ($row->purchase_status == 2) {
                        return '<span class="badge bg-warning">Partial Purchased</span>';
                    }
                })
                ->addColumn('requsted_by', function ($row) {
                    return $row->requstedBy ? $row->requstedBy->name : '';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = "";
                    $acceptBtn = "";
                    $toggleIcon = "";
                    $editBtn = "";

                    $isSuperAdmin = auth()->user()->role == 'SuperAdmin';

                    $printUrl = route('purchase-requisition.print', $row->id);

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
                    // Create PO Button
                    // --------------------
                    if (
                        $row->status == 0 && // Open
                        in_array($row->purchase_status, [0, 2]) // Not / Partial Purchased
                    ) {
                        $poUrl = route('create-po', $row->id);
                        $acceptBtn = '<a href="' . $poUrl . '"
                        class="accept btn btn-sm btn-success mr-2 rounded">
                        Create (PO)
                    </a>';
                    }

                    // --------------------
                    // Approve + Edit (শুধু Pending এবং শুধু SuperAdmin)
                    // --------------------
                    if ($row->status == 2 && $isSuperAdmin) {
                        $acceptBtn .= '<button
                        data-id="' . $row->id . '"
                        class="approve-btn btn btn-sm btn-success mr-2 rounded">
                        Approved
                    </button>';
                    }
                    if ($row->status == 2) {


                        $editBtn = '<a href="' . route('item-purchase-requisition.edit', $row->id) . '"
                        class="btn btn-sm btn-info mr-2 rounded">
                        <i class="fa fa-edit"></i>
                    </a>';
                    }

                    // --------------------
                    // Toggle Button (approve হওয়ার পরেই দেখাবে)
                    // --------------------
                    if ($row->status != 2 && $row->purchase_status != 1) { // Pending বা Fully purchased হলে দেখাবে না
                        $toggleIcon = $row->status == 1
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success mr-1">Open</button>'
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger mr-1">Close</button>';
                    }

                    if ($isSuperAdmin && $row->purchase_status == 0) {
                        $deleteBtn = '<button
                                        data-id="' . $row->id . '"
                                        class="delete-btn btn btn-sm btn-danger mr-2 rounded">
                                        <i class="fa fa-trash"></i>
                                    </button>';
                    }


                    return '<div class="d-flex align-items-center mb-2">'
                        . $acceptBtn . $editBtn . $toggleIcon . $detailsBtn . $printBtn . $deleteBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'requsted_by', 'purchase_status'])
                ->make(true);
        }
    }

    public function destroy(Request $request)
    {
        if (auth()->user()->role != 'SuperAdmin') {
            return response()->json(['success' => false, 'message' => 'Only SuperAdmin can delete requisition'], 403);
        }

        $request->validate([
            'id' => 'required|exists:purchase_requisitions,id',
        ]);

        $requisition = PurchaseRequisition::findOrFail($request->id);

        // Purchase hoye gele (fully/partial) delete kora jabe na
        if ($requisition->purchase_status != 0) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase hoye jawa requisition delete kora jabe na',
            ], 422);
        }

        try {
            DB::beginTransaction();

            PurchaseRequisitionDetails::where('requisition_id', $requisition->id)->delete();
            $requisition->delete();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Requisition deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Something went wrong!'], 500);
        }
    }
    public function approve(Request $request)
    {
        $pr = PurchaseRequisition::findOrFail($request->id);

        // Pending (2) → Open (0)
        $pr->status = 0;
        $pr->save();

        return response()->json([
            'success' => true,
            'message' => 'Status Open করা হয়েছে'
        ]);
    }

    public function toggleStatus(Request $request)
    {

        $data = PurchaseRequisition::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
    public function index()
    {
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'purchase_requsition';
        return view('purchase_requisition.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseRequisition::with('requstedBy')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    if ($row->status == 0) {
                        return '<span class="badge bg-warning">Open</span>';
                    } elseif ($row->status == 1) {
                        return '<span class="badge bg-success">Closed</span>';
                    }
                })
                ->editColumn('purchase_status', function ($row) {
                    if ($row->purchase_status == 0) {
                        return '<span class="badge bg-info">Not Purchased</span>';
                    } elseif ($row->purchase_status == 1) {
                        return '<span class="badge bg-success">Fully Purchased</span>';
                    } elseif ($row->purchase_status == 2) {
                        return '<span class="badge bg-warning">Partial Purchased</span>';
                    }
                })
                ->addColumn('requsted_by', function ($row) {
                    return $row->requstedBy ? $row->requstedBy->name : '';
                })
                ->addColumn('action', function ($row) {

                    // শুধুমাত্র Pending হলে button দেখাবে
                    if ($row->purchase_status == 0 || $row->purchase_status == 2) {
                        $poUrl = route('create-po', $row->id);
                    }
                    $detailsBtn = '<button
                            data-id="' . $row->id . '"
                            class="details btn btn-sm btn-success mr-2 rounded">
                            <i class="fa fa-eye pr-2"></i>
                        </button>';



                    return '<div class="d-flex align-items-center mb-2">'
                        .  $detailsBtn .
                        '</div>';
                })

                ->rawColumns(['action', 'status', 'requsted_by', 'purchase_status'])
                ->make(true);
        }
    }

    public function edit($id)
    {
        if (auth()->user()->role != 'SuperAdmin') {
            abort(403, 'Only SuperAdmin can edit requisition');
        }

        $requisition = PurchaseRequisition::with('details')->findOrFail($id);

        // Approve hoye gele edit kora jabe na
        if ($requisition->status != 2) {
            abort(403, 'Approved requisition edit kora jabe na');
        }

        $data['main_menu']          = 'inventory_management';
        $data['child_menu']         = 'purchase_pendding_requsition';
        $data['requisition']        = $requisition;
        $data['item_category_data'] = PurchaseItemCategory::where('status', 1)->get();
        $data['item_data']          = PurchaseItem::where([
            'company_id' => Session::get('company_id'),
            'status'     => 1,
        ])->with('unit')->get();

        return view('purchase_requisition.edit', $data);
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role != 'SuperAdmin') {
            abort(403, 'Only SuperAdmin can edit requisition');
        }

        $request->validate([
            'item_id'   => 'required|array',
            'item_id.*' => 'required|exists:purchase_items,id',
            'qty'       => 'required|array',
            'qty.*'     => 'required|numeric',
            'date'      => 'required|date',
        ]);

        $requisition = PurchaseRequisition::findOrFail($id);

        if ($requisition->status != 2) {
            abort(403, 'Approved requisition edit kora jabe na');
        }

        try {
            DB::beginTransaction();

            $requisition->update([
                'total_quantity'   => $request->total_qty,
                'requisition_date' => $request->date,
            ]);

            // purono details muche notun kore create
            PurchaseRequisitionDetails::where('requisition_id', $requisition->id)->delete();

            foreach ($request->item_id as $key => $itemId) {
                if ($itemId) {
                    PurchaseRequisitionDetails::create([
                        'requisition_id' => $requisition->id,
                        'item_id'        => $itemId,
                        'quantity'       => $request->qty[$key] ?? 0,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('purchase-pendding-requisition.index')
                ->with('status', 'Requisition Updated Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Update Requisition Failed', 'Some thing went wrong!');
            return redirect()->back();
        }
    }
    public function details($id)
    {

        $data = PurchaseRequisition::with('details', 'requstedBy', 'supplier')->findOrFail($id);

        return view('purchase_requisition.details', compact('data'));
    }
    public function print($id)
    {
        $data = PurchaseRequisition::with('details', 'requstedBy', 'supplier')->findOrFail($id);

        return view('purchase_requisition.print', compact('data'));
    }
    public function reject(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:purchase_requisitions,id',
        ]);

        $requisition = PurchaseRequisition::find($request->id);
        $requisition->status = 1; // Rejected
        $requisition->save();

        return response()->json(['success' => 'Purchase requisition rejected successfully.']);
    }

    public function create()
    {
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'item_purchase_requsition';
        $data['item_category_data']     = PurchaseItemCategory::where('status', 1)->get();
        $data['item_data']              = PurchaseItem::where(['company_id' => Session::get('company_id'), 'status' => 1])->with('company')->get();
        $data['suppliers']              = CattelSupplier::where('status', 1)->get();
        return view('purchase_requisition.create', $data);
    }





    public function store(Request $request)
    {

        $request->validate([
            'item_id'       => 'required|array',
            'item_id.*'     => 'required|exists:purchase_items,id',
            'qty'           => 'required|array',
            'qty.*'         => 'required|numeric',
            'date'          => 'required|date',
            // 'attachment'    => 'nullable||max:255',
        ]);

        try {
            DB::beginTransaction();


            $latestRequisition = PurchaseRequisition::latest()->first();

            $ref_no = $latestRequisition
                ? 'PR-' . str_pad($latestRequisition->id + 1, 4, '0', STR_PAD_LEFT)
                : 'PR-0001';
            $requsition = PurchaseRequisition::create([
                'company_id'       => Session::get('company_id'),
                'ref_no'           => $ref_no,
                'total_quantity'   => $request->total_qty,
                'purchase_quantity' => 0,
                'requisition_date' => $request->date,
                'status'           => 2,
                'purchase_status'  => 0,
                'created_by'       => auth()->user()->id,
            ]);
            $items = $request->input('item_id', []);
            $qtyies = $request->input('qty', []);
            if (!empty($items)) {
                foreach ($items as $key => $itemId) {
                    if (isset($items[$key]) && $items[$key] != null) {
                        $qty   = $qtyies[$key] ?? 0;
                        PurchaseRequisitionDetails::create([
                            'requisition_id'  => $requsition->id,
                            'item_id'         => $itemId,
                            'quantity'       => $qty
                        ]);
                    }
                }
            }

            DB::commit();
            // return response()->json(['success' => true, 'message' => 'Data added Successfully!',]);
            $msg = "Requsition Added Successfully.";
            return redirect()->route('purchase-pendding-requisition.index')->with('status', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Create Requsition Failed', 'Some thing went wrong!');
            return redirect()->back();
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Something went wrong! Please try again.',
            //     'error' => $e->getMessage() // optional, for debugging
            // ], 500);
        }
    }
}
