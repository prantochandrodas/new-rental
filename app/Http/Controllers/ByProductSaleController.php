<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\ByProductCustomer;
use App\Models\CustomerType;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\ProductItem;
use App\Models\ProductOrder;
use App\Models\ProductOrderDetails;
use App\Models\ProductOrderPayment;
use App\Models\TotalMilkCollected;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class ByProductSaleController extends Controller
{

    public function index()
    {
        $data['main_menu']              = 'distributabion-info';
        $data['child_menu']             = 'product_order_list';
        $data['customer']               = CustomerType::where('distribution_party_id', 8)->where('status', 1)->get();
        return view('by_product_sale.index', $data);
    }


    public function payment_list()
    {
        $data['main_menu']              = 'bill';
        $data['child_menu']             = 'product_order_payment_list';
        $data['payment_data']            = ProductOrderPayment::with('fund', 'order', 'order.customer', 'bank', 'account')->get();
        return view('by_product_sale.payment_list', $data);
    }
    public function show($id)
    {

        $data = ProductOrder::with('details', 'customer')->findOrFail($id);

        return view('by_product_sale.show', compact('data'));
    }
    public function payment_details($id)
    {

        $data = ProductOrderPayment::with('fund', 'order', 'order.customer', 'bank', 'account')->findOrFail($id);

        return view('by_product_sale.payment_details', compact('data'));
    }

    public function print($id)
    {
        $data = ProductOrder::with('details', 'customer')->findOrFail($id);

        return view('by_product_sale.print', compact('data'));
    }

    public function payment_getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = ProductOrderPayment::with('fund', 'order')->orderBy('created_at', 'desc');
            if ($request->from_date && $request->to_date) {
                $from = Carbon::parse($request->from_date)->startOfDay();
                $to   = Carbon::parse($request->to_date)->endOfDay();
                $query->whereBetween('date', [$from, $to]);
            }
            $data = $query->get();
            return DataTables::of($data)
                ->editColumn('status', function ($p) {

                    if ($p->status == 1) {
                        return '<p class="text-success mb-0">Approved</p>';
                    } elseif ($p->status == 2 && auth()->user()->role == 'SuperAdmin') {
                        return '<a style="cursor:pointer"
                            data-toggle="modal"
                            data-target=".view-modal-' . $p->id . '"
                            class="text-warning">
                            Pending
                        </a>';
                    } elseif ($p->status == 2 && auth()->user()->role == 'Admin') {
                        return '<span class="text-warning">Pending</span>';
                    } elseif ($p->status == 3) {
                        return '<p class="text-danger mb-0">Cancelled</p>';
                    }

                    return '<span class="text-secondary">Unknown</span>';
                })

                ->addColumn('order_no', function ($row) {
                    return $row->order ? $row->order->order_number : 'N/A';
                })
                ->addColumn('fund', function ($row) {
                    return $row->fund ? $row->fund->name : 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('by-product-item.edit', $row->id);
                    $deleteUrl = route('by-product-item.distroy', $row->id);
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


                    $printUrl = route('product-order.print', $row->id);

                    $printBtn = '<a href="' . $printUrl . '"
                        target="_blank"
                        class="btn btn-sm btn-primary mr-2 rounded">
                        <i class="fa fa-print"></i>
                    </a>';
                    $detailsBtn = '<button
                        data-id="' . $row->id . '"
                        class="show btn btn-sm btn-success mr-2 rounded">
                        <i class="fa fa-eye pr-2"></i>
                    </button>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $detailsBtn   .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'fund', 'order_no'])
                ->make(true);
        }
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $query  = ProductOrder::with('customer')->orderBy('created_at', 'desc');
            if ($request->customer_id) {
                $query->where('customer_id', $request->customer_id);
            }
            if ($request->status || $request->status === '0') {
                $query->where('status', $request->status);
            }
            if ($request->from_date && $request->to_date) {
                $from = Carbon::parse($request->from_date)->startOfDay();
                $to   = Carbon::parse($request->to_date)->endOfDay();
                $query->whereBetween('date', [$from, $to]);
            }

            $data = $query->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="badge bg-warning">Pending</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="badge bg-success">Delivered</span>';
                    } elseif ($row->status == 3) {
                        return '<span class="badge bg-danger">Cancelled</span>';
                    } else {
                        return '<span class="badge bg-secondary">Unknown</span>';
                    }
                })
                ->addColumn('status_value', function ($row) {
                    return $row->status; // numeric value, 1,2,3
                })
                ->addColumn('customer', function ($row) {
                    return $row->customer ? $row->customer->name : 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $paymentBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('by-product-item.edit', $row->id);
                    $deleteUrl = route('product-order.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    $printUrl = route('product-order.edit', $row->id);
                    if ($row->due_amount > 0) {
                        $paymentBtn = '<button data-id="' . $row->id . '" class="payment-btn btn btn-sm btn-warning rounded"><i class="fa fa-money-bill-wave"></i> পেমেন্ট</button>';
                    }

                    $toggleIcon = $row->status
                        ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa fa-arrow-down"></i> </button>'  // Active: Show red "disable" icon
                        : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    $toggleBtn =  $toggleIcon;
                    if (auth()->user()->role == 'SuperAdmin') {
                        $deleteBtn = '<form action="' . $deleteUrl . '" method="POST">
                            ' . $csrfToken . '
                            ' . $method . '
                            <button type="submit" class="delete btn btn-danger btn-sm mr-2" style="padding:8px;">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">
                                        <path d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    </button>
                        </form>';
                    }
                    if (auth()->user()->role == 'SuperAdmin' && $row->status == 1 && $row->paid_amount == 0) {

                        $editBtn = '<a href="' . $printUrl . '"
                        target="_blank"
                        class="btn btn-sm btn-primary mr-2 rounded">
                        <i class="fas fa-edit"></i>
                    </a>';
                    }
                    $printUrl = route('product-order.print', $row->id);

                    $printBtn = '<a href="' . $printUrl . '"
                        target="_blank"
                        class="btn btn-sm btn-primary mr-2 rounded">
                        <i class="fa fa-print"></i>
                    </a>';
                    $detailsBtn = '<button
                        data-id="' . $row->id . '"
                        class="show btn btn-sm btn-success mr-2 rounded">
                        <i class="fa fa-eye pr-2"></i>
                    </button>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn . $deleteBtn . $detailsBtn . $printBtn . $paymentBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'customer'])
                ->make(true);
        }
    }


    public function edit($id)
    {
        $data['main_menu']              = 'distributabion-info';
        $data['child_menu']             = 'product_order_edit';
        $data['order']                  = ProductOrder::with('details')->findOrFail($id);
        $data['customers'] = CustomerType::where('distribution_party_id', 8)->where('status', 1)->get();
        $data['products'] = ProductItem::where('status', 1)->get();
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['accounts']               = BankAccount::all();
        $data['banks']                  = Bank::get();
        return view('by_product_sale.edit', $data);
    }



    public function paymentForm($id)
    {
        $order = ProductOrder::with('customer')->findOrFail($id);
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['accounts']               = BankAccount::all();
        $data['banks']                  = Bank::get();
        return view('by_product_sale.payment_form', compact('order'), $data);
    }

    public function storePayment(Request $request)
    {
        if ($request->due_payment == 0) {
            return response()->json([
                'success' => false,
                'message' => 'এই অর্ডারের কোনো বকেয়া টাকা নেই'
            ], 422);
        }
        if ($request->due_payment < $request->payment_amount) {
            return response()->json([
                'success' => false,
                'message' => 'পেমেন্টের পরিমাণ বকেয়া টাকার চেয়ে বেশি হতে পারে না'
            ], 422);
        }
        try {
            DB::beginTransaction();
            $paymentStatus = 2;
            if (auth()->user()->role == 'SuperAdmin') {
                $paymentStatus = 1;
                $bankAccount = BankAccount::where('id',  $request->account_id)->first();

                if ($bankAccount) {
                    $bankAccount->current_balance += (float)  $request->payment_amount;

                    $bankAccount->update();
                    $bank_fund = FundCurrentBalance::where(['fund_id' =>  $request->fund_id, 'status' => 1])->where('bank_id',  $request->bank_id)->first();

                    if ($bank_fund) {
                        $bank_fund->amount +=  $request->payment_amount;
                        $bank_fund->update();
                        $bank_fund->updated_by = auth()->user()->id;
                    }
                } else {

                    $fund = FundCurrentBalance::where(['fund_id' =>  $request->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                    if ($fund != null) {
                        $fund->amount +=  $request->payment_amount;
                        $fund->updated_by = auth()->user()->id;
                        $fund->update();
                    }
                }
            }

            if ($request->fund_id !== null && $request->payment_amount != 0) {
                $lastData = ProductOrderPayment::latest('id')->first();
                $nextNumber = $lastData ? ((int) $lastData->id + 1) : 1;
                $year = date('Y'); // 2026
                $code = $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                ProductOrderPayment::create([
                    'invoice_no'   => $code,
                    'order_id'     => $request->order_id,
                    'fund_id'      => $request->fund_id,
                    'bank_id'      => $request->bank_id,
                    'account_id'   => $request->account_id,
                    'date'         => $request->payment_date,
                    'amount'       => $request->payment_amount,
                    'status'       =>  $paymentStatus,
                ]);
            }

            $order = ProductOrder::findOrFail($request->order_id);
            $order->paid_amount += $request->payment_amount;
            $order->due_amount  -= $request->payment_amount;
            $order->update();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',

            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }
    public function statusUpdate(Request $request)
    {
        $request->validate([
            'status' => 'required|string'
        ]);
        try {
            DB::beginTransaction();
            $id = $request->id;

            $order = ProductOrder::findOrFail($id);
            $previousStatus = $order->status;
            $order->status = $request->status;
            $order->save();
            if ($request->status == 2 && $previousStatus != 2) {

                $details = ProductOrderDetails::where('product_order_id', $id)->get();

                foreach ($details as $detail) {

                    $stock = TotalMilkCollected::where('item_id', $detail->product_id)->first();
                    if (!$stock || $stock->total_liter < $detail->quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => 'পর্যাপ্ত স্টক নেই',
                            'previous_status' => $previousStatus
                        ], 422);
                    }
                    if ($stock) {
                        $stock->total_liter = $stock->total_liter - $detail->quantity;

                        // negative না যাওয়ার জন্য
                        if ($stock->total_liter < 0) {
                            $stock->total_liter = 0;
                        }

                        $stock->save();
                    }
                }
            }
            if ($request->status !== 2 && $previousStatus == 2) {

                $details = ProductOrderDetails::where('product_order_id', $id)->get();

                foreach ($details as $detail) {

                    $stock = TotalMilkCollected::where('item_id', $detail->product_id)->first();

                    if ($stock) {
                        $stock->total_liter = $stock->total_liter + $detail->quantity;
                        $stock->save();
                    }
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'status'  => $order->status
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }


    public function create()
    {
        $data['main_menu']              = 'distributabion-info';
        $data['child_menu']             = 'product_order';
        $data['customers'] = CustomerType::where('distribution_party_id', 8)->where('status', 1)->get();
        $data['products'] = ProductItem::where('status', 1)->get();
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['accounts']               = BankAccount::all();
        $data['banks']                  = Bank::get();
        return view('by_product_sale.create', $data);
    }
    public function payment_status($id)
    {
        try {
            DB::beginTransaction();
            $payment = ProductOrderPayment::findOrFail($id);
            $payment->status = 1;

            $bankAccount = BankAccount::where('id',   $payment->account_id)->first();

            if ($bankAccount) {
                $bankAccount->current_balance += (float)   $payment->amount;

                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' =>   $payment->fund_id, 'status' => 1])->where('bank_id',   $payment->bank_id)->first();

                if ($bank_fund) {
                    $bank_fund->amount +=   $payment->amount;
                    $bank_fund->update();
                    $bank_fund->updated_by = auth()->user()->id;
                }
            } else {

                $fund = FundCurrentBalance::where(['fund_id' =>   $payment->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount +=   $payment->amount;
                    $fund->updated_by = auth()->user()->id;
                    $fund->update();
                }
            }
            $payment->update();
            DB::commit();
            Alert::success('Order Created', 'Sale Created Successfully!');
            return redirect()->route('product-order-payment.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Order Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('product-order-payment.index');
        }
    }
    public function payment_cancel($id)
    {
        try {
            DB::beginTransaction();
            $payment = ProductOrderPayment::findOrFail($id);
            $payment->status = 3;

            $order = ProductOrder::where('id', $payment->order_id)->first();

            $order->paid_amount = $order->paid_amount - $payment->amount;
            $order->due_amount = $order->due_amount + $payment->amount;
            $order->update();
            $payment->update();
            DB::commit();
            Alert::success('Order Created', 'Sale Created Successfully!');
            return redirect()->route('product-order-payment.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Order Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('product-order-payment.index');
        }

        return redirect()->back()->with('modal_message', 'Paymet status updated');
    }
    public function update(Request $request, $id)
    {


        $request->validate([
            'customer_id'   => 'required',
            'order_date'    => 'required|date',
            'delivery_date' => 'required|date',
            'products'      => 'required|array|min:1',
            'quantities'    => 'required|array|min:1',
            'prices'        => 'required|array|min:1',
            'row_totals'    => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $productOrder =   ProductOrder::findOrFail($id);
            $productOrder->customer_id    = $request->customer_id;
            $productOrder->date           = $request->order_date;
            $productOrder->delivery_date  = $request->delivery_date;
            $productOrder->total_amount   = $request->total_amount;
            $productOrder->paid_amount    = $request->payment_amount;
            $productOrder->due_amount     = $request->due_amount;

            $productOrder->update();
            ProductOrderDetails::where('product_order_id', $productOrder->id)->delete();

            $products = $request->input('products', []);
            $quantitys = $request->input('quantities', []);
            $prices = $request->input('prices', []);
            $totalPrice = $request->input('row_totals', []);
            foreach ($products as $key => $productId) {
                ProductOrderDetails::create([
                    'product_order_id' => $productOrder->id,
                    'product_id'       => $productId,
                    'quantity'         => $quantitys[$key],
                    'unit_price'       => $prices[$key],
                    'total_price'      => $totalPrice[$key],
                ]);
            }
            $paymentStatus = 2;
            if (auth()->user()->role == 'SuperAdmin') {
                $paymentStatus = 1;
                $bankAccount = BankAccount::where('id',  $request->account_id)->first();

                if ($bankAccount) {
                    $bankAccount->current_balance += (float)  $request->payment_amount;

                    $bankAccount->update();
                    $bank_fund = FundCurrentBalance::where(['fund_id' =>  $request->fund_id, 'status' => 1])->where('bank_id',  $request->bank_id)->first();

                    if ($bank_fund) {
                        $bank_fund->amount +=  $request->payment_amount;
                        $bank_fund->update();
                        $bank_fund->updated_by = auth()->user()->id;
                    }
                } else {

                    $fund = FundCurrentBalance::where(['fund_id' =>  $request->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                    if ($fund != null) {
                        $fund->amount +=  $request->payment_amount;
                        $fund->updated_by = auth()->user()->id;
                        $fund->update();
                    }
                }
            } else {
                $paymentStatus = 2;
            }

            if ($request->fund_id !== null && $request->payment_amount != 0) {
                $lastData = ProductOrderPayment::latest('id')->first();
                $nextNumber = $lastData ? ((int) $lastData->id + 1) : 1;
                $year = date('Y'); // 2026
                $code = $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                ProductOrderPayment::create([
                    'invoice_no'   => $code,
                    'order_id'     => $productOrder->id,
                    'fund_id'      => $request->fund_id,
                    'bank_id'      => $request->bank_id,
                    'account_id'   => $request->account_id,
                    'date'         => $request->payment_date,
                    'amount'       => $request->payment_amount,
                    'status'       =>  $paymentStatus,
                ]);
            }
            DB::commit();
            Alert::success('Order Updated', 'Sale Created Successfully!');
            return redirect()->route('product-order.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Order Updated Failed', 'Some thing went wrong!' . $e);
            return redirect()->back();
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'customer_id'   => 'required',
            'order_date'    => 'required|date',
            'delivery_date' => 'required|date',
            'products'      => 'required|array|min:1',
            'quantities'    => 'required|array|min:1',
            'prices'        => 'required|array|min:1',
            'row_totals'    => 'required|array|min:1',
        ]);
        try {
            DB::beginTransaction();
            $totalAmount = array_sum($request->row_totals);

            $lastproduct = ProductOrder::latest('id')->first();
            $nextNumber = $lastproduct ? ((int) $lastproduct->id + 1) : 1;
            $year = date('Y'); // 2026
            $product_code = 'PO' . $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $productOrder =   ProductOrder::create([
                'order_number'  => $product_code,
                'customer_id'   => $request->customer_id,
                'date'          => $request->order_date,
                'delivery_date' => $request->delivery_date,
                'total_amount'  => $totalAmount,
                'paid_amount'   => $request->payment_amount,
                'due_amount'    => $request->due_amount,
                'status'        => 1,
            ]);
            $products = $request->input('products', []);
            $quantitys = $request->input('quantities', []);
            $prices = $request->input('prices', []);
            $totalPrice = $request->input('row_totals', []);
            foreach ($products as $key => $productId) {
                ProductOrderDetails::create([
                    'product_order_id' => $productOrder->id,
                    'product_id'       => $productId,
                    'quantity'         => $quantitys[$key],
                    'unit_price'       => $prices[$key],
                    'total_price'      => $totalPrice[$key],
                ]);
            }
            $paymentStatus = 2;
            if (auth()->user()->role == 'SuperAdmin') {
                $paymentStatus = 1;
                $bankAccount = BankAccount::where('id',  $request->account_id)->first();

                if ($bankAccount) {
                    $bankAccount->current_balance += (float)  $request->payment_amount;

                    $bankAccount->update();
                    $bank_fund = FundCurrentBalance::where(['fund_id' =>  $request->fund_id, 'status' => 1])->where('bank_id',  $request->bank_id)->first();

                    if ($bank_fund) {
                        $bank_fund->amount +=  $request->payment_amount;
                        $bank_fund->update();
                        $bank_fund->updated_by = auth()->user()->id;
                    }
                } else {

                    $fund = FundCurrentBalance::where(['fund_id' =>  $request->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                    if ($fund != null) {
                        $fund->amount +=  $request->payment_amount;
                        $fund->updated_by = auth()->user()->id;
                        $fund->update();
                    }
                }
            } else {
                $paymentStatus = 2;
            }

            if ($request->fund_id !== null && $request->payment_amount != 0) {
                $lastData = ProductOrderPayment::latest('id')->first();
                $nextNumber = $lastData ? ((int) $lastData->id + 1) : 1;
                $year = date('Y'); // 2026
                $code = $year . '' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                ProductOrderPayment::create([
                    'invoice_no'   => $code,
                    'order_id'     => $productOrder->id,
                    'fund_id'      => $request->fund_id,
                    'bank_id'      => $request->bank_id,
                    'account_id'   => $request->account_id,
                    'date'         => $request->payment_date,
                    'amount'       => $request->payment_amount,
                    'status'       =>  $paymentStatus,
                ]);
            }
            DB::commit();
            Alert::success('Order Created', 'Sale Created Successfully!');
            return redirect()->route('product-order.create');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Order Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('product-order.create');
        }
    }


    public function distroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $find = ProductOrder::findOrFail($id);

            $orderDetails = ProductOrderDetails::where('product_order_id', $find->id)->get();

            if ($find->status == 2) {
                return redirect()->back()->with('warning', 'Delivered order can not be deleted');
            }
            // if ($find->status == 1) {
            //     foreach ($orderDetails as $detail) {

            //         $stock = TotalMilkCollected::where('item_id', $detail->product_id)->first();

            //         if ($stock) {
            //             $stock->total_liter = $stock->total_liter + $detail->quantity;
            //             $stock->save();
            //         }
            //     }
            // }
            $payments = ProductOrderPayment::where('order_id', $find->id)->get();

            if ($payments->isNotEmpty()) {
                foreach ($payments as $payment) {

                    if ($payment->status == 1) {

                        // Bank balance minus
                        if ($payment->account_id) {
                            $bankAccount = BankAccount::find($payment->account_id);
                            if ($bankAccount) {
                                $bankAccount->current_balance -= $payment->amount;
                                $bankAccount->save();
                            }
                        }

                        // Fund balance minus
                        $fund = FundCurrentBalance::where([
                            'fund_id' => $payment->fund_id,
                            'bank_id' => $payment->bank_id,
                            'status'  => 1
                        ])->first();
                        if ($fund) {
                            $fund->amount -= $payment->amount;
                            $fund->updated_by = auth()->user()->id;
                            $fund->save();
                        }
                    }

                    // delete payment
                    $payment->delete();
                }
            }




            ProductOrderDetails::where('product_order_id', $find->id)->delete();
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
}