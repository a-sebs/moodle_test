<?php  // Configuración de Moodle para Docker: todos los valores salen de variables de entorno (.env).

unset($CFG);
global $CFG;
$CFG = new stdClass();

// Base de datos (servicio "db" de compose.yaml).
$CFG->dbtype    = 'pgsql';
$CFG->dblibrary = 'native';
$CFG->dbhost    = getenv('DB_HOST') ?: 'db';
$CFG->dbname    = getenv('DB_NAME') ?: 'moodle';
$CFG->dbuser    = getenv('DB_USER') ?: 'moodle';
$CFG->dbpass    = getenv('DB_PASSWORD') ?: '';
$CFG->prefix    = 'mdl_';
$CFG->dboptions = [
    'dbpersist' => 0,
    'dbport'    => 5432,
    'dbsocket'  => '',
];

// URL del sitio. "./aula publicar" la cambia por la URL del túnel de Cloudflare.
$CFG->wwwroot  = rtrim(getenv('MOODLE_WWWROOT') ?: 'http://localhost:8080', '/');
$CFG->dataroot = '/var/www/moodledata';
$CFG->admin    = 'admin';
$CFG->directorypermissions = 02770;

// Cloudflare termina el HTTPS y reenvía HTTP al contenedor: Moodle debe generar enlaces https.
if (strpos($CFG->wwwroot, 'https://') === 0) {
    $CFG->sslproxy = true;
}

// Apache ya envía las rutas que no existen a /r.php (Router de Moodle, obligatorio desde 5.1).
$CFG->routerconfigured = true;

// Rutas a programas externos; impedir cambiarlas desde la web.
$CFG->pathtogs = '/usr/bin/gs';
$CFG->pathtodu = '/usr/bin/du';
$CFG->preventexecpath = true;

// La demo no tiene servidor de correo: no intentar enviar emails.
// Para activar el correo en un VPS, elimina esta línea y configura SMTP en
// Administración del sitio > Servidor > Correo electrónico.
$CFG->noemailever = true;

require_once(__DIR__ . '/lib/setup.php');

// No hay etiqueta de cierre de PHP a propósito (evita espacios en blanco accidentales).
