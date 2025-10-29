<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Middleware\isAuthMiddleware;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();

Route::get('/home' , [PostController::class, 'list'])->name('home_page')->middleware('auth');

Route::get('/',[PostController::class, 'list'])->name('home_page')->middleware('auth');

Route::get('/post/create', [PostController::class ,'create'])->name('post.create')->middleware('auth');

Route::post('/post/add', [PostController::class , 'add' ])->name('post.add');

Route::get('/post' , [PostController::class, 'list'])->name('post.list')->middleware('auth');

Route::get('/post/{id}' , [PostController::class, 'info'])->name('post.info')->middleware('auth');

Route::post('/comment/save' , [CommentController::class , "add"])->name('comment.add');

Route::get('/logout' , [UserController::class , "logout"]);

Route::get('/comment/delete/{id}' , [CommentController::class , "delete"])->name('comment.delete')->middleware(isAuthMiddleware::class);