<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bulk_payments', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('notes'); // pending, partially_applied, fully_applied
            $table->decimal('applied_amount', 15, 2)->default(0)->after('status');
            $table->timestamp('applied_at')->nullable()->after('applied_amount');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulk_payments', function (Blueprint $table) {
            $table->dropColumn(['status', 'applied_amount', 'applied_at']);
        });
    }

};
