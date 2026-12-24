<?php

namespace App\Http\Requests;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'platform' => ['required', Rule::in(Content::PLATFORMS)],
            'content_type' => ['required', Rule::in(Content::CONTENT_TYPES)],
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'status' => ['required', Rule::enum(ContentWorkflow::class)],
            'design_status' => ['required', Rule::in(Content::DESIGN_STATUSES)],
            'design_deadline' => ['nullable', 'date'],
            'upload_status' => ['required', Rule::in(Content::UPLOAD_STATUSES)],
            'posting_date' => ['required', 'date'],
            'posting_time' => ['nullable', 'date_format:H:i'],
            'post_url' => ['nullable', 'url', 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
