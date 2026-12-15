<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', function (): string {
    return 'welcome to the home page';
});
