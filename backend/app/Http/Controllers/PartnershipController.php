<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PartnershipRequest;

class PartnershipController extends Controller
{
    // Handle GET requests - show form or info
    public function create()
    {
        return response()->json([
            'message' => 'Partnership Request Form',
            'endpoint' => '/api/partner-request',
            'method' => 'POST',
            'required_fields' => [
                'fullName' => 'string',
                'role' => 'string',
                'organization' => 'string',
                'email' => 'email',
                'phone' => 'string',
                'objective' => 'string',
                'collaborationType' => 'string',
                'agreement' => 'boolean'
            ],
            'optional_fields' => [
                'eventProgram' => 'string',
                'otherCollaboration' => 'string',
                'proposal' => 'pdf file (max 10MB)'
            ]
        ]);
    }

    // Handle POST requests - submit form
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
            'objective' => 'required|string',
            'collaborationType' => 'required|string',
            'eventProgram' => 'nullable|string',
            'otherCollaboration' => 'nullable|string',
            'proposal' => 'nullable|mimes:pdf|max:10240',
            'agreement' => 'required'
        ]);

        // Handle links (array)
        $links = $request->input('link', []);

        // Handle file upload
        $proposalPath = null;
        if ($request->hasFile('proposal')) {
            $proposalPath = $request->file('proposal')->store('proposals', 'public');
        }

        // Save to database
        PartnershipRequest::create([
            'full_name' => $validated['fullName'],
            'role' => $validated['role'],
            'organization' => $validated['organization'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'links' => json_encode($links),
            'objective' => $validated['objective'],
            'collaboration_type' => $validated['collaborationType'],
            'event_program' => $validated['eventProgram'] ?? null,
            'other_collaboration' => $validated['otherCollaboration'] ?? null,
            'proposal_file' => $proposalPath,
            'agreement' => true
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Partnership request submitted successfully!'
        ]);
    }
}