<?php

namespace App\Http\Controllers;

use App\Models\CattelSalePayment;
use App\Models\Expense;
use App\Models\Income;
use App\Models\PurchaseBillPayment;
use App\Models\RentalPayment;
use App\Models\RentalPaymentDetails;
use App\Models\SalesPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PenddingBillController extends Controller
{
    public function index(Request $request)
    {
        $data['main_menu']          = 'voucher';
        $data['child_menu']         = 'pendding_bill';
        $data['date']               = $date = date('Y-m-d');
        $data['company_name']       = Session::get('company_name');

        $prev_balance = 0;
        $data['rental_incomes']         = [];
        $data['incomes']                = [];
        $data['milk_sale_income']       = [];
        $data['expenses']               = [];
        $data['cattel_sale_payments']     = [];
        $data['inventory_purchase_payments']     = [];
        if (Session::get('company_id') == 1) {
            if ($request->has('bill_type')) {
                if ($request->bill_type == 'rent_bill') {
                    $data['rental_incomes']         = RentalPayment::where('payment_status', 2)->with('bill', 'renter', 'bill.property', 'bill.unit', 'company')->where('company_id', Session::get('company_id'))->get();
                } elseif ($request->bill_type == 'income_bill') {
                    $data['incomes']                = Income::with('category', 'company', 'head')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                } elseif ($request->bill_type == 'expense_bill') {
                    $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                } else {
                    $data['rental_incomes']         = RentalPayment::where('payment_status', 2)->with('bill', 'renter', 'bill.property', 'bill.unit', 'company')->where('company_id', Session::get('company_id'))->get();
                    $data['incomes']                = Income::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                    $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                }
            } else {
                $data['rental_incomes']         = RentalPayment::where('payment_status', 2)->with('bill', 'renter', 'bill.property', 'bill.unit', 'company')->where('company_id', Session::get('company_id'))->get();
                $data['incomes']                = Income::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
            }
        } elseif (Session::get('company_id') == 2) {

            if ($request->has('bill_type')) {
                if ($request->bill_type == 'income_bill') {
                    $data['incomes']                = Income::with('category', 'company', 'head')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                } elseif ($request->bill_type == 'milk_sale_income') {
                    $data['milk_sale_income']       = SalesPayment::with('company',  'sale', 'sale.getsaleInfo', 'distributor', 'customer')->where('status', 2)->get();
                } elseif ($request->bill_type == 'cattle_sale_income') {
                    $data['cattel_sale_payments']     = CattelSalePayment::with('customer')->where('status', 0)->get();
                } elseif ($request->bill_type == 'inventory_purchase_payments') {
                    $data['inventory_purchase_payments']     = PurchaseBillPayment::with('supplier')->where('status', 0)->get();
                } elseif ($request->bill_type == 'expense_bill') {
                    $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                } else {
                    $data['incomes']                = Income::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                    $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                    $data['milk_sale_income']       = SalesPayment::with('company', 'sale', 'sale.getsaleInfo', 'distributor', 'customer')->where('status', 2)->get();
                    $data['cattel_sale_payments']     = CattelSalePayment::with('customer')->where('status', 0)->get();
                    $data['inventory_purchase_payments']     = PurchaseBillPayment::with('supplier')->where('status', 0)->get();
                }
            } else {
                $data['rental_incomes']         = [];
                $data['incomes']                = Income::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                $data['milk_sale_income']       = SalesPayment::with('company', 'sale', 'sale.getsaleInfo', 'distributor', 'customer')->where('status', 2)->get();
                $data['cattel_sale_payments']     = CattelSalePayment::with('customer')->where('status', 0)->get();
                $data['inventory_purchase_payments']     = PurchaseBillPayment::with('supplier')->where('status', 0)->get();
            }
        } elseif (Session::get('company_id') == 5) {
            if ($request->has('bill_type')) {
                if ($request->bill_type == 'rent_bill') {
                    $data['rental_incomes']         = RentalPayment::where('payment_status', 2)->with('bill', 'company', 'renter', 'bill.property', 'bill.unit')->get();
                } elseif ($request->bill_type == 'income_bill') {
                    $data['incomes']                = Income::with('category', 'company', 'head')->where('status', 2)->get();
                } elseif ($request->bill_type == 'milk_sale_income') {
                    $data['milk_sale_income']       = SalesPayment::with('company',  'sale', 'sale.getsaleInfo', 'distributor', 'customer')->where('status', 2)->get();
                } elseif ($request->bill_type == 'cattle_sale_income') {
                    $data['cattel_sale_payments']     = CattelSalePayment::with('customer')->where('status', 0)->get();
                } elseif ($request->bill_type == 'inventory_purchase_payments') {
                    $data['inventory_purchase_payments']     = PurchaseBillPayment::with('supplier')->where('status', 0)->get();
                } elseif ($request->bill_type == 'expense_bill') {
                    $data['expenses']               = Expense::with('category', 'company', 'head')->where('status', 2)->get();
                } else {
                    $data['rental_incomes']         = RentalPayment::where('payment_status', 2)->with('bill', 'company', 'renter', 'bill.property', 'bill.unit')->get();
                    $data['incomes']                = Income::with('category', 'company', 'head')->where('status', 2)->get();
                    $data['milk_sale_income']       = SalesPayment::with('company', 'sale', 'sale.getsaleInfo', 'distributor', 'customer')->where('status', 2)->get();
                    $data['expenses']               = Expense::with('category', 'company', 'head')->where('status', 2)->get();
                    $data['cattel_sale_payments']     = CattelSalePayment::with('customer')->where('status', 0)->get();
                    $data['inventory_purchase_payments']     = PurchaseBillPayment::with('supplier')->where('status', 0)->get();
                }
            } else {
                $data['rental_incomes']         = RentalPayment::where('payment_status', 2)->with('bill', 'company', 'renter', 'bill.property', 'bill.unit')->get();
                $data['incomes']                = Income::with('category', 'company', 'head')->where('status', 2)->get();
                $data['milk_sale_income']       = SalesPayment::with('company', 'sale', 'sale.getsaleInfo', 'distributor', 'customer')->where('status', 2)->get();
                $data['expenses']               = Expense::with('category', 'company', 'head')->where('status', 2)->get();
                $data['cattel_sale_payments']     = CattelSalePayment::with('customer')->where('status', 0)->get();
                $data['inventory_purchase_payments']     = PurchaseBillPayment::with('supplier')->where('status', 0)->get();
            }
        } else {
            if ($request->has('bill_type')) {
                if ($request->bill_type == 'income_bill') {
                    $data['incomes']                = Income::with('category', 'company', 'head')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                } elseif ($request->bill_type == 'expense_bill') {
                    $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                } else {
                    $data['incomes']                = Income::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                    $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                }
            } else {
                $data['incomes']                = Income::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
                $data['expenses']               = Expense::with('category', 'head', 'company')->where('status', 2)->where('company_id', Session::get('company_id'))->get();
            }
        }




        $data['renterPaymentDetails'] = RentalPaymentDetails::with('rentalPayment')->get();

        // $carbonDate                     = Carbon::parse($date);
        // $previousDate                   = $carbonDate->subDay();
        // $data['formattedPreviousDate']  = $previousDate->toDateString();

        return view('rental_management.pendding_bills.index', $data);
    }
}