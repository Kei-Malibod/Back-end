<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ProductVariantResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'product_id'=>$this->product_id,'sku'=>$this->sku,'name'=>$this->name,'price'=>$this->price,'weight'=>$this->weight,'is_active'=>$this->is_active,'inventory'=>new InventoryResource($this->whenLoaded('inventory'))]; } }
