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
$dbproveed=$this->db->escape($form->cod_prv->value);
$nomprv=$this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed=${dbproveed}");


$vreduiva = $this->datasis->traevalor('REDUIVA');
if($form->getstatus()!='show'){
	//solo cambios campos benefi
	$bmov_campos=$form->template_details('bmov');
	$bmov_scampos  ='<tr id="tr_sfpa_<#i#>">';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['banco']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['moneda']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['tipo_op']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['numche']['field'].'</td>';
	//$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['posdata']['field'].'</td>';
	//$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['benefi']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['mdivisa']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['montobs']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['igtfp']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" align="center">'.$bmov_campos['montoprv']['field'].'</td>';
	$bmov_scampos .='<td class="littletablerow" style=\'text-align:center\'><a href=# onclick="del_sfpa(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';



	$extras	 = 	'<tr id="tr_extra">';
	$extras .=	'<td colspan=3 class="littletablerowth" style="text-align:center;background-color:#42607D;color:#FFFFFF;font-weight:bold;">Beneficiario</td>';
	/*$extras .='<td colspan=2 class="littletablerow" style="text-align:right; background-color:#42607D;color:#FFFFFF;font-weight:bold;" align="center">'.$bmov_campos['benefi']['field'].'</td>';*/
	/*$extras .=	'<td class="littletablerowth" style="text-align:center;background-color:#42607D;color:#FFFFFF;font-weight:bold;" colspan="2" >'.$bmov_campos['benefi']['field'].'</td>';*/
	$extras .='<td class="littletablerowth" style="text-align:center;background-color:#42607D;color:#FFFFFF;font-weight:bold;" colspan="2">'.$form->benefi->output.'</td>';
	$extras .=	'<td class="littletablerowth" style="text-align:right; background-color:#42607D;color:#FFFFFF;font-weight:bold;" id="sum_pagobs"></td>';
	$extras .=	'<td class="littletablerowth" style="text-align:right; background-color:#42607D;color:#FFFFFF;font-weight:bold;" id="sum_igtfp"></td>';
	$extras .=	'<td class="littletablerowth" style="text-align:right; background-color:#42607D;color:#FFFFFF;font-weight:bold;" id="sum_abonoprov"></td></tr>';
	$bmov_campos=$form->js_escape($bmov_scampos);
	$bene = $form->js_escape($bene);
	$extra 	 = $form->js_escape($extras);
?>
<script type="text/javascript">
var objivas   = <?php echo $json_ivas;  ?>;
var objptasa  = <?php echo $json_ptasa; ?>;
var bene  	  = <?php echo $bene; ?>;
var tasadolar = Number($('#tasaaplica').val());
var tasaeuro  = Number($('#tasaaplicae').val());
var tasapeso  = Number($('#tasaaplicap').val());
var sfpa_cont=<?php echo $form->max_rel_count['bmov'];?>;
$(function(){
	contribuy();

	$("#montobs").attr("readonly", "readonly");
	$("#igtfp").attr("readonly", "readonly");
	$("#montoprv").attr("readonly", "readonly");
	$("#moneda").attr("readonly", "readonly");

	$(".inputnum").numeric(".");
/*
	$('input[name^="abono_"]').keyup(function(){
		totaliza();
	});
*/
	$('input[name^="abono_"]').focusout(function(){
		totaliza();
	});

	$('form').submit(function() {
		var r=confirm("Confirma guardar las transacciones?");
		return r;
	});

	$('#fecha').datepicker({  dateFormat: 'dd/mm/yy' });
	$('#fecapl').datepicker({ dateFormat: 'dd/mm/yy' });
	$('#posdata').datepicker({dateFormat: 'dd/mm/yy' });

	$('#montasa'  ).focus(function (){ invasdif('montasa','tasa'     ,Number($('#ptasa'     ).val())/100); });
	$('#monredu'  ).focus(function (){ invasdif('monredu','reducida' ,Number($('#preducida' ).val())/100); });
	$('#monadic'  ).focus(function (){ invasdif('monadic','sobretasa',Number($('#padicional').val())/100); });
	$('#tasa'     ).focus(function (){ invasdif('montasa','tasa'     ,Number($('#ptasa'     ).val())/100); });
	$('#reducida' ).focus(function (){ invasdif('monredu','reducida' ,Number($('#preducida' ).val())/100); });
	$('#sobretasa').focus(function (){ invasdif('monadic','sobretasa',Number($('#padicional').val())/100); });
	$('#exento'   ).focus(function (){ invasdif('exento' ,'E'        ,0);     });

	$('#montasa').keyup(function (){
		var ptasa = Number($('#ptasa').val())/100;
		var base  = Number($('#montasa').val());
		$('#tasa').val(roundNumber(base*ptasa,2));

		<?php if($vreduiva=='S'){ ?>
		var reduiva   = Number($('#reduiva').val());
		var rebamonto = roundNumber(base*reduiva/100,2);
		$('#rebamonto').val(rebamonto);
		$('#rebamonto_val').text(nformat(rebamonto,2));
		<?php } ?>
		calretiva();
	});

	$('#monredu').keyup(function (){
		var ptasa = Number($("#preducida").val())/100;
		var base  = Number($('#monredu').val());
		$('#reducida').val(roundNumber(base*ptasa,2));
		calretiva();
	});

	$('#monadic').keyup(function (){
		var ptasa = Number($("#padicional").val())/100;
		var base  = Number($('#monadic').val());
		$('#sobretasa').val(roundNumber(base*ptasa,2));
		calretiva();
	});

	$('#tasa').keyup(function (){
		var ptasa    = Number($("#ptasa").val())/100;
		var impuesto = Number($('#tasa').val());
		$('#montasa').val(roundNumber(impuesto*ptasa,2));

		<?php if($vreduiva=='S'){ ?>
		var reduiva   = Number($('#reduiva').val());
		var rebamonto = roundNumber(base*reduiva/100,2);
		$('#rebamonto').val(rebamonto);
		$('#rebamonto_val').text(nformat(rebamonto,2));
		<?php } ?>
		calretiva();
	});

	$('#reducida').keyup(function (){
		var ptasa    = Number($("#preducida").val())/100;
		var impuesto = Number($('#reducida').val());
		$('#monredu').val(roundNumber(impuesto*ptasa,2));
		calretiva();
	});

	$('#sobretasa').keyup(function (){
		var ptasa    = Number($("#padiciona").val())/100;
		var impuesto = Number($('#sobretasa').val());
		$('#monadic').val(roundNumber(impuesto*ptasa,2));
		calretiva();
	});

	var arr = $('input[id^="banco_"]');
	if(arr.length<=0){
		add_sfpa();
	}

	chtipodoc();
	totaliza();
});

function marcariva(){
	var arr  = $('input[name^="riva_"]');
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind   = this.name.substring(pos+1);
			val   = this.value;
			if(val=='N'){
				$('#tr_itccli_'+ind).css('background-color', '#FFFF28');
				$('#tr_itccli_'+ind).attr('title', 'No se le realizo retención');
			}else if(val=='V'){
				$('#tr_itccli_'+ind).css('background-color', '#FFCF62');
				$('#tr_itccli_'+ind).attr('title', 'Período vencido para devolver retención');
			}else{
				$('#tr_itccli_'+ind).css('background-color',  'transparent');
			}
		}
	});
}

function desmarcariva(){
	var arr  = $('input[name^="riva_"]');
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind   = this.name.substring(pos+1);
			$('#tr_itccli_'+ind).css('background-color', 'transparent');
			$('#tr_itccli_'+ind).removeAttr('title');
		}
	});
}

function calretiva(){
	var montasa   = Number($('#montasa'  ).val());
	var monredu   = Number($('#monredu'  ).val());
	var monadic   = Number($('#monadic'  ).val());
	var tasa      = Number($('#tasa'     ).val());
	var reducida  = Number($('#reducida' ).val());
	var sobretasa = Number($('#sobretasa').val());
	var noret     = 0;
	var tasatot   = 0;

	var arr  = $('input[name^="riva_"]');
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind  = this.name.substring(pos+1);
			val  = this.value;
			i    = parseInt(ind);
			num  = Number($('#abono_'+ind).val());
			monto= Number($('#monto_'+ind).val());

			if(val=='N' || val=='V'){
				noret = noret+num*objivas[i].tasa     /monto;
				noret = noret+num*objivas[i].reducida /monto;
				noret = noret+num*objivas[i].sobretasa/monto;
			}
		}
	});

	if(noret>=tasa+reducida+sobretasa){
		tasatot=0;
	}else{
		tasatot=tasa+reducida+sobretasa-noret;
	}

	<?php if($vreduiva=='S'){ ?>
	var rebamonto = Number($('#rebamonto').val());
	<?php }else{ ?>
	var rebamonto = 0;
	<?php } ?>

	$('#reteiva').val(roundNumber((tasatot-rebamonto)*<?php echo $por_rete; ?>,2));
}

function invasdif(base,iva,ptasa){
	var total     = Number($('#monto').val());
	var exento    = Number($('#exento').val());
	var sobretasa = Number($('#sobretasa').val());
	var reducida  = Number($('#reducida').val());
	var tasa      = Number($('#tasa').val());
	var monadic   = Number($('#monadic').val());
	var monredu   = Number($('#monredu').val());
	var montasa   = Number($('#montasa').val());
	var basactual = Number($('#'+base).val());
	var ivaactual = Number($('#'+iva).val());
	if(isNaN(exento   )) exento   =0;
	if(isNaN(sobretasa)) sobretasa=0;
	if(isNaN(reducida )) reducida =0;
	if(isNaN(tasa     )) tasa     =0;
	if(isNaN(monadic  )) monadic  =0;
	if(isNaN(monredu  )) monredu  =0;
	if(isNaN(montasa  )) montasa  =0;
	if(isNaN(ptasa    )) ptasa    =0;
	if(isNaN(basactual)) basactual=0;
	if(isNaN(ivaactual)) ivaactual=0;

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
	var diff  = total-itota;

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

	calretiva();
}

