<?php
//**********************************************************************
//Variable para campos en dolares
$sfacdolar = $this->datasis->traevalor('SFACDOLARIZADA','(S/N)Muestra modulo de facturacion con campos dolarizados','SFAC');
$asumeigtf = $this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N','HRES');

$descuen   = $totalg*((100-$descuento)/100);
$decimales = 2;

$tasa   = $this->datasis->tasafechaeu();
$tasae  = $this->datasis->tasafecha('','','EUR');
$tasap  = $this->datasis->tasafecha('','','COP');
$percep = $this->datasis->dameval('SELECT percepcion FROM tarjeta WHERE percepcion>0 LIMIT 1');

//
//**********************************************************************
function js_escape($val){
	$val = str_replace("\r",'',$val);
	$val = str_replace("\n",'',$val);
	$val = preg_replace('/\s\s+/', ' ',$val);
	$val = addslashes($val);
	$val = str_replace('<','\<',$val);
	$val = str_replace('>','\>',$val);
	$val = str_replace(';','\;',$val);
	$val = '\''.$val.'\'';
	return $val;
}

$sfpa_scampos  ='<tr id="tr_sfpa_<#i#>">';
$sfpa_scampos .='<td class="littletablerow" align="left"  >'.$ftipo.  '</td>';
$sfpa_scampos .='<td class="littletablerow" align="center">'.$fmoneda. '</td>';
$sfpa_scampos .='<td class="littletablerow" align="center">'.$frequerido. '</td>';
$sfpa_scampos .='<td class="littletablerow" align="right" >'.$fmontod. '</td>';
$sfpa_scampos .='<td class="littletablerow" align="right" >'.$fmonto. '</td>';
$sfpa_scampos .='<td class="littletablerow" align="center">'.$figtf.'</td>';
$sfpa_scampos .='<td class="littletablerow" align="left"  >'.$fnumref.'</td>';
$sfpa_scampos .='<td class="littletablerow" align="left"  >'.$fbanco. '</td>';

$sfpa_scampos .='<td class="littletablerow" align="center"><a href=# onclick="del_sfpa(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$sfpa_scampos .=$fpercep;

$sfpa_scampos = js_escape($sfpa_scampos);

$referen='M';
$titu = 'Cobro de';
if($tipo_doc=='F'){
	$titu .= ' factura';
	$leye  = 'Total';
	$igtf = 'Pigtf';
}else{
	$titu .= ' devoluci&oacute;n';
	$leye  = 'devolver';
}
$titu .= ' pendiente';

$sfpade = $sfpach="<option value=''>Ninguno</option>";
$mSQL   ='SELECT cod_banc,nomb_banc FROM tban WHERE cod_banc<>"CAJ"';
$query  = $this->db->query($mSQL);
foreach ($query->result() as $row){
	$sfpach.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
}
$mSQL="SELECT codbanc AS cod_banc,CONCAT_WS(' ',TRIM(banco),numcuent) AS nomb_banc FROM banc WHERE tbanco <> 'CAJ' ORDER BY nomb_banc";
$query = $this->db->query($mSQL);
foreach ($query->result() as $row){
	$sfpade.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
}

$dbcliente = $this->db->escape($cod_cli);
$sql="SELECT SUM(monto*IF(tipo_doc IN ('FC','GI','ND'),1,-1)) AS saldo FROM smov WHERE cod_cli=${dbcliente}";
$fsaldo = $this->datasis->dameval($sql);
$fsaldo = floatval($fsaldo);

$cajero  = $this->secu->getcajero();
$bancaj  = empty($cajero);

$vreduiva = $this->datasis->traevalor('REDUIVA');
$_ivas   = $this->datasis->ivaplica();
?>
<script language="javascript" type="text/javascript">
var sfpa_cont   = 0;
var montasa     = <?php echo $montasa; ?>;
var totals      = <?php echo $totals; ?>;
var totalgg     = <?php echo $totalg; ?>;
var impuesto    = <?php echo $totalg-$totals; ?>;
var ptasa       = <?php echo $_ivas['tasa']; ?>;

var decimales  = <?php echo $decimales; ?>;
var tasadolar  = <?php echo $tasa; ?>;
var tasaeuro   = <?php echo $tasae; ?>;
var tasapeso   = <?php echo $tasap; ?>;

var ivamanualsel= false;

var negativo = 'S';
var positivo = 'S';

