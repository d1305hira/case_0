<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $email = null;
        if ($this->filled('email_domain') && $this->filled('email_tld')) {
            $email = $this->email_domain . '@' . $this->email_tld;
        }

        // 電話番号の結合処理（3ブロックすべて入力された場合のみ処理）
        $tel = null;
        $telRaw = null;
        $isMobile = false;
        $isIpPhone = false;

        if ($this->filled(['tel1', 'tel2', 'tel3'])) {
            $tel = $this->tel1 . '-' . $this->tel2 . '-' . $this->tel3;
            $telRaw = $this->tel1 . $this->tel2 . $this->tel3;

            // 種別判定
            $isMobile = in_array($this->tel1, ['070', '080', '090'], true); // 携帯電話かどうかの判定
            $isIpPhone = in_array($this->tel1, ['050'], true); // IP電話かどうかの判定
        }

        $this->merge([
            'email' => $email,
            'tel' => $tel,
            'tel_raw' => $telRaw,
            'is_mobile' => $isMobile,
            'is_ip_phone' => $isIpPhone,
        ]);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email_domain' => 'required|string|regex:/^[a-zA-Z0-9-_]+$/|max:192',
            'email_tld' => 'required|string|max:63|regex:/^[a-zA-Z0-9.-]+$/',
            'email' => 'required|email|max:255',
            
            'tel1' => 'nullable|numeric|digits_between:2,5',
            'tel2' => 'nullable|numeric|digits_between:1,4',
            'tel3' => 'nullable|numeric|digits_between:3,4',
            'tel'  => 'nullable|string|max:20',            
            'tel_raw' => 'nullable|regex:/^0\d{9,10}$/',

            'content' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '名前は必須です。',
            'name.string' => '名前は文字列である必要があります。',
            'name.max' => '名前は255文字以内である必要があります。',

            'email_domain.required' => '入力必須です。',
            'email_domain.string' => '文字列で入力してください。',
            'email_domain.regex' => '英数字、ハイフン、アンダースコアで入力してください。',
            'email_domain.max' => '192文字以内で入力してください。',

            'email_tld.required' => '入力必須です。',
            'email_tld.string' => '文字列で入力してください。',
            'email_tld.max' => '63文字以内で入力してください。',
            'email_tld.regex' => '半角英数字、ハイフン、ドットで入力してください。',

            'email.required' => '入力必須です。',
            'email.email' => '有効なメールアドレスを入力してください。',
            'email.max' => '255文字以内で入力してください。',

            'tel1.numeric' => '数字で入力してください。',
            'tel1.digits_between' => '2〜5桁で入力してください。',

            'tel2.numeric' => '数字で入力してください。',
            'tel2.digits_between' => '1〜4桁で入力してください。',

            'tel3.numeric' => '数字で入力してください。',
            'tel3.digits_between' => '3〜4桁で入力してください。',

            'tel_raw.regex' => '正しい電話番号の形式（0から始まる10〜11桁の数字）で入力してください。',

            'content.required' => '入力必須です。',
            'content.string' => '文字列で入力してください。',
        ];
    }
}