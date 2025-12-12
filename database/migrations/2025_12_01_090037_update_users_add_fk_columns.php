<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->integer('course_id')->nullable()->change();
        $table->integer('year_level_id')->nullable()->change();
        $table->integer('department_id')->nullable()->change();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('course')->nullable()->change();
        $table->string('year_level')->nullable()->change();
        $table->string('department')->nullable()->change();
    });
}

};
