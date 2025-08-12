<?php

namespace App;

enum Genre: string
{
    use EnumArrayValues;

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
}
