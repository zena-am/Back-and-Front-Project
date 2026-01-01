<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //ToDo this function return all Bookings in our System 
        //the ownwr of the booking and the owner of the apartment can see thee bookings
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //ToDo this function save  Booking in our System


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //ToDo this function return one Booking in our System by its id
        //the ownwr of the booking and the owner of the apartment can see thee bookings

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //ToDo this function edit  Booking in our System by its id
        //the ownwr of the booking and the owner of the apartment can see thee bookings


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //ToDo this function delete Booking from our System by its id

    }
    public function bookingApproval()
    {

    }

    public function editApproval()
    {

    }
    public function showApartmentBookings($apartmentId)
    {
        // return bookings for a specific apartment
        //this function for its owner
    }
    public function showUserBookings()
    {
        // return bookings for authenticated user
        //this function for user to see his bookings
    }
    public function cancel(string $id)
    {
        // ToDo cancel booking :the owner of the booking can cancel it
    }


}
