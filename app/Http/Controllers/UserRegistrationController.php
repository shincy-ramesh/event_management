<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator as FacadesValidator;

class UserRegistrationController extends Controller
{
    public function register(Request $request)
    {
        $data=$request->all();
        $validator =  FacadesValidator::make($data,[
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required',
            // 'password_confirmation' => 'required|password_match:password'
        ]);


        if ($validator->fails()) {

            return response()->json($validator->errors(), 422);
        }

        $add_user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

        ]);

        if ($add_user) {

            $msg = "User Created sucessfully";
            // return response(true, $msg, $add_user);
            return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'data' => $add_user
        ], 200);
        } else {
            $msg = "Error";
            $add_user=[];
            return response(false, $msg,$add_user);
        }
    }


    public function login(Request $request)
    {
        $data=$request->all();
        $validator =  FacadesValidator::make($data,[
            'email' => 'required|exists:users,email',
            'password' => 'required',
        ]);

        
         if ($validator->fails()) {

            return response()->json($validator->errors(), 422);
        }
         $user = User::where('email',$request->email)->first();
         if (Auth::attempt([
                'email' => $request->email, 
                'password' => $request->password
            ])) { 
            
         $user_det = Auth::user();

        // Generate the token

            $user_token = $user->createToken('auth-token')->plainTextToken;
            $user[] = Auth::user();
            $user['UserToken'] = $user_token;
        
            $msg = "Logged sucessfully";
            return response()->json([
            'success' => true,
            'message' => 'User logged successfully.',
            'data' => $user,
        ], 200);
        } else {
            $msg = "Invalid Username/Password";
            return response()->json([
            'success' => false,
            'message' => $msg,
            'data' => $user,
        ], 200);
        }
    }
}
