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
?>
<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table style='width:100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		<td class="littletablerowth"><?php echo $form->status->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->status->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output;  ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->inicio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->inicio->output; ?></td>
		<td class="littletablerowth"><?php echo $form->final->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->final->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->cprecio->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->cprecio->output;  ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->cliente->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cliente->output; ?></td>
		<td class="littletablerow" colspan='4'  ><div id='nombre' style='font-weight:bold;'><?php echo ($form->cliente->value!='')? $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($form->cliente->value)) : ''; ?></div></td>

	</tr>
</table>
</fieldset>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table style='width:100%'>
	<tr style='font-size:12px;color:#0B3B0B;background-color: #F7BE81;'>
		<th><?php echo $form->codigo->label;   ?></th>
		<th><?php echo $form->descrip->label;  ?></th>
		<th><?php echo $form->cantidad->label; ?></th>
		<th><?php echo $form->precio->label;   ?></th>
	</tr><tr>
		<td class="littletablerow" valign='top' ><?php echo $form->codigo->output;   ?></td>
		<td class="littletablerow" valign='top' ><?php echo $form->descrip->output;  ?></td>
		<td class="littletablerow" valign='top' ><?php echo $form->cantidad->output; ?></td>
		<td class="littletablerow" valign='top' ><?php echo $form->precio->output;   ?></td>
	</tr>
</table>
</fieldset>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table style='width:100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->base->label;  ?></td>
		<td class="littletablerow"   style='text-align:right' ><?php echo $form->base->output; ?></td>
		<td class="littletablerowth" style='text-align:center'><?php echo $form->iva->label;   ?></td>
		<td class="littletablerow"   style='text-align:right' ><?php echo $form->iva->output;  ?></td>
		<td class="littletablerowth" style='text-align:center'>Importe</td>
		<td class="littletablerow"   style='text-align:right' ><span style='font-size:1.3em;font-weight:bold;' id='importe_val'></span></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
		<td class="littletablerow" colspan='5' ><?php echo $form->observa->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
