<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EspecieController;
use App\Http\Controllers\UserController;

// ==================== RUTAS PÚBLICAS ====================

Route::get('/', [EspecieController::class, 'index'])->name('home');
Route::get('/login', function () {
    return view('login');
})->name('login');

// Ruta principal - DEBE usar el controlador que pasa las variables
Route::get('/', [EspecieController::class, 'index'])->name('home');

// Ruta del login (página de inicio de sesión) - SEPARADA
Route::get('/login', function () {
    return view('login');
})->name('login');

// En tu routes/web.php asegúrate de tener:
Route::get('/', function () {
    return view('index'); // Esta es tu página de login
})->name('index');

// En la sección de rutas de la aplicación, agrega:
Route::get('/home', [EspecieController::class, 'index'])->name('home');

Route::get('/especie_detalle/{id}', [EspecieController::class, 'showDetail'])->name('especie_detalle');

// Ruta para ver detalles de especie - USA ESTA
Route::get('/especies/{id}', [EspecieController::class, 'show'])->name('especies.show');

// ==================== RUTAS DE AUTENTICACIÓN ====================

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== RUTAS DE LA APLICACIÓN ====================

Route::get('/formulario-nueva-especie', function () {
    return view('formulario-nueva-especie');
})->name('formulario-nueva-especie');

// ✅ AGREGA ESTA RUTA - ES LA QUE FALTA
Route::get('/especies/{id}/morfologia', [EspecieController::class, 'morfologia'])->name('especies.morfologia');

Route::get('/especies/{id}', [EspecieController::class, 'show'])->name('especies.show');

Route::get('/coleccion', [EspecieController::class, 'index'])->name('coleccion');

// Ruta dinámica para cualquier orden
Route::get('/coleccion/{orden}', [EspecieController::class, 'ordenDinamico'])
    ->where('orden', '[A-Za-z]+')
    ->name('orden.dinamico');

// ==================== RUTAS DE ESPECIES (CONTROLADOR) ====================

// Ya tienes algunas de estas, pero asegúrate de que no haya conflictos
Route::get('/especies/crear', [EspecieController::class, 'create'])->name('especies.create');
Route::post('/especies', [EspecieController::class, 'store'])->name('especies.store');
Route::get('/orden/{orden}', [EspecieController::class, 'showByOrder'])->name('orden.show');

// Si ya tienes esta, puedes mantenerla pero es redundante con la de arriba
// Route::get('/especie/{especie}', [EspecieController::class, 'showDetail'])->name('especie.detalle');

Route::get('/especie/{especie}/morfologia', [EspecieController::class, 'morfologia'])->name('especie.morfologia');
Route::get('/especie/{especie}/metamorfosis', [EspecieController::class, 'metamorfosis'])->name('especie.metamorfosis');
Route::get('/especies', [EspecieController::class, 'index'])->name('especies.index');
Route::get('/form-info/{type}', [EspecieController::class, 'getFormInfo'])->name('form.info');
Route::get('/formulario-unico', [EspecieController::class, 'createUnico'])->name('formulario-unico');
Route::post('/nueva-especie', [EspecieController::class, 'storeHolometabolia']);
Route::post('/formulario-nueva-especie', [EspecieController::class, 'storeHemimetabolia']);
Route::get('/especie/{especie}/edit', [EspecieController::class, 'edit'])->name('especie.edit');
Route::put('/especie/{especie}', [EspecieController::class, 'update'])->name('especie.update');
Route::delete('/especie/{especie}', [EspecieController::class, 'destroy'])->name('especie.destroy');
Route::post('/especies/delete-all', [EspecieController::class, 'deleteAll'])->name('especies.deleteAll');

Route::get('/coleccion/todas-especies', [EspecieController::class, 'todasEspecies'])->name('especies.todas');

// ==================== RUTAS DE ÓRDENES ESPECÍFICAS (opcionales) ====================

Route::get('/hymenoptera', function () {
    $especies = \App\Models\Especie::where('orden', 'Hymenoptera')
        ->with(['imagenesMorfologicas'])
        ->get();
    return view('especies.hymenoptera', compact('especies'));
})->name('hymenoptera');

Route::get('/orthoptera', function () {
    $especies = \App\Models\Especie::where('orden', 'Orthoptera')
        ->with(['imagenesMorfologicas'])
        ->get();
    return view('especies.orthoptera', compact('especies'));
})->name('orthoptera');

Route::get('/lepidoptera', function () {
    $especies = \App\Models\Especie::where('orden', 'Lepidoptera')
        ->with(['imagenesMorfologicas'])
        ->get();
    return view('especies.lepidoptera', compact('especies'));
})->name('lepidoptera');

Route::get('/diptera', function () {
    $especies = \App\Models\Especie::where('orden', 'Diptera')
        ->with(['imagenesMorfologicas'])
        ->get();
    return view('especies.diptera', compact('especies'));
})->name('diptera');

Route::get('/hemiptera', function () {
    $especies = \App\Models\Especie::where('orden', 'Hemiptera')
        ->with(['imagenesMorfologicas'])
        ->get();
    return view('especies.hemiptera', compact('especies'));
})->name('hemiptera');

Route::get('/coleoptera', function () {
    $especies = \App\Models\Especie::where('orden', 'Coleoptera')
        ->with(['imagenesMorfologicas'])
        ->get();
    return view('especies.coleoptera', compact('especies'));
})->name('coleoptera');