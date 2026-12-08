<?php

namespace App\Http\Requests;

use App\Models\Siswa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiswaRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Siswa $siswa */
        $siswa = $this->route('siswa');

        return [
            'nis' => [
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'min:4',
                'max:20',
                Rule::unique('siswas', 'nis')->ignore($siswa->nis, 'nis'),
            ],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string', 'max:500'],
            'nomor_telepon' => [
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'min:9',
                'max:20',
                Rule::unique('siswas', 'nomor_telepon')->ignore($siswa->nis, 'nis'),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('siswas', 'email')->ignore($siswa->nis, 'nis'),
            ],
        ];
    }

    /**
     * Custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreSiswaRequest)->messages();
    }
}
