<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
$(function(){
	$('#tags').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscascli'); ?>",
				type: "POST",
				dataType: "json",
				data: {'q':req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#nombre').val('');
							$('#nombre_val').text('');

							$('#rifci').val('');
							$('#rifci_val').text('');
							$('#sclitipo').val('1');

							$('#dir_cli').val('');
							$('#dir_cli_val').text('');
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
			$('#tags').attr("readonly", "readonly");
			$('#nombre_val').text(ui.item.nombre);
		}
	});
});

function buscadoc(){
	var fdesde 	= $("#dfecha").val();
	var fhasta 	= $("#hfecha").val();
	var vende	= $("#ven").val();
	var cliente = $("#tags").val();
	var cuentab = 0;
	var idsmov	= 0;
	var idbanc	= 0;
	var sumamont= 0;
	var sumimpue= 0;
	var sumsaldo= 0;
	
	if(fdesde==="" && fhasta==="" && vende=="ninguno" && cliente===""){
		alert("Debe seleccionar algun filtro");
	}else{
		$.ajax({
			url:  "<?php echo site_url('finanzas/smovizq/buscadocu'); ?>",
			type: "POST",
			dataType: "json",
			data: {"fdesde":fdesde, "fhasta":fhasta, "vende":vende, "cliente":cliente},
			success:
				function(data){
					items  = data.result2;
					items2 = data.result;
					bancos = data.bancos;
					
					$('#tabladetalles tr').remove();
					var event_data = '';
					
					event_data += '<tr>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Cliente</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Documento</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Fecha</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Dias</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Monto</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Impuesto</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Saldo</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Abonar</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Dcto IVA</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">% Desc.</td>';
					event_data += '<td style="font-size:7pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">Neto a Cobrar</td>';
					
					$.each(bancos, function(indexb, valueb){
						cuentab++
						str		 	= valueb.para;
						var para 	= $.trim(str);
						event_data += '<td style="font-size:6pt;text-align:center;background-color:#F0EBEB;border: 0px outset #000000;border-style: solid;">'+para+'</td>';
					});
					
					event_data += '</tr>';
						
					$.each(items, function(index, value){
						var cliente = value.cod_cli;
						cuentab = cuentab+11;
						event_data += '<tr><td colspan="'+cuentab+'" style="background-color:#E1E8F0;font-size:7pt;">Cliente: ('+cliente+') - '+value.nombre+'</td></tr>';
						
						$.each(items2, function(index2, value2){
							if(cliente==value2.cod_cli){
								var mont = parseFloat(value2.montod);
								var abon = parseFloat(value2.abonosd);
								var saldo= parseFloat(mont-abon);
								var impu = parseFloat(value2.impuestod);
								
								sumamont=sumamont+mont;
								sumimpue=sumimpue+impu;
								sumsaldo=sumsaldo+saldo;
								
								event_data += '<tr>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;" id="codcli_'+idsmov+'">'+value2.cod_cli+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;" id="numero_'+idsmov+'">'+value2.numero+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;" id="fecha_'+idsmov+'">'+value2.fecha+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;" id="dias_'+idsmov+'">'+value2.dias+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:right;border: 0px outset #000000;border-style: solid;"  id="montod_'+idsmov+'">'+value2.montod+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:right;border: 0px outset #000000;border-style: solid;"  id="impuestod_'+idsmov+'">'+value2.impuestod+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:right;border: 0px outset #000000;border-style: solid;"  id="saldo_'+idsmov+'">'+roundNumber(saldo, 2)+'</td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;"><input value="0" onkeyup="keyabonos('+idsmov+');" onclick="abonane('+idsmov+');" id="abonar_'+idsmov+'" name="abonar_'+idsmov+'" style="text-align:right;border:none;width: 100px; height:100%; padding: 2px 5px;" type="text"></td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;"><input value="0" onkeyup="keydesiva('+idsmov+');" onclick="desciva('+idsmov+');" id="descen_'+idsmov+'" style="text-align:right;border:none;width: 100px; height:100%; padding: 2px 5px;" type="text"></td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;"><input value="0" onkeyup="keypdescu('+idsmov+');" onclick="pdescue('+idsmov+');" id="pdescu_'+idsmov+'" style="text-align:right;border:none;width: 100px; height:100%; padding: 2px 5px;" type="text"></td>';
								event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;"><input value="0" readonly name="netocb_'+idsmov+'" id="netocb_'+idsmov+'" style="text-align:right;border:none;width: 100px; height:100%; padding: 2px 5px;" type="text"></td>';
								
								var canabancos = 0;
								$.each(bancos, function(indexb, valueb){
									canabancos++;
								});
								
								var canaids = 0;
								$.each(items2, function(index2, value2){
									canaids++;
								});
								
								$.each(bancos, function(indexb, valueb){
									var idb = valueb.id;
									var idbanco = idb.concat('-', idbanc);
									
									event_data += '<td style="background-color:#F0EBEB;font-size:7pt;text-align:center;border: 0px outset #000000;border-style: solid;"><input value="0" onkeyup="return keybancos(\'' + idbanc + '\',\'' + canaids + '\',\'' + canabancos + '\',\'' + idbanco + '\',\'' + valueb.id + '\',\'' + value2.cod_cli + '\')" id="idbanc_'+idbanco+'" name="idbanc_'+idbanco+'" style="text-align:right;border:none;width: 100px; height:100%; padding: 2px 5px;" type="text"></td>';
								});
								
								event_data += '</tr>';
								idbanc++;
								idsmov++;
							}
						});
						
						event_data += '<tr>';
						event_data += '<td></td>';
						event_data += '<td></td>';
						event_data += '<td></td>';
						event_data += '<td>Totales:</td>';
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;" id="tmontod_'+value.cod_cli+'">'+nformat(value.montod, 2)+'</td>';
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;">'+nformat(value.impuestod, 2)+'</td>';
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;">'+nformat(value.saldo, 2)+'</td>';
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;" id="tabona_'+value.cod_cli+'"></td>';
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;"></td>';						
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;"></td>';
						event_data += '<td style="background-color:#FFFFFF;font-size:7pt;text-align:right;" id="tneto_'+value.cod_cli+'"></td>';
						
						
						$.each(bancos, function(indexb, valueb){
							event_data += '<td align="right" style="background-color:#FFFFFF;font-size:7pt;text-align:right;" id="subtban_'+value.cod_cli+'-'+valueb.id+'">0</td>';
						});
						
						event_data += '</tr>';
						
						
					});
					
					event_data += '<tr>';
					event_data += '<td align="right" colspan="4" style="background-color:#E1E8F0;">Totales Generales:</td>';
					event_data += '<td align="right" style="background-color:#E1E8F0;">'+nformat(sumamont,2)+'</td>';
					event_data += '<td align="right" style="background-color:#E1E8F0;">'+nformat(sumimpue,2)+'</td>';
					event_data += '<td align="right" style="background-color:#E1E8F0;">'+nformat(sumsaldo,2)+'</td>';
					event_data += '<td align="right" style="background-color:#E1E8F0;" id="tabonos">0</td>';
					event_data += '<td align="right" style="background-color:#E1E8F0;" id="tdescue">0</td>';
					event_data += '<td style="background-color:#E1E8F0;"></td>';
					event_data += '<td align="right" style="background-color:#E1E8F0;" id="tnetos">0</td>';
					
					$.each(bancos, function(indexb, valueb){
						event_data += '<td align="right" style="background-color:#E1E8F0;" id="tban_'+valueb.id+'">0</td>';
					});
					
					event_data += '</tr>';
					
					$('#tabladetalles').append(event_data);
				}
		});
	}
}

