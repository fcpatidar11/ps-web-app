<?php

use Illuminate\Http\Request;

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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});



Route::get('/athletes/search','ManageController@athlete_search_for_ranking')->name('manage.athlete_search_for_ranking');
Route::get('/athletes/rankingsync','ManageController@athlete_ranking_sync')->name('manage.athlete_ranking_sync');