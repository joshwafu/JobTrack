<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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

    
}
