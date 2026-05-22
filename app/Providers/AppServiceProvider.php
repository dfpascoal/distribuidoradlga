<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Product; // Importa o seu Model de produtos
use App\Observers\ProdutoObserver; // Importa o seu Observer de produtos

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
        // Aqui dizemos ao Laravel: "Vigie o Model Product usando as regras do ProdutoObserver"
        Product::observe(ProdutoObserver::class);
    }
}