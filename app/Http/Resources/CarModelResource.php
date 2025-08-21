<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarModelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'car_brand_id' => $this->car_brand_id,
            'carBrand' => CarBrandResource::make($this->whenLoaded('carBrand')),
            'cars' => CarCollection::make($this->whenLoaded('cars')),
        ];
    }
}
