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
?>
<script type="text/javascript">
var objivas   = <?php echo $json_ivas;  ?>;
var objptasa  = <?php echo $json_ptasa; ?>;
var tasadolar = Number($('#tasaaplica').val());
var tasaeuro  = Number($('#tasaaplicae').val());
var tasapeso  = Number($('#tasaaplicap').val());

$(function(){
	contribuy();
	
	$('#montobs'). attr('readonly', 'readonly');
	$('#igtfp').   attr('readonly', 'readonly');
	$('#montoprv').attr('readonly', 'readonly');
	$('#moneda').  attr('readonly', 'readonly');
	
	$('.inputnum').numeric('.');

	$('input[name^="abono_"]').keyup(function(){
		totaliza();
	});

	$('input[name^="abono_"]').focusout(function(){
		totaliza();
	});

	$('form').submit(function() {
		var r=confirm('Confirma guardar las transacciones?');
		return r;
	});

	$('#fecha').  datepicker({ dateFormat: 'dd/mm/yy' });
	$('#fecapl'). datepicker({ dateFormat: 'dd/mm/yy' });
	$('#posdata').datepicker({ dateFormat: 'dd/mm/yy' });

	$('#montasa'  ).focus(function (){ invasdif('montasa','tasa'     ,Number($("#ptasa"     ).val())/100); });
	$('#monredu'  ).focus(function (){ invasdif('monredu','reducida' ,Number($("#preducida" ).val())/100); });
	$('#monadic'  ).focus(function (){ invasdif('monadic','sobretasa',Number($("#padicional").val())/100); });
	$('#tasa'     ).focus(function (){ invasdif('montasa','tasa'     ,Number($("#ptasa"     ).val())/100); });
	$('#reducida' ).focus(function (){ invasdif('monredu','reducida' ,Number($("#preducida" ).val())/100); });
	$('#sobretasa').focus(function (){ invasdif('monadic','sobretasa',Number($("#padicional").val())/100); });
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
		var ptasa    = Number($('#ptasa').val())/100;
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

	/*$('#exento').keyup(function (){
		invasdif('exento','E',0);
	});*/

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
				/*$('#tr_itccli_'+ind).css("background-color", "#FFFF28");*/
				$('#tr_itccli_'+ind).attr("title", 'No se le realizo retención');
			}else if(val=='V'){
				/*$('#tr_itccli_'+ind).css("background-color", "#FFCF62");*/
				$('#tr_itccli_'+ind).attr("title", 'Período vencido para devolver retención');
			}else{
				/*$('#tr_itccli_'+ind).css("background-color",  'transparent');*/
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
			/*$('#tr_itccli_'+ind).css("background-color",  'transparent');*/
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
	var rebamonto = 0;

	var arr  = $('input[name^="riva_"]');
	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind  = this.name.substring(pos+1);
			val  = this.value;
			i    = parseInt(ind);
			num  = Number($('#abono_'+ind).val());
			monto= Number($('#monto_'+ind).val());
			if(val=='N' || val=='V'){
				noret += roundNumber(num*objivas[i].tasa/monto,2);
				noret += roundNumber(num*objivas[i].reducida/monto,2);
				noret += roundNumber(num*objivas[i].sobretasa/monto,2);
			}
		}
	});

	if(noret >= tasa+reducida+sobretasa){
		tasatot = 0;
	}else{
		tasatot = tasa+reducida+sobretasa-noret;
	}

	<?php if($vreduiva=='S'){ ?>
	rebamonto = Number($('#rebamonto').val());
	<?php } ?>
	$('#reteiva').val(roundNumber((tasatot)*<?php echo $por_rete; ?>,2));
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
		$('#monto_val').show();
		$('#monto').attr('type','hidden');
		$('#trdpto').hide();
		$('#trnd').show();
		$('#ncadic').show();
		$('#fpago').hide();
		$('#trnd2').show();
		$('img[id^="btnab_"]').hide();
		$('#endivisas').show();
		$('#difcambios1').hide();
		$('#difcambios2').hide();
		$('#contribuyente').hide();
		calretiva();
		marcariva();
	}else if(tipo=='AN'){
		$('#aplefectos').hide();
		$('input[name^="abono_"]').val("");
		$('#aplpago').show();
		$('#monto_val').hide();
		$('#monto').attr('type','text');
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
		$('#contribuyente').show();
		/*totaliza();*/
		desmarcariva();
	}else{
		$('#aplefectos').show();
		$('#aplpago').show();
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

function escribe(){
	var mdivisa 	= Number($('#mdivisa').val());
	var moneda  	= $('#moneda').val();
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var percep		= 3;
	var percepcion  = (percep/100)+1;

	if(moneda == 'VES'){
		$('#montobs').val(mdivisa);
		$('#monto').val(mdivisa);
	}else if(moneda == 'USD'){
		$('#montobs').val(roundNumber(mdivisa*tasadolar, 2));
		$('#monto').val(roundNumber(mdivisa*tasadolar, 2));
	}else if(moneda == 'EUR'){
		$('#montobs').val(roundNumber(mdivisa*tasaeuro, 2));
		$('#monto').val(roundNumber(mdivisa*tasaeuro, 2));
	}else if(moneda == 'COP'){
		$('#montobs').val(roundNumber(mdivisa/tasapeso, 2));
		$('#monto').val(roundNumber(mdivisa/tasapeso, 2));
	}
	igtf2();
}

function igtf2(){
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var mdivisa   	= Number($('#mdivisa').val());
	var moneda   	= $('#moneda').val();
	var cod_prv		= $('#cod_prv').val();
	var banco  		= $('#banco').val();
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
				var total = roundNumber(mdivisa*tasadolar, 2);
			}else{
				var total = roundNumber(mdivisa*tasadolar, 2);
				$('#mdivisa').val(mdivisa);
			}
		}
		if(moneda == 'EUR'){
			if(fiscal == 'E'){
				var total = roundNumber(mdivisa*tasaeuro, 2);
			}else{
				var total = roundNumber(mdivisa*tasaeuro, 2);
				$('#mdivisa').val(mdivisa);
			}
		}
		
		if(moneda == 'COP'){
			if(fiscal == 'E'){
				var total = roundNumber(mdivisa/tasapeso, 2);
			}else{
				var total = roundNumber(mdivisa*tasapeso, 2);
				$('#mdivisa').val(mdivisa);
			}
		}
		
		if(igtfme > 0 && fiscal == 'E'){
			igtfp = total/percep;
			$('#igtfp').val(roundNumber(total-igtfp, 2));
			$('#montobs').val(roundNumber(total, 2));
			$('#montoprv').val(roundNumber(igtfp, 2));
		}else{
			$('#igtfp').val(roundNumber(0, 2));
			if(moneda == 'USD'){
				$('#montobs').val(roundNumber(mdivisa*tasadolar, 2));
				$('#montoprv').val(roundNumber(mdivisa*tasadolar, 2));
			}
			if(moneda == 'EUR'){
				$('#montobs').val(roundNumber(mdivisa*tasaeuro, 2));
				$('#montoprv').val(roundNumber(mdivisa*tasaeuro, 2));
			}
			if(moneda == 'COP'){
				$('#montobs').val(roundNumber(mdivisa/tasapeso, 2));
				$('#montoprv').val(roundNumber(mdivisa/tasapeso, 2));
			}
		}
		
		validabanco();
	}else{
		$('#igtfp').val(roundNumber(0, 2));
		$('#montobs').val(roundNumber(mdivisa, 2));
		$('#montoprv').val(roundNumber(mdivisa, 2));
	}
}