function chtipodoc(){
	var tipo=$('#tipo_doc').val();
	if(tipo=='NC'){
		$('#aplefectos').show();
		$('#aplpago').hide();
		/*$('input[name^="ppago_"]').val('');
		$('input[name^="ppago_"]').hide('');
		$('#ppagotit').hide(); */
		$('#monto_val').show();
		$('#monto').attr('type','hidden');
		$('#trdpto').hide();
		$('#trnd').show();
		$('#ncadic').show();
		$('#fpago').hide();
		$('#trnd2').show();
		$('img[id^="btnab_"]').hide();
		$('#endivisas').show();
		$('#difcambios1').show();
		$('#difcambios2').show();
		calretiva();
		marcariva();
	}else if(tipo=='AN'){
		$('#aplefectos').hide();
		$('input[name^="abono_"]').val("");
		/*$('input[name^="ppago_"]').val("");*/
		$('#aplpago').show();
		$('#monto_val').hide();
		/*$('#monto').attr('type','text');*/
		$('#monto').attr('type','hidden');
		$('#trdpto').show();
		$('#trnd').hide();
		$('#ncadic').hide();
		$('#fpago').show();
		$('#trnd2').hide();
		$('img[id^="btnab_"]').hide();
		$('#fecapl').val('<?php echo dbdate_to_human(date('Y-m-d')); ?>');
		$('#endivisas').hide();
		$('#difcambios1').hide();
		$('#difcambios2').hide();
		/*totaliza();*/
		desmarcariva();
	}else{
		$('#aplefectos').show();
		$('#aplpago').show();
		/*$('input[name^="ppago_"]').show('');
		$('#ppagotit').show();*/
		$('#monto_val').show();
		$('#monto').attr('type','hidden');
		$('#trdpto').hide();
		$('#trnd').hide();
		$('#ncadic').hide();
		$('#fpago').show();
		$('#trnd2').hide();
		$('img[id^="btnab_"]').show();
		$('#fecapl').val('<?php echo dbdate_to_human(date('Y-m-d')); ?>');
		$('#endivisas').show();
		$('#difcambios1').show();
		$('#difcambios2').show();
		desmarcariva();
	}
	totaliza();
}

function totaliza(id){
	/*console.log('entra a totaliza');*/
	if(id==undefined)id=0;
	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var montoval = 	Number($('#monto_val').val());
	var montousd = 	Number($('#montousd').val());
	var montoeur = 	Number($('#montoeur').val());
	var montope = 	Number($('#montope').val());
	var mobusca  = $("#moneda_"+id).val();
	var spigtf 	 = Number($('#spigtf_val').val());

	if(mobusca=='VES' || mobusca=='USD' || mobusca===''){
		var tasad = tasadolar;
	}
	if(mobusca=='EUR'){
		var tasad = tasaeuro;
	}
	if(mobusca=='COP'){
		var tasad = tasapeso;
	}
	var dif 	 = $('#aplicadfic').val();
	var dolarhoy = 0;
	var sumdifer = 0;
	var sumdolar = 0;
	var sumabono = 0;
	var sumdifer = 0;
	var itcambio = 0;
	var tipo=$('#tipo_doc').val();
	if(tipo=='AN'){
		return true;
	}
	var stota =0;
	var sppago=0;
	var i=0;
	var montasa  =0;
	var monredu  =0;
	var monadic  =0;
	var tasa     =0;
	var reducida =0;
	var sobretasa=0;
	var exento   =0;
	var reduiva  =-1;
	var rebamonto=0;
	var abonod=0;
	var arr  = $('input[name^="abono_"]');
	var mascara= "PAGA ";

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){

			ind     = this.name.substring(pos+1);
			i       = parseInt(ind);
			num     = Number(this.value);
			ppago   = 0;
			monto   = Number($('#monto_'+ind).val());
			abono   = Number($('#abono_'+ind).val());
			tipo_doc= $('#tipo_doc_'+ind).val();
			numero  = $('#numero_'+ind).val();


			itcambio= Number($('#itcambio_'+ind).val());
			dolarhoy= Number($('#dolardoc_'+ind).val());
			if(mobusca!='COP'){
				sumdolar= sumdolar+((abono)/dolarhoy);
			}else{
				sumdolar= sumdolar+((abono)*dolarhoy);
			}


			sumabono=sumabono+abono;
			sumdifer=sumdifer+itcambio;

			if(!isNaN(num) && num>0){
				mascara= mascara+tipo_doc+numero+', ';

				<?php if($vreduiva=='S'){ ?>
				if(tipo=='NC'){
					if(reduiva<0){
						reduiva = objivas[i].reduiva;
						$('#reduiva').val(reduiva);
						$('#reduiva_val').text(snformat(reduiva,2));
					}
					if(reduiva-objivas[i].reduiva != 0){
						$('#'+nom).val('');
						return;
					}
				}
				<?php } ?>

				montasa  = montasa  +(num*objivas[i].montasa  /monto);
				monredu  = monredu  +(num*objivas[i].monredu  /monto);
				monadic  = monadic  +(num*objivas[i].monadic  /monto);
				tasa     = tasa     +(num*objivas[i].tasa     /monto);
				reducida = reducida +(num*objivas[i].reducida /monto);
				sobretasa= sobretasa+(num*objivas[i].sobretasa/monto);
				exento   = exento   +(num*objivas[i].exento   /monto);

				stota += num;
				if(!isNaN(ppago)){
					sppago += ppago;
				}
			}else{
				this.value='';
			}

		}
	});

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

	<?php if($por_rete>=0){ ?>
	if(tipo=='NC'){
		calretiva();
	}
	<?php } ?>

	$('#monto').val(roundNumber(sumdifer+(stota-sppago)+spigtf ,2));
	$('#monto_val').text(nformat(sumdifer+(stota-sppago)+spigtf,2));

	var canaformac = canaformacalculo();
	var mont 	  = Number($('#monto').val());
	var montousd  = Number($('#montousd').val());
	var contri    = $('#contribuyente').val();

	if(mont>0){
		$('#totaldolares').text(nformat(mont/tasadolar, 2));
	}else{
		$('#totaldolares').text();
	}
	if(canaformac == 1){
		if(mobusca == 'USD'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago)+sumdifer+spigtf)/tasad ,2));
			$('#moneda_'+id).css('background-color','#DAE7E0');
			$('#mdivisa_'+id).css('background-color','#DAE7E0');
		}
		if(mobusca == 'EUR'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago)+sumdifer+spigtf)/tasad ,2));
			$('#moneda_'+id).css('background-color','#D9EAF4');
			$('#mdivisa_'+id).css('background-color','#D9EAF4');
		}
		if(mobusca != 'USD' && mobusca != 'COP' && mobusca != 'EUR'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago)+sumdifer+spigtf) ,2));
			$('#moneda_'+id).css('background-color','#FFFFFF');
			$('#mdivisa_'+id).css('background-color','#FFFFFF');
		}
		if(mobusca == 'COP'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago)+sumdifer+spigtf)*tasad ,2));
			$('#moneda_'+id).css('background-color','#EAE2D5');
			$('#mdivisa_'+id).css('background-color','#EAE2D5');
		}

		if(mobusca=='USD' && contri=='S'){
			$('#mdivisa_'+id ).val(roundNumber((montousd),2));
			$('#igtfp_'+id).val(roundNumber(((montousd*tasad)*3/100),2));
		}
		if(mobusca=='EUR' && contri=='S'){
			$('#mdivisa_'+id).val(roundNumber((montoeur),2));
			$('#igtfp_'+id).val(roundNumber(((montoeur*tasaeuro)*3/100),2));
		}
		if(mobusca=='COP' && contri=='S'){
			$('#mdivisa_'+id).val(roundNumber((montope),2));
			$('#igtfp_'+id).val(roundNumber(((montope/tasapeso)*3/100),2));
		}
	}else{
		stota = $('#mdivisa_'+id).val();
		if(mobusca == 'USD'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago))/tasad ,2));
			$('#moneda_'+id).css('background-color','#DAE7E0');
			$('#mdivisa_'+id).css('background-color','#DAE7E0');
		}
		if(mobusca == 'EUR'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago))/tasad ,2));
			$('#moneda_'+id).css('background-color','#D9EAF4');
			$('#mdivisa_'+id).css('background-color','#D9EAF4');
		}
		if(mobusca != 'USD' && mobusca != 'COP' && mobusca != 'EUR'){
			$('#moneda_'+id).css('background-color','#FFFFFF');
			$('#mdivisa_'+id).css('background-color','#FFFFFF');
		}
		if(mobusca == 'COP'){
			$('#mdivisa_'+id).val(roundNumber(((stota-sppago))*tasad ,2));
			$('#moneda_'+id).css('background-color','#EAE2D5');
			$('#mdivisa_'+id).css('background-color','#EAE2D5');
		}
		var sum = 0;
		if(mobusca=='USD' && contri=='S'){
			mdivisaa = Number($('#mdivisa_'+ind).val());
		}
	}
	$('#mtotal').text(nformat(sumabono,2));
	$('#mdifer').text(nformat(sumdifer,2));

	if(stota>0){
		$('#observa1').val(mascara);
	}else{
		$('#observa1').val('');
	}
	igtf2(id);
	totaformap();
	pagobs();
	escribe(id);
}

