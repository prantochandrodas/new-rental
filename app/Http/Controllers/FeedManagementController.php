<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\Company;
use App\Models\DailyFeedRecord;
use App\Models\ItemCategory;
use App\Models\ItemStock;
use App\Models\PurchaseItem;
use App\Models\PurchaseItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedManagementController extends Controller
{

    public function index(Request $request)
    {

        $data['main_menu']  = 'animal_feed_management';
        $data['child_menu'] = 'feed-consume-list';

        $data['cattels'] = Cattel::where('status', 1)->get();
        $data['items']   = PurchaseItem::where('category_id', 1)->where('status', 1)->get();

        // Default date: আজকের তারিখ
        $start_date = $request->start_date;
        $end_date   = $request->end_date;

        $cattel_id  = $request->cattel_id ?? null;
        $item_id    = $request->item_id ?? null;

        $data['start_date'] = $start_date;
        $data['end_date']   = $end_date;
        $data['selected_cattel'] = $cattel_id;
        $data['selected_item']   = $item_id;

        $feedRecordsQuery = DailyFeedRecord::with('cattel', 'item')->orderBy('date', 'desc');

        if ($start_date) $feedRecordsQuery = $feedRecordsQuery->whereDate('date', '>=', $start_date);
        if ($end_date)   $feedRecordsQuery = $feedRecordsQuery->whereDate('date', '<=', $end_date);
        if ($cattel_id)  $feedRecordsQuery = $feedRecordsQuery->where('cattel_id', $cattel_id);
        if ($item_id)    $feedRecordsQuery = $feedRecordsQuery->where('item_id', $item_id);
        $data['feedRecordsAll'] = $feedRecordsQuery->get();
        $data['total_quantity'] = $feedRecordsQuery->sum('quantity');
        // Pagination এর জন্য
        $data['feedRecords'] = $feedRecordsQuery->paginate(10)->withQueryString();

        // Print এর জন্য সব রেকর্ড



        return view('daily_feed.index', $data);
    }







    public function report(Request $request)
    {
        $from = $request->from_date ?? date('Y-m-01');
        $to   = $request->to_date ?? date('Y-m-d');

        $cattels = Cattel::where('status', 1)->get();

        $items = PurchaseItem::where('category_id', 1)
            ->where('status', 1)
            ->with('unit')
            ->get();

        // date range wise SUM
        $feeds = DailyFeedRecord::whereBetween('date', [$from, $to])
            ->select('cattel_id', 'item_id')
            ->selectRaw('SUM(quantity) as total_qty')
            ->groupBy('cattel_id', 'item_id')
            ->get();

        // matrix বানানো
        $feedMatrix = [];
        foreach ($feeds as $feed) {
            $feedMatrix[$feed->cattel_id][$feed->item_id] = $feed->total_qty;
        }

        return view('daily_feed.report', compact(
            'from',
            'to',
            'cattels',
            'items',
            'feedMatrix'
        ));
    }
    public function create(Request $request)
    {

        $data['main_menu']  = 'animal_feed_management';
        $data['child_menu'] = 'daily-feed-entry';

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
        $data['lastFeeds'] = DailyFeedRecord::latest('date')
            ->get()
            ->groupBy(function ($row) {
                return $row->cattel_id . '_' . $row->item_id;
            });
        $data['stocks'] = ItemStock::whereIn('item_id', $data['items']->pluck('id'))
            ->where('company_id', auth()->user()->company_id) // apnar company ber korar jei way ache seta dien
            ->pluck('stock', 'item_id');
        return view('daily_feed.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'record_date' => 'required|date',
            'food' => 'required|array',
        ]);



        try {
            DB::beginTransaction();
            foreach ($request->food as $cattel_id => $items) {

                foreach ($items as $item_id => $quantity) {
                    if ($quantity > 0) {
                        DailyFeedRecord::create([
                            'date'        => $request->record_date,
                            'cattel_id'   => $cattel_id,
                            'item_id'     => $item_id,
                            'quantity'    => $quantity,
                            'created_by'  => auth()->user()->id,
                        ]);

                        $itemStock = ItemStock::where('item_id', $item_id)->first();
                        $item = PurchaseItem::find($item_id);
                        if (!$itemStock) {
                            return redirect('daily-feed-entry')->with('error', 'Stock not found for item ID: ' . $item->name);
                        }

                        if ($itemStock->stock < $quantity) {
                            return redirect('daily-feed-entry')
                                ->with('error', 'Stock is insufficient for item: ' . $item->name .
                                    '. Available: ' . $itemStock->stock . ', Required: ' . $quantity);
                        }

                        $itemStock->stock -= $quantity;

                        $itemStock->update();
                    }
                }
            }

            DB::commit();
            $msg = "দৈনিক খাদ্য রেকর্ড সফলভাবে সংরক্ষণ করা হয়েছে";

            return redirect('daily-feed-entry')->with('success', $msg); // success
        } catch (\Exception $e) {
            DB::rollback();
            $msg = "কিছু একটা সমস্যা হয়েছে";

            return redirect('daily-feed-entry')->with('error' . $msg); // error
        }
    }
}
