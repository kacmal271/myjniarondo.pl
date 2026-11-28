<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Business;

Route::get('/', function () {

  return Inertia::render('IndexPage', [
    'business' => Business::first()
  ]);

})->name('index');

require __DIR__ . '/settings.php';
