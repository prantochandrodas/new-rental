<?php

namespace App\Http\Controllers;

use App\Models\PurchaseItem;
use App\Models\PurchaseItemCategory;
use App\Models\PurchaseItemUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class PurchaseItemController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'item';
        $data['categories']             = PurchaseItemCategory::where('status', 1)->get();
        $data['units']                  = PurchaseItemUnit::where('status', 1)->get();
        return view('item_list.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseItem::with(['unit', 'category', 'currentStock'])->orderBy('created_at', 'desc')->get();

            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('unit', function ($row) {
                    return $row->unit ? $row->unit->name : '';
                })
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '';
                })
                ->addColumn('current_stock', function ($row) {
                    return optional($row->currentStock)->stock ?? 0;
                })

                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('item.edit', $row->id);
                    $deleteUrl = route('item.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm  btn-success mr-2 rounded" >  <i class="fas fa-edit"></i></button>';

                    $toggleIcon = $row->status
                        ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa fa-arrow-down"></i> </button>'  // Active: Show red "disable" icon
                        : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    $toggleBtn =  $toggleIcon;

                    $deleteBtn = '<form action="' . $deleteUrl . '" method="POST">
                            ' . $csrfToken . '
                            ' . $method . '
                            <button type="submit" class="delete btn btn-danger btn-sm" style="padding:8px;">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">
                                        <path d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    </button>
                        </form>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn  . $toggleBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'unit', 'category', 'current_stock'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'category_id'   => 'required|exists:purchase_item_categories,id',
            'unit_id'       => 'required|exists:purchase_item_units,id',
            'name'          => 'required|string|max:255',
            'price'         => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();


            PurchaseItem::create([
                'category_id'     => $request->category_id,
                'unit_id'         => $request->unit_id,
                'name'            => $request->name,
                'purchase_price'  => $request->price ?? 0,
                'minimum_stock'   => $request->minimum_stock ?? 0,
                'status'          => 1,
                'company_id'      => Session::get('company_id'),
                'created_by'      => auth()->user()->id,
            ]);


            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data added Successfully!',]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }

    public function edit($id)
    {
        $data                           = [];
        $data['data']                   = PurchaseItem::findOrFail($id);
        $data['categories']             = PurchaseItemCategory::where('status', 1)->get();
        $data['units']                  = PurchaseItemUnit::where('status', 1)->get();
        return view('item_list.edit', $data);
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'category_id'   => 'required|exists:purchase_item_categories,id',
            'unit_id'       => 'required|exists:purchase_item_units,id',
            'name'          => 'required|string|max:255',
            'price'         => 'nullable|numeric',
        ]);



        try {
            DB::beginTransaction();



            $find = PurchaseItem::find($id);

            $status = 0;
            if (!$request->status) {
                $status = 0;
            } else {
                $status = $request->status;
            }

            $data = [
                'category_id'    => $request->category_id,
                'unit_id'        => $request->unit_id,
                'name'           => $request->name,
                'minimum_stock'  => $request->minimum_stock,
                'purchase_price' => $request->price ?? 0,
                'status'         => $status,
                'company_id'     => Session::get('company_id'),
                'updated_by'     => auth()->user()->id,
            ];
            $find->update($data);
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

    public function toggleStatus(Request $request)
    {

        $data = PurchaseItem::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
