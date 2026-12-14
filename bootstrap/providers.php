<?php

use App\Providers\AppServiceProvider;
use SocialiteProviders\Manager\ServiceProvider;
use Uspdev\SenhaunicaSocialite\SenhaunicaServiceProvider;

return [
    AppServiceProvider::class,
    ServiceProvider::class,
    SenhaunicaServiceProvider::class,
];
