<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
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
        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini telah habis.');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        $book->decrement('stock');

        return back()->with('success', 'Buku berhasil dipinjam!');
    }

    /**
     * Mengupdate status peminjaman menjadi 'dikembalikan' (saat admin klik 'Tandai Kembali').
     */
    public function update(Request $request, $id)
{
    $loan = Loan::findOrFail($id);

    $loan->status = 'dikembalikan';
    $loan->returned_at = now();
    $loan->save();

    $loan->book->increment('stock');

    return back()->with('success', 'Buku telah berhasil dikembalikan!');
}

    /**
     * Menampilkan riwayat peminjaman untuk user yang sedang login.
     */
    public function history()
{
    // If user is admin, show all loans
    if (auth()->user()->role === 'admin') {
        $loans = Loan::with(['book', 'user'])
            ->latest('borrow_date')
            ->paginate(10);
    } else {
        // If regular user, show only their loans
        $loans = Loan::with(['book', 'user'])
            ->where('user_id', auth()->id())
            ->latest('borrow_date')
            ->paginate(10);
    }

    return view('peminjaman.riwayat', compact('loans'));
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
            'borrowed_date' => $validated['borrowed_date'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'dipinjam'
        ]);

        $book->decrement('stock');

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman baru berhasil dibuat.');
    }

    /**
     * Menghitung denda keterlambatan.
     */
    private function calculateFine($loan)
    {
        if ($loan->status !== 'dikembalikan') {
            return 0;
        }

        $dueDate = \Carbon\Carbon::parse($loan->due_date);
        $returnedDate = \Carbon\Carbon::parse($loan->returned_date);
        
        if ($returnedDate->gt($dueDate)) {
            $daysLate = $returnedDate->diffInDays($dueDate);
            return $daysLate * 1000; // Denda Rp 1.000 per hari
        }

        return 0;
    }
}