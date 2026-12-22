<?php

namespace App\Http\Controllers;

use App\Models\TotalMilkCollected;
use App\Models\MilkEntry;
use App\Models\DailyMilk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;



class MilkEntryController extends Controller
{

    public function index(Request $request)
    {
        $data['main_menu']              = 'milk-production';
        $data['child_menu']             = 'milk-production-entries';

        $data['dailyMilks']             = DailyMilk::all();



        $milkEntries = MilkEntry::with('dailyMilk')->get();  // Fetch the milk entries along with daily milk relationships
        // $dailyMilks = DailyMilk::all();  // Fetch all daily milk entries

        if ($request->ajax()) {
            return DataTables::of($milkEntries)
                ->addIndexColumn()  // Add the index column
                ->editColumn('status', function ($entry) {
                    return $entry->status ? 'Active' : 'Inactive';  // Customize status display
                })

                ->addColumn('actions', function ($entry) {
                    $statusButton = $entry->status
                        ? '<button class="btn btn-sm btn-success" onclick="changeStatus(' . $entry->id . ', false)">Active</button>'
                        : '<button class="btn btn-sm btn-danger" onclick="changeStatus(' . $entry->id . ', true)">Inactive</button>';

                    $editButton = '<button class="btn btn-sm btn-info" onclick="loadEditBody(' . $entry->id . ', \'' . $entry->dailyMilk->name . '\', \'' . $entry->date . '\', ' . $entry->liter . ')">Edit</button>';
                    $deleteButton = '<form action="' . route('milk-production-entries.destroy', $entry->id) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this Milk Entry?\');">
                                        ' . csrf_field() . method_field('DELETE') . '
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>';

                    return $statusButton . ' ' . $editButton . ' ' . $deleteButton;
                })



                ->addColumn('dailyMilk', function ($entry) {
                    return $entry->dailyMilk->name ?? 'N/A';  // Show Daily Milk name
                })
                ->addColumn('date', function ($entry) {
                    return $entry->date;  // Format the date properly
                })
                ->addColumn('liter', function ($entry) {
                    return $entry->liter;  // Display the liter value
                })
                ->rawColumns(['actions'])  // Allow raw HTML in the actions column
                ->make(true);  // Return the DataTables response as JSON
        }

        // Pass $dailyMilks to the view
        return view('cow_farm.milk_entry.index', $data);
        // return view('cow_farm.milk_entry.index', compact('dailyMilks'));
    }



    public function create()
    {
        $dailyMilks = DailyMilk::where('status', 1)->get(); // Only active Daily Milk records
        return view('cow_farm.milk_entry.create', compact('dailyMilks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'date' => 'required|date',
            'morning_liter' => 'nullable|numeric|min:0',
            'afternoon_liter' => 'nullable|numeric|min:0',
            'night_liter' => 'nullable|numeric|min:0',
        ]);

        $validated['status'] = 1; // Default status to active
        $validated['item_id'] = 1; // Default status to active
        $totalStock = TotalMilkCollected::first();
        if ($request->morning_liter !== null) {
            MilkEntry::create([
                'dailymilk_id' => 2,
                'date' => $validated['date'],
                'liter' => $request->morning_liter,
                'status' => $validated['status'],
                'item_id' => $validated['item_id'],
            ]);
            if ($totalStock) {
                $totalStock->total_liter += $request->morning_liter;
                $totalStock->update();
            } else {
                TotalMilkCollected::create([
                    'total_liter' => $request->morning_liter,
                    'item_id' => 1,
                ]);
            }
        }

        if ($request->afternoon_liter !== null) {
            MilkEntry::create([
                'dailymilk_id' => 3,
                'date' => $validated['date'],
                'liter' => $request->afternoon_liter,
                'status' => $validated['status'],
                'item_id' => $validated['item_id'],
            ]);
            if ($totalStock) {
                $totalStock->total_liter += $request->afternoon_liter;
                $totalStock->update();
            } else {
                TotalMilkCollected::create([
                    'total_liter' => $request->afternoon_liter,
                    'item_id' => 1,
                ]);
            }
        }

        if ($request->night_liter !== null) {
            MilkEntry::create([
                'dailymilk_id' => 4,
                'date' => $validated['date'],
                'liter' => $request->night_liter,
                'status' => $validated['status'],
                'item_id' => $validated['item_id'],
            ]);
            if ($totalStock) {
                $totalStock->total_liter += $request->night_liter;
                $totalStock->update();
            } else {
                TotalMilkCollected::create([
                    'total_liter' => $request->night_liter,
                    'item_id' => 1,
                ]);
            }
        }


        return redirect()->route('milk-production-entries.index')->with('modal_message', 'production information added successfully!');
    }

