<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => 'required|string|min:6|unique:users',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:6',
            'repassword' => 'required|same:password',
            'cf-turnstile-response' => [new \App\Rules\Turnstile],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Vui lòng nhập tên đăng nhập!',
            'username.min' => 'Tên đăng nhập phải từ 6 ký tự trở lên!',
            'username.unique' => 'Tên đăng nhập đã tồn tại!',
            'password.required' => 'Vui lòng nhập mật khẩu!',
            'password.min' => 'Mật khẩu phải từ 6 ký tự trở lên!',
            'repassword.required' => 'Vui lòng nhập lại mật khẩu!',
            'repassword.same' => 'Mật khẩu nhập lại không khớp!',
        ];
    }
}
