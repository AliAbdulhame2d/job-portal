<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Models\Company;

class JobListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $joblistings = JobListing::with('company')
            ->withCount('applications')
            ->latest()
            ->get();

        return view('admin.jobListing.index', compact('joblistings'));
    }

  
    public function create()
    {
        $companies = Company::all();
        return view('admin.jobListing.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JobListing $joblisting)
    {
        $companies = Company::all();
        return view('admin.jobListing.edit', compact('joblisting', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JobListing $joblisting)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobListing $joblisting)
    {
               dd($joblisting->id);
    }
}
