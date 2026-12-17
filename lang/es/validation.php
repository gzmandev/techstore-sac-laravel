<?php

/*
 | Mensajes de validación en español (solo las reglas que usa el proyecto).
 | Laravel los toma automáticamente porque APP_LOCALE=es.
 */
return [
    'required'  => 'El campo :attribute es obligatorio.',
    'string'    => 'El campo :attribute debe ser texto.',
    'email'     => 'Ingresa un correo electrónico válido.',
    'unique'    => 'Ya existe un registro con este :attribute.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'numeric'   => 'El campo :attribute debe ser un número.',
    'integer'   => 'El campo :attribute debe ser un número entero.',
    'in'        => 'El valor seleccionado en :attribute no es válido.',
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string'  => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser como mínimo :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],

    // Nombres amigables de los campos
    'attributes' => [
        'name'      => 'nombre',
        'email'     => 'correo electrónico',
        'password'  => 'contraseña',
        'codigo'    => 'código',
        'nombre'    => 'nombre',
        'categoria' => 'categoría',
        'precio'    => 'precio',
        'stock'     => 'stock',
        'estado'    => 'estado',
    ],
];
