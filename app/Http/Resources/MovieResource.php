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
            'title'        => $this->getTranslation('title', app()->getLocale()),
            'description'  => $this->getTranslation('description', app()->getLocale()),
            'director'     => $this->getTranslation('director', app()->getLocale()),
            'genres'       => $this->genres,
            'poster'       => $this->poster,
            'release_year' => $this->release_year,
            'created_at'   => $this->created_at,
            'quotes_count' => $this->quotes()->count(),
        ];
    }
}
