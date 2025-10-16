# Fitur Denda (Fine System)

## Tanggal Implementasi
16 Oktober 2025

## Deskripsi
Sistem denda otomatis untuk peminjaman buku yang terlambat dikembalikan. Sistem akan:
- Menghitung denda secara otomatis saat buku dikembalikan terlambat
- Menampilkan popup peringatan untuk peminjam yang memiliki denda belum dibayar
- Menyediakan halaman untuk melihat dan mengelola denda
- Menampilkan badge notifikasi jumlah denda belum dibayar di sidebar

## Struktur Database

### Tabel: `fines`

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| `id` | bigint unsigned | Primary key |
| `loan_id` | bigint unsigned | FK ke tabel loans |
| `user_id` | bigint unsigned | FK ke tabel users |
| `days_late` | integer | Jumlah hari keterlambatan |
| `amount` | decimal(10,2) | Jumlah denda dalam rupiah |
| `paid` | boolean | Status pembayaran (default: false) |
| `paid_at` | timestamp | Tanggal pembayaran (nullable) |
| `created_at` | timestamp | Waktu pembuatan record |
| `updated_at` | timestamp | Waktu update record |

**Foreign Keys:**
- `loan_id` → `loans.id` (cascade on delete)
- `user_id` → `users.id` (cascade on delete)

## File yang Dibuat/Dimodifikasi

### 1. Migration
**File:** `database/migrations/2025_10_15_171030_create_fines_table.php`

```php
Schema::create('fines', function (Blueprint $table) {
    $table->id();
    $table->foreignId('loan_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->integer('days_late'); // Jumlah hari keterlambatan
    $table->decimal('amount', 10, 2); // Jumlah denda dalam rupiah
    $table->boolean('paid')->default(false); // Status pembayaran
    $table->timestamp('paid_at')->nullable(); // Tanggal pembayaran
    $table->timestamps();
});
```

### 2. Model Fine
**File:** `app/Models/Fine.php`

**Konstanta:**
- `FINE_PER_DAY = 1000` (Rp 1.000 per hari keterlambatan)

**Relasi:**
- `loan()` - belongsTo Loan
- `user()` - belongsTo User

**Methods:**
- `calculateAmount($daysLate)` - Static method untuk hitung total denda
- `markAsPaid()` - Tandai denda sebagai sudah dibayar
- `scopeUnpaid($query)` - Query scope untuk denda belum dibayar
- `scopePaid($query)` - Query scope untuk denda sudah dibayar

```php
public static function calculateAmount($daysLate)
{
    return $daysLate * self::FINE_PER_DAY;
}

public function markAsPaid()
{
    $this->update([
        'paid' => true,
        'paid_at' => now()
    ]);
}
```

### 3. Update Model Loan
**File:** `app/Models/Loan.php`

**Relasi Baru:**
```php
public function fine()
{
    return $this->hasOne(Fine::class);
}
```

**Methods Baru:**
```php
// Cek apakah peminjaman terlambat
public function isOverdue()
{
    if ($this->status === 'returned') {
        return false;
    }
    return $this->due_date && now()->gt($this->due_date);
}

// Dapatkan jumlah hari keterlambatan
public function getDaysOverdue()
{
    if (!$this->isOverdue()) {
        return 0;
    }
    return now()->diffInDays($this->due_date);
}

// Hitung denda untuk peminjaman ini
public function calculateFine()
{
    $daysLate = $this->getDaysOverdue();
    if ($daysLate <= 0) {
        return 0;
    }
    return Fine::calculateAmount($daysLate);
}
```

### 4. FineController
**File:** `app/Http/Controllers/FineController.php`

**Methods:**
- `index()` - Tampilkan daftar denda (filtered by role)
- `pay($fineId)` - Tandai denda sebagai sudah dibayar
- `getUnpaidCount()` - API untuk mendapatkan jumlah denda belum dibayar
- `getUnpaidFines()` - API untuk mendapatkan daftar denda belum dibayar

**Authorization:**
- Peminjam hanya bisa lihat dan bayar denda sendiri
- Admin & Petugas bisa lihat dan kelola semua denda

```php
public function index()
{
    $user = Auth::user();
    
    if ($user->role === 'peminjam') {
        $fines = Fine::with(['loan.book', 'user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    } else {
        $fines = Fine::with(['loan.book', 'user'])
            ->latest()
            ->get();
    }

    $totalUnpaid = $fines->where('paid', false)->sum('amount');
    $totalPaid = $fines->where('paid', true)->sum('amount');

    return view('fines.index', compact('fines', 'totalUnpaid', 'totalPaid'));
}
```

### 5. Update LoanController
**File:** `app/Http/Controllers/LoanController.php`

**Auto-create Denda saat Return:**
```php
case 'return':
    $loan->status = 'returned';
    $loan->returned_at = now();
    $loan->save();

    $loan->book->increment('stock');
    
    // Cek apakah terlambat dan buat denda jika perlu
    if ($loan->isOverdue()) {
        $daysLate = $loan->getDaysOverdue();
        $amount = $loan->calculateFine();
        
        \App\Models\Fine::create([
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'days_late' => $daysLate,
            'amount' => $amount,
            'paid' => false
        ]);
    }
    
    // ... rest of the code
```

