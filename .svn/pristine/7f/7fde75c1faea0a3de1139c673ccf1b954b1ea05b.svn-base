<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
######################################
# MamutSoft							 #
# Descrip: Vista del mantenimiento	 #
# @autor   Carlos Piña				 #
# @ultima  modificacion 06/04/2021	 #
######################################
?>
<html lang="es">
<head>
<link rel='shortcut icon' href='../images/proteo/logocabeza.png'>
<title>Proteoerp - Sistema de Tickets</title>
<style type = 'text/css'>
body{
	background-color:#FFFFFF;
}
.table-principal{
	height: 300px;
	width: 420px;
	border-width: 3px;
	border-style: ridge;
	border-color: #7F7F7F;
	margin: 0 auto;
	margin-top: 20px;
}
.title-table-header{
	height:40px;
	border:2px outset #7F7F7F;
	background-color:#225A91;
	font-weight:bold;
	font-size:16px;
	color:#FFFFFF;
	font-family:Times New Roman;
	text-align:center;
}
.td-contents{
	border:0px outset #7F7F7F;
}
.td-cedula{
	height:40px;
	text-align:center;
	font-weight:bold;
	background-color:#225A91;
	color:#FFFFFF;
	font-family:Times New Roman;
}
.td-name{
	height:40px;
	text-align:center;
	font-weight:bold;
	background-color:#225A91;
	color:#FFFFFF;
	font-family:Times New Roman;
}
.td-ticket{
	height:40px;
	text-align:center;
	font-weight:bold;
	background-color:#225A91;
	color:#FFFFFF;
	font-family:Times New Roman;
	font-size:22px;
}
.td-buton1{
	height:40px;
	text-align: center;
}
.td-buton2{
	height:40px;
	text-align: center;
}
.td-buton3{
	height:40px;
	text-align: center;
}
.td-buton4{
	height:40px;
	text-align: center;
}
.td-buton5{
	height:40px;
	text-align: center;
}
.td-buton6{
	height:40px;
	text-align: center;
}
.statement{
	height:40px;
	border:2px outset #7F7F7F;
	background-color:#E5E5E5;
	font-weight:bold;
	font-size:12px;
	color:#000000;
	font-family:Times New Roman;
	text-align:justify;
}
.boton{
	display: inline-block;
	width: 50.33%;
	font-family:Times New Roman;
	text-decoration:none;
	padding: 8px 50px;
	font-weight:bold;
	font-size:18px;color:#ffffff;
	background-color:#1883ba;
	border-radius:8px;
	border:2px solid #0016b0;
	text-align: center;
}
.boton:hover{
	opacity: 0.6;
	text-decoration:none;
}
.boton:focus{
	opacity: 0.6;
	text-decoration:none;
}
.boton2{
	display: inline-block;
	width: 50.33%;
	font-family:Times New Roman;
	text-decoration:none;
	padding: 8px 50px;
	font-weight:bold;
	font-size:18px;color:#000000;
	background-color:#96D196;
	border-radius:8px;
	border:2px solid #0016b0;
	text-align: center;
}
.boton2:hover{
	opacity: 0.6;
	text-decoration:none;
}
.boton2:focus{
	opacity: 0.6;
	text-decoration:none;
}
</style>
<script language='javascript' type='text/javascript' src='../system/jquery/jquery-3.3.1.min.js'></script>
<script>
	$(function() {
		limpia();
	});
	
	function claveprefencial(){
		var clave = '';
		
		$.ajax({
			url:  '<?php echo site_url('/ticket/ticketcli/claveprefen'); ?>',
			type: 'POST',
			dataType: 'json',
			async: false,
			data: {},
			success: function(data){
				clave = data.clave;
			}
		});
		
		return clave;
	}
	
	function escribe(){
		$('#numticket').show();
		$('#claveticket').hide();
		var escrito		= $('#rifci').val();
		var rifci		= escrito.toUpperCase();
		$('#rifci').val(rifci);
		let objstring	= new String($('#rifci').val());
		var cantidad 	= objstring.length;
		var cadena		= objstring.substr(-1,1);
		
		if(cantidad==1){
			if(rifci!='V' && rifci!='E' && rifci!='G' && rifci!='P' && rifci!='J' && rifci!='C'){
				alert('No cumple con el formato, el formato debe ser: V=Venezolano(a), E=Extranjero(a), G=Gobierno, P=Pasaporte, J=Jurídico o C=Consejo Comunal. Como primer carácter seguido del número de documento. Ej: V123456, J5555555, P56H454 ');
				limpia();
			}
		}
		
		if(cantidad>1){
			if(cadena!='0' && cadena!='1' && cadena!='2' && cadena!='3' && cadena!='4' && cadena!='5' && cadena!='6' && cadena!='7' && cadena!='8' && cadena!='9'){
				alert('No cumple con el formato, el formato debe ser: V=Venezolano(a), E=Extranjero(a), G=Gobierno, P=Pasaporte, J=Jurídico o C=Consejo Comunal. Como primer carácter seguido del número de documento. Ej: V123456, J5555555, P56H454 ');
				limpia();
			}
		}
		
		if(cantidad>=8){
			$.ajax({
				url:  '<?php echo site_url('/ticket/ticketcli/buscacliente'); ?>',
				type: 'POST',
				dataType: 'json',
				data: {'rifci': rifci},
				success: function(data){
					var cliente = data.dbnombre;
					if(cliente!=undefined){
						$('#nombrecli').text('BIENVENIDO, '+cliente);
					}else{
						$('#nombrecli').text('CLIENTE NO ENCONTRADO');
					}
				}
			});
		}else{
			$('#nombrecli').text('');
		}
	}
	
	function precios(){
		$('#numticket').show();
		$('#claveticket').hide();
		var rifci 		= $('#rifci').val();
		let objstring	= new String($('#rifci').val());
		var cantidad 	= objstring.length;
		var cadena		= objstring.substr(-3,3);
		var tipo		= 'S';
		recibe(rifci,cantidad,cadena,tipo);
	}
	
	function facturar(){
		$('#numticket').show();
		$('#claveticket').hide();
		var rifci 		= $('#rifci').val();
		let objstring	= new String($('#rifci').val());
		var cantidad 	= objstring.length;
		var cadena		= objstring.substr(-3,3);
		var tipo		= 'T';
		recibe(rifci,cantidad,cadena,tipo);
	}
	
	function presup(){
		$('#numticket').show();
		$('#claveticket').hide();
		var rifci 		= $('#rifci').val();
		let objstring	= new String($('#rifci').val());
		var cantidad 	= objstring.length;
		var cadena		= objstring.substr(-3,3);
		var tipo		= 'C';
		recibe(rifci,cantidad,cadena,tipo);
	}
	
	function caja(){
		alert('ESTA OPCION NO SE ENCUENTRA EN FUNCIONAMIENTO');
		return false;
		$('#numticket').show();
		$('#claveticket').hide();
		var rifci 		= $('#rifci').val();
		let objstring	= new String($('#rifci').val());
		var cantidad 	= objstring.length;
		var cadena		= objstring.substr(-3,3);
		var tipo		= 'J';
		recibe(rifci,cantidad,cadena,tipo);
	}
	
	function prefencial(){
		var clave = claveprefencial();
		var rifci = $('#rifci').val();
		
		if(clave===''){
			alert('DEBE DEFINIR UNA CLAVE PARA USAR ESTA OPCION, POR FAVOR SOLICITAR SOPORTE');
		}else{
			if(rifci===''){
				alert('DEBE INGRESAR UNA CEDULA O RIF');
				location.reload();
			}else{
				$('#numticket').hide();
				$('#claveticket').show();
				$('#clavepref').focus();
				ocultabotonesmenosreiniciar();
			}
		}
	}
	
	function recibe(rifci,cantidad,cadena,tipo){
		var tiempo = 3000;
		var existe = '';
		if(rifci===''){
			alert('DEBE INGRESAR UNA CEDULA O RIF');
			location.reload();
		}else{
			if(cantidad<8){
				alert('LA CEDULA O RIF DEBE CONTENER MAS DE 8 DIGITOS');
				location.reload();
			}else{
				existe = existeticket(cadena);
				if(existe=='N'){
					creaticket(rifci,cadena,tipo,tiempo);
					$('#nroticket').text('SU NRO DE TICKET ES: '+cadena);
				}else{
					var r = confirm('YA EXISTE UN TICKET IGUAL EN TRANSITO, DE CONTINUAR SE AGREGARA UN CUARTO DIGITO, DESEA CONTINUAR ??');
					if (r==true) {
						cadena = cadena+'0';
						creaticket(rifci,cadena,tipo,tiempo);
						$('#nroticket').text('SU NRO DE TICKET ES: '+cadena);
					}else{
						location.reload();
					}
				}
			}
		}
	}
	
	function existeticket(cadena){
		var existe = '';
		
		$.ajax({
			url:  '<?php echo site_url('/ticket/ticketcli/ticketduplicado'); ?>',
			dataType: 'json',
			type: 'POST',
			async: false,
			data: {'cadena': cadena},
			success: function(data){
				existe = data.existe;
			}
		});
		
		return existe;
	}
	
	function creaticket(rifci,cadena,tipo,tiempo){
		oculabotones();
		$('#numero').text(cadena);
		setTimeout(function() {
			$.ajax({
				url:  '<?php echo site_url('/ticket/ticketcli/guardaticket'); ?>',
				dataType: 'json',
				type: 'POST',
				async: false,
				data: {'rifci': rifci, 'cadena': cadena, 'tipo': tipo},
				success: function(data){
					
				}
			});
			location.reload();
			muestrabotones();
		},tiempo);
	}
	
	function limpia(){
		$('#rifci').val('');
		$('#nombrecli').text('');
		$('#numticket').show();
		$('#claveticket').hide();
	}
	
	function reiniciar(){
		location.reload();
	}
	
	function oculabotones(){
		$('#boton1').hide();
		$('#boton2').hide();
		$('#boton3').hide();
		$('#boton4').hide();
		$('#boton5').hide();
		$('#boton6').hide();
	}

	function muestrabotones(){
		$('#boton1').show();
		$('#boton2').show();
		$('#boton3').show();
		$('#boton4').show();
		$('#boton5').show();
		$('#boton6').show();
	}
	
	function ocultabotonesmenosreiniciar(){
		$('#boton1').hide();
		$('#boton2').hide();
		$('#boton3').hide();
		$('#boton4').hide();
		$('#boton5').show();
		$('#boton6').hide();
	}
	
	function escribeclave(){
		var clavep = $('#clavepref').val();
		
		$.ajax({
			url:  '<?php echo site_url('/ticket/ticketcli/clavepre'); ?>',
			type: 'POST',
			dataType: 'json',
			data: {'clavep': clavep},
			success: function(data){
				iguales = data.iguales;
				if(iguales=='S'){
					$('#numticket').show();
					$('#claveticket').hide();
					var rifci 		= $('#rifci').val();
					let objstring	= new String($('#rifci').val());
					var cantidad 	= objstring.length;
					var cadena		= objstring.substr(-3,3);
					var tipo		= 'P';
					recibe(rifci,cantidad,cadena,tipo);
				}
			}
		});
	}
