# Update: Like/Dislike untuk Balasan Komentar

## Tanggal Update
15 Oktober 2025

## Deskripsi
Menambahkan fitur like dan dislike untuk balasan komentar buku, melengkapi fitur like/dislike yang sudah ada pada komentar utama.

## Perubahan yang Dilakukan

### 1. Database Migration
**File:** `database/migrations/2025_10_15_151440_create_reply_likes_table.php`

Membuat tabel `reply_likes` dengan struktur:
- `id` - Primary key
- `user_id` - Foreign key ke tabel users
- `comment_reply_id` - Foreign key ke tabel comment_replies  
- `is_like` - Boolean (true = like, false = dislike)
- `timestamps`
- **Unique constraint** pada kombinasi `user_id` dan `comment_reply_id` untuk mencegah duplikasi

### 2. Model ReplyLike
**File:** `app/Models/ReplyLike.php`

Model untuk mengelola data like/dislike pada balasan komentar:

```php
class ReplyLike extends Model
{
    protected $fillable = ['user_id', 'comment_reply_id', 'is_like'];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke CommentReply
    public function reply()
    {
        return $this->belongsTo(CommentReply::class, 'comment_reply_id');
    }
}
```

### 3. Update Model CommentReply
**File:** `app/Models/CommentReply.php`

Menambahkan method untuk mengelola likes:

```php
// Relasi ke ReplyLike
public function likes()
{
    return $this->hasMany(ReplyLike::class, 'comment_reply_id');
}

// Hitung jumlah likes
public function likesCount()
{
    return $this->likes()->where('is_like', true)->count();
}

// Hitung jumlah dislikes
public function dislikesCount()
{
    return $this->likes()->where('is_like', false)->count();
}

// Cek status like user
public function userLikeStatus($userId)
{
    $like = $this->likes()->where('user_id', $userId)->first();
    if (!$like) return null;
    return $like->is_like ? 'like' : 'dislike';
}
```

### 4. Controller Method
**File:** `app/Http/Controllers/BookController.php`

Menambahkan method `likeReply`:

```php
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
```

**Cara Kerja:**
- Menggunakan `updateOrCreate` untuk toggle like/dislike
- Jika user belum pernah like/dislike, akan create record baru
- Jika sudah pernah, akan update nilai `is_like`
- Unique constraint di database mencegah duplikasi

### 5. Route
**File:** `routes/web.php`

Menambahkan route untuk like reply:

```php
Route::post('/reply/{reply}/like', [BookController::class, 'likeReply'])
    ->name('replies.like');
```

### 6. View (UI)
**File:** `resources/views/books/show.blade.php`

Menambahkan tombol like/dislike di setiap balasan komentar:

```blade
{{-- Like/Dislike Balasan --}}
<div class="mt-2">
    @auth
    @php
        $replyLikeStatus = $reply->userLikeStatus(Auth::id());
    @endphp
    <form action="{{ route('replies.like', $reply->id) }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="action" value="like">
        <button type="submit" class="btn btn-sm p-0 me-2 {{ $replyLikeStatus === 'like' ? 'text-primary' : 'text-muted' }}" title="Suka">
            <i class="fas fa-thumbs-up"></i>
            <span class="small ms-1">{{ $reply->likesCount() }}</span>
        </button>
    </form>
    <form action="{{ route('replies.like', $reply->id) }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="action" value="dislike">
        <button type="submit" class="btn btn-sm p-0 {{ $replyLikeStatus === 'dislike' ? 'text-danger' : 'text-muted' }}" title="Tidak Suka">
            <i class="fas fa-thumbs-down"></i>
            <span class="small ms-1">{{ $reply->dislikesCount() }}</span>
        </button>
    </form>
    @else
    <span class="text-muted small">
        <i class="fas fa-thumbs-up"></i> {{ $reply->likesCount() }}
        <i class="fas fa-thumbs-down ms-2"></i> {{ $reply->dislikesCount() }}
    </span>
    @endauth
</div>
```

**Fitur UI:**
- Tombol thumbs up (like) dan thumbs down (dislike)
- Counter jumlah likes dan dislikes
- Warna biru untuk tombol like yang aktif
- Warna merah untuk tombol dislike yang aktif
- Guest user hanya bisa melihat jumlah likes/dislikes tanpa tombol

## Cara Menggunakan

### Untuk User yang Login
1. Buka halaman detail buku
2. Scroll ke bagian komentar
3. Pada setiap balasan komentar, terdapat tombol like/dislike
4. Klik tombol thumbs up untuk like atau thumbs down untuk dislike
5. Tombol yang aktif akan berwarna (biru untuk like, merah untuk dislike)
6. Counter akan langsung update menampilkan jumlah likes/dislikes

### Toggle Like/Dislike
- Klik like saat sudah like = tetap like
- Klik dislike saat sudah like = berubah jadi dislike
- Klik like saat sudah dislike = berubah jadi like  
- Klik dislike saat sudah dislike = tetap dislike

## Testing

Untuk menguji fitur ini:

1. **Test Like Reply**
   - Login sebagai user
   - Buka halaman detail buku yang ada komentar dan balasannya
   - Klik tombol like pada salah satu balasan
   - Verifikasi counter bertambah dan tombol berwarna biru

2. **Test Dislike Reply**
   - Klik tombol dislike pada balasan yang sama
   - Verifikasi like berubah jadi dislike
   - Counter like berkurang, counter dislike bertambah
   - Tombol dislike berwarna merah

3. **Test Toggle**
   - Klik like lagi setelah dislike
   - Verifikasi berubah kembali ke like

4. **Test Unique Constraint**
   - Coba manipulasi form untuk kirim like yang sama berkali-kali
   - Hanya akan tersimpan 1 record per user per reply

5. **Test Guest User**
   - Logout
   - Buka halaman detail buku
   - Verifikasi hanya tampil counter tanpa tombol interaktif

## Catatan Teknis

- Menggunakan pattern yang sama dengan comment likes untuk konsistensi
- `updateOrCreate` memastikan tidak ada duplikasi data
- Unique constraint di database sebagai safety net
- Method `userLikeStatus()` mengembalikan 'like', 'dislike', atau null
- Counter menggunakan query realtime untuk akurasi data

## Integrasi dengan Fitur Lain

Fitur ini terintegrasi dengan:
- ✅ Sistem komentar buku
- ✅ Sistem balasan komentar (flat structure dengan mention)
- ✅ Like/dislike komentar utama
- ✅ Autentikasi user

## Files yang Dimodifikasi

1. ✅ `database/migrations/2025_10_15_151440_create_reply_likes_table.php` - Created
2. ✅ `app/Models/ReplyLike.php` - Created
3. ✅ `app/Models/CommentReply.php` - Updated
4. ✅ `app/Http/Controllers/BookController.php` - Updated
5. ✅ `routes/web.php` - Updated
6. ✅ `resources/views/books/show.blade.php` - Updated
