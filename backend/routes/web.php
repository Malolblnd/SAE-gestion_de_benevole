<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportController;

// Route pour exporter le .ics
Route::get('/export/ics/user/{id}', [ExportController::class, 'exportIcs']);

Route::get('/{any}', function () {
    return file_get_contents(public_path('index.html'));
})->where('any', '.*');
