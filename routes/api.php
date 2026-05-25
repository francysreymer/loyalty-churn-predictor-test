<?php

use App\Http\Controllers\Api\AtRiskMemberController;
use Illuminate\Support\Facades\Route;

Route::get('/members/at-risk', [AtRiskMemberController::class, 'index']);