    public function show(MilkEntry $milkEntry)
    {
        $milkEntry->load('dailyMilk');
        return view('cow_farm.milk_entry.show', compact('milkEntry'));
    }

    public function edit($id)
    {
        $milkEntry = MilkEntry::findOrFail($id);
        $dailyMilks = DailyMilk::where('status', 1)->get();

        return view('cow_farm.milk_entry.edit', compact('milkEntry', 'dailyMilks'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'dailymilk_id' => 'required|exists:daily_milks,id',
            'date' => 'required|date',
            'liter' => 'required|numeric|min:0',
        ]);
        $totalStock = TotalMilkCollected::first();
        $milkEntry = MilkEntry::findOrFail($id);
        if ($milkEntry) {
            $newGivenStock =  $request->liter - $milkEntry->liter;


            if ($totalStock->total_liter + $newGivenStock  < 0) {
                return redirect()->route('milk-production-entries.index')->with('modal_error_message', 'Stock already Used successfully!');
            } else {
                $totalStock->total_liter += $newGivenStock;
                $totalStock->update();
                $milkEntry->update($validated);
                return redirect()->route('milk-production-entries.index')->with('modal_message', 'production information updated successfully!');
            }
        }


        // $milkEntry->update($validated);




    }




    public function destroy($id)
    {
        $milkEntry = MilkEntry::findOrFail($id);
        $totalStock = TotalMilkCollected::first();
        if ($milkEntry) {
            if ($totalStock->total_liter - $milkEntry->liter  < 0) {
                return redirect()->route('milk-production-entries.index')->with('modal_error_message', 'Stock already Used cannot delete!');
            } else {
                $totalStock->total_liter -= $milkEntry->liter;
                $totalStock->update();
                $milkEntry->delete();
                return redirect()->route('milk-production-entries.index')->with('modal_message', 'Milk Production Entry deleted successfully!');
            }
        }
    }

    public function changeStatus($id)
    {
        $milkEntry = MilkEntry::findOrFail($id);
        $milkEntry->status = !$milkEntry->status; // Toggle status
        $milkEntry->save();

        return response()->json([
            'success' => true,
            'status' => $milkEntry->status,
        ]);
    }




    public function report(Request $request)
    {
        $data['main_menu']  = 'milk_sales_report';
        $data['child_menu'] = 'milk-production-entries_report';
        $company_name = Session::get('company_name');
        $data['company_name'] = $company_name;

        // Get all the daily milk schedules (Morning, Evening, Night)
        $dailyMilks = DailyMilk::all();

        // Prepare the query to get milk entries for the specified date range
        $query = MilkEntry::with('dailyMilk')->orderBy('date');

        // Apply start and end date filter if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
            $milkEntries = $query->get();
        } else {
            $dailyMilks = null;
            $milkEntries = collect(); // If no dates are provided, use an empty collection
        }



        // Generate the date range from start_date to end_date
        $dates = collect();
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);
            $dates = \Carbon\CarbonPeriod::create($startDate, $endDate)->toArray();
        } else {
            // If no date range is provided, fall back to the available milk entries' dates
            $dates = $milkEntries->pluck('date')->unique();
        }


        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;

        // Prepare the view with the necessary data
        return view('cow_farm.milk_entry.report', $data, compact('milkEntries', 'dailyMilks',  'dates'));
    }
}