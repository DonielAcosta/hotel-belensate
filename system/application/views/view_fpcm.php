<?php
/**
* ProteoERP
*
* @autor    Andres Hocevarr
* @license  GNU GPL v3
*/

$ccampos=$form->detail_fields['itfpcm'];
$campos='<tr id="tr_itfpcm_<#i#>">';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['nrocuota']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['fcuota']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['cuotafija']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['especial']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['totcuota']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['girocobro']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['interes']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['amortizacion']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccampos['saldo']['field'].'</td>';
$campos=$form->js_escape($campos);

$ccamposs=$form->detail_fields['fpcmv'];
$camposs='<tr id="tr_fpcmv_<#i#>">';
$camposs.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccamposs['nrocuotav']['field'].'</td>';
$camposs.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposs['pagov']['field'].'</td>';
$camposs.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposs['saldov']['field'].'</td>';
$camposs.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposs['interesv']['field'].'</td>';
$camposs.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposs['totalv']['field'].'</td>';
$camposs=$form->js_escape($camposs);

$ccamposa=$form->detail_fields['itfpcma'];
$camposa='<tr id="tr_itfpcma_<#i#>">';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccamposa['codigo']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccamposa['desca']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposa['precio']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposa['cana']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposa['importe']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposa['ingreso']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposa['pago']['field'].'</td>';
$camposa.=' <td class="littletablerow" style="border: 1px outset #000000;" align="right">'.$ccamposa['financia']['field'].'</td>';
$camposa.= '<td class="littletablerow" align=\'center\'><a href=# onclick="del_itfpcma(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$camposa=$form->js_escape($camposa);

echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
var itsnte_cont=<?php echo $form->max_rel_count['itfpcm']; ?>;
var itsnte_cont2=<?php echo $form->max_rel_count['fpcmv']; ?>;
var itsnte_cont3=<?php echo $form->max_rel_count['itfpcma']; ?>;
var sum1		= 0;
var sum2		= 0;
var sum3		= 0;
var imax		= 0;
var imin		= 0;
var icambia		= 0;
var imaxcuotaini= 0;
var imaxpagos	= 0;
var inrocuotas	= 0;
var iporcadmon	= 0;
var baseigt2	= 0;
var flagacc		= 0;
var autoriza	= 'N';

/*Valiables para bloqueo*/
var checkigt = 0;

$('#numero').prop('disabled', true);
$('#contrib').attr("readonly", "readonly");
/*$('#pago1').attr("readonly", "readonly");*/
$('#financia1').attr("readonly", "readonly");
$('#subtota').attr("readonly", "readonly");
$('#iva1').attr("readonly", "readonly");
$('#impuesto1').attr("readonly", "readonly");
$('#totafacmack').attr("readonly", "readonly");
/*$('#reteiva2').attr("readonly", "readonly");*/
$('#montoreteiva2').attr("readonly", "readonly");
$('#netomack').attr("readonly", "readonly");
/*$('#igt').attr("readonly", "readonly");*/
/*$('#montoigt').attr("readonly", "readonly");*/
$('#totpaga1').attr("readonly", "readonly");
/*$('#facgastos').attr("readonly", "readonly");*/
$('#impuesto2').attr("readonly", "readonly");
/*$('#totdft').attr("readonly", "readonly");/*
/*$('#reteislr').attr("readonly", "readonly");*/
/*$('#reteiva').attr("readonly", "readonly");*/
$('#montoreteiva').attr("readonly", "readonly");
$('#montoislr').attr("readonly", "readonly");
$('#totpaga2').attr("readonly", "readonly");
/*$('#seguro').attr("readonly", "readonly");*/
/*$('#mseguro').attr("readonly", "readonly");*/
$('#ingreso2').attr("readonly", "readonly");
$('#pago2').attr("readonly", "readonly");
$('#financia2').attr("readonly", "readonly");
$('#ingreso3').attr("readonly", "readonly");
$('#pago3').attr("readonly", "readonly");
$('#financia3').attr("readonly", "readonly");
$('#ingreso4').attr("readonly", "readonly");
$('#pago4').attr("readonly", "readonly");
$('#financia4').attr("readonly", "readonly");
$('#ingreso5').attr("readonly", "readonly");
$('#pago5').attr("readonly", "readonly");
$('#financia5').attr("readonly", "readonly");
$('#ingreso6').attr("readonly", "readonly");
$('#pago6').attr("readonly", "readonly");
$('#financia6').attr("readonly", "readonly");
$('#ingreso7').attr("readonly", "readonly");
$('#pago7').attr("readonly", "readonly");
$('#financia7').attr("readonly", "readonly");
$('#ingreso9').attr("readonly", "readonly");
$('#pago9').attr("readonly", "readonly");
$('#financia9').attr("readonly", "readonly");
$('#ingreso10').attr("readonly", "readonly");
$('#pago10').attr("readonly", "readonly");
$('#financia10').attr("readonly", "readonly");
$('#ingreso8').attr("readonly", "readonly");
$('#pago8').attr("readonly", "readonly");
$('#financia8').attr("readonly", "readonly");
/*$('#flat').attr("readonly", "readonly");*/
/*$('#mflat').attr("readonly", "readonly");*/
$('#negociado1').attr("readonly", "readonly");
$('#negociado2').attr("readonly", "readonly");
$('#negociado3').attr("readonly", "readonly");
$('#prestamo1').attr("readonly", "readonly");
$('#prestamo2').attr("readonly", "readonly");
$('#prestamo3').attr("readonly", "readonly");
$('#contado2').attr("readonly", "readonly");
$('#contado3').attr("readonly", "readonly");
$('#tasa1').attr("readonly", "readonly");
$('#ccobranza').attr("readonly", "readonly");

if($('#cod_cli').val()!=''){
	$('#table1').show();
}else{
	$('#table1').hide();
}

$('#tablecuotaf').hide();

if($('#contrib').val()!=''){
	if($('#contrib').val()!='E'){
		$('#mtp').text('ORDINARIO');
		$('#mtp').css("background", "#203864");
		$('#reteiva2').val(0);
		$('#igt').val(0);
	}else if($('#contrib').val()=='E'){
		$('#mtp').text('ESPECIAL');
		$('#mtp').css("background", "#203864");
		$('#reteiva2').val(75);
		$('#igt').val(3);
	}else{
		$('#mtp').css("background", "#FFFFFF");
		$('#reteiva2').val(0);
		$('#igt').val(0);
	}
}else{
	$('#mtp').css("background", "#FFFFFF");
}

$('#mvh').text($('#vehiculo').val());

$(document).ready(function() {
	if($('#igt2').val()===''){
		$('#igt2').val(0);
	}
	
	$( "#maintabcontainer" ).tabs();
	
	$('#accescodigo').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"codcli":$('#cod_cli').val(), "q":req.term},
				success:
					function(data){
						var sugiere = [];
						$.each(data,
							function(i, val){
								sugiere.push( val );
							}
						);
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigoa').attr("readonly", "readonly");
			$('#codigoa').val(ui.item.codigo);
			$('#accesdescrip').val(ui.item.descrip);
			$('#accesorios').val(ui.item.precio1);
			$('#ingreso9').val(ui.item.precio1);
			$('#pago9').val(ui.item.precio1);
			totaliza();
		}
	});
	
	$('#cod_cli').autocomplete({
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
			$('#cod_cli').attr("readonly", "readonly");
			$('#nombre').val(ui.item.nombre);
			$('#rifci').val(ui.item.rifci);
			$('#contrib').val(ui.item.tiva);

			$('#mtp').css("background", "#203864");
			if(ui.item.tiva!='E'){
				$('#mtp').text('ORDINARIO');
				$('#reteiva2').val(0);
				/*$('#igt').val(0);*/
				$('#reteiva').val(0);
				/*$('#reteislr').val(0);*/
			}else{
				$('#mtp').text('ESPECIAL');
				$('#reteiva2').val(75);
				/*$('#igt').val(3);*/
				$('#reteiva').val(75);
				/*$('#reteislr').val(2);*/
			}
			
			var flag = Number($('#flag2').text());
			$('#flag2').text(Number(flag+1));
			abreform();
			
		}
	});

	/*DESCOMENTAR SI SE USA INPUT
	$('#codigoa').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"codcli":$('#cod_cli').val(), "q":req.term},
				success:
					function(data){
						var sugiere = [];
						$.each(data,
							function(i, val){
								sugiere.push( val );
							}
						);
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigoa').attr("readonly", "readonly");
			$('#codigoa').val(ui.item.codigo);
			$('#vehiculo').val(ui.item.descrip);
			$('#mvh').text(ui.item.descrip);
			$('#importe1').val(ui.item.precio1);
			$('#ingreso1').val(ui.item.precio1);
			$('#anho').val(ui.item.alto);
			calpago1();
			calpago2();
			
			revisacfpcm();
			
			setTimeout(
				function recargar(){
					abreform();
					console.log('Tasas de interes: '+imax+', '+imin+', '+icambia);
				},
				1500
			);
		}
	});
	*/

	/*RECALCULA AL ABRIR EL DIALOGO, ACTIVAR A CONVENIENCIA
	setTimeout(
		function recargar(){
			calculatotates();
			totaliza();
		},
		1500
	);
	*/
	
	$('#tipocuota').empty();
	var negocia = $('#negocia').val();
	if(negocia === ''){
		$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
	}else if(negocia == 'CONTADO'){
		$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
		$('#tipocuota').append($('<option>').val('S').text('SIN FINANCIAMIENTO'));
	}else{
		$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
		$('#tipocuota').append($('<option>').val('C').text('CONTADO'));
		$('#tipocuota').append($('<option>').val('V').text('VARIABLE'));
		$('#tipocuota').append($('<option>').val('F').text('FIJA'));
	}
	
	if($('#codigoa').val()!=''){
		/*revisacfpcm();*/
		setTimeout(
			function asume(){
				totaliza('flat');
				totalizavariables();
				nrocuotasini();
				revisacfpcmini();
				otrosdetalles();
				calculatotates();
			},
			1000
		);
	}
	
	/*$('#tableacc').hide();*/
	
	tablaacc();
	/*limpiaacc();*/
	
	setTimeout(function() {
		$('#cod_cli').focus();
	}, 50);
});

function revisacfpcmini(){
	console.log('revisacfpcmini');
	var flag = Number($('#flag2').text());
	
	$.ajax({
		url: "<?php echo site_url('ventas/fpcm/validacfpcm'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'codigoa': $('#codigoa').val() },
		success: function(data){
			if(data.existe=='S'){
				if(flag < 3)$('#flag2').text(Number(flag+1));
				/*Asigna valores desde cfpcm*/
				imax 		= Number(data.tasainteresmax);
				imin 		= Number(data.tasainteresmin);
				icambia 	= Number(data.tasacuotas);
				imaxcuotaini= Number(data.maxcuotaini);
				imaxpagos	= Number(data.maxpagos);
				inrocuotas	= Number(data.nrocuotas);
				iporcadmon	= Number(data.porcadmon);
				$('#padmon').text(iporcadmon+'%');
				$('#codsprv').css("background", "#000000");
				if(data.fiscal=='E'){
					$('#codsprv').text('Prov: '+data.cod_prv+'-Especial');
				}else{
					$('#codsprv').text('Prov: '+data.cod_prv+'-Ordinario');
				}
				
				if(data.fiscal=='E'){
					$('#igt').val(3);
				}else{
					$('#igt').val(0);
				}
				cambianrocuotas();
				cambiamaxpagos();
				cambiamaxcuotas();
				/*cambiacuota2();*/
			}else if(data.existe=='N'){
				$('#flag2').text(Number(flag+0));
				$('#msj').text('El vehículo no está parametrizado');
			}else{
				$('#flag2').text(Number(flag+0));
				$('#msj').text('El vehículo no está parametrizado');
			}
		}
	});
}

function nrocuotasini(){
	console.log('nrocuotasini');
	var negocia = $('#negocia').val();
	$('#nrocuotas2').empty();
	/*inrocuotas = Number(inrocuotas+1);*/
	if(negocia == 'CREDITO'){
		inrocuotas = 36;
		for (let i = 0; i < inrocuotas ; i++) {
			$('#nrocuotas2').append($('<option>').val(i).text(i));
		}
	}
}

function otrosdetalles(){
	var numero = $('#numero').val();
	console.log('otrosdetalles: '+numero);
	
	if(numero != ''){
		$.ajax({
			url:  "<?php echo site_url('ventas/fpcm/otrosdetalles'); ?>",
			type: "POST",
			dataType: "json",
			data: {"numero": numero},
			success:
			function(data){
				if(data.msj == 'B'){
					alert('Ocurrió un problema interno. Contacte soporte.');
				}else{
					$('#nrocuotas2').val(data.nrocuotas2);
					$('#tipocuota').val(data.tipocuota);
					$('#canapagos').val(data.canapagos);
					
					if(data.autoriza == 'S'){
						$('#msj').text('Propuesta autorizada.');
						$('#tasa1').removeAttr("readonly");
						$('#ccobranza').removeAttr("readonly");
					}
				}
			},
		});
	}
}

function cambiavehiculo(){
	var codigoa = $('#codigoa').val();
	
	$.ajax({
		url:  "<?php echo site_url('ventas/fpcm/buscasinv'); ?>",
		type: "POST",
		dataType: "json",
		data: {"codigo":codigoa},
		success:
		function(data){
			if(data.existe=='S'){
				$('#vehiculo').attr("readonly", "readonly");
				$('#vehiculo').val(data.descrip);
				$('#mvh').text(data.descrip);
				$('#importe1').val(data.precio1);
				$('#ingreso1').val(data.precio1);
				$('#anho').val(data.alto);
				$('#valorseguro').val(data.precio1);
				calpago1();
				calpago2();/*recalculo*/
				
				revisacfpcm();/*Busca relacion con la configuracion en cfpcm*/
				
				setTimeout(
					function recargar(){
						abreform();
						console.log('Tasas de interes: '+imax+', '+imin+', '+icambia);
					},
					1500
				);
			}else{
				$('#msj').text('Ocurrio un problema interno. Contacte soporte');
			}
		},
	})
}

/*Busca relacion con la configuracion en cfpcm*/
function revisacfpcm(){
	console.log('revisacfpcm');
	var flag = Number($('#flag2').text());
	
	$.ajax({
		url: "<?php echo site_url('ventas/fpcm/validacfpcm'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'codigoa': $('#codigoa').val() },
		success: function(data){
			if(data.existe=='S'){
				if(flag < 3)$('#flag2').text(Number(flag+1));
				/*Asigna valores desde cfpcm*/
				$('#inicial').val(Number(data.porcinicial));
				$('#setra').val(Number(data.setra));
				$('#titulo').val(Number(data.titulo));
				$('#ingreso7').val(Number(data.titulo));
				$('#pago7').val(Number(data.titulo));
				$('#seguro').val(Number(data.porcseguro));
				$('#flat').val(Number(data.porcflat));
				$('#ccobranza').val(Number(data.cobranza));
				imax 		= Number(data.tasainteresmax);
				imin 		= Number(data.tasainteresmin);
				icambia 	= Number(data.tasacuotas);
				imaxcuotaini= Number(data.maxcuotaini);
				imaxpagos	= Number(data.maxpagos);
				inrocuotas	= Number(data.nrocuotas);
				iporcadmon	= Number(data.porcadmon);
				$('#padmon').text(iporcadmon+'%');
				$('#codsprv').css("background", "#000000");
				if(data.fiscal=='E'){
					$('#codsprv').text('Prov: '+data.cod_prv+'-Especial');
				}else{
					$('#codsprv').text('Prov: '+data.cod_prv+'-Ordinario');
				}
				
				if(data.fiscal=='E'){
					$('#igt').val(3);
				}else{
					$('#igt').val(0);
				}
				cambianrocuotas();
				cambiamaxpagos();
				cambiamaxcuotas();
				cambiacuota2();
				brecalcula();
			}else if(data.existe=='N'){
				$('#flag2').text(Number(flag+0));
				$('#msj').text('El vehículo no está parametrizado');
			}else{
				$('#flag2').text(Number(flag+0));
				$('#msj').text('El vehículo no está parametrizado');
			}
		}
	});
}

/*Nro de Cuotas del financiamiento proviene del campo "nrocuotas" de cfpcm"*/
function cambianrocuotas(){
	let codigo = $('#codigoa').val();
	console.log('cambianrocuotas: '+codigo);
	$('#nrocuotas2').empty();
	inrocuotas = Number(inrocuotas+1);
	for (let i = 0; i < inrocuotas ; i++) {
		$('#nrocuotas2').append($('<option>').val(i).text(i));
	}
}

/*Nro de cuotas especiales*/
function cambiamaxpagos(){
	console.log('cambiamaxpagos');
	imaxpagos = Number(imaxpagos+1);
	for (let i = 1; i < imaxpagos ; i++) {
		$('#canapagos').append($('<option>').val(i).text(i));
	}
}

/*Nuero de cuotas para opcion variable proviene del campo "maxcuotaini" de cfpcm */
function cambiamaxcuotas(){
	console.log('cambiamaxcuotas');
	imaxcuotaini = Number(imaxcuotaini+1);
	for (let i = 1; i < imaxcuotaini ; i++) {
		$('#nrocuotas1').append($('<option>').val(i).text(i));
	}
}

function abreform(origen=''){
	var negocia = $('#negocia').val();
	var nrocuota= $('#nrocuotas2').val();
	var codigo	= $('#codigoa').val();
	
	if(origen=='C'){
		var flag = Number($('#flag2').text());
		flag = Number(flag+1);
		$('#flag2').text(flag);
	}else{
		var flag = Number($('#flag2').text());
	}
	
	console.log('abreform: '+origen+' flag: '+flag+' negocia: '+negocia+' nrocuota: '+nrocuota+' codigo: '+codigo);
	
	if(flag==3 && negocia=='CONTADO'){
		$('#table1').show();
		$('#flag3').text(1);
		changeaccion('S');
		$('#negocia').val('CONTADO'); // Para que no cambie
		$('#inicial').val(100);
		calpago1();
		click9();
		$('#inicial').attr("readonly", "readonly");
	}else if(flag==3 && negocia=='CREDITO' && nrocuota>0){
		$('#inicial').prop('readonly', false);
		$('#table1').show();
		$('#flag3').text(1);
		if(codigo != 'FINANCIA')changeaccion('S');
	}else if(flag==3 && negocia=='CREDITO' && nrocuota==0){
		$('#inicial').prop('readonly', false);
		//alert('Para la modalidad de crédito, es necesario que indique la cantidad de cuotas.');
		$('#nrocuotas2').css('background-color','#B42828');
	}else if(flag==1){
		
	}else{
		$('#table1').hide();
	}
}

