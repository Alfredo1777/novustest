/**
 * RECEPCIONES LOADER
 * Búsqueda dinámica con datalist y carga automática de datos.
 */

/* ── Estado del módulo ───────────────────────────── */
let _entradasCache = [];
let _entradaActual = null;
let _entradaSeleccionada = false;
let _selecionandoDelDatalist = false;
let _discrepanciasEntrada = [];
let _discrepanciasCarga = [];
let _combinacionesTipoPies = [];

/* ════════════════════════════════════════════════════
   BÚSQUEDA / DATALIST
════════════════════════════════════════════════════ */

function recepcionBuscarEntradas() {
  const input = document.getElementById("recepcion_search_input");
  if (!input) return;

  const search = input.value.trim();

  if (search.length === 0) {
    vaciarDatalist();
    _entradasCache = [];
    _entradaSeleccionada = false;
    return;
  }

  if (search.length < 2) {
    vaciarDatalist();
    return;
  }

  if (_entradaSeleccionada) return;

  if (search.includes(" – ")) return;

  recepcionesObtenerEntradasAprobadas(search)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && Array.isArray(res.data)) {
        _entradasCache = res.data;
        poblarDatalist(res.data);
      }
    })
    .fail(function () {});
}

function poblarDatalist(entradas) {
  const datalist = document.getElementById("recepcion_datalist");
  datalist.innerHTML = "";

  entradas.forEach((entrada) => {
    const folio = entrada.folio || "";
    const economico = entrada.economico || "";
    const placa = entrada.placa || "";
    const operador = entrada.operador || "";
    const idEntrada = entrada.id_entrada || 0;
    const idEntradaVehiculo = entrada.id_entrada_vehiculo || 0;
    const label = `${idEntrada} – ${idEntradaVehiculo} – ${economico} (${placa}) – ${operador}`;

    const option = document.createElement("option");
    option.value = label;
    option.setAttribute("data-id", entrada.id_entrada);
    option.setAttribute("data-id-vehiculo", entrada.id_entrada_vehiculo);
    datalist.appendChild(option);
  });
}

function vaciarDatalist() {
  const datalist = document.getElementById("recepcion_datalist");
  if (datalist) datalist.innerHTML = "";
}

/* ════════════════════════════════════════════════════
   CARGA DE ENTRADA
════════════════════════════════════════════════════ */

function onEntradaSeleccionada(inputValue) {
  const datalist = document.getElementById("recepcion_datalist");
  const options = datalist.querySelectorAll("option");
  let selectedOption = null;

  for (const option of options) {
    if (option.value === inputValue) {
      selectedOption = option;
      break;
    }
  }

  if (!selectedOption) return;

  const idEntrada = parseInt(selectedOption.getAttribute("data-id")) || 0;
  const idEntradaVehiculo =
    parseInt(selectedOption.getAttribute("data-id-vehiculo")) || 0;

  if (idEntrada <= 0 || idEntradaVehiculo <= 0) return;

  _entradaSeleccionada = true;

  recepcionesObtenerDetalleEntrada(idEntrada, idEntradaVehiculo)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && res.data) {
        cargarEntrada(res.data);
      }
    })
    .fail(function () {});
}

function cargarEntrada(entrada) {
  _entradaActual = entrada;
  recepcionesCrearRecepcion(entrada.id_entrada, entrada.id_entrada_vehiculo)
    .done(function (res) {
      if (res.tipo !== "SUCCESS") {
        showToast("Error al iniciar la recepción", "danger");
        return;
      }

      Swal.fire({
        icon: "success",
        title: "¡Recepción creada!",
        text: "Entrada de vehículo cargada correctamente",
        confirmButtonColor: "#198754",
        timer: 1500,
        showConfirmButton: false,
      }).then(() => {
        actualizarHeaderUnidad(entrada);
        actualizarDatosGenerales(entrada);
        cargarCargasDeEntrada(entrada.id_entrada, entrada.id_entrada_vehiculo);
        cargarDiscrepancias();
        cargarTodasLasDiscrepanciasEntrada(
          entrada.id_entrada,
          entrada.id_entrada_vehiculo,
        );
      });
    })
    .fail(function () {
      showToast("Error de conexión al crear recepción", "danger");
    });
}

