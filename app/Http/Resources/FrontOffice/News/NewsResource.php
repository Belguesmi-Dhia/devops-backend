<?php

namespace App\Http\Resources\FrontOffice\News;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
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
            'description' => $this->description ?? "",
            'media' => $this->image ?? "",
            'type_media' => $this->type_media ?? "",
            'video_url' => $this->video_url ?? "",
            'instagram' => $this->instagram ?? "",
            'facebook' => $this->facebook ?? "",
            'twitter' => $this->twitter ?? "",
            'tiktok' => $this->tiktok ?? "",
            'status' => $this->status,
            'position' => $this->position,
            'thumbnail' => $this->thumbnail ?? "",
            'created_at' => $this->created_at->format('Y-m-d h:m'),
        ];
    }
}
