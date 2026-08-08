<?php

namespace App\Http\Controllers;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class EngineerController extends Controller
{
    // Dashboard
    public function dashboard()
{
    $complaints = Complaint::where('assigned_to', Auth::id())->get();

    return view('engineer.dashboard', compact('complaints'));
}

    // Single Complaint Detail
    

    // Change Complaint Status
   // Change Complaint Status
public function updateStatus(Request $request, $id)
{
    $complaint = Complaint::where('id', $id)
        ->where('assigned_to', auth()->id())
        ->firstOrFail();


    $request->validate([
        'status' => 'required|in:assigned,in_progress,resolved',
        'remarks' => 'nullable|string',
         'technician_id' => 'nullable|exists:users,id',
    ]);


    $complaint->update([
        'status' => $request->status,
        'remarks' => $request->remarks,
        'technician_id' => $request->technician_id,
        'resolved_at' => $request->status === 'resolved' ? now() : null,
    ]);


    return redirect()
        ->route('engineer.complaints.show', $complaint->id)
        ->with('success', 'Complaint status updated successfully');
}
    // Assigned Technicians
    public function technicians()
    {

    }

    // Assign Complaint to Technician
    public function assignTechnician(Request $request, $id)
    {

    }

    // Engineer Profile
    public function profile()
    {

    }

    public function complaints()
{
    $complaints = Complaint::where('assigned_to', Auth::id())->get();

    return view('engineer.complaints', compact('complaints'));
}


public function show($id)
{
    $complaint = Complaint::where('assigned_to', Auth::id())
        ->findOrFail($id);

    $technicians = User::where('role', 'technician')->get();

    return view('engineer.complaint_show', compact('complaint', 'technicians'));
}
}