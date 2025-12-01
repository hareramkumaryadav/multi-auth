<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Helper\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     * eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiMTAwNzc0YTJlZGU2ZmUwZGY0OTE5YTVhYTc4ZTU1YWQ4MzgxMWJhZjdiZWQxOTI4ZGQyZThjMDg5ODQwYjZhYTVhMmMzOTc2N2JhY2MzYTUiLCJpYXQiOjE3NjM3NDU0MTYuMjA0ODU1LCJuYmYiOjE3NjM3NDU0MTYuMjA0ODYxLCJleHAiOjE3OTUyODE0MTYuMTc5MzI4LCJzdWIiOiIxIiwic2NvcGVzIjpbXX0.rs3aoFj9cvbCns4DAiQHLWo8o6g2mFgYWtF8oWmlSwZr-wa8IOVYO6rYy9uz4-mUo51AXBjYzV6DBjNOeUWoaZy6wmYJHRiz4jNUoXX90y3xUt8fiZT6ir2jwfyuM9tt7guJcHQHJo-7FBiToLfeDpmW8w-P29AuFQGYf52aq67WYac6G_FwcKJq1n9PNenRtfjzUXCfSDccInBDQMWAd-METK0o8TfIE33aa_TkOU-C9nbk7MY179usWpsOCBw-e_cAD5IVqKZfCI5-cw2JLdIW7Cu0cajsN9XzakU5kUvB6dItz3IH0f4EWHyDpcyqFTfnTEU_GqusmZrNpqfgX6ykzobbUNHtflbaJ4t237gFM0aAYOhcoh_1EQZ4oU_FGHG8C8ZQq6dl4nCMKA7gimGDAeDHCqaT_CyafdhqkWooPaEVCyn6Qp-VVh0E-1YAT0DE8IQlzf5RoD0PjUuvSo_2C_6D6sjsMFfqUIHO6NY6ZCN2vgJpYUOy1Mnwa-wT8hC9RiuyRUURSsN9zvXRlNFgKw0M6VByJw4bMJFLOr9Merdw4Em4br2cRg7PMyTJ2UGuRSfo6sOpK70ub1MbKjlYBVNG-7lZ2q0Xny08P2t4B2lWErezExfIpJSdeacnPZLqtEA_sbTKUty8NpBXrVjmfkfs54g_bg3lMyrNQVs
     */
    public function index()
    {
        //
        try{
        $user=Auth::user();
        if($user->role=='admin'){
            $this->authorize('viewAny',$user);
        $user=User::where('role','user')->get();
        return $this->apiSuccess('all-user',$user,200);
        }
      return $this->apiSuccess('user',$user,200);
        }catch(AuthorizationException $e)
        {
            return $this->apiError('forbidden','',500);
        }
       

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */



public function show(User $user)
{
    
    try {
      if(!$user)
      {
          return $this->apiError('no record.', '', 403);
      }
        $this->authorize('view', $user);

        return $this->apiSuccess('User retrieved', $user, 200);

    } catch (AuthorizationException $e) {
       
        return $this->apiError('This action is unauthorized.', '', 403);
    } catch (NotFoundHttpException $e) {
        return $this->apiError('Something went wrong. Please try again later.', '', 500);
    }
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
         try {
     
        $this->authorize('view', $user);

        return $this->apiSuccess('User retrieved', $user, 200);

    } catch (AuthorizationException $e) {
       
        return $this->apiError('This action is unauthorized.', '', 403);
    } catch (NotFoundHttpException $e) {
        return $this->apiError('Something went wrong. Please try again later.', '', 500);
    }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
        try{

           $validator=Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required|min:8',
            'name'=>'required|min:3'
        ]);
                if($validator->fails()){
                return    $this->apiError($validator->errors(),'',422);
                }
                $validateData=$validator->validated();
                
            $this->authorize('update',$user);
            $user->update($validateData);
            $this->apiSuccess('user updated',$user,200);

        }catch(AuthorizationException $e)
        {
            return $this->apiError('forbidden','',403);
        }
         
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
        try{
          $this->authorize('delete',$user);
            $user->delete();
            return $this->apiSuccess('user deleted','',200);
        }catch(AuthorizationException $e){
            
            return $this->apiError('forbidden','',403);
        }
    }
}