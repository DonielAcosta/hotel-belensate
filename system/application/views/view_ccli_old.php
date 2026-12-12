<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
ob_start('comprimir_pagina');

$fechahoy  = date('Y-m-d');
$decimales = $this->datasis->decimalesdolar();

//Para mensaje si el cobro es de N.E.
$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
if($smovnean=='S'){
	$aviso='<h3><b style="color:red">Aviso:</b> <b style="color:#008000">Los abonos realizados a las N.E. se convertirán en anticipos</b></h1>';
	$cobranota=$cobrane;
}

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

	$multimon = $this->datasis->traevalor('SFACMULTIMONEDA');

	$sfpa_campos=$form->template_details('sfpa');
	$sfpa_scampos  ='<tr id="tr_sfpa_<#i#>">';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['tipo']['field']  .($sfpa_campos['cambio']['field']  ).'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="center">'.$sfpa_campos['monedaa']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['requerido']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['montod']['field'].'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['numref']['field'].($sfpa_campos['moneda']['field']  ).'</td>';
	$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['banco']['field'] .($sfpa_campos['montodiv']['field']).'</td>';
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

	$amonedas=array();
	if($multimon=='S'){
		$mSQL="SELECT TRIM(a1.moneda) AS moneda,a1.cambio, a2.descrip
		FROM monecam AS a1
		JOIN (SELECT a.moneda, MAX(b.fecha) AS fecha, TRIM(a.descrip) AS descrip
		FROM mone AS a
		JOIN monecam AS b ON a.moneda=b.moneda
		GROUP BY a.moneda) AS a2 ON a1.moneda=a2.moneda";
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
var tasadolar = Number($('#tasaaplica').val());
var tasaeuro  = Number($('#tasaaplicae').val());
var tasapeso  = Number($('#tasaaplicap').val());

$(function() {
	coloresne();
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

});

function chmoneref(){
	<?php
	if($cobranota=='S'){ ?>
		var moneref=$('#moneref').val();
		var tipo=$('#tipo_doc').val();
		<?php
		
		//Campo orden
		$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		if($snteorden<>'S') { ?>
			if(tipo!='AB' || moneref==''){
				$('input[name^="itcambio_"]').val('');
				$('#aplefectos td:nth-child(11)').hide(); <?php
				?>
				$('input[name^="itcambio_"]').hide();
				$('#cambiotit').hide();
			}else{
				$('input[name^="itcambio_"].inputnum').show();
				$('#cambiotit').show();
				$('#aplefectos td:nth-child(11)').show();
			}
		
			if(tipo=='AB' && moneref==''){
				$('input[name^="itcambio_"]').val('');
				$('#aplefectos td:nth-child(10)').show();
				$('input[name^="ppago_"].inputnum').show();
				$('#ppagotit').show();
			}else{
				$('input[name^="ppago_"]').val('');
				$('input[name^="ppago_"]').attr('title', null);
				$('#aplefectos td:nth-child(10)').hide();
				$('input[name^="ppago_"]').hide();
				$('#ppagotit').hide();
			}
		<?php }else{ ?>
			if(tipo!='AB' || moneref==''){
				$('input[name^="itcambio_"]').val('');
				$('#aplefectos td:nth-child(11)').hide(); <?php
				?>
				$('input[name^="itcambio_"]').hide();
				$('#cambiotit').hide();
			}else{
				$('input[name^="itcambio_"].inputnum').show();
				$('#cambiotit').show();
				$('#aplefectos td:nth-child(11)').show();
			}
		
			if(tipo=='AB' && moneref==''){
				$('input[name^="itcambio_"]').val('');
				$('#aplefectos td:nth-child(10)').show();
				$('input[name^="ppago_"].inputnum').show();
				$('#ppagotit').show();
			}else{
				$('input[name^="ppago_"]').val('');
				$('input[name^="ppago_"]').attr('title', null);
				$('#aplefectos td:nth-child(10)').hide();
				$('input[name^="ppago_"]').hide();
				$('#ppagotit').hide();
			}
		<?php	
		}
		
		?>
	<?php
	}else{ ?>
		var moneref=$('#moneref').val();
		var tipo=$('#tipo_doc').val();
		<?php
		
		//Campo orden
		?>
		if(tipo!='AB' || moneref==''){
			$('input[name^="itcambio_"]').val('');
			$('#aplefectos td:nth-child(10)').hide(); <?php
			?>
			$('input[name^="itcambio_"]').hide();
			$('#cambiotit').hide();
		}else{
			$('input[name^="itcambio_"].inputnum').show();
			$('#cambiotit').show();
			$('#aplefectos td:nth-child(10)').show();
		}
		
		if(tipo=='AB' && moneref==''){
			$('input[name^="itcambio_"]').val('');
			$('#aplefectos td:nth-child(9)').show();
			$('input[name^="ppago_"].inputnum').show();
			$('#ppagotit').show();
		}else{
			$('input[name^="ppago_"]').val('');
			$('input[name^="ppago_"]').attr('title', null);
			$('#aplefectos td:nth-child(9)').hide();
			$('input[name^="ppago_"]').hide();
			$('#ppagotit').hide();
		}
		<?php	
		
	}?>
}

function chtipodoc(){
	var tipo=$('#tipo_doc').val();
	<?php
	//Campo orden
	$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
	if($snteorden<>'S') { ?>
		if(tipo=='NC'){
			$('#aplefectos').show();
			$('#aplpago').hide();
			$('#aplefectos td:nth-child(6)').hide();
			$('input[name^="ppago_"]').val('');
			$('input[name^="ppago_"]').hide();
			$('#ppagotit').hide();
			$('#trcodigo').show();
			$('#trvende').hide();
			$('#trsucursal').hide();
			$('#trdepto').hide();
			$('input[name="btn_add_sfpa"]').hide();
			$('#ncadic').show();
			$('#moneref').hide();
			$('#moneref').val('');
			$('img[id^="aboret_"]').hide();
			totaliza();
		}else if(tipo=='AN'){
			$('#aplefectos').hide();
			$('#moneref').hide();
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
			$('#moneref').show();
			$('#aplefectos').show();
			$('#aplpago').show();
			$('#aplefectos td:nth-child(6)').show();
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
	<?php
	}else{ ?>
		if(tipo=='NC'){
			$('#aplefectos').show();
			$('#aplpago').hide();
			$('#aplefectos td:nth-child(7)').hide();
			$('input[name^="ppago_"]').val('');
			$('input[name^="ppago_"]').hide();
			$('#ppagotit').hide();
			$('#trcodigo').show();
			$('#trvende').hide();
			$('#trsucursal').hide();
			$('#trdepto').hide();
			$('input[name="btn_add_sfpa"]').hide();
			$('#ncadic').show();
			$('#moneref').hide();
			$('#moneref').val('');
			$('img[id^="aboret_"]').hide();
			totaliza();
		}else if(tipo=='AN'){
			$('#aplefectos').hide();
			$('#moneref').hide();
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
			$('#moneref').show();
			$('#aplefectos').show();
			$('#aplpago').show();
			$('#aplefectos td:nth-child(7)').show();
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
	<?php	
	}
	//
	//******************************************************************
	?>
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
	var dcambio  =0;

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			i       = parseInt(ind);
			num     = Number(this.value);
			tipo_doc= $('#tipo_doc_'+ind).val();
			numero  = $('#numero_'+ind).val();
			dcambio = Number($('#itcambio_'+ind).val());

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
				if(tipo_doc!='AN'){
					stota += num;
				}else{
					stota += num*(-1);
				}
				
				if(tipo_doc!='AN'){
					/*
					Comentado para permitir resta en caso de ser negativa la DF en cambio
					if(num*dcambio>0){ stota += dcambio; }
				}else{
					if(num*dcambio>0){ stota += dcambio*(-1); }*/
					stota += dcambio;
				}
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
	if(utmo.length>0){
		num  =Number(utmo.val());
		if(!isNaN(num)){
			hay = num
		}else{
			hay = 0;
			utmo.val('0');
		}

		utmo.val(roundNumber(hay+resto,2));
		var stri=utmo.prop('id');
		pos=stri.lastIndexOf('_');
		if(pos>0){
			var iind = stri.substring(pos+1);
			monedachan(iind);
		}
	}
	
	mone =$('input[id^="monedaa"]').first();
	var moneda = mone.val();
	requerido =$('input[id^="requerido"]').first();
	entregado =$('input[id^="montod_"]').first();
	var montou = utmo.val();
	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var decimales = <?php echo $decimales;?>;
	if(moneda=='VES'){
		requerido.val(montou);
		requerido.css('color','#000000');
		entregado.css('color','#000000');
		entregado.val(montou);
	}
	if(moneda=='USD'){
		requerido.val(roundNumber(montou/tasadolar,decimales));
		requerido.css('color','#206520');
		entregado.css('color','#000000');
		entregado.val(roundNumber(montou/tasadolar,decimales));
	}
	if(moneda=='EUR'){
		requerido.val(roundNumber(montou/tasaeuro,decimales));
		requerido.css('color','#04046A');
		entregado.css('color','#000000');
		entregado.val(roundNumber(montou/tasadolar,decimales));
	}
	if(moneda=='COP'){
		requerido.val(roundNumber(montou*tasapeso,decimales));
		requerido.css('color','#B9821D');
		entregado.css('color','#000000');
		entregado.val(roundNumber(montou/tasadolar,decimales));
	}
	

	if(stota>0){
		$("#observa1").val(mascara);
	}else{
		$("#observa1").val('');
	}

	<?php
	if($cobranota<>'S'){ ?>
		subtotal();
	<?php
	} ?>
	
}

function totaliza_old(){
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
	var dcambio  =0;

	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			i       = parseInt(ind);
			num     = Number(this.value);
			tipo_doc= $('#tipo_doc_'+ind).val();
			numero  = $('#numero_'+ind).val();
			dcambio = Number($('#itcambio_'+ind).val());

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

				if(num*dcambio>0){ stota += dcambio; }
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
	var tasadolar  = <?php echo $this->datasis->tasadolar(); ?>;
	var decimales = <?php echo $this->datasis->decimalesdolar(); ?>;
	$('#totaldivisas').text(nformat(stota/tasadolar,decimales));

	resto=faltante();
	utmo =$('input[id^="itmonto_"]').first();
	if(utmo.length>0){
		num  =Number(utmo.val());
		if(!isNaN(num)){
			hay = num
		}else{
			hay = 0;
			utmo.val('0');
		}

		utmo.val(roundNumber(hay+resto,2));
		var stri=utmo.prop('id');
		pos=stri.lastIndexOf('_');
		if(pos>0){
			var iind = stri.substring(pos+1);
			monedachan(iind);
		}
	}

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

function add_sfpa_old(){
	var htm = <?php echo $sfpa_campos; ?>;
	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);
	falta = faltante();
	$("#itmonto_"+can).val(falta);
	sfpa_cont=sfpa_cont+1;
	$('#itmonto_'+can).keyup(function(){
		fitmonto();
	});
	sfpatipo(can);
	return can;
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
	<?php 
	if($cobranota!='S'){ ?>
		$("#montod_"+can).val(falta);
	<?php
	} ?>
	
	sfpa_cont=sfpa_cont+1;
	$('#itmonto_'+can).keyup(function(){
		fitmonto();
	});
	sfpatipo(can);
	return can;
}

//**********************************************************************
//Nuevo saldo en Bs de la nota
//
function nuevosaldo(ind){
	var itnumero= $('#numero_'+ind).val();
	var saldo = 0;
	$.ajax({
		url: "<?php echo site_url('ajax/nuevosaldonota'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'itnumero': itnumero},
		success: function(data){
			saldo = data.saldobs;
		}
	});
	
	return saldo;
}

//**********************************************************************
//Nuevo saldo en Bs de la nota
//
function nuevosaldoo(ind){
	var itnumero= $('#numero_'+ind).val();
	var saldo = 0;
	$.ajax({
		url: "<?php echo site_url('ajax/nuevosaldonotao'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'itnumero': itnumero},
		success: function(data){
			saldo = data.saldobs;
		}
	});
	
	return saldo;
}

//**********************************************************************
//Nuevo saldo en Bs de la nota
//
function nuevosaldodi(ind){
	var itnumero= $('#numero_'+ind).val();
	var saldo = 0;
	$.ajax({
		url: "<?php echo site_url('ajax/nuevosaldonotadi'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'itnumero': itnumero},
		success: function(data){
			saldo = data.saldodi;
		}
	});
	
	return saldo;
}

//**********************************************************************
//Nueva tasa de la nota
//
function nuevatasa(ind){
	var itnumero= $('#numero_'+ind).val();
	var tasa = 0;
	$.ajax({
		url: "<?php echo site_url('ajax/nuevatasanota'); ?>",
		dataType: 'json',
		type: 'POST',
		async: false,
		data: {'itnumero': itnumero},
		success: function(data){
			tasa = data.tasa;
		}
	});
	
	return tasa;
}

function itsaldo(obj,saldo){
	var trmascadivi = $('#mascadivi').val();
	var pos=obj.name.lastIndexOf('_');
	if(pos>0){
		var ind  = obj.name.substring(pos+1);
		
		if(trmascadivi=='S'){
			var saldo = 0;
			saldo = nuevosaldo(ind);
			var saldod = 0;
			saldod = nuevosaldodi(ind);
		}
		
		var tasasnte = nuevatasa(ind);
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
		obj.value=saldo;
		var decimales 	= <?php echo $this->datasis->decimalesdolar(); ?>;
		
		$('#abonod_'+ind).val(parseFloat(saldo/tasasnte).toFixed(2));
		totaliza();
	}
}

//**********************************************************************
//Abona saldo en divisa
//
function itsaldod(obj,saldo){
	var decimales 	= <?php echo $this->datasis->decimalesdolar(); ?>;
	var trmascadivi = $('#mascadivi').val();
	var pos=obj.name.lastIndexOf('_');
	if(pos>0){
		var ind  = obj.name.substring(pos+1);
		var saldo = 0;
		saldo = nuevosaldodi(ind);
		var saldob = 0;
		saldob = nuevosaldoo(ind);
		var tasasnte = nuevatasa(ind);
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
	
	var tasa = 0;
	tasa = nuevatasa(ind);
	
	
	if(obj.value.length==0){
		obj.value=saldo;
		$('#abono_'+ind).val(saldob);
		totaliza();
	}
	
}

//**********************************************************************
//Cambis bs
//
function cambiabs(obj){
	var tasadolar = Number($('#tasaaplica').val());
	var pos=obj.name.lastIndexOf('_');
	if(pos>0){
		var ind 	 = obj.name.substring(pos+1);
		var decimales= <?php echo $this->datasis->decimalesdolar(); ?>;
		var tasasnte = nuevatasa(ind);
		var abono    = Number($('#abono_'+ind).val());
		var abonod	 = abono/tasadolar;
		$('#abonod_'+ind).val(parseFloat(abonod).toFixed(2));
	}
}

//**********************************************************************
//Cambis divisa
//
function cambiadi(obj){
	var tasadolar = Number($('#tasaaplica').val());
	var pos=obj.name.lastIndexOf('_');
	if(pos>0){
		var ind 	 = obj.name.substring(pos+1);
		var tasasnte = nuevatasa(ind);
		var abono    = Number($('#abonod_'+ind).val());
		var abonod	 = abono*tasadolar;
		$('#abono_'+ind).val(parseFloat(abonod).toFixed(2));
		totaliza();
	}
}

function itcambio(obj){
	if(obj.value.length==0){
		var pos=obj.name.lastIndexOf('_');

		if(pos>0){
			var ind       = obj.name.substring(pos+1);
			var femi      = $("#fecha_"+ind).val();
			var abono     = Number($('#abono_'+ind).val());
			var monto     = Number($('#monto_'+ind).val());
			var moneref   = 'USD';
			var ittipo    = $('#tipo_doc_'+ind).val();
			var itnumero  = $('#numero_'+ind).val();
			var tasadolar = Number($('#tasaaplica').val());

			if((ittipo=='FC' || ittipo=='AN') && abono>0){
				$.ajax({
					url: "<?php echo site_url('ajax/getmonedif'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'femision': femi, 'fecha': $('#fecdoc').val(),'moneref': moneref, 'tipo_doc': ittipo, 'numero': itnumero, 'tasadolar': tasadolar},
					success: function(data){
						var razon  = 0;
						var rmonto = 0;
						var cmonto = 0;
						if(data.ncambio.length==1){
							razon = Number(data.ncambio[0].razon);
							if(confirm('Incluir la diferencia en cambio en el monto?')){
								vabono = abono;
								abono  = roundNumber(abono/razon,2);
								rmonto = monto-(monto/razon);
								cmonto = vabono-abono;
								$('#abono_'+ind).val(abono);
							} else {
								rmonto= (monto*razon)-monto;
								cmonto= abono*rmonto/monto;
							}
							obj.value = roundNumber(cmonto,2);
							$('#'+obj.id).attr('title', nformat(data.acambio,2)+' => '+nformat(data.ncambio[0].ncambio,2));
							/*
							if(cmonto>0){
								obj.value = roundNumber(cmonto,2);
								$('#'+obj.id).attr('title', nformat(data.acambio,2)+' => '+nformat(data.ncambio[0].ncambio,2));
							}else{
								$('#'+obj.id).attr('title', null);
							}*/
						}else if(data.ncambio.length>1){
							var sel = $('<select multiple>').appendTo('body');
							sel.attr('name', 'tasasel');
							sel.attr('id',   'tasasel');
							sel.attr('onchange',"var mmonto=roundNumber((this.value*"+monto+")-"+monto+",2); $('#itcambio_"+ind+"').val(mmonto); $('#nmonto').text(nformat(mmonto+"+monto+",2)); totaliza();");
							$(data.ncambio).each(function(){
								sel.append($('<option style="width: 150px;">').attr('value',this.razon).text(this.hora.substr(0,5)+' '+nformat(this.ncambio)));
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

function itcambio_old(obj){
	if(obj.value.length==0){
		var pos=obj.name.lastIndexOf('_');

		if(pos>0){
			var ind     = obj.name.substring(pos+1);
			var femi    = $("#fecha_"+ind).val();
			var abono   = Number($('#abono_'+ind).val());
			var monto   = Number($('#monto_'+ind).val());
			var moneref = $('#moneref').val();
			var ittipo  = $('#tipo_doc_'+ind).val();
			var itnumero= $('#numero_'+ind).val();
			<?php
			//**********************************************************
			//Trae diferencia de ND dependiendo de valores
			//
			$smovdifnd=$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			if($smovdifnd<>'S'){ ?>
				if(ittipo=='FC' && abono>0){
			<?php
			}
			if($smovdifnd=='S'){ ?>
				if(abono>0){
			<?php
			}
			//
			//**********************************************************
			?>
				$.ajax({
					url: "<?php echo site_url('ajax/getmonedif'); ?>",
					dataType: 'json',
					type: 'POST',					
					data: {'femision': femi, 'fecha': $('#fecdoc').val(),'moneref': moneref, 'tipo_doc': ittipo, 'numero': itnumero},
					success: function(data){
						var razon  = 0;
						var rmonto = 0;
						var cmonto = 0;
						if(data.ncambio.length==1){
							razon = Number(data.ncambio[0].razon);
							rmonto= (monto*razon)-monto;
							cmonto= abono*rmonto/monto;

							if(cmonto>0){
								obj.value = roundNumber(cmonto,2);
								$('#'+obj.id).attr('title', nformat(data.acambio,2)+' => '+nformat(data.ncambio[0].ncambio,2));
							}else{
								$('#'+obj.id).attr('title', null);
							}
						}else if(data.ncambio.length>1){
							var sel = $('<select multiple>').appendTo('body');
							sel.attr('name','tasasel');
							sel.attr('id'  ,'tasasel');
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

	<?php if($multimon=='S'){ ?>
	if(tipo=='EF'){
		$('#montodiv_'+id).show();
		$('#moneda_'+id).show();
		$('#banco_'+id).hide();
		$('#num_ref_'+id).hide();
	}else{
		$('#montodiv_'+id).hide();
		$('#moneda_'+id).hide();
		$('#banco_'+id).show();
		$('#num_ref_'+id).show();
	}
	<?php } ?>

	var monto = Number($("#monto").val());
	var mfalta = Number($('#itmonto_'+id).val());
	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var decimales = <?php echo $decimales;?>;
	
	$.ajax({
		url: "<?php echo site_url('ajax/tarjetamoneda2'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo},
		success: function(data){
			moneda = data.moneda;
			$("#monedaa_"+id).val(moneda);
			$("#monedaa_"+id).css('font-weight','bold');
			$("#monedaa_"+id).attr("readonly", "readonly");
			$("#requerido_"+id).attr("readonly", "readonly");
			var montobs   = $("#itmonto_"+id).val();
			
			if(moneda=='VES'){
				$("#requerido_"+id).val(mfalta);
				$("#montod_"+id).val(mfalta);
				$("#requerido_"+id).css('color','#000000');
			}
			if(moneda=='USD'){
				$("#requerido_"+id).val(roundNumber(montobs/tasadolar,decimales));
				$("#montod_"+id).val(roundNumber(montobs/tasadolar,decimales));
				$("#requerido_"+id).css('color','##206520');
			}
			if(moneda=='EUR'){
				$("#requerido_"+id).val(roundNumber(montobs/tasaeuro,decimales));
				$("#montod_"+id).val(roundNumber(montobs/tasaeuro,decimales));
				$("#requerido_"+id).css('color','##04046A');
			}
			if(moneda=='COP'){
				$("#requerido_"+id).val(roundNumber(montobs*tasapeso,decimales));
				$("#montod_"+id).val(roundNumber(montobs*tasapeso,decimales));
				$("#requerido_"+id).css('color','##B9821D');
			}
		}
	});
	
	if(tipo=='RD'){
		$("#requerido_"+id).val(0);
		$("#montod_"+id).val(0);
	}

	return true;
}

function fconsulta(transac){
	window.open('<?php echo site_url('ventas/sfac/dataedit/show'); ?>/'+transac, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}

function aboret(id,valor){
	$('#abono_'+id).val(valor);
}

function montodivchan(id){
	<?php if($multimon=='S'){ ?>
	var itcambio   = Number($('#cambio_'+id).val());
	var itmontodiv = Number($('#montodiv_'+id).val());
	var itmonto    = itcambio*itmontodiv;
	$('#itmonto_'+id).val(roundNumber(itmonto,2));
	<?php } ?>
}

function monedachan(id){
	<?php if($multimon=='S'){ ?>
	var moneval = $('#moneda_'+id).val();
	var mdefau  = "<?php echo $this->datasis->dameval('SELECT TRIM(moneda) AS v FROM mone WHERE omision=\'S\' LIMIT 1'); ?>";
	if(mdefau==moneval){
		$('#montodiv_'+id).val("");
		$('#cambio_'+id).val("1");
	}else if(amonedas[moneval]['cambio'] !== undefined && amonedas[moneval]['cambio'] !== null){
		var itcambio = amonedas[moneval]['cambio'];
		var itmonto  = Number($('#itmonto_'+id).val());
		$('#cambio_'+id).val(itcambio);
		if(itcambio!=0){
			$('#montodiv_'+id).val(roundNumber(itmonto/itcambio,2));
		}
	}
	<?php } ?>
}

function montochan(ind){
	monedachan(ind);
}

//**********************************************************************
//Ver montos en divisas
//
function verdolar(id){
	var numero		= $('#numero_'+id).val();
	var decimales 	= <?php echo $this->datasis->decimalesdolar(); ?>;
	$.ajax({
			url:  "<?php echo site_url('ajax/cclidivisas'); ?>",
			type: "POST",
			dataType: "json",
			async: false,
			data: {'numero': numero},
			success:
			function(data){
				var saldobs = parseFloat(data.saldobs);
				var tasadoc = parseFloat(data.tasadoc);
				var mascara = data.mascara;
				var montodoc= parseFloat(data.montodoc);
				var abonos	= data.abonos;
				if(mascara=='VES'){
					mascara='USD';
				}
				var mdivisa  = nformat(montodoc/tasadoc,decimales);
				var mabonos  = nformat(abonos/tasadoc,decimales);
				var msaldo	 = parseFloat((montodoc-abonos)/tasadoc);
				
				var restante = parseFloat((montodoc-abonos)/tasadoc);
				
				$('#dialog1').dialog({ autoOpen: true });
				$('#dialog1').dialog({ title: 'Abonos Divisas', width: 350, height: 230, modal: true });
				$('#dialog1 tr').remove(); 
				var event_data = '';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;">Tasa del Documento Bs:</td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;color:#0D0D5C;height:10px;">'+nformat(tasadoc,2)+'</td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;">Moneda Usada:</td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;color:#0D0D5C;height:10px;">'+mascara+'</td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;">Monto en '+mascara+':</td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;color:#117211;height:10px;">'+mdivisa+'</td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;">Abonos en '+mascara+':</td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;color:#117211;height:10px;">'+mabonos+'</td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;">Saldo en '+mascara+':</td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;color:#A00A0A;height:10px;">'+msaldo+'</td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;">Ajustar Monto en '+mascara+':</td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;color:#0D0D5C;height:10px;"><input class="input" id="abodivisa" onclick="selecciona();" size="15" style="text-align:right;" autofocus type="text" value='+msaldo+'></td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;height:10px;"></td>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:8pt;height:10px;color:#A00A0A;">Usar "." para decimales</td>';
				event_data += '</tr>';
				
				event_data += '<tr>';
				event_data += '<td style="vertical-align:top;font-weight:bold;font-size:10pt;"><button id="boton" onclick="abonardivisa('+"numero"+','+tasadoc+','+montodoc+','+restante+','+id+','+saldobs+','+msaldo+');">Aplicar Abono</button></td>';
				event_data += '</tr>';
				
				
				$('#dialog1').append(event_data);	
			}
	});
}

function selecciona(){
	$('#abodivisa').select();
}

//**********************************************************************
//Abono en divisas
//
function abonardivisa(numero,tasadoc,montodoc,restante,id,saldobs,msaldo){
	var abodivisa 	= parseFloat($('#abodivisa').val());
	var abono 		= 0;
	var montodif	= 0;
	alert('Se ajustara el equivalente en Bs el documento Nº '+numero+' acorde a lo abonado en divisas');
	if(abodivisa > restante){
		alert('El monto abonado es superior al saldo del documento');
		$('#abodivisa').val(msaldo);
		abodivisa
	}else{
		abono = abodivisa*tasadoc;
		$('#abono_'+id).val(abono);
		$('#dialog1').dialog('close');
	}
}

//**********************************************************************
//Mascara en divisas
//
function mascaradivisas(){
	var trmascadivi = $('#mascadivi').val();
	var itnumero 	= '';
	var itmonto 	= 0;
	var tasadoc 	= 0;
	var itmontodiv	= 0;
	var divisas		= 0;
	var saldobs		= 0;
	var itsaldobs	= 0;
	var itsaldodiv	= 0;
	var saldodiv	= 0;
	var mascara		= '';
	var montobs		= 0;
	var montodi		= 0;
	var saldodi		= 0;
	var arr 		= $('input[name^="abono_"]');
	var decimales 	= <?php echo $this->datasis->decimalesdolar(); ?>;
	if(trmascadivi=='S'){
		if(confirm('Los precios de las notas de entrega seran actualizados en Bs al ser abonado')){
			coloresne();
			jQuery.each($('input[name^="numero_"]'), function(){
				nom=this.name;
				pos=this.name.lastIndexOf('_');
				if(pos>0){
					ind = this.name.substring(pos+1);
					actualizabs(ind);
					itnumero	= $('#numero_'+ind).val();
					itmonto		= parseFloat($('#monto_'+ind).val());
					itsaldobs	= parseFloat($('#saldo_'+ind).val());
					$.ajax({
						url:  "<?php echo site_url('ajax/smovtasadoc'); ?>",
						type: "POST",
						dataType: "json",
						async: false,
						data: {'itnumero': itnumero},
						success:
						function(data){
							tasadoc = data.tasadoc;
							saldobs = data.saldobs;
							mascara = data.mascara;
							montodi = data.montodi;
							saldodi = data.saldodi;
							if(mascara=='VES'){
								mascara = 'USD';
							}
							if(tasadoc>0){
								itmontodiv 	= montodi;
								
								$('#it_monto_val_'+ind).text(mascara+' '+nformat(itmontodiv,decimales));
								
								itsaldodiv	= saldodi;
								
								$('#it_saldo_val_'+ind).text(mascara+' '+nformat(itsaldodiv,decimales));
							}
						}
					});
				}
			});
		}else{
			$('#mascadivi').val('N');
			coloresne();
		}
	}else{
		if(confirm('Los precios de las notas de entrega seran mostrados en Bs ya actualizados')){
			coloresne();
			jQuery.each($('input[name^="numero_"]'), function(){
				nom=this.name;
				pos=this.name.lastIndexOf('_');
				if(pos>0){
					ind = this.name.substring(pos+1);
					actualizabs(ind);
					itnumero	= $('#numero_'+ind).val();
					itmonto		= parseFloat($('#monto_'+ind).val());
					itsaldobs	= parseFloat($('#saldo_'+ind).val());
					$.ajax({
						url:  "<?php echo site_url('ajax/smovtasadoc'); ?>",
						type: "POST",
						dataType: "json",
						async: false,
						data: {'itnumero': itnumero},
						success:
						function(data){
							tasadoc = data.tasadoc;
							saldobs = data.saldobs;
							montobs = data.montobs;
							$('#it_monto_val_'+ind).text(nformat(montobs,2));
							$('#it_saldo_val_'+ind).text(nformat(saldobs,2));
						}
					});
				}
			});
		}else{
			$('#mascadivi').val('N');
			coloresne();
		}
	}
}

//**********************************************************************
//Actualiza precios de NE en bs
//
function actualizabs(ind){
	var numero    = $('#numero_'+ind).val();
	var tasadolar = Number($('#tasaaplica').val());
	
	$.ajax({
		url:  "<?php echo site_url('ajax/actualizabs'); ?>",
		type: "POST",
		dataType: "json",
		async: false,
		data: {'numero': numero, 'tasadolar': tasadolar},
		success:
		function(data){
			
		}
	});
}

//**********************************************************************
//Colores para cobr NE
//
function coloresne(){
	<?php if($cobranota=='S') { ?>
	var trmascadivi = $('#mascadivi').val();
	
	if(trmascadivi=='S'){
		jQuery.each($('input[name^="numero_"]'), function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#abonod_'+ind).css('background-color','#F4F449');
				$("#abonod_"+ind).removeAttr("readonly");
				$('#abono_'+ind).css('background-color','#FFFFFF');
				$("#abono_"+ind).attr("readonly", "readonly");
			}
		});
	}
	if(trmascadivi=='N'){
		jQuery.each($('input[name^="numero_"]'), function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#abono_'+ind).css('background-color','#F4F449');
				$("#abono_"+ind).removeAttr("readonly");
				$('#abonod_'+ind).css('background-color','#FFFFFF');
				$("#abonod_"+ind).attr("readonly", "readonly");
			}
		});
	}
	<?php } ?>
}

function sfpabanco(id){
	id     = id.toString();
	var banco = $("#banco_"+id).val();
	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var decimales = <?php echo $decimales;?>;
	
	$.ajax({
		url: "<?php echo site_url('ajax/monebanco'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'banco': banco},
		success: function(data){
			moneda = data.bancomone;
			
			$("#monedaa_"+id).val(moneda);
			$("#monedaa_"+id).css('font-weight','bold');
			$("#monedaa_"+id).attr("readonly", "readonly");
			$("#requerido_"+id).attr("readonly", "readonly");
			var montobs   = Number($("#itmonto_"+id).val());
			
			if(moneda=='VES'){
				$("#requerido_"+id).val(montobs);
				$("#montod_"+id).val(montobs);
				$("#requerido_"+id).css('color','#000000');
			}
			if(moneda=='USD'){
				$("#requerido_"+id).val(roundNumber(montobs/tasadolar,decimales));
				$("#montod_"+id).val(roundNumber(montobs/tasadolar,decimales));
				$("#requerido_"+id).css('color','##206520');
			}
			if(moneda=='EUR'){
				$("#requerido_"+id).val(roundNumber(montobs/tasaeuro,decimales));
				$("#montod_"+id).val(roundNumber(montobs/tasaeuro,decimales));
				$("#requerido_"+id).css('color','##04046A');
			}
			if(moneda=='COP'){
				$("#requerido_"+id).val(roundNumber(montobs/tasapeso,decimales));
				$("#montod_"+id).val(roundNumber(montobs/tasapeso,decimales));
				$("#requerido_"+id).css('color','##B9821D');
			}
		}
	});
}

function sfpabolivar(id){
	id   = id.toString();
	var moneda = $("#monedaa_"+id).val();
	var montod = Number($("#montod_"+id).val());
	var tasadolar = Number($('#tasaaplica').val());
	var tasaeuro  = Number($('#tasaaplicae').val());
	var tasapeso  = Number($('#tasaaplicap').val());
	var decimales = <?php echo $decimales;?>;
	
	if(moneda=='VES'){
		$("#itmonto_"+id).val(montod);
	}
	if(moneda=='USD'){
		$("#itmonto_"+id).val(roundNumber(montod*tasadolar,decimales));
	}
	if(moneda=='EUR'){
		$("#itmonto_"+id).val(roundNumber(montod*tasaeuro,decimales));
	}
	if(moneda=='COP'){
		$("#itmonto_"+id).val(roundNumber(montod/tasapeso,decimales));
	}
}

//Clic en fecha
function fechadocu(){
	var texto  = $("#fecdoc").val();
	var fecdoc = texto.split('/').reverse().join('-');
	
	$.ajax({
		url: "<?php echo site_url('ajax/tasafechasmov'); ?>",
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

function redondea(){
    var htm = <?php echo $sfpa_campos; ?>;
    can = sfpa_cont.toString();
    con = (sfpa_cont+1).toString();
    htm = htm.replace(/<#i#>/g,can);
    htm = htm.replace(/<#o#>/g,con);
    $("#__ITPL__sfpa").after(htm);
    falta = faltante();
    $("#itmonto_"+can).val(falta);
    
    
    sfpa_cont=sfpa_cont+1;
    $('#itmonto_'+can).keyup(function(){
	fitmonto();
    });
    $('#tipo_'+can).val('RD');
    sfpatipo(can);
    
    return can;
}

//SubTotal
function subtotal(){
	var arr  	    = $('input[name^="numero_"]');
	var itmonto     = 0;
	var itmontoo    = 0;
	var itsaldo	    = 0;
	var itsaldoo    = 0;
	var itmontod    = 0;
	var itsaldod    = 0;
	var itsaldodd   = 0;
	var itabono     = 0;
	var itabonoo    = 0;
	var itcambio    = 0;
	var itcambioo   = 0;
	var sumitmonto  = 0;
	var sumitsaldo  = 0;
	var sumitmontod = 0;
	var sumitsaldod = 0;
	var sumitabono  = 0;
	var sumitcambio = 0;
	var tipodoc	    = '';
	
	$.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			tipodoc    = $("#tipo_doc_"+ind).val();
			
			
			itmontod   = Number($("#montoddd_"+ind).val());
			if(tipodoc!='AN'){
				itabono    = Number($("#abono_"+ind).val());
				itcambio   = Number($("#itcambio_"+ind).val());
				itmonto    = Number($("#monto_"+ind).val());
				itsaldo    = Number($("#saldo_"+ind).val());
				itsaldod   = Number($("#saldod_"+ind).val());
			}else{
				itabonoo   = Number($("#abono_"+ind).val());
				itabono	   = (-1)*itabonoo;
				itcambioo  = Number($("#itcambio_"+ind).val());
				itcambio   = (-1)*itcambioo;
				itmontoo   = Number($("#monto_"+ind).val());
				itmonto    = (-1)*itmontoo;
				itsaldoo   = Number($("#saldo_"+ind).val());
				itsaldo    = (-1)*itsaldoo;
				itsaldodd  = Number($("#saldod_"+ind).val());
				itsaldod   = (-1)*itsaldodd;
			}
			
			
			sumitmonto = sumitmonto+itmonto;
			sumitsaldo = sumitsaldo+itsaldo;
			sumitmontod= sumitmontod+itmontod;
			sumitsaldod= sumitsaldod+itsaldod;
			sumitabono = sumitabono+itabono;
			sumitcambio= sumitcambio+itcambio;
		}
	});
	
	
	$('#subto_monto').text(nformat(sumitmonto,2));
	$('#subto_saldo').text(nformat(sumitsaldo,2));
	$('#subto_montod').text(nformat(sumitsaldod,2));
	$('#subto_saldod').text(nformat(sumitsaldod,2));
	$('#subto_abono').text(nformat(sumitabono,2));
	$('#subto_dif').text(nformat(sumitcambio,2));
}
</script>
<?php
}

if($cobranota=='S'){
	echo $aviso;
}

?>
<table  style = 'width:100%;font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'>
	
	<tr>
		<td style = 'font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'><?php echo $form->tasaaplica->label;    ?></td>
		<td style = 'font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'><?php echo $form->tasaaplica->output;   ?></td>
		<td style = 'font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'><?php echo $form->tasaaplicae->label;   ?></td>
		<td style = 'font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'><?php echo $form->tasaaplicae->output;  ?></td>
		<td style = 'font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'><?php echo $form->tasaaplicap->label;   ?></td>
		<td style = 'font-weight:bold;color:#FFFFFF;background-color:#008080;border-width: 1px;border-style: none;'><?php echo $form->tasaaplicap->output;  ?></td>
	</tr>
</table>
<?php

echo $title;

$pmarcat=$jqadd='';
$fdesde = $this->input->post('desde');
$fhasta = $this->input->post('hasta');
if(!empty($fdesde) && !empty($fhasta)){
	echo "<input type='hidden' name='desde' value='${fdesde}'>";
	echo "<input type='hidden' name='hasta' value='${fhasta}'>";
}
?>
<table id='dialog1'>

</table>
<table align='center' width="100%" style = 'font-weight:bold;color:#35526A;background-color:#D1D1D1;border-width: 1px;border-style: none;'>
	<tr>
		<td colspan='4'><?php echo $form->numero->value.$form->cod_cli->output.$form->cajero->output; ?></td>
		<td align='right'><?php echo $container_tr;?></td>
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
		if($cobranota=='S'){ ?>
			<td><span><?php echo $form->mascadivi->label;?> <?php echo $form->mascadivi->output; ?></span></td>
		<?php } ?>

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
	<col>
	<col>
	<thead>
		<tr>
			<td align="center" class="littletableheaderdet"><b>Documento</b></td>
			<?php
			if($cobranota=='S'){ ?>
				<td align="center"  class="littletableheaderdet"><b>Nro Nota</b></td>
			<?php
			} 
			
			//**************************************************************
			//Numero de orden
			//
			$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
			if($snteorden=='S'){ ?>
				<td class="littletableheaderdet">Orden</td> <?php
			}
			//
			//**************************************************************
			?>
			<td align="center" class="littletableheaderdet"><b>Fecha</b></td>
			<?php
			if($cobranota<>'S'){ ?>
				<td style='background-color:#A52A2A;color:FFFFFF;' align="center" class="littletableheaderdet"><b>Dias</b></td>
			<?php
			} ?>
			<td align="center"  class="littletableheaderdet"><b>Monto</b></td>
			<td align="center" class="littletableheaderdet"><b>Saldo</b></td>
			<?php
			if($cobranota<>'S'){ ?>
			<td style='background-color:#007070;color:FFFFFF;' align="center" class="littletableheaderdet"><b>Monto$</b></td>
			<td style='background-color:#007070;color:FFFFFF;' align="center" class="littletableheaderdet"><b>Saldo$</b></td>
			<?php
			}
			if($cobranota=='S'){ ?>
				<td align="right"  class="littletableheaderdet"><b>Abonar Divisa</b></td>
			<?php
			} 
			if($cobranota<>'S'){ ?>
				<td align="right"  class="littletableheaderdet"><b>Abonar</b></td>
			<?php
			} ?>
			
			<?php
			if($cobranota=='S'){ ?>
				<td align="right"  class="littletableheaderdet" style='background-color: #2e86c1'><b id='ppagotit'  title='Descuento pronto pago'>Abonar Bs</b></td>
			<?php
			} ?>
			
			<?php
			if($cobranota<>'S'){ ?>
				<td align="right"  class="littletableheaderdet" style='background-color: #2e86c1'><b id='ppagotit'  title='Descuento pronto pago'>Dec. Pronto Pago</b></td>
			<?php
			} ?>
			<td align="right"  class="littletableheaderdet" style='background-color: teal'><b id='cambiotit' title='Diferencia en cambio'>Dif.Cambio</b></td>
		</tr>
	</thead>
	<tbody>
	<?php
	for($h=0;$h<$cana;$h++) {

	}

	for($i=0;$i<$cana;$i++) {
		$it_tipo_doc = "tipo_doc_${i}";
		$it_numero   = "numero_${i}";
		if($cobranota=='S')$it_numeronota = "numeronota_${i}";
		$it_fecha    = "fecha_${i}";
		$it_monto    = "monto_${i}";
		$it_abono    = "abono_${i}";
		if($cobranota=='S')$it_abonod = "abonod_${i}";
		$it_saldo    = "saldo_${i}";
		$it_ppago    = "ppago_${i}";
		$it_cambio   = "itcambio_${i}";
		$it_montoddd = "montoddd_${i}";
		$it_montod   = "montod_${i}";
		$it_saldod   = "saldod_${i}";
		$it_vence   = "vence_${i}";
		
		//Numero de orden
		$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		if($snteorden=='S'){
			$it_orden = "orden_${i}";
		}

		$link = '';
		if($arr_parr[$i]['sfacid']>0){
			$link = "onclick='fconsulta(".$arr_parr[$i]['sfacid'].")' style='cursor: pointer;'";
		}
		$aa = $form->$it_tipo_doc->value;
		if($aa<>'AN'){
		?>
		<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
		<td style = 'font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;' <?php echo $link; ?>><?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		
		<?php
		}else{ ?>
			<tr id='tr_itccli_<?php echo $i; ?>' <?php echo ($i%2 == 0) ? 'class="odd"' : '';?> >
			<td style = 'font-weight:bold;color:#B43104;background-color:#F7F7C6;border-width: 1px;border-style: none;' <?php echo $link; ?>><?php echo $form->$it_tipo_doc->output;?>-<?php echo $form->$it_numero->output;?></td>
		<?php
		}
		if($cobranota=='S'){ ?>
			<td align="center"><?php echo $form->$it_numeronota->output; ?></td>
		<?php
		}
		
		
		//Numero de orden
		$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		if($snteorden=='S'){ ?>
			<td align="left"><?php echo $form->$it_orden->output; ?></td> <?php
		}
		
		?>
		<?php
		if($aa<>'AN'){
		?>
			<td style = 'font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;' align="center"><?php echo $form->$it_fecha->output; ?></td>
			<?php if($cobranota<>'S'){ ?>
				<td style = 'font-weight:bold;color:##4F2C2C;background-color:#ECC4C4;border-width: 1px;border-style: none;' align="center"><?php echo $form->$it_vence->output; ?></td>
			<?php 
			} ?>
			<td style = 'font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;' align="right" id="it_monto_val_<?php echo $i; ?>"><?php echo $form->$it_monto->output; ?></td>
			<td style = 'font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;' align="right" id="it_saldo_val_<?php echo $i; ?>" onclick="verdolar(<?php echo $i; ?>);" style="cursor: pointer;"><?php echo $form->$it_saldo->output; ?></td>
			<?php if($cobranota<>'S'){ ?>
				<td style = 'font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;' align="right" id="it_montod_val_<?php echo $i; ?>"  style="cursor: pointer;"><?php echo $form->$it_montoddd->output; ?></td>
				<td style = 'font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;' align="right" id="it_montod_val_<?php echo $i; ?>"  style="cursor: pointer;"><?php echo $form->$it_saldod->output; ?></td>
		<?php 
			}
		}else{ ?>
			<td style = 'font-weight:bold;color:#B43104;background-color:#F7F7C6;border-width: 1px;border-style: none;' align="center"><?php echo $form->$it_fecha->output; ?></td>
			<?php if($cobranota<>'S'){ ?>
				<td style = 'font-weight:bold;color:##4F2C2C;background-color:#ECC4C4;border-width: 1px;border-style: none;' align="center"><?php echo $form->$it_vence->output; ?></td>
			<?php 
			} ?>
			<td style = 'font-weight:bold;color:#B43104;background-color:#F7F7C6;border-width: 1px;border-style: none;' align="right" id="it_monto_val_<?php echo $i; ?>"><?php echo $form->$it_monto->output; ?></td>
			<td style = 'font-weight:bold;color:#B43104;background-color:#F7F7C6;border-width: 1px;border-style: none;' align="right" id="it_saldo_val_<?php echo $i; ?>" onclick="verdolar(<?php echo $i; ?>);" style="cursor: pointer;"><?php echo $form->$it_saldo->output; ?></td>
			<?php if($cobranota<>'S'){ ?>
			<td style = 'font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;' align="right" id="it_montod_val_<?php echo $i; ?>" onclick="xx(<?php echo $i; ?>);" style="cursor: pointer;"><?php echo $form->$it_montoddd->output; ?></td>
			<td style = 'font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;' align="right" id="it_montod_val_<?php echo $i; ?>" onclick="xx(<?php echo $i; ?>);" style="cursor: pointer;"><?php echo $form->$it_saldod->output; ?></td>
		<?php
			}
		}
		if($cobranota=='S') { ?>
		<td align="right"><?php
			if($arr_parr[$i]['saldonoret']>0){
				echo image('list-add.png', 'Abonar sin retenci&oacute;n', array('id'=>'aboret_'.$i ,'style'=>'width:12px;cursor:pointer','onClick'=>'aboret('.$i.','.$arr_parr[$i]['saldonoret'].')' )).' ';
			}
			echo $form->$it_abonod->output;
		?></td>
		
		<td align="right" ><?php
			if($arr_parr[$i]['saldonoret']>0){
				echo image('list-add.png', 'Abonar sin retenci&oacute;n', array('id'=>'aboret_'.$i ,'style'=>'width:12px;cursor:pointer','onClick'=>'aboret('.$i.','.$arr_parr[$i]['saldonoret'].')' )).' ';
			}
			echo $form->$it_abono->output;
		?></td>
		
		<?php
		} 
		
		if($cobranota<>'S') { ?>
		<td align="right" style = 'font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;'><?php
			if($arr_parr[$i]['saldonoret']>0){
				echo image('list-add.png', 'Abonar sin retenci&oacute;n', array('id'=>'aboret_'.$i ,'style'=>'width:12px;cursor:pointer','onClick'=>'aboret('.$i.','.$arr_parr[$i]['saldonoret'].')' )).' ';
			}
			echo $form->$it_abono->output;
		?></td>
		
		<?php
		} ?>
		
		<td align="right"><?php echo $form->$it_ppago->output;  ?></td>
		<td align="right" style = 'font-weight:bold;color:#35526A;background-color:#FFFFFF;border-width: 1px;border-style: none;'><?php echo $form->$it_cambio->output; ?></td>
	</tr>
	<?php
		if(strlen($arr_parr[$i]['nromanual'])) $jqadd="$('#numero_${i}_val').text('".addslashes($arr_parr[$i]['nromanual'])."'); $('#numero_${i}_val').css('color','#B43104');";
	} ?>

	<?php 
	//SubTotal
	if($i==$h){ ?>
		<tr>
			<td style = 'text-align:center;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' colspan='3'>Sub-Totales:</td>
			<td style = 'text-align:right;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' id='subto_monto'></td>
			<td style = 'text-align:right;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' id='subto_saldo'></td>
			<td style = 'text-align:right;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' id='subto_montod'></td>
			<td style = 'text-align:right;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' id='subto_saldod'></td>
			<td style = 'text-align:right;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' id='subto_abono'></td>
			<td style = 'text-align:right;font-weight:bold;color:#000000;background-color:#E8D3AD;border-width: 1px;border-style: none;' id='subto_dif'></td>
		</tr>
	<?php }?>
	</tbody>
</table>


<table width='100%' align='center'>
	<tfoot>
	<tr>
		<td align="right" style='font-size: 1.6em;width:60%'><b><?php echo $form->monto->label; ?></b></td>
		<?php
		if($cobranota=='S') { ?>
		<td align="right" style='font-size: 1.6em;font-weight: bold;color: #066D06' id='totaldivisas'></td></td>
		<?php
		} ?>
		<td align="right" style='font-size: 1.6em;font-weight: bold;'><?php echo $form->monto->output; ?></td>
	</tr>
	</tfoot>
</table>
<?php } ?>

<table style="width:100%;border-collapse:collapse;padding:0px;background: #D7D7D7; "><tr>
	<td><?php echo $container_br.$container_bl;?></td>
	<td style="text-align:center"><?php echo $form->moneref->output; ?></td>
	<td style="text-align:right"><b><?php echo $form->nroex->label; ?></b> <?php echo $form->nroex->output; ?></td>
</tr></table>

<table width='100%' id='aplpago' style='background-color:#D9EAF4;'>
	<tr id='__ITPL__sfpa'>
		<td class="littletableheaderdet">Tipo<ds/td>
			<td class="littletableheaderdet">Moneda</td>
		<td class="littletableheaderdet">Requerido</td>
		<td class="littletableheaderdet" style='cursor: pointer;' title='Aplicar Redondeo' onclick='redondea();'><b>Entregado</b></td>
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
		$monedaa   = "monedaa_${i}";
		$requerido = "requerido_${i}";
		$montod    = "montod_${i}";
		$numref    = "numref_${i}";
		$monto     = "itmonto_${i}";
		$banco     = "banco_${i}";
		$cambio    = "cambio_${i}";
		$montodiv  = "montodiv_${i}";
		$moneda    = "moneda_${i}";
	?>
	<tr id='tr_sfpa_<?php echo $i; ?>'>
		<td class="littletablerow" nowrap><?php echo $form->$tipo->output  .$form->$cambio->output   ?></td>
		<td class="littletablerow" align="center"><b> <?php echo $form->$monedaa->output ?></b></td>
		<td class="littletablerow" align="center"><b><?php echo $form->$requerido->output ?></b></td>
		<td class="littletablerow" align="center"></b><?php echo $form->$montod->output ?></b></td>
		<td class="littletablerow">       <?php echo $form->$numref->output.$form->$moneda->output   ?></td>
		<td class="littletablerow">       <?php echo $form->$banco->output .$form->$montodiv->output ?></td>
		<td class="littletablerow" align="right"><?php echo $form->$monto->output ?></td>
		<?php if($form->_status!='show'){?>
			<td class="littletablerow" style='text-align:center'><a href=# onclick="del_sfpa(<?php echo $i; ?>);return false;"><?php echo img('images/delete.png'); ?></a></td></tr>
		<?php } ?>
	</tr>
	<?php } ?>
	<tr id='__UTPL__sfpa'>
		<td colspan='<?php echo ($form->_status!='show')? 8:7; ?>' class="littletableheaderdet">&nbsp;</td>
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
