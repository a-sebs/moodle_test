<?php
// ─────────────────────────────────────────────────────────────────────────────
//  Configuración del sitio "como código".
//  Se ejecuta en cada arranque del contenedor, pero solo vuelve a aplicar los ajustes cuando
//  cambian los valores de .env o los archivos de branding/ (así se respetan los cambios que
//  hagas desde la web mientras .env no cambie).
// ─────────────────────────────────────────────────────────────────────────────

define('CLI_SCRIPT', true);

require('/var/www/moodle/config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/adminlib.php');

// Sube este número si cambias la lógica de este script, para forzar que se vuelva a aplicar.
const AULA_SITIO_VERSION = 3;
const AULA_BRANDING = '/opt/aula/branding';

\core\session\manager::set_user(get_admin());

/** Lee una variable de entorno con valor por defecto. */
function aula_env(string $nombre, string $defecto = ''): string {
    $valor = getenv($nombre);
    return ($valor === false || $valor === '') ? $defecto : $valor;
}

/** Guarda una imagen de branding/ en un ajuste de archivo de "core_admin" (logo, logo compacto, favicon). */
function aula_guardar_imagen(string $area, string $ruta): void {
    $fs = get_file_storage();
    $contexto = context_system::instance();
    $fs->delete_area_files($contexto->id, 'core_admin', $area, 0);
    if (!is_readable($ruta)) {
        set_config($area, '', 'core_admin');
        return;
    }
    $nombre = basename($ruta);
    $fs->create_file_from_pathname([
        'contextid' => $contexto->id,
        'component' => 'core_admin',
        'filearea' => $area,
        'itemid' => 0,
        'filepath' => '/',
        'filename' => $nombre,
    ], $ruta);
    set_config($area, '/' . $nombre, 'core_admin');
}

// 1) Si cambió la URL (por ejemplo, una nueva URL del túnel) hay que purgar las cachés:
//    el CSS del tema guarda URLs absolutas de imágenes y fuentes.
$urlcambiada = get_config('aula', 'wwwroot') !== $CFG->wwwroot;
if ($urlcambiada) {
    set_config('wwwroot', $CFG->wwwroot, 'aula');
    cli_writeln("[aula] URL del sitio: {$CFG->wwwroot}");
}

// 2) Valores gestionados desde .env y branding/.
$logo = AULA_BRANDING . '/logo.png';
$logocompacto = AULA_BRANDING . '/logo-compacto.png';
$valores = [
    'version' => AULA_SITIO_VERSION,
    'lang' => aula_env('MOODLE_LANG', 'es'),
    'timezone' => aula_env('MOODLE_TIMEZONE', 'America/Guayaquil'),
    'country' => aula_env('MOODLE_COUNTRY', 'EC'),
    'fullname' => aula_env('SITE_FULLNAME', 'Aula Virtual Demo'),
    'shortname' => aula_env('SITE_SHORTNAME', 'AulaDemo'),
    'summary' => aula_env('SITE_SUMMARY'),
    'brandcolor' => aula_env('BRAND_COLOR', '#0b5394'),
    'loginhint' => aula_env('DEMO_LOGIN_HINT', '1') === '1' && aula_env('SEED_DEMO', '1') === '1',
    'demopassword' => aula_env('DEMO_PASSWORD', 'Demo-2026'),
    'logo' => is_readable($logo) ? sha1_file($logo) : '',
    'logocompacto' => is_readable($logocompacto) ? sha1_file($logocompacto) : '',
];
$hash = sha1(json_encode($valores));
if (get_config('aula', 'sitiohash') === $hash) {
    if ($urlcambiada) {
        purge_all_caches();
        cli_writeln('[aula] Cachés purgadas por el cambio de URL.');
    }
    cli_writeln('[aula] Configuración del sitio sin cambios.');
    exit(0);
}

// Idioma (si el paquete no se pudo descargar al instalar, se intenta de nuevo).
$sm = get_string_manager();
if (!$sm->translation_exists($valores['lang'], false)) {
    try {
        (new \tool_langimport\controller())->install_languagepacks($valores['lang']);
        $sm->reset_caches();
    } catch (\Throwable $e) {
        cli_problem("[aula] No se pudo instalar el idioma '{$valores['lang']}': " . $e->getMessage());
    }
}
if ($sm->translation_exists($valores['lang'], false)) {
    set_config('lang', $valores['lang']);
    // El administrador se crea con el idioma de la instalación (inglés si falló la descarga del idioma).
    $DB->set_field('user', 'lang', $valores['lang'], ['id' => get_admin()->id]);
    // La categoría que crea el instalador: traducir su nombre si quedó en inglés.
    $DB->set_field('course_categories', 'name',
        $sm->get_string('defaultcategoryname', 'moodle', null, $valores['lang']),
        ['name' => $sm->get_string('defaultcategoryname', 'moodle', null, 'en')]);
}

// Región.
set_config('timezone', $valores['timezone']);
set_config('country', $valores['country']);

// Nombre del sitio y texto de la portada.
$DB->update_record('course', (object) [
    'id' => SITEID,
    'fullname' => $valores['fullname'],
    'shortname' => $valores['shortname'],
    'summary' => '<p>' . s($valores['summary']) . '</p>',
    'summaryformat' => FORMAT_HTML,
]);

// Portada (Moodle 5 obliga a iniciar sesión por defecto): cursos del usuario y avisos.
set_config('frontpageloggedin', '5,0'); // FRONTPAGEENROLLEDCOURSELIST, FRONTPAGENEWS

// Sitio de demostración: sin mensajes de depuración.
set_config('debug', 0);
set_config('debugdisplay', 0);

// Marca: color principal (botones, enlaces), acento en la barra superior y logos.
set_config('brandcolor', $valores['brandcolor'], 'theme_boost');
set_config('scss', <<<'SCSS'
// Generado por setup/sitio.php a partir de BRAND_COLOR (.env).
.navbar.fixed-top {
    border-bottom: 3px solid $primary;
}
SCSS, 'theme_boost');
aula_guardar_imagen('logo', $logo);
aula_guardar_imagen('logocompact', $logocompacto);
aula_guardar_imagen('favicon', $logocompacto);

// App móvil de Moodle: usar la clase del ajuste (no set_config) porque, además, activa los
// servicios web, el protocolo REST y el servicio "moodle_mobile_app".
(new admin_setting_enablemobileservice('enablemobilewebservice', '', '', 0))->write_setting(1);

// Cuentas de demostración visibles en la página de acceso.
if ($valores['loginhint']) {
    $clave = s($valores['demopassword']);
    set_config('auth_instructions',
        "<p><strong>Cuentas de demostración</strong> (contraseña: <strong>{$clave}</strong>)</p>"
        . '<ul>'
        . '<li><strong>estudiante</strong> — vista de estudiante</li>'
        . '<li><strong>docente</strong> — vista de docente</li>'
        . '<li><strong>coordinador</strong> — gestor de la plataforma</li>'
        . '</ul>');
} else {
    set_config('auth_instructions', '');
}

purge_all_caches();
set_config('sitiohash', $hash, 'aula');
cli_writeln('[aula] Configuración del sitio aplicada.');
