<?php
$facturas = (isset($arraySmov) && is_array($arraySmov)) ? $arraySmov : array();
$cuentasBancarias = (isset($arrayBanc) && is_array($arrayBanc)) ? $arrayBanc : array();
$codigoClienteDefault = isset($codigo_cliente) ? trim((string) $codigo_cliente) : '';
$nombreClienteDefault = isset($nombre_cliente) ? trim((string) $nombre_cliente) : '';

/**
 * Busca una clave en un arreglo sin importar mayúsculas o minúsculas.
 */
function obtener_valor_item($item, $clavesPosibles, $default = '') {
    if (!is_array($item)) {
        return $default;
    }

    $mapaLower = array();
    foreach ($item as $k => $v) {
        $mapaLower[strtolower((string) $k)] = $v;
    }

    foreach ($clavesPosibles as $clave) {
        $claveLower = strtolower((string) $clave);
        if (array_key_exists($claveLower, $mapaLower) && $mapaLower[$claveLower] !== null && $mapaLower[$claveLower] !== '') {
            return $mapaLower[$claveLower];
        }
    }

    return $default;
}

/**
 * Convierte montos numéricos o con formato (ej. "2856.77", "2,856.77" o "2.856,77") a float.
 */
function parsear_monto($valor) {
    if (is_float($valor) || is_int($valor)) {
        return (float) $valor;
    }
    $str = trim((string) $valor);
    if ($str === '') {
        return 0.0;
    }
    $str = preg_replace('/[^0-9,.\-]/', '', $str);

    if (strpos($str, ',') !== false && strpos($str, '.') !== false) {
        if (strrpos($str, ',') > strrpos($str, '.')) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } else {
            $str = str_replace(',', '', $str);
        }
    } elseif (strpos($str, ',') !== false) {
        $str = str_replace(',', '.', $str);
    }

    return is_numeric($str) ? (float) $str : 0.0;
}

function fmt_moneda($monto) {
    return number_format((float) $monto, 2, ',', '.');
}

$hoyTimestamp = strtotime(date('Y-m-d'));
$totalUsd = 0.0;
$totalBs  = 0.0;
$vencidoUsd = 0.0;
$vencidoBs  = 0.0;

$filasProcesadas = array();
$movimientosJs = array();
$clavesDetectadas = array();

if (count($facturas) > 0 && is_array($facturas[0])) {
    $clavesDetectadas = array_keys($facturas[0]);
}

foreach ($facturas as $item) {
    $codCli  = trim((string) obtener_valor_item($item, array('cod_cli', 'codcli', 'codigo_cliente', 'cliente'), ''));
    $tipoDoc = trim((string) obtener_valor_item($item, array('tipo_doc', 'tipodoc', 'tipo', 'cod_doc'), ''));
    $numero  = trim((string) obtener_valor_item($item, array('numero', 'nro_doc', 'documento', 'num_doc', 'factura'), ''));

    // Si en tu BD 'saldo' es USD y 'saldod' es Bs, invierte estas dos líneas:
    $saldoUsd = parsear_monto(obtener_valor_item($item, array('saldod', 'saldo_usd', 'saldousd', 'monto_usd'), 0));
    $saldoBs  = parsear_monto(obtener_valor_item($item, array('saldo', 'saldo_bs', 'saldobs', 'monto_bs'), 0));

    $fechaStr = trim((string) obtener_valor_item($item, array('fecha', 'fec_emi', 'emision'), ''));
    $venceStr = trim((string) obtener_valor_item($item, array('vence', 'fec_ven', 'vencimiento'), ''));

    $totalUsd += $saldoUsd;
    $totalBs  += $saldoBs;

    $venceFmt = $venceStr;
    $venceTs  = ($venceStr !== '') ? strtotime($venceStr) : false;
    $esVencida = false;
    $estadoTexto = ($venceStr !== '') ? $venceStr : 'Sin fecha';

    if ($venceTs !== false) {
        $venceFmt = date('d/m/Y', $venceTs);
        $diffDias = (int) floor(($venceTs - $hoyTimestamp) / 86400);

        if ($diffDias < 0) {
            $esVencida = true;
            $diasPasados = abs($diffDias);
            $estadoTexto = 'Vencida hace ' . $diasPasados . ($diasPasados === 1 ? ' día' : ' días');
            $vencidoUsd += $saldoUsd;
            $vencidoBs  += $saldoBs;
        } elseif ($diffDias === 0) {
            $estadoTexto = 'Vence hoy';
        } else {
            $estadoTexto = 'Vence en ' . $diffDias . ($diffDias === 1 ? ' día' : ' días');
        }
    }

    $filasProcesadas[] = array(
        'cod_cli'     => $codCli,
        'tipo_doc'    => $tipoDoc,
        'numero'      => $numero,
        'vence_fmt'   => $venceFmt,
        'es_vencida'  => $esVencida,
        'estado_text' => $estadoTexto,
        'saldo_usd'   => $saldoUsd,
        'saldo_bs'    => $saldoBs
    );

    $movimientosJs[] = array(
        'cod_cli'    => strtoupper($codCli),
        'saldo_usd'  => (float) $saldoUsd,
        'saldo_bs'   => (float) $saldoBs,
        'es_vencida' => (bool) $esVencida
    );
}

$movimientosJson = json_encode($movimientosJs, JSON_UNESCAPED_UNICODE);

$bancos = (isset($bancos) && is_array($bancos)) ? $bancos : array(
    '0102' => 'Banco de Venezuela',
    '0104' => 'Banco Venezolano de Crédito',
    '0105' => 'Banco Mercantil',
    '0108' => 'BBVA Provincial',
    '0114' => 'Bancaribe',
    '0115' => 'Banco Exterior',
    '0128' => 'Banco Caroní',
    '0134' => 'Banesco',
    '0137' => 'Banco Sofitasa',
    '0138' => 'Banco Plaza',
    '0146' => 'Bangente',
    '0151' => 'BFC Banco Fondo Común',
    '0156' => '100% Banco',
    '0157' => 'DelSur Banco Universal',
    '0163' => 'Banco del Tesoro',
    '0166' => 'Banco Agrícola de Venezuela',
    '0168' => 'Bancrecer',
    '0169' => 'R4 Banco Microfinanciero',
    '0171' => 'Banco Activo',
    '0172' => 'Bancamiga Banco Universal',
    '0173' => 'Banco Internacional de Desarrollo',
    '0174' => 'Banplus',
    '0175' => 'Banco Digital de los Trabajadores',
    '0177' => 'BANFANB',
    '0178' => 'N58 Banco Digital',
    '0191' => 'BNC - Banco Nacional de Crédito',
    '0601' => 'Instituto Municipal de Crédito Popular'
);

