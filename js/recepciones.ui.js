/* 
  CATÁLOGO DE DISCREPANCIAS DESHABILITADO
*/
const DISCREPANCIAS = {
  Documental: [],
  Sello: [],
  Físico: [],
  Vehículo: [],
};

const authorizedDiscs = new Set();
let blockerDiscs = new Set();

// Permisos del usuario actual
let permisoDiscrepancias = false;

// Catálogo cacheado para auto-discrepancias
let _catalogoDiscrepancias = [];

// Mapa de campo → { id_secuencia, id_discrepancia } para discrepancias creadas automáticamente
let _autoDiscrepancias = {};

/* ── Filtrar discrepancias ─────────────────────── */
function filterDiscrepancias(searchTerm) {
  const term = searchTerm.toLowerCase().trim();
  const categories = ["Documental", "Sello", "Físico", "Vehículo"];

  categories.forEach((cat) => {
    const listId = {
      Documental: "disc_documental_list",
      Sello: "disc_sello_list",
      Físico: "disc_fisico_list",
      Vehículo: "disc_vehiculo_list",
    }[cat];

    const container = document.getElementById(listId);
    if (!container) return;

    const items = container.querySelectorAll(".disc-ext-item");
    let visibleCount = 0;

    items.forEach((item) => {
      const desc =
        item.querySelector(".disc-desc")?.textContent.toLowerCase() || "";
      const severity =
        item.querySelector(".disc-badge")?.textContent.toLowerCase() || "";
      const matches = !term || desc.includes(term) || severity.includes(term);

      if (matches) {
        item.classList.remove("disc-filtered-hidden");
        visibleCount++;
      } else {
        item.classList.add("disc-filtered-hidden");
      }

      const detail = item.nextElementSibling;
      if (detail && detail.classList.contains("disc-detail-expand")) {
        if (matches) detail.classList.remove("disc-filtered-hidden");
        else detail.classList.add("disc-filtered-hidden");
      }
    });

    const section = container.closest(".disc-ext-section");
    if (section) {
      section.style.opacity = visibleCount === 0 ? "0.5" : "1";
      section.style.pointerEvents = visibleCount === 0 ? "none" : "auto";
    }
  });
}

function toggleDiscExt(chk, id, sev, cat) {
  const item = chk.closest(".disc-ext-item");
  const detail = document.getElementById("dext_detail_" + id);
  if (chk.checked) {
    item.classList.add("checked");
    if (sev === "MAYOR") item.classList.add("mayor");
    detail.style.display = "block";
    if (sev === "MAYOR") blockerDiscs.add(id);
  } else {
    item.classList.remove("checked", "mayor");
    detail.style.display = "none";
    blockerDiscs.delete(id);
    authorizedDiscs.delete(id);
  }
  updateExtCounters();
  checkApproveBtn();
}

function updateExtCounters() {
  const cats = {
    Documental: "cnt_documental",
    Sello: "cnt_sello",
    Físico: "cnt_fisico",
    Vehículo: "cnt_vehiculo",
  };
  let total = 0;
  for (const [cat, cntId] of Object.entries(cats)) {
    const checked = document.querySelectorAll(
      `#disc_${catKey(cat)}_list .form-check-input:checked`,
    ).length;
    const el = document.getElementById(cntId);
    if (el) el.textContent = checked;
    total += checked;
  }
  const badge = document.getElementById("badge_disc_ext");
  if (badge)
    badge.textContent = total + " seleccionada" + (total === 1 ? "" : "s");
}

function catKey(cat) {
  return (
    {
      Documental: "documental",
      Sello: "sello",
      Físico: "fisico",
      Vehículo: "vehiculo",
    }[cat] || cat.toLowerCase()
  );
}

/* ── Modal supervisor desde discrepancia ext ──── */
let curDiscExt = null;

function openSupModalExt(id, sev, desc) {
  curDiscExt = { id, sev };
  const detail = document.getElementById("modal_disc_detail");
  const isMayor = sev === "MAYOR";
  detail.className = "alert alert-" + (isMayor ? "danger" : "warning");
  detail.innerHTML = `<strong><i class="fas fa-${isMayor ? "ban" : "exclamation-triangle"} me-1"></i>${isMayor ? "Discrepancia Mayor" : "Discrepancia Menor"} — ${desc}</strong>`;
  new bootstrap.Modal(document.getElementById("modal_supervisor")).show();
}

/* ── Modal supervisor inline ─────────────────── */
let curDiscField = null;

function openSupModal(field, tipo) {
  curDiscField = field;
  const detail = document.getElementById("modal_disc_detail");
  const isMayor = tipo === "mayor";
  detail.className = "alert alert-" + (isMayor ? "danger" : "warning");
  if (field === "sello") {
    detail.innerHTML = `<strong><i class="fas fa-exclamation-triangle me-1"></i>Discrepancia Menor — N° Sello</strong>`;
  } else {
    detail.innerHTML = `<strong><i class="fas fa-ban me-1"></i>Discrepancia Mayor — Cantidad de Bultos</strong>`;
  }
  new bootstrap.Modal(document.getElementById("modal_supervisor")).show();
}

function confirmAuth() {
  if (curDiscExt) {
    authorizedDiscs.add(curDiscExt.id);
    blockerDiscs.delete(curDiscExt.id);
    const btn = document.querySelector(`#dext_detail_${curDiscExt.id} button`);
    if (btn) {
      btn.innerHTML = '<i class="fas fa-check-shield me-1"></i>Autorizada';
      btn.disabled = true;
      btn.classList.add("btn-success");
      btn.classList.remove("btn-danger", "btn-warning");
    }
    curDiscExt = null;
  }
  if (curDiscField) {
    authorizedFields[curDiscField] = true;
    const discEl = document.getElementById("disc_row_" + curDiscField);
    if (discEl) {
      const alert = discEl.querySelector(".disc-inline");
      alert.style.background = "#d1e7dd";
      alert.style.borderColor = "#a3cfbb";
      alert.style.color = "#0a3622";
      const btn = alert.querySelector("button");
      if (btn) {
        btn.innerHTML = '<i class="fas fa-check-shield me-1"></i>Autorizada';
        btn.disabled = true;
        btn.className = "btn btn-success btn-sm mt-2";
      }
    }
    const inp = document.getElementById("inp_" + curDiscField);
    if (inp) {
      inp.classList.remove("is-warn", "is-danger");
      inp.classList.add("is-ok");
    }
    curDiscField = null;
  }
  bootstrap.Modal.getInstance(
    document.getElementById("modal_supervisor"),
  ).hide();
  checkApproveBtn();
}

/* ── Accordion ───────────────────────────────── */
function toggleSection(header) {
  const body = header.nextElementSibling;
  const icon = header.querySelector(".fa-chevron-down, .fa-chevron-up");
  if (body.style.display === "none") {
    body.style.display = "block";
    if (icon) icon.classList.replace("fa-chevron-up", "fa-chevron-down");
  } else {
    body.style.display = "none";
    if (icon) icon.classList.replace("fa-chevron-down", "fa-chevron-up");
  }
}

/* ── Comparar campo ──────────────────────────── */
const authorizedFields = {};

/**
 * Validación automática al perder foco:
 *  - Si el valor difiere del documentado → crea discrepancia automáticamente
 *  - Si el valor coincide y había una discrepancia → la elimina automáticamente
 */
