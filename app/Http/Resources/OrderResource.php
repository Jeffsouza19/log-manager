<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Order */
class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'address' => $this->address,
            'delivered_at' => $this->delireved_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'driver_id' => $this->driver_id,

            'driver' => new DriverResource($this->whenLoaded('driver')),
        ];
    }
}
