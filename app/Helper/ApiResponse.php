<?php
namespace App\Helper;

trait ApiResponse
{

    protected function apiSuccess($message,$data,$status=200,$token=null)
    {
       $response= [
            'status'=>true,
            'message'=>$message,
            'data'=>$data,
       ];
       if(isset($token)){
        $response['token']=$token;
       }
        return response()->json($response,$status);
    }

     protected function apiError($message,$data,$status=401)
    {
        return response()->json([
            'status'=>false,
            'message'=>$message,
            'data'=>$data,
        ],$status);
    }

}

?>