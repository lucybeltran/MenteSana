<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Professional;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PatientAndAppointmentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pacientes realistas de Potosí
        $patientsData = [
            ['name' => 'Mateo Callisaya',   'email' => 'mateo.c@gmail.test',    'phone' => '71239841'],
            ['name' => 'Camila Morales B.', 'email' => 'camila.m@hotmail.test',  'phone' => '72849102'],
            ['name' => 'Jhonny Torrico V.', 'email' => 'jhonny.t@gmail.test',    'phone' => '68920145'],
            ['name' => 'Andrea Bejarano R.','email' => 'andrea.b@gmail.test',    'phone' => '75491023'],
            ['name' => 'Rodrigo Saavedra',  'email' => 'rodrigo.s@yahoo.test',   'phone' => '73920194'],
            ['name' => 'Lucía Fernández M.','email' => 'lucia.f@gmail.test',     'phone' => '67839201'],
            ['name' => 'Gabriela Pinto T.', 'email' => 'gabriela.p@gmail.test',  'phone' => '74910293'],
            ['name' => 'Christian Vallejo', 'email' => 'christian.v@gmail.test', 'phone' => '71829304'],
        ];

        $patients = [];
        foreach ($patientsData as $pData) {
            $user = User::where('email', $pData['email'])->first();
            if (!$user) {
                $user = User::create([
                    'name'              => $pData['name'],
                    'email'             => $pData['email'],
                    'password'          => Hash::make('password123'),
                    'email_verified_at' => now(),
                    'phone'             => $pData['phone'],
                ]);
                $user->assignRole('patient');
            }
            $patients[] = $user;
        }

        // 2. Al menos 5 reseñas realistas para los especialistas principales
        $reviewsPlan = [
            // Dra. María Fernanda Quispe (5+ comentarios)
            [
                'prof_slug'   => 'dra-maria-fernanda-quispe',
                'patient_idx' => 0,
                'rating'      => 5,
                'comment'     => 'Excelente la Dra. Quispe. Llegué con mucha ansiedad por los exámenes finales en la UATF y desde la primera sesión me enseñó técnicas de respiración que realmente me funcionaron. Muy agradecido.',
                'days_ago'    => 20,
            ],
            [
                'prof_slug'   => 'dra-maria-fernanda-quispe',
                'patient_idx' => 1,
                'rating'      => 5,
                'comment'     => 'Un espacio muy cálido y sin juzgar. Me ayudó a poner límites en mi trabajo y a recuperar mi seguridad personal. La videollamada fue súper puntual.',
                'days_ago'    => 15,
            ],
            [
                'prof_slug'   => 'dra-maria-fernanda-quispe',
                'patient_idx' => 2,
                'rating'      => 5,
                'comment'     => 'Muy profesional. Tenía dudas sobre si la terapia virtual funcionaría, pero fue como estar en el consultorio. Recomendadísima en Potosí.',
                'days_ago'    => 10,
            ],
            [
                'prof_slug'   => 'dra-maria-fernanda-quispe',
                'patient_idx' => 3,
                'rating'      => 5,
                'comment'     => 'Gracias a la doctora pude superar un momento de crisis e insomnio. Te escucha con mucha empatía y te deja tareas prácticas para la semana.',
                'days_ago'    => 6,
            ],
            [
                'prof_slug'   => 'dra-maria-fernanda-quispe',
                'patient_idx' => 4,
                'rating'      => 5,
                'comment'     => 'La mejor inversión que he hecho en mi salud mental este año. Es una profesional muy preparada y con gran calidad humana.',
                'days_ago'    => 2,
            ],

            // Lic. Carlos Eduardo Mamani (5 comentarios)
            [
                'prof_slug'   => 'lic-carlos-eduardo-mamani',
                'patient_idx' => 2,
                'rating'      => 5,
                'comment'     => 'Fuimos a terapia de pareja con mi esposa y el Lic. Mamani nos brindó herramientas muy claras de comunicación. Muy recomendado en Potosí.',
                'days_ago'    => 25,
            ],
            [
                'prof_slug'   => 'lic-carlos-eduardo-mamani',
                'patient_idx' => 5,
                'rating'      => 5,
                'comment'     => 'Excelente terapeuta. Nos ayudó a mediar en una situación familiar difícil con nuestros hijos. El consultorio en San Roque es muy cómodo.',
                'days_ago'    => 18,
            ],
            [
                'prof_slug'   => 'lic-carlos-eduardo-mamani',
                'patient_idx' => 6,
                'rating'      => 4,
                'comment'     => 'Muy asertivo y respetuoso. Supo guiarnos en momentos donde no encontrábamos acuerdos.',
                'days_ago'    => 12,
            ],
            [
                'prof_slug'   => 'lic-carlos-eduardo-mamani',
                'patient_idx' => 0,
                'rating'      => 5,
                'comment'     => 'Puntualidad y compromiso ético impecable. Me ayudó mucho en un proceso de duelo personal.',
                'days_ago'    => 7,
            ],
            [
                'prof_slug'   => 'lic-carlos-eduardo-mamani',
                'patient_idx' => 7,
                'rating'      => 5,
                'comment'     => 'Un profesional muy preparado. Se nota su experiencia y vocación de servicio.',
                'days_ago'    => 3,
            ],

            // Lic. Sofía Alejandra Condori (5 comentarios)
            [
                'prof_slug'   => 'lic-sofia-alejandra-condori',
                'patient_idx' => 1,
                'rating'      => 5,
                'comment'     => 'Llevé a mi hermanita adolescente por problemas de timidez en el colegio. La Lic. Sofía tuvo una paciencia increíble y vimos cambios muy positivos.',
                'days_ago'    => 22,
            ],
            [
                'prof_slug'   => 'lic-sofia-alejandra-condori',
                'patient_idx' => 3,
                'rating'      => 5,
                'comment'     => 'Mi hijo de 14 años no quería hablar con nadie, pero con la licenciada conectó desde el primer día. Gran profesional infantil.',
                'days_ago'    => 16,
            ],
            [
                'prof_slug'   => 'lic-sofia-alejandra-condori',
                'patient_idx' => 4,
                'rating'      => 5,
                'comment'     => 'Muy amorosa y dedicada. Nos dio pautas a los padres para manejar los berrinches y la ansiedad escolar.',
                'days_ago'    => 11,
            ],
            [
                'prof_slug'   => 'lic-sofia-alejandra-condori',
                'patient_idx' => 5,
                'rating'      => 5,
                'comment'     => 'Recomiendo 100% sus sesiones presenciales en Satélite. Muy agradecida por su acompañamiento.',
                'days_ago'    => 5,
            ],
            [
                'prof_slug'   => 'lic-sofia-alejandra-condori',
                'patient_idx' => 7,
                'rating'      => 5,
                'comment'     => 'Excelente atención, muy puntual y con un enfoque muy moderno adaptado a los jóvenes de hoy.',
                'days_ago'    => 1,
            ],

            // Dr. Marcelo Villca Choque (5 comentarios)
            [
                'prof_slug'   => 'dr-marcelo-villca-choque',
                'patient_idx' => 4,
                'rating'      => 5,
                'comment'     => 'El Dr. Villca es un médico psiquiatra sumamente humano y acertado. Me explicó paso a paso el tratamiento y me transmitió mucha tranquilidad.',
                'days_ago'    => 19,
            ],
            [
                'prof_slug'   => 'dr-marcelo-villca-choque',
                'patient_idx' => 2,
                'rating'      => 5,
                'comment'     => 'Tenía mucho miedo a los medicamentos, pero el doctor me explicó la ciencia detrás de la depresión sin juzgarme. Hoy me siento otra persona.',
                'days_ago'    => 14,
            ],
            [
                'prof_slug'   => 'dr-marcelo-villca-choque',
                'patient_idx' => 6,
                'rating'      => 5,
                'comment'     => 'Atención médica de primer nivel en Potosí. Muy acertado con las dosis y con seguimiento constante.',
                'days_ago'    => 9,
            ],
            [
                'prof_slug'   => 'dr-marcelo-villca-choque',
                'patient_idx' => 0,
                'rating'      => 5,
                'comment'     => 'Excelente profesional, puntual y con mucha claridad para explicar los síntomas físicos del estrés.',
                'days_ago'    => 4,
            ],
            [
                'prof_slug'   => 'dr-marcelo-villca-choque',
                'patient_idx' => 5,
                'rating'      => 5,
                'comment'     => 'Totalmente recomendado para quienes buscan un psiquiatra serio y con respaldo ético en Potosí.',
                'days_ago'    => 2,
            ],
        ];

        foreach ($reviewsPlan as $plan) {
            $prof = Professional::where('slug', $plan['prof_slug'])->first();
            $pat = $patients[$plan['patient_idx']] ?? $patients[0];

            if ($prof && $pat) {
                $slotStart = now()->subDays($plan['days_ago'])->setHour(10)->setMinute(0)->setSecond(0);
                $slotEnd   = (clone $slotStart)->addMinutes(50);

                // Cita completada
                $appointment = Appointment::firstOrCreate(
                    [
                        'patient_id'      => $pat->id,
                        'professional_id' => $prof->id,
                        'slot_start'      => $slotStart,
                    ],
                    [
                        'slot_end'        => $slotEnd,
                        'modality'        => 'virtual',
                        'status'          => 'completed',
                        'room_link'       => 'https://meet.jit.si/MenteSana-' . Str::upper(Str::random(8)),
                        'city_id'         => $prof->city_id,
                        'notes_patient'   => 'Consulta de apoyo clínico',
                    ]
                );

                // Reseña
                Review::updateOrCreate(
                    [
                        'appointment_id'  => $appointment->id,
                    ],
                    [
                        'patient_id'      => $pat->id,
                        'professional_id' => $prof->id,
                        'rating'          => $plan['rating'],
                        'comment'         => $plan['comment'],
                        'is_visible'      => true,
                        'created_at'      => $slotEnd,
                    ]
                );
            }
        }

        // 3. Actualizar paciente principal Ana Sofía Morales para presentación realista
        $ana = User::updateOrCreate(
            ['email' => 'ana.demo@mentesana.test'],
            [
                'name'              => 'Ana Sofía Morales',
                'password'          => Hash::make('demo_password_123'),
                'email_verified_at' => now(),
                'phone'             => '72418930',
            ]
        );
        if (!$ana->hasRole('patient')) {
            $ana->assignRole('patient');
        }

        $mateo  = $patients[0]; // Mateo Callisaya (mateo.c@gmail.test)
        $camila = $patients[1]; // Camila Morales B. (camila.m@hotmail.test)
        $jhonny = $patients[2]; // Jhonny Torrico V. (jhonny.t@gmail.test)
        $andrea = $patients[3]; // Andrea Bejarano R.

        $draQuispe  = Professional::where('slug', 'dra-maria-fernanda-quispe')->first();
        $licMamani  = Professional::where('slug', 'lic-carlos-eduardo-mamani')->first();
        $drFlores   = Professional::where('slug', 'dr-rodrigo-alejandro-flores')->first();
        $drVillca   = Professional::where('slug', 'dr-marcelo-villca-choque')->first();
        $draClaudia = Professional::where('slug', 'dra-claudia-terrazas-beltran')->first();

        // Fecha bloqueada de muestra para Dra. Quispe
        if ($draQuispe) {
            \App\Models\ProfessionalBlockedDate::updateOrCreate(
                [
                    'professional_id' => $draQuispe->id,
                    'blocked_date'    => now()->addDays(4)->toDateString(),
                ],
                [
                    'reason' => 'Jornada Académica del Colegio de Psicólogos de Potosí',
                ]
            );
        }

        // 4. Citas PRÓXIMAS (pendientes y confirmadas) + HISTORIAL pasado para la demostración
        $demoAppointments = [
            // --- Citas próximas de Dra. María Fernanda Quispe ---
            [
                'patient'   => $mateo,
                'prof'      => $draQuispe,
                'start'     => now()->addDay()->setHour(10)->setMinute(0)->setSecond(0),
                'modality'  => 'virtual',
                'status'    => 'confirmed',
                'room_link' => 'https://meet.jit.si/MenteSana-DraQuispe-Mateo',
                'alias'     => null,
                'notes'     => '[Estrés académico (Tarifa: Bs 95)] Manejo de nerviosismo para defensa de tesis en la UATF.',
            ],
            [
                'patient'   => $ana,
                'prof'      => $draQuispe,
                'start'     => now()->addDay()->setHour(15)->setMinute(0)->setSecond(0),
                'modality'  => 'presential',
                'status'    => 'confirmed',
                'room_link' => null,
                'alias'     => null,
                'notes'     => '[Ansiedad (Tarifa: Bs 80)] Tensión laboral y dificultad para conciliar el sueño.',
            ],
            [
                'patient'   => $camila,
                'prof'      => $draQuispe,
                'start'     => now()->addDays(2)->setHour(11)->setMinute(0)->setSecond(0),
                'modality'  => 'virtual',
                'status'    => 'pending',
                'room_link' => 'https://meet.jit.si/MenteSana-DraQuispe-Camila',
                'alias'     => null,
                'notes'     => '[Autoestima (Tarifa: Bs 110)] Solicito primera sesión de orientación emocional.',
            ],
            [
                'patient'   => $andrea,
                'prof'      => $draQuispe,
                'start'     => now()->addDays(2)->setHour(16)->setMinute(0)->setSecond(0),
                'modality'  => 'virtual',
                'status'    => 'confirmed',
                'room_link' => 'https://meet.jit.si/MenteSana-SesionAnonima24',
                'alias'     => 'Lucero24',
                'notes'     => '[Ansiedad (Tarifa: Bs 80)] Prefiero iniciar con alias por privacidad.',
            ],
            // Registro cancelado en historial de Dra. Quispe
            [
                'patient'       => $jhonny,
                'prof'          => $draQuispe,
                'start'         => now()->subDays(8)->setHour(16)->setMinute(0)->setSecond(0),
                'modality'      => 'presential',
                'status'        => 'cancelled',
                'room_link'     => null,
                'alias'         => null,
                'notes'         => 'Consulta presencial reprogramada',
                'cancel_reason' => 'Reprogramada por viaje familiar del paciente',
            ],

            // --- Citas próximas de Lic. Carlos Eduardo Mamani ---
            [
                'patient'   => $ana,
                'prof'      => $licMamani,
                'start'     => now()->addDays(3)->setHour(16)->setMinute(0)->setSecond(0),
                'modality'  => 'presential',
                'status'    => 'confirmed',
                'room_link' => null,
                'alias'     => null,
                'notes'     => '[Terapia familiar (Tarifa: Bs 105)] Orientación en comunicación familiar.',
            ],
            [
                'patient'   => $jhonny,
                'prof'      => $licMamani,
                'start'     => now()->addDays(4)->setHour(10)->setMinute(0)->setSecond(0),
                'modality'  => 'presential',
                'status'    => 'pending',
                'room_link' => null,
                'alias'     => null,
                'notes'     => '[Terapia de pareja (Tarifa: Bs 90)] Seguimiento quincenal en consultorio de San Roque.',
            ],

            // --- Más citas próximas e historial de Ana Sofía Morales ---
            [
                'patient'   => $ana,
                'prof'      => $drFlores,
                'start'     => now()->addHours(2)->setMinute(0)->setSecond(0),
                'modality'  => 'virtual',
                'status'    => 'confirmed',
                'room_link' => 'https://meet.jit.si/MenteSana-DrFlores-AnaSofia',
                'alias'     => null,
                'notes'     => '[Duelo (Tarifa: Bs 115)] Sesión de acompañamiento emocional por videollamada.',
            ],
            [
                'patient'   => $ana,
                'prof'      => $draQuispe,
                'start'     => now()->subDays(12)->setHour(15)->setMinute(0)->setSecond(0),
                'modality'  => 'virtual',
                'status'    => 'completed',
                'room_link' => 'https://meet.jit.si/MenteSana-Hist1',
                'alias'     => null,
                'notes'     => 'Primera sesión de evaluación y técnicas de respiración.',
            ],
            [
                'patient'   => $ana,
                'prof'      => $licMamani,
                'start'     => now()->subDays(21)->setHour(11)->setMinute(0)->setSecond(0),
                'modality'  => 'presential',
                'status'    => 'completed',
                'room_link' => null,
                'alias'     => null,
                'notes'     => 'Sesión presencial cumplida satisfactoriamente.',
            ],
            [
                'patient'       => $ana,
                'prof'          => $draClaudia,
                'start'         => now()->subDays(30)->setHour(9)->setMinute(0)->setSecond(0),
                'modality'      => 'presential',
                'status'        => 'cancelled',
                'room_link'     => null,
                'alias'         => null,
                'notes'         => 'Orientación inicial',
                'cancel_reason' => 'Cancelada con anticipación por cambio de turno',
            ],

            // --- Cita adicional próxima de Mateo Callisaya ---
            [
                'patient'   => $mateo,
                'prof'      => $drVillca,
                'start'     => now()->addDays(3)->setHour(11)->setMinute(0)->setSecond(0),
                'modality'  => 'presential',
                'status'    => 'pending',
                'room_link' => null,
                'alias'     => null,
                'notes'     => '[Trastornos de ansiedad (Tarifa: Bs 165)] Control de seguimiento en Av. Sevilla.',
            ],
        ];

        foreach ($demoAppointments as $item) {
            if (!$item['patient'] || !$item['prof']) {
                continue;
            }
            $start = $item['start'];
            $end   = (clone $start)->addMinutes(50);

            Appointment::updateOrCreate(
                [
                    'patient_id'      => $item['patient']->id,
                    'professional_id' => $item['prof']->id,
                    'slot_start'      => $start,
                ],
                [
                    'slot_end'             => $end,
                    'modality'             => $item['modality'],
                    'status'               => $item['status'],
                    'room_link'            => $item['room_link'],
                    'anonymous_alias'      => $item['alias'],
                    'notes_patient'        => $item['notes'],
                    'cancel_reason'        => $item['cancel_reason'] ?? null,
                    'city_id'              => $item['prof']->city_id,
                    'patient_deleted'      => false,
                    'professional_deleted' => false,
                ]
            );
        }
    }
}