$(function(){
	$('#tableresta').hide();
	add_sfpa();
	chreferen();

	$("input[name='referen']:radio").keypress(function(e){
		var radios = $("input[name='referen']:radio");
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key==112 || key==80){ //Pendiente
			e.preventDefault();
			radios.filter('[value=P]').prop('checked', true);
			radios.filter('[value=P]').focus();
			radios.filter('[value=P]').click();
		}else if(key==99 || key==67){ //Credito
			e.preventDefault();
			radios.filter('[value=C]').prop('checked', true);
			radios.filter('[value=C]').focus();
			radios.filter('[value=C]').click();
		}<?php if(!$bancaj){ ?>else if(key==101 || key==69){ //Efectivo
			e.preventDefault();
			radios.filter('[value=E]').prop('checked', true);
			radios.filter('[value=E]').focus();
			radios.filter('[value=E]').click();
		}else if(key==109 || key==77){ //Mixto
			e.preventDefault();
			radios.filter('[value=M]').prop('checked', true);
			radios.filter('[value=M]').focus();
			radios.filter('[value=M]').click();
		}<?php } ?>
	});

	$('#formapago').keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key==27){ //escape
			$("input[name='referen']:radio:checked").focus();
		}
	});

	$('#pagacon').keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key==27){
			e.preventDefault();
			$("input[name='referen']:radio:checked").focus();
		}else if(key==13){
			e.preventDefault();
			var vuelto = roundNumber($('#pagacon').val()-$('#totalg').val(),2);
			if(vuelto>=0){
				findoc();
			}
		}
	});

	$('.inputnum').numeric('.');
	prevalidajax();

	<?php if($bancaj){ ?>
		var titleref = 'Debe tener un cajero asignado para habilitar esta opción';
		$("input[name='referen']:radio").filter("[value='M']").attr('disabled', 'disabled').prop('title', titleref);
		$("input[name='referen']:radio").filter("[value='E']").attr('disabled', 'disabled').prop('title', titleref);
		$("label[for='referenm']").css("color","#E4E4E4").prop('title', titleref);
		$("label[for='referene']").css("color","#E4E4E4").prop('title', titleref);
	<?php } ?>
});


function add_sfpa(){
	var htm = <?php echo $sfpa_scampos; ?>;
	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);

	falta = faltante();
	$('#monto_'+can).val(falta);

	$('#monto_'+can).focus(function (){ 
		$(this).select(); 
	});
	$('#monto_'+can).keypress(function(e){
		if(e.keyCode == 13){
		    add_sfpa();
			return false;
		}
	});

	decimales  = <?php echo $decimales; ?>;
	$('#monto_'+can).keyup(function(e){
		tasa 	   = <?php echo $tasa; ?>;
		decimales  = <?php echo $decimales; ?>;
		var totalg = <?php echo $totalg; ?>;
		var montoe = 0;
		var resta  = 0;
		var restad = 0;
		for (var i = 0; i < 10; i++) {
			n = Number($('#monto_'+i).val());
			if(n > 0) montoe = n+montoe;
		}
		resta  = totalg-montoe;
		restad = (totalg-montoe)/tasa;
	});
	
	$('#tipo_'+can).focus();
	$('#igtf_'+can).val('0.00');
	$('#igtf_'+can+'_val').html('0.00');

	tabsform("select[id^='tipo_']");
	tabsform("input[id^='num_ref_']");
	tabsform("select[id^='banco_']");
	tabsform("input[id^='monto_']");
	deloptsfpa('#tipo_'+can);
	sfpa_cont=sfpa_cont+1;
	sfpatipo(can);
	return can;
}

function tabsform(selector){
	$(selector).keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		var inputs = $(this).closest("form").find(":input:visible:not(:checkbox):not(:button)");
		if(key == 13){
			e.preventDefault();
			var nom = this.name;
			var val = $(this).val();
			if(nom.startsWith('tipo_') && (val=='EF' || val=='')){
				pos=nom.lastIndexOf('_');
				if(pos>0){
					ind = nom.substring(pos+1);
					$('#monto_'+ind).focus();
					$('#monto_'+ind).select();
				}
			}else if(nom.startsWith('monto_')){
				var resta = faltante();
				if(resta > 0){
					add_sfpa();
				}else{
					findoc();
				}
			}else{
				var ind = inputs.index(this)+1;
				inputs.eq(ind).focus();
			}
		}
	});
}

function del_sfpa(id){
	id = id.toString();
	$('#tr_sfpa_'+id).remove();
	var arr = $('input[id^="monto_"]');
	if(arr.length<=0){
		add_sfpa();
	}
	calculatotal();
}

//Totaliza el monto por pagar
function apagar(){
	var pago = 0;
	var val  = 0;
	var ind  = 0;
	var pos  = 0; 
	$.each($('input[name^="monto_"]'), function() {
		pos = this.name.lastIndexOf('_');
		ind = this.name.substring(pos+1);
		val = $(this).val();

		if($('#tipo_'+ind).val() != 'PI'){
			if(val!=''){
				pago+=Number(val);
			}
		}
	});
	return pago;
}


