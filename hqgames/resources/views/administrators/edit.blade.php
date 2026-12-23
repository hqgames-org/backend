<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit administrator</title>
</head>
<body>
    <h1>Edit administrator</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('administrators.update', $administrator) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $administrator->name) }}" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $administrator->email) }}" required>
        </div>
        <div>
            <label for="password">Password (optional)</label>
            <input id="password" name="password" type="password">
        </div>
        <button type="submit">Save</button>
    </form>

    <p><a href="{{ route('administrators.index') }}">Cancel</a></p>
</body>
</html>
