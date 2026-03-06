<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    // Add service fee column
    public function up(): void
    {
        Schema::table('water_readings', function (Blueprint $table) {
            $table->decimal('service_fee', 10, 2)
                  ->default(0.00)
                  ->after('consumption'); // places it neatly after consumption
        });
    }

    // Reverse the migration
    public function down(): void
    {
        Schema::table('water_readings', function (Blueprint $table) {
            $table->dropColumn('service_fee');
        });
    }
};
