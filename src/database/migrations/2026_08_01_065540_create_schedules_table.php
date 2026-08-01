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
        Schema::create('schedules', function (Blueprint $table) {

            $table->id();

            // Relasi ke film
            $table->foreignId('movie_ticket_id')
                ->constrained()
                ->cascadeOnDelete();

            // Relasi ke bioskop
            $table->foreignId('cinema_id')
                ->constrained()
                ->cascadeOnDelete();

            // Tanggal tayang
            $table->date('show_date');

            // Jam tayang
            $table->time('show_time');

            // Studio
            $table->unsignedTinyInteger('studio')->default(1);

            // Jumlah kursi
            $table->unsignedSmallInteger('capacity')->default(100);

            // Status jadwal
            $table->boolean('is_active')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};