function onBlurValidarCampo(input, seccion) {
  if (!_entradaActual || !_entradaActual.id_entrada) return;

  const row = input.closest("tr");
  const spanDoc = row?.querySelector(".val-doc");
  const valorDoc = spanDoc ? spanDoc.textContent.trim() : "";
  const valorRecibido = input.value.trim();
  const fieldName = row?.querySelector(".val-label")?.textContent?.trim() || "";
  const campoCodigo = input.dataset.codigocampodiscrepancia || "";

  if (!valorDoc || valorDoc === "—" || !fieldName) return;

  // Actualizar visual
  cmpField(input, valorDoc);

  if (valorRecibido === valorDoc) {
    // Valores iguales → eliminar discrepancia si existe
    _eliminarDiscrepanciaCampo(fieldName, valorDoc);
  } else if (valorRecibido !== "") {
    // Valores diferentes → crear discrepancia si no existe ya
    const yaExiste =
      _autoDiscrepancias[fieldName] != null ||
      (discrepanciasAlmacenadas || []).some(
        (d) => d.dato_manifestado === valorDoc,
      );
    if (!yaExiste) {
      crearAutoDiscrepancia(
        fieldName,
        seccion,
        valorDoc,
        valorRecibido,
        campoCodigo,
      );
    }
  }
}

/**
 * Crea una discrepancia automáticamente usando el primer tipo del catálogo.
 * Si se provee campoCodigo, filtra el catálogo al campo específico.
 */
function crearAutoDiscrepancia(
  fieldName,
  seccion,
  valorDoc,
  valorRecibido,
  campoCodigo = "",
) {
  function doCreate(idDiscrepancia) {
    recepcionesGuardarDiscrepancia({
      id_entrada: _entradaActual.id_entrada,
      id_entrada_vehiculo: _entradaActual.id_entrada_vehiculo,
      id_discrepancia: idDiscrepancia,
      dato_manifestado: valorDoc,
      dato_recibido: valorRecibido,
      observaciones: fieldName + " no coincide",
    })
      .done(function (res) {
        if (res.tipo === "SUCCESS" && res.data) {
          _autoDiscrepancias[fieldName] = {
            id_secuencia: res.data.id_secuencia,
            id_discrepancia: idDiscrepancia,
          };
          cargarDiscrepancias();
        }
      })
      .fail(function () {});
  }

  // Si hay campoCodigo siempre consulta el catálogo filtrado
  if (campoCodigo) {
    recepcionesObtenerCatalogoDiscrepancias(campoCodigo)
      .done(function (res) {
        if (
          res.tipo === "SUCCESS" &&
          Array.isArray(res.data) &&
          res.data.length > 0
        ) {
          doCreate(res.data[0].id_discrepancia);
        }
      })
      .fail(function () {});
  } else if (_catalogoDiscrepancias.length > 0) {
    doCreate(_catalogoDiscrepancias[0].id_discrepancia);
  } else {
    recepcionesObtenerCatalogoDiscrepancias()
      .done(function (res) {
        if (
          res.tipo === "SUCCESS" &&
          Array.isArray(res.data) &&
          res.data.length > 0
        ) {
          _catalogoDiscrepancias = res.data;
          doCreate(_catalogoDiscrepancias[0].id_discrepancia);
        }
      })
      .fail(function () {});
  }
}

/**
 * Elimina la discrepancia de un campo cuando el valor vuelve a coincidir.
 * Busca tanto en _autoDiscrepancias (sesión actual) como en discrepanciasAlmacenadas (BD).
 */
function _eliminarDiscrepanciaCampo(fieldName, valorDoc) {
  // 1. Discrepancia auto-creada en esta sesión
  if (_autoDiscrepancias[fieldName]) {
    const disc = _autoDiscrepancias[fieldName];
    recepcionesEliminarDiscrepancia(
      _entradaActual.id_entrada,
      _entradaActual.id_entrada_vehiculo,
      disc.id_discrepancia,
      disc.id_secuencia,
    )
      .done(function () {
        delete _autoDiscrepancias[fieldName];
        cargarDiscrepancias();
      })
      .fail(function () {
        delete _autoDiscrepancias[fieldName];
        cargarDiscrepancias();
      });
    return;
  }

  // 2. Discrepancia almacenada que coincide por dato_manifestado
  const idx = (discrepanciasAlmacenadas || []).findIndex(
    (d) => d.dato_manifestado === valorDoc,
  );
  if (idx !== -1) {
    const disc = discrepanciasAlmacenadas[idx];
    if (disc.id_secuencia) {
      recepcionesEliminarDiscrepancia(
        _entradaActual.id_entrada,
        _entradaActual.id_entrada_vehiculo,
        disc.id_discrepancia,
        disc.id_secuencia,
      )
        .done(function () {
          discrepanciasAlmacenadas.splice(idx, 1);
          _discrepanciasEntrada = discrepanciasAlmacenadas;
          actualizarVistaDiscrepancias();
        })
        .fail(function () {
          discrepanciasAlmacenadas.splice(idx, 1);
          _discrepanciasEntrada = discrepanciasAlmacenadas;
          actualizarVistaDiscrepancias();
        });
    } else {
      discrepanciasAlmacenadas.splice(idx, 1);
      _discrepanciasEntrada = discrepanciasAlmacenadas;
      actualizarVistaDiscrepancias();
    }
  }
}

/**
 * Restablece el campo Físico/Recibido al valor documentado.
 */
function resetarCampoDiscrepancia(valorDocumentado) {
  const allRows = document.querySelectorAll(".val-table tbody tr");
  allRows.forEach((row) => {
    const spanDoc = row.querySelector(".val-doc");
    if (!spanDoc || spanDoc.textContent.trim() !== valorDocumentado) return;

    const input = row.querySelector("input.val-input");
    const select = row.querySelector("select.val-input");
    const iconCell = row.querySelector("td:nth-child(4)");

    if (input) {
      input.value = valorDocumentado;
      input.classList.remove("is-warn", "is-danger");
      input.classList.add("is-ok");
    }
    if (select) {
      select.value = valorDocumentado;
      select.classList.remove("is-warn", "is-danger");
      select.classList.add("is-ok");
    }
    if (iconCell) {
      iconCell.innerHTML = '<i class="fas fa-check-circle st-ok"></i>';
    }
  });
}

function cmpField(input, expected) {
  const row = input.closest("tr");
  const iconCell = row?.querySelector("td:nth-child(4)");
  const val = input.value.trim();
  input.classList.remove("is-ok", "is-warn", "is-danger");
  if (!val) {
    if (iconCell)
      iconCell.innerHTML = '<i class="fas fa-minus-circle st-empty"></i>';
    return;
  }
  if (val === expected) {
    input.classList.add("is-ok");
    if (iconCell)
      iconCell.innerHTML = '<i class="fas fa-check-circle st-ok"></i>';
  } else {
    const ratio =
      lev(val.toLowerCase(), expected.toLowerCase()) /
      Math.max(val.length, expected.length);
    if (ratio < 0.4) {
      input.classList.add("is-warn");
      if (iconCell)
        iconCell.innerHTML =
          '<i class="fas fa-exclamation-triangle st-warn"></i>';
    } else {
      input.classList.add("is-danger");
      if (iconCell) iconCell.innerHTML = '<i class="fas fa-ban st-danger"></i>';
    }
  }
  checkApproveBtn();
}

