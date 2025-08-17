<?php
use Illuminate\Support\Facades\Route;
use Modules\Crm\Http\Controllers\Frontend\HomeController;
// use Modules\Crm\Http\Controllers\Frontend\PracticeController;
// use Modules\Crm\Http\Controllers\Frontend\LessonController;

// /*
//  * Frontend Controllers
//  * All route names are prefixed with 'crm.frontend.'.
//  */

// Route::group(['middleware' => ['page-cache']], function () {
//   //https://APP_URL/bai-tap/
//   //                  /bai-tap/
//   //                  /bai-tap/
//   // => Lấy ALL list bài tập (List Course)
//   Route::get('/', [PracticeController::class, 'practiceList'])->name('practice.list');
// });

Route::get('/', [HomeController::class, 'index'])->name('index');