<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UppdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $uppdId = $this->route('uppd')?->id;

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('uppds', 'code')->ignore($uppdId)],
            'name' => ['required', 'string', 'max:255'],
            'regency' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:120'],
            'operational_hours' => ['required', 'string', 'max:255'],
            'services' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'map_url' => ['nullable', 'url', 'max:255'],
            'maps_url' => [
                'nullable',
                'string',
                'max:2000',
                'url:http,https',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    $allowedHosts = ['google.com', 'www.google.com', 'maps.google.com', 'maps.app.goo.gl', 'goo.gl'];

                    if (! in_array($host, $allowedHosts, true)) {
                        $fail('Tautan Google Maps harus menggunakan domain Google Maps yang valid.');
                    }
                },
            ],
            'maklumat_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000'],
            'layanan_unggulan_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000'],
            'sarana_prasarana_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000'],
        ];
    }
}
