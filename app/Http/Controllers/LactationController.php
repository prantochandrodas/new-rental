<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\LactationRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class LactationController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'cattel_management';
        $data['child_menu']             = 'lactation_record';
        $data['cattel']                  = Cattel::where('status', 1)->where('category_id', 1)->get();
        return view('lactation_record.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = LactationRecord::with('cattel')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->addColumn('cattel', function ($row) {
                    return $row->cattel ? $row->cattel->code : 'N/A';
                })
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm btn-success mr-2 rounded"><i class="fas fa-edit"></i></button>';

                    $toggleBtn = $row->status
                        ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1" title="Deactivate"><i class="fa fa-arrow-down"></i></button>'
                        : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1" title="Activate"><i class="fa fa-arrow-up"></i></button>';

                    return '<div class="d-flex align-items-center justify-content-center mb-2">'
                        . $editBtn
                        . $toggleBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'type'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'cattel_id' => 'required|exists:cattels,id',
            'start_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();


            $count = LactationRecord::where('cattel_id', $request->cattel_id)->count();
            LactationRecord::create([
                'cattel_id'       => $request->cattel_id,
                'start_date'      => $request->start_date,
                'lactation_no'    => $count + 1,
                'status'          => 1,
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

        $data    = LactationRecord::findOrFail($id);
        $cattel  = Cattel::where('status', 1)->where('category_id', 1)->get();
        return view('lactation_record.edit', compact('data', 'cattel'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'cattel_id'  => 'required|exists:cattels,id',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        try {
            DB::beginTransaction();

            $find = LactationRecord::findOrFail($id);

            // end_date dile lactation bondo, tai status 0
            if (!empty($request->end_date)) {
                $status = 0;
            } else {
                $status = $request->status ? $request->status : 0;
            }

            $data = [
                'cattel_id'  => $request->cattel_id,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'status'     => $status,
            ];
            $find->update($data);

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
        $data = LactationRecord::find($request->id);

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Record not found!'], 404);
        }

        $data->status = $data->status ? 0 : 1;



        $data->save();

        return response()->json([
            'success' => true,
            'status'  => $data->status,
            'message' => $data->status ? 'Lactation activated successfully.' : 'Lactation deactivated successfully.',
        ]);
    }
}
