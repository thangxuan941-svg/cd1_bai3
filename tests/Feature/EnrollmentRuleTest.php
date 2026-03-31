<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_register_the_same_course_twice(): void
    {
        $student = Student::create([
            'student_code' => 'SV001',
            'name' => 'Nguyen Van A',
            'email' => 'a@example.com',
        ]);

        $course = Course::create([
            'course_code' => 'MH001',
            'name' => 'Lap trinh Web',
            'credits' => 3,
        ]);

        $this->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
        ])->assertRedirect(route('enrollments.index'));

        $this->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
        ])->assertSessionHasErrors('course_id');

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_student_cannot_exceed_18_credits(): void
    {
        $student = Student::create([
            'student_code' => 'SV002',
            'name' => 'Tran Thi B',
            'email' => 'b@example.com',
        ]);

        $firstCourse = Course::create([
            'course_code' => 'MH002',
            'name' => 'Co so du lieu',
            'credits' => 10,
        ]);

        $secondCourse = Course::create([
            'course_code' => 'MH003',
            'name' => 'Mang may tinh',
            'credits' => 9,
        ]);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $firstCourse->id,
        ]);

        $this->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'course_id' => $secondCourse->id,
        ])->assertSessionHasErrors('course_id');

        $this->assertDatabaseCount('enrollments', 1);
    }
}
