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
        Schema::create('bulk_payment_water_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulk_payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('water_bill_invoice_id')
                ->nullable()
                ->constrained('water_bill_invoices', 'id')
                ->cascadeOnDelete();

            $table->foreignUlid('payment_id')
                ->nullable()
                ->constrained('water_payments', 'id')
                ->nullOnDelete();


            $table->decimal('amount_applied', 15, 2);

            $table->foreignUuid('applied_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_payment_water_invoices');
    }
};
