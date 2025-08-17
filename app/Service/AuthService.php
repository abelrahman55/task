<?php

namespace App\Service;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use stdClass;

class AuthService{
    static function SignUp($data){
        $lang=Lang();
        $data['password']=bcrypt($data['password']);
        $sign=User::create($data);
        if($sign){
            return res_data('',$lang=='ar'?'تم التسجيل بنجاح':'Success To Regist',200);
        }
        return res_data('',$lang== 'ar'?'فشل التسجيل':'Faild To Login',400);
    }
    static function Login($data)
    {
        $lang = request()->header('lang','ar');

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return res_data(new stdClass(), $lang == 'ar' ? 'البيانات خاطئة' : 'Invalid credentials', 401);
        }

        // Create Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;

        $responseData = [
            'token' => $token,
            'user'  => $user,
        ];

        return res_data($responseData, $lang == 'ar' ? 'تم تسجيل الدخول بنجاح' : 'Login successful', 200);
    }

}
