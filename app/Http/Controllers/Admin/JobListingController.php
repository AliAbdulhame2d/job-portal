<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Models\Company;
use App\Http\Requests\StoreJobListingRequest;
use App\Http\Requests\UpdateJobListingRequest;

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
    public function store(StoreJobListingRequest $request)
    {
        $validated = $request->validated();
        JobListing::create($validated);
        return redirect()->route('admin.joblistings.index')->with('success', 'Job listing created successfully.');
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
    public function update(UpdateJobListingRequest $request, JobListing $joblisting)
    {
        $validated = $request->validated();
        $joblisting->update($validated);
        return redirect()->route('admin.joblistings.index')->with('success', 'Job listing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobListing $joblisting)
    {
        $joblisting->delete();
        return redirect()->route('admin.joblistings.index')->with('success', 'Job listing deleted successfully.');  
    }
}
