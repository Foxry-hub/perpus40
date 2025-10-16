# Update: Riwayat Peminjaman Terpisah untuk Peminjam

## Tanggal: 15 Oktober 2025

### 🎯 Fitur Baru

**Halaman Riwayat Peminjaman Khusus Peminjam**

Peminjam sekarang memiliki halaman riwayat peminjaman sendiri yang terpisah dari admin/petugas.

### ✨ Perbedaan dengan Admin/Petugas

| Aspek | Peminjam | Admin/Petugas |
|-------|----------|---------------|
| **Route** | `/peminjaman/saya` | `/peminjaman/riwayat` |
| **Menu Sidebar** | "Riwayat Peminjaman" | "Riwayat Pinjam" |
| **Data Ditampilkan** | Hanya milik peminjam sendiri | Semua peminjaman dari semua user |
| **Kolom Tabel** | Tanpa kolom "Peminjam" | Ada kolom "Peminjam" |
| **Aksi** | Tidak ada aksi | Bisa tandai selesai |
| **Statistik** | 4 card info (dipinjam, pending, dikembalikan, total) | - |

### 📋 Fitur Halaman Peminjam

1. **Tabel Riwayat Peminjaman**
   - Cover buku dengan border
   - Judul & author buku
   - Tanggal pinjam, jatuh tempo, dan kembali
   - Status badge dengan icon
   - Catatan peminjaman

2. **Status Badge**
   - 🟢 Dikembalikan (hijau)
   - 🟡 Dipinjam (kuning)
   - 🔴 Terlambat (merah)
   - 🔵 Menunggu (biru)
   - ❌ Ditolak (merah)

3. **Info Cards**
   - Sedang Dipinjam
   - Menunggu Persetujuan
   - Sudah Dikembalikan
   - Total Peminjaman

4. **Pagination & Empty State**
   - Pagination dengan total info
   - Empty state dengan link ke katalog buku

### 🔄 Integrasi dengan Notifikasi

Saat peminjam klik tombol "Mark as Read" (✓) di halaman notifikasi:
- **BEFORE**: Redirect ke `/peminjaman/riwayat` (halaman admin)
- **AFTER**: Redirect ke `/peminjaman/saya` (halaman peminjam sendiri)

Admin/Petugas tetap diarahkan ke `/peminjaman/riwayat`.

### 📁 Files Modified/Created

#### New Files
- `resources/views/peminjaman/my-loans.blade.php` - View halaman riwayat peminjam

#### Modified Files
- `app/Http/Controllers/LoanController.php`
  - Added `myLoans()` method untuk peminjam
  
- `app/Http/Controllers/NotificationController.php`
  - Modified `markAsRead()` untuk redirect based on role
  
- `routes/web.php`
  - Added route `GET /peminjaman/saya`
  
- `resources/views/layouts/app.blade.php`
  - Added menu "Riwayat Peminjaman" untuk role peminjam

### 🚀 Cara Menggunakan

#### Sebagai Peminjam:
1. Login sebagai peminjam
2. Klik menu "Riwayat Peminjaman" di sidebar
3. Lihat semua riwayat peminjaman Anda
4. Atau klik notifikasi (✓) untuk langsung ke halaman riwayat

#### Sebagai Admin/Petugas:
1. Tetap akses `/peminjaman/riwayat` untuk melihat semua peminjaman
2. Klik notifikasi (✓) tetap ke halaman riwayat admin

### 🎨 UI Features

- **Modern Design** dengan gradient header
- **Hover Effect** pada table rows
- **Icon Integration** untuk setiap informasi
- **Responsive Cards** dengan hover animation
- **Empty State** yang informatif
- **Badge Styling** yang jelas dan menarik

### 📊 Route Structure

```
GET /peminjaman/saya           → LoanController@myLoans (peminjam only)
GET /peminjaman/riwayat        → LoanController@history (admin/petugas)
POST /notifications/{id}/read  → Redirect based on role
```

### ✅ Testing Checklist

- [x] Route terdaftar dengan benar
- [x] Method controller berfungsi
- [x] View tampil dengan baik
- [x] Menu sidebar muncul untuk peminjam
- [x] Notifikasi redirect ke halaman yang tepat
- [x] Statistik card menampilkan data yang benar
- [x] Pagination bekerja
- [x] No errors in code

---

**Status:** ✅ COMPLETED  
**Version:** 1.1  
**Developer:** GitHub Copilot
