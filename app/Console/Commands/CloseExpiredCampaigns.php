<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('campaigns:close-expired')]
#[Description('Tutup otomatis program donasi yang telah melewati batas tanggal berakhir')]
class CloseExpiredCampaigns extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memeriksa program donasi yang telah kedaluwarsa...');

        $closedCount = Campaign::closeAllExpiredCampaigns();

        if ($closedCount > 0) {
            $this->info("Berhasil menutup {$closedCount} program donasi yang telah melewati batas tanggal.");
        } else {
            $this->info('Tidak ada program donasi aktif yang kedaluwarsa saat ini.');
        }

        return self::SUCCESS;
    }
}
