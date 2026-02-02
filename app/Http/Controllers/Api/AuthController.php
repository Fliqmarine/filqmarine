<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function doLogin(LoginRequest $request)
    {
        $data = $request->validated();

        if(!Auth::attempt($data)){
            return $this->sendError('Your credentials was not correct!',401);
        }

        if(!auth()->user()->hasRole('Client')){
            return $this->sendError('Unable to login, Please try again later',401);
        }

        $user = User::find(auth()->id());
        $user->api_token = Str::random(100);
        $user->device_token = $request->get('device_token');
        $user->save();

        return $this->sendResponse($user,'Logged in');
    }


    public function userInfo(Request $request)
    {
        return $this->sendResponse(new UserResource(auth()->user()),'Logged in');
    }
}
