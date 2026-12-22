<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Capital;
use Illuminate\Http\Request;
use App\Models\CapitalCategory;

class CapitalController extends Controller
{
    public function categoryIndex(){
        $data['main_menu'] = 'Capital';
        $data['child_menu'] = 'capital_category';
        $data['categories'] = CapitalCategory::all();
        return view('capital.category.manage_category',$data);
    }

    public function storeCategory(Request $request) {
        $category = new CapitalCategory;
        $category->category_name = $request->category_name;
        $category->created_by  = auth()->user()->id;
        $category->save();
        $msg = "Category Created Successfully";
        return redirect()->back()->with('status',$msg);
    }

    public function updateCategory(Request $request,$id) {
        $category = CapitalCategory::find($id);
        $category->category_name = $request->edit_category_name;
        $category->update();
        $msg = "Category Updated Successfully";
        return redirect()->back()->with('status',$msg);
    }
    public function index(){
        $data['main_menu'] = 'Capital';
        $data['child_menu'] = 'capital-list';
        $data['categories'] = CapitalCategory::all();
        $data['capitals']  = Capital::all();
        $data['banks']     = Bank::all();
        $data['accounts']  = BankAccount::all();
        return view('capital.manage_capital',$data);
    }
    public function filterAccount(Request $request){
        $bank_id = $request->bank_id;
        $accounts = BankAccount::where('bank_id',$bank_id)->get();
        if(count($accounts)>0){
            return response()->json($accounts);
        }
    }

    public function storeCapital(Request $request){
        $capital = new Capital;
        $capital->category_id = $request->category_id;
        $capital->capital_amount = $request->capital_amount;
        $capital->remain_amount = $request->capital_amount;
        $capital->date = $request->entry_date;
        $capital->created_by = auth()->user()->id;
        $capital->save();
        $msg = "Capital Added Successfully";
        return redirect()->back()->with('status',$msg);
    }
    
    public function updateCapital(Request $request,$id){
        $capital = Capital::findOrFail($id);
        $capital->category_id = $request->category;
        $capital->capital_amount = $request->edit_capital_amount;
        $capital->remain_amount = $request->edit_capital_amount;
        $capital->date = $request->date;
        $capital->update();
        $msg = "Capital Updated Successfully";
        return redirect()->back()->with('status',$msg);
    }
}
