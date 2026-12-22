<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\ItemStock;
use App\Models\PurchaseItem;
use App\Models\PurchaseItemCategory;
use App\Models\VaccineRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VaccineRecordController extends Controller
{
    // public function index(Request $request)
    // {
    //     $data['main_menu']  = 'cattel_vaccine_management';
    //     $data['child_menu'] = 'vaccine_record_list';

    //     $data['cattels'] = Cattel::all();
    //     $data['items']   = PurchaseItem::where('category_id', 2)->get();

    //     $start_date = $request->start_date;
    //     $end_date   = $request->end_date;
    //     $cattel_id  = $request->cattel_id;
    //     $item_id    = $request->item_id;

    //     $data['start_date'] = $start_date;
    //     $data['end_date']   = $end_date;
    //     $data['selected_cattel'] = $cattel_id;
    //     $data['selected_item']   = $item_id;

    //     $query = VaccineRecord::with('cattel', 'item')
    //         ->orderBy('date', 'desc');

    //     if ($start_date) {
    //         $query->whereDate('date', '>=', $start_date);
    //     }

    //     if ($end_date) {
    //         $query->whereDate('date', '<=', $end_date);
    //     }

    //     if ($cattel_id) {
    //         $query->where('cattel_id', $cattel_id);
    //     }

    //     if ($item_id) {
    //         $query->where('item_id', $item_id);
    //     }
    //     $data['vaccineRecordsAll'] = $query->get();
    //     // Pagination
    //     $data['vaccineRecords'] = $query->paginate(10);

    //     // Print


    //     // Total quantity
    //     $data['total_quantity'] = $query->sum('quantity');

    //     /**
    //      * 🔴 CORE FIX
    //      * প্রতিটি cattel_id + item_id এর latest record ID
    //      */
    //     $data['latestIds'] = VaccineRecord::select(DB::raw('MAX(id) as id'))
    //         ->groupBy('cattel_id', 'item_id')
    //         ->pluck('id')
    //         ->toArray();

    //     // Today
    //     $data['today'] = Carbon::today();

    //     return view('vaccine_record.index', $data);
    // }

    public function index(Request $request)
    {
        $data['main_menu']  = 'cattel_vaccine_management';
        $data['child_menu'] = 'vaccine_record_list';

        $data['cattels'] = Cattel::all();
        $data['items']   = PurchaseItem::where('category_id', 2)->get();

        $start_date = $request->start_date;
        $end_date   = $request->end_date;
        $cattel_id  = $request->cattel_id;
        $item_id    = $request->item_id;

        $data['start_date'] = $start_date;
        $data['end_date']   = $end_date;
        $data['selected_cattel'] = $cattel_id;
        $data['selected_item']   = $item_id;

        /* ================= BASE QUERY ================= */
        $baseQuery = VaccineRecord::with('cattel', 'item')
            ->when($start_date, fn($q) => $q->whereDate('date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->whereDate('date', '<=', $end_date))
            ->when($cattel_id, fn($q) => $q->where('cattel_id', $cattel_id))
            ->when($item_id, fn($q) => $q->where('item_id', $item_id))
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc'); // 🔥 stable sorting

        /* ====== PAGINATION ====== */
        $data['vaccineRecords'] = (clone $baseQuery)->paginate(10);

        /* ====== PRINT (ALL DATA) ====== */
        $data['vaccineRecordsAll'] = (clone $baseQuery)->get();

        /* ====== TOTAL QUANTITY ====== */
        $data['total_quantity'] = (clone $baseQuery)->sum('quantity');

        /* ====== LATEST RECORD IDS ====== */
        $data['latestIds'] = VaccineRecord::select(DB::raw('MAX(id) as id'))
            ->groupBy('cattel_id', 'item_id')
            ->pluck('id')
            ->toArray();

        $data['today'] = Carbon::today();

        return view('vaccine_record.index', $data);
    }

    public function create(Request $request)
    {
        $data['main_menu']  = 'cattel_vaccine_management';
        $data['child_menu'] = 'vaccine_record_entry';

        $data['cattels'] = Cattel::with('breed', 'category')->where('status', 1)->get();

        if ($request->food_item_id) {
            $data['items'] = PurchaseItem::where('category_id', $request->food_item_id)
                ->where('status', 1)
                ->with('unit')
                ->get();
        } else {
            $data['items'] = collect();
        }
        $data['itemCategories'] = PurchaseItemCategory::where('status', 1)
            ->get();
        // 🔥 সর্বশেষ feed record (প্রতি গরু + item)
        $data['lastFeeds'] = VaccineRecord::latest('date')
            ->get()
            ->groupBy(function ($row) {
                return $row->cattel_id . '_' . $row->item_id;
            });

        return view('vaccine_record.create', $data);
    }

    public function store(Request $request)
    {

        // $request->validate([
        //     'record_date' => 'required|date',
        //     'food' => 'required|array',
        // ]);
        try {
            DB::beginTransaction();
            foreach ($request->food as $cattel_id => $items) {

                $nextApplyDate = $request->next_apply_date[$cattel_id] ?? null;
                $reminderApplyDate = $request->reminder_apply_date[$cattel_id] ?? null;

                foreach ($items as $item_id => $quantity) {

                    if ($quantity > 0) {
                        VaccineRecord::create([
                            'date'                 => $request->record_date,
                            'next_apply_date'     => $nextApplyDate,
                            'reminder_apply_date' => $reminderApplyDate,
                            'cattel_id'            => $cattel_id,
                            'item_id'              => $item_id,
                            'quantity'             => $quantity,
                            'created_by'           => auth()->user()->id,
                        ]);

                        $itemStock = ItemStock::where('item_id', $item_id)->first();

                        $item = PurchaseItem::find($item_id);
                        if (!$itemStock) {
                            return redirect('vaccine-record-entry')->with('error', 'Stock not found for item ID: ' . $item->name);
                        }
                        if ($itemStock->stock < $quantity) {
                            return redirect('vaccine-record-entry')
                                ->with('error', 'Stock is insufficient for item: ' . $item->name .
                                    '. Available: ' . $itemStock->stock . ', Required: ' . $quantity);
                        }
                        $itemStock->stock -= $quantity;

                        $itemStock->update();
                    }
                }
            }

            DB::commit();
            $msg = "ভ্যাকসিন প্রদান রেকর্ড এন্ট্রি সফলভাবে সংরক্ষণ করা হয়েছে";

            return redirect('vaccine-record-entry')->with('success', $msg); // success
        } catch (\Exception $e) {
            DB::rollback();
            $msg = "কিছু একটা সমস্যা হয়েছে";

            return redirect('vaccine-record-entry')->with('error', $msg); // error
        }
    }
}
