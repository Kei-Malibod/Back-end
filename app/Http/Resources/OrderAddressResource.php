<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class OrderAddressResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'order_id'=>$this->order_id,'recipient_name'=>$this->recipient_name,'phone'=>$this->phone,'address_line'=>$this->address_line,'barangay'=>$this->barangay,'city'=>$this->city,'province'=>$this->province,'postal_code'=>$this->postal_code]; } }
