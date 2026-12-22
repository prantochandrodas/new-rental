<?php

namespace App\Http\Controllers;

use App\Models\AdvanceExpense;
use Carbon\Carbon;
use App\Models\Fund;
use App\Models\Income;
use App\Models\Expense;
use App\Models\FundCurrentBalance;
use App\Models\FundTransfer;
use App\Models\Purchase;
use App\Models\PettyCash;
use Illuminate\Http\Request;
use App\Models\BankAccount;
use App\Models\Company;
use App\Models\Payment;
use App\Models\LandPayment;
use App\Models\Property;
use App\Models\RentalBill;
use App\Models\RentalPayment;
use App\Models\Renter;
use App\Models\SalesMaster;
use App\Models\SalesPayment;
use Illuminate\Support\Facades\Session;
use App\Models\Cattel;
use App\Models\CattelPurchasePayment;
use App\Models\CattelSale;
use App\Models\CattelSalePayment;
use App\Models\PurchaseBillPayment;

class LedgerController extends Controller
{

    public function renterLedger(Request $request)
    {
        $renter_id                 = $request->renter_id;
        $start_date                 = $request->start_date;
        $end_date                   = $request->end_date;
        $rental_incomes             = '';
        $data['main_menu']          = 'reports';
        $data['child_menu']         = 'renter_ledger';
        $data['renters']          = Renter::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        $prev_balance = 0;


        if ($request->renter_id != null &&  $start_date != null && $end_date != null) {
            $rental_incomes          = RentalPayment::where('renter_id', $request->renter_id)->where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('payment', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->get();

            $rental_bill            = RentalBill::where('renter_id', $request->renter_id)->where('bill_date', '>=', $start_date)->where('bill_date', '<=', $end_date)->with('property', 'unit')->where('company_id', Session::get('company_id'))->get();
        } else {
            $rental_incomes   = null;
            $rental_bill      = null;
        }


        if ($request->renter_id != null) {
            $data['prev_rental_bill']         = RentalBill::where('renter_id', $request->renter_id)->where('bill_date', '<', $start_date)->with('property', 'unit')->where('company_id', Session::get('company_id'))->sum('total_amount');
            $data['renter_advance_amount'] = Renter::find($request->renter_id)->advance_left;
            $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('renter_id', $request->renter_id)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->sum('amount');
            $advance_amount      = Renter::find($request->renter_id)->advance;


            $data['prev_rental_deduction']      = RentalPayment::where('payment_status', 1)->where('renter_id', $request->renter_id)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->sum('advance_deduction');

            if ($data['prev_rental_bill']) {
                $prev_balance  += $data['prev_rental_bill'];
            }
            if ($data['prev_rental_incomes']) {
                $prev_balance  -= $data['prev_rental_incomes'];
                $prev_balance  -= $data['prev_rental_deduction'];
            }
        } else {
            $data['renter_advance_amount'] = 0;
            $advance_amount      = 0;
        }
        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();
        $data['prev_balance'] = $prev_balance;
        return view('account.ledger.renter_ledger', $data, compact('rental_incomes', 'advance_amount', 'renter_id', 'rental_bill',  'start_date', 'end_date'));
    }


    public function cow_farm_ledger()
    {

        if (Session::get('company_id') == 5) {
            $data['main_menu']          = 'reports';
        } else {
            $data['main_menu']          = 'milk_sales_report';
        }

        $data['child_menu']         = 'cow-farm-ledger';
        $data['fund_data']          = Fund::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;



        $data['prev_incomes']             = Income::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');


        $data['prev_expenses']            = Expense::with('category', 'head')->where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');


        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }
        if ($data['prev_sale_income']) {
            $prev_balance  += $data['prev_sale_income'];
        }

        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }


        // dd($prev_balance);
        $data['prev_balance'] = $prev_balance;


        $data['incomes']                = Income::with('category', 'head')->where(['payment_date' => date('Y-m-d'), 'status' => 1])->where('fund_id', 2)->where('company_id', Session::get('company_id'))->get();
        $data['FramCashSaleretail'] = SalesPayment::where('payment_date', date('Y-m-d'))
            ->where('status', 1)
            ->where('fund_id', 2)
            ->where('company_id', Session::get('company_id'))
            ->where('distributor_id', 1)

            ->get();
        $data['FarmCashSaleBulk'] = SalesPayment::where('payment_date', date('Y-m-d'))
            ->where('status', 1)
            ->where('fund_id', 2)
            ->where('company_id', Session::get('company_id'))
            ->where('distributor_id', 2)

            ->get();
        $data['ShopCashSale'] = SalesPayment::where('payment_date', date('Y-m-d'))
            ->where('status', 1)
            ->where('fund_id', 2)
            ->where('company_id', Session::get('company_id'))
            ->where('distributor_id', 3)

            ->get();
        $data['CreditSaleShop'] = SalesPayment::where('payment_date', date('Y-m-d'))
            ->where('status', 1)
            ->where('fund_id', 2)
            ->where('company_id', Session::get('company_id'))
            ->where('distributor_id', 4)

            ->get();
        $data['WholeSales'] = SalesPayment::where('payment_date', date('Y-m-d'))
            ->where('status', 1)
            ->where('fund_id', 2)
            ->where('company_id', Session::get('company_id'))
            ->where('distributor_id', 5)

            ->get();
        $data['dailyhomeDelivery'] = SalesPayment::where('payment_date', date('Y-m-d'))
            ->where('status', 1)
            ->where('fund_id', 2)
            ->where('company_id', Session::get('company_id'))
            ->where('distributor_id', 6)

            ->get();


        $data['expenses']               = Expense::with('category', 'head')->where(['payment_date' => date('Y-m-d'), 'status' => 1])->where('fund_id', 2)->where('company_id', Session::get('company_id'))->get();


