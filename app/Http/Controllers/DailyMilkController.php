<?php

namespace App\Http\Controllers;

use App\Models\DailyMilk;
use Illuminate\Http\Request;

class DailyMilkController extends Controller
{
    public function index()
    {
        $data['main_menu']              = 'basic_settings';
        $data['child_menu']             = 'daily-milk-production-schedule';

        $data['dailyMilks']             = DailyMilk::all();

        return view('cow_farm.daily_milks.index', $data);
    }

    public function create()
    {
        return view('cow_farm.daily_milks.create');
    }


    public function store(Request $request)
    {
        // ভ্যালিডেশন
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'nullable|date',
        ]);

        // 'status' কে '1' দিয়ে সেট করে ডেটাবেসে সংরক্ষণ (1 = active)
        $validated['status'] = 1; // active status

        // নতুন DailyMilk রেকর্ড তৈরি করা
        DailyMilk::create($validated);

        return redirect()->route('daily_milks.index')->with('modal_message', 'Daily Milk added successfully!');
    }


    public function show(DailyMilk $dailyMilk)
    {
        return view('cow_farm.daily_milks.show', compact('dailyMilk'));
    }

    public function edit(DailyMilk $dailyMilk)
    {
        return view('cow_farm.daily_milks.edit', compact('dailyMilk'));
    }

    public function update(Request $request, DailyMilk $dailyMilk)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'nullable|date',
        ]);

        $dailyMilk->update($validated);

        return redirect()->route('daily_milks.index')->with('modal_message', 'Daily Milk updated successfully!');
    }

    public function destroy(DailyMilk $dailyMilk)
    {
        $dailyMilk->delete();

        return redirect()->route('daily_milks.index')->with('success', 'Daily Milk deleted successfully!');
    }


    public function changeStatus(DailyMilk $dailyMilk)
    {
        // টগলিং স্টেটাস: 1 -> 0 (active -> inactive) অথবা 0 -> 1 (inactive -> active)
        $dailyMilk->status = $dailyMilk->status === 1 ? 0 : 1;
        $dailyMilk->save();

        // JSON রেসপন্স
        return response()->json(['success' => 'Status updated successfully!', 'status' => $dailyMilk->status]);
    }
}
