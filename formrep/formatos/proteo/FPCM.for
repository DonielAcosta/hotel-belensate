<?php
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$tipo_ver = '';

//Para encabezado
$sel=array('a.numero','a.fecha','a.nombre AS cliente','a.rifci','CONCAT_WS(\'\',TRIM(b.dire11),b.dire12) AS direc'
,'b.ciudad1 AS ciudad','c.nombre AS zona','b.telefono','a.contrib','d.modelo','a.anho','a.color','a.tasa1','a.nrocuotas2'
,'a.seguro','a.ingreso6 AS mseguro','a.prestamo3','a.flat','a.ingreso8 AS mflat','a.ingreso5 AS mfina'
,'a.ingreso7 AS mtitulo','a.ingreso2','a.inicial','a.contado1 AS minicial','a.totinteres','d.descrip','a.importe1','d.ficha'
,'e.nombre AS nombrev','e.telefono AS telefonov','e.email AS emailv','a.impuesto1','a.reteiva2','a.montoreteiva2'
,'a.igt','a.montoigt','a.facgastos','f.porcadmon','a.impuesto2','a.reteiva','a.montoreteiva','a.igt2','a.montoigt2'
,'ROUND(a.impuesto1-a.montoreteiva2,2) diff1', 'ROUND(a.facgastos+a.impuesto2-a.montoreteiva-a.montoislr,2) diff2'
,'ROUND(a.importe1+(a.impuesto1-a.montoreteiva2)+a.montoigt+(a.impuesto2-a.montoreteiva)+a.montoigt2+a.ingreso7+a.ingreso2+a.mflat+a.mseguro,2) totanegocia'
,'ROUND((a.importe1+(a.impuesto1-a.montoreteiva2)+a.montoigt+(a.facgastos+a.impuesto2-a.montoreteiva)+a.montoigt2+a.ingreso7+a.ingreso2+a.mflat+a.mseguro),2)-a.contado1 diff3'
,'ROUND((a.importe1+(a.impuesto1-a.montoreteiva2)+a.montoigt+(a.facgastos+a.impuesto2-a.montoreteiva)+a.montoigt2+a.ingreso7+a.ingreso2+a.mflat+a.mseguro-a.montoislr),2) sumtota'
,'a.ccobranza','ROUND(a.nrocuotas2*a.ccobranza,2) totcobra','a.montoislr','a.reteislr');
$this->db->select($sel);
$this->db->from('fpcm  AS a');
$this->db->join('scli  AS b','a.cod_cli=b.cliente' ,'left');
$this->db->join('zona  AS c','b.zona=c.codigo' ,'left');
$this->db->join('sinv  AS d','a.codigoa=d.codigo' ,'left');
$this->db->join('vend  AS e','a.vend=e.vendedor' ,'left');
$this->db->join('cfpcm AS f','a.codigoa=f.codigoa');
$this->db->where('a.id', $id);

$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_1->row();

