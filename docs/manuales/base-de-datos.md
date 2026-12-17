# Base de datos — Nexus FMAT

Sección de base de datos para el manual técnico (ISS-34). Describe cómo instalar la base `nexus_fmat`, cómo se relacionan sus siete tablas, cómo comprobar que los datos demo y las estadísticas (RF-17) son correctos, y cómo respaldar y restaurar.

Los nombres de tablas, columnas, claves y restricciones son los de `database/schema.sql`.

---

## 1. Instalación en una instancia de prueba

> ⚠️ **Advertencia: `schema.sql` borra la base.** Su primera línea es `DROP DATABASE IF EXISTS nexus_fmat;`. Si se importa sobre una instalación en uso, **se pierden todas las cuentas, sesiones y reseñas creadas desde la aplicación**. Antes de reimportar, haz un respaldo (§5).

**Requisitos:** XAMPP con MySQL/MariaDB encendido desde el panel de control. Las credenciales por defecto (usuario `root` sin contraseña) son las de `app/config/config.example.php`.

Los archivos **se importan en este orden**:

| Orden | Archivo | Qué hace |
|---|---|---|
| 1 | `database/schema.sql` | Borra y crea la base `nexus_fmat` (`utf8mb4`) con sus siete tablas, claves y restricciones. |
| 2 | `database/seed.sql` | Inserta los datos demo: 6 licenciaturas, 10 materias, 7 cuentas, 7 asignaciones asesor–materia, 7 bloques de disponibilidad, 8 sesiones y 3 reseñas. |

El orden importa. `seed.sql` empieza con `USE nexus_fmat;` y falla si la base no existe todavía. Además, sus `INSERT` apuntan a filas que ya deben existir. Por ejemplo, una sesión necesita al alumno, al asesor y la materia. Las claves foráneas rechazan cualquier fila que apunte a algo que no existe.

### Opción A · phpMyAdmin

1. Abrir <http://localhost/phpmyadmin>.
2. Pestaña **Importar** → *Seleccionar archivo* → `database/schema.sql` → **Importar**.
3. Repetir con `database/seed.sql`.
4. En el panel izquierdo debe aparecer `nexus_fmat` con siete tablas.

### Opción B · Shell de XAMPP

En el panel de XAMPP, botón **Shell**:

```bash
cd C:/xampp/htdocs/nexus-fmat
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql
```

`mysql -u root` se conecta como `root`, y `<` le pasa el contenido del archivo como si se escribiera a mano. Si no hay salida, todo salió bien.

### Cuentas demo

Todas usan la contraseña **`Demo1234`**.

| Rol | Cuentas |
|---|---|
| admin | `ana.martinez@demo.uady.mx` |
| asesor | `luis.hernandez@demo.uady.mx`, `laura.ramirez@demo.uady.mx`, `pedro.sanchez@demo.uady.mx` |
| alumno | `juan.perez@demo.uady.mx`, `maria.gonzalez@demo.uady.mx`, `carlos.rodriguez@demo.uady.mx` |

---

## 2. Las siete tablas y sus relaciones

![Diagrama ER](../diagramas/diagrama_er.png)

| Tabla | Clave primaria | Claves foráneas | Únicas y CHECK |
|---|---|---|---|
| `licenciaturas` | `id` | — | `uq_licenciaturas_nombre` (`nombre`) |
| `materias` | `id` | — | `uq_materias_clave` (`clave`) |
| `usuarios` | `id` | `licenciatura_id` → `licenciaturas.id` (`fk_usuarios_licenciatura`, RESTRICT) | `uq_usuarios_correo`, `uq_usuarios_matricula`; `chk_usuarios_semestre` (1–9); `chk_usuarios_matricula`, `chk_usuarios_licenciatura` y `chk_usuarios_semestre_rol`: alumno y asesor deben tener matrícula, licenciatura y semestre, y el admin puede dejarlos en `NULL` |
| `asesor_materia` | (`asesor_id`, `materia_id`) | `asesor_id` → `usuarios.id` (`fk_asesor_materia_asesor`, RESTRICT); `materia_id` → `materias.id` (`fk_asesor_materia_materia`, RESTRICT) | La clave compuesta impide asignar dos veces la misma materia al mismo asesor |
| `disponibilidad` | `id` | (`asesor_id`, `materia_id`) → `asesor_materia` (`fk_disponibilidad_asesor_materia`, **CASCADE**) | `chk_disponibilidad_hora` (`hora_inicio < hora_fin`); `chk_disponibilidad_dia` (1 = lunes … 6 = sábado) |
| `sesiones` | `id` | `alumno_id` → `usuarios.id` (`fk_sesiones_alumno`); `asesor_id` → `usuarios.id` (`fk_sesiones_asesor`); `materia_id` → `materias.id` (`fk_sesiones_materia`); las tres con RESTRICT | `chk_sesiones_hora` (`hora_inicio < hora_fin`); `estado` ∈ `pendiente`, `confirmada`, `completada`, `cancelada` |
| `resenas` | `id` | `sesion_id` → `sesiones.id` (`fk_resenas_sesion`, RESTRICT) | **`uq_resenas_sesion` (`sesion_id`)**; `chk_resenas_calificacion` (1–5) |

