<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>
	
<style type='text/css'>
	.button1{
	font-family:arial;
	text-decoration:none;
	padding: 4px 8px;
	font-weight:bold;
	font-size:10px;color:#FFFFFF;
	background-color:#4C77A0;
	border-radius:6px;
	border:2px solid #FFFFFF;
	}

	.button1:hover{
		opacity: 0.6;
		text-decoration:none;
	}

	.button1:focus{
		opacity: 0.6;
		text-decoration:none;
	}
</style>

<script language="javascript" type="text/javascript">
var bandera = '1';

$(document).ready(function() {
	$('#fproveed').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasprv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term, "tipo":"M"},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#fproveed').val('');
						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
						}
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#tproveed').text(ui.item.nombre);
		}
	});
});

function recargar(){
	$('#fproveed').val('');
	$('#ffecha').val('');
	$('#fnumero').val('');
	$('#otipo').val('TD');
	$('#abonosdoc tr').remove();
	$('#trelacion tr').remove();

	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/devremipend'); ?>",
		type: "POST",
		dataType: "json",
		data: {'bandera': bandera},
		success:
		function(data){
			if(data.rr=='N'){
				$('#detalles tr').remove();
				apprise("No existen remisiones que mostrar");
			}else{
				$('#detalles tr').remove();
				event_data	= '';
				event_data += '<tr>';
					event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Id</td>';
					event_data += '<td class="littletablerowth" style="width:85px;"  align="center">Codigo</td>';
					event_data += '<td class="littletablerowth" style="width:255px;" align="center">Nombre</td>';
					event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Tipo</td>';
					event_data += '<td class="littletablerowth" style="width:90px;"  align="center">N&uacute;mero</td>';
					event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Fecha</td>';
					event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Monto $</td>';
                    event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Abonos $</td>';
				event_data += '</tr>';
					
				$('#detalles').append(event_data);

				$.each(data.rr, function(ind, value){
					event_data	= '';
					event_data += '<tr>';
						event_data += '<td class="littletablerow" style="text-align:right;color:#0000FF;cursor:pointer;" onclick="rabonar('+value.id+');"><u style="color:#0000FF;">'+value.id+'</u></td>';
						event_data += '<td class="littletablerow" id="prv_'+value.id+'">'+value.cod_prv+'</td>';
						event_data += '<td class="littletablerow">'+value.nombre+'</td>';
						event_data += '<td class="littletablerow" style="text-align:center;">'+value.tipo_doc+'</td>';
						event_data += '<td class="littletablerow">'+value.numero+'</td>';
						event_data += '<td class="littletablerow" style="text-align:center;">'+value.fecha+'</td>';
						event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.monto,2)+'</td>';
						event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.abonos,2)+'</td>';
					event_data += '</tr>';
				
					$('#detalles').append(event_data);
				});
			}
		}
	});
}

function buscaremi(){
	var proveed = $('#fproveed').val();
	var fecha	= $('#ffecha').val();
	var numero	= $('#fnumero').val();
	var tipo	= $('#otipo').val();

	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/devremi'); ?>",
		type: "POST",
		dataType: "json",
		data: {'proveed': proveed, 'fecha': fecha, 'numero': numero, 'bandera': bandera, 'tipo': tipo},
		success:
		function(data){
			if(data.rr=='N'){
				apprise("No existen registros que coincidan con los filtros aplicados");
			}else{
				$('#detalles tr').remove();
				$('#abonosdoc tr').remove();
				event_data	= '';
				event_data += '<tr>';
					event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Id</td>';
					event_data += '<td class="littletablerowth" style="width:85px;"  align="center">Codigo</td>';
					event_data += '<td class="littletablerowth" style="width:255px;" align="center">Nombre</td>';
					event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Tipo</td>';
					event_data += '<td class="littletablerowth" style="width:90px;"  align="center">N&uacute;mero</td>';
					event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Fecha</td>';
					event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Monto $</td>';
                    event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Abonos $</td>';
				event_data += '</tr>';
					
				$('#detalles').append(event_data);

				$.each(data.rr, function(ind, value){
					event_data	= '';
					event_data += '<tr>';
						event_data += '<td class="littletablerow" style="text-align:right;color:#0000FF;cursor:pointer;" onclick="rabonar('+value.id+');"><u style="color:#0000FF;">'+value.id+'</u></td>';
						event_data += '<td class="littletablerow" id="prv_'+value.id+'">'+value.cod_prv+'</td>';
						event_data += '<td class="littletablerow">'+value.nombre+'</td>';
						event_data += '<td class="littletablerow" style="text-align:center;">'+value.tipo_doc+'</td>';
						event_data += '<td class="littletablerow">'+value.numero+'</td>';
						event_data += '<td class="littletablerow" style="text-align:center;">'+value.fecha+'</td>';
						event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.monto,2)+'</td>';
						event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.abonos,2)+'</td>';
					event_data += '</tr>';
				
					$('#detalles').append(event_data);
				});
			}
		}
	});
}

