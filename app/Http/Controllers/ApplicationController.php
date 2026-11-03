<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Listing;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // Submit a CV application for a listing
    public function store(Request $request, Listing $listing)
    {
        if ($listing->user_id == auth()->id()) {
            return back()->withErrors(['cv' => 'You cannot apply to your own listing.']);
        }

        if ($listing->applications()->where('user_id', auth()->id())->exists()) {
            return redirect('/')->with('message', 'You have already applied to this listing.');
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

        return redirect('/')->with('message', 'Application submitted successfully!');
    }
}
