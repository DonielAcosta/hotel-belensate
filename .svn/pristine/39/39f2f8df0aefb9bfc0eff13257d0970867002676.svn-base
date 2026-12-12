<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

if ( $form->tasad->value == 0){
	$form->tasad->value = $this->datasis->tasafecha('','oficial');
}
$modocal  = $this->datasis->traevalor('SINVMODOCAL','Calculo de precio en USD a tasa oficial ');
if ($modocal <> 'N') $modocal = 'S';

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

if($form->_status <> 'show'){ 

?>

<script language="javascript" type="text/javascript">

//Calcula los precios respetando el margen
function calculos(tipo){   //Margen, Base, Precio, costo
	var iva     = parseFloat($("#iva").val());
	var pondd   = parseFloat($("#pondd").val());
	var tasad	= parseFloat($("#tasad").val());
	var preciod = parseFloat($("#preciod1").val());
	var based   = parseFloat($("#based1").val());
	var margen  = parseFloat($("#margen1").val());
	var modocal = '<?php echo $modocal;?>';

	var moneda   = 'USD';
	var npreciod = 0;
	var nbased   = 0;
	var nbase    = 0;
	var nprecio  = 0;
	var tasades  = tasad;
	
	if (isNaN(pondd)){
		pondd = 0;
		$("#pondd").val(pondd);
	}
	var costo    = pondd;
	
	if (isNaN(margen) ){
		margen = 30;
		$("#margen1").val(margen);
	}
	if(margen >= 100){ margen=99.99; }

	if(tipo == 'M'){  // Margen
		based   = roundNumber(costo*100/(100-margen),2);
		preciod = roundNumber(based*(100+iva)/100,2);
	} else if(tipo == 'B'){ // Base
		margen  = roundNumber(100-costo*100/based,2);
		preciod = roundNumber(based*(100+iva)/100,2);
	} else if(tipo == 'P'){ // Precio
		based  = roundNumber(preciod*100/(100+iva),2);
		margen = roundNumber(100-costo*100/based,2);
	} else if(tipo == 'C'){ // Costo
		based   = roundNumber(costo*100/(100-margen),2)
		preciod = roundNumber(based*(100+iva)/100,2);
	}

	if(modocal == 'S'){
		base   = roundNumber(based*tasad,2);
		precio = roundNumber(preciod*tasad,2);
	} else {
		base   = roundNumber(based*tasad,2);
		precio = roundNumber(preciod*tasad,2);
	}

	$("#base1").   val(base);
	$("#precio1"). val(precio);
	$("#based1").  val(based);
	$("#preciod1").val(preciod);
	$("#margen1"). val(margen);
}

</script>
<?php } ?>

<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->activo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->activo->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td class="littletablerow" colspan='3' ><?php echo $form->descrip->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->descrip2->label;  ?></td>
		<td class="littletablerow" colspan='3'  ><?php echo $form->descrip2->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->grupo->label;  ?></td>
		<td class="littletablerow" colspan='3'  ><?php echo $form->grupo->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->zonares->label;  ?></td>
		<td class="littletablerow" colspan='3'  ><?php echo $form->zonares->output; ?></td>
	</tr>
</table>
<br>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->moneda->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->moneda->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tasad->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tasad->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->pondd->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->pondd->output; ?></td>
		<td class="littletablerowth"><?php echo $form->iva->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->iva->output; ?></td>
	</tr>
</table>	
<br>

<table style='width:100%;border-collapse:collapse;' border='1'>
	<caption style='background:#BFBFBF;font-size:14px;'>PRECIOS DE VENTA</caption>
	<tr>
		<th class="littletablerowth">Moneda</th>
		<th class="littletablerowth">Margen</th>
		<th class="littletablerowth">Base  </th>
		<th class="littletablerowth">Precio</th>
	</tr>
	<tr>
		<td class="littletablerow">USD</td>
		<td class="littletablerow"><?php echo $form->margen1->output; ?> </td>
		<td class="littletablerow"><?php echo $form->based1->output; ?>  </td>
		<td class="littletablerow"><?php echo $form->preciod1->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerow">VES   </td>
		<td class="littletablerow">&nbsp;</td>
		<td class="littletablerow"><?php echo $form->base1->output; ?>  </td>
		<td class="littletablerow"><?php echo $form->precio1->output; ?></td>
	</tr>
</table>	


<?php echo $form_end; ?>
