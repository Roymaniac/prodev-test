<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(ApplicationStatus::decisions())],
        ];
    }

    public function messages(): array
    {
        return ['status.in' => 'Status must be shortlisted or declined.'];
    }
}
