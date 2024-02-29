<?php

namespace App\Http\Resources\FrontOffice\Examen;

use App\Http\Resources\FrontOffice\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamenReponseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" =>$this->id ,
            "question" => $this->question,
            "answer" =>$this->answer,
            "correct_answer" => $this->correct_answer,
            "position" => $this->position,
            "created_at" => $this->created_at,
        ];
    }
}