function actualizarHeaderUnidad(entrada) {
  const vals = document.querySelectorAll(".unidad-header .meta-val");
  if (vals.length >= 3) {
    vals[0].textContent = entrada.cliente || "—";
    vals[1].textContent = entrada.naviera || "—";
    vals[2].textContent = entrada.turno || "—";
  }

  // Actualizar badge de recepción mostrando el folio de la entrada
  const badge = document.getElementById("badge_recepcion");
  if (badge && entrada.id_entrada) {
    badge.textContent = `Folio: ${entrada.serie} - ${entrada.id_entrada} - ${entrada.id_entrada_vehiculo}`;
  }

  // Habilitar botón de rechazo cuando hay una entrada cargada
  const btnReject = document.getElementById("btn_reject");
  if (btnReject) btnReject.disabled = false;
}

function actualizarDatosGenerales(entrada) {
  const campos = [
    { label: "Operador", valor: entrada.operador || "" },
    { label: "Placas", valor: entrada.placa || "" },
    { label: "Económico", valor: entrada.economico || "" },
  ];

  const cardDG = encontrarCardPorIcono("fa-id-card");
  if (!cardDG) return;

  const rows = cardDG.querySelectorAll("tbody tr");

  campos.forEach((campo, i) => {
    const row = rows[i];
    if (!row) return;
    setValorFila(row, campo.valor, campo.label, "Datos Generales");
  });
}

/* ════════════════════════════════════════════════════
   PANEL DE CARGAS
════════════════════════════════════════════════════ */

function cargarCargasDeEntrada(idEntrada, idEntradaVehiculo = 0) {
  recepcionesObtenerCargasEntrada(idEntrada, idEntradaVehiculo)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && Array.isArray(res.data)) {
        poblarPanelCargas(res.data);
        if (res.data.length > 0) {
          cargarDetalleCarga(res.data[0].id_carga);
        } else {
          limpiarDetallesCarga();
          limpiarDiscrepanciasCarga();
        }
      } else {
        poblarPanelCargas([]);
        limpiarDetallesCarga();
        limpiarDiscrepanciasCarga();
      }
    })
    .fail(function () {
      poblarPanelCargas([]);
      limpiarDetallesCarga();
      limpiarDiscrepanciasCarga();
    });
}

function cargarTodasLasDiscrepanciasEntrada(idEntrada, idEntradaVehiculo) {
  limpiarDiscrepanciasEntrada();

  recepcionesObtenerDiscrepancias(idEntrada, idEntradaVehiculo)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && Array.isArray(res.data)) {
        _discrepanciasEntrada = res.data;
        actualizarVistaDiscrepancias();
      }
    })
    .fail(function () {});
}

function poblarPanelCargas(cargas) {
  const panel = document.querySelector(".panel-cargas");
  if (!panel) return;

  panel.innerHTML = "";
  limpiarDiscrepanciasCarga();

  cargas.forEach((carga, idx) => {
    const esContenedor = parseInt(carga.tiene_contenedor) === 1;
    const etiqueta = esContenedor
      ? carga.folio_carga
      : `${carga.folio_carga} – Suelta`;
    const tieneItems = parseInt(carga.num_mercancias) > 0;

    const div = document.createElement("div");
    div.className = `carga-item${idx === 0 ? " active" : ""}`;
    div.dataset.idCarga = carga.id_carga;

    div.innerHTML = `
      <div class="carga-cont">${etiqueta}</div>
      <div class="carga-tipo">${carga.tipo_carga}</div>
      <div class="mt-1">
        <span class="badge ${tieneItems ? "bg-success" : "bg-secondary"}" style="font-size:.65rem">
          <i class="fas fa-${tieneItems ? "check" : "minus"} me-1"></i>
          ${tieneItems ? carga.num_mercancias + " artículos" : "Sin mercancías"}
        </span>
      </div>`;

    div.addEventListener("click", function () {
      document
        .querySelectorAll(".carga-item")
        .forEach((el) => el.classList.remove("active"));
      div.classList.add("active");
      cargarDetalleCarga(carga.id_carga);
    });

    panel.appendChild(div);
  });
}

