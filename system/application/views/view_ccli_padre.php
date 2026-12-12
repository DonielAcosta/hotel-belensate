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

	$sfpa_campos=$form->template_details('sfpa');
	$sfpa_scampos  ='<tr id="tr_sfpa_<#i#>">';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['tipo']['field'].  '</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['sfpafecha']['field'].  '</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['numref']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['banco']['field']. '</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['itmonto']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" style=\'text-align:center\'><a href=# onclick="del_sfpa(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
	$sfpa_campos=$form->js_escape($sfpa_scampos);

	$sfpade=$sfpach="<option value=''>Ninguno</option>";
	$mSQL="SELECT cod_banc,nomb_banc FROM tban WHERE cod_banc<>'CAJ' ORDER BY nomb_banc ";
	$query = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$sfpach.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
	}
	$mSQL="SELECT codbanc AS cod_banc,CONCAT_WS(' ',codbanc,TRIM(banco),numcuent) AS nomb_banc FROM banc WHERE tbanco <> 'CAJ' ORDER BY codbanc";
	$query = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$sfpade.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
	}

	$vreduiva = $this->datasis->traevalor('REDUIVA');

?>
<script type="text/javascript">
var objivas  =<?php echo $json_ivas;  ?>;
var sfpa_cont=<?php echo $form->max_rel_count['sfpa'];?>;
var tasa_general = 0;
var tasa_reducid = 0;
var tasa_adicion = 0;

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
	$('input[name^="sfpafecha_"]').datepicker({ dateFormat: "dd/mm/yy" });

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
		<?php if($vreduiva=='S'){ ?>
		var reduiva   = Number($('#reduiva').val());
		var rebamonto = roundNumber(base*reduiva/100,2);
		$('#rebamonto').val(rebamonto);
		$('#rebamonto_val').text(nformat(rebamonto,2));
		<?php } ?>
	});

	$('#tasa').keyup(function (){
		var ptasa    = Number($("#ptasa").val())/100;
		var impuesto = Number($('#tasa').val());
		var base     = roundNumber(impuesto*ptasa,2);
		$('#montasa').val(base);

		<?php if($vreduiva=='S'){ ?>
		var reduiva   = Number($('#reduiva').val());
		var rebamonto = roundNumber(base*reduiva/100,2);
		$('#rebamonto').val(rebamonto);
		$('#rebamonto_val').text(nformat(rebamonto,2));
		<?php } ?>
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

	for(var i=0;i < sfpa_cont;i++){
		sfpatipo(i);
	}

	var arr = $('input[id^="itmonto_"]');
	if(arr.length<=0){
		add_sfpa();
	}

});

function chtipodoc(){
	var tipo=$('#tipo_doc').val();

	if(tipo=='NC'){
		$('#aplefectos').show();
		$('#aplpago').hide();
		$('input[name^="ppago_"]').val('');
		$('input[name^="ppago_"]').hide('');
		$('#ppagotit').hide();
		$('#trcodigo').show();
		$('#trvende').hide();
		$('#trsucursal').hide();
		$('#trdepto').hide();
		$('input[name="btn_add_sfpa"]').hide();
		$('#ncadic').show();
		$('img[id^="aboret_"]').hide();
		totaliza();
	}else if(tipo=='AN'){
		$('#aplefectos').hide();
		$('input[name^="abono_"]').val("");
		$('input[name^="ppago_"]').val("");
		totaliza();
		$('#aplpago').show();
		$('#trcodigo').hide();
		$('#trvende').hide();
		$('#trsucursal').show();
		$('#trdepto').show();
		$('input[name="btn_add_sfpa"]').show();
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
		$('input[name="btn_add_sfpa"]').show();
		$('#trsucursal').hide();
		$('#trdepto').hide();
		$('#ncadic').hide();

		$('img[id^="aboret_"]').show();
		totaliza();
	}
	$('#observa1').val('');
}