### 6. Routes
**File:** `routes/web.php`

```php
// Routes untuk Denda
Route::middleware(['auth'])->prefix('denda')->group(function () {
    Route::get('/', [FineController::class, 'index'])->name('fines.index');
    Route::post('/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');
    Route::get('/unpaid-count', [FineController::class, 'getUnpaidCount'])->name('fines.unpaid-count');
    Route::get('/unpaid', [FineController::class, 'getUnpaidFines'])->name('fines.unpaid');
});
```

### 7. Views

#### Main View
**File:** `resources/views/fines/index.blade.php`

**Fitur:**
- Summary cards (Total Belum Dibayar, Total Sudah Dibayar)
- Tab filtering (Semua, Belum Dibayar, Sudah Dibayar)
- Table dengan detail lengkap
- Tombol bayar untuk denda yang belum dibayar

#### Partial Table
**File:** `resources/views/fines/partials/fines-table.blade.php`

**Kolom Table:**
- ID Denda
- Peminjam (hanya untuk admin/petugas)
- Buku (judul & pengarang)
- Tanggal Jatuh Tempo
- Hari Terlambat
- Jumlah Denda
- Status (Badge: Sudah Dibayar / Belum Dibayar)
- Tanggal Bayar
- Aksi (Tombol Bayar)

### 8. Update Layout
**File:** `resources/views/layouts/app.blade.php`

#### Menu Sidebar (Peminjam):
```blade
<li class="nav-item">
    <a class="nav-link {{ Request::routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.index') }}">
        <i class="fas fa-exclamation-triangle"></i>
        Denda
        @php
            $unpaidCount = \App\Models\Fine::where('user_id', Auth::id())->unpaid()->count();
        @endphp
        @if($unpaidCount > 0)
            <span class="badge bg-danger ms-1">{{ $unpaidCount }}</span>
        @endif
    </a>
</li>
```

#### Menu Sidebar (Admin/Petugas):
```blade
<li class="nav-item">
    <a class="nav-link {{ Request::routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.index') }}">
        <i class="fas fa-exclamation-triangle"></i>
        Kelola Denda
    </a>
</li>
```

#### Popup Peringatan Denda:
**Kondisi:**
- Hanya muncul untuk role `peminjam`
- Hanya muncul jika ada denda belum dibayar
- Auto-show saat halaman load
- Menggunakan sessionStorage agar hanya muncul sekali per session

**Fitur Modal:**
- Header merah dengan icon peringatan
- Alert jumlah denda belum dibayar
- List detail setiap denda (buku, hari terlambat, jumlah)
- Total denda
- Tombol untuk lihat detail denda
- Static backdrop (harus klik tombol untuk tutup)

```blade
<div class="modal fade" id="fineAlertModal" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content with fine details -->
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!sessionStorage.getItem('fineAlertShown')) {
            var fineModal = new bootstrap.Modal(document.getElementById('fineAlertModal'));
            fineModal.show();
            sessionStorage.setItem('fineAlertShown', 'true');
        }
    });
</script>
```

## Alur Kerja Sistem Denda

### 1. Pembuatan Denda Otomatis
```
Buku Dikembalikan (Action: return)
    ↓
Cek: loan.isOverdue() == true?
    ↓ (Ya)
Hitung: getDaysOverdue()
    ↓
Hitung: calculateFine()
    ↓
Create Fine Record
    - loan_id
    - user_id
    - days_late
    - amount
    - paid = false
```

### 2. Notifikasi ke Peminjam
```
Peminjam Login
    ↓
Load Layout (app.blade.php)
    ↓
Check: Ada unpaid fines?
    ↓ (Ya)
Load Modal Data
    ↓
Check: sessionStorage.fineAlertShown?
    ↓ (Tidak)
Show Modal Popup
    ↓
Set sessionStorage.fineAlertShown = true
```

### 3. Pembayaran Denda
```
Peminjam/Petugas klik "Bayar"
    ↓
Confirm Dialog
    ↓ (OK)
POST /denda/{fine}/pay
    ↓
Fine.markAsPaid()
    - paid = true
    - paid_at = now()
    ↓
Redirect back dengan success message
```

## Perhitungan Denda

**Formula:**
```
Denda = Hari Terlambat × Rp 1.000
```

**Contoh:**
- Jatuh tempo: 1 Januari 2025
- Dikembalikan: 5 Januari 2025
- Hari terlambat: 4 hari
- Denda: 4 × Rp 1.000 = **Rp 4.000**

## Fitur Utama

### 1. Dashboard Denda
- ✅ Summary total denda belum dibayar
- ✅ Summary total denda sudah dibayar
- ✅ Filter tab (Semua, Belum Dibayar, Sudah Dibayar)
- ✅ Table dengan pagination
- ✅ Badge status pembayaran

