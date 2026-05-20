<div class="totales-bar">
    <div>
        <div class="tv" id="tot_tarjas">2</div>
        <div class="tl">Tarjas</div>
    </div>
    <div>
        <div class="tv" id="tot_bultos">218</div>
        <div class="tl">Bultos</div>
    </div>
    <div>
        <div class="tv" id="tot_peso">14,200</div>
        <div class="tl">Peso (kg)</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div id="tarjas_container">
            <div class="tarja-card mt-3">
                <div class="tarja-num">TARJA #1</div>
                <div class="tarja-field mb-2"><label class="form-label">N° Contenedor</label><input type="text" class="form-control form-control-sm" value="MSCU4729381"></div>
                <div class="tarja-field mb-2"><label class="form-label">Descripción</label><input type="text" class="form-control form-control-sm" value="Electrodomésticos — Refrigeradores"></div>
                <div class="tarja-field mb-2"><label class="form-label">Cantidad bultos</label><input type="number" class="form-control form-control-sm" value="120" oninput="updateTotals()"></div>
                <div class="tarja-field mb-2"><label class="form-label">Tipo embalaje</label>
                    <select class="form-select form-select-sm">
                        <option selected>Cajas de cartón</option>
                        <option>Tarimas/Pallets</option>
                        <option>Sacos</option>
                    </select>
                </div>
                <div class="tarja-field mb-2"><label class="form-label">Peso (kg)</label><input type="number" class="form-control form-control-sm" value="8400" oninput="updateTotals()"></div>
                <div class="tarja-field mb-2"><label class="form-label">Observaciones</label><input type="text" class="form-control form-control-sm" placeholder="…"></div>
                <div class="d-flex align-items-center mt-2 gap-2">
                    <span class="badge bg-success">✓ Registrada</span>
                    <button class="btn btn-outline-danger btn-sm ms-auto" onclick="removeTarja(this)"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <div class="tarja-card mt-3">
                <div class="tarja-num">TARJA #2</div>
                <div class="tarja-field mb-2"><label class="form-label">N° Contenedor</label><input type="text" class="form-control form-control-sm" value="MSCU4729381"></div>
                <div class="tarja-field mb-2"><label class="form-label">Descripción</label><input type="text" class="form-control form-control-sm" value="Electrodomésticos — Lavadoras"></div>
                <div class="tarja-field mb-2"><label class="form-label">Cantidad bultos</label><input type="number" class="form-control form-control-sm" value="98" oninput="updateTotals()"></div>
                <div class="tarja-field mb-2"><label class="form-label">Tipo embalaje</label>
                    <select class="form-select form-select-sm">
                        <option selected>Cajas de cartón</option>
                        <option>Tarimas/Pallets</option>
                    </select>
                </div>
                <div class="tarja-field mb-2"><label class="form-label">Peso (kg)</label><input type="number" class="form-control form-control-sm" value="5800" oninput="updateTotals()"></div>
                <div class="tarja-field mb-2"><label class="form-label">Observaciones</label><input type="text" class="form-control form-control-sm" placeholder="…"></div>
                <div class="d-flex align-items-center mt-2 gap-2">
                    <span class="badge bg-success">✓ Registrada</span>
                    <button class="btn btn-outline-danger btn-sm ms-auto" onclick="removeTarja(this)"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        </div>
        <button class="btn btn-outline-primary btn-sm w-100 mt-2" onclick="addTarja()">
            <i class="fas fa-plus me-1"></i> Agregar tarja
        </button>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header card-header-primary"><i class="fas fa-table me-1"></i>Resumen de Tarjado</div>
            <div class="card-body p-0">
                <table class="table table-sm table-bordered mb-0" style="font-size:.82rem">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Contenedor</th>
                            <th>Descripción</th>
                            <th>Bultos</th>
                            <th>Tipo</th>
                            <th>Peso kg</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody id="tarja_resumen">
                        <tr>
                            <td>1</td>
                            <td class="mono">MSCU4729381</td>
                            <td>Electrod. — Refrigeradores</td>
                            <td>120</td>
                            <td>Cajas</td>
                            <td>8,400</td>
                            <td><span class="badge bg-success">✓ OK</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="mono">MSCU4729381</td>
                            <td>Electrod. — Lavadoras</td>
                            <td>98</td>
                            <td>Cajas</td>
                            <td>5,800</td>
                            <td><span class="badge bg-success">✓ OK</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header card-header-warn"><i class="fas fa-balance-scale me-1"></i>Cuadre vs Documentado</div>
            <div class="card-body p-0">
                <table class="table table-sm table-bordered mb-0" style="font-size:.82rem">
                    <thead class="table-light">
                        <tr>
                            <th>Concepto</th>
                            <th>Documentado</th>
                            <th>Tarjado</th>
                            <th>Diferencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Bultos totales</td>
                            <td class="mono">240</td>
                            <td class="mono" id="cuadre_bultos">218</td>
                            <td><span class="badge bg-warning text-dark">-22</span></td>
                        </tr>
                        <tr>
                            <td>Peso (kg)</td>
                            <td class="mono">14,200</td>
                            <td class="mono" id="cuadre_peso">14,200</td>
                            <td><span class="badge bg-success">0</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-2">
            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir Tarjado</button>
            <button class="btn btn-success btn-sm"><i class="fas fa-save me-1"></i>Confirmar Tarjado</button>
        </div>
    </div>
</div>