/* ════════════════════════════════════════════════════
   DETALLE DE CARGA
════════════════════════════════════════════════════ */

function limpiarDetallesCarga() {
  const card = encontrarCardPorIcono("fa-cube");
  if (!card) return;

  const titulo = document.getElementById("titulo_carga_activa");
  if (titulo) {
    titulo.innerHTML =
      'Contenedor — <span class="mono text-white-50">sin selección</span>';
  }

  // Limpiar los valores en cada fila
  const rows = card.querySelectorAll("tbody tr");
  rows.forEach((row) => {
    // Limpiar el span de documentado
    const valDoc = row.querySelector(".val-doc");
    if (valDoc) {
      valDoc.textContent = "—";
    }

    // Limpiar el input
    const input = row.querySelector(".val-input");
    if (input) {
      input.value = "";
      input.className = "val-input";
    }

    // Resetear el icono de estado
    const icon = row.querySelector(".st-empty, .st-match, .st-mismatch");
    if (icon) {
      icon.className = "fas fa-minus-circle st-empty";
    }
  });
}

function limpiarDiscrepanciasCarga() {
  _discrepanciasCarga = [];

  const card = encontrarCardPorIcono("fa-cube");
  if (card) {
    const cells = card.querySelectorAll("td, th");
    cells.forEach((cell) => {
      cell.classList.remove("discrepancia", "text-danger", "text-warning");
    });
  }
}

function cargarDetalleCarga(idCarga) {
  recepcionesObtenerDetalleCarga(idCarga)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && res.data) {
        const carga = res.data;
        const contenedor = carga.contenedor || null;
        const mercancias = carga.mercancias || [];

        if (contenedor) {
          mostrarDetalleContenedor(carga, contenedor);
        } else {
          mostrarDetalleCargoSuelta(carga, mercancias);
        }

        // Aplicar discrepancias ya almacenadas
        if (_discrepanciasEntrada && _discrepanciasEntrada.length > 0) {
          aplicarEstilosDiscrepancias(_discrepanciasEntrada);
        }

        if (_entradaActual && _entradaActual.id_entrada) {
          cargarDiscrepanciasCarga(idCarga, _entradaActual.id_entrada);
        }
      }
    })
    .fail(function () {});
}

function cargarDiscrepanciasCarga(idCarga, idEntrada) {
  recepcionesObtenerDiscrepanciasCarga(idCarga, idEntrada)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && Array.isArray(res.data)) {
        _discrepanciasCarga = res.data;
        aplicarEstilosDiscrepancias(res.data);
      }
    })
    .fail(function () {});
}

