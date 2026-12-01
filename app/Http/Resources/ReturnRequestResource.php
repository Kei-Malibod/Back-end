<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ReturnRequestResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'shop_order_id'=>$this->shop_order_id,'order_item_id'=>$this->order_item_id,'user_id'=>$this->user_id,'reason'=>$this->reason,'description'=>$this->description,'quantity'=>$this->quantity,'status'=>$this->status,'refund_amount'=>$this->refund_amount,'requested_at'=>$this->requested_at,'resolved_at'=>$this->resolved_at]; } }
