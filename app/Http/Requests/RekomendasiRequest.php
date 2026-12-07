<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RekomendasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $harga = $this->input('harga_maksimum');
        $jarak = $this->input('jarak_maksimum');

        $this->merge([
            'jenis' => $this->input('jenis') ?: 'semua',
            'harga_maksimum' => $harga === '' ? null : $harga,
            'jarak_maksimum' => $jarak === '' ? null : $jarak,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jenis' => ['nullable', Rule::in(['semua', 'putra', 'putri', 'campur'])],
            'harga_maksimum' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'jarak_maksimum' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'bobot' => ['nullable', 'array'],
            'bobot.*' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('bobot.*')) {
                    return;
                }

                $bobot = $this->input('bobot');
                if (! is_array($bobot) || $bobot === []) {
                    return;
                }

                $total = 0.0;
                foreach ($bobot as $nilai) {
                    if ($nilai !== null && $nilai !== '') {
                        $total += (float) $nilai;
                    }
                }

                if ($total <= 0.0) {
                    $validator->errors()->add('bobot', 'Total bobot kriteria harus lebih dari 0.');
                }
            },
        ];
    }
}
