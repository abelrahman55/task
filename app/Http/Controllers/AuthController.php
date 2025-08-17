<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignUpRequest;
use App\Service\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function sign_up(SignUpRequest $request){
        $sign=AuthService::SignUp($request->validated());
        return $sign;
    }
    public function login(LoginRequest $request){
        $login=AuthService::Login($request->validated());
        return $login;
    }
}
