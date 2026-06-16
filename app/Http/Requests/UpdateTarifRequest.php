<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesApiAccess;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTarifRequest extends FormRequest
{
    use AuthorizesApiAccess;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->userIsAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_kategori' => ['sometimes', 'required', 'string', 'max:255'],
            'harga_per_m3' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.string' => 'Nama kategori harus berupa teks.',
            'nama_kategori.max' => 'Nama kategori maksimal 255 karakter.',
            'harga_per_m3.required' => 'Harga per m³ wajib diisi.',
            'harga_per_m3.integer' => 'Harga per m³ harus berupa angka.',
            'harga_per_m3.min' => 'Harga per m³ tidak boleh negatif.',
        ];
    }
}