function totaliza(origen=''){
	console.log('totaliza origen: '+origen);
	
	/*Suma accesorios*/
	var arr		= $('input[name^="codigo_"]');
	var importe	= 0;
	var ingreso	= 0;
	var pago	= 0;
	var financia	= 0;
	var simporte= 0;
	var singreso= 0;
	var spago	= 0;
	var sfinancia= 0;
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			importe = Number($('#importe_'+ind).val());
			ingreso = Number($('#ingreso_'+ind).val());
			pago	= Number($('#pago_'+ind).val());
			financia = Number($('#financia_'+ind).val());
			
			simporte= Number(importe+simporte);
			singreso= Number(ingreso+singreso);
			spago	= Number(pago+spago);
			sfinancia= Number(financia+sfinancia);
		}
	});
	/*Fin suma accesorios*/
	
	var ingreso1 = Number($('#ingreso1').val());
	var ingreso2 = Number($('#ingreso2').val());
	var ingreso3 = Number($('#ingreso3').val());
	var ingreso4 = Number($('#ingreso4').val());
	var ingreso5 = Number($('#ingreso5').val());
	var ingreso6 = Number($('#ingreso6').val());
	var ingreso7 = Number($('#ingreso7').val());
	var ingreso8 = Number($('#ingreso8').val());
	var ingreso9 = 0; /*Number($('#ingreso9').val());*/
	var ingreso10= Number($('#ingreso10').val());
	sum1 = Number(ingreso1+ingreso2+ingreso3+ingreso4+ingreso5+ingreso6+ingreso7+ingreso8+ingreso9+ingreso10+singreso);
	/*$('#negociado3').val(roundNumber(sum1,2));*/
	$('#tot1').text(nformat(sum1,2));

	var pago1 = Number($('#pago1').val());
	var pago2 = Number($('#pago2').val());
	var pago3 = Number($('#pago3').val());
	var pago4 = Number($('#pago4').val());
	var pago5 = Number($('#pago5').val());
	var pago6 = Number($('#pago6').val());
	var pago7 = Number($('#pago7').val());
	var pago8 = Number($('#pago8').val());
	var pago9 = 0; /*Number($('#pago9').val());*/
	var pago10= Number($('#pago10').val());
	sum2 = Number(pago1+pago2+pago3+pago4+pago5+pago6+pago7+pago8+pago9+pago10+spago);
	$('#negociado1').val(roundNumber(sum2,2));
	$('#tot2').text(nformat(sum2,2));

	var financia1 = Number($('#financia1').val());
	var financia2 = Number($('#financia2').val());
	var financia3 = Number($('#financia3').val());
	var financia4 = Number($('#financia4').val());
	var financia5 = Number($('#financia5').val());
	var financia6 = Number($('#financia6').val());
	var financia7 = Number($('#financia7').val());
	var financia8 = Number($('#financia8').val());
	var financia9 = 0; /*Number($('#financia9').val());*/
	var financia10= Number($('#financia10').val());
	sum3 = Number(financia1+financia2+financia3+financia4+financia5+financia6+financia7+financia8+financia9+financia10+sfinancia);
	$('#negociado2').val(roundNumber(sum3,2));
	$('#prestamo2').val(roundNumber(sum3,2));
	$('#tot3').text(nformat(sum3,2));

	totaliza2();
	
	/*Calcula flat*/
	if(origen!='flat' && origen!='r'){
		var mflat	= $('#mflat').val();
		var baseflat = Number(sum3-mflat);		
		$('#baseflat').val(roundNumber(baseflat,2));
		var flat 	= Number($('#flat').val());
		var pflat= Number((baseflat*flat)/100);
		$('#mflat').val(roundNumber(pflat,2));
		
		var valor1= Number($('#pago8').val());
		var valor2= Number($('#financia8').val());
		$('#ingreso8').val(roundNumber(pflat,2));
		
		if(valor1!=0){
			$('#pago8').val(roundNumber(pflat,2));
			$('#financia8').val(0);
		}
		if(valor2!=0){
			$('#pago8').val(0);
			$('#financia8').val(roundNumber(pflat,2));
		}
		if(valor1==0 && valor2==0){
			$('#pago8').val(roundNumber(mflat,2));
			$('#financia8').val(0);
		}
	}
}

function totaliza_old(origen=''){
	console.log('totaliza origen: '+origen);
	
	/*Suma accesorios*/
	var arr		= $('input[name^="codigo_"]');
	var importe	= 0;
	var ingreso	= 0;
	var pago	= 0;
	var financia	= 0;
	var simporte= 0;
	var singreso= 0;
	var spago	= 0;
	var sfinancia= 0;
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			importe = Number($('#importe_'+ind).val());
			ingreso = Number($('#ingreso_'+ind).val());
			pago	= Number($('#pago_'+ind).val());
			financia = Number($('#financia_'+ind).val());
			
			simporte= Number(importe+simporte);
			singreso= Number(ingreso+singreso);
			spago	= Number(pago+spago);
			sfinancia= Number(financia+sfinancia);
		}
	});
	/*Fin suma accesorios*/
	
	var ingreso1 = Number($('#ingreso1').val());
	var ingreso2 = Number($('#ingreso2').val());
	var ingreso3 = Number($('#ingreso3').val());
	var ingreso4 = Number($('#ingreso4').val());
	var ingreso5 = Number($('#ingreso5').val());
	var ingreso6 = Number($('#ingreso6').val());
	var ingreso7 = Number($('#ingreso7').val());
	var ingreso8 = Number($('#ingreso8').val());
	var ingreso9 = 0; /*Number($('#ingreso9').val());*/
	var ingreso10= Number($('#ingreso10').val());
	sum1 = Number(ingreso1+ingreso2+ingreso3+ingreso4+ingreso5+ingreso6+ingreso7+ingreso8+ingreso9+ingreso10+singreso);
	/*$('#negociado3').val(roundNumber(sum1,2));*/
	$('#tot1').text(nformat(sum1,2));

	var pago1 = Number($('#pago1').val());
	var pago2 = Number($('#pago2').val());
	var pago3 = Number($('#pago3').val());
	var pago4 = Number($('#pago4').val());
	var pago5 = Number($('#pago5').val());
	var pago6 = Number($('#pago6').val());
	var pago7 = Number($('#pago7').val());
	var pago8 = Number($('#pago8').val());
	var pago9 = 0; /*Number($('#pago9').val());*/
	var pago10= Number($('#pago10').val());
	sum2 = Number(pago1+pago2+pago3+pago4+pago5+pago6+pago7+pago8+pago9+pago10+spago);
	$('#negociado1').val(roundNumber(sum2,2));
	$('#tot2').text(nformat(sum2,2));

	var financia1 = Number($('#financia1').val());
	var financia2 = Number($('#financia2').val());
	var financia3 = Number($('#financia3').val());
	var financia4 = Number($('#financia4').val());
	var financia5 = Number($('#financia5').val());
	var financia6 = Number($('#financia6').val());
	var financia7 = Number($('#financia7').val());
	var financia8 = Number($('#financia8').val());
	var financia9 = 0; /*Number($('#financia9').val());*/
	var financia10= Number($('#financia10').val());
	sum3 = Number(financia1+financia2+financia3+financia4+financia5+financia6+financia7+financia8+financia9+financia10+sfinancia);
	$('#negociado2').val(roundNumber(sum3,2));
	$('#prestamo2').val(roundNumber(sum3,2));
	$('#tot3').text(nformat(sum3,2));

	totaliza2();
	
	/*Calcula flat*/
	if(origen!='flat' && origen!='r'){
		var mflat	= $('#mflat').val();
		var baseflat = Number(sum3-mflat);		
		$('#baseflat').val(roundNumber(baseflat,2));
		var flat 	= Number($('#flat').val());
		var pflat= Number((baseflat*flat)/100);
		$('#mflat').val(roundNumber(pflat,2));
		
		var valor1= Number($('#pago8').val());
		var valor2= Number($('#financia8').val());
		$('#ingreso8').val(roundNumber(pflat,2));
		
		if(valor1!=0){
			$('#pago8').val(roundNumber(pflat,2));
			$('#financia8').val(0);
		}
		if(valor2!=0){
			$('#pago8').val(0);
			$('#financia8').val(roundNumber(pflat,2));
		}
		if(valor1==0 && valor2==0){
			$('#pago8').val(roundNumber(mflat,2));
			$('#financia8').val(0);
		}
	}
}

function totaliza2(){
	console.log('totaliza2');
	
	var nego1 = Number($('#negociado1').val());
	var nego2 = Number($('#negociado2').val());
	$('#negociado3').val(roundNumber(nego1+nego2,2));

	var cont1 = Number($('#contado1').val());
	var cont2 = Number($('#contado2').val());
	$('#contado3').val(roundNumber(cont1+cont2,2));

	var pres1 = Number($('#prestamo1').val());
	var pres2 = Number($('#prestamo2').val());
	$('#prestamo3').val(roundNumber(pres1+pres2,2));
}

function changeimporte1(){
	console.log('changeimporte1');
	var importe = Number($('#importe1').val());
	$('#ingreso1').val(importe);
	calpago1();
	calpago9();
	calpago10();
	calpago2();/*recalculo*/
	totaliza();
	desanclaigt();
	desanclaigt2();
}

function changeingreso1(){
	console.log('changeingreso1');
	var ingreso = Number($('#ingreso1').val());
	$('#importe1').val(ingreso);
	calpago1();
	totaliza();
}

function changepago1(){
	console.log('changepago1');
	var importe = Number($('#importe1').val());
	var pago 	= Number($('#pago1').val());
	
	if(importe>0){
		var porc = roundNumber((pago/importe)*100,2);
		$('#inicial').val(porc);
		var resta= roundNumber(importe-pago,2);
		$('#financia1').val(resta);
		totaliza();
	}
}

function calpago1(origen=''){
	console.log('calpago1');
	var inicial = Number($('#inicial').val());
	var importe = Number($('#importe1').val());

	if(inicial>0 && importe>0){
		var pago	= Number((importe*inicial)/100);
		var financia= Number(importe-pago);
		$('#pago1').val(roundNumber(pago,2));
		$('#financia1').val(roundNumber(financia,2));
	}else{
		$('#pago1').val(0);
		$('#financia1').val(0);
	}
	totaliza(origen);
}

function calpago2(origen=''){
	console.log('calpago2');
	var factmack= Number($('#factmack').val());
	var setra 	= Number($('#setra').val());
	var pago 	= Number($('#pago2').val());
	var financia= Number($('#financia2').val());
	var suma	= Number(factmack+setra);
	$('#subtota').val(roundNumber(suma,2));
	$('#ingreso2').val(roundNumber(setra,2));

	if(pago>0 && financia==0){
		$('#pago2').val(roundNumber(setra,2));
		$('#financia2').val(0);
	}else if(pago==0 && financia>0){
		$('#pago2').val(0);
		$('#financia2').val(roundNumber(setra,2));
	}else{
		$('#pago2').val(roundNumber(setra,2));
		$('#financia2').val(0);
	}

	calpago3(origen);
	calpago4();
	calpago5();
	calpago6();
	
	if(origen!='r'){
		calpago7();
	}else{
		var firstDiv = $('#igt');
		var currentBgColor = firstDiv.css('background-color');
		if(currentBgColor!='rgb(255, 255, 0)'){
			calpago7();
		}
	}
	
	calpago8();
	calpago9(origen);
	calpago10(origen);
	totaliza();
	desanclafacgastos(origen);
	desanclaigt(origen);
	desanclaigt2(origen);
}

function click1(){
	console.log('click1');
	var setra 	= Number(roundNumber($('#setra').val(),2));

	if(setra>0){
		$('#ingreso2').val(setra);
		$('#pago2').val(setra);
		$('#financia2').val(0);
		totaliza();
	}
}

function click2(){
	console.log('click2');
	if($('#inicial').val() == 100)return false;
	var setra 	= Number(roundNumber($('#setra').val(),2));

	if(setra>0){
		$('#ingreso2').val(setra);
		$('#pago2').val(0);
		$('#financia2').val(setra);
		totaliza();
	}
}

function clickcorreige1(){
	console.log('clickcorreige1');
	var setra = Number($('#setra').val());
	var valor = Number($('#ingreso2').val());
	
	if(valor>0){
		$('#ingreso2').val(0);
		$('#pago2').val(0);
		$('#financia2').val(0);
	}else{
		$('#ingreso2').val(setra);
		$('#pago2').val(setra);
		$('#financia2').val(0);
	}
	totaliza();
}

function calpago3(origen){
	console.log('calpago3');
	var factmack= Number($('#factmack').val());
	var iva		= Number($('#iva1').val());
	var pago 	= Number($('#pago3').val());
	var financia = Number($('#financia3').val());
	var rete	= Number($('#montoreteiva2').val());

	if(factmack>0 && iva>0){
		var totaiva = Number((factmack*iva)/100);
		$('#impuesto1').val(roundNumber(totaiva,2));
		$('#ingreso3').val(roundNumber(totaiva-rete,2));
	}else{
		$('#impuesto1').val(0);
	}

	if(iva>0){
		if(pago>0 && financia==0){
			$('#pago3').val(roundNumber(totaiva-rete,2));
			$('#financia3').val(0);
		}else if(pago==0 && financia>0){
			$('#pago3').val(0);
			$('#financia3').val(roundNumber(totaiva-rete,2));
		}else{
			$('#pago3').val(roundNumber(totaiva-rete,2));
			$('#financia3').val(0);
		}
	}else{
		$('#ingreso3').val(0);
		$('#pago3').val(0);
		$('#financia3').val(0);
	}

	calpago4();
	calpago9(origen);
	totaliza();
	desanclafacgastos(origen);
}

function click3(){
	console.log('click3');
	var valor 	= Number($('#impuesto1').val());
	var rete	= Number($('#montoreteiva2').val());

	if(valor>0){
		$('#ingreso3').val(valor-rete);
		$('#pago3').val(valor-rete);
		$('#financia3').val(0);
		totaliza();
	}
}

function click4(){
	console.log('click4');
	if($('#inicial').val() == 100)return false;
	var valor 	= Number($('#impuesto1').val());
	var rete	= Number($('#montoreteiva2').val());
	
	if(valor>0){
		$('#ingreso3').val(valor-rete);
		$('#pago3').val(0);
		$('#financia3').val(valor-rete);
		totaliza();
	}
}

function clickcorreige2(){
	console.log('clickcorreige2');
	var impu 	= Number($('#impuesto1').val());
	var valor 	= Number($('#ingreso3').val());
	var rete	= Number($('#montoreteiva2').val());
	
	if(valor>0){
		$('#ingreso3').val(0);
		$('#pago3').val(0);
		$('#financia3').val(0);
	}else{
		$('#ingreso3').val(impu-rete);
		$('#pago3').val(impu-rete);
		$('#financia3').val(0);
	}
	totaliza();
}

function calpago4(){
	console.log('calpago4');
	var subtota	= Number($('#subtota').val());
	var iva		= Number($('#impuesto1').val());
	var total	= Number(subtota+iva);
	$('#totafacmack').val(roundNumber(total,2));
}

function calpago5(){
	console.log('calpago5');
	var rete = Number($('#reteiva2').val());
	var iva1 = Number($('#impuesto1').val());

	if(rete>0 && iva1>0){
		var iva2 = Number((rete*iva1)/100);
		$('#montoreteiva2').val(roundNumber(iva2,2));
	}else{
		$('#montoreteiva2').val(0);
	}
}

function calpago6(){
	console.log('calpago6');
	var tota = Number($('#totafacmack').val());
	var rete = Number($('#montoreteiva2').val());

	if(tota>0){
		var suma = Number(tota-rete);
		$('#netomack').val(roundNumber(suma,2));
		$('#baseigt1').val(roundNumber(suma,2));
	}
}

function changeigt(){
	console.log('changeigt');
	calpago7();
	anclaigt();
}

function anclaigt(){
	console.log('anclaigt');
	$('#igt').css('background-color','#FFFF00');
	$('#montoigt').css('background-color','#FFFF00');
	$('#ingreso4').css('background-color','#FFFF00');
	$('#pago4').css('background-color','#FFFF00');
	$('#financia4').css('background-color','#FFFF00');
}

function desanclaigt(origen=''){
	console.log('anclaigt');
	if(origen!='r'){
		$('#igt').css('background-color','#FFFFFF');
		$('#montoigt').css('background-color','#FFFFFF');
		$('#ingreso4').css('background-color','#FFFFFF');
		$('#pago4').css('background-color','#FFFFFF');
		$('#financia4').css('background-color','#FFFFFF');
		$('#igt').removeAttr("readonly");
		$('#baseigt1').removeAttr("readonly");
		$('#montoigt').removeAttr("readonly");
	}
}

function validachange1(){
	console.log('validachange1');
	var firstDiv = $('#igt');
    var currentBgColor = firstDiv.css('background-color');
    if(currentBgColor==='rgb(255, 255, 0)'){
	 $('#baseigt1').attr("readonly", "readonly");
	 $('#igt').attr("readonly", "readonly");
	 $('#montoigt').attr("readonly", "readonly");
	}else{
	 $('#baseigt1').removeAttr("readonly");
	 $('#igt').removeAttr("readonly");
	 $('#montoigt').removeAttr("readonly");
	}
	
	console.log('validachange1: '+checkigt);
}

function recal_igt(){
	console.log('recal_igt');
	var mack = Number($('#netomack').val());
	$('#baseigt1').val(mack);
	desanclaigt();
	calpago7();
}

