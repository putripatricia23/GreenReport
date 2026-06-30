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
        Schema::create('waste_reports', function (Blueprint $table) {
            $table->id();

             // pembuat laporan
            $table->foreignId('user_id')
              ->constrained('users')
              ->cascadeOnDelete();

             // petugas yang ditugaskan oleh admin
            $table->foreignId('assigned_staff_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

            // isi form dari pelapor
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('photo')->nullable();

            // status laporan
            $table->enum('status', ['diterima', 'diproses', 'selesai'])
              ->default('diterima');
              
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_reports');
    }
};
