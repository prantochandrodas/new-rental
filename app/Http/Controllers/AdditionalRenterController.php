<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use App\Models\AdditionalRenter;
use App\Models\AdditionalRenterAdvanceDetails;
use App\Models\Floor;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\Income;
use App\Models\Property;
use App\Models\Renter;
use App\Models\RenterAddress;
use App\Models\RenterOtherDetails;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Company;

class AdditionalRenterController extends Controller
{
    public function getRenterAdvance($id)
    {
        $renter = AdditionalRenter::with('details')->find($id);

        if (!$renter) {
            return response()->json(['error' => 'Renter not found'], 404);
        }

        $totalPaid = $renter->details->sum('paid_advance_amount');
        $due = $renter->advance - $totalPaid;

        return response()->json([
            'total_advance' => $renter->advance,
            'due' => $due
        ]);
    }
    public function renter_status($id)
    {
        $renter = AdditionalRenter::find($id);
        $renter->status = 1;
        $renter->update();


        $renterAdvancePayment = AdditionalRenterAdvanceDetails::where('renter_id', $id)->sum('paid_advance_amount');



        // Unit::where('id', $renter->unit_id)
        //     ->where('company_id', Session::get('company_id'))
        //     ->update([
        //         'current_status' => 1
        //     ]);

        $model = new Renter();
        $model->name             = $renter->name;
        $model->nid_no           = $renter->nid_no;
        $model->renter_occupation = $renter->renter_occupation;
        $model->renter_work_place = $renter->renter_work_place;
        $model->emergency_phone = $renter->emergency_phone;
        $model->property_id      = $renter->property_id;
        $model->unit_id          = $renter->unit_id;
        $model->floor_id         = $renter->floor_id;
        $model->father_name      = $renter->father_name;
        $model->mother_name      = $renter->mother_name;
        $model->business_address = $renter->business_address;
        $model->business_category = $renter->business_category;
        $model->present_address  = $renter->present_address;
        $model->permanent_address = $renter->permanent_address;
        $model->agreement_period = $renter->agreement_period;
        $model->rent_start_date = $renter->rent_start_date;
        $model->rent_end_date = $renter->rent_end_date;
        $model->advance =  $renterAdvancePayment;
        $model->advance_left =  $renterAdvancePayment;
        $model->agreement_end_notice = $renter->agreement_end_notice;
        $model->starting_month = $renter->starting_month;
        $model->phone            = $renter->phone;
        $model->email            = $renter->email;
        $model->rent_duration    = $renter->rent_duration;
        $model->renter_picture    = $renter->renter_picture;
        $model->agreement_document    = $renter->agreement_document;
        $model->nid    = $renter->nid;
        $model->trade_license    = $renter->trade_license;

        $model->company_id          = Session::get('company_id');
        $model->created_by          = auth()->user()->id;
        $model->save();

        $findRenterAddress = RenterAddress::where('additional_renter', $renter->id)->first();
        $findRenterAddress->renter_id = $model->id;
        $findRenterAddress->additional_renter = null;
        $findRenterAddress->update();

        $findRenterOtherDetails = RenterOtherDetails::where('additional_renter', $renter->id)->get();

        foreach ($findRenterOtherDetails as $detail) {
            $detail->renter_id = $model->id;
            $detail->additional_renter = null;
            $detail->save(); // Use save() instead of update()
        }



        $unit = Unit::find($renter->unit_id);
        if ($unit->renter_id !== null) {
            $findRenter = Renter::where('id', $unit->renter_id)->where('status', 1)->first();
            if ($findRenter) {

                $findRenter->status = 0;
                $findRenter->update();
            }
        }


        $unit->renter_id = $model->id;
        $unit->current_status = 2;
        $unit->update();





        return redirect()->route('additional_renter_list')->with('modal_message', 'Renter Status Updated Successfully');
    }

    public function aditional_renter_print($id)
    {
        $data['main_menu']      = 'renter';
        $data['child_menu']     = 'renter';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renter']    = AdditionalRenter::with('company', 'property', 'unit', 'floor', 'otherDetails', 'RenterAddress')->where(['company_id' => Session::get('company_id')])->find($id);
        $data['company_info']   = Company::where('id', 1)->first();
        return view('rental_management.renter_info.aditional_renter_print', $data);
    }

