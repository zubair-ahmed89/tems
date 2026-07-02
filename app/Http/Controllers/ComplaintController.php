<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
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

    return view('admin.complaints', compact('complaints'));
}

public function edit($id)
{
$complaint = Complaint::findOrFail($id);
return view('admin.complaints.edit', compact('complaint'));
}

public function update(Request $request, $id)
{
$request->validate([
'status' => 'required'
]);

$complaint = Complaint::findOrFail($id);

$complaint->update([
    'status' => $request->status
]);

return redirect()->route('admin.complaints.index')
                 ->with('success', 'Complaint status updated successfully.');

}

}