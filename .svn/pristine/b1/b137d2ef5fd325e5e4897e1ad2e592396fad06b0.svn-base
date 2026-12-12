<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

$tasa      = $this->datasis->tasafechaeu('','oficial');
$tasae     = $this->datasis->tasafecha('','oficial','EUR');
$tasap     = $this->datasis->tasafecha('','oficial','COP');
$decimales = 2;

// Reajusta el cambio si tiene gestion
$gestion = $this->input->post('gestion');
if ($gestion>0){
	$gst = $this->datasis->damereg('SELECT monto, mdolar FROM gecli WHERE id='.$gestion);
	if ($gst['mdolar'] > 0)
		$tasa = round($gst['monto']/$gst['mdolar'],2);
}


$percep = $this->datasis->dameval('SELECT percepcion FROM tarjeta WHERE percepcion>0 LIMIT 1');

//ob_start('comprimir_pagina');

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

$mdolar   = 0; //$form->montod->value;
$monto    = 0; //$form->monto->value;
$tasaprom = 0;
if($mdolar == '') $mdolar = 0; 
if($mdolar>0) $tasaprom = round($monto/$mdolar,2);

if($form->getstatus()!='show'){
	$multimon = 'S';

	$sfpa_campos=$form->template_details('sfpa');
	$sfpa_scampos  ='<tr id="tr_sfpa_<#i#>">';
	$sfpa_scampos .='<td class="littletablerow" align="left" >' .$sfpa_campos['tipo']['field'].($sfpa_campos['cambio']['field']  ).'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="center">'.$sfpa_campos['moneda']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">' .$sfpa_campos['requerido']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">' .$sfpa_campos['montodiv']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">' .$sfpa_campos['itmonto']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">' .$sfpa_campos['igtf']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >' .$sfpa_campos['numref']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >' .$sfpa_campos['banco']['field'].$sfpa_campos['percep']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" style=\'text-align:center\'><a href=# onclick="del_sfpa(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
	
	$sfpa_campos=$form->js_escape($sfpa_scampos);
	$sfpade=$sfpach="<option value=''>Ninguno</option>";

	$mSQL  = "SELECT cod_banc, concat(cod_banc,' ',nomb_banc) nomb_banc FROM tban WHERE cod_banc<>'CAJ' ORDER BY nomb_banc ";
	$query = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$sfpach.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
	}

	$mSQL  = "SELECT codbanc AS cod_banc,CONCAT_WS(' ',codbanc,TRIM(banco),numcuent) AS nomb_banc FROM banc WHERE tbanco <> 'CAJ' ORDER BY codbanc";
	$query = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$sfpade.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
	}

	$amonedas=array();
	if($multimon=='S'){
		$mSQL="SELECT TRIM(a1.moneda) AS moneda,a1.cambio, a2.descrip
		FROM monecam AS a1
		JOIN (
			SELECT a.moneda, MAX(b.fecha) AS fecha, TRIM(a.descrip) AS descrip
			FROM mone AS a
			JOIN monecam AS b ON a.moneda=b.moneda
			GROUP BY a.moneda
		) AS a2 ON a1.moneda=a2.moneda";
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$ind = $row->moneda;
			$amonedas[$ind]['cambio']  = floatval($row->cambio);
			$amonedas[$ind]['descrip'] = $row->descrip;
		}
	}
	$vreduiva = $this->datasis->traevalor('REDUIVA');
?>
<script type="text/javascript">
var objivas  =<?php echo $json_ivas;  ?>;
var sfpa_cont=<?php echo $form->max_rel_count['sfpa'];?>;
var amonedas =<?php echo json_encode($amonedas);?>;
var tasa_general = 0;
var tasa_reducid = 0;
var tasa_adicion = 0;

var totalgg = 0;
var totalp  = 0;
var tigtf   = 0;

var tasad     = <?php echo $tasa; ?>;
var tasae     = <?php echo $tasae; ?>;
var tasap     = <?php echo $tasap; ?>;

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

	$('#fecdoc').change(function() { 
		// Ajusta las tasas
		var valor = this.value;
		var fecha = valor.replace(/\//g, "");
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha+"/oficial", 
		function( data ) {
			var json  = JSON.parse(data);
			tasad     = json.cambio;
			tasae     = json.cambioe;
			tasap     = json.cambiop;
			$("#tasausd").html('<b>'+tasad+'</b>');
		});
	});
});

function chmoneref(){
//console.log('chmoneref()');
	var tipo=$('#tipo_doc').val();
}

