<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $request->user()->courses;
        }

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        // Admin: all courses. Normal user: only their own courses.
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        if ($search !== '') {
            $query->where('courses.name', 'like', '%' . $search . '%');
        }

        return response()->json($query->latest('courses.created_at')->get());
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Request $request, Course $course)
    {
        $this->checkOwnership($request, $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Request $request, Course $course)
    {
        $this->checkOwnership($request, $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        $this->checkOwnership($request, $course);

        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Request $request, Course $course)
    {
        $this->checkOwnership($request, $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function checkOwnership(Request $request, Course $course): void
    {
        if ($request->user()->role === 'admin') {
            return;
        }

        abort_unless($course->user_id === $request->user()->id, 403);
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|max:99999999.99',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}