function keybancos(ind,canaids,canabancos,idbanco,idbanc,cliente){
	var id 		= ind.toString();
	var idbanc	= idbanc.toString();
	var monto	= $("#idbanc_"+idbanco).val();
	var cli		= $("#codcli_"+id).text();
	var suma	= 0;
	var cana	= parseFloat(canabancos*canaids);
	var sumsub	= 0;
	var digitos = idbanco.search('-');
	var banca 	= (idbanco.substring(0, digitos));
	var arr		= $('input[id^="idbanc_"]');
	
	$.each(arr, function() {
		abono=Number(this.value);
		pos=this.name.lastIndexOf('_');
		a=$(this).attr("id");
		var digitos2 = a.search('-');
		var banca2 	 = (a.substring(7, digitos2));

		if(cli == $("#codcli_"+id).text() && banca2==idbanc){
			suma = suma+abono;
		}
		
		if(cli == $("#codcli_"+id).text() && banca2==idbanc){
			sumsub = sumsub+abono;
		}
		
		
	});
	
	/*$("#subtban_"+cli+"-"+idbanc).text(nformat(sumsub,2));*/
	$("#tban_"+banca).text(nformat(suma,2));
}

function netocobrar(ind,cod_cli=""){
	var id 		= ind.toString();
	var abonar	= Number($("#abonar_"+id).val());
	var desciva = Number($("#descen_"+id).val());
	var resta	= parseFloat(roundNumber(abonar-desciva,4));
	var abonado = Number($("#abonar_"+id).val());
	var suma	= 0;
	var arr		= $('input[id^="netocb_"]');
	
	$("#netocb_"+id).val(resta);
	
	if(abonado>0){		
		$.each(arr, function() {
			abono=Number(this.value);
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				i 	= Number(this.name.substring(pos+1));
				cli = $("#codcli_"+i).text();
				
				if(cli==cod_cli){
					suma=suma+abono;
				}
			}
		});
		
		$("#tneto_"+cod_cli).text(suma);
	}
}

