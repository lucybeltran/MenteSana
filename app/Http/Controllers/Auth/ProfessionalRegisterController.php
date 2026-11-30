<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Professional;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfessionalRegisterController extends Controller
{
    public function create()
    {
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        $cities = City::where('is_active', true)->get();

        return view('auth.register-professional', compact('specialties', 'cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
            'phone'            => ['required', 'string', 'max:20'],
            'license_number'   => ['required', 'string', 'max:100'], // Ej. CDP-PTS 0482
            'university'       => ['required', 'string', 'max:255'], // Ej. UATF
            'years_experience' => ['required', 'integer', 'min:0', 'max:50'],
            'price_from'       => ['required', 'integer', 'min:30', 'max:1000'],
            'modality'         => ['required', 'in:presential,virtual,both'],
            'zone'             => ['nullable', 'string', 'max:255'],
            'bio'              => ['required', 'string', 'min:30'],
            'approach'         => ['nullable', 'string'],
            'specialties'      => ['required', 'array', 'min:1'],
            'specialties.*'    => ['exists:specialties,id'],
            'document_title'   => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // Título
            'document_id'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // CI
        ]);

        DB::transaction(function () use ($request) {
            $potosiCityId = City::where('name', 'Potosí')->value('id') ?? 1;

            // 1. Crear Usuario
            $user = User::create([
                'name'              => $request->name,
                'email'             => $request->email,
                'password'          => Hash::make($request->password),
                'email_verified_at' => now(),
                'phone'             => $request->phone,
                'city_id'           => $potosiCityId,
            ]);

            $user->assignRole('professional');

            // 2. Crear Perfil Profesional
            $slug = Str::slug($request->name);
            if (Professional::where('slug', $slug)->exists()) {
                $slug .= '-' . Str::lower(Str::random(4));
            }

            $professional = Professional::create([
                'user_id'              => $user->id,
                'slug'                 => $slug,
                'full_name'            => $request->name,
                'bio'                  => $request->bio,
                'approach'             => $request->approach,
                'years_experience'     => $request->years_experience,
                'license_number'       => $request->license_number,
                'university'           => $request->university,
                'price_from'           => $request->price_from,
                'price_to'             => $request->price_from + 30,
                'currency'             => 'BOB',
                'modality'             => $request->modality,
                'city_id'              => $potosiCityId,
                'zone'                 => $request->zone ?? 'Potosí Centro',
                'languages'            => ['Español'],
                'verification_status'  => 'pending_review',
                'national_id_verified' => false,
                'diploma_verified'     => false,
                'registry_verified'    => false,
                'is_active'            => true,
            ]);

            // 3. Vincular Especialidades
            $professional->specialties()->sync($request->specialties);

            // 4. Guardar documentos de verificación
            if ($request->hasFile('document_title')) {
                $pathTitle = $request->file('document_title')->store('verification_docs', 'public');
                DB::table('professional_documents')->insert([
                    'professional_id' => $professional->id,
                    'doc_type'        => 'title',
                    'file_path'       => $pathTitle,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            if ($request->hasFile('document_id')) {
                $pathId = $request->file('document_id')->store('verification_docs', 'public');
                DB::table('professional_documents')->insert([
                    'professional_id' => $professional->id,
                    'doc_type'        => 'national_id',
                    'file_path'       => $pathId,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            // Iniciar sesión
            auth()->login($user);
        });

        return redirect()->route('dashboard')
            ->with('success', '¡Registro exitoso! Tu perfil ha sido creado con matrícula y documentación enviada. El equipo de auditoría validará tus datos para otorgarte el sello de Verificado.');
    }
}