function changeigt2(){
	console.log('changeigt');
	calpago11();
	calpago14();
	anclaigt2();
}

function calpago7(){
	console.log('calpago7');
	var neto 	= Number($('#netomack').val()); /*antes*/
	var neto 	= Number($('#baseigt1').val()); /*ahora*/
	var igt	 	= Number($('#igt').val());
	var ingreso	= Number($('#ingreso4').val());
	var pago	= Number($('#pago4').val());
	var financia	= Number($('#financia4').val());
	var percep	= Number((neto*igt)/100);
	
	$('#montoigt').val(roundNumber(percep,2));
	
	if(pago==0 && financia==0){
		$('#ingreso4').val(roundNumber(percep,2));
		$('#pago4').val(roundNumber(percep,2));
		$('#financia4').val(0);
	}else if(pago>0 && financia==0){
		$('#ingreso4').val(roundNumber(percep,2));
		$('#pago4').val(roundNumber(percep,2));
		$('#financia4').val(0);
	}else if(pago==0 && financia>0){
		$('#ingreso4').val(roundNumber(percep,2));
		$('#pago4').val(0);
		$('#financia4').val(roundNumber(percep,2));
	}else{
		$('#ingreso4').val(roundNumber(percep,2));
		$('#pago4').val(roundNumber(percep,2));
		$('#financia4').val(0);
	}
}

function click5(){
	console.log('click5');
	var valor 	= Number($('#montoigt').val());

	if(valor>0){
		$('#ingreso4').val(valor);
		$('#pago4').val(valor);
		$('#financia4').val(0);
		totaliza();
	}
}

function click6(){
	console.log('click6');
	if($('#inicial').val() == 100)return false;
	var valor 	= Number($('#montoigt').val());
	
	if(valor>0){
		$('#ingreso4').val(valor);
		$('#pago4').val(0);
		$('#financia4').val(valor);
		totaliza();
	}
}

function click7(){
	console.log('click7');
	var valor 	= Number($('#totpaga2').val());

	if(valor>0){
		$('#ingreso5').val(valor);
		$('#pago5').val(valor);
		$('#financia5').val(0);
		totaliza();
	}
}

function click8(){
	console.log('click8');
	if($('#inicial').val() == 100)return false;
	var valor 	= Number($('#totpaga2').val());
	
	if(valor>0){
		$('#ingreso5').val(valor);
		$('#pago5').val(0);
		$('#financia5').val(valor);
		totaliza();
	}
}

function clickcorreige3(){
	console.log('clickcorreige3');
	var impu 	= Number($('#montoigt').val());
	var valor 	= Number($('#ingreso4').val());
	
	if(valor>0){
		$('#ingreso4').val(0);
		$('#pago4').val(0);
		$('#financia4').val(0);
	}else{
		$('#ingreso4').val(impu);
		$('#pago4').val(impu);
		$('#financia4').val(0);
	}
	totaliza();
}

function clickcorreige4(){
	console.log('clickcorreige4');
	var impu 	= Number($('#totpaga2').val());
	var valor 	= Number($('#ingreso5').val());
	
	if(valor>0){
		$('#ingreso5').val(0);
		$('#pago5').val(0);
		$('#financia5').val(0);
	}else{
		$('#ingreso5').val(impu);
		$('#pago5').val(impu);
		$('#financia5').val(0);
	}
	totaliza();
}

function calpago8(){
	console.log('calpago8');
	var neto = Number($('#netomack').val());
	var perce= Number($('#montoigt').val());
	var suma = Number(neto+perce);
	$('#totpaga1').val(roundNumber(suma,2));
}

function calpago9(origen){
	console.log('calpago9 origen: '+origen);
	var importe = Number($('#importe1').val());
	var iva 	= Number($('#impuesto1').val());
	/*var suma 	= Number((importe+iva)*0.03);
	var suma 	= Number((importe+iva)*(iporcadmon/100)); Modificado*/
	var suma 	= Number((importe)*(iporcadmon/100));
	
	if(origen!='r'){
		$('#facgastos').val(roundNumber(suma,2));
	}else{
		var firstDiv = $('#facgastos');
		var currentBgColor = firstDiv.css('background-color');
		if(currentBgColor==='rgb(255, 255, 0)'){
			
		}else{
			$('#facgastos').val(roundNumber(suma,2));
		}
	}
	
	calpago12();
	calpago13();
	calpago14();
	calpago15();
}

function changefacgastos(){
	console.log('changefacgastos');
	calpago10(); /*agregado*/
	calpago11(); /*agregado*/
	calpago12();
	calpago13();
	calpago14();
	calpago15();
	cbaseigt2();
	anclafacgastos();
	desanclaigt2();
}

function anclafacgastos(){
	console.log('anclafacgastos');
	$('#facgastos').css('background-color','#FFFF00');
}

function desanclafacgastos(origen=''){
	console.log('desanclafacgastos');
	if(origen!='r'){
		$('#facgastos').css('background-color','#FFFFFF');
		$('#facgastos').removeAttr("readonly");
	}
}

function validachange2(){
	console.log('validachange2');
	 var firstDiv = $('#facgastos');
     var currentBgColor = firstDiv.css('background-color');
     if(currentBgColor==='rgb(255, 255, 0)'){
		 $('#facgastos').attr("readonly", "readonly");
	 }else{
		 $('#facgastos').removeAttr("readonly");
	 }
	 
	 console.log('validachange2: '+checkigt);
}

function recal_facgastos(){
	desanclafacgastos();
	calpago9();
}

function calpago10(origen=''){
	console.log('calpago10');
	var facgastos= Number($('#facgastos').val());
	var iva		 = Number($('#iva2').val());

	if(facgastos>0 && iva>0){
		var totaiva = Number((facgastos*iva)/100);
		$('#impuesto2').val(roundNumber(totaiva,2));
	}else{
		$('#impuesto2').val(0);
	}

	calpago11(origen);
}

function changedft(){
	console.log('changedft');
	totaliza();
}

function calpago11(origen=''){
	console.log('calpago11');
	var facgastos= Number($('#facgastos').val());
	var iva		 = Number($('#impuesto2').val());
	var islr	 = Number($('#montoislr').val());
	var riva	 = Number($('#montoreteiva').val());
	var suma 	 = Number(facgastos+iva);
	$('#totdft').val(roundNumber(suma,2));
	/*
	$('#ingreso5').val(roundNumber(suma-riva-islr,2));
	var pago 	= Number($('#pago5').val());
	var financia= Number($('#financia5').val());

	console.log('cal11 '+suma+' '+riva+' '+islr)
	if(pago>0 && financia==0){
		$('#pago5').val(roundNumber(suma-riva-islr,2));
		$('#financia5').val(0);
	}else if(pago==0 && financia>0){
		$('#pago5').val(0);
		$('#financia5').val(roundNumber(suma-riva-islr,2));
	}else{
		$('#pago5').val(roundNumber(suma-riva-islr,2));
		$('#financia5').val(0);
	}*/
	
	cbaseigt2(origen);
}

function calpago12(){
	console.log('calpago12');
	var facgastos= Number($('#facgastos').val());
	var reteislr = Number($('#reteislr').val());
	var rete	 = Number((facgastos*reteislr)/100);

	if(reteislr>0){
		$('#montoislr').val(roundNumber(rete,2));
	}else{
		$('#montoislr').val(0);
	}
}

function calpago13(){
	console.log('calpago13');
	var rete = Number($('#reteiva').val());
	var iva1 = Number($('#impuesto2').val());
	console.log('cal13 '+rete+' '+iva1);
	if(rete>0 && iva1>0){
		var iva2 = Number((rete*iva1)/100);
		$('#montoreteiva').val(roundNumber(iva2,2));
	}else{
		$('#montoreteiva').val(0);
	}
}

function calpago14(){
	console.log('calpago14');
	var totdft 	= Number($('#totdft').val());
	var islr	= Number($('#montoislr').val());
	var intval	= Number($('#montoreteiva').val());
	var igt		= Number($('#montoigt2').val());
	var	resta 	= Number(totdft-islr-intval+igt);
	$('#totpaga2').val(roundNumber(resta,2));
	$('#ingreso5').val(roundNumber(resta,2));
	$('#pago5').val(roundNumber(resta,2));
	$('#financia5').val(roundNumber(0,2));
}

function calpago15_old(){
	console.log('calpago15_old');
	var pago	= Number($('#pago6').val());
	var financia= Number($('#financia6').val());
	var importe	= Number($('#importe1').val());
	var iva 	= Number($('#impuesto1').val());
	var cuotas	= Number($('#nrocuotas2').val());
	var seguro 	= Number($('#seguro').val());
	/*var suma	= Number(((importe+iva)*seguro*cuotas/12)/100);*/
	var suma	= Number(((importe)*seguro*cuotas/12)/100);
	$('#mseguro').val(roundNumber(suma,2));
	$('#ingreso6').val(roundNumber(suma,2));

	if(pago>0 && !empty(pago)){
		$('#pago6').val(roundNumber(suma,2));
	}else{
		$('#financia6').val(roundNumber(suma,2));
	}
}

//Al cambiar base seguro
function changevseguro(){
	console.log('changevseguro');
	calpago15();
	anclaseguro();
	desanclaflat();
}

function calpago15(origen=''){
	console.log('calpago15');
	var cuotas	= Number($('#nrocuotas2').val());
	
	if(origen=='flat'){
		var importe	= Number($('#importe1').val()); /*Antes*/
		$('#valorseguro').val(importe);
	}else{
		var importe	= Number($('#valorseguro').val()); /*Ahora*/
	}
	
	
	var seguro 	= Number($('#seguro').val());
	var pago	= Number($('#pago6').val());
	var suma	= 0;

	if(cuotas<=12){
		suma = Number((importe*seguro)/100);
	}else if(cuotas<=24){
		suma = Number((importe*seguro*2)/100);
	}else if(cuotas>24){
		suma = Number((importe*seguro*3)/100);
	}else{

	}

	$('#mseguro').val(roundNumber(suma,2));
	$('#ingreso6').val(roundNumber(suma,2));

	if(pago>0 && pago!=''){
		$('#pago6').val(roundNumber(suma,2));
	}else{
		$('#financia6').val(roundNumber(suma,2));
	}
	
	totaliza(origen);
}

function click9(){
	console.log('click9');
	var valor 	= Number($('#mseguro').val());

	if(valor>0){
		$('#ingreso6').val(valor);
		$('#pago6').val(valor);
		$('#financia6').val(0);
		totaliza();
	}
}

function click10(origen=''){
	console.log('click10');
	if($('#inicial').val() == 100)return false;
	var valor 	= Number($('#mseguro').val());
	
	if(valor>0){
		$('#ingreso6').val(valor);
		$('#pago6').val(0);
		$('#financia6').val(valor);
		totaliza(origen);
	}
}

function clickcorreige5(){
	console.log('clickcorreige5');
	var impu 	= Number($('#mseguro').val());
	var valor 	= Number($('#ingreso6').val());
	
	if(valor>0){
		$('#ingreso6').val(0);
		$('#pago6').val(0);
		$('#financia6').val(0);
	}else{
		$('#ingreso6').val(impu);
		$('#pago6').val(impu);
		$('#financia6').val(0);
	}
	totaliza();
}

function cambiacuota2(){
	var cuota 	= Number($('#nrocuotas2').val());
	var pago	= Number($('#pago8').val());
	var financia	= Number($('#financia8').val());
	var accion	= $('#accion').val();
	
	console.log('cambiacuota2: '+cuota);
	
	if(cuota<=icambia){
		$('#tasa1').val(imin);
	}else{
		$('#tasa1').val(imax);
	}

	calpago15('flat');
	/*cambiatipo();*/
	click10('flat');

	if(pago>0 || pago!=''){
		click17();
	}else{
		click18();
	}

	var negocio = Number($('#negociado1').val());
	var contado = Number($('#contado1').val());
	var prestam2= Number($('#prestamo2').val());
	console.log('negocio: '+negocio+' contado: '+contado);
	$('#prestamo1').val(roundNumber(negocio-contado,2));

	$('#prestamo3').val(roundNumber((negocio-contado)+prestam2,2));

	cambiatipo();
	comiflat();
	desanclaseguro();
	desanclaflat();
	/*abreform();*/
	setTimeout(
		function recargar(){
			abreform();
		},
		500
	);
	
	if(accion == 'F'){
		$('#codigoa').val('FINANCIA');
	}
}

function calpago16(){
	console.log('calpago16');
	var titulo 	= Number($('#titulo').val());
	$('#ingreso7').val(roundNumber(titulo,2));
	$('#pago7').val(roundNumber(titulo,2));
	totaliza();
}

function click11(){
	console.log('click11');
	var valor 	= Number($('#titulo').val());

	if(valor>0){
		$('#ingreso7').val(valor);
		$('#pago7').val(valor);
		$('#financia7').val(0);
		totaliza();
	}
}

function click12(){
	console.log('click12');
	if($('#inicial').val() == 100)return false;
	var valor 	= Number($('#titulo').val());
	
	if(valor>0){
		$('#ingreso7').val(valor);
		$('#pago7').val(0);
		$('#financia7').val(valor);
		totaliza();
	}
}

function clickcorreige6(){
	console.log('clickcorreige6');
	var impu 	= Number($('#titulo').val());
	var valor 	= Number($('#ingreso7').val());
	
	if(valor>0){
		$('#ingreso7').val(0);
		$('#pago7').val(0);
		$('#financia7').val(0);
	}else{
		$('#ingreso7').val(impu);
		$('#pago7').val(impu);
		$('#financia7').val(0);
	}
	totaliza();
}

function calpago17(){
	console.log('calpago17');
	var accesorios 	= Number($('#accesorios').val());
	var ingreso		= Number($('#ingreso9').val());
	var pago		= Number($('#pago9').val());
	var financia		= Number($('#financia9').val());
	
	
	$('#ingreso9').val(roundNumber(accesorios,2));
	if(pago==0 && financia==0){
		$('#pago9').val(roundNumber(accesorios,2));
		$('#financia9').val(0);
	}else if(pago>0 && financia==0){
		$('#pago9').val(roundNumber(accesorios,2));
		$('#financia9').val(0);
	}else{
		$('#pago9').val(0);
		$('#financia9').val(roundNumber(accesorios,2));
	}
	
	totaliza();
}

function click13(){
	console.log('click13');
	var valor 	= Number($('#accesorios').val());

	if(valor>0){
		$('#ingreso9').val(valor);
		$('#pago9').val(valor);
		$('#financia9').val(0);
		totaliza();
	}
}

function click14(){
	console.log('click14');
	var valor 	= Number($('#accesorios').val());
	
	if(valor>0){
		$('#ingreso9').val(valor);
		$('#pago9').val(0);
		$('#financia9').val(valor);
		totaliza();
	}
}

function clickcorreige7(){
	console.log('clickcorreige7');
	var impu 	= Number($('#accesorios').val());
	var valor 	= Number($('#ingreso9').val());
	
	if(valor>0){
		$('#ingreso9').val(0);
		$('#pago9').val(0);
		$('#financia9').val(0);
	}else{
		$('#ingreso9').val(impu);
		$('#pago9').val(impu);
		$('#financia9').val(0);
	}
	totaliza();
}

function calpago18(){
	console.log('calpago18');
	var otro 	= Number($('#otro').val());
	$('#ingreso10').val(roundNumber(otro,2));
	$('#pago10').val(roundNumber(otro,2));
	totaliza();
}

function click15(origen=''){
	console.log('click15');
	var valor 	= Number($('#otro').val());

	if(valor>0){
		$('#ingreso10').val(valor);
		$('#pago10').val(valor);
		$('#financia10').val(0);
		totaliza(origen);
	}
}

function click16(){
	console.log('click16');
	if($('#inicial').val() == 100)return false;
	var valor 	= Number($('#otro').val());
	
	if(valor>0){
		$('#ingreso10').val(valor);
		$('#pago10').val(0);
		$('#financia10').val(valor);
		totaliza();
	}
}

function clickcorreige8(){
	console.log('clickcorreige8');
	var impu 	= Number($('#otro').val());
	var valor 	= Number($('#ingreso10').val());
	
	if(valor>0){
		$('#ingreso10').val(0);
		$('#pago10').val(0);
		$('#financia10').val(0);
	}else{
		$('#ingreso10').val(impu);
		$('#pago10').val(impu);
		$('#financia10').val(0);
	}
	totaliza();
}

function changemflat(){
	console.log('changemflat');
	var flat	= Number($('#flat').val());
	
	if(flat>0){
		var mflat	= Number($('#mflat').val());
		var base	= Number(mflat/(flat/100));
		
		$('#baseflat').val(roundNumber(base,2));
		
		var valor = Number($('#mflat').val());
		var valor1= Number($('#pago8').val());
		var valor2= Number($('#financia8').val());
		$('#ingreso8').val(valor);
		
		if(valor1!=0){
			$('#pago8').val(valor);
			$('#financia8').val(0);
		}
		if(valor2!=0){
			$('#pago8').val(0);
			$('#financia8').val(valor);
		}
		if(valor1==0 && valor2==0){
			$('#pago8').val(valor);
			$('#financia8').val(0);
		}
		anclaflat();
	}else{
		alert('El porcentaje debe ser mayor a cero');
		$('#ingreso8').val(0);
		$('#pago8').val(0);
		$('#financia8').val(0);
		$('#mflat').val(0);
		desanclaflat();
	}
		
	totaliza('flat');
}

function comiflat(){
	console.log('comiflat');
	/*
	var flat = Number($('#flat').val());
	var mflat= Number($('#mflat').val());
	var tot3 = Number(sum3-mflat);
	var pflat= Number((flat*tot3)/100);
	$('#mflat').val(roundNumber(pflat,2));
	*/
}

function click17(){
	console.log('click17');
	comiflat();
	var valor 	= Number($('#mflat').val());

	if(valor>0){
		$('#ingreso8').val(valor);
		$('#pago8').val(valor);
		$('#financia8').val(0);
		totaliza('flat');
	}
}

