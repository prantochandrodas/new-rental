<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\CattelPurchasePayment;
use App\Models\CattelSale;
use App\Models\Company;
use App\Models\DailyFeedRecord;
use App\Models\PurchaseItem;
use App\Models\PurchaseMrrDetails;
use App\Models\VaccineRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
// use Barryvdh\DomPDF\Facade\Pdf;

class CattelLedgerController extends Controller
{
    // public function index()
    // {
    //     $data['main_menu']          = 'milk_sales_report';
    //     $data['child_menu']         = 'cattel_ledger';

    //     $data['company_name']       = Session::get('company_name');
    //     $data['cattels']       = Cattel::all();





    //     return view('cattel.ledger', $data);
    // }


    // public function cattelLedgerListView(Request $request)
    // {


    //     $findCompany                = Company::findOrFail(2);
    //     $company_name               = $findCompany->name;

    //     $cattelPurchaseExpenses  = '';
    //     $cattelSaleIncome  = '';
    //     $milkProduction  = '';
    //     $milkSaleIncome  = '';
    //     $totalMilkProduction  = '';

    //     $cattel_id                    = $request->cattel_id;
    //     $cattel = Cattel::find($cattel_id);

    //     if ($cattel) {
    //         $cattelPurchaseExpenses  = $cattel->price;

    //         $cattelSale = CattelSale::where('cattel_id', $cattel->id)->first();
    //         $cattelSaleIncome  =  $cattelSale->price ?? 0;

    //         // milk production

    //         $milkProduction = \DB::table('cattel_milk_productions')
    //             ->where('cattel_id', $cattel_id)
    //             ->selectRaw('
    //                 SUM(COALESCE(morning_production,0)) as total_morning,
    //                 SUM(COALESCE(afternoon_production,0)) as total_afternoon,
    //                 SUM(COALESCE(night_production,0)) as total_night
    //             ')
    //             ->first();

    //         $totalMilkProduction =
    //             ($milkProduction->total_morning ?? 0) +
    //             ($milkProduction->total_afternoon ?? 0) +
    //             ($milkProduction->total_night ?? 0);


    //         $systemSetting = \DB::table('system_settings')->first();
    //         $milkSaleRate = $systemSetting->milk_sale_rate ?? 0;

    //         // Total milk sale income
    //         $milkSaleIncome = $totalMilkProduction * $milkSaleRate;
    //     }


    //     $dailyFeeds = DailyFeedRecord::where('cattel_id', $cattel_id)
    //         ->select('item_id', \DB::raw('SUM(quantity) as total_quantity'))
    //         ->groupBy('item_id')
    //         ->get();

    //     $feedSummary = [];

    //     foreach ($dailyFeeds as $feed) {
    //         $item = PurchaseItem::with('unit')->find($feed->item_id);
    //         if ($item) {
    //             $total_quantity = $feed->total_quantity;
    //             $unit_price     = $item->purchase_price;
    //             $unit_name     = $item->unit->name ?? '';
    //             $feedSummary[] = [
    //                 'item_name'  => $item->name,
    //                 'unit_name'  => $unit_name,
    //                 'total_quantity' => $total_quantity,
    //                 'unit_price' => $unit_price,
    //                 'total_cost' => $total_quantity * $unit_price,
    //             ];
    //         }
    //     }

    //     $vaccineRecords = VaccineRecord::where('cattel_id', $cattel_id)
    //         ->select('item_id', \DB::raw('SUM(quantity) as total_quantity'))
    //         ->groupBy('item_id')
    //         ->get();
    //     $vaccineSummary = [];
    //     foreach ($vaccineRecords as $vaccine) {
    //         $item = PurchaseItem::with('unit')->find($vaccine->item_id);
    //         if ($item) {
    //             $total_quantity = $vaccine->total_quantity;
    //             $unit_price     = $item->purchase_price;

    //             $unit_name     = $item->unit->name ?? '';
    //             $vaccineSummary[] = [
    //                 'item_name'  => $item->name,
    //                 'unit_name'  => $unit_name,
    //                 'total_quantity' => $total_quantity,
    //                 'unit_price' => $unit_price,
    //                 'total_cost' => $total_quantity * $unit_price,
    //             ];
    //         }
    //     }


    //     return view('cattel.cattel_ledger_list', compact(
    //         'company_name',
    //         'cattelSaleIncome',
    //         'cattelPurchaseExpenses',
    //         'totalMilkProduction',
    //         'milkSaleIncome',
    //         'vaccineSummary',
    //         'cattel',
    //         'feedSummary'
    //     ));
    // }

    public function index()
    {

        $data['main_menu']    = 'milk_sales_report';
        $data['child_menu']   = 'cattel_ledger';
        $data['company_name'] = Session::get('company_name');
        $data['cattels']      = Cattel::all();

        return view('cattel.ledger', $data);
    }


