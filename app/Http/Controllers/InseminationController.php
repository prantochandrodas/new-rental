<?php

namespace App\Http\Controllers;

use App\Models\Cattel;
use App\Models\CattelCategory;
use App\Models\CattelChild;
use App\Models\CattelHeat;
use App\Models\CattelInsemination;
use App\Models\CattelPurchasePayment;
use App\Models\Fund;
use App\Models\LactationRecord;
use App\Models\SemenInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class InseminationController extends Controller
{
    /* ---------- Helpers ---------- */

    // ষাঁড়ের নাম => semen_information er breed name (nai hole purono saved value)
    private function bullName($row)
    {
        return $row->semen && $row->semen->breed
            ? $row->semen->breed->name
            : ($row->bull_name ?? '');
    }

    // বীজের নাম => semen_information er company name (nai hole purono saved value)
    private function seedName($row)
    {
        return $row->semen
            ? $row->semen->company_name
            : ($row->insemination_name ?? '');
    }

    private function statusBadge($row)
    {
        if ($row->status == 1) {
            return '<span class="badge bg-warning">Pending</span>';
        } elseif ($row->status == 2) {
            return '<span class="badge bg-info">Pregnancy Confirmed</span>';
        } elseif ($row->status == 3) {
            return '<span class="badge bg-danger">Miscarriage</span>';
        } elseif ($row->status == 4) {
            return '<span class="badge bg-success">Delivered</span>';
        } elseif ($row->status == 5) {
            return '<span class="badge bg-secondary">Delivered Form Other semination </span>';
        }
        return '';
    }

    private function semenList()
    {
        return SemenInformation::with('breed')
            ->where('status', 1)
            ->orderBy('company_name')
            ->get();
    }

    /* ---------- Heat ---------- */

    public function getHeat($id)
    {
        // shudhu pending (status = 1) heat pathay
        $data = CattelHeat::where('cattel_id', $id)->where('status', 1)->get();

        return response()->json([
            'data' => $data->count() > 0 ? $data : []
        ]);
    }

    /* ---------- Index (বীজ প্রদান তালিকা) ---------- */

    public function index()
    {
        // $data['main_menu']  = 'heat_inseminations_management';
        $data['main_menu']              = 'cattel_management';
        $data['child_menu'] = 'insemination_list';
        $data['cattels']    = Cattel::where('status', 1)->where('category_id', 1)
            ->whereHas('heats', function ($query) {
                $query->where('status', 1);
            })
            ->get();
        $data['semens']     = $this->semenList();
        return view('insemination.index', $data);
    }

    public function addDeliveryDate(Request $request)
    {
        $request->validate([
            'id'                     => 'required|exists:cattel_inseminations,id',
            'possible_delivery_date' => 'required|date',
        ], [
            'possible_delivery_date.required' => 'সম্ভাব্য ডেলিভারি তারিখ দিন।',
        ]);

        try {
            DB::beginTransaction();

            $insemination = CattelInsemination::findOrFail($request->id);

            // shudhu pending record-e date add kora jabe
            if ($insemination->status != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'এই রেকর্ডে তারিখ যোগ করা যাবে না।',
                ], 422);
            }

            // bij prodan tarikh er age date deya jabe na
            if ($insemination->date && Carbon::parse($request->possible_delivery_date)->lt(Carbon::parse($insemination->date)->startOfDay())) {
                return response()->json([
                    'success' => false,
                    'message' => 'সম্ভাব্য ডেলিভারি তারিখ বীজ প্রদান তারিখের আগে হতে পারবে না।',
                ], 422);
            }

            $insemination->update([
                'possible_delivery_date' => $request->possible_delivery_date,
                'status'                 => 2, // Pregnancy Confirmed => Add Child button dekhabe
                'updated_by'             => auth()->user()->id,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'সম্ভাব্য ডেলিভারি তারিখ যোগ হয়েছে।']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = CattelInsemination::with(['cattel', 'heat', 'semen.breed'])
                ->orderBy('created_at', 'desc');
            if ($request->status || $request->status === '0') {
                $query->where('status', $request->status);
            }
            if ($request->cattel_id) {
                $query->where('cattel_id', $request->cattel_id);
            }
            $data = $query->get();
            return DataTables::of($data)
                ->addColumn('cattel', function ($row) {
                    return $row->cattel ? $row->cattel->code : '';
                })
                ->addColumn('heat_no', function ($row) {
                    return $row->heat ? $row->heat->heat_no : '';
                })
                // semen_information table theke
                ->addColumn('bull_name', function ($row) {

                    return  $row->semen && $row->semen->breed
                        ? $row->semen->breed->name
                        : "";
                })
                ->editColumn('insemination_name', function ($row) {
                    return  $row->semen && $row->semen->company_name
                        ? $row->semen->company_name
                        : "";
                })
                ->editColumn('possible_delivery_date', function ($row) {
                    // date thakle date dekhabe
                    if ($row->possible_delivery_date) {
                        return Carbon::parse($row->possible_delivery_date)->format('Y-m-d');
                    }
                    // date nai + pending hole Add Date button
                    if ($row->status == 1) {
                        $minDate = $row->date ? Carbon::parse($row->date)->format('Y-m-d') : '';
                        return '<button type="button" data-id="' . $row->id . '" data-min="' . $minDate . '"
                                    class="btn btn-sm btn-primary add-delivery-date">
                                    <i class="fa fa-plus"></i> Add Date
                                </button>';
                    }
                    return '';
                })
                ->editColumn('status', function ($row) {
                    return $this->statusBadge($row);
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '';
                    $addChildrenBtn = '';
                    if ($row->status == 1 || $row->status == 2) {
                        $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm  btn-success mr-2 rounded" >  <i class="fas fa-edit"></i></button>';
                    }

                    if (in_array($row->status, [2, 4, 5]) && $row->close_status != 2) {
                        $addChildrenBtn = '<a href="' . route('add_cattel_child', $row->id) . '"
                                class="btn btn-sm btn-success ml-2">
                                <i class="fa fa-plus"></i> Add Child
                            </a>';
                    }

                    $closeBtn = '';

                    if ($row->close_status != 2 && $row->status == 4 ||  $row->status == 5) {
                        $closeBtn = '<button
                            data-id="' . $row->id . '"
                            class="btn btn-sm btn-warning close-insemination ml-2">
                            <i class="fa fa-lock"></i> Close Insemination
                        </button>';
                    }
                    if ($row->close_status != 1 && $row->status == 4 ||  $row->status == 5) {
                        $closeBtn = '<button
                            data-id="' . $row->id . '"
                            class="btn btn-sm btn-warning open-insemination ml-2">
                            <i class="fa fa-lock"></i> Open Insemination
                        </button>';
                    }

                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn  . $addChildrenBtn . $closeBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'cattel', 'bull_name', 'status', 'possible_delivery_date'])
                ->make(true);
        }
    }

    /* ---------- গর্ভধারণ নিশ্চিত তালিকা ---------- */

    public function pregnancy_confirmed_index()
    {
        // $data['main_menu']  = 'heat_inseminations_management';
        $data['main_menu']              = 'cattel_management';
        $data['child_menu'] = 'pregnancy_confirmed_list';
        $data['cattels']    = Cattel::where('status', 1)->where('category_id', 1)->get();
        return view('insemination.pregnancy_confirmed', $data);
    }

    public function pregnancy_confirmed_getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = CattelInsemination::with(['cattel', 'semen.breed'])
                ->where('status', 2)
                ->orderBy('created_at', 'desc');
            if ($request->cattel_id) {
                $query->where('cattel_id', $request->cattel_id);
            }
            $data = $query->get();
            return DataTables::of($data)
                ->addColumn('cattel', function ($row) {
                    return $row->cattel ? $row->cattel->code : '';
                })
                ->editColumn('bull_name', function ($row) {
                    return $this->bullName($row);
                })
                ->editColumn('insemination_name', function ($row) {
                    return $this->seedName($row);
                })
                ->editColumn('status', function ($row) {
                    return $this->statusBadge($row);
                })
                ->rawColumns(['cattel', 'status'])
                ->make(true);
        }
    }

    /* ---------- গর্ভপাতের তালিকা ---------- */

    public function pregnancy_miscarriage_index()
    {
        // $data['main_menu']  = 'heat_inseminations_management';
        $data['main_menu']              = 'cattel_management';
        $data['child_menu'] = 'miscarriage_list';
        $data['cattels']    = Cattel::where('status', 1)->where('category_id', 1)->get();
        return view('insemination.miscarriage_list', $data);
    }

    public function pregnancy_miscarriage_getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = CattelInsemination::with(['cattel', 'semen.breed'])
                ->where('status', 3)
                ->orderBy('created_at', 'desc');
            if ($request->cattel_id) {
                $query->where('cattel_id', $request->cattel_id);
            }
            $data = $query->get();
            return DataTables::of($data)
                ->addColumn('cattel', function ($row) {
                    return $row->cattel ? $row->cattel->code : '';
                })
                ->editColumn('bull_name', function ($row) {
                    return $this->bullName($row);
                })
                ->editColumn('insemination_name', function ($row) {
                    return $this->seedName($row);
                })
                ->editColumn('status', function ($row) {
                    return $this->statusBadge($row);
                })
                ->rawColumns(['cattel', 'status'])
                ->make(true);
        }
    }

    /* ---------- প্রসব সম্পন্ন তালিকা ---------- */

    public function delivered_index()
    {
        // $data['main_menu']  = 'heat_inseminations_management';
        $data['main_menu']              = 'cattel_management';
        $data['child_menu'] = 'delivered_list';
        $data['cattels']    = Cattel::where('status', 1)->where('category_id', 1)->get();
        $data['semens']     = $this->semenList();
        return view('insemination.delivered_list', $data);
    }

    public function delivered_getdata(Request $request)
    {
        if ($request->ajax()) {
            $query = CattelInsemination::with(['cattel', 'heat', 'semen.breed'])
                ->whereIn('status', [4, 5])
                ->orderBy('created_at', 'desc');
            if ($request->status || $request->status === '0') {
                $query->where('status', $request->status);
            }
            if ($request->cattel_id) {
                $query->where('cattel_id', $request->cattel_id);
            }
            $data = $query->get();
            return DataTables::of($data)
                ->addColumn('cattel', function ($row) {
                    return $row->cattel ? $row->cattel->code : '';
                })
                ->addColumn('heat_no', function ($row) {
                    return $row->heat ? $row->heat->heat_no : '';
                })
                ->editColumn('bull_name', function ($row) {
                    return $this->bullName($row);
                })
                ->editColumn('insemination_name', function ($row) {
                    return $this->seedName($row);
                })
                ->editColumn('status', function ($row) {
                    return $this->statusBadge($row);
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '';
                    $addChildrenBtn = '';
                    if ($row->status == 1 || $row->status == 2) {
                        $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm  btn-success mr-2 rounded" >  <i class="fas fa-edit"></i></button>';
                    }

                    if (in_array($row->status, [2, 4, 5]) && $row->close_status != 2) {
                        $addChildrenBtn = '<a href="' . route('add_cattel_child', $row->id) . '"
                                class="btn btn-sm btn-success ml-2">
                                <i class="fa fa-plus"></i> Add Child
                            </a>';
                    }

                    $closeBtn = '';

                    if (($row->status == 4 || $row->status == 5) && $row->close_status == 1) {
                        $closeBtn = '<button
                        data-id="' . $row->id . '"
                        class="btn btn-sm btn-warning close-insemination ml-2">
                        <i class="fa fa-lock"></i> Close Insemination
                    </button>';
                    }

                    if (($row->status == 4 || $row->status == 5) && $row->close_status == 2) {
                        $closeBtn = '<button
                        data-id="' . $row->id . '"
                        class="btn btn-sm btn-warning open-insemination ml-2">
                        <i class="fa fa-lock"></i> Open Insemination
                    </button>';
                    }

                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn  . $addChildrenBtn . $closeBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'cattel', 'status'])
                ->make(true);
        }
    }

    /* ---------- Close / Open ---------- */

    public function closeInsemination(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:cattel_inseminations,id'
        ]);

        CattelInsemination::where('id', $request->id)->update([
            'close_status' => 2
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Insemination closed successfully'
        ]);
    }

    public function openInsemination(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:cattel_inseminations,id'
        ]);

        CattelInsemination::where('id', $request->id)->update([
            'close_status' => 1
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Insemination Open successfully'
        ]);
    }

    /* ---------- Add child ---------- */

    public function add_cattel_child($id)
    {
        $data['selected'] = CattelInsemination::with(['heat', 'semen.breed'])->find($id);

        if (!$data['selected']) {
            return redirect()->back()->with('error', 'Insemination not found.');
        }

        $data['seed_name'] = $this->seedName($data['selected']);

        $lastCattel = CattelChild::latest('id')->first();
        $nextNumber = $lastCattel ? ((int) $lastCattel->id + 1) : 1;

        $data['cattel_code'] = date('Y') . date('m') . date('d') . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $data['categories'] = CattelCategory::where('status', 1)->get();
        $data['fund_data']  = Fund::where('status', 1)->get();

        return view('insemination.add_child', $data);
    }

    /* ---------- Store ---------- */

    public function store(Request $request)
    {
        $request->validate([
            'cattel_id' => 'required|exists:cattels,id',
            'heat_id'   => [
                'required',
            ],
            'semen_information_id' => 'required|exists:semen_information,id',
            'date'      => 'required',
        ], [
            'heat_id.exists'                => 'এই গবাদি পশুর কোনো পেন্ডিং হিট পাওয়া যায়নি।',
            'heat_id.required'              => 'পেন্ডিং হিট পাওয়া যায়নি।',
            'semen_information_id.required' => 'বীজের নাম নির্বাচন করুন।',
        ]);

        try {
            DB::beginTransaction();

            $semen = SemenInformation::with('breed')->findOrFail($request->semen_information_id);

            $lastInsemination = CattelInsemination::latest('id')->first();
            $nextNumber = $lastInsemination ? ((int) $lastInsemination->id + 1) : 1;
            $year = date('Y');
            $code = 'INSE' . $year . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            CattelInsemination::create([
                'cattel_id'            => $request->cattel_id,
                'heat_id'              => $request->heat_id,
                'qunick_no'            => $code,
                'date'                 => $request->date,
                'bull_name'            => $semen->breed->name ?? null,
                'insemination_name'    => $semen->company_name,
                'semen_information_id' => $semen->id,
                'close_status'         => 1,
                'status'               => 1,
                'created_by'           => auth()->user()->id,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data added Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function cattel_child_store(Request $request)
    {
        $request->validate([
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'code'       => 'required|unique:cattels,code',
            'child_no'   => 'required',
            'cattel_id'  => 'required|exists:cattels,id',
            'birth_date' => 'nullable|date',
            'weight'     => 'required|numeric',
            'price'      => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            $isSuperAdmin = auth()->user()->role == 'SuperAdmin';

            $cattelParent = Cattel::find($request->cattel_id);
            $heat = CattelHeat::find($request->heat_id);
            $heat->status = 2;
            $heat->update();

            $lactationstatus = $request->category_id == 4 ? 2 : 3;

            $image = $request->hasFile('image') ? uploadImage($request->file('image'), 'cattel', 'cattel') : null;

            $cattelChild = CattelChild::create([
                'image'           => $image,
                'cattel_id'       => $request->cattel_id,
                'insemination_id' => $request->insemination_id,
                'code'            => $request->code,
                'child_no'        => $request->child_no,
                'birth_date'      => $request->birth_date,
                'color'           => $request->color,
                'animal_teeth'    => $request->animal_teeth,
                'price'           => $request->price,
                'weight'          => $request->weight,
                'note'            => $request->note,
                'details'         => $request->details,
                'mother_details'  => $request->mother_details,
                'created_by'      => auth()->user()->id,
            ]);

            $insemination = CattelInsemination::find($request->insemination_id);
            $insemination->status = 4;
            $insemination->delivery_date = $request->birth_date;
            $insemination->cattel_child_id = $cattelChild->id;
            $insemination->update();

            CattelInsemination::where('heat_id', $request->heat_id)
                ->where('status', '!=', 4)
                ->update(['status' => 5]);

            $lastCattel = Cattel::latest('id')->first();
            $nextNumber = $lastCattel ? ((int) $lastCattel->id + 1) : 1;
            $cattel_code = date('Y') . date('m') . date('d') . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $newCattel = Cattel::create([
                'image'            => $image,
                'code'             => $cattel_code,
                'lactation_status' => $lactationstatus,
                'supplier_id'      => null,
                'category_id'      => $request->category_id ?: $cattelParent->category_id,
                'breed_id'         => $cattelParent->breed_id,
                'weight'           => $request->weight,
                'color'            => $request->color,
                'details'          => $request->details,
                'mother_details'   => $request->mother_details,
                'animal_teeth'     => $request->animal_teeth,
                'price'            => $request->price ?? 0,
                'note'             => $request->note,
                'date_of_birth'    => $request->birth_date,
                'purchase_date'    => $request->birth_date,
                'status'           => 1,
                'paymentStatus'    => 1,
                'created_form_id'  => $cattelChild->id,
                'company_id'       => session()->get('company_id'),
                'created_by'       => auth()->user()->id,
            ]);

            // CattelPurchasePayment::create([
            //     'date'              => $request->birth_date ?: now()->format('Y-m-d'),
            //     'cattel_id'         => $newCattel->id,
            //     'fund_id'           => $request->fund_id,
            //     'bank_name'         => $request->bank_name ?: null,
            //     'account_no'        => $request->account_no ?: null,
            //     'cheque_no'         => $request->cheque_no ?: null,
            //     'cheque_issue_date' => $request->cheque_issue_date ?: null,
            //     'payment_type'      => $request->payment_type ?: null,
            //     'amount'            => $request->price,
            //     'status'            => $isSuperAdmin ? 1 : 0,
            // ]);

            // SuperAdmin hole sathe sathe fund balance theke kete nibe
            // if ($isSuperAdmin) {
            //     $fund = FundCurrentBalance::where([
            //         'fund_id'    => $request->fund_id,
            //         'company_id' => Session::get('company_id'),
            //         'status'     => 1,
            //     ])->whereNull('bank_id')->first();

            //     if ($fund) {
            //         $fund->amount    -= (float) $request->price;
            //         $fund->updated_by = auth()->user()->id;
            //         $fund->update();
            //     }
            // }

            // $cattelParent->lactation_status = 1;
            $cattelParent->update();

            DB::commit();

            return redirect()->route('cattel-child.index')->with('return_success', 'Data add successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect('insemination')->with('return_error', 'কিছু একটা সমস্যা হয়েছে');
        }
    }

    /* ---------- Edit / Update / Delete ---------- */

    public function edit($id)
    {
        $data = [];
        $insemination = CattelInsemination::with(['cattel', 'heat'])->findOrFail($id);

        $data['data']    = $insemination;
        $data['cattels'] = Cattel::where('status', 1)->where('category_id', 1)->get();
        $data['semens']  = SemenInformation::with('breed')
            ->where('status', 1)
            ->orWhere('id', $insemination->semen_information_id) // current semen inactive hole-o dekhabe
            ->orderBy('company_name')
            ->get();

        return view('insemination.edit', $data);
    }

    public function distroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $find = CattelInsemination::findOrFail($id);
            $find->delete();
            DB::commit();
            $msg = "Delete  Successfully.";
            return redirect()->back()->with('status', $msg);
        } catch (\Exception $e) {
            $msg = "Data Not Inserted";
            $request->session()->flash('warning', $msg);
            return redirect()->back();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'cattel_id'            => 'required|exists:cattels,id',
            'heat_id'              => 'required|exists:cattel_heats,id',
            'semen_information_id' => 'nullable|exists:semen_information,id',
            'status'               => 'required|in:1,2,3',
            'date'                 => 'required',
            'miscarriage_date'     => 'required_if:status,3|nullable|date',
        ]);

        try {
            DB::beginTransaction();

            $find = CattelInsemination::findOrFail($id);

            // বীজের নাম shudhu Pending (status 1) record-e change kora jabe.
            $semenData = [];
            if ($find->status == 1 && $request->semen_information_id) {
                $semen = SemenInformation::with('breed')->findOrFail($request->semen_information_id);
                $semenData = [
                    'semen_information_id' => $semen->id,
                    'insemination_name'    => $semen->company_name,
                    'bull_name'            => $semen->breed->name ?? null,
                ];
            }

            if ($request->status == 3) {
                // ei heat er sob insemination miscarriage hobe
                CattelInsemination::where('heat_id', $request->heat_id)
                    ->update([
                        'status'                 => 3,
                        'miscarriage_date'       => $request->miscarriage_date,
                        'miscarriage_note'       => $request->miscarriage_note,
                        'possible_delivery_date' => null,
                        'updated_by'             => auth()->user()->id,
                    ]);

                // current record-er date (ar Pending hole semen) update
                $find->update(['date' => $request->date] + $semenData);

                $heat = CattelHeat::find($request->heat_id);
                $heat->status = 3;
                $heat->update();
            } else {
                // status 2 hole user er deya possible_delivery_date-i thakbe, status 1 hole null
                $delivery_date = $request->status == 2 ? $find->possible_delivery_date : null;

                $find->update([
                    'cattel_id'              => $request->cattel_id,
                    'heat_id'                => $request->heat_id,
                    'date'                   => $request->date,
                    'possible_delivery_date' => $delivery_date,
                    'miscarriage_date'       => null,
                    'miscarriage_note'       => null,
                    'status'                 => $request->status,
                    'updated_by'             => auth()->user()->id,
                ] + $semenData);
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
}
