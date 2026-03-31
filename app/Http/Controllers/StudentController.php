<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::withSum('courses as total_credits', 'credits')
            ->orderBy('name')
            ->get();

        return view('students.index', compact('students'));
    }

    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated());

        return to_route('students.index')->with('success', 'Thêm sinh viên thành công.');
    }
}
