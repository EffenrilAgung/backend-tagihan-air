<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesApiAccess;
use App\Http\Requests\Concerns\ValidatesPencatatanMeter;
use Illuminate\Foundation\Http\FormRequest;

class StorePencatatanMeterRequest extends FormRequest
{
    use AuthorizesApiAccess, ValidatesPencatatanMeter;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->userIsAuthenticated();
    }

    protected function prepareForValidation(): void
    {
        $this->preparePencatatanMeterInput();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pelanggan_id' => ['required', 'integer', 'exists:pelanggan,id'],
            'tanggal_pencatatan' => $this->tanggalPencatatanRules(),
            'meter_awal' => ['required', 'integer', 'min:0'],
            'meter_akhir' => ['required', 'integer', 'min:0', 'gte:meter_awal'],
            'foto_meteran' => $this->fotoMeteranRules(),
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->pencatatanMeterMessages();
    }
}
