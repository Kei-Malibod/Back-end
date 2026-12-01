<?php
namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function index(Request $request) { return ReviewResource::collection(Review::with(['product','user'])->when($request->product_id,fn($q,$id)=>$q->where('product_id',$id))->latest()->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['product_id'=>'required|exists:products,id','order_item_id'=>'required|exists:order_items,id','rating'=>'required|integer|between:1,5','comment'=>'nullable|string','image_url'=>'nullable|string|max:255']); $data['user_id']=$request->user()->id; $record=Review::create($data); return (new ReviewResource($record->load('product')))->response()->setStatusCode(201); }
    public function show(Review $review) { return new ReviewResource($review->load(['product','user'])); }
    public function update(Request $request, Review $review) { abort_unless($request->user()->id === $review->user_id || $request->user()->role === 'admin', 403); $data=$request->validate(['rating'=>'sometimes|integer|between:1,5','comment'=>'nullable|string','image_url'=>'nullable|string|max:255','is_visible'=>'sometimes|boolean']); $review->update($data); return new ReviewResource($review->refresh()); }
    public function destroy(Request $request, Review $review) { abort_unless($request->user()->id === $review->user_id || $request->user()->role === 'admin', 403); $review->delete(); return response()->noContent(); }
}
