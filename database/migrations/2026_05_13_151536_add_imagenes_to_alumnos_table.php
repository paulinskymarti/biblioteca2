<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('alumnos', function (Blueprint $table) {
        $table->string('nombre_archivo')->nullable(); // Para la ruta del storage
        $table->longText('base64')->nullable(); // Para el código base64 
        $table->string('mime')->nullable(); // Para saber si es png, jpg, etc. 
    });
}

public function down()
{
    Schema::table('alumnos', function (Blueprint $table) {
        $table->dropColumn(['nombre_archivo', 'base64', 'mime']);
    });
}
};
