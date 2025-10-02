<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // Tampilkan daftar buku dengan fitur pencarian
    public function index(Request $request)
    {
        $query = Book::query();

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books = $query->latest()->paginate(10);
        $categories = \App\Models\Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    // Tampilkan form tambah buku baru
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('books.create', compact('categories'));
    }

    // Simpan buku baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'synopsis'       => 'nullable|string',
            'stock'          => 'required|integer|min:0',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'year_published' => 'nullable|integer|min:1000|max:' . date('Y'),
        ]);

        $data = $request->all();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('peminjaman.create')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Tampilkan detail buku
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // Tampilkan form edit buku
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update data buku
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'synopsis'       => 'nullable|string',
            'stock'          => 'required|integer|min:0',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'year_published' => 'nullable|integer|min:1000|max:' . date('Y'),
        ]);

        $data = $request->all();

        if ($request->hasFile('cover_image')) {
            // Hapus gambar lama jika ada
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('peminjaman.create')->with('success', 'Data buku berhasil diperbarui!');
    }

    // Hapus buku
    public function destroy(Book $book)
    {
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('create.peminjaman')->with('success', 'Buku berhasil dihapus!');
    }
}