/* ── Contenedor ─────────────────────────────────── */
function mostrarDetalleContenedor(carga, contenedor) {
  const card = encontrarCardPorIcono("fa-cube");
  if (!card) return;

  // Tipo documentado: solo el nombre del tipo (ej. "Estándar", "High Cube")
  // Pies documentado: solo el número (ej. "20", "40", "45")
  const tipoDoc = contenedor.dimension || "";
  const piesDoc = String(contenedor.pies || "");

  // Crear los selects si aún no existen (sin parámetros: son independientes)
  convertirFilasContenedor(card);

  const titulo = document.getElementById("titulo_carga_activa");
  if (titulo) {
    titulo.innerHTML = `Contenedor — <span class="mono text-white-50">${contenedor.num_contenedor || ""}</span>`;
  }

  const labels = ["N° Contenedor", "Tipo", "Pies", "N° Sellos"];
  labels.forEach((txt, i) => {
    const el = document.getElementById(`lbl_carga_campo${i}`);
    if (el) el.textContent = txt;
  });

  const rows = card.querySelectorAll("tbody tr");

  const sellosIds =
    contenedor.sellos && contenedor.sellos.length > 0
      ? contenedor.sellos.map((s) => s.id_sello).join(", ")
      : "";

  // Establecer .val-doc para todos los campos
  // Para Tipo y Pies solo el doc; el select lo gestiona cargarDatosContenedorEnSelects
  const docs = [
    {
      valor: contenedor.num_contenedor || "",
      soloDoc: false,
      label: "N° Contenedor",
    },
    { valor: tipoDoc, soloDoc: true, label: "Tipo" },
    { valor: piesDoc, soloDoc: true, label: "Pies" },
    { valor: sellosIds, soloDoc: false, label: "N° Sellos" },
  ];

  docs.forEach(({ valor, soloDoc, label }, i) => {
    if (!rows[i]) return;
    if (soloDoc) {
      const spanDoc = rows[i].querySelector(".val-doc");
      if (spanDoc) spanDoc.textContent = valor;
    } else {
      setValorFila(rows[i], valor, label, "Contenedor");
    }
  });

  // Cargar tipos, pies y combinaciones desde la BD y pre-seleccionar valores documentados
  cargarDatosContenedorEnSelects(tipoDoc, piesDoc);
}

/* ── Carga Suelta ───────────────────────────────── */
function mostrarDetalleCargoSuelta(carga, mercancias) {
  const card = encontrarCardPorIcono("fa-cube");
  if (!card) return;

  // Asegurar que las filas 1 y 2 sean inputs de texto (no selects)
  convertirFilasCargaSuelta(card);

  const labels = ["Marcas", "Peso", "Unidad de Medida", "Cantidad"];
  labels.forEach((txt, i) => {
    const el = document.getElementById(`lbl_carga_campo${i}`);
    if (el) el.textContent = txt;
  });

  const rows = card.querySelectorAll("tbody tr");
  const mercia = mercancias && mercancias.length > 0 ? mercancias[0] : {};

  const titulo = document.getElementById("titulo_carga_activa");
  if (titulo) {
    titulo.innerHTML = `Carga suelta — <span class="mono text-white-50">${mercia.marcas || ""}</span>`;
  }

  const camposConLabels = [
    { valor: mercia.marcas || "", label: "Marcas" },
    { valor: mercia.peso_manifestado || "", label: "Peso" },
    { valor: mercia.unidad_nombre || "", label: "Unidad de Medida" },
    { valor: mercia.cantidad_manifestada || "", label: "Cantidad" },
  ];

  camposConLabels.forEach(({ valor, label }, i) => {
    if (rows[i]) {
      setValorFila(rows[i], valor, label, "Carga Suelta");
    }
  });
}

/* ════════════════════════════════════════════════════
   UTILIDADES — conversión de celdas (select ↔ input)
════════════════════════════════════════════════════ */

/**
 * Crea los <select> de Tipo y Pies si todavía no existen en el DOM.
 * Los selects son totalmente independientes entre sí.
 */
function convertirFilasContenedor(card) {
  const rows = card ? card.querySelectorAll("tbody tr") : [];

  // Fila 1 → select de Tipo (nombres únicos de la BD)
  if (rows[1]) {
    const td = rows[1].querySelector("td:nth-child(3)");
    if (td && !td.querySelector("select")) {
      td.innerHTML = `<select id="select_tipo_contenedor" class="val-input"
          data-codigoCampoDiscrepancia="CONTENEDOR_TIPO"
          onchange="onCambioTipoContenedor(this)">
        <option value="">— Cargando tipos —</option>
      </select>`;
    }
  }

  // Fila 2 → select de Pies (todos los pies de la BD, independiente del tipo)
  if (rows[2]) {
    const td = rows[2].querySelector("td:nth-child(3)");
    if (td && !td.querySelector("select")) {
      td.innerHTML = `<select id="select_pies_contenedor" class="val-input"
          data-codigoCampoDiscrepancia="CONTENEDOR_TAMAÑO"
          onchange="onCambioPiesContenedor(this)">
        <option value="">— Cargando pies —</option>
      </select>`;
    }
  }
}

