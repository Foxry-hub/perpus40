<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@perpus40.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
        $admin->profile()->create(['is_complete' => true]);

        // Create petugas user
        $petugas = User::factory()->create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@perpus40.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);
        $petugas->profile()->create(['is_complete' => true]);

        // Create regular users (siswa)
        $user1 = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@student.com',
            'password' => bcrypt('password123'),
            'role' => 'peminjam',
        ]);
        $user1->profile()->create(['is_complete' => true]);

        $user2 = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@student.com',
            'password' => bcrypt('password123'),
            'role' => 'peminjam',
        ]);
        $user2->profile()->create(['is_complete' => true]);

        $user3 = User::factory()->create([
            'name' => 'Ahmad Dahlan',
            'email' => 'ahmad@student.com',
            'password' => bcrypt('password123'),
            'role' => 'peminjam',
        ]);
        $user3->profile()->create(['is_complete' => true]);

        // Create categories
        $category1 = Category::create([
            'name' => 'Fiksi',
            'description' => 'Buku-buku fiksi dan novel'
        ]);

        $category2 = Category::create([
            'name' => 'Teknologi',
            'description' => 'Buku-buku tentang teknologi dan komputer'
        ]);

        $category3 = Category::create([
            'name' => 'Sejarah',
            'description' => 'Buku-buku sejarah'
        ]);

        // Create books
        $book1 = Book::create([
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'year_published' => 2005,
            'isbn' => '9789793062792',
            'category_id' => $category1->id,
            'stock' => 5,
            'description' => 'Novel tentang kehidupan anak-anak di Belitung'
        ]);

        $book2 = Book::create([
            'title' => 'Belajar Laravel untuk Pemula',
            'author' => 'Guntur Budi',
            'publisher' => 'Elex Media',
            'year_published' => 2023,
            'isbn' => '9786020633214',
            'category_id' => $category2->id,
            'stock' => 3,
            'description' => 'Panduan lengkap belajar Laravel'
        ]);

        $book3 = Book::create([
            'title' => 'Sejarah Indonesia Modern',
            'author' => 'Prof. Dr. Sartono Kartodirdjo',
            'publisher' => 'Gramedia',
            'year_published' => 2018,
            'isbn' => '9786020389745',
            'category_id' => $category3->id,
            'stock' => 4,
            'description' => 'Sejarah Indonesia dari masa kolonial hingga modern'
        ]);

        // Create loans with overdue dates for testing fines
        
        // Loan 1: Terlambat 5 hari, SUDAH DIKEMBALIKAN (agar Budi bisa pinjam lagi)
        $loan1 = Loan::create([
            'user_id' => $user1->id,
            'book_id' => $book1->id,
            'borrow_date' => now()->subDays(12),
            'due_date' => now()->subDays(5), // Terlambat 5 hari
            'returned_at' => now()->subDays(3), // Dikembalikan 3 hari lalu
            'status' => 'returned',
            'approved_by' => $petugas->id,
            'approved_at' => now()->subDays(12)
        ]);

        // Buat denda untuk loan 1 (belum bayar)
        Fine::create([
            'loan_id' => $loan1->id,
            'user_id' => $user1->id,
            'days_late' => 5,
            'amount' => 5000, // 5 hari x Rp 1.000
            'paid' => false
        ]);

        // Loan 2: Terlambat 10 hari, SUDAH DIKEMBALIKAN (agar Siti bisa pinjam lagi)
        $loan2 = Loan::create([
            'user_id' => $user2->id,
            'book_id' => $book2->id,
            'borrow_date' => now()->subDays(17),
            'due_date' => now()->subDays(10), // Terlambat 10 hari
            'returned_at' => now()->subDays(8), // Dikembalikan 8 hari lalu
            'status' => 'returned',
            'approved_by' => $petugas->id,
            'approved_at' => now()->subDays(17)
        ]);

        // Buat denda untuk loan 2 (belum bayar)
        Fine::create([
            'loan_id' => $loan2->id,
            'user_id' => $user2->id,
            'days_late' => 10,
            'amount' => 10000, // 10 hari x Rp 1.000
            'paid' => false
        ]);

        // Loan 3: Terlambat 3 hari, sudah dikembalikan, denda sudah dibayar
        $loan3 = Loan::create([
            'user_id' => $user3->id,
            'book_id' => $book3->id,
            'borrow_date' => now()->subDays(20),
            'due_date' => now()->subDays(10), // Seharusnya kembali 10 hari lalu
            'returned_at' => now()->subDays(7), // Dikembalikan 7 hari lalu (terlambat 3 hari)
            'status' => 'returned',
            'approved_by' => $petugas->id,
            'approved_at' => now()->subDays(20)
        ]);

        // Buat denda untuk loan 3 (sudah dibayar)
        Fine::create([
            'loan_id' => $loan3->id,
            'user_id' => $user3->id,
            'days_late' => 3,
            'amount' => 3000, // 3 hari x Rp 1.000
            'paid' => true,
            'paid_at' => now()->subDays(7)
        ]);

        // Loan 4: Terlambat 15 hari, belum dikembalikan, belum bayar denda
        $loan4 = Loan::create([
            'user_id' => $user1->id,
            'book_id' => $book3->id,
            'borrow_date' => now()->subDays(22),
            'due_date' => now()->subDays(15), // Terlambat 15 hari
            'status' => 'borrowed',
            'approved_by' => $admin->id,
            'approved_at' => now()->subDays(22)
        ]);

        // Buat denda untuk loan 4
        Fine::create([
            'loan_id' => $loan4->id,
            'user_id' => $user1->id,
            'days_late' => 15,
            'amount' => 15000, // 15 hari x Rp 1.000
            'paid' => false
        ]);

        // Loan 5: Peminjaman normal (belum jatuh tempo)
        Loan::create([
            'user_id' => $user2->id,
            'book_id' => $book1->id,
            'borrow_date' => now()->subDays(2),
            'due_date' => now()->addDays(5), // Masih 5 hari lagi
            'status' => 'borrowed',
            'approved_by' => $petugas->id,
            'approved_at' => now()->subDays(2)
        ]);

        $this->command->info('Database seeding completed!');
        $this->command->info('==============================================');
        $this->command->info('Test Accounts:');
        $this->command->info('Admin: admin@perpus40.com / admin123');
        $this->command->info('Petugas: petugas@perpus40.com / petugas123');
        $this->command->info('Siswa 1: budi@student.com / password123');
        $this->command->info('Siswa 2: siti@student.com / password123');
        $this->command->info('Siswa 3: ahmad@student.com / password123');
        $this->command->info('==============================================');
        $this->command->info('Dummy Fines Data:');
        $this->command->info('- Budi: 2 denda belum bayar (5 & 15 hari)');
        $this->command->info('- Siti: 1 denda belum bayar (10 hari)');
        $this->command->info('- Ahmad: 1 pinjaman lunas (3 hari, sudah bayar)');
        $this->command->info('==============================================');
        $this->command->info('Loan Status:');
        $this->command->info('- Budi: 1 aktif + 1 returned (bisa pinjam 1 lagi)');
        $this->command->info('- Siti: 1 aktif + 1 returned (bisa pinjam 1 lagi)');
        $this->command->info('- Ahmad: semua returned (bisa pinjam 2 buku)');
        $this->command->info('==============================================');
    }
}
