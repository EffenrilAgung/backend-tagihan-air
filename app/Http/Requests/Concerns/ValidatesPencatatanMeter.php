<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Support\Carbon;

trait ValidatesPencatatanMeter
{
    /** Ukuran maks. upload foto meteran (kilobyte, Laravel `max` rule). 100 MB = 102400 KB. */
    protected const FOTO_METERAN_MAX_KB = 102400;

    protected function preparePencatatanMeterInput(): void
    {
        if ($this->has('pelanggan_id') && $this->input('pelanggan_id') !== '') {
            $this->merge(['pelanggan_id' => (int) $this->pelanggan_id]);
        }
        if ($this->has('meter_awal') && $this->input('meter_awal') !== '') {
            $this->merge(['meter_awal' => (int) $this->meter_awal]);
        }
        if ($this->has('meter_akhir') && $this->input('meter_akhir') !== '') {
            $this->merge(['meter_akhir' => (int) $this->meter_akhir]);
        }
        if ($this->has('tanggal_pencatatan')) {
            $this->merge(['tanggal_pencatatan' => trim((string) $this->tanggal_pencatatan)]);
        }
    }

    /**
     * @return array<int, mixed>
     */
    protected function fotoMeteranRules(): array
    {
        return [
            'nullable',
            'file',
            'max:'.self::FOTO_METERAN_MAX_KB,
        ];
    }

    /**
     * @return array<int, mixed>
     */
    protected function tanggalPencatatanRules(bool $required = true): array
    {
        $rules = $required
            ? ['required', 'date']
            : ['sometimes', 'required', 'date'];

        $rules[] = function (string $attribute, mixed $value, \Closure $fail): void {
            if (! is_string($value) || $value === '') {
                return;
            }

            $timezone = config('app.timezone', 'Asia/Jakarta');
            $inputDate = Carbon::parse($value, $timezone)->startOfDay();
            $today = now($timezone)->startOfDay();

            if ($inputDate->gt($today)) {
                $fail('Tanggal pencatatan tidak boleh melebihi hari ini.');
            }
        };

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    protected function pencatatanMeterMessages(): array
    {
        return [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'pelanggan_id.exists' => 'Pelanggan tidak valid.',
            'tanggal_pencatatan.required' => 'Tanggal pencatatan wajib diisi.',
            'tanggal_pencatatan.date' => 'Format tanggal tidak valid.',
            'meter_awal.required' => 'Meter awal wajib diisi.',
            'meter_awal.integer' => 'Meter awal harus berupa angka.',
            'meter_awal.min' => 'Meter awal tidak boleh negatif.',
            'meter_akhir.required' => 'Meter akhir wajib diisi.',
            'meter_akhir.integer' => 'Meter akhir harus berupa angka.',
            'meter_akhir.gte' => 'Meter akhir tidak boleh kurang dari meter awal.',
            'foto_meteran.file' => 'Foto meteran harus berupa file.',
            'foto_meteran.max' => 'Ukuran foto maksimal 100 MB.',
        ];
    }
}