function chtipodoc(){
//console.log('chtipodoc(){');
	var tipo=$('#tipo_doc').val();
	if(tipo=='NC'){
		$('#aplefectos').show();
		$('#aplpago').hide();
		$('#aplefectos td:nth-child(9)').hide();
		$('input[name^="ppago_"]').val('');
		$('input[name^="ppago_"]').hide();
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
		$('input[name^="abono_"]').val('');
		$('input[name^="ppago_"]').val('');
		$('input[name^="ppago_"]').attr('title', null);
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
		$('#aplefectos td:nth-child(9)').show();
		$('input[name^="ppago_"].inputnum').show();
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
	chmoneref();
	$('#observa1').val('');

}

// Totaliza
function totaliza(){
//console.log('totaliza()');
	var arr  = $('input[name^="abono_"]');
	var arrd = $('div[id^="saldod_"]');
	var tipo = $('#tipo_doc').val();

	var stota     = 0;
	var stotad    = 0;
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
	var dcambio   = 0;
	var montodiv  = 0;
	var tasadolar = tasad;
	var stri      = '';

	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind      = this.name.substring(pos+1);
			i        = parseInt(ind);
			num      = Number(this.value);
			factor   = num/Number($('#saldo_'+ind).attr('data-value'));
			numd     = roundNumber(Number($('#saldod_'+ind).attr('data-value'))*factor,2);
			tipo_doc = $('#tipo_doc_'+ind).val();
			numero   = $('#numero_'+ind).val();
			dcambio  = Number($('#itcambio_'+ind).val());
//console.log('num='+num+'  numd='+numd+'  factor='+factor+'   Saldo: '+$('#saldo_'+ind).attr('data-value'));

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
					monto     = Number($('#monto_'+ind).val());
					montasa   = montasa  +(num*objivas[i].montasa  /monto);
					monredu   = monredu  +(num*objivas[i].monredu  /monto);
					monadic   = monadic  +(num*objivas[i].monadic  /monto);
					tasa      = tasa     +(num*objivas[i].tasa     /monto);
					reducida  = reducida +(num*objivas[i].reducida /monto);
					sobretasa = sobretasa+(num*objivas[i].sobretasa/monto);
					exento    = exento   +(num*objivas[i].exento   /monto);
				}
				stota  += num;
				stotad += numd;

				if(num*dcambio!=0){ stota += dcambio; }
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
		rebamonto=0;
		var actualmontasa   = Number($('#montasa'  ).val());
		var actualmonredu   = Number($('#monredu'  ).val());
		var actualmonadic   = Number($('#monadic'  ).val());
		var actualtasa      = Number($('#tasa'     ).val());
		var actualreducida  = Number($('#reducida' ).val());
		var actualsobretasa = Number($('#sobretasa').val());
		var actualexento    = Number($('#exento'   ).val());
		var actualtot       = actualmontasa+actualmonredu+actualmonadic+actualtasa+actualreducida+actualsobretasa+actualexento-rebamonto;
		var calctot         = montasa+monredu+monadic+tasa+reducida+sobretasa+exento;

		if(actualtot!=stota){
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
	}
<?php if($mdolar>0){?>
	stota  = roundNumber(<?php echo $monto; ?>,2);
	stotad = roundNumber(<?php echo $mdolar; ?>,2);
<?php } else { ?>
	stota  = roundNumber(stota,2);
	stotad = roundNumber(stotad,2);
<?php } ?>

//console.log('totaliza()  totald='+stotad+'   mdolar=<?php echo $mdolar; ?>');
	
	$('#monto').val(stota);
	$('#monto_val').text(nformat(stota,2));
	$('#montod').val(stotad);
	$('#montod_val').text(nformat(stotad,2));

	totalgg = stota;
	totalp  = stota;
	tigtf   = 0;
	$('#totalp').text(nformat(totalp,2));

	totalsfpa();
	if(stota>0){
		$("#observa1").val(mascara);
	}else{
		$("#observa1").val('');
	}
}

function totalsfpa(){
//console.log('totalsfpa()');
	var resto  = faltante('B');
	var utmod  = $('input[id^="montodiv_"]').first();
	var stri   = '';
	var pos    = 0;
	var numd   = 0;
	var iind   = 0;
	var monto  = 0;
	var hayd   = 0;
	if(utmod.length>0){
		numd = Number(utmod.val());
		if(!isNaN(numd)){
			hayd = numd;
		}else{
			hayd = 0;
			utmod.val('0.00');
		}
		monto = hayd+resto;
		utmod.val(roundNumber(monto,2));
		$('#requerido_0').val(nformat(roundNumber(monto,2),2));
		$('#requerido_0_val').text(nformat(roundNumber(monto,2),2));
		$('#itmonto_0').val(roundNumber(monto,2));
		stri = utmod.prop('id');
		pos  = stri.lastIndexOf('_');

//console.log('totalsfpa() '+hayd+' resto='+resto+' monto='+monto);

		if(pos>0){
			iind = stri.substring(pos+1);
			//monedachan(iind);
			sfpabolivar(iind);
		}
	}
//console.log('totalsfpa() '+hayd+' resto='+resto);
}

function invasdif(base,iva,ptasa){
//console.log('invasdif()');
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
//console.log('fitmonto()');
	var tipo=$('#tipo_doc').val();
	if(tipo=='AN'){
		var stota = apagar();
		$('#monto').val(roundNumber(stota,2));
		$('#monto_val').text(nformat(stota,2));
	}
}

