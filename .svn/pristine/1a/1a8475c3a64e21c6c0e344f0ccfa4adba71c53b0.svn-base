<?php
if (isset($style))  echo $style;
if(!isset($form_begin)){
	echo '<h1>Valores Guardados</h1>';
	echo 'Presione cancelar para salir';
	return true;
}

echo $form_scripts;
echo $form_begin;

echo $form->cliente->output;  
$tasadol = $this->datasis->tasafecha();

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
?>
<table style='width:100%;border-spacing: 10px;' >
	<tr>
		<td>
		<table width='100%' >
			<tr>  
				<td class="littletablerowth"><?php echo $form->credito->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->credito->output; ?></td>
				<td colspan='2' class="littletablerow"  ><?php echo $form->cod->output; ?></td>
				<td class="littletablerowth" ><?php echo $form->limdol->label;  ?></td>
				<td class="littletablerow"   ><?php echo $form->limdol->output; ?></td>
			</tr>  
			<tr>  
				<td class="littletablerowth"><?php echo $form->formap->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->formap->output; ?></td>
				<td colspan='2' class="littletablerow"  ><?php echo $form->ndpendi->output; ?></td>

				<td class="littletablerowth"><?php echo $form->mmargen->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->mmargen->output; ?></td>
		
			</tr>	
			<tr>
				<td class="littletablerowth"><?php echo $form->limite->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->limite->output; ?></td>
				<td class="littletablerowth"><?php echo $form->diastole->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->diastole->output; ?></td>

				<td class="littletablerowth"><?php echo $form->mfactura ->label; ?></td>
				<td class="littletablerow"  ><?php echo $form->mfactura ->output; ?></td>
		
			</tr>
			<tr> 
				<td class="littletablerowth"><?php echo $form->limited->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->limited->output; ?></td>
				<td class="littletablerowth"><?php echo $form->tolera->label; ?></td>
				<td class="littletablerow"  ><?php echo $form->tolera->output; ?></td>
				<td class="littletablerowth">Tasa actual:</td>
				<td class="littletablerow"  ><?php echo nformat($tasadol); ?></td>
		
			</tr>
		</table>
		</td>
		<td colspan='2' valign='top'>
		<table style='width:100%;border-collapse: collapse;border:1px solid;'>
			<caption style='background:#0F2A40;color:white;'><b>Pronto Pago</b></caption>
			<tr> 
				<th class="littletablerow"  >&nbsp;</th>
				<th class="littletablerow"  >Margen</th>
				<th class="littletablerow"  >Dias</th>
			</tr><tr> 
				<td class="littletablerow"  >1</td>
				<td class="littletablerow"  ><?php echo $form->porppago1->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->diasppago1->output; ?></td>
			</tr><tr> 
				<td class="littletablerow"  >2</td>
				<td class="littletablerow"  ><?php echo $form->porppago2->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->diasppago2->output; ?></td>
			</tr><tr> 
				<td class="littletablerow"  >3</td>
				<td class="littletablerow"  ><?php echo $form->porppago3->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->diasppago3->output; ?></td>
			</tr><tr> 
				<td class="littletablerow"  >4</td>
				<td class="littletablerow"  ><?php echo $form->porppago4->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->diasppago4->output; ?></td>
			</tr><tr> 
				<td colspan='3'></td>
			</tr>
			
		</table>
		</td>
	</tr><tr>
		<td colspan='2' valign='top'>
		<table style='width:100%;border-collapse: collapse;'>
			<tr> 
				<td class="littletablerowth" valign='top'><?php echo $form->motivo->label; ?></td>
			</tr><tr>
				<td class="littletablerow"   ><?php echo $form->motivo->output; ?></td>
			</tr>
		</table>
		</td>
	</tr>
</table>




<?php echo $form_end; 

if (isset($script))  echo '<script>'.$script.'</script>';

?>

