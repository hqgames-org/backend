<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrator</title>
</head>
<body>
    <h1>Administrator</h1>

    <p><strong>Name:</strong> {{ $administrator->name }}</p>
    <p><strong>Email:</strong> {{ $administrator->email }}</p>

    <p><a href="{{ route('administrators.edit', $administrator) }}">Edit</a></p>
    <p><a href="{{ route('administrators.index') }}">Back to administrators</a></p>

    <section>
        <h2>Related records</h2>
        <p>Review bombings: {{ $administrator->reviewBombings->count() }}</p>
        <p>Reviews: {{ $administrator->reviews->count() }}</p>
    </section>
</body>
</html>