<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ProductResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'shop_id'=>$this->shop_id,'category_id'=>$this->category_id,'slug'=>$this->slug,'brand'=>$this->brand,'status'=>$this->status,'rating'=>$this->rating,'sold_count'=>$this->sold_count,'name'=>$this->name,'description'=>$this->description,'price'=>$this->price,'stock'=>$this->stock,'image'=>$this->image,'category'=>new CategoryResource($this->whenLoaded('category')),'shop'=>new ShopResource($this->whenLoaded('shop')),'variants'=>ProductVariantResource::collection($this->whenLoaded('variants')),'images'=>ProductImageResource::collection($this->whenLoaded('images')),'created_at'=>$this->created_at]; } }
