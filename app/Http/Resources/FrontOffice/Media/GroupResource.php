<?php

namespace App\Http\Resources\FrontOffice\Media;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource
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
            'name' => $this->name,
            'status' => $this->status ?? "",
            'description' => $this->description ?? "",
            //'creator' => new \App\Http\Resources\BackOffice\UserResource(User::find($this->user_id)) ?? "",
            //'user' => UserResource::collection($this->users),
            'created_at' => $this->created_at,

        ];
    }
}
