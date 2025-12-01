<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Helper\ApiResponse;
use Illuminate\Support\Facades\Validator;
use App\Events\SendWelcomeEmail;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
class AuthController extends Controller
{
    use ApiResponse;
    //
    public function login(Request $request)
    {

        try{
        // auth check
        if(Auth::check()){
          return  $this->apiSuccess('Already login user');
          
        }

            // validate user
        $validator=Validator::make($request->all(),[
                'email'=>'required|email',
                'password'=>'required|min:8'
                ]);
                if($validator->fails()){
                return  $this->apiError($validator->errors(),'',422);
                }
                $validateData=$validator->validated();

            // cehck credential
                if(!Auth::attempt($validateData)){
                 return   $this->apiError('Invalide credential!','',401);
                }
                $user=Auth::user();
                // create token 
                $token=$user->createToken('api-token')->accessToken;
            return    $this->apiSuccess('User successfuly logined',$user,200,$token);  
        }catch(AuthorizationException $e){
            return $this->apiError('Something went wrong ,please try again!','',500);
        }catch(ThrottleRequestsException $e){
            return $this->apiError('Too many login attempts. Please try again in a few minutes.','',429);
        }
    }
    public function register(Request $request)
    {
        try{

          $validator=Validator::make($request->all(),[
            'email'=>'required|email|unique:users,email,except,id',
            'password'=>'required|min:8',
            'name'=>'required|min:3'
        ]);
                if($validator->fails()){
                return    $this->apiError($validator->errors(),'',422);
                }
                $validateData=$validator->validated();

       $user= User::create($validateData);
        
       if($user){
          event(new SendWelcomeEmail($user));
       return  $this->apiSuccess('User register successful!',$user,201);
        // fire event to send welcome email
      
       }

        }catch(AuthorizationException $e){
         return    $this->apiError('Something went wrong ,please try again!','',500);
        }
        
    }
    
}
