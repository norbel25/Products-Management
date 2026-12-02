<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    private function validateCompany(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'telephone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'owner_name' => 'required|string|max:255',
            'owner_mobile' => 'required|string|max:255',
            'owner_email' => 'required|email|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_mobile' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
        ]);
    }

    public function showDataTable()
    {
        $companies = Company::where('is_deactivated', false)->get();

        return view('managing_company', [
            'companies' => $companies,
            'showingDeactivated' => false,
        ]);
    }

    public function showDeactivated()
    {
        $companies = Company::where('is_deactivated', true)->get();

        return view('managing_company', [
            'companies' => $companies,
            'showingDeactivated' => true,
        ]);
    }

    public function showCompany($id)
    {
        $company = Company::with('products')->findOrFail($id);

        return view('company_detail', compact('company'));
    }

    public function createCompanyForm()
    {
        return view('company_create');
    }

    public function insertCompany(Request $request)
    {
        $validated = $this->validateCompany($request);
        $validated['is_deactivated'] = false;

        Company::create($validated);

        return redirect('/XX_module_b/companies')->with('status', 'Company created.');
    }

    public function showUpdateCompany($id)
    {
        $company = Company::findOrFail($id);

        return view('edit_company', compact('company'));
    }

    public function updateCompany(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $validated = $this->validateCompany($request);

        $company->update($validated);

        return redirect('/XX_module_b/companies')->with('status', 'Company updated.');
    }

    public function deactivateCompany($id)
    {
        DB::transaction(function () use ($id) {
            $company = Company::findOrFail($id);
            $company->is_deactivated = true;
            $company->save();

            $company->products()->update(['is_hidden' => true]);
        });

        return redirect('/XX_module_b/companies')
            ->with('status', 'Company deactivated and its associated products marked as hidden.');
    }

    public function activateCompany($id)
    {
        $company = Company::findOrFail($id);
        $company->is_deactivated = false;
        $company->save();

        return redirect('/XX_module_b/companies')
            ->with('status', 'Company activated.');
    }
}
