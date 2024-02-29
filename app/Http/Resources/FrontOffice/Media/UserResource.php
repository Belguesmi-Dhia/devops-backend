<?php

namespace App\Http\Resources\FrontOffice\Media;

use App\Http\Resources\FrontOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\FrontOffice\Subscription\SubscriptionUserResource;
use App\Models\Follower;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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
            'image' => $this->image,
            'is_follow' => Follower::where('user_id',Auth::user()->id)->where('follower_id',$this->id)->count() ?? 0
        ];
    }
}
