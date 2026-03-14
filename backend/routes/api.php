<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/hello", function (Request $request) {
    return "Hello";
});

Route::get("/roles", function(Request $request) {
    return \App\Services\GetRole::GetAllRoles();
});
