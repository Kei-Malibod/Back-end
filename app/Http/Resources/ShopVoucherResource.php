<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ShopVoucherResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'shop_id'=>$this->shop_id,'code'=>$this->code,'type'=>$this->type,'value'=>$this->value,'minimum_spend'=>$this->minimum_spend,'maximum_discount'=>$this->maximum_discount,'usage_limit'=>$this->usage_limit,'used_count'=>$this->used_count,'starts_at'=>$this->starts_at,'ends_at'=>$this->ends_at,'is_active'=>$this->is_active]; } }
