@extends('layouts.app')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="info-card p-4 h-100">
                <div class="d-flex align-items-start gap-3">
                    <div class="mini-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <p class="text-muted text-uppercase small fw-semibold mb-2">Overview</p>
                        <h2 class="h4 mb-2">Student Directory</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="info-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted text-uppercase small fw-semibold mb-2">Total Students</p>
                    <div class="display-6 fw-bold">{{ $students->count() }}</div>
                </div>
                <span class="soft-badge">
                    <i class="bi bi-person-vcard-fill"></i>
                    Active Records
                </span>
            </div>
        </div>
    </div>

    <div class="section-card p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <h3 class="h5 mb-1">Student Records</h3>
                <p class="text-muted mb-0">A complete list of saved student information.</p>
            </div>
            <span class="soft-badge">
                <i class="bi bi-shield-check"></i>
                Admin Access
            </span>
        </div>

        <div class="table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Email Address</th>
                            <th class="text-end actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="fw-semibold">{{ $student->student_id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $student->full_name }}</div>
                                </td>
                                <td>{{ $student->course }}</td>
                                <td>{{ $student->year_level }}</td>
                                <td>{{ $student->email_address }}</td>
                                <td class="text-end actions-col">
                                    <div class="action-group">
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash3 me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x d-block fs-2 mb-2"></i>
                                    No student records found. Add your first student to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
