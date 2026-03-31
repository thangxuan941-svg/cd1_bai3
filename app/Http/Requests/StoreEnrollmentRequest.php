<?php

namespace App\Http\Requests;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id',
                Rule::unique('enrollments', 'course_id')->where(
                    fn ($query) => $query->where('student_id', $this->integer('student_id'))
                ),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $student = Student::find($this->integer('student_id'));
                $course = Course::find($this->integer('course_id'));

                if (! $student || ! $course) {
                    return;
                }

                $currentCredits = (int) $student->courses()->sum('credits');

                if ($currentCredits + (int) $course->credits > 18) {
                    $validator->errors()->add('course_id', 'Sinh viên chỉ được đăng ký tối đa 18 tín chỉ.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Vui lòng chọn sinh viên.',
            'student_id.exists' => 'Sinh viên không tồn tại.',
            'course_id.required' => 'Vui lòng chọn môn học.',
            'course_id.exists' => 'Môn học không tồn tại.',
            'course_id.unique' => 'Sinh viên đã đăng ký môn học này rồi.',
        ];
    }
}