/**
 * Carga en paralelo tipos, pies y combinaciones válidas desde la BD.
 * Al terminar pre-selecciona los valores documentados y corre la validación.
 * @param {string} tipoDoc  Nombre del tipo documentado (ej. "Estándar")
 * @param {string} piesDoc  Pies documentados como string (ej. "20")
 */
function cargarDatosContenedorEnSelects(tipoDoc, piesDoc) {
  const tipoSelect = document.getElementById("select_tipo_contenedor");
  const piesSelect = document.getElementById("select_pies_contenedor");
  if (!tipoSelect || !piesSelect) return;

  $.when(
    getObtenerTiposContenedores(),
    getObtenerTodosPies(),
    getObtenerCombinacionesTipoPies(),
  )
    .done(function (resTipos, resPies, resCombinaciones) {
      // ── Poblar tipos (solo nombres únicos) ──
      if (resTipos[0].tipo === "SUCCESS" && Array.isArray(resTipos[0].data)) {
        tipoSelect.innerHTML = `<option value="">— Seleccionar tipo —</option>`;
        resTipos[0].data.forEach((t) => {
          tipoSelect.add(new Option(t.nombre, t.nombre));
        });
        if (tipoDoc) {
          tipoSelect.value = tipoDoc;
          if (tipoSelect.value) tipoSelect.className = "val-input is-ok";
        }
      } else {
        tipoSelect.innerHTML = `<option value="">Error al cargar tipos</option>`;
      }

      // ── Poblar pies (todos los disponibles, sin filtrar) ──
      if (resPies[0].tipo === "SUCCESS" && Array.isArray(resPies[0].data)) {
        piesSelect.innerHTML = `<option value="">— Seleccionar pies —</option>`;
        resPies[0].data.forEach((p) => {
          piesSelect.add(new Option(p.pies, p.pies));
        });
        if (piesDoc) {
          piesSelect.value = piesDoc;
          if (piesSelect.value) piesSelect.className = "val-input is-ok";
        }
      } else {
        piesSelect.innerHTML = `<option value="">Error al cargar pies</option>`;
      }

      // ── Almacenar combinaciones válidas para validación ──
      if (
        resCombinaciones[0].tipo === "SUCCESS" &&
        Array.isArray(resCombinaciones[0].data)
      ) {
        _combinacionesTipoPies = resCombinaciones[0].data;
      }

      // Correr validación inicial si ya hay valores documentados
      if (tipoDoc && piesDoc) {
        verificarCompatibilidadYValidar();
      }
    })
    .fail(function () {
      tipoSelect.innerHTML = `<option value="">Error de conexión</option>`;
      piesSelect.innerHTML = `<option value="">Error de conexión</option>`;
    });
}

/** Handler onchange del select de Tipo. */
function onCambioTipoContenedor(select) {
  verificarCompatibilidadYValidar();
}

/** Handler onchange del select de Pies. */
function onCambioPiesContenedor(select) {
  verificarCompatibilidadYValidar();
}

/**
 * Validación en dos pasos:
 *  1. ¿El par (Tipo, Pies) existe en la BD?
 *     - NO → crea discrepancia de incompatibilidad.
 *     - SÍ → elimina esa discrepancia (si la había) y continúa.
 *  2. ¿Cada campo coincide con el valor documentado?
 *     - NO → `onBlurValidarCampo` crea la discrepancia de diferencia.
 *     - SÍ → todo correcto.
 */
