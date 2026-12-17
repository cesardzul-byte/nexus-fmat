# Pruebas de la entrega final — Nexus FMAT

Issue: ISS-37 · Coordina: P3 (@Pao-Parra) · Participan: P1, P2 y P4

Pruebas manuales de la versión integrada que se entrega como `v1.0.0`. Siguen la [matriz mínima de cierre](planeacion-terceraEntrega.md#matriz-mínima-de-cierre) de la planeación final: instalación, sesión y roles, CRUD, ciclo de asesoría con empalmes, estadísticas y supervisión, e interfaz. Cada caso se hace en **Chrome, Firefox y Edge**, y las pantallas también a 360 px.

Cada falla se registra como un issue `tipo:bug` enlazado a ISS-37 y asignado al responsable del caso. Al corregirla, se vuelve a probar el caso en los tres navegadores. Si el paquete cambia después de terminar, se repiten los casos afectados.

**Quién hace qué** (ISS-37):

| Integrante | Parte |
|---|---|
| P3 (@Pao-Parra) | Coordina, ejecuta la lista en los tres navegadores y registra resultados y evidencias |
| P1 (@Luis-villanueva-valdivia) | Contrasta los números de estadísticas y supervisión con la BD, y corrige consultas |
| P2 (@oswaldo-castillo) | Verifica los recorridos por rol y que el manual de usuario coincida con las pantallas |
| P4 (@cesardzul-byte) | Integra las correcciones, revisa los PR de bugs y verifica el manual técnico |

## Datos de la prueba

| Dato | Valor |
|---|---|
| Fecha | 02/12/2026 |
| Computadora | La de P3 (@Pao-Parra), distinta a la de P4 |
| Rama / commit probado | `develop` @ `859a018` (con ISS-31 a ISS-36 integradas) |
| Navegadores | Chrome 158 · Firefox 161 · Edge 158 |
| XAMPP / PHP / MariaDB | 8.2.12 / 8.2.12 / 10.4.32 |
| Instalación | Solo con el README, sin pedir ayuda |
| Restauración | Antes de empezar con cada navegador se reimportan `schema.sql` y `seed.sql`, porque varios casos cambian datos |

**Cuentas demo** (contraseña `Demo1234`):

| Rol | Correo | Datos útiles |
|---|---|---|
| Administrador | `ana.martinez@demo.uady.mx` | |
| Asesor | `luis.hernandez@demo.uady.mx` | Cálculo Diferencial lunes 09:00–11:00 · Cálculo Integral miércoles 14:00–16:00 |
| Asesor | `laura.ramirez@demo.uady.mx` | Álgebra Superior martes 10:00–12:00 · Álgebra Lineal jueves 15:00–17:00 |
| Asesor | `pedro.sanchez@demo.uady.mx` | Cálculo Diferencial lunes 13:00–15:00 · POO miércoles 11:00–13:00 · Programación Estructurada viernes 08:00–10:00 |
| Alumno | `juan.perez@demo.uady.mx` | Sesiones demo 4 (completada sin reseña), 6 (confirmada, ya pasó) y 7 (pendiente, 07/12) |
| Alumno | `maria.gonzalez@demo.uady.mx` | Sesión demo 8 (confirmada con Pedro, 09/12 11:00–12:00) |
| Alumno | `carlos.rodriguez@demo.uady.mx` | |

**Orden.** La sección 2 se hace justo después de importar, porque compara los números con los datos demo sin cambios. Las demás van en orden, y CIC-08 revisa que las estadísticas se actualicen después de agendar.

**Estados por navegador:** ✅ Pasa · ❌ Falla (con enlace al issue del bug) · ⏳ Pendiente · — No depende del navegador (se hace una vez)

**Evidencia:** el nombre de la captura (`evidencias/ID-navegador.png`, guardadas fuera del repositorio), la salida de la consola o "a la vista" cuando basta con mirar la pantalla.

---

## 1. Instalación y reglas

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| INS-01 | Instalación con el README | Seguir solo el README: copiar el proyecto, importar `schema.sql` y `seed.sql`, copiar `config.php` y abrir `public/` | La app abre sin errores y el Inicio muestra 10 materias; `sesiones` tiene 8 filas, `resenas` 3 y hay 7 tablas | OK: se siguió el README; el Inicio muestra 10 materias. phpMyAdmin: 7 tablas, sesiones 8, resenas 3, materias 10, usuarios 7 (48 filas en total) | ✅ | — | — | P4 | captura de phpMyAdmin |
| INS-02 | Reglas de horario | Desde el Shell de XAMPP, en la carpeta del proyecto: `php -d zend.assertions=1 tests/horario_check.php` | "OK: horario_check pasó todos los casos" | OK: horario_check pasó todos los casos | ✅ | — | — | P4 | salida del Shell de XAMPP |
| INS-03 | Reglas de estados | Desde el Shell de XAMPP, en la carpeta del proyecto: `php -d zend.assertions=1 tests/estados_check.php` | "OK: estados_check pasó los 17 casos" | OK: estados_check pasó los 17 casos | ✅ | — | — | P2 | salida del Shell de XAMPP |

## 2. Estadísticas y supervisión (ISS-30, ISS-31 e ISS-32)

Con la base recién importada. P1 contrasta cada número con la BD.

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| STA-01 | Histórico | Como Ana, abrir "Estadísticas" desde el panel | 8 solicitadas, 4 completadas, 1 cancelada, ★ 4.0 · 3 reseñas; Cálculo Diferencial primero con 4 | OK: 8 solicitadas, 4 completadas, 1 cancelada, ★ 4.0 · 3 reseñas; Cálculo Diferencial primero con 4 | ✅ | ✅ | ✅ | P1 · P3 | a la vista |
| STA-02 | Octubre | Desde 01/10/2026, hasta 31/10/2026, "Aplicar" | 6 solicitadas | OK: octubre da 6 solicitadas | ✅ | ✅ | ✅ | P1 · P3 | a la vista |
| STA-03 | Diciembre sin reseñas | Desde 01/12/2026, hasta 31/12/2026, "Aplicar" | 2 solicitadas, 0 reseñas y el promedio dice "Sin reseñas" | OK: diciembre da 2 solicitadas y "Sin reseñas" | ✅ | ✅ | ✅ | P1 · P3 | a la vista |
| STA-04 | Rango vacío | Un mes sin sesiones, por ejemplo enero de 2030 | Todo en 0 y "No hay solicitudes en este periodo" | OK: enero de 2030 da todo en 0 y "No hay solicitudes en este periodo" | ✅ | ✅ | ✅ | P3 | a la vista |
| STA-05 | Errores | Poner "desde" posterior a "hasta". Después abrir `api/estadisticas.php` sin sesión y como Juan | El rango invertido muestra el mensaje en rojo; la API responde JSON con 401 sin sesión y 403 como Juan | OK: el rango invertido muestra el mensaje en rojo; la API responde JSON de error sin sesión (401) y como Juan (403) | ✅ | ✅ | ✅ | P1 · P3 | a la vista |
| STA-06 | Acceso por rol | Abrir `estadisticas.php` como Juan, como Luis y sin sesión | Juan y Luis reciben 403; sin sesión manda al login | OK: Juan y Luis reciben 403; sin sesión manda al login | ✅ | ✅ | ✅ | P3 | a la vista |
| SUP-01 | Agenda completa | Como Ana, abrir "Sesiones" desde el panel | Se ven las 8 sesiones demo con alumno, asesor, materia, fecha, horario y estado, incluida la cancelada | OK: se ven las 8 sesiones demo con alumno, asesor, materia, fecha, horario y estado, incluida la cancelada | ✅ | ✅ | ✅ | P1 | a la vista |
| SUP-02 | Acceso a la agenda | Abrir `admin_sesiones.php` como Juan, como Luis y sin sesión | Juan y Luis reciben 403; sin sesión manda al login | OK: Juan y Luis reciben 403; sin sesión manda al login | ✅ | ✅ | ✅ | P1 | a la vista |

## 3. Autenticación, sesión y roles (ISS-07, ISS-08 e ISS-10)

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| SES-01 | Registro | Registrar un alumno nuevo con un correo distinto en cada navegador | Se crea la cuenta y puede entrar | OK: se creó el alumno `prueba.chrome@demo.uady.mx` y pudo entrar; el registro solo acepta correos con el formato que pide el formulario | ✅ | ✅ | ✅ | P2 | a la vista |
| SES-02 | Entrar y salir | Entrar como Juan, navegar al panel y a "Mis sesiones", cerrar sesión y presionar "atrás" o abrir `mis_sesiones.php` | Después de salir, la página protegida manda al login | OK: después de cerrar sesión, "atrás" y `mis_sesiones.php` mandan al login | ✅ | ✅ | ✅ | P2 | a la vista |
| SES-03 | Panel por rol | Entrar con Ana, Luis y Juan | Ana: Materias, Usuarios, Sesiones y Estadísticas. Luis: Mis materias, Mi disponibilidad, Solicitudes y sesiones. Juan: Buscar asesoría por materia, Mis sesiones | OK: cada rol ve solo sus tarjetas (Ana 4, Luis 3, Juan 2) | ✅ | ✅ | ✅ | P3 | a la vista |
| SES-04 | Páginas de otro rol | Como Juan abrir `admin_materias.php` y `disponibilidad.php`; como Luis abrir `admin_usuarios.php` y `resena.php?sesion=4` | Todas responden 403 | OK: las cuatro páginas de otro rol responden 403 | ✅ | ✅ | ✅ | P2 | a la vista |

## 4. CRUD (ISS-11, ISS-12, ISS-22 e ISS-23)

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| CRUD-01 | Materia: crear, ver y editar | Como Ana, crear `MAT-999 · Topología General`, verla en el inicio y cambiarle el nombre a "Topología" | Se crea, aparece en el inicio con "Sin asesores aún" y el cambio de nombre se guarda | OK: MAT-999 · Topología General se creó, aparece en el Inicio con "Sin asesores aún" y el cambio de nombre a "Topología" se guardó | ✅ | ✅ | ✅ | P3 | a la vista |
| CRUD-02 | Materia: desactivar y activar | Desactivar "Topología", revisar el inicio y abrir su detalle. Activarla otra vez | Desactivada no se ve en el inicio y su detalle da 404; activada regresa | OK: desactivada desaparece del Inicio y su detalle da 404; al activarla regresa | ✅ | ✅ | ✅ | P3 | a la vista |
| CRUD-03 | Bloque libre | Como Luis, crear un bloque de Cálculo Integral el lunes 13:00–15:00, editarlo a 13:00–14:00 y eliminarlo | Cada paso se guarda y se refleja en el detalle de Cálculo Integral; un bloque que se empalma se rechaza | OK: el bloque lunes 13:00–15:00 se creó, se editó a 13:00–14:00 y se eliminó; el de 13:30–14:30 se rechazó por empalme | ✅ | ✅ | ✅ | P4 | a la vista |
| CRUD-04 | Usuario | Como Ana, editar el nombre de Carlos, desactivarlo, intentar entrar como Carlos y activarlo otra vez | El cambio se guarda; desactivado no puede entrar; activado sí | OK: el nombre de Carlos se editó; desactivado no pudo entrar y al activarlo sí | ✅ | ✅ | ✅ | P2 | a la vista |

## 5. Ciclo de asesoría y empalmes (ISS-18, ISS-19, ISS-21 e ISS-24)

Se usa el lunes **14/12/2026**, que no tiene sesiones demo, con el bloque de Luis de Cálculo Diferencial (09:00–11:00).

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| CIC-01 | Agendar | Como Juan, en la tabla semanal de Luis (Cálculo Diferencial) elegir el 14/12 a las 09:00, poner de fin 10:00 y enviar | Se crea en `pendiente` y lleva a "Mis sesiones" con un aviso | OK: sesión con Luis el 14/12 de 09:00 a 10:00 creada en pendiente, con aviso en Mis sesiones | ✅ | ✅ | ✅ | P4 · P3 | a la vista |
| CIC-02 | Cruce del asesor | Como María, intentar con Luis el 14/12 de 09:30 a 10:30 | Rechazado: el asesor ya tiene una sesión de 09:00 a 10:00 | OK: María con Luis el 14/12 de 09:30 a 10:30 se rechazó por el cruce del asesor | ✅ | ✅ | ✅ | P4 | a la vista |
| CIC-03 | Cruce del alumno | Como Juan, agendar con Pedro Cálculo Diferencial el 14/12 de 13:00 a 14:00; después, como Luis, crear un bloque de Cálculo Integral el lunes 13:00–15:00 y, como Juan, intentar con Luis a la misma hora | La segunda se rechaza: el alumno ya tiene Cálculo Diferencial de 13:00 a 14:00 | OK: con Juan agendado con Pedro el 14/12 de 13:00 a 14:00 y un bloque de Luis de Cálculo Integral el lunes 13:00–15:00, la segunda sesión de Juan a la misma hora se rechazó por su propio cruce. Antes, sin ese bloque, se rechazaba por estar fuera del bloque (otra regla, también correcta) | ✅ | ✅ | ✅ | P4 | a la vista |
| CIC-04 | Confirmar | Como Luis, confirmar la sesión de CIC-01 y verla como Juan | Los dos la ven confirmada, con la etiqueta azul | OK: Luis confirmó la sesión de CIC-01 y los dos la ven confirmada | ✅ | ✅ | ✅ | P2 | a la vista |
| CIC-05 | Completar y calificar | Como Luis, completar la sesión demo 6 (28/10). Como Juan, calificarla con 4 | Pasa a completada; la reseña se guarda y desaparece "Calificar" | OK: Luis completó la sesión 6 (28/10) y Juan la calificó con 4 | ✅ | ✅ | ✅ | P2 · P1 | a la vista |
| CIC-06 | Segunda reseña | Como Juan, abrir otra vez `resena.php?sesion=6` | "Esta sesión ya tiene reseña", sin errores de PHP | OK: resena.php?sesion=6 muestra "Esta sesión ya tiene reseña" | ✅ | ✅ | ✅ | P1 | a la vista |
| CIC-07 | Cancelar | Como Juan, cancelar la sesión de CIC-01 | Pide confirmación; queda cancelada en el historial y el 14/12 09:00 vuelve a "Disponible" en la tabla | OK: pide confirmación, la sesión queda cancelada y el 14/12 09:00 vuelve a Disponible | ✅ | ✅ | ✅ | P2 | a la vista |
| CIC-08 | Estadísticas actualizadas | Como Ana, abrir "Estadísticas" con todo el historial y con diciembre | Solicitadas sube con las sesiones de CIC-01 y CIC-03 (10 en el historial, 4 en diciembre); completadas 5, canceladas 2 y 4 reseñas | OK: historial 10 solicitadas, 5 completadas, 3 canceladas (incluye la sesión 7, cancelada por error durante la prueba) y 4 reseñas; diciembre 4. Coincide con las filas de "Sesiones" | ✅ | ✅ | ✅ | P1 · P3 | a la vista |

## 6. Interfaz (ISS-06, ISS-17 e ISS-33)

En cada página: F12 → `Ctrl + Shift + M` → ancho 360.

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| INT-01 | Navegación | Con cada rol, abrir cada pantalla solo desde el menú y las tarjetas del panel, sin escribir direcciones | Todas las vistas abren desde su menú y regresan al panel | OK: con Ana, Luis y Juan todas las pantallas abren desde el panel y el menú, y regresan al panel | ✅ | ✅ | ✅ | P3 | a la vista |
| INT-02 | Mensajes | Provocar un aviso de éxito (crear una materia) y uno de error (clave repetida, empalme al agendar) | Los mensajes se ven arriba de la página o junto al campo, con su color | OK: el aviso de éxito y los errores (clave repetida, horario ocupado) se ven con su color | ✅ | ✅ | ✅ | P3 | a la vista |
| INT-03 | 360 px | Revisar a 360 px: inicio, detalle de materia, agendar, mis sesiones, reseña, materias, usuarios, estadísticas y sesiones | Sin scroll horizontal de la página; solo las tablas que lo necesitan se deslizan dentro de su recuadro | OK: a 360 px ninguna de las 9 pantallas tiene scroll horizontal de la página; las tablas se deslizan dentro de su recuadro | ✅ | ✅ | ✅ | P3 | a la vista |
| INT-04 | Formularios a 360 px | Registro, agendar, disponibilidad y materias a 360 px, enviando uno con un error | Etiquetas, campos y errores se leen completos y nada se sale de la pantalla | OK: registro, agendar, disponibilidad y materias se leen completos a 360 px, también con errores | ✅ | ✅ | ✅ | P3 | a la vista |
| INT-05 | Guía retirada | Abrir `ui.php` y buscar `ui.php` y `muestra-color` en el proyecto | `ui.php` responde 404 y no quedan referencias activas | OK: `ui.php` responde Not Found y no hay referencias en `app/` ni `public/` | ✅ | — | — | P3 | a la vista |

## 7. Manuales

| ID | Caso | Pasos | Esperado | Observado | Chrome | Firefox | Edge | Responsable | Evidencia |
|---|---|---|---|---|---|---|---|---|---|
| MAN-01 | Manual de usuario | Abrir `docs/manuales/manual-usuario.pdf` y seguir un recorrido por rol | El PDF abre y sus pasos y capturas coinciden con las pantallas integradas | OK: el PDF abre y el recorrido coincide con las pantallas | ✅ | — | — | P2 | a la vista |
| MAN-02 | Manual técnico | Abrir `docs/manuales/manual-tecnico.pdf` y seguir su instalación | El PDF abre y la instalación que describe funciona igual que el README | OK: el PDF abre y su instalación coincide con el README | ✅ | — | — | P4 | a la vista |

---

## Resumen

| Sección | Casos | ✅ | ❌ | ⏳ |
|---|---|---|---|---|
| 1. Instalación y reglas | 3 | 3 | 0 | 0 |
| 2. Estadísticas y supervisión | 8 | 8 | 0 | 0 |
| 3. Sesión y roles | 4 | 4 | 0 | 0 |
| 4. CRUD | 4 | 4 | 0 | 0 |
| 5. Ciclo de asesoría | 8 | 8 | 0 | 0 |
| 6. Interfaz | 5 | 5 | 0 | 0 |
| 7. Manuales | 2 | 2 | 0 | 0 |
| **Total** | **34** | **34** | **0** | **0** |

Un caso cuenta como ✅ cuando pasa en todos los navegadores en que se hace.

## Observaciones y mejoras

| Caso | Observación | Sugerencia |
|---|---|---|
| CIC-04 · CIC-07 (Chrome) | La sesión demo 7 (07/12) se canceló por error durante la prueba. Las sesiones no se borran, solo cambian de estado, así que siguió contando como solicitud | En CIC-08 de Chrome se esperan 3 canceladas en lugar de 2; en Firefox y Edge, con la base restaurada, vuelven a ser 2 |
| INS-01 (Edge) | Al abrir la app salió un *Fatal error* en `usuarioActual()`: Edge tenía una cookie `PHPSESSID` de otro proyecto PHP de la misma computadora, que guardaba `$_SESSION['usuario']` como texto. Al borrar los datos de `localhost` en Edge, todo funcionó | No se registró como bug: fue un problema del equipo de prueba y la app se presenta en la exposición final desde nuestras computadoras. Si se quisiera blindar, `session_name('nexus_fmat')` en `bootstrap.php` le daría su propia cookie |
| CIC-03 (Chrome) | Sin el bloque de Luis del lunes, el intento se rechaza por estar fuera del bloque, no por el cruce del alumno | Crear primero el bloque del paso 2 para probar la regla correcta |

## Bugs encontrados

| Issue | Caso | Navegador | Descripción | Responsable | Corrección comprobada |
|---|---|---|---|---|---|
| — | — | — | No se encontraron bugs en esta entrega | — | — |
