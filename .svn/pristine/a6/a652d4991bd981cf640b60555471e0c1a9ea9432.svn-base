<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

$campos=$form->template_details('itsoivt');
$scampos  ='<tr id="tr_itsoivt_<#i#>" style="width:100%;">';
$scampos .='<td class="littletablerow" align="center" >'.$campos['cedulac']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['apellidosc']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['nombresc']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['edadc']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['fechaic']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['horasic']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['fechasc']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['horassc']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center" >'.$campos['tipoc']['field'].'</td>';
$scampos .='<td class="littletablerow"  align="center"><a href=# onclick="del_itsoivt(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($scampos);

$campos2=$form->template_details('itsoivtp');
$scampos2  ='<tr id="tr_itsoivtp_<#i#>" style="width:100%;">';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['cedulap']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['apellidosp']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['nombresp']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['edadp']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['fechaip']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['horasip']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['fechasp']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['horassp']['field'].'</td>';
$scampos2 .='<td class="littletablerow" align="center" >'.$campos2['tipop']['field'].'</td>';
$scampos2 .='<td class="littletablerow"  align="center"><a href=# onclick="del_itsoivtp(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos2=$form->js_escape($scampos2);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>
	
<style>
	#maintabcontainer ul { font-size: 9px; };
</style>

<script language="javascript" type="text/javascript">
var itspre_cont= <?php echo $form->max_rel_count['itsoivt']; ?>;
var itsprep_cont= <?php echo $form->max_rel_count['itsoivtp']; ?>;

var fcedu = '';
var fapel = '';
var fnomb = '';
var ffech = $("#fechai").val();
var fhora = $("#horai").val();

$(document).ready(function() {
	$( "#maintabcontainer" ).tabs();
	accionwrite();
	pasesg();
	pasesp();
	$("#epasesg").text(0);
	$("#epasesa").text(0);
	$("#fechas").prop('disabled', true);
	$("#horas").prop('disabled', true);
	/*
	$("#apellidos").prop('disabled', true);
	$("#nombres").prop('disabled', true);
	$("#cedula").prop('disabled', true);*/
});

function nocambia(){
	alert('Campo no modificable');

	$("#cedula").val(fcedu);
	$("#apellidos").val(fapel);
	$("#nombres").val(fnomb);
	$("#fechai").val(ffech);
	$("#horai").val(fhora);
}

function restpasesgrat(){
	var accion = $("#accion").val();

	$.ajax({
		url: "<?php echo site_url('ventas/soivt/puede'); ?>",
		dataType: "json",
		type: "POST",
		async: false,
		data: {"accion":accion},
		success: function(data){
			canvisitas 	= data.canvisitas;
			maxgratis  	= data.maxgratis;
			resta		= maxgratis-canvisitas;

			$("#epasesg").text(resta);
		},
	});
}

function restpasespag(){
	var accion = $("#accion").val();

	$.ajax({
		url: "<?php echo site_url('ventas/soivt/puedep'); ?>",
		dataType: "json",
		type: "POST",
		async: false,
		data: {"accion":accion},
		success: function(data){
			canvisitas 	= data.canvisitas;
			maxpagos  	= data.maxpagos;
			resta		= maxpagos-canvisitas;

			$("#epasesa").text(resta);
		},
	});
}

function pasesg(){
	var arr = $('input[id^="cedulac_"]');
	var i 	= 0;
	
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind		= this.name.substring(pos+1);
			if(this.value!=''){
				i++;
			}
		}
	});
	
	if(i==0){
		del_itsoivt(0);
	}
}

function pasesp(){
	var arr = $('input[id^="cedulap_"]');
	var i 	= 0;
	
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind		= this.name.substring(pos+1);
			if(this.value!=''){
				i++;
			}
		}
	});
	
	if(i==0){
		del_itsoivtp(0);
	}
}

function del_itsoivt(id){
	id = id.toString();
	$('#tr_itsoivt_'+id).remove();
}

function del_itsoivtp(id){
	id = id.toString();
	$('#tr_itsoivtp_'+id).remove();
}

