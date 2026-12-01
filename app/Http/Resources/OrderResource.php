<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class OrderResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'user_id'=>$this->user_id,'order_number'=>$this->order_number,'subtotal'=>$this->subtotal,'discount_total'=>$this->discount_total,'shipping_fee'=>$this->shipping_fee,'grand_total'=>$this->grand_total,'status'=>$this->status,'placed_at'=>$this->placed_at,'shop_orders'=>ShopOrderResource::collection($this->whenLoaded('shopOrders')),'payments'=>PaymentResource::collection($this->whenLoaded('payments')),'address'=>new OrderAddressResource($this->whenLoaded('address'))]; } }
