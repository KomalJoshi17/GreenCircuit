<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->only(['name','email','password','role']);
        $validator = Validator::make($data, [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);
        if ($validator->fails()) {
            return response()->json(['success'=>false,'error'=>$validator->errors()->first()],400);
        }
        $user = User::create([
            'name'=>$data['name'],
            'email'=>strtolower($data['email']),
            'password'=>Hash::make($data['password']),
            'role'=> $data['role'] ?? 'user'
        ]);
        $token = JWTAuth::fromUser($user);
        return response()->json(['success'=>true,'data'=>['user'=>$user,'token'=>$token]] ,201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only(['email','password']);
        $credentials['email'] = strtolower($credentials['email']);

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['success'=>false,'error'=>'Invalid credentials'],401);
        }

        $user = User::where('email', $credentials['email'])->first();
        return response()->json(['success'=>true,'data'=>['token'=>$token,'user'=>$user]]);
    }

    public function me(Request $request)
    {
        $user = auth()->user();
        return response()->json(['success'=>true,'data'=>$user]);
    }
}
