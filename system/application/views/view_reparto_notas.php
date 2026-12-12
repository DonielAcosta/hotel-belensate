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
	//Aplica filtro
	function buscar(){
		var vendedor = $("#vendedor").val();
		var cliente  = $("#cliente").val();
		var numero   = $("#numero").val();
		
		$.ajax({
				url: "<?php echo site_url('ajax/repartofiltro'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'vendedor': vendedor, 'cliente': cliente, 'numero': numero},
					success: function(data){
						$("#Table1 tr").remove(); 
						 /*console.log(data);*/
						var event_data = '';
						var hh         = data.valores;
						
						event_data += '<table width="100%" cellspacing="0" rules="all" border="1" id="Table1" style="border-collapse: collapse;">';
						event_data += '<tr>';
						event_data += '<th style="width:10px;background-color:#1E90FF;font-size:8pt;">X</td>';
						event_data += '<th style="width:10px;background-color:#1E90FF;font-size:8pt;">Numero</td>';
						event_data += '<th style="width:30px;background-color:#1E90FF;font-size:8pt;">Fecha</td>';
						event_data += '<th style="width:100px;background-color:#1E90FF;font-size:8pt;">CodCli</td>';
						event_data += '<th style="width:400px;background-color:#1E90FF;font-size:8pt;">Nombre</td>';
						event_data += '<th style="width:120px;background-color:#1E90FF;font-size:8pt;">Vende</td>';
						event_data += '<th style="width:80px;background-color:#1E90FF;font-size:8pt;">Monto</td>';
						event_data += '</tr>';


						$.each(hh, function(index, value){
							/*console.log(value);*/
							event_data += '<tr>';
							event_data += '<td><input id="a" type="checkbox"/></td>';
							event_data += '<td style="font-size:7pt;text-align:center;font-weight:bold;">'+value.numero+'</td>';
							event_data += '<td style="font-size:7pt;text-align:center;font-weight:bold;">'+value.fecha+'</td>';
							event_data += '<td style="font-size:7pt;text-align:center;font-weight:bold;">'+value.cod_cli+'</td>';
							event_data += '<td style="font-size:7pt;text-align:center;font-weight:bold;">'+value.nombre+'</td>';
							event_data += '<td style="font-size:7pt;text-align:center;font-weight:bold;">'+value.vende+'</td>';
							event_data += '<td style="font-size:7pt;text-align:center;font-weight:bold;">'+value.monto+'</td>';
							event_data += '</tr>';
						});
						event_data += '</table>';

						$("#Table1").append(event_data);				
					}
		});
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
<table width='100%' cellspacing='2' cellpadding='2' border="0">
	<tr>
		<td style='width:10px;font-size:8pt;text-align:left;font-weight:bold;'><font color = '#000000'>Vendedor</font></td>
		<td style='width:10px;font-size:8pt;text-align:left;font-weight:bold;'><font color = '#000000'>Cliente</font></td>
		<td style='width:10px;font-size:8pt;text-align:left;font-weight:bold;'><font color = '#000000'>Numero</font></td>
		<td></td>
	</tr>
	<tr>
		<td style='width:10px;font-size:8pt;text-align:left;font-weight:bold;' valign="top">
			<?php 
			$mSQL = $this->db->query("SELECT vendedor, nombre FROM vend ORDER BY vendedor DESC ");
			?>
			<select name="vendedor" id="vendedor">
			<option value="todos">Todos</option>
			<?php
			foreach ($mSQL->result() as $row){
					 $vendedor = $row->vendedor;
					 $nombre   = $row->nombre;
				?>
					 <option value="<?php echo $vendedor; ?>"><?php echo $nombre." / ".$vendedor; ?></option>
			<?php } ?>
			</select>
		</td>
		<td style='width:10px;font-size:8pt;text-align:left;font-weight:bold;'>
			<input type="text" id="cliente" name="cliente" maxlength="20" style="width : 200px; heigth : 0.5px"><br><br>
		</td>
		<td style='width:10px;font-size:8pt;text-align:left;font-weight:bold;'>
			<input type="text" id="numero" name="numero" maxlength="20" style="width : 100px; heigth : 0.5px"><br><br>
		</td>
		<td valign="top">
			<input type="button" value="Buscar" onclick="buscar()" />
		</td>
	</tr>
</table>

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
					      LIMIT 300");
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
