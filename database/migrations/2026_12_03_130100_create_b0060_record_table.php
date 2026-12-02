<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0060_record', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->string('bill_to');
            $table->date('issued_on')->nullable();
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('shelf_price', 12, 2)->default(0);
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0060_record');
    }
};