function rabonar(id){
	var id 		= id.toString();
	var prv		= $("#prv_"+id).text();
	var tip		= '';
	var mmonto 	= 0;
	var mabonos	= 0;
	var msaldo 	= 0;
	var mont	= 0;
	var abon	= 0;
	
	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/devabona'); ?>",
		type: "POST",
		async: false,
		dataType: "json",
		data: {'id': id, 'prv': prv},
		success:
			function(data){
				if(data.rr=='N'){
					apprise("Ocurrio un error interno, contacte soporte");
				}else{
					$.each(data.rr, function(ind, value){
						tip = value.tipo_doc;
					});

					if(tip!='AN'){
						$('#titu2').text('Abono de Documentos');
						$('#abonosdoc tr').remove();
						$('#trelacion tr').remove();
						event_data	= '';
						event_data += '<tr>';
							event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Id</td>';
							event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Tipo</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">N&uacute;mero</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Fecha</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Dias</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Monto</td>';
                    	    event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Abonos $</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Saldo $</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Abono $</td>';
						event_data += '</tr>';
					
						$('#abonosdoc').append(event_data);

						$.each(data.rr, function(ind, value){
							mmonto = mmonto+parseFloat(value.monto);
							mabonos= mabonos+parseFloat(value.abonos);
							msaldo = msaldo+parseFloat(value.saldo);

							event_data	= '';
							event_data += '<tr>';
								event_data += '<td id="abid_'+ind+'" class="littletablerow" style="text-align:right;color:#0000FF;cursor:pointer;" onclick="verrelacion('+value.id+');"><u style="color:#0000FF;">'+value.id+'</u></td>';
								event_data += '<td id="abtp_'+ind+'" class="littletablerow" style="text-align:center;">'+value.tipo_doc+'</td>';
								event_data += '<td id="abnr_'+ind+'" class="littletablerow">'+value.numero+'</td>';
								event_data += '<td id="abfc_'+ind+'" class="littletablerow">'+value.fecha+'</td>';
								event_data += '<td id="abdi_'+ind+'" class="littletablerow" style="text-align:right;color:#B53C3C;">'+value.dias+'</td>';
								event_data += '<td id="abmt_'+ind+'" class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.monto,2)+'</td>';
								event_data += '<td id="abab_'+ind+'" class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.abonos,2)+'</td>';
								event_data += '<td id="absl_'+ind+'" class="littletablerow" style="text-align:right;color:#008000;">'+nformat(value.saldo,2)+'</td>';
								event_data += '<td class="littletablerow" style="text-align:center;"><input onclick="clickabono('+ind+');" onkeyup="aboescribe('+ind+');" type="text" id="fabono_'+ind+'" name="fabono_'+ind+'" style="width:60px;text-align:right;" onkeypress="return valideKey(event);"></td>';
							event_data += '</tr>';
					
							$('#abonosdoc').append(event_data);
						});

						event_data	= '';
						event_data += '<tr>';
							event_data += '<td>&nbsp;</td>';
							event_data += '<td>&nbsp;</td>';
							event_data += '<td>&nbsp;</td>';
							event_data += '<td>&nbsp;</td>';
							event_data += '<td class="littletablerowth">Totales:</td>';
							event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(mmonto,2)+'</td>';
							event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(mabonos,2)+'</td>';
							event_data += '<td class="littletablerow" style="text-align:right;color:#008000;">'+nformat(msaldo,2)+'</td>';
							event_data += '<td class="littletablerow" style="text-align:right;color:#008000;" id="tabonado">0.00</td>';
						event_data += '</tr>';

						$('#abonosdoc').append(event_data);

						event_data	= '';
						event_data += '<tr>';
							event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Nro</td>';
							event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Tipo</td>';
							event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Moneda</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Monto VES</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Monto Divisa</td>';
							event_data += '<td class="littletablerowth" style="width:90px;"  align="center">Numero</td>';
                    	    event_data += '<td class="littletablerowth" style="width:90px;"  align="center" colspan="2">Desde</td>';
							event_data += '<td style="text-align:center;cursor:pointer;" href=# onclick="add_fp();" title="Agregar Forma de Pago"><img src="../../images/agrega4.png" alt="none" width="14" height="14"></td>';
						event_data += '</tr>';
					
						$('#abonosdoc').append(event_data);
					}else{
						if(data.codprvan=='S'){
							if(data.prvexiste=='S'){
								$.each(data.rr, function(ind, value){
									mont = value.monto;
									abon = value.abonos;
								});
								
								if(mont!=abon){
									$('#titu2').text('Reintegrar Anticipo');
									$('#abonosdoc tr').remove();
									$('#trelacion tr').remove();

									event_data	= '';
									event_data += '<tr><td align="center" style="border: 1px outset #FEB404;"><table align="center" style="width:100%;">';
									event_data += '<tr>';
										event_data += '<td class="littletablerowth" style="width:45px;"  align="left">Banco</td>';
										event_data += '<td class="littletablerow" style="width:150px;" align="center" colspan="2"><select style="width:150px;border-color:transparent;font-size:6pt;" class="littletablerow" name="anbanc" id="anbanc">';
											$.each(data.bc, function(indice, value){
												event_data += '<option value="'+value.id+'">'+value.para+'</option>';
											});
										event_data += '</select></td>';
									event_data += '</tr>';
									event_data += '<tr>';
										event_data += '<td class="littletablerowth" style="width:45px;"  align="left">Tipo</td>';
										event_data += '<td class="littletablerow" style="width:150px;" align="center" colspan="2"><select style="width:150px;border-color:transparent;font-size:6pt;" class="littletablerow" name="antipo" id="antipo">';
											event_data += '<option value="DP">DEPOSITO</option>';
											event_data += '<option value=NC">NOTA DE CREDITO</option>';
										event_data += '</select></td>';
									event_data += '</tr>';
									event_data += '<tr>';
										event_data += '<td class="littletablerowth" style="width:45px;"  align="left">N&uacute;mero</td>';
										event_data += '<td class="littletablerow"   style="width:45px;"  align="left"><input type="text" style="width:144px;" id="annumero"></td>';
									event_data += '</tr>';
									event_data += '<tr>';
										event_data += '<td class="littletablerowth" style="width:45px;"  align="left">Beneficiario</td>';
										event_data += '<td class="littletablerow"   style="width:45px;"  align="left"><input type="text" style="width:144px;" id="anbenefi" value="'+data.nombre+'"></td>';
									event_data += '</tr>';
									event_data += '<td></td>';
									event_data += '<td class="button1" onclick="savean('+id+');" style="cursor:pointer;text-align:center;" title="Reintegrar Anticipo">Guardar</td>';
									event_data += '</table></td></tr>';
					
									$('#abonosdoc').append(event_data);

									$('#anbenefi').prop('disabled', true);
								}else{
									$('#titu2').text('Abono de Documentos');
									$('#abonosdoc tr').remove();
									$('#trelacion tr').remove();

									event_data	= '';
									event_data += '<tr><td align="center" style="border: 0px outset #FEB404;"><table align="center" style="width:100%;">';
									event_data += '<tr>';
										event_data += '<td class="littletablerowth">numppro</td>';
										event_data += '<td class="littletablerowth">tipoppro</td>';
										event_data += '<td class="littletablerowth">cod_prv</td>';
										event_data += '<td class="littletablerowth">tipo_doc</td>';
										event_data += '<td class="littletablerowth">numero</td>';
										event_data += '<td class="littletablerowth">fecha</td>';
										event_data += '<td class="littletablerowth">monto</td>';
									event_data += '</tr>';
									
										$.each(data.rela, function(ind, value){
											event_data += '<tr>';
												event_data += '<td class="littletablerow">'+value.numppro+'</td>';
												event_data += '<td class="littletablerow">'+value.tipoppro+'</td>';
												event_data += '<td class="littletablerow">'+value.cod_prv+'</td>';
												event_data += '<td class="littletablerow">'+value.tipo_doc+'</td>';
												event_data += '<td class="littletablerow">'+value.numero+'</td>';
												event_data += '<td class="littletablerow">'+value.fecha+'</td>';
												event_data += '<td class="littletablerow">'+value.monto+'</td>';
											event_data += '</tr>';
										});
									
									event_data += '</table></td></tr>';

									$('#trelacion').append(event_data);
								}
							}else{
								apprise('El codigo de proveedor definido en valores no existe en el modulo de proveedores');
							}
						}else{
							apprise('Debe definir en valores el codigo de proveedor a aplicar en los AN');
						}
					}
				}
			}
	});
}

