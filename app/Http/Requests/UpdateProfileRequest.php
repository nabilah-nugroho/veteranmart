<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'faculty' => ['nullable', 'string', 'max:100'],
            'study_program' => ['nullable', 'string', 'max:100'],
            'email' => ['prohibited'],
            'nim' => ['prohibited'],
            'role' => ['prohibited'],
            'status' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'phone.regex' => 'Format nomor telepon tidak valid (8–20 digit angka).',
            'faculty.max' => 'Nama fakultas maksimal 100 karakter.',
            'study_program.max' => 'Nama program studi maksimal 100 karakter.',
            'email.prohibited' => 'Email kampus tidak dapat diubah.',
            'nim.prohibited' => 'NIM tidak dapat diubah.',
            'role.prohibited' => 'Role akun tidak dapat diubah.',
            'status.prohibited' => 'Status akun tidak dapat diubah.',
        ];
    }
}