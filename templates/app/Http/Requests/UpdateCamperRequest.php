<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCamperRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $camperId = $this->route('camper')?->id ?? null;

        return [
            'church_id' => ['required','exists:churches,id'],
            'dni' => ['nullable','string','max:20',"unique:campers,dni,{$camperId}"],
            'first_name' => ['required','string','max:100'],
            'last_name' => ['required','string','max:120'],
            'birth_date' => ['required','date'],
            'sex' => ['required','in:M,F'],
            'believer' => ['required','boolean'],
            'education_level' => ['required','in:PRIMARIA,SECUNDARIA,TECNICO,UNIVERSITARIO,POSGRADO,OTRO'],
            'phone' => ['nullable','string','max:30'],
            'notes' => ['nullable','string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('believer')) {
            $this->merge(['believer' => filter_var($this->believer, FILTER_VALIDATE_BOOLEAN) ? 1 : 0]);
        }
    }
}