function faltante(p){
	var totalg = 0;
	var paga   = 0;
	var resto  = 0;
	var monto  = 0;
	var igtf   = 0;
	var tigtf  = 0;
	var pos    = 0;
	var ind    = 0;
	var arr    = $('input[name^="monto_"]');
	
	if ( isNaN(p) ){ p = 0;}	
	$.each(arr, function() {
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
			monto  = $("#monto_"+ind).val();
			if ( monto == ''){
				monto = 0;
			}else{
				monto = Number(monto);
			}
			igtf = $("#igtf_"+ind).val();
			if(isNaN(igtf) ){
				igtf = 0;
			}else{
				igtf = Number(igtf);
			}
			tigtf  += igtf;
		}
	});
	tigtf  = roundNumber(tigtf,2);
	totalg = roundNumber(totalgg+tigtf,2); 
	paga   = apagar();
	resto  = roundNumber(totalg-paga,2);
	if ( p > 0){  //Ajusta le resto
		//resto = roundNumber(resto*(100+p)/100,2)
	}
console.log('faltante() totalgg='+totalgg+
			' totalg:'+totalg+
			' tigtf:'+tigtf+
			' paga:'+paga+
			' faltante:'+resto+
			' negativo: '+negativo+' positivo: '+positivo);
	return resto;
}

function chreferen(){
	var fp;
	var pagac;
	var total;
	fp = 'M';
	if(fp == 'M'){
		fpaga('M');
		$('select[id^="tipo_"]').first().focus();
	}else if(fp == 'E'){
		pagac = Number($('#pagacon').val());
		total = Number($('#totalg').val());
		if(pagac < total){
			$('#pagacon').val(total);
		}
		fpaga('E');
		$('#pagacon').focus();
		$('#pagacon').select();

	}else{
		fpaga(fp);
	}
}

function fpaga(fp){
	//Oculta uno y prende el otro
	if(fp == 'M'){
		prevalidajax();
		$("#fpefectivo").hide();
		$("#formapago").show();
		$("#format_monto").show();
		$("#format_montod").show();
		$("#format_montoe").show();
		$("#format_montop").show();
		$("#format_restante").show();
		$('#tableresta').show();

		sfpatipo(0);

	}else if(fp == 'E'){
		$("#formapago").hide();
		$("#fpefectivo").show();
		$("#format_monto").hide();
		$("#format_montod").hide();
		$("#format_montoe").hide();
		$("#format_montop").hide();
		$("#format_restante").hide();
		$('#tableresta').hide();
	}else{
		$("#formapago").hide();
		$("#fpefectivo").hide();
		$("#format_monto").hide();
		$("#format_montod").hide();
		$("#format_montoe").hide();
		$("#format_montop").hide();
		$("#format_restante").hide();
		$('#tableresta').hide();
	}
}

//Ajusta el campo monto dolar cuando se cambian los Bs
function sfpadolar(id){
	id     		   = id.toString();
	tipo 		   = $("#tipo_"+id).val();
	$.ajax({
		url: "<?php echo site_url('ajax/tarjetamonedaa'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo},
		success: function(data){
			moneda = data.moneda;
			percep = Number(data.percep);
			
			positivo = data.positivo;
			negativo = data.negativo;

			var totalg 	   = <?php echo $totalg; ?>;
			var resta  	   = 0;
			var restad 	   = 0;
			
			var decimales  = <?php echo $decimales; ?>;
			var tasa       = <?php echo $tasa;  ?>;
			var tasaeuro   = <?php echo $tasae; ?>;
			var tasapeso   = <?php echo $tasap; ?>;
			
			var monto      = $("#monto_"+id).val();
			var montod     = 0;
				
			if(moneda=='VES'){
				var montoe = 0;
				var n	   = 0;

				for (var i = 0; i < 10; i++) {
					n = Number($('#monto_'+i).val());
					if(n > 0) montoe = n+montoe;
				}

				resta  = totalg-montoe;
				restad = (totalg-montoe)/tasa;
				
				montod = monto/tasa;
				$("#montod_"+id).val(montod.toFixed(decimales));
				$("#montod_"+id).css('color','green');
				$("#montod_"+id).css('font-weight','bold');

				//Restante euros
				var totalg 	  = <?php echo $totalg; ?>;
				resta  = 0;
				var restae = 0;
				resta  = totalg-montoe;
				restae = (totalg-montoe)/tasaeuro;

				//Restante pesos
				var totalg 	  = <?php echo $totalg; ?>;
				resta  = 0;
				var restap = 0;
				resta  = totalg-montoe;
				restap = (totalg-montoe)*tasapeso;
			}
		}
	});
}