function itsaldo(obj,saldo){
//console.log('itsaldo()');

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
//console.log('itsaldo() ajax');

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
		obj.value=saldo;
		totaliza();
	}
}

// Calculo de ND
function itcambio(obj){
//console.log('itcambio()');
	if(obj.value.length==0){
		var pos=obj.name.lastIndexOf('_');
		if(pos>0){
			var ind      = obj.name.substring(pos+1);
			var femi     = $("#fecha_"+ind).val();
			var abono    = Number($('#abono_'+ind).val());
			var monto    = Number($('#monto_'+ind).val());
			var moneref  = 'USD';
			var ittipo   = $('#tipo_doc_'+ind).val();
			var itnumero = $('#numero_'+ind).val();

			if(ittipo=='FC' && abono>0){
				$.ajax({
					url: "<?php echo site_url('ajax/getmonedif'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'femision': femi, 'fecha': $('#fecdoc').val(),'moneref': moneref, 'tipo_doc': 'FC', 'numero': itnumero},
					success: function(data){
						var razon  = 0;
						var rmonto = 0;
						var cmonto = 0;
						if(data.ncambio.length==1){
							razon = Number(data.ncambio[0].razon);
							if (razon > 1){
/*
								$.prompt('<h1>Desea incluir la diferencia en el monto ingresdo ('+abono+')?',{
									buttons: { 'Incluida': false, 'Adicional':true },
									submit: function(e,v,m,f){
										if (v){ 
											vabono = abono;
											abono  = roundNumber(abono/razon,2);
											rmonto = monto-(monto/razon);
											cmonto = vabono-abono;
											$('#abono_'+ind).val(abono);
										} else {
											rmonto= (monto*razon)-monto;
											cmonto= abono*rmonto/monto;
										}
									}
								});
*/
								if (confirm('Incluir la diferencia en el monto abonado? ('+abono+')')){ 
									vabono = abono;
									abono  = roundNumber(abono/razon,2);
									rmonto = monto-(monto/razon);
									cmonto = vabono-abono;
									$('#abono_'+ind).val(abono);
								} else {
									rmonto= (monto*razon)-monto;
									cmonto= abono*rmonto/monto;
								}


							} else {
								rmonto= (monto*razon)-monto;
								cmonto= abono*rmonto/monto;
							}
							if(cmonto!=0){
								obj.value = roundNumber(cmonto,2);
								$('#'+obj.id).attr('title', nformat(data.acambio,2)+' => '+nformat(data.ncambio[0].ncambio,2));
							}else{
								$('#'+obj.id).attr('title', null);
							}
						}else if(data.ncambio.length>1){
							var sel = $('<select multiple>').appendTo('body');
							sel.attr('name', 'tasasel');
							sel.attr('id',   'tasasel');
							sel.attr('onchange',"var mmonto=roundNumber((this.value*"+monto+")-"+monto+",2); $('#itcambio_"+ind+"').val(mmonto); $('#nmonto').text(nformat(mmonto+"+monto+",2)); totaliza();");
							$(data.ncambio).each(function(){
								sel.append($('<option>').attr('value',this.razon).text(this.hora.substr(0,5)+' '+nformat(this.ncambio)));
							});

							$.prompt("<h1>Por favor seleccione la tasa a usar:</h1><table><tr><td><span id='idtax'></span></td><td style='vertical-align: top;text-align:left;font-size:1.2em' >Tasa anterior: <b>"+nformat(data.acambio,2)+"</b><br>Monto total:<br><span id='nmonto' style='font-weight: bold;font-size:1.3em;color:navy'>0,00</span></td></tr></table>",{
								buttons: { 'Cerrar': false},
								loaded: function (){
									$("#idtax").append(sel);
								}
							});
						}
						totaliza();
					},
				});
			}
		}
	}
}