function puede(accion){
	var canvisitas  = 0;
	var maxgratis   = 0;
	var permiso		= '';
	var arr 		= $('input[id^="cedulac_"]');
	var items		= 0;
	
	$.ajax({
		url: "<?php echo site_url('ventas/soivt/puede'); ?>",
		dataType: "json",
		type: "POST",
		async: false,
		data: {"accion":accion},
		success: function(data){
			canvisitas = data.canvisitas;
			maxgratis  = data.maxgratis;
			
			$.each(arr, function(){
				nom=this.name;
				pos=this.name.lastIndexOf('_');
				if(pos>0){
					items++;
				}
			});
			
			canvisitas = (canvisitas+items)+1;
			
			if(canvisitas>maxgratis){
				permiso = 'N';
			}else{
				permiso = 'S';
			}
		}
	});
	
	return permiso;
}

function limpiainvitados(){
	var arrp = $('input[id^="cedulap_"]');
	var arrc = $('input[id^="cedulac_"]');
	
	$.each(arrp, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			id	= this.name.substring(pos+1);
			$('#tr_itsoivtp_'+id).remove();
		}
	});
	
	$.each(arrc, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			id	= this.name.substring(pos+1);
			$('#tr_itsoivt_'+id).remove();
		}
	});
}

function puedep(accion){
	var canvisitas  = 0;
	var maxgratis   = 0;
	var permiso		= '';
	var arr 		= $('input[id^="cedulap_"]');
	var items		= 0;
	
	$.ajax({
		url: "<?php echo site_url('ventas/soivt/puedep'); ?>",
		dataType: "json",
		type: "POST",
		async: false,
		data: {"accion":accion},
		success: function(data){
			canvisitas = data.canvisitas;
			maxpagos  = data.maxpagos;
			
			$.each(arr, function(){
				nom=this.name;
				pos=this.name.lastIndexOf('_');
				if(pos>0){
					items++;
				}
			});
			
			canvisitas = (canvisitas+items)+1;
			
			if(canvisitas>maxpagos){
				permiso = 'N';
			}else{
				permiso = 'S';
			}
		}
	});
	
	return permiso;
}

