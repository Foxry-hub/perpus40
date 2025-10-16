# Dokumentasi Sistem Notifikasi - Perpustakaan SMK 40

## Overview
Sistem notifikasi real-time yang memberikan informasi kepada user berdasarkan role mereka (Admin, Petugas, Peminjam) mengenai aktivitas peminjaman buku dan status profil.

## Fitur Utama

### 1. **Notifikasi Berdasarkan Role**

#### 👤 Peminjam
- ✅ **Peminjaman Disetujui** - Notifikasi saat permintaan peminjaman disetujui petugas
- ❌ **Peminjaman Ditolak** - Notifikasi saat permintaan peminjaman ditolak
- ⏰ **Reminder Jatuh Tempo** - Notifikasi otomatis H-1 sebelum batas pengembalian

#### 👔 Petugas
- 📋 **Permintaan Peminjaman Baru** - Notifikasi saat ada peminjam yang mengajukan pinjaman
- 📚 **Buku Dikembalikan** - Notifikasi saat peminjam mengembalikan buku

#### 🔧 Admin
- 📋 **Permintaan Peminjaman Baru** - Sama seperti petugas
- 📚 **Buku Dikembalikan** - Sama seperti petugas
- ✨ **Profil User Lengkap** - Notifikasi saat user melengkapi profil untuk pertama kali

### 2. **Fitur Notifikasi**

- **Real-time Badge Counter** - Jumlah notifikasi belum dibaca ditampilkan di sidebar
- **Icon Per Kategori** - Setiap jenis notifikasi punya icon yang berbeda
- **Mark as Read** - Tandai notifikasi sudah dibaca satu per satu
- **Mark All as Read** - Tandai semua notifikasi sudah dibaca sekaligus
- **Delete Notification** - Hapus notifikasi yang tidak diperlukan
- **Timestamp** - Menampilkan waktu relatif (5 minutes ago, 2 hours ago, etc.)
- **Visual Distinction** - Notifikasi belum dibaca punya highlight berbeda

## Struktur Database

### Table: `notifications`

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK ke users table |
| type | enum | Jenis notifikasi (loan_approved, loan_rejected, etc.) |
| title | string | Judul notifikasi |
| message | text | Isi pesan notifikasi |
| loan_id | bigint (nullable) | FK ke loans table (jika terkait peminjaman) |
| is_read | boolean | Status sudah dibaca atau belum |
| created_at | timestamp | Waktu notifikasi dibuat |
| updated_at | timestamp | Waktu terakhir diupdate |

### Enum Types

```php
'loan_approved'      // Peminjaman disetujui
'loan_rejected'      // Peminjaman ditolak
'loan_reminder'      // Reminder jatuh tempo
'loan_request'       // Permintaan peminjaman baru
'loan_return'        // Buku dikembalikan
'profile_completed'  // Profil user lengkap
```

## Routes

```php
GET    /notifications                    // Tampilkan semua notifikasi
POST   /notifications/{id}/read          // Tandai 1 notifikasi sebagai sudah dibaca
POST   /notifications/mark-all-read      // Tandai semua sebagai sudah dibaca
DELETE /notifications/{id}               // Hapus 1 notifikasi
GET    /notifications/unread-count       // Get jumlah notifikasi belum dibaca (AJAX)
```

## Controller Methods

### NotificationController

```php
public function index()
// Menampilkan semua notifikasi user yang login
// Diurutkan dari yang terbaru
// Dengan pagination 15 per halaman

public function markAsRead($id)
// Tandai 1 notifikasi sebagai sudah dibaca
// Update is_read menjadi true

public function markAllAsRead()
// Tandai semua notifikasi user sebagai sudah dibaca
// Update semua notifikasi yang is_read = false

public function destroy($id)
// Hapus 1 notifikasi
// Authorization: hanya pemilik notifikasi yang bisa hapus

public function getUnreadCount()
// Return jumlah notifikasi belum dibaca dalam format JSON
// Untuk AJAX call dari frontend
```

## Model Methods

### User Model

```php
public function notifications()
// Relationship: User has many Notifications
// Return: HasMany relationship

public function unreadNotificationsCount()
// Menghitung jumlah notifikasi yang belum dibaca
// Return: integer
```

### Notification Model

```php
public function user()
// Relationship: Notification belongs to User
// Return: BelongsTo relationship

public function loan()
// Relationship: Notification belongs to Loan (nullable)
// Return: BelongsTo relationship

public function getIconAttribute()
// Accessor untuk mendapatkan Font Awesome icon berdasarkan type
// Return: string (icon class)
```