function itppago(obj,ind){
//console.log('itpago()');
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

//**********************************************************************
// SFPA
function add_sfpa(){
//console.log('add_sfpa');
	var htm = <?php echo $sfpa_campos; ?>;
	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);

	falta = faltante();
	$('#itmonto_'+can).val(falta);
	$('#itmonto_'+can).focus(function (){ 
		$(this).select(); 
		//fresto(can); 
	});
	$('#itmonto_'+can).keypress(function(e){
		if(e.keyCode == 13){
		    add_sfpa();
			return false;
		}
	});
	decimales  = <?php echo $decimales; ?>;
	$('#itmonto_'+can).keyup(function(e){
		tasa 	   = tasad;
		var totalg = totalgg; 
		var montoe = 0;
		var resta  = 0;
		var restad = 0;
		for (var i = 0; i < 10; i++) {
			n = Number($('#itmonto_'+i).val());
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
	tabsform("input[id^='itmonto_']");

	deloptsfpa('#tipo_'+can);
	sfpa_cont=sfpa_cont+1;
	sfpatipo(can);
	return can;
}

function tabsform(selector){
	$(selector).keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		var inputs = $(this).closest("form").find(":input:visible:not(:checkbox):not(:button)");
		var nom = this.name;
		if(key == 13){
			e.preventDefault();
			var val = $(this).val();
			if(nom.startsWith('tipo_') && (val=='EF' || val=='' || val=='RP')){
				pos=nom.lastIndexOf('_');
				if(pos>0){
					ind = nom.substring(pos+1);
					$('#itmonto_'+ind).focus();
					$('#itmonto_'+ind).select();
				}
			}else if(nom.startsWith('itmonto_')){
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

		if((nom.startsWith('tipo_') || nom.startsWith('banco_')) && (key==38 || key==40)){
			$(this).attr('size',8);
		}
	});
}

function deloptsfpa(selector){
	$(selector+" option[value='FD']").remove();
}

function del_sfpa(id){
//console.log('del_sfpa()');
	id = id.toString();
	$('#tr_sfpa_'+id).remove();
	var arr = $('input[id^="itmonto_"]');
	if(arr.length<=0){
		sfpa_cont=0;
		add_sfpa();
	} else {
		sfpa_cont=sfpa_cont-1;
	}
	//totalsfpa();
}

function sfpatipo(id){
	id = id.toString();
	var ele = $('input[name^="monto_"]').length;
	var decimales  = <?php echo $decimales; ?>;
	var tasadolar  = tasad;
	var tasapeso   = tasap;
	var tasaeuro   = tasae;
	var tipo       = $("#tipo_"+id).val();
	var moneda     = '';
	var manter     = '';
	var percep     = 0;
	var sfpade     = <?php echo $form->js_escape($sfpade); ?>;
	var sfpach     = <?php echo $form->js_escape($sfpach); ?>;
	var banco      = $("#banco_"+id).val();
	var igtf       = 0;
	var falta      = 0;
	var monto      = 0;
	var montodigtf = 0;
	var montodiv   = 0;
	var lmonto     = '#itmonto_';
	var lmontod    = '#montodiv_';
	var totalg     = 0;
	var totalgd    = 0;

	var lmontoid    = lmonto+id;
	var lmontodid   = lmontod+id;

	if(tipo==''){
		$("#tipo_"+id).css('background-color','#FFDD00');
	}else{
		$("#tipo_"+id).css('background-color','');
	}
	$("#banco_"+id).val(banco);

	//Ubica el tipo de moneda
	$.ajax({
		url: "<?php echo site_url('ajax/tarjetamonedaa'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo},
		success: function(data){
//console.log('inicia sfpatipo');
			moneda = data.moneda;
			percep = Number(data.percep);
/*
			if(data.cierre == 'N'){
				$("#banco_"+id).html(sfpade);
			}else{
				$("#banco_"+id).html(sfpach);
			}
*/
			$.post("<?php echo site_url('ajax/buscabancofp'); ?>",
				{ codfpago: tipo },
				function(data){
					$("#banco_"+id).html(data);
				}
			);

			$(lmontoid).attr("readonly", "readonly");

			$("#moneda_"+id).val(moneda);
			$("#moneda_"+id).css('font-weight','bold');
			$("#moneda_"+id).attr("readonly", "readonly");
			
			monto      = Number($(lmontoid).val());
			montodigtf = $(lmontodid).val();
			montodiv   = 0;

			$("#percep_"+id).val(percep);
			totalg  = calculatotal();

			if (totalg == 0) { monto=0;}
			//Moneda Bs
			if(moneda=='VES'){
				montod = monto;
				$(lmontodid).val(montod);
				$(lmontodid).css('color','#000000');
				$(lmontodid).css('font-weight','bold');

				$('#igtf_'  +id).val('0.00');
				$('#percep_'+id).val('0.00');

				$('#requerido_'+id).val(montod);
				$('#requerido_'+id).css('color','#000000');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
				$('#requerido_'+id+'_val').val(nformat(montod,2));

				$('#igtf_'+id).attr('readonly', 'readonly');

			} else {
				falta = faltante(percep);
				igtf  = $('#igtf_'+id).val();
				if( isNaN(igtf) ){ igtf=0; }
//console.log('igtf='+igtf);
				if ( ele==1 ){
					mante = roundNumber(monto*(100+percep)/100,2);
console.log('1 mante ='+mante);
				}else{
					mante = monto+falta;
console.log('2 mante ='+mante+' monto='+monto+' falta='+falta);
				}
				igtf = caligtf( mante , percep); 
				$('#igtf_'+id).val(igtf);
console.log('Aqui fue '+igtf);
				monto = mante;
				montoigtf = monto+igtf;
				$('#igtf_'+id).attr('readonly', 'readonly');
			}

			//Moneda Dolar
			if(moneda=='USD'){
				monto  = mante;
				montod = roundNumber(mante/tasadolar,2);
				//monto = monto+falta;
				$(lmontoid).val(monto.toFixed(decimales));

//console.log('sfpatipo() mante='+mante+'  monto='+monto+'  montod='+montod+'   igtf='+igtf+' tasadolar='+tasadolar);

				$(lmontodid).val(montod.toFixed(decimales));
				$(lmontodid).css('color','green');
				$(lmontodid).css('font-weight','bold');
//console.log(ele+' caligtf( '+mante+', '+percep+')'+' = '+igtf+' '+montoigtf+' Montod='+montod+' Faltante:'+falta);

				montod = monto/tasadolar; 
				$("#requerido_"+id).val(montod.toFixed(decimales));
				$("#requerido_"+id).css('color','green');
				$("#requerido_"+id).css('font-weight','bold');
				$("#requerido_"+id).attr("readonly", "readonly");
				$("#requerido_"+id+'_val').val(nformat(montod,2));
			}

			//Moneda euro
			if(moneda=='EUR'){
				montod = roundNumber(mante/tasaeuro,2);
				$(lmontoid).val(monto.toFixed(decimales));

				$(lmontodid).val(montod.toFixed(decimales));
				$(lmontodid).css('color','green');
				$(lmontodid).css('font-weight','bold');
//console.log(ele+' caligtf( '+mante+', '+percep+')'+' = '+igtf+' '+montoigtf+' Montod='+montod+' Faltante:'+falta);

				montod = monto/tasaeuro; 
				$("#requerido_"+id).val(montod.toFixed(decimales));
				$("#requerido_"+id).css('color','green');
				$("#requerido_"+id).css('font-weight','bold');
				$("#requerido_"+id).attr("readonly", "readonly");
				$("#requerido_"+id+'_val').val(nformat(montod,2));
			}
			//Moneda peso
			if(moneda=='COP'){
				montod = roundNumber(mante*tasapeso,2);

				$(lmontoid).val(monto.toFixed(decimales));

				$(lmontodid).val(montod.toFixed(decimales));
				$(lmontodid).css('color','green');
				$(lmontodid).css('font-weight','bold');

				montod = monto*tasapeso; 
				$("#requerido_"+id).val(montod.toFixed(decimales));
				$("#requerido_"+id).css('color','green');
				$("#requerido_"+id).css('font-weight','bold');
				$("#requerido_"+id).attr("readonly", "readonly");
				$("#requerido_"+id+'_val').val(nformat(montod,2));
			}

			//pintafalta();
			calculatotal();
			//totalsfpa();
//console.log('fin sfpatipo succes ');
		}
	});
		
	return true;
}

//Totaliza el monto por pagar
function apagar(){
	var pago   = 0;
	var igtf   = 0;
	var moneda = '';
	var ind    = 0;
	var monto  = 0;
	var tmonto = 0;
	var i
	$.each($('input[id^="itmonto_"]'), function() {
		pos = this.id.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
		    monto  = Number($(this).val());
		    if(isNaN(monto)){ monto=0;}
			tmonto += monto;
		}
	});
	$('#format_totali').text(nformat(totalgg+tigtf,2));
	pago = tmonto; //roundNumber(pago,2);
//console.log('apagar() pago='+pago+' IGTF='+tigtf);
	return pago;
}

function faltante(p){
	var totalg = 0;
	var paga   = 0;
	var resto  = 0;
	var monto  = 0;
	var igtf   = 0;
	var pos    = 0;
	var ind    = 0;
	calcuigtf();
	
	totalg = roundNumber(totalgg+tigtf,2); 
	paga   = apagar();
	paga   = roundNumber(paga,2);
	resto  = roundNumber(totalg-paga,2);
	if ( p > 0){  //Ajusta le resto
		//resto = roundNumber(resto*(100+p)/100,2)
	}
console.log('faltante() totalgg='+totalgg+' totalg:'+totalg+' tigtf='+tigtf+' paga:'+paga+' resto:'+resto);
	return resto;
}

function calcuigtf(){
	var arr = $('input[name^="itmonto_"]');
	var p   = 0;
	var i   = 0;
	tigtf = 0;
	$.each(arr, function() {
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
			monto  = $("#itmonto_"+ind).val();
			if ( isNaN(monto) )
				{monto = 0;}
			else
				{monto = Number(monto);}
				
			p = $("#percep_"+ind).val();
			if ( isNaN(p) )
				{p = 0;}
			else
				{p = Number(p);}

			tigtf  += caligtf( monto, p);
		}
	});
	tigtf = roundNumber(tigtf,2);
//console.log('calcuigtf()  totalgg='+totalgg+' tigtf='+tigtf);
	return tigtf;
}


function calculatotal(){
//console.log('calculatotal() ');
	var arr = $('input[name^="itmonto_"]');
	var tmonto  = 0;
	var tmontod = 0;
	var	igtf    = 0; 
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
	
	tigtf = 0;
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
			tipo   = $('#tipo_'+ind).val();
			moneda = $('#moneda_'+ind).val();

			monto  = $('#itmonto_'+ind).val();
			if ( isNaN(monto) )
				{monto = 0;}
			else
				{monto = Number(monto);}
	
			percep  = $('#percep_'+ind).val();
			if ( isNaN(percep) )
				{percep = 0;}
			else
				{percep = Number(percep);}
				
			igtf = caligtf( monto, percep );

			$('#igtf_'+ind).val(igtf);
			$('#igtf_'+ind+'_val').html('<b>'+nformat(igtf,2)+'</b>');

			tigtf  += igtf;
		}
	});
