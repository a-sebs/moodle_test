<?php
// ─────────────────────────────────────────────────────────────────────────────
//  CONTENIDO DE LA DEMOSTRACIÓN
//  Edita este archivo y regenera la demo con:  ./aula sembrar --rehacer
//
//  Notas:
//  - Todas las cuentas usan la contraseña DEMO_PASSWORD de .env (por defecto Demo-2026).
//  - 'vence' y 'cierra' son días contados desde hoy (negativo = en el pasado).
//  - Las notas van sobre 10. En las entregas, 'nota' => null deja la entrega pendiente de calificar.
//  - En los cuestionarios, 'intentos' indica la fracción de respuestas correctas de cada estudiante.
//  - Tipos de actividad: page, url, pdf, assign, forum, quiz, choice.
// ─────────────────────────────────────────────────────────────────────────────

defined('MOODLE_INTERNAL') || die();

return [

    'usuarios' => [
        // 'rol_sistema' => 'manager' da el rol de Gestor en todo el sitio.
        ['usuario' => 'coordinador', 'nombre' => 'Patricia', 'apellido' => 'Cevallos Mora', 'ciudad' => 'Quito',
            'rol_sistema' => 'manager'],
        ['usuario' => 'docente', 'nombre' => 'María Fernanda', 'apellido' => 'Andrade Vera', 'ciudad' => 'Guayaquil'],
        ['usuario' => 'docente2', 'nombre' => 'Jorge Luis', 'apellido' => 'Salazar Ortiz', 'ciudad' => 'Cuenca'],
        ['usuario' => 'estudiante', 'nombre' => 'Carlos Andrés', 'apellido' => 'Quishpe Guamán', 'ciudad' => 'Quito'],
        ['usuario' => 'estudiante2', 'nombre' => 'Daniela', 'apellido' => 'Zambrano Paredes', 'ciudad' => 'Manta'],
        ['usuario' => 'estudiante3', 'nombre' => 'Kevin', 'apellido' => 'Mendoza Torres', 'ciudad' => 'Guayaquil'],
        ['usuario' => 'estudiante4', 'nombre' => 'Valeria', 'apellido' => 'Benítez Loor', 'ciudad' => 'Portoviejo'],
        ['usuario' => 'estudiante5', 'nombre' => 'José Miguel', 'apellido' => 'Chávez Rivera', 'ciudad' => 'Ambato'],
        ['usuario' => 'estudiante6', 'nombre' => 'Camila', 'apellido' => 'Ortega Villacís', 'ciudad' => 'Quito'],
        ['usuario' => 'estudiante7', 'nombre' => 'Luis Fernando', 'apellido' => 'Pacheco Alvarado', 'ciudad' => 'Loja'],
        ['usuario' => 'estudiante8', 'nombre' => 'Ana Belén', 'apellido' => 'Suárez Espinoza', 'ciudad' => 'Riobamba'],
    ],

    'categorias' => [
        ['idnumber' => 'AULA-ADM', 'nombre' => 'Administración y Negocios',
            'descripcion' => 'Cursos del área de administración, finanzas y proyectos.'],
        ['idnumber' => 'AULA-ING', 'nombre' => 'Ingeniería y Tecnología',
            'descripcion' => 'Cursos de programación, sistemas y tecnologías de la información.'],
        ['idnumber' => 'AULA-GEN', 'nombre' => 'Formación General',
            'descripcion' => 'Asignaturas transversales comunes a todas las carreras.'],
    ],

    'cursos' => [

        // ─────────────────────────────────────────────────────────────────────
        [
            'shortname' => 'FEP-101',
            'fullname' => 'Formulación y Evaluación de Proyectos',
            'categoria' => 'AULA-ADM',
            'resumen' => '<p>Asignatura teórico-práctica en la que aprenderás a identificar, formular y evaluar '
                . 'proyectos de inversión: desde el diagnóstico del problema hasta los indicadores financieros '
                . '(VAN, TIR y relación beneficio/costo) que sustentan la decisión de invertir.</p>',
            'docentes' => ['docente'],
            'estudiantes' => ['estudiante', 'estudiante2', 'estudiante3', 'estudiante4',
                'estudiante5', 'estudiante6', 'estudiante7', 'estudiante8'],
            'grupos' => [
                'Paralelo A' => ['estudiante', 'estudiante2', 'estudiante3', 'estudiante4'],
                'Paralelo B' => ['estudiante5', 'estudiante6', 'estudiante7', 'estudiante8'],
            ],
            'aviso' => [
                'autor' => 'docente',
                'asunto' => 'Bienvenidos al curso',
                'mensaje' => '<p>Estimados estudiantes:</p><p>Les doy la bienvenida a <strong>Formulación y '
                    . 'Evaluación de Proyectos</strong>. Revisen la guía del curso y las lecturas de la Unidad 1. '
                    . 'La primera tarea vence la próxima semana y el cuestionario de la Unidad 4 estará abierto '
                    . 'durante dos semanas.</p><p>¡Muchos éxitos!</p>',
            ],
            'general' => [
                [
                    'tipo' => 'pdf',
                    'nombre' => 'Guía del curso (PDF)',
                    'archivo' => 'guia-formulacion-evaluacion-proyectos.pdf',
                    'html' => <<<'HTML'
<h1>Formulación y Evaluación de Proyectos</h1>
<h2>Guía del curso</h2>
<p><b>Código:</b> FEP-101 &nbsp; <b>Modalidad:</b> en línea &nbsp; <b>Créditos:</b> 4</p>
<h3>Objetivo general</h3>
<p>Formular y evaluar proyectos de inversión aplicando herramientas de diagnóstico, estudio de mercado,
estudio técnico y evaluación financiera, para fundamentar decisiones de inversión.</p>
<h3>Unidades</h3>
<ol>
  <li>Diagnóstico y perfil del proyecto</li>
  <li>Estudio de mercado</li>
  <li>Estudio técnico y organizacional</li>
  <li>Evaluación financiera (VAN, TIR, relación beneficio/costo)</li>
</ol>
<h3>Evaluación</h3>
<table border="1" cellpadding="4">
  <tr><th>Componente</th><th>Peso</th></tr>
  <tr><td>Tareas</td><td>40 %</td></tr>
  <tr><td>Cuestionarios</td><td>30 %</td></tr>
  <tr><td>Proyecto final</td><td>30 %</td></tr>
</table>
<h3>Bibliografía</h3>
<ul>
  <li>Sapag Chain, N. y Sapag Chain, R. <i>Preparación y evaluación de proyectos</i>. McGraw-Hill.</li>
  <li>Baca Urbina, G. <i>Evaluación de proyectos</i>. McGraw-Hill.</li>
</ul>
HTML,
                ],
                [
                    'tipo' => 'choice',
                    'nombre' => 'Consulta: Horario de tutorías',
                    'descripcion' => '<p>Elige el horario que prefieres para las tutorías en línea.</p>',
                    'opciones' => ['Lunes 18:00', 'Miércoles 18:00', 'Sábado 10:00'],
                    'respuestas' => ['estudiante2' => 0, 'estudiante3' => 2, 'estudiante4' => 2,
                        'estudiante5' => 1, 'estudiante6' => 2],
                ],
                [
                    'tipo' => 'forum',
                    'nombre' => 'Foro de dudas y consultas',
                    'descripcion' => '<p>Publica aquí tus preguntas sobre el curso; responderé en menos de 24 horas.</p>',
                    'discusiones' => [
                        [
                            'autor' => 'estudiante5',
                            'asunto' => '¿La Tarea 1 se entrega en Word o en PDF?',
                            'mensaje' => '<p>Buenas tardes, profesora. ¿En qué formato debemos subir la Tarea 1?</p>',
                            'respuestas' => [
                                ['autor' => 'docente', 'mensaje' => '<p>Hola, José Miguel. Puedes escribirla '
                                    . 'directamente en el editor de la tarea o adjuntar un archivo PDF.</p>'],
                            ],
                        ],
                    ],
                ],
            ],
            'secciones' => [
                [
                    'nombre' => 'Unidad 1: Diagnóstico y perfil del proyecto',
                    'resumen' => '<p>Identificación del problema u oportunidad, árbol de problemas y perfil del proyecto.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: ¿Qué es un proyecto de inversión?',
                            'contenido' => <<<'HTML'
<h3>¿Qué es un proyecto de inversión?</h3>
<p>Un <strong>proyecto de inversión</strong> es una propuesta ordenada de acciones que, con recursos limitados,
busca resolver un problema o aprovechar una oportunidad generando beneficios en un horizonte de tiempo definido.</p>
<h4>Ciclo de vida del proyecto</h4>
<ol>
  <li><strong>Preinversión:</strong> idea, perfil, prefactibilidad y factibilidad.</li>
  <li><strong>Inversión:</strong> ejecución, compras, construcción y puesta en marcha.</li>
  <li><strong>Operación:</strong> funcionamiento y generación de beneficios.</li>
</ol>
<h4>Niveles de estudio</h4>
<p>A medida que avanza la preinversión, la información es más precisa y costosa: el <em>perfil</em> usa
información secundaria; la <em>prefactibilidad</em> profundiza en mercado, técnica y finanzas; la
<em>factibilidad</em> afina las cifras para la decisión final.</p>
<p><strong>Para reflexionar:</strong> ¿qué problema de tu comunidad podría resolverse con un proyecto?</p>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Proyecto (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Proyecto',
                        ],
                        [
                            'tipo' => 'assign',
                            'nombre' => 'Tarea 1: Perfil del proyecto',
                            'descripcion' => '<p>Redacta el <strong>perfil</strong> de una idea de proyecto (máximo dos '
                                . 'páginas) que incluya:</p><ul><li>Problema u oportunidad identificada.</li>'
                                . '<li>Beneficiarios.</li><li>Objetivo general.</li><li>Al menos dos alternativas de '
                                . 'solución.</li></ul>',
                            'vence' => 5,
                            'entregas' => [
                                'estudiante2' => [
                                    'texto' => '<p><strong>Cafetería saludable en el campus.</strong> El 70 % de los '
                                        . 'estudiantes encuestados no encuentra opciones de comida saludable a precios '
                                        . 'accesibles. Objetivo: ofrecer menús balanceados a menos de 3 USD. '
                                        . 'Alternativas: local propio o convenio con un proveedor externo.</p>',
                                    'nota' => 8.8,
                                    'comentario' => 'Muy buen diagnóstico. Cuantifica mejor a los beneficiarios.',
                                ],
                                'estudiante3' => [
                                    'texto' => '<p><strong>Taller de reparación de bicicletas.</strong> En el barrio no '
                                        . 'existe un servicio cercano. Objetivo: ofrecer mantenimiento rápido. '
                                        . 'Alternativas: taller fijo o servicio a domicilio.</p>',
                                    'nota' => 7.4,
                                    'comentario' => 'Falta sustentar el problema con datos.',
                                ],
                                'estudiante4' => [
                                    'texto' => '<p><strong>Plataforma de reciclaje para barrios.</strong> Los residuos '
                                        . 'reciclables terminan en el relleno sanitario. Objetivo: conectar hogares con '
                                        . 'recicladores de base. Alternativas: aplicación móvil o puntos de acopio.</p>',
                                    'nota' => null,
                                ],
                                'estudiante6' => [
                                    'texto' => '<p><strong>Huertos urbanos comunitarios.</strong> Familias del sector '
                                        . 'gastan gran parte de su ingreso en hortalizas. Objetivo: producir alimentos '
                                        . 'en terrazas y espacios comunales. Alternativas: huertos en terrazas o un '
                                        . 'huerto comunal.</p>',
                                    'nota' => null,
                                ],
                            ],
                        ],
                        [
                            'tipo' => 'forum',
                            'nombre' => 'Foro: Ideas de proyecto',
                            'descripcion' => '<p>Comparte tu idea de proyecto y comenta la de al menos un compañero.</p>',
                            'discusiones' => [
                                [
                                    'autor' => 'estudiante2',
                                    'asunto' => 'Cafetería saludable en el campus',
                                    'mensaje' => '<p>Propongo una cafetería con menús balanceados y precios accesibles '
                                        . 'para estudiantes. ¿Qué opinan?</p>',
                                    'respuestas' => [
                                        ['autor' => 'estudiante6', 'mensaje' => '<p>¡Me encanta! Podrías incluir '
                                            . 'opciones vegetarianas.</p>'],
                                        ['autor' => 'docente', 'mensaje' => '<p>Buena idea, Daniela. Para el estudio '
                                            . 'de mercado estima cuántos estudiantes almuerzan en el campus.</p>'],
                                    ],
                                ],
                                [
                                    'autor' => 'estudiante4',
                                    'asunto' => 'Plataforma de reciclaje para barrios',
                                    'mensaje' => '<p>Mi idea es una aplicación que conecte a los hogares con '
                                        . 'recicladores de base.</p>',
                                    'respuestas' => [
                                        ['autor' => 'docente', 'mensaje' => '<p>Interesante, Valeria. Piensa en cómo '
                                            . 'generará ingresos el proyecto para ser sostenible.</p>'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Unidad 2: Estudio de mercado',
                    'resumen' => '<p>Análisis de la demanda, la oferta, el precio y la comercialización.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: Demanda, oferta y precio',
                            'contenido' => <<<'HTML'
<h3>Estudio de mercado</h3>
<p>El estudio de mercado determina si existe una <strong>demanda insatisfecha</strong> que justifique el proyecto.</p>
<ul>
  <li><strong>Demanda:</strong> cantidad del bien o servicio que los consumidores están dispuestos a adquirir.</li>
  <li><strong>Oferta:</strong> cantidad que los competidores ponen a disposición del mercado.</li>
  <li><strong>Demanda insatisfecha</strong> = demanda proyectada − oferta proyectada.</li>
  <li><strong>Precio:</strong> se fija según costos, competencia y disposición a pagar.</li>
</ul>
<p>Fuentes de información: encuestas, entrevistas, estadísticas oficiales y estudios sectoriales.</p>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Estudio de mercado (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Estudio_de_mercado',
                        ],
                    ],
                ],
                [
                    'nombre' => 'Unidad 3: Estudio técnico y organizacional',
                    'resumen' => '<p>Tamaño, localización, ingeniería del proyecto y cronograma.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: Tamaño, localización e ingeniería',
                            'contenido' => <<<'HTML'
<h3>Estudio técnico</h3>
<p>Define <strong>cómo</strong> se producirá el bien o servicio:</p>
<ul>
  <li><strong>Tamaño:</strong> capacidad instalada según la demanda y los recursos disponibles.</li>
  <li><strong>Localización:</strong> se elige con métodos como el de factores ponderados.</li>
  <li><strong>Ingeniería:</strong> procesos, equipos, distribución de planta e insumos.</li>
  <li><strong>Cronograma:</strong> se representa con un diagrama de Gantt.</li>
</ul>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Diagrama de Gantt (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Diagrama_de_Gantt',
                        ],
                    ],
                ],
                [
                    'nombre' => 'Unidad 4: Evaluación financiera',
                    'resumen' => '<p>Flujo de caja e indicadores de rentabilidad: VAN, TIR y relación beneficio/costo.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: VAN, TIR y relación beneficio/costo',
                            'contenido' => <<<'HTML'
<h3>Indicadores de evaluación financiera</h3>
<p><strong>Valor Actual Neto (VAN):</strong> suma de los flujos de caja descontados a la tasa de descuento
<em>i</em>, menos la inversión inicial.</p>
<p style="text-align:center"><code>VAN = −I₀ + Σ FCₜ / (1 + i)ᵗ</code></p>
<ul>
  <li>VAN &gt; 0: el proyecto es rentable a la tasa exigida.</li>
  <li>VAN = 0: el proyecto rinde exactamente la tasa exigida.</li>
  <li>VAN &lt; 0: el proyecto no alcanza la rentabilidad exigida.</li>
</ul>
<p><strong>Tasa Interna de Retorno (TIR):</strong> tasa de descuento que hace el VAN igual a cero.</p>
<p><strong>Relación beneficio/costo (B/C):</strong> beneficios actualizados ÷ costos actualizados; conviene si es mayor que 1.</p>
<h4>Ejemplo</h4>
<table class="table table-sm table-bordered">
  <thead><tr><th>Año</th><th>0</th><th>1</th><th>2</th><th>3</th></tr></thead>
  <tbody><tr><td>Flujo (USD)</td><td>−10 000</td><td>4 000</td><td>4 500</td><td>5 000</td></tr></tbody>
</table>
<p>Con una tasa del 10 %, el VAN es aproximadamente <strong>1 109 USD</strong> y la TIR ronda el <strong>15,9 %</strong>:
el proyecto es conveniente.</p>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Valor actual neto (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Valor_actual_neto',
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Tasa interna de retorno (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Tasa_interna_de_retorno',
                        ],
                        [
                            'tipo' => 'quiz',
                            'nombre' => 'Cuestionario: Evaluación financiera',
                            'descripcion' => '<p>Cinco preguntas sobre los indicadores de evaluación financiera. '
                                . 'Tienes dos intentos; se conserva la nota más alta.</p>',
                            'gift' => 'fep-evaluacion-financiera.gift',
                            'cierra' => 14,
                            'intentos_permitidos' => 2,
                            'nota_aprobacion' => 6,
                            'intentos' => ['estudiante2' => 1.0, 'estudiante3' => 0.6, 'estudiante4' => 0.8,
                                'estudiante5' => 0.4, 'estudiante6' => 0.8],
                        ],
                    ],
                ],
            ],
        ],

        // ─────────────────────────────────────────────────────────────────────
        [
            'shortname' => 'PRG-101',
            'fullname' => 'Introducción a la Programación',
            'categoria' => 'AULA-ING',
            'resumen' => '<p>Fundamentos de la programación estructurada: algoritmos, diagramas de flujo, variables, '
                . 'operadores y estructuras de control, con ejercicios en pseudocódigo.</p>',
            'docentes' => ['docente2'],
            'estudiantes' => ['estudiante', 'estudiante2', 'estudiante3', 'estudiante5', 'estudiante7', 'estudiante8'],
            'aviso' => [
                'autor' => 'docente2',
                'asunto' => 'Inicio de clases',
                'mensaje' => '<p>Bienvenidos. Revisen la Unidad 1 y practiquen con los ejemplos de pseudocódigo. '
                    . 'Recomiendo instalar PSeInt para probar sus algoritmos.</p>',
            ],
            'general' => [
                [
                    'tipo' => 'forum',
                    'nombre' => 'Foro de dudas',
                    'descripcion' => '<p>Espacio para resolver dudas sobre los ejercicios.</p>',
                    'discusiones' => [
                        [
                            'autor' => 'estudiante7',
                            'asunto' => '¿Qué programa usamos para el pseudocódigo?',
                            'mensaje' => '<p>Profesor, ¿hay algún programa para ejecutar el pseudocódigo?</p>',
                            'respuestas' => [
                                ['autor' => 'docente2', 'mensaje' => '<p>Sí, Luis: usen <strong>PSeInt</strong>, '
                                    . 'es gratuito y está en español.</p>'],
                                ['autor' => 'estudiante2', 'mensaje' => '<p>¡Gracias! Ya lo instalé y funciona muy bien.</p>'],
                            ],
                        ],
                    ],
                ],
            ],
            'secciones' => [
                [
                    'nombre' => 'Unidad 1: Algoritmos y diagramas de flujo',
                    'resumen' => '<p>Concepto de algoritmo, características y representación gráfica.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: ¿Qué es un algoritmo?',
                            'contenido' => <<<'HTML'
<h3>¿Qué es un algoritmo?</h3>
<p>Un <strong>algoritmo</strong> es una secuencia finita y ordenada de pasos que resuelve un problema.</p>
<h4>Características</h4>
<ul>
  <li><strong>Preciso:</strong> cada paso está claramente definido.</li>
  <li><strong>Definido:</strong> con los mismos datos produce siempre el mismo resultado.</li>
  <li><strong>Finito:</strong> termina en un número limitado de pasos.</li>
</ul>
<h4>Ejemplo cotidiano: preparar un café</h4>
<ol>
  <li>Calentar agua.</li>
  <li>Colocar café en la taza.</li>
  <li>Verter el agua caliente.</li>
  <li>Endulzar al gusto.</li>
</ol>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Algoritmo (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Algoritmo',
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Diagrama de flujo (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Diagrama_de_flujo',
                        ],
                    ],
                ],
                [
                    'nombre' => 'Unidad 2: Variables, tipos de datos y operadores',
                    'resumen' => '<p>Declaración de variables, tipos de datos y expresiones aritméticas y lógicas.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Ejemplo: promedio de tres notas en pseudocódigo',
                            'contenido' => <<<'HTML'
<h3>Promedio de tres notas</h3>
<pre>Algoritmo Promedio
    Definir n1, n2, n3, promedio Como Real
    Escribir "Ingrese tres notas:"
    Leer n1, n2, n3
    promedio &lt;- (n1 + n2 + n3) / 3
    Escribir "El promedio es: ", promedio
FinAlgoritmo</pre>
<p><strong>Variables:</strong> <code>n1</code>, <code>n2</code>, <code>n3</code> y <code>promedio</code> son de tipo real
porque pueden tener decimales.</p>
HTML,
                        ],
                        [
                            'tipo' => 'assign',
                            'nombre' => 'Tarea: Algoritmo del promedio ponderado',
                            'descripcion' => '<p>Escribe en pseudocódigo un algoritmo que calcule el promedio ponderado '
                                . 'de tres notas con pesos de 30 %, 30 % y 40 %, e indique si el estudiante aprueba '
                                . '(nota mínima 7).</p>',
                            'vence' => 10,
                            'entregas' => [
                                'estudiante2' => [
                                    'texto' => '<pre>Algoritmo Ponderado
    Definir n1, n2, n3, p Como Real
    Leer n1, n2, n3
    p &lt;- n1*0.3 + n2*0.3 + n3*0.4
    Si p &gt;= 7 Entonces
        Escribir "Aprueba con ", p
    SiNo
        Escribir "Reprueba con ", p
    FinSi
FinAlgoritmo</pre>',
                                    'nota' => 9.5,
                                    'comentario' => 'Excelente: correcto y bien indentado.',
                                ],
                                'estudiante3' => [
                                    'texto' => '<pre>Algoritmo Ponderado
    Leer a, b, c
    p &lt;- (a + b + c) / 3
    Escribir p
FinAlgoritmo</pre>',
                                    'nota' => null,
                                ],
                                'estudiante5' => [
                                    'texto' => '<pre>Algoritmo Ponderado
    Leer n1, n2, n3
    p &lt;- n1*0.3 + n2*0.3 + n3*0.4
    Escribir p
FinAlgoritmo</pre>',
                                    'nota' => 7.0,
                                    'comentario' => 'El cálculo es correcto, pero falta indicar si aprueba.',
                                ],
                                'estudiante7' => [
                                    'texto' => '<p>Adjunto mi algoritmo: leo las tres notas, multiplico cada una por su '
                                        . 'peso, sumo los resultados y comparo con 7 para decidir si aprueba.</p>',
                                    'nota' => null,
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Unidad 3: Estructuras de control',
                    'resumen' => '<p>Estructuras condicionales y repetitivas.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: Condicionales y bucles',
                            'contenido' => <<<'HTML'
<h3>Estructuras de control</h3>
<p><strong>Condicional (Si-Entonces):</strong> ejecuta instrucciones solo si se cumple una condición.</p>
<pre>Si nota &gt;= 7 Entonces
    Escribir "Aprobado"
SiNo
    Escribir "Reprobado"
FinSi</pre>
<p><strong>Repetitiva (Mientras):</strong> repite un bloque mientras la condición sea verdadera.</p>
<pre>i &lt;- 1
Mientras i &lt;= 10 Hacer
    Escribir i
    i &lt;- i + 1
FinMientras</pre>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Pseudocódigo (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Pseudoc%C3%B3digo',
                        ],
                        [
                            'tipo' => 'quiz',
                            'nombre' => 'Cuestionario: Fundamentos de programación',
                            'descripcion' => '<p>Cinco preguntas sobre algoritmos, tipos de datos y estructuras de '
                                . 'control. Tienes tres intentos.</p>',
                            'gift' => 'prg-fundamentos.gift',
                            'cierra' => 21,
                            'intentos_permitidos' => 3,
                            'nota_aprobacion' => 6,
                            'intentos' => ['estudiante2' => 1.0, 'estudiante3' => 0.8, 'estudiante5' => 0.6,
                                'estudiante7' => 0.4, 'estudiante8' => 0.8],
                        ],
                    ],
                ],
            ],
        ],

        // ─────────────────────────────────────────────────────────────────────
        [
            'shortname' => 'COE-101',
            'fullname' => 'Comunicación Oral y Escrita',
            'categoria' => 'AULA-GEN',
            'resumen' => '<p>Desarrollo de competencias comunicativas para la vida académica y profesional: elementos '
                . 'de la comunicación, expresión oral y redacción de textos académicos con normas APA.</p>',
            'docentes' => ['docente'],
            'estudiantes' => ['estudiante', 'estudiante3', 'estudiante4', 'estudiante6', 'estudiante8'],
            'aviso' => [
                'autor' => 'docente',
                'asunto' => 'Presentación del curso',
                'mensaje' => '<p>¡Hola a todos! En este curso practicaremos la comunicación oral y escrita. '
                    . 'Comiencen presentándose en el foro.</p>',
            ],
            'general' => [
                [
                    'tipo' => 'forum',
                    'nombre' => 'Foro: Preséntate al grupo',
                    'descripcion' => '<p>Cuéntanos quién eres, qué carrera estudias y qué esperas del curso.</p>',
                    'discusiones' => [
                        [
                            'autor' => 'estudiante3',
                            'asunto' => 'Hola, soy Kevin',
                            'mensaje' => '<p>Estudio Ingeniería en Sistemas y quiero mejorar mis presentaciones orales.</p>',
                            'respuestas' => [
                                ['autor' => 'docente', 'mensaje' => '<p>¡Bienvenido, Kevin! Practicaremos mucho la '
                                    . 'expresión oral.</p>'],
                            ],
                        ],
                        [
                            'autor' => 'estudiante8',
                            'asunto' => 'Saludos desde Riobamba',
                            'mensaje' => '<p>Soy Ana Belén, estudio Administración. Me interesa aprender a redactar '
                                . 'informes.</p>',
                            'respuestas' => [],
                        ],
                    ],
                ],
            ],
            'secciones' => [
                [
                    'nombre' => 'Unidad 1: La comunicación y sus elementos',
                    'resumen' => '<p>El proceso comunicativo y sus barreras.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: Elementos del proceso comunicativo',
                            'contenido' => <<<'HTML'
<h3>Elementos de la comunicación</h3>
<ul>
  <li><strong>Emisor:</strong> quien produce el mensaje.</li>
  <li><strong>Receptor:</strong> quien lo recibe e interpreta.</li>
  <li><strong>Mensaje:</strong> la información transmitida.</li>
  <li><strong>Canal:</strong> el medio físico (voz, texto, video).</li>
  <li><strong>Código:</strong> el sistema de signos compartido (idioma).</li>
  <li><strong>Contexto:</strong> la situación en la que ocurre la comunicación.</li>
  <li><strong>Retroalimentación:</strong> la respuesta del receptor.</li>
</ul>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Comunicación (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Comunicaci%C3%B3n',
                        ],
                        [
                            'tipo' => 'assign',
                            'nombre' => 'Tarea diagnóstica: Mi experiencia comunicando',
                            'descripcion' => '<p>En un párrafo de 150 palabras, describe una situación en la que tuviste '
                                . 'dificultades para comunicarte y qué aprendiste de ella.</p>',
                            'vence' => -2,
                            'entregas' => [
                                'estudiante3' => [
                                    'texto' => '<p>En mi primera exposición en el colegio me quedé en blanco por los '
                                        . 'nervios. Aprendí a preparar una guía con ideas clave y a ensayar en voz alta.</p>',
                                    'nota' => 9.0,
                                    'comentario' => 'Muy buena reflexión.',
                                ],
                                'estudiante4' => [
                                    'texto' => '<p>Al coordinar un trabajo grupal por chat hubo malentendidos. Aprendí que '
                                        . 'una llamada corta evita muchos mensajes confusos.</p>',
                                    'nota' => 8.2,
                                    'comentario' => 'Bien. Cuida los signos de puntuación.',
                                ],
                                'estudiante6' => [
                                    'texto' => '<p>Tuve que explicar un trámite a mi abuela y usé palabras técnicas. Aprendí '
                                        . 'a adaptar el lenguaje al receptor.</p>',
                                    'nota' => 7.8,
                                    'comentario' => 'Correcto; desarrolla un poco más la conclusión.',
                                ],
                                'estudiante8' => [
                                    'texto' => '<p>En una entrevista de trabajo no supe explicar mis fortalezas. Ahora '
                                        . 'preparo ejemplos concretos antes de cada entrevista.</p>',
                                    'nota' => null,
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Unidad 2: Redacción académica',
                    'resumen' => '<p>Párrafo, ensayo y citación con normas APA.</p>',
                    'actividades' => [
                        [
                            'tipo' => 'page',
                            'nombre' => 'Lectura: Estructura del párrafo y del ensayo',
                            'contenido' => <<<'HTML'
<h3>El párrafo y el ensayo</h3>
<p>Un buen <strong>párrafo</strong> tiene una idea principal, ideas secundarias que la desarrollan y una oración de cierre.</p>
<p>El <strong>ensayo</strong> académico se organiza en:</p>
<ol>
  <li><strong>Introducción:</strong> presenta el tema y la tesis.</li>
  <li><strong>Desarrollo:</strong> argumentos con evidencias y citas.</li>
  <li><strong>Conclusión:</strong> retoma la tesis y cierra el razonamiento.</li>
</ol>
HTML,
                        ],
                        [
                            'tipo' => 'url',
                            'nombre' => 'Para profundizar: Normas APA (Wikipedia)',
                            'url' => 'https://es.wikipedia.org/wiki/Normas_APA',
                        ],
                        [
                            'tipo' => 'assign',
                            'nombre' => 'Ensayo breve: La comunicación en la era digital',
                            'descripcion' => '<p>Redacta un ensayo de 500 palabras sobre cómo las redes sociales han '
                                . 'cambiado la forma de comunicarnos. Incluye al menos dos citas en formato APA.</p>',
                            'vence' => 3,
                            'entregas' => [
                                'estudiante4' => [
                                    'texto' => '<p>Las redes sociales han acelerado la comunicación, pero también han '
                                        . 'reducido la profundidad de nuestras conversaciones (Turkle, 2015)...</p>',
                                    'nota' => null,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
