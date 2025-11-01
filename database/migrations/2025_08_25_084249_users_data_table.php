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
         Schema::create('users_data_table', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('email')->unique();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('dateofbirth')->nullable();
            $table->string('profile_photo_path')->nullable();
            $table->string('phone_number');
            $table->string('hobbies')->nullable();
            $table->string('courses')->nullable();
            $table->string('password')->default(0000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_data_table');
    }
};
