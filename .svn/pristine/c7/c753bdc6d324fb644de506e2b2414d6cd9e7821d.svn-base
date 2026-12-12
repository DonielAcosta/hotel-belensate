<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
ob_start('comprimir_pagina');

$container_bl = join('&nbsp;', $form->_button_container['BL']);
$container_br = join('&nbsp;', $form->_button_container['BR']);
$container_tr = join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

echo $form_begin;
$dbcliente=$this->db->escape($form->cod_cli->value);
$nomcli=$this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbcliente}");

if($form->getstatus()!='show'){

?>
<script type="text/javascript">

$("#servicio").attr("disabled", "disabled");
$("#cambiod").attr("disabled", "disabled");
	
var objivas  =<?php echo $json_ivas;  ?>;
var tasa_general = 0;
var tasa_reducid = 0;
var tasa_adicion = 0;
var mmarcado     = 0;
var mmarcadod    = 0;
var morden       = '';

$(function() {
	$(".inputnum").numeric(".");
	$('input[name^="abono_"]').keyup(function(){
		totaliza();
	});
	$('input[name^="abono_"]').focusout(function(){
		totaliza();
	});
	totaliza();
	$('form').submit(function() {
		var r=confirm("Confirma guardar las transacciones?");
		return r;
	});

	$('input[name^="itmonto_"]').keyup(function(){
		fitmonto();
	});

	$('#fecdoc').datepicker({ dateFormat: "dd/mm/yy" });
	$('#fecprox').datepicker({ dateFormat: "dd/mm/yy" });

	$('#monredu'  ).focus(function (){ invasdif('monredu','reducida' ,Number($("#preducida" ).val())/100); });
	$('#reducida' ).focus(function (){ invasdif('monredu','reducida' ,Number($("#preducida" ).val())/100); });
	$('#monadic'  ).focus(function (){ invasdif('monadic','sobretasa',Number($("#padicional").val())/100); });
	$('#sobretasa').focus(function (){ invasdif('monadic','sobretasa',Number($("#padicional").val())/100); });
	$('#montasa'  ).focus(function (){ invasdif('montasa','tasa'     ,Number($("#ptasa").val())/100); });
	$('#tasa'     ).focus(function (){ invasdif('montasa','tasa'     ,Number($("#ptasa").val())/100); });
	$('#exento'   ).focus(function (){ invasdif('exento' ,'E'        ,0);     });

	$('#montasa').keyup(function (){
		var ptasa = Number($("#ptasa").val())/100;
		var base  = Number($('#montasa').val());
		$('#tasa').val(roundNumber(base*ptasa,2));
	});

	$('#tasa').keyup(function (){
		var ptasa    = Number($("#ptasa").val())/100;
		var impuesto = Number($('#tasa').val());
		var base     = roundNumber(impuesto*ptasa,2);
		$('#montasa').val(base);
	});

	$('#monredu').keyup(function (){
		var ptasa = Number($("#preducida").val())/100;
		var base  = Number($('#monredu').val());
		$('#reducida').val(roundNumber(base*ptasa,2));
	});

	$('#monadic').keyup(function (){
		var ptasa = Number($("#padicional").val())/100;
		var base  = Number($('#monadic').val());
		$('#sobretasa').val(roundNumber(base*ptasa,2));
	});

	$('#reducida').keyup(function (){
		var ptasa    = Number($("#preducida").val())/100;
		var impuesto = Number($('#reducida').val());
		$('#monredu').val(roundNumber(impuesto*ptasa,2));
	});

	$('#sobretasa').keyup(function (){
		var ptasa    = Number($("#padiciona").val())/100;
		var impuesto = Number($('#sobretasa').val());
		$('#monadic').val(roundNumber(impuesto*ptasa,2));
	});

	chtipodoc();

});


function chtipodoc(){
	var tipo=$('#tipo_doc').val();

	if(tipo=='AN'){
		$('#aplefectos').hide();
		$('input[name^="abono_"]').val("");
		$('input[name^="ppago_"]').val("");
		totaliza();
		$('#aplpago').show();
		$('#trcodigo').hide();
		$('#trvende').hide();
		$('#trsucursal').show();
		$('#trdepto').show();
		$('#ncadic').hide();
		$('img[id^="aboret_"]').hide();
		fitmonto();
	}else{
		$('#aplefectos').show();
		$('#aplpago').show();
		$('input[name^="ppago_"]').show('');
		$('#ppagotit').show();
		$('#trcodigo').hide();
		$('#trvende').show();
		$('#trsucursal').hide();
		$('#trdepto').hide();
		$('#ncadic').hide();

		$('img[id^="aboret_"]').show();
		totaliza();
	}
}

function totaliza(){
	var stota     = 0;
	var arr       = $('input[name^="abono_"]');
	var tipo      = 'AB'; 
	var mascara   = "PAGA ";
	var montasa   = 0;
	var monredu   = 0;
	var monadic   = 0;
	var tasa      = 0;
	var reducida  = 0;
	var sobretasa = 0;
	var exento    = 0;
	var reduiva   = -1;
	var rebamonto = 0;
	var servicio  = Number($('#servicio').val());
	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind      = this.name.substring(pos+1);
			i        = parseInt(ind);
			num      = Number(this.value);
			tipo_doc = $('#tipo_doc_'+ind).val();
			numero   = $('#numero_'+ind).val();

			if(!isNaN(num) && num>0){
				stota += num;
				mascara= mascara+tipo_doc+numero+', ';
			}else{
				this.value='';
			}
		}
	});

	$('#monto').val(roundNumber(stota,2));
	$('#monto_val').text(nformat(stota,2));

	//$('#dife').text('Disponible: '+nformat(servicio-stota,2));
	
	resto = faltante();
	utmo  = $('input[id^="itmonto_"]').first();
	num   = Number(utmo.val());
	if(!isNaN(num)){
		hay = num
	}else{
		hay = 0;
		utmo.val('0');
	}
	utmo.val(roundNumber(hay+resto,2));
}

