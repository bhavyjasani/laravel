<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all students along with their courses
        $students = Student::with('courses')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $students
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students',
            'phone' => 'nullable|string|max:20',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ]);

        // Create the student
        $student = Student::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        // Sync enrolled courses (many-to-many)
        if (isset($validated['courses'])) {
            $student->courses()->sync($validated['courses']);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Student registered successfully',
            'data' => $student->load('courses')
        ], 201); // 201 Created
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        // Return single student with registered courses
        return response()->json([
            'status' => 'success',
            'data' => $student->load('courses')
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        // Validate updates
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ]);

        // Update student details
        $student->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $student->phone,
        ]);

        // Sync courses if courses parameter is present in the request payload
        if ($request->has('courses')) {
            $student->courses()->sync($request->input('courses', []));
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Student details updated successfully',
            'data' => $student->load('courses')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Delete student
        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Student record deleted successfully'
        ], 200);
    }
}
