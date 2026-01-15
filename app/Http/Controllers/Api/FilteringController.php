<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilteringRequest;
use App\Models\Apartment;
use Illuminate\Http\Request;

class FilteringController extends Controller
{
    public function filtering(FilteringRequest $request)
    {

        $city = $request->input('city');
        $governorate = $request->input('governorate');
        $area = $request->input('area');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');


        $apartments = Apartment::where(function ($query) use ($city, $governorate, $area, $minPrice, $maxPrice) {

            if ($city) {
                $query->where('city', 'LIKE', "%$city%");
            }
            if ($governorate) {
                $query->where('governorate', 'LIKE', "%$governorate%");
            }
            if ($area) {
                $query->where('area', 'LIKE', "%$area%");
            }
            if ($minPrice) {
                $query->where('monthly_rent', '>=', $minPrice);
            }
            if ($maxPrice) {
                $query->where('monthly_rent', '<=', $maxPrice);
            }
        })->select('city', 'governorate', 'area', 'monthly_rent')->get();


        if ($apartments->isEmpty()) {
            return response()->json([
                'message' => 'There are no apartments available that match your specifecatios ',
                'data' => []

            ], 200);
        }
        return response()->json([
            'message' => 'Apartments found successfully',
            'data' => $apartments
        ], 200);

    }
}
