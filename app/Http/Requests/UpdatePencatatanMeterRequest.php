<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePencatatanMeterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pelanggan_id' => ['sometimes', 'required', 'integer', 'exists:pelanggan,id'],
            'tanggal_pencatatan' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'meter_awal' => ['sometimes', 'required', 'integer', 'min:0'],
            'meter_akhir' => ['sometimes', 'required', 'integer', 'min:0', 'gte:meter_awal'],
            'foto_meteran' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
            'status_bayar' => ['sometimes', 'boolean'],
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
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'pelanggan_id.exists' => 'Pelanggan tidak valid.',
            'tanggal_pencatatan.required' => 'Tanggal pencatatan wajib diisi.',
            'tanggal_pencatatan.date' => 'Format tanggal tidak valid.',
            'tanggal_pencatatan.before_or_equal' => 'Tanggal pencatatan tidak boleh melebihi hari ini.',
            'meter_awal.required' => 'Meter awal wajib diisi.',
            'meter_awal.integer' => 'Meter awal harus berupa angka.',
            'meter_awal.min' => 'Meter awal tidak boleh negatif.',
            'meter_akhir.required' => 'Meter akhir wajib diisi.',
            'meter_akhir.integer' => 'Meter akhir harus berupa angka.',
            'meter_akhir.gte' => 'Meter akhir tidak boleh kurang dari meter awal.',
            'foto_meteran.image' => 'Foto meteran harus berupa gambar.',
            'foto_meteran.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'foto_meteran.max' => 'Ukuran foto maksimal xxx 10MB.',
            'status_bayar.boolean' => 'Status bayar harus berupa boolean.',
        ];
    }
}
