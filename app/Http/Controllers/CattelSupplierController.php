<?php

namespace App\Http\Controllers;

use App\Models\CattelSupplier;
use App\Models\SupplierType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class CattelSupplierController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'basic_settings';
        $data['child_menu']             = 'cattel_supplier';
        $data['type']                  = SupplierType::where('status', 1)->get();
        return view('cattel_supplier.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = CattelSupplier::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->addColumn('type', function ($row) {
                    return $row->supplierType ? $row->supplierType->name : 'N/A';
                })
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('cattel-supplier.edit', $row->id);
                    $deleteUrl = route('cattel-supplier.distroy', $row->id);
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
                ->rawColumns(['action', 'status', 'type'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'type' => 'required|exists:supplier_types,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'contact_number' => 'required|string|max:255',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = uploadImage($file, 'supplier', 'supplier');
                $image = $file_name;
            }

            CattelSupplier::create([
                'type_id'         => $request->type,
                'name'            => $request->name,
                'email'           => $request->email,
                'contact_number'  => $request->contact_number,
                'address'         => $request->address,
                'image'           => $image,
                'opening_balance' => 0,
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

        $data = CattelSupplier::findOrFail($id);
        $type   = SupplierType::where('status', 1)->get();
        return view('cattel_supplier.edit', compact('data', 'type'));
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'type' => 'required|exists:supplier_types,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'contact_number' => 'required|string|max:255',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        try {
            DB::beginTransaction();



            $find = CattelSupplier::find($id);

            $status = 0;
            if (!$request->status) {
                $status = 0;
            } else {
                $status = $request->status;
            }
            $image = $find->image;

            if ($request->hasFile('image')) {
                if ($find->image) {
                    $oldPhotoPath = 'uploads/supplier/' . $find->image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }

                // Upload new photo
                $file = $request->file('image');
                $file_name = uploadImage($file, 'supplier', 'supplier');
                $image = $file_name;
            }

            $data = [
                'type_id'        => $request->type,
                'name'           => $request->name,
                'email'          => $request->email,
                'contact_number' => $request->contact_number,
                'address'        => $request->address,
                'image'          => $image,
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

        $data = CattelSupplier::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}