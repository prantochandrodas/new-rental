@php
    use App\Models\VaccineRecord;
    use App\Models\ItemStock;
    use App\Models\PurchaseItem;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\DB;

    $today = Carbon::today();

    // ======================
    // 1️⃣ Vaccine Reminders
    // ======================
    $latestVaccines = VaccineRecord::select('vaccine_records.*')
        ->whereDate('reminder_apply_date', '<=', $today)
        ->join(
            DB::raw('(SELECT cattel_id, item_id, MAX(id) as max_id
                 FROM vaccine_records
                 GROUP BY cattel_id, item_id) as latest'),
            function ($join) {
                $join
                    ->on('vaccine_records.cattel_id', '=', 'latest.cattel_id')
                    ->on('vaccine_records.item_id', '=', 'latest.item_id')
                    ->on('vaccine_records.id', '=', 'latest.max_id');
            },
        )
        ->with(['cattel', 'item'])
        ->get();

    $vacReminderCount = $latestVaccines->count();

    // ======================
    // 2️⃣ Stock Reminders
    // ======================
    $allItems = PurchaseItem::all(); // all items
    $stockReminders = $allItems->filter(function ($item) {
        $stockRecord = ItemStock::where('item_id', $item->id)->first();
        $currentStock = $stockRecord ? $stockRecord->stock : 0;
        return $currentStock <= $item->minimum_stock;
    });

    $stockReminderCount = $stockReminders->count();

    // ======================
    // 3️⃣ Total Reminder Count
    // ======================
    $totalReminderCount = $vacReminderCount + $stockReminderCount;
@endphp