function click18(){
	console.log('click18');
	if($('#inicial').val() == 100)return false;
	comiflat();
	var valor 	= Number($('#mflat').val());
	
	if(valor>0){
		$('#ingreso8').val(valor);
		$('#pago8').val(0);
		$('#financia8').val(valor);
		totaliza('flat');
	}
}

function clickcorreige9(){
	console.log('clickcorreige9');
	var impu 	= Number($('#mflat').val());
	var valor 	= Number($('#ingreso8').val());
	
	if(valor>0){
		$('#ingreso8').val(0);
		$('#pago8').val(0);
		$('#financia8').val(0);
	}else{
		$('#ingreso8').val(impu);
		$('#pago8').val(impu);
		$('#financia8').val(0);
	}
	totaliza('flat');
}

function calpago19(){
	console.log('calpago19');
	var negocia = Number($('#negociado1').val());
	var contado  = Number($('#contado1').val());

	if(negocia>0){
		$('#prestamo1').val(roundNumber(negocia-contado,2));
	}else{
		alert('El campo cuota inicial debe contener un valor');
		$('#contado1').val(0);
		$('#prestamo1').val(0);
	}

	totaliza2();
}

function cambianegocia(valor=''){
	console.log('cambianegocia: '+valor);
	var negocia = $('#negocia').val();
	var flag		= Number($('#flag2').text());
	
	if(valor != 'F'){
		if(negocia === ''){
			$('#tipocuota').empty();
			$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
			$('#flag2').text(Number(flag-1));
			$('#nrocuotas2').empty();
			$('#nrocuotas2').append($('<option>').val(0).text(0));
		}else if(negocia == 'CONTADO'){
			$('#tipocuota').empty();
			$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
			$('#tipocuota').append($('<option>').val('S').text('SIN FINANCIAMIENTO'));
			if(flag < 3)$('#flag2').text(Number(flag+1));
			$('#nrocuotas2').empty();
			$('#nrocuotas2').append($('<option>').val(0).text(0));
		}else{
			$('#tipocuota').empty();
			$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
			$('#tipocuota').append($('<option>').val('C').text('CONTADO'));
			$('#tipocuota').append($('<option>').val('V').text('VARIABLE'));
			$('#tipocuota').append($('<option>').val('F').text('FIJA'));
			if(flag < 3)$('#flag2').text(Number(flag+1));
			cambianrocuotas();
		}
	}else{
		//$('#negocia').val('CREDITO');
		$('#tipocuota').empty();
		$('#tipocuota').append($('<option>').val('').text('Tipo De Cuota'));
		$('#tipocuota').append($('<option>').val('C').text('CONTADO'));
		$('#tipocuota').append($('<option>').val('V').text('VARIABLE'));
		$('#tipocuota').append($('<option>').val('F').text('FIJA'));
		if(flag < 3)$('#flag2').text(Number(flag+1));
		/*cambianrocuotas();*/
	}
	
	abreform();
}

function cambiatipo(){
	var tipo = $('#tipocuota').val();
	console.log('cambiatipo: '+tipo);
	if(tipo=='C'){
		$('#contado1').val(sum2);
		calpago19();
		$('#flag').text('0');
		del_cuotafija();
		$('#tablecuotaf').hide();
		$('#montopagos').val(0);
		$('#totacuotaini').val(0);
		pmt();
		if(sum3>0)tabla_amortiza('c');
	}else if(tipo=='F'){
		$('#flag').text('0');
		del_cuotafija();
		$('#tablecuotaf').hide();
		pmt();
		pmt2();
		if(sum3>0)tabla_amortiza('f');
	}else if(tipo=='V'){
		$('#tablecuotaf').show();
		var x = Number($('#nrocuotas1').val());
		$('#canapagos').val(x);
		tablacuotasvariables();
		pmt();
		pmt2();
		if($('#flag').text()=='0'){
			if(sum3>0)tabla_amortiza('v');
		}
	}else if(tipo=='S'){
		if(sum3>0){
			alert('El total financiado no puede ser mayo a cero');
			$('#tipocuota').val('');
		}else{
			sinfinanciamiento();
		}
	}else{
		$('#flag').text('0');
		del_cuotafija();
		$('#tablecuotaf').hide();
	}

	caltotalinte();
}

function sinfinanciamiento(){
	console.log('sinfinanciamiento');
	
	/*Coloca campos en cero*/
	$('#inicial').val(100);
	$('#baseflat').val(0);
	$('#mflat').val(0);
	$('#ingreso8').val(0);
	$('#pago8').val(0);
	$('#financia8').val(0);
	$('#nrocuotas1').val(0);
	$('#negociado1').val(0);
	$('#contado1').val(0);
	$('#prestamo1').val(0);
	$('#negociado2').val(0);
	$('#contado2').val(0);
	$('#prestamo2').val(0);
	$('#negociado3').val(0);
	$('#contado3').val(0);
	$('#prestamo3').val(0);
	$('#tasa1').val(0);
	$('#canapagos').val(0);
	$('#montopagos').val(0);
	$('#totacuotaini').val(0);
	$('#nrocuotas2').val(0);
	$('#tasa2').val(0);
	$('#totacuotacredi').val(0);
	$('#ccobranza').val(0);
	$('#totinteres').val(0);
	calpago1();
	
	/*Limpia tablas*/
	del_cuotafija();
	del_amortiza();
	
	/*Limpia Totales*/
	calculatotates();
	
	$('#contado1').val(Number($('#negociado1').val()));
}

/*Calcula total interes*/
function caltotalinte(){
	console.log('caltotalinte');
	var canapagos 		= Number($('#canapagos').val());
	var montopagos 		= Number($('#montopagos').val());
	var totalcuotaini 	= Number($('#totacuotaini').val());
	var totacuotacredi 	= Number($('#totacuotacredi').val());
	var nrocuotas2 		= Number($('#nrocuotas2').val());
	var tasa2 			= Number($('#tasa2').val());
	var prestamo3 		= Number($('#prestamo3').val());
	/*
	var total			= Number(((canapagos*montopagos)+totalcuotaini+(nrocuotas2*tasa2))-prestamo3);
	console.log('totinteres: '+canapagos+' '+montopagos+' '+totalcuotaini+' '+nrocuotas2+' '+tasa2+' '+prestamo3);
	*/
	var total			= Number((totalcuotaini+totacuotacredi)-prestamo3);
	$('#totinteres').val(roundNumber(total,2));
	
	ajustadiff2();
	calculatotates();
}

/*Ajusta diferencia en interese*/
function ajustadiff2(){
	var totinter= Number($('#totinteres').val());
	var cuotas 	= Number($('#nrocuotas2').val());
	var suminte = 0;
	var interes = 0;
	var diff		= 0;
	var inte	= 0;
	var arr 	= $('input[id^="nrocuota"]');
	
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			interes = Number($('#interes_'+ind).val());
			suminte = Number(suminte+interes);
		}
	});
	
	diff = Number(roundNumber(suminte-totinter,2));
	
	console.log('ajustadiff2: '+totinter+' suminte: '+roundNumber(suminte,2)+' diff: '+diff);
	
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);

			if(cuotas === Number($(this).val())){
				inte = Number($('#interes_'+ind).val());
				$('#interes_'+ind).val(roundNumber(inte-diff,2));
			}
		}
	});
}

function del_cuotafija(){
	console.log('del_cuotafija');
	var arr = $('input[id^="nrocuotav"]');
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#tr_fpcmv_'+ind).remove();
		}
	});
}

/*Tabla para cuotas variables*/
function tablacuotasvariables(){
	console.log('tablacuotasvariables');
	var cuotas 	= Number($('#nrocuotas1').val());
	var prestamo= Number($('#prestamo1').val());
	
	if(prestamo>0){
		$('#flag').text('0');
		del_cuotafija();
		itsnte_cont2 = cuotas;
		for(let i = 0; i < cuotas; i++){
			var htm = <?php echo $camposs; ?>;
			can = itsnte_cont2.toString();
			con = (itsnte_cont2-1).toString();
			htm = htm.replace(/<#i#>/g,can);
			htm = htm.replace(/<#o#>/g,con);
			$("#__INPL2__").after(htm);
			itsnte_cont2=itsnte_cont2-1;
		}

		nrocuotasvariables();
		calculaintevariables();
	}else{
		del_cuotafija();
		del_amortiza();
		$('#tablecuotaf').hide();
		$('#flag').text('1');
		alert('Faltan valores');
	}
}

//Cambios en tabla variables
function cambiostablav(){
	console.log('cambiostablav');
	var cuotas 		= Number($('#nrocuotas1').val());
	var prestamo	= Number($('#prestamo1').val());
	var divi 		= roundNumber(prestamo/cuotas,2);
	var tasa 		= Number($('#tasa1').val());
	var frecu       = Number($('#frecuencia').val()) || 30;
	var tasaMensual = (tasa/100) * (frecu / 360);
	//var tasaMensual = (tasa/100)/12; Original
	var nro			= 0;
	var saldo		= 0;
	var pago		= 0;
	var j			= 0;

	var arr  = $('input[id^="nrocuotav_"]');
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			nro = Number($(this).val());

			if(j==0){
				console.log('j: '+j);
				divi  = Number($('#pagov_'+ind).val());
				saldo = Number(prestamo-divi);
				$('#saldov_'+ind).val(roundNumber(saldo,2));
				/*var cuota = Number((divi * tasaMensual * Math.pow(1 + tasaMensual, 1))/(Math.pow(1 + tasaMensual, 1) - 1));*/
				var cuota = Number(divi*(Math.pow((1+tasaMensual),nro)));
				$('#totalv_'+ind).val(roundNumber(cuota,2));
				$('#interesv_'+ind).val(roundNumber(cuota-divi,2));
			}else{
				pago = Number($('#pagov_'+ind).val());
				saldo= Number(saldo-pago);
				$('#saldov_'+ind).val(roundNumber(saldo,2));
				/*var cuota = Number((pago * tasaMensual * Math.pow(1 + tasaMensual, 1))/(Math.pow(1 + tasaMensual, 1) - 1));*/
				/*var cuota = Number((pago * tasaMensual * Math.pow(1 + tasaMensual, nro))/(Math.pow(1 + tasaMensual, nro) - 1));*/
				var cuota = Number(pago*(Math.pow((1+tasaMensual),nro)));
				$('#totalv_'+ind).val(roundNumber(cuota,2));
				$('#interesv_'+ind).val(roundNumber(cuota-pago,2));
			}
			$('#totalv2').text(nformat(cuota,2));
			j++;
		}
	});

	totalizavariables();
	tabla_amortiza('v');
}

//Calcula intereses tabla fijas
function calculaintevariables(){
	console.log('calculaintevariables');
	var cuotas 		= Number($('#nrocuotas1').val());
	var prestamo	= Number($('#prestamo1').val());
	var divi 		= roundNumber(prestamo/cuotas,2);
	var tasa 		= Number($('#tasa1').val());
	var frecu       = Number($('#frecuencia').val()) || 30;
	var tasaMensual = (tasa/100) * (frecu / 360);
	//var tasaMensual = (tasa/100)/12; Original
	var nro			= 0;
	var saldo		= 0;
	var pago		= 0;

	var arr  = $('input[id^="nrocuotav_"]');
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#pagov_'+ind).val(divi);

			nro = Number($(this).val());
			if(nro==1){
				saldo = Number(prestamo-divi);
				$('#saldov_'+ind).val(roundNumber(saldo,2));
				var cuota = Number((divi * tasaMensual * Math.pow(1 + tasaMensual, 1))/(Math.pow(1 + tasaMensual, 1) - 1));
				$('#totalv_'+ind).val(roundNumber(cuota,2));
				$('#interesv_'+ind).val(roundNumber(cuota-divi,2));
			}else{
				pago = Number($('#pagov_'+ind).val());
				console.log('variable nro: '+nro+' Pago: '+pago);
				saldo= Number(saldo-pago);
				$('#saldov_'+ind).val(roundNumber(saldo,2));
				/*var cuota = Number((pago * tasaMensual * Math.pow(1 + tasaMensual, 1))/(Math.pow(1 + tasaMensual, 1) - 1));*/
				/*var cuota = Number((pago * tasaMensual * Math.pow(1 + tasaMensual, nro))/(Math.pow(1 + tasaMensual, nro) - 1));*/
				var cuota = Number(pago*(Math.pow((1+tasaMensual),nro)));
				$('#totalv_'+ind).val(roundNumber(cuota,2));
				$('#interesv_'+ind).val(roundNumber(cuota-pago,2));
			}
			$('#totalv2').text(nformat(cuota,2));
		}
	});

	totalizavariables();
}

//Totaliza tabla cuotas variables
function totalizavariables(){
	console.log('totalizavariables');
	var arr  	= $('input[id^="nrocuotav_"]');
	var valor	= 0;
	var total1	= 0;
	var total2	= 0;
	var total3	= 0;
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			
			valor 	= Number($('#pagov_'+ind).val());
			total1	= Number(total1+valor);

			valor 	= Number($('#interesv_'+ind).val());
			total2	= Number(total2+valor);

			valor 	= Number($('#totalv_'+ind).val());
			total3	= Number(total3+valor);
		}
	});

	$('#totalv1').text(nformat(total1,2));
	$('#totalv3').text(nformat(total2,2));
	$('#totalv4').text(nformat(total3,2));
}

//Asigna Nro de cuota tabla variables
function nrocuotasvariables(){
	console.log('nrocuotasvariables');
	var arr  = $('input[id^="nrocuotav_"]');
	var i	 = 1;
	jQuery.each(arr, function(){
		$(this).val(i);
		i++;
	});	
}

/*Calcula pago periodico*/
function pmt(){
	console.log('pmt');
	var tasa = Number($('#tasa1').val());
	var frecu = Number($('#frecuencia').val()) || 30;
	var tasaMensual = (tasa / 100) * (frecu / 360); //Modificada para tasa dinamica
	//var tasaMensual = (tasa/100)/12; original
	var plazoMeses	= Number($('#nrocuotas2').val());
	var cuota		= 0;

	// Ajustado para interes cero
	if(tasaMensual === 0){
		cuota = sum3 / plazoMeses;
	}else{
		cuota = Number((sum3 * tasaMensual * Math.pow(1 + tasaMensual, plazoMeses))/(Math.pow(1 + tasaMensual, plazoMeses) - 1));
	}
	$('#tasa2').val(roundNumber(cuota,2));

	console.log('Sum: '+sum3+' Tasa: '+tasa+' TasaMes: '+tasaMensual+' Plazo: '+plazoMeses+' Cuota: '+cuota);

	$('#totacuotacredi').val(roundNumber(cuota*plazoMeses,2));
}

/*Calcula pago periodico*/
function pmt2(){
	console.log('pmt2');
	var tasa 		= Number($('#tasa1').val());
	var frecu       = Number($('#frecuencia').val()) || 30;
	var tasaMensual = (tasa / 100) * (frecu / 360); //Modificada para tasa dinamica
	//var tasaMensual = (tasa/100)/12; original
	var plazoMeses	= Number($('#canapagos').val());
	var prestamo	= Number($('#prestamo1').val());

	var cuota = Number((prestamo * tasaMensual * Math.pow(1 + tasaMensual, plazoMeses))/(Math.pow(1 + tasaMensual, plazoMeses) - 1));
	$('#montopagos').val(roundNumber(cuota,2));
	$('#totacuotaini').val(roundNumber(plazoMeses*cuota,2));

	console.log('tasa: '+tasa+' tasaMensual: '+tasaMensual+' canapagos: '+plazoMeses+' prestamo: '+prestamo+' cuota: '+cuota);
}

function del_amortiza(){
	console.log('del_amortiza');
	var arr = $('input[id^="nrocuota"]');
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#tr_itfpcm_'+ind).remove();
		}
	});
}

function tabla_amortiza(tipo){
	console.log('tabla_amortiza: '+tipo);
	var cuotas 	= Number($('#nrocuotas2').val());
	var monto	= Number($('#tasa2').val());
	var cobranza= Number($('#ccobranza').val());
	console.log('tabla_amortiza: '+monto);
	del_amortiza();
	itsnte_cont = cuotas;
	for(let i = 0; i < cuotas; i++){
		var htm = <?php echo $campos; ?>;
		can = itsnte_cont.toString();
		con = (itsnte_cont-1).toString();
		htm = htm.replace(/<#i#>/g,can);
		htm = htm.replace(/<#o#>/g,con);
		$("#__INPL1__").after(htm);
		$('#cuotafija_'+can).val(monto);
		$('#totcuota_'+can).val(monto);
		$('#girocobro_'+can).val(roundNumber(monto+cobranza,2));
		$('#especial_'+can).val(0);
		itsnte_cont=itsnte_cont-1;
	}

	nrocuotas();
	fechgiro();
	if(tipo=='c'){
		calintereses();
	}else if(tipo=='f'){
		calintereses2();
	}else{
		calintereses3();
	}

	ajustadiff1();
	/*calculatotates();*/

	console.log('cuotaaas:' +cuotas);
}

/*Ajusta diferencia en amortizacion*/
function ajustadiff1(){
	console.log('ajustadiff');
	
	var cuotas 	= Number($('#nrocuotas2').val());
	var arr 	= $('input[id^="nrocuota"]');
	var saldo	= 0;
	var interes	= 0;
	var amortiza= 0;
	var totinter= Number($('#totinteres').val());
	var prestamo= Number($('#prestamo3').val());
	var dif1	= 0;
	var dif2	= 0;
	
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);

			if(cuotas === Number($(this).val())){
				saldo	= Number($('#saldo_'+ind).val());
				interes	= Number($('#interes_'+ind).val());
				amortiza= Number($('#amortizacion_'+ind).val());
				console.log('ajustadiff: '+saldo+' interes: '+interes+' amortiza: '+amortiza+' totinter: '+totinter);
				
				/*Ajusta diferencia en amortizacion*/
				if(saldo>0){
					dif1 = Number(amortiza+saldo);
					$('#amortizacion_'+ind).val(roundNumber(dif1,2));
					$('#saldo_'+ind).val(roundNumber(0,2));
				}else{
					dif1 = Number(amortiza+saldo);
					$('#amortizacion_'+ind).val(roundNumber(dif1,2));
					$('#saldo_'+ind).val(roundNumber(0,2));
				}
			}
		}
	});
}

