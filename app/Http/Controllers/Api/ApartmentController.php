<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApartmentRequest;
use App\Models\Apartment;
use App\Models\Role;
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

            Role::firstOrCreate(
                ['user_id' => auth()->id(), 'role' => 'owner']
            );

            return response()->json([
                'message' => 'Apartment Created Successfully! User role set to Owner.',
                'apartment' => $apartment
            ], 201);
        });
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

        // تعديل يدوي لكل حقل
        if ($request->has('governorate')) {
            $apartment->governorate = $request->input('governorate');
        }
        if ($request->has('city')) {
            $apartment->city = $request->input('city');
        }
        if ($request->has('area')) {
            $apartment->area = $request->input('area');
        }
        if ($request->has('monthly_rent')) {
            $apartment->monthly_rent = $request->input('monthly_rent');
        }
        if ($request->has('available_from')) {
            $apartment->available_from = $request->input('available_from');
        }
        if ($request->has('available_to')) {
            $apartment->available_to = $request->input('available_to');
        }
        if ($request->has('status')) {
            $apartment->status = $request->input('status');
        }

        // تعديل الصورة إذا انبعت
        if ($request->hasFile('image')) {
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

        return response()->json([
            'apartment' => $apartment
        ], 200);
    }

    /* public function filtering(ApartmentRequest $request)
    {
        //this function will give u the Best filter expirence...

        $city = $request->input('city');
        $governorate = $request->input('governorate');
        $area = $request->input('area');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        //where:function witch discover in data what we want..column function($query)its calosure function and the $query هو كائن الاستعلام (Query Builder) اللي نضيف عليه الشروط
        //use meaning do the query with city... without it we cant use the decleration in the top of function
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
                $query->where('price', '>=', $minPrice);
            }
            if ($maxPrice) {
                $query->where('price', '<=', $maxPrice);
            }
            //select function to use only column u want in table..eithout show id / created at ...
        })->select('city', 'governorate', 'area', 'price')->get();
        if ($apartments->isEmpty()) {
            return response()->json([
                'message' => 'There are no apartments available that match your specifecatios ',
                'data' => []

            ], 404);
        }
        return response()->json([
            'message' => 'Apartments found successfully',
            'data' => $apartments
        ], 200);

    } */


}
