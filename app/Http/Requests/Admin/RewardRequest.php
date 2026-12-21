<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RewardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:60', 'regex:/^fa-(solid|regular|brands)( fa-[a-z0-9-]+)+$/'],
            'description' => ['required', 'string', 'max:1000'],
            'points_cost' => ['required', 'integer', 'min:1', 'max:10000000'],
            'price' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama hadiah',
            'category' => 'kategori',
            'icon' => 'ikon',
            'description' => 'deskripsi',
            'points_cost' => 'harga poin',
            'price' => 'harga (Rp)',
            'stock' => 'stok',
            'is_active' => 'status aktif',
        ];
    }
}