//Calcula totales
function calculatotates(){
	console.log('calculatotates');
	var arr  	= $('input[id^="nrocuota"]');
	var valor	= 0;
	var total1 	= 0;
	var total2 	= 0;
	var total3 	= 0;
	var total4 	= 0;
	var total5 	= 0;
	var total6 	= 0;
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
			
		if(pos>0){
			ind 	= this.name.substring(pos+1);

			valor 	= Number($('#cuotafija_'+ind).val());
			console.log('valor: '+valor);
			total1	= Number(total1+valor);
			
			valor 	= Number($('#especial_'+ind).val());
			total2	= Number(total2+valor);

			valor 	= Number($('#totcuota_'+ind).val());
			total3	= Number(total3+valor);

			valor 	= Number($('#girocobro_'+ind).val());
			total4	= Number(total4+valor);

			valor 	= Number($('#interes_'+ind).val());
			total5	= Number(total5+valor);

			valor 	= Number($('#amortizacion_'+ind).val());
			total6	= Number(total6+valor);
		}
	});

	$('#total1').text(nformat(total1,2));
	$('#total2').text(nformat(total2,2));
	$('#total3').text(nformat(total3,2));
	$('#total4').text(nformat(total4,2));
	$('#total5').text(nformat(total5,2));
	$('#total6').text(nformat(total6,2));
	$('#total7').text(nformat(total5+total6,2));
}

//Asigna Nro de cuota
function nrocuotas(){
	console.log('nrocuotas');
	//var arr  = $('input[id^="nrocuota"]');
	var arr  = $('input[name^="nrocuota_"]');
	var i	 = 1;
	jQuery.each(arr, function(){
		console.log('cuotas: '+i);
		$(this).val(i);
		i++;
	});	
}

//Para el calculo de las fechas de los giros
function fechgiro(){
	console.log('fechgiro');
	//inicio=arr.first().val();
	var frecu= Number($('#frecuencia').val());

	if (frecu === 0) {
		var dias = prompt('Introduce los días');
		$('#frecuencia').append(`<option value="${dias}">${dias} días</option>`);
		$('#frecuencia').val(dias);
		frecu = Number(dias);
	}


	var arr  = $('input[id^="fcuota"]');
	inicio=$('#vence').val(); //toma como fecha inicial la fecha del contrato
	year =Number(inicio.slice(-4));
	month=Number(inicio.slice(3,5))-1;
	day  =Number(inicio.slice(0,2));
	var i=1;
	if(frecu=='15')i=15;
	if(frecu!=30 && frecu!='15')i=Number(frecu);
	f = new Date();
	jQuery.each(arr, function(){
		console.log(frecu);
		g=month+"/"+day+"/"+year;
		if(frecu=='30'){
			f.setFullYear(year,month+i,day);
		}else if(frecu=='15'){
			f.setFullYear(year,month,day+i);
		}else{
			f.setFullYear(year,month,day+i);
		}
			
		d=f.getDate();
		m=f.getMonth()+1;
		a=f.getFullYear();
		ffetch=pad(d.toString(),2,'0',1)+'/'+pad(m.toString(),2,'0',1)+'/'+a.toString();

		$(this).val(ffetch);
		if(frecu=='15')i+=15;
		if(frecu=='30')i+=1;
		if(frecu!=30 && frecu!='15')i+=Number(frecu);;
	});
}

//Calula intereses caso contado
function calintereses(){
	console.log('calintereses');
	var arr  	= $('input[name^="nrocuota_"]');
	var prestamo= Number($('#prestamo3').val());
	var tasa 	= Number($('#tasa1').val());
	var tasad	= Number(tasa/100);
	var frecu   = Number($('#frecuencia').val()) || 30;
	var factor  = frecu / 360;
	var interes = roundNumber(prestamo * tasad * factor, 2);
	//var interes = roundNumber(prestamo*tasad/12,2); Original
	var ind		= 0;
	var saldo	= 0;
	var totcuota= 0;
	var amortiza= 0;

	//if(prestamo>0 && tasa>0){
	if(prestamo>0){	
		jQuery.each(arr, function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			
			if(pos>0){
				ind = this.name.substring(pos+1);
				/*ind = $(this).val();*/
				$('#especial_'+ind).val(0);
				console.log('nro: '+$(this).val()+' Id: '+ind);
				if(ind==1){
					/*Primer calculo*/
					totcuota	= Number($('#totcuota_'+ind).val());
					amortiza	= roundNumber(totcuota-interes,2);
					saldo		= roundNumber(prestamo-amortiza,2);
					console.log('totcuota: '+totcuota+' interes: '+interes+' amortiza: '+amortiza+' saldo: '+saldo);
					$('#interes_'+ind).val(interes);
					$('#amortizacion_'+ind).val(amortiza);
					$('#saldo_'+ind).val(saldo);
				}else if(ind==2){
					/*Segundo calculo*/
					var saldo 	= Number($('#saldo_1').val());
					//var interes2= roundNumber(saldo*tasad/12,2); original
					var interes2= roundNumber(saldo*tasad*factor,2);
					var amortiz2= roundNumber(totcuota-interes2,2);
					var saldo2	= roundNumber(saldo-amortiz2,2);
					console.log('saldo: '+saldo+' interes2: '+interes2+' amortiz2: '+amortiz2+' saldo2: '+saldo2);
					$('#interes_'+ind).val(interes2);
					$('#amortizacion_'+ind).val(amortiz2);
					$('#saldo_'+ind).val(saldo2);
				}else{
					/*Resto de cuotas*/
					/*
					var inda 	 = Number(ind-1);
					var saldonte = Number($('#saldo_'+inda).val());
					var interes3 = roundNumber(saldonte*tasad/12,2);
					var amortiz3= roundNumber(totcuota-interes3,2);
					var saldo3	= roundNumber(saldonte-amortiz3,2);
					$('#interes_'+ind).val(interes3);
					$('#amortizacion_'+ind).val(amortiz3);
					$('#saldo_'+ind).val(saldo3);
					console.log('SaldoAnterior: '+saldonte+' inda: '+inda);*/

					/*Resto de cuotas con validación de saldo negativo*/
				    var inda = Number(ind - 1);
				    if (inda > 0) {
				        var saldonte = Number($('#saldo_' + inda).val());
				
				        if (saldonte <= 0) {
				            $('#interes_' + ind).val(0);
				            $('#amortizacion_' + ind).val(0);
				            $('#saldo_' + ind).val(0);
				            return; // Salta a la siguiente iteración del each
				        }
				
				        var interes3 = roundNumber(saldonte * tasad * factor, 2);
				        var amortiz3 = roundNumber(totcuota - interes3, 2);
				        var saldo3   = roundNumber(saldonte - amortiz3, 2);
				
				        if (saldo3 < 0) {
				            amortiz3 = saldonte;
				            saldo3 = 0;
				        }
				
				        $('#interes_' + ind).val(interes3);
				        $('#amortizacion_' + ind).val(amortiz3);
				        $('#saldo_' + ind).val(saldo3);
				    }
				}
			}
		});
	}
}

//Calula intereses caso fija
function calintereses2(){
	console.log('calintereses2');
	var arr  	= $('input[name^="nrocuota_"]');
	var cuotas	= Number($('#canapagos').val());
	var montopag= Number($('#montopagos').val());
	var prestamo= Number($('#prestamo3').val());
	var tasa 	= Number($('#tasa1').val());
	var tasad	= Number(tasa/100);
	var frecu   = Number($('#frecuencia').val()) || 30;
	var factor  = frecu / 360;
	var interes = roundNumber(prestamo * tasad * factor, 2);
	//var interes = roundNumber(prestamo*tasad/12,2); Original
	var ind		= 0;
	var saldo	= 0;
	var especial= 0;
	var totcuota= 0;
	var amortiza= 0;
	var j		= 0;


	//if(prestamo>0 && tasa>0){
	if(prestamo>0){
		jQuery.each(arr, function(){
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				/*ind = $(this).val();*/
				if(j<cuotas){
					console.log('calintereses2: '+montopag+' cuotas: '+cuotas);
					$('#especial_'+ind).val(montopag);
					totcuota= Number($('#totcuota_'+ind).val());
					$('#totcuota_'+ind).val(Number(totcuota+montopag));
					girocobr= Number($('#girocobro_'+ind).val());
					$('#girocobro_'+ind).val(girocobr+montopag);
				}
				console.log('nro: '+$(this).val()+' Id: '+ind);
				if(ind==1){
					/*Primer calculo*/
					especial	= Number($('#especial_'+ind).val());
					totcuota	= Number($('#totcuota_'+ind).val());
					amortiza	= roundNumber(totcuota-interes,2);
					saldo		= roundNumber(prestamo-amortiza,2);
					console.log('totcuota: '+totcuota+' interes: '+interes+' amortiza: '+amortiza+' saldo: '+saldo);
					$('#interes_'+ind).val(interes);
					$('#amortizacion_'+ind).val(amortiza);
					$('#saldo_'+ind).val(saldo);
				}else if(ind==2){
					/*Segundo calculo*/
					especial	= Number($('#especial_'+ind).val());
					totcuota	= Number($('#totcuota_'+ind).val());
					var saldo 	= Number($('#saldo_1').val());
					//var interes2= roundNumber(saldo*tasad/12,2); original
					var interes2= roundNumber(saldo*tasad*factor,2);
					var amortiz2= roundNumber(totcuota-interes2,2);
					var saldo2	= roundNumber(saldo-amortiz2,2);
					console.log('saldo: '+saldo+' interes2: '+interes2+' amortiz2: '+amortiz2+' saldo2: '+saldo2);
					$('#interes_'+ind).val(interes2);
					$('#amortizacion_'+ind).val(amortiz2);
					$('#saldo_'+ind).val(saldo2);
				}else{
					/*Resto de cuotas*/
					/*
					especial	= Number($('#especial_'+ind).val());
					totcuota	= Number($('#totcuota_'+ind).val());
					var inda 	 = Number(ind-1);
					var saldonte = Number($('#saldo_'+inda).val());
					var interes3 = roundNumber(saldonte*tasad/12,2);
					var amortiz3= roundNumber(totcuota-interes3,2);
					var saldo3	= roundNumber(saldonte-amortiz3,2);
					$('#interes_'+ind).val(interes3);
					$('#amortizacion_'+ind).val(amortiz3);
					$('#saldo_'+ind).val(saldo3);
					console.log('SaldoAnterior: '+saldonte+' inda: '+inda);*/

					/*Resto de cuotas con validación de saldo negativo*/
				    especial  = Number($('#especial_' + ind).val());
				    totcuota  = Number($('#totcuota_' + ind).val());
				    var inda  = Number(ind - 1);

				    if (inda > 0) {
				        var saldonte = Number($('#saldo_' + inda).val());

				        if (saldonte <= 0) {
				            $('#interes_' + ind).val(0);
				            $('#amortizacion_' + ind).val(0);
				            $('#saldo_' + ind).val(0);
				            return;
				        }

				        var interes3 = roundNumber(saldonte * tasad * factor, 2);
				        var amortiz3 = roundNumber(totcuota - interes3, 2);
				        var saldo3   = roundNumber(saldonte - amortiz3, 2);

				        if (saldo3 < 0) {
				            amortiz3 = saldonte;
				            saldo3 = 0;
				        }

				        $('#interes_' + ind).val(interes3);
				        $('#amortizacion_' + ind).val(amortiz3);
				        $('#saldo_' + ind).val(saldo3);
				    }
				}
			}
			j++;
		});
	}
}

//Calula intereses caso variables
function calintereses3(){
	console.log('calintereses3');
	var arr  	= $('input[name^="nrocuota_"]');
	var cuotas	= Number($('#canapagos').val());
	/*var montopag= Number($('#montopagos').val());*/
	var montopag= 0;
	var prestamo= Number($('#prestamo3').val());
	var tasa 	= Number($('#tasa1').val());
	var tasad	= Number(tasa/100);
	var frecu   = Number($('#frecuencia').val()) || 30;
	var factor  = frecu / 360;
	var interes = roundNumber(prestamo * tasad * factor, 2);
	//var interes = roundNumber(prestamo*tasad/12,2); Original
	var ind		= 0;
	var saldo	= 0;
	var especial= 0;
	var totcuota= 0;
	var amortiza= 0;
	var j		= 0;


	//if(prestamo>0 && tasa>0){
	if(prestamo>0){
		//Coloca las cuotas variables
		var arrv = $('input[name^="nrocuotav_"]');
		jQuery.each(arrv, function(){
			nomv=this.name;
			posv=this.name.lastIndexOf('_');
			if(posv>0){
				indv = this.name.substring(posv+1);
				console.log('variable: '+$(this).val());
				nrov = Number($(this).val());
				//Tabla de amortizacion
				jQuery.each(arr, function(){
					nom=this.name;
					pos=this.name.lastIndexOf('_');
					if(pos>0){
						ind = this.name.substring(pos+1);
						/*ind = $(this).val();*/
						/*
						if(j<cuotas){
							$('#especial_'+ind).val(montopag);
							totcuota= Number($('#totcuota_'+ind).val());
							$('#totcuota_'+ind).val(Number(totcuota+montopag));
							girocobr= Number($('#girocobro_'+ind).val());
							$('#girocobro_'+ind).val(girocobr+montopag);
						}*/
						if(nrov==ind){
							montopag = Number($('#totalv_'+indv).val())
							$('#especial_'+ind).val(montopag);
							totcuota= Number($('#totcuota_'+ind).val());
							$('#totcuota_'+ind).val(Number(totcuota+montopag));
							girocobr= Number($('#girocobro_'+ind).val());
							$('#girocobro_'+ind).val(girocobr+montopag);
						}

						console.log('nro: '+$(this).val()+' Id: '+ind);
						if(ind==1){
							/*Primer calculo*/
							especial	= Number($('#especial_'+ind).val());
							totcuota	= Number($('#totcuota_'+ind).val());
							amortiza	= roundNumber(totcuota-interes,2);
							saldo		= roundNumber(prestamo-amortiza,2);
							console.log('totcuota: '+totcuota+' interes: '+interes+' amortiza: '+amortiza+' saldo: '+saldo);
							$('#interes_'+ind).val(interes);
							$('#amortizacion_'+ind).val(amortiza);
							$('#saldo_'+ind).val(saldo);
						}else if(ind==2){
							/*Segundo calculo*/
							especial	= Number($('#especial_'+ind).val());
							totcuota	= Number($('#totcuota_'+ind).val());
							var saldo 	= Number($('#saldo_1').val());
							//var interes2= roundNumber(saldo*tasad/12,2); original
							var interes2= roundNumber(saldo*tasad*factor,2);
							var amortiz2= roundNumber(totcuota-interes2,2);
							var saldo2	= roundNumber(saldo-amortiz2,2);
							console.log('saldo: '+saldo+' interes2: '+interes2+' amortiz2: '+amortiz2+' saldo2: '+saldo2);
							$('#interes_'+ind).val(interes2);
							$('#amortizacion_'+ind).val(amortiz2);
							$('#saldo_'+ind).val(saldo2);
						}else{
							/*Resto de cuotas*/
							/*
							especial	= Number($('#especial_'+ind).val());
							totcuota	= Number($('#totcuota_'+ind).val());
							var inda 	 = Number(ind-1);
							var saldonte = Number($('#saldo_'+inda).val());
							var interes3 = roundNumber(saldonte*tasad/12,2);
							var amortiz3= roundNumber(totcuota-interes3,2);
							var saldo3	= roundNumber(saldonte-amortiz3,2);
							$('#interes_'+ind).val(interes3);
							$('#amortizacion_'+ind).val(amortiz3);
							$('#saldo_'+ind).val(saldo3);
							console.log('SaldoAnterior: '+saldonte+' inda: '+inda);*/

							/*Resto de cuotas con validación de saldo negativo*/
						    especial  = Number($('#especial_' + ind).val());
						    totcuota  = Number($('#totcuota_' + ind).val());
						    var inda  = Number(ind - 1);

						    if (inda > 0) {
						        var saldonte = Number($('#saldo_' + inda).val());

						        if (saldonte <= 0) {
						            $('#interes_' + ind).val(0);
						            $('#amortizacion_' + ind).val(0);
						            $('#saldo_' + ind).val(0);
						            return;
						        }

						        var interes3 = roundNumber(saldonte * tasad * factor, 2);
						        var amortiz3 = roundNumber(totcuota - interes3, 2);
						        var saldo3   = roundNumber(saldonte - amortiz3, 2);

						        if (saldo3 < 0) {
						            amortiz3 = saldonte;
						            saldo3 = 0;
						        }

						        $('#interes_' + ind).val(interes3);
						        $('#amortizacion_' + ind).val(amortiz3);
						        $('#saldo_' + ind).val(saldo3);
						    }
						}
					}
					j++;
				});
			}
		});
	}
}

//Calcula base IGT2
function cbaseigt2(origen=''){
	var valor1	= Number($('#totdft').val());
	var valor2	= Number($('#montoislr').val());
	var valor3	= Number($('#montoreteiva').val());
	var igt2	= Number($('#igt2').val());
	var base	= roundNumber(valor1-valor2-valor3,2);
	console.log('cbaseigt2 '+'valor1: '+valor1+' valor2: '+valor2+' valor3: '+valor3);
	if(origen!='r'){
		$('#baseigt2').val(base);
		$('#montoigt2').val(roundNumber((base*igt2)/100,2));
		baseigt2 = base;
	}
	
	calpago14();
}

