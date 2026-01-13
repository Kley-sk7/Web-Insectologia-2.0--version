<?php

namespace App\Http\Controllers;

use App\Models\Especie;
use App\Models\ImagenMorfologica;
use App\Models\CicloVida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EspecieController extends Controller
{

    // Mostrar listado de especies
public function index()
{
    // Obtener TODOS los órdenes únicos de la base de datos
    $ordenes = Especie::select('orden')
        ->distinct()
        ->whereNotNull('orden')
        ->where('orden', '!=', '')
        ->orderBy('orden')
        ->get()
        ->pluck('orden');
    
    // Contar especies por cada orden existente
    $estadisticas = [];
    $imagenesOrdenes = [];
    $ejemplosOrdenes = [];
    
    // Configuración de imágenes y ejemplos por defecto para órdenes comunes
    $ordenesPredefinidos = [
        'Orthoptera' => [
            'imagen' => 'image/langosta.jpg',
            'ejemplos' => 'Saltamontes, grillo y cucarachas'
        ],
        'Hemiptera' => [
            'imagen' => 'image/heteropetra.jpg',
            'ejemplos' => 'Chinches'
        ],
        'Hymenoptera' => [
            'imagen' => 'image/avispa.png',
            'ejemplos' => 'Abejas, avispas y hormigas'
        ],
        'Coleoptera' => [
            'imagen' => 'image/coleoptera.jpg',
            'ejemplos' => 'Escarabajos'
        ],
        'Lepidoptera' => [
            'imagen' => 'image/lepidoctera.jpg',
            'ejemplos' => 'Mariposas y polillas'
        ],
        'Diptera' => [
            'imagen' => 'image/diptera.jpg',
            'ejemplos' => 'Moscas y mosquitos'
        ],
    ];
    
    // Para cada orden en la base de datos, preparar datos
    foreach ($ordenes as $orden) {
        // Contar especies
        $estadisticas[$orden] = Especie::where('orden', $orden)->count();
        
        // Asignar imagen y ejemplos
        if (isset($ordenesPredefinidos[$orden])) {
            $imagenesOrdenes[$orden] = $ordenesPredefinidos[$orden]['imagen'];
            $ejemplosOrdenes[$orden] = $ordenesPredefinidos[$orden]['ejemplos'];
        } else {
            // Para órdenes personalizados, obtener la primera imagen de alguna especie
            $especieEjemplo = Especie::with(['imagenesMorfologicas'])
                ->where('orden', $orden)
                ->first();
            
            if ($especieEjemplo && $especieEjemplo->imagenesMorfologicas->count() > 0) {
                $imagenPrincipal = $especieEjemplo->imagenesMorfologicas
                    ->where('tipo_imagen', 'completa')
                    ->first();
                
                if ($imagenPrincipal) {
                    $imagenesOrdenes[$orden] = 'storage/' . $imagenPrincipal->ruta_imagen;
                } else {
                    $imagenesOrdenes[$orden] = 'image/default-insect.jpg'; // Imagen por defecto
                }
            } else {
                $imagenesOrdenes[$orden] = 'image/default-insect.jpg';
            }
            
            // Para ejemplos, mostrar los primeros 2 nombres comunes
            $nombresComunes = Especie::where('orden', $orden)
                ->whereNotNull('nombre_comun')
                ->where('nombre_comun', '!=', '')
                ->limit(2)
                ->pluck('nombre_comun')
                ->toArray();
            
            $ejemplosOrdenes[$orden] = !empty($nombresComunes) 
                ? implode(', ', $nombresComunes)
                : 'Especies diversas';
        }
    }
    
    return view('coleccion', compact(
        'ordenes', 
        'estadisticas', 
        'imagenesOrdenes',
        'ejemplosOrdenes'
    ));
}

// Añade este método para manejar órdenes dinámicos
public function ordenDinamico($orden)
{
    // Decodificar el nombre del orden
    $orden = urldecode($orden);
    
    // Obtener todas las especies del orden
    $especies = Especie::with(['imagenesMorfologicas', 'ciclosVida'])
        ->where('orden', $orden)
        ->orderBy('nombre_cientifico')
        ->get();
    
    if ($especies->isEmpty()) {
        return view('coleccion.orden_vacio', compact('orden'));
    }
    
    // Obtener todos los órdenes para el sidebar
    $todosOrdenes = Especie::select('orden')
        ->distinct()
        ->whereNotNull('orden')
        ->where('orden', '!=', '')
        ->orderBy('orden')
        ->pluck('orden');
    
    // Calcular estadísticas
    $totalEspecies = $especies->count();
    $familias = $especies->pluck('familia')->filter()->unique()->values();
    $familiasCount = $familias->count();
    $generosCount = $especies->pluck('genero')->filter()->unique()->count();
    
    // Contar especies con imágenes
    $especiesConImagenes = $especies->filter(function($especie) {
        return $especie->imagenesMorfologicas->count() > 0;
    })->count();
    
    // Obtener familia principal (la más común)
    $familiaPrincipal = $especies->pluck('familia')->filter()
        ->countBy()
        ->sortDesc()
        ->keys()
        ->first();
    
    // Descripciones por defecto
    $descripciones = [
        'Orthoptera' => 'Los ortópteros incluyen saltamontes, grillos y cucarachas. Se caracterizan por sus patas traseras adaptadas para saltar y su aparato bucal masticador.',
        'Hemiptera' => 'Los hemípteros son conocidos como "chinches" y tienen un aparato bucal en forma de pico para succionar líquidos. Incluyen pulgones, cigarras y chinches de cama.',
        'Hymenoptera' => 'Los himenópteros incluyen abejas, avispas y hormigas. Muchas especies son sociales y tienen un importante papel como polinizadores.',
        'Coleoptera' => 'Los coleópteros (escarabajos) son el orden más diverso de insectos. Se caracterizan por sus alas anteriores endurecidas (élitros) que protegen las alas posteriores.',
        'Lepidoptera' => 'Los lepidópteros incluyen mariposas y polillas. Se caracterizan por sus alas cubiertas de escamas y su aparato bucal en forma de espiritrompa para succionar néctar.',
        'Diptera' => 'Los dípteros incluyen moscas y mosquitos. Tienen solo un par de alas funcionales, con el segundo par reducido a balancines (halterios) para la estabilización del vuelo.',
    ];
    
    $descripcion = $descripciones[$orden] ?? 
                   "El orden {$orden} incluye diversas especies de insectos con características morfológicas y biológicas únicas que se adaptan a diferentes hábitats.";
    
    // Estadísticas para el sidebar
    $estadisticas = [];
    foreach ($todosOrdenes as $ordenItem) {
        $estadisticas[$ordenItem] = Especie::where('orden', $ordenItem)->count();
    }
    
    return view('orden', compact(
        'especies',
        'orden',
        'descripcion',
        'todosOrdenes',
        'estadisticas',
        'totalEspecies',
        'familias',
        'familiasCount',
        'generosCount',
        'especiesConImagenes',
        'familiaPrincipal'
    ));
}

// Método para vista vacía
public function ordenVacio($orden)
{
    return view('coleccion.orden_vacio', compact('orden'));
}

public function debugImagenes(Request $request)
{
    \Log::info('=== DEBUG DE IMÁGENES ===');
    
    // 1. Verificar qué imágenes llegan
    $archivos = [];
    foreach ($request->allFiles() as $campo => $archivo) {
        $archivos[$campo] = [
            'nombre' => $archivo->getClientOriginalName(),
            'tamaño' => $archivo->getSize(),
            'mime' => $archivo->getMimeType(),
            'extension' => $archivo->getClientOriginalExtension()
        ];
    }
    
    \Log::info('Archivos recibidos:', $archivos);
    
    // 2. Verificar configuración de storage
    $storagePath = storage_path('app/public');
    $publicPath = public_path('storage');
    
    \Log::info('Storage path: ' . $storagePath);
    \Log::info('Public path: ' . $publicPath);
    \Log::info('Link exists: ' . (is_link($publicPath) ? 'SÍ' : 'NO'));
    
    return response()->json([
        'archivos_recibidos' => $archivos,
        'storage_config' => [
            'disk' => config('filesystems.default'),
            'public_disk' => config('filesystems.disks.public')
        ]
    ]);
}


    public function store(Request $request)
    {
        \Log::info('=== INICIANDO STORE ===');

        // 1. DEBUG MEJORADO para partes_dinamicas
        \Log::info('=== DEBUG PARTES DINÁMICAS DETALLADO ===');

        // Verificar si viene como JSON string
        if ($request->has('partes_dinamicas_json')) {
            \Log::info('Partes dinámicas como JSON: ' . $request->partes_dinamicas_json);
            $partesFromJson = json_decode($request->partes_dinamicas_json, true);
            \Log::info('JSON decodificado:', $partesFromJson ?? []);
        }

        // Verificar si viene como array POST
        $allInputs = $request->all();
        \Log::info('Todos los inputs del POST:');
        foreach ($allInputs as $key => $value) {
            if (strpos($key, 'partes_dinamicas') !== false) {
                \Log::info(" - {$key}: " . (is_array($value) ? json_encode($value) : $value));
            }
        }

        // 2. Validación mejorada
        $validator = \Validator::make($request->all(), [
            'nombre_comun' => 'required|string|max:255',
            'nombre_cientifico' => 'required|string|max:255',
            'orden' => 'required|string|max:100',
            'familia' => 'required|string|max:100',
            'genero' => 'required|string|max:100',
            'especie' => 'required|string|max:100',
            // Validar partes_dinamicas si viene como JSON
            'partes_dinamicas_json' => 'nullable|json',
            // VALIDACIÓN DE IMÁGENES
        'imagen_completa' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        'imagen_cabeza' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        'imagen_torax' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        'imagen_abdomen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        'imagen_patas' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        
        // Imágenes de etapas (ciclos de vida)
        'imagenes_etapas.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            \Log::error('Errores de validación:', $validator->errors()->toArray());
            return back()->withErrors($validator)->withInput();
        }

        try {
            // 3. PROCESAR PARTES DINÁMICAS - MÉTODO CORREGIDO
            $partesDinamicasArray = [];

            // Método 1: Si viene como JSON string
            if ($request->filled('partes_dinamicas_json')) {
                \Log::info('Procesando partes dinámicas como JSON...');
                $partesFromJson = json_decode($request->partes_dinamicas_json, true);

                if (is_array($partesFromJson)) {
                    foreach ($partesFromJson as $index => $parte) {
                        $imagenPath = null;

                        // Procesar imagen de la parte dinámica
                        if ($request->hasFile("partes_dinamicas.{$index}.imagen")) {
                            $imagen = $request->file("partes_dinamicas.{$index}.imagen");
                            if ($imagen->isValid()) {
                                $nombreArchivo = time() . '_' . ($parte['id_unico'] ?? 'parte_' . $index) . '.' . $imagen->getClientOriginalExtension();
                                $imagenPath = $imagen->storeAs('partes-dinamicas', $nombreArchivo, 'public');
                                \Log::info("Imagen parte dinámica guardada: " . $imagenPath);
                            }
                        }

                        $partesDinamicasArray[] = [
                            'id_unico' => $parte['id_unico'] ?? 'parte_' . time() . '_' . $index,
                            'tipo' => $parte['tipo'] ?? 'otros',
                            'nombre' => $parte['nombre'] ?? 'Parte adicional ' . ($index + 1),
                            'imagen' => $imagenPath ?? ($parte['imagen'] ?? null),
                            'descripcion' => $parte['descripcion'] ?? 'Sin descripción'
                        ];
                    }
                }
            }
            // Método 2: Si viene como array POST tradicional
            elseif ($request->has('partes_dinamicas') && is_array($request->partes_dinamicas)) {
                \Log::info('Procesando partes dinámicas como array POST...');
                \Log::info('Estructura recibida:', $request->partes_dinamicas);

                foreach ($request->partes_dinamicas as $index => $parte) {
                    if (is_array($parte) && isset($parte['tipo'])) {
                        $imagenPath = null;

                        // Procesar imagen si existe
                        if (isset($parte['imagen']) && $parte['imagen'] instanceof \Illuminate\Http\UploadedFile) {
                            $imagen = $parte['imagen'];
                            if ($imagen->isValid()) {
                                $nombreArchivo = time() . '_' . ($parte['id_unico'] ?? 'parte_' . $index) . '.' . $imagen->getClientOriginalExtension();
                                $imagenPath = $imagen->storeAs('partes-dinamicas', $nombreArchivo, 'public');
                                \Log::info("Imagen parte dinámica guardada: " . $imagenPath);
                            }
                        }

                        $partesDinamicasArray[] = [
                            'id_unico' => $parte['id_unico'] ?? 'parte_' . time() . '_' . $index,
                            'tipo' => $parte['tipo'] ?? 'otros',
                            'nombre' => $parte['nombre'] ?? 'Parte adicional ' . ($index + 1),
                            'imagen' => $imagenPath ?? ($parte['imagen'] ?? null),
                            'descripcion' => $parte['descripcion'] ?? 'Sin descripción'
                        ];
                    }
                }
            }

            \Log::info('Partes dinámicas procesadas:', $partesDinamicasArray);

            // 4. Crear especie
            $especieData = [
                'nombre_comun' => $request->nombre_comun,
                'nombre_cientifico' => $request->nombre_cientifico,
                'detalle_general' => $request->detalle_general ?? 'Sin descripción',
                'orden' => $request->orden,
                'familia' => $request->familia,
                'genero' => $request->genero,
                'especie' => $request->especie,
                'tipo_metamorfosis' => $request->tipo_metamorfosis ?? 'Desconocido',
                'descripcion_completa' => $request->descripcion_completa ?? 'Sin descripción',
                'descripcion_cabeza' => $request->descripcion_cabeza ?? 'Sin descripción',
                'descripcion_torax' => $request->descripcion_torax ?? 'Sin descripción',
                'descripcion_abdomen' => $request->descripcion_abdomen ?? 'Sin descripción',
                'descripcion_patas' => $request->descripcion_patas ?? 'Sin descripción',
                'descripcion' => $request->descripcion ?? 'Sin descripción',
                'habitat' => $request->habitat ?? 'No especificado',
                'distribucion_geografica' => $request->distribucion_geografica ?? 'No especificada',
                'estado_conservacion' => $request->estado_conservacion ?? 'No evaluado',
                'dominio' => 'Eukarya',
                'reino' => 'Animalia',
                'filo' => 'Arthropoda',
                'clase' => 'Insecta',
            ];

            // Solo agregar partes_dinamicas si hay datos
            if (!empty($partesDinamicasArray)) {
                $especieData['partes_dinamicas'] = json_encode($partesDinamicasArray);
                \Log::info('JSON partes_dinamicas a guardar:', $partesDinamicasArray);
            }

            \Log::info('Creando especie con datos:', $especieData);

            $especie = Especie::create($especieData);

            \Log::info('Especie creada con ID: ' . $especie->id);

            // 5. Verificar qué se guardó realmente
            $especieGuardada = Especie::find($especie->id);
            \Log::info('Especie recuperada de BD:');
            \Log::info(' - Partes dinámicas en BD: ' . json_encode($especieGuardada->partes_dinamicas ?? 'NULL'));

            if ($especieGuardada->partes_dinamicas) {
                $partesBD = is_string($especieGuardada->partes_dinamicas) ?
                    json_decode($especieGuardada->partes_dinamicas, true) :
                    $especieGuardada->partes_dinamicas;
                \Log::info(' - Partes decodificadas:', $partesBD ?? []);
            }

            // 6. Continuar con el resto del proceso
            $this->guardarImagenesMorfologicas($especie, $request);
            $this->guardarCiclosVida($especie, $request);

            \Log::info('=== REGISTRO COMPLETADO EXITOSAMENTE ===');

            return redirect()->route('coleccion')
                ->with('success', 'Especie registrada exitosamente!');
        } catch (\Exception $e) {
            \Log::error('ERROR CRÍTICO: ' . $e->getMessage());
            \Log::error('TRACE: ' . $e->getTraceAsString());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    private function guardarImagenesMorfologicas($especie, $request)
    {
        $tiposImagenes = [
            'completa' => 'imagen_completa',
            'cabeza' => 'imagen_cabeza',
            'torax' => 'imagen_torax',
            'abdomen' => 'imagen_abdomen',
            'patas' => 'imagen_patas',
            'alas' => 'imagen_alas'
        ];

        foreach ($tiposImagenes as $tipo => $campo) {
            if ($request->hasFile($campo)) {
                $imagen = $request->file($campo);

                // Generar nombre único
                $nombreArchivo = time() . '_' . $tipo . '_' . $imagen->getClientOriginalName();

                // Guardar en storage - CORRECTO
                $ruta = $imagen->storeAs('imagenes_morfologicas', $nombreArchivo, 'public');

                // Crear registro en BD
                $especie->imagenesMorfologicas()->create([
                    'tipo_imagen' => $tipo,
                    'ruta_imagen' => $ruta,
                    'descripcion' => $request->input('descripcion_' . $tipo) ?? 'Imagen de ' . $tipo
                ]);

                \Log::info("Imagen {$tipo} guardada: " . $ruta);
            }
        }
    }
    private function guardarCiclosVida($especie, $request)
    {
        \Log::info('=== INICIANDO guardarCiclosVida ===');

        if (!$request->has('etapas') || empty($request->etapas)) {
            \Log::warning('No se recibieron etapas en el request');
            return;
        }

        $ciclosGuardados = 0;
        $errores = 0;

        foreach ($request->etapas as $index => $etapa) {
            if (!empty($etapa)) {
                \Log::info("Procesando etapa {$index}: {$etapa}");

                // ✅ CORRECCIÓN: Añadir el campo 'descripcion'
                $cicloData = [
                    'etapa' => $etapa,
                    'descripcion' => $request->descripciones[$index] ?? 'Sin descripción', // ✅ ESTA LÍNEA
                    'alimentacion' => $request->alimentaciones[$index] ?? 'No especificado',
                    'habitat' => $request->habitats[$index] ?? 'No especificado',
                ];

                // Métodos de control
                if (isset($request->metodos_control[$index]) && is_array($request->metodos_control[$index])) {
                    $cicloData['metodos_control'] = json_encode($request->metodos_control[$index]);
                }

                // Detalle de control
                if (isset($request->detalles_control[$index]) && !empty($request->detalles_control[$index])) {
                    $cicloData['detalle_control'] = $request->detalles_control[$index];
                }

                // Imagen de la etapa
                if ($request->hasFile("imagenes_etapas.{$index}")) {
                    $imagenEtapa = $request->file("imagenes_etapas.{$index}");
                    $nombreArchivo = time() . '_' . $index . '_' . strtolower(str_replace(' ', '_', $etapa)) . '.' . $imagenEtapa->getClientOriginalExtension();
                    $ruta = $imagenEtapa->storeAs('imagenes_etapas', $nombreArchivo, 'public');
                    $cicloData['ruta_imagen'] = $ruta;
                }

                // Crear el ciclo de vida
                try {
                    $ciclo = $especie->ciclosVida()->create($cicloData);
                    $ciclosGuardados++;
                    \Log::info("✅ CICLO GUARDADO: {$etapa} con ID: " . $ciclo->id);
                    \Log::info("   Descripción: " . ($cicloData['descripcion'] ?? 'NULL')); // Debug
                } catch (\Exception $e) {
                    $errores++;
                    \Log::error("❌ ERROR ciclo {$etapa}: " . $e->getMessage());
                }
            }
        }

        \Log::info("=== RESULTADO: {$ciclosGuardados} ciclos guardados, {$errores} errores ===");
    }
    // Mostrar detalle de especie
    public function showDetail($especie)
    {
        // Buscar por nombre científico (reemplazar _ por espacio)
        $nombreCientifico = str_replace('_', ' ', $especie);

        $especie = Especie::where('nombre_cientifico', $nombreCientifico)
            ->with(['imagenesMorfologicas', 'ciclosVida'])
            ->firstOrFail();

        return view('especie_detalle', compact('especie'));
    }

    // Mostrar especies por orden
    public function showByOrder($orden)
    {
        $especies = Especie::where('orden', $orden)->get();
        return view('includes.' . strtolower($orden), compact('especies'));
    }

    private function guardarImagen($imagen, $carpeta)
    {
        $nombreArchivo = Str::random(20) . '.' . $imagen->getClientOriginalExtension();
        return $imagen->storeAs($carpeta, $nombreArchivo, 'public');
    }

public function morfologia($id)
{
    $especie = Especie::with('imagenesMorfologicas')->findOrFail($id);
    
    // Decodificar partes dinámicas si están en JSON
    $partesDinamicas = $this->obtenerPartesDinamicasComoArray($especie);

    // Preparar un array con las imágenes para la vista
    $imagenes = [
        'completa' => $especie->imagenesMorfologicas->where('tipo_imagen', 'completa')->first(),
        'cabeza' => $especie->imagenesMorfologicas->where('tipo_imagen', 'cabeza')->first(),
        'torax' => $especie->imagenesMorfologicas->where('tipo_imagen', 'torax')->first(),
        'abdomen' => $especie->imagenesMorfologicas->where('tipo_imagen', 'abdomen')->first(),
        'patas' => $especie->imagenesMorfologicas->where('tipo_imagen', 'patas')->first(),
    ];
    
    return view('especies.morfologia', [
        'especie' => $especie,
        'partesDinamicas' => $partesDinamicas,
        'imagenes' => $imagenes,
    ]);
}

// ✅ Método auxiliar mejorado
private function obtenerPartesDinamicasComoArray($especie)
{
    $partes = $especie->partes_dinamicas;
    
    // Si es null o vacío, retornar array vacío
    if (empty($partes)) {
        return [];
    }
    
    // Si ya es un array, retornarlo directamente
    if (is_array($partes)) {
        return $partes;
    }
    
    // Si es string, intentar decodificar JSON
    if (is_string($partes)) {
        $decoded = json_decode($partes, true);
        return is_array($decoded) ? $decoded : [];
    }
    
    // Para cualquier otro caso, retornar array vacío
    return [];
}

    private function prepararDatosMorfologia($especie)
    {
        // Obtener todas las imágenes morfológicas agrupadas por tipo
        $imagenesPorTipo = [];
        foreach (['cabeza', 'torax', 'abdomen', 'alas', 'completa', 'patas'] as $tipo) {
            $imagen = $especie->imagenesMorfologicas->where('tipo_imagen', $tipo)->first();
            if ($imagen) {
                $imagenesPorTipo[$tipo] = [
                    [
                        'archivo' => $imagen->ruta_imagen,
                        'descripcion' => $imagen->descripcion,
                        'detalle_extendido' => $imagen->detalle_extendido ?? 'Sin descripción detallada'
                    ]
                ];
            } else {
                $imagenesPorTipo[$tipo] = [];
            }
        }

        return [
            'cabeza' => [
                'descripcion' => $especie->descripcion_cabeza
                    ?? $especie->descripcion_completa
                    ?? $especie->descripcion
                    ?? 'No especificado',
                'estructura' => 'Estructura cefálica',
                'caracteristicas' => $especie->descripcion_cabeza ?? 'No especificado',
                'piezas_bucales' => 'Tipo de piezas bucales',
                'imagenes' => $imagenesPorTipo['cabeza'] ?? []
            ],
            'torax' => [
                'descripcion' => $especie->descripcion_torax
                    ?? $especie->descripcion_completa
                    ?? $especie->descripcion
                    ?? 'No especificado',
                'patas' => $especie->descripcion_patas ?? 'No especificado',
                'divisiones' => 'Prototórax, mesotórax, metatórax',
                'protorax' => 'Descripción del protórax',
                'imagenes' => $imagenesPorTipo['torax'] ?? []
            ],
            'abdomen' => [
                'descripcion' => $especie->descripcion_abdomen
                    ?? $especie->descripcion_completa
                    ?? $especie->descripcion
                    ?? 'No especificado',
                'segmentos' => 'Segmentación abdominal',
                'apendices' => 'Apéndices abdominales',
                'imagenes' => $imagenesPorTipo['abdomen'] ?? []
            ],
            'alas' => [
                'descripcion' => $especie->descripcion_alas
                    ?? $especie->descripcion
                    ?? 'No especificado',
                'pares' => 'Número de pares de alas',
                'tipo' => 'Tipo de alas',
                'vuelo' => 'Capacidad de vuelo',
                'imagenes' => $imagenesPorTipo['alas'] ?? []
            ],
            'completa' => [
                'descripcion' => $especie->descripcion_completa
                    ?? $especie->detalle_general
                    ?? $especie->descripcion
                    ?? 'Descripción general no disponible',
                'estructura_general' => 'Vista completa de la morfología',
                'imagenes' => $imagenesPorTipo['completa'] ?? []
            ]
        ];
    }

    public function createUnico()
    {
        return view('nueva-especie');
    }

    private function prepararImagenesMorfologicas($especie, $tipo)
    {
        $imagen = $especie->imagenesMorfologicas->where('tipo_imagen', $tipo)->first();

        if ($imagen) {
            return [
                [
                    'archivo' => $imagen->ruta_imagen,
                    'descripcion' => $imagen->descripcion,
                    'detalle_extendido' => $this->obtenerDescripcionPorTipo($especie, $tipo)
                ]
            ];
        }

        return [];
    }

    private function obtenerDescripcionPorTipo($especie, $tipo)
    {
        switch ($tipo) {
            case 'cabeza':
                return $especie->descripcion_cabeza ?? 'Descripción detallada';
            case 'torax':
                return $especie->descripcion_torax ?? 'Sin descripción detallada';
            case 'abdomen':
                return $especie->descripcion_abdomen ?? 'Sin descripción detallada';
            case 'patas':
                return $especie->descripcion_patas ?? 'Sin descripción detallada';
            case 'completa':
                return $especie->descripcion_completa ?? 'Sin descripción detallada';
            default:
                return 'Mas detalles al abrir la imagen';
        }
    }

    public function metamorfosis($especieId)
    {
        $especie = Especie::with(['imagenesMorfologicas', 'ciclosVida'])->findOrFail($especieId);

        // DEBUG TEMPORAL
        \Log::info('=== DATOS ENVIADOS A VISTA METAMORFOSIS ===');
        \Log::info('Especie ID: ' . $especie->id);
        \Log::info('Ciclos de vida count: ' . $especie->ciclosVida->count());

        foreach ($especie->ciclosVida as $ciclo) {
            \Log::info("Ciclo: {$ciclo->etapa} - Descripción: " . ($ciclo->descripcion ?? 'NULL'));
        }

        return view('especies.metamorfosis', compact('especie'));
    }



    private function prepararDatosMetamorfosis($especie)
    {
        $ciclosVida = $especie->ciclosVida;

        // Preparar etapas del ciclo de vida
        $etapas = [];
        foreach ($ciclosVida as $ciclo) {
            $etapas[strtolower($ciclo->etapa)] = [
                'duracion' => 'Duración específica',
                'descripcion' => $ciclo->descripcion ?? 'Descripción de la etapa',
                'alimentacion' => $ciclo->alimentacion,
                'habitat' => $ciclo->habitat
            ];
        }

        return [
            'tipo_metamorfosis' => $especie->tipo_metamorfosis,
            'duracion_total' => 'Duración total del ciclo',
            'habitos_alimenticios' => 'Hábitos alimenticios generales',
            'etapas' => $etapas,
            'tabla_ciclo' => $this->prepararTablaCiclo($ciclosVida)
        ];
    }

    private function prepararTablaCiclo($ciclosVida)
    {
        $tabla = [];
        foreach ($ciclosVida as $ciclo) {
            $tabla[strtolower($ciclo->etapa)] = [
                'C' => 'X',
                'Q' => 'X',
                'B' => '',
                'M' => '',
                'descripcion' => $ciclo->detalle_control ?? 'Descripción de control'
            ];
        }
        return $tabla;
    }

    private function obtenerImagenesMetamorfosis($especie)
    {
        // Obtener imágenes relacionadas con el ciclo de vida
        $imagenes = [];

        foreach ($especie->ciclosVida as $ciclo) {
            if ($ciclo->imagen_etapa) {
                $imagenes[] = [
                    'archivo' => $ciclo->imagen_etapa,
                    'descripcion' => "Etapa: {$ciclo->etapa}",
                    'detalle_extendido' => $ciclo->descripcion ?? 'Sin descripción detallada'
                ];
            }
        }

        return $imagenes;
    }

    public function getFormInfo($type)
    {
        $formInfo = [
            'holometabolia' => [
                'title' => 'Especie Holometabolia',
                'description' => 'Formulario para especies con metamorfosis completa',
                'details' => [
                    'Metamorfosis completa (huevo, larva, pupa, adulto)',
                    'Ejemplos: mariposas, escarabajos, moscas',
                    'Las larvas y adultos tienen diferentes hábitats'
                ]
            ],
            'hemimetabolia' => [
                'title' => 'Especie Hemimetabolia',
                'description' => 'Formulario para especies con metamorfosis incompleta',
                'details' => [
                    'Metamorfosis incompleta (huevo, ninfa, adulto)',
                    'Ejemplos: saltamontes, cucarachas, chinches',
                    'Las ninfas se parecen a los adultos'
                ]
            ]
        ];

        // Verificar si el tipo existe
        if (!array_key_exists($type, $formInfo)) {
            return response()->json([], 404);
        }

        return response()->json($formInfo[$type]);
    }

    /**
     * Método para mostrar el formulario de Holometabolia
     */
    public function createHolometabolia()
    {
        // Aquí puedes retornar la vista del formulario para Holometabolia
        return view('nueva-especie'); // Ajusta la ruta de la vista según tu estructura
    }

    /**
     * Método para mostrar el formulario de Hemimetabolia
     */
    public function createHemimetabolia()
    {
        // Aquí puedes retornar la vista del formulario para Hemimetabolia
        return view('formulario-nueva-especie'); // Ajusta la ruta de la vista según tu estructura
    }

    /**
     * Método para guardar especies Holometabolia (si necesitas)
     */
    public function storeHolometabolia(Request $request)
    {
        // Lógica para guardar especies Holometabolia
    }

    /**
     * Método para guardar especies Hemimetabolia (si necesitas)
     */
    public function storeHemimetabolia(Request $request)
    {
        // Lógica para guardar especies Hemimetabolia
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $especie = Especie::with(['imagenesMorfologicas', 'ciclosVida'])->findOrFail($id);
        return view('especies.edit', compact('especie'));
    }

    // Actualizar especie
    public function update(Request $request, $id)
    {
        try {
            $especie = Especie::with(['imagenesMorfologicas', 'ciclosVida'])->findOrFail($id);

            // Validación
            $request->validate([
                'nombre_comun' => 'required|string',
                'nombre_cientifico' => 'required|string',
                'orden' => 'required|string',
                'familia' => 'required|string',
                'genero' => 'required|string',
                'especie' => 'required|string',
            ]);

            // Actualizar datos básicos
            $especie->update([
                'nombre_comun' => $request->nombre_comun,
                'nombre_cientifico' => $request->nombre_cientifico,
                'detalle_general' => $request->detalle_general ?? 'Sin descripción',
                'orden' => $request->orden,
                'familia' => $request->familia,
                'genero' => $request->genero,
                'especie' => $request->especie,
                'tipo_metamorfosis' => $request->tipo_metamorfosis ?? 'Desconocido',
            ]);

            // Actualizar imágenes morfológicas
            $this->actualizarImagenesMorfologicas($especie, $request);

            // Actualizar ciclos de vida
            $this->actualizarCiclosVida($especie, $request);

            return redirect()->route('coleccion')
                ->with('success', 'Especie actualizada exitosamente!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    private function actualizarImagenesMorfologicas($especie, $request)
    {
        $tiposImagenes = ['completa', 'cabeza', 'torax', 'abdomen', 'patas'];

        foreach ($tiposImagenes as $tipo) {
            // Eliminar imagen si se solicitó
            if ($request->has('eliminar_imagenes') && in_array($tipo, $request->eliminar_imagenes)) {
                $imagen = $especie->imagenesMorfologicas->where('tipo_imagen', $tipo)->first();
                if ($imagen) {
                    // Eliminar archivo físico
                    if (Storage::disk('public')->exists($imagen->ruta_imagen)) {
                        Storage::disk('public')->delete($imagen->ruta_imagen);
                    }
                    // Eliminar registro de BD
                    $imagen->delete();
                }
            }

            // Agregar/actualizar imagen si se envió una nueva
            if ($request->hasFile("nuevas_imagenes.{$tipo}")) {
                $imagen = $request->file("nuevas_imagenes.{$tipo}");
                $descripcion = $request->input("descripciones_imagenes.{$tipo}") ?? 'Imagen de ' . $tipo;

                // Eliminar imagen existente si hay
                $imagenExistente = $especie->imagenesMorfologicas->where('tipo_imagen', $tipo)->first();
                if ($imagenExistente) {
                    if (Storage::disk('public')->exists($imagenExistente->ruta_imagen)) {
                        Storage::disk('public')->delete($imagenExistente->ruta_imagen);
                    }
                    $imagenExistente->delete();
                }

                // Guardar nueva imagen
                $nombreArchivo = time() . '_' . $tipo . '_' . $imagen->getClientOriginalName();
                $ruta = $imagen->storeAs('imagenes_morfologicas', $nombreArchivo, 'public');

                $especie->imagenesMorfologicas()->create([
                    'tipo_imagen' => $tipo,
                    'ruta_imagen' => $ruta,
                    'descripcion' => $descripcion
                ]);
            }
        }
    }

    private function actualizarCiclosVida($especie, $request)
    {
        if (!$request->has('ciclos')) {
            return;
        }

        foreach ($request->ciclos as $index => $cicloData) {
            $ciclo = CicloVida::find($cicloData['id']);

            if ($ciclo) {
                // Eliminar imagen si se solicitó
                if (isset($request->eliminar_ciclo_imagenes[$index]) && $ciclo->ruta_imagen) {
                    if (Storage::disk('public')->exists($ciclo->ruta_imagen)) {
                        Storage::disk('public')->delete($ciclo->ruta_imagen);
                    }
                    $cicloData['ruta_imagen'] = null;
                }

                // Agregar nueva imagen si se envió
                if ($request->hasFile("nuevas_imagenes_ciclos.{$index}")) {
                    $imagen = $request->file("nuevas_imagenes_ciclos.{$index}");
                    $nombreArchivo = time() . '_ciclo_' . $index . '.' . $imagen->getClientOriginalExtension();
                    $ruta = $imagen->storeAs('imagenes_etapas', $nombreArchivo, 'public');
                    $cicloData['ruta_imagen'] = $ruta;
                }

                // Procesar métodos de control
                if (isset($cicloData['metodos_control']) && is_array($cicloData['metodos_control'])) {
                    $cicloData['metodos_control'] = json_encode($cicloData['metodos_control']);
                } else {
                    $cicloData['metodos_control'] = null;
                }

                $ciclo->update($cicloData);
            }
        }
    }

    // Eliminar especie
    public function destroy($id)
    {
        try {
            $especie = Especie::findOrFail($id);
            $especie->delete();

            return redirect()->route('coleccion')
                ->with('success', 'Especie eliminada exitosamente!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

public function show($id)
{
    try {
        // Cargar la especie con todas sus relaciones
        $especie = Especie::with([
            'imagenesMorfologicas',
            'ciclosVida',
        ])->findOrFail($id);
        
        \Log::info('Mostrando detalles de especie ID: ' . $id);
        
        // ✅ CAMBIA A TU VISTA CORRECTA
        return view('especie_detalle', compact('especie'));
        
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        \Log::error('Especie no encontrada ID: ' . $id);
        abort(404, 'Especie no encontrada');
    }
}
    public function deleteAll()
    {
        // 1. Obtener todas las especies con sus relaciones
        $especies = Especie::with(['imagenesMorfologicas', 'ciclosVida'])->get();

        foreach ($especies as $especie) {
            // 2. Eliminar imágenes morfológicas
            foreach ($especie->imagenesMorfologicas as $imagen) {
                if (Storage::disk('public')->exists($imagen->ruta_imagen)) {
                    Storage::disk('public')->delete($imagen->ruta_imagen);
                }
            }

            // 3. Eliminar imágenes del ciclo de vida
            foreach ($especie->ciclosVida as $ciclo) {
                if ($ciclo->ruta_imagen && Storage::disk('public')->exists($ciclo->ruta_imagen)) {
                    Storage::disk('public')->delete($ciclo->ruta_imagen);
                }
            }

            // 4. Eliminar imágenes de partes dinámicas
            $partesDinamicas = $this->obtenerPartesDinamicasComoArray($especie);
            foreach ($partesDinamicas as $parte) {
                if (!empty($parte['imagen']) && Storage::disk('public')->exists($parte['imagen'])) {
                    Storage::disk('public')->delete($parte['imagen']);
                }
            }
        }

        // 5. Truncar las tablas para un reinicio limpio
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Especie::truncate();
        ImagenMorfologica::truncate();
        CicloVida::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        // 6. Eliminar los directorios de imágenes para un reinicio completo
        Storage::disk('public')->deleteDirectory('imagenes_morfologicas');
        Storage::disk('public')->deleteDirectory('imagenes_etapas');
        Storage::disk('public')->deleteDirectory('partes-dinamicas');

        return redirect()->route('coleccion')->with('success', 'Todas las especies y sus imágenes han sido eliminadas exitosamente.');
    }

}
// DEBUG TEMPORAL - ver qué se está guardando
//\Log::info('IMÁGENES GUARDADAS:');
//\Log::info($especie->imagenesMorfologicas);

//\Log::info('CICLOS GUARDADOS:');
//\Log::info($especie->ciclosVida);
