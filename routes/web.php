<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


/*
| Files, not pages: no session, no cookies. A response that sets a cookie is
| treated as private, so without this the CDN and browsers would not cache them.
*/
$stateless = [
    \App\Http\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \App\Http\Middleware\VerifyCsrfToken::class,
];

// Images used by blog posts, fetched once from the admin panel's host and kept.
Route::get('/uploads/{path}', [BlogImageController::class, 'show'])
    ->where('path', '.*')
    ->withoutMiddleware($stateless)
    ->name('uploads');

Route::group(['as' => 'frontend.'], function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/contact-us', [HomeController::class, 'ContactUs'])->name('contact-us');
    Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about-us');
    Route::get('/case-studies', [HomeController::class, 'caseStudies'])->name('case-studies');
    Route::get('/our-services', [HomeController::class, 'ourServices'])->name('our-services');
    Route::get('/brick-pointing', [HomeController::class, 'brickPointing'])->name('services.brick-pointing');
    Route::get('/tuckpointing', [HomeController::class, 'tuckpointing'])->name('services.tuckpointing');
    Route::get('/spot-pointing', [HomeController::class, 'spotPointing'])->name('services.spot-pointing');
    Route::get('/brick-grinding', [HomeController::class, 'brickGrinding'])->name('services.brick-grinding');
    Route::get('/brick-repair-replacement', [HomeController::class, 'brickRepair'])->name('services.brick-repair');
    Route::get('/stoop-porch-repair', [HomeController::class, 'stoopPorchRepair'])->name('services.stoop-porch-repair');
    Route::get('/chimney-repair', [HomeController::class, 'chimneyRepair'])->name('services.chimney-repair');
    Route::get('/brick-parapet-restoration', [HomeController::class, 'parapetRestoration'])->name('services.parapet-restoration');
    Route::get('/brick-wall-repair', [HomeController::class, 'brickWallRepair'])->name('services.brick-wall-repair');
    Route::get('/brick-steps-repair', [HomeController::class, 'brickStepsRepair'])->name('services.brick-steps-repair');
    Route::get('/privacy-policy', [HomeController::class, 'PrivacyPolicy'])->name('privacy-policy');
    Route::get('/terms-of-use', [HomeController::class, 'TermsofUse'])->name('terms-of-use');
});
Route::resource('blog', BlogController::class)->parameters(['blog' => 'slug']);
Route::post('/contact-us', [ContactController::class, 'contact'])->name('contact.submit');

// Built on each request from the routes above and the blog table: a page added to
// the `frontend.` group, or a new blog post, is listed without touching anything.
Route::get('sitemap.xml', [SitemapController::class, 'index'])
    ->withoutMiddleware($stateless)
    ->name('sitemap');
