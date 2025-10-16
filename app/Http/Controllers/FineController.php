<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FineController extends Controller
{
    /**
     * Display a listing of fines
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'peminjam') {
            // Peminjam hanya lihat denda sendiri
            $fines = Fine::with(['loan.book', 'user'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } else {
            // Admin dan Petugas lihat semua denda
            $fines = Fine::with(['loan.book', 'user'])
                ->latest()
                ->get();
        }

        $totalUnpaid = $fines->where('paid', false)->sum('amount');
        $totalPaid = $fines->where('paid', true)->sum('amount');

        return view('fines.index', compact('fines', 'totalUnpaid', 'totalPaid'));
    }

    /**
     * Mark fine as paid
     */
    public function pay($fineId)
    {
        $fine = Fine::findOrFail($fineId);
        
        // Authorization check
        $user = Auth::user();
        if ($user->role === 'peminjam' && $fine->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $fine->markAsPaid();

        return back()->with('success', 'Denda berhasil dibayar!');
    }

    /**
     * Get unpaid fines count for current user
     */
    public function getUnpaidCount()
    {
        $count = Fine::where('user_id', Auth::id())
            ->unpaid()
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Get unpaid fines for current user (for popup)
     */
    public function getUnpaidFines()
    {
        $fines = Fine::with(['loan.book'])
            ->where('user_id', Auth::id())
            ->unpaid()
            ->get();

        return response()->json($fines);
    }
}
