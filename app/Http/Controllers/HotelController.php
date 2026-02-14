<?php

namespace App\Http\Controllers;

use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function store(Request $request)
    {

        $validation = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'description' => 'required',
            'rating' => 'required|numeric|min:2|max:5',
            'image' => 'image|mimes:jpeg,png,jpg'
        ]);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('hotels', 'public');
            $validation['image'] = $path;
        }
        $hotel = Hotel::create($validation);
        return response()->json([
            "Status" => true,
            "Message" => "Hotel Created Successfully",
            "Data" => new HotelResource($hotel),
            "Path" => $path
        ], 201);
    }


    public function index(Request $request)
    {
        $query = Hotel::query();
        if($request->has('address')){
            $query->where('address', 'like' , '%' . $request->address .'%');
        }
        if($request->has('rating')){
            $query->where('rating', '>=' , $request->rating);
        }
        $query->orderBy('created_at', 'desc');
        $hotels = $query->get();

        return response()->json([
            "Status" => true,
            "Message" => "Hotels retrieved successfully",
            "Data" => HotelResource::collection($hotels)
        ]);
    }

    public function show($id)
    {
        $hotel = Hotel::with('rooms')->find($id);
        if (!$hotel) {
            return response()->json([
                "Status" => false,
                "Message" => "Hotel not found",
                "Data" => null
            ], 404);
        } else {
            return response()->json([
                "Status" => true,
                "Message" => "Hotel retrieved successfully",
                "Data" => new HotelResource($hotel)
            ]);
        }
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'description' => 'required',
            'rating' => 'required|numeric|min:2|max:5'
        ]);

        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                "Message" => "Not Found",
            ], 404);
        }
        $hotel->name = $request->name;
        $hotel->address = $request->address;
        $hotel->description = $request->description;
        $hotel->rating = $request->rating;
        $hotel->save();

        return response()->json([
            "Status" => true,
            "Message" => "Hotel updated successfully",
            "Data" => new HotelResource($hotel)
        ], 200);
    }

    public function delete($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                "Message" => "Not Found"
            ], 404);
        }
        $hotel->delete();
        return response()->json([
            "Status" => true,
            "Message" => "Hotel Deleted Successfully",
        ], 200);
    }
}
