<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

$ccampos=$form->detail_fields['itfpcr'];
$campos='<tr id="tr_itfpcr_<#i#>">';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['nrocuota']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['nrogiro']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['capital_inicial']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['cuota']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['interes']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['amortiza']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['capital_final']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['giro_cobro']['field'].'</td>';
$campos.=' <td class="littletablerow oculto" style="border: 1px outset #000000;" align="center">'.$ccampos['abono']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['a_interes']['field'].'</td>';
$campos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$ccampos['intereses_mora']['field'].'</td>';
$campos.=' <td class="littletablerow oculto" style="border: 1px outset #000000;" align="center">'.$ccampos['a_capital_1']['field'].'</td>';
$campos.=' <td class="littletablerow oculto" style="border: 1px outset #000000;" align="center">'.$ccampos['a_capital_2']['field'].'</td>';
$campos.=' <td class="littletablerow oculto" style="border: 1px outset #000000;" align="center">'.$ccampos['nc_contra_gi_ab']['field'].'</td>';
$campos.=' <td class="littletablerow oculto" style="border: 1px outset #000000;" align="center">'.$ccampos['dcto_pronto_pago']['field'].'</td>';
$campos=$form->js_escape($campos);

$pccampos=$form->detail_fields['fpcrp'];
$pcampos='<tr id="tr_fpcrp_<#i#>">';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pnro']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pdocumento']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pfecha']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pvence']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pmonto']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pabonos']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pppago']['field'].'</td>';
$pcampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$pccampos['pmora']['field'].'</td>';
$pcampos=$form->js_escape($pcampos);

$cccampos=$form->detail_fields['fpcrc'];
$ccampos='<tr id="tr_fpcrc_<#i#>">';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cnro']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cdocumento']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cvence']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['csaldo']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cabonar']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cadmon']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cdcto']['field'].'</td>';
$ccampos.=' <td class="littletablerow" style="border: 1px outset #000000;" align="center">'.$cccampos['cneto']['field'].'</td>';
$ccampos=$form->js_escape($ccampos);

echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>
<script language="javascript" type="text/javascript">
var itsnte_cont	=<?php echo $form->max_rel_count['itfpcr']; ?>;
var itsnte_contp=<?php echo $form->max_rel_count['fpcrp']; ?>;
var itsnte_contc=<?php echo $form->max_rel_count['fpcrc']; ?>;
var montocobra 	= 0; /*Usada para calcular comision en giros*/
const datasmov 	= []; /*Arreglo usado para data de smov*/
var giromascobro= 0; /*Usado en la solapa cobro a cliente*/

$('#numero').attr("readonly", "readonly");
//$('#cod_cli').attr("readonly", "readonly");
$('#cliente').attr("readonly", "readonly");
$('#rifci').attr("readonly", "readonly");
$('#cuotas_pend').attr("readonly", "readonly");
$('#tasa').attr("readonly", "readonly");
$('#cobranza').attr("readonly", "readonly");
$('#monto_cuotas').attr("readonly", "readonly");
$('#deuda_pend').attr("readonly", "readonly");
$('#intereses_giros').attr("readonly", "readonly");
$('#comi_giros').attr("readonly", "readonly");
$('#saldo_presta').attr("readonly", "readonly");
$('#saldo_capital').attr("readonly", "readonly");
$('#total_giros_calc').attr("readonly", "readonly");
$('#propuesta').hide();
$('#importe_amortiza').hide();

setTimeout(function() {
	$('#accion').focus();
}, 50);

$(document).ready(function(){
	console.log('Arranque: '+' itsnte_cont: '+itsnte_cont);
    // Si ProteoERP usa jQuery UI, esto activará las solapas automáticamente
    if (typeof $.fn.tabs !== 'undefined') {
        $("#maintabcontainer").tabs({
            active: 0
        });
    } else {
        console.error("jQuery UI Tabs no está cargado en esta vista.");
    }
    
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
			$('#cliente').val(ui.item.nombre);
		}
	});
    
    $('#propuesta').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscapropuesta'); ?>",
				type: "POST",
				dataType: "json",
				
				data: {"codcli":$('#cod_cli').val(), 'q':req.term},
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
			$('#propuesta').attr("readonly", "readonly");
			$('#propuesta').val(ui.item.numero);
			$('#cliente').val(ui.item.nombre);
			$('#cod_cli').val(ui.item.cliente);
			$('#rifci').val(ui.item.rifci);
			$('#tasa').val(ui.item.tasa1);
			$('#cobranza').val(ui.item.cobra);
			montocobra = Number(ui.item.cobra);
			var tasaa  = Number(ui.item.tasa2);
			var cobraa = Number(ui.item.cobra);
			$('#monto_cuotas').val(roundNumber(tasaa+cobraa,2));
			setTimeout(
				function recargar(){
					llenacxc();
				},
				600
			);
		}
	});
	
	/*Calcula capital post amortizacion*/
	$('#importe_amortiza').keyup(function (){
		let importe  = Number($('#importe_amortiza').val());
		let saldo    = Number($('#saldo_presta').val());
		let tasai    = Number($('#tasa').val());
		let periodos = Number($('#cuotas_pend').val());
		let numero   = $('#propuesta').val();
		console.log('importe_amortiza: ' + importe + ' saldo: ' + saldo);
		
		if(numero === ''){
			alert('Es necesario ingresar el número de propuesta para continuar.');
			$('#propuesta').css('border', '2px solid red');
			$('#importe_amortiza').val('');
			
			setTimeout(function() {
				$('#propuesta').focus();
			}, 50);
		} else {
			let capital = saldo - importe; 
			$('#saldo_capital').val(roundNumber(capital, 2));
			
			/* Calcula total de giros Recalculado */
			let valorActual = saldo - importe;
			let tasa		= (tasai / 100) / 12;
			let pmt = (valorActual * tasa) / (1 - Math.pow(1 + tasa, -periodos));
			
			console.log('pmt: '+' valorActual: '+valorActual+' tasai: '+tasai+' periodos: '+periodos);
			/*
			let cuota = Number((valorActual * tasa * Math.pow(1 + tasa, periodos))/(Math.pow(1 + tasa, periodos) - 1));
			console.log('prueba: '+cuota);
			*/
			
			$('#total_giros_calc').val(roundNumber(pmt,2));
			
			setTimeout(function() {
				reestructura(); /* Calcula reestructuracion */
			}, 1000);
		}
	});
	
	/*Calcula capital post amortizacion*/
	$('#accion').change(function (){
		let accion = $('#accion').val();
		console.log('accion: '+accion);

		if(accion == 'D'){
			$('#propuesta').show();
			$('#importe_amortiza').show();
			$('#accion').prop('disabled', true);
			$('.oculto').show();
		}else if(accion == 'B'){
			$('#propuesta').show();
			$('#importe_amortiza').show();
			$('#accion').prop('disabled', true);
			$('.oculto').hide();
		}else{
			$('#propuesta').hide();
			$('#importe_amortiza').hide();
			$('#accion').prop('disabled', false);
		}
	});
	
	/*Revisa si el formulario se abre desde edit*/
	funcedit();
});

/*Para el caso del edit*/
function funcedit(){
	let numero = $('#numero').val();
	
	if(numero == '' && itsnte_cont == 1){
		console.log('funcedit: new');
	}else{
		console.log('funcedit: edit');
		totaliza_reestructuracion();
		totaliza_previa();
		totaliza_posterior();
		$('#propuesta').show();
		$('#importe_amortiza').show();
		
		// Llena datasmov
		llenadatasmov();
	}
}