    public function cattelLedgerListView(Request $request)
    {
        $findCompany  = Company::findOrFail(2);
        $company_name = $findCompany->name;

        // Date range
        $from_date = $request->from_date ?? date('Y-01-01');
        $to_date   = $request->to_date   ?? date('Y-m-d');

        $cattelPurchaseExpenses = 0;
        $cattelSaleIncome       = 0;
        $totalMilkProduction    = 0;
        $milkSaleIncome         = 0;
        $milkSaleRate           = 0;
        $milkRows               = collect();
        $openingBalance         = 0;
        $cattel_id              = $request->cattel_id;
        $cattel                 = Cattel::with('breed', 'category')->find($cattel_id);

        // ─── Daily rates & default rate (needed for opening balance too) ────────
        $systemSetting = DB::table('system_settings')->first();
        $defaultRate   = $systemSetting->milk_sale_rate ?? 0;

        $allDailyRates = DB::table('daily_average_milk_sale_prices')
            ->pluck('average_price', 'date'); // entire table [date => price]

        if ($cattel) {
            $cattelPurchaseExpenses = $cattel->price;

            // $cattelSale       = CattelSale::where('cattel_id', $cattel->id)->first();
            $cattelSaleRow = DB::table('cattel_sale_details as d')
                ->join('cattel_sales as s', 's.id', '=', 'd.cattel_sale_id')
                ->where('d.cattel_id', $cattel->id)
                ->where('s.status', 2)
                ->orderByDesc('s.id')          // jodi ekই cattel confirmed sale e ekadhikbar thake, shesh ta
                ->select('d.price', 's.date')
                ->first();
            $cattelSaleIncome = $cattelSaleRow->price ?? 0;

            // ─── Milk production within date range ──────────────────────────────
            $dailyRates = $allDailyRates->filter(function ($price, $date) use ($from_date, $to_date) {
                return $date >= $from_date && $date <= $to_date;
            });

            $milkProduction = DB::table('cattel_milk_productions')
                ->where('cattel_id', $cattel_id)
                ->whereBetween('date', [$from_date, $to_date])
                ->selectRaw('
                SUM(COALESCE(morning_production,0))   as total_morning,
                SUM(COALESCE(afternoon_production,0)) as total_afternoon,
                SUM(COALESCE(night_production,0))     as total_night
            ')
                ->first();

            $totalMilkProduction =
                ($milkProduction->total_morning   ?? 0) +
                ($milkProduction->total_afternoon ?? 0) +
                ($milkProduction->total_night     ?? 0);

            // ─── Milk rows (current period) ─────────────────────────────────────
            $milkRows = DB::table('cattel_milk_productions')
                ->where('cattel_id', $cattel_id)
                ->whereBetween('date', [$from_date, $to_date])
                ->orderBy('date')
                ->get();

            foreach ($milkRows as $row) {
                $row->milk_sale_rate = $allDailyRates[$row->date] ?? $defaultRate;
                $row->total_milk     =
                    ($row->morning_production   ?? 0) +
                    ($row->afternoon_production ?? 0) +
                    ($row->night_production     ?? 0);
                $row->income = $row->total_milk * $row->milk_sale_rate;
            }

            $milkSaleIncome = collect($milkRows)->sum('income');

            // ════════════════════════════════════════════════════════════════════
            // OPENING BALANCE — everything BEFORE from_date
            // ════════════════════════════════════════════════════════════════════

            // 1. Previous milk income
            $prevMilkRows    = DB::table('cattel_milk_productions')
                ->where('cattel_id', $cattel_id)
                ->where('date', '<', $from_date)
                ->get();



            $prevMilkIncome = 0;
            foreach ($prevMilkRows as $row) {
                $rate            = $allDailyRates[$row->date] ?? $defaultRate;
                $total           =
                    ($row->morning_production   ?? 0) +
                    ($row->afternoon_production ?? 0) +
                    ($row->night_production     ?? 0);
                $prevMilkIncome += $total * $rate;
            }

            // 2. Previous cattel sale income (if sold before from_date)
            $prevCattelSaleIncome = 0;
            if ($cattelSaleRow && $cattelSaleRow->date < $from_date) {
                $prevCattelSaleIncome = $cattelSaleRow->price ?? 0;
            }

            // 3. Previous feed cost
            $prevDailyFeeds = DailyFeedRecord::where('cattel_id', $cattel_id)
                ->where('date', '<', $from_date)
                ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
                ->groupBy('item_id')
                ->get();

            $prevFeedCost = 0;
            foreach ($prevDailyFeeds as $feed) {
                $item = PurchaseItem::with('unit')->find($feed->item_id);
                if ($item) {
                    $prevPurchase = PurchaseMrrDetails::join('purchase_mrrs', 'purchase_mrr_details.mrr_no', '=', 'purchase_mrrs.id')
                        ->where('purchase_mrr_details.item_id', $feed->item_id)
                        ->where('purchase_mrrs.date', '<', $from_date)
                        ->where('purchase_mrrs.status', 1)
                        ->selectRaw('
                        SUM(purchase_mrr_details.quantity) as total_purchase_qty,
                        SUM(purchase_mrr_details.quantity * purchase_mrr_details.price) as total_purchase_amount
                    ')
                        ->first();

                    $avgPrice = 0;
                    if ($prevPurchase && $prevPurchase->total_purchase_qty > 0) {
                        $avgPrice = $prevPurchase->total_purchase_amount / $prevPurchase->total_purchase_qty;
                    }

                    $prevFeedCost += $feed->total_quantity * $avgPrice;
                }
            }

            // 4. Previous vaccine cost
            $prevVaccines = VaccineRecord::where('cattel_id', $cattel_id)
                ->where('date', '<', $from_date)
                ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
                ->groupBy('item_id')
                ->get();

            $prevVaccineCost = 0;
            foreach ($prevVaccines as $vaccine) {
                $item = PurchaseItem::with('unit')->find($vaccine->item_id);
                if ($item) {
                    $prevVaccineCost += $vaccine->total_quantity * $item->purchase_price;
                }
            }

            // 5. Opening balance = prev income − (purchase price + prev expenses)
            //    Purchase price is counted only once (not per period)
            $previoutCattelVlaue = 0;
            if ($prevCattelSaleIncome == 0) {
                $previoutCattelVlaue = $cattelPurchaseExpenses;
            }

            $prevIncome   = $prevMilkIncome + $prevCattelSaleIncome;

            $prevExpense  = $cattelPurchaseExpenses + $prevFeedCost + $prevVaccineCost -  $previoutCattelVlaue;
            $openingBalance = $prevIncome - $prevExpense;
        }

        // ─── Daily feeds within date range ──────────────────────────────────────
        $dailyFeeds = DailyFeedRecord::where('cattel_id', $cattel_id)
            ->whereBetween('date', [$from_date, $to_date])
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->get();

        $feedSummary   = [];
        $totalFeedCost = 0;

        foreach ($dailyFeeds as $feed) {
            $item = PurchaseItem::with('unit')->find($feed->item_id);
            if ($item) {
                $purchaseSummary = PurchaseMrrDetails::join('purchase_mrrs', 'purchase_mrr_details.mrr_no', '=', 'purchase_mrrs.id')
                    ->where('purchase_mrr_details.item_id', $feed->item_id)
                    ->where('purchase_mrrs.status', 1)
                    ->selectRaw('
                    SUM(purchase_mrr_details.quantity) as total_purchase_qty,
                    SUM(purchase_mrr_details.quantity * purchase_mrr_details.price) as total_purchase_amount
                ')
                    ->first();

                $averagePrice = 0;
                if ($purchaseSummary && $purchaseSummary->total_purchase_qty > 0) {
                    $averagePrice = $purchaseSummary->total_purchase_amount / $purchaseSummary->total_purchase_qty;
                }
                $total_quantity  = $feed->total_quantity;
                $unit_name       = $item->unit->name ?? '';
                $total_cost      = $total_quantity * $averagePrice;
                $totalFeedCost  += $total_cost;

                $feedSummary[] = [
                    'item_name'      => $item->name,
                    'unit_name'      => $unit_name,
                    'total_quantity' => $total_quantity,
                    'unit_price'     => round($averagePrice, 2),
                    'total_cost'     => round($total_cost, 2),
                ];
            }
        }

        // ─── Vaccine records within date range ──────────────────────────────────
        $vaccineRecords = VaccineRecord::where('cattel_id', $cattel_id)
            ->whereBetween('date', [$from_date, $to_date])
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->get();

        $vaccineSummary   = [];
        $totalVaccineCost = 0;

        foreach ($vaccineRecords as $vaccine) {
            $item = PurchaseItem::with('unit')->find($vaccine->item_id);
            if ($item) {
                $total_quantity    = $vaccine->total_quantity;
                $unit_price        = $item->purchase_price;
                $unit_name         = $item->unit->name ?? '';
                $total_cost        = $total_quantity * $unit_price;
                $totalVaccineCost += $total_cost;

                $vaccineSummary[] = [
                    'item_name'      => $item->name,
                    'unit_name'      => $unit_name,
                    'total_quantity' => $total_quantity,
                    'unit_price'     => $unit_price,
                    'total_cost'     => $total_cost,
                ];
            }
        }

        // ─── Current period cattel value (if not yet sold) ──────────────────────
        $cattelValue = 0;
        if ($cattelSaleIncome == 0) {
            $cattelValue = $cattelPurchaseExpenses;
        }

        // ─── Summary ────────────────────────────────────────────────────────────
        $totalIncome  = $cattelSaleIncome + $milkSaleIncome + $cattelValue;
        $totalExpense = $cattelPurchaseExpenses + $totalFeedCost + $totalVaccineCost;

        $netBalance   = $openingBalance + $totalIncome - $totalExpense;

        return view('cattel.cattel_ledger_list', compact(
            'company_name',
            'cattel',
            'from_date',
            'to_date',
            'cattelSaleIncome',
            'cattelPurchaseExpenses',
            'totalMilkProduction',
            'milkSaleIncome',
            'milkSaleRate',
            'feedSummary',
            'vaccineSummary',
            'totalFeedCost',
            'totalVaccineCost',
            'totalIncome',
            'totalExpense',
            'netBalance',
            'milkRows',
            'defaultRate',
            'openingBalance',      // ← নতুন
        ));
    }

    /**
     * Export Cattel Ledger as PDF
     */
}