<?php

namespace App\Http\Requests;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalendarEventRequest extends FormRequest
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
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
            'platform' => ['nullable', Rule::in(Content::PLATFORMS)],
            'status' => ['nullable', Rule::enum(ContentWorkflow::class)],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
        ];
    }
}
