<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MilkSale;
use App\Models\DistributionParty;
use App\Models\CustomerType;
use App\Models\DailyAverageMilkSalePrice;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\ProductItem;
use App\Models\TotalMilkCollected;
use App\Models\MilkPayment;
use App\Models\Sales;
use App\Models\SalesMaster;
use App\Models\SalesPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;



class MilkSaleController extends Controller
{
    public function getMilkPrice(Request $request)
    {
        $milkId = $request->milk_id;
        $getMilkPrice = DB::table('distribution_parties')
            ->where('id', $milkId)
            ->first(); // Get total stock

        return response()->json(['milk_price' => $getMilkPrice->price]);
    }
    public function getTotalStock(Request $request)
    {
        $itemId = $request->item_id;
        $totalStock = DB::table('total_milk_collecteds')
            ->where('item_id', $itemId)
            ->sum('total_liter'); // Get total stock

        return response()->json(['total_liter' => $totalStock]);
    }

    public function sale_list_print(Request $request)
    {
        $party_type = $request->input('party_type'); // Default to 0 if not provided
        $customer_id = $request->input('customer_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Start building the query
        $model = SalesMaster::with(['customer', 'saleInfo', 'getsaleInfo.partyType'])->orderBy('created_at', 'desc');

        // Apply filters if they exist
        if ($party_type !== null) {
            $model->whereHas('getsaleInfo', function ($q) use ($party_type) {
                $q->where('distribution_party_id', $party_type);
            });
        }

        if ($customer_id !== null) {
            $model->where('customer_id', $customer_id);
        }

        if ($start_date != null) {
            $model->where('date', '>=', $start_date);
        }

        if ($end_date != null) {
            $model->where('date', '<=', $end_date);
        }





        $sale_data_list = $model->get();

        $data['sale_data_list'] = $sale_data_list;



        return view('cow_farm.milk_sales.print_sale_list', $data);
    }
    public function index(Request $request)
    {

        $party_type = $request->input('party_type'); // Default to 0 if not provided
        $customer_id = $request->input('customer_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Start building the query
        $model = SalesMaster::with(['customer', 'saleInfo', 'getsaleInfo.partyType'])->orderBy('created_at', 'desc');

        // Apply filters if they exist
        if ($party_type !== null) {
            $model->whereHas('getsaleInfo', function ($q) use ($party_type) {
                $q->where('distribution_party_id', $party_type);
            });
        }

        if ($customer_id !== null) {
            $model->where('customer_id', $customer_id);
        }

        if ($start_date != null) {
            $model->where('date', '>=', $start_date);
        }

        if ($end_date != null) {
            $model->where('date', '<=', $end_date);
        }

        // For AJAX requests, use DataTables
        if ($request->ajax()) {
            return datatables()->eloquent($model) // Use eloquent() with the $model query
                ->addColumn('customer', function ($sale) {
                    return optional($sale->customer)->name ?? 'N/A';
                })
                ->addColumn('party_type', function ($sale) {
                    return optional(optional($sale->getsaleInfo)->partyType)->name ?? 'N/A';
                })
                ->addColumn('quantity', function ($sale) {
                    return optional($sale->getsaleInfo)->quantity ?? 'N/A';
                })
                ->addColumn('date', function ($sale) {
                    return $sale->date ? \Carbon\Carbon::parse($sale->date)->format('d-m-Y') : 'N/A';
                })
                ->filterColumn('customer', function ($query, $keyword) {
                    $query->whereHas('customer', function ($q) use ($keyword) {
                        $q->where('name', 'LIKE', "%{$keyword}%");
                    });
                })
                ->filterColumn('date', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(date, '%d-%m-%Y') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('actions', function ($sale) {
                    $deleteUrl = route('milk_sales.destroy', $sale->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    $editBtn = '';
                    $deleteBtn = '<form action="' . $deleteUrl . '" method="POST" id="delete-form">
                            ' . $csrfToken . '
                            ' . $method . '
                            <button type="button" class="delete btn btn-danger btn-sm mr-2" style="padding:8px;" onclick="confirmDelete()">
                            Delete
                                    </button>
                        </form>
                         <script>
                function confirmDelete() {
                  if (confirm("Are you sure you want to delete this?")) {
                    document.getElementById("delete-form").submit();
                  } else {
                    return false;
                  }
                }
              </script>
                        ';
                    $details = '<button type="button" class="btn btn-info btn-sm btn-view view" data-id="' . $sale->id . '">View</button>';

                    return '<div class="d-flex align-items-center justify-content-center mb-2">' . $deleteBtn . $details . '</div>';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // For non-AJAX requests, send additional data to the view
        $data['main_menu'] = 'distributabion-info';
        $data['child_menu'] = 'milk_sale_list';
        $data['distribution_parties'] = DistributionParty::where('status', 1)->get();

        return view('cow_farm.milk_sales.index', $data);
    }



    public function getCustomer($typeId)
    {

        $getCustomer = CustomerType::where('distribution_party_id', $typeId)
            ->where('status', 1)
            ->get();

        return response()->json(['getCustomer' => $getCustomer]);
    }


    public function getCreditSaleShopCustomer(Request $request)
    {
        if ($request->customer_id == 'all') {
            $creditShopSaleCustomer_data = CustomerType::with('distributionParty')->where('distribution_party_id', '=', 4)
                ->where('status', 1)
                ->get();
        } else {
            $creditShopSaleCustomer_data = CustomerType::with('distributionParty')->where('id', $request->customer_id)
                ->where('distribution_party_id', '=', 4)
                ->where('status', 1)
                ->get();
        }

        return response()->json([
            'creditShopSaleCustomer_data' => $creditShopSaleCustomer_data
        ]);
    }
    public function getCreditSaleWholeCustomer(Request $request)
    {
        if ($request->customer_id == 'all') {
            $creditShopSaleCustomer_data = CustomerType::with('distributionParty')->where('distribution_party_id', '=', 5)
                ->where('status', 1)
                ->get();
        } else {
            $creditShopSaleCustomer_data = CustomerType::with('distributionParty')->where('id', $request->customer_id)
                ->where('distribution_party_id', '=', 5)
                ->where('status', 1)
                ->get();
        }
        return response()->json([
            'creditWholeSaleCustomer_data' => $creditShopSaleCustomer_data
        ]);
    }
    public function getDailyCustomer(Request $request)
    {
        if ($request->customer_id == 'all') {
            $dailyCustomer_data = CustomerType::with('distributionParty')->where('distribution_party_id', '=', 6)
                ->where('status', 1)
                ->get();
        } else {
            $dailyCustomer_data = CustomerType::with('distributionParty')->where('id', $request->customer_id)
                ->where('distribution_party_id', '=', 6)
                ->where('status', 1)
                ->get();
        }

        return response()->json([
            'dailyCustomer_data' => $dailyCustomer_data
        ]);
    }
    public function create(Request $request)
    {
        // dd($request->all());
        $data['main_menu'] = 'distributabion-info';
        $data['child_menu'] = 'milk_sale';

        $distributionParties = DistributionParty::all();
        $customerTypes = CustomerType::all();
        $productItems = ProductItem::all();
        $milkCollected = TotalMilkCollected::all();
        $milkPayments = MilkPayment::all();


        $creditShopSale_customer = CustomerType::where('distribution_party_id', '=', 4)->where('status', 1)->get();
        $creditWholeSale_customer = CustomerType::where('distribution_party_id', '=', 5)->where('status', 1)->get();
        $dailyCustomer = CustomerType::where('distribution_party_id', '=', 6)->where('status', 1)->get();
        // if ($request->customer_id !== null) {
        //     $creditShopSale_customer = CustomerType::where('id', $request->customer_id)->where('distribution_party_id', '=', 4)->where('status', 1)->get();
        // }
        $creditShopSaleCustomer_data = CustomerType::with('distributionParty')->where('distribution_party_id', '=', 4)->where('status', 1);
        $creditWholeSaleCustomer_data = CustomerType::with('distributionParty')->where('distribution_party_id', '=', 5)->where('status', 1);
        $dailyCustomer_data = CustomerType::with('distributionParty')->where('distribution_party_id', '=', 6)->where('status', 1);
        $data['creditShopSaleCustomer_data'] = $creditShopSaleCustomer_data->get();
        $data['creditWholeSaleCustomer_data'] = $creditWholeSaleCustomer_data->get();
        $data['creditShopSale_customer'] = $creditShopSale_customer;
        $data['creditWholeSale_customer'] = $creditWholeSale_customer;
        $data['dailyCustomer'] = $dailyCustomer;
        $data['dailyCustomer_data'] = $dailyCustomer_data->get();


        $customer_data = null;
        if ($request->party_type !== null) {
            $customer_data = CustomerType::with('distributionParty')->where('status', 1);
            $customer_data = $customer_data->where('distribution_party_id', '=', $request->party_type);
            $data['customer_data'] = $customer_data->get();
        } else {
            $data['customer_data'] = $customer_data;
        }


        $totalMilkCollected = TotalMilkCollected::where('id', 1)->sum('total_liter');
        $data['total_stock'] = $totalMilkCollected;


        $party_type =  $request->party_type;

        $data['party_types'] = DistributionParty::where('status', 1)->get();

        // Calculate the total milk collected
        // $totalMilkCollected = TotalMilkCollected::sum('total_liter'); // Assuming 'total_liter' is the column for total milk

        return view('cow_farm.milk_sales.create', $data, compact('distributionParties', 'party_type', 'customerTypes', 'productItems', 'milkCollected', 'milkPayments'));
    }






    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'distribution_party_id' => $request->has('new_distribution_party_id') ? 'nullable' : 'required|exists:distribution_parties,id',
            'price' => 'required',
            'liter' => 'required',
            'date' => 'nullable|date',
        ]);

        $findStock = 0;
        foreach ($request->product_id as $key => $product) {
            $findStock = TotalMilkCollected::where('item_id', $product)->first();
            $findStock->total_liter -= $request->liter[$key];
            $findStock->update();
        }




        // Generate customer type if provided
        $saleCustomerId = null;
        $customer = null;
        // if ($request->name) {
        //     $customerData = [
        //         'name' => $request->name,
        //         'number' => $request->number,
        //         'address' => $request->address,
        //         'shop_name' => $request->shop_name,
        //         'shop_address' => $request->shop_address,
        //         'description' => $request->description,
        //         'distribution_party_id' => $request->distribution_party_id,
        //     ];
        //     $customer = CustomerType::create($customerData);
        //     $saleCustomerId = $customer->id;
        // }

        // Generate invoice number
        $invoiceNumber = SalesMaster::generateInvoiceNumber();

        if ($request->distribution_party_id == 1 || $request->distribution_party_id == 2 || $request->distribution_party_id == 3 || $request->distribution_party_id == 7) {
            $totalSaleDue = 0;
        } else {
            $totalSaleDue = array_sum($request->price);
        }
        $saleTotalPrice = array_sum($request->price);
        $salesMaster = SalesMaster::create([
            'invoice_number' =>  $invoiceNumber,
            'company_id'     =>  Session::get('company_id'),
            'customer_id'    =>  $request->customer_type_id ?? ($saleCustomerId ? $saleCustomerId : null),
            'total_price'    =>  $saleTotalPrice,
            'total_due'      =>  $totalSaleDue,
            'date'           =>  $request->date,
            'sale_time'      =>  now()->toTimeString(),
        ]);
        // Create Milk Sale

        if ($request->distribution_party_id == 1 || $request->distribution_party_id == 2 || $request->distribution_party_id == 3 || $request->distribution_party_id == 7) {
            foreach ($request->product_id as $key => $product) {
                Sales::create([
                    'distribution_party_id' =>  $request->distribution_party_id,
                    'master_id'             =>  $salesMaster->id,
                    'product_items_id'      => $product,
                    'price'                 => $request->price[$key],
                    'quantity'              => $request->liter[$key],
                    'due_amount'            => 0,
                ]);
            }
        } else {
            foreach ($request->product_id as $key => $product) {
                Sales::create([
                    'distribution_party_id' =>  $request->distribution_party_id,
                    'product_items_id'      => $product,
                    'master_id'             =>  $salesMaster->id,
                    'price'                 => $request->price[$key],
                    'quantity'              => $request->liter[$key],
                    'due_amount'            => $request->price[$key],
                ]);
            }
        }
        $invoiceNumber = SalesPayment::generateInvoiceNumber();
        if ($request->distribution_party_id == 1 || $request->distribution_party_id == 2 || $request->distribution_party_id == 3 || $request->distribution_party_id == 7) {
            $status = null;
            if (auth()->user()->role == 'SuperAdmin') {
                $status = 1;
            } else {
                $status = 2;
            }
            SalesPayment::create([
                'sales_id'    => $salesMaster->id,
                'distributor_id' =>  $request->distribution_party_id,
                'customer_id' => $request->customer_type_id ?? ($saleCustomerId ? $saleCustomerId : null),
                'inv_no'      => $invoiceNumber,
                'company_id'  => Session::get('company_id'),
                'fund_id'     => 2,
                'payment_date' => $request->date,
                'payment_type' => 1,
                'amount'       => $salesMaster->total_price,
                'status'       => $status,
            ]);
        } else {
            if ($saleCustomerId == null) {
                $saleCustomerId = $request->customer_type_id;
            }
            $findCustomer =    CustomerType::find($saleCustomerId);
            $findCustomer->due_amount += $salesMaster->total_price;
            $findCustomer->update();
        }

        if (auth()->user()->role == 'SuperAdmin') {
            if ($request->distribution_party_id == 1 || $request->distribution_party_id == 2 || $request->distribution_party_id == 3  || $request->distribution_party_id == 7) {
                $fund_log = new FundLog();
                $fund_log->company_id = session()->get('company_id');
                $fund_log->fund_id = 2;
                $fund_log->type = '1';
                $fund_log->amount = $salesMaster->total_price;
                $fund_log->transection_type = 'milk-sales';
                $fund_log->transection_id = $salesMaster->id;
                $fund_log->transection_date = $request->date;
                $fund_log->payment_type = 'Cash';
                $fund_log->status = '1';
                $fund_log->created_by = auth()->user()->id;
                $fund_log->save();

                $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount += $salesMaster->total_price;
                    $fund->updated_by = auth()->user()->id;
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = 2;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $salesMaster->total_price;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            }
        }

        $salesData = Sales::join('sales_masters', 'sales.master_id', '=', 'sales_masters.id')
            ->whereDate('sales_masters.date', $request->date)
            ->selectRaw('
                    SUM(sales.quantity) as total_qty,
                    SUM(sales.price) as total_amount
                ')
            ->first();

        $totalQty = $salesData->total_qty ?? 0;
        $totalAmount = $salesData->total_amount ?? 0;

        $averagePrice = $totalQty > 0
            ? ($totalAmount / $totalQty)
            : 0;

        DailyAverageMilkSalePrice::updateOrCreate(
            [
                'date' => $request->date
            ],
            [
                'qty'            => $totalQty,
                'average_price'  => round($averagePrice, 2),
                'final_price'    => $totalAmount,
            ]
        );


        return response()->json(['success' => true, 'message' => 'Milk sales saved successfully!']);
    }






    public function edit(MilkSale $milkSale)
    {
        $distributionParties = DistributionParty::all();
        $customerTypes = CustomerType::all();
        $productItems = ProductItem::all();
        $milkCollected = TotalMilkCollected::all();
        $milkPayments = MilkPayment::all();

        return view('cow_farm.milk_sales.edit', compact('milkSale', 'distributionParties', 'customerTypes', 'productItems', 'milkCollected', 'milkPayments'));
    }

    public function update(Request $request, MilkSale $milkSale)
    {
        $validated = $request->validate([
            'distribution_party_id' => 'required|exists:distribution_parties,id',
            'customer_type_id' => 'required|exists:customer_types,id',
            'product_items_id' => 'required|exists:product_items,id',
            'price' => 'required|numeric',
            'liter' => 'required|numeric',
            'date' => 'nullable|date',
            'total_price' => 'required|numeric',
            'milk_payments_id' => 'required|exists:milk_payments,id',
            'payment' => 'nullable|numeric',
            'deu' => 'nullable|numeric',
            'note' => 'nullable|string',
        ]);
        $validated['status'] = 1; // active status
        $milkSale->update($validated);
        return redirect()->route('milk_sales.index')->with('success', 'Milk Sale updated successfully.');
    }


    // public function show(MilkSale $milkSale)
    // {
    //     // Eager load the relationships to prevent lazy loading issues
    //     $milkSale->load(['distributionParty', 'customerType', 'productItem', 'totalMilkCollected']);
    //     return view('cow_farm.milk_sales.show', compact('milkSale'));
    // }


    public function show($id)
    {

        $salesMaster = SalesMaster::with([
            'customer',
            'saleInfo',
            'saleInfo.product',
            'company',

        ])->findOrFail($id);

        // Optionally, check the loaded data
        // \Log::info($milkSale);

        return view('cow_farm.milk_sales.view', compact('salesMaster'));
    }





    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $totalStock = TotalMilkCollected::where('item_id', 1)->first();
            $findSalesMaster = SalesMaster::find($id);
            $fund_current_balance = FundCurrentBalance::where('company_id', 2)->where('fund_id', 2)->first();
            if ($findSalesMaster->customer_id !== null) {
                $findCustomer = CustomerType::find($findSalesMaster->customer_id);

                if ($findCustomer->due_amount < $findSalesMaster->total_due) {
                    return redirect()->back()->with('danger', 'Can not delete this sale its already paid');
                }

                if ($findSalesMaster->status != 3) {
                    $totalStock->total_liter += Sales::where('master_id', $findSalesMaster->id)->sum('quantity');
                    $totalStock->update();
                }
                $findCustomer->due_amount -= $findSalesMaster->total_due;

                Sales::where('master_id', $findSalesMaster->id)->delete();
                $findSalesMaster->delete();
                $findCustomer->update();
            } else {


                $fund_current_balance->amount -=  $findSalesMaster->total_price;
                $totalStock->total_liter += Sales::where('master_id', $findSalesMaster->id)->sum('quantity');
                Sales::where('master_id', $findSalesMaster->id)->delete();
                $findSalesMaster->delete();
                $fund_current_balance->update();
                $totalStock->update();
            }
            DB::commit();
            return redirect()->route('milk_sales.index')->with('modal_message', 'Milk Sale deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return  $e->getMessage();
        }
    }



    public function invoice($id)
    {
        $sale = SalesMaster::find($id);
        $sale->load([
            'customer',
            'saleInfo',
            'saleInfo.product',
            'company',
        ]);

        $type = 0;

        $page_title     = 'Sale Invoice';
        $previous_route = url()->previous();

        return view('cow_farm.milk_sales.invoice', compact('sale', 'page_title', 'previous_route', 'type'));
        // $milkSale = MilkSale::with(['distributionParty', 'customerType', 'productItem', 'milkPayment'])->findOrFail($id);
        // return view('cow_farm.milk_sales.invoice', compact('milkSale'));
    }
}
