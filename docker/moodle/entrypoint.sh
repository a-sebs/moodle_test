#!/usr/bin/env bash
# Punto de entrada del contenedor de Moodle.
#   web   → espera la BD, instala o actualiza Moodle, aplica la configuración del sitio,
#           carga la demo (solo la primera vez) y arranca Apache.
#   cron  → ejecuta el cron de Moodle cada 60 segundos.
#   otro  → ejecuta el comando indicado (por ejemplo: bash).
set -Eeuo pipefail

MOODLE_DIR=${MOODLE_DIR:-/var/www/moodle}
MOODLE_DATA=${MOODLE_DATA:-/var/www/moodledata}
SETUP_DIR=/opt/aula/setup
ESTADO_BD=2

log() { printf '[aula] %s\n' "$*"; }

# Moodle exige que sus scripts de consola se ejecuten con el usuario del servidor web.
como_www() { setpriv --reuid=www-data --regid=www-data --init-groups -- "$@"; }

# Espera a PostgreSQL y deja en ESTADO_BD: 0 = instalado · 1 = vacía · 3 = instalación incompleta.
esperar_bd() {
    local intento=0
    while :; do
        ESTADO_BD=0
        php /usr/local/lib/aula/dbstate.php || ESTADO_BD=$?
        if [ "$ESTADO_BD" -ne 2 ]; then
            return 0
        fi
        intento=$((intento + 1))
        if [ "$intento" -eq 1 ]; then
            log "Esperando a la base de datos..."
        elif [ "$intento" -ge 90 ]; then
            log "ERROR: la base de datos no responde."
            exit 1
        fi
        sleep 2
    done
}

preparar_moodledata() {
    mkdir -p "$MOODLE_DATA"
    chown www-data:www-data "$MOODLE_DATA"
    chmod 2770 "$MOODLE_DATA"
    # Paquetes de idioma incluidos en la imagen (solo si aún no están en moodledata).
    local dir
    for dir in /opt/moodle-lang/*/; do
        [ -d "$dir" ] || continue
        if [ ! -f "$MOODLE_DATA/lang/$(basename "$dir")/langconfig.php" ]; then
            mkdir -p "$MOODLE_DATA/lang"
            cp -a "$dir" "$MOODLE_DATA/lang/"
            chown -R www-data:www-data "$MOODLE_DATA/lang"
        fi
    done
}

instalar_moodle() {
    log "Instalando Moodle por primera vez (tarda unos minutos)..."
    local idioma="${MOODLE_LANG:-es}"
    local args=(
        --agree-license
        --adminuser="${ADMIN_USER:-admin}"
        --adminpass="${ADMIN_PASSWORD:?Falta ADMIN_PASSWORD}"
        --adminemail="${ADMIN_EMAIL:-admin@example.com}"
        --fullname="${SITE_FULLNAME:-Aula Virtual Demo}"
        --shortname="${SITE_SHORTNAME:-AulaDemo}"
    )
    if [ -n "${SITE_SUMMARY:-}" ]; then
        args+=(--summary="$SITE_SUMMARY")
    fi
    if ! como_www php "$MOODLE_DIR/admin/cli/install_database.php" --lang="$idioma" "${args[@]}"; then
        # El instalador intenta actualizar el paquete de idioma desde download.moodle.org y aborta
        # si la descarga falla. Si la base de datos sigue vacía, se instala en inglés y sitio.php
        # activa después el idioma con el paquete incluido en la imagen.
        esperar_bd
        if [ "$idioma" = "en" ] || [ "$ESTADO_BD" -ne 1 ]; then
            log "ERROR: la instalación de Moodle falló."
            exit 1
        fi
        log "AVISO: no se pudo actualizar el idioma '$idioma' desde Internet; se instala en inglés y luego se activa '$idioma'."
        como_www php "$MOODLE_DIR/admin/cli/install_database.php" --lang=en "${args[@]}"
    fi
    log "Instalación de Moodle completada."
}

actualizar_moodle() {
    log "Moodle ya está instalado; comprobando si hay actualizaciones pendientes..."
    como_www php "$MOODLE_DIR/admin/cli/upgrade.php" --non-interactive
}

configurar_sitio() {
    log "Aplicando la configuración del sitio..."
    if ! como_www php "$SETUP_DIR/sitio.php"; then
        log "AVISO: falló la configuración del sitio (revisa los mensajes anteriores)."
    fi
    if [ "${SEED_DEMO:-1}" = "1" ]; then
        if ! como_www php "$SETUP_DIR/demo.php"; then
            log "AVISO: falló la carga del contenido de demostración (revisa los mensajes anteriores)."
        fi
    fi
}

arrancar_apache() {
    export APACHE_MAX_WORKERS="${APACHE_MAX_WORKERS:-40}"
    set +u
    # shellcheck disable=SC1091
    . /etc/apache2/envvars
    set -u
    mkdir -p "$APACHE_RUN_DIR" "$APACHE_LOCK_DIR"
    rm -f "$APACHE_PID_FILE"
    # Moodle se llama a sí mismo usando su URL (p. ej. el chequeo del Router). Con la URL local
    # http://localhost:8080, dentro del contenedor también debe responder en ese puerto.
    local puerto
    puerto=$(printf '%s' "${MOODLE_WWWROOT:-}" | sed -nE 's#^http://[^/:]+:([0-9]+).*#\1#p')
    if [ -n "$puerto" ] && [ "$puerto" != "80" ]; then
        echo "Listen $puerto" > /etc/apache2/conf-enabled/aula-puerto.conf
    else
        rm -f /etc/apache2/conf-enabled/aula-puerto.conf
    fi
    log "Moodle listo en ${MOODLE_WWWROOT:-http://localhost:8080}"
    exec apache2 -D FOREGROUND
}

modo_web() {
    preparar_moodledata
    esperar_bd
    case "$ESTADO_BD" in
        1) instalar_moodle ;;
        0) actualizar_moodle ;;
        *)
            log "ERROR: la instalación de Moodle quedó a medias. Ejecuta './aula restablecer'."
            exit 1
            ;;
    esac
    configurar_sitio
    arrancar_apache
}

modo_cron() {
    trap 'exit 0' TERM INT
    esperar_bd
    while [ "$ESTADO_BD" -ne 0 ]; do
        sleep 10
        esperar_bd
    done
    log "Cron de Moodle activo (cada 60 segundos)."
    while :; do
        if ! como_www php "$MOODLE_DIR/admin/cli/cron.php" --keep-alive=0; then
            log "AVISO: el cron terminó con errores."
        fi
        sleep 60 &
        wait $!
    done
}

case "${1:-web}" in
    web)  modo_web ;;
    cron) modo_cron ;;
    *)    exec "$@" ;;
esac
