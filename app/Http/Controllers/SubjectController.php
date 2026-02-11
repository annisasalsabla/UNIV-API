<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class SubjectController extends Controller
{
    // GET ALL SUBJECTS
    public function index()
    {
        $subjects = Subject::orderBy('name', 'asc')->get();

        return response()->json([
            'status' => true,
            'data'   => $subjects
        ], 200);
    }

    // CREATE SUBJECT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'    => 'required|string|max:10|unique:subjects,code',
            'name'    => 'required|string|max:100',
            'credits' => 'required|integer|min:1|max:10'
        ]);

        $subject = Subject::create($validated);

        return response()->json([
            'status' => true,
            'message'=> 'Subject created successfully',
            'data'   => $subject
        ], 201);
    }

    // UPDATE SUBJECT
    public function update(Request $request, $id)
    {
        try {
            $subject = Subject::findOrFail($id);

            $validated = $request->validate([
                'code'    => 'required|string|max:10|unique:subjects,code,' . $id,
                'name'    => 'required|string|max:100',
                'credits' => 'required|integer|min:1|max:10'
            ]);

            $subject->update($validated);

            return response()->json([
                'status' => true,
                'message'=> 'Subject updated successfully',
                'data'   => $subject
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Subject not found'
            ], 404);
        }
    }

    // DELETE SUBJECT
    public function destroy($id)
    {
        try {
            Subject::findOrFail($id)->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Subject deleted successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Subject not found'
            ], 404);
        }
    }
}
