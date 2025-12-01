<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Helper\ApiResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Access\AuthorizationException;
use App\Helper\FileUpload;
use App\Helper\Constant;
use App\Jobs\ProcessProfileUpload;
class ProfileController extends Controller
{
    //
    use ApiResponse, FileUpload;

     /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    try {
        // authorize (change to Profile::class if you meant profile creation)
        $this->authorize('create', User::class);

        // validate
        $validator = Validator::make($request->all(), [
            'age'   => 'required|integer|min:0',
            'gender'=> 'required|string' // consider renaming to 'gender'
        ]);

        if ($validator->fails()) {
            return $this->apiError($validator->errors(), '', 422);
        }

        $validated = $validator->validated();

        $user = auth()->user()->load('profile');

        // prevent creating duplicate profile
        if ($user->profile()->exists()) {
            return $this->apiError(['profile' => ['Profile already exists']], '', 409);
        }

        $profile = $user->profile()->create([
            'age'    => $validated['age'],
            'gendar' => $validated['gendar'],
        ]);

        return $this->apiSuccess('Profile created successfully', $profile, 201);
    } catch (AuthorizationException $e) {
        return response()->json(['message' => 'Something went wrong'], 500);
    }
}

    public function show(User $user)
    {
        try{
            $this->authorize('view',$user);
        $user=$user->load('profile');
        if(!$user->profile()->exists()){
            return $this->apiError('Profile not found','',404);
        }
        
        return $this->apiSuccess('Profile found',$user,200);
        }catch(AuthorizationException $e){
            return $this->apiError('forbidden','',403);
        }
    }

    public function edit(User $user)
    {
        try{
        $this->authorize('view',$user);
        $user=$user->load('profile');
        if(!$user->profile()->exists()){
            return $this->apiError('Profile not found','',404);
        }

        return $this->apiSuccess('Profile found',$user,200);
        }catch(AuthorizationException $e){
            return $this->apiError('forbidden','',403);
        }
    }

    public function update(Request $request, User $user)
    {
        try{

            $this->authorize('update', $user);
            $validator=Validator::make($request->all(),[
                'age'=>'sometimes|integer',
                'gender'=>'sometimes|string',
                'image_path'=>'sometimes|image|max:2048',
            ]);
                if($validator->fails()){
                return    $this->apiError($validator->errors(),'',422);
                }

                $validateData=$validator->validated();
                $validateData=array_filter($validateData,function($key){
                   return $key !== 'image_path';
                    }, ARRAY_FILTER_USE_KEY);
                $user=$user->load('profile');
                if(!$user->profile){
                    return $this->apiError('Profile not found','',404);
                }
               $user->profile()->update($validateData);
                if($request->hasFile('image_path')){
                 //upload avatar
                 ProcessProfileUpload::dispatch($user,$request->file('image_path'));
                }
               $user->refresh();

            return   $this->apiSuccess('Profile updated successfully',$user,200);  
        }catch(AuthorizationException $e){
        return response()->json(['message'=>$e]);
        }
    }

    public function destroy(User $user)
    {
        try{
        $this->authorize('delete', User::class);
        $user=$user->load('profile');
        if(!$user->profile){
            return $this->apiError('Profile not found','',404);
        }
        $user->profile()->delete();
        return $this->apiSuccess('Profile deleted successfully','',200);
        }catch(AuthorizationException $e){
            return response()->json(['message'=>$e]);
        }
    }

    public function index()
    {
        try{
        $this->authorize('viewAny', User::class);
        $profiles=User::with('profile')->get()->map(function($user){
           if(is_null($user->profile)){
            unset($user->profile);
           }
           return $user;
        });
        return $this->apiSuccess('Profiles retrieved successfully',$profiles,200);
        }catch(AuthorizationException $e){
            return response()->json(['message'=>$e]);
        }
    }


}