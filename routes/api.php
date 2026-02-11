<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| University Information System API
|--------------------------------------------------------------------------
| Stack:
| - Backend  : Laravel
| - Database : MySQL
| - Cache    : Redis
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| SEMESTERS (Static Data)
|--------------------------------------------------------------------------
| - Read-only
| - Cached with Redis
|--------------------------------------------------------------------------
*/
Route::get('/semesters', [SemesterController::class, 'index']);

/*
|--------------------------------------------------------------------------
| SUBJECTS (Moderately Dynamic)
|--------------------------------------------------------------------------
| - Full CRUD
| - No cache
|--------------------------------------------------------------------------
*/
Route::apiResource('/subjects', SubjectController::class);

/*
|--------------------------------------------------------------------------
| STUDENTS (Highly Dynamic)
|--------------------------------------------------------------------------
| - Full CRUD
| - UUID primary key
|--------------------------------------------------------------------------
*/
Route::apiResource('/students', StudentController::class);
