<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/respondents_sex_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_sex_transacting_office']);
Route::get('/respondents_client_group_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_client_group_transacting_office']);
Route::get('/respondents_client_type_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_client_type_transacting_office']);
Route::get('/respondents_region_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_region_transacting_office']);
Route::get('/respondents_awareness_response_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_awareness_response_transacting_office']);
Route::get('/respondents_visibility_response_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_visibility_response_transacting_office']);
Route::get('/respondents_helpfulness_response_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_helpfulness_response_transacting_office']);
Route::get('/respondents_availed_service_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'respondents_availed_service_transacting_office']);
Route::get('/ratings_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'ratings_transacting_office']);
Route::get('/average_transacting_office/{year}/{office}', [App\Http\Livewire\Pages\Css\Results\CssResultsTransactingOffice::class, 'average_transacting_office']);