function add_itinv(){
	var accion = $("#accion").val();
	
	if(accion!=''){
		var socpuede = puede(accion);
		
		if(socpuede == 'N'){
			alert("EL socio alcanzo el maximo de pases gratuitos para el presente mes");
			return false;
		}
		
		var htm = <?php echo $campos; ?>;
		can = itspre_cont.toString();
		con = (itspre_cont+1).toString();
		htm = htm.replace(/<#i#>/g,can);
		htm = htm.replace(/<#o#>/g,con);
		$("#__INPL__").after(htm);
		$("#cana_"+can).numeric(".");
		$("#cana_"+can).keypress(function(e) {
			if(e.keyCode == 13) {
				add_itinv();
				return false;
			}
		});
		itspre_cont=itspre_cont+1;
	}else{
		alert("Debe introducir un numero de accion");
	}
}

function add_itinvp(){
	var accion = $("#accion").val();
	
	if(accion!=''){
		var socpuede = puedep(accion);
		
		if(socpuede == 'N'){
			alert("EL socio alcanzo el maximo de pases pagos para el presente mes");
			return false;
		}
		
		var htm = <?php echo $campos2; ?>;
		can = itsprep_cont.toString();
		con = (itsprep_cont+1).toString();
		htm = htm.replace(/<#i#>/g,can);
		htm = htm.replace(/<#o#>/g,con);
		$("#__INPLP__").after(htm);
		$("#cana_"+can).numeric(".");
		$("#cana_"+can).keypress(function(e) {
			if(e.keyCode == 13) {
				add_itinvp();
				return false;
			}
		});
		itsprep_cont=itsprep_cont+1;
	}else{
		alert("Debe introducir un numero de accion");
	}
}

function accionwrite(){
	var accion = $("#accion").val();
	
	limpiainvitados();
	
	$.ajax({
		url: "<?php echo site_url('ventas/soivt/search_accion'); ?>",
		dataType: "json",
		type: "POST",
		data: {"accion":accion},
		success: function(data){
			$("#ecarnet").text("");
			$("#etipo").text("");
			$("#econdicion").text("");
			$("#ederivado").text("");
			$("#ecodigo").text("");
			$("#cedula").val("");
			$("#apellidos").val("");
			$("#nombres").val("");
			$("#eestatus").css("background-color","#FFFFFF");
			
			carnet		= data.carnet;
			tipo		= data.tipo;
			relacion	= data.relacion;
			derivado	= data.derivado;
			codcli		= data.codcli;
			cedula		= data.cedula;
			apellidos	= data.apellidos;
			nombres		= data.nombres;
			cana		= data.cana;
			amarillo	= data.amarillo;
			
			$("#ecarnet").text(carnet);
			$("#etipo").text(tipo);
			$("#econdicion").text(relacion);
			$("#ederivado").text(derivado);
			$("#ecodigo").text(codcli);
			$("#cedula").val(cedula);
			$("#apellidos").val(apellidos);
			$("#nombres").val(nombres);
			
			fcedu = $("#cedula").val();
			fapel = $("#apellidos").val();
			fnomb = $("#nombres").val();
			
			if(cana<amarillo){
				$("#eestatus").css("background-color","#008000");
				$("#eestatus").text("Posee "+cana+" cuotas vencidas");
				$("#addlinkc").show();
				$("#addlinkp").show();
			}else if(cana==amarillo && cana!=undefined){
				$("#eestatus").css("background-color","#FFFF00");
				$("#eestatus").text("Tiene "+cana+" coutas vencidas");
				$("#addlinkc").show();
				$("#addlinkp").show();
			}else if(cana>amarillo){
				$("#eestatus").css("background-color","#FF0000");
				$("#eestatus").text("Debe "+cana+" cuotas");
				$("#addlinkc").hide();
				$("#addlinkp").hide();
			}else if(cana==undefined){
				$("#eestatus").css("background-color","#FFFFFF");
				$("#addlinkc").show();
				$("#addlinkp").show();
			}else{
				$("#eestatus").css("background-color","#FFFFFF");
				$("#addlinkc").show();
				$("#addlinkp").show();
			}
		}
	});

	
	restpasesgrat();
	restpasespag();
}

function buscacedc(id){
	id = id.toString();
	var cedula = $("#cedulac_"+id).val();
	
	$.ajax({
		url: "<?php echo site_url('ventas/soivt/search_ceduc'); ?>",
		dataType: "json",
		type: "POST",
		data: {"cedula":cedula, "lado":"1"},
		success: function(data){
			$("#apellidosc_"+id).val("");
			$("#nombresc_"+id).val("");
			$("#edadc_"+id).val("");
			
			apellidos	= data.apellidos;
			nombres		= data.nombres;
			edad		= data.edad;
			
			$("#apellidosc_"+id).val(apellidos);
			$("#nombresc_"+id).val(nombres);
			$("#edadc_"+id).val(edad);
			
			pasa = data.pasa;
			lado = data.lado;
			if(pasa=='N'){
				alert("El invitado excede la cantidad de visitas mensuales");
				if(lado==1)$('#tr_itsoivt_'+id).remove();
				if(lado==2)$('#tr_itsoivtp_'+id).remove();
			}
		}
	});
}

function buscacedp(id){
	id = id.toString();
	var cedula = $("#cedulap_"+id).val();
	
	$.ajax({
		url: "<?php echo site_url('ventas/soivt/search_ceduc'); ?>",
		dataType: "json",
		type: "POST",
		data: {"cedula":cedula, "lado":"2"},
		success: function(data){
			$("#apellidosp_"+id).val("");
			$("#nombresp_"+id).val("");
			$("#edadp_"+id).val("");
			
			apellidos	= data.apellidos;
			nombres		= data.nombres;
			edad		= data.edad;
			
			$("#apellidosp_"+id).val(apellidos);
			$("#nombresp_"+id).val(nombres);
			$("#edadp_"+id).val(edad);
			
			pasa = data.pasa;
			lado = data.lado;
			if(pasa=='N'){
				alert("El invitado excede la cantidad de visitas mensuales");
				if(lado==1)$('#tr_itsoivt_'+id).remove();
				if(lado==2)$('#tr_itsoivtp_'+id).remove();
			}
		}
	});
}
</script>
<?php } ?>

<fieldset  style='border: 0px outset #FEB404;background: #FFFFFF;'>
<table width='100%'>
	<tr>
		<td style='width:100%;'>
			<table id='titulo' style='background-color:#25507B;width:100%;border: 0px outset #000000;border-style: solid;'>
				<tr>
					<td style='text-align:center;font-size:8pt;font-weight:bold;color:#FFFFFF;'>REGISTRO DE INGRESO ACCIONISTA</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa1' style='font-size:8pt;border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DE LA ACCION</td>
				</tr>
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;' cellspacing='0' cellpadding='0'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'><?php echo $form->accion->label;  ?></td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Carnet</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;'>Tipo</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:70px;' id='etipo'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:100px;'>U. Mes Solvente</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:70px;' id='eultimo'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:50px;'>Codigo</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#1A1A1A;font-weight:bold;width:60px;' id='ecodigo'>&nbsp;</td>
							</tr>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;' rowspan='2'><?php echo $form->accion->output;  ?></td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:60px;' id='ecarnet' rowspan='2'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;'>Condicion</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:70px;' id='econdicion'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;'>Estatus Finan.</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:70px;font-size:16pt;' id='eestatus' colspan='4'>&nbsp;</td>
							</tr>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>	
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;'>Derivado</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:70px;' id='ederivado'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:100px;'>Mes</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:70px;' id='emes'><?php echo date('M'); ?></td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:50px;'>A&ntilde;o</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:60px;' id='eano'><?php echo date("Y"); ?></td>
							</tr>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>	
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>P. Gratis</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:80px;' id='epasesg'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:70px;'>P. Adicionales</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:70px;' id='epasesa'>&nbsp;</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:70px;'>Cortesia</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:70px;' id='ecortesia'>
									<select name="corte" id="corte">
										<option value="S">SI</option>
										<option value="N">NO</option>
									</select>
								</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:50px;'>Transeunte</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:60px;' id='etranseunte'>
									<select name="transe" id="transe">
										<option value="S">SI</option>
										<option value="N">NO</option>
									</select>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa1' style='font-size:8pt;border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;' >DATOS DEL SOCIO</td>
				</tr>
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;' cellspacing='0' cellpadding='0'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:60px;'>Apellidos</td>
								<td style='height:25px;text-align:left;background-color:#5B9BD5;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:240px;'><?php echo $form->apellidos->output;  ?></td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:60px;'>Cedula</td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:70px;'><?php echo $form->cedula->output;  ?></td>
							</tr>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:60px;'>Nombres</td>
								<td style='height:25px;text-align:left;background-color:#5B9BD5;border: 1px outset #5780A5;color:#000000;font-weight:bold;width:240px;'><?php echo $form->nombres->output;  ?></td>
								<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:60px;'>Defuncion</td>
								<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:70px;' id='emuerte'>&nbsp;</td>
							</tr>
							<tr>
								<td colspan='4'>
									<table style='width:100%;' cellspacing='0' cellpadding='0'>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>U. Ingreso</td>
											<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;' id='euingreso'>&nbsp;</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>Sanciones</td>
											<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:35%;' id='esansion'>&nbsp;</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>Vence</td>
											<td style='height:25px;text-align:center;background-color:#FFFFFF;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:25%;' id='evence'>&nbsp;</td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td colspan='4'>
									<table style='width:100%;' cellspacing='0' cellpadding='0'>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>F. Ingreso</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>H. Ingreso</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>F. Salida</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>H. Salida</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>Placa Vh.</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'>Modelo Vh.</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:20%;'>Status Vh.</td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:20%;'>Motivo</td>
										</tr>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'><?php echo $form->fechai->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'><?php echo $form->horai->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'><?php echo $form->fechas->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'><?php echo $form->horas->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'><?php echo $form->placavh->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:10%;'><?php echo $form->modelovh->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:20%;'><?php echo $form->estadovh->output;  ?></td>
											<td style='height:25px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:20%;'><?php echo $form->motivo->output;  ?></td>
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
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 2px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td id='separa1' style='font-size:8pt;border: 1px outset #1E90FF;text-align:center;background-color:#25507B;color:#FFFFFF;font-weight:bold;width:100%;' >PASES</td>
				</tr>
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;' cellspacing='0' cellpadding='0'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='solapas' valign='top' width="100%" style='height:160px;background-color:#7A9FC0;'>
									<div id="maintabcontainer">
										<ul>
											<li><a href="#tab1">PASES DE CORTESIA GRATUITOS</a></li>
											<li><a href="#tab2">PASES ADICIONALES</a></li>
										</ul>
										<div id="tab1" style='background:#EEFFFF;'>
											<table border='0' style='width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 110px;' id='sgratis' cellspacing='0' cellpadding='0'>
												<tr id='__INPL__'>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Cedula</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:130px;'>Apellidos</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:130px;'>Nombres</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Edad</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Fecha I.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Hora I.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Fecha S.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Hora S.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:120px;'>Tipo</td>
													<td  class="littletableheaderdet"  style='background:#5B9BD5;text-align:center'><a href='#' onclick="add_itinv()" title='Agregar otro articulo'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 18, 'alt'=>'Agregar otro invitado', 'title' => 'Agregar otro invitado', 'border'=>'0')); ?></a></td>
												</tr>
												
												<?php for($i=0;$i<$form->max_rel_count['itsoivt'];$i++) { 
													$it_cedula  	= "cedulac_${i}";
													$it_apellidos  	= "apellidosc_${i}";
													$it_nombres  	= "nombresc_${i}";
													$it_edadc	  	= "edadc_${i}";
													$it_fechaic  	= "fechaic_${i}";
													$it_horasic  	= "horasic_${i}";
													$it_fechasc  	= "fechasc_${i}";
													$it_horasc  	= "horassc_${i}";
													$it_tipoc	  	= "tipoc_${i}";
												?>
												<div style="overflow-y: scroll; height:100%;width:100%;">
												<tr id='tr_itsoivt_<?php echo $i; ?>' style='width:80%;'>
													<td><?php echo $form->$it_cedula->output;    ?></td>
													<td><?php echo $form->$it_apellidos->output; ?></td>
													<td><?php echo $form->$it_nombres->output;   ?></td>
													<td><?php echo $form->$it_edadc->output; 	 ?></td>
													<td><?php echo $form->$it_fechaic->output;   ?></td>
													<td><?php echo $form->$it_horasic->output;   ?></td>
													<td><?php echo $form->$it_fechasc->output;   ?></td>
													<td><?php echo $form->$it_horasc->output;    ?></td>
													<td><?php echo $form->$it_tipoc->output;     ?></td>
													<td align='center'><a href='#' id="del_itsoivt<?php echo $i ?>" title='Eliminar fila' onclick='del_itsoivt(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
												</tr>
												</div>
												<?php } ?>
											</table>
										</div>
										
										<div id="tab2" style='background:#EEFFFF;'>
											<table border='0' style='width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 110px;' id='sgratis' cellspacing='0' cellpadding='0'>
												<tr id='__INPLP__'>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Cedula</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:130px;'>Apellidos</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:130px;'>Nombres</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Edad</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Fecha I.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Hora I.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Fecha S.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:80px;'>Hora S.</td>
													<td style='height:15px;text-align:center;background-color:#5B9BD5;border: 1px outset #5780A5;color:#FFFFFF;font-weight:bold;width:120px;'>Tipo</td>
													<td  class="littletableheaderdet"  style='background:#5B9BD5;text-align:center'><a href='#' id='addlink' onclick="add_itinvp()" title='Agregar otro invitado'><?php echo img(array('id'=>'addlinkp','src' =>"images/agrega4.png", 'height' => 18, 'alt'=>'Agregar otro invitado', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
												</tr>
												
												<?php for($i=0;$i<$form->max_rel_count['itsoivtp'];$i++) { 
													$it_cedula  	= "cedulap_${i}";
													$it_apellidos  	= "apellidosp_${i}";
													$it_nombres  	= "nombresp_${i}";
													$it_edadc	  	= "edadp_${i}";
													$it_fechaic  	= "fechaip_${i}";
													$it_horasic  	= "horasip_${i}";
													$it_fechasc  	= "fechasp_${i}";
													$it_horasc  	= "horassp_${i}";
													$it_tipoc	  	= "tipop_${i}";
												?>
												<div style="overflow-y: scroll; height:100%;width:100%;">
												<tr id='tr_itsoivtp_<?php echo $i; ?>' style='width:80%;'>
													<td><?php echo $form->$it_cedula->output;    ?></td>
													<td><?php echo $form->$it_apellidos->output; ?></td>
													<td><?php echo $form->$it_nombres->output;   ?></td>
													<td><?php echo $form->$it_edadc->output; 	 ?></td>
													<td><?php echo $form->$it_fechaic->output;   ?></td>
													<td><?php echo $form->$it_horasic->output;   ?></td>
													<td><?php echo $form->$it_fechasc->output;   ?></td>
													<td><?php echo $form->$it_horasc->output;    ?></td>
													<td><?php echo $form->$it_tipoc->output;     ?></td>
													<td align='center'><a href='#' id="del_itsoivtp<?php echo $i ?>" title='Eliminar fila' onclick='del_itsoivtp(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
												</tr>
												</div>
												<?php } ?>
											</table>
										</div>
									</div>
								</td>	
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