function add_fp(){
	var tasad	= parseFloat($("#tasad").val());
	var tasae	= parseFloat($("#tasae").val());
	var tasap	= parseFloat($("#tasap").val());
	var abonos	= parseFloat($("#tabonado").text());

	if(abonos==0){
		apprise('El monto del abono debe ser mayor a cero');
		return false;
	}

	if(tasad==='' || tasad==0){
		apprise('Debe definir la tasa del dolar');
		return false;
	}

	if(tasae==='' || tasae==0){
		apprise('Debe definir la tasa del euro');
		return false;
	}

	if(tasap==='' || tasap==0){
		apprise('Debe definir la tasa del peso');
		return false;
	}

	var arr 		= $('input[id^="fpmone_"]');
	var ind 		= 0;
	var tipo		= [];
	var desde		= [];
	var event_data 	= '';
	/*
	var montob		= parseFloat(abonos*tasad);
	var montob		= roundNumber(montob,2);
	*/
	$.each(arr, function(){
		ind++;
	});

	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/getfp'); ?>",
		type: "POST",
		dataType: "json",
		data: {},
		success:
		function(data){
			event_data += '<tr id=tr_'+ind+'>';
				event_data += '<td class="littletablerow" style="width:35px;"  align="center">'+ind+'</td>';
				event_data += '<td class="littletablerow" style="width:100px;"  align="center"><select style="width:100px;border-color:transparent;font-size:6pt;" class="littletablerow" onchange="cambiatipo('+ind+');" name="fptipo_'+ind+'" id="fptipo_'+ind+'">';
					$.each(data.fp, function(indice, value){
						event_data += '<option value="'+value.tipo+'">'+value.nombre+'</option>';
					});
				event_data += '</select></td>';
				event_data += '<td class="littletablerow" style="width:35px;"  align="center"><input type="text" style="width:35px;text-align:center;" id="fpmone_'+ind+'" name="fpmone_'+ind+'" value="VES"></td>';
				event_data += '<td class="littletablerow" style="width:90px;"  align="center"><input style="text-align:right;width:60px;" type="text" value="0.00" id="fpmontb_'+ind+'" onclick="clinckmontob('+ind+');" onkeyup="fpescribeb('+ind+');" onkeypress="return valideKey(event);"></td>';
				event_data += '<td class="littletablerow" style="width:90px;"  align="center"><input style="text-align:right;width:60px;" type="text" value="0.00" id="fpmontd_'+ind+'" onclick="clinckmontod('+ind+');" onkeyup="fpescribed('+ind+');" onkeypress="return valideKey(event);"></td>';
				event_data += '<td class="littletablerow" style="width:90px;"  align="center"><input style="text-align:right;width:80px;" valur="" id="fpnumero_'+ind+'"></td>';
				event_data += '<td class="littletablerow" style="width:150px;" align="center" colspan="2"><select style="width:150px;border-color:transparent;font-size:6pt;" class="littletablerow" name="bancizq_'+ind+'" id="bancizq_'+ind+'">';
					$.each(data.bc, function(indice, value){
						event_data += '<option value="'+value.id+'">'+value.para+'</option>';
					});
				event_data += '</select></td>';

				event_data += '<td style="text-align:center;cursor:pointer;" href=# onclick="del_fp('+ind+');" title="Eliminar Forma de Pago"><img src="../../images/delete.png" alt="none" width="14" height="14"></td>';
			event_data += '</tr>';
			
			$('#abonosdoc').append(event_data);

			var event_data 	= '';
			event_data += '<tr id=tresta_>';
				event_data += '<td class="littletablerowth" style="width:35px;"  align="center">Restante:</td>';
				event_data += '<td class="littletablerowth" style="width:35px;"  align="center">VES</td>';
				event_data += '<td class="littletablerow"   style="width:35px;"  align="center" id="restab">0.00</td>';
				event_data += '<td class="littletablerowth" style="width:35px;"  align="center">USD</td>';
				event_data += '<td class="littletablerow"   style="width:35px;"  align="center" id="restad">0.00</td>';
				event_data += '<td class="littletablerowth" style="width:35px;"  align="center">EUR</td>';
				event_data += '<td class="littletablerow"   style="width:35px;"  align="center" id="restae">0.00</td>';
				event_data += '<td class="littletablerowth" style="width:35px;"  align="center">COP</td>';
				event_data += '<td class="littletablerow"   style="width:35px;"  align="center" id="restap">0.00</td>';
			event_data += '</tr>';

			$('#tresta_').remove();
			$('#abonosdoc').append(event_data);

			var resta = restante();
			var mone  = $("#fpmone_"+ind).val();
			$.each(resta, function(index, value){
				if(mone=='VES'){
					$("#fpmontd_"+ind).val(value.restad);
					$("#fpmontb_"+ind).val(value.restab);
				}
				if(mone=='USD'){
					$("#fpmontd_"+ind).val(value.restad);
					$("#fpmontb_"+ind).val(value.restab);
				}
				if(mone=='EUR'){
					$("#fpmontd_"+ind).val(value.restae);
					$("#fpmontb_"+ind).val(value.restab);
				}
				if(mone=='COP'){
					$("#fpmontd_"+ind).val(value.restap);
					$("#fpmontb_"+ind).val(value.restab);
				}
			});

			muestradiff();
			bloquea();

			var event_data 	= '';
			event_data += '<tr id="btguarda_">';
			event_data += '<td colspan="8"></td>';
				event_data += '<td class="button1" onclick="save();" style="cursor:pointer;text-align:center;" title="Guardar Abono">Guardar</td>';
			event_data += '</tr>';

			$('#btguarda_').remove();
			$('#abonosdoc').append(event_data);
		}
	});
}

