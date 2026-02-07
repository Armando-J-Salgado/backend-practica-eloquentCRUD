<?php

/**
 * UserResource
 *
 * Transforms a User model into a JSON-serializable array for API responses.
 * Fields returned:
 *  - id (int)
 *  - name (string)
 *  - lastname (string|null)
 *  - username (string|null)
 *  - email (string)
 *  - hiring_date (date|null)
 *  - dui (string|null)
 *  - phone_number (string|null)
 *  - birth_date (date|null)
 *  - created_at (datetime)
 *  - updated_at (datetime)
 */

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
            'name'=> $this->name,
            'lastname'=>$this->lastname,
            'username'=> $this->username,
            'email'=>$this->email,
            'hiring_date'=>$this->hiring_date,
            'dui'=>$this->dui,
            'phone_number'=>$this->phone_number,
            'birth_date'=>$this->birth_date,
            'created_at'=> $this->created_at,
            'updated_at'=> $this->updated_at,
        ];
    }
}
