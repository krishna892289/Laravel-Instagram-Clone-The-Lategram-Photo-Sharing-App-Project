<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/signup', [HomeController::class, 'signup'])->name('signup');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::middleware(AuthMiddleware::class)->group(function () {

Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile',[UserController::class, 'profile'])->name('profile');
Route::post('/update_profile',[UserController::class, 'update_profile'])->name('update_profile');

Route::post('/search', [UserController::class, 'search'])->name('search');

Route::post('/users/change_password', [UserController::class, 'change_password'])->name('change_password');
Route::post('/users/update_photo', [UserController::class, 'update_photo'])->name('update_photo');
Route::post('/users/remove_profile_photo', [UserController::class, 'remove_profile_photo'])->name('remove_profile_photo');

Route::post('/users/posts_submit', [UserController::class, 'posts_submit'])->name('posts_submit');
Route::post('/users/edit_posts_submit', [UserController::class, 'edit_posts_submit'])->name('edit_posts_submit');
Route::post('/users/edit_storys_submit', [UserController::class, 'edit_storys_submit'])->name('submit_edit_story');
Route::post('/users/story_submit', [UserController::class, 'story_submit'])->name('story_submit');
Route::post('/users/post_delete', [UserController::class, 'post_delete'])->name('post_delete');
Route::post('/users/story_delete', [UserController::class, 'story_delete'])->name('delete_story');

Route::post('/users/like', [UserController::class, 'like'])->name('like');
Route::post('/users/follow', [UserController::class, 'follow'])->name('follow');
Route::post('/users/remove_follower', [UserController::class, 'remove_follower'])->name('remove_follower');

Route::post('/users/add_comment', [UserController::class, 'add_comment'])->name('add_comment');

Route::post('/users/comments', [UserController::class, 'show_comments'])->name('show_comments');
});
// Route::get('/users/posts/{post_id}', [UserController::class, 'single_post'])->name('single_post');
