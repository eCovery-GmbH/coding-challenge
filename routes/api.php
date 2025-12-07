<?php


use App\Http\Controllers\TrainingTimeController;
use Illuminate\Support\Facades\Route;

Route::post('/training-times', [TrainingTimeController::class, 'store']);
