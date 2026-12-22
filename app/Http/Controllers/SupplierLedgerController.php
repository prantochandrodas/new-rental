<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\CattelSupplier;
use App\Models\Company;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SupplierLedgerController extends Controller
{
    public function index()
    {
        $data['main_menu']    = 'milk_sales_report';
        $data['child_menu']   = 'supplier_ledger';
        $data['company_name'] = Session::get('company_name');
        $data['suppliers']    = CattelSupplier::all();

        return view('cow_farm.supplier.ledger', $data);
    }

    /**
     * Supplier ledger
     *  - Expense side (kena / purchase): cattel purchase (cattels.price) + purchase bills (total_amount)
     *  - Income side  (porishodh / payment): cattel_purchase_payments (status=1) + purchase_bill_payments (status=1)
     *  - Balance = Opening + Total Payment - Total Purchase  (negative = supplier ke dite hobe)
     */
    public function supplierLedgerListView(Request $request)
    {
        $findCompany  = Company::findOrFail(2);
        $company_name = $findCompany->name;

        $from_date   = $request->from_date ?? date('Y-01-01');
        $to_date     = $request->to_date   ?? date('Y-m-d');
        $supplier_id = $request->supplier_id;
        $supplier    = Supplier::find($supplier_id);

        $purchaseRows   = collect(); // expense side
        $paymentRows    = collect(); // income side
        $openingBalance = 0;

        if ($supplier) {
            $cattelIds = Cattel::where('supplier_id', $supplier_id)->pluck('id');

            // ───────── Purchases (expense) within range ─────────

            // গবাদি পশু ক্রয়
            $cattelPurchases = DB::table('cattels')
                ->where('supplier_id', $supplier_id)
                ->whereBetween('purchase_date', [$from_date, $to_date])
                ->select('purchase_date as date', 'code', 'price')
                ->get()
                ->map(fn($r) => (object)[
                    'date'        => $r->date,
                    'type'        => 'cattel',
                    'description' => 'গবাদি পশু ক্রয় - ' . $r->code,
                    'amount'      => (float) $r->price,
                ]);

            // ইনভেন্টরি পারচেজ বিল (purchase_mrrs -> total_amount)
            $mrrPurchases = DB::table('purchase_mrrs')
                ->where('supplier_id', $supplier_id)
                ->whereBetween('date', [$from_date, $to_date])
                ->select('date', 'qunick_no', 'total_amount')
                ->get()
                ->map(fn($r) => (object)[
                    'date'        => $r->date,
                    'type'        => 'mrr',
                    'description' => 'ইনভেন্টরি পারচেজ বিল - ' . $r->qunick_no,
                    'amount'      => (float) $r->total_amount,
                ]);

            $purchaseRows = $cattelPurchases->concat($mrrPurchases)->sortBy('date')->values();

            // ───────── Payments (income) within range ─────────

            // গবাদি পশু পেমেন্ট
            $cattelPayments = DB::table('cattel_purchase_payments as p')
                ->join('cattels as c', 'c.id', '=', 'p.cattel_id')
                ->whereIn('p.cattel_id', $cattelIds)
                ->where('p.status', 1)
                ->whereBetween('p.date', [$from_date, $to_date])
                ->select('p.date', 'p.amount', 'p.payment_type', 'c.code')
                ->get()
                ->map(fn($r) => (object)[
                    'date'        => $r->date,
                    'description' => 'পশু ক্রয় পেমেন্ট (' . $r->payment_type . ') - ' . $r->code,
                    'amount'      => (float) $r->amount,
                ]);

            // ইনভেন্টরি বিল পেমেন্ট (purchase_bill_payments -> supplier_id সরাসরি)
            $billPayments = DB::table('purchase_bill_payments')
                ->where('supplier_id', $supplier_id)
                ->where('status', 1) // শুধু Approved
                ->whereBetween('date', [$from_date, $to_date])
                ->select('date', 'amount', 'qunick_no')
                ->get()
                ->map(fn($r) => (object)[
                    'date'        => $r->date,
                    'description' => 'বিল পেমেন্ট - ' . $r->qunick_no,
                    'amount'      => (float) $r->amount,
                ]);

            $paymentRows = $cattelPayments->concat($billPayments)->sortBy('date')->values();

            // ───────── Opening balance (everything before from_date) ─────────
            $prevCattelPurchase = DB::table('cattels')
                ->where('supplier_id', $supplier_id)
                ->where('purchase_date', '<', $from_date)
                ->sum('price');

            $prevMrrPurchase = DB::table('purchase_mrrs')
                ->where('supplier_id', $supplier_id)
                ->where('date', '<', $from_date)
                ->sum('total_amount');

            $prevCattelPayment = DB::table('cattel_purchase_payments')
                ->whereIn('cattel_id', $cattelIds)
                ->where('status', 1)
                ->where('date', '<', $from_date)
                ->sum('amount');

            $prevBillPayment = DB::table('purchase_bill_payments')
                ->where('supplier_id', $supplier_id)
                ->where('status', 1)
                ->where('date', '<', $from_date)
                ->sum('amount');

            $openingBalance = ($prevCattelPayment + $prevBillPayment)
                - ($prevCattelPurchase + $prevMrrPurchase);
        }

        $totalPurchase = $purchaseRows->sum('amount'); // expense
        $totalPayment  = $paymentRows->sum('amount');  // income
        $netBalance    = $openingBalance + $totalPayment - $totalPurchase;

        return view('cow_farm.supplier.supplier_ledger_list', compact(
            'company_name',
            'supplier',
            'from_date',
            'to_date',
            'purchaseRows',
            'paymentRows',
            'totalPurchase',
            'totalPayment',
            'openingBalance',
            'netBalance'
        ));
    }
}