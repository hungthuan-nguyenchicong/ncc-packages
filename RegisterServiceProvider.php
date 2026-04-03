<?php
namespace Ncc;

use Illuminate\Support\AggregateServiceProvider;

class RegisterServiceProvider extends AggregateServiceProvider
{
    protected $providers = [
        Wp\WpServiceProveder::class,
    ];
}