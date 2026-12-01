<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ShopOrderResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'order_id'=>$this->order_id,'shop_id'=>$this->shop_id,'subtotal'=>$this->subtotal,'discount_total'=>$this->discount_total,'shipping_fee'=>$this->shipping_fee,'total'=>$this->total,'status'=>$this->status,'items'=>OrderItemResource::collection($this->whenLoaded('items'))]; } }
