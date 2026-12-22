<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use App\Models\CustomerType;
use App\Models\DistributionParty;
use App\Models\Expense;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\MilkSale;
use App\Models\Sales;
use App\Models\SalesMaster;
use App\Models\SalesPayment;
use App\Models\TotalMilkCollected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MultipleSaleController extends Controller
{


    public function list_print(Request $request)
    {
        try {
            $type = $request->type;
            $status = $request->status;
            $data['main_menu'] = 'milk_sales';
            $data['child_menu'] = 'payment_list';
            $data['customers'] = CustomerType::where('status', 1)->get();

            $payment_data = SalesPayment::with('sale', 'customer')->where(['company_id' => 2]);
            $where = array();

            if ($request->customer_id !== null) {
                $where['customer_id'] = $request->customer_id;
                $payment_data = $payment_data->where('customer_id', '=', $request->customer_id);
            }

            if ($request->payment_type !== null) {
                $where['payment_type'] = $request->payment_type;
                $payment_data = $payment_data->where('payment_type', '=', $request->payment_type);
            }

            if ($request->status !== null) {
                $where['status'] = $request->status;
                if ($request->has('status') && in_array($status, [2, 1, 3])) {
                    $payment_data = $payment_data->where('status', '=', $status);
                }
            }

            if ($request->start_date !== null) {
                $where['start_date'] = $request->start_date;
                $payment_data = $payment_data->whereDate('payment_date', '>=', $request->start_date);
            }

            if ($request->end_date !== null) {
                $where['end_date'] = $request->end_date;
                $payment_data = $payment_data->whereDate('payment_date', '<=', $request->end_date);
            }

            $payment_data = $payment_data->orderBy('id', 'desc')->get();
            $data['payment_data'] = $payment_data;


            return view('cow_farm.payment.list_print', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function milk_sale_cancel($id)
    {
        try {
            DB::beginTransaction();
            $findSaleEntry = SalesPayment::find($id);
            $findSaleEntry->status = 3;
            if ($findSaleEntry->payment_type == 2) {
                $findCustomer = CustomerType::find($findSaleEntry->customer_id);
                $findCustomer->due_amount = $findCustomer->due_amount + $findSaleEntry->amount;
                if ($findSaleEntry->adjust_amount != null && $findSaleEntry->adjust_amount > 0) {
                    $findCustomer->due_amount = $findCustomer->due_amount + $findSaleEntry->adjust_amount;
                }
                $findCustomer->save();
            }

            if ($findSaleEntry->payment_type == 1) {
                $findSaleItemQuantity = SalesMaster::with('getsaleInfo')->find($findSaleEntry->sales_id);
                $quantity = $findSaleItemQuantity->getsaleInfo->quantity ?? 0;
                $findStock = TotalMilkCollected::where('item_id', $findSaleItemQuantity->getsaleInfo->product_items_id)->first();
                $findStock->total_liter = $findStock->total_liter +  $quantity;
                $findStock->update();
            }

            $findSaleEntry->update();
            DB::commit();
            return redirect()->back()->with('modal_message', 'Paymet Cancelled Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $msg = "Something went worng.";
            return redirect()->back()->with('warning', $msg);
        }
    }

    public function milk_sale_approve($id)
    {

        try {
            DB::beginTransaction();
            $findSaleEntry = SalesPayment::find($id);

            if ($findSaleEntry->payment_type == 2 && $findSaleEntry->adjust_amount != null && $findSaleEntry->adjust_amount > 0) {
                $findCustomerName = CustomerType::find($findSaleEntry->customer_id);


                $findDistributorParty = DistributionParty::find($findSaleEntry->distributor_id);

                $lastInvoice = Expense::latest()->first();
                $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
                $currentDateTime = now();
                $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);
                $codeNo = 'EXP-' . $lastInvoiceNo + 1;
                $category = '';
                $head = '';
                $model                      = new Expense();

                $model->status = 1;
                $model->company_id          = 2;
                $category_type = json_encode(['Expense']);

                $category = AccountCategory::where('category_name', 'Firm Exp.')->first();
                $category_id = null;
                if (!$category) {


                    $category = new AccountCategory;
                    $category->category_name = 'Firm Exp.';
                    $category->category_type = $category_type;
                    $category->company_id = 2;
                    $category->save();
                    $category_id = $category->id;
                    $model->category_id  = $category->id;
                } else {
                    $model->category_id         = $category->id;
                    $category_id = $category->id;
                }

                $head = AccountHead::where('head_name', 'Discount for Unusable Milk')->where('category_id', $category_id)->first();
                if (!$head) {
                    $head = new AccountHead;
                    $head->head_name = 'Discount for Unusable Milk';
                    $head->company_id = 2;
                    $head->category_id = $category_id;
                    $head->save();
                    $model->head_id            = $head->id;
                } else {
                    $model->head_id             = $head->id;
                }


                $model->code_no             = $codeNo;
                $model->voucher_no          = $voucherNumber;
                $model->fund_id             = 2;
                $model->expenser_name       = $findDistributorParty->name . ',' . $findCustomerName->name;
                $model->payment_date        = $findSaleEntry->payment_date;
                $model->payment_type        = 'Cash';
                $model->amount              = $findSaleEntry->adjust_amount;
                $model->remarks             = 'Discount for Unusable Milk to ,' . $findDistributorParty->name . ',' . $findCustomerName->name;
                $model->created_by          = auth()->user()->id;
                $model->expense_type        = 'general';
                $bankArray = [];



                $fund_log                       = new FundLog();
                $fund_log->company_id           = 2;
                $fund_log->fund_id              = 2;
                $fund_log->type                 = '2';
                $fund_log->amount               = $findSaleEntry->adjust_amount;
                $fund_log->transection_type     = 'expense';
                $fund_log->transection_date     = $findSaleEntry->payment_date;
                $fund_log->payment_type         = 'Cash';
                $fund_log->status               = '1';
                $fund_log->created_by           = auth()->user()->id;

                $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => 2, 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount -=  $findSaleEntry->adjust_amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = 2;
                    $fund_current_balance->company_id = 2;
                    $fund_current_balance->amount = ($findSaleEntry->adjust_amount > 0) ? -$findSaleEntry->adjust_amount :  $findSaleEntry->adjust_amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
                $model->save();
                // dd($findSaleEntry);
                $fund_log->transection_id = $model->id;
                $fund_log->save();
            }


            $fund_log = new FundLog();
            $fund_log->company_id = 2;
            $fund_log->fund_id = 2;
            $fund_log->type = '1';
            $fund_log->amount = $findSaleEntry->amount;
            $fund_log->transection_type = 'milk-sales';
            $fund_log->transection_id = $findSaleEntry->id;
            $fund_log->transection_date = $findSaleEntry->payment_date;
            $fund_log->payment_type = 'Cash';
            $fund_log->status = '1';
            $fund_log->created_by = auth()->user()->id;
            $fund_log->save();

            $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => 2, 'status' => 1])->first();
            if ($fund != null) {
                $fund->amount += $findSaleEntry->amount;
                $fund->updated_by = auth()->user()->id;
                $fund->update();
            } else {
                $fund_current_balance = new FundCurrentBalance();
                $fund_current_balance->fund_id = 2;
                $fund_current_balance->company_id = 2;
                $fund_current_balance->amount = $findSaleEntry->amount;
                $fund_current_balance->status = '1';
                $fund_current_balance->created_by = auth()->user()->id;
                $fund_current_balance->save();
            }
            $findSaleEntry->status = 1;
            $findSaleEntry->update();


            DB::commit();
            return redirect()->back()->with('modal_message', 'Paymet Approved Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $msg = "Something went worng.";
            return redirect()->back()->with('warning', $msg);
        }
    }
    public function money_recipt_print($id)
    {
        try {
            $model = SalesPayment::with('sale', 'customer', 'company')->find($id);
            return view('cow_farm.payment.money_recipt', compact('model'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function paymentList(Request $request)
    {

        $type = $request->type;
        $status = $request->status;
        $data['main_menu'] = 'bill';
        $data['child_menu'] = 'payment_list';
        $data['customers'] = CustomerType::where('status', 1)->get();
        $data['distribution_parties'] = DistributionParty::all();

        $payment_data        = SalesPayment::with('distributor', 'sale', 'sale.getsaleInfo', 'customer')->where(['company_id' => 2]);
        $where = array();


        if ($request->party_type !== null) {
            $where['party_type'] = $request->party_type;
            $payment_data = $payment_data->where('distributor_id', '=', $request->party_type);
        }
        if ($request->customer_id !== null) {
            $where['customer_id'] = $request->customer_id;
            $payment_data = $payment_data->where('customer_id', '=', $request->customer_id);
        }
        if ($request->payment_type !== null) {
            $where['payment_type'] = $request->payment_type;
            $payment_data = $payment_data->where('payment_type', '=', $request->payment_type);
        }

        if ($request->status !== null) {
            $where['status'] = $request->status;
            if ($request->has('status') && in_array($status, [2, 1, 3])) {
                $payment_data = $payment_data->where('status', '=', $status);
            }
        }



        if ($request->start_date !== null) {
            $where['start_date'] = $request->start_date;
            $payment_data = $payment_data->whereDate('payment_date', '>=', $request->start_date);
        }

        if ($request->end_date !== null) {
            $where['end_date'] = $request->end_date;
            $payment_data = $payment_data->whereDate('payment_date', '<=', $request->end_date);
        }
        $totalPayment = $payment_data->sum('amount');
        $payment_data = $payment_data->orderBy('id', 'desc')->paginate(20);

        $payment_data->appends($where);
        $data['payment_data'] = $payment_data;
        $data['totalPayment'] = $totalPayment;



        return view('cow_farm.payment.index', $data);
    }
    public function index(Request $request)
    {
        $customer_data = null;
        if ($request->party_type !== null) {
            $customer_data = CustomerType::with('distributionParty')->where('status', 1);
            $customer_data = $customer_data->where('distribution_party_id', '=', $request->party_type);
            $data['customer_data'] = $customer_data->get();
        } else {
            $data['customer_data'] = $customer_data;
        }


        $totalMilkCollected = TotalMilkCollected::sum('total_liter');
        $data['total_stock'] = $totalMilkCollected;



        $data['party_types'] = DistributionParty::where('status', 1)->get();

        $data['main_menu'] = 'milk_sales';
        $data['child_menu'] = 'bulk_sales';



        return view('cow_farm.milk_sales.multiple_sale', $data);
    }

    public function store(Request $request)
    {

        $totalSaleLiters = collect($request->leter_amount)
            ->map(function ($item) {
                return (float) $item;  // Convert each string to float
            })
            ->sum();



        $totalMilkCollected = TotalMilkCollected::first();
        $totalMilkCollected->total_liter -= $totalSaleLiters;
        $totalMilkCollected->update();

        foreach ($request->total_price as $key => $price) {

            $invoiceNumber = SalesMaster::generateInvoiceNumber();
            $salesMaster = SalesMaster::create([
                'invoice_number' =>  $invoiceNumber,
                'company_id'     =>  2,
                'customer_id'    =>  $request->name[$key],
                'total_price'    =>  $price,
                'total_due'      =>  $price,
                'date'           =>   $request->date,
                'sale_time'      =>  now()->toTimeString(),
            ]);
            Sales::create([
                'distribution_party_id' => $request->party_type,
                'product_items_id'      => 1,
                'master_id'             => $salesMaster->id,
                'price'                 => $price,
                'quantity'              =>  $request->leter_amount[$key],
                'due_amount'            => $price,
            ]);

            $findCustomer =    CustomerType::find($request->name[$key]);
            $findCustomer->due_amount += $price;
            $findCustomer->update();
            // SalesMaster::create([
            //     'sale_time' => now()->toTimeString(),
            //     'distribution_party_id' =>   $request->party_type,
            //     'customer_type_id'      =>   $data['name'],
            //     'product_items_id'      =>   1,
            //     'price'                 =>   $data['milk_price'],
            //     'liter'                 =>   $data['leter_amount'],
            //     'date'                  =>   $request->date,
            //     'total_price'           =>   $data['total_price'],
            //     'milk_payments_id'      =>   1,
            //     'payment'               =>   0,
            //     'deu'                   =>   $data['total_price'],
            //     'invoice_number'        =>   $invoiceNumber,
            // ]);
        }
        return response()->json([
            'success' => true,
            'message' => 'Sale added Successfully.',
        ]);
    }
}
