<?php

namespace App\Http\Controllers;

use Session;
use App\Models\Income;
use App\Models\Company;
use App\Models\Cattel;
use App\Models\CattelPurchasePayment;
use App\Models\CattelSalePayment;
use App\Models\FundTransfer;
use App\Models\PurchaseBillPayment;
use App\Models\CustomerType;
use App\Models\Expense;
use App\Models\FundLog;
use App\Models\License;
use App\Models\Project;
use App\Models\PettyCash;
use Illuminate\Http\Request;
use App\Models\VendorPayment;
use App\Models\ExpenseDetails;
use App\Models\FundCurrentBalance;
use App\Models\ItemStock;
use App\Models\MilkEntry;
use App\Models\Payment;
use App\Models\PurchaseItem;
use App\Models\RentalBill;
use App\Models\RentalPayment;
use App\Models\RentalPaymentDetails;
use App\Models\RenterLeaveDetails;
use App\Models\RequisitionPayment;
use App\Models\SalesMaster;
use App\Models\SalesPayment;
use App\Models\TotalMilkCollected;
use App\Models\VaccineRecord;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session as FacadesSession;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (FacadesSession::get('company_id')) {

            $currentMonthStart = now()->startOfMonth()->toDateString(); // First day of the current month
            $currentMonthEnd = now()->endOfMonth()->toDateString(); // Last day of the current month

            // ভাড়ার পরিমান

            $newcurrentMonth = now()->format('Y-m');
            $newpreviousMonth = now()->subMonth()->format('Y-m');

            $currentRent = number_format(
                RentalBill::whereBetween('month', [$newpreviousMonth, $newcurrentMonth])
                    ->sum('total_amount'),
                0,
                '',
                ''
            );



            // ভাড়া গ্রহণ
            $paymentBillAmount =  number_format(
                RentalPayment::whereBetween('date', [$currentMonthStart, $currentMonthEnd])->where('payment_status', 1)->sum('amount'),
                0,
                '',
                ''
            );
            // $paymentBillAmount = number_format(
            //     RentalPaymentDetails::whereBetween('month', [$newpreviousMonth, $newcurrentMonth])
            //         ->whereHas('rentalPayment', function ($query) {
            //             $query->where('payment_status', '!=', 3);
            //         })
            //         ->sum('paid_amount'),
            //     0,
            //     '',
            //     ''
            // );

            // ভাড়া বকেয়া

            $currentDue = number_format(RentalBill::where('bill_date',  '<=', now())
                ->sum('due_amount'), 0, '', '');


            // এই মাসে ব্যয় হয়েছে
            $penddingExpenseAmount = Expense::where('company_id', Session::get('company_id'))->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                ->sum('amount');

            // আয়ের বিল
            $currentRentBill = RentalBill::where('status', 1)->get();

            // অন্যান্য আয়
            $incomeAmount = number_format(Income::where('status', 1)->where('company_id', Session::get('company_id'))->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                ->sum('amount'), 0, '', '');

            $allIncomeAmount = number_format(Income::where('status', 1)->where('company_id', Session::get('company_id'))
                ->sum('amount'), 0, '', '');
            $otherIncomeBill = Income::where('status', 1)->where('company_id', Session::get('company_id'))->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->get();

            // ব্যয় বিল
            $currentExpenseBill = Expense::where('company_id', Session::get('company_id'))->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->get();
            $totalExpenseAmount = number_format(
                Expense::where('company_id', Session::get('company_id'))->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount'),
                0,
                '',
                ''
            );

            $allNewExpenseAmount = number_format(
                Expense::where('company_id', Session::get('company_id'))->sum('amount'),
                0,
                '',
                ''
            );





            $currentMonth = Carbon::now()->format('Y-m');

            $rentbill = RentalPayment::where('payment_status', 2)->with('bill', 'renter', 'bill.property', 'bill.unit')->where('company_id', Session::get('company_id'))->get();
            $milkSalePayment = SalesPayment::where('status', 2)->get();
            $incomBill = Income::with('category', 'head')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
            $expenseBill = Expense::with('category', 'head')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
            $totalPendingBill = $rentbill->count() + $incomBill->count() + $expenseBill->count();


            // school অপেক্ষমান বিল
            $totalSchoolMadrashaPendding = $incomBill->count() + $expenseBill->count();
            $totalFarmPendding = $incomBill->count() + $expenseBill->count() + $milkSalePayment->count();


            $centralRentbill = RentalPayment::where('payment_status', 2)->with('bill', 'renter', 'bill.property', 'bill.unit')->get();
            $centralIncomBill = Income::with('category', 'head')->where('status', 2)->get();
            $centralExpenseBill = Expense::with('category', 'head')->where('status', 2)->get();
            $centralPendingBill = $centralRentbill->count() + $centralIncomBill->count() + $centralExpenseBill->count() + $milkSalePayment->count();







            $expenseAmountcurrentMonth = Carbon::now()->month; // Get the current month
            $currentYear = Carbon::now()->year;




            // $currentMounthRent = RentalPayment::where('month', $currentMonth)->where()->sum('amount');

            $providerBillPay = number_format(Payment::sum('amount'), 0, '', '');

            $previousMonth = Carbon::now()->subMonth()->format('Y-m');

            // dd($currentDue);





            $renterLeaveDetails = RenterLeaveDetails::all();

            $prePaymentAmount = number_format(RentalBill::where('month', $previousMonth)->sum('total_amount'), 0, '', '');

            $expenseAmount = Expense::where('status', 1)->where('company_id', Session::get('company_id'))->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount');

            $allExpenseAmount = Expense::where('status', 1)->where('company_id', Session::get('company_id'))->sum('amount');





            $totalBillDueAmount = number_format(RentalBill::where('month', $currentMonth)->sum('due_amount'), 0, '', '');

            // $paymentAmount = number_format(RentalPayment::where('month', $currentMonth)->where('payment_status', 1)->sum('amount'), 0, '', '');
            // $advanceAmount = number_format(RentalPayment::where('month', $currentMonth)->where('payment_status', 1)->sum('advance_deduction'), 0, '', '');
            $data['collectedPayment'] = $paymentBillAmount;
            // dd(RentalPayment::where('month', $currentMonth)->where('payment_status', 1)->get());
            $data['totalPendingBill'] = $totalPendingBill;
            $data['totalExpenseAmount'] = $totalExpenseAmount;
            $data['expenseAmount'] = $expenseAmount;
            $data['penddingExpenseAmount'] = $penddingExpenseAmount;
            $data['main_menu']              = 'home';
            $data['renterLeaveDetails'] = $renterLeaveDetails;
            $data['currentDue'] = $currentDue;
            $data['currentRent'] = $currentRent;
            $data['currentRentBill'] = $currentRentBill;
            $data['currentExpenseBill'] = $currentExpenseBill;
            $data['incomeAmount'] = $incomeAmount;
            $data['allIncomeAmount'] = $allIncomeAmount;
            $data['allNewExpenseAmount'] = $allNewExpenseAmount;
            $data['totalSchoolMadrashaPendding'] = $totalSchoolMadrashaPendding;
            $data['totalFarmPendding'] = $totalFarmPendding;

            $paymentAmount = number_format(
                RentalPayment::whereBetween('date', [$currentMonthStart, $currentMonthEnd])->where('payment_status', 1)->sum('amount'),
                0,
                '',
                ''
            );

            $allPaymentAmount = number_format(
                RentalPayment::where('payment_status', 1)->sum('amount'),
                0,
                '',
                ''
            );
            $allAdvanceAdjustAmount = number_format(
                RentalPayment::where('payment_status', 1)->sum('advance_deduction'),
                0,
                '',
                ''
            );

            $otherIncomePaymentAmount = number_format(
                Income::whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->where('company_id', Session::get('company_id'))->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );

            $allOtherIncomeAmount = number_format(
                Income::where('company_id', Session::get('company_id'))->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );

            // $totalDueAmount = number_format(
            //     RentalBill::whereBetween('bill_date', [$currentMonthStart, $currentMonthEnd])->sum('due_amount'),
            //     0,
            //     '',
            //     ''
            // );


            // cow farm

            $milkSaleAmunt = number_format(SalesMaster::whereBetween('date', [$currentMonthStart, $currentMonthEnd])->where('total_due', 0)
                ->sum('total_price'), 0, '', '');
            $salePaymentAmount = SalesPayment::whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->where('status', '!=', 3)->sum('amount');
            $salePaymentDue = SalesMaster::sum('total_due');

            $salePaymentBill = SalesPayment::whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->where('status', 1)->get();
            $salesPaymentAmount = SalesPayment::whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount');
            $dueCustomer = CustomerType::where('due_amount', '>', 0)->get();
            $dueCustomerAmount = CustomerType::where('due_amount', '>', 0)->sum('due_amount');
            $totalMilkEntry = MilkEntry::whereBetween('date', [$currentMonthStart, $currentMonthEnd])->sum('liter');
            $getLastEntry = MilkEntry::latest('date')->first();
            $getCurrentStock = TotalMilkCollected::where('item_id', 1)->first();


            $data['getCurrentStock'] = $getCurrentStock;
            $data['getLastEntry'] = $getLastEntry;
            $data['totalMilkEntry'] = $totalMilkEntry;
            $data['milkSaleAmunt'] = $milkSaleAmunt;
            $data['salePaymentAmount'] = $salePaymentAmount;
            $data['salePaymentDue'] = $salePaymentDue;
            $data['salePaymentBill'] = $salePaymentBill;
            $data['cowFarmReciveCash'] = $otherIncomePaymentAmount + $salesPaymentAmount;
            $data['dueCustomer'] = $dueCustomer;
            $data['dueCustomerAmount'] = $dueCustomerAmount;


            $data['currentMounthRent'] = $paymentAmount + $otherIncomePaymentAmount;
            $data['providerBillPay'] = $providerBillPay;
            $data['otherIncomeBill'] = $otherIncomeBill;
            $data['allPaymentAmount'] = $allPaymentAmount;
            $data['allExpenseAmount'] = $allExpenseAmount;
            $data['allOtherIncomeAmount'] = $allOtherIncomeAmount;
            $data['allAdvanceAdjustAmount'] = $allAdvanceAdjustAmount;


            // company 5
            $today = Carbon::today();
            $total_balance = FundCurrentBalance::sum('amount');
            $rental_balance = FundCurrentBalance::where('company_id', 1)->sum('amount');
            $cow_farm_balance = FundCurrentBalance::where('company_id', 2)->sum('amount');

            $rentIncomeToday = RentalPayment::whereDate('date', $today)->where('payment_status', 1)->sum('amount');

            $school_farm_balance = FundCurrentBalance::where('company_id', 3)->sum('amount');
            $madrasha_farm_balance = FundCurrentBalance::where('company_id', 4)->sum('amount');
            $rentExpenseAmount = Expense::where('status', 1)->where('company_id', 1)->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount');
            $rentExpenseAmountToday = Expense::where('status', 1)->where('company_id', 1)->whereDate('payment_date', $today)->sum('amount');



            $allrentExpenseAmount = Expense::where('status', 1)->where('company_id', 1)->sum('amount');
            $cowFarmExpenseAmount = Expense::where('status', 1)->where('company_id', 2)->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount');
            $cowFarmExpenseAmountToday = Expense::where('status', 1)->where('company_id', 2)->whereDate('payment_date', $today)->sum('amount');



            $centralComfarmSalesPaymentToday = SalesPayment::whereDate('payment_date', $today)->sum('amount');
            // rental income
            $todayRentOtherIncome = number_format(
                Income::whereDate('payment_date', $today)->where('company_id', 1)->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );
            $rentOtherIncomePaymentAmount = number_format(
                Income::whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->where('company_id', 1)->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );



            $allrentOtherIncomePaymentAmount = number_format(
                Income::where('company_id', 1)->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );


            // farm other income
            $farmOtherIncomePaymentAmount = number_format(
                Income::whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->where('company_id', 2)->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );
            $farmOtherIncomeToday = Income::whereDate('payment_date', $today)->where('company_id', 2)->where('status', 1)->sum('amount');


            $allRentalPaymentAmount = number_format(
                RentalPayment::where('payment_status', 1)->sum('amount'),
                0,
                '',
                ''
            );
            $schoolIncomeAmount = number_format(Income::where('status', 1)->where('company_id', 3)->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                ->sum('amount'), 0, '', '');
            $schoolIncomeAmountToday = Income::where('status', 1)->where('company_id', 3)->whereDate('payment_date', $today)
                ->sum('amount');
            $schoolExpenseAmount = number_format(
                Expense::where('company_id', 3)->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount'),
                0,
                '',
                ''
            );
            $schoolExpenseAmountToday = Expense::where('company_id', 3)->whereDate('payment_date', $today)->sum('amount');

            $madrashaIncomeAmount = number_format(Income::where('status', 1)->where('company_id', 4)->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                ->sum('amount'), 0, '', '');
            $madrashaIncomeAmountToday = number_format(
                Income::where('status', 1)
                    ->where('company_id', 4)
                    ->whereDate('payment_date', $today)
                    ->sum('amount'),
                0,
                '',
                ''
            );
            $madrashaExpenseAmount = number_format(
                Expense::where('company_id', 4)->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])->sum('amount'),
                0,
                '',
                ''
            );
            $madrashaExpenseAmountToday = Expense::where('company_id', 4)->whereDate('payment_date', $today)->sum('amount');


            $data['total_balance'] = $total_balance;
            $data['rental_balance'] = $rental_balance;
            $data['cow_farm_balance'] = $cow_farm_balance;
            $data['school_farm_balance'] = $school_farm_balance;
            $data['madrasha_farm_balance'] = $madrasha_farm_balance;
            $data['cow_farm_balance'] = $cow_farm_balance;
            $data['centralPendingBill'] = $centralPendingBill;
            $data['rentExpenseAmount'] = $rentExpenseAmount;
            $data['rentExpenseAmountToday'] = $rentExpenseAmountToday;
            $data['cowFarmExpenseAmount'] = $cowFarmExpenseAmount;
            $data['cowFarmExpenseAmountToday'] = $cowFarmExpenseAmountToday;


            $data['rentalIncome'] = $paymentAmount + $rentOtherIncomePaymentAmount;
            $data['todayRentalIncome'] = $rentIncomeToday + $todayRentOtherIncome;

            $data['farmIncome'] = $farmOtherIncomePaymentAmount + $salesPaymentAmount;
            $data['farmIncomeToday'] = $farmOtherIncomeToday + $centralComfarmSalesPaymentToday;

            $data['allrentOtherIncomePaymentAmount'] = $allrentOtherIncomePaymentAmount;
            $data['allRentalPaymentAmount'] = $allRentalPaymentAmount;
            $data['allrentExpenseAmount'] = $allrentExpenseAmount;
            $data['schoolIncomeAmount'] = $schoolIncomeAmount;
            $data['todaySchoolIncomeAmount'] = $schoolIncomeAmountToday;
            $data['schoolExpenseAmount'] = $schoolExpenseAmount;
            $data['schoolExpenseAmountToday'] = $schoolExpenseAmountToday;
            $data['madrashaIncomeAmount'] = $madrashaIncomeAmount;
            $data['madrashaIncomeAmountToday'] = $madrashaIncomeAmountToday;
            $data['madrashaExpenseAmount'] = $madrashaExpenseAmount;
            $data['madrashaExpenseAmountToday'] = $madrashaExpenseAmountToday;



            // farm other income
            $newFarmOtherIncomePaymentAmount = number_format(
                Income::where('company_id', 2)->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );
            $newSchoolExpenseAmount = number_format(
                Expense::where('company_id', 3)->where('status', 1)->sum('amount'),
                0,
                '',
                ''
            );

            $newSchoolIncomeAmount = number_format(Income::where('status', 1)->where('company_id', 3)
                ->sum('amount'), 0, '', '');
            $newcowFarmExpenseAmount = Expense::where('status', 1)->where('company_id', 2)->sum('amount');
            $newSalesPaymentAmount = SalesPayment::where('status', 1)->sum('amount');
            $data['totalFarmIncome'] = $newFarmOtherIncomePaymentAmount + $newSalesPaymentAmount - $newcowFarmExpenseAmount;
            $data['totalSchoolBalance'] = $newSchoolIncomeAmount - $newSchoolExpenseAmount;
            $vacReminderCount = 0;
            $stockReminderCount = 0;

            // ভ্যাকসিন রিমাইন্ডার (প্রতিটি cattel + item এর latest record)
            $vacReminderCount = VaccineRecord::whereDate('reminder_apply_date', '<=', $today)
                ->join(
                    DB::raw('(SELECT cattel_id, item_id, MAX(id) as max_id
                      FROM vaccine_records
                      GROUP BY cattel_id, item_id) as latest'),
                    function ($join) {
                        $join->on('vaccine_records.cattel_id', '=', 'latest.cattel_id')
                            ->on('vaccine_records.item_id', '=', 'latest.item_id')
                            ->on('vaccine_records.id', '=', 'latest.max_id');
                    }
                )
                ->count();

            // স্টক রিমাইন্ডার
            $stocks = ItemStock::pluck('stock', 'item_id');
            $stockReminderCount = PurchaseItem::all()
                ->filter(fn($item) => ($stocks[$item->id] ?? 0) <= $item->minimum_stock)
                ->count();
            $data['vacReminderCount']   = $vacReminderCount;
            $data['stockReminderCount'] = $stockReminderCount;
            $data['totalReminderCount'] = $vacReminderCount + $stockReminderCount;


            $newOtherIncomeAmount = Income::where('status', 1)
                ->where(function ($q) {
                    $q->whereNotIn('company_id', [1, 2, 3])->orWhereNull('company_id');
                })
                ->sum('amount');

            $newOtherExpenseAmount = Expense::where('status', 1)
                ->where(function ($q) {
                    $q->whereNotIn('company_id', [1, 2, 3])->orWhereNull('company_id');
                })
                ->sum('amount');

            $data['totalOtherBalance'] = $newOtherIncomeAmount - $newOtherExpenseAmount;
            // হাতে নগদ: central ledger (আজকের তারিখ) এর Total Balance
            $data['centralCashInHand'] = $this->centralCashInHand();
            // কোম্পানি ২ এর হাতে নগদ: cow farm ledger (আজকের তারিখ) এর Total Balance
            $data['farmCashInHand'] = $this->farmCashInHand();
            // স্কুলের হাতে নগদ: school ledger (আজকের তারিখ) এর Total Balance
            $data['schoolCashInHand'] = $this->schoolCashInHand();

            return view('home', $data);
        } else {
            if (auth()->user()->company_id != null  && auth()->user()->role != 'SuperAdmin') {
                //dd('exist');
                $company = Company::find(auth()->user()->company_id);
                $company_data['company_id'] = $company->id;
                $company_data['company_name'] = $company->name;
                $company_data['company_logo'] = $company->logo;
                $company_data['company_address'] = $company->address;
                $company_data['company_email'] = $company->email;
                $company_data['company_phone'] = $company->phone;

                Session::put($company_data);

                return redirect('home');
            } else {
                $data['companies']  = Company::all();
                return view('select_company', $data);
            }
        }


        //dd(auth()->user()->company_name);
    }

    /**
     * LedgerController::centralListView + central_ledger_list.blade.php এর
     * হিসাব, start_date = end_date = আজ। Ledger এর condition বদলালে এখানেও বদলাতে হবে।
     */
    private function centralCashInHand()
    {
        $today = date('Y-m-d');

        // ================= Opening Balance (আজকের আগে) ================= //
        $opening =
            FundTransfer::where('transaction_date', '<', $today)->where('to_fund_id', '2')->where('status', 1)->sum('transaction_amount')
            + FundTransfer::where('transaction_date', '<', $today)->where('from_fund_id', '2')->where('status', 1)->sum('transaction_amount')
            + RentalPayment::where('payment_status', 1)->where('date', '<', $today)->sum('amount')
            + SalesPayment::where('payment_date', '<', $today)->where('status', 1)->sum('amount')
            + Income::where('payment_date', '<', $today)->where('status', 1)->sum('amount')
            + Cattel::where('company_id', 2)->where('status', 1)->where('purchase_date', '<', $today)->sum('price')
            + CattelSalePayment::where('status', 1)->where('date', '<', $today)->sum('amount')
            - Expense::where('payment_date', '<', $today)->where('status', 1)->sum('amount')
            - CattelPurchasePayment::where('status', 1)->where('date', '<', $today)->sum('amount')
            - PurchaseBillPayment::where('status', 1)->where('date', '<', $today)->sum('amount');

        // ================= আজকের আয় ================= //
        // অগ্রিম কর্তন ledger এ আয় ও ব্যয় দুই দিকেই আছে, তাই এখানে লাগবে না
        $income =
            RentalPayment::where('payment_status', 1)->whereBetween('date', [$today, $today])->sum('amount')
            + Income::where('company_id', 1)->whereIn('income_type', ['opening_balance', 'general'])
                ->whereBetween('payment_date', [$today, $today])->where('status', 1)->sum('amount')
            + Income::whereIn('company_id', [2, 3, 4])->whereBetween('payment_date', [$today, $today])->where('status', 1)->sum('amount')
            + SalesPayment::whereBetween('payment_date', [$today, $today])->where('status', 1)
                ->where('fund_id', 2)->whereIn('distributor_id', [1, 2, 3, 4, 5, 6, 7])->sum('amount')
            + Cattel::where('company_id', 2)->where('status', 1)->whereBetween('purchase_date', [$today, $today])->sum('price')
            + CattelSalePayment::where('status', 1)->whereBetween('date', [$today, $today])->sum('amount');

        // ================= আজকের ব্যয় ================= //
        $expense =
            Expense::whereIn('company_id', [1, 2, 3, 4])->whereBetween('payment_date', [$today, $today])->where('status', 1)->sum('amount')
            + CattelPurchasePayment::where('status', 1)->whereBetween('date', [$today, $today])->sum('amount')
            + PurchaseBillPayment::where('status', 1)->whereBetween('date', [$today, $today])->sum('amount');

        return round($opening + $income - $expense, 2);
    }

    /**
     * LedgerController::farm_ledgerListView + farm_ledger_list.blade.php এর
     * হিসাব, start_date = end_date = আজ। Ledger এর condition বদলালে এখানেও বদলাতে হবে।
     */
    private function farmCashInHand()
    {
        $today = date('Y-m-d');

        // ================= Opening Balance (আজকের আগে) ================= //
        $opening =
            SalesPayment::where('payment_date', '<', $today)->where('status', 1)->where('company_id', 2)->sum('amount')
            + Income::where('payment_date', '<', $today)->where('status', 1)->where('company_id', 2)->sum('amount')
            + Cattel::where('company_id', 2)->where('status', 1)->where('purchase_date', '<', $today)->sum('price')
            + CattelSalePayment::where('status', 1)->where('date', '<', $today)->sum('amount')
            - Expense::where('payment_date', '<', $today)->where('status', 1)->where('company_id', 2)->sum('amount')
            - CattelPurchasePayment::where('status', 1)->where('date', '<', $today)->sum('amount')
            - PurchaseBillPayment::where('status', 1)->where('date', '<', $today)->sum('amount');

        // ================= আজকের আয় ================= //
        $income =
            SalesPayment::whereBetween('payment_date', [$today, $today])->where('status', 1)->where('company_id', 2)
                ->whereIn('distributor_id', [1, 2, 3, 4, 5, 6, 7])->sum('amount')
            + Income::whereBetween('payment_date', [$today, $today])->where('status', 1)->where('company_id', 2)
                ->where('income_type', 'general')->sum('amount')
            + Cattel::where('company_id', 2)->where('status', 1)->whereBetween('purchase_date', [$today, $today])->sum('price')
            + CattelSalePayment::where('status', 1)->whereBetween('date', [$today, $today])->sum('amount');

        // ================= আজকের ব্যয় ================= //
        $expense =
            Expense::whereBetween('payment_date', [$today, $today])->where('status', 1)->where('company_id', 2)->sum('amount')
            + CattelPurchasePayment::where('status', 1)->whereBetween('date', [$today, $today])->sum('amount')
            + PurchaseBillPayment::where('status', 1)->whereBetween('date', [$today, $today])->sum('amount');

        return round($opening + $income - $expense, 2);
    }

    /**
     * LedgerController::school_ledgerListView + school_ledger_list.blade.php এর
     * হিসাব, start_date = end_date = আজ। Ledger এর condition বদলালে এখানেও বদলাতে হবে।
     */
    private function schoolCashInHand()
    {
        $today = date('Y-m-d');

        // ================= Opening Balance (আজকের আগে) ================= //
        $opening =
            FundTransfer::where('transaction_date', '<', $today)->where('to_fund_id', '2')->where('company_id', 3)->where('status', 1)->sum('transaction_amount')
            - FundTransfer::where('transaction_date', '<', $today)->where('from_fund_id', '2')->where('company_id', 3)->where('status', 1)->sum('transaction_amount')
            + Income::where('payment_date', '<', $today)->where('status', 1)->where('company_id', 3)->sum('amount')
            + RentalPayment::where('payment_status', 1)->where('date', '<', $today)->where('company_id', 3)->sum('amount')
            - Expense::where('payment_date', '<', $today)->where('status', 1)->where('company_id', 3)->sum('amount')
            - Payment::where('payment_date', '<', $today)->where('status', 1)->where('company_id', 3)->sum('amount');

        // ================= আজকের আয় ও ব্যয় ================= //
        $income = Income::whereBetween('payment_date', [$today, $today])->where('status', 1)->where('company_id', 3)
            ->whereIn('income_type', ['opening_balance', 'general'])->sum('amount');
        $expense = Expense::whereBetween('payment_date', [$today, $today])->where('status', 1)->where('company_id', 3)->sum('amount');

        return round($opening + $income - $expense, 2);
    }

    public function select_company($company_id)
    {
        $company = Company::find($company_id);
        $company_data['company_id'] = $company->id;
        $company_data['company_name'] = $company->name;
        $company_data['company_logo'] = $company->logo;
        $company_data['company_address'] = $company->address;
        $company_data['company_email'] = $company->email;
        $company_data['company   _phone'] = $company->phone;

        Session::put($company_data);

        return redirect('home');
    }
}
