<?php reset($form->_fields); ?>
<?php if(strlen($form->error_string)>0){ ?>
<div class="ui-state-error ui-corner-all" style="padding: 0pt 0.7em;">
<p><span class="ui-icon ui-icon-alert" style="float: left; margin-right: 0.3em;"></span>
	<?php echo $form->error_string; ?>
</p>
</div>
<?php } ?>

<?php echo $form->form_open; ?>

<script type="text/javascript">
//Al escribir en campos de bolivares
function escribebs(obj){
	var nombre = obj.name;
	var tipo   = nombre.substring(nombre.length-2,nombre.length);
	var recibe = parseFloat($('#recibido'+tipo).val());
	var sistem = parseFloat($('#sistema'+tipo).val());
	var difere = roundNumber(recibe-sistem,2);
	$('#diferencia'+tipo+'_val').text(nformat(difere,2));
	totalizaves();
}

//Al escribir en campos de dolares
function escribedo(obj){
	var nombre = obj.name;
	var tipo   = nombre.substring(nombre.length-2,nombre.length);
	var recibe = parseFloat($('#recibidod'+tipo).val());
	var sistem = parseFloat($('#sistemad'+tipo).val());
	var difere = recibe-sistem;
	$('#diferenciad'+tipo+'_val').text(nformat(difere,2));
	totalizausd();
}

//Al escribir en campos de euros
function escribeer(obj){
	var nombre = obj.name;
	var tipo   = nombre.substring(nombre.length-2,nombre.length);
	var recibe = parseFloat($('#recibidod'+tipo).val());
	var sistem = parseFloat($('#sistemad'+tipo).val());
	var difere = recibe-sistem;
	$('#diferenciad'+tipo+'_val').text(nformat(difere,2));
	totalizaeur();
}

//Al escribir en campos de pesos
function escribepe(obj){
	var nombre = obj.name;
	var tipo   = nombre.substring(nombre.length-2,nombre.length);
	var recibe = parseFloat($('#recibidod'+tipo).val());
	var sistem = parseFloat($('#sistemad'+tipo).val());
	var difere = recibe-sistem;
	$('#diferenciad'+tipo+'_val').text(nformat(difere,2));
	totalizacop();
}

//Totaliza los BS
function totalizaves(){
	var arr 	= $('input[name^="recibido"]');
	var difsum  = 0;
	$.each(arr, function(){
		nombre = this.name;
		tipo   = nombre.substring(nombre.length-2,nombre.length);
		moneda = $('#moneda'+tipo).val();

		if(moneda=='VES'){
			dif 	= parseFloat($('#diferencia'+tipo+'_val').text());
			difsum 	= roundNumber(difsum+dif,2);
			$('#tdiferencia_val').text(nformat(difsum,2));
		}

	});
}

//Totaliza los USD
function totalizausd(){
	var arr 	= $('input[name^="recibidod"]');
	var difsum  = 0;
	$.each(arr, function(){
		nombre = this.name;
		tipo   = nombre.substring(nombre.length-2,nombre.length);
		moneda = $('#moneda'+tipo).val();

		if(moneda=='USD'){
			dif 	= parseFloat($('#diferenciad'+tipo+'_val').text());
			difsum 	= difsum+dif;
			$('#ddiferenciad_val').text(nformat(difsum,2));
		}

	});
}

//Totaliza los EURO
function totalizaeur(){
	var arr 	= $('input[name^="recibidod"]');
	var difsum  = 0;
	$.each(arr, function(){
		nombre = this.name;
		tipo   = nombre.substring(nombre.length-2,nombre.length);
		moneda = $('#moneda'+tipo).val();

		if(moneda=='EUR'){
			dif 	= parseFloat($('#diferenciad'+tipo+'_val').text());
			difsum 	= difsum+dif;
			$('#ediferenciad_val').text(nformat(difsum,2));
		}

	});
}