function lev(a, b) {
  const m = a.length,
    n = b.length;
  const dp = Array.from({ length: m + 1 }, (_, i) =>
    Array.from({ length: n + 1 }, (_, j) => (i === 0 ? j : j === 0 ? i : 0)),
  );
  for (let i = 1; i <= m; i++)
    for (let j = 1; j <= n; j++)
      dp[i][j] =
        a[i - 1] === b[j - 1]
          ? dp[i - 1][j - 1]
          : 1 + Math.min(dp[i - 1][j - 1], dp[i - 1][j], dp[i][j - 1]);
  return dp[m][n];
}

/* ── Check botón aprobar ─────────────────────── */
function checkApproveBtn() {
  const dangerInputs = document.querySelectorAll(
    "#tab_validacion .val-input.is-danger",
  ).length;
  const hasBlockerExt = blockerDiscs.size > 0;
  const btn = document.getElementById("btn_approve");
  if (btn) btn.disabled = dangerInputs > 0 || hasBlockerExt;
}

function selectCarga(el) {
  document
    .querySelectorAll(".carga-item")
    .forEach((c) => c.classList.remove("active"));
  el.classList.add("active");
}

function recepcionesLimpiarUrl() {
  if (!window.history || !window.history.replaceState) return;
  const urlLimpia = window.location.pathname;
  window.history.replaceState({}, document.title, urlLimpia);
}

/* ── Aprobar / Rechazar ──────────────────────── */
function aprobar() {
  // Validar que existe recepción actual
  if (!_entradaActual || !_entradaActual.id_entrada) {
    showToast("❌ Error: No hay recepción seleccionada", "danger");
    return;
  }

  const idEntrada = _entradaActual.id_entrada;
  const idEntradaVehiculo = _entradaActual.id_entrada_vehiculo;
  const turno = _entradaActual.turno || "—";
  const cliente = _entradaActual.cliente || "—";
  const placa = _entradaActual.placa || "—";

  // Mostrar confirmación con SweetAlert
  Swal.fire({
    title: "¿Aprobar Recepción?",
    html: `
      <div style="text-align: left; font-size: 0.95rem;">
        <p><strong>Folio:</strong> ${turno}</p>
        <p><strong>Cliente:</strong> ${cliente}</p>
        <p><strong>Placa:</strong> <span class="mono">${placa}</span></p>
        <hr style="margin: 0.8rem 0; border: none; border-top: 1px solid #e0e0e0;">
        <p style="margin-top: 1rem; color: #666;">
          <i class="fas fa-info-circle me-2"></i>
          Se actualizará el estado y se marcará como "En Maniobra"
        </p>
      </div>
    `,
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#198754",
    confirmButtonText: '<i class="fas fa-check me-1"></i> Sí, Aprobar',
    cancelButtonColor: "#6c757d",
    cancelButtonText: '<i class="fas fa-times me-1"></i> Cancelar',
    allowOutsideClick: false,
    allowEscapeKey: false,
  }).then((result) => {
    if (result.isConfirmed) {
      confirmarAprobacion(idEntrada, idEntradaVehiculo);
    }
  });
}

function confirmarAprobacion(idEntrada, idEntradaVehiculo) {
  // Validar compatibilidad entre Tipo y Pies
  const validacionTipoPies = validarCompatibilidadTipoPies();
  if (!validacionTipoPies.valido) {
    Swal.fire({
      title: "⚠ Validación de Contenedor",
      text: validacionTipoPies.mensaje,
      icon: "warning",
      confirmButtonColor: "#ffc107",
      confirmButtonText: '<i class="fas fa-arrow-left me-1"></i> Volver',
      allowOutsideClick: false,
      allowEscapeKey: false,
    });
    return;
  }

  // Mostrar indicador de carga
  const btnApprove = document.getElementById("btn_approve");
  const originalContent = btnApprove.innerHTML;
  btnApprove.innerHTML =
    '<i class="fas fa-spinner fa-spin me-1"></i> Procesando...';
  btnApprove.disabled = true;

  // Llamar al servidor para aprobar
  recepcionesAprobarRecepcion(idEntrada, idEntradaVehiculo)
    .done(function (response) {
      if (response.tipo === "SUCCESS") {
        // Limpiar campos
        limpiarDatosGenerales();
        limpiarContenedorCarga();

        // Mostrar alerta de éxito
        Swal.fire({
          title: "¡Recepción Aprobada!",
          html: `
            <div style="text-align: left; font-size: 0.95rem;">
              <p><strong>Estado:</strong> <span class="badge bg-success">${response.estado_clave}</span></p>
              <p><strong>Razón:</strong> ${response.razon}</p>
              <p style="margin-top: 1rem; color: #666; font-size: 0.85rem;">
                <i class="fas fa-sync me-1"></i>
                Recargando página en 2 segundos...
              </p>
            </div>
          `,
          icon: "success",
          confirmButtonColor: "#198754",
          confirmButtonText: "Aceptar",
          allowOutsideClick: false,
          allowEscapeKey: false,
          timer: 3000,
          timerProgressBar: true,
        }).then(() => {
          recepcionesLimpiarUrl();
          location.reload();
        });
      } else {
        btnApprove.innerHTML = originalContent;
        btnApprove.disabled = false;

        Swal.fire({
          title: "Error",
          text: response.mensaje,
          icon: "error",
          confirmButtonColor: "#dc3545",
          confirmButtonText: "Aceptar",
        });
      }
    })
    .fail(function (xhr, status, error) {
      console.error("Error al aprobar recepción:", error);
      btnApprove.innerHTML = originalContent;
      btnApprove.disabled = false;

      Swal.fire({
        title: "Error de Conexión",
        text: "No se pudo conectar al servidor. Intenta de nuevo.",
        icon: "error",
        confirmButtonColor: "#dc3545",
        confirmButtonText: "Aceptar",
      });
    });
}

function limpiarDatosGenerales() {
  const tablaDatos = document.querySelector(
    "#card_datos_generales .val-table tbody",
  );
  if (tablaDatos) {
    // Limpiar inputs
    const inputs = tablaDatos.querySelectorAll(".val-input");
    inputs.forEach((input) => {
      input.value = "";
    });

    // Resetear estados visuales
    const estados = tablaDatos.querySelectorAll(".st-empty, .st-ok, .st-diff");
    estados.forEach((est) => {
      est.className = "fas fa-minus-circle st-empty";
    });
  }
}

function limpiarContenedorCarga() {
  // Resetear título
  const titulo = document.getElementById("titulo_carga_activa");
  if (titulo) {
    titulo.innerHTML =
      'Contenedor — <span class="mono text-white-50">sin selección</span>';
  }

  // Limpiar tabla de contenedor/carga
  const tablaContenedor = document.querySelectorAll(".val-table")[1];
  if (tablaContenedor) {
    const tbody = tablaContenedor.querySelector("tbody");
    if (tbody) {
      // Limpiar inputs
      const inputs = tbody.querySelectorAll(".val-input");
      inputs.forEach((input) => {
        input.value = "";
      });

      // Resetear estados visuales
      const estados = tbody.querySelectorAll(".st-empty, .st-ok, .st-diff");
      estados.forEach((est) => {
        est.className = "fas fa-minus-circle st-empty";
      });
    }
  }
}

