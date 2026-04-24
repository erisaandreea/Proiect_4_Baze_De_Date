<?php

namespace App\Listeners;

use App\Events\UserLoggedIn;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendWelcomeNotification
{
    public function handle(UserLoggedIn $event): void
    {
        Mail::to($event->user->email)->send(new WelcomeMail($event->user->email));
        Log::info('Email trimis catre: ' . $event->user->email);
        session(['logged_in_at' => now()->format('H:i:s')]);
    }
}