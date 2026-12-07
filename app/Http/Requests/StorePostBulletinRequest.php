<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostBulletinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['news', 'event', 'bulletin', 'announcement'])],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'event_date' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'pending_approval', 'published', 'archived'])],
            'cover_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'attachment_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }
}
