<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'email' => $this->email,
            'phone' => $this->phone,
            'nim' => $this->nim,
            'faculty' => $this->faculty,
            'study_program' => $this->study_program,
            'role' => $this->role ?? 'student',
            'status' => $this->status ?? 'active',
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            'joined_at' => $this->created_at?->translatedFormat('F Y'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}