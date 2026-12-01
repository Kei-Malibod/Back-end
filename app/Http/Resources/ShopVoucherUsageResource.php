<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ShopVoucherUsageResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'shop_voucher_id'=>$this->shop_voucher_id,'shop_order_id'=>$this->shop_order_id,'user_id'=>$this->user_id,'discount_amount'=>$this->discount_amount,'used_at'=>$this->used_at]; } }
