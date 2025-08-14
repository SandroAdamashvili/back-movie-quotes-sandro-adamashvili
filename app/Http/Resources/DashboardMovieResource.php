<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardMovieResource extends JsonResource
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
            'poster'       => $this->poster,
            'release_year' => $this->release_year,
            'user'         => $this->whenLoaded('user'),
        ];
    }
}
