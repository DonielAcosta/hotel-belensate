<?php
/*Adeleimar Medina
Vesion Mejorada*/

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<style>
	.cc-wrap{
		font-family: -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
		max-width: 100%;
	}
	.cc-header{
		background: #ffffff;
		border: 1px solid #e2e6ea;
		border-left: 3px solid #1D6F42;
		border-radius: 6px;
		padding: 9px 14px;
		margin-bottom: 14px;
	}
	.cc-header h2{
		color: #2f5b41;
		font-size: 12.5px;
		font-weight: 600;
		letter-spacing: .3px;
		margin: 0;
		text-align: left;
		text-transform: uppercase;
	}
	.cc-table-container{
		width: 100%;
		overflow-x: auto;
		border-radius: 6px;
		border: 1px solid #e6e9ec;
		-webkit-overflow-scrolling: touch;
	}
	table.cc-table{
		width: 100%;
		min-width: 760px;
		border-collapse: collapse;
		background: #fff;
		font-size: 12px;
	}
	table.cc-table thead th{
		background: #f4f7fa;
		color: #5b6570;
		font-weight: 600;
		font-size: 10.5px;
		text-transform: uppercase;
		letter-spacing: .3px;
		padding: 8px 8px;
		text-align: center;
		white-space: nowrap;
		border-bottom: 1px solid #e6e9ec;
	}
	table.cc-table thead th:first-child{
		border-top-left-radius: 8px;
	}
	table.cc-table thead th:last-child{
		border-top-right-radius: 8px;
	}
	table.cc-table tbody tr{
		border-bottom: 1px solid #f0f2f4;
		transition: background-color .15s ease;
	}
	table.cc-table tbody tr:hover{
		background-color: #fafbfc;
	}
	table.cc-table td{
		padding: 7px 8px;
		font-size: 11.5px;
		color: #3c4148;
		vertical-align: middle;
	}
	.cc-check{
		text-align: center;
		width: 30px;
	}
	.cc-check input[type="checkbox"]{
		width: 14px;
		height: 14px;
		cursor: pointer;
		accent-color: #1D6F42;
	}
	.cc-center{ text-align: center; }
	.cc-right{ text-align: right; }
	.cc-left{ text-align: left; }
	.cc-nombre{
		font-weight: 500;
		color: #33383e;
	}
	.cc-monto{
		font-weight: 600;
		color: #2f5b41;
		font-variant-numeric: tabular-nums;
	}
	.cc-badge{
		display: inline-block;
		padding: 1px 8px;
		border-radius: 999px;
		background: #f0f4fa;
		color: #4a5b78;
		font-weight: 500;
		font-size: 10.5px;
	}
	.cc-select{
		padding: 3px 5px;
		border-radius: 4px;
		border: 1px solid #dde1e6;
		font-size: 11.5px;
		background: #fff;
		min-width: 48px;
		color: #4a5058;
	}
	.cc-select:focus{
		outline: none;
		border-color: #a9c9b6;
		box-shadow: 0 0 0 2px rgba(29,111,66,0.08);
	}
	.cc-motivo{
		width: 100%;
		min-width: 160px;
		padding: 4px 7px;
		border-radius: 4px;
		border: 1px solid #dde1e6;
		font-size: 11.5px;
		box-sizing: border-box;
		color: #4a5058;
	}
	.cc-motivo::placeholder{ color: #b6bcc4; }
	.cc-motivo:focus{
		outline: none;
		border-color: #a9c9b6;
		box-shadow: 0 0 0 2px rgba(29,111,66,0.08);
	}
	.cc-empty{
		padding: 20px;
		text-align: center;
		color: #9aa2ab;
		font-size: 12px;
	}
	.cc-actions{
		display: flex;
		gap: 8px;
		margin-top: 14px;
		flex-wrap: wrap;
	}
	.cc-btn{
		border: none;
		border-radius: 5px;
		padding: 7px 16px;
		font-size: 12px;
		font-weight: 500;
		cursor: pointer;
		transition: background-color .15s ease, border-color .15s ease;
	}
	.cc-btn-approve{
		background: #2f5b41;
		color: #fff;
	}
	.cc-btn-approve:hover{ background: #244a33; }
	.cc-btn-reject{
		background: #fff;
		color: #a85149;
		border: 1px solid #e9d3d0;
	}
	.cc-btn-reject:hover{ background: #fbf4f3; }

	/* Responsive: tarjetas apiladas en pantallas pequeñas */
	@media (max-width: 760px){
		.cc-table-container{ border: none; box-shadow: none; overflow-x: visible; }
		table.cc-table{ min-width: 0; }
		table.cc-table thead{
			position: absolute;
			left: -9999px;
			top: -9999px;
		}
		table.cc-table, table.cc-table tbody, table.cc-table tr, table.cc-table td{
			display: block;
			width: 100%;
		}
		table.cc-table tr{
			background: #fff;
			border: 1px solid #e2e6ea;
			border-radius: 8px;
			margin-bottom: 12px;
			padding: 10px 12px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.06);
		}
		table.cc-table td{
			text-align: right !important;
			padding: 7px 0;
			border-bottom: 1px solid #f1f3f5;
			position: relative;
			padding-left: 45%;
			min-height: 20px;
		}
		table.cc-table td:last-child{ border-bottom: none; }
		table.cc-table td::before{
			content: attr(data-label);
			position: absolute;
			left: 0;
			width: 42%;
			text-align: left;
			font-weight: 600;
			color: #6b7684;
			font-size: 11px;
			text-transform: uppercase;
		}
		.cc-check{
			text-align: left !important;
			padding-left: 0 !important;
		}
		.cc-check::before{ content: none !important; }
		.cc-motivo, .cc-select{ width: 100%; }
		.cc-actions .cc-btn{ flex: 1; }
	}
</style>

<script language="javascript" type="text/javascript">
	function ShowSelected(dias){
		/* Para obtener el valor */
		//var cod = document.getElementById(dias).value;
		//alert(dias);

	}

	//Rechazo de creditos
	function RechSelected(){
		//Reference the Table.
			var grid = document.getElementById("Table1");

			//Reference the CheckBoxes in Table.
			var checkBoxes = grid.getElementsByTagName("INPUT");
			var cliente = "";
			var numero  = "";
			var dias    = "";
			var motivo1 = 0;
			var motivo  = "";
			var motivo3 = "";
			var solicita = "";
			var ajaxCalls = [];
			var huboError = false;

			//Loop through the CheckBoxes.
			for (var i = 0; i < checkBoxes.length; i++) {
				if (checkBoxes[i].checked && checkBoxes[i].type === 'checkbox') {
					var row = checkBoxes[i].closest("tr");
					var idreg = checkBoxes[i].getAttribute('data-id');
					// Orden real de columnas: 0 check, 1 Fecha, 2 Cliente, 3 Nombre, 4 Numero, 5 Monto, 6 Solicita, 7 Dias, 8 Motivo
					cliente = row.cells[2].innerText;
					numero  = row.cells[4].innerText;
					dias     = $('#'+numero).val();
					motivo1 = motivo1+1;
					motivo  = numero.concat(motivo1);
					motivo3 =  $('#'+motivo).val();
					solicita = row.cells[6].innerText;

					ajaxCalls.push($.ajax({
						url: "<?php echo site_url('ajax/sclicredirechaza'); ?>",
						dataType: 'json',
						type: 'POST',
						data: {'id': idreg, 'numero': numero, 'dias': dias, 'cliente': cliente, 'solicita': solicita, 'motivo': motivo3},
						success: function(data){
							if(!data || data.status !== 'ok'){
								huboError = true;
							}
						},
						error: function(){
							huboError = true;
						}
					}));
				}
			}

			if(ajaxCalls.length === 0){
				alert('Seleccione al menos un registro.');
				return;
			}

			$.when.apply($, ajaxCalls).always(function(){
				if(huboError){
					alert('Ocurrió un problema al rechazar uno o más documentos. Verifique antes de continuar.');
				}else{
					alert('Documentos rechazados');
				}
				location.reload(true);
			});

	}

	//Aprueba credito
	function GetSelected() {
			//Reference the Table.
			var grid = document.getElementById("Table1");

			//Reference the CheckBoxes in Table.
			var checkBoxes = grid.getElementsByTagName("INPUT");
			var cliente = "";
			var numero  = "";
			var dias    = "";
			var motivo1 = 0;
			var motivo  = "";
			var motivo3 = "";
			var montoc  = 0;
			var solicita = "";
			var ajaxCalls = [];
			var huboError = false;

			//Loop through the CheckBoxes.
			for (var i = 0; i < checkBoxes.length; i++) {
				if (checkBoxes[i].checked && checkBoxes[i].type === 'checkbox') {
					var row = checkBoxes[i].closest("tr");
					var idreg = checkBoxes[i].getAttribute('data-id');
					// Orden real de columnas: 0 check, 1 Fecha, 2 Cliente, 3 Nombre, 4 Numero, 5 Monto, 6 Solicita, 7 Dias, 8 Motivo
					cliente = row.cells[2].innerText;
					numero  = row.cells[4].innerText;
					dias     = $('#'+numero).val();
					motivo1 = motivo1+1;
					motivo  = numero.concat(motivo1);
					motivo3 =  $('#'+motivo).val();
					montoc = row.cells[5].innerText;
					solicita = row.cells[6].innerText;

					ajaxCalls.push($.ajax({
						url: "<?php echo site_url('ajax/sclicredi'); ?>",
						dataType: 'json',
						type: 'POST',
						data: {'id': idreg, 'numero': numero, 'dias': dias, 'cliente': cliente, 'solicita': solicita, 'motivo': motivo3},
						success: function(data){
							if(!data || data.status !== 'ok'){
								huboError = true;
							}
						},
						error: function(){
							huboError = true;
						}
					}));
				}
			}

			if(ajaxCalls.length === 0){
				alert('Seleccione al menos un registro.');
				return;
			}

			$.when.apply($, ajaxCalls).always(function(){
				if(huboError){
					alert('Ocurrió un problema al aprobar uno o más créditos. Verifique antes de continuar.');
				}else{
					alert('Documentos aprobados correctamente');
				}
				location.reload(true);
			});

	}
</script>
<?php } ?>

<div class="cc-wrap">

<?php if ($form->tipo->insertValue == 'CT') { ?>
	<div class="cc-header">
		<h2>Aprobación de Créditos Puntuales</h2>
	</div>
<?php } ?>

<div class="cc-table-container">
<table id="Table1" class="cc-table">
	<thead>
    <tr>
        <th style="width:34px;">&nbsp;</th>
        <th>Fecha</th>
        <th>Cliente</th>
        <th>Nombre o Razón Social</th>
        <th>Número</th>
        <th>Monto</th>
        <th>Solicita</th>
        <th>Días Cred.</th>
        <th>Motivo</th>
    </tr>
	</thead>
	<tbody>
    <?php
    //Busqueda en sclicredi
    $mSQL="SELECT a.id, a.fecha, a.codcli, a.numero, a.monto, a.crediact, a.saldo, a.credidpn, a.credislta,b.nombre
		   FROM sclicredi as a
		   LEFT JOIN scli as b on a.codcli=b.cliente
		   WHERE status='P'";
	$query  = $this->db->query($mSQL);
	$motivo = 1;
	$hayFilas = false;
	foreach ($query->result() as $row){
			$hayFilas  = true;
			$fecha     = $row->fecha;
			$codcli    = $row->codcli;
			$numero    = $row->numero;
			$monto     = $row->monto;
			$crediact  = $row->crediact;
			$saldo     = $row->saldo;
			$credidpn  = $row->credidpn;
			$credislta = $row->credislta;
			$nombre    = $row->nombre;
			$motivo    = $motivo;
			$motivo1   = $numero.$motivo;

			//echo $motivo1;
			?>

			<tr>
				<td class="cc-check"><input type="checkbox" data-id="<?php echo $row->id; ?>"/></td>
				<td class="cc-center" data-label="Fecha"><?php echo $fecha;    ?></td>
				<td class="cc-center" data-label="Cliente"><span class="cc-badge"><?php echo $codcli; ?></span></td>
				<td class="cc-nombre" data-label="Nombre o Razón Social"><?php echo $nombre;?></td>
				<td class="cc-center" data-label="Número"><?php echo $numero;   ?></td>
				<td class="cc-monto" data-label="Monto"><?php echo $monto;    ?></td>
				<td class="cc-right" data-label="Solicita"><?php echo $credislta;?></td>
				<td class="cc-center" data-label="Días Cred.">
					<select class="cc-select" id="<?php echo $numero; ?>" name="dias" onchange="ShowSelected($('#<?php echo $numero; ?>').val());">
						<option value="1">1</option>
						<option value="2">2</option>
						<option value="3">3</option>
						<option value="4">4</option>
						<option value="5">5</option>
					</select>
				</td>
				<td class="cc-left" data-label="Motivo">
					<input type="text" class="cc-motivo" id="<?php echo $motivo1; ?>" name="<?php echo $motivo1; ?>" maxlength="100" placeholder="Escriba el motivo...">
				</td>
			</tr>

	<?php } ?>
	<?php if (!$hayFilas) { ?>
		<tr>
			<td colspan="9" class="cc-empty">No hay créditos puntuales pendientes por aprobar.</td>
		</tr>
	<?php } ?>
	</tbody>
</table>
</div>

<div class="cc-actions">
	<button type="button" class="cc-btn cc-btn-approve" onclick="GetSelected()">Aprobar Créditos</button>
	<button type="button" class="cc-btn cc-btn-reject" onclick="RechSelected()">Rechazar Créditos</button>
</div>

</div>

<?php //echo $form_end; ?>