<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // El SQL histórico también se usa para importar el esquema por phpMyAdmin.
        $schema = file_get_contents(database_path('contentai_pyme.sql'));
        if ($schema === false || !preg_match_all('/^CREATE TABLE IF NOT EXISTS\b.*?;\s*$/ms', $schema, $matches)) {
            throw new RuntimeException('No se pudo leer el esquema de ContentAI-PYME.');
        }

        foreach ($matches[0] as $statement) {
            DB::unprepared($statement);
        }

        if (!Schema::hasColumn('usuarios', 'rol_equipo')) {
            Schema::table('usuarios', function ($table): void {
                $table->string('rol_equipo', 40)->default('editor')->after('rol');
            });
        }
    }

    public function down(): void
    {
        throw new LogicException('El esquema base puede contener datos preexistentes. Restaura un respaldo para revertirlo.');
    }
};