//Totaliza formas de pago
function totaformap(){
	/*console.log('entra a totaformap');*/
	var arr 		 = $('input[name^="mdivisa_"]');
	var montopago 	 = 0;
	var pagobs		 = 0;
	var igtfp		 = 0;
	var abonoprov	 = 0;
	var summontopago = 0;
	var sumpagobs	 = 0;
	var sumigtfp	 = 0;
	var sumabonoprov = 0;

	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind     	= this.name.substring(pos+1);
			montopago 	= Number($('#mdivisa_'+ind).val());
			montobs 	= Number($('#montobs_'+ind).val());
			igtfp 		= Number($('#igtfp_'+ind).val());
			montoprv 	= Number($('#montoprv_'+ind).val());
			summontopago 	= summontopago+montopago;
			sumpagobs		= sumpagobs+montobs;
			sumigtfp		= sumigtfp+igtfp;
			sumabonoprov	= sumabonoprov+montoprv;
		}
	});
	$('#benefi').text(bene);
	$('#sum_pagobs').text(nformat(sumpagobs, 2));
	$('#sum_igtfp').text(nformat(sumigtfp, 2));
	$('#sum_abonoprov').text(nformat(sumabonoprov, 2));
	return sumabonoprov-sumigtfp;
}

//Totaliza la cantidad de formas de pago
function canaformacalculo(){
	/*console.log('entra a canaformacalculo');*/
	var arr  = $('input[name^="moneda_"]');
	var cana = 0;
	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			cana = cana+1;
		}
	});
	return cana;
}

//Totaliza el monto por pagar
function apagar(){
	/*console.log('entra a apagar');*/
	var pago=0;
	$.each($('input[id^="montoprv"]'), function() {
		pago+=roundNumber(Number($(this).val()),2);
	});
	if(isNaN(pago)) return 0; else return pago;
}

//aqui cambio para la vista
function pagobs(){
	/*console.log('entra a pagobs');*/
	var arr  = $('input[name^="abono_"]');
	var tasadolar = Number($('#tasaaplica').val());

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			i       = parseInt(ind);
			num     = Number(this.value);
			var abono    = Number($("#abono_"+ind).val());
			var itcambio = Number($("#itcambio_"+ind).val());
			var pagobs   = roundNumber(abono+itcambio,2);
			$("#pagobs_"+ind+"_val").text(nformat(abono+itcambio,2));
			$("#pagousd_"+ind+"_val").text(nformat((pagobs)/tasadolar ,2));
		}
	});
}

//Determina lo que falta por pagar
function faltante(){
	/*console.log('entra a faltante');*/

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
	sumaigtf = sumaigtfp();
	if(sumaigtf > 0){
		return roundNumber(resto+sumaigtf,2);
	}else{
		return roundNumber(resto,2);
	}

}

function sumaigtfp(){
	/*console.log('entra a sumaigtfp');*/
	var arr = $('input[name^="monedaa_"]');
	var sum = 0;

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
			moneda = this.value;
			if(moneda != 'VES'){
				itmonto = Number($('#igtf_'+ind).val());
				sum = sum+itmonto;
			}
		}
	});

	return sum;
}
/*
function totaliza_old(){
	console.log('entra a ');

	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var mobusca  = $("#moneda").val();
	if(mobusca=='VES' || mobusca=='USD' || mobusca===''){
		var tasad = tasadolar;
	}
	if(mobusca=='EUR'){
		var tasad = tasaeuro;
	}
	if(mobusca=='COP'){
		var tasad = tasapeso;
	}
	var dif 	 = $('#aplicadfic').val();
	var dolarhoy = 0;
	var sumdifer = 0;
	var sumdolar = 0;
	var sumabono = 0;
	var sumdifer = 0;
	var itcambio = 0;
	var tipo=$('#tipo_doc').val();
	if(tipo=='AN'){
		return true;
	}
	var stota =0;
	var sppago=0;
	var i=0;
	var montasa  =0;
	var monredu  =0;
	var monadic  =0;
	var tasa     =0;
	var reducida =0;
	var sobretasa=0;
	var exento   =0;
	var reduiva  =-1;
	var rebamonto=0;
	var arr  = $('input[name^="abono_"]');
	var mascara= "PAGA ";

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){

			ind     = this.name.substring(pos+1);
			i       = parseInt(ind);
			num     = Number(this.value);
			ppago   = 0;
			monto   = Number($('#monto_'+ind).val());
			abono   = Number($('#abono_'+ind).val());
			tipo_doc= $('#tipo_doc_'+ind).val();
			numero  = $('#numero_'+ind).val();


			itcambio= Number($('#itcambio_'+ind).val());
			dolarhoy= Number($('#dolardoc_'+ind).val());
			if(mobusca!='COP'){
				sumdolar= sumdolar+((abono)/dolarhoy);
			}else{
				sumdolar= sumdolar+((abono)*dolarhoy);
			}

			sumabono=sumabono+abono;
			sumdifer=sumdifer+itcambio;

			if(!isNaN(num) && num>0){
				mascara= mascara+tipo_doc+numero+', ';

				<?php if($vreduiva=='S'){ ?>
				if(tipo=='NC'){
					if(reduiva<0){
						reduiva = objivas[i].reduiva;
						$('#reduiva').val(reduiva);
						$('#reduiva_val').text(snformat(reduiva,2));
					}
					if(reduiva-objivas[i].reduiva != 0){
						$('#'+nom).val('');
						return;
					}
				}
				<?php } ?>

				montasa  = montasa  +(num*objivas[i].montasa  /monto);
				monredu  = monredu  +(num*objivas[i].monredu  /monto);
				monadic  = monadic  +(num*objivas[i].monadic  /monto);
				tasa     = tasa     +(num*objivas[i].tasa     /monto);
				reducida = reducida +(num*objivas[i].reducida /monto);
				sobretasa= sobretasa+(num*objivas[i].sobretasa/monto);
				exento   = exento   +(num*objivas[i].exento   /monto);

				stota += num;
				if(!isNaN(ppago)){
					sppago += ppago;
				}
			}else{
				this.value='';
			}

		}
	});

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

	<?php if($por_rete>=0){ ?>
	if(tipo=='NC'){
		calretiva();
	}
	<?php } ?>

	$('#monto').val(roundNumber(sumdifer+(stota-sppago) ,2));
	$('#monto_val').text(nformat(sumdifer+(stota-sppago) ,2));

	mdivisa =$('input[id^="mdivisa"]').first();

	if(mobusca == 'USD'){
		$('#totaldolares').text(nformat(((stota-sppago)+sumdifer)/tasadolar ,2));
		mdivisa.val(roundNumber(((stota-sppago)+sumdifer)/tasad ,2));
		$('#moneda').css('background-color','#DAE7E0');
		mdivisa.css('background-color','#DAE7E0');
	}
	if(mobusca == 'EUR'){
		mdivisa.val(roundNumber(((stota-sppago)+sumdifer)/tasad ,2));
		$('#moneda').css('background-color','#D9EAF4');
		mdivisa.css('background-color','#D9EAF4');
	}
	if(mobusca != 'USD' && mobusca != 'COP' && mobusca != 'EUR'){
		$('#totaldolares').text(nformat(((stota-sppago)+sumdifer)/tasadolar ,2));
		mdivisa.val(roundNumber(((stota-sppago)+sumdifer) ,2));
		$('#moneda').css('background-color','#FFFFFF');
		mdivisa.css('background-color','#FFFFFF');
	}
	if(mobusca == 'COP'){
		mdivisa.val(roundNumber(((stota-sppago)+sumdifer)*tasad ,2));
		$('#moneda').css('background-color','#EAE2D5');
		mdivisa.css('background-color','#EAE2D5');
	}

	$('#mtotal').text(nformat(sumabono,2));
	$('#mdifer').text(nformat(sumdifer,2));

	if(stota>0){
		$("#observa1").val(mascara);
	}else{
		$("#observa1").val('');
	}
	igtf();
}
*/
function itsaldo(obj,saldo){
	console.log('entra a itsaldo');
	if(obj.value.length==0){
		obj.value=saldo;
		id = 0;
		totaliza(id);
		pagobs();

	}
}

function itppago(obj,ind){
	/*console.log('entra a itpago');*/
	var monto=0;
	var valor=Number(obj.value);
	var nval=0;

	if(valor==NaN){
		obj.value='0';
	}else if(valor<0){
		monto=Number($('#monto_'+ind).val());
		nval=monto*valor*-1/100;
		obj.value=roundNumber(nval,2);
		totaliza();
	}
}

function chapltasa(){
	/*console.log('entra a chaptasa');*/
	var ind = $("#apltasa option:selected").index();
	$('#ptasa'     ).val(roundNumber(objptasa[ind][0],2));
	$('#preducida' ).val(roundNumber(objptasa[ind][1],2));
	$('#padicional').val(roundNumber(objptasa[ind][2],2));
	$('#ptasa_val'     ).text(nformat(objptasa[ind][0],2));
	$('#preducida_val' ).text(nformat(objptasa[ind][1],2));
	$('#padicional_val').text(nformat(objptasa[ind][2],2));

	var base = 0;
	var general  = Number($('#montasa').val())+Number($('#tasa').val());
	var reducido = Number($('#monredu').val())+Number($('#reducida').val());
	var adicional= Number($('#monadic').val())+Number($('#sobretasa').val());

	base = roundNumber(general*100/(100+objptasa[ind][0]),2);
	$('#montasa').val(base);
	$('#tasa').val(roundNumber(general-base,2));

	base = roundNumber(reducido*100/(100+objptasa[ind][1]),2);
	$('#monredu').val(base);
	$('#reducida').val(roundNumber(reducido-base,2));

	base = roundNumber(adicional*100/(100+objptasa[ind][2]),2);
	$('#monadic').val(base);
	$('#sobretasa').val(roundNumber(adicional-base,2));

}