function limpiarTodosLosInputsFisico() {
  // Limpiar inputs de Datos Generales
  const tablaDatosGenerales = document.querySelector(
    "#card_datos_generales .val-table tbody",
  );
  if (tablaDatosGenerales) {
    const inputs = tablaDatosGenerales.querySelectorAll(".val-input");
    inputs.forEach((input) => {
      input.value = "";
      input.className = "val-input";
    });

    const selects = tablaDatosGenerales.querySelectorAll("select.val-input");
    selects.forEach((select) => {
      select.value = "";
      select.className = "val-input";
    });
  }

  // Limpiar inputs de Contenedor/Carga
  const tablaContenedor = document.querySelectorAll(".val-table")[1];
  if (tablaContenedor) {
    const tbody = tablaContenedor.querySelector("tbody");
    if (tbody) {
      const inputs = tbody.querySelectorAll("input.val-input");
      inputs.forEach((input) => {
        input.value = "";
        input.className = "val-input";
      });

      const selects = tbody.querySelectorAll("select.val-input");
      selects.forEach((select) => {
        select.value = "";
        select.className = "val-input";
      });

      // Resetear iconos de estado
      const iconos = tbody.querySelectorAll("td:nth-child(4) i");
      iconos.forEach((icono) => {
        icono.className = "fas fa-minus-circle st-empty";
      });
    }
  }
}

function openRejectModal() {
  new bootstrap.Modal(document.getElementById("modal_rechazo")).show();
}

function confirmRechazo() {
  const modalEl = document.getElementById("modal_rechazo");
  const textareaDesc = document.getElementById("txt_motivo_rechazo");

  const descripcion = textareaDesc ? textareaDesc.value.trim() : "";

  if (!descripcion) {
    Swal.fire({
      icon: "warning",
      title: "Campo requerido",
      text: "Por favor ingrese la descripción del rechazo.",
      confirmButtonColor: "#dc3545",
    });
    return;
  }

  if (!_entradaActual || !_entradaActual.id_entrada) {
    showToast("No hay recepción seleccionada", "danger");
    return;
  }

  bootstrap.Modal.getInstance(document.getElementById("modal_rechazo")).hide();

  recepcionesRechazarRecepcion(
    _entradaActual.id_entrada,
    _entradaActual.id_entrada_vehiculo,
    descripcion,
  )
    .done(function (res) {
      if (res.tipo === "SUCCESS") {
        // Limpiar todos los inputs de físico/recibido
        limpiarTodosLosInputsFisico();

        Swal.fire({
          icon: "success",
          title: "Recepción Rechazada",
          text: "La solicitud ha sido rechazada correctamente.",
          confirmButtonColor: "#dc3545",
          timer: 3000,
          timerProgressBar: true,
        }).then(() => location.reload());
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: res.mensaje || "No se pudo rechazar la recepción.",
          confirmButtonColor: "#dc3545",
        });
      }
    })
    .fail(function () {
      Swal.fire({
        icon: "error",
        title: "Error de conexión",
        text: "No se pudo conectar con el servidor.",
        confirmButtonColor: "#dc3545",
      });
    });
}

/* ── Tarjado ─────────────────────────────────── */
let tarjaCount = 2;

function addTarja() {
  tarjaCount++;
  const c = document.getElementById("tarjas_container");
  const d = document.createElement("div");
  d.className = "tarja-card mt-3";
  d.innerHTML = `
    <div class="tarja-num">TARJA #${tarjaCount}</div>
    <div class="tarja-field mb-2"><label class="form-label">N° Contenedor</label><input type="text" class="form-control form-control-sm" placeholder="MSCU…"></div>
    <div class="tarja-field mb-2"><label class="form-label">Descripción</label><input type="text" class="form-control form-control-sm" placeholder="Descripción de la mercancía…"></div>
    <div class="tarja-field mb-2"><label class="form-label">Cantidad bultos</label><input type="number" class="form-control form-control-sm" placeholder="0" oninput="updateTotals()"></div>
    <div class="tarja-field mb-2"><label class="form-label">Tipo embalaje</label>
      <select class="form-select form-select-sm"><option>Cajas de cartón</option><option>Tarimas/Pallets</option><option>Sacos</option><option>Bultos</option></select></div>
    <div class="tarja-field mb-2"><label class="form-label">Peso (kg)</label><input type="number" class="form-control form-control-sm" placeholder="0" oninput="updateTotals()"></div>
    <div class="tarja-field mb-2"><label class="form-label">Observaciones</label><input type="text" class="form-control form-control-sm" placeholder="…"></div>
    <div class="d-flex align-items-center mt-2 gap-2">
      <span class="badge bg-warning text-dark">En captura</span>
      <button class="btn btn-outline-danger btn-sm ms-auto" onclick="removeTarja(this)"><i class="fas fa-trash"></i></button>
    </div>`;
  c.appendChild(d);
  document.getElementById("badge_tarjas").textContent = tarjaCount;
  updateTotals();
}

function removeTarja(btn) {
  btn.closest(".tarja-card").remove();
  tarjaCount = Math.max(0, document.querySelectorAll(".tarja-card").length);
  document.getElementById("badge_tarjas").textContent = tarjaCount;
  updateTotals();
}

function updateTotals() {
  const cards = document.querySelectorAll(".tarja-card");
  let bultos = 0;
  cards.forEach((c) => {
    const inp = c.querySelectorAll('input[type="number"]')[0];
    bultos += parseInt(inp?.value || 0);
  });
  document.getElementById("tot_tarjas").textContent = cards.length;
  document.getElementById("tot_bultos").textContent = bultos || 218;
  document.getElementById("cuadre_bultos").textContent = bultos || 218;
}

/* ── Toast ───────────────────────────────────── */
function showToast(msg, type) {
  const colors = {
    success: "#198754",
    danger: "#dc3545",
    info: "#0dcaf0",
    warning: "#ffc107",
  };
  const area = document.getElementById("toastArea");
  const t = document.createElement("div");
  t.className = "toast show align-items-center text-white border-0 mb-2";
  t.style.background = colors[type] || colors.info;
  t.innerHTML = `<div class="d-flex"><div class="toast-body fw-semibold">${msg}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast').remove()"></button></div>`;
  area.appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

/* ════════════════════════════════════════════════════
   DISCREPANCIAS — lógica principal
════════════════════════════════════════════════════ */
let discrepanciasAlmacenadas = [];

function addDiscrepancia() {
  if (!_entradaActual || !_entradaActual.id_entrada) {
    Swal.fire({
      icon: "warning",
      title: "No hay entrada cargada",
      text: "Debe seleccionar una entrada primero",
      confirmButtonColor: "#0d6efd",
    });
    return;
  }

  document.getElementById("disc_tipo_select").value = "";
  document.getElementById("disc_dato_manifestado").value = "";
  document.getElementById("disc_dato_recibido").value = "";
  document.getElementById("disc_observaciones").value = "";

  recepcionesObtenerCatalogoDiscrepancias()
    .done(function (res) {
      if (res.tipo === "SUCCESS" && Array.isArray(res.data)) {
        const select = document.getElementById("disc_tipo_select");
        select.innerHTML = '<option value="">— Seleccionar tipo —</option>';
        res.data.forEach((disc) => {
          const option = document.createElement("option");
          option.value = disc.id_discrepancia;
          option.textContent = disc.nombre;
          select.appendChild(option);
        });
      }
    })
    .fail(function () {});

  const modal = new bootstrap.Modal(
    document.getElementById("modal_agregar_discrepancia"),
  );
  modal.show();
}

function guardarDiscrepanciaGeneral() {
  const idTipo = document.getElementById("disc_tipo_select").value;
  const datoManifestado = document
    .getElementById("disc_dato_manifestado")
    .value.trim();
  const datoRecibido = document
    .getElementById("disc_dato_recibido")
    .value.trim();
  const observaciones = document
    .getElementById("disc_observaciones")
    .value.trim();

  if (!idTipo) {
    Swal.fire({
      icon: "warning",
      title: "Campo requerido",
      text: "Debe seleccionar un tipo de discrepancia",
      confirmButtonColor: "#fd7e14",
    });
    return;
  }
  if (!datoManifestado) {
    Swal.fire({
      icon: "warning",
      title: "Campo requerido",
      text: "Debe ingresar el dato documentado",
      confirmButtonColor: "#fd7e14",
    });
    return;
  }
  if (!datoRecibido) {
    Swal.fire({
      icon: "warning",
      title: "Campo requerido",
      text: "Debe ingresar el dato recibido",
      confirmButtonColor: "#fd7e14",
    });
    return;
  }

  const params = {
    id_entrada: _entradaActual.id_entrada,
    id_entrada_vehiculo: _entradaActual.id_entrada_vehiculo,
    id_discrepancia: idTipo,
    dato_manifestado: datoManifestado,
    dato_recibido: datoRecibido,
    observaciones: observaciones,
  };

  recepcionesGuardarDiscrepancia(params)
    .done(function (res) {
      if (res.tipo === "SUCCESS") {
        bootstrap.Modal.getInstance(
          document.getElementById("modal_agregar_discrepancia"),
        ).hide();
        Swal.fire({
          icon: "success",
          title: "¡Discrepancia guardada!",
          text: "La discrepancia ha sido registrada correctamente",
          confirmButtonColor: "#198754",
          timer: 2000,
        });
        cargarDiscrepancias();
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: res.mensaje || "No se pudo guardar la discrepancia",
          confirmButtonColor: "#dc3545",
        });
      }
    })
    .fail(function () {
      Swal.fire({
        icon: "error",
        title: "Error de conexión",
        text: "No se pudo conectar con el servidor",
        confirmButtonColor: "#dc3545",
      });
    });
}

