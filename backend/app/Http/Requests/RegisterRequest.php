<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_name' => 'required|string|max:100',
            'user_email' => 'required|email|max:100|unique:users,user_email',
            'user_password' => 'required|string|min:6|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'user_name.required' => 'Tên người dùng là bắt buộc',
            'user_email.required' => 'Email là bắt buộc',
            'user_email.email' => 'Email không đúng định dạng',
            'user_email.unique' => 'Email đã được sử dụng',
            'user_password.required' => 'Mật khẩu là bắt buộc',
            'user_password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'user_password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ];
    }
}