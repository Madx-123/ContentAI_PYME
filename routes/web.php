<?php
declare(strict_types=1);
/** Mapa único de rutas: ruta => método HTTP => [Controlador, acción]. */
use App\Core\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use App\Modules\Admin\AdminController;
use App\Modules\Auth\AuthController;
use App\Modules\Empresa\EmpresaController;
use App\Modules\Equipo\EquipoController;
use App\Modules\Contenido\PostController;
use App\Modules\Catalogo\CatalogoController;
use App\Modules\Campanias\CampaniasController;
use App\Modules\Publicos\PublicosController;
use App\Modules\Marca\MarcaController;
use App\Modules\Generacion\GeneracionController;
use App\Modules\Evaluaciones\EvaluacionesController;

$routes = [
    '/login' => ['POST' => [AuthController::class,'login']],
    '/registro' => ['POST' => [AuthController::class,'registro']],
    '/session' => ['GET' => [AuthController::class,'checkSession']],
    '/logout' => ['POST' => [AuthController::class,'logout']],
    '/setup-perfil' => ['POST' => [AuthController::class,'setupPerfil']],
    '/perfil/avatar' => ['POST' => [AuthController::class,'avatar']],
    '/empresa' => ['GET' => [EmpresaController::class,'obtenerEmpresa'], 'POST' => [EmpresaController::class,'guardarEmpresa']],
    '/empresa/logo' => ['POST' => [EmpresaController::class,'logo']],
    '/equipo' => ['GET' => [EquipoController::class,'listar'], 'POST' => [EquipoController::class,'crear']],
    '/equipo/rol' => ['POST' => [EquipoController::class,'cambiarRol']],
    '/equipo/reenviar' => ['POST' => [EquipoController::class,'reenviar']],
    '/equipo/eliminar' => ['POST' => [EquipoController::class,'eliminar']],
    '/catalogo' => ['GET' => [CatalogoController::class,'listar'], 'POST' => [CatalogoController::class,'guardar']],
    '/catalogo/archivar' => ['POST' => [CatalogoController::class,'archivar']],
    '/publicos' => ['GET' => [PublicosController::class,'listar'], 'POST' => [PublicosController::class,'guardar']],
    '/publicos/archivar' => ['POST' => [PublicosController::class,'archivar']],
    '/campanias' => ['GET' => [CampaniasController::class,'listar'], 'POST' => [CampaniasController::class,'guardar']],
    '/campanias/archivar' => ['POST' => [CampaniasController::class,'archivar']],
    '/marca' => ['GET' => [MarcaController::class,'ver'], 'POST' => [MarcaController::class,'guardar']],
    '/generar' => ['POST' => [GeneracionController::class,'generar']],
    '/generar/configuracion' => ['GET' => [GeneracionController::class,'configuracion']],
    '/media/buscar' => ['POST' => [GeneracionController::class,'buscarMedia']],
    '/media/generar-imagen' => ['POST' => [GeneracionController::class,'generarImagen']],
    '/posts' => ['GET' => [PostController::class,'obtenerPosts'], 'POST' => [PostController::class,'guardarPost']],
    '/posts/imagen' => ['POST' => [PostController::class,'subirImagen']],
    '/posts/editar' => ['POST' => [PostController::class,'editar']],
    '/posts/estado' => ['POST' => [PostController::class,'estado']],
    '/posts/versiones' => ['GET' => [PostController::class,'versiones']],
    '/evaluaciones' => ['GET' => [EvaluacionesController::class,'listar'], 'POST' => [EvaluacionesController::class,'guardar']],
    // Rutas del Rol ADMIN (Negocio 6 Pilares, Facturación estilo Stripe y Configuración IA)
    '/admin/resumen-negocio' => ['GET' => [AdminController::class,'resumenNegocio']],
    '/admin/facturacion' => ['GET' => [AdminController::class,'facturacion']],
    '/admin/facturacion/plan' => ['POST' => [AdminController::class,'cambiarPlan']],
    '/admin/facturacion/pago' => ['POST' => [AdminController::class,'actualizarPago']],
    '/admin/configuracion' => ['GET' => [AdminController::class,'configuracion'], 'POST' => [AdminController::class,'guardarConfiguracion']],
    '/admin/cuenta' => ['POST' => [AdminController::class,'actualizarCuenta']],
    '/admin/seguridad/password' => ['POST' => [AdminController::class,'cambiarPassword']],
];


Route::view('/', 'app');
Route::get('/frontend', fn () => redirect()->to(url('/') . '/'));
Route::get('/vistas/{module}/{template}', function (string $module, string $template) {
    $view = "modules.$module.$template";
    abort_unless(view()->exists($view), 404);

    return view($view);
})->where(['module' => '[a-z]+', 'template' => '[a-z]+']);

Route::prefix('api')->group(function () use ($routes): void {
    Route::get('/csrf-token', fn () => JsonResponse::ok(['token' => csrf_token()]));

    // Límite de intentos para el acceso: 10 por minuto por IP en cada ruta.
    $throttled = ['/login', '/registro', '/setup-perfil'];
    foreach ($routes as $path => $methods) {
        foreach ($methods as $method => $action) {
            $route = Route::match([$method], $path, $action);
            if (in_array($path, $throttled, true)) $route->middleware('throttle:10,1');
        }
    }
});
