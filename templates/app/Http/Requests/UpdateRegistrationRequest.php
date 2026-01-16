<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRegistrationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'camp_id' => ['required','exists:camps,id'],
            'camper_id' => ['required','exists:campers,id'],
            'status' => ['required','in:CONFIRMADO,ANULADO'],
        ];
    }
}
