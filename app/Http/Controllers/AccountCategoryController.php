<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AccountCategoryController extends Controller
{
    public function index(Request $request)
    {
        $data['main_menu']              = 'accounts';
        $data['child_menu']             = 'account_category';
        $categories                     = AccountCategory::where('company_id', Session::get('company_id'))->select();

        if ($request->search) {
            $searchQuery = trim($request->query('search'));

            $categories->where('category_name', 'like', "%$searchQuery%")->orWhere('category_type', 'like', "%$searchQuery%");

            $data['serachText'] = $searchQuery;
        }

        $categories                     = $categories->paginate(20);
        $data['categories']             = $categories;

        return view('account.category.manage_category', $data);
    }


    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
            'category_type' => 'required'
        ]);
        $category_type = json_encode($request->category_type);
        $data = [
            'company_id' => Session::get('company_id'),
            'category_name' => $request->category_name,
            'category_type' => $category_type,
            // 'only_head_office' => $request->only_head_office
        ];
        AccountCategory::create($data);
        $msg = "Category Created Successfully";

        return redirect()->back()->with('modal_message', $msg);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required',
            'category_type' => 'required'
        ]);
        $category = AccountCategory::where('id', $id)->first();
        $category_type = json_encode($request->category_type);
        $data = [
            'category_name' => $request->category_name,
            'category_type' => $category_type,
            // 'only_head_office' => $request->only_head_office??0
        ];
        $category->update($data);
        $msg = "Category Data Updated Successfully";

        return redirect()->back()->with('modal_message', $msg);
    }


    public function delete($id)
    {

        $category_id = AccountCategory::find($id);
        $category_id->delete();
        return redirect()->route('account-category')->with('modal_message', 'Category Deleted Successfully');
    }
}