### 2. Popup Peringatan
- ✅ Auto-show saat login
- ✅ Hanya sekali per session
- ✅ Detail lengkap semua denda belum dibayar
- ✅ Total perhitungan denda
- ✅ Link ke halaman denda

### 3. Sidebar Menu
- ✅ Badge notifikasi jumlah denda belum dibayar
- ✅ Menu berbeda untuk peminjam vs admin/petugas
- ✅ Active state indicator

### 4. Pembayaran
- ✅ Konfirmasi sebelum bayar
- ✅ Authorization check
- ✅ Auto-update status
- ✅ Record tanggal pembayaran

## Authorization & Security

### Peminjam
- ✅ Lihat denda sendiri only
- ✅ Bayar denda sendiri only
- ✅ Popup peringatan auto-show
- ✅ Badge notifikasi di sidebar

### Admin & Petugas
- ✅ Lihat semua denda
- ✅ Bayar denda siapa saja
- ✅ No popup peringatan
- ✅ Menu "Kelola Denda"

### Security
- ✅ CSRF Protection
- ✅ Authorization check di controller
- ✅ Cascade delete (jika loan/user dihapus)
- ✅ Validation di controller

## Testing Checklist

### Test Pembuatan Denda
- [ ] Buku dikembalikan tepat waktu → Tidak ada denda
- [ ] Buku dikembalikan terlambat 1 hari → Denda Rp 1.000
- [ ] Buku dikembalikan terlambat 5 hari → Denda Rp 5.000
- [ ] Multiple books terlambat → Multiple fines created

### Test Popup Peringatan
- [ ] Peminjam login dengan denda → Popup muncul
- [ ] Peminjam login tanpa denda → Popup tidak muncul
- [ ] Tutup popup → Tidak muncul lagi di session yang sama
- [ ] Refresh halaman → Popup tidak muncul (sessionStorage)
- [ ] Clear session/logout → Popup muncul lagi next login

### Test Pembayaran
- [ ] Peminjam bayar denda sendiri → Success
- [ ] Peminjam bayar denda orang lain → 403 Error
- [ ] Admin bayar denda siapa saja → Success
- [ ] Petugas bayar denda siapa saja → Success
- [ ] Setelah bayar → Status berubah, paid_at terisi, badge hilang

### Test UI
- [ ] Badge di sidebar muncul sesuai jumlah unpaid
- [ ] Tab filtering bekerja dengan benar
- [ ] Table responsive di mobile
- [ ] Summary cards menampilkan total yang benar
- [ ] Menu active state bekerja

## Customization

### Mengubah Tarif Denda
Edit konstanta di `app/Models/Fine.php`:
```php
const FINE_PER_DAY = 2000; // Ubah dari 1000 ke 2000
```

### Menonaktifkan Popup
Comment out modal di `resources/views/layouts/app.blade.php`:
```blade
{{-- @if($unpaidFines->count() > 0) --}}
```

### Mengubah Tampilan Popup
Edit modal di `resources/views/layouts/app.blade.php` section `Fine Alert Modal`

## API Endpoints

### GET /denda/unpaid-count
Response:
```json
{
    "count": 3
}
```

### GET /denda/unpaid
Response:
```json
[
    {
        "id": 1,
        "loan_id": 5,
        "user_id": 3,
        "days_late": 5,
        "amount": "5000.00",
        "paid": false,
        "paid_at": null,
        "loan": {
            "book": {
                "title": "Laravel 10",
                "author": "John Doe"
            }
        }
    }
]
```

## Database Query Examples

```sql
-- Semua denda belum dibayar
SELECT * FROM fines WHERE paid = 0;

-- Total denda per user
SELECT user_id, SUM(amount) as total 
FROM fines 
WHERE paid = 0 
GROUP BY user_id;

-- Denda terbesar
SELECT * FROM fines ORDER BY amount DESC LIMIT 10;

-- User dengan denda terbanyak
SELECT user_id, COUNT(*) as total_fines 
FROM fines 
WHERE paid = 0 
GROUP BY user_id 
ORDER BY total_fines DESC;
```

## Troubleshooting

### Popup tidak muncul
1. Cek browser console untuk error
2. Clear sessionStorage: `sessionStorage.removeItem('fineAlertShown')`
3. Pastikan ada denda unpaid di database
4. Pastikan user role = 'peminjam'

### Denda tidak otomatis dibuat
1. Cek apakah loan benar-benar overdue
2. Cek method `isOverdue()` dan `getDaysOverdue()`
3. Cek LoanController case 'return'
4. Lihat database logs

### Badge tidak muncul
1. Cek query di sidebar menu
2. Pastikan ada unpaid fines untuk user
3. Clear cache browser

## Future Enhancements
- [ ] Email notification untuk denda
- [ ] Export laporan denda ke PDF/Excel
- [ ] Grafik statistik denda
- [ ] Pembayaran online integration
- [ ] Diskon/pengurangan denda
- [ ] Reminder otomatis sebelum jatuh tempo