$('#banco').change(function (e){
	$("input[type=checkbox]").prop("checked", false);
		signo = 'Marc:<span style="color:green;">$:'+nformat(0,2)+'</span> IGTF: <span style="color:green;">$:'+nformat(0,2)+'</span> Saldo: <span style="color:green;">$:'+nformat(0,2)+'</span>';
		inicial=0;
		$('#marcado').html(signo);
		$('#servicio').val(inicial);
		$('#cambiod').val(inicial);

	var percepcion = '';
	var moneda = '';
	var codbanco = '';
	var descrip = $('#descrip').val();
	var bancosel= $('#banco').val();
	var banco = '';
		banco = $('#banco option:selected').text().replace(/\d+/g,'');
		codbanco = bancosel;
		$('#descrip').val(banco);
				
})	

$('input[name^="priori_"]').change(function (){
	var bancosel= $('#banco').val();
	var fpago= $('#fpago').val();
	var nombre=fpago.match(/E/gi);
	if(bancosel=='' && !nombre){
		signo = 'Marc:<span style="color:green;">$:'+nformat(0,2)+'</span> IGTF: <span style="color:green;">$:'+nformat(0,2)+'</span> Saldo: <span style="color:green;">$:'+nformat(0,2)+'</span>';
		alert("Por favor seleccione el Banco receptor de la operacion");
		$("input[type=checkbox]").prop("checked", false);
		inicial=0;
		$('#marcado').html(signo);
		$('#servicio').val(inicial);
		$('#cambiod').val(inicial);
		
	}
})	


