<div class="card shadow-sm mb-3">
    <div class="card-header card-header-info d-flex align-items-center justify-content-between">
        <span><i class="fas fa-file-signature me-1"></i> Equipment Interchange Receipt (EIR)</span>
        <span class="badge bg-white text-secondary mono">EIR-2025-00147</span>
    </div>
    <div class="card-body p-0">

        <div class="section-subhead">Datos del Equipo</div>
        <div class="eir-grid">
            <div class="eir-field">
                <div class="eir-field-label">N° Contenedor</div>
                <input type="text" id="eir_numero_contenedor" class="form-control form-control-sm mono" value="MSCU4729381">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Tipo de Equipo</div>
                <select id="eir_tipo_equipo" class="form-select form-select-sm">
                    <option selected>40' High Cube Seco</option>
                    <option>20' Estándar</option>
                    <option>40' Refrigerado</option>
                </select>
            </div>
            <div class="eir-field">
                <div class="eir-field-label">N° Sello</div>
                <input type="text" id="eir_numero_sello" class="form-control form-control-sm mono" value="MSC-881499">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Naviera / Armador</div>
                <input type="text" id="eir_naviera" class="form-control form-control-sm" value="MSC Lines México">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Tara (kg)</div>
                <input type="number" id="eir_tara" class="form-control form-control-sm" value="3750">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Carga Máxima (kg)</div>
                <input type="number" id="eir_carga_maxima" class="form-control form-control-sm" value="26700">
            </div>
        </div>

        <div class="section-subhead">Datos del Vehículo y Operador</div>
        <div class="eir-grid">
            <div class="eir-field">
                <div class="eir-field-label">Placas Tractocamión</div>
                <input type="text" class="form-control form-control-sm mono" value="NVM-847-B">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Placas Remolque / Caja</div>
                <input type="text" class="form-control form-control-sm mono" placeholder="Ej: REM-1234">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Nombre Operador</div>
                <input type="text" class="form-control form-control-sm" value="Juan C. Medina">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">N° Licencia</div>
                <input type="text" class="form-control form-control-sm mono" value="LIC-2934781-A">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Línea Transportista</div>
                <input type="text" class="form-control form-control-sm" value="Transportes Noreste SA">
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Fecha / Hora Ingreso</div>
                <input type="datetime-local" class="form-control form-control-sm" value="2025-01-15T09:14">
            </div>
        </div>

        <div class="section-subhead">Condición del Equipo — Daños Observados</div>
        <p style="font-size: 0.85rem; color: #6c757d; padding: 0 14px; padding-top: 10px;"><i class="fas fa-info-circle me-1"></i>Haz clic en los botones para marcar daños observados.</p>
        <div class="damage-grid" id="eir_damage_grid">
            <button type="button" class="damage-cell" data-eir3d-view="izquierda"><i class="fas fa-align-left"></i>Lateral Izquierdo</button>
            <button type="button" class="damage-cell" data-eir3d-view="derecha"><i class="fas fa-align-right"></i>Lateral Derecho</button>
            <button type="button" class="damage-cell" data-eir3d-view="techo"><i class="fas fa-angle-double-up"></i>Techo</button>
            <button type="button" class="damage-cell" data-eir3d-view="piso"><i class="fas fa-grip-lines"></i>Piso</button>
            <button type="button" class="damage-cell marked" data-eir3d-view="panelTrasero"><i class="fas fa-door-open"></i>Panel Trasero</button>
        </div>

        <div class="p-3" id="eir_container_visual">
            <div class="eir3d eir3d-40" id="eir3d" style="height: 600px;">
                <div class="lienzo">
                    <div class="contenedor">
                        <div class="cara" id="puerta">
                            <h2>Puerta</h2>
                            <div class="filas h">
                                <div class="posiciones" id="DH1">H-1</div>
                                <div class="posiciones" id="DH2">H-2</div>
                                <div class="posiciones" id="DH3">H-3</div>
                                <div class="posiciones" id="DH4">H-4</div>
                            </div>
                            <div class="filas t">
                                <div class="posiciones" id="DT1">T-1</div>
                                <div class="posiciones" id="DT2">T-2</div>
                                <div class="posiciones" id="DT3">T-3</div>
                                <div class="posiciones" id="DT4">T-4</div>
                            </div>
                            <div class="filas b">
                                <div class="posiciones" id="DB1">B-1</div>
                                <div class="posiciones" id="DB2">B-2</div>
                                <div class="posiciones" id="DB3">B-3</div>
                                <div class="posiciones" id="DB4">B-4</div>
                            </div>
                            <div class="filas g">
                                <div class="posiciones" id="DG1">G-1</div>
                                <div class="posiciones" id="DG2">G-2</div>
                                <div class="posiciones" id="DG3">G-3</div>
                                <div class="posiciones" id="DG4">G-4</div>
                            </div>
                        </div>

                        <div class="cara" id="derecha">
                            <h2>Derecha</h2>
                            <div class="filas h">
                                <div class="posiciones" id="RH1">H-1</div>
                                <div class="posiciones" id="RH2">H-2</div>
                                <div class="posiciones" id="RH3">H-3</div>
                                <div class="posiciones" id="RH4">H-4</div>
                                <div class="posiciones" id="RH5">H-5</div>
                                <div class="posiciones" id="RH6">H-6</div>
                                <div class="posiciones" id="RH7">H-7</div>
                                <div class="posiciones" id="RH8">H-8</div>
                                <div class="posiciones" id="RH9">H-9</div>
                                <div class="posiciones" id="RH0">H-0</div>
                            </div>
                            <div class="filas t">
                                <div class="posiciones" id="RT1">T-1</div>
                                <div class="posiciones" id="RT2">T-2</div>
                                <div class="posiciones" id="RT3">T-3</div>
                                <div class="posiciones" id="RT4">T-4</div>
                                <div class="posiciones" id="RT5">T-5</div>
                                <div class="posiciones" id="RT6">T-6</div>
                                <div class="posiciones" id="RT7">T-7</div>
                                <div class="posiciones" id="RT8">T-8</div>
                                <div class="posiciones" id="RT9">T-9</div>
                                <div class="posiciones" id="RT0">T-0</div>
                            </div>
                            <div class="filas b">
                                <div class="posiciones" id="RB1">B-1</div>
                                <div class="posiciones" id="RB2">B-2</div>
                                <div class="posiciones" id="RB3">B-3</div>
                                <div class="posiciones" id="RB4">B-4</div>
                                <div class="posiciones" id="RB5">B-5</div>
                                <div class="posiciones" id="RB6">B-6</div>
                                <div class="posiciones" id="RB7">B-7</div>
                                <div class="posiciones" id="RB8">B-8</div>
                                <div class="posiciones" id="RB9">B-9</div>
                                <div class="posiciones" id="RB0">B-0</div>
                            </div>
                            <div class="filas g">
                                <div class="posiciones" id="RG1">G-1</div>
                                <div class="posiciones" id="RG2">G-2</div>
                                <div class="posiciones" id="RG3">G-3</div>
                                <div class="posiciones" id="RG4">G-4</div>
                                <div class="posiciones" id="RG5">G-5</div>
                                <div class="posiciones" id="RG6">G-6</div>
                                <div class="posiciones" id="RG7">G-7</div>
                                <div class="posiciones" id="RG8">G-8</div>
                                <div class="posiciones" id="RG9">G-9</div>
                                <div class="posiciones" id="RG0">G-0</div>
                            </div>
                        </div>

                        <div class="cara" id="techo">
                            <h2>Techo</h2>
                            <div class="filas l">
                                <div class="posiciones" id="TL1">L-1</div>
                                <div class="posiciones" id="TL2">L-2</div>
                                <div class="posiciones" id="TL3">L-3</div>
                                <div class="posiciones" id="TL4">L-4</div>
                                <div class="posiciones" id="TL5">L-5</div>
                                <div class="posiciones" id="TL6">L-6</div>
                                <div class="posiciones" id="TL7">L-7</div>
                                <div class="posiciones" id="TL8">L-8</div>
                                <div class="posiciones" id="TL9">L-9</div>
                                <div class="posiciones" id="TL0">L-0</div>
                            </div>
                            <div class="filas r">
                                <div class="posiciones" id="TR1">R-1</div>
                                <div class="posiciones" id="TR2">R-2</div>
                                <div class="posiciones" id="TR3">R-3</div>
                                <div class="posiciones" id="TR4">R-4</div>
                                <div class="posiciones" id="TR5">R-5</div>
                                <div class="posiciones" id="TR6">R-6</div>
                                <div class="posiciones" id="TR7">R-7</div>
                                <div class="posiciones" id="TR8">R-8</div>
                                <div class="posiciones" id="TR9">R-9</div>
                                <div class="posiciones" id="TR0">R-0</div>
                            </div>
                        </div>

                        <div class="cara" id="atras">
                            <h2>Frente</h2>
                            <div class="filas h">
                                <div class="posiciones" id="FH4">H-4</div>
                                <div class="posiciones" id="FH3">H-3</div>
                                <div class="posiciones" id="FH2">H-2</div>
                                <div class="posiciones" id="FH1">H-1</div>
                            </div>
                            <div class="filas t">
                                <div class="posiciones" id="FT4">T-4</div>
                                <div class="posiciones" id="FT3">T-3</div>
                                <div class="posiciones" id="FT2">T-2</div>
                                <div class="posiciones" id="FT1">T-1</div>
                            </div>
                            <div class="filas b">
                                <div class="posiciones" id="FB4">B-4</div>
                                <div class="posiciones" id="FB3">B-3</div>
                                <div class="posiciones" id="FB2">B-2</div>
                                <div class="posiciones" id="FB1">B-1</div>
                            </div>
                            <div class="filas g">
                                <div class="posiciones" id="FG4">G-4</div>
                                <div class="posiciones" id="FG3">G-3</div>
                                <div class="posiciones" id="FG2">G-2</div>
                                <div class="posiciones" id="FG1">G-1</div>
                            </div>
                        </div>

                        <div class="cara" id="izquierda">
                            <h2>Izquierda</h2>
                            <div class="filas h">
                                <div class="posiciones" id="LH0">H-0</div>
                                <div class="posiciones" id="LH9">H-9</div>
                                <div class="posiciones" id="LH8">H-8</div>
                                <div class="posiciones" id="LH7">H-7</div>
                                <div class="posiciones" id="LH6">H-6</div>
                                <div class="posiciones" id="LH5">H-5</div>
                                <div class="posiciones" id="LH4">H-4</div>
                                <div class="posiciones" id="LH3">H-3</div>
                                <div class="posiciones" id="LH2">H-2</div>
                                <div class="posiciones" id="LH1">H-1</div>
                            </div>
                            <div class="filas t">
                                <div class="posiciones" id="LT0">T-0</div>
                                <div class="posiciones" id="LT9">T-9</div>
                                <div class="posiciones" id="LT8">T-8</div>
                                <div class="posiciones" id="LT7">T-7</div>
                                <div class="posiciones" id="LT6">T-6</div>
                                <div class="posiciones" id="LT5">T-5</div>
                                <div class="posiciones" id="LT4">T-4</div>
                                <div class="posiciones" id="LT3">T-3</div>
                                <div class="posiciones" id="LT2">T-2</div>
                                <div class="posiciones" id="LT1">T-1</div>
                            </div>
                            <div class="filas b">
                                <div class="posiciones" id="LB0">B-0</div>
                                <div class="posiciones" id="LB9">B-9</div>
                                <div class="posiciones" id="LB8">B-8</div>
                                <div class="posiciones" id="LB7">B-7</div>
                                <div class="posiciones" id="LB6">B-6</div>
                                <div class="posiciones" id="LB5">B-5</div>
                                <div class="posiciones" id="LB4">B-4</div>
                                <div class="posiciones" id="LB3">B-3</div>
                                <div class="posiciones" id="LB2">B-2</div>
                                <div class="posiciones" id="LB1">B-1</div>
                            </div>
                            <div class="filas g">
                                <div class="posiciones" id="LG0">G-0</div>
                                <div class="posiciones" id="LG9">G-9</div>
                                <div class="posiciones" id="LG8">G-8</div>
                                <div class="posiciones" id="LG7">G-7</div>
                                <div class="posiciones" id="LG6">G-6</div>
                                <div class="posiciones" id="LG5">G-5</div>
                                <div class="posiciones" id="LG4">G-4</div>
                                <div class="posiciones" id="LG3">G-3</div>
                                <div class="posiciones" id="LG2">G-2</div>
                                <div class="posiciones" id="LG1">G-1</div>
                            </div>
                        </div>

                        <div class="cara" id="pisoExterno">
                            <h2>Piso Externo</h2>
                            <div class="filas l">
                                <div class="posiciones" id="UL1">L-1</div>
                                <div class="posiciones" id="UL2">L-2</div>
                                <div class="posiciones" id="UL3">L-3</div>
                                <div class="posiciones" id="UL4">L-4</div>
                                <div class="posiciones" id="UL5">L-5</div>
                                <div class="posiciones" id="UL6">L-6</div>
                                <div class="posiciones" id="UL7">L-7</div>
                                <div class="posiciones" id="UL8">L-8</div>
                                <div class="posiciones" id="UL9">L-9</div>
                                <div class="posiciones" id="UL0">L-0</div>
                            </div>
                            <div class="filas r">
                                <div class="posiciones" id="UR1">R-1</div>
                                <div class="posiciones" id="UR2">R-2</div>
                                <div class="posiciones" id="UR3">R-3</div>
                                <div class="posiciones" id="UR4">R-4</div>
                                <div class="posiciones" id="UR5">R-5</div>
                                <div class="posiciones" id="UR6">R-6</div>
                                <div class="posiciones" id="UR7">R-7</div>
                                <div class="posiciones" id="UR8">R-8</div>
                                <div class="posiciones" id="UR9">R-9</div>
                                <div class="posiciones" id="UR0">R-0</div>
                            </div>
                        </div>

                        <div class="cara" id="pisoInterno">
                            <h2>Piso Interno</h2>
                            <div class="filas l">
                                <div class="posiciones" id="BL1">L-1</div>
                                <div class="posiciones" id="BL2">L-2</div>
                                <div class="posiciones" id="BL3">L-3</div>
                                <div class="posiciones" id="BL4">L-4</div>
                                <div class="posiciones" id="BL5">L-5</div>
                                <div class="posiciones" id="BL6">L-6</div>
                                <div class="posiciones" id="BL7">L-7</div>
                                <div class="posiciones" id="BL8">L-8</div>
                                <div class="posiciones" id="BL9">L-9</div>
                                <div class="posiciones" id="BL0">L-0</div>
                            </div>
                            <div class="filas r">
                                <div class="posiciones" id="BR1">R-1</div>
                                <div class="posiciones" id="BR2">R-2</div>
                                <div class="posiciones" id="BR3">R-3</div>
                                <div class="posiciones" id="BR4">R-4</div>
                                <div class="posiciones" id="BR5">R-5</div>
                                <div class="posiciones" id="BR6">R-6</div>
                                <div class="posiciones" id="BR7">R-7</div>
                                <div class="posiciones" id="BR8">R-8</div>
                                <div class="posiciones" id="BR9">R-9</div>
                                <div class="posiciones" id="BR0">R-0</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-subhead">Observaciones de Condición</div>
        <div class="p-3">
            <textarea id="eir_observaciones" class="form-control" rows="3" placeholder="Detalle de daños, raspaduras, abolladuras, etc.">Puerta derecha con golpe menor en esquina inferior. Lateral derecho con marca de roce superficial aprox. 30cm.</textarea>
        </div>

        <div class="section-subhead">Firmas</div>
        <div class="eir-grid">
            <div class="eir-field">
                <div class="eir-field-label">Operador Puerta</div>
                <div class="firma-box mt-1"><i class="fas fa-signature me-2"></i>Toque para firmar</div>
            </div>
            <div class="eir-field">
                <div class="eir-field-label">Chofer / Operador Vehículo</div>
                <div class="firma-box mt-1"><i class="fas fa-signature me-2"></i>Toque para firmar</div>
            </div>
        </div>

        <div class="p-3 d-flex gap-2 justify-content-end" style="border-top:1px solid #dee2e6">
            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-file-pdf me-1"></i>Generar EIR PDF</button>
            <button class="btn btn-success btn-sm"><i class="fas fa-save me-1"></i>Guardar EIR</button>
        </div>
    </div>
</div>