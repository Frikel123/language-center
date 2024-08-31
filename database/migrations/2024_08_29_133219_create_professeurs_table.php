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
        Schema::create('professeurs', function (Blueprint $table) {
            $table->id();
<<<<<<< HEAD
            
=======
>>>>>>> 8802dc7765726fe7f48e44b714f8e9d7959247e5
            $table->string('name');
            $table->string('cin')->unique();
            $table->string('tel'); 
            $table->string('email')->unique();
            $table->string('image')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professeurs');
    }
};
