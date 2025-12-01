<?php

namespace App\Listeners;

use App\Events\SendWelcomeEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendNewUser;
use App\Models\User;
class SendMailUser implements ShouldQueue
{
    /**
     * Create the event listener.
     */

    public function __construct()
    {
        
    }

    /**
     * Handle the event.
     */
    public function handle(SendWelcomeEmail $event): void
    {
        Mail::to($event->user->email)->queue(new SendNewUser($event->user));
    }
}
