<?php

namespace App\Listeners;

use App\Events\SendWelcomeEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendAllUser;
use App\Models\User;
class SendMailUsers implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    
    public function __construct()
    {
        //
        
    }

    /**
     * Handle the event.
     */
    public function handle(SendWelcomeEmail $event): void
    {
        //
        $allUsers=User::whereNotIn('id',[$event->user->id])->get();
       
            $allUsers->chunk(50, function($usersChunk) use ($event){
                foreach($usersChunk as $user){
                    Mail::to($user->email)->queue(new SendAllUser($event->user,$user));   
                }
            }   );
          
       
}
}
