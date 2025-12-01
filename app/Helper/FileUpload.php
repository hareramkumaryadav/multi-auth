<?php


namespace App\Helper;

use App\Model\FileStorage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

trait FileUpload
{

    /**
     * @param Request $request
     * @return $this|false|string
     */
    public static function upload($filerequest,$parameters = null)
    {
        /*
         * Auth check if auth enable
         */
        $userid = auth()->check()?auth()->user()->id:1;

        /*
         * DB Id
         */
        $db_id=0;
        if(isset($parameters['db_id'])){
          $db_id=$parameters['db_id'];
        }
        /*
         * Integrate id
         */
        $integrate="file";
        if(isset($parameters['integrate'])){
            $integrate=$parameters['integrate'];
        }

        //File Extension
        $extension=".jpg";
        if(isset($parameters['extension'])&&($parameters['extension'])){
         $extension=$parameters['extension'];
        }

        //if file base 64 then converted and save
        if(isset($parameters['base64'])&&$parameters['base64']==true){
            //dd(getMimeType($filerequest));
            $image = str_replace('data:image/jpeg;base64,', '', $filerequest);
            $image = str_replace(' ', '+', $image);
            $FileName = strtr($integrate.'_'.$db_id.'_'.time().rand().$extension,[' '=>'-']);
            $FilePath=$integrate."/".$FileName;
            Storage::disk('public')->put($FilePath, base64_decode($image));
        }else{
           $FileName=strtr(time()."-".$filerequest->getClientOriginalName(),[' '=>'-']);
           $extension=$filerequest->extension();
           $FilePath=$integrate."/".$FileName;
           Storage::disk('public')->put($FilePath,$filerequest->get());
        }

        /*
         * File Storage Entry
         */
        $data = [
            'integrate_id' => 'HKY',
            'storage' => 'local',
            'file_name' => $FileName,
            'extension' => $extension,
            'file_size' => null,
            'file_path' => $FilePath,
            'base64' => null,
            'cloud_id' => null,
            'user_id' => $userid,
        ];
        $filestorage = FileStorage::create($data);
        if ($filestorage) {
            return [
                'file_id'=>$filestorage->id,
                'file_name'=>$FileName,
                'file_extension'=>$extension
            ];
        }
        return 0;
    }

    public static function file_store($file,$disk='s3',$folder='',$base64=false,$compress=false,$compress_width=1024,$compress_quality=90)
    {
        try{
            if($file) {
                //root folder
                $root = Str::slug(DB::table('website_details')->first()->company_name ?? env('AWS_ROOT'));
                //get file extension
                $extension = $file->getClientOriginalExtension();
                //get file size
                $file_size = $file->getSize();
                //get file original name
                $file_orignal_name = Str::slug(str_replace('.' . $extension, '', $file->getClientOriginalName()));
                $file_orignal_name = Str::random(5) . "-" . time() . "-" . $file_orignal_name . "." . ($extension??'jpeg');

                $fileName = $root ? $root . "/" : '';
                $fileName .= $folder ? $folder . '/' : '';
                $fileName .= $file_orignal_name;

                //file upload
                $fileUpload=fopen($file, 'r+');
                //compress image
                if($compress){
                    // Create an Intervention Image instance
                    $img = Image::make($file->getRealPath())->orientate();
                    // Resize the image (Example: width 800px, height auto to maintain aspect ratio)
                    $img->resize($compress_width, null, function ($constraint) {
                        $constraint->aspectRatio(); // Maintain aspect ratio
                        $constraint->upsize(); // Prevent upsizing
                    });
                    // Compress the image to 80% quality
                    $fileUpload=$img->encode('jpeg', $compress_quality??90);
                }
                switch ($disk) {
                    case 's3':
                        $path = Storage::disk($disk)->put($fileName, $fileUpload, env('AWS_BUCKET'));
                        $pathurl = Storage::disk($disk)->url($fileName);
                        break;
                    case 'r2':
                        $path = Storage::disk($disk)->put($fileName, $fileUpload, env('CLOUDFLARE_R2_BUCKET'));
                        $pathurl = Storage::disk($disk)->url($fileName);
                        break;
                    case 'public':
                        $path = Storage::disk($disk)->put($fileName, $fileUpload);
                        $pathurl = Storage::disk($disk)->url($fileName);
                        break;
                    default:
                        $path = Storage::disk($disk)->put($fileName, $fileUpload);
                        $pathurl = $fileName;
                        break;
                }
                //INSERT STORAGE
                $insert = DB::table('file_storages')->insertGetId([
                    'storage' => $disk,
                    'file_name' => $file_orignal_name,
                    'extension' => $extension,
                    'file_size' => $file_size,
                    'file_path' => $pathurl,
                    'user_id' => auth()->user()->id ?? '0',
                    'created_at' => Carbon::now()
                ]);
                return $insert;
            }
        }catch (\Exception $e){
            //dd($e);
            return 0;
        }
        return 0;
    }

    public static function file_delete($file_ids)
    {
        try{
            $file_ids=explode(",",$file_ids);
            if(isset($file_ids)&&count($file_ids)>0){
                $storage=DB::table('file_storage')->whereIn('id',$file_ids)->get();
                foreach ($storage as $data){
                    DB::table('file_storage')->delete($data->id);
                    if($data->storage=='s3'){
                        $path = parse_url($data->file_path);
                        $dlt=Storage::disk('s3')->delete(isset($path['path'])?$path['path']:'');
                        if($dlt)
                            return true;
                    }else{
                        $dlt=Storage::disk('public')->delete($data->file_path);
                        if($dlt)
                            return true;
                    }
                }
            }
        }catch (\Exception $e){}
        return false;
    }
}
