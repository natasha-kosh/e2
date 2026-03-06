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
        Schema::table('custom_invoices', function (Blueprint $table) {
            $table->foreignUuid('caretaker_id')
                  ->nullable()
                  ->constrained('users')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_invoices', function (Blueprint $table) {
            $table->dropForeign('properties_caretaker_id_foreign');
            $table->dropColumn('caretaker_id');
        });
    }
};
