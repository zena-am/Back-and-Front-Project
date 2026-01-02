<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ReleaseExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'release:expired-bookings';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Release apartments whose bookings have ended';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // جلب الحجوزات المنتهية
        $expiredBookings = Booking::where('end_date', '<', Carbon::now())
            ->whereIn('status', ['confirmed'])
            ->get();

        $count = 0;

        foreach ($expiredBookings as $booking) {
            // تحديث حالة الحجز
            $booking->status = 'completed';
            $booking->save();

            // تحديث حالة الشقة المرتبطة
            $apartment = $booking->apartment;
            if ($apartment && $apartment->status !== 'available') {
                $apartment->status = 'available';
                $apartment->save();
            }

            $count++;
        }

        $this->info("Released {$count} expired bookings.");
        return 0;
    }

}