## Auto Triggers

### 1. Loan Request (Permintaan Peminjaman)
**File**: `app/Http/Controllers/LoanController.php` → `store()`
**Trigger**: Saat peminjam klik tombol "Pinjam" di detail buku
**Target**: Admin + Petugas
```php
Notification::create([
    'user_id' => $staffUser->id,
    'type' => 'loan_request',
    'title' => 'Permintaan Peminjaman Baru',
    'message' => 'User mengajukan peminjaman buku "..."',
    'loan_id' => $loan->id
]);
```

### 2. Loan Approved (Peminjaman Disetujui)
**File**: `app/Http/Controllers/LoanController.php` → `update()`
**Trigger**: Saat petugas klik "Setujui" di halaman permintaan peminjaman
**Target**: Peminjam yang mengajukan
```php
Notification::create([
    'user_id' => $loan->user_id,
    'type' => 'loan_approved',
    'title' => 'Peminjaman Disetujui',
    'message' => 'Permintaan peminjaman buku "..." telah disetujui...',
    'loan_id' => $loan->id
]);
```

### 3. Loan Rejected (Peminjaman Ditolak)
**File**: `app/Http/Controllers/LoanController.php` → `update()`
**Trigger**: Saat petugas klik "Tolak" di halaman permintaan peminjaman
**Target**: Peminjam yang mengajukan
```php
Notification::create([
    'user_id' => $loan->user_id,
    'type' => 'loan_rejected',
    'title' => 'Peminjaman Ditolak',
    'message' => 'Permintaan peminjaman buku "..." ditolak.',
    'loan_id' => $loan->id
]);
```

### 4. Loan Return (Buku Dikembalikan)
**File**: `app/Http/Controllers/LoanController.php` → `update()`
**Trigger**: Saat peminjam mengembalikan buku
**Target**: Admin + Petugas
```php
Notification::create([
    'user_id' => $staffUser->id,
    'type' => 'loan_return',
    'title' => 'Buku Dikembalikan',
    'message' => 'User telah mengembalikan buku "..."',
    'loan_id' => $loan->id
]);
```

### 5. Profile Completed (Profil Lengkap)
**File**: `app/Http/Controllers/UserProfileController.php` → `update()`
**Trigger**: Saat user melengkapi profil untuk pertama kali (is_complete berubah dari false ke true)
**Target**: Admin
```php
Notification::create([
    'user_id' => $admin->id,
    'type' => 'profile_completed',
    'title' => 'Profil User Lengkap',
    'message' => 'User telah melengkapi profilnya.',
    'loan_id' => null
]);
```

### 6. Loan Reminder (Reminder Jatuh Tempo) - AUTOMATIC
**File**: `app/Console/Commands/SendLoanReminders.php`
**Trigger**: Otomatis setiap hari jam 08:00 via Laravel Scheduler
**Target**: Peminjam yang bukunya jatuh tempo besok
**Schedule**: `routes/console.php`

```php
Schedule::command('loans:send-reminders')->dailyAt('08:00');
```

Command akan:
1. Cek semua peminjaman dengan status 'borrowed'
2. Filter yang jatuh tempo besok
3. Cek apakah sudah ada reminder hari ini (prevent duplicate)
4. Kirim notifikasi reminder

## UI Components

### 1. Sidebar Notification Button
**Location**: `resources/views/layouts/app.blade.php`
**Features**:
- Icon bell dengan badge unread count
- Badge hanya muncul jika ada notifikasi belum dibaca
- Link ke halaman notifikasi

```blade
<a href="{{ route('notifications.index') }}" class="btn">
    <i class="fas fa-bell"></i>Notifikasi
    @if(Auth::user()->unreadNotificationsCount() > 0)
        <span class="badge">{{ Auth::user()->unreadNotificationsCount() }}</span>
    @endif
</a>
```

### 2. Notifications Index Page
**Location**: `resources/views/notifications/index.blade.php`
**Features**:
- List semua notifikasi dengan pagination
- Visual distinction (unread = highlighted background)
- Icon berbeda per type
- Timestamp relatif (5 minutes ago)
- Tombol "Mark as Read" per item
- Tombol "Mark All as Read" di header
- Tombol delete per item
- Empty state jika tidak ada notifikasi

## Icon Mapping

| Type | Icon | Color |
|------|------|-------|
| loan_approved | fa-check-circle | Green |
| loan_rejected | fa-times-circle | Red |
| loan_reminder | fa-clock | Orange |
| loan_request | fa-book-open | Blue |
| loan_return | fa-undo | Purple |
| profile_completed | fa-user-check | Teal |

