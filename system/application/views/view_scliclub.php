<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3td1
*/
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
	$(document).ready(function() {
		fotodefault();
		$( "#maintabcontainer" ).tabs();
		$("#origen").prop("disabled", true);
		$("#codcli").prop("disabled", true);
		$("#accion").css("background-color","#DEEBF7");
		$("#carnet").css("background-color","#DEEBF7");
		$("#derivado").prop("disabled", true);
		$("#fechai").prop("disabled", false);
		
		verhijos();
		verconyugue();
		vermadre();
		verpadre();
		versuegro()
		versuegra()
		tipos();
		traenombre();
		
		$('#derivado').autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "<?php echo site_url('ajax/buscasocio'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
	
							add(sugiere);
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				var tdirec;
				/*$('#derivado').attr("readonly", "readonly");*/
				$('#nomsocio').text(ui.item.nombre);
				/*derivados());*/
			}
		});
	});
	
	function traenombre(){
		var derivado = $("#derivado").val();
		
		if(derivado!=''){
			$.ajax({
				url:  "<?php echo site_url('ventas/scliclub/traenombre'); ?>",
				type: "POST",
				dataType: "json",
				data: {'derivado': derivado},
				success:
				function(data){
					nombre = data.nom;
					$('#nomsocio').text(nombre);
				}
			});
		}
	}
	
	function verpadre(){
		var accion = $("#accion").val();
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/verpadre'); ?>",
			type: "POST",
			dataType: "json",
			data: {'accion': accion},
			success:
			function(data){
				padre = data.padre;
				
				$('#tablapadre tr').remove(); 
				var event_data = '';
				event_data += '<table style="width:100%;height:100%;background-color:#BDD7EE;" cellspacing="2" cellpadding="2">';
				event_data += '<tr>';
				event_data += '<td id="td100" colspan="5" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;font-weight:bold;">Padre del Socio</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<th id="td78" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Accion</th>';
				event_data += '<th id="td79" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Genero</th>';
				event_data += '<th id="td80" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Cedula</th>';
				event_data += '<th id="td81" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Apellidos</th>';
				event_data += '<th id="td82" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Nombres</th>';
				event_data += '</tr>';
				
				$.each(padre, function(index, value){
					event_data += '<tr>';
					event_data += '<td id="td75A" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.accion+'</td>';
					event_data += '<td id="td76A" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.genero+'</td>';
					event_data += '<td id="td77A" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.cedula+'</td>';
					event_data += '<td id="td78A" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.apellidos+'</td>';
					event_data += '<td id="td79A" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.nombres+'</td>';
					event_data += '</tr>';
				});
				event_data += '</table>';
				$('#tablapadre').append(event_data);
			},
		});
	}
	
	function vermadre(){
		var accion = $("#accion").val();
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/vermadre'); ?>",
			type: "POST",
			dataType: "json",
			data: {'accion': accion},
			success:
			function(data){
				madre = data.madre;
				
				$('#tablamadre tr').remove(); 
				var event_data = '';
				event_data += '<table style="width:100%;height:100%;background-color:#BDD7EE;" cellspacing="2" cellpadding="2">';
				event_data += '<tr>';
				event_data += '<td id="td101" colspan="5" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;font-weight:bold;">Madre del Socio</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<th id="td83" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Accion</th>';
				event_data += '<th id="td84" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Genero</th>';
				event_data += '<th id="td85" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Cedula</th>';
				event_data += '<th id="td86" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Apellidos</th>';
				event_data += '<th id="td87" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Nombres</th>';
				event_data += '</tr>';
				
				$.each(madre, function(index, value){
					event_data += '<tr>';
					event_data += '<td id="td85B" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.accion+'</td>';
					event_data += '<td id="td86B" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.genero+'</td>';
					event_data += '<td id="td87B" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.cedula+'</td>';
					event_data += '<td id="td88B" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.apellidos+'</td>';
					event_data += '<td id="td89B" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.nombres+'</td>';
					event_data += '</tr>';
				});
				event_data += '</table>';
				$('#tablamadre').append(event_data);
			},
		});
	}
	
	function verconyugue(){
		var accion = $("#accion").val();
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/verconyugue'); ?>",
			type: "POST",
			dataType: "json",
			data: {'accion': accion},
			success:
			function(data){
				conyugue = data.conyugue;
				
				$('#tablaconyugue tr').remove(); 
				var event_data = '';
				event_data += '<table style="width:100%;height:100%;background-color:#BDD7EE;" cellspacing="2" cellpadding="2">';
				event_data += '<tr>';
				event_data += '<td id="td102" colspan="5" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;font-weight:bold;">Conyugue del Socio</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<th id="td88" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Accion</th>';
				event_data += '<th id="td89" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Genero</th>';
				event_data += '<th id="td90" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Cedula</th>';
				event_data += '<th id="td91" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Apellidos</th>';
				event_data += '<th id="td92" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Nombres</th>';
				event_data += '</tr>';
				
				$.each(conyugue, function(index, value){
					event_data += '<tr>';
					event_data += '<td id="td95C" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.accion+'</td>';
					event_data += '<td id="td96C" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.genero+'</td>';
					event_data += '<td id="td97C" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.cedula+'</td>';
					event_data += '<td id="td98C" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.apellidos+'</td>';
					event_data += '<td id="td99C" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.nombres+'</td>';
					event_data += '</tr>';
				});
				event_data += '</table>';
				$('#tablaconyugue').append(event_data);
			},
		});
	}
	
	function verhijos(){
		var accion 	= $("#accion").val();
		var a		= '';
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/verhijos'); ?>",
			type: "POST",
			dataType: "json",
			data: {'accion': accion},
			success:
			function(data){
				hijos = data.hijos;
				
				$('#tablahijos tr').remove(); 
				var event_data = '';
				event_data += '<table style="width:100%;height:100%;background-color:#BDD7EE;" cellspacing="2" cellpadding="2">';
				event_data += '<tr>';
				event_data += '<td id="td103" colspan="8" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;font-weight:bold;">Hijos del Socio</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<th id="td93" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Accion</th>';
				event_data += '<th id="td94" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Genero</th>';
				event_data += '<th id="td95" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Cedula</th>';
				event_data += '<th id="td96" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Apellidos</th>';
				event_data += '<th id="td97" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Nombres</th>';
				event_data += '<th id="td98" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Edad</th>';
				event_data += '<th id="td99" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Status</th>';
				event_data += '</tr>';
				
				$.each(hijos, function(index, value){
					event_data += '<tr>';
					a			= value.accion;
					b			= value.status;
					c			= value.edad;
					event_data += '<td id="td105D" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.accion+'</td>';
					event_data += '<td id="td106D" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;text-align:center;">'+value.genero+'</td>';
					event_data += '<td id="td107D" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.cedula+'</td>';
					event_data += '<td id="td108D" style="background-color:#FFFFFF;width:25%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.apellidos+'</td>';
					event_data += '<td id="td109D" style="background-color:#FFFFFF;width:25%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.nombres+'</td>';
					event_data += '<td id="td109D" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;text-align:right">'+value.edad+'</td>';
					event_data += '<td id="td109D" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;text-align:center;cursor: pointer;" onclick="cambiostatus(\''+a+'\',\''+b+'\',\''+c+'\');">'+value.status+'</td>';
					event_data += '</tr>';
				});
				event_data += '</table>';
				$('#tablahijos').append(event_data);
			},
		});
	}

	function versuegro(){
		var accion = $("#accion").val();
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/versuegro'); ?>",
			type: "POST",
			dataType: "json",
			data: {'accion': accion},
			success:
			function(data){
				suegro = data.suegro;
				
				$('#tablasuegro tr').remove(); 
				var event_data = '';
				event_data += '<table style="width:100%;height:100%;background-color:#BDD7EE;" cellspacing="2" cellpadding="2">';
				event_data += '<tr>';
				event_data += '<td id="td141" colspan="5" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;font-weight:bold;">Suegro del Socio</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<th id="td120" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Accion</th>';
				event_data += '<th id="td121" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Genero</th>';
				event_data += '<th id="td122" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Cedula</th>';
				event_data += '<th id="td123" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Apellidos</th>';
				event_data += '<th id="td124" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Nombres</th>';
				event_data += '</tr>';
				
				$.each(suegro, function(index, value){
					event_data += '<tr>';
					event_data += '<td id="td125" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.accion+'</td>';
					event_data += '<td id="td126" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.genero+'</td>';
					event_data += '<td id="td127" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.cedula+'</td>';
					event_data += '<td id="td128" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.apellidos+'</td>';
					event_data += '<td id="td129" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.nombres+'</td>';
					event_data += '</tr>';
				});
				event_data += '</table>';
				$('#tablasuegro').append(event_data);
			},
		});
	}

	function versuegra(){
		var accion = $("#accion").val();
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/versuegra'); ?>",
			type: "POST",
			dataType: "json",
			data: {'accion': accion},
			success:
			function(data){
				suegra = data.suegra;
				
				$('#tablasuegra tr').remove(); 
				var event_data = '';
				event_data += '<table style="width:100%;height:100%;background-color:#BDD7EE;" cellspacing="2" cellpadding="2">';
				event_data += '<tr>';
				event_data += '<td id="td142" colspan="5" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;font-weight:bold;">Suegra del Socio</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<th id="td130" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Accion</th>';
				event_data += '<th id="td131" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Genero</th>';
				event_data += '<th id="td132" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Cedula</th>';
				event_data += '<th id="td133" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Apellidos</th>';
				event_data += '<th id="td134" style="font-size:8pt;text-align:center;background-color:#7A9FC0;color:#FFFFFF;">Nombres</th>';
				event_data += '</tr>';
				
				$.each(suegra, function(index, value){
					event_data += '<tr>';
					event_data += '<td id="td135" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.accion+'</td>';
					event_data += '<td id="td136" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.genero+'</td>';
					event_data += '<td id="td137" style="background-color:#FFFFFF;width:10%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.cedula+'</td>';
					event_data += '<td id="td138" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.apellidos+'</td>';
					event_data += '<td id="td139" style="background-color:#FFFFFF;width:35%;font-size:8pt;border: 1px outset #FFFFFF;">'+value.nombres+'</td>';
					event_data += '</tr>';
				});
				event_data += '</table>';
				$('#tablasuegra').append(event_data);
			},
		});
	}
	
	function cambiostatus(accion, status, edad){
		var r = confirm('Esta seguro de querer cambiar a Asociado Familiar?');
		if(r == true){
			if(status != 'A'){
				alert('El hijo no se encuentra en status de activo');
			}else{
				$.ajax({
				url:  "<?php echo site_url('ventas/scliclub/cambiofam'); ?>",
				type: "POST",
				dataType: "json",
				data: {'accion': accion},
				success:
					function(data){
						msj = data.msj;
						if(msj=='E'){
							alert('Ocurrio un error');
						}else{
							alert('Cambio exitoso!!!');
							location.reload();
						}
					},
				});
			}
		}
	}
	
	function tipos(){
		var tipo 	= $("#tipo").val();
		var relacion= $("#relacion").val();
		var ii 		= 0;
		
		if(relacion===''){
			alert("Debe seleccionar una opcion de condicion");
			$("#relacion").val("");
			$("#tipo").val("")
			return false;
		}
		
		for(ii=1;ii<115;ii++){
			$("#td"+ii).css("color","#FFFFFF");
		}
		
		for(ii=1;ii<6;ii++){
			$("#separa"+ii).css("background-color","#5A788E");
		}
		
		$("#titulo").css("background-color","#5A788E");
		
		if(tipo=='COMPRA' || tipo=='CESION' || tipo=='HERENCIA' || tipo=='TRASPASO'){
			$("#tablaprincipal").css("background-color","#DEEBF7");
			$("#aviso").text("");
			$("#origen").prop("disabled", true);
			$("#accion").css("background-color","#DEEBF7");
			$("#tablaconyugue").css("background-color","#7A9FC0");
			$("#tablasuegro").css("background-color","#7A9FC0");
			$("#tablasuegra").css("background-color","#7A9FC0");
			$("#tablahijos").css("background-color","#7A9FC0");
			$("#tablamadre").css("background-color","#7A9FC0");
			$("#tablapadre").css("background-color","#7A9FC0");
			$("#td109").css("border-Color","#7A9FC0");
			$("#td110").css("border-Color","#7A9FC0");
			
			for(ii=1;ii<6;ii++){
				$("#separa"+ii).css("background-color","#5A788E");
			}
			
			for(ii=1;ii<143;ii++){
				$("#td"+ii).css("background-color","#7A9FC0");
				$("#td"+ii).css("color","#FFFFFF");
			}
			
			$("#titulo").css("background-color","#5A788E");
			
			$("#solapas").css("background-color","#EEFFFF");
		}else if(tipo=='USUFRUCTO'){
			$("#origen").prop("disabled", false);
			$("#aviso").text("AVISO DE USUFRUCTO");
			$("#tablaprincipal").css("background-color","#FBE5D6");
			$("#tablaconyugue").css("background-color","#F4B183");
			$("#tablasuegro").css("background-color","#F4B183");
			$("#tablasuegra").css("background-color","#F4B183");
			$("#tablahijos").css("background-color","#F4B183");
			$("#tablamadre").css("background-color","#F4B183");
			$("#tablapadre").css("background-color","#F4B183");
			$("#td109").css("border-Color","#F4B183");
			$("#td110").css("border-Color","#F4B183");
			
			$("#accion").css("background-color","#FBE5D6");
			
			for(ii=1;ii<6;ii++){
				$("#separa"+ii).css("background-color","#C5A58F");
			}
			
			for(ii=1;ii<143;ii++){
				$("#td"+ii).css("background-color","#EADFD9");
				$("#td"+ii).css("color","#000000");
			}
			
			$("#titulo").css("background-color","#C5A58F");
		}else if(tipo=='TRANSEUNTE'){
			$("#tablaprincipal").css("background-color","#E0C2CD");
			$("#origen").prop("disabled", true);
			$("#accion").css("background-color","#E0C2CD");
			$("#aviso").text("");
			$("#tablaconyugue").css("background-color","#8D1D75");
			$("#tablasuegro").css("background-color","#8D1D75");
			$("#tablasuegra").css("background-color","#8D1D75");
			$("#tablahijos").css("background-color","#8D1D75");
			$("#tablamadre").css("background-color","#8D1D75");
			$("#tablapadre").css("background-color","#8D1D75");
			$("#td109").css("border-Color","#8D1D75");
			$("#td110").css("border-Color","#8D1D75");
			
			
			for(ii=1;ii<6;ii++){
				$("#separa"+ii).css("background-color","#B67FAA");
			}
			
			for(ii=1;ii<143;ii++){
				$("#td"+ii).css("background-color","#EAE3E9");
				$("#td"+ii).css("color","#000000");
			}
			
			$("#titulo").css("background-color","#B67FAA");
		}else if(tipo == 'FAMILIAR'){
			$("#aviso").text("ASOCIADO FAMILIAR");
			$("#tablaprincipal").css("background-color","#E2F0D9");
			$("#origen").prop("disabled", true);
			$("#accion").css("background-color","#E2F0D9");
			$("#tablaconyugue").css("background-color","#548235");
			$("#tablasuegro").css("background-color","#548235");
			$("#tablasuegra").css("background-color","#548235");
			$("#tablahijos").css("background-color","#548235");
			$("#tablamadre").css("background-color","#548235");
			$("#tablapadre").css("background-color","#548235");
			$("#td109").css("border-Color","#548235");
			$("#td110").css("border-Color","#548235");
			
			for(ii=1;ii<6;ii++){
				$("#separa"+ii).css("background-color","#AFBAA8");
			}
			
			for(ii=1;ii<143;ii++){
				$("#td"+ii).css("background-color","#C5DCB6");
				$("#td"+ii).css("color","#000000");
			}
			
			$("#titulo").css("background-color","#AFBAA8");
		}else{
			
		}
	}
	
	function origenes(){
		var origen = $("#origen").val();
		if(origen != ""){
			$("#accion").val("U"+origen);
		}
	}
	
	function relaciones(){
		var relacion = $("#relacion").val();
		var accion 	 = $("#derivado").val();
		
		if(relacion != "PROPIETARIO"){
			$("#derivado").prop("disabled", false);
			$("#fechai").prop("disabled", true);
			if(relacion == "USUFRUCTO"){
				$("#tipo").val("USUFRUCTO");
				origenes();
				tipos();
			}else{
				$("#tipo").val("");
				tipos();
			}
			 derivados();
		}else{
			$("#derivado").prop("disabled", true);
			 $("#tipo").val("COMPRA");
			 tipos();
			 $("#accion").val("");
			 $("#derivado").val("");
			 $("#fechar").prop("disabled", false);
			 $("#fechai").prop("disabled", false);
		}
		
		if(relacion == ""){
			 $("#accion").val("");
		}
	}
	
	function derivados(){
		var accion 		= $("#derivado").val();
		var relacion 	= $("#relacion").val();
		
		if(relacion == "PROPIETARIO"){
			alert('No puede usar la condicion "PROPIETARIO" con un derivado');
			$("#derivado").val("");
			return false;
		}
		
		if(relacion != "" && accion != ""){
			$.ajax({
				url:  "<?php echo site_url('ventas/scliclub/busca_accion'); ?>",
				type: "POST",
				dataType: "json",
				data: {'accion': accion, 'relacion': relacion},
				success:
				function(data){
					numero 	= data.numero;
					tipo 	= data.tipo;
					sede 	= data.sede;
					madre	= data.madre;
					padre	= data.padre;
					pareja	= data.pareja;
					suegro	= data.suegro;
					suegra	= data.suegra;
					fechai	= data.fechai;
					canap	= data.canapropi;
					
					if(madre > 0 && relacion == 'MADRE'){
						alert('Ya tiene una madre registrada');
						$("#relacion").val("");
						$("#derivado").val("");
					}else if(padre > 0 && relacion == 'PADRE'){
						alert('Ya tiene un padre registrada');
						$("#relacion").val("");
						$("#derivado").val("");
					}else if(pareja > 0 && relacion == 'CONYUGUE'){
						alert('Ya tiene un conyugue registrado');
						$("#relacion").val("");
						$("#derivado").val("");
					}else if(suegro > 0 && relacion == 'SUEGRO'){
						alert('Ya tiene un suegro registrado');
						$("#relacion").val("");
						$("#derivado").val("");
					}else if(suegra > 0 && relacion == 'SUEGRA'){
						alert('Ya tiene una suegra registrado');
						$("#relacion").val("");
						$("#derivado").val("");
					}else if(relacion == 'USUFRUCTO'){
						$("#accion").val(numero);
						$("#accion2").val(numero);
						$("#sede").val(sede);
						$("#fechar").val(fechai);
					}else{
						$("#accion").val(numero);
						$("#accion2").val(numero);
						$("#tipo").val(tipo);
						$("#sede").val(sede);
						$("#fechai").val(fechai);
						/*$("#fechar").prop("disabled", true);*/
					}
					tipos();
				},
			});
		}
	}
	
	function cedulas(){
		var escrito		= $('#cedula').val();
		var rifci		= escrito.toUpperCase();
		$('#cedula').val(rifci);
		let objstring	= new String($('#cedula').val());
		var cantidad 	= objstring.length;
		var cadena		= objstring.substr(-1,1);
		
		if(cantidad==1){
			if(rifci!='V' && rifci!='E' && rifci!='G' && rifci!='P' && rifci!='J' && rifci!='C'){
				alert('No cumple con el formato, el formato debe ser: V=Venezolano(a), E=Extranjero(a), G=Gobierno, P=Pasaporte, J=Jurídico o C=Consejo Comunal. Como primer carácter seguido del número de documento. Ej: V123456, J5555555, P56H454 ');
				$("#cedula").val('');
			}
		}
	}
	
	function edades(){
		var fechaing = $("#fechan").val();
		
		$.ajax({
			url:  "<?php echo site_url('ventas/scliclub/edad'); ?>",
			type: "POST",
			dataType: "json",
			data: {'fechaing': fechaing},
			success:
			function(data){
				edad = data.edad;
				$("#edad").val(edad);
			},
		});
	}
	
	function acciones(){
		var relacion 	= $("#relacion").val();
		var accion2		= $("#accion2").val();
		
		if(relacion != "PROPIETARIO"){
			alert('La accion no puede ser modificada');
			$("#accion").val(accion2);
		}
	}
	
	function verfotos(){
		var id = $("#accion").val();
		if(id){
			id=id+'/create';
			window.open('<?php echo site_url('ventas/fotosclub/dataedit'); ?>/'+id,'_blank', 'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
			/*window.open(\''.site_url('inventario/fotos/dataedit').'/\'+id+\'/create\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');*/
		}else{
			alert('El campo accion esta vacio');
		}
	};
	
	function fotos(){
		var foto 	= $("#marchivo").val();
		var archivo = foto.replace("C:\\fakepath\\", "");
		var accion  = $("#accion").val();
		if(accion!=''){
			$.ajax({
				url:  "<?php echo site_url('ventas/scliclub/setfoto'); ?>",
				type: "POST",
				dataType: "json",
				data: {'archivo': archivo, 'accion': accion},
				success:
				function(data){},
			});
		}else{
			alert("Debe introducir un numero de accion");
		}
	}
	
	function fotodefault(){
		var accion = $("#accion").val();
		var event_data = '';
		$('#tdfoto tr').remove(); 
		if(accion!=''){
			$.ajax({
				url:  "<?php echo site_url('ventas/scliclub/buscafoto'); ?>",
				type: "POST",
				dataType: "json",
				data: {'accion': accion},
				success:
				function(data){
					foto = data.foto;
					if(foto==0){
						event_data += '<img src="../../images/ndisp.jpg" alt="" width="100%" height="100%" />';
					}else{
						event_data += '<img src="'+foto+'" alt="Ocurrio un problema con la foto" width="100%" height="100%" />';
					}
					$('#tdfoto').append(event_data);
				},
			});
		}else{
			event_data += '<img src="../../images/ndisp.jpg" alt="" width="100%" height="100%" />';
			$('#tdfoto').append(event_data);
		}
	}
</script>
<style>
	#maintabcontainer ul { font-size: 9px; };
</style>
<?php } ?>

