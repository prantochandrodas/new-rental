<?php

namespace App\Http\Controllers;

use App\Models\MilkPayment;
use Illuminate\Http\Request;

class MilkPaymentController extends Controller
{
    // Display all Milk Payments
    public function index()
    {
        $data['main_menu'] = 'basic_settings';
        $data['child_menu'] = 'milk_payments';

        $milkPayments = MilkPayment::all();
        return view('cow_farm.milk_payments.index', $data, compact('milkPayments'));
    }




    // Show form to create a new Milk Payment
    public function create()
    {
        return view('cow_farm.milk_payments.create');
    }

    // Store new Milk Payment
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        MilkPayment::create($request->all());

        return redirect()->route('milk_payments.index')->with('modal_message', 'Milk Payment added successfully!');
    }

    // Show form to edit an existing Milk Payment
    public function edit($id)
    {
        $milkPayment = MilkPayment::findOrFail($id);
        return view('cow_farm.milk_payments.edit', compact('milkPayment'));
    }

    // Update an existing Milk Payment
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        $milkPayment = MilkPayment::findOrFail($id);
        $milkPayment->update($request->all());

        return redirect()->route('milk_payments.index')->with('modal_message', 'Milk Payment updated successfully!');
    }

    // Delete a Milk Payment
    public function destroy($id)
    {
        $milkPayment = MilkPayment::findOrFail($id);
        $milkPayment->delete();

        return redirect()->route('milk_payments.index')->with('modal_message', 'Milk Payment deleted successfully!');
    }
}
