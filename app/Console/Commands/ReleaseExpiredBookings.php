<?php
namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Apartment;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ReleaseExpiredBookings extends Command
{
    protected $signature = 'release:expired-bookings';
    protected $description = 'Release apartments whose bookings have ended and update availability';

    public function handle()
    {
        // أولاً: تحديث الحجوزات المنتهية
        $expiredBookings = Booking::where('end_date', '<=', Carbon::today())
            ->whereIn('status', ['confirmed'])
            ->get();

        $countBookings = 0;

        foreach ($expiredBookings as $booking) {
            $booking->status = 'completed';
            $booking->save();
            $countBookings++;
        }

        // ثانياً: تحديث حالة كل الشقق
        $apartments = Apartment::all();
        $countApartments = 0;

        foreach ($apartments as $apartment) {
            if ($apartment->available_from && $apartment->available_to) {
                if (
                    $apartment->available_from->equalTo($apartment->available_to) ||
                    $apartment->available_from->greaterThan($apartment->available_to)
                ) {
                    $apartment->status = 'unavailable';
                } else {
                    $apartment->status = 'available';
                }
                $apartment->save();
                $countApartments++;
            }
        }

        $this->info("Released {$countBookings} expired bookings.");
        $this->info("Updated {$countApartments} apartments availability.");
        return 0;
    }
}
