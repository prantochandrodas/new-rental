<?php

namespace App\Http\Controllers;

use App\Models\CustomerType;
use App\Models\DistributionParty;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class CustomerTypeController extends Controller
{

    public function index(Request $request)
    {
        $data['main_menu']              = 'basic_settings';
        $data['child_menu']             = 'customer_types';


        // Fetch active customer types with their distribution party
        $customerTypes = CustomerType::with('distributionParty')
            ->whereHas('distributionParty', function ($query) {
                $query->where('status', 1); // Only active distribution parties
            })
            ->get();

        $distributionParties = DistributionParty::where('status', 1)->get();

        // Check if the request is expecting data for DataTable
        if ($request->ajax()) {
            return DataTables::of($customerTypes)
                ->addIndexColumn() // Add the index column
                ->editColumn('status', function ($customerTypes) {
                    $statusButton = $customerTypes->status
                        ? '<button class="btn btn-sm btn-success" data-id="' . $customerTypes->id . '" onclick="changeStatus(' . $customerTypes->id . ', ' . $customerTypes->status . ')">Active</button>'
                        : '<button class="btn btn-sm btn-danger" data-id="' . $customerTypes->id . '" onclick="changeStatus(' . $customerTypes->id . ', ' . $customerTypes->status . ')">Inactive</button>';
                    return  $statusButton;
                })
                ->addColumn('party_type', function ($customerTypes) {
                    // Display distribution party name
                    return $customerTypes->distributionParty->name ?? 'N/A';
                })

                ->addColumn('name', function ($customerTypes) {
                    // Display distribution name
                    return $customerTypes->name ?? 'N/A';
                })

                ->addColumn('number', function ($customerTypes) {
                    // Display distribution party number
                    return $customerTypes->number ?? 'N/A';
                })
                ->addColumn('address', function ($customerTypes) {
                    // Display distribution party address
                    return $customerTypes->address ?? 'N/A';
                })
                ->addColumn('shop_name', function ($customerTypes) {
                    // Display shop name from distribution party
                    return $customerTypes->shop_name ?? 'N/A';
                })
                ->addColumn('shop_address', function ($customerTypes) {
                    // Display shop address from distribution party
                    return $customerTypes->shop_address ?? 'N/A';
                })

                ->addColumn('actions', function ($customerTypes) {
                    // Add action buttons: status toggle, edit, delete
                    $editUrl = route('customer_types.edit', $customerTypes->id);

                    $showButton = '<button class="btn btn-sm btn-primary mb-1" onclick="showCustomerType(' . $customerTypes->id . ', \'' . $customerTypes->distributionParty->name . '\', \'' . $customerTypes->name . '\', \'' . $customerTypes->number . '\', \'' . $customerTypes->address . '\', \'' . $customerTypes->shop_name . '\', \'' . $customerTypes->shop_address . '\', \'' . $customerTypes->description . '\')">Show</button>';


                    $editButton = '<button data-id="' . $customerTypes->id . '" class="edit btn btn-sm btn-success me-2 rounded" style="padding:8px;">Edit</button>';


                    // $editButton = '<button class="btn btn-sm btn-info" onclick="loadEditData(' . $customerTypes->id . ', \'' . $customerTypes->distribution_party_id . '\', \'' . $customerTypes->name . '\', \'' . $customerTypes->number . '\', \'' . $customerTypes->address . '\', \'' . $customerTypes->shop_name . '\', \'' . $customerTypes->shop_address . '\', \'' . $customerTypes->description . '\')">Edit</button>';

                    $deleteButton = '<form action="' . route('customer_types.destroy', $customerTypes->id) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this Customer Type?\');">
                                    ' . csrf_field() . method_field('DELETE') . '
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                  </form>';

                    return    $showButton . ' ' . $editButton . ' ' . $deleteButton;
                })
                ->rawColumns(['status', 'actions']) // Allow raw HTML in the status and actions columns
                ->make(true); // Return the DataTables response as JSON
        }

        return view('cow_farm.customer_types.index', $data, compact('customerTypes', 'distributionParties'));
    }



    public function create()
    {

        $distributionParties = DistributionParty::all(); // You can filter by active status if needed
        return view('cow_farm.customer_types.create', compact('distributionParties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'distribution_party_id' => 'required|exists:distribution_parties,id',
            'name' => 'required|string|max:255',
            'number' => 'required|string|digits_between:11,15',
            'address' => 'nullable|string',
            'shop_name' => 'nullable|string|max:255',
            'shop_address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['status'] = 1; // Default status to active
        $request->merge([
            'daily_milk_amount' => $request->daily_milk_amount ?? 0
        ]);

        $validated['daily_delivery_amount'] = $request->daily_milk_amount;


        CustomerType::create($validated);

        return redirect()->route('customer_types.index')->with('modal_message', 'Customer Type added successfully!');
        // return back()->with('success', 'Customer Type added successfully!');

    }

    public function show(CustomerType $customerType)
    {
        return view('cow_farm.customer_types.show', compact('customerType'));
    }



    public function edit($id)
    {

        $customerType = CustomerType::findOrFail($id); // Corrected to match the route parameter
        $distributionParties = DistributionParty::where('status', 1)->get();

        return view('cow_farm.customer_types.edit', compact('customerType', 'distributionParties'));
    }



    public function update(Request $request, CustomerType $customerType)
    {

        $validated = $request->validate([
            'distribution_party_id' => 'required|exists:distribution_parties,id',
            'name' => 'required|string|max:255',
            'number' => 'required|string|digits_between:11,15',
            'address' => 'nullable|string',
            'shop_name' => 'nullable|string|max:255',
            'shop_address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);
        $request->merge([
            'daily_milk_amount' => $request->daily_milk_amount ?? 0
        ]);

        $validated['daily_delivery_amount'] = $request->daily_milk_amount;
        $customerType->update($validated);

        return redirect()->route('customer_types.index')->with('modal_message', 'Customer Type updated successfully!');
    }

    public function destroy(CustomerType $customerType)
    {
        $customerType->delete();

        return redirect()->route('customer_types.index')->with('success', 'Customer Type deleted successfully!');
    }


    public function changeStatus($id, Request $request)
    {
        $customerType = CustomerType::findOrFail($id);

        // Toggle the status
        $customerType->status = !$customerType->status;
        $customerType->save();

        return response()->json([
            'success' => true,
            'status' => $customerType->status,
        ]);
    }
}
