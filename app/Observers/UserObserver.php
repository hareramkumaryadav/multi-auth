<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
        
    }
     public function creating(User $user): void
    {
        if ($user->password) {
        $pw = $user->password;

        if (! Str::startsWith($pw, ['$2y$', '$2a$', '$2b$', '$argon2i$', '$argon2id$'])) {
            $user->password = Hash::make($pw);
        }
        
    }
      
    }
    /**
     * Handle the User "updated" event.
     */
    public function updating(User $user): void
    {
        if ($user->isDirty('password') && $user->password) {
        $pw = $user->password;

        
        if (! Str::startsWith($pw, ['$2y$', '$2a$', '$2b$', '$argon2i$', '$argon2id$'])) {
            $user->password = Hash::make($pw);
        }
    }

   
      
    }

     public function updated(User $user): void
    {
        //
       
           
           }


    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
