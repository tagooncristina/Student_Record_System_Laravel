@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="student_id" class="form-label">Student ID</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
            <input
                type="text"
                class="form-control @error('student_id') is-invalid @enderror"
                id="student_id"
                name="student_id"
                value="{{ old('student_id', $student->student_id ?? '') }}"
                placeholder="Enter student ID"
                required
            >
        </div>
        @error('student_id')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="full_name" class="form-label">Full Name</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input
                type="text"
                class="form-control @error('full_name') is-invalid @enderror"
                id="full_name"
                name="full_name"
                value="{{ old('full_name', $student->full_name ?? '') }}"
                placeholder="Enter full name"
                required
            >
        </div>
        @error('full_name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="course" class="form-label">Course</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-journal-bookmark"></i></span>
            <input
                type="text"
                class="form-control @error('course') is-invalid @enderror"
                id="course"
                name="course"
                value="{{ old('course', $student->course ?? '') }}"
                placeholder="Enter course"
                required
            >
        </div>
        @error('course')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="year_level" class="form-label">Year Level</label>
        <select class="form-select @error('year_level') is-invalid @enderror" id="year_level" name="year_level" required>
            <option value="">Select year level</option>
            @foreach (['1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year'] as $level)
                <option value="{{ $level }}" @selected(old('year_level', $student->year_level ?? '') === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('year_level')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="email_address" class="form-label">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input
                type="email"
                class="form-control @error('email_address') is-invalid @enderror"
                id="email_address"
                name="email_address"
                value="{{ old('email_address', $student->email_address ?? '') }}"
                placeholder="Enter email address"
                required
            >
        </div>
        @error('email_address')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4 flex-wrap">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2-circle me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x-circle me-2"></i>Cancel
    </a>
</div>
