# Aula Virtual Moodle — demostración

Aula virtual basada en **Moodle 5.3 LTS** que corre en tu PC con Docker y se publica en Internet, con HTTPS, mediante un **Cloudflare Quick Tunnel**: no necesitas pagar hosting ni dominio. El mismo proyecto se despliega en un **VPS Ubuntu 24.04** con los mismos comandos (ver [docs/despliegue-vps-ubuntu-24.04.md](docs/despliegue-vps-ubuntu-24.04.md)).

Incluye contenido de demostración en español: tres cursos con lecturas, tareas, foros, cuestionarios y calificaciones, además de cuentas de estudiante, docente y coordinador. También trae la personalización visual (logo y colores) y la app móvil de Moodle habilitada.

## Requisitos

- Linux con **Docker Engine** y **Docker Compose** (el comando `docker compose`).
  - Arch Linux: `sudo pacman -S docker docker-compose docker-buildx`, luego `sudo systemctl enable --now docker` y `sudo usermod -aG docker $USER` (cierra la sesión y vuelve a entrar). `docker-buildx` es opcional pero recomendado.
  - Ubuntu: ver la sección 3 de la [guía del VPS](docs/despliegue-vps-ubuntu-24.04.md#3-instalar-docker-engine-repositorio-oficial-de-docker).
- Unos 3 GB de disco y 2 GB de RAM libres.
- Conexión a Internet: se usa para construir la imagen y para el túnel. La primera construcción descarga unos 100 MB de código de Moodle, 4 MB del idioma español y los paquetes de Ubuntu; con una conexión lenta puede tardar bastante, pero solo ocurre una vez.

## Inicio rápido

```bash
./aula iniciar      # la primera vez construye la imagen, instala Moodle y carga la demo
./aula publicar     # abre el túnel y muestra la URL pública https://xxxx.trycloudflare.com
```

Con la imagen ya construida, la instalación y la carga de la demo tardan unos 3–4 minutos. Los arranques siguientes tardan segundos.

- **En tu PC:** <http://localhost:8080> (o la URL pública, una vez publicada).
- **Desde cualquier lugar:** la URL `https://…trycloudflare.com` que muestra `./aula publicar`.

## Cuentas

| Usuario | Rol | Contraseña |
|---|---|---|
| `admin` | Administrador del sitio | aleatoria; la muestra `./aula credenciales` |
| `coordinador` | Gestor (ve y administra todos los cursos) | `Demo-2026` |
| `docente` | Profesora de *Formulación y Evaluación de Proyectos* y *Comunicación Oral y Escrita* | `Demo-2026` |
| `docente2` | Profesor de *Introducción a la Programación* | `Demo-2026` |
| `estudiante` | Estudiante matriculado en los tres cursos, sin actividad previa (para probar en vivo) | `Demo-2026` |
| `estudiante2` … `estudiante8` | Estudiantes con entregas, intentos y mensajes ya cargados | `Demo-2026` |

La contraseña de demostración se cambia con `DEMO_PASSWORD` en `.env`.

## Comandos

| Comando | Qué hace |
|---|---|
| `./aula iniciar` | Construye y arranca Moodle. La primera vez lo instala y carga la demo. |
| `./aula publicar` | Abre un Quick Tunnel de Cloudflare y configura Moodle con la URL pública. |
| `./aula local` | Cierra el túnel y vuelve a `http://localhost:8080`. |
| `./aula estado` | Muestra los contenedores, la URL configurada y si el túnel está activo. |
| `./aula credenciales` | Muestra la URL y las cuentas. |
| `./aula logs [servicio]` | Sigue los registros (`moodle`, `cron`, `db`, `tunnel`). |
| `./aula sembrar --rehacer` | Borra el contenido de demostración y lo crea de nuevo (menos de 1 min). |
| `./aula restablecer` | Borra **todo** (base de datos y archivos) y reinstala desde cero. |
| `./aula detener` | Apaga los contenedores; los datos se conservan. |
| `./aula cli <script>` | Ejecuta un script de Moodle, p. ej. `./aula cli admin/cli/purge_caches.php`. |

## Personalización

- **`.env`:** nombre y descripción del sitio, color principal (`BRAND_COLOR`), idioma, zona horaria, contraseña de las cuentas de demostración y si se muestran en la página de acceso (`DEMO_LOGIN_HINT`). Aplica los cambios con `./aula iniciar`.
- **`branding/logo.png` y `branding/logo-compacto.png`:** reemplázalos por los logos de tu institución (PNG o JPG); después ejecuta `./aula iniciar`. Los `.svg` son la fuente de los logos provisionales.
- **`setup/datos-demo.php`:** cursos, usuarios, unidades, lecturas, tareas, foros y entregas de ejemplo.
- **`setup/preguntas/*.gift`:** preguntas de los cuestionarios en [formato GIFT](https://docs.moodle.org/es/Formato_GIFT).

Tras editar los datos de la demo, regenera el contenido con `./aula sembrar --rehacer`.

Los ajustes de `.env` y `branding/` se vuelven a aplicar solo cuando cambian; lo demás se configura desde la web, como en cualquier Moodle.

## Cómo funciona

```
Profesor (navegador / app Moodle) ──HTTPS──▶ Cloudflare  xxxx.trycloudflare.com
                                                 │ túnel saliente (no se abren puertos)
Tu PC o un VPS Ubuntu 24.04 — docker compose "aula-moodle"
 ├─ tunnel   cloudflared (solo tras ./aula publicar)  ──▶ http://moodle:80
 ├─ moodle   Ubuntu 24.04 + Apache + PHP 8.3 + Moodle 5.3   (http://localhost:8080)
 ├─ cron     tareas programadas de Moodle cada 60 s
 └─ db       PostgreSQL 17
 volúmenes: pgdata (base de datos), moodledata (archivos subidos, cachés, sesiones)
```

- **Instalación automática:** la primera vez, el contenedor `moodle` instala Moodle por consola (`admin/cli/install_database.php`) en español. Luego aplica la configuración de `setup/sitio.php` y carga la demo con `setup/demo.php`, que usa los mismos generadores de datos que la herramienta oficial de Moodle.
- **Actualizaciones:** en cada arranque se ejecuta `admin/cli/upgrade.php`. Para actualizar Moodle basta con cambiar `MOODLE_REF` en `.env`.
- **URL pública:** Moodle necesita conocer su URL exacta. `./aula publicar` obtiene la URL del túnel, la escribe en `MOODLE_WWWROOT` dentro de `.env`, recrea los contenedores y purga las cachés. Cloudflare se encarga del HTTPS: con una URL `https`, Moodle activa `sslproxy`.
- **Estructura de Moodle 5.1+:** solo la carpeta `public/` es accesible desde la web, y Apache envía las rutas desconocidas a `r.php` (el Router de Moodle).

## Solución de problemas

- **Por la URL pública las páginas cargan lento:** todo lo que ve un visitante sale por la *subida* de tu conexión. Con ~0,5 Mbps de subida, la primera carga tarda 15–30 s; las siguientes, 1–3 s, porque el navegador guarda estilos y scripts. Para la demo:
  - conéctate a una red con mejor subida (los datos 4G del celular como punto de acceso suelen dar 5–20 Mbps) o usa cable;
  - cierra descargas y otros programas que usen Internet;
  - si presentas desde tu propia PC y el profesor no necesita entrar por su cuenta, usa el modo local (`./aula local`), que responde al instante. Moodle solo funciona con una URL a la vez, así que si publicas, tú también navegas a través del túnel.
- **La URL pública no abre:** espera uno o dos minutos (la DNS de Cloudflare tarda en propagarse) y vuelve a intentar. Si no funciona, ejecuta `./aula publicar` otra vez; se genera una URL nueva.
- **Reinicié la PC:** los contenedores arrancan solos, pero el túnel no. Ejecuta `./aula publicar`, que genera una URL nueva, o `./aula iniciar` para volver al modo local.
- **El túnel no conecta:** cloudflared necesita salida a Internet por el puerto 7844 (UDP o TCP). Algunas redes institucionales lo bloquean; prueba con otra red, por ejemplo el celular como punto de acceso.
- **No puedo subir un archivo grande:** a través del túnel el límite es de 100 MB por archivo (plan gratuito de Cloudflare).
- **Moodle no arranca:** revisa `./aula logs moodle`. Si la instalación quedó a medias, ejecuta `./aula restablecer`.
- **Quiero empezar de cero:** `./aula restablecer` borra todo y reinstala. Si solo quieres regenerar los cursos de ejemplo, usa `./aula sembrar --rehacer`.
- **No borres `.env`:** contiene la contraseña de la base de datos ya creada. Si la pierdes, tendrás que usar `./aula restablecer`.

## Estructura del proyecto

```
aula                         CLI de gestión (bash)
compose.yaml                 servicios: db, moodle, cron, tunnel
.env.example                 plantilla de configuración (./aula iniciar crea .env)
docker/moodle/               imagen de Moodle: Dockerfile, config.php, Apache, PHP, entrypoint
setup/sitio.php              configuración del sitio (idioma, marca, app móvil, página de acceso)
setup/demo.php               crea el contenido de demostración
setup/datos-demo.php         QUÉ contenido se crea (editable)
setup/preguntas/*.gift       bancos de preguntas de los cuestionarios
branding/                    logos
docs/guion-demo.md           guion sugerido para la presentación
docs/despliegue-vps-ubuntu-24.04.md   guía para llevarlo a un VPS
```
