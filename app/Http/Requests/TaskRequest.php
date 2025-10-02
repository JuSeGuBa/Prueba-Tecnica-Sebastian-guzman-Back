<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'keyword_ids' => 'array|nullable',
            'keyword_ids.*' => 'integer|exists:keywords,id',
        ];
    }
}