        // dd($data['payments']);
        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.farm_daily_ledger', $data);
    }

    public function school_ledger()
    {
        $data['main_menu']          = 'reports';
        $data['child_menu']         = 'school-ledger';
        $data['fund_data']          = Fund::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;

        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('to_fund_id', '2')->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('from_fund_id', '2')->sum('transaction_amount');
        $data['prev_incomes']             = Income::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('date', '<', date('Y-m-d'))->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->sum('amount');

        $data['prev_expenses']            = Expense::with('category', 'head')->where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');

        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }
        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }
        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }
        if ($data['prev_sale_income']) {
            $prev_balance += $data['prev_sale_income'];
        }
        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }
        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }
        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }

        $data['prev_balance'] = $prev_balance;

        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.school_ledger', $data);
    }

    public function school_ledgerListView(Request $request)
    {
        $fund_id                    = $request->fund_id;
        $start_date                 = $request->start_date;
        $end_date                   = $request->end_date;
        $findCompany                = Company::findOrFail(1);


        $company_name               = $findCompany->name;
        $incomes                    = '';
        $rental_incomes             = '';
        $fund_transfers             = '';
        $credit_fund_transfer       = '';
        $debit_fund_transfer        = '';
        $prev_credit_fund_transfer  = '';
        $prev_debit_fund_transfer   = '';
        $prev_fund_transfer         = '';
        $fund_transfer              = '';
        $fund_name = '';
        $bank_amount = '';
        $bank_credit_fund_transfer = '';
        $cash_debit_transfer = '';
        $prev_balance = '';
        $fund_prev_balance = '';
        $bank_payments = '';


        $prev_balance = 0;
        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', $start_date)->where('to_fund_id', '2')->where('company_id', 3)->where('status', 1)->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', $start_date)->where('from_fund_id', '2')->where('company_id', 3)->where('status', 1)->sum('transaction_amount');
        $data['prev_incomes']            = Income::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', 3)->sum('amount');
        $data['prev_rental_incomes']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', 3)->sum('amount');
        $data['prev_rental_incomes_advance']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', 3)->sum('advance_deduction');
        $data['prev_expenses']           = Expense::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', 3)->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', 3)->sum('amount');


        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }

        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }

        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }

        // if ($data['prev_rental_incomes_advance']) {
        //     $prev_balance  += $data['prev_rental_incomes_advance'];
        // }


        // if ($data['prev_land_sale']) {
        //     $prev_balance += $data['prev_land_sale'];
        // }

        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }

        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }

        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }


        $prev_balance = $prev_balance;



        $carbonDate             = Carbon::parse($start_date);
        $previousDate           = $carbonDate->subDay();
        $formattedPreviousDate  = $previousDate->toDateString();

        $expenses                = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 3)->get();
        $incomes                 = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 3)->get();
        $rental_incomes          = RentalPayment::where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', 3)->get();
        // $purchase             = Purchase::where('purchase_date','>=',$start_date)->where('purchase_date','<=',$end_date)->where('company_id',13->orderBy('id','desc')->get();
        $fund_transfer           = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 3)->where('to_fund_id', '2')->get();
        $cash_debit_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 3)->where('from_fund_id', '2')->get();
        $advanceexpense          = AdvanceExpense::where('status', 1)->where('date', '<=', $start_date)->where('company_id', 3)->sum('amount');

        $payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', 3)->get();
        $land_sale               = LandPayment::with('landSale')->where('pay_date', '>=', $start_date)->where('pay_date', '<=', $end_date)->where('company_id', 3)->get();


        $bank_amount  = BankAccount::where('company_id', 3)->sum('current_balance');

        $bank_income            = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 3)->get();
        $bank_expense           = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 3)->get();
        $bank_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 3)->where('from_fund_id', '1')->get();
        $bank_credit_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 3)->where('to_fund_id', '1')->get();

        $bank_payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', 3)->get();

        // dd($prev_balance);

        $bank_amount  = BankAccount::where('company_id', 3)->sum('current_balance');
        $fund_current_balances  = FundCurrentBalance::where('company_id', 3)->sum('amount');
        // =====================For General User ======================== //


        return view('account.ledger.school_ledger_list', compact(
            'expenses',
            'rental_incomes',
            'fund_prev_balance',
            'fund_current_balances',
            'payments',
            'land_sale',
            'incomes',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'fund_transfer',
            'fund_transfers',
            'advanceexpense',
            'bank_income',
            'bank_expense',
            'bank_fund_transfer',
            'fund_id',
            'fund_name',
            'credit_fund_transfer',
            'debit_fund_transfer',
            'bank_amount',
            'bank_credit_fund_transfer',
            'cash_debit_transfer',
            'bank_payments'
        ));
    }
    public function madrasha_ledger()
    {
        $data['main_menu']          = 'reports';
        $data['child_menu']         = 'madrasha-ledger';
        $data['fund_data']          = Fund::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;

        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('to_fund_id', '2')->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('from_fund_id', '2')->sum('transaction_amount');
        $data['prev_incomes']             = Income::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('date', '<', date('Y-m-d'))->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->sum('amount');

        $data['prev_expenses']            = Expense::with('category', 'head')->where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');

        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }
        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }
        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }
        if ($data['prev_sale_income']) {
            $prev_balance += $data['prev_sale_income'];
        }
        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }
        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }
        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }

        $data['prev_balance'] = $prev_balance;

        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.madrasha_ledger', $data);
    }

    public function madrasha_ledgerListView(Request $request)
    {
        $fund_id                    = $request->fund_id;
        $start_date                 = $request->start_date;
        $end_date                   = $request->end_date;
        $findCompany                = Company::findOrFail(1);


        $company_name               = $findCompany->name;
        $incomes                    = '';
        $rental_incomes             = '';
        $fund_transfers             = '';
        $credit_fund_transfer       = '';
        $debit_fund_transfer        = '';
        $prev_credit_fund_transfer  = '';
        $prev_debit_fund_transfer   = '';
        $prev_fund_transfer         = '';
        $fund_transfer              = '';
        $fund_name = '';
        $bank_amount = '';
        $bank_credit_fund_transfer = '';
        $cash_debit_transfer = '';
        $prev_balance = '';
        $fund_prev_balance = '';
        $bank_payments = '';


        $prev_balance = 0;
        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', $start_date)->where('to_fund_id', '2')->where('company_id', 4)->where('status', 1)->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', $start_date)->where('from_fund_id', '2')->where('company_id', 4)->where('status', 1)->sum('transaction_amount');
        $data['prev_incomes']            = Income::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('fund_id', '2')->where('company_id', 4)->sum('amount');
        $data['prev_rental_incomes']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', 4)->sum('amount');
        $data['prev_rental_incomes_advance']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', 4)->sum('advance_deduction');
        $data['prev_expenses']           = Expense::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('fund_id', '2')->where('company_id', 4)->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', 4)->where('fund_id', '2')->sum('amount');


        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }

        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }

        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }

        // if ($data['prev_rental_incomes_advance']) {
        //     $prev_balance  += $data['prev_rental_incomes_advance'];
        // }


        // if ($data['prev_land_sale']) {
        //     $prev_balance += $data['prev_land_sale'];
        // }

        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }

        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }

        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }


        $prev_balance = $prev_balance;



        $carbonDate             = Carbon::parse($start_date);
        $previousDate           = $carbonDate->subDay();
        $formattedPreviousDate  = $previousDate->toDateString();

        $expenses                = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 4)->get();
        $incomes                 = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 4)->get();
        $rental_incomes          = RentalPayment::where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', 4)->get();
        // $purchase             = Purchase::where('purchase_date','>=',$start_date)->where('purchase_date','<=',$end_date)->where('company_id',14->orderBy('id','desc')->get();
        $fund_transfer           = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 4)->where('to_fund_id', '2')->get();
        $cash_debit_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 4)->where('from_fund_id', '2')->get();
        $advanceexpense          = AdvanceExpense::where('status', 1)->where('date', '<=', $start_date)->where('company_id', 4)->sum('amount');

        $payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', 4)->get();
        $land_sale               = LandPayment::with('landSale')->where('pay_date', '>=', $start_date)->where('pay_date', '<=', $end_date)->where('company_id', 4)->get();


        $bank_amount  = BankAccount::where('company_id', 4)->sum('current_balance');

        $bank_income            = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 4)->get();
        $bank_expense           = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 4)->get();
        $bank_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 4)->where('from_fund_id', '1')->get();
        $bank_credit_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 4)->where('to_fund_id', '1')->get();

        $bank_payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', 4)->get();

        // dd($prev_balance);

        $bank_amount  = BankAccount::where('company_id', 4)->sum('current_balance');
        $fund_current_balances  = FundCurrentBalance::where('company_id', 4)->sum('amount');
        // =====================For General User ======================== //


        return view('account.ledger.madrasha_ledger_list', compact(
            'expenses',
            'rental_incomes',
            'fund_prev_balance',
            'fund_current_balances',
            'payments',
            'land_sale',
            'incomes',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'fund_transfer',
            'fund_transfers',
            'advanceexpense',
            'bank_income',
            'bank_expense',
            'bank_fund_transfer',
            'fund_id',
            'fund_name',
            'credit_fund_transfer',
            'debit_fund_transfer',
            'bank_amount',
            'bank_credit_fund_transfer',
            'cash_debit_transfer',
            'bank_payments'
        ));
    }


    public function rental_ledger()
    {
        $data['main_menu']          = 'reports';
        $data['child_menu']         = 'rental-ledger';
        $data['fund_data']          = Fund::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;

        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('to_fund_id', '2')->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('from_fund_id', '2')->sum('transaction_amount');
        $data['prev_incomes']             = Income::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('date', '<', date('Y-m-d'))->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', Session::get('company_id'))->sum('amount');

        $data['prev_expenses']            = Expense::with('category', 'head')->where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');

        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }
        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }
        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }
        if ($data['prev_sale_income']) {
            $prev_balance += $data['prev_sale_income'];
        }
        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }
        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }
        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }

        $data['prev_balance'] = $prev_balance;

        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.rental_ledger', $data);
    }

    public function rental_ledger_ledgerListView(Request $request)
    {
        $fund_id                    = $request->fund_id;
        $start_date                 = $request->start_date;
        $end_date                   = $request->end_date;
        $findCompany                = Company::findOrFail(1);


        $company_name               = $findCompany->name;
        $incomes                    = '';
        $rental_incomes             = '';
        $fund_transfers             = '';
        $credit_fund_transfer       = '';
        $debit_fund_transfer        = '';
        $prev_credit_fund_transfer  = '';
        $prev_debit_fund_transfer   = '';
        $prev_fund_transfer         = '';
        $fund_transfer              = '';
        $fund_name = '';
        $bank_amount = '';
        $bank_credit_fund_transfer = '';
        $cash_debit_transfer = '';
        $prev_balance = '';
        $fund_prev_balance = '';
        $bank_payments = '';


        $prev_balance = 0;
        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', $start_date)->where('to_fund_id', '2')->where('company_id', 1)->where('status', 1)->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', $start_date)->where('from_fund_id', '2')->where('company_id', 1)->where('status', 1)->sum('transaction_amount');
        $data['prev_incomes']            = Income::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('fund_id', '2')->where('company_id', 1)->sum('amount');
        $data['prev_rental_incomes']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', 1)->sum('amount');
        $data['prev_rental_incomes_advance']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', 1)->sum('advance_deduction');
        $data['prev_expenses']           = Expense::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('fund_id', '2')->where('company_id', 1)->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', 1)->where('fund_id', '2')->sum('amount');


        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }

        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }

        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }

        // if ($data['prev_rental_incomes_advance']) {
        //     $prev_balance  += $data['prev_rental_incomes_advance'];
        // }


        // if ($data['prev_land_sale']) {
        //     $prev_balance += $data['prev_land_sale'];
        // }

        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }

        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }

        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }


        $prev_balance = $prev_balance;



        $carbonDate             = Carbon::parse($start_date);
        $previousDate           = $carbonDate->subDay();
        $formattedPreviousDate  = $previousDate->toDateString();

        $expenses                = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 1)->get();
        $incomes                 = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 1)->get();
        $rental_incomes          = RentalPayment::where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', 1)->get();
        // $purchase             = Purchase::where('purchase_date','>=',$start_date)->where('purchase_date','<=',$end_date)->where('company_id',1)->orderBy('id','desc')->get();
        $fund_transfer           = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 1)->where('to_fund_id', '2')->get();
        $cash_debit_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 1)->where('from_fund_id', '2')->get();
        $advanceexpense          = AdvanceExpense::where('status', 1)->where('date', '<=', $start_date)->where('company_id', 1)->sum('amount');

        $payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', 1)->get();
        $land_sale               = LandPayment::with('landSale')->where('pay_date', '>=', $start_date)->where('pay_date', '<=', $end_date)->where('company_id', 1)->get();


        $bank_amount  = BankAccount::where('company_id', 1)->sum('current_balance');

        $bank_income            = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 1)->get();
        $bank_expense           = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', 1)->get();
        $bank_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 1)->where('from_fund_id', '1')->get();
        $bank_credit_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', 1)->where('to_fund_id', '1')->get();

        $bank_payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', 1)->get();

        // dd($prev_balance);

        $bank_amount  = BankAccount::where('company_id', 1)->sum('current_balance');
        $fund_current_balances  = FundCurrentBalance::where('company_id', 1)->sum('amount');
        // =====================For General User ======================== //


        return view('account.ledger.rental_ledger_list', compact(
            'expenses',
            'rental_incomes',
            'fund_prev_balance',
            'fund_current_balances',
            'payments',
            'land_sale',
            'incomes',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'fund_transfer',
            'fund_transfers',
            'advanceexpense',
            'bank_income',
            'bank_expense',
            'bank_fund_transfer',
            'fund_id',
            'fund_name',
            'credit_fund_transfer',
            'debit_fund_transfer',
            'bank_amount',
            'bank_credit_fund_transfer',
            'cash_debit_transfer',
            'bank_payments'
        ));
    }


    public function index()
    {

        $data['main_menu']          = 'reports';
        $data['child_menu']         = 'daily-ledger';
        $data['fund_data']          = Fund::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;

        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('to_fund_id', '2')->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('from_fund_id', '2')->sum('transaction_amount');
        $data['prev_incomes']             = Income::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('date', '<', date('Y-m-d'))->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', Session::get('company_id'))->sum('amount');

        $data['prev_expenses']            = Expense::with('category', 'head')->where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');

        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }

        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }
        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }
        if ($data['prev_sale_income']) {
            $prev_balance += $data['prev_sale_income'];
        }
        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }
        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }
        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }

        $data['prev_balance'] = $prev_balance;

        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.daily_ledger', $data);
    }
    public function customer_ledger()
    {

        $data['main_menu']          = 'milk_sales_report';
        $data['child_menu']         = 'customer-ledger';

        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.customer_ledger', $data);
    }

    public function customer_ledger_list(Request $request)
    {


        $fund_id                    = $request->fund_id;
        $start_date                 = $request->start_date;
        $end_date                   = $request->end_date;
        $company_name               = Session::get('company_name');
        $incomes                    = '';
        $rental_incomes             = '';
        $fund_transfers             = '';
        $credit_fund_transfer       = '';
        $debit_fund_transfer        = '';
        $prev_credit_fund_transfer  = '';
        $prev_debit_fund_transfer   = '';
        $prev_fund_transfer         = '';
        $fund_transfer              = '';
        $fund_name = '';
        $bank_amount = '';
        $bank_credit_fund_transfer = '';
        $cash_debit_transfer = '';
        $prev_balance = '';
        $fund_prev_balance = '';
        $bank_payments = '';


        $prev_balance = 0;

        $data['prev_sale_incomes']       = SalesMaster::where('date', '<', $start_date)->where('customer_id', $request->customerId)->where('status', 1)->sum('total_price');
        $data['prev_sale_payment']           = SalesPayment::where('payment_date', '<', $start_date)->where('customer_id', $request->customerId)->where('status', 1)->sum('amount');
        $data['prev_cow_sale_payment']    = CattelSalePayment::where('date', '<', $start_date)->where('customer_id', $request->customerId)->where('status', 1)->sum('amount');
        $data['prev_cow_sale_incomes']    = CattelSale::where('date', '<', $start_date)->where('customer_id', $request->customerId)->where('status', '!=', 3)->sum('total_amount');


        if ($data['prev_sale_incomes']) {
            $prev_balance  += $data['prev_sale_incomes'];
        }
        if ($data['prev_cow_sale_incomes']) {
            $prev_balance  += $data['prev_cow_sale_incomes'];
        }



        if ($data['prev_sale_payment']) {
            $prev_balance  -= $data['prev_sale_payment'];
        }
        if ($data['prev_cow_sale_payment']) {
            $prev_balance  -= $data['prev_cow_sale_payment'];
        }


        $prev_balance = $prev_balance;



        $carbonDate             = Carbon::parse($start_date);
        $previousDate           = $carbonDate->subDay();
        $formattedPreviousDate  = $previousDate->toDateString();

        $sale_incomes                = SalesMaster::with('customer', 'customer.distributionParty', 'getsaleInfo')->where('date', '>=', $start_date)->where('date', '<=', $end_date)->where('customer_id', $request->customerId)->get();
        $sale_payment = SalesPayment::with('customer')->where('status', 1)->where('payment_date', '>=', $start_date)->where('payment_date',  '<=', $end_date)->where('customer_id', $request->customerId)->get();
        $cattelSalePayments = CattelSalePayment::where('date', '>=', $start_date)->where('date',  '<=', $end_date)->where('customer_id', $request->customerId)->where('status', 1)->get();
        $cattelSaleIncomes = CattelSale::where('date', '>=', $start_date)->where('date',  '<=', $end_date)->where('customer_id', $request->customerId)->where('status', '!=', 3)->get();

        // =====================For General User ======================== //


        return view('account.ledger.customer_ledger_list', compact(
            'sale_incomes',
            'sale_payment',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'cattelSalePayments',
            'cattelSaleIncomes'
        ));
    }


    public function central()
    {

        $data['main_menu']          = 'reports';
        $data['child_menu']         = 'central-ledger';
        $data['fund_data']          = Fund::where(['status' => 1])->get();
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;

        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('to_fund_id', '2')->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('from_fund_id', '2')->sum('transaction_amount');
        $data['prev_incomes']             = Income::where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('fund_id', '2')->sum('amount');
        $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('date', '<', date('Y-m-d'))->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', Session::get('company_id'))->sum('amount');

        $data['prev_expenses']            = Expense::with('category', 'head')->where('payment_date', '<', date('Y-m-d'))->where('status', 1)->where('fund_id', '2')->sum('amount');

        // $data['prev_land_sale']           = LandPayment::with('landSale')->where('pay_date', '<', date('Y-m-d'))->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');

        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }
        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }
        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }
        // if ($data['prev_land_sale']) {
        //     $prev_balance += $data['prev_land_sale'];
        // }
        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }
        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }


        // dd($prev_balance);
        $data['prev_balance'] = $prev_balance;


        // dd($data['payments']);
        $carbonDate                     = Carbon::parse($date);
        $previousDate                   = $carbonDate->subDay();
        $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('account.ledger.central_ledger', $data);
    }



    public function farm_ledgerListView(Request $request)
    {
        $start_date   = $request->start_date;
        $end_date     = $request->end_date;
        $findCompany  = Company::findOrFail(2);
        $company_name = $findCompany->name;

        // ================= Previous / Opening Balance ================= //
        $prev_incomes     = Income::where('payment_date', '<', $start_date)
            ->where('status', 1)->where('company_id', 2)->sum('amount');

        $prev_sale_income = SalesPayment::where('payment_date', '<', $start_date)
            ->where('status', 1)->where('company_id', 2)->sum('amount');

        $prev_expenses    = Expense::where('payment_date', '<', $start_date)
            ->where('status', 1)->where('company_id', 2)->sum('amount');

        // Asset: ager shob cattle purchase (purchase_date + price)
        $prev_cattel_asset = Cattel::where('company_id', 2)->where('status', 1)
            ->where('purchase_date', '<', $start_date)
            ->sum('price');

        // Expense: ager shob cattle payment (shudhu status = 1)
        $prev_cattel_payments = CattelPurchasePayment::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('amount');

        // Income: ager shob cattle sale
        $prev_cattel_sales = CattelSale::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('paid_amount');
        $prev_cattel_sales_payments = CattelSalePayment::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('amount');
        $prev_bill_payments = PurchaseBillPayment::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('amount');
        $prev_balance = 0;
        $prev_balance += $prev_sale_income;
        $prev_balance += $prev_incomes;
        $prev_balance += $prev_cattel_asset;      // asset (cash-in side)
        $prev_balance -= $prev_expenses;
        $prev_balance -= $prev_cattel_payments;   // cattle payment (cash-out side)
        // $prev_balance += $prev_cattel_sales;
        $prev_balance += $prev_cattel_sales_payments;
        $prev_balance -= $prev_bill_payments;
        $formattedPreviousDate = Carbon::parse($start_date)->subDay()->toDateString();

        // ================= Current Period ================= //
        $expenses = Expense::with('category', 'head')
            ->where('payment_date', '>=', $start_date)
            ->where('payment_date', '<=', $end_date)
            ->where('status', 1)->where('company_id', 2)->get();

        $incomes = Income::with('category', 'head')
            ->where('payment_date', '>=', $start_date)
            ->where('payment_date', '<=', $end_date)
            ->where('status', 1)->where('company_id', 2)->get();

        $salesQuery = function ($distributor_id) use ($start_date, $end_date) {
            return SalesPayment::where('payment_date', '>=', $start_date)
                ->where('payment_date', '<=', $end_date)
                ->where('status', 1)
                ->where('company_id', 2)
                ->where('distributor_id', $distributor_id)
                ->get();
        };
        $billPayments = PurchaseBillPayment::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();
        $framCashSaleretail = $salesQuery(1);
        $farmCashSaleBulk   = $salesQuery(2);
        $shopCashSale       = $salesQuery(3);
        $creditSaleShop     = $salesQuery(4);
        $wholeSales         = $salesQuery(5);
        $dailyhomedelivery  = $salesQuery(6);
        $wholeSaleCash      = $salesQuery(7);

        // Asset: cattle purchase (purchase_date + price)
        $cattels = Cattel::where('company_id', 2)
            ->where('status', 1)
            ->where('purchase_date', '>=', $start_date)
            ->where('purchase_date', '<=', $end_date)
            ->orderBy('purchase_date')
            ->get();

        // Expense: cattle payment (shudhu status = 1)
        $cattelPayments = CattelPurchasePayment::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();

        $cattelSales = CattelSale::where('status', 2)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();
        $cattelSalePayments = CattelSalePayment::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();
        $fund_current_balances = FundCurrentBalance::where('company_id', 2)->sum('amount');

        return view('account.ledger.farm_ledger_list', compact(
            'expenses',
            'incomes',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'fund_current_balances',
            'framCashSaleretail',
            'farmCashSaleBulk',
            'wholeSaleCash',
            'shopCashSale',
            'creditSaleShop',
            'wholeSales',
            'dailyhomedelivery',
            'cattels',
            'cattelPayments',
            'billPayments',
            'cattelSales',
            'cattelSalePayments'
        ));
    }
    // public function centralListView(Request $request)
    // {
    //     $fund_id                    = $request->fund_id;
    //     $start_date                 = $request->start_date;
    //     $end_date                   = $request->end_date;
    //     $company_name               = Session::get('company_name');
    //     $incomes                    = '';
    //     $rental_incomes             = '';
    //     $fund_transfers             = '';
    //     $credit_fund_transfer       = '';
    //     $debit_fund_transfer        = '';
    //     $prev_credit_fund_transfer  = '';
    //     $prev_debit_fund_transfer   = '';
    //     $prev_fund_transfer         = '';
    //     $fund_transfer              = '';
    //     $fund_name = '';
    //     $bank_amount = '';
    //     $bank_credit_fund_transfer = '';
    //     $cash_debit_transfer = '';
    //     $prev_balance = '';
    //     $fund_prev_balance = '';
    //     $bank_payments = '';


    //     $prev_balance = 0;
    //     $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', $start_date)->where('to_fund_id', '2')->where('status', 1)->sum('transaction_amount');
    //     $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', $start_date)->where('from_fund_id', '2')->where('status', 1)->sum('transaction_amount');
    //     $data['prev_rental_incomes']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->sum('amount');
    //     $data['prev_incomes']            = Income::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('fund_id', '2')->sum('amount');
    //     $data['prev_rental_incomes_advance']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('fund_id', '2')->where('company_id', 1)->sum('advance_deduction');
    //     $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', $start_date)->where('status', 1)->sum('amount');
    //     $data['prev_expenses']           = Expense::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->sum('amount');

    //     // $data['prev_land_sale']          = LandPayment::with('landSale')->where('pay_date', '<', $start_date)->where('company_id', Session::get('company_id'))->where('fund_id', 2)->sum('amount');

    //     // dd($data['prev_expenses']);

    //     if ($data['prev_fund_transfer']) {
    //         $prev_balance  += $data['prev_fund_transfer'];
    //     }
    //     if ($data['prev_debit_fund_transfer']) {
    //         $prev_balance  += $data['prev_debit_fund_transfer'];
    //     }
    //     if ($data['prev_rental_incomes']) {
    //         $prev_balance  += $data['prev_rental_incomes'];
    //     }
    //     // if ($data['prev_rental_incomes_advance']) {
    //     //     $prev_balance  += $data['prev_rental_incomes_advance'];
    //     // }
    //     if ($data['prev_sale_income']) {
    //         $prev_balance  += $data['prev_sale_income'];
    //     }
    //     if ($data['prev_incomes']) {
    //         $prev_balance  += $data['prev_incomes'];
    //     }


    //     if ($data['prev_expenses']) {
    //         $prev_balance  -= $data['prev_expenses'];
    //     }



    //     $prev_balance = $prev_balance;



    //     $carbonDate             = Carbon::parse($start_date);
    //     $previousDate           = $carbonDate->subDay();
    //     $formattedPreviousDate  = $previousDate->toDateString();

    //     $fund_transfer           = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('to_fund_id', '2')->get();
    //     $rental_incomes          = RentalPayment::where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->get();
    //     $rental_expenses         = Expense::with('category', 'head')->where('company_id', 1)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $cowfarm_expenses         = Expense::with('category', 'head')->where('company_id', 2)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $school_expenses         = Expense::with('category', 'head')->where('company_id', 3)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $madrasha_expenses         = Expense::with('category', 'head')->where('company_id', 4)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();

    //     // income
    //     $rental_other_incomes      = Income::with('category', 'head')->where('company_id',  1)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $cowfarm_incomes           = Income::with('category', 'head')->where('company_id',  2)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $school_incomes            = Income::with('category', 'head')->where('company_id',  3)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $madrasha_incomes            = Income::with('category', 'head')->where('company_id',  4)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
    //     $framCashSaleretail = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 1)
    //         ->get();
    //     $farmCashSaleBulk = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 2)
    //         ->get();
    //     $shopCashSale = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 3)
    //         ->get();
    //     $wholeSaleCash = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 7)
    //         ->get();
    //     $creditSaleShop = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 4)
    //         ->get();
    //     $wholeSales = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 5)
    //         ->get();
    //     $dailyhomedelivery = SalesPayment::where('payment_date', '>=', $start_date)
    //         ->where('payment_date', '<=', $end_date)
    //         ->where('status', 1)
    //         ->where('fund_id', 2)
    //         ->where('distributor_id', 6)
    //         ->get();
    //     $fund_current_balances  = FundCurrentBalance::sum('amount');
    //     // =====================For General User ======================== //


    //     return view('account.ledger.central_ledger_list', compact(
    //         'fund_transfer',
    //         'rental_incomes',
    //         'cowfarm_incomes',
    //         'rental_other_incomes',
    //         'school_incomes',
    //         'madrasha_incomes',
    //         'cowfarm_expenses',
    //         'school_expenses',
    //         'madrasha_expenses',
    //         'rental_expenses',
    //         'prev_balance',
    //         'start_date',
    //         'end_date',
    //         'formattedPreviousDate',
    //         'company_name',
    //         'fund_current_balances',
    //         'framCashSaleretail',
    //         'farmCashSaleBulk',
    //         'shopCashSale',
    //         'wholeSaleCash',
    //         'creditSaleShop',
    //         'wholeSales',
    //         'dailyhomedelivery',
    //     ));
    // }
    public function centralListView(Request $request)
    {

        $fund_id      = $request->fund_id;
        $start_date   = $request->start_date;
        $end_date     = $request->end_date;
        $company_name = Session::get('company_name');

        // ================= Previous / Opening Balance ================= //
        $prev_balance = 0;
        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', $start_date)->where('to_fund_id', '2')->where('status', 1)->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', $start_date)->where('from_fund_id', '2')->where('status', 1)->sum('transaction_amount');
        $data['prev_rental_incomes']      = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->where('fund_id', '2')->sum('amount');
        $data['prev_incomes']             = Income::where('payment_date', '<', $start_date)->where('status', 1)->where('fund_id', '2')->sum('amount');
        $data['prev_sale_income']         = SalesPayment::where('payment_date', '<', $start_date)->where('status', 1)->sum('amount');
        $data['prev_expenses']            = Expense::where('payment_date', '<', $start_date)->where('status', 1)->sum('amount');

        // ---- Cattle related (same as farm ledger) ----
        $data['prev_cattel_asset'] = Cattel::where('company_id', 2)->where('status', 1)
            ->where('purchase_date', '<', $start_date)
            ->sum('price');

        $data['prev_cattel_payments'] = CattelPurchasePayment::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('amount');

        // $data['prev_cattel_sales'] = CattelSale::where('status', 1)
        //     ->where('date', '<', $start_date)
        //     ->sum('price');
        $data['prev_cattel_sales_payment'] = CattelSalePayment::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('amount');

        $data['prev_bill_payments'] = PurchaseBillPayment::where('status', 1)
            ->where('date', '<', $start_date)
            ->sum('amount');

        // ---- Income side (+) ----
        $prev_balance += $data['prev_fund_transfer'];
        $prev_balance += $data['prev_debit_fund_transfer'];
        $prev_balance += $data['prev_rental_incomes'];
        $prev_balance += $data['prev_sale_income'];
        $prev_balance += $data['prev_incomes'];
        $prev_balance += $data['prev_cattel_asset'];      // asset (cash-in side, farm ledger-er moto)

        $prev_balance += $data['prev_cattel_sales_payment'];      // cattle sale

        // ---- Expense side (-) ----
        $prev_balance -= $data['prev_expenses'];
        $prev_balance -= $data['prev_cattel_payments'];   // cattle payment
        $prev_balance -= $data['prev_bill_payments'];     // purchase bill payment

        $formattedPreviousDate = Carbon::parse($start_date)->subDay()->toDateString();

        // ================= Current Period ================= //
        $fund_transfer   = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('to_fund_id', '2')->get();
        $rental_incomes  = RentalPayment::where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->get();

        // expenses
        $rental_expenses  = Expense::with('category', 'head')->where('company_id', 1)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
        $cowfarm_expenses = Expense::with('category', 'head')->where('company_id', 2)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
        $school_expenses  = Expense::with('category', 'head')->where('company_id', 3)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
        $madrasha_expenses = Expense::with('category', 'head')->where('company_id', 4)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();

        // income
        $rental_other_incomes = Income::with('category', 'head')->where('company_id', 1)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
        $cowfarm_incomes      = Income::with('category', 'head')->where('company_id', 2)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
        $school_incomes       = Income::with('category', 'head')->where('company_id', 3)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();
        $madrasha_incomes     = Income::with('category', 'head')->where('company_id', 4)->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->get();

        // ---- Cattle related (cowfarm expense / income section-e dekhabe) ----
        // Asset: cattle purchase (purchase_date + price)
        $cattels = Cattel::where('company_id', 2)
            ->where('status', 1)
            ->where('purchase_date', '>=', $start_date)
            ->where('purchase_date', '<=', $end_date)
            ->orderBy('purchase_date')
            ->get();

        // Expense: cattle payment
        $cattelPayments = CattelPurchasePayment::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();

        // Expense: purchase bill payment
        $billPayments = PurchaseBillPayment::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();


        // Income: cattle sale
        $cattelSales = CattelSale::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();
        $cattelSalePayments = CattelSalePayment::where('status', 1)
            ->where('date', '>=', $start_date)
            ->where('date', '<=', $end_date)
            ->orderBy('date')
            ->get();
        // ---- Sales payments ----
        $salesQuery = function ($distributor_id) use ($start_date, $end_date) {
            return SalesPayment::where('payment_date', '>=', $start_date)
                ->where('payment_date', '<=', $end_date)
                ->where('status', 1)
                ->where('fund_id', 2)
                ->where('distributor_id', $distributor_id)
                ->get();
        };
        $framCashSaleretail = $salesQuery(1);
        $farmCashSaleBulk   = $salesQuery(2);
        $shopCashSale       = $salesQuery(3);
        $creditSaleShop     = $salesQuery(4);
        $wholeSales         = $salesQuery(5);
        $dailyhomedelivery  = $salesQuery(6);
        $wholeSaleCash      = $salesQuery(7);

        $fund_current_balances = FundCurrentBalance::sum('amount');

        return view('account.ledger.central_ledger_list', compact(
            'fund_transfer',
            'rental_incomes',
            'cowfarm_incomes',
            'rental_other_incomes',
            'school_incomes',
            'madrasha_incomes',
            'cowfarm_expenses',
            'school_expenses',
            'madrasha_expenses',
            'rental_expenses',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'fund_current_balances',
            'framCashSaleretail',
            'farmCashSaleBulk',
            'shopCashSale',
            'wholeSaleCash',
            'creditSaleShop',
            'wholeSales',
            'dailyhomedelivery',
            'cattels',
            'cattelPayments',
            'billPayments',
            'cattelSales',
            'cattelSalePayments'
        ));
    }

    public function ledgerListView(Request $request)
    {

        $fund_id                    = $request->fund_id;
        $start_date                 = $request->start_date;
        $end_date                   = $request->end_date;
        $company_name               = Session::get('company_name');
        $incomes                    = '';
        $rental_incomes             = '';
        $fund_transfers             = '';
        $credit_fund_transfer       = '';
        $debit_fund_transfer        = '';
        $prev_credit_fund_transfer  = '';
        $prev_debit_fund_transfer   = '';
        $prev_fund_transfer         = '';
        $fund_transfer              = '';
        $fund_name = '';
        $bank_amount = '';
        $bank_credit_fund_transfer = '';
        $cash_debit_transfer = '';
        $prev_balance = '';
        $fund_prev_balance = '';
        $bank_payments = '';
        $prev_balance = 0;
        $data['prev_fund_transfer']       = FundTransfer::where('transaction_date', '<', $start_date)->where('to_fund_id', '2')->where('company_id', Session::get('company_id'))->where('status', 1)->sum('transaction_amount');
        $data['prev_debit_fund_transfer'] = FundTransfer::where('transaction_date', '<', $start_date)->where('from_fund_id', '2')->where('company_id', Session::get('company_id'))->where('status', 1)->sum('transaction_amount');
        $data['prev_incomes']            = Income::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');


        $data['prev_rental_incomes']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->sum('amount');

        $data['prev_rental_incomes_advance']     = RentalPayment::where('payment_status', 1)->where('date', '<', $start_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->sum('advance_deduction');


        // dd($data['prev_rental_incomes_advance']);
        $data['prev_expenses']           = Expense::with('category', 'head')->where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');
        $data['prev_payment']             = Payment::where('payment_date', '<', $start_date)->where('status', 1)->where('company_id', Session::get('company_id'))->where('fund_id', '2')->sum('amount');
        // $data['prev_land_sale']          = LandPayment::with('landSale')->where('pay_date', '<', $start_date)->where('company_id', Session::get('company_id'))->where('fund_id', 2)->sum('amount');

        // dd($data['prev_expenses']);

        if ($data['prev_fund_transfer']) {
            $prev_balance  += $data['prev_fund_transfer'];
        }

        if ($data['prev_incomes']) {
            $prev_balance  += $data['prev_incomes'];
        }

        // if ($data['prev_rental_incomes_advance']) {
        //     $prev_balance  += $data['prev_rental_incomes_advance'];
        // }

        if ($data['prev_rental_incomes']) {
            $prev_balance  += $data['prev_rental_incomes'];
        }

        // if ($data['prev_rental_incomes_advance']) {
        //     $prev_balance  -= $data['prev_rental_incomes_advance'];
        // }
        if ($data['prev_expenses']) {
            $prev_balance  -= $data['prev_expenses'];
        }
        if ($data['prev_debit_fund_transfer']) {
            $prev_balance  -= $data['prev_debit_fund_transfer'];
        }

        if ($data['prev_payment']) {
            $prev_balance  -= $data['prev_payment'];
        }


        $prev_balance = $prev_balance;



        $carbonDate             = Carbon::parse($start_date);
        $previousDate           = $carbonDate->subDay();
        $formattedPreviousDate  = $previousDate->toDateString();

        $expenses                = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', Session::get('company_id'))->get();
        $incomes                 = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', Session::get('company_id'))->get();
        // dd($incomes);
        $rental_incomes          = RentalPayment::where('payment_status', 1)->where('date', '>=', $start_date)->where('date', '<=', $end_date)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->get();
        $fund_transfer           = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->where('to_fund_id', '2')->get();
        $cash_debit_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->where('from_fund_id', '2')->get();
        $advanceexpense          = AdvanceExpense::where('status', 1)->where('date', '<=', $start_date)->where('company_id', Session::get('company_id'))->sum('amount');
        $payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->get();
        $land_sale               = LandPayment::with('landSale')->where('pay_date', '>=', $start_date)->where('pay_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->get();
        $bank_amount  = BankAccount::where('company_id', Session::get('company_id'))->sum('current_balance');
        $bank_income            = Income::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', Session::get('company_id'))->get();
        $bank_expense           = Expense::with('category', 'head')->where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('status', 1)->where('company_id', Session::get('company_id'))->get();
        $bank_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->where('from_fund_id', '1')->get();
        $bank_credit_fund_transfer     = FundTransfer::where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->where('to_fund_id', '1')->get();
        $bank_payments                = Payment::where('payment_date', '>=', $start_date)->where('payment_date', '<=', $end_date)->where('company_id', Session::get('company_id'))->get();
        $bank_amount  = BankAccount::where('company_id', Session::get('company_id'))->sum('current_balance');
        $fund_current_balances  = FundCurrentBalance::where('company_id', Session::get('company_id'))->sum('amount');
        // =====================For General User ======================== //


        return view('account.ledger.ledger_list', compact(
            'expenses',
            'rental_incomes',
            'fund_prev_balance',
            'fund_current_balances',
            'payments',
            'land_sale',
            'incomes',
            'prev_balance',
            'start_date',
            'end_date',
            'formattedPreviousDate',
            'company_name',
            'fund_transfer',
            'fund_transfers',
            'advanceexpense',
            'bank_income',
            'bank_expense',
            'bank_fund_transfer',
            'fund_id',
            'fund_name',
            'credit_fund_transfer',
            'debit_fund_transfer',
            'bank_amount',
            'bank_credit_fund_transfer',
            'cash_debit_transfer',
            'bank_payments'
        ));
    }
}