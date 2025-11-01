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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('reference');
            $table->decimal('amount', 15, 2);
            $table->dateTime('transaction_date');
            $table->json('metadata')->nullable();
            $table->string('bank_type');
            $table->string('checksum')->unique();
            $table->foreignId('webhook_log_id')->nullable()->constrained('webhook_logs')->nullOnDelete();
            $table->timestamps();

            $table->index(['client_id', 'transaction_date']);
            $table->index(['reference', 'bank_type'])->unique();
            $table->index('checksum');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
