<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\UserLoggedIn;
use App\Events\PhotoUploaded;
use App\Listeners\SendWelcomeNotification;
use App\Listeners\LogPhotoUpload;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Event::listen(UserLoggedIn::class, SendWelcomeNotification::class);
        Event::listen(PhotoUploaded::class, LogPhotoUpload::class);
    }
}