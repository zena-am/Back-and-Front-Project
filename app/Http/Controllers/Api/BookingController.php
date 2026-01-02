<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Apartment;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index()
    {
        $booking = Booking::all();
        return response()->json([
            'message' => 'All booking',
            'booking' => $booking,
        ], 200);
    }

    public function calculateTotalPrice(Apartment $apartment, $startDate, $endDate)
    {
        // حساب السعر الكلي
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $totalPrice = 0;
        $current = $start->copy();

        while ($current < $end) {
            $daysInMonth = $current->daysInMonth;
            $dailyPrice = $apartment->monthly_rent / $daysInMonth;

            // نهاية الشهر الحالي أو نهاية الحجز أيهما أقرب
            $endOfMonth = $current->copy()->endOfMonth();
            $periodEnd = $end->lt($endOfMonth->addDay()) ? $end : $endOfMonth->addDay();

            // عدد الأيام في هذا الجزء (start شامل، end غير شامل)
            $days = $current->diffInDays($periodEnd);

            $totalPrice += $days * $dailyPrice;

            $current = $periodEnd;
        }
        return floor($totalPrice);


    }
    private function checkAvailability(Apartment $apartment, $startDate, $endDate): bool
    {
        if (!$apartment->available_from || !$apartment->available_to) {
            return false; // ما في فترة متاحة محددة
        }

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        return $start->gte($apartment->available_from) && $end->lte($apartment->available_to);
    }

    private function updateAvailability(Apartment $apartment, $endDate): void
    {
        // بعد الحجز، نخلي التوفر يبدأ بعد نهاية الحجز
        $apartment->available_from = Carbon::parse($endDate);
        $apartment->save();
    }

    public function store(BookingRequest $request)
    {
        // جلب الشقة
        $apartment = Apartment::findOrFail($request->input('apartment_id'));

        // تحقق إذا الشقة مؤجرة
        if ($apartment->status === 'rented') {
            return response()->json([
                'message' => 'Apartment is already rented'
            ], 400);
        }

        // حتى الشخص ما يستأجر شقتو
        if ($apartment->owner_id === auth('api')->id()) {
            return response()->json([
                'message' => 'This is your apartment, you cannot book it'
            ], 403);
        }

        $booking = new Booking();

        // من الـ Frontend
        $booking->apartment_id = $apartment->id;
        $booking->tenant_id = auth('api')->id();
        $booking->start_date = $request->input('start_date');
        $booking->end_date = $request->input('end_date');
        $booking->status = 'pending';

        if (!$this->checkAvailability($apartment, $booking->start_date, $booking->end_date)) {
            return response()->json([
                'message' => 'Apartment not available in this period'
            ], 422);
        }
        $booking->total_price = $this->calculateTotalPrice(
            $apartment,
            $booking->start_date,
            $booking->end_date
        );
        $booking->save();

        return response()->json([
            'message' => 'Booking pending successfully',
            'booking' => $booking
        ], 201);
    }


    public function show(string $id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json([
                'message' => 'Booking not found',
            ], 404);
        }
        return response()->json([
            'booking' => $booking
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'message' => 'Booking not found'
            ], 404);
        }

        Gate::authorize('update', $booking);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending bookings can be updated'
            ], 403);
        }

        if ($request->has('start_date')) {
            $booking->start_date = $request->input('start_date');
        }
        if ($request->has('end_date')) {
            $booking->end_date = $request->input('end_date');
        }

        $apartment = Apartment::find($booking->apartment_id);
        if (!$apartment) {
            return response()->json([
                'message' => 'Not found apartment'
            ], 404);
        }

        if (!$this->checkAvailability($apartment, $booking->start_date, $booking->end_date)) {
            return response()->json([
                'message' => 'Apartment not available in this period'
            ], 422);
        }

        $booking->total_price = $this->calculateTotalPrice(
            $apartment,
            $booking->start_date,
            $booking->end_date
        );


        $booking->save();
        $booking->refresh();

        return response()->json([
            'message' => 'Booking updated successfully',
            'booking' => $booking
        ], 200);
    }

    public function destroy(string $id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json([
                'message' => 'this booking not found'
            ], 404);
        }
        Gate::authorize('delete', $booking);
        $booking->delete();
        return response()->json([
            'message' => 'Review deleted successfully'
        ], 200);
    }

    public function bookingApproval(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not the ownner of this apartment'
            ], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'this booking is not pending'
            ], 400);
        }

        $booking->status = 'confirmed';
        $booking->save();

        $apartment = $booking->apartment;
        $apartment->status = 'rented';
        $this->updateAvailability($apartment, $booking->end_date);
        $apartment->save();

        return response()->json([
            'message' => 'Your booking accepted successfully',
            'booking' => $booking
        ], 200);
    }

    public function reject(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not authorized to reject this booking.'
            ], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending bookings can be rejected.'
            ], 400);
        }

        $booking->status = 'rejected';
        $booking->save();

        return response()->json([
            'message' => 'Booking rejected successfully.',
            'booking' => $booking
        ], 200);
    }

    public function editApproval(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not authorized to approve this edit.'
            ], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending bookings can be approved for edits.'
            ], 400);
        }

        $booking->status = 'confirmed';
        $booking->save();

        $apartment = $booking->apartment;
        $apartment->status = 'rented';
        $this->updateAvailability($apartment, $booking->end_date);
        $apartment->save();

        return response()->json([
            'message' => 'Booking edit approved successfully.',
            'booking' => $booking
        ], 200);
    }
    public function rejectEdit(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not authorized to reject this edit.'
            ], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending bookings can be rejected.'
            ], 400);
        }

        $booking->status = 'rejected';
        $booking->save();

        return response()->json([
            'message' => 'Booking edit rejected successfully.',
            'booking' => $booking
        ], 200);
    }


    public function showApartmentBookings($apartmentId)
    {
        $apartment = Apartment::find($apartmentId);

        if (!$apartment) {
            return response()->json([
                'message' => 'Apartment not found'
            ], 404);
        }

        if ($apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not the owner of this apartment'
            ], 403);
        }

        // جلب كل الحجوزات المرتبطة بالشقة (بكل الحالات)
        $bookings = Booking::where('apartment_id', $apartment->id)
            ->orderBy('start_date', 'asc')//حتى يطلعوا مرتبين 
            ->get();

        return response()->json([
            'message' => 'All bookings for your apartment',
            'bookings' => $bookings
        ], 200);
    }

    public function showUserBookings()
    {
        $userId = auth('api')->id();

        if (!$userId) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $bookings = Booking::where('tenant_id', $userId)
            ->orderBy('start_date', 'asc')
            ->get();

        return response()->json([
            'message' => 'All your bookings',
            'bookings' => $bookings
        ], 200);
    }

    public function cancel(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->tenant_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not allowed to cancel this booking.'
            ], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending bookings can be cancelled by tenant.'
            ], 400);
        }

        $booking->status = 'cancelled';
        $booking->save();

        return response()->json([
            'message' => 'Booking cancelled successfully.',
            'booking' => $booking
        ], 200);
    }




}