function abr_todos(){
	console.log('entra a abr_todos');
	var arr  = $('input[name^="abono_"]');

	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		console.log('nombre '+nom);
		if( pos > 0 ){
			$(this).focus();
		}
	});
}

function abodes(id,valor){
	/*console.log('entra a abodes');*/
	$('#abono_'+id).val(valor);
}

function contribuy(){
	var cod_prv = $('#cod_prv').val();
	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprvtipo'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'cod_prv': cod_prv},
		success: function(data){
		if(data.tipo == 'E'){
				$('#contribuyente').text('Especial');
				$("#contribuyente").val('E');
				$('#igtfps').hide();

			}else if(data.tipo=='N' ||  data.tipo=='C'){
				$('#contribuyente').text('No Aplica IGTF');
				$('#contribuyente').val('N');
				$('#igtfps').hide();

			}else{
				$('#contribuyente').text('Sobre Pago');
				$('#contribuyente').val('S');
				$('#igtfps').show();

			}
		}
	});
}

function condicion(){
	var cod_prv = $('#cod_prv').val();
	var tipo 	= $('#contribuyente').text();

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprvtipocambia'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'cod_prv': cod_prv},
		success: function(data){
			nuevo = data.nuevo;
			if(nuevo == 'E'){
				$('#contribuyente').text('Especial');
				$("#contribuyente").val('E');
				/*$('#sobrepago').text('Sobre Pago');*/
				$('#igtfps').hide();

			}else if(nuevo=='N'){
				$('#contribuyente').text('No Aplica IGTF');
				$("#contribuyente").val('N');
				/*$('#sobrepago').text('Percep');*/
				$('#igtfps').hide();


			}else{
				$('#contribuyente').text('Sobre Pago');
				$("#contribuyente").val('S');
				$('#igtfps').show();
			}
		}
	});
	totaliza();
}

function pagosobre(){
	/*console.log('entra a pagosobre');*/
	var cod_prv = $('#cod_prv').val();
	var tipo 	= $('#contribuyente').text();
	var pago = $('#sobrepago').text();
	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprvpagocambia'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'cod_prv': cod_prv},
		success: function(data){
			nuevo = data.nuevo;
			if(nuevo == 'E'){
				$('#sobrepago').text('Especial Sobre Pago');
				$('#igtfps').show();
			}else{
				$('#sobrepago').text('No Aplica IGTF');
			}
		}
	});
	totaliza();
}
function bancos(id){
	/*console.log('entra a bancos');*/
	id = id.toString();
	var banco    = $('#banco_'+id).val();
	var respusta = "";
	var moneda   = "";
	var tipo     = "";
	var cheque   = "";
	var tasa     = 0;
	var monto    = $("#monto").val();
	var canabanc = 0;

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprmbanco'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'banco': banco},
		success: function(data){
			respuesta = data.respuesta;
			moneda    = data.moneda;
			tipo      = data.tipo;
			cheque    = data.cheque;
			tasa      = data.tasa;
		
			$('#moneda_'+id).val(moneda);
		
			dolar  = Number($('#totaldolares').text());
			dolar2 = new Intl.NumberFormat("en-IN").format(dolar);
			dolar2 = dolar2.split(',').join('');
			/*$("#mdivisa_"+id).val(dolar2);*/
		
			if(tipo=='K'){
				$("#tipo_op_"+id).empty();
				$('#tipo_op_'+id).append('<option value="ND">Nota de Debito</option>');
				$("#numche_"+id).val(cheque);
				sumanum(banco);
				duplinc(banco,cheque,id);
		
			}else{
				$("#tipo_op_"+id).empty();
				$('#tipo_op_'+id).append('<option value="CH">Cheque</option>');
				$('#tipo_op_'+id).append('<option value="ND">Nota de Debito</option>');
				$("#numche_"+id).val('');
				duplinc2(banco,id);/*para validar aqui*/
			}
			totaliza(id);
		}
	});
}

function sumanum(banco){
	var arr  	= $('input[name^="mdivisa_"]');
	var banc 	= '';
	var sum  	= 0;
	var num  	= 0;
	var moneda 	= '';

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind  	= this.name.substring(pos+1);
			banc 	= $('#banco_'+ind).val();
			num  	= $("#numche_"+ind).val();
			moneda 	= $('#moneda_'+id).val();
			if(banc==banco && moneda!='VES'){
				sum++;
				if(sum>1){
					alert('Ya existe una forma de pago igual');
					del_sfpa(ind);
					/*
					num = Number($("#numche_"+ind).val());
					num = num+1;
					$("#numche_"+id).val(num);
					numizqdivisa(ind,num);
					*/
				}
			}
		}
	});

	return sum;
}

function numizqdivisa(id,num){
	const izq = (num).toString().padStart(5, '0');
	/*console.log('izq '+izq+' num '+num);*/
	$('#numche_'+id).val(izq);

}


/*function duplinc(banco,izq,id){
	var tipo = $('#tipo_op_'+id).val();

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/bmovncdupli'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'nc': izq, 'tipo': tipo},
			success: function(data){
				cananc = data.cananc;
				nuenum = data.nuenum;
				cambios para no repetir proxch
				if(cananc>0){
					alert('El numero de ND: '+izq+' Para el Banco: '+banco+' ya se encuentra registrado, por favor contacte a soporte');
					cana = canaformacalculo();
					$("#numche_"+id).val(nuenum);
					if(cana==1){
						$("#numche_"+id).val('');
					}else{
						del_sfpa(id);
					}
				}
			}
	});
}*/
/*aqui nueva*/
function duplinc(banco,izq,id){
	var tipo = $('#tipo_op_'+id).val();

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/bmovncdupli'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'nc': izq, 'tipo': tipo},
			success: function(data){
				cananc = data.cananc;
				nuenum = data.nuenum;
				tbanco = data.tbanco;
				/*cambios para no repetir proxch*/
				if(cananc>0){
					if(tbanco=='CAJ'){
						$("#numche_"+id).val(nuenum);
					}
					else {
					cana = canaformacalculo();
					if(cana==1){ 
						alert('El numero de ND: '+izq+' Para el Banco: '+banco+' ya se encuentra registrado, por favor verifique el campo');
						$("#numche_"+id).val('');
					}else{
						alert('El numero de ND: '+izq+' Para el Banco: '+banco+' ya se encuentra registrado, por favor verifique el campo');
						del_sfpa(id);
					}
				}
				}
			}
	});
}
/*validacion nueva aqui*/
function duplinc2(banco,num1,id){

	var tipo = $('#tipo_op_'+id).val();
	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/bmovncdupli'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'nc': num1, 'tipo': tipo},
			success: function(data){
				cananc = data.cananc;

				if(cananc>0){
					alert('El numero de ND: '+num1+' Para el Banco: '+banco+' ya se encuentra registrado, por favor verifique el campo');
					cana = canaformacalculo();
					/*$("#numche_"+id).val(nuenum);*/
					if(cana==1){
						$("#numche_"+id).val('');
					}else{
						del_sfpa(id);
					}
				}
			}
	});



}

//Busca la tasa y coloca el monto en dolares
function montodolar(id){
	var tipo_doc 	= $('#tipo_doc').val();

	if(tipo_doc == 'AN'){
		var tasadolar 	= Number($('#tasaaplica').val());
		var tasaeuro  	= Number($('#tasaaplicae').val());
		var tasapeso  	= Number($('#tasaaplicap').val());
		var monto		= Number($('#monto').val());
		var moneda		= $('#moneda_'+id).val();
		var banco		= $('banco').val();

		if(moneda == 'USD'){
			$('#mdivisa_'+id).val(roundNumber(monto/tasadolar, 2));
			$('#moneda_'+id).css('background-color','#DEEBE4');
			$('#mdivisa_'+id).css('background-color','#DEEBE4');
		}
		if(moneda != 'USD' && moneda != 'COP' && moneda != 'EUR'){
			$('#mdivisa_'+id).val(roundNumber(monto, 2));
			$('#moneda_'+id).css('background-color','#FFFFFF');
			$('#mdivisa_'+id).css('background-color','#FFFFFF');
		}
		if(moneda == 'EUR'){
			$('#mdivisa_'+id).val(roundNumber(monto/tasaeuro, 2));
			$('#moneda_'+id).css('background-color','#D9EAF4');
			$('#mdivisa_'+id).css('background-color','#D9EAF4');
		}
		if(moneda == 'COP'){
			$('#mdivisa_'+id).val(roundNumber(monto*tasapeso, 2));
			$('#moneda_'+id).css('background-color','#DDD4C6');
			$('#mdivisa_'+id).css('background-color','#DDD4C6');
		}

		$('#totaldolares').text(roundNumber(monto/tasadolar, 2));

		/*igtf(id);*/
		igtf2(id);
	}
}

