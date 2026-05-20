<?php

require_once __DIR__ . '/recepciones.repository.php';

/**
 * RECEPCIONES SERVICE
 * Lógica de negocio para recepciones.
 */
class RecepcionesService
{
    private RecepcionesRepository $repository;

    public function __construct(RecepcionesRepository $repository)
    {
        $this->repository = $repository;
    }

    // ─────────────────────────────────────────────────────────────
    //  Entradas aprobadas (datalist de búsqueda)
    // ─────────────────────────────────────────────────────────────

    public function serObtenerEntradasAprobadas(int $idEmisor, string $search): array
    {
        try {
            $data = $this->repository->repObtenerEntradasAprobadas(
                $idEmisor,
                trim($search)
            );

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerEntradasAprobadas: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al buscar entradas.'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Detalle de entrada (header + datos generales)
    // ─────────────────────────────────────────────────────────────

    public function serObtenerDetalleEntrada(int $idEmisor, int $idEntrada, int $idEntradaVehiculo): array
    {
        try {
            if ($idEntrada <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada inválido.'];
            }
            if ($idEntradaVehiculo <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada de vehículo inválido.'];
            }

            $data = $this->repository->repObtenerDetalleEntrada($idEmisor, $idEntrada, $idEntradaVehiculo);

            if (empty($data)) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Entrada no encontrada.'];
            }

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerDetalleEntrada: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener la entrada.'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Cargas de una entrada (panel lateral)
    // ─────────────────────────────────────────────────────────────

    public function serObtenerCargasEntrada(int $idEmisor, int $idEntrada, int $idEntradaVehiculo = 0): array
    {
        try {
            if ($idEntrada <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada inválido.'];
            }

            $data = $this->repository->repObtenerCargasEntrada($idEmisor, $idEntrada, $idEntradaVehiculo);

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerCargasEntrada: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener cargas.'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Detalle de una carga individual
    // ─────────────────────────────────────────────────────────────

    public function serObtenerDetalleCarga(int $idEmisor, int $idCarga): array
    {
        try {
            if ($idCarga <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de carga inválido.'];
            }

            $data = $this->repository->repObtenerDetalleCarga($idEmisor, $idCarga);

            if (empty($data)) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Carga no encontrada.'];
            }

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerDetalleCarga: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener detalle de carga.'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Discrepancias (catálogo)
    // ─────────────────────────────────────────────────────────────

    public function serObtenerDiscrepancias(int $idEmisor, string $campoCodigo = ''): array
    {
        try {
            $data = $this->repository->repObtenerDiscrepancias($idEmisor, $campoCodigo);

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerDiscrepancias: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener discrepancias.'];
        }
    }

    /**
     * Obtiene las discrepancias guardadas para una recepción
     */
    public function serObtenerDiscrepanciasGuardadas(
        int $idEmisor,
        int $idEntrada,
        int $idEntradaVehiculo = 0
    ): array {
        try {
            $data = $this->repository->repObtenerDiscrepanciasGuardadas(
                $idEmisor,
                $idEntrada,
                $idEntradaVehiculo
            );

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerDiscrepanciasGuardadas: " . $e->getMessage());
            return [
                'tipo' => 'ERROR',
                'mensaje' => 'Error al obtener discrepancias guardadas.',
            ];
        }
    }

    /**
     * Obtiene discrepancias de una carga con severidad
     */
    public function serObtenerDiscrepanciasCarga(
        int $idEmisor,
        int $idCarga,
        int $idEntrada
    ): array {
        try {
            $data = $this->repository->repObtenerDiscrepanciasCarga(
                $idEmisor,
                $idCarga,
                $idEntrada
            );

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerDiscrepanciasCarga: " . $e->getMessage());
            return [
                'tipo' => 'ERROR',
                'mensaje' => 'Error al obtener discrepancias de carga.',
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Guardar discrepancia (reportar problema en recepción)
    // ─────────────────────────────────────────────────────────────

    // ─────────────────────────────────────────────────────────────
    //  Crear recepción (cuando se selecciona unidad)
    // ─────────────────────────────────────────────────────────────

    public function serCrearRecepcion(
        int $idEmisor,
        int $idEntrada,
        int $idEntradaVehiculo
    ): array {
        $tag = "[serCrearRecepcion] emisor=$idEmisor entrada=$idEntrada veh=$idEntradaVehiculo";

        try {
            if ($idEntrada <= 0) {
                error_log("$tag | ❌ ID de entrada inválido.");
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada inválido.'];
            }
            if ($idEntradaVehiculo <= 0) {
                error_log("$tag | ❌ ID de entrada_vehiculo inválido.");
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada de vehículo inválido.'];
            }

            $idUsuario = (int) ($_SESSION['id_user'] ?? 0);
            error_log("$tag | Llamando a repCrearRecepcion con id_usuario=$idUsuario...");

            $resultado = $this->repository->repCrearRecepcion(
                $idEntrada,
                $idEntradaVehiculo,
                $idUsuario
            );

            error_log("$tag | Resultado del repository: " . json_encode($resultado));

            if (($resultado['tipo'] ?? '') === 'SUCCESS') {
                return [
                    'tipo'    => 'SUCCESS',
                    'mensaje' => $resultado['estatus'] === 'existente'
                        ? 'Recepción ya estaba iniciada.'
                        : 'Recepción iniciada correctamente.',
                    'data'    => $resultado,
                ];
            }

            error_log("$tag | ❌ Repository retornó error: " . ($resultado['mensaje'] ?? 'sin mensaje'));
            return [
                'tipo'    => 'ERROR',
                'mensaje' => $resultado['mensaje'] ?? 'No se pudo crear la recepción.',
            ];
        } catch (Throwable $e) {
            error_log("$tag | ❌ EXCEPCIÓN: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al crear recepción: ' . $e->getMessage()];
        }
    }

    public function serGuardarDiscrepancia(
        int $idEmisor,
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idDiscrepancia,
        string $datoManifestado,
        string $datoRecibido,
        string $observaciones
    ): array {
        try {
            // Validaciones
            if ($idEntrada <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada inválido.'];
            }
            if ($idEntradaVehiculo <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de entrada de vehículo inválido.'];
            }
            if ($idDiscrepancia <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de discrepancia inválido.'];
            }
            if (empty(trim($observaciones))) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Las observaciones son requeridas.'];
            }

            // Guardar en repositorio
            $idUsuario = $_SESSION['id_user'] ?? 0;
            $resultado = $this->repository->repGuardarDiscrepancia(
                $idEntrada,
                $idEntradaVehiculo,
                $idDiscrepancia,
                $datoManifestado,
                $datoRecibido,
                trim($observaciones),
                (int) $idUsuario
            );

            if ($resultado) {
                return [
                    'tipo' => 'SUCCESS',
                    'mensaje' => 'Discrepancia registrada correctamente.',
                    'data' => $resultado,
                ];
            } else {
                return ['tipo' => 'ERROR', 'mensaje' => 'No se pudo guardar la discrepancia.'];
            }
        } catch (Throwable $e) {
            error_log("serGuardarDiscrepancia: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al guardar discrepancia: ' . $e->getMessage()];
        }
    }

    /**
     * Obtiene los permisos del usuario actual
     */
    public function serObtenerPermisosUsuario(int $idUsuario): array
    {
        try {
            if ($idUsuario <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'ID de usuario inválido.'];
            }

            $data = $this->repository->repObtenerPermisosUsuario($idUsuario);

            return ['tipo' => 'SUCCESS', 'data' => $data];
        } catch (Throwable $e) {
            error_log("serObtenerPermisosUsuario: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener permisos del usuario.'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Autorizar/Rechazar discrepancia
    // ─────────────────────────────────────────────────────────────

    public function serAutorizarDiscrepancia(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idDiscrepancia,
        int $idSecuencia,
        string $accion,
        int $idUsuarioSupervisor
    ): array {
        try {
            if ($idEntrada <= 0 || $idEntradaVehiculo <= 0 || $idDiscrepancia <= 0 || $idSecuencia <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Parámetros inválidos.'];
            }

            if (!in_array($accion, ['autorizar_media', 'autorizar_alta', 'rechazar', 'informativa'], true)) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Acción no válida.'];
            }

            $result = $this->repository->repAutorizarDiscrepancia(
                $idEntrada,
                $idEntradaVehiculo,
                $idDiscrepancia,
                $idSecuencia,
                $accion,
                $idUsuarioSupervisor
            );

            if ($result['success']) {
                return ['tipo' => 'SUCCESS', 'data' => $result];
            } else {
                return ['tipo' => 'ERROR', 'mensaje' => $result['msg']];
            }
        } catch (Throwable $e) {
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al autorizar discrepancia.', 'data' => $e->getMessage()];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Determinar estado final de recepción basado en discrepancias
    // ─────────────────────────────────────────────────────────────

    public function serDeterminarEstadoRecepcion(int $idEntrada, int $idEntradaVehiculo): array
    {
        try {
            if ($idEntrada <= 0 || $idEntradaVehiculo <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Parámetros inválidos.'];
            }

            // Obtener todos los estados (claves) de discrepancias de esta recepción y vehículo
            $estadosDiscrepancias = $this->repository->repObtenerEstadosDiscrepancias($idEntrada, $idEntradaVehiculo);

            // Si no hay discrepancias, la recepción se aprueba
            if (empty($estadosDiscrepancias)) {
                return ['tipo' => 'SUCCESS', 'estado_clave' => 'REC-APR', 'razon' => 'Sin discrepancias'];
            }

            // Lógica de determinación según 3 reglas principales
            $tieneAUC = false;        // REC-DIS-AUC (Autorizada/Acepta cancelación)
            $tienePENorREJ = false;    // REC-DIS-PEN (Pendiente) o REC-DIS-REJ (Rechazada)

            foreach ($estadosDiscrepancias as $estadoRow) {
                $clave = $estadoRow['clave'] ?? '';

                if ($clave === 'REC-DIS-AUC') {
                    $tieneAUC = true;
                }
                if ($clave === 'REC-DIS-PEN' || $clave === 'REC-DIS-REJ') {
                    $tienePENorREJ = true;
                }
            }

            // Determinar estado final
            if ($tieneAUC) {
                return ['tipo' => 'SUCCESS', 'estado_clave' => 'REC-CAN', 'razon' => 'Existe autorización de cancelación'];
            } elseif ($tienePENorREJ) {
                return ['tipo' => 'SUCCESS', 'estado_clave' => 'REC-DIS', 'razon' => 'Existen discrepancias pendientes o rechazadas'];
            } else {
                return ['tipo' => 'SUCCESS', 'estado_clave' => 'REC-APR', 'razon' => 'Todas las discrepancias resueltas'];
            }
        } catch (Throwable $e) {
            error_log("serDeterminarEstadoRecepcion: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al determinar estado de recepción.', 'data' => $e->getMessage()];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Aprobar recepción (determina estado y lo actualiza)
    // ─────────────────────────────────────────────────────────────

    public function serAprobarRecepcion(int $idEntrada, int $idEntradaVehiculo): array
    {
        try {
            // Paso 1: Determinar el estado automáticamente
            $determinacion = $this->serDeterminarEstadoRecepcion($idEntrada, $idEntradaVehiculo);

            if ($determinacion['tipo'] === 'ERROR') {
                return $determinacion;
            }

            // Paso 2: Obtener el ID del estado por la clave
            $estadoClave = $determinacion['estado_clave'];
            $idEstado = $this->repository->repObtenerIdEstadoPorClave($estadoClave);

            if (!$idEstado) {
                return [
                    'tipo' => 'ERROR',
                    'mensaje' => "No se encontró el estado para clave: $estadoClave"
                ];
            }

            // Paso 3: Actualizar la recepción con el nuevo estado
            $resultado = $this->repository->repActualizarEstadoRecepcion(
                $idEntrada,
                $idEntradaVehiculo,
                $idEstado
            );

            if ($resultado['success']) {
                // Paso 4: Obtener id_acceso de la recepción para actualizar entradas_vehiculos_colas
                $idAcceso = $this->repository->repObtenerIdAccesoRecepcion($idEntrada, $idEntradaVehiculo);

                if ($idAcceso > 0) {
                    // Paso 5: Actualizar estado en entradas_vehiculos_colas a "En Maniobra"
                    $this->repository->repActualizarEstadoEntradasVehiculosColas(
                        $idEntrada,
                        $idEntradaVehiculo,
                        $idAcceso
                    );
                }

                return [
                    'tipo' => 'SUCCESS',
                    'mensaje' => 'Recepción aprobada correctamente',
                    'estado_clave' => $estadoClave,
                    'razon' => $determinacion['razon']
                ];
            } else {
                return [
                    'tipo' => 'ERROR',
                    'mensaje' => $resultado['msg']
                ];
            }
        } catch (Throwable $e) {
            error_log("serAprobarRecepcion: " . $e->getMessage());
            return [
                'tipo' => 'ERROR',
                'mensaje' => 'Error al aprobar recepción',
                'data' => $e->getMessage()
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Eliminar discrepancia (para auto-discrepancias)
    // ─────────────────────────────────────────────────────────────

    public function serEliminarDiscrepancia(
        int $idEmisor,
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idDiscrepancia,
        int $idSecuencia
    ): array {
        try {
            if ($idEntrada <= 0 || $idEntradaVehiculo <= 0 || $idDiscrepancia <= 0 || $idSecuencia <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Parámetros inválidos.'];
            }

            $eliminado = $this->repository->repEliminarDiscrepancia(
                $idEntrada,
                $idEntradaVehiculo,
                $idDiscrepancia,
                $idSecuencia
            );

            if ($eliminado) {
                return ['tipo' => 'SUCCESS', 'mensaje' => 'Discrepancia eliminada correctamente.'];
            }
            return ['tipo' => 'ERROR', 'mensaje' => 'No se encontró la discrepancia o ya fue procesada.'];
        } catch (Throwable $e) {
            error_log("serEliminarDiscrepancia: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al eliminar discrepancia: ' . $e->getMessage()];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Rechazar recepción
    // ─────────────────────────────────────────────────────────────

    public function serRechazarRecepcion(
        int $idEntrada,
        int $idEntradaVehiculo,
        string $descripcion,
        int $idUsuario
    ): array {
        try {
            if ($idEntrada <= 0 || $idEntradaVehiculo <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Parámetros de entrada inválidos.'];
            }
            if (empty(trim($descripcion))) {
                return ['tipo' => 'ERROR', 'mensaje' => 'La descripción del rechazo es requerida.'];
            }
            if ($idUsuario <= 0) {
                return ['tipo' => 'ERROR', 'mensaje' => 'Usuario inválido.'];
            }

            // Buscar estado de rechazo (REC-REJ o REC-CAN como respaldo)
            $idEstado = $this->repository->repObtenerIdEstadoPorClave('REC-REJ');
            if (!$idEstado) {
                $idEstado = $this->repository->repObtenerIdEstadoPorClave('REC-CAN');
            }
            if (!$idEstado) {
                return ['tipo' => 'ERROR', 'mensaje' => 'No se encontró el estado de rechazo en el sistema.'];
            }

            // Actualizar estado de la recepción
            $resultado = $this->repository->repActualizarEstadoRecepcion(
                $idEntrada,
                $idEntradaVehiculo,
                $idEstado
            );

            if (!$resultado['success']) {
                return ['tipo' => 'ERROR', 'mensaje' => $resultado['msg']];
            }

            // Insertar comentario en la tabla comentarios
            $resultadoComentario = $this->repository->repInsertarComentarioRechazo(
                $idEntrada, // id_solicitud es igual a id_entrada
                $descripcion,
                $idUsuario
            );

            if (!$resultadoComentario['success']) {
                error_log("serRechazarRecepcion - Error al insertar comentario: " . $resultadoComentario['msg']);
                // No fallamos la operación completa, solo logueamos el error
            }

            return ['tipo' => 'SUCCESS', 'mensaje' => 'Recepción rechazada correctamente.'];
        } catch (Throwable $e) {
            error_log("serRechazarRecepcion: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al rechazar recepción: ' . $e->getMessage()];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener tipos de contenedores
    // ─────────────────────────────────────────────────────────────

    public function serObtenerTiposContenedores(): array
    {
        try {
            $tipos = $this->repository->repObtenerTiposContenedores();

            if (empty($tipos)) {
                return ['tipo' => 'WARNING', 'data' => [], 'mensaje' => 'No hay tipos de contenedores disponibles'];
            }

            return ['tipo' => 'SUCCESS', 'data' => $tipos];
        } catch (Throwable $e) {
            error_log("serObtenerTiposContenedores: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener tipos de contenedores'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener todos los pies disponibles (independiente del tipo)
    // ─────────────────────────────────────────────────────────────

    public function serObtenerTodosPies(): array
    {
        try {
            $pies = $this->repository->repObtenerTodosPies();

            if (empty($pies)) {
                return ['tipo' => 'WARNING', 'data' => [], 'mensaje' => 'No hay pies disponibles'];
            }

            return ['tipo' => 'SUCCESS', 'data' => $pies];
        } catch (Throwable $e) {
            error_log("serObtenerTodosPies: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener pies'];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener combinaciones válidas tipo + pies
    // ─────────────────────────────────────────────────────────────

    public function serObtenerCombinacionesTipoPies(): array
    {
        try {
            $combinaciones = $this->repository->repObtenerCombinacionesTipoPies();

            if (empty($combinaciones)) {
                return ['tipo' => 'WARNING', 'data' => [], 'mensaje' => 'No hay combinaciones disponibles'];
            }

            return ['tipo' => 'SUCCESS', 'data' => $combinaciones];
        } catch (Throwable $e) {
            error_log("serObtenerCombinacionesTipoPies: " . $e->getMessage());
            return ['tipo' => 'ERROR', 'mensaje' => 'Error al obtener combinaciones'];
        }
    }
    public function serGenerarPdfEir(int $idEmisor, int $idEntrada, int $idVehiculo, array $danos3d)
    {
        try {
            // 1. Consultar a la Base de Datos la información de cabecera
            $datosBD = $this->repository->repObtenerDatosEirPdf($idEntrada, $idVehiculo);

            if (!$datosBD) {
                echo "No se encontraron datos en la BD para esta entrada.";
                return;
            }

            // 2. Limpiar el buffer para que el PDF no se corrompa
            if (ob_get_length()) {
                ob_clean();
            }

            // 3. Requerir el autoload de Composer donde está mPDF
            // IMPORTANTE: Ajusta esta ruta dependiendo de dónde esté tu carpeta 'vendor'
            require_once __DIR__ . '/../../vendor/autoload.php'; 
            
            // Instanciar mPDF
            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'margin_top' => 15,
                'margin_bottom' => 15,
                'margin_left' => 15,
                'margin_right' => 15
            ]);

            // 4. Construir la plantilla HTML y CSS
            $html = '
            <style>
                body {
                    font-family: Arial, sans-serif;
                    color: #333;
                }
                .header-title {
                    text-align: center;
                    font-size: 20px;
                    font-weight: bold;
                    margin-bottom: 20px;
                    padding-bottom: 10px;
                    border-bottom: 2px solid #0056b3;
                }
                .datos-generales {
                    width: 100%;
                    margin-bottom: 30px;
                }
                .datos-generales td {
                    padding: 5px 0;
                    font-size: 13px;
                }
                .label {
                    font-weight: bold;
                    width: 130px;
                }
                .section-title {
                    background-color: #f4f4f4;
                    padding: 8px;
                    font-size: 14px;
                    font-weight: bold;
                    border: 1px solid #ddd;
                    margin-bottom: 10px;
                }
                .tabla-danos {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 12px;
                }
                .tabla-danos th, .tabla-danos td {
                    border: 1px solid #ccc;
                    padding: 8px;
                    text-align: left;
                }
                .tabla-danos th {
                    background-color: #0056b3;
                    color: #fff;
                }
                .sin-danos {
                    font-style: italic;
                    color: #666;
                    font-size: 13px;
                }
            </style>

            <div class="header-title">EQUIPMENT INTERCHANGE RECEIPT (EIR)</div>

            <table class="datos-generales">
                <tr>
                    <td class="label">Folio Entrada:</td>
                    <td>' . $datosBD['id_entrada'] . '</td>
                    <td class="label">Fecha:</td>
                    <td>' . $datosBD['fecha_recepcion'] . '</td>
                </tr>
                <tr>
                    <td class="label">Cliente:</td>
                    <td colspan="3">' . ($datosBD['cliente'] ?? 'N/A') . '</td>
                </tr>
                <tr>
                    <td class="label">Contenedor:</td>
                    <td>' . ($datosBD['numero_contenedor'] ?? 'Sin contenedor') . '</td>
                    <td class="label">Peso Bruto (KG):</td>
                    <td>' . ($datosBD['peso_bruto'] ?? '0.00') . '</td>
                </tr>
            </table>

            <div class="section-title">REGISTRO DE DAÑOS (INSPECCIÓN VISUAL 3D)</div>
            ';

            // 5. Generar la tabla de daños dinámicamente si hay datos del contenedor 3D
            if (!empty($danos3d)) {
                $html .= '
                <table class="tabla-danos">
                    <thead>
                        <tr>
                            <th>Coordenada</th>
                            <th>Cara / Panel</th>
                            <th>Tipo de Daño</th>
                            <th>Severidad</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>';
                
                foreach ($danos3d as $coordenada => $dano) {
                    $html .= '
                        <tr>
                            <td>' . htmlspecialchars($coordenada) . '</td>
                            <td>' . htmlspecialchars(ucfirst($dano['caraId'])) . '</td>
                            <td>' . htmlspecialchars($dano['tipo']) . '</td>
                            <td>' . htmlspecialchars($dano['severidad']) . '</td>
                            <td>' . htmlspecialchars($dano['observaciones']) . '</td>
                        </tr>';
                }
                
                $html .= '
                    </tbody>
                </table>';
            } else {
                $html .= '<p class="sin-danos">El contenedor no presenta daños registrados en la inspección visual.</p>';
            }

            // 6. Inyectar el HTML en mPDF y renderizar
            $mpdf->WriteHTML($html);
            
            // Output('NombreArchivo.pdf', 'I' para abrir en el navegador, 'D' para forzar descarga)
            $nombrePdf = 'EIR_' . ($datosBD['numero_contenedor'] ?? $datosBD['id_entrada']) . '.pdf';
            $mpdf->Output($nombrePdf, \Mpdf\Output\Destination::INLINE);

        } catch (Throwable $e) {
            error_log("Error al generar PDF con mPDF: " . $e->getMessage());
            echo "Ocurrió un error al generar el PDF del EIR. Verifica los logs de tu servidor.";
        }
    }
    
}
