<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    // Ownership is checked before validation, so non-owners get 403
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $post ? $this->user()->can('update', $post) : true;
    }

    public function rules(): array
    {
        // API updates may send only the fields being changed
        $partial = $this->is('api/*') && ($this->isMethod('put') || $this->isMethod('patch'));
        $presence = $partial ? 'sometimes' : 'bail';

        $rules = [
            'title' => [$presence, 'required', 'string', 'max:200'],
            'category_id' => [$presence, 'required', 'exists:categories,id'],
            'body' => [$presence, 'required', 'string'],
            'status' => [$presence, 'required', 'in:draft,published'],
        ];

        if (! $this->is('api/*')) {
            $rules['image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        return $rules;
    }
}
