<?php

use App\Http\Controllers\AccountSecurityController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\ProfessionalRegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfessionalSearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RealTimeNotificationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\VirtualSessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — MenteSana (3 Sesiones Simultáneas: Usuario, Profesional, Admin)
|--------------------------------------------------------------------------
*/

// ─── 1. ENLACE DE USUARIO / PACIENTE (http://127.0.0.1:8000) ─────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// Directorio y Perfiles de Psicólogos
Route::get('/buscar', [ProfessionalSearchController::class, 'index'])->name('buscar');
Route::get('/profesionales/{slug}', [ProfessionalSearchController::class, 'show'])->name('profesionales.show');
Route::get('/p/{slug}', [ProfessionalSearchController::class, 'show'])->name('profesionales.short');

// Registro de Psicólogos / Profesionales
Route::get('/registro-profesional', [ProfessionalRegisterController::class, 'create'])->name('registro-profesional');
Route::post('/registro-profesional', [ProfessionalRegisterController::class, 'store'])->name('registro-profesional.store');

// Flujo de Reserva y Reseñas
Route::post('/citas', [AppointmentController::class, 'store'])->name('citas.store');
Route::get('/citas/{id}/confirmada', [AppointmentController::class, 'confirmed'])->name('citas.confirmada');
Route::post('/profesionales/{id}/resenas', [ReviewController::class, 'store'])->name('profesionales.resenas.store');

