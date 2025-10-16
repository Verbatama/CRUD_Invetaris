<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::resource('inventories', InventoryController::class);

Route::get('/', function () {
    return redirect()->route('inventories.index'); 
});
