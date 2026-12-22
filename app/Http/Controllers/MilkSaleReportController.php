<?php

namespace App\Http\Controllers;

use App\Models\MilkEntry;
use App\Models\MilkSale;
use App\Models\Sales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MilkSaleReportController extends Controller
{
    public function cashSaleReport(Request $request)
    {
        $data['main_menu'] = 'milk_sales_report';
        $data['child_menu'] = 'cash-sale-report';
        $data['company_name'] = Session::get('company_name');

        $saleEntries = collect();
        $dates = collect();

        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);

            $saleEntries = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', $request->distribution_party_id)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();



            $dates = \Carbon\CarbonPeriod::create($startDate, $endDate)->toArray();
        }
        // dd($saleEntries);

        $data['saleEntries'] = $saleEntries;
        $data['dates'] = collect($dates);
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        return view('cow_farm.milk_sale_report.cash_sale_report', $data);
    }
    public function dueSaleReport(Request $request)
    {
        // dd($request->all());
        $data['main_menu'] = 'milk_sales_report';
        $data['child_menu'] = 'due-sale-report';
        $data['company_name'] = Session::get('company_name');

        $saleEntries = collect();
        $dates = collect();
        $dueSalesReport = null;
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);
            $distributionPartyId = request('distribution_party_id');
            $customerId = request('customer_id');

            $dueSalesReport = \DB::table('sales_masters')
                ->join('sales', 'sales_masters.id', '=', 'sales.master_id')
                ->join('customer_types', 'sales_masters.customer_id', '=', 'customer_types.id')
                ->join('distribution_parties', 'customer_types.distribution_party_id', '=', 'distribution_parties.id') // Join distributors
                ->select(
                    'customer_types.name as customer_name',
                    'distribution_parties.name as distributor_name',
                    'distribution_parties.price as rate',
                    \DB::raw('SUM(sales.quantity) as total_quantity'),
                    \DB::raw('SUM(sales_masters.total_due) as total_due')
                )
                ->whereBetween('sales_masters.date', [$startDate, $endDate]);

            // Condition: If distribution_party_id is not selected, filter for IDs 4, 5, and 6
            if (empty($distributionPartyId)) {
                $dueSalesReport->whereIn('customer_types.distribution_party_id', [4, 5, 6]);
            } else {
                $dueSalesReport->where('customer_types.distribution_party_id', $distributionPartyId);
            }

            // Condition: If customer_id is provided, filter for that specific customer
            if (!empty($customerId)) {
                $dueSalesReport->where('sales_masters.customer_id', $customerId);
            }

            $dueSalesReport = $dueSalesReport
                ->groupBy('sales_masters.customer_id', 'customer_types.name', 'distribution_parties.name', 'distribution_parties.price')
                ->get();
        }

        $data['dueSalesReport'] = $dueSalesReport;
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        return view('cow_farm.milk_sale_report.due_sale_report', $data);
    }

    public function productionSaleReport(Request $request)
    {
        if (Session::get('company_id') == 5) {
            $data['main_menu'] = 'reports';
        } else {
            $data['main_menu'] = 'milk_sales_report';
        }

        $data['child_menu'] = 'production-sale-report';
        $data['company_name'] = Session::get('company_name');

        $milkEntries = collect();
        $firmCashSale = collect();
        $farmCashSaleBulk = collect();
        $shopCashSale = collect();
        $wholeSaleCash = collect();
        $CreditSaleshop = collect();
        $wholeSales = collect();
        $dailyhomeDelivery = collect();
        $dates = collect();

        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);

            $milkEntries = MilkEntry::whereBetween('date', [$startDate, $endDate])->get();

            $firmCashSale = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 1)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();
            $farmCashSaleBulk = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 2)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();
            $shopCashSale = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 3)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();
            $wholeSaleCash = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 7)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();
            $CreditSaleshop = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 4)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();
            $wholeSales = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 5)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();
            $dailyhomeDelivery = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
                ->where('sales.distribution_party_id', 6)
                ->whereBetween('sales_masters.date', [$startDate, $endDate])
                ->select('sales.*', 'sales_masters.date') // Select all fields from sales and the date from sales_masters
                ->get();



            $dates = \Carbon\CarbonPeriod::create($startDate, $endDate)->toArray();
        }


        $data['milkEntries'] = $milkEntries;
        $data['firmCashSale'] = $firmCashSale;
        $data['farmCashSaleBulk'] = $farmCashSaleBulk;
        $data['CreditSaleshop'] = $CreditSaleshop;
        $data['wholeSales'] = $wholeSales;
        $data['wholeSaleCash'] = $wholeSaleCash;
        $data['dailyhomeDelivery'] = $dailyhomeDelivery;
        $data['shopCashSale'] = $shopCashSale;
        $data['dates'] = collect($dates);
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        return view('cow_farm.milk_sale_report.production_sale_report', $data);
    }

    // public function shopSaleDueReport(Request $request)
    // {
    //     $data['main_menu'] = 'milk_sales_report';
    //     $data['child_menu'] = 'farm-sale-report';
    //     $data['company_name'] = Session::get('company_name');

    //     $saleEntries = collect();
    //     $dates = collect();

    //     if ($request->has('start_date') && $request->has('end_date')) {
    //         $startDate = \Carbon\Carbon::parse($request->start_date);
    //         $endDate = \Carbon\Carbon::parse($request->end_date);

    //         $saleEntries = MilkSale::where('distribution_party_id', 4)
    //             ->whereBetween('date', [$startDate, $endDate])
    //             ->where('deu', '>', 0)
    //             ->get();
    //         $dates = \Carbon\CarbonPeriod::create($startDate, $endDate)->toArray();
    //     }

    //     $data['saleEntries'] = $saleEntries;
    //     $data['dates'] = collect($dates);
    //     $data['start_date'] = $request->start_date;
    //     $data['end_date'] = $request->end_date;

    //     return view('cow_farm.milk_sale_report.shop_sale_due_report', $data);
    // }
}
