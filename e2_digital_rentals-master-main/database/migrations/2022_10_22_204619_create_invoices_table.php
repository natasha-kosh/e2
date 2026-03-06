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
        Schema::create('invoices', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->decimal('amount', 16, 2)->nullable();
            $table->decimal('bills_amount', 16, 2)->nullable();
            $table->decimal('paid_amount', 16, 2)->default(0);
            $table->foreignUuid('tenant_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignUlid('property_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUlid('house_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUuid('landlord_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('invoice_date')->nullable()->index();

            $table->foreignUuid('lease_id')
                ->nullable()
                ->constrained('leases', 'id')
                ->cascadeOnDelete();

            $table->string('status')
                ->index()
                ->default(\App\Enums\PaymentStatusEnum::PENDING->value);
            $table->json('bills')->nullable();
            $table->string('lease_reference')->nullable();
            $table->text('invoice_notes')->nullable();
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
        Schema::dropIfExists('invoices');
    }
};
