<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lugar;

class LugarController extends Controller
{
    public function index()
    {
        $lugares = Lugar::all();

        // view() busca el archivo resources/views/lugares/index.blade.php
        // (el punto reemplaza la "/" en la ruta de carpetas)
        // y el segundo argumento es un array con los datos que le pasamos a la vista
        return view('lugares.index', [
            'lugares' => $lugares
        ]);
    }
    public function show($id)
    {
        // Laravel nos pasa automáticamente el valor de {id} de la ruta
        // como parámetro de esta función, porque coincide el nombre.
        $lugar = Lugar::find($id);

        // Si no existe ese id, Laravel tiene un helper para mostrar
        // automáticamente una página de error 404 (no encontrado).
        if (!$lugar) {
            abort(404);
        }

        return view('lugares.show', [
            'lugar' => $lugar
        ]);
    }

    public function contacto()
    {
        // Solo muestra el formulario vacío
        return view('lugares.contacto');
    }

    public function enviarContacto(Request $request)
    {
        // $request contiene todo lo que el usuario escribió en el formulario.
        // ->input('nombre') saca el valor del campo que se llame "nombre" en el HTML.
        $nombre = $request->input('nombre');
        $email = $request->input('email');
        $mensaje = $request->input('mensaje');

        // Por ahora, mientras aprendemos, simplemente lo mandamos de vuelta
        // a la vista de confirmación con esos datos, para comprobar que
        // el envío funcionó. Más adelante esto se podría guardar en BD
        // o mandar por correo — pero eso ya sale del alcance de esta tarea.
        return view('lugares.contacto-confirmacion', [
            'nombre' => $nombre,
            'email' => $email,
            'mensaje' => $mensaje
        ]);
    }
}
