<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DealController as AdminDealController;
use App\Http\Controllers\Admin\IngredientController as AdminIngredientController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RoutineBuilderController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Halewell Health
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Medically Reviewed Articles, Lab Reviews & Longevity Guides
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// Evidence-Graded Ingredient & Nutrient Matrix
Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');
Route::get('/ingredients/{slug}', [IngredientController::class, 'show'])->name('ingredients.show');

// Interactive Health & Biomarker Calculators Hub
Route::get('/tools', [ToolController::class, 'index'])->name('tools.index');
Route::get('/tools/{tool}', [ToolController::class, 'show'])->name('tools.show');

// Interactive Daily Wellness Routine & Stack Builder
Route::get('/routine-builder', [RoutineBuilderController::class, 'index'])->name('routine.index');

// Lab-Verified Wellness Products & Partner Deals
Route::get('/deals', [DealController::class, 'index'])->name('deals.index');
Route::get('/deals/{deal}/go', [DealController::class, 'go'])->name('deals.go');

// Categories & Topics
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/tags/{slug}', [TagController::class, 'show'])->name('tags.show');

// Editorial Trust, Medical Legal Pages & XML Sitemap
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Newsletter Subscription
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halewell Editorial & Commerce Admin Console
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('posts/upload-image', [AdminPostController::class, 'uploadImage'])->name('posts.upload-image');
    Route::resource('posts', AdminPostController::class);

    Route::resource('deals', AdminDealController::class)->except(['show']);

    Route::resource('ingredients', AdminIngredientController::class)->except(['show']);

    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    Route::post('tags', [AdminTagController::class, 'store'])->name('tags.store');
    Route::delete('tags/{tag}', [AdminTagController::class, 'destroy'])->name('tags.destroy');
});