function clinckmontob(id){
	var id 	= id.toString();
	$("#fpmontb_"+id).select();
}

function clinckmontod(id){
	var id 	= id.toString();
	$("#fpmontd_"+id).select();
}

function valideKey(evt){
	// code is the decimal ASCII representation of the pressed key.
	var code = (evt.which) ? evt.which : evt.keyCode;
			
	if(code==8) { // backspace.
	  return true;
	} else if(code>=48 && code<=57) { // is a number.
	  return true;
	} else if(code==46) { // is a punto.
	  return true;
	} else{ // other keys.
	  return false;
	}
}

function restante(){
	/*var id 		= id.toString();*/
	var abonos	= totaliza();
	var arr 	= $('input[id^="fpmontd_"]');
	var abono	= 0;
	var suma	= 0;
	var ind		= 0;
	var restad	= 0;
	var tasad	= parseFloat($("#tasad").val());
	var tasae	= parseFloat($("#tasae").val());
	var tasap	= parseFloat($("#tasap").val());
	var devuelve= [];
	var abonosbs= parseFloat(abonos*tasad);
	
	abonosbs = roundNumber(abonosbs,2);
	
	$.each(arr, function(){
		abono 	= parseFloat($("#fpmontb_"+ind).val());
		suma	= parseFloat(suma+abono);
		ind++;
	});
	
	//Bs
	restab = parseFloat(abonosbs-suma);

	//Euros
	var montoe	= parseFloat(restab/tasae);
	var restae	= roundNumber(montoe,2);

	//Pesos
	var montop	= parseFloat(restab*tasap);
	var restap	= roundNumber(montop,2);

	//Dolares
	var restad = parseFloat(restab/tasad);
	var restad = roundNumber(restad,2);
	/*$("#restab").text(restab);*/

	devuelve.push({
		restad: restad,
		restae: restae,
		restap: restap,
		restab: restab
	});

	return devuelve;
}

