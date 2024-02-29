<?php

namespace App\Http\Resources\FrontOffice\Examen;

use App\Http\Resources\FrontOffice\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamenSimpleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "time" => $this->time,
            "user" => new UserResource($this->user),
           // "answers" => ExamenReponseResource::collection($this->examen_questions),
            "created_at" => $this->created_at,
        ];
    }
}
