<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiswaRequest extends FormRequest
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
        return [
            'nis' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:4', 'max:20', 'unique:siswas,nis'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string', 'max:500'],
            'nomor_telepon' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:9', 'max:20', 'unique:siswas,nomor_telepon'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:siswas,email'],
        ];
    }

    /**
     * Custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nis.required' => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'nis.regex' => 'Nomor Induk Siswa (NIS) harus berupa angka saja.',
            'nis.min' => 'Nomor Induk Siswa (NIS) minimal terdiri dari 4 digit angka.',
            'nis.max' => 'Nomor Induk Siswa (NIS) maksimal terdiri dari 20 digit angka.',
            'nis.unique' => 'Nomor Induk Siswa (NIS) sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap siswa wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 150 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'nomor_telepon.regex' => 'Nomor telepon harus berupa angka saja.',
            'nomor_telepon.min' => 'Nomor telepon minimal 9 digit.',
            'nomor_telepon.max' => 'Nomor telepon maksimal 20 digit.',
            'nomor_telepon.unique' => 'Nomor telepon sudah digunakan oleh siswa lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'email.unique' => 'Alamat email sudah digunakan oleh siswa lain.',
        ];
    }
}
