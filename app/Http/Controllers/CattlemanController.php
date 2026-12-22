<?php

namespace App\Http\Controllers;

use App\Models\Cattleman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CattlemanController extends Controller
{
    private $uploadPath = 'upload_documents/cattleman/';

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $data['main_menu']      = 'basic_settings';
        $data['child_menu']     = 'cattleman-list';
        $data['cattleman_data'] = Cattleman::latest()->get();

        return view('cow_farm.cattleman.cattleman_list', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'salary'          => 'required|numeric|min:0',
            'work_start_date' => 'required|date',
            'description'     => 'nullable|string',
            'document'        => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $model = new Cattleman();
        $model->name            = $request->name;
        $model->salary          = $request->salary;
        $model->work_start_date = $request->work_start_date;
        $model->description     = $request->description;

        if ($request->hasFile('document')) {
            $model->document = $this->uploadDocument($request);
        }

        $model->save();

        return redirect()->route('cattleman-list')->with('status', 'Cattleman created!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'              => 'required|exists:cattlemen,id',
            'name'            => 'required|string|max:255',
            'salary'          => 'required|numeric|min:0',
            'work_start_date' => 'required|date',
            'description'     => 'nullable|string',
            'document'        => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $model = Cattleman::findOrFail($request->id);
        $model->name            = $request->name;
        $model->salary          = $request->salary;
        $model->work_start_date = $request->work_start_date;
        $model->description     = $request->description;

        if ($request->hasFile('document')) {
            $this->deleteDocument($model->document); // purano file muche felbo
            $model->document = $this->uploadDocument($request);
        }

        $model->save();

        return redirect()->route('cattleman-list')->with('status', 'Cattleman updated!');
    }

    public function status_update($status, $id)
    {
        $model = Cattleman::findOrFail($id);
        $model->status = $status;
        $model->save();

        return redirect()->route('cattleman-list')->with('status', 'Cattleman status updated.');
    }

    public function destroy($id)
    {
        $model = Cattleman::findOrFail($id);
        $this->deleteDocument($model->document);
        $model->delete();

        return redirect()->route('cattleman-list')->with('status', 'Cattleman deleted.');
    }

    private function uploadDocument(Request $request): string
    {
        $fileName = 'cattleman_doc_' . uniqid() . '.' . $request->file('document')->extension();
        $request->file('document')->move(public_path($this->uploadPath), $fileName);
        return $fileName;
    }

    private function deleteDocument(?string $fileName): void
    {
        if ($fileName && File::exists(public_path($this->uploadPath . $fileName))) {
            File::delete(public_path($this->uploadPath . $fileName));
        }
    }
}