function totaliza(){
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
	
	if(mobusca == 'USD'){
		$('#totaldolares').text(roundNumber(((stota-sppago)+sumdifer)/tasadolar ,2));
		$('#mdivisa').val(roundNumber(((stota-sppago)+sumdifer)/tasad ,2));
		$('#moneda').css('background-color','##9FD4B6');
		$('#mdivisa').css('background-color','##9FD4B6');
	}
	if(mobusca == 'EUR'){
		/*$('#totaldolares').text(roundNumber(((stota-sppago)+sumdifer)/tasaeuro ,2));*/
		$('#mdivisa').val(roundNumber(((stota-sppago)+sumdifer)/tasad ,2));
		$('#moneda').css('background-color','##D9EAF4');
		$('#mdivisa').css('background-color','##D9EAF4');
	}
	if(mobusca != 'USD' && mobusca != 'COP' && mobusca != 'EUR'){
		$('#totaldolares').text(roundNumber(((stota-sppago)+sumdifer)/tasadolar ,2));
		$('#mdivisa').val(roundNumber(((stota-sppago)+sumdifer) ,2));
		$('#moneda').css('background-color','#FFFFFF');
		$('#mdivisa').css('background-color','#FFFFFF');
	}
	if(mobusca == 'COP'){
		/*$('#totaldolares').text(roundNumber(((stota-sppago)+sumdifer)*tasapeso ,2));*/
		$('#mdivisa').val(roundNumber(((stota-sppago)+sumdifer)*tasad ,2));
		$('#moneda').css('background-color','##D6C9B3');
		$('#mdivisa').css('background-color','##D6C9B3');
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


function itsaldo(obj,saldo){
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
		nval=monto*valor*-1/100;
		obj.value=roundNumber(nval,2);
		totaliza();
	}
}

function chapltasa(){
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
	var arr  = $('input[name^="abono_"]');

	$.each(arr, function(){
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if( pos > 0 ){
			$(this).focus();
		}
	});
}

function abodes(id,valor){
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
			}else{
				$('#contribuyente').text('No Aplica IGTF');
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
			}else{
				$('#contribuyente').text('No Aplica IGTF');
			}
		}
	});
	
	/*contribuy();*/
	totaliza();
	/*igtf();*/
}

