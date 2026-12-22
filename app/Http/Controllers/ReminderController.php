<?php

namespace App\Http\Controllers;

use App\Models\ItemStock;
use App\Models\PurchaseItem;
use App\Models\VaccineRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReminderController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1) Vaccine reminders (প্রতিটি cattel + item এর latest record)
        $vaccineReminders = VaccineRecord::select('vaccine_records.*')
            ->whereDate('reminder_apply_date', '<=', $today)
            ->join(
                DB::raw('(SELECT cattel_id, item_id, MAX(id) as max_id
                          FROM vaccine_records
                          GROUP BY cattel_id, item_id) as latest'),
                function ($join) {
                    $join->on('vaccine_records.cattel_id', '=', 'latest.cattel_id')
                        ->on('vaccine_records.item_id', '=', 'latest.item_id')
                        ->on('vaccine_records.id', '=', 'latest.max_id');
                }
            )
            ->with(['cattel', 'item'])
            ->orderBy('vaccine_records.next_apply_date')
            ->get();

        // 2) Stock reminders (N+1 query ছাড়া)
        $stocks = ItemStock::pluck('stock', 'item_id');

        $stockReminders = PurchaseItem::all()
            ->map(function ($item) use ($stocks) {
                $item->current_stock = $stocks[$item->id] ?? 0;
                return $item;
            })
            ->filter(fn($item) => $item->current_stock <= $item->minimum_stock)
            ->values();

        return view('cow_farm.reminders.index', [
            'vaccineReminders' => $vaccineReminders,
            'stockReminders'   => $stockReminders,
            'today'            => $today,
        ]);
    }
}