//console.log('calculatotal() tigtf='+tigtf);
	totalg = totalgg+tigtf; 
	$("#totalg").val(totalg);
	$("#totalp").text(nformat(totalg,2));
	$("#igtf").text(nformat(tigtf,2));
//console.log('calculatota() totalg='.totalg);

	return totalg;
}


function fconsulta(transac){
	window.open('<?php echo site_url('ventas/sfac/dataedit/show'); ?>/'+transac, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}

function aboret(id,valor){
	$('#abono_'+id).val(valor);
}

function montodivchan(id){
	sfpabolivar(id);
}


function sfpabolivar(id){
//console.log('sfpabolivar');
	var decimales  = <?php echo $decimales; ?>;
	var tasadolar  = tasad;
	var tasaeuro   = tasae;
	var tasapeso   = tasap;
	var lmonto     = '#itmonto_';
	var lmontod    = '#montodiv_';

	id   = id.toString();
	tipo = $("#tipo_"+id).val();

	lmonto  = lmonto+id;
	lmontod = lmontod+id;
	
	moneda = $("#moneda_"+id).val();
	percep = $("#percep_"+id).val();
	
	if(isNaN(percep) ){
		percep = 0;
	}else{
		percep = Number(percep);
	}
	
	var monto   = 0;
	var montod  = $(lmontod).val();
	var totalgv = $("#totalg_val").text();
	var montoe	= 0;
	var n		= 0;

//console.log('sfpabolivar  montod='+montod+'  ');

	if(moneda=='VES'){
		monto = montod;
		$(lmonto).val(monto);
		$(lmontod).val(monto);
		$('#igtf_'+id).val(0.00);
		$('#igtf_'+id+'_val').html('0.00');
		$("#percep_"+id).val(0.00);
	}

	if(moneda=='USD'){
		monto = montod*tasadolar;
		igtf  = caligtf( monto, percep); 
		$(lmonto).val(monto.toFixed(2));
		$('#igtf_'+id).val(igtf);
		$('#igtf_'+id+'_val').html('0.00');

//console.log('sfpabolivar  monto='+monto+'  m='+moneda+' p='+percep+' i='+igtf);
	}

	if(moneda=='EUR'){
		monto = montod*tasaeuro;
		igtf     = caligtf( monto, percep); 
		$(lmonto).val(monto.toFixed(2));
	}

	if(moneda=='COP'){
		monto = montod/tasapeso;
		igtf  = caligtf( monto, percep); 
		$(lmonto).val(monto.toFixed(2));
	}

	//Monto acumulado en Bs
	for (var i = 0; i < 10; i++) {
		n = Number($('#itmonto_'+i).val());
		if(n > 0) montoe = n+montoe;
	}
	calculatotal();
	//pintafalta()
}

function caligtf( m, p){
	var i = 0;
	var tipo=$('#tipo_doc').val();
	m = roundNumber(m,2);
	if ( m == 0 || p == 0){
		return 0;
	}

	if(tipo=='AN'){
		i = roundNumber(m*p/100,2);
	} else {
		if ( m > totalgg){
			i = roundNumber(totalgg*p/100,2);
		} else {
			i = roundNumber(m*p/100,2);
		}
	}
console.log('caligtf( m='+m+' p='+p+') i='+i+'  totalgg='+totalgg);
	return i;
}

function pigtf(){
console.log('pigtf');
	var htm = <?php echo $sfpa_campos; ?>;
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

	$("#monto_"+can).val(roundNumber(suma,2));

	arri  = $('input[name^="itmonto_"]');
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
	monto  = $("#totalg_val").text();
	totalg = monto.replace(/,/g, '.');
	totalg = Number(totalg);

	$('#format_monto').text(nformat(totalg+suma1,2));
	$('#format_montoe').text(nformat(0,decimales));
	$('#format_montod').text(nformat(0,decimales));
	$('#format_montop').text(nformat(0,decimales));
	$('#tipo_'+can).val('PI');
	$('#moneda_'+can).val('VES');
	$('#itmonto_'+can).val(-tigtf);
}

function abr_todos(){
	//console.log('entra a abr_todos');
	var arr  = $('input[name^="abono_"]');
	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if( pos > 0 ){
			$(this).focus();
		}
	});
}

