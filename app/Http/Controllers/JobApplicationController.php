<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JobApplicationController extends Controller
{
    //display a list of job applications
    public function index(Request $request)
    {
        //get the authenticated user's job applications with the associated company
        $applications = $request->user()
        ->jobApplications()
        ->with('company') //eager load the company relationship
        ->latest() //order by latest first
        ->get();

        //return the view with the job applications
        return view('applications.index', compact('applications'));
    }

    //show the form to create a new job application
    public function create(Request $request)
    {
        //get the authenticated user's companies to populate the company dropdown
        $companies = $request->user()
            ->companies() //get the authenticated user's companies
            ->orderBy('company_name') //order by company name
            ->get();

        //return the view with the companies
        return view('applications.create', compact('companies'));
    }

    //store a new job application
    public function store(Request $request)
    {
        $user = $request->user();

        //Validate submitted information
        $validated = $request->validate([
            'company_option' => [
                'required',
                Rule::in(['existing', 'new']), //must be either 'existing' or 'new'
            ],

            //existing company validation
            'company_id' => [
                'required_if:company_option,existing', //required if existing company is selected
                'nullable', //nullable if new company is selected
                'integer', //must be an integer
                Rule::exists('companies', 'id')
                    ->where('user_id', $user->id), //must belong to the authenticated user
            ],
            
            //new company validation
            'company_name' => [
                'required_if:company_option,new', //required if new company is selected
                'nullable', //nullable if existing company is selected
                'string', //must be a string
                'max:255', //maximum length of 255 characters
                Rule::unique('companies', 'company_name')
                    ->where('user_id', $user->id), //must be unique for the authenticated user
            ],

            'company_website' => [
                'nullable', //optional field
                'string', //must be a string
                'max:255', //maximum length of 255 characters
                'url', //must be a valid URL
            ],

            'company_email' => [
                'nullable', //optional field
                'string', //must be a string
                'max:255', //maximum length of 255 characters
                'email', //must be a valid email address
            ],

            'company_description' => [
                'nullable', //optional field
                'string', //must be a string
            ],

            //job information validation
            'job_title' => [
                'required', //required field
                'string', //must be a string
                'max:255', //maximum length of 255 characters
            ],

            'job_description' => [
                'nullable', //optional field
                'string', //must be a string
            ],

            'employment_type' => [
                'sometimes', //optional field
                Rule::in([
                    'Full-time', 
                    'Part-time', 
                    'Contract', 
                    'Internship',
                    'Freelance', 
                    'Temporary',
                    'Not Specified'
                ]), //must be one of the specified values
            ],

            'work_setup' => [
                'sometimes', //optional field
                Rule::in([
                    'Remote', 
                    'On-site', 
                    'Hybrid',
                    'Not Specified'
                ]), //must be one of the specified values
            ],

            'salary_min' => [
                'nullable', //optional field
                'numeric', //must be a number
                'min:0', //must be greater than or equal to 0
            ],

            'salary_max' => [
                'nullable', //optional field
                'numeric', //must be a number
                'min:0', //must be greater than or equal to 0
                'gte:salary_min', //must be greater than or equal to salary_min
            ],

            'job_url' => [
                'nullable', //optional field
                'string', //must be a string
                'max:2048', //maximum length of 2048 characters
                'url', //must be a valid URL
            ],

            'status' => [
                'required', //required field
                Rule::in([
                    'Saved', 
                    'Applied', 
                    'Interviewing',
                    'Assessment',
                    'Waiting for Feedback',
                    'Offered',
                    'Hired',
                    'Rejected',
                    'Withdrawn'
                ]), //must be one of the specified values
            ],

            'applied_at' => [
                'nullable', //optional field
                'date', //must be a valid date
            ],

            'next_follow_up_at' => [
                'nullable', //optional field
                'date', //must be a valid date
                'after_or_equal:applied_at', //must be after or equal to applied_at
            ],
        ]);

        //save company and application in one transaction to ensure data integrity
        DB::transaction(function () use ($validated, $user) {
            //determine if the user selected an existing company or wants to create a new one
            if ($validated['company_option'] === 'existing') {
                //retrieve the selected existing company for the authenticated user
                $company = $user->companies()
                    ->findOrFail($validated['company_id']);
            } else {
                //create new company
                $company = $user->companies()->create([
                    'company_name' => $validated['company_name'],
                    'company_website' => $validated['company_website'] ?? null,
                    'company_email' => $validated['company_email'] ?? null,
                    'company_description' => $validated['company_description'] ?? null,
                ]);
            }

            //create the job application associated with the company
            $user->jobApplications()->create([
                'company_id' => $company->id,
                'job_title' => $validated['job_title'],
                'job_description' => $validated['job_description'] ?? null,
                'employment_type' => $validated['employment_type'] ?? 'Not Specified',
                'work_setup' => $validated['work_setup'] ?? 'Not Specified',
                'salary_min' => $validated['salary_min'] ?? null,
                'salary_max' => $validated['salary_max'] ?? null,
                'job_url' => $validated['job_url'] ?? null,
                'status' => $validated['status'],
                'applied_at' => $validated['applied_at'] ?? now(),
                'next_follow_up_at' => $validated['next_follow_up_at'] ?? null,
            ]);
        });

        return redirect()
            ->route('applications.index')
            ->with('success', 'Job application created successfully.');
    }

    public function show(Request $request, $id)
    {
        $application = $request->user()
            ->jobApplications()
            ->with('company')
            ->findOrFail($id);

        return view('applications.show', compact('application'));
    }

    public function edit(Request $request, $id)
    {
        $application = $request->user()
            ->jobApplications()
            ->with('company')
            ->findOrFail($id);

        $companies = $request->user()
            ->companies()
            ->orderBy('company_name')
            ->get();

        return view('applications.edit', compact('application', 'companies'));
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();

        // Find the application belonging to the logged-in user
        $application = $user->jobApplications()->findOrFail($id);

        // Validate submitted information
        $validated = $request->validate([
            'company_id' => [
                'required',
                'integer',
                Rule::exists('companies', 'id')
                    ->where('user_id', $user->id),
            ],

            'job_title' => [
                'required',
                'string',
                'max:255',
            ],

            'job_description' => [
                'nullable',
                'string',
            ],

            'employment_type' => [
                'nullable',
                Rule::in([
                    'Full-time',
                    'Part-time',
                    'Contract',
                    'Internship',
                    'Freelance',
                    'Temporary',
                    'Not Specified',
                ]),
            ],

            'work_setup' => [
                'nullable',
                Rule::in([
                    'On-site',
                    'Hybrid',
                    'Remote',
                    'Not Specified',
                ]),
            ],

            'salary_min' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'salary_max' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:salary_min',
            ],

            'job_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'status' => [
                'required',
                Rule::in([
                    'Saved',
                    'Applied',
                    'Interviewing',
                    'Assessment',
                    'Waiting for Feedback',
                    'Offered',
                    'Hired',
                    'Rejected',
                    'Withdrawn',
                ]),
            ],

            'applied_at' => [
                'nullable',
                'date',
            ],

            'next_follow_up_at' => [
                'nullable',
                'date',
            ],
        ]);

        // Update the application
        $application->update($validated);

        return redirect()
            ->route('applications.show', $application->id)
            ->with('success', 'Job application updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        // Find the application belonging to the authenticated user
        $application = $request->user()
            ->jobApplications()
            ->findOrFail($id);

        // Delete the application
        $application->delete();

        return redirect()
            ->route('applications.index')
            ->with('success', 'Job application deleted successfully!');
    }
}