//Diferencia en cambio
function itcambio(obj){
	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var tasah = tasadolar;
	if(obj.value.length==0){
		var pos=obj.name.lastIndexOf('_');
		if(pos>0){
			var ind   = obj.name.substring(pos+1);
			var abono = Number($('#abono_'+ind).val());
			var saldo = Number(roundNumber($('#saldod_'+ind).val(),2));
			var tasa  = Number(roundNumber($('#dolardoc_'+ind).val(),2));
			if(tasa==0){
				if(confirm('No existe tasa para el documento, ¿Desea introducir una tasa para el documento?')){
					var origen    = $('#origentasa').text();
					var documento = $('#numero_'+ind).val();
					var introtasa = prompt('Introduzca la tasa a usar para el documento '+documento+':');
					asignatasa(documento,origen,introtasa);
				}else{
					alert('No podra aplicar diferencia en cambio para este documento');
					$('#itcambio_'+ind).val(0);
					$('#itcambio_'+ind).attr('readonly', 'readonly');
					$('#itcambio_'+ind).css('background-color','#000000');
				}

			}else{
				var dolarn= 0;
				var nuevod= 0;
				var difere= 0;
				var difere1= 0;
				var razon  = 0;
				var rmonto = 0;
				var cmonto = 0;
				if(abono>0){
					if(confirm("'Incluir la diferencia en cambio en el monto?'")){
						abono1= abono;

						abonod= abono/tasah;

						saldo = saldo*tasa;
						saldod= saldo/tasa;
						abonado= abonod-saldod;
						abonadod = abonod/saldod*abonado;
						abono = abonod/saldod*saldo;



						if(abono<=saldo){
							$('#abono_'+ind).val(roundNumber(abono,2));

							$('#itcambio_'+ind).val(roundNumber(abono1-abono,2));
							$('#abono_'+ind).css('border','white');
						}else{

							alert('El monto del abono es superior al saldo de la factura');
							$('#abono_'+ind).val('');
							$('#abono_'+ind).css('border','1px solid red');

						}
						totaliza();
					}else{

					dolarn = abono/tasah;
					dolarnh= abono/tasa;
					nuevod = dolarnh-dolarn;
					difere = nuevod*tasah;

					if(isNaN(difere))difere=0;
					$('#itcambio_'+ind).val(roundNumber(difere,2));
					totaliza();
					pagobs();
					}
				}
			}
		}
	}
}

//Asigna tasa al documento
function asignatasa(documento,origen,introtasa){
	var tasa = parseFloat(introtasa);
	if(tasa<=0 || isNaN(tasa) || tasa===''){
		alert('La tasa introducida no es valida');
	}else{
		var procedencia = origen;
		var doc         = documento;
		var codprv      = $('#cod_prv').val();
		$.ajax({
			url: "<?php echo site_url('finanzas/sprm/asignatasa'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'doc':doc, 'procedencia':procedencia, 'tasa':tasa, 'codprv':codprv},
			success: function(data){
				valores = data.valores;
				if(valores=='NO'){
					alert('Ocurrio un problema, favor solicitar soporte');
				}else{
					$('#aplicadfic').focus();
					alert('Tasa aplicada, se reiniciara este modulo, vuelva a entrar de nuevo al mismo');
					location.reload();
				}
			}
		});
	}
}

function itcambioescribe(){
	totaliza();
	pagobs();
}

//Define si usa o no diferencia en cambio
function aplicadifcambio(){
	var dif = $('#aplicadfic').val();
	var arr = $('input[name^="abono_"]');
	if(dif=='S'){
		$.each(arr, function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#itcambio_'+ind).removeAttr('readonly');
				$('#itcambio_'+ind).css('background-color','#FFFFFF');
			}
		});
	}else{
		$.each(arr, function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#itcambio_'+ind).attr('readonly', 'readonly');
				$('#itcambio_'+ind).css('background-color','#000000');
				$('#itcambio_'+ind).val(0);
			}
		});
	}
	totaliza();
}

//Foco en tasa dolar
function focodolar(){
	$('#tasaaplica').select();

}

function fechau(id){
	var fecha  = $('#fecha').val();
	var fechas = $('#fecha_'+id).val();
}

//Clic en fecha
function fechadocu(){
	alert('Nota: Al cambiar la fecha se ajustara la tasa acorde a la misma para la diferencia en cambio, usted puede tambien cambiar dicha tasa manualmente');
	var texto  = $("#fecha").val();
	var fecdoc = texto.split('/').reverse().join('-');

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/tasafechassprm'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'fecha': fecdoc},
		success: function(data){
			dolar = data.dolar;
			euro  = data.euro;
			peso  = data.peso;
			$("#tasaaplica").val(dolar);
			$("#tasaaplicae").val(euro);
			$("#tasaaplicap").val(peso);
		}
	});
}
/*
function igtf(id){
console.log('entra a igtf');
	id = id.toString();
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var mdivisa   	= Number($('#mdivisa_'+id).val());
	var spigtf      = Number($('#spigtf').val());
	var moneda   	= $('#moneda_'+id).val();
	var cod_prv		= $('#cod_prv').val();
	var banco  		= $('#banco_'+id).val();
	var igtfme		= 0;
	var percep		= 0;
	var fiscal		= 0;

	if(moneda != 'VES'){
		$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprmbancoyprv'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'cod_prv': cod_prv},
			success: function(data){
				igtfme = data.igtfme;
				percep = (igtfme/100)+1;
				fiscal = data.fiscal;
			}
		});

		if(moneda == 'USD'){
			if(fiscal == 'E'){
				var total = (((mdivisa*tasadolar)*igtfme)/100)+(mdivisa*tasadolar);
				$('#mdivisa_'+id).val(roundNumber(((mdivisa*igtfme)/100)+mdivisa, 2));
			}else{
				var total = mdivisa*tasadolar;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}
		if(moneda == 'EUR'){
			if(fiscal == 'E'){
				var total = (((mdivisa*tasaeuro)*igtfme)/100)+(mdivisa*tasaeuro);
				$('#mdivisa_'+id).val(roundNumber(((mdivisa*igtfme)/100)+mdivisa, 2));
			}else{
				var total = mdivisa*tasaeuro;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}

		if(moneda == 'COP'){
			if(fiscal == 'E'){
				var total = (((mdivisa/tasapeso)*igtfme)/100)+(mdivisa/tasapeso);
				$('#mdivisa_'+id).val(roundNumber(((mdivisa*igtfme)/100)+mdivisa, 2));
			}else{
				var total = mdivisa*tasapeso;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}

		if(igtfme > 0 && fiscal == 'E'){
			igtfp = (total*igtfme)/100;
			$('#igtfp_'+id).val(roundNumber(igtfp/percep, 2));
			$('#montobs_'+id).val(roundNumber(total, 2));
			$('#montoprv_'+id).val(roundNumber(total-(igtfp/percep), 2));
		}else{
			$('#igtfp').val(roundNumber(0, 2));
			if(moneda == 'USD'){
				$('#montobs_'+id).val(roundNumber(mdivisa*tasadolar, 2));
				$('#montoprv_'+id).val(roundNumber(mdivisa*tasadolar, 2));
			}
			if(moneda == 'EUR'){
				$('#montobs_'+id).val(roundNumber(mdivisa*tasaeuro, 2));
				$('#montoprv_'+id).val(roundNumber(mdivisa*tasaeuro, 2));
			}
			if(moneda == 'COP'){
				$('#montobs_'+id).val(roundNumber(mdivisa/tasapeso, 2));
				$('#montoprv_'+id).val(roundNumber(mdivisa/tasapeso, 2));
			}
		}

		validabanco(id);
	}else{
		$('#igtfp_'+id).val(roundNumber(0, 2));
		$('#montobs_'+id).val(roundNumber(mdivisa, 2));
		$('#montoprv_'+id).val(roundNumber(mdivisa, 2));
	}
}
*/

/* Valida que el banco tenga cuenta IDB relacionada */
function validabanco(id){
	/*console.log('entra a validabanco');*/
	var banco = $('#banco_'+id).val();

	var igtf  = $('#igtfp').val();
	var cuenta= '';

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprmbanco'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco},
		success: function(data){
			cuenta = data.gastoidb;

		}
	});

	if(igtf > 0){
		if(cuenta == null || cuenta === '' || cuenta === undefined){
			alert('El Banco o Caja seleccionada no posee cuenta IGTF relacionada, Indique en el modulo de Bancos la cuenta del IGTF');
			$('#banco').val('');
		}
	}
}

/*funcion para agregar diferencia en montos */
function redondeanormal(){
/*console.log('Entra a redondeanormal');*/
	
	var tipo_doc = $('#tipo_doc').val();
	var htm  = <?php echo $bmov_campos; ?>;
	var htm2 = <?php echo $extra; ?>;
	
	var arr 		 = $('input[name^="montobs_"]');
	var montopago 	 = 0;
	var pagobs		 = 0;
	var igtfp		 = 0;
	var abonoprov	 = 0;
	var moneda       = "";
	var tipo         = "";
	var cheque       = "";
	var summontopago = 0;
	var sumpagobs	 = 0;
	var sumigtfp	 = 0;
	var sumabonoprov = 0;

	var moneda   = "";
	var tipo     = "";
	var cheque   = "";
	var fiscal		= $('#contribuyente').val();
	var monto    = $('#monto').val();

	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);

	var diffn = 0;
	var canform = canaformacalculo();

	if(canform==0){
		$('#fpago').append(htm);
		$('#fpago').append(htm2);
	}else{
		$('#fpago').append(htm);
		$('#tr_extra').remove();
		$('#fpago').append(htm2);
	}

	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind          = this.name.substring(pos+1);
			montobs      = Number($('#montobs_'+ind).val());
			igtfp        = Number($('#igtfp_'+ind).val());
			montoprv 	 = Number($('#montoprv_'+ind).val());
			sumpagobs    = sumpagobs+montobs;
			sumigtfp     = sumigtfp+igtfp;
			sumabonoprov = sumabonoprov+montoprv;
		}
	});

	var montot = 0; 
	if(fiscal=='S'){
		montot = monto-sumigtfp;
		diff   = roundNumber(sumpagobs-sumigtfp-montot,2);
	}else{
		diff = roundNumber(sumpagobs-sumigtfp-monto,2);
	}

	if(diff<0){
		diffn = diff*(-1);
		$('#mdivisa_'+can).val(diffn.toFixed(2));
		$('#montobs_'+can).val(diffn.toFixed(2));
		$('#montoprv_'+can).val(diffn.toFixed(2));
		$('#sum_pagobs').text(nformat(sumpagobs+diffn, 2));
		$('#sum_igtfp').text(nformat(sumigtfp, 2));
		$('#sum_abonoprov').text(nformat(sumabonoprov+diffn, 2));
	}else{
		$('#mdivisa_'+can).val(diff.toFixed(2));
		$('#montobs_'+can).val(diff.toFixed(2));
		$('#montoprv_'+can).val(diff.toFixed(2));
		$('#sum_pagobs').text(nformat(sumpagobs-diff, 2));
		$('#sum_igtfp').text(nformat(sumigtfp, 2));
		$('#sum_abonoprov').text(nformat(sumabonoprov-diff, 2));
	}

	sfpa_cont=sfpa_cont+1;
	$('#banco_'+can).val('DF');
	$('#banco_'+can).val('DF');
	var banco = $('#banco_'+can).val();

	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprmbanco'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'banco': banco},
			success: function(data){
				tipo      = data.tipo;
				cheque    = data.cheque;
				if(diff<0){
					$("#tipo_op_"+can).empty();
					$('#tipo_op_'+can).append('<option value="ND">Nota de Debito</option>');
					$("#numche_"+can).val(cheque);
				}else{
					$("#tipo_op_"+can).empty();
					$('#tipo_op_'+can).append('<option value="NC">Nota de Credito</option>');
					$("#numche_"+can).val(cheque);
				}
			}
	});
	return can;
}

