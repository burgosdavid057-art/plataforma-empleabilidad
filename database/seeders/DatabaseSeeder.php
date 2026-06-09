<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\AcademicHistory;
use App\Models\WorkExperience;
use App\Models\Evaluation;
use App\Models\Question;
use App\Models\Option;
use App\Models\CandidateEvaluation;
use App\Models\Answer;
use App\Models\Report;
use App\Models\Vacancy;
use App\Services\EvaluationScoringService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. ADMIN ──────────────────────────────────────────────────────────
        User::firstOrCreate(['email' => 'admin@empleabilidad.co'], [
            'name'      => 'Administrador',
            'password'  => Hash::make('Admin123!'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // ── 2. EVALUACIÓN ─────────────────────────────────────────────────────
        $evaluation = $this->seedEvaluation();

        // ── 3. EMPRESA DEMO ───────────────────────────────────────────────────
        $companyUser = User::firstOrCreate(['email' => 'empresa@techcol.co'], [
            'name'      => 'TechCol Solutions',
            'password'  => Hash::make('Empresa123!'),
            'role'      => 'company',
            'is_active' => true,
        ]);
        $company = Company::firstOrCreate(['user_id' => $companyUser->id], [
            'company_name' => 'TechCol Solutions SAS',
            'nit'          => '900123456-7',
            'industry'     => 'Tecnologia',
            'company_size' => '11-50',
            'website'      => 'https://techcol.co',
            'description'  => 'Empresa de desarrollo de software y consultoria tecnologica con sede en Medellin. Especialistas en transformacion digital para el sector financiero y retail.',
            'is_verified'  => true,
        ]);

        // ── 4. VACANTES ───────────────────────────────────────────────────────
        $this->seedVacancies($company);

        // ── 5. CANDIDATOS ─────────────────────────────────────────────────────
        $candidates = $this->seedCandidates();

        // ── 6. EVALUACIONES COMPLETADAS ───────────────────────────────────────
        foreach ($candidates as [$profile, $answerStrength]) {
            $this->runEvaluation($profile, $evaluation, $answerStrength);
        }

        $this->command->info('✅ Seeder completado. Credenciales:');
        $this->command->table(
            ['Rol', 'Email', 'Contraseña'],
            [
                ['Admin',    'admin@empleabilidad.co', 'Admin123!'],
                ['Empresa',  'empresa@techcol.co',     'Empresa123!'],
                ['Candidato 1', 'sofia@candidato.co',  'Candidato123!'],
                ['Candidato 2', 'andres@candidato.co', 'Candidato123!'],
                ['Candidato 3', 'valentina@candidato.co','Candidato123!'],
            ]
        );
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function seedEvaluation(): Evaluation
    {
        $eval = Evaluation::firstOrCreate(
            ['title' => 'Evaluacion General de Competencias v1'],
            [
                'description'         => 'Evaluacion integral de competencias profesionales para perfiles de tecnologia y administracion.',
                'instructions'        => 'Lee cada pregunta con cuidado. Responde segun tu experiencia real. No hay respuestas correctas o incorrectas, buscamos conocer tu perfil autentico.',
                'time_limit_minutes'  => 30,
                'is_active'           => true,
                'version'             => 1,
            ]
        );

        if ($eval->questions()->count() > 0) {
            return $eval; // Ya tiene preguntas, no duplicar
        }

        $questions = [
            // COMUNICACION (peso 0.20)
            [
                'category' => 'communication',
                'type'     => 'single',
                'text'     => 'Cuando debes presentar un proyecto complejo a stakeholders no tecnicos, ¿como adaptas tu comunicacion?',
                'options'  => [
                    ['Uso el mismo lenguaje tecnico de siempre, no tengo tiempo de simplificarlo.', 0],
                    ['Preparo materiales visuales y uso analogias para explicar conceptos complejos.', 100],
                    ['Pido a alguien mas que haga la presentacion por mi.', 25],
                    ['Hago la presentacion pero sin profundizar en los detalles importantes.', 50],
                ],
            ],
            [
                'category' => 'communication',
                'type'     => 'scale',
                'text'     => 'Me siento comodo dando retroalimentacion constructiva a mis colegas aunque no sea positiva.',
                'scale'    => true,
            ],
            // LIDERAZGO (peso 0.20)
            [
                'category' => 'leadership',
                'type'     => 'single',
                'text'     => 'Tu equipo enfrenta un bloqueo critico a dos dias de la entrega. ¿Que haces?',
                'options'  => [
                    ['Espero a ver si se resuelve solo.', 0],
                    ['Escalo inmediatamente al jefe sin intentar resolver nada.', 25],
                    ['Convoco al equipo, identifico el bloqueo y coordino recursos para resolverlo.', 100],
                    ['Trabajo individualmente en la solucion sin involucrar al equipo.', 50],
                ],
            ],
            [
                'category' => 'leadership',
                'type'     => 'scale',
                'text'     => 'Me resulta natural tomar la iniciativa y proponer soluciones sin que me lo pidan.',
                'scale'    => true,
            ],
            // RESOLUCION DE PROBLEMAS (peso 0.25)
            [
                'category' => 'problem_solving',
                'type'     => 'single',
                'text'     => 'Al enfrentarte a un bug critico en produccion que nunca has visto, ¿cual es tu primer paso?',
                'options'  => [
                    ['Revisar logs, reproducir el error en local y buscar el patron antes de tocar nada.', 100],
                    ['Hacer rollback inmediato sin analizar la causa.', 50],
                    ['Buscar en Google directamente sin contexto del sistema.', 25],
                    ['Notificar al equipo y esperar a que alguien mas lo resuelva.', 0],
                ],
            ],
            [
                'category' => 'problem_solving',
                'type'     => 'single',
                'text'     => 'Tienes tres tareas urgentes, recursos limitados y un deadline manana. ¿Como procedes?',
                'options'  => [
                    ['Empiezo por la que mas me gusta, sin importar el impacto.', 0],
                    ['Priorizo por impacto en el negocio, delego lo que puedo y comunico los riesgos.', 100],
                    ['Le digo al cliente que no se puede entregar nada.', 25],
                    ['Trabajo en las tres al mismo tiempo y ninguna queda bien.', 50],
                ],
            ],
            [
                'category' => 'problem_solving',
                'type'     => 'scale',
                'text'     => 'Me siento comodo tomando decisiones rapidas bajo presion con informacion incompleta.',
                'scale'    => true,
            ],
            // TRABAJO EN EQUIPO (peso 0.20)
            [
                'category' => 'teamwork',
                'type'     => 'single',
                'text'     => 'Un colega esta luchando con una tarea fuera de tu alcance directo. ¿Que haces?',
                'options'  => [
                    ['No es mi responsabilidad, me enfoco en mis tareas.', 0],
                    ['Le ofrezco ayuda si tengo tiempo disponible y comparto lo que se.', 100],
                    ['Le digo que hable con el lider del equipo.', 25],
                    ['Le ayudo pero solo si el lider me lo pide explicitamente.', 50],
                ],
            ],
            [
                'category' => 'teamwork',
                'type'     => 'scale',
                'text'     => 'Disfruto trabajar en equipos diversos donde cada persona tiene habilidades diferentes a las mias.',
                'scale'    => true,
            ],
            // ADAPTABILIDAD (peso 0.15)
            [
                'category' => 'adaptability',
                'type'     => 'single',
                'text'     => 'Tu empresa cambia de metodologia de trabajo de la noche a la manana. ¿Como reaccionas?',
                'options'  => [
                    ['Me resisto activamente, los cambios me generan mucha ansiedad.', 0],
                    ['Lo acepto con reservas pero no participo activamente en el cambio.', 25],
                    ['Me adapto sin problema y busco entender el razonamiento detras del cambio.', 100],
                    ['Espero a ver como les va a los demas antes de cambiar yo.', 50],
                ],
            ],
            [
                'category' => 'adaptability',
                'type'     => 'scale',
                'text'     => 'Cuando aprendo una herramienta o tecnologia nueva, disfruto el proceso aunque sea desafiante.',
                'scale'    => true,
            ],
        ];

        $order = 1;
        foreach ($questions as $qData) {
            $question = $eval->questions()->create([
                'question_text' => $qData['text'],
                'question_type' => $qData['type'],
                'category'      => $qData['category'],
                'order_index'   => $order++,
            ]);

            if (!empty($qData['scale'])) {
                // Escala 1-5 con puntajes 0/25/50/75/100
                $scaleLabels = ['1', '2', '3', '4', '5'];
                $scaleScores = [0, 25, 50, 75, 100];
                foreach ($scaleLabels as $i => $label) {
                    $question->options()->create([
                        'option_text' => $label,
                        'score_value' => $scaleScores[$i],
                        'order_index' => $i + 1,
                    ]);
                }
            } else {
                foreach ($qData['options'] as $idx => [$optText, $optScore]) {
                    $question->options()->create([
                        'option_text' => $optText,
                        'score_value' => $optScore,
                        'order_index' => $idx + 1,
                    ]);
                }
            }
        }

        return $eval;
    }

    private function seedVacancies(Company $company): void
    {
        $vacancies = [
            [
                'title'       => 'Desarrollador Full Stack Senior',
                'description' => 'Buscamos un desarrollador Full Stack con experiencia en arquitecturas modernas para liderar el desarrollo de nuestra plataforma SaaS de gestion financiera.\n\nTrabajarias en un equipo agil de 6 personas, con ciclos de sprint de 2 semanas y cultura de code review estricto.',
                'requirements'=> "- 4+ anos de experiencia en PHP/Laravel o Node.js\n- React o Vue.js (preferiblemente React)\n- Experiencia con AWS o GCP\n- Ingles intermedio B2\n- Experiencia en sistemas de alta disponibilidad",
                'location'    => 'Medellin',
                'modality'    => 'hybrid',
                'salary_range'=> '$6.000.000 - $9.000.000',
                'status'      => 'open',
            ],
            [
                'title'       => 'Product Manager - Fintech',
                'description' => 'Buscamos un PM apasionado por construir productos digitales en el sector financiero. Seras responsable de la vision del producto, roadmap y coordinacion entre tecnologia, diseno y negocio.',
                'requirements'=> "- 3+ anos como Product Manager en startups o empresas de tecnologia\n- Experiencia con metodologias agiles (Scrum/Kanban)\n- Habilidades de analisis de datos y metricas\n- Capacidad de comunicacion con stakeholders tecnicos y no tecnicos",
                'location'    => 'Medellin',
                'modality'    => 'remote',
                'salary_range'=> '$5.500.000 - $8.000.000',
                'status'      => 'open',
            ],
            [
                'title'       => 'Analista de Datos Junior',
                'description' => 'Posicion ideal para profesionales en inicio de carrera con orientacion analitica. Apoyaras al equipo de data science en limpieza de datos, dashboards y analisis descriptivo.',
                'requirements'=> "- Profesional en Estadistica, Ingenieria Industrial, Matematicas o afines\n- Manejo de SQL (intermedio)\n- Python o R (basico)\n- Power BI o Tableau\n- Actitud de aprendizaje constante",
                'location'    => 'Bogota',
                'modality'    => 'on-site',
                'salary_range'=> '$2.800.000 - $3.800.000',
                'status'      => 'open',
            ],
        ];

        foreach ($vacancies as $vData) {
            $company->vacancies()->firstOrCreate(
                ['title' => $vData['title'], 'company_id' => $company->id],
                $vData
            );
        }
    }

    private function seedCandidates(): array
    {
        $profiles = [];

        $candidatesData = [
            [
                'name'     => 'Sofia Martinez Restrepo',
                'email'    => 'sofia@candidato.co',
                'city'     => 'Medellin',
                'country'  => 'Colombia',
                'phone'    => '3001234567',
                'gender'   => 'female',
                'dob'      => '1997-05-15',
                'summary'  => 'Desarrolladora Full Stack con 5 anos de experiencia en startups tecnologicas. Especializada en React y Laravel. Apasionada por la UX y los sistemas de alta disponibilidad.',
                'linkedin' => 'https://linkedin.com/in/sofia-martinez',
                'strength' => 0.85, // Factor de fortaleza para respuestas (1.0 = perfecto)
                'academic' => [
                    ['Ingenieria de Sistemas', 'Universidad EAFIT', 'Ingenieria', '2015-01-01', '2020-06-01', false],
                ],
                'work' => [
                    ['Desarrolladora Senior', 'Rappi', 'Bogota', '2021-03-01', null, true, 'Lideraba el equipo de backend para el modulo de pagos. Reduje latencia en 40%.'],
                    ['Desarrolladora Junior', 'Globant', 'Medellin', '2020-07-01', '2021-02-28', false, 'Desarrollo de APIs REST para clientes del sector bancario.'],
                ],
            ],
            [
                'name'     => 'Andres Felipe Gomez',
                'email'    => 'andres@candidato.co',
                'city'     => 'Bogota',
                'country'  => 'Colombia',
                'phone'    => '3109876543',
                'gender'   => 'male',
                'dob'      => '1995-11-23',
                'summary'  => 'Product Manager con 4 anos gestionando productos digitales en el sector retail y fintech. Certificado en Scrum y experto en OKRs.',
                'linkedin' => 'https://linkedin.com/in/andres-gomez-pm',
                'strength' => 0.70,
                'academic' => [
                    ['Administracion de Empresas', 'Universidad de los Andes', 'Administracion', '2013-01-01', '2018-06-01', false],
                    ['MBA Digital', 'Universidad ICESI', 'MBA', '2021-01-01', '2022-12-01', false],
                ],
                'work' => [
                    ['Product Manager', 'Bancolombia App', 'Bogota', '2020-01-01', null, true, 'Defini el roadmap de la app movil con mas de 2M de usuarios activos. Incrementé NPS en 18 puntos.'],
                    ['Analista de Producto', 'Linio Colombia', 'Bogota', '2018-07-01', '2019-12-31', false, 'Coordinacion entre equipos de tecnologia y marketing para lanzamiento de features.'],
                ],
            ],
            [
                'name'     => 'Valentina Torres Cruz',
                'email'    => 'valentina@candidato.co',
                'city'     => 'Cali',
                'country'  => 'Colombia',
                'phone'    => '3154567890',
                'gender'   => 'female',
                'dob'      => '2000-03-08',
                'summary'  => 'Recien graduada en Estadistica con enfasis en ciencia de datos. Experiencia en proyectos de analisis para el sector salud. Busco mi primera oportunidad formal en el mundo tech.',
                'linkedin' => null,
                'strength' => 0.55,
                'academic' => [
                    ['Estadistica', 'Universidad del Valle', 'Estadistica', '2018-01-01', '2023-05-01', false],
                ],
                'work' => [
                    ['Auxiliar de Datos', 'Hospital Universitario del Valle', 'Cali', '2022-06-01', '2023-05-31', false, 'Analisis de datos epidemiologicos para reportes del Ministerio de Salud usando R y Excel.'],
                ],
            ],
        ];

        foreach ($candidatesData as $data) {
            $user = User::firstOrCreate(['email' => $data['email']], [
                'name'      => $data['name'],
                'password'  => Hash::make('Candidato123!'),
                'role'      => 'candidate',
                'is_active' => true,
            ]);

            $profile = CandidateProfile::firstOrCreate(['user_id' => $user->id], [
                'phone'                  => $data['phone'],
                'date_of_birth'          => $data['dob'],
                'gender'                 => $data['gender'],
                'city'                   => $data['city'],
                'country'                => $data['country'],
                'linkedin_url'           => $data['linkedin'],
                'professional_summary'   => $data['summary'],
                'is_visible_to_companies'=> true,
                'cv_path'                => null,
            ]);

            foreach ($data['academic'] as [$degree, $institution, $field, $start, $end, $current]) {
                AcademicHistory::firstOrCreate(
                    ['candidate_profile_id' => $profile->id, 'institution' => $institution],
                    [
                        'degree'          => $degree,
                        'field_of_study'  => $field,
                        'start_date'      => $start,
                        'end_date'        => $current ? null : $end,
                        'is_current'      => $current,
                    ]
                );
            }

            foreach ($data['work'] as [$position, $company, $city, $start, $end, $current, $desc]) {
                WorkExperience::firstOrCreate(
                    ['candidate_profile_id' => $profile->id, 'company_name' => $company],
                    [
                        'position'    => $position,
                        'city'        => $city,
                        'start_date'  => $start,
                        'end_date'    => $current ? null : $end,
                        'is_current'  => $current,
                        'description' => $desc,
                    ]
                );
            }

            $profiles[] = [$profile, $data['strength']];
        }

        return $profiles;
    }

    private function runEvaluation(CandidateProfile $profile, Evaluation $evaluation, float $strength): void
    {
        // Si ya tiene evaluacion completada, no duplicar
        if ($profile->candidateEvaluations()->where('status', 'completed')->exists()) {
            return;
        }

        $candidateEval = CandidateEvaluation::create([
            'candidate_profile_id' => $profile->id,
            'evaluation_id'        => $evaluation->id,
            'status'               => 'completed',
            'started_at'           => now()->subHour(),
            'completed_at'         => now(),
        ]);

        $questions = $evaluation->questions()->with('options')->get();

        foreach ($questions as $question) {
            $options = $question->options->sortByDesc('score_value');

            if ($question->question_type === 'text') {
                Answer::create([
                    'candidate_evaluation_id' => $candidateEval->id,
                    'question_id'             => $question->id,
                    'selected_option_id'      => null,
                    'text_answer'             => 'Respuesta de prueba generada por el sistema para evaluacion demo.',
                    'score_awarded'           => 0,
                ]);
                continue;
            }

            // Selecciona opcion segun el factor de fortaleza del candidato
            // strength 1.0 = elige la mejor; 0.5 = elige la del medio; 0.0 = la peor
            $count  = $options->count();
            $idx    = max(0, (int) round((1 - $strength) * ($count - 1)));
            $chosen = $options->values()->get($idx);

            if (!$chosen) continue;

            Answer::create([
                'candidate_evaluation_id' => $candidateEval->id,
                'question_id'             => $question->id,
                'selected_option_id'      => $chosen->id,
                'text_answer'             => null,
                'score_awarded'           => $chosen->score_value,
            ]);
        }

        // Calcular puntaje y generar reporte
        $scorer = app(EvaluationScoringService::class);
        $scorer->score($candidateEval);
    }
}
