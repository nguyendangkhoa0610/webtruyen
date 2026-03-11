<?php
use App\Http\Controllers\ComicController;
use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComicController as AdminComicController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::prefix('user')->group(function () {
    Route::get('/register', [UserAuthController::class, 'showRegister'])->name('user.register');
    Route::post('/register', [UserAuthController::class, 'register']);

    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('user.login');
    Route::post('/login', [UserAuthController::class, 'login']);

    Route::get('/dashboard', [UserAuthController::class, 'dashboard'])->name('user.dashboard');
    Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');
});

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('/categories/update/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::post('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.delete');

   Route::get('/comics', [AdminComicController::class, 'index'])->name('admin.comics.index');
Route::get('/comics/create', [AdminComicController::class, 'create'])->name('admin.comics.create');
Route::post('/comics/store', [AdminComicController::class, 'store'])->name('admin.comics.store');
Route::get('/comics/edit/{id}', [AdminComicController::class, 'edit'])->name('admin.comics.edit');
Route::post('/comics/update/{id}', [AdminComicController::class, 'update'])->name('admin.comics.update');
Route::post('/comics/delete/{id}', [AdminComicController::class, 'destroy'])->name('admin.comics.delete');
    Route::get('/comics/{comicId}/chapters', [ChapterController::class, 'index'])->name('admin.chapters.index');
Route::get('/comics/{comicId}/chapters/create', [ChapterController::class, 'create'])->name('admin.chapters.create');
Route::post('/comics/{comicId}/chapters/store', [ChapterController::class, 'store'])->name('admin.chapters.store');
Route::get('/comics/{comicId}/chapters/edit/{id}', [ChapterController::class, 'edit'])->name('admin.chapters.edit');
Route::post('/comics/{comicId}/chapters/update/{id}', [ChapterController::class, 'update'])->name('admin.chapters.update');
Route::post('/comics/{comicId}/chapters/delete/{id}', [ChapterController::class, 'destroy'])->name('admin.chapters.delete');
Route::post('/comics/{comicId}/chapters/images/delete/{imageId}', [ChapterController::class, 'deleteImage'])->name('admin.chapters.images.delete');
});
Route::get('/truyen', [ComicController::class, 'index'])->name('comics.index');
Route::get('/truyen/{id}', [ComicController::class, 'show'])->name('comics.show');
Route::get('/truyen/{comicId}/chuong/{chapterId}', [ComicController::class, 'read'])->name('comics.read');


