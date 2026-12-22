<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use PDF;
use Carbon\Carbon;
use App\Models\Bank;
use App\Models\Flat;
use App\Models\Fund;
use App\Models\Item;
use App\Models\Plot;
use App\Models\Road;
use App\Models\Sales;
use App\Models\Stock;
use App\Models\Sector;
use App\Models\Company;
use App\Models\FundLog;
use App\Models\Project;
use App\Models\Customer;
use App\Models\LandSale;
use App\Models\UserType;
use App\Models\FlatFloor;
use App\Models\BankAccount;
use App\Models\Installment;
use App\Models\LandPayment;
use App\Models\PaymentType;
use App\Models\SalesDetails;
use App\Models\SalesPayment;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\LandSaleEmployee;
use App\Models\FundCurrentBalance;
use App\Models\IncentiveStockPerSale;
use App\Models\Investment;
use App\Models\SalesIncentive;
use App\Models\SalesIncentivePayment;
use Illuminate\Support\Facades\DB;
use App\Models\SalesPaymentDetails;
use Illuminate\Support\Facades\Session;

class SalesController extends Controller
{
    public function user_type_index()
    {
        $data['main_menu']      = 'sales';
        $data['child_menu']     = 'user_type';
        $data['user_type']      = UserType::with('company')->get();
        // dd($data['user_type']);

        return view('sales.user_type', $data);
    }

    public function user_type_store(Request $request)
    {
        $request->validate([
            'type'          => 'required',
        ]);
        $model = new UserType();
        $model->type            = $request->post('type');
        $model->company_id      = Session::get('company_id');
        $model->save();

        return redirect()->route('user_type_index')->with('status', 'User Type created!');
    }

    function update_user_type(Request $request)
    {
        $request->validate([
            'type'     => 'required',
        ]);
        //dd($request->post());
        $model = UserType::find($request->post('id'));
        $model->type        = $request->post('type');
        $model->company_id          = Session::get('company_id');
        $model->save();

        return redirect()->route('user_type_index')->with('status', 'User Type updated!');
    }

    public function land_sale_employee()
    {
        $data['main_menu']      = 'sales';
        $data['child_menu']     = 'land_sale_employee';
        $data['user_type']      = UserType::with('company')->where(['company_id' => Session::get('company_id')])->get();
        $data['sale_employees']      = LandSaleEmployee::with('userType', 'head', 'category')->where(['company_id' => Session::get('company_id')])->orderBy('id', 'DESC')->paginate(20);
        $data['land_sale_director'] = LandSaleEmployee::with('userType')
            ->where('company_id', Session::get('company_id'))
            // ->where('director_id', 0)
            // ->where('coordinator_id', 0)
            ->whereHas('userType', function ($query) {
                $query->where('type', 'Director');
            })
            ->get();
        $data['land_sale_coordinator'] = LandSaleEmployee::with('userType')
            ->where('company_id', Session::get('company_id'))
            // ->where('coordinator_id', 0)
            ->whereHas('userType', function ($query) {
                $query->where('type', 'Co-ordinator');
            })
            ->get();
        $invest_code                 = Investment::where('company_id', Session::get('company_id'))->orderByDesc('id')->first();
        if ($invest_code) {
            $data['lastInvestId'] = $invest_code->id;
        }
        $data['categories']          = AccountCategory::get();
        $data['head']                = AccountHead::get();
        return view('sales.land_sale_employee', $data);
    }

    public function land_sale_employee_store(Request $request)
    {
        $request->validate([
            'employee_name' => 'required',
        ]);

        // $lastEmployee = LandSaleEmployee::where('company_id', Session::get('company_id'))->latest()->first();
        // $lastCode = ($lastEmployee) ? $lastEmployee->id : 0;
        // $prefix = "CODE";
        // $nextCode = $lastCode + 1;
        // $EmployeeCode = $prefix . '-' . $nextCode;


        $model = new LandSaleEmployee();
        $model->employee_name = $request->employee_name;
        $model->employee_code = $request->employee_code;
        $model->user_type_id = $request->user_type_id;
        $model->designation = $request->designation;
        $model->email = $request->email;
        $model->mobile_no = $request->mobile_no;
        $model->address = $request->address;
        $model->director_id = $request->director_id;
        $model->coordinator_id = $request->coordinator_id;
        // $model->shareholder_id = $request->shareholder_id;
        $model->date_of_birth = $request->date_of_birth;
        $model->blood_group = $request->blood_group;
        $model->head_id             = $request->head;
        $model->category_id         = $request->category_id;

        if ($request->hasFile('nid')) {
            $newNidName = uniqid('land_sale_employee_nid_') . '.' . $request->nid->extension();
            $request->nid->move(public_path('upload_images/land_sale_employee_nid'), $newNidName);
            $model->nid = $newNidName;
        }

        if ($request->hasFile('employee_photo')) {
            $newPhotoName = uniqid('land_sale_employee_photo_') . '.' . $request->employee_photo->extension();
            $request->employee_photo->move(public_path('upload_images/employee_photo'), $newPhotoName);
            $model->employee_photo = $newPhotoName;
        }

        $model->company_id = Session::get('company_id');
        $model->created_by = auth()->user()->id;
        $model->save();

        return redirect()->route('land_sale_employee')->with('status', 'Land Sale Employee inserted!');
    }

