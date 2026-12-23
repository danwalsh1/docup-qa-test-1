<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            // An item cannot outlive its location: a location with items cannot be deleted (409).
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->decimal('quantity', 10, 2);
            $table->string('unit', 10);
            $table->date('best_before')->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->index('best_before');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
