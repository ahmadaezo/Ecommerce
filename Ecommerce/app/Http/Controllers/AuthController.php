<?php

namespace App\Http\Controllers;

use App\Models\User;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use function Laravel\Prompts\password;

class AuthController extends Controller
{
    public function register(Request $request){
        $fields =$request->validate([
            'email'=>'required|string|unique:users,email',
            'password'=>'required|string|confirmed'
        ]);

        $user =User::create([
            'email'=>$fields['email'],
            'password' => bcrypt($fields['password']),
        ]);

        $user->generateCode();

        $token=$user->createToken('myapp-token')->plainTextToken;

       $response=[
            'user'=>$user,
            'token'=>$token
        ];
        return response($response,201);
    }
    public function login(Request $request){
        $fields=$request->validate([
            'email'=>'string',
            'password'=>'string'
        ]);
        //check email
        $user=User::where('email',$fields['email'])->first();
        $token=$user->createToken('myapp-token')->plainTextToken;


        //check password
        if(!$user || !Hash::check($fields['password'],$user->password)){

                return response([
                    "massage"=>"not found",
                ],404);
        }
        $response=[
            'user'=>$user
            ,'token'=>$token
        ];
        return response($response,201);
    }


    public function logout(){
        auth()->user()->tokens()->delete();
        return response([
            "massage"=>"log out",

        ],201);
    }
}
