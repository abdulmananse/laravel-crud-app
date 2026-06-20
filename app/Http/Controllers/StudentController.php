<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Hobby;
use App\Models\HobbyStudent;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {

        //$teachers = Teacher::with('students')->get();
        //dd($teachers->toArray());

        $students = Student::with('teacher', 'hobbies')->orderBy('id', 'desc')->get();
        
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $hobbies = Hobby::all();
        return view('students.create', compact('hobbies'));
    }

    public function store(StudentRequest $request)
    {
        $student = Student::create($request->validated());

        //dd($request->hobby_ids);

        // foreach ($request->hobby_ids as $hobbyId) {
        //     HobbyStudent::create([
        //         'student_id' => $student->id,
        //         'hobby_id' => $hobbyId,
        //     ]);
        // }

        $student->hobbies()->attach($request->hobby_ids);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    public function edit(Student $student)
    {
        $hobbies = Hobby::all();
        $student->hobby_ids = $student->hobbies->pluck('id');
        
        return view('students.edit', compact('student', 'hobbies'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $student->hobbies()->sync($request->hobby_ids);
        $student->update($request->validated());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }


}
