<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;

class CourseController extends Controller
{
    
    public function index()
    {
        $courses = Course::all();
        return view('coursefiles.index', compact('courses'));
    }

    public function create()
    {
        return view("coursefiles.create");
    }

    public function store(Request $request)
    {
        $validatedCourse = $request->validate([
            'title'=> 'required',
        ]);

        Course::create($validatedCourse);
        return redirect()->route('courses.index');

    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $course = Course::where('id', $id)->first();
        return view('coursefiles.edit', compact('course'));
    }

    public function update(Request $request, string $id)
    {
        $validatedCourse = $request->validate([
            'title'=> 'required',
        ]);

        $course = $request->all();
        $courseTitle = Course::find($id);

        if($courseTitle)
        {
            $courseTitle->update($course);
        }

        return redirect()->route('courses.index');
    }

    public function destroy($id)
    {  
        Course::where('id', $id)->delete();
        return redirect()->route('courses.index');
    }
}
