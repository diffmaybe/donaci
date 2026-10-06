<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignRequest extends FormRequest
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
            'category_id' => ['required', 'exists:campaign_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric', 'min:100000'],
            'short_description' => ['required', 'string', 'max:500'],
            'story_content' => ['required', 'string', 'min:20'],
            'story_images' => ['nullable', 'array'],
            'story_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'banner_image_url' => ['nullable', 'url', 'max:500'],
            'is_urgent' => ['boolean'],
            'is_featured' => ['boolean'],
            'status' => ['required', 'in:draft,active,completed,closed'],
        ];
    }

    /**
     * Custom error messages in Indonesian
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori program wajib dipilih.',
            'category_id.exists' => 'Kategori program yang dipilih tidak valid.',
            'title.required' => 'Judul program kampanye wajib diisi.',
            'target_amount.required' => 'Target dana yang dibutuhkan wajib diisi.',
            'target_amount.min' => 'Target dana minimal adalah Rp 100.000.',
            'short_description.required' => 'Ringkasan singkat program wajib diisi.',
            'story_content.required' => 'Cerita/Latar belakang lengkap program wajib diisi.',
            'story_content.min' => 'Cerita program minimal berisi 20 karakter.',
            'start_date.required' => 'Tanggal mulai penggalangan dana wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai.',
            'banner_image.image' => 'Berkas gambar sampul harus berformat gambar valid.',
            'banner_image.max' => 'Ukuran berkas gambar sampul maksimal adalah 2 MB.',
        ];
    }
}
