<?php
/**
* ProteoERP
*
* @autor    Carlos Piña
* @license  GNU GPL v3
*/
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
	//Guarda nota seleccionada
	function GetSelected(){
		var grid       = document.getElementById("Table1");
		var checkBoxes = grid.getElementsByTagName("INPUT");
		var numero     = "";
		var id         = <?php echo $id; ?>;
		
		for (var i = 0; i < checkBoxes.length; i++) {
			if (checkBoxes[i].checked){
				var row = checkBoxes[i].parentNode.parentNode;
				numero  = row.cells[1].innerHTML;
				//Marca en snte la nota con el reparto
				$.ajax({
					url: "<?php echo site_url('ajax/repartonota'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numero': numero, 'id': id},
					success: function(data){
						
					}
				});
			}
		}
		alert('Notas agregadas correctamente');
		location. reload(true);
	}
</script>
<?php } ?>
</br>
<fieldset  style='border: 1px outset #000000; background: #008000;'>
	<table width='100%' cellspacing='0' cellpadding='0'>
		<tr>
			<td style='font-size:10pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>LISTADO DE NOTAS DE ENTRGA</font></td>
		</tr>
	</table>
</fieldset>

</br>
<table cellspacing="0" rules="all" border="1" id="Table1" style="border-collapse: collapse;">
    <tr>
		<th style="width:10px;background-color:#1E90FF;font-size:8pt;">  <font color = '#FFFFFF'><b>X</b></font></th>
        <th style="width:10px;background-color:#1E90FF;font-size:8pt;">  <font color = '#FFFFFF'><b>Numero</b></font></th>
        <th style="width:30px;background-color:#1E90FF;font-size:8pt;">  <font color = '#FFFFFF'><b>Fecha</b></font></th>
        <th style="width:100px;background-color:#1E90FF;font-size:8pt;"> <font color = '#FFFFFF'><b>CodCli</b></font></th>
        <th style="width:400px;background-color:#1E90FF;font-size:8pt;"> <font color = '#FFFFFF'><b>Nombre</b></font></th>
        <th style="width:120px;background-color:#1E90FF;font-size:8pt;"> <font color = '#FFFFFF'><b>Vende</b></font></th>
        <th style="width:60px;background-color:#1E90FF;font-size:8pt;">  <font color = '#FFFFFF'><b>Monto</b></font></th>
	</tr>


<?php 
$mSQL = $this->db->query("SELECT numero, fecha, cod_cli, nombre, vende, gtotal 
					      FROM snte 
					      WHERE tipo='E'
					      AND reparto=0
					      ORDER BY FECHA DESC 
					      LIMIT 400");
foreach ($mSQL->result() as $row){
	$numero   = $row->numero;
	$fecha    = $row->fecha;
	$cod_cli  = $row->cod_cli;
	$nombre   = $row->nombre;
	$vende    = $row->vende;
	$monto    = $row->gtotal;

?>

	<tr>
		<td><input id="a" type="checkbox"/></td>
		<td style='font-size:7pt;text-align:center;font-weight:bold;'><?php echo $numero;   ?></td>
		<td style='font-size:7pt;text-align:center;font-weight:bold;'><?php echo $fecha;    ?></td>
		<td style='font-size:7pt;text-align:center;font-weight:bold;'><?php echo $cod_cli;  ?></td>
		<td style='font-size:7pt;text-align:center;font-weight:bold;'><?php echo $nombre;   ?></td>
		<td style='font-size:7pt;text-align:center;font-weight:bold;'><?php echo $vende;    ?></td>
		<td style='font-size:7pt;text-align:center;font-weight:bold;'><?php echo $monto;    ?></td>
	</tr>
<?php } ?>

</table>
<table>
	<tr>
		<td>
			<input type="button" value="Agregar Notas" onclick="GetSelected()" />
		</td>
	</tr>
</table>

</table>