//
function add_sfpa(){
	/*console.log('entra a add_sfpa');*/
	var tipo_doc = $('#tipo_doc').val();
	var htm  = <?php echo $bmov_campos; ?>;
	var htm2 = <?php echo $extra; ?>;
	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	var canform = canaformacalculo();

	if(canform==0){
		$('#fpago').append(htm);
		$('#fpago').append(htm2);
	}else{
		$('#fpago').append(htm);
		$('#tr_extra').remove();
		$('#fpago').append(htm2);
	}

	falta = faltante();
	$('#mdivisa_'+can).val(falta);
	sfpa_cont=sfpa_cont+1;
	totaformap();
	return can;
}

function del_sfpa(id){
	/*console.log('entra a del_sfpa');*/
	cana = canaformacalculo();
	if(cana==1){
		alert('No puede eliminar esta forma de pago');
	}else{
		id = id.toString();
		$('#tr_sfpa_'+id).remove();
		totaformap();
	}
}

/* Borra el numero */
function delnum(id){
	/*console.log('entra a delnum');*/
	var moneda = $('#moneda_'+id).val();
	id = id.toString();
	if(moneda=='VES'){
		$('#numche_'+id).val('');
	}
}

/*llena ceros a la izq del numero */
function numizq(id){
	/*console.log('entra a numizq');*/
	var moneda = $('#moneda_'+id).val();
	var banco  = $('#banco_'+id).val();
	id = id.toString();

	if(moneda=='VES'){
		num= $('#numche_'+id).val();
		izq= num.padStart(12, '0');
		$('#numche_'+id).val(izq);
		duplinc(banco,izq,id)
	}else{
		num1= $('#numche_'+id).val();
		duplinc2(banco,num1,id);/*aqui nueva else*/
	}

}

function numnormal(id){
	/*console.log('entra a numnormal');*/
	var moneda = $('#moneda_'+id).val();
	var banco  = $('#banco_'+id).val();
	id = id.toString();
	if(moneda=='USD'){
		num1= $('#numche_'+id).val();
	}
}

function escribe(id){
	/*console.log('entra en escribe');*/
	id = id.toString();
	var arr         = $('input[name^="montobs_"]');
	var mdivisa     = Number($('#mdivisa_'+id).val());
	var moneda  	= $('#moneda_'+id).val();
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var percep      = 3;
	var percepcion  = (percep/100)+1;
	var cod_prv		= $('#cod_prv').val();
	var montousd    = $('#montousd').val();
	var montoeur    = $('#montoeur').val();
	var montope	    = $('#montope').val();
	var banco  	    = $('#banco_'+id).val();
	var fiscal      = $('#contribuyente').val();
	var sum         = 0; 
	var monto       = Number($('#monto').val());
	var montod      = totaformap();
	var montodd     = 0;
	var canaformac  = canaformacalculo();
	var tipo        = $('#tipo_doc').val();
	var redo        = 0;
	
	if(moneda == 'VES'){
		$('#montobs_'+id).val(mdivisa.toFixed(2));
	}else if(moneda == 'USD'){
		redo = roundNumber(mdivisa*tasadolar,2);
		$('#montobs_'+id).val(redo.toFixed(2));
	}else if(moneda == 'EUR'){
		redo = roundNumber(mdivisa*tasaeuro, 2);
		$('#montobs_'+id).val(redo.toFixed(2));
	}else if(moneda == 'COP'){
		redo = roundNumber(mdivisa/tasapeso, 2);
		$('#montobs_'+id).val(redo.toFixed(2));
	}
	/*mejoras aqui*/ 
		
	if(fiscal=='S'){
		var arr  	= $('input[name^="mdivisa_"]');
		var banc 	= '';
		var sum  	= 0;
		var num  	= 0;
		var moneda 	= '';
		var arr     = $('input[name^="moneda_"]');
		var sum     = 0;
		$.each(arr, function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind    = this.name.substring(pos+1);
				moneda = this.value;
				if(moneda == 'USD'){
					mdivisaa = Number($('#mdivisa_'+ind).val());
					sum = sum+mdivisaa;
					if(sum>montousd){
						alert('El monto tiene que ser igual al declarado');
						if(canaformac==1){
							$('#mdivisa_'+id).val(0);
							escribe(id);
						}else{
							$('#mdivisa_'+id).val(0);	
						}					
					}
				}	
			}
			if(moneda == 'EUR'){
				mdivisaa = Number($('#mdivisa_'+ind).val());
				sum = sum+mdivisaa;
				if(sum>montoeur){
					alert('El monto tiene que ser igual al declarado');
					if(canaformac==1){
						$('#mdivisa_'+id).val(0);
						escribe(id);
					}else{
						$('#mdivisa_'+id).val(0);
					}
				}
			}
			if(moneda == 'COP'){
				mdivisaa = Number($('#mdivisa_'+ind).val());
				sum = sum+mdivisaa;
				if(sum>montope){
					alert('El monto tiene que ser igual al declarado');
					if(canaformac==1){
						$('#mdivisa_'+id).val(0);
						escribe(id);
					}else{
						$('#mdivisa_'+id).val(0);
					}
				}
			}
		});
	}

	igtf2(id);
	totaformap();
	var sumabonoprov=0;
	var sumaigtfp=0;
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     	= this.name.substring(pos+1);
			montoprv 	= Number($('#montoprv_'+ind).val());
			igtfp 		= Number($('#igtfp_'+ind).val());
			banco 		= $('#banco_'+ind).val();
			sumabonoprov	= sumabonoprov+montoprv;
			sumaigtfp 		=sumaigtfp+igtfp;
		}
	});
	if(tipo!='AN'){
		var button = document.getElementById("click");
		button.addEventListener("click", function() {
			$('#diffmsg').hide();
			$('#diffemsg').hide();
		});
		
		if(sumabonoprov!=monto){
			if(fiscal=='N'){
				diffe = (sumabonoprov-sumaigtfp)-monto;
				$('#diffmsg').show();
				$('#diffemsg').show();
				$('#diffmsg').text(nformat(diffe, 2));
				
			}else{
				diffe = sumabonoprov-monto;
				$('#diffmsg').show();
				$('#diffemsg').show();
				$('#diffmsg').text(nformat(diffe, 2));
			}
		}else{
			$('#diffmsg').hide();
			$('#diffemsg').hide();
		}
	}
}
/*cambios aqui*/

function escribeig(){
	/*console.log('entra a escribeig');*/
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var montousd   	= Number($('#montousd').val());
	var montoeur 	= Number($('#montoeur').val());
	var montope 	= Number($('#montope').val());
	var montoval = 	Number($('#monto_val').val());

	var total = roundNumber(montousd*tasadolar, 2);
	var total2 = roundNumber(montoeur*tasaeuro, 2);
	var total3 = roundNumber(montope/tasapeso, 2);
	/*var igtfs = (total+total2+total3)*3/100;*/
	var montobs = total+total2+total3;

	var igtfs = montobs*3/100;

	if(montousd>0){
		$('#equibs').text(nformat(montobs,2));
		/*$('#spigtf').text(nformat(igtfs,2));*/
		$('#spigtf_val').text(nformat(igtfs,2));
		$('#spigtf_val').val(roundNumber(igtfs,2));
		$('#spigtfd_val').text(nformat(igtfs/tasadolar, 2));
		$('#spigtfd_val').val(nformat(igtfs/tasadolar, 2));


		/*$('#equibs').text(total);*/
	}else{
		$('#equibs').text(0.00);

	}
	if(montoeur>0){
		$('#equibs').text(nformat(montobs,2));
		$('#spigtf_val').text(nformat(igtfs,2));
		$('#spigtf_val').val(roundNumber(igtfs,2));

		$('#spigtfd_val').text(nformat(igtfs/tasadolar, 2));
		$('#spigtfd_val').val(nformat(igtfs/tasadolar, 2));
	}

	if(montope>0){
		$('#equibs').text(nformat(montobs,2));
		$('#spigtf_val').text(nformat(igtfs,2));
		$('#spigtf_val').val(roundNumber(igtfs,2));
		$('#spigtfd_val').text(nformat(igtfs/tasadolar, 2));
		$('#spigtfd_val').val(nformat(igtfs/tasadolar, 2));
	}
totaliza();
}


//cambios aqui

