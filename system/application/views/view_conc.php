<?php
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ 
?>

<style>
<style>
.flex-container {
  display: flex;
  flex-wrap: nowrap;
}
.flex-container > div {
  background-color: #f1f1f1;
  width: 100px;
  margin: 1px;
  text-align: left;
  line-height: 20px;
  font-size: 8px;
}
</style>

<script language="javascript" type="text/javascript">
</script>
<?php } ?>

<table width='100%'>
	<tr>
	<td>

	<fieldset  style='border: 1px outset #FEB404;background: #FCFFFC;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->concepto->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->concepto->output; ?></td>
			<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
			<td class="littletablerow" ><?php echo $form->descrip->output; ?></td>
			<td class="littletablerowth"><?php echo $form->grupo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->grupo->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->encab1->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->encab1->output; ?></td>
			<td class="littletablerowth"><?php echo $form->encab2->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->encab2->output; ?></td>
		</tr>
	</table>
	</fieldset>

	<fieldset  style='border: 1px outset #FEB404;background: #FCFFFC;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->formula->label; ?></td>
			<td class="littletablerowth" style='width:100%;text-align:center'><?php echo $form->crecibo->output; ?> <?php echo $form->crecibo->label;  ?></td>
			<td class="littletablerowth" nowrap='nowrap'><?php echo $form->aplica->label;   ?> <?php echo $form->aplica->output; ?></td>
		</tr><tr>
			<td colspan='3' class="littletablerow" ><?php echo $form->formula->output; ?></td>
		</tr><tr style='background: #F4F3AD;'>
			<td colspan='3' class="littletablerowth">En el calculo aplicar la tasa de cambio suministrada para convertir el monto resultante de esta formula a Bolivares?
			<?php echo $form->edolar->output; ?></td>
		</tr>
	</table>
	</fieldset>

	<fieldset style='border: 1px outset #FEB404;background: #FCFFFC;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->tipod->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tipod->output; ?></td>
			<td class="littletablerowth"><?php echo $form->ctade->label;  ?></td>
			<td class="littletablerow" id="td_ctade" ><?php echo $form->ctade->output; ?></td>
		</tr><tr>
			<td class="littletablerowth"><?php echo $form->tipoa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tipoa->output; ?></td>
			<td class="littletablerowth"><?php echo $form->ctaac->label;  ?></td>
			<td class="littletablerow" id="td_ctaac" ><?php echo $form->ctaac->output; ?></td>
		</tr>
	</table>
	</fieldset>

	<fieldset  style='border: 1px outset #FEB404;background: #FCFFFC;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->liquida->output; ?> <?php echo $form->liquida->label;  ?></td>
			<td class="littletablerowth"><?php echo $form->dias->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->dias->output; ?></td>
			<td class="littletablerowth"><?php echo $form->cantidad->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->cantidad->output; ?></td>
		</tr><tr>
			<td class="littletablerowth"><?php echo $form->psueldo->output;  ?> <?php echo $form->psueldo->label;  ?></td>
			<td class="littletablerowth"><?php echo $form->minicial->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->minicial->output; ?></td>
		</tr>
	</table>
	</fieldset>
</td>


<!--td>
<div class="flex-container">
	<div title='Sueldo Minimo'   >SUELDO_MIN()</div>
	<div title='Sueldo por dia'  >SUELDO_DIA()</div>  
	<div title='Sueldo por hora' >SUELDO_HORA()</div>  
	<div title='Sueldo mensual'  >SUELDO_MES()</div>
	<div title='Sueldo quincenal'>SUELDO_QUI()</div>
	<div title='Sueldo promedio' >SUELDO_PRO()</div>
	<div title='Sueldo de la ficha' >SUELDO()</div>
	<div title='Variabl con el sueldo de la ficha'>XSUELDO</div>  
	<div title='Variabl con el sueldo de la ficha en US%'>XSUELDOD</div>  
	<div title='Valor introducido'>XMONTO</div>     

	<div>XDIAS            $DIAS</div>      
	<div>DIAS_TRABAJADOS  $DIAS</div>      
	<div>SUELDO_MINIMO    $SMINIMO</div>  
	<div>DSILAB           $DSILAB</div>    
	<div>DNOLAB           $DNOLAB</div>  
	<div>XDOLAR           $TASA</div>
	      
	<div>GRUPO_SALARIAL    $GSAL</div>  
</div>

</td-->
</tr>
</table>
<?php echo $form_end; ?>