// Páginas Informativas y Blog
Route::get('/como-funciona', [PageController::class, 'howItWorks'])->name('como-funciona');
Route::get('/para-profesionales', [PageController::class, 'forProfessionals'])->name('para-profesionales');
Route::get('/por-que-existimos', [PageController::class, 'whyWeExist'])->name('por-que-existimos');
Route::get('/ayuda-inmediata', [PageController::class, 'emergencyHelp'])->name('ayuda-inmediata');
Route::get('/privacidad', [PageController::class, 'privacy'])->name('privacidad');
Route::get('/terminos', [PageController::class, 'terms'])->name('terminos');
Route::get('/contacto', [PageController::class, 'contact'])->name('contacto');
Route::get('/blog', [ArticleController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [ArticleController::class, 'show'])->name('blog.show');

// Panel del Paciente (sesión web independiente)
Route::get('/dashboard', function () {
    if (!auth('web')->check()) {
        if (auth('professional')->check()) {
            return redirect()->route('profesional.panel');
        }
        if (auth('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('login');
    }

    $webUser = auth('web')->user();
    if ($webUser->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    if ($webUser->professional) {
        auth('professional')->login($webUser);
        return redirect()->route('profesional.panel');
    }

    return view('dashboard', [
        'panelUser'   => $webUser,
        'activeGuard' => 'web',
    ]);
})->name('dashboard');

// ─── 2. ENLACE INDEPENDIENTE DEL PROFESIONAL (http://127.0.0.1:8000/profesional) ──
Route::get('/profesional', [DashboardController::class, 'professionalPanel'])->name('profesional.panel');
Route::post('/profesional/acceso', [DashboardController::class, 'professionalLogin'])->name('profesional.authenticate');
Route::post('/profesional/salir', [DashboardController::class, 'professionalLogout'])->name('profesional.salir');

// ─── Notificaciones en Tiempo Real (AJAX cada 3.5s para los 3 roles) ─────────
Route::get('/notificaciones/tiempo-real', [RealTimeNotificationController::class, 'poll'])->name('notificaciones.tiempo-real');
Route::post('/notificaciones/{id}/abrir', [RealTimeNotificationController::class, 'openOne'])->name('notificaciones.abrir-una');
Route::post('/notificaciones/leer-tiempo-real', [RealTimeNotificationController::class, 'markRead'])->name('notificaciones.leer-tiempo-real');

// ─── Seguridad de Cuenta (Cambio de correo y contraseña fuerte para los 3 roles) ──
Route::post('/seguridad/correo', [AccountSecurityController::class, 'updateEmail'])->name('seguridad.correo.actualizar');
Route::post('/seguridad/password', [AccountSecurityController::class, 'updatePassword'])->name('seguridad.password.actualizar');

// ─── Acciones operativas de Profesional y Paciente (validadas por RoleAuth) ──
Route::post('/profesional/activar-pro', [SubscriptionController::class, 'upgradeToFeatured'])->name('profesional.activar-pro');
Route::post('/profesional/cancelar-pro', [SubscriptionController::class, 'cancelFeatured'])->name('profesional.cancelar-pro');

Route::post('/dashboard/proximos-dias', [DashboardController::class, 'saveFiveDayAvailability'])->name('dashboard.proximos-dias.guardar');
Route::post('/dashboard/horarios', [DashboardController::class, 'saveSchedule'])->name('dashboard.horarios.guardar');
Route::post('/dashboard/bloquear-fecha', [DashboardController::class, 'blockDate'])->name('dashboard.bloquear-fecha');
Route::delete('/dashboard/desbloquear-fecha/{id}', [DashboardController::class, 'unblockDate'])->name('dashboard.desbloquear-fecha');
Route::post('/dashboard/perfil', [DashboardController::class, 'updateProfile'])->name('dashboard.perfil.guardar');

Route::get('/sesion-virtual/{id}', [VirtualSessionController::class, 'enter'])->name('sesion.virtual.entrar');
Route::post('/sesion-virtual/{id}/heartbeat', [VirtualSessionController::class, 'heartbeat'])->name('sesion.virtual.heartbeat');
Route::post('/sesion-virtual/{id}/finalizar-con-ingreso', [VirtualSessionController::class, 'completeAfterEntry'])->name('sesion.virtual.finalizar-ingreso');
Route::post('/dashboard/citas/{id}/asistencia-presencial', [DashboardController::class, 'confirmPresentialAttendance'])->name('dashboard.citas.asistencia-presencial');

Route::post('/dashboard/citas/{id}/confirmar', [DashboardController::class, 'markConfirmed'])->name('dashboard.citas.confirmar');
Route::post('/dashboard/citas/{id}/completar', [DashboardController::class, 'markCompleted'])->name('dashboard.citas.completar');
Route::post('/dashboard/citas/{id}/cancelar', [DashboardController::class, 'markCancelled'])->name('dashboard.citas.cancelar');
Route::delete('/dashboard/citas/{id}/eliminar-profesional', [DashboardController::class, 'professionalDeleteHistory'])->name('dashboard.citas.eliminar-profesional');
Route::delete('/dashboard/historial-profesional/limpiar-todo', [DashboardController::class, 'professionalClearAllHistory'])->name('dashboard.historial.limpiar-todo-profesional');

Route::post('/dashboard/mis-citas/{id}/cancelar', [DashboardController::class, 'patientCancelAppointment'])->name('dashboard.citas.cancelar-paciente');
Route::delete('/dashboard/historial/{id}/eliminar', [DashboardController::class, 'patientDeleteHistory'])->name('dashboard.historial.eliminar');
Route::delete('/dashboard/historial/limpiar-todo', [DashboardController::class, 'patientClearAllHistory'])->name('dashboard.historial.limpiar-todo');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── 3. ENLACE INDEPENDIENTE DEL ADMINISTRADOR (http://127.0.0.1:8000/admin) ──
Route::get('/admin-portal', fn() => redirect()->route('admin.dashboard'))->name('admin.login');
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/acceso', [AdminController::class, 'login'])->name('admin.authenticate');
Route::post('/admin/salir', [AdminController::class, 'logout'])->name('admin.salir');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/profesionales/{id}/aprobar', [AdminController::class, 'approveProfessional'])->name('profesionales.aprobar');
    Route::post('/profesionales/{id}/rechazar', [AdminController::class, 'rejectProfessional'])->name('profesionales.rechazar');
    Route::post('/pro/{id}/aprobar', [AdminController::class, 'approveProRequest'])->name('pro.aprobar');
    Route::post('/pro/{id}/rechazar', [AdminController::class, 'rejectProRequest'])->name('pro.rechazar');
    Route::post('/profesionales/{id}/toggle-pro', [AdminController::class, 'toggleFeatured'])->name('profesionales.toggle-pro');
    Route::post('/profesionales/{id}/toggle-active', [AdminController::class, 'toggleActive'])->name('profesionales.toggle-active');
    Route::post('/resenas/{id}/toggle', [AdminController::class, 'toggleReviewVisibility'])->name('resenas.toggle');
    Route::post('/notificaciones/leer', [AdminController::class, 'markNotificationsRead'])->name('notificaciones.leer');
});

require __DIR__.'/auth.php';
