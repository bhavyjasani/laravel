@extends('layouts.app')

@section('title', 'Register Student')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Register New Student</h1>
            <p>Add a new student to the academy and enroll them in courses</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Jane Doe" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. jane.doe@example.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="e.g. +1234567890" value="{{ old('phone') }}">
            </div>

            <div class="form-group" style="margin-top: 2.5rem; margin-bottom: 2rem;">
                <label class="form-label">Course Registration</label>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;">Select the courses this student will be registered in:</p>
                
                @if($courses->isEmpty())
                    <p style="color: var(--warning); font-size: 0.9rem;">
                        <i class="fa-solid fa-triangle-exclamation"></i> No courses available. Please create courses first!
                    </p>
                @else
                    <div class="checkbox-grid">
                        @foreach($courses as $course)
                            <label class="checkbox-card">
                                <input type="checkbox" name="courses[]" value="{{ $course->id }}" 
                                    {{ is_array(old('courses')) && in_array($course->id, old('courses')) ? 'checked' : '' }}>
                                <div class="checkbox-card-info">
                                    <span class="checkbox-card-title">{{ $course->title }}</span>
                                    <span class="checkbox-card-sub">{{ $course->code }} • {{ $course->credits }} Credits</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 3rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-user-check"></i> Register Student
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
