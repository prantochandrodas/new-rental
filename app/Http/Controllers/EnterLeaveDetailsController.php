<?php

namespace App\Http\Controllers;

use App\Models\Floor;
use App\Models\Meter;
use App\Models\Property;
use App\Models\RentalBill;
use App\Models\Renter;
use App\Models\RenterLeaveDetails;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EnterLeaveDetailsController extends Controller
{
    public function index(Request $request)
    {

        $data['main_menu']              = 'renter-setting';
        $data['child_menu']             = 'leave-details';

        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->orderByDesc('id')->get();
        $data['renters']         = Renter::where(['company_id' => Session::get('company_id')])->get();
        $data['units']         = Unit::where(['company_id' => Session::get('company_id')])->get();

        $data['meters']         = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $renter_data              = RenterLeaveDetails::with('renter', 'property', 'floor', 'unit');
        // dd($renter_data);
        $where = array();
        if ($request->filter_property_id) {
            $where['property_id'] = $request->filter_property_id;
            $renter_data = $renter_data->where('property_id', '=', $request->filter_property_id);
        }
        if ($request->filter_floor) {
            $where['floor_id'] = $request->filter_floor;
            $renter_data = $renter_data->where('floor_id', '=', $request->filter_floor);
        }

        if ($request->filter_unit) {
            $renter_data->when($request->filter_unit, function ($q, $filter_unit) {
                $q->where('unit_id', $filter_unit);
            });
        }
        // if ($request->start_date) {
        //     $where['start_date'] = $request->start_date;
        //     $renter_data = $renter_data->whereDate('created_at', '>=', $request->start_date);
        // }

        // if ($request->end_date) {
        //     $where['end_date'] = $request->end_date;
        //     $renter_data = $renter_data->whereDate('created_at', '<=', $request->end_date);
        // }

        $renter_data = $renter_data->orderBy('id', 'desc')->paginate(20);
        $renter_data->appends($where);
        $data['renter_data'] = $renter_data;

        return view('rental_management.renter-leave-details.index', $data);
    }


    public function save_renter_leave_details(Request $request)
    {

        $request->validate([
            'property_id' => 'required',
            'floor_id' => 'required',
            'unit_id' => 'required',
            'renter_id' => 'required',
            'hidden_rent_start_date' => 'required',
            'rent_end_date' => 'required',
        ]);


        RenterLeaveDetails::create([
            'property_id'    => $request->filter_property_id,
            'floor_id'       => $request->filter_floor,
            'unit_id'        => $request->unit_id,
            'renter_id'      => $request->renter_id,
            'rent_start_date' => $request->hidden_rent_start_date,
            'rent_end_date'  => $request->rent_end_date,
            'advance_left'   => $request->hidden_advance_left,
            'current_due'    => $request->hidden_current_due,
        ]);




        return redirect()->route('enter-leave-details')->with('modal_message', 'data inserted successfully');
    }

    public function update_leave_details(Request $request, $id)
    {
        $findRenterLeaveDetails = RenterLeaveDetails::find($id);
        $findRenterLeaveDetails->rent_end_date = $request->rent_end_date;
        $findRenterLeaveDetails->update();
        return redirect()->route('enter-leave-details')->with('modal_message', 'data updated successfully');
    }

    public function edit($id)
    {
        $info = RenterLeaveDetails::with('renter')->find($id);

        $properties = Property::all();
        $selectedPropertyId = $info->property_id;
        $floors = Floor::where('property_id', $selectedPropertyId)->get();
        $selectedFloorId = $info->floor_id;
        $units = Unit::where('floor_id', $selectedFloorId)->get();
        $selectedUnit = $info->unit_id;
        $renters = Renter::where('unit_id', $selectedUnit)->get();
        $selectedRenterId = $info->renter_id;


        $data['properties'] = $properties;
        $data['selectedPropertyId'] = $info->property_id;
        $data['floors'] = $floors;
        $data['selectedFloorId'] = $selectedFloorId;
        $data['units'] = $units;
        $data['selectedUnit'] = $selectedUnit;
        $data['renters'] = $renters;
        $data['selectedRenterId'] = $selectedRenterId;
        $data['info_id'] = $info->id;
        $currentDue = RentalBill::where('renter_id', $info->renter_id)->sum('due_amount');
        $data['info'] = $info;
        $data['currentDue'] = $currentDue;
        return view('rental_management.renter-leave-details.edit', $data);
    }


    public function toggleStatus($id)
    {
        try {
            DB::beginTransaction();
            $renterLeaveDetails = RenterLeaveDetails::find($id);

            $findRenter = Renter::find($renterLeaveDetails->renter_id);

            if ($findRenter->status == 1) {
                $findUnit = Unit::find($findRenter->unit_id);
                $findUnit->current_status = 1;
                $findUnit->update();


                $findRenter = Renter::find($renterLeaveDetails->renter_id);
                $findRenter->status = 0;
                $findRenter->update();
            } else {
                $newRenter = Renter::find($renterLeaveDetails->renter_id);

                $unit = Unit::find($renterLeaveDetails->unit_id);

                if ($unit->renter_id !== null) {
                    $findRenter = Renter::where('id', $unit->renter_id)->where('status', 1)->first();
                    if ($findRenter) {

                        $findRenter->status = 0;
                        $findRenter->update();
                    }
                    $unit->renter_id = $newRenter->id;
                    $unit->current_status = 2;
                    $newRenter->status = 1;
                    $newRenter->update();
                    $unit->update();
                } else {
                    $unit->renter_id = $newRenter->id;
                    $unit->current_status = 2;
                    $unit->update();
                    $newRenter->status = 1;
                    $newRenter->update();
                }
            }
            DB::commit();
            return redirect()->back()->with('success', 'Renter status updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the status.');
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();
            $renterLeaveDetails = RenterLeaveDetails::find($id);
            $findRenter = Renter::find($renterLeaveDetails->renter_id);
            if ($findRenter->status == 1) {
                $renterLeaveDetails->delete();
                DB::commit();
                // Uncomment the following lines if you want to return a JSON response
                return response()->json([
                    'success' => true,
                    'message' => 'Data Removed Successfully .....',
                ]);
            } else {
                $newRenter = Renter::find($renterLeaveDetails->renter_id);

                $unit = Unit::find($renterLeaveDetails->unit_id);

                if ($unit->renter_id !== null) {
                    $findRenter = Renter::where('id', $unit->renter_id)->where('status', 1)->first();
                    if ($findRenter) {

                        $findRenter->status = 0;
                        $findRenter->update();
                    }
                    $unit->renter_id = $newRenter->id;
                    $unit->current_status = 2;
                    $newRenter->status = 1;
                    $newRenter->update();
                    $unit->update();
                    $renterLeaveDetails->delete();
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => 'Data Removed Successfully .....',
                    ]);
                } else {
                    $unit->renter_id = $newRenter->id;
                    $unit->current_status = 2;
                    $unit->update();
                    $newRenter->status = 1;
                    $newRenter->update();
                    $renterLeaveDetails->delete();
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => 'Data Removed Successfully .....',
                    ]);
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while updating the status.');
        }
    }
}