### Cardinalidades

- **licenciaturas 1 — N usuarios.** Cada alumno o asesor pertenece a una licenciatura. El admin no tiene ninguna.
- **usuarios (asesor) N — M materias**, a través de `asesor_materia`. Un asesor imparte varias materias y una materia puede tener varios asesores.
- **asesor_materia 1 — N disponibilidad.** Un bloque de horario siempre corresponde a una pareja asesor–materia ya asignada. La clave foránea es compuesta, así que no se puede publicar horario para una materia que el asesor no tiene asignada.
- **usuarios 1 — N sesiones** dos veces: una como alumno (`alumno_id`) y otra como asesor (`asesor_id`).
- **materias 1 — N sesiones.**
- **sesiones 1 — 0..1 resenas** (ver §3).

### Qué pasa al borrar

- Casi todas las claves usan **`ON DELETE RESTRICT`**: la base no deja borrar un usuario, una materia, una licenciatura o una sesión que otra fila esté usando. Así no se pierde el historial. Por eso la aplicación **desactiva** cuentas y materias (`activo = 0`, `activa = 0`) en lugar de borrarlas.
- La única excepción es **`disponibilidad`, con `ON DELETE CASCADE`**: si se quita una materia a un asesor (se borra la fila de `asesor_materia`), sus bloques de horario de esa materia se borran solos, porque ya no tendrían sentido.

---

## 3. Una sesión tiene como máximo una reseña

La relación entre `sesiones` y `resenas` es **1 a 0..1**:

- **0**: una sesión puede no tener reseña. Es el caso de las sesiones pendientes, confirmadas, canceladas o completadas que todavía nadie calificó.
- **1**: la restricción **`UNIQUE KEY uq_resenas_sesion (sesion_id)`** impide que dos filas de `resenas` tengan el mismo `sesion_id`. La clave foránea `fk_resenas_sesion` garantiza además que la sesión exista.

Esta regla la cumple la **base de datos**, no solo la aplicación. Aunque alguien mande el formulario dos veces o inserte a mano, la segunda reseña se rechaza:

```sql
INSERT INTO resenas (sesion_id, calificacion) VALUES (1, 2);
-- ERROR 1062 (23000): Duplicate entry '1' for key 'uq_resenas_sesion'
```

(Con el seed, la sesión 1 ya tiene su reseña de 5.)

Por esta regla, **contar reseñas equivale a contar sesiones calificadas**, y el promedio del asesor no se puede inflar con reseñas repetidas. La calificación de cada reseña está limitada a 1–5 por `chk_resenas_calificacion`.

---

## 4. Comprobar la instalación y RF-17 contra el seed

Las consultas se pueden correr en phpMyAdmin (base `nexus_fmat` → pestaña **SQL**) o en el Shell con `mysql -u root nexus_fmat`. Los valores esperados son los de una instalación **recién importada**. Si ya se usó la aplicación, los números cambian; para volver a ellos se reimporta (§1).

### 4.1 Cuentas y sesiones demo

```sql
SELECT rol, COUNT(*) AS cuentas FROM usuarios GROUP BY rol;
-- alumno 3 · asesor 3 · admin 1  (7 cuentas)

SELECT COUNT(*) AS sesiones FROM sesiones;
-- 8
```

### 4.2 Indicadores de RF-17 (histórico)

```sql
SELECT COUNT(*)                   AS solicitadas,
       SUM(estado = 'completada') AS completadas,
       SUM(estado = 'cancelada')  AS canceladas
FROM sesiones;
-- 8 · 4 · 1

SELECT COUNT(*) AS resenas, ROUND(AVG(r.calificacion), 1) AS promedio
FROM resenas r
JOIN sesiones s ON s.id = r.sesion_id;
-- 3 · 4.0   (5 + 4 + 3) / 3

SELECT m.clave, m.nombre, COUNT(*) AS solicitudes
FROM sesiones s
JOIN materias m ON m.id = s.materia_id
GROUP BY m.id, m.clave, m.nombre
ORDER BY solicitudes DESC, m.nombre ASC;
-- MAT101 Cálculo Diferencial 4 · MAT103 Álgebra Superior 1 · MAT102 Cálculo Integral 1
-- · PRG202 Programación Estructurada 1 · PRG203 Programación Orientada a Objetos 1
```

