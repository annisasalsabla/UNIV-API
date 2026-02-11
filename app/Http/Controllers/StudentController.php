<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class StudentController extends Controller
{
    // GET ALL STUDENTS WITH PAGINATION
    public function index(Request $request)
{
    $perPage = $request->get('per_page', 10);

    $students = Student::with('semester:id,name')
        ->paginate($perPage);

    return response()->json([
        'status' => true,
        'message' => 'Students retrieved successfully',
        'meta' => [
            'current_page' => $students->currentPage(),
            'per_page' => $students->perPage(),
            'total' => $students->total(),
            'last_page' => $students->lastPage(),
        ],
        'data' => $students->getCollection()->map(function ($student) {
            return [
                'id' => $student->id,
                'nim' => $student->nim,
                'name' => $student->name,
                'gender' => $student->gender,
                'semester' => $student->semester ? [
                    'id' => $student->semester->id,
                    'name' => $student->semester->name,
                ] : null
            ];
        })
    ], 200);
}


    // CREATE STUDENT
    public function store(Request $request)
{
    $validated = $request->validate([
        'nim' => 'required|string|max:10|unique:students,nim',
        'name' => 'required|string|max:150',
        'gender' => 'required|in:L,P',
        'semester_id' => 'required|exists:semesters,id'
    ]);

    $student = Student::create($validated);

    return response()->json([
        'status' => true,
        'message' => 'Student created successfully',
        'data' => [
            'id' => $student->id,
            'nim' => $student->nim,
            'name' => $student->name,
            'gender' => $student->gender,
            'semester_id' => $student->semester_id
        ]
    ], 201);
}


    // SHOW STUDENT DETAIL
    public function show($id)
    {
        try {
            $student = Student::with('semester:id,name')->findOrFail($id);

            return response()->json([
                'status' => true,
                'message' => 'Student retrieved successfully',
                'data' => [
                    'id' => $student->id,
                    'nim' => $student->nim,
                    'name' => $student->name,
                    'gender' => $student->gender,
                    'semester' => $student->semester ? [
                        'id' => $student->semester->id,
                        'name' => $student->semester->name
                    ] : null
                ]
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // UPDATE STUDENT
    public function update(Request $request, $id)
    {
        try {
            $student = Student::findOrFail($id);

            $student->update($request->only([
                'name',
                'gender',
                'semester_id'
            ]));

            return response()->json([
                'status' => true,
                'message' => 'Student updated successfully',
                'data' => [
                    'id' => $student->id,
                    'nim' => $student->nim,
                    'name' => $student->name,
                    'gender' => $student->gender,
                    'semester_id' => $student->semester_id
                ]
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // DELETE STUDENT
    public function destroy($id)
    {
        try {
            $student = Student::findOrFail($id);
            $student->delete();

            return response()->json([
                'status' => true,
                'message' => 'Student deleted successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete student',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
