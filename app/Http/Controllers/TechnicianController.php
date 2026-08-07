<?php

namespace App\Http\Controllers;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
      public function dashboard()
    {
        $complaints = Complaint::where('technician_id', Auth::id())->get();

        return view('technician.dashboard', compact('complaints'));
    }

    public function show($id)
{
     $complaint = Complaint::where('id', $id)
        ->where('technician_id', Auth::id())
        ->firstOrFail();

    return view('technician.complaint-show', compact('complaint'));
}

public function updateStatus(Request $request, $id)
{
    $complaint = Complaint::where('id', $id)
        ->where('technician_id', Auth::id())
        ->firstOrFail();

    $request->validate([
        'status' => 'required|in:assigned,in_progress,resolved',
        'remarks' => 'nullable|string',
    ]);

    $complaint->status = $request->status;
    $complaint->remarks = $request->remarks;

    if ($request->status === 'resolved') {
        $complaint->resolved_at = now();
    } else {
        $complaint->resolved_at = null;
    }

    $complaint->save();

    return redirect()
        ->route('technician.complaints.show', $complaint->id)
        ->with('success', 'Complaint status updated successfully.');
}
}
