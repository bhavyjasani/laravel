@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Course Details</h1>
            <p>Detailed view and enrolled students for {{ $course->title }}</p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-primary" style="background: var(--accent-gradient);">
                <i class="fa-solid fa-pen"></i> Edit Course
            </a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="detail-grid">
        <!-- Course Info Card -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                <i class="fa-solid fa-book" style="color: var(--accent-primary); margin-right: 0.5rem;"></i>
                Information
            </h2>
            
            <div class="detail-label">Course Title</div>
            <div class="detail-value">{{ $course->title }}</div>
            
            <div class="detail-label">Course Code</div>
            <div class="detail-value" style="font-weight: 800; color: var(--accent-primary);">{{ $course->code }}</div>
            
            <div class="detail-label">Credits</div>
            <div class="detail-value">
                <span class="badge badge-success">{{ $course->credits }} Credits</span>
            </div>

            <div class="detail-label">Description</div>
            <div class="detail-value" style="font-size: 0.95rem; line-height: 1.6; color: var(--text-muted); font-weight: 400; margin-bottom: 1.5rem;">
                {{ $course->description ?? 'No description provided.' }}
            </div>

            <div class="detail-label">Created Date</div>
            <div class="detail-value" style="margin-bottom: 0;">{{ $course->created_at->format('M d, Y \a\t h:i A') }}</div>
        </div>

        <!-- Enrolled Students Card -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                <i class="fa-solid fa-user-graduate" style="color: var(--accent-secondary); margin-right: 0.5rem;"></i>
                Enrolled Students ({{ $course->students->count() }})
            </h2>

            @if($course->students->isEmpty())
                <div style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 2.5rem; margin-bottom: 1rem; color: rgba(255,255,255,0.05);"></i>
                    <p>No students are currently registered in this course.</p>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($course->students as $student)
                        <div style="background-color: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4 style="font-size: 0.95rem; font-weight: 700;">{{ $student->name }}</h4>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $student->email }}</span>
                            </div>
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.8rem; font-size: 0.75rem;">
                                View Profile
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
