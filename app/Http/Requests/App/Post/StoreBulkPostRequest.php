<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Post;

use App\Enums\Post\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * One post of a bulk upload. `key` identifies it across retries; the rest is a
 * composition, checked in full by PostCompositionValidator.
 */
class StoreBulkPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('createPost', $this->user()->currentWorkspace);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'key' => ['required', 'uuid'],
            'status' => ['required', Rule::in([Status::Draft->value, Status::Scheduled->value])],
            'content' => ['present', 'nullable', 'string'],
            'media' => ['required', 'array', 'min:1'],
            'scheduled_at' => ['nullable', 'date'],
            'queue' => ['nullable', 'string'],
            'destinations' => ['required', 'array', 'min:1'],
            'destinations.*.social_account_id' => ['required', 'uuid'],
            'destinations.*.content_type' => ['required', 'string'],
            'destinations.*.meta' => ['sometimes', 'array'],
        ];
    }
}
