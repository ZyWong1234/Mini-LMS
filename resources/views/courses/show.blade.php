<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }}</title>
</head>

<body>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
    <h1>{{ $course->title }}</h1>
    <p>{{ $course->description }}</p>
    <p>Teacher: {{ $course->teacher }}</p>
    <hr>
    <h2>Lessons</h2>
    @forelse ($course->lessons as $lesson)
    <div>
        <h3>{{ $lesson->title }}</h3>
        <p>{{ $lesson->content }}</p>
    </div>
    @empty
    <p>No lessons found</p>
    @endforelse
</body>

</html>