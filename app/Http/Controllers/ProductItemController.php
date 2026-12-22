<?php

namespace App\Http\Controllers;

use App\Models\ProductItem;
use App\Models\ProductUnit;
use Illuminate\Http\Request;

class ProductItemController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $data['main_menu']              = 'basic_settings';
        $data['child_menu']             = 'product_items';
        $data['units']                  = ProductUnit::where('status', 1)->get();
        $lastdata = ProductItem::latest('id')->first();
        $nextNumber = $lastdata ? ((int) $lastdata->id + 1) : 1;

        $year  = date('Y'); // 2026
        $month = date('m'); // 01–12
        $day   = date('d'); // 01–31

        $data['code'] = $year . $month . $day . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);


        $productItems = ProductItem::with('Productunit')->get();

        return view('cow_farm.product_items.index', $data, compact('productItems'));
    }

    // Show the form for creating a new resource.
    public function create()
    {
        return view('cow_farm.product_items.create');
    }

    // Store a newly created resource in storage.
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required',
            'product_sku' => 'required|string|unique:product_items,product_sku|max:255',
            'price' => 'nullable|numeric',
            'status' => 'required|boolean',
        ]);

        ProductItem::create($request->all());

        return redirect()->route('product-items.index')->with('modal_message', 'Product item created successfully.');
    }

    // Display the specified resource.
    public function show(ProductItem $productItem)
    {
        return view('cow_farm.product_items.show', compact('productItem'));
    }

    // Show the form for editing the specified resource.
    public function edit(ProductItem $productItem)
    {
        return view('cow_farm.product_items.edit', compact('productItem'));
    }

    // Update the specified resource in storage.
    public function update(Request $request, ProductItem $productItem)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'edit_unit_id' => 'required|exists:product_units,id',
            'product_sku' => 'required|string|unique:product_items,product_sku,' . $productItem->id . '|max:255', // Validate product_sku with exception for the current item
            'price' => 'nullable|numeric',
            'status' => 'required|boolean',
        ]);

        $productItem->name = $request->name;
        $productItem->unit_id = $request->edit_unit_id;
        $productItem->product_sku = $request->product_sku;
        $productItem->price = $request->price;
        $productItem->status = $request->status;
        $productItem->save();
        return redirect()->route('product-items.index')->with('modal_message', 'Product item updated successfully.');
    }

    // Remove the specified resource from storage.
    public function destroy(ProductItem $productItem)
    {
        $productItem->delete();

        return redirect()->route('product-items.index')->with('modal_message', 'Product item deleted successfully.');
    }
}
