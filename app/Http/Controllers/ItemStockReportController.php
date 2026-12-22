<?php

namespace App\Http\Controllers;

use App\Models\ProductItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ItemStockReportController extends Controller
{
    public function report(Request $request)
    {
        $data['main_menu']  = 'milk_sales_report';
        $data['child_menu'] = 'item_stock_report';
        $company_name = Session::get('company_name');
        $data['company_name'] = $company_name;




        $data['items'] = ProductItem::where('status', 1)->get();
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        $previousPurchase = null;
        $currentPurchase = null;
        if ($request->start_date && $request->end_date) {

            $stockReports = [];

            $items = $request->item_id
                ? ProductItem::where('id', $request->item_id)->get()
                : ProductItem::where('status', 1)->get();

            foreach ($items as $item) {
                $previousProduction = 0;
                if ($item->id == 1) {
                    $previousProduction = \DB::table('milk_entries')
                        ->whereDate('date', '<', $request->start_date)
                        ->sum('liter');
                }

                $previousByProductProduction = \DB::table('by_product_productions')
                    ->where('by_product_productions.produced_item_id', $item->id)
                    ->whereDate('date', '<', $request->start_date)
                    ->sum('production_quantity');
                $previousUsedProduction = \DB::table('by_product_productions')
                    ->where('by_product_productions.used_item_id', $item->id)
                    ->whereDate('date', '<', $request->start_date)
                    ->sum('used_quantity');
                $previousByProductSale = \DB::table('product_order_details')
                    ->join('product_orders', 'product_orders.id', '=', 'product_order_details.product_order_id')
                    ->where('product_orders.status', 2)
                    ->where('product_order_details.product_id', $item->id)
                    ->whereDate('product_orders.date', '<', $request->start_date)
                    ->sum('product_order_details.quantity');
                $previousSale = \DB::table('sales')
                    ->join('sales_masters', 'sales_masters.id', '=', 'sales.master_id')
                    ->where('sales.product_items_id', $item->id)
                    ->whereDate('sales_masters.date', '<', $request->start_date)
                    ->sum('sales.quantity');

                $currentProduction = 0;
                if ($item->id == 1) {
                    $currentProduction = \DB::table('milk_entries')
                        ->whereBetween('date', [
                            $request->start_date,
                            $request->end_date
                        ])
                        ->sum('liter');
                }

                $currentByProductProduction = \DB::table('by_product_productions')
                    ->where('by_product_productions.produced_item_id', $item->id)
                    ->whereBetween('date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('production_quantity');

                $currentUsedProduction = \DB::table('by_product_productions')
                    ->where('by_product_productions.used_item_id', $item->id)
                    ->whereBetween('date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('used_quantity');
                $sale = \DB::table('sales')
                    ->join('sales_masters', 'sales_masters.id', '=', 'sales.master_id')
                    ->where('sales.product_items_id', $item->id)
                    ->whereBetween('date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('sales.quantity');

                $byProductOrderSale = \DB::table('product_order_details')
                    ->join('product_orders', 'product_orders.id', '=', 'product_order_details.product_order_id')
                    ->where('product_orders.status', 2)
                    ->where('product_order_details.product_id', $item->id)
                    ->whereBetween('product_orders.date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('product_order_details.quantity');

                $currentSale =  $sale +  $byProductOrderSale;


                $openingStock = $previousProduction + $previousByProductProduction
                    - $previousUsedProduction
                    - $previousSale -  $previousByProductSale;

                $closingStock = ($openingStock + $currentProduction + $currentByProductProduction)
                    - $currentUsedProduction
                    - $currentSale;

                $stockReports[] = [
                    'item_name'                  => $item->name,
                    'opening_stock'              => $openingStock,
                    'currentProduction'          => $currentProduction,
                    'currentByProductProduction' => $currentByProductProduction,
                    'currentUsedProduction'      => $currentUsedProduction,
                    'currentSale'                => $currentSale,
                    'closing_stock'              => $closingStock,
                ];
            }

            $data['stockReports'] = $stockReports;
        }
        return view('item_stock_report.report', $data);
    }
}
