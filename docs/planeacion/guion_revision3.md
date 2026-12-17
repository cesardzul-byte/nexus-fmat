# Guion de la entrega final — Nexus FMAT

Issue: ISS-38 · Presentación: jue 26/11/2026 · Duración: unos 6 min (máximo 7) · Versión: `v1.0.0`

Cada integrante presenta una parte del sistema terminado. El orden sigue lo que haría quien recibe el paquete: instalarlo, revisar los datos, usar el ciclo de asesoría y ver el resultado en el panel del administrador.

## Antes de presentar (el mismo día, en la computadora de la presentación)

La demo cambia los datos, así que esto se hace el mismo día y **otra vez después del ensayo**.

1. Descargar de la plataforma `nexus-fmat-v1.0.0.zip` y `nexus_fmat_v1.0.0.sql`. Descomprimir el ZIP en `C:/xampp/htdocs/`, que deja la carpeta `nexus-fmat`.
2. Copiar `app/config/config.example.php` a `app/config/config.php`, sin cambiar nada.
3. Encender Apache y MySQL en XAMPP. En phpMyAdmin, crear la base `nexus_fmat` con `utf8mb4_general_ci` (si ya existe, borrarla antes) e importar en ella `nexus_fmat_v1.0.0.sql`.
4. Correr `php -d zend.assertions=1 tests/horario_check.php` y `php -d zend.assertions=1 tests/estados_check.php` y confirmar que los dos terminan con `OK`.
5. Abrir tres ventanas, cada una con su sesión iniciada en <http://localhost/nexus-fmat/public/>:
   - **Ventana 1** (Chrome normal): Juan, `juan.perez@demo.uady.mx`.
   - **Ventana 2** (Chrome incógnito): Luis, `luis.hernandez@demo.uady.mx`.
   - **Ventana 3** (Firefox o Edge): Ana, `ana.martinez@demo.uady.mx`.
6. Dejar abiertos el ZIP en el explorador, `docs/diagramas/diagrama_er.png`, `docs/requisitos/modelo_relacional.pdf` y phpMyAdmin con la base `nexus_fmat`.

Todas las cuentas demo usan la contraseña `Demo1234`.

## Reparto

| # | Quién | Tiempo | Tema | Cuenta |
|---|---|---|---|---|
| 1 | P4 (@cesardzul-byte) | 0:00–1:15 | Instalación con el paquete `v1.0.0` | Sin sesión |
| 2 | P1 (@Luis-villanueva-valdivia) | 1:15–2:45 | Datos: ER, modelo relacional y BD restaurada | phpMyAdmin (`root`) |
| 3 | P2 (@oswaldo-castillo) | 2:45–4:45 | El ciclo: agendar, empalme, confirmar, completar y calificar | Juan (ventana 1), Luis (ventana 2) |
| 4 | P3 (@Pao-Parra) | 4:45–6:15 | El panel: estadísticas y supervisión | Ana (ventana 3) |

## 1. Instalación (P4)

En el explorador y en el Shell de XAMPP:

1. El ZIP trae la versión etiquetada `v1.0.0`, la misma que `main` y `develop`: `app/`, `public/`, `database/`, `docs/`, `tests/` y el README. `config.php` no viene; se copia de `config.example.php`, sin credenciales reales.
2. El README es la única guía: copiar la carpeta, importar la BD, copiar la configuración y abrir `public/`. El respaldo `nexus_fmat_v1.0.0.sql` trae estructura y datos demo, y se restauró en una base limpia.
3. Correr `tests/horario_check.php` y `tests/estados_check.php`: los dos imprimen `OK`.
4. Abrir <http://localhost/nexus-fmat/public/> sin sesión: el Inicio muestra 10 materias.
5. En el paquete también van los requisitos, el modelo relacional, el ER y los dos manuales en PDF. El manual técnico repite esta instalación con más detalle.

## 2. Datos (P1)

En `diagrama_er.png` y `modelo_relacional.pdf`:

