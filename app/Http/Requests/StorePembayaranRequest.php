<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesApiAccess;
use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranRequest extends FormRequest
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
        return [
            'pencatatan_meter_id' => ['required', 'integer', 'exists:pencatatan_meter,id'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'metode_bayar' => ['required', 'string', 'in:tunai,transfer,edc,lainnya'],
            'catatan' => ['nullable', 'string', 'max:255'],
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
            'pencatatan_meter_id.required' => 'Tagihan wajib dipilih.',
            'pencatatan_meter_id.exists' => 'Tagihan tidak valid.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'tanggal_bayar.date' => 'Format tanggal tidak valid.',
            'tanggal_bayar.before_or_equal' => 'Tanggal bayar tidak boleh melebihi hari ini.',
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'metode_bayar.in' => 'Metode bayar harus salah satu: tunai, transfer, edc, lainnya.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
