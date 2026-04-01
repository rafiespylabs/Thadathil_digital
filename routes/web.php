<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\StudioServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::middleware(['seo-redirect'])->group(function () {
    Route::get('/about-us', [FrontendController::class, 'about'])->name('frontend.about'); 
    Route::get('/portfolio', [FrontendController::class, 'portfolio'])->name('frontend.portfolio');

});
Route::get('/digital-services', [FrontendController::class, 'services'])->name('frontend.services');
Route::get('/digital-service-details/{slug}', [FrontendController::class, 'serviceDetails'])->name('frontend.service-details');
Route::get('/blogs', [FrontendController::class, 'blogs'])->name('frontend.blogs');
Route::get('/blog-details/{slug}', [FrontendController::class, 'blogDetails'])->name('frontend.blog-details');
Route::get('/contact-us', [FrontendController::class, 'contactus'])->name('frontend.contactus');
Route::get('/studio-service-kochi', [FrontendController::class, 'studioServiceKochi'])->name('frontend.studio-service-kochi');
Route::get('/terms_conditions', [FrontendController::class, 'terms_conditions'])->name('frontend.terms_conditions');
Route::get('/privacy-policy', [FrontendController::class, 'privacy_policy'])->name('frontend.privacy_policy');  
Route::get('/sitemap', [FrontendController::class, 'sitemap'])->name('frontend.sitemap');  
Route::post('/send-enquiry', [FrontendController::class, 'sendEqnuiry'])->name('frontend.sendEqnuiry');
Route::post('/studio-enquiry', [FrontendController::class, 'studioEnquiry'])->name('frontend.studioEnquiry');
Route::get('/dashboard', function () {
    return view('dashboard');
})->prefix('admin')->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/data', [ServiceController::class, 'data'])->name('services.data');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::delete('/services/image/{id}', [ServiceController::class, 'deleteImage'])->name('services.deleteImage');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/data', [CategoryController::class, 'data'])->name('categories.data');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/portfolios', [PortfolioController::class, 'index'])->name('portfolios.index');
    Route::get('/portfolios/data', [PortfolioController::class, 'data'])->name('portfolios.data');
    Route::post('/portfolios', [PortfolioController::class, 'store'])->name('portfolios.store');
    Route::get('/portfolios/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('portfolios.edit');
    Route::put('/portfolios/{portfolio}', [PortfolioController::class, 'update'])->name('portfolios.update');
    Route::delete('/portfolios/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolios.destroy');

    Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
    Route::get('/seo/data', [SeoController::class, 'data'])->name('seo.data');
    Route::post('/seo', [SeoController::class, 'store'])->name('seo.store');
    Route::get('/seo/{seo}/edit', [SeoController::class, 'edit'])->name('seo.edit');
    Route::put('/seo/{seo}', [SeoController::class, 'update'])->name('seo.update'); 
    Route::delete('/seo/{seo}', [SeoController::class, 'destroy'])->name('seo.destroy');    

    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/data', [BlogController::class, 'data'])->name('blogs.data');
    Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');  

    Route::get('/redirects', [RedirectController::class, 'index'])->name('redirects.index');
    Route::get('/redirects/data', [RedirectController::class, 'data'])->name('redirects.data');
    Route::post('/redirects', [RedirectController::class, 'store'])->name('redirects.store');
    Route::get('/redirects/{redirect}/edit', [RedirectController::class, 'edit'])->name('redirects.edit');
    Route::put('/redirects/{redirect}', [RedirectController::class, 'update'])->name('redirects.update');
    Route::delete('/redirects/{redirect}', [RedirectController::class, 'destroy'])->name('redirects.destroy');

    Route::get('/studio-services', [StudioServiceController::class, 'index'])->name('studio_services.index');
    Route::get('/studio-services/data', [StudioServiceController::class, 'data'])->name('studio_services.data');
    Route::post('/studio-services', [StudioServiceController::class, 'store'])->name('studio_services.store');
    Route::get('/studio-services/{studio_service}/edit', [StudioServiceController::class, 'edit'])->name('studio_services.edit');
    Route::put('/studio-services/{studio_service}', [StudioServiceController::class, 'update'])->name('studio_services.update');
    Route::delete('/studio-services/{studio_service}', [StudioServiceController::class, 'destroy'])->name('studio_services.destroy');
});

require __DIR__.'/auth.php';
