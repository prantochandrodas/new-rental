<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\CattelHeat;
use App\Models\CattelInsemination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class HeatController extends Controller
{
    public function index()
    {
        $data['main_menu'] = 'cattel_management';
        $data['child_menu']             = 'heat_list';
        $data['cattels']                = Cattel::where('status', 1)->where('category_id', 1)->get();

        return view('heat.index', $data);
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = CattelHeat::with('cattel')
                ->orderBy('date', 'desc')
                ->get()
                ->groupBy('cattel_id')
                ->map(function ($heats) {
                    $latest = $heats->first(); // সবচেয়ে নতুন হিট
                    return (object) [
                        'cattel'     => $latest->cattel ? $latest->cattel->code : '',
                        'total_heat' => $heats->count(),
                        'status'     => $latest->status,
                        'heats'      => $heats,
                    ];
                })
                ->values();

            return DataTables::of($data)
                ->addColumn('heat_list', function ($row) {
                    $html = '<table class="table table-sm table-bordered mb-0">';
                    foreach ($row->heats as $h) {
                        $badge = match ((int) $h->status) {
                            1 => '<span class="badge bg-warning">Pending</span>',
                            2 => '<span class="badge bg-info">Delivered</span>',
                            3 => '<span class="badge bg-danger">Miscarriage</span>',
                            default => '',
                        };
                        $date = $h->date ? \Carbon\Carbon::parse($h->date)->format('d/m/Y (h:i A)') : '';
                        $html .= '<tr>
                        <td>' . $h->heat_no . '</td>
                        <td>' . $date . '</td>
                        <td>' . $badge . '</td>
                        <td><button data-id="' . $h->id . '" class="edit btn btn-sm btn-success rounded">
                            <i class="fas fa-edit"></i></button></td>
                    </tr>';
                    }
                    return $html . '</table>';
                })
                ->editColumn('status', function ($row) {
                    return match ((int) $row->status) {
                        1 => '<span class="badge bg-warning">Pending</span>',
                        2 => '<span class="badge bg-info">Delivered</span>',
                        3 => '<span class="badge bg-danger">Miscarriage</span>',
                        default => '',
                    };
                })
                ->rawColumns(['heat_list', 'status'])
                ->make(true);
        }
    }
    // public function getdata(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data = CattelHeat::with(['cattel'])->orderBy('created_at', 'desc')->get();
    //         return DataTables::of($data)
    //             ->addColumn('cattel', function ($row) {
    //                 return $row->cattel ? $row->cattel->code : '';
    //             })
    //             ->editColumn('status', function ($row) {

    //                 if ($row->status == 1) {
    //                     return '<span class="badge bg-warning">Pending</span>';
    //                 } elseif ($row->status == 2) {
    //                     return '<span class="badge bg-info">Delivered</span>';
    //                 } elseif ($row->status == 3) {
    //                     return '<span class="badge bg-danger">Miscarriage</span>';
    //                 }
    //             })
    //             ->addColumn('action', function ($row) {
    //                 $deleteBtn = '';
    //                 $editBtn = '';
    //                 $deleteUrl = route('heat.distroy', $row->id);
    //                 $csrfToken = csrf_field();
    //                 $method = method_field('DELETE');
    //                 $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm  btn-success mr-2 rounded" >  <i class="fas fa-edit"></i></button>';



    //                 $deleteBtn = '<form action="' . $deleteUrl . '" method="POST">
    //                         ' . $csrfToken . '
    //                         ' . $method . '
    //                         <button type="submit" class="delete btn btn-danger btn-sm" style="padding:8px;">
    //                         <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">
    //                                     <path d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
    //                                 </svg>
    //                                 </button>
    //                     </form>';
    //                 return '<div class="d-flex align-items-center  mb-2">'
    //                     . $editBtn   .
    //                     '</div>';
    //             })
    //             ->rawColumns(['action', 'cattel', 'status'])
    //             ->make(true);
    //     }
    // }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'cattel_id'     => 'required|exists:cattels,id',
    //         'date'          => 'required',
    //     ]);

    //     $lastHeat = CattelHeat::latest('id')->first();
    //     $nextNumber = $lastHeat ? ((int) $lastHeat->id + 1) : 1;
    //     $year = date('Y'); // 2026
    //     $code = 'HEAT' . $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    //     try {
    //         DB::beginTransaction();


    //         CattelHeat::create([
    //             'cattel_id'       => $request->cattel_id,
    //             'heat_no'         =>  $code,
    //             'date'            => $request->date,
    //             'created_by'      => auth()->user()->id,
    //         ]);


    //         DB::commit();
    //         return response()->json(['success' => true, 'message' => 'Data added Successfully!',]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Something went wrong! Please try again.',
    //             'error' => $e->getMessage() // optional, for debugging
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        $request->validate([
            'cattel_id' => 'required|exists:cattels,id',
            'date'      => 'required',
        ]);

        try {
            DB::beginTransaction();
            $lastHeat = CattelHeat::where('cattel_id', $request->cattel_id)
                ->latest('id')
                ->first();

            if ($lastHeat) {
                $inseminations = CattelInsemination::where('heat_id', $lastHeat->id)->get();

                if ($inseminations->count() > 0) {
                    $hasStatusFour = $inseminations->contains('status', 4);
                    if (!$hasStatusFour) {
                        CattelInsemination::where('heat_id', $lastHeat->id)
                            ->update([
                                'miscarriage_date'  =>  $request->date,
                                'possible_delivery_date' => null,
                                'updated_by'        => auth()->user()->id,
                                'status'            => 3
                            ]);
                        $lastHeat->status = 3;
                        $lastHeat->update();
                    }
                } else {
                    $lastHeat->status = 3;
                    $lastHeat->update();
                }
            }
            $lastHeatGlobal = CattelHeat::latest('id')->first();
            $nextNumber = $lastHeatGlobal ? ($lastHeatGlobal->id + 1) : 1;
            $year = date('Y');

            $code = 'HEAT' . $year . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            CattelHeat::create([
                'cattel_id'  => $request->cattel_id,
                'heat_no'    => $code,
                'date'       => $request->date,
                'status'     => 1,
                'created_by' => auth()->user()->id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data added Successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $data = [];
        $data['data']        = CattelHeat::findOrFail($id);
        $data['cattels']     = Cattel::where('status', 1)->where('category_id', 1)->get();
        return view('heat.edit', $data);
    }

    public function distroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $find = CattelHeat::findOrFail($id);
            $find->delete();
            DB::commit();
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
            'date'          => 'required',
        ]);


        try {
            DB::beginTransaction();



            $find = CattelHeat::find($id);



            $data = [
                'cattel_id'       => $request->cattel_id,
                'date'            => $request->date,
                'time'            => $request->time,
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
