<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\User;
use App\Models\Exchange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function create()
    {
        $exchanges = Exchange::all();
        return view('complaints.create', compact('exchanges'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exchange_id' => 'required',
            'issue_type' => 'required',
            'description' => 'required',
            'priority' => 'required',
        ]);

        $ticketNo = 'TEMS-' . strtoupper(uniqid());

        Complaint::create([
            'ticket_no' => $ticketNo,
            'user_id' => Auth::id(),
            'exchange_id' => $request->exchange_id,
            'issue_type' => $request->issue_type,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Complaint Created Successfully');
    }
    public function index()
{
    $complaints = Complaint::with('user', 'exchange')->get();

    return view('admin.complaints.index', compact('complaints'));
}

public function edit($id)
{
    // Complaint fetch karo
    $complaint = Complaint::findOrFail($id);

    // Sirf Engineer users fetch karo
    $engineers = User::where('role', 'engineer')->get();
    $technicians = User::where('role', 'technician')->get();

    // Dono variables view me bhejo
    return view('admin.complaints.edit', compact('complaint', 'engineers','technicians'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,assigned,in_progress,resolved,closed',
        'assigned_to' => 'nullable|exists:users,id',
        'technician_id' => 'nullable|exists:users,id',
        'remarks' => 'nullable|string',
    ]);

    $complaint = Complaint::findOrFail($id);

    $complaint->update([
    'status' => $request->status,
    'assigned_to' => $request->assigned_to,
     'technician_id' => $request->technician_id,
    'remarks' => $request->remarks,
    'resolved_at' => $request->status == 'resolved'
                        ? now()
                        : $complaint->resolved_at,
]);

    return redirect()->route('admin.complaints.index')
                     ->with('success', 'Complaint updated successfully.');
}
}