function bancos(){
	var banco    = $('#banco').val();
	var respusta = ""; 
	var moneda   = "";
	var tipo     = "";
	var cheque   = "";
	var tasa     = 0;
	var monto    = $("#monto").val();
	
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
				
				$('#moneda').val(moneda);
				
				dolar  = Number($('#totaldolares').text());
				dolar2 = new Intl.NumberFormat("en-IN").format(dolar);
				dolar2 = dolar2.split(',').join('');
				$("#mdivisa").val(dolar2);
				
				if(tipo=='K'){
					$("#tipo_op").empty();
					$('#tipo_op').append('<option value="ND">Nota de Debito</option>');
					$("#numche").val(cheque);
					duplinc(banco,cheque);
				}else{
					$("#tipo_op").empty();
					$('#tipo_op').append('<option value="CH">Cheque</option>');
					$('#tipo_op').append('<option value="ND">Nota de Debito</option>');
					$("#numche").val('');
				}
				
				totaliza();
				montodolar()
			}
	});
}

function duplinc(banco,izq){
	$.ajax({
		url: "<?php echo site_url('finanzas/sprm/bmovncdupli'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'banco': banco, 'nc': izq},
			success: function(data){
				cananc = data.cananc;
				if(cananc>0){
					alert('El numero de NC: '+izq+' Para el Banco: '+banco+' ya se encuentra registrado, por favor contacte a soporte');
					$("#numche").val('');
				}
			}
	});
}

