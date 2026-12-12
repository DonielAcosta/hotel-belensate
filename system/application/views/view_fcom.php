<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
</script>
<?php } ?>

<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>
</table>

<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->planta->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->planta->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->chofer->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->chofer->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->vehiculo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->vehiculo->output; ?></td>
	</tr>
</table>
<br>
<table width='100%' style='border: 1px solid #AFAFAF;'>
	<tr style='background: #BFBFBF;'>
		<td class="littletablerowth" >&nbsp;</td>
		<td colspan='2' class="littletablerowth" align='center' >Llenado %</td>
		<td colspan='2' class="littletablerowth" align='center'>Temperatura</td>
		<td colspan='2' class="littletablerowth" align='center'>Presion</td>
		<td colspan='2' class="littletablerowth" align='center'>Lectura</td>
	</tr>
	<tr>
		<td class="littletablerowth">Inicial</td>
		<td class="littletablerow" align='center'><?php echo $form->llenadoi->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->llenadoi1->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->tempi->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->tempi1->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->presioni->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->presioni1->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->lecturai->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->lecturai1->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth">Final</td>
		<td class="littletablerow" align='center'><?php echo $form->llenadof->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->llenadof1->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->tempf->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->tempf1->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->presionf->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->presionf1->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->lecturaf->output; ?></td>
		<td class="littletablerow" align='center'><?php echo $form->lecturaf1->output; ?></td>
	</tr>
</table>
<br>
<table width='100%'>
	<tr>
		<td class="littletablerowth" style='font-size:1.5em; text-align:right;'><?php echo $form->litros->label;  ?></td>
		<td class="littletablerow"   style='font-size:1.5em;'><?php echo $form->litros->output; ?></td>
	</tr>
</table>
<?php echo $form_end; ?>
