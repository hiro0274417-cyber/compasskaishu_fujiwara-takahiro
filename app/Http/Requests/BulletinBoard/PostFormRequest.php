<?php

namespace App\Http\Requests\BulletinBoard;

use Illuminate\Foundation\Http\FormRequest;

class PostFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'post_title' => 'required|string|max:100',
            'post_body' => 'required|string|max:2000',
        ];

        if ($this->routeIs('post.create')) {
            $rules['post_category_id'] = [
                'required',
                'integer',
                'exists:sub_categories,id'
            ];
        }

        return $rules;
    }

    public function messages(){
        return [
            'post_title.required' => 'タイトルは必ず入力してください。',
            'post_title.string' => 'タイトルは文字列である必要があります。',
            'post_title.max' => 'タイトルは100文字以内で入力してください。',
            'post_body.required' => '投稿内容は必ず入力してください。',
            'post_body.string' => '投稿内容は文字列である必要があります。',
            'post_body.max' => '最大文字数は2000文字です。',
            'post_category_id.required' => 'カテゴリーは必ず選択してください。',
            'post_category_id.integer' => '正しいカテゴリーを選択してください。',
            'post_category_id.exists' => '選択されたカテゴリーは登録されていません。',
        ];
    }
}
