<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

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
            'publisher'      => 'nullable|string|max:255',
            'isbn'           => 'nullable|string|max:50',
            'description'    => 'nullable|string',
            'stock'          => 'required|integer|min:0',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'year_published' => 'nullable|integer|min:1000|max:' . date('Y'),
            'category_id'    => 'nullable|exists:categories,id',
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
        // Ambil buku rekomendasi dari kategori yang sama (maksimal 4 buku)
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();
        
        return view('books.show', compact('book', 'relatedBooks'));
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
            'publisher'      => 'nullable|string|max:255',
            'isbn'           => 'nullable|string|max:50',
            'description'    => 'nullable|string',
            'stock'          => 'required|integer|min:0',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'year_published' => 'nullable|integer|min:1000|max:' . date('Y'),
            'category_id'    => 'nullable|exists:categories,id',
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

    /**
     * Rate a book
     */
    public function rate(Request $request, Book $book)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5'
        ]);

        $rating = $book->ratings()->updateOrCreate(
            ['user_id' => Auth::id()],
            ['rating' => $request->rating]
        );

        return back()->with('success', 'Rating berhasil diberikan!');
    }

    /**
     * Comment on a book
     */
    public function comment(Request $request, Book $book)
    {
        $request->validate([
            'comment' => 'required|string|max:1000'
        ]);

        $comment = $book->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function likeComment(Request $request, $commentId)
    {
        $like = \App\Models\CommentLike::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_comment_id' => $commentId
            ],
            [
                'is_like' => $request->action === 'like'
            ]
        );

        return back();
    }

    public function replyComment(Request $request, $commentId)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
            'parent_user_id' => 'nullable|exists:users,id'
        ]);

        \App\Models\CommentReply::create([
            'book_comment_id' => $commentId,
            'user_id' => Auth::id(),
            'reply' => $request->reply,
            'parent_user_id' => $request->parent_user_id
        ]);

        return back()->with('success', 'Balasan berhasil ditambahkan!');
    }

    public function likeReply(Request $request, $replyId)
    {
        $like = \App\Models\ReplyLike::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'comment_reply_id' => $replyId
            ],
            [
                'is_like' => $request->action === 'like'
            ]
        );

        return back();
    }

    public function updateComment(Request $request, $commentId)
    {
        $comment = \App\Models\BookComment::findOrFail($commentId);

        // Authorization: peminjam hanya bisa edit komentar sendiri
        // admin dan petugas bisa edit semua komentar
        $user = Auth::user();
        if ($user->role === 'peminjam' && $comment->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment->update([
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Komentar berhasil diperbarui!');
    }

    public function deleteComment($commentId)
    {
        $comment = \App\Models\BookComment::findOrFail($commentId);

        // Authorization: peminjam hanya bisa hapus komentar sendiri
        // admin dan petugas bisa hapus semua komentar
        $user = Auth::user();
        if ($user->role === 'peminjam' && $comment->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $comment->delete(); // Soft delete

        return back()->with('success', 'Komentar berhasil dihapus!');
    }

    public function updateReply(Request $request, $replyId)
    {
        $reply = \App\Models\CommentReply::findOrFail($replyId);

        // Authorization: peminjam hanya bisa edit balasan sendiri
        // admin dan petugas bisa edit semua balasan
        $user = Auth::user();
        if ($user->role === 'peminjam' && $reply->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $reply->update([
            'reply' => $request->reply
        ]);

        return back()->with('success', 'Balasan berhasil diperbarui!');
    }

    public function deleteReply($replyId)
    {
        $reply = \App\Models\CommentReply::findOrFail($replyId);

        // Authorization: peminjam hanya bisa hapus balasan sendiri
        // admin dan petugas bisa hapus semua balasan
        $user = Auth::user();
        if ($user->role === 'peminjam' && $reply->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $reply->delete(); // Soft delete

        return back()->with('success', 'Balasan berhasil dihapus!');
    }
}
