<?php

namespace App\Http\Controllers;

use App\Models\CattelBreed;
use App\Models\SemenInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SemenInformationController extends Controller
{
    public function index()
    {
        $data['main_menu']  = 'cattel_management';
        $data['child_menu'] = 'semen_information';
        $data['breeds']     = CattelBreed::where('status', 1)->orderBy('name')->get();
        return view('cow_farm.semen_information.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = SemenInformation::with('breed')->orderBy('created_at', 'desc')->get();

            return DataTables::of($data)
                ->addColumn('breed_name', function ($row) {
                    return $row->breed->name ?? '-';
                })
                ->editColumn('semen_percentage', function ($row) {
                    return rtrim(rtrim(number_format($row->semen_percentage, 2), '0'), '.') . ' %';
                })
                ->editColumn('status', function ($row) {
                    return $row->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm btn-success mr-2 rounded"><i class="fas fa-edit"></i></button>';

                    $toggleBtn = $row->status
                        ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa fa-arrow-down"></i></button>'
                        : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa fa-arrow-up"></i></button>';

                    return '<div class="d-flex align-items-center justify-content-center mb-2">' . $editBtn . $toggleBtn . '</div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name'     => 'required|string|max:255',
            'cattel_breed_id'  => 'required|exists:cattel_breeds,id',
            'semen_percentage' => 'required|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            SemenInformation::create([
                'company_name'     => $request->company_name,
                'cattel_breed_id'  => $request->cattel_breed_id,
                'semen_percentage' => $request->semen_percentage,
                'status'           => 1,
                'created_by'       => auth()->user()->id,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data added Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($id)
    {
        $data   = SemenInformation::findOrFail($id);
        $breeds = CattelBreed::where('status', 1)
            ->orWhere('id', $data->cattel_breed_id) // keep current breed even if inactive
            ->orderBy('name')
            ->get();

        return view('cow_farm.semen_information.edit', compact('data', 'breeds'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'company_name'     => 'required|string|max:255',
            'cattel_breed_id'  => 'required|exists:cattel_breeds,id',
            'semen_percentage' => 'required|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            $find = SemenInformation::findOrFail($id);
            $find->update([
                'company_name'     => $request->company_name,
                'cattel_breed_id'  => $request->cattel_breed_id,
                'semen_percentage' => $request->semen_percentage,
                'status'           => $request->status ? 1 : 0,
                'updated_by'       => auth()->user()->id,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function toggleStatus(Request $request)
    {
        $data = SemenInformation::find($request->id);
        if ($data) {
            $data->status     = !$data->status;
            $data->updated_by = auth()->user()->id;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status, 'message' => 'Status updated successfully.']);
        }
        return response()->json(['success' => false], 404);
    }
}