//Al cambiar la base del igt1
function changebaseigt1(){
	console.log('changebaseigt1');
	var base	= Number($('#baseigt1').val());
	var mack	= Number($('#netomack').val());
	var igt		= Number($('#igt').val());
	var ingreso	= Number($('#ingreso4').val());
	var pago	= Number($('#pago4').val());
	var financia	= Number($('#financia4').val());
	
	if(base>mack){
		alert('La base no puede ser mayor a '+mack);
		$('#baseigt1').val(mack);
		desanclaigt();
		calpago7();
	}else if(igt==0){
		$('#montoigt').val(0);
		$('#ingreso4').val(0);
		$('#pago4').val(0);
		$('#financia4').val(0);
		anclaigt();
	}else{
		if(ingreso==0 && pago==0 && financia==0){
			$('#montoigt').val(roundNumber((base*igt)/100,2));
			$('#ingreso4').val(roundNumber((base*igt)/100,2));
			$('#pago4').val(roundNumber((base*igt)/100,2));
			$('#financia4').val(0);
		}else if(pago>0 && financia==0){
			$('#montoigt').val(roundNumber((base*igt)/100,2));
			$('#ingreso4').val(roundNumber((base*igt)/100,2));
			$('#pago4').val(roundNumber((base*igt)/100,2));
			$('#financia4').val(0);
		}else if(pago==0 && financia>0){
			$('#montoigt').val(roundNumber((base*igt)/100,2));
			$('#ingreso4').val(roundNumber((base*igt)/100,2));
			$('#pago4').val(0);
			$('#financia4').val(roundNumber((base*igt)/100,2));
		}else{
			$('#montoigt').val(roundNumber((base*igt)/100,2));
			$('#ingreso4').val(roundNumber((base*igt)/100,2));
			$('#pago4').val(roundNumber((base*igt)/100,2));
			$('#financia4').val(0);
		}
		
		anclaigt();
	}
	
	totaliza();
}

//Al modificar changemontoigt
function changemontoigt(){
	console.log('changemontoigt');
	var igt		= Number($('#igt').val());
	var montoigt= Number($('#montoigt').val());
	var mack	= Number($('#netomack').val());
	var base	= 0;
	var ingreso	= Number($('#ingreso4').val());
	var pago	= Number($('#pago4').val());
	var financia	= Number($('#financia4').val());

	if(igt==0){
		alert('El porcentaje de percepcion debe ser mayor a cero');
		$('#montoigt').val(0);
		$('#baseigt1').val(0);
		desanclaigt()
	}else if(montoigt==0){
		$('#baseigt1').val(0);
		$('#ingreso4').val(0);
		$('#pago4').val(0);
		$('#financia4').val(0);
		anclaigt();
	}else{
		base = Number(montoigt/(igt/100));
		if(base>mack){
			alert('La base no puede ser mayor a '+mack);
			$('#baseigt1').val(mack);
			desanclaigt()
			calpago7();
		}else{
			if(ingreso==0 && pago==0 && financia==0){
				$('#baseigt1').val(roundNumber(base,2));
				$('#ingreso4').val(montoigt);
				$('#pago4').val(montoigt);
				$('#financia4').val(0);
			}else if(pago>0 && financia==0){
				$('#baseigt1').val(roundNumber(base,2));
				$('#ingreso4').val(montoigt);
				$('#pago4').val(montoigt);
				$('#financia4').val(0);
			}else if(pago==0 && financia>0){
				$('#baseigt1').val(roundNumber(base,2));
				$('#ingreso4').val(montoigt);
				$('#pago4').val(0);
				$('#financia4').val(montoigt);
			}else{
				$('#baseigt1').val(roundNumber(base,2));
				$('#ingreso4').val(montoigt);
				$('#pago4').val(montoigt);
				$('#financia4').val(0);
			}
			
			anclaigt();
		}
	}
	
	totaliza();
}

//Al cambiar la base del igt1
function changebaseigt2(){
	console.log('changebaseigt2');
	var base= Number($('#baseigt2').val());
	var igt2= Number($('#igt2').val());
	
	if(base>baseigt2){
		alert('La base no puede ser mayor a '+baseigt2);
		$('#baseigt2').val(baseigt2);
		cbaseigt2();
		desanclaigt2();
	}else if(igt2==0){
		('#montoigt2').val(0);
		anclaigt2();
	}else{
		$('#montoigt2').val(roundNumber((base*igt2)/100,2));
		anclaigt2();
	}
	
	calpago14();
}

function anclaigt2(){
	console.log('anclaigt2');
	$('#igt2').css('background-color','#FFFF00');
	$('#montoigt2').css('background-color','#FFFF00');
}

function desanclaigt2(origen=''){
	console.log('desanclaigt2');
	if(origen!='r'){
		$('#igt2').css('background-color','#FFFFFF');
		$('#montoigt2').css('background-color','#FFFFFF');
		$('#igt2').removeAttr("readonly");
		$('#baseigt2').removeAttr("readonly");
		$('#montoigt2').removeAttr("readonly");
	}
}

function validachange3(){
	console.log('validachange3');
	 var firstDiv = $('#igt2');
     var currentBgColor = firstDiv.css('background-color');
     if(currentBgColor==='rgb(255, 255, 0)'){
		 $('#baseigt2').attr("readonly", "readonly");
		 $('#igt2').attr("readonly", "readonly");
		 $('#montoigt2').attr("readonly", "readonly");
	 }else{
		 $('#baseigt2').removeAttr("readonly");
		 $('#igt2').removeAttr("readonly");
		 $('#montoigt2').removeAttr("readonly");
	 }
	 
	 console.log('validachange3: '+checkigt);
}

function recal_igt2(){
	console.log('recal_igt2');
	$('#baseigt2').val(baseigt2);
	cbaseigt2();
	desanclaigt2();
}

//Al cambiar la base del flat
function changebaseflat(){
	console.log('changebaseflat');
	var base 	= Number($('#baseflat').val());
	var flat		= Number($('#flat').val());
	var mflat	= Number((base*flat)/100)
	
	$('#mflat').val(roundNumber(mflat,2));
	
	var pago	= Number($('#pago8').val());
	var financia	= Number($('#financia8').val());
	var ingreso	= Number($('#ingreso8').val());
	
	if(ingreso==0 && pago==0 & financia==0){
		$('#ingreso8').val(roundNumber(mflat,2));
		$('#pago8').val(roundNumber(mflat,2));
		$('#financia8').val(0);
	}else if(pago>0 & financia==0){
		$('#ingreso8').val(roundNumber(mflat,2));
		$('#pago8').val(roundNumber(mflat,2));
		$('#financia8').val(0);
	}else if(pago==0 & financia>0){
		$('#ingreso8').val(roundNumber(mflat,2));
		$('#pago8').val(0);
		$('#financia8').val(roundNumber(mflat,2));
	}else{
		$('#ingreso8').val(roundNumber(mflat,2));
		$('#pago8').val(roundNumber(mflat,2));
		$('#financia8').val(0);
	}
	anclaflat();
	totaliza('flat');
}

function anclaflat(){
	console.log('anclaflat');
	$('#flat').css('background-color','#FFFF00');
	$('#mflat').css('background-color','#FFFF00');
	$('#ingreso8').css('background-color','#FFFF00');
	$('#pago8').css('background-color','#FFFF00');
	$('#financia8').css('background-color','#FFFF00');
}

function desanclaflat(){
	console.log('desanclaflat');
	$('#flat').css('background-color','#FFFFFF');
	$('#mflat').css('background-color','#FFFFFF');
	$('#ingreso8').css('background-color','#FFFFFF');
	$('#pago8').css('background-color','#FFFFFF');
	$('#financia8').css('background-color','#FFFFFF');
	$('#baseflat').removeAttr("readonly");
	$('#flat').removeAttr("readonly");
	$('#mflat').removeAttr("readonly");
}

function validachange5(){
	console.log('validachange5');
	 var firstDiv = $('#flat');
     var currentBgColor = firstDiv.css('background-color');
     if(currentBgColor==='rgb(255, 255, 0)'){
		 $('#baseflat').attr("readonly", "readonly");
		 $('#flat').attr("readonly", "readonly");
		 $('#mflat').attr("readonly", "readonly");
	 }else{
		 $('#baseflat').removeAttr("readonly");
		 $('#flat').removeAttr("readonly");
		 $('#mflat').removeAttr("readonly");
	 }
	 
	 console.log('validachange5: '+checkigt);
}

function recal_flat(){
	console.log('recal_flat');
	desanclaflat();
	/*cambiacuota2();*/
	totaliza();
}

//Al cambiar el % flat
function changecflat(){
	console.log('changecflat');
	
	var base 	= Number($('#baseflat').val());
	var flat		= Number($('#flat').val());
	var mflat	= Number((base*flat)/100)
	
	$('#mflat').val(roundNumber(mflat,2));
	
	var valor1= Number($('#pago8').val());
	var valor2= Number($('#financia8').val());
	$('#ingreso8').val(roundNumber(mflat,2));
	
	if(valor1!=0){
		$('#pago8').val(roundNumber(mflat,2));
		$('#financia8').val(0);
	}
	if(valor2!=0){
		$('#pago8').val(0);
		$('#financia8').val(roundNumber(mflat,2));
	}
	if(valor1==0 && valor2==0){
		$('#pago8').val(roundNumber(mflat,2));
		$('#financia8').val(0);
	}
	anclaflat();
	totaliza('flat');
}

//Al modificar changemontoigt2
function changemontoigt2(){
	console.log('changemontoigt2');
	var igt2	= Number($('#igt2').val());
	var montoigt= Number($('#montoigt2').val());
	var base	= Number(montoigt/(igt2/100));
	
	if(base>baseigt2){
		alert('La base no puede ser mayor a '+baseigt2);
		$('#baseigt2').val(baseigt2);
		calpago11();
		desanclaigt2();
	}else if(igt2==0){
		alert('El porcentaje de percepcion debe ser mayor a cero');
		$('#montoigt2').val(0);
		$('#baseigt2').val(0);
		anclaigt2();
	}else{
		$('#baseigt2').val(roundNumber(base,2));
		anclaigt2();
	}
	
	calpago14();
}

//Al modificar mseguro
function changemseguro(){
	console.log('changemseguro');
	var seguro	= Number($('#seguro').val());
	var importe	= Number($('#importe1').val());
	var mseguro	= Number($('#mseguro').val());
	var valor	= Number($('#valorseguro').val());
	var base	= Number(mseguro/(seguro/100));
	var ingreso	= Number($('#ingreso6').val());
	var pago	= Number($('#pago6').val());
	var financia	= Number($('#financia6').val());
	
	/*
	if(mseguro>importe){
		alert('La base no puede ser mayor a '+importe);
		calpago15();
	}*/
	 
	if(seguro==0){
		alert('El porcentaje de seguro debe ser mayor a cero');
		$('#mseguro').val(0);
		$('#ingreso6').val(0);
		$('#pago6').val(0);
		$('#financia6').val(0);
		desanclaseguro();
	}else{
		$('#valorseguro').val(roundNumber(base,2));
		if(ingreso==0 && pago==0 && financia==0){
			$('#ingreso6').val(mseguro);
			$('#pago6').val(mseguro);
			$('#financia6').val(0);
		}else if(pago>0 && financia==0){
			$('#ingreso6').val(mseguro);
			$('#pago6').val(mseguro);
			$('#financia6').val(0);
		}else if(pago==0 && financia>0){
			$('#ingreso6').val(mseguro);
			$('#pago6').val(0);
			$('#financia6').val(mseguro);
		}else{
			$('#ingreso6').val(mseguro);
			$('#pago6').val(mseguro);
			$('#financia6').val(0);
		}
		
		anclaseguro();
		desanclaflat();
	}
	
	totaliza();
}

function anclaseguro(){
	console.log('anclaseguro');
	$('#seguro').css('background-color','#FFFF00');
	$('#mseguro').css('background-color','#FFFF00');
	$('#ingreso6').css('background-color','#FFFF00');
	$('#pago6').css('background-color','#FFFF00');
	$('#financia6').css('background-color','#FFFF00');
}

function desanclaseguro(){
	console.log('desanclaseguro');
	$('#seguro').css('background-color','#FFFFFF');
	$('#mseguro').css('background-color','#FFFFFF');
	$('#ingreso6').css('background-color','#FFFFFF');
	$('#pago6').css('background-color','#FFFFFF');
	$('#financia6').css('background-color','#FFFFFF');
	$('#valorseguro').removeAttr("readonly");
	$('#seguro').removeAttr("readonly");
	$('#mseguro').removeAttr("readonly");
}

function validachange4(){
	console.log('validachange4');
	 var firstDiv = $('#seguro');
     var currentBgColor = firstDiv.css('background-color');
     if(currentBgColor==='rgb(255, 255, 0)'){
		 $('#valorseguro').attr("readonly", "readonly");
		 $('#seguro').attr("readonly", "readonly");
		 $('#mseguro').attr("readonly", "readonly");
	 }else{
		 $('#valorseguro').removeAttr("readonly");
		 $('#seguro').removeAttr("readonly");
		 $('#mseguro').removeAttr("readonly");
	 }
	 
	 console.log('validachange4: '+checkigt);
}

function recal_seguro(){
	console.log('recal_seguro');
	desanclaseguro();
	calpago15('flat');
}

//Al cambiar seguro
function changeseguro(){
	console.log('changeseguro');
	changevseguro();
	desanclaflat();
}

//Al modificar islr
function changeislr(){
	console.log('chanceislr');
	calpago12();
	calpago14();
}

//Al modificar RIVA2
function changeriva2(){
	console.log('changeriva2');
	calpago13();
	calpago14();
}

//Al modificar RIVA
function changeriva(){
	console.log('changeriva');
	calpago5();
	/*calpago8();*/
}

function changetotdft(){
	console.log('changetotdft');
	/*
	var totdft = Number($('#totdft').val());
	$('#ingreso5').val(totdft);
	$('#pago5').val(totdft);
	$('#financia5').val(totdft);
	
	calpago14();*/
	cbaseigt2();
	totaliza();
}

function pierdefoco(){
	console.log('pierdefoco');
	 $('#setra').focus().select();
	 calpago2();
}

function scliadd() {
	console.log('scliadd');
	$.post("<?php echo site_url('ventas/scli/dataeditdialog/create') ?>", function(data){
		$('#scliexp').html(data);
		$('#scliexp').dialog('open');
	});
};

function colorscli(){
	console.log('colorscli');
	if($('#contrib').val()!=''){
		if($('#contrib').val()!='E'){
			$('#mtp').text('ORDINARIO');
			$('#mtp').css("background", "#203864");
			$('#reteiva2').val(0);
			$('#igt').val(0);
		}else if($('#contrib').val()=='E'){
			$('#mtp').text('ESPECIAL');
			$('#mtp').css("background", "#203864");
			$('#reteiva2').val(75);
			$('#igt').val(3);
		}else{
			$('#mtp').css("background", "#FFFFFF");
			$('#reteiva2').val(0);
			$('#igt').val(0);
		}
	}else{
		$('#mtp').css("background", "#FFFFFF");
	}
}

//Recalcula la hoja
function brecalcula(){
	console.log('brecalcula');
	calpago1('flat');
	calpago2('r');
	calpago3('r');
	calpago4();
	calpago9('r');
	calpago12();
	calpago13();
	calpago14();
	calpago15('r');
	cbaseigt2('r');
	cambiatipo();
}

function taccesorios(){
	console.log('taccesorios');
	if(flagacc == 0){
		$('#tableacc').show();
		$('#tr_totalacc').show();
		flagacc = 1;
	}else{
		if(confirm('Se borrarán los datos de accesorios al continuar. ¿Deseas proceder?')){
			$('#tableacc').hide();
			$('#tr_totalacc').hide();
			flagacc = 0;
			limpiaacc();
			totaacc();
			totaliza();
		}
	}
}

function add_itfpcma(){
	console.log('add_itfpcma');
	var htm = <?php echo $camposa; ?>;
	can = itsnte_cont3.toString();
	con = (itsnte_cont3+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__INPL3__").after(htm);
	$("#cana_"+can).numeric(".");
	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itspre();
			return false;
		}
	});
	autocod(can);
	$('#codigo_'+can).focus();
	itsnte_cont3=itsnte_cont3+1;
}

function del_itfpcma(id){
	console.log('del_itfpcma');
	id = id.toString();
	$('#tr_itfpcma_'+id).remove();
	totaacc();
	totaliza();
}

function autocod(id){
	console.log('autocod');
	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvfinancia'); ?>",
				type: "POST",
				dataType: "json",
				data: {"codcli":$('#cod_cli').val(), "q":req.term},
				success:
					function(data){
						var sugiere = [];
						$.each(data,
							function(i, val){
								sugiere.push( val );
							}
						);
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			var r = validaacc(id,ui.item.codigo);
			if(r == 0){
				$('#codigo_'+id).attr("readonly", "readonly");
				$('#importe_'+id).attr("readonly", "readonly");
				$('#ingreso_'+id).attr("readonly", "readonly");
				$('#pago_'+id).attr("readonly", "readonly");
				$('#financia_'+id).attr("readonly", "readonly");
				$('#codigo_'+id).val(ui.item.codigo);
				$('#desca_'+id).val(ui.item.descrip);
				$('#precio_'+id).val(ui.item.precio1);
				$('#cana_'+id).val(1);
				$('#importe_'+id).val(ui.item.precio1);
				$('#ingreso_'+id).val(ui.item.precio1);
				$('#pago_'+id).val(ui.item.precio1);
				$('#financia_'+id).val(0);
				/*$('#financia_'+id).val(ui.item.precio1);*/
				totaacc();
				totaliza();
			}else{
				alert('El código: '+ui.item.codigo+' se encuentra duplicado.');
				$('#tr_itfpcma_'+id).remove();
				totaacc();
				totaliza();
			}
		}
	});
}

function validaacc(id,codigo){
	console.log('validaacc');
	var arr		= $('input[name^="codigo_"]');
	var cuenta	= 0;
	var actual	= '';
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind		= this.name.substring(pos+1);
			actual	= $('#codigo_'+ind).val();
			
			if(codigo == actual){
				cuenta++;
			}
		}
	});
	
	console.log('validaacc: '+cuenta);
	return cuenta;
}

function limpiaacc(){
	console.log('limpiaacc');
	var arr = $('input[name^="codigo_"]');
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#tr_itfpcma_'+ind).remove();
		}
	});
}

