<?php
namespace App\Http\Controllers;

use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    public function index(Request $request) { return AddressResource::collection(Address::where('user_id',$request->user()->id)->latest()->get()); }
    public function store(Request $request) {
        $data=$request->validate(['recipient_name'=>'required|string|max:255','phone'=>'required|string|max:255','address_line'=>'required|string|max:255','barangay'=>'nullable|string|max:255','city'=>'required|string|max:255','province'=>'required|string|max:255','postal_code'=>'required|string|max:20','label'=>'sometimes|string|max:255','is_default'=>'sometimes|boolean']);
        $data['user_id']=$request->user()->id;
        if (!empty($data['is_default'])) Address::where('user_id',$request->user()->id)->update(['is_default'=>false]);
        $record=Address::create($data);
        return (new AddressResource($record))->response()->setStatusCode(201);
    }
    public function show(Request $request, Address $address) { abort_unless($address->user_id === $request->user()->id,403); return new AddressResource($address); }
    public function update(Request $request, Address $address) { abort_unless($address->user_id === $request->user()->id,403); $data=$request->validate(['recipient_name'=>'sometimes|string|max:255','phone'=>'sometimes|string|max:255','address_line'=>'sometimes|string|max:255','barangay'=>'nullable|string|max:255','city'=>'sometimes|string|max:255','province'=>'sometimes|string|max:255','postal_code'=>'sometimes|string|max:20','label'=>'sometimes|string|max:255','is_default'=>'sometimes|boolean']); if (!empty($data['is_default'])) Address::where('user_id',$request->user()->id)->update(['is_default'=>false]); $address->update($data); return new AddressResource($address->refresh()); }
    public function destroy(Request $request, Address $address) { abort_unless($address->user_id === $request->user()->id,403); $address->delete(); return response()->noContent(); }
}
