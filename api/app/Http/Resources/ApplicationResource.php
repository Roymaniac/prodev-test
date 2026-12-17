<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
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
            'status' => $this->status,
            'applicant_name' => $this->applicant_name,
            'created_at' => $this->created_at,
            'position' => [
                'id' => $this->whenLoaded('position', fn() => $this->position->id),
                'title' => $this->whenLoaded('position', fn() => $this->position->title),
            ],
        ];
    }
}
