<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Model\FileStorage;
/*
 * Get File Path
 */
if (!function_exists('FileUrl')) {
    function FileUrl($file_id)
    {
        $file_url=asset('assets/images/no-file.png');
        $storage=DB::table('file_storages')->where('id',$file_id)->latest()->first();
      
        if($storage){
            switch ($storage->storage){
                case 's3':
                    $file_url=$storage->file_path;
                break;
                case 'r2':
                    $file_url=$storage->file_path;
                    break;
               case 'public':
                    $file_url=$storage->file_path;
                    break;
                default:
                    $filepath=Storage::disk('local')->url($storage->file_path);
                    
                    if(!file_exists(base_path($filepath))){
                        $file_url=asset('assets/images/no-file.png');
                    }else{
                        $file_url=url($filepath);
                    }
                break;
            }
        }
       
        return $file_url;
    }
}

/*
 * Get Date format
 */

if (!function_exists('nowdate')) {
    function nowdate($date, $format)
    {
        if (!$format) {
            $format = "Y-m-d";
        }
        $date=str_replace('/','-',$date);
        $date=str_replace('.','-',$date);
        return \Carbon\Carbon::createFromDate($date)->format($format);
    }
}
?>