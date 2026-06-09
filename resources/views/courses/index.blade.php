@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Courses</h1>
            <p>Manage curriculum and academic courses</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary" style="background: var(--accent-gradient);">
            <i class="fa-solid fa-plus"></i> Create Course
        </a>
    </div>

    <div class="card">
        @if($courses->isEmpty())
            <div style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                <i class="fa-solid fa-book-open" style="font-size: 3rem; margin-bottom: 1rem; color: rgba(255,255,255,0.1);"></i>
                <p>No courses found. Click "Create Course" to add one!</p>
            </div>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Credits</th>
                            <th>Registered Students</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr>
                                <td style="font-weight: 800; color: var(--accent-primary);">{{ $course->code }}</td>
                                <td style="font-weight: 700;">{{ $course->title }}</td>
                                <td>
                                    <span class="badge badge-success">
                                        {{ $course->credits }} Credits
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-purple">
                                        <i class="fa-solid fa-user-graduate" style="font-size: 0.75rem;"></i>
                                        {{ $course->students_count }} Students
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary btn-sm" title="View Course Details">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-secondary btn-sm" title="Edit Course" style="color: var(--accent-secondary); border-color: rgba(168, 85, 247, 0.15);">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this course? Doing so will unregister all enrolled students.');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete Course">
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
