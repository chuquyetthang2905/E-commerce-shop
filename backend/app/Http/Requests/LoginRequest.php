<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_email' => 'required|email',
            'user_password' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'user_email.required' => 'Email là bắt buộc',
            'user_email.email' => 'Email không đúng định dạng',
            'user_password.required' => 'Mật khẩu là bắt buộc',
        ];
    }
}