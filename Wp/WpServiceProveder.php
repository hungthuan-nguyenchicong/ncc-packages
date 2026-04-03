<?php
namespace Ncc\Wp;

use Illuminate\Support\ServiceProvider;

class WpServiceProveder extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/wpRoutes.php');
    }
}