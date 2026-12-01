<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class VoucherUsageResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'voucher_id'=>$this->voucher_id,'user_id'=>$this->user_id,'order_id'=>$this->order_id,'discount_amount'=>$this->discount_amount,'used_at'=>$this->used_at]; } }
