<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class QuoteSearchFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): void
    {
        $locale = app()->getLocale();

        if (! $value) {
            return;
        }

        if (str_starts_with($value, '@')) {
            $searchTerm = mb_substr($value, 1);
            $query->whereHas('movie', function ($q) use ($searchTerm, $locale) {
                $q->where("title->{$locale}", 'like', "%{$searchTerm}%");
            });

        } elseif (str_starts_with($value, '#')) {
            $searchTerm = mb_substr($value, 1);
            $query->where("text->{$locale}", 'like', "%{$searchTerm}%");

        } else {
            $searchTerm = $value;
            $query->where(function ($q) use ($searchTerm, $locale) {
                $q->where("text->{$locale}", 'like', "%{$searchTerm}%")
                    ->orWhereHas('movie', function ($mq) use ($searchTerm, $locale) {
                        $mq->where("title->{$locale}", 'like', "%{$searchTerm}%");
                    });
            });
        }
    }
}