$('#fpago').change(function (e){
	$("input[type=checkbox]").prop("checked", false);
	signo = 'Marc:<span style="color:green;">$:'+nformat(0,2)+'</span> IGTF: <span style="color:green;">$:'+nformat(0,2)+'</span> Saldo: <span style="color:green;">$:'+nformat(0,2)+'</span>';
	inicial=0;
	$('#marcado').html(signo);
	$('#servicio').val(inicial);
	$('#cambiod').val(inicial);

	var percepcion = '';
	var moneda     = '';
	var codfpago   = '';
	var descrip    = $('#descrip').val();
	var fpagosel   = $('#fpago').val();
	var fpago      = '';
	
	fpago = $('#fpago option:selected').text().replace(/\d+/g,'');
	codfpago = fpagosel;
	$.post("<?php echo site_url('ajax/buscabancofp'); ?>",
		{ codfpago: $('#fpago').val()},
		function(data){
			$("#banco").html(data);
		}
	);
	$.ajax({
		url: "<?php echo site_url('ajax/perigtftarjeta'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'codfpago' : codfpago},
		success: function(data){
			percepcion=data.percepcion;
			moneda=data.moneda;
			nombre=data.nombre;
			$('#percepcion').val(percepcion);
			$('#moneda').val(moneda);
			
			nombre = nombre.match(/EFECTIVO/gi);
			if(nombre){
				$("#banco").prop("disabled", true);
				$("#descrip").prop("disabled", true);
			}else{
				$("#banco").prop("disabled", false);
				$("#descrip").prop("disabled", false);
			}
			if($('#moneda').val()=='VES'){
				var dolares=0;
				$('#cambiod').val(dolares);
				$("#cambiod").prop("disabled", true);
				$("#servicio").prop("disabled", false);
			}else{
				var bolivares=0;
				$('#servicio').val(bolivares);
				$("#cambiod").prop("disabled", false);
				$("#servicio").prop("disabled", true);
			}
		},
	});			
})	

$('#cambiod').keyup(function (){
	var mdolar = Number($('#cambiod').val());
	var cambio = 0;
	var fecdoc = $('#fecdoc').val();
	if ( mdolar >= 0){
		$.post("<?php echo site_url('finanzas/smov/pcclicambio') ?>",{'fecdoc':fecdoc,'mdolar':mdolar}, 
		function(data){
			$('#servicio').val(data);
		});
	}
})


function invasdif(base,iva,ptasa){
	var total = Number($('#monto').val()); 
	if(isNaN(total)) total = 0;
	total = roundNumber(total,2);
	if(isNaN(ptasa)) ptasa = 0;

	var exento    = Number($('#exento').val());    if(isNaN(exento   )) exento   =0;
	var sobretasa = Number($('#sobretasa').val()); if(isNaN(sobretasa)) sobretasa=0;
	var reducida  = Number($('#reducida').val());  if(isNaN(reducida )) reducida =0;
	var tasa      = Number($('#tasa').val());      if(isNaN(tasa     )) tasa     =0;
	var monadic   = Number($('#monadic').val());   if(isNaN(monadic  )) monadic  =0;
	var monredu   = Number($('#monredu').val());   if(isNaN(monredu  )) monredu  =0;
	var montasa   = Number($('#montasa').val());   if(isNaN(montasa  )) montasa  =0;

	var basactual = Number($('#'+base).val());     if(isNaN(basactual)) basactual=0;
	var ivaactual = Number($('#'+iva).val());      if(isNaN(ivaactual)) ivaactual=0;

	var itota = sobretasa+exento+reducida+tasa+monadic+monredu+montasa-basactual-ivaactual-rebamonto;
	var diff  = roundNumber(total-itota,2);

	var bbase = diff/(1+ptasa);
	var iiva  = bbase*ptasa;

	$('#'+base).val(roundNumber(bbase,2));
	if(iva!='E'){
		$('#'+iva).val(roundNumber(iiva,2));
	}
}

function fitmonto(){
	var tipo = $('#tipo_doc').val();
}

