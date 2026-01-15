<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
   
    public function index()
    {
        $data = Review::with('tenant:id,first_name,last_name,profile_image')->latest()->get();
        return response()->json([
            'message' => 'All reviews',
            'reviews' => $data,
        ], 200);
        ;
    }
   
    public function store(ReviewRequest $request)
    {
        $review = new Review();
        $review->apartment_id = $request->input('apartment_id'); 
        $review->tenant_id = auth('api')->id();             
        $review->booking_id = $request->input('booking_id');   
        $review->rating = $request->input('rating');
        $review->comment = $request->input('comment') ?? null;
        // $review->status = 'published';
        $review->save(); 

        return response()->json([
            'message' => 'Review created successfully',
            'review' => $review->load('tenant')
        ], 201);
    }
    
    public function show(string $id)
    {
        $review = Review::with('tenant')->find($id);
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

        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }
        Gate::authorize('update', $review);
        if ($request->has('rating')) {
            $review->rating = $request->input('rating');
        }
        if ($request->has('comment')) {
            $review->comment = $request->input('comment');
        }
        $review->save(); 
        $review->load('tenant:id,first_name,last_name,profile_image');
        $review->refresh();

        return response()->json([
            'message' => 'Review updated successfully',
            'review' => $review
        ], 200);
    }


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
