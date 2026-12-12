<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

$numero = $form->numero->value;
// Busca la orden
$ordc = $this->datasis->damereg('SELECT fecha, nombre, proveed, almacen FROM ordc WHERE numero='.$this->db->escape($numero));
if (empty($ordc)){
	$sinv = array('fecha'=>date('Y-m-d'), 'nombre'=>'NO ENCONTRADO', 'proveed'=>'****', 'almacen'=>'****');
}

$codigo = $form->codigo->value;
// Busca la orden
$sinv = $this->datasis->damereg('SELECT descrip, existen FROM sinv WHERE codigo='.$this->db->escape($codigo));
if (empty($sinv)){
	$sinv = array('descrip'=>'<b style="font-size:14px;color:red;">**PRODUCTO ELIMINADO**</b>', 'existen'=>0);
}


if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
</script>
<?php } ?>
<table width='100%'>
	<caption style="background:#2E4B77;color:white;font-size:12pt;">ORDEN DE COMPRA</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		<td class="littletablerowth">Fecha </td>
		<td class="littletablerow"  ><?php echo dbdate_to_human($ordc['fecha']); ?></td>
		<td class="littletablerowth">Alamcen </td>
		<td class="littletablerow"  ><?php echo $ordc['almacen']; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth">Proveedor </td>
		<td class="littletablerow"  ><?php echo $ordc['proveed']; ?></td>
		<td class="littletablerowth">Nombre </td>
		<td class="littletablerow"  ><?php echo $ordc['nombre']; ?></td>
	</tr>
</table>
<br>
<table width='100%'>
	<caption style="background:#2E4B77;color:white;font-size:12pt;">PRODUCTO</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>

		<td class="littletablerowth">Descripci&oacute;n</td>
		<td class="littletablerow"  ><?php echo $sinv['descrip']; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth">Existencia</td>
		<td class="littletablerow" style='text-align:rigth;' ><?php echo round($sinv['existen'],0); ?></td>
	</tr>
</table>
<br>
<table width='100%'>
	<caption style="background:#2E4B77;color:white;font-size:12pt;">INGRESADO EN LA ORDEN</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->cantidad->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cantidad->output; ?></td>
		<td class="littletablerowth"><?php echo $form->precio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->precio->output; ?></td>
		<td class="littletablerowth"><?php echo $form->factura->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->factura->output; ?></td>
	</tr>

</table>
<br>
<table width='100%'>
	<caption style="background:#2E4B77;color:white;font-size:12pt;">VALORES MODIFICABLES</caption>

	<tr>
		<td class="littletablerowth"><?php echo $form->lote->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->lote->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->vence->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->vence->output; ?></td>
	</tr>
</table>
<?php echo $form_end; ?>
