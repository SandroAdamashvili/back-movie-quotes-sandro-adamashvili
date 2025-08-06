<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'description'  => $this->description,
            'genre'        => $this->genre,
            'director'     => $this->director,
            'poster'       => $this->poster,
            'release_year' => $this->release_year,
            'created_at'   => $this->created_at,
        ];
    }
}