function pintafalta(){
	var falta  = 0;
	var faltap = 0;

	var decimales  = <?php echo $decimales; ?>;
	var tasadolar  = <?php echo $tasa; ?>;
	var tasaeuro   = <?php echo $tasae; ?>;
	var tasapeso   = <?php echo $tasap; ?>;

	var percep     = 3; //<?php echo $percep; ?>;
	
	falta  = faltante();
	faltap = faltante(percep);

	$('#format_monto').text(nformat(falta,2));
	$('#format_montod').text(nformat(faltap/tasadolar,decimales));
	$('#format_montoe').text(nformat(faltap/tasaeuro,decimales));
	$('#format_montop').text(nformat(faltap*tasapeso,decimales));
}


//Ajusta el campo monto bolivar cuando se cambian los $
function sfpabolivar(id){
	var decimales  = <?php echo $decimales; ?>;
	var tasadolar  = <?php echo $tasa; ?>;
	var tasaeuro   = <?php echo $tasae; ?>;
	var tasapeso   = <?php echo $tasap; ?>;

	id   = id.toString();
	tipo = $("#tipo_"+id).val();
	
	moneda = $("#moneda_"+id).val();
	percep = $("#percep_"+id).val();

	if(isNaN(percep) ){
		percep = 0;
	}else{
		percep = Number(percep);
	}

	var monto      = 0;
	var montod     = $("#montod_"+id).val();
	var totalgv    = $("#totalg_val").text();
			
	var montoe	   = 0;
	var n		   = 0;
			
	if(moneda=='VES'){
		monto = montod;
		$('#monto_'+id).val(monto);
		$('#montod_'+id).val(monto);
		$('#igtf_'+id).val(0.00);
		$('#igtf_'+id+'_val').html('0.00');
		
		$('#percep_'+id).val(0.00);
	}

	if(moneda=='USD'){
		monto = montod*tasadolar;
		igtf     = caligtf( monto, percep); 
		$('#monto_'+id).val(monto.toFixed(2));
		$('#igtf_'+id).val(igtf);
		$('#igtf_'+id+'_val').html('0.00');
	}

	if(moneda=='EUR'){
		monto = montod*tasaeuro;
		igtf     = caligtf( monto, percep); 
		$('#monto_'+id).val(monto.toFixed(2));
	}

	if(moneda=='COP'){
		monto = montod/tasapeso;
		igtf     = caligtf( monto, percep); 
		$('#monto_'+id).val(monto.toFixed(2));
	}
	
	//Monto acumulado en Bs
	for (var i = 0; i < 10; i++) {
		n = Number($('#monto_'+i).val());
		if(n > 0) montoe = n+montoe;
	}
	
	var desc = <?php echo $descuen; ?>;
	var totalgdescu = Number(desc);
	if(totalgdescu>0){
		var totalg = totalgdescu;
	}else{
		var totalg = <?php echo $totalg; ?>;
	}
	calculatotal();
}

function caligtf( m, p){
	var i = 0;
	m = roundNumber(m,2);
	if ( m > totalgg){
		i = roundNumber(totalgg*p/100,2);
	} else {
		i = roundNumber(m*p/100,2);
	}
console.log('caligtf m='+m+' p='+p+' i='+i);
	return i;
}