<table id='tablaprincipal' style='border: 0px outset #FEB404;background-color:#DEEBF7;position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;' cellspacing='2' cellpadding='2'>
	<tr>
		<td><?php if(isset($msj))echo '<div class="alert">'.$msj.'</div>'; ?></td>
	</tr>
	<?php
	$firstch	= substr($form->accion->value, 0, 1);
	$dbaccion 	= $this->db->escape($form->accion->value);
	$dborigen 	= $this->db->escape($form->origen->value);
	if($firstch!='U'){
		$mSQL 	= "SELECT accion, nombres, apellidos FROM scliclub WHERE origen=${dbaccion}";
		$msj	= "EN COMODATO A LA ACCION:";
	}else{
		$mSQL	= "SELECT accion, nombres, apellidos FROM scliclub WHERE accion=${dborigen}";
		$msj	= "EN COMODATO DE LA ACCION:";
	}
	$rows		= $this->datasis->damerow($mSQL);
	if(empty($rows) || empty($form->accion->value)){
	?>
		<tr>
			<td style='width:100%;'>
				<table id='titulo' style='background-color:#5A788E;width:100%;border: 0px outset #000000;border-style: solid;'>
					<tr>
						<td><img src="../../images/accion.png" alt="none" width="150" height="40"></td>
						<td style='text-align:left;font-size:20pt;font-weight:bold;color:#FFFFFF;'> Ficha de Inscripcion del Socio</td>
					</tr>
				</table>
			</td>
		</tr>
	<?php
	}else{ ?>
		<tr>
			<td style='width:100%;'>
				<table id='titulo' style='background-color:#5A788E;width:100%;border: 0px outset #000000;border-style: solid;'>
					<tr>
						<td><img src="../../images/accion.png" alt="none" width="150" height="40"></td>
						<td style='text-align:left;font-size:20pt;font-weight:bold;color:#FFFFFF;'> Ficha de Inscripcion del Socio</td>
						<td style='text-align:center;border: 2px outset #B42B2B;border-style: solid;background-color:#A66D6D;color:#FFFFFF;font-weight:bold;'><?php echo $msj.' '.$rows['accion'].' '.$rows['apellidos'].' '.$rows['nombres']; ?></td>
					</tr>
				</table>
			</td>
		</tr> <?php
	} ?>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa1' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DE LA ACCION</td>
				</tr>
				
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='td113'class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->status->label;?></td>
								<td id='td1'  class="littletablerowth" style='width:10%;text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->accion->label;  ?></td>
								<td id='td2'  class="littletablerowth" style='width:10%;text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->carnet->label;  ?></td>
								<td id='td3'  class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->tipo->label;?></td>
								<td id='td4'  class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->tipo->output;?></td>
								<td id='td5'  class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->fechar->label;?></td>
								<td id='td6'  class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->fechar->output;?></td>
								<td id='td7'  class="littletablerowth" style='width:8%;text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->codcli->label;  ?></td>
								<td id='td8'  class="littletablerow"   style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->codcli->output; ?></td>
							</tr>
							<tr>
								<td id='td114'class="littletablerow"   style='text-align:center;font-size:7pt;background-color:#7A9FC0;' rowspan='2'><?php echo $form->status->output; ?></td>
								<td id='td9'  class="littletablerow"   style='text-align:center;font-size:7pt;background-color:#7A9FC0;' rowspan='2'><?php echo $form->accion->output; ?></td>
								<td id='td10' class="littletablerow"   style='text-align:center;font-size:7pt;background-color:#7A9FC0;' rowspan='2'><?php echo $form->carnet->output; ?></td>
								<td id='td11' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->relacion->label;?></td>
								<td id='td12' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->relacion->output;?></td>
								<td id='td13' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->fechai->label;?></td>
								<td id='td14' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->fechai->output;?></td>
								<td id='td15' class="littletablerowth" style='width:15%;text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='4'><?php echo $form->otros->label;?></td>
							</tr>
							<tr>
								<td id='td16' class="littletablerowth"   style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->derivado->label;  ?></td>
								<td id='td17' class="littletablerow"     style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->derivado->output; ?></td>
								<td class="littletablerow" id='nomsocio' style='font-size:6pt;background-color:#FFFFFF;font-weight:bold;color:#000000;'></td>
								<td id='td18' class="littletablerowth"   style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->sede->label;?></td>
								<td id='td19' class="littletablerowth"   style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->sede->output;?></td>
								<td id='td20' class="littletablerowth"   style='width:15%;text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;' colspan='2'><?php echo $form->otros->output;?></td>
							</tr>
						</table>
					</td>
				</tr>
