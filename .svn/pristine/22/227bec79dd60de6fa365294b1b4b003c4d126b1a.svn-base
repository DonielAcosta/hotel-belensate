<?php
/**
 * ProteoERP
 *
 * @autor    Carlos Pina
 * @license  GNU GPL v3
*/

$mSQL 	= 'SELECT valor FROM valores WHERE nombre="TITULO1"';
$titulo = $this->datasis->dameval($mSQL); 
?>

<!DOCTYPE html>

<html>
	<head>
		<link rel="shortcut icon" href="../images/proteo/logo.png">
		<?php echo $script; ?>
		<style type='text/css'>
			.button2{
				font-family:arial;
				text-decoration:none;
				padding: 10px 50px;
				font-weight:bold;
				font-size:12px;color:#FFFFFF;
				background-color:#4C77A0;
				border-radius:6px;
				border:2px solid #FFFFFF;
				width: 100px;
				display: inline-block;
				text-align: center;
			}
			
			.button2:hover{
				opacity: 0.6;
				text-decoration:none;
			}
			
			.button2:focus{
				opacity: 0.6;
				text-decoration:none;
			}
		</style>
		<script src='../assets/default/script/jquery-ui.custom.min.js'></script>
		<link rel='stylesheet' href='../assets/default/css/themes/redmond/jquery-ui-1.8.18.custom.css' />
		<script language="javascript" type="text/javascript">
			$(document).ready(function() {
				$("#socio").val("");
				$("#cara2").hide();
				$("#cara3").hide();
				$("#cara4").hide();
				$("#fmotivo").val("");
				$("#fmarca").val("");
				$("#fmodelo").val("");
				$("#fplaca").val("");
				$("#fnombres").val("");
				$("#fapellidos").val("");
				$("#fcedula").val("");
				$("#festado").val("");
				$("#fautoriza").val("");
			});
			
			function busca(){
				var socio = $("#socio").val();
				if(socio!=""){
					$.ajax({
						url:  "<?php echo site_url('ventas/socmov/busca'); ?>",
						type: "POST",
						dataType: "json",
						data: {'socio': socio},
						success:
						function(data){
							encuentra= data.encuentra;
							if(encuentra=='S'){
								nombre 	 = data.nombre;
								apellido = data.apellido;
								cedula 	 = data.cedula;
								status 	 = data.status;
								tipo 	 = data.tipo;
								foto 	 = data.foto;
								cana	 = data.cana;
								amarillo = data.amarillo;
								
								$('#snombre').text(nombre);
								$('#sapellido').text(apellido);
								$('#scedula').text(cedula);
								$('#sstatus').text(status);
								$('#stipo').text(tipo);
								setfoto(foto);
								$("#eestatus").css("background-color","#FFFFFF");
								$("#eestatus").text("");
								
								if((tipo=='SOCIO' || tipo=='EXTERNO') && status=='I'){
									$("#eestatus").css("background-color","#BFBFBF");
									$("#eestatus").text("Posee estatus inactivo");
									$("#eestatus").css("color","#FF0000");
								}

								if((tipo=='SOCIO' || tipo=='EXTERNO') && status=='R'){
									$("#eestatus").css("background-color","#BFBFBF");
									$("#eestatus").text("Posee estatus retirado");
									$("#eestatus").css("color","#FF0000");
								}

								if((tipo=='SOCIO' || tipo=='EXTERNO') && status=='S'){
									$("#eestatus").css("background-color","#BFBFBF");
									$("#eestatus").text("Posee estatus sancionado");
									$("#eestatus").css("color","#FF0000");
								}

								if(tipo=='SOCIO' && status=='A'){
									if(cana<amarillo){
									$("#eestatus").css("background-color","#008000");
									$("#eestatus").text("Posee "+cana+" cuotas vencidas");
									$("#eestatus").css("color","#FFFFFF");
									}else if(cana==amarillo && cana!=undefined){
										$("#eestatus").css("background-color","#FFFF00");
										$("#eestatus").text("Tiene "+cana+" coutas vencidas");
										$("#eestatus").css("color","#000000");
									}else if(cana>amarillo){
										$("#eestatus").css("background-color","#FF0000");
										$("#eestatus").text("Debe "+cana+" cuotas");
										$("#eestatus").css("color","#FFFFFF");
									}else if(cana==undefined){
										$("#eestatus").css("background-color","#FFFFFF");
									}else{
										$("#eestatus").css("background-color","#FFFFFF");
									}
								}

								if(tipo=='EXTERNO' && status=='A'){
									const d = new Date();
									let day = d.getDay();

									var dt 		= new Date();
									var time 	= dt.getHours() + ":" + dt.getMinutes() + ":" + dt.getSeconds();

									var domingo 	= data.domingo;
									var lunes 		= data.lunes;
									var martes 		= data.martes;
									var miercoles 	= data.miercoles;
									var jueves 		= data.jueves;
									var viernes 	= data.viernes;
									var sabado 		= data.sabado;

									var turno 	= data.turno;
									var horadi	= data.horadi;
									var horadf	= data.horadf;
									var horati	= data.horati;
									var horatf	= data.horatf;
									var horani	= data.horani;
									var horanf	= data.horanf;

									if(day==0){
										var dia = 'domingo';
										if(domingo=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(day==1){
										var dia = 'lunes';
										if(lunes=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(day==2){
										var dia = 'martes';
										if(martes=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(day==3){
										var dia = 'miercoles';
										if(miercoles=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(day==4){
										var dia = 'jueves';
										if(jueves=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(day==5){
										var dia = 'viernes';
										if(viernes=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(day==6){
										var dia = 'sabado';
										if(sabado=='S'){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}
									
									if(turno=='D'){
										if(time >= horadi && time <= horatf){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(turno=='N'){
										if(time >= horani && time <= horanf){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(turno=='T'){
										if(time >= horadi && time <= horanf){
											var pasa = 'S';
										}else{
											var pasa = 'N';
										}
									}

									if(pasa=='S'){
										$("#eestatus").text("Adelante");
										$("#eestatus").css("background-color","#008000");
										$("#eestatus").css("color","#FFFFFF");
									}else{
										$("#eestatus").text("Fuera de horario");
										$("#eestatus").css("background-color","#ED0000");
										$("#eestatus").css("color","#FFFFFF");
									}
								}
								
							}else{
								$('#snombre').text('');
								$('#sapellido').text('');
								$('#scedula').text('');
								$('#sstatus').text('');
								$('#stipo').text('');
								setfoto(foto=0);
								$("#eestatus").css("background-color","#FFFFFF");
								$("#eestatus").text("");
							}
						}
					});
				}
			}
			
			function setfoto(foto){
				$('#fotosocio tr').remove(); 
				var event_data='';
				if(foto==0){
					event_data += '<tr><td><img src="../images/ndisp.jpg" alt="" width="100%" height="100%" /></td></tr>';
				}else{
					event_data += '<tr><td><img src="'+foto+'" alt="Ocurrio un problema con la foto" width="100%" height="100%" /></td></tr>';
				}
				$('#fotosocio').append(event_data);
			}
			
			function modulo_socio(){
				var socio = $("#socio").val();
				var nombre= $('#snombre').text();
				
				if(socio != '' && nombre != ''){
					$.post("'.site_url('ventas/socmov/creafromsocmov/N').'/"+socio("-")+"/create",
					function(data){
						$("#ffact").html(data);
						$("#ffact").dialog( "open" );
					});
				}
			}

			function verexterno(){
				var socio 	= $("#socio").val();
				var tipo	= $("#stipo").text();

				if(socio===''){
					alert('Debe introducir un numero de accion');
				}else if(tipo!='EXTERNO'){
					alert('Este boton es solo para consultar externos');
				}else{
					$("#cara1").hide();
					$("#cara2").show();
					$("#cara3").hide();
					$("#cara4").hide();
					$.ajax({
						url:  "<?php echo site_url('ventas/socmov/buscaexterno'); ?>",
						type: "POST",
						dataType: "json",
						data: {'socio': socio},
						success:
						function(data){
							$("#titulo").text("EXTERNO");
							$("#titulo2").text("DATOS ADMINISTRATIVOS");
							$("#titulo3").text("DATOS PERSONALES");
							$("#titulo4").text("HORARIOS");
							$('#datosaccion tr').remove(); 
							var event_data = '';

							event_data += '<tr>';
								event_data += '<td>Carnet:</td>';
								event_data += '<td>'+data.carnet+'</td>';
								event_data += '<td>Codigo:</td>';
								event_data += '<td>'+data.codigo+'</td>';
								event_data += '<td>Condicion:</td>';
								event_data += '<td>'+data.condicion+'</td>';
								event_data += '<td>Area:</td>';
								event_data += '<td>'+data.area+'</td>';
								event_data += '<td>Estatus:</td>';
								event_data += '<td>'+data.estatus+'</td>';
							event_data += '</tr>';

							$('#datosaccion').append(event_data);

							$('#datosocio tr').remove(); 
							var event_data = '';

							event_data += '<tr>';
								event_data += '<td>Cargo:</td>';
								event_data += '<td>'+data.cargo+'</td>';
								event_data += '<td>Cedula:</td>';
								event_data += '<td>'+data.cedula+'</td>';
								event_data += '<td>Apellidos:</td>';
								event_data += '<td>'+data.apellidos+'</td>';
								event_data += '<td>Nombres:</td>';
								event_data += '<td>'+data.nombres+'</td>';
								event_data += '<td>Genero:</td>';
								event_data += '<td>'+data.genero+'</td>';
							event_data += '</tr>';

							$('#datosocio').append(event_data);

							$('#datosbenefi tr').remove(); 
							var event_data = '';

							event_data += '<tr><td><table style="width:100%;">';
							event_data += '<tr>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Turno</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;" colspan="2">Ma&ntilde;a&ntilde;a</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;" colspan="2">Tarde</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;" colspan="2">Noche</td>';
							event_data += '</tr>';

							event_data += '<tr>';
								event_data += '<td style="border: 1px outset #000000;">'+data.turno+'</td>';
								event_data += '<td style="border: 1px outset #000000;">Desde: '+data.horaid+'</td>';
								event_data += '<td style="border: 1px outset #000000;">Hasta: '+data.horaif+'</td>';
								event_data += '<td style="border: 1px outset #000000;">Desde: '+data.horatd+'</td>';
								event_data += '<td style="border: 1px outset #000000;">Hasta: '+data.horatf+'</td>';
								event_data += '<td style="border: 1px outset #000000;">Desde: '+data.horand+'</td>';
								event_data += '<td style="border: 1px outset #000000;">Hasta: '+data.horanf+'</td>';
							event_data += '</tr>';

							event_data += '<tr>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Lunes</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Martes</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Miercoles</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Jueves</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Viernes</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Sabado</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">Domingo</td>';
							event_data += '</tr>';

							event_data += '<tr>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.lunes+'</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.martes+'</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.miercoles+'</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.jueves+'</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.viernes+'</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.sabado+'</td>';
								event_data += '<td align="center" style="border: 1px outset #000000;">'+data.domingo+'</td>';
							event_data += '</tr>';

							event_data += '</table></td></tr>';

							$('#datosbenefi').append(event_data);
						}
					});
				}
			}

			function versocio(origen){
				var socio 	= $("#socio").val();
				var tipo	= $("#stipo").text();

				if(origen=='t'){
					$("#titulo").text("TRANSEUNTE");
				}
				if(origen=='s'){
					$("#titulo").text("SOCIO");
				}

				if(socio===''){
					alert('Debe introducir un numero de accion');
				}else if(tipo=='EXTERNO'){
					alert('Debe consultar haciendo click en Externo');
				}else if(tipo=='SOCIO' && origen=='t'){
					alert('Debe consultar haciendo click en Socio');
				}else if(tipo=='TRANSEUNTE' && origen=='s'){
					alert('Debe consultar haciendo click en Transeunte');
				}else{
					$("#cara1").hide();
					$("#cara2").show();
					$("#cara3").hide();
					$("#cara4").hide();
					$.ajax({
						url:  "<?php echo site_url('ventas/socmov/buscasocio'); ?>",
						type: "POST",
						dataType: "json",
						data: {'socio': socio},
						success:
						function(data){
							$('#datosaccion tr').remove(); 
							var event_data = '';

							event_data += '<tr>';
								event_data += '<td>Status:</td>';
								event_data += '<td>'+data.status+'</td>';
								event_data += '<td>Accion:</td>';
								event_data += '<td>'+data.accion+'</td>';
								event_data += '<td>Carnet:</td>';
								event_data += '<td>'+data.carnet+'</td>';
								event_data += '<td>Tipo:</td>';
								event_data += '<td>'+data.tipo+'</td>';
								event_data += '<td>Relacion:</td>';
								event_data += '<td>'+data.relacion+'</td>';
							event_data += '</tr>';

							event_data += '<tr>';
								event_data += '<td>Derivado:</td>';
								event_data += '<td>'+data.derivado+'</td>';
								event_data += '<td>Fecha I.:</td>';
								event_data += '<td>'+data.fechai+'</td>';
								event_data += '<td>Fecha R.:</td>';
								event_data += '<td>'+data.fechar+'</td>';
								event_data += '<td>Sede:</td>';
								event_data += '<td>'+data.sede+'</td>';
								event_data += '<td>Otro Club:</td>';
								event_data += '<td>'+data.otros+'</td>';
							event_data += '</tr>';
							
							$('#datosaccion').append(event_data);


							$('#datosocio tr').remove(); 
							var event_data = '';

							event_data += '<tr>';
								event_data += '<td>Genero:</td>';
								event_data += '<td>'+data.genero+'</td>';
								event_data += '<td>Apellidos:</td>';
								event_data += '<td>'+data.apellidos+'</td>';
								event_data += '<td>Nombres:</td>';
								event_data += '<td>'+data.nombres+'</td>';
								event_data += '<td></td>';
								event_data += '<td></td>';
							event_data += '</tr>';

							event_data += '<tr>';
								event_data += '<td>Cedula:</td>';
								event_data += '<td>'+data.cedula+'</td>';
								event_data += '<td>Nacionalidad:</td>';
								event_data += '<td>'+data.nacionalidad+'</td>';
								event_data += '<td>Fecha N.:</td>';
								event_data += '<td>'+data.fechan+'</td>';
								event_data += '<td>Edad:</td>';
								event_data += '<td>'+data.edad+'</td>';
							event_data += '</tr>';
							
							$('#datosocio').append(event_data);

							$('#datosbenefi tr').remove(); 
							var event_data = '';

							event_data += '<tr><td><table style="width:100%;">';
							event_data += '<tr>';
							event_data += '<td align="center" style="border: 1px outset #000000;">Relacion:</td>';
							event_data += '<td align="center" style="border: 1px outset #000000;">Genero:</td>';
							event_data += '<td align="center" style="border: 1px outset #000000;">Apellidos:</td>';
							event_data += '<td align="center" style="border: 1px outset #000000;">Nombres:</td>';
							event_data += '<td align="center" style="border: 1px outset #000000;">Cedula:</td>';
							event_data += '</tr>';

							$.each(data.databenefi, function(index, value){
								event_data += '<tr>';
									event_data += '<td style="border: 1px outset #000000;">'+value.relacion+'</td>';
									event_data += '<td style="border: 1px outset #000000;">'+value.genero+'</td>';
									event_data += '<td style="border: 1px outset #000000;">'+value.apellidos+'</td>';
									event_data += '<td style="border: 1px outset #000000;">'+value.nombres+'</td>';
									event_data += '<td style="border: 1px outset #000000;">'+value.cedula+'</td>';
								event_data += '</tr>';
							});

							event_data += '</table></td></tr>';

							$('#datosbenefi').append(event_data);
						}
					});
				}
			}

			function eventuales(){
				$("#cara1").hide();
				$("#cara2").hide();
				$("#cara3").show();
				$("#cara4").hide();
				$("#fcedula").focus();
			}

			function add_acomp(){
				var arr = $('input[id^="cedu_"]');
				var ind = 0;
				var event_data = '';

				$.each(arr, function(){
					ind++;
				});

				event_data += '<tr id=tr_'+ind+'>';
					event_data += '<td align="center" style="border: 1px outset #000000;"><input style="width:95%;border-color:transparent;" value="" type="text" name = "cedu_'+ind+'" id = "cedu_'+ind+'"></td>';
					event_data += '<td align="center" style="border: 1px outset #000000;"><input style="width:95%;border-color:transparent;" value="" type="text" name = "apel_'+ind+'" id = "apel_'+ind+'"></td>';
					event_data += '<td align="center" style="border: 1px outset #000000;"><input style="width:95%;border-color:transparent;" value="" type="text" name = "nomb_'+ind+'" id = "nomb_'+ind+'"></td>';
					event_data += '<td align="center" style="border: 1px outset #000000;cursor:pointer;" id = "delete_'+ind+'" title="Eliminar Acompa&ntilde;ante" onclick="delacomp('+ind+');"><img src="../images/delete.png" alt="none" width="12" height="12"></td>';
				event_data += '</tr>';

				$('#dacompanan').append(event_data);
			}

			function delacomp(id){
				var ind = id.toString();
				$('#tr_'+ind).remove();
			}

			function saveeventuales(){
				var fcedula 	= $("#fcedula").val();
				var fapellidos 	= $("#fapellidos").val();
				var fnombres 	= $("#fnombres").val();
				var fmotivo 	= $("#fmotivo").val();
				var fautoriza 	= $("#fautoriza").val();

				var fmarca 		= $("#fmarca").val();
				var fmodelo 	= $("#fmodelo").val();
				var fplaca 		= $("#fplaca").val();
				var festado 	= $("#festado").val();

				var acomp 		= [];

				if(fcedula===''){
					$("#fcedula").css("border-color", "red");
					alert("Campo Cedula es Obligatorio");
					$("#fcedula").focus();

				}else if(fapellidos===''){
					$("#fapellidos").css("border-color", "red");
					alert("Campo Apellidos es Obligatorio");
					$("#fapellidos").focus();
				}else if(fnombres===''){
					$("#fnombres").css("border-color", "red");
					alert("Campo Nombres es Obligatorio");
					$("#fnombres").focus();
				}else if(fmotivo===''){
					$("#fmotivo").css("border-color", "red");
					alert("Campo Motivo es Obligatorio");
					$("#fmotivo").focus();
				}else if(fautoriza===''){
					$("#fautoriza").css("border-color", "red");
					alert("Campo Autorizado por es Obligatorio");
					$("#fautoriza").focus();
				}else{
					var arr = $('input[id^="cedu_"]');
					var ind = 0;

					$.each(arr, function(){
						var cedula = $("#cedu_"+ind).val();
						var apelli = $("#apel_"+ind).val();
						var nombre = $("#nomb_"+ind).val();

						if(cedula===''){
							$("#cedu_"+ind).css("border-color", "red");
							alert("Campo Cedula es Obligatorio");
							$("#cedu_"+ind).focus();
							return false;
						}

						if(apelli===''){
							$("#apel_"+ind).css("border-color", "red");
							alert("Campo Apelldios es Obligatorio");
							$("#apel_"+ind).focus();
							return false;
						}

						if(nombre===''){
							$("#nomb_"+ind).css("border-color", "red");
							alert("Campo Nombres es Obligatorio");
							$("#nomb_"+ind).focus();
							return false;
						}

						acomp.push({
							cedula: cedula, 
							apelli: apelli,
							nombre: nombre
						});

						ind++;
					});

					$.ajax({
						url:  "<?php echo site_url('ventas/socmov/saveeventu'); ?>",
						type: "POST",
						dataType: "json",
						data: {
								'fcedula'	: 	fcedula, 
								'fapellidos': 	fapellidos, 
								'fnombres'	: 	fnombres, 
								'fmotivo'	: 	fmotivo, 
								'fautoriza'	: 	fautoriza,
								'fmarca'	: 	fmarca,  
								'fmodelo'	: 	fmodelo, 
								'fplaca'	: 	fplaca, 
								'festado'	: 	festado,
								'acompana'	:	acomp
							},
						success:
						function(data){
							
						}
					});
				}

				alert("Datos Guardados");
				location.reload();
			}

			function verreportes(){
				$("#cara1").hide();
				$("#cara2").hide();
				$("#cara3").hide();
				$("#cara4").show();
			}

			function verrep(reporte){
				window.open('../reportes/ver/SMOVECU/SCLI/');
				/*
				$.ajax({
					url:  "<?php echo site_url('ventas/socmov/abrereporte'); ?>",
					type: "POST",
					dataType: "json",
					data: {'reporte': reporte},
					success:
					function(data){
					}
				});*/
			}
		</script>
	</head>
	<body style='background-color:#FFFFFF;'>
		<div id='cara1'>
		<table border=0 align='center' style='border-style:solid;margin-top: 30px;height:550px;width:1000px;background-color:#E3EBF2;border: 14px outset #577EA4;' cellspacing='0' cellpadding='0'>
			<tr>
				<td align='center' style='width:100%;background-color:#FFFFFF;' colspan='3'>
					<table align='center' style='width:100%' border=0>
						<tr>
							<td align='center' style='width:20%'><img src="../images/logo250x60.png" alt="Logo" width="50" height="40"></td>
							<td style='color:#385672;font-size:16pt;font-weight:bold;height:60px;text-align:center;background-color:#FFFFFF;'>
								<?php echo $titulo; ?>
							</td>
							<td style='width:20%'></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan='3' style='font-weight:bold;height:30px;text-align:center;background-color:#74A9DD;'>Control de Entradas y Salidas</td>
			</tr>
			<tr>
				<td style='width:20%;vertical-align:top;'><img src="../images/policia_low.png" alt="none" width="250" height="350"></td>
				<td style='width:50%;vertical-align:top;' align='center'>
					<table border=0 style='width:90%;margin-top: 20px;border: 8px outset #577EA4;' cellspacing='0' cellpadding='0'>
						<tr>
							<td align='center' style='height:20px;text-align:center;background-color:#74A9DD;font-weight:bold;font-size:9pt;'>Identificacion del Socio</td>
						</tr>
						<tr>
							<td colspan='2' align='center'>
								<table style='width:100%;background-color:#D0DCE8;' cellspacing='0' cellpadding='0'>
									<td style='font-size:14pt;text-align:center;'>Identif&iacute;quese:</td>
									<td style='font-size:14pt;text-align:center;height:50px;'>
										<input maxlength="10" size="10" style = 'text-align:center;background-color:#E8E8CF;color:#A52A2A;font-size:16pt;' autofocus type = 'text' name = 'socio' id='socio' onkeyup='busca();'>
									</td>
								</table>
							</td>
						</tr>
						<tr>
							<td style='height:250px;'>
								<table style='width:100%;height:100%;background-color:#D0DCE8;' border=0>
									<tr>
										<td style='vertical-align:top;width:40%;height:100%;border: 2px outset #577EA4;background-color:#FFFFFF;' align='center'>
											<table style='width:100%;height:100%;' id='fotosocio'>
											
											</table>
										</td>
										<td style='vertical-align:top;border: 2px outset #577EA4;background-color:#FFFFFF;'>
											<table style='height:220px;width:100%;background-color:#FFFFFF;border: 0px outset #577EA4;'>
												<td align='center' colspan='2' style='height:20px;text-align:center;background-color:#74A9DD;font-weight:bold;font-size:9pt;'>Datos del Socio</td>
												<tr>
													<td style='width:40%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;'>Nombres</td>
													<td style='width:60%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;' id='snombre'></td>
												</tr>
												<tr>
													<td style='width:40%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;'>Apellidos</td>
													<td style='width:600%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;' id='sapellido'></td>
												</tr>
												<tr>
													<td style='width:40%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;'>C&eacute;dula</td>
													<td style='width:60%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;' id='scedula'></td>
												</tr>
												<tr>
													<td style='width:40%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;'>Estatus</td>
													<td style='width:60%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;' id='sstatus'></td>
												</tr>
												<tr>
													<td style='width:40%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;'>Tipo</td>
													<td style='width:60%;font-size:10pt;font-weight:bold;background-color:#D0DCE8;' id='stipo'></td>
												</tr>
												<tr>
													<td colspan='2' style='height:20px;text-align:center;background-color:#74A9DD;font-weight:bold;font-size:9pt;'>Mensaje</td>
												</tr>
												<tr>
													<td colspan='2'>
														<table style='width:100%;background-color:#FFFFFF;'>
															<tr>
																<td style='text-align:center;height:30px;background-color:#FFFFFF;font-weight:bold;' id='eestatus'></td>
															</tr>
														</table>
													</td>
												</tr>
												
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
				<td style='vertical-align:top;' align='center'>
					<table align='center' style='border-style:solid;width:90%;height:81%;margin-top: 20px;border: 8px outset #577EA4;' cellspacing='0' cellpadding='0'>
						<tr>
							<td align='center' style='text-align:center;background-color:#74A9DD;font-weight:bold;font-size:9pt;'>Menu de Opciones</td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='abrir' onclick='salir();'>Abrir</a></td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='socios' onclick='versocio("s");'>Socio</a></td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='modulo_socio' onclick='modulo_socio();'>Invitados</a></td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='transeunte' onclick='versocio("t");'>Traseunte</a></td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='eventuales();'>Eventuales</a></td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='externo' onclick='verexterno("e");'>Externo</a></td>
						</tr>
						<tr>
							<td align='center'><a tabindex='1' class='button2' href='#' id='salir' onclick='verreportes();'>Reportes</a></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		</div>
		<div id='cara2'>
			<table border=0 align='center' style='border-style:solid;margin-top: 30px;height:550px;width:1000px;background-color:#E3EBF2;border: 14px outset #577EA4;' cellspacing='0' cellpadding='0'>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='titulo' style='border: 1px outset #1E90FF;text-align:center;background-color:#A52A2A;color:#FFFFFF;font-weight:bold;' ></td>
							</tr>
						</table>
					</td>
				</tr>
			
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='titulo2' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DE LA ACCION</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' id='datosaccion'>
										
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='tirulo3' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DEL SOCIO</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' id='datosocio'>
										
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='titulo4' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >BENEFICIARIOS</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' id='datosbenefi'>
										
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr><td><input type="button" value="Volver" onclick="location.reload()"/></td></tr>
			</table>
		</div>

		<div id='cara3'>
			<table border=0 align='center' style='border-style:solid;margin-top: 30px;height:550px;width:1000px;background-color:#E3EBF2;border: 14px outset #577EA4;' cellspacing='0' cellpadding='0'>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='border: 1px outset #1E90FF;text-align:center;background-color:#A52A2A;color:#FFFFFF;font-weight:bold;' >INGRESOS EVENTUALES</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DEL RESPONSABLE</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' id='dresponsable'>
										<tr>
											<td align="center" style="border: 1px outset #000000;">Cedula:</td>
											<td align="center" style="border: 1px outset #000000;"><input style="border-color:transparent;" value="" type="text" id="fcedula" name="fcedula"></td>
											<td align="center" style="border: 1px outset #000000;">Apellidos:</td>
											<td align="center" style="border: 1px outset #000000;"><input style="border-color:transparent;" value="" type="text" id="fapellidos" name="fapellidos"></td>
											<td align="center" style="border: 1px outset #000000;">Nombres:</td>
											<td align="center" style="border: 1px outset #000000;"><input style="border-color:transparent;" value="" type="text" id="fnombres" name="fnombres"></td>
										</tr>
										<tr>
											<td align="center" style="border: 1px outset #000000;">Motivo de Ingreso:</td>
											<td align="center" style="border: 1px outset #000000;" colspan="6"><input style='width:99%;border-color:transparent;' type="text" id="fmotivo" name="fmotivo"></td>
										</tr>
										<tr>
											<td align="center" style="border: 1px outset #000000;">Autoriado por:</td>
											<td colspan="2" align="center" style="border: 1px outset #000000;"><input style='width:96%;border-color:transparent;' type="text" id="fautoriza" name="fautoriza"></td>
											<td colspan="3"></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DEL VEHICULO</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' id='dvehiculo'>
										<tr>
											<td align="center" style="border: 1px outset #000000;">Marca:</td>
											<td align="center" style="border: 1px outset #000000;"><input style="border-color:transparent;" value="" type="text" id="fmarca" name="fmarca"></td>
											<td align="center" style="border: 1px outset #000000;">Modelo:</td>
											<td align="center" style="border: 1px outset #000000;"><input style="border-color:transparent;" value="" type="text" id="fmodelo" name="fmodelo"></td>
											<td align="center" style="border: 1px outset #000000;">Placa:</td>
											<td align="center" style="border: 1px outset #000000;"><input style="border-color:transparent;" value="" type="text" id="fplaca" name="fplaca"></td>
										</tr>
										<tr>
											<td align="center" style="border: 1px outset #000000;">Estado del Vehiculo:</td>
											<td align="center" style="border: 1px outset #000000;" colspan="6"><input style='width:99%;border-color:transparent;' value="" type="text" id="festado" name="festado"></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DE LOS ACOMPA&Ntilde;ANTES</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 330px;' id='dacompanan'>
										<tr>
											<td align="center" style="border: 1px outset #000000;width:20%;">Cedula</td>
											<td align="center" style="border: 1px outset #000000;width:40%;">Apellidos</td>
											<td align="center" style="border: 1px outset #000000;width:40%;">Nombres</td>
											<td style='text-align:center;border: 1px outset #000000;cursor:pointer;' href=# onclick="add_acomp();" title='Agregar Persona'>
												<img src="../images/agrega4.png" alt="none" width="14" height="14">
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<td><input type="button" value="Volver"  onclick="location.reload()"/></td>
								<td><input type="button" value="Guardar" onclick="saveeventuales();"/></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>

		<div id='cara4'>
			<table border=0 align='center' style='border-style:solid;margin-top: 30px;height:550px;width:500px;background-color:#E3EBF2;border: 14px outset #577EA4;' cellspacing='0' cellpadding='0'>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='border: 1px outset #1E90FF;text-align:center;background-color:#A52A2A;color:#FFFFFF;font-weight:bold;' >REPORTES</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;vertical-align:top;'>
						<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
							<tr><td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='verrep("rt");'>REG. EVENTUALES</a></td></tr>
							<tr><td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='verrep("re");'>REG. EXTERNOS</a></td></tr>
							<tr><td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='verrep("me");'>MOV. EVENTUALES</a></td></tr>
							<tr><td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='verrep("ms");'>MOV. SOCIOS</a></td></tr>
							<tr><td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='verrep("me");'>MOV. EXTERNOS</a></td></tr>
							<tr><td align='center'><a tabindex='1' class='button2' href='#' id='especial' onclick='verrep("mt");'>MOV. TODOS</a></td></tr>
						</table>
					</td>
				</tr>

				<tr><td><input type="button" value="Volver" onclick="location.reload()"/></td></tr>
			</table>
		</div>
	</body>
</html>
