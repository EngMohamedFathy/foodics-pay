<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // autoload all route files from api/v1 directory
    $routeFiles = glob(__DIR__ . '/api/v1/*.php');

    foreach ($routeFiles as $file) {
        require $file;
    }
});