$bancosDestino = (isset($bancosDestino) && is_array($bancosDestino)) ? $bancosDestino : array();

if (count($cuentasBancarias) > 0) {
    $bancosDestino = array();
    foreach ($cuentasBancarias as $cta) {
        $codBanc  = trim((string) obtener_valor_item($cta, array('codbanc', 'cod_banc', 'codigo', 'cod'), ''));
        $numCuent = trim((string) obtener_valor_item($cta, array('numcuent', 'num_cuent', 'cuenta', 'nombre', 'descripcion'), ''));

        if ($codBanc !== '' || $numCuent !== '') {
            $clave = ($codBanc !== '') ? $codBanc : $numCuent;
            if ($codBanc !== '' && $numCuent !== '') {
                $etiqueta = $codBanc . ' - ' . $numCuent;
            } else {
                $etiqueta = ($numCuent !== '') ? $numCuent : $codBanc;
            }
            $bancosDestino[$clave] = $etiqueta;
        }
    }
} elseif (count($bancosDestino) === 0) {
    $bancosDestino = array(
        '0102' => 'Banco de Venezuela - Cuenta Principal',
        '0134' => 'Banesco - Cuenta Recaudadora',
        '0105' => 'Banco Mercantil - Cuenta Recaudadora'
    );
}

