<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Fund;
use App\Models\Item;
use App\Models\Income;
use App\Models\Company;
use App\Models\FundLog;
use App\Models\Project;
use App\Models\BankInfo;
use App\Models\Employee;
use App\Models\AccountHead;
use Illuminate\Http\Request;
use App\Models\IncomeDetails;
use App\Models\AccountCategory;
use App\Models\BankAccount;
use App\Models\FundCurrentBalance;
use App\Models\FundTransfer;
use Illuminate\Support\Facades\Session;
use App\Models\Subproject;
use Picqer\Barcode\BarcodeGeneratorPNG;

class IncomeController extends Controller
{

    public function income_payment_status_cancel($id)
    {

        $billInfo = Income::find($id);

        $billInfo->status = 3;
        $billInfo->save();

        return redirect()->back()->with('modal_message', 'Income Payment Status Updated Successfully.');
    }
    public function incomeDelete(Request $request, $id)
    {
        $model = Income::find($id);


        if ($model->status == 2 || $model->status == 3) {
            $model->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data Removed Successfully .....',
            ]);
            // return redirect()->route('income-list')->with('modal_message', 'Income data delete  Successfully.');
        }

        $incomeFundlog = FundLog::where('transection_id', $model->id)->first();

        $bankAccount = BankAccount::where('id', $model->account_id)->first();
        if ($bankAccount) {

            if ($bankAccount->current_balance < $model->amount) {
                return response()->json([
                    'error' => true,
                    'message' => 'Do not have enough fund in balance...',
                ]);
                // $msg = "Do not have enough fund in balance.";
                // $request->session()->flash('warning', $msg);
                // return redirect()->back()->with('status', $msg);
            }



            $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();
            if ($bank_fund) {
                if ($bank_fund->amount < $model->amount) {
                    return response()->json([
                        'error' => true,
                        'message' => 'Do not have enough fund in bank.......',
                    ]);
                    // $msg = "Do not have enough fund in bank.";
                    // $request->session()->flash('warning', $msg);
                    // return redirect()->back()->with('status', $msg);
                }
                $bankAccount->current_balance -= (float) $model->amount;
                $bankAccount->update();
                $bank_fund->amount -= $model->amount;
                $bank_fund->updated_by = auth()->user()->id;
                $bank_fund->update();
                $incomeFundlog->delete();
                $model->delete();
                $msg = "Data Removed Successfully ....";
                return response()->json([
                    'success' => true,
                    'message' => 'Data Removed Successfully .....',
                ]);
                // return redirect()->route('income-list')->with('modal_message', 'Income Payment Status Updated Successfully.');
            } else {
                return response()->json([
                    'error' => true,
                    'message' => 'Bank information dosenot exiest.',
                ]);
                // $msg = "Bank information dosenot exiest.";
                // $request->session()->flash('warning', $msg);
                // return redirect()->back()->with($msg);
            }
        } else {
            $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
            if ($fund != null) {
                // if ($fund->amount < $model->amount) {
                //     $msg = "Do not have enough fund.";
                //     $request->session()->flash('warning', $msg);
                //     return redirect()->back()->with($msg);
                // }
                $fund->amount -= $model->amount;
                $fund->updated_by = auth()->user()->id;
                // dd($fund);
                $fund->update();
                if ($incomeFundlog) {
                    $incomeFundlog->delete();
                }

                $model->delete();
                $msg = "Data Removed Successfully ....";
                return response()->json([
                    'success' => true,
                    'message' => 'Data Removed Successfully .....',
                ]);
                // return redirect()->route('income-list')->with('modal_message', 'Income Payment Status Updated Successfully.');
            } else {
                return response()->json([
                    'error' => true,
                    'message' => 'Fund dosenot exiest......',
                ]);
                // $msg = "Fund dosenot exiest.";
                // $request->session()->flash('warning', $msg);
                // return redirect()->back()->with($msg);
            }
        }



        // return redirect()->route('income-list')->with('modal_message', 'Income Payment Status Updated Successfully.');
    }

    public function income_payment_status($id)
    {

        $model = Income::find($id);

        $model->status = 1;
        $model->update();
        $income_id = $model->id;

        $fund_log = new FundLog();
        $fund_log->company_id = session()->get('company_id');
        $fund_log->fund_id = $model->fund_id;
        $fund_log->type = '1';
        $fund_log->amount = $model->amount;
        $fund_log->transection_type = 'income';
        $fund_log->transection_id = $income_id;
        $fund_log->transection_date = $model->payment_date;
        $fund_log->payment_type = $model->payment_type;
        $fund_log->status = '1';
        $fund_log->created_by = auth()->user()->id;
        $fund_log->save();


        $bankAccount = BankAccount::where('id', $model->account_id)->first();

        if (Session::get('company_id') != 5) {
            if ($bankAccount) {
                $bankAccount->current_balance += (float) $model->amount;
                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();
                if ($bank_fund) {
                    $bank_fund->amount += $model->amount;
                    $bank_fund->updated_by = auth()->user()->id;
                    $bank_fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $model->fund_id;
                    $fund_current_balance->bank_id = $model->bank_id;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $model->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            } else {
                $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount += $model->amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $model->fund_id;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $model->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            }
        } else {
            if ($bankAccount) {
                $bankAccount->current_balance += (float) $model->amount;
                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();
                if ($bank_fund) {
                    $bank_fund->amount += $model->amount;
                    $bank_fund->updated_by = auth()->user()->id;
                    $bank_fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $model->fund_id;
                    $fund_current_balance->bank_id = $model->bank_id;
                    $fund_current_balance->company_id = $model->company_id;
                    $fund_current_balance->amount = $model->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            } else {
                $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'bank_id' => null, 'company_id' => $model->company_id, 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount += $model->amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $model->fund_id;
                    $fund_current_balance->company_id = $model->company_id;
                    $fund_current_balance->amount = $model->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            }
        }




        return redirect()->back()->with('modal_message', 'Income Payment Status Updated Successfully.');
    }
    public function index(Request $request)
    {
        try {
            $data['main_menu']              = 'voucher';
            $data['child_menu']             = 'income-list';
            $data['fund_data']              = Fund::where(['status' => 1])->get();
            $data['categories']             = AccountCategory::where('company_id', Session::get('company_id'))->where('category_type', '["Income"]')->get();
            $data['head']                   = AccountHead::where('company_id', Session::get('company_id'))->get();

            if (auth()->user()->role == 'SuperAdmin' || auth()->user()->role == 'Admin') {
                $income                   = Income::with('property', 'floor', 'unit', 'renter', 'company', 'head', 'category', 'fund', 'income_details')->where('company_id', Session::get('company_id'))->orderBy('id', 'DESC');
            } else {
                $income                   = Income::with('property', 'floor', 'unit', 'renter', 'company', 'fund', 'company', 'head', 'category')->where(['status' => 1, 'created_by' => auth()->user()->id])->orderBy('id', 'DESC');
            }
            if ($request->category || $request->head || $request->fund_id || $request->start_date || $request->end_date || $request->search) {
                if ($request->category) {
                    $income->where('category_id', $request->category);
                }

                if ($request->head) {
                    $income->where('head_id', $request->head);
                }

                if ($request->search) {
                    $searchQuery = trim($request->query('search'));
                    $income->where('remarks', 'like', "%$searchQuery%");
                }
                if ($request->fund_id) {
                    $where['fund_id'] = $request->fund_id;
                    $income->where('fund_id', '=', $request->fund_id);
                }
                if ($request->start_date) {
                    $where['start_date'] = $request->start_date;
                    $income->whereDate('payment_date', '>=', $request->start_date);
                }
                if ($request->end_date) {
                    $where['end_date'] = $request->end_date;
                    $income->whereDate('payment_date', '<=', $request->end_date);
                }
                $data['total_income']  = $income->sum('amount');
                $income                          = $income->get();
                $data['income_data']             = $income;
            } else {
                $data['total_income']  = $income->sum('amount');
                $income                        = $income->paginate(20);
                $data['income_data']           = $income;
            }
            return view('account.income.index', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function create()
    {
        $data['main_menu']              = 'accounts';
        $data['child_menu']             = 'create-income';
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['categories']             = AccountCategory::where('company_id', session()->get('company_id'))->where('category_type', '["Income"]')->get();
        $data['head']                   = AccountHead::where('company_id', session()->get('company_id'))->get();
        $data['company']                = Company::get();
        $data['project']                = Project::where('company_id', session()->get('company_id'))->get();
        $data['sub_project']            = Subproject::where('company_id', session()->get('company_id'))->get();
        $data['items']                  = Item::get();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['employee']               = Employee::get();
        $income                         = Income::where('income_type', 'general')->latest()->first();
        if ($income) {
            $data['income_code'] = $income->id;
        }

        return view('account.income.create3', $data);
    }


    public function store(Request $request)
    {
        // try{
        // dd($request->all());
        $request->validate([
            'fund_id' => 'required',
            'total_amount' => 'required',
            'payment_date' => 'required',
            'remarks' => 'nullable',
            'payment_type' => 'required',
            'receiver_name' => 'nullable',
            'contact_no' => 'nullable',
            'address' => 'nullable',
            'category' => 'required',
            'head' => 'required',
        ]);


        if (session()->get('company_id')) {
            // dd('dgd');
            if ($request->fund_id && $request->total_amount) {
                $lastInvoice = Income::latest()->first();
                $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;

                // Get the current date and time
                $currentDateTime = now(); // This gets the current date and time in the default format

                // Format the invoice number with date and time
                $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);


                // $voucher = Income::where('income_type', 'general')->latest()->first();
                // $voucherNumber = 'INC-' . date('Y') . (($voucher ? $voucher->id : 0) + 1);
                $codeNumber = 'INC-' . (($lastInvoice ? $lastInvoice->id : 0) + 1);
                // $generator = new BarcodeGeneratorPNG();

                // $barcode = $generator->getBarcode($codeNumber, BarcodeGeneratorPNG::TYPE_CODE_128);
                // file_put_contents(public_path('barcodes/' . $codeNumber . '.png'), $barcode);
                $otherCompanyId = session()->get('company_id') != $request->company ? $request->company : 0;

                $category = '';
                $head = '';



                $model = new Income();
                if (auth()->user()->role == 'SuperAdmin') {
                    $model->status = 1;
                } else {
                    $model->status = 2;
                }
                $model->company_id = session()->get('company_id');
                $model->other_company_id = $otherCompanyId;

                // dd($request->category_name);

                if ($request->category_name != null) {
                    // dd($model);

                    $category_type = json_encode($request->category_type);
                    // dd($category_type);
                    $category = new AccountCategory;
                    $category->category_name = $request->category_name;
                    $category->category_type = $category_type;
                    $category->company_id = Session::get('company_id');
                    $category->save();
                    $model->category_id = $category->id;
                } else {

                    $model->category_id = $request->category;
                }


                if ($request->head_name != null) {
                    $head = new AccountHead;
                    $head->head_name = $request->head_name;
                    $head->category_id = $model->category_id;
                    $head->company_id = Session::get('company_id');
                    $head->save();
                    $model->head_id = $head->id;
                } else {
                    $model->head_id = $request->head;
                }


                $model->project_id = $request->project;
                $model->code_no = $codeNumber;
                $model->voucher_no = $voucherNumber;
                $model->fund_id = $request->fund_id;
                $model->payment_date = $request->payment_date;
                $model->payment_type = $request->payment_type;
                $model->amount = $request->total_amount;
                $model->cheque_no = $request->cheque_no;
                $model->cheque_issue_date = $request->cheque_issue_date;
                $model->bank_id = $request->bank_id;
                $model->account_id = $request->account_id;
                $model->remarks = $request->remarks;
                $model->receive_by = $request->receiver_name;

                $model->mobile_no = $request->contact_no;
                $model->address = $request->address;
                $model->created_by = auth()->user()->id;

                if ($request->attachment != null) {
                    $newImageName = time() . '_income.' . $request->attachment->extension();
                    $request->attachment->move(public_path('attachment'), $newImageName);
                    $model->attachment = $newImageName;
                }

                // dd($model);
                $model->save();

                if (auth()->user()->role == 'SuperAdmin') {
                    $income_id = $model->id;

                    $fund_log = new FundLog();
                    $fund_log->company_id = session()->get('company_id');
                    $fund_log->fund_id = $request->fund_id;
                    $fund_log->type = '1';
                    $fund_log->amount = $request->total_amount;
                    $fund_log->transection_type = 'income';
                    $fund_log->transection_id = $income_id;
                    $fund_log->transection_date = $request->payment_date;
                    $fund_log->payment_type = $request->payment_type;
                    $fund_log->status = '1';
                    $fund_log->created_by = auth()->user()->id;
                    $fund_log->save();

                    $bankAccount = BankAccount::where('id', $model->account_id)->first();

                    if ($bankAccount) {
                        $bankAccount->current_balance += (float) $model->amount;

                        $bankAccount->update();
                        $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();

                        if ($bank_fund) {
                            $bank_fund->amount += $model->amount;
                            $bank_fund->update();
                            $bank_fund->updated_by = auth()->user()->id;
                        } else {
                            $fund_current_balance = new FundCurrentBalance();
                            $fund_current_balance->fund_id = $model->fund_id;
                            $fund_current_balance->bank_id = $model->bank_id;
                            $fund_current_balance->company_id = Session::get('company_id');
                            $fund_current_balance->amount = $model->amount;
                            $fund_current_balance->status = '1';
                            $fund_current_balance->created_by = auth()->user()->id;
                            $fund_current_balance->save();
                        }
                    } else {
                        $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                        if ($fund != null) {
                            $fund->amount += $model->amount;
                            $fund->updated_by = auth()->user()->id;
                            // dd($fund);
                            $fund->update();
                        } else {
                            $fund_current_balance = new FundCurrentBalance();
                            $fund_current_balance->fund_id = $model->fund_id;
                            $fund_current_balance->company_id = Session::get('company_id');
                            $fund_current_balance->amount = $model->amount;
                            $fund_current_balance->status = '1';
                            $fund_current_balance->created_by = auth()->user()->id;
                            $fund_current_balance->save();
                        }
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data Stored Successfully.',
                ]);



                return redirect('income-list')->with('modal_message', $msg);
            } else {
                $msg = "Data Not Inserted";
                $request->session()->flash('warning', $msg);
                return redirect('create-income');
            }
        } else {
            return redirect('logout');
        }
    }

    public function storeOld(Request $request)
    {
        // try{
        $receive_by = auth()->user()->name;
        $detail_array = [];

        $model              = Session::get('model');
        $detail_array       = Session::get('detail_array');
        $fund_log           = Session::get('fund_log');

        if ($model->fund_id && $model->amount) {
            $model->save();
            $income_id = $model->id;
            // $category = $request->category;
            // $head = $request->head;
            // $amount = $request->amount;
            // $totalCategory = count($request->category);

            foreach ($detail_array as $array) {
                $array->income_id = $income_id;
                $array->save();
            }


            $fund_log->transection_id       = $income_id;
            $fund_log->save();

            $bankAccount = BankAccount::where('id', $model->account_id)->first();
            if ($bankAccount) {
                $bankAccount->current_balance += (float)$model->amount;
                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();
                if ($bank_fund) {
                    $bank_fund->amount +=   $model->amount;
                    $bank_fund->updated_by = auth()->user()->id;
                    $bank_fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $model->fund_id;
                    $fund_current_balance->bank_id = $model->bank_id;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $model->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            } else {
                $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                if ($fund != null) {
                    $fund->amount += $model->amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $model->fund_id;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $model->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            }

            $msg = "Income Updated.";
            $request->session()->flash('modal_message', $msg);
        } else {
            $msg = "Income Not Updated.";
            $request->session()->flash('warning', $msg);
        }


        return redirect('create-income')->with('modal_message', $msg);        // }catch (\Exception $e) {
        // }catch (\Exception $e) {
        //     return $e->getMessage();
        // }
    }

    public function printVoucher($id)
    {
        try {
            $model          = Income::with('property', 'floor', 'unit', 'renter')->where('id', $id)->first();
            $detail_array   = IncomeDetails::where('income_id', $id)->get();
            $receive_by     = $receive_by = auth()->user()->name;
            return view('account.income.print_voucher', compact('detail_array', 'model', 'receive_by'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function filterHeadData(Request $request)
    {
        $categoryId = $request->category_id;
        $category = AccountHead::where('category_id', $categoryId)->get();
        if (count($category) > 0) {
            return response()->json($category);
        }
    }

    public function edit($id)
    {
        $data['income']                 = Income::where('id', $id)->first();
        $data['main_menu']              = 'income';
        $data['fund_data']              = Fund::where(['status' => 1])->get();
        $data['categories']             = AccountCategory::where('company_id', session()->get('company_id'))->where('category_type', '["Income"]')->get();
        $data['head']                   = AccountHead::where('company_id', session()->get('company_id'))->get();
        $data['company']                = Company::get();
        $data['project']                = Project::where('company_id', session()->get('company_id'))->get();
        $data['sub_project']            = Subproject::where('company_id', session()->get('company_id'))->get();
        $data['items']                  = Item::get();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['employee']               = Employee::get();
        return view('account.income.edit', $data);
    }


    public function update(Request $request, $id)
    {
        // return $request->all();
        try {
            $income = Income::findOrFail($id);

            if ($request->total_amount > 0) {
                // $bankAccount = BankAccount::where('id', $request->account_id)->first();
                // if ($bankAccount) {
                //     if ($income->amount < $request->total_amount) {
                //         $bankAccount->current_balance += ($request->total_amount - $income->amount);
                //     } else {
                //         $bankAccount->current_balance -= ($income->amount - $request->total_amount);
                //     }
                //     $bankAccount->update();
                //     $bank_fund = FundCurrentBalance::where(['fund_id' => $request->fund_id, 'status' => 1])->where('bank_id', $request->bank_id)->first();
                //     if ($bank_fund) {
                //         if ($income->amount < $request->total_amount) {
                //             $bank_fund->amount += ($request->total_amount - $income->amount);
                //         } else {
                //             $bank_fund->amount -= ($income->amount - $request->total_amount);
                //         }
                //         $bank_fund->updated_by = auth()->user()->id;
                //         $bank_fund->update();
                //     } else {
                //         $fund_current_balance = new FundCurrentBalance();
                //         $fund_current_balance->fund_id = $request->fund_id;
                //         $fund_current_balance->bank_id = $request->bank_id;
                //         $fund_current_balance->company_id = Session::get('company_id');
                //         $fund_current_balance->amount = $request->total_amount;
                //         $fund_current_balance->status = '1';
                //         $fund_current_balance->created_by = auth()->user()->id;
                //         $fund_current_balance->save();
                //     }
                // } else {
                //     $fund = FundCurrentBalance::where(['fund_id' => $request->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                //     if ($fund != null) {
                //         if ($income->amount < $request->total_amount) {
                //             $fund->amount += ($request->total_amount - $income->amount);
                //         } else {
                //             $fund->amount -= ($income->amount - $request->total_amount);
                //         }
                //         $fund->updated_by = auth()->user()->id;
                //         $fund->update();
                //     } else {
                //         $fund_current_balance               = new FundCurrentBalance();
                //         $fund_current_balance->fund_id      = $request->fund_id;
                //         $fund_current_balance->company_id   = Session::get('company_id');
                //         $fund_current_balance->amount       = $request->amount;
                //         $fund_current_balance->status       = '1';
                //         $fund_current_balance->created_by   = auth()->user()->id;
                //         $fund_current_balance->save();
                //     }
                // }
                if ($request->category_name != null) {
                    // dd($model);
                    // dd($request->category_name);
                    $category_type = json_encode($request->category_type);
                    // dd($category_type);
                    $category = new AccountCategory;
                    $category->category_name = $request->category_name;
                    $category->category_type = $category_type;
                    $category->company_id = session()->get('company_id');
                    $category->save();

                    $income->category_id = $category->id;
                } else {
                    $income->category_id = $request->category;
                }


                if ($request->head_name != null) {
                    $head = new AccountHead;
                    $head->head_name = $request->head_name;
                    $head->category_id = $income->category_id;
                    $head->company_id = session()->get('company_id');
                    $head->save();
                    $income->head_id = $head->id;
                } else {
                    $income->head_id = $request->head;
                }
                $income->company_id          = session()->get('company_id');



                if ($request->fund_id !== 1) {
                    $income->bank_id             = null;
                    $income->account_id          = null;
                    $income->cheque_no           = null;
                    $income->cheque_issue_date   = null;
                } else {
                    $income->bank_id             = $request->bank_id;
                    $income->account_id          = $request->account_id;
                    $income->cheque_no           = $request->cheque_no;
                    $income->cheque_issue_date   = $request->cheque_issue_date;
                }
                $income->project_id          = $request->project;
                // $income->code_no             = $request->code_no;
                $income->fund_id             = $request->fund_id;
                $income->receive_by          = $request->receiver_name;
                $income->payment_date        = $request->payment_date;
                $income->payment_type        = $request->payment_type;
                $income->amount              = $request->total_amount;

                $income->mobile_no           = $request->contact_no;

                $income->remarks             = $request->remarks;
                // $income->status              = '1';
                $income->updated_by          = auth()->user()->id;

                // dd($request->total_amount);


                // $fund_log                       = FundLog::where(['transection_id' => $id, 'transection_type' => 'income'])->first();
                // $fund_log->amount               = $request->total_amount;
                // $fund_log->updated_by           = auth()->user()->id;
                // $fund_log->update();


                $income->update();

                $msg = "Income Updated.";
                $request->session()->flash('message', $msg);
            } else {
                $msg = "Income Not Updated.";
                $request->session()->flash('message', $msg);
            }

            return redirect('income-list')->with('modal_message', $msg);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function printList(Request $request)
    {
        try {
            $data['title']                  = 'Income List || ' . Session::get('company_name');
            $income_data                   = Income::with('head')->where(['company_id' => Session::get('company_id')])->with('company');
            $data['head_name'] = null;
            $data['end_date'] = null;
            $data['start_date'] = null;
            $data['category_name'] = null;
            if ($request->head !== null) {
                $where['head'] = $request->head;
                $income_data->where('head_id', '=', $request->head);
                $head = AccountHead::find($request->head);
                $data['head_name'] = $head->head_name;
            }
            if ($request->category !== null) {
                $where['category'] = $request->category;
                $income_data->where('category_id', '=', $request->category);
                $category = AccountCategory::find($request->category);
                $data['category_name'] = $category->category_name;
            }


            if ($request->fund_id !== null) {
                $where['fund_id'] = $request->fund_id;
                $income_data->where('fund_id', '=', $request->fund_id);
            }
            if ($request->start_date !== null) {
                $where['start_date'] = $request->start_date;
                $income_data->whereDate('payment_date', '>=', $request->start_date);
                $data['start_date'] = $request->start_date;
            }
            if ($request->end_date !== null) {
                $where['end_date'] = $request->end_date;
                $income_data->whereDate('payment_date', '<=', $request->end_date);
                $data['end_date'] = $request->end_date;
            }

            $income_data = $income_data->where('status', 1)->get();
            $data['income_data']             = $income_data;

            return view('account.income.print_all_income', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function viewList(Request $request)
    {
        try {
            $data['title']                  = 'Income List || ' . Session::get('company_name');
            $income_data                   = Income::where(['company_id' => Session::get('company_id')])->with('company');

            if ($request->category) {
                $income_data->whereHas('income_details', function ($query) use ($request) {
                    $query->where('category_id', $request->category);
                });
            }
            if ($request->head) {
                $income_data->whereHas('income_details', function ($query) use ($request) {
                    $query->where('head_id', $request->head);
                });
            }

            if ($request->search) {
                $searchQuery = trim($request->query('search'));
                $income_data->where('remarks', 'like', "%$searchQuery%");
            }
            if ($request->fund_id) {
                $where['fund_id'] = $request->fund_id;
                $income_data->where('fund_id', '=', $request->fund_id);
            }
            if ($request->start_date) {
                $where['start_date'] = $request->start_date;
                $income_data->whereDate('payment_date', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $where['end_date'] = $request->end_date;
                $income_data->whereDate('payment_date', '<=', $request->end_date);
            }

            $income_data = $income_data->where('income_type', 'general')->where('status', 1)->get();
            $data['income_data']             = $income_data;

            return view('account.income.view', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
