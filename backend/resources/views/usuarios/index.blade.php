<!DOCTYPE html>
<html>
<head>
    <title>Usuarios - FeedYou</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 12px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Lista de Usuarios</h1>
    <table>
        <thead>
            <tr>
                <th>Nombre de Usuario</th>
                <th>Correo</th>
                <th>Primer Nombre</th>
                <th>Primer Apellido</th>
                <th>Género</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nombre_usuario }}</td>
                    <td>{{ $usuario->correo }}</td>
                    <td>{{ $usuario->primer_nombre }}</td>
                    <td>{{ $usuario->primer_apellido }}</td>
                    <td>{{ $usuario->genero }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
