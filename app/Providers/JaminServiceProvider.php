<?php

namespace App\Providers;

use App\Models\AllergeenModel;
use App\Models\LeverancierModel;
use App\Models\MagazijnModel;
use Illuminate\Support\ServiceProvider;

class JaminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AllergeenModel::class, function () {
            return new AllergeenModel();
        });

        $this->app->singleton(AllergeenProvider::class, function ($app) {
            return new AllergeenProvider($app->make(AllergeenModel::class));
        });

        $this->app->singleton(LeverancierModel::class, function () {
            return new LeverancierModel();
        });

        $this->app->singleton(LeverancierProvider::class, function ($app) {
            return new LeverancierProvider($app->make(LeverancierModel::class));
        });

        $this->app->singleton(MagazijnModel::class, function () {
            return new MagazijnModel();
        });

        $this->app->singleton(MagazijnProvider::class, function ($app) {
            return new MagazijnProvider($app->make(MagazijnModel::class));
        });

        $this->app->singleton(ProfileProvider::class, function () {
            return new ProfileProvider();
        });
    }
}
