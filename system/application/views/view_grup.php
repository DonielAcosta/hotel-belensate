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

<table style='border: 1px outset #FEB404;width:100%;'>
	<tr>
		<td class="littletablerowth"><?php echo $form->grupo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->grupo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nom_grup->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nom_grup->output; ?></td>
		<td class="littletablerowth"><?php echo $form->status->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->status->output; ?></td>
	</tr>
</table>
<?php if ($linea == ''){ ?>
<br>
<table style='border: 1px outset #FEB404;width:100%;'>
	<tr>
		<td rowspan='3' style='font-size:1.4em;font-weight:bold;text-align:center;border-right:1px solid;width:100px;background:#EBBE6D;'>Estructura</td>
		<td class="littletablerowth"><?php echo $form->depto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->depto->output; ?></td>
		<td class="littletablerowth"><?php echo $form->ordena->label;  ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->linea->label;  ?></td>
		<td class="littletablerow"  id="td_linea"><?php echo $form->linea->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->ordena->output; ?></td>
	</tr>
</table>
<br/>
<table style='border: 1px outset #FEB404;width:100%;'>
	<tr>
		<td style='font-size:1.4em;font-weight:bold;text-align:center;border-right:1px solid;width:100px;background:#EBBE6D;'>Comisiones</td>
		<td class="littletablerowth"><?php echo $form->comision->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comision->output; ?></td>
		<td class="littletablerowth"><?php echo $form->comicob->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comicob->output; ?></td>
		<td class="littletablerowth"><?php echo $form->maxdescu->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->maxdescu->output; ?></td>
	</tr>
</table>
<br/>
<table style='border: 1px outset #FEB404;width:100%;'>
	<tr>
		<td style='font-size:1.4em;font-weight:bold;text-align:center;border-right:1px solid;width:100px;background:#EBBE6D;'>Margenes</td>
		<td class="littletablerowth"><?php echo $form->margen->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->margen->output; ?></td>
		<td class="littletablerowth"><?php echo $form->margenc->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->margenc->output; ?></td>
		<td class="littletablerowth"><?php echo $form->precio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->precio->output; ?></td>
	</tr>
</table>
<br/>
<table style='border: 1px outset #FEB404;width:100%;'>
	<tr>
		<td rowspan='2' style='font-size:1.4em;font-weight:bold;text-align:center;border-right:1px solid;width:100px;background:#EBBE6D;'>Enlaces<br>Contables</td>
		<td class="littletablerowth"><?php echo $form->cu_inve->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cu_inve->output; ?></td>
		<td class="littletablerowth"><?php echo $form->cu_cost->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cu_cost->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->cu_venta->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cu_venta->output; ?></td>
		<td class="littletablerowth"><?php echo $form->cu_devo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cu_devo->output; ?></td>
	</tr>
</table>
<?php } else { 
	echo $form->depto->output; 
	echo $form->linea->output; 
} ?>
<br/>
<table style='border: 1px outset #FEB404;width:100%;'>
	<tr>
		<td rowspan='2' style='font-size:1.4em;font-weight:bold;text-align:center;border-right:1px solid;width:100px;background:#EBBE6D;'>Zona</td>
		<td class="littletablerowth"><?php echo $form->zonares->label;  ?></td>
		<td colspan='3' class="littletablerow"  ><?php echo $form->zonares->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->comanda->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comanda->output; ?></td>
		<td class="littletablerowth"><?php echo $form->ubica->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ubica->output; ?></td>
	</tr>
</table>


<?php echo $form_end; ?>
