<?php

namespace App\Http\Resources\FrontOffice\Qcm;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QcmAnswerResource extends JsonResource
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
            'answer' => $this->answer,
            'correct' => $this->correct,
            'position' => $this->position,
            'created_at' => $this->created_at,
        ];
    }
}