function itsaldo(obj,saldo){
	var pos=obj.name.lastIndexOf('_');
	var dife = 0;
	totaliza();
	return;
	if(pos>0){
		var ind  = obj.name.substring(pos+1);
		var femi = $("#fecha_"+ind).val();
		$.ajax({
			url: "<?php echo site_url('ajax/getivas'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'femision': femi},
			success: function(data){
				var atasa_general = Number($("#ptasa").val());
				var atasa_reducid = Number($("#preducida" ).val());
				var atasa_adicion = Number($("#padicional").val());
				tasa_general = data.tasa;
				tasa_reducid = data.redutasa;
				tasa_adicion = data.sobretasa;

				if(atasa_general!=tasa_general || atasa_reducid!=tasa_reducid || atasa_adicion!=tasa_adicion){
					$("#ptasa").val(tasa_general);
					$("#preducida" ).val(tasa_reducid);
					$("#padicional").val(tasa_adicion);
					$("#ptasa_val").text(nformat(tasa_general,2));
					$("#preducida_val" ).text(nformat(tasa_reducid,2));
					$("#padicional_val").text(nformat(tasa_adicion,2));
					totaliza();
				}
			},
		});
	}
	if(obj.value.length==0){
		dife = roundNumber(Number($("#servicio").val())-Number($("#monto").val()),2);
		if ( saldo >= dife ){
			obj.value=dife;
		} else {
			obj.value=saldo;
		}
		totaliza();
	}
}

//Totaliza el monto por pagar
function apagar(){
	var pago=0;
	$.each($('input[id^="itmonto_"]'), function() {
		pago+=roundNumber(Number($(this).val()),2);
	});
	if(isNaN(pago)) return 0; else return pago;
}

//Determina lo que falta por pagar
function faltante(){
	totalg=Number($("#monto").val());
	if(isNaN(totalg)){
		$("#monto").val('0');
		totalg=0;
	}
	paga  = apagar();
	resto = roundNumber(totalg,2)-roundNumber(paga,2);
	return roundNumber(resto,2);
}

function fconsulta(transac){
	window.open('<?php echo site_url('ventas/sfac/dataedit/show'); ?>/'+transac, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}
function aboret(id,valor){
	$('#abono_'+id).val(valor);
}

function subeobs(numero, id){
	var obs=$('#observa1').val();
	var monto  = 0;
	var pagado = 0;
	var saldo  = 0;
	var saldod = 0;
	var igtf   = 0;

	pagadod = Number($('#cambiod').val());
	percepcion = Number($('#percepcion').val());

	if(isNaN(pagadod)){
		pagadod = 0;
	}

	pagado = Number($('#servicio').val());

	if(isNaN(pagado)){
		pagado = 0;
	}

	if (pagadod > 0){
		monto  = Number($('#saldo_'+id).text().split('.').join("").replace(/\,/g,'.'));
	} else {
		monto  = Number($('#saldoa_'+id).text().split('.').join("").replace(/\,/g,'.'));
	}

	montod  = Number($('#saldod_'+id).text().split('.').join("").replace(/\,/g,'.'));


	if (obs==''){ 
		obs = 'PAGA: ';
	}
	obs    = obs.replace(numero+", ","");
	morden = morden.replace(numero+",","");

	if($('#priori_'+id).is(":checked")){ 
		obs      = obs+numero+", ";
		mmarcado = mmarcado+monto;
		morden   = morden+numero+",";
		if (pagadod > 0){
			mmarcadod = mmarcadod+montod;
		}
	} else {
		mmarcado = 0;
		if (pagadod > 0){
			mmarcadod = mmarcadod-montod;
		}
	}

	saldo = pagado - mmarcado;
	igtf  = pagadod-(pagadod/((percepcion/100)+1));

	
	if (pagadod > 0){
		saldod = pagadod - mmarcadod - igtf;
		signo = 'Marc:<span style="color:green;">$:'+nformat(mmarcadod,2)+'</span> IGTF: <span style="color:green;">$:'+nformat(igtf,2)+'</span> Saldo: <span style="color:green;">$:'+nformat(saldod,2)+'</span>';
	}else{
		signo = 'Marcado: '+nformat(mmarcado)+' Saldo: '+nformat(saldo);
	}
	
	$('#observa1').val(obs);
	$('#marcado').html(signo);
	$('#morden').val(morden);
}

</script>
<?php
}

echo $title;

