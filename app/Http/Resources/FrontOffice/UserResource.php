<?php

namespace App\Http\Resources\FrontOffice;

use App\Http\Resources\FrontOffice\Diploma\DiplomaSimpleResource;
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
            'email' => $this->email,
            'username' => $this->username ?? "",
            'status' => $this->status,
            'diploma' => new DiplomaSimpleResource($this->diploma),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'subscription' => SubscriptionUserResource::collection($this->subscriptions),
            'image' => $this->image ?? "",

        ];
    }
}
