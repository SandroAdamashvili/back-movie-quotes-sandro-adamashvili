<?php

namespace App\Http\Controllers;

use App\Events\QuoteLiked;
use App\Models\Like;
use App\Models\Quote;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Quote $quote)
    {
        $user = Auth::user();

        $like = Like::where('quote_id', $quote->id)
            ->where('user_id', $user->id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            Like::create([
                'quote_id' => $quote->id,
                'user_id'  => $user->id,
            ]);

            $quote->notifyOwner($user, 'like');
        }

        $quote = Quote::withCount('likes')->find($quote->id);
        QuoteLiked::dispatch($quote, $quote->likes_count, $user->id);
    }
}
