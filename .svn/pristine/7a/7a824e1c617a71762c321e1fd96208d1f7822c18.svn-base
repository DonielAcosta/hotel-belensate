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
<style type='text/css'>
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
	$('#t3').hide();
	$('#query').prop('disabled', true);
});

/* Buscar por en formas de pago */
function fpbuscapor(){
	var valor = $('#idbusca').val();
	if(valor=='numero'){
		$('#t3').hide();
		$('#t1').show();
		$('#t2').show();
	}else{
		$('#t3').show();
		$('#t1').hide();
		$('#t2').hide();
	}
}

/* Busca documento de la forma de pago */
function fpbuscaboton(){
	var buscapor = $('#idbusca').val();
	var tipo	 = 'X';
	var numero   = '';
	if(buscapor=='numero'){
		tipo   = $('#idtipodoc').val();
		numero = $('#numero').val();
	}else{
		numero = $('#transaccion').val();
	}
	
	$.ajax({
		url: "<?php echo site_url('supervisor/arreglos/fpbusqueda'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo, 'numero': numero, 'buscapor': buscapor},
		success: function(data){
			conteo = data.conteo;
			if(conteo!=0){
				$('#fpresultado tr').remove();
				var event_data = '';
				event_data += '<tr>';
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Nro</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Fecha</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Numero</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Tipo_Doc</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Tipo</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Monto</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Cod_cli</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Transac</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Cambio</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Banco</th>";
				event_data += "<th style='text-align:center;background-color:#EDDA4E;border: 1px outset #000000;height:15px;'>Numero</th>";
				event_data += '</tr>';
				
				$.each(data.result, function(index, value){
					event_data += '<tr>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+index+'</td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.fecha+'</td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.numero+'</td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.tipo_doc+'</td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.tipo+'</td>';
					event_data += "<td style='text-align:right; background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.monto+'</td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.cod_cli+'</td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'>"+value.transac+'</td>';
					event_data += '<td style="background-color:#EEE7B5;"><select onchange="llenaquery();" name="idtarjeta'+index+'" id="idtarjeta'+index+'">';
					event_data += '<option value="XX">XX</option>';
					$.each(data.tarjeta, function(index, value){
						event_data += '<option value="'+value.tipo+'">'+value.tipo+'</option>';
					});
					event_data += '</select></td>';
					event_data += '<td style="background-color:#EEE7B5;"><select onchange="llenaquery();" name="idbanco'+index+'" id="idbanco'+index+'">';
					event_data += '<option value="XX">XX</option>';
					$.each(data.bancos, function(index, value){
						event_data += '<option value="'+value.codbanc+'">'+value.codbanc+'</option>';
					});
					event_data += '</select></td>';
					event_data += "<td style='text-align:center;background-color:#EEE7B5;border: 1px outset #000000;height:10px;'><input onkeypress='llenaquery();' class='input' style='text-align:right;width:80px;font-family:arial;font-size:10pt;' maxlength='10' type='text' name='deposito"+index+"' id='deposito"+index+"'></td>";
					event_data += '</tr>';
				});
				$('#fpresultado').append(event_data);
			}else{
				$('#fpresultado tr').remove();
				var event_data = '';
				event_data += '<tr>';
				event_data += '<td style="font-weight:bold;font-size:16pt;text-align:center;background-color:#2A4C6D;color:#FFFFFF;">Documento NO Encontrado!!!</td>';
				event_data += '</tr>';
				$('#fpresultado').append(event_data);
			}
		}
	});
}

/* Llena el query */
function llenaquery(){
	$('#query').val('');
	var grid    = document.getElementById("fpresultado");
	var index   = '';
	var tarjeta = '';
	var numero  = '';
	var fpago   = '';
	var query   = '';
	var banco   = '';
	var deposito= '';
	var j		= 0;
	for (var i = 0, row; row = grid.rows[i]; i++) {
		index = row.cells[0].innerHTML;
		tarjeta = $('#idtarjeta'+index).val();
		if(tarjeta!='XX' && tarjeta!=undefined){
			j++;
			if(j==1){
				banco  = $('#idbanco'+index).val();
				if(tarjeta!='CH' && tarjeta!='DE' && tarjeta!='NC' && tarjeta!='TD' && tarjeta!='VI' && tarjeta!='MC' && tarjeta!='ZZ'){
					if(banco!='XX'){
						$('#msj').text('La forma de pago seleccionada no amerita banco');
						limpia();
						return false;
					}
				}
				numero = row.cells[2].innerHTML;
				fpago  = row.cells[4].innerHTML;
				deposito= $('#deposito'+index).val();
				if(banco=='XX'){
					query = 'UPDATE sfpa SET tipo="'+tarjeta+'" WHERE numero='+numero+' AND tipo="'+fpago+'"';
				}else{
					query = 'UPDATE sfpa SET tipo="'+tarjeta+'", banco="'+banco+'", num_ref="'+deposito+'" WHERE numero='+numero+' AND tipo="'+fpago+'"';
				}
				$('#query').val(query);				
			}else{
				$('#msj').text('No puede solicitar mas de un cambio de forma de pago a la vez, si desea cambiar otra forma de pago por favor haga una solicitud nueva');
				limpia();
			}
		}
	}
}

