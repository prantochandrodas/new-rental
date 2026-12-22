<?php

namespace App\Http\Controllers;

use App\Models\CattelSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CustomerDueReportController extends Controller
{
    public function index(Request $request)
    {
        $data['main_menu']  = 'milk_sales_report';
        $data['child_menu'] = 'customer-due-report';
        $usedDate           = $request->end_date;
        $data['start_date'] = $request->start_date;
        $data['end_date']   = $request->end_date;
        $report = null;

        if ($request->end_date) {
            $customerFilter = request('filter_customer_id');
            $partyFilter    = request('fillter_party_type');

            // 1) Milk sales (customer wise group)
            $milkSales = \App\Models\SalesMaster::with(['customerType', 'sales.distributor'])
                ->whereNotNull('customer_id')
                ->where('date', '<=', $usedDate)
                ->when(!empty($customerFilter), fn($q) => $q->where('customer_id', $customerFilter))
                ->when(!empty($partyFilter), function ($q) use ($partyFilter) {
                    $q->whereHas('sales', fn($s) => $s->where('distribution_party_id', $partyFilter));
                })
                ->get()
                ->groupBy('customer_id');

            // 2) Milk payments
            $milkPaid = \App\Models\SalesPayment::where('status', '!=', 3)
                ->where('payment_date', '<=', $usedDate)
                ->when(!empty($customerFilter), fn($q) => $q->where('customer_id', $customerFilter))
                ->when(!empty($partyFilter), fn($q) => $q->where('distributor_id', $partyFilter))
                ->selectRaw('customer_id, SUM(amount) as total')
                ->groupBy('customer_id')
                ->pluck('total', 'customer_id');

            $cattleSales = \App\Models\CattelSale::where('date', '<=', $usedDate)
                ->where('status', '!=', 3)
                ->whereNotNull('customer_id')
                ->when(!empty($customerFilter), fn($q) => $q->where('customer_id', $customerFilter))
                ->when(!empty($partyFilter), function ($q) use ($partyFilter) {
                    $q->whereHas('customer', fn($c) => $c->where('distribution_party_id', $partyFilter));
                })
                ->selectRaw('customer_id, SUM(total_amount) as total')
                ->groupBy('customer_id')
                ->pluck('total', 'customer_id');

            // 4) Cattle sale payments
            $cattlePaid = \App\Models\CattelSalePayment::where('date', '<=', $usedDate)
                ->where('status', 1)
                ->when(!empty($customerFilter), fn($q) => $q->where('customer_id', $customerFilter))
                ->when(!empty($partyFilter), function ($q) use ($partyFilter) {
                    $q->whereHas('customer', fn($c) => $c->where('distribution_party_id', $partyFilter));
                })
                ->selectRaw('customer_id, SUM(amount) as total')
                ->groupBy('customer_id')
                ->pluck('total', 'customer_id');

            // 5) Sob customer id merge
            $customerIds = $milkSales->keys()
                ->merge($cattleSales->keys())
                ->merge($cattlePaid->keys())
                ->merge($milkPaid->keys())
                ->unique()
                ->values();

            // Customer + distributionParty ek query te load
            $customers = \App\Models\CustomerType::with('distributionParty')
                ->whereIn('id', $customerIds)
                ->get()
                ->keyBy('id');

            // 6) Final report
            $report = $customerIds->map(function ($id) use ($milkSales, $milkPaid, $cattleSales, $cattlePaid, $customers) {
                $sales    = $milkSales->get($id);
                $customer = $customers->get($id);

                $milkTotal   = $sales ? (float) $sales->sum('total_price') : 0;
                $cattleTotal = (float) ($cattleSales[$id] ?? 0);
                $paidMilk    = (float) ($milkPaid[$id] ?? 0);
                $paidCattle  = (float) ($cattlePaid[$id] ?? 0);

                $totalSales = $milkTotal + $cattleTotal;
                $totalPaid  = $paidMilk + $paidCattle;

                // Name
                $name = optional($customer)->name;
                if (!$name && $sales && $sales->first()) {
                    $name = optional($sales->first()->customerType)->name;
                }

                // Distributor name: age customer-er distributionParty, na pele milk sale-er distributor
                $distributorName = optional(optional($customer)->distributionParty)->name;
                if (!$distributorName && $sales && $sales->first()) {
                    $firstMilkSale = $sales->first()->sales->first();
                    $distributorName = $firstMilkSale ? optional($firstMilkSale->distributor)->name : null;
                }

                return (object) [
                    'customer_id'      => $id,
                    'name'             => $name ?? 'N/A',
                    'distributor_name' => $distributorName ?? 'N/A',
                    'milk_sales'       => $milkTotal,
                    'cattle_sales'     => $cattleTotal,
                    'total_sales'      => $totalSales,
                    'milk_paid'        => $paidMilk,
                    'cattle_paid'      => $paidCattle,
                    'total_paid'       => $totalPaid,
                    'total_due'        => $totalSales - $totalPaid,
                ];
            })->values();
        }

        $data['company_name'] = Session::get('company_name');
        return view('cow_farm.due_bill.customer_due_report', compact('report'), $data);
    }
}