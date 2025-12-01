<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserPostController;
use App\Http\Controllers\InstructedCourseController;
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

Route::middleware('throttle:login')->match(['get','post'],'login',[AuthController::class,'login'])->name('login');
Route::match(['get','post'],'register',[AuthController::class,'register'])->name('register');
Route::middleware('auth:api')
    ->prefix('users')
    ->group(function () {
        Route::match(['get', 'post'], '/', [UserController::class, 'index']);
        Route::match(['get', 'post'], '/show/{user}', [UserController::class, 'show']);
        Route::match(['get', 'post'], '/{user}/delete', [UserController::class, 'destroy']);
        Route::match(['get', 'post'], '/{user}/update', [UserController::class, 'update']);
        route::match(['get', 'post'], '/profiles', [ProfileController::class, 'index']);
        route::match(['get', 'post'], '/profiles/create', [ProfileController::class, 'store']);
        route::match(['get', 'post'], '/profiles/{user}/show', [ProfileController::class, 'show']);
        route::match(['get', 'post'], '/profiles/{user}/update', [ProfileController::class, 'update']);
        route::match(['get', 'post'], '/profiles/{user}/delete', [ProfileController::class, 'destroy']);
        route::match(['get', 'post'], '/logout', [AuthController::class, 'logout']);
        route::match(['get', 'post'], '/posts/add', [UserPostController::class, 'addPost']);
        route::match(['get', 'post'], '/posts/{post}/comments/add', [UserPostController::class, 'addComment'] );
        route::match(['get', 'post'], '/posts/{post}/postupdate', [UserPostController::class, 'updatePost']);
        route::match(['get', 'post'], '/posts/{post}/postdelete', [UserPostController::class, 'deletePost'] );  
        route::match(['get', 'post'], '/comments/{comment}/commentupdate', [UserPostController::class, 'updateComment'] );
        route::match(['get', 'post'], '/comments/{post}/commentdelete', [UserPostController::class, 'deleteComment'] );  
        route::match(['get', 'post'], '/posts/{user}/userposts', [UserPostController::class, 'getUserPosts'] );
        route::match(['get', 'post'], '/comments/{user}/usercomments', [UserPostController::class, 'getUserComments'] );
        route::match(['get', 'post'], '/instructed-courses', [InstructedCourseController::class, 'getInstructedCourses']);
        route::match(['get', 'post'], '/instructed-courses/{course}/assign', [InstructedCourseController::class, 'assignCourse']);
        route::match(['get', 'post'], '/instructed-courses/{course}/remove', [InstructedCourseController::class, 'removeCourse']);
    });

