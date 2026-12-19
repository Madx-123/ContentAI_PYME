<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registro de uso de la IA en `generaciones`: estado, tokens, duración y error.
 * Las instalaciones nuevas ya reciben estas columnas desde contentai_pyme.sql;
 * aquí solo se agregan si faltan en bases instaladas antes.
 */
return new class extends Migration
{
    private const COLUMNS = ['estado', 'tokens_entrada', 'tokens_salida', 'duracion_ms', 'error_mensaje'];

    public function up(): void
    {
        Schema::table('generaciones', function (Blueprint $table): void {
            if (!Schema::hasColumn('generaciones', 'estado')) {
                $table->enum('estado', ['completada', 'error'])->default('completada')->after('respuesta');
            }
            if (!Schema::hasColumn('generaciones', 'tokens_entrada')) {
                $table->unsignedInteger('tokens_entrada')->nullable()->after('estado');
            }
            if (!Schema::hasColumn('generaciones', 'tokens_salida')) {
                $table->unsignedInteger('tokens_salida')->nullable()->after('tokens_entrada');
            }
            if (!Schema::hasColumn('generaciones', 'duracion_ms')) {
                $table->unsignedInteger('duracion_ms')->nullable()->after('tokens_salida');
            }
            if (!Schema::hasColumn('generaciones', 'error_mensaje')) {
                $table->string('error_mensaje', 500)->nullable()->after('duracion_ms');
            }
        });

        if (!Schema::hasIndex('generaciones', 'ix_generaciones_empresa_fecha')) {
            Schema::table('generaciones', function (Blueprint $table): void {
                $table->index(['id_empresa', 'creado_en'], 'ix_generaciones_empresa_fecha');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('generaciones', 'ix_generaciones_empresa_fecha')) {
            Schema::table('generaciones', fn (Blueprint $table) => $table->dropIndex('ix_generaciones_empresa_fecha'));
        }
        $existing = array_values(array_filter(self::COLUMNS, fn ($c) => Schema::hasColumn('generaciones', $c)));
        if ($existing) {
            Schema::table('generaciones', fn (Blueprint $table) => $table->dropColumn($existing));
        }
    }
};
