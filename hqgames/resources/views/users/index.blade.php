<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h1 class="mb-4">CRUD de usuarios</h1>

        {{-- Mensajes --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->create->any())
            <div class="alert alert-danger">
                @foreach ($errors->create->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @if ($errors->update->any())
            <div class="alert alert-danger">
                @foreach ($errors->update->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


        {{-- CREATE --}}
        <div class="card mb-5">
            <div class="card-header">
                <h4>Crear usuario</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Crear usuario
                    </button>
                </form>
            </div>
        </div>


        {{-- READ --}}
        <h4 class="mb-3">Usuarios registrados</h4>

        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>

                        {{-- UPDATE --}}
                        <td colspan="3">
                            <form action="{{ route('users.update', $user) }}" method="POST"
                                class="row g-2 align-items-center">

                                @csrf
                                @method('PUT')

                                <div class="col-md-4">
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $user->name }}" required>
                                </div>

                                <div class="col-md-4">
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $user->email }}" required>
                                </div>

                                <div class="col-md-4">
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Nueva contraseña (opcional)">
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        Actualizar
                                    </button>
                                </div>

                            </form>
                        </td>

                        {{-- DELETE --}}
                        <td>
                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar este usuario?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Paginación --}}
        {{ $users->links() }}

    </div>

</body>

</html>
