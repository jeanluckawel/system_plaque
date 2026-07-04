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
        Schema::create('acces_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plate_scan_id')->constrained()->cascadeOnDelete();
            $table->enum('status', [
                'authorized',
                'denied',
                'unknown',
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acces_logs');
    }
};
