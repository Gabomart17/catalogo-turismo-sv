<?php

namespace App\Models;

class Lugar
{
    // Este método va a leer el JSON y devolver un array de lugares
    public static function all()
    {
        // storage_path() es una función de Laravel que arma la ruta completa
        // hacia la carpeta storage/, sin que tengamos que escribirla a mano
        $ruta = storage_path('app/data/lugares.json');

        // file_get_contents lee el archivo completo como texto plano
        $json = file_get_contents($ruta);

        // json_decode convierte ese texto en arrays/objetos de PHP.
        // El "true" le dice que lo devuelva como array asociativo
        // (en vez de objetos stdClass), que es más cómodo de recorrer.
        $lugares = json_decode($json, true);

        return $lugares;
    }

    // Este método va a buscar UN solo lugar según su id
    public static function find($id)
    {
        $lugares = self::all(); // reusamos el método de arriba

        // array_filter recorre el array y se queda solo con lo que
        // cumpla la condición del "function". Como los ids son únicos,
        // en teoría solo va a quedar un elemento (o ninguno).
        $encontrados = array_filter($lugares, function ($lugar) use ($id) {
            return $lugar['id'] == $id;
        });

        // array_filter devuelve el array con las mismas llaves (índices)
        // que tenía antes de filtrar, así que usamos array_values()
        // para "reindexarlo" desde 0. Y con [0] agarramos el primero.
        // Si no encontró nada, devolvemos null.
        return count($encontrados) > 0 ? array_values($encontrados)[0] : null;
    }
}
