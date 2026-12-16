<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'nom'           => $this->first_name,
            'email'         => $this->email,
            'role'          => $this->role->name,
            'categories'    => CategoryResource::collection($this->whenLoaded('categories')),
        ];
    }
}
