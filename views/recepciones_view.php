<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Carga · Novus WMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="componentes/recepciones/Eir3D/css/eir-embed.css" rel="stylesheet">

    <style>
        /* ── Variables del sistema ─────────────────── */
        :root {
            --color-ok: #198754;
            --color-warn: #fd7e14;
            --color-danger: #dc3545;
            --color-info: #0dcaf0;
            --color-primary: #0d6efd;
            --bg-ok: #d1e7dd;
            --bg-warn: #fff3cd;
            --bg-danger: #f8d7da;
        }

        body {
            background-color: #f8f9fa;
            font-size: 0.9rem;
        }

        /* ── Search bar ─────────────────────────────── */
        .search-panel {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 16px;
        }

        .search-panel .input-group-text {
            background: #e9ecef;
            font-size: 0.82rem;
            font-weight: 600;
            color: #495057;
            min-width: 130px;
        }

        /* ── Unidad header ──────────────────────────── */
        .unidad-header {
            background: #fff;
            border: 1px solid #dee2e6;
            border-left: 5px solid var(--color-primary);
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            animation: fadeSlide .3s ease;
        }

        .unidad-header .meta-label {
            font-size: 0.72rem;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: .05em;
        }

        .unidad-header .meta-val {
            font-weight: 700;
            font-size: 0.95rem;
            color: #212529;
        }

        .unidad-divider {
            width: 1px;
            height: 40px;
            background: #dee2e6;
            flex-shrink: 0;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Pestañas ───────────────────────────────── */
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .nav-tabs .nav-link.active {
            color: var(--color-primary);
            border-bottom: 3px solid var(--color-primary);
        }

        /* ── Panel cargas ────────────────────────────── */
        .panel-cargas,
        .panel-detalles {
            height: 560px;
            overflow-y: auto;
        }

        .panel-cargas::-webkit-scrollbar,
        .panel-detalles::-webkit-scrollbar {
            width: 6px;
        }

        .panel-cargas::-webkit-scrollbar-track,
        .panel-detalles::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 6px;
        }

        .panel-cargas::-webkit-scrollbar-thumb,
        .panel-detalles::-webkit-scrollbar-thumb {
            background: #adb5bd;
            border-radius: 6px;
        }

        /* ── Carga item ─────────────────────────────── */
        .carga-item {
            cursor: pointer;
            transition: all 0.2s;
            border-left: 4px solid transparent;
            background-color: #f8f9fa !important;
            border-radius: 6px;
            margin-bottom: 6px;
            padding: 10px 12px;
        }

        .carga-item:hover {
            background-color: #e9ecef !important;
            border-left-color: #6c757d;
        }

        .carga-item.active {
            background-color: #e7f3ff !important;
            border-left-color: var(--color-primary);
        }

        .carga-cont {
            font-weight: 700;
            font-size: 0.88rem;
            font-family: monospace;
            color: #212529;
        }

        .carga-tipo {
            font-size: 0.74rem;
            color: #6c757d;
        }

        /* ── Tabla de validación ────────────────────── */
        .val-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.83rem;
        }

        .val-table th {
            background: #f0f4fa;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }

        .val-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .val-table tr:last-child td {
            border-bottom: none;
        }

        .val-table tr:hover td {
            background: #f8f9fa;
        }

        .val-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.8rem;
        }

        .val-doc {
            font-family: monospace;
            font-size: 0.85rem;
            background: #e9ecef;
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 5px 9px;
            color: #212529;
            display: inline-block;
            width: 100%;
        }

        .val-input {
            font-family: monospace;
            font-size: 0.85rem;
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 5px 9px;
            width: 100%;
            transition: border-color .2s, box-shadow .2s;
            background: #fff;
        }

        .val-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
        }

        .val-input.is-ok {
            border-color: var(--color-ok);
            background: #f0fff4;
        }

        .val-input.is-warn {
            border-color: var(--color-warn);
            background: #fff8f0;
        }

        .val-input.is-danger {
            border-color: var(--color-danger);
            background: #fff5f5;
        }

        /* ── Status icons ───────────────────────────── */
        .st-ok {
            color: var(--color-ok);
            font-size: 1rem;
        }

        .st-warn {
            color: var(--color-warn);
            font-size: 1rem;
        }

        .st-danger {
            color: var(--color-danger);
            font-size: 1rem;
        }

        .st-empty {
            color: #adb5bd;
            font-size: 1rem;
        }

        /* ── Botón discrepancia ⚠️ (columna fija) ───── */
        .btn-disc-warn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1.5px solid #fd7e14;
            background: transparent;
            color: #fd7e14;
            font-size: 0.72rem;
            cursor: pointer;
            transition: background .15s, color .15s, transform .1s;
            padding: 0;
        }

        .btn-disc-warn:hover {
            background: #fd7e14;
            color: #fff;
            transform: scale(1.1);
        }

        .btn-disc-warn:active {
            transform: scale(0.95);
        }

        /* ── Disc inline (filas expandidas) ─────────── */
        .disc-inline {
            border-radius: 6px;
            border: 1px solid;
            padding: 10px 14px;
            font-size: 0.8rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0 0 6px;
            animation: fadeSlide .25s ease;
        }

        .disc-warn {
            background: #fff8e1;
            border-color: #ffc107;
            color: #856404;
        }

        .disc-danger {
            background: #fdf2f2;
            border-color: #f5c6cb;
            color: #842029;
        }

        .disc-inline textarea {
            background: rgba(255, 255, 255, .7);
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 5px;
            font-size: 0.78rem;
            resize: vertical;
            padding: 5px 8px;
            width: 100%;
            margin-top: 7px;
        }

        /* ════════════════════════════════════════════
           CARD DE DISCREPANCIAS — diseño mejorado
        ════════════════════════════════════════════ */

        /* Estado vacío */
        .disc-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 36px 20px;
            text-align: center;
        }

        .disc-empty-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #e9f7ef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .disc-empty-icon i {
            font-size: 1.6rem;
            color: #198754;
        }

        .disc-empty-title {
            font-weight: 700;
            font-size: 0.9rem;
            color: #212529;
            margin-bottom: 4px;
        }

        .disc-empty-sub {
            font-size: 0.78rem;
            color: #6c757d;
        }

        /* Card de discrepancia */
        .disc-card {
            border-radius: 10px;
            margin-bottom: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .07);
            transition: box-shadow .2s;
            animation: fadeSlide .2s ease;
        }

        .disc-card:hover {
            box-shadow: 0 3px 10px rgba(0, 0, 0, .12);
        }

        .disc-card:last-child {
            margin-bottom: 0;
        }

        /* Alta severidad */
        .disc-card-alta {
            border: 1.5px solid #f5c6cb;
            background: #fff;
        }

        .disc-card-alta .disc-card-header {
            background: linear-gradient(90deg, #fff5f5 0%, #ffeaea 100%);
            border-bottom: 1px solid #f5c6cb;
        }

        /* Media severidad */
        .disc-card-media {
            border: 1.5px solid #ffd591;
            background: #fff;
        }

        .disc-card-media .disc-card-header {
            background: linear-gradient(90deg, #fffbf0 0%, #fff3d0 100%);
            border-bottom: 1px solid #ffd591;
        }

        /* Baja severidad */
        .disc-card-baja {
            border: 1.5px solid #b6d4fe;
            background: #fff;
        }

        .disc-card-baja .disc-card-header {
            background: linear-gradient(90deg, #f0f7ff 0%, #e7f3ff 100%);
            border-bottom: 1px solid #b6d4fe;
        }

        .disc-card-header {
            padding: 9px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .disc-card-left {
            display: flex;
            align-items: center;
            gap: 7px;
            flex: 1;
            min-width: 0;
        }

        .disc-card-right {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .disc-card-icon {
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .disc-card-alta .disc-card-icon {
            color: #dc3545;
        }

        .disc-card-media .disc-card-icon {
            color: #fd7e14;
        }

        .disc-card-baja .disc-card-icon {
            color: #0d6efd;
        }

        .disc-card-title {
            font-weight: 700;
            font-size: 0.82rem;
            color: #212529;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Puntos de color (dots) */
        .disc-dot-alta,
        .disc-dot-media,
        .disc-dot-baja {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .disc-dot-alta {
            background: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, .15);
        }

        .disc-dot-media {
            background: #fd7e14;
            box-shadow: 0 0 0 3px rgba(253, 126, 20, .15);
        }

        .disc-dot-baja {
            background: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .15);
        }

        /* Badges de severidad */
        .disc-badge-alta,
        .disc-badge-media,
        .disc-badge-baja {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            letter-spacing: .03em;
            text-transform: uppercase;
        }

        .disc-badge-alta {
            background: #dc3545;
            color: #fff;
        }

        .disc-badge-media {
            background: #fd7e14;
            color: #fff;
        }

        .disc-badge-baja {
            background: #0d6efd;
            color: #fff;
        }

        /* Tags de origen */
        .disc-origen-tag {
            font-size: 0.63rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            letter-spacing: .03em;
        }

        .disc-origen-entrada {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffd591;
        }

        .disc-origen-carga {
            background: #cfe2ff;
            color: #084298;
            border: 1px solid #9ec5fe;
        }

        /* Botón eliminar */
        .disc-card-del {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: #f8f9fa;
            color: #adb5bd;
            font-size: 0.8rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s ease;
            padding: 0;
            flex-shrink: 0;
        }

        .disc-card-del:hover {
            background: #dc3545;
            color: #fff;
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }

        /* Footer de la card con botones */
        .disc-card-footer {
            padding: 10px 12px;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        /* Botón autorizar */
        .disc-card-auth {
            flex: 1;
            min-width: 150px;
            padding: 8px 16px;
            border-radius: 6px;
            border: 2px solid #198754;
            background: transparent;
            color: #198754;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all .2s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .disc-card-auth:hover {
            background: #198754;
            color: #fff;
            box-shadow: 0 4px 12px rgba(25, 135, 84, 0.3);
            transform: translateY(-2px);
        }

        .disc-card-auth:active {
            transform: translateY(0);
        }

        /* Cuerpo de la card */
        .disc-card-body {
            padding: 10px 12px;
        }

        .disc-field-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .disc-field {
            flex: 1;
            min-width: 0;
        }

        .disc-field-label {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: 3px;
        }

        .disc-field-val {
            display: block;
            font-family: monospace;
            font-size: 0.83rem;
            color: #212529;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 4px 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .disc-field-val-recv {
            background: #fff8f0;
            border-color: #ffd591;
            color: #7a4100;
            font-weight: 600;
        }

        .disc-card-alta .disc-field-val-recv {
            background: #fff5f5;
            border-color: #f5c6cb;
            color: #842029;
        }

        .disc-arrow {
            color: #adb5bd;
            font-size: 0.75rem;
            flex-shrink: 0;
            margin-top: 16px;
        }

        .disc-obs {
            margin-top: 8px;
            font-size: 0.77rem;
            color: #6c757d;
            font-style: italic;
            background: #f8f9fa;
            border-radius: 5px;
            padding: 5px 8px;
            border-left: 3px solid #dee2e6;
        }

        /* Scrollable container */
        #discrepancias_container {
            max-height: 320px;
            overflow-y: auto;
            padding-right: 2px;
        }

        #discrepancias_container::-webkit-scrollbar {
            width: 5px;
        }

        #discrepancias_container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 6px;
        }

        #discrepancias_container::-webkit-scrollbar-thumb {
            background: #adb5bd;
            border-radius: 6px;
        }

        /* ════════════════════════════════════════════
           FIN CARD DISCREPANCIAS
        ════════════════════════════════════════════ */

        /* ── Discrepancias externas ─────────────────── */
        .disc-ext-section {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .disc-ext-header {
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            font-weight: 700;
            font-size: 0.85rem;
            border-bottom: 1px solid #dee2e6;
            background: #f8f9fa;
            transition: background .15s;
        }

        .disc-ext-header:hover {
            background: #e9ecef;
        }

        .disc-ext-body {
            padding: 14px 16px;
        }

        .disc-ext-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            margin-bottom: 8px;
            background: #fff;
            transition: border-color .2s, background .2s;
        }

        .disc-ext-item:last-child {
            margin-bottom: 0;
        }

        .disc-ext-item.checked {
            border-color: #ffc107;
            background: #fffdf0;
        }

        .disc-ext-item.checked.mayor {
            border-color: #dc3545;
            background: #fdf2f2;
        }

        .disc-ext-item .disc-desc {
            flex: 1;
            font-size: 0.82rem;
            color: #343a40;
        }

        .disc-ext-item .disc-badge {
            font-size: 0.7rem;
            white-space: nowrap;
        }

        .disc-filtered-hidden {
            display: none !important;
        }

        .disc-ext-item.disc-filtered-hidden+.disc-detail-expand {
            display: none !important;
        }

        .disc-detail-expand.disc-filtered-hidden {
            display: none !important;
        }

        .disc-detail-expand {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 6px;
            padding: 10px 12px;
            margin-top: 8px;
            font-size: 0.79rem;
            display: none;
            animation: fadeSlide .2s ease;
        }

        .disc-detail-expand.mayor {
            background: #f8d7da;
            border-color: #f5c6cb;
        }

        .disc-detail-expand textarea {
            width: 100%;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 0.79rem;
            padding: 5px 8px;
            resize: vertical;
            margin-top: 6px;
        }

        /* ── Action bar (sin observaciones) ──────────── */
        .action-bar {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 14px 18px;
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* ── EIR ────────────────────────────────────── */
        .eir-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .eir-field {
            padding: 10px 14px;
            border-bottom: 1px solid #dee2e6;
            border-right: 1px solid #dee2e6;
        }

        .eir-field:nth-child(2n) {
            border-right: none;
        }

        .eir-field-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .eir-field .form-control,
        .eir-field .form-select {
            font-size: 0.84rem;
        }

        .damage-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            padding: 14px 16px;
        }

        .damage-cell {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 9px 6px;
            text-align: center;
            cursor: pointer;
            font-size: 0.72rem;
            color: #6c757d;
            transition: all .2s;
        }

        .damage-cell:hover {
            border-color: #adb5bd;
            background: #e9ecef;
        }

        .damage-cell.marked {
            border-color: #fd7e14;
            background: #fff3cd;
            color: #856404;
            font-weight: 600;
        }

        .damage-cell i {
            font-size: 1.1rem;
            display: block;
            margin-bottom: 4px;
        }

        .firma-box {
            background: #f8f9fa;
            border: 1px dashed #adb5bd;
            border-radius: 8px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            color: #adb5bd;
            cursor: pointer;
            transition: border-color .2s;
        }

        .firma-box:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
        }

        /* ── Tarjado ────────────────────────────────── */
        .tarja-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 12px;
            position: relative;
        }

        .tarja-num {
            position: absolute;
            top: -10px;
            left: 12px;
            background: var(--color-primary);
            color: #fff;
            font-size: 0.67rem;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 10px;
            letter-spacing: .04em;
        }

        .tarja-field .form-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .tarja-field .form-control,
        .tarja-field .form-select {
            font-family: monospace;
            font-size: 0.83rem;
        }

        .totales-bar {
            background: #e7f3ff;
            border: 1px solid #b6d4fe;
            border-radius: 8px;
            padding: 12px 16px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 8px;
            margin-bottom: 14px;
            text-align: center;
        }

        .totales-bar .tv {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--color-primary);
            font-family: monospace;
        }

        .totales-bar .tl {
            font-size: 0.68rem;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* ── Progress strip ─────────────────────────── */
        .progress-strip {
            display: flex;
            gap: 0;
            margin-bottom: 16px;
        }

        .prog-step {
            flex: 1;
            text-align: center;
            padding: 8px 4px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #adb5bd;
            background: #fff;
            border: 1px solid #dee2e6;
            border-right: none;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .prog-step:first-child {
            border-radius: 6px 0 0 6px;
        }

        .prog-step:last-child {
            border-radius: 0 6px 6px 0;
            border-right: 1px solid #dee2e6;
        }

        .prog-step.done {
            background: var(--bg-ok);
            color: var(--color-ok);
            border-color: #a3cfbb;
        }

        .prog-step.active {
            background: #cfe2ff;
            color: var(--color-primary);
            border-color: #9ec5fe;
        }

        .prog-step[data-tab] {
            cursor: pointer;
        }

        .prog-step[data-tab]:hover {
            background: #eef5ff;
            color: var(--color-primary);
        }

        .prog-step i {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .rx-quickmenu {
            position: fixed;
            top: 92px;
            right: 12px;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #dee2e6;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            width: 170px;
            backdrop-filter: blur(6px);
        }

        .rx-quickmenu.collapsed {
            width: 54px;
            padding: 10px 8px;
        }

        .rx-qm-toggle {
            width: 100%;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 0.9rem;
            color: #495057;
        }

        .rx-quickmenu.collapsed .rx-qm-toggle {
            padding: 8px 0;
        }

        .rx-qm-body {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .rx-qm-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            border: 1px solid #dee2e6;
            background: #fff;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #495057;
            text-decoration: none;
        }

        .rx-qm-item i {
            width: 18px;
            text-align: center;
            font-size: 1rem;
            color: var(--color-primary);
        }

        .rx-qm-item.active {
            border-color: #9ec5fe;
            background: #e7f1ff;
            color: var(--color-primary);
        }

        .rx-qm-item:hover {
            background: #f8f9fa;
        }

        .rx-qm-exit i {
            color: #dc3545;
        }

        .rx-quickmenu.collapsed .rx-qm-item span {
            display: none;
        }

        .rx-quickmenu.collapsed .rx-qm-item {
            justify-content: center;
            padding: 10px 0;
        }

        /* ── Misc ───────────────────────────────────── */
        .card-header-primary {
            background: #0d6efd;
            color: #fff;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .card-header-success {
            background: #198754;
            color: #fff;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .card-header-info {
            background: #0dcaf0;
            color: #212529;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .card-header-warn {
            background: #fd7e14;
            color: #fff;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .section-subhead {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6c757d;
            padding: 10px 14px 6px;
            border-bottom: 1px solid #dee2e6;
            background: #f8f9fa;
        }

        .mono {
            font-family: monospace;
        }

        @media (max-width: 768px) {
            .eir-grid {
                grid-template-columns: 1fr;
            }

            .eir-field {
                border-right: none;
            }

            .damage-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .totales-bar {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid py-3">

        <!-- Progress -->
        <div class="progress-strip">
            <div class="prog-step done"><i class="fas fa-check"></i>Pre-registro</div>
            <div class="prog-step done"><i class="fas fa-check"></i>Turno</div>
            <div class="prog-step active" role="button" tabindex="0" data-tab="tab_validacion"><i class="fas fa-spinner fa-spin"></i>Validación</div>
            <div class="prog-step" role="button" tabindex="0" data-tab="tab_eir"><i class="fas fa-file-signature"></i>EIR</div>
            <div class="prog-step" role="button" tabindex="0" data-tab="tab_tarjado"><i class="fas fa-tags"></i>Tarjado</div>
            <div class="prog-step"><i class="fas fa-door-open"></i>Ingreso</div>
        </div>

        <!-- Título -->
        <div class="d-flex align-items-center gap-3 mb-3">
            <h4 class="text-primary fw-bold mb-0"><i class="fas fa-box me-2"></i>Verificación de Carga</h4>
            <span class="badge bg-warning text-dark fs-6 mono" id="badge_recepcion"></span>
        </div>

        <!-- ── BÚSQUEDA CON DATALIST ── -->
        <div class="search-panel">
            <div class="row g-2 align-items-end">
                <div class="col-md-12">
                    <label class="form-label fw-bold mb-1" style="font-size:.75rem">Buscar Entrada</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text"
                            id="recepcion_search_input"
                            class="form-control"
                            placeholder="Buscar por folio, económico, placa u operador..."
                            autocomplete="off"
                            list="recepcion_datalist">
                        <datalist id="recepcion_datalist"></datalist>
                    </div>
                    <small class="text-muted d-block mt-1">Selecciona una entrada para cargar automáticamente los datos</small>
                </div>
            </div>
        </div>

        <!-- ── HEADER UNIDAD ── -->
        <div class="unidad-header">
            <div class="me-1"><i class="fas fa-user fa-2x text-primary"></i></div>
            <div>
                <div class="meta-label">Cliente</div>
                <div class="meta-val mono">—</div>
            </div>
            <div class="unidad-divider"></div>
            <div>
                <div class="meta-label">Naviera</div>
                <div class="meta-val">—</div>
            </div>
            <div class="unidad-divider"></div>
            <div>
                <div class="meta-label">Turno</div>
                <div class="meta-val">—</div>
            </div>
            <div class="unidad-divider"></div>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab_validacion">
                <?php include __DIR__ . '/partials/_tab_validacion.php'; ?>
            </div><!-- /tab_validacion -->

            <div class="tab-pane fade" id="tab_eir">
                <?php include __DIR__ . '/partials/_tab_eir.php'; ?>
            </div><!-- /tab_eir -->

            <div class="tab-pane fade" id="tab_tarjado">
                <?php include __DIR__ . '/partials/_tab_tarjado.php'; ?>
            </div><!-- /tab_tarjado -->

        </div><!-- /tab-content -->
    </div><!-- /container -->

    <div class="rx-quickmenu" id="rxQuickMenu">
        <button type="button" class="rx-qm-toggle" id="rxQuickMenuToggle"><i class="fas fa-bars"></i></button>
        <div class="rx-qm-body">
            <button type="button" class="rx-qm-item active" data-tab-target="tab_validacion"><i class="fas fa-clipboard-check"></i><span>Validar</span></button>
            <button type="button" class="rx-qm-item" data-tab-target="tab_eir"><i class="fas fa-file-signature"></i><span>EIR</span></button>
            <a class="rx-qm-item rx-qm-exit" href="panel.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
        </div>
    </div>


    <!-- ══════════ MODAL: Autorización Supervisor ══════════ -->
    <div class="modal fade" id="modal_supervisor" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-shield me-2"></i>Autorización de Discrepancia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="modal_disc_detail" class="alert alert-warning">
                        <strong><i class="fas fa-exclamation-triangle me-1"></i>Discrepancia — detalle</strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Supervisor Autorizador</label>
                        <select class="form-select">
                            <option value="">— Seleccionar supervisor —</option>
                            <option>Lic. Roberto Gómez Díaz</option>
                            <option>Ing. Patricia Salinas V.</option>
                            <option>C. Miguel Ángel Torres</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">PIN / Contraseña del Supervisor</label>
                        <input type="password" class="form-control" placeholder="••••••">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Justificación <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="3" placeholder="Describir motivo por el que se autoriza continuar con esta discrepancia…"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-warning text-dark fw-bold" onclick="confirmAuth()"><i class="fas fa-check-shield me-1"></i>Autorizar y Continuar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════ MODAL: Rechazo ══════════ -->
    <div class="modal fade" id="modal_rechazo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-times-circle me-2"></i>Rechazar Recepción</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle me-1"></i>Esta acción detendrá el ingreso del vehículo</strong>
                        <div class="mt-1 small">Se notificará al área de operaciones y el estatus de la solicitud cambiará a <strong>Rechazado</strong>.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Motivo <span class="text-danger">*</span></label>
                        <textarea id="txt_motivo_rechazo" class="form-control" rows="4" placeholder="Ingrese el motivo del rechazo…"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-arrow-left me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-danger fw-bold" onclick="confirmRechazo()"><i class="fas fa-times-circle me-1"></i>Confirmar Rechazo</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════ MODAL: Discrepancia por Campo ══════════ -->
    <div class="modal fade" id="modal_disc_campo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Reportar Discrepancia de Campo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <strong><i class="fas fa-info-circle me-1"></i>Campo:</strong> <span id="disc_campo_nombre" class="mono fw-bold"></span>
                        <div class="small mt-2">
                            <strong>Sección:</strong> <span id="disc_campo_seccion" class="badge bg-secondary"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.8rem">Documentado</label>
                            <input type="text" class="form-control form-control-sm" id="disc_campo_documentado" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.8rem">Encontrado en Campo</label>
                            <input type="text" class="form-control form-control-sm" id="disc_campo_capturado">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipo de Discrepancia</label>
                        <select class="form-select form-select-sm" id="disc_campo_tipo">
                            <option value="">Seleccionar tipo...</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Descripción <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="disc_campo_descripcion" rows="3" placeholder="Describir observaciones, diferencias, anomalías encontradas..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-warning text-dark fw-bold" onclick="guardarDiscrepanciaCampo()"><i class="fas fa-save me-1"></i>Guardar Discrepancia</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════ MODAL: Discrepancia General ══════════ -->
    <div class="modal fade" id="modal_agregar_discrepancia" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Reportar Discrepancia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipo de Discrepancia <span class="text-danger">*</span></label>
                        <select class="form-select" id="disc_tipo_select">
                            <option value="">— Seleccionar tipo —</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dato Documentado <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="disc_dato_manifestado" placeholder="Ej: 240 bultos">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dato Recibido / Encontrado <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="disc_dato_recibido" placeholder="Ej: 218 bultos">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Observaciones</label>
                        <textarea class="form-control" id="disc_observaciones" rows="3" placeholder="Describe la discrepancia observada…"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-warning text-dark fw-bold" onclick="guardarDiscrepanciaGeneral()"><i class="fas fa-save me-1"></i>Guardar Discrepancia</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_eir_dano" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-tools me-2"></i>Daño en Contenedor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <div class="small">
                            <span class="fw-bold">Sección:</span> <span id="eir_dano_seccion" class="mono"></span>
                        </div>
                        <div class="small mt-1">
                            <span class="fw-bold">Panel:</span> <span id="eir_dano_panel" class="mono"></span>
                        </div>
                    </div>
                    <input type="hidden" id="eir_dano_pos_id">
                    <input type="hidden" id="eir_dano_cara_id">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tipo de daño</label>
                            <select class="form-select form-select-sm" id="eir_dano_tipo">
                                <option value="">— Seleccionar —</option>
                                <option value="ABOLLADURA">Abolladura</option>
                                <option value="RASPADURA">Raspadura</option>
                                <option value="GOLPE">Golpe</option>
                                <option value="CORTE">Corte</option>
                                <option value="PERFORACION">Perforación</option>
                                <option value="OXIDACION">Oxidación</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Severidad</label>
                            <select class="form-select form-select-sm" id="eir_dano_severidad">
                                <option value="">— Seleccionar —</option>
                                <option value="LEVE">Leve</option>
                                <option value="MEDIA">Media</option>
                                <option value="ALTA">Alta</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Observaciones</label>
                        <textarea class="form-control" id="eir_dano_observaciones" rows="3" placeholder="Describe el daño..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary fw-bold" onclick="eirGuardarDano()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999" id="toastArea"></div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Recepciones Scripts -->
    <script src="componentes/recepciones/js/recepciones.service.js"></script>
    <script src="componentes/recepciones/js/recepciones.loader.js"></script>
    <script src="componentes/recepciones/js/recepciones.ui.js"></script>

    <script>
        /**
         * Abre el modal de discrepancia por campo específico
         */
        function addDiscrepanciaField(fieldName, seccion) {
            const rows = document.querySelectorAll('.val-table tbody tr');
            let selectedRow = null;

            for (const row of rows) {
                const label = row.querySelector('.val-label');
                if (label && label.textContent.trim() === fieldName) {
                    selectedRow = row;
                    break;
                }
            }

            if (!selectedRow) return;

            const spanDoc = selectedRow.querySelector('.val-doc');
            const inputCapturado = selectedRow.querySelector('input.val-input');
            const valueDocumentado = spanDoc ? spanDoc.textContent.trim() : '';
            const valueCapturado = inputCapturado ? inputCapturado.value.trim() : '';
            const campoCodigo = inputCapturado ? (inputCapturado.dataset.codigocampodiscrepancia || '') : '';

            document.getElementById('disc_campo_nombre').textContent = fieldName;
            document.getElementById('disc_campo_seccion').textContent = seccion;
            document.getElementById('disc_campo_documentado').value = valueDocumentado;
            document.getElementById('disc_campo_capturado').value = valueCapturado;
            document.getElementById('disc_campo_descripcion').value = '';
            document.getElementById('disc_campo_tipo').value = '';

            recepcionesObtenerCatalogoDiscrepancias(campoCodigo)
                .done(function(res) {
                    if (res.tipo === 'SUCCESS' && Array.isArray(res.data)) {
                        const select = document.getElementById('disc_campo_tipo');
                        select.innerHTML = '<option value="">Seleccionar tipo...</option>';
                        res.data.forEach(disc => {
                            const option = document.createElement('option');
                            option.value = disc.id_discrepancia;
                            option.textContent = disc.nombre;
                            select.appendChild(option);
                        });
                    }
                })
                .fail(function() {});

            const modal = new bootstrap.Modal(document.getElementById('modal_disc_campo'));
            modal.show();
        }

        /**
         * Guarda la discrepancia del campo
         */
        function guardarDiscrepanciaCampo() {
            const fieldName = document.getElementById('disc_campo_nombre').textContent;
            const seccion = document.getElementById('disc_campo_seccion').textContent;
            const descripcion = document.getElementById('disc_campo_descripcion').value.trim();
            const documentado = document.getElementById('disc_campo_documentado').value.trim();
            const capturado = document.getElementById('disc_campo_capturado').value.trim();
            const idDiscrepancia = document.getElementById('disc_campo_tipo').value;

            if (!idDiscrepancia) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'Por favor, seleccione un tipo de discrepancia.',
                    confirmButtonColor: '#fd7e14'
                });
                return;
            }
            if (!descripcion) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'Por favor, ingrese una descripción.',
                    confirmButtonColor: '#fd7e14'
                });
                return;
            }
            if (!_entradaActual || !_entradaActual.id_entrada) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No hay entrada cargada.'
                });
                return;
            }

            recepcionesGuardarDiscrepancia({
                    id_entrada: _entradaActual.id_entrada,
                    id_entrada_vehiculo: _entradaActual.id_entrada_vehiculo,
                    id_discrepancia: idDiscrepancia,
                    dato_manifestado: documentado,
                    dato_recibido: capturado,
                    observaciones: descripcion
                })
                .done(function(response) {
                    if (response.tipo === 'SUCCESS') {
                        bootstrap.Modal.getInstance(document.getElementById('modal_disc_campo')).hide();
                        Swal.fire({
                            icon: 'success',
                            title: '¡Discrepancia guardada!',
                            text: `Discrepancia registrada para el campo: ${fieldName}`,
                            confirmButtonColor: '#198754',
                            timer: 2000,
                            showConfirmButton: false,
                        });
                        // Recargar discrepancias para actualizar card y estilos
                        cargarDiscrepancias();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.mensaje || 'No se pudo guardar.',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                })
                .fail(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo conectar con el servidor.',
                        confirmButtonColor: '#dc3545'
                    });
                });
        }
    </script>

</body>

</html>