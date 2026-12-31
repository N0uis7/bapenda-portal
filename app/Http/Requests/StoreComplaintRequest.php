<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'max:150'],
            'reporter_email' => ['required', 'email', 'max:150'],
            'reporter_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'type' => ['required', 'in:pengaduan,permohonan_informasi,pertanyaan_pajak'],
            'uppd_id' => ['nullable', 'exists:uppds,id'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'reporter_name.required' => 'Nama lengkap wajib diisi.',
            'reporter_email.required' => 'Alamat email wajib diisi.',
            'reporter_phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'reporter_phone.regex' => 'Format nomor telepon/WhatsApp hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
            'subject.required' => 'Subjek/judul laporan wajib diisi.',
            'message.required' => 'Uraian pengaduan atau pertanyaan wajib diisi.',
            'message.min' => 'Uraian minimal 10 karakter.',
            'attachment.mimes' => 'Lampiran harus berupa file JPG, PNG, atau PDF.',
            'attachment.max' => 'Ukuran lampiran maksimal 2 MB.',
        ];
    }
}