$pmarcat=$jqadd='';
$fdesde = $this->input->post('desde');
$fhasta = $this->input->post('hasta');
if(!empty($fdesde) && !empty($fhasta)){
	echo "<input type='hidden' name='desde' value='${fdesde}'>";
	echo "<input type='hidden' name='hasta' value='${fhasta}'>";
}
?>

<input type='hidden' id='morden' name='morden' value=''>
<input type='hidden' id='percepcion' name='percepcion' value=''>
<input type='hidden' id='moneda' name='moneda' value=''>

<table align='center' width="100%">
	<tr>
		<td colspan='5'><?php echo $form->numero->value.$form->cod_cli->output.$form->cajero->output; ?></td>
		<td align=right><?php echo $container_tr;?></td>
	</tr>
	<tr>
		<td><?php echo $form->tipo_doc->label;  ?></td>
		<td><?php echo $form->tipo_doc->output; ?></td>

		<td><?php echo $form->fecdoc->label;    ?></td>
		<td><?php echo $form->fecdoc->output;   ?></td>
	<td><?php echo $form->fpago->label;    ?></td>
	<td colspan='2'><?php echo $form->fpago->output;   ?></td>
	</tr>
	<tr>

	<td></td>
	<td></td>
	<td></td>
	<td></td>
	<td><?php echo $form->banco->label;    ?></td>
	<td colspan='2'><?php echo $form->banco->output;   ?></td>

	</tr><tr>
		<td colspan='4' rowspan='4'>
			<table style='width:100%;border-collapse:collapse;padding:0px;'>
				<tr>
					<td align='center'><b>Comentario o acuerdo hablado</b><br><?php echo $form->observa1->output; ?></td>
				</tr></tr>
					<td align='left'><div id='marcado' style='font-weight:bold;font-size:10pt;'>0.00</div></td>
				</tr>
			</table>
		</td>
		<td><?php echo $form->descrip->label;    ?></td>
		<td colspan='2'><?php echo $form->descrip->output;   ?></td>
	</tr><tr>
		<td><?php echo $form->servicio->label;   ?></td>
		<td><?php echo $form->servicio->output;  ?></td>
		<td>$:<?php echo $form->cambiod->output; ?></td>
	</tr><tr>
		<td><?php echo $form->num_op->label;     ?></td>
		<td><?php echo $form->num_op->output;    ?></td>
		<td><?php echo $form->pedido->label;     ?>
		<?php echo $form->pedido->output;    ?></td>
	</tr>



</table>
<table align='center' style='width:100%;border-collapse:collapse;padding:0px;background:#BFBFBF;'>
	<tr>
		<td><?php echo $form->fecprox->label;    ?></td>
		<td><?php echo $form->fecprox->output;   ?></td>
		<td><?php echo $form->horaprox->label;    ?></td>
		<td><?php echo $form->horaprox->output;   ?></td>
		<td><?php echo $form->recorda->label;  ?></td>
		<td><?php echo $form->recorda->output; ?></td>
	</tr>
</table>


