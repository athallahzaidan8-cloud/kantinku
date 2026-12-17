<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Aturan validasi form menu, dipakai saat menambah dan mengubah menu
class MenuRequest extends FormRequest
{
    // Hanya penjual yang boleh mengirim form ini
    public function authorize(): bool
    {
        return $this->user()?->role === 'penjual';
    }

    public function rules(): array
    {
        return [
            'nama_menu' => ['required', 'string', 'max:100'],
            'kategori'  => ['required', Rule::in(config('kantinku.kategori_menu'))],
            'harga'     => ['required', 'integer', 'min:500'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max'      => 'Nama menu maksimal 100 karakter.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori tidak dikenal.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.integer'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga minimal Rp500.',
            'foto.image'         => 'Foto harus berupa gambar.',
            'foto.mimes'         => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max'           => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
