<?php

namespace App\Http\Controllers;

use App\Models\ByProductItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ByProductItemController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'inventory_management';
        $data['child_menu']             = 'item';

        return view('by_product_item.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = ByProductItem::orderBy('created_at', 'desc')->get();

            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })


                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('by-product-item.edit', $row->id);
                    $deleteUrl = route('by-product-item.distroy', $row->id);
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
            'unit'          => 'required',
            'name'          => 'required|string|max:255',
            'rate'          => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();


            ByProductItem::create([
                'unit'         => $request->unit,
                'name'            => $request->name,
                'rate'            => $request->rate ?? 0,
                'status'          => 1,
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
        $data['data']                   = ByProductItem::findOrFail($id);

        return view('by_product_item.edit', $data);
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'unit'          => 'required',
            'name'          => 'required|string|max:255',
            'rate'          => 'nullable|numeric',
        ]);



        try {
            DB::beginTransaction();



            $find = ByProductItem::find($id);

            $status = 0;
            if (!$request->status) {
                $status = 0;
            } else {
                $status = $request->status;
            }

            $data = [
                'unit'         => $request->unit,
                'name'            => $request->name,
                'rate'            => $request->rate ?? 0,
                'status'         => $status,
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

        $data = ByProductItem::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}