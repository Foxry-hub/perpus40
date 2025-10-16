<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'book_id', 
        'borrow_date',
        'due_date',
        'returned_at',
        'status',
        'approved_by',
        'approved_at'
    ];
    
    protected $casts = [
        'borrow_date' => 'datetime',
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
        'approved_at' => 'datetime'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    /**
     * Cek apakah peminjaman terlambat
     */
    public function isOverdue()
    {
        if ($this->status === 'returned') {
            return false;
        }
        return $this->due_date && now()->gt($this->due_date);
    }

    /**
     * Dapatkan jumlah hari keterlambatan
     */
    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return now()->diffInDays($this->due_date);
    }

    /**
     * Hitung denda untuk peminjaman ini
     */
    public function calculateFine()
    {
        $daysLate = $this->getDaysOverdue();
        if ($daysLate <= 0) {
            return 0;
        }
        return Fine::calculateAmount($daysLate);
    }

    /**
     * Status yang mungkin untuk peminjaman
     */
    public static $statuses = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'borrowed' => 'Sedang Dipinjam',
        'returned' => 'Dikembalikan',
        'overdue' => 'Terlambat'
    ];
}