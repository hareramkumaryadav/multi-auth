<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\SendAuto;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
class SendEmailReminder  extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send automated email to all users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       User::chunk(3, function($users){
        foreach($users as $user){
            Mail::to($user->email)->queue(new SendAuto($user));
        }
       });
       return 0;
    }  
}
