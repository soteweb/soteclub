<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CashMovementController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\DailyPassController;
use App\Http\Controllers\EventGuestController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\GatekeeperController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\MembershipPlanController;
use Illuminate\Support\Facades\Route;

// Redirección inicial
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas protegidas para personal y socios del Club
Route::middleware('auth')->group(function () {
    // 1. Dashboard Principal (Redirige a los socios automáticamente a su carnet)
    Route::get('/dashboard', [ClubController::class, 'dashboard'])->name('dashboard');

    // 2. Portal Autoservicio del Socio (Acceso para socios y administradores)
    Route::get('/mi-carnet', [MemberPortalController::class, 'carnet'])->name('socio.carnet');
    Route::get('/mis-cuotas', [MemberPortalController::class, 'cuotas'])->name('socio.cuotas');
    Route::get('/mis-reservas', [MemberPortalController::class, 'reservas'])->name('socio.reservas');
    Route::post('/mis-reservas', [MemberPortalController::class, 'storeReserva'])->name('socio.reservas.store');

    // 3. Rutas exclusivas para Personal y Administración del Club (Staff)
    Route::middleware('staff')->group(function () {
        // Operaciones Diarias: Portería y Molinetes
        Route::get('/porteria', [GatekeeperController::class, 'index'])->name('porteria.index');
        Route::post('/porteria/scan', [GatekeeperController::class, 'scan'])->name('porteria.scan');
        Route::get('/accesos', [GatekeeperController::class, 'history'])->name('accesos.index');

        // Operaciones Diarias: Caja y Cobranzas
        Route::get('/caja', [CashierController::class, 'index'])->name('caja.index');
        Route::post('/caja/pagar', [CashierController::class, 'processPayment'])->name('caja.pay');
        Route::get('/caja/recibo/{payment}', [CashierController::class, 'receipt'])->name('caja.receipt');
        Route::get('/caja/recibo/{payment}/ticket', [CashierController::class, 'ticket'])->name('caja.receipt.ticket');
        Route::get('/caja/movimientos', [CashMovementController::class, 'index'])->name('caja.movements.index');
        Route::post('/caja/movimientos', [CashMovementController::class, 'store'])->name('caja.movements.store');
        Route::get('/caja/movimientos/{cashMovement}/ticket', [CashMovementController::class, 'ticket'])->name('caja.movements.ticket');
        Route::delete('/caja/movimientos/{cashMovement}', [CashMovementController::class, 'destroy'])->name('caja.movements.destroy');

        // Operaciones Diarias: Reservas & Turnos (Administración de canchas/salones)
        Route::get('/reservas', [BookingController::class, 'index'])->name('reservas.index');
        Route::post('/reservas', [BookingController::class, 'store'])->name('reservas.store');
        Route::post('/reservas/{booking}/cancel', [BookingController::class, 'cancel'])->name('reservas.cancel');

        // Listas de Invitados a Eventos de Salón/Quincho
        Route::get('/eventos/{booking}/invitados', [EventGuestController::class, 'index'])->name('eventos.guests.index');
        Route::post('/eventos/{booking}/invitados', [EventGuestController::class, 'store'])->name('eventos.guests.store');
        Route::delete('/eventos/invitados/{eventGuest}', [EventGuestController::class, 'destroy'])->name('eventos.guests.destroy');
        Route::post('/eventos/invitados/{eventGuest}/ingresar', [EventGuestController::class, 'checkIn'])->name('eventos.guests.checkin');

        // Pases Diarios y Control de Invitados
        Route::get('/invitados', [DailyPassController::class, 'index'])->name('invitados.index');
        Route::post('/invitados', [DailyPassController::class, 'store'])->name('invitados.store');
        Route::post('/invitados/{dailyPass}/ingresar', [DailyPassController::class, 'checkIn'])->name('invitados.checkin');

        // Gestión del Club: Padrón de Socios y Grupos Familiares
        Route::get('/socios', [MemberController::class, 'index'])->name('socios.index');
        Route::get('/socios/crear', [MemberController::class, 'create'])->name('socios.create');
        Route::post('/socios', [MemberController::class, 'store'])->name('socios.store');
        Route::get('/socios/{member}', [MemberController::class, 'show'])->name('socios.show');
        Route::get('/socios/{member}/editar', [MemberController::class, 'edit'])->name('socios.edit');
        Route::put('/socios/{member}', [MemberController::class, 'update'])->name('socios.update');
        Route::post('/socios/{member}/familiares', [MemberController::class, 'storeFamilyMember'])->name('socios.family.store');
        Route::delete('/familiares/{familyMember}', [MemberController::class, 'destroyFamilyMember'])->name('socios.family.destroy');
        Route::post('/socios/{member}/apto-medico', [MemberController::class, 'updateMedicalCert'])->name('socios.medical.update');

        // Gestión del Club: Cuotas, Emisión y Moras
        Route::get('/cuotas', [FeeController::class, 'index'])->name('cuotas.index');
        Route::post('/cuotas/generar', [FeeController::class, 'generateMonthlyFees'])->name('cuotas.generate');
        Route::post('/cuotas/aplicar-moras', [FeeController::class, 'applyPenalties'])->name('cuotas.penalties');

        // Gestión del Club: Instalaciones y Catálogo
        Route::get('/instalaciones', [FacilityController::class, 'index'])->name('instalaciones.index');
        Route::post('/instalaciones', [FacilityController::class, 'store'])->name('instalaciones.store');
        Route::put('/instalaciones/{facility}', [FacilityController::class, 'update'])->name('instalaciones.update');

        // Gestión del Club: Planes de Membresía
        Route::get('/planes', [MembershipPlanController::class, 'index'])->name('planes.index');
        Route::post('/planes', [MembershipPlanController::class, 'store'])->name('planes.store');
        Route::put('/planes/{membershipPlan}', [MembershipPlanController::class, 'update'])->name('planes.update');
        Route::patch('/planes/{membershipPlan}/toggle', [MembershipPlanController::class, 'toggleStatus'])->name('planes.toggle');
        Route::delete('/planes/{membershipPlan}', [MembershipPlanController::class, 'destroy'])->name('planes.destroy');
    });
});
