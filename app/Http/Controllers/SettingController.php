<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Floor;
use App\Models\Meter;
use App\Models\Property;
use App\Models\Renter;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SettingController extends Controller
{
    public function index()
    {
        $data['main_menu'] = 'basic_settings';
        $data['child_menu'] = 'settings';
        $data['properties'] = Property::all();
        $data['unit'] = Unit::all();
        $data['renter'] = Renter::all();
        $data['floor'] = Floor::all();
        $data['meter'] = Meter::all();
        $data['supplire'] = Meter::all();
        $data['company_data']          = Company::find(['company_id' => Session::get('company_id')]);
        $data['supplire']          = Supplier::where(['company_id' => Session::get('company_id')])->with('company')->get();
        return view('rental_management.setting.index', $data);
    }
}
