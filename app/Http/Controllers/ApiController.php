<?php

namespace App\Http\Controllers;

use App\Models\Archivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    protected const MAX_IMAGEN_BYTES = 10 * 1024 * 1024;
    protected const MAX_ARCHIVO_BYTES = 500 * 1024 * 1024;

    protected const TABLAS = ['cliente', 'cobrador', 'zona'];

    protected const ID_KEYS = [
        'cliente' => 'id_cliente',
        'cobrador' => 'id_cobrador',
        'zona' => 'id_zona',
    ];

    protected const ACCIONES_PERMITIDAS_HISTORIAL = ['tab', 'iniciar_edicion', 'editar', 'cancelar_edicion', 'limpiar', 'subir_imagen', 'ver_imagen', 'error', 'crear', 'archivo', 'abrir_archivos', 'cerrar_archivos', 'dni', 'exportar'];
    protected const TABLAS_PERMITIDAS_HISTORIAL = ['cliente', 'cobrador', 'zona', 'historial'];

    public function index(Request $request)
    {
        $tabla = $request->query('tabla', $request->input('tabla', 'cliente'));
        $metodo = $request->method();

        if ($metodo === 'GET' && $request->query('archivo') !== null) {
            return $this->getArchivo((int) $request->query('archivo'), $request);
        }
        if ($metodo === 'GET' && $request->query('lista') !== null) {
            return $this->listaArchivos($request);
        }
        if ($metodo === 'GET' && $request->query('consultarDni') !== null) {
            return $this->consultarDni((string) $request->query('consultarDni'));
        }
        if ($metodo === 'GET' && $request->query('foto') !== null && isset(self::ID_KEYS[$tabla])) {
            return $this->getFoto((int) $request->query('foto'), $tabla);
        }

        $esBusqueda = $metodo === 'GET'
            || ($metodo === 'POST' && $request->isJson());

        if ($esBusqueda) {
            return $this->buscar($request, $tabla);
        }

        if ($metodo === 'PUT') {
            return $this->actualizar($request, $tabla);
        }

        if ($metodo === 'DELETE' && $tabla === 'archivo' && $request->query('archivo') !== null) {
            return $this->eliminarArchivo((int) $request->query('archivo'));
        }

        if ($metodo === 'DELETE' && $request->query('foto_eliminar') !== null && isset(self::ID_KEYS[$tabla])) {
            return $this->eliminarFoto((int) $request->query('foto_eliminar'), $tabla);
        }

        if ($metodo !== 'POST') {
            return $this->json(['status' => 'error', 'message' => 'Método no permitido'], 405);
        }

        return $this->crear($request, $tabla);
    }

    protected function storageDir(): string
    {
        return rtrim(env('STORAGE_DIR', 'C:/xampp/proyecto1-laravel-storage'), '/\\');
    }

    protected function consultarDni(string $dni)
    {
        if (!preg_match('/^\d{8}$/', $dni)) {
            return $this->json(['status' => 'error', 'message' => 'El DNI debe tener 8 dígitos'], 400);
        }

        $urlApi = rtrim(env('APISPERU_URL', ''), '/');
        $token = env('APISPERU_TOKEN', '');
        if ($urlApi === '' || $token === '') {
            return $this->json(['status' => 'error', 'message' => 'APISPERU no está configurado en el servidor'], 500);
        }

        try {
            $resp = \Illuminate\Support\Facades\Http::acceptJson()
                ->timeout(20)
                ->withOptions(['verify' => false])
                ->get($urlApi . '/dni/' . $dni, ['token' => $token]);

            $body = $resp->json();
        } catch (\Throwable $e) {
            return $this->json(['status' => 'error', 'message' => 'No se pudo contactar con APISPERU'], 502);
        }

        if (empty($body['success'])) {
            return $this->json([
                'status' => 'error',
                'message' => isset($body['message']) ? $body['message'] : 'DNI no encontrado',
            ], 404);
        }

        return $this->json([
            'status' => 'ok',
            'data' => [
                'dni' => (string) ($body['dni'] ?? ''),
                'nombre' => (string) ($body['nombre'] ?? ''),
                'nombres' => (string) ($body['nombres'] ?? ''),
                'apellido_paterno' => (string) ($body['apellidoPaterno'] ?? ''),
                'apellido_materno' => (string) ($body['apellidoMaterno'] ?? ''),
                'cod_verifica' => (string) ($body['codVerifica'] ?? ''),
            ],
        ]);
    }

    protected function json($data, int $code = 200)
    {
        return response($data, $code)
            ->header('Content-Type', 'application/json')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    protected function servirArchivoDisco(string $ruta, string $mime, ?string $nombreDescarga = null, array $headersExtra = []): ?\Illuminate\Http\Response
    {
        $archivo = $this->storageDir() . DIRECTORY_SEPARATOR . ltrim($ruta, '/\\');
        if (!is_file($archivo)) {
            return null;
        }
        $ts = file_get_contents($archivo);
        $resp = response($ts, 200)->header('Content-Type', $mime);
        if ($nombreDescarga !== null) {
            $resp = $resp->header('Content-Disposition', 'attachment; filename="' . addslashes($nombreDescarga) . '"');
        }
        foreach ($headersExtra as $h) {
            $partes = explode(':', $h, 2);
            if (count($partes) === 2) {
                $resp = $resp->header(trim($partes[0]), trim($partes[1]));
            }
        }
        $resp = $resp->header('Content-Length', (string) filesize($archivo));
        return $resp;
    }

    protected function rutaStorageDestino(string $tablaDest, int $id, string $ext): string
    {
        $carpeta = $tablaDest . '/' . $id;
        $dir = $this->storageDir() . DIRECTORY_SEPARATOR . $carpeta;
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        return $carpeta . '/' . $tablaDest . '_' . $id . '_' . time() . '.' . $ext;
    }

    protected function tablaArchivoValida(string $t): string
    {
        return in_array($t, self::TABLAS, true) ? $t : 'cliente';
    }

    protected function extensionSegunTipo(string $tipo): ?string
    {
        if ($tipo === 'pdf') {
            return 'pdf';
        }
        if ($tipo === 'word') {
            return 'docx';
        }
        return null;
    }

    protected function mimeSegunTipo(string $tipo, string $nombre): string
    {
        if ($tipo === 'pdf') {
            return 'application/pdf';
        }
        return str_ends_with(strtolower($nombre), '.doc')
            ? 'application/msword'
            : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
    }

    protected function extensionSegunNombreFoto(string $nombre): string
    {
        $e = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        return in_array($e, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) ? ($e === 'jpeg' ? 'jpg' : $e) : 'jpg';
    }

    protected function mimeFotoSegunExtension(string $ruta): string
    {
        $e = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
        $mapa = ['png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'jpg' => 'image/jpeg'];
        return $mapa[$e] ?? 'image/jpeg';
    }

    protected function guardarFotoDisco(string $tablaDest, int $id, string $bin, string $nombreOriginal = ''): ?string
    {
        if ($bin === '') {
            return null;
        }
        $ext = $this->extensionSegunNombreFoto($nombreOriginal);
        $ruta = $this->rutaStorageDestino($tablaDest, $id, $ext);
        $fisico = $this->storageDir() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $ruta);
        $n = @file_put_contents($fisico, $bin);
        return ($n === false || $n === 0) ? null : $ruta;
    }

    protected function getFoto(int $id, string $tabla)
    {
        $fila = DB::table($tabla)->where(self::ID_KEYS[$tabla], $id)->select('ruta_foto', 'nombre_foto', 'foto')->first();
        if ($fila && $fila->ruta_foto) {
            $r = $this->servirArchivoDisco($fila->ruta_foto, $this->mimeFotoSegunExtension($fila->ruta_foto));
            if ($r) {
                return $r;
            }
        }
        if ($fila && $fila->foto) {
            return response($fila->foto, 200)->header('Content-Type', 'image/jpeg');
        }
        $pixel = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        return response($pixel, 200)->header('Content-Type', 'image/png');
    }

    protected function getArchivo(int $id, Request $request)
    {
        $fila = DB::table('archivo')->where('id_archivo', $id)->first();
        if (!$fila) {
            return $this->json(['status' => 'error', 'message' => 'Archivo no encontrado'], 404);
        }
        if ($request->query('ver') !== null) {
            if ($fila->tipo === 'pdf') {
                $r = $this->servirArchivoDisco($fila->ruta, 'application/pdf', null, ['Content-Disposition: inline; filename="' . addslashes($fila->nombre_archivo) . '"']);
                if (!$r) {
                    return $this->json(['status' => 'error', 'message' => 'El archivo no existe en disco'], 404);
                }
                return $r;
            }
            return $this->json(['status' => 'ok', 'data' => [
                'nombre_archivo' => $fila->nombre_archivo,
                'tipo' => $fila->tipo,
                'tamano_bytes' => (int) $fila->tamano_bytes,
                'creado_en' => $fila->creado_en,
            ]]);
        }
        $servido = $this->servirArchivoDisco($fila->ruta, $this->mimeSegunTipo($fila->tipo, $fila->nombre_archivo), $fila->nombre_archivo);
        if (!$servido) {
            return $this->json(['status' => 'error', 'message' => 'El archivo no existe en disco'], 404);
        }
        return $servido;
    }

    protected function listaArchivos(Request $request)
    {
        $t = $this->tablaArchivoValida((string) $request->query('tabla', 'cliente'));
        $id = (int) $request->query('lista');
        $items = Archivo::where('tabla', $t)->where('id_registro', $id)
            ->orderBy('id_archivo')->get(['id_archivo', 'tipo', 'nombre_archivo', 'tamano_bytes', 'creado_en'])->toArray();
        return $this->json(['status' => 'ok', 'data' => $items]);
    }

    protected function quitarFotoFisica(string $ruta): void
    {
        $fisico = $this->storageDir() . DIRECTORY_SEPARATOR . ltrim($ruta, '/\\');
        $fisicoReal = realpath($fisico);
        $dirReal = realpath($this->storageDir());
        if ($fisicoReal && $dirReal && stripos($fisicoReal, $dirReal) === 0 && is_file($fisicoReal)) {
            @unlink($fisicoReal);
        }
    }

    protected function textoCampo(string $campo): string
    {
        $etiquetas = ['id_cliente' => 'ID', 'id_cobrador' => 'ID', 'id_zona' => 'ID', 'id_cliente_zona' => 'ID Cliente', 'id_cobrador_zona' => 'ID Cobrador'];
        return $etiquetas[$campo] ?? $campo;
    }

    protected function registrarHistorial(string $accion, string $tabla, string $detalle): void
    {
        DB::table('historial')->insert(['accion' => $accion, 'tabla' => $tabla, 'detalle' => $detalle]);
    }

    protected function registrarDetalle(string $accion, string $tabla, int $idRegistro, ?string $campo, ?string $anterior, ?string $nuevo, string $texto): void
    {
        DB::table('historial')->insert([
            'accion' => $accion,
            'tabla' => $tabla,
            'id_registro' => $idRegistro,
            'campo' => $campo,
            'valor_anterior' => $anterior,
            'valor_nuevo' => $nuevo,
            'detalle' => $texto,
        ]);
    }

    protected function obtenerFotoSubida(Request $request): array
    {
        $foto = null;
        $nombreFoto = null;
        $faltaFoto = $request->hasFile('foto');
        if ($faltaFoto) {
            $archivo = $request->file('foto');
            if ($archivo->getError() !== UPLOAD_ERR_OK) {
                abort(413, $archivo->getError() === UPLOAD_ERR_INI_SIZE || $archivo->getError() === UPLOAD_ERR_FORM_SIZE
                    ? 'La imagen supera el tamaño máximo de 10MB'
                    : 'No se pudo subir la imagen (código ' . $archivo->getError() . ')');
            }
            if ($archivo->getSize() > self::MAX_IMAGEN_BYTES) {
                abort(413, 'La imagen supera el tamaño máximo de 10MB');
            }
            $foto = file_get_contents($archivo->getRealPath());
            $nombreFoto = basename($archivo->getClientOriginalName() ?? '');
        }
        return [$foto, $nombreFoto];
    }

    protected function crear(Request $request, string $tabla)
    {
        try {
            switch ($tabla) {
                case 'cliente':
                    $nombre = trim((string) $request->input('nombre', ''));
                    $documento = trim((string) $request->input('documento', ''));
                    $celular = trim((string) $request->input('celular', ''));
                    $direccion = trim((string) $request->input('direccion', ''));
                    if ($nombre === '' || $documento === '' || $celular === '' || $direccion === '') {
                        return $this->json(['status' => 'error', 'message' => 'Faltan datos: nombre, documento, celular y dirección son obligatorios'], 400);
                    }
                    [$fotoTemp, $nombreFotoTemp] = $this->obtenerFotoSubida($request);
                    $id = DB::table('cliente')->insertGetId([
                        'nombre' => $nombre,
                        'documento' => $documento,
                        'celular' => (int) $celular,
                        'dirección' => $direccion,
                        'estado' => '1',
                        'creado_en' => DB::raw('NOW()'),
                        'foto' => null,
                    ]);
                    $datosFila = ['nombre' => $nombre, 'documento' => $documento, 'celular' => $celular, 'dirección' => $direccion];
                    break;

                case 'cobrador':
                    $nombre = trim((string) $request->input('nombre', ''));
                    if ($nombre === '') {
                        return $this->json(['status' => 'error', 'message' => 'Falta el nombre del cobrador'], 400);
                    }
                    [$fotoTemp, $nombreFotoTemp] = $this->obtenerFotoSubida($request);
                    $id = DB::table('cobrador')->insertGetId([
                        'nombre' => $nombre,
                        'estado' => '1',
                        'creado_en' => DB::raw('NOW()'),
                    ]);
                    $datosFila = ['nombre' => $nombre];
                    break;

                case 'zona':
                    $descripcion = trim((string) $request->input('descripcion', ''));
                    $idCliente = !empty($request->input('id_cliente')) ? (int) $request->input('id_cliente') : null;
                    $idCobrador = !empty($request->input('id_cobrador')) ? (int) $request->input('id_cobrador') : null;
                    if ($descripcion === '') {
                        return $this->json(['status' => 'error', 'message' => 'Falta la descripción de la zona'], 400);
                    }
                    [$fotoTemp, $nombreFotoTemp] = $this->obtenerFotoSubida($request);
                    $id = DB::table('zona')->insertGetId([
                        'descripcion' => $descripcion,
                        'estado' => '1',
                        'creado_en' => DB::raw('NOW()'),
                        'id_cliente' => $idCliente,
                        'id_cobrador' => $idCobrador,
                    ]);
                    $datosFila = ['descripcion' => $descripcion];
                    if ($idCliente !== null) {
                        $datosFila['ID Cliente'] = $idCliente;
                    }
                    if ($idCobrador !== null) {
                        $datosFila['ID Cobrador'] = $idCobrador;
                    }
                    break;

                case 'historial':
                    $accion = trim((string) $request->input('accion', ''));
                    $tablaH = trim((string) $request->input('tabla', ''));
                    $detalle = trim((string) $request->input('detalle', ''));
                    if ($accion === '' || $detalle === '') {
                        return $this->json(['status' => 'error', 'message' => 'Faltan accion y detalle'], 400);
                    }
                    if (!in_array($accion, self::ACCIONES_PERMITIDAS_HISTORIAL, true) || !in_array($tablaH, self::TABLAS_PERMITIDAS_HISTORIAL, true)) {
                        return $this->json(['status' => 'error', 'message' => 'Acción o tabla no permitida para el historial'], 400);
                    }
                    $id = DB::table('historial')->insertGetId([
                        'accion' => $accion,
                        'tabla' => $tablaH,
                        'detalle' => $detalle,
                    ]);
                    return $this->json(['status' => 'ok', 'message' => 'Registro insertado correctamente']);

                case 'archivo':
                    return $this->gestionArchivo($request);

                default:
                    return $this->json(['status' => 'error', 'message' => "Tabla desconocida: $tabla"], 400);
            }

            foreach ($datosFila as $cmp => $vlr) {
                $this->registrarDetalle('agregar', $tabla, $id, $cmp, null, (string) $vlr, "Registro creado: columna '" . $this->textoCampo($cmp) . "' → '" . $vlr . "'");
            }

            if (isset($fotoTemp) && $fotoTemp !== null && $fotoTemp !== '' && in_array($tabla, self::TABLAS, true)) {
                $ruta = $this->guardarFotoDisco($tabla, $id, $fotoTemp, $nombreFotoTemp ?? '');
                if ($ruta !== null) {
                    DB::table($tabla)->where(self::ID_KEYS[$tabla], $id)->update([
                        'ruta_foto' => $ruta,
                        'nombre_foto' => $nombreFotoTemp,
                        'foto' => null,
                    ]);
                    $this->registrarDetalle('agregar', $tabla, $id, 'foto', null, $nombreFotoTemp, "Foto '" . $nombreFotoTemp . "' agregada al registro creado");
                }
            }

            return $this->json(['status' => 'ok', 'message' => 'Registro insertado correctamente']);
        } catch (\Throwable $e) {
            return $this->json(['status' => 'error', 'message' => 'Error del servidor: ' . $e->getMessage()], 500);
        }
    }

    protected function gestionArchivo(Request $request)
    {
        $accionArch = trim((string) $request->input('accion', ''));
        $token = preg_replace('/[^A-Za-z0-9_\-]/', '', (string) $request->input('token', ''));
        $tArch = $this->tablaArchivoValida((string) $request->input('tabla', 'cliente'));
        $idReg = (int) $request->input('id_registro', 0);

        if ($accionArch === 'chunk') {
            if ($idReg <= 0 || $token === '') {
                return $this->json(['status' => 'error', 'message' => 'Faltan id_registro o token'], 400);
            }
            $tmp = $this->storageDir() . DIRECTORY_SEPARATOR . 'tmp';
            if (!is_dir($tmp)) {
                @mkdir($tmp, 0777, true);
            }
            $destino = $tmp . DIRECTORY_SEPARATOR . $token . '.part';
            if (!$request->hasFile('archivo')) {
                return $this->json(['status' => 'error', 'message' => 'No se recibió el chunk'], 400);
            }
            $archivo = $request->file('archivo');
            if ($archivo->getError() !== UPLOAD_ERR_OK) {
                return $this->json(['status' => 'error', 'message' => 'Error al recibir el chunk (código ' . $archivo->getError() . ')'], 413);
            }
            $tamChunk = $archivo->getSize();
            $tamActual = is_file($destino) ? filesize($destino) : 0;
            if ($tamActual + $tamChunk > self::MAX_ARCHIVO_BYTES) {
                return $this->json(['status' => 'error', 'message' => 'El archivo supera el límite de 500MB'], 413);
            }
            $fh = fopen($destino, 'ab');
            fwrite($fh, file_get_contents($archivo->getRealPath()));
            fclose($fh);
            return $this->json(['status' => 'ok', 'message' => 'Chunk recibido']);
        }

        if ($accionArch === 'finalize') {
            if ($idReg === 0 || $token === '') {
                return $this->json(['status' => 'error', 'message' => 'Faltan id_registro o token'], 400);
            }
            $tipo = ($request->input('tipo', 'word') === 'pdf') ? 'pdf' : 'word';
            $nombreOriginal = basename((string) $request->input('nombre_archivo', 'sin-nombre'));
            $ext = $this->extensionSegunTipo($tipo);
            $part = $this->storageDir() . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . $token . '.part';
            if (!is_file($part)) {
                return $this->json(['status' => 'error', 'message' => 'No hay datos temporales para finalizar'], 404);
            }
            $tam = filesize($part);
            $ruta = $this->rutaStorageDestino($tArch, $idReg, $ext);
            $destFinal = $this->storageDir() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $ruta);
            @rename($part, $destFinal);

            $idArchivo = DB::table('archivo')->insertGetId([
                'tabla' => $tArch,
                'id_registro' => $idReg,
                'tipo' => $tipo,
                'nombre_archivo' => $nombreOriginal,
                'ruta' => $ruta,
                'tamano_bytes' => $tam,
            ]);
            $this->registrarDetalle('archivo', $tArch, $idReg, 'archivo', null, $nombreOriginal,
                "Archivo '$nombreOriginal' (" . round($tam / 1048576, 1) . " MB) subido al registro ID $idReg de $tArch");
            return $this->json(['status' => 'ok', 'message' => 'Archivo subido correctamente', 'id_archivo' => $idArchivo]);
        }

        return $this->json(['status' => 'error', 'message' => 'Acción de archivo desconocida'], 400);
    }

    protected function actualizar(Request $request, string $tabla)
    {
        $datos = json_decode($request->getContent(), true);
        if (!is_array($datos)) {
            return $this->json(['status' => 'error', 'message' => 'Cuerpo JSON inválido'], 400);
        }

        $definiciones = [
            'cliente' => ['idKey' => 'id_cliente', 'cols' => [
                ['nombre', 's'], ['documento', 's'], ['celular', 'i'], ['dirección', 's'], ['estado', 's'], ['nombre_foto', 's'],
            ]],
            'cobrador' => ['idKey' => 'id_cobrador', 'cols' => [
                ['nombre', 's'], ['estado', 's'], ['nombre_foto', 's'],
            ]],
            'zona' => ['idKey' => 'id_zona', 'cols' => [
                ['descripcion', 's'], ['estado', 's'], ['nombre_foto', 's'],
            ]],
        ];

        if (!isset($definiciones[$tabla])) {
            return $this->json(['status' => 'error', 'message' => "Tabla desconocida: $tabla"], 400);
        }

        $def = $definiciones[$tabla];
        $id = $datos[$def['idKey']] ?? null;
        if ($id === null || $id === '') {
            return $this->json(['status' => 'error', 'message' => 'Falta el identificador del registro'], 400);
        }

        $columnasAComparar = [];
        foreach ($def['cols'] as [$col, $tipo]) {
            if (array_key_exists($col, $datos)) {
                $columnasAComparar[$col] = $datos[$col];
            }
        }

        $valoresPrevios = [];
        $nombreFotoPrev = null;
        if (!empty($columnasAComparar) || array_key_exists('foto', $datos)) {
            $filaPrev = DB::table($tabla)->where($def['idKey'], (int) $id)->first();
            if ($filaPrev) {
                $nombreFotoPrev = $filaPrev->nombre_foto ?? null;
                foreach ($columnasAComparar as $col => $v) {
                    $valoresPrevios[$col] = $filaPrev->{$col} ?? null;
                }
            }
        }

        $update = [];
        foreach ($def['cols'] as [$col, $tipo]) {
            if (array_key_exists($col, $datos)) {
                $update[$col] = $tipo === 'i' ? (int) $datos[$col] : $datos[$col];
            }
        }

        $fotoStr = (string) ($datos['foto'] ?? '');
        if (array_key_exists('foto', $datos)) {
            if ($fotoStr !== '') {
                $filaRuta = DB::table($tabla)->where($def['idKey'], (int) $id)->value('ruta_foto');
                if ($filaRuta) {
                    $this->quitarFotoFisica($filaRuta);
                }
                $bin = base64_decode(preg_replace('#^data:[^;,]+;base64,#i', '', $fotoStr), true);
                if ($bin === false || strlen($bin) > self::MAX_IMAGEN_BYTES) {
                    return $this->json(['status' => 'error', 'message' => 'La imagen supera el tamaño máximo de 10MB'], 413);
                }
                $nombreOrig = (string) ($datos['nombre_foto'] ?? '');
                $ruta = $this->guardarFotoDisco($tabla, (int) $id, $bin, $nombreOrig);
                if ($ruta === null) {
                    return $this->json(['status' => 'error', 'message' => 'No se pudo guardar la imagen en disco'], 500);
                }
                $update['ruta_foto'] = $ruta;
                $update['foto'] = null;
            } else {
                $update['foto'] = null;
            }
        }

        if (empty($update)) {
            return $this->json(['status' => 'error', 'message' => 'No hay campos para actualizar'], 400);
        }

        DB::table($tabla)->where($def['idKey'], (int) $id)->update($update);

        $fotoNuevaNombre = null;
        if ($fotoStr !== '') {
            $fotoNuevaNombre = (string) ($datos['nombre_foto'] ?? '') ?: 'foto_nueva';
        }

        foreach ($columnasAComparar as $col => $nuevoValor) {
            $anterior = $valoresPrevios[$col] ?? null;
            $nuevo = (string) ($nuevoValor ?? '');
            if ((string) $anterior === $nuevo) {
                continue;
            }
            $etiqueta = $this->textoCampo($col);
            $this->registrarDetalle('editar', $tabla, (int) $id, $col, $anterior, $nuevo,
                "Campo '" . $etiqueta . "' editado: '" . $anterior . "' → '" . $nuevo . "'");
        }

        if ($fotoStr !== '') {
            $this->registrarDetalle('editar', $tabla, (int) $id, 'foto', $nombreFotoPrev, $fotoNuevaNombre,
                "Foto reemplazada: '" . ($nombreFotoPrev ?? 'sin foto') . "' → '" . $fotoNuevaNombre . "'");
        }

        if (empty($columnasAComparar) && $fotoStr === '') {
            $this->registrarHistorial('editar', $tabla, "Se actualizó el registro ID $id de $tabla");
        }

        return $this->json(['status' => 'ok', 'message' => 'Registro actualizado correctamente']);
    }

    protected function eliminarFoto(int $id, string $tabla)
    {
        $idKey = self::ID_KEYS[$tabla];
        $fila = DB::table($tabla)->where($idKey, $id)->select('ruta_foto', 'nombre_foto')->first();
        if ($fila && $fila->ruta_foto) {
            $this->quitarFotoFisica($fila->ruta_foto);
        }
        DB::table($tabla)->where($idKey, $id)->update([
            'ruta_foto' => null,
            'nombre_foto' => null,
            'foto' => null,
        ]);
        $this->registrarDetalle('editar', $tabla, $id, 'foto', $fila->nombre_foto ?? null, null,
            "Foto '" . ($fila->nombre_foto ?? 'desconocida') . "' eliminada del registro ID $id de $tabla");
        return $this->json(['status' => 'ok', 'message' => 'Foto eliminada']);
    }

    protected function eliminarArchivo(int $id)
    {
        $fila = DB::table('archivo')->where('id_archivo', $id)->first();
        if ($fila) {
            $archivoFisico = $this->storageDir() . DIRECTORY_SEPARATOR . ltrim($fila->ruta, '/\\');
            if (is_file($archivoFisico)) {
                @unlink($archivoFisico);
            }
            DB::table('archivo')->where('id_archivo', $id)->delete();
            $this->registrarDetalle('archivo', $fila->tabla, (int) $fila->id_registro, 'archivo', $fila->nombre_archivo, null,
                "Archivo '{$fila->nombre_archivo}' ({$fila->tipo}) eliminado del registro ID {$fila->id_registro} de {$fila->tabla}");
        }
        return $this->json(['status' => 'ok', 'message' => 'Archivo eliminado']);
    }

    protected function buscar(Request $request, string $tabla)
    {
        $queries = [
            'cliente' => "SELECT cl.id_cliente, cl.nombre, cl.documento, cl.celular, cl.dirección, cl.estado, cl.creado_en, cl.nombre_foto, cl.ruta_foto, (cl.ruta_foto IS NOT NULL AND cl.ruta_foto <> '' OR (cl.foto IS NOT NULL AND OCTET_LENGTH(cl.foto) > 0)) AS tiene_foto, (SELECT COUNT(*) FROM archivo a WHERE a.tabla = 'cliente' AND a.id_registro = cl.id_cliente) AS n_archivos FROM cliente cl",
            'cobrador' => "SELECT cb.id_cobrador, cb.nombre, cb.estado, cb.creado_en, cb.nombre_foto, cb.ruta_foto, (cb.ruta_foto IS NOT NULL AND cb.ruta_foto <> '' OR (cb.foto IS NOT NULL AND OCTET_LENGTH(cb.foto) > 0)) AS tiene_foto, (SELECT COUNT(*) FROM archivo a WHERE a.tabla = 'cobrador' AND a.id_registro = cb.id_cobrador) AS n_archivos FROM cobrador cb",
            'zona' => "SELECT zo.id_zona, zo.descripcion, zo.estado, zo.creado_en, zo.id_cliente, zo.id_cobrador, zo.nombre_foto, zo.ruta_foto, (zo.ruta_foto IS NOT NULL AND zo.ruta_foto <> '' OR (zo.foto IS NOT NULL AND OCTET_LENGTH(zo.foto) > 0)) AS tiene_foto, (SELECT COUNT(*) FROM archivo a WHERE a.tabla = 'zona' AND a.id_registro = zo.id_zona) AS n_archivos FROM zona zo",
            'historial' => 'SELECT id, accion, tabla, campo, valor_anterior, valor_nuevo, detalle, creado_en FROM historial',
        ];
        $orderBy = [
            'cliente' => 'id_cliente',
            'cobrador' => 'id_cobrador',
            'zona' => 'id_zona',
            'historial' => 'id DESC',
        ];

        if (!isset($queries[$tabla])) {
            return $this->json(['status' => 'error', 'message' => "Tabla desconocida: $tabla"], 400);
        }

        $tblBase = $tabla;
        $colId = self::ID_KEYS[$tabla] ?? 'id';

        $where = '';
        if ($request->query('solo_activos') !== null && $tabla !== 'historial') {
            $where = " WHERE estado = '1'";
        }

        $filtros = [];
        if ($request->isMethod('POST')) {
            $cuerpo = $request->getContent();
            $decodificado = $cuerpo ? json_decode($cuerpo, true) : null;
            if (is_array($decodificado)) {
                $filtros = $decodificado;
            }
        }

        $conds = [];
        $bindings = [];
        foreach ($filtros as $clave => $valor) {
            if (is_array($valor) || $valor === null || trim((string) $valor) === '') {
                continue;
            }
            $v = (string) $valor;

            if ($clave === 'estado' && $tabla !== 'historial') {
                $vLow = strtolower($v);
                if (strpos($vLow, 'activo') !== false || $vLow === 'a' || $vLow === 'si' || $vLow === 's' || $vLow === '1') {
                    $conds[] = "estado = '1'";
                } elseif (strpos($vLow, 'inactivo') !== false || $vLow === 'i' || $vLow === 'no' || $vLow === '0') {
                    $conds[] = "estado = '0'";
                }
                continue;
            }

            $like = '%' . $v . '%';
            if ($clave === 'foto' || $clave === 'archivo') {
                if ($clave === 'archivo') {
                    $conds[] = "EXISTS (SELECT 1 FROM archivo a WHERE a.tabla = ? AND a.id_registro = $colId AND a.nombre_archivo LIKE ?)";
                    $bindings[] = $tabla;
                    $bindings[] = $like;
                } else {
                    $conds[] = "(nombre_foto LIKE ? OR ruta_foto LIKE ?)";
                    $bindings[] = $like;
                    $bindings[] = $like;
                }
                continue;
            }

            if (!in_array($clave, self::whitelistCampo($tabla), true)) {
                continue;
            }
            $colNombre = in_array($clave, ['fecha', 'fecha_creacion', 'fech'], true) ? 'creado_en' : $clave;
            $conds[] = "$colNombre LIKE ?";
            $bindings[] = $like;
        }

        if (!empty($conds)) {
            $where .= ($where === '' ? ' WHERE ' : ' AND ') . '(' . implode(' AND ', $conds) . ')';
        }

        $total = 0;
        $rcount = DB::select("SELECT COUNT(*) AS t FROM $tblBase" . $where, $bindings);
        if (!empty($rcount)) {
            $total = (int) $rcount[0]->t;
        }

        $limite = (int) $request->query('limite', 25);
        $limite = max(1, min(10000, $limite));
        $pagina = (int) $request->query('pagina', 1);
        $pagina = max(1, $pagina);
        $maxPaginas = (int) max(1, ceil($total / $limite));

        if ($request->query('buscar') !== null && is_numeric($request->query('buscar'))) {
            $idBuscar = (int) $request->query('buscar');
            $andFiltro = $where === '' ? '' : ' AND ' . substr($where, 7);
            $rows = DB::select("SELECT COUNT(*) AS t FROM $tblBase WHERE $colId <= ?$andFiltro", array_merge([$idBuscar], $bindings));
            $totalHasta = !empty($rows) ? (int) $rows[0]->t : 0;
            $total = max($totalHasta, 1);
            $pagina = (int) ceil($total / $limite);
        }

        $pagina = min($pagina, $maxPaginas);
        $offset = ($pagina - 1) * $limite;

        $sql = "SELECT * FROM ( " . $queries[$tabla] . $where . " ) AS __tabla_aux ORDER BY " . $orderBy[$tabla] . " LIMIT " . $limite . " OFFSET " . $offset;
        $filas = DB::select($sql, $bindings);

        $resultados = [];
        foreach ($filas as $fila) {
            $a = (array) $fila;
            foreach ($a as $k => $val) {
                if ($val !== null) {
                    $a[$k] = (string) $val;
                }
            }
            $resultados[] = $a;
        }

        return $this->json([
            'status' => 'ok',
            'data' => $resultados,
            'total' => $total,
            'pagina' => $pagina,
            'limite' => $limite,
            'paginas' => $maxPaginas,
        ]);
    }

    protected static function whitelistCampo(string $tabla): array
    {
        return [
            'cliente' => ['id_cliente', 'nombre', 'documento', 'celular', 'dirección', 'creado_en', 'fecha_creacion', 'estado'],
            'cobrador' => ['id_cobrador', 'nombre', 'estado', 'creado_en'],
            'zona' => ['id_zona', 'descripcion', 'estado', 'creado_en', 'id_cliente', 'id_cobrador'],
            'historial' => ['id', 'accion', 'tabla', 'campo', 'detalle', 'creado_en', 'fecha'],
        ][$tabla] ?? [];
    }
}
