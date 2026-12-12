<?php
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$tipo_ver = '';

# Para encabezado
$sel=array('fecha','cliente','numero','rifci','propuesta','IF(accion = "B","BAJAR MONTO DE CADA CUOTA","DISMINUIR NO. CUOTAS") accion'
,'importe_amortiza','cuotas_pend','tasa','cobranza','monto_cuotas','deuda_pend','intereses_giros','comi_giros'
,'saldo_presta','transac');
$this->db->select($sel);
$this->db->from('fpcr');
$this->db->where('id', $id);

$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_1->row();

$hfecha			= dbdate_to_human($row->fecha);
$cliente		= $this->us_ascii2html($row->cliente);
$numero			= htmlspecialchars(trim($row->numero));
$rifci			= $this->us_ascii2html($row->rifci);
$propuesta		= trim($row->propuesta);
$accion			= $this->us_ascii2html($row->accion);
$importe		= nformat($row->importe_amortiza, 2);
$cuotas_pend	= trim($row->cuotas_pend);
$tasa			= trim($row->tasa);
$cobranza		= nformat($row->cobranza, 2);
$monto_cuotas	= nformat($row->monto_cuotas, 2);
$deuda_pend		= nformat($row->deuda_pend, 2);
$intereses_giros= nformat($row->intereses_giros, 2);
$comi_giros		= nformat($row->comi_giros, 2);
$saldo_presta	= nformat($row->saldo_presta, 2);
$transac		= trim($row->transac);

# Para detalle de amortizacion
$sel=array('*');
$this->db->select($sel);
$this->db->from('fpcrc');
$this->db->where('numero', $numero);
$this->db->where('abonar >', 0);
$this->db->order_by('nro', 'ASC');
$mSQL_2 = $this->db->get();

if($mSQL_2->num_rows()==0) show_error('Registro no encontrado');

# Para totales de detalle de amortizacion
$this->db->select_sum('saldo');
$this->db->select_sum('abonar');
$this->db->select_sum('admon');
$this->db->select_sum('dcto');
$this->db->select_sum('neto');
$this->db->from('fpcrc');
$this->db->where('numero', $numero);
$this->db->where('abonar >', 0);
$mSQL_3 = $this->db->get();