<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" class="nav-link">হোম</a>
        </li>
    </ul>

    <marquee class="text-center text-success pl-4 text-bold d-sm-inline-block">Bismillahir Rahmanir Raheem</marquee>

    <!-- Right navbar links -->

    <ul class="navbar-nav ml-auto">

        @if (auth()->user()->role == 'SuperAdmin' || auth()->user()->role == 'Admin')
            @php
                $total_amount = 0;
                $user = auth()->user()->id;
                $date = date('Y-m-d');

                //=============================== Cash Inflow ==============================//
                $income = App\Models\Income::where('company_id', session()->get('company_id'))
                    ->where('fund_id', 2)
                    ->where('status', 1)
                    ->sum('amount');

                $income_detail = App\Models\IncomeDetails::with('income')
                    ->whereHas('income', function ($query) {
                        $query->where('status', 1);
                        $query->where('company_id', Session::get('company_id'));
                    })
                    ->where('fund_id', 2)
                    ->sum('amount');

                $fund_transfer = App\Models\FundTransfer::where('company_id', session()->get('company_id'))
                    ->where('to_fund_id', 2)
                    ->where('status', 1)
                    ->sum('transaction_amount');

                $to_head_transfer = App\Models\HeadToHeadTransfer::where('company_id', session()->get('company_id'))
                    ->where('to_fund_id', 2)
                    ->where('status', 1)
                    ->sum('transaction_amount');

                $land_sale = App\Models\LandPayment::where('company_id', Session::get('company_id'))
                    ->where('fund_id', '2')
                    ->sum('amount');

                //=============================== Cash Outflow ==============================//

                $from_fund_transfer = App\Models\FundTransfer::where('company_id', session()->get('company_id'))
                    ->where('from_fund_id', 2)
                    ->where('status', 1)
                    ->sum('transaction_amount');

                $from_head_transfer = App\Models\HeadToHeadTransfer::where('company_id', session()->get('company_id'))
                    ->where('from_fund_id', 2)
                    ->where('status', 1)
                    ->sum('transaction_amount');

                $expense = App\Models\Expense::where('company_id', session()->get('company_id'))
                    ->where('fund_id', 2)
                    ->where('status', 1)
                    ->sum('amount');

                $advance_expense = App\Models\AdvanceExpense::where('company_id', session()->get('company_id'))
                    ->where('status', 1)
                    ->sum('amount');

                $sale_incentive_payment = App\Models\SalesIncentivePayment::where('fund_id', 2)->sum('amount');

                // dd($expense);
                $total_amount =
                    $income +
                    $income_detail +
                    $fund_transfer +
                    $to_head_transfer +
                    $land_sale -
                    ($expense + $advance_expense + $from_fund_transfer + $from_head_transfer + $sale_incentive_payment);
            @endphp

            {{-- <li>
                <h4 class="nav-item d-inline-block pr-4 pt-2 text-bold">Cash</h4>
            </li>
            <li>
                <h4 class="nav-item d-inline-block pr-4 pt-2">: &nbsp; </h4>
            </li>
            <li>
                <h4 class="nav-item d-inline-block pr-4 pt-2 text-bold">{{ $total_amount }}</h4>
            </li> --}}
        @endif
        @if (Session::get('company_id') == 2)
            <li class="nav-item dropdown reminder-bell" style="margin-right:10px">
                <a class="nav-link" href="#">
                    <i class="far fa-bell bell-animate" style="font-size: 20px"></i>
                    <span class="badge badge-danger navbar-badge pulse-badge">{{ $totalReminderCount }}</span>
                </a>

                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg reminder-dropdown">
                    {{-- Vaccine Reminders --}}
                    <span class="dropdown-item dropdown-header text-warning">{{ $vacReminderCount }} টি ভ্যাকসিন
                        রিমাইন্ডার</span>
                    <div class="dropdown-divider"></div>
                    @forelse($latestVaccines as $record)
                        <a href="{{ route('vaccine-record-list') }}" class="dropdown-item reminder-item">
                            <i class="fas fa-syringe mr-2 text-warning"></i>
                            {{ $record->cattel->code ?? 'Cattel' }} –
                            {{ $record->item->name ?? 'Vaccine' }}
                            <br>
                            <small class="text-muted">
                                ভ্যাকসিন তারিখ: {{ \Carbon\Carbon::parse($record->next_apply_date)->format('d M Y') }}
                            </small>
                        </a>
                        <div class="dropdown-divider"></div>
                    @empty
                        <span class="dropdown-item text-center text-muted">কোন ভ্যাকসিন রিমাইন্ডার নেই</span>
                        <div class="dropdown-divider"></div>
                    @endforelse

                    {{-- Stock Reminders --}}
                    <span class="dropdown-item dropdown-header text-danger">{{ $stockReminderCount }} টি স্টক
                        রিমাইন্ডার</span>
                    <div class="dropdown-divider"></div>
                    @forelse($stockReminders as $item)
                        <a href="{{ route('item.index') }}" class="dropdown-item reminder-item">
                            <i class="fas fa-box mr-2 text-danger"></i>
                            {{ $item->name ?? 'Item' }}
                            <br>
                            <small class="text-muted">
                                স্টক: {{ ItemStock::where('item_id', $item->id)->first()->stock ?? 0 }} / ন্যূনতম:
                                {{ $item->minimum_stock }}
                            </small>
                        </a>
                        <div class="dropdown-divider"></div>
                    @empty
                        <span class="dropdown-item text-center text-muted">কোন স্টক রিমাইন্ডার নেই</span>
                    @endforelse
                </div>
            </li>
        @endif




        <li class="nav-item d-none d-sm-inline-block">
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="nav-link">লগআউট</button>
            </form>
        </li>
    </ul>


</nav>
<style>
    /* 🔔 Bell shake */
    @keyframes bellShake {
        0% {
            transform: rotate(0);
        }

        20% {
            transform: rotate(-15deg);
        }

        40% {
            transform: rotate(15deg);
        }

        60% {
            transform: rotate(-10deg);
        }

        80% {
            transform: rotate(10deg);
        }

        100% {
            transform: rotate(0);
        }
    }

    .bell-animate {
        animation: bellShake 2s infinite;
        transform-origin: top center;
    }

    /* 🔴 Badge pulse */
    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.2);
            opacity: .7;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .pulse-badge {
        animation: pulse 1.5s infinite;
    }

    /* ✨ Dropdown item hover effect */
    .reminder-item {
        transition: all 0.3s ease;
    }

    .reminder-item:hover {
        background: #f4f6f9;
        padding-left: 20px;
    }

    /* ✨ Dropdown shadow */
    .reminder-dropdown {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bell = document.querySelector('.reminder-bell > a');
        const dropdown = document.querySelector('.reminder-dropdown');

        bell.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            dropdown.classList.toggle('show');
        });

        // বাইরে click করলে dropdown বন্ধ হবে
        document.addEventListener('click', function() {
            dropdown.classList.remove('show');
        });
    });
</script>
