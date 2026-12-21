<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class ExamenController extends Controller
{
    public function matematicas()
    {
        $directorio = public_path('archivos/matematicas');

        $examenes = collect(File::glob($directorio . '/*.pdf'))
            ->map(function (string $ruta) {
                $archivo = basename($ruta);

                if (preg_match('/_([^_]+)_(\d{4})\.pdf$/i', $archivo, $coincidencias)) {
                    $convocatoria = ucfirst(strtolower($coincidencias[1]));
                    $anio = (int) $coincidencias[2];
                } else {
                    $convocatoria = pathinfo($archivo, PATHINFO_FILENAME);
                    $anio = 0;
                }

                return [
                    'anio' => $anio,
                    'convocatoria' => $convocatoria,
                    'archivo' => $archivo,
                ];
            })
            ->sortByDesc(fn (array $examen) => [$examen['anio'], $examen['convocatoria']])
            ->values();

        return view('examenes.matematicas', compact('examenes'));
    }
}
