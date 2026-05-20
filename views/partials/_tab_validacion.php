<div class="row g-3">

    <div class="col-md-12">
        <div class="card shadow-sm mb-3" id="card_datos_generales">
            <div class="card-header card-header-primary d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <span><i class="fas fa-id-card me-1"></i> Datos Generales</span>
                </div>
                <div></div>
            </div>
            <div class="card-body p-0">
                <table class="val-table">
                    <thead>
                        <tr>
                            <th style="width:160px">Campo</th>
                            <th><i class="fas fa-file-alt me-1"></i>Documentado</th>
                            <th><i class="fas fa-hand-paper me-1"></i>Físico / Recibido</th>
                            <th style="width:40px; text-align:center">Est.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="val-label">Operador</td>
                            <td><span class="val-doc">—</span></td>
                            <td><input class="val-input" type="text" value="" data-codigoCampoDiscrepancia="VEHICULO_CHOFER_NOMBRE" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Datos Generales')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty"></i></td>
                        </tr>
                        <tr>
                            <td class="val-label">Placas</td>
                            <td><span class="val-doc">—</span></td>
                            <td><input class="val-input" type="text" value="" data-codigoCampoDiscrepancia="VEHICULO_PLACAS" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Datos Generales')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty"></i></td>
                        </tr>
                        <tr>
                            <td class="val-label">Económico</td>
                            <td><span class="val-doc">—</span></td>
                            <td><input class="val-input" type="text" value="" data-codigoCampoDiscrepancia="VEHICULO_NUMERO_ECONOMICO" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Datos Generales')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-header card-header-success d-flex align-items-center justify-content-between">
                <span><i class="fas fa-list me-1"></i> Cargas de la Unidad</span>
                <span class="badge bg-white text-success fw-bold">2</span>
            </div>
            <div class="card-body p-2 panel-cargas">
                <p class="text-muted text-center small mt-3" id="panel_cargas_placeholder">
                    <i class="fas fa-search me-1"></i>Selecciona una entrada para ver sus cargas
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card shadow-sm mb-3">
            <div class="card-header card-header-primary d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-cube me-2"></i>
                    <span id="titulo_carga_activa">
                        Contenedor — <span class="mono text-white-50">sin selección</span>
                    </span>
                </div>
                <div></div>
            </div>

            <div class="card-body p-0">
                <table class="val-table">
                    <thead>
                        <tr>
                            <th style="width:160px">Campo</th>
                            <th><i class="fas fa-file-alt me-1"></i>Documentado</th>
                            <th><i class="fas fa-hand-paper me-1"></i>Físico / Recibido</th>
                            <th style="width:40px; text-align:center">Est.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="val-label" id="lbl_carga_campo0">N° Contenedor</td>
                            <td><span class="val-doc">—</span></td>
                            <td><input class="val-input" type="text" value="" data-codigoCampoDiscrepancia="CONTENEDOR_NUMERO" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Contenedor')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty"></i></td>
                        </tr>
                        <tr>
                            <td class="val-label" id="lbl_carga_campo1">Tipo</td>
                            <td><span class="val-doc">—</span></td>
                            <td id="cell_carga_campo1"><input class="val-input" type="text" value="" data-codigoCampoDiscrepancia="CONTENEDOR_TIPO" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Contenedor')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty"></i></td>
                        </tr>
                        <tr>
                            <td class="val-label" id="lbl_carga_campo2">Pies</td>
                            <td><span class="val-doc">—</span></td>
                            <td id="cell_carga_campo2"><input class="val-input" type="text" value="" data-codigoCampoDiscrepancia="CONTENEDOR_TAMAÑO" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Contenedor')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty"></i></td>
                        </tr>
                        <tr id="row_sello">
                            <td class="val-label" id="lbl_carga_campo3">N° Sellos</td>
                            <td><span class="val-doc">—</span></td>
                            <td><input class="val-input" id="inp_sello" type="text" value="" data-codigoCampoDiscrepancia="CONTENEDOR_SELLO_1" oninput="cmpField(this, this.closest('tr').querySelector('.val-doc').textContent)" onblur="onBlurValidarCampo(this, 'Contenedor')"></td>
                            <td class="text-center"><i class="fas fa-minus-circle st-empty" id="ico_sello"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header card-header-warn d-flex align-items-center justify-content-between">
                <span><i class="fas fa-exclamation-triangle me-1"></i> Discrepancias</span>
                <span class="badge bg-white text-warning fw-bold" id="badge_disc_ext">Sin registros</span>
            </div>
            <div class="card-body p-3">
                <div id="discrepancias_container">
                    <div class="disc-empty-state">
                        <div class="disc-empty-icon"><i class="fas fa-clipboard-check"></i></div>
                        <div class="disc-empty-title">Sin discrepancias registradas</div>
                        <div class="disc-empty-sub">Los campos están dentro de los parámetros documentados</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="action-bar">
    <button class="btn btn-danger" id="btn_reject" disabled onclick="openRejectModal()">
        <i class="fas fa-times-circle me-1"></i> Rechazar Recepción
    </button>
    <button class="btn btn-success" id="btn_approve" disabled onclick="aprobar()">
        <i class="fas fa-check-circle me-1"></i> Aprobar Recepción
    </button>
</div>

