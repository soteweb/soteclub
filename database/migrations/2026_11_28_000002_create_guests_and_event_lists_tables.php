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
        // 1. Agregar cupo mensual de invitados a membership_plans si no existe
        if (! Schema::hasColumn('membership_plans', 'guest_free_quota')) {
            Schema::table('membership_plans', function (Blueprint $table) {
                $table->integer('guest_free_quota')->default(2);
            });
        }

        // 2. Pases diarios e invitados de socios
        Schema::create('daily_passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('guest_name');
            $table->string('guest_dni');
            $table->string('guest_phone')->nullable();
            $table->foreignId('facility_id')->nullable()->constrained('facilities')->nullOnDelete();
            $table->date('pass_date');
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->string('payment_method', 30)->default('free_quota'); // free_quota, cash, transfer, card, qr
            $table->string('status', 20)->default('issued'); // issued, used, cancelled
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('scanned_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Listas de invitados para eventos (Salón de fiestas / Quinchos)
        Schema::create('event_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('dni');
            $table->string('phone')->nullable();
            $table->string('status', 20)->default('pending'); // pending, entered, declined
            $table->timestamp('entered_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_guests');
        Schema::dropIfExists('daily_passes');

        if (Schema::hasColumn('membership_plans', 'guest_free_quota')) {
            Schema::table('membership_plans', function (Blueprint $table) {
                $table->dropColumn('guest_free_quota');
            });
        }
    }
};
