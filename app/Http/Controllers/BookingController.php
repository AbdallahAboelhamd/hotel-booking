<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Room, Booking};
use Carbon\Carbon;

class BookingController extends Controller
{
public function store(Request $request)
    {
        $request->validate([
            "room_id" => "required|exists:rooms,id",
            "start_date" => "required|date|after_or_equal:today",
            "end_date" => "required|date|after:start_date"
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            
            $room = Room::where('id', $request->room_id)->lockForUpdate()->first();
            
            $roomPrice = $room->price;

            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);
            $days = $start->diffInDays($end);
            $totalPrice = $days * $roomPrice;

            $isBooked = \App\Models\Booking::where('room_id', $request->room_id)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                        ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_date', '<', $request->start_date)
                                ->where('end_date', '>', $request->end_date);
                        });
                })->exists();

            if ($isBooked) {
                return response()->json([
                    "Status" => false,
                    "Message" => "Room is already booked within this period"
                ], 422);
            }

            $booking = Booking::create([
                'user_id' => Auth::id(),
                'room_id' => $request->room_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_price' => $totalPrice
            ]);

            return response()->json([
                "Status" => true,
                "Message" => "Booking Created Successfully",
                "Data" => $booking
            ], 201);
        });
    }

    public function index(){
        $userId = Auth::id();
        $bookings = Booking::where("user_id",$userId)->with(['room.hotels'])->get();
        return response()->json([
            "Status" => true,
            "Message" => "My bookings retrieved successfully",
            "Data" => $bookings
        ]);
    }
}
