<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ],
            'tour' => [
                'id' => $this->tour->id,
                'title' => $this->tour->title_en,
                'price' => $this->tour->price,
            ],
            'seats_booked' => $this->seats_booked,
            'total_price' => $this->total_price,
            'status' => $this->status,
            'payment' => $this->whenLoaded('payment', new PaymentResource($this->payment)),
            'logs' => $this->logs->map(function($log) {
                return [
                    'id' => $log->id,
                    'status' => $log->status,
                    'created_at' => $log->created_at,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