if($mSQL_3->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_3->row();

$tsaldo	= nformat($row->saldo, 2);
$tabonar= nformat($row->abonar, 2);
$tadmon	= nformat($row->admon, 2);
$tdcto	= nformat($row->dcto, 2);
$tneto	= nformat($row->neto, 2);

# Para detalle de reestructuracion
$sel=array('*');
$this->db->select($sel);
$this->db->from('itfpcr');
$this->db->where('numero', $numero);
$this->db->where('amortiza >', 0);
$this->db->order_by('nrocuota', 'ASC');
$mSQL_4 = $this->db->get();

if($mSQL_4->num_rows()==0) show_error('Registro no encontrado');

# Para totales de detalle de reestructuracion
$this->db->select_sum('cuota');
$this->db->select_sum('interes');
$this->db->select_sum('amortiza');
$this->db->select_sum('capital_final');
$this->db->select_sum('giro_cobro');
$this->db->from('itfpcr');
$this->db->where('numero', $numero);
$this->db->where('amortiza >', 0);
$mSQL_5 = $this->db->get();

if($mSQL_5->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_5->row();

$totcuota			= nformat($row->cuota, 2);
$totinteres			= nformat($row->interes, 2);
$totamortiza		= nformat($row->amortiza, 2);
$totcapital_final	= nformat($row->capital_final, 2);
$totgiro_cobro		= nformat($row->giro_cobro, 2);

# Para formas de pago
$sel=array('a.tipo','a.monto','a.num_ref','a.fecha','a.cambio', 'a.moneda', 'a.montod' ,"
IF(a.tipo='NC' OR a.tipo='DE', (SELECT banco FROM banc WHERE a.banco=codbanc),
(SELECT nomb_banc FROM tban WHERE a.banco=cod_banc))AS banco",
'(a.monto - a.igtf) AS abono_cliente', 'a.igtf',
'IF(a.tipo = \'RD\', \'REDONDEO\', (SELECT nombre FROM tarjeta WHERE a.tipo = tipo)) AS descrip');
$this->db->select($sel);
$this->db->from('sfpa AS a');
//$this->db->join('tban AS b','a.banco=b.cod_banc','left');
$this->db->where('a.transac',$transac);
$detalle2 = $this->db->get();

if($detalle2->num_rows()==0) show_error('Registro no encontrado');

# Para totales de formas de pago
$this->db->select_sum('montod');
$this->db->from('sfpa AS a');
$this->db->where('a.transac',$transac);
$mSQL_6 = $this->db->get();

if($mSQL_6->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_6->row();

$totsfpamontod = nformat($row->montod, 2);

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Deposito <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >

<style>
    @page {
        margin: 15mm 15mm 20mm 15mm;
    }

    body {
        font-family: Arial, sans-serif;
    }

    /* Pie de página fijo para Dompdf */
    footer {
        position: fixed;
        bottom: -15mm;
        left: 0px;
        right: 0px;
        height: 15mm;
        text-align: right;
        font-size: 9pt;
        color: #444444;
    }

    /* Contador dinámico de páginas nativo de Dompdf mediante CSS */
    .pagenum:before {
        content: counter(page);
    }
    
    .pagecount:before {
        content: counter(pages);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        page-break-inside: auto;
    }

    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    thead {
        display: table-header-group;
    }

    tfoot {
        display: table-footer-group;
    }
</style>
</head>
<body style="margin-left: 15px; margin-right: 15px;">

<!-- PIE DE PÁGINA (Dompdf lo repite automáticamente en todas las páginas) -->
<footer>
    P&aacute;gina <span class="pagenum"></span>
</footer>

<!-- BLOQUE PRINCIPAL DE INFORMACIÓN DE CLIENTE -->
<div style="width: 100%; text-align:center;">
    <table style="width: 100%; border-collapse: collapse;" border="0" cellspacing='2' cellpadding='3'>
        <tr>
            <td style="width:60%; text-align: center; border: 1px solid #BFBFBF; background: #7F7F7F; color: #FFFFFF; font-weight: bold; font-size: 14pt;" colspan="3" rowspan="2">
                Reestructuraci&oacute;n de Cr&eacute;dito
            </td>
            <td style="width:40%; text-align: center; border: 1px solid #BFBFBF;" colspan="2">
                <img src="images/dft.png" alt="none" width="130" height="50">
            </td>
        </tr>
        <tr>
            <td style="width:15%; text-align: right; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Fecha</td>
            <td style="width:25%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; color: #A52A2A; font-weight: bold;"><?php echo $hfecha; ?></td>
        </tr>
        <tr>
            <td style="width:20%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Cliente</td>
            <td style="width:20%; text-align: left; border: 1px solid #BFBFBF; font-size: 9pt;" colspan = '2'><?php echo $cliente; ?></td>
            <td style="width:20%; text-align: right; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Nro</td>
            <td style="width:20%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; color: #FF0000; font-weight: bold;"><?php echo $numero; ?></td>
        </tr>
        <tr>
            <td style="width:20%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">RIF</td>
            <td style="width:20%; text-align: left; border: 1px solid #BFBFBF; font-size: 9pt;" colspan = '2'><?php echo $rifci; ?></td>
            <td style="width:20%; text-align: right; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Propuesta</td>
            <td style="width:20%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $propuesta; ?></td>
        </tr>
        <tr>
            <td style="width:20%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Acci&oacute;n</td>
            <td style="width:20%; text-align: left; border: 1px solid #BFBFBF; font-size: 9pt;" colspan = '2'><?php echo $accion; ?></td>
            <td style="width:20%; text-align: right; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Importe USD</td>
            <td style="width:20%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold;"><?php echo $importe; ?></td>
        </tr>
    </table>
</div>
<br>

<!-- CONDICIONES PREVIAS -->
<div style="width: 100%; text-align:center;">
    <table style="width: 100%; border-collapse: collapse;" border="0" cellspacing='2' cellpadding='3'>
        <thead>
            <tr>
                <td style="width:100%; text-align: left; border: 0px solid #BFBFBF; font-weight: bold; font-size: 11pt; color: #3A5C7E;" colspan = '8'>
                    Condiciones Previas
                </td>
            </tr>
            <tr>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Cuotas Pendientes</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Tasa de Inter&eacute;s</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Gastos Cobranza</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Monto Cuotas</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Deuda Pendiente</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Intereses en Giros</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Comisi&oacute;n en Giros</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Saldo del Prestamo</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; color: #2E455D;"><?php echo $cuotas_pend; ?></td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $tasa.'%'; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $cobranza; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $monto_cuotas; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $deuda_pend; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $intereses_giros; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $comi_giros; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; color: #2E455D;"><?php echo $saldo_presta; ?></td>
            </tr>
        </tbody>
    </table>
</div>
<br>

<!-- DETALLE DE AMORTIZACIÓN -->
<div style="width: 100%; text-align:center;">
    <table style="width: 100%; border-collapse: collapse;" border="0" cellspacing='2' cellpadding='3'>
        <thead>
            <tr>
                <td style="width:100%; text-align: left; border: 0px solid #BFBFBF; font-weight: bold; font-size: 11pt; color: #3A5C7E;" colspan = '8'>
                    Detalle de Amortizaci&oacute;n
                </td>
            </tr>
            <tr>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">ITEMS</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">DOCUMENTO</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">VENCE</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">SALDO</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">ABONAR</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">GASTO ADMON</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">DCTO INTERESES</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">PAGO NETO</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mSQL_2->result() as $row) { ?>
                <tr>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->nro); ?></td>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->documento); ?></td>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->vence); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->saldo, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->abonar, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->admon, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->dcto, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->neto, 2); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold;" colspan = '3'>Totales</td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $tsaldo; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $tabonar; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $tadmon; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $tdcto; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $tneto; ?></td>
            </tr>
        </tfoot>
    </table>
