<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'content' => [
                'required',
                'string',
                'min:'.config('blog.comments.min_length', 2),
                'max:'.config('blog.comments.max_length', 1000),
            ],
        ];
    }
}
