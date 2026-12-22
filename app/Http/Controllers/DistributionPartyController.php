<?php

namespace App\Http\Controllers;

use App\Models\DistributionParty;
use App\Models\DailyMilk;
use Illuminate\Http\Request;

class DistributionPartyController extends Controller
{

    public function index()
    {
        $data['main_menu']              = 'basic_settings';
        $data['child_menu']             = 'distribution_parties';

        $data['distributionParties']    = DistributionParty::with('dailyMilk')->get();
        $data['dailyMilks']             = DailyMilk::all();

        return view('cow_farm.distribution_party.index', $data);

        // $distributionParties = DistributionParty::with('dailyMilk')->get();
        // $dailyMilks = DailyMilk::all(); // Fetch all daily milk entries

        // return view('cow_farm.distribution_party.index', compact('distributionParties', 'dailyMilks'));
    }


    public function create()
    {
        // Fetch only active Daily Milk records
        $dailyMilks = DailyMilk::where('status', 1)->get(); // Assuming '1' means active

        return view('cow_farm.distribution_party.create', compact('dailyMilks'));
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['status'] = 1; // Default status to active
        DistributionParty::create($validated);

        return redirect()->route('distribution_parties.index')->with('modal_message', 'Distribution Party added successfully!');
    }

    public function show(DistributionParty $distributionParty)
    {
        $distributionParty->load('dailyMilk');
        return view('cow_farm.distribution_party.show', compact('distributionParty'));
    }



    public function edit($id)
    {
        $party = DistributionParty::findOrFail($id); // Assuming you have a DistributionParty model
        $dailyMilks = DailyMilk::where('status', 1)->get(); // Only active Daily Milks

        return view('distribution_parties.edit', compact('party', 'dailyMilks'));
    }


    public function update(Request $request, DistributionParty $distributionParty)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $distributionParty->update($validated);

        return redirect()->route('distribution_parties.index')->with('modal_message', 'Distribution Party updated successfully!');
    }


    public function destroy(DistributionParty $distributionParty)
    {
        $distributionParty->delete();

        return redirect()->route('distribution_parties.index')->with('modal_message', 'Distribution Party deleted successfully!');
    }

    public function changeStatus(DistributionParty $distributionParty)
    {
        $distributionParty->status = !$distributionParty->status;
        $distributionParty->save();

        return response()->json(['success' => 'Status updated successfully!', 'status' => $distributionParty->status]);
    }
}
