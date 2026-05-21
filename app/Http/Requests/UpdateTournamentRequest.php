<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:150',
            'sport_id'    => 'required|exists:sports,id',
            'format'      => 'required|in:single_elimination,round_robin,double_elimination',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'max_teams'   => 'required|integer|min:2|max:64',
            'description' => 'nullable|string',
            'prize'       => 'nullable|string|max:200',
            'status'      => 'required|in:upcoming,ongoing,completed,cancelled',
        ];
    }
}
