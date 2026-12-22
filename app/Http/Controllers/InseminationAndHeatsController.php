<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\InseminationAndHeat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class InseminationAndHeatsController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'inseminations_heat_management';
        $data['child_menu']             = 'inseminations_heat_list';
        $data['cattels']                = Cattel::where('status', 1)->get();
        return view('insemination_and_heat.index', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = InseminationAndHeat::with(['cattel'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->addColumn('cattel', function ($row) {
                    return $row->cattel ? $row->cattel->code : '';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $deleteUrl = route('insemination-heat.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm  btn-success mr-2 rounded" >  <i class="fas fa-edit"></i></button>';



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
                        . $editBtn .  $deleteBtn   .
                        '</div>';
                })
                ->rawColumns(['action', 'cattel'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'cattel_id'     => 'required|exists:cattels,id',
            'date'          => 'required|date',
            'time'          => 'required|date_format:H:i',
            'heat_date'     => 'required|date',
            'heat_time'     => 'required|date_format:H:i',
        ]);

        try {
            DB::beginTransaction();


            InseminationAndHeat::create([
                'cattel_id'         => $request->cattel_id,
                'insemination_date' => $request->date,
                'insemination_time' => $request->time,
                'heat_date'         => $request->heat_date,
                'heat_time'         => $request->heat_time,
                'created_by'        => auth()->user()->id,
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
        $data['data'] = InseminationAndHeat::findOrFail($id);
        $data['cattels']  = Cattel::where('status', 1)->get();
        return view('insemination_and_heat.edit', $data);
    }
    public function testAlert()
    {
        Alert::success('Test', 'Alert is working');
        return redirect()->back();
    }
    public function distroy(Request $request, $id)
    {

        try {
            DB::beginTransaction();
            $find = InseminationAndHeat::findOrFail($id);
            $find->delete();

            $msg = "Delete  Successfully.";
            return redirect()->back()->with('status', $msg);
        } catch (\Exception $e) {
            $msg = "Data Not Inserted";
            $request->session()->flash('warning', $msg);
            return redirect()->back();
        }
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'cattel_id'     => 'required|exists:cattels,id',
            'date'          => 'required|date',
            'time'          => 'required|date_format:H:i',
            'heat_date'     => 'required|date',
            'heat_time'     => 'required|date_format:H:i',
        ]);


        try {
            DB::beginTransaction();



            $find = InseminationAndHeat::find($id);



            $data = [
                'cattel_id'         => $request->cattel_id,
                'insemination_date' => $request->date,
                'insemination_time' => $request->time,
                'heat_date'         => $request->heat_date,
                'heat_time'         => $request->heat_time,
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

    // public function toggleStatus(Request $request)
    // {

    //     $data = CattelCategory::find($request->id);
    //     if ($data) {
    //         $data->status = !$data->status;
    //         $data->save();
    //         return response()->json(['success' => true, 'status' => $data->status]);
    //     }
    //     return response()->json(['success' => false], 404);
    // }
}
