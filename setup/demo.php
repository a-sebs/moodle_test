<?php
// ─────────────────────────────────────────────────────────────────────────────
//  Crea el contenido de demostración definido en datos-demo.php.
//
//  Desde la PC:            ./aula sembrar [--rehacer]
//  Dentro del contenedor:  php /opt/aula/setup/demo.php [--rehacer]
//
//  Sin opciones solo carga la demo si todavía no existe. Con --rehacer borra lo que creó la
//  demo (cursos, usuarios y categorías de datos-demo.php) y lo vuelve a crear.
//  Usa los mismos generadores de datos que la herramienta oficial "tool_generator" de Moodle.
// ─────────────────────────────────────────────────────────────────────────────

define('CLI_SCRIPT', true);

require('/var/www/moodle/config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->libdir . '/pdflib.php');
require_once($CFG->libdir . '/resourcelib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');
require_once($CFG->dirroot . '/mod/forum/lib.php');
require_once($CFG->dirroot . '/mod/choice/lib.php');
require_once($CFG->dirroot . '/question/format.php');
require_once($CFG->dirroot . '/question/format/gift/format.php');

[$opciones, $desconocidas] = cli_get_params(['rehacer' => false, 'help' => false], ['h' => 'help']);
if ($opciones['help'] || $desconocidas) {
    echo "Uso: php demo.php [--rehacer]\n";
    exit($desconocidas ? 1 : 0);
}

raise_memory_limit(MEMORY_HUGE);
core_php_time_limit::raise();
\core\session\manager::set_user(get_admin());

$datos = require(__DIR__ . '/datos-demo.php');

if ($opciones['rehacer']) {
    aula_borrar_demo($datos);
} else if (get_config('aula_demo', 'cargada')) {
    cli_writeln('[aula] El contenido de demostración ya está cargado (usa --rehacer para regenerarlo).');
    exit(0);
}

cli_writeln('[aula] Cargando el contenido de demostración...');
$inicio = microtime(true);
try {
    $demo = new aula_demo(getenv('DEMO_PASSWORD') ?: 'Demo-2026');
    $demo->crear($datos);
} catch (\Throwable $e) {
    cli_problem('[aula] ERROR al crear la demo: ' . $e->getMessage());
    cli_problem($e->getTraceAsString());
    exit(1);
}
set_config('cargada', time(), 'aula_demo');
cli_writeln(sprintf('[aula] Demo lista: %d cursos y %d usuarios (%.0f s).',
    count($datos['cursos']), count($datos['usuarios']), microtime(true) - $inicio));

/**
 * Borra lo creado por una carga anterior de la demo.
 */
function aula_borrar_demo(array $datos): void {
    global $CFG, $DB;
    cli_writeln('[aula] Borrando el contenido de demostración anterior...');
    foreach ($datos['cursos'] as $c) {
        if ($curso = $DB->get_record('course', ['shortname' => $c['shortname']])) {
            delete_course($curso, false);
        }
    }
    foreach ($datos['usuarios'] as $u) {
        $usuario = $DB->get_record('user',
            ['username' => $u['usuario'], 'mnethostid' => $CFG->mnet_localhost_id, 'deleted' => 0]);
        if ($usuario) {
            delete_user($usuario);
        }
    }
    foreach ($datos['categorias'] as $cat) {
        if ($id = $DB->get_field('course_categories', 'id', ['idnumber' => $cat['idnumber']])) {
            core_course_category::get($id, MUST_EXIST, true)->delete_full(false);
        }
    }
    unset_config('cargada', 'aula_demo');
}

/**
 * Crea usuarios, categorías, cursos y actividades a partir de datos-demo.php.
 */
class aula_demo {
    /** @var testing_data_generator */
    private $gen;
    /** @var string contraseña de las cuentas de demostración */
    private string $clave;
    /** @var stdClass[] usuarios creados, por nombre de usuario */
    private array $usuarios = [];
    /** @var int[] ids de categorías, por idnumber */
    private array $categorias = [];
    /** @var int medianoche de hoy */
    private int $hoy;

    public function __construct(string $clave) {
        $this->gen = \core\test\phpunit\phpunit_util::get_data_generator();
        $this->clave = $clave;
        $this->hoy = usergetmidnight(time());
    }

    public function crear(array $datos): void {
        foreach ($datos['usuarios'] as $u) {
            $this->crear_usuario($u);
        }
        foreach ($datos['categorias'] as $c) {
            $categoria = $this->gen->create_category([
                'name' => $c['nombre'],
                'idnumber' => $c['idnumber'],
                'description' => $c['descripcion'] ?? '',
                'descriptionformat' => FORMAT_HTML,
            ]);
            $this->categorias[$c['idnumber']] = $categoria->id;
        }
        foreach ($datos['cursos'] as $c) {
            $this->crear_curso($c);
        }
    }

    // ── Usuarios ─────────────────────────────────────────────────────────────

    private function crear_usuario(array $u): void {
        global $DB;
        $usuario = $this->gen->create_user([
            'username' => $u['usuario'],
            'password' => $this->clave,
            'firstname' => $u['nombre'],
            'lastname' => $u['apellido'],
            'email' => $u['usuario'] . '@example.com',
            'city' => $u['ciudad'] ?? '',
            'country' => getenv('MOODLE_COUNTRY') ?: 'EC',
            'lang' => getenv('MOODLE_LANG') ?: 'es',
            'timezone' => '99',
            'description' => $u['descripcion'] ?? '',
        ]);
        if (!empty($u['rol_sistema'])) {
            $rol = $DB->get_field('role', 'id', ['shortname' => $u['rol_sistema']], MUST_EXIST);
            role_assign($rol, $usuario->id, context_system::instance()->id);
        }
        $this->usuarios[$u['usuario']] = $usuario;
    }

    private function usuario(string $nombre): stdClass {
        if (!isset($this->usuarios[$nombre])) {
            throw new coding_exception("El usuario '{$nombre}' no está definido en datos-demo.php");
        }
        return $this->usuarios[$nombre];
    }

    /** Ejecuta una función como otro usuario (para que el registro y las notificaciones sean realistas). */
    private function como(stdClass $usuario, callable $funcion) {
        \core\session\manager::set_user($usuario);
        // Los permisos quedan en caché durante el proceso y no verían las matrículas recién creadas.
        reload_all_capabilities();
        try {
            return $funcion();
        } finally {
            \core\session\manager::set_user(get_admin());
        }
    }

    // ── Cursos ───────────────────────────────────────────────────────────────

    private function crear_curso(array $c): void {
        cli_writeln("[aula]   Curso {$c['shortname']}: {$c['fullname']}");
        $curso = $this->gen->create_course([
            'fullname' => $c['fullname'],
            'shortname' => $c['shortname'],
            'idnumber' => $c['shortname'],
            'category' => $this->categorias[$c['categoria']],
            'summary' => $c['resumen'],
            'summaryformat' => FORMAT_HTML,
            'format' => 'topics',
            'numsections' => count($c['secciones']),
            'startdate' => $this->hoy - 14 * DAYSECS,
            'enddate' => $this->hoy + 120 * DAYSECS,
            'enablecompletion' => 1,
            'showcompletionconditions' => 1,
        ], ['createsections' => true]);

        $this->configurar_calificaciones($curso);

        foreach ($c['docentes'] as $u) {
            $this->gen->enrol_user($this->usuario($u)->id, $curso->id, 'editingteacher');
        }
        foreach ($c['estudiantes'] as $u) {
            $this->gen->enrol_user($this->usuario($u)->id, $curso->id, 'student');
        }
        foreach ($c['grupos'] ?? [] as $nombre => $miembros) {
            $grupo = $this->gen->create_group(['courseid' => $curso->id, 'name' => $nombre]);
            foreach ($miembros as $u) {
                $this->gen->create_group_member(['groupid' => $grupo->id, 'userid' => $this->usuario($u)->id]);
            }
        }

        foreach ($c['secciones'] as $i => $s) {
            $this->nombrar_seccion($curso, $i + 1, $s['nombre'], $s['resumen'] ?? '');
        }

        if (!empty($c['aviso'])) {
            $this->crear_aviso($curso, $c['aviso']);
        }

        $docente = $this->usuario($c['docentes'][0]);
        foreach ($c['general'] ?? [] as $a) {
            $this->crear_actividad($curso, 0, $a, $docente);
        }
        foreach ($c['secciones'] as $i => $s) {
            foreach ($s['actividades'] as $a) {
                $this->crear_actividad($curso, $i + 1, $a, $docente);
            }
        }

        $this->marcar_lecturas_vistas($curso, $c);
    }

    /** Calificación final del curso: promedio de las actividades calificadas, sobre 10. */
    private function configurar_calificaciones(stdClass $curso): void {
        $categoria = grade_category::fetch_course_category($curso->id);
        $categoria->aggregation = GRADE_AGGREGATE_MEAN;
        $categoria->update('aula');
        $item = $categoria->load_grade_item();
        $item->grademax = 10;
        $item->update('aula');
    }

    /** Información de módulos del curso, recargada (la caché no ve las actividades recién creadas). */
    private function modinfo(int $courseid): course_modinfo {
        get_fast_modinfo($courseid, 0, true);
        return get_fast_modinfo($courseid);
    }

    private function nombrar_seccion(stdClass $curso, int $numero, string $nombre, string $resumen): void {
        $seccion = get_fast_modinfo($curso->id)->get_section_info($numero);
        course_update_section($curso, $seccion, [
            'name' => $nombre,
            'summary' => $resumen,
            'summaryformat' => FORMAT_HTML,
        ]);
    }

    private function crear_aviso(stdClass $curso, array $aviso): void {
        $foro = forum_get_course_forum($curso->id, 'news');
        $this->gen->get_plugin_generator('mod_forum')->create_discussion([
            'course' => $curso->id,
            'forum' => $foro->id,
            'userid' => $this->usuario($aviso['autor'])->id,
            'name' => $aviso['asunto'],
            'message' => $aviso['mensaje'],
            'messageformat' => FORMAT_HTML,
        ]);
    }

    /** Marca como vistas las lecturas de la sección general y la Unidad 1 para los estudiantes activos. */
    private function marcar_lecturas_vistas(stdClass $curso, array $c): void {
        $completion = new completion_info($curso);
        $modinfo = $this->modinfo($curso->id);
        foreach ($modinfo->get_cms() as $cm) {
            if ($cm->sectionnum > 1 || !in_array($cm->modname, ['page', 'url', 'resource'])) {
                continue;
            }
            foreach ($c['estudiantes'] as $u) {
                if ($u !== 'estudiante') {
                    $completion->set_module_viewed($cm, $this->usuario($u)->id);
                }
            }
        }
    }

    // ── Actividades ──────────────────────────────────────────────────────────

    private function crear_actividad(stdClass $curso, int $seccion, array $a, stdClass $docente): void {
        $base = [
            'course' => $curso->id,
            'section' => $seccion,
            'name' => $a['nombre'],
            'intro' => $a['descripcion'] ?? '',
            'introformat' => FORMAT_HTML,
            'completion' => COMPLETION_TRACKING_AUTOMATIC,
        ];
        switch ($a['tipo']) {
            case 'page':
                $this->gen->create_module('page', $base + [
                    'content' => $a['contenido'],
                    'contentformat' => FORMAT_HTML,
                    'completionview' => COMPLETION_VIEW_REQUIRED,
                ]);
                break;
            case 'url':
                $this->gen->create_module('url', $base + [
                    'externalurl' => $a['url'],
                    'display' => RESOURCELIB_DISPLAY_NEW,
                    'completionview' => COMPLETION_VIEW_REQUIRED,
                ]);
                break;
            case 'pdf':
                $this->gen->create_module('resource', $base + [
                    'files' => $this->archivo_borrador($a['archivo'], $this->generar_pdf($a['nombre'], $a['html'])),
                    'completionview' => COMPLETION_VIEW_REQUIRED,
                ]);
                break;
            case 'assign':
                $this->crear_tarea($curso, $base, $a, $docente);
                break;
            case 'forum':
                $this->crear_foro($curso, $base, $a);
                break;
            case 'quiz':
                $this->crear_cuestionario($curso, $base, $a);
                break;
            case 'choice':
                $this->crear_consulta($curso, $base, $a);
                break;
            default:
                throw new coding_exception("Tipo de actividad desconocido: {$a['tipo']}");
        }
    }

    /** Fecha a las 23:55 del día indicado (días desde hoy). */
    private function fecha(int $dias): int {
        return $this->hoy + $dias * DAYSECS + 23 * HOURSECS + 55 * MINSECS;
    }

    private function crear_tarea(stdClass $curso, array $base, array $a, stdClass $docente): void {
        global $DB;
        $vence = $this->fecha((int) $a['vence']);
        $tarea = $this->gen->create_module('assign', $base + [
            'allowsubmissionsfromdate' => $this->hoy - 14 * DAYSECS,
            'duedate' => $vence,
            'gradingduedate' => $vence + 7 * DAYSECS,
            'grade' => 10,
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
            'assignsubmission_file_enabled' => 1,
            'assignsubmission_file_maxfiles' => 3,
            'assignfeedback_comments_enabled' => 1,
            'completionsubmit' => 1,
        ]);
        [$course, $cm] = get_course_and_cm_from_cmid($tarea->cmid, 'assign');
        $assign = new assign(context_module::instance($cm->id), $cm, $course);
        $momento = min(time(), $vence) - 2 * DAYSECS;

        foreach ($a['entregas'] ?? [] as $usuario => $entrega) {
            $estudiante = $this->usuario($usuario);
            $this->gen->get_plugin_generator('mod_assign')->create_submission([
                'userid' => $estudiante->id,
                'cmid' => $tarea->cmid,
                'onlinetext' => $entrega['texto'],
                'status' => ASSIGN_SUBMISSION_STATUS_SUBMITTED,
            ]);
            // Fecha de entrega realista (antes del vencimiento).
            $DB->set_field('assign_submission', 'timemodified', $momento,
                ['assignment' => $tarea->id, 'userid' => $estudiante->id]);
            $momento += HOURSECS * 3;

            if (isset($entrega['nota'])) {
                $this->como($docente, function() use ($assign, $estudiante, $entrega) {
                    $assign->save_grade($estudiante->id, (object) [
                        'grade' => $entrega['nota'],
                        'attemptnumber' => -1,
                        'sendstudentnotifications' => false,
                        'assignfeedbackcomments_editor' => [
                            'text' => '<p>' . s($entrega['comentario'] ?? '') . '</p>',
                            'format' => FORMAT_HTML,
                        ],
                    ]);
                });
            }
        }
    }

    private function crear_foro(stdClass $curso, array $base, array $a): void {
        global $DB;
        $foro = $this->gen->create_module('forum', $base + [
            'type' => 'general',
            'completionposts' => 1,
        ]);
        $generador = $this->gen->get_plugin_generator('mod_forum');
        $momento = time() - 5 * DAYSECS;
        $participantes = [];

        foreach ($a['discusiones'] ?? [] as $d) {
            $autor = $this->usuario($d['autor']);
            $discusion = $generador->create_discussion([
                'course' => $curso->id,
                'forum' => $foro->id,
                'userid' => $autor->id,
                'name' => $d['asunto'],
                'message' => $d['mensaje'],
                'messageformat' => FORMAT_HTML,
                'timemodified' => $momento,
            ]);
            $participantes[$autor->id] = true;
            $primero = $DB->get_field('forum_posts', 'id', ['discussion' => $discusion->id, 'parent' => 0]);
            foreach ($d['respuestas'] ?? [] as $r) {
                $momento += 2 * HOURSECS;
                $autor = $this->usuario($r['autor']);
                $generador->create_post([
                    'discussion' => $discusion->id,
                    'parent' => $primero,
                    'userid' => $autor->id,
                    'subject' => 'Re: ' . $d['asunto'],
                    'message' => $r['mensaje'],
                    'messageformat' => FORMAT_HTML,
                    'created' => $momento,
                    'modified' => $momento,
                ]);
                $participantes[$autor->id] = true;
            }
            $momento += DAYSECS;
        }

        // Los mensajes creados por el generador no recalculan la finalización: hacerlo aquí.
        $completion = new completion_info($curso);
        $cm = $this->modinfo($curso->id)->get_cm($foro->cmid);
        foreach (array_keys($participantes) as $userid) {
            $completion->update_state($cm, COMPLETION_UNKNOWN, $userid);
        }
    }

    private function crear_cuestionario(stdClass $curso, array $base, array $a): void {
        $quiz = $this->gen->create_module('quiz', $base + [
            'timeopen' => $this->hoy - 7 * DAYSECS,
            'timeclose' => $this->fecha((int) ($a['cierra'] ?? 14)),
            'attempts' => $a['intentos_permitidos'] ?? 2,
            'grade' => 10,
            'gradepass' => $a['nota_aprobacion'] ?? 6,
            'questionsperpage' => 0,
            'preferredbehaviour' => 'deferredfeedback',
            'completionusegrade' => 1,
        ]);
        $this->importar_preguntas($quiz, $curso, __DIR__ . '/preguntas/' . $a['gift']);
        foreach ($a['intentos'] ?? [] as $usuario => $fraccion) {
            $this->simular_intento($quiz, $this->usuario($usuario), (float) $fraccion);
        }
    }

    /** Importa un archivo GIFT al banco de preguntas del cuestionario y añade las preguntas. */
    private function importar_preguntas(stdClass $quiz, stdClass $curso, string $archivo): void {
        $contexto = context_module::instance($quiz->cmid);
        $categoria = question_get_default_category($contexto->id, true);

        $formato = new qformat_gift();
        $formato->setCategory($categoria);
        $formato->setContexts([$contexto]);
        $formato->setCourse($curso);
        $formato->setFilename($archivo);
        $formato->setRealfilename(basename($archivo));
        $formato->setMatchgrades('error');
        $formato->setCatfromfile(false);
        $formato->setContextfromfile(false);
        $formato->setStoponerror(true);

        ob_start();
        $ok = $formato->importpreprocess() && $formato->importprocess() && $formato->importpostprocess();
        $salida = ob_get_clean();
        if (!$ok || empty($formato->questionids)) {
            throw new moodle_exception('No se pudieron importar las preguntas de ' . basename($archivo) . ': '
                . trim(strip_tags($salida)));
        }
        foreach ($formato->questionids as $questionid) {
            quiz_add_quiz_question($questionid, $quiz, 1);
        }
        \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator()->recompute_quiz_sumgrades();
    }

    /** Simula que un estudiante resuelve el cuestionario acertando la fracción indicada de preguntas. */
    private function simular_intento(stdClass $quiz, stdClass $estudiante, float $fraccion): void {
        $this->como($estudiante, function() use ($quiz, $estudiante, $fraccion) {
            $intento = $this->gen->get_plugin_generator('mod_quiz')->create_attempt($quiz->id, $estudiante->id);
            $attemptobj = \mod_quiz\quiz_attempt::create($intento->id);
            $slots = $attemptobj->get_slots();
            $correctas = (int) round($fraccion * count($slots));

            $postdata = ['slots' => implode(',', $slots)];
            foreach (array_values($slots) as $i => $slot) {
                $qa = $attemptobj->get_question_attempt($slot);
                $respuesta = $i < $correctas ? $qa->get_correct_response() : $this->respuesta_incorrecta($qa);
                foreach ($respuesta as $nombre => $valor) {
                    $postdata[$qa->get_qt_field_name($nombre)] = $valor;
                }
                $postdata[$qa->get_control_field_name('sequencecheck')] = $qa->get_sequence_check_count();
            }
            $ahora = time();
            $attemptobj->process_submitted_actions($ahora, false, $postdata);
            $attemptobj->process_submit($ahora, false);
            $attemptobj->process_grade_submission($ahora);
        });
    }

    private function respuesta_incorrecta(question_attempt $qa): array {
        $pregunta = $qa->get_question();
        $correcta = $qa->get_correct_response();
        switch ($pregunta->get_type_name()) {
            case 'truefalse':
                return ['answer' => empty($correcta['answer']) ? 1 : 0];
            case 'multichoice':
                return ['answer' => ((int) $correcta['answer'] + 1) % count($pregunta->answers)];
            default:
                return ['answer' => 'no sé'];
        }
    }

    private function crear_consulta(stdClass $curso, array $base, array $a): void {
        global $DB;
        $consulta = $this->gen->create_module('choice', $base + [
            'option' => $a['opciones'],
            'showresults' => CHOICE_SHOWRESULTS_AFTER_ANSWER,
            'completionsubmit' => 1,
        ]);
        $opciones = array_keys($DB->get_records('choice_options', ['choiceid' => $consulta->id], 'id ASC', 'id'));
        $choice = $DB->get_record('choice', ['id' => $consulta->id], '*', MUST_EXIST);
        [$course, $cm] = get_course_and_cm_from_instance($consulta->id, 'choice');
        foreach ($a['respuestas'] ?? [] as $usuario => $indice) {
            $estudiante = $this->usuario($usuario);
            $this->como($estudiante, function() use ($opciones, $indice, $choice, $estudiante, $course, $cm) {
                choice_user_submit_response($opciones[$indice], $choice, $estudiante->id, $course, $cm);
            });
        }
    }

    // ── Archivos ─────────────────────────────────────────────────────────────

    /** Genera un PDF con la librería TCPDF incluida en Moodle. */
    private function generar_pdf(string $titulo, string $html): string {
        global $SITE;
        $pdf = new pdf();
        $pdf->SetTitle($titulo);
        $pdf->SetAuthor(format_string($SITE->fullname));
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
        $pdf->SetFont('freesans', '', 11);
        $pdf->writeHTML($html);
        return $pdf->Output('', 'S');
    }

    /** Guarda un archivo en el área de borradores del usuario actual y devuelve su itemid. */
    private function archivo_borrador(string $nombre, string $contenido): int {
        global $USER;
        $itemid = file_get_unused_draft_itemid();
        get_file_storage()->create_file_from_string([
            'contextid' => context_user::instance($USER->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => $nombre,
        ], $contenido);
        return $itemid;
    }
}
