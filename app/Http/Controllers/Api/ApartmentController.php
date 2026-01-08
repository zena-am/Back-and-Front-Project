<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApartmentRequest;
use App\Models\Apartment;
use App\Models\ApartmentAvailability;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ApartmentController extends Controller
{

    public function create(ApartmentRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $ApartmentImagePath = null;
            if ($request->hasFile('image')) {
                $ApartmentImagePath = $request->file('image')->store('apartments/image', 'public');
            }

            // إنشاء الشقة
            $apartment = new Apartment();
            $apartment->governorate = $request->input('governorate');
            $apartment->city = $request->input('city');
            $apartment->area = $request->input('area');
            $apartment->image = $ApartmentImagePath ?? null;
            $apartment->monthly_rent = $request->input('monthly_rent');
            $apartment->available_from = $request->input('available_from');
            $apartment->available_to = $request->input('available_to');
            $apartment->owner_id = auth()->id();
            $apartment->save();

            // إضافة الدور (owner) للمستخدم
            Role::firstOrCreate(
                ['user_id' => auth()->id(), 'role' => 'owner']
            );

            // تخزين الفترة الأصلية في جدول الفترات
            ApartmentAvailability::create([
                'apartment_id' => $apartment->id,
                'start_date' => $apartment->available_from,
                'end_date' => $apartment->available_to,
            ]);

            return response()->json([
                'message' => 'Apartment Created Successfully! User role set to Owner.',
                'apartment' => $apartment
            ], 201);
        });
    }
    private function checkBookingsConflict(Apartment $apartment, string $newStart, string $newEnd): bool
    {
        // إذا ما في حجوزات معلّقة أو مؤكدة → ما في تعارض
        if (!$apartment->bookings()->whereIn('status', ['pending', 'confirmed'])->exists()) {
            return false;
        }

        return $apartment->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_date', '<', $newEnd)
            ->where('end_date', '>', $newStart)
            ->exists();
    }




    public function myApartments()
    {
        $userId = auth()->id();

        $apartments = Apartment::where('owner_id', $userId)
            ->select(['id', 'governorate', 'city', 'area', 'image', 'monthly_rent', 'available_from', 'available_to', 'status'])
            ->get();

        if ($apartments->isEmpty()) {
            return response()->json([
                'message' => 'You have no apartments listed.',
                'apartments' => []
            ], 200);
        }

        return response()->json([
            'message' => 'Your apartments fetched successfully!',
            'apartments' => $apartments
        ], 200);
    }
    public function remove($id)
    {
        //this function must be make sure that the user can remove his Appartment but it can be restored in his all apartments 

        $apartment = Apartment::findOrFail($id);
        Gate::authorize('delete', $apartment);
        $apartment->delete();
        return response()->json(['message' => 'your Apartment deleted successfully!'], 200);
    }


    public function edit(Request $request, string $id)
    {
        $apartment = Apartment::findOrFail($id);
        Gate::authorize('update', $apartment);

        // إذا المالك حاول يعدل تاريخ البداية أو النهاية
        if ($request->filled('available_from') || $request->filled('available_to')) {
            $newStartRaw = $request->input('available_from', $apartment->available_from);
            $newEndRaw = $request->input('available_to', $apartment->available_to);

            try {
                $newStart = $newStartRaw ? Carbon::parse($newStartRaw) : null;
                $newEnd = $newEndRaw ? Carbon::parse($newEndRaw) : null;
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Invalid date format for availability.'
                ], 422);
            }

            if ($newStart && $newEnd) {
                $newStartStr = $newStart->toDateString();
                $newEndStr = $newEnd->toDateString();

                // تحقق من وجود أي حجز قائم يتداخل مع الفترة الجديدة
                if ($this->checkBookingsConflict($apartment, $newStartStr, $newEndStr)) {
                    return response()->json([
                        'message' => 'Cannot update availability: conflicts with existing booking.'
                    ], 422);
                }

                // إذا ما في تعارض → نحدث القيم
                $apartment->available_from = $newStartStr;
                $apartment->available_to = $newEndStr;
            }
        }

        // تعديل باقي الحقول
        if ($request->filled('governorate')) {
            $apartment->governorate = $request->input('governorate');
        }
        if ($request->filled('city')) {
            $apartment->city = $request->input('city');
        }
        if ($request->filled('area')) {
            $apartment->area = $request->input('area');
        }
        if ($request->filled('monthly_rent')) {
            $apartment->monthly_rent = $request->input('monthly_rent');
        }
        if ($request->filled('status')) {
            $apartment->status = $request->input('status');
        }

        // تعديل الصورة إذا انبعت
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $request->file('image')->store('apartments/image', 'public');
            $apartment->image = $path;
        }

        $apartment->save();
        $apartment->refresh();

        return response()->json([
            'message' => 'Your apartment details updated successfully!',
            'apartment' => $apartment
        ], 200);
    }





    public function index()
    {

        //this function must be make sure that the user can view his appartments details
        //view the important fields like details and price

        $apartments = Apartment::all();

        return response()->json([
            'message' => 'Apartments fetched successfully!',
            'apartments' => $apartments
        ], 200);
    }
    public function show(string $id)
    {
        //this function show only one apartment from apartments in our system
        $apartment = Apartment::find($id);

        if (!$apartment) {
            return response()->json(["message" => "Apartment not found!"], 404);
        }

        $reviews = $apartment->reviews()->get();

        if ($reviews->isEmpty()) {
            return response()->json([
                'message' => 'No reviews found for this apartment'
            ], 404);
        }

        return response()->json([
            'apartment' => $apartment,
            'reviews' => $reviews
        ], 200);
    }
    public function reviews(string $apartmentId)
    {
        $apartment = Apartment::find($apartmentId);

        if (!$apartment) {
            return response()->json([
                'message' => 'Apartment not found'
            ], 404);
        }

        $reviews = $apartment->reviews()->get();

        if ($reviews->isEmpty()) {
            return response()->json([
                'message' => 'No reviews found for this apartment'
            ], 404);
        }

        return response()->json([
            'message' => 'Reviews for apartment',
            'reviews' => $reviews
        ], 200);
    }
}
