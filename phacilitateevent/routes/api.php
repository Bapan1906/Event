<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
   return response()->json(['status'=>0,'message'=>"Wrong Password",'userInfo'=>null]);
});
Route::get('logintest', 'App\Http\Controllers\v1\LoginController@logintest');
Route::post('login', 'App\Http\Controllers\v1\LoginController@login');
Route::post('savedevicetoken', 'App\Http\Controllers\v1\StoreDeviceController@show');
Route::get('verifyqr', 'App\Http\Controllers\v1\QqcodeuserController@index');


