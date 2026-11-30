<?php

namespace Database\Seeders;

use App\Models\AdminNotification;
use App\Models\Appointment;
use App\Models\Professional;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;

class PresentationDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Asegurar retratos vectoriales limpios en public/images/avatars/
        $avatarDir = public_path('images/avatars');
        if (!is_dir($avatarDir)) {
            mkdir($avatarDir, 0755, true);
        }

        $palettes = [
            ['bg1' => '#2E4E32', 'bg2' => '#4B6F44', 'skin' => '#F1C6A7', 'hair' => '#2C1E18', 'coat' => '#FFFFFF', 'accent' => '#8FBF6F'],
            ['bg1' => '#1F3A3D', 'bg2' => '#36626A', 'skin' => '#E5B493', 'hair' => '#1E1B18', 'coat' => '#F6FAF3', 'accent' => '#D9C27A'],
            ['bg1' => '#3D5A35', 'bg2' => '#6A9358', 'skin' => '#F4CFB4', 'hair' => '#3B2417', 'coat' => '#FFFFFF', 'accent' => '#D9C27A'],
            ['bg1' => '#15241A', 'bg2' => '#35543C', 'skin' => '#DFA987', 'hair' => '#222222', 'coat' => '#F8FAFC', 'accent' => '#8FBF6F'],
        ];

        foreach (Professional::all() as $idx => $prof) {
            $pal = $palettes[$idx % count($palettes)];
            $isFemale = $prof->gender === 'female';
            $fileName = $prof->slug . '.svg';
            $hairBack = $isFemale
                ? "<path d='M48 75 C45 120 45 155 58 170 L142 170 C155 155 155 120 152 75 C150 42 128 28 100 28 C72 28 50 42 48 75 Z' fill='{$pal['hair']}'/>"
                : '';
            $hairTop = $isFemale
                ? "<path d='M56 76 C58 44 78 34 100 34 C122 34 142 44 144 76 C132 60 116 56 100 58 C84 56 68 60 56 76 Z' fill='{$pal['hair']}'/>"
                : "<path d='M58 76 C56 44 75 32 100 32 C125 32 144 44 142 76 C132 58 116 54 100 54 C84 54 68 58 58 76 Z' fill='{$pal['hair']}'/>";

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
  <defs>
    <linearGradient id="g{$idx}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$pal['bg1']}"/>
      <stop offset="100%" stop-color="{$pal['bg2']}"/>
    </linearGradient>
  </defs>
  <rect width="200" height="200" rx="32" fill="url(#g{$idx})"/>
  <circle cx="165" cy="35" r="45" fill="{$pal['accent']}" opacity="0.14"/>
  {$hairBack}
  <path d="M30 200 C34 152 62 138 100 138 C138 138 166 152 170 200 Z" fill="{$pal['coat']}"/>
  <path d="M82 138 L100 176 L118 138 Z" fill="{$pal['accent']}"/>
  <rect x="86" y="116" width="28" height="28" rx="10" fill="{$pal['skin']}"/>
  <ellipse cx="100" cy="88" rx="38" ry="44" fill="{$pal['skin']}"/>
  {$hairTop}
  <circle cx="86" cy="88" r="3.5" fill="#15241A"/>
  <circle cx="114" cy="88" r="3.5" fill="#15241A"/>
  <path d="M88 106 Q100 115 112 106" stroke="#8C4A32" stroke-width="3" fill="none" stroke-linecap="round"/>
</svg>
SVG;
            if (!file_exists($avatarDir . '/' . $fileName)) {
                file_put_contents($avatarDir . '/' . $fileName, $svg);
            }
            if (!$prof->avatar) {
                $prof->update(['avatar' => 'images/avatars/' . $fileName]);
            }
        }

        // 2. Garantizar que toda cita virtual tenga siempre su enlace adjunto
        foreach (Appointment::where('modality', 'virtual')->whereNull('room_link')->get() as $ap) {
            $ap->update([
                'room_link' => 'https://meet.jit.si/MenteSana-' . $ap->id . '-' . substr(md5((string) $ap->id), 0, 6),
            ]);
        }

        // 3. Solicitudes reales pendientes para "Destacado PRO" + Notificaciones Admin
        AdminNotification::truncate();
        UserNotification::truncate();

        $proCandidates = [
            [
                'slug'     => 'lic-sofia-alejandra-condori',
                'ref'      => 'Transferencia Banco Unión #849201 (Bs 39)',
                'note'     => 'Solicito activar la insignia Destacado PRO para mis consultas infantojuveniles.',
                'mins_ago' => 18,
            ],
            [
                'slug'     => 'dra-claudia-terrazas-beltran',
                'ref'      => 'Pago QR Simple Interoperable #773190 (Bs 39)',
                'note'     => 'Adjunto referencia de suscripción mensual PRO para especialidad de Psiquiatría.',
                'mins_ago' => 45,
            ],
            [
                'slug'     => 'lic-ana-patricia-velarde',
                'ref'      => 'Transferencia BNB #612044 (Bs 39)',
                'note'     => 'Solicito activación del Check Dorado PRO habiendo cumplido 21 sesiones con 4.8★.',
                'mins_ago' => 110,
            ],
        ];

        foreach ($proCandidates as $cand) {
            $p = Professional::where('slug', $cand['slug'])->first();
            if ($p) {
                $p->update([
                    'is_featured'             => false,
                    'featured_request_status' => 'pending',
                    'featured_requested_at'   => now()->subMinutes($cand['mins_ago']),
                    'featured_payment_ref'    => $cand['ref'],
                    'featured_request_note'   => $cand['note'],
                ]);

                AdminNotification::create([
                    'type'            => 'pro_request',
                    'title'           => "⭐ Solicitud de Destacado PRO: {$p->full_name}",
                    'message'         => "{$p->full_name} ({$p->completed_appointments_count} citas · ★ {$p->avg_rating}) solicitó destacar su perfil ({$cand['ref']}).",
                    'professional_id' => $p->id,
                    'action_tab'      => 'pro',
                    'is_read'         => false,
                    'created_at'      => now()->subMinutes($cand['mins_ago']),
                ]);
            }
        }

        Professional::where('is_featured', true)->update(['featured_request_status' => 'approved']);

        foreach (Professional::where('verification_status', 'pending_review')->get() as $pend) {
            AdminNotification::create([
                'type'            => 'new_professional',
                'title'           => "🛡️ Nuevo especialista por verificar: {$pend->full_name}",
                'message'         => "Envió Título Profesional ({$pend->university}), CI y Matrícula {$pend->license_number}.",
                'professional_id' => $pend->id,
                'action_tab'      => 'verificaciones',
                'is_read'         => false,
                'created_at'      => now()->subHours(2),
            ]);
        }

        // 4. Doble confirmación presencial de prueba (1/2 listo para completar 2/2)
        $ana       = User::where('email', 'ana.demo@mentesana.test')->first();
        $draQuispe = Professional::where('slug', 'dra-maria-fernanda-quispe')->first();
        $licMamani = Professional::where('slug', 'lic-carlos-eduardo-mamani')->first();

        if ($ana && $draQuispe) {
            Appointment::where('patient_id', $ana->id)
                ->where('professional_id', $draQuispe->id)
                ->where('modality', 'presential')
                ->whereIn('status', ['confirmed', 'pending'])
                ->update([
                    'professional_confirmed_attendance' => true,
                    'patient_confirmed_attendance'      => false,
                ]);
        }

        if ($ana && $licMamani) {
            Appointment::where('patient_id', $ana->id)
                ->where('professional_id', $licMamani->id)
                ->where('modality', 'presential')
                ->whereIn('status', ['confirmed', 'pending'])
                ->update([
                    'professional_confirmed_attendance' => false,
                    'patient_confirmed_attendance'      => true,
                ]);
        }

        Appointment::where('status', 'completed')->where('modality', 'virtual')->update([
            'virtual_minutes'                   => 48,
            'professional_confirmed_attendance' => true,
            'patient_confirmed_attendance'      => true,
        ]);
        Appointment::where('status', 'completed')->where('modality', 'presential')->update([
            'professional_confirmed_attendance' => true,
            'patient_confirmed_attendance'      => true,
        ]);

        // 5. Notificaciones iniciales para Profesional y Paciente
        if ($draQuispe?->user) {
            UserNotification::notifyUser(
                $draQuispe->user_id,
                'professional',
                '📅 Solicitud pendiente: Camila Morales B.',
                'Solicitó sesión virtual de Autoestima. Puedes confirmarla en Próximas Citas.',
                '/profesional',
                'new_appointment'
            );
        }
        if ($licMamani?->user) {
            UserNotification::notifyUser(
                $licMamani->user_id,
                'professional',
                '📍 Ana Sofía Morales confirmó asistencia presencial (1/2)',
                'Marca tu confirmación en Próximas Citas para cerrar la consulta presencial (2/2).',
                '/profesional',
                'attendance'
            );
        }
        if ($ana) {
            UserNotification::notifyUser(
                $ana->id,
                'patient',
                '📍 Dra. María F. Quispe registró tu consulta presencial (1/2)',
                'Confirma en tu panel que asististe para completar la sesión y habilitar tu opinión.',
                '/dashboard',
                'attendance'
            );
        }

        // Garantizar que ningún profesional ni paciente tenga dos citas a la misma hora
        Appointment::resolveOverlaps();
    }
}
