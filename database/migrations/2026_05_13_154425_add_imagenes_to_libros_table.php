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
    Schema::table('libros', function (Blueprint $table) {
        $table->string('nombre_archivo')->nullable();
        $table->longText('base64')->nullable();
        $table->string('mime')->nullable();
    });
}

public function down()
{
    Schema::table('libros', function (Blueprint $table) {
        $table->dropColumn(['nombre_archivo', 'base64', 'mime']);
    });
}
};
