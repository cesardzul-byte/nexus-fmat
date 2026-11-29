<?php
/**
 * Vista del panel (public/panel.php).
 *
 * Recibe:
 * - $usuario (array): id, nombre y rol del usuario con sesión.
 * - $nombreRol (string): el rol escrito para mostrarlo ("Alumno", "Asesor", "Administrador").
 * - $conteoRoles (array|null): usuarios activos por rol; solo para el administrador.
 * - $totalMaterias (int|null): materias activas; solo para el administrador.
 */
?>
<section class="saludo">
    <span class="etiqueta etiqueta-neutra"><?= e($nombreRol) ?></span>
    <h1>Hola, <?= e($usuario['nombre']) ?></h1>
    <p class="texto-suave">¿Qué quieres hacer hoy?</p>
</section>

<?php if ($usuario['rol'] === 'alumno'): ?>
    <div class="rejilla-tarjetas">
        <article class="tarjeta">
            <h2 class="tarjeta-titulo">Buscar asesoría por materia</h2>
            <p class="texto-suave">Revisa qué asesores dan la materia que necesitas y sus horarios.</p>
            <a class="boton boton-destacado" href="<?= e(url()) ?>">Buscar materia</a>
        </article>
        <!-- ===== ISS-19 · Acceso a mis sesiones (P2) ===== -->
        <article class="tarjeta">
            <h2 class="tarjeta-titulo">Mis sesiones</h2>
            <p class="texto-suave">Consulta tus próximas asesorías y revisa tu historial.</p>
            <a class="boton boton-secundario" href="<?= e(url('mis_sesiones.php')) ?>">Ver mis sesiones</a>
        </article>
    </div>

<?php elseif ($usuario['rol'] === 'asesor'): ?>
    <div class="rejilla-tarjetas">
        <article class="tarjeta">
            <h2 class="tarjeta-titulo">Mis materias</h2>
            <p class="texto-suave">Elige las materias en las que das asesoría.</p>
            <a class="boton boton-secundario" href="<?= e(url('mis_materias.php')) ?>">Ver mis materias</a>
        </article>
        <article class="tarjeta">
            <h2 class="tarjeta-titulo">Mi disponibilidad</h2>
            <p class="texto-suave">Publica los días y horas en que puedes dar asesoría.</p>
            <a class="boton boton-destacado" href="<?= e(url('disponibilidad.php')) ?>">Ver mi disponibilidad</a>
        </article>
        <!-- ===== ISS-19 · Acceso a solicitudes y sesiones (P2) ===== -->
        <article class="tarjeta">
            <h2 class="tarjeta-titulo">Solicitudes y sesiones</h2>
            <p class="texto-suave">Confirma solicitudes, administra tus asesorías y consulta el historial.</p>
            <a class="boton boton-secundario" href="<?= e(url('mis_sesiones.php')) ?>">Ver solicitudes y sesiones</a>
        </article>
    </div>

<?php elseif ($usuario['rol'] === 'admin'): ?>
    <h2>Resumen</h2>
    <div class="rejilla-estadisticas">
        <article class="tarjeta tarjeta-estadistica">
            <p class="estadistica-numero"><?= e($conteoRoles['alumno']) ?></p>
            <p class="estadistica-etiqueta">Alumnos</p>
        </article>
        <article class="tarjeta tarjeta-estadistica">
            <p class="estadistica-numero"><?= e($conteoRoles['asesor']) ?></p>
            <p class="estadistica-etiqueta">Asesores</p>
        </article>
        <article class="tarjeta tarjeta-estadistica">
            <p class="estadistica-numero"><?= e($conteoRoles['admin']) ?></p>
            <p class="estadistica-etiqueta">Administradores</p>
        </article>
        <article class="tarjeta tarjeta-estadistica">
            <p class="estadistica-numero"><?= e($totalMaterias) ?></p>
            <p class="estadistica-etiqueta">Materias activas</p>
        </article>
    </div>

    <h2 class="titulo-administracion">Administración</h2>
    <div class="rejilla-tarjetas">
        <article class="tarjeta">
            <h3 class="tarjeta-titulo">Materias</h3>
            <p class="texto-suave">Crea, edita, desactiva y vuelve a activar las materias del catálogo.</p>
            <a class="boton boton-destacado" href="<?= e(url('admin_materias.php')) ?>">Administrar materias</a>
        </article>
        <!-- ===== ISS-23 · Acceso a administración de usuarios (P2) ===== -->
        <article class="tarjeta">
            <h3 class="tarjeta-titulo">Usuarios</h3>
            <p class="texto-suave">Consulta las cuentas registradas, corrige sus datos y administra su acceso.</p>
            <a class="boton boton-secundario" href="<?= e(url('admin_usuarios.php')) ?>">Administrar usuarios</a>
        </article>
        <!-- ===== ISS-31 · Supervisión de sesiones (P1) ===== -->
        <article class="tarjeta">
            <h3 class="tarjeta-titulo">Sesiones</h3>
            <p class="texto-suave">Supervisa la agenda completa: quién pidió cada asesoría, con quién y en qué estado está.</p>
            <a class="boton boton-secundario" href="<?= e(url('admin_sesiones.php')) ?>">Ver sesiones</a>
        </article>
        <article class="tarjeta">
            <h3 class="tarjeta-titulo">Estadísticas</h3>
            <p class="texto-suave">Revisa cuántas asesorías se piden, se completan y se cancelan, y qué materias tienen más demanda.</p>
            <a class="boton boton-secundario" href="<?= e(url('estadisticas.php')) ?>">Ver estadísticas</a>
        </article>
    </div>
<?php endif; ?>
