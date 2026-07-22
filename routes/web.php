<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TwitterController;
Route::get('/',[TwitterController  ::class, 'index'] );