//Busca la tasa y coloca el monto en dolares
function montodolar(){
	var tipo_doc 	= $('#tipo_doc').val();
	
	if(tipo_doc == 'AN'){
		var tasadolar 	= Number($('#tasaaplica').val());
		var tasaeuro  	= Number($('#tasaaplicae').val());
		var tasapeso  	= Number($('#tasaaplicap').val());
		var monto		= Number($('#monto').val());
		var moneda		= $('#moneda').val();
		var banco		= $('banco').val();
		
		if(moneda == 'USD'){
			$('#mdivisa').val(roundNumber(monto/tasadolar, 2));
			$('#moneda').css('background-color','#9FD4B6');
			$('#mdivisa').css('background-color','#9FD4B6');
		}
		if(moneda != 'USD' && moneda != 'COP' && moneda != 'EUR'){
			$('#mdivisa').val(roundNumber(monto, 2));
			$('#moneda').css('background-color','#FFFFFF');
			$('#mdivisa').css('background-color','#FFFFFF');
		}
		if(moneda == 'EUR'){
			$('#mdivisa').val(roundNumber(monto/tasaeuro, 2));
			$('#moneda').css('background-color','#D9EAF4');
			$('#mdivisa').css('background-color','#D9EAF4');
		}
		if(moneda == 'COP'){
			$('#mdivisa').val(roundNumber(monto*tasapeso, 2));
			$('#moneda').css('background-color','#D6C9B3');
			$('#mdivisa').css('background-color','#D6C9B3');
		}
		
		$('#totaldolares').text(roundNumber(monto/tasadolar, 2));
		
		igtf();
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

						console.log(abono,'abono');
						console.log(saldo,'saldo');
						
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
}

//Define si usa o no diferencia en cambio
function aplicadifcambio(){
	var dif = $('#aplicadfic').val();
	var arr = $('input[name^="abono_"]');
	if(dif=='S'){
		jQuery.each(arr, function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#itcambio_'+ind).removeAttr('readonly');
				$('#itcambio_'+ind).css('background-color','#FFFFFF');
			}
		});
	}else{
		jQuery.each(arr, function(){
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

function igtf(){
	var tasadolar  	= Number($('#tasaaplica').val());
	var tasaeuro   	= Number($('#tasaaplicae').val());
	var tasapeso   	= Number($('#tasaaplicap').val());
	var mdivisa   	= Number($('#mdivisa').val());
	var moneda   	= $('#moneda').val();
	var cod_prv		= $('#cod_prv').val();
	var banco  		= $('#banco').val();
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
				$('#mdivisa').val(roundNumber(((mdivisa*igtfme)/100)+mdivisa, 2));
			}else{
				var total = mdivisa*tasadolar;
				$('#mdivisa').val(roundNumber(mdivisa, 2));
			}
		}
		if(moneda == 'EUR'){
			if(fiscal == 'E'){
				var total = (((mdivisa*tasaeuro)*igtfme)/100)+(mdivisa*tasaeuro);
				$('#mdivisa').val(roundNumber(((mdivisa*igtfme)/100)+mdivisa, 2));
			}else{
				var total = mdivisa*tasaeuro;
				$('#mdivisa').val(roundNumber(mdivisa, 2));
			}
		}
		
		if(moneda == 'COP'){
			if(fiscal == 'E'){
				var total = (((mdivisa/tasapeso)*igtfme)/100)+(mdivisa/tasapeso);
				$('#mdivisa').val(roundNumber(((mdivisa*igtfme)/100)+mdivisa, 2));
			}else{
				var total = mdivisa*tasapeso;
				$('#mdivisa').val(roundNumber(mdivisa, 2));
			}
		}
		
		if(igtfme > 0 && fiscal == 'E'){
			igtfp = (total*igtfme)/100;
			$('#igtfp').val(roundNumber(igtfp/percep, 2));
			$('#montobs').val(roundNumber(total, 2));
			$('#montoprv').val(roundNumber(total-(igtfp/percep), 2));
		}else{
			$('#igtfp').val(roundNumber(0, 2));
			if(moneda == 'USD'){
				$('#montobs').val(roundNumber(mdivisa*tasadolar, 2));
				$('#montoprv').val(roundNumber(mdivisa*tasadolar, 2));
			}
			if(moneda == 'EUR'){
				$('#montobs').val(roundNumber(mdivisa*tasaeuro, 2));
				$('#montoprv').val(roundNumber(mdivisa*tasaeuro, 2));
			}
			if(moneda == 'COP'){
				$('#montobs').val(roundNumber(mdivisa/tasapeso, 2));
				$('#montoprv').val(roundNumber(mdivisa/tasapeso, 2));
			}
		}
		
		validabanco();
	}else{
		$('#igtfp').val(roundNumber(0, 2));
		$('#montobs').val(roundNumber(mdivisa, 2));
		$('#montoprv').val(roundNumber(mdivisa, 2));
	}
}

