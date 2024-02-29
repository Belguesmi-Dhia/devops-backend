<?php

namespace App\Http\Resources\FrontOffice\Subscription;

use App\Http\Resources\BackOffice\UserResource;
use App\Http\Resources\FrontOffice\Diploma\DiplomaSimpleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" =>$this->id ,
            "start_date" => $this->start_date,
            "end_date" => $this->end_date,
            "diploma" => new DiplomaSimpleResource($this->diploma),
            "payment_token" => json_decode($this->payment_token),
            "created_at" => $this->created_at,
        ];
    }
}