function sfpatipo(id){
	id     = id.toString();
	var ele = $('input[name^="monto_"]').length;
	var decimales = <?php echo $decimales; ?>;
	var tasadolar = <?php echo $tasa; ?>;
	var tasapeso  = <?php echo $tasap; ?>;
	var tasaeuro  = <?php echo $tasae; ?>;
	var moneda    = '';
	var manter    = '';
	var percep    = 0;
	var tipo      = $("#tipo_"+id).val();
	var sfpade    = <?php echo js_escape($sfpade); ?>;
	var sfpach    = <?php echo js_escape($sfpach); ?>;
	var banco     = $("#banco_"+id).val();
	var igtf      = 0;
	var falta     = 0;
	var monto     = 0;
	var montodigtf= 0;
	var montod    = 0;	
	
	if(tipo=='DE' || tipo=='NC'){
		$("#banco_"+id).html(sfpade);
	}else{
		$("#banco_"+id).html(sfpach);
	}

	if(tipo==''){
		$("#tipo_"+id).css('background-color','#FFDD00');
	}else{
		$("#tipo_"+id).css('background-color','');
	}

	$("#banco_"+id).val(banco);

	$.ajax({
		url: "<?php echo site_url('ajax/tarjetamonedaa'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo},
		success: function(data){
			moneda = data.moneda;
			percep = Number(data.percep);
			positivo = data.positivo;
			negativo = data.negativo;

			if(moneda!=='VES'){
				$("#monto_"+id).attr("readonly", "readonly");
			}else{
				$("#monto_"+id).removeAttr("readonly");
			}

			$('#moneda_'+id).val(moneda);
			$('#moneda_'+id).css('font-weight','bold');
			$('#moneda_'+id).attr('readonly', 'readonly');
					
			monto      = Number($('#monto_'+id).val());
			montodigtf = $('#montod_'+id).val();
			montod     = 0;

			$('#percep_'+id).val(percep);
			var totalg = calculatotal();
				
			//Moneda Bs
			if(moneda=='VES'){
				montod = monto;
				$('#montod_'+id).val(montod);
				$('#montod_'+id).css('color','#000000');
				$('#montod_'+id).css('font-weight','bold');

				$('#igtf_'+id).val('0.00');
				$('#igtf_'+id+'_val').html('0.00');

				$("#percep_"+id).val('0.00');

				$('#requerido_'+id+'_val').html('<b>'+montod+'</b>');
				$('#requerido_'+id).val(montod);
				$('#requerido_'+id).css('color','#000000');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
				
			} else {
				falta  = faltante(percep);
				igtf = $('#igtf_'+id).val();
				if( typeof igtf === 'undefined'){ igtf=0; }
				if ( ele==1 ){
					mante = roundNumber(monto*(100+percep)/100,2);
				}else{
					mante = monto+falta;
				}
				
				igtf = caligtf( mante , percep); 
console.log('Calculo mante='+mante+'  p='+percep+' falta='+falta+' monto='+monto);
				$('#igtf_'+id).val(igtf);
				$('#igtf_'+id+'_val').html('<b>'+nformat(igtf,2)+'</b>');
				monto = mante;
				montoigtf = monto+igtf;
			}

			//Moneda Dolar
			if(moneda=='USD'){
				montod = roundNumber(mante/tasadolar,2);
				$('#monto_'+id).val(monto.toFixed(decimales));
				
				$('#montod_'+id).val(montod.toFixed(decimales));
				$('#montod_'+id).css('color','green');
				$('#montod_'+id).css('font-weight','bold');
			
				montod = monto/tasadolar; 
				$('#requerido_'+id+'_val').html('<b>'+montod.toFixed(decimales)+'</b>');
				$('#requerido_'+id).val(montod.toFixed(decimales));
				$('#requerido_'+id).css('color','green');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
			}
									
			//Moneda euro
			if(moneda=='EUR'){
				montod = roundNumber(mante/tasaeuro,2);

				$('#monto_'+id).val(monto.toFixed(decimales));
				$('#montod_'+id).val(montod.toFixed(decimales));
				$('#montod_'+id).css('color','green');
				$('#montod_'+id).css('font-weight','bold');
			
				montod = monto/tasaeuro; 
				$('#requerido_'+id+'_val').html('<b>'+montod.toFixed(decimales)+'</b>');
				$('#requerido_'+id).val(montod.toFixed(decimales));
				$('#requerido_'+id).css('color','green');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
			}
			//Moneda peso
			if(moneda=='COP'){
				montod    = roundNumber(mante*tasapeso,2);

				$('#monto_'+id).val(monto.toFixed(decimales));
				$('#montod_'+id).val(montod.toFixed(decimales));
				$('#montod_'+id).css('color','green');
				$('#montod_'+id).css('font-weight','bold');

				montod = monto*tasapeso; 
				$('#requerido_'+id+'_val').html('<b>'+montod.toFixed(decimales)+'</b>');
				$('#requerido_'+id).val(montod.toFixed(decimales));
				$('#requerido_'+id).css('color','green');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
			}
		
			decimales  = <?php echo $decimales; ?>;
			pintafalta();
			calculatotal();
		}
	});

	return true;
}


// Calcula totalg
function calculatotal(){
	var arr = $('input[name^="monto_"]');
	var tmonto  = 0;
	var tmontod = 0;
	var	igtf    = 0; 
	var	igtfd   = 0;
	var	anter   = 0;
	var percep  = 0;
	var totalg  = 0;
	var totalpd = 0;
	var falta   = 0;
	var monto   = 0;
	var ind     = 0;
	var pos     = 0;

	var nom     = '';
	var tipo    = '';
	var moneda  = '';
	
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind      = this.name.substring(pos+1);
			tipo     = $("#tipo_"+ind).val();
			moneda   = $("#moneda_"+ind).val();

			igtfd    = $("#monto_"+ind).val();
			if ( igtfd == ''){
				monto    = 0;
			}else{
				monto    = Number(igtfd);
			}
	
			igtfd    = $("#percep_"+ind).val();
			if ( igtfd == ''){
				percep    = 0;
			}else{
				percep    = Number(igtfd);
			}

			igtf     = caligtf( monto, percep );
			$('#igtf_'+ind).val(igtf);
			$('#igtf_'+ind+'_val').html('<b>'+nformat(igtf,2)+'</b>');

			tmonto  += igtf;
		}
	});
	totalg = totalgg+tmonto; 
	$("#totalg").val(totalg);
	$("#totalp").text(nformat(totalg,2));
	$("#igtf").text(nformat(tmonto,2));
	pintafalta();
	return totalg;
}

