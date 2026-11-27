<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return redirect('/students');
});

// List students
Route::get('/students', function () {
    return view('student.list', [
        'students' => Student::all(),
    ]);
})->name('students.index');

// Show create form (keep above /students/{id})
Route::get('/students/create', function () {
    return view('student.create');
});

// Save new student
Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student = Student::create($validated);

    return redirect()->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");
});

// View one student
Route::get('/students/{id}', function ($id) {
    return view('student.detail', [
        'student' => Student::findOrFail($id),
    ]);
});

// Show edit form
Route::get('/students/{id}/edit', function ($id) {
    return view('student.edit', [
        'student' => Student::findOrFail($id),
    ]);
});

// Update student
Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => ['required', 'email', 'max:255',
            Rule::unique('students')->ignore($student->id)],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect('/students/' . $student->id)
        ->with('success', 'Student updated successfully!');
});

// Delete student
Route::delete('/students/{id}', function ($id) {
    Student::findOrFail($id)->delete();

    return redirect('/students')
        ->with('success', 'Student deleted successfully!');
});

// ---------- Courses ----------

$courseRules = [
    'name' => 'required|string|max:255',
    'description' => 'required|string',
    'duration' => 'required|integer|min:1',
    'fee' => 'required|numeric|min:0|max:99999999.99',
    'difficulty' => 'required|in:Easy,Medium,Hard',
    'is_active' => 'required|boolean',
];

// List courses
Route::get('/courses', function () {
    return view('course.list', ['courses' => Course::all()]);
});

// Show create form (keep above /courses/{id})
Route::get('/courses/create', function () {
    return view('course.create');
});

// Save new course
Route::post('/courses', function (Request $request) use ($courseRules) {
    Course::create($request->validate($courseRules));

    return redirect('/courses')->with('success', 'Course created successfully!');
});

// View one course
Route::get('/courses/{id}', function ($id) {
    return view('course.detail', ['course' => Course::findOrFail($id)]);
});

// Show edit form
Route::get('/courses/{id}/edit', function ($id) {
    return view('course.edit', ['course' => Course::findOrFail($id)]);
});

// Update course
Route::put('/courses/{id}', function (Request $request, $id) use ($courseRules) {
    $course = Course::findOrFail($id);
    $course->update($request->validate($courseRules));

    return redirect('/courses/' . $course->id)->with('success', 'Course updated successfully!');
});

// Delete course
Route::delete('/courses/{id}', function ($id) {
    Course::findOrFail($id)->delete();

    return redirect('/courses')->with('success', 'Course deleted successfully!');
});