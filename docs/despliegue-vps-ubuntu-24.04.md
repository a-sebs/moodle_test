# Despliegue en un VPS Ubuntu 24.04

El proyecto corre igual en la PC y en un VPS porque todo vive en contenedores. La imagen de Moodle ya se basa en Ubuntu 24.04. En el servidor solo hace falta Docker, copiar esta carpeta y usar los mismos comandos `./aula`.

> **¿Por qué Docker y no una instalación nativa?** Moodle 5.3 exige **PostgreSQL 17** (o MariaDB 11.4 / MySQL 8.4), y Ubuntu 24.04 trae PostgreSQL 16, MariaDB 10.11 y MySQL 8.0. De forma nativa habría que añadir repositorios externos; con Docker basta con la imagen oficial `postgres:17`.

## 1. Requisitos del VPS

| Recurso | Mínimo | Recomendado |
|---|---|---|
| CPU | 1 vCPU | 2 vCPU |
| RAM | 2 GB (con `APACHE_MAX_WORKERS=20`) | 4 GB |
| Disco | 20 GB | 40 GB o más, según los archivos que suban los usuarios |
| Sistema | Ubuntu Server 24.04 LTS (amd64 o arm64) | |

Las imágenes usadas (Ubuntu, PostgreSQL y cloudflared) existen para **amd64 y arm64**, así que también sirven en servidores ARM.

## 2. Preparar el servidor

```bash
sudo apt update && sudo apt full-upgrade -y
sudo adduser aula && sudo usermod -aG sudo aula     # usuario de trabajo (opcional)
sudo ufw allow OpenSSH && sudo ufw enable           # con el túnel no hace falta abrir 80/443
```

## 3. Instalar Docker Engine (repositorio oficial de Docker)

```bash
sudo apt install -y ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] \
https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" \
  | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker "$USER"     # cierra la sesión SSH y vuelve a entrar
```

Comprueba la instalación con `docker compose version`.

## 4. Copiar el proyecto

Con Git, si subiste el proyecto a un repositorio (el archivo `.env` está en `.gitignore` y no se sube):

```bash
git clone https://github.com/<tu-usuario>/<tu-repo>.git aula && cd aula
```

O directamente desde tu PC, sin Git:

```bash
rsync -av --exclude .env ./ usuario@IP_DEL_VPS:~/aula/
```

## 5. Configurar y arrancar

```bash
cd ~/aula
./aula iniciar        # crea .env con contraseñas nuevas, construye, instala y carga la demo
```

Antes del primer arranque (o después, seguido de `./aula iniciar`) revisa `.env`:

- `SITE_FULLNAME`, `BRAND_COLOR` y los logos de `branding/`.
- `APACHE_MAX_WORKERS=20` si el VPS tiene 2 GB de RAM.
- `SEED_DEMO=0` si quieres un sitio vacío, sin contenido de ejemplo.

## 6. Publicar

### Opción A — Quick Tunnel (igual que en la PC, sin dominio)

```bash
./aula publicar
```

Sirve para demos, pero la URL cambia cada vez que se reinicia el túnel. En un servidor que debe estar siempre disponible, usa una URL fija (opciones B o C).

### Opción B — URL fija con un túnel de Cloudflare con nombre (recomendada)

Necesitas un dominio administrado en Cloudflare; el plan gratuito basta.

1. En el panel de Cloudflare, ve a **Zero Trust → Networks → Tunnels → Create a tunnel → Cloudflared**, ponle un nombre y copia el **token**.
2. En **Public Hostname** agrega `aula.tudominio.com`, con *Service* `HTTP` y URL `moodle:80`.
3. En el VPS crea `compose.override.yaml` (Docker Compose lo lee automáticamente):

   ```yaml
   services:
     tunnel-fijo:
       image: cloudflare/cloudflared:2026.12.0
       restart: unless-stopped
       command: tunnel --no-autoupdate run
       environment:
         TUNNEL_TOKEN: ${CLOUDFLARE_TUNNEL_TOKEN}
       depends_on:
         moodle:
           condition: service_healthy
   ```

