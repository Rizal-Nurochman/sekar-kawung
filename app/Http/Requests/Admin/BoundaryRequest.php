<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BoundaryRequest extends FormRequest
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
        $schemeRequired = $this->route('scheme') ? 'nullable' : 'required';

        return [
            'scheme_id' => [$schemeRequired, 'integer', 'exists:schemes,id'],
            'description' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_scope' => ['nullable', 'string', 'max:255'],
            'about_summary' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
