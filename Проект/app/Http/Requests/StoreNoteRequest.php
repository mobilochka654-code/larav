<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'min:5'],
            'state' => ['nullable', 'string', 'max:50'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'Вкажи опис нотатки — це поле обов’язкове.',
            'description.min' => 'Опис має містити щонайменше :min символи.',
            'state.max' => 'Статус не може бути довшим за :max символів.',
            'due_date.date' => 'Вкажи коректну дату завершення.',
        ];
    }
}