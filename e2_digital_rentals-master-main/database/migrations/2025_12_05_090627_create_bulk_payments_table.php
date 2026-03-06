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
        Schema::create('bulk_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upload_id')->nullable();
            $table->date('payment_date');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method');
            $table->string('house_no');
            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('uploaded_by');
            $table->timestamp('uploaded_at');
            $table->timestamps();

            $table->foreign('uploaded_by')
                ->references('id')
                ->on('users');
            $table->foreign('upload_id')
                ->references('id')
                ->on('bulk_payment_uploads')
                ->onDelete('cascade');

        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_payments');
    }
};
