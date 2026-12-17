<!DOCTYPE html>
<html>
<head><title>Create Course</title></head>
<body>
    <h1>Create Course</h1>
    <form action="/courses" method="POST">
        @csrf
        @include('course.form')
        <button type="submit">Create Course</button>
    </form>
    <a href="/courses">Back to Courses</a>
</body>
</html>