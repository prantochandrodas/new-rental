<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\CattelMilkProduction;
use App\Models\MilkEntry;
use App\Models\TotalMilkCollected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CattilMilProductionController extends Controller
{

    public function index(Request $request)
    {

        $data['main_menu']  = 'milk-production';
        $data['child_menu'] = 'cattel-milk-production-list';

        $data['cattels'] = Cattel::where('category_id', 4)->where('status', 1)->get();


        // Default date: আজকের তারিখ
        $start_date = $request->start_date;
        $end_date   = $request->end_date;

        $cattel_id  = $request->cattel_id ?? null;
        $item_id    = $request->item_id ?? null;

        $data['start_date'] = $start_date;
        $data['end_date']   = $end_date;
        $data['selected_cattel'] = $cattel_id;

        $productionRecordsQuery = CattelMilkProduction::with('cattel')->orderBy('date', 'desc');

        if ($start_date) $productionRecordsQuery = $productionRecordsQuery->whereDate('date', '>=', $start_date);
        if ($end_date)   $productionRecordsQuery = $productionRecordsQuery->whereDate('date', '<=', $end_date);
        if ($cattel_id)  $productionRecordsQuery = $productionRecordsQuery->where('cattel_id', $cattel_id);

        $data['productionRecordsAll'] = $productionRecordsQuery->get();
        $data['total_morning_quantity'] = $productionRecordsQuery->sum('morning_production');
        $data['total_afternoon_quantity'] = $productionRecordsQuery->sum('afternoon_production');
        $data['total_night_quantity'] = $productionRecordsQuery->sum('night_production');
        // Pagination এর জন্য
        $data['productionRecords'] = $productionRecordsQuery->paginate(10)->withQueryString();

        // Print এর জন্য সব রেকর্ড



        return view('cattel_milk_production.index', $data);
    }

    public function edit($id)
    {

        $data = CattelMilkProduction::with('cattel')->findOrFail($id);
        return view('cattel_milk_production.edit', compact('data'));
    }

    public function distroy(Request $request, $id)
    {

        try {
            DB::beginTransaction();
            $find = CattelMilkProduction::findOrFail($id);
            $totalStock = TotalMilkCollected::first();
            $totalStock->total_liter -= $find->morning_production;
            $totalStock->total_liter -= $find->afternoon_production;
            $totalStock->total_liter -= $find->night_production;
            $totalStock->update();

            $findMorningMilkProuction = MilkEntry::where('dailymilk_id', 2)->where('date', $find->date)->first();

            if ($findMorningMilkProuction) {
                $findMorningMilkProuction->liter -= $find->morning_production;
                $findMorningMilkProuction->update();
            }
            $findAfternoonMilkProuction = MilkEntry::where('dailymilk_id', 3)->where('date', $find->date)->first();

            if ($findAfternoonMilkProuction) {
                $findAfternoonMilkProuction->liter -= $find->afternoon_production;
                $findAfternoonMilkProuction->update();
            }
            $findNightMilkProuction = MilkEntry::where('dailymilk_id', 4)->where('date', $find->date)->first();

            if ($findNightMilkProuction) {
                $findNightMilkProuction->liter -= $find->night_production;
                $findNightMilkProuction->update();
            }
            $find->delete();
            DB::commit();
            $msg = "Delete  Successfully.";
            return redirect()->back()->with('status', $msg);
        } catch (\Exception $e) {
            $msg = "Data Not Inserted";
            $request->session()->flash('warning', $msg);
            return redirect()->back();
        }
    }

    public function create()
    {
        $data['main_menu']  = 'milk-production';
        $data['child_menu'] = 'cattel-milk-production';

        $data['cattels'] = Cattel::with('breed', 'category')
            ->where('status', 1)
            ->whereHas('lactationRecords', function ($q) {
                $q->where('status', 1);
            })
            ->get();



        $data['lastFeeds'] = CattelMilkProduction::latest('date')
            ->get()
            ->groupBy(function ($row) {
                return $row->cattel_id;
            });

        return view('cattel_milk_production.create', $data);
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'date' => 'required|date',

        ]);


        try {
            DB::beginTransaction();

            $find = CattelMilkProduction::find($id);
            $totalStock = TotalMilkCollected::first();

            $findMorningMilkProuction = MilkEntry::where('dailymilk_id', 2)->where('date', $find->date)->first();

            if ($findMorningMilkProuction) {
                $findMorningMilkProuction->liter -= $find->morning_production;
                $findMorningMilkProuction->update();

                if ($totalStock) {
                    $totalStock->total_liter -= $find->morning_production;
                }
            }
            $findAfternoonMilkProuction = MilkEntry::where('dailymilk_id', 3)->where('date', $find->date)->first();

            if ($findAfternoonMilkProuction) {
                $findAfternoonMilkProuction->liter -= $find->afternoon_production;
                $findAfternoonMilkProuction->update();

                if ($totalStock) {
                    $totalStock->total_liter -=  $find->afternoon_production;
                }
            }
            $findNightMilkProuction = MilkEntry::where('dailymilk_id', 4)->where('date', $find->date)->first();

            if ($findNightMilkProuction) {
                $findNightMilkProuction->liter -= $find->night_production;
                $findNightMilkProuction->update();

                if ($totalStock) {
                    $totalStock->total_liter -=  $find->night_production;
                }
            }



            $data = [
                'date'                 => $request->date,
                'morning_production'   => $request->morning_production,
                'afternoon_production' => $request->afternoon_production,
                'night_production'     => $request->night_production,
                'updated_by'           => auth()->user()->id,
            ];

            $find->update($data);
            if ($request->morning_production > 0) {
                $findMorningMilkProuction = MilkEntry::where('dailymilk_id', 2)->where('date', $request->date)->first();

                $totalStock->total_liter += $request->morning_production;
                if ($findMorningMilkProuction) {
                    $findMorningMilkProuction->liter += $request->morning_production;
                    $findMorningMilkProuction->update();
                } else {
                    MilkEntry::create([
                        'dailymilk_id' => 2,
                        'date' => $request->date,
                        'liter' =>  $request->morning_production,
                        'status' => 1,
                        'item_id' => 1,
                    ]);
                }
            }
            if ($request->afternoon_production > 0) {
                $findAfternooMilkProuction = MilkEntry::where('dailymilk_id', 3)->where('date', $request->date)->first();
                $totalStock->total_liter += $request->afternoon_production;
                if ($findAfternooMilkProuction) {

                    $findAfternooMilkProuction->liter += $request->afternoon_production;
                    $findAfternooMilkProuction->update();
                } else {
                    MilkEntry::create([
                        'dailymilk_id' => 2,
                        'date' => $request->date,
                        'liter' =>  $request->afternoon_production,
                        'status' => 1,
                        'item_id' => 1,
                    ]);
                }
            }
            if ($request->night_production > 0) {
                $findNightMilkProuction = MilkEntry::where('dailymilk_id', 4)->where('date', $request->date)->first();
                $totalStock->total_liter += $request->night_production;
                if ($findNightMilkProuction) {
                    $findNightMilkProuction->liter += $request->night_production;
                    $findNightMilkProuction->update();
                } else {
                    MilkEntry::create([
                        'dailymilk_id' => 2,
                        'date' => $request->date,
                        'liter' =>  $request->night_production,
                        'status' => 1,
                        'item_id' => 1,
                    ]);
                }
            }

            $totalStock->update();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data Updated Successfully!',]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'record_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();
            $totalMilk = 0;
            $totalMorningMilk = 0;
            $totalAfternoonMilk = 0;
            $totalNightMilk = 0;
            foreach ($request->cattel_id as $cattelId) {
                $morning   = $request->morning_production[$cattelId] ?? 0;
                $afternoon = $request->after_noon[$cattelId] ?? 0;
                $night     = $request->night[$cattelId] ?? 0;
                CattelMilkProduction::create([
                    'cattel_id'            => $cattelId,
                    'date'                 => $request->record_date,
                    'morning_production'   => $request->morning_production[$cattelId] ?? 0,
                    'afternoon_production' => $request->after_noon[$cattelId] ?? 0,
                    'night_production'     => $request->night[$cattelId] ?? 0,
                    'created_by'           => auth()->user()->id,
                ]);
                $totalMilk += ($morning + $afternoon + $night);
                $totalMorningMilk  += $morning;
                $totalAfternoonMilk  += $afternoon;
                $totalNightMilk  += $night;
            }

            if ($totalMorningMilk > 0) {

                $findMorningMilkProuction = MilkEntry::where('dailymilk_id', 2)->where('date', $request->record_date)->first();

                if ($findMorningMilkProuction) {
                    $findMorningMilkProuction->liter += $totalMorningMilk;
                    $findMorningMilkProuction->update();
                } else {
                    MilkEntry::create([
                        'dailymilk_id' => 2,
                        'date' => $request->record_date,
                        'liter' =>  $totalMorningMilk,
                        'status' => 1,
                        'item_id' => 1,
                    ]);
                }
            }
            if ($totalAfternoonMilk > 0) {
                $findAfternoonMilkProuction = MilkEntry::where('dailymilk_id', 3)->where('date', $request->record_date)->first();
                if ($findAfternoonMilkProuction) {
                    $findAfternoonMilkProuction->liter += $totalAfternoonMilk;
                    $findAfternoonMilkProuction->update();
                } else {
                    MilkEntry::create([
                        'dailymilk_id' => 3,
                        'date' => $request->record_date,
                        'liter' =>  $totalAfternoonMilk,
                        'status' => 1,
                        'item_id' => 1,
                    ]);
                }
            }
            if ($totalNightMilk > 0) {
                $findNightMilkProuction = MilkEntry::where('dailymilk_id', 4)->where('date', $request->record_date)->first();
                if ($findNightMilkProuction) {
                    $findNightMilkProuction->liter += $totalNightMilk;
                    $findNightMilkProuction->update();
                } else {
                    MilkEntry::create([
                        'dailymilk_id' => 4,
                        'date' => $request->record_date,
                        'liter' =>  $totalNightMilk,
                        'status' => 1,
                        'item_id' => 1,
                    ]);
                }
            }



            $totalStock = TotalMilkCollected::first();
            if ($totalStock) {
                $totalStock->total_liter += $totalMilk;
                $totalStock->update();
            } else {
                TotalMilkCollected::create([
                    'total_liter' => $totalMilk,
                    'item_id' => 1,
                ]);
            }
            DB::commit();
            $msg = "Milk Production Entry Successfully";

            return redirect('cattel-milk-production')->with('success', $msg); // success
        } catch (\Exception $e) {
            DB::rollback();
            $msg = "কিছু একটা সমস্যা হয়েছে";

            return redirect('cattel-milk-production')->with('error', $msg); // error
        }
    }
}