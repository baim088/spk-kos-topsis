<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kampus_nama' => ['required', 'string', 'max:255'],
            'kampus_lat' => ['required', 'numeric', 'between:-90,90'],
            'kampus_lng' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}
