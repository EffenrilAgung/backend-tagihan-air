<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesApiAccess;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePelangganRequest extends FormRequest
{
    use AuthorizesApiAccess;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->userIsAuthenticated();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $pelangganId = $this->route('pelanggan');

        return [
            'id_pelanggan' => ['sometimes', 'required', 'string', 'max:50', 'unique:pelanggan,id_pelanggan,' . $pelangganId],
            'nama' => ['sometimes', 'required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'tarif_id' => ['sometimes', 'required', 'integer', 'exists:tarif,id'],
            'status_aktif' => ['sometimes', 'boolean'],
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
            'id_pelanggan.required' => 'ID Pelanggan wajib diisi.',
            'id_pelanggan.unique' => 'ID Pelanggan sudah digunakan.',
            'id_pelanggan.max' => 'ID Pelanggan maksimal 50 karakter.',
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'nama.max' => 'Nama pelanggan maksimal 255 karakter.',
            'tarif_id.required' => 'Tarif wajib dipilih.',
            'tarif_id.exists' => 'Tarif yang dipilih tidak valid.',
            'status_aktif.boolean' => 'Status aktif harus berupa boolean.',
        ];
    }
}
