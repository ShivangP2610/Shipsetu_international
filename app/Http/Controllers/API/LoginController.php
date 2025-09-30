<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TblUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Helpers\ApiResponse;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // dd('ffghht');
        $request->validate([
            'user_email' => 'required|email',
            'user_password' => 'required'
        ]);

        $user = TblUser::where('user_email', $request->user_email)->first();

        // if (!$user || !Hash::check($request->user_password, $user->user_password)) {
        //     return ApiResponse::error('Invalid email or password', 401);
        // }
        if (!$user || $request->user_password !== $user->user_password) {
            return ApiResponse::error('Invalid email or password', 401);
        }

        // Generate and store token in `user_hash`
        $user->user_hash = Str::random(60);
        $user->save();

        // return ApiResponse::success([
        //     'token' => $user->user_hash,
        //     'user'  => $user
        // ], 'Login successful');

        return ApiResponse::success([
            'success'=>true,
            'token' => $user->user_hash,
            'user' => [
                'user_first_name' => $user->user_first_name,
                'user_last_name' => $user->user_last_name,
                'user_email' => $user->user_email,
                'user_phone' => $user->user_phone,
                'user_profile_img' => $user->user_profile_img,
            ]
        ], 'Login successful');
    }
}
