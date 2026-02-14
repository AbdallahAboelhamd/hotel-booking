<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "hotel_name" => $this->name,
            "location" => $this->address,
            "about" => $this->description,
            "stars" => $this->rating,
            "rooms" => RoomResource::collection($this->rooms)

        ];
    }
}