$numero		= htmlspecialchars(trim($row->numero));
$hfecha		= dbdate_to_human($row->fecha);
$cliente	= $this->us_ascii2html($row->cliente);
$rifci		= $this->us_ascii2html($row->rifci);
$direc		= $this->us_ascii2html($row->direc);
$telef		= $this->us_ascii2html($row->telefono);
$ciudad		= $this->us_ascii2html($row->ciudad);
$zona		= $this->us_ascii2html($row->zona);
$contrib	= trim($row->contrib);
$modelo		= $this->us_ascii2html($row->modelo);
$anho		= trim($row->anho);
$color		= $this->us_ascii2html($row->color);
$nrocuotas2	= $row->nrocuotas2;
$tasa1		= nformat($row->tasa1,0);
$seguro		= nformat($row->seguro,0);
$mseguro	= nformat($row->mseguro,2);
$prestamo3	= nformat($row->prestamo3,2);
$flat		= nformat($row->flat,2);
$mflat		= nformat($row->mflat,2);
$mfina		= nformat($row->mfina,2);
$mtitulo	= nformat($row->mtitulo+$row->ingreso2,2);
$inicial	= nformat($row->inicial,2);
$minicial	= nformat($row->minicial,2);
$interes	= nformat($row->totinteres,2);
$importe1	= nformat($row->importe1,2);
$descrip	= $this->us_ascii2html($row->descrip);
$ficha		= $this->us_ascii2html($row->ficha);
$nombrev	= $this->us_ascii2html($row->nombrev);
$telefonov	= $this->us_ascii2html($row->telefonov);
$emailv		= $this->us_ascii2html($row->emailv);
$impuesto1	= nformat($row->impuesto1,2);
$reteiva2	= nformat($row->reteiva2,0);
$montorete2	= nformat($row->montoreteiva2,2);
$igt		= nformat($row->igt,0);
$montoigt	= nformat($row->montoigt,2);
$facgastos	= nformat($row->facgastos,2);
$porcadmon	= nformat($row->porcadmon,2);
$impuesto2	= nformat($row->impuesto2,2);
$reteiva	= nformat($row->reteiva,0);
$montorete	= nformat($row->montoreteiva,2);
$igt2		= nformat($row->igt2,0);
$montoigt2	= nformat($row->montoigt2,2);
$totanegocia= nformat($row->totanegocia,2);
$diff1		= nformat($row->diff1);
$diff2		= nformat($row->diff2);
$diff3		= nformat($row->diff3);
$sumtota	= nformat($row->sumtota);
$ccobranza	= nformat($row->ccobranza);
$totcobra	= nformat($row->totcobra);
$montoislr	= nformat($row->montoislr);
$reteislr	= nformat($row->reteislr,0);

if($contrib!='E'){
   $contri = 'CONTRIBUYENTE ORDINARIO';
}else{
   $contri = 'CONTRIBUYENTE ESPECIAL';
}
//Fin para encabezado

//Consulta contado o financiado
$sel=array('numero');
$this->db->select($sel);
$this->db->from('itfpcm');
$this->db->where('numero', $numero);

$mSQL_3 = $this->db->get();

if($mSQL_3->num_rows()>0){
	$tipo = 'F';
}else{
	#$tipo = 'C';
	$tipo = 'F';
    $tipo_ver = 'C';
}
//Fin consulta contado o financiado

//Monto cuota mensual
$sel=array('girocobro');
$this->db->select($sel);
$this->db->from('itfpcm');
$this->db->where('numero', $numero);
$this->db->order_by('nrocuota', 'DESC');

$mSQL_4 = $this->db->get();
$row 	= $mSQL_4->row();

if($mSQL_4->num_rows()>0){
	$mcuota = floatval($row->girocobro);
}else{
	$mcuota = 0;
}
//Fin monto cuota mensual

//Para detalle financiado
if($tipo=='F'){
   	$sel=array('girocobro');
	$this->db->select($sel);
	$this->db->from('itfpcm');
	$this->db->where('numero', $numero);
   	$this->db->where('especial >', 0);
	$this->db->order_by('nrocuota', 'DESC');
   
   	$mSQL_5 = $this->db->get();
	$itrowf	= $mSQL_5->row();
}
//Fin para detalle financiado

//Para detalle contado
if($tipo=='C'){
	$sel=array('vehiculo AS descrip','ingreso1 AS tota');
	$this->db->select($sel);
	$this->db->from('fpcm');
	$this->db->where('numero', $numero);
	$query1 = $this->db->_compile_select();
	$this->db->_reset_select();

	$sel=array('codigo1 AS descrip','ingreso2 AS tota');
	$this->db->select($sel);
	$this->db->from('fpcm');
	$this->db->where('numero', $numero);
	$query2 = $this->db->_compile_select();
	$this->db->_reset_select();

	$sel=array('codigo3 AS descrip','ingreso7 AS tota');
	$this->db->select($sel);
	$this->db->from('fpcm');
	$this->db->where('numero', $numero);
	$query3 = $this->db->_compile_select();
	$this->db->_reset_select();

	$sel=array('ingreso5 AS tota');
	$this->db->select('"FINA" AS descrip', FALSE);
	$this->db->select($sel);
	$this->db->from('fpcm');
	$this->db->where('numero', $numero);
	$query4 = $this->db->_compile_select();
	$this->db->_reset_select();

	$sel=array('impuesto1 AS tota');
	$this->db->select('"IVA" AS descrip', FALSE);
	$this->db->select($sel);
	$this->db->from('fpcm');
	$this->db->where('numero', $numero);
	$query5 = $this->db->_compile_select();
	$this->db->_reset_select();

	$sel=array('ingreso4 AS tota');
	$this->db->select('"IGTF" AS descrip', FALSE);
	$this->db->select($sel);
	$this->db->from('fpcm');
	$this->db->where('numero', $numero);
	$query6 = $this->db->_compile_select();
	$this->db->_reset_select();

	$final_query = $query1 . ' UNION ALL ' . $query2. ' UNION ALL ' . $query3. ' UNION ALL ' . $query4. ' UNION ALL ' . $query5. ' UNION ALL ' . $query6;
	$qquery = $this->db->query($final_query);
}
//Fin para detalle

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Deposito <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body style="margin-left: 30px; margin-right: 30px;">

