<?php
/**
 * Vista de supervisión de sesiones (public/admin_sesiones.php, ISS-31).
 *
 * Recibe:
 * - $sesiones: todas las sesiones con alumno, asesor, materia, fecha_formato, horario,
 *   estado_texto y estado_clase listos para mostrar.
 */
?>
<section class="seccion">
    <h1>Sesiones</h1>
    <p class="texto-suave">Agenda completa de asesorías, de la más reciente a la más antigua. Incluye las canceladas como historial.</p>
</section>

<section class="seccion">
    <?php if ($sesiones === []): ?>
        <div class="alerta alerta-info" role="status">Todavía no hay sesiones registradas.</div>
    <?php else: ?>
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Alumno</th>
                        <th scope="col">Asesor</th>
                        <th scope="col">Materia</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Horario</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sesiones as $sesion): ?>
                        <tr>
                            <td><?= e($sesion['alumno']) ?></td>
                            <td><?= e($sesion['asesor']) ?></td>
                            <td><?= e($sesion['materia']) ?></td>
                            <td><?= e($sesion['fecha_formato']) ?></td>
                            <td><?= e($sesion['horario']) ?></td>
                            <td><span class="etiqueta <?= e($sesion['estado_clase']) ?>"><?= e($sesion['estado_texto']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
