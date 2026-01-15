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

    // للتحقق من التوافر عند تعديل حجز قائم
    private function checkOriginalAvailability(Apartment $apartment, $startDate, $endDate): bool
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        return $apartment->availabilities()
            ->where('start_date', '<=', $start)
            ->where('end_date', '>=', $end)
            ->exists();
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
        if ($apartment->status === 'unavailable') {
            return response()->json([
                'message' => 'Apartment is unavailable'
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
            return response()->json(['message' => 'Booking not found'], 404);
        }

        Gate::authorize('update', $booking);

        if (!in_array($booking->status, ['pending', 'confirmed', 'pending_edit'])) {
            return response()->json(['message' => 'Only pending, confirmed or pending_edit bookings can be updated'], 403);
        }

        // خزّن النسخة القديمة مرة واحدة فقط إذا الحجز مو أصلاً تحت تعديل
        if ($booking->status !== 'pending_edit') {
            $booking->old_data = json_encode([
                'start_date' => $booking->start_date,
                'end_date' => $booking->end_date,
                'total_price' => $booking->total_price,
                'status' => $booking->status,
            ]);
        }

        // عدّل التواريخ إذا انبعت بالطلب
        if ($request->has('start_date')) {
            $booking->start_date = Carbon::parse($request->input('start_date'))->toDateString();
        }
        if ($request->has('end_date')) {
            $booking->end_date = Carbon::parse($request->input('end_date'))->toDateString();
        }

        $apartment = Apartment::find($booking->apartment_id);
        if (!$apartment) {
            return response()->json(['message' => 'Apartment not found'], 404);
        }

        // تحقق من التوافر ضمن الفترات الأصلية
        if (!$this->checkOriginalAvailability($apartment, $booking->start_date, $booking->end_date)) {
            return response()->json(['message' => 'Apartment not available in this period'], 422);
        }

        // حساب السعر الجديد
        $booking->total_price = $this->calculateTotalPrice($apartment, $booking->start_date, $booking->end_date);

        // أي تعديل جديد لازم يروح لحالة pending_edit
        $booking->status = 'pending_edit';
        $booking->save();

        return response()->json([
            'message' => 'Booking edit request submitted, waiting for approval',
            'booking' => $booking,
            'old_data' => json_decode($booking->old_data, true)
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
        $start = $booking->start_date;
        $end = $booking->end_date;

        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not the ownner of this apartment'
            ], 403);
        } else {
            if ($booking->status !== 'pending') {
                return response()->json([
                    'message' => 'this booking is not pending'
                ], 400);
            }
            if (!$this->checkAvailability($booking->apartment, $start, $end)) {
                return response()->json([
                    'message' => 'this apartment has not Availabil in this time'
                ], 422);
            }

            $booking->status = 'confirmed';
            $booking->save();

            $apartment = $booking->apartment;
            $this->updateAvailability($apartment, $booking->end_date);
            $apartment->save();

            return response()->json([
                'message' => 'Your booking accepted successfully',
                'booking' => $booking
            ], 200);
        }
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
        $start = $booking->start_date;
        $end = $booking->end_date;

        // تحقق أن المستخدم هو مالك الشقة
        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not the owner of this apartment'
            ], 403);
        }

        // تحقق أن الحجز بحالة تعديل معلق
        if ($booking->status !== 'pending_edit') {
            return response()->json([
                'message' => 'This booking is not pending edit'
            ], 400);
        }

        // تحقق من التوافر ضمن الفترة الجديدة
        if (!$this->checkOriginalAvailability($booking->apartment, $start, $end)) {
            return response()->json([
                'message' => 'This apartment is not available in this time'
            ], 422);
        }

        // حساب الفرق بين السعر القديم والجديد من old_data
        $oldData = json_decode($booking->old_data, true);
        $oldPrice = $oldData['total_price'] ?? 0;
        $newPrice = $booking->total_price;
        $difference = $newPrice - $oldPrice;

        // تحديث حالة الحجز
        $booking->status = 'confirmed';
        $booking->save();

        // تحديث فترات الشقة فقط (بدون تعديل الحالة)
        $apartment = $booking->apartment;
        $this->updateAvailability($apartment, $booking->end_date);
        $apartment->save();

        // تحديد الإجراء المالي المطلوب
        if ($difference > 0) {
            $financialAction = "Tenant needs to pay an additional {$difference}.";
        } elseif ($difference < 0) {
            $financialAction = "Tenant should be refunded " . abs($difference) . ".";
        } else {
            $financialAction = "No price difference.";
        }

        return response()->json([
            'message' => 'Booking edit approved successfully',
            'booking' => $booking,
            'price_difference' => $difference,
            'financial_action' => $financialAction
        ], 200);
    }




    public function rejectEdit(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== auth('api')->id()) {
            return response()->json(['message' => 'You are not authorized to reject this edit.'], 403);
        }

        if ($booking->status !== 'pending_edit') {
            return response()->json(['message' => 'This booking is not pending edit.'], 400);
        }

        // إذا كان الحجز confirmed → نرجع للقيم القديمة من JSON
        if ($booking->old_data) {
            $oldData = json_decode($booking->old_data, true);
            $booking->start_date = $oldData['start_date'];
            $booking->end_date = $oldData['end_date'];
            $booking->total_price = $oldData['total_price'];
            $booking->status = $oldData['status'] ?? 'confirmed';
        } else {
            // إذا ما في نسخة قديمة → نخلي الحجز مرفوض
            $booking->status = 'rejected';
        }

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

        $bookings = Booking::with(['apartment', 'tenant'])
            ->where('tenant_id', $userId)
            ->orderBy('start_date', 'asc')
            ->get();

        return response()->json([
            'message' => 'All your bookings',
            'bookings' => $bookings
        ], 200);
    }
    public function allOwnerBookings()
    {
        try {
            $userId = auth('api')->id();


            $bookings = Booking::with([
                'tenant:id,first_name,last_name,phone,profile_image',
                'apartment:id,owner_id,governorate,monthly_rent,area,city,image'

            ])
                ->whereHas('apartment', function ($query) use ($userId) {
                    $query->where('owner_id', $userId);
                })
                ->orderBy('created_at', 'desc')
                ->get();

            $bookings->map(function ($booking) {
                $now = now();
                $booking->is_active_now = ($booking->status === 'confirmed' &&
                    $booking->start_date <= $now &&
                    $booking->end_date >= $now);
                return $booking;
            });
            return response()->json([
                'status' => true,
                'bookings' => $bookings
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,

                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function cancel(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->tenant_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'You are not allowed to cancel this booking.'
            ], 403);
        }

        // إذا الحجز بحالة pending → كنسلة عادية
        if ($booking->status === 'pending') {
            $booking->status = 'cancelled';
            $booking->save();

            return response()->json([
                'message' => 'Booking cancelled successfully.',
                'booking' => $booking
            ], 200);
        }

        if ($booking->status === 'pending_edit') {
            if ($booking->old_data) {
                $oldData = json_decode($booking->old_data, true);

                $booking->start_date = $oldData['start_date'];
                $booking->end_date = $oldData['end_date'];
                $booking->total_price = $oldData['total_price'];
                $booking->status = $oldData['status'] ?? 'confirmed';

            } else {
                $booking->status = 'cancelled';
            }

            $booking->save();

            return response()->json([
                'message' => 'Booking edit cancelled, reverted to original data.',
                'booking' => $booking
            ], 200);
        }

        return response()->json([
            'message' => 'Only pending or pending_edit bookings can be cancelled by tenant.'
        ], 400);
    }





    public function getPricePreview(Request $request)
    {
        $request->validate([
            'apartment_id' => 'required|exists:apartments,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $apartment = Apartment::findOrFail($request->apartment_id);

        if (!$this->checkAvailability($apartment, $request->start_date, $request->end_date)) {
            return response()->json([
                'status' => 'unavailable',
                'message' => 'Apartment is not available for these dates'
            ], 422);
        }
        $totalPrice = $this->calculateTotalPrice(
            $apartment,
            $request->start_date,
            $request->end_date
        );

        return response()->json([
            'status' => 'available',
            'total_price' => $totalPrice,
            'currency' => '$'
        ]);
    }

}
