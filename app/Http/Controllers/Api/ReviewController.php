<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Review::all();
        return response()->json([
            'message' => 'All reviews',
            'reviews' => $data,
        ], 200);
        ;
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewRequest $request)
    {
        $review = new Review();
        $review->apartment_id = $request->input('apartment_id'); // من الـ Frontend
        $review->tenant_id = auth('api')->id();                    // من الـ Auth
        $review->booking_id = $request->input('booking_id');   // من الـ Frontend
        $review->rating = $request->input('rating');
        $review->comment = $request->input('comment') ?? null;
        // $review->status = 'published';
        $review->save(); // حفظ التقييم

        return response()->json([
            'message' => 'Review created successfully',
            'review' => $review
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'message' => 'Review not found for this booking'
            ], 404);
        }
        return response()->json([
            'message' => 'This is the review',
            'review' => $review
        ], 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // جلب التقييم حسب الـ id
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }
        Gate::authorize('update', $review);
        // تحديث الحقول المسموح تعديلها فقط
        if ($request->has('rating')) {
            $review->rating = $request->input('rating');
        }
        if ($request->has('comment')) {
            $review->comment = $request->input('comment');
        }
        $review->save(); // حفظ التعديلات
        $review->refresh();

        return response()->json([
            'message' => 'Review updated successfully',
            'review' => $review
        ], 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'message' => 'this review not found'
            ], 404);
        }
        Gate::authorize('delete', $review);
        $review->delete();
        return response()->json([
            'message' => 'Review deleted successfully'
        ], 200);
    }
}