function totaacc(){
	console.log('totaacc');
	var arr		= $('input[name^="codigo_"]');
	var importe	= 0;
	var ingreso	= 0;
	var pago	= 0;
	var financia	= 0;
	var simporte= 0;
	var singreso= 0;
	var spago	= 0;
	var sfinancia= 0;
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			importe = Number($('#importe_'+ind).val());
			ingreso = Number($('#ingreso_'+ind).val());
			pago	= Number($('#pago_'+ind).val());
			financia = Number($('#financia_'+ind).val());
			
			simporte= Number(importe+simporte);
			singreso= Number(ingreso+singreso);
			spago	= Number(pago+spago);
			sfinancia= Number(financia+sfinancia);
		}
	});
	
	$('#totala1').text(nformat(simporte,2));
	$('#totala2').text(nformat(singreso,2));
	$('#totala3').text(nformat(spago,2));
	$('#totala4').text(nformat(sfinancia,2));
}

function importe(id){
	console.log('importe');
	id = id.toString();

	var precio	= Number($('#precio_'+id).val());
	var cana	= Number($('#cana_'+id).val());
	var pago	= Number($('#pago_'+id).val());
	var financia	= Number($('#financia_'+id).val());
	var importe	= Number(precio*cana);
	
	$('#importe_'+id).val(roundNumber(importe,2));
	$('#ingreso_'+id).val(roundNumber(importe,2));
	
	if(pago != 0 && financia == 0){
		$('#pago_'+id).val(roundNumber(importe,2));
		$('#financia_'+id).val(0);
	}else if(pago == 0 && financia != 0){
		$('#financia_'+id).val(roundNumber(importe,2));
		$('#pago_'+id).val(0);
	}else{
		$('#pago_'+id).val(roundNumber(importe,2));
		$('#financia_'+id).val(0);
	}
	
	totaacc();
	totaliza();
}

function clickaccfinancia(id){
	console.log('clickaccfinancia');
	id = id.toString();
	
	var pago	= Number($('#pago_'+id).val());
	var financia	= Number($('#financia_'+id).val());
	var importe	= Number($('#importe_'+id).val());
	
	$('#financia_'+id).val(importe);
	$('#pago_'+id).val(0);
	totaacc();
	totaliza();
}

function clickaccpago(id){
	console.log('clickaccpago');
	id = id.toString();
	
	var pago	= Number($('#pago_'+id).val());
	var financia	= Number($('#financia_'+id).val());
	var importe	= Number($('#importe_'+id).val());
	
	$('#pago_'+id).val(importe);
	$('#financia_'+id).val(0);
	totaacc();
	totaliza();
}

function tablaacc(){
	console.log('tablaacc');
	var arr = $('input[name^="codigo_"]');
	var i	= 0;
	
	jQuery.each(arr, function(){
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			if($(this).val() != ''){
				i++;
			}
		}
	});
	
	if(i > 0){
		flagacc = 1;
		$('#tableacc').show();
		$('#tr_totalacc').show();
		totaacc();
	}else{
		flagacc = 0;
		$('#tableacc').hide();
		$('#tr_totalacc').hide();
		limpiaacc();
	}
}

function changeaccion(e=''){
	let flag = Number($('#flag3').text());
	let accion = $('#accion').val();
	console.log('accion: '+accion+' e: '+e+' flag3: '+flag);
	
	if(e === '' && flag == 1){
		alert('Ya tienes un proceso en curso. Para continuar con esta opción, por favor inicia una nueva propuesta.');
	}else{
		if(accion == 'V'){
			$('#block1').show();
			$('#block2').show();
			$('#block3').show();
			fillnegocia('V');
		}else{
			setzero();
			changeingreso1();
			totaliza();
			$('#block1').hide();
			$('#block2').show();
			$('#block3').hide();
			cambianegocia(accion); /*If it's F*/
			fillnegocia('F');
		}
		
		if(e != 'S')fillcodigoa(accion);
	}
}

function fillnegocia(accion=''){
	console.log('fillnegocia: '+accion);
	$('#negocia').empty();
	
	if(accion == 'V'){
		/*
		const items = [
			{ val: '', text: 'Tipo De Cuota' },
			{ val: 'CONTADO', text: 'CONTADO' },
			{ val: 'CREDITO', text: 'CREDITO' }
		];*/
		
		const items = [
			{ val: 'CREDITO', text: 'CREDITO' },
			{ val: 'CONTADO', text: 'CONTADO' }
		];
		
		const dropdown = document.getElementById('negocia');
		const fragment = document.createDocumentFragment();
		
		items.forEach(item => {
			const opt = document.createElement('option');
			opt.value = item.val;
			opt.textContent = `${item.text}`;
			fragment.appendChild(opt);
		});
		
		dropdown.appendChild(fragment);
	}else if(accion == 'F'){
		const items = [
			{ val: 'CREDITO', text: 'CREDITO' }
		];
		
		const dropdown = document.getElementById('negocia');
		const fragment = document.createDocumentFragment();
		
		items.forEach(item => {
			const opt = document.createElement('option');
			opt.value = item.val;
			opt.textContent = `${item.text}`;
			fragment.appendChild(opt);
		});
		
		dropdown.appendChild(fragment);
	}else{
		alert('Algo salió mal. Por favor, contacta a soporte.');
	}
}

function fillcodigoa(accion=''){
	console.log('fillcodigoa: '+accion);
	$('#codigoa').empty();
	
	if(accion == 'V'){
		$.ajax({
			url: "<?php echo site_url('ventas/fpcm/getvehicles'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {},
			success: function(data){
				console.log(data);
				const $dropdown = $('#codigoa');
				$dropdown.append($('<option>', {
					value: '',
					text: 'Selecciones una opción'
				}));
				
				$.each(data.rows,
					function(i, val){
						const items = [
							{ val: val.codigoa, text: val.vehiculo }
						];
						
						const dropdown = document.getElementById('codigoa');
						const fragment = document.createDocumentFragment();
						
						items.forEach(item => {
							const opt = document.createElement('option');
							opt.value = item.val;
							opt.textContent = `${item.text}`
							fragment.appendChild(opt);
						});
						
						dropdown.appendChild(fragment);
					}
				);
			},
		});
	}else if(accion == 'F'){
		$.ajax({
			url: "<?php echo site_url('ventas/fpcm/getfinancia'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {},
			success: function(data){
				console.log(data);
				const $dropdown = $('#codigoa');
				
				$dropdown.append($('<option>', {
					value: '',
					text: 'Selecciones una opción'
				}));
				
				$.each(data.rows,
					function(i, val){
						const items = [
							{ val: val.codigoa, text: val.vehiculo }
						];
						
						const dropdown = document.getElementById('codigoa');
						const fragment = document.createDocumentFragment();
						
						items.forEach(item => {
							const opt = document.createElement('option');
							opt.value = item.val;
							opt.textContent = `${item.text}`
							fragment.appendChild(opt);
						});
						
						dropdown.appendChild(fragment);
					}
				);
			},
		});
		
		/*
		const items = [
			{ val: 'FINANCIA', text: 'Cesion de Credito Mack de Venezuela' }
		];
		
		const dropdown = document.getElementById('codigoa');
		const fragment = document.createDocumentFragment();
		
		items.forEach(item => {
			const opt = document.createElement('option');
			opt.value = item.val;
			opt.textContent = item.val ? `${item.val} ${item.text}` : item.text;
			fragment.appendChild(opt);
		});
		
		dropdown.appendChild(fragment);
		
		setTimeout(
			function recargar(){
				cambiavehiculo();
			},
			500
		);*/
	}else{
		alert('Algo salió mal. Por favor, contacta a soporte.');
	}
}

/*Set values ​​to zero*/
function setzero(){
	$('#factmack').val(0);
	$('#setra').val(0);
	$('#ingreso2').val(0);
	$('#pago2').val(0);
	$('#financia2').val(0);
	$('#subtota').val(0);
	$('#iva1').val(0);
	$('#impuesto1').val(0);
	$('#ingreso3').val(0);
	$('#pago3').val(0);
	$('#financia3').val(0);
	$('#totafacmack').val(0);
	$('#reteiva2').val(0);
	$('#montoreteiva2').val(0);
	$('#netomack').val(0);
	$('#baseigt1').val(0);
	$('#igt').val(0);
	$('#montoigt').val(0);
	$('#ingreso4').val(0);
	$('#pago4').val(0);
	$('#financia4').val(0);
	$('#totpaga1').val(0);
	$('#valorseguro').val(0);
	$('#seguro').val(0);
	$('#mseguro').val(0);
	$('#ingreso6').val(0);
	$('#pago6').val(0);
	$('#financia6').val(0);
	$('#titulo').val(0);
	$('#ingreso7').val(0);
	$('#pago7').val(0);
	$('#financia7').val(0);
	$('#otro').val(0);
	$('#ingreso10').val(0);
	$('#pago10').val(0);
	$('#financia10').val(0);
}
</script>
<style>
	#maintabcontainer ul { font-size: 9px; }
	
	.parpadeante {
        animation: parpadear 1s infinite;
    }
    
    @keyframes parpadear {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }
