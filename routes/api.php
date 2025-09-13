<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstoqueController;

Route::apiResource('estoques', EstoqueController::class);
