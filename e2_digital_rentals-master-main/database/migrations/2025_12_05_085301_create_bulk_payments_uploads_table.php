<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bulk_payment_uploads', function (Blueprint $table) {
            $table->id();
            $table->uuid('uploaded_by');
            $table->string('original_filename')->nullable();
            $table->integer('total_rows')->default(0);
            $table->string('status')->default('pending'); // pending, completed, deleted, failed etc
            $table->timestamps();

            $table->foreign('uploaded_by')
                ->references('id')
                ->on('users');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_payments_upload');
    }
};
