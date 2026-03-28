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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
           $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
           $table->unsignedBigInteger('company_id')->nullable();
           $table->string('description');
           $table->integer('qty');
           $table->string('units');
           $table->decimal('unit_price', 10, 2);
           $table->decimal('total', 10, 2);

           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