</script>
<?php
}

echo $title;

$pmarcat = $jqadd='';
$fdesde  = $this->input->post('desde');
$fhasta  = $this->input->post('hasta');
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
		<td><span id='trcodigo'  ><?php echo $form->codigo->label;  ?><?php echo $form->codigo->output;   ?></span></td>
		<td><span id='trvende'   ><?php echo $form->vendedor->label;?><?php echo $form->vendedor->output; ?></span></td>
		<td><span id='trsucursal'><?php echo $form->sucursal->label;?><?php echo $form->sucursal->output; ?></span></td>
		<td><span id='trdepto'   ><?php echo $form->depto->label;   ?><?php echo $form->depto->output;    ?></span></td>

<?php
	if($this->datasis->traevalor('CCLI1FECHA') != 'S'){ ?>
		<td><?php echo $form->fecdoc->label;    ?></td>
		<td><?php echo $form->fecdoc->output;   ?></td>
<?php } 
//		<!--td style="text-align:center">< ?php echo $form->moneref->output; ? ></td-->
?>

	</tr>
</table>
<?php if($cana>0){ ?>
<table width='100%' align='center' id='aplefectos'>
	<col>
	<col class="colbg1">
	<col class="colbg1">
	<col class="colbg1">
	<col class="colbg2">
	<col>
	<col>
	<thead>
		<tr>
			<td                class="littletableheaderdet" width='70'><b>Documento</b></td>
			<td align="center" class="littletableheaderdet" width='70'><b>Vence</b></td>
			<td align="center" class="littletableheaderdet" width='40'><b>Dias</b></td>
			<td align="center" class="littletableheaderdet" width='40'><b>Gestion</b></td>
			<td align="center" class="littletableheaderdet"><b>Monto</b></td>
			<td align="center" class="littletableheaderdet"><b>Saldo</b></td>
			<td align="center" class="littletableheaderdet"><b>Abonar</b>
				<a href='#' onclick="abr_todos();" title='Abonar Todos'><?php echo img(array('src' =>'images/circuloverde.png', 'height' => 15, 'alt'=>'Abonar Todos', 'title' => 'Abonar Todos', 'border'=>'0')); ?>
			</td>
			<td align="center" class="littletableheaderdet" style='background-color: teal'><b>Monto $</b></td>
			<td align="center" class="littletableheaderdet" style='background-color: teal'><b>Saldo $</b></td>
			<!--td align="right"  class="littletableheaderdet" style='background-color: #2e86c1'><b id='ppagotit'  title='Descuento pronto pago'>Dec. Pronto Pago</b></td-->
			<td align="right"  class="littletableheaderdet" style='background-color: teal'><b id='cambiotit' title='Diferencia en cambio'>Dif.Cambio</b></td>
		</tr>
	</thead>
	<tbody>
	<?php
	for($i=0;$i<$cana;$i++) {
		$it_tipo_doc = "tipo_doc_${i}";
		$it_numero   = "numero_${i}";
		$it_fecha    = "fecha_${i}";
		$it_dias     = "dias_${i}";
		$it_gestion  = "gestion_${i}";
		$it_monto    = "monto_${i}";
		$it_abono    = "abono_${i}";
		$it_saldo    = "saldo_${i}";
		$it_ppago    = "ppago_${i}";
		$it_cambio   = "itcambio_${i}";
		$it_montod   = "montod_${i}";
		$it_saldod   = "saldod_${i}";

		$link = '';
		if($arr_parr[$i]['sfacid']>0){
			$link = "onclick='fconsulta(".$arr_parr[$i]['sfacid'].")' style='cursor: pointer;'";
		}
	?>
	<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
		<td <?php echo $link; ?>><?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		<td align="center"><?php echo $form->$it_fecha->output; ?></td>
		<td align="center"><?php echo $form->$it_dias->output; ?></td>
		<td align="center"><?php echo $form->$it_gestion->output; ?></td>
		<td align="right" ><?php echo $form->$it_monto->output; ?></td>
		<td align="right" ><?php echo $form->$it_saldo->output; ?></td>
		<td align="right" ><?php
			if($arr_parr[$i]['saldonoret']>0){
				echo image('list-add.png', 'Abonar sin retenci&oacute;n', array('id'=>'aboret_'.$i ,'style'=>'width:12px;cursor:pointer','onClick'=>'aboret('.$i.','.$arr_parr[$i]['saldonoret'].')' )).' ';
			}
			echo $form->$it_abono->output;
		?></td>
		<!--td align="right"><?php echo $form->$it_ppago->output;  ?></td-->
		<td align="right" ><?php echo $form->$it_montod->output; ?></td>
		<td align="right" ><?php echo $form->$it_saldod->output; ?></td>
		<td align="right"><?php echo $form->$it_cambio->output; ?></td>
	</tr>
	<?php
		if(strlen($arr_parr[$i]['nromanual'])) $jqadd="$('#numero_${i}_val').text('".addslashes($arr_parr[$i]['nromanual'])."'); $('#numero_${i}_val').css('color','#B43104');";
	} ?>
	</tbody>
</table>

<table style='width:100%;border:1px solid #BFBFBF;' align='center'>
	<tr>
		<td align="right" style='font-size: 1.4em;'><b>Totales:</b></td>
		<td align="right" style='font-size: 1.4em;font-weight: bold;width:20%'>Bs:<?php echo $form->monto->output; ?></td>
		<td align="right" style='font-size: 1.4em;width:30%;color:green;'><b>$: <?php echo $form->montod->output; ?></b></td>
	<tr>
		<td align="right" style='font-size: 1.4em;'><b>Percepcion IGTF:</b></td>
		<td align="right" style='font-size: 1.4em;font-weight: bold;'>Bs:<span id='igtf'>0.00</span></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td align="right" style='font-size: 1.4em;'><b>Monto + Percepcion:</b></td>
		<td align="right" style='font-size: 1.4em;font-weight: bold;'>Bs.<b id='totalp'><?php echo nformat($form->monto->value); ?></b></td>
		<td>&nbsp;</td>
	</tr>
</table>

<?php } ?>

