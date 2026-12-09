<?php
// Estado de la base de datos de Moodle, usado por el script de arranque.
// Código de salida: 0 = Moodle instalado · 1 = BD vacía · 2 = BD no disponible · 3 = instalación incompleta.

$quote = static fn(string $value): string => "'" . addcslashes($value, "'\\") . "'";

$conn = @pg_connect(sprintf(
    'host=%s port=5432 dbname=%s user=%s password=%s connect_timeout=5',
    $quote(getenv('DB_HOST') ?: 'db'),
    $quote(getenv('DB_NAME') ?: 'moodle'),
    $quote(getenv('DB_USER') ?: 'moodle'),
    $quote(getenv('DB_PASSWORD') ?: '')
));
if (!$conn) {
    exit(2);
}

$result = @pg_query($conn, "SELECT to_regclass('public.mdl_config') IS NOT NULL");
if (!$result || pg_fetch_result($result, 0, 0) !== 't') {
    exit(1);
}

$result = @pg_query($conn, "SELECT 1 FROM mdl_config WHERE name = 'version'");
if (!$result || pg_num_rows($result) === 0) {
    exit(3);
}
exit(0);
