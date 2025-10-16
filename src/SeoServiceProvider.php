<?php

namespace Devinosh\Seo;


use Illuminate\Support\ServiceProvider;

class SeoServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadTranslationsFrom(__DIR__ . '/Lang/' , 'Seo');
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        $this->loadTranslationsFrom(__DIR__ . '/Lang/' , 'Seo');

        //configs
        $this->mergeConfigFrom(
            __DIR__ . '/config/seo.php' , 'seo'
        );

        $this->publishes([
            __DIR__ . '/config/seo.php' => config_path('seo.php') ,
        ] , 'seo');


        $this->publishes([
            __DIR__ . '/Lang/' => base_path('lang') ,
        ],'seo');

    }
}
