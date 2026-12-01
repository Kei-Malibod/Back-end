<?php
namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request) { abort_unless($request->user()->role==='admin',403); return UserResource::collection(User::paginate(20)); }
    public function store(Request $request) { abort_unless($request->user()->role==='admin',403); $data=$request->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','password'=>'required|string|min:8','phone'=>'nullable|string|unique:users,phone','role'=>'sometimes|in:buyer,seller,admin']); $data['password']=Hash::make($data['password']); return new UserResource(User::create($data)); }
    public function show(Request $request, User $user) { abort_unless($request->user()->id===$user->id || $request->user()->role==='admin',403); return new UserResource($user); }
    public function update(Request $request, User $user) { abort_unless($request->user()->id===$user->id || $request->user()->role==='admin',403); $data=$request->validate(['name'=>'sometimes|string|max:255','email'=>['sometimes','email',Rule::unique('users','email')->ignore($user->id)],'phone'=>['nullable','string',Rule::unique('users','phone')->ignore($user->id)],'password'=>'sometimes|string|min:8']); if(isset($data['password']))$data['password']=Hash::make($data['password']); $user->update($data); return new UserResource($user->refresh()); }
    public function destroy(Request $request, User $user) { abort_unless($request->user()->id===$user->id || $request->user()->role==='admin',403); $user->delete(); return response()->noContent(); }
}