<!--
				<tr>
					<td colspan='4' style='width:100%;'>
						<table style='width:100%;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='td2'  class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->accion->label;  ?></td>
								<td id='td3'  class="littletablerow"   style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->accion->output; ?></td>
								<td id='td45' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->relacion->label;  ?></td>
								<td id='td46' class="littletablerow"   style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->relacion->output; ?></td>
								<td id='td47' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->derivado->label;  ?></td>
								<td id='td48' class="littletablerow"   style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->derivado->output; ?></td>
								<td id='td49' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->codcli->label;  ?></td>
								<td id='td50' class="littletablerow"   style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->codcli->output; ?></td>
								<td id='td3'  class="littletablerow"   style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->accion2->output; ?></td>
							</tr>
						</table>
					</td>
				</tr>
-->
			</table>
		</td>
	</tr>
	
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa2' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DEL SOCIO</td>
				</tr>
				
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='td74' class="littletablerowth" style='width:20%;text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->apellidos->label;?></td>
								<td id='td75' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='3'><?php echo $form->apellidos->output;?></td>
								<td id='td76' class="littletablerowth" style='width:4%;text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->cedula->label;?></td>
								<td id='td77' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->cedula->output;?></td>
								<!-- iba foto -->
							</tr>
							<tr>
								<td id='td21' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->nombres->label;?></td>
								<td id='td22' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='3'><?php echo $form->nombres->output;?></td>
								<td id='td23' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->edocivil->label;?></td>
								<td id='td24' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->edocivil->output;?></td>
							</tr>
							<tr>
								<td id='td25' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->genero->label;?></td>
								<td id='td26' class="littletablerowth" style='width:10%;text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->nacionalidad->label;?></td>
								<td id='td27' class="littletablerowth" style='width:4%;text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->fechan->label;?></td>
								<td id='td28' class="littletablerowth" style='width:5%;text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->edad->label;?></td>
								<td id='td29' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->fechad->label;?></td>
								
							</tr>
							<tr>
								<td id='td31' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->genero->output;?></td>
								<td id='td32' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->nacionalidad->output;?></td>
								<td id='td33' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->fechan->output;?></td>
								<td id='td34' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->edad->output;?></td>
								<td id='td30' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->fechad->output;?></td>
								
								
							</tr>
							<tr>
								<td id='td36' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->fijo->label;?></td>
								<td id='td37' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->movil->label;?></td>
								<td id='td38' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='4'><?php echo $form->email->label;?></td>
								
							</tr>
							<tr>
								<td id='td39' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->fijo->output;?></td>
								<td id='td40' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->movil->output;?></td>
								<td id='td41' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='4'><?php echo $form->email->output;?></td>
							</tr>
							<tr>
								<td id='td42' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' ><?php echo $form->direccion->label;?></td>
								<td id='td43' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='4'><?php echo $form->direccion->output;?></td>
								<td id='td112'></td>
							</tr>
						</table>
					</td>
				</tr>
