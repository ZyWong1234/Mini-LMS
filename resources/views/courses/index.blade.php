<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
</head>

<body>
    <h1>Available Courses</h1>
    @foreach($courses as $course)
    <div>
        <h2><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></h2>
        <p>{{ $course->description }}</p>
        <p>Teacher: {{ $course->teacher }}</p>
    </div>
    @endforeach
</body>

</html>