//Totaliza los COP
function totalizacop(){
	var arr 	= $('input[name^="recibidod"]');
	var difsum  = 0;
	$.each(arr, function(){
		nombre = this.name;
		tipo   = nombre.substring(nombre.length-2,nombre.length);
		moneda = $('#moneda'+tipo).val();

		if(moneda=='COP'){
			dif 	= parseFloat($('#diferenciad'+tipo+'_val').text());
			difsum 	= difsum+dif;
			$('#pdiferenciad_val').text(nformat(difsum,2));
		}
	});
}
</script>
<!--p style='text-align:center;font-size:9pt;'>
	Verifique los montos de cierre, en caso de errores puedes ajustarlos, tome en cuenta de que debe estar
	seguro de los mismos antes de hacer el cierre definitivo ya que no podra cambiarlos despu&eacute;s de que este se realice.
</p-->
<?php
	if(isset($nocierre)) echo $nocierre;
?>

<table align='center' width='100%'>
	<tr>
		<td valign='top'>
			<table class="ui-widget ui-widget-content ui-corner-all"  width='100%'>
				<caption style="background:#2E4B77;color:white;">Cierre definitivo de Caja</caption>
				<tr>
					<td class="ui-widget-header">Forma de pago</td>
					<td class="ui-widget-header">Retiros</td>
					<td class="ui-widget-header">Monto seg&uacute;n cajero</td>
					<td class="ui-widget-header">Monto por Sistema</td>
					<td class="ui-widget-header">Diferencia</td>
					<td class="ui-widget-header">Moneda</td>
					
<?php
					$i=0; $to=false;
					foreach($form->_fields as $id=>$obj){
						$aa = floatval($obj->value);
						if($aa < 0){
							$colortext = '#A52A2A';
						}else{
							$colortext = '#235382';
						}
						if($obj->value==='') 
							$color='bgcolor="#ABD0DC"';
						else  
							$color='bgcolor="#EBF2F4"';	
						if(substr($id,0,2)=='x_') continue;
						if($i%5==0){
							if(!empty($color))
								echo "</tr><tr $color >\n";
							else 
								echo "</tr><tr>\n";
							echo "<td style='font-size:10pt;'>".$obj->label."</td>\n";
							$to =! $to;
						}
						echo "<td align='right' style='font-size:10pt;font-family:Verdana,arial'>";
						echo "<font color='$colortext'>".$obj->output." </font>";
						echo "</td>\n";
						$i++;
					}
?>
				</tr>
				<tr>
					<td colspan='6'>
						<table>
							<td>Ventas a cr&eacute;dito:</td>
							<td align='right'><?php echo nformat($credito); ?></td>					
							<td>Cambio de Medios:</td>
							<td align='right'><?php echo nformat($cc); ?></td>
							<td>Apartado de Retenci&oacute;n:</td>
							<td align='right'><?php echo nformat($rp); ?></td>
						</table>
					</td>
				</tr>
				<tr>
					<td colspan='3' align='right' rowspan='2'><?php echo implode('',$form->_button_container['BL']); ?></td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<?php if($b_fiscal=='S'){ ?>
<table align='center'>
	<tr>
		<td valign='top'>
			<table class="ui-widget ui-widget-content ui-corner-all">
				<tr>
					<th colspan=2 class="ui-widget-header">Datos F&iacute;scales</th>
				</tr>
				<tr>
					<td>Total Venta seg&uacute;n cierre fiscal:</td>
					<td align='right'><?php echo $form->x_venta->output; ?></td>
				</tr>
				<tr>
					<td>Total IVA seg&uacute;n cierre fiscal:</td>
					<td align='right'><?php echo $form->x_viva->output; ?></td>
				</tr>
				<tr>
					<td>N&uacute;mero ultima Factura</td>
					<td align='right'><?php echo $form->x_ultimafc->output; ?></td>
				</tr>
				<tr>
					<td>Total de notas de cr&eacute;dito seg&uacute;n cierre fiscal</td>
					<td align='right'><?php echo $form->x_devo->output; ?></td>
				</tr>
				<tr>
					<td>Total de IVA de notas de cr&eacute;dito seg&uacute;n cierre fiscal</td>
					<td align='right'><?php echo $form->x_diva->output; ?></td>
				</tr>
				<tr>
					<td>N&uacute;mero ultima NC</td>
					<td align='right'><?php echo $form->x_ultimanc->output; ?></td>
				</tr>
				<tr>
					<td>Serial Maquina Fiscal</td>
					<td align='right'><?php echo $form->x_maqfiscal->output; ?></td>
				</tr>
			</table>
		</td>
	</tr>
</tabla>
<?php } ?>
<?php echo $form->form_close; ?>
