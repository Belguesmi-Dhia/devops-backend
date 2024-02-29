<?php

namespace App\Http\Resources\BackOffice\Diploma;

use App\Http\Resources\BackOffice\Subject\SubjectResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiplomaSimpleResource extends JsonResource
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
            //'subjects' => SubjectResource::collection($this->subjects),
            'created_at' => $this->created_at,
        ];
    }
}
