<?php

namespace App\Http\Controllers;

use App\Models\MilkAdjustEntry;
use App\Models\MilkStockAdjust;
use App\Models\ProductItem;
use App\Models\TotalMilkCollected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class MilkAdjustEntryController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all());
        $data['main_menu'] = 'stock';
        $data['child_menu'] = 'milkadjustentry';
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        $data['company_name'] = Session::get('company_name');
        // Retrieve all milk adjust entries




        // Retrieve milk stock adjustments (assuming you have a MilkStockAdjust model)

        $milkAdjustEntries = MilkAdjustEntry::with('milkStockAdjust');

        $where = array();


        if ($request->type_id) {
            $milkAdjustEntries->when($request->type_id, function ($q, $type_id) {
                $q->where('milkstockadjusts_id', $type_id);
            });
        }
        if ($request->start_date) {
            $where['start_date'] = $request->start_date;
            $milkAdjustEntries = $milkAdjustEntries->whereDate('date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $where['end_date'] = $request->end_date;
            $milkAdjustEntries = $milkAdjustEntries->whereDate('date', '<=', $request->end_date);
        }
        $allMillkAdjustEntries = $milkAdjustEntries->get();
        $totalMillk = $allMillkAdjustEntries->sum('liter_loss');
        $milkAdjustEntries = $milkAdjustEntries->orderBy('id', 'desc')->paginate(20);
        $milkAdjustEntries->appends($where);
        $data['milkAdjustEntries'] = $milkAdjustEntries;


        $milkStockAdjusts = MilkStockAdjust::all();
        $adjustment_type = MilkStockAdjust::where('status', 1)->get();

        // Retrieve product items (assuming you have a ProductItem model)
        $productItems = ProductItem::all();

        // Pass all variables to the view
        return view('cow_farm.milk_adjust_entries.index', $data, compact('adjustment_type', 'totalMillk', 'milkStockAdjusts', 'productItems'));
    }


    public function create()
    {
        $data['main_menu'] = 'milk_milkstockadjust';
        $data['child_menu'] = 'milkadjustentry';
        $milkStockAdjusts = MilkStockAdjust::where('status', 1)->get();
        $productItems = ProductItem::all();

        // Calculate the total milk collected
        $totalMilkCollected = TotalMilkCollected::sum('total_liter');

        return view('cow_farm.milk_adjust_entries.create', compact('milkStockAdjusts', 'productItems', 'totalMilkCollected'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'milkstockadjusts_id' => 'required|exists:milkstockadjusts,id',
            'product_items_id' => 'required|exists:product_items,id',
            'liter_loss' => 'required|numeric',
        ]);

        try {
            // Begin transaction
            DB::beginTransaction();

            // Retrieve the current total milk collected
            $totalMilk = TotalMilkCollected::sum('total_liter');

            // Calculate the new total after applying the liter loss
            $newTotalMilk = $totalMilk - $request->liter_loss;

            if ($newTotalMilk < 0) {
                return redirect()->back()->withErrors(['error' => 'Insufficient milk stock for the loss adjustment.']);
            }

            // Update the Total Milk Collected record (this could be handled based on your database structure)
            // Example: Update the total milk for a specific record or all records if applicable
            $milkRecord = TotalMilkCollected::first();  // Update based on your logic
            $milkRecord->total_liter = $newTotalMilk;
            $milkRecord->save();

            // Create the Milk Adjust Entry
            $validated['status'] = 1;
            MilkAdjustEntry::create($request->all());

            // Commit the transaction
            DB::commit();

            return redirect()->route('milk_adjust_entries.index')->with('success', 'Milk Adjust Entry created successfully.');
        } catch (\Exception $e) {
            // Rollback if something goes wrong
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    // public function edit(MilkAdjustEntry $milkAdjustEntry)
    // {
    //     $milkStockAdjusts = MilkStockAdjust::all();
    //     $productItems = ProductItem::all();
    //     return view('cow_farm.milk_adjust_entries.edit', compact('milkAdjustEntry', 'milkStockAdjusts', 'productItems'));
    // }

    public function edit(MilkAdjustEntry $milkAdjustEntry)
    {
        $milkStockAdjusts = MilkStockAdjust::all();
        $productItems = ProductItem::all();
        return view('cow_farm.milk_adjust_entries.edit', compact('milkAdjustEntry', 'milkStockAdjusts', 'productItems'));
    }



    public function update(Request $request, MilkAdjustEntry $milkAdjustEntry)
    {
        $request->validate([
            'milkstockadjusts_id' => 'required|exists:milkstockadjusts,id',
            'product_items_id' => 'required|exists:product_items,id',
            'liter_loss' => 'required|numeric',
        ]);

        $milkAdjustEntry->update($request->all());

        return redirect()->route('milk_adjust_entries.index')->with('success', 'Milk Adjust Entry updated successfully.');
    }

    public function show(MilkAdjustEntry $milkAdjustEntry)
    {
        return view('cow_farm.milk_adjust_entries.show', compact('milkAdjustEntry'));
    }

    public function destroy(MilkAdjustEntry $milkAdjustEntry)
    {
        $milkAdjustEntry->delete();

        return redirect()->route('milk_adjust_entries.index')->with('success', 'Milk Adjust Entry deleted successfully.');
    }


    public function changeStatus(MilkAdjustEntry $milkAdjustEntry)
    {
        // Toggle the status
        $milkAdjustEntry->status = !$milkAdjustEntry->status;
        $milkAdjustEntry->save();

        // Return a JSON response with the updated status
        return response()->json([
            'success' => 'Status updated successfully!',
            'status' => $milkAdjustEntry->status
        ]);
    }
}
