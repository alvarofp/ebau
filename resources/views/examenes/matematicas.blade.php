<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exámenes EBAU - Matemáticas</title>
</head>
<body>
    <h1>Exámenes EBAU de Matemáticas</h1>

    <ul>
        @foreach ($examenes as $examen)
            <li>
                {{ $examen['anio'] }} - {{ $examen['convocatoria'] }}:
                <a href="{{ asset('archivos/matematicas/' . $examen['archivo']) }}" target="_blank">
                    Descargar PDF
                </a>
            </li>
        @endforeach
    </ul>
</body>
</html>