<table style="width:100%;border-collapse:collapse;padding:0px;background: #D7D7D7; ">
	<tr>
		<td style='width:60px;text-align:right;'><b>US Dolar:</b></td>
		<td style='width:50px;text-align:left;' id='tasausd'><b><?php echo nformat($tasa,5); ?></b></td>
		<td style='width:50px;text-align:right;'><b>Euros:</b></td>
		<td style='width:50px;text-align:left;'><b><?php echo nformat($tasae,5); ?></b></td>
		<td style='width:50px;text-align:right;'><b>Pesos:</b></td>
		<td style='width:50px;text-align:left;'><b><?php echo nformat($tasap,5); ?></b></td>
		<td style='text-align:right'><b><?php echo $form->nroex->label; ?></b> <?php echo $form->nroex->output; ?></td>
	</tr>
</table>
<table width='100%' id='aplpago'>
	<tr id='__ITPL__sfpa'>
		<td class="littletableheaderdet">Tipo</td>
		<td class="littletableheaderdet">Mon.</td>
		<td class="littletableheaderdet">Requerido</td>
		<td class="littletableheaderdet" style='cursor: pointer;' title='Aplicar Redondeo' onclick='redondea();'><b>Recibido</b></td>
		<td class="littletableheaderdet">MontoBs</td> 
		<td class="littletableheaderdet" style='cursor: pointer;' title='Aplicar PIGTF' onclick='pigtf();'>P IGTF</td> 
		<td class="littletableheaderdet">N&uacute;mero</td>
		<td class="littletableheaderdet">Banco</td>
		<?php if($form->_status!='show') {?>
			<td class="littletableheaderdet" style='text-align:center'><a href='#' onclick="add_sfpa()" title='Agregar'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar', 'title' => 'Agregar otra forma de pago', 'border'=>'0')); ?></a></td>
		<?php } ?>
	</tr>
	<?php

	for($i=0; $i < $form->max_rel_count['sfpa']; $i++) {
		$tipo      = "tipo_${i}";
		$moneda    = "moneda_${i}";
		$requerido = "requerido_${i}";
		$montodiv  = "montodiv_${i}";
		$monto     = "itmonto_${i}";
		$igtf      = "igtf_${i}";
		$numref    = "numref_${i}";
		$banco     = "banco_${i}";
		$percep    = "percep_${i}";
	?>

	<tr id='tr_sfpa_<?php echo $i; ?>'>
		<td class="littletablerow" nowrap        ><?php echo $form->$tipo->output;      ?></td>
		<td class="littletablerow"               ><?php echo $form->$moneda->output;    ?></td>
		<td class="littletablerow" align="right" ><?php echo $form->$requerido->output; ?></td>
		<td class="littletablerow" align="right" ><?php echo $form->$montodiv->output;  ?></td>
		<td class="littletablerow" align="right" ><?php echo $form->$monto->output;     ?></td>
		<td class="littletablerow" align="right" ><?php echo $form->$igtf->output;      ?></td>
		<td class="littletablerow"               ><?php echo $form->$numref->output;    ?></td>
		<td class="littletablerow"               ><?php echo $form->$banco->output.$form->$percep->output;;     ?></td>
		<?php if($form->_status!='show'){?>
			<td class="littletablerow" style='text-align:center'><a href=# onclick="del_sfpa(<?php echo $i; ?>);return false;"><?php echo img('images/delete.png'); ?></a></td></tr>
		<?php } ?>
	</tr>

	<?php } ?>
	<tr id='__UTPL__sfpa'>
		<td colspan='<?php echo ($form->_status!='show')? 9:8; ?>' class="littletableheaderdet">&nbsp;</td>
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
<?php 
	echo $form_end; 
endif; 

//ob_end_flush();

// Función para eliminar todos los espacios en blanco
function comprimir_pagina($buffer) {
    $busca = array('/\>[^\S ]+/s','/[^\S ]+\</s','/(\s)+/s');
    $reemplaza = array('>','<','\\1');
    return preg_replace($busca, $reemplaza, $buffer);
}

