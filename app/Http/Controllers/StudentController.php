<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $search = $request->search;

    $students = Student::where('name', 'like', "%$search%")
        ->orWhere('email', 'like', "%$search%")
        ->orWhere('course', 'like', "%$search%")
        ->orWhere('phone_number', 'like', "%$search%")
        ->orWhere('section', 'like', "%$search%")
        ->paginate(5);

    return view('students.index', compact('students'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'course' => 'required',
        'phone_number' => 'required',
        'section' => 'required',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $photopath = null;

    if ($request->hasFile('photo')) {
        $photopath = $request->file('photo')->store('students' , 'public');
    }

    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
        'phone_number' => $request->phone_number,
        'section' => $request->section,
        'photo' => $photopath
    ]);

    return redirect('/students');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required',
            'phone_number' => 'required',
            'section' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
        'phone_number' => $request->phone_number,
        'section' => $request->section
    ];

    if ($request->hasFile('photo')) {
        // Delete the old photo if it exists
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        // Store the new photo
        $data['photo'] = $request->file('photo')->store('students', 'public');
    }

    $student->update($data);

    return redirect('/students');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
            if ($student->photo) {
        Storage::disk('public')->delete($student->photo);
    }

        $student->delete();
        return redirect('/students');
    }
}
