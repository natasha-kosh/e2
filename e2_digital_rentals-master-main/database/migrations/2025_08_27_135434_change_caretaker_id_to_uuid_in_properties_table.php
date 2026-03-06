<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (Schema::hasColumn('properties', 'caretaker_id')) {
                // Drop the foreign key first
                $table->dropForeign(['caretaker_id']);
                // Then drop the column
                $table->dropColumn('caretaker_id');
            }
        });

        Schema::table('properties', function (Blueprint $table) {
            // Add the new UUID column with FK
            $table->foreignUuid('caretaker_id')
                  ->nullable()
                  ->constrained('users')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['caretaker_id']);
            $table->dropColumn('caretaker_id');
        });
    }
};
