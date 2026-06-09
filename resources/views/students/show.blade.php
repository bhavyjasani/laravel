@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Student Profile</h1>
            <p>Detailed view and registered courses for {{ $student->name }}</p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary" style="background: var(--accent-gradient);">
                <i class="fa-solid fa-pen"></i> Edit Profile
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="detail-grid">
        <!-- Profile Info Card -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                <i class="fa-solid fa-address-card" style="color: var(--accent-primary); margin-right: 0.5rem;"></i>
                Information
            </h2>
            
            <div class="detail-label">Full Name</div>
            <div class="detail-value">{{ $student->name }}</div>
            
            <div class="detail-label">Email Address</div>
            <div class="detail-value">{{ $student->email }}</div>
            
            <div class="detail-label">Phone Number</div>
            <div class="detail-value">{{ $student->phone ?? 'Not Provided' }}</div>

            <div class="detail-label">Registered Date</div>
            <div class="detail-value" style="margin-bottom: 0;">{{ $student->created_at->format('M d, Y \a\t h:i A') }}</div>
        </div>

        <!-- Course Registrations Card -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                <i class="fa-solid fa-book-open" style="color: var(--accent-secondary); margin-right: 0.5rem;"></i>
                Enrolled Courses ({{ $student->courses->count() }})
            </h2>

            @if($student->courses->isEmpty())
                <div style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 2.5rem; margin-bottom: 1rem; color: rgba(255,255,255,0.05);"></i>
                    <p>This student is not registered in any courses.</p>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($student->courses as $course)
                        <div style="background-color: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4 style="font-size: 0.95rem; font-weight: 700;">{{ $course->title }}</h4>
                                <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">{{ $course->code }}</span>
                            </div>
                            <span class="badge badge-indigo">{{ $course->credits }} Credits</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