    public function partial_advance()
    {
        $data['main_menu']      = 'renter-setting';
        $data['child_menu']     = 'partial_advance';
        $data['renter_data']     = AdditionalRenter::with('company', 'details', 'property', 'unit', 'floor', 'otherDetails', 'RenterAddress')->where('status', 0)->where(['company_id' => Session::get('company_id')])->get();


        return view('rental_management.additional_renter.partial_advance', $data);
    }

    public function index(Request $request)
    {
        $data['main_menu']      = 'renter-setting';
        $data['child_menu']     = 'additional_renter';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();



        $renter_data        = AdditionalRenter::with('company', 'details', 'property', 'unit', 'floor', 'otherDetails', 'RenterAddress')->where('status', 0)->where(['company_id' => Session::get('company_id')]);

        $where = array();


        if ($request->filter_property_id) {
            $renter_data->when($request->filter_property_id, function ($q, $filter_property_id) {
                $q->where('property_id', $filter_property_id);
            });
        }
        if ($request->filter_floor) {
            $renter_data->when($request->filter_floor, function ($q, $filter_floor) {
                $q->where('floor_id', $filter_floor);
            });
        }
        if ($request->filter_unit) {
            $renter_data->when($request->filter_unit, function ($q, $filter_unit) {
                $q->where('unit_id', $filter_unit);
            });
        }

        if ($request->has('renter_status')) {
            $renter_data->when($request->renter_status !== null, function ($q) use ($request) {
                $q->where('status', $request->renter_status);
            });
        }
        $renter_data = $renter_data->orderBy('id', 'desc')->paginate(20);
        $renter_data->appends($where);
        $data['renter_data'] = $renter_data;
        return view('rental_management.additional_renter.index', $data);
    }

    public function entry(Request $request)
    {
        $data['main_menu']      = 'renter-setting';
        $data['child_menu']     = 'add_renter_entery';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renter_data']    = Renter::with('company', 'property', 'unit', 'floor')->where(['company_id' => Session::get('company_id')])->get();
        return view('rental_management.additional_renter.create', $data);
    }