function muestradiff(){
	var resta = restante();

	$.each(resta, function(index, value){
		$("#restad").text(nformat(value.restad,2));
		$("#restae").text(nformat(value.restae,2));
		$("#restap").text(nformat(value.restap,2));
		$("#restab").text(nformat(value.restab,2));
	});
}

function del_fp(id){
	var ind = id.toString();
	$('#tr_'+ind).remove();
	
	var hay = canafp();
	if(hay=='N'){
		desbloquea();
		$('#btguarda_').remove();
	}
}

function cambiatipo(id){
	var id 		= id.toString();
	var tipo	= $('#fptipo_'+id).val();
	var tasad	= parseFloat($("#tasad").val());
	var tasae	= parseFloat($("#tasae").val());
	var tasap	= parseFloat($("#tasap").val());
	var abonos	= parseFloat($("#tabonado").text());
	var montob	= 0;
	var montod	= 0;
	var montoa	= 0;
	
	if(abonos==0){
		apprise('El monto del abono debe ser mayor a cero');
		return false;
	}

	if(tasad==='' || tasad==0){
		apprise('Debe definir la tasa del dolar');
		return false;
	}

	if(tasae==='' || tasae==0){
		apprise('Debe definir la tasa del euro');
		return false;
	}
	
	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/getmoneda'); ?>",
		type: "POST",
		dataType: "json",
		data: {'tipo': tipo},
		success:
		function(data){
			$('#fpmone_'+id).val(data.mone);
			fpescribeb(id);
		}
	});
}

function fpescribed(id){
	var id 		= id.toString();
	var monto	= parseFloat($("#fpmontd_"+id).val());
	var moneda	= $("#fpmone_"+id).val();
	var tasad	= parseFloat($("#tasad").val());
	var tasae	= parseFloat($("#tasae").val());
	var tasap	= parseFloat($("#tasap").val());

	if(moneda=='VES' || moneda=='USD'){
		var montob = parseFloat(monto*tasad);
		$("#fpmontb_"+id).val(roundNumber(montob,2));
	}

	if(moneda=='EUR'){
		var montob = parseFloat(monto*tasae);
		$("#fpmontb_"+id).val(roundNumber(montob,2));
	}

	if(moneda=='COP'){
		var montob = parseFloat(monto/tasap);
		$("#fpmontb_"+id).val(roundNumber(montob,2));
	}

	muestradiff();
}

function fpescribeb(id){
	var id 		= id.toString();
	var monto	= parseFloat($("#fpmontb_"+id).val());
	var moneda	= $("#fpmone_"+id).val();
	var tasad	= parseFloat($("#tasad").val());
	var tasae	= parseFloat($("#tasae").val());
	var tasap	= parseFloat($("#tasap").val());

	if(moneda=='VES' || moneda=='USD'){
		var montod = parseFloat(monto/tasad);
		$("#fpmontd_"+id).val(roundNumber(montod,2));
	}

	if(moneda=='EUR'){
		var montod = parseFloat(monto/tasae);
		$("#fpmontd_"+id).val(roundNumber(montod,2));
	}

	if(moneda=='COP'){
		var montod = parseFloat(monto*tasap);
		$("#fpmontd_"+id).val(roundNumber(montod,2));
	}

	muestradiff();
}

function aboescribe(id){
	totaliza();
}

function clickabono(id){
	var id 		= id.toString();
	var idsprm 	= $("#abid_"+id).text();
	var ind		= idsprm.toString();
	
	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/devsaldo'); ?>",
		type: "POST",
		dataType: "json",
		data: {'id': ind},
		success:
		function(data){
			$("#fabono_"+id).val(parseFloat(data.saldo));
			$("#fabono_"+id).select();
			totaliza();
		}
	});
}

function totaliza(){
	var arr 	= $('input[id^="fabono_"]');
	var ind 	= 0;
	var tota	= 0;
	var abono 	= 0;

	$.each(arr, function(){
		abono 	= Number($("#fabono_"+ind).val());
		tota	= parseFloat(tota+abono);
		ind++;
	});

	$("#tabonado").text(nformat(tota,2));

	return tota;
}

function bloquea(){
	var arr 	= $('input[id^="fabono_"]');
	var arr2 	= $('input[id^="fpmontd_"]');
	
	var ind 	= 0;
	$.each(arr, function(){
		$("#fabono_"+ind).prop('disabled', true);
		ind++;
	});

	var ind 	= 0;
	$.each(arr2, function(){
		$("#fpmone_"+ind).prop('disabled', true);
		ind++;
	});

	$('#tasad').prop('disabled', true);
	$('#tasae').prop('disabled', true);
	$('#tasap').prop('disabled', true);
}

