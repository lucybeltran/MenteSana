<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Professional;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Envía solicitud del profesional para destacar su perfil (Check Dorado PRO)
     * y genera notificación inmediata en el Panel de Administración.
     */
    public function upgradeToFeatured(Request $request)
    {
        $request->validate([
            'payment_ref' => 'nullable|string|max:150',
            'note'        => 'nullable|string|max:255',
        ]);

        $user = \App\Support\RoleAuth::professionalUser();
        $prof = $user?->professional;

        if (!$prof) {
            return back()->with('error', 'No tienes un perfil profesional activo.');
        }

        if (!$prof->qualifiesForFeatured()) {
            return back()
                ->with('active_tab', 'ingresos')
                ->with('error', 'Para solicitar la insignia Destacado PRO debes tener cuenta verificada, mínimo 5 citas cumplidas y calificación ≥ 4.7 ⭐.');
        }

        $paymentRef = $request->input('payment_ref') ?: ('Transferencia QR Bs 39 · #' . rand(100000, 999999));

        $prof->update([
            'featured_request_status'  => 'pending',
            'featured_requested_at'    => now(),
            'featured_payment_ref'     => $paymentRef,
            'featured_request_note'    => $request->input('note') ?: 'Solicito activación mensual del sello Destacado PRO en el directorio de Potosí.',
            'monthly_subscription_fee' => 39.00,
        ]);

        AdminNotification::create([
            'type'            => 'pro_request',
            'title'           => "⭐ Solicitud de Destacado PRO: {$prof->full_name}",
            'message'         => "{$prof->full_name} ({$prof->completed_appointments_count} citas cumplidas · {$prof->avg_rating}★) solicitó destacar su perfil por Bs 39/mes. Referencia: {$paymentRef}.",
            'professional_id' => $prof->id,
            'action_tab'      => 'pro',
            'is_read'         => false,
        ]);

        return back()
            ->with('active_tab', 'ingresos')
            ->with('appt_updated', '✨ ¡Solicitud enviada al Administrador! Administración recibió la notificación para activar tu sello "Destacado PRO".');
    }

    /**
     * Pausar o cancelar suscripción / solicitud PRO
     */
    public function cancelFeatured()
    {
        $user = \App\Support\RoleAuth::professionalUser();
        $prof = $user?->professional;

        if ($prof) {
            $prof->update([
                'is_featured'             => false,
                'featured_request_status' => 'none',
                'featured_plan'           => null,
            ]);
        }

        return back()
            ->with('active_tab', 'ingresos')
            ->with('appt_updated', 'Tu plan o solicitud Destacado PRO ha sido cancelado.');
    }
}
