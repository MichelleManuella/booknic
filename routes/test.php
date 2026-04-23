<?php

use App\Models\Buku;
use Illuminate\Support\Facades\Route;

Route::get('/test-buku', function() {
    $count = Buku::count();
    return "Jumlah buku: " . $count;
});