/* Coloca en XX los combos */
function limpia(){
	var grid    = document.getElementById("fpresultado");
	var index   = '';
	
	for (var i = 0, row; row = grid.rows[i]; i++) {
		index = row.cells[0].innerHTML;
		$('#idtarjeta'+index).val('XX');
		$('#idbanco'+index).val('XX');
		$('#deposito'+index).val('');
	}
	$('#query').val('');
	$('#comenta').val('');
}

/* Valida antes de guardar la solicitud */
function guardarfp(){
	/* Valida que alguna no este en XX */
	var grid    = document.getElementById("fpresultado");
	var index   = '';
	var indice  = '';
	var tarjeta = '';
	var validab = '';
	var xx	 	= '';
	var comenta = '';
	var query   = '';
	var banco   = '';
	var numdep	= '';
	for (var i = 0, row; row = grid.rows[i]; i++) {
		index = row.cells[0].innerHTML;
		tarjeta = $('#idtarjeta'+index).val();
		if(tarjeta!='XX' && tarjeta!=undefined){
			xx = 'S';
			indice = index;
		}
	}
	if(xx!='S'){
		$('#msj').text('Debe modificar alguna forma de pago para guardar la solicitud');
	}else{
		/* Valida si existe comenatario */
		comenta = $('#comenta').val();
		if(comenta===''){
			$('#msj').text('Debe introducir una observacion');
		}else{
			/* Valida si existe query */
			query = $('#query').val();
			if(query===''){
				$('#msj').text('Ocurrio un problema con el query, solicite soporte');
			}else{
				/* Valida en caso de ser DP si selecciono banco y numero */
				tarjeta = $('#idtarjeta'+indice).val();
				if(tarjeta=='CH' || tarjeta=='DE' || tarjeta=='NC' || tarjeta=='TD' || tarjeta=='VI' || tarjeta=='MC' || tarjeta=='ZZ'){
					validab = 'DP';
				}
				/* Valida en caso de ser deposito si selecciono un banco */
				if(validab=='DP'){
					banco = $('#idbanco'+indice).val();
					if(banco=='XX'){
						$('#msj').text('Debe seleccionar algun banco para guardar la solicitud');
					}else{
						numdep = $('#deposito'+indice).val();
						if(numdep===''){
							$('#msj').text('Debe introducir un numero de deposito para guardar la solicitud');
						}else{
							guardasolicitudfp();
						}
					}
				}else{
					guardasolicitudfp();
				}
				
			}
		}
	}
}

