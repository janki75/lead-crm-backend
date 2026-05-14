<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leads = Lead::get();
        return response()->json([
            'result' => true,
            'leads' => $leads
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $lead = Lead::create([
            'name' => $request->name,
            'company' => $request->company, 
            'status' => $request->status
        ]);
        return response()->json([
            'result' => true,
            'lead' => $lead
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lead $lead)
    {
        $lead->update([
            'name' => $request->name,
            'company' => $request->company,
            'status' => $request->status
        ]);
        return response()->json([
            'result' => true,
            'lead' => $lead
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead)
    {
        $lead->delete();

        return response()->json([
            'result' => true,
            'message' => 'Lead deleted'
        ]);
    }
}
