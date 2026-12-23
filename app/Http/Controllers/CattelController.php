<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Cattel;
use App\Models\CattelBreed;
use App\Models\CattelCategory;
use App\Models\CattelChild;
use App\Models\CattelPurchasePayment;
use App\Models\CattelSupplier;
use App\Models\Fund;
use App\Models\FundCurrentBalance;
use App\Models\LactationRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class CattelController extends Controller
{
    public function getBankAccounts($bankId)
    {
        $accounts = BankAccount::where('bank_id', $bankId)
            ->get(['id', 'account_no', 'account_holder_name', 'branch']);

        return response()->json($accounts);
    }

    public function index()
    {
        $data['main_menu']  = 'cattel_management';
        $data['child_menu'] = 'cattel';
        return view('cattel.index', $data);
    }

    public function create()
    {
        $data['main_menu']  = 'cattel_management';
        $data['child_menu'] = 'cattel';
        $data['suppliers']  = CattelSupplier::where('status', 1)->get();
        $data['categories'] = CattelCategory::where('status', 1)->get();
        $data['breeds']     = CattelBreed::where('status', 1)->get();
        $data['fund_data']  = Fund::where(['status' => 1])->get();
        $data['accounts']   = BankAccount::all();
        $data['banks']      = Bank::get();

        $lastCattel = Cattel::latest('id')->first();
        $nextNumber = $lastCattel ? ((int) $lastCattel->id + 1) : 1;

        $data['cattel_code'] = date('Ymd') . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('cattel.create', $data);
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = Cattel::with(['supplier', 'payment.fund', 'category', 'breed'])->orderBy('created_at', 'desc');

            // 1 = Active, 0 = Inactive (purono data te 2 thakte pare), 3 = Sold, 4 = Death
            $status = $request->input('status');
            if ($status !== null && $status !== '') {
                $query->whereIn('status', $status == 0 ? [0, 2] : [$status]);
            }
            if ($request->from_date) {
                $query->whereDate('purchase_date', '>=', $request->from_date);
            }
            if ($request->to_date) {
                $query->whereDate('purchase_date', '<=', $request->to_date);
            }
            if ($request->cattel_name) {
                $query->where('code', 'like', '%' . $request->cattel_name . '%');
            }

            $grandTotal = (clone $query)->sum('price');
            $data       = $query->get();

            // banks.id => name, bank_accounts.id => account_no (N+1 query hobe na)
            $bankMap    = Bank::pluck('name', 'id');
            $accountMap = BankAccount::pluck('account_no', 'id');

            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="badge bg-success">Active</span>';
                    } elseif ($row->status == 0 || $row->status == 2) {
                        return '<span class="badge bg-danger">Inactive</span>';
                    } elseif ($row->status == 3) {
                        return '<span class="badge bg-warning">Sold</span>';
                    } elseif ($row->status == 4) {
                        return '<span class="badge bg-dark">Death</span>';
                    }
                    return '<span class="badge bg-secondary">Unknown</span>';
                })
                ->editColumn('payment_status', function ($row) {
                    return $row->paymentStatus == 1
                        ? '<span class="badge bg-success">Paid</span>'
                        : '<span class="badge bg-danger">Unpaid</span>';
                })
                ->addColumn('supplier', function ($row) {
                    return $row->supplier ? $row->supplier->name : '';
                })
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '';
                })
                ->addColumn('breed', function ($row) {
                    return $row->breed ? $row->breed->name : '';
                })
                // Fund column e shudhu fund name
                ->addColumn('fund_name', function ($row) {
                    return optional(optional($row->payment)->fund)->name ?? '';
                })
                // Fund Bank (id 1) hole row er niche child row e dekhabe
                ->addColumn('bank_details', function ($row) use ($bankMap, $accountMap) {
                    $p = $row->payment;

                    if (!$p || $p->fund_id != 1) {
                        return '';
                    }

                    $bankName  = !empty($p->bank_id) ? ($bankMap[$p->bank_id] ?? null) : null;
                    $accountNo = !empty($p->account_id) ? ($accountMap[$p->account_id] ?? null) : null;

                    $lines = [];

                    if (!empty($p->cheque_no)) {
                        $lines[] = '<strong>Check Number:</strong> ' . e($p->cheque_no);
                    }
                    if (!empty($p->cheque_issue_date)) {
                        $lines[] = '<strong>Check Issue Date:</strong> '
                            . e(Carbon::parse($p->cheque_issue_date)->format('d/m/Y'));
                    }
                    if (!empty($bankName)) {
                        $lines[] = '<strong>Bank Name:</strong> ' . e($bankName);
                    }
                    if (!empty($accountNo)) {
                        $lines[] = '<strong>Bank Account No:</strong> ' . e($accountNo);
                    }

                    if (empty($lines)) {
                        return '';
                    }

                    return '<div style="text-align:left; padding:6px 20px; line-height:1.6;">'
                        . implode('<br>', $lines) . '</div>';
                })
                ->addColumn('action', function ($row) {
                    $editBtn    = '';
                    $toggleBtn  = '';
                    $paymentBtn = '';

                    $isSuperAdmin = auth()->user()->role == 'SuperAdmin';
                    $isPaid       = $row->paymentStatus == 1;

                    $invoiceBtn = '<a href="' . route('cattel.invoice.print', $row->id) . '" target="_blank"
                        class="btn btn-sm btn-dark"><i class="fa fa-print"></i></a>';

                    // Edit: Unpaid হলে সবাই পারবে, Paid হলে শুধু SuperAdmin
                    if (in_array($row->status, [0, 1, 2]) && (!$isPaid || $isSuperAdmin)) {
                        $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm btn-success"><i class="fas fa-edit"></i></button>';
                    }

                    // Toggle ও Payment Accept শুধু SuperAdmin
                    if ($isSuperAdmin) {
                        if (in_array($row->status, [0, 1, 2])) {
                            $toggleBtn = $row->status == 1
                                ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger"><i class="fa fa-arrow-down"></i></button>'
                                : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success"><i class="fa fa-arrow-up"></i></button>';
                        }

                        if (!$isPaid) {
                            $paymentBtn = '<button class="payment-accept btn btn-sm btn-primary"
                                data-id="' . $row->id . '"
                                data-code="' . e($row->code) . '"
                                data-details="' . e($row->details) . '"
                                data-weight="' . e($row->weight) . '"
                                data-supplier="' . e($row->supplier ? $row->supplier->name : '') . '"
                                data-price="' . e($row->price) . '"
                                data-purchase-date="' . e($row->purchase_date) . '"
                                >Payment Accept</button>';
                        }
                    }

                    return '<div class="actions">' . $editBtn . $toggleBtn . $invoiceBtn . $paymentBtn . '</div>';
                })
                ->with('grand_total', number_format($grandTotal, 2))
                // supplier, category, breed, fund_name raw na, tai auto escape hobe
                ->rawColumns(['action', 'status', 'payment_status', 'bank_details'])
                ->make(true);
        }
    }

    public function printInvoice($id)
    {
        $cattel = Cattel::with(['supplier', 'category', 'breed', 'payment.fund'])->findOrFail($id);

        return view('cattel.invoice_print', compact('cattel'));
    }

    public function acceptPayment(Request $request)
    {
        try {
            DB::beginTransaction();

            $cattel = Cattel::findOrFail($request->cattel_id);
            $cattel->paymentStatus = 1; // Paid
            $cattel->save();

            $cattelPayment = CattelPurchasePayment::where('cattel_id', $cattel->id)->first();
            $cattelPayment->status = 1;
            $cattelPayment->save();

            $bankAccount = BankAccount::where('id', $cattelPayment->account_id)->first();

            if ($bankAccount) {
                $bankAccount->current_balance -= (float) $cattelPayment->amount;
                $bankAccount->update();

                $bank_fund = FundCurrentBalance::where(['fund_id' => $cattelPayment->fund_id, 'status' => 1])
                    ->where('bank_id', $cattelPayment->bank_id)->first();

                if ($bank_fund) {
                    $bank_fund->amount -= $cattelPayment->amount;
                    $bank_fund->updated_by = auth()->user()->id;
                    $bank_fund->update();
                }
            } else {
                $fund = FundCurrentBalance::where(['fund_id' => $cattelPayment->fund_id, 'bank_id' => null, 'company_id' => Session::get('company_id'), 'status' => 1])->first();

                if ($fund != null) {
                    $fund->amount -= $cattelPayment->amount;
                    $fund->updated_by = auth()->user()->id;
                    $fund->update();
                }
            }

            DB::commit();

            return response()->json(['message' => 'Payment accepted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to accept payment!',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'          => 'required|unique:cattels,code',
            'supplier_id'   => 'required|exists:cattel_suppliers,id',
            'category_id'   => 'required|exists:cattel_categories,id',
            'breed_id'      => 'required|exists:cattel_breeds,id',
            'fund_id'       => 'required|exists:funds,id',
            'birth_date'    => 'nullable|date',
            'weight'        => 'required|numeric',
            'price'         => 'required|numeric',
            'purchase_date' => 'required|date',

            // Sather bachcha (optional)
            'image'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'children'               => 'nullable|array|max:20',
            'children.*.image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'children.*.child_no'    => 'required|integer|min:1',
            'children.*.category_id' => 'required|exists:cattel_categories,id',
            'children.*.birth_date'  => 'nullable|date|before_or_equal:today',
            'children.*.weight'      => 'required|numeric|min:0',
            'children.*.price'       => 'nullable|numeric|min:0',
        ], [
            'children.*.category_id.required' => 'বাচ্চার লিঙ্গ/প্রকারভেদ নির্বাচন করুন।',
            'children.*.weight.required'      => 'বাচ্চার ওজন দিন।',
        ]);

        try {
            DB::beginTransaction();

            $lactationStatus = $request->lactation_status ?? 3;
            $paymentStatus   = auth()->user()->role == 'SuperAdmin' ? 1 : 0;

            $cattel = Cattel::create([
                'image'            => $request->hasFile('image') ? uploadImage($request->file('image'), 'cattel', 'cattel') : null,
                'code'             => $request->code,
                'lactation_status' => $lactationStatus,
                'supplier_id'      => $request->supplier_id,
                'category_id'      => $request->category_id,
                'breed_id'         => $request->breed_id,
                'weight'           => $request->weight,
                'color'            => $request->color,
                'details'          => $request->details,
                'mother_details'   => $request->mother_details,
                'animal_teeth'     => $request->animal_teeth,
                'price'            => $request->price,
                'note'             => $request->note,
                'date_of_birth'    => $request->birth_date,
                'purchase_date'    => $request->purchase_date,
                'status'           => 1,
                'paymentStatus'    => $paymentStatus,
                'company_id'       => session()->get('company_id'),
                'created_by'       => auth()->user()->id,
            ]);

            CattelPurchasePayment::create([
                'date'              => $request->purchase_date,
                'cattel_id'         => $cattel->id,
                'fund_id'           => $request->fund_id,
                'bank_id'           => $request->bank_id,
                'bank_name'         => $request->bank_name,
                'account_no'        => $request->account_no,
                'cheque_no'         => $request->cheque_no,
                'cheque_issue_date' => $request->cheque_issue_date,
                'account_id'        => $request->account_id,
                'payment_type'      => $request->payment_type,
                'amount'            => $request->price,
                'status'            => $paymentStatus,
            ]);

            foreach ($request->input('children', []) as $i => $child) {
                $this->storePurchasedChild($cattel, $child, $request->file("children.$i.image"));
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data added Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mayer sathe kena bachcha: cattel_children (insemination_id = null)
     * + cattels (created_form_id = cattel_children.id)
     */
    private function storePurchasedChild(Cattel $mother, array $child, $image = null)
    {
        $price = $child['price'] ?? 0;

        $common = [
            'image'          => $image ? uploadImage($image, 'cattel', 'cattel') : null,
            'weight'         => $child['weight'],
            'color'          => $child['color'] ?? null,
            'animal_teeth'   => $child['animal_teeth'] ?? null,
            'details'        => $child['details'] ?? null,
            'mother_details' => $mother->details,
            'price'          => $price,
            'created_by'     => auth()->user()->id,
        ];

        $cattelChild = CattelChild::create($common + [
            'cattel_id'       => $mother->id,
            'insemination_id' => null,
            'child_no'        => $child['child_no'],
            'code'            => $code = $this->childCode($mother),
            'birth_date'      => $child['birth_date'] ?? null,
        ]);

        $childCattel = Cattel::create($common + [
            'code'             => $code,
            // mayer supplier-er paona te jog hobe
            'supplier_id'      => $mother->supplier_id,
            'category_id'      => $child['category_id'],
            'breed_id'         => $mother->breed_id,
            'lactation_status' => $child['category_id'] == 4 ? 2 : 3,
            'date_of_birth'    => $child['birth_date'] ?? null,
            'purchase_date'    => $mother->purchase_date,
            'status'           => 1,
            'paymentStatus'    => $mother->paymentStatus,
            'company_id'       => $mother->company_id,
            'created_form_id'  => $cattelChild->id,
        ]);

        // mayer fund/bank/status soho, shudhu amount bachchar dam
        $payment            = $mother->payment()->first()->replicate();
        $payment->cattel_id = $childCattel->id;
        $payment->amount    = $price;
        $payment->save();
    }

    // mayer code-01, -02 ... (cattels o cattel_children e eki code)
    private function childCode(Cattel $mother)
    {
        $number = CattelChild::where('cattel_id', $mother->id)->count();

        do {
            $code = $mother->code . '-' . str_pad(++$number, 2, '0', STR_PAD_LEFT);
        } while (Cattel::where('code', $code)->exists() || CattelChild::where('code', $code)->exists());

        return $code;
    }

    public function edit($id)
    {
        $data = [];

        $data['cattel']     = Cattel::with('payment')->findOrFail($id);
        $data['suppliers']  = CattelSupplier::where('status', 1)->get();
        $data['categories'] = CattelCategory::where('status', 1)->get();
        $data['breeds']     = CattelBreed::where('status', 1)->get();

        // ফার্মে জন্ম হলে (created_form_id আছে) ফান্ড/ব্যাংক ডেটা লাগবে না
        $isFarmBorn = !empty($data['cattel']->created_form_id) && empty($data['cattel']->supplier_id);

        $data['isFarmBorn']        = $isFarmBorn;
        $data['fund_data']         = collect();
        $data['accounts']          = collect();
        $data['banks']             = collect();
        $data['selectedBankId']    = null;
        $data['selectedAccountId'] = null;

        if (!$isFarmBorn) {
            $data['fund_data'] = Fund::where('status', 1)->get();
            $data['accounts']  = BankAccount::all();
            $data['banks']     = Bank::get();

            // ---- Selected bank / account (purono data er jonno fallback soho) ----
            $payment           = $data['cattel']->payment;
            $selectedBankId    = $payment->bank_id ?? null;
            $selectedAccountId = $payment->account_id ?? null;

            // bank_id na thakle bank_name diye khuje ber koro
            if (!$selectedBankId && $payment && $payment->bank_name) {
                $selectedBankId = Bank::whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($payment->bank_name))])
                    ->value('id');
            }

            // account_id na thakle account_no diye khuje ber koro
            if (!$selectedAccountId && $payment && $payment->account_no) {
                $q = BankAccount::where('account_no', trim($payment->account_no));
                if ($selectedBankId) {
                    $q->where('bank_id', $selectedBankId);
                }
                $acc = $q->first();

                if ($acc) {
                    $selectedAccountId = $acc->id;
                    if (!$selectedBankId) {
                        $selectedBankId = $acc->bank_id;
                    }
                }
            }

            $data['selectedBankId']    = $selectedBankId;
            $data['selectedAccountId'] = $selectedAccountId;
        }

        return view('cattel.edit', $data);
    }

    public function update(Request $request, $id)
    {
        // Bachcha (created_form_id ache) hole supplier/fund lagbe na
        $current    = Cattel::findOrFail($id);
        $isFarmBorn = !empty($current->created_form_id) && empty($current->supplier_id);
        $need       = $isFarmBorn ? 'nullable' : 'required';

        $request->validate([
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'code'          => 'required|unique:cattels,code,' . $id,
            'supplier_id'   => $need . '|exists:cattel_suppliers,id',
            'category_id'   => 'required|exists:cattel_categories,id',
            'breed_id'      => 'required|exists:cattel_breeds,id',
            'fund_id'       => $need . '|exists:funds,id',
            'birth_date'    => 'nullable|date',
            'weight'        => 'required|numeric',
            'price'         => 'required|numeric',
            'purchase_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $find    = Cattel::with('payment')->findOrFail($id);
            $payment = $find->payment;

            // Cattel update
            $find->update([
                'code'             => $request->code,
                'lactation_status' => $request->lactation_status ?: 3,
                'supplier_id'      => $request->supplier_id,
                'category_id'      => $request->category_id,
                'breed_id'         => $request->breed_id,
                'weight'           => $request->weight,
                'color'            => $request->color,
                'details'          => $request->details,
                'mother_details'   => $request->mother_details,
                'animal_teeth'     => $request->animal_teeth,
                'price'            => $request->price,
                'note'             => $request->note,
                'date_of_birth'    => $request->birth_date,
                'purchase_date'    => $request->purchase_date,
                'status'           => $request->status ?: 0,
                'updated_by'       => auth()->user()->id,
            ]);

            if ($find->created_form_id) {
                CattelChild::where('id', $find->created_form_id)
                    ->update(['price' => $request->price, 'weight' => $request->weight]);
            }

            // notun chobi dile tobei bodlabe
            if ($request->hasFile('image')) {
                $find->update(['image' => uploadImage($request->file('image'), 'cattel', 'cattel')]);
                if ($find->created_form_id) {
                    CattelChild::where('id', $find->created_form_id)->update(['image' => $find->image]);
                }
            }

            // Payment update (user dile save, na dile null)
            $paymentData = [
                'date'              => $request->purchase_date,
                'fund_id'           => $request->fund_id,
                'bank_id'           => $request->bank_id,
                'account_id'        => $request->account_id,
                'bank_name'         => $request->bank_name ?: null,
                'account_no'        => $request->account_no ?: null,
                'cheque_no'         => $request->cheque_no ?: null,
                'cheque_issue_date' => $request->cheque_issue_date ?: null,
                'payment_type'      => $request->payment_type ?: null,
                'amount'            => $request->price,
            ];

            if ($isFarmBorn) {
                // bachchar alada payment record nai
            } elseif ($payment) {
                $payment->update($paymentData);
            } else {
                $paymentData['cattel_id'] = $find->id;
                $paymentData['status']    = 0;
                CattelPurchasePayment::create($paymentData);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function toggleStatus(Request $request)
    {
        $data = Cattel::find($request->id);
        if ($data) {
            // Active hole Inactive (0), Inactive (0/2) hole Active (1)
            $data->status = $data->status == 1 ? 0 : 1;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
