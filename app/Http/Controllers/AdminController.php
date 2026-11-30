<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Appointment;
use App\Models\Professional;
use App\Models\Review;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\RoleAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    protected function ensureAdmin(): void
    {
        if (!RoleAuth::adminUser()) {
            abort(403, 'Acceso restringido al equipo administrativo de MenteSana.');
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('admin')->attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Las credenciales de administrador no son correctas.',
            ])->onlyInput('email');
        }

        if (!Auth::guard('admin')->user()->hasRole('admin')) {
            Auth::guard('admin')->logout();
            return back()->withErrors([
                'email' => 'Esta cuenta no pertenece al equipo de Administración.',
            ]);
        }

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.dashboard');
    }

    public function index()
    {
        // Un solo enlace (/admin): usa guard 'admin' independiente de Paciente y Profesional
        if (!RoleAuth::adminUser()) {
            return view('auth.admin-login');
        }

        $pendingProfessionals = Professional::with(['user', 'specialties', 'documents'])
            ->where('verification_status', 'pending_review')
            ->latest()
            ->get();

        $proRequests = Professional::with(['user', 'specialties'])
            ->where('featured_request_status', 'pending')
            ->latest('featured_requested_at')
            ->get();

        $allProfessionals = Professional::with(['user', 'specialties'])
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        // Los roles de pacientes pertenecen al guard 'web' (se indica explícitamente para no depender del guard activo)
        $allPatients = User::role('patient', 'web')
            ->withCount('appointments')
            ->latest()
            ->get();

        $allAppointments = Appointment::with(['professional', 'patient'])
            ->latest('slot_start')
            ->take(45)
            ->get();

        $allReviews = Review::with(['professional', 'patient'])
            ->latest()
            ->take(35)
            ->get();

        $notifications = AdminNotification::with('professional')
            ->where('is_read', false)
            ->latest()
            ->take(30)
            ->get();

        $featuredCount = Professional::where('is_featured', true)->count();

        $stats = [
            'total_users'            => User::count(),
            'total_patients'         => $allPatients->count(),
            'total_professionals'    => Professional::count(),
            'approved_professionals' => Professional::where('verification_status', 'approved')->count(),
            'pending_reviews'        => $pendingProfessionals->count(),
            'pending_pro_requests'   => $proRequests->count(),
            'featured_count'         => $featuredCount,
            'monthly_pro_revenue'    => $featuredCount * 39,
            'total_appointments'     => Appointment::count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'virtual_appointments'   => Appointment::where('modality', 'virtual')->count(),
            'presential_appointments'=> Appointment::where('modality', 'presential')->count(),
            'total_reviews'          => Review::count(),
            'unread_notifications'   => AdminNotification::where('is_read', false)->count(),
        ];

        return view('admin.dashboard', compact(
            'pendingProfessionals',
            'proRequests',
            'allProfessionals',
            'allPatients',
            'allAppointments',
            'allReviews',
            'notifications',
            'stats'
        ));
    }

    public function approveProfessional(int $id)
    {
        $this->ensureAdmin();

        $professional = Professional::findOrFail($id);
        $professional->update([
            'verification_status'  => 'approved',
            'national_id_verified' => true,
            'diploma_verified'     => true,
            'registry_verified'    => true,
            'verified_at'          => now(),
            'is_active'            => true,
        ]);

        AdminNotification::where('professional_id', $professional->id)
            ->where('type', 'new_professional')
            ->update(['is_read' => true]);

        UserNotification::notifyUser(
            $professional->user_id,
            'professional',
            '🎉 ¡Tu perfil profesional fue verificado!',
            'Administración aprobó tu título y matrícula. Ya apareces como Especialista Verificado en el buscador.',
            route('profesional.panel'),
            'verified'
        );

        return back()
            ->with('active_admin_tab', 'verificaciones')
            ->with('success', "¡El especialista {$professional->full_name} ha sido auditado, verificado y activado en el directorio público!");
    }

    public function rejectProfessional(Request $request, int $id)
    {
        $this->ensureAdmin();

        $professional = Professional::findOrFail($id);
        $professional->update([
            'verification_status' => 'rejected',
            'rejection_reason'    => $request->reason ?? 'Documentación incompleta o no legible.',
            'is_active'           => false,
        ]);

        return back()
            ->with('active_admin_tab', 'verificaciones')
            ->with('info', "La postulación de {$professional->full_name} fue marcada como observada/rechazada.");
    }

    public function approveProRequest(int $id)
    {
        $this->ensureAdmin();

        $professional = Professional::findOrFail($id);
        $professional->update([
            'is_featured'              => true,
            'featured_request_status'  => 'approved',
            'featured_plan'            => 'pro_monthly',
            'monthly_subscription_fee' => 39.00,
            'featured_until'           => now()->addDays(30),
            'subscription_renews_at'   => now()->addDays(30),
        ]);

        AdminNotification::where('professional_id', $professional->id)
            ->where('type', 'pro_request')
            ->update(['is_read' => true]);

        UserNotification::notifyUser(
            $professional->user_id,
            'professional',
            '⭐ ¡Insignia Destacado PRO aprobada!',
            'El Administrador validó tu solicitud PRO (Bs 39/mes). Tu perfil ya luce el Check Dorado en primer lugar.',
            route('profesional.panel'),
            'pro_approved'
        );

        return back()
            ->with('active_admin_tab', 'pro')
            ->with('success', "⭐ ¡Insignia Destacado PRO aprobada para {$professional->full_name}! Ahora aparece en prioridad de búsqueda (Bs 39/mes).");
    }

    public function rejectProRequest(int $id)
    {
        $this->ensureAdmin();

        $professional = Professional::findOrFail($id);
        $professional->update([
            'is_featured'             => false,
            'featured_request_status' => 'rejected',
        ]);

        AdminNotification::where('professional_id', $professional->id)
            ->where('type', 'pro_request')
            ->update(['is_read' => true]);

        UserNotification::notifyUser(
            $professional->user_id,
            'professional',
            '⭐ ¡Insignia Destacado PRO aprobada!',
            'El Administrador validó tu solicitud PRO (Bs 39/mes). Tu perfil ya luce el Check Dorado en primer lugar.',
            route('profesional.panel'),
            'pro_approved'
        );

        return back()
            ->with('active_admin_tab', 'pro')
            ->with('info', "La solicitud Destacado PRO de {$professional->full_name} fue rechazada.");
    }

    public function toggleFeatured(int $id)
    {
        $this->ensureAdmin();

        $professional = Professional::findOrFail($id);
        $newState = !$professional->is_featured;
        $professional->update([
            'is_featured'             => $newState,
            'featured_request_status' => $newState ? 'approved' : 'none',
            'featured_plan'           => $newState ? 'pro_monthly' : null,
            'featured_until'          => $newState ? now()->addDays(30) : null,
        ]);

        return back()
            ->with('active_admin_tab', 'profesionales')
            ->with('success', $newState
                ? "⭐ Se otorgó la insignia Destacado PRO a {$professional->full_name}."
                : "Se retiró la insignia Destacado PRO de {$professional->full_name}.");
    }

    public function toggleActive(int $id)
    {
        $this->ensureAdmin();

        $professional = Professional::findOrFail($id);
        $professional->update(['is_active' => !$professional->is_active]);

        return back()
            ->with('active_admin_tab', 'profesionales')
            ->with('info', $professional->is_active
                ? "Perfil de {$professional->full_name} habilitado nuevamente."
                : "Perfil de {$professional->full_name} pausado temporalmente.");
    }

    public function toggleReviewVisibility(int $id)
    {
        $this->ensureAdmin();

        $review = Review::with('professional')->findOrFail($id);
        $review->update(['is_visible' => !$review->is_visible]);

        if ($review->professional) {
            $avg   = Review::where('professional_id', $review->professional_id)->where('is_visible', true)->avg('rating') ?? 0;
            $count = Review::where('professional_id', $review->professional_id)->where('is_visible', true)->count();
            $review->professional->update([
                'avg_rating'   => round($avg, 1),
                'review_count' => $count,
            ]);
        }

        return back()
            ->with('active_admin_tab', 'resenas')
            ->with('info', $review->is_visible
                ? 'Comentario visible nuevamente en el perfil público.'
                : 'Comentario ocultado por moderación administrativa.');
    }

    public function markNotificationsRead()
    {
        $this->ensureAdmin();
        AdminNotification::where('is_read', false)->update(['is_read' => true]);

        return back()
            ->with('active_admin_tab', 'notificaciones')
            ->with('success', 'Todas las notificaciones fueron marcadas como leídas.');
    }
}
