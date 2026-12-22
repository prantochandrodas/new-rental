<?php

namespace App\Http\Controllers;

use App\Models\Floor;
use App\Models\Property;
use App\Imports\PhoneNumberImport;
use App\Models\Renter;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class SendMessageController extends Controller
{
    public function greetings()
    {
        $data['main_menu']      = 'voucher';
        $data['child_menu']     = 'send_message';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        return view('rental_management.send_message.index', $data);
    }

    public function send(Request $request)
    {

        $request->validate([
            'message' => 'required'
        ]);
        $renter_data = Renter::with('company', 'property', 'unit', 'floor', 'otherDetails', 'RenterAddress')
            ->where(['company_id' => Session::get('company_id')])->where('status', 1);

        if ($request->filter_property_id) {
            $renter_data->where('property_id', $request->filter_property_id);
        }
        if ($request->filter_floor) {
            $renter_data->where('floor_id', $request->filter_floor);
        }
        if ($request->filter_unit) {
            $renter_data->where('unit_id', $request->filter_unit);
        }
        if ($request->filter_renter_id) {
            $renter_data->where('id', $request->filter_renter_id);
        }

        // Get all results
        $renter_data = $renter_data->orderBy('id', 'desc')->get();
        // dd($renter_data);
        // Loop through and send messages
        foreach ($renter_data as $renter) {

            send_bl_sms($renter->phone, $request->message);
        }


        // dd($request->all());
        if ($request->hasFile('excel_file')) {
            // এক্সেল ফাইল থেকে ফোন নম্বর নিয়ে আসা
            $importedNumbers = Excel::toCollection(new PhoneNumberImport, $request->file('excel_file'))->flatten();
            // dd($importedNumbers);
            // শুধু একটি ফোন নম্বর থাকলে সেটি পাঠানোর জন্য
            foreach ($importedNumbers as $phoneNumber) {

                send_bl_sms($phoneNumber, $request->message); // পাঠানো হবে

            }
        }


        return redirect()->back()->with('modal_message', 'message send successfully');
    }
}
