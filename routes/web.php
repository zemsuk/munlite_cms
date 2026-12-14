<?php
use App\Controllers\HomeController;
use App\Controllers\AssetController;
use Zems\Route;

Route::get('/', HomeController::class, 'index');
// Route::get('/assets', AssetController::class, 'index');

// Route::get('/hello', HomeController::class, 'hello');
// Route::get('/test', HomeController::class, 'test');
// Route::get('/subpage', HomeController::class, 'subpage');
// Route::get('/mydata', HomeController::class, 'mydata');

// Route::get('/about', HomeController::class, 'about');
// Route::get('/content/{id}', HomeController::class, 'show');
// Route::get('/user/{id}', HomeController::class, 'showUser');
// Route::get('/service', HomeController::class, 'service');
// Route::get('/seed-content', HomeController::class, 'seedContent');
// Route::get('/where-in', HomeController::class, 'whereIn');
// Route::get('/where-between', HomeController::class, 'whereBetween');
// Route::get('/create-content', HomeController::class, 'createContent');
// Route::post('/store-content', HomeController::class, 'storeContent');
// Route::get('/edit-content', HomeController::class, 'editContent');
// Route::post('/update-content', HomeController::class, 'updateContent');
// Route::get('/delete-content', HomeController::class, 'deleteContent');
// Route::get('/group-by', HomeController::class, 'groupBy');
// Route::get('/pagination', HomeController::class, 'pagination');
// Route::get('/join', HomeController::class, 'join');
// Route::get('/aggregate', HomeController::class, 'aggregate');

Route::dispatch();