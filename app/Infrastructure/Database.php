<?php
declare(strict_types=1);

namespace App\Infrastructure;

use Illuminate\Support\Facades\DB;
use PDO;

final class Database
{
    public static function connection(): PDO
    {
        // Los repositorios conservan las consultas y transacciones del esquema del curso.
        return DB::connection()->getPdo();
    }
}