function desbloquea(){
	var arr 	= $('input[id^="fabono_"]');
	var ind 	= 0;

	$.each(arr, function(){
		$("#fabono_"+ind).prop('disabled', false);
		ind++;
	});

	$('#tasad').prop('disabled', false);
	$('#tasae').prop('disabled', false);
	$('#tasap').prop('disabled', false);
}

function canafp(){
	var arr = $('input[id^="fpmontd_"]');
	var hay = 'N';
	
	$.each(arr, function(){
		hay = 'S';
	});

	return hay;
}

function savean(id){
	var id 		= id.toString();
	var banco 	= $('#anbanc').val();
	var tipo	= $('#antipo').val();
	var numero	= $('#annumero').val();
	var benefi	= $('#anbenefi').val();

	/* validacion */
	if(numero===''){
		alert('Debe introducir el numero de deposito o transferencia');
		$('#annumero').focus();
	}else if(benefi===''){
		alert('Debe introducir un beneficiario');
		$('#anbenefi').focus();
	}else{
		$.ajax({
			url:  "<?php echo site_url('finanzas/sprm/saveremian'); ?>",
			type: "POST",
			dataType: "json",
			data: {'banco': banco, 'tipo': tipo, 'numero': numero, 'benefi': benefi, 'id': id},
			success:
			function(data){
				setTimeout(
					function recargar(){
						window.location.reload();
					},
				500);
			}
		});
	}
}

function save(){
	var arr 	= $('input[id^="fpmontd_"]');
	var arr2 	= $('input[id^="fabono_"]');
	var sumabs	= 0;
	var abono	= 0;
	var tasad	= parseFloat($("#tasad").val());
	var totab	= 0;
	var vacio	= 'N';
	var fp		= [];
	var doc		= [];
	var abona	= 0;
	var medio	= 'N';

	/*Obtiene total abonado en USD*/
	var totad 	= parseFloat(totaliza());

	/*Obtiene total abonado en Bs*/
	var ind		= 0;
	$.each(arr, function(){
		abono 	= parseFloat($("#fpmontb_"+ind).val());
		sumabs	= parseFloat(sumabs+abono);
		ind++;
	});

	/*Convierte el total en USD a Bs*/
	totab = roundNumber(totad*tasad,2);
	totab = parseFloat(totab);

	/*Verifica que no existan campos en cero o vacios*/
	var ind	= 0;
	$.each(arr, function(){
		abono 	= parseFloat($("#fpmontb_"+ind).val());
		console.log(abono);
		if(abono==0 || abono==='' || isNaN(abono)){
			vacio = 'S';
		}
		ind++;
	});

	/*Verifica campo numero*/
	var ind	= 0;
	$.each(arr, function(){
		var fptip = $("#fptipo_"+ind).val();
		var fpnum = $("#fpnumero_"+ind).val();
		var medioe= tarjetamedio(fptip);

		if(medioe=='S' && fpnum===''){
			medio = 'S';
		}

		ind++;
	});

	/*Llena arreglo con formas de pago*/
	var ind	= 0;
	$.each(arr, function(){
		fp.push({
			tipo: $("#fptipo_"+ind).val(),
			mone: $("#fpmone_"+ind).val(),
			montob: parseFloat($("#fpmontb_"+ind).val()),
			montod: parseFloat($("#fpmontd_"+ind).val()),
			numero: $("#fpnumero_"+ind).val(),
			banco: $("#bancizq_"+ind).val()
		});
		ind++;
	});

	/*Llena arreglo con datos de los documentos*/
	var ind	= 0;
	$.each(arr2, function(){
		abona = parseFloat($("#fabono_"+ind).val());
		if(isNaN(abona))abona=0;
		if(abona!=0){
			doc.push({
				id: $("#abid_"+ind).text(),
				tipo: $("#abtp_"+ind).text(),
				numero: $("#abnr_"+ind).text(),
				fecha: $("#abfc_"+ind).text(),
				dias: $("#abdi_"+ind).text(),
				monto: parseFloat($("#abmt_"+ind).text()),
				abono: abona
			});
		}
		ind++;
	});

	/*Obtiene faltante*/
	var resta = restante();
	var restad= 0;
	$.each(resta, function(index, value){
		restad = value.restad;
	});

	if(sumabs>totab){
		apprise('El Abono no puede ser mayor al total');
	}else if(vacio=='S'){
		apprise('No pueden existir campos en cero o vacios');
	}else if(fp.length === 0){
		apprise('Debe agregar alguna forma de pago');
	}else if(doc.length === 0){
		apprise('No hay documentos');
	}else if(totad == 0){
		apprise('No hay documentos abonados');
	}else if(restad!=0){
		apprise('El monto de las formas de pago no coincide con el monto de lo abonado');
	}else if(medio=='S'){
		apprise('Debe introducir un numero');
	}else{
		$.ajax({
			url:  "<?php echo site_url('finanzas/sprm/saveremi'); ?>",
			type: "POST",
			dataType: "json",
			data: {'fp': fp, 'doc': doc, 'tasad': tasad},
			success:
			function(data){
				if(data.msj=='A'){
					setTimeout(
						function recargar(){
							window.location.reload();
						},
					500);
				}else{
					apprise(data.msj);
				}
			}
		});
	}
}

