<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Http\Resources\RoomResource;

class RoomController extends Controller
{
    public function store(Request $request){
        $data = $request->validate([
            "name" => "required",
            "price" => "required",
            "hotel_id" => "required |exists:hotels,id"
        ]);
        
       $room = Room::create($data);
       return response()->json([
          "Status" => true,
          "Message" => "Room Created Successfully",
          "Data" => $room
       ]);
    }
      public function index()
    {
        $rooms = Room::get();
        return response()->json([
            "Status" => true,
            "Message" => "Rooms retrieved successfully",
            "Data" => RoomResource::collection($rooms)
        ]);
    }
}
