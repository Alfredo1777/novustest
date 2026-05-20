<?php

/**
 * RECEPCIONES REPOSITORY
 * Capa de acceso a datos para recepciones.
 */
class RecepcionesRepository
{
    private PDO $conn;

    public function __construct(PDO $conexion)
    {
        $this->conn = $conexion;
    }

    // ─────────────────────────────────────────────────────────────
    //  Búsqueda de entradas aprobadas (para el datalist)
    // ─────────────────────────────────────────────────────────────

    public function repObtenerEntradasAprobadas(int $idEmisor, string $search): array
    {
        try {
            // Obtener los IDs de los estados que nos interesan
            $sqlEstados = "SELECT id_estado, clave FROM estados 
                          WHERE clave IN ('ENT-VEH-REC', 'ENT-VEH-COL-REC', 'PLC-ACT', 'REC-APR', 'REC-DIS')";
            $stmtEstados = $this->conn->prepare($sqlEstados);
            $stmtEstados->execute();
            $estadosData = $stmtEstados->fetchAll(PDO::FETCH_ASSOC);

            $estadosMap = [];
            foreach ($estadosData as $row) {
                $estadosMap[$row['clave']] = (int) $row['id_estado'];
            }

            $idEstadoVehRec = $estadosMap['ENT-VEH-REC'] ?? null;
            $idEstadoColaRec = $estadosMap['ENT-VEH-COL-REC'] ?? null;
            $idEstadoPlacaAct = $estadosMap['PLC-ACT'] ?? null;
            $idEstadoRecApr = $estadosMap['REC-APR'] ?? null;
            $idEstadoRecDis = $estadosMap['REC-DIS'] ?? null;

            if (!$idEstadoVehRec || !$idEstadoColaRec) {
                error_log("Estados no encontrados: ENT-VEH-REC={$idEstadoVehRec}, ENT-VEH-COL-REC={$idEstadoColaRec}");
                return [];
            }

            $sql = "SELECT
                        e.id_entrada,
                        s.folio,
                        s.id_serie,
                        s.creacion,
                        v.economico,
                        pl.numero          AS placa,
                        p.nombre           AS operador,
                        c.nombre           AS cliente,
                        COALESCE(nav.nombre, CONCAT('Naviera ID: ', COALESCE(e.id_naviera, 'N/A'))) AS naviera,
                        es.clave           AS estado_clave,
                        ev.id_entrada_vehiculo
                    FROM entradas e
                    INNER JOIN solicitudes s
                        ON s.id_solicitud = e.id_entrada
                       AND s.id_emisor    = ?
                    INNER JOIN entradas_vehiculos ev
                        ON ev.id_entrada  = e.id_entrada
                       AND ev.id_estado   = ?
                    INNER JOIN entradas_vehiculos_colas evc
                        ON evc.id_entrada = e.id_entrada
                       AND evc.id_entrada_vehiculo = ev.id_entrada_vehiculo
                       AND evc.id_estado  = ?
                    LEFT JOIN vehiculos v
                        ON v.id_vehiculo  = ev.id_vehiculo
                    LEFT JOIN placas pl
                        ON pl.id_vehiculo = v.id_vehiculo
                       AND pl.id_estado   = ?
                    LEFT JOIN personal p
                        ON p.id_personal  = ev.id_personal
                    LEFT JOIN estados es
                        ON es.id_estado   = s.id_estado
                    LEFT JOIN clientes c
                        ON c.id_cliente   = e.id_cliente
                    LEFT JOIN navieras nav
                        ON nav.id_naviera = e.id_naviera
                    WHERE NOT EXISTS (
                        SELECT 1 FROM recepciones rec
                        WHERE rec.id_entrada = e.id_entrada
                        AND rec.id_entrada_vehiculo = ev.id_entrada_vehiculo
                        AND rec.id_estado IN (?, ?)
                    )";

            $params = [
                $idEmisor,
                $idEstadoVehRec,
                $idEstadoColaRec,
                $idEstadoPlacaAct,
                $idEstadoRecApr,
                $idEstadoRecDis
            ];

            if ($search !== '') {
                $sql .= " AND (
                    CONCAT(COALESCE(s.id_serie,''), COALESCE(s.folio,'')) LIKE ?
                    OR COALESCE(v.economico, '')  LIKE ?
                    OR COALESCE(pl.numero,  '')   LIKE ?
                    OR COALESCE(p.nombre,   '')   LIKE ?
                )";
                $like     = '%' . $search . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $sql .= " ORDER BY s.creacion DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerEntradasAprobadas: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Detalle completo de la entrada (header + datos generales)
    // ─────────────────────────────────────────────────────────────

    public function repObtenerDetalleEntrada(int $idEmisor, int $idEntrada, int $idEntradaVehiculo): array
    {
        try {
            // Obtener id_estado para PLC-ACT
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'PLC-ACT' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstadoPlacaAct = $estadoRow ? (int) $estadoRow['id_estado'] : 0;

            $sql = "SELECT
                        e.id_entrada,
                        s.folio,
                        s.serie,
                        c.nombre AS cliente,
                        COALESCE(nav.nombre, CONCAT('Naviera ID: ', COALESCE(e.id_naviera, 'N/A'))) AS naviera,
                        ev.id_entrada_vehiculo,
                        v.id_vehiculo,
                        v.economico,
                        pl.numero AS placa,
                        p.id_personal,
                        p.nombre AS operador,
                        ev.fecha_cita,
                        evc.turno
                    FROM entradas e
                    INNER JOIN solicitudes s
                        ON s.id_solicitud = e.id_entrada
                    AND s.id_emisor = ?
                    INNER JOIN entradas_vehiculos ev
                        ON ev.id_entrada = e.id_entrada
                    AND ev.id_entrada_vehiculo = ?
                    INNER JOIN entradas_vehiculos_colas evc
                        ON evc.id_entrada = e.id_entrada
                    AND evc.id_entrada_vehiculo = ev.id_entrada_vehiculo
                    AND evc.id_estado = estados.id_estado('ENT-VEH-COL-REC')
                    LEFT JOIN vehiculos v
                        ON v.id_vehiculo = ev.id_vehiculo
                    LEFT JOIN placas pl
                        ON pl.id_vehiculo = v.id_vehiculo
                    AND pl.id_estado = ?
                    LEFT JOIN personal p
                        ON p.id_personal = ev.id_personal
                    LEFT JOIN clientes c
                        ON c.id_cliente = e.id_cliente
                    LEFT JOIN navieras nav
                        ON nav.id_naviera = e.id_naviera
                    WHERE e.id_entrada = ?
                    LIMIT 1;";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$idEmisor, $idEntradaVehiculo, $idEstadoPlacaAct, $idEntrada]);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
            error_log("repObtenerDetalleEntrada: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Lista de cargas de una entrada (panel lateral)
    // ─────────────────────────────────────────────────────────────

    public function repObtenerCargasEntrada(int $idEmisor, int $idEntrada, int $idEntradaVehiculo = 0): array
    {
        try {
            // Obtener id_estado para CAR-PEN
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'CAR-PEN' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstadoCarPen = $estadoRow ? (int) $estadoRow['id_estado'] : 0;

            $sql = "SELECT
                        c.id_carga,
                        CONCAT(c.folio_año, '-', LPAD(c.folio_consecutivo, 4, '0')) AS folio_carga,
                        ct.descripcion                                               AS tipo_carga,
                        ct.clave                                                     AS tipo_carga_clave,
                        COUNT(DISTINCT cm.id_carga_mercancia)                        AS num_mercancias,
                        MAX(CASE WHEN cc.id_carga_contenedor IS NOT NULL THEN 1 ELSE 0 END) AS tiene_contenedor
                    FROM cargas c
                    INNER JOIN cargas_tipos ct
                        ON ct.id_carga_tipo = c.id_carga_tipo
                    INNER JOIN entradas_vehiculos_cargas evc
                        ON evc.id_carga = c.id_carga
                    INNER JOIN entradas_vehiculos ev
                        ON ev.id_entrada_vehiculo = evc.id_entrada_vehiculo
                    LEFT  JOIN cargas_mercancias cm
                        ON cm.id_carga_entra = c.id_carga
                    LEFT  JOIN cargas_contenedores cc
                        ON cc.id_carga_contenedor = c.id_carga
                    WHERE ev.id_entrada = ?
                      AND c.id_emisor   = ?
                      AND c.id_estado   = ?";

            $params = [$idEntrada, $idEmisor, $idEstadoCarPen];

            // Si se proporciona id_entrada_vehiculo, filtrar solo por ese vehículo
            if ($idEntradaVehiculo > 0) {
                $sql .= " AND ev.id_entrada_vehiculo = ?";
                $params[] = $idEntradaVehiculo;
            }

            $sql .= " GROUP BY
                        c.id_carga,
                        c.folio_año,
                        c.folio_consecutivo,
                        ct.descripcion,
                        ct.clave
                    ORDER BY c.folio_consecutivo DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerCargasEntrada: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Detalle de una carga (contenedor o carga suelta)
    // ─────────────────────────────────────────────────────────────

    public function repObtenerDetalleCarga(int $idEmisor, int $idCarga): array
    {
        try {
            // Obtener IDs de estados directamente con una sola consulta
            $sqlEstados = "SELECT id_estado, clave FROM estados WHERE clave IN ('PLC-ACT', 'CAR-PEN')";
            $stmtEstados = $this->conn->prepare($sqlEstados);
            $stmtEstados->execute();
            $estadosData = $stmtEstados->fetchAll(PDO::FETCH_ASSOC);

            $idEstadoPlacaAct = null;
            $idEstadoCarPen = null;

            foreach ($estadosData as $row) {
                if ($row['clave'] === 'PLC-ACT') {
                    $idEstadoPlacaAct = (int) $row['id_estado'];
                } elseif ($row['clave'] === 'CAR-PEN') {
                    $idEstadoCarPen = (int) $row['id_estado'];
                }
            }

            // Validar que ambos estados existan
            if (!$idEstadoPlacaAct || !$idEstadoCarPen) {
                error_log("Estados no encontrados: PLC-ACT={$idEstadoPlacaAct}, CAR-PEN={$idEstadoCarPen}");
                return [];
            }

            // Datos base de la carga con información del vehículo y operador
            $sqlCarga = "SELECT
                            c.id_carga,
                            CONCAT(c.folio_año, '-', LPAD(c.folio_consecutivo, 4, '0')) AS folio,
                            ct.descripcion AS tipo_carga,
                            ct.clave       AS tipo_carga_clave,
                            v.economico,
                            pl.numero      AS placa,
                            p.nombre       AS operador,
                            p.rfc          AS operador_rfc,
                            e.nombre       AS estado,
                            c.creacion
                        FROM cargas c
                        INNER JOIN cargas_tipos ct ON c.id_carga_tipo = ct.id_carga_tipo
                        INNER JOIN entradas_vehiculos_cargas evc ON c.id_carga = evc.id_carga
                        INNER JOIN entradas_vehiculos ev ON evc.id_entrada_vehiculo = ev.id_entrada_vehiculo
                        LEFT JOIN vehiculos v ON ev.id_vehiculo = v.id_vehiculo
                        LEFT JOIN placas pl ON v.id_vehiculo = pl.id_vehiculo AND pl.id_estado = :idEstadoPlaca
                        LEFT JOIN personal p ON ev.id_personal = p.id_personal
                        LEFT JOIN estados e ON c.id_estado = e.id_estado
                        WHERE c.id_carga = :idCarga
                          AND c.id_emisor = :idEmisor
                          AND c.id_estado = :idEstadoCarga";

            $stmt = $this->conn->prepare($sqlCarga);
            $stmt->bindParam(':idCarga', $idCarga, PDO::PARAM_INT);
            $stmt->bindParam(':idEmisor', $idEmisor, PDO::PARAM_INT);
            $stmt->bindParam(':idEstadoPlaca', $idEstadoPlacaAct, PDO::PARAM_INT);
            $stmt->bindParam(':idEstadoCarga', $idEstadoCarPen, PDO::PARAM_INT);
            $stmt->execute();
            $carga = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$carga) {
                error_log("Carga no encontrada: idCarga={$idCarga}, idEmisor={$idEmisor}");
                return [];
            }
        } catch (PDOException $e) {
            error_log("Error en consulta de carga: " . $e->getMessage());
            throw new Exception("Error al obtener datos de carga: " . $e->getMessage());
        }

        try {
            // Obtener contenedor asociado a la carga con detalles completos
            $sqlContenedor = "SELECT
                            cc.id_carga_contenedor,
                            con.id_contenedor_dimension,
                            con.numero       AS num_contenedor,
                            cd.nombre        AS dimension,
                            cd.pies,
                            cd.abreviatura,
                            cd.peso_tara,
                            cd.peso_bruto_maximo,
                            cc.peso_bruto,
                            con.id_naviera,
                            n.nombre         AS naviera_nombre,
                            n.apodo          AS naviera_apodo
                        FROM cargas_contenedores cc
                        INNER JOIN contenedores con ON cc.id_contenedor = con.id_contenedor
                        INNER JOIN contenedores_dimensiones cd ON con.id_contenedor_dimension = cd.id_contenedor_dimension
                        LEFT JOIN navieras n ON con.id_naviera = n.id_naviera
                        WHERE cc.id_carga_contenedor = :idCarga";

            $stmt = $this->conn->prepare($sqlContenedor);
            $stmt->bindParam(':idCarga', $idCarga, PDO::PARAM_INT);
            $stmt->execute();
            $contenedor = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($contenedor) {
                $carga['contenedor'] = $contenedor;

                // Obtener sellos asociados al contenedor
                $sqlSellos = "SELECT
                            id_sello,
                            id_carga_contenedor,
                            id_usuario,
                            creacion,
                            id_estado
                        FROM sellos
                        WHERE id_carga_contenedor = :idCargaContenedor
                        ORDER BY creacion ASC";

                $stmt = $this->conn->prepare($sqlSellos);
                $stmt->bindParam(':idCargaContenedor', $contenedor['id_carga_contenedor'], PDO::PARAM_INT);
                $stmt->execute();
                $sellos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $carga['contenedor']['sellos'] = $sellos;
            }
        } catch (PDOException $e) {
            error_log("Error en consulta de contenedor: " . $e->getMessage());
            // No lanzamos excepción aquí, el contenedor es opcional
        }

        try {
            // Obtener mercancías con información completa
            $sqlMercancias = "SELECT
                            cm.id_carga_mercancia,
                            cm.marcas,
                            cm.descripcion          AS descripcion_carga,
                            m.id_mercancia,
                            m.descripcion,
                            m.fragil,
                            m.liquida,
                            m.peligrosa,
                            m.perecedera,
                            m.id_producto_sat,
                            cm.id_unidad_medida,
                            um.nombre               AS unidad_nombre,
                            um.clave                AS unidad_clave,
                            um.descripcion          AS unidad_descripcion,
                            cm.id_material_peligroso,
                            mp.descripcion          AS material_peligroso,
                            cmov.cantidad_manifestada,
                            cmov.cantidad_recibida,
                            cmov.peso_manifestado,
                            cmov.peso_recibido,
                            sp.clave_producto       AS clave_sat_producto,
                            sp.descripcion          AS sat_producto_descripcion
                        FROM cargas_mercancias cm
                        INNER JOIN mercancias m ON m.id_mercancia = cm.id_mercancia
                        INNER JOIN unidades_medidas um ON um.id_unidad_medida = cm.id_unidad_medida
                        LEFT JOIN materiales_peligrosos mp ON mp.id_material_peligroso = cm.id_material_peligroso
                        LEFT JOIN cargas_movimientos cmov ON cm.id_carga_mercancia = cmov.id_carga_mercancia
                        LEFT JOIN sat_productos sp ON m.id_producto_sat = sp.id_producto
                        WHERE cm.id_carga_entra = :idCarga
                        ORDER BY cm.id_carga_mercancia ASC";

            $stmt = $this->conn->prepare($sqlMercancias);
            $stmt->bindParam(':idCarga', $idCarga, PDO::PARAM_INT);
            $stmt->execute();
            $mercancias = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $carga['mercancias'] = $mercancias;
        } catch (PDOException $e) {
            error_log("Error en consulta de mercancías: " . $e->getMessage());
            throw new Exception("Error al obtener mercancías: " . $e->getMessage());
        }

        return $carga;
    }

    public function repObtenerDiscrepancias(int $idEmisor, string $campoCodigo = ''): array
    {
        try {
            // Obtener id_estado para DIS-ACT
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'DIS-ACT' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstadoDisAct = $estadoRow ? (int) $estadoRow['id_estado'] : 0;

            if ($campoCodigo !== '') {
                $sql = "SELECT d.id_discrepancia, d.nombre 
                        FROM discrepancias d
                        INNER JOIN discrepancias_campos dc
                            ON d.id_discrepancia_campo = dc.id_discrepancia_campo
                        WHERE d.id_emisor = :idEmisor 
                        AND d.id_estado = :idEstado
                        AND dc.campo_codigo = :campoCodigo
                        ORDER BY d.nombre ASC";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(':idEmisor', $idEmisor, PDO::PARAM_INT);
                $stmt->bindParam(':idEstado', $idEstadoDisAct, PDO::PARAM_INT);
                $stmt->bindParam(':campoCodigo', $campoCodigo, PDO::PARAM_STR);
            } else {
                $sql = "SELECT id_discrepancia, nombre 
                        FROM discrepancias 
                        WHERE id_emisor = :idEmisor 
                        AND id_estado = :idEstado
                        ORDER BY nombre ASC";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(':idEmisor', $idEmisor, PDO::PARAM_INT);
                $stmt->bindParam(':idEstado', $idEstadoDisAct, PDO::PARAM_INT);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerDiscrepancias: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene las discrepancias guardadas para una recepción específica
     */
    public function repObtenerDiscrepanciasGuardadas(
        int $idEmisor,
        int $idEntrada,
        int $idEntradaVehiculo = 0
    ): array {
        try {
            // Obtener id_estado para REC-DIS-PEN
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'REC-DIS-PEN' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstado = $estadoRow ? (int) $estadoRow['id_estado'] : 0;

            $sql = "SELECT 
                        rd.id_secuencia,
                        rd.id_entrada,
                        rd.id_entrada_vehiculo,
                        rd.id_discrepancia,
                        d.nombre as descripcion_discrepancia,
                        d.severidad,
                        rd.dato_manifestado,
                        rd.dato_recibido,
                        rd.observaciones,
                        rd.creacion,
                        rd.actualizacion
                    FROM recepciones_discrepancias rd
                    INNER JOIN discrepancias d ON rd.id_discrepancia = d.id_discrepancia
                    WHERE rd.id_entrada = :idEntrada
                    AND rd.id_estado = :idEstado";

            if ($idEntradaVehiculo > 0) {
                $sql .= " AND rd.id_entrada_vehiculo = :idEntradaVehiculo";
            }

            $sql .= " ORDER BY rd.creacion DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEstado', $idEstado, PDO::PARAM_INT);

            if ($idEntradaVehiculo > 0) {
                $stmt->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerDiscrepanciasGuardadas: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene discrepancias específicas de una carga con severidad
     * Busca en recepciones_discrepancias y trae la severidad de discrepancias
     */
    public function repObtenerDiscrepanciasCarga(
        int $idEmisor,
        int $idCarga,
        int $idEntrada
    ): array {
        try {
            // Obtener id_estado para REC-DIS-PEN
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'REC-DIS-PEN' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstado = $estadoRow ? (int) $estadoRow['id_estado'] : 0;

            $sql = "SELECT 
                        rd.id_secuencia,
                        rd.id_entrada,
                        rd.id_entrada_vehiculo,
                        rd.id_discrepancia,
                        d.nombre as descripcion_discrepancia,
                        d.severidad,
                        rd.dato_manifestado,
                        rd.dato_recibido,
                        rd.observaciones,
                        rd.creacion
                    FROM recepciones_discrepancias rd
                    INNER JOIN discrepancias d ON rd.id_discrepancia = d.id_discrepancia
                    WHERE rd.id_entrada = :idEntrada
                    AND rd.id_estado = :idEstado
                    ORDER BY rd.creacion DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEstado', $idEstado, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerDiscrepanciasCarga: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Crear recepción (cuando se selecciona unidad del datalist)
    // ─────────────────────────────────────────────────────────────

    public function repCrearRecepcion(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idUsuario
    ): array {
        $tag = "[repCrearRecepcion] entrada=$idEntrada veh=$idEntradaVehiculo usr=$idUsuario";

        try {
            // ── PASO 1: Verificar si ya existe ───────────────────────
            error_log("$tag | PASO 1: Verificando si ya existe recepción...");

            $sqlCheck = "SELECT id_entrada FROM recepciones 
                     WHERE id_entrada = :idEntrada 
                     AND id_entrada_vehiculo = :idEntradaVehiculo";
            $stmtCheck = $this->conn->prepare($sqlCheck);
            $stmtCheck->bindParam(':idEntrada',          $idEntrada,          PDO::PARAM_INT);
            $stmtCheck->bindParam(':idEntradaVehiculo',  $idEntradaVehiculo,  PDO::PARAM_INT);
            $stmtCheck->execute();
            $existe = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existe) {
                error_log("$tag | PASO 1: Ya existe, retornando existente.");
                return [
                    'tipo'                => 'SUCCESS',
                    'id_entrada'          => $idEntrada,
                    'id_entrada_vehiculo' => $idEntradaVehiculo,
                    'estatus'             => 'existente',
                    'mensaje'             => 'Recepción ya existe',
                ];
            }

            error_log("$tag | PASO 1: No existe, procediendo a crear.");

            // ── PASO 2: Obtener id_acceso ─────────────────────────────
            error_log("$tag | PASO 2: Buscando id_acceso en entradas_vehiculos_colas...");

            $sqlAcceso = "SELECT id_acceso FROM entradas_vehiculos_colas 
                      WHERE id_entrada = :idEntrada 
                      AND id_entrada_vehiculo = :idEntradaVehiculo 
                      ORDER BY turno DESC LIMIT 1";
            $stmtAcceso = $this->conn->prepare($sqlAcceso);
            $stmtAcceso->bindParam(':idEntrada',         $idEntrada,         PDO::PARAM_INT);
            $stmtAcceso->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmtAcceso->execute();
            $accesoRow = $stmtAcceso->fetch(PDO::FETCH_ASSOC);
            $idAcceso  = $accesoRow ? (int) $accesoRow['id_acceso'] : 0;

            error_log("$tag | PASO 2: id_acceso=$idAcceso" . ($idAcceso === 0 ? " ⚠️ No se encontró acceso, usando 0" : ""));

            // ── PASO 3: Verificar que el estado REC-PRC existe ───────
            error_log("$tag | PASO 3: Verificando que estado REC-PRC existe...");

            $sqlEstado = "SELECT estados.id_estado('REC-PRC') AS id_estado";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstado  = $estadoRow ? $estadoRow['id_estado'] : null;

            error_log("$tag | PASO 3: id_estado REC-PRC = " . var_export($idEstado, true));

            if ($idEstado === null) {
                error_log("$tag | PASO 3: ❌ Estado REC-PRC no existe en catálogo.");
                return [
                    'tipo'    => 'ERROR',
                    'estatus' => 'estado_no_encontrado',
                    'mensaje' => "El estado 'REC-PRC' no existe en el catálogo de estados. Ejecuta el INSERT correspondiente.",
                ];
            }

            // ── PASO 4: Insertar recepción ────────────────────────────
            error_log("$tag | PASO 4: Insertando recepción con id_acceso=$idAcceso, id_estado=$idEstado...");

            $sql = "INSERT INTO recepciones (
                    id_entrada,
                    id_entrada_vehiculo,
                    id_acceso,
                    id_usuario,
                    id_estado,
                    creacion,
                    actualizacion
                ) VALUES (
                    :idEntrada,
                    :idEntradaVehiculo,
                    :idAcceso,
                    :idUsuario,
                    :idEstado,
                    NOW(),
                    NOW()
                )";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada',          $idEntrada,         PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo',  $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->bindParam(':idAcceso',           $idAcceso,          PDO::PARAM_INT);
            $stmt->bindParam(':idUsuario',          $idUsuario,         PDO::PARAM_INT);
            $stmt->bindParam(':idEstado',           $idEstado,          PDO::PARAM_INT);
            $stmt->execute();
            $this->conn->commit(); // Asegura que el INSERT se guarde antes de verificar rowCount

            $filas = $stmt->rowCount();
            error_log("$tag | PASO 4: rowCount=$filas");

            if ($filas === 0) {
                error_log("$tag | PASO 4: INSERT no afectó ninguna fila.");
                return [
                    'tipo'    => 'ERROR',
                    'estatus' => 'insert_sin_efecto',
                    'mensaje' => 'El INSERT no afectó ninguna fila. Revisa constraints y logs de MySQL.',
                ];
            }

            error_log("$tag | PASO 4: Recepción creada correctamente.");
            return [
                'tipo'                => 'SUCCESS',
                'id_entrada'          => $idEntrada,
                'id_entrada_vehiculo' => $idEntradaVehiculo,
                'id_acceso'           => $idAcceso,
                'estatus'             => 'creada',
                'mensaje'             => 'Recepción creada exitosamente',
            ];
        } catch (Throwable $e) {
            error_log("$tag | ❌ EXCEPCIÓN: " . $e->getMessage());
            error_log("$tag | Trace: " . $e->getTraceAsString());
            return [
                'tipo'    => 'ERROR',
                'estatus' => 'excepcion',
                'mensaje' => $e->getMessage(),
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Guardar discrepancia (reporte de problemas en recepción)
    // ─────────────────────────────────────────────────────────────

    public function repGuardarDiscrepancia(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idDiscrepancia,
        string $datoManifestado,
        string $datoRecibido,
        string $observaciones,
        int $idUsuarioReporta
    ): ?array {
        try {
            // Obtener id_estado para REC-DIS-PEN
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'REC-DIS-PEN' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);
            $idEstado = $estadoRow ? (int) $estadoRow['id_estado'] : null;

            if (!$idEstado) {
                throw new Exception("Estado 'REC-DIS-PEN' no encontrado en la tabla de estados");
            }

            // Obtener el siguiente id_secuencia para esta combinación
            $sqlSecuencia = "SELECT COALESCE(MAX(id_secuencia), 0) + 1 AS siguiente
                            FROM recepciones_discrepancias
                            WHERE id_entrada = :idEntrada
                            AND id_entrada_vehiculo = :idEntradaVehiculo
                            AND id_discrepancia = :idDiscrepancia";
            $stmtSeq = $this->conn->prepare($sqlSecuencia);
            $stmtSeq->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmtSeq->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmtSeq->bindParam(':idDiscrepancia', $idDiscrepancia, PDO::PARAM_INT);
            $stmtSeq->execute();
            $rowSeq = $stmtSeq->fetch(PDO::FETCH_ASSOC);
            $idSecuencia = (int) ($rowSeq['siguiente'] ?? 1);

            // Insertar la discrepancia
            $sql = "INSERT INTO recepciones_discrepancias (
                        id_entrada,
                        id_entrada_vehiculo,
                        id_discrepancia,
                        id_secuencia,
                        dato_manifestado,
                        dato_recibido,
                        observaciones,
                        url_evidencia,
                        id_usuario_reporta,
                        id_estado,
                        creacion,
                        actualizacion
                    ) VALUES (
                        :idEntrada,
                        :idEntradaVehiculo,
                        :idDiscrepancia,
                        :idSecuencia,
                        :datoManifestado,
                        :datoRecibido,
                        :observaciones,
                        NULL,
                        :idUsuarioReporta,
                        :idEstado,
                        NOW(),
                        NOW()
                    )";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->bindParam(':idDiscrepancia', $idDiscrepancia, PDO::PARAM_INT);
            $stmt->bindParam(':idSecuencia', $idSecuencia, PDO::PARAM_INT);
            $stmt->bindParam(':datoManifestado', $datoManifestado, PDO::PARAM_STR);
            $stmt->bindParam(':datoRecibido', $datoRecibido, PDO::PARAM_STR);
            $stmt->bindParam(':observaciones', $observaciones, PDO::PARAM_STR);
            $stmt->bindParam(':idUsuarioReporta', $idUsuarioReporta, PDO::PARAM_INT);
            $stmt->bindParam(':idEstado', $idEstado, PDO::PARAM_INT);

            if ($stmt->execute()) {
                $this->conn->commit();

                return [
                    'id_secuencia' => $idSecuencia,
                    'mensaje' => 'Discrepancia guardada exitosamente',
                ];
            }
            return null;
        } catch (Throwable $e) {
            error_log("repGuardarDiscrepancia: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener permisos del usuario
    // ─────────────────────────────────────────────────────────────

    public function repObtenerPermisosUsuario(int $idUsuario): array
    {
        try {
            $sql = "SELECT 
                        p.discrepancias AS tiene_permiso
                    FROM permisos p
                    LEFT JOIN usuarios u ON p.id_usuario = u.id_usuario
                    WHERE u.id_usuario = :idUsuario AND p.discrepancias = 1;";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return [
                'tiene_permiso_discrepancias' => ($result && $result['tiene_permiso'] !== null) ? 1 : 0
            ];
        } catch (Throwable $e) {
            error_log("repObtenerPermisosUsuario: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Autorizar/Rechazar discrepancia
    // ─────────────────────────────────────────────────────────────

    public function repAutorizarDiscrepancia(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idDiscrepancia,
        int $idSecuencia,
        string $accion,
        int $idUsuarioSupervisor
    ): array {
        try {
            // Mapeo de acciones a estados
            $estadosMap = [
                'autorizar_media' => 'REC-DIS-AUR',
                'autorizar_alta' => 'REC-DIS-AUC',
                'rechazar' => 'REC-DIS-REJ',
                'informativa' => 'REC-DIS-INF',
            ];

            $claveEstado = $estadosMap[$accion] ?? null;
            if (!$claveEstado) {
                return ['success' => false, 'msg' => 'Acción no válida'];
            }

            // Obtener el ID del estado
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = :clave LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->bindParam(':clave', $claveEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);

            if (!$estadoRow) {
                return ['success' => false, 'msg' => 'Estado no encontrado'];
            }

            $idEstado = (int)$estadoRow['id_estado'];

            // Actualizar la discrepancia por la llave primaria compuesta
            $sql = "UPDATE recepciones_discrepancias 
                    SET id_estado = :id_estado, 
                        id_usuario_autoriza = :id_usuario_autoriza,
                        resolucion_fecha = NOW()
                    WHERE id_entrada = :id_entrada
                    AND id_entrada_vehiculo = :id_entrada_vehiculo
                    AND id_discrepancia = :id_discrepancia
                    AND id_secuencia = :id_secuencia";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_entrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':id_entrada_vehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->bindParam(':id_discrepancia', $idDiscrepancia, PDO::PARAM_INT);
            $stmt->bindParam(':id_secuencia', $idSecuencia, PDO::PARAM_INT);
            $stmt->bindParam(':id_estado', $idEstado, PDO::PARAM_INT);
            $stmt->bindParam(':id_usuario_autoriza', $idUsuarioSupervisor, PDO::PARAM_INT);
            $stmt->execute();
            $this->conn->commit();
            $filas = $stmt->rowCount();
            if ($filas === 0) {
                return ['success' => false, 'msg' => 'Discrepancia no encontrada o ya fue procesada'];
            }

            return ['success' => true, 'msg' => 'Discrepancia actualizada'];
        } catch (Throwable $e) {
            error_log("repAutorizarDiscrepancia: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener estados únicos de discrepancias de una recepción
    // ─────────────────────────────────────────────────────────────

    public function repObtenerEstadosDiscrepancias(int $idEntrada, int $idEntradaVehiculo): array
    {
        try {
            $sql = "SELECT DISTINCT 
                        e.id_estado,
                        e.clave
                    FROM recepciones_discrepancias rd
                    INNER JOIN estados e ON rd.id_estado = e.id_estado
                    WHERE rd.id_entrada = :idEntrada
                    AND rd.id_entrada_vehiculo = :idEntradaVehiculo";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerEstadosDiscrepancias: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Actualizar estado de la recepción
    // ─────────────────────────────────────────────────────────────

    public function repActualizarEstadoRecepcion(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idEstado
    ): array {
        try {
            $sql = "UPDATE recepciones 
                    SET id_estado = :idEstado,
                        actualizacion = NOW()
                    WHERE id_entrada = :idEntrada
                    AND id_entrada_vehiculo = :idEntradaVehiculo";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEstado', $idEstado, PDO::PARAM_INT);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->execute();
            $this->conn->commit();
            $rowsAffected = $stmt->rowCount();

            if ($rowsAffected > 0) {
                return [
                    'success' => true,
                    'msg' => 'Estado de recepción actualizado correctamente',
                    'rowsAffected' => $rowsAffected
                ];
            } else {
                return [
                    'success' => false,
                    'msg' => 'No se encontró la recepción para actualizar',
                    'data' => []
                ];
            }
        } catch (Throwable $e) {
            error_log("repActualizarEstadoRecepcion: " . $e->getMessage());
            return [
                'success' => false,
                'msg' => 'Error al actualizar estado de recepción',
                'error' => $e->getMessage()
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener ID de estado por clave
    // ─────────────────────────────────────────────────────────────

    public function repObtenerIdEstadoPorClave(string $clave): ?int
    {
        try {
            $sql = "SELECT id_estado FROM estados WHERE clave = :clave";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':clave', $clave, PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? (int) $result['id_estado'] : null;
        } catch (Throwable $e) {
            error_log("repObtenerIdEstadoPorClave: " . $e->getMessage());
            return null;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Eliminar discrepancia (DELETE físico)
    // ─────────────────────────────────────────────────────────────

    public function repEliminarDiscrepancia(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idDiscrepancia,
        int $idSecuencia
    ): bool {
        try {
            $sql = "DELETE FROM recepciones_discrepancias
                    WHERE id_entrada           = :idEntrada
                      AND id_entrada_vehiculo  = :idEntradaVehiculo
                      AND id_discrepancia      = :idDiscrepancia
                      AND id_secuencia         = :idSecuencia";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada',          $idEntrada,          PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo',  $idEntradaVehiculo,  PDO::PARAM_INT);
            $stmt->bindParam(':idDiscrepancia',     $idDiscrepancia,     PDO::PARAM_INT);
            $stmt->bindParam(':idSecuencia',        $idSecuencia,        PDO::PARAM_INT);
            $stmt->execute();
            $this->conn->commit();

            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            error_log("repEliminarDiscrepancia: " . $e->getMessage());
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener ID de acceso de una recepción
    // ─────────────────────────────────────────────────────────────

    public function repObtenerIdAccesoRecepcion(int $idEntrada, int $idEntradaVehiculo): int
    {
        try {
            $sql = "SELECT id_acceso FROM recepciones 
                    WHERE id_entrada = :idEntrada
                    AND id_entrada_vehiculo = :idEntradaVehiculo
                    LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? (int) $result['id_acceso'] : 0;
        } catch (Throwable $e) {
            error_log("repObtenerIdAccesoRecepcion: " . $e->getMessage());
            return 0;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Actualizar estado de entradas_vehiculos_colas a "En Maniobra"
    // ─────────────────────────────────────────────────────────────

    public function repActualizarEstadoEntradasVehiculosColas(
        int $idEntrada,
        int $idEntradaVehiculo,
        int $idAcceso
    ): array {
        try {
            // Obtener el ID del estado "En Maniobra" (ENT-VEH-COL-MAN)
            $sqlEstado = "SELECT id_estado FROM estados WHERE clave = 'ENT-VEH-COL-MAN' LIMIT 1";
            $stmtEstado = $this->conn->prepare($sqlEstado);
            $stmtEstado->execute();
            $estadoRow = $stmtEstado->fetch(PDO::FETCH_ASSOC);

            if (!$estadoRow) {
                return [
                    'success' => false,
                    'msg' => 'Estado ENT-VEH-COL-MAN no encontrado'
                ];
            }

            $idEstado = (int) $estadoRow['id_estado'];

            // Actualizar el estado
            $sql = "UPDATE entradas_vehiculos_colas 
                    SET id_estado = :idEstado,
                        actualizacion = NOW()
                    WHERE id_entrada = :idEntrada
                    AND id_entrada_vehiculo = :idEntradaVehiculo
                    AND id_acceso = :idAcceso";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idEstado', $idEstado, PDO::PARAM_INT);
            $stmt->bindParam(':idEntrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':idEntradaVehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->bindParam(':idAcceso', $idAcceso, PDO::PARAM_INT);
            $stmt->execute();
            $this->conn->commit();

            $rowsAffected = $stmt->rowCount();
            return [
                'success' => true,
                'msg' => 'Estado de entradas_vehiculos_colas actualizado',
                'rowsAffected' => $rowsAffected
            ];
        } catch (Throwable $e) {
            error_log("repActualizarEstadoEntradasVehiculosColas: " . $e->getMessage());
            return [
                'success' => false,
                'msg' => 'Error al actualizar estado',
                'error' => $e->getMessage()
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Insertar comentario de rechazo
    // ─────────────────────────────────────────────────────────────

    public function repInsertarComentarioRechazo(
        int $idSolicitud,
        string $comentario,
        int $idUsuario
    ): array {
        try {
            $proceso = 'Rechazado';

            // Obtener el próximo id_comentario para esta solicitud y proceso
            $sqlMax = "SELECT COALESCE(MAX(id_comentario), 0) + 1 AS siguiente_id 
                       FROM comentarios 
                       WHERE id_solicitud = :idSolicitud 
                       AND proceso = :proceso";

            $stmtMax = $this->conn->prepare($sqlMax);
            $stmtMax->bindParam(':idSolicitud', $idSolicitud, PDO::PARAM_INT);
            $stmtMax->bindParam(':proceso', $proceso, PDO::PARAM_STR);
            $stmtMax->execute();
            $resultMax = $stmtMax->fetch(PDO::FETCH_ASSOC);
            $idComentario = (int) $resultMax['siguiente_id'];

            // Insertar el comentario
            $sqlInsert = "INSERT INTO comentarios (
                            id_solicitud, 
                            proceso, 
                            id_comentario, 
                            id_comentario_padre, 
                            comentario, 
                            id_usuario, 
                            creacion                          
                            ) VALUES (
                            :idSolicitud,
                            :proceso,
                            :idComentario,
                            NULL,
                            :comentario,
                            :idUsuario,
                            NOW()                          
                            )";

            $stmtInsert = $this->conn->prepare($sqlInsert);
            $stmtInsert->bindParam(':idSolicitud', $idSolicitud, PDO::PARAM_INT);
            $stmtInsert->bindParam(':proceso', $proceso, PDO::PARAM_STR);
            $stmtInsert->bindParam(':idComentario', $idComentario, PDO::PARAM_INT);
            $stmtInsert->bindParam(':comentario', $comentario, PDO::PARAM_STR);
            $stmtInsert->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);
            $stmtInsert->execute();
            $this->conn->commit();

            return [
                'success' => true,
                'msg' => 'Comentario insertado correctamente',
                'id_comentario' => $idComentario
            ];
        } catch (Throwable $e) {
            error_log("repInsertarComentarioRechazo: " . $e->getMessage());
            return [
                'success' => false,
                'msg' => 'Error al insertar comentario',
                'error' => $e->getMessage()
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Insertar en bitácoras
    // ─────────────────────────────────────────────────────────────

    public function repInsertarBitacora(
        int $idSolicitud,
        int $idUsuario,
        ?int $idEstadoViejo,
        int $idEstadoNuevo
    ): array {
        try {
            // Obtener el próximo id_bitacora para esta solicitud
            $sqlMax = "SELECT COALESCE(MAX(id_bitacora), 0) + 1 AS siguiente_id 
                       FROM bitacoras 
                       WHERE id_solicitud = :idSolicitud";

            $stmtMax = $this->conn->prepare($sqlMax);
            $stmtMax->bindParam(':idSolicitud', $idSolicitud, PDO::PARAM_INT);
            $stmtMax->execute();
            $resultMax = $stmtMax->fetch(PDO::FETCH_ASSOC);
            $idBitacora = (int) $resultMax['siguiente_id'];

            // Insertar en bitácoras
            $sqlInsert = "INSERT INTO bitacoras (
                            id_solicitud,
                            id_bitacora,
                            id_usuario,
                            id_estado_viejo,
                            id_estado_nuevo,
                            creacion
                          ) VALUES (
                            :idSolicitud,
                            :idBitacora,
                            :idUsuario,
                            :idEstadoViejo,
                            :idEstadoNuevo,
                            NOW()
                          )";

            $stmtInsert = $this->conn->prepare($sqlInsert);
            $stmtInsert->bindParam(':idSolicitud', $idSolicitud, PDO::PARAM_INT);
            $stmtInsert->bindParam(':idBitacora', $idBitacora, PDO::PARAM_INT);
            $stmtInsert->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);

            if ($idEstadoViejo === null) {
                $stmtInsert->bindValue(':idEstadoViejo', null, PDO::PARAM_NULL);
            } else {
                $stmtInsert->bindParam(':idEstadoViejo', $idEstadoViejo, PDO::PARAM_INT);
            }

            $stmtInsert->bindParam(':idEstadoNuevo', $idEstadoNuevo, PDO::PARAM_INT);
            $stmtInsert->execute();
            $this->conn->commit();

            return [
                'success' => true,
                'msg' => 'Bitácora insertada correctamente',
                'id_bitacora' => $idBitacora
            ];
        } catch (Throwable $e) {
            error_log("repInsertarBitacora: " . $e->getMessage());
            return [
                'success' => false,
                'msg' => 'Error al insertar en bitácora',
                'error' => $e->getMessage()
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener el estado actual de una solicitud
    // ─────────────────────────────────────────────────────────────

    public function repObtenerEstadoSolicitud(int $idSolicitud): ?int
    {
        try {
            $sql = "SELECT id_estado FROM solicitudes WHERE id_solicitud = :idSolicitud LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':idSolicitud', $idSolicitud, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? (int) $result['id_estado'] : null;
        } catch (Throwable $e) {
            error_log("repObtenerEstadoSolicitud: " . $e->getMessage());
            return null;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener tipos únicos de contenedores
    // ─────────────────────────────────────────────────────────────

    public function repObtenerTiposContenedores(): array
    {
        try {
            // Solo los nombres únicos del tipo (ej. "Estándar", "High Cube", "Refrigerado")
            $sql = "SELECT DISTINCT nombre
                    FROM contenedores_dimensiones 
                    WHERE id_estado = estados.id_estado('CON-DIM-ACT')
                    ORDER BY nombre ASC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerTiposContenedores: " . $e->getMessage());
            return [];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener TODOS los pies disponibles (sin filtrar por tipo)
    // ─────────────────────────────────────────────────────────────

    public function repObtenerTodosPies(): array
    {
        try {
            $sql = "SELECT DISTINCT pies
                    FROM contenedores_dimensiones 
                    WHERE id_estado = estados.id_estado('CON-DIM-ACT')
                    ORDER BY pies ASC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerTodosPies: " . $e->getMessage());
            return [];
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  Obtener todas las combinaciones válidas tipo + pies
    // ─────────────────────────────────────────────────────────────

    public function repObtenerCombinacionesTipoPies(): array
    {
        try {
            $sql = "SELECT DISTINCT nombre, pies
                    FROM contenedores_dimensiones 
                    WHERE id_estado = estados.id_estado('CON-DIM-ACT')
                    ORDER BY nombre, pies ASC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerCombinacionesTipoPies: " . $e->getMessage());
            return [];
        }
    }
    // ─────────────────────────────────────────────────────────────
    //  Obtener datos generales para el PDF del EIR
    // ─────────────────────────────────────────────────────────────
    public function repObtenerDatosEirPdf(int $idEntrada, int $idEntradaVehiculo): array|bool
    {
        try {
            // Hacemos el JOIN siguiendo la ruta de BD para llegar al Contenedor y Cliente
            $sql = "SELECT 
                        e.id_entrada,
                        e.creacion AS fecha_recepcion,
                        cli.nombre_oficial AS cliente, 
                        cont.numero AS numero_contenedor,
                        cc.peso_bruto
                    FROM entradas e
                    INNER JOIN entradas_vehiculos ev ON e.id_entrada = ev.id_entrada
                    LEFT JOIN clientes cli ON e.id_cliente = cli.id_cliente
                    LEFT JOIN entradas_vehiculos_cargas evc ON ev.id_entrada_vehiculo = evc.id_entrada_vehiculo
                    LEFT JOIN cargas_contenedores cc ON evc.id_carga = cc.id_carga_contenedor
                    LEFT JOIN contenedores cont ON cc.id_contenedor = cont.id_contenedor
                    WHERE e.id_entrada = :id_entrada 
                      AND ev.id_entrada_vehiculo = :id_vehiculo
                    LIMIT 1";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_entrada', $idEntrada, PDO::PARAM_INT);
            $stmt->bindParam(':id_vehiculo', $idEntradaVehiculo, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            error_log("repObtenerDatosEirPdf: " . $e->getMessage());
            return false;
        }
    }
}