function cargarDiscrepancias() {
  if (!_entradaActual || !_entradaActual.id_entrada) return;

  recepcionesObtenerDiscrepancias(
    _entradaActual.id_entrada,
    _entradaActual.id_entrada_vehiculo,
  )
    .done(function (res) {
      if (res.tipo === "SUCCESS" && Array.isArray(res.data)) {
        discrepanciasAlmacenadas = res.data;
        _discrepanciasEntrada = res.data;
        renderDiscrepanciasCard(res.data, []);
        aplicarEstilosDiscrepancias(res.data);
      }
    })
    .fail(function () {});
}

/**
 * Renderiza la card de discrepancias con diseño mejorado.
 * Muestra entradas y cargas unificadas.
 */
function renderDiscrepanciasCard(discEntrada, discCarga) {
  const container = document.getElementById("discrepancias_container");
  if (!container) return;

  const todas = [
    ...(discEntrada || []).map((d) => ({ ...d, _origen: "entrada" })),
    ...(discCarga || []).map((d) => ({ ...d, _origen: "carga" })),
  ];

  // Actualizar badge
  const badge = document.getElementById("badge_disc_ext");
  if (badge) {
    badge.textContent =
      todas.length === 0
        ? "Sin registros"
        : todas.length + " registrada" + (todas.length === 1 ? "" : "s");
  }

  if (todas.length === 0) {
    container.innerHTML = `
      <div class="disc-empty-state">
        <div class="disc-empty-icon"><i class="fas fa-clipboard-check"></i></div>
        <div class="disc-empty-title">Sin discrepancias registradas</div>
        <div class="disc-empty-sub">Los campos están dentro de los parámetros documentados</div>
      </div>`;
    return;
  }

  // Agrupar por severidad
  const porSeveridad = {};
  todas.forEach((d) => {
    const sev = d.severidad || "Baja";
    if (!porSeveridad[sev]) porSeveridad[sev] = [];
    porSeveridad[sev].push(d);
  });

  const sevOrder = ["Alta", "Media", "Baja"];
  const sevConfig = {
    Alta: {
      label: "Alta Severidad",
      icon: "fa-ban",
      cls: "disc-card-alta",
      badgeCls: "disc-badge-alta",
      dotCls: "disc-dot-alta",
    },
    Media: {
      label: "Severidad Media",
      icon: "fa-exclamation-triangle",
      cls: "disc-card-media",
      badgeCls: "disc-badge-media",
      dotCls: "disc-dot-media",
    },
    Baja: {
      label: "Severidad Baja",
      icon: "fa-info-circle",
      cls: "disc-card-baja",
      badgeCls: "disc-badge-baja",
      dotCls: "disc-dot-baja",
    },
  };

  let html = "";

  sevOrder.forEach((sev) => {
    if (!porSeveridad[sev]) return;
    const cfg = sevConfig[sev];
    porSeveridad[sev].forEach((disc) => {
      const globalIdx = todas.indexOf(disc);
      const origen = disc._origen;
      const origenLabel =
        origen === "carga"
          ? '<span class="disc-origen-tag disc-origen-carga">Carga</span>'
          : '<span class="disc-origen-tag disc-origen-entrada">Entrada</span>';

      // Solo encabezado, sin cuerpo de detalle
      html += `
        <div class="disc-card ${cfg.cls}">
          <div class="disc-card-header">
            <div class="disc-card-left">
              <span class="${cfg.dotCls}"></span>
              <i class="fas ${cfg.icon} disc-card-icon"></i>
              <div class="disc-card-title">${disc.descripcion_discrepancia || "Discrepancia"}</div>
            </div>
            <div class="disc-card-right">
              ${origenLabel}
              <span class="${cfg.badgeCls}">${sev}</span>
              <button class="disc-card-del" onclick="eliminarDiscrepancia(${globalIdx}, '${origen}')" title="Eliminar discrepancia">
                <i class="fas fa-trash-alt"></i>
              </button>
            </div>
          </div>
        </div>`;
    });
  });

  container.innerHTML = html;
}

/**
 * Actualiza la vista combinando discrepancias de entrada y carga.
 */
function actualizarVistaDiscrepancias() {
  renderDiscrepanciasCard(_discrepanciasEntrada, _discrepanciasCarga);
}

function mostrarDiscrepanciasEnUI(discrepancias) {
  renderDiscrepanciasCard(discrepancias, []);
}

function eliminarDiscrepancia(idx, origen = "entrada") {
  const lista =
    origen === "carga" ? _discrepanciasCarga : discrepanciasAlmacenadas;
  const disc = lista ? lista[idx] : null;

  Swal.fire({
    icon: "warning",
    title: "¿Eliminar discrepancia?",
    text: "Esta acción no se puede deshacer",
    showCancelButton: true,
    confirmButtonColor: "#dc3545",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar",
    buttonsStyling: true,
  }).then((result) => {
    if (result.isConfirmed) {
      // 1. Resetear el campo Físico/Recibido al valor documentado
      if (disc && disc.dato_manifestado) {
        resetarCampoDiscrepancia(disc.dato_manifestado);
        // Limpiar de _autoDiscrepancias si era auto-creada
        for (const [key, val] of Object.entries(_autoDiscrepancias)) {
          if (val.id_secuencia === disc.id_secuencia) {
            delete _autoDiscrepancias[key];
            break;
          }
        }
      }

      // 2. Eliminar en el backend si tiene id_secuencia
      if (disc && disc.id_secuencia && _entradaActual) {
        recepcionesEliminarDiscrepancia(
          _entradaActual.id_entrada,
          _entradaActual.id_entrada_vehiculo,
          disc.id_discrepancia,
          disc.id_secuencia,
        ).fail(function () {});
      }

      // 3. Eliminar localmente
      if (origen === "carga") {
        _discrepanciasCarga.splice(idx, 1);
      } else {
        discrepanciasAlmacenadas.splice(idx, 1);
        _discrepanciasEntrada = discrepanciasAlmacenadas;
      }
      actualizarVistaDiscrepancias();

      Swal.fire({
        icon: "success",
        title: "¡Eliminada!",
        text: "La discrepancia ha sido eliminada correctamente",
        confirmButtonColor: "#198754",
        timer: 1500,
        showConfirmButton: false,
      });
    }
  });
}

