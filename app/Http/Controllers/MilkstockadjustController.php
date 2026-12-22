<?php

namespace App\Http\Controllers;

use App\Models\Milkstockadjust;
use Illuminate\Http\Request;

class MilkstockadjustController extends Controller
{
    public function index()
    {
        $data['main_menu'] = 'basic_settings';
        $data['child_menu'] = 'stock-adjustment-type';

        $milkstockadjusts = Milkstockadjust::all();
        return view('cow_farm.milkstockadjust.index', $data, compact('milkstockadjusts'));
    }

    public function create()
    {
        return view('cow_farm.milkstockadjust.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['status'] = 1;

        Milkstockadjust::create($request->all());

        return redirect()->route('stock-adjustment-type.index')->with('modal_message', 'Milkstockadjust created successfully.');
    }

    public function show(Milkstockadjust $milkstockadjust)
    {
        return view('cow_farm.milkstockadjust.show', compact('milkstockadjust'));
    }

    public function edit(Milkstockadjust $milkstockadjust)
    {
        return view('cow_farm.milkstockadjust.edit', compact('milkstockadjust'));
    }

    public function update(Request $request, Milkstockadjust $milkstockadjust)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|integer',
        ]);

        $milkstockadjust->update($request->all());

        return redirect()->route('stock-adjustment-type.index')->with('modal_message', 'Milkstockadjust updated successfully.');
    }

    public function destroy(Milkstockadjust $milkstockadjust)
    {
        $milkstockadjust->delete();

        return redirect()->route('stock-adjustment-type.index')->with('modal_message', 'Milkstockadjust deleted successfully.');
    }

    public function changeStatus(Milkstockadjust $milkstockadjust)
    {
        // Toggle the status
        $milkstockadjust->status = !$milkstockadjust->status;
        $milkstockadjust->save();

        return response()->json(['success' => 'Status updated successfully!', 'status' => $milkstockadjust->status]);
    }
}