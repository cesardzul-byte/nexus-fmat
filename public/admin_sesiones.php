<?php
/**
 * Supervisión de sesiones (ISS-31): el administrador consulta la agenda completa,
 * con alumno, asesor, materia, fecha, horario y estado. Solo lectura, por eso no lleva CSRF.
 */
declare(strict_types=1);

require __DIR__ . '/../app/includes/bootstrap.php';

// Solo el administrador entra: el visitante va al login y los demás roles reciben 403
requiereRol('admin');

// Mismos textos que mis_sesiones.php; la clase etiqueta-<estado> ya existe en app.css
const ESTADOS_TEXTO = [
    'pendiente' => 'Pendiente',
    'confirmada' => 'Confirmada',
    'completada' => 'Completada',
    'cancelada' => 'Cancelada',
];

$sesiones = [];
foreach (Sesion::todas() as $sesion) {
    $sesion['fecha_formato'] = (new DateTimeImmutable((string) $sesion['fecha']))->format('d/m/Y');
    $sesion['horario'] = normalizarHora((string) $sesion['hora_inicio'])
        . ' – ' . normalizarHora((string) $sesion['hora_fin']);
    $sesion['estado_texto'] = ESTADOS_TEXTO[$sesion['estado']] ?? 'Desconocido';
    $sesion['estado_clase'] = 'etiqueta-' . (string) $sesion['estado'];
    $sesiones[] = $sesion;
}

vista('admin/sesiones', [
    'titulo' => 'Sesiones',
    'sesiones' => $sesiones,
]);
