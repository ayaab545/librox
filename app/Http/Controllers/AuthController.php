<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
public function register(Request $request)
{
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        'mobile_number' => 'required|string|max:20', 
        'identity_image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
    ]);

    $data = $request->except('password', 'identity_image'); 

    
    if ($request->hasFile('identity_image')) {
        $path = $request->file('identity_image')->store('identities', 'public');
        $data['identity_image'] = $path; 
    }

    
    $data['password'] = Hash::make($request->password);

    $user = User::create($data);

    return response()->json([
        'message' => 'User created successfully',
        'user' => $user
    ], 201);
}


public function login(Request $request)
{
    //dd($request->all());
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }

    $user = Auth::user();

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login success',
        'user' => $user,
        'token' => $token
    ]);
}
    // LOGOUT
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out'
        ]);
    }

public function profile(Request $request)
{
    $user = $request->user(); 

    // نصيحة: إذا كنتِ تريدين رابطاً كاملاً للصورة بدلاً من مجرد المسار:
   // if ($user->identity_image) {
     //   $user->identity_image_url = asset('storage/' . $user->identity_image);
    //}

    return response()->json([
        'status' => 'success',
        'data' => $user
    ]);
}}