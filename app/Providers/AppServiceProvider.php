<?php

namespace App\Providers;


use App\Importantlink;
use App\Language;
use App\Observers\UserObserver;
use App\UsefulLink;
use App\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use App\Participate;
class AppServiceProvider extends ServiceProvider
{

    public function register()
    {

    }


    public function boot()
    {
        // custom
        View::composer('*', function ($view) {
            $view->with('participate', Participate::latest()->first());
        });
        // custom
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        if (get_static_option('site_force_ssl_redirection') === 'on') {
            URL::forceScheme('https');
        }
        //observe
        User::observe(UserObserver::class);

    }
}
