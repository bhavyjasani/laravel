@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Student Details</h1>
            <p>Update profile information and course enrollments for {{ $student->name }}</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card">
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Jane Doe" value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. jane.doe@example.com" value="{{ old('email', $student->email) }}" required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="e.g. +1234567890" value="{{ old('phone', $student->phone) }}">
            </div>

            <div class="form-group" style="margin-top: 2.5rem; margin-bottom: 2rem;">
                <label class="form-label">Course Registration</label>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;">Check or uncheck courses to update this student's registrations:</p>
                
                @if($courses->isEmpty())
                    <p style="color: var(--warning); font-size: 0.9rem;">
                        <i class="fa-solid fa-triangle-exclamation"></i> No courses available. Please create courses first!
                    </p>
                @else
                    <div class="checkbox-grid">
                        @foreach($courses as $course)
                            <label class="checkbox-card">
                                <input type="checkbox" name="courses[]" value="{{ $course->id }}" 
                                    {{ (is_array(old('courses')) && in_array($course->id, old('courses'))) || (!is_array(old('courses')) && $student->courses->contains($course->id)) ? 'checked' : '' }}>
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
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
