<?php

namespace App\Http\Controllers;

use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount('listings')
            ->orderByDesc('listings_count')
            ->orderBy('name')
            ->get();

        return view('companies.index', ['companies' => $companies]);
    }

    public function show(Company $company)
    {
        $company->loadCount('listings');
        $listings = $company->listings()->with('companyProfile')->latest()->get();

        return view('companies.show', [
            'company' => $company,
            'listings' => $listings,
        ]);
    }
}
