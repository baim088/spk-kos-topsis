<?php

namespace App\Http\Requests\Admin;

use App\Enums\JenisKos;
use App\Models\Kos;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $tautanSumber = trim((string) $this->input('tautan_sumber'));

        $this->merge([
            'tautan_sumber' => $tautanSumber !== '' ? $tautanSumber : null,
            'aktif' => $this->boolean('aktif'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Kos|null $kos */
        $kos = $this->route('kos');

        return [
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:1000'],
            'jenis_kelamin' => ['required', Rule::enum(JenisKos::class)],
            'tautan_sumber' => [
                'nullable',
                'string',
                'max:255',
                'url:http,https',
                Rule::unique('kos', 'tautan_sumber')->ignore($kos?->id),
            ],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'aktif' => ['boolean'],
            'nilai' => ['nullable', 'array'],
            'nilai.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }
}