function verificarCompatibilidadYValidar() {
  const tipoSelect = document.getElementById("select_tipo_contenedor");
  const piesSelect = document.getElementById("select_pies_contenedor");
  if (!tipoSelect || !piesSelect) return;
  if (!_entradaActual || !_entradaActual.id_entrada) return;

  const tipoVal = tipoSelect.value.trim();
  const piesVal = piesSelect.value.trim();

  const tipoDoc =
    tipoSelect.closest("tr")?.querySelector(".val-doc")?.textContent.trim() ||
    "";
  const piesDoc =
    piesSelect.closest("tr")?.querySelector(".val-doc")?.textContent.trim() ||
    "";

  // Si solo uno de los dos tiene valor, actualizar su visual individualmente
  if (!tipoVal || !piesVal) {
    if (tipoVal) cmpField(tipoSelect, tipoDoc);
    if (piesVal) cmpField(piesSelect, piesDoc);
    return;
  }

  const FIELD_COMPAT = "Tipo_Pies_Compatibilidad";

  // ── Paso 1: ¿la combinación existe en la BD? ──
  const esValido = _combinacionesTipoPies.some(
    (c) => c.nombre === tipoVal && String(c.pies) === String(piesVal),
  );

  if (!esValido) {
    // Crear discrepancia de incompatibilidad si no existe
    if (!_autoDiscrepancias[FIELD_COMPAT]) {
      crearAutoDiscrepancia(
        FIELD_COMPAT,
        "Contenedor",
        `${tipoDoc} - ${piesDoc}`,
        `${tipoVal} - ${piesVal}`,
      );
    }
    // Marcar ambos selects como inválidos
    tipoSelect.className = "val-input is-danger";
    piesSelect.className = "val-input is-danger";
    const tipoIcon = tipoSelect.closest("tr")?.querySelector("td:nth-child(4)");
    const piesIcon = piesSelect.closest("tr")?.querySelector("td:nth-child(4)");
    if (tipoIcon) tipoIcon.innerHTML = '<i class="fas fa-ban st-danger"></i>';
    if (piesIcon) piesIcon.innerHTML = '<i class="fas fa-ban st-danger"></i>';
    checkApproveBtn();
    return;
  }

  // Combinación válida: eliminar discrepancia de incompatibilidad si existía
  if (_autoDiscrepancias[FIELD_COMPAT]) {
    _eliminarDiscrepanciaCampo(FIELD_COMPAT, "");
  }

  // ── Paso 2: comparar cada campo con el valor documentado ──
  onBlurValidarCampo(tipoSelect, "Contenedor");
  onBlurValidarCampo(piesSelect, "Contenedor");
}

/**
 * Verifica (para el botón de aprobar) que tipo y pies sean una combinación válida.
 * @returns {{valido: boolean, mensaje: string}}
 */
function validarCompatibilidadTipoPies() {
  const tipoSelect = document.getElementById("select_tipo_contenedor");
  const piesSelect = document.getElementById("select_pies_contenedor");

  if (!tipoSelect || !piesSelect) return { valido: true, mensaje: "" };

  const tipoVal = tipoSelect.value.trim();
  const piesVal = piesSelect.value.trim();

  if (!tipoVal || !piesVal) {
    return {
      valido: false,
      mensaje: "Debe seleccionar tipo y pies del contenedor",
    };
  }

  const esValido = _combinacionesTipoPies.some(
    (c) => c.nombre === tipoVal && String(c.pies) === String(piesVal),
  );

  if (!esValido) {
    return {
      valido: false,
      mensaje: `La combinación de tipo "${tipoVal}" con ${piesVal} pies no es válida`,
    };
  }

  return { valido: true, mensaje: "" };
}

/**
 * Convierte las filas 1 y 2 de la tabla de carga
 * de vuelta a inputs de texto (para carga suelta).
 */
function convertirFilasCargaSuelta(card) {
  const rows = card ? card.querySelectorAll("tbody tr") : [];
  [1, 2].forEach((i) => {
    if (rows[i]) {
      const td = rows[i].querySelector("td:nth-child(3)");
      if (td && td.querySelector("select")) {
        td.innerHTML = `<input class="val-input" type="text" value=""
          oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)"
          onblur="onBlurValidarCampo(this, 'Carga Suelta')">`;
      }
    }
  });
}

