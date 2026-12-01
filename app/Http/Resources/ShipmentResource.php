<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ShipmentResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'shop_order_id'=>$this->shop_order_id,'courier'=>$this->courier,'tracking_number'=>$this->tracking_number,'status'=>$this->status,'shipped_at'=>$this->shipped_at,'delivered_at'=>$this->delivered_at]; } }
