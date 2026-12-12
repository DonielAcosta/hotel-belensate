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
	<tr>
		<td class="littletablerowth" style='width:60px;'><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"   style='width:400px;'><?php echo $form->nombre->output; ?></td>
	</tr>
</table>	
<br>
<table width='100%' style='background: #EBEBEB; '>
	<tr>
		<td colspan='7'><span style='padding: 4px; margin:5px;font-weight:bold;font-size:14pt;'>Motivo(s) de la Solicitud </span></td>
	</tr>
	<tr>
		<td></td>
		<td class="littletablerowth"><?php echo $form->medica->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->medica->output; ?></td>
		<td class="littletablerowth"><?php echo $form->construct->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->construct->output; ?></td>
	</tr>
	<tr>
		<td></td>
		<td class="littletablerowth"><?php echo $form->hipoteca->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->hipoteca->output; ?></td>
		<td class="littletablerowth"><?php echo $form->estudio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->estudio->output; ?></td>
	</tr>

</table>
<br>
<table width='50%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->solicitud->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->solicitud->output; ?></td>
	</tr>
</table>
<?php echo $form_end; ?>