- Siete tablas: `licenciaturas`, `materias`, `usuarios`, `asesor_materia`, `disponibilidad`, `sesiones` y `resenas`, con las mismas columnas que `schema.sql`.
- `asesor_materia` resuelve la N:M entre asesores y materias. `sesiones` une a un alumno y a un asesor (los dos en `usuarios`) con una materia. `resenas` es 1:1 con `sesiones`: la `UNIQUE` de `sesion_id` impide calificar dos veces.

En phpMyAdmin, base `nexus_fmat`:

1. Las 7 tablas con 48 filas: 7 usuarios, 10 materias, 8 sesiones y 3 reseñas. `password_hash` empieza con `$2y$`: ninguna contraseña se guarda en texto.
2. En la pestaña SQL: `SELECT estado, COUNT(*) FROM sesiones GROUP BY estado;` da 4 completadas, 2 confirmadas, 1 pendiente y 1 cancelada. Son los números de los que parte el panel de P3.

## 3. El ciclo (P2)

En la ventana 1 (Juan):

1. Inicio → Cálculo Diferencial → "Agendar" con Luis. Avanzar la tabla semanal a la semana del 14/12 y tocar el lunes 09:00; cambiar el fin a 10:00, tema `Derivadas de orden superior` → "Solicitar sesión". Queda "Pendiente" en "Mis sesiones".
2. **Empalme en vivo:** agendar otra vez con Luis el 14/12 de 09:30 a 10:30. Se rechaza con "Ya tienes Cálculo Diferencial de 09:00 a 10:00." Revisar el empalme y guardar van en una sola transacción.

En la ventana 2 (Luis), "Solicitudes y sesiones":

3. En "Próximas", la sesión del 14/12 → "Confirmar": pasa a "Confirmada".
4. La sesión 6 (28/10, Cálculo Integral) ya pasó: "Marcar como completada". Una sesión futura no se puede completar; el servidor lo rechaza.

En la ventana 1 (Juan):

5. "Mis sesiones" → "Historial": la sesión 6 tiene "Calificar". Calificar con 4 y "Enviar reseña"; el botón desaparece y ya no se puede calificar otra vez.

## 4. El panel (P3)

En la ventana 3 (Ana):

1. El panel muestra el resumen (3 alumnos, 3 asesores, 1 administrador, 10 materias activas) y las tarjetas Materias, Usuarios, Sesiones y Estadísticas. Juan y Luis no las ven, y si abren la dirección reciben 403.
2. "Estadísticas", con todo el historial: 9 solicitadas, 5 completadas, 1 cancelada y ★ 4.0 · 4 reseñas. Cálculo Diferencial encabeza las más solicitadas con 5. Ya incluye lo que hizo P2 y coincide con lo que P1 mostró en la BD más esas operaciones.
3. Periodo del 01/12/2026 al 31/12/2026 → "Aplicar": 3 solicitadas. Los datos llegan como JSON desde `public/api/estadisticas.php`, sin recargar.
4. "Sesiones": la agenda completa, con la sesión de Juan y Luis del 14/12 confirmada y la cancelada como historial. Es de solo lectura.
5. Con F12 a 360 px el panel y las tablas se leen sin scroll horizontal de la página.

Si la app falla durante la demo, P4 corre los dos scripts de `tests/` para mostrar que las reglas de empalmes y de estados funcionan, y P1 muestra los conteos en phpMyAdmin.

## Ensayo

| Fecha | Duración | Quién asistió | Notas |
|---|---|---|---|
| | | | |

Máximo 7 minutos. Después de ensayar, se repite el paso 3 de "Antes de presentar".

## Coevaluación

Cada integrante la completa en la plataforma después de presentar.

| Integrante | Completada |
|---|---|
| P1 (@Luis-villanueva-valdivia) | |
| P2 (@oswaldo-castillo) | |
| P3 (@Pao-Parra) | |
| P4 (@cesardzul-byte) | |
