# Update: Fitur Like/Dislike dan Reply Komentar

## Tanggal: 15 Oktober 2025

### 🎯 Fitur Baru

**Sistem Interaksi Komentar Buku**

User sekarang dapat berinteraksi dengan komentar buku melalui:
1. **Like/Dislike** - Memberikan feedback positif atau negatif pada komentar
2. **Reply Flat with Mention** - Membalas komentar dengan sistem mention/tag (tidak nested/bertingkat)

---

### 📊 Database Structure

#### Table: `comment_likes`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK ke users |
| book_comment_id | bigint | FK ke book_comments |
| is_like | boolean | true = like, false = dislike |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

**Unique Constraint:** `user_id` + `book_comment_id` (user hanya bisa like/dislike 1x per comment)

#### Table: `comment_replies`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| book_comment_id | bigint | FK ke book_comments |
| user_id | bigint | FK ke users |
| parent_user_id | bigint (nullable) | FK ke users (user yang di-mention/tag) |
| reply | text | Isi balasan |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

---

### 🔧 Models

#### CommentLike Model
```php
protected $fillable = ['user_id', 'book_comment_id', 'is_like'];

Relationships:
- belongsTo(User)
- belongsTo(BookComment)
```

#### CommentReply Model
```php
protected $fillable = ['book_comment_id', 'user_id', 'reply', 'parent_user_id'];

Relationships:
- belongsTo(User)
- belongsTo(BookComment)
- belongsTo(User, 'parent_user_id') as parentUser - User yang di-mention
```

#### BookComment Model (Updated)
```php
New Methods:
- likes() - HasMany relationship
- replies() - HasMany relationship
- likesCount() - Hitung jumlah like
- dislikesCount() - Hitung jumlah dislike
- userLikeStatus($userId) - Cek status like user (like/dislike/null)
```

---

### 🛣️ Routes

```php
POST /comment/{comment}/like     → BookController@likeComment
POST /comment/{comment}/reply    → BookController@replyComment (with parent_user_id)
```

---

### 🎨 UI Features

#### 1. **Like/Dislike Buttons**
- Icon thumbs up/down dengan counter
- Warna biru untuk like yang aktif
- Warna merah untuk dislike yang aktif
- Gray untuk yang belum di-click
- Update via form POST (no AJAX untuk simplicity)

#### 2. **Reply System (Flat with Mention/Tag)**
- Tombol "Balas" untuk toggle form reply
- Tombol "Balas" di setiap reply untuk mention user
- Form reply dengan avatar user
- **Mention Tag** menampilkan "Membalas: [Nama User]" dengan tombol X untuk clear
- Textarea untuk menulis balasan
- Button "Kirim" dan "Batal"
- Form tersembunyi by default

#### 3. **Replies Display (Flat Structure)**
- Tampil di bawah komentar utama **tanpa indentasi ke kanan** (flat)
- Background abu-abu untuk pembeda
- Avatar user yang reply (35x35px)
- Nama user + **mention tag** (jika ada): "User A → User B"
- Timestamp
- Tombol reply mini untuk membalas reply
- Sorted by oldest first (chronological)

#### 4. **Avatar Integration**
- Avatar di komentar utama (50x50px)
- Avatar di form reply (35x35px)  
- Avatar di list replies (35x35px)
- Fallback ke UI Avatars jika tidak ada foto

---

### 💡 Cara Kerja

#### Like/Dislike Flow:
1. User klik tombol Like atau Dislike
2. Form POST ke `/comment/{id}/like` dengan action='like' atau 'dislike'
3. Controller menggunakan `updateOrCreate`:
   - Jika belum pernah like/dislike → create new record
   - Jika sudah pernah → update is_like value
4. Redirect back dengan data terbaru
5. UI menampilkan counter dan highlight status

#### Reply Flow (Flat with Mention):
1. **Reply ke Komentar Utama:**
   - User klik tombol "Balas"
   - Form reply muncul
   - parent_user_id = null (tidak ada mention)
   
2. **Reply ke Reply (Mention):**
   - User klik icon reply di samping reply
   - Form reply muncul dengan mention tag
   - Mention tag menampilkan: "Membalas: [Nama User]"
   - parent_user_id = user_id dari reply yang di-mention
   