</div>
<br>

<!-- DETALLE REESTRUCTURACIÓN DE CRÉDITO -->
<div style="width: 100%; text-align:center;">
    <table style="width: 100%; border-collapse: collapse;" border="0" cellspacing='2' cellpadding='3'>
        <thead>
            <tr>
                <td style="width:100%; text-align: left; border: 0px solid #BFBFBF; font-weight: bold; font-size: 11pt; color: #3A5C7E;" colspan = '8'>
                    Reestructuraci&oacute;n de Cr&eacute;dito
                </td>
            </tr>
            <tr>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">ITEMS</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Capital Inicial</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Cuota</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Inter&eacute;s</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Amort.</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Capital Final</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Gastos Cobranza</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Giro + Cobro</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mSQL_4->result() as $row) { ?>
                <tr>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->nrocuota); ?></td>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->capital_inicial); ?></td>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->cuota); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->interes, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->amortiza, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->capital_final, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo $cobranza; ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->giro_cobro, 2); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold;" colspan = '2'>Totales</td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totcuota; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totinteres; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totamortiza; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totcapital_final; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $comi_giros; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totgiro_cobro; ?></td>
            </tr>
        </tfoot>
    </table>
</div>
<br>
<!-- DETALLE FORMAS DE PAGO -->
<div style="width: 100%; text-align:center;">
    <table style="width: 100%; border-collapse: collapse;" border="0" cellspacing='2' cellpadding='3'>
        <thead>
            <tr>
                <td style="width:100%; text-align: left; border: 0px solid #BFBFBF; font-weight: bold; font-size: 11pt; color: #3A5C7E;" colspan = '8'>
                    Formas de Pago
                </td>
            </tr>
            <tr>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;" colspan='4'>Tipo</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Banco</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">N&uacute;mero</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">monto</td>
                <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-weight: bold; font-size: 9pt; background: #F2F2F2;">Abono cliente</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalle2->result() as $row) { ?>
                <tr>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;" colspan='4'><?php echo trim($row->descrip); ?></td>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->banco); ?></td>
                    <td style="width:12.5%; text-align: center; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo trim($row->num_ref); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->montod, 2); ?></td>
                    <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt;"><?php echo nformat($row->montod, 2); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold;" colspan = '6'>Totales</td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totsfpamontod; ?></td>
                <td style="width:12.5%; text-align: right; border: 1px solid #BFBFBF; font-size: 9pt; font-weight: bold; background: #F2F2F2;"><?php echo $totsfpamontod; ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<br>
<!-- RECIBIDO -->
<div style="width: 100%; text-align:center;">
	<table style="border-collapse: collapse; width: 100%;">
		<tr>
			<td style="width: 47%; border-bottom: 3.2px solid rgb(72, 114, 186); color: rgb(90, 83, 114);">Recibido:</td>
			<td style="width: 21%; border-bottom: 3.2px solid rgb(72, 114, 186); color: rgb(90, 83, 114);">C.I.</td>
			<td style="width: 32%; border-bottom: 3.2px solid rgb(72, 114, 186); color: rgb(90, 83, 114);">Fecha</td>
		</tr>
		<tr>
			<td colspan="3" style="color:rgb(90, 83, 114); font-size:small">(Nombre, firma y sello)</td>
		</tr>
	</table>
</div>
</body>
</html>
