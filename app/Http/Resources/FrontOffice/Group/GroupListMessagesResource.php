<?php

namespace App\Http\Resources\FrontOffice\Group;


use App\Http\Resources\FrontOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\FrontOffice\Subject\SubjectSimpleResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class GroupListMessagesResource extends JsonResource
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
            'image' => $this->image ?? "",
            'description' => $this->description ?? "",
            'creator' => new \App\Http\Resources\FrontOffice\UserResource(User::find($this->user_id)) ?? "",
            'users' => UserResource::collection($this->users),
            'created_at' => $this->created_at,
            'diploma' => new DiplomaSimpleResource($this->diploma),
            'subject' => new SubjectSimpleResource($this->subject),
            'user_status_groupe' => $this->users->where('id', auth()->id())->first()->pivot->status ?? "",
            'last_seen' => $this->users->where('id', auth()->id())->first()->pivot->last_seen ?? "",
            'is_mute' => $this->users->where('id', auth()->id())->first()->pivot->is_mute ?? "",
            'expert' => $this->messages && $this->messages()->count() > 0
                ? Str::limit($this->messages()->latest()->first()->message, 20)
                : "",
        ];

    }
}
