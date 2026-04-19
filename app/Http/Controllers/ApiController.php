<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{

public function login(Request $request)
{
    // ✅ Validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ], [
        'email.required' => 'Email zaroori hai bhai',
        'email.email' => 'Sahi email daalo',
        'password.required' => 'Password bhi daal bhai'
    ]);

    // ✅ User check
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials'
        ], 401); // 🔥 status code add kiya
    }

    // ✅ Token create
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'Login successful', // 🔥 message add kiya
        'token' => $token,
        'data' => $user   // 🔥 optional (interview me acha lagta hai)
    ], 200);
}
    public function index()
    {
        return User::all();
    }

    // public function store(Request $request)
    // {
    //     return User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password)
    //     ]);
    // }

public function store(Request $request)
{
   $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ], [
        'name.required' => 'Naam daal bhai',
        'email.required' => 'Email zaroori hai',
        'email.email' => 'Valid email daal',
        'password.required' => 'Password daal',
        'password.min' => 'Password 6 char ka hona chahiye'
    ]);

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password)
    ]);

    return response()->json([
        'status' => true,
        'message' => 'User Created',
        'data' => $user
    ]);
}


    public function update(Request $request, $id)
    {

    $request->validate([
        'name' => 'sometimes|min:3',
        'email' => 'sometimes|email'
    ]);

    $user = \App\Models\User::find($id);
    $user->update($request->all());

    return response()->json([
        'status' => true,
        'message' => 'Updated'
    ]);
        // $user = User::find($id);
        // $user->update($request->all());
        // return response()->json(['message' => 'Updated']);
    }

    public function destroy($id)
    {
        User::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }


    public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'status' => true,
        'message' => 'Logout successful'
    ]);
}
}