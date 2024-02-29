<?php

namespace App\Http\Resources\BackOffice\Chapter;

use App\Http\Resources\BackOffice\Flashcard\FlashcardResource;
use App\Http\Resources\BackOffice\Qcm\QcmResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChapterSimpleResource extends JsonResource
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
            //'qcms' => QcmResource::collection($this->qcms),
            //'flashcards' => FlashcardResource::collection($this->flashcards),
            'created_at' => $this->created_at,
        ];
    }
}
