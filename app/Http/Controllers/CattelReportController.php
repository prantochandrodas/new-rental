<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\CattelChild;
use App\Models\CattelHeat;
use App\Models\CattelMilkProduction;
use App\Models\DailyFeedRecord;
use App\Models\LactationRecord;
use App\Models\PurchaseItem;
use App\Models\VaccineRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CattelReportController extends Controller
{
    public function index(Request $request)
    {
        $data['main_menu'] = 'milk_sales_report';
        $data['child_menu'] = 'cattel_report';
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        $cattel = null;
        if ($request->cattel_code) {
            $cattel = Cattel::with('category', 'breed')->where('code', $request->cattel_code)->first();
            if (!$cattel) {
                return back()->with('error', 'এই কোডের কোন গবাদি পশু পাওয়া যায়নি');
            }
        }

        $data['cattels'] = Cattel::where('status', 1)->get();
        $data['cattel'] = null;

        if ($request->start_date && $request->end_date && $cattel) {

            // ================= Food =================
            $foodRecords = DailyFeedRecord::where('cattel_id', $cattel->id)
                ->whereBetween('date', [$request->start_date, $request->end_date])
                ->get();
            $itemIds = $foodRecords->pluck('item_id')->unique();

            $foods = PurchaseItem::whereIn('id', $itemIds)->get();
            $foodUsage = [];
            foreach ($foods as $food) {
                $usedQuantity = $foodRecords
                    ->where('item_id', $food->id)
                    ->sum('quantity');
                $foodUsage[] = [
                    'food' => $food,
                    'used_quantity' => $usedQuantity,
                ];
            }

            // ================= Vaccine =================
            $vaccines = PurchaseItem::where('category_id', 2)->get();
            $vaccineRecords = VaccineRecord::with(['item'])->where('cattel_id', $cattel->id)
                ->whereBetween('date', [$request->start_date, $request->end_date])
                ->get();

            $vaccineUsage = [];
            foreach ($vaccines as $vaccine) {
                $usedQuantity = $vaccineRecords
                    ->where('item_id', $vaccine->id)
                    ->sum('quantity');
                $vaccineUsage[] = [
                    'vaccine' => $vaccine,
                    'used_quantity' => $usedQuantity,
                ];
            }

            // ================= Heat / Insemination =================
            $cattelHeatRecord = CattelHeat::with('inseminations')->where('cattel_id', $cattel->id)
                ->whereBetween('date', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay(),
                ])
                ->get();

            // ================= Milk production (summary) =================
            $milkProductionRecord = CattelMilkProduction::where('cattel_id', $cattel->id)
                ->whereBetween('date', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay(),
                ])
                ->selectRaw('
                MIN(date) as first_date,
                MAX(date) as last_date,
                SUM(morning_production) as total_morning,
                SUM(afternoon_production) as total_afternoon,
                SUM(night_production) as total_night
            ')
                ->first();

            // milk_sale_rate from system_settings
            // Works for both table layouts: (key, value) rows OR a direct milk_sale_rate column
            if (Schema::hasColumn('system_settings', 'milk_sale_rate')) {
                $milkSaleRate = DB::table('system_settings')->value('milk_sale_rate');
            } else {
                $milkSaleRate = DB::table('system_settings')->where('key', 'milk_sale_rate')->value('value');
            }
            $milkSaleRate = (float) ($milkSaleRate ?? 0);

            $totalMilk = 0;
            if ($milkProductionRecord) {
                $totalMilk = (float) ($milkProductionRecord->total_morning ?? 0)
                    + (float) ($milkProductionRecord->total_afternoon ?? 0)
                    + (float) ($milkProductionRecord->total_night ?? 0);
            }
            $totalMilkAmount = $totalMilk * $milkSaleRate;

            // ================= Lactation =================
            $lactations = LactationRecord::where('cattel_id', $cattel->id)
                ->whereBetween('start_date', [
                    $request->start_date,
                    $request->end_date
                ])
                ->get();

            $lactationReports = [];
            foreach ($lactations as $lactation) {
                $milkTotal = CattelMilkProduction::where('cattel_id', $cattel->id)
                    ->whereBetween('date', [
                        Carbon::parse($lactation->start_date)->startOfDay(),
                        Carbon::parse($lactation->end_date)->endOfDay(),
                    ])
                    ->selectRaw('SUM(morning_production + afternoon_production + night_production) as total_milk')
                    ->value('total_milk');

                $lactationReports[] = [
                    'lactation' => $lactation,
                    'total_milk' => $milkTotal ?? 0,
                ];
            }

            // ================= Send to view =================
            $data['lactationReports'] = $lactationReports;
            $data['milkProductionRecord'] = $milkProductionRecord;
            $data['milkSaleRate'] = $milkSaleRate;
            $data['totalMilk'] = $totalMilk;
            $data['totalMilkAmount'] = $totalMilkAmount;
            $data['cattelChilds'] = CattelChild::with('insemination')->where('cattel_id', $cattel->id)->get();
            $data['foods'] = $foodUsage;
            $data['vaccines'] = $vaccineUsage;
            $data['cattelHeatRecord'] = $cattelHeatRecord;
            $data['vaccineRecords'] = $vaccineRecords;
            $data['cattel'] = $cattel;
        }

        $data['company_name'] = Session::get('company_name');
        return view('cattel.report', $data);
    }

    public function getCattelByCode(Request $request)
    {
        $cattel = Cattel::where('code', $request->cattel_code)->first();

        if ($cattel) {
            return response()->json([
                'status' => true,
                'purchase_date' => $cattel->purchase_date,
            ]);
        }

        return response()->json([
            'status' => false
        ]);
    }
}