function tarjetamedio(fptip){
	var medioe = '';

	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/tarjetamedio'); ?>",
		type: "POST",
		async: false,
		dataType: "json",
		data: {'fptip': fptip},
		success:
		function(data){
			medioe = data.medioe;
		}
	});

	return medioe;
}

function verrelacion(id){
	var id 	= id.toString();
	
	$.ajax({
		url:  "<?php echo site_url('finanzas/sprm/damerelacion'); ?>",
		type: "POST",
		dataType: "json",
		data: {'id': id},
		success:
		function(data){
			if(data.msj=='B'){
				$('#trelacion tr').remove();
			}else{
				$('#trelacion tr').remove();
				event_data	= '';
				event_data += '<tr>';
					event_data += '<td style="vertical-align:top;">';
						event_data += '<table>';
							event_data += '<tr><td colspan="7" class="littletablerowth">Movimiento en Banco</td></tr>';
							$.each(data.bmov, function(ind, value){
								event_data += '<tr>';
									event_data += '<td class="littletablerow">'+value.codbanc+'</td>';
									event_data += '<td class="littletablerow">'+value.moneda+'</td>';
									event_data += '<td class="littletablerow">'+value.banco+'</td>';
									event_data += '<td class="littletablerow">'+value.tipo_op+'</td>';
									event_data += '<td class="littletablerow">'+value.numero+'</td>';
									event_data += '<td class="littletablerow">'+value.fecha+'</td>';
									event_data += '<td class="littletablerow">'+value.monto+'</td>';
								event_data += '</tr>';
							});
						event_data += '</table>';
					event_data += '</td>';
					event_data += '<td style="vertical-align:top;">';
						event_data += '<table>';
							event_data += '<tr><td colspan="6" class="littletablerowth">Relacion Documentos</td></tr>';
							$.each(data.itppro, function(ind, value){
								event_data += '<tr>';
									event_data += '<td class="littletablerow">'+value.numppro+'</td>';
									event_data += '<td class="littletablerow">'+value.tipoppro+'</td>';
									event_data += '<td class="littletablerow">'+value.tipo_doc+'</td>';
									event_data += '<td class="littletablerow">'+value.numero+'</td>';
									event_data += '<td class="littletablerow">'+value.fecha+'</td>';
									event_data += '<td class="littletablerow">'+value.abono+'</td>';
								event_data += '</tr>';
							});
						event_data += '</table>';
					event_data += '</td>';
					event_data += '<td style="vertical-align:top;">';
						event_data += '<table>';
							event_data += '<tr><td colspan="6" class="littletablerowth">Cuentas por Pagar</td></tr>';
							$.each(data.sprm, function(ind, value){
								event_data += '<tr>';
									event_data += '<td class="littletablerow">'+value.tipo_doc+'</td>';
									event_data += '<td class="littletablerow">'+value.numero+'</td>';
									event_data += '<td class="littletablerow">'+value.fecha+'</td>';
									event_data += '<td class="littletablerow">'+value.monto+'</td>';
									event_data += '<td class="littletablerow">'+value.abonos+'</td>';
									event_data += '<td style="text-align:center;cursor:pointer;" href=# onclick="del_ab('+value.id+');" title="Anular Abono"><img src="../../images/delete.png" alt="none" width="12" height="12"></td>';
								event_data += '</tr>';
							});
						event_data += '</table>';
					event_data += '</td>';
				event_data += '</tr>';
				
				$('#trelacion').append(event_data);
			}
		}
	});
}

function del_ab(id){
	var id 	= id.toString();
	
	if(confirm("Seguro desea anular el abono?")){
		$.ajax({
			url:  "<?php echo site_url('finanzas/sprm/anulaab'); ?>",
			type: "POST",
			dataType: "json",
			data: {'id': id},
			success:
			function(data){
				if(data.msj=='A'){
					setTimeout(
						function recargar(){
							window.location.reload();
						},
					500);
				}else{
					apprise(data.msj);
				}
			}
		});
	}
}

