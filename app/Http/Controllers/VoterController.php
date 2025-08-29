<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class VoterController extends Controller
{
    /**
     * Display a listing of the voters.
     */
  public function index(Request $request)
{
    $voters = Voter::latest()->paginate(10); // Paginate the voters

    // Check if the request is AJAX
    if ($request->ajax()) {
        return response()->json([
            'voters' => $voters,
            'pagination' => (string) $voters->links() // Return pagination HTML for next/previous links
        ]);
    }

    return view('voters.index', compact('voters'));
}

    /**
     * Show the form for creating a new voter.
     */
    public function create()
    {
        return view('voters.create');
    }

    /**
     * Store a newly created voter in storage.
     */
public function store(Request $request)
{
    try {
        // Validate the incoming request data
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date|before:-18 years',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|unique:voters,email',
            'address' => 'required|string',
            'taluk' => 'required|string',
            'district' => 'required|string',
            'state' => 'required|string',
        ]);

        // Create the new voter record
        $voter = Voter::create($request->all());

        // Send notification email to the logged-in user
        Mail::raw("Voter registered successfully. Voter ID: {$voter->id}", function ($message) {
            $message->to(Auth::user()->email)
                    ->subject('New Voter Registration');
        });

        // Check if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Voter registered successfully and email sent.'
            ]);
        }

        // Redirect back with success message if not AJAX
        return redirect()->route('voters.index')->with('success', 'Voter registered successfully and email sent.');
    } catch (\Exception $e) {
        // Log the error for debugging
        \Log::error('Voter creation failed: ' . $e->getMessage());

        // If it's an AJAX request, return a JSON error message
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create voter. Please try again.'
            ], 500);
        }

        // Redirect back with error message and old input
        return back()->withErrors('Failed to create voter. Please try again.')->withInput();
    }
}


    /**
     * Show the details of a specific voter.
     */
    public function show(Voter $voter)
    {
        return view('voters.show', compact('voter'));
    }

    /**
     * Show the form for editing a voter.
     */
    public function edit(Voter $voter)
    {
        return view('voters.edit', compact('voter'));
    }

    /**
     * Update the voter in storage.
     */
  public function update(Request $request, Voter $voter)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'dob' => 'required|date|before:-18 years',
        'mobile' => 'required|string|max:20',
        'email' => "required|email|unique:voters,email,{$voter->id}",
        'address' => 'required|string',
        'taluk' => 'required|string',
        'district' => 'required|string',
        'state' => 'required|string',
    ]);

    // Update the voter
    $voter->update($request->all());

    // Check if the request is AJAX
    if ($request->ajax()) {
        return response()->json(['success' => true, 'message' => 'Voter updated successfully.']);
    }

    // Redirect back if not AJAX
    return redirect()->route('voters.index')->with('success', 'Voter updated successfully.');
}


    /**
     * Remove the voter (soft delete).
     */
    public function destroy(Voter $voter)
    {
        $voter->delete();

        return redirect()->route('voters.index')->with('success', 'Voter deleted successfully.');
    }
}
