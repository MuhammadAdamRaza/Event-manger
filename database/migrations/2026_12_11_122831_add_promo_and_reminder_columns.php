<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('promo_code_id')->nullable()->after('ticket_type_id')->constrained('promo_codes')->nullOnDelete();
            $table->decimal('discount_amount', 10, 2)->default(0)->after('total_amount');
            $table->string('stripe_session_id')->nullable()->unique()->after('payment_intent_id');
            $table->string('refund_id')->nullable()->after('stripe_session_id');
            $table->timestamp('refunded_at')->nullable()->after('refund_id');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->timestamp('reminder_sent_at')->nullable()->after('ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('promo_code_id');
            $table->dropColumn(['discount_amount', 'stripe_session_id', 'refund_id', 'refunded_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('reminder_sent_at');
        });
    }
};
