<?php

namespace App\Http\Resources\FrontOffice\Group;

use App\Http\Resources\FrontOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\FrontOffice\Subscription\SubscriptionUserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserMessageResource extends JsonResource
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
            'created_at' => $this->created_at,
            'image'  => $this->image ?? ""

        ];
    }
}
