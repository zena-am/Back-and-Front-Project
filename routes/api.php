<?php

use App\Http\Controllers\Api\ApartmentController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\FilteringController;
use App\Http\Controllers\Api\ReviewController;
Route::prefix('auth')->group(function () {
    Route::post('signup', [AuthApiController::class, 'signup']);
    Route::post('login', [AuthApiController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::post('refresh', [AuthApiController::class, 'refresh']);
        Route::get('me', [AuthApiController::class, 'me']);
        Route::post('logout', [AuthApiController::class, 'logout']);
    });
});



/**POST /api/auth/signup

POST /api/auth/login
# Body: { phone, password }

POST /api/auth/refresh   (مع توكن في الـ Header: Authorization: Bearer <token>)
# يجدد التوكن

GET /api/auth/me         (مع توكن في الـ Header)
# يرجع بيانات المستخدم الحالي

POST /api/auth/logout    (مع توكن في الـ Header)
# يعمل تسجيل خروج

**/

Route::prefix('apartment')->group(function () {
    Route::middleware('auth:api')->group(function () {
        Route::post('create', [ApartmentController::class, 'create']);
        Route::delete('remove/{id}', [ApartmentController::class, 'remove']);
        Route::post('edit/{id}', [ApartmentController::class, 'edit']);
        Route::get('showall', [ApartmentController::class, 'index']);
        Route::get('show/{id}', [ApartmentController::class, 'show']);
        Route::get('myApartments', [ApartmentController::class, 'myApartments']);
        Route::post('filter', [FilteringController::class, 'filtering']);
        Route::get('reviews/{id}', [ApartmentController::class, 'reviews']);
        

    });
});
Route::middleware('auth:api')->group(function () {
    Route::apiResource('bookings', BookingController::class);
    Route::post('bookings/{id}/approve', [BookingController::class, 'bookingApproval'])->name('bookings.approve');
    Route::post('bookings/{id}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    Route::post('bookings/{id}/edit-approve', [BookingController::class, 'editApproval'])->name('bookings.edit.approve');
    Route::post('bookings/{id}/edit-reject', [BookingController::class, 'rejectEdit'])->name('bookings.edit.reject');
    Route::post('bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('bookings/{id}/apartments', [BookingController::class, 'showApartmentBookings'])->name('apartments.bookings');
    Route::get('user/bookings', [BookingController::class, 'showUserBookings'])->name('user.bookings');
    Route::get('bookings/owner/all-bookings', [BookingController::class, 'allOwnerBookings']);
    Route::post('/bookings/price-preview', [BookingController::class, 'getPricePreview']);

});

/**POST /api/apartment/create   (مع توكن في الـ Header)
# Body: { governorate, city, area, monthly_rent, available_from, available_to, image }

DELETE /api/apartment/remove/{id}   (مع توكن في الـ Header)
# يحذف شقة معينة

POST /api/apartment/edit/{id}   (مع توكن في الـ Header)
# Body: { أي حقل بدنا نعدله مثل city, area, monthly_rent }

GET /api/apartment/showall   (مع توكن في الـ Header)
# يرجع كل الشقق

GET /api/apartment/show/{id}   (مع توكن في الـ Header)
# يرجع تفاصيل شقة واحدة

GET /api/apartment/myApartments   (مع توكن في الـ Header)
# يرجع الشقق الخاصة بالمستخدم الحالي (المالك)

POST /api/apartment/filter   (مع توكن في الـ Header)
# Body: { governorate, city, area, monthly_rent_min, monthly_rent_max ... }
# يرجع نتائج الفلترة

GET /api/apartment/{id}/reviews   (مع توكن في الـ Header)
# يرجع كل التقييمات الخاصة بشقة معينة
*/

Route::middleware('auth:api')->group(function () {
    Route::apiResource('reviews', ReviewController::class);
});


/**GET /api/reviews   (مع توكن في الـ Header)
# يرجع كل التقييمات

POST /api/reviews   (مع توكن في الـ Header)
# Body: { apartment_id, booking_id, rating, comment }
# ينشئ تقييم جديد

GET /api/reviews/{id}   (مع توكن في الـ Header)
# يرجع تقييم واحد

PUT /api/reviews/{id}   (مع توكن في الـ Header)
# Body: { rating, comment }
# يعدل تقييم موجود

DELETE /api/reviews/{id}   (مع توكن في الـ Header)
# يحذف تقييم
*/