$actionPago = (function_exists('site_url')) ? site_url('portal/fivegalo/registrarPago') : '#';
$urlBuscaCli = (function_exists('site_url')) ? site_url('ajax/buscascli') : 'ajax/buscascli';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portal de cobranza</title>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" />
  <style>
    :root {
      --bg-page: #f4f6f9;
      --bg-surface: #ffffff;
      --bg-subtle: #f8fafc;
      --ink-primary: #0f172a;
      --ink-secondary: #475569;
      --ink-muted: #64748b;
      --ink-placeholder: #94a3b8;
      --accent: #e11d48;
      --accent-hover: #be123c;
      --accent-soft: #fff1f2;
      --accent-border: #fecdd3;
      --warm: #ea580c;
      --warm-soft: #fff7ed;
      --danger-soft: #fee2e2;
      --danger-text: #b91c1c;
      --ok-soft: #ecfdf5;
      --ok-text: #047857;
      --line: #e2e8f0;
      --line-soft: #f1f5f9;
      --radius-sm: 8px;
      --radius-md: 12px;
      --radius-lg: 16px;
      --shadow-card: 0 1px 3px rgba(15, 23, 42, 0.05), 0 8px 24px rgba(15, 23, 42, 0.03);
      --ease: 0.18s ease;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background-color: var(--bg-page);
      color: var(--ink-primary);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    /* Barra superior tipo pestañas con línea inferior */
    .header-shell {
      background-color: var(--bg-surface);
      border-bottom: 1px solid var(--line);
      position: sticky;
      top: 0;
      z-index: 30;
    }

    .header-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 28px;
      min-height: 68px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
    }

    .brand-block {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-mark {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--accent) 0%, var(--warm) 100%);
      color: #ffffff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 1rem;
      letter-spacing: -0.03em;
      flex-shrink: 0;
    }

    .brand-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--ink-primary);
      letter-spacing: -0.015em;
    }

    .brand-subtitle {
      font-size: 0.8rem;
      color: var(--ink-muted);
    }

    .top-tabs {
      display: flex;
      align-items: stretch;
      gap: 6px;
      height: 68px;
      flex-wrap: wrap;
    }

    .tab-btn {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 0 16px;
      background: transparent;
      border: none;
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--ink-secondary);
      cursor: pointer;
      transition: color var(--ease), background-color var(--ease);
    }

    .tab-btn svg {
      width: 17px;
      height: 17px;
      flex-shrink: 0;
    }

    .tab-btn:hover {
      color: var(--ink-primary);
      background-color: var(--bg-subtle);
    }

    .tab-btn.active {
      color: var(--accent);
      font-weight: 600;
    }

    .tab-btn.active::after {
      content: "";
      position: absolute;
      left: 12px;
      right: 12px;
      bottom: 0;
      height: 2.5px;
      border-radius: 999px;
      background-color: var(--accent);
    }

    /* Dropdown de Cuenta */
    .account-menu {
      position: relative;
      display: flex;
      align-items: stretch;
    }

    .caret-icon {
      width: 14px;
      height: 14px;
      transition: transform var(--ease);
    }

    .account-menu.open .caret-icon {
      transform: rotate(180deg);
    }

    .account-popover {
      position: absolute;
      top: calc(100% + 6px);
      right: 0;
      min-width: 205px;
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
      padding: 6px;
      display: none;
      z-index: 40;
    }

    .account-menu.open .account-popover {
      display: block;
    }

    .popover-option {
      width: 100%;
      text-align: left;
      background: transparent;
      border: none;
      padding: 9px 12px;
      border-radius: var(--radius-sm);
      font-size: 0.88rem;
      color: var(--ink-secondary);
      cursor: pointer;
      transition: background-color var(--ease), color var(--ease);
    }

    .popover-option:hover {
      background-color: var(--bg-subtle);
      color: var(--ink-primary);
    }

    .popover-option.active {
      background-color: var(--accent-soft);
      color: var(--accent);
      font-weight: 600;
    }

    /* Contenedor principal */
    .page-main {
      max-width: 1200px;
      margin: 0 auto;
      padding: 28px 28px 52px;
    }

    .view-section {
      display: none;
    }

    .view-section.active {
      display: block;
    }

    .page-header-row {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .page-title {
      font-size: 1.55rem;
      font-weight: 700;
      color: var(--ink-primary);
      letter-spacing: -0.02em;
    }

    .page-caption {
      font-size: 0.85rem;
      color: var(--ink-muted);
      margin-top: 2px;
    }

    /* SECCIÓN FACTURAS: KPIs arriba + tabla ancha abajo */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
      margin-bottom: 22px;
    }

    .kpi-box {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      padding: 20px 22px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
    }

    .kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .kpi-label {
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--ink-muted);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .kpi-pill {
      font-size: 0.74rem;
      font-weight: 600;
      padding: 3px 9px;
      border-radius: 999px;
      background-color: var(--bg-subtle);
      color: var(--ink-secondary);
      border: 1px solid var(--line);
    }

    .kpi-pill.alert {
      background-color: var(--accent-soft);
      color: var(--accent);
      border-color: var(--accent-border);
    }

    .kpi-main-val {
      font-size: 1.65rem;
      font-weight: 800;
      color: var(--ink-primary);
      letter-spacing: -0.025em;
      line-height: 1.15;
    }

    .kpi-main-val.accent {
      color: var(--accent);
    }

    .kpi-sub-val {
      font-size: 0.86rem;
      color: var(--ink-muted);
    }

    .kpi-action-box {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      padding: 18px 20px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
    }

    .btn-primary-action {
      width: 100%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px 18px;
      border-radius: var(--radius-md);
      border: none;
      background-color: var(--accent);
      color: #ffffff;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color var(--ease), transform var(--ease);
    }

    .btn-primary-action:hover {
      background-color: var(--accent-hover);
    }

    .btn-primary-action:active {
      transform: translateY(1px);
    }

    .btn-primary-action svg {
      width: 18px;
      height: 18px;
    }

    .unapplied-strip {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 10px 12px;
      border-radius: var(--radius-md);
      background-color: var(--warm-soft);
      border: 1px solid #fed7aa;
    }

    .unapplied-text-title {
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--ink-primary);
    }

    .unapplied-text-sub {
      font-size: 0.75rem;
      color: var(--ink-muted);
    }

    .btn-outline-sm {
      padding: 6px 11px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--line);
      background-color: var(--bg-surface);
      color: var(--ink-primary);
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: border-color var(--ease), color var(--ease), background-color var(--ease);
    }

    .btn-outline-sm:hover {
      border-color: var(--accent);
      color: var(--accent);
      background-color: var(--accent-soft);
    }

    /* Tabla de facturas */
    .panel-card {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-card);
      overflow: hidden;
    }

    .panel-card-header {
      padding: 16px 22px;
      border-bottom: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .panel-card-title {
      font-size: 1rem;
      font-weight: 700;
      color: var(--ink-primary);
    }

    .table-scroll-wrap {
      max-height: 410px;
      overflow-y: auto;
      overflow-x: auto;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 720px;
    }

    .data-table th {
      position: sticky;
      top: 0;
      z-index: 2;
      background-color: var(--bg-subtle);
      color: var(--ink-muted);
      font-size: 0.76rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      text-align: left;
      padding: 12px 16px;
      border-bottom: 1px solid var(--line);
    }

    .data-table th.num,
    .data-table td.num {
      text-align: right;
    }

    .data-table td {
      padding: 13px 16px;
      font-size: 0.88rem;
      color: var(--ink-primary);
      border-bottom: 1px solid var(--line-soft);
      vertical-align: middle;
    }

    .data-table tbody tr:hover {
      background-color: #fafbfc;
    }

    .data-table tbody tr:last-child td {
      border-bottom: none;
    }

    .tag-type {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 700;
      background-color: var(--bg-subtle);
      color: var(--warm);
      border: 1px solid #fed7aa;
    }

    .doc-num {
      font-weight: 700;
      font-variant-numeric: tabular-nums;
    }

    .status-chip-overdue {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.77rem;
      font-weight: 600;
      background-color: var(--danger-soft);
      color: var(--danger-text);
      white-space: nowrap;
    }

    .status-chip-overdue svg {
      width: 13px;
      height: 13px;
      flex-shrink: 0;
    }

    .status-chip-ok {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.77rem;
      font-weight: 600;
      background-color: var(--ok-soft);
      color: var(--ok-text);
      white-space: nowrap;
    }

    .empty-msg {
      padding: 40px 16px;
      text-align: center;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .meta-footer {
      margin-top: 12px;
      font-size: 0.78rem;
      color: var(--ink-muted);
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    /* SECCIÓN PAGAR: Resumen lateral a la izquierda, formulario a la derecha */
    .pay-workspace {
      display: grid;
      grid-template-columns: 310px 1fr;
      gap: 24px;
      align-items: start;
    }

    .sidebar-summary {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      padding: 20px;
      box-shadow: var(--shadow-card);
    }

    .sidebar-summary-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--ink-primary);
      padding-bottom: 12px;
      margin-bottom: 12px;
      border-bottom: 1px solid var(--line);
    }

    .metric-line {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 10px;
      padding: 8px 0;
      font-size: 0.86rem;
    }

    .metric-line span {
      color: var(--ink-muted);
    }

    .metric-line strong {
      font-size: 0.98rem;
      font-weight: 700;
      color: var(--accent);
      font-variant-numeric: tabular-nums;
    }

    .helper-callout {
      margin-top: 14px;
      padding: 12px;
      border-radius: var(--radius-md);
      background-color: var(--warm-soft);
      border: 1px solid #fed7aa;
      font-size: 0.79rem;
      color: var(--ink-secondary);
    }

    .pay-right-stack {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .client-selector-bar {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      padding: 12px 16px;
      box-shadow: var(--shadow-card);
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .client-bar-label {
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--ink-secondary);
      text-transform: uppercase;
      letter-spacing: 0.04em;
      white-space: nowrap;
    }

    .client-bar-fields {
      display: flex;
      align-items: center;
      gap: 10px;
      flex: 1;
      min-width: 240px;
    }

    .input-compact {
      height: 36px;
      padding: 0 12px;
      border: 1px solid var(--line);
      border-radius: var(--radius-sm);
      font-size: 0.86rem;
      color: var(--ink-primary);
      background-color: var(--bg-surface);
      outline: none;
      transition: border-color var(--ease), box-shadow var(--ease);
      min-width: 0;
    }

    .input-compact[readonly] {
      background-color: var(--bg-subtle);
      color: var(--ink-muted);
    }

    .input-code-sm {
      width: 150px;
      flex: 0 0 150px;
    }

    .input-name-grow {
      flex: 1;
      width: 100%;
    }

    .input-compact::placeholder,
    .form-input::placeholder {
      color: var(--ink-placeholder);
    }

    .input-compact:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--accent-soft);
    }

    .btn-reset-client {
      height: 36px;
      padding: 0 14px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--line);
      background-color: var(--bg-subtle);
      color: var(--ink-secondary);
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: all var(--ease);
    }

    .btn-reset-client:hover {
      border-color: var(--accent);
      color: var(--accent);
      background-color: var(--accent-soft);
    }

    /* Autocomplete jQuery UI */
    .ui-autocomplete {
      z-index: 60 !important;
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
      padding: 6px;
      max-height: 240px;
      overflow-y: auto;
      font-family: inherit;
      font-size: 0.88rem;
    }

    .ui-menu-item .ui-menu-item-wrapper {
      padding: 8px 12px;
      border-radius: var(--radius-sm);
      color: var(--ink-primary);
    }

    .ui-menu-item .ui-menu-item-wrapper.ui-state-active {
      background: var(--accent);
      border: none;
      color: #ffffff;
      margin: 0;
    }

    /* Tarjeta de formulario de pago */
    .payment-form-card {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      padding: 22px 24px;
      box-shadow: var(--shadow-card);
    }

    .form-card-heading {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--ink-primary);
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--line-soft);
    }

    .form-grid-3 {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px 18px;
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .form-field-span {
      grid-column: 1 / -1;
    }

    .form-label {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--ink-secondary);
    }

    .form-input {
      width: 100%;
      height: 38px;
      padding: 0 12px;
      border: 1px solid var(--line);
      border-radius: var(--radius-sm);
      font-size: 0.88rem;
      color: var(--ink-primary);
      background-color: var(--bg-surface);
      outline: none;
      transition: border-color var(--ease), box-shadow var(--ease);
    }

    .form-input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--accent-soft);
    }

    select.form-input {
      cursor: pointer;
    }

    /* Dropzone capture */
    .dropzone-box {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      padding: 12px 16px;
      border: 1.5px dashed #cbd5e1;
      border-radius: var(--radius-md);
      background-color: var(--bg-subtle);
      transition: border-color var(--ease), background-color var(--ease);
      flex-wrap: wrap;
    }

    .dropzone-box:hover,
    .dropzone-box.dragover {
      border-color: var(--accent);
      background-color: var(--accent-soft);
    }

    .dropzone-left {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
      flex: 1;
    }

    .dropzone-badge {
      width: 36px;
      height: 36px;
      border-radius: var(--radius-sm);
      background-color: var(--accent-soft);
      color: var(--accent);
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .dropzone-badge svg {
      width: 18px;
      height: 18px;
    }

    .dropzone-title {
      font-size: 0.86rem;
      font-weight: 600;
      color: var(--ink-primary);
    }

    .dropzone-hint {
      font-size: 0.76rem;
      color: var(--ink-muted);
      margin-top: 1px;
      word-break: break-word;
    }

    .dropzone-btns {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .file-hidden {
      position: absolute;
      width: 1px;
      height: 1px;
      opacity: 0;
      pointer-events: none;
    }

    .btn-upload-trigger {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--accent);
      background-color: var(--bg-surface);
      color: var(--accent);
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: all var(--ease);
    }

    .btn-upload-trigger:hover {
      background-color: var(--accent);
      color: #ffffff;
    }

    .btn-remove-file {
      display: none;
      padding: 7px 11px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--line);
      background-color: var(--bg-surface);
      color: var(--ink-muted);
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-remove-file.visible {
      display: inline-flex;
      align-items: center;
    }

    .btn-remove-file:hover {
      color: var(--accent);
      border-color: var(--accent);
    }

    .preview-card {
      display: none;
      margin-top: 10px;
      padding: 10px 12px;
      border-radius: var(--radius-md);
      border: 1px solid var(--line);
      background-color: var(--bg-surface);
      align-items: center;
      gap: 12px;
    }

    .preview-card.visible {
      display: flex;
    }

    .preview-card img {
      max-height: 72px;
      max-width: 115px;
      border-radius: 6px;
      object-fit: cover;
      border: 1px solid var(--line);
    }

    .preview-details {
      font-size: 0.82rem;
      color: var(--ink-primary);
    }

    .preview-details span {
      display: block;
      font-size: 0.76rem;
      color: var(--ink-muted);
      margin-top: 2px;
    }

    .form-footer-bar {
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px solid var(--line-soft);
      display: flex;
      justify-content: flex-end;
    }

    .btn-submit-report {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 22px;
      border-radius: var(--radius-md);
      border: none;
      background-color: var(--accent);
      color: #ffffff;
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color var(--ease);
    }

    .btn-submit-report:hover {
      background-color: var(--accent-hover);
    }

    /* Secciones secundarias */
    .placeholder-box {
      background-color: var(--bg-surface);
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      padding: 32px;
      box-shadow: var(--shadow-card);
      min-height: 280px;
    }

    .placeholder-box h2 {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--ink-primary);
      margin-bottom: 6px;
    }

    .placeholder-box p {
      font-size: 0.88rem;
      color: var(--ink-muted);
    }

    @media (max-width: 1024px) {
      .kpi-grid {
        grid-template-columns: 1fr;
      }

      .pay-workspace {
        grid-template-columns: 1fr;
      }

      .pay-workspace .sidebar-summary {
        order: 2;
      }

      .pay-workspace .pay-right-stack {
        order: 1;
      }
    }

    @media (max-width: 860px) {
      .form-grid-3 {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 680px) {
      .header-inner {
        padding: 12px 16px;
        min-height: auto;
      }

      .top-tabs {
        height: auto;
        width: 100%;
      }

      .tab-btn {
        padding: 8px 12px;
        font-size: 0.84rem;
      }

      .tab-btn.active::after {
        display: none;
      }

      .tab-btn.active {
        background-color: var(--accent-soft);
        border-radius: var(--radius-sm);
      }

      .page-main {
        padding: 20px 14px 40px;
      }

      .client-bar-fields {
        flex-direction: column;
        align-items: stretch;
        width: 100%;
      }

      .input-code-sm {
        width: 100%;
        flex: none;
      }

      .btn-reset-client {
        width: 100%;
      }

      .form-grid-3 {
        grid-template-columns: 1fr;
      }

      .btn-submit-report {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <header class="header-shell">
    <div class="header-inner">
      <div class="brand-block">
        <div class="brand-mark" aria-hidden="true">PC</div>
        <div>
          <div class="brand-title">Portal de cobranza</div>
          <div class="brand-subtitle">Cliente de ejemplo 1</div>
        </div>
      </div>

      <nav class="top-tabs" aria-label="Navegación principal">
        <button type="button" class="tab-btn active" data-target="facturas">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="8" y1="13" x2="16" y2="13"></line>
            <line x1="8" y1="17" x2="13" y2="17"></line>
          </svg>
          <span>Facturas</span>
        </button>

        <button type="button" class="tab-btn" data-target="pagar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
            <line x1="2" y1="10" x2="22" y2="10"></line>
          </svg>
          <span>Pagar</span>
        </button>

        <button type="button" class="tab-btn" data-target="historial">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
            <polyline points="3 3 3 8 8 8"></polyline>
            <polyline points="12 7 12 12 15 15"></polyline>
          </svg>
          <span>Historial</span>
        </button>

        <div class="account-menu" id="accountDropdown">
          <button type="button" class="tab-btn" id="accountToggle" aria-expanded="false" aria-haspopup="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Cuenta</span>
            <svg class="caret-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>

          <div class="account-popover" role="menu">
            <button type="button" class="popover-option" data-target="cuenta-perfil" role="menuitem">Datos del cliente</button>
            <button type="button" class="popover-option" data-target="cuenta-metodos" role="menuitem">Métodos guardados</button>
            <button type="button" class="popover-option" data-target="cuenta-preferencias" role="menuitem">Preferencias</button>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <main class="page-main">

    <!-- SECCIÓN: FACTURAS -->
    <section id="facturas" class="view-section active" aria-label="Facturas">
      <div class="page-header-row">
        <div>
          <h1 class="page-title">Facturas</h1>
          <p class="page-caption">Consulta tus saldos pendientes, documentos vencidos y registra pagos.</p>
        </div>
      </div>

      <div class="kpi-grid">
        <div class="kpi-box">
          <div class="kpi-top">
            <span class="kpi-label">Total pendiente</span>
            <span class="kpi-pill">Saldo general</span>
          </div>
          <div>
            <div class="kpi-main-val accent">USD <?php echo fmt_moneda($totalUsd); ?></div>
            <div class="kpi-sub-val">Bs <?php echo fmt_moneda($totalBs); ?></div>
          </div>
        </div>

        <div class="kpi-box">
          <div class="kpi-top">
            <span class="kpi-label">Vencido</span>
            <span class="kpi-pill alert">Atención</span>
          </div>
          <div>
            <div class="kpi-main-val">USD <?php echo fmt_moneda($vencidoUsd); ?></div>
            <div class="kpi-sub-val">Bs <?php echo fmt_moneda($vencidoBs); ?></div>
          </div>
        </div>

        <div class="kpi-action-box">
          <button type="button" class="btn-primary-action" id="btnIrAPagar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="5" width="20" height="14" rx="2"></rect>
              <line x1="2" y1="10" x2="22" y2="10"></line>
            </svg>
            <span>Registrar pago</span>
          </button>

          <div class="unapplied-strip">
            <div>
              <div class="unapplied-text-title">Pago sin repartir</div>
              <div class="unapplied-text-sub">Por aplicar: USD 0,00</div>
            </div>
            <button type="button" class="btn-outline-sm" id="btnRepartir">Repartir</button>
          </div>
        </div>
      </div>

      <div class="panel-card">
        <div class="panel-card-header">
          <h2 class="panel-card-title">Facturas pendientes</h2>
          <span class="page-caption"><?php echo count($filasProcesadas); ?> documento(s)</span>
        </div>

        <div class="table-scroll-wrap">
          <?php if (count($filasProcesadas) > 0): ?>
            <table class="data-table">
              <thead>
                <tr>
                  <th>Cliente</th>
                  <th>Tipo</th>
                  <th>Documento</th>
                  <th>Vence</th>
                  <th>Estado</th>
                  <th class="num">Saldo USD</th>
                  <th class="num">Saldo Bs</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($filasProcesadas as $fila): ?>
                  <tr>
                    <td><strong><?php echo htmlspecialchars($fila['cod_cli'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td><span class="tag-type"><?php echo htmlspecialchars($fila['tipo_doc'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td class="doc-num"><?php echo htmlspecialchars($fila['numero'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($fila['vence_fmt'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                      <?php if ($fila['es_vencida']): ?>
                        <span class="status-chip-overdue">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                          </svg>
                          <?php echo htmlspecialchars($fila['estado_text'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                      <?php else: ?>
                        <span class="status-chip-ok"><?php echo htmlspecialchars($fila['estado_text'], ENT_QUOTES, 'UTF-8'); ?></span>
                      <?php endif; ?>
                    </td>
                    <td class="num"><?php echo fmt_moneda($fila['saldo_usd']); ?></td>
                    <td class="num"><?php echo fmt_moneda($fila['saldo_bs']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php else: ?>
            <div class="empty-msg">No hay facturas pendientes registradas en este momento.</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="meta-footer">
        <span>Fecha de cálculo: <?php echo date('d/m/Y'); ?>. Los montos mostrados provienen del saldo pendiente registrado.</span>
        <span>Datos actualizados según el movimiento de la cuenta.</span>
        <?php if (count($clavesDetectadas) > 0): ?>
          <span>Campos recibidos en $arraySmov: <?php echo htmlspecialchars(implode(', ', $clavesDetectadas), ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
      </div>
    </section>

    <!-- SECCIÓN: PAGAR -->
    <section id="pagar" class="view-section" aria-label="Pagar">
      <div class="page-header-row">
        <div>
          <h1 class="page-title">Pagar</h1>
          <p class="page-caption">Busca el cliente por código y completa los datos del comprobante.</p>
        </div>
      </div>

      <div class="pay-workspace">
        <!-- Columna izquierda: Resumen de saldo -->
        <aside class="sidebar-summary" aria-label="Resumen de saldo">
          <div class="sidebar-summary-title" id="resumenSaldoTitulo">Resumen de saldo</div>
          <div class="metric-line">
            <span>Total pendiente (USD)</span>
            <strong id="resumenTotalUsd">USD <?php echo fmt_moneda($totalUsd); ?></strong>
          </div>
          <div class="metric-line">
            <span>Total pendiente (Bs)</span>
            <strong id="resumenTotalBs">Bs <?php echo fmt_moneda($totalBs); ?></strong>
          </div>
          <div class="metric-line">
            <span>Vencido (USD)</span>
            <strong id="resumenVencidoUsd">USD <?php echo fmt_moneda($vencidoUsd); ?></strong>
          </div>
          <div class="helper-callout">
            Adjunta una captura legible donde se aprecien la fecha, el monto y el número de referencia.
          </div>
        </aside>

        <!-- Columna derecha: Selector de cliente + formulario -->
        <div class="pay-right-stack">
          <div class="client-selector-bar">
            <span class="client-bar-label">Cliente:</span>
            <div class="client-bar-fields">
              <input
                type="text"
                class="input-compact input-code-sm"
                id="codigo_cliente"
                name="codigo_cliente"
                form="formReportePago"
                value="<?php echo htmlspecialchars($codigoClienteDefault, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Código del cliente..."
                required
              />
              <input
                type="text"
                class="input-compact input-name-grow"
                id="nombre_cliente"
                name="nombre_cliente"
                form="formReportePago"
                value="<?php echo htmlspecialchars($nombreClienteDefault, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Nombre del cliente..."
                required
              />
            </div>
            <button type="button" class="btn-reset-client" id="btnLimpiarCliente">Limpiar</button>
          </div>

          <form class="payment-form-card" action="<?php echo htmlspecialchars(site_url('portal/pfmenu/recibePago'), ENT_QUOTES, 'UTF-8'); ?>" method="POST" enctype="multipart/form-data" id="formReportePago">
            <h2 class="form-card-heading">Registrar pago</h2>
            
            <div class="form-grid-3">
              <div class="form-field">
                <label class="form-label" for="fecha_pago">Fecha del Pago</label>
                <input
                  type="date"
                  class="form-input"
                  id="fecha_pago"
                  name="fecha_pago"
                  value="<?php echo date('Y-m-d'); ?>"
                  required
                />
              </div>

              <div class="form-field">
                <label class="form-label" for="banco_origen">Banco Origen</label>
                <select class="form-input" id="banco_origen" name="banco_origen" required>
                  <option value="">Seleccione un banco...</option>
                  <?php foreach ($bancos as $cod => $nombre): ?>
                    <option value="<?php echo htmlspecialchars((string) $cod, ENT_QUOTES, 'UTF-8'); ?>">
                      <?php echo htmlspecialchars((string) $nombre, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-field">
                <label class="form-label" for="banco_destino">Banco Destino</label>
                <select class="form-input" id="banco_destino" name="banco_destino" required>
                  <option value="">Seleccione un banco destino...</option>
                  <?php foreach ($bancosDestino as $cod => $nombre): ?>
                    <option value="<?php echo htmlspecialchars((string) $cod, ENT_QUOTES, 'UTF-8'); ?>">
                      <?php echo htmlspecialchars((string) $nombre, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-field">
                <label class="form-label" for="cedula_titular">Cédula del Titular</label>
                <input
                  type="text"
                  class="form-input"
                  id="cedula_titular"
                  name="cedula_titular"
                  placeholder="Ej: V12345678"
                  pattern="^[VE][0-9]{5,12}$"
                  title="Debe comenzar con V o E en mayúscula seguido de números, sin guiones ni otras letras (Ej: V12345678)"
                  required
                />
              </div>

              <div class="form-field">
                <label class="form-label" for="telefono">Teléfono</label>
                <input
                  type="tel"
                  class="form-input"
                  id="telefono"
                  name="telefono"
                  placeholder="Ej: 04141234567"
                  required
                />
              </div>

              <div class="form-field">
                <label class="form-label" for="numero_referencia">Número de Referencia</label>
                <input
                  type="text"
                  class="form-input"
                  id="numero_referencia"
                  name="numero_referencia"
                  placeholder="Ej: 00123456"
                  required
                />
              </div>

              <div class="form-field">
                <label class="form-label" for="monto">Monto</label>
                <input
                  type="text"
                  inputmode="decimal"
                  class="form-input"
                  id="monto"
                  name="monto"
                  placeholder="Ej: 1500.10"
                  pattern="^[0-9]+(\.[0-9]{1,2})?$"
                  required
                />
              </div>

              <div class="form-field form-field-span">
                <label class="form-label" for="capture_pago">Capture del comprobante de pago</label>
                <div class="dropzone-box" id="captureDropzone">
                  <div class="dropzone-left">
                    <div class="dropzone-badge" aria-hidden="true">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                      </svg>
                    </div>
                    <div>
                      <div class="dropzone-title" id="captureFileName">Arrastra una imagen aquí o selecciona tu capture</div>
                      <div class="dropzone-hint">Formatos permitidos: JPG, PNG, WEBP o PDF (máx. 5 MB)</div>
                    </div>
                  </div>

                  <div class="dropzone-btns">
                    <button type="button" class="btn-remove-file" id="btnClearCapture">Quitar</button>
                    <label for="capture_pago" class="btn-upload-trigger">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                      </svg>
                      <span>Cargar capture</span>
                    </label>
                  </div>

                  <input
                    type="file"
                    class="file-hidden"
                    id="capture_pago"
                    name="capture_pago"
                    accept="image/jpeg,image/png,image/webp,application/pdf"
                  />
                </div>

                <div class="preview-card" id="capturePreview">
                  <img id="capturePreviewImg" src="" alt="Vista previa del capture" />
                  <div class="preview-details">
                    <strong id="capturePreviewTitle"></strong>
                    <span id="capturePreviewSize"></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-footer-bar">
              <button type="submit" class="btn-submit-report">Enviar Reporte de Pago</button>
            </div>
          </form>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: HISTORIAL -->
    <section id="historial" class="view-section" aria-label="Historial">
      <div class="placeholder-box">
        <h2>Historial</h2>
        <p>Espacio disponible para el diseño del historial de transacciones.</p>
      </div>
    </section>

    <!-- SECCIÓN: CUENTA - DATOS DEL CLIENTE -->
    <section id="cuenta-perfil" class="view-section" aria-label="Datos del cliente">
      <div class="placeholder-box">
        <h2>Cuenta · Datos del cliente</h2>
        <p>Espacio disponible para el diseño de los datos del cliente.</p>
      </div>
    </section>

    <!-- SECCIÓN: CUENTA - MÉTODOS GUARDADOS -->
    <section id="cuenta-metodos" class="view-section" aria-label="Métodos guardados">
      <div class="placeholder-box">
        <h2>Cuenta · Métodos guardados</h2>
        <p>Espacio disponible para el diseño de métodos de pago guardados.</p>
      </div>
    </section>

    <!-- SECCIÓN: CUENTA - PREFERENCIAS -->
    <section id="cuenta-preferencias" class="view-section" aria-label="Preferencias">
      <div class="placeholder-box">
        <h2>Cuenta · Preferencias</h2>
        <p>Espacio disponible para el diseño de preferencias de cuenta.</p>
      </div>
    </section>

  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
  <script>
    const navButtons = document.querySelectorAll('.tab-btn[data-target]');
    const dropdownItems = document.querySelectorAll('.popover-option[data-target]');
    const panels = document.querySelectorAll('.view-section');
    const dropdown = document.getElementById('accountDropdown');
    const accountToggle = document.getElementById('accountToggle');
    const btnIrAPagar = document.getElementById('btnIrAPagar');

    function activateView(targetId, fromDropdown = false) {
      panels.forEach((panel) => {
        panel.classList.toggle('active', panel.id === targetId);
      });

      navButtons.forEach((btn) => {
        btn.classList.toggle('active', btn.dataset.target === targetId);
      });

      dropdownItems.forEach((item) => {
        item.classList.toggle('active', item.dataset.target === targetId);
      });

      if (fromDropdown) {
        accountToggle.classList.add('active');
        dropdown.classList.remove('open');
        accountToggle.setAttribute('aria-expanded', 'false');
      }
    }

    navButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        activateView(btn.dataset.target, false);
      });
    });

    if (btnIrAPagar) {
      btnIrAPagar.addEventListener('click', () => {
        activateView('pagar', false);
      });
    }

    accountToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = dropdown.classList.toggle('open');
      accountToggle.setAttribute('aria-expanded', String(isOpen));
    });

    dropdownItems.forEach((item) => {
      item.addEventListener('click', () => {
        activateView(item.dataset.target, true);
      });
    });

    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target)) {
        dropdown.classList.remove('open');
        accountToggle.setAttribute('aria-expanded', 'false');
      }
    });

    // Restricción de Cédula del Titular: solo V o E mayúscula al inicio + dígitos, sin guiones ni otras letras
    const cedulaInput = document.getElementById('cedula_titular');
    function sanitizarCedula(valor) {
      const limpio = String(valor || '').toUpperCase().replace(/[^VE0-9]/g, '');
      let prefijo = '';
      let resto = '';

      for (let i = 0; i < limpio.length; i++) {
        const ch = limpio[i];
        if (!prefijo) {
          if (ch === 'V' || ch === 'E') {
            prefijo = ch;
          }
        } else {
          if (ch >= '0' && ch <= '9') {
            resto += ch;
          }
        }
      }

      return prefijo + resto.slice(0, 12);
    }

    if (cedulaInput) {
      cedulaInput.addEventListener('input', function () {
        const cursorPos = this.selectionStart;
        const antes = this.value;
        const despues = sanitizarCedula(antes);
        if (antes !== despues) {
          this.value = despues;
          if (typeof cursorPos === 'number') {
            const nuevaPos = Math.min(cursorPos, despues.length);
            this.setSelectionRange(nuevaPos, nuevaPos);
          }
        }
      });

      cedulaInput.addEventListener('paste', function (e) {
        e.preventDefault();
        const textoPegado = (e.clipboardData || window.clipboardData).getData('text') || '';
        this.value = sanitizarCedula(textoPegado);
      });
    }

    // Monto: solo dígitos y un único punto decimal escrito por el usuario (ej. 1500.10)
    const montoInput = document.getElementById('monto');
    const pagoForm = document.getElementById('formReportePago');

    function sanitizarMontoDecimal(valor) {
      let limpio = String(valor || '').replace(/[^0-9.]/g, '');
      const primerPunto = limpio.indexOf('.');
      if (primerPunto !== -1) {
        const entera = limpio.slice(0, primerPunto);
        const decimal = limpio.slice(primerPunto + 1).replace(/\./g, '').slice(0, 2);
        limpio = entera + '.' + decimal;
      }
      return limpio;
    }

    if (montoInput) {
      montoInput.addEventListener('keydown', function (e) {
        if (e.key === '.' && this.value.includes('.')) {
          e.preventDefault();
        }
      });

      montoInput.addEventListener('input', function () {
        const cursorPos = this.selectionStart;
        const antes = this.value;
        const despues = sanitizarMontoDecimal(antes);
        if (antes !== despues) {
          this.value = despues;
          if (typeof cursorPos === 'number') {
            const nuevaPos = Math.min(cursorPos, despues.length);
            this.setSelectionRange(nuevaPos, nuevaPos);
          }
        }
      });

      montoInput.addEventListener('paste', function (e) {
        e.preventDefault();
        const textoPegado = (e.clipboardData || window.clipboardData).getData('text') || '';
        this.value = sanitizarMontoDecimal(textoPegado);
      });
    }

    if (pagoForm && montoInput) {
      pagoForm.addEventListener('submit', function () {
        if (montoInput.value.endsWith('.')) {
          montoInput.value = montoInput.value.slice(0, -1);
        }
      });
    }

    // Resumen de saldo filtrado por cliente desde arraySmov
    const movimientosSmov = <?php echo $movimientosJson ?: '[]'; ?>;
    const resumenInicial = {
      totalUsd: <?php echo json_encode((float) $totalUsd); ?>,
      totalBs: <?php echo json_encode((float) $totalBs); ?>,
      vencidoUsd: <?php echo json_encode((float) $vencidoUsd); ?>
    };

    function formatearMonedaJs(valor) {
      const num = Number(valor) || 0;
      return num.toLocaleString('es-VE', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }

    function actualizarResumenPorCliente(codigoCliente) {
      const cod = String(codigoCliente || '').trim().toUpperCase();
      const tituloEl = document.getElementById('resumenSaldoTitulo');
      const totalUsdEl = document.getElementById('resumenTotalUsd');
      const totalBsEl = document.getElementById('resumenTotalBs');
      const vencidoUsdEl = document.getElementById('resumenVencidoUsd');

      if (!cod) {
        if (tituloEl) tituloEl.textContent = 'Resumen de saldo';
        if (totalUsdEl) totalUsdEl.textContent = 'USD ' + formatearMonedaJs(resumenInicial.totalUsd);
        if (totalBsEl) totalBsEl.textContent = 'Bs ' + formatearMonedaJs(resumenInicial.totalBs);
        if (vencidoUsdEl) vencidoUsdEl.textContent = 'USD ' + formatearMonedaJs(resumenInicial.vencidoUsd);
        return;
      }

      let totalUsd = 0;
      let totalBs = 0;
      let vencidoUsd = 0;

      movimientosSmov.forEach((mov) => {
        if (String(mov.cod_cli || '').trim().toUpperCase() === cod) {
          const usd = Number(mov.saldo_usd) || 0;
          const bs = Number(mov.saldo_bs) || 0;
          totalUsd += usd;
          totalBs += bs;
          if (mov.es_vencida) {
            vencidoUsd += usd;
          }
        }
      });

      if (tituloEl) tituloEl.textContent = 'Resumen de saldo · ' + cod;
      if (totalUsdEl) totalUsdEl.textContent = 'USD ' + formatearMonedaJs(totalUsd);
      if (totalBsEl) totalBsEl.textContent = 'Bs ' + formatearMonedaJs(totalBs);
      if (vencidoUsdEl) vencidoUsdEl.textContent = 'USD ' + formatearMonedaJs(vencidoUsd);
    }

    function limpiarClienteYResumen() {
      const $codInput = $('#codigo_cliente');
      const $nomInput = $('#nombre_cliente');

      $codInput.prop('readonly', false).removeAttr('readonly').val('');
      $nomInput.val('');

      if ($codInput.hasClass('ui-autocomplete-input')) {
        $codInput.autocomplete('close');
      }

      actualizarResumenPorCliente('');
      $codInput.trigger('focus');
    }

    // Autocompletado de cliente por código
    $(function () {
      $('#codigo_cliente').autocomplete({
        delay: 600,
        autoFocus: true,
        minLength: 2,
        source: function (req, add) {
          $.ajax({
            url: "<?php echo htmlspecialchars($urlBuscaCli, ENT_QUOTES, 'UTF-8'); ?>",
            type: "POST",
            dataType: "json",
            data: { q: req.term },
            success: function (data) {
              var sugiere = [];
              if (!data || data.length === 0) {
                $('#nombre_cliente').val('');
                actualizarResumenPorCliente('');
              } else {
                $.each(data, function (i, val) {
                  sugiere.push(val);
                });
              }
              add(sugiere);
            }
          });
        },
        select: function (event, ui) {
          const codSeleccionado = ui.item.value || ui.item.cod_cli || ui.item.id || $('#codigo_cliente').val();
          $('#codigo_cliente').val(codSeleccionado).attr('readonly', 'readonly');
          $('#nombre_cliente').val(ui.item.nombre);
          actualizarResumenPorCliente(codSeleccionado);
          return false;
        }
      });

      $('#codigo_cliente').on('input', function () {
        if (!$(this).prop('readonly')) {
          actualizarResumenPorCliente($(this).val());
        }
      });

      $('#btnLimpiarCliente').on('click', function () {
        limpiarClienteYResumen();
      });
    });

    // Manejo de carga y vista previa del capture de pago
    const captureInput = document.getElementById('capture_pago');
    const captureDropzone = document.getElementById('captureDropzone');
    const captureFileName = document.getElementById('captureFileName');
    const btnClearCapture = document.getElementById('btnClearCapture');
    const capturePreview = document.getElementById('capturePreview');
    const capturePreviewImg = document.getElementById('capturePreviewImg');
    const capturePreviewTitle = document.getElementById('capturePreviewTitle');
    const capturePreviewSize = document.getElementById('capturePreviewSize');

    function formatFileSize(bytes) {
      if (bytes < 1024) return bytes + ' B';
      if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
      return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function resetCapture() {
      captureInput.value = '';
      captureFileName.textContent = 'Arrastra una imagen aquí o selecciona tu capture';
      btnClearCapture.classList.remove('visible');
      capturePreview.classList.remove('visible');
      capturePreviewImg.removeAttribute('src');
      capturePreviewTitle.textContent = '';
      capturePreviewSize.textContent = '';
    }

    function handleCaptureFile(file) {
      if (!file) {
        resetCapture();
        return;
      }

      const maxBytes = 5 * 1024 * 1024;
      if (file.size > maxBytes) {
        alert('El archivo supera el tamaño máximo permitido de 5 MB.');
        resetCapture();
        return;
      }

      captureFileName.textContent = file.name;
      btnClearCapture.classList.add('visible');
      capturePreview.classList.add('visible');
      capturePreviewTitle.textContent = file.name;
      capturePreviewSize.textContent = 'Tamaño: ' + formatFileSize(file.size);

      if (file.type && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function (evt) {
          capturePreviewImg.src = evt.target.result;
          capturePreviewImg.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else {
        capturePreviewImg.removeAttribute('src');
        capturePreviewImg.style.display = 'none';
      }
    }

    if (captureInput) {
      captureInput.addEventListener('change', function () {
        handleCaptureFile(this.files && this.files[0] ? this.files[0] : null);
      });
    }

    if (btnClearCapture) {
      btnClearCapture.addEventListener('click', function () {
        resetCapture();
      });
    }

    if (captureDropzone && captureInput) {
      ['dragenter', 'dragover'].forEach((eventName) => {
        captureDropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          e.stopPropagation();
          captureDropzone.classList.add('dragover');
        });
      });

      ['dragleave', 'drop'].forEach((eventName) => {
        captureDropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          e.stopPropagation();
          captureDropzone.classList.remove('dragover');
        });
      });

      captureDropzone.addEventListener('drop', (e) => {
        const files = e.dataTransfer && e.dataTransfer.files;
        if (files && files.length > 0) {
          captureInput.files = files;
          handleCaptureFile(files[0]);
        }
      });
    }
  </script>
</body>
</html>