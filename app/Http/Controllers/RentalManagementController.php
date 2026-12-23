<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Unit;
use App\Models\Company;
use App\Models\Floor;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\FundLog;
use App\Models\Income;
use App\Models\Meter;
use App\Models\MeterAssignUnit;
use App\Models\Property;
use App\Models\RentalBill;
use App\Models\RentalInvoice;
use App\Models\RentalPayment;
use App\Models\RentalPaymentDetails;
use App\Models\Renter;
use App\Models\RenterAddress;
use App\Models\RenterOtherDetails;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Picqer\Barcode\BarcodeGeneratorPNG;

class RentalManagementController extends Controller
{


    public function rental_money_recipt_print($id)
    {
        try {
            $model = RentalPayment::with('details', 'details.bill', 'unit', 'renter', 'renter.rentalBills', 'fund')->find($id);
            return view('rental_management.rental_bill.print_money_recipt', compact('model'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function renterBillDelete(Request $request, $id)
    {
        $findRenterBillDetails = RentalPaymentDetails::where('bill_id', $id)->with('rentalPayment')->get();
        // dd($findRenterBillDetails);
        $findBill = RentalBill::find($id);

        if ($findRenterBillDetails->isNotEmpty()) {
            foreach ($findRenterBillDetails as $detail) {


                // Decrease the paid_amount from the corresponding RentalPayments record
                $rentalPayment = $detail->rentalPayment; // Access the related rentalPayment
                // dd($rentalPayment);
                if ($rentalPayment) {

                    if ($rentalPayment->payment_status == 1) {
                        $incomeFundlog = FundLog::where('transection_id', $rentalPayment->id)->first();
                        if ($rentalPayment->advance_deduction > 0) {
                            $findRenter = Renter::find($rentalPayment->renter_id);
                            $findRenter->advance_left += $rentalPayment->advance_deduction;
                            $findRenter->update();
                            // $rentalPayment->advance_deduction -= $detail->advance_deduction;
                            // $rentalPayment->update();


                            $bankAccount = BankAccount::where('id', $rentalPayment->account_id)->first();
                            if ($bankAccount) {

                                if ($bankAccount->current_balance < $detail->advance_deduction) {
                                    $msg = "Do not have enough fund in balance.";
                                    $request->session()->flash('warning', $msg);
                                    return redirect()->back()->with('status', $msg);
                                }



                                $bank_fund = FundCurrentBalance::where(['fund_id' => $rentalPayment->fund_id, 'status' => 1])->where('bank_id', $rentalPayment->bank_id)->first();
                                if ($bank_fund) {
                                    if ($bank_fund->amount < $detail->advance_deduction) {
                                        $msg = "Do not have enough fund in bank.";
                                        $request->session()->flash('warning', $msg);
                                        return redirect()->back()->with('status', $msg);
                                    }
                                    $bankAccount->current_balance -= (float) $detail->advance_deduction;
                                    $bankAccount->update();
                                    $bank_fund->amount -= $detail->advance_deduction;
                                    $bank_fund->updated_by = auth()->user()->id;
                                    $bank_fund->update();
                                    $incomeFundlog->amount -= $detail->advance_deduction;
                                    if ($incomeFundlog->amount <= 0) {
                                        $incomeFundlog->status = 2;
                                        $incomeFundlog->update();
                                    }
                                    $rentalPayment->advance_deduction -= $detail->advance_deduction;

                                    if ($rentalPayment->advance_deduction > 0) {
                                        $rentalPayment->update();
                                        $detail->delete();
                                    } else {
                                        $rentalPayment->delete();
                                        $detail->delete();
                                    }
                                } else {

                                    $msg = "Bank information dosenot exiest.";
                                    $request->session()->flash('warning', $msg);
                                    return redirect()->back()->with($msg);
                                }
                            } else {
                                $fund = FundCurrentBalance::where(['fund_id' => $rentalPayment->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                                if ($fund != null) {
                                    if ($fund->amount < $detail->advance_deduction) {
                                        $msg = "Do not have enough fund.";
                                        $request->session()->flash('warning', $msg);
                                        return redirect()->back()->with($msg);
                                    }
                                    $fund->amount -= $detail->advance_deduction;
                                    $fund->updated_by = auth()->user()->id;
                                    // dd($fund);
                                    $fund->update();
                                    $incomeFundlog->amount -= $detail->advance_deduction;
                                    if ($incomeFundlog->amount <= 0) {
                                        $incomeFundlog->status = 2;
                                        $incomeFundlog->update();
                                    }
                                    $rentalPayment->advance_deduction -= $detail->advance_deduction;

                                    if ($rentalPayment->advance_deduction > 0) {
                                        $rentalPayment->update();
                                        $detail->delete();
                                    } else {
                                        $rentalPayment->delete();
                                        $detail->delete();
                                    }
                                } else {
                                    $msg = "Fund dosenot exiest.";
                                    $request->session()->flash('warning', $msg);
                                    return redirect()->back()->with($msg);
                                }
                            }
                        } else {
                            // dd('hi');
                            $bankAccount = BankAccount::where('id', $rentalPayment->account_id)->first();
                            if ($bankAccount) {

                                if ($bankAccount->current_balance < $rentalPayment->amount) {
                                    $msg = "Do not have enough fund in balance.";
                                    $request->session()->flash('warning', $msg);
                                    return redirect()->back()->with('status', $msg);
                                }



                                $bank_fund = FundCurrentBalance::where(['fund_id' => $rentalPayment->fund_id, 'status' => 1])->where('bank_id', $rentalPayment->bank_id)->first();
                                if ($bank_fund) {
                                    if ($bank_fund->amount < $rentalPayment->amount) {
                                        $msg = "Do not have enough fund in bank.";
                                        $request->session()->flash('warning', $msg);
                                        return redirect()->back()->with('status', $msg);
                                    }
                                    $bankAccount->current_balance -= (float) $detail->paid_amount;
                                    $bankAccount->update();
                                    $bank_fund->amount -= $detail->paid_amount;
                                    $bank_fund->updated_by = auth()->user()->id;
                                    $bank_fund->update();
                                    $incomeFundlog->amount -= $detail->paid_amount;
                                    if ($incomeFundlog->amount <= 0) {
                                        $incomeFundlog->status = 2;
                                        $incomeFundlog->update();
                                    }
                                    $rentalPayment->amount -= $detail->paid_amount;

                                    if ($rentalPayment->amount <= 0) {
                                        $rentalPayment->delete();
                                        $detail->delete();
                                    } else {
                                        $rentalPayment->update();
                                        $detail->delete();
                                    }
                                } else {

                                    $msg = "Bank information dosenot exiest.";
                                    $request->session()->flash('warning', $msg);
                                    return redirect()->back()->with($msg);
                                }
                            } else {
                                $fund = FundCurrentBalance::where(['fund_id' => $rentalPayment->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                                if ($fund != null) {
                                    if ($fund->amount < $detail->paid_amount) {
                                        $msg = "Do not have enough fund.";
                                        $request->session()->flash('warning', $msg);
                                        return redirect()->back()->with($msg);
                                    }
                                    $fund->amount -= $detail->paid_amount;
                                    $fund->updated_by = auth()->user()->id;
                                    // dd($fund);
                                    $fund->update();
                                    $incomeFundlog->amount -= $detail->paid_amount;
                                    if ($incomeFundlog->amount <= 0) {
                                        $incomeFundlog->status = 2;
                                        $incomeFundlog->update();
                                    }
                                    $rentalPayment->amount -= $detail->paid_amount;

                                    if ($rentalPayment->amount <= 0) {
                                        $rentalPayment->delete();
                                        $detail->delete();
                                    } else {
                                        $rentalPayment->update();
                                        $detail->delete();
                                    }
                                } else {
                                    $msg = "Fund dosenot exiest.";
                                    $request->session()->flash('warning', $msg);
                                    return redirect()->back()->with($msg);
                                }
                            }
                        }
                    } else {
                        // dd('hi');
                        $rentalPayment->amount -= $detail->paid_amount;

                        if ($rentalPayment->amount <= 0) {
                            $rentalPayment->delete();
                            $detail->delete();
                        } else {
                            $rentalPayment->update();
                            $detail->delete();
                        }
                    }

                    // Save the updated amount
                }
            }
            $findBill->delete();
            return redirect()->route('rental_bill_list')->with('modal_message', 'Bill deleted Successfully.');
        } else {

            $findBill->delete();
            return redirect()->route('rental_bill_list')->with('modal_message', 'Bill deleted Successfully.');
        }
    }

    public function rent_payment_status($id)
    {

        $billInfo = RentalPayment::find($id);


        $renterInfo = Renter::find($billInfo->renter_id);

        if ($renterInfo->advance_left < $billInfo->advance_deduction) {
            return redirect()->route('rental-payment-details')->with('modal_message', 'Advance deduction amount is greater than advance left');
        }
        $renterInfo->advance_left = $renterInfo->advance_left - $billInfo->advance_deduction;
        $renterInfo->save();
        $billInfo->payment_status = 1;
        $billInfo->save();


        $income_id = $billInfo->id;



        if (Session::get('company_id') == 5) {
            $fund_log = new FundLog();
            $fund_log->company_id = session()->get('company_id');
            $fund_log->fund_id = $billInfo->fund_id;
            $fund_log->type = '1';
            $fund_log->amount = $billInfo->amount;
            $fund_log->transection_type = 'income';
            $fund_log->transection_id = $income_id;
            $fund_log->transection_date = $billInfo->date;
            $fund_log->payment_type = $billInfo->payment_type;
            $fund_log->status = '1';
            $fund_log->created_by = auth()->user()->id;
            $fund_log->save();
            $bankAccount = BankAccount::where('id', $billInfo->account_id)->first();
            if ($bankAccount) {
                $bankAccount->current_balance += (float) $billInfo->amount;
                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $billInfo->fund_id, 'status' => 1])->where('bank_id', $billInfo->bank_id)->first();
                if ($bank_fund) {
                    $bank_fund->amount += $billInfo->amount;
                    $bank_fund->updated_by = auth()->user()->id;
                    $bank_fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $billInfo->fund_id;
                    $fund_current_balance->bank_id = $billInfo->bank_id;
                    $fund_current_balance->company_id = 1;
                    $fund_current_balance->amount = $billInfo->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            } else {
                $fund = FundCurrentBalance::where(['fund_id' => $billInfo->fund_id, 'bank_id' => null, 'company_id' => 1, 'status' => 1])->first();

                if ($fund != null) {
                    $fund->amount += $billInfo->amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $billInfo->fund_id;
                    $fund_current_balance->company_id = 1;
                    $fund_current_balance->amount = $billInfo->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            }
        } else {
            $fund_log = new FundLog();
            $fund_log->company_id = session()->get('company_id');
            $fund_log->fund_id = $billInfo->fund_id;
            $fund_log->type = '1';
            $fund_log->amount = $billInfo->amount;
            $fund_log->transection_type = 'income';
            $fund_log->transection_id = $income_id;
            $fund_log->transection_date = $billInfo->date;
            $fund_log->payment_type = $billInfo->payment_type;
            $fund_log->status = '1';
            $fund_log->created_by = auth()->user()->id;
            $fund_log->save();
            $bankAccount = BankAccount::where('id', $billInfo->account_id)->first();
            if ($bankAccount) {
                $bankAccount->current_balance += (float) $billInfo->amount;
                $bankAccount->update();
                $bank_fund = FundCurrentBalance::where(['fund_id' => $billInfo->fund_id, 'status' => 1])->where('bank_id', $billInfo->bank_id)->first();
                if ($bank_fund) {
                    $bank_fund->amount += $billInfo->amount;
                    $bank_fund->updated_by = auth()->user()->id;
                    $bank_fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $billInfo->fund_id;
                    $fund_current_balance->bank_id = $billInfo->bank_id;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $billInfo->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            } else {
                $fund = FundCurrentBalance::where(['fund_id' => $billInfo->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();

                if ($fund != null) {
                    $fund->amount += $billInfo->amount;
                    $fund->updated_by = auth()->user()->id;
                    // dd($fund);
                    $fund->update();
                } else {
                    $fund_current_balance = new FundCurrentBalance();
                    $fund_current_balance->fund_id = $billInfo->fund_id;
                    $fund_current_balance->company_id = Session::get('company_id');
                    $fund_current_balance->amount = $billInfo->amount;
                    $fund_current_balance->status = '1';
                    $fund_current_balance->created_by = auth()->user()->id;
                    $fund_current_balance->save();
                }
            }
        }


        $paymentInfo = RentalPaymentDetails::where('payment_id', $id)->get();

        $findRenter = Renter::with('property', 'floor', 'unit')->find($billInfo->renter_id);
        $message = ($findRenter->floor->floor_name . ',' . $findRenter->unit->unit_name . ',' . $findRenter->name) . ' ' . DateTime::createFromFormat('Y-m', $billInfo->month)->format('F Y') . ' মাসের ভাড়া বিল পরিশোধ সফল হয়েছে। মোট পরিমাণ ' . $billInfo->amount . ' টাকা পরিশোধ করা হয়েছে। ধন্যবাদ!';



        // $ownerMessage =  ($findRenter->floor->floor_name . ',' . $findRenter->unit->unit_name . ',' . $findRenter->name) . ' ' . DateTime::createFromFormat('Y-m', $billInfo->month)->format('F Y') . ' ' .  ' মাসের ভাড়া বিল পরিশোধ সফল হয়েছে। মোট পরিমাণ ' . $billInfo->amount . ' টাকা পরিশোধ করা হয়েছে।';
        $ownerMessage = $billInfo->created_at->format('d.m.Y') . "\n";
        $ownerMessage .= "{$findRenter->property->name}, {$findRenter->floor->floor_name}, {$findRenter->unit->unit_name} ,{$findRenter->name}.\n";
        $ownerMessage .= "paid amount-{$billInfo->amount} due-{$findRenter->rentalBills->sum('due_amount')}";


        // dispatch(function () use ($findRenter, $message, $ownerMessage) {
        //     send_bl_sms($findRenter->phone, $message);


        //     try {
        //         $smsResult = send_bl_sms('01711992439', $ownerMessage);
        //         dump('Owner SMS SUCCESS:', $smsResult->body());
        //     } catch (\Throwable $e) {
        //         dump('Owner SMS ERROR:', $e->getMessage());
        //     }
        // })->afterResponse();
        return redirect()->back()->with('modal_message', 'Paymet status updated');
    }
    public function rent_payment_store(Request $request)
    {

        try {
            DB::beginTransaction(); // Transaction শুরু
            if ($request->payment == null) {
                $msg = "Do not have rent bill generated.";
                return redirect()->back()->with('warning', $msg);
            }

            $detuctionAmount = 0;
            $payment_amount = $request->payment_amount;
            $renter = Renter::find($request->renter_id);
            $detuctionAmount = $request->advance_payment_amount ?? 0;



            if (auth()->user()->role == 'SuperAdmin') {

                if ($request->advance_payment_amount !== null) {
                    $renter->advance_left -= $request->advance_payment_amount;
                    $renter->update();
                }

                $detuctionAmount = $request->advance_payment_amount ?? 0;
            }
            // dd($detuctionAmount);


            $lastInvoice = RentalPayment::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;

            // Get the current date and time
            $currentDateTime = now(); // This gets the current date and time in the default format

            // Format the invoice number with date and time
            $invoice_no =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);


            $model = new RentalPayment();
            if (auth()->user()->role == 'SuperAdmin') {
                $model->payment_status = 1;
            } else {
                $model->payment_status = 2;
            }


            $model->receipt_no        = $invoice_no;
            $model->advance_deduction = $detuctionAmount;
            $model->renter_id         = $request->renter_id;
            $model->fund_id           = $request->fund_id;
            $model->payment_type      = $request->payment_type;
            $model->bank_name           = $request->bank_name;
            $model->account_no           = $request->account_no;
            $model->account_id        = $request->account_id;
            $model->cheque_no         = $request->cheque_no;
            $model->cheque_issue_date = $request->cheque_issue_date;
            if ($request->attachment != null) {
                $newImageName = time() . '_income.' . $request->attachment->extension();
                $request->attachment->move(public_path('attachment'), $newImageName);
                $model->attachment = $newImageName;
            }
            $model->bill_id          = $request->bill_id;
            $model->unit_id          = $request->unit_id;
            $model->date             = $request->date;
            $model->amount           = $payment_amount;
            $model->month            = $request->payment_month;
            $model->company_id       = Session::get('company_id');
            $model->created_by       = auth()->user()->id;
            $model->save();



            foreach ($request->payment as $billId => $paymentData) {

                // dd($request->payment);
                $paidAmount = $paymentData['new_paid_amount'] ?? 0;
                $paymentdetuctionAmount =  $paymentData['new_advance_amount'] ?? 0;
                // dd($paidAmount);
                RentalPaymentDetails::create([
                    'payment_id' =>  $model->id,
                    'bill_id' => $paymentData['bill_id'],
                    'paid_amount' =>  $paidAmount,
                    'advance_deduction' => $paymentdetuctionAmount,
                    'month' => $paymentData['month'],

                ]);
            }

            foreach ($request->payment as $billId => $paymentData) {
                $bill = RentalBill::find($paymentData['bill_id']);



                if (auth()->user()->role !== 'SuperAdmin') {
                    if ($bill) {
                        $paidAmount = $paymentData['new_paid_amount'] ?? 0;
                        $paymentdetuctionAmount =  $paymentData['new_advance_amount'] ?? 0;
                        $totalPaid = RentalPaymentDetails::where('bill_id', $bill->id)
                            ->whereHas('rentalPayment', function ($query) {
                                $query->where('payment_status', '!=', 3);
                            })
                            ->sum('paid_amount');

                        $totalAdvanceDeduction = RentalPaymentDetails::where('bill_id', $bill->id)
                            ->whereHas('rentalPayment', function ($query) {
                                $query->where('payment_status', '!=', 3);
                            })
                            ->sum('advance_deduction');




                        // $totalAdvanceDeduction = RentalPayment::where('bill_id', $bill->id)
                        //     ->where('payment_status', 1)
                        //     ->sum('advance_deduction');
                        $dueAmount = round($bill->total_amount - $totalPaid - $totalAdvanceDeduction, 2);

                        // ✅ Due negative hole payment block
                        if ($dueAmount < 0) {
                            DB::rollBack();
                            return redirect()->back()
                                ->withInput()
                                ->with('error', "Payment amount bill er due amount er cheye beshi. Bill: {$bill->id}, Due chilo: " . ($bill->total_amount - ($totalPaid - ($paymentData['new_paid_amount'] ?? 0)) - ($totalAdvanceDeduction - ($paymentData['new_advance_amount'] ?? 0))));
                        }


                        $bill->due_amount = $dueAmount;

                        // Update bill status
                        if ($bill->due_amount == 0) {
                            $bill->status = 2; // Fully paid
                        } elseif ($bill->due_amount > 0 && $bill->due_amount < $bill->total_amount) {
                            $bill->status = 3; // Partially paid
                        } else {
                            $bill->status = 1; // Unpaid
                        }


                        $bill->save();
                    }
                } else {
                    if ($bill) {
                        $totalPaid = RentalPaymentDetails::where('bill_id', $bill->id)
                            ->whereHas('rentalPayment', function ($query) {
                                $query->where('payment_status', '!=', 3);
                            })
                            ->sum('paid_amount');

                        $totalAdvanceDeduction = RentalPaymentDetails::where('bill_id', $bill->id)
                            ->whereHas('rentalPayment', function ($query) {
                                $query->where('payment_status', '!=', 3);
                            })
                            ->sum('advance_deduction');

                        $dueAmount = round($bill->total_amount - $totalPaid - $totalAdvanceDeduction, 2);

                        // ✅ Due negative hole payment block
                        if ($dueAmount < 0) {
                            DB::rollBack();
                            return redirect()->back()
                                ->withInput()
                                ->with('error', "Payment amount bill er due amount er cheye beshi. Bill: {$bill->id}, Due chilo: " . ($bill->total_amount - ($totalPaid - ($paymentData['new_paid_amount'] ?? 0)) - ($totalAdvanceDeduction - ($paymentData['new_advance_amount'] ?? 0))));
                        }
                        $bill->due_amount =  $dueAmount;

                        // Update bill status
                        if ($bill->due_amount == 0) {
                            $bill->status = 2; // Fully paid
                        } elseif ($bill->due_amount > 0 && $bill->due_amount < $bill->total_amount) {
                            $bill->status = 3; // Partially paid
                        } else {
                            $bill->status = 1; // Unpaid
                        }


                        $bill->save();
                    }
                }
            }



            // dd('hi');
            if (auth()->user()->role == 'SuperAdmin') {

                $income_id = $model->id;

                $fund_log = new FundLog();
                $fund_log->company_id = session()->get('company_id');
                $fund_log->fund_id = $request->fund_id;
                $fund_log->type = '1';
                $fund_log->amount = $payment_amount;
                $fund_log->transection_type = 'income';
                $fund_log->transection_id = $income_id;
                $fund_log->transection_date = $request->date;
                $fund_log->payment_type = $request->payment_type;
                $fund_log->status = '1';
                $fund_log->created_by = auth()->user()->id;
                $fund_log->save();
                $bankAccount = BankAccount::where('id', $model->account_id)->first();
                if ($bankAccount) {
                    $bankAccount->current_balance += (float) $payment_amount;
                    $bankAccount->update();
                    $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();
                    if ($bank_fund) {
                        $bank_fund->amount += $payment_amount;;
                        $bank_fund->updated_by = auth()->user()->id;
                        $bank_fund->update();
                    } else {
                        $fund_current_balance = new FundCurrentBalance();
                        $fund_current_balance->fund_id = $model->fund_id;
                        $fund_current_balance->bank_id = $model->bank_id;
                        $fund_current_balance->company_id = Session::get('company_id');
                        $fund_current_balance->amount = $payment_amount;
                        $fund_current_balance->status = '1';
                        $fund_current_balance->created_by = auth()->user()->id;
                        $fund_current_balance->save();
                    }
                } else {
                    $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();

                    if ($fund != null) {
                        $fund->amount += $payment_amount;
                        $fund->updated_by = auth()->user()->id;
                        // dd($fund);
                        $fund->update();
                    } else {
                        $fund_current_balance = new FundCurrentBalance();
                        $fund_current_balance->fund_id = $model->fund_id;
                        $fund_current_balance->company_id = Session::get('company_id');
                        $fund_current_balance->amount = $payment_amount;
                        $fund_current_balance->status = '1';
                        $fund_current_balance->created_by = auth()->user()->id;
                        $fund_current_balance->save();
                    }
                }
            }
            $findRenter = Renter::with('property', 'floor', 'unit')->find($request->renter_id);
            $getTotalDue = RentalBill::where('renter_id', $request->renter_id)->sum('due_amount');

            $message = now()->format('d.m.Y') . "\n";
            $message .= "Dear Renter,\n";
            $message .= "Tk Rcv {$payment_amount} for rent from {$findRenter->name}, ";
            $message .= "{$findRenter->property->name}, {$findRenter->floor->floor_name}, {$findRenter->unit->unit_name}.\n";
            $message .= "Thanking,\n";
            $message .= "{$findRenter->property->name}";

            $ownerMessage = now()->format('d.m.Y') . "\n";
            $ownerMessage .= "{$findRenter->property->name}, {$findRenter->floor->floor_name}, {$findRenter->unit->unit_name} ,{$findRenter->name}.\n";
            $ownerMessage .= "paid amount-{$payment_amount} due-{$getTotalDue}";

            $rentalPayment_id = $model->id;
            DB::commit(); // age commit, tarpor SMS

            dispatch(function () use ($findRenter, $message, $ownerMessage) {
                try {
                    $smsResult = send_bl_sms($findRenter->phone, $message);
                    dump('Renter SMS SUCCESS:', $smsResult->body());
                } catch (\Throwable $e) {
                    dump('Renter SMS ERROR:', $e->getMessage());
                }

                try {
                    $smsResult = send_bl_sms('01711992439', $ownerMessage);
                    dump('Owner SMS SUCCESS:', $smsResult->body());
                } catch (\Throwable $e) {
                    dump('Owner SMS ERROR:', $e->getMessage());
                }
            })->afterResponse();
            $model = RentalPayment::with('details', 'details.bill', 'unit', 'renter', 'fund')->find($rentalPayment_id);
            return view('rental_management.rental_bill.print_money_recipt', compact('model'));
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack(); // Error হলে আগের মতো rollback
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
        // return redirect()->route('rental-payment')->with('modal_message', 'payment added successfully');
    }
    ////Property



    ////Property
    public function property_index(Request $request)
    {
        $data['main_menu']              = 'property-setting';
        $data['child_menu']             = 'property';

        $data['property_data']          = Property::where(['company_id' => Session::get('company_id')])->get();

        return view('rental_management.property.index', $data);
    }


    public function property_store(Request $request)
    {
        // return $request->all();
        // dd(session()->all());
        $request->validate([
            'name'          => 'required',
            'type'          => 'required',
            'phone'          => 'required',
            'address'          => 'required',
        ]);
        $model = new Property();
        $model->name             = $request->name;
        $model->type             = $request->type;
        $model->address          = $request->address;
        $model->description      = $request->description;
        $model->phone            = $request->phone;

        if ($request->property_image != null) {
            $property_image = time() . '.' . $request->property_image->extension();
            $request->property_image->move(public_path('upload_images/property_image'), $property_image);
            $model->property_image = $property_image;
        }

        $model->company_id          = Session::get('company_id');
        $model->created_by          = auth()->user()->id;
        $model->save();

        // $msg = "Property Inserted.";
        // $request->session()->flash('message', $msg);

        return redirect('property-list')->with('modal_message', 'Property Created!');
    }

    public function property_update(Request $request, $id)
    {

        $request->validate([
            'name'          => 'required',
            'type'          => 'required',
            'phone'          => 'required',
            'address'          => 'required',
        ]);
        $property = Property::findOrFail($id);
        if ($request->hasFile('property_image')) {
            $property_image = time() . '.' . $request->property_image->extension();
            $request->property_image->move(public_path('upload_images/property_image'), $property_image);
            $property->property_image = $property_image;
        } elseif ($request->has('remove_image')) {
            $property->property_image = null;
        }

        $property->name         = $request->name;
        $property->type         = $request->type;
        $property->description  = $request->description;
        $property->phone        = $request->phone;
        $property->address      = $request->address;
        $property->company_id   = Session::get('company_id');
        $property->updated_by   = auth()->user()->id;
        $property->update();
        return redirect()->route('property_list')->with('modal_message', 'Property updated!');
    }

    public function property_status($id)
    {
        $property = Property::find($id);
        if ($property->status == 1) {
            $property->status = 0;
        } else {
            $property->status = 1;
        }
        $property->save();
        return redirect()->route('property_list')->with('modal_message', 'Property Status Updated Successfully');
    }


    ////Floor
    public function floor_index(Request $request)
    {
        $data['main_menu']              = 'property-setting';
        $data['child_menu']             = 'floor';
        $data['properties']         = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $floor_data        = Floor::where(['company_id' => Session::get('company_id')]);
        $where = array();


        if ($request->property_id) {
            $floor_data->when($request->property_id, function ($q, $property_id) {
                $q->where('property_id', $property_id);
            });
        }
        if ($request->has('floor_status')) {
            $floor_data->when($request->floor_status !== null, function ($q) use ($request) {
                $q->where('status', $request->floor_status);
            });
        }

        $floor_data = $floor_data->orderBy('id', 'desc')->paginate(20);
        $floor_data->appends($where);
        $data['floor_data'] = $floor_data;
        // if ($request->has('status') && in_array($status, [1, 2, 3])) {
        //     $bill_data = $bill_data->where('status', '=', $status);
        // }

        return view('rental_management.floor.index', $data);
    }
    public function floor_create(Request $request)
    {
        $data['main_menu']              = 'floor';
        $data['child_menu']             = 'floor';
        $data['properties']         = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floor_data']         = Floor::where(['company_id' => Session::get('company_id')])->get();

        return view('rental_management.floor.create', $data);
    }

    public function floor_store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|array',
            'property_id.*' => 'required|exists:properties,id',
            'floor_name' => 'required|array',
            'floor_name.*' => 'required|string|max:255',

        ]);
        $floors = [];
        foreach ($request->property_id as $key => $property_id) {
            Floor::create([
                'property_id' => $property_id,
                'floor_name' => $request->floor_name[$key],
                'description' => $request->description[$key],
                'company_id' => Session::get('company_id')
            ]);
        }
        return redirect('floor-list')->with('modal_message', 'Floor Created!');
    }

    public function floor_update(Request $request, $id)
    {
        $request->validate([
            'floor_name'          => 'required',
            'property_id'          => 'required',
        ]);
        $floor = Floor::findOrFail($id);
        $floor->floor_name           = $request->floor_name;
        $floor->property_id          = $request->property_id;
        $floor->description          = $request->description;
        $floor->company_id           = Session::get('company_id');
        $floor->updated_by           = auth()->user()->id;
        $floor->update();
        return redirect()->route('floor_list')->with('modal_message', 'Floor updated!');
    }

    public function floor_status($id)
    {
        $floor = Floor::find($id);
        if ($floor->status == 1) {
            $floor->status = 0;
        } else {
            $floor->status = 1;
        }
        $floor->save();
        return redirect()->route('floor_list')->with('modal_message', 'Floor Status Updated Successfully');
    }

    public function getUnits($floorId)
    {
        $units = Unit::where('floor_id', $floorId)
            ->where('status', 1)
            ->get();

        return response()->json(['units' => $units]);
    }


    public function getRenterInfo($renterId)
    {

        $renter = Renter::find($renterId);
        $currentDue = RentalBill::where('renter_id', $renterId)->sum('due_amount');


        return response()->json(['renter' => $renter, 'currentDue' => $currentDue]);
    }

    ////Meter
    public function meter_index(Request $request)
    {
        $data['main_menu']              = 'property-setting';
        $data['child_menu']             = 'meter';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        // $data['properties']         = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        // $data['meter_data'] = Meter::with(['unit', 'unit.property', 'unit.floor'])
        //     ->where('company_id', Session::get('company_id'))
        //     ->get();
        $meter_data        = Meter::with(['unit', 'unit.property', 'unit.floor'])->where('company_id', Session::get('company_id'));

        $where = array();


        if ($request->property_id) {
            $meter_data = $meter_data->whereHas('unit', function ($query) use ($request) {
                $query->where('property_id', $request->property_id);
            });
        }
        if ($request->floor_id) {
            $meter_data = $meter_data->whereHas('unit', function ($query) use ($request) {
                $query->where('floor_id', $request->floor_id);
            });
        }

        if ($request->unit_id) {
            $meter_data->when($request->unit_id, function ($q, $unit_id) {
                $q->where('unit_id', $unit_id);
            });
        }
        if ($request->has('floor_status')) {
            $meter_data->when($request->floor_status !== null, function ($q) use ($request) {
                $q->where('status', $request->floor_status);
            });
        }
        $meter_data = $meter_data->orderBy('id', 'desc')->paginate(20);
        $meter_data->appends($where);
        $data['meter_data'] = $meter_data;
        return view('rental_management.meter.index', $data);
    }

    public function meter_store(Request $request)
    {
        $request->validate([
            'meter_number'          => 'required',
            'meter_type'            => 'required',
            'installation_date'     => 'required',
        ]);
        $model = new Meter();
        $model->meter_number           = $request->meter_number;
        $model->meter_type             = $request->meter_type;
        $model->installation_date      = $request->installation_date;
        $model->note                   = $request->note;
        $model->company_id             = Session::get('company_id');
        $model->created_by             = auth()->user()->id;
        $model->save();

        // $msg = "Meter Inserted.";
        // $request->session()->flash('message', $msg);

        return redirect('meter-list')->with('status', 'Meter Created!');
    }

    public function meter_update(Request $request, $id)
    {
        $request->validate([
            'meter_number'               => 'required',
            'installation_date'          => 'required',
        ]);

        $meter = Meter::findOrFail($id);
        // dd($meter);
        $meter->meter_type           = $request->meter_type;
        $meter->meter_number           = $request->meter_number;
        $meter->installation_date      = $request->installation_date;
        $meter->note                   = $request->note;
        $meter->company_id             = Session::get('company_id');
        $meter->updated_by             = auth()->user()->id;
        $meter->update();
        // dd($meter);

        // $msg = "Meter Updated.";
        // $request->session()->flash('message', $msg);

        return redirect()->route('meter_list')->with('status', 'Meter updated!');
    }

    public function meter_status($id)
    {
        $meter = Meter::find($id);

        if ($meter->status == 1) {
            $meter->status = 0;
        } else {
            $meter->status = 1;
        }

        $meter->save();
        return redirect()->route('meter_list')->with('status', 'Meter Status Updated Successfully');
    }


    /////Unit
    public function unit_index(Request $request)
    {
        $data['main_menu']              = 'property-setting';
        $data['child_menu']             = 'unit';

        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['meters']         = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $unit_data              = Unit::with('meterAssignments.meter', 'meter', 'company', 'renter', 'property', 'floor')->where(['company_id' => Session::get('company_id')]);
        // dd($unit_data);
        $where = array();
        if ($request->property_id) {
            $where['property_id'] = $request->property_id;
            $unit_data = $unit_data->where('property_id', '=', $request->property_id);
        }
        if ($request->floor_id) {
            $where['floor_id'] = $request->floor_id;
            $unit_data = $unit_data->where('floor_id', '=', $request->floor_id);
        }
        if ($request->unit_status) {
            $where['unit_status'] = $request->unit_status;
            $unit_data = $unit_data->where('current_status', '=', $request->unit_status);
        }
        // if ($request->start_date) {
        //     $where['start_date'] = $request->start_date;
        //     $unit_data = $unit_data->whereDate('created_at', '>=', $request->start_date);
        // }

        // if ($request->end_date) {
        //     $where['end_date'] = $request->end_date;
        //     $unit_data = $unit_data->whereDate('created_at', '<=', $request->end_date);
        // }

        $unit_data = $unit_data->orderBy('id', 'desc')->paginate(20);
        $unit_data->appends($where);
        $data['unit_data'] = $unit_data;

        return view('rental_management.unit.index', $data);
    }

    public function unit_create()
    {
        $data['main_menu'] = 'property-setting';
        $data['child_menu'] = 'create-unit';
        $data['companies'] = Company::where('status', 1)->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['meters'] = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();

        return view('rental_management.unit.create', $data);
    }
    // 'gas_bill'        => 'required_if:gas_bill_type,1',

    public function unit_store(Request $request)
    {
        $request->validate([
            'unit_name'       => 'required',
            'rent_amount'     => 'required',
            'water_bill'      => 'required',
            'service_charge'  => 'required',
            'size'            => 'required',
            'property_id'     => 'required',
            'meter_id'        => 'required',
            'floor_id'        => 'required',
            'gas_bill'        => 'required_if:gas_bill_type,2',
            'gas_meter_no'    => 'required_if:gas_bill_type,1',
            'g_rate_per_unit' => 'required_if:gas_bill_type,1',
        ], [
            'gas_bill.required_if' => 'The gas bill field is required.',
            'gas_meter_no.required_if' => 'The gas meter number field is required.',
            'g_rate_per_unit.required_if' => 'The gas rate per unit field is required.',
        ]);
        $model = new Unit();
        $model->unit_name          = $request->unit_name;
        $model->rent_amount        = $request->rent_amount;
        $model->size               = $request->size;
        $model->service_charge     = $request->service_charge;
        $model->water_bill         = $request->water_bill;
        $model->electricity_bill   = $request->electricity_bill;
        $model->gas_bill           = $request->gas_bill;
        $model->gas_meter_no       = $request->gas_meter_no;
        $model->g_rate_per_unit    = $request->g_rate_per_unit;
        $model->trash_bill         = $request->trash_bill;
        $model->security_bill      = $request->security_bill;
        $model->meter_id           = $request->meter_id;
        $model->e_rate_per_unit    = $request->e_rate_per_unit;
        $model->property_id        = $request->property_id;
        $model->floor_id           = $request->floor_id;
        $model->note               = $request->note;
        $model->company_id         = Session::get('company_id');
        $model->created_by         = auth()->user()->id;
        $model->save();


        // MeterAssignUnit::create([
        //     'meter_id' => $model->meter_id,
        //     'unit_id' =>  $model->id,
        // ]);

        // $meter = Meter::where('id', $model->meter_id)->first();
        // // dd($meter);
        // $meter->unit_id = $model->id;
        // $meter->save();

        return redirect('unit-list')->with('modal_message', 'Unit Created!');
    }

    public function edit_unit($id)
    {
        $data['unit'] = Unit::with('company', 'renter', 'property')->find($id);
        $findUnit = Unit::find($id);
        $data['main_menu'] = 'rent';
        $data['child_menu'] = 'unit';
        $data['companies'] = Company::where('status', 1)->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $selectedProperty = Property::find($findUnit->property_id);

        $data['selectedProperty'] = $selectedProperty;
        $floor = Floor::with('property', 'company')->where('property_id', $selectedProperty->id)->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = $floor;

        $selectedFloor = Floor::find($findUnit->floor_id);
        $data['selectedFloor'] = $selectedFloor;
        $data['meters'] = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();


        return view('rental_management.unit.edit', $data);
    }

    public function unit_update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'unit_name'       => 'required',
            'rent_amount'     => 'required',
            'size'            => 'required',
            'water_bill'      => 'required',
            'service_charge'  => 'required',
            'meter_id'        => 'required',
            'property_id'     => 'required',
            'gas_bill'        => 'required_if:gas_bill_type,2',
            'gas_meter_no'    => 'required_if:gas_bill_type,1',
            'g_rate_per_unit' => 'required_if:gas_bill_type,1',
            'floor_id'        => 'required',
        ], [
            'gas_bill.required_if' => 'The gas bill field is required.',
            'gas_meter_no.required_if' => 'The gas meter number field is required.',
            'g_rate_per_unit.required_if' => 'The gas rate per unit field is required.',
        ]);






        $unit = Unit::findOrFail($id);
        // dd($unit);

        $meter = Meter::find($request->meter_id);



        if ($meter->meter_type == 'prepaid') {
            $unit->meter_id           = $request->meter_id;
            $unit->electricity_bill   = $request->electricity_bill;
            $unit->e_rate_per_unit    = null;
        }


        if ($meter->meter_type == 'postpaid') {
            $unit->meter_id           = $request->meter_id;
            $unit->electricity_bill   = null;
            $unit->e_rate_per_unit    = $request->e_rate_per_unit;
        }


        $unit->electricity_bill         = $request->electricity_bill;
        $unit->unit_name          = $request->unit_name;
        $unit->rent_amount        = $request->rent_amount;
        $unit->size               = $request->size;
        $unit->service_charge     = $request->service_charge;
        $unit->water_bill         = $request->water_bill;
        $unit->gas_bill           = $request->gas_bill;
        $unit->trash_bill         = $request->trash_bill;
        $unit->security_bill      = $request->security_bill;
        $unit->meter_id           = $request->meter_id;
        $unit->e_rate_per_unit    = $request->e_rate_per_unit;
        $unit->property_id        = $request->property_id;
        $unit->floor_id           = $request->floor_id;
        $unit->note               = $request->note;
        $unit->current_status     = $request->current_status;
        $unit->company_id         = Session::get('company_id');
        $unit->updated_by         = auth()->user()->id;

        // Handle gas_bill_type logic
        if ($request->gas_bill_type == 1) {
            $unit['gas_bill'] = null;
            $unit['gas_meter_no'] = $request->gas_meter_no;
            $unit['g_rate_per_unit'] = $request->g_rate_per_unit;
        } elseif ($request->gas_bill_type == 2) {
            $unit['gas_bill'] = $request->gas_bill;
            $unit['gas_meter_no'] = null;
            $unit['g_rate_per_unit'] = null;
        }

        $unit->update();


        // update meter


        // $msg = "Unit Updated.";
        // $request->session()->flash('message', $msg);

        return redirect()->route('unit_list')->with('modal_message', 'Unit updated!');
    }

    public function unit_status($id)
    {
        $unit = Unit::find($id);

        if ($unit->status == 1) {
            $unit->status = 0;
        } else {
            $unit->status = 1;
        }

        $unit->save();
        return redirect()->route('unit_list')->with('modal_message', 'Unit Status Updated Successfully');
    }


    // public function current_status(Request $request, $id)
    // {
    //     try {
    //         $data = Unit::find($id);

    //         $status = $request->input('current_status');
    //         if ($status !== null) {
    //             $data->current_status = $status;
    //         }

    //         $data->save();
    //         return redirect()->back()->with('message', "Unit Current Status Updated!");
    //     } catch (\Exception $exception) {
    //         return redirect()->back()->with('error', $exception->getMessage());
    //     }
    // }


    ////Renter
    public function renter_index(Request $request)
    {
        $data['main_menu']      = 'property-setting';
        $data['child_menu']     = 'renter';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();



        $renter_data        = Renter::with('company', 'property', 'unit', 'floor', 'otherDetails', 'RenterAddress')->where(['company_id' => Session::get('company_id')]);

        $where = array();


        if ($request->filter_property_id) {
            $renter_data->when($request->filter_property_id, function ($q, $filter_property_id) {
                $q->where('property_id', $filter_property_id);
            });
        }
        if ($request->filter_floor) {
            $renter_data->when($request->filter_floor, function ($q, $filter_floor) {
                $q->where('floor_id', $filter_floor);
            });
        }
        if ($request->filter_unit) {
            $renter_data->when($request->filter_unit, function ($q, $filter_unit) {
                $q->where('unit_id', $filter_unit);
            });
        }
        if ($request->filter_renter_id) {
            $renter_data->when($request->filter_renter_id, function ($q, $filter_renter_id) {
                $q->where('id', $filter_renter_id);
            });
        }

        if ($request->has('renter_status')) {
            $renter_data->when($request->renter_status !== null, function ($q) use ($request) {
                $q->where('status', $request->renter_status);
            });
        }
        $renter_data = $renter_data->orderBy('id', 'desc')->paginate(20);
        $renter_data->appends($where);
        $company_info = Company::where('id', 1)->first();
        $data['company_info'] = $company_info;
        $data['renter_data'] = $renter_data;
        return view('rental_management.renter_info.index', $data);
    }

    public function renter_print($id)
    {
        $data['main_menu']      = 'renter';
        $data['child_menu']     = 'renter';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renter']    = Renter::with('company', 'property', 'unit', 'floor', 'otherDetails', 'RenterAddress')->where(['company_id' => Session::get('company_id')])->find($id);
        $company_info = Company::where('id', 1)->first();
        $data['company_info'] = $company_info;
        return view('rental_management.renter_info.print', $data);
    }

    public function renter_edit($id)
    {


        $data['main_menu']      = 'renter';
        $data['child_menu']     = 'renter';
        $data['renter_data']    = Renter::with('company', 'property', 'unit', 'floor', 'otherDetails')->find($id);

        $findRenterData = Renter::find($id);

        $rentedUnits = Renter::where('property_id', $findRenterData->property_id)
            ->where('status', 1)
            ->where('floor_id', $findRenterData->floor_id)
            ->pluck('unit_id');

        $units = Unit::where('floor_id', $findRenterData->floor_id)
            ->where('status', 1)
            ->where(['company_id' => Session::get('company_id')])
            ->where(function ($query) use ($findRenterData, $rentedUnits) {
                $query->whereNotIn('id', $rentedUnits)
                    ->orWhere('id', $findRenterData->unit_id);
            })
            ->orderByDesc('id')
            ->get();




        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = $units;
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('property_id', $findRenterData->property_id)->where('status', 1)->orderByDesc('id')->get();

        $data['Renter_address']    = RenterAddress::where('renter_id', $id)->first();
        return view('rental_management.renter_info.edit', $data);
    }


    public function renter_entry(Request $request)
    {
        $data['main_menu']      = 'property-setting';
        $data['child_menu']     = 'renter_entery';
        $data['properties']     = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']          = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors']         = Floor::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renter_data']    = Renter::with('company', 'property', 'unit', 'floor')->where(['company_id' => Session::get('company_id')])->get();
        return view('rental_management.renter_info.create', $data);
    }
    public function renter_store(Request $request)
    {
        // return $request->all();
        // dd($request->all());
        $request->validate([
            'name'          => 'required',
            'property_id'   => 'required',
            'unit_id'       => 'required',
            'floor_id'      => 'required',
            'phone'         => 'required',
            // 'document'      => 'required',
        ]);

        try {
            DB::beginTransaction();
            $model = new Renter();
            $model->name             = $request->name;
            $model->nid_no           = $request->nid_no;
            $model->renter_occupation = $request->renter_occupation;
            $model->renter_work_place = $request->renter_work_place;
            $model->emergency_phone = $request->emergency_phone;
            $model->property_id      = $request->property_id;
            $model->unit_id          = $request->unit_id;
            $model->floor_id         = $request->floor_id;
            $model->father_name      = $request->father_name;
            $model->mother_name      = $request->mother_name;
            $model->business_address = $request->business_address;
            $model->business_category = $request->business_category;
            $model->present_address  = $request->hidden_present_address;
            $model->permanent_address = $request->permanent_address;
            $model->agreement_period = $request->agreement_period;
            $model->rent_start_date = $request->rent_start_date;
            $model->rent_end_date = $request->rent_end_date;
            $model->advance = $request->advance;
            $model->advance_left = $request->advance;
            $model->agreement_end_notice = $request->agreement_end_notice;
            $model->starting_month = $request->starting_month;
            $model->phone            = $request->phone;
            $model->email            = $request->email;
            $model->rent_duration    = $request->rent_duration;

            if ($request->hasFile('renter_picture')) {
                // Store the new image
                $file = $request->file('renter_picture');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $path = '/upload_images/renter_picture/';
                $file->move(public_path($path), $filename);
                $model->renter_picture = $path . $filename;
            }


            if ($request->hasFile('agreement_document')) {
                // Store the new image
                $file = $request->file('agreement_document');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $path = '/upload_images/agreement_document/';
                $file->move(public_path($path), $filename);
                $model->agreement_document = $path . $filename;
            }

            if ($request->hasFile('nid')) {
                // Store the new image
                $file = $request->file('nid');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $path = '/upload_images/nid_copy/';
                $file->move(public_path($path), $filename);
                $model->nid = $path . $filename;
            }

            // if ($request->renter_picture != null) {
            //     $renter_picture = 'renter_picture.' . $request->renter_picture->extension();
            //     $request->renter_picture->move(public_path('upload_images/renter_picture'), $renter_picture);
            //     $model->renter_picture = $renter_picture;
            // }
            // if ($request->agreement_document != null) {
            //     $agreement_document = 'agreement_document.' . $request->agreement_document->extension();
            //     $request->agreement_document->move(public_path('upload_images/agreement_document'), $agreement_document);
            //     $model->agreement_document = $agreement_document;
            // }

            if ($request->trade_license != null) {
                $trade_license = 'trade_license.' . $request->trade_license->extension();
                $request->trade_license->move(public_path('upload_images/trade_license'), $trade_license);
                $model->trade_license = $trade_license;
            }

            // if ($request->nid != null) {
            //     $nid = 'nid.' . $request->nid->extension();
            //     $request->nid->move(public_path('upload_images/nid_copy'), $nid);
            //     $model->nid = $nid;
            // }

            $model->company_id          = Session::get('company_id');
            $model->created_by          = auth()->user()->id;
            $model->save();

            $unit = Unit::where('id', $model->unit_id)->first();
            $unit->renter_id = $model->id;
            $unit->current_status = 2;
            $unit->save();


            $category_type = json_encode(['Income']);

            $category = AccountCategory::where('category_name', 'Home Income')->first();

            if (!$category) {

                $category = new AccountCategory();
                $category->category_name = 'Home Income';
                $category->category_type = $category_type;
                $category->save();
                $category_id = $category->id;
            } else {
                $category_id = $category->id;
            }





            // Check if a head with head_name = 'advance' exists under this category
            $head = AccountHead::where('head_name', 'advance')->where('category_id', $category_id)->first();

            if (!$head) {
                $head = new AccountHead();
                $head->head_name = 'advance';
                $head->category_id = $category_id;
                $head->company_id = session()->get('company_id');
                $head->save();
                $head_id = $head->id;
            } else {
                $head_id = $head->id;
            }
            $currentDateTime = now(); // This gets the current date and time in the default format
            $lastInvoice = Income::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
            $voucherNumber =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);
            $codeNumber = 'INC-' . (($lastInvoice ? $lastInvoice->id : 0) + 1);
            $income = new Income();

            $income->head_id = $head_id;
            $income->category_id = $category_id;
            $income->code_no = $codeNumber;
            $income->voucher_no = $voucherNumber;
            $income->fund_id = 2;
            $income->payment_date = $request->payment_date ?? now()->toDateString();
            $income->payment_type = 'Cash';
            $income->amount =  $model->advance;
            $income->remarks = 'rent advance';
            $findRenterName = $model->name;
            $income->property_id      = $request->property_id;
            $income->unit_id          = $request->unit_id;
            $income->floor_id         = $request->floor_id;
            $income->renter_id         = $model->id;
            $findProperty = Property::find($model->property_id);
            $findFloor = Floor::find($model->floor_id);
            $findUnit = Unit::find($model->unit_id);
            $income->receive_by = $findRenterName;
            $income->income_type = 'general';
            // $income->mobile_no =    $model->phone;
            $income->company_id = session()->get('company_id');
            // $income->address = $model->address;
            $income->created_by = auth()->user()->id;

            $income->status =   1;
            $income->save();
            $fund_log = new FundLog();
            $fund_log->company_id = session()->get('company_id');
            $fund_log->fund_id = 2;
            $fund_log->type = '1';
            $fund_log->amount = $model->advance;
            $fund_log->transection_type = 'income';
            $fund_log->transection_id = $income->id;
            $fund_log->transection_date = $income->payment_date;
            $fund_log->payment_type = $income->payment_type;
            $fund_log->status = '1';
            $fund_log->created_by = auth()->user()->id;
            $fund_log->save();

            $fund = FundCurrentBalance::where(['fund_id' => 2, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
            if ($fund != null) {
                $fund->amount += $model->advance;
                $fund->updated_by = auth()->user()->id;
                // dd($fund);
                $fund->update();
            }

            RenterAddress::create([
                'village' => $request->village,
                'ward' => $request->ward,
                'union_or_city_corporation' => $request->union_or_city_corporation,
                'police_station' => $request->police_station,
                'post_office' => $request->post_office,
                'district' => $request->district,
                'renter_id' => $model->id
            ]);

            foreach ($request->other_name as $index => $name) {
                // Create a new record for each entry
                DB::table('renter_other_details')->insert([
                    'name' => $name,
                    'relation' => $request->relation[$index],
                    'date_of_birth' => $request->date_of_birth[$index],
                    'renter_id' => $model->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // $msg = "Renter Inserted.";
            // $request->session()->flash('message', $msg);
            $findProperty = Property::find($model->property_id);
            $findUnit = Unit::find($model->unit_id);

            $otherBills = $findUnit->gas_bill + $findUnit->water_bill + $findUnit->service_charge + $findUnit->trash_bill + $findUnit->security_bill;
            $rentStartDate = date('d/m/Y', strtotime($model->rent_start_date));

            $message = 'অভিনন্দন! আপনি সফলভাবে ' . $findProperty->name . ' বিল্ডিং-এ ' . $rentStartDate  . ' তারিখ থেকে অবস্থানের জন্য নিবন্ধিত হয়েছেন।
            আপনার মাসিক ভাড়া ' . number_format($findUnit->rent_amount, 0) . ' টাকা এবং অন্যান্য বিল (বিদ্যুৎ, পানি, পরিষেবা ইত্যাদি) ' . number_format($otherBills, 0) . ' টাকা।
            মোট পরিমাণ: ' . number_format($findUnit->rent_amount + $otherBills, 0) . ' টাকা।
            দয়া করে নির্ধারিত সময়ের মধ্যে পরিশোধ করুন। ধন্যবাদ!';


            $ownerMessage = 'অভিনন্দন! আপনার ' . $findProperty->name . ' বিল্ডিং-এর ' . $findUnit->unit_name . 'ইউনিট ভাড়া দেওয়া হয়েছে।  ' . $rentStartDate  . '
            ভাড়াটিয়ার মাসিক ভাড়া ' . number_format($findUnit->rent_amount, 0) . ' টাকা এবং অন্যান্য বিল (বিদ্যুৎ, পানি, পরিষেবা ইত্যাদি) ' . number_format($otherBills, 0) . ' টাকা।
            মোট পরিমাণ: ' . number_format($findUnit->rent_amount + $otherBills, 0) . ' টাকা ধন্যবাদ!';

            send_bl_sms($model->phone, $message);
            send_bl_sms('01711992439', $ownerMessage);



            DB::commit();
            return redirect('renter-list')->with('modal_message', 'Renter Added!');
        } catch (\Exception $e) {
            DB::rollBack();

            $msg = "Something went wrong.";
            return redirect()->back()->with('warning', $msg);
        }
    }

    public function renter_update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required',
            'property_id'   => 'required',
            'unit_id'       => 'required',
            'floor_id'      => 'required',
            'phone'         => 'required',
            // 'document'      => 'required',
        ]);
        $renter = Renter::findOrFail($id);


        if ($request->hasFile('renter_picture')) {
            if (!empty($data->renter_picture)) {
                $oldImagePath = public_path($renter->renter_picture);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image
            $file = $request->file('renter_picture');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = '/upload_images/renter_picture/';
            $file->move(public_path($path), $filename);
            $renter->renter_picture = $path . $filename;
        }
        if ($request->hasFile('agreement_document')) {
            if (!empty($data->agreement_document)) {
                $oldImagePath = public_path($renter->agreement_document);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image
            $file = $request->file('agreement_document');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = '/upload_images/agreement_document/';
            $file->move(public_path($path), $filename);
            $renter->agreement_document = $path . $filename;
        }

        // if ($request->hasFile('agreement_document')) {
        //     $agreement_document =  'agreement_document.' . $request->agreement_document->extension();
        //     $request->agreement_document->move(public_path('upload_images/agreement_document'), $agreement_document);
        //     $renter->agreement_document = $agreement_document;
        //     // dd($renter);
        // } elseif ($request->has('remove_image')) {
        //     $renter->agreement_document = null;
        // }
        // if ($request->hasFile('renter_picture')) {
        //     $renter_picture =  'renter_picture.' . $request->renter_picture->extension();
        //     $request->renter_picture->move(public_path('upload_images/renter_picture'), $renter_picture);
        //     $renter->renter_picture = $renter_picture;
        // } elseif ($request->has('remove_image')) {
        //     $renter->renter_picture = null;
        // }


        if ($request->hasFile('trade_license')) {
            $trade_license =  'trade_license.' . $request->trade_license->extension();
            $request->trade_license->move(public_path('upload_images/trade_license'), $trade_license);
            $renter->trade_license = $trade_license;
            // dd($renter);
        } elseif ($request->has('remove_image')) {
            $renter->trade_license = null;
        }


        if ($request->hasFile('nid')) {
            if (!empty($data->nid)) {
                $oldImagePath = public_path($renter->nid);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image
            $file = $request->file('nid');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = '/upload_images/nid_copy/';
            $file->move(public_path($path), $filename);
            $renter->nid = $path . $filename;
        }

        // if ($request->hasFile('nid')) {
        //     $nid =  'nid.' . $request->nid->extension();
        //     $request->nid->move(public_path('upload_images/nid_copy'), $nid);
        //     $renter->nid = $nid;
        //     // dd($renter);
        // } elseif ($request->has('remove_image')) {
        //     $renter->nid = null;
        // }

        $renter->nid_no           = $request->nid_no;
        $renter->renter_occupation = $request->renter_occupation;
        $renter->renter_work_place = $request->renter_work_place;
        $renter->emergency_phone = $request->emergency_phone;
        $renter->name             = $request->name;
        $renter->property_id      = $request->property_id;
        $renter->unit_id          = $request->unit_id;
        $renter->floor_id         = $request->floor_id;
        $renter->father_name      = $request->father_name;
        $renter->mother_name      = $request->mother_name;
        $renter->business_address = $request->business_address;
        $renter->business_category = $request->business_category;
        $renter->present_address  = $request->present_address;
        $renter->permanent_address = $request->permanent_address;
        $renter->agreement_period = $request->agreement_period;
        $renter->rent_start_date = $request->rent_start_date;
        $renter->rent_end_date = $request->rent_end_date;
        $renter->advance = $request->advance;
        $renter->advance_left = $request->advance;
        $renter->agreement_end_notice = $request->agreement_end_notice;
        $renter->starting_month = $request->starting_month;
        $renter->phone            = $request->phone;
        $renter->email            = $request->email;
        $renter->rent_duration    = $request->rent_duration;
        $renter->company_id       = Session::get('company_id');
        $renter->updated_by       = auth()->user()->id;
        $renter->update();
        // dd($renter);


        Unit::where('id', $renter->unit_id)
            ->where('company_id', Session::get('company_id'))
            ->update([
                'renter_id' => $renter->id,
                'current_status' => 2
            ]);
        $renterAddress = RenterAddress::where('renter_id', $id)->first();
        if ($renterAddress) {
            $renterAddress->village = $request->village;
            $renterAddress->ward = $request->ward;
            $renterAddress->union_or_city_corporation = $request->union_or_city_corporation;
            $renterAddress->police_station = $request->police_station;
            $renterAddress->post_office = $request->post_office;
            $renterAddress->district = $request->district;
            $renterAddress->update();
        } else {
            RenterAddress::create([
                'village' => $request->village,
                'ward' => $request->ward,
                'union_or_city_corporation' => $request->union_or_city_corporation,
                'police_station' => $request->police_station,
                'post_office' => $request->post_office,
                'district' => $request->district,
            ]);
        }

        RenterOtherDetails::where('renter_id', $id)->delete();
        foreach ($request->other_name as $index => $name) {
            // Create a new record for each entry
            DB::table('renter_other_details')->insert([
                'name' => $name,
                'relation' => $request->relation[$index],
                'date_of_birth' => $request->date_of_birth[$index],
                'renter_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // $msg = "Renter Updated.";
        // $request->session()->flash('message', $msg);

        return redirect()->route('renter_list')->with('modal_message', 'Renter updated!');
    }

    public function rent_payment(Request $request)
    {
        $data['main_menu'] = 'voucher';
        $data['child_menu'] = 'rent-payment';
        $data['fund_data']  = Fund::where(['status' => 1])->get();
        $data['banks']      = Bank::get();
        $data['accounts']  = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['meters'] = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']  = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $bill_data = null;

        $barcode = $request->barcode;



        if ($barcode) {

            $findRenter = RentalBill::where('invoice_no', $barcode)->first();
            if ($findRenter) {

                $request->merge([
                    'renter_id' => $findRenter->renter_id,
                    'property_id' => $findRenter->property_id,
                    'floor_id' => $findRenter->floor_id,
                    'unit_id' => $findRenter->unit_id
                ]);
            } else {
                $renter_id = null;
                $property_id = null;
                $floor_id = null;
                $unit_id = null;
            }
        }


        if ($request->renter_id) {

            $bill_data        = RentalBill::where('renter_id', $request->renter_id)->where('due_amount', '>', 0)->with('company', 'renter', 'unit', 'unit.meter')->orderBy('month', 'asc')->where(['company_id' => Session::get('company_id')]);

            $where = array();
            if ($request->renter_id) {
                $where['renter_id'] = $request->renter_id;
                $bill_data = $bill_data->where('renter_id', '=', $request->renter_id);
            }

            $bill_data = $bill_data->orderBy('id', 'desc')->paginate(20);
            $bill_data->appends($where);
        }

        $data['bill_data'] = $bill_data;


        return view('rental_management.rental_bill.rental_bill_payment', $data);
    }

    public function renter_status($id)
    {
        $renter = Renter::find($id);

        if ($renter->status == 1) {
            $renter->status = 0;

            Unit::where('id', $renter->unit_id)
                ->where('company_id', Session::get('company_id'))
                ->update([
                    'current_status' => 1
                ]);
        } else {
            $renter->status = 1;

            Unit::where('id', $renter->unit_id)
                ->where('company_id', Session::get('company_id'))
                ->update([
                    'current_status' => 2
                ]);
        }

        $renter->save();
        return redirect()->route('renter_list')->with('modal_message', 'Renter Status Updated Successfully');
    }



    ////Rental Bill Generate
    public function rental_bill_index(Request $request)
    {


        $type = $request->type;
        $status = $request->status;
        $data['main_menu'] = 'reports';
        $data['child_menu'] = 'rental-bill-list';
        $data['fund_data']  = Fund::where(['status' => 1])->get();
        $data['banks']      = Bank::get();
        $data['accounts']  = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['companies'] = Company::where('status', 1)->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['meters'] = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']  = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renters']  = Renter::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renterPayment'] = RentalPayment::all();
        $data['renterPaymentDetails'] = RentalPaymentDetails::with('rentalPayment')->get();


        $barcode = $request->barcode;



        if ($barcode) {

            $findRenter = RentalBill::where('invoice_no', $barcode)->first();
            if ($findRenter) {

                $request->merge([
                    'filter_renter_id' => $findRenter->renter_id,
                    'month' => $findRenter->month,
                    'property_id' => $findRenter->property_id,
                    'floor_id' => $findRenter->floor_id,
                    'month' => $findRenter->month
                ]);
            } else {
                $request->merge([
                    'filter_renter_id' => null,
                    'property_id' => null,
                    'floor_id' => null,
                    'unit_id' => null,
                    'month' => null
                ]);
            }
        }
        $bill_data        = RentalBill::with('company', 'renter', 'unit', 'unit.meter')->where('company_id', Session::get('company_id'));

        $where = array();

        if ($request->has('type') && in_array($type, ['Monthly Rent', 'Electricity Bill'])) {
            $bill_data = $bill_data->where('type', '=', $type);
        }


        // if ($request->property_id) {
        //     $bill_data   = $bill_data->where('property_id', '=', $request->property_id);
        // }



        if ($request->filter_renter_id) {
            $where['filter_renter_id'] = $request->filter_renter_id;
            $bill_data = $bill_data->where('renter_id', '=', $request->filter_renter_id);
        }
        if ($request->unit_id) {
            $where['unit_id'] = $request->unit_id;
            $bill_data = $bill_data->where('unit_id', '=', $request->unit_id);
        }
        if ($request->has('status') && in_array($status, [1, 2, 3])) {
            $where['status'] = $status;
            $bill_data = $bill_data->where('status', '=', $status);
        }
        if ($request->start_date) {
            $where['start_date'] = $request->start_date;
            $bill_data = $bill_data->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $where['end_date'] = $request->end_date;
            $bill_data = $bill_data->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->month) {
            $where['month'] = $request->month;
            $bill_data = $bill_data->where('month', '=', $request->month);
        }
        if ($request->property_id) {
            $where['property_id'] = $request->property_id;
            $bill_data = $bill_data->where('property_id', '=', $request->property_id);
        }

        // if ($request->property_id !== null) {

        //     $bill_data = $bill_data->whereHas('unit', function ($query) use ($request) {
        //         $query->where('property_id', $request->property_id);
        //     });
        // }
        // if ($request->property_id) {
        //     $bill_data = $bill_data->whereHas('unit', function ($query) use ($request) {
        //         $query->where('property_id', $request->property_id);
        //     });
        // }
        if ($request->floor_id) {
            $bill_data = $bill_data->whereHas('unit', function ($query) use ($request) {
                $query->where('floor_id', $request->floor_id);
            });
        }
        $all_bill_data = $bill_data->get();
        $totalAmount = 0;

        foreach ($all_bill_data as $item) {
            // Get the relevant rental payment details as a collection
            $renterPaymentDetails = RentalPaymentDetails::where('bill_id', $item->id)->get();

            // Filter the collection based on the payment status being 1
            $filteredDetails = $renterPaymentDetails->filter(function ($detail) {
                return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
            });

            // Calculate the advance deduction amount and payment amount for the filtered details
            $advanceDeductionAmount = $filteredDetails->sum('advance_deduction');
            $paymentAmount = $filteredDetails->sum('paid_amount');

            // Add to the total amount
            $totalAmount += ($advanceDeductionAmount + $paymentAmount);
        }

        $bill_data = $bill_data->orderBy('id', 'desc')->paginate(20);
        $bill_data->appends($where);

        $data['bill_data'] = $bill_data;
        $data['all_bill_data'] = $all_bill_data;
        $data['totalAmount'] = $totalAmount;
        // dd($data['bill_data']);

        return view('rental_management.rental_bill.bill_list', $data);
    }

    public function rent_payment_details(Request $request)
    {

        $type = $request->type;
        $status = $request->status;
        $data['main_menu'] = 'reports';
        $data['child_menu'] = 'rental-payment-details';
        $data['fund_data']  = Fund::where(['status' => 1])->get();
        $data['banks']       = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['companies'] = Company::where('status', 1)->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['meters'] = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']  = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renters']  = Renter::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['renterPayment'] = RentalPayment::all();
        $data['renterPaymentDetails'] = RentalPaymentDetails::with('rentalPayment')->get();
        $payment_data        = RentalPayment::with('unit', 'details', 'details.bill', 'unit.property', 'renter', 'unit.floor', 'fund', 'bank', 'account')->where(['company_id' => Session::get('company_id')]);
        $where = array();

        if ($request->property_id !== null) {
            $payment_data = $payment_data->whereHas('unit', function ($query) use ($request) {
                $query->where('property_id', $request->property_id);
            });
        }
        if ($request->floor_id !== null) {
            $payment_data = $payment_data->whereHas('unit', function ($query) use ($request) {
                $query->where('floor_id', $request->floor_id);
            });
        }
        if ($request->unit_id) {
            $payment_data = $payment_data->where('unit_id', '=', $request->unit_id);
        }
        if ($request->renter_id !== null) {
            $where['renter_id'] = $request->renter_id;
            $payment_data = $payment_data->where('renter_id', '=', $request->renter_id);
        }

        if ($request->status !== null) {
            // dd($request->status);
            if ($request->has('status') && in_array($status, [2, 1, 3])) {
                $payment_data = $payment_data->where('payment_status', '=', $status);
            }
        }



        if ($request->start_date !== null) {
            $where['start_date'] = $request->start_date;
            $payment_data = $payment_data->whereDate('date', '>=', $request->start_date);
        }

        if ($request->end_date !== null) {
            $where['end_date'] = $request->end_date;
            $payment_data = $payment_data->whereDate('date', '<=', $request->end_date);
        }
        $payment_data = $payment_data->orderBy('id', 'desc')->paginate(20);

        $payment_data->appends($where);
        $data['payment_data'] = $payment_data;
        $data['renterPaymentDetails'] = RentalPaymentDetails::with('rentalPayment')->get();


        return view('rental_management.payment.payment_details', $data);
    }


    public function rent_payment_cancel($id)
    {

        $paymentInfo = RentalPayment::with('details')->find($id);



        foreach ($paymentInfo->details as $billId => $paymentData) {


            $bill = RentalBill::find($paymentData['bill_id']);


            if ($bill) {


                $bill->due_amount += $paymentData['paid_amount'];
                $bill->due_amount += $paymentData['advance_deduction'];


                // Update bill status
                if ($bill->due_amount == 0) {
                    $bill->status = 2; // Fully paid
                } elseif ($bill->due_amount > 0 && $bill->due_amount < $bill->total_amount) {
                    $bill->status = 3; // Partially paid
                } else {
                    $bill->status = 1; // Unpaid
                }

                $bill->save();
            }
        }

        $paymentInfo->payment_status = 3;
        $paymentInfo->save();

        return redirect()->back()->with('modal_message', 'Paymet status updated');
    }




    public function rental_bill_generate()
    {
        $data['main_menu'] = 'accounts';
        $data['child_menu'] = 'rental-bill-generate';
        $data['companies'] = Company::where('status', 1)->get();
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['meters'] = Meter::with('unit')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $data['units']  = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();

        return view('rental_management.rental_bill.other_bill', $data);
    }


    // public function generateOtherBill(Request $request)
    // {
    //     $renter = [];
    //     $main_menu = 'voucher';
    //     $child_menu = 'rental-bill-generate';
    //     $properties = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
    //     $units = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
    //     $floors = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
    //     $billType = $request->input('type');
    //     $month = $request->input('month');
    //     $property_id = $request->input('property_id');
    //     $floor_id = $request->input('floor_id');
    //     $unit_id = $request->input('unit_id');
    //     $billType = $request->input('bill_type');
    //     $bill_category = $request->input('bill_category');
    //     $gas_bill_type = $request->input('gas_bill_type');
    //     if ($floor_id &&  $unit_id) {

    //         $renter = Renter::with([
    //             'property',
    //             'unit',
    //             'floor',
    //             'bill' => function ($query) use ($month) {
    //                 $query->where('month', $month);
    //             }
    //         ])
    //             ->where('property_id', $property_id)
    //             ->where('floor_id', $floor_id)
    //             ->where('unit_id', $unit_id)
    //             ->where('status', 1)
    //             ->where('company_id', Session::get('company_id'))
    //             ->get();
    //     } else if ($floor_id) {
    //         $renter =  Renter::with([
    //             'property',
    //             'unit',
    //             'floor',
    //             'bill' => function ($query) use ($month) {
    //                 $query->where('month', $month);
    //             }
    //         ])
    //             ->where('property_id', $property_id)
    //             ->where('floor_id', $floor_id)
    //             ->where('status', 1)

    //             ->where('company_id', Session::get('company_id'))
    //             ->get();
    //     } else if ($property_id == 'all') {
    //         $renter =  Renter::with([
    //             'property',
    //             'unit',
    //             'floor',
    //             'bill' => function ($query) use ($month) {
    //                 $query->where('month', $month);
    //             }
    //         ])
    //             ->where('status', 1)

    //             ->where('company_id', Session::get('company_id'))
    //             ->get();
    //     } else {
    //         $renter =  Renter::with([
    //             'property',
    //             'unit',
    //             'floor',
    //             'bill' => function ($query) use ($month) {
    //                 $query->where('month', $month);
    //             }
    //         ])
    //             ->where('property_id', $property_id)
    //             ->where('status', 1)

    //             ->where('company_id', Session::get('company_id'))
    //             ->get();
    //     }


    //     if (!$renter) {
    //         $msg = "Something is missing. Please check your Renter data.";
    //         return redirect()->back()->with('warning', $msg);
    //     }
    //     return view('rental_management.rental_bill.other_bill', compact('main_menu', 'child_menu', 'month', 'renter', 'floors', 'properties', 'units', 'billType'));
    // }

    public function generateOtherBill(Request $request)
    {
        $renter = [];
        $main_menu = 'voucher';
        $child_menu = 'rental-bill-generate';
        $properties = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $units = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $floors = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $billType = $request->input('type');
        $month = $request->input('month');
        $property_id = $request->input('property_id');
        $floor_id = $request->input('floor_id');
        $unit_id = $request->input('unit_id');
        $billType = $request->input('bill_type');
        $bill_category = $request->input('bill_category');
        $gas_bill_type = $request->input('gas_bill_type');

        $with = [
            'property',
            'unit',
            'floor',
            'bill' => function ($query) use ($month) {
                $query->where('month', $month);
            },
            // current month-er age-r shob bill, latest-first order-e
            'previousBills' => function ($query) use ($month) {
                $query->where('month', '<', $month)
                    ->orderByDesc('month');
            },
        ];

        if ($floor_id && $unit_id) {
            $renter = Renter::with($with)
                ->where('property_id', $property_id)
                ->where('floor_id', $floor_id)
                ->where('unit_id', $unit_id)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))
                ->get();
        } else if ($floor_id) {
            $renter = Renter::with($with)
                ->where('property_id', $property_id)
                ->where('floor_id', $floor_id)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))
                ->get();
        } else if ($property_id == 'all') {
            $renter = Renter::with($with)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))
                ->get();
        } else {
            $renter = Renter::with($with)
                ->where('property_id', $property_id)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))
                ->get();
        }

        if (!$renter) {
            $msg = "Something is missing. Please check your Renter data.";
            return redirect()->back()->with('warning', $msg);
        }

        // ---- Prottek renter-er jonno sobcheye kachakachi (nearest) previous bill ber kora ----
        foreach ($renter as $r) {
            $r->previous_bill = $r->previousBills->first(); // null jodi kono bill na thake
        }

        return view('rental_management.rental_bill.other_bill', compact('main_menu', 'child_menu', 'month', 'renter', 'floors', 'properties', 'units', 'billType'));
    }

    public function bill_edit(Request $request, $id)
    {
        $main_menu = 'voucher';
        $child_menu = 'rental-bill-generate';
        $bill = RentalBill::find($id);
        $properties = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $floors = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $units = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $billType = $request->input('type');
        $month = $bill->month;
        $property_id = $bill->property_id;
        $floor_id = $bill->floor_id;
        $unit_id = $bill->unit_id;
        $renter = Renter::with([
            'property',
            'unit',
            'floor',
            'bill' => function ($query) use ($month) {
                $query->where('month', $month);
            }
        ])
            ->where('property_id', $property_id)
            ->where('floor_id', $floor_id)
            ->where('unit_id', $unit_id)
            ->where('status', 1)
            ->where('company_id', Session::get('company_id'))
            ->get();

        if (!$renter) {
            $msg = "Something is missing. Please check your Renter data.";
            return redirect()->back()->with('warning', $msg);
        }
        return view('rental_management.rental_bill.other_bill', compact('main_menu', 'child_menu', 'month', 'renter', 'floors', 'properties', 'units', 'billType', 'bill'));
    }


    public function generateRentalBill(Request $request)
    {
        $renter = [];
        $main_menu = 'rental-bill-generate';
        $child_menu = 'rental-bill-generate';

        $properties = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $units = Unit::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $floors = Floor::with('property', 'company')->where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $billType = $request->input('type');
        $month = $request->input('month');
        $property_id = $request->input('property_id');
        $floor_id = $request->input('floor_id');
        $unit_id = $request->input('unit_id');
        if ($floor_id &&  $unit_id) {
            $renter =  Renter::with([
                'property',
                'unit',
                'floor',
                'bill' => function ($query) use ($month) {
                    // Filter the bill based on the month
                    $query->where('month', $month);
                }
            ])
                ->where('property_id', $property_id)
                ->where('floor_id', $floor_id)
                ->where('unit_id', $unit_id)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))

                ->get();
        } else if ($floor_id) {
            $renter =  Renter::with([
                'property',
                'unit',
                'floor',
                'bill' => function ($query) use ($month) {
                    // Filter the bill based on the month
                    $query->where('month', $month);
                }
            ])
                ->where('property_id', $property_id)
                ->where('floor_id', $floor_id)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))

                ->get();
        } else if ($property_id == 'all') {
            $renter =  Renter::with([
                'property',
                'unit',
                'floor',
                'bill' => function ($query) use ($month) {
                    // Filter the bill based on the month
                    $query->where('month', $month);
                }
            ])
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))

                ->get();
        } else {
            $renter =  Renter::with([
                'property',
                'unit',
                'floor',
                'bill' => function ($query) use ($month) {
                    // Filter the bill based on the month
                    $query->where('month', $month);
                }
            ])
                ->where('property_id', $property_id)
                ->where('status', 1)
                ->where('company_id', Session::get('company_id'))

                ->get();
        }


        if (!$renter) {
            $msg = "Something is missing. Please check your Renter data.";
            return redirect()->back()->with('modal_message', $msg);
        }

        return view('rental_management.rental_bill.generate_bill', compact('floor_id', 'property_id', 'unit_id', 'main_menu', 'child_menu', 'month', 'renter', 'floors', 'properties', 'units', 'billType'));
    }

    public function printRentalInvoice($id)
    {
        try {
            $model      = RentalBill::with('property', 'floor', 'unit')->where('id', $id)->first();
            $previousDue = RentalBill::where('renter_id', $model->renter_id)
                ->where('month', '<', $model->month) // Ensure it's from a previous month
                ->orderBy('month', 'desc') // Get the latest previous month
                ->get();


            return view('rental_management.rental_bill.rental_invoice_print', compact('model', 'previousDue'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }



    public function other_bill_store(Request $request)
    {
        foreach ($request->renter_id as $key => $renter_id) {
            // find renter
            $findRenter = Renter::find($renter_id);

            // create invoice no

            $lastInvoice = RentalBill::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
            $currentDateTime = now();
            $invoice_no =  $currentDateTime->format('ymdHis') . ($lastInvoiceNo + 1);

            // end  create invoice no


            // find bill exist or not
            $existingBill = RentalBill::where('property_id', $request->property_id[$key])
                ->where('renter_id', $renter_id)
                ->where('month', $request->month[$key])
                ->first();


            if ($existingBill) {
                // Calculate total rent amount
                $newTotalAmount = $existingBill->total_amount - $existingBill->rent_amount - $existingBill->electricity_bill - $existingBill->gas_bill - $existingBill->garbage_bill - $existingBill->security_bill - $existingBill->service_charge - $existingBill->water_bill + $request->rent_amount[$key] + $request->total_ele_bill_amount[$key] + $request->total_gas_bill_amount[$key] + $request->garbage_bill[$key] + $request->security_bill[$key] + $request->service_charge[$key] + $request->water_bill[$key]; // Add rent_amount to the existing total_amount
                $newDueAmount = $existingBill->due_amount - $existingBill->rent_amount -  $existingBill->electricity_bill - $existingBill->gas_bill - $existingBill->garbage_bill - $existingBill->security_bill - $existingBill->service_charge - $existingBill->water_bill + $request->rent_amount[$key] + $request->total_ele_bill_amount[$key] + $request->total_gas_bill_amount[$key] + $request->garbage_bill[$key] + $request->security_bill[$key] + $request->service_charge[$key] + $request->water_bill[$key];
                // the existing data update
                $existingBill->update([
                    'invoice_no' => $invoice_no,
                    'bill_date' => $request->bill_date[$key]  ?? null,
                    'rent_amount' => $request->rent_amount[$key] ?? null,
                    'garbage_bill' => $request->garbage_bill[$key] ?? null,
                    'security_bill' => $request->security_bill[$key] ?? null,
                    'service_charge' => $request->service_charge[$key] ?? null,
                    'water_bill' => $request->water_bill[$key] ?? null,
                    'gas_bill' => $request->total_gas_bill_amount[$key] ?? null,
                    'gas_current_reading' => $request->gas_current_reading[$key] ?? null,
                    'gas_last_reading' => $request->gas_last_reading[$key] ?? null,
                    'gas_current_reading_date' => $request->gas_current_reading_date[$key] ?? null,
                    'gas_last_reading_date' => $request->gas_last_reading_date[$key] ?? null,
                    'electricity_bill' => $request->total_ele_bill_amount[$key] ?? null,
                    'total_amount' => $newTotalAmount,
                    'due_amount' => $newDueAmount,
                    'last_reading_date' => $request->last_reading_date[$key] ?? null,
                    'last_reading' => $request->last_reading[$key] ?? null,
                    'current_reading_date' => $request->current_reading_date[$key] ?? null,
                    'current_reading' => $request->current_reading[$key] ?? null,
                    'status' => 1,

                ]);
            } else {
                // $newTotalAmount = $request->rent_amount[$key] + $request->total_ele_bill_amount[$key] + $request->total_gas_bill_amount[$key] + $request->garbage_bill[$key] + $request->security_bill[$key] + $request->service_charge[$key] + $request->water_bill[$key];
                $newTotalAmount =
                    ($request->rent_amount[$key] ?? 0) +
                    ($request->total_ele_bill_amount[$key] ?? 0) +
                    ($request->total_gas_bill_amount[$key] ?? 0) +
                    ($request->garbage_bill[$key] ?? 0) +
                    ($request->security_bill[$key] ?? 0) +
                    ($request->service_charge[$key] ?? 0) +
                    ($request->water_bill[$key] ?? 0);
                // If not found, create a new rental bill record
                RentalBill::create([
                    'invoice_no' => $invoice_no,
                    'bill_date' => $request->bill_date[$key] ?? null,
                    'rent_amount' => $request->rent_amount[$key] ?? null,
                    'property_id' => $request->property_id[$key] ?? null,
                    'floor_id' => $request->floor_id[$key] ?? null,
                    'unit_id' => $request->unit_id[$key] ?? null,
                    'renter_id' => $renter_id,
                    'month' => $request->month[$key] ?? null,
                    'total_amount' =>  $newTotalAmount,
                    'due_amount' =>  $newTotalAmount,
                    'electricity_bill' => $request->total_ele_bill_amount[$key] ?? null,
                    'last_reading_date' => $request->last_reading_date[$key] ?? null,
                    'last_reading' => $request->last_reading[$key] ?? null,
                    'current_reading_date' => $request->current_reading_date[$key] ?? null,
                    'current_reading' => $request->current_reading[$key] ?? null,
                    'gas_current_reading' => $request->gas_current_reading[$key] ?? null,
                    'gas_last_reading' => $request->gas_last_reading[$key] ?? null,
                    'gas_current_reading_date' => $request->gas_current_reading_date[$key] ?? null,
                    'gas_last_reading_date' => $request->gas_last_reading_date[$key] ?? null,
                    'gas_bill' => $request->total_gas_bill_amount[$key] ?? null,
                    'garbage_bill' => $request->garbage_bill[$key] ?? null,
                    'security_bill' => $request->security_bill[$key] ?? null,
                    'service_charge' => $request->service_charge[$key] ?? null,
                    'water_bill' => $request->water_bill[$key] ?? null,
                    'company_id' => Session::get('company_id'),
                    'created_by' => auth()->user()->id,
                    'status' => 1,
                ]);
            }
            $message = now()->format('d.m.Y') . "\n";
            $message .= "Dear {$findRenter->name},\n";
            $message .= DateTime::createFromFormat('Y-m', $request->month[$key])->format('F Y') . " your total Rent is," . $newTotalAmount . "Tk . Pls pay ASAP.\n";
            $message .= "{$findRenter->property->name}, {$findRenter->floor->floor_name}, {$findRenter->unit->unit_name}.\n";

            $message .= "Thanking,\n";
            $message .= "{$findRenter->property->name}";


            // 01.04.2025
            // Dear Mr. Raton
            // March 2025 your total Rent is 5000Tk.Pls pay ASAP.
            // Thanking

            $message = DateTime::createFromFormat('Y-m', $request->month[$key])->format('F Y') . ' মাসের ভাড়া বিল তৈরি হয়েছে। মোট পরিমাণ ' . $newTotalAmount . ' টাকা। দয়া করে বিল পরিশোধ করুন।';
            send_bl_sms($findRenter->phone, $message);
        }


        return redirect()->route('rental_bill_generate')->with('modal_message', 'Bill Inserted!');
    }

    public function rental_bill_store(Request $request)
    {
        // $validatedData = $request->validate([
        //     'rent_amount.*' => 'required|numeric|min:0',
        //     'bill_date.*' => 'required|date',

        //     'note.*' => 'nullable|string|max:255',
        // ], [
        //     'rent_amount.*.required' => 'Rent amount is required for all renters.',
        //     'bill_date.*.required' => 'Bill date is required for all renters.',

        //     'due_date.*.after_or_equal' => 'Due date must be on or after the bill date.',
        // ]);
        foreach ($request->renter_id as $key => $renter_id) {

            $lastInvoice = RentalBill::latest()->first();
            $lastInvoiceNo = ($lastInvoice) ? $lastInvoice->id : 0;
            $invoice_no = "RINV-0" . ($lastInvoiceNo + 1);
            $existingBill = RentalBill::where('property_id', $request->property_id[$key])
                ->where('floor_id', $request->floor_id[$key])
                ->where('unit_id', $request->unit_id[$key])
                ->where('renter_id', $renter_id)
                ->where('month', $request->month[$key])
                ->first();


            if ($existingBill) {
                $newTotalAmount = $existingBill->total_amount - $existingBill->rent_amount + $request->rent_amount[$key]; // Add rent_amount to the existing total_amount
                $newDueAmount = $existingBill->due_amount +  -$existingBill->rent_amount + $request->rent_amount[$key]; // Add rent_amount to the existing total_amount
                $existingBill->update([
                    'rent_amount' => $request->rent_amount[$key],
                    'total_amount' => $newTotalAmount,
                    'due_amount' => $newDueAmount,
                    'bill_date' => $request->bill_date[$key],

                    'note' => $request->note[$key],
                    'invoice_no' => $invoice_no,
                    'status' => 1,
                ]);
            } else {
                // If not found, create a new rental bill record
                RentalBill::create([
                    'property_id' => $request->property_id[$key],
                    'floor_id' => $request->floor_id[$key],
                    'unit_id' => $request->unit_id[$key],
                    'renter_id' => $renter_id,
                    'month' => $request->month[$key],
                    'rent_amount' => $request->rent_amount[$key],
                    'total_amount' => $request->rent_amount[$key], // Initialize total_amount with the rent_amount if it's a new record
                    'due_amount' => $request->rent_amount[$key], // Initialize total_amount with the rent_amount if it's a new record
                    'bill_date' => $request->bill_date[$key],
                    'note' => $request->note[$key],
                    'invoice_no' => $invoice_no,
                    'company_id' => Session::get('company_id'),
                    'created_by' => auth()->user()->id,
                    'status' => 1,
                ]);
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'Rental Bill Inserted!',
        ]);
        return redirect()->route('rental_bill_generate')->with('modal_message', 'Rental Bill Inserted!');
    }




    public function rental_print(Request $request)
    {
        try {
            $data['title'] = 'Bill List || ' . Session::get('company_name');
            $bill_data = RentalBill::where(['company_id' => Session::get('company_id')])->with('company');
            $data['renterPaymentDetails'] = RentalPaymentDetails::with('rentalPayment')->get();
            $where = array();
            $type = $request->type;
            $status = $request->status;

            if ($request->property_id) {
                $where['property_id'] = $request->property_id;
                $bill_data->where('property_id', '=', $request->property_id);
            }
            if ($request->unit_id) {
                $where['unit_id'] = $request->unit_id;
                $bill_data->where('unit_id', '=', $request->unit_id);
            }
            if ($request->floor_id) {
                $where['floor_id'] = $request->floor_id;
                $bill_data->where('floor_id', '=', $request->floor_id);
            }
            if ($request->renter_id) {
                $where['renter_id'] = $request->renter_id;
                $bill_data->where('renter_id', '=', $request->renter_id);
            }
            if ($request->has('status') && in_array($status, [1, 2, 3])) {
                $bill_data = $bill_data->where('status', '=', $status);
            }
            if ($request->has('type') && in_array($type, ['Monthly Rent', 'Electricity Bill'])) {
                $bill_data = $bill_data->where('type', '=', $type);
            }
            if ($request->start_date) {
                $where['start_date'] = $request->start_date;
                $bill_data->whereDate('bill_date', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $where['end_date'] = $request->end_date;
                $bill_data->whereDate('bill_date', '<=', $request->end_date);
            }
            if ($request->month) {
                $where['month'] = $request->month;
                $bill_data = $bill_data->where('month', '=', $request->month);
            }
            // Remove pagination and use get() to fetch all records
            $bill_data = $bill_data->get();  // This will fetch all the records matching the criteria
            $data['bill_data'] = $bill_data;
            $data['renterPayment'] = RentalPayment::all();

            return view('rental_management.rental_bill.print_bill_list', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function rental_payment_details_print(Request $request)
    {
        try {
            $data['title'] = 'Rental Payment List || ' . Session::get('company_name');
            $payment_data = RentalPayment::where(['company_id' => Session::get('company_id')])
                ->with('renter', 'unit', 'company', 'fund', 'bank', 'account');

            $where = array();
            $type = $request->type;
            $status = $request->status;

            if ($request->property_id !== null) {
                $payment_data = $payment_data->whereHas('unit', function ($query) use ($request) {
                    $query->where('property_id', $request->property_id);
                });
            }

            if ($request->floor_id !== null) {
                $payment_data = $payment_data->whereHas('unit', function ($query) use ($request) {
                    $query->where('floor_id', $request->floor_id);
                });
            }

            if ($request->renter_id !== null) {
                $where['renter_id'] = $request->renter_id;
                $payment_data = $payment_data->where('renter_id', '=', $request->renter_id);
            }

            if ($request->status !== null) {
                if ($request->has('status') && in_array($status, [0, 1, 3])) {
                    $payment_data = $payment_data->where('payment_status', '=', $status);
                }
            }

            if ($request->start_date !== null) {
                $where['start_date'] = $request->start_date;
                $payment_data = $payment_data->whereDate('date', '>=', $request->start_date);
            }

            if ($request->end_date !== null) {
                $where['end_date'] = $request->end_date;
                $payment_data = $payment_data->whereDate('date', '<=', $request->end_date);
            }

            // Fetch all data without pagination
            $payment_data = $payment_data->get();
            $data['payment_data'] = $payment_data;
            $data['renterPayment'] = RentalPayment::all();

            return view('rental_management.payment.print_payment_details', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    ////Rental Payment
    public function save_bill_payment(Request $request)
    {
        // return $request->all();

        // $request->validate([
        //     'name'          => 'required',
        //     'property_id'   => 'required',
        //     'unit_id'       => 'required',
        //     'floor_id'      => 'required',
        //     'phone'         => 'required',
        //     'email'         => 'required',
        //     'document'      => 'required',
        // ]);

        $detuctionAmount = 0;
        if ($request->advance_deduction !== null) {
            $renter = Renter::find($request->renter_id);
            if ($renter->advance_left < $request->advance_deduction) {
                return redirect('rental-bill-list')->with('modal_message', 'Advance Deduction Amount is greater than the available advance amount!');
            }
            if (auth()->user()->role == 'SuperAdmin') {
                $renter->advance_left -= $request->advance_deduction;
                $renter->update();
            }

            $detuctionAmount = $request->advance_deduction;
        }


        $model = new RentalPayment();
        if (auth()->user()->role == 'SuperAdmin') {
            $model->payment_status = 1;
        } else {
            $model->payment_status = 2;
        }
        $model->advance_deduction = $detuctionAmount;
        $model->renter_id         = $request->renter_id;
        $model->fund_id           = $request->fund_id;
        $model->payment_type      = $request->payment_type;
        $model->bank_id           = $request->bank_id;
        $model->account_id        = $request->account_id;
        $model->cheque_no         = $request->cheque_no;
        $model->cheque_issue_date = $request->cheque_issue_date;
        if ($request->attachment != null) {
            $newImageName = time() . '_income.' . $request->attachment->extension();
            $request->attachment->move(public_path('attachment'), $newImageName);
            $model->attachment = $newImageName;
        }
        $model->bill_id          = $request->bill_id;
        $model->unit_id          = $request->unit_id;
        $model->date             = $request->date;
        $model->amount           = $request->amount;
        $model->month            = $request->month;
        $model->company_id       = Session::get('company_id');
        $model->created_by       = auth()->user()->id;
        $model->save();

        if (auth()->user()->role == 'SuperAdmin') {

            $income_id = $model->id;

            $fund_log = new FundLog();
            $fund_log->company_id = session()->get('company_id');
            $fund_log->fund_id = $request->fund_id;
            $fund_log->type = '1';
            $fund_log->amount = $request->amount;
            $fund_log->transection_type = 'income';
            $fund_log->transection_id = $income_id;
            $fund_log->transection_date = $request->date;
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
            $bill = RentalBill::find($model->bill_id);

            if ($bill) {
                $totalPaid = RentalPayment::where('bill_id', $model->bill_id)->where('payment_status', 1)->sum('amount');
                $totalAdvanceDetuction = RentalPayment::where('bill_id', $model->bill_id)->where('payment_status', 1)->sum('advance_deduction');
                $bill->due_amount = $bill->total_amount - $totalPaid - $totalAdvanceDetuction;


                if ($bill->due_amount == 0) {
                    $bill->status = 2;
                } elseif ($bill->due_amount > 0 && $bill->due_amount < $bill->total_amount) {
                    $bill->status = 3;
                } else {
                    $bill->status = 1;
                }

                $bill->save();
            }
        }


        return redirect('rental-bill-list')->with('modal_message', 'Payment Made!');
    }


    ///Concat
    public function getFloorsByProperty($propertyId)
    {
        $floors = Floor::where('property_id', $propertyId)->where('status', 1)->get();
        // dd($floors);

        return response()->json(['floors' => $floors]);
    }

    public function getUnitsByFloor($floorId, $propertyId)
    {

        $rentedUnits = Renter::where('property_id', $propertyId)
            ->where('status', 1)
            ->where('floor_id', $floorId)
            ->pluck('unit_id');
        // dd($rentedUnits);

        $units = Unit::where('floor_id', $floorId)
            ->where('status', 1)
            ->whereNotIn('id', $rentedUnits)
            ->get();

        return response()->json(['units' => $units]);
    }
    public function getUnitsByFloorInactiveRenter($floorId, $propertyId)
    {


        $units = Unit::where('floor_id', $floorId)
            ->get();

        return response()->json(['units' => $units]);
    }
    public function getUnitsByFloorEdit($floorId, $propertyId, $renterId)
    {
        $findRenterData = Renter::find($renterId);
        $rentedUnits = Renter::where('property_id', $propertyId)
            ->where('status', 1)
            ->where('floor_id', $floorId)
            ->pluck('unit_id');

        $units = Unit::where('floor_id', $floorId)
            ->where('status', 1)
            ->where(function ($query) use ($findRenterData, $rentedUnits) {
                $query->whereNotIn('id', $rentedUnits)
                    ->orWhere('id', $findRenterData->unit_id);
            })
            ->get();

        return response()->json(['units' => $units]);
    }
    public function getUnit($floorId, $propertyId)
    {

        $units = Unit::where('floor_id', $floorId)
            ->where('status', 1)
            ->get();

        return response()->json(['units' => $units]);
    }
    public function getRenter($unitId, $floorId, $propertyId)
    {
        // dd($floorId);

        $getRenter = Renter::where('property_id', $propertyId)
            ->where('status', 1)
            ->where('floor_id', $floorId)
            ->where('unit_id', $unitId)
            ->get();




        return response()->json(['renter' => $getRenter]);
    }

    public function getUnitsFloorWise($floorId, $propertyId)
    {
        $units = Unit::where('floor_id', $floorId)
            ->where('property_id', $propertyId)
            ->where('status', 1)
            ->where('current_status', 2)
            ->get();

        return response()->json(['units' => $units]);
    }
}
