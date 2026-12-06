<?php

namespace App\Http\Requests\Admin;

use App\Enums\TipeKriteria;
use App\Models\Kriteria;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'kode' => strtoupper(trim((string) $this->input('kode'))),
            'aktif' => $this->boolean('aktif'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Kriteria|null $kriteria */
        $kriteria = $this->route('kriteria');

        return [
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kriteria', 'kode')->ignore($kriteria?->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'tipe' => ['required', Rule::enum(TipeKriteria::class)],
            'bobot' => ['required', 'numeric', 'min:0', 'max:1'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'aktif' => ['boolean'],
        ];
    }
}