<!--
				<tr>
					<td>
						<table style='width:80%;height:100%'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>					
								<td colspan='4' style='width:100%;'>
									<table style='width:100%;'>
										<tr>
											<td id='td4'  class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->tipo->label;?></td>
											<td id='td5'  class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechar->label;?></td>
											<td id='td59' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechai->label;?></td>
											<td id='td60' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechad->label;?></td>
											<td id='td6'  class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->sede->label;?></td>
											<td id='td61' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->otros->label;?></td>
										</tr>
										<tr>
											<td id='td64'class="littletablerowth"  style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->tipo->output;?></td>
											<td id='td65' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechar->output;?></td>
											<td id='td66' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechai->output;?></td>
											<td id='td67' class="littletablerowth"  style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechad->output;?></td>
											<td id='td68' class="littletablerowth"  style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->sede->output;?></td>
											<td id='td69' class="littletablerowth"  style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->otros->output;?></td>
										</tr>
									</table>
								</td>					
							</tr>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='aviso' class="littletablerowth" style='border: 1px outset #1E90FF;text-align:center;color:#A52A2A;font-weight:bold;' colspan='2'></td>
								<td id='td114' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->origen->label;?></td>
								<td id='td115' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->origen->output;?></td>
							</tr>
							<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
								<td id='td13' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->apellidos->label;?></td>
								<td id='td14' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->apellidos->output;?></td>
								<td id='td15' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->cedula->label;?></td>
								<td id='td16' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->cedula->output;?></td>
							</tr>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='td17' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->nombres->label;?></td>
								<td id='td18' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' colspan='3'><?php echo $form->nombres->output;?></td>
							</tr>
							<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
								<td colspan='4' style='width:100%;'>
									<table style='width:100%;'>
										<tr>
											<td id='td19' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->genero->label;?></td>
											<td id='td20' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->nacionalidad->label;?></td>
											<td id='td21' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fechan->label;?></td>
											<td id='td22' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->edad->label;?></td>
											<td id='td23' class="littletablerowth" style='text-align:center;font-size:7pt;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->edocivil->label;?></td>
										</tr>
										<tr>
											<td id='td24' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->genero->output;?></td>
											<td id='td25' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->nacionalidad->output;?></td>
											<td id='td26' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->fechan->output;?></td>
											<td id='td27' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->edad->output;?></td>
											<td id='td28' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->edocivil->output;?></td>
										</tr>
									</table>
								</td>
							</tr>
							<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
								<td colspan='4' style='width:100%;'>
									<table style='width:100%;'>
										<tr>
											<td id='td29' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->fijo->label;?></td>
											<td id='td30' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->movil->label;?></td>
											<td id='td31' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->email->label;?></td>
										</tr>
										<tr>
											<td id='td32' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->fijo->output;?></td>
											<td id='td33' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->movil->output;?></td>
											<td id='td34' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->email->output;?></td>
										</tr>
										<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
											<td id='td35' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->direccion->label;  ?></td>
											<td id='td36' class="littletablerow" colspan='3' style='text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->direccion->output; ?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
					<td style='border: 0px outset #FEB404;width:100%;height:100%;'>
						<table style='width:100%;height:100%;background-color:#7A9FC0;' cellspacing="6" cellpadding="6">
							<tr>
								<td style='width:60%;height:60%;background-color:#7A9FC0;'>
									<table style='width:100%;height:100%;background-color:#FFFFFF;'>
										<tr>
											<td style='border: 0px outset #FEB404;height:90%;cursor:pointer;' id='tdfoto' onclick="verfotos();" title='Buscar Foto'>
												
											</td>
										</tr>
										
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
-->
				
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa3' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' colspan='5'>CONDICIONES MEDICAS</td>
				</tr>
				<tr>
					<td id='td44' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->sangre->label;?></td>
					<td id='td45' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->sangre->output;?></td>
					<td id='td46' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->alergias->label;?></td>
					<td id='td47' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->alergias->output;?></td>
				</tr>
				<tr>
					<td id='td48' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->patologias->label;?></td>
					<td id='td49' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='2'><?php echo $form->patologias->output;?></td>
					<td id='td50' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->medicamentos->label;?></td>
					<td id='td51' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->medicamentos->output;?></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa4' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' colspan='6'>PROFESION Y RECREACION</td>
				</tr>
				<tr>
					<td id='td52' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->profesion->label;?></td>
					<td id='td53' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->ocupacion->label;?></td>
					<td id='td54' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->idiomas->label;?></td>
					<td id='td55' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->arte->label;?></td>
					<td id='td56' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->deporte->label;?></td>
					<td id='td57' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->social->label;?></td>
				</tr>
				<tr>
					<td id='td58' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->profesion->output;?></td>
					<td id='td59' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->ocupacion->output;?></td>
					<td id='td60' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->idiomas->output;?></td>
					<td id='td61' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->arte->output;?></td>
					<td id='td62' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->deporte->output;?></td>
					<td id='td63' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->social->output;?></td>
				</tr>