## Testing

### Manual Testing Steps

#### 1. Test Notification Creation
```php
// Di Tinker
php artisan tinker

// Test create notification
Notification::create([
    'user_id' => 1,
    'type' => 'loan_approved',
    'title' => 'Test',
    'message' => 'Testing notification',
    'loan_id' => null
]);
```

#### 2. Test Loan Request Flow
1. Login sebagai Peminjam
2. Buka detail buku
3. Klik "Pinjam Buku"
4. Login sebagai Petugas/Admin
5. Cek icon notifikasi (harus ada badge)
6. Buka halaman notifikasi
7. Harus ada notifikasi "Permintaan Peminjaman Baru"

#### 3. Test Loan Approval
1. Login sebagai Petugas
2. Buka halaman Permintaan Peminjaman
3. Klik "Setujui" pada salah satu permintaan
4. Logout dan login sebagai Peminjam
5. Cek notifikasi (harus ada "Peminjaman Disetujui")

#### 4. Test Reminder Command
```bash
# Buat data testing dulu (loan yang jatuh tempo besok)
php artisan tinker
$loan = Loan::first();
$loan->due_date = now()->addDay();
$loan->status = 'borrowed';
$loan->save();
exit

# Test command
php artisan loans:send-reminders

# Cek database
php artisan tinker
Notification::where('type', 'loan_reminder')->latest()->first();
```

#### 5. Test Mark as Read
1. Login dengan user yang punya notifikasi
2. Buka halaman notifikasi
3. Klik tombol centang di notifikasi
4. Notifikasi harus berubah dari highlighted ke normal
5. Badge counter berkurang

#### 6. Test Delete
1. Di halaman notifikasi
2. Klik tombol trash
3. Konfirmasi delete
4. Notifikasi hilang dari list

## Troubleshooting

### Notifikasi tidak muncul
1. Cek database table `notifications` apakah data tersimpan
2. Cek method `unreadNotificationsCount()` di User model
3. Clear cache: `php artisan cache:clear`
4. Cek console browser untuk error JavaScript

### Badge counter tidak update
1. Refresh halaman
2. Cek query `unreadNotificationsCount()` 
3. Pastikan is_read column ter-update dengan benar

### Reminder tidak jalan otomatis
1. Pastikan scheduler berjalan (lihat SCHEDULER_SETUP.md)
2. Test manual: `php artisan loans:send-reminders`
3. Cek log: `tail -f storage/logs/laravel.log`

### Icon tidak muncul
1. Pastikan Font Awesome ter-load
2. Cek accessor `getIconAttribute()` di model
3. Cek console browser untuk error CSS

## Best Practices

1. **Jangan Spam Notifikasi**: Command reminder sudah dilengkapi anti-duplikasi
2. **Clean Up Old Notifications**: Pertimbangkan buat command untuk hapus notifikasi > 30 hari
3. **Monitor Database Size**: Table notifications bisa besar, setup auto-cleanup
4. **Index Database**: Pastikan ada index di `user_id` dan `is_read` untuk performa
5. **Soft Delete**: Pertimbangkan gunakan soft delete instead of hard delete

## Future Improvements

- [ ] Real-time notification dengan WebSocket/Pusher
- [ ] Email notification untuk event penting
- [ ] Push notification (Progressive Web App)
- [ ] Notification preferences per user
- [ ] Notification sound/toast
- [ ] Archive old notifications instead of delete
- [ ] Export notification history

## Files Modified/Created

### New Files
- `database/migrations/xxxx_create_notifications_table.php`
- `app/Models/Notification.php`
- `app/Http/Controllers/NotificationController.php`
- `app/Console/Commands/SendLoanReminders.php`
- `resources/views/notifications/index.blade.php`
- `SCHEDULER_SETUP.md`
- `NOTIFICATION_SYSTEM.md` (this file)

### Modified Files
- `app/Models/User.php` - Added notifications relationship & unreadNotificationsCount()
- `app/Http/Controllers/LoanController.php` - Added notification triggers
- `app/Http/Controllers/UserProfileController.php` - Added profile completion notification
- `resources/views/layouts/app.blade.php` - Changed Edit Profile button to Notification button
- `routes/web.php` - Added notification routes
- `routes/console.php` - Added scheduler for reminders

## Support

Untuk pertanyaan atau issue, hubungi developer atau buat issue di repository.

---
**Version**: 1.0  
**Last Updated**: October 15, 2025  
**Author**: Perpustakaan SMK 40 Development Team
