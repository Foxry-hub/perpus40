# Update: Fitur Edit dan Hapus Komentar

## Tanggal Update
15 Oktober 2025

## Deskripsi
Menambahkan fitur edit dan hapus komentar dengan menu dropdown (titik 3) pada setiap komentar. Fitur ini memiliki authorization berbeda untuk setiap role:
- **Admin & Petugas**: Dapat menghapus komentar siapa saja
- **Peminjam**: Hanya dapat mengedit dan menghapus komentar sendiri

## Perubahan File

### 1. Database Migration
**File**: `database/migrations/2025_10_15_152553_add_soft_deletes_to_book_comments_table.php`
- Menambahkan kolom `deleted_at` untuk soft delete
- Menggunakan `softDeletes()` dan `dropSoftDeletes()`

### 2. Model
**File**: `app/Models/BookComment.php`
- Menambahkan trait `SoftDeletes`
- Import: `use Illuminate\Database\Eloquent\SoftDeletes;`

### 3. Controller
**File**: `app/Http/Controllers/BookController.php`

#### Method `updateComment()`
```php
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
```

#### Method `deleteComment()`
```php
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
```

### 4. Routes
**File**: `routes/web.php`
```php
Route::put('/comment/{comment}/update', [BookController::class, 'updateComment'])->name('comments.update');
Route::delete('/comment/{comment}/delete', [BookController::class, 'deleteComment'])->name('comments.delete');
```

### 5. View
**File**: `resources/views/books/show.blade.php`

#### Dropdown Menu (Titik 3)
Ditambahkan di header setiap komentar:
```blade
@auth
@if(Auth::user()->role === 'admin' || Auth::user()->role === 'petugas' || Auth::id() === $comment->user_id)
<div class="dropdown">
    <button class="btn btn-sm btn-link text-muted p-0" type="button" id="dropdownComment{{ $comment->id }}" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-ellipsis-v"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownComment{{ $comment->id }}">
        @if(Auth::id() === $comment->user_id)
        <li>
            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editCommentModal{{ $comment->id }}">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
        </li>
        @endif
        <li>
            <form action="{{ route('comments.delete', $comment->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="dropdown-item text-danger">
                    <i class="fas fa-trash me-2"></i>Hapus
                </button>
            </form>
        </li>
    </ul>
</div>
@endif
@endauth
```

#### Modal Edit Komentar
Ditambahkan setelah loop komentar:
```blade
@auth
@foreach($book->comments as $comment)
@if(Auth::id() === $comment->user_id)
<div class="modal fade" id="editCommentModal{{ $comment->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Komentar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Komentar</label>
                        <textarea class="form-control" name="comment" rows="4" required>{{ $comment->comment }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach
@endauth
```

## Fitur yang Ditambahkan

### 1. Menu Dropdown (Titik 3)
- Icon titik 3 vertikal (`fa-ellipsis-v`) di pojok kanan atas setiap komentar
- Hanya muncul untuk user yang memiliki permission (pemilik komentar atau admin/petugas)

### 2. Opsi Edit
- Hanya muncul untuk pemilik komentar
- Membuka modal edit dengan textarea berisi komentar saat ini
- Validasi: komentar required, max 1000 karakter
- Menggunakan method PUT

### 3. Opsi Hapus
- Muncul untuk pemilik komentar dan admin/petugas
- Konfirmasi JavaScript sebelum menghapus
- Menggunakan soft delete (data tidak benar-benar terhapus dari database)
- Menggunakan method DELETE

### 4. Authorization
- **Peminjam**: Hanya bisa edit/hapus komentar sendiri
- **Admin & Petugas**: Bisa hapus komentar siapa saja, tapi edit hanya milik sendiri
- Unauthorized access akan mendapat HTTP 403 error

## Cara Penggunaan

### Edit Komentar
1. Klik icon titik 3 di pojok kanan atas komentar Anda
2. Pilih "Edit"
3. Modal akan muncul dengan textarea berisi komentar saat ini
4. Edit komentar sesuai keinginan
5. Klik "Simpan Perubahan"
6. Komentar akan diperbarui dan halaman di-refresh

### Hapus Komentar
1. Klik icon titik 3 di pojok kanan atas komentar
2. Pilih "Hapus"
3. Konfirmasi penghapusan
4. Komentar akan dihapus (soft delete)
5. Halaman akan di-refresh

## Testing

### Test Edit Komentar
1. **Sebagai Peminjam (Pemilik Komentar)**:
   - Login sebagai peminjam
   - Buat komentar pada sebuah buku
   - Klik titik 3 pada komentar Anda
   - Klik "Edit"
   - Ubah komentar dan simpan
   - ✅ Komentar berhasil diupdate

2. **Sebagai Peminjam (Bukan Pemilik)**:
   - Login sebagai peminjam A
   - Lihat komentar dari peminjam B
   - ✅ Tidak ada icon titik 3 atau tombol edit

### Test Hapus Komentar
1. **Sebagai Peminjam (Pemilik Komentar)**:
   - Login sebagai peminjam
   - Klik titik 3 pada komentar Anda
   - Klik "Hapus"
   - Konfirmasi
   - ✅ Komentar berhasil dihapus

2. **Sebagai Admin/Petugas**:
   - Login sebagai admin atau petugas
   - Lihat komentar dari user lain
   - Klik titik 3 pada komentar tersebut
   - ✅ Ada opsi "Hapus"
   - Klik "Hapus" dan konfirmasi
   - ✅ Komentar berhasil dihapus

## Keamanan
- Menggunakan CSRF token pada semua form
- Authorization check di controller
- Soft delete untuk data retention
- Konfirmasi JavaScript sebelum hapus
- HTTP 403 untuk unauthorized access

## Notes
- Komentar yang dihapus menggunakan soft delete (tidak benar-benar hilang dari database)
- Data masih bisa di-restore jika diperlukan dengan query manual
- Icon titik 3 hanya muncul untuk user yang memiliki permission
- Modal edit hanya muncul untuk pemilik komentar
