<?php

use App\Support\CatalogoConfig;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('filtros', function (Blueprint $table) {
            $table->id();
            $table->string('subcategoria', 100);
            $table->string('grupo', 60);
            $table->string('valor', 100);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->unique(['subcategoria', 'grupo', 'valor']);
        });
        $registros = [];
        foreach (CatalogoConfig::predeterminadas()['filtrosPorSubcategoria'] as $sub => $grupos) {
            foreach ($grupos as $grupo => $valores) {
                foreach ($valores as $valor) {
                    $registros[] = ['subcategoria'=>$sub, 'grupo'=>$grupo, 'valor'=>$valor,
                        'activo'=>true, 'created_at'=>now(), 'updated_at'=>now()];
                }
            }
        }
        foreach (array_chunk($registros, 100) as $lote) DB::table('filtros')->insert($lote);
    }

    public function down(): void
    {
        Schema::dropIfExists('filtros');
    }
};
