<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    //display user's companies
    public function index(Request $request)
    {
        $companies = $request->user()
            ->companies()
            ->latest()
            ->get();
        
        return view('companies.index', compact('companies'));
    }

    //show form to create a new company
    public function create()
    {
        return view('companies.create');
    }

    //store the new company
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => [
                'required', 
                'string', 
                'max:255',
                Rule::unique('companies', 'company_name')
                    ->where('user_id', $request->user()->id),
            ],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_description' => ['nullable', 'string'],
        ]);

        $request->user()->companies()->create($validated);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company created successfully.');
    }

    // Show company details
    public function show(Request $request, $id)
    {
        $company = $request->user()
            ->companies()
            ->with('jobApplications')
            ->findOrFail($id);

        return view('companies.show', compact('company'));
    }

    //show form to edit an existing company
    public function edit(Request $request, $id)
    {
        $company = $request->user()
            ->companies()
            ->findOrFail($id);

        return view('companies.edit', compact('company'));
    }

    //update the existing company
    public function update(Request $request, $id)
    {
        $company = $request->user()
            ->companies()
            ->findOrFail($id);

        $validated = $request->validate([
            'company_name' => [
                'required', 
                'string', 
                'max:255',
                Rule::unique('companies', 'company_name')
                    ->where('user_id', $request->user()->id)
                    ->ignore($company->id),
            ],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_description' => ['nullable', 'string'],
        ]);

        $company->update($validated);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company updated successfully.');
    }

    //delete an existing company
    public function destroy(Request $request, $id)
    {
        $company = $request->user()
            ->companies()
            ->findOrFail($id);

        // Check if the company has any associated jobs
        if ($company->jobApplications()->exists()) {
            return redirect()
                ->route('companies.index')
                ->with('error', 'Cannot delete company with associated job applications.');
        }

        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company deleted successfully.');
    }
}