@extends('layouts.app')

@section('title', 'Quản lý môn học')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Quản lý môn học</h2>
            <p class="text-muted mb-0">Thêm môn học và số tín chỉ tương ứng.</p>
        </div>
        <span class="badge text-bg-success fs-6">{{ $courses->count() }} môn học</span>
    </div>

    @include('partials.alerts')

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white fw-semibold">Thêm môn học</div>
                <div class="card-body">
                    <form action="{{ route('courses.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="course_code" class="form-label">Mã môn học</label>
                            <input type="text" class="form-control" id="course_code" name="course_code" value="{{ old('course_code') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên môn học</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="credits" class="form-label">Số tín chỉ</label>
                            <input type="number" min="1" max="18" class="form-control" id="credits" name="credits" value="{{ old('credits') }}" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Lưu môn học</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Danh sách môn học</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Mã môn</th>
                                    <th>Tên môn học</th>
                                    <th>Số tín chỉ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($courses as $course)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $course->course_code }}</td>
                                        <td>{{ $course->name }}</td>
                                        <td><span class="badge text-bg-info">{{ $course->credits }} tín chỉ</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Chưa có môn học nào.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
