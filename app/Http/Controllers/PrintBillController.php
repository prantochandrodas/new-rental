<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Floor;
use App\Models\Fund;
use App\Models\Property;
use App\Models\RentalBill;
use App\Models\RentalPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PrintBillController extends Controller
{
    public function index(Request $request)
    {

        $type = $request->type;
        $status = $request->status;
        $data['main_menu'] = 'reports';
        $data['child_menu'] = 'rental-bill-list';
        $data['fund_data']  = Fund::where(['status' => 1])->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();






        return view('rental_management.bill_print.index', $data);
    }

    public function print(Request $request)
    {
        // dd($request->all());
        if ($request->bill_type == 1 && $request->bill_no) {
            $model      = RentalBill::with('property', 'floor', 'unit')->where('invoice_no', $request->bill_no)->first();
            $previousDue = RentalBill::where('renter_id', $model->renter_id)
                ->where('month', '<', $model->month) // Ensure it's from a previous month
                ->orderBy('month', 'desc') // Get the latest previous month
                ->get();
            return view('rental_management.rental_bill.rental_invoice_print', compact('model', 'previousDue'));
        } elseif ($request->bill_type == 2 && $request->voucher_no) {

            $model = RentalPayment::with('details', 'details.bill', 'unit', 'renter', 'renter.rentalBills', 'fund')->where('receipt_no', $request->voucher_no)->first();

            return view('rental_management.rental_bill.print_money_recipt', compact('model'));
        }
    }
}
