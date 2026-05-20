/**
 * RECEPCIONES SERVICE – JavaScript
 * Comunicación con el backend de recepciones.
 */

const RECEPCIONES_URL = "componentes/recepciones/recepciones.controller.php";

function recepcionesObtenerEntradasAprobadas(search = "") {
  const data = { action: "obtenerEntradasAprobadas", search };

  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: data,
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerDetalleEntrada(idEntrada, idEntradaVehiculo) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: { action: "obtenerDetalleEntrada", idEntrada, idEntradaVehiculo },
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerCargasEntrada(idEntrada, idEntradaVehiculo = 0) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: { action: "obtenerCargasEntrada", idEntrada, idEntradaVehiculo },
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerDetalleCarga(idCarga) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: { action: "obtenerDetalleCarga", idCarga },
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerCatalogoDiscrepancias(campoCodigo = "") {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: { action: "obtenerCatalogoDiscrepancias", campoCodigo },
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerDiscrepancias(idEntrada = 0, idEntradaVehiculo = 0) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "obtenerDiscrepancias",
      id_entrada: idEntrada,
      id_entrada_vehiculo: idEntradaVehiculo,
    },
    error: function (xhr, status, error) {},
  });
}

function recepcionesCrearRecepcion(idEntrada, idEntradaVehiculo) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "crearRecepcion",
      id_entrada: idEntrada,
      id_entrada_vehiculo: idEntradaVehiculo,
    },
    error: function (xhr, status, error) {},
  });
}

function recepcionesGuardarDiscrepancia(params) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "guardarDiscrepancia",
      id_entrada: params.id_entrada,
      id_entrada_vehiculo: params.id_entrada_vehiculo,
      id_discrepancia: params.id_discrepancia,
      dato_manifestado: params.dato_manifestado,
      dato_recibido: params.dato_recibido,
      observaciones: params.observaciones,
    },
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerDiscrepanciasCarga(idCarga, idEntrada) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "obtenerDiscrepanciasCarga",
      idCarga: idCarga,
      idEntrada: idEntrada,
    },
    error: function (xhr, status, error) {},
  });
}

function recepcionesObtenerPermisosUsuario() {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: { action: "obtenerPermisosUsuario" },
    error: function (xhr, status, error) {},
  });
}

function recepcionesAutorizarDiscrepancia(
  idEntrada,
  idEntradaVehiculo,
  idDiscrepancia,
  idSecuencia,
  accion,
) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "autorizarDiscrepancia",
      id_entrada: idEntrada,
      id_entrada_vehiculo: idEntradaVehiculo,
      id_discrepancia: idDiscrepancia,
      id_secuencia: idSecuencia,
      accion: accion,
    },
    error: function (xhr, status, error) {},
  });
}

// ─────────────────────────────────────────────────────────────
//  Determinar estado de recepción basado en discrepancias
// ─────────────────────────────────────────────────────────────

function recepcionesDeterminarEstadoRecepcion(idEntrada, idEntradaVehiculo) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "determinarEstadoRecepcion",
      idEntrada: idEntrada,
      idEntradaVehiculo: idEntradaVehiculo,
    },
    error: function (xhr, status, error) {},
  });
}

// ─────────────────────────────────────────────────────────────
//  Aprobar recepción (determina estado y lo actualiza)
// ─────────────────────────────────────────────────────────────

function recepcionesAprobarRecepcion(idEntrada, idEntradaVehiculo) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "aprobarRecepcion",
      idEntrada: idEntrada,
      idEntradaVehiculo: idEntradaVehiculo,
    },
    error: function (xhr, status, error) {},
  });
}

// ─────────────────────────────────────────────────────────────
//  Eliminar discrepancia por secuencia (auto-discrepancias)
// ─────────────────────────────────────────────────────────────

function recepcionesEliminarDiscrepancia(
  idEntrada,
  idEntradaVehiculo,
  idDiscrepancia,
  idSecuencia,
) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "eliminarDiscrepancia",
      id_entrada: idEntrada,
      id_entrada_vehiculo: idEntradaVehiculo,
      id_discrepancia: idDiscrepancia,
      id_secuencia: idSecuencia,
    },
    error: function (xhr, status, error) {},
  });
}

// ─────────────────────────────────────────────────────────────
//  Rechazar recepción
// ─────────────────────────────────────────────────────────────

function recepcionesRechazarRecepcion(
  idEntrada,
  idEntradaVehiculo,
  descripcion,
) {
  return $.ajax({
    url: RECEPCIONES_URL,
    type: "POST",
    dataType: "json",
    data: {
      action: "rechazarRecepcion",
      idEntrada: idEntrada,
      idEntradaVehiculo: idEntradaVehiculo,
      descripcion: descripcion,
    },
    error: function (xhr, status, error) {},
  });
}

/**
 * Obtiene los tipos de contenedores disponibles desde la base de datos
 * @returns {Promise} Promesa que resuelve con array de tipos
 */
function getObtenerTiposContenedores() {
  return $.ajax({
    url: "/almacenadora/componentes/recepciones/recepciones.controller.php",
    type: "POST",
    dataType: "json",
    data: {
      action: "obtenerTiposContenedores",
    },
  });
}

/**
 * Obtiene todos los pies disponibles (independiente del tipo)
 * @returns {Promise}
 */
function getObtenerTodosPies() {
  return $.ajax({
    url: "/almacenadora/componentes/recepciones/recepciones.controller.php",
    type: "POST",
    dataType: "json",
    data: {
      action: "obtenerTodosPies",
    },
  });
}

/**
 * Obtiene todas las combinaciones válidas tipo + pies desde la BD
 * @returns {Promise}
 */
function getObtenerCombinacionesTipoPies() {
  return $.ajax({
    url: "/almacenadora/componentes/recepciones/recepciones.controller.php",
    type: "POST",
    dataType: "json",
    data: {
      action: "obtenerCombinacionesTipoPies",
    },
  });
}
