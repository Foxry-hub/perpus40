<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'loan_id',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
    ];

    // Relationship dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan Loan
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    // Get icon based on type
    public function getIconAttribute()
    {
        return match($this->type) {
            'loan_approved' => 'fa-check-circle text-success',
            'loan_rejected' => 'fa-times-circle text-danger',
            'loan_reminder' => 'fa-clock text-warning',
            'loan_request' => 'fa-book text-info',
            'loan_return' => 'fa-undo text-primary',
            'profile_completed' => 'fa-user-check text-success',
            default => 'fa-bell text-secondary',
        };
    }
}

