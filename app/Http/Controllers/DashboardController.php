<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard();
            case 'petugas':
                return $this->petugasDashboard();
            case 'peminjam':
                return $this->peminjamDashboard();
            default:
                return redirect()->route('login');
        }
    }

    private function adminDashboard()
    {
        // Data statistik per bulan (6 bulan terakhir)
        $monthlyLoans = [];
        $monthlyReturns = [];
        $monthLabels = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabels[] = $date->format('M Y');
            
            $monthlyLoans[] = Loan::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
                
            $monthlyReturns[] = Loan::whereYear('returned_at', $date->year)
                ->whereMonth('returned_at', $date->month)
                ->whereNotNull('returned_at')
                ->count();
        }
        
        // Data kategori buku
        $categoryStats = Book::select('categories.name', DB::raw('count(*) as total'))
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->get();
            
        // Data status peminjaman untuk pie chart
        $loanStatusData = [
            'pending' => Loan::where('status', 'pending')->count(),
            'borrowed' => Loan::where('status', 'borrowed')->count(),
            'returned' => Loan::where('status', 'returned')->count(),
        ];
        
        $data = [
            'totalBooks' => Book::count(),
            'totalLoans' => Loan::count(),
            'activeLoans' => Loan::where('status', 'borrowed')->count(),
            'totalMembers' => User::where('role', 'peminjam')->count(),
            'pendingLoans' => Loan::with(['user', 'book'])
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get(),
            'popularBooks' => Book::withCount('loans')
                ->orderBy('loans_count', 'desc')
                ->take(5)
                ->get(),
            // Data untuk chart
            'monthLabels' => $monthLabels,
            'monthlyLoans' => $monthlyLoans,
            'monthlyReturns' => $monthlyReturns,
            'categoryStats' => $categoryStats,
            'loanStatusData' => $loanStatusData,
        ];

        return view('dashboard.admin', $data);
    }

    private function petugasDashboard()
    {
        $data = [
            'pendingLoans' => Loan::where('status', 'pending')->count(),
            'activeLoans' => Loan::where('status', 'borrowed')->count(),
            'overdueLoans' => Loan::where('status', 'borrowed')
                ->whereDate('due_date', '<', now())
                ->count(),
            'recentPendingLoans' => Loan::with(['user', 'book'])
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get()
        ];

        return view('dashboard.petugas', $data);
    }

    private function peminjamDashboard()
    {
        $userId = Auth::id();

        $data = [
            'activeBorrowings' => Loan::where('user_id', $userId)
                ->where('status', 'borrowed')
                ->count(),
            'pendingBorrowings' => Loan::where('user_id', $userId)
                ->where('status', 'pending')
                ->count(),
            'totalBorrowings' => Loan::where('user_id', $userId)->count(),
            'activeLoans' => Loan::with('book')
                ->where('user_id', $userId)
                ->where('status', 'borrowed')
                ->latest()
                ->get(),
            'recommendedBooks' => Book::inRandomOrder()
                ->take(4)
                ->get()
        ];

        return view('dashboard.peminjam', $data);
    }
}