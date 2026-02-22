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
    Schema::create('movie', function (Blueprint $table) {
        $table->id();
        $table->string('mov_name_th', 200);
        $table->integer('mov_year');

        $table->decimal('mov_budget', 12, 2);
        $table->decimal('mov_income', 12, 2);

        $table->foreignId('mov_dtc_id')
              ->constrained('distributor')
              ->cascadeOnDelete();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie');
    }
};
