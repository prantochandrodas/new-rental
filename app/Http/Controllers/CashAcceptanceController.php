<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\CattelSalePayment;
use App\Models\Company;
use App\Models\Floor;
use App\Models\Fund;
use App\Models\Income;
use App\Models\Meter;
use App\Models\Property;
use App\Models\RentalPayment;
use App\Models\Renter;
use App\Models\SalesPayment;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CashAcceptanceController extends Controller
{
    public function index(Request $request)
    {
        $data['main_menu'] = 'reports';
        $data['child_menu'] = 'cash_accpetance';
        $data['fund_data']  = Fund::where('status', 1)->get();
        $data['banks'] = Bank::get();
        $data['accounts'] = BankAccount::where('company_id', session()->get('company_id'))->get();
        $data['companies'] = Company::where('status', 1)->get();
        $data['properties'] = Property::where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
        $data['floors'] = Floor::with('property', 'company')->where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
        $data['meters'] = Meter::with('unit')->where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
        $data['units'] = Unit::where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
        $data['renters'] = Renter::where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
        $data['renterPayment'] = RentalPayment::all();

        $currentMonthStart = now()->startOfMonth()->toDateString();
        $currentMonthEnd = now()->endOfMonth()->toDateString();
        $payment_data = RentalPayment::where('payment_status', 1)

            ->with('unit', 'details', 'details.bill', 'unit.property', 'renter', 'unit.floor', 'fund', 'bank', 'account')
            ->where('company_id', session()->get('company_id'))->where('amount', '!=', 0);

        $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1);
        if ($request->start_date == null && $request->end_date == null) {
            $payment_data = RentalPayment::where('payment_status', 1)
                ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
                ->with('unit', 'details', 'details.bill', 'unit.property', 'renter', 'unit.floor', 'fund', 'bank', 'account')
                ->where('company_id', session()->get('company_id'));

            $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1)
                ->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd]);
        }

        if ($request->start_date !== null) {
            $payment_data = $payment_data->whereDate('date', '>=', $request->start_date);
            $income_data = $income_data->whereDate('payment_date', '>=', $request->start_date);
        }

        if ($request->end_date !== null) {
            $payment_data = $payment_data->whereDate('date', '<=', $request->end_date);
            $income_data = $income_data->whereDate('payment_date', '<=', $request->end_date);
        }

        $data['payment_data'] = $payment_data->orderByDesc('id')->get();
        $data['income_data'] = $income_data->orderByDesc('id')->get();

        return view('rental_management.cash_acceptance.index', $data);
    }

    public function print(Request $request)
    {
        try {
            $data['main_menu'] = 'reports';
            $data['child_menu'] = 'cash_accpetance';
            $data['fund_data']  = Fund::where('status', 1)->get();
            $data['banks'] = Bank::get();
            $data['accounts'] = BankAccount::where('company_id', session()->get('company_id'))->get();
            $data['companies'] = Company::where('status', 1)->get();
            $data['properties'] = Property::where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
            $data['floors'] = Floor::with('property', 'company')->where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
            $data['meters'] = Meter::with('unit')->where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
            $data['units'] = Unit::where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
            $data['renters'] = Renter::where('company_id', session()->get('company_id'))->where('status', 1)->orderByDesc('id')->get();
            $data['renterPayment'] = RentalPayment::all();

            $currentMonthStart = now()->startOfMonth()->toDateString();
            $currentMonthEnd = now()->endOfMonth()->toDateString();
            $payment_data = RentalPayment::where('payment_status', 1)

                ->with('unit', 'details', 'details.bill', 'unit.property', 'renter', 'unit.floor', 'fund', 'bank', 'account')
                ->where('company_id', session()->get('company_id'));

            $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1);
            if ($request->start_date == null && $request->end_date == null) {
                $payment_data = RentalPayment::where('payment_status', 1)
                    ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
                    ->with('unit', 'details', 'details.bill', 'unit.property', 'renter', 'unit.floor', 'fund', 'bank', 'account')
                    ->where('company_id', session()->get('company_id'));

                $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1)
                    ->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd]);
            }

            if ($request->start_date !== null) {
                $payment_data = $payment_data->whereDate('date', '>=', $request->start_date);
                $income_data = $income_data->whereDate('payment_date', '>=', $request->start_date);
            }

            if ($request->end_date !== null) {
                $payment_data = $payment_data->whereDate('date', '<=', $request->end_date);
                $income_data = $income_data->whereDate('payment_date', '<=', $request->end_date);
            }

            $data['payment_data'] = $payment_data->orderByDesc('id')->get();
            $data['income_data'] = $income_data->orderByDesc('id')->get();

            return view('rental_management.cash_acceptance.print', $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function dairy_farm_cash_accaptence(Request $request)
    {
        $data['main_menu'] = 'milk_sales_report';
        $data['child_menu'] = 'dairy_farm_accpetance';


        $currentMonthStart = now()->startOfMonth()->toDateString();
        $currentMonthEnd = now()->endOfMonth()->toDateString();
        $payment_data = SalesPayment::with('customer', 'distributor')->where('status', 1)
            ->where('company_id', session()->get('company_id'));
        $cattel_sale_payment_data = CattelSalePayment::with('customer')->where('status', 1);

        $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1);
        if ($request->start_date == null && $request->end_date == null) {
            $payment_data = SalesPayment::with('customer', 'distributor')->where('status', 1)
                ->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                ->where('company_id', session()->get('company_id'));
            $cattel_sale_payment_data = CattelSalePayment::with('customer')->whereBetween('date', [$currentMonthStart, $currentMonthEnd])->where('status', 1);
            $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1)
                ->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd]);
        }

        if ($request->start_date !== null) {
            $payment_data = $payment_data->whereDate('payment_date', '>=', $request->start_date);
            $income_data = $income_data->whereDate('payment_date', '>=', $request->start_date);
            $cattel_sale_payment_data = $cattel_sale_payment_data->whereDate('date', '>=', $request->start_date);
        }

        if ($request->end_date !== null) {
            $payment_data = $payment_data->whereDate('payment_date', '<=', $request->end_date);
            $income_data = $income_data->whereDate('payment_date', '<=', $request->end_date);
            $cattel_sale_payment_data = $cattel_sale_payment_data->whereDate('date', '<=', $request->end_date);
        }

        $data['payment_data'] = $payment_data->orderByDesc('id')->get();
        $data['income_data'] = $income_data->orderByDesc('id')->get();
        $data['cattel_sale_payment_data'] = $cattel_sale_payment_data->orderByDesc('id')->get();

        return view('cow_farm.cash_acceptance.index', $data);
    }

    public function print_dairy_farm_cash_accaptence(Request $request)
    {
        $data['main_menu'] = 'milk_sales_report';
        $data['child_menu'] = 'dairy_farm_accpetance';


        $currentMonthStart = now()->startOfMonth()->toDateString();
        $currentMonthEnd = now()->endOfMonth()->toDateString();
        $payment_data = SalesPayment::with('customer', 'distributor')->where('status', 1)
            ->where('company_id', session()->get('company_id'));
        $cattel_sale_payment_data = CattelSalePayment::with('customer')->where('status', 1);

        $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1);
        if ($request->start_date == null && $request->end_date == null) {
            $payment_data = SalesPayment::with('customer', 'distributor')->where('status', 1)
                ->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                ->where('company_id', session()->get('company_id'));
            $cattel_sale_payment_data = CattelSalePayment::with('customer')->whereBetween('date', [$currentMonthStart, $currentMonthEnd])->where('status', 1);
            $income_data = Income::where('company_id', session()->get('company_id'))->where('status', 1)
                ->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd]);
        }

        if ($request->start_date !== null) {
            $payment_data = $payment_data->whereDate('payment_date', '>=', $request->start_date);
            $income_data = $income_data->whereDate('payment_date', '>=', $request->start_date);
            $cattel_sale_payment_data = $cattel_sale_payment_data->whereDate('date', '>=', $request->start_date);
        }

        if ($request->end_date !== null) {
            $payment_data = $payment_data->whereDate('payment_date', '<=', $request->end_date);
            $income_data = $income_data->whereDate('payment_date', '<=', $request->end_date);
            $cattel_sale_payment_data = $cattel_sale_payment_data->whereDate('date', '<=', $request->end_date);
        }

        $data['payment_data'] = $payment_data->orderByDesc('id')->get();
        $data['income_data'] = $income_data->orderByDesc('id')->get();
        $data['cattel_sale_payment_data'] = $cattel_sale_payment_data->orderByDesc('id')->get();

        return view('cow_farm.cash_acceptance.print', $data);
    }
}
