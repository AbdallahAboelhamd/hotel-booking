<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $credintional = $request->validate([
            "name" => "required",
            "email" => "required|unique:users,email",
            "password" => "required|min:8|confirmed",
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        $token = $user->createToken("myToken")->plainTextToken;

        return response()->json([
            "Status" => true,
            "Message" => "User Created Successfully",
            "Data" => $user,
            "access_token" => $token,
            "token_type" => "Bearer"
        ], 201);
    }
    public function login(Request $request)
    {
        $request->validate([
            "email" => "required",
            "password" => "required"
        ]);
        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                "Status" => false,
                "Message" => "Email or Password does not match"
            ], 401);
        }else{
            $token = $user->createToken("myToken")->plainTextToken;

        return response()->json([
            "Status" => true,
            "Message" => "Logged in successfully",
            "access_token" => $token,
            "token_type" => "Bearer"
        ], 200);
        }
    }
}
