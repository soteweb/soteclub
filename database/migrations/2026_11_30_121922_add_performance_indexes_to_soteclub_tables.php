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
        Schema::table('members', function (Blueprint $table) {
            $table->index(['status', 'first_name'], 'idx_members_status_name');
            $table->index('joined_at', 'idx_members_joined_at');
        });

        Schema::table('fees', function (Blueprint $table) {
            $table->index(['period', 'status'], 'idx_fees_period_status');
            $table->index('due_date_1', 'idx_fees_due_date_1');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('payment_date', 'idx_payments_payment_date');
            $table->index('created_at', 'idx_payments_created_at');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['start_time', 'end_time'], 'idx_bookings_times');
            $table->index('status', 'idx_bookings_status');
        });

        Schema::table('access_logs', function (Blueprint $table) {
            $table->index(['scanned_at', 'access_granted'], 'idx_access_logs_scanned_granted');
        });

        Schema::table('cash_movements', function (Blueprint $table) {
            $table->index(['movement_date', 'movement_type'], 'idx_cash_movements_date_type');
            $table->index('category', 'idx_cash_movements_category');
        });

        Schema::table('daily_passes', function (Blueprint $table) {
            $table->index(['pass_date', 'status'], 'idx_daily_passes_date_status');
        });

        Schema::table('event_guests', function (Blueprint $table) {
            $table->index(['booking_id', 'status'], 'idx_event_guests_booking_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex('idx_members_status_name');
            $table->dropIndex('idx_members_joined_at');
        });

        Schema::table('fees', function (Blueprint $table) {
            $table->dropIndex('idx_fees_period_status');
            $table->dropIndex('idx_fees_due_date_1');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_payment_date');
            $table->dropIndex('idx_payments_created_at');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('idx_bookings_times');
            $table->dropIndex('idx_bookings_status');
        });

        Schema::table('access_logs', function (Blueprint $table) {
            $table->dropIndex('idx_access_logs_scanned_granted');
        });

        Schema::table('cash_movements', function (Blueprint $table) {
            $table->dropIndex('idx_cash_movements_date_type');
            $table->dropIndex('idx_cash_movements_category');
        });

        Schema::table('daily_passes', function (Blueprint $table) {
            $table->dropIndex('idx_daily_passes_date_status');
        });

        Schema::table('event_guests', function (Blueprint $table) {
            $table->dropIndex('idx_event_guests_booking_status');
        });
    }
};
