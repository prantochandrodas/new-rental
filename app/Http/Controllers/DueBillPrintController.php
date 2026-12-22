<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\DistributionParty;
use App\Models\Sales;
use App\Models\SalesMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class DueBillPrintController extends Controller
{
    public function index(Request $request)
    {

        $data['main_menu'] = 'bill';
        $data['child_menu'] = 'due_bill_print';
        $data['company_name'] = Session::get('company_name');


        if ($request->start_date !== null && $request->end_date !== null) {
        }

        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        return view('cow_farm.due_bill.index', $data);
    }
    public function printDueBill(Request $request)
    {


        $data['company_name'] = Session::get('company_name');
        $company_name = Session::get('company_name');
        $dates = collect();
        $saleEntries = collect();
        $usedDate = $request->end_date;
        $report = null;
        if ($request->has('start_date') && $request->has('end_date') && $request->start_date !== null && $request->end_date !== null && $request->customer_id !== null) {
            $report = \App\Models\SalesMaster::with([
                'customerType',
                'sales'
            ])
                ->whereNotNull('customer_id')
                ->where('date', '<=', $usedDate)
                ->when(!empty(request('customer_id')), function ($query) {
                    return $query->where('customer_id', request('customer_id'));
                })
                ->get()
                ->groupBy('customer_id') // Group by customer_id
                ->map(function ($sales) {
                    $firstSale = $sales->first(); // Get first sale for customer details
                    $customerId = $firstSale->customer_id;
                    $totalSales = $sales->sum('total_price'); // Total Sales
                    $totalQuantity = $sales->flatMap->sales->sum('quantity');
                    // Fetch total payments only for this specific customer
                    $totalPaid = \App\Models\SalesPayment::where('status', '!=', 3)
                        ->where('customer_id', $customerId) // Filter by customer_id
                        ->when(!empty(request('fillter_party_type')), function ($query) {
                            return $query->where('distributor_id', request('fillter_party_type'));
                        })
                        ->sum('amount');
                    // Fetch the distributor name (assuming all sales have the same distributor)
                    $distributorName = optional($sales->first()->sales->first()->distributor)->name;
                    return (object) [ // Convert array to object
                        'customer_id' => $customerId,
                        'name' => optional($firstSale->customerType)->name,
                        'distributor_name' => $distributorName,
                        'total_sales' => $totalSales,
                        'total_quantity' => $totalQuantity,
                        'total_paid' => $totalPaid, // Correct total paid per customer
                        'total_due' => $totalSales - $totalPaid, // Correct total due
                    ];
                })->first();
        }
        // dd($report);

        $data['dates'] = collect($dates);
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        $start_date = now()->format('d.m.Y');
        $end_date = Carbon::parse($request->end_date)->format('d/m/Y');
        $action = $request->input('action');
        $customer = CustomerType::find($request->customer_id);
        $customer_number = $customer->number;

        if ($action == 'print') {
            return view('cow_farm.due_bill.print-due-bill', compact('report'), $data);
        } elseif ($action == 'view') {
            return view('cow_farm.due_bill.view_bill', compact('report'), $data);
        } elseif ($action == 'message') {

            $message = "{$start_date}\n"
                . "Dear {$report->name},\n"
                . "Total milk supplied: {$report->total_quantity} liters\n"
                . "Total payable amount including previous due: TK {$report->total_due}\n"
                . "Kindly clear your dues.\n"
                . "Thank you,\n"
                . "{$company_name}";


            // 01/04/2025 - 21/04/2025

            // Dear Mst. Rupa,

            // Your purchase details are as follows:

            // Total milk supplied: 39.5 liters
            // Total payable amount including previous due: TK 726

            // Kindly clear your dues within the scheduled time.

            // Thank you,
            // RAZIN DAIRY

            // $message = DateTime::createFromFormat('Y-m', $request->month[$key])->format('F Y') . ' মাসের ভাড়া বিল তৈরি হয়েছে। মোট পরিমাণ ' . $newTotalAmount . ' টাকা। দয়া করে বিল পরিশোধ করুন।';
            send_bl_sms($customer_number, $message);
            return redirect()->route('due-bill-print')->with('modal_message', 'message send successfully.')->withInput();
        }
    }


    public function getCustomer($id)
    {
        $customers = CustomerType::where('distribution_party_id', $id)->where('status', 1)->get();
        // dd($floors);

        return response()->json(['customers' => $customers]);
    }
    public function getCustomerDue($id)
    {
        $customers = CustomerType::where('distribution_party_id', $id)->where('due_amount', '>', 0)->where('status', 1)->get();
        // dd($floors);

        return response()->json(['customers' => $customers]);
    }
}
