@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Course</h1>
            <p>Update curriculum details for {{ $course->title }}</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card">
        <form action="{{ route('courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title" class="form-label">Course Title</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Web Development" value="{{ old('title', $course->title) }}" required>
            </div>

            <div class="form-group">
                <label for="code" class="form-label">Course Code</label>
                <input type="text" name="code" id="code" class="form-control" placeholder="e.g. CS-101" value="{{ old('code', $course->code) }}" required>
            </div>

            <div class="form-group">
                <label for="credits" class="form-label">Credits</label>
                <input type="number" name="credits" id="credits" class="form-control" placeholder="e.g. 3" min="1" max="10" value="{{ old('credits', $course->credits) }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" placeholder="Provide a brief course description...">{{ old('description', $course->description) }}</textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 3rem;">
                <button type="submit" class="btn btn-primary" style="background: var(--accent-gradient);">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