function igtf2(id){
	/*console.log('entra a igtf2');*/
	id = id.toString();

	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var mdivisa   	= Number($('#mdivisa_'+id).val());
	var spigtf = Number($('#spigtf').val());
	var moneda   	= $('#moneda_'+id).val();
	var cod_prv		= $('#cod_prv').val();
	var banco  		= $('#banco_'+id).val();
	var igtfme		= 0;
	var percep = 0;
	var fiscal = $('#contribuyente').val();
	var cantidad	= canaformacalculo();
	if(moneda != 'VES'){
		$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprmbancoyprv'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'cod_prv': cod_prv},
			success: function(data){
				igtfme = data.igtfme;
				percep = (igtfme/100)+1;
				fiscal = data.fiscal;
			}
		});

		if(moneda == 'USD'){
			if(fiscal == 'E' || fiscal=='S'){
				var total = roundNumber(mdivisa*tasadolar, 2);
			}else{
				var total = mdivisa*tasadolar;
				$('#mdivisa_'+id).val(mdivisa);
			}
		}
		if(moneda == 'EUR' ){
			if(fiscal == 'E' || fiscal=='S'){
				var total = roundNumber(mdivisa*tasaeuro, 2);
			}else{
				var total = mdivisa*tasaeuro;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}
		if(moneda == 'COP'){
			if(fiscal == 'E' || fiscal=='S') {
				var total = roundNumber(mdivisa/tasapeso, 2);
			}else{
				var total = mdivisa*tasapeso;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}

		if(igtfme > 0 && fiscal == 'E'){
			igtfp = total/percep;
			$('#igtfp_'+id).val(roundNumber(total-igtfp, 2));
			$redo = roundNumber(total, 2);
			$('#montobs_'+id).val(redo.toFixed(2));
			$('#montoprv_'+id).val(roundNumber(igtfp, 2));
		}else if(igtfme > 0 && fiscal == 'S'){
			igtfp = total*igtfme/100;
			$('#igtfp_'+id).val(roundNumber(igtfp, 2));
			$('#montoprv_'+id).val(roundNumber(total, 2));
		}else{
			$('#igtfp').val(roundNumber(0, 2));
			if(moneda == 'USD'){
				redo = roundNumber(mdivisa*tasadolar, 2);
				$('#montobs_'+id).val(redo.toFixed(2));
				$('#montoprv_'+id).val(roundNumber(mdivisa*tasadolar, 2));
			}
			if(moneda == 'EUR'){
				redo = roundNumber(mdivisa*tasaeuro, 2);
				$('#montobs_'+id).val(redo.toFixed(2));
				$('#montoprv_'+id).val(roundNumber(mdivisa*tasaeuro, 2));
			}
			if(moneda == 'COP'){
				redo = roundNumber(mdivisa/tasapeso, 2);
				$('#montobs_'+id).val(redo.toFixed(2));
				$('#montoprv_'+id).val(roundNumber(mdivisa/tasapeso, 2));
			}
		}
	}else{
		$('#igtfp_'+id).val(roundNumber(0, 2));
		redo = roundNumber(mdivisa, 2);
		$('#montobs_'+id).val(redo.toFixed(2));
		$('#montoprv_'+id).val(roundNumber(mdivisa, 2));
	}
}


function igtf3(id){
	/*console.log('entra a igtf3');*/
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var mdivisa   	= Number($('#mdivisa_'+id).val());
	var moneda   	= $('#moneda_'+id).val();
	var cod_prv		= $('#cod_prv').val();
	var banco  		= $('#banco_'+id).val();
	var igtfme		= 0;
	var percep		= 0;
	var fiscal		= 0;
	var cantidad	= canaformacalculo();
	id = id.toString();

	if(moneda != 'VES'){
		$.ajax({
		url: "<?php echo site_url('finanzas/sprm/sprmbancoyprv'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'cod_prv': cod_prv},
			success: function(data){
				igtfme = data.igtfme;
				percep = (igtfme/100)+1;
				fiscal = data.fiscal;
			}
		});
		/*mejoras aqui cambiar*/
		if(moneda == 'USD'){
			if(fiscal == 'E'){
				/*var total = (((mdivisa*tasadolar)*igtfme)/100)+(mdivisa*tasadolar);*/
				var total = roundNumber(mdivisa*tasadolar, 2);
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}else{
				var total = mdivisa*tasadolar;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}
		if(moneda == 'EUR'){
			if(fiscal == 'E'){
				var total = (((mdivisa*tasaeuro)*igtfme)/100)+(mdivisa*tasaeuro);
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}else{
				var total = mdivisa*tasaeuro;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}

		if(moneda == 'COP'){
			if(fiscal == 'E'){
				var total = (((mdivisa/tasapeso)*igtfme)/100)+(mdivisa/tasapeso);
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}else{
				var total = mdivisa*tasapeso;
				$('#mdivisa_'+id).val(roundNumber(mdivisa, 2));
			}
		}

		if(igtfme > 0 && fiscal == 'E'){
			igtfp = total/percep;
			$('#igtfp_'+id).val(roundNumber(total-igtfp, 2));
			redo = roundNumber(total,2);
			$('#montobs_'+id).val(redo.toFixed(2));
			$('#montoprv_'+id).val(roundNumber(igtfp, 2));
		}else{
			$('#igtfp').val(roundNumber(0, 2));
			if(moneda == 'USD'){
				redo = roundNumber(mdivisa*tasadolar, 2);
				$('#montobs_'+id).val(redo.toFixed(2));
				$('#montoprv_'+id).val(roundNumber(mdivisa*tasadolar, 2));
			}
			if(moneda == 'EUR'){
				redo = roundNumber(mdivisa*tasaeuro, 2);
				$('#montobs_'+id).val(redo.toFixed(2));
				$('#montoprv_'+id).val(roundNumber(mdivisa*tasaeuro, 2));
			}
			if(moneda == 'COP'){
				redo = roundNumber(mdivisa/tasapeso, 2);
				$('#montobs_'+id).val(redo.toFixed(2));
				$('#montoprv_'+id).val(roundNumber(mdivisa/tasapeso, 2));
			}
		}
		validabanco(id);
	}else{
		$('#igtfp_'+id).val(roundNumber(0, 2));
		redo = roundNumber(mdivisa, 2); 
		$('#montobs_'+id).val(redo.toFixed(2));
		$('#montoprv_'+id).val(roundNumber(mdivisa, 2));
	}
}

function redondea(){

}
</script>
<?php }

$cap = 'background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF';

//	<caption style=<?php echo $cap; ? >>Proveedor</caption>

?>


<table align="right" style="width:100%;height:20px;">
	<tr>
		<td style='font-size:8px ;text-align: left;font-size: 16px;font-weight: bold;'><?php echo $title; ?></td>
		<td style="color:black;text-align: center;"><?php echo $form->tasaaplica->label;?></td>
		<td ><?php echo $form->tasaaplica->output;   ?></td>
		<td style="color:black;text-align: center;"><?php echo $form->tasaaplicae->label;?></td>
		<td ><?php echo $form->tasaaplicae->output;  ?></td>
		<td style="color:black;text-align: center;"><?php echo $form->tasaaplicap->label;?></td>
		<td ><?php echo $form->tasaaplicap->output;  ?></td>
	</tr>
</table>

<?php
$fdesde = $this->input->post('desde');
$fhasta = $this->input->post('hasta');
if(!empty($fdesde) && !empty($fhasta)){
	echo "<input type='hidden' name='desde' value='${fdesde}'>";
	echo "<input type='hidden' name='hasta' value='${fhasta}'>";
}
?>

<table align='center' width="100%">
	<tr>
		<td colspan='4'><?php echo $form->numero->value.$form->cod_prv->output; ?></td>
		<td align=right><?php echo $container_tr;?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->tipo_doc->label;  ?>*</td>
		<td><?php echo $form->tipo_doc->output; ?></td>
		<td class="littletablerowth" colspan='2'><span id='trdpto'><?php echo $form->depto->label; ?>* <?php echo $form->depto->output; ?></span></td>
		<td class="littletablerowth"><?php echo $form->fecha->label;     ?>*</td>
		<td><?php echo $form->fecha->output;    ?></td>
		<td class="littletablerowth" id='difcambios1'><?php echo $form->aplicadfic->label; ?>*</td>
		<td id='difcambios2'><?php echo $form->aplicadfic->output;?></td>

		<td> 
<span title='Cambiar Condicion' onclick='condicion();' id='contribuyente' style="background-color: #4CAF50; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">
</span></td>
<?php
// 			align="center" style='color:#42607D;font-weight:bold;cursor: pointer;' id='contribuyente' title='Cambiar Condicion' onclick='condicion();'>

?>
 
</button>
		</td>
	</tr>
	<tr id='trnd'>
		<td><?php echo $form->serie->label;    ?>*</td>
		<td><?php echo $form->serie->output;   ?></td>
		<td><?php echo $form->fecapl->label;    ?>*</td>
		<td><?php echo $form->fecapl->output;   ?></td>
		<td><?php echo $form->nfiscal->label;  ?>*</td>
		<td><?php echo $form->nfiscal->output; ?></td>
	</tr>
	<tr id='trnd2'>
		<td><?php echo $form->codigo->label;  ?>*</td>
		<td colspan='2'><?php echo $form->codigo->output; ?></td>
		<td></td>
		<td><?php echo $form->afecta->label;  ?>*</td>
		<td><?php echo $form->afecta->output; ?></td>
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
			<td class="littletableheaderdet" style='text-align:center;'><b>Documento</b></td>
			<!-- cambios estas lineas <td align="center" class="littletablerowth"  style='background-color:#E5E5E5;text-align:center;'><b>Origen</b></td>-->
			<td align="center" class="littletableheaderdet" style='text-align:center;'><b>Fecha</b></td>
			<td align="center" class="littletableheaderdet" style='text-align:center;'><b>Vence</b></td>
			<td align="center" class="littletableheaderdet" style='text-align:center;'><b>Dias</b></td>
			<td align="center" class="littletableheaderdet" style='text-align:center;'><b>TasaDoc</b></td>
			<td align="right"  class="littletableheaderdet" style='text-align:center;'><b>Monto</b></td>
			<td align="center" class="littletableheaderdet" style='text-align:center;'><b>Saldo</b></td>
			<td align="right"  class="littletableheaderdet" style='text-align:center;'><b>Monto$</b></td>
			<td align="center" class="littletableheaderdet" style='text-align:center;'><b>Saldo$</b></td>
			<td align="right"  class="littletableheaderdet" style='text-align:center;' valign=''><b>Abonar </b>
				<a href='#' onclick="abr_todos();" title='Abonar Todos'><?php echo img(array('src' =>'images/circuloverde.png', 'height' => 15, 'alt'=>'Abonar Todos', 'title' => 'Abonar Todos', 'border'=>'0')); ?>
			</td>
			<td align="center" class="littletableheaderdet"  style='background-color: teal;text-align:center;'><b>Dif.Cambio</b></td>
			<td align="center" class="littletableheaderdet"  style='text-align:center;'><b>Pago en Bs</b></td>
			<td align="center" class="littletableheaderdet"  style='background-color: teal;text-align:center;'><b>Pago en USD</b></td>
			<!-- <td align="right"  class="littletableheaderdet"><b id='ppagotit'>P.Pago</b></td> -->
		</tr>
	</thead>
	<tbody>
	<?php
	//cambios comentarios columnas aqui
	$pmarcat='';
	for($i=0;$i<$cana;$i++) {
		$it_tipo_doc = "tipo_doc_${i}";
		$it_numero   = "numero_${i}";
		$it_fecha    = "fecha_${i}";
		$it_monto    = "monto_${i}";
		$it_abono    = "abono_${i}";
		$it_saldo    = "saldo_${i}";
		//$it_ppago    = "ppago_${i}";
		$it_vence    = "vence_${i}";
		$it_riva     = "riva_${i}";
		$it_montod   = "montod_${i}";
		$it_saldod   = "saldod_${i}";
		$it_pagobs =	 "pagobs_${i}";
		$it_pagousd=	 "pagousd_${i}";
		$it_montot   = "montot_${i}";
		$it_saldot   = "saldot_${i}";
		$it_montodt  = "montodt_${i}";
		$it_saldodt  = "saldodt_${i}";
		$it_vence    = "vence_${i}";
		$it_dias     = "dias_${i}";
		$it_origen   = "origen_${i}";
		$it_dolardoc = "dolardoc_${i}";
		//$it_origent  = "origent_${i}";
		$it_cambio   = "itcambio_${i}";
	?>
	<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
		<td align="left">  <?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		<!-- <td id='origentasa' align="center"><?php echo $form->$it_origen->output; ?></td> -->
		<td align="center"><?php echo $form->$it_fecha->output; ?></td>
		<td align="center"><?php echo $form->$it_vence->output; ?></td>
		<td align="center"><?php echo $form->$it_dias->output; ?></td>
		<td align="right" ><?php echo $form->$it_dolardoc->output; ?></td>
		<td align="right" ><?php echo $form->$it_monto->output; ?></td>
		<td align="right" ><?php echo $form->$it_saldo->output; ?></td>

		<td align="right" ><?php echo $form->$it_montod->output; ?></td>
		<td align="right" ><?php echo $form->$it_saldod->output; ?></td>

		<td align="right" ><?php
			if($arr_parr[$i]['saldoppago']>0){
				echo image('list-add.png', 'Aplicar descuento: '.nformat($arr_parr[$i]['ppago']), array('id'=>'btnab_'.$i, 'style'=>'width:12px;cursor:pointer','onClick'=>'abodes('.$i.','.$arr_parr[$i]['saldoppago'].')' )).' ';
			}
			echo $form->$it_abono->output;
		?></td>
		<td align="right"><?php echo $form->$it_cambio->output; ?></td>
		<!-- <td style= 'text-align:right;'><b id='pagobs'></b></td>
		<td style= 'text-align:right;'><b id='pagousd'></b></td> -->
		<td align="right"><?php echo $form->$it_pagobs->output; ?></td>
		<td align="right"><?php echo $form->$it_pagousd->output; ?></td>
	</tr>
	<?php } ?>
	<!-- aqui totales cambio -->
	<tr id='igtfps'>
		<td  style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a'>PAGO ME:</td>
		<td style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a'>USDolar</td>
		<td ><?php echo $form->montousd->output;  ?></td>
		<td style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a'>EUROS</td>
		<td ><?php echo $form->montoeur->output;  ?></td>
		<td  style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a'>PESOS</td>
		<td ><?php echo $form->montope->output;  ?></td>
		<td  style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a'>Bs</td>
		<td  style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a' id='equibs'></td>
		<td  style='background-color:#f2f3f3;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#ce4d6a'>PIGTF 3%</td>
		<td></td>
		<td align="right"><?php echo $form->spigtf->output; ?></td>
		<td  align="right"><?php echo $form->spigtfd->output; ?></td>
	</tr>
	<tr style='text-align:right;color:#FFFFFF;background-color:#7098D0;font-weight:bold;font-size:10pt;'>
		<td colspan='5'>&nbsp;</td>
		<td><?php echo $form->$it_montot->output; ?></td>
		<td><?php echo $form->$it_saldot->output; ?></td>
		<td><?php echo $form->$it_montodt->output;?></td>
		<td><?php echo $form->$it_saldodt->output;?></td>
		<td><b id='mtotal'></b></td>
		<td style='background-color: teal'><b id='mdifer'></b></td>
		<td><?php echo $form->monto->output; ?></td>
		<td style='background-color: teal'><b id='totaldolares'></b></td>
		<!--td style='background-color: teal'></td-->
	</tr>
	</tbody>
</table>
<?php } ?>

