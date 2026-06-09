@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Students</h1>
            <p>Manage registered students and their course enrollments</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Register Student
        </a>
    </div>

    <div class="card">
        @if($students->isEmpty())
            <div style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                <i class="fa-solid fa-user-slash" style="font-size: 3rem; margin-bottom: 1rem; color: rgba(255,255,255,0.1);"></i>
                <p>No students found. Click "Register Student" to add one!</p>
            </div>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Enrolled Courses</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td style="font-weight: 700; color: var(--text-main);">{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone ?? 'N/A' }}</td>
                                <td>
                                    <div class="pill-list">
                                        @forelse($student->courses as $course)
                                            <span class="badge badge-indigo">
                                                <i class="fa-solid fa-book" style="font-size: 0.7rem;"></i>
                                                {{ $course->code }}
                                            </span>
                                        @empty
                                            <span class="badge badge-purple" style="background-color: rgba(255,255,255,0.03); color: var(--text-muted); border: 1px solid rgba(255,255,255,0.05);">No Courses</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                        <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary btn-sm" title="View Student">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-secondary btn-sm" title="Edit Student" style="color: var(--accent-primary); border-color: rgba(99, 102, 241, 0.15);">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete Student">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
