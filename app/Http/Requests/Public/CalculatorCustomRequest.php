<?php

namespace App\Http\Requests\Public;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class CalculatorCustomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array'],
            'items.*.activity_id' => ['required', 'integer', 'exists:activities,id'],
            'items.*.option_id' => ['nullable', 'integer', 'exists:options,id'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.sort' => ['nullable', 'integer', 'min:0'],
            'items.*.uid' => ['nullable', 'string', 'max:64'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $data = $validator->getData();
                $items = $data['items'] ?? [];

                if (! is_array($items) || $items === []) {
                    return;
                }

                $pairs = [];
                foreach ($items as $index => $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $activityId = $item['activity_id'] ?? null;
                    $optionId = $item['option_id'] ?? null;
                    if ($optionId === null || $optionId === '') {
                        continue;
                    }
                    if ($activityId === null || $activityId === '') {
                        continue;
                    }
                    $pairs[$index] = [(int) $activityId, (int) $optionId];
                }

                if ($pairs === []) {
                    return;
                }

                $links = DB::table('activity_option')
                    ->whereIn('activity_id', array_column($pairs, 0))
                    ->whereIn('option_id', array_column($pairs, 1))
                    ->get(['activity_id', 'option_id']);

                $valid = [];
                foreach ($links as $link) {
                    $valid[$link->activity_id.':'.$link->option_id] = true;
                }

                foreach ($pairs as $index => [$activityId, $optionId]) {
                    if (! isset($valid[$activityId.':'.$optionId])) {
                        $validator->errors()->add(
                            "items.{$index}.option_id",
                            'Opsi yang dipilih tidak tersedia untuk aktivitas ini.'
                        );
                    }
                }
            },
        ];
    }
}
