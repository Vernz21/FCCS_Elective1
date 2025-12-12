<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id(); // AUTO ID

            // COMMON FIELDS
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('password')->nullable();

            // STUDENT FIELDS
            $table->string('student_number')->nullable();
            $table->string('course')->nullable();
            $table->string('year_level')->nullable();

            // ADMIN FIELDS
            $table->string('admin_number')->nullable();
            $table->string('department')->nullable();

            // SHARED FIELDS
            $table->string('photo')->nullable();
            $table->string('role')->default('Student'); // Student/Admin

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