3. **Submit:**
   - Form POST ke `/comment/{id}/reply`
   - Controller create CommentReply dengan parent_user_id
   - Redirect back
   - Reply muncul di list dengan format: "User A → User B" (jika ada mention)

---

### 🎯 User Experience

**Komentar Section sekarang menampilkan:**
```
┌─────────────────────────────────────┐
│ [Avatar] User Name                  │
│          2 hours ago                │
│          Komentar text...           │
│          👍 5  👎 1  💬 Balas       │
│                                     │
│  ┌─ [Form Reply]                    │
│  │  Membalas: User X [X]            │ ← Mention tag (jika ada)
│  │  [Avatar] Textarea               │
│  │  [Kirim] [Batal]                 │
│  └──────────────────────────────    │
│                                     │
│  ┌─ Balasan (FLAT):                 │
│  │ [Avatar] User A                  │ ← Reply ke komentar
│  │          5 minutes ago [⤴]       │
│  │          Reply text...           │
│  │                                  │
│  │ [Avatar] User B → User A         │ ← Reply dengan mention
│  │          3 minutes ago [⤴]       │
│  │          Reply text...           │
│  │                                  │
│  │ [Avatar] User C → User B         │ ← Reply dengan mention
│  │          1 minute ago [⤴]        │
│  │          Reply text...           │
│  └──────────────────────────────    │
└─────────────────────────────────────┘
```

**Keuntungan Flat Structure:**
- ✅ Tidak ada indentasi bertingkat yang makin ke kanan
- ✅ Semua reply terlihat jelas di level yang sama
- ✅ Tetap tahu siapa membalas siapa melalui mention tag
- ✅ UI lebih clean dan responsive
- ✅ Lebih mudah dibaca di mobile

---

### 📁 Files Modified/Created

#### New Migrations
- `2025_10_15_142458_create_comment_likes_table.php`
- `2025_10_15_142512_create_comment_replies_table.php`

#### New Models
- `app/Models/CommentLike.php`
- `app/Models/CommentReply.php`

#### Modified Files
- `app/Models/BookComment.php` - Added relationships & helper methods
- `app/Http/Controllers/BookController.php` - Added likeComment() & replyComment()
- `routes/web.php` - Added 2 new routes
- `resources/views/books/show.blade.php` - Updated UI with like/dislike/reply features

---

### 🎨 Styling

```css
.reply-form {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
    border-left: 3px solid #667eea;
}

.replies-list {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
    border-left: 3px solid #ddd;
}
```

---

### 🔒 Security Features

1. **Authentication Required**: Like, dislike, dan reply hanya untuk user yang login
2. **Unique Constraint**: User tidak bisa like/dislike berkali-kali (updateOrCreate)
3. **Validation**: Reply dan comment divalidasi (max 1000 characters)
4. **CSRF Protection**: Semua form menggunakan @csrf token

---

### ✅ Testing Checklist

- [x] Migration berhasil dijalankan
- [x] Models dibuat dengan relationships
- [x] Routes terdaftar
- [x] Controller methods implemented
- [x] UI menampilkan like/dislike buttons
- [x] UI menampilkan reply button & form
- [x] Counter like/dislike bekerja
- [x] Reply form toggle bekerja
- [x] Replies ditampilkan dengan benar
- [x] Avatar integration working
- [x] No errors in code

---

### 📊 Data Flow

```
User Action
    ↓
Like/Dislike Button
    ↓
POST /comment/{id}/like
    ↓
BookController@likeComment
    ↓
updateOrCreate CommentLike
    ↓
Redirect back
    ↓
UI updates with new counts
```

```
User Action
    ↓
Balas Button
    ↓
Toggle Reply Form (JS)
    ↓
User types reply
    ↓
POST /comment/{id}/reply
    ↓
BookController@replyComment
    ↓
Create CommentReply
    ↓
Redirect back
    ↓
Reply appears in list
```

---

### 🚀 Future Enhancements

- [ ] AJAX implementation untuk no page reload
- [ ] Notification saat ada reply
- [ ] Edit/Delete reply
- [ ] Nested replies (reply to reply)
- [ ] Sort replies (newest/oldest)
- [ ] Load more replies pagination
- [ ] Emoji reactions (bukan hanya like/dislike)

---

**Status:** ✅ **COMPLETED & TESTED**  
**Version:** 1.2  
**Developer:** GitHub Copilot