<!--
				<tr>
					<td id='td51' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->profesion->label;?></td>
					<td id='td52' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->ocupacion->label;?></td>
					<td id='td53' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->deporte->label;?></td>
				</tr>
				<tr>
					<td id='td55' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->profesion->output;?></td>
					<td id='td56' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->ocupacion->output;?></td>
					<td id='td57' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->deporte->output;?></td>
				</tr>
				
				<tr>
					<td id='td54' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->arte->label;?></td>
					<td id='td62' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->idiomas->label;?></td>
					<td id='td117'class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->social->label;?></td>
				</tr>
				<tr>
					<td id='td58' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->arte->output;?></td>
					<td id='td62' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->idiomas->output;?></td>
					<td id='td116'class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->social->output;?></td>
				</tr>
-->
			</table>
		</td>
	</tr>
	
	
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa5' style='border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' colspan='4'>INFORMACION LABORAL / EXTRAS</td>
				</tr>
				<tr>
					<td id='td64' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->empresa->label;?></td>
					<td id='td65' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->empresa->output;?></td>
					<td id='td66' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->telefono->label;?></td>
					<td id='td67' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->telefono->output;?></td>
				</tr>
				<tr>
					<td id='td68' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->direclab->label;?></td>
					<td id='td69' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->direclab->output;?></td>
					<td id='td70' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->cargo->label;?></td>
					<td id='td71' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->cargo->output;?></td>
				</tr>
				<tr>
					<td id='td72' class="littletablerowth" style='text-align:left;font-size:7pt;background-color:#7A9FC0;'><?php echo $form->destrezas->label;?></td>
					<td id='td73' class="littletablerowth" style='text-align:center;font-size:7pt;background-color:#7A9FC0;' colspan='3'><?php echo $form->destrezas->output;?></td>
				</tr>