    public function update_land_sale_employee(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'employee_name' => 'required',
        ]);

        $employee = LandSaleEmployee::findOrFail($id);

        if ($request->hasFile('nid')) {
            // Remove existing file if it exists
            if ($employee->nid && file_exists(public_path('upload_images/land_sale_employee_nid/' . $employee->nid))) {
                unlink(public_path('upload_images/land_sale_employee_nid/' . $employee->nid));
            }

            $newNidName = uniqid('land_sale_employee_nid_') . '.' . $request->nid->extension();
            $request->nid->move(public_path('upload_images/land_sale_employee_nid'), $newNidName);
            $employee->nid = $newNidName;
        } elseif ($request->has('remove_image')) {
            $employee->nid = null;
        }

        if ($request->hasFile('employee_photo')) {
            // Remove existing file if it exists
            if ($employee->employee_photo && file_exists(public_path('upload_images/employee_photo/' . $employee->employee_photo))) {
                unlink(public_path('upload_images/employee_photo/' . $employee->employee_photo));
            }

            $newPhotoName = uniqid('land_sale_employee_photo_') . '.' . $request->employee_photo->extension();
            $request->employee_photo->move(public_path('upload_images/employee_photo'), $newPhotoName);
            $employee->employee_photo = $newPhotoName;
        } elseif ($request->has('remove_image')) {
            $employee->employee_photo = null;
        }

        $employee->employee_name = $request->employee_name;
        $employee->employee_code = $request->employee_code;
        $employee->user_type_id = $request->user_type_id;
        $employee->designation = $request->designation;
        $employee->email = $request->email;
        $employee->mobile_no = $request->mobile_no;
        $employee->address = $request->address;
        $employee->director_id = $request->director_id;
        $employee->coordinator_id = $request->coordinator_id;
        // $employee->shareholder_id = $request->shareholder_id;
        $employee->date_of_birth = $request->date_of_birth;
        $employee->blood_group = $request->blood_group;
        $employee->company_id = Session::get('company_id');
        $employee->updated_by = auth()->user()->id;
        $employee->head_id             = $request->head;
        $employee->category_id         = $request->category_id;
        // dd($employee);
        $employee->update();
        IncentiveStockPerSale::where('land_sale_employee_id', $employee->id)->where('company_id', Session::get('company_id'))->update(['head_id' => $employee->head_id]);


        return redirect()->route('land_sale_employee', ['page' => $request->input('page')])
            ->with('success', 'Data updated successfully!');
    }


    public function employeeStatusUpdate($id)
    {
        $model                  = LandSaleEmployee::find($id);

        if ($model->status == 1) {
            $model->status = 2;
            $model->update();
        } else {
            $model->status = 1;
            $model->update();
        }
        $msg = "Status Updated...";

        return redirect()->back()->with('status', $msg);
    }


    public function index(Request $request)
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'invoice-list';
        $sales = Sales::where(['company_id' => Session::get('company_id')])->with('company', 'project', 'sales_details', 'sales_details.item', 'sales_payment', 'sales_payment.payment_details', 'sales_payment.fund')->orderBy('id', 'DESC');
        //dd($sales->sales_payment);
        $where = array();
        if ($request->project_id != null) {
            $where['project_id'] = $request->project_id;
            $sales->where('project_id', '=', $request->project_id);
        }
        if ($request->start_date != null) {
            $where['start_date'] = $request->start_date;
            $sales->where('sales_date', '>=', $request->start_date);
        }
        if ($request->end_date != null) {
            $where['end_date'] = $request->end_date;
            $sales->where('sales_date', '<=', $request->end_date);
        }
        $sales = $sales->paginate(20);
        $sales->appends($where);
        $data['sales']                  = $sales;
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();

        return view('sales.invoice_list', $data);
    }

    public function land_sale_list()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'land_sale_list';
        $data['fund_types']             = Fund::all();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', Session::get('company_id'))->get();
        $data['payment_types']          = PaymentType::get();
        $data['company_name']           = Session::get('company_name');
        $currentDate                    = Carbon::now();
        $startOfWeek = $currentDate->copy()->startOfWeek(Carbon::SATURDAY);
        $endOfWeek = $currentDate->copy()->endOfWeek(Carbon::FRIDAY);
        // $data['landSales'] = LandSale::with('plot','flat', 'customer','land_payments','installment')->where('company_id', Session::get('company_id'))->get();
        // dd($data['landSales']);
        // $data['landSaleCount'] = LandSale::join('installments', 'land_sales.id', '=', 'installments.land_sale_id')
        //     ->where('land_sales.company_id', Session::get('company_id'))
        //     ->whereBetween('installments.installment_date', [$startOfWeek, $endOfWeek])
        //     ->count();
        //     dd($data['landSaleCount']);

        // $data['landSaleColor'] = LandSale::join('installments', 'land_sales.id', '=', 'installments.land_sale_id')
        //     ->where('land_sales.company_id', Session::get('company_id'))
        //     ->whereBetween('installments.installment_date', [$startOfWeek, $endOfWeek])
        //     ->get();

        $data['land_sale_list'] = LandSale::where(['company_id' => Session::get('company_id')])->with('plot', 'flat', 'customer', 'land_payments')->orderBy('id', 'DESC')->get();
        // dd($data['land_sale_list']);
        return view('sales.land_sale_details_list', $data);
    }

    public function sales_related_incentive()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'sales_related_incentive';
        $data['fund_types']             = Fund::all();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', Session::get('company_id'))->get();
        $data['payment_types']          = PaymentType::get();
        $data['company_name']           = Session::get('company_name');
        $data['sales_related_incentive'] = LandSale::where(['company_id' => Session::get('company_id')])->with('incentive', 'director')->orderBy('id', 'DESC')->get();
        // dd($data['sales_related_incentive']);
        return view('sales.sales_related_incentive_list', $data);
    }

    ////// Incentive Payment 

    public function incentive_stock_list()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'incentive_payment_list';
        $data['fund_types']             = Fund::all();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', Session::get('company_id'))->get();
        $data['payment_types']          = PaymentType::get();
        $data['company_name']           = Session::get('company_name');
        $data['incentive_stock']        = IncentiveStockPerSale::with('head', 'employee')->where(['company_id' => Session::get('company_id')])->orderBy('id', 'DESC')->get();
        // dd($data['sales_related_incentive']);
        return view('sales.incentive_stock', $data);
    }

    public function getCoordinatorsByDirector($directorId)
    {
        $salesExecutives = LandSaleEmployee::with('userType')->where('director_id', $directorId)
            ->whereHas('userType', function ($query) {
                $query->where('type', 'Co-ordinator');
            })
            ->get(['id', 'employee_name', 'designation']);
        // dd($salesExecutives);
        return response()->json($salesExecutives);
    }

    public function getShareholdersByCoordinator($directorId, $selectedCoordinatorId)
    {
        $salesExecutives = LandSaleEmployee::with('userType')->where('director_id', $directorId)->where('coordinator_id', $selectedCoordinatorId)
            ->whereHas('userType', function ($query) {
                $query->where('type', 'Shareholder');
            })
            ->get(['id', 'employee_name', 'designation']);
        // dd($salesExecutives);

        return response()->json($salesExecutives);
    }

    public function getShareholdersByDirector($directorId)
    {
        $salesExecutives = LandSaleEmployee::with('userType')->where('director_id', $directorId)
            ->whereHas('userType', function ($query) {
                $query->where('type', 'Shareholder');
            })
            ->get(['id', 'employee_name', 'designation']);
        // dd($salesExecutives);
        return response()->json($salesExecutives);
    }


    public function land_sale_bill_generate($id)
    {
        $land_sale_payment = LandPayment::with('landSale', 'PaymentType')->where('land_sale_id', $id)->first();
        // dd($land_sale_payment);
        return view('sales.bill_generate', compact('land_sale_payment'));
    }


    //Application Form
    public function create_application_form()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'application_form';
        $data['fund_types']             = Fund::all();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', Session::get('company_id'))->get();
        $data['payment_types']          = PaymentType::get();
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();
        $data['plot_data']              = Plot::where(['company_id' => Session::get('company_id')])->with('road', 'sector')->get();
        $data['flat_data']              = Flat::where(['company_id' => Session::get('company_id')])->with('flat_floor')->get();
        $data['land_sale_employee']     = LandSaleEmployee::with('userType')
            ->where('company_id', Session::get('company_id'))
            // ->where('director_id', 0)
            // ->where('coordinator_id', 0)
            ->whereHas('userType', function ($query) {
                $query->where('type', 'Director');
            })
            ->get();
        $data['sales_employee'] = LandSaleEmployee::with('userType')
            ->where('company_id', Session::get('company_id'))
            // ->where('shareholder_id', '!=', 0)
            // ->whereHas('userType', function ($query) {
            //     $query->where('type', '!=', 'Director');
            // })
            ->get();


        return view('sales.create_application_form', $data);
    }


    public function save_application_form(Request $request)
    {
        // dd($request->all());
        \DB::beginTransaction();
        try {
            $coordinatorIds = $request->input('coordinator_id');
            $coordinatorIncentives = $request->input('coordinators_incentive');
            $coordinatorIncentiveAmounts = $request->input('coordinators_incentive_amount');

            $shareholderIds = $request->input('shareholder_id');
            $shareholderIncentives = $request->input('shareholders_incentive');
            $shareholderIncentiveAmounts = $request->input('shareholders_incentive_amount');

            $project_id = $request->project_id;
            $project = Project::where('id', $project_id)->where('company_id', Session::get('company_id'))->select('name')->first();
            $project_name = $project->name;
            $lastLandSale = LandSale::latest()->first();

            // $lastNumber = ($lastLandSale) ? $lastLandSale->id : 0;
            // $prefix = strtoupper(substr($project_name, 0, 5));
            // $nextCustomerId = $lastNumber + 1;
            // $voucherNumber = $prefix . '-' . $nextCustomerId;

            $lastNumber = ($lastLandSale) ? $lastLandSale->id : 0;
            $prefix = strtoupper(substr($project_name, 0, 5));
            $nextCustomerId = $lastNumber + 1;
            $invoiceNumber = $prefix . '-' . $nextCustomerId;

            $lastCode = ($lastLandSale) ? $lastLandSale->id : 0;
            $prefix = "SALE";
            $nextLandSaleCode = $lastCode + 1;
            $landSaleNumber = $prefix . '-' . $nextLandSaleCode;

            $customer = new Customer();
            $customer->company_id = Session::get('company_id');
            $customer->project_id = $request->project_id;
            $customer->customer_code = $request->customer_code;
            $customer->password = bcrypt('12345');
            $customer->customer_name = $request->customer_name;
            $customer->father_name = $request->father_name;
            $customer->mother_name = $request->mother_name;
            $customer->spouse_name = $request->spouse_name;
            $customer->present_mailing_address = $request->present_mailing_address;
            $customer->permanent_address = $request->permanent_address;
            $customer->mobile_no = $request->mobile_no;
            $customer->email = $request->email;
            $customer->nationality = $request->nationality;
            $customer->national_id = $request->national_id;
            $customer->passport_no = $request->passport_no;
            $customer->tin_no = $request->tin_no;
            $customer->office_name = $request->office_name;
            $customer->office_address = $request->office_address;
            $customer->designation = $request->designation;
            $customer->customer_cell = $request->customer_cell;
            $customer->created_by = auth()->user()->id;

            if ($request->type == "Flat") {
                $customer->customer_name_bangla = $request->flat_customer_name_bangla;
                $customer->blood_group = $request->blood_group;
                $customer->date_of_birth = $request->date_of_birth;
                $customer->inheritor = $request->inheritor;
                $customer->inheritor_relation = $request->inheritor_relation;
                $customer->portion_of_share = $request->portion_of_share;
            } else {
                $customer->customer_name_bangla = $request->customer_name_bangla;
                $customer->father_name_bangla = $request->father_name_bangla;
                $customer->mother_name_bangla = $request->mother_name_bangla;
                $customer->spouse_name_bangla = $request->spouse_name_bangla;
                $customer->present_mailing_address_bangla = $request->present_mailing_address_bangla;
                $customer->permanent_address_bangla = $request->permanent_address_bangla;
                $customer->facebook_id = $request->facebook_id;
                $customer->religion = $request->religion;
                $customer->date_of_birth = $request->date_of_birth_plot;
                $customer->nominee_name = $request->nominee_name;
                $customer->nominee_address = $request->nominee_address;
                $customer->nominee_cell = $request->nominee_cell;
                $customer->relation = $request->relation;
                $customer->nominee_date_of_birth = $request->nominee_date_of_birth;
            }

            // File uploads
            if ($request->customer_photo != null) {
                $newImageName = time() . '_customer.' . $request->customer_photo->extension();
                $request->customer_photo->move(public_path('upload_images/customer_photo'), $newImageName);
                $customer->customer_photo = $newImageName;
            }
            if ($request->applicant_signature != null) {
                $newSignature = 'applicant_signature.' . $request->applicant_signature->extension();
                $request->applicant_signature->move(public_path('upload_images/applicant_signature'), $newSignature);
                $customer->applicant_signature = $newSignature;
            }
            if ($request->nominee_photo != null) {
                $newNidName = 'nominee.' . $request->nominee_photo->extension();
                $request->nominee_photo->move(public_path('upload_images/nominee_photo'), $newNidName);
                $customer->nominee_photo = $newNidName;
            }
            $customer->save();
            // dd($customer);

            if ($customer) {
                $land_sale                       =  new LandSale();
                $land_sale->company_id           = Session::get('company_id');
                $land_sale->customer_id          = $customer->id;
                $land_sale->type                 = $request->type;
                if ($request->type == "Flat") {
                    $land_sale->flat_id              = $request->flat_id;
                    $land_sale->flat_total_price     = $request->flat_total_price;
                } else {
                    $land_sale->plot_id              = $request->plot_id;
                    $land_sale->rate_per_katha       = $request->rate_per_katha;
                    $land_sale->rate_per_katha_words = $request->rate_per_katha_words;
                    $land_sale->total_price          = $request->total_price;
                    $land_sale->total_amount_in_words = $request->total_amount_in_words;
                }
                $land_sale->application_date     = $request->application_date;
                $land_sale->invoice_no           = $invoiceNumber;
                // $land_sale->voucher_no           = $voucherNumber;
                $land_sale->land_sale_code       = $landSaleNumber;
                if ($request->paymentOption == "notMade") {
                    $land_sale->booking_money        = $request->installment_booking_money;
                    $land_sale->down_payment         = $request->installment_down_payment;
                    $land_sale->down_payment_word    = $request->installment_down_payment_word;
                    $land_sale->booking_date         = $request->installment_booking_date;
                    $land_sale->initial_payment_made_date = $request->installment_initial_payment_made_date;
                    $land_sale->remaining_amount     = $request->installment_remaining_amount;
                } else {
                    $land_sale->booking_money        = $request->booking_money;
                    $land_sale->down_payment         = $request->down_payment;
                    $land_sale->down_payment_word    = $request->down_payment_word;
                    $land_sale->booking_date         = $request->booking_date;
                    $land_sale->initial_payment_made_date = $request->initial_payment_made_date;
                    $land_sale->remaining_amount     = $request->remaining_amount;
                    // $land_sale->remaining_amount_date = $request->remaining_amount_date;
                }
                $land_sale->payment_option               = $request->paymentOption;
                $land_sale->director_id                  = $request->director_id;
                $land_sale->directors_incentive          = $request->directors_incentive;
                $land_sale->directors_incentive_amount   = $request->directors_incentive_amount;
                $land_sale->directors_left_amount        = $request->directors_left_amount;
                $land_sale->created_by           = auth()->user()->id;
                //  dd($land_sale);
                $land_sale->save();

                $payment = null;
                $initial_payment = null;

                $lastLandSalePayment = LandPayment::latest()->first();

                $lastNumber = ($lastLandSalePayment) ? $lastLandSalePayment->id : 0;
                $prefix = strtoupper(substr($project_name, 0, 5));
                $nextCustomerId = $lastNumber + 1;
                $voucherPaymentNumber = $prefix . '-' . $nextCustomerId;

                if ($land_sale->payment_option == "notMade") {
                    // dd('iuydfiyi');
                    $installment                    = new Installment();
                    $installment->land_sale_id      = $land_sale->id;
                    $installment->type                 = $request->type;
                    $installment->monthly_installment  = $request->monthly_installment;
                    $installment->total_installment_number  = $request->total_installment_number;
                    $installment->initial_payment  = $request->down_payment + $request->booking_money;
                    $installment->company_id  = Session::get('company_id');
                    $installment->created_by           = auth()->user()->id;
                    // dd($installment);
                    $installment->save();


                    $payment                        = new LandPayment();
                    $payment->land_sale_id          = $land_sale->id;
                    $payment->voucher_no            = $voucherPaymentNumber;
                    $payment->project_id            = $request->project_id;
                    $payment->remarks               = $request->note_installment;
                    $payment->payment_type_id       = $request->installment_payment_type_id;
                    $payment->booking_cheque_no     = $request->installment_booking_cheque_no;
                    $payment->down_payment_cheque_no = $request->installment_down_payment_cheque_no;
                    $payment->fund_id               = $request->installment_fund_id;
                    $payment->bank_id               = $request->installment_bank_id;
                    $payment->account_id            = $request->installment_account_id;
                    $payment->amount                = $request->installment_down_payment + $request->installment_booking_money;
                    $payment->pay_date              = $request->installment_initial_payment_made_date;
                    $payment->payment_option        = $request->paymentOption;
                    $payment->company_id            = Session::get('company_id');
                    $payment->save();


                    $fund_log                       = new FundLog();
                    $fund_log->company_id           = Session::get('company_id');
                    $fund_log->fund_id              = $request->installment_fund_id;
                    $fund_log->type                 = '1';
                    $fund_log->amount               = $request->installment_down_payment + $request->installment_booking_money;
                    if ($request->type == "Flat") {
                        $fund_log->transection_type     = 'flat_sale';
                    } else {
                        $fund_log->transection_type     = 'plot_sale';
                    }
                    $fund_log->transection_date     = $request->installment_initial_payment_made_date;
                    $fund_log->status               = '1';
                    $fund_log->created_by           = auth()->user()->id;
                    $fund_log->save();


                    $bankAccount = BankAccount::where('id', $payment->account_id)->first();
                    if ($bankAccount) {
                        $bankAccount->current_balance += (float)$land_sale->down_payment + (float)$land_sale->booking_money;
                        $bankAccount->update();
                        $bank_fund = FundCurrentBalance::where(['fund_id' => $payment->fund_id, 'status' => 1])->where('bank_id', $payment->bank_id)->first();
                        if ($bank_fund) {
                            $bank_fund->amount +=   $land_sale->down_payment + $land_sale->booking_money;
                            $bank_fund->updated_by = auth()->user()->id;
                            $bank_fund->update();
                        } else {
                            $fund_current_balance = new FundCurrentBalance();
                            $fund_current_balance->fund_id = $payment->fund_id;
                            $fund_current_balance->bank_id = $payment->bank_id;
                            $fund_current_balance->company_id = Session::get('company_id');
                            $fund_current_balance->amount = $land_sale->down_payment + $land_sale->booking_money;
                            $fund_current_balance->status = '1';
                            $fund_current_balance->created_by = auth()->user()->id;
                            $fund_current_balance->save();
                        }
                    } else {
                        $fund = FundCurrentBalance::where(['fund_id' => $payment->fund_id, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                        if ($fund != null) {
                            $fund->amount +=   $land_sale->down_payment + $land_sale->booking_money;
                            $fund->updated_by = auth()->user()->id;
                            // dd($fund);
                            $fund->update();
                        } else {
                            $fund_current_balance             = new FundCurrentBalance();
                            $fund_current_balance->fund_id    = $payment->fund_id;
                            $fund_current_balance->company_id = Session::get('company_id');
                            $fund_current_balance->amount =   $payment->amount;
                            $fund_current_balance->status     = '1';
                            $fund_current_balance->created_by = auth()->user()->id;
                            $fund_current_balance->save();
                        }
                    }
                } else {
                    // dd('fgfdg');
                    $initial_payment                        = new LandPayment();
                    $initial_payment->land_sale_id          = $land_sale->id;
                    $initial_payment->project_id            = $request->project_id;
                    $initial_payment->voucher_no            = $voucherPaymentNumber;
                    $initial_payment->remarks               = $request->note;
                    $initial_payment->payment_type_id       = $request->payment_type_id;
                    $initial_payment->booking_cheque_no     = $request->booking_cheque_no;
                    $initial_payment->down_payment_cheque_no = $request->down_payment_cheque_no;
                    // $initial_payment->remaining_amount_cheque_no = $request->remaining_amount_cheque_no;
                    $initial_payment->fund_id               = $request->fund_id;
                    $initial_payment->bank_id               = $request->bank_id;
                    $initial_payment->account_id            = $request->account_id;
                    $initial_payment->amount                = $land_sale->down_payment + $land_sale->booking_money;
                    $initial_payment->pay_date              = $request->initial_payment_made_date;
                    $initial_payment->payment_option        = $request->paymentOption;
                    $initial_payment->company_id            = Session::get('company_id');
                    $initial_payment->save();
                    // dd($initial_payment);


                    $initial_fund_log                       = new FundLog();
                    $initial_fund_log->company_id           = Session::get('company_id');
                    $initial_fund_log->fund_id              = $request->fund_id;
                    $initial_fund_log->type                 = '1';
                    $initial_fund_log->amount               = $request->down_payment + $request->booking_money;
                    if ($request->type == "Flat") {
                        $initial_fund_log->transection_type     = 'flat_sale';
                    } else {
                        $initial_fund_log->transection_type     = 'plot_sale';
                    }
                    $initial_fund_log->transection_date     = $request->initial_payment_made_date;
                    $initial_fund_log->status               = '1';
                    $initial_fund_log->created_by           = auth()->user()->id;
                    $initial_fund_log->save();
                    // dd($initial_fund_log);


                    $bankAccount = BankAccount::where('id', $initial_payment->account_id)->first();
                    if ($bankAccount) {
                        $bankAccount->current_balance += (float)$land_sale->down_payment + (float)$land_sale->booking_money;
                        $bankAccount->update();
                        $bank_fund = FundCurrentBalance::where(['fund_id' => $initial_payment->fund_id, 'status' => 1])->where('bank_id', $initial_payment->bank_id)->first();
                        if ($bank_fund) {
                            $bank_fund->amount +=   $land_sale->down_payment + $land_sale->booking_money;
                            $bank_fund->updated_by = auth()->user()->id;
                            $bank_fund->update();
                        } else {
                            $initial_fund_current_balance = new FundCurrentBalance();
                            $initial_fund_current_balance->fund_id = $initial_payment->fund_id;
                            $initial_fund_current_balance->bank_id = $initial_payment->bank_id;
                            $initial_fund_current_balance->company_id = Session::get('company_id');
                            $initial_fund_current_balance->amount = $land_sale->down_payment + $land_sale->booking_money;
                            $initial_fund_current_balance->status = '1';
                            $initial_fund_current_balance->created_by = auth()->user()->id;
                            $initial_fund_current_balance->save();
                        }
                    } else {
                        $initial_fund = FundCurrentBalance::where(['fund_id' => $initial_payment->fund_id, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
                        if ($initial_fund != null) {
                            $initial_fund->amount +=   $land_sale->down_payment + $land_sale->booking_money;
                            $initial_fund->updated_by = auth()->user()->id;
                            $initial_fund->update();
                        } else {
                            $initial_fund_current_balance             = new FundCurrentBalance();
                            $initial_fund_current_balance->fund_id    = $initial_payment->fund_id;
                            $initial_fund_current_balance->company_id = Session::get('company_id');
                            $initial_fund_current_balance->amount =   $land_sale->down_payment + $land_sale->booking_money;
                            $initial_fund_current_balance->status     = '1';
                            $initial_fund_current_balance->created_by = auth()->user()->id;
                            $initial_fund_current_balance->save();
                        }
                    }
                }

                $shareholders = $request->input('shareholder_id');
                $coordinators = $request->input('coordinator_id');
                $director = $request->input('director_id');
                if ($shareholders && $coordinators) {
                    foreach ($shareholders as $index => $shareholderId) {
                        $coordinatorIndex = $index < count($coordinators) ? $index : count($coordinators) - 1;
                        $coordinatorId = $coordinators[$coordinatorIndex];

                        if ($payment || $initial_payment) {
                            // dd('yut');
                            $paymentAmount = $initial_payment->amount ?? $payment->amount ?? 0;
                            $incentive = new SalesIncentive();
                            $incentive->land_sale_id = $land_sale->id;
                            $incentive->director_id = $request->input('director_id');
                            $incentive->directors_incentive = $request->input('directors_incentive');
                            $incentive->directors_incentive_amount = $request->input('directors_incentive_amount');
                            $incentive->directors_left_amount = $request->input('directors_left_amount');

                            $incentive->coordinator_id = $coordinatorId;
                            $incentive->coordinators_incentive = $request->input('coordinators_incentive')[$coordinatorIndex];
                            $incentive->coordinators_incentive_amount = $request->input('coordinators_incentive_amount')[$coordinatorIndex];

                            $incentive->shareholder_id = $shareholderId;
                            $incentive->shareholders_incentive = $request->input('shareholders_incentive')[$index];
                            $incentive->shareholders_incentive_amount = $request->input('shareholders_incentive_amount')[$index];

                            $incentive->director_per_sales_incentive = ($incentive->directors_incentive / 100) * $paymentAmount;
                            $incentive->coordinator_per_sales_incentive = ($incentive->coordinators_incentive / 100) * $incentive->director_per_sales_incentive;
                            $incentive->shareholder_per_sales_incentive = ($incentive->shareholders_incentive / 100) * $incentive->director_per_sales_incentive;

                            $incentive->company_id = Session::get('company_id');
                            $incentive->created_by = auth()->user()->id;

                            $incentive->save();
                        }
                    }
                } elseif ($director && $shareholders) {
                    foreach ($shareholders as $index => $shareholderId) {

                        if ($payment || $initial_payment) {
                            // dd('sdfsdfs');
                            $paymentAmount = $initial_payment->amount ?? $payment->amount ?? 0;
                            $s_incentive = new SalesIncentive();
                            $s_incentive->land_sale_id = $land_sale->id;
                            $s_incentive->director_id = $request->input('director_id');
                            $s_incentive->directors_incentive = $request->input('directors_incentive');
                            $s_incentive->directors_incentive_amount = $request->input('directors_incentive_amount');
                            $s_incentive->directors_left_amount = $request->input('directors_left_amount');

                            $s_incentive->shareholder_id = $shareholderId;
                            $s_incentive->shareholders_incentive = $request->input('shareholders_incentive')[$index];
                            $s_incentive->shareholders_incentive_amount = $request->input('shareholders_incentive_amount')[$index];

                            $s_incentive->director_per_sales_incentive = ($s_incentive->directors_incentive / 100) * $paymentAmount;
                            $s_incentive->shareholder_per_sales_incentive = ($s_incentive->shareholders_incentive / 100) * $s_incentive->director_per_sales_incentive;

                            $s_incentive->company_id = Session::get('company_id');
                            $s_incentive->created_by = auth()->user()->id;

                            $s_incentive->save();
                        }
                    }
                } elseif ($director && $coordinators) {
                    foreach ($coordinators as $index => $coordinatorId) {

                        if ($payment || $initial_payment) {
                            // dd('fdgdrgf');
                            $paymentAmount = $initial_payment->amount ?? $payment->amount ?? 0;
                            $coordinator_incentive = new SalesIncentive();
                            $coordinator_incentive->land_sale_id = $land_sale->id;
                            $coordinator_incentive->director_id = $request->input('director_id');
                            $coordinator_incentive->directors_incentive = $request->input('directors_incentive');
                            $coordinator_incentive->directors_incentive_amount = $request->input('directors_incentive_amount');
                            $coordinator_incentive->directors_left_amount = $request->input('directors_left_amount');

                            $coordinator_incentive->coordinator_id = $coordinatorId;
                            $coordinator_incentive->coordinators_incentive = $request->input('coordinators_incentive');
                            $coordinator_incentive->coordinators_incentive_amount = $request->input('coordinators_incentive_amount');

                            $coordinator_incentive->director_per_sales_incentive = ($coordinator_incentive->directors_incentive / 100) * $paymentAmount;
                            $coordinator_incentive->coordinator_per_sales_incentive = ($coordinator_incentive->coordinators_incentive / 100) * $coordinator_incentive->director_per_sales_incentive;

                            $coordinator_incentive->company_id = Session::get('company_id');
                            $coordinator_incentive->created_by = auth()->user()->id;

                            $coordinator_incentive->save();
                        }
                    }
                } else {

                    if ($payment || $initial_payment) {
                        // dd('sdfsdfs');
                        $paymentAmount = $initial_payment->amount ?? $payment->amount ?? 0;
                        $director_incentive = new SalesIncentive();
                        $director_incentive->land_sale_id = $land_sale->id;
                        $director_incentive->director_id = $request->input('director_id');
                        $director_incentive->directors_incentive = $request->input('directors_incentive');
                        $director_incentive->directors_incentive_amount = $request->input('directors_incentive_amount');

                        $director_incentive->director_per_sales_incentive = ($director_incentive->directors_incentive / 100) * $paymentAmount;

                        $director_incentive->directors_left_amount = $request->input('directors_incentive_amount');
                        $director_incentive->company_id = Session::get('company_id');
                        $director_incentive->created_by = auth()->user()->id;

                        $director_incentive->save();
                    }
                }

                $data = SalesIncentive::where('land_sale_id', $land_sale->id)->get();

                $directorData = $data->map(function ($item) {
                    return [
                        'id' => $item->director_id,
                        'per_sales_incentive' => $item->director_per_sales_incentive,
                    ];
                })->unique('id')->values();

                $coordinatorData = $data->map(function ($item) {
                    return [
                        'id' => $item->coordinator_id,
                        'per_sales_incentive' => $item->coordinator_per_sales_incentive,
                    ];
                })->unique('id')->values();

                $shareholderData = $data->map(function ($item) {
                    return [
                        'id' => $item->shareholder_id,
                        'per_sales_incentive' => $item->shareholder_per_sales_incentive,
                    ];
                })->unique('id')->values();

                $allData = [
                    ['role' => 'director', 'data' => $directorData],
                    ['role' => 'coordinator', 'data' => $coordinatorData],
                    ['role' => 'shareholder', 'data' => $shareholderData],
                ];

                foreach ($allData as $roleData) {
                    foreach ($roleData['data'] as $item) {
                        $landSaleEmployee = LandSaleEmployee::where('id', $item['id'])->first();

                        if ($landSaleEmployee) {
                            $existingEntry = IncentiveStockPerSale::where('land_sale_employee_id', $landSaleEmployee->id)->first();

                            if ($existingEntry) {
                                $existingEntry->update([
                                    'incentive_amount' => $existingEntry->incentive_amount + $item['per_sales_incentive'],
                                ]);
                            } else {
                                IncentiveStockPerSale::create([
                                    'head_id' => $landSaleEmployee->head_id,
                                    'land_sale_employee_id' => $landSaleEmployee->id,
                                    'incentive_amount' => $item['per_sales_incentive'],
                                    'company_id' => Session::get('company_id'),
                                    'created_by' => auth()->user()->id,
                                ]);
                            }
                        }
                    }
                }
            }
            DB::commit();
            $msg = "Land Sale application data Inserted.";
            return view('sales.voucher', compact('land_sale', 'payment', 'initial_payment'))->with('status', $msg);
        } catch (\Exception  $e) {
            dd($e);
            DB::rollBack();
            dd($e->getMessage());
        }
    }


    public function getProjectsByType(Request $request)
    {
        $type = $request->type;
        $projects = [];

        if ($type === 'Flat') {
            $projects = Flat::with('flat_floor.project')
                ->get()
                ->pluck('flat_floor.project.name', 'flat_floor.project.id')
                ->unique();
        } elseif ($type === 'Plot') {
            $projects = Plot::with('road.sector.project')
                ->get()
                ->pluck('road.sector.project.name', 'road.sector.project.id')
                ->unique();
        }

        return response()->json($projects);
    }


    public function getPlot(Request $request)
    {
        $projectId = $request->project_id;

        $plots = Plot::distinct()->whereHas('road.sector', function ($query) use ($projectId) {
            $query->where('project_id', $projectId);
        })
            ->where('company_id', Session::get('company_id'))
            ->get();
        // dd($plots);
        return response()->json($plots);
    }

    public function getFlat(Request $request)
    {
        $projectId = $request->project_id;

        $flats = Flat::distinct()->whereHas('flat_floor', function ($query) use ($projectId) {
            $query->where('project_id', $projectId);
        })
            ->where('company_id', Session::get('company_id'))
            ->get();
        // dd($flats);
        return response()->json($flats);
    }

    public function getPlotData(Request $request)
    {
        $plotId = $request->plot_id;
        $plots = Plot::with('road', 'sector')->where('company_id', Session::get('company_id'))->where('id', $plotId)->first();
        // dd($plots);
        if ($plots) {
            return response()->json($plots);
        }
        return response()->json([]);
    }

    public function getFlatData(Request $request)
    {
        $flatId = $request->flat_id;
        $flats = Flat::with('flat_floor')->where('company_id', Session::get('company_id'))->where('id', $flatId)->first();
        // dd($flats);
        if ($flats) {
            return response()->json($flats);
        }
        return response()->json([]);
    }

    public function getAccountBranch(Request $request)
    {
        $accountId = $request->account_id;
        $branch = BankAccount::where('company_id', Session::get('company_id'))->where('id', $accountId)->first();
        // dd($plots);
        if ($branch) {
            return response()->json($branch);
        }
        return response()->json([]);
    }

    public function store_land_sale_payment(Request $request)
    {
        // return $request->all();

        $project_id = LandPayment::with('landSale')->where('land_sale_id', $request->land_sale_id )->first();
        $project = Project::where('id', $project_id->project_id)->where('company_id', Session::get('company_id'))->select('name')->first();
        // dd($project);
        $project_name = $project->name;

        $lastLandSalePayment = LandPayment::latest()->first();

        $lastNumber = ($lastLandSalePayment) ? $lastLandSalePayment->id : 0;
        $prefix = strtoupper(substr($project_name, 0, 5));
        $nextCustomerId = $lastNumber + 1;
        $voucherNumber = $prefix . '-' . $nextCustomerId;

        $model                      = new LandPayment();
        $model->voucher_no          = $lastLandSalePayment;
        $model->company_id          = Session::get('company_id');
        $model->land_sale_id        = $request->land_sale_id;
        $model->project_id          = $project_id->project_id;
        $model->remarks             = $request->remarks;
        $model->payment_type_id     = $request->payment_type_id;
        $model->remaining_amount_cheque_no = $request->remaining_amount_cheque_no;
        $model->pay_date            = $request->pay_date;
        $model->fund_id             = $request->fund_id;
        $model->bank_id             = $request->bank_id;
        $model->account_id          = $request->account_id;
        $model->amount              = $request->amount;
        $model->payment_option      = $request->payment_option;
        // $model->payment_month       = $request->payment_month;
        $model->created_by          = auth()->user()->id;
        $model->save();

        if ($model->payment_option == 'notMade') {
            // dd('dfsdfsd');
            $installment                   = Installment::where('land_sale_id', $request->land_sale_id)->where('company_id', Session::get('company_id'))->first();
            // $installment->installment_date = $request->installment_date;
            $installment->total_installment_number -= 1;
            $installment->update();
        }
        if ($model->payment_option == 'initial') {
            // dd('dsfsef');
            $land                   = LandSale::where('id', $request->land_sale_id)->where('company_id', Session::get('company_id'))->first();
            $land->remaining_amount_date            = $request->pay_date;
            $land->remaining_amount -= $request->amount;
            $land->update();
        }

        if ($model->amount) {
            $sales_incentive = SalesIncentive::where('land_sale_id', $model->land_sale_id)->get();

            foreach ($sales_incentive as $incentive) {
                $directorPerSalesIncentive = ($incentive->directors_incentive / 100) * $model->amount;
                $coordinatorPerSalesIncentive = ($incentive->coordinators_incentive / 100) * $directorPerSalesIncentive;
                $shareholderPerSalesIncentive = ($incentive->shareholders_incentive / 100) * $directorPerSalesIncentive;

                $incentive->director_per_sales_incentive += $directorPerSalesIncentive;
                $incentive->coordinator_per_sales_incentive += $coordinatorPerSalesIncentive;
                $incentive->shareholder_per_sales_incentive += $shareholderPerSalesIncentive;

                $incentive->update();
            }
        }

        $data = SalesIncentive::where('land_sale_id',  $model->land_sale_id)->get();
        // dd($data);

        $directorData = $data->map(function ($item) {
            return [
                'id' => $item->director_id,
                'per_sales_incentive' => $item->director_per_sales_incentive,
            ];
        })->unique('id')->values();

        $coordinatorData = $data->map(function ($item) {
            return [
                'id' => $item->coordinator_id,
                'per_sales_incentive' => $item->coordinator_per_sales_incentive,
            ];
        })->unique('id')->values();

        $shareholderData = $data->map(function ($item) {
            return [
                'id' => $item->shareholder_id,
                'per_sales_incentive' => $item->shareholder_per_sales_incentive,
            ];
        })->unique('id')->values();

        $allData = [
            ['role' => 'director', 'data' => $directorData],
            ['role' => 'coordinator', 'data' => $coordinatorData],
            ['role' => 'shareholder', 'data' => $shareholderData],
        ];

        foreach ($allData as $roleData) {
            foreach ($roleData['data'] as $item) {
                $landSaleEmployee = LandSaleEmployee::where('id', $item['id'])->first();
                // dd($landSaleEmployee);
                if ($landSaleEmployee) {
                    $existingEntry = IncentiveStockPerSale::where('land_sale_employee_id', $landSaleEmployee->id)->first();

                    if ($existingEntry) {
                        $existingEntry->update([
                            'incentive_amount' => $existingEntry->incentive_amount + $item['per_sales_incentive'],
                        ]);
                    } else {
                        IncentiveStockPerSale::create([
                            'head_id' => $landSaleEmployee->head_id,
                            'land_sale_employee_id' => $landSaleEmployee->id,
                            'incentive_amount' => $item['per_sales_incentive'],
                            'company_id' => Session::get('company_id'),
                            'created_by' => auth()->user()->id,
                        ]);
                    }
                }
            }
        }


        $bankAccount = BankAccount::where('id', $model->account_id)->first();
        if ($bankAccount) {
            $bankAccount->current_balance += (float)$model->amount;
            $bankAccount->update();
            $bank_fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'status' => 1])->where('bank_id', $model->bank_id)->first();
            if ($bank_fund) {
                $bank_fund->amount +=   $model->amount;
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
            $fund = FundCurrentBalance::where(['fund_id' => $model->fund_id, 'company_id' => Session::get('company_id'), 'status' => 1])->first();
            if ($fund != null) {
                $fund->amount +=   $model->amount;
                $fund->updated_by = auth()->user()->id;
                // dd($fund);
                $fund->update();
            } else {
                $fund_current_balance             = new FundCurrentBalance();
                $fund_current_balance->fund_id    = $model->fund_id;
                $fund_current_balance->company_id = Session::get('company_id');
                $fund_current_balance->amount =   $model->amount;
                $fund_current_balance->status     = '1';
                $fund_current_balance->created_by = auth()->user()->id;
                $fund_current_balance->save();
            }
        }


        $msg = "Payment Data Inserted.";
        return view('sales.general_payslip', compact('model'));
    }

    public function paid_installment_list()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'paid_installment_list';
        $data['fund_types']             = Fund::all();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', Session::get('company_id'))->get();
        $data['payment_types']          = PaymentType::get();
        $data['company_name']           = Session::get('company_name');

        $data['paid_installment_list'] = LandPayment::where(['company_id' => Session::get('company_id')])->with('landSale', 'fund', 'bank', 'account', 'PaymentType')->orderBy('id', 'DESC')->get();

        return view('sales.pay_installment_list', $data);
    }

    public function payment_credit_voucher($id)
    {
        $land_sale_payment = LandPayment::where(['company_id' => Session::get('company_id')])->with('landSale', 'fund', 'bank', 'account', 'PaymentType')->where('id', $id)->first();
        // dd($land_sale_payment);
        return view('sales.payment_credit_voucher', compact('land_sale_payment'));
    }

    public function sale_payment_money_receipt($id)
    {
        $model = LandPayment::where(['company_id' => Session::get('company_id')])->with('landSale', 'fund', 'bank', 'account', 'PaymentType')->where('id', $id)->first();
        // dd($model);
        return view('sales.sale_payment_money_receipt', compact('model'));
    }

    public function installment_statement()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'installment_statement';
        $data['fund_types']             = Fund::all();
        $data['banks']                  = Bank::get();
        $data['accounts']               = BankAccount::where('company_id', Session::get('company_id'))->get();
        $data['payment_types']          = PaymentType::get();
        $data['company_name']           = Session::get('company_name');
        $data['customers']              = Customer::where('company_id', Session::get('company_id'))->get();
        $data['projects']               = Project::where('company_id', Session::get('company_id'))->get();
        $data['plots']                  = Plot::where('company_id', Session::get('company_id'))->get();


        $data['installment_statement'] = LandPayment::where(['company_id' => Session::get('company_id')])->with('landSale', 'fund', 'bank', 'account', 'PaymentType')->orderBy('id', 'DESC')->get();

        return view('sales.installment_statement', $data);
    }

    public function customerStatement(Request $request)
    {
        $customer_id = $request->customer_id;

        $start_date  = $request->start_date;
        $end_date    = $request->end_date;

        $customer       = Customer::where('id', $request->customer_id)->first();

        $query          = LandSale::where('customer_id', $customer_id)->where('company_id', Session::get('company_id'))->first();
        $installment    = Installment::where('land_sale_id', $query->id)->first();
        // dd($installment);

        $installment_date    = Carbon::parse($installment->installment_date);
        $installment_number  = $installment->total_installment_number;

        $payments = LandPayment::where('land_sale_id', $query->id)->where('payment_option', 'installment')->get();
        $company  = Company::where('id', Session::get('company_id'))->first();

        return view('sales.installment_statement_list', compact('query', 'installment_date', 'installment', 'installment_number', 'payments', 'company', 'customer'));
    }

    //Sector
    public function sector()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'sector';
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();
        // dd($data['project_data']);
        $data['sectors']      = Sector::with('project')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        return view('sales.sector', $data);
    }

    public function save_sector(Request $request)
    {
        $request->validate([
            'sector_name'          => 'required',
            'project_id'         => 'required',
        ]);

        $model = new Sector();
        $model->sector_name                = $request->post('sector_name');
        $model->project_id                = $request->post('project_id');
        $model->created_by                = auth()->user()->id;
        $model->company_id           = Session::get('company_id');
        $model->save();

        $msg = "Sector Inserted.";

        return redirect()->route('sector')->with('status', $msg);
    }

    public function update_sector(Request $request, $id)
    {
        // dd($request);
        $request->validate([
            'sector_name' => 'required',
            'project_id' => 'required',
        ]);

        $model = Sector::findOrFail($id);
        $model->sector_name = $request->sector_name;
        $model->project_id = $request->project_id;
        $model->updated_by = auth()->user()->id;
        $model->save();

        $msg = "Sector Updated.";
        return redirect()->route('sector')->with('status', $msg);
    }


    public function sector_delete($id)
    {
        $sector_id = Sector::find($id);
        // dd($sector_id);
        $sector_id->delete();
        return redirect()->route('sector')->with('status', 'Sector Deleted Successfully');
    }

    //Road
    public function road()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'road';
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();
        $data['sectors']      = Sector::with('project')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        $data['roads']      = Road::with('sector')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        return view('sales.road', $data);
    }

    public function save_road(Request $request)
    {
        $request->validate([
            'road_name'          => 'required',
            'sector_id'         => 'required',
            'road_size'         => 'required',
        ]);


        $model = new Road();
        $model->road_name                = $request->post('road_name');
        $model->road_size                = $request->post('road_size');
        $model->sector_id                = $request->post('sector_id');
        $model->created_by               = auth()->user()->id;
        $model->company_id               = Session::get('company_id');
        $model->save();

        $msg = "Road Inserted.";

        return redirect()->route('road')->with('status', $msg);
    }

    public function update_road(Request $request, $id)
    {
        // dd($request);
        $request->validate([
            'road_name' => 'required',
            'road_size' => 'required',
            'sector_id' => 'required',
        ]);

        $model = Road::findOrFail($id);
        $model->road_name = $request->road_name;
        $model->road_size = $request->road_size;
        $model->sector_id = $request->sector_id;
        $model->updated_by = auth()->user()->id;
        $model->save();

        $msg = "Road Updated.";
        return redirect()->route('road')->with('status', $msg);
    }

    public function road_delete($id)
    {
        $road_id = Road::find($id);
        // dd($road_id);
        $road_id->delete();
        return redirect()->route('road')->with('status', 'Road Deleted Successfully');
    }

    //Plot
    public function plot()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'plot';
        $data['sectors']      = Sector::with('project')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        $data['roads']      = Road::with('sector')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        $data['plots']      = Plot::with('road')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        return view('sales.plot', $data);
    }

    public function getSectorWiseRoad(Request $request)
    {
        $sectorId = $request->sector_id;
        $roads = Road::distinct()->where('company_id', Session::get('company_id'))->where('sector_id', $sectorId)->get();

        if ($roads) {
            return response()->json($roads);
        }

        return response()->json([]);
    }


    public function save_plot(Request $request)
    {
        $request->validate([
            'plot_no'          => 'required',
            'road_id'         => 'required',
            'sector_id'         => 'required',
        ]);

        $model = new Plot();
        $model->plot_no                  = $request->post('plot_no');
        $model->road_id                  = $request->post('road_id');
        $model->sector_id                  = $request->post('sector_id');
        $model->block_no                  = $request->post('block_no');
        $model->measurement               = $request->post('measurement');
        $model->facing                    = $request->post('facing');
        $model->plot_size                  = $request->post('plot_size');
        $model->plot_type                  = $request->post('plot_type');
        $model->company_id               = Session::get('company_id');
        $model->created_by               = auth()->user()->id;
        $model->save();

        $msg = "Plot Inserted.";

        return redirect()->route('plot')->with('status', $msg);
    }

    public function update_plot(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'plot_no'   => 'required',
            'road_id'   => 'required',
            'sector_id' => 'required',
        ]);

        $model = Plot::findOrFail($id);
        $model->plot_no                  = $request->post('plot_no');
        $model->road_id                  = $request->post('road_id');
        $model->sector_id                  = $request->post('sector_id');
        $model->block_no                  = $request->post('block_no');
        $model->measurement               = $request->post('measurement');
        $model->facing                    = $request->post('facing');
        $model->plot_size                  = $request->post('plot_size');
        $model->plot_type                  = $request->post('plot_type');
        $model->company_id               = Session::get('company_id');
        $model->updated_by = auth()->user()->id;
        $model->save();

        $msg = "Plot Updated.";
        return redirect()->route('plot')->with('status', $msg);
    }


    public function plot_delete($id)
    {
        $plot_id = Plot::find($id);
        // dd($road_id);
        $plot_id->delete();
        return redirect()->route('plot')->with('status', 'Plot Deleted Successfully');
    }


    //Floor
    public function flat_floor()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'flat_floor';
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->get();
        $data['flat_floors']      = FlatFloor::with('project')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        return view('sales.flat_floor', $data);
    }

    // public function getSectorWiseRoad(Request $request)
    // {
    //     $sectorId = $request->sector_id;
    //     $roads = Road::distinct()->where('company_id', Session::get('company_id'))->where('sector_id', $sectorId)->get();

    //     if ($roads) {
    //         return response()->json($roads);
    //     }

    //     return response()->json([]);
    // }


    public function save_flat_floor(Request $request)
    {
        $request->validate([
            'floor_no'          => 'required',
            'project_id'         => 'required',
        ]);

        $model = new FlatFloor();
        $model->floor_no                  = $request->post('floor_no');
        $model->project_id                  = $request->post('project_id');
        $model->company_id               = Session::get('company_id');
        $model->created_by               = auth()->user()->id;
        $model->save();

        $msg = "Floor Inserted.";

        return redirect()->route('flat_floor')->with('status', $msg);
    }

    public function update_flat_floor(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'floor_no'          => 'required',
            'project_id'         => 'required',
        ]);

        $model = FlatFloor::findOrFail($id);
        $model->floor_no                 = $request->post('floor_no');
        $model->project_id               = $request->post('project_id');
        $model->company_id               = Session::get('company_id');
        $model->updated_by               = auth()->user()->id;
        $model->update();

        $msg = "Floor Updated.";
        return redirect()->route('flat_floor')->with('status', $msg);
    }


    //Flat
    public function flat()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'flat';
        $data['flat_floors']      = FlatFloor::with('project')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        $data['flats']      = Flat::with('flat_floor')->where('company_id', Session::get('company_id'))->orderByDesc('id')->get();
        return view('sales.flats', $data);
    }

    public function save_flat(Request $request)
    {
        $request->validate([
            'flat_no'            => 'required',
            'flat_size'          => 'required',
            'flat_floor_id'       => 'required',
        ]);

        $model = new Flat();
        $model->flat_no                  = $request->post('flat_no');
        $model->flat_floor_id            = $request->post('flat_floor_id');
        $model->flat_size                = $request->post('flat_size');
        $model->company_id               = Session::get('company_id');
        $model->created_by               = auth()->user()->id;
        $model->save();

        $msg = "Flat Inserted.";

        return redirect()->route('flat')->with('status', $msg);
    }

    public function update_flat(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'flat_no'            => 'required',
            'flat_size'          => 'required',
            'flat_floor_id'       => 'required',
        ]);

        $model = Flat::findOrFail($id);
        $model->flat_no                  = $request->post('flat_no');
        $model->flat_floor_id            = $request->post('flat_floor_id');
        $model->flat_size                = $request->post('flat_size');
        $model->company_id               = Session::get('company_id');
        $model->updated_by               = auth()->user()->id;
        $model->update();

        $msg = "Flat Updated.";
        return redirect()->route('flat')->with('status', $msg);
    }

    public function print(Request $request)
    {
        $sales = Sales::where(['company_id' => Session::get('company_id')])->with('company', 'project', 'sales_details', 'sales_details.item', 'sales_payment', 'sales_payment.payment_details', 'sales_payment.fund')->orderBy('id', 'DESC')->first();
        //dd($sales->sales_payment);
        $where = array();
        if ($request->project_id != null) {
            $where['project_id'] = $request->project_id;
            $sales->where('project_id', '=', $request->project_id);
        }
        if ($request->start_date != null) {
            $where['start_date'] = $request->start_date;
            $sales->where('sales_date', '>=', $request->start_date);
        }
        if ($request->end_date != null) {
            $where['end_date'] = $request->end_date;
            $sales->where('sales_date', '<=', $request->end_date);
        }
        $sales = $sales->get();
        $data['sales']                  = $sales;
        return view('sales.invoice_list_print', $data);
    }

    function pdf(Request $request)
    {
        $sales = Sales::where(['company_id' => Session::get('company_id')])->with('company', 'project', 'sales_details', 'sales_details.item', 'sales_payment', 'sales_payment.payment_details', 'sales_payment.fund')->orderBy('id', 'DESC')->first();
        //dd($sales->sales_payment);
        $where = array();
        if ($request->project_id != null) {
            $where['project_id'] = $request->project_id;
            $sales->where('project_id', '=', $request->project_id);
        }
        if ($request->start_date != null) {
            $where['start_date'] = $request->start_date;
            $sales->where('sales_date', '>=', $request->start_date);
        }
        if ($request->end_date != null) {
            $where['end_date'] = $request->end_date;
            $sales->where('sales_date', '<=', $request->end_date);
        }
        $sales = $sales->get();
        $data['sales']                  = $sales;

        $pdf = PDF::loadView('sales.invoice_list_print', $data)->setOptions(['defaultFont' => 'sans-serif']);
        $string = str_replace(' ', '_', Session::get('company_name'));
        return $pdf->download('invoice-list_' . $string . '.pdf');
    }

    public function create()
    {
        $data['main_menu']              = 'sales';
        $data['child_menu']             = 'create-invoice';
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();
        $data['item_data']              = Item::where(['company_id' => Session::get('company_id'), 'status' => 1])->with('company')->get();
        $data['fund_data']              = Fund::where(['status' => 1])->get();

        return view('sales.create', $data);
    }
    function getProjectWisePloat(Request $request)
    {
        $projectId   = $request->input('projectId');
        $sectors = Sector::where('project_id', $projectId)->get();
        $option = '<option>Select Sector</option>';
        foreach ($sectors as $sector) {
            $option .= '<option value="' . $sector->id . '">' . $sector->sector_name . '</option>';
        }
        return response()->json($option);
    }
}
