<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $allStudent = Student::with('course')->get();
        return view('studentfiles.index', compact('allStudent'));
    }

    public function create()
    {
        $course = Course::all();
        return view('studentfiles.create', compact('course'));
    }
    
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'student_name' => 'required|max:255',
            'email' => 'required|email|unique:users',
        ]);

        $student = Student::create($validateData);  
        $student->course()->attach($request->courses);

        return redirect()->route('student.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        
        $student = Student::with('course')->find($id);
        $courses = Course::all();

        return view('studentfiles.edit', compact('student','courses'));
    }

    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'student_name' => 'required|max:255',
            'email' => 'required|email|unique:users',
        ]);

        $student = Student::find($id);

        $student->update([
            'student_name'=> $request->student_name,
            'email'=> $request->email,
        ]);

        $student->course()->sync($request->courses);

        return redirect()->route('student.index');  
    }

    public function destroy(string $id)
    {
        $student = Student::find($id);
        $courseToDetach = Course::where('id', $id)->first();
        Student::where('id', $id)->delete();

        if ($courseToDetach) {
            $student->course()->detach($courseToDetach->id);
        }

        return redirect()->route('student.index');
    }
}
