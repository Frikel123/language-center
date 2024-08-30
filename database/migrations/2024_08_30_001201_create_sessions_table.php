<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSessionsTable extends Migration
{
    public function up()
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->unique();
            $table->unsignedInteger('user_id')->nullable();
            $table->text('payload');
            $table->integer('last_activity');
            $table->ipAddress('ip_address')->nullable(); // Assurez-vous que cette colonne est incluse
            $table->string('user_agent')->nullable(); // Assurez-vous que cette colonne est incluse
        });
    }

    public function down()
    {
        Schema::dropIfExists('sessions');
    }
}

