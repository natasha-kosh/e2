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
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->unsignedBigInteger('ticket_id');
            $table->string('subject');
            $table->text('message');
            $table->string('status')->default('open');
            $table->foreignUuid('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignUuid('assigned_to')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignUuid('landlord_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignUlid('property_id')
                ->nullable()
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->foreignUlid('house_id')
                ->nullable()
                ->constrained('houses', 'id')
                ->cascadeOnDelete();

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
        Schema::dropIfExists('support_tickets');
    }
};
