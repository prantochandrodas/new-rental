<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use App\Models\AccountHead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AccountHeadController extends Controller
{
    public function index(Request $request)
    {
        $data['main_menu']              = 'accounts';
        $data['child_menu']             = 'account_head';
        $data['categories'] = AccountCategory::where('company_id', Session::get('company_id'))->get();
        $head               = AccountHead::where('company_id', Session::get('company_id'))->with('category')->select();

        if ($request->search) {
            $searchQuery = trim($request->query('search'));

            $head->WhereHas('category', function ($query) use ($searchQuery) {
                $query->where('category_name', 'like', "%$searchQuery%");
            })->orWhere('head_name', 'like', "%$searchQuery%");

            $data['serachText'] = $searchQuery;
        }
        $head                     = $head->paginate(20);
        $data['head']             = $head;
        return view('account.head.manage_head', $data);
    }


    public function store(Request $request)
    {
        $request->validate([
            'head_name' => 'required',
            'category' => 'required'
        ]);
        $data = [
            'company_id' => Session::get('company_id'),
            'head_name' => $request->head_name,
            'category_id' => $request->category,
            // 'only_head_office' => $request->only_head_office 
        ];
        AccountHead::create($data);
        $msg = "Head Created Successfully";
        $request->session()->flash('modal_message', $msg);
        return redirect()->back();
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'head_name' => 'required',
            'category' => 'required'
        ]);
        $head = AccountHead::where('id', $id)->first();
        // dd($request->only_head_office);
        $data = [
            'head_name' => $request->head_name,
            'category_id' => $request->category,
            // 'only_head_office' => $request->only_head_office??0
        ];
        $head->update($data);
        $msg = "Data Updated Successfully";
        $request->session()->flash('modal_message', $msg);
        return redirect()->back();
    }

    public function delete($id)
    {
        $category_id = AccountHead::find($id);
        $category_id->delete();
        return redirect()->route('account-head')->with('modal_message', 'Deleted Successfully');
    }
}
