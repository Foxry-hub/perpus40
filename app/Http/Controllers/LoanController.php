<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Menampilkan halaman riwayat peminjaman untuk Admin.
     */
    public function index()
    {
        $loans = Loan::with(['user', 'book'])
            ->latest()
            ->paginate(15);
        return view('peminjaman.index', compact('loans'));
    }
    

    /**
     * Menampilkan form tambah peminjaman baru (untuk Admin).
     */
    public function create()
    {
        $books = Book::where('stock', '>', 0)->get();
        $users = User::where('role', 'user')->get();
        $categories = \App\Models\Category::all();
        
        return view('peminjaman.create', compact('books', 'users', 'categories'));
    }

    /**
     * Menyimpan data peminjaman baru (saat peminjam klik 'Pinjam').
     */
    public function store(Request $request, Book $book)
    {
        // Cek jika user sudah memiliki 2 peminjaman aktif
        $activeLoans = Loan::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'borrowed'])
            ->count();

        if ($activeLoans >= 2) {
            return back()->with('error', 'Maaf, Anda sudah memiliki 2 peminjaman aktif/pending.');
        }

        // Cek jika buku masih tersedia
        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini telah habis.');
        }

        // Cek jika user sudah meminjam buku yang sama dan belum dikembalikan
        $existingLoan = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'Anda sudah meminjam atau mengajukan peminjaman untuk buku ini.');
        }

        // Buat peminjaman dengan status pending
        $loan = Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'pending',
            'notes' => $request->notes
        ]);

        // Kirim notifikasi ke petugas dan admin
        $staff = User::whereIn('role', ['admin', 'petugas'])->get();
        foreach ($staff as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'loan_request',
                'title' => 'Permintaan Peminjaman Baru',
                'message' => Auth::user()->name . ' mengajukan peminjaman buku "' . $book->title . '"',
                'loan_id' => $loan->id
            ]);
        }

        return back()->with('success', 'Permintaan peminjaman berhasil dikirim! Menunggu persetujuan petugas.');
    }

    /**
     * Mengupdate status peminjaman menjadi 'dikembalikan' (saat admin klik 'Tandai Kembali').
     */
    public function update(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        $action = $request->input('action');

        switch ($action) {
            case 'approve':
                if ($loan->book->stock < 1) {
                    return back()->with('error', 'Maaf, stok buku sudah habis.');
                }

                $loan->status = 'borrowed';
                $loan->approved_by = Auth::id();
                $loan->approved_at = now();
                $loan->save();

                $loan->book->decrement('stock');
                
                // Kirim notifikasi ke peminjam
                Notification::create([
                    'user_id' => $loan->user_id,
                    'type' => 'loan_approved',
                    'title' => 'Peminjaman Disetujui',
                    'message' => 'Permintaan peminjaman buku "' . $loan->book->title . '" telah disetujui. Batas pengembalian: ' . $loan->due_date->format('d M Y'),
                    'loan_id' => $loan->id
                ]);
                
                $message = 'Peminjaman berhasil disetujui.';
                break;

            case 'reject':
                $loan->status = 'rejected';
                $loan->approved_by = Auth::id();
                $loan->approved_at = now();
                $loan->save();
                
                // Kirim notifikasi ke peminjam
                Notification::create([
                    'user_id' => $loan->user_id,
                    'type' => 'loan_rejected',
                    'title' => 'Peminjaman Ditolak',
                    'message' => 'Permintaan peminjaman buku "' . $loan->book->title . '" ditolak.',
                    'loan_id' => $loan->id
                ]);
                
                $message = 'Peminjaman ditolak.';
                break;

            case 'return':
                $loan->status = 'returned';
                $loan->returned_at = now();
                $loan->save();

                $loan->book->increment('stock');
                
                // Cek apakah terlambat dan buat denda jika perlu
                if ($loan->isOverdue()) {
                    $daysLate = $loan->getDaysOverdue();
                    $amount = $loan->calculateFine();
                    
                    \App\Models\Fine::create([
                        'loan_id' => $loan->id,
                        'user_id' => $loan->user_id,
                        'days_late' => $daysLate,
                        'amount' => $amount,
                        'paid' => false
                    ]);
                }
                
                // Kirim notifikasi ke petugas dan admin
                $staff = User::whereIn('role', ['admin', 'petugas'])->get();
                foreach ($staff as $user) {
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'loan_return',
                        'title' => 'Buku Dikembalikan',
                        'message' => $loan->user->name . ' telah mengembalikan buku "' . $loan->book->title . '"',
                        'loan_id' => $loan->id
                    ]);
                }
                
                $message = 'Buku telah berhasil dikembalikan!';
                break;

            default:
                return back()->with('error', 'Aksi tidak valid.');
        }

        return back()->with('success', $message);
    }

    /**
     * Menampilkan riwayat peminjaman untuk user yang sedang login.
     */
    public function history()
{
    // If user is admin, show all loans
    if (Auth::user()->role === 'admin') {
        $loans = Loan::with(['book', 'user'])
            ->latest('borrow_date')
            ->paginate(10);
    } else {
        // If regular user, show only their loans
        $loans = Loan::with(['book', 'user'])
            ->where('user_id', Auth::user()->id)
            ->latest('borrow_date')
            ->paginate(10);
    }

    return view('peminjaman.riwayat', compact('loans'));
}

    /**
     * Menampilkan riwayat peminjaman untuk peminjam (hanya punya mereka sendiri)
     */
    public function myLoans()
    {
        $loans = Loan::with(['book'])
            ->where('user_id', Auth::id())
            ->latest('borrow_date')
            ->paginate(10);

        return view('peminjaman.my-loans', compact('loans'));
    }

    /**
     * Menyimpan data peminjaman baru dari form admin.
     */
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrowed_date' => 'required|date',
            'due_date' => 'required|date|after:borrowed_date',
            'notes' => 'nullable|string|max:255'
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->stock < 1) {
            return back()
                ->withInput()
                ->with('error', 'Maaf, stok buku ini telah habis.');
        }

        $loan = Loan::create([
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'borrow_date' => $validated['borrowed_date'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'borrowed'
        ]);

        $book->decrement('stock');

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman baru berhasil dibuat.');
    }

    /**
     * Menghitung denda keterlambatan.
     */
    /**
     * Menampilkan daftar permintaan peminjaman yang perlu persetujuan
     */
    public function pending()
    {
        $loans = Loan::with(['user', 'book'])
            ->where('status', 'pending')
            ->orWhere('status', 'borrowed')
            ->latest()
            ->paginate(10);

        return view('peminjaman.pending', compact('loans'));
    }

    private function calculateFine($loan)
    {
        if ($loan->status !== 'returned') {
            return 0;
        }

        $dueDate = \Carbon\Carbon::parse($loan->due_date);
        $returnedDate = \Carbon\Carbon::parse($loan->returned_at);
        
        if ($returnedDate->gt($dueDate)) {
            $daysLate = $returnedDate->diffInDays($dueDate);
            return $daysLate * 1000; // Denda Rp 1.000 per hari
        }

        return 0;
    }
}