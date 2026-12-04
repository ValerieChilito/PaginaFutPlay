<?php

return [
    'premio' => ['min' => 2000000, 'max' => 10000000],
    'arbitro' => ['min' => 1800000, 'max' => 4200000],
    'entrenador' => ['min' => 1200000, 'max' => 4200000],
    'fechas' => ['min' => '2026-01-01', 'max' => '2027-12-31'],
    'cupos' => ['min' => 2, 'max' => 16],
    'codigo_administrador' => env('CODIGO_ADMIN'),
    'api' => ['horas' => 12],
    'bloqueo' => ['intentos' => 3, 'minutos' => 15],
];