function deloptsfpa(selector){
	$(selector+" option[value='FD']").remove();
}

function findoc(){
	if(typeof eodoc == 'function'){
		eodoc();
	}else{
		$('#cod_cli').focus();
	}
}

function prevalidajax(){
	$.ajax({
		type: 'POST',
		dataType: 'json',
		async: false,
		url: '<?php echo site_url($this->url."chprevcob/${id}"); ?>',
		data: {},
		success: function(r,s,x){

			if(r.status=='B'){
				var tmsj = '';
				var ffoc = '';
				$.each(r.errors, function(field, msj){
					if(ffoc==''){
						ffoc=field;
					}
					tmsj = tmsj+msj+'<br />';
					hmsj = $('<div />').html(msj).text();
				});

				$.prompt("<div id='_errshow' style='max-height: 150px;overflow-y: scroll; overflow-x: hidden;'>Por favor revise los siguientes problemas antes de realizar el cobro:<br />"+tmsj+"</div>",{
					title: '<span style=\'color:red;\'>Advertencias</span>',
					buttons: { 'Continuar': true },
					loaded: function(e){
							var h = $('#_errshow').height();
							if(h<150){
								$('#_errshow').css('overflow-y','hidden');
							}
						},
					submit: function(e,v,m,f){
						return true;
					},
					focus: 0,
					defaultButton: 0
				});

			}
		}
	});
}

function redondea(){
	var htm = <?php echo $sfpa_scampos; ?>;
	var arr     = $('input[name^="moneda_"]');
	var moneda  = '';
	var i		= 0;
	var can     = 0;
	var con     = 0;
	var monto   = 0;
	var falta   = 0;
	var faltard = 0;
	var monto1  = '';

	$.each(arr, function(){
		if( this.name.lastIndexOf('_') > 0 ){
			if(this.value != 'VES'){ i++; }
	}});

	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);

	falta   = faltante();
	faltard = (falta*percep)/100+falta; 

	$("#monto_"+can).val(falta);
	
	if(i > 0){
		monto  = $("#igtf").text();
		tmonto = monto.replace(/,/g, '.');
		tmonto = Number(tmonto);

		monto1 = $("#totalp").text();
		totalp = monto1.replace(/,/g, '.');
		totalp = Number(totalp);

		resta  = faltard-falta;
	
		totalpg = (totalp+(resta));
		$('#monto_'+can).val(roundNumber(faltard,2));
		$('#igtf_' +can).val(roundNumber(faltard-falta,2));
		$('#igtf').text(nformat((tmonto+(faltard-falta)),2));
		$('#totalp').text(roundNumber(totalpg,2));
	
		$('#tipo_'+can).focus();
		tabsform("select[id^='tipo_']");
		tabsform("input[id^='num_ref_']");
		tabsform("select[id^='banco_']");
		tabsform("input[id^='monto_']");
		deloptsfpa('#tipo_'+can);
		sfpa_cont = sfpa_cont+1;
		$('#tipo_'+can).val('RD');
		
	}else{
		$('#monto_'+can).keyup(function(){
			calculatotal();
		});
		$('#format_monto').text(nformat(0,2));
		$('#format_montoe').text(nformat(0,decimales));
		$('#format_montod').text(nformat(0,decimales));
		$('#format_montop').text(nformat(0,decimales));
		$('#tipo_'+can).val('RD');
		sfpatipo(can);
	}
	return can;
}

function pigtf(){
	alert('El impuesto se carga automaticamente al guardar.');
	return;

	var htm   = <?php echo $sfpa_scampos; ?>;
	var arr   = $('input[name^="igtf_"]');
	var igtf  = '';
	var suma  = 0;
	var can   = sfpa_cont.toString();
	var con   = (sfpa_cont+1).toString();
	var monto = '';
	var suma1 = 0;
	var arri  = '';
	var ind   = 0;
	var pos   = 0;

	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);


	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind   = this.name.substring(pos+1);
			igtf  = Number(this.value);
			suma  = suma-igtf;
		}
	});

	$('#monto_'+can).val(roundNumber(suma,2));

	arri  = $('input[name^="monto_"]');
	monto = 0;
	suma1 = 0;
	
	$.each(arri, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind   = this.name.substring(pos+1);
			monto = Number(this.value);
			suma1 = -monto+suma1;
		}
	});
	monto  = $('#totalg_val').text();
	totalg = monto.replace(/,/g, '.');
	totalg = Number(totalg);

	deloptsfpa('#tipo_'+can);
	sfpa_cont=sfpa_cont+1;
	sfpatipo(can);

	$('#format_monto').text(nformat(totalg+suma1,2));
	$('#format_montoe').text(nformat(0,decimales));
	$('#format_montod').text(nformat(0,decimales));
	$('#format_montop').text(nformat(0,decimales));
	$('#tipo_'+can).val('PI');
	$('#moneda_'+can).val('VES');
}
</script>
<form id='df1' action='<?php echo $url; ?>'>
<div style='font-size:1.3em'>

