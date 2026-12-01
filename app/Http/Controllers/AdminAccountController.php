<?php
namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminAccountController extends Controller
{
    public function index(Request $request) { abort_unless($request->user()->role === 'admin', 403); return UserResource::collection(User::latest()->paginate(25)); }
    public function update(Request $request, User $user)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate(['name'=>'sometimes|string|max:255','email'=>['sometimes','email',Rule::unique('users','email')->ignore($user->id)],'phone'=>['nullable','string',Rule::unique('users','phone')->ignore($user->id)],'role'=>'sometimes|in:buyer,admin','password'=>['nullable',Password::min(8)]]);
        if (isset($data['password']) && $data['password']) $data['password'] = Hash::make($data['password']); else unset($data['password']);
        $user->update($data);
        return new UserResource($user->refresh());
    }
    public function destroy(Request $request, User $user) { abort_unless($request->user()->role === 'admin' && $user->id !== $request->user()->id, 403); $user->delete(); return response()->noContent(); }
}
