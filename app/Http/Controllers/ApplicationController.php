<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    // Show the authenticated user's application history
    public function index()
    {
        $applications = auth()->user()
            ->applications()
            ->with(['listing.companyProfile'])
            ->latest()
            ->get();

        return view('applications.index', ['applications' => $applications]);
    }

    // Submit a CV application for a listing
    public function store(Request $request, Listing $listing)
    {
        if ($listing->user_id == auth()->id()) {
            return back()->withErrors(['cv' => 'You cannot apply to your own listing.']);
        }

        if ($listing->applications()->where('user_id', auth()->id())->exists()) {
            return redirect('/applications')->with('message', 'You have already applied to this listing.');
        }

        $formFields = $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter' => 'nullable|string|max:2000',
        ]);

        Application::create([
            'listing_id' => $listing->id,
            'user_id' => auth()->id(),
            'cv_path' => $request->file('cv')->store('cvs', 'public'),
            'cover_letter' => $formFields['cover_letter'] ?? null,
            'status' => 'pending',
        ]);

        return redirect('/applications')->with('message', 'Application submitted successfully!');
    }

    // Download a CV (applicant or listing owner only)
    public function downloadCv(Application $application)
    {
        $isListingOwner = $application->listing->user_id == auth()->id();
        $isApplicant = $application->user_id == auth()->id();

        if (!$isListingOwner && !$isApplicant) {
            abort(403, 'Unauthorized Action');
        }

        if (!$application->cv_path || !Storage::disk('public')->exists($application->cv_path)) {
            abort(404, 'CV not found');
        }

        return Storage::disk('public')->download($application->cv_path, basename($application->cv_path));
    }

    // Withdraw an application (applicant only)
    public function destroy(Application $application)
    {
        if ($application->user_id != auth()->id()) {
            abort(403, 'Unauthorized Action');
        }

        if ($application->cv_path && Storage::disk('public')->exists($application->cv_path)) {
            Storage::disk('public')->delete($application->cv_path);
        }

        $application->delete();

        return redirect('/applications')->with('message', 'Application withdrawn.');
    }
}
