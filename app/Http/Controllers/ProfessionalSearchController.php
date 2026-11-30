<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Professional;
use App\Models\Specialty;
use Illuminate\Http\Request;

class ProfessionalSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Professional::with(['specialties.category', 'city'])
            ->where('verification_status', 'approved')
            ->where('is_active', true);

        // Filtro por categoría general
        if ($request->filled('categoria')) {
            $query->whereHas('specialties.category', function ($q) use ($request) {
                $q->where('slug', $request->categoria);
            });
        }

        // Filtro por especialidad
        if ($request->filled('especialidad')) {
            $query->whereHas('specialties', function ($q) use ($request) {
                $q->where('slug', $request->especialidad);
            });
        }

        // Filtro por modalidad
        if ($request->filled('modalidad') && in_array($request->modalidad, ['presential', 'virtual', 'both'])) {
            if ($request->modalidad === 'presential') {
                $query->whereIn('modality', ['presential', 'both']);
            } elseif ($request->modalidad === 'virtual') {
                $query->whereIn('modality', ['virtual', 'both']);
            }
        }

        // Filtro por rango de precio
        if ($request->filled('precio_max')) {
            $query->where('price_from', '<=', (int) $request->precio_max);
        }

        // Filtro por género
        if ($request->filled('genero') && in_array($request->genero, ['female', 'male'])) {
            $query->where('gender', $request->genero);
        }

        // Filtro de búsqueda por texto / nombre / bio
        if ($request->filled('q')) {
            $searchTerm = '%' . $request->q . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('full_name', 'like', $searchTerm)
                  ->orWhere('bio', 'like', $searchTerm)
                  ->orWhere('approach', 'like', $searchTerm)
                  ->orWhere('university', 'like', $searchTerm)
                  ->orWhere('zone', 'like', $searchTerm);
            });
        }

        // Ordenamiento con prioridad a los Destacados PRO
        match ($request->orden) {
            'precio_asc'  => $query->orderByDesc('is_featured')->orderBy('price_from', 'asc'),
            'precio_desc' => $query->orderByDesc('is_featured')->orderBy('price_from', 'desc'),
            'rating'      => $query->orderByDesc('is_featured')->orderBy('avg_rating', 'desc'),
            default       => $query->orderByDesc('is_featured')->latest(),
        };

        $professionals = $query->paginate(9)->withQueryString();
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $cities = City::where('is_active', true)->get();

        return view('professionals.index', compact('professionals', 'specialties', 'categories', 'cities'));
    }

    public function show(string $slug)
    {
        $query = Professional::with(['specialties', 'city', 'schedules', 'blockedDates', 'reviews.patient'])
            ->where('slug', $slug);

        // Permitir vista previa al propio profesional o al administrador aunque esté en revisión
        $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
        if (!$isAdmin) {
            $query->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->where('verification_status', 'approved')
                        ->where('is_active', true);
                });
                if (auth()->check()) {
                    $q->orWhere('user_id', auth()->id());
                }
            });
        }

        $professional = $query->firstOrFail();

        // Horarios ya ocupados por otros pacientes (para deshabilitarlos en vivo)
        $occupiedSlots = \App\Models\Appointment::where('professional_id', $professional->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('slot_start', '>=', now()->startOfDay())
            ->get()
            ->mapWithKeys(fn($appt) => [$appt->slot_start->format('Y-m-d H:i') => true])
            ->toArray();

        $blockedDatesMap = $professional->blockedDates
            ->where('blocked_date', '>=', now()->startOfDay())
            ->mapWithKeys(fn($bd) => [$bd->blocked_date->format('Y-m-d') => ($bd->reason ?: 'Día no disponible')])
            ->toArray();

        $fiveDaysCalendar = $professional->getUpcomingFiveDaysCalendar(5);

        return view('professionals.show', compact('professional', 'occupiedSlots', 'blockedDatesMap', 'fiveDaysCalendar'));
    }
}