    public function partial_advance_store(Request $request)
    {

        $request->validate([
            'renter_id'   => 'required',
            'paid_amount' => 'required',
            'date'        => 'required',
        ]);

        $totalAdvance = $request->input('total_advance') ?? $request->input('hidden_total_advance');

        if (!$totalAdvance) {
            return back()->withErrors(['total_advance' => 'Total advance is required.'])->withInput();
        }
        try {
            DB::beginTransaction();
            $renter_id = $request->renter_id;
            $model = AdditionalRenter::find($renter_id);
            if ($request->total_advance) {
                $model->advance = $request->total_advance;
                $model->advance_left = $request->total_advance;
                $model->save();
            } else {
                $model->advance = $request->hidden_total_advance;
                $model->advance_left = $request->hidden_total_advance;
                $model->save();
            }


            $category_type = json_encode(['Income']);

            $category = AccountCategory::where('category_name', 'Home Income')->first();

            if (!$category) {

                $category = new AccountCategory();
                $category->category_name = 'Home Income';
                $category->category_type = $category_type;
                $category->save();
                $category_id = $category->id;
            } else {
                $category_id = $category->id;
            }





            // Check if a head with head_name = 'advance' exists under this category
            $head = AccountHead::where('head_name', 'advance')->where('category_id', $category_id)->first();

            if (!$head) {
                $head = new AccountHead();
                $head->head_name = 'advance';
                $head->category_id = $category_id;
                $head->save();
                $head_id = $head->id;
            } else {
                $head_id = $head->id;
            }
            $currentDateTime = now(); // This gets the current date and time in the default format
            $lastInvoice = Income::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
            $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);
            $codeNumber = 'INC-' . (($lastInvoice ? $lastInvoice->id : 0) + 1);
            $income = new Income();

            $income->property_id      = $request->property_id;
            $income->unit_id          = $request->unit_id;
            $income->floor_id         = $request->floor_id;
            $income->renter_id         = $model->id;
            $findRenterName = $model->name;
            $findProperty = Property::find($model->property_id);
            $findFloor = Floor::find($model->floor_id);
            $findUnit = Unit::find($model->unit_id);

            $income->receive_by = $findRenterName;
            $income->head_id = $head_id;
            $income->category_id = $category_id;
            $income->code_no = $codeNumber;
            $income->voucher_no = $voucherNumber;
            $income->fund_id = 2;
            $income->payment_date = $request->payment_date ?? now()->toDateString();
            $income->payment_type = 'Cash';
            $income->amount =  $request->paid_amount;
            $income->remarks = 'rent advance';
            $income->income_type = 'general';
            // $income->mobile_no =    $model->phone;
            $income->company_id = session()->get('company_id');
            // $income->address = $model->address;
            $income->created_by = auth()->user()->id;

            $income->status =   1;
            $income->save();
            $fund_log = new FundLog();
            $fund_log->company_id = session()->get('company_id');
            $fund_log->fund_id = 2;
            $fund_log->type = '1';
            $fund_log->amount = $request->paid_amount;
            $fund_log->transection_type = 'income';
            $fund_log->transection_id = $income->id;
            $fund_log->transection_date = $income->payment_date;
            $fund_log->payment_type = $income->payment_type;
            $fund_log->status = '1';
            $fund_log->created_by = auth()->user()->id;
            $fund_log->save();

            $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
            if ($fund != null) {
                $fund->amount += $request->paid_amount;
                $fund->updated_by = auth()->user()->id;
                // dd($fund);
                $fund->update();
            }
            AdditionalRenterAdvanceDetails::create([
                'renter_id' => $request->renter_id,
                'paid_advance_amount' => $request->paid_amount,
                'date' => $request->date
            ]);


            DB::commit();
            return redirect()->route('additional_renter_list')->with('modal_message', 'Advance Paid!');
        } catch (\Exception $e) {
            DB::rollBack();

            $msg = "Something went wrong.";
            return redirect()->back()->with('warning', $msg);
        }
    }
    public function store(Request $request)
    {
        // return $request->all();
        // dd($request->all());
        $request->validate([
            'name'          => 'required',
            'property_id'   => 'required',
            'unit_id'       => 'required',
            'floor_id'      => 'required',
            'phone'         => 'required',
            // 'document'      => 'required',
        ]);

        try {
            DB::beginTransaction();

            $model = new AdditionalRenter();
            $model->name             = $request->name;
            $model->nid_no           = $request->nid_no;
            $model->renter_occupation = $request->renter_occupation;
            $model->renter_work_place = $request->renter_work_place;
            $model->emergency_phone = $request->emergency_phone;
            $model->property_id      = $request->property_id;
            $model->unit_id          = $request->unit_id;
            $model->floor_id         = $request->floor_id;
            $model->father_name      = $request->father_name;
            $model->mother_name      = $request->mother_name;
            $model->business_address = $request->business_address;
            $model->business_category = $request->business_category;
            $model->present_address  = $request->hidden_present_address;
            $model->permanent_address = $request->permanent_address;
            $model->agreement_period = $request->agreement_period;
            $model->rent_start_date = $request->rent_start_date;
            $model->rent_end_date = $request->rent_end_date;
            $model->advance = $request->advance;
            $model->total_advance = $request->advance;
            $model->advance_left = $request->advance;
            $model->agreement_end_notice = $request->agreement_end_notice;
            $model->starting_month = $request->starting_month;
            $model->phone            = $request->phone;
            $model->email            = $request->email;
            $model->rent_duration    = $request->rent_duration;
            $model->status    = 0;
            $model->rent_duration    = $request->rent_duration;






            if ($request->hasFile('renter_picture')) {
                // Store the new image
                $file = $request->file('renter_picture');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $path = '/upload_images/renter_picture/';
                $file->move(public_path($path), $filename);
                $model->renter_picture = $path . $filename;
            }


            if ($request->hasFile('agreement_document')) {
                // Store the new image
                $file = $request->file('agreement_document');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $path = '/upload_images/agreement_document/';
                $file->move(public_path($path), $filename);
                $model->agreement_document = $path . $filename;
            }

            if ($request->hasFile('nid')) {
                // Store the new image
                $file = $request->file('nid');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $path = '/upload_images/nid_copy/';
                $file->move(public_path($path), $filename);
                $model->nid = $path . $filename;
            }

            // if ($request->renter_picture != null) {
            //     $renter_picture = 'renter_picture.' . $request->renter_picture->extension();
            //     $request->renter_picture->move(public_path('upload_images/renter_picture'), $renter_picture);
            //     $model->renter_picture = $renter_picture;
            // }
            // if ($request->agreement_document != null) {
            //     $agreement_document = 'agreement_document.' . $request->agreement_document->extension();
            //     $request->agreement_document->move(public_path('upload_images/agreement_document'), $agreement_document);
            //     $model->agreement_document = $agreement_document;
            // }

            if ($request->trade_license != null) {
                $trade_license = 'trade_license.' . $request->trade_license->extension();
                $request->trade_license->move(public_path('upload_images/trade_license'), $trade_license);
                $model->trade_license = $trade_license;
            }

            // if ($request->nid != null) {
            //     $nid = 'nid.' . $request->nid->extension();
            //     $request->nid->move(public_path('upload_images/nid_copy'), $nid);
            //     $model->nid = $nid;
            // }

            $model->company_id          = Session::get('company_id');
            $model->created_by          = auth()->user()->id;
            $model->save();


            AdditionalRenterAdvanceDetails::create([
                'renter_id' => $model->id,
                'paid_advance_amount' => $request->paid_advance_amount,
                'date' => now()
            ]);

            $category_type = json_encode(['Income']);

            $category = AccountCategory::where('category_name', 'Home Income')->first();

            if (!$category) {

                $category = new AccountCategory();
                $category->category_name = 'Home Income';
                $category->category_type = $category_type;
                $category->save();
                $category_id = $category->id;
            } else {
                $category_id = $category->id;
            }





            // Check if a head with head_name = 'advance' exists under this category
            $head = AccountHead::where('head_name', 'advance')->where('category_id', $category_id)->first();

            if (!$head) {
                $head = new AccountHead();
                $head->head_name = 'advance';
                $head->category_id = $category_id;
                $head->save();
                $head_id = $head->id;
            } else {
                $head_id = $head->id;
            }
            $currentDateTime = now(); // This gets the current date and time in the default format
            $lastInvoice = Income::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
            $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);
            $codeNumber = 'INC-' . (($lastInvoice ? $lastInvoice->id : 0) + 1);
            $income = new Income();

            $income->property_id      = $request->property_id;
            $income->unit_id          = $request->unit_id;
            $income->floor_id         = $request->floor_id;
            $income->renter_id         = $model->id;
            $findRenterName = $model->name;
            $findProperty = Property::find($model->property_id);
            $findFloor = Floor::find($model->floor_id);
            $findUnit = Unit::find($model->unit_id);

            $income->receive_by = $findRenterName;
            $income->head_id = $head_id;
            $income->category_id = $category_id;
            $income->code_no = $codeNumber;
            $income->voucher_no = $voucherNumber;
            $income->fund_id = 2;
            $income->payment_date = $request->payment_date ?? now()->toDateString();
            $income->payment_type = 'Cash';
            $income->amount =  $request->paid_advance_amount;
            $income->remarks = 'rent advance';
            $income->income_type = 'general';
            // $income->mobile_no =    $model->phone;
            $income->company_id = session()->get('company_id');
            // $income->address = $model->address;
            $income->created_by = auth()->user()->id;

            $income->status =   1;
            $income->save();
            $fund_log = new FundLog();
            $fund_log->company_id = session()->get('company_id');
            $fund_log->fund_id = 2;
            $fund_log->type = '1';
            $fund_log->amount = $model->advance;
            $fund_log->transection_type = 'income';
            $fund_log->transection_id = $income->id;
            $fund_log->transection_date = $income->payment_date;
            $fund_log->payment_type = $income->payment_type;
            $fund_log->status = '1';
            $fund_log->created_by = auth()->user()->id;
            $fund_log->save();

            $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
            if ($fund != null) {
                $fund->amount += $model->advance;
                $fund->updated_by = auth()->user()->id;
                // dd($fund);
                $fund->update();
            }
            // dd($model);


            // if (auth()->user()->role == 'SuperAdmin') {

            // } else {
            //     $income->status =   2;
            //     $income->save();
            // }


            RenterAddress::create([
                'village' => $request->village,
                'ward' => $request->ward,
                'union_or_city_corporation' => $request->union_or_city_corporation,
                'police_station' => $request->police_station,
                'post_office' => $request->post_office,
                'district' => $request->district,
                'additional_renter' => $model->id
            ]);

            foreach ($request->other_name as $index => $name) {
                // Create a new record for each entry
                DB::table('renter_other_details')->insert([
                    'name' => $name,
                    'relation' => $request->relation[$index],
                    'date_of_birth' => $request->date_of_birth[$index],
                    'additional_renter' => $model->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // $msg = "Renter Inserted.";
            // $request->session()->flash('message', $msg);
            $findProperty = Property::find($model->property_id);
            $findUnit = Unit::find($model->unit_id);

            $otherBills = $findUnit->gas_bill + $findUnit->water_bill + $findUnit->service_charge + $findUnit->trash_bill + $findUnit->security_bill;
            $rentStartDate = date('d/m/Y', strtotime($model->rent_start_date));

            $message = 'অভিনন্দন! আপনি সফলভাবে ' . $findProperty->name . ' বিল্ডিং-এ ' . $rentStartDate  . ' তারিখ থেকে অবস্থানের জন্য নিবন্ধিত হয়েছেন।
            আপনার মাসিক ভাড়া ' . number_format($findUnit->rent_amount, 0) . ' টাকা এবং অন্যান্য বিল (বিদ্যুৎ, পানি, পরিষেবা ইত্যাদি) ' . number_format($otherBills, 0) . ' টাকা।
            মোট পরিমাণ: ' . number_format($findUnit->rent_amount + $otherBills, 0) . ' টাকা।
            দয়া করে নির্ধারিত সময়ের মধ্যে পরিশোধ করুন। ধন্যবাদ!';


            $ownerMessage = 'অভিনন্দন! আপনার ' . $findProperty->name . ' বিল্ডিং-এর ' . $findUnit->unit_name . 'ইউনিট ভাড়া দেওয়া হয়েছে।  ' . $rentStartDate  . '
            ভাড়াটিয়ার মাসিক ভাড়া ' . number_format($findUnit->rent_amount, 0) . ' টাকা এবং অন্যান্য বিল (বিদ্যুৎ, পানি, পরিষেবা ইত্যাদি) ' . number_format($otherBills, 0) . ' টাকা।
            মোট পরিমাণ: ' . number_format($findUnit->rent_amount + $otherBills, 0) . ' টাকা ধন্যবাদ!';

            // send_bl_sms($model->phone, $message);
            // send_bl_sms('01711992439', $ownerMessage);

            DB::commit();
            return redirect()->route('additional_renter_list')->with('modal_message', 'Renter Added!');
        } catch (\Exception $e) {
            DB::rollBack();

            $msg = "Something went wrong." . $e;
            return redirect()->back()->with('warning', $msg);
        }
    }

    public function edit($id)
    {


        $data['main_menu']      = 'renter';
        $data['child_menu']     = 'renter';
        $data['renter_data']    = AdditionalRenter::with('company', 'property', 'unit', 'floor', 'otherDetails')->find($id);

        $findRenterData = AdditionalRenter::find($id);

        $rentedUnits = AdditionalRenter::where('property_id', $findRenterData->property_id)
            ->where('status', 1)
            ->where('floor_id', $findRenterData->floor_id)
            ->pluck('unit_id');

        $units = Unit::where('floor_id', $findRenterData->floor_id)
            ->where('status', 1)
            ->where(['company_id' => Session::get('company_id')])
            ->where(function ($query) use ($findRenterData, $rentedUnits) {
                $query->whereNotIn('id', $rentedUnits)
                    ->orWhere('id', $findRenterData->unit_id);
            })
            ->orderByDesc('id')
            ->get();




        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = $units;
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('property_id', $findRenterData->property_id)->where('status', 1)->orderByDesc('id')->get();

        $data['Renter_address']    = RenterAddress::where('additional_renter', $id)->first();
        return view('rental_management.additional_renter.edit', $data);
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required',
            'property_id'   => 'required',
            'unit_id'       => 'required',
            'floor_id'      => 'required',
            'phone'         => 'required',
            // 'document'      => 'required',
        ]);
        $renter = AdditionalRenter::findOrFail($id);
        // dd($renter);


        if ($request->hasFile('renter_picture')) {
            if (!empty($data->renter_picture)) {
                $oldImagePath = public_path($renter->renter_picture);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image
            $file = $request->file('renter_picture');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = '/upload_images/renter_picture/';
            $file->move(public_path($path), $filename);
            $renter->renter_picture = $path . $filename;
        }
        if ($request->hasFile('agreement_document')) {
            if (!empty($data->agreement_document)) {
                $oldImagePath = public_path($renter->agreement_document);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image
            $file = $request->file('agreement_document');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = '/upload_images/agreement_document/';
            $file->move(public_path($path), $filename);
            $renter->agreement_document = $path . $filename;
        }

        // if ($request->hasFile('agreement_document')) {
        //     $agreement_document =  'agreement_document.' . $request->agreement_document->extension();
        //     $request->agreement_document->move(public_path('upload_images/agreement_document'), $agreement_document);
        //     $renter->agreement_document = $agreement_document;
        //     // dd($renter);
        // } elseif ($request->has('remove_image')) {
        //     $renter->agreement_document = null;
        // }
        // if ($request->hasFile('renter_picture')) {
        //     $renter_picture =  'renter_picture.' . $request->renter_picture->extension();
        //     $request->renter_picture->move(public_path('upload_images/renter_picture'), $renter_picture);
        //     $renter->renter_picture = $renter_picture;
        // } elseif ($request->has('remove_image')) {
        //     $renter->renter_picture = null;
        // }


        if ($request->hasFile('trade_license')) {
            $trade_license =  'trade_license.' . $request->trade_license->extension();
            $request->trade_license->move(public_path('upload_images/trade_license'), $trade_license);
            $renter->trade_license = $trade_license;
            // dd($renter);
        } elseif ($request->has('remove_image')) {
            $renter->trade_license = null;
        }


        if ($request->hasFile('nid')) {
            if (!empty($data->nid)) {
                $oldImagePath = public_path($renter->nid);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image
            $file = $request->file('nid');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = '/upload_images/nid_copy/';
            $file->move(public_path($path), $filename);
            $renter->nid = $path . $filename;
        }

        // if ($request->hasFile('nid')) {
        //     $nid =  'nid.' . $request->nid->extension();
        //     $request->nid->move(public_path('upload_images/nid_copy'), $nid);
        //     $renter->nid = $nid;
        //     // dd($renter);
        // } elseif ($request->has('remove_image')) {
        //     $renter->nid = null;
        // }

        $renter->nid_no           = $request->nid_no;
        $renter->renter_occupation = $request->renter_occupation;
        $renter->renter_work_place = $request->renter_work_place;
        $renter->emergency_phone = $request->emergency_phone;
        $renter->name             = $request->name;
        $renter->property_id      = $request->property_id;
        $renter->unit_id          = $request->unit_id;
        $renter->floor_id         = $request->floor_id;
        $renter->father_name      = $request->father_name;
        $renter->mother_name      = $request->mother_name;
        $renter->business_address = $request->business_address;
        $renter->business_category = $request->business_category;
        $renter->present_address  = $request->present_address;
        $renter->permanent_address = $request->permanent_address;
        $renter->agreement_period = $request->agreement_period;
        $renter->rent_start_date = $request->rent_start_date;
        $renter->rent_end_date = $request->rent_end_date;
        $renter->advance = $request->advance;
        $renter->advance_left = $request->advance;
        $renter->agreement_end_notice = $request->agreement_end_notice;
        $renter->starting_month = $request->starting_month;
        $renter->phone            = $request->phone;
        $renter->email            = $request->email;
        $renter->rent_duration    = $request->rent_duration;
        $renter->company_id       = Session::get('company_id');
        $renter->updated_by       = auth()->user()->id;
        $renter->update();
        // dd($renter);

        Unit::where('id', $renter->unit_id)
            ->where('company_id', Session::get('company_id'))
            ->update([
                'renter_id' => $renter->id,
                'current_status' => 2
            ]);



        $renterAddress = RenterAddress::where('additional_renter', $id)->first();

        if ($renterAddress) {
            $renterAddress->village = $request->village;
            $renterAddress->ward = $request->ward;
            $renterAddress->union_or_city_corporation = $request->union_or_city_corporation;
            $renterAddress->police_station = $request->police_station;
            $renterAddress->post_office = $request->post_office;
            $renterAddress->district = $request->district;
            $renterAddress->update();
        } else {
            RenterAddress::create([
                'village' => $request->village,
                'ward' => $request->ward,
                'union_or_city_corporation' => $request->union_or_city_corporation,
                'police_station' => $request->police_station,
                'post_office' => $request->post_office,
                'district' => $request->district,
            ]);
        }


        RenterOtherDetails::where('additional_renter', $id)->delete();
        foreach ($request->other_name as $index => $name) {
            // Create a new record for each entry
            DB::table('renter_other_details')->insert([
                'name' => $name,
                'relation' => $request->relation[$index],
                'date_of_birth' => $request->date_of_birth[$index],
                'additional_renter' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // $msg = "Renter Updated.";
        // $request->session()->flash('message', $msg);

        return redirect()->route('additional_renter_list')->with('modal_message', 'Renter updated!');
    }
}