<?php

namespace App\Http\Controllers;

use App\Models\PurchaseItem;
use App\Models\PurchaseItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class InventoryStockReportController extends Controller
{
    public function report(Request $request)
    {
        $data['main_menu']  = 'milk_sales_report';
        $data['child_menu'] = 'inventory_stock_report';
        $company_name = Session::get('company_name');
        $data['company_name'] = $company_name;




        $data['items'] = PurchaseItem::where('status', 1)->get();
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        $previousPurchase = null;
        $currentPurchase = null;
        if ($request->start_date && $request->end_date) {

            $stockReports = [];



            if ($request->food_item_id) {

                $items = $request->item_id
                    ? PurchaseItem::where('category_id', $request->food_item_id)->where('id', $request->item_id)->get()
                    : PurchaseItem::where('category_id', $request->food_item_id)->where('status', 1)->get();
            } else {
                $items = $request->item_id
                    ? PurchaseItem::where('id', $request->item_id)->get()
                    : PurchaseItem::where('status', 1)->get();
            }

            foreach ($items as $item) {

                // PURCHASE
                $previousPurchase = \DB::table('purchase_mrr_details')
                    ->join('purchase_mrrs', 'purchase_mrrs.id', '=', 'purchase_mrr_details.mrr_no')
                    ->where('purchase_mrr_details.item_id', $item->id)
                    ->whereDate('purchase_mrrs.date', '<', $request->start_date)
                    ->sum('purchase_mrr_details.quantity');

                $currentPurchase = \DB::table('purchase_mrr_details')
                    ->join('purchase_mrrs', 'purchase_mrrs.id', '=', 'purchase_mrr_details.mrr_no')
                    ->where('purchase_mrr_details.item_id', $item->id)
                    ->whereBetween('purchase_mrrs.date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('purchase_mrr_details.quantity');

                // FOOD CONSUMPTION
                $previousFoodConsumption = \DB::table('daily_feed_records')
                    ->where('item_id', $item->id)
                    ->whereDate('date', '<', $request->start_date)
                    ->sum('quantity');

                $currentFoodConsumption = \DB::table('daily_feed_records')
                    ->where('item_id', $item->id)
                    ->whereBetween('date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('quantity');

                // VACCINE CONSUMPTION
                $previousVaccineConsumption = \DB::table('vaccine_records')
                    ->where('item_id', $item->id)
                    ->whereDate('date', '<', $request->start_date)
                    ->sum('quantity');

                $currentVaccineConsumption = \DB::table('vaccine_records')
                    ->where('item_id', $item->id)
                    ->whereBetween('date', [
                        $request->start_date,
                        $request->end_date
                    ])
                    ->sum('quantity');

                // STOCK
                $openingStock = $previousPurchase
                    - $previousFoodConsumption
                    - $previousVaccineConsumption;

                $closingStock = ($openingStock + $currentPurchase)
                    - $currentFoodConsumption
                    - $currentVaccineConsumption;

                $stockReports[] = [
                    'item_name' => $item->name,
                    'opening_stock' => $openingStock,
                    'purchase' => $currentPurchase,
                    'consumption' => $currentFoodConsumption + $currentVaccineConsumption,
                    'closing_stock' => $closingStock,
                ];
            }

            $data['stockReports'] = $stockReports;
        }



        $data['itemCategories'] = PurchaseItemCategory::where('status', 1)
            ->get();
        return view('inventory_stock_report.report', $data);
    }
}