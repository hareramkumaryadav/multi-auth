<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Helper\FileUpload;
use App\Helper\Constant;
class ProcessProfileUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels,FileUpload;

    /**
     * Create a new job instance.
     */
    private User $user;
    private  $file_path;
    public function __construct($user, $image)
    {
        $this->user = $user;
        $this->file_path = $this->file_store($image,Constant::PUBLIC_DISK,'avatars');
    }
   
    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->user->profile->avatar()->updateOrCreate(
             ['profile_id'=>$this->user->profile->id],
             ['image_path'=>$this->file_path,'is_active'=>true]
        );
    }
}
