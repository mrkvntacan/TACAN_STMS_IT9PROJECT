<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100',
            'sport_id'    => 'required|exists:sports,id',
            'coach'       => 'nullable|string|max:100',
            'status'      => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'manager_id'  => 'nullable|exists:users,id',
        ];
    }
}
