<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_no',
        'user_id',
        'exchange_id',
        'issue_type',
        'description',
        'priority',
        'status',
        'assigned_to',
        'resolved_at',
        'remarks',
        'technician_id',
    ];

    // 👤 Complaint belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🏢 Complaint belongs to Exchange
    public function exchange()
    {
        return $this->belongsTo(Exchange::class);
    }

    // 👨‍🔧 Assigned Engineer/Technician
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function technician()
{
    return $this->belongsTo(User::class, 'technician_id');
}

 


}