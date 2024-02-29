<?php

namespace App\Http\Resources\BackOffice\Flashcard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlashCardListResource extends JsonResource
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
            'title' => $this->title,
            'position' => $this->position
        ];
    }
}