// Llena datasmov
function llenadatasmov(){
	let numero = $('#numero').val();
	
	$.ajax({
		url: "<?php echo site_url('ventas/fpcr/damefpcrp'); ?>",
		dataType: 'json',
		type: 'POST',
		data: { 'numero': numero },
		success: function(data){
			if (data.length > 0) {
				datasmov.push(data); /*Usada en el calculo para reestruturacion*/
			} else {
				alert("Hubo un error buscando en la tabla fpcrp");
			}
		}
	});
}

function totaliza_reestructuracion(){
	setTimeout(function() {
		let tots = [0,0,0,0,0,0,0,0,0,0,0,0,0];
		$('input[name^="nrocuota_"]').each(function(){
			let pos = this.name.lastIndexOf('_');
			if(pos > 0){
				let ind = this.name.substring(pos+1);
				tots[0] += Number($('#capital_inicial_'+ind).val()) || 0;
				tots[1] += Number($('#cuota_'+ind).val()) || 0;
				tots[2] += Number($('#interes_'+ind).val()) || 0;
				tots[3] += Number($('#amortiza_'+ind).val()) || 0;
				tots[4] += Number($('#capital_final_'+ind).val()) || 0;
				tots[5] += Number($('#giro_cobro_'+ind).val()) || 0;
				tots[6] += Number($('#a_interes_'+ind).val()) || 0;
				tots[7] += Number($('#intereses_mora_'+ind).val()) || 0;
				tots[8] += Number($('#abono_'+ind).val()) || 0;
				tots[9] += Number($('#a_capital_1_'+ind).val()) || 0;
				tots[10]+= Number($('#a_capital_2_'+ind).val()) || 0;
				tots[11]+= Number($('#nc_contra_gi_ab_'+ind).val()) || 0;
				tots[12]+= Number($('#dcto_pronto_pago_'+ind).val()) || 0;
			}
		});
		
		for(let k = 0; k < 13; k++){
			$(`#tot${k+1}`).val(roundNumber(tots[k], 2));
		}
		$('#tot7').css('color', tots[6] < 0 ? 'red' : '');
	}, 300);
}

function totaliza_previa(){
	setTimeout(function() {
		let tots = [0,0,0,0];
		$('input[name^="pnro_"]').each(function(){
			let pos = this.name.lastIndexOf('_');
			if(pos > 0){
				let ind = this.name.substring(pos+1);
				tots[0] += Number($('#pmonto_'+ind).val()) || 0;
				tots[1] += Number($('#pabonos_'+ind).val()) || 0;
				tots[2] += Number($('#pppago_'+ind).val()) || 0;
				tots[3] += Number($('#pmora_'+ind).val()) || 0;
			}
		});
		
		for(let k = 0; k < 4; k++){
			$(`#ptot${k+1}`).val(roundNumber(tots[k], 2));
		}
	}, 300);
}

function totaliza_posterior(){
	console.log('totaliza_posterior');
	setTimeout(function() {
		let tots = [0,0,0,0,0];
		$('input[name^="cnro_"]').each(function(){
			let pos = this.name.lastIndexOf('_');
			if(pos > 0){
				let ind = this.name.substring(pos+1);
				tots[0] += Number($('#csaldo_'+ind).val()) || 0;
				tots[1] += Number($('#cabonar_'+ind).val()) || 0;
				tots[2] += Number($('#cadmon_'+ind).val()) || 0;
				tots[3] += Number($('#cdcto_'+ind).val()) || 0;
				tots[4] += Number($('#cneto_'+ind).val()) || 0;
			}
		});
		
		for(let k = 0; k < 5; k++){
			$(`#ctot${k+1}`).val(roundNumber(tots[k], 2));
		}
	}, 300);
}

