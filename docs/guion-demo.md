# Guion de la demostración (10–15 minutos)

Recorrido sugerido para mostrarle al profesor cómo funciona el aula virtual. Todas las cuentas de demostración usan la contraseña `Demo-2026` (o la que pusiste en `DEMO_PASSWORD` de `.env`).

## Antes de empezar (10 minutos antes)

1. Arranca Moodle si no está en marcha: `./aula iniciar`.
2. Decide el modo según cómo será la demo:
   - **Presentas tú desde tu PC** (el profesor mira tu pantalla): quédate en modo local, `http://localhost:8080`. Es instantáneo.
   - **El profesor entrará desde su equipo:** ejecuta `./aula publicar`, copia la URL `https://…trycloudflare.com` y envíasela. Todo lo que él vea viaja por la *subida* de tu Internet; si tu conexión es lenta, conéctate a una red mejor (por ejemplo, los datos 4G del celular como punto de acceso).
3. Si publicaste, abre la URL en tu celular **con datos móviles** (no por Wi-Fi) para confirmar que se ve desde Internet. La primera carga es la más lenta; después el navegador guarda estilos y scripts.
4. Desactiva la suspensión de la PC y cierra descargas y programas pesados.
5. Ten listas dos ventanas del navegador: una normal y otra de incógnito, para mostrar dos cuentas a la vez.

> Si algo se desordena durante los ensayos, regenera el contenido de ejemplo con `./aula sembrar --rehacer` (tarda menos de un minuto). La primera vez que cada cuenta entra, Moodle muestra unos recorridos de bienvenida: ciérralos con «¡Entendido!» o haz un ensayo previo con cada cuenta.

## 1. Acceso (1 min)

- Moodle obliga a iniciar sesión: la URL abre directamente la página de acceso, con el logo y los colores de la institución, y a la izquierda las cuentas de demostración.

## 2. Vista del estudiante (4 min) — cuenta `estudiante`

1. **Área personal:** la *línea de tiempo* muestra las entregas próximas y una tarea vencida.
2. **Mis cursos → Formulación y Evaluación de Proyectos:** la barra de progreso y las unidades.
3. Abre la **Guía del curso (PDF)** y una **lectura**; vuelve al curso y observa que la actividad queda marcada como completada.
4. **Tarea 1: Perfil del proyecto → Agregar entrega:** escribe un texto corto y guarda (se envía directamente).
5. **Unidad 4 → Cuestionario: Evaluación financiera:** respóndelo y muestra la calificación automática y la retroalimentación.
6. **Foro: Ideas de proyecto:** responde a una discusión.
7. **Calificaciones** (menú del usuario o del curso): la nota del cuestionario ya aparece.

## 3. Vista del docente (4 min) — cuenta `docente` (ventana de incógnito)

1. Entra al mismo curso y abre **Tarea 1 → Ver todas las entregas**: hay entregas calificadas y otras pendientes, incluida la que acabas de enviar como estudiante.
2. **Califica** una entrega pendiente (nota sobre 10 y un comentario de retroalimentación).
3. **Calificaciones → Informe del calificador:** promedio sobre 10 de cada estudiante.
4. **Informes → Finalización de actividades:** quién vio cada lectura, quién entregó y quién rindió el cuestionario.
5. **Participantes:** roles y grupos (*Paralelo A* y *Paralelo B*).
6. Activa el **Modo de edición** y agrega una actividad en vivo (por ejemplo, un *Foro* o una *Página*).
7. Publica un **Aviso** en el foro de avisos: llega a todos los estudiantes del curso.

## 4. App móvil (Omitir por ahora)

1. Instala la app oficial **Moodle** (Android / iOS) en el celular.
2. En el navegador, entra como `estudiante`, abre el **Perfil** y busca el código QR de la app móvil; escanéalo desde la app (o escribe la URL pública a mano).
3. Inicia sesión y muestra el curso, el calendario y las notificaciones en la app.

> La app solo funciona con la URL pública `https://…` (no con `localhost`).

## 5. Administración (2 min) — cuenta `coordinador` o `admin`

- **Administración del sitio → Usuarios:** alta de usuarios, carga masiva por CSV y roles.
- **Cursos → Gestionar cursos y categorías:** la estructura académica.
- **Apariencia:** logo, colores y tema.
- **Informes → Registros:** auditoría de la actividad (verás las acciones que hiciste durante la demo).