<input type="hidden" id="referen" name="referen" value="M">

<table style='overflow:auto;width:99%;margin-left:auto;margin-right:auto;font-size: 1.0em;'>
	<caption style='text-align:center;font-size:14px;font-weight:bold;background:#0B3861;color:#FFF;'><?php echo $titu; ?></caption>
	<tr>
		<td>Cliente</td>
		<td colspan='3'><b><?php echo "(${cod_cli}) ${nombre}"; ?></b></td>
		<td>RIF/CI</td>
		<td><b><?php echo $rifci ?></b></td>
	</tr>
</table>

<table style='overflow:auto;width:99%;margin-left:auto;margin-right:auto;font-size: 1.0em;'>
	<tr>
		<td style='width:310px'>
			<table style='width:100%;border-collapse:collapse;padding:0px;background:#E1FFDD;'>
				<tr style='text-align:center;background:#0B3861;color:#FFF;'>
					<td style='width:80px;'><b>Moneda</b></td>
					<td style='width:100px;'><b>Cambio</b></td>
					<td>&nbsp;</td>
					<td><b>Total en Divisas</b></td>
				<tr>
					<td style='background:#2067B5;color:#FFF;'><b>US Dolar</b></td>
					<td style='text-align:right;'><b><?php echo nformat($tasa,5); ?></b></td>
					<td>&nbsp;</td>
					<td style='background:#FFF;text-align:right;'><b id='totalgd_val'><?php echo nformat($totalg/$tasa); ?></b><input type="hidden" name="totalgd" id="totalgd" value="<?php echo round($totalg/$tasa,2); ?>">&nbsp;</td>
				</tr>
				<tr>
					<td style='background:#2067B5;color:#FFF;'><b>Euros</b></td>
					<td style='text-align:right;'><b><?php echo nformat($tasae,5); ?></b></td>
					<td>&nbsp;</td>
					<td style='background:#FFF;text-align:right;'><b id='totalge_val'><?php echo nformat($totalg/$tasae); ?></b><input type="hidden" name="totalge" id="totalge" value="<?php echo round($totalg/$tasae,2); ?>">&nbsp;</td>
				</tr>
				<tr>
					<td style='background:#2067B5;color:#FFF;'><b>Pesos</b></td>
					<td style='text-align:right;'><b><?php echo nformat($tasap,5); ?></b></td>
					<td>&nbsp;</td>
					<td style='background:#FFF;text-align:right;'><b id='totalgp'><?php echo nformat($totalg*$tasap); ?></b>&nbsp;</td>
				</tr>
			</table>
		</td>
		<td >
			<table style='width:100%;border-collapse:collapse;padding:0px;'>
				<tr>
					<td colspan='2' style='text-align:center;background:#0B3861;color:#FFF;'><b>Montos en Bolivares</b></td>
				</tr><tr>
					<td style='background:#2067B5;color:#FFF;width:80px;'><b>Subtotal</b></td>
					<td style='text-align:right;'><span id='totals_val'><?php echo nformat($totals); ?></span></td>
				</tr><tr>
					<td style='background:#2067B5;color:#FFF;'><b>IVA</b></td>
					<td style='text-align:right;'><b id='impuesto_val' ><?php echo nformat($totalg-$totals); ?></b></td>
				</tr><tr>
					<td style='background:#2067B5;color:#FFF;'><b>Total</b>
					<td style='text-align:right;'><b id='totalg_val' ><?php echo nformat($totalg); ?></b><input type="hidden" name="totalg"  id="totalg"  value="<?php echo round($totalg,2); ?>"></td>
				</tr>
			</table>
		</td>
		<td style='background:#E5E5E5;'>
			<table style='width:100%;border-collapse:collapse;padding:0px;background:#ECECFF;'>
				<tr><td colspan='2'  style='text-align:center;background:#0B3861;color:#FFF;'><b>Impuesto GTF</b></td></tr>
				<tr>
					<td style='background:#2067B5;color:#FFF;width:140px;'><b>Monto a cobrar</b></td>
					<td style='text-align:right;'><b><?php echo nformat($totalg); ?></b></td>
				</tr>
				<tr>
					<td style='background:#2067B5;color:#FFF;'><b>Percepcion IGTF</b></td>
					<td style='text-align:right;'><b id='igtf'>0.00</b></td>
				</tr>
				<tr>
					<td style='background:#2067B5;color:#FFF;'><b>Monto + Percepcion</b></td>
					<td style='text-align:right;'><b id='totalp'><?php echo nformat($totalg); ?></b></td>
				</tr>
			</table>
		</td>
	</tr>
