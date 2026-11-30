<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Professional;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfessionalSeeder extends Seeder
{
    public function run(): void
    {
        $potosi = City::where('name', 'Potosí')->first()->id ?? 1;

        $professionals = [
            // ─── 1. Psicología Clínica (Destacado PRO) ───
            [
                'name'           => 'Dra. María Fernanda Quispe',
                'email'          => 'mf.quispe.demo@mentesana.test',
                'profession'     => 'Psicóloga Clínica y Psicoterapeuta',
                'bio'            => "Psicóloga clínica con 8 años de experiencia en ansiedad, depresión y terapia cognitivo-conductual (TCC). Acompaño a estudiantes universitarios de Potosí y jóvenes profesionales a gestionar el estrés académico y laboral.",
                'approach'       => 'Terapia Cognitivo-Conductual (TCC), Mindfulness y Terapia de Aceptación y Compromiso (ACT).',
                'years_exp'      => 8,
                'license_number' => 'CDP-PTS 0482',
                'university'     => 'Universidad Autónoma Tomás Frías (UATF)',
                'price_from'     => 80,
                'price_to'       => 120,
                'modality'       => 'both',
                'zone'           => 'Zona Centro / Villa Imperial',
                'gender'         => 'female',
                'languages'      => ['Español', 'Quechua'],
                'specialties'    => ['ansiedad', 'estres-academico', 'autoestima'],
                'status'         => 'approved',
                'is_featured'    => true,
                'rating'         => 4.9,
                'reviews'        => 28,
                'completed'      => 34,
            ],

            // ─── 2. Terapia de Pareja y Familia ───
            [
                'name'           => 'Lic. Carlos Eduardo Mamani',
                'email'          => 'ce.mamani.demo@mentesana.test',
                'profession'     => 'Terapeuta de Pareja y Familia',
                'bio'            => "Especializado en resolución de conflictos afectivos, comunicación asertiva en parejas y crisis familiares. Espacio seguro, confidencial y sin prejuicios para reconstruir vínculos saludables.",
                'approach'       => 'Terapia Sistémica Familiar, Terapia Focalizada en las Emociones y Gestalt.',
                'years_exp'      => 6,
                'license_number' => 'CDP-PTS 0519',
                'university'     => 'Universidad San Francisco Xavier de Chuquisaca (USFX)',
                'price_from'     => 90,
                'price_to'       => 130,
                'modality'       => 'presential',
                'zone'           => 'Zona San Roque / Pailaviri',
                'gender'         => 'male',
                'languages'      => ['Español'],
                'specialties'    => ['terapia-de-pareja', 'terapia-familiar', 'duelo'],
                'status'         => 'approved',
                'is_featured'    => false,
                'rating'         => 4.8,
                'reviews'        => 19,
                'completed'      => 23,
            ],

            // ─── 3. Psicología Infantil y Adolescentes ───
            [
                'name'           => 'Lic. Sofía Alejandra Condori',
                'email'          => 'sa.condori.demo@mentesana.test',
                'profession'     => 'Psicóloga Infantojuvenil',
                'bio'            => "Atención terapéutica a niños, adolescentes y orientación a padres de familia. Enfoque cercano para tratar timidez extrema, baja autoestima, bullying y adaptación escolar.",
                'approach'       => 'Terapia Lúdica, TCC Infantojuvenil y Psicología Positiva.',
                'years_exp'      => 5,
                'license_number' => 'CDP-PTS 0631',
                'university'     => 'Universidad Autónoma Tomás Frías (UATF)',
                'price_from'     => 75,
                'price_to'       => 110,
                'modality'       => 'both',
                'zone'           => 'Ciudad Satélite / Kantumarca',
                'gender'         => 'female',
                'languages'      => ['Español', 'Quechua'],
                'specialties'    => ['adolescentes', 'ansiedad', 'autoestima'],
                'status'         => 'approved',
                'is_featured'    => false,
                'rating'         => 4.9,
                'reviews'        => 22,
                'completed'      => 26,
            ],

            // ─── 4. Psiquiatría Médica (Destacado PRO) ───
            [
                'name'           => 'Dr. Marcelo Villca Choque',
                'email'          => 'm.villca.psiquiatra@mentesana.test',
                'profession'     => 'Médico Especialista en Psiquiatría',
                'bio'            => "Médico psiquiatra con experiencia en evaluación clínica, diagnóstico diferencial y tratamiento integral de trastornos del estado de ánimo, depresión resistente y crisis de pánico.",
                'approach'       => 'Psiquiatría Biológica, Psicofarmacología Racional y Abordaje Biopsicosocial.',
                'years_exp'      => 11,
                'license_number' => 'COL-MED-PTS 1892',
                'university'     => 'Universidad Mayor de San Andrés (UMSA)',
                'price_from'     => 150,
                'price_to'       => 200,
                'modality'       => 'both',
                'zone'           => 'Av. Sevilla / Zona Central',
                'gender'         => 'male',
                'languages'      => ['Español', 'Quechua'],
                'specialties'    => ['trastornos-animo', 'trastornos-ansiedad', 'depresion'],
                'status'         => 'approved',
                'is_featured'    => true,
                'rating'         => 5.0,
                'reviews'        => 31,
                'completed'      => 40,
            ],

            // ─── 5. Trauma, Duelo y EMDR (Destacado PRO) ───
            [
                'name'           => 'Dr. Rodrigo Alejandro Flores',
                'email'          => 'ra.flores.demo@mentesana.test',
                'profession'     => 'Psicoterapeuta Clínico en Trauma y Duelo',
                'bio'            => "Especialista certificado en trauma complejo, duelos complicados y TEPT. Sesiones virtuales y presenciales para procesar experiencias abrumadoras y recuperar la serenidad interior.",
                'approach'       => 'EMDR Nivel II, Terapia Narrativa y Experiencia Somática.',
                'years_exp'      => 10,
                'license_number' => 'CDP-BOL 1184',
                'university'     => 'Universidad San Francisco Xavier (USFX)',
                'price_from'     => 100,
                'price_to'       => 150,
                'modality'       => 'virtual',
                'zone'           => 'Atención 100% Online',
                'gender'         => 'male',
                'languages'      => ['Español'],
                'specialties'    => ['trauma-tept', 'duelo', 'depresion'],
                'status'         => 'approved',
                'is_featured'    => true,
                'rating'         => 4.9,
                'reviews'        => 25,
                'completed'      => 30,
            ],

            // ─── 6. Psicología Femenina y Autoestima ───
            [
                'name'           => 'Lic. Ana Patricia Velarde',
                'email'          => 'ap.velarde.demo@mentesana.test',
                'profession'     => 'Psicóloga con Enfoque en Bienestar Emocional',
                'bio'            => "Acompaño procesos de autodescubrimiento, dependencia emocional, maternidad y fortalecimiento del amor propio. Sesiones cálidas centradas en tus recursos personales.",
                'approach'       => 'Psicología Humanista, Terapia de Autocompasión y Mindfulness.',
                'years_exp'      => 7,
                'license_number' => 'CDP-PTS 0495',
                'university'     => 'Universidad Autónoma Tomás Frías (UATF)',
                'price_from'     => 80,
                'price_to'       => 120,
                'modality'       => 'both',
                'zone'           => 'Centro Histórico / Calle Hoyos',
                'gender'         => 'female',
                'languages'      => ['Español'],
                'specialties'    => ['autoestima', 'ansiedad', 'duelo'],
                'status'         => 'approved',
                'is_featured'    => false,
                'rating'         => 4.8,
                'reviews'        => 17,
                'completed'      => 21,
            ],

            // ─── 7. Psiquiatría Infanto-Juvenil y TDAH ───
            [
                'name'           => 'Dra. Claudia Terrazas Beltrán',
                'email'          => 'c.terrazas@mentesana.test',
                'profession'     => 'Médica Psiquiatra Infanto-Juvenil',
                'bio'            => "Dedicada a la evaluación integral y diagnóstico del déficit de atención con hiperactividad (TDAH), trastornos del espectro y desregulación emocional en niños y jóvenes.",
                'approach'       => 'Psiquiatría del Desarrollo, Terapia Conductual y Neuroeducación.',
                'years_exp'      => 9,
                'license_number' => 'COL-MED-PTS 2104',
                'university'     => 'Universidad Mayor de San Simón (UMSS)',
                'price_from'     => 140,
                'price_to'       => 180,
                'modality'       => 'presential',
                'zone'           => 'Plaza Principal 10 de Noviembre',
                'gender'         => 'female',
                'languages'      => ['Español'],
                'specialties'    => ['tdah', 'adolescentes', 'trastornos-animo'],
                'status'         => 'approved',
                'is_featured'    => false,
                'rating'         => 4.9,
                'reviews'        => 14,
                'completed'      => 18,
            ],

            // ─── 8. Nutrición Clínica y Relación con la Comida ───
            [
                'name'           => 'Lic. Daniela Romero Solares',
                'email'          => 'd.romero.nutri@mentesana.test',
                'profession'     => 'Nutricionista Clínica y Psiconutrición',
                'bio'            => "Cuidado mente-cuerpo. Abordaje de la alimentación intuitiva, manejo de la ansiedad por comer y trastornos alimenticios sin dietas restrictivas ni culpas.",
                'approach'       => 'Nutrición Integrativa, Mindfulness Eating y Psiconutrición.',
                'years_exp'      => 5,
                'license_number' => 'COL-NUT-PTS 0241',
                'university'     => 'Universidad Autónoma Tomás Frías (UATF)',
                'price_from'     => 70,
                'price_to'       => 100,
                'modality'       => 'both',
                'zone'           => 'Zona Plan 40 / Villa Banzer',
                'gender'         => 'female',
                'languages'      => ['Español'],
                'specialties'    => ['nutricion', 'ansiedad', 'autoestima'],
                'status'         => 'approved',
                'is_featured'    => false,
                'rating'         => 4.7,
                'reviews'        => 12,
                'completed'      => 15,
            ],

            // ─── 9. Coaching y Mindfulness ───
            [
                'name'           => 'Lic. Javier Mendoza Ramos',
                'email'          => 'j.mendoza.coach@mentesana.test',
                'profession'     => 'Psicólogo Organizacional y Coach de Vida',
                'bio'            => "Orientación para desbloquear metas personales, burnout laboral y desarrollo de hábitos de calma mediante técnicas de respiración consciente y presencia plena.",
                'approach'       => 'Mindfulness-Based Stress Reduction (MBSR) y Coaching Ontológico.',
                'years_exp'      => 6,
                'license_number' => 'CDP-PTS 0588',
                'university'     => 'Universidad San Francisco Xavier (USFX)',
                'price_from'     => 60,
                'price_to'       => 90,
                'modality'       => 'virtual',
                'zone'           => 'Online para todo Potosí',
                'gender'         => 'male',
                'languages'      => ['Español', 'Inglés'],
                'specialties'    => ['coaching-vida', 'mindfulness', 'respiracion-relajacion'],
                'status'         => 'approved',
                'is_featured'    => false,
                'rating'         => 4.8,
                'reviews'        => 15,
                'completed'      => 19,
            ],

            // ─── 10 y 11. PROFESIONALES PENDIENTES DE AUDITORÍA (Para que el Admin tenga solicitudes reales) ───
            [
                'name'           => 'Lic. Paola Beatriz Zeballos',
                'email'          => 'p.zeballos.postulante@mentesana.test',
                'profession'     => 'Licenciada en Psicología',
                'bio'            => "Egresada con honores de la UATF. Deseo incorporarme a MenteSana para atender a jóvenes y universitarios de Potosí en técnicas de afrontamiento del estrés y habilidades sociales.",
                'approach'       => 'Terapia Cognitivo-Conductual y Psicología Social.',
                'years_exp'      => 2,
                'license_number' => 'CDP-PTS 0744',
                'university'     => 'Universidad Autónoma Tomás Frías (UATF)',
                'price_from'     => 60,
                'price_to'       => 80,
                'modality'       => 'both',
                'zone'           => 'Zona Cantumarca / Potosí',
                'gender'         => 'female',
                'languages'      => ['Español', 'Quechua'],
                'specialties'    => ['estres-academico', 'ansiedad'],
                'status'         => 'pending_review',
                'is_featured'    => false,
                'rating'         => 0.0,
                'reviews'        => 0,
                'completed'      => 0,
            ],
            [
                'name'           => 'Dr. Alejandro Guzmán Prado',
                'email'          => 'a.guzman.med@mentesana.test',
                'profession'     => 'Médico Psiquiatra General',
                'bio'            => "Médico especialista con 4 años de práctica en hospitales de Sucre y Potosí. Solicito validación para atender consultas de salud mental de adultos y control farmacológico.",
                'approach'       => 'Psiquiatría Comunitaria y Salud Integral.',
                'years_exp'      => 4,
                'license_number' => 'COL-MED-PTS 2340',
                'university'     => 'Universidad San Francisco Xavier (USFX)',
                'price_from'     => 130,
                'price_to'       => 160,
                'modality'       => 'virtual',
                'zone'           => 'Potosí Centro',
                'gender'         => 'male',
                'languages'      => ['Español'],
                'specialties'    => ['trastornos-ansiedad', 'depresion'],
                'status'         => 'pending_review',
                'is_featured'    => false,
                'rating'         => 0.0,
                'reviews'        => 0,
                'completed'      => 0,
            ],
        ];

        foreach ($professionals as $data) {
            // Usuario
            $user = User::where('email', $data['email'])->first();
            if (!$user) {
                $user = User::create([
                    'name'              => $data['name'],
                    'email'             => $data['email'],
                    'password'          => Hash::make('demo_password_123'),
                    'email_verified_at' => now(),
                    'city_id'           => $potosi,
                    'phone'             => '7' . rand(1000000, 9999999),
                ]);
            }
            $user->assignRole('professional');

            $slug = Str::slug($data['name']);
            $prof = Professional::where('slug', $slug)->first();

            $profData = [
                'user_id'                      => $user->id,
                'slug'                         => $slug,
                'full_name'                    => $data['name'],
                'bio'                          => $data['bio'],
                'approach'                     => $data['approach'],
                'years_experience'             => $data['years_exp'],
                'license_number'               => $data['license_number'],
                'university'                   => $data['university'],
                'price_from'                   => $data['price_from'],
                'price_to'                     => $data['price_to'],
                'currency'                     => 'BOB',
                'modality'                     => $data['modality'],
                'city_id'                      => $potosi,
                'zone'                         => $data['zone'],
                'gender'                       => $data['gender'],
                'languages'                    => json_encode($data['languages']),
                'verification_status'          => $data['status'],
                'national_id_verified'         => $data['status'] === 'approved',
                'diploma_verified'             => $data['status'] === 'approved',
                'registry_verified'            => $data['status'] === 'approved',
                'verified_at'                  => $data['status'] === 'approved' ? now()->subMonths(rand(2, 8)) : null,
                'is_featured'                  => $data['is_featured'],
                'featured_plan'                => $data['is_featured'] ? 'pro_monthly' : null,
                'monthly_subscription_fee'     => 39.00,
                'featured_until'               => $data['is_featured'] ? now()->addDays(28) : null,
                'subscription_renews_at'       => $data['is_featured'] ? now()->addDays(28) : null,
                'completed_appointments_count' => $data['completed'],
                'avg_rating'                   => $data['rating'],
                'review_count'                 => $data['reviews'],
                'is_active'                    => true,
            ];

            if ($prof) {
                $prof->update($profData);
                $profId = $prof->id;
            } else {
                $profData['created_at'] = now();
                $profId = DB::table('professionals')->insertGetId($profData);
            }

            // Vincular especialidades con tarifas diferenciadas realistas
            $specIndex = 0;
            foreach ($data['specialties'] as $specSlug) {
                $specId = Specialty::where('slug', $specSlug)->value('id');
                if ($specId) {
                    $customPrice = min($data['price_to'], $data['price_from'] + ($specIndex * 15));
                    $duration = in_array($specSlug, ['terapia-de-pareja', 'terapia-familiar']) ? '60 min' : '50 min';
                    DB::table('professional_specialties')->updateOrInsert(
                        [
                            'professional_id' => $profId,
                            'specialty_id'    => $specId,
                        ],
                        [
                            'custom_price'     => $customPrice,
                            'session_duration' => $duration,
                        ]
                    );
                    $specIndex++;
                }
            }

            // Horarios semanales en professional_schedules (Lun a Vie + Sábado opcional)
            foreach ([1, 2, 3, 4, 5] as $day) {
                DB::table('professional_schedules')->updateOrInsert(
                    [
                        'professional_id' => $profId,
                        'day_of_week'     => $day,
                    ],
                    [
                        'start_time' => '09:00',
                        'end_time'   => '18:00',
                        'is_active'  => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            // Adjuntar documentos verificables a los postulantes pendientes para el Panel Admin
            if ($data['status'] === 'pending_review') {
                $docFile = str_contains($data['email'], 'zeballos')
                    ? 'docs_verificacion/acreditacion-zeballos.html'
                    : 'docs_verificacion/acreditacion-guzman.html';

                foreach (['title', 'national_id', 'professional_registry'] as $docType) {
                    DB::table('professional_documents')->updateOrInsert(
                        [
                            'professional_id' => $profId,
                            'doc_type'        => $docType,
                        ],
                        [
                            'file_path'  => $docFile,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }

            // Slots de disponibilidad (Lun a Vie)
            foreach ([1, 2, 3, 4, 5] as $day) {
                $slotExists = DB::table('availability_slots')
                    ->where('professional_id', $profId)
                    ->where('day_of_week', $day)
                    ->exists();

                if (!$slotExists) {
                    DB::table('availability_slots')->insert([
                        'professional_id' => $profId,
                        'day_of_week'     => $day,
                        'start_time'      => '09:00:00',
                        'end_time'        => '18:00:00',
                        'is_active'       => true,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }
            }
        }
    }
}
