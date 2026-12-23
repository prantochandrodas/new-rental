<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Cattel;
use App\Models\CattelBreed;
use App\Models\CattelCategory;
use App\Models\CattelChild;
use App\Models\Fund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class CattelChildController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'cattel_management';
        $data['child_menu']             = 'cattel_child';
        $data['categories']             = CattelCategory::where('status', 1)->get();
        $data['breeds']                 = CattelBreed::where('status', 1)->get();
        $data['cattels']                = Cattel::where('status', 1)->get();
        $lastCattel = CattelChild::latest('id')->first();
        $nextNumber = $lastCattel ? ((int) $lastCattel->id + 1) : 1;
        $year = date('Y'); // 2026
        $data['cattel_code'] = 'CATCH' . $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('cattel_child.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = CattelChild::with(['parent', 'insemination', 'parent.breed', 'parent.category'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('category', function ($row) {
                    return $row->parent->category ? $row->parent->category->name : '';
                })
                ->addColumn('breed', function ($row) {
                    return $row->parent->breed ? $row->parent->breed->name : '';
                })
                ->addColumn('insemination_no', function ($row) {
                    return $row->insemination ? $row->insemination->qunick_no : '';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('cattel-child.edit', $row->id);
                    $deleteUrl = route('cattel-child.distroy', $row->id);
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
                ->rawColumns(['action', 'status', 'supplier', 'category', 'breed', 'insemination_no'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'code'          => 'required|unique:cattels,code',
            'cattel_id'     => 'required|exists:cattels,id',
            'birth_date'    => 'nullable|date',
            'weight'        => 'required|numeric',
            'price'         => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();
            $cattelParent = Cattel::find($request->cattel_id);

            $cattelChild =    CattelChild::create([
                'cattel_id'           => $request->cattel_id,
                'code'                => $request->code,
                'birth_date'          => $request->birth_date,
                'color'               => $request->color,
                'animal_teeth'        => $request->animal_teeth,
                'price'               => $request->price,
                'weight'              => $request->weight,
                'note'                => $request->note,
                'details'             => $request->details,
                'mother_details'      => $request->mother_details,
                'created_by'          => auth()->user()->id,
            ]);

            $lastCattel = Cattel::latest('id')->first();
            $nextNumber = $lastCattel ? ((int) $lastCattel->id + 1) : 1;
            $year = date('Y'); // 2026
            $cattel_code = 'CAT' . $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            Cattel::create([
                'code'            => $cattel_code,
                'supplier_id'     =>  null,
                'breed_id'        => $cattelParent->breed_id,
                'weight'          => $request->weight,
                'color'           => $request->color,
                'details'         => $request->details,
                'mother_details'  => $request->mother_details,
                'animal_teeth'    => $request->animal_teeth,
                'price'           => $request->price ?? 0,
                'note'            => $request->note,
                'date_of_birth'   => $request->birth_date,
                'purchase_date'   => $request->birth_date,
                'status'          => 1,
                'paymentStatus'   => 1,
                'created_form_id' =>  $cattelChild->id,
                'company_id'      => session()->get('company_id'),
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
        $data = [];

        $data['cattel']                 = CattelChild::findOrFail($id);
        $data['cattels']                = Cattel::where('status', 1)->get();
        return view('cattel_child.edit', $data);
    }


    public function update(Request $request, $id)
    {



        $request->validate([
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'code'          => 'required|unique:cattel_children,code,' . $id,
            'cattel_id'     => 'required|exists:cattels,id',
            'birth_date'    => 'nullable|date',
            'weight'        => 'required|numeric',
            'price'         => 'required|numeric',
        ]);


        try {
            DB::beginTransaction();
            $find = CattelChild::find($id);


            // kena bachcha paid hole dam shudhu SuperAdmin bodlate parbe
            $linked = Cattel::where('created_form_id', $find->id)->first();
            if ($linked && $linked->supplier_id && $linked->paymentStatus == 1
                && auth()->user()->role != 'SuperAdmin' && (float) $request->price != (float) $find->price) {
                DB::rollBack();
                return response()->json(['errors' => ['price' => ['পেমেন্ট হয়ে গেছে, দাম শুধু SuperAdmin বদলাতে পারবে।']]], 422);
            }

            $status = 0;
            if (!$request->status) {
                $status = 0;
            } else {
                $status = $request->status;
            }

            $data = [
                'cattel_id'           => $request->cattel_id,
                'code'                => $request->code,
                'birth_date'          => $request->birth_date,
                'color'               => $request->color,
                'animal_teeth'        => $request->animal_teeth,
                'price'               => $request->price,
                'weight'              => $request->weight,
                'note'                => $request->note,
                'details'             => $request->details,
                'mother_details'      => $request->mother_details,
                'updated_by'          => auth()->user()->id,
            ];

            $oldBirthDate = $find->birth_date;
            if ($request->hasFile('image')) {
                $data['image'] = uploadImage($request->file('image'), 'cattel', 'cattel');
            }
            $find->update($data);

            $findParent = Cattel::where('created_form_id', $find->id)->first();
            $cattelParent = Cattel::find($request->cattel_id);
            $newData   = [
                'category_id'     => $cattelParent->category_id,
                'breed_id'        => $cattelParent->breed_id,
                'weight'          => $request->weight,
                'color'           => $request->color,
                'details'         => $request->details,
                'mother_details'  => $request->mother_details,
                'animal_teeth'    => $request->animal_teeth,
                'price'           => $request->price,
                'note'            => $request->note,
                'date_of_birth'   => $request->birth_date,
                // mayer sathe kena bachchar purchase_date bodlabe na
                'purchase_date'   => $findParent->purchase_date == $oldBirthDate ? $request->birth_date : $findParent->purchase_date,
                'status'          => $status,
                'updated_by'      => auth()->user()->id,
            ];
            if (isset($data['image'])) {
                $newData['image'] = $data['image'];
            }
            $findParent->update($newData);
            if ($findParent->supplier_id && $findParent->payment) {
                $findParent->payment->update(['amount' => $request->price]);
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

    public function toggleStatus(Request $request)
    {

        $data = CattelChild::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}