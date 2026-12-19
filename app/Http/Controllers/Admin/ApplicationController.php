<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applications = Application::with('jobListing')
            ->with('user')
            ->latest()
            ->get();
        return view('admin.application.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $joblistings = JobListing::all();
        return view('admin.application.create', compact('users', 'joblistings'));   
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreApplicationRequest $request)
    {
        $validatedData = $request->validated();

        if($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
            $validatedData['cv'] = $cvPath;
        }

        Application::create($validatedData);

        return redirect()->route('admin.applications.index')->with('success', 'Application created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        $users = User::all();
        $joblistings = JobListing::all();
        return view('admin.application.edit', compact('application', 'users', 'joblistings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateApplicationRequest $request, Application $application)
    {

        $validatedData = $request->validated();
        if($request->hasFile('cv')) {
            // Delete the old CV if it exists
            if ($application->cv) {
                \Storage::disk('public')->delete($application->cv);
            }
            $cvPath = $request->file('cv')->store('cvs', 'public');
            $validatedData['cv'] = $cvPath;
        }
        $application->update($validatedData);
        return redirect()->route('admin.applications.index')->with('success', 'Application updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        if ($application->cv) {
            \Storage::disk('public')->delete($application->cv);
        }
        $application->delete();
        return redirect()->route('admin.applications.index')->with('success', 'Application deleted successfully.');
    }
}
