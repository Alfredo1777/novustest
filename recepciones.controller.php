<?php

declare(strict_types=1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
session_start();

require_once '../conexion.php';
require_once 'recepciones.service.php';
require_once 'recepciones.repository.php';

/**
 * RECEPCIONES CONTROLLER
 * Punto de entrada HTTP para el módulo de recepciones.
 */
final class RecepcionesController
{
    private RecepcionesService $service;

    public function __construct(PDO $conexion)
    {
        $this->service = new RecepcionesService(
            new RecepcionesRepository($conexion)
        );
    }

    public function handle(): void
    {
        try {
            error_log("[Recepciones Controller] Iniciando handle...");
            error_log("[Recepciones Controller] POST data: " . json_encode($_POST));
            error_log("[Recepciones Controller] SESSION: " . json_encode($_SESSION));

            $this->validateSession();

            $action   = $_POST['action'] ?? '';
            $idEmisor = (int) $_SESSION['id_emisor_user'];
            error_log("[Recepciones Controller] Action: {$action}, Emisor: {$idEmisor}");

            switch ($action) {

                case 'obtenerEntradasAprobadas':
                    error_log("[Recepciones] Buscando entradas aprobadas...");
                    $result = $this->service->serObtenerEntradasAprobadas(
                        $idEmisor,
                        (string) ($_POST['search'] ?? '')
                    );
                    break;

                case 'obtenerDetalleEntrada':
                    $result = $this->service->serObtenerDetalleEntrada(
                        $idEmisor,
                        (int) ($_POST['idEntrada'] ?? 0),
                        (int) ($_POST['idEntradaVehiculo'] ?? 0)
                    );
                    break;

                case 'obtenerCargasEntrada':
                    $result = $this->service->serObtenerCargasEntrada(
                        $idEmisor,
                        (int) ($_POST['idEntrada'] ?? 0),
                        (int) ($_POST['idEntradaVehiculo'] ?? 0)
                    );
                    break;

                case 'obtenerDetalleCarga':
                    $result = $this->service->serObtenerDetalleCarga(
                        $idEmisor,
                        (int) ($_POST['idCarga'] ?? 0)
                    );
                    break;

                case 'obtenerDiscrepanciasCarga':
                    $result = $this->service->serObtenerDiscrepanciasCarga(
                        $idEmisor,
                        (int) ($_POST['idCarga'] ?? 0),
                        (int) ($_POST['idEntrada'] ?? 0)
                    );
                    break;

                case 'obtenerCatalogoDiscrepancias':
                    $result = $this->service->serObtenerDiscrepancias(
                        $idEmisor,
                        (string) ($_POST['campoCodigo'] ?? '')
                    );
                    break;

                case 'obtenerDiscrepancias':
                    $result = $this->service->serObtenerDiscrepanciasGuardadas(
                        $idEmisor,
                        (int) ($_POST['id_entrada'] ?? 0),
                        (int) ($_POST['id_entrada_vehiculo'] ?? 0)
                    );
                    break;

                case 'crearRecepcion':
                    $result = $this->service->serCrearRecepcion(
                        $idEmisor,
                        (int) ($_POST['id_entrada'] ?? 0),
                        (int) ($_POST['id_entrada_vehiculo'] ?? 0)
                    );
                    break;

                case 'guardarDiscrepancia':
                    $result = $this->service->serGuardarDiscrepancia(
                        $idEmisor,
                        (int) ($_POST['id_entrada'] ?? 0),
                        (int) ($_POST['id_entrada_vehiculo'] ?? 0),
                        (int) ($_POST['id_discrepancia'] ?? 0),
                        (string) ($_POST['dato_manifestado'] ?? ''),
                        (string) ($_POST['dato_recibido'] ?? ''),
                        (string) ($_POST['observaciones'] ?? '')
                    );
                    break;

                case 'obtenerPermisosUsuario':
                    $idUsuario = (int) $_SESSION['id_user'];
                    $result = $this->service->serObtenerPermisosUsuario($idUsuario);
                    break;

                case 'autorizarDiscrepancia':
                    $idEntrada = (int) ($_POST['id_entrada'] ?? 0);
                    $idEntradaVehiculo = (int) ($_POST['id_entrada_vehiculo'] ?? 0);
                    $idDiscrepancia = (int) ($_POST['id_discrepancia'] ?? 0);
                    $idSecuencia = (int) ($_POST['id_secuencia'] ?? 0);
                    $accion = (string) ($_POST['accion'] ?? '');
                    $idUsuarioSupervisor = (int) $_SESSION['id_user'];
                    $result = $this->service->serAutorizarDiscrepancia(
                        $idEntrada,
                        $idEntradaVehiculo,
                        $idDiscrepancia,
                        $idSecuencia,
                        $accion,
                        $idUsuarioSupervisor
                    );
                    break;

                case 'determinarEstadoRecepcion':
                    $idEntrada = (int) ($_POST['idEntrada'] ?? 0);
                    $idEntradaVehiculo = (int) ($_POST['idEntradaVehiculo'] ?? 0);
                    $result = $this->service->serDeterminarEstadoRecepcion(
                        $idEntrada,
                        $idEntradaVehiculo
                    );
                    break;

                case 'aprobarRecepcion':
                    $idEntrada = (int) ($_POST['idEntrada'] ?? 0);
                    $idEntradaVehiculo = (int) ($_POST['idEntradaVehiculo'] ?? 0);
                    $result = $this->service->serAprobarRecepcion(
                        $idEntrada,
                        $idEntradaVehiculo
                    );
                    break;

                case 'eliminarDiscrepancia':
                    $result = $this->service->serEliminarDiscrepancia(
                        $idEmisor,
                        (int) ($_POST['id_entrada'] ?? 0),
                        (int) ($_POST['id_entrada_vehiculo'] ?? 0),
                        (int) ($_POST['id_discrepancia'] ?? 0),
                        (int) ($_POST['id_secuencia'] ?? 0)
                    );
                    break;

                case 'rechazarRecepcion':
                    $idUsuario = (int) $_SESSION['id_user'];
                    $result = $this->service->serRechazarRecepcion(
                        (int) ($_POST['idEntrada'] ?? 0),
                        (int) ($_POST['idEntradaVehiculo'] ?? 0),
                        (string) ($_POST['descripcion'] ?? ''),
                        $idUsuario
                    );
                    break;

                case 'obtenerTiposContenedores':
                    $result = $this->service->serObtenerTiposContenedores();
                    break;

                case 'obtenerTodosPies':
                    $result = $this->service->serObtenerTodosPies();
                    break;

                case 'obtenerCombinacionesTipoPies':
                    $result = $this->service->serObtenerCombinacionesTipoPies();
                    break;

                default:
                    $result = [
                        'tipo'    => 'ERROR',
                        'mensaje' => 'Acción no definida: ' . $action,
                    ];
            }

            error_log("[Recepciones Controller] Resultado: " . json_encode($result));
            echo json_encode($result);
        } catch (Throwable $e) {
            error_log("[Recepciones Controller] ERROR: " . $e->getMessage());
            echo json_encode([
                'tipo'    => 'ERROR',
                'mensaje' => 'Error interno del servidor: ' . $e->getMessage(),
            ]);
        }
    }

    private function validateSession(): void
    {
        if (empty($_SESSION['id_user'])) {
            throw new Exception('Sesión no válida.');
        }

        if (empty($_SESSION['id_emisor_user'])) {
            throw new Exception('Emisor no identificado en la sesión.');
        }
    }
}

$controller = new RecepcionesController($conexion);
$controller->handle();
