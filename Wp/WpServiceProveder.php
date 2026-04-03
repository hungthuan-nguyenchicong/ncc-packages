<?php
namespace Ncc\Wp;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class WpServiceProveder extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/wpRoutes.php');
        $this->loadViewsFrom(__DIR__ . '/views', 'wp-view');
        Blade::anonymousComponentPath(__DIR__.'/components', 'wp-comp');
    }
}