function totaliza(){
	var stota =0;
	var arr  = $('input[name^="abono_"]');
	var tipo = $('#tipo_doc').val();
	var mascara= "PAGA ";
	var montasa  =0;
	var monredu  =0;
	var monadic  =0;
	var tasa     =0;
	var reducida =0;
	var sobretasa=0;
	var exento   =0;
	var reduiva  =-1;
	var rebamonto=0;

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			i       = parseInt(ind);
			num     = Number(this.value);
			tipo_doc= $('#tipo_doc_'+ind).val();
			numero  = $('#numero_'+ind).val();

			if(!isNaN(num) && num>0){
				if(tipo=='NC'){
					<?php if($vreduiva=='S'){ ?>
					if(reduiva<0){
						reduiva = objivas[i].reduiva;
						$('#reduiva').val(reduiva);
						$('#reduiva_val').text(snformat(reduiva,2));
					}
					if(reduiva-objivas[i].reduiva != 0){
						$('#'+nom).val('');
						return;
					}
					<?php } ?>

					monto    = Number($('#monto_'+ind).val());
					montasa  = montasa  +(num*objivas[i].montasa  /monto);
					monredu  = monredu  +(num*objivas[i].monredu  /monto);
					monadic  = monadic  +(num*objivas[i].monadic  /monto);
					tasa     = tasa     +(num*objivas[i].tasa     /monto);
					reducida = reducida +(num*objivas[i].reducida /monto);
					sobretasa= sobretasa+(num*objivas[i].sobretasa/monto);
					exento   = exento   +(num*objivas[i].exento   /monto);
				}
				stota += num;
				mascara= mascara+tipo_doc+numero+', ';
			}else{
				this.value='';
			}
		}
	});

	if(tipo=='NC'){
		montasa  =roundNumber(montasa  ,2);
		monredu  =roundNumber(monredu  ,2);
		monadic  =roundNumber(monadic  ,2);
		tasa     =roundNumber(tasa     ,2);
		reducida =roundNumber(reducida ,2);
		sobretasa=roundNumber(sobretasa,2);
		exento   =roundNumber(exento   ,2);
		<?php if($vreduiva=='S'){ ?>
		rebamonto=roundNumber(montasa*reduiva/100,2);
		<?php }else{ ?>
		rebamonto=0;
		<?php } ?>
		var actualmontasa  = Number($('#montasa'  ).val());
		var actualmonredu  = Number($('#monredu'  ).val());
		var actualmonadic  = Number($('#monadic'  ).val());
		var actualtasa     = Number($('#tasa'     ).val());
		var actualreducida = Number($('#reducida' ).val());
		var actualsobretasa= Number($('#sobretasa').val());
		var actualexento   = Number($('#exento'   ).val());
		var actualtot      = actualmontasa+actualmonredu+actualmonadic+actualtasa+actualreducida+actualsobretasa+actualexento-rebamonto;
		var calctot        = montasa+monredu+monadic+tasa+reducida+sobretasa+exento;

		if(actualtot!=stota){
			/*var ddiff = roundNumber(calctot-stota,2);
			if(ddiff!=0.0){
				if(montasa>monredu && montasa>monadic && montasa>exento) montasa = roundNumber(montasa-ddiff,2);
				if(exento>montasa  && exento>monadic  && exento>monredu) exento  = roundNumber(exento-ddiff ,2);
				if(monredu>montasa && monredu>monadic && monredu>exento) monredu = roundNumber(monredu-ddiff,2);
				if(monadic>montasa && monadic>monredu && monadic>exento) monadic = roundNumber(monadic-ddiff,2);
			}*/

			$('#montasa'  ).val(montasa  );
			$('#monredu'  ).val(monredu  );
			$('#monadic'  ).val(monadic  );
			$('#tasa'     ).val(tasa     );
			$('#reducida' ).val(reducida );
			$('#sobretasa').val(sobretasa);
			$('#exento'   ).val(exento   );
			<?php if($vreduiva=='S'){ ?>
			$('#rebamonto').val(rebamonto);
			$('#rebamonto_val').text(nformat(rebamonto,2));
			<?php } ?>
		}
	}else{
		$('#montasa'  ).val('');
		$('#monredu'  ).val('');
		$('#monadic'  ).val('');
		$('#tasa'     ).val('');
		$('#reducida' ).val('');
		$('#sobretasa').val('');
		$('#exento'   ).val('');
		<?php if($vreduiva=='S'){ ?>
		$('#rebamonto').val(0);
		$('#rebamonto_val').text(nformat(0,2));
		<?php } ?>
	}

	$('#monto').val(roundNumber(stota,2));
	$('#monto_val').text(nformat(stota,2));

	resto=faltante();
	utmo =$('input[id^="itmonto_"]').first();
	num  =Number(utmo.val());
	if(!isNaN(num)){
		hay = num
	}else{
		hay = 0;
		utmo.val('0');
	}

	utmo.val(roundNumber(hay+resto,2));
	if(stota>0){
		$("#observa1").val(mascara);
	}else{
		$("#observa1").val('');
	}
}

