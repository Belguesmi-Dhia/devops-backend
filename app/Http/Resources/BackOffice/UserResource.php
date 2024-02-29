<?php

namespace App\Http\Resources\BackOffice;

use App\Http\Resources\BackOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\FrontOffice\Subscription\SubscriptionUserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'username' => $this->username ?? "",
            'email' => $this->email,
            'status' => $this->status,
            'diploma' => new DiplomaSimpleResource($this->diploma),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'subscription' => SubscriptionUserResource::collection($this->subscriptions),
            'image' => $this->image ?? ""

        ];
    }
}
