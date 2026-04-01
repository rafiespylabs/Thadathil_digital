<?php
namespace App\Providers;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Tbl_services;
use App\Models\PageSeo;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        View::composer(['*'], function ($view) {
            $services = Tbl_services::all();
            $routeName = request()->path();
            ;
            $seo = PageSeo::where('page_name', $routeName)->first();
            $view->with('services', $services)->with('seo', $seo);
        });
    }
}
