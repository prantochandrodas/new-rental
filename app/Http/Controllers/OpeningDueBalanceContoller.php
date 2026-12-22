<?php

namespace App\Http\Controllers;

use App\Models\CustomerType;
use App\Models\Sales;
use App\Models\SalesMaster;
use App\Models\TotalMilkCollected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OpeningDueBalanceContoller extends Controller
{

    public function index(Request $request)
    {
        // dd($request->all());
        $data['main_menu'] = 'bill';
        $data['child_menu'] = 'opening_due_balance';
        $data['company_name'] = Session::get('company_name');




        return view('cow_farm.opening_due_balance.index', $data);
    }

    public function store(Request $request)
    {





        $totalMilkCollected = TotalMilkCollected::first();
        if ($totalMilkCollected) {
            $totalMilkCollected->total_liter -= 0;
            $totalMilkCollected->update();
        }




        $invoiceNumber = SalesMaster::generateInvoiceNumber();
        $salesMaster = SalesMaster::create([
            'invoice_number' =>  $invoiceNumber,
            'company_id'     =>  2,
            'customer_id'    =>  $request->customer_id,
            'total_price'    =>  $request->due_amount,
            'total_due'      =>  $request->due_amount,
            'date'           =>   $request->payment_date,
            'sale_time'      =>  now()->toTimeString(),
            'status'        =>  3,
        ]);

        Sales::create([
            'distribution_party_id' => $request->party_type,
            'product_items_id'      => 1,
            'master_id'             => $salesMaster->id,
            'price'                 =>  $request->due_amount,
            'quantity'              => 0,
            'due_amount'            => $request->due_amount,
        ]);

        $findCustomer =    CustomerType::find($request->customer_id);
        $findCustomer->due_amount += $request->due_amount;
        $findCustomer->update();

        $msg = "Data added successfully.";
        return redirect()->route('opening-due.index')->with('status', $msg);
    }
}
