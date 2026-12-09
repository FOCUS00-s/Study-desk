<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:90', 'not_regex:/[\r\n]/'],
            'subject' => ['required', Rule::in(array_keys(SUBJECTS))],
            'due' => ['required', 'date_format:Y-m-d'],
            'priority' => ['required', Rule::in(array_keys(PRIORITIES))],
            'notes' => ['nullable', 'string', 'max:600'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Тапсырманың атауын енгізіңіз.',
            'title.max' => 'Атау 90 таңбадан аспауы керек.',
            'due.date_format' => 'Дедлайн күнін дұрыс енгізіңіз.',
            'notes.max' => 'Жазба 600 таңбадан аспауы керек.',
        ];
    }
}
