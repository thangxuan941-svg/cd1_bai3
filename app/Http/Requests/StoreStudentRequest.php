<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_code' => ['required', 'string', 'max:20', 'unique:students,student_code'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:students,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_code.required' => 'Vui lòng nhập mã sinh viên.',
            'student_code.unique' => 'Mã sinh viên đã tồn tại.',
            'name.required' => 'Vui lòng nhập họ tên sinh viên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại.',
        ];
    }
}
