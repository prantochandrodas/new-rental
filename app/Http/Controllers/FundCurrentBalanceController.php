<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Cattel;
use App\Models\CattelPurchasePayment;
use App\Models\CattelSalePayment;
use App\Models\Expense;
use App\Models\Fund;
use App\Models\FundTransfer;
use App\Models\Income;
use App\Models\Payment;
use App\Models\PurchaseBillPayment;
use App\Models\RentalPayment;
use App\Models\SalesPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FundCurrentBalanceController extends Controller
{
    // Cattle asset amount is added to this cash fund (no bank)
    const CATTEL_ASSET_FUND_ID = 2;

    public function index()
    {
        $company_id = session()->get('company_id');

        $data['main_menu']  = 'accounts';
        $data['child_menu'] = 'balance-list';

        // Returns: "fund_id|bank_id" => total   (bank_id = 0 means cash / no bank)
        $sumBy = function ($model, $statusCol, $fundCol, $amountCol, $bankCol = 'bank_id') use ($company_id) {
            $table   = (new $model)->getTable();
            $hasBank = $bankCol && Schema::hasColumn($table, $bankCol);

            $query = $model::where($statusCol, 1);

            if (Schema::hasColumn($table, 'company_id')) {
                $query->where('company_id', $company_id);
            }

            if ($hasBank) {
                $query->selectRaw("$fundCol as fid, COALESCE($bankCol, 0) as bid, SUM($amountCol) as total")
                    ->groupByRaw("$fundCol, COALESCE($bankCol, 0)");
            } else {
                // No bank column: treat as cash, group by fund only
                $query->selectRaw("$fundCol as fid, 0 as bid, SUM($amountCol) as total")
                    ->groupBy($fundCol);
            }

            return $query->get()->mapWithKeys(
                fn($r) => [((int) $r->fid) . '|' . ((int) $r->bid) => (float) $r->total]
            );
        };

        $incomes      = $sumBy(Income::class, 'status', 'fund_id', 'amount');
        $sales        = $sumBy(SalesPayment::class, 'status', 'fund_id', 'amount');
        $rents        = $sumBy(RentalPayment::class, 'payment_status', 'fund_id', 'amount');
        $expenses     = $sumBy(Expense::class, 'status', 'fund_id', 'amount');
        $payments     = $sumBy(Payment::class, 'status', 'fund_id', 'amount');
        // If FundTransfer uses different bank column names, change them here
        $transfer_in  = $sumBy(FundTransfer::class, 'status', 'to_fund_id', 'transaction_amount', 'to_bank_id');
        $transfer_out = $sumBy(FundTransfer::class, 'status', 'from_fund_id', 'transaction_amount', 'from_bank_id');

        // ================= Purchase Bill Payments (expense) ================= //
        // Only status = 1, grouped by fund_id + bank_id.
        // purchase_bill_payments has no company_id column, so no company filter is applied here.
        $billPayments = $sumBy(PurchaseBillPayment::class, 'status', 'fund_id', 'amount');

        // ================= Cattle ================= //
        // Payments: only status = 1, grouped by fund_id + bank_id.
        // cattel_purchase_payments has no company_id, so filter through Cattel.
        $cattelPayments = CattelPurchasePayment::where('status', 1)
            ->whereIn('cattel_id', Cattel::where('company_id', $company_id)->select('id'))
            ->selectRaw('fund_id as fid, COALESCE(bank_id, 0) as bid, SUM(amount) as total')
            ->groupByRaw('fund_id, COALESCE(bank_id, 0)')
            ->get()
            ->mapWithKeys(fn($r) => [((int) $r->fid) . '|' . ((int) $r->bid) => (float) $r->total]);

        // Asset: total cattle price, added to cash fund
        $cattelAsset    = (float) Cattel::where('company_id', $company_id)->where('status', 1)->sum('price');
        $cattelAssetKey = self::CATTEL_ASSET_FUND_ID . '|0';

        // ================= Cattle sale payments (income) ================= //
        // Source: cattel_sale_payments. Only status = 1 (approved).
        // No company_id / bank_id on this table:
        //   - company filter goes through customers.company_id
        //   - everything is treated as cash (bank 0), grouped by fund_id
        //   - NULL fund_id falls back to the cash fund (done in PHP, not SQL,
        //     to avoid ONLY_FULL_GROUP_BY errors)
        $cattelSales = CattelSalePayment::where('status', 1)
            ->selectRaw('fund_id as fid, SUM(amount) as total')
            ->groupBy('fund_id')
            ->get()
            ->mapWithKeys(fn($r) => [((int) $r->fid) . '|0' => (float) $r->total]);



        // Single company / no company filter needed? Use this instead of the block above:
        // $cattelSales = $sumBy(CattelSalePayment::class, 'status', 'fund_id', 'amount');

        // Collect every fund|bank combination that has any transaction
        $keys = collect()
            ->merge($incomes->keys())
            ->merge($sales->keys())
            ->merge($rents->keys())
            ->merge($expenses->keys())
            ->merge($payments->keys())
            ->merge($transfer_in->keys())
            ->merge($transfer_out->keys())
            ->merge($billPayments->keys())
            ->merge($cattelPayments->keys())
            ->merge($cattelSales->keys());

        if ($cattelAsset > 0) {
            $keys->push($cattelAssetKey);
        }

        $keys = $keys->unique()
            ->filter(fn($k) => (int) explode('|', $k)[0] > 0)
            ->values();

        $fundIds = $keys->map(fn($k) => (int) explode('|', $k)[0])->unique();
        $bankIds = $keys->map(fn($k) => (int) explode('|', $k)[1])->filter()->unique();

        $funds = Fund::whereIn('id', $fundIds)->get()->keyBy('id');
        $banks = Bank::whereIn('id', $bankIds)->get()->keyBy('id');

        $bankAccounts = BankAccount::where('company_id', $company_id)->get()->groupBy('bank_id');

        $rows = [];
        foreach ($keys as $key) {
            [$fid, $bid] = array_map('intval', explode('|', $key));

            $balance =
                ($transfer_in[$key] ?? 0) + ($incomes[$key] ?? 0) + ($sales[$key] ?? 0) + ($rents[$key] ?? 0)
                + ($cattelSales[$key] ?? 0)
                + ($key === $cattelAssetKey ? $cattelAsset : 0)
                - ($expenses[$key] ?? 0) - ($transfer_out[$key] ?? 0) - ($payments[$key] ?? 0)
                - ($cattelPayments[$key] ?? 0)
                - ($billPayments[$key] ?? 0);

            $rows[] = [
                'fund_id'  => $fid,
                'fund'     => $funds[$fid] ?? null,
                'bank_id'  => $bid,
                'bank'     => $bid ? ($banks[$bid] ?? null) : null,
                'accounts' => $bid ? ($bankAccounts[$bid] ?? collect()) : collect(),
                'balance'  => $balance,
            ];
        }

        // Sort by fund id, then bank id (numeric)
        $data['rows'] = collect($rows)
            ->sortBy(fn($r) => $r['fund_id'] * 1000000 + $r['bank_id'])
            ->values();

        return view('fund.fund_current_balance', $data);
    }
}