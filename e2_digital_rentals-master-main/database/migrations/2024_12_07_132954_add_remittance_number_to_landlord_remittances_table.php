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
        Schema::table('landlord_remittances', function (Blueprint $table) {
            $table->unsignedBigInteger('remittance_number')->unique()->nullable()->after('id');
        });
        Schema::table('landlord_remittances', function (Blueprint $table) {
            $table->unsignedBigInteger('remittance_number')->change()->autoIncrement()->from(1)->primary(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landlord_remittances', function (Blueprint $table) {
            $table->dropColumn('remittance_number');
        });
    }
};
