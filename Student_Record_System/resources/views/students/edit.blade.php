@extends('layouts.app')

@section('content')
    <div class="section-card p-4 p-lg-5">
        <div class="d-flex align-items-start gap-3 mb-4">
            <div class="mini-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h2 class="h4 mb-1">Edit Student</h2>
                <p class="text-muted mb-0">Update the information for this student record.</p>
            </div>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @method('PUT')
            @include('students._form', ['submitLabel' => 'Update Student'])
        </form>
    </div>
@endsection
