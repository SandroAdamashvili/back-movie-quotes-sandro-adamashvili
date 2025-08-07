<?php

namespace App;

enum Genre: string
{
    case Action = 'Action';
    case Comedy = 'Comedy';
    case Drama = 'Drama';
    case SciFi = 'Sci-Fi';
    case Horror = 'Horror';
    case Romance = 'Romance';
    case Thriller = 'Thriller';
    case Fantasy = 'Fantasy';
    case Mystery = 'Mystery';
    case Biography = 'Biography';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