<?php //echo $form->tipo_doc->output; ?>
<?php if($cana>0){ ?>
<table width='100%' align='center' id='aplefectos'>
	<col>
	<col class="colbg1">
	<col class="colbg1">
	<col class="colbg1">
	<col class="colbg2">
	<thead>
		<tr>
			<td class="littletableheaderdet"><b>Documento</b></td>
			<td align="center" class="littletableheaderdet"><b>Prio</b></td>
			<td align="center" class="littletableheaderdet"><b>Vence</b></td>
			<td align="center" class="littletableheaderdet"><b>Monto</b></td>
			<td align="center" class="littletableheaderdet"><b>I.V.A.</b></td>
			<td align="center" class="littletableheaderdet"><b>Saldo</b></td>
			<td align="center" class="littletableheaderdet" style='background-color: teal'><b>Total a pagar</b></td>
			
			
			<td align="center" class="littletableheaderdet" style='background-color: teal'><b>Monto $</b></td>
			

			<td align="center" class="littletableheaderdet" style='background-color: teal'><b>Saldo $</b></td>
			<td align="center" class="littletableheaderdet"><b>Preabono</b></td>
		</tr>
	</thead>
	<tbody>
	<?php
	for($i=0;$i<$cana;$i++) {
		$it_tipo_doc = "tipo_doc_${i}";
		$it_numero   = "numero_${i}";
		$it_fecha    = "fecha_${i}";
		$it_monto    = "monto_${i}";
		$it_abono    = "abono_${i}";
		$it_saldo    = "saldo_${i}";
		$it_impuesto = "impuesto_${i}";
		$it_montod   = "montod_${i}";
		$it_saldod   = "saldod_${i}";
		$it_saldoa   = "saldoa_${i}";
		$it_preabono = "preabono_${i}";
		$it_priori   = "priori_${i}";
		$link = '';
		if($arr_parr[$i]['sfacid']>0){
			$link = "onclick='fconsulta(".$arr_parr[$i]['sfacid'].")' style='cursor: pointer;'";
		}
	?>
	<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
		<td <?php echo $link; ?>><?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		<td align="center"><?php echo $form->$it_priori->output;   ?></td>
		<td align="center"><?php echo $form->$it_fecha->output;   ?></td>
		<td align="right" ><?php echo $form->$it_monto->output;   ?></td>
		<td align="right" ><?php echo $form->$it_impuesto->output;?></td>
		<td align="right" ><?php echo $form->$it_saldo->output;   ?></td>
		<td align="right" ><?php echo $form->$it_saldoa->output;  ?></td>
		<!--td align="right" ><?php
			if($arr_parr[$i]['saldonoret']>0){
				echo image('list-add.png', 'Abonar sin retenci&oacute;n', array('id'=>'aboret_'.$i ,'style'=>'width:12px;cursor:pointer','onClick'=>'aboret('.$i.','.$arr_parr[$i]['saldonoret'].')' )).' ';
			}
			echo $form->$it_abono->output;
		?>
		</td-->
		<td align="right" ><?php echo $form->$it_montod->output; ?></td>
		<td align="right" ><?php echo $form->$it_saldod->output; ?></td>
		<td align="right" ><?php echo $form->$it_preabono->output; ?></td>
	</tr>
	<?php
		if(strlen($arr_parr[$i]['nromanual'])) $jqadd="$('#numero_${i}_val').text('".addslashes($arr_parr[$i]['nromanual'])."'); $('#numero_${i}_val').css('color','#B43104');";
	} ?>
	</tbody>
</table>

<!--table width='100%' align='center'>
	<tfoot>
	<tr>
		<td align="right" style='font-size: 1.6em;width:60%'><b><?php echo $form->monto->label; ?></b></td>
		<td align="right" style='font-size: 1.6em;font-weight: bold;'><?php echo $form->monto->output; ?></td>
	</tr>
	</tfoot>
</table-->
<?php } ?>

<table style="width:100%;border-collapse:collapse;padding:0px;background: #D7D7D7;font-size:12px; ">
	<tr>
		<td align='left'>Saldo       <b><?php echo $form->tsaldob->output;?></b></td>
		<td align='left'>Actualizado <b><?php echo $form->tsaldoa->output;?></b></td>
		<td align='left'>Saldo $     <b><?php echo $form->tsaldod->output;?></b></td>
		<td align='right'>&nbsp;<div id='dife'></div><?php echo $container_br;?></td>
	</tr>
</table>


<p style='text-align:center'></p>

<script type="text/javascript">
$(function(){
	<?php echo $jqadd; ?>
});
</script>
<?php echo $form_end; ?>

<?php endif; ?>
<?php
ob_end_flush();

// Función para eliminar todos los espacios en blanco
function comprimir_pagina($buffer) {
    $busca = array('/\>[^\S ]+/s','/[^\S ]+\</s','/(\s)+/s');
    $reemplaza = array('>','<','\\1');
    return preg_replace($busca, $reemplaza, $buffer);
}
