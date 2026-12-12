<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
/*
 * MaxSoftWeb
 *
 * @Author Carlos Piña
*/
?>

<!DOCTYPE html>

<html lang='en'>
	<head>
		<style type='text/css'>
			.button{
				font-family:arial;
				text-decoration:none;
				padding: 6px 70px;
				font-weight:bold;
				font-size:12px;color:#ffffff;
				background-color:#1883ba;
				border-radius:8px;
				border:2px solid #FFFFFF;
			}
			.button:hover{
				opacity: 0.6;
				text-decoration:none;
			}
			.button:focus{
				opacity: 0.6;
				text-decoration:none;
			}
		</style>
		<script language='javascript' type='text/javascript' src='../system/jquery/jquery-3.3.1.min.js'></script>
		<script>
			$(function() {
				$('#espere').hide();
				$('#noespere').show();
				var div = parseFloat($('#dividendo').val());
				var a = Intl.NumberFormat('de-DE').format(div);
				$('#diviformat').text('Divide Entre:'+' '+a);
				getcheck();
			});
			
			function respaldar(){
				var namebackup = $('#namebackup').val();
				var hostname   = $('#hostname').val();
				var username   = $('#username').val();
				var password   = $('#password').val();
				
				$('#espere').show();
				$('#noespere').hide();
				$.ajax({
						url:  '<?php echo site_url('supervisor/reconversion/backup'); ?>',
						type: 'POST',
						data: {'namebackup': namebackup, 'hostname': hostname, 'username': username, 'password': password},
						success: function(data){
							$('#espere').hide();
							$('#noespere').show();
							alert(data);
							location.reload();
						}
				});
			}
			
			function getcheck(){
				$.ajax({
						url:  '<?php echo site_url('supervisor/reconversion/getvalue'); ?>',
						dataType: 'json',
						type: 'POST',
						data: {},
						success: function(data){
							var event_data = '';
							event_data += '<tr>';
							event_data += '<th>Tabla</th>';
							event_data += '<th>Activo</th>';
							event_data += '<th>Recon</th>';
							event_data += '<th>Campos</th>';
							event_data += '<tr>';
							$("#check tr").remove(); 
							
							var hh         = data.valores;
							var activos	   = [];
							
							$.each(hh, function(index, value){
								event_data += '<fieldset id="group1">';
								
								event_data += '<tr>';
								event_data += '<td align="left">'+value.table+'</td>';
								if(value.active=='S'){
									event_data += '<td><input onclick="Marktable()" name="'+value.table+'" id="'+value.table+'" type="checkbox"/></td>';
									activos.push(value.table);
								}else{
									event_data += '<td><input onclick="Marktable()" name="'+value.table+'" id="'+value.table+'" type="checkbox"/></td>';
								}
								event_data += '<td align="left">'+value.reconver+'</td>';
								event_data += '<td><input onclick="Gettable()" name="group1" value="'+value.table+'" type="radio"/></td>';
								event_data += '</tr>';
								
								event_data += '</fieldset>';
							});
							
							

							$("#check").append(event_data);
							
							activos.forEach(function(element) {
								$('#'+element).attr('checked', true);
							})		
						}
				});
			}
			
			function Marktable(){
				var grid       = document.getElementById("check");
				var checkBoxes = grid.getElementsByTagName("INPUT");
				var numero     = "";
				var row 	   = "";
				var activo     = "";
		
				for (var i = 0; i < checkBoxes.length; i++) {
					row = checkBoxes[i].parentNode.parentNode;
					numero  = row.cells[0].innerHTML;
					/*
					if (checkBoxes[i].checked){
						$.ajax({
								url:  '<?php echo site_url('supervisor/reconversion/marktable'); ?>',
								type: 'POST',
								data: {'numero': numero},
								success: function(data){
									
								}
						});
					}*/
					if ( document.getElementById(checkBoxes[i]).checked === false ) {
							alert(numero);
					}
				}
			}
			
			function todostabla(){
				$.ajax({
						url:  '<?php echo site_url('supervisor/reconversion/alltables'); ?>',
						type: 'POST',
						data: {},
						success: function(data){
							location.reload();
						}
				});
			}
			
			function ningunatabla(){
				$.ajax({
						url:  '<?php echo site_url('supervisor/reconversion/nonetables'); ?>',
						type: 'POST',
						data: {},
						success: function(data){
							location.reload();
						}
				});
			}
			
			function Gettable(){
				var radios = document.getElementsByTagName('input');
				var value;
				for (var i = 0; i < radios.length; i++) {
					if (radios[i].type === 'radio' && radios[i].checked) {
						// get value, set checked flag or do whatever you need to
						value = radios[i].value;    
						GetSelected(value);
					}
				}
			}
			
			function GetSelected(value){
				$.ajax({
						url:  '<?php echo site_url('supervisor/reconversion/showfields'); ?>',
						dataType: 'json',
						type: 'POST',
						data: {'tabla': value},
						success: function(data){
							var hh = data.valores;
							var activos	   = [];
							var event_data = '';
							event_data += '<tr>';
							event_data += '<th>Tabla</th>';
							event_data += '<th>Campo</th>';
							event_data += '<th>Activo</th>';
							event_data += '<th>Recon</th>';
							event_data += '<tr>';
							$("#checkfield tr").remove();
							
							$.each(hh, function(index, value){
								event_data += '<tr>';
								event_data += '<td>'+value.table+'</td>';
								event_data += '<td align="left">'+value.field+'</td>';
								if(value.active=='S'){
									event_data += '<td><input onclick="Markfield()" name="'+value.field+'" id="'+value.field+'" type="checkbox"/></td>';
									activos.push(value.field);
								}else{
									event_data += '<td><input onclick="Markfield()" name="'+value.field+'" id="'+value.field+'" type="checkbox"/></td>';
								}
								event_data += '<td>'+value.reconver+'</td>';
								event_data += '</tr>';
							});
							
							$("#checkfield").append(event_data);
							
							activos.forEach(function(element) {
								$('#'+element).attr('checked', true);
							})
						}
				});
			}
			
			function Markfield(){
				var grid       = document.getElementById("checkfield");
				var checkBoxes = grid.getElementsByTagName("INPUT");
				var numero     = "";
		
				for (var i = 0; i < checkBoxes.length; i++) {
					if (checkBoxes[i].checked){
						var row = checkBoxes[i].parentNode.parentNode;
						table  = row.cells[0].innerHTML;
						field  = row.cells[1].innerHTML;
						alert(table+' '+field);
						/*
						$.ajax({
							url:  '<?php echo site_url('supervisor/reconversion/marktable'); ?>',
							type: 'POST',
							data: {'numero': numero},
							success: function(data){
								
							}
						});*/
					}
				}
			}
		</script>
	</head>
	<body>
		<table cellspacing='10' cellpadding='0' style='width:100%;border: 1px outset #000000;background-color:#DDDDDD;'>
			<tr>
				<td colspan='3' style='border: 1px outset #000000;height:80px;background-color:#1D5A96;'>
					<table style='width:100%;'>
						<tr>
							<td style='width:500px;'>
								<img align='center' src='../assets/default/images/logo.png' width='250px' height='50px'/>
							</td>
							<td style='font-weight:bold;font-size:18pt;color:#FFFFFF;'>
								Reconversi&oacute;n Monetaria
							</td>
							<td>
								<img align='center' src='../images/proteo/finanzas.png' width='80px' height='50px'/>
							</td>
						</tr>
						
					</table>
				</td>
			</tr>
			<tr>
				<td style='border: 1px outset #000000;height:400px;width:130px;background-color:#FFFFFF;'>
					<table cellspacing='5' cellpadding='0' style='border-radius:8px;width:30%;margin: auto;border: 1px outset #000000;background-color:#1D5A96;height:250px;'>
						<tr>
							<td style='text-align:center;border: 0px outset #000000;height:60px;width:30px'>
								<img align='center' src='../images/proteo/repararbd.png'	width='100px' height='60px'/>
							</td>
							<td style='font-size:12pt;font-weight:bold;color:#FFFFFF;text-align:center;border: 0px outset #000000;height:60px;width:40px'>
								Respaldo de BD
							</td>
						</tr>
						<tr>
							<td style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								Nombre del respaldo:
							</td>
							<td style='border: 0px outset #000000;width:40px;'>
								<input class='input' style='font-weight:bold;text-align:center;width:150px;font-family:Verdana,arial;font-size:12pt;' maxlength='10' autofocus type='text' id='namebackup' value="rbs_<?php echo $namedb; ?>">
							</td>
						</tr>
						<tr>
							<td style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								HostName:
							</td>
							<td style='border: 0px outset #000000;width:40px;'>
								<input class='input' style='font-weight:bold;text-align:center;width:150px;font-family:Verdana,arial;font-size:12pt;' maxlength='10' type='text' id='hostname' value="localhost">
							</td>
						</tr>
						<tr>
							<td style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								UserName:
							</td>
							<td style='border: 0px outset #000000;width:40px;'>
								<input class='input' style='font-weight:bold;text-align:center;width:150px;font-family:Verdana,arial;font-size:12pt;' maxlength='10' type='text' id='username' value="datasis">
							</td>
						</tr>
						<tr>
							<td style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								Password:
							</td>
							<td style='border: 0px outset #000000;width:40px;'>
								<input class='input' style='font-weight:bold;text-align:center;width:150px;font-family:Verdana,arial;font-size:12pt;' maxlength='10' type='text' id='password' value="">
							</td>
						</tr>
						<tr>
							<td colspan='2' align='center' style='border: 0px outset #000000;height:80px;width:40px;'>
								<a class='button' href='#' id='button' onclick='respaldar();'>RespaldarDB</a>
							</td>
						</tr>
						<tr>
							<td style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								Ultimo Respaldo:
							</td>
							<td style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								<?php echo $backupdb; ?>
							</td>
						</tr>
					</table>
				</td>
				<td style='border: 1px outset #000000;height:400px;width:450px;background-color:#FFFFFF;text-align:center;'>
					<table id='espere' style='margin: auto;'>
						<tr>
							<td><img src='../images/doggydig.gif' width='300px' height='200px'/></td>
						</tr>
						<tr>
							<td style='font-size:12pt;font-weight:bold;color:#000000;'>
								Por Favor, Espere.......
							</td>
						</tr>
					</table>
					<table id='noespere' style='border-radius:8px;margin: auto;border: 1px outset #000000;height:250px;width:90%;background-color:#FFFFFF;'>
						<tr>
							<th colspan='2' style='border-radius:8px;background-color:#195793;color:#FFFFFF'>
								Tablas y Campos A Reconvertir
							</th>
						</tr>
						<tr>
							<th style='border-radius:8px;background-color:#2787E5;color:#FFFFFF'>
								Tablas / <b onclick='todostabla();' style='cursor:pointer;'>Todas</b> / <b onclick='ningunatabla();' style='cursor:pointer;'>Ninguna</b>
							</th>
							<th style='border-radius:8px;background-color:#2787E5;color:#FFFFFF'>
								Campos / <b onclick='todoscampos();' style='cursor:pointer;'>Todas</b> / <b onclick='ningunacampos();' style='cursor:pointer;'>Ninguna</b>
							</th>
						</tr>
						<tr>
							<td>
								<div style='overflow:auto;'>
									<table style='display:block;border-radius:8px;margin: auto;border: 0px outset #000000;height:280px;width:90%;background-color:#FFFFFF;'>
										<tr>
											<td style='height:300px;'>
												<table id='check' border=1>
													
												</table>
											</td>
										</tr>
									</table>
								</div>
							</td>
							<td>
								<div style='overflow:auto;'>
									<table style='display:block;border-radius:8px;margin: auto;border: 0px outset #000000;height:300px;width:90%;background-color:#FFFFFF;'>
										<tr>
											<td style='height:300px;'>
												<table id='checkfield' border=1>
													
												</table>
											</td>
										</tr>
									</table>
								</div>
							</td>
						</tr>
					</table>
				</td>
				<td style='border: 1px outset #000000;height:400px;width:200px;background-color:#FFFFFF;text-align:center;'>
					<table cellspacing='5' cellpadding='0' style='border-radius:8px;width:30%;margin: auto;border: 1px outset #000000;background-color:#1D5A96;height:300px;'>
						<tr>
							<td style='text-align:center;border: 0px outset #000000;height:60px;width:30px'>
								<img align='center' src='../images/proteo/supervisor.png'	width='100px' height='90px'/>
							</td>
						</tr>
						<tr>
							<td style='font-size:12pt;font-weight:bold;color:#FFFFFF;text-align:center;border: 0px outset #000000;height:30px;width:40px'>
								<input class='input' style='font-weight:bold;text-align:center;width:150px;font-family:Verdana,arial;font-size:12pt;' maxlength='15' type='text' id='dividendo' value="1000000">
							</td>
						</tr>
						<tr>
							<td id='diviformat' style='font-size:12pt;font-weight:bold;color:#FFFFFF;text-align:center;border: 0px outset #000000;height:30px;width:40px'>
								
							</td>
						</tr>					
						<tr>
							<td style='font-size:12pt;font-weight:bold;color:#FFFFFF;text-align:center;border: 0px outset #000000;height:30px;width:40px'>
								Aplicar Reconversion
							</td>
						</tr>
						<tr>
							<td align='center' colspan='2' style='text-align:left;border: 0px outset #000000;width:40px;font-size:10pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>
								<a align='center' class='button' href='#' id='button' onclick='reconvertir();'>Aplicar</a>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan='3' style='font-size:12pt;font-weight:bold;color:#FFFFFF;border: 1px outset #000000;height:30px;background-color:#1D5A96;'>
					Conectado a la BD: <?php echo $namedb; ?>
				</td>
			</tr>
			
		</table>
	</body>
</html>
