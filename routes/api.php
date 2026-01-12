<?php

use App\Http\Controllers\Training\TrainingTimeController;
use Illuminate\Support\Facades\Route;

Route::post('/training-times', [TrainingTimeController::class, 'store']);
