<?php

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (str_contains(request()->getHost(), 'onrender.com')) {
            URL::forceScheme('https');
        }
    }
}

return [
    AppServiceProvider::class,
];
