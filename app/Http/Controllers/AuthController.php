<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
   // public function login(Request $request)
  //  {
       // return response()->json([
        //    'message' => 'Login endpoint berhasil'
       // ], 200);
   // }
public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (!$token = auth('api')->attempt($credentials)) {
        return response()->json([
            'message' => 'Email atau password salah'
        ], 401);
    }

    return response()->json([
        'access_token' => $token,
        'user' => auth('api')->user()
    ]);
}
}