<?php //$this->incluir('X_CINTILLO'); ?>

<div style="width: 100%; text-align:center;">
	<table style="width: 100%;border-collapse: collapse;" border=0>
		<tr>
			<td style='width:33%;text-align: left;'><img src="images/dft.png" alt="none" width="50" height="30"></td>
			<td style='width:33%;text-align: center;'><img src="images/mack.png" alt="none" width="50" height="30"></td>
			<td style='width:33%;text-align: right;'><img src="images/don.png" alt="none" width="120" height="30"></td>
		</tr>
	</table>
</div>
<br>
<div style="width: 100%; text-align:center;">
	<table  class="header">
		<tr>
			<td valign='bottom'><h1 style="text-align: left">PROPUESTA COMERCIAL No. <?php echo $numero; ?></h1></td>
			<td valign='bottom'><h1 style="text-align: right">Fecha: <?php echo $hfecha; ?></h1></td>
		</tr>
	</table>
</div>
<div style="width: 100%; text-align:center; margin-bottom: 10px;">
    <table style="width: 90%; margin: 0 auto; border-collapse: collapse; font-family: sans-serif; font-size: 7pt; border: 1px solid #ccc; line-height: 1;" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td colspan="4" style="background: #f2f2f2; border-bottom: 1px solid #ccc; font-weight: bold; padding: 2px 5px;">Se&ntilde;ores:</td>
        </tr>
        <tr>
            <td style="width: 10%; padding: 1px 3px; font-weight: bold;">Cliente:</td>
            <td style="width: 50%; padding: 1px 3px;"><?php echo $cliente; ?></td>
            <td style="width: 15%; padding: 1px 3px; font-weight: bold;">RIF/CI:</td>
            <td style="width: 25%; padding: 1px 3px;"><?php echo $rifci; ?></td>
        </tr>
        <tr>
            <td style="padding: 1px 3px; font-weight: bold;">Direcc:</td>
            <td style="padding: 1px 3px;"><?php echo $direc; ?></td>
            <td style="padding: 1px 3px; font-weight: bold;">Tel&eacute;fono:</td>
            <td style="padding: 1px 3px;"><?php echo $telef; ?></td>
        </tr>
        <tr>
            <td style="padding: 1px 3px; font-weight: bold;">Ciudad:</td>
            <td style="padding: 1px 3px;"><?php echo $ciudad; ?></td>
            <td style="padding: 1px 3px; font-weight: bold;">Zona:</td>
            <td style="padding: 1px 3px;"><?php echo $zona; ?></td>
        </tr>

        <tr>
            <td colspan="4" style="background: #f2f2f2; border-top: 1px solid #ccc; border-bottom: 1px solid #ccc; font-weight: bold; padding: 2px 5px;">En atenci&oacute;n a lo solicitado:</td>
        </tr>
        <tr>
            <td style="padding: 1px 3px; font-weight: bold;">Contribuyente:</td>
            <td style="padding: 1px 3px;" colspan="3"><?php echo $contri; ?></td>
        </tr>
        <tr>
            <td style="padding: 1px 3px; font-weight: bold;">Veh&iacute;culo:</td>
            <td style="padding: 1px 3px;"><?php echo "DONGFENG - " . $modelo; ?></td>
            <td style="padding: 1px 3px; font-weight: bold;">A&ntilde;o:</td>
            <td style="padding: 1px 3px;"><?php echo $anho; ?></td>
        </tr>
        <tr>
            <td style="padding: 1px 3px; font-weight: bold;">Descrip:</td>
            <td style="padding: 1px 3px;" colspan="3"><?php echo $descrip; ?></td>
        </tr>
        <tr>
            <td style="padding: 1px 3px; font-weight: bold;">Color:</td>
            <td style="padding: 1px 3px;"><?php echo $color; ?></td>
            <td style="padding: 1px 3px; font-weight: bold; border-left: 1px solid #ccc;">PRECIO:</td>
            <td style="padding: 1px 3px; font-weight: bold; font-size: 8pt;"><?php echo '$'.$importe1; ?></td>
        </tr>
    </table>
