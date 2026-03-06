<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->decimal('amount', 16, 2);
            $table->date('incurred_on');
            $table->string('description')->nullable();
            $table->string('receipt')->nullable();
            $table->foreignUlid('expense_type_id')
                ->nullable()
                ->constrained('expense_types', 'id')
                ->nullOnDelete();

            $table->foreignUuid('landlord_id')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();
            $table->foreignUlid('property_id')
                ->nullable()
                ->constrained('properties', 'id')
                ->cascadeOnDelete();
            $table->foreignUlid('house_id')
                ->nullable()
                ->constrained('houses', 'id')
                ->cascadeOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('expenses');
    }
};
