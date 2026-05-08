<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Empleado</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <h1>Datos del Empleado</h1>
    <p><strong>Documento:</strong> {{ $empleado->numero_documento }}</p>
    <p><strong>Nombre:</strong> {{ $empleado->nombres_apellidos }}</p>
</body>
</html>