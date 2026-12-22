<?php

namespace App\Http\Controllers;

use App\Models\ByProductProduction;
use App\Models\ProductItem;
use App\Models\TotalMilkCollected;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ByProductProductionController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'milk-production';
        $data['child_menu']             = 'by_product_production';
        $data['productItems']           = ProductItem::where('status', 1)->get();
        return view('by_product_production.index', $data);
    }
    public function getItemStock($id)
    {
        // এখানে ধরে নিচ্ছি total_milk_collecteds table এ item_id এবং quantity আছে
        $stock = TotalMilkCollected::where('item_id', $id)->sum('total_liter');

        // stock 0 হলে 0 return হবে
        return response()->json([
            'stock' => $stock ?? 0
        ]);
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = ByProductProduction::with(['ProductionItem', 'usedItem'])->orderBy('created_at', 'desc');
            if ($request->used_item_id) {
                $query->where('used_item_id', $request->used_item_id);
            }
            if ($request->production_item_id) {
                $query->where('produced_item_id', $request->production_item_id);
            }



            if ($request->from_date && $request->to_date) {
                $from = Carbon::parse($request->from_date)->startOfDay();
                $to   = Carbon::parse($request->to_date)->endOfDay();
                $query->whereBetween('date', [$from, $to]);
            }

            $data = $query->get();
            return DataTables::of($data)
                ->editColumn('used_quantity', function ($row) {
                    $unit = $row->usedItem ? ' (' . $row->usedItem->unit . ')' : '';
                    return $row->used_quantity . ' ' . $unit;
                })
                ->editColumn('production_quantity', function ($row) {
                    $unit = $row->ProductionItem ? ' (' . $row->ProductionItem->unit . ')' : '';
                    return $row->production_quantity . ' ' . $unit;
                })
                ->addColumn('used_item', function ($row) {
                    return $row->usedItem ? $row->usedItem->name : 'N/A';
                })
                ->addColumn('production_item', function ($row) {
                    return $row->ProductionItem ? $row->ProductionItem->name : 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('by-product-production.edit', $row->id);
                    $deleteUrl = route('by-product-production.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm  btn-success mr-2 rounded" >  <i class="fas fa-edit"></i></button>';

                    $toggleIcon = $row->status
                        ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa fa-arrow-down"></i> </button>'  // Active: Show red "disable" icon
                        : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    $toggleBtn =  $toggleIcon;

                    $deleteBtn = '<form action="' . $deleteUrl . '" method="POST">
                            ' . $csrfToken . '
                            ' . $method . '
                            <button type="submit" class="delete btn btn-danger btn-sm" style="padding:8px;">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">
                                        <path d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    </button>
                        </form>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $deleteBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'production_item', 'used_item'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'used_item_id'         => 'required|exists:product_items,id',
            'produced_item_id'     => 'required|exists:product_items,id',
            'used_quantity'        => 'required|numeric|min:0',
            'production_quantity'  => 'required|numeric|min:0',
            'production_cost'      => 'required|numeric|min:0',
            'production_date'      => 'required|date',
        ]);

        try {
            DB::beginTransaction();


            ByProductProduction::create([
                'used_item_id'         => $request->used_item_id,
                'produced_item_id'     => $request->produced_item_id,
                'used_quantity'        => $request->used_quantity,
                'production_quantity'  => $request->production_quantity,
                'production_cost'      => $request->production_cost,
                'date'                 => $request->production_date,
                'created_by'           => auth()->user()->id,
            ]);

            $usedStock = TotalMilkCollected::where('item_id', $request->used_item_id)->first();
            $usedStock->total_liter -= $request->used_quantity;
            $usedStock->save();

            $producedStock = TotalMilkCollected::where('item_id', $request->produced_item_id)->first();
            if ($producedStock) {
                $producedStock->total_liter += $request->production_quantity;
                $producedStock->save();
            } else {
                TotalMilkCollected::create([
                    'item_id'      => $request->produced_item_id,
                    'total_liter'  => $request->production_quantity,
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data added Successfully!',]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }

    public function edit($id)
    {

        $data = ByProductProduction::findOrFail($id);
        $data['productItems']           = ProductItem::where('status', 1)->get();
        return view('by_product_production.edit', compact('data'));
    }
    public function distroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $find = ByProductProduction::findOrFail($id);
            $usedStock = TotalMilkCollected::where('item_id', $find->used_item_id)->first();
            $usedStock->total_liter += $find->used_quantity;
            $usedStock->save();

            $producedStock = TotalMilkCollected::where('item_id', $find->produced_item_id)->first();
            $producedStock->total_liter -= $find->production_quantity;
            $producedStock->save();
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


    // public function update(Request $request, $id)
    // {

    //     $request->validate([
    //         'name' => 'required|string|max:255',

    //     ]);


    //     try {
    //         DB::beginTransaction();



    //         $find = PurchaseItemUnit::find($id);

    //         $status = 0;
    //         if (!$request->status) {
    //             $status = 0;
    //         } else {
    //             $status = $request->status;
    //         }

    //         $data = [
    //             'name'           => $request->name,
    //             'status'         => $status,
    //             'updated_by'     => auth()->user()->id,
    //         ];
    //         $find->update($data);
    //         DB::commit();
    //         return response()->json(['success' => true, 'message' => 'Data Updated Successfully!',]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Something went wrong! Please try again.',
    //             'error' => $e->getMessage() // optional, for debugging
    //         ], 500);
    //     }
    // }

    // public function toggleStatus(Request $request)
    // {

    //     $data = PurchaseItemUnit::find($request->id);
    //     if ($data) {
    //         $data->status = !$data->status;
    //         $data->save();
    //         return response()->json(['success' => true, 'status' => $data->status]);
    //     }
    //     return response()->json(['success' => false], 404);
    // }
}