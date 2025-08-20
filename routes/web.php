<?php

use Illuminate\Support\Facades\Route;

Route::get('/test-like', function () {
    $quote = \App\Models\Quote::firstOrFail();
    event(new \App\Events\QuoteLiked($quote, $quote->likes()->count()));

    return 'ok';
});
