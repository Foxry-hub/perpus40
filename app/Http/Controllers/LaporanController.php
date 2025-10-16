<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan dengan filter
     */
    public function index(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'petugas'])) {
            abort(403, 'Unauthorized action.');
        }

        $query = Loan::with(['user', 'book']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('borrow_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('borrow_date', '<=', $request->end_date);
        }

        // Filter berdasarkan peminjam
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $loans = $query->orderBy('borrow_date', 'desc')->paginate(20);
        
        // Data untuk dropdown filter
        $users = \App\Models\User::where('role', 'peminjam')->orderBy('name')->get();

        return view('laporan.index', compact('loans', 'users'));
    }

    /**
     * Generate PDF laporan peminjaman
     */
    public function generatePDF(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'petugas'])) {
            abort(403, 'Unauthorized action.');
        }

        $query = Loan::with(['user', 'book']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('borrow_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('borrow_date', '<=', $request->end_date);
        }

        // Filter berdasarkan peminjam
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $loans = $query->orderBy('borrow_date', 'desc')->get();

        // Data untuk header laporan
        $filters = [
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'user_name' => $request->user_id ? \App\Models\User::find($request->user_id)->name : null,
        ];

        // Statistik
        $stats = [
            'total' => $loans->count(),
            'returned' => $loans->where('status', 'returned')->count(),
            'borrowed' => $loans->where('status', 'borrowed')->count(),
            'pending' => $loans->where('status', 'pending')->count(),
            'rejected' => $loans->where('status', 'rejected')->count(),
        ];

        $pdf = Pdf::loadView('laporan.pdf', compact('loans', 'filters', 'stats'));
        
        $filename = 'Laporan_Peminjaman_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Preview laporan sebelum download
     */
    public function preview(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'petugas'])) {
            abort(403, 'Unauthorized action.');
        }

        $query = Loan::with(['user', 'book']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('borrow_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('borrow_date', '<=', $request->end_date);
        }

        // Filter berdasarkan peminjam
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $loans = $query->orderBy('borrow_date', 'desc')->get();

        // Data untuk header laporan
        $filters = [
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'user_name' => $request->user_id ? \App\Models\User::find($request->user_id)->name : null,
        ];

        // Statistik
        $stats = [
            'total' => $loans->count(),
            'returned' => $loans->where('status', 'returned')->count(),
            'borrowed' => $loans->where('status', 'borrowed')->count(),
            'pending' => $loans->where('status', 'pending')->count(),
            'rejected' => $loans->where('status', 'rejected')->count(),
        ];

        return view('laporan.preview', compact('loans', 'filters', 'stats'));
    }

    /**
     * Export laporan ke Excel
     */
    public function generateExcel(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'petugas'])) {
            abort(403, 'Unauthorized action.');
        }

        $query = Loan::with(['user', 'book']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('borrow_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('borrow_date', '<=', $request->end_date);
        }

        // Filter berdasarkan peminjam
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $loans = $query->orderBy('borrow_date', 'desc')->get();

        $filename = 'Laporan_Peminjaman_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($loans) {
            $file = fopen('php://output', 'w');
            
            // Add BOM to fix UTF-8 in Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'No',
                'Peminjam',
                'Buku',
                'Penulis',
                'Tanggal Pinjam',
                'Jatuh Tempo',
                'Tanggal Kembali',
                'Status',
                'Durasi Pinjam (hari)'
            ]);

            // Data
            foreach ($loans as $index => $loan) {
                $duration = '';
                if ($loan->borrow_date && $loan->returned_at) {
                    $duration = \Carbon\Carbon::parse($loan->borrow_date)
                        ->diffInDays(\Carbon\Carbon::parse($loan->returned_at));
                } elseif ($loan->borrow_date) {
                    $duration = \Carbon\Carbon::parse($loan->borrow_date)
                        ->diffInDays(now());
                }

                $status = '';
                switch($loan->status) {
                    case 'returned': $status = 'Dikembalikan'; break;
                    case 'borrowed': $status = 'Dipinjam'; break;
                    case 'pending': $status = 'Menunggu'; break;
                    case 'rejected': $status = 'Ditolak'; break;
                    default: $status = $loan->status;
                }

                fputcsv($file, [
                    $index + 1,
                    $loan->user->name,
                    $loan->book->title,
                    $loan->book->author,
                    $loan->borrow_date ? \Carbon\Carbon::parse($loan->borrow_date)->format('d/m/Y') : '-',
                    $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') : '-',
                    $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y') : '-',
                    $status,
                    $duration . ' hari'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
