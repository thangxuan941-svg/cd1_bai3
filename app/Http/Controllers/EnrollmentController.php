<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        $students = Student::withSum('courses as total_credits', 'credits')
            ->orderBy('name')
            ->get();

        $courses = Course::orderBy('name')->get();

        $enrollments = Enrollment::with(['student', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('students', 'courses', 'enrollments'));
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        Enrollment::create($request->validated());

        return to_route('enrollments.index')->with('success', 'Đăng ký môn học thành công.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return to_route('enrollments.index')->with('success', 'Đã hủy đăng ký môn học.');
    }
}