/* Valida que el banco tenga cuenta IDB relacionada */
function validabanco(){
	var banco = $('#banco').val();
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
</script>
<?php }

?>
<table align="right" style="width: 100%;
	height: 20px;">

	<tr>
	<th></th>
	<th style="color:black;text-align: center;"><?php echo $form->tasaaplica->label;    ?></th>
	<th style="color:black;text-align: center;"><?php echo $form->tasaaplicae->label;   ?></th>
	<th style="color:black;text-align: center;"><?php echo $form->tasaaplicap->label;   ?></th>
	</tr>
	<tr>
	<td style="font-size:8px ;text-align: left;font-size: 16px;
		font-weight: bold;"><?php echo $title;    ?></td>
		<td ><?php echo $form->tasaaplica->output;   ?></td>
		<td ><?php echo $form->tasaaplicae->output;  ?></td>
		<td ><?php echo $form->tasaaplicap->output;  ?></td>
	</tr>
</table>
<?php

echo $title;

$fdesde = $this->input->post('desde');
$fhasta = $this->input->post('hasta');
if(!empty($fdesde) && !empty($fhasta)){
	echo "<input type='hidden' name='desde' value='${fdesde}'>";
	echo "<input type='hidden' name='hasta' value='${fhasta}'>";
}
?>
<table align='center' width="100%">
	<tr>
		<td colspan=12 style='background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>Detalle de Documentos</td>
	</tr>
	<tr>
		<td colspan='4'><?php echo $form->numero->value.$form->cod_prv->output; ?></td>
		<td align=right><?php echo $container_tr;?></td>
	</tr>
	<tr>
		<td><?php echo $form->tipo_doc->label;  ?>*</td>
		<td><?php echo $form->tipo_doc->output; ?></td>
		<td colspan='2'><span id='trdpto'><?php echo $form->depto->label; ?>* <?php echo $form->depto->output; ?></span></td>
		<td><?php echo $form->fecha->label;     ?>*</td>
		<td><?php echo $form->fecha->output;    ?></td>
		<td class="littletablerowth" id='difcambios1'><?php echo $form->aplicadfic->label; ?>*</td>
		<td id='difcambios2'><?php echo $form->aplicadfic->output;?></td> 
		<td align="center" class="littletableheaderdet" id = 'contribuyente' style='cursor: pointer;' title='Cambiar Condicion' onclick='condicion();'></td>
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
			<td colspan=11 style='background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>Detalles de Documentos</td>
		</tr>
		<tr>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Documento</td>
	<!-- <td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Origen</td> -->
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Fecha</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Vence</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Dias</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>TasaDoc</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Monto</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Saldo</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Monto$</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Saldo$</td>
			<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;' valign=''>Abonar</td>
				
			</td>
			
			<!-- <td align="right"  class="littletableheaderdet"><b id='ppagotit'>P.Pago</b></td> -->
		</tr>
	</thead>
	<tbody>
	<?php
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
		
		$it_montot   = "montot_${i}";
		$it_saldot   = "saldot_${i}";
		$it_montodt  = "montodt_${i}";
		$it_saldodt  = "saldodt_${i}";
		$it_vence    = "vence_${i}";
		$it_dias     = "dias_${i}";
		$it_origen   = "origen_${i}";
		$it_dolardoc = "dolardoc_${i}";		
		$it_origent  = "origent_${i}";
		$it_cambio   = "itcambio_${i}";
	?>
	<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
		<td align="left">  <?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		<td id='origentasa' align="center"><?php echo $form->$it_origen->output; ?></td>
		<td align="center"><?php echo $form->$it_fecha->output.$form->$it_riva->output; ?></td>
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
	</tr>
	<?php } ?>
	
	<tr>
		<td colspan=5 class="littletablerowth">Totales de Montos y Saldos.........:</td>
		<td align='right'><?php echo $form->$it_montot->output; ?></td>
		<td align='right'><?php echo $form->$it_saldot->output; ?></td>
		<td align='right'><?php echo $form->$it_montodt->output; ?></td>
		<td align='right'><?php echo $form->$it_saldodt->output; ?></td>
		
		<td align='right'><b id='mtotal'></b></td>
		<td></td>
	</tr>
	<tr>
		<td colspan=12 style='background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>Total Nota de Credito</td>
	</tr>
	</tbody>