4. Agrega a `.env`:

   ```bash
   MOODLE_WWWROOT=https://aula.tudominio.com
   CLOUDFLARE_TUNNEL_TOKEN=pega-aquí-el-token
   ```

5. Arranca con `./aula iniciar && docker compose up -d tunnel-fijo`.

Con esta opción no uses `./aula publicar` ni `./aula local`, porque cambian `MOODLE_WWWROOT`.

### Opción C — URL fija con Caddy (HTTPS automático de Let's Encrypt)

Requiere un dominio cuyo registro DNS `A` apunte a la IP del VPS. Crea `compose.override.yaml`:

```yaml
services:
  caddy:
    image: caddy:2
    restart: unless-stopped
    command: caddy reverse-proxy --from aula.tudominio.com --to moodle:80
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - caddy_data:/data
volumes:
  caddy_data:
```

Pon `MOODLE_WWWROOT=https://aula.tudominio.com` en `.env`, abre los puertos con `sudo ufw allow 80,443/tcp` y ejecuta `./aula iniciar && docker compose up -d caddy`.

> Ten en cuenta que Docker publica puertos saltándose las reglas de ufw. Por eso Moodle solo escucha en `127.0.0.1:8080`, y únicamente Caddy expone 80/443.

## 7. Arranque automático

Los servicios tienen `restart: unless-stopped` y Docker arranca con el sistema (`sudo systemctl enable docker`). Tras un reinicio del VPS, Moodle vuelve solo. El Quick Tunnel (opción A) no vuelve solo, porque su URL cambiaría: ejecuta `./aula publicar` de nuevo o usa las opciones B o C.

## 8. Actualizar Moodle

Las versiones menores de la serie 5.3 salen aproximadamente cada dos meses.

1. Cambia `MOODLE_REF` en `.env` (por ejemplo, `v5.3.3`). Consulta los tags disponibles en [github.com/moodle/moodle/tags](https://github.com/moodle/moodle/tags).
2. Haz un respaldo (sección 9).
3. Ejecuta `./aula iniciar`: reconstruye la imagen, y el contenedor ejecuta `admin/cli/upgrade.php` antes de abrir el sitio.

## 9. Respaldo y restauración manual

**Respaldo:**

```bash
docker compose exec -T db pg_dump -U moodle -Fc moodle > moodle-$(date +%F).dump
docker run --rm -v aula-moodle_moodledata:/datos:ro -v "$PWD":/salida alpine \
  tar czf /salida/moodledata-$(date +%F).tgz -C /datos .
```

**Restauración**, en un servidor nuevo o para volver a un estado anterior:

```bash
./aula detener
docker compose up -d db
docker compose exec -T db pg_restore -U moodle -d moodle --clean --if-exists < moodle-AAAA-MM-DD.dump
docker run --rm -v aula-moodle_moodledata:/datos -v "$PWD":/entrada alpine \
  sh -c 'rm -rf /datos/* && tar xzf /entrada/moodledata-AAAA-MM-DD.tgz -C /datos'
./aula iniciar
```

Este mismo procedimiento sirve para **pasar al VPS exactamente el contenido que preparaste en tu PC**:

1. Respalda en la PC.
2. Copia los dos archivos al VPS con `scp`.
3. En el VPS ejecuta primero `./aula iniciar`, para que existan los volúmenes, y luego restaura.

La contraseña de la base de datos puede ser distinta en cada máquina, porque `pg_restore` solo carga los datos.

## 10. Opciones económicas para estudiantes

Las condiciones cambian con frecuencia; verifica las vigentes antes de registrarte.

- **GitHub Student Developer Pack:** suele incluir créditos en proveedores de nube y un dominio gratis por un año, útil para la opción B.
- **Capas gratuitas de nubes públicas** (por ejemplo, Oracle Cloud *Always Free* con servidores ARM): este proyecto funciona en arm64 sin cambios.