/**
 * Aplica estilos visuales a los inputs de la tabla según las discrepancias detectadas.
 * Cambia: input color, icono Est., y valor de Físico/Recibido si hay discrepancia.
 */
function aplicarEstilosDiscrepancias(discrepancias) {
  if (!discrepancias || discrepancias.length === 0) return;

  const coloresMap = {
    Alta: {
      bgClass: "is-danger",
      iconClass: "fa-ban",
      iconSt: "st-danger",
    },
    Media: {
      bgClass: "is-warn",
      iconClass: "fa-exclamation-triangle",
      iconSt: "st-warn",
    },
    Baja: {
      bgClass: "is-warn",
      iconClass: "fa-exclamation-circle",
      iconSt: "st-warn",
    },
  };

  // Para cada discrepancia, buscar el campo que coincida con dato_manifestado
  discrepancias.forEach((disc) => {
    const datoManifestado = (disc.dato_manifestado || "").trim();
    const datoRecibido = (disc.dato_recibido || "").trim();
    const severidad = disc.severidad || "Baja";
    const estilos = coloresMap[severidad] || coloresMap["Baja"];

    if (!datoManifestado) return;

    // Buscar el input cuyo val-doc coincida con dato_manifestado
    const allRows = document.querySelectorAll(".val-table tbody tr");
    allRows.forEach((row) => {
      const spanDoc = row.querySelector(".val-doc");
      if (!spanDoc) return;

      const docText = spanDoc.textContent.trim();
      if (docText !== datoManifestado) return;

      // Encontramos la fila con discrepancia
      const input = row.querySelector("input.val-input");
      const iconCell = row.querySelector("td:nth-child(4)");

      // Cambiar el input: color + valor recibido
      if (input) {
        input.classList.remove("is-ok", "is-warn", "is-danger");
        input.classList.add(estilos.bgClass);
        if (datoRecibido) {
          input.value = datoRecibido;
        }
      }

      // Cambiar el icono de Est.
      if (iconCell) {
        iconCell.innerHTML = `<i class="fas ${estilos.iconClass} ${estilos.iconSt}"></i>`;
      }
    });
  });
}

/**
 * Autoriza una discrepancia registrada según su severidad
 */
function autorizarDiscrepancia(idx, origen = "entrada") {
  const listaDisc =
    origen === "carga" ? _discrepanciasCarga : discrepanciasAlmacenadas;

  if (!listaDisc || idx >= listaDisc.length) {
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Discrepancia no encontrada",
      confirmButtonColor: "#dc3545",
    });
    return;
  }

  const disc = listaDisc[idx];
  const severidad = disc.severidad || "Baja";
  const severidadColor =
    {
      Alta: "#dc3545",
      Media: "#fd7e14",
      Baja: "#0d6efd",
    }[severidad] || "#0d6efd";

  let html = `
    <div style="text-align: left;">
      <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid ${severidadColor};">
        <div style="font-weight: 600; font-size: 1rem; color: #212529; margin-bottom: 8px;">
          ${disc.descripcion_discrepancia || "Discrepancia sin descripción"}
        </div>
        <div style="font-size: 0.7rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
          ${severidad} Severidad
        </div>
      </div>
      
      <div style="background: #fff; margin: 15px 0; padding: 12px; border-radius: 6px; border: 1px solid #dee2e6;">
        <div style="margin-bottom: 12px;">
          <span style="font-weight: 600; color: #495057; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 4px;"><i class="fas fa-file-alt me-1"></i>Documentado</span>
          <span style="font-family: Courier New, monospace; font-size: 0.9rem; color: #212529; background: #f8f9fa; padding: 8px; border-radius: 4px; display: block; word-break: break-word;">${disc.dato_manifestado || "—"}</span>
        </div>
        <div style="margin-bottom: 12px;">
          <span style="font-weight: 600; color: #495057; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 4px;"><i class="fas fa-hand-paper me-1"></i>Recibido</span>
          <span style="font-family: Courier New, monospace; font-size: 0.9rem; color: #212529; background: #f8f9fa; padding: 8px; border-radius: 4px; display: block; word-break: break-word;">${disc.dato_recibido || "—"}</span>
        </div>
        ${
          disc.observaciones
            ? `<div>
          <span style="font-weight: 600; color: #495057; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 4px;"><i class="fas fa-comment-alt me-1"></i>Observaciones</span>
          <span style="font-size: 0.85rem; color: #495057; padding: 8px; background: #f8f9fa; border-radius: 4px; display: block;">${disc.observaciones}</span>
        </div>`
            : ""
        }
      </div>
  `;

  if (severidad === "Baja") {
    html += `
      <div style="background: #e6f7ff; color: #0050b3; padding: 10px; border-radius: 6px; border: 1px solid #91d5ff; font-size: 0.8rem; margin-top: 15px;">
        <i class="fas fa-info-circle me-1"></i>
        <strong>Severidad Baja:</strong> Esta discrepancia se registrará automáticamente como informativa, sin necesidad de autorización.
      </div>
    `;
  } else if (severidad === "Media") {
    html += `
      <div style="background: #fff7e6; color: #7d4e00; padding: 10px; border-radius: 6px; border: 1px solid #ffd591; font-size: 0.8rem; margin-top: 15px;">
        <i class="fas fa-exclamation-triangle me-1"></i>
        <strong>Severidad Media:</strong> El supervisor debe autorizar o rechazar este cambio. La operación continúa si se autoriza, o se detiene si se rechaza.
      </div>
    `;
  } else if (severidad === "Alta") {
    html += `
      <div style="background: #fff1f0; color: #7d0000; padding: 10px; border-radius: 6px; border: 1px solid #ffccc7; font-size: 0.8rem; margin-top: 15px;">
        <i class="fas fa-ban me-1"></i>
        <strong>Severidad Alta:</strong> El supervisor debe autorizar la cancelación de esta operación o rechazarla.
      </div>
    `;
  }

  html += `</div>`;

  Swal.fire({
    title: "Resolución de Discrepancia",
    html: html,
    icon: "question",
    showDenyButton: severidad !== "Baja",
    showCancelButton: true,
    confirmButtonColor: severidad === "Media" ? "#198754" : "#fd7e14",
    denyButtonColor: "#dc3545",
    cancelButtonColor: "#6c757d",
    confirmButtonText:
      severidad === "Baja"
        ? "Aceptar"
        : severidad === "Media"
          ? "Autorizar"
          : "Aceptar Cancelación",
    denyButtonText: "Rechazar",
    cancelButtonText: "Cancelar",
    allowOutsideClick: false,
    allowEscapeKey: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const accion =
        severidad === "Baja"
          ? "informativa"
          : severidad === "Media"
            ? "autorizar_media"
            : "autorizar_alta";

      procesarAutorizacionDiscrepancia(
        disc.id_entrada,
        disc.id_entrada_vehiculo,
        disc.id_discrepancia,
        disc.id_secuencia,
        accion,
        "CONFIRMADA",
        idx,
        origen,
      );
    } else if (result.isDenied) {
      procesarAutorizacionDiscrepancia(
        disc.id_entrada,
        disc.id_entrada_vehiculo,
        disc.id_discrepancia,
        disc.id_secuencia,
        "rechazar",
        "RECHAZADA",
        idx,
        origen,
      );
    }
  });
}

