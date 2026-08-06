<?php

namespace App\Http\Requests;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContentFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'platform' => ['nullable', Rule::in(Content::PLATFORMS)],
            'status' => ['nullable', Rule::enum(ContentWorkflow::class)],
            'upload_status' => ['nullable', Rule::in(Content::UPLOAD_STATUSES)],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
