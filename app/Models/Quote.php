<?php

namespace App\Models;

use App\Events\QuoteNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Quote extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;

    protected $fillable = [
        'movie_id',
        'text',
        'image',
    ];

    public $translatable = ['text'];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function notifyOwner(User $actor, string $type)
    {
        if ($this->movie->user_id === $actor->id) {
            return null;
        }

        $notification = Notification::create([
            'user_id'  => $this->movie->user_id,
            'quote_id' => $this->id,
            'actor_id' => $actor->id,
            'type'     => $type,
        ]);

        QuoteNotification::dispatch($notification);

        return $notification;
    }
}
