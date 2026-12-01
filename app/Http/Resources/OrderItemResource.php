<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class OrderItemResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'order_id'=>$this->order_id,'shop_order_id'=>$this->shop_order_id,'product_id'=>$this->product_id,'product_variant_id'=>$this->product_variant_id,'product_name'=>$this->product_name,'sku'=>$this->sku,'unit_price'=>$this->unit_price,'quantity'=>$this->quantity,'line_total'=>$this->line_total,'status'=>$this->status]; } }
