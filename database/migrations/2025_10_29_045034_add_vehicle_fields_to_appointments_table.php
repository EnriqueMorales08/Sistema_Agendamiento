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
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('placa')->nullable()->after('client_phone');
            $table->string('marca')->nullable()->after('placa');
            $table->string('modelo')->nullable()->after('marca');
            $table->string('clase_servicio')->nullable()->after('modelo');
            $table->text('servicio_detallado')->nullable()->after('clase_servicio');
            $table->boolean('primera_visita')->default(false)->after('servicio_detallado');
            $table->boolean('mantenimiento_gratuito')->default(false)->after('primera_visita');
            $table->string('kilometraje')->nullable()->after('mantenimiento_gratuito');
            $table->text('observaciones')->nullable()->after('kilometraje');
            $table->string('asesor_preferencia')->nullable()->after('observaciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'placa', 'marca', 'modelo', 'clase_servicio', 'servicio_detallado',
                'primera_visita', 'mantenimiento_gratuito', 'kilometraje', 
                'observaciones', 'asesor_preferencia'
            ]);
        });
    }
};