/**
 * Procesa la autorización de la discrepancia en el backend
 */
function procesarAutorizacionDiscrepancia(
  idEntrada,
  idEntradaVehiculo,
  idDiscrepancia,
  idSecuencia,
  accion,
  estado,
  idx,
  origen,
) {
  recepcionesAutorizarDiscrepancia(
    idEntrada,
    idEntradaVehiculo,
    idDiscrepancia,
    idSecuencia,
    accion,
  )
    .done(function (res) {
      console.log("[procesarAutorizacionDiscrepancia] Respuesta:", res);
      if (res.tipo === "SUCCESS") {
        // Remover de la lista local usando el ID de la discrepancia y secuencia
        let listaDisc =
          origen === "carga" ? _discrepanciasCarga : _discrepanciasEntrada;

        if (listaDisc && Array.isArray(listaDisc)) {
          // Buscar el índice de la discrepancia por id_discrepancia e id_secuencia
          const indexToRemove = listaDisc.findIndex(
            (d) =>
              d.id_discrepancia === idDiscrepancia &&
              d.id_secuencia === idSecuencia,
          );

          if (indexToRemove !== -1) {
            listaDisc.splice(indexToRemove, 1);
          }
        }

        actualizarVistaDiscrepancias();

        Swal.fire({
          icon: "success",
          title: "¡Discrepancia " + estado + "!",
          text:
            "La discrepancia ha sido " +
            (estado === "CONFIRMADA" ? "autorizada" : "rechazada") +
            " correctamente",
          confirmButtonColor: "#198754",
          timer: 2000,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: res.mensaje || "No se pudo procesar la autorización",
          confirmButtonColor: "#dc3545",
        });
      }
    })
    .fail(function (xhr, status, error) {
      console.error(
        "[procesarAutorizacionDiscrepancia] Error:",
        status,
        error,
        xhr.responseText,
      );
      Swal.fire({
        icon: "error",
        title: "Error de conexión",
        text: "No se pudo conectar con el servidor",
        confirmButtonColor: "#dc3545",
      });
    });
}

/**
 * Carga los permisos del usuario actual desde el backend
 */
function cargarPermisosUsuario() {
  recepcionesObtenerPermisosUsuario()
    .done(function (res) {
      console.log("[cargarPermisosUsuario] Respuesta:", res);
      if (res.tipo === "SUCCESS" && res.data) {
        permisoDiscrepancias = res.data.tiene_permiso_discrepancias === 1;
        console.log(
          "[cargarPermisosUsuario] Permiso cargado:",
          permisoDiscrepancias,
        );
      } else {
        console.warn("[cargarPermisosUsuario] Respuesta sin datos:", res);
        permisoDiscrepancias = false;
      }
    })
    .fail(function (xhr, status, error) {
      console.error("[cargarPermisosUsuario] Error:", status, error);
      console.error("[cargarPermisosUsuario] Response:", xhr.responseText);
      permisoDiscrepancias = false;
    });
}

function eir3dSetSize(size) {
  const root = document.getElementById("eir3d");
  if (!root) return;
  const is20 = size === 20;
  root.classList.toggle("eir3d-20", is20);
  root.classList.toggle("eir3d-40", !is20);
}

let eir3dPisoModo = "externo";
let _eirDanoLastPosId = null;

if (!window._eirDanios) window._eirDanios = {};

function eirCaraLabel(caraId) {
  return (
    {
      puerta: "Panel Trasero",
      izquierda: "Lateral Izquierdo",
      derecha: "Lateral Derecho",
      techo: "Techo",
      pisoExterno: "Piso Externo",
      pisoInterno: "Piso Interior",
      atras: "Panel Frontal",
    }[caraId] || caraId || ""
  );
}

function eirAbrirDanoModal(posEl) {
  const posId = posEl?.id || "";
  if (!posId) return;

  const caraId = posEl.closest(".cara")?.id || "";
  const panel = (posEl.textContent || "").trim();

  _eirDanoLastPosId = posId;

  const seccionEl = document.getElementById("eir_dano_seccion");
  const panelEl = document.getElementById("eir_dano_panel");
  const posIdEl = document.getElementById("eir_dano_pos_id");
  const caraIdEl = document.getElementById("eir_dano_cara_id");
  const tipoEl = document.getElementById("eir_dano_tipo");
  const sevEl = document.getElementById("eir_dano_severidad");
  const obsEl = document.getElementById("eir_dano_observaciones");

  if (seccionEl) seccionEl.textContent = eirCaraLabel(caraId);
  if (panelEl) panelEl.textContent = panel || posId;
  if (posIdEl) posIdEl.value = posId;
  if (caraIdEl) caraIdEl.value = caraId;

  const prev = window._eirDanios[posId] || null;
  if (tipoEl) tipoEl.value = prev?.tipo || "";
  if (sevEl) sevEl.value = prev?.severidad || "";
  if (obsEl) obsEl.value = prev?.observaciones || "";

  const modalEl = document.getElementById("modal_eir_dano");
  if (!modalEl) return;
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
  modal.show();
}

function eirGuardarDano() {
  const posId = document.getElementById("eir_dano_pos_id")?.value || "";
  const caraId = document.getElementById("eir_dano_cara_id")?.value || "";
  const tipo = document.getElementById("eir_dano_tipo")?.value || "";
  const severidad = document.getElementById("eir_dano_severidad")?.value || "";
  const observaciones =
    document.getElementById("eir_dano_observaciones")?.value?.trim() || "";

  window._eirDanios[posId] = { caraId, tipo, severidad, observaciones };

  const root = document.getElementById("eir3d");
  const posEl = root?.querySelector(`#${CSS.escape(posId)}`) || null;
  if (posEl) posEl.classList.add("has-dano");

  const modalEl = document.getElementById("modal_eir_dano");
  if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
}


function eir3dSetView(view) {
  const root = document.getElementById("eir3d");
  if (!root) return;
  const contenedor = root.querySelector(".contenedor");

  const techo = root.querySelector("#techo");
  const pisoExterno = root.querySelector("#pisoExterno");
  const pisoInterno = root.querySelector("#pisoInterno");

  contenedor.className = "contenedor";

  if (techo) techo.style.display = "";
  if (pisoExterno) pisoExterno.style.display = "";
  if (pisoInterno) pisoInterno.style.display = "none";

  if (view === "panelTrasero") {
    contenedor.classList.add("posPuerta");
    return;
  }

  if (view === "izquierda") {
    contenedor.classList.add("posIzquierda");
    return;
  }

  if (view === "derecha") {
    contenedor.classList.add("posDerecha");
    return;
  }

  if (view === "panelFrontal") {
    contenedor.classList.add("posFrente");
    return;
  }

  if (view === "techo") {
    contenedor.classList.add("posTecho");
    return;
  }

  if (view === "piso") {
    if (eir3dPisoModo === "interno") {
      if (pisoExterno) pisoExterno.style.display = "none";
      if (pisoInterno) pisoInterno.style.display = "";
      if (techo) techo.style.display = "none";
      contenedor.classList.add("posTecho");
    } else {
      if (pisoInterno) pisoInterno.style.display = "none";
      if (pisoExterno) pisoExterno.style.display = "";
      contenedor.classList.add("posPiso");
    }
    return;
  }

  if (view === "pisoExterno") {
    if (pisoInterno) pisoInterno.style.display = "none";
    if (pisoExterno) pisoExterno.style.display = "";
    contenedor.classList.add("posPiso");
    return;
  }

  if (view === "pisoInterno") {
    if (pisoExterno) pisoExterno.style.display = "none";
    if (pisoInterno) pisoInterno.style.display = "";
    if (techo) techo.style.display = "none";
    contenedor.classList.add("posTecho");
  }
}

