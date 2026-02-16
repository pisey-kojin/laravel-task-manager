<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // 認証は middlewhare で済んでいる
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'description' => 'nullable|string|max:200'
        ];
    }

    public function message(): array
    {
        return [
            'name.required' => 'プロジェクト名は必須です',
            'name.max' => 'プロジェクト名は50文字以内で入力してください',
            'descripiton.max' => '説明は200文字以内で入力してください',
        ];
    }
}
