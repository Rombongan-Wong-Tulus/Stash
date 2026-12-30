<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role?->value,
            'division' => $this->division ? [
                'id' => $this->division->id,
                'name' => $this->division->name,
                'code' => $this->division->code,
            ] : null,
        ];
    }
}
