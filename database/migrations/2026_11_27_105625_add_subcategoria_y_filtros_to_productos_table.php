<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('productos', function (Blueprint $table) {
        $table->string('subcategoria', 100)->nullable()->after('categoria_id');
        $table->json('filtros')->nullable()->after('presentacion');
    });
}

public function down(): void
{
    Schema::table('productos', function (Blueprint $table) {
        $table->dropColumn(['subcategoria', 'filtros']);
    });
}
};