</table>
<?php } ?>

<table width="100%" id='endivisas'>
	<tfoot>
		<tr>
			<td class="littletablerowth" align="left" ><b><?php echo $form->monto->label; ?></b></td>
			<td class="littletablerowth" align="right" ><?php echo $form->monto->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth" align="left" ><b>Total A Pagar Divisa (Mon Funcional USD)</b></td>
			<td class="littletablerowth" align="right" ><b id='totaldolares'></b></td>
		</tr>
	</tfoot>
</table>

<p style='text-align:center'>
<table id='ncadic' style='margin-left:auto;margin-right:auto;border:2px outset #000000;'>
	<tr>
		<td class="littletablerowth" style='background-color:#E5E5E5;text-align:center;'>Tasa</td>
		<td class="littletablerowth" style='background-color:#E5E5E5;text-align:center;'>Base</td>
		<td class="littletablerowth" style='background-color:#E5E5E5;text-align:center;'>Impuesto</td>
	</tr><tr>
		<td colspan='3' align="center">Aplicar tasa de fecha <?php echo $form->apltasa->output;  ?></td>
	</tr><tr>
		<td align="right" ><?php echo $form->ptasa->output;      ?></td>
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
	<?php if($por_rete>=0){ ?>
	<tr>
		<td align="center" colspan='3'><?php echo  $form->reteiva->label.' '.$form->reteiva->output;?></td>
	</tr>
	<?php } ?>
</table>
</p>
<?php echo $container_br.$container_bl;?>

<table align='center' width='100%' id='fpago'>
	<tr>
		<td colspan=11 style='background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#FFFFFF'>Forma de Pago</td>
	</tr>
	<tr>
		
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Banco</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;' >Moneda</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Tipo</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Numero</td>
		<!-- <td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Fecha</td> -->
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>Beneficiario</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;' >Monto Pago</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;' >Pago Bs</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;'>IGTF</td>
		<td class="littletablerowth" style='width:258px;background-color:#E5E5E5;text-align:center;' >Abono Prov</td>

	
	</tr>
			
	<tr>
		<td><?php echo $form->banco->output;    ?></td>
		<td><?php echo $form->moneda->output;   ?></td>
		<td><b id='tipoopera'><?php echo $form->tipo_op->output; ?></b></td>
		<td><?php echo $form->numche->output;   ?></td>
		<!-- <td><?php echo $form->posdata->output;  ?></td> -->
		<td><?php echo $form->benefi->output    ?></td>
		<td><?php echo $form->mdivisa->output   ?></td>
		<td><?php echo $form->montobs->output   ?></td>
		<td><?php echo $form->igtfp->output;    ?></td>
		<td><?php echo $form->montoprv->output; ?></td>
	</tr>
	<!-- cambios aqui anticipo -->
	<tr>
		<td colspan=11 style='background-color:#42607D;text-align:center;font-size:12pt;font-family:Verdana,arial;font-weight:bold;color:#42607D'>Forma de pago</td>
	</tr>
</table>
<table width='100%'>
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