</style>
<?php } ?>
<fieldset  style='border: 0px outset #000000;background: #FFFFFF;'>
	<table width='100%'>
		<tr><td colspan='2'>
			<table style='width:100%;border: 2px outset #7CA0C3;' cellspacing='0' cellpadding='1'>
				<tr><td colspan='7'><table width='100%'>
				<tr>
					<td style='width:10%;text-align: center;'><img src="../../images/dft.png" alt="none" width="50" height="50"></td>
					<td style='width:10%;text-align: center;'><img src="../../images/mack.png" alt="none" width="50" height="50"></td>
					<td class="littletablerowth" style='width:60%;font-size: 16pt;text-align: center;background: #203864;color: #FFFFFF;'>*** PROPUESTA COMERCIAL ***</td>
					<td style='width:20%;text-align: center;'><img src="../../images/don.png" alt="none" width="120" height="40"></td>
				</tr>
				</table></td></tr>
				<tr>
					<td colspan ='2' class="parpadeante" id='msj' style='color: #A52A2A;font-weight: bold;'>&nbsp;</td>
					<td class="littletablerowth"><?php echo $form->accion->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->accion->output; ?></td>
					<td id='flag2' style='color: #FFFFFF;'>0</td>
					<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
				</tr>
				<tr>
					<td class="littletablerowth"><?php echo $form->cod_cli->label;  ?>
					<td class="littletablerow"  ><?php echo $form->cod_cli->output; ?>
					<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente')); ?></a></td>
					<td class="littletablerowth"><?php echo $form->rifci->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->rifci->output; ?></td>
					<td></td>
					<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
				</tr>
				<tr>
					<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
					<td class="littletablerowth"><?php echo $form->contrib->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->contrib->output; ?></td>
					<td id='mtp' style='text-align: center;color: #FFFFFF;' class="littletablerowth"></td>
					<td class="littletablerowth"><?php echo $form->vend->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->vend->output; ?></td>
				</tr>
				<tr>
					<td class="littletablerowth"><?php echo $form->codigoa->label;  ?></td>
					<td class="littletablerow"><?php echo $form->codigoa->output.' ';  ?><a id='codsprv' style='font-weight: bold;text-align: center;background: #000000; color: #FFFFFF;' class="littletablerowth"></a></td>
					<td style='background: #F3F3DD;border-top: 0px solid #FFA500;border-left: 0px solid #FFA500;' class="littletablerowth"><?php echo $form->negocia->label;  ?></td>
					<td style='background: #F3F3DD;border-top: 0px solid #FFA500;' class="littletablerow"  ><?php echo $form->negocia->output; ?></td>
					<td style='background: #F3F3DD;border-top: 0px solid #FFA500;'></td>
					<td class="littletablerowth" style='background: #F3F3DD;border-top: 0px solid #FFA500;width:10%;'><?php echo $form->frecuencia->label; ?></td>
					<td class="littletablerow"   style='background: #F3F3DD;border-top: 0px solid #FFA500;border-right: 0px solid #FFA500;width:12%;text-align: right;'><?php echo $form->frecuencia->output; ?></td>
				</tr>
				<tr>
					<td class="littletablerowth"><?php echo $form->vehiculo->label; ?></td>
					<td class="littletablerow"  ><?php echo $form->vehiculo->output; ?></td>
					<td class="littletablerowth" style='background: #F3F3DD;border-bottom: 0px solid #FFA500;border-left: 0px solid #FFA500;text-align: center;'><?php echo $form->nrocuotas2->label; ?></td>
					<td class="littletablerow"	 style='background: #F3F3DD;width:14%;border-bottom: 0px solid #FFA500;text-align: right;'><?php echo $form->nrocuotas2->output; ?></td>
					<td style='background: #F3F3DD;border-bottom: 0px solid #FFA500;'></td>
					<td class="littletablerowth" style='background: #F3F3DD;border-bottom: 0px solid #FFA500;'><?php echo $form->inicial->label;  ?></td>
					<td class="littletablerow"   style='background: #F3F3DD;border-bottom: 0px solid #FFA500;border-right: 0px solid #FFA500;text-align: right;'><?php echo $form->inicial->output; ?></td>
				</tr>
				<tr>
					<td colspan='7'>
						<table border=0 style='width:50%;border: 0px outset #000000;' cellspacing='0' cellpadding='0'>
							<tr>
								<td style='width:13%;' class="littletablerowth"><?php echo $form->placa->label;  ?></td>
								<td style='width:14%;' class="littletablerow"  ><?php echo $form->placa->output; ?></td>
								<td class="littletablerowth"><?php echo $form->anho->label;  ?></td>
								<td style='width:12%;' class="littletablerow"  ><?php echo $form->anho->output; ?></td>
								<td class="littletablerowth"><?php echo $form->color->label;  ?></td>
								<td class="littletablerow"  ><?php echo $form->color->output; ?></td>
								<td id='flag3' style='color: #FFFFFF;'>0</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td></tr>
		<tr><td colspan='2'>
			<table id='table1' style='width:100%;border: 2px outset #7CA0C3;' cellspacing='0' cellpadding='0'>
				<tr>
					<td style='text-align: center;background: #203864;color: #FFFFFF;width:28%;' class="littletablerowth">Descripcion</td>
					<td style='text-align: center;background: #203864;color: #FFFFFF;width:6%;' class="littletablerowth">Cant</td>
					<td style='text-align: center;background: #203864;color: #FFFFFF;width:6%;' class="littletablerowth">Importe</td>
					<td style='text-align: center;background: #203864;color: #FFFFFF;width:15%;' class="littletablerowth">Ingresos Financiera</td>
					<td style='text-align: center;background: #203864;color: #FFFFFF;width:10%;' class="littletablerowth">Al Pago Inicial</td>
					<td style='text-align: center;background: #203864;color: #FFFFFF;width:14%;' class="littletablerowth">Financia-  miento</td>
				</tr>
				<tr>
					<td class="littletablerowth"  id='mvh' style='color: #2F5597;'></td>
					<td class="littletablerow"  ></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->importe1->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso1->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago1->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia1->output; ?></td>
				</tr>
				<tbody id='block1'>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td style='background: #92D050;color: #000000;' class="littletablerowth"><?php echo $form->factmack->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->factmack->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->setra->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->setra->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso2->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago2->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia2->output; ?></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td class="littletablerowth"><?php echo $form->subtota->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->subtota->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td class="littletablerowth"><?php echo $form->iva1->label;  ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->iva1->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->impuesto1->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso3->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago3->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia3->output; ?></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td class="littletablerowth"><u><?php echo $form->totafacmack->label;  ?></u></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->totafacmack->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td class="littletablerowth"><?php echo $form->reteiva2->label;  ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->reteiva2->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->montoreteiva2->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td class="littletablerowth"><?php echo $form->netomack->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->netomack->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<?php $etiqueta1 = "<a style='color: #008000; font-weight: bold;'> Base USD:</a>"; ?>
					<tr style='border: 0px outset #000000;background: #EEF3F7;'>
						<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->igt->label.' -'.$etiqueta1.$form->baseigt1->output; ?><a href='#' onclick="recal_igt()" title='Recalular' style='margin: 5px auto;'><?php echo img(array('src' =>'assets/default/images/gfx/reload.png', 'height' => 14, 'width' => 15, 'alt'=>'Recalcular', 'title' => 'Recalcular', 'border'=>'0')); ?></a></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->igt->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->montoigt->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso4->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago4->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia4->output; ?></td>
					</tr>
					<tr>
						<td style='background: #C9C9C9;color: #000000;width:10%;text-align: center;' class="littletablerowth"><?php echo $form->totpaga1->label;  ?></td>
						<td style='background: #C9C9C9;color: #000000;' class="littletablerow"  ></td>
						<td style='background: #C9C9C9;color: #000000;text-align: center;' class="littletablerow"  ><?php echo $form->totpaga1->output; ?></td>
						<td colspan='3' style='background: #C9C9C9;'></td>
					</tr>
				</tbody>
				<tbody id='block2'>
					<tr style='border: 0px outset #000000;background: #F2F8F2;'>
						<td style='background: #FFC7CE;color: #B33A6C;' class="littletablerowth"><?php echo $form->facgastos->label;  ?></td>
						<td class="littletablerow"  id='padmon' style='text-align: right;background: #FFC7CE;color: #B33A6C;'></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->facgastos->output; ?></td>
						<td><a href='#' onclick="recal_facgastos()" title='Recalular' style='margin: 5px auto;'><?php echo img(array('src' =>'assets/default/images/gfx/reload.png', 'height' => 14, 'width' => 15, 'alt'=>'Recalcular', 'title' => 'Recalcular', 'border'=>'0')); ?></a></td>
						<td colspan='2'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #F2F8F2;'>
						<td class="littletablerowth"><?php echo $form->iva2->label;  ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->iva2->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->impuesto2->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #F2F8F2;'>
						<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->totdft->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->totdft->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #F2F8F2;'>
						<td class="littletablerowth"><?php echo $form->reteislr->label;  ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->reteislr->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->montoislr->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #F2F8F2;'>
						<td class="littletablerowth"><?php echo $form->reteiva->label;  ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->reteiva->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->montoreteiva->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #F2F8F2;'>
						<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->igt2->label.' -'.$etiqueta1.$form->baseigt2->output; ?><a href='#' onclick="recal_igt2()" title='Recalular' style='margin: 5px auto;'><?php echo img(array('src' =>'assets/default/images/gfx/reload.png', 'height' => 14, 'width' => 15, 'alt'=>'Recalcular', 'title' => 'Recalcular', 'border'=>'0')); ?></a></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->igt2->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->montoigt2->output; ?></td>
						<td colspan='3'></td>
					</tr>
					<tr>
						<td style='background: #C9C9C9;color: #000000;width:10%;text-align: center;' class="littletablerowth"><?php echo $form->totpaga2->label;  ?></td>
						<td style='background: #C9C9C9;color: #000000;' class="littletablerow"  ></td>
						<td style='background: #C9C9C9;color: #000000;text-align: center;' class="littletablerow"  ><?php echo $form->totpaga2->output; ?></td>
						<td class="littletablerow"  style='background: #C9C9C9;text-align: center;'><?php echo $form->ingreso5->output; ?></td>
						<td class="littletablerow"  style='background: #C9C9C9;text-align: center;'><?php echo $form->pago5->output; ?></td>
						<td class="littletablerow"  style='background: #C9C9C9;text-align: center;'><?php echo $form->financia5->output; ?></td>
					</tr>
				</tbody>
				<?php $etiqueta2 = "<a style='color: #008000; font-weight: bold;'>Base de Vehiculo:</a>"; ?>
				<tbody id='block3'>
					<tr style='border: 0px outset #000000;background: #F7F7EC;'>
						<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->seguro->label.' -'.$etiqueta2.$form->valorseguro->output;  ?><a href='#' onclick="recal_seguro()" title='Recalular' style='margin: 5px auto;'><?php echo img(array('src' =>'assets/default/images/gfx/reload.png', 'height' => 14, 'width' => 15, 'alt'=>'Recalcular', 'title' => 'Recalcular', 'border'=>'0')); ?></a></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->seguro->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->mseguro->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso6->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago6->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia6->output; ?></td>
					</tr>
					<tr style='border: 0px outset #000000;background: #F7F7EC;'>
						<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->titulo->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->titulo->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso7->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago7->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia7->output; ?></td>
					</tr>
					<?php
					/*
					<tr style='border: 0px outset #000000;background: #F7F7EC;'>
						<td colspan='2' style='color: #2F5597;' class="littletablerowth"><?php echo $form->accesorios->label.' '.$form->accescodigo->output.' '.$form->accesdescrip->output;  ?></td>
						
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->accesorios->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso9->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago9->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia9->output; ?></td>
					</tr>
					*/?>
					<tr style='border: 0px outset #000000;background: #F7F7EC;'>
						<td style='color: #2F5597;cursor: pointer;' onclick='taccesorios();' title= 'Mostrar u ocultar accesorios' class="littletablerowth"><?php echo $form->otro->label;  ?></td>
						<td class="littletablerow"  ></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->otro->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso10->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago10->output; ?></td>
						<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia10->output; ?></td>
					</tr>
				</tbody>
				<tr style='border: 0px outset #000000;background: #F7F7EC;'>
					<td style='color: #2F5597;' class="littletablerowth"><?php echo $form->flat->label.' -'.$etiqueta1.$form->baseflat->output; ?><a href='#' onclick="recal_flat()" title='Recalular' style='margin: 5px auto;'><?php echo img(array('src' =>'assets/default/images/gfx/reload.png', 'height' => 14, 'width' => 15, 'alt'=>'Recalcular', 'title' => 'Recalcular', 'border'=>'0')); ?></a></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->flat->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->mflat->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->ingreso8->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->pago8->output; ?></td>
					<td class="littletablerow"  style='text-align: center;'><?php echo $form->financia8->output; ?></td>
				</tr>
				<tr><td colspan='6'>&nbsp;</td></tr>
				<tr><td colspan='6' id='tableacc'>
					<table style='width:100%;border: 1px outset #000000;background: #EDF0F3;'>
						<tr>
							<td class="littletablerowth" colspan='9' style='font-size: 12pt;color:#FFFFFF;text-align: center;border: 1px outset #008000; background: #203864;'>Accesorios</td>
						</tr>
						<tr id='__INPL3__'>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>CODIGO</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>DESCRIP</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>PRECIO</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>CANT.</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>IMPORTE</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>INGRESO</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>PAGO</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #008000;background: #B4C7E7;'>FINANCIA</td>
							<th bgcolor='#B4C7E7'><a href="#" onClick="add_itfpcma();"><?php echo image('add1-.png'); ?></a></th>
						</tr>
						<?php for($i=0;$i<$form->max_rel_count['itfpcma'];$i++) {
							$it_codigo  	= "codigo_${i}";
							$it_desca  	  	= "desca_${i}";
							$it_precio  	= "precio_${i}";
							$it_cana	  	= "cana_${i}";
							$it_importe  	= "importe_${i}";
							$it_ingreso		= "ingreso_${i}";
							$it_pago  		= "pago_${i}";
							$it_financia		= "financia_${i}";
						?>
						<tr id='tr_itfpcma_<?php echo $i; ?>' style='width:80%;'>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_codigo->output;	?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_desca->output;	?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_precio->output;	?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_cana->output;		?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_importe->output;	?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_ingreso->output;	?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_pago->output;		?></td>
							<td style='border: 1px outset #008000;'><?php echo $form->$it_financia->output;	?></td>
							<td class="littletablerow" align='center'>
								<a href='#' onclick='del_itfpcma(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a>
							</td>
						</tr>
						
						<?php } ?>
					</table>
				</td></tr>
				
				<tr><td colspan='6' id='tr_totalacc'>
					<table style='width:100%;border: 1px outset #000000;background:rgb(237, 240, 243);'>
						<tr style='width:100%;'>
							<td class="littletablerowth" style='width:53%;text-align: center;border: 1px outset #008000; background: #203864;color:#FFFFFF;' colspan='2'>Totales:</td>
							<td class="littletablerowth" style='width:11%;border: 1px outset #008000;text-align: right;background: #000000; color:#FFFF00;' id='totala1'></td>
							<td class="littletablerowth" style='width:11%;border: 1px outset #008000;text-align: right;background: #000000; color:#FFFF00;' id='totala2'></td>
							<td class="littletablerowth" style='width:11%;border: 1px outset #008000;text-align: right;background: #000000; color:#FFFF00;' id='totala3'></td>
							<td class="littletablerowth" style='width:11%;border: 1px outset #008000;text-align: right;background: #000000; color:#FFFF00;' id='totala4'></td>
							<td style='width:3%;'>&nbsp;</td>
						</tr>
					</table>
				</td></tr>
				
				<tr><td colspan='6'>&nbsp;</td></tr>
				<tr>
					<td class="littletablerowth" colspan='3' style='font-size: 12pt;text-align: center;background: #203864;color: #FFFFFF;'>***  Resumen de la negociacion ***</td>
					<td class="littletablerowth" style='background: #000000;color: #FFFFFF;text-align: right;' id='tot1'>0.00</td>
					<td class="littletablerowth" style='background: #000000;color: #FFFFFF;text-align: right;' id='tot2'>0.00</td>
					<td class="littletablerowth" style='background: #000000;color: #FFFFFF;text-align: right;' id='tot3'>0.00</td>
				</tr>
				<tr><td colspan='6'>&nbsp;</td></tr>
				<tr><td colspan='6'>
					<table style='width:100%;border: 1px outset #000000;background:rgb(237, 240, 243);'>
						<tr>
							<td class="littletablerowth" colspan='9' style='font-size: 12pt;text-align: center;background: #203864;color: #FFFFFF;'>***  Forma y Modalidad de pago  ***</td>
						</tr>
						<tr>
							<td colspan='3' class="littletablerowth" style='font-size: 8pt;width:25%;border: 0px outset #000000;background: #FFFFFF;color: #203864;text-align: center;'>FORMA DE PAGO DE CUOTA INICIAL</td>
							<td class="littletablerow" style='width:10%;border: 0px outset #000000;text-align: center;'><?php echo $form->tipocuota->output; ?></td>
							<td class="littletablerow" style='width:5%;border: 0px outset #000000;text-align: center;'><?php echo $form->nrocuotas1->output; ?></td>
							
							<td class="littletablerowth" style='width:10%;border: 0px outset #000000;font-size: 8pt;'><?php echo $form->fprestamo->label; ?></td>
							<td class="littletablerow" style='width:10%;border: 0px outset #000000;text-align: center;'><?php echo $form->fprestamo->output; ?></td>
							
							<td class="littletablerowth" style='width:10%;border: 0px outset #000000;font-size: 7pt;text-align: right;'><?php echo $form->vence->label; ?></td>
							<td class="littletablerow" style='width:10%;border: 0px outset #000000;text-align: center;'><?php echo $form->vence->output; ?></td>
						</tr>
						<tr>
							<td colspan='9' style='border: 0px outset #000000;background: #000000;'></td>
						</tr>
						<tr>
							<td class="littletablerowth" style='width:10%;font-size: 10pt;text-align: left;background: #203864;color: #FFFFFF;border: 0px outset #000000;'>Resumen</td>
							<td class="littletablerowth" style='width:10%;font-size: 10pt;text-align: center;color: #000000;font-weight;border: 0px outset #000000;'>Negociado</td>
							<td class="littletablerowth" style='width:10%;font-size: 10pt;text-align: center;color: #000000;font-weight;border: 0px outset #000000;'>Contado</td>
							<td class="littletablerowth" style='width:10%;font-size: 10pt;text-align: center;color: #000000;font-weight;border: 0px outset #000000;'>Prestamo</td>
							<td></td>
							<td></td>
							<td class="littletablerowth" colspan='2' style='border: 0px outset #000000;text-align: center;'>Tasa de Interés</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;'><?php echo $form->tasa1->output; ?></td>
						</tr>
						<tr>
							<td class="littletablerowth" style='width:10%;font-size: 8pt;text-align: left;background: #B4C7E7;color: #000000;border: 0px outset #000000;'>Cuota Inicial</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->negociado1->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->contado1->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->prestamo1->output; ?></td>
							<td class="littletablerowth" style='border: 0px outset #000000;text-align: center;'><?php echo $form->canapagos->label; ?></td>
							<td class="littletablerow"	 style='width:25%;border: 0px outset #000000;text-align: center;'><?php echo $form->canapagos->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->montopagos->output; ?></td>
							<td class="littletablerowth" style='width:10%;font-size: 6pt;text-align: center;color: #000000;font-weight;border: 0px outset #000000;'>TOTAL C. INICIAL</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->totacuotaini->output; ?></td>
						</tr>
						<tr>
							<td class="littletablerowth" style='width:10%;font-size: 8pt;text-align: left;background: #B4C7E7;color: #000000;border: 0px outset #000000;'>Credito</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->negociado2->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->contado2->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->prestamo2->output; ?></td>
							<td></td>
							<td></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->tasa2->output; ?></td>
							<td class="littletablerowth" style='width:10%;font-size: 6pt;text-align: center;color: #000000;font-weight;border: 0px outset #000000;'>TOTAL C. CREDITO</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->totacuotacredi->output; ?></td>
						</tr>
						<tr>
							<td class="littletablerowth" style='width:10%;font-size: 8pt;text-align: left;background: #B4C7E7;color: #000000;border: 0px outset #000000;'>Total</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->negociado3->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->contado3->output; ?></td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->prestamo3->output; ?></td>
							<td class="littletablerowth" style='font-size: 6pt;border: 0px outset #000000;text-align: center;'><?php echo $form->ccobranza->label; ?></td>
							<td class="littletablerow"	 style='width:25%;border: 0px outset #000000;text-align: center;'><?php echo $form->ccobranza->output; ?></td>
							<td class="littletablerowth" colspan='2' style='font-size: 6pt;border: 0px outset #000000;text-align: center;'>TOTAL INTERESES POR COBRAR</td>
							<td class="littletablerow"	 style='border: 0px outset #000000;text-align: center;'><?php echo $form->totinteres->output; ?></td>
						</tr>
					</table>
				</td></tr>
				<tr><td colspan='6' id='tablecuotaf'>
					<table style='width:100%;border: 1px outset #000000;background: #FEFBE7;'>
						<tr>
							<td class="littletablerowth" colspan='5' style='font-size: 12pt;text-align: center;border: 1px outset #FEB404; background: #EDDA4E;'>Aplica solo en caso de Cuotas Variables en Pago de Inicial</td>
						</tr>
						<tr>
							<td class="littletablerowth" colspan='5' style='font-size: 8pt;text-align: center;'>Total Cuotas Variables en Financiamiento Inicial</td>
						</tr>
						<tr id='__INPL2__'>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #FEB404;'>CUOTA</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #FEB404;'>PAGO</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #FEB404;'>SALDO</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #FEB404;'>INTERES</td>
							<td class="littletablerowth" style='font-size: 8pt;text-align: center;border: 1px outset #FEB404;'>TOTAL CUOTA</td>
						</tr>
						<?php for($i=0;$i<$form->max_rel_count['fpcmv'];$i++) {
							$it_nrocuotav  	= "nrocuotav_${i}";
							$it_pagov  	  	= "pagov_${i}";
							$it_saldov	  	= "saldov_${i}";
							$it_interesv	= "interesv_${i}";
							$it_totalv  	= "totalv_${i}";
						?>
						<tr id='tr_fpcmv_<?php echo $i; ?>' style='width:80%;'>
							<td style='border: 1px outset #FEB404;'><?php echo $form->$it_nrocuotav->output;    ?></td>
							<td style='border: 1px outset #FEB404;'><?php echo $form->$it_pagov->output;      	?></td>
							<td style='border: 1px outset #FEB404;'><?php echo $form->$it_saldov->output;  		?></td>
							<td style='border: 1px outset #FEB404;'><?php echo $form->$it_interesv->output; 	?></td>
							<td style='border: 1px outset #FEB404;'><?php echo $form->$it_totalv->output;     	?></td>
						</tr>
						<tr id='tr_totaltesv' style='width:80%;'>
							<td class="littletablerowth" style='text-align: center;border: 1px outset #FEB404; background: #EDDA4E;'>Totales:</td>
							<td class="littletablerowth" style='border: 1px outset #FEB404;text-align: right;background: #000000; color:#FFFF00;' id='totalv1'></td>
							<td class="littletablerowth" style='border: 1px outset #FEB404;text-align: right;background: #000000; color:#FFFF00;' id='totalv2'></td>
							<td class="littletablerowth" style='border: 1px outset #FEB404;text-align: right;background: #000000; color:#FFFF00;' id='totalv3'></td>
							<td class="littletablerowth" style='border: 1px outset #FEB404;text-align: right;background: #000000; color:#FFFF00;' id='totalv4'></td>
						</tr>
						<?php } ?>
					</table>
				</td></tr>
				<tr><td colspan='6'>
					<table style='width:100%;border: 1px outset #000000;background:rgb(237, 240, 243);'>
						<tr>
							<td class="littletablerowth" style='font-size: 6pt;text-align: left;background: #203864;color: #FFFFFF;' id='flag'>0</td>
							<td class="littletablerowth" colspan='7' style='font-size: 12pt;text-align: center;background: #203864;color: #FFFFFF;'>***  Tabla de Amortizacion  ***</td>
							<td><button type="button" onclick="brecalcula();">Recalcular</button></td>
						</tr>
						<tr id='__INPL1__'>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>NRO</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>CUOTA</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>CUOTA FIJA</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>ESPECIAL</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>TOTAL CUOTA</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>GASTOS COBRO</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>INTERESES</td>
							<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>AMORTIZACION</td>
                			<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:10%;border: 1px outset #000000;'  align='center'>SALDO</td>
						</tr>
						<?php for($i=0;$i<$form->max_rel_count['itfpcm'];$i++) {
							$it_nrocuota  	  	= "nrocuota_${i}";
							$it_fcuota  	  	= "fcuota_${i}";
							$it_cuotafija	  	= "cuotafija_${i}";
							$it_especial	  	= "especial_${i}";
							$it_totcuota  	  	= "totcuota_${i}";
							$it_girocobro  	  	= "girocobro_${i}";
							$it_interes  	  	= "interes_${i}";
							$it_amortizacion   	= "amortizacion_${i}";
							$it_saldo    		= "saldo_${i}";
						?>
						<tr id='tr_itfpcm_<?php echo $i; ?>' style='width:80%;'>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_nrocuota->output;    	?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_fcuota->output;      	?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_cuotafija->output;  	?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_especial->output; 	?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_totcuota->output;     ?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_girocobro->output;    ?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_interes->output;     	?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_amortizacion->output; ?></td>
							<td style='border: 1px outset #000000;'><?php echo $form->$it_saldo->output;     	?></td>
						</tr>
						<?php } ?>
					</table>
				</td></tr>
				<tr><td colspan='6'>
					<table style='width:100%;border: 1px outset #000000;background:rgb(237, 240, 243);'>
						<tr id='tr_totaltes' style='width:100%;'>
							<td class="littletablerowth" colspan='2' align='center' style='width:18.5%;background: #203864;color: #FFFFFF;font-weight;'>Totales</td>
							<td class="littletablerowth" id='total1' style='width:10%;text-align: right;border: 1px outset #000000;'></td>
							<td class="littletablerowth" id='total2' style='width:10%;text-align: right;border: 1px outset #000000;'></td>
							<td class="littletablerowth" id='total3' style='width:10%;text-align: right;border: 1px outset #000000;'></td>
							<td class="littletablerowth" id='total4' style='width:10%;text-align: right;border: 1px outset #000000;'></td>
							<td class="littletablerowth" id='total5' style='width:10%;text-align: right;border: 1px outset #000000;'></td>
							<td class="littletablerowth" id='total6' style='width:10%;text-align: right;border: 1px outset #000000;'></td>
							<td class="littletablerowth" id='total7' style='width:10%;text-align: right;border: 1px outset #000000;background: #B4C7E7;color: #000000;'></td>
						</tr>
					</table>
				</td></tr>
			</table>
		</td></tr>
	</table>
</fieldset>
<?php echo $form_end; ?>