/* Guarda solicitud */
function guardasolicitudfp(){
	var modulo = 'SFPA';
	var grid    = document.getElementById("fpresultado");
	var index   = '';
	var transac = '';
	var comenta = $('#comenta').val();
	var estatus = 'P';
	var tarjeta = '';
	var query   = $('#query').val();
	var numero  = '';
	var tipo    = '';
	var monto   = '';
	var solicita= '';
	var banco   = '';
	var depsito = '';
	
	for (var i = 0, row; row = grid.rows[i]; i++) {
		index = row.cells[0].innerHTML;
		tarjeta = $('#idtarjeta'+index).val();
		if(tarjeta!='XX'){
			transac = row.cells[7].innerHTML;
			numero  = row.cells[2].innerHTML;
			tipo    = row.cells[4].innerHTML;
			monto   = row.cells[5].innerHTML;
			banco   = $('#idbanco'+index).val();
			deposito= $('#deposito'+index).val();
			if(banco=='XX'){
				solicita= 'CAMBIAR FORMA DE PAGO DEL DOCUMENTO: '+numero+' DE TIPO: '+tipo+' DE MONTO: '+monto+' POR TIPO: '+tarjeta+'';
			}else{
				solicita= 'CAMBIAR FORMA DE PAGO DEL DOCUMENTO: '+numero+' DE TIPO: '+tipo+' DE MONTO: '+monto+' POR TIPO: '+tarjeta+' PARA EL BANCO: '+banco+' DEP NUMERO: '+deposito+'';
			}
		}
	}
	$.ajax({
		url: "<?php echo site_url('supervisor/arreglos/guardarfp'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'transac': transac, 'comenta': comenta, 'estatus': estatus, 'query': query, 'modulo': modulo, 'numero': numero, 'solicita': solicita},
		success: function(data){
			result = data.result;
			if(result=='error'){
				$('#msj').text('Ocurrio un problema al guardar, solicite soporte');
			}else{
				location.reload();
			}
		}
	});
}
</script>
<?php } ?>
<?php echo $form->tipo->output;
if ($form->tipo->insertValue == 'XX') { ?>
<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->usuario->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->usuario->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->hora->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->hora->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->modulo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->modulo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->transac->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->transac->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->comenta->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comenta->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->id->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->id->output; ?></td>
	</tr>
</table>
</fieldset>
<?php
}
if ($form->tipo->insertValue == 'FP') {  ?>
<fieldset  style='border: 1px outset #000000; background: #EDDA4E;'>
		<table width='100%' cellspacing='0' cellpadding='0'>
			<tr>
				<td style='font-size:12pt;text-align:center;font-weight:bold;'><font color = '#124271'>SOLICITUD DE ARREGLO EN FORMAS DE PAGO</font></td>
			</tr>
		</table>
</fieldset> 
</p>
<table width='100%' cellspacing='0' cellpadding='0'>
<tr>
	<td style='width:250px;'>
		<fieldset style='border: 1px outset #B45F04;background: #FFEFFF;'>
			<legend class="titulofieldset" style='font-size:16' >Ubica el Movimiento</legend>
			<table width='100%' cellspacing='0' cellpadding='0' style='height:150px;'>
				<tr>
					<td class="littletablerowth">Buscar por:</td>
					<td class="littletablerow"  align='left'>
						<select style ='width:150px;' name="idbusca" id="idbusca" onclick='fpbuscapor();'>
							<option value="numero">Numero</option>
							<option value="transac">Transacion</option>
						</select>
					</td>
				</tr>
				<tr id='t1'>
					<td class="littletablerowth" style='width:80;'>TipoDoc.:</td>
					<td class="littletablerow"  >
						<select name="idtipodoc" id="idtipodoc">
							<option value="factura">Factura</option>
							<option value="devolucion">Devolucion</option>
						</select>
					</td>
				</tr>
				<tr id='t2'>
					<td class="littletablerowth" style='width:80;'>Numero:</td>
					<td class="littletablerowth" style='width:80;'>
						<input onkeyup='fpbuscaboton();' class='input' style='text-align:right;width:80px;font-family:arial;font-size:10pt;' maxlength='10' type='text' id='numero'>
					</td>	
				</tr>
				<tr id='t3'>
					<td class="littletablerowth" style='width:80;'>Transaccion:</td>
					<td class="littletablerowth" style='width:80;'>
						<input onkeyup='fpbuscaboton();' class='input' style='text-align:right;width:80px;font-family:arial;font-size:10pt;' maxlength='10' type='text' id='transaccion'>
					</td>
				</tr>
			</table>
		</fieldset> 
	</td>
	<td>
		<fieldset style='border: 1px outset #B45F04;background: #FFEFFF;'>
			<legend class="titulofieldset" style='font-size:16' >Modificacion Solicitada</legend>
			<table width='100%' cellspacing='0' cellpadding='0' style='height:150px;'>
				<tr>
					<td style='vertical-align:top;'>
						<table id='fpresultado' width='100%' cellspacing='0' cellpadding='0' style='vertical-align:top;border: 1px outset #000000;margin: auto;height:50px;'>
							
						</table>
					</td>
				</tr>
			</table>
		</fieldset> 
	</td>
</tr>
<tr>
	<td style='width:250px;' colspan=2>
		<fieldset style='border: 1px outset #B45F04;background: #FFEFFF;'>
			<legend class="titulofieldset" style='font-size:16' >Observaciones Y Query</legend>
			<table width='100%' cellspacing='0' cellpadding='0' style='height:100px;'>
				<tr>
					<td colspan=5 style='color:#FF0000;'><b id='msj'></b></td>
				</tr>
				<tr>
					<td class="littletablerowth"><?php echo $form->comenta->label; ?></td>
					<td class="littletablerow"><?php echo $form->comenta->output; ?></td>
					<td class="littletablerowth"><?php echo $form->query->label; ?></td>
					<td class="littletablerow"><?php echo $form->query->output; ?></td>
					<td onclick="guardarfp()" class='boton' style='text-align:center;cursor:pointer;border-radius:8px;font-weight:bold;font-size:10pt;height:10px;border: 1px outset #B45F04;background: #2161A0;color:#FFFFFF'><b>Guardar Solicitud</b></td>
				</tr>
			</table>
		</fieldset> 
	</td>
</tr>
</table>
<?php
} ?>
<?php echo $form_end; ?>
