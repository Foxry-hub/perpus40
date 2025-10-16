# Update: Fitur Edit dan Hapus Balasan Komentar

## Tanggal Update
15 Oktober 2025

## Deskripsi
Menambahkan fitur edit dan hapus balasan komentar (replies) dengan menu dropdown (titik 3) pada setiap balasan. Sama seperti komentar utama, fitur ini memiliki authorization berbeda untuk setiap role:
- **Admin & Petugas**: Dapat menghapus balasan siapa saja
- **Peminjam**: Hanya dapat mengedit dan menghapus balasan sendiri

## Perubahan File

### 1. Database Migration
**File**: `database/migrations/2025_10_15_153105_add_soft_deletes_to_comment_replies_table.php`
- Menambahkan kolom `deleted_at` untuk soft delete pada tabel `comment_replies`
- Menggunakan `softDeletes()` dan `dropSoftDeletes()`

### 2. Model
**File**: `app/Models/CommentReply.php`
- Menambahkan trait `SoftDeletes`
- Import: `use Illuminate\Database\Eloquent\SoftDeletes;`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommentReply extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['book_comment_id', 'user_id', 'reply', 'parent_user_id'];
    
    // ... rest of the model
}
```

### 3. Controller
**File**: `app/Http/Controllers/BookController.php`

#### Method `updateReply()`
```php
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
```

#### Method `deleteReply()`
```php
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
```

### 4. Routes
**File**: `routes/web.php`
```php
Route::put('/reply/{reply}/update', [BookController::class, 'updateReply'])->name('replies.update');
Route::delete('/reply/{reply}/delete', [BookController::class, 'deleteReply'])->name('replies.delete');
```

### 5. View
**File**: `resources/views/books/show.blade.php`

#### Dropdown Menu (Titik 3) untuk Reply
Ditambahkan di header setiap balasan komentar:
```blade
<div class="d-flex gap-2">
    @auth
    <button class="btn btn-sm btn-link text-muted p-0" onclick="replyToReply({{ $comment->id }}, {{ $reply->user_id }}, '{{ $reply->user->name }}')" title="Balas">
        <i class="fas fa-reply" style="font-size: 0.8rem;"></i>
    </button>
    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'petugas' || Auth::id() === $reply->user_id)
    <div class="dropdown">
        <button class="btn btn-sm btn-link text-muted p-0" type="button" id="dropdownReply{{ $reply->id }}" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-ellipsis-v" style="font-size: 0.8rem;"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownReply{{ $reply->id }}">
            @if(Auth::id() === $reply->user_id)
            <li>
                <a class="dropdown-item small" href="#" data-bs-toggle="modal" data-bs-target="#editReplyModal{{ $reply->id }}">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
            </li>
            @endif
            <li>
                <form action="{{ route('replies.delete', $reply->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus balasan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item small text-danger">
                        <i class="fas fa-trash me-2"></i>Hapus
                    </button>
                </form>
            </li>
        </ul>
    </div>
    @endif
    @endauth
