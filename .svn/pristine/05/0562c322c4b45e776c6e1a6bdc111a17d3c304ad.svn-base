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
<table width='100%' style='font-size:8px;'>
	<tr>
		<td class="littletablerowth" style='width:60px;'><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fsolicita->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fsolicita->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tiposol->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tiposol->output; ?></td>
	</tr>
</table>	
<table width='100%' style='font-size:8px;'>
	<tr>
		<td class="littletablerowth" style='width:60px;'><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"   style='width:400px;'><?php echo $form->nombre->output; ?></td>
	</tr>
</table>	
<table width='100%' style='font-size:8px;background:#EFEFEF;'>
	<tr>
		<td>
			<table width='100%' style='border:1px solid grey;'>
				<tr>
					<td class="littletablerowth">SALIDA</td>
					<td class="littletablerowth"><?php echo $form->finicial->label;  ?></td>
					<td class="littletablerowth"><?php echo $form->hsalida->label;  ?></td>
				</tr>
				<tr>
					<td class="littletablerowth"></td>
					<td class="littletablerow"  ><?php echo $form->finicial->output; ?></td>
					<td class="littletablerow"  ><?php echo $form->hsalida->output; ?></td>
				</tr>
			</table>
		</td>
		<td>
			<table width='100%' style='border:1px solid grey;'>
				<tr>
					<td class="littletablerowth">INGRESO</td>
					<td class="littletablerowth"><?php echo $form->ffinal->label;  ?></td>
					<td class="littletablerowth"><?php echo $form->hingreso->label;  ?></td>
				</tr>
					<td class="littletablerowth"></td>
					<td class="littletablerow"  ><?php echo $form->ffinal->output; ?></td>
					<td class="littletablerow"  ><?php echo $form->hingreso->output; ?></td>
				<tr>
			</table>
		</td>
		<td>
			<table width='100%' style='border:1px solid grey;'>
				<tr>
				<td class="littletablerowth"><?php echo $form->totald->label;  ?></td>
			<tr></tr>
				<td class="littletablerow"  ><?php echo $form->totald->output; ?></td>
				<tr>
			</table>
		</td>
	</tr>
</table>	
<table width='100%' style='font-size:8px;background:#EFEFEF;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->lugar->label;  ?></td>
		<td colspan='4' class="littletablerow"  ><?php echo $form->lugar->output; ?></td>
	</tr>

</table>	
<!--<table width='50%' style='font-size:8px;'>
	<tr>
		<td class="littletablerowth">//echo $form->estatus->label;  ?></td>
		<td class="littletablerow"  >//echo $form->estatus->output; ?></td>

	</tr>
</table>-->	
<table width='100%' style='font-size:8px;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->tipomot->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->tipomot->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->hcita->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->hcita->output; ?></td>
		
	</tr>
</table>	
<table width='100%' style='font-size:8px;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->mot->label;  ?></td>
	</tr>
	<tr>
		<td class="littletablerow"  ><?php echo $form->mot->output; ?></td>
	</tr>
</table>	
<?php echo $form_end; ?>
