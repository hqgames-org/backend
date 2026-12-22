<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrators</title>
</head>
<body>
    <h1>Administrators</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('administrators.create') }}">Create administrator</a></p>

    @if ($administrators->isEmpty())
        <p>No administrators found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($administrators as $administrator)
                    <tr>
                        <td>{{ $administrator->name }}</td>
                        <td>{{ $administrator->email }}</td>
                        <td>
                            <a href="{{ route('administrators.show', $administrator) }}">View</a>
                            <a href="{{ route('administrators.edit', $administrator) }}">Edit</a>
                            <form action="{{ route('administrators.destroy', $administrator) }}" method="POST" style="display: inline" onsubmit="return confirm('Are you sure you want to delete this administrator?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>