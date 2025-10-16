<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = [
        'loan_id',
        'user_id',
        'days_late',
        'amount',
        'paid',
        'paid_at'
    ];

    protected $casts = [
        'paid' => 'boolean',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2'
    ];

    // Denda per hari (dalam rupiah)
    const FINE_PER_DAY = 1000;

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung total denda berdasarkan hari keterlambatan
     */
    public static function calculateAmount($daysLate)
    {
        return $daysLate * self::FINE_PER_DAY;
    }

    /**
     * Tandai denda sebagai sudah dibayar
     */
    public function markAsPaid()
    {
        $this->update([
            'paid' => true,
            'paid_at' => now()
        ]);
    }

    /**
     * Scope untuk denda yang belum dibayar
     */
    public function scopeUnpaid($query)
    {
        return $query->where('paid', false);
    }

    /**
     * Scope untuk denda yang sudah dibayar
     */
    public function scopePaid($query)
    {
        return $query->where('paid', true);
    }
}