</table>

<div style='overflow:auto;width:100%;'>
	<table style="width:99%;border-collapse:collapse;padding:0px;border: 1px solid #0B3861;margin-left:auto;margin-right:auto;">
		<tr>
			<td>
			<div id='formapago' style='overflow:auto;height:130px;width:100%;'>
				<table id='sfpatable' style='width:100%;border-collapse:collapse;padding:0px;'>
					<caption style='text-align:center;font-weight:bold;background:#0B3861;color:white;'>Forma de pagos multiples</caption>
					<tr id='__ITPL__sfpa'>
						<th class='littletableheaderdet'>Tipo</th>
						<th class='littletableheaderdet'>Moneda</th>
						<th class='littletableheaderdet'>Requerido</th>
						<th class='littletableheaderdet' style='cursor: pointer;' title='Aplicar Redondeo' onclick='redondea();'><b>Recibido</b></th>
						<th class='littletableheaderdet'>MontoBs</th> 
						<th class='littletableheaderdet' style='cursor: pointer;' title='Aplicar PIGTF' onclick='pigtf();'>P IGTF</th> 
						<th class='littletableheaderdet'>N&uacute;mero</th>
						<th class='littletableheaderdet'>Banco</th>
						<th class='littletableheaderdet' align='center'><a href='#' onclick='add_sfpa()' title='Agregar otro pago'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></th>
					</tr>
				</table>
			</div>

			<div id='fpefectivo' style='overflow:auto;height:190px;width:100%;'>
				<table style="border-collapse:collapse;padding:0px;border:1px solid #0B3861;margin-left:auto;margin-right:auto;">
					<tr><td class="littletableheaderdet" colspan='3' style='text-align:center;font-weight:bold;background:#0B3861;'>Pago en efectivo</td></tr>
					<tr>
						<td class='littletableheader' valign='top'>Paga con:</td>
						<td class='littletablerow'    valign='top'><?php echo $fpagacon; ?></td>
						<td class='littletablerow'    valign='right'><div id='vuelto' style='font-size:16px;font-weight:bold;'>0.00</div></td>
					</tr><tr>
						<td class='littletableheader' valign='top'>Observaci&oacute;n</td>
						<td class='littletablerow'    colspan='2' ><?php echo $fobserva; ?></td>
					</tr>
				</table>
			</div>

			<?php
			if(count($sfpas)>0){
				echo '<table><tr><td colspan="2" style="text-align:center;font-weight:bold;background:#0B3861;color:#FFFFFF">Forma de pago de la factura afectada ('.$afecta.')</td></tr>';
				foreach($sfpas as $sfpa){
					echo '<tr><td>('.$sfpa['tipo'].') '.$sfpa['nombre'].'</td><td align="right">'.nformat($sfpa['monto']).'</td></tr>';
				}
				echo '</table>';
			}
			?>
			</td>
		</tr>
		<table style='overflow:auto;width:99%;margin-left:auto;margin-right:auto;font-size: 1.0em;border: 1px outset #000000;' id="tableresta">
			<tr>
				<td style='width:160px;font-size:14px;font-weight:bold;background:#0B3861;color:#FFF;'>Restante por Moneda</td>
				<td style='float:right;text-align:right;font-weight:bold;font-size:1.0em'>USD: </td>
				<td><div style='float:right;text-align:left;font-weight:bold;color:green' id='format_montod'>0,00</div></td>
				<td style='float:right;text-align:right;font-weight:bold;font-size:1.0em'>EUR</td>
				<td><div style='float:right;text-align:left;font-weight:bold;font-size:1.0em;color:#111180' id='format_montoe'>0,00</div></td>
				<td style='float:right;text-align:right;font-weight:bold;font-size:1.0em'>COP</td>
				<td><div style='float:right;text-align:left;font-weight:bold;font-size:1.0em;color:#C3AD19' id='format_montop'>0,00</div></td>
				<td style='float:right;text-align:right;font-weight:bold;'>VES</td>
				<td><div style='float:right;text-align:left;font-weight:bold;font-size:1.0em;' id='format_monto'>0,00</div></td>
			</tr>
		</table>
	</div>
</div>
</form>
