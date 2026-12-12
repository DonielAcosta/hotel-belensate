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

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->status->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->status->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->documen->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->documen->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->fechadoc->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fechadoc->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->proveed->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->proveed->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->monto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->monto->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->partida->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->partida->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->descrip->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->obra->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->obra->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->obradesc->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->obradesc->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->observa1->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->observa1->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->observa2->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->observa2->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->factura->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->factura->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->id->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->id->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
