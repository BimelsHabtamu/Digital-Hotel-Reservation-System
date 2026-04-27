<?php

return [
    'required'  => 'El campo :attribute es obligatorio.',
    'email'     => 'El campo :attribute debe ser una dirección de correo válida.',
    'min'       => [
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'max'       => [
        'string' => 'El campo :attribute no debe superar :max caracteres.',
    ],
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'unique'    => 'El :attribute ya está en uso.',
    'exists'    => 'El :attribute seleccionado no es válido.',
    'date'      => 'El campo :attribute no es una fecha válida.',
    'after'     => 'El campo :attribute debe ser una fecha posterior a :date.',
    'after_or_equal' => 'El campo :attribute debe ser una fecha igual o posterior a :date.',
    'integer'   => 'El campo :attribute debe ser un número entero.',
    'numeric'   => 'El campo :attribute debe ser un número.',
    'in'        => 'El valor seleccionado para :attribute no es válido.',
    'file'      => 'El campo :attribute debe ser un archivo.',
    'image'     => 'El campo :attribute debe ser una imagen.',
    'mimes'     => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'size'      => [
        'file' => 'El campo :attribute no debe superar :max kilobytes.',
    ],

    'attributes' => [
        'email'      => 'correo electrónico',
        'password'   => 'contraseña',
        'name'       => 'nombre',
        'check_in'   => 'fecha de entrada',
        'check_out'  => 'fecha de salida',
        'guests'     => 'huéspedes',
        'room_id'    => 'habitación',
        'amount'     => 'monto',
        'method'     => 'método de pago',
        'rating'     => 'calificación',
        'comment'    => 'comentario',
    ],
];