function cambiacheck(){
	if($("#chekestado").prop('checked') == true){
		bandera = '2';
		$("#titu").text('Remisiones Abonadas');
	}else{
		bandera = '1';
		$("#titu").text('Remisiones Pendientes');
	}

	recargar();
}
</script>
<table width='100%'>
	<tr>
		<td valign='top' colspan='2'>
			<table width='100%' border='0' cellpadding='0' cellspacing='0'>
				<tr>
					<td colspan='6'>
						<table width='100%' border='0' cellpadding='0' cellspacing='0'>
							<tr>
								<td class="littletablerowth" style='background: #FFA500;text-align:right;font-size:12pt;font-weight:bold;color:#000000;'>REMISION DE PROVEEDORES</td>
								<td class="littletablerowth" style="background: #FFA500;text-align:right;">Ver los no pendientes <input type="checkbox" id="chekestado" onclick="cambiacheck();"></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td>
						<table style='vertical-align:top;width:100%;border: 1px outset #FEB404;'>
							<tr>
								<td colspan="6" style='font-size:9pt; background: #DAA440;text-align:center;font-weight:bold;color: #OOOOOO;'>Tasas</td>
							</tr>
							<tr>
								<td class="littletablerowth">Dolar:</td>
								<td class="littletablerow"><input style="text-align:right;" value="<?php echo $tasad; ?>" type="text" id="tasad" onkeyup="cambiatasa();" onkeypress="return valideKey(event);"></td>
								<td class="littletablerowth">Euros:</td>
								<td class="littletablerow"><input style="text-align:right;" value="<?php echo $tasae; ?>" type="text" id="tasae" onkeyup="cambiatasa();" onkeypress="return valideKey(event);"></td>
								<td class="littletablerowth">Pesos:</td>
								<td class="littletablerow"><input style="text-align:right;" value="<?php echo $tasap; ?>" type="text" id="tasap" onkeyup="cambiatasa();" onkeypress="return valideKey(event);"></td>
							</tr>
						</table>
					</td>
				</tr>
                <tr>
					<td>
						<table style='vertical-align:top;width:100%;border: 1px outset #FEB404;'>
							<tr>
								<td style='font-size:9pt; background: #DAA440;text-align:center;font-weight:bold;color: #OOOOOO;' id='titu'>Remisiones Pendientes</td>
							</tr>
							<tr>
								<td>
									<table style='width:100%;'>
										<tr>
											<td class="littletablerowth">Fecha:</td>
											<td class='littletablerow' ><input type="date" id="ffecha" name="ffecha"></td>
											<td class="littletablerowth">Tipo:</td>
											<td class='littletablerow'>
												<select name="otipo" id="otipo">
													<option value="TD">TODOS</option>
													<option value="FC">FC</option>
  													<option value="NE">NE</option>
  													<option value="AN">AN</option>
												</select>
											</td>
											<td class="littletablerowth">Proveedor:</td>
											<td class='littletablerow' ><input type="text" id="fproveed" name="fproveed" style='width:40px;'></td>
											<td class='littletablerow' id='tproveed' style='width:200px;font-size:6pt;'>&nbsp;</td>
											<td class="littletablerowth">N&uacute;mero:</td>
											<td class='littletablerow' ><input type="text" id="fnumero" name="fnumero" style='width:100px;'></td>
											<td class='button1' onclick='buscaremi();' style='cursor:pointer;text-align:center;' title='Busca remisiones aplicando filtros'>Buscar</td>
											<td class='button1' onclick='recargar();' style='cursor:pointer;text-align:center;' title='Refresca el listado'>Recargar</td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td>
									<table style='border: 0px outset #FEB404;width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 150px;' id='detalles'>
										<tr>
											<td class="littletablerowth" style='width:35px;'  align='center'>Id</td>
											<td class="littletablerowth" style='width:85px;'  align='center'>Codigo</td>
											<td class="littletablerowth" style='width:255px;' align='center'>Nombre</td>
											<td class="littletablerowth" style='width:35px;'  align='center'>Tipo</td>
											<td class="littletablerowth" style='width:90px;'  align='center'>N&uacute;mero</td>
											<td class="littletablerowth" style='width:90px;'  align='center'>Fecha</td>
											<td class="littletablerowth" style='width:90px;'  align='center'>Monto $</td>
                                            <td class="littletablerowth" style='width:90px;'  align='center'>Abonos $</td>
										</tr>
                                        <?php
                                          foreach($items as $row){ ?>
                                              <tr>
											  		<td class='littletablerow' style='text-align:right;cursor:pointer;color:#0000FF;' onclick="rabonar(<?php echo $row['id']; ?>);"><u style="color:#0000FF;"><?php echo $row['id']; ?></u></td>
                                                	<td class='littletablerow' id="prv_<?php echo $row['id']; ?>"><?php echo $row['cod_prv']; ?></td>
                                                  	<td class='littletablerow'><?php echo $row['nombre']; ?></td>
                                                  	<td class='littletablerow' style='text-align:center;'><?php echo $row['tipo_doc']; ?></td>
                                                  	<td class='littletablerow'><?php echo $row['numero']; ?></td>
                                                  	<td class='littletablerow' style='text-align:center;'><?php echo $row['fecha']; ?></td>
                                                  	<td class='littletablerow' style='text-align:right;color:#008000;'><?php echo nformat($row['monto'],2); ?></td>
                                                  	<td class='littletablerow' style='text-align:right;color:#008000;'><?php echo nformat($row['abonos'],2); ?></td>
                                              </tr>  <?php
                                        }
                                         ?>
									</table>
								</td>
							</tr>
                        </table>
                    </tr>
					<tr>
						<td>
							<table style='vertical-align:top;width:100%;border: 1px outset #FEB404;'>
								<tr>
									<td style='font-size:9pt; background: #DAA440;text-align:center;font-weight:bold;color: #OOOOOO;' id='titu2'>Abono de Documentos</td>
								</tr>
								<tr>
									<td align='center'>
										<table style='border: 0px outset #FEB404;width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 190px;' id='abonosdoc'>

										</table>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td>
							<table style='vertical-align:top;width:100%;border: 1px outset #FEB404;'>
								<tr>
									<td style='font-size:9pt; background: #DAA440;text-align:center;font-weight:bold;color: #OOOOOO;'>Relaci&oacute;n</td>
								</tr>
								<tr>
									<td>
										<table style='border: 0px outset #FEB404;width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 60px;' id='trelacion'>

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
<?php }