function keypdescu(ind){
	var id 		= ind.toString();
	var pdescue = Number($("#pdescu_"+id).val());
	var abonar	= Number($("#abonar_"+id).val());
	var impuesto= Number($("#impuestod_"+id).text());
	var cod_cli	= $("#codcli_"+id).text();
	var decuento= 0;
	
	if(abonar==0){
		alert("Debe introducir el monto a abonar");
		$("#descen_"+id).val(0);
		$("#pdescu_"+id).val(0);
	}else if(pdescue>100){
		alert("No puede aplicar un descuento mayor al 100%");
		$("#descen_"+id).val(0);
		$("#pdescu_"+id).val(0);
	}else{
		decuento = Number((impuesto*pdescue)/100);
		
		$("#descen_"+id).val(roundNumber(decuento,4));
	}
	
	netocobrar(id,cod_cli);
	totalizar();
}

function pdescue(ind){
	var id = ind.toString();
	var des= Number($("#pdescu_"+id).val());
	
	if(des>0){
		$("#pdescu_"+id).select();
	}else{
		$("#pdescu_"+id).val(0);
		$("#pdescu_"+id).select();
	}
}

function keydesiva(ind){
	var id 		= ind.toString();
	var desciva = Number($("#descen_"+id).val());
	var abonar	= Number($("#abonar_"+id).val());
	var impuesto= Number($("#impuestod_"+id).text());
	var cod_cli	= $("#codcli_"+id).text();
	var porcent = 0;
	
	if(abonar==0){
		alert("Debe introducir el monto a abonar");
		$("#descen_"+id).val(0);
		$("#pdescu_"+id).val(0);
	}else if(desciva>impuesto){
		alert("No puede aplicar un descuento mayor al monto del impuesto");
		$("#descen_"+id).val(0);
		$("#pdescu_"+id).val(0);
	}else{
		porcent = Number((desciva/impuesto)*100);
		$("#pdescu_"+id).val(roundNumber(porcent,2));
	}
	
	netocobrar(id,cod_cli);
	totalizar();
}

function desciva(ind){
	var id = ind.toString();
	var des= Number($("#descen_"+id).val());
	
	if(des>0){
		$("#descen_"+id).select();
	}else{
		$("#descen_"+id).val(0);
		$("#descen_"+id).select();
	}
}

function keyabonos(ind){
	var id 		= ind.toString();
	var cod_cli	= $("#codcli_"+id).text();
	var suma	= 0;
	var saldo	= parseFloat($("#saldo_"+id).text());
	var monto	= Number($("#abonar_"+id).val());
	var arr		= $('input[id^="abonar_"]');
	
	if(monto<=saldo){
		$("#descen_"+id).val(0);
		$("#pdescu_"+id).val(0);
	
		$.each(arr, function() {
			abono=Number(this.value);
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				i 	= Number(this.name.substring(pos+1));
				cli = $("#codcli_"+i).text();
	
				if(cli==cod_cli){
					suma=suma+abono;
				}
			}
		});
		
		$("#tabona_"+cod_cli).text(roundNumber(suma,4));
		
	}else{
		alert("No puede ser mayor el abono que el saldo");
		$("#abonar_"+id).val(0);
		
		$("#descen_"+id).val(0);
		$("#pdescu_"+id).val(0);
	
		$.each(arr, function() {
			abono=Number(this.value);
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				i 	= Number(this.name.substring(pos+1));
				cli = $("#codcli_"+i).text();
	
				if(cli==cod_cli){
					suma=suma+abono;
				}
			}
		});
		
		$("#tabona_"+cod_cli).text(roundNumber(suma,4));
	}
	
	netocobrar(id,cod_cli);
	totalizar();
}

