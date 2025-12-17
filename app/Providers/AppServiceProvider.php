<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <--- 1. Tambahkan baris ini

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::useBootstrap(); // <--- 2. Tambahkan baris ini
        // (Ini akan mengubah tampilan pagination menjadi lebih simple dan rapi)
    }
}