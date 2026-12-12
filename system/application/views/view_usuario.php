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

<fieldset style='border: 1px outset #13134B;background:#F6FFFE;'>
<legend class="titulofieldset" >Datos del Usuario</legend>
<table style='width:100%;border-collapse:collapse;padding:0px;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->us_codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->us_codigo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->cedula->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cedula->output; ?></td>
		<td class="littletablerowth"><?php echo $form->activo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->activo->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->us_nombre->label;  ?></td>
		<td class="littletablerow" colspan='3'  ><?php echo $form->us_nombre->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->tele1->label;  ?></td>
		<td class="littletablerow" colspan='5'><?php echo $form->tele1->output; ?> <?php echo $form->tele2->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->direc->label;  ?></td>
		<td class="littletablerow"  colspan='3' ><?php echo $form->direc->output; ?></td>
		<td class="littletablerowth"><?php echo $form->clipro->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->clipro->output; ?></td>
	</tr>
</table>
</fieldset>
<fieldset style='border: 1px outset #13134B;background:#FEFFFE;'>
<legend class="titulofieldset" >Correos</legend>
<table style='width:100%;border-collapse:collapse;padding:0px;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->emailc->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->emailc->output; ?></td>
		<td class="littletablerowth"><?php echo $form->clavec->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->clavec->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->emailp->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->emailp->output; ?></td>
		<td class="littletablerow"  ></td>
		<td class="littletablerow"  ></td>
	</tr>
</table>
</fieldset>
<table style='width:100%;border: 1px solid grey;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->cajero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cajero->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->almacen->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->almacen->output; ?></td>
		<td class="littletablerowth"><?php echo $form->sucursal->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->sucursal->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->vendedor->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->vendedor->output; ?></td>
		<td class="littletablerowth"><?php echo $form->pers->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->pers->output; ?></td>
	</tr>
</table>

<table style='width:100%;background:#F9F286'>
	<tr>
	<td class="littletablerowth"><?php echo $form->uuid->label;  ?></td>
	<td class="littletablerow"  ><?php echo $form->uuid->output; ?></td>
	</tr>
</table>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->propio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->propio->output; ?></td>
		<td class="littletablerowth"><?php echo $form->remoto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->remoto->output; ?></td>
		<td class="littletablerowth"><?php echo $form->supervisor->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->supervisor->output; ?></td>
	</tr>
</table>

<?php echo $form_end; ?>
