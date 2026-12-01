<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rules\File;

class BoundaryImageRequest extends FormRequest
{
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
            $this->imageField() => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max('8mb'),
            ],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            $this->imageField().'.image' => 'File harus berupa gambar.',
        ];
    }

    public function imageField(): string
    {
        $boundary = $this->route('boundary');
        $boundaryId = is_object($boundary) ? $boundary->getKey() : $boundary;

        return 'image_'.$boundaryId;
    }

    public function imageFile(): ?UploadedFile
    {
        return $this->file($this->imageField());
    }
}
