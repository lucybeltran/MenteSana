<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryAndSpecialtySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Psicología',
                'slug' => 'psicologia',
                'description' => 'Atención de salud mental y bienestar emocional.',
                'icon' => 'brain',
                'specialties' => [
                    ['name' => 'Ansiedad',           'slug' => 'ansiedad'],
                    ['name' => 'Depresión',           'slug' => 'depresion'],
                    ['name' => 'Estrés académico',    'slug' => 'estres-academico'],
                    ['name' => 'Duelo',               'slug' => 'duelo'],
                    ['name' => 'Autoestima',          'slug' => 'autoestima'],
                    ['name' => 'Terapia de pareja',   'slug' => 'terapia-de-pareja'],
                    ['name' => 'Terapia familiar',    'slug' => 'terapia-familiar'],
                    ['name' => 'Adolescentes',        'slug' => 'adolescentes'],
                    ['name' => 'Trauma y TEPT',       'slug' => 'trauma-tept'],
                    ['name' => 'Mindfulness',         'slug' => 'mindfulness'],
                ],
            ],
            [
                'name' => 'Psiquiatría',
                'slug' => 'psiquiatria',
                'description' => 'Diagnóstico y tratamiento médico de trastornos mentales.',
                'icon' => 'stethoscope',
                'specialties' => [
                    ['name' => 'Trastornos del estado de ánimo', 'slug' => 'trastornos-animo'],
                    ['name' => 'Trastornos de ansiedad',         'slug' => 'trastornos-ansiedad'],
                    ['name' => 'TDAH',                           'slug' => 'tdah'],
                ],
            ],
            [
                'name' => 'Bienestar integral',
                'slug' => 'bienestar-integral',
                'description' => 'Cuidado holístico de mente y cuerpo.',
                'icon' => 'heart',
                'specialties' => [
                    ['name' => 'Coaching de vida',      'slug' => 'coaching-vida'],
                    ['name' => 'Nutrición',             'slug' => 'nutricion'],
                    ['name' => 'Yoga y meditación',     'slug' => 'yoga-meditacion'],
                    ['name' => 'Fisioterapia',          'slug' => 'fisioterapia'],
                    ['name' => 'Respiración y relajación', 'slug' => 'respiracion-relajacion'],
                ],
            ],
        ];

        foreach ($data as $catData) {
            $specialties = $catData['specialties'];
            unset($catData['specialties']);

            $catId = DB::table('categories')->insertGetId(array_merge($catData, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            foreach ($specialties as $spec) {
                DB::table('specialties')->insertOrIgnore(array_merge($spec, [
                    'category_id' => $catId,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }
}