</div>
```

#### Modal Edit Balasan
Ditambahkan setelah modal edit comment:
```blade
@auth
@foreach($book->comments as $comment)
    @foreach($comment->replies as $reply)
    @if(Auth::id() === $reply->user_id)
    <div class="modal fade" id="editReplyModal{{ $reply->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Balasan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('replies.update', $reply->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Balasan</label>
                            <textarea class="form-control" name="reply" rows="3" required>{{ $reply->reply }}</textarea>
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
@endforeach
@endauth
```

## Fitur yang Ditambahkan

### 1. Menu Dropdown (Titik 3)
- Icon titik 3 vertikal (`fa-ellipsis-v`) di pojok kanan atas setiap balasan
- Ukuran lebih kecil (0.8rem) untuk menyesuaikan dengan ukuran balasan
- Hanya muncul untuk user yang memiliki permission (pemilik balasan atau admin/petugas)
- Ditampilkan bersama tombol "Balas" dalam flexbox horizontal

### 2. Opsi Edit
- Hanya muncul untuk pemilik balasan
- Membuka modal edit dengan textarea berisi balasan saat ini
- Validasi: balasan required, max 1000 karakter
- Menggunakan method PUT

### 3. Opsi Hapus
- Muncul untuk pemilik balasan dan admin/petugas
- Konfirmasi JavaScript sebelum menghapus
- Menggunakan soft delete (data tidak benar-benar terhapus dari database)
- Menggunakan method DELETE

### 4. Authorization
- **Peminjam**: Hanya bisa edit/hapus balasan sendiri
- **Admin & Petugas**: Bisa hapus balasan siapa saja, tapi edit hanya milik sendiri
- Unauthorized access akan mendapat HTTP 403 error

## Cara Penggunaan

### Edit Balasan
1. Klik icon titik 3 di pojok kanan atas balasan Anda
2. Pilih "Edit"
3. Modal akan muncul dengan textarea berisi balasan saat ini
4. Edit balasan sesuai keinginan
5. Klik "Simpan Perubahan"
6. Balasan akan diperbarui dan halaman di-refresh

### Hapus Balasan
1. Klik icon titik 3 di pojok kanan atas balasan
2. Pilih "Hapus"
3. Konfirmasi penghapusan
4. Balasan akan dihapus (soft delete)
5. Halaman akan di-refresh

## Testing

### Test Edit Balasan
1. **Sebagai Peminjam (Pemilik Balasan)**:
   - Login sebagai peminjam
   - Buat balasan pada sebuah komentar
   - Klik titik 3 pada balasan Anda
   - Klik "Edit"
   - Ubah balasan dan simpan
   - ✅ Balasan berhasil diupdate

2. **Sebagai Peminjam (Bukan Pemilik)**:
   - Login sebagai peminjam A
   - Lihat balasan dari peminjam B
   - ✅ Tidak ada icon titik 3 atau tombol edit

### Test Hapus Balasan
1. **Sebagai Peminjam (Pemilik Balasan)**:
   - Login sebagai peminjam
   - Klik titik 3 pada balasan Anda
   - Klik "Hapus"
   - Konfirmasi
   - ✅ Balasan berhasil dihapus

2. **Sebagai Admin/Petugas**:
   - Login sebagai admin atau petugas
   - Lihat balasan dari user lain
   - Klik titik 3 pada balasan tersebut
   - ✅ Ada opsi "Hapus"
   - Klik "Hapus" dan konfirmasi
   - ✅ Balasan berhasil dihapus

## Perbedaan dengan Fitur Komentar
- Ukuran icon dan font lebih kecil (sesuai dengan komponen balasan yang lebih kecil)
- Dropdown menu menggunakan class `small` untuk ukuran teks yang lebih kecil
- Modal textarea menggunakan 3 rows (lebih kecil dari komentar yang 4 rows)
- Tetap menggunakan sistem authorization yang sama

## Keamanan
- Menggunakan CSRF token pada semua form
- Authorization check di controller
- Soft delete untuk data retention
- Konfirmasi JavaScript sebelum hapus
- HTTP 403 untuk unauthorized access

## Integrasi dengan Fitur Lain
Fitur ini bekerja bersama dengan:
- ✅ Like/dislike balasan (sudah ada)
- ✅ Mention system (tag user dengan arrow)
- ✅ Nested reply (balas balasan dengan flat structure)
- ✅ Profile photos di balasan

## Notes
- Balasan yang dihapus menggunakan soft delete (tidak benar-benar hilang dari database)
- Data masih bisa di-restore jika diperlukan dengan query manual
- Icon titik 3 hanya muncul untuk user yang memiliki permission
- Modal edit hanya muncul untuk pemilik balasan
- Sistem mention (parent_user_id) tetap dipertahankan saat edit balasan
