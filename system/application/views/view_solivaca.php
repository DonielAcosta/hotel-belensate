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
		<td class="littletablerowth"><?php echo $form->fsolicita->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fsolicita->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth" style='width:60px;'><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"   style='width:400px;'><?php echo $form->nombre->output; ?></td>
	</tr>
</table>	
<br>
<table style='background:#EFEFEF;width:100%'>
	<tr style='padding: 10px;'>
		<td rowspan='3'><span style='padding: 4px;margin:5px;font-size:12pt;'>PERIODO DE VACACIONES CUMPLIDAS</span></td>
		<td class="littletablerowth"><?php echo $form->desde1->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->hasta1->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->diashbd->label;  ?></td>
	</tr><tr>
		<td class="littletablerow"  ><?php echo $form->desde1->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->hasta1->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->diashbd->output; ?></td>
	</tr>
</table>
<br>
<br>
<table style='background:#EFEFEF;width:100%'>
	<tr>
		<td rowspan='3'><span style='padding:4px;margin:5px;margin:5px;font-size:12pt;'>PERIODO DE DISFRUTE DE VACACIONES</span></td>
		<td class="littletablerowth"><?php echo $form->desde2->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->hasta2->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->diastd->label;  ?></td>
	</tr><tr>
		<td class="littletablerow"  ><?php echo $form->desde2->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->hasta2->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->diastd->output; ?></td>
	</tr>
</table>
<br>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
	</tr>
	<tr>
		<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
	</tr>
</table>
<?php echo $form_end; ?>
