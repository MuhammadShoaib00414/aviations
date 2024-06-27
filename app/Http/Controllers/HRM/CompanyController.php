<?php

namespace App\Http\Controllers\HRM;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::all();
        $company = Company::first();
        return view('pages.apps.hr-module.company.index', compact('companies','company'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        Company::create($request->all());
        return redirect()->route('hr.companies.index')->with('success', __('Company  successfully created.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        return redirect()->route('branch.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {

        return view('pages.apps.hr-module.company.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }
        $company->update($request->all());
        return response()->json(['message' => 'Company successfully updated.']);

        // return redirect()->route('companies.index')->with('success', __('Company successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $company = Company::findOrFail($id);


        $company->delete();
        return response()->json(['success' => __('Company successfully deleted.')]);

        // return redirect()->route('companies.index')->with('success', __('Company successfully deleted.'));
    }
}
