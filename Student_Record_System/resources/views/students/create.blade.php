@extends('layouts.app')

@section('content')
    <div class="section-card p-4 p-lg-5">
        <div class="d-flex align-items-start gap-3 mb-4">
            <div class="mini-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div>
                <h2 class="h4 mb-1">Add New Student</h2>
                <p class="text-muted mb-0">Enter the student details below to create a new record.</p>
            </div>
        </div>

        <form action="{{ route('students.store') }}" method="POST">
            @include('students._form', ['submitLabel' => 'Save Student'])
        </form>
    </div>
@endsection