function encontrarCardPorIcono(clase) {
  const header = Array.from(
    document.querySelectorAll(".card-header-primary"),
  ).find((h) => h.querySelector(`i.${clase}`));
  return header ? header.closest(".card") : null;
}

/**
 * Escribe el valor en la fila. Soporta tanto input como select.
 * NO cambia el icono de estado (Est.) — ese solo lo maneja aplicarEstilosDiscrepancias.
 */
function setValorFila(row, valor, fieldName, seccion) {
  const spanDoc = row.querySelector(".val-doc");
  const input = row.querySelector("input.val-input");
  const select = row.querySelector("select.val-input");

  if (spanDoc) spanDoc.textContent = valor;

  if (input) {
    input.value = valor;
    input.className = "val-input" + (valor !== "" ? " is-ok" : "");
  }

  if (select) {
    // Si el valor no está en las opciones, añadirlo dinámicamente
    const exists = Array.from(select.options).some(
      (opt) => opt.value === valor || opt.textContent.trim() === valor,
    );
    if (!exists && valor !== "") {
      const newOpt = new Option(valor, valor);
      select.add(newOpt);
    }
    select.value = valor;
    select.className = "val-input" + (valor !== "" ? " is-ok" : "");
  }

  // Icono de estado: si hay valor, check verde; si no, guión gris
  const iconCell = row.querySelector("td:nth-child(4)");
  if (iconCell) {
    iconCell.innerHTML =
      valor !== ""
        ? '<i class="fas fa-check-circle st-ok"></i>'
        : '<i class="fas fa-minus-circle st-empty"></i>';
  }
}

/* ════════════════════════════════════════════════════
   RESET
════════════════════════════════════════════════════ */

function resetearBusqueda() {
  const input = document.getElementById("recepcion_search_input");
  if (input) input.value = "";
  vaciarDatalist();
  _entradasCache = [];
  _entradaActual = null;
  _entradaSeleccionada = false;
  _selecionandoDelDatalist = false;
}

function autoCargarEntradaDesdeUrl() {
  const params = new URLSearchParams(window.location.search || "");
  const idEntrada = parseInt(params.get("id_entrada")) || 0;
  const idEntradaVehiculo = parseInt(params.get("id_entrada_vehiculo")) || 0;
  if (idEntrada <= 0 || idEntradaVehiculo <= 0) return;

  _entradaSeleccionada = true;

  const input = document.getElementById("recepcion_search_input");
  if (input) {
    input.value = `${idEntrada} – ${idEntradaVehiculo}`;
  }

  const tabLink = document.querySelector('a[href="#tab_validacion"]');
  if (tabLink && window.bootstrap && bootstrap.Tab) {
    bootstrap.Tab.getOrCreateInstance(tabLink).show();
  }

  recepcionesObtenerDetalleEntrada(idEntrada, idEntradaVehiculo)
    .done(function (res) {
      if (res.tipo === "SUCCESS" && res.data) {
        cargarEntrada(res.data);
      } else {
        _entradaSeleccionada = false;
        showToast("No se pudo cargar la entrada de la URL", "danger");
      }
    })
    .fail(function () {
      _entradaSeleccionada = false;
      showToast("Error de conexión al cargar la entrada de la URL", "danger");
    });
}

/* ════════════════════════════════════════════════════
   EVENT LISTENERS
════════════════════════════════════════════════════ */

document.addEventListener("DOMContentLoaded", function () {
  const input = document.getElementById("recepcion_search_input");
  if (!input) return;

  autoCargarEntradaDesdeUrl();

  input.addEventListener("change", function () {
    _selecionandoDelDatalist = true;
    if (this.value.trim() !== "") {
      onEntradaSeleccionada(this.value);
    }
    setTimeout(() => {
      _selecionandoDelDatalist = false;
    }, 100);
  });

  input.addEventListener("input", function () {
    if (_selecionandoDelDatalist) return;
    if (this.value.trim() === "") {
      resetearBusqueda();
      return;
    }
    recepcionBuscarEntradas();
  });
});
