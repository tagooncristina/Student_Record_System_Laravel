@extends('layouts.app')

@section('content')
    <div class="section-card p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex align-items-start gap-3">
                <div class="mini-icon">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <h2 class="h4 mb-1">Student Details</h2>
                    <p class="text-muted mb-0">Review the selected student information.</p>
                </div>
            </div>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to List
            </a>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="field-card p-4 h-100">
                    <div class="field-label">Student ID</div>
                    <div class="fs-5 fw-semibold">{{ $student->student_id }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-card p-4 h-100">
                    <div class="field-label">Full Name</div>
                    <div class="fs-5 fw-semibold">{{ $student->full_name }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-card p-4 h-100">
                    <div class="field-label">Course</div>
                    <div class="fs-5 fw-semibold">{{ $student->course }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-card p-4 h-100">
                    <div class="field-label">Year Level</div>
                    <div class="fs-5 fw-semibold">{{ $student->year_level }}</div>
                </div>
            </div>
            <div class="col-12">
                <div class="field-card p-4 h-100">
                    <div class="field-label">Email Address</div>
                    <div class="fs-5 fw-semibold">{{ $student->email_address }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
