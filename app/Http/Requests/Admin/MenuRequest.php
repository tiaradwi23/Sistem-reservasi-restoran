<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class MenuRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->is_admin; }
    protected function prepareForValidation(): void {
        $this->merge([
            'price' => $this->input('price') !== null ? (int) preg_replace('/\D/','',(string)$this->input('price')) : null,
            'is_featured' => $this->boolean('is_featured'),
            'badge' => $this->input('badge') ?: null,
        ]);
    }
    public function rules(): array {
        return [
            'category_id' => ['required','exists:categories,id'],
            'name' => ['required','string','min:3','max:120'],
            'description' => ['nullable','string','max:1000'],
            'price' => ['required','integer','min:0'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:2048'],
            'status' => ['required', Rule::in(['tersedia','habis'])],
            'badge' => ['nullable', Rule::in(['best_seller','menu_favorit'])],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable','integer','min:0','max:999'],
        ];
    }
    public function messages(): array {
        return [
            'category_id.required'=>'Kategori menu wajib dipilih.',
            'name.required'=>'Nama menu wajib diisi.',
            'price.required'=>'Harga menu wajib diisi.',
            'image.image'=>'Gambar menu harus berupa gambar.','image.max'=>'Ukuran gambar menu maksimal 2MB.',
            'status.required'=>'Status menu wajib dipilih.',
        ];
    }
}
