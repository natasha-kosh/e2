<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('water_bill_invoices')
            ->where('status', \App\Enums\PaymentStatusEnum::PAID)
            ->update([
                'paid_amount' => DB::raw('amount'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: reset to 0 if rolled back
        DB::table('water_bill_invoices')->update(['paid_amount' => 0]);
    }

};
