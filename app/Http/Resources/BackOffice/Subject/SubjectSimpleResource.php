<?php

namespace App\Http\Resources\BackOffice\Subject;

use App\Http\Resources\BackOffice\Chapter\ChapterResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubjectSimpleResource extends JsonResource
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
            'description' => $this->description,
            'coefficient' => $this->coefficient,
            // 'chapters' => ChapterResource::collection($this->chapters),
            'created_at' => $this->created_at,
        ];
    }
}
