<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            if (!Schema::hasColumn('personas', 'password')) {
                $table->string('password', 255)->nullable();
            }

            if (!Schema::hasColumn('personas', 'rol')) {
                $table->string('rol', 20)->nullable();
            }
        });

        // En el SQL recibido, los identificadores principales no estaban configurados como AUTO_INCREMENT.
        $ids = [
            'categoria' => 'id_categoria', 'clasificacion' => 'id_clasificacion',
            'color' => 'id_color', 'disponibilidadarbitro' => 'id_disponibilidad',
            'entrenamiento' => 'id_entrenamiento', 'equipo' => 'id_equipo',
            'horarioadministrador' => 'id_horario', 'inscripcion' => 'id_inscripcion',
            'localidad' => 'id_localidad', 'metodopago' => 'id_metodo',
            'pago' => 'id_pago', 'partido' => 'id_partido', 'personas' => 'id_persona',
            'posicion' => 'id_posicion', 'telefono' => 'id_telefono', 'torneo' => 'id_torneo',
        ];

        foreach ($ids as $table => $column) {
            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` INT(11) NOT NULL AUTO_INCREMENT");
        }
    }

    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            if (Schema::hasColumn('personas', 'password')) {
                $table->dropColumn('password');
            }

            if (Schema::hasColumn('personas', 'rol')) {
                $table->dropColumn('rol');
            }
        });
    }
};
