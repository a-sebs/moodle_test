# Imagen de Moodle sobre Ubuntu 24.04 LTS.
# Usa exactamente los paquetes de Ubuntu (PHP 8.3, Apache 2.4) que tendría una instalación
# nativa en un VPS Ubuntu 24.04, así que esta receta también documenta qué necesita Moodle.

FROM ubuntu:24.04

# Versión de Moodle: un tag (v5.3.2) o una rama (MOODLE_503_STABLE) del repositorio oficial.
ARG MOODLE_REF=v5.3.2

ENV DEBIAN_FRONTEND=noninteractive \
    LANG=C.UTF-8 \
    MOODLE_DIR=/var/www/moodle \
    MOODLE_DATA=/var/www/moodledata

# Servidor web, PHP 8.3 con las extensiones que exige Moodle 5.3, Ghostscript (anotar PDF
# en tareas) y locales en español/inglés para fechas y textos.
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
      apache2 libapache2-mod-php8.3 php8.3-cli \
      php8.3-pgsql php8.3-curl php8.3-gd php8.3-intl php8.3-mbstring php8.3-xml \
      php8.3-zip php8.3-soap php8.3-bcmath php8.3-opcache php8.3-readline \
      ghostscript curl ca-certificates locales tzdata \
 && locale-gen es_ES.UTF-8 es_EC.UTF-8 en_AU.UTF-8 en_US.UTF-8 \
 && rm -rf /var/lib/apt/lists/*

# Código de Moodle (propiedad de root, solo lectura para el servidor web).
RUN mkdir -p "$MOODLE_DIR" \
 && curl -fsSL --retry 5 --retry-delay 5 --retry-all-errors -o /tmp/moodle.tar.gz \
      "https://github.com/moodle/moodle/archive/${MOODLE_REF}.tar.gz" \
 && tar -xzf /tmp/moodle.tar.gz --strip-components=1 -C "$MOODLE_DIR" \
 && rm /tmp/moodle.tar.gz \
 && chown -R root:root "$MOODLE_DIR" \
 && chmod -R u=rwX,go=rX "$MOODLE_DIR"

# Paquetes de idioma: se descargan al construir la imagen para que la instalación no dependa
# de la red (con conexiones lentas la descarga durante la instalación puede fallar).
# Después Moodle los mantiene actualizados con su tarea programada.
ARG MOODLE_LANGS="es"
RUN set -e; \
    version=$(php -r 'foreach (["MOODLE_INTERNAL" => 1, "MATURITY_ALPHA" => 50, "MATURITY_BETA" => 100, "MATURITY_RC" => 150, "MATURITY_STABLE" => 200] as $k => $v) { define($k, $v); } include getenv("MOODLE_DIR") . "/public/version.php"; preg_match("/^\d+\.\d+/", $release, $m); echo $m[0];'); \
    mkdir -p /opt/moodle-lang; \
    for lang in $MOODLE_LANGS; do \
      curl -fsSL --retry 5 --retry-delay 5 --retry-all-errors -o "/tmp/$lang.zip" \
        "https://download.moodle.org/download.php/direct/langpack/$version/$lang.zip"; \
      php -r '$z = new ZipArchive(); if ($z->open($argv[1]) !== true) { exit(1); } $z->extractTo("/opt/moodle-lang"); $z->close();' "/tmp/$lang.zip"; \
      md5sum "/tmp/$lang.zip" | cut -d" " -f1 | tr -d "\n" > "/opt/moodle-lang/$lang/$lang.md5"; \
      rm "/tmp/$lang.zip"; \
    done

# Configuración de PHP y Apache.
COPY php-moodle.ini /etc/php/8.3/mods-available/aula-moodle.ini
COPY php-apache.ini /etc/php/8.3/apache2/conf.d/95-aula-apache.ini
COPY apache-moodle.conf /etc/apache2/sites-available/moodle.conf
RUN phpenmod aula-moodle \
 && a2dismod -q mpm_event \
 && a2enmod -q mpm_prefork php8.3 remoteip rewrite \
 && a2dissite -q 000-default \
 && a2ensite -q moodle \
 && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
 && a2enconf -q servername \
 && ln -sfT /dev/stderr /var/log/apache2/error.log \
 && ln -sfT /dev/stdout /var/log/apache2/access.log \
 && ln -sfT /dev/stdout /var/log/apache2/other_vhosts_access.log \
 && mkdir -p "$MOODLE_DATA" \
 && chown www-data:www-data "$MOODLE_DATA" \
 && chmod 2770 "$MOODLE_DATA"

# config.php de Moodle (lee los valores de las variables de entorno) y scripts de arranque.
COPY config.php "$MOODLE_DIR/config.php"
COPY dbstate.php /usr/local/lib/aula/dbstate.php
COPY entrypoint.sh /usr/local/bin/aula-entrypoint
RUN chmod 0755 /usr/local/bin/aula-entrypoint

EXPOSE 80
STOPSIGNAL SIGWINCH
ENTRYPOINT ["/usr/local/bin/aula-entrypoint"]
CMD ["web"]
