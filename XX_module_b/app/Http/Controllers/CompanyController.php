<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function showDataTable()
    {
        $companies = Company::all();

        return view('managing_company', compact('companies'));
    }

    public function showUpdateCompany($id)
    {
        $company = Company::findOrFail($id);

        return view('edit_company', compact('company'));
    }

    public function updateCompany(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
        ]);

        $company = Company::findOrFail($id);
        $company->name = $validated['name'];
        $company->email = $validated['email'];
        $company->address = $validated['address'];
        $company->save();

        return redirect('/XX_module_b/companies');
    }
}
