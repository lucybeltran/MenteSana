<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * ⚠️ Artículos ficticios — Solo para demostración y SEO demo.
 */
class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DB::table('users')->where('email', 'admin@mentesana.bo')->value('id');

        $articles = [
            [
                'slug'            => 'que-es-la-ansiedad',
                'title'           => '¿Qué es la ansiedad y cómo puedo manejarla?',
                'category'        => 'Ansiedad',
                'seo_description' => 'Aprende qué es la ansiedad, sus síntomas más comunes y herramientas prácticas para manejarla en tu día a día.',
                'body'            => '<p>La ansiedad es una respuesta natural del cuerpo ante situaciones percibidas como amenazantes. En dosis normales, nos ayuda a prepararnos y reaccionar. El problema surge cuando se vuelve crónica o desproporcionada...</p><p>Algunas señales de que la ansiedad puede estar afectándote: dificultad para dormir, pensamientos acelerados, tensión muscular constante o sensación de peligro sin causa aparente.</p><p><strong>Herramientas que pueden ayudar:</strong></p><ul><li>Respiración diafragmática (4-7-8)</li><li>Técnica de grounding 5-4-3-2-1</li><li>Movimiento físico regular</li><li>Hablar con un profesional</li></ul>',
                'is_published'    => true,
            ],
            [
                'slug'            => 'pedir-ayuda-no-es-debilidad',
                'title'           => 'Pedir ayuda no es debilidad: por qué buscar un psicólogo',
                'category'        => 'Bienestar',
                'seo_description' => 'Todavía existe el mito de que ir al psicólogo es "cosa de locos". Te explicamos por qué buscar ayuda es un acto de valentía.',
                'body'            => '<p>En Potosí, como en muchas ciudades, existe todavía el estigma de que buscar apoyo psicológico es señal de debilidad o de un problema grave. Nada más lejos de la realidad.</p><p>Ir al psicólogo es similar a ir al médico cuando algo duele. ¿Esperarías a que un dolor de muelas se vuelva una infección para buscar al dentista? Lo mismo aplica a la salud mental.</p>',
                'is_published'    => true,
            ],
            [
                'slug'            => 'estres-universitario-como-sobrevivir',
                'title'           => 'Estrés universitario: cómo sobrevivir a los exámenes sin colapsar',
                'category'        => 'Estrés académico',
                'seo_description' => 'Guía práctica para estudiantes universitarios de Potosí: cómo manejar el estrés, la presión académica y rendir mejor.',
                'body'            => '<p>La época de exámenes es uno de los momentos de mayor estrés para los universitarios. Las noches sin dormir, la presión familiar y el miedo a reprobar pueden ser abrumadores.</p><p>Lo primero que debes saber: el estrés moderado es normal y hasta útil. Te activa. El problema es cuando se acumula sin válvula de escape.</p>',
                'is_published'    => true,
            ],
        ];

        foreach ($articles as $article) {
            DB::table('articles')->insert(array_merge($article, [
                'author_id'    => $admin,
                'published_at' => now()->subDays(rand(1, 30)),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]));
        }
    }
}
