@extends('layouts.app')

@section('title', 'Đăng ký môn học')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Đăng ký môn học</h2>
            <p class="text-muted mb-0">Áp dụng quy tắc không trùng môn và tối đa 18 tín chỉ cho mỗi sinh viên.</p>
        </div>
        <span class="badge text-bg-dark fs-6">{{ $enrollments->count() }} lượt đăng ký</span>
    </div>

    @include('partials.alerts')

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white fw-semibold">Form đăng ký</div>
                <div class="card-body">
                    @if ($students->isEmpty() || $courses->isEmpty())
                        <div class="alert alert-warning mb-0">
                            Cần thêm <strong>sinh viên</strong> và <strong>môn học</strong> trước khi đăng ký.
                        </div>
                    @else
                        <form action="{{ route('enrollments.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="student_id" class="form-label">Chọn sinh viên</label>
                                <select name="student_id" id="student_id" class="form-select" required>
                                    <option value="">-- Chọn sinh viên --</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                            {{ $student->student_code }} - {{ $student->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="course_id" class="form-label">Chọn môn học</label>
                                <select name="course_id" id="course_id" class="form-select" required>
                                    <option value="">-- Chọn môn học --</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                            {{ $course->course_code }} - {{ $course->name }} ({{ $course->credits }} tín chỉ)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Đăng ký môn</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Tổng tín chỉ mỗi sinh viên</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã SV</th>
                                    <th>Họ tên</th>
                                    <th>Tổng tín chỉ</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $student)
                                    @php $credits = $student->total_credits ?? 0; @endphp
                                    <tr>
                                        <td>{{ $student->student_code }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $credits }}</td>
                                        <td>
                                            <span class="badge {{ $credits >= 18 ? 'text-bg-danger' : 'text-bg-success' }}">
                                                {{ $credits >= 18 ? 'Đã đủ giới hạn' : 'Còn có thể đăng ký' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Chưa có dữ liệu sinh viên.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Danh sách đăng ký</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Sinh viên</th>
                            <th>Môn học</th>
                            <th>Tín chỉ</th>
                            <th>Thời gian</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $enrollment->student->name }}</strong><br>
                                    <small class="text-muted">{{ $enrollment->student->student_code }}</small>
                                </td>
                                <td>{{ $enrollment->course->name }}</td>
                                <td>{{ $enrollment->course->credits }}</td>
                                <td>{{ $enrollment->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn hủy đăng ký này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hủy</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Chưa có lượt đăng ký nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
