<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use App\Models\Company;
use App\Models\CustomerType;
use App\Models\DistributionParty;
use App\Models\Expense;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\SalesPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DueBillPaymentController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all());
        $data['main_menu'] = 'bill';
        $data['child_menu'] = 'due_bill_payment';
        $data['company_name'] = Session::get('company_name');
        $due_payment_data        = CustomerType::with('distributionParty')->where('due_amount', '>', 0);
        $where = array();


        if ($request->filter_customer_id !== null) {
            $where['filter_customer_id'] = $request->filter_customer_id;
            $due_payment_data = $due_payment_data->where('id', '=', $request->filter_customer_id);
        }
        if ($request->fillter_party_type !== null) {
            $where['fillter_party_type'] = $request->fillter_party_type;
            $due_payment_data = $due_payment_data->where('distribution_party_id', '=', $request->fillter_party_type);
        }

        $data['total_due_payment'] = $due_payment_data->sum('due_amount');
        $due_payment_data = $due_payment_data->orderBy('id', 'desc')->paginate(20);

        $due_payment_data->appends($where);
        $data['due_payment_data'] = $due_payment_data;


        return view('cow_farm.due_bill.payment', $data);
    }

    public function due_list_print(Request $request)
    {
        try {


            $data['customers'] = CustomerType::where('status', 1)->get();

            $due_payment_data        = CustomerType::with('distributionParty')->where('due_amount', '>', 0);
            $where = array();


            if ($request->filter_customer_id !== null) {
                $where['filter_customer_id'] = $request->filter_customer_id;
                $due_payment_data = $due_payment_data->where('id', '=', $request->filter_customer_id);
            }
            if ($request->fillter_party_type !== null) {
                $where['fillter_party_type'] = $request->fillter_party_type;
                $due_payment_data = $due_payment_data->where('distribution_party_id', '=', $request->fillter_party_type);
            }


            $due_payment_data = $due_payment_data->orderBy('id', 'desc')->get();


            $data['due_payment_data'] = $due_payment_data;



            return view('cow_farm.due_bill.due_list_print', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }



    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'customer_id' => 'required',
            'due_amount' => 'required',
            'payment_date' => 'required',
            'pay_amount' => 'required',
        ]);


        try {
            DB::beginTransaction();

            $invoiceNumber = SalesPayment::generateInvoiceNumber();
            $status = null;
            if (auth()->user()->role == 'SuperAdmin') {
                $status = 1;
            } else {
                $status = 2;
            }
            $salesPayment = SalesPayment::create([
                'customer_id' => $request->customer_id,
                'distributor_id' =>  $request->party_type,
                'inv_no' => $invoiceNumber,
                'company_id'  => Session::get('company_id'),
                'fund_id'     => 2,
                'payment_type' => 2,
                'payment_date' => $request->payment_date,
                'amount' => $request->pay_amount,
                'adjust_amount' => $request->discount_amount,
                'status' => $status
            ]);

            $findCustomer = CustomerType::find($request->customer_id);
            $findCustomer->due_amount = $findCustomer->due_amount - $request->pay_amount;
            if ($request->discount_amount != null && $request->discount_amount > 0) {
                $findCustomer->due_amount  -=  $request->discount_amount;
            }
            $findCustomer->save();

            if (auth()->user()->role == 'SuperAdmin') {

                //adjust payment

                if ($request->discount_amount != null && $request->discount_amount > 0) {
                    $findCustomerName = CustomerType::with('distributionParty')->find($request->customer_id);


                    $findDistributorParty = DistributionParty::find($request->party_type);
                    $lastInvoice = Expense::latest()->first();
                    $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
                    $currentDateTime = now();
                    $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);
                    $codeNo = 'EXP-' . $lastInvoiceNo + 1;
                    $category = '';
                    $head = '';
                    $model                      = new Expense();

                    $model->status = 1;
                    $model->company_id          = session()->get('company_id');
                    $category_type = json_encode(['Expense']);

                    $category = AccountCategory::where('category_name', 'Firm Exp.')->first();
                    $category_id = null;
                    if (!$category) {


                        $category = new AccountCategory;
                        $category->category_name = 'Firm Exp.';
                        $category->category_type = $category_type;
                        $category->company_id = session()->get('company_id');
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
                        $head->company_id = session()->get('company_id');
                        $head->category_id = $category_id;
                        $head->save();
                        $model->head_id            = $head->id;
                    } else {
                        $model->head_id             = $head->id;
                    }

                    $model->bank_id             = $request->bank_id;
                    $model->account_id          = $request->account_id;
                    $model->cheque_issue_date   = $request->cheque_issue_date;
                    $model->cheque_no           = $request->cheque_no;
                    $model->code_no             = $codeNo;
                    $model->voucher_no          = $voucherNumber;
                    $model->fund_id             = 2;
                    $model->expense_by          = $request->employee;
                    $model->expenser_name       = $findDistributorParty->name . ',' . $findCustomerName->name;
                    $model->expenser_mobile_no  = $request->expenser_mobile_no;
                    $model->payment_date        = $request->payment_date;
                    $model->payment_type        = 'Cash';
                    $model->amount              = $request->discount_amount;
                    $model->mobile_no           = $request->mobile_no;
                    $model->remarks             = 'Discount for Unusable Milk to ,' . $findDistributorParty->name . ',' . $findCustomerName->name;
                    $model->created_by          = auth()->user()->id;
                    $model->expense_type        = 'general';
                    $bankArray = [];



                    $fund_log                       = new FundLog();
                    $fund_log->company_id           = Session::get('company_id');
                    $fund_log->fund_id              = 2;
                    $fund_log->type                 = '2';
                    $fund_log->amount               = $request->discount_amount;
                    $fund_log->transection_type     = 'expense';
                    $fund_log->transection_date     = $request->payment_date;
                    $fund_log->payment_type         = 'Cash';
                    $fund_log->status               = '1';
                    $fund_log->created_by           = auth()->user()->id;

                    $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                    if ($fund != null) {
                        $fund->amount -= $request->discount_amount;
                        $fund->updated_by = auth()->user()->id;
                        // dd($fund);
                        $fund->update();
                    } else {
                        $fund_current_balance = new FundCurrentBalance();
                        $fund_current_balance->fund_id = 2;
                        $fund_current_balance->company_id = Session::get('company_id');
                        $fund_current_balance->amount = ($request->discount_amount > 0) ? -$request->discount_amount : $request->discount_amount;
                        $fund_current_balance->status = '1';
                        $fund_current_balance->created_by = auth()->user()->id;
                        $fund_current_balance->save();
                    }
                    $model->save();
                    $fund_log->transection_id = $model->id;
                    $fund_log->save();
                }



                // end adjust amount

                //save payment amount

                $fund_log = new FundLog();
                $fund_log->company_id = session()->get('company_id');
                $fund_log->fund_id = 2;
                $fund_log->type = '1';
                $fund_log->amount = $request->pay_amount;
                $fund_log->transection_type = 'milk-sales';
                $fund_log->transection_id = $salesPayment->id;
                $fund_log->transection_date = $request->payment_date;
                $fund_log->payment_type = 'Cash';
                $fund_log->status = '1';
                $fund_log->created_by = auth()->user()->id;
                $fund_log->save();

                $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount += $request->pay_amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = 2;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $request->pay_amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
                DB::commit();
                $company = Company::find(session()->get('company_id'));
                $conpany_name = $company->name;
                $message = now()->format('d.m.Y') . "\n";
                $message .= "TK {$request->pay_amount}, from {$findCustomer->name}.\n";

                $message .= "Your current Due-{$findCustomer->due_amount}.\n";

                $message .= "Thanking,\n";
                $message .= "{$conpany_name}";

                $ownerMessage = now()->format('d.m.Y') . "\n";
                $ownerMessage .= "TK {$request->pay_amount}, from {$findCustomer->name} ({$findCustomer->distributionParty->name}).\n";
                $ownerMessage .= "{$findCustomer->name} current Due-{$findCustomer->due_amount}.\n";

                // 17.04.2025
                // TK 4000 Rcv from md raton.
                // Your current Due-0000.
                // Thanking
                // Razin dairy

                if ($findCustomer->number != null && $findCustomer->number != '') {
                    send_bl_sms($findCustomer->number, $message);
                    send_bl_sms('01711992439', $ownerMessage);
                }


                $model = SalesPayment::with('sale', 'customer', 'company')->find($salesPayment->id);
                return view('cow_farm.payment.money_recipt', compact('model'));
            } else {
                DB::commit();
                return redirect()->route('payment-list.index')->with('modal_message', 'Payment added.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $msg = $e->getMessage();
            $request->session()->flash('warning', $msg);
            return redirect()->back()->with('status', $msg);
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
}
