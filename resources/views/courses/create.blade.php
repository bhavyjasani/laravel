@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Create New Course</h1>
            <p>Add a new course to the curriculum</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="title" class="form-label">Course Title</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Web Development" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="code" class="form-label">Course Code</label>
                <input type="text" name="code" id="code" class="form-control" placeholder="e.g. CS-101" value="{{ old('code') }}" required>
            </div>

            <div class="form-group">
                <label for="credits" class="form-label">Credits</label>
                <input type="number" name="credits" id="credits" class="form-control" placeholder="e.g. 3" min="1" max="10" value="{{ old('credits', 3) }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" placeholder="Provide a brief course description...">{{ old('description') }}</textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 3rem;">
                <button type="submit" class="btn btn-primary" style="background: var(--accent-gradient);">
                    <i class="fa-solid fa-book-bookmark"></i> Create Course
                </button>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
