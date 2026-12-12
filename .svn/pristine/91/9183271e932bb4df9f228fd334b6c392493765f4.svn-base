<?php
/**
* ProteoERP
*
* @autor    Carlos Piña
* @license  GNU GPL v3
*/
?>
<style type='text/css'>
.boton  { 
	text-decoration:none;
	padding: 4px 70px;
	font-weight:600;
	font-size:12px;
	color:#FFFFFF;
	background-color:#1883ba;
	border-radius:8px;
	border:2px solid #0016b0;
}
.boton:hover{
	opacity: 0.6;
	text-decoration:none;
}
.boton:focus{
	opacity: 0.6;
	text-decoration:none;
}
</style>
<script language="javascript" type="text/javascript">
$(function() {
	$("#dialog").hide();
});
function busca(){
	var modulo = $('#modulo').val();
	var moneda = $('#moneda').val();
	var tasa   = $('#tasa').val();
	var fecha  = $('#fecha').val();
	
	$.ajax({
		url: "<?php echo site_url('ajax/exportar'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'modulo': modulo, 'fecha': fecha},
		success: function(data){
			$('#tabladata tr').remove(); 
			var event_data = '';
			event_data += '<tr>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">X</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Fecha</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Tipo</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Numero</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">CliPro</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Monto</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Tasa</th>';
			event_data += '<th style="font-size:10pt;border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Origen</th>';
			event_data += '</tr>';
			$.each(data, function(index, value){
				event_data += '<tr>';
				event_data += '<td style="border: 1px outset #000000;width:70px;text-align:center;"><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"></td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:70px;">'+value.fecha+'</td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:40px;">'+value.tipo_doc+'</td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:120px;text-align:left;">'+value.numero+'</td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:100px;">'+value.clipro+'</td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:150px;text-align:right;font-weight:bold;">'+value.monto+'</td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:150px;text-align:right;font-weight:bold;"><input style="text-align:right;" id="tasadoc" type="text" value="'+tasa+'"></td>';
				event_data += '<td style="font-size:10pt;border: 1px outset #000000;width:100px;">'+value.origen+'</td>';
				event_data += '</tr>';
			});
			event_data += '<td><input type="button" value="Exportar" onclick="aplicar();"></td>'
			$('#tabladata').append(event_data);
		}
	});
}

function aplicar(){
	$("#dialog").dialog( {title:"Seleccionar destino", height: 150, width: 300} );
	$("#dialog").html(data);
	$("#dialog").dialog( "open" );
}

function tasafecha(){
	var fecha  = $('#fecha').val();
	var moneda = $('#moneda').val();
	var tasa   = 0;
	
	$.ajax({
		url: "<?php echo site_url('ajax/tasafecha'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'moneda': moneda, 'fecha': fecha},
		success: function(data){
			tasa = data.tasa;
			if(tasa ==0){
				alert('No hay tasa en la moneda seleccionada para esa fecha');
			}else{
				$('#tasa').val(tasa);
			}
		}
	});
}

function tasaescribe(){
	var tasa = $('#tasa').val();
	var grid = document.getElementById("tabladata");
	var checkBoxes = grid.getElementsByTagName("INPUT");
		
	for (var i = 0; i < checkBoxes.length; i++) {
		var row = checkBoxes[i].parentNode.parentNode;
		row.cells[6].innerHTML = tasa;
	}
}

function basedatos(){
	var destino  = $('#dbdestino').val();
	var nombredb = '';
	
	$.ajax({
		url: "<?php echo site_url('ajax/dbnombre'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {},
		success: function(data){
			nombredb = data.nombredb;
			if(nombredb==destino){
				alert('No puede seleccionar la misma base de datos usada por proteo como destino');
			}
		}
	});
}
</script>
<fieldset  style='border: 1px outset #000000; background: #325671;'>
<table width='100%' cellspacing='0' cellpadding='0'>
	<tr>
		<td style='font-size:10pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>SELECCION DE ELEMENTOS A EXPORTAR</font></td>
	</tr>
</table>
</fieldset>
<table border='1'>
	<tr>
		<th style='font-size:10pt;width:150px;'>Modulo</th>
		<th style='font-size:10pt;width:150px;'>Fecha</th>
		<th style='font-size:10pt;width:150px;'>Moneda</th>
		<th style='font-size:10pt;width:150px;'>Tasa</th>
		<th style='font-size:10pt;width:100px;'>Buscar</th>
	</tr>
	<tr>
		<td style='font-size:10pt;width:150px;' align='center'>
			<select id="modulo">
				<option value="value1">Facturacion</option>
				<option value="value2">Gastos</option>
				<option value="value3">Compras</option>
				<option value="value4">Todos</option>
			</select>
		</td>
		<td style='font-size:10pt;width:150px;' align='center'><input onchange='tasafecha();' id="fecha" type="date" value="<?php echo date('Y-m-d'); ?>"></td>
		<td style='font-size:10pt;width:150px;' align='center'>
			<select id="moneda">
				<option value="mone1" selected>USD</option>
				<option value="mone2">VES</option>
			</select>
		</td>
		<td style='font-size:10pt;width:150px;' align='center'><input style='text-align:right;' onkeyup = 'tasaescribe();' id="tasa" type="text" value="<?php echo $this->datasis->tasadolar(); ?>"></td>
		<td style='font-size:10pt;width:100px;' align='center'><a class="boton" href='#' id='boton' onclick="busca();">Buscar</a></td>
	</tr>
</table>
<table id='tabladata' width='100%'>
		
</table>
<div id="dialog">
	<table>
		<tr>
			<td style='font-size:10pt;width:250px;font-weight:bold;' align='left'>Seleccione la base de datos destino</td>
		</tr>
		<?php
		$mSQL = 'SHOW DATABASES';
		$sql  = $this->db->query($mSQL); 
		?>
		<td style='font-size:10pt;width:250px;font-weight:bold;' align='left'>
			<select id="dbdestino"> <?php
		foreach($sql->result() as $row){ ?>
			<option value="<?php echo $row->Database; ?>" selected><?php echo $row->Database; ?></option>
		<?php
		}
		?>
			</select>
		</td>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td style = 'width:20px;'><input type="button" value="Aceptar" onclick="basedatos();"></td>
		</tr>
	</table>
</div>
