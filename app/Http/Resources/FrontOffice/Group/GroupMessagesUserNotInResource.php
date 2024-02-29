<?php

namespace App\Http\Resources\FrontOffice\Group;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupMessagesUserNotInResource extends JsonResource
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
            'messages' => MessageResource::collection($this->messages()->orderBy('created_at', 'desc')->take(5)->get()->reverse()),
            'created_at' => $this->created_at,
            'notInGroup' => true
        ];
    }
}
