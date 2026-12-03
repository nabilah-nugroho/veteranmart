<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/[\s-]+/', '', trim((string) $this->input('phone'))),
            'nim' => trim((string) $this->input('nim')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'unique:users,email',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $studentEmail = '/^\d{10}@mahasiswa\.upnvj\.ac\.id$/i';
                    $staffEmail = '/^[a-z0-9._%+\-]+@upnvj\.ac\.id$/i';

                    if (! preg_match($studentEmail, $value) && ! preg_match($staffEmail, $value)) {
                        $fail('Gunakan email NIM@mahasiswa.upnvj.ac.id atau email dosen/staf @upnvj.ac.id.');
                    }
                },
            ],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|62|0)8[0-9]{8,12}$/'],
            'nim' => ['nullable', 'digits:10', 'unique:users,nim'],
            'faculty' => ['required', 'string', 'max:255'],
            'study_program' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $email = (string) $this->input('email');

                if (preg_match('/^(\d{10})@mahasiswa\.upnvj\.ac\.id$/i', $email, $matches)) {
                    if ($this->input('nim') !== $matches[1]) {
                        $validator->errors()->add('nim', 'NIM harus sama dengan angka pada email mahasiswa.');
                    }
                }
            },
        ];
    }
}
