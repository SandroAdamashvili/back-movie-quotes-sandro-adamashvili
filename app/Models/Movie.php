<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class Movie extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'user_id',
        'title',
        'release_year',
        'poster',
        'genre',
        'description',
        'director',
    ];

    public $translatable = ['title', 'description', 'director'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
