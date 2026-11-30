<?php

namespace Database\Seeders;

use App\Models\AccessLog;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\FamilyMember;
use App\Models\Fee;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Usuarios con roles
        $admin = User::firstOrCreate(
            ['email' => 'admin@soteclub.com'],
            [
                'name' => 'Administración SoteClub',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+595 981 100 200',
            ]
        );

        $cashier = User::firstOrCreate(
            ['email' => 'caja@soteclub.com'],
            [
                'name' => 'Caja Central y Cobranzas',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'phone' => '+595 981 200 300',
            ]
        );

        $gatekeeper = User::firstOrCreate(
            ['email' => 'porteria@soteclub.com'],
            [
                'name' => 'Recepción y Portería Principal',
                'password' => Hash::make('password'),
                'role' => 'gatekeeper',
                'phone' => '+595 981 300 400',
            ]
        );

        $socioUser = User::firstOrCreate(
            ['email' => 'socio@soteclub.com'],
            [
                'name' => 'Carlos Benítez (Socio)',
                'password' => Hash::make('password'),
                'role' => 'member',
                'phone' => '+595 981 400 500',
            ]
        );

        // 2. Planes de Membresía
        $planIndividual = MembershipPlan::create([
            'name' => 'Socio Individual Pleno',
            'code' => 'IND-PLENO',
            'monthly_fee' => 150000,
            'description' => 'Acceso libre a piscinas, áreas verdes, quinchos comunes y descuentos en alquileres.',
            'includes_pool' => true,
            'includes_gym' => true,
            'max_family_members' => 0,
            'is_active' => true,
        ]);

        $planFamiliar = MembershipPlan::create([
            'name' => 'Plan Familiar Integral',
            'code' => 'FAM-INTEGRAL',
            'monthly_fee' => 280000,
            'description' => 'Membresía titular con hasta 4 integrantes familiares adheridos sin cargo extra.',
            'includes_pool' => true,
            'includes_gym' => true,
            'max_family_members' => 4,
            'is_active' => true,
        ]);

        $planCadete = MembershipPlan::create([
            'name' => 'Socio Cadete / Juvenil',
            'code' => 'CAD-JUV',
            'monthly_fee' => 90000,
            'description' => 'Para menores de 18 años con acceso a escuelas deportivas y natatorio.',
            'includes_pool' => true,
            'includes_gym' => false,
            'max_family_members' => 0,
            'is_active' => true,
        ]);

        $planVitalicio = MembershipPlan::create([
            'name' => 'Socio Vitalicio / Honorario',
            'code' => 'VIT-HON',
            'monthly_fee' => 0,
            'description' => 'Exento de cuota mensual por antigüedad y distinción en el club.',
            'includes_pool' => true,
            'includes_gym' => true,
            'max_family_members' => 2,
            'is_active' => true,
        ]);

        // 3. Socios y Familias
        // Socio 1: Al Día con apto médico vigente
        $member1 = Member::create([
            'user_id' => $socioUser->id,
            'membership_plan_id' => $planFamiliar->id,
            'member_number' => 'SOC-1001',
            'first_name' => 'Carlos',
            'last_name' => 'Benítez',
            'dni' => '3456789',
            'birth_date' => '1988-05-14',
            'gender' => 'Masculino',
            'phone' => '+595 981 400 500',
            'email' => 'socio@soteclub.com',
            'address' => 'Av. San Martín 1420',
            'status' => 'active',
            'medical_certificate_expires_at' => Carbon::now()->addMonths(6),
            'joined_at' => Carbon::now()->subYears(2),
            'notes' => 'Socio fundador del grupo de natación master.',
        ]);

        FamilyMember::create([
            'member_id' => $member1->id,
            'first_name' => 'Andrea',
            'last_name' => 'Sosa',
            'dni' => '3890123',
            'relationship' => 'Cónyuge',
            'birth_date' => '1990-08-22',
            'medical_certificate_expires_at' => Carbon::now()->addMonths(6),
            'is_active' => true,
        ]);

        FamilyMember::create([
            'member_id' => $member1->id,
            'first_name' => 'Mateo',
            'last_name' => 'Benítez Sosa',
            'dni' => '5432109',
            'relationship' => 'Hijo/a',
            'birth_date' => '2016-11-05',
            'medical_certificate_expires_at' => Carbon::now()->addMonths(4),
            'is_active' => true,
        ]);

        // Socio 2: En mora (cuota vencida)
        $member2 = Member::create([
            'membership_plan_id' => $planIndividual->id,
            'member_number' => 'SOC-1002',
            'first_name' => 'María',
            'last_name' => 'González',
            'dni' => '4123456',
            'birth_date' => '1995-03-20',
            'gender' => 'Femenino',
            'phone' => '+595 982 555 666',
            'email' => 'maria.gonzalez@example.com',
            'address' => 'Calle Palma 880',
            'status' => 'in_arrears',
            'medical_certificate_expires_at' => Carbon::now()->addMonths(2),
            'joined_at' => Carbon::now()->subMonths(8),
            'notes' => 'Aviso de vencimiento enviado por WhatsApp.',
        ]);

        // Socio 3: Apto médico vencido
        $member3 = Member::create([
            'membership_plan_id' => $planIndividual->id,
            'member_number' => 'SOC-1003',
            'first_name' => 'Roberto',
            'last_name' => 'Gómez',
            'dni' => '2987654',
            'birth_date' => '1982-10-12',
            'gender' => 'Masculino',
            'phone' => '+595 983 777 888',
            'email' => 'roberto.gomez@example.com',
            'address' => 'Barrio Herrera, Los Laureles 320',
            'status' => 'active',
            'medical_certificate_expires_at' => Carbon::now()->subDays(15), // VENCIDO
            'joined_at' => Carbon::now()->subYears(3),
            'notes' => 'Debe presentar certificado médico actualizado en recepción.',
        ]);

        // Socio 4: Suspendido
        $member4 = Member::create([
            'membership_plan_id' => $planCadete->id,
            'member_number' => 'SOC-1004',
            'first_name' => 'Esteban',
            'last_name' => 'Rolón',
            'dni' => '5678901',
            'birth_date' => '2008-01-18',
            'gender' => 'Masculino',
            'phone' => '+595 984 111 222',
            'email' => 'esteban.rolon@example.com',
            'address' => 'Mariscal López 5500',
            'status' => 'suspended',
            'medical_certificate_expires_at' => Carbon::now()->addMonths(1),
            'joined_at' => Carbon::now()->subMonths(10),
            'notes' => 'Sanción disciplinaria temporal por conducta antideportiva.',
        ]);

        // Socio 5: Al día
        $member5 = Member::create([
            'membership_plan_id' => $planVitalicio->id,
            'member_number' => 'SOC-1005',
            'first_name' => 'Laura',
            'last_name' => 'Giménez',
            'dni' => '1234567',
            'birth_date' => '1960-07-04',
            'gender' => 'Femenino',
            'phone' => '+595 985 999 000',
            'email' => 'laura.gimenez@example.com',
            'address' => 'Villa Morra 102',
            'status' => 'active',
            'medical_certificate_expires_at' => Carbon::now()->addMonths(8),
            'joined_at' => Carbon::now()->subYears(25),
            'notes' => 'Ex presidenta honoraria del club.',
        ]);

        // 4. Cuotas y Pagos
        // Para Socio 1: Cuota pagada
        $fee1 = Fee::create([
            'member_id' => $member1->id,
            'period' => Carbon::now()->format('Y-m'),
            'description' => 'Cuota Social Plan Familiar - Período '.Carbon::now()->format('m/Y'),
            'base_amount' => 280000,
            'penalty_amount' => 0,
            'paid_amount' => 280000,
            'due_date_1' => Carbon::now()->startOfMonth()->addDays(10),
            'due_date_2' => Carbon::now()->startOfMonth()->addDays(20),
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(5),
        ]);

        Payment::create([
            'receipt_number' => 'REC-2026-001',
            'member_id' => $member1->id,
            'fee_id' => $fee1->id,
            'user_id' => $cashier->id,
            'amount' => 280000,
            'payment_method' => 'transfer',
            'payment_date' => Carbon::now()->subDays(5),
            'reference_code' => 'TRF-BANC-884920',
            'notes' => 'Transferencia bancaria SIPAP verificada.',
        ]);

        // Para Socio 2: Cuota vencida con mora
        Fee::create([
            'member_id' => $member2->id,
            'period' => Carbon::now()->format('Y-m'),
            'description' => 'Cuota Social Individual - Período '.Carbon::now()->format('m/Y'),
            'base_amount' => 150000,
            'penalty_amount' => 15000,
            'paid_amount' => 0,
            'due_date_1' => Carbon::now()->subDays(12),
            'due_date_2' => Carbon::now()->subDays(2),
            'status' => 'overdue',
        ]);

        // Para Socio 3: Cuota al día
        $fee3 = Fee::create([
            'member_id' => $member3->id,
            'period' => Carbon::now()->format('Y-m'),
            'description' => 'Cuota Social Individual - Período '.Carbon::now()->format('m/Y'),
            'base_amount' => 150000,
            'penalty_amount' => 0,
            'paid_amount' => 150000,
            'due_date_1' => Carbon::now()->addDays(10),
            'due_date_2' => Carbon::now()->addDays(20),
            'status' => 'paid',
            'paid_at' => Carbon::now()->subDays(2),
        ]);

        Payment::create([
            'receipt_number' => 'REC-2026-002',
            'member_id' => $member3->id,
            'fee_id' => $fee3->id,
            'user_id' => $cashier->id,
            'amount' => 150000,
            'payment_method' => 'cash',
            'payment_date' => Carbon::now()->subDays(2),
            'reference_code' => null,
            'notes' => 'Pago en efectivo en ventanilla.',
        ]);

        // 5. Instalaciones
        $pool = Facility::create([
            'name' => 'Piscina Principal Olímpica',
            'type' => 'free_by_fee',
            'description' => 'Natatorio climatizado de 50 metros. Libre para socios con cuota al día y revisación médica vigente.',
            'capacity' => 80,
            'hourly_rate' => 0,
            'requires_medical_cert' => true,
            'is_active' => true,
            'rules' => 'Uso obligatorio de gorro y ducha previa. Prohibido alimentos en el perímetro.',
        ]);

        $gym = Facility::create([
            'name' => 'Gimnasio y Musculación',
            'type' => 'free_by_fee',
            'description' => 'Sector de máquinas de cardio, peso libre y entrenamiento funcional con instructores en sala.',
            'capacity' => 40,
            'hourly_rate' => 0,
            'requires_medical_cert' => true,
            'is_active' => true,
            'rules' => 'Uso obligatorio de toalla personal y calzado deportivo adecuado.',
        ]);

        $salon = Facility::create([
            'name' => 'Salón de Eventos "Las Acacias"',
            'type' => 'exclusive_rent',
            'description' => 'Salón climatizado para fiestas, cumpleaños y celebraciones privadas con cocina y mobiliario.',
            'capacity' => 200,
            'hourly_rate' => 150000,
            'requires_medical_cert' => false,
            'is_active' => true,
            'rules' => 'Reserva con seña del 50%. Horario límite de música: 04:00 AM. Depósito de garantía reembolsable.',
        ]);

        $quincho = Facility::create([
            'name' => 'Quincho Parrilla Nº 1',
            'type' => 'exclusive_rent',
            'description' => 'Espacio techado con parrilla tradicional, mesadas, vajilla básica y heladera para eventos familiares.',
            'capacity' => 45,
            'hourly_rate' => 80000,
            'requires_medical_cert' => false,
            'is_active' => true,
            'rules' => 'Dejar las instalaciones limpias y ordenadas al concluir el turno.',
        ]);

        $padel1 = Facility::create([
            'name' => 'Cancha de Pádel Panorámica 1',
            'type' => 'slot_rent',
            'description' => 'Cancha de cristal y césped sintético profesional con iluminación LED nocturna.',
            'capacity' => 4,
            'hourly_rate' => 60000,
            'requires_medical_cert' => false,
            'is_active' => true,
            'rules' => 'Turnos de 90 minutos. Cancelaciones con hasta 4 horas de anticipación.',
        ]);

        $padel2 = Facility::create([
            'name' => 'Cancha de Pádel Panorámica 2',
            'type' => 'slot_rent',
            'description' => 'Cancha de cristal reglamentaria para torneos y partidos casuales.',
            'capacity' => 4,
            'hourly_rate' => 60000,
            'requires_medical_cert' => false,
            'is_active' => true,
            'rules' => 'Turnos de 90 minutos.',
        ]);

        $futbol = Facility::create([
            'name' => 'Cancha Sintética de Fútbol 7',
            'type' => 'slot_rent',
            'description' => 'Cancha de fútbol 7 con cerco perimetral, reflectores y vestuarios anexos.',
            'capacity' => 14,
            'hourly_rate' => 120000,
            'requires_medical_cert' => false,
            'is_active' => true,
            'rules' => 'Calzado con tapones de goma obligatorio.',
        ]);

        // 6. Reservas
        Booking::create([
            'facility_id' => $padel1->id,
            'member_id' => $member1->id,
            'user_id' => $socioUser->id,
            'start_time' => Carbon::tomorrow()->setHour(19)->setMinute(0),
            'end_time' => Carbon::tomorrow()->setHour(20)->setMinute(30),
            'cost' => 60000,
            'deposit_paid' => 60000,
            'status' => 'confirmed',
            'notes' => 'Partido nocturno entre socios.',
        ]);

        Booking::create([
            'facility_id' => $salon->id,
            'member_id' => $member1->id,
            'user_id' => $admin->id,
            'start_time' => Carbon::now()->addDays(7)->setHour(20)->setMinute(0),
            'end_time' => Carbon::now()->addDays(8)->setHour(2)->setMinute(0),
            'cost' => 600000,
            'deposit_paid' => 300000,
            'status' => 'confirmed',
            'notes' => 'Cumpleaños infantil familiar. Seña recibida.',
        ]);

        // 7. Auditoría de Accesos en Portería
        AccessLog::create([
            'member_id' => $member1->id,
            'facility_id' => $pool->id,
            'user_id' => $gatekeeper->id,
            'access_granted' => true,
            'rejection_reason' => null,
            'scanned_at' => Carbon::now()->subHours(3),
            'notes' => 'Ingreso con cuota al día y apto médico al día.',
        ]);

        AccessLog::create([
            'member_id' => $member2->id,
            'facility_id' => $pool->id,
            'user_id' => $gatekeeper->id,
            'access_granted' => false,
            'rejection_reason' => 'Socio en mora con cuotas pendientes de pago.',
            'scanned_at' => Carbon::now()->subHours(2),
            'notes' => 'Rebotado en molinete de piscina.',
        ]);

        AccessLog::create([
            'member_id' => $member3->id,
            'facility_id' => $pool->id,
            'user_id' => $gatekeeper->id,
            'access_granted' => false,
            'rejection_reason' => 'Apto médico requerido vencido o no presentado.',
            'scanned_at' => Carbon::now()->subHours(1),
            'notes' => 'Apto médico vencido el '.Carbon::now()->subDays(15)->format('d/m/Y'),
        ]);
    }
}
