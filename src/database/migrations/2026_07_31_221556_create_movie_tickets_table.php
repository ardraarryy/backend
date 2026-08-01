public function up(): void
{
    Schema::create('movie_tickets', function (Blueprint $table) {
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
        Schema::create('movie_tickets', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->string('slug')->unique();

            $table->string('poster');

            $table->text('synopsis')->nullable();

            $table->string('genre');

            $table->integer('duration');

            $table->decimal('rating', 2, 1)->default(0);

            $table->string('age_rating')->default('SU');

            $table->decimal('price', 10, 0);

            $table->boolean('is_showing')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_tickets');
    }
};