</div>
<br><?php
if($tipo=='C'){?>
<div style="width: 100%; text-align:center;">
	<table align='center' style="background: #FFFFFF;width: 90%; font-size: 8pt;border-collapse: collapse;" border="0" cellspacing='1' cellpadding='1'>
		<tr>
		   <th style="text-align: center;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;">Descripci&oacute;n</th>
		   <th style="text-align: center;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;">Cantidad</th>
		   <th style="text-align: center;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;">Precio Unitario $</th>
		   <th style="text-align: center;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;">Total $</th>
		</tr><?php
		if($qquery->num_rows()>0){
		   	$suma = 0;
			foreach($qquery->result() as $itrow){
			   	$total 	= floatval($itrow->tota);
			   	$suma	= floatval($suma+$total);
				if($itrow->descrip=='SETRA'){
	   				$descrip = 'Placa (Setra)';
			   	}elseif($itrow->descrip=='TITU'){
	   				$descrip = 'Tr&aacute;mite de T&iacute;tulo';
				}elseif($itrow->descrip=='FINA'){
	   				$descrip = 'GASTOS ADMINISTRATIVOS';
				}elseif($itrow->descrip=='IVA'){
	   				$descrip = 'I.V.A.(16%)';
				}elseif($itrow->descrip=='IGTF'){
	   				$descrip = 'I.G.T.F.';
				}else{
	   				$descrip = trim($itrow->descrip);
				}?>
   				<tr>
					<td style="text-align: left;border: 1px outset #C7B9B9;"><?php echo $descrip; ?></td>
				   	<td style="text-align: center;border: 1px outset #C7B9B9;">1,00</td>
					<td style="text-align: right;border: 1px outset #C7B9B9;"><?php echo '$'.nformat($itrow->tota,2); ?></td>
				   	<td style="text-align: right;border: 1px outset #C7B9B9;"><?php echo '$'.nformat($itrow->tota,2); ?></td>
				</tr><?php
			}?>
		   		<tr>
		   			<td style="text-align: center;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;">Total Precio de Contado</td>
		   			<td style="text-align: center;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;">1</td>
		   			<td style="text-align: right;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;"><?php echo '$'.nformat($suma,2); ?></td>
		   			<td style="text-align: right;font-weight: bold;border: 1px outset #C7B9B9;background: #D9D9D9;font-size: 12pt;"><?php echo '$'.nformat($suma,2); ?></td>
				</tr><?php
		}?>
	</table>
</div> <?php
}
if($tipo=='F'){?>
<div style="width: 100%; text-align:center;">
	<table align='center' style="background: #FFFFFF; width: 90%; margin: 0 auto; font-size: 8pt; border-collapse: collapse; table-layout: fixed;" border="0" cellspacing='1' cellpadding='1'>
		<tr>
			<td colspan="5" style="background: #D9D9D9;border: 1px outset #000000;text-align: center;font-size: 12pt;font-weight: bold;">DETALLE DE LA NEGOCIACI&Oacute;N</td>
	   	</tr>
	   	<tr>
			<td style="background: #F2F2F2;border: 1px outset #000000;width: 15%;text-align: center;font-size: 7pt;font-weight: bold;">Cant.</td>
		   	<td colspan='2' style="background: #F2F2F2;border: 1px outset #000000;width: 60%;text-align: center;font-size: 7pt;font-weight: bold;">Descripci&oacute;n</td>
		   	<td style="background: #F2F2F2;border: 1px outset #000000;width: 10%;text-align: center;font-size: 7pt;font-weight: bold;">Precio</td>
		   	<td style="background: #F2F2F2;border: 1px outset #000000;width: 15%;text-align: center;font-size: 7pt;font-weight: bold;">Importe</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">1</td>
		   	<td colspan='2' style="border: 1px outset #000000;text-align: left;  font-size: 10pt;font-weight: bold;">Valor del Veh&iacute;culo</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$importe1; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;font-weight: bold;"><?php echo '$'.$importe1; ?></td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">&nbsp;</td>
		   	<td style="border: 1px outset #000000;text-align: left;  font-size: 7pt;font-weight: bold;">Impuesto al Valor Agregado</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;width: 60px;"><?php echo '$'.$impuesto1; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
		    <td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">&nbsp;</td>
		   <td style="border: 1px outset #000000;text-align: left;   font-size: 7pt;"><u>Menos:</u> Retenci&oacute;n I.V.A. <?php echo $reteiva2.'%' ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;width: 60px;">-</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$montorete2; ?></td>
		    <td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$diff1; ?></td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;"></td>
		   	<td colspan='2' style="border: 1px outset #000000;text-align: left;  font-size: 9pt;">Percepci&oacute;n I.G.T.F. <?php echo $igt.'%' ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$montoigt; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$montoigt; ?></td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;"><?php echo $porcadmon.'%'; ?></td>
		   	<td style="border: 1px outset #000000;text-align: left;  font-size: 9pt;font-weight: bold;"><u>GASTOS ADMINISTRATIVOS</u></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;width: 60px;"><?php echo '$'.$facgastos; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
		    <td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">&nbsp;</td>
		   	<td style="border: 1px outset #000000;text-align: left;  font-size: 7pt;font-weight: bold;"><u>Impuesto al Valor Agregado</u></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;width: 60px;"><?php echo '$'.$impuesto2; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
		    <td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">&nbsp;</td>
		   <td style="border: 1px outset #000000;text-align: left;   font-size: 7pt;"><u>Menos:</u> Retenci&oacute;n I.S.L.R. <?php echo $reteislr.'%' ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;width: 60px;">-</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$montoislr; ?></td>
		    <td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">&nbsp;</td>
		   <td style="border: 1px outset #000000;text-align: left;   font-size: 7pt;"><u>Menos:</u> Retenci&oacute;n I.V.A. <?php echo $reteiva.'%' ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;width: 60px;">-</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$montorete; ?></td>
		    <td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$diff2; ?></td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;"></td>
		   	<td colspan='2' style="border: 1px outset #000000;text-align: left;  font-size: 9pt;">Percepci&oacute;n I.G.T.F. <?php echo $igt2.'%' ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;">&nbsp;</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$montoigt2; ?></td>
	   	</tr>
	   	<tr>
		   	<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">1</td>
			<td colspan='2' style="border: 1px outset #000000;text-align: left; font-size: 7pt;">Tr&aacute;mite T&iacute;tulo y SETRA</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$mtitulo; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$mtitulo; ?></td>
	   	</tr>
	   	<tr>
		   	<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;">1</td>
			<td colspan='2' style="border: 1px outset #000000;text-align: left;  font-size: 7pt;">Comisi&oacute;n Flat <?php echo $flat.'%'; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$mflat; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$mflat; ?></td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;"><?php echo $seguro.'%'; ?></td>
		   	<td style="border: 1px outset #000000;text-align: left;  font-size: 7pt;">Seguro veh&iacute;cular</td>
		   	<td style="border: 1px outset #000000;text-align: center;font-size: 7pt;width: 100px;">Vigencia <?php echo $nrocuotas2.' meses' ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$mseguro; ?></td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 7pt;"><?php echo '$'.$mseguro; ?></td>
	   	</tr>
	   	<tr>
			<td colspan="4" style="background: #D9D9D9;border: 1px outset #000000;text-align: center;font-size: 10pt;font-weight: bold;">Total Negociaci&oacute;n</td>
		   	<td style="background: #D9D9D9;border: 1px outset #000000;text-align: right;font-size: 10pt;font-weight: bold;"><?php echo '$'.$sumtota; ?></td>
	   	</tr>
	   	<?php
		if($tipo_ver != 'C'){ ?>
	   	<tr>
			<td colspan="5" style="background: #EEECE0;border: 1px outset #000000;text-align: center;font-size: 11pt;font-weight: bold;">Modalidad y Forma de Pago</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 9pt;">Inicial</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 9pt;font-weight: bold;"><?php echo '$'.$minicial; ?></td>
		   	<td colspan='2' style="border: 1px outset #000000;text-align: center; font-size: 9pt;">Monto a Financiar</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 9pt;font-weight: bold;"><?php echo '$'.$diff3; ?></td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 9pt;">C. Cobranza</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 9pt;font-weight: bold;"><?php echo '$'.$ccobranza; ?></td>
		   	<td colspan='2' style="border: 1px outset #000000;text-align: center; font-size: 9pt;">Total (Por <?php echo $nrocuotas2; ?> cuotas)</td>
		   	<td style="border: 1px outset #000000;text-align: right; font-size: 9pt;font-weight: bold;"><?php echo '$'.$totcobra; ?></td>
	   	</tr>
	   	<tr>
			<td colspan="5" style="background: #EEECE0;border: 1px outset #000000;text-align: center;font-size: 11pt;font-weight: bold;">Financiamiento</td>
	   	</tr>
	   	<tr>
			<td style="border: 1px outset #000000;text-align: center;font-size: 9pt;">Plazo Meses</td>
		   	<td style="border: 1px outset #000000;text-align: center; font-size: 9pt;font-weight: bold;"><?php echo $nrocuotas2; ?></td>
		   	<td colspan='2' style="border: 1px outset #000000;text-align: center; font-size: 9pt;">Tasa de Interes</td>
		   	<td style="border: 1px outset #000000;text-align: center; font-size: 9pt;font-weight: bold;"><?php echo $tasa1.'%'; ?></td>
	   	</tr>
	   	<tr>
			<td colspan="5" style="background: #EEECE0;border: 1px outset #000000;text-align: center;font-size: 11pt;font-weight: bold;">Financiamiento - Cuotas</td>
	   	</tr>	
	   	<?php
		if($mSQL_5->num_rows()>0){
		   	$j=1;
			foreach($mSQL_5->result() as $itrowf){ ?>
				<tr>
					<td colspan="3" style="border: 1px outset #000000;text-align: center;font-size: 8pt;font-weight: bold;">Cuota Especial (incluye intereses y gastos de cobranza)</td>
		   			<td style="border: 1px outset #000000;text-align: center;font-size: 8pt;font-weight: bold;"><?php echo ' '.$j; ?></td>
		   			<td style="border: 1px outset #000000;text-align: center;font-size: 8pt;font-weight: bold;"><?php echo '$'.nformat($itrowf->girocobro,2); ?></td>
	   			</tr> <?php
				$j++;
			}
		}?>
	   	<tr>
			<td colspan='3' style="border: 1px outset #000000;text-align: center;font-size: 8pt;font-weight: bold;">Cuotas Mensuales Fijas (incluye intereses y gastos de cobranza)</td>
		   	<td style="border: 1px outset #000000;text-align: center;font-size: 8pt;font-weight: bold;"><?php echo $nrocuotas2-$mSQL_5->num_rows; ?></td>
		   	<td style="border: 1px outset #000000;text-align: center;font-size: 8pt;font-weight: bold;"><?php echo '$'.nformat($mcuota,2); ?></td>
	   	</tr>
	   	<tr>
			<td colspan="4" style="background: #D9D9D9;border: 1px outset #000000;text-align: center;font-size: 10pt;font-weight: bold;">Intereses por Financiamiento</td>
		   	<td style="background: #D9D9D9;border: 1px outset #000000;text-align: right;font-size: 10pt;font-weight: bold;"><?php echo '$'.$interes; ?></td>
	   	</tr>
	   <?php } ?>
   </table>
</div><?php
}?>
<br>
<div style="width: 100%; text-align:center;">
	<table align='center' style="width: 90%; font-size: 8pt;" border="0" cellspacing='0' cellpadding='0'>
	   <tr>
			<td style="text-align: left;font-weight: bold;">Observaciones:</td>
	   </tr>
	   <!--
	   <tr>
		  	<td><ul style="list-style-type: square;">
				<li>Precio sujeto a modificaci&oacute;n de cambiar las condiciones arancelarias e impositivas</li>
			   	<li>Disponibilidad para entrega inmediata</li>
			   	<li>Validez de la oferta cinco (5) d&iacute;as</li>
			   	<li>Garantía: 200.000 Km &oacute; 2 a&ntilde;os en tren motriz</li>
			   	<li>Sujetos a Impuestos de Ley: IVA, IGTF y Placas</li>
			   	<li>Garant&iacute;a del sistema de inyecci&oacute;n de combustible: 100.000 Km, 12 meses &oacute;
				2.000 horas, lo que ocurra primero (comprando filtros + trampa de agua Dongfeng)
				/ Inyectores y bomba gratis en caso de falla.</li>
			   	<li>Las cuotas incluyen los gastos de cobranza, los cuales ser&aacute;n exonerados si se pagan a tiempo.</li>
			</ul></td>
	   </tr>
	   -->
	   <tr>
		  	<td><?php echo $ficha; ?></td>
	   </tr>
	   <tr><td>&nbsp;</td></tr>
	   <tr><td>&nbsp;</td></tr>
	   	<tr>
			<td>Sin otro particular a que hacer referencia queda de usted.</td>
	   </td>
   		<tr><td>&nbsp;</td></tr>
   		<tr>
			<td>Atentamente,</td>
	   	</td>
   	</table>
</div>
<br><?php /*
if($tipo=='C'){?>
<div style="width: 100%; text-align:center;">
	<table style="width: 100%;border-collapse: collapse;margin-left: 30px;" border=0>
		<tr>
			<td style='width:100%;text-align: left;'><img src="images/piefinancia.png" alt="none" width="600" height="100"></td>
		</tr>
	</table>
</div><?php
} */
//if($tipo=='F'){?>
<div style="width: 100%; text-align:center;">
	<table style="width: 100%;border-collapse: collapse;margin-left: 30px;" border=0>
	   	<tr>
			<td style='width:20%;text-align: left;'><img src="images/dft.png" alt="none" width="100" height="90"></td>
		   	<td>
		   		<table border=0>
					<tr>
					   <td style="font-size: 7pt;font-weight: bold;"><?php echo $nombrev; ?></td>
				   	</tr>
				   	<tr>
					   <td style="font-size: 7pt;">Asesor de Ventas</td>
				   	</tr>
				    <tr>
					   <td style="font-size: 7pt;"><?php echo $telefonov; ?></td>
				   	</tr>
				   	<tr>
					   <td style="font-size: 7pt;"><?php echo $emailv; ?></td>
				   	</tr>
				   	<tr>
					   <td style="font-size: 7pt;">Av. Rotaria con carretera 5, esquina Edif. MACK-</td>
					</tr>
				   	<tr>
					   <td style="font-size: 7pt;">VOLVO. Piso PB. Local SN sector La Concordia</td>
				   	</tr>
				   	<tr>
					   <td style="font-size: 7pt;">San Cristobal, Estado T&aacute;chira</td>
		   			</tr>
			   	</table>
		   	</td>
	   	</tr>
	</table>
</div><?php
//}?>
<!--
<div>
	<table width="100%" style="border-collapse: collapse;" >
		<tr>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom"><br><br><br>Recibido por:</td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">C.I.:        </td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">Fecha:       </td>
		</tr>
		<tr>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom"><br><br><br>Elaborado por:</td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">Autor&iacute;a:</td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">Autorizado por:</td>
		</tr>
	</table>
</div>
-->
</body>
</html>