<!--
				<tr>
					<td id='td37' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->empresa->label;?></td>
					<td id='td38' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->telefono->label;?></td>
					<td id='td39' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->cargo->label;?></td>
				</tr>
				<tr>
					<td id='td40' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->empresa->output;?></td>
					<td id='td41' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->telefono->output;?></td>
					<td id='td42' class="littletablerowth" style='border: 0px outset #FEB404;background-color:#7A9FC0;' align='center'><?php echo $form->cargo->output;?></td>
				</tr>
				<tr>
					<td id='td43' class="littletablerowth" style='font-size:7pt;text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;'><?php echo $form->direclab->label;?></td>
					<td id='td44' class="littletablerowth" style='text-align:center;border: 0px outset #FEB404;background-color:#7A9FC0;' colspan='3'><?php echo $form->direclab->output;?></td>
				</tr>
-->
			</table>
		</td>
	</tr>
	<tr style='width:100%;'>
		<td id='solapas' valign='top' width="100%" style='height:5px;background-color:#7A9FC0;'>
			<div id="maintabcontainer" style="overflow-y: scroll; height:100px;">
				<ul>
					<li><a href="#tab1">CONYUGUE</a></li>
					<li><a href="#tab2">HIJOS</a></li>
					<li><a href="#tab3">MADRE</a></li>
					<li><a href="#tab4">PADRE</a></li>
					<li><a href="#tab5">SUEGRO</a></li>
					<li><a href="#tab6">SUEGRA</a></li>
				</ul>
				<div id="tab1" style='background:#EEFFFF;'>
					<table border='0' width="100%" id='tablaconyugue'>
						
					</table>
				</div>
				<div id="tab2" style='background:#EEFFFF;'>
					<table border='0' width="100%" id='tablahijos'>
						
					</table>
				</div>
				<div id="tab3" style='background:#EEFFFF;'>
					<table border='0' width="100%" id='tablamadre'>
					
					</table>
				</div>
				<div id="tab4" style='background:#EEFFFF;'>
					<table border='0' width="100%" id='tablapadre'>
						
					</table>
				</div>
				<div id="tab5" style='background:#EEFFFF;'>
					<table border='0' width="100%" id='tablasuegro'>
						
					</table>
				</div>
				<div id="tab6" style='background:#EEFFFF;'>
					<table border='0' width="100%" id='tablasuegra'>
						
					</table>
				</div>
			</div>
	<tr style='height:100%;border: 0px outset #FEB404;width:100%;'>

	</tr>
</table>

<?php echo $form_end; ?>
