<?php
namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:users,email',
            'phone'=>'nullable|string|max:30|unique:users,phone',
            'password'=>['required','confirmed',Password::min(8)],
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'buyer';
        $user = User::create($data);
        return response()->json(['user'=>new UserResource($user),'token'=>$user->createToken('api-token')->plainTextToken],201);
    }

    public function login(Request $request)
    {
        $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
        $user=User::where('email',$data['email'])->first();
        if (!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Invalid credentials.'],401);
        return response()->json(['user'=>new UserResource($user),'token'=>$user->createToken('api-token')->plainTextToken]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message'=>'Logged out successfully.']);
    }

    public function me(Request $request) { return new UserResource($request->user()); }
}