function eir3dInit() {
  const root = document.getElementById("eir3d");
  if (!root) return;

  const tipoEquipo = document.getElementById("eir_tipo_equipo");
  if (tipoEquipo) {
    const applySize = () => {
      const val = (tipoEquipo.value || "").toString();
      eir3dSetSize(val.includes("20") ? 20 : 40);
    };
    tipoEquipo.addEventListener("change", applySize);
    applySize();
  }

  const grid = document.getElementById("eir_damage_grid");
  if (grid) {
    grid.addEventListener("click", (ev) => {
      const cell = ev.target.closest(".damage-cell");
      if (!cell || !grid.contains(cell)) return;
      const view = cell.dataset.eir3dView;
      const wasMarked = cell.classList.contains("marked");
      grid.querySelectorAll(".damage-cell.marked").forEach((c) => {
        c.classList.remove("marked");
      });
      cell.classList.add("marked");
      if (view === "piso" && wasMarked) {
        eir3dPisoModo = eir3dPisoModo === "externo" ? "interno" : "externo";
      }
      if (view) eir3dSetView(view);
    });
  }

  root.addEventListener("click", (ev) => {
    const pos = ev.target.closest(".posiciones");
    if (!pos || !root.contains(pos)) return;
    eirAbrirDanoModal(pos);
  });

  eir3dPisoModo = "externo";
  eir3dSetView("panelTrasero");
}

function recepcionesSetTab(tabId) {
  const panes = document.querySelectorAll(".tab-content .tab-pane");
  panes.forEach((p) => {
    p.classList.remove("show");
    p.classList.remove("active");
  });
  const target = document.getElementById(tabId);
  if (target) {
    target.classList.add("active");
    requestAnimationFrame(() => {
      target.classList.add("show");
    });
  }

  const order = ["tab_validacion", "tab_eir", "tab_tarjado"];
  const idx = order.indexOf(tabId);
  if (idx >= 0) {
    order.forEach((id, i) => {
      const step = document.querySelector(`.prog-step[data-tab="${id}"]`);
      if (!step) return;
      step.classList.toggle("active", i === idx);
      step.classList.toggle("done", i < idx);
    });
  }

  const qm = document.getElementById("rxQuickMenu");
  if (qm) {
    qm.querySelectorAll(".rx-qm-item.active").forEach((el) => {
      el.classList.remove("active");
    });
    const btn = qm.querySelector(`.rx-qm-item[data-tab-target="${tabId}"]`);
    if (btn) btn.classList.add("active");
  }
}

function recepcionesInitTabFromHash() {
  const allowed = new Set(["tab_validacion", "tab_eir", "tab_tarjado"]);

  const tabFromQuery = (() => {
    const t = new URLSearchParams(location.search || "").get("tab");
    if (!t) return "";
    const norm = t.toLowerCase().trim();
    if (allowed.has(t)) return t;
    if (norm === "eir") return "tab_eir";
    if (norm === "validacion" || norm === "validar") return "tab_validacion";
    if (norm === "tarjado") return "tab_tarjado";
    return "";
  })();

  const tabFromHash = (() => {
    const raw = (location.hash || "").replace("#", "");
    if (!raw) return "";
    return allowed.has(raw) ? raw : "";
  })();

  const tab = tabFromQuery || tabFromHash;
  if (!tab) return;
  recepcionesSetTab(tab);
}

function recepcionesInitTimelineNav() {
  const steps = document.querySelectorAll(".prog-step[data-tab]");
  steps.forEach((step) => {
    step.addEventListener("click", () => {
      const tabId = step.dataset.tab;
      if (tabId) recepcionesSetTab(tabId);
    });
    step.addEventListener("keydown", (ev) => {
      if (ev.key === "Enter" || ev.key === " ") {
        ev.preventDefault();
        const tabId = step.dataset.tab;
        if (tabId) recepcionesSetTab(tabId);
      }
    });
  });
}

function recepcionesInitQuickMenu() {
  const qm = document.getElementById("rxQuickMenu");
  const toggle = document.getElementById("rxQuickMenuToggle");
  if (!qm || !toggle) return;

  const stored = localStorage.getItem("rxQuickMenuCollapsed");
  if (stored === "1") qm.classList.add("collapsed");

  toggle.addEventListener("click", () => {
    qm.classList.toggle("collapsed");
    localStorage.setItem(
      "rxQuickMenuCollapsed",
      qm.classList.contains("collapsed") ? "1" : "0",
    );
  });

  qm.addEventListener("click", (ev) => {
    const btn = ev.target.closest(".rx-qm-item[data-tab-target]");
    if (!btn || !qm.contains(btn)) return;
    const tabId = btn.dataset.tabTarget;
    if (tabId) recepcionesSetTab(tabId);
  });
}

/* =======================================================
   GENERADOR DE PDF EIR
   ======================================================= */
function generarPDFEir() {
  // 1. Validar que exista una recepción seleccionada
  if (!_entradaActual || !_entradaActual.id_entrada) {
    Swal.fire({
      icon: "warning",
      title: "Sin selección",
      text: "Debes seleccionar una recepción primero para generar el EIR."
    });
    return;
  }

  const idEntrada = _entradaActual.id_entrada;
  const idVehiculo = _entradaActual.id_entrada_vehiculo;
  
  // Extraer los daños marcados en el modelo 3D
  const dañosEir = JSON.stringify(window._eirDanios || {});

  // 2. Crear formulario invisible
  const form = document.createElement("form");
  form.target = "_blank"; // Abre en nueva pestaña
  form.method = "POST";
  form.action = "componentes/recepciones/recepciones.controller.php";

  // Función auxiliar para crear inputs ocultos
  const addInput = (name, value) => {
    const inp = document.createElement("input");
    inp.type = "hidden";
    inp.name = name;
    inp.value = value;
    form.appendChild(inp);
  };

  addInput("action", "generarPdfEir");
  addInput("idEntrada", idEntrada);
  addInput("idEntradaVehiculo", idVehiculo);
  addInput("danos3d", dañosEir);

  // 3. Enviar al controlador
  document.body.appendChild(form);
  form.submit();
  document.body.removeChild(form);
}

// Escuchador de eventos global (Delegación de eventos)
// Esto asegura que el clic funcione aunque el botón esté dentro de una pestaña oculta
document.addEventListener("click", function(e) {
  // Busca si el clic fue en el botón o dentro de un ícono del botón
  const btnPdf = e.target.closest("#btn_generar_pdf");
  
  if (btnPdf) {
    e.preventDefault(); // Evita comportamientos extraños si es un link o submit
    generarPDFEir();
  }
});

/* ── Init ────────────────────────────────────── */
document.addEventListener("DOMContentLoaded", () => {
  checkApproveBtn();
  recepcionesInitTabFromHash();
  recepcionesInitTimelineNav();
  recepcionesInitQuickMenu();
  eir3dInit();
});

// Cargar permisos después de que todo esté listo
window.addEventListener("load", () => {
  cargarPermisosUsuario();
});
