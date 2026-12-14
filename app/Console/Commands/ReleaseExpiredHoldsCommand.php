<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class ReleaseExpiredHoldsCommand extends Command
{
    protected $signature = 'bookings:release-expired-holds';

    protected $description = 'Release expired booking holds and free locked room/bed inventory';

    public function handle(BookingService $bookingService): int
    {
        $released = $bookingService->releaseExpiredHolds();
        $this->info("Released {$released} expired booking hold(s).");

        return self::SUCCESS;
    }
}