El empate se ordena por **nombre**, igual que `Sesion::demandaPorMateria()`, para que la lista salga en el mismo orden que la pantalla. Con el cotejamiento `utf8mb4_general_ci`, «Álgebra» se ordena como si fuera «Algebra» y queda antes que «Cálculo».

`SUM(estado = 'completada')` funciona porque en MySQL/MariaDB una comparación vale 1 si es verdadera y 0 si no, así que la suma cuenta las filas que cumplen.

### 4.3 Con filtro de fechas

El filtro **desde/hasta** se aplica sobre `sesiones.fecha` e incluye ambos extremos. Las reseñas se filtran por la fecha de **su sesión**, por eso van unidas a `sesiones`.

```sql
SELECT COUNT(*) AS solicitadas FROM sesiones
WHERE fecha BETWEEN '2026-10-01' AND '2026-10-31';
-- octubre: 6

SELECT COUNT(*) AS solicitadas FROM sesiones
WHERE fecha BETWEEN '2026-12-01' AND '2026-12-31';
-- diciembre: 2

SELECT COUNT(*) AS resenas FROM resenas r
JOIN sesiones s ON s.id = r.sesion_id
WHERE s.fecha BETWEEN '2026-12-01' AND '2026-12-31';
-- diciembre: 0  → la pantalla muestra «Sin reseñas»
```

### 4.4 Contrastar con la aplicación

Con la cuenta admin:

1. `GET public/api/estadisticas.php` (sin parámetros) debe devolver 8 solicitadas, 4 completadas, 1 cancelada, 3 reseñas y promedio 4, con MAT101 primero (4).
2. `public/api/estadisticas.php?desde=2026-10-01&hasta=2026-10-31` debe dar 6 solicitadas.
3. La pantalla **Estadísticas** y la tabla de **Sesiones** del panel del administrador deben mostrar los mismos números que las consultas de arriba.

Si algún número no coincide, primero se reimporta `schema.sql` + `seed.sql` y se repite. Si sigue sin coincidir, el error está en la consulta de la aplicación (`Sesion::resumenEntre()`, `Sesion::demandaPorMateria()` o `Resena::resumenEntre()`), no en los datos.

---

## 5. Respaldo y restauración

### Hacer un respaldo

**phpMyAdmin:** seleccionar la base `nexus_fmat` → pestaña **Exportar** → método *Rápido*, formato *SQL* → **Exportar**. Se descarga `nexus_fmat.sql`.

**Shell de XAMPP:**

```bash
mysqldump -u root --databases nexus_fmat > respaldo_nexus_fmat.sql
```

`mysqldump` escribe en un archivo `.sql` todo lo necesario para reconstruir la base: tablas, restricciones y datos. Con `--databases`, el archivo incluye `CREATE DATABASE IF NOT EXISTS nexus_fmat` y `USE nexus_fmat`, así que se puede restaurar aunque la base no exista.

> El respaldo contiene hashes de contraseñas y datos de usuarios. No se sube al repositorio. Solo se entrega en la plataforma el respaldo con datos demo.

### Restaurar

**phpMyAdmin** (respaldo hecho con la exportación *Rápida*):

La exportación *Rápida* no incluye `CREATE DATABASE`, `DROP TABLE IF EXISTS` ni `CREATE TABLE IF NOT EXISTS`. Por eso **la base debe estar vacía** antes de importar. Si `nexus_fmat` ya tiene tablas, la importación se detiene con un error como `#1050 - Table 'licenciaturas' already exists`.

1. Si la base existe: seleccionar `nexus_fmat` → pestaña **Operaciones** → **Eliminar la base de datos (DROP)** → confirmar.
2. Pestaña **Bases de datos** → crear `nexus_fmat` con cotejamiento `utf8mb4_general_ci`.
3. Seleccionar la base nueva → pestaña **Importar** → elegir el archivo de respaldo → **Importar**.

**Shell de XAMPP** (respaldo hecho con `mysqldump`):

```bash
mysql -u root < respaldo_nexus_fmat.sql
```

> ⚠️ El respaldo de `mysqldump` **reemplaza** las tablas: hace `DROP TABLE IF EXISTS` en cada una antes de crearla, así que no hace falta vaciar la base. En los dos casos, todo lo que se haya hecho después del respaldo se pierde.

Después de restaurar se comprueba con las consultas de §4.1: deben salir las cuentas y sesiones que había al momento del respaldo.

### Volver a los datos demo

Para dejar la base exactamente como en la demostración, en lugar de restaurar un respaldo se reimporta `schema.sql` y luego `seed.sql` (§1). Las fechas del seed son fijas (octubre y diciembre de 2026), así que los valores esperados de §4 siempre son los mismos.