</script>
</head>
<body>
	<table class='table-principal'>
		<tr>
			<td class='title-table-header'>SOLICITUD DE TICKET</td>
		</tr>
		<tr>
			<td class='td-contents'>
				<table style='width:100%;'>
					<tr>
						<td class='statement'>
							Por favor introduzca su n&uacute;mero de c&eacute;dula o RIF usando el siguiente formato 
							V=Venezolano(a), E=Extranjero(a), G=Gobierno, P=Pasaporte, J=Jurídico o C=Consejo 
							Comunal. Como primer car&aacute;cter seguido del n&uacute;mero de documento. 
							Ej: V123456, J5555555, P56H454
						</td>
					</tr>
					<tr>
						<td class='td-cedula'>
							CEDULA O RIF: <input id='rifci' onkeyup='escribe();' autofocus type='text' size='12' style='font-size:14pt;font-weight:bold;font-family:Times New Roman;text-align:center;'</input>
						</td>
					</tr>
					<tr>
						<td class='td-name'>
							<a id='nombrecli'></a>
						</td>
					</tr>
					<tr>
						<td class='td-buton1'>
							<a class='boton' href='#' id='boton1' onclick='precios();'>Consultar Precios</a>
						</td>
					</tr>
					<tr>
						<td class='td-buton2'>
							<a class='boton' href='#' id='boton2' onclick='facturar();'>Facturar Productos</a>
						</td>
					</tr>
					<tr>
						<td class='td-buton3'>
							<a class='boton' href='#' id='boton3' onclick='presup();'>Realizar Presupuestos</a>
						</td>
					</tr>
					<tr>
						<td class='td-buton4'>
							<a class='boton' href='#' id='boton4' onclick='prefencial();'>Atenci&oacute;n Preferencial</a>
						</td>
					</tr>
					<tr>
						<td class='td-buton6'>
							<a class='boton' href='#' id='boton6' onclick='caja();'>Directo a Caja</a>
						</td>
					</tr>
					<tr>
						<td class='td-buton5'>
							<a class='boton2' href='#' id='boton5' onclick='reiniciar();'>Reiniciar Pantalla</a>
						</td>
					</tr>
					<tr id='numticket'>
						<td class='td-ticket'>
							<a id='nroticket'></a>
						</td>
					</tr>
					<tr id='claveticket'>
						<td class='td-ticket'>
							<a id='nroticket'>Introduzca Clave: <input id='clavepref' onkeyup='escribeclave();' autofocus type='password' size='12' style='font-size:14pt;font-weight:bold;font-family:Times New Roman;text-align:center;'</input></a>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</body>
</html>
