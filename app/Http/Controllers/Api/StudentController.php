<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        return Student::where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request)
    {
        $student = Student::create([
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'course' => $request->course,
        ]);

        return response()->json($student);
    }

    public function update(Request $request, $id)
    {
        $student = Student::where('user_id', $request->user()->id)->findOrFail($id);

        $student->update($request->all());

        return response()->json($student);
    }

    public function destroy(Request $request, $id)
    {
        $student = Student::where('user_id', $request->user()->id)->findOrFail($id);

        $student->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