<p style='text-align:center'>
<table id='ncadic' style='background:#F2E69D;margin-left:auto;margin-right:auto;'>
	<tr>
		<td class='littletableheaderdet'>Tasa</td>
		<td class='littletableheaderdet'>Base</td>
		<td class='littletableheaderdet'>Impuesto</td>
	</tr><tr>
		<td colspan='3' align="center">Aplicar tasa de fecha <?php echo $form->apltasa->output;  ?></td>
	</tr><tr>
		<td align='right'><?php echo $form->ptasa->output;     ?></td>
		<td align='right'><?php echo $form->montasa->output;   ?></td>
		<td align='right'><?php echo $form->tasa->output;      ?></td>
	</tr><tr>
		<td align='right'><?php echo $form->preducida->output; ?></td>
		<td align='right'><?php echo $form->monredu->output;   ?></td>
		<td align='right'><?php echo $form->reducida->output;  ?></td>
	</tr><tr>
		<td align='right'><?php echo $form->padicional->output;?></td>
		<td align='right'><?php echo $form->monadic->output;   ?></td>
		<td align='right'><?php echo $form->sobretasa->output; ?></td>
	</tr><tr>
		<td align='right'>Exento</td>
		<td align='right'><?php echo $form->exento->output;  ?></td>
		<td align='right'></td>
	</tr>
	<?php if($vreduiva=='S'){ ?>
	<tr>
		<td align="right" colspan='2'>Rebaja IVA <?php echo $form->reduiva->output; ?>%</td>
		<td align="right">-<?php echo $form->rebamonto->output;  ?></td>
	</tr>
	<?php } ?>
	<?php if($por_rete>=0){ ?>
	<tr>
		<td align="center" colspan='3'><?php echo  $form->reteiva->label.' '.$form->reteiva->output;?></td>
	</tr>
	<?php } ?>
</table>
</p>


<table align='center' width='100%' id='fpago'>
	<caption style='background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>Forma de Pago</caption>
	<tr>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Banco</td>
		<td class="littletablerowth" style='width:15px; background-color:#E5E5E5;text-align:center;' >Moneda</td>
		<td class="littletablerowth" style='width:100px;background-color:#E5E5E5;text-align:center;'>Tipo</td>
		<td class="littletablerowth" style='width:265px;background-color:#E5E5E5;text-align:center;'>Numero</td>
		<td class="littletablerowth" style='width:80px; background-color:#E5E5E5;text-align:center;' >Monto Pago</td>
		<td class="littletablerowth" style='cursor: pointer;width:70px;background-color:#E5E5E5;text-align:center;' title='Aplicar Diferencia'  id='click' onclick='redondeanormal();'><b>Pago Bs </b></td>
		<td class="littletablerowth" style='width:75px; background-color:#E5E5E5;text-align:center;cursor: pointer;' title='Aplicar Redondeo' onclick='redondea();'>IGTF</td>
		<td class="littletablerowth" style='width:70px; background-color:#E5E5E5;text-align:center;' >Abono Prov</td>
		<td class="littletablerowth" style='text-align:center;background-color:#E5E5E5;text-align:center;'><a href='#' onclick="add_sfpa();" title='Agregar'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar', 'title' => 'Agregar otra forma de pago', 'border'=>'0')); ?></a></td>
	</tr>
</table>

<table width='98%'>
<tr>
	<td align='right' id="diffemsg" style="font-size:14px ;"><b>Diferencia En Monto:</b></td>
	<td align='right' id="diffmsg"  style="font-size:14px ;color:#ce4d6a;font-weight:bold;"></td>
	<td></td>
	
</tr>
	<tr>
		<td align='center'><b>Concepto:</b><br><?php echo $form->observa1->output.$form->observa2->output; ?></td>
	</tr>
</table>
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
