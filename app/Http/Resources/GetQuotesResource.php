<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class GetQuotesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'movie_id'       => $this->movie_id,
            'text'           => $this->getTranslation('text', app()->getLocale()),
            'image'          => $this->image,
            'likes_count'    => $this->likes_count,
            'comments_count' => $this->comments_count,
            'has_liked'      => $this->isLikedByCurrentUser(),
            'movie'          => new DashboardMovieResource($this->whenLoaded('movie')),
            'comments'       => $this->whenLoaded('comments'),
        ];
    }

    protected function isLikedByCurrentUser(): bool
    {
        return Auth::check() &&
            $this->likes()
                ->where('user_id', Auth::id())
                ->exists();
    }
}
