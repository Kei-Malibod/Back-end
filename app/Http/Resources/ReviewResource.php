<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ReviewResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'user_id'=>$this->user_id,'product_id'=>$this->product_id,'order_item_id'=>$this->order_item_id,'rating'=>$this->rating,'comment'=>$this->comment,'image_url'=>$this->image_url,'is_visible'=>$this->is_visible]; } }