function invasdif(base,iva,ptasa){
	var total = Number($('#monto').val()); if(isNaN(total)) total = 0;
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

	<?php if($vreduiva=='S'){ ?>
	var reduiva  = Number($('#reduiva').val());
	var rebamonto= 0;
	if(base!='montasa' && iva!='tasa'){
		rebamonto= roundNumber(montasa*reduiva/100,2);
		$('#rebamonto').val(rebamonto);
		$('#rebamonto_val').text(nformat(rebamonto,2));
	}
	<?php }else{ ?>
	var rebamonto=0;
	<?php } ?>

	var itota = sobretasa+exento+reducida+tasa+monadic+monredu+montasa-basactual-ivaactual-rebamonto;
	var diff  = roundNumber(total-itota,2);

	var bbase = diff/(1+ptasa);
	var iiva  = bbase*ptasa;

	<?php if($vreduiva=='S'){ ?>
	if(base=='montasa' || iva=='tasa'){
		if(reduiva>0){
			bbase = diff/(1+ptasa-(reduiva/100));
			iiva  = bbase*ptasa;

			rebamonto = roundNumber(bbase*reduiva/100,2);
			$('#rebamonto').val(rebamonto);
			$('#rebamonto_val').text(nformat(rebamonto,2));
		}
	}
	<?php } ?>

	$('#'+base).val(roundNumber(bbase,2));
	if(iva!='E'){
		$('#'+iva).val(roundNumber(iiva,2));
	}
}


function fitmonto(){
	var tipo=$('#tipo_doc').val();

	if(tipo=='AN'){
		var stota = apagar();
		$('#monto').val(roundNumber(stota,2));
		$('#monto_val').text(nformat(stota,2));
	}
}

function add_sfpa(){
	var htm = <?php echo $sfpa_campos; ?>;
	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);
	falta = faltante();
	$("#itmonto_"+can).val(falta);
	$("#sfpafecha_"+can).datepicker({ dateFormat: "dd/mm/yy" });
	sfpa_cont=sfpa_cont+1;
	$('#itmonto_'+can).keyup(function(){
		fitmonto();
	});
	return can;
}

function itsaldo(obj,saldo){
	var pos=obj.name.lastIndexOf('_');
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
					totalizar();
				}
			},
		});
	}

	if(obj.value.length==0){
		obj.value=saldo;
		totaliza();
	}
}

function itppago(obj,ind){
	var monto=0;
	var valor=Number(obj.value);
	var nval=0;

	if(valor==NaN){
		obj.value='0';
	}else if(valor<0){
		monto=Number($('#monto_'+ind).val());
		abono=Number($('#abono_'+ind).val());
		if(abono<=0){ abono=monto; }
		nval=monto*valor*(-1)/100;
		obj.value=roundNumber(nval,2);
		$('#abono_'+ind).val(roundNumber(abono-nval,2));
		totaliza();
	}else if(valor > 0){
		monto=Number($('#monto_'+ind).val());
		$('#abono_'+ind).val(roundNumber(monto-valor,2));
		totaliza();
	}
}