function totalizar(){
	var arr			= $('input[id^="abonar_"]');
	var sumabonos	= 0;
	var sumadescu	= 0;
	var sumanetos	= 0
	
	$.each(arr, function() {
		var abono=Number(this.value);
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			i 	= Number(this.name.substring(pos+1));
			sumabonos=sumabonos+abono;
			sumadescu=sumadescu+Number($("#descen_"+i).val());
			sumanetos=sumanetos+Number($("#netocb_"+i).val());
		}
	});
	
	$("#tabonos").text(nformat(sumabonos,4));
	$("#tdescue").text(nformat(sumadescu,4));
	$("#tnetos").text(nformat(sumanetos,4));
}

function abonane(ind){
	var id 		= ind.toString();
	var saldo	= parseFloat($("#saldo_"+id).text());
	var cod_cli	= $("#codcli_"+id).text();
	var arr		= $('input[id^="abonar_"]');
	var suma	= 0;
	var abonado = Number($("#abonar_"+id).val());
	
	if(abonado==0){
		$("#abonar_"+id).val(saldo);
		
		$.each(arr, function() {
			abono=Number(this.value);
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				i 	= Number(this.name.substring(pos+1));
				cli = $("#codcli_"+i).text();
				
				if(cli==cod_cli){
					suma=suma+abono;
				}
			}
		});
		
		$("#tabona_"+cod_cli).text(suma);
		
		netocobrar(id,cod_cli);
		totalizar();
	}
	
	$("#abonar_"+id).select();
}
</script>
<?php } ?>

<fieldset  style='border: 0px outset #000000;background: #FFFFFF;'>
<table width='100%;'>
	<tr>
		<td style='width:100%;border: 0px outset #000000;border-style: solid;'>
			<table style='width:100%;border: 0px outset #000000;border-style: solid;'>
				<tr>
					<td><img src="../../images/Contador.png" alt="none" width="100" height="60"></td>
					<td>
						<table style='width:100%;'>
							<tr>
								<td style='background-color:#E1E8F0;text-align:center;font-size:7pt;font-weight:bold;color:#000000;'>COBRO MASIVO DE DOCUMENTOS</td>
							</tr>
							<tr>
								<tr>
									<table width='100%;' style='background-color:#F0EBEB;'>
										<tr>
											<td>Desde:</td>
											<td align='left'><input maxlength="10" size="10" style = 'border:none;color:#000000;font-size:7pt;' type="date" name = 'dfecha' id='dfecha'></td>
											<td>Hasta:</td>
											<td align='left'><input maxlength="10" size="10" style = 'border:none;color:#000000;font-size:7pt;' type="date" name = 'hfecha' id='hfecha'></td>
											<td>Vendedor:</td>
											<td>
												<select name="ven" id="ven">
													<option value="ninguno" select>Ninguno</option>
													<?php
													foreach($vends->result() as $row){ ?>
														<option value="<?php echo $row->vendedor; ?>"><?php echo $row->nombre; ?></option> <?php
													}
													?>
												</select>
											</td>
										</tr>
										<tr>
											<td>Cliente:</td>
											<td><input style='border:none;' maxlength="20" size="10" type = 'text' name="tags" id="tags"></td>
											<td id='nombre_val' colspan='3'></td>
											<td><button type="button" onclick='buscadoc();'>Buscar</button></td>
										</tr>
									</table>
								</tr>
							</tr>
						</table>
					</td>
				</tr>
				
			</table>
		</td>
	<tr>
	<tr>
		<td style='width:100%;border: 1px outset #000000;border-style: solid;'>
			<table style='width:100%;border: 0px outset #000000;border-style: solid;'>
				<tr>
					<td style='background-color:#E1E8F0;text-align:center;font-size:7pt;font-weight:bold;color:#000000;'>DETALLES DE DOCUMENTOS</td>
				</tr>
				<tr>
					<td>
						<table cellspacing='2' cellpadding='2' id='tabladetalles' style='background-color:#FFFFFF;width:750px;vertical-align:top; overflow-y: auto;overflow-x: auto;hidden;display: grid;height:300px'>
							
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
