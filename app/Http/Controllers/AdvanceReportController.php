<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Company;
use App\Models\Expense;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\Property;
use App\Models\Renter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdvanceReportController extends Controller
{

    public function advance_return($id)
    {
        $renterInfo = Renter::find($id);
        $data['renterInfo']                 =  $renterInfo;
        $data['fund_data']                  = Fund::where(['status' => 1])->get();
        $data['banks']                      = Bank::get();
        $data['accounts']                   = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['bank_accounts']              = BankAccount::where('company_id', session()->get('company_id'))->get();
        return view('rental_management.advance_report.advance_return_form',  $data);
    }
    public function index(Request $request)
    {
        $data['main_menu'] = 'reports';
        $data['child_menu'] = 'advance-report';
        $data['title'] = 'Advance Report || ' . Session::get('company_name');
        $data['bill_data']             = null;
        $data['company_name']             = Session::get('company_name');
        $requisitions = Renter::with('unit', 'property', 'floor');
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();

        $where = array();

        if ($request->property_id !== null) {
            $requisitions = $requisitions->where('property_id', '=', $request->property_id);
        }
        if ($request->floor_id !== null) {
            $requisitions = $requisitions->where('floor_id', '=', $request->floor_id);
        }
        if ($request->unit_id) {
            $requisitions = $requisitions->where('unit_id', '=', $request->unit_id);
        }
        if ($request->renter_id !== null) {
            $requisitions = $requisitions->where('id', '=', $request->renter_id);
        }

        $data['total'] = $requisitions->sum('advance_left');
        $requisitions = $requisitions->paginate(20);
        $requisitions->appends($where);
        $data['renter_data']             = $requisitions;

        return view('rental_management.advance_report.index', $data);
    }

    public function print(Request $request)
    {
        try {
            $data['main_menu'] = 'reports';
            $data['child_menu'] = 'advance-report';
            $data['title'] = 'Advance Report || ' . Session::get('company_name');
            $data['bill_data'] = null;
            $data['company_name'] = Session::get('company_name');

            $requisitions = Renter::with('unit', 'property', 'floor');
            $data['properties'] = Property::where(['company_id' => Session::get('company_id')])
                ->where('status', 1)
                ->orderByDesc('id')
                ->get();

            if ($request->property_id !== null) {
                $requisitions = $requisitions->where('property_id', '=', $request->property_id);
            }
            if ($request->floor_id !== null) {
                $requisitions = $requisitions->where('floor_id', '=', $request->floor_id);
            }
            if ($request->unit_id) {
                $requisitions = $requisitions->where('unit_id', '=', $request->unit_id);
            }
            if ($request->renter_id !== null) {
                $requisitions = $requisitions->where('id', '=', $request->renter_id);
            }

            $requisitions = $requisitions->get();
            $data['renter_data'] = $requisitions;

            return view('rental_management.advance_report.print', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function store(Request $request)
    {

        try {
            DB::beginTransaction();
            $findRenterId = Renter::with('floor', 'unit', 'property')->find($request->id);


            $lastInvoice = Expense::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
            $currentDateTime = now();
            $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);
            $codeNo = 'EXP-' . $lastInvoiceNo + 1;
            $other_company_id = 0;
            if (session()->get('company_id') != $request->company_id) {
                $other_company_id = $request->company_id;
            }

            $category = '';
            $head = '';

            $model                      = new Expense();

            $model->status = 1;
            $model->company_id          = session()->get('company_id');
            $model->other_company_id    = $other_company_id;
            $category_type = json_encode(['Expense']);

            $category = AccountCategory::where('category_name', 'Home Exp.')->first();
            $category_id = null;
            if (!$category) {


                $category = new AccountCategory;
                $category->category_name = 'Home Exp.';
                $category->category_type = $category_type;
                $category->company_id = session()->get('company_id');
                $category->save();
                $category_id = $category->id;
                $model->category_id  = $category->id;
            } else {
                $model->category_id         = $category->id;
                $category_id = $category->id;
            }

            $head = AccountHead::where('head_name', 'advance_return')->where('category_id', $category_id)->first();



            if (!$head) {
                $head = new AccountHead;
                $head->head_name = 'advance_return';
                $head->company_id = session()->get('company_id');
                $head->category_id = $category_id;
                $head->save();
                $model->head_id            = $head->id;
            } else {
                $model->head_id             = $head->id;
            }

            $model->bank_id             = $request->bank_id;
            $model->account_id          = $request->account_id;
            $model->property_id         = $findRenterId->property_id;
            $model->cheque_issue_date   = $request->cheque_issue_date;
            $model->cheque_no           = $request->cheque_no;
            $model->renter_id           = $findRenterId->id;
            $model->unit_id             = $findRenterId->unit_id;
            $model->code_no             = $codeNo;
            $model->voucher_no          = $voucherNumber;
            $model->fund_id             = $request->fund_id;
            $model->expense_by          = $request->employee;
            $model->expenser_name       = $findRenterId->name . ", (" . $findRenterId->property->name . ", " . $findRenterId->floor->floor_name . ", " . $findRenterId->unit->unit_name . ")";
            $model->expenser_mobile_no  = $request->expenser_mobile_no;
            $model->payment_date        = $request->payment_date;
            $model->payment_type        = $request->payment_type;
            $model->amount              = $request->return_amount;
            $model->mobile_no           = $request->mobile_no;
            $model->remarks             = 'advance return to' . $findRenterId->name . ", (" . $findRenterId->property->name . ", " . $findRenterId->floor->floor_name . ", " . $findRenterId->unit->unit_name . ")";


            $model->created_by          = auth()->user()->id;
            $model->expense_type        = 'general';

            // if ($request->attachment != null) {
            //     $newImageName =  time() . '_expense.' . $request->attachment->extension();
            //     $request->attachment->move(public_path('attachment'), $newImageName);
            //     $model->attachment = $newImageName;
            // }
            $bankArray = [];



            $fund_log                       = new FundLog();
            $fund_log->company_id           = Session::get('company_id');
            $fund_log->fund_id              = $request->fund_id;
            $fund_log->type                 = '2';
            $fund_log->amount               = $request->return_amount;
            $fund_log->transection_type     = 'expense';
            $fund_log->transection_date     = $request->payment_date;
            $fund_log->payment_type         = $request->payment_type;
            $fund_log->status               = '1';
            $fund_log->created_by           = auth()->user()->id;

            $model->save();
            $fund_log->transection_id = $model->id;
            $fund_log->save();

            $bankAccount = BankAccount::where('id', $model->account_id)->first();

            if ($bankAccount) {


                $bankAccount->current_balance -= (float) $model->amount;

                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();

                if ($bank_fund) {
                    // if ($bank_fund->amount < $model->amount) {
                    //     $deleteLog = FundLog::where('transection_id', $model->id)->first();
                    //     $deleteLog->delete();
                    //     $deleteExpense = Expense::find($model->id);
                    //     $deleteExpense->delete();
                    //     $msg = "Do not have enough fund for expense.";
                    //     $request->session()->flash('warning', $msg);
                    //     return redirect()->back()->with('status', $msg);
                    // }
                    $bank_fund->amount -= $model->amount;
                    $bank_fund->update();
                    $bank_fund->updated_by = auth()->user()->id;
                } else {
                    $deleteLog = FundLog::where('transection_id', $model->id)->first();
                    $deleteLog->delete();
                    $deleteExpense = Expense::find($model->id);
                    $deleteExpense->delete();
                    $msg = "Fund dosenot exiest.";
                    $request->session()->flash('warning', $msg);
                    return redirect()->back()->with('status', $msg);
                }
            } else {

                $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount -= $model->amount;
                    $fund->updated_by = auth()->user()->id;
                    $fund->update();
                } else {
                    $deleteLog = FundLog::where('transection_id', $model->id)->first();
                    $deleteLog->delete();
                    $deleteExpense = Expense::find($model->id);
                    $deleteExpense->delete();
                    $msg = "Fund dosenot exiest.";
                    $request->session()->flash('warning', $msg);
                    return redirect()->back()->with('status', $msg);
                }
            }
            $findRenterId->advance_left -= $request->return_amount;
            $findRenterId->update();
            DB::commit();
            $company_info   = Company::where('id', $model->other_company_id != 0 ? $model->other_company_id : $model->company_id)->first();

            return view('account.expense.debit_voucher_print', compact('model', 'company_info'));
            // $msg = "Advance return successfully.";
            // $request->session()->flash('success', $msg);
            // return redirect()->back()->with('status', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            $msg = $e->getMessage();
            $request->session()->flash('warning', $msg);
            return redirect()->back()->with('status', $msg);
        }
    }
}
