<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Project;
use App\Models\Property;
use App\Models\RentalBill;
use Illuminate\Http\Request;
use Session;
use PDF;

class BillController extends Controller
{
    public function due_report(Request $request)
    {
        $data['main_menu'] = 'reports';
        $data['child_menu'] = 'due-report';
        $data['title'] = 'Due Report || ' . Session::get('company_name');
        $data['bill_data'] = null;
        $data['company_name'] = Session::get('company_name');
        $data['properties'] = Property::where(['company_id' => Session::get('company_id')])->where('status', 1)->orderByDesc('id')->get();
        // if ($request->start_date || $request->end_date) {

        //     if ($request->start_date) {
        //         $requisitions = $requisitions->whereDate('bill_date', '>=', $request->start_date);
        //     }

        //     if ($request->end_date) {
        //         $requisitions = $requisitions->whereDate('bill_date', '<=', $request->end_date);
        //     }
        // }
        $requisitions = RentalBill::where(['company_id' => Session::get('company_id')])
            ->with('unit', 'renter', 'property', 'floor')->where('due_amount', '>', 0);
        if ($request->property_id !== null) {
            $requisitions = $requisitions->where('property_id', '=', $request->property_id);
        }
        if ($request->floor_id !== null) {
            $requisitions = $requisitions->where('floor_id', '=', $request->floor_id);
        }
        if ($request->unit_id) {
            $requisitions = $requisitions->where('unit_id', '=', $request->unit_id);
        }
        if ($request->renter_id !== null) {
            $requisitions = $requisitions->where('renter_id', '=', $request->renter_id);
        }
        $data['bill_data'] = $requisitions->selectRaw('renter_id, property_id, floor_id, unit_id,SUM(due_amount) as total_due_amount')
            ->groupBy('renter_id', 'property_id', 'floor_id', 'unit_id')
            ->with('renter', 'property', 'floor', 'unit')
            ->get(); // Removed pagination
        return view('rental_management.rental_bill.due_report', $data);
    }




    public function index(Request $request)
    {
        $data['main_menu']              = 'bill-list';
        $data['child_menu']             = 'bill-list';

        $requisitions = Bill::where(['company_id' => Session::get('company_id')])->with('company', 'project');
        $where = array();
        if ($request->project_id != null) {
            $where['project_id'] = $request->project_id;
            $requisitions->where('project_id', '=', $request->project_id);
        }


        if ($request->bill_date != null) {
            $where['bill_date'] = $request->bill_date;
            $requisitions->where('bill_date', '>=', $request->bill_date);
        }
        if ($request->bill_submitted_date != null) {
            $where['bill_submitted_date'] = $request->bill_submitted_date;
            $requisitions->where('bill_submitted_date', '<=', $request->bill_submitted_date);
        }
        $requisitions = $requisitions->paginate(20);
        $requisitions->appends($where);
        $data['bill_data']             = $requisitions;
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();

        return view('bill.bill_list', $data);
    }

    function print(Request $request)
    {
        $data['title']                  = 'Bill List || ' . Session::get('company_name');
        $requisitions = Bill::where(['company_id' => Session::get('company_id')])->with('company', 'project');
        $where = array();
        if ($request->project_id != null) {
            $where['project_id'] = $request->project_id;
            $requisitions->where('project_id', '=', $request->project_id);

            $data['project'] = Project::find($request->project_id);
            //dd($data['project_data']->name);
        }


        if ($request->bill_date != null) {
            $where['bill_date'] = $request->bill_date;
            $requisitions->where('bill_date', '>=', $request->bill_date);
        }
        if ($request->bill_submitted_date != null) {
            $where['bill_submitted_date'] = $request->bill_submitted_date;
            $requisitions->where('bill_submitted_date', '<=', $request->bill_submitted_date);
        }
        $requisitions = $requisitions->paginate(20);
        $requisitions->appends($where);
        $data['bill_data']             = $requisitions;
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();
        return view('bill.bill_print', $data);
    }

    function pdf(Request $request)
    {
        $data['title']                  = 'Bill List || ' . Session::get('company_name');
        $requisitions = Bill::where(['company_id' => Session::get('company_id')])->with('company', 'project');
        $where = array();
        if ($request->project_id != null) {
            $where['project_id'] = $request->project_id;
            $requisitions->where('project_id', '=', $request->project_id);

            $data['project'] = Project::find($request->project_id);
            //dd($data['project_data']->name);
        }


        if ($request->bill_date != null) {
            $where['bill_date'] = $request->bill_date;
            $requisitions->where('bill_date', '>=', $request->bill_date);
        }
        if ($request->bill_submitted_date != null) {
            $where['bill_submitted_date'] = $request->bill_submitted_date;
            $requisitions->where('bill_submitted_date', '<=', $request->bill_submitted_date);
        }
        $requisitions = $requisitions->paginate(20);
        $requisitions->appends($where);
        $data['bill_data']             = $requisitions;
        $data['project_data']           = Project::where(['company_id' => Session::get('company_id')])->with('company')->get();


        $pdf = PDF::loadView('bill.bill_print', $data)->setOptions(['defaultFont' => 'sans-serif']);
        $string = str_replace(' ', '_', Session::get('company_name'));
        return $pdf->download('bill_' . $string . '.pdf');
    }


    public function store(Request $request)
    {
        $request->validate([
            'bill_status'                  => 'required'
        ]);


        $model = new Bill();
        $model->project_id          = $request->post('project_id');
        $model->company_id          = Session::get('company_id');
        $model->bill_status         = $request->post('bill_status');
        $model->bill_no             = $request->post('bill_no');
        $model->bill_date           = $request->post('bill_date');
        $model->bill_submitted_date = $request->post('bill_submitted_date');
        $model->amount              = $request->post('amount');
        $model->authority_name      = $request->post('authority_name');
        $model->description         = $request->post('description');
        if ($request->attachment != null) {
            $newImageName = time() . '_audit_report.' . $request->attachment->extension();
            $request->attachment->move(('attachment'), $newImageName);

            $model->attachment = ('attachment/' . $newImageName);
        }
        $model->created_by              = auth()->user()->id;
        $model->save();

        $msg = "Bill Inserted.";
        //$request->session()->flash('message',$msg);

        return redirect('bill-list')->with('status', $msg);
    }

    function update(Request $request)
    {
        $request->validate([
            'bill_status'     => 'required'
        ]);
        //dd($request->post());

        $model = Bill::where('id', '=', $request->post('id'))->first();
        $model->project_id          = $request->post('project_id');
        $model->company_id          = Session::get('company_id');
        $model->bill_status         = $request->post('bill_status');
        $model->bill_no             = $request->post('bill_no');
        $model->bill_date           = $request->post('bill_date');
        $model->bill_submitted_date = $request->post('bill_submitted_date');
        $model->amount              = $request->post('amount');
        $model->authority_name      = $request->post('authority_name');
        $model->description         = $request->post('description');
        if ($request->attachment != null) {
            $newImageName = time() . '_audit_report.' . $request->attachment->extension();
            $request->attachment->move(('attachment'), $newImageName);

            $model->attachment = ('attachment/' . $newImageName);
        }
        $model->updated_by          = auth()->user()->id;
        $model->save();

        $msg = "Bill Updated.";
        //$request->session()->flash('message',$msg);

        return redirect('bill-list')->with('status', $msg);
    }
}
