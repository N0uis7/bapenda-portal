<?php

namespace App\Http\Requests\Admin;

use App\Models\VideoNews;
use Illuminate\Foundation\Http\FormRequest;

class VideoNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'video_url' => [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! VideoNews::extractYoutubeId((string) $value)) {
                        $fail('Tautan video harus berupa URL YouTube yang valid (youtube.com/watch?v=..., youtu.be/..., atau youtube.com/shorts/...).');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000'],
            'is_published' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
