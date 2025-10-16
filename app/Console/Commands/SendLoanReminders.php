<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Notification;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendLoanReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loans:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim notifikasi reminder untuk peminjaman yang jatuh tempo besok';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();
        
        // Ambil semua peminjaman yang jatuh tempo besok dan masih dipinjam
        $loans = Loan::with(['user', 'book'])
            ->where('status', 'borrowed')
            ->whereDate('due_date', $tomorrow)
            ->get();

        $count = 0;
        
        foreach ($loans as $loan) {
            // Cek apakah sudah ada reminder untuk loan ini
            $existingReminder = Notification::where('user_id', $loan->user_id)
                ->where('loan_id', $loan->id)
                ->where('type', 'loan_reminder')
                ->whereDate('created_at', Carbon::today())
                ->first();
            
            if (!$existingReminder) {
                Notification::create([
                    'user_id' => $loan->user_id,
                    'type' => 'loan_reminder',
                    'title' => 'Pengingat Pengembalian Buku',
                    'message' => 'Buku "' . $loan->book->title . '" harus dikembalikan besok (' . Carbon::parse($loan->due_date)->format('d M Y') . '). Jangan lupa kembalikan tepat waktu!',
                    'loan_id' => $loan->id
                ]);
                
                $count++;
            }
        }

        $this->info("Berhasil mengirim {$count} reminder peminjaman.");
        
        return Command::SUCCESS;
    }
}

