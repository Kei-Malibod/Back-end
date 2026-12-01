<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class CartItemResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'user_id'=>$this->user_id,'cart_id'=>$this->cart_id,'product_variant_id'=>$this->product_variant_id,'product_id'=>$this->product_id,'quantity'=>$this->quantity,'product'=>new ProductResource($this->whenLoaded('product')),'created_at'=>$this->created_at]; } }
