<p align="center">
  <img src="public/images/mentesana-logo-icon.png" alt="MenteSana Logo" width="95">
</p>

<h1 align="center">MenteSana — Plataforma Digital de Salud Mental y Bienestar</h1>
<p align="center"><strong>«Tu bienestar, más cerca de ti.»</strong> · Proyecto Final <strong>INF-892</strong> · Potosí, Bolivia</p>

---

## Descripción del Proyecto

**MenteSana** es una plataforma web diseñada para conectar de forma rápida, accesible, segura y confidencial a personas en **Potosí, Bolivia** con psicólogos clínicos, médicos psiquiatras, terapeutas familiares y especialistas en bienestar integral **previamente auditados y verificados**.

El sistema resuelve la desinformación, la falta de transparencia en honorarios y el estigma al buscar apoyo emocional, cumpliendo con los principios de confidencialidad e inviolabilidad de las comunicaciones establecidos en la **Ley N° 164 de Bolivia** (cero almacenamiento de historias clínicas ni grabación de sesiones).

---

## 🎬 Video Oficial de Storytelling

Historia oficial de marca **«El ruido de las 3 a. m.»**, incluida directamente en este repositorio para revisión docente:

* **[▶️ Ver Video de Storytelling en GitHub (`Storytelling Video.mp4`)](Storytelling%20Video.mp4)**
* **[⬇️ Reproducir / Descargar directamente el archivo MP4](https://github.com/lucybeltran/MenteSana/raw/main/Storytelling%20Video.mp4)**

---

## Características Principales Implementadas

1. **Verificación Documental de Especialistas:** Ningún profesional aparece en el buscador público sin la auditoría previa de su **Título Universitario, Matrícula Profesional y Cédula de Identidad** desde el panel del Administrador.
2. **Tarifas Diferenciadas por Especialidad:** Cada profesional define sus honorarios en Bolivianos (`Bs`) y duración según la especialidad que brinda, reflejándose automáticamente en su perfil público y en la reserva.
3. **Agenda de los Próximos 5 Días con Bloqueo Automático:** Visualización de fechas exactas y bloques horarios; en cuanto un paciente registra una cita, **ese día y hora pasan automáticamente a `🔒 Ocupado`**.
4. **Reserva Confidencial y Modo Anónimo:** Flujo guiado en 3 pasos con opción de seudónimo/alias, enlace corto compartible (`/p/{slug}`) y alerta ética preventiva de ayuda en crisis.
5. **Validación Inteligente de Sesiones (Virtuales y Presenciales):**
   * **Sesión Virtual:** El enlace de videollamada segura (Jitsi Meet) queda adjuntado desde la reserva para que paciente y profesional ingresen a la hora acordada. Se marca **Completada automáticamente pasando los 45 minutos** en sala (y si hubo ingreso verificado a la sala pero duró menos tiempo por corte de conexión u otro motivo, permite concluirla dejando registro del ingreso), habilitando calificar con estrellas y comentario.
   * **Sesión Presencial:** Sistema de **doble confirmación (`2/2`)** donde tanto el especialista como el paciente confirman asistencia para marcarla completada.
6. **Modelo de Monetización Ética (*Check Dorado Destacado PRO*):** Gratuidad total para el paciente (`0%` comisiones) y membresía opcional de **Bs 39/mes** para especialistas que cumplan mérito clínico (`Verificado + mínimo 5 sesiones cumplidas + calificación ≥ 4.7★`), con notificación y aprobación del Administrador.
7. **Notificaciones en Tiempo Real y 3 Sesiones Simultáneas:** Arquitectura multi-guard en Laravel que permite abrir **Usuario, Profesional y Administrador al mismo tiempo** en pestañas separadas del navegador, con campana `🔔` en vivo que se actualiza automáticamente y oculta cada notificación apenas es atendida.
8. **Seguridad de Cuenta:** Módulo de actualización protegida de correo y cambio de contraseña con exigencia de alta seguridad (mínimo 8 caracteres, mayúscula, minúscula, número y símbolo especial).

---

## Tecnologías Utilizadas

* **Backend:** PHP 8.2+ · Laravel Framework
* **Frontend:** Blade · Alpine.js · Tailwind CSS · Vite (assets de producción precompilados incluidos en `public/build`)
* **Base de Datos:** SQLite (configuración inmediata lista para pruebas; compatible con MySQL)
* **Seguridad y Roles:** Spatie Laravel Permission + Multi-Guard Authentication (`web`, `professional`, `admin`)
* **Videoconsulta:** Integración cifrada Jitsi Meet sin grabación

---

## Guía Rápida de Instalación y Ejecución (Para Revisión Docente)

Siga estos pasos en una terminal para levantar el proyecto con todos los datos de prueba precargados:

```bash
# 1. Clonar el repositorio e ingresar a la carpeta
git clone https://github.com/lucybeltran/MenteSana.git
cd MenteSana

# 2. Instalar dependencias de PHP
composer install

# 3. Configurar archivo de entorno y base de datos SQLite
cp .env.example .env
php artisan key:generate

# En Windows PowerShell (crear archivo SQLite si no existe):
New-Item -ItemType File -Path database/database.sqlite -Force

# 4. Ejecutar migraciones y cargar todos los datos reales de demostración
php artisan migrate --seed

# 5. Iniciar el servidor local
php artisan serve
```

*(Nota: Los estilos CSS/JS ya se encuentran compilados en `public/build`, por lo que no es obligatorio ejecutar `npm run build` para visualizar el diseño completo).*

---

## Enlaces del Sistema y Credenciales de Prueba

El sistema cuenta con **3 accesos con sesiones independientes** que pueden abrirse simultáneamente en 3 pestañas del mismo navegador para comprobar las notificaciones en tiempo real:

| Portal / Rol | Enlace Local | Correo de Prueba | Contraseña | Qué permite probar |
| :--- | :--- | :--- | :--- | :--- |
| **1. Usuario / Paciente** | `http://127.0.0.1:8000` *(Botón Iniciar sesión)* | `ana.demo@mentesana.test` <br> `mateo.c@gmail.test` | `demo_password_123` <br> `password123` | Buscar psicólogos, reservar con bloqueo automático, entrar a Sala Virtual (con botón *Simular +45 min* o cierre tras ingreso), confirmar asistencia presencial (`2/2`), comentar/calificar y gestionar historial o contraseña segura. |
| **2. Profesional** | `http://127.0.0.1:8000/profesional` | `mf.quispe.demo@mentesana.test` <br> `ce.mamani.demo@mentesana.test` | `demo_password_123` <br> `demo_password_123` | Gestionar citas, editar disponibilidad de los **próximos 5 días con fecha y horas**, subir foto de perfil, editar precios por especialidad, copiar enlace corto (`/p/{slug}`) y solicitar *Check Dorado PRO*. |
| **3. Administrador** | `http://127.0.0.1:8000/admin` | `admin@mentesana.bo` | `admin_secret_2024` | Centro ejecutivo completo: notificaciones en tiempo real, aprobar solicitudes *Destacado PRO*, auditar títulos/matrículas de postulantes, supervisar citas/pacientes y moderar reseñas. |

---

## Autoría Académica

* **Estudiante:** Lucy Zoraida Beltrán Tarqui
* **Materia:** Emprendimientos Digitales (INF-892)
* **Proyecto:** MenteSana · Potosí, Bolivia · 2026