/*Calcula capital post amortizacion*/
function reestructura(){
	let accion   = $('#accion').val();
	console.log('reestructura: ' + accion);
	let cuotas   = Number($('#cuotas_pend').val());
	let capital  = Number($('#saldo_capital').val());
	let totagi   = Number($('#total_giros_calc').val());
	let tasai    = Number($('#tasa').val());
	let cobranza = Number($('#cobranza').val());
	let scapital2= 0; // Para la suma de capital 2
	let amortiza = Number($('#importe_amortiza').val());
	
	del_reestructura(); 
	
	itsnte_cont = cuotas;
	let contenedor = $("#__INPL1__");
	for(let i = 0; i < cuotas; i++){
		let htm = <?php echo $campos; ?>;
		can = itsnte_cont.toString();
		con = (itsnte_cont-1).toString();
		htm = htm.replace(/<#i#>/g, itsnte_cont.toString());
		htm = htm.replace(/<#o#>/g, (itsnte_cont-1).toString());
		contenedor.after(htm);
		itsnte_cont--;
		$('#nrocuota_'+can).val(can);
	}
	
	// Bloque B IA
	if(accion === 'B'){
		let capitalAcumulado = capital; 
		let tasa = (tasai / 100) / 12;
	
		// REPARACIÓN EXCEL (ERROR B): Calculamos la porción de cobranza mensual
		// para sumarla prorrateada en cada cuota en lugar de sumarla completa.
		let cobranza_mensual = 0;
		if (cuotas > 0) {
			cobranza_mensual = Number(cobranza / cuotas);
		}
	
		// REPARACIÓN ANTERIOR (CAPITAL): Mantenemos la iteración numérica controlada
		for (let nro = 1; nro <= cuotas; nro++) {
			// Buscamos el índice real de la fila que corresponde a este número de cuota
			let ind = "";
			$('input[name^="nrocuota_"]').each(function(){
				if (Number($(this).val()) === nro) {
					let pos = this.name.lastIndexOf('_');
					ind = this.name.substring(pos+1);
				}
			});
	
			if (ind !== "") {
				let interes = capitalAcumulado * tasa;
				let amort = totagi - interes;
				let capfin = capitalAcumulado - amort;
				
				// INTEGRACIÓN: Ahora girocob suma la cuota base + la porción mensual proporcional
				/*let girocob = totagi + cobranza_mensual;*/
				let girocob = totagi + cobranza;
				
				let mora = Number(extraemora(nro));
				let ainteres = interes - mora;
				let totmora = mora + ainteres;
				
				$('#capital_inicial_'+ind).val(roundNumber(capitalAcumulado, 2));
				$('#cuota_'+ind).val(totagi);
				$('#interes_'+ind).val(roundNumber(interes, 2));
				$('#amortiza_'+ind).val(roundNumber(amort, 2));
				$('#capital_final_'+ind).val(roundNumber(capfin, 2));
				
				// Se asigna el valor corregido a la columna GIRO+COBRO
				$('#giro_cobro_'+ind).val(roundNumber(girocob, 2));
				
				$('#a_interes_'+ind).val(roundNumber(ainteres, 2)).css('color', ainteres < 0 ? 'red' : '');
				$('#intereses_mora_'+ind).val(roundNumber(totmora, 2));
	
				giromascobro = girocob; 
				capitalAcumulado = capfin; // Disminuye correctamente hacia adelante sin romperse
			}
		}
		
		llenacxcpost('B');
		$('.oculto').hide();
	}
	
	if(accion === 'D'){
		let capitalAcumulado = capital; 
		let tasa = (tasai / 100) / 12;
		
		// Cuota fija antes de la amortización
		let cuotaFija = Number($('#monto_cuotas').val()) - cobranza; 
		if(cuotaFija <= 0) {
			cuotaFija = totagi; 
		}

		let sumaCapital2Progresiva = 0; // Para llevar la suma acumulada de a_capital_2 de filas anteriores

		// Recorremos las cuotas de 1 a N
		for (let nro = 1; nro <= cuotas; nro++) {
			let ind = "";
			$('input[name^="nrocuota_"]').each(function(){
				if (Number($(this).val()) === nro) {
					let pos = this.name.lastIndexOf('_');
					ind = this.name.substring(pos+1);
				}
			});

			if (ind !== "") {
				// 1. Amortización e Interés decreciente
				let interes = capitalAcumulado * tasa;
				let amort = cuotaFija - interes;
				
				if (capitalAcumulado < amort) {
					amort = capitalAcumulado;
					cuotaFija = amort + interes;
				}

				let capfin = capitalAcumulado - amort;
				let girocob = (capitalAcumulado > 0) ? (cuotaFija + cobranza) : 0;
				
				if (capitalAcumulado <= 0) {
					interes = 0;
					amort = 0;
					capfin = 0;
					girocob = 0;
					cuotaFija = 0;
				}

				let mora = Number(extraemora(nro));
				let ainteres = interes - mora;
				let totmora = mora + ainteres;
				
				// 2. Extraer datos de CxC Previa (Columna E, F, G)
				let pmonto = 0, pabonos = 0, ppago = 0;
				$('input[name^="pnro_"]').each(function(){
					if (Number($(this).val()) === nro) {
						let pos = this.name.lastIndexOf('_');
						let pind = this.name.substring(pos+1);
						pmonto = Number($('#pmonto_'+pind).val()) || 0;
						pabonos = Number($('#pabonos_'+pind).val()) || 0;
						ppago = Number($('#pppago_'+pind).val()) || 0;
					}
				});
				
				// Columna S (Abono en Excel): E - Q - F
				let mmonto = (pmonto > 0) ? Number(pmonto - girocob - pabonos) : 0;
				
				// Columna V (A CAPITAL 1 en Excel): =IF(S=0, 0, IF(S < M, S + T, S + T - G))
				let mcapital1 = 0;
				if (mmonto === 0) {
					mcapital1 = 0;
				} else if (mmonto < cuotaFija) {
					mcapital1 = Number(mmonto + ainteres);
				} else {
					mcapital1 = Number(mmonto + ainteres - ppago);
				}
				
				// Codigo original
				// Columna W (A CAPITAL 2 en Excel) 
				/*
				let mcapital2 = 0;
				let valorProyeccion = mmonto + ainteres - ppago;
				
				if (mmonto === 0) {
					mcapital2 = 0;
				} else if (sumaCapital2Progresiva > amortiza) {
					mcapital2 = 0;
				} else if ((sumaCapital2Progresiva + valorProyeccion) > amortiza) {
					mcapital2 = Number(amortiza - sumaCapital2Progresiva);
				} else {
					if (mmonto < cuotaFija) {
						mcapital2 = Number(mmonto + ainteres);
					} else {
						mcapital2 = valorProyeccion;
					}
				}
				
				// Acumulamos el valor generado para la siguiente iteración
				sumaCapital2Progresiva += mcapital2;*/

				//Codigo de ia
				// Columna W (A CAPITAL 2 en Excel)
				let mcapital2 = 0;
				let candidatoCapital2 = (mmonto < cuotaFija)
					? (((mmonto + ainteres) < 0) ? 0 : Number(mmonto + ainteres))
					: Number(mmonto + ainteres - ppago);

				if (mmonto === 0) {
					mcapital2 = 0;
				} else if (sumaCapital2Progresiva > amortiza) {
					mcapital2 = 0;
				} else if ((sumaCapital2Progresiva + candidatoCapital2) > amortiza) {
					mcapital2 = Number(amortiza - sumaCapital2Progresiva);
				} else {
					mcapital2 = candidatoCapital2;
				}

				// Acumulamos el valor generado para la siguiente iteración
				sumaCapital2Progresiva += mcapital2;

				// Columna Y (DCTO PRONTO PAGO en Excel): =IF(S=0, 0, IF(S < E, 0, G))
				let prontop = 0;
				if (mmonto === 0 || mmonto < pmonto) {
					prontop = 0;
				} else {
					prontop = Number(ppago);
				}
				
				// Columna X (NC CONTRA GIROS ABONADOS en Excel): =IF(S=0, 0, S - Y - W)
				let contragi = 0;
				if (mmonto !== 0) {
					contragi = Number(mmonto - prontop - mcapital2);
				}
				
				// Asignación de valores corregidos al DOM
				$('#capital_inicial_'+ind).val(roundNumber(capitalAcumulado, 2));
				$('#cuota_'+ind).val(roundNumber(cuotaFija, 2));
				$('#interes_'+ind).val(roundNumber(interes, 2));
				$('#amortiza_'+ind).val(roundNumber(amort, 2));
				$('#capital_final_'+ind).val(roundNumber(capfin, 2));
				$('#giro_cobro_'+ind).val(roundNumber(girocob, 2));
				$('#abono_'+ind).val(roundNumber(mmonto, 2));
				$('#a_interes_'+ind).val(roundNumber(ainteres, 2)).css('color', ainteres < 0 ? 'red' : '');
				$('#intereses_mora_'+ind).val(roundNumber(totmora, 2));
				$('#a_capital_1_'+ind).val(roundNumber(mcapital1, 2));
				$('#a_capital_2_'+ind).val(roundNumber(mcapital2, 2));
				$('#nc_contra_gi_ab_'+ind).val(roundNumber(contragi, 2));
				$('#dcto_pronto_pago_'+ind).val(roundNumber(prontop, 2));

				capitalAcumulado = capfin;
			}
		}
		
		llenacxcpost('D');
		$('.oculto').show(); 
	}
	
	if(accion === 'X'){
		let capitalAcumulado = capital; 
		let tasa = (tasai / 100) / 12;
		
		// En la opción D se suele mantener el monto de la cuota original previa 
		// o se utiliza la cuota mensual proyectada antes de la amortización.
		// Extraemos el valor del campo 'monto_cuotas' (cuota base + cobranza original)
		let cuotaFija = Number($('#monto_cuotas').val()) - cobranza; 
		if(cuotaFija <= 0) {
			cuotaFija = totagi; // Salvador por si no está cargada la previa
		}

		// Recorremos las cuotas de manera controlada de 1 hasta el total pendiente
		for (let nro = 1; nro <= cuotas; nro++) {
			let ind = "";
			$('input[name^="nrocuota_"]').each(function(){
				if (Number($(this).val()) === nro) {
					let pos = this.name.lastIndexOf('_');
					ind = this.name.substring(pos+1);
				}
			});

			if (ind !== "") {
				// 1. Cálculo de Interés sobre el saldo acumulado decreciente
				let interes = capitalAcumulado * tasa;
				
				// 2. La amortización es la diferencia entre la cuota fija y el interés
				let amort = cuotaFija - interes;
				
				// Si el capital restante es menor que la amortización programada, 
				// ajustamos la última cuota al saldo real
				if (capitalAcumulado < amort) {
					amort = capitalAcumulado;
					cuotaFija = amort + interes;
				}

				let capfin = capitalAcumulado - amort;
				
				// En 'D', el cobro de comisión/cobranza se mantiene por cuota viva
				let girocob = cuotaFija + cobranza;
				
				// Si la deuda ya se liquidó en cuotas anteriores (capfin e inicial = 0)
				if (capitalAcumulado <= 0) {
					interes = 0;
					amort = 0;
					capfin = 0;
					girocob = 0;
					cuotaFija = 0;
				}

				let mora = Number(extraemora(nro));
				let ainteres = interes - mora;
				let totmora = mora + ainteres;
				
				// Recorre previa en busca de monto y ppago
				let pmonto = 0;
				$('input[name^="pnro_"]').each(function(){
					if (Number($(this).val()) === nro) {
						let pos = this.name.lastIndexOf('_');
						pind = this.name.substring(pos+1);
						pmonto = Number($('#pmonto_'+pind).val());
						ppago = Number($('#pppago_'+pind).val());
						console.log(' nro: ' + nro + ' pind: ' + pind + ' pmonto: ' + pmonto);
					}
				});
				
				let mmonto = Number(pmonto - girocob);
				
				// Para capital 1
				let mcapital1 = 0;
				if (mmonto == 0) {
					mcapital1 = 0;
				} else if (mmonto < ainteres) {
					mcapital1 = Number(mmonto + ainteres);
				} else {
					mcapital1 = Number(mmonto + ainteres - ppago);
				}
				
				// Para capital 2
				scapital2 = scapital2 + Number($('#a_capital_2_' + (ind - 1)).val());
				let mcapital2 = 0;
				if (mcapital1 > 0) {
					if (scapital2 > amortiza) {
						mcapital2 = 0;
					} else if (scapital2 + mmonto + ainteres - ppago > amortiza) {
						mcapital2 = Number(amortiza - scapital2);
					} else if (mmonto < cuotaFija){
						mcapital2 = Number(mmonto + ainteres);
					} else {
						mcapital2 = Number(mmonto + ainteres - ppago);
					}
				} else {
					mcapital2 = 0;
				}
				
				// Para dcto pronto pago
				let prontop = 0;
				if (mmonto == 0) {
					prontop = 0;
				} else if (mmonto < pmonto){
					prontop = 0;
				} else {
					prontop = Number(ppago);
				}
				
				// Para contra giro
				let contragi = 0;
				if (mmonto == 0) {
					contragi = 0;
				} else {
					contragi = Number(mmonto - prontop - mcapital1);
					if (contragi < 0)contragi = contragi*(-1);
				}
				
				// Asignación de valores al DOM
				$('#capital_inicial_'+ind).val(roundNumber(capitalAcumulado, 2));
				$('#cuota_'+ind).val(roundNumber(cuotaFija, 2));
				$('#interes_'+ind).val(roundNumber(interes, 2));
				$('#amortiza_'+ind).val(roundNumber(amort, 2));
				$('#capital_final_'+ind).val(roundNumber(capfin, 2));
				$('#giro_cobro_'+ind).val(roundNumber(girocob, 2));
				$('#abono_'+ind).val(roundNumber(mmonto, 2));
				$('#a_interes_'+ind).val(roundNumber(ainteres, 2)).css('color', ainteres < 0 ? 'red' : '');
				$('#intereses_mora_'+ind).val(roundNumber(totmora, 2));
				$('#a_capital_1_'+ind).val(roundNumber(mcapital1, 2));
				$('#a_capital_2_'+ind).val(roundNumber(mcapital2, 2));
				$('#nc_contra_gi_ab_'+ind).val(roundNumber(contragi, 2));
				$('#dcto_pronto_pago_'+ind).val(roundNumber(prontop, 2));

				giromascobro = girocob; 
				capitalAcumulado = capfin; // El saldo disminuye más rápido
			}
		}
		
		// Llamamos a la función de la solapa Cobro a Cliente pasando la opción 'D'
		llenacxcpost('D');
		$('.oculto').show(); // En 'D' usualmente se exponen campos de ajuste o se define el comportamiento
	}
	
	/* Bloque original
	if(accion === 'B'){
		let arr = $('input[name^="nrocuota_"]');
		let capitalAcumulado = capital; 
		let tasa = (tasai / 100) / 12;

		jQuery.each(arr, function(){
			let pos = this.name.lastIndexOf('_');
			if(pos > 0){
				let ind = this.name.substring(pos+1);
				let nro = Number($(this).val());
				
				let interes = capitalAcumulado * tasa;
				let amort = totagi - interes;
				let capfin = capitalAcumulado - amort;
				let girocob = totagi + cobranza;
				let mora = Number(extraemora(nro));
				let ainteres = interes - mora;
				let totmora = mora + ainteres;
				
				$('#capital_inicial_'+ind).val(roundNumber(capitalAcumulado, 2));
				$('#cuota_'+ind).val(totagi);
				$('#interes_'+ind).val(roundNumber(interes, 2));
				$('#amortiza_'+ind).val(roundNumber(amort, 2));
				$('#capital_final_'+ind).val(roundNumber(capfin, 2));
				$('#giro_cobro_'+ind).val(roundNumber(girocob, 2));
				$('#a_interes_'+ind).val(roundNumber(ainteres, 2)).css('color', ainteres < 0 ? 'red' : '');
				$('#intereses_mora_'+ind).val(roundNumber(totmora, 2));

				giromascobro = girocob; 
				capitalAcumulado = capfin;
			}
		});
		
		llenacxcpost('B');
	}*/
	
	// Totalización optimizada en una sola pasada por DOM
	totaliza_reestructuracion();
}

// IA
function llenacxcpost(accion){
	// clonamos el arreglo original para no alterar el estado de datasmov por si se usa en otra solapa
	let arregloObjetos = datasmov[0] ? [...datasmov[0]] : [];
	let total_giros = Number($('#total_giros_calc').val());
	let ccobranza= Number($('#cobranza').val());
	let monto_cuotas= Number($('#monto_cuotas').val());
	var numm = $('#numero').val();

	
	// 1. OBTENER EL IMPORTE DE AMORTIZACIÓN
	let importe_amortizar = Number($('#importe_amortiza').val()) || 0;
	
	// 2. EL PAGO NETO SE DISTRIBUYE LINEALMENTE ENTRE LAS CUOTAS
	let pago_neto_fijo = 0;
	if (arregloObjetos && arregloObjetos.length > 0) {
		pago_neto_fijo = Number(importe_amortizar / arregloObjetos.length);
		
		// SOLUCIÓN AL ORDEN: Forzamos a JavaScript a ordenar el arreglo de menor a mayor
		// basándonos en la propiedad .numero (Documento)
		arregloObjetos.sort(function(a, b) {
			return parseFloat(a.numero) - parseFloat(b.numero);
		});
	}
	
	console.log('llenacxcpost: '+accion+' monto_cuotas: '+monto_cuotas+' importe_amortizar: '+importe_amortizar+' items: '+arregloObjetos.length);
	del_posterior();
	
	if(accion == 'B'){
		if (arregloObjetos && arregloObjetos.length > 0) {	
			arregloObjetos.sort((a, b) =>
            	String(a.documento ?? '').localeCompare(String(b.documento ?? ''), undefined, {
            	    numeric: true,
            	    sensitivity: 'base'
            	})
        	);

				itsnte_contc = arregloObjetos.length;
				console.log('data.length: '+arregloObjetos.length);
				
				// Usamos una referencia al contenedor base para agregar las filas consecutivamente
				let ultimoElemento = $("#__INPL3__");
				
				for (let index = 0; index < arregloObjetos.length; index++) {	
					let htm = <?php echo $ccampos; ?>;
					
					// can llevará el número consecutivo correlativo en pantalla (1, 2, 3...)
					let can = (index + 1).toString();
					let con = index.toString();
					
					htm = htm.replace(/<#i#>/g, can);
					htm = htm.replace(/<#o#>/g, con);
					
					// Insertamos la fila debajo del elemento anterior para ir de arriba hacia abajo
					ultimoElemento.after(htm);
					ultimoElemento = $(`#tr_fpcrc_${can}`); 
					
					$('#cnro_'+can).val(can);
					
					let fila 			= arregloObjetos[index];
					let nroCuotaTabla	= index + 1;
					let a_interes      	= dameinteres(nroCuotaTabla);
					console.log('a_interes: '+a_interes);
					
					let gasto_admon		= 0;
					
					// El descuento toma el valor absoluto del interés calculado
					let dcto 			= Number(a_interes);
					if(dcto < 0) dcto = dcto*(-1);
					
					let pago_neto		= pago_neto_fijo;
					
					// EL ABONAR es la suma del Pago Neto + el Descuento de Interés de la fila
					/*let abonar			= Number(pago_neto + dcto);*/
					
					/*$('#cdocumento_'+can).val(fila.numero);
					$('#cdocumento_'+can).val(fila.documento);*/

					if (numm === '') {
						console.log('Numero vacio');
						$('#cdocumento_'+can).val(fila.numero);
					} else {
						console.log('Numero lleno');
						$('#cdocumento_'+can).val(fila.documento);
					}


					$('#cvence_'+can).val(fila.vence);
					//$('#csaldo_'+can).val(roundNumber(monto_cuotas+ccobranza,2));
					$('#csaldo_'+can).val(roundNumber(fila.monto-fila.abonos,2));
					
					// Busca giro+cobro
					var gico = 0;
					$('input[name^="nrocuota_"]').each(function(){
						if (Number($(this).val()) === nroCuotaTabla) {
							let pos = this.name.lastIndexOf('_');
							ind = this.name.substring(pos+1);
							gico = Number($('#giro_cobro_'+ind).val());
						}
					});
					
					
					let abonar = fila.monto-fila.abonos-gico
					$('#cabonar_'+can).val(roundNumber(abonar,2));
					$('#cadmon_'+can).val(roundNumber(gasto_admon,2));
					$('#cdcto_'+can).val(roundNumber(dcto,2));
					//$('#cneto_'+can).val(roundNumber(pago_neto,2));
					$('#cneto_'+can).val(roundNumber(abonar-dcto,2));
				}
				totaliza_posterior();
		} else {
			alert("El arreglo de movimientos está vacío o no se cargó correctamente. 1");
			return 0;
		}
	}
	
	if(accion == 'D'){
		if (arregloObjetos && arregloObjetos.length > 0) {	
			arregloObjetos.sort((a, b) =>
            	String(a.documento ?? '').localeCompare(String(b.documento ?? ''), undefined, {
            	    numeric: true,
            	    sensitivity: 'base'
            	})
        	);
				
				itsnte_contc = arregloObjetos.length;
				console.log('data.length: '+arregloObjetos.length);
				
				// Usamos una referencia al contenedor base para agregar las filas consecutivamente
				let ultimoElemento = $("#__INPL3__");
				
				for (let index = 0; index < arregloObjetos.length; index++) {	
					let htm = <?php echo $ccampos; ?>;
					
					// can llevará el número consecutivo correlativo en pantalla (1, 2, 3...)
					let can = (index + 1).toString();
					let con = index.toString();
					
					htm = htm.replace(/<#i#>/g, can);
					htm = htm.replace(/<#o#>/g, con);
					
					// Insertamos la fila debajo del elemento anterior para ir de arriba hacia abajo
					ultimoElemento.after(htm);
					ultimoElemento = $(`#tr_fpcrc_${can}`); 
					
					$('#cnro_'+can).val(can);
					
					let fila 			= arregloObjetos[index];
					let nroCuotaTabla	= index + 1;
					let a_interes      	= dameinteres(nroCuotaTabla);
					console.log('a_interes: '+a_interes);
					
					// Para gasto admon
					let gasto_admon		= 0;
					let dcto			= 0;
					$('input[name^="nrocuota_"]').each(function(){
						if (Number($(this).val()) === nroCuotaTabla) {
							let pos = this.name.lastIndexOf('_');
							pind = this.name.substring(pos+1);
							gasto_admon = Number($('#dcto_pronto_pago_'+pind).val());
							dcto = Number($('#nc_contra_gi_ab_'+pind).val());
							console.log(' nro: ' + nroCuotaTabla + ' pind: ' + pind + ' pdcto: ' + gasto_admon + ' dcto: ' +dcto);
						}
					});
					
					// El descuento toma el valor absoluto del interés calculado
					/*
					let dcto 			= Number(a_interes);
					if(dcto < 0) dcto = dcto*(-1);*/
					
					let pago_neto		= pago_neto_fijo;		
					
					// EL ABONAR es la suma del Pago Neto + el Descuento de Interés de la fila
					/*let abonar			= Number(pago_neto + dcto);*/
					
					/*$('#cdocumento_'+can).val(fila.numero);
					$('#cdocumento_'+can).val(fila.documento);*/

					if (numm === '') {
						console.log('Numero vacio');
						$('#cdocumento_'+can).val(fila.numero);
					} else {
						console.log('Numero lleno');
						$('#cdocumento_'+can).val(fila.documento);
					}

					$('#cvence_'+can).val(fila.vence);
					//$('#csaldo_'+can).val(roundNumber(monto_cuotas+ccobranza,2));
					$('#csaldo_'+can).val(roundNumber(fila.monto-fila.abonos,2));
					
					// Busca giro+cobro
					var gico = 0;
					$('input[name^="nrocuota_"]').each(function(){
						if (Number($(this).val()) === nroCuotaTabla) {
							let pos = this.name.lastIndexOf('_');
							ind = this.name.substring(pos+1);
							gico = Number($('#giro_cobro_'+ind).val());
						}
					});
					
					
					let abonar = fila.monto-fila.abonos-gico
					$('#cabonar_'+can).val(roundNumber(abonar,2));
					$('#cadmon_'+can).val(roundNumber(gasto_admon,2));
					$('#cdcto_'+can).val(roundNumber(dcto,2));
					//$('#cneto_'+can).val(roundNumber(pago_neto,2));
					$('#cneto_'+can).val(roundNumber(abonar - gasto_admon - dcto,2));
				}
				totaliza_posterior();
		} else {
			alert("El arreglo de movimientos está vacío o no se cargó correctamente. 2");
			return 0;
		}
	}
}

function llenacxcpost_original(accion){
	const arregloObjetos = datasmov[0];
	let total_giros = Number($('#total_giros_calc').val());
	let monto_cuotas= Number($('#monto_cuotas').val());
	
	// 1. OBTENER EL IMPORTE DE AMORTIZACIÓN (Ej: 4000)
	let importe_amortizar = Number($('#importe_amortiza').val()) || 0;
	
	// 2. EL PAGO NETO SE DISTRIBUYE LINEALMENTE ENTRE LAS CUOTAS
	// Esto garantiza que la sumatoria de PAGO NETO sea exactamente 4000.00
	let pago_neto_fijo = 0;
	if (arregloObjetos && arregloObjetos.length > 0) {
		pago_neto_fijo = Number(importe_amortizar / arregloObjetos.length);
	}
	
	console.log('llenacxcpost: '+accion+' monto_cuotas: '+monto_cuotas+' importe_amortizar: '+importe_amortizar+' items: '+arregloObjetos.length);
	del_posterior();
	
	if(accion == 'B'){
		if (arregloObjetos && arregloObjetos.length > 0) {	
				/*Crea filas en blanco*/
				itsnte_contc = arregloObjetos.length;
				console.log('data.length: '+arregloObjetos.length);
				let contenedor = $("#__INPL3__");
				for (let index = 0; index < arregloObjetos.length; index++) {	
					let htm = <?php echo $ccampos; ?>;
					can = itsnte_contc.toString();
					con = (itsnte_contc-1).toString();
					htm = htm.replace(/<#i#>/g, itsnte_contc.toString());
					htm = htm.replace(/<#o#>/g, (itsnte_contc-1).toString());
					contenedor.after(htm);
					itsnte_contc--;
					$('#cnro_'+can).val(can);
					
					let fila 			= arregloObjetos[index];
					let nroCuotaTabla	= index + 1;
					let a_interes      	= dameinteres(nroCuotaTabla);
					console.log('a_interes: '+a_interes);
					
					// 3. REPLICA DE LOGICA EXCEL
					let gasto_admon		= 0;
					
					// El descuento toma el valor absoluto del interés calculado
					let dcto 			= Number(a_interes);
					if(dcto < 0) dcto = dcto*(-1);
					
					// El PAGO NETO es el valor fijo distribuido (Ej: 307.69)
					let pago_neto		= pago_neto_fijo;
					
					// EL ABONAR es la suma del Pago Neto + el Descuento de Interés de la fila
					let abonar			= Number(pago_neto + dcto);
					
					$('#cdocumento_'+can).val(fila.numero);
					$('#cvence_'+can).val(fila.vence);
					$('#csaldo_'+can).val(monto_cuotas);
					$('#cabonar_'+can).val(roundNumber(abonar,2));
					$('#cadmon_'+can).val(roundNumber(gasto_admon,2));
					$('#cdcto_'+can).val(roundNumber(dcto,2));
					$('#cneto_'+can).val(roundNumber(pago_neto,2));
				}
				totaliza_posterior();
		} else {
			alert("El arreglo de movimientos está vacío o no se cargó correctamente. 3");
			return 0;
		}
	}
}

/*Llena cxc posterior*/
function llenacxcpost_old(accion){
	const arregloObjetos = datasmov[0];
	let total_giros = Number($('#total_giros_calc').val());
	let monto_cuotas= Number($('#monto_cuotas').val());
	let abonar 		= Number(giromascobro - monto_cuotas);
	/*let abonar 		= Number(total_giros - monto_cuotas);*/
	if(abonar < 0)abonar = abonar*(-1);
	console.log('llenacxcpost: '+accion+' monto_cuotas: '+monto_cuotas+' giromascobro: '+giromascobro+' items: '+arregloObjetos.length);
	del_posterior();
	
	if(accion == 'B'){
		if (arregloObjetos && arregloObjetos.length > 0) {	
				/*Crea filas en blanco*/
				itsnte_contc = arregloObjetos.length;
				console.log('data.length: '+arregloObjetos.length);
				let contenedor = $("#__INPL3__");
				for (let index = 0; index < arregloObjetos.length; index++) {	
					let htm = <?php echo $ccampos; ?>;
					can = itsnte_contc.toString();
					con = (itsnte_contc-1).toString();
					htm = htm.replace(/<#i#>/g, itsnte_contc.toString());
					htm = htm.replace(/<#o#>/g, (itsnte_contc-1).toString());
					contenedor.after(htm);
					itsnte_contc--;
					$('#cnro_'+can).val(can);
					
					let fila 			= arregloObjetos[index];
					let nroCuotaTabla	= index + 1;
					let a_interes      	= dameinteres(nroCuotaTabla);
					console.log('a_interes: '+a_interes);
					let pago_neto		= Number(abonar - a_interes);
					let dcto 			= Number(abonar - pago_neto);
					if(dcto < 0)dcto=dcto*(-1);
					
					$('#cdocumento_'+can).val(fila.numero);
					$('#cvence_'+can).val(fila.vence);
					$('#csaldo_'+can).val(monto_cuotas);
					$('#cabonar_'+can).val(roundNumber(abonar,2));
					$('#cadmon_'+can).val(roundNumber(0,2));
					$('#cdcto_'+can).val(roundNumber(dcto,2));
					$('#cneto_'+can).val(roundNumber(pago_neto,2));
				}
				totaliza_posterior();
		} else {
			alert("El arreglo de movimientos está vacío o no se cargó correctamente. 4");
			return 0;
		}
	}
}

/*Devuelve el monto del interes de tabla reestructuracion*/
function dameinteres(numero) {
	console.log('Buscando interés para la cuota nro: ' + numero);
	let arr = $('input[name^="nrocuota_"]');
	
	// Usamos un ciclo clásico para poder controlar los "return" reales de la función
	for (let i = 0; i < arr.length; i++) {
		let inputCuota = arr[i];
		let pos = inputCuota.name.lastIndexOf('_');
		
		if (pos > 0) {
			let ind = inputCuota.name.substring(pos + 1);
			let nro = Number($(inputCuota).val());
			
			// Si el número de cuota coincide con el que buscas
			if (numero == nro) {
				let a_interes = Number($('#a_interes_' + ind).val()) || 0;
				
				console.log(`¡Coincidencia! Cuota: ${nro} - Interés encontrado: ${a_interes}`);
				
				// Este return DETIENE todo y saca el valor de la función inmediatamente
				return a_interes; 
			}
		}
	}
	
	// Si recorrió toda la tabla y no encontró coincidencia
	console.log('No se encontró la cuota ' + numero);
	return 0;
}

/*Devuelve el monto de mora correspondiente*/
function extraemora(nro){
	let numm = $('#numero').val();
    console.log('extraemora para cuota nro: ' + nro + ' numm: ' + numm);
    const arregloObjetos = datasmov[0]; 

	console.log('Contenido completo de datasmov[0]:', structuredClone(arregloObjetos));
    
    if (arregloObjetos && arregloObjetos.length > 0) {
		arregloObjetos.sort((a, b) =>
            String(a.documento ?? '').localeCompare(String(b.documento ?? ''), undefined, {
                numeric: true,
                sensitivity: 'base'
            })
        );

        for (let index = 0; index < arregloObjetos.length; index++) {
            let fila = arregloObjetos[index];
            let nroCuotaTabla = index + 1;
            
            if (nro == nroCuotaTabla) { 
                let moraString = fila.mora; 
                let moraNumerica = parseFloat(moraString) || 0;
                
                // Asigna nro de giro en tabla reestructuracion
                $('input[name^="nrocuota_"]').each(function(){
					if (Number($(this).val()) === nro) {
						let pos = this.name.lastIndexOf('_');
						ind = this.name.substring(pos+1);
						
						if (numm === '') {
							console.log('Numero vacio');
							$('#nrogiro_'+ind).val(fila.numero);
						} else {
							console.log('Numero lleno');
							$('#nrogiro_'+ind).val(fila.documento);
						}
						/*$('#nrogiro_'+ind).val(fila.numero);
						$('#nrogiro_'+ind).val(fila.documento);*/
					}
				});
                
                
                console.log(`¡Coincidencia encontrada! Fila ${nroCuotaTabla} - Cuota: ${fila.numero} - Mora: ${moraNumerica}`);
                return moraNumerica; 
            }
        }

        alert(`No se encontró ninguna fila que coincida con el número: ${nro}`);
        return 0; 

    } else {
        alert("El arreglo de movimientos está vacío o no se cargó correctamente. 5");
        return 0;
    }
}

/*Borra tabla de reestructuracion*/
function del_reestructura(){
	console.log('del_amortiza');
	var arr = $('input[id^="nrocuota"]');
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#tr_itfpcr_'+ind).remove();
		}
	});
}

/*Borra tabla cxc previa*/
function del_previa(){
	console.log('del_previa');
	var arr = $('input[id^="pnro_"]');
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#tr_fpcrp_'+ind).remove();
		}
	});
}

/*Borra tabla cxc posterior*/
function del_posterior(){
	console.log('del_posterior');
	var arr = $('input[id^="cnro_"]');
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			$('#tr_fpcrc_'+ind).remove();
		}
	});
}

/*Llena grid de cxc*/
function llenacxc(){
	let numero	= $('#propuesta').val();
	let smonto	= 0;
	let sbonos	= 0;
	let sppago	= 0;
	let smora	= 0;
	let cindex	= 0;
	let data	= '';
	console.log('llenacxc: '+numero);
	
	if(numero != ''){
		$.ajax({
			url: "<?php echo site_url('ventas/fpcr/damesmov'); ?>",
			dataType: 'json',
			type: 'POST',
			data: { 'numero': numero },
			success: function(data){
				if(data.length > 0){
					del_previa();
					
					/*Crea filas en blanco*/
					/*
					itsnte_contp = data.length;
					console.log('data.length: '+data.length);
					for(let i = 0; i < data.length; i++){
						var htm = <?php echo $pcampos; ?>;
						can = itsnte_contp.toString();
						con = (itsnte_contp-1).toString();
						htm = htm.replace(/<#i#>/g,can);
						htm = htm.replace(/<#o#>/g,con);
						$("#__INPL2__").after(htm);
						itsnte_contp=itsnte_contp-1;
						$('#pnro_').val(can);
					}*/
					
					let cuotas 	= data.length;
					itsnte_contp= cuotas;
					let contenedor = $("#__INPL2__");
					for(let i = 0; i < cuotas; i++){
						let htm = <?php echo $pcampos; ?>;
						can = itsnte_contp.toString();
						con = (itsnte_contp-1).toString();
						htm = htm.replace(/<#i#>/g, itsnte_contp.toString());
						htm = htm.replace(/<#o#>/g, (itsnte_contp-1).toString());
						contenedor.after(htm);
						itsnte_contp--;
						$('#pnro_'+can).val(can);
					}
					
					/*Llena filas con la data*/
					let j = 0;
					$.each(data, function(index, item){
						j++;
						index++;
						let montoLimpio = String(item.monto).replace(',', '.');
						let montoNumerico = parseFloat(montoLimpio) || 0;
						smonto += montoNumerico;
						
						montoLimpio = String(item.abonos).replace(',', '.');
						montoNumerico = parseFloat(montoLimpio) || 0;
						sbonos += montoNumerico;
						
						montoLimpio = String(item.ppago).replace(',', '.');
						montoNumerico = parseFloat(montoLimpio) || 0;
						sppago += montoNumerico;
						
						montoLimpio = String(item.mora).replace(',', '.');
						montoNumerico = parseFloat(montoLimpio) || 0;
						smora += montoNumerico;
						
						console.log('damesmov: '+index+' numero: '+item.numero);
						$('#pdocumento_'+index).val(item.numero);
						$('#pfecha_'+index).val(item.fecha);
						$('#pvence_'+index).val(item.vence);
						$('#pmonto_'+index).val(item.monto);
						$('#pabonos_'+index).val(item.abonos);
						$('#pppago_'+index).val(item.ppago);
						$('#pmora_'+index).val(item.mora);
						cindex = index;
					});
					
					$('#cuotas_pend').val(j);
					let pendiente = Number(smonto-sbonos);
					$('#deuda_pend').val(roundNumber(pendiente,2));
					$('#intereses_giros').val(roundNumber(smora,2));
					let comigiros = Number(montocobra*cindex);
					$('#comi_giros').val(roundNumber(comigiros,2));
					let saldo = Number(pendiente-smora-comigiros);
					$('#saldo_presta').val(roundNumber(saldo,2));
					$('#saldo_capital').val(roundNumber(saldo,2));
					
					datasmov.length = 0;
					datasmov.push(data); /*Usada en el calculo para reestruturacion*/
					
					totaliza_previa();
				}
			}
		});
	}
}
</script>

<style>
#maintabcontainer ul { font-size: 11px; }
.ui-tabs-nav { display: flex; list-style: none; padding: 0; margin: 0 0 10px 0; border-bottom: 1px solid #ccc; }
.ui-tabs-nav li { margin-right: 5px; background: #e0e0e0; padding: 5px 10px; border-radius: 4px 4px 0 0; }
.ui-tabs-nav li.ui-tabs-active { background: #EEFFFF; border: 1px solid #ccc; border-bottom: none; }
.ui-tabs-nav a { text-decoration: none; color: #333; font-weight: bold; }

/* NUEVA REGLA CRÍTICA: Controla el tamaño de los inputs generados por el sistema */
#maintabcontainer input {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    font-size: 8pt !important;
}
</style>
<?php } ?>

<fieldset style='border: 1px outset #FEB404; background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td>
			<table width='100%'>
				<tr>
					<td style='border: 0px outset #FEB404; width:80%; font-weight: bold; font-size: 14pt; text-align: center; background: #F1EDD5;' class="littletablerowth" colspan='3' rowspan='3'>Reestructuraci&oacute;n de cr&eacute;dito por Amortizaci&oacute;n a Capital</td>
					<td style='border: 0px outset #000000; width:10%;' class="littletablerowth"><?php echo $form->numero->label; ?></td>
					<td style='border: 0px outset #000000; width:10%;' class="littletablerow"><?php echo $form->numero->output;?></td>
				</tr>
				<tr>
					<td style='border: 0px outset #000000;' class="littletablerowth"><?php echo $form->fecha->label; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->fecha->output;?></td>
				</tr>
				<tr>
					<td style='border: 0px outset #000000;' class="littletablerowth"><?php echo $form->propuesta->label; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->propuesta->output;?></td>
				</tr>
				<tr>
					<td style='border: 0px outset #000000;' class="littletablerowth"><?php echo $form->cod_cli->label; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->cod_cli->output; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->cliente->output; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerowth"><?php echo $form->rifci->label; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->rifci->output; ?></td>
				</tr>
				<tr>
					<td style='border: 0px outset #000000;' class="littletablerowth"><?php echo $form->accion->label; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->accion->output;?></td>		
					<td style='border: 0px outset #000000; text-align: right;' class="littletablerowth" colspan='2'><?php echo $form->importe_amortiza->label; ?></td>
					<td style='border: 0px outset #000000;' class="littletablerow"><?php echo $form->importe_amortiza->output;?></td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</fieldset>
<br>
<fieldset style='border: 1px outset #FEB404; background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->cuotas_pend->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->tasa->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->cobranza->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->monto_cuotas->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->deuda_pend->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->intereses_giros->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->comi_giros->label; ?></td>
		<td style='border: 0px outset #000000; width:12.5%; text-align: center;' class="littletablerowth"><?php echo $form->saldo_presta->label; ?></td>
	</tr>
	<tr>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->cuotas_pend->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->tasa->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->cobranza->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->monto_cuotas->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->deuda_pend->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->intereses_giros->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->comi_giros->output; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->saldo_presta->output; ?></td>
	</tr>
	<tr>
		<td style='border: 0px outset #000000; text-align: right;' class="littletablerowth" colspan = '2'><?php echo $form->saldo_capital->label; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->saldo_capital->output; ?></td>
		<td style='border: 0px outset #000000; text-align: right;' class="littletablerowth"><?php echo $form->nro_cuotas_recal->label; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->nro_cuotas_recal->output; ?></td>
		<td style='border: 0px outset #000000; text-align: right;' class="littletablerowth"><?php echo $form->total_giros_calc->label; ?></td>
		<td style='border: 0px outset #000000; text-align: center;' class="littletablerow"><?php echo $form->total_giros_calc->output; ?></td>
		<td>&nbsp;</td>
	</tr>
</table>
</fieldset>
<br>
<fieldset style='border: 1px outset #FEB404; background: #FFFCE8;'>
<table width='100%'>
	<tr><td style='border: 0px outset #FEB404; width:80%; font-weight: bold; font-size: 10pt; text-align: center; background: #F1EDD5;' class="littletablerowth">REFINANCIAMIENTO DEL CR&Eacute;DITO POR PAGO ESPECIAL</td></tr>
	<tr><td colspan='6'>
		
        <div id="maintabcontainer">
			<ul>
				<li><a href="#tab1">Reestructuraci&oacute;n</a></li>
				<li><a href="#tab2">CxC Previa</a></li>
				<li><a href="#tab3">Cobro a Cliente</a></li>
			</ul>
		
			<div id="tab1" style="background:#FFFCE8; padding: 10px; display: grid; max-width: 100%; min-width: 0; overflow: hidden;">
				<div style="overflow-x: auto; width: 100%; border: 1px solid #CCCCCC;">
					
					<table id='reestruContenedor' style='width: 1350px; table-layout: fixed; border: 1px outset #000000; '>
						<thead>
							<tr id='__INPL1__'>
								<td class="littletablerowth" style='font-size:8pt; width: 20px; border: 1px outset #000000; white-space: nowrap;' align='center'>NRO</td>
								<td class="littletablerowth" style='font-size:8pt; width: 60px; border: 1px outset #000000; white-space: nowrap;' align='center'>GIRO</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>CAPITAL INICIAL</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>CUOTA</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>INTERESES</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>AMORTIZACION</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>CAPITAL FINAL</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>GIRO+COBRO</td>
								<td class="littletablerowth oculto" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>ABONO</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>INTERESES</td>
								<td class="littletablerowth" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>MORA</td>
								<td class="littletablerowth oculto" style='font-size:8pt; width: 90px; border: 1px outset #000000; white-space: nowrap;' align='center'>PAGO AB</td>
								
								<td class="littletablerowth oculto" style='font-size:8pt; width: 110px; border: 1px outset #000000; border-top: 4px solid #0056b3; background-color: #f0f4f8; white-space: nowrap; padding: 4px 2px;' align='center'>
									<div style="font-size: 6.5pt; color: #0056b3; font-weight: bold; margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.5px;">Distribuci&oacute;n Abono</div>
									A CAPITAL
								</td>
								<td class="littletablerowth oculto" style='font-size:8pt; width: 110px; border: 1px outset #000000; border-top: 4px solid #0056b3; background-color: #f0f4f8; white-space: nowrap; padding: 4px 2px;' align='center'>
									<div style="font-size: 6.5pt; color: #0056b3; font-weight: bold; margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.5px;">Distribuci&oacute;n Abono</div>
									NC CONTRA GI
								</td>
								<td class="littletablerowth oculto" style='font-size:8pt; width: 110px; border: 1px outset #000000; border-top: 4px solid #0056b3; background-color: #f0f4f8; white-space: nowrap; padding: 4px 2px;' align='center'>
									<div style="font-size: 6.5pt; color: #0056b3; font-weight: bold; margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.5px;">Distribuci&oacute;n Abono</div>
									DCTO PRONTO PAGO
								</td>
							</tr>
						</thead>
						
						<tbody>
							<?php for($i=0; $i<$form->max_rel_count['itfpcr']; $i++) {
								$it_nrocuota = "nrocuota_${i}";
								$it_nrogiro = "nrogiro_${i}";
								$it_capital_inicial = "capital_inicial_${i}";
								$it_cuota = "cuota_${i}";
								$it_interes = "interes_${i}";
								$it_amortiza = "amortiza_${i}";
								$it_capital_final = "capital_final_${i}";
								$it_giro_cobro = "giro_cobro_${i}";
								$it_abono = "abono_${i}";
								$it_a_interes = "a_interes_${i}";
								$it_intereses_mora = "intereses_mora_${i}";
								$it_a_capital_1 = "a_capital_1_${i}";
								$it_a_capital_2 = "a_capital_2_${i}";
								$it_nc_contra_gi_ab = "nc_contra_gi_ab_${i}";
								$it_dcto_pronto_pago = "dcto_pronto_pago_${i}";
							?>
							<tr id='tr_itfpcr_<?php echo $i; ?>'>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_nrocuota->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_nrogiro->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_capital_inicial->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cuota->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_interes->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_amortiza->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_capital_final->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_giro_cobro->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_abono->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_a_interes->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_intereses_mora->output; ?></td>	
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_a_capital_1->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_a_capital_2->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_nc_contra_gi_ab->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_dcto_pronto_pago->output; ?></td>
							</tr>
							<?php } ?>
						</tbody>
				
						<tfoot>
							<tr>
								<td class="littletablerowth" style='border: 1px outset #000000; text-align: right; padding: 6px; font-weight: bold;' colspan='2'>Totales:</td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot1->output; ?></td>	
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot2->output; ?></td>	
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot3->output; ?></td>	
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot4->output; ?></td>	
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot5->output; ?></td>	
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot6->output; ?></td>	
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->tot9->output; ?></td>
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot7->output; ?></td>	
								<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->tot8->output; ?></td>	
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->tot10->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->tot11->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->tot12->output; ?></td>
								<td class="littletablerow oculto" style='border: 1px outset #000000;' align='center'><?php echo $form->tot13->output; ?></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		
			<div id="tab2" style='background:#FFFCE8; padding: 10px;'>
				<table style='width:100%; border: 1px outset #000000;'>
					<tr id='__INPL2__'>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>Nro</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>N&uacute;MERO</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>FECHA</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>VENCE</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>MONTO</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>ABONOS</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>PPAGO</th>
							<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>MORA</th>
						</tr>
					</tr>
					
					<?php for($i=0; $i<$form->max_rel_count['fpcrp']; $i++) {
						$it_pnro		= "pnro_${i}";
						$it_pdocumento	= "pdocumento_${i}";
						$it_pfecha		= "pfecha_${i}";
						$it_pvence		= "pvence_${i}";
						$it_pmonto		= "pmonto_${i}";
						$it_pabonos		= "pabonos_${i}";
						$it_ppago		= "pppago_${i}";
						$it_pmora		= "pmora_${i}";
					?>
					<tr id='tr_fpcrp_<?php echo $i; ?>' style='width:80%;'>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pnro->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pdocumento->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pfecha->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pvence->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pmonto->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pabonos->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_ppago->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_pmora->output; ?></td>
					</tr>
					<?php } ?>
					<tr>
						<td class="littletablerowth" style='border: 1px outset #000000;text-align: right;' colspan = '4'>Totales:</td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ptot1->output; ?></td>	
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ptot2->output; ?></td>	
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ptot3->output; ?></td>	
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ptot4->output; ?></td>	
					</tr>
				</table>
			</div>
			
			<div id="tab3" style='background:#FFFCE8; padding: 10px;'>
				<table style='width:100%; border: 1px outset #000000;'>
					<tr id='__INPL3__'>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>NRO</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>DOCUMENTO</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>VENCE</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>SALDO</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>ABONAR</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>GASTO ADMON</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>DCTO INTERES</th>
						<th class="littletablerowth" style='font-size:8pt; width:10%; border: 1px outset #000000;' align='center'>PAGO NETO</th>
					</tr>
					<?php for($i=0; $i<$form->max_rel_count['fpcrc']; $i++) {
						$it_cnro		= "cnro_${i}";
						$it_cdocumento	= "cdocumento_${i}";
						$it_cvence		= "cvence_${i}";
						$it_csaldo		= "csaldo_${i}";
						$it_cabonar		= "cabonar_${i}";
						$it_cadmon		= "cadmon_${i}";
						$it_cdcto		= "cdcto_${i}";
						$it_cneto		= "cneto_${i}";
					?>
					<tr id='tr_fpcrc_<?php echo $i; ?>' style='width:80%;'>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cnro->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cdocumento->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cvence->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_csaldo->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cabonar->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cadmon->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cdcto->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->$it_cneto->output; ?></td>
					</tr>
					<?php } ?>
					<tr>
						<td class="littletablerowth" style='border: 1px outset #000000;text-align: right;' colspan = '3'>Totales:</td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ctot1->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ctot2->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ctot3->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ctot4->output; ?></td>
						<td class="littletablerow" style='border: 1px outset #000000;' align='center'><?php echo $form->ctot5->output; ?></td>
					</tr>
				</table>
			</div>
		</div>
        
	</td></tr>
</table>
</fieldset>
<?php echo $form_end; ?>
