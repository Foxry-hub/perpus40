# Setup Laravel Scheduler untuk Reminder Peminjaman

## Fitur Scheduler
Sistem ini menggunakan Laravel Scheduler untuk mengirim notifikasi reminder otomatis kepada peminjam yang bukunya akan jatuh tempo besok.

## Command yang Tersedia
```bash
php artisan loans:send-reminders
```
Command ini akan:
- Mencari semua peminjaman dengan status 'borrowed' yang jatuh tempo besok
- Mengirim notifikasi reminder ke masing-masing peminjam
- Mencegah duplikasi notifikasi di hari yang sama

## Setup di Development (Windows)

### 1. Manual Testing
Jalankan command secara manual untuk testing:
```bash
php artisan loans:send-reminders
```

### 2. Menjalankan Scheduler (Testing)
Untuk testing scheduler di development:
```bash
php artisan schedule:work
```
Ini akan menjalankan scheduler setiap menit untuk testing.

## Setup di Production (Windows Server)

### Opsi 1: Menggunakan Task Scheduler Windows

1. Buka **Task Scheduler** (tekan Win + R, ketik `taskschd.msc`)

2. Klik **Create Basic Task**

3. Isi detail task:
   - **Name**: Laravel Scheduler - Perpustakaan SMK 40
   - **Description**: Menjalankan Laravel scheduler setiap menit untuk reminder peminjaman

4. **Trigger**: Pilih "Daily"
   - Start: Pilih jam mulai (misal 00:00)
   - Recur every: 1 days

5. **Action**: Pilih "Start a program"
   - Program/script: `C:\php\php.exe` (sesuaikan path PHP Anda)
   - Add arguments: `C:\path\to\perpustakaan-SMK-40\artisan schedule:run`
   - Start in: `C:\path\to\perpustakaan-SMK-40`

6. **Advanced Settings**:
   - Centang "Run task as soon as possible after a scheduled start is missed"
   - Di tab "Triggers", klik Edit, centang "Repeat task every: 1 minute"

### Opsi 2: Menggunakan XAMPP/WAMPP

Jika menggunakan XAMPP, buat file batch `run-scheduler.bat`:
```batch
@echo off
cd C:\xampp\htdocs\perpustakaan-SMK-40
C:\xampp\php\php.exe artisan schedule:run >> storage/logs/scheduler.log 2>&1
```

Kemudian setup Task Scheduler untuk menjalankan batch file ini setiap 1 menit.

## Setup di Production (Linux/Ubuntu)

### Menggunakan Cron Job

1. Edit crontab:
```bash
crontab -e
```

2. Tambahkan baris berikut:
```
* * * * * cd /path/to/perpustakaan-SMK-40 && php artisan schedule:run >> /dev/null 2>&1
```

3. Save dan exit

## Jadwal Pengiriman Notifikasi

Notifikasi reminder akan dikirim setiap hari pada **jam 08:00 pagi** untuk semua peminjaman yang akan jatuh tempo besok.

Konfigurasi jadwal ada di file: `routes/console.php`
```php
Schedule::command('loans:send-reminders')->dailyAt('08:00');
```

## Monitoring

### Cek Log Scheduler
```bash
tail -f storage/logs/laravel.log
```

### Test Manual
```bash
php artisan loans:send-reminders
```

### Cek Jadwal yang Terdaftar
```bash
php artisan schedule:list
```

## Troubleshooting

### Command tidak jalan di Task Scheduler
- Pastikan path PHP sudah benar
- Pastikan user yang menjalankan task punya permission ke folder project
- Cek Windows Event Viewer untuk error

### Notifikasi tidak terkirim
- Cek apakah ada peminjaman yang jatuh tempo besok
- Jalankan command manual untuk testing
- Cek database table `notifications`

### Duplikasi Notifikasi
Command sudah dilengkapi dengan pengecekan duplikasi berdasarkan:
- user_id
- loan_id  
- type = 'loan_reminder'
- created_at = hari ini

## Verifikasi Setup

Setelah setup, verifikasi dengan:

1. Lihat daftar schedule:
```bash
php artisan schedule:list
```

2. Test run scheduler:
```bash
php artisan schedule:work
```

3. Buat data testing (peminjaman yang jatuh tempo besok)

4. Jalankan command manual:
```bash
php artisan loans:send-reminders
```

5. Cek table notifications untuk memastikan notifikasi terkirim

## Catatan Penting

- Scheduler harus **selalu berjalan** di production
- Jika server restart, pastikan Task Scheduler/Cron masih aktif
- Monitor log secara berkala
- Backup database sebelum implementasi production
