<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesApiAccess;
use Illuminate\Foundation\Http\FormRequest;

class OcrUploadRequest extends FormRequest
{
    use AuthorizesApiAccess;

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
            'foto_meteran' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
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
            'foto_meteran.required' => 'Foto meteran wajib diunggah.',
            'foto_meteran.image' => 'File harus berupa gambar.',
            'foto_meteran.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'foto_meteran.max' => 'Ukuran foto maksimal 10MB.',
        ];
    }
}
