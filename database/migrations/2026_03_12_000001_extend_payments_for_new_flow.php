<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // ── Phone number for M-Pesa STK Push ──────────────────────────────
            if (! Schema::hasColumn('payments', 'phone_number')) {
                $table->string('phone_number', 20)->nullable()->after('mpesa_checkout_request_id');
            }

            // ── Merchant request ID from Daraja ────────────────────────────────
            if (! Schema::hasColumn('payments', 'merchant_request_id')) {
                $table->string('merchant_request_id')->nullable()->after('phone_number');
            }

            // ── Raw Daraja response JSON ───────────────────────────────────────
            if (! Schema::hasColumn('payments', 'mpesa_response')) {
                $table->text('mpesa_response')->nullable()->after('merchant_request_id');
            }

            // ── Timestamp when the payment was confirmed ──────────────────────
            if (! Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('mpesa_response');
            }
        });

        // Expand the status enum to include Pending and Failed
        // (ENUM alteration must be done with raw SQL on MySQL/MariaDB)
        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('Unpaid','Partial','Paid','Pending','Failed') NOT NULL DEFAULT 'Unpaid'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert enum first, then drop columns
        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid'");

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['phone_number', 'merchant_request_id', 'mpesa_response', 'paid_at']);
        });
    }
};
