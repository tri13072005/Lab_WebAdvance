<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'currency' => $this->currency,
            'display_image_url' => $this->display_image_url,
            'category_id' => $this->category_id,
            'category' => CategoryResource::make($this->whenLoaded('category')),
        ];
    }
}
