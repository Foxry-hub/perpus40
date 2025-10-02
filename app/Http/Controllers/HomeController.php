<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Menampilkan dashboard yang sesuai dengan role user.
     */
    public function index()
    {
        // Cek role user yang sedang login
        if (Auth::user()->role == 'admin') {

            // Jika ADMIN, tampilkan halaman manajemen buku yang sudah ada
            return redirect()->route('buku.index');

        } else {

            // Jika PEMINJAM, tampilkan dashboard baru yang keren
            $books = Book::latest()->take(10)->get(); // Ambil 10 buku terbaru
            return view('dashboard_peminjam', compact('books'));
        }
    }
}