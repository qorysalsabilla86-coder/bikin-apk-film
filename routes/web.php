<?php

use App\Http\Controllers\GenreController;
use App\Models\genre;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
route :: (middelware:: "auth") ->group(callback: function():view: void {
Route::resource(name:"genre", controller: GenreController::class);
})
route::get(uri:"/login", action [/app/http/controllers/authcontroller::class, "login"])
