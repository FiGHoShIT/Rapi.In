<?php

namespace App\Console\Commands;

use App\Services\EscrowService;
use Illuminate\Console\Command;

class ReleaseExpiredEscrow extends Command
{
    protected $signature = 'rapiin:release-escrow';

    protected $description = 'Cairkan otomatis saldo escrow ke Mitra untuk pesanan menunggu konfirmasi > 24 jam tanpa sengketa';

    public function handle(EscrowService $escrow): int
    {
        $count = $escrow->autoReleaseExpired();
        $this->info("Berhasil mencairkan otomatis {$count} transaksi escrow.");

        return self::SUCCESS;
    }
}