function del_sfpa(id){
	id = id.toString();
	$('#tr_sfpa_'+id).remove();
	totaliza();
	var arr = $('input[id^="itmonto_"]');
	if(arr.length<=0){
		add_sfpa();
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
	var tipo=$('#tipo_doc').val();

	if(tipo=='AN'){
		return 0;
	}

	totalg=Number($("#monto").val());
	if(isNaN(totalg)){
		$("#monto").val('0');
		totalg=0;
	}
	paga  = apagar();
	resto = roundNumber(totalg,2)-roundNumber(paga,2);
	return roundNumber(resto,2);
}

function sfpatipo(id){
	id     = id.toString();
	tipo   = $("#tipo_"+id).val();
	sfpade = <?php echo $form->js_escape($sfpade); ?>;
	sfpach = <?php echo $form->js_escape($sfpach); ?>;
	banco  = $("#banco_"+id).val();
	if(tipo=='DE' || tipo=='NC'){
		$("#banco_"+id).html(sfpade);
	}else{
		$("#banco_"+id).html(sfpach);
	}
	$("#banco_"+id).val(banco);
	return true;
}

function fconsulta(transac){
	window.open('<?php echo site_url('ventas/sfac/dataedit/show'); ?>/'+transac, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}
function aboret(id,valor){
	$('#abono_'+id).val(valor);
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
echo $form->gestion->output;
?>
<table align='center' width="100%">
	<tr>
		<td colspan='4'><?php echo $form->numero->value.$form->cod_cli->output.$form->cajero->output; ?></td>
		<td align=right><?php echo $container_tr;?></td>
	</tr>
	<tr>
<?php
	if($this->datasis->traevalor('CCLI1FECHA','Pide primero la fecha en cobro a cliente (s,N)') == 'S'){ ?>
		<td><?php echo $form->fecdoc->label;    ?></td>
		<td><?php echo $form->fecdoc->output;   ?></td>
<?php } ?>

		<td><?php echo $form->tipo_doc->label;  ?></td>
		<td><?php echo $form->tipo_doc->output; ?></td>
		<td><span id='trcodigo'><?php echo $form->codigo->label;  ?> <?php echo $form->codigo->output;   ?></span></td>
		<td><span id='trvende' ><?php echo $form->vendedor->label;?> <?php echo $form->vendedor->output; ?></span></td>
		<td><span id='trsucursal'><?php echo $form->sucursal->label; ?><?php echo $form->sucursal->output; ?></span></td>
		<td><span id='trdepto'   ><?php echo $form->depto->label;    ?><?php echo $form->depto->output;    ?></span></td>

<?php
	if($this->datasis->traevalor('CCLI1FECHA') != 'S'){ ?>
		<td><?php echo $form->fecdoc->label;    ?></td>
		<td><?php echo $form->fecdoc->output;   ?></td>
<?php } ?>

	</tr>
</table>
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
			<td align="center" class="littletableheaderdet"><b>Fecha</b></td>
			<td align="right"  class="littletableheaderdet"><b>Monto</b></td>
			<td align="center" class="littletableheaderdet"><b>Saldo</b></td>
			<td align="right"  class="littletableheaderdet"><b>Abonar</b></td>
			<td align="right"  class="littletableheaderdet"><b id='ppagotit'>P.Pago</b></td>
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
		$it_ppago    = "ppago_${i}";
		$link = '';
		if($arr_parr[$i]['sfacid']>0){
			$link = "onclick='fconsulta(".$arr_parr[$i]['sfacid'].")' style='cursor: pointer;'";
		}
	?>
	<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
		<td <?php echo $link; ?>><?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		<td align="center"><?php echo $form->$it_fecha->output; ?></td>
		<td align="right" ><?php echo $form->$it_monto->output; ?></td>
		<td align="right" ><?php echo $form->$it_saldo->output; ?></td>
		<td align="right" ><?php
			if($arr_parr[$i]['saldonoret']>0){
				echo image('list-add.png', 'Abonar sin retenci&oacute;n', array('id'=>'aboret_'.$i ,'style'=>'width:12px;cursor:pointer','onClick'=>'aboret('.$i.','.$arr_parr[$i]['saldonoret'].')' )).' ';
			}
			echo $form->$it_abono->output;
		?></td>
		<td align="right" ><?php echo $form->$it_ppago->output; ?></td>
	</tr>
	<?php
		if(strlen($arr_parr[$i]['nromanual'])) $jqadd="$('#numero_${i}_val').text('".addslashes($arr_parr[$i]['nromanual'])."'); $('#numero_${i}_val').css('color','#B43104');";
	} ?>
	</tbody>
</table>

<table width='100%' align='center'>
	<tfoot>
	<tr>
		<td align="right" style='font-size: 1.6em;width:60%'><b><?php echo $form->monto->label; ?></b></td>
		<td align="right" style='font-size: 1.6em;font-weight: bold;'><?php echo $form->monto->output; ?></td>
	</tr>
	</tfoot>
</table>
<?php } ?>

<table style="width:100%;border-collapse:collapse;padding:0px;background: #D7D7D7; "><tr>
<td width='70%'><?php echo $container_br.$container_bl;?></td>
	<td  ><b><?php echo $form->nroex->label; ?></b></td>
	<td ><?php echo $form->nroex->output; ?></td>
</tr></table>
<table width='100%' id='aplpago'>
	<tr id='__ITPL__sfpa'>
		<td class="littletableheaderdet">Tipo<ds/td>
		<td class="littletableheaderdet">Fecha</td>
		<td class="littletableheaderdet">N&uacute;mero</td>
		<td class="littletableheaderdet">Banco</td>
		<td class="littletableheaderdet">Monto</td>
		<?php if($form->_status!='show') {?>
			<td class="littletableheaderdet" style='text-align:center'><a href='#' onclick="add_sfpa()" title='Agregar'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar', 'title' => 'Agregar otra forma de pago', 'border'=>'0')); ?></a></td>
		<?php } ?>
	</tr>
	<?php

	for($i=0; $i < $form->max_rel_count['sfpa']; $i++) {
		$tipo      = "tipo_${i}";
		$sfpafecha = "sfpafecha_${i}";
		$numref    = "numref_${i}";
		$monto     = "itmonto_${i}";
		$banco     = "banco_${i}";
	?>
	<tr id='tr_sfpa_<?php echo $i; ?>'>
		<td class="littletablerow" nowrap><?php echo $form->$tipo->output      ?></td>
		<td class="littletablerow" nowrap><?php echo $form->$sfpafecha->output ?></td>
		<td class="littletablerow">       <?php echo $form->$numref->output    ?></td>
		<td class="littletablerow">       <?php echo $form->$banco->output     ?></td>
		<td class="littletablerow" align="right"><?php echo $form->$monto->output ?></td>
		<?php if($form->_status!='show') {?>
			<td class="littletablerow" style='text-align:center'><a href=# onclick="del_sfpa(<?php echo $i; ?>);return false;"><?php echo img('images/delete.png'); ?></a></td></tr>
		<?php } ?>
	</tr>
	<?php } ?>
	<tr id='__UTPL__sfpa'>
		<td colspan='<?php echo ($form->_status!='show')? 6:5; ?>' class="littletableheaderdet">&nbsp;</td>
	</tr>
</table>

<table width='100%'>
	<tr>
		<td align='center'><b>Concepto:</b><br><?php echo $form->observa1->output.$form->observa2->output; ?></td>
	</tr>
</table>

<p style='text-align:center'>
<table id='ncadic' style='background:#F2E69D;margin-left:auto;margin-right:auto;'>
	<tr>
		<td class="littletableheaderdet">Tasa</td>
		<td class="littletableheaderdet">Base</td>
		<td class="littletableheaderdet">Impuesto</td>
	</tr><tr>
		<td align="right"><?php echo $form->ptasa->output;      ?></td>
		<td align="right"><?php echo $form->montasa->output;    ?></td>
		<td align="right"><?php echo $form->tasa->output;       ?></td>
	</tr><tr>
		<td align="right"><?php echo $form->preducida->output;  ?></td>
		<td align="right"><?php echo $form->monredu->output;    ?></td>
		<td align="right"><?php echo $form->reducida->output;   ?></td>
	</tr><tr>
		<td align="right"><?php echo $form->padicional->output; ?></td>
		<td align="right"><?php echo $form->monadic->output;    ?></td>
		<td align="right"><?php echo $form->sobretasa->output;  ?></td>
	</tr><tr>
		<td align="right">Exento</td>
		<td align="right"><?php echo $form->exento->output;  ?></td>
		<td align="right"></td>
	</tr>
	<?php if($vreduiva=='S'){ ?>
	<tr>
		<td align="right" colspan='2'>Rebaja IVA <?php echo $form->reduiva->output; ?>%</td>
		<td align="right">-<?php echo $form->rebamonto->output;  ?></td>
	</tr>
	<?php } ?>
</table>
</p>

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
