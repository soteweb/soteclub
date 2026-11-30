<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Planes de Membresía
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->decimal('monthly_fee', 12, 2);
            $table->text('description')->nullable();
            $table->boolean('includes_pool')->default(true);
            $table->boolean('includes_gym')->default(false);
            $table->integer('max_family_members')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Socios
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->restrictOnDelete();
            $table->string('member_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('dni')->unique();
            $table->date('birth_date')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('status', 30)->default('active'); // active, in_arrears, suspended, inactive
            $table->date('medical_certificate_expires_at')->nullable();
            $table->date('joined_at')->default(now());
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Familiares / Adherentes
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('dni');
            $table->string('relationship', 50); // Conyuge, Hijo/a, Padre/Madre, Otro
            $table->date('birth_date')->nullable();
            $table->date('medical_certificate_expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Cuotas
        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('period', 20); // ej. '2026-11'
            $table->string('description');
            $table->decimal('base_amount', 12, 2);
            $table->decimal('penalty_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->date('due_date_1');
            $table->date('due_date_2');
            $table->string('status', 30)->default('pending'); // pending, paid, partial, overdue
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // 5. Pagos / Recibos
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('fee_id')->nullable()->constrained('fees')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Cobrador
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 50); // cash, transfer, card, qr
            $table->date('payment_date');
            $table->string('reference_code')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Instalaciones
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 40); // free_by_fee, exclusive_rent, slot_rent
            $table->text('description')->nullable();
            $table->integer('capacity')->default(1);
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->boolean('requires_medical_cert')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('image_url')->nullable();
            $table->text('rules')->nullable();
            $table->timestamps();
        });

        // 7. Reservas
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('start_time');
            $table->timestamp('end_time');
            $table->decimal('cost', 12, 2)->default(0);
            $table->decimal('deposit_paid', 12, 2)->default(0);
            $table->string('status', 30)->default('confirmed'); // pending, confirmed, cancelled, completed
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 8. Registro de Accesos / Molinete / Portería
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('family_member_id')->nullable()->constrained('family_members')->nullOnDelete();
            $table->foreignId('facility_id')->nullable()->constrained('facilities')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Portero
            $table->boolean('access_granted')->default(false);
            $table->string('rejection_reason')->nullable();
            $table->timestamp('scanned_at')->useCurrent();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_logs');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('fees');
        Schema::dropIfExists('family_members');
        Schema::dropIfExists('members');
        Schema::dropIfExists('membership_plans');
    }
};
