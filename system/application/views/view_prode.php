<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

/**para tabla 3 */
$ccampos=$form->detail_fields['mantrepa'];
$campos='<tr id="tr_mant1_<#i#>">';
$campos.=' <td class="littletablerow">'.$ccampos['nombre']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['detalle']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['f_frecuencia']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['frecuencia']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['ctotald']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['ctotala']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['ctotalm']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['ctotals']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['ctotaldiar']['field'].'</td>';
$campos.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items1(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($campos);
/**fin  tabla 3  */

/**para tabla 4  */

$ccampos2=$form->detail_fields['cargafmano'];
$campos2='<tr id="tr_cargaf1_<#i#>">';
$campos2.=' <td class="littletablerow">'.$ccampos2['detallec']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['cmensualdo']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['csemanaldo']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['cdiariodo']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['chorad']['field'].'</td>';
$campos2.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items2(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos2=$form->js_escape($campos2);

$ccampos3 = $form->detail_fields['cargafmano'];
$campos3 = '<tr id="tr_cargaf2_<#i#>">';
$campos3 .= '<td class="littletablerow">' . $ccampos3['detallecf']['field'] . '</td>';
$campos3 .= '<td class="littletablerow">' . $ccampos3['cmensualdocf']['field'] . '</td>';
$campos3 .= '<td class="littletablerow">' . $ccampos3['csemanaldocf']['field'] . '</td>';
$campos3 .= '<td class="littletablerow">' . $ccampos3['cdiariodocf']['field'] . '</td>';
$campos3 .= '<td class="littletablerow">' . $ccampos3['choradcf']['field'] . '</td>';
$campos3 .= '<td class="littletablerow" align="center"><a href=\'#\' onclick="del_items3(<#i#>);return false;">' . img('images/delete.png') . '</a></td>';
$campos3 .= '</tr>';
$campos3 = $form->js_escape($campos3);

$ccampos4 = $form->detail_fields['empaque'];
$campos4 = '<tr id="tr_empaque1_<#i#>">';
$campos4 .= '<td class="littletablerow">' . $ccampos4['detalleemp']['field'] . '</td>';
$campos4 .= '<td class="littletablerow">' . $ccampos4['e1kgr']['field'] . '</td>';
$campos4 .= '<td class="littletablerow">' . $ccampos4['e500kgr']['field'] . '</td>';
$campos4 .= '<td class="littletablerow">' . $ccampos4['e250kgr']['field'] . '</td>';
$campos4 .= '<td class="littletablerow">' . $ccampos4['e200kgr']['field'] . '</td>';
$campos4 .= '<td class="littletablerow" align="center"><a href=\'#\' onclick="del_items4(<#i#>);return false;">' . img('images/delete.png') . '</a></td>';
$campos4 .= '</tr>';
$campos4 = $form->js_escape($campos4);

$ccampos5 = $form->detail_fields['resumpremisa'];
$campos5 = '<tr id="tr_resumpremisa1_<#i#>">';
$campos5 .= '<td class="littletablerow">' . $ccampos5['materialc']['field'] . '</td>';
$campos5 .= '<td class="littletablerow">' . $ccampos5['recetax1']['field'] . '</td>';
$campos5 .= '<td class="littletablerow">' . $ccampos5['cantidad']['field'] . '</td>';
$campos5 .= '<td class="littletablerow">' . $ccampos5['cadauno']['field'] . '</td>';
$campos5 .= '<td class="littletablerow">' . $ccampos5['cantidadtota']['field'] . '</td>';
$campos5 .= '<td class="littletablerow" align="center"><a href=\'#\' onclick="del_items5(<#i#>);return false;">' . img('images/delete.png') . '</a></td>';
$campos5 .= '</tr>';
$campos5 = $form->js_escape($campos5);

$ccampos6 = $form->detail_fields['resumpremisa'];
$campos6 = '<tr id="tr_resumpremisa2_<#i#>">';
$campos6 .= '<td class="littletablerow">' . $ccampos6['detallept']['field'] . '</td>';
$campos6 .= '<td class="littletablerow">' . $ccampos6['bultost']['field'] . '</td>';
$campos6 .= '<td class="littletablerow">' . $ccampos6['kgrter']['field'] . '</td>';
$campos6 .= '<td class="littletablerow">' . $ccampos6['costotterm']['field'] . '</td>';
$campos6 .= '<td class="littletablerow" align="center"><a href=\'#\' onclick="del_items6(<#i#>);return false;">' . img('images/delete.png') . '</a></td>';
$campos6 .= '</tr>';
$campos6 = $form->js_escape($campos6);

$ccampos7=$form->detail_fields['actinv'];
$campos7='<tr id="tr_actinv1_<#i#>">';
$campos7.=' <td class="littletablerow">'.$ccampos7['detallemaq']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['fecha_c']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['cant']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['v_util']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['v_residual']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['costoud']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['v_actual']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['depreciacionM']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['depreciacionS']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['depreciacionD']['field'].'</td>';
$campos7.=' <td class="littletablerow">'.$ccampos7['depreciacionH']['field'].'</td>';
$campos7.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items7(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos7=$form->js_escape($campos7);

$ccampos8=$form->detail_fields['actinv'];
$campos8='<tr id="tr_actinv2_<#i#>">';
$campos8.=' <td class="littletablerow">'.$ccampos8['detallemob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['fecha_cmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['cantmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['v_utilmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['v_residualmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['costoudmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['v_actualmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['depreciacionMmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['depreciacionSmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['depreciacionDmob']['field'].'</td>';
$campos8.=' <td class="littletablerow">'.$ccampos8['depreciacionHmob']['field'].'</td>';
$campos8.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items8(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos8=$form->js_escape($campos8);

$ccampos9=$form->detail_fields['actinv'];
$campos9='<tr id="tr_actinv3_<#i#>">';
$campos9.=' <td class="littletablerow">'.$ccampos9['detalleequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['fecha_cequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['cantequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['v_utilequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['v_residualequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['costoudequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['v_actualequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['depreciacionMequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['depreciacionSequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['depreciacionDequi']['field'].'</td>';
$campos9.=' <td class="littletablerow">'.$ccampos9['depreciacionHequi']['field'].'</td>';
$campos9.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items9(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos9=$form->js_escape($campos9);

$ccampos10=$form->detail_fields['actinv'];
$campos10='<tr id="tr_actinv4_<#i#>">';
$campos10.=' <td class="littletablerow">'.$ccampos10['detallegast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['fecha_cgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['cantgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['v_utilgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['v_residualgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['costoudgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['v_actualgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['depreciacionMgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['depreciacionSgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['depreciacionDgast']['field'].'</td>';
$campos10.=' <td class="littletablerow">'.$ccampos10['depreciacionHgast']['field'].'</td>';
$campos10.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items10(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos10=$form->js_escape($campos10);
/**fin tabla 4  */
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
	$(document).ready(function() {
		$( "#maintabcontainer" ).tabs();
	});
	$(function(){
		$(".inputnum").numeric(".");
		totalizarempa();
		totalizarmaqui();
		totalizarcargafmano();
		totalizarcargaf();
		totalizarinvact();
		totalizarprodt();
		totalizapproduc();
		// totalcf();
		premisas(0);
		totalizarPremisas();
		totalizarMO();

	});
	/**para tabla 3  */
	var maquinas_cont =<?php echo $form->max_rel_count['mantrepa']; ?>;
	var maquina_cont = 0;

	function add_items1(){
		if($('#tr_mant1_0').length && maquina_cont === 0){
			maquina_cont += 1;
		}

		var htm = <?php echo $campos; ?>;
		var can = maquina_cont.toString();
		var con = (maquina_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL1__").after(htm);

		maquina_cont += 1;
	}
	function del_items1(id) {
		id = id.toString();
		$('#tr_mant1_' + id).remove();
	}

	function cambiarFrecuencia(id) {
		importetotalmaqui(id);
	}
	function importetotalmaqui(id) {
		var costototalAnual   = 0;
		var costototalMensual = 0;
		var costototalSemanal = 0;
		var costototalDias    = 0;

		var ind = id.toString();
		var frecuenciaF = $("#f_frecuencia_" + ind).val().toLowerCase(); // Año, Mes, etc.
		var frecuencia  = Number($("#frecuencia_" + ind).val());//frecuencia mantenimiento
		var ctotald     = Number($("#ctotald_" + ind).val());//costo total

		ctotal = isNaN(ctotald) ? 0 : parseFloat(ctotald.toFixed(2)); //costo total

		if(frecuenciaF === "año"){
			costototalAnual = ctotal / frecuencia;
		}else if(frecuenciaF === "mes") {
			costototalAnual = (ctotal * 12) / frecuencia;
		}else{
			costototalAnual = 0; // Valor por defecto si no coincide con "año" o "mes"
		}

		costototalMensual = costototalAnual / 12;
		costototalSemanal = costototalAnual / 52;
		costototalDias    = costototalMensual / 20;

		// Asegurar dos decimales
		costototalAnual = isNaN(costototalAnual) ? 0 : parseFloat(costototalAnual.toFixed(2));
		costototalMensual = parseFloat(costototalMensual.toFixed(2));
		costototalSemanal = parseFloat(costototalSemanal.toFixed(2));
		costototalDias = parseFloat(costototalDias.toFixed(2));

		$("#ctotala_" + ind).val(costototalAnual);
		$("#ctotalm_" + ind).val(costototalMensual);
		$("#ctotals_" + ind).val(costototalSemanal);
		$("#ctotaldiar_" + ind).val(costototalDias);

		totalizarmaqui();
	}

	function totalizarmaqui(){
		var sumaTotaltotalcd = 0;
		var sumaTotaltotalca = 0;
		var sumaTotaltotalcm = 0;
		var sumaTotaltotalcs = 0;
		var sumaTotaltotalcdiar = 0;

		$("input[id^='ctotald_']").each(function(){
			var valor = Number($(this).val());  
			if(!isNaN(valor)){
				sumaTotaltotalcd += valor; 
			}
		});

		$("input[id^='ctotala_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)){
				sumaTotaltotalca += valor;
			}
		});

		$("input[id^='ctotalm_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotaltotalcm += valor;
			}
		});

		$("input[id^='ctotals_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotaltotalcs += valor;
			}
		});

		$("input[id^='ctotaldiar_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotaltotalcdiar += valor;
			}
		});

		// Mostrar el resultado total en el elemento
		$("#totalcd").text(nformat(sumaTotaltotalcd, 2));
		$("#totalca").text(nformat(sumaTotaltotalca, 2));
		$("#totalcm").text(nformat(sumaTotaltotalcm, 2));
		$("#totalcs").text(nformat(sumaTotaltotalcs, 2));
		$("#totalcdiar").text(nformat(sumaTotaltotalcdiar, 2));
	}

	/**fin  tabla 3  */
	/**para tabla 4  */
	var manobs_cont =<?php echo $form->max_rel_count['cargafmano']; ?>;
	var manob_cont = 0;

	function add_items2(){
		if ($('#tr_cargaf1_0').length && manob_cont === 0) {
			manob_cont += 1;
		}

		var htm = <?php echo $campos2; ?>;
		var can = manob_cont.toString();
		var con = (manob_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL2__").after(htm);

		manob_cont += 1; // Incrementamos el contador para la siguiente fila
	}

	function del_items2(id){
		id = id.toString();
		$('#tr_cargaf1_'+id).remove();
	}

	//parte 2

	var cargafs_cont = <?php echo $form->max_rel_count['cargafmano']; ?>;
	var cargaf_cont = 0;
	function add_items3() {
		if ($('#tr_cargaf2_0').length && cargaf_cont === 0) {
			cargaf_cont += 1;
		}

		var htm = <?php echo $campos3; ?>;
		var can = cargaf_cont.toString();
		var con = (cargaf_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL3__").after(htm);

		cargaf_cont += 1;
	}
	function del_items3(id){
		id = id.toString();
		$('#tr_cargaf2_' + id).remove();
	}
	function importetotalcargafmano(id){
		var ind = id.toString();
		//mano de obra
		var cmensualdo    = Number($("#cmensualdo_" + ind).val());
		var csemanaldo    = Number($("#csemanaldo_" + ind).val());
		var cdiariodo     = Number($("#cdiariodo_" + ind).val());
		var chorad        = Number($("#chorad_" + ind).val());

		// Realizar cálculos
		var mes          = isNaN(cmensualdo) ? 0 : cmensualdo;
		var totalse      = (mes * 12) / 52;
		var semana       = totalse.toFixed(2);
		var totaldiari   = (totalse / 5).toFixed(2);
		var dia          = totaldiari;
		var totalhd      = (totaldiari / 8).toFixed(2);
		var hora         = totalhd;

		// Registrar valores calculados
		$("#csemanaldo_" + ind).val(semana);
		$("#cdiariodo_" + ind).val(dia);
		$("#chorad_" + ind).val(hora);

		totalcme    = isNaN(cmensualdo) ? 0 : parseFloat(cmensualdo.toFixed(2));
		totalcse    = isNaN(csemanaldo) ? 0 : parseFloat(csemanaldo.toFixed(2));
		totalcdiari = isNaN(cdiariodo)  ? 0 : parseFloat(cdiariodo.toFixed(2));
		totalchd    = isNaN(chorad)     ? 0 : parseFloat(chorad.toFixed(2));

		// Mostrar el valor totalizado en mano de obra
		$("#totalcme" + ind).val(totalcme);
		$("#totalcse" + ind).val(totalcse);
		$("#totalcdiari" + ind).val(totalcdiari);
		$("#totalchd" + ind).val(totalchd);

		totalizarcargafmano();
	}
	function totalizarcargafmano() {

		//mano de obra
		var sumaTotaltotalcme = 0;
		var sumaTotaltotalcse = 0;
		var sumaTotaltotalcdiari = 0;
		var sumaTotaltotalchd = 0;

		$("input[id^='cmensualdo_']").each(function(){
			var valor = Number($(this).val());  
			if (!isNaN(valor)) {
				sumaTotaltotalcme += valor;  
			}
		});

		$("input[id^='csemanaldo_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotalcse += valor;
			}
		});

		$("input[id^='cdiariodo_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotalcdiari += valor;
			}
		});

		$("input[id^='chorad_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotalchd += valor;
			}
		});

		// Mostrar el resultado total en el elemento
		$("#totalcme").text(nformat(sumaTotaltotalcme, 2)); 
		$("#totalcse").text(nformat(sumaTotaltotalcse, 2));
		$("#totalcdiari").text(nformat(sumaTotaltotalcdiari, 2));
		$("#totalchd").text(nformat(sumaTotaltotalchd, 2));

	}
	function importetotalcargaf(id){
		var ind = id.toString();

		// Carga fabril
		var cmensualdocf = Number($("#cmensualdocf_" + ind).val());
		var csemanaldocf = Number($("#csemanaldocf_" + ind).val());
		var cdiariodocf  = Number($("#cdiariodocf_" + ind).val());
		var choradcf     = Number($("#choradcf_" + ind).val());
		var detallecf    = $("#detallecf_" + ind).val().toLowerCase();
		totalizarinvact();

		if(detallecf === 'depreciacion'){
			nuevoCmensualdocf = parseFloat($("#totaldm").text().replace(',', '.'));
			if($("#cmensualdocf_" + ind).data('autoSet') !== true){
				cmensualdocf = nuevoCmensualdocf;
				$("#cmensualdocf_" + ind).val(cmensualdocf.toFixed(2));
				$("#cmensualdocf_" + ind).data('autoSet', true); // Marcar como auto asignado
			}
		}else if(detallecf === 'reparacion y mantenimiento'){
			nuevoCmensualdocf = parseFloat($("#totalcm").text().trim().replace(',', '.'));
			if ($("#cmensualdocf_" + ind).data('autoSet') !== true) {
				cmensualdocf = nuevoCmensualdocf;
				//console.log(cmensualdocf);
				$("#cmensualdocf_" + ind).val(cmensualdocf.toFixed(2)); // Forzar el formato de dos decimales
				$("#cmensualdocf_" + ind).data('autoSet', true); // Marcar como auto asignado
			}
		}

		// Realizar cálculos
		var mes          =  isNaN(cmensualdocf) ? 0 : cmensualdocf;
		var totalsecf    = (mes * 12) / 52;
		var semana       = totalsecf.toFixed(2);
		var totaldiaricf = (totalsecf / 5).toFixed(2);
		var dia          = totaldiaricf;
		var totalhdcf    = (totaldiaricf / 8).toFixed(2);
		var hora         = totalhdcf;

		// Registrar valores calculados
		$("#csemanaldocf_" + ind).val(semana);
		$("#cdiariodocf_" + ind).val(dia);
		$("#choradcf_" + ind).val(hora);

		var totalcmecf   = isNaN(cmensualdocf) ? 0 : parseFloat(cmensualdocf.toFixed(2));
		var totalcsecf   = isNaN(csemanaldocf) ? 0 : parseFloat(csemanaldocf.toFixed(2));
		var totalcdiaricf= isNaN(cdiariodocf)  ? 0 : parseFloat(cdiariodocf.toFixed(2));
		var totalchdcf   = isNaN(choradcf)     ? 0 : parseFloat(choradcf.toFixed(2));

		// Mostrar el valor totalizado en carga fabril
		$("#totalcmecf" + ind).val(totalcmecf);
		$("#totalcsecf" + ind).val(totalcsecf);
		$("#totalcdiaricf" + ind).val(totalcdiaricf);
		$("#totalchdcf" + ind).val(totalchdcf);

		totalizarcargaf();
	}

	function totalizarcargaf(){
		//carga fabril
		var sumaTotaltotalcmecf = 0;
		var sumaTotaltotalcsecf = 0;
		var sumaTotaltotalcdiaricf = 0;
		var sumaTotaltotalchdcf = 0;

		$("input[id^='cmensualdocf_']").each(function(){
			var valor = Number($(this).val());  
			if (!isNaN(valor)){
				sumaTotaltotalcmecf += valor; 
			}
		});

		$("input[id^='csemanaldocf_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)){
				sumaTotaltotalcsecf += valor;
			}
		});

		$("input[id^='cdiariodocf_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)){
				sumaTotaltotalcdiaricf += valor;
			}
		});

		$("input[id^='choradcf_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotalchdcf += valor;
			}
		});

		// Mostrar el resultado total en el elemento
		$("#totalcmecf").text(nformat(sumaTotaltotalcmecf, 2));  
		$("#totalcsecf").text(nformat(sumaTotaltotalcsecf, 2));
		$("#totalcdiaricf").text(nformat(sumaTotaltotalcdiaricf, 2));
		$("#totalchdcf").text(nformat(sumaTotaltotalchdcf, 2));

	}

	//opcion 2 funciona pero hay que evaluar
	/**fin tabla 4  */

	/**para tabla 5 EMPAQUES */
	var empaques_cont_adicional = <?php echo $form->max_rel_count['empaque']; ?>;
	var removed = false;
	var empaque_cont_adicional = 1; // Inicia en 1 ya que quieres que la primera fila sea la 1, no la 0

	function add_items4(){
		if($('#tr_empaque1_0').length){
			var htm = <?php echo $campos4; ?>;
			var can = empaque_cont_adicional.toString();
			var con = (empaque_cont_adicional + 1).toString();
			htm = htm.replace(/<#i#>/g, can);
			htm = htm.replace(/<#o#>/g, con);
			$("#__PNPL4__").after(htm);
			empaque_cont_adicional += 1; 
		}else{
			var htm = <?php echo $campos4; ?>;
			var can = '0'; // La primera fila tiene que ser la fila 0
			var con = '1'; // La siguiente fila será la 1
			htm = htm.replace(/<#i#>/g, can);
			htm = htm.replace(/<#o#>/g, con);
			$("#__PNPL4__").after(htm);
			empaque_cont_adicional = 1; 
		}
	}

	function del_items4(id){
		id = id.toString();
		$('#tr_empaque1_' + id).remove();
	}

	function importetotalempa(id){
		var ind = id.toString();
		var detalleemp = $("#detalleemp_" + ind).val().toUpperCase();
		var cana1kgr   = Number($("#e1kgr_" + ind).val());
		var cana500kgr = Number($("#e500kgr_" + ind).val());
		var cana250kgr = Number($("#e250kgr_" + ind).val());
		var cana200kgr = Number($("#e200kgr_" + ind).val());

		if(detalleemp === "BULTOPL"){
			var bcana1kgr   = cana1kgr / 100;
			var bcana500kgr = cana500kgr / 100;
			var bcana250kgr = cana250kgr / 100;
			var bcana200kgr = cana200kgr / 100;

			bcana1kgr   = isNaN(bcana1kgr)   ? 0 :  parseFloat(bcana1kgr.toFixed(2));
			bcana500kgr = isNaN(bcana500kgr) ? 0 : parseFloat(bcana500kgr.toFixed(2));
			bcana250kgr = isNaN(bcana250kgr) ? 0 : parseFloat(bcana250kgr.toFixed(2));
			bcana200kgr = isNaN(bcana200kgr) ? 0 : parseFloat(bcana200kgr.toFixed(2));

			$("#btotal1kg" + ind).val(bcana1kgr);
			$("#btotal500kg" + ind).val(bcana500kgr);
			$("#btotal250kg" + ind).val(bcana250kgr);
			$("#btotal200kg" + ind).val(bcana200kgr);

			$("#total1kg" + ind).val(0);
			$("#total500kg" + ind).val(0);
			$("#total250kg" + ind).val(0);
			$("#total200kg" + ind).val(0);
		}else{
			var tcana1kgr   = isNaN(cana1kgr) ? 0   :parseFloat(cana1kgr.toFixed(2));
			var tcana500kgr = isNaN(cana500kgr) ? 0 :parseFloat(cana500kgr.toFixed(2));
			var tcana250kgr = isNaN(cana250kgr) ? 0 :parseFloat(cana250kgr.toFixed(2));
			var tcana200kgr = isNaN(cana200kgr) ? 0 :parseFloat(cana200kgr.toFixed(2));

			$("#total1kg" + ind).val(tcana1kgr);
			$("#total500kg" + ind).val(tcana500kgr);
			$("#total250kg" + ind).val(tcana250kgr);
			$("#total200kg" + ind).val(tcana200kgr);

			$("#btotal1kg" + ind).val(0);
			$("#btotal500kg" + ind).val(0);
			$("#btotal250kg" + ind).val(0);
			$("#btotal200kg" + ind).val(0);
		}

		totalizarempa();

	}

	function totalizarempa(){
		var sumaTotal1kg    = 0;
		var sumaTotal500kgr = 0;
		var sumaTotal250kgr = 0;
		var sumaTotal200kgr = 0;

		var sumaBulto1kg    = 0;
		var sumaBulto500kgr = 0;
		var sumaBulto250kgr = 0;
		var sumaBulto200kgr = 0;

		$("input[id^='e1kgr_']").each(function(){
			var id = $(this).attr('id').split('_')[1]; 
			var detalleemp = $("#detalleemp_" + id).val().toUpperCase(); 

			var valor1kg = Number($(this).val());
			var valor500kg = Number($("#e500kgr_" + id).val());
			var valor250kg = Number($("#e250kgr_" + id).val());
			var valor200kg = Number($("#e200kgr_" + id).val());

			if(detalleemp === "BULTOPL"){
				if(!isNaN(valor1kg)){
					sumaBulto1kg += valor1kg / 100;
				}
				if(!isNaN(valor500kg)){
					sumaBulto500kgr += valor500kg / 100;
				}
				if(!isNaN(valor250kg)){
					sumaBulto250kgr += valor250kg / 100;
				}
				if(!isNaN(valor200kg)){
					sumaBulto200kgr += valor200kg / 100;
				}
			}else{
				if(!isNaN(valor1kg)){
					sumaTotal1kg += valor1kg;
				}
				if(!isNaN(valor500kg)){
					sumaTotal500kgr += valor500kg;
				}
				if(!isNaN(valor250kg)){
					sumaTotal250kgr += valor250kg;
				}
				if(!isNaN(valor200kg)){
					sumaTotal200kgr += valor200kg;
				}
			}
		});

		// Mostrar el resultado total en los elementos correspondientes
		$("#total1kg").text(nformat(sumaTotal1kg, 2));
		$("#total500kg").text(nformat(sumaTotal500kgr, 2));
		$("#total250kg").text(nformat(sumaTotal250kgr, 2));
		$("#total200kg").text(nformat(sumaTotal200kgr, 2));

		// Mostrar el resultado total de bultos en los elementos correspondientes
		$("#btotal1kg").text(nformat(sumaBulto1kg, 2));  // Total de bultos
		$("#btotal500kg").text(nformat(sumaBulto500kgr, 2));
		$("#btotal250kg").text(nformat(sumaBulto250kgr, 2));
		$("#btotal200kg").text(nformat(sumaBulto200kgr, 2));

		console.log('Total actualizado:', sumaTotal1kg, sumaBulto1kg);
	}
	/**fin para tabla 5 EMPAQUES */

	/**para tabla 6  */

	var pproducions_cont = <?php echo $form->max_rel_count['resumpremisa']; ?>;
	var pproducion_cont = 0;

	function add_items5(){
		if ($('#tr_resumpremisa1_0').length && pproducion_cont === 0){
			pproducion_cont += 1;
		}

		var htm = <?php echo $campos5; ?>;
		var can = pproducion_cont.toString();
		var con = (pproducion_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL5__").after(htm);

		pproducion_cont += 1;
	}
	function del_items5(id){
		id = id.toString();
		$('#tr_resumpremisa1_' + id).remove();
	}

	//proceso produccioN
	function importetotalpp(ind) {
		// var totals = importetotalcf();

		var prodesema = Number($("#prodesema_0").val());
		var merma     = Number($("#merma_0").val());
		var kgxbulto  = Number($("#kgxbulto_0").val());
		var pertigrano= Number($("#pertigrano_0").val());
		var molido500 = Number($("#molido500_0").val());
		var molido250 = Number($("#molido250_0").val());
		var molido200 = Number($("#molido200_0").val());

		var total1kg   = parseFloat($("#total1kg").text().replace(',', '.'));
		var total500kg = parseFloat($("#total500kg").text().replace(',', '.'));
		var total250kg = parseFloat($("#total250kg").text().replace(',', '.'));
		var total200kg = parseFloat($("#total200kg").text().replace(',', '.'));

		var btotal1kg   = parseFloat($("#btotal1kg").text().replace(',', '.'));
		var btotal500kg = parseFloat($("#btotal500kg").text().replace(',', '.'));
		var btotal250kg = parseFloat($("#btotal250kg").text().replace(',', '.'));
		var btotal200kg = parseFloat($("#btotal200kg").text().replace(',', '.'));

		btotal1kg      =  isNaN(btotal1kg) ? 0 : btotal1kg;
		btotal500kg    = isNaN(btotal500kg) ? 0 : btotal500kg;
		btotal250kg    = isNaN(btotal250kg) ? 0 : btotal250kg;
		btotal200kg    = isNaN(btotal200kg) ? 0 : btotal200kg;
		var totalbulto = btotal1kg + btotal500kg + btotal250kg + btotal200kg;

		var materialc    = $("#materialc_" + ind).val().toUpperCase();
		var recetax1     = Number($("#recetax1_" + ind).val());
		var kgrter       = Number($("#kgrter_" + ind).val());
		var cantidad     = Number($("#cantidad_" + ind).val());
		var cadauno      = Number($("#cadauno_" + ind).val());
		var cantidadtota = Number($("#cantidadtota_" + ind).val());

		// Obtener el valor de bultost_CM1K usando localStorage
		var bultost_CM1K = Number(localStorage.getItem("bultost_CM1K"));
		var kilogramos = Number(localStorage.getItem("kgrter_CM500"));
		var kilogramos250 = Number(localStorage.getItem("kgrter_CM250"));
		var cafeverde = 0;
		var receta = 0;
		var totalcant =0;

        // Recalcular cantidad y receta para el material seleccionado
		if(materialc === "CAFEVE"){
			cafeverde = prodesema / (1 - (merma / 100));
			$("#cantidad_" + ind).val(cafeverde.toFixed(2));
			receta = cafeverde / prodesema;
			$("#recetax1_" + ind).val(receta.toFixed(2));
			cantotal = cadauno * cafeverde;
			totalcant +=cantotal;
			$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
		}else if (materialc === "EMP1KG"){
			var cant1kg = bultost_CM1K * kgxbulto;
			$("#cantidad_" + ind).val(cant1kg.toFixed(2));
			var receta = (cant1kg === 0) ? 0 : cant1kg / cant1kg;
			$("#recetax1_" + ind).val(receta.toFixed(2));

			if ($("#cadauno_" + ind).data('autoSet') === undefined){
				$("#cadauno_" + ind).data('autoSet', false);
			}

			if($("#cadauno_" + ind).data('autoSet') === false){
				$("#cadauno_" + ind).val(total1kg.toFixed(2));
				$("#cadauno_" + ind).data('autoSet', true);
				var cantotal = total1kg * cant1kg;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}else{
				var cantotal = cadauno * cant1kg;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}
			totalcant +=cantotal;

		}else if(materialc === "EMP500G"){
			var cant500kgr = kilogramos * 2;
			$("#cantidad_" + ind).val(cant500kgr.toFixed(2));
			var receta = (cant500kgr === 0) ? 0 : cant500kgr / cant500kgr;
			$("#recetax1_" + ind).val(receta.toFixed(2));

			if($("#cadauno_" + ind).data('autoSet') === undefined){
				$("#cadauno_" + ind).data('autoSet', false);
			}

			if($("#cadauno_" + ind).data('autoSet') === false){
				$("#cadauno_" + ind).val(total500kg.toFixed(2));
				$("#cadauno_" + ind).data('autoSet', true);
				var cantotal = total500kg * cant500kgr;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}else{
				var cantotal = cadauno * cant500kgr;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}
			totalcant +=cantotal;

		}else if (materialc === "EMP250G"){
			var cant250kgr = kilogramos250 * 4;
			$("#cantidad_" + ind).val(cant250kgr.toFixed(2));
			var receta = (cant250kgr === 0) ? 0 : cant250kgr / cant250kgr;
			$("#recetax1_" + ind).val(receta.toFixed(2));

			if($("#cadauno_" + ind).data('autoSet') === undefined){
				$("#cadauno_" + ind).data('autoSet', false);
			}

			if($("#cadauno_" + ind).data('autoSet') === false){
				$("#cadauno_" + ind).val(total250kg.toFixed(2));
				$("#cadauno_" + ind).data('autoSet', true);
				var cantotal = total250kg * cant250kgr;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}else{
				var cantotal = cadauno * cant250kgr;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}
			totalcant +=cantotal;

		}else if (materialc === "BULTOPL"){
			var bulto = prodesema/kgxbulto;
			$("#cantidad_" + ind).val(bulto.toFixed(2));
			var receta = (bulto === 0) ? 0 : bulto / bulto;
			$("#recetax1_" + ind).val(receta.toFixed(2));

			if($("#cadauno_" + ind).data('autoSet') === undefined){
				$("#cadauno_" + ind).data('autoSet', false);
			}

			if($("#cadauno_" + ind).data('autoSet') === false){
				$("#cadauno_" + ind).val(totalbulto.toFixed(2));
				$("#cadauno_" + ind).data('autoSet', true);
				var cantotal = totalbulto * bulto;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}else{
				var cantotal = cadauno * bulto;
				$("#cantidadtota_" + ind).val(cantotal.toFixed(2));
			}
			totalcant +=cantotal;
		}
		$('#totalmpi_' + ind).val(totalcant.toFixed(2));
		console.log("prodesema:", prodesema);
		console.log("merma:", merma);
		console.log("kgxbulto:", kgxbulto);
		console.log("pertigrano:", pertigrano);
		console.log("molido500:", molido500);
		console.log("molido250:", molido250);
		console.log("molido200:", molido200);
		console.log("materialc:", materialc);
		console.log("recetax1:", recetax1);
		console.log("cantidad:", cantidad);
		console.log("cadauno:", cadauno);
		console.log("cantidadtota:", cantidadtota);

		console.log("total1kg:", total1kg);
		console.log("total500kg:", total500kg);
		console.log("total250kg:", total250kg);
		console.log("total200kg:", total200kg);
		console.log("tbultos:", totalbulto);

		console.log("btotal1kg:", btotal1kg);
		console.log("btotal500kg:", btotal500kg);
		console.log("btotal250kg:", btotal250kg);
		console.log("btotal200kg:", btotal200kg);

		console.log("bultost_CM1K:", bultost_CM1K);
		console.log("kilogramos_CM500:", kilogramos);
		console.log("kilogramos_CM250:", kilogramos250);
		totalizapproduc();
	}

	function totalizapproduc(){
		var sumaTotalMP = 0;
		//Costo total de produccion
		$("input[id^='cantidadtota_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotalMP += valor;
			}
		});

		$("#totalmpi").text(nformat(sumaTotalMP, 2));
	}
	//para poder llamar a los decimales que correspon
	function toFloat(numStr){
		return parseFloat(numStr.replace(/\./g, '').replace(',', '.'));
	}

	function importetotalcf(ind) {
		var canthr    = Number($("#canthr_" + ind).val());
		var costohcf  = parseFloat($("#totalchdcf").text().replace(',', '.')); // Carga fabril
		var totalmpi  = toFloat($("#totalmpi").text()); // Total materia prima (MP)
		var canthrsem = parseFloat($("#totageneral_8").text().replace(',', '.')); // Cantidad hora semanal MO
		
		console.log(canthrsem, 'valor original de totageneral_8');
		
		if(isNaN(canthrsem) || canthrsem === 0){
			canthrsem = parseFloat($("#totageneral_7").text().replace(',', '.'));
			console.log(canthrsem, 'nuevo valor desde totageneral_7');
		}

		// Validar valores para evitar NaN
		canthr    = isNaN(canthr)   ? 0 : canthr;
		canthrsem = isNaN(canthrsem)? 0 : canthrsem;
		costohcf  = isNaN(costohcf) ? 0 : costohcf;
		totalmpi  = isNaN(totalmpi) ? 0 : totalmpi;

		$('#canthrsem_' + ind).val(canthrsem.toFixed(2));

		var totalhoras = canthr * canthrsem;
		$('#canttmo_' + ind).val(totalhoras.toFixed(2));

		$('#canthrcf_' + ind).val(canthr.toFixed(2));
		$('#canthfinalcf_' + ind).val(costohcf.toFixed(2));

		var totalcif = canthr * costohcf;
		$('#totalcf_' + ind).val(totalcif.toFixed(2));

		// Calcular porcentaje de costo fabril
		if(canthrsem !== 0 && !isNaN(canthrsem)){
			var porc = (costohcf / canthrsem) * 100;
			$('#porcentcf_' + ind).val(porc.toFixed(2));
			console.log('Porcentaje calculado:', porc);
		}
		console.log("totalmpi:", totalmpi);
		console.log("Cantidad H:", canthr);
		console.log("Cantidad HS:", canthrsem);
		console.log("Total CIF:", totalcif);
		console.log("Total Horas:", totalhoras);

		// costo total de producción
		var totalSum = totalhoras + totalcif + totalmpi;
		$('#costotp_' + ind).val(totalSum.toFixed(2));

		// Cálculo de costo por kg
		var costotp = parseFloat($("#costotp_"+ ind).val());
		console.log('Costo por producción:', costotp);

		var prodesema = Number($("#prodesema_0").val()); // Cantidad procesada
		console.log('Cantidad procesada:', prodesema);

		if(prodesema > 0){
			var costofinal = costotp / prodesema;
			// $('#costoxkgr').text(costofinal.toFixed(2));
			$('#costoxkgr_' + ind).val(costofinal.toFixed(2));
			console.log('Costo por kg:', costofinal);
		}
	}

	//para los porcentajes de venta ymargen
	function mmargen(ind){
		console.log("Entrando en mmargen()");

		var pv       = parseFloat($("#preciovent_" + ind).val()) || 0;
		var margen   = parseFloat($("#margen_" + ind).val()) || 0;
		var costoxkgr= parseFloat($("#costoxkgr_0").val()) || 0;

		console.log("Precio de venta (PV):", pv);
		console.log("Margen:", margen);
		console.log("Costo por kg:", costoxkgr);

		if(pv > 0){
			//  margen basado en precio de venta
			var margent = ((pv - costoxkgr) / pv) * 100;
			$("#margen_" + ind).val(margent.toFixed(2));
			console.log("Margen calculado:", margent.toFixed(2));
		}else if(margen > 0){
			//  precio de venta basado en margen
			var precioVenta = costoxkgr / (1 - margen / 100);
			$("#preciovent_" + ind).val(precioVenta.toFixed(2));
			console.log("Precio de venta recalculado:", precioVenta.toFixed(2));
		}
	}

    function premisas(ind) {
        // console.log('entro premisas()');

		var diaslm        = Number($("#diaslm_" + ind).val());
		var horasl        = Number($("#horasl_" + ind).val());
		var cestat        = Number($("#cestat_" + ind).val());
		var sueldmm       = Number($("#sueldmm_" + ind).val());
		var bonot         = Number($("#bonot_" + ind).val());
		var vacaano       = Number($("#vacaano_" + ind).val());
		var utilidaano    = Number($("#utilidaano_" + ind).val());
		var antiguedadano = Number($("#antiguedadano_" + ind).val());
		var vacames       = Number($("#vacames_" + ind).val());
		var utilidames    = Number($("#utilidames_" + ind).val());
		var antiguedadmes = Number($("#antiguedadmes_" + ind).val());
		var sso           = Number($("#sso_" + ind).val());
		var parof         = Number($("#parof_" + ind).val());
		var faov          = Number($("#faov_" + ind).val());
		var inces         = Number($("#inces_" + ind).val());

        console.log("Dias laborables mes:", diaslm);
        console.log("Horas laborables día:", horasl);
        console.log("Cesta Ticket Mensual:", cestat);
        console.log("Sueldo Mínimo Mensual:", sueldmm);
        console.log("Bono de transporte:", bonot);
        console.log("Vacaciones Año:", vacaano);
        console.log("Utilidades Año:", utilidaano);
        console.log("Antiguedad Año:", antiguedadano);
        console.log("Vacaciones Mes:", vacames);
        console.log("Utilidades Mes:", utilidames);
        console.log("Antiguedad Mes:", antiguedadmes);
        console.log("S.S.O.:", sso);
        console.log("Paro Forzoso:", parof);
        console.log("F.A.O.V.:", faov);
        console.log("Inces:", inces);

		totalizarPremisas();
    }

	function totalizarPremisas() {
		var totalDiaslm        = 0;
		var totalHorasl        = 0;
		var totalCestat        = 0;
		var totalSueldmm       = 0;
		var totalBonot         = 0;
		var totalVacaano       = 0;
		var totalUtilidaano    = 0;
		var totalAntiguedadano = 0;
		var totalVacames       = 0;
		var totalUtilidames    = 0;
		var totalAntiguedadmes = 0;
		var totalSso           = 0;
		var totalParof         = 0;
		var totalFaov          = 0;
		var totalInces         = 0;


		$("input[id^='diaslm_0']").each(function (){
			totalDiaslm += Number($(this).val()) || 0;
		});
		$("input[id^='horasl_0']").each(function (){
			totalHorasl += Number($(this).val()) || 0;
		});
		$("input[id^='cestat_0']").each(function (){
			totalCestat += Number($(this).val()) || 0;
		});
		$("input[id^='sueldmm_0']").each(function (){
			totalSueldmm += Number($(this).val()) || 0;
		});
		$("input[id^='bonot_0']").each(function (){
			totalBonot += Number($(this).val()) || 0;
		});
		$("input[id^='vacaano_0']").each(function (){
			totalVacaano += Number($(this).val()) || 0;
		});
		$("input[id^='utilidaano_0']").each(function (){
			totalUtilidaano += Number($(this).val()) || 0;
		});
		$("input[id^='antiguedadano_0']").each(function (){
			totalAntiguedadano += Number($(this).val()) || 0;
		});
		$("input[id^='vacames_0']").each(function (){
			totalVacames += Number($(this).val()) || 0;
		});
		$("input[id^='utilidames_0']").each(function (){
			totalUtilidames += Number($(this).val()) || 0;
		});
		$("input[id^='antiguedadmes_0']").each(function (){
			totalAntiguedadmes += Number($(this).val()) || 0;
		});
		$("input[id^='sso_0']").each(function (){
			totalSso += Number($(this).val()) || 0;
		});
		$("input[id^='parof_0']").each(function (){
			totalParof += Number($(this).val()) || 0;
		});
		$("input[id^='faov_0']").each(function (){
			totalFaov += Number($(this).val()) || 0;
		});
		$("input[id^='inces_0']").each(function (){
			totalInces += Number($(this).val()) || 0;
		});

		// Mostrar resultados
		$("#diaslm").text(totalDiaslm.toFixed(2));
		$("#horasl").text(totalHorasl.toFixed(2));
		$("#cestat").text(totalCestat.toFixed(2));
		$("#sueldmm").text(totalSueldmm.toFixed(2));
		$("#bonot").text(totalBonot.toFixed(2));
		$("#vacaano").text(totalVacaano.toFixed(2));
		$("#utilidaano").text(totalUtilidaano.toFixed(2));
		$("#antiguedadano").text(totalAntiguedadano.toFixed(2));
		$("#vacames").text(totalVacames.toFixed(2));
		$("#utilidames").text(totalUtilidames.toFixed(2));
		$("#antiguedadmes").text(totalAntiguedadmes.toFixed(2));
		$("#sso").text(totalSso.toFixed(2));
		$("#parof").text(totalParof.toFixed(2));
		$("#faov").text(totalFaov.toFixed(2));
		$("#inces").text(totalInces.toFixed(2));
	}
	// productos teminados
	var products_cont = <?php echo $form->max_rel_count['resumpremisa']; ?>;
	var product_cont = 0;

	function add_items6(){
		if ($('#tr_resumpremisa2_0').length && product_cont === 0) {
			product_cont += 1;
		}

		var htm = <?php echo $campos6; ?>;
		var can = product_cont.toString();
		var con = (product_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL6__").after(htm);

		product_cont += 1;

		return can;
	}
	function del_items6(id){
		id = id.toString();
		$('#tr_resumpremisa2_' + id).remove();
	}

	function importepro(ind){
		// truncate();

		var prodesema  = Number($("#prodesema_" + ind).val());
		var merma      = Number($("#merma_" + ind).val());
		var kgxbulto   = Number($("#kgxbulto_" + ind).val());
		var pertigrano = Number($("#pertigrano_" + ind).val());
		var molido500  = Number($("#molido500_" + ind).val());
		var molido250  = Number($("#molido250_" + ind).val());
		var molido200  = Number($("#molido200_" + ind).val());

		// Totalizar campos
		$("#prodesema").val(prodesema.toFixed(2));
		$("#merma").val(merma.toFixed(2));
		$("#kgxbulto").val(kgxbulto.toFixed(2));
		$("#pertigrano").val(pertigrano.toFixed(2));
		$("#molido500").val(molido500.toFixed(2));
		$("#molido250").val(molido250.toFixed(2));
		$("#molido200").val(molido200.toFixed(2));

	}
	//por si hay campos borrarlos
	function truncate(){
		$('tr[id^="tr_resumpremisa2_"]').remove();
		pre_cont=0;
	}

	function importetotalprodt(ind){
		// Principal
		var prodesema  = Number($("#prodesema_0").val());
		var merma      = Number($("#merma_0").val());
		var kgxbulto   = Number($("#kgxbulto_0").val());
		var pertigrano = Number($("#pertigrano_0").val());
		var molido500  = Number($("#molido500_0").val());
		var molido250  = Number($("#molido250_0").val());
		var molido200  = Number($("#molido200_0").val());

		// Productos terminados
		var detallept  = $("#detallept_" + ind).val().toUpperCase();
		var bultost    = Number($("#bultost_" + ind).val());
		var kgrter     = Number($("#kgrter_" + ind).val());
		var costotterm = Number($("#costotterm_" + ind).val());

		console.log("prodesema:", prodesema);
		console.log("merma:", merma);
		console.log("kgxbulto:", kgxbulto);
		console.log("pertigrano:", pertigrano);
		console.log("molido500:", molido500);
		console.log("molido250:", molido250);
		console.log("molido200:", molido200);
		console.log("bultost:", bultost);
		console.log("kgrter:", kgrter);
		console.log("costotterm:", costotterm);

		var nuevobultost = 0;
		var value =0;
		if(detallept === "CM1K"){
			nuevobultost = Math.round((prodesema * (pertigrano / 100)) / kgxbulto);
			localStorage.setItem("bultost_CM1K", nuevobultost);
		}else if(detallept === "CM500"){
			nuevobultost = Math.round((prodesema * (molido500 / 100)) / kgxbulto);
		}else if(detallept === "CM250"){
			nuevobultost = Math.round((prodesema * (molido250 / 100)) / kgxbulto);
		}
		if(nuevobultost !== bultost){
			// Solo actualizar si el valor no ha sido editado manualmente
			if($("#bultost_" + ind).data('autoSet') == true){
				$("#bultost_" + ind).val(nuevobultost.toFixed(2));
				$("#bultost_" + ind).data('autoSet', true); // Marcar como auto asignado
			}else{
				$("#bultost_" + ind).val(nuevobultost.toFixed(2));
				$("#bultost_" + ind).data('autoSet', false); // Marcar como auto asignado
			}
		}else{
			if($("#bultost_" + ind).data('autoSet') !== true){
				$("#bultost_" + ind).val(nuevobultost.toFixed(2));
				$("#bultost_" + ind).data('autoSet', true); // Marcar como auto asignado
			}
		}

		var totalkg = (nuevobultost * kgxbulto);
		var costoxkgr  =parseFloat($("#costoxkgr_0").val());

		console.log(costoxkgr,'costo producion prueba ');
		// $("#canttmo_hidden").val(totalhoras.toFixed(2));

		var krg = totalkg.toFixed(2);
		var totalcosto =costoxkgr*krg //costo total
		var costoimporte =totalcosto.toFixed(2);
		$("#kgrter_" + ind).val(krg);
		$("#costotterm_" + ind).val(costoimporte); //cada iteracion

		var totalbultost = parseFloat(bultost.toFixed(2));
		var totalkgrter = parseFloat(kgrter.toFixed(2));
		var totalcostotterm = parseFloat(costotterm.toFixed(2));

		if(detallept === "CM500"){
			value =krg;
			localStorage.setItem("kgrter_CM500", value);
		}else if(detallept === "CM250"){
			value =krg;
			localStorage.setItem("kgrter_CM250", value);
		}

		// Registrar valores calculados
		$("#totalbul" + ind).val(totalbultost);
		$("#totalkgr" + ind).val(totalkgrter);
		$("#totalcantto" + ind).val(totalcostotterm);
		console.log("kgrter:totaliza", krg);
		totalizarprodt();
	}
	function totalizarprodt(){
		var sumaTotalbultos     = 0;
		var sumaTotalkgr        = 0;
		var sumaTotalcostototal = 0;

		$("input[id^='bultost_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotalbultos += valor;
			}
		});

		$("input[id^='kgrter_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotalkgr += valor;
			}
		});

		$("input[id^='costotterm_']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				sumaTotalcostototal += valor;
			}
		});

		// Mostrar el resultado total en el elemento
		$("#totalbul").text(nformat(sumaTotalbultos, 2)); // Utiliza la función nformat para dar formato
		$("#totalkgr").text(nformat(sumaTotalkgr, 2));
		$("#totalcantto").text(nformat(sumaTotalcostototal, 2));
	}
	/**fin tabla 5  */
	/**inicio tabla 2 Maquinaria activo he inventario */
	var maquinarias_cont = <?php echo $form->max_rel_count['actinv']; ?>;
	var maquinaria_cont = 0;

	function add_items7(){
		if($('#tr_actinv1_0').length && maquinaria_cont === 0){
			maquinaria_cont += 1;
		}

		var htm = <?php echo $campos7; ?>;
		var can = maquinaria_cont.toString();
		var con = (maquinaria_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL7__").after(htm);

		maquinaria_cont += 1;
	}
	function del_items7(id){
		id = id.toString();
		$('#tr_actinv1_' + id).remove();
	}
	//mobiliario
	var mobiliarios_cont = <?php echo $form->max_rel_count['actinv']; ?>;
	var mobiliario_cont = 0;

	function add_items8(){
		if($('#tr_actinv1_0').length && mobiliario_cont === 0){
			mobiliario_cont += 1;
		}

		var htm = <?php echo $campos8; ?>;
		var can = mobiliario_cont.toString();
		var con = (mobiliario_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL8__").after(htm);

		mobiliario_cont += 1;
	}
	function del_items8(id){
		id = id.toString();
		$('#tr_actinv2_' + id).remove();
	}

	//EQUIPOS
	var equipos_cont = <?php echo $form->max_rel_count['actinv']; ?>;
	var equipo_cont = 0;

	function add_items9(){
		if($('#tr_actinv1_0').length && equipo_cont === 0){
			equipo_cont += 1;
		}

		var htm = <?php echo $campos9; ?>;
		var can = equipo_cont.toString();
		var con = (equipo_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL9__").after(htm);

		equipo_cont += 1; 
	}

	function del_items9(id){
		id = id.toString();
		$('#tr_actinv3_' + id).remove();
	}
	//GASTOS DE APERTURA E INSTALACION
	var gastos_cont = <?php echo $form->max_rel_count['actinv']; ?>;
	var gasto_cont = 0;

	function add_items10(){
		if($('#tr_actinv4_0').length && gasto_cont === 0){
			gasto_cont += 1;
		}

		var htm = <?php echo $campos10; ?>;
		var can = gasto_cont.toString();
		var con = (gasto_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__PNPL10__").after(htm);

		gasto_cont += 1;
	}
	function del_items10(id){
		id = id.toString();
		$('#tr_actinv4_' + id).remove();
	}
	//doniel
	function importetotalinvact(id){

		//mano de obra
		var sumaTotaltotalva  = 0;
		var sumaTotaltotaldm  = 0;
		var sumaTotaltotalds  = 0;
		var sumaTotalttotaldd = 0;
		var sumaTotaltotaldh  = 0;

		var ind = id.toString();
		//maquinaria

		var costoa = 0;
		var dpm    = 0;
		var dpsm   = 0;
		var dpdm   = 0;
		var dphm   = 0;

		var cantidadmaq     = Number($("#cant_" + ind).val()); //cantidad
		var costounmaq      = Number($("#costoud_" + ind).val()); //costo unitario
		var valorresimaq    = Number($("#v_residual_" + ind).val()); //valor residual
		var vidautilmaq     = Number($("#v_util_" + ind).val()); //vida util

		var v_actualmaq      = Number($("#v_actual_" + ind).val()); //valor actual
		var depreciacionMaq  = Number($("#depreciacionM_" + ind).val());
		var depreciacionSMaq = Number($("#depreciacionS_" + ind).val());
		var depreciacionDMaq = Number($("#depreciacionD_" + ind).val());
		var depreciacionHMaq = Number($("#depreciacionH_" + ind).val());


		costoa = cantidadmaq*costounmaq; //valor actual cant*costounit =5000
		dpm    = costoa*(1-((valorresimaq)/100))/vidautilmaq;// 50000*(1-0)/180
		dpsm   = (dpm*12)/52; //
		dpdm   = dpm/20;
		dphm   = dpdm/8;

		costoa   = parseFloat(costoa.toFixed(2));
		dpm      = parseFloat(dpm.toFixed(2));
		dpsm     = parseFloat(dpsm.toFixed(2));
		dpdm     = parseFloat(dpdm.toFixed(2));
		dphm     = parseFloat(dphm.toFixed(2));

		totalvamaq    = isNaN(v_actualmaq)      ? 0 : parseFloat(v_actualmaq.toFixed(2));
		totaldmaq     = isNaN(depreciacionMaq)  ? 0 : parseFloat(depreciacionMaq.toFixed(2));
		totaldsmaq    = isNaN(depreciacionSMaq) ? 0 : parseFloat(depreciacionSMaq.toFixed(2));
		totalddmaq    = isNaN(depreciacionDMaq) ? 0 : parseFloat(depreciacionDMaq.toFixed(2));
		totaldhmaq    = isNaN(depreciacionHMaq) ? 0 : parseFloat(depreciacionHMaq.toFixed(2));

		//calculos de maquinaria
		$("#v_actual_" + ind).val(costoa);
		$("#depreciacionM_" + ind).val(dpm);
		$("#depreciacionS_" + ind).val(dpsm);
		$("#depreciacionD_" + ind).val(dpdm);
		$("#depreciacionH_" + ind).val(dphm);

		//mobiliario
		var costoamob =0;
		var dpmmob    = 0;
		var dpsmob    = 0;
		var dpdmob    = 0;
		var dphmob    = 0;

		var cantmob         = Number($("#cantmob_" + ind).val()); //cantidad
		var costoudmob      = Number($("#costoudmob_" + ind).val()); //costo unitario
		var v_residualmob   = Number($("#v_residualmob_" + ind).val()); //valor residual
		var v_utilmob       = Number($("#v_utilmob_" + ind).val()); //vida util

		var v_actualmob      = Number($("#v_actualmob_" + ind).val()); //valor actual
		var depreciacionMmob = Number($("#depreciacionMmob_" + ind).val());
		var depreciacionSmob = Number($("#depreciacionSmob_" + ind).val());
		var depreciacionDmob = Number($("#depreciacionDmob_" + ind).val());
		var depreciacionHmob = Number($("#depreciacionHmob_" + ind).val());

		costoamob = cantmob*costoudmob;  //valor actual
		dpmmob    = costoamob*(1-((v_residualmob)/100))/v_utilmob; //depreciacion mensual
		dpsmob    = (dpmmob*12)/52;//depreciacion semanal
		dpdmob    = dpmmob/20;//mes
		dphmob    = dpdmob/8;//diario

		costoamob   = parseFloat(costoamob.toFixed(2));
		dpmmob      = parseFloat(dpmmob.toFixed(2));
		dpsmob      = parseFloat(dpsmob.toFixed(2));
		dpdmob      = parseFloat(dpdmob.toFixed(2));
		dphmob      = parseFloat(dphmob.toFixed(2));

		totalvamob    = isNaN(v_actualmob)      ? 0 : parseFloat(v_actualmob.toFixed(2));
		totaldmob     = isNaN(depreciacionMmob) ? 0 : parseFloat(depreciacionMmob.toFixed(2));
		totaldsmob    = isNaN(depreciacionSmob) ? 0 : parseFloat(depreciacionSmob.toFixed(2));
		totalddmob    = isNaN(depreciacionDmob) ? 0 : parseFloat(depreciacionDmob.toFixed(2));
		totaldhmob    = isNaN(depreciacionHmob) ? 0 : parseFloat(depreciacionHmob.toFixed(2));

		//calculos de mobiliario
		$("#v_actualmob_" + ind).val(costoamob);
		$("#depreciacionMmob_" + ind).val(dpmmob);
		$("#depreciacionSmob_" + ind).val(dpsmob);
		$("#depreciacionDmob_" + ind).val(dpdmob);
		$("#depreciacionHmob_" + ind).val(dphmob);
		//equipos
		var costoaequi = 0;
		var dpmequi    = 0;
		var dpsequi    = 0;
		var dpdequi    = 0;
		var dphequi    = 0;

		var cantequi         = Number($("#cantequi_" + ind).val()); //cantidad
		var costoudequi      = Number($("#costoudequi_" + ind).val()); //costo unitario
		var v_residualequi   = Number($("#v_residualequi_" + ind).val()); //valor residual
		var v_utilequi       = Number($("#v_utilequi_" + ind).val()); //vida util

		var v_actualequi      = Number($("#v_actualequi_" + ind).val()); //valor actual
		var depreciacionMequi = Number($("#depreciacionMequi_" + ind).val());
		var depreciacionSequi = Number($("#depreciacionSequi_" + ind).val());
		var depreciacionDequi = Number($("#depreciacionDequi_" + ind).val());
		var depreciacionHequi = Number($("#depreciacionHequi_" + ind).val());

		costoaequi = cantequi*costoudequi;  //valor actual
		dpmequi    = costoaequi*(1-((v_residualequi)/100))/v_utilequi; //depreciacion mensual
		dpsequi    = (dpmequi*12)/52;//depreciacion semanal
		dpdequi    = dpmequi/20;//mes
		dphequi    = dpdequi/8;//diario

		costoaequi   = parseFloat(costoaequi.toFixed(2));
		dpmequi      = parseFloat(dpmequi.toFixed(2));
		dpsequi      = parseFloat(dpsequi.toFixed(2));
		dpdequi      = parseFloat(dpdequi.toFixed(2));
		dphequi      = parseFloat(dphequi.toFixed(2));

		totalvaequi    = isNaN(v_actualequi)      ? 0 : parseFloat(v_actualequi.toFixed(2));
		totaldequi     = isNaN(depreciacionMequi) ? 0 : parseFloat(depreciacionMequi.toFixed(2));
		totaldsequi    = isNaN(depreciacionSequi) ? 0 : parseFloat(depreciacionSequi.toFixed(2));
		totalddequi    = isNaN(depreciacionDequi) ? 0 : parseFloat(depreciacionDequi.toFixed(2));
		totaldhequi    = isNaN(depreciacionHequi) ? 0 : parseFloat(depreciacionHequi.toFixed(2));

		//calculos de equipos
		$("#v_actualequi_" + ind).val(costoaequi);
		$("#depreciacionMequi_" + ind).val(dpmequi);
		$("#depreciacionSequi_" + ind).val(dpsequi);
		$("#depreciacionDequi_" + ind).val(dpdequi);
		$("#depreciacionHequi_" + ind).val(dphequi);

		//gastos

		var costoagast =0;
		var dpmgast   = 0;
		var dpsgast   = 0;
		var dpdgast   = 0;
		var dphgast   = 0;

		var cantgast         = Number($("#cantgast_" + ind).val()); //cantidad
		var costoudgast      = Number($("#costoudgast_" + ind).val()); //costo unitario
		var v_residualgast   = Number($("#v_residualgast_" + ind).val()); //valor residual
		var v_utilgast       = Number($("#v_utilgast_" + ind).val()); //vida util

		var v_actualgast      = Number($("#v_actualgast_" + ind).val()); //valor actual
		var depreciacionMgast = Number($("#depreciacionMgast_" + ind).val());
		var depreciacionSgast = Number($("#depreciacionSgast_" + ind).val());
		var depreciacionDgast = Number($("#depreciacionDgast_" + ind).val());
		var depreciacionHgast = Number($("#depreciacionHgast_" + ind).val());

		costoagast = cantgast*costoudgast;  //valor actual
		dpmgast    = costoagast*(1-((v_residualgast)/100))/v_utilgast; //depreciaciFon mensual
		dpsgast    = (dpmgast*12)/52;//depreciacion semanal
		dpdgast    = dpmgast/20;//mes
		dphgast    = dpdgast/8;//diario

		costoagast   = parseFloat(costoagast.toFixed(2));
		dpmgast      = parseFloat(dpmgast.toFixed(2));
		dpsgast      = parseFloat(dpsgast.toFixed(2));
		dpdgast      = parseFloat(dpdgast.toFixed(2));
		dphgast      = parseFloat(dphgast.toFixed(2));

		//gastos
		totalvagast    = isNaN(v_actualgast)      ? 0 : parseFloat(v_actualgast.toFixed(2));
		totaldgast     = isNaN(depreciacionMgast) ? 0 : parseFloat(depreciacionMgast.toFixed(2));
		totaldsgast    = isNaN(depreciacionSgast) ? 0 : parseFloat(depreciacionSgast.toFixed(2));
		totalddgast    = isNaN(depreciacionDgast) ? 0 : parseFloat(depreciacionDgast.toFixed(2));
		totaldhgast    = isNaN(depreciacionHgast) ? 0 : parseFloat(depreciacionHgast.toFixed(2));

		//calculos de mobiliario
		$("#v_actualgast_" + ind).val(costoagast);
		$("#depreciacionMgast_" + ind).val(dpmgast);
		$("#depreciacionSgast_" + ind).val(dpsgast);
		$("#depreciacionDgast_" + ind).val(dpdgast);
		$("#depreciacionHgast_" + ind).val(dphgast);

		sumaTotaltotalva  =totalvamaq+totalvamob+totalvaequi+totalvagast;
		sumaTotaltotaldm  = totaldmaq+totaldmob+totaldgast;
		sumaTotaltotalds  = totaldsmaq+totaldsmob+totaldsequi+totaldsgast;
		sumaTotalttotaldd = totalddmaq+totalddmob+totalddequi+totalddgast;
		sumaTotaltotaldh  = totaldhmaq+totaldhmob+totaldhequi+totaldhgast;


		// Mostrar el valor totalizado en mano de obra
		$("#totalva" + ind).val(sumaTotaltotalva);
		$("#totaldm" + ind).val(sumaTotaltotaldm);
		$("#totalds" + ind).val(sumaTotaltotalds);
		$("#totaldd" + ind).val(sumaTotalttotaldd);
		$("#totaldh" + ind).val(sumaTotaltotaldh);

		totalizarinvact();
	}

	function totalizarinvact() {

		// totalizacion principal
		var sumaTotaltotalva  = 0;
		var sumaTotaltotaldm  = 0;
		var sumaTotaltotalds  = 0;
		var sumaTotalttotaldd = 0;
		var sumaTotaltotaldh  = 0;

		//MAQUINARIA
		var sumaTotaltotalvaMAQ  = 0;
		var sumaTotaltotaldmMAQ  = 0;
		var sumaTotaltotaldsMAQ  = 0;
		var sumaTotalttotalddMAQ = 0;
		var sumaTotaltotaldhMAQ  = 0;

		//MOBILIARIO
		var sumaTotaltotalvaMOB   = 0;
		var sumaTotaltotaldmMOB   = 0;
		var sumaTotaltotaldsMOB   = 0;
		var sumaTotalttotalddMOB  = 0;
		var sumaTotaltotaldhMOB   = 0;

		//EQUIPOS
		var sumaTotaltotalvaEQUI   = 0;
		var sumaTotaltotaldmEQUI   = 0;
		var sumaTotaltotaldsEQUI   = 0;
		var sumaTotalttotalddEQUI  = 0;
		var sumaTotaltotaldhEQUI   = 0;

		//GASTOS
		var sumaTotaltotalvaGAST   = 0;
		var sumaTotaltotaldmGAST   = 0;
		var sumaTotaltotaldsGAST   = 0;
		var sumaTotalttotalddGAST  = 0;
		var sumaTotaltotaldhGAST   = 0;

		//MAQUINARIA
		$("input[id^='v_actual_']").each(function(){
			var valor = Number($(this).val());  
			if (!isNaN(valor)) {
				sumaTotaltotalvaMAQ += valor;  
			}
		});

		$("input[id^='depreciacionM_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldmMAQ += valor;
			}
		});

		$("input[id^='depreciacionS_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldsMAQ += valor;
			}
		});

		$("input[id^='depreciacionD_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotalttotalddMAQ += valor;
			}
		});

		$("input[id^='depreciacionH_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldhMAQ += valor;
			}
		});

		//MOBILIARO
		$("input[id^='v_actualmob_']").each(function(){
			var valor = Number($(this).val());  
			if (!isNaN(valor)) {
				sumaTotaltotalvaMOB += valor;  
			}
		});

		$("input[id^='depreciacionMmob_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldmMOB += valor;
			}
		});

		$("input[id^='depreciacionSmob_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldsMOB += valor;
			}
		});

		$("input[id^='depreciacionDmob_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotalttotalddMOB += valor;
			}
		});

		$("input[id^='depreciacionHmob_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldhMOB += valor;
			}
		});

		//EQUPOS
		$("input[id^='v_actualequi_']").each(function(){
			var valor = Number($(this).val());  
			if (!isNaN(valor)) {
				sumaTotaltotalvaEQUI += valor; 
			}
		});

		$("input[id^='depreciacionMequi_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldmEQUI += valor;
			}
		});

		$("input[id^='depreciacionSequi_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldsEQUI += valor;
			}
		});

		$("input[id^='depreciacionDequi_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotalttotalddEQUI += valor;
			}
		});

		$("input[id^='depreciacionHequi_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldhEQUI += valor;
			}
		});

		//GASTOS
		$("input[id^='v_actualgast_']").each(function(){
			var valor = Number($(this).val());  // Obtener el valor de cada input
			if (!isNaN(valor)) {
				sumaTotaltotalvaGAST += valor;  // Sumar
			}
		});

		$("input[id^='depreciacionMgast_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldmGAST += valor;
			}
		});

		$("input[id^='depreciacionSgast_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldsGAST += valor;
			}
		});

		$("input[id^='depreciacionDgast_']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotalttotalddGAST += valor;
			}
		});

		$("input[id^='depreciacionHgast_']").each(function() {
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sumaTotaltotaldhGAST += valor;
			}
		});
		sumaTotaltotalva = sumaTotaltotalvaMAQ+sumaTotaltotalvaMOB+sumaTotaltotalvaEQUI+sumaTotaltotalvaGAST;
		sumaTotaltotaldm = sumaTotaltotaldmMAQ+sumaTotaltotaldmMOB+sumaTotaltotaldmEQUI+sumaTotaltotaldmGAST;
		sumaTotaltotalds = sumaTotaltotaldsMAQ+sumaTotaltotaldsMOB+sumaTotaltotaldsEQUI+sumaTotaltotaldsGAST;
		sumaTotalttotaldd= sumaTotalttotalddMAQ+sumaTotalttotalddMOB+sumaTotalttotalddEQUI+sumaTotalttotalddGAST;
		sumaTotaltotaldh = sumaTotaltotaldhMAQ+sumaTotaltotaldhMOB+sumaTotaltotaldhEQUI+sumaTotaltotaldhGAST;

		console.log(sumaTotaltotaldm);
		// Mostrar el resultado total en el elemento
		$("#totalva").text(nformat(sumaTotaltotalva, 2));  // Utiliza la función nformat para dar formato
		$("#totaldm").text(nformat(sumaTotaltotaldm, 2));
		$("#totalds").text(nformat(sumaTotaltotalds, 2));
		$("#totaldd").text(nformat(sumaTotalttotaldd, 2));
		$("#totaldh").text(nformat(sumaTotaltotaldh, 2));


	}
	/**fin tabla 2  */

	//MO
	function importetotalMO(ind) {
		premisas(0);
		// totalizarPremisas();
		//Gerente
		var sueldobger     = Number($("#sueldob0_" + ind).val());
		var cantidadger    = Number($("#cantidad0_" + ind).val());
		var totalsbger     = Number($("#totasb0_" + ind).val());
		var bonifextrasger = Number($("#bonifextras0_" + ind).val());
		var domferiger     = Number($("#domferi0_" + ind).val());
		var cticketger     = Number($("#cticket0_" + ind).val());
		var transporteger  = Number($("#transporte0_" + ind).val());
		var vacacionesger  = Number($("#vacaciones0_" + ind).val());
		var bonovacager    = Number($("#bonovaca0_" + ind).val());
		var ferivacager    = Number($("#ferivaca0_" + ind).val());
		var utilger        = Number($("#util0_" + ind).val());
		var antiguedadger  = Number($("#antiguedad0_" + ind).val());
		var ssoger         = Number($("#sso0_" + ind).val());
		var pforzosoger    = Number($("#pforzoso0_" + ind).val());
		var faovger        = Number($("#faov0_" + ind).val());
		var inceger        = Number($("#ince0_" + ind).val());
		var dotacionesger  = Number($("#dotaciones0_" + ind).val());
		var habitacioneger = Number($("#habitacione0_" + ind).val());
		var utileger       = Number($("#utile0_" + ind).val());
		var gmedicoger     = Number($("#gmedico0_" + ind).val());
		var hcmger         = Number($("#hcm0_" + ind).val());
		var becacapager    = Number($("#becacapa0_" + ind).val());
		var otrosger       = Number($("#botros0_" + ind).val());

        //guarda la informacion para despues manipularla
		$("#sueldob0_" + ind).text(sueldobger.toFixed(2));
		$("#cantidad0_" + ind).text(cantidadger.toFixed(2));
		$("#totasb0_" + ind).text(totalsbger.toFixed(2));
		$("#bonifextras0_" + ind).text(bonifextrasger.toFixed(2));
		$("#domferi0_" + ind).text(domferiger.toFixed(2));
		$("#cticket0_" + ind).text(cticketger.toFixed(2));
		$("#transporte0_" + ind).text(transporteger.toFixed(2));
		$("#vacaciones0_" + ind).text(vacacionesger.toFixed(2));
		$("#bonovaca0_" + ind).text(bonovacager.toFixed(2));
		$("#ferivaca0_" + ind).text(ferivacager.toFixed(2));
		$("#util0_" + ind).text(utilger.toFixed(2));
		$("#antiguedad0_" + ind).text(antiguedadger.toFixed(2));
		$("#sso0_" + ind).text(ssoger.toFixed(2));
		$("#pforzoso0_" + ind).text(pforzosoger.toFixed(2));
		$("#faov0_" + ind).text(faovger.toFixed(2));
		$("#ince0_" + ind).text(inceger.toFixed(2));
		$("#dotaciones0_" + ind).text(dotacionesger.toFixed(2));
		$("#habitacione0_" + ind).text(habitacioneger.toFixed(2));
		$("#utile0_" + ind).text(utileger.toFixed(2));
		$("#gmedico0_" + ind).text(gmedicoger.toFixed(2));
		$("#hcm0_" + ind).text(hcmger.toFixed(2));
		$("#becacapa0_" + ind).text(becacapager.toFixed(2));
		$("#botros0_" + ind).text(otrosger.toFixed(2));

		//ADM
		var sueldobadm     = Number($("#sueldob1_" + 0).val());
		var cantidadadm    = Number($("#cantidad1_" + 0).val());
		var totalsbadm     = Number($("#totasb1_" + 0).val());
		var bonifextrasadm = Number($("#bonifextras1_" + 0).val());
		var domferiadm     = Number($("#domferi1_" + 0).val());
		var cticketadm     = Number($("#cticket1_" + 0).val());
		var transporteadm  = Number($("#transporte1_" + 0).val());
		var vacacionesadm  = Number($("#vacaciones1_" + 0).val());
		var bonovacaadm    = Number($("#bonovaca1_" + 0).val());
		var ferivacaadm    = Number($("#ferivaca1_" + 0).val());
		var utiladm        = Number($("#util1_" + 0).val());
		var antiguedadadm  = Number($("#antiguedad1_" + 0).val());
		var ssoadm         = Number($("#sso1_" + 0).val());
		var pforzosoadm    = Number($("#pforzoso1_" + 0).val());
		var faovadm        = Number($("#faov1_" + 0).val());
		var inceadm        = Number($("#ince1_" + 0).val());
		var dotacionesadm  = Number($("#dotaciones1_" + 0).val());
		var habitacioneadm = Number($("#habitacione1_" + 0).val());
		var utileadm       = Number($("#utile1_" + 0).val());
		var gmedicoadm     = Number($("#gmedico1_" + 0).val());
		var hcmadm         = Number($("#hcm1_" + 0).val());
		var becacapaadm    = Number($("#becacapa1_" + 0).val());
		var otrosadm       = Number($("#otros1_" + 0).val());

        //guarda la informacion para despues manipularla
		$("#sueldob1_" + 0).text(sueldobadm.toFixed(2));
		$("#cantidad1_" + 0).text(cantidadadm.toFixed(2));
		$("#totasb1_" + 0).text(totalsbadm.toFixed(2));
		$("#bonifextras1_" + 0).text(bonifextrasadm.toFixed(2));
		$("#domferi1_" + 0).text(domferiadm.toFixed(2));
		$("#cticket1_" + 0).text(cticketadm.toFixed(2));
		$("#transporte1_" + 0).text(transporteadm.toFixed(2));
		$("#vacaciones1_" + 0).text(vacacionesadm.toFixed(2));
		$("#bonovaca1_" + 0).text(bonovacaadm.toFixed(2));
		$("#ferivaca1_" + 0).text(ferivacaadm.toFixed(2));
		$("#util1_" + 0).text(utiladm.toFixed(2));
		$("#antiguedad1_" + 0).text(antiguedadadm.toFixed(2));
		$("#sso1_" + 0).text(ssoadm.toFixed(2));
		$("#pforzoso1_" + 0).text(pforzosoadm.toFixed(2));
		$("#faov1_" + 0).text(faovadm.toFixed(2));
		$("#ince1_" + 0).text(inceadm.toFixed(2));
		$("#dotaciones1_" + 0).text(dotacionesadm.toFixed(2));
		$("#habitacione1_" + 0).text(habitacioneadm.toFixed(2));
		$("#utile1_" + 0).text(utileadm.toFixed(2));
		$("#gmedico1_" + 0).text(gmedicoadm.toFixed(2));
		$("#hcm1_" + 0).text(hcmadm.toFixed(2));
		$("#becacapa1_" + 0).text(becacapaadm.toFixed(2));
		$("#otros1_" + 0).text(otrosadm.toFixed(2));

		//operador
		var sueldobope     = Number($("#sueldob2_" + 0).val());
		var cantidadope    = Number($("#cantidad2_" + 0).val());
		var totalsbope     = Number($("#totasb2_" + 0).val());
		var bonifextrasope = Number($("#bonifextras2_" + 0).val());
		var domferiope     = Number($("#domferi2_" + 0).val());
		var cticketope     = Number($("#cticket2_" + 0).val());
		var transporteope  = Number($("#transporte2_" + 0).val());
		var vacacionesope  = Number($("#vacaciones2_" + 0).val());
		var bonovacaope    = Number($("#bonovaca2_" + 0).val());
		var ferivacaope    = Number($("#ferivaca2_" + 0).val());
		var utilope        = Number($("#util2_" + 0).val());
		var antiguedadope  = Number($("#antiguedad2_" + 0).val());
		var ssoope         = Number($("#sso2_" + 0).val());
		var pforzosoope    = Number($("#pforzoso2_" + 0).val());
		var faovope        = Number($("#faov2_" + 0).val());
		var inceope        = Number($("#ince2_" + 0).val());
		var dotacionesope  = Number($("#dotaciones2_" + 0).val());
		var habitacioneope = Number($("#habitacione2_" + 0).val());
		var utileope       = Number($("#utile2_" + 0).val());
		var gmedicoope     = Number($("#gmedico2_" + 0).val());
		var hcmope         = Number($("#hcm2_" + 0).val());
		var becacapaope    = Number($("#becacapa2_" + 0).val());
		var otrosope       = Number($("#otros2_" + 0).val());

        //guarda la informacion para despues manipularla
		$("#sueldob2_" + 0).text(sueldobope.toFixed(2));
		$("#cantidad2_" + 0).text(cantidadope.toFixed(2));
		$("#totasb2_" + 0).text(totalsbope.toFixed(2));
		$("#bonifextras2_" + 0).text(bonifextrasope.toFixed(2));
		$("#domferi2_" + 0).text(domferiope.toFixed(2));
		$("#cticket2_" + 0).text(cticketope.toFixed(2));
		$("#transporte2_" + 0).text(transporteope.toFixed(2));
		$("#vacaciones2_" + 0).text(vacacionesope.toFixed(2));
		$("#bonovaca2_" + 0).text(bonovacaope.toFixed(2));
		$("#ferivaca2_" + 0).text(ferivacaope.toFixed(2));
		$("#util2_" + 0).text(utilope.toFixed(2));
		$("#antiguedad2_" + 0).text(antiguedadope.toFixed(2));
		$("#sso2_" + 0).text(ssoope.toFixed(2));
		$("#pforzoso2_" + 0).text(pforzosoope.toFixed(2));
		$("#faov2_" + 0).text(faovope.toFixed(2));
		$("#ince2_" + 0).text(inceope.toFixed(2));
		$("#dotaciones2_" + 0).text(dotacionesope.toFixed(2));
		$("#habitacione2_" + 0).text(habitacioneope.toFixed(2));
		$("#utile2_" + 0).text(utileope.toFixed(2));
		$("#gmedico2_" + 0).text(gmedicoope.toFixed(2));
		$("#hcm2_" + 0).text(hcmope.toFixed(2));
		$("#becacapa2_" + 0).text(becacapaope.toFixed(2));
		$("#otros2_" + 0).text(otrosope.toFixed(2));

		//operador  2
		var sueldobope1     = Number($("#sueldob3_" + 0).val());
		var cantidadope1    = Number($("#cantidad3_" + 0).val());
		var totalsbope1     = Number($("#totasb3_" + 0).val());
		var bonifextrasope1 = Number($("#bonifextras3_" + 0).val());
		var domferiope1     = Number($("#domferi3_" + 0).val());
		var cticketope1     = Number($("#cticket3_" + 0).val());
		var transporteope1  = Number($("#transporte3_" + 0).val());
		var vacacionesope1  = Number($("#vacaciones3_" + 0).val());
		var bonovacaope1    = Number($("#bonovaca3_" + 0).val());
		var ferivacaope1    = Number($("#ferivaca3_" + 0).val());
		var utilope1        = Number($("#util3_" + 0).val());
		var antiguedadope1  = Number($("#antiguedad3_" + 0).val());
		var ssoope1         = Number($("#sso3_" + 0).val());
		var pforzosoope1    = Number($("#pforzoso3_" + 0).val());
		var faovope1        = Number($("#faov3_" + 0).val());
		var inceope1        = Number($("#ince3_" + 0).val());
		var dotacionesope1  = Number($("#dotaciones3_" + 0).val());
		var habitacioneope1 = Number($("#habitacione3_" + 0).val());
		var utileope1       = Number($("#utile3_" + 0).val());
		var gmedicoope1     = Number($("#gmedico3_" + 0).val());
		var hcmope1         = Number($("#hcm3_" + 0).val());
		var becacapaope1    = Number($("#becacapa3_" + 0).val());
		var otrosope1       = Number($("#otros3_" + 0).val());

        //guarda la informacion para despues manipularla
		$("#sueldob3_" + 0).text(sueldobope1.toFixed(2));
		$("#cantidad3_" + 0).text(cantidadope1.toFixed(2));
		$("#totasb3_" + 0).text(totalsbope1.toFixed(2));
		$("#bonifextras3_" + 0).text(bonifextrasope1.toFixed(2));
		$("#domferi3_" + 0).text(domferiope1.toFixed(2));
		$("#cticket3_" + 0).text(cticketope1.toFixed(2));
		$("#transporte3_" + 0).text(transporteope1.toFixed(2));
		$("#vacaciones3_" + 0).text(vacacionesope1.toFixed(2));
		$("#bonovaca3_" + 0).text(bonovacaope1.toFixed(2));
		$("#ferivaca3_" + 0).text(ferivacaope1.toFixed(2));
		$("#util3_" + 0).text(utilope1.toFixed(2));
		$("#antiguedad3_" + 0).text(antiguedadope1.toFixed(2));
		$("#sso3_" + 0).text(ssoope1.toFixed(2));
		$("#pforzoso3_" + 0).text(pforzosoope1.toFixed(2));
		$("#faov3_" + 0).text(faovope1.toFixed(2));
		$("#ince3_" + 0).text(inceope1.toFixed(2));
		$("#dotaciones3_" + 0).text(dotacionesope1.toFixed(2));
		$("#habitacione3_" + 0).text(habitacioneope1.toFixed(2));
		$("#utile3_" + 0).text(utileope1.toFixed(2));
		$("#gmedico3_" + 0).text(gmedicoope1.toFixed(2));
		$("#hcm3_" + 0).text(hcmope1.toFixed(2));
		$("#becacapa3_" + 0).text(becacapaope1.toFixed(2));
		$("#otros3_" + 0).text(otrosope1.toFixed(2));


		//Ayudante
		var sueldobayud     = Number($("#sueldob4_" + 0).val());
		var cantidadayud    = Number($("#cantidad4_" + 0).val());
		var totalsbayud     = Number($("#totasb4_" + 0).val());
		var bonifextrasayud = Number($("#bonifextras4_" + 0).val());
		var domferiayud     = Number($("#domferi4_" + 0).val());
		var cticketayud     = Number($("#cticket4_" + 0).val());
		var transporteayud  = Number($("#transporte4_" + 0).val());
		var vacacionesayud  = Number($("#vacaciones4_" + 0).val());
		var bonovacayud     = Number($("#bonovaca4_" + 0).val());
		var ferivacayud     = Number($("#ferivaca4_" + 0).val());
		var utilayud        = Number($("#util4_" + 0).val());
		var antiguedadayud  = Number($("#antiguedad4_" + 0).val());
		var ssoayud         = Number($("#sso4_" + 0).val());
		var pforzosoayud    = Number($("#pforzoso4_" + 0).val());
		var faovayud        = Number($("#faov4_" + 0).val());
		var inceayud        = Number($("#ince4_" + 0).val());
		var dotacionesayud  = Number($("#dotaciones4_" + 0).val());
		var habitacioneayud = Number($("#habitacione4_" + 0).val());
		var utileayud       = Number($("#utile4_" + 0).val());
		var gmedicoayud     = Number($("#gmedico4_" + 0).val());
		var hcmayud         = Number($("#hcm4_" + 0).val());
		var becacapaayud    = Number($("#becacapa4_" + 0).val());
		var otrosayud       = Number($("#otros4_" + 0).val());

		// Guarda la información para después manipularla
		$("#sueldob4_" + 0).text(sueldobayud.toFixed(2));
		$("#cantidad4_" + 0).text(cantidadayud.toFixed(2));
		$("#totasb4_" + 0).text(totalsbayud.toFixed(2));
		$("#bonifextras4_" + 0).text(bonifextrasayud.toFixed(2));
		$("#domferi4_" + 0).text(domferiayud.toFixed(2));
		$("#cticket4_" + 0).text(cticketayud.toFixed(2));
		$("#transporte4_" + 0).text(transporteayud.toFixed(2));
		$("#vacaciones4_" + 0).text(vacacionesayud.toFixed(2));
		$("#bonovaca4_" + 0).text(bonovacayud.toFixed(2));
		$("#ferivaca4_" + 0).text(ferivacayud.toFixed(2));
		$("#util4_" + 0).text(utilayud.toFixed(2));
		$("#antiguedad4_" + 0).text(antiguedadayud.toFixed(2));
		$("#sso4_" + 0).text(ssoayud.toFixed(2));
		$("#pforzoso4_" + 0).text(pforzosoayud.toFixed(2));
		$("#faov4_" + 0).text(faovayud.toFixed(2));
		$("#ince4_" + 0).text(inceayud.toFixed(2));
		$("#dotaciones4_" + 0).text(dotacionesayud.toFixed(2));
		$("#habitacione4_" + 0).text(habitacioneayud.toFixed(2));
		$("#utile4_" + 0).text(utileayud.toFixed(2));
		$("#gmedico4_" + 0).text(gmedicoayud.toFixed(2));
		$("#hcm4_" + 0).text(hcmayud.toFixed(2));
		$("#becacapa4_" + 0).text(becacapaayud.toFixed(2));
		$("#otros4_" + 0).text(otrosayud.toFixed(2));

		//calculos
		var sueldo1 = $("#sueldob0_0").text() === "" || $("#sueldob0_0").text() === null ? 0 : parseFloat($("#sueldob0_0").text()); // gerente
		var sueldo2 = $("#sueldob1_0").text() === "" || $("#sueldob1_0").text() === null ? 0 : parseFloat($("#sueldob1_0").text()); // adm
		var sueldo3 = $("#sueldob2_0").text() === "" || $("#sueldob2_0").text() === null ? 0 : parseFloat($("#sueldob2_0").text()); // operador
		var sueldo4 = $("#sueldob3_0").text() === "" || $("#sueldob3_0").text() === null ? 0 : parseFloat($("#sueldob3_0").text()); // operador 2
		var sueldo5 = $("#sueldob4_0").text() === "" || $("#sueldob4_0").text() === null ? 0 : parseFloat($("#sueldob4_0").text()); // ayudante

		var cantidad1 = $("#cantidad0_0").text() === "" || $("#cantidad0_0").text() === null ? 0 : parseFloat($("#cantidad0_0").text()); // gerente
		var cantidad2 = $("#cantidad1_0").text() === "" || $("#cantidad1_0").text() === null ? 0 : parseFloat($("#cantidad1_0").text()); // adm
		var cantidad3 = $("#cantidad2_0").text() === "" || $("#cantidad2_0").text() === null ? 0 : parseFloat($("#cantidad2_0").text()); // operador
		var cantidad4 = $("#cantidad3_0").text() === "" || $("#cantidad3_0").text() === null ? 0 : parseFloat($("#cantidad3_0").text()); // operador 2
		var cantidad5 = $("#cantidad4_0").text() === "" || $("#cantidad4_0").text() === null ? 0 : parseFloat($("#cantidad4_0").text()); // ayudante

		// Sumar el total de las cantidades
		var totalCantidad = cantidad1 + cantidad2 + cantidad3 + cantidad4 + cantidad5;
		$("#cantmes").text(totalCantidad);

		// sueldo total
		// Cálculos de total de sueldo * cantidad
		var totalSueldo1 = sueldo1 * cantidad1;
		var totalSueldo2 = sueldo2 * cantidad2;
		var totalSueldo3 = sueldo3 * cantidad3;
		var totalSueldo4 = sueldo4 * cantidad4;
		var totalSueldo5 = sueldo5 * cantidad5;

		// Mostrar el total en los elementos correspondientes
		$("#totasb0_0").text(totalSueldo1.toFixed(2));
		$("#totasb1_0").text(totalSueldo2.toFixed(2));
		$("#totasb2_0").text(totalSueldo3.toFixed(2));
		$("#totasb3_0").text(totalSueldo4.toFixed(2));
		$("#totasb4_0").text(totalSueldo5.toFixed(2));

		var totalSueldoSB = totalSueldo1 + totalSueldo2 + totalSueldo3 + totalSueldo4 + totalSueldo5;
		var totalSemanaSB = (totalSueldoSB*12)/52;
		var totaldiaSB    = (totalSemanaSB/5);
		var totalhoraSB   = (totaldiaSB/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_0").text(totalSueldoSB.toFixed(2));
		$("#totmsem_0").text(totalSemanaSB.toFixed(2));
		$("#totmdia_0").text(totaldiaSB.toFixed(2));
		$("#totmh_0").text(totalhoraSB.toFixed(2));

		//BONIFICA
		var boni1 = $("#bonifextras0_0").text() === "" || $("#bonifextras0_0").text() === null ? 0 : parseFloat($("#bonifextras0_0").text()); // gerente
		var boni2 = $("#bonifextras1_0").text() === "" || $("#bonifextras1_0").text() === null ? 0 : parseFloat($("#bonifextras1_0").text()); // adm
		var boni3 = $("#bonifextras2_0").text() === "" || $("#bonifextras2_0").text() === null ? 0 : parseFloat($("#bonifextras2_0").text()); // operador
		var boni4 = $("#bonifextras3_0").text() === "" || $("#bonifextras3_0").text() === null ? 0 : parseFloat($("#bonifextras3_0").text()); // operador 2
		var boni5 = $("#bonifextras4_0").text() === "" || $("#bonifextras4_0").text() === null ? 0 : parseFloat($("#bonifextras4_0").text()); // ayudante

		$("#bonifextras0_0").text(boni1);
		$("#bonifextras1_0").text(boni2);
		$("#bonifextras2_0").text(boni3);
		$("#bonifextras3_0").text(boni4);
		$("#bonifextras4_0").text(boni5);

		var totalBONI      = boni1 + boni2 + boni3 + boni4 + boni5;
		var totalSemanaBONI= (totalBONI*12)/52;
		var totaldiaBONI   = (totalSemanaBONI/5);
		var totalhoraBONI  = (totaldiaBONI/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_1").text(totalBONI.toFixed(2));
		$("#totmsem_1").text(totalSemanaBONI.toFixed(2));
		$("#totmdia_1").text(totaldiaBONI.toFixed(2));
		$("#totmh_1").text(totalhoraBONI.toFixed(2));
		console.log("Total Cantidades: " + totalCantidad);  

		//Domingos y Feriados 
		var domferi1 = $("#domferi0_0").text() === "" || $("#domferi0_0").text() === null ? 0 : parseFloat($("#domferi0_0").text()); // gerente
		var domferi2 = $("#domferi1_0").text() === "" || $("#domferi1_0").text() === null ? 0 : parseFloat($("#domferi1_0").text()); // adm
		var domferi3 = $("#domferi2_0").text() === "" || $("#domferi2_0").text() === null ? 0 : parseFloat($("#domferi2_0").text()); // operador
		var domferi4 = $("#domferi3_0").text() === "" || $("#domferi3_0").text() === null ? 0 : parseFloat($("#domferi3_0").text()); // operador 2
		var domferi5 = $("#domferi4_0").text() === "" || $("#domferi4_0").text() === null ? 0 : parseFloat($("#domferi4_0").text()); // ayudante

		$("#domferi0_0").text(domferi1);
		$("#domferi1_0").text(domferi2);
		$("#domferi2_0").text(domferi3);
		$("#domferi3_0").text(domferi4);
		$("#domferi4_0").text(domferi5);

		var totalDF       = domferi1 + domferi2 + domferi3 + domferi4 + domferi5;
		var totalSemanaDF = (totalDF*12)/52;
		var totaldiaDF    = (totalSemanaDF/5);
		var totalhoraDF   = (totaldiaDF/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_2").text(totalDF.toFixed(2));
		$("#totmsem_2").text(totalSemanaDF.toFixed(2));
		$("#totmdia_2").text(totaldiaDF.toFixed(2));
		$("#totmh_2").text(totalhoraDF.toFixed(2));
		console.log("Total Cantidades: " + totalCantidad);  

		//TOTAL SALARIO 
		var totalg      =totalSueldo1+boni1+domferi1
		var totaladm    =totalSueldo2+boni2+domferi2
		var totalope    =totalSueldo3+boni3+domferi3
		var totalope2   =totalSueldo4+boni4+domferi4
		var totalayu    =totalSueldo5+boni5+domferi5
		var totalmensual=totalSueldoSB+totalBONI+totalDF
		var totalsema   =totalSemanaSB+totalSemanaBONI+totalSemanaDF
		var totaldia    =totaldiaSB+totaldiaBONI+totaldiaDF
		var totalhora   =totalhoraSB+totalhoraBONI+totalhoraDF

		$("#totasalario_0").text(totalg.toFixed(2));
		$("#totasalario_1").text(totaladm.toFixed(2));
		$("#totasalario_2").text(totalope.toFixed(2));
		$("#totasalario_3").text(totalope2.toFixed(2));
		$("#totasalario_4").text(totalayu.toFixed(2));
		$("#totasalario_5").text(totalmensual.toFixed(2));
		$("#totasalario_6").text(totalsema.toFixed(2));
		$("#totasalario_7").text(totaldia.toFixed(2));
		$("#totasalario_8").text(totalhora.toFixed(2));

		//CESTATIKE
		var cticket1 = $("#cticket0_0").text() === "" || $("#cticket0_0").text() === null ? 0 : parseFloat($("#cticket0_0").text()); // gerente
		var cticket2 = $("#cticket1_0").text() === "" || $("#cticket1_0").text() === null ? 0 : parseFloat($("#cticket1_0").text()); // adm
		var cticket3 = $("#cticket2_0").text() === "" || $("#cticket2_0").text() === null ? 0 : parseFloat($("#cticket2_0").text()); // operador
		var cticket4 = $("#cticket3_0").text() === "" || $("#cticket3_0").text() === null ? 0 : parseFloat($("#cticket3_0").text()); // operador 2
		var cticket5 = $("#cticket4_0").text() === "" || $("#cticket4_0").text() === null ? 0 : parseFloat($("#cticket4_0").text()); // ayudante

		cticket1=cantidad1*cticket1;
		cticket2=cantidad2*cticket2;
		cticket3=cantidad3*cticket3;
		cticket4=cantidad4*cticket4;
		cticket5=cantidad5*cticket5;

		$("#cticket0_0").text(cticket1);
		$("#cticket1_0").text(cticket2);
		$("#cticket2_0").text(cticket3);
		$("#cticket3_0").text(cticket4);
		$("#cticket4_0").text(cticket5);

		var totalcticket = cticket1 + cticket2 + cticket3 + cticket4 + cticket5;
		var totalSemanaticket = (totalcticket*12)/52;
		var totaldiaticket = (totalSemanaticket/5);
		var totalhoraticket = (totaldiaticket/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_3").text(totalcticket.toFixed(2));
		$("#totmsem_3").text(totalSemanaticket.toFixed(2));
		$("#totmdia_3").text(totaldiaticket.toFixed(2));
		$("#totmh_3").text(totalhoraticket.toFixed(2));

		//TRANSPORTE
		var transporte1 = $("#transporte0_0").text() === "" || $("#transporte0_0").text() === null ? 0 : parseFloat($("#transporte0_0").text()); // gerente
		var transporte2 = $("#transporte1_0").text() === "" || $("#transporte1_0").text() === null ? 0 : parseFloat($("#transporte1_0").text()); // adm
		var transporte3 = $("#transporte2_0").text() === "" || $("#transporte2_0").text() === null ? 0 : parseFloat($("#transporte2_0").text()); // operador
		var transporte4 = $("#transporte3_0").text() === "" || $("#transporte3_0").text() === null ? 0 : parseFloat($("#transporte3_0").text()); // operador 2
		var transporte5 = $("#transporte4_0").text() === "" || $("#transporte4_0").text() === null ? 0 : parseFloat($("#transporte4_0").text()); // ayudante


		transporte1 = cantidad1 * transporte1;
		transporte2 = cantidad2 * transporte2;
		transporte3 = cantidad3 * transporte3;
		transporte4 = cantidad4 * transporte4;
		transporte5 = cantidad5 * transporte5;

		$("#transporte0_0").text(transporte1);
		$("#transporte1_0").text(transporte2);
		$("#transporte2_0").text(transporte3);
		$("#transporte3_0").text(transporte4);
		$("#transporte4_0").text(transporte5);

		var totaltransporte      = transporte1 + transporte2 + transporte3 + transporte4 + transporte5;
		var totalSemanatransporte= (totaltransporte * 12) / 52;
		var totaldiatransporte   = totalSemanatransporte / 5;
		var totalhoratransporte  = totaldiatransporte / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_4").text(totaltransporte.toFixed(2));
		$("#totmsem_4").text(totalSemanatransporte.toFixed(2));
		$("#totmdia_4").text(totaldiatransporte.toFixed(2));
		$("#totmh_4").text(totalhoratransporte.toFixed(2));
	    //TOTAL NO SALARIAL

		var totalg1      = cticket1+transporte1;
		var totaladm1    =cticket2+transporte2;
		var totalope1    =cticket3+transporte3;
		var totalope21   =cticket4+transporte4;
		var totalayu1    =cticket5+transporte5;
		var totalmensual1=totalcticket+totaltransporte;
		var totalsema1   =totalSemanaticket+totalSemanatransporte;
		var totaldia1    = totaldiaticket+totaldiatransporte
		var totalhora1   =totalhoraticket+totalhoratransporte

		$("#totanosalario_0").text(totalg1.toFixed(2));
		$("#totanosalario_1").text(totaladm1.toFixed(2));
		$("#totanosalario_2").text(totalope1.toFixed(2));
		$("#totanosalario_3").text(totalope21.toFixed(2));
		$("#totanosalario_4").text(totalayu1.toFixed(2));
		$("#totanosalario_5").text(totalmensual1.toFixed(2));
		$("#totanosalario_6").text(totalsema1.toFixed(2));
		$("#totansalario_7").text(totaldia1.toFixed(2));
		$("#totanosalario_8").text(totalhora1.toFixed(2));

		//TOTAL ASIGNACION DIRECTA
		var asigtotalg      = totalg + totalg1;
		var asigtotaladm    = totaladm +totaladm1;
		var asigtotalope    = totalope +totalope1;
		var asigtotalope2   = totalope2 +totalope21;
		var asigtotalayu    = totalayu + totalayu1;
		var asigtotalmensual= totalmensual+totalmensual1;
		var asigtotalsema   = totalsema+totalsema1;
		var asigtotaldia    = totaldia+totaldia1;
		var asigtotalhora   = totalhora+totalhora1;

		$("#totaasigdirec_0").text(asigtotalg.toFixed(2));
		$("#totaasigdirec_1").text(asigtotaladm.toFixed(2));
		$("#totaasigdirec_2").text(asigtotalope.toFixed(2));
		$("#totaasigdirec_3").text(asigtotalope2.toFixed(2));
		$("#totaasigdirec_4").text(asigtotalayu.toFixed(2));
		$("#totaasigdirec_5").text(asigtotalmensual.toFixed(2));
		$("#totaasigdirec_6").text(asigtotalsema.toFixed(2));
		$("#totaasigdirec_7").text(asigtotaldia.toFixed(2));
		$("#totaasigdirec_8").text(asigtotalhora.toFixed(2));
		
		//VACACIONES
		var vacaciones1 = $("#vacaciones0_0").text() === "" || $("#vacaciones0_0").text() === null ? 0 : parseFloat($("#vacaciones0_0").text()); // gerente
		var vacaciones2 = $("#vacaciones1_0").text() === "" || $("#vacaciones1_0").text() === null ? 0 : parseFloat($("#vacaciones1_0").text()); // adm
		var vacaciones3 = $("#vacaciones2_0").text() === "" || $("#vacaciones2_0").text() === null ? 0 : parseFloat($("#vacaciones2_0").text()); // operador
		var vacaciones4 = $("#vacaciones3_0").text() === "" || $("#vacaciones3_0").text() === null ? 0 : parseFloat($("#vacaciones3_0").text()); // operador 2
		var vacaciones5 = $("#vacaciones4_0").text() === "" || $("#vacaciones4_0").text() === null ? 0 : parseFloat($("#vacaciones4_0").text()); // ayudante

		var vaca = parseFloat($("#vacames_0").val().replace(',', '.'));//doniel

		if (isNaN(vaca)) vaca = 0; 
		console.log(vaca);

		vacaciones1 = (totalSueldo1/30)*vaca;
		vacaciones2 = (totalSueldo2/30)*vaca;
		vacaciones3 = (totalSueldo3/30)*vaca;
		vacaciones4 = (totalSueldo4/30)*vaca;
		vacaciones5 = (totalSueldo5/30)*vaca;

		$("#vacaciones0_0").text(vacaciones1.toFixed(2));
		$("#vacaciones1_0").text(vacaciones2.toFixed(2));
		$("#vacaciones2_0").text(vacaciones3.toFixed(2));
		$("#vacaciones3_0").text(vacaciones4.toFixed(2));
		$("#vacaciones4_0").text(vacaciones5.toFixed(2));

		var totalvacaciones       = vacaciones1 + vacaciones2 + vacaciones3 + vacaciones4 + vacaciones5;
		var totalSemanavacaciones = (totalvacaciones * 12) / 52;
		var totaldiavacaciones    = totalSemanavacaciones / 5;
		var totalhoravacaciones   = totaldiavacaciones / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_5").text(totalvacaciones.toFixed(2));
		$("#totmsem_5").text(totalSemanavacaciones.toFixed(2));
		$("#totmdia_5").text(totaldiavacaciones.toFixed(2));
		$("#totmh_5").text(totalhoravacaciones.toFixed(2));

		// BONO VACACIONAL
		var bonovacacional1 = $("#bonovacacional0_0").text() === "" || $("#bonovacacional0_0").text() === null ? 0 : parseFloat($("#bonovacacional0_0").text()); // gerente
		var bonovacacional2 = $("#bonovacacional1_0").text() === "" || $("#bonovacacional1_0").text() === null ? 0 : parseFloat($("#bonovacacional1_0").text()); // adm
		var bonovacacional3 = $("#bonovacacional2_0").text() === "" || $("#bonovacacional2_0").text() === null ? 0 : parseFloat($("#bonovacacional2_0").text()); // operador
		var bonovacacional4 = $("#bonovacacional3_0").text() === "" || $("#bonovacacional3_0").text() === null ? 0 : parseFloat($("#bonovacacional3_0").text()); // operador 2
		var bonovacacional5 = $("#bonovacacional4_0").text() === "" || $("#bonovacacional4_0").text() === null ? 0 : parseFloat($("#bonovacacional4_0").text()); // ayudante

		bonovacacional1 = (totalSueldo1 / 30) * vaca;
		bonovacacional2 = (totalSueldo2 / 30) * vaca;
		bonovacacional3 = (totalSueldo3 / 30) * vaca;
		bonovacacional4 = (totalSueldo4 / 30) * vaca;
		bonovacacional5 = (totalSueldo5 / 30) * vaca;

		$("#bonovaca0_0").text(bonovacacional1.toFixed(2));
		$("#bonovaca1_0").text(bonovacacional2.toFixed(2));
		$("#bonovaca2_0").text(bonovacacional3.toFixed(2));
		$("#bonovaca3_0").text(bonovacacional4.toFixed(2));
		$("#bonovaca4_0").text(bonovacacional5.toFixed(2));

		// Calcular el total de bono vacacional
		var totalbonovacacional       = bonovacacional1 + bonovacacional2 + bonovacacional3 + bonovacacional4 + bonovacacional5;
		var totalSemanabonovacacional = (totalbonovacacional * 12) / 52;
		var totaldiabonovacacional    = totalSemanabonovacacional / 5;
		var totalhorabonovacacional   = totaldiabonovacacional / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_6").text(totalbonovacacional.toFixed(2));
		$("#totmsem_6").text(totalSemanabonovacacional.toFixed(2));
		$("#totmdia_6").text(totaldiabonovacacional.toFixed(2));
		$("#totmh_6").text(totalhorabonovacacional.toFixed(2));

		// FERI VACACIONAL
		var ferivaca1 = $("#ferivaca0_0").text() === "" || $("#ferivaca0_0").text() === null ? 0 : parseFloat($("#ferivaca0_0").text()); // gerente
		var ferivaca2 = $("#ferivaca1_0").text() === "" || $("#ferivaca1_0").text() === null ? 0 : parseFloat($("#ferivaca1_0").text()); // adm
		var ferivaca3 = $("#ferivaca2_0").text() === "" || $("#ferivaca2_0").text() === null ? 0 : parseFloat($("#ferivaca2_0").text()); // operador
		var ferivaca4 = $("#ferivaca3_0").text() === "" || $("#ferivaca3_0").text() === null ? 0 : parseFloat($("#ferivaca3_0").text()); // operador 2
		var ferivaca5 = $("#ferivaca4_0").text() === "" || $("#ferivaca4_0").text() === null ? 0 : parseFloat($("#ferivaca4_0").text()); // ayudante

		ferivaca1 = (totalSueldo1 * 0.1);
		ferivaca2 = (totalSueldo2 * 0.1);
		ferivaca3 = (totalSueldo3 * 0.1);
		ferivaca4 = (totalSueldo4 * 0.1);
		ferivaca5 = (totalSueldo5 * 0.1);

		$("#ferivaca0_0").text(ferivaca1.toFixed(2));
		$("#ferivaca1_0").text(ferivaca2.toFixed(2));
		$("#ferivaca2_0").text(ferivaca3.toFixed(2));
		$("#ferivaca3_0").text(ferivaca4.toFixed(2));
		$("#ferivaca4_0").text(ferivaca5.toFixed(2));

		// Calcular el total de ferivaca
		var totalferivaca       = ferivaca1 + ferivaca2 + ferivaca3 + ferivaca4 + ferivaca5;
		var totalSemanaferivaca = (totalferivaca * 12) / 52;
		var totaldiaferivaca    = totalSemanaferivaca / 5;
		var totalhorasferivaca  = totaldiaferivaca / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_7").text(totalferivaca.toFixed(2));
		$("#totmsem_7").text(totalSemanaferivaca.toFixed(2));
		$("#totmdia_7").text(totaldiaferivaca.toFixed(2));
		$("#totmh_7").text(totalhorasferivaca.toFixed(2));

		// UTIL
		var util1 = $("#util0_0").text() === "" || $("#util0_0").text() === null ? 0 : parseFloat($("#util0_0").text()); // gerente
		var util2 = $("#util1_0").text() === "" || $("#util1_0").text() === null ? 0 : parseFloat($("#util1_0").text()); // adm
		var util3 = $("#util2_0").text() === "" || $("#util2_0").text() === null ? 0 : parseFloat($("#util2_0").text()); // operador
		var util4 = $("#util3_0").text() === "" || $("#util3_0").text() === null ? 0 : parseFloat($("#util3_0").text()); // operador 2
		var util5 = $("#util4_0").text() === "" || $("#util4_0").text() === null ? 0 : parseFloat($("#util4_0").text()); // ayudante

		var utilidames = parseFloat($("#utilidames_0").val().replace(',', '.'));//doniel

		if (isNaN(utilidames)) utilidames = 0; 
		console.log(utilidames,'utiliddes');

		util1 = (totalg * utilidames)/30;
		util2 = (totaladm * utilidames)/30;
		util3 = (totalope * utilidames)/30;
		util4 = (totalope2 * utilidames)/30;
		util5 = (totalayu * utilidames)/30;

		$("#util0_0").text(util1.toFixed(2));
		$("#util1_0").text(util2.toFixed(2));
		$("#util2_0").text(util3.toFixed(2));
		$("#util3_0").text(util4.toFixed(2));
		$("#util4_0").text(util5.toFixed(2));

		// Calcular el total de util
		var totalutil       = util1 + util2 + util3 + util4 + util5;
		var totalSemanautil = (totalutil * 12) / 52;
		var totaldiautil    = totalSemanautil / 5;
		var totalhorasutil  = totaldiautil / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_8").text(totalutil.toFixed(2));
		$("#totmsem_8").text(totalSemanautil.toFixed(2));
		$("#totmdia_8").text(totaldiautil.toFixed(2));
		$("#totmh_8").text(totalhorasutil.toFixed(2));

		// ANTIGUEDAD
		var antiguedad1 = $("#antiguedad0_0").text() === "" || $("#antiguedad0_0").text() === null ? 0 : parseFloat($("#antiguedad0_0").text()); // gerente
		var antiguedad2 = $("#antiguedad1_0").text() === "" || $("#antiguedad1_0").text() === null ? 0 : parseFloat($("#antiguedad1_0").text()); // adm
		var antiguedad3 = $("#antiguedad2_0").text() === "" || $("#antiguedad2_0").text() === null ? 0 : parseFloat($("#antiguedad2_0").text()); // operador
		var antiguedad4 = $("#antiguedad3_0").text() === "" || $("#antiguedad3_0").text() === null ? 0 : parseFloat($("#antiguedad3_0").text()); // operador 2
		var antiguedad5 = $("#antiguedad4_0").text() === "" || $("#antiguedad4_0").text() === null ? 0 : parseFloat($("#antiguedad4_0").text()); // ayudante

		// var antiguedadmes = parseFloat($("#antiguedadmes").val().replace(',', '.'));
		var antiguedadmes = parseFloat($("#antiguedadmes_0").val().replace(',', '.')); //doniel

		if (isNaN(antiguedadmes)) antiguedadmes = 0; 
		console.log(antiguedadmes,'antiguedadmes');

		antiguedad1 = (totalg + vacaciones1+util1)*antiguedadmes/30;
		antiguedad2 = (totaladm + vacaciones2+util2)*antiguedadmes/30;
		antiguedad3 = (totalope + vacaciones3+util3)*antiguedadmes/30;
		antiguedad4 = (totalope2 + vacaciones4+util4)*antiguedadmes/30;
		antiguedad5 = (totalayu + vacaciones5+util5)*antiguedadmes/30;

		$("#antiguedad0_0").text(antiguedad1.toFixed(2));
		$("#antiguedad1_0").text(antiguedad2.toFixed(2));
		$("#antiguedad2_0").text(antiguedad3.toFixed(2));
		$("#antiguedad3_0").text(antiguedad4.toFixed(2));
		$("#antiguedad4_0").text(antiguedad5.toFixed(2));

		// Calcular el total de antiguedad
		var totalantiguedad       = antiguedad1 + antiguedad2 + antiguedad3 + antiguedad4 + antiguedad5;
		var totalSemanaantiguedad = (totalantiguedad * 12) / 52;
		var totaldiaantiguedad    = totalSemanaantiguedad / 5;
		var totalhorasantiguedad  = totaldiaantiguedad / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_9").text(totalantiguedad.toFixed(2));
		$("#totmsem_9").text(totalSemanaantiguedad.toFixed(2));
		$("#totmdia_9").text(totaldiaantiguedad.toFixed(2));
		$("#totmh_9").text(totalhorasantiguedad.toFixed(2));

		//total BENEFICIOS

		var totalgbene      = vacaciones1+bonovacacional1+ferivaca1+util1+antiguedad1;
		var totaladmbene    =vacaciones2+bonovacacional2+ferivaca2+util2+antiguedad2;
		var totalopebene    =vacaciones3+bonovacacional3+ferivaca3+util3+antiguedad3;
		var totalope2bene   =vacaciones4+bonovacacional4+ferivaca4+util4+antiguedad4;
		var totalayubene    =vacaciones5+bonovacacional5+ferivaca5+util5+antiguedad5;
		var totalmensualbene=totalvacaciones+totalbonovacacional+totalferivaca+totalutil+totalantiguedad;
		var totalsemabene   =totalSemanavacaciones+totalSemanabonovacacional+totalSemanaferivaca+totalSemanautil+totalSemanaantiguedad;
		var totaldiabene    = totaldiavacaciones+totaldiabonovacacional+totaldiaferivaca+totaldiautil+totaldiaantiguedad;
		var totalhorabene   =totalhoravacaciones+totalhorabonovacacional+totalhorasferivaca+totalhorasutil+totalhorasantiguedad

		$("#totalbeneficio_0").text(totalgbene.toFixed(2));
		$("#totalbeneficio_1").text(totaladmbene.toFixed(2));
		$("#totalbeneficio_2").text(totalopebene.toFixed(2));
		$("#totalbeneficio_3").text(totalope2bene.toFixed(2));
		$("#totalbeneficio_4").text(totalayubene.toFixed(2));
		$("#totalbeneficio_5").text(totalmensualbene.toFixed(2));
		$("#totalbeneficio_6").text(totalsemabene.toFixed(2));
		$("#totalbeneficio_7").text(totaldiabene.toFixed(2));
		$("#totalbeneficio_8").text(totalhorabene.toFixed(2));

		// SSO
		var ssom = parseFloat($("#sso_0").val().replace(',', '.'));//doniel

		if (isNaN(ssom)) ssom = 0; 
		var sueldmm = parseFloat($("#sueldmm_0").val().replace(',', '.'));//doniel

		if (isNaN(sueldmm)) sueldmm = 0; 

		sso1 = ssom*sueldmm/100;
		sso2 = ssom*sueldmm/100;
		sso3 = ssom*sueldmm/100;
		sso4 = ssom*sueldmm/100;
		sso5 = ssom*sueldmm/100;

		$("#sso0_0").text(sso1.toFixed(2));
		$("#sso1_0").text(sso2.toFixed(2));
		$("#sso2_0").text(sso3.toFixed(2));
		$("#sso3_0").text(sso4.toFixed(2));
		$("#sso4_0").text(sso5.toFixed(2));

		// Calcular el total de sso
		var totalsso       = sso1 + sso2 + sso3 + sso4 + sso5;
		var totalSemanasso = (totalsso * 12) / 52;
		var totaldiasso    = totalSemanasso / 5;
		var totalhorassso  = totaldiasso / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_10").text(totalsso.toFixed(2));
		$("#totmsem_10").text(totalSemanasso.toFixed(2));
		$("#totmdia_10").text(totaldiasso.toFixed(2));
		$("#totmh_10").text(totalhorassso.toFixed(2));

		// Paro forzoso
		var parof = parseFloat($("#parof_0").val().replace(',', '.'));//doniel

		if (isNaN(parof)) parof = 0; 
		pforzoso1 = parof*sueldmm/100;
		pforzoso2 = parof*sueldmm/100;
		pforzoso3 = parof*sueldmm/100;
		pforzoso4 = parof*sueldmm/100;
		pforzoso5 = parof*sueldmm/100;

		$("#pforzoso0_0").text(pforzoso1.toFixed(2));
		$("#pforzoso1_0").text(pforzoso2.toFixed(2));
		$("#pforzoso2_0").text(pforzoso3.toFixed(2));
		$("#pforzoso3_0").text(pforzoso4.toFixed(2));
		$("#pforzoso4_0").text(pforzoso5.toFixed(2));

		// Calcular el total de sso
		var totalpforzoso       = pforzoso1 + pforzoso2 + pforzoso3 + pforzoso4 + pforzoso5;
		var totalSemanapforzoso = (totalpforzoso * 12) / 52;
		var totaldiapforzoso    = totalSemanapforzoso / 5;
		var totalhoraspforzoso  = totaldiapforzoso / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_11").text(totalpforzoso.toFixed(2));
		$("#totmsem_11").text(totalSemanapforzoso.toFixed(2));
		$("#totmdia_11").text(totaldiapforzoso.toFixed(2));
		$("#totmh_11").text(totalhoraspforzoso.toFixed(2));

		//faov
		var faov = parseFloat($("#faov_0").val().replace(',', '.'));//doniel

		if (isNaN(faov)) faov = 0; 
	
		faov1 = (totalg *faov)/100;
		faov2 = (totaladm *faov)/100;
		faov3 = (totalope *faov)/100;
		faov4 = (totalope2 *faov)/100;
		faov5 = (totalayu *faov)/100;

		$("#faov0_0").text(faov1.toFixed(2));
		$("#faov1_0").text(faov2.toFixed(2));
		$("#faov2_0").text(faov3.toFixed(2));
		$("#faov3_0").text(faov4.toFixed(2));
		$("#faov4_0").text(faov5.toFixed(2));

		// Calcular el total de sso
		var totalfaov       = faov1 + faov2 + faov3 + faov4 + faov5;
		var totalSemanafaov = (totalfaov * 12) / 52;
		var totaldiafaov    = totalSemanafaov / 5;
		var totalhorasfaov  = totaldiafaov / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_12").text(totalfaov.toFixed(2));
		$("#totmsem_12").text(totalSemanafaov.toFixed(2));
		$("#totmdia_12").text(totaldiafaov.toFixed(2));
		$("#totmh_12").text(totalhorasfaov.toFixed(2));

		//INCES
		var inces = parseFloat($("#inces_0").val().replace(',', '.'));//doniel

		if (isNaN(inces)) inces = 0; 

		inces1 = (totalg *inces)/100;
		inces2 = (totaladm *inces)/100;
		inces3 = (totalope *inces)/100;
		inces4 = (totalope2 *inces)/100;
		inces5 = (totalayu *inces)/100;

		$("#ince0_0").text(inces1.toFixed(2));
		$("#ince1_0").text(inces2.toFixed(2));
		$("#ince2_0").text(inces3.toFixed(2));
		$("#ince3_0").text(inces4.toFixed(2));
		$("#ince4_0").text(inces5.toFixed(2));

		// Calcular el total de sso
		var totalinces       = inces1 + inces2 + inces3 + inces4 + inces5;
		var totalSemanainces = (totalinces * 12) / 52;
		var totaldiainces    = totalSemanainces / 5;
		var totalhorasinces  = totaldiainces / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_13").text(totalinces.toFixed(2));
		$("#totmsem_13").text(totalSemanainces.toFixed(2));
		$("#totmdia_13").text(totaldiainces.toFixed(2));
		$("#totmh_13").text(totalhorasinces.toFixed(2));

		//TOTAL APORTES
		var totalgaporte      = sso1+pforzoso1+faov1+inces1;
		var totaladmaporte    =sso2+pforzoso2+faov2+inces2;
		var totalopeaporte    =sso3+pforzoso3+faov3+inces3;
		var totalope2aporte   =sso4+pforzoso4+faov4+inces4;
		var totalayuaporte    =sso5+pforzoso5+faov5+inces5;
		var totalmensualaporte=totalsso+totalpforzoso+totalfaov+totalinces;
		var totalsemaaporte   =totalSemanasso+totalSemanapforzoso+totalSemanafaov+totalSemanainces;
		var totaldiaaporte    = totaldiasso+totaldiapforzoso+totaldiafaov+totaldiainces;
		var totalhoraaporte   =totalhorassso+totalhoraspforzoso+totalhorasfaov+totalhorasinces;

		$("#totaaportes_0").text(totalgaporte.toFixed(2));
		$("#totaaportes_1").text(totaladmaporte.toFixed(2));
		$("#totaaportes_2").text(totalopeaporte.toFixed(2));
		$("#totaaportes_3").text(totalope2aporte.toFixed(2));
		$("#totaaportes_4").text(totalayuaporte.toFixed(2));
		$("#totaaportes_5").text(totalmensualaporte.toFixed(2));
		$("#totaaportes_6").text(totalsemaaporte.toFixed(2));
		$("#totaaportes_7").text(totaldiaaporte.toFixed(2));
		$("#totaaportes_8").text(totalhoraaporte.toFixed(2));

		//Total MO+Benef+Aport

		var totalgMOBEAP      = asigtotalg +totalgbene+ totalgaporte
		var totaladmMOBEAP    = asigtotaladm+totaladmbene+totaladmaporte
		var totalopeMOBEAP    = asigtotalope +totalopebene+totalopeaporte
		var totalope2MOBEAP   = asigtotalope2 +totalope2bene+totalope2aporte
		var totalayuMOBEAP    = asigtotalayu +totalayubene+totalayuaporte
		var totalmensualMOBEAP= asigtotalmensual +totalmensualbene+totalmensualaporte
		var totalsemaMOBEAP   = asigtotalsema +totalsemabene+totalsemaaporte
		var totaldiaMOBEAP    = asigtotaldia +totaldiabene+totaldiaaporte
		var totalhoraMOBEAP   = asigtotalhora +totalhorabene+totalhoraaporte

		$("#totavarias_0").text(totalgMOBEAP.toFixed(2));
		$("#totavarias_1").text(totaladmMOBEAP.toFixed(2));
		$("#totavarias_2").text(totalopeMOBEAP.toFixed(2));
		$("#totavarias_3").text(totalope2MOBEAP.toFixed(2));
		$("#totavarias_4").text(totalayuMOBEAP.toFixed(2));
		$("#totavarias_5").text(totalmensualMOBEAP.toFixed(2));
		$("#totavarias_6").text(totalsemaMOBEAP.toFixed(2));
		$("#totavarias_7").text(totaldiaMOBEAP.toFixed(2));
		$("#totavarias_8").text(totalhoraMOBEAP.toFixed(2));

		//DOTACIONESS UNIFORME 
		var unif1 = <?php echo json_encode($this->datasis->dameval("SELECT totalger FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif2 = <?php echo json_encode($this->datasis->dameval("SELECT adm FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif3 = <?php echo json_encode($this->datasis->dameval("SELECT operador FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif4 = <?php echo json_encode($this->datasis->dameval("SELECT operador1 FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif5 = <?php echo json_encode($this->datasis->dameval("SELECT ayudante FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;

		unif1 = parseFloat(unif1); 
		unif2 = parseFloat(unif2); 
		unif3 = parseFloat(unif3); 
		unif4 = parseFloat(unif4); 
		unif5 = parseFloat(unif5); 

		//calculo uniformes 
		var totauni1 = unif1/12
		var totauni2 = unif2/12
		var totauni3 = unif3/12
		var totauni4 = unif4/12
		var totauni5 = unif5/12

		$("#dotaciones0_0").text(totauni1.toFixed(2));
		$("#dotaciones1_0").text(totauni2.toFixed(2));
		$("#dotaciones2_0").text(totauni3.toFixed(2));
		$("#dotaciones3_0").text(totauni4.toFixed(2));
		$("#dotaciones4_0").text(totauni5.toFixed(2));

		var totalunif       = totauni1 + totauni2 + totauni3 + totauni4 + totauni5;
		var totalSemanaunif = (totalunif * 12) / 52;
		var totaldiaunif    = totalSemanaunif / 5;
		var totalhorasunif  = totaldiaunif / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_14").text(totalunif.toFixed(2));
		$("#totmsem_14").text(totalSemanaunif.toFixed(2));
		$("#totmdia_14").text(totaldiaunif.toFixed(2));
		$("#totmh_14").text(totalhorasunif.toFixed(2));

		//habitaciones
		var habitacione1 = $("#habitacione0_0").text() === "" || $("#habitacione0_0").text() === null ? 0 : parseFloat($("#habitacione0_0").text()); // gerente
		var habitacione2 = $("#habitacione1_0").text() === "" || $("#habitacione1_0").text() === null ? 0 : parseFloat($("#habitacione1_0").text()); // adm
		var habitacione3 = $("#habitacione2_0").text() === "" || $("#habitacione2_0").text() === null ? 0 : parseFloat($("#habitacione2_0").text()); // operador
		var habitacione4 = $("#habitacione3_0").text() === "" || $("#habitacione3_0").text() === null ? 0 : parseFloat($("#habitacione3_0").text()); // operador 2
		var habitacione5 = $("#habitacione4_0").text() === "" || $("#habitacione4_0").text() === null ? 0 : parseFloat($("#habitacione4_0").text()); // ayudante

		$("#habitacione0_0").text(habitacione1.toFixed(2));
		$("#habitacione1_0").text(habitacione2.toFixed(2));
		$("#habitacione2_0").text(habitacione3.toFixed(2));
		$("#habitacione3_0").text(habitacione4.toFixed(2));
		$("#habitacione4_0").text(habitacione5.toFixed(2));

		var totalhabitacione       = habitacione1 + habitacione2 + habitacione3 + habitacione4 + habitacione5;
		var totalSemanahabitacione = (totalhabitacione * 12) / 52;
		var totaldiahabitacione    = totalSemanahabitacione / 5;
		var totalhorahabitacione   = totaldiahabitacione / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_15").text(totalhabitacione.toFixed(2));
		$("#totmsem_15").text(totalSemanahabitacione.toFixed(2));
		$("#totmdia_15").text(totaldiahabitacione.toFixed(2));
		$("#totmh_15").text(totalhorahabitacione.toFixed(2));

		// UTIL
		var utile1 = $("#utile0_0").text() === "" || $("#utile0_0").text() === null ? 0 : parseFloat($("#utile0_0").text()); // gerente
		var utile2 = $("#utile1_0").text() === "" || $("#utile1_0").text() === null ? 0 : parseFloat($("#utile1_0").text()); // adm
		var utile3 = $("#utile2_0").text() === "" || $("#utile2_0").text() === null ? 0 : parseFloat($("#utile2_0").text()); // operador
		var utile4 = $("#utile3_0").text() === "" || $("#utile3_0").text() === null ? 0 : parseFloat($("#utile3_0").text()); // operador 2
		var utile5 = $("#utile4_0").text() === "" || $("#utile4_0").text() === null ? 0 : parseFloat($("#utile4_0").text()); // ayudante

		$("#utile0_0").text(utile1.toFixed(2));
		$("#utile1_0").text(utile2.toFixed(2));
		$("#utile2_0").text(utile3.toFixed(2));
		$("#utile3_0").text(utile4.toFixed(2));
		$("#utile4_0").text(utile5.toFixed(2));

		var totalutile       = utile1 + utile2 + utile3 + utile4 + utile5;
		var totalSemanautile = (totalutile * 12) / 52;
		var totaldiautile    = totalSemanautile / 5;
		var totalhorautile   = totaldiautile / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_16").text(totalutile.toFixed(2));
		$("#totmsem_16").text(totalSemanautile.toFixed(2));
		$("#totmdia_16").text(totaldiautile.toFixed(2));
		$("#totmh_16").text(totalhorautile.toFixed(2));

		// GMEDICO
		var gmedico1 = $("#gmedico0_0").text() === "" || $("#gmedico0_0").text() === null ? 0 : parseFloat($("#gmedico0_0").text()); // gerente
		var gmedico2 = $("#gmedico1_0").text() === "" || $("#gmedico1_0").text() === null ? 0 : parseFloat($("#gmedico1_0").text()); // adm
		var gmedico3 = $("#gmedico2_0").text() === "" || $("#gmedico2_0").text() === null ? 0 : parseFloat($("#gmedico2_0").text()); // operador
		var gmedico4 = $("#gmedico3_0").text() === "" || $("#gmedico3_0").text() === null ? 0 : parseFloat($("#gmedico3_0").text()); // operador 2
		var gmedico5 = $("#gmedico4_0").text() === "" || $("#gmedico4_0").text() === null ? 0 : parseFloat($("#gmedico4_0").text()); // ayudante

		gmedico1 =cantidad1*2.5;
		gmedico2 =cantidad2*2.5;
		gmedico3 =cantidad3*2.5;
		gmedico4 =cantidad4*2.5;
		gmedico5 =cantidad5*2.5;

		$("#gmedico0_0").text(gmedico1.toFixed(2));
		$("#gmedico1_0").text(gmedico2.toFixed(2));
		$("#gmedico2_0").text(gmedico3.toFixed(2));
		$("#gmedico3_0").text(gmedico4.toFixed(2));
		$("#gmedico4_0").text(gmedico5.toFixed(2));

		var totalgmedico       = gmedico1 + gmedico2 + gmedico3 + gmedico4 + gmedico5;
		var totalSemanagmedico = (totalgmedico * 12) / 52;
		var totaldiagmedico    = totalSemanagmedico / 5;
		var totalhoragmedico   = totaldiagmedico / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_17").text(totalgmedico.toFixed(2));
		$("#totmsem_17").text(totalSemanagmedico.toFixed(2));
		$("#totmdia_17").text(totaldiagmedico.toFixed(2));
		$("#totmh_17").text(totalhoragmedico.toFixed(2));

		// HCM
		var hcm1 = $("#hcm0_0").text() === "" || $("#hcm0_0").text() === null ? 0 : parseFloat($("#hcm0_0").text()); // gerente
		var hcm2 = $("#hcm1_0").text() === "" || $("#hcm1_0").text() === null ? 0 : parseFloat($("#hcm1_0").text()); // adm
		var hcm3 = $("#hcm2_0").text() === "" || $("#hcm2_0").text() === null ? 0 : parseFloat($("#hcm2_0").text()); // operador
		var hcm4 = $("#hcm3_0").text() === "" || $("#hcm3_0").text() === null ? 0 : parseFloat($("#hcm3_0").text()); // operador 2
		var hcm5 = $("#hcm4_0").text() === "" || $("#hcm4_0").text() === null ? 0 : parseFloat($("#hcm4_0").text()); // ayudante

		$("#hcm0_0").text(hcm1.toFixed(2));
		$("#hcm1_0").text(hcm2.toFixed(2));
		$("#hcm2_0").text(hcm3.toFixed(2));
		$("#hcm3_0").text(hcm4.toFixed(2));
		$("#hcm4_0").text(hcm5.toFixed(2));

		var totalhcm       = hcm1 + hcm2 + hcm3 + hcm4 + hcm5;
		var totalSemanahcm = (totalhcm * 12) / 52;
		var totaldiahcm    = totalSemanahcm / 5;
		var totalhorahcm   = totaldiahcm / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_18").text(totalhcm.toFixed(2));
		$("#totmsem_18").text(totalSemanahcm.toFixed(2));
		$("#totmdia_18").text(totaldiahcm.toFixed(2));
		$("#totmh_18").text(totalhorahcm.toFixed(2));

		// BECACAPA
		var becacapa1 = $("#becacapa0_0").text() === "" || $("#becacapa0_0").text() === null ? 0 : parseFloat($("#becacapa0_0").text()); // gerente
		var becacapa2 = $("#becacapa1_0").text() === "" || $("#becacapa1_0").text() === null ? 0 : parseFloat($("#becacapa1_0").text()); // adm
		var becacapa3 = $("#becacapa2_0").text() === "" || $("#becacapa2_0").text() === null ? 0 : parseFloat($("#becacapa2_0").text()); // operador
		var becacapa4 = $("#becacapa3_0").text() === "" || $("#becacapa3_0").text() === null ? 0 : parseFloat($("#becacapa3_0").text()); // operador 2
		var becacapa5 = $("#becacapa4_0").text() === "" || $("#becacapa4_0").text() === null ? 0 : parseFloat($("#becacapa4_0").text()); // ayudante

		$("#becacapa0_0").text(becacapa1.toFixed(2));
		$("#becacapa1_0").text(becacapa2.toFixed(2));
		$("#becacapa2_0").text(becacapa3.toFixed(2));
		$("#becacapa3_0").text(becacapa4.toFixed(2));
		$("#becacapa4_0").text(becacapa5.toFixed(2));

		var totalbecacapa       = becacapa1 + becacapa2 + becacapa3 + becacapa4 + becacapa5;
		var totalSemanabecacapa = (totalbecacapa * 12) / 52;
		var totaldiabecacapa    = totalSemanabecacapa / 5;
		var totalhorabecacapa   = totaldiabecacapa / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_19").text(totalbecacapa.toFixed(2));
		$("#totmsem_19").text(totalSemanabecacapa.toFixed(2));
		$("#totmdia_19").text(totaldiabecacapa.toFixed(2));
		$("#totmh_19").text(totalhorabecacapa.toFixed(2));

		// OTROS
		var otros1 = $("#otros0_0").text() === "" || $("#otros0_0").text() === null ? 0 : parseFloat($("#otros0_0").text()); // gerente
		var otros2 = $("#otros1_0").text() === "" || $("#otros1_0").text() === null ? 0 : parseFloat($("#otros1_0").text()); // adm
		var otros3 = $("#otros2_0").text() === "" || $("#otros2_0").text() === null ? 0 : parseFloat($("#otros2_0").text()); // operador
		var otros4 = $("#otros3_0").text() === "" || $("#otros3_0").text() === null ? 0 : parseFloat($("#otros3_0").text()); // operador 2
		var otros5 = $("#otros4_0").text() === "" || $("#otros4_0").text() === null ? 0 : parseFloat($("#otros4_0").text()); // ayudante

		otros1 = cantidad1 * 7.75;
		otros2 = cantidad2 * 7.75;
		otros3 = cantidad3 * 7.75;
		otros4 = cantidad4 * 7.75;
		otros5 = cantidad5 * 7.75;

		$("#otros0_0").text(otros1.toFixed(2));
		$("#otros1_0").text(otros2.toFixed(2));
		$("#otros2_0").text(otros3.toFixed(2));
		$("#otros3_0").text(otros4.toFixed(2));
		$("#otros4_0").text(otros5.toFixed(2));

		var totalotros       = otros1 + otros2 + otros3 + otros4 + otros5;
		var totalSemanaotros = (totalotros * 12) / 52;
		var totaldiaotros    = totalSemanaotros / 5;
		var totalhoraotros   = totaldiaotros / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_20").text(totalotros.toFixed(2));
		$("#totmsem_20").text(totalSemanaotros.toFixed(2));
		$("#totmdia_20").text(totaldiaotros.toFixed(2));
		$("#totmh_20").text(totalhoraotros.toFixed(2));

		//Total Indirectos

		var totalgIND      =totauni1 +habitacione1+ utile1+gmedico1+hcm1+becacapa1+otros1;
		var totaladmIND    = totauni2+habitacione2+utile2+gmedico2+hcm2+becacapa2+otros2;
		var totalopeIND    = totauni3 +habitacione3+utile3+gmedico3+hcm3+becacapa3+otros3;
		var totalope2IND   = totauni4 +habitacione4+utile4+gmedico4+hcm4+becacapa4+otros4;
		var totalayuIND    = totauni5 +habitacione5+utile5+gmedico5+hcm5+becacapa5+otros5;
		var totalmensualIND= totalunif +totalhabitacione+totalutile+totalgmedico+totalhcm+totalbecacapa+totalotros;
		var totalsemaIND   = totalSemanaunif +totalSemanahabitacione+totalSemanautile+totalSemanagmedico+totalSemanahcm+totalSemanabecacapa+totalSemanaotros
		var totaldiaIND    = totaldiaunif +totaldiahabitacione+totaldiautile+totaldiagmedico+totaldiahcm+totaldiabecacapa+totaldiaotros
		var totalhoraIND   = totalhorasunif +totalhorahabitacione+totalhorautile+totalhoragmedico+totalhorahcm+totalhorabecacapa+totalhoraotros

		$("#totaind_0").text(totalgIND.toFixed(2));
		$("#totaind_1").text(totaladmIND.toFixed(2));
		$("#totaind_2").text(totalopeIND.toFixed(2));
		$("#totaind_3").text(totalope2IND.toFixed(2));
		$("#totaind_4").text(totalayuIND.toFixed(2));
		$("#totaind_5").text(totalmensualIND.toFixed(2));
		$("#totaind_6").text(totalsemaIND.toFixed(2));
		$("#totaind_7").text(totaldiaIND.toFixed(2));
		$("#totaind_8").text(totalhoraIND.toFixed(2));

		//TOTAL GENERAL
		var totalgGENERAL       = totalg       +totalg1      +totalgbene      +totalgaporte      +totalgIND      ;
		var totaladmGENERAL     = totaladm     +totaladm1    +totaladmbene    +totaladmaporte    +totaladmIND    ;
		var totalopeGENERAL     = totalope     +totalope1    +totalopebene    +totalopeaporte    +totalopeIND    ;
		var totalope2GENERAL    = totalope2    +totalope21   +totalope2bene   +totalope2aporte   +totalope2IND   ;
		var totalayuGENERAL     = totalayu     +totalayu1    +totalayubene    +totalayuaporte    +totalayuIND    ;
		var totalmensualGENERAL = totalmensual +totalmensual1+totalmensualbene+totalmensualaporte+totalmensualIND;
		var totalsemaGENERAL    = totalsema    +totalsema1   +totalsemabene   +totalsemaaporte   +totalsemaIND   ;
		var totaldiaGENERAL     = totaldia     +totaldia1    +totaldiabene    +totaldiaaporte    +totaldiaIND    ;
		var totalhoraGENERAL    = totalhora    +totalhora1   +totalhorabene   +totalhoraaporte   +totalhoraIND   ;

		$("#totageneral_0").text(totalgGENERAL.toFixed(2));
		$("#totageneral_1").text(totaladmGENERAL.toFixed(2));
		$("#totageneral_2").text(totalopeGENERAL.toFixed(2));
		$("#totageneral_3").text(totalope2GENERAL.toFixed(2));
		$("#totageneral_4").text(totalayuGENERAL.toFixed(2));
		$("#totageneral_5").text(totalmensualGENERAL.toFixed(2));
		$("#totageneral_6").text(totalsemaGENERAL.toFixed(2));
		$("#totageneral_7").text(totaldiaGENERAL.toFixed(2));
		$("#totageneral_8").text(totalhoraGENERAL.toFixed(2));

		totalizarMO();

	}
	function totalizarMO(){
		premisas(0);
		
		var sueldo1 =0;var cantidad1 =0;var boni1 =0;var domferi1 =0;var cticket1 =0;var transporte1 =0;var vacaciones1 =0;var bonovacacional1 =0;var ferivaca1 =0;var util1 =0;var antiguedad1 =0;var habitacione1 =0;var utile1 =0;var gmedico1 =0;var hcm1 =0;var becacapa1 =0;var otros1 =0;
		var sueldo2 =0;var cantidad2 =0;var boni2 =0;var domferi2 =0;var cticket2 =0;var transporte2 =0;var vacaciones2 =0;var bonovacacional2 =0;var ferivaca2 =0;var util2 =0;var antiguedad2 =0;var habitacione2 =0;var utile2 =0;var gmedico2 =0;var hcm2 =0;var becacapa2 =0;var otros2 =0;
		var sueldo3 =0;var cantidad3 =0;var boni3 =0;var domferi3 =0;var cticket3 =0;var transporte3 =0;var vacaciones3 =0;var bonovacacional3 =0;var ferivaca3 =0;var util3 =0;var antiguedad3 =0;var habitacione3 =0;var utile3 =0;var gmedico3 =0;var hcm3 =0;var becacapa3 =0;var otros3 =0;
		var sueldo4 =0;var cantidad4 =0;var boni4 =0;var domferi4 =0;var cticket4 =0;var transporte4 =0;var vacaciones4 =0;var bonovacacional4 =0;var ferivaca4 =0;var util4 =0;var antiguedad4 =0;var habitacione4 =0;var utile4 =0;var gmedico4 =0;var hcm4 =0;var becacapa4 =0;var otros4 =0;
		var sueldo5 =0;var cantidad5 =0;var boni5 =0;var domferi5 =0;var cticket5 =0;var transporte5 =0;var vacaciones5 =0;var bonovacacional5 =0;var ferivaca5 =0;var util5 =0;var antiguedad5 =0;var habitacione5 =0;var utile5 =0;var gmedico5 =0;var hcm5 =0;var becacapa5 =0;var otros5 =0;

		$("input[id^='sueldob0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sueldo1 += valor;
			}
		});
		$("input[id^='sueldob1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sueldo2 += valor;
			}
		});
		$("input[id^='sueldob2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sueldo3 += valor;
			}
		});
		$("input[id^='sueldob3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sueldo4 += valor;
			}
		});
		$("input[id^='sueldob4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				sueldo5 += valor;
			}
		});
		// Sumar el total de las cantidades
		$("input[id^='cantidad0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cantidad1 += valor;
			}
		});
		$("input[id^='cantidad1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cantidad2 += valor;
			}
		});
		$("input[id^='cantidad2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cantidad3 += valor;
			}
		});
		$("input[id^='cantidad3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cantidad4 += valor;
			}
		});
		$("input[id^='cantidad4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cantidad5 += valor;
			}
		});
		
		// Sumar el total de las cantidades
		var totalCantidad = cantidad1 + cantidad2 + cantidad3 + cantidad4 + cantidad5;
		$("#cantmes").text(totalCantidad);

		// SUELDO TOTAL
		// Cálculos de total de sueldo * cantidad
		var totalSueldo1 = sueldo1 * cantidad1;
		var totalSueldo2 = sueldo2 * cantidad2;
		var totalSueldo3 = sueldo3 * cantidad3;
		var totalSueldo4 = sueldo4 * cantidad4;
		var totalSueldo5 = sueldo5 * cantidad5;

		// Mostrar el total en los elementos correspondientes
		$("#totasb0_0").text(totalSueldo1.toFixed(2));
		$("#totasb1_0").text(totalSueldo2.toFixed(2));
		$("#totasb2_0").text(totalSueldo3.toFixed(2));
		$("#totasb3_0").text(totalSueldo4.toFixed(2));
		$("#totasb4_0").text(totalSueldo5.toFixed(2));

		var totalSueldoSB = totalSueldo1 + totalSueldo2 + totalSueldo3 + totalSueldo4 + totalSueldo5;
		var totalSemanaSB = (totalSueldoSB*12)/52;
		var totaldiaSB    = (totalSemanaSB/5);
		var totalhoraSB   = (totaldiaSB/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_0").text(totalSueldoSB.toFixed(2));
		$("#totmsem_0").text(totalSemanaSB.toFixed(2));
		$("#totmdia_0").text(totaldiaSB.toFixed(2));
		$("#totmh_0").text(totalhoraSB.toFixed(2));

		$("input[id^='bonifextras0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				boni1 += valor;
			}
		});
		$("input[id^='bonifextras1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				boni2 += valor;
			}
		});
		$("input[id^='bonifextras2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				boni3 += valor;
			}
		});
		$("input[id^='bonifextras3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				boni4 += valor;
			}
		});
		$("input[id^='bonifextras4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				boni5 += valor;
			}
		});
		var totalBONI = boni1 + boni2 + boni3 + boni4 + boni5;
		var totalSemanaBONI = (totalBONI*12)/52;
		var totaldiaBONI = (totalSemanaBONI/5);
		var totalhoraBONI = (totaldiaBONI/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_1").text(totalBONI.toFixed(2));
		$("#totmsem_1").text(totalSemanaBONI.toFixed(2));
		$("#totmdia_1").text(totaldiaBONI.toFixed(2));
		$("#totmh_1").text(totalhoraBONI.toFixed(2));

		$("input[id^='domferi0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				domferi1 += valor;
			}
		});
		$("input[id^='domferi1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)){
				domferi2 += valor;
			}
		});
		$("input[id^='domferi2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)){
				domferi3 += valor;
			}
		});
		$("input[id^='domferi3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				domferi4 += valor;
			}
		});
		$("input[id^='domferi4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				domferi5 += valor;
			}
		});

		var totalDF = domferi1 + domferi2 + domferi3 + domferi4 + domferi5;
		var totalSemanaDF = (totalDF*12)/52;
		var totaldiaDF = (totalSemanaDF/5);
		var totalhoraDF = (totaldiaDF/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_2").text(totalDF.toFixed(2));
		$("#totmsem_2").text(totalSemanaDF.toFixed(2));
		$("#totmdia_2").text(totaldiaDF.toFixed(2));
		$("#totmh_2").text(totalhoraDF.toFixed(2));

		//TOTAL SALARIO 
		var totalg      = totalSueldo1+boni1+domferi1
		var totaladm    =totalSueldo2+boni2+domferi2
		var totalope    =totalSueldo3+boni3+domferi3
		var totalope2   =totalSueldo4+boni4+domferi4
		var totalayu    =totalSueldo5+boni5+domferi5
		var totalmensual=totalSueldoSB+totalBONI+totalDF
		var totalsema   =totalSemanaSB+totalSemanaBONI+totalSemanaDF
		var totaldia    = totaldiaSB+totaldiaBONI+totaldiaDF
		var totalhora   =totalhoraSB+totalhoraBONI+totalhoraDF

		$("#totasalario_0").text(totalg.toFixed(2));
		$("#totasalario_1").text(totaladm.toFixed(2));
		$("#totasalario_2").text(totalope.toFixed(2));
		$("#totasalario_3").text(totalope2.toFixed(2));
		$("#totasalario_4").text(totalayu.toFixed(2));
		$("#totasalario_5").text(totalmensual.toFixed(2));
		$("#totasalario_6").text(totalsema.toFixed(2));
		$("#totasalario_7").text(totaldia.toFixed(2));
		$("#totasalario_8").text(totalhora.toFixed(2));
		//CESTATIKE
		$("input[id^='cticket0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cticket1 += valor;
			}
		});
		$("input[id^='cticket1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cticket2 += valor;
			}
		});
		$("input[id^='cticket2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cticket3 += valor;
			}
		});
		$("input[id^='cticket3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cticket4 += valor;
			}
		});
		$("input[id^='cticket4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				cticket5 += valor;
			}
		});

		cticket1=cantidad1*cticket1;
		cticket2=cantidad2*cticket2;
		cticket3=cantidad3*cticket3;
		cticket4=cantidad4*cticket4;
		cticket5=cantidad5*cticket5;

		var totalcticket      = cticket1 + cticket2 + cticket3 + cticket4 + cticket5;
		var totalSemanaticket = (totalcticket*12)/52;
		var totaldiaticket    = (totalSemanaticket/5);
		var totalhoraticket   = (totaldiaticket/8);

		// Mostrar el total en los elementos correspondientes
		$("#totames_3").text(totalcticket.toFixed(2));
		$("#totmsem_3").text(totalSemanaticket.toFixed(2));
		$("#totmdia_3").text(totaldiaticket.toFixed(2));
		$("#totmh_3").text(totalhoraticket.toFixed(2));

		//TRANSPORTE
		$("input[id^='transporte0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				transporte1 += valor;
			}
		});
		$("input[id^='transporte1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				transporte2 += valor;
			}
		});
		$("input[id^='transporte2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				transporte3 += valor;
			}
		});
		$("input[id^='transporte3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				transporte4 += valor;
			}
		});
		$("input[id^='transporte4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				transporte5 += valor;
			}
		});

		transporte1 = cantidad1 * transporte1;
		transporte2 = cantidad2 * transporte2;
		transporte3 = cantidad3 * transporte3;
		transporte4 = cantidad4 * transporte4;
		transporte5 = cantidad5 * transporte5;

		var totaltransporte       = transporte1 + transporte2 + transporte3 + transporte4 + transporte5;
		var totalSemanatransporte = (totaltransporte * 12) / 52;
		var totaldiatransporte    = totalSemanatransporte / 5;
		var totalhoratransporte   = totaldiatransporte / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_4").text(totaltransporte.toFixed(2));
		$("#totmsem_4").text(totalSemanatransporte.toFixed(2));
		$("#totmdia_4").text(totaldiatransporte.toFixed(2));
		$("#totmh_4").text(totalhoratransporte.toFixed(2));
		//TOTAL NO SALARIAL

		var totalg1      = cticket1+transporte1;
		var totaladm1    =cticket2+transporte2;
		var totalope1    =cticket3+transporte3;
		var totalope21   =cticket4+transporte4;
		var totalayu1    =cticket5+transporte5;
		var totalmensual1=totalcticket+totaltransporte;
		var totalsema1   =totalSemanaticket+totalSemanatransporte;
		var totaldia1    = totaldiaticket+totaldiatransporte
		var totalhora1   =totalhoraticket+totalhoratransporte

		$("#totanosalario_0").text(totalg1.toFixed(2));
		$("#totanosalario_1").text(totaladm1.toFixed(2));
		$("#totanosalario_2").text(totalope1.toFixed(2));
		$("#totanosalario_3").text(totalope21.toFixed(2));
		$("#totanosalario_4").text(totalayu1.toFixed(2));
		$("#totanosalario_5").text(totalmensual1.toFixed(2));
		$("#totanosalario_6").text(totalsema1.toFixed(2));
		$("#totansalario_7").text(totaldia1.toFixed(2));
		$("#totanosalario_8").text(totalhora1.toFixed(2));

		//TOTAL ASIGNACION DIRECTA
		var asigtotalg      = totalg + totalg1;
		var asigtotaladm    = totaladm +totaladm1;
		var asigtotalope    = totalope +totalope1;
		var asigtotalope2   = totalope2 +totalope21;
		var asigtotalayu    = totalayu + totalayu1;
		var asigtotalmensual= totalmensual+totalmensual1;
		var asigtotalsema   = totalsema+totalsema1;
		var asigtotaldia    = totaldia+totaldia1;
		var asigtotalhora   = totalhora+totalhora1;

		$("#totaasigdirec_0").text(asigtotalg.toFixed(2));
		$("#totaasigdirec_1").text(asigtotaladm.toFixed(2));
		$("#totaasigdirec_2").text(asigtotalope.toFixed(2));
		$("#totaasigdirec_3").text(asigtotalope2.toFixed(2));
		$("#totaasigdirec_4").text(asigtotalayu.toFixed(2));
		$("#totaasigdirec_5").text(asigtotalmensual.toFixed(2));
		$("#totaasigdirec_6").text(asigtotalsema.toFixed(2));
		$("#totaasigdirec_7").text(asigtotaldia.toFixed(2));
		$("#totaasigdirec_8").text(asigtotalhora.toFixed(2));
		//VACACIONES
		$("input[id^='vacaciones0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				vacaciones1 += valor;
			}
		});
		$("input[id^='vacaciones1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				vacaciones2 += valor;
			}
		});
		$("input[id^='vacaciones2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				vacaciones3 += valor;
			}
		});
		$("input[id^='vacaciones3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				vacaciones4 += valor;
			}
		});
		$("input[id^='vacaciones4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				vacaciones5 += valor;
			}
		});

		var vaca = parseFloat($("#vacames_0").val().replace(',', '.'));//doniel
		if (isNaN(vaca)) vaca = 0; 

		vacaciones1 = (totalSueldo1/30)*vaca;
		vacaciones2 = (totalSueldo2/30)*vaca;
		vacaciones3 = (totalSueldo3/30)*vaca;
		vacaciones4 = (totalSueldo4/30)*vaca;
		vacaciones5 = (totalSueldo5/30)*vaca;

		var totalvacaciones       = vacaciones1 + vacaciones2 + vacaciones3 + vacaciones4 + vacaciones5;
		var totalSemanavacaciones = (totalvacaciones * 12) / 52;
		var totaldiavacaciones    = totalSemanavacaciones / 5;
		var totalhoravacaciones   = totaldiavacaciones / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_5").text(totalvacaciones.toFixed(2));
		$("#totmsem_5").text(totalSemanavacaciones.toFixed(2));
		$("#totmdia_5").text(totaldiavacaciones.toFixed(2));
		$("#totmh_5").text(totalhoravacaciones.toFixed(2));

		// BONO VACACIONAL
		$("input[id^='bonovacacional0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				bonovacacional1 += valor;
			}
		});
		$("input[id^='bonovacacional1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				bonovacacional2 += valor;
			}
		});
		$("input[id^='bonovacacional2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				bonovacacional3 += valor;
			}
		});
		$("input[id^='bonovacacional3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				bonovacacional4 += valor;
			}
		});
		$("input[id^='bonovacacional4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				bonovacacional5 += valor;
			}
		});

		bonovacacional1 = (totalSueldo1 / 30) * vaca;
		bonovacacional2 = (totalSueldo2 / 30) * vaca;
		bonovacacional3 = (totalSueldo3 / 30) * vaca;
		bonovacacional4 = (totalSueldo4 / 30) * vaca;
		bonovacacional5 = (totalSueldo5 / 30) * vaca;
		// Calcular el total de bono vacacional
		var totalbonovacacional       = bonovacacional1 + bonovacacional2 + bonovacacional3 + bonovacacional4 + bonovacacional5;
		var totalSemanabonovacacional = (totalbonovacacional * 12) / 52;
		var totaldiabonovacacional    = totalSemanabonovacacional / 5;
		var totalhorabonovacacional   = totaldiabonovacacional / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_6").text(totalbonovacacional.toFixed(2));
		$("#totmsem_6").text(totalSemanabonovacacional.toFixed(2));
		$("#totmdia_6").text(totaldiabonovacacional.toFixed(2));
		$("#totmh_6").text(totalhorabonovacacional.toFixed(2));

		// FERI VACACIONAL
		$("input[id^='ferivaca0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				ferivaca1 += valor;
			}
		});
		$("input[id^='ferivaca1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				ferivaca2 += valor;
			}
		});
		$("input[id^='ferivaca2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				ferivaca3 += valor;
			}
		});
		$("input[id^='ferivaca3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				ferivaca4 += valor;
			}
		});
		$("input[id^='ferivaca4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				ferivaca5 += valor;
			}
		});

		ferivaca1 = (totalSueldo1 * 0.1);
		ferivaca2 = (totalSueldo2 * 0.1);
		ferivaca3 = (totalSueldo3 * 0.1);
		ferivaca4 = (totalSueldo4 * 0.1);
		ferivaca5 = (totalSueldo5 * 0.1);

		// Calcular el total de ferivaca
		var totalferivaca       = ferivaca1 + ferivaca2 + ferivaca3 + ferivaca4 + ferivaca5;
		var totalSemanaferivaca = (totalferivaca * 12) / 52;
		var totaldiaferivaca    = totalSemanaferivaca / 5;
		var totalhorasferivaca  = totaldiaferivaca / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_7").text(totalferivaca.toFixed(2));
		$("#totmsem_7").text(totalSemanaferivaca.toFixed(2));
		$("#totmdia_7").text(totaldiaferivaca.toFixed(2));
		$("#totmh_7").text(totalhorasferivaca.toFixed(2));
		// UTILIDADES
		$("input[id^='util0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				util1 += valor;
			}
		});
		$("input[id^='util1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				util2 += valor;
			}
		});
		$("input[id^='util2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				util3 += valor;
			}
		});
		$("input[id^='util3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				util4 += valor;
			}
		});
		$("input[id^='util4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				util5 += valor;
			}
		});

		// var utilidames = parseFloat($("#utilidames").val().replace(',', '.'));
		var utilidames = parseFloat($("#utilidames_0").val().replace(',', '.'));//donie;

		if (isNaN(utilidames)) utilidames = 0; 

		util1 = (totalg * utilidames)/30;
		util2 = (totaladm * utilidames)/30;
		util3 = (totalope * utilidames)/30;
		util4 = (totalope2 * utilidames)/30;
		util5 = (totalayu * utilidames)/30;

		// Calcular el total de util
		var totalutil       = util1 + util2 + util3 + util4 + util5;
		var totalSemanautil = (totalutil * 12) / 52;
		var totaldiautil    = totalSemanautil / 5;
		var totalhorasutil  = totaldiautil / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_8").text(totalutil.toFixed(2));
		$("#totmsem_8").text(totalSemanautil.toFixed(2));
		$("#totmdia_8").text(totaldiautil.toFixed(2));
		$("#totmh_8").text(totalhorasutil.toFixed(2));
		// ANTIGUEDAD
		$("input[id^='antiguedad0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				antiguedad1 += valor;
			}
		});
		$("input[id^='antiguedad1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				antiguedad2 += valor;
			}
		});
		$("input[id^='antiguedad2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				antiguedad3 += valor;
			}
		});
		$("input[id^='antiguedad3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				antiguedad4 += valor;
			}
		});
		$("input[id^='antiguedad4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				antiguedad5 += valor;
			}
		});

		var antiguedadmes = parseFloat($("#antiguedadmes_0").val().replace(',', '.'));//doniel

		if (isNaN(antiguedadmes)) antiguedadmes = 0; 

		antiguedad1 = (totalg + vacaciones1+util1)*antiguedadmes/30;
		antiguedad2 = (totaladm + vacaciones2+util2)*antiguedadmes/30;
		antiguedad3 = (totalope + vacaciones3+util3)*antiguedadmes/30;
		antiguedad4 = (totalope2 + vacaciones4+util4)*antiguedadmes/30;
		antiguedad5 = (totalayu + vacaciones5+util5)*antiguedadmes/30;

		// Calcular el total de antiguedad
		var totalantiguedad       = antiguedad1 + antiguedad2 + antiguedad3 + antiguedad4 + antiguedad5;
		var totalSemanaantiguedad = (totalantiguedad * 12) / 52;
		var totaldiaantiguedad    = totalSemanaantiguedad / 5;
		var totalhorasantiguedad  = totaldiaantiguedad / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_9").text(totalantiguedad.toFixed(2));
		$("#totmsem_9").text(totalSemanaantiguedad.toFixed(2));
		$("#totmdia_9").text(totaldiaantiguedad.toFixed(2));
		$("#totmh_9").text(totalhorasantiguedad.toFixed(2));

		//TOTAL BENEFICIOS

		var totalgbene      = vacaciones1+bonovacacional1+ferivaca1+util1+antiguedad1;
		var totaladmbene    =vacaciones2+bonovacacional2+ferivaca2+util2+antiguedad2;
		var totalopebene    =vacaciones3+bonovacacional3+ferivaca3+util3+antiguedad3;
		var totalope2bene   =vacaciones4+bonovacacional4+ferivaca4+util4+antiguedad4;
		var totalayubene    =vacaciones5+bonovacacional5+ferivaca5+util5+antiguedad5;
		var totalmensualbene=totalvacaciones+totalbonovacacional+totalferivaca+totalutil+totalantiguedad;
		var totalsemabene   =totalSemanavacaciones+totalSemanabonovacacional+totalSemanaferivaca+totalSemanautil+totalSemanaantiguedad;
		var totaldiabene    = totaldiavacaciones+totaldiabonovacacional+totaldiaferivaca+totaldiautil+totaldiaantiguedad;
		var totalhorabene   =totalhoravacaciones+totalhorabonovacacional+totalhorasferivaca+totalhorasutil+totalhorasantiguedad

		$("#totalbeneficio_0").text(totalgbene.toFixed(2));
		$("#totalbeneficio_1").text(totaladmbene.toFixed(2));
		$("#totalbeneficio_2").text(totalopebene.toFixed(2));
		$("#totalbeneficio_3").text(totalope2bene.toFixed(2));
		$("#totalbeneficio_4").text(totalayubene.toFixed(2));
		$("#totalbeneficio_5").text(totalmensualbene.toFixed(2));
		$("#totalbeneficio_6").text(totalsemabene.toFixed(2));
		$("#totalbeneficio_7").text(totaldiabene.toFixed(2));
		$("#totalbeneficio_8").text(totalhorabene.toFixed(2));
		// SSO
		var ssom = parseFloat($("#sso_0").val().replace(',', '.'));//doniel;

		if (isNaN(ssom)) ssom = 0; 
		var sueldmm = parseFloat($("#sueldmm_0").val().replace(',', '.'));//doniel
		if (isNaN(sueldmm)) sueldmm = 0; 

		sso1 = ssom*sueldmm/100;
		sso2 = ssom*sueldmm/100;
		sso3 = ssom*sueldmm/100;
		sso4 = ssom*sueldmm/100;
		sso5 = ssom*sueldmm/100;

		$("#sso0_0").text(sso1.toFixed(2));
		$("#sso1_0").text(sso2.toFixed(2));
		$("#sso2_0").text(sso3.toFixed(2));
		$("#sso3_0").text(sso4.toFixed(2));
		$("#sso4_0").text(sso5.toFixed(2));

		// Calcular el total de sso
		var totalsso       = sso1 + sso2 + sso3 + sso4 + sso5;
		var totalSemanasso = (totalsso * 12) / 52;
		var totaldiasso    = totalSemanasso / 5;
		var totalhorassso  = totaldiasso / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_10").text(totalsso.toFixed(2));
		$("#totmsem_10").text(totalSemanasso.toFixed(2));
		$("#totmdia_10").text(totaldiasso.toFixed(2));
		$("#totmh_10").text(totalhorassso.toFixed(2));

		// Paro forzoso
		var parof = parseFloat($("#parof_0").val().replace(',', '.'));//doniel

		if (isNaN(parof)) parof = 0; 
		pforzoso1 = parof*sueldmm/100;
		pforzoso2 = parof*sueldmm/100;
		pforzoso3 = parof*sueldmm/100;
		pforzoso4 = parof*sueldmm/100;
		pforzoso5 = parof*sueldmm/100;

		$("#pforzoso0_0").text(pforzoso1.toFixed(2));
		$("#pforzoso1_0").text(pforzoso2.toFixed(2));
		$("#pforzoso2_0").text(pforzoso3.toFixed(2));
		$("#pforzoso3_0").text(pforzoso4.toFixed(2));
		$("#pforzoso4_0").text(pforzoso5.toFixed(2));

		// Calcular el total de sso
		var totalpforzoso       = pforzoso1 + pforzoso2 + pforzoso3 + pforzoso4 + pforzoso5;
		var totalSemanapforzoso = (totalpforzoso * 12) / 52;
		var totaldiapforzoso    = totalSemanapforzoso / 5;
		var totalhoraspforzoso  = totaldiapforzoso / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_11").text(totalpforzoso.toFixed(2));
		$("#totmsem_11").text(totalSemanapforzoso.toFixed(2));
		$("#totmdia_11").text(totaldiapforzoso.toFixed(2));
		$("#totmh_11").text(totalhoraspforzoso.toFixed(2));

		//faov
		var faov = parseFloat($("#faov_0").val().replace(',', '.'));//doniel

		if (isNaN(faov)) faov = 0; 
	
		faov1 = (totalg *faov)/100;
		faov2 = (totaladm *faov)/100;
		faov3 = (totalope *faov)/100;
		faov4 = (totalope2 *faov)/100;
		faov5 = (totalayu *faov)/100;

		$("#faov0_0").text(faov1.toFixed(2));
		$("#faov1_0").text(faov2.toFixed(2));
		$("#faov2_0").text(faov3.toFixed(2));
		$("#faov3_0").text(faov4.toFixed(2));
		$("#faov4_0").text(faov5.toFixed(2));

		// Calcular el total de sso
		var totalfaov       = faov1 + faov2 + faov3 + faov4 + faov5;
		var totalSemanafaov = (totalfaov * 12) / 52;
		var totaldiafaov    = totalSemanafaov / 5;
		var totalhorasfaov  = totaldiafaov / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_12").text(totalfaov.toFixed(2));
		$("#totmsem_12").text(totalSemanafaov.toFixed(2));
		$("#totmdia_12").text(totaldiafaov.toFixed(2));
		$("#totmh_12").text(totalhorasfaov.toFixed(2));

		//INCES
		var inces = parseFloat($("#inces_0").val().replace(',', '.'));//doniel
		if (isNaN(inces)) inces = 0; 
		
		inces1 = (totalg *inces)/100;
		inces2 = (totaladm *inces)/100;
		inces3 = (totalope *inces)/100;
		inces4 = (totalope2 *inces)/100;
		inces5 = (totalayu *inces)/100;

		$("#ince0_0").text(inces1.toFixed(2));
		$("#ince1_0").text(inces2.toFixed(2));
		$("#ince2_0").text(inces3.toFixed(2));
		$("#ince3_0").text(inces4.toFixed(2));
		$("#ince4_0").text(inces5.toFixed(2));

		// Calcular el total de sso
		var totalinces       = inces1 + inces2 + inces3 + inces4 + inces5;
		var totalSemanainces = (totalinces * 12) / 52;
		var totaldiainces    = totalSemanainces / 5;
		var totalhorasinces  = totaldiainces / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_13").text(totalinces.toFixed(2));
		$("#totmsem_13").text(totalSemanainces.toFixed(2));
		$("#totmdia_13").text(totaldiainces.toFixed(2));
		$("#totmh_13").text(totalhorasinces.toFixed(2));

		//TOTAL APORTES
		var totalgaporte      = sso1+pforzoso1+faov1+inces1;
		var totaladmaporte    =sso2+pforzoso2+faov2+inces2;
		var totalopeaporte    =sso3+pforzoso3+faov3+inces3;
		var totalope2aporte   =sso4+pforzoso4+faov4+inces4;
		var totalayuaporte    =sso5+pforzoso5+faov5+inces5;
		var totalmensualaporte=totalsso+totalpforzoso+totalfaov+totalinces;
		var totalsemaaporte   =totalSemanasso+totalSemanapforzoso+totalSemanafaov+totalSemanainces;
		var totaldiaaporte    = totaldiasso+totaldiapforzoso+totaldiafaov+totaldiainces;
		var totalhoraaporte   =totalhorassso+totalhoraspforzoso+totalhorasfaov+totalhorasinces;

		$("#totaaportes_0").text(totalgaporte.toFixed(2));
		$("#totaaportes_1").text(totaladmaporte.toFixed(2));
		$("#totaaportes_2").text(totalopeaporte.toFixed(2));
		$("#totaaportes_3").text(totalope2aporte.toFixed(2));
		$("#totaaportes_4").text(totalayuaporte.toFixed(2));
		$("#totaaportes_5").text(totalmensualaporte.toFixed(2));
		$("#totaaportes_6").text(totalsemaaporte.toFixed(2));
		$("#totaaportes_7").text(totaldiaaporte.toFixed(2));
		$("#totaaportes_8").text(totalhoraaporte.toFixed(2));

		//Total MO+Benef+Aport

		var totalgMOBEAP       = asigtotalg +totalgbene+ totalgaporte
		var totaladmMOBEAP     = asigtotaladm+totaladmbene+totaladmaporte
		var totalopeMOBEAP     = asigtotalope +totalopebene+totalopeaporte
		var totalope2MOBEAP    = asigtotalope2 +totalope2bene+totalope2aporte
		var totalayuMOBEAP     = asigtotalayu +totalayubene+totalayuaporte
		var totalmensualMOBEAP = asigtotalmensual +totalmensualbene+totalmensualaporte
		var totalsemaMOBEAP    = asigtotalsema +totalsemabene+totalsemaaporte
		var totaldiaMOBEAP     = asigtotaldia +totaldiabene+totaldiaaporte
		var totalhoraMOBEAP    = asigtotalhora +totalhorabene+totalhoraaporte

		$("#totavarias_0").text(totalgMOBEAP.toFixed(2));
		$("#totavarias_1").text(totaladmMOBEAP.toFixed(2));
		$("#totavarias_2").text(totalopeMOBEAP.toFixed(2));
		$("#totavarias_3").text(totalope2MOBEAP.toFixed(2));
		$("#totavarias_4").text(totalayuMOBEAP.toFixed(2));
		$("#totavarias_5").text(totalmensualMOBEAP.toFixed(2));
		$("#totavarias_6").text(totalsemaMOBEAP.toFixed(2));
		$("#totavarias_7").text(totaldiaMOBEAP.toFixed(2));
		$("#totavarias_8").text(totalhoraMOBEAP.toFixed(2));
		//DOTACIONESS UNIFORME 
		var unif1 = <?php echo json_encode($this->datasis->dameval("SELECT totalger FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif2 = <?php echo json_encode($this->datasis->dameval("SELECT adm FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif3 = <?php echo json_encode($this->datasis->dameval("SELECT operador FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif4 = <?php echo json_encode($this->datasis->dameval("SELECT operador1 FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;
		var unif5 = <?php echo json_encode($this->datasis->dameval("SELECT ayudante FROM uniformes ORDER BY id DESC LIMIT 1")); ?>;


		unif1 = parseFloat(unif1); 
		unif2 = parseFloat(unif2); 
		unif3 = parseFloat(unif3); 
		unif4 = parseFloat(unif4); 
		unif5 = parseFloat(unif5); 

		//calculo uniformes 
		var totauni1 = unif1/12
		var totauni2 = unif2/12
		var totauni3 = unif3/12
		var totauni4 = unif4/12
		var totauni5 = unif5/12

		var totalunif       = totauni1 + totauni2 + totauni3 + totauni4 + totauni5;
		var totalSemanaunif = (totalunif * 12) / 52;
		var totaldiaunif    = totalSemanaunif / 5;
		var totalhorasunif  = totaldiaunif / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_14").text(totalunif.toFixed(2));
		$("#totmsem_14").text(totalSemanaunif.toFixed(2));
		$("#totmdia_14").text(totaldiaunif.toFixed(2));
		$("#totmh_14").text(totalhorasunif.toFixed(2));
		//HABITACIONES

		$("input[id^='habitacione0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				habitacione1 += valor;
			}
		});
		$("input[id^='habitacione1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				habitacione2 += valor;
			}
		});
		$("input[id^='habitacione2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				habitacione3 += valor;
			}
		});
		$("input[id^='habitacione3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				habitacione4 += valor;
			}
		});
		$("input[id^='habitacione4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				habitacione5 += valor;
			}
		});
		var totalhabitacione       = habitacione1 + habitacione2 + habitacione3 + habitacione4 + habitacione5;
		var totalSemanahabitacione = (totalhabitacione * 12) / 52;
		var totaldiahabitacione    = totalSemanahabitacione / 5;
		var totalhorahabitacione   = totaldiahabitacione / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_15").text(totalhabitacione.toFixed(2));
		$("#totmsem_15").text(totalSemanahabitacione.toFixed(2));
		$("#totmdia_15").text(totaldiahabitacione.toFixed(2));
		$("#totmh_15").text(totalhorahabitacione.toFixed(2));
		// UTIL
		$("input[id^='utile0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				utile1 += valor;
			}
		});
		$("input[id^='utile1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				utile2 += valor;
			}
		});
		$("input[id^='utile2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				utile3 += valor;
			}
		});
		$("input[id^='utile3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				utile4 += valor;
			}
		});
		$("input[id^='utile4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				utile5 += valor;
			}
		});
		var totalutile       = utile1 + utile2 + utile3 + utile4 + utile5;
		var totalSemanautile = (totalutile * 12) / 52;
		var totaldiautile    = totalSemanautile / 5;
		var totalhorautile   = totaldiautile / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_16").text(totalutile.toFixed(2));
		$("#totmsem_16").text(totalSemanautile.toFixed(2));
		$("#totmdia_16").text(totaldiautile.toFixed(2));
		$("#totmh_16").text(totalhorautile.toFixed(2));
		// GMEDICO
		$("input[id^='gmedico0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				gmedico1 += valor;
			}
		});
		$("input[id^='gmedico1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				gmedico2 += valor;
			}
		});
		$("input[id^='gmedico2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				gmedico3 += valor;
			}
		});
		$("input[id^='gmedico3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				gmedico4 += valor;
			}
		});
		$("input[id^='gmedico4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				gmedico5 += valor;
			}
		});
		gmedico1 =cantidad1*2.5;
		gmedico2 =cantidad2*2.5;
		gmedico3 =cantidad3*2.5;
		gmedico4 =cantidad4*2.5;
		gmedico5 =cantidad5*2.5;

		var totalgmedico       = gmedico1 + gmedico2 + gmedico3 + gmedico4 + gmedico5;
		var totalSemanagmedico = (totalgmedico * 12) / 52;
		var totaldiagmedico    = totalSemanagmedico / 5;
		var totalhoragmedico   = totaldiagmedico / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_17").text(totalgmedico.toFixed(2));
		$("#totmsem_17").text(totalSemanagmedico.toFixed(2));
		$("#totmdia_17").text(totaldiagmedico.toFixed(2));
		$("#totmh_17").text(totalhoragmedico.toFixed(2));
		// HCM
		$("input[id^='hcm0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				hcm1 += valor;
			}
		});
		$("input[id^='hcm1_0']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				hcm2 += valor;
			}
		});
		$("input[id^='hcm2_0']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				hcm3 += valor;
			}
		});
		$("input[id^='hcm3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				hcm4 += valor;
			}
		});
		$("input[id^='hcm4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				hcm5 += valor;
			}
		});
		var totalhcm       = hcm1 + hcm2 + hcm3 + hcm4 + hcm5;
		var totalSemanahcm = (totalhcm * 12) / 52;
		var totaldiahcm    = totalSemanahcm / 5;
		var totalhorahcm   = totaldiahcm / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_18").text(totalhcm.toFixed(2));
		$("#totmsem_18").text(totalSemanahcm.toFixed(2));
		$("#totmdia_18").text(totaldiahcm.toFixed(2));
		$("#totmh_18").text(totalhorahcm.toFixed(2));
		//BECACAPA
		$("input[id^='becacapa0_0']").each(function(){
			var valor = Number($(this).val());
			if(!isNaN(valor)){
				becacapa1 += valor;
			}
		});
		$("input[id^='becacapa1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				becacapa2 += valor;
			}
		});
		$("input[id^='becacapa2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				becacapa3 += valor;
			}
		});
		$("input[id^='becacapa3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				becacapa4 += valor;
			}
		});
		$("input[id^='becacapa4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				becacapa5 += valor;
			}
		});

		var totalbecacapa       = becacapa1 + becacapa2 + becacapa3 + becacapa4 + becacapa5;
		var totalSemanabecacapa = (totalbecacapa * 12) / 52;
		var totaldiabecacapa    = totalSemanabecacapa / 5;
		var totalhorabecacapa   = totaldiabecacapa / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_19").text(totalbecacapa.toFixed(2));
		$("#totmsem_19").text(totalSemanabecacapa.toFixed(2));
		$("#totmdia_19").text(totaldiabecacapa.toFixed(2));
		$("#totmh_19").text(totalhorabecacapa.toFixed(2));

		//OTROS
		$("input[id^='otros0_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				otros1 += valor;
			}
		});
		$("input[id^='otros1_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				otros2 += valor;
			}
		});
		$("input[id^='otros2_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				otros3 += valor;
			}
		});
		$("input[id^='otros3_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				otros4 += valor;
			}
		});
		$("input[id^='otros4_0']").each(function(){
			var valor = Number($(this).val());
			if (!isNaN(valor)) {
				otros5 += valor;
			}
		});

		otros1 = cantidad1 * 7.75;
		otros2 = cantidad2 * 7.75;
		otros3 = cantidad3 * 7.75;
		otros4 = cantidad4 * 7.75;
		otros5 = cantidad5 * 7.75;

		var totalotros       = otros1 + otros2 + otros3 + otros4 + otros5;
		var totalSemanaotros = (totalotros * 12) / 52;
		var totaldiaotros    = totalSemanaotros / 5;
		var totalhoraotros   = totaldiaotros / 8;

		// Mostrar el total en los elementos correspondientes
		$("#totames_20").text(totalotros.toFixed(2));
		$("#totmsem_20").text(totalSemanaotros.toFixed(2));
		$("#totmdia_20").text(totaldiaotros.toFixed(2));
		$("#totmh_20").text(totalhoraotros.toFixed(2));

		//Total Indirectos

		var totalgIND      =totauni1 +habitacione1+ utile1+gmedico1+hcm1+becacapa1+otros1;
		var totaladmIND    = totauni2+habitacione2+utile2+gmedico2+hcm2+becacapa2+otros2;
		var totalopeIND    = totauni3 +habitacione3+utile3+gmedico3+hcm3+becacapa3+otros3;
		var totalope2IND   = totauni4 +habitacione4+utile4+gmedico4+hcm4+becacapa4+otros4;
		var totalayuIND    = totauni5 +habitacione5+utile5+gmedico5+hcm5+becacapa5+otros5;
		var totalmensualIND= totalunif +totalhabitacione+totalutile+totalgmedico+totalhcm+totalbecacapa+totalotros;
		var totalsemaIND   = totalSemanaunif +totalSemanahabitacione+totalSemanautile+totalSemanagmedico+totalSemanahcm+totalSemanabecacapa+totalSemanaotros
		var totaldiaIND    = totaldiaunif +totaldiahabitacione+totaldiautile+totaldiagmedico+totaldiahcm+totaldiabecacapa+totaldiaotros
		var totalhoraIND   = totalhorasunif +totalhorahabitacione+totalhorautile+totalhoragmedico+totalhorahcm+totalhorabecacapa+totalhoraotros

		$("#totaind_0").text(totalgIND.toFixed(2));
		$("#totaind_1").text(totaladmIND.toFixed(2));
		$("#totaind_2").text(totalopeIND.toFixed(2));
		$("#totaind_3").text(totalope2IND.toFixed(2));
		$("#totaind_4").text(totalayuIND.toFixed(2));
		$("#totaind_5").text(totalmensualIND.toFixed(2));
		$("#totaind_6").text(totalsemaIND.toFixed(2));
		$("#totaind_7").text(totaldiaIND.toFixed(2));
		$("#totaind_8").text(totalhoraIND.toFixed(2));

		//TOTAL GENERAL

		var totalgGENERAL       = totalg       +totalg1      +totalgbene      +totalgaporte      +totalgIND      ;
		var totaladmGENERAL     = totaladm     +totaladm1    +totaladmbene    +totaladmaporte    +totaladmIND    ;
		var totalopeGENERAL     = totalope     +totalope1    +totalopebene    +totalopeaporte    +totalopeIND    ;
		var totalope2GENERAL    = totalope2    +totalope21   +totalope2bene   +totalope2aporte   +totalope2IND   ;
		var totalayuGENERAL     = totalayu     +totalayu1    +totalayubene    +totalayuaporte    +totalayuIND    ;
		var totalmensualGENERAL = totalmensual +totalmensual1+totalmensualbene+totalmensualaporte+totalmensualIND;
		var totalsemaGENERAL    = totalsema    +totalsema1   +totalsemabene   +totalsemaaporte   +totalsemaIND   ;
		var totaldiaGENERAL     = totaldia     +totaldia1    +totaldiabene    +totaldiaaporte    +totaldiaIND    ;
		var totalhoraGENERAL    = totalhora    +totalhora1   +totalhorabene   +totalhoraaporte   +totalhoraIND   ;

		$("#totageneral_0").text(totalgGENERAL.toFixed(2));
		$("#totageneral_1").text(totaladmGENERAL.toFixed(2));
		$("#totageneral_2").text(totalopeGENERAL.toFixed(2));
		$("#totageneral_3").text(totalope2GENERAL.toFixed(2));
		$("#totageneral_4").text(totalayuGENERAL.toFixed(2));
		$("#totageneral_5").text(totalmensualGENERAL.toFixed(2));
		$("#totageneral_6").text(totalsemaGENERAL.toFixed(2));
		$("#totageneral_7").text(totaldiaGENERAL.toFixed(2));
		$("#totageneral_8").text(totalhoraGENERAL.toFixed(2));
	}

</script>
<style>
	#maintabcontainer ul { font-size: 9px; }
</style>
<?php } ?>
<div id="maintabcontainer">
	<ul>
		<li><a href="#tab0">Premisas</a></li>
		<li><a href="#tab1">Mano de Obra</a></li>
		<li><a href="#tab2">Activos e Inventarios</a></li>
		<li><a href="#tab3">Repuestos y Mantenimientos</a></li>
		<li><a href="#tab4">Carga Fabril y Mano de Obra</a></li>
		<li><a href="#tab5">Empaques</a></li>
		<li><a href="#tab6">Resumen</a></li>
	</ul>
	<!-- MANO DE OBRA -->
	<div id="tab1" style='background:#FFFFFF;display: flex; justify-content: center; align-items: center; overflow-x: auto; width: 100%;'>
		<fieldset style='border: 1px outset #315671;background: #FFFFFF;'>
			<table style="width: 100%; border-collapse: collapse;">
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Cargo</td> <?php
					foreach($encarg->result() as $row){ ?>
						<td class="littletablerowth" style='font-size:9px;text-align:center;' id='descripro'><?php echo $row->descrip;  ?></td> 
						<input type="hidden" name="descripro[]" value="<?php echo htmlspecialchars($row->descrip); ?>"><?php
					} ?>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Total Mes</td>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>M. O. Semanal</td>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>M. O. Diaria</td>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>M. O. Hora</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Sueldo Basico</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++) {
							for($o=0;$o<$cana;$o++){
								$it_obj   = "sueldob${o}_${i}"; ?>
								<td class="littletablerow"	 style='font-size:9px;text-align:center;'id='sueldob'><?php echo $form->$it_obj->output; ?></td> <?php
							}
						} 
					?>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Cantidad</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++) {
							for($o=0;$o<$cana;$o++){
								$it_obj   = "cantidad${o}_${i}"; ?>
								<td class="littletablerow"	 style='font-size:9px;text-align:center;'><?php echo $form->$it_obj->output; ?></td> <?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='cantmes'><strong><?php echo $form->cantmes->value ?></strong>&nbsp;</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='cal12'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='cal13'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='cal14'></td>
				</tr>
				<tr><th colspan="<?php echo $cana+1; ?>" style='font-size:9px;text-align:left;color:#000000;'><u>ASIGNACIONES DIRECTAS</u></th></tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Total Sueldos Basicos</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj = "totasb${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_0'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_0'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_0'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_0'></td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Bonificaciones Extras</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++) {
							for($o = 0; $o < $cana; $o++) {
								$it_obj   = "bonifextras${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_1'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_1'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_1'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_1'></td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Domingo o Feriados</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "domferi${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_2'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_2'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_2'></td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_2'></td>
				</tr>
				<tr>
					<th style='background:#E6E6CE;font-size:9px;text-align:left;color:#000000;'>TOTALES SALARIALES</th> 
					<?php 
						for($o=0; $o<$cana; $o++){ ?>
							<td id="totasalario_<?php echo $o; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td><?php
				 		} 
					?>
					<td id="totasalario_<?php echo $cana; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totasalario_<?php echo $cana+1; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totasalario_<?php echo $cana+2; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totasalario_<?php echo $cana+3; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Cesta Tickets</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "cticket${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_3'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_3'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_3'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_3'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Transporte Empleados</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "transporte${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_4'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_4'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_4'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_4'>0</td>
				</tr>
				<tr>
					<th style='background:#E6E6CE;font-size:9px;text-align:left;color:#000000;'>TOTALES NO SALARIALES</th>
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totanosalario_<?php echo $o; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td> <?php
						}
					?>
					<td id="totanosalario_<?php echo $cana; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totanosalario_<?php echo $cana+1; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totanosalario_<?php echo $cana+2; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totanosalario_<?php echo $cana+3; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr>
					<th style='background:#C1C190;font-size:9px;text-align:left;color:#000000;'>TOTAL ASIG. DIRECTAS</th> 
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totaasigdirec_<?php echo $o; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td> <?php
						} 
					?>
					<td id="totaasigdirec_<?php echo $cana; ?>"  class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totaasigdirec_<?php echo $cana+1; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totaasigdirec_<?php echo $cana+2; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totaasigdirec_<?php echo $cana+3; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr><th colspan="<?php echo $cana+1; ?>" style='font-size:9px;text-align:left;color:#000000;'><u>BENEFICIOS DE CARACTER OBLIGATORIO</u></th></tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Vacaciones</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1); 
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj ="vacaciones${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_5'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_5'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_5'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_5'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Bono Vacacional</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "bonovaca${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_6'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_6'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_6'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_6'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Feriado en Vacaciones</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "ferivaca${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php
							}
						}
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_7'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_7'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_7'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_7'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Utilidades</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "util${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php
							}
						}
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_8'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_8'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_8'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_8'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Antiguedad</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "antiguedad${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_9'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_9'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_9'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_9'>0</td>
				</tr>
				<tr>
					<th style='background:#C1C190;font-size:9px;text-align:left;color:#000000;'>TOTAL ASIG. DIRECTAS</th> 
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totalbeneficio_<?php echo $o; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td> <?php
						} 
					?>
					<td id="totalbeneficio_<?php echo $cana; ?>"  class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totalbeneficio_<?php echo $cana+1; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totalbeneficio_<?php echo $cana+2; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totalbeneficio_<?php echo $cana+3; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr><th colspan="<?php echo $cana+1; ?>" style='font-size:9px;text-align:left;color:#000000;'><u>APORTES PATRONALES</u></th></tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>S.S.O.</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "sso${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_10'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_10'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_10'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_10'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Paro Forzoso</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "pforzoso${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_11'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_11'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_11'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_11'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>F.A.O.V.</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "faov${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_12'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_12'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_12'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_12'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>I.N.C.E.</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "ince${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						}
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_13'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_13'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_13'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_13'>0</td>
				</tr>
				<tr>
					<th style='background:#C1C190;font-size:9px;text-align:left;color:#000000;'>TOTAL ASIG. DIRECTAS</th> 
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totaaportes_<?php echo $o; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td> <?php
						} 
					?>
					<td id="totaaportes_<?php echo $cana; ?>"  class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totaaportes_<?php echo $cana+1; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totaaportes_<?php echo $cana+2; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totaaportes_<?php echo $cana+3; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr>
					<th style='background:#C1C190;font-size:9px;text-align:left;color:#000000;'>Total MO+Benef+Aport</th> 
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totavarias_<?php echo $o; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td> <?php
						} 
					?>
					<td id="totavarias_<?php echo $cana; ?>"  class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totavarias_<?php echo $cana+1; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totavarias_<?php echo $cana+2; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
					<td id="totavarias_<?php echo $cana+3; ?>" class="littletablerow" style='background:#C1C190;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr><th colspan="<?php echo $cana+1; ?>" style='font-size:9px;text-align:left;color:#000000;'><u>GASTOS INDIRECTOS</u></th></tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Dotaciones</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "dotaciones${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_14'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_14'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_14'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_14'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Habitacion a Empleados</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "habitacione${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_15'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_15'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_15'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_15'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Canastillas y Utiles Escolares</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "utile${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_16'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_16'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_16'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_16'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Gastos Medicos</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++) {
							for($o = 0; $o < $cana; $o++) {
								$it_obj   = "gmedico${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td>
							<?php }
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_17'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_17'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_17'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_17'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Seguro HCM Empelados</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "hcm${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php
							}
						}
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_18'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_18'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_18'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_18'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Becas y Capacitacion</td> 
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o=0;$o<$cana;$o++){
								$it_obj   = "becacapa${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php  $it_obj; ?>"><?php echo $form->$it_obj->output; ?></td><?php
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_19'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_19'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_19'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_19'>0</td>
				</tr>
				<tr>
					<td class="littletablerowth" style='font-size:9px;text-align:left;'>Otros Gastos de Personal</td>
					<?php
						$max_iterations = min($form->max_rel_count['prodemo'], 1);
						for($i=0;$i<$max_iterations;$i++){
							for($o = 0; $o < $cana; $o++){
								$it_obj   = "otros${o}_${i}"; ?>
								<td class="littletablerow" style="font-size:9px;text-align:center;" id="<?php echo $it_obj; ?>"><?php echo $form->$it_obj->value; ?></td><?php 
							}
						} 
					?>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totames_20'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmsem_20'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmdia_20'>0</td>
					<td class="littletablerow" style='font-size:9px;text-align:right;' id='totmh_20'>0</td>
				</tr>
				<tr>
					<th style='background:#E6E6CE;font-size:9px;text-align:left;color:#000000;'>TOTAL INDIRECTOS</th> 
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totaind_<?php echo $o; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td> <?php
						} 
					?>
					<td id="totaind_<?php echo $cana; ?>"   class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totaind_<?php echo $cana+1; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totaind_<?php echo $cana+2; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
					<td id="totaind_<?php echo $cana+3; ?>" class="littletablerow" style='background:#E6E6CE;font-size:9px;text-align:right;'>0</td>
				</tr>
				<tr>
					<th style='background:#000000;font-size:11px;text-align:left;color:#FFFFFF;font-weight:bold;'>TOTAL GENERAL</th> 
					<?php
						for($o=0;$o<$cana;$o++){ ?>
							<td id="totageneral_<?php echo $o; ?>" class="littletablerow" style='color:#FFFFFF;font-weight:bold;background:#000000;font-size:11px;text-align:right;'>0</td> <?php
						} 
					?>
					<td id="totageneral_<?php echo $cana; ?>"   class="littletablerow" style='color:#FFFFFF;font-weight:bold;background:#000000;font-size:11px;text-align:right;'>0</td>
					<td id="totageneral_<?php echo $cana+1; ?>" class="littletablerow" style='color:#FFFFFF;font-weight:bold;background:#000000;font-size:11px;text-align:right;'>0</td>
					<td id="totageneral_<?php echo $cana+2; ?>" class="littletablerow" style='color:#FFFFFF;font-weight:bold;background:#000000;font-size:11px;text-align:right;'>0</td>
					<td id="totageneral_<?php echo $cana+3; ?>" class="littletablerow" style='color:#FFFFFF;font-weight:bold;background:#000000;font-size:11px;text-align:right;'>0</td>
				</tr>
			</table>
		</fieldset>
	</div>
	<!-- ACTIVOS E INVENTARIO -->
	<div id="tab2" style="background: #FFFFFF; display: flex; justify-content: center; align-items: center; overflow-x: auto; width: 100%;">
		<table style="width: 100%; border-collapse: collapse; border: 2px solid #D6D8DA;">
			<tr>
				<td colspan="6" style="padding: 0; text-align: center;">
					<div style="display: inline-block; text-align: left; width: 100%;">
						<table style="width: 100%; border: 0px outset #EDDA4E;" cellpadding="1" cellspacing="0">
							<tr>
								<td style="vertical-align: top;">
									<table style="width: 100%; border: 2px solid #D6D8DA;">
										<tr><td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;">Maquinaria</td></tr>
										<tr>
											<td style="vertical-align: top;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 2px  #FEB404; overflow-y: auto; display: block; height: 190px;" id="tsalida7">
																<tr id="__PNPL7__">
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 150px;" align="center">Detalle</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Fecha Compra</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Cantidad</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Vida Util M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Residual %</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Costo U </td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Actual</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre s</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre D</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre H</td>
																	<td class="littletablerowth" style='text-align:center'><a href='#' onclick="add_items7()" title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
																</tr>
																<?php
																	for ($i = 0; $i < $form->max_rel_count['actinv']; $i++){
																		$it_detallemaq    = "detallemaq_${i}";
																		$it_fecha_c       = "fecha_c_${i}";
																		$it_cant          = "cant_${i}";
																		$it_v_util        = "v_util_${i}";
																		$it_v_residual    = "v_residual_${i}";
																		$it_costoud       = "costoud_${i}";
																		$it_v_actual      = "v_actual_${i}";
																		$it_depreciacionM = "depreciacionM_${i}";
																		$it_depreciacionS = "depreciacionS_${i}";
																		$it_depreciacionD = "depreciacionD_${i}";
																		$it_depreciacionH = "depreciacionH_${i}";
																		?>
																		<tr id='tr_actinv1_<?php echo $i; ?>' style='width:80%;'>
																			<td><?php echo $form->$it_detallemaq->output;   ?></td>
																			<td><?php echo $form->$it_fecha_c->output;      ?></td>
																			<td><?php echo $form->$it_cant->output;         ?></td>
																			<td><?php echo $form->$it_v_util->output;       ?></td>
																			<td><?php echo $form->$it_v_residual->output;   ?></td>
																			<td><?php echo $form->$it_costoud->output;      ?></td>
																			<td><?php echo $form->$it_v_actual->output;     ?></td>
																			<td><?php echo $form->$it_depreciacionM->output;?></td>
																			<td><?php echo $form->$it_depreciacionS->output;?></td>
																			<td><?php echo $form->$it_depreciacionD->output;?></td>
																			<td><?php echo $form->$it_depreciacionH->output;?></td>
																			<td align='center'><a href='#' id="del_items7<?php echo $i ?>" title='Eliminar fila' onclick='del_items7(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
																		</tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
							<!-- mobiliario -->
							<tr>
								<td style="vertical-align: top;">
									<table style="width: 100%; border: 2px solid #D6D8DA;">
										<tr><td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;">Mobiliario</td></tr>
										<tr>
											<td style="vertical-align: top;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 2px  #FEB404; overflow-y: auto; display: block; height: 190px;" id="tsalida8">
																<tr id="__PNPL8__">
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 150px;" align="center">Detalle</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Fecha Compra</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Cantidad</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Vida Util M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Residual %</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Costo U </td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Actual</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre s</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre D</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre H</td>
																	<td class="littletablerowth" style='text-align:center'><a href='#' onclick="add_items8()" title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
																</tr>
																<?php
																	for ($i = 0; $i < $form->max_rel_count['actinv']; $i++) {
																		$it_detallemob       = "detallemob_${i}";
																		$it_fecha_cmob       = "fecha_cmob_${i}";
																		$it_canmob           = "cantmob_${i}";
																		$it_v_utilmob        = "v_utilmob_${i}";
																		$it_v_residualmob    = "v_residualmob_${i}";
																		$it_costoudmob       = "costoudmob_${i}";
																		$it_v_actualmob      = "v_actualmob_${i}";
																		$it_depreciacionMmob = "depreciacionMmob_${i}";
																		$it_depreciacionSmob = "depreciacionSmob_${i}";
																		$it_depreciacionDmob = "depreciacionDmob_${i}";
																		$it_depreciacionHmob = "depreciacionHmob_${i}";
																		?>
																		<tr id='tr_actinv2_<?php echo $i; ?>' style='width:80%;'>
																			<td><?php echo $form->$it_detallemob->output;      ?></td>
																			<td><?php echo $form->$it_fecha_cmob->output;      ?></td>
																			<td><?php echo $form->$it_canmob->output;          ?></td>
																			<td><?php echo $form->$it_v_utilmob->output;       ?></td>
																			<td><?php echo $form->$it_v_residualmob->output;   ?></td>
																			<td><?php echo $form->$it_costoudmob->output;      ?></td>
																			<td><?php echo $form->$it_v_actualmob->output;     ?></td>
																			<td><?php echo $form->$it_depreciacionMmob->output;?></td>
																			<td><?php echo $form->$it_depreciacionSmob->output;?></td>
																			<td><?php echo $form->$it_depreciacionDmob->output;?></td>
																			<td><?php echo $form->$it_depreciacionHmob->output;?></td>
																			<td align='center'><a href='#' id="del_items8<?php echo $i ?>" title='Eliminar fila' onclick='del_items8(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
																		</tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
							<!-- equipos -->
							<tr>
								<td style="vertical-align: top;">
									<table style="width: 100%; border: 2px solid #D6D8DA;">
										<tr><td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;">Equipos</td></tr>
										<tr>
											<td style="vertical-align: top;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 2px  #FEB404; overflow-y: auto; display: block; height: 190px;" id="tsalida9">
																<tr id="__PNPL9__">
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 150px;" align="center">Detalle</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Fecha Compra</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Cantidad</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Vida Util M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Residual %</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Costo U </td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Actual</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre s</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre D</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre H</td>
																	<td class="littletablerowth" style='text-align:center'><a href='#' onclick="add_items9()" title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
																</tr>
																<?php
																	for ($i = 0; $i < $form->max_rel_count['actinv']; $i++) {
																		$it_detalleequi       = "detalleequi_${i}";
																		$it_fecha_cequi       = "fecha_cequi_${i}";
																		$it_cantequi          = "cantequi_${i}";
																		$it_v_utilequi        = "v_utilequi_${i}";
																		$it_v_residualequi    = "v_residualequi_${i}";
																		$it_costoudequi       = "costoudequi_${i}";
																		$it_v_actualequi      = "v_actualequi_${i}";
																		$it_depreciacionMequi = "depreciacionMequi_${i}";
																		$it_depreciacionSequi = "depreciacionSequi_${i}";
																		$it_depreciacionDequi = "depreciacionDequi_${i}";
																		$it_depreciacionHequi = "depreciacionHequi_${i}";
																	?>
																		<tr id='tr_actinv3_<?php echo $i; ?>' style='width:80%;'>
																			<td><?php echo $form->$it_detalleequi->output;      ?></td>
																			<td><?php echo $form->$it_fecha_cequi->output;      ?></td>
																			<td><?php echo $form->$it_cantequi->output;         ?></td>
																			<td><?php echo $form->$it_v_utilequi->output;       ?></td>
																			<td><?php echo $form->$it_v_residualequi->output;   ?></td>
																			<td><?php echo $form->$it_costoudequi->output;      ?></td>
																			<td><?php echo $form->$it_v_actualequi->output;     ?></td>
																			<td><?php echo $form->$it_depreciacionMequi->output;?></td>
																			<td><?php echo $form->$it_depreciacionSequi->output;?></td>
																			<td><?php echo $form->$it_depreciacionDequi->output;?></td>
																			<td><?php echo $form->$it_depreciacionHequi->output;?></td>
																			<td align='center'><a href='#' id="del_items9<?php echo $i ?>" title='Eliminar fila' onclick='del_items9(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
																		</tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
							<!-- GASTOS DE APERTURA E INSTALACION -->
							<tr>
								<td style="vertical-align: top;">
									<table style="width: 100%; border: 2px solid #D6D8DA;">
										<tr><td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;">GASTOS DE APERTURA E INSTALACION</td></tr>
										<tr>
											<td style="vertical-align: top;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 2px  #FEB404; overflow-y: auto; display: block; height: 190px;" id="tsalida10">
																<tr id="__PNPL10__">
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 150px;" align="center">Detalle</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Fecha Compra</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Cantidad</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Vida Util M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Residual %</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Costo U </td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Valor Actual</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre M</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre s</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre D</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 90px;" align="center">Depre H</td>
																	<td class="littletablerowth" style='text-align:center'><a href='#' onclick="add_items10()" title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
																</tr>
																<?php
																	for ($i = 0; $i < $form->max_rel_count['actinv']; $i++) {
																		$it_detallegast       = "detallegast_${i}";
																		$it_fecha_cgast       = "fecha_cgast_${i}";
																		$it_cantgast          = "cantgast_${i}";
																		$it_v_utilgast        = "v_utilgast_${i}";
																		$it_v_residualgast    = "v_residualgast_${i}";
																		$it_costoudgast       = "costoudgast_${i}";
																		$it_v_actualgast      = "v_actualgast_${i}";
																		$it_depreciacionMgast = "depreciacionMgast_${i}";
																		$it_depreciacionSgast = "depreciacionSgast_${i}";
																		$it_depreciacionDgast = "depreciacionDgast_${i}";
																		$it_depreciacionHgast = "depreciacionHgast_${i}";
																		?>
																		<tr id='tr_actinv4_<?php echo $i; ?>' style='width:80%;'>
																			<td><?php echo $form->$it_detallegast->output;     ?></td>
																			<td><?php echo $form->$it_fecha_cgast->output;     ?></td>
																			<td><?php echo $form->$it_cantgast->output;     ?></td>
																			<td><?php echo $form->$it_v_utilgast->output;?></td>
																			<td><?php echo $form->$it_v_residualgast->output;?></td>
																			<td><?php echo $form->$it_costoudgast->output;?></td>
																			<td><?php echo $form->$it_v_actualgast->output;?></td>
																			<td><?php echo $form->$it_depreciacionMgast->output;?></td>
																			<td><?php echo $form->$it_depreciacionSgast->output;?></td>
																			<td><?php echo $form->$it_depreciacionDgast->output;?></td>
																			<td><?php echo $form->$it_depreciacionHgast->output;?></td>
																			<td align='center'><a href='#' id="del_items10<?php echo $i ?>" title='Eliminar fila' onclick='del_items10(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
																		</tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
						<!-- Total Activos e Inventario-->
						<table style="width: 100%; border: 0; margin-top: 10px;" cellpadding="0" cellspacing="0">
							<tr>
								<td style="vertical-align: top;">
									<table style="width: 100%; border: 1px outset #D6D8DA;">
										<tr>
											<td>
												<table style="width: 100%; border: 0px outset #FEB404;">
													<tr>
														<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalva->label ?></strong>&nbsp;</td>
														<td style='font-size:15px;'id='totalva'><strong><?php echo nformat($form->totalva->value) ?></strong>&nbsp;</td>

														<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totaldm->label ?></strong>&nbsp;</td>
														<td style='font-size:15px;'id='totaldm'><strong><?php echo nformat($form->totaldm->value) ?></strong>&nbsp;</td>

														<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalds->label ?></strong>&nbsp;</td>
														<td style='font-size:15px;'id='totalds'><strong><?php echo nformat($form->totalds->value) ?></strong>&nbsp;</td>

														<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totaldd->label ?></strong>&nbsp;</td>
														<td style='font-size:15px;'id='totaldd'><strong><?php echo nformat($form->totaldd->value) ?></strong>&nbsp;</td>

														<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totaldh->label ?></strong>&nbsp;</td>
														<td style='font-size:15px;'id='totaldh'><strong><?php echo nformat($form->totaldh->value) ?></strong>&nbsp;</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
		</table>
	</div>
	<!-- MANTENIMIENTO Y REPARACIONES PLANTA -->
	<div id='tab3' style='background: #FFFFFF; display: flex; justify-content: center; align-items: center; overflow-x: auto;'>
		<table style='width: 100%; border: 1px outset #D6D8DA; table-layout: fixed;'>
			<tr>
				<td valign='top' colspan='6' style='padding: 0; text-align: center;'>
					<div style='display: inline-block; text-align: left; width: 100%;'>
						<table style='width: 100%; border: 0px outset #EDDA4E;' cellpadding='1' cellspacing='0'>
							<tr>
								<td style='vertical-align: top;'>
									<table style='width: 100%; border: 0;' cellpadding='0' cellspacing='0'>
										<tr>
											<td class='littletablerowth' style='background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;'>Repuesto y Mantenimiento</td>
										</tr>
										<tr>
											<td style='vertical-align: top;'>
												<table style='width: 100%; border: 1px outset #D6D8DA;'>
													<tr>
														<td>
															<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; display: block; height: 250px;' id='tsalida5'>
																<tr id='__PNPL1__'>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Componente</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 150px;' align='center'>Detalle</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 70px;' align='center'>F Frecuencia</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 170px;' align='center'>Frecuencia</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 170px;' align='center'>Costo Total</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 170px;' align='center'>Costo Anual</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 140px;' align='center'>Costo Mensual</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 140px;' align='center'>Costo Semanal</td>
																	<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 140px;' align='center'>Costo Diario</td>
																	<td class='littletablerowth' style='text-align:center'><a href='#' onclick='add_items1()' title='Agregar'><?php echo img(array('id' => 'addlinkc', 'src' => 'images/agrega4.png', 'height' => 14, 'alt' => 'Agregar', 'title' => 'Agregar', 'border' => '0')); ?></a></td>
																</tr>
																<?php
																	for ($i = 0; $i < $form->max_rel_count['mantrepa']; $i++) {
																		$it_nombre      = "nombre_${i}";
																		$it_detalle     = "detalle_${i}";
																		$it_f_frecuencia= "f_frecuencia_${i}";
																		$it_frecuencia  = "frecuencia_${i}";
																		$it_ctotald 	= "ctotald_${i}";
																		$it_ctotala 	= "ctotala_${i}";
																		$it_ctotalm 	= "ctotalm_${i}";
																		$it_ctotals 	= "ctotals_${i}";
																		$it_ctotaldiar  = "ctotaldiar_${i}";
																	?>
																	<tr id='tr_mant1_<?php echo $i; ?>' style='width:80%;'>
																		<td><?php echo $form->$it_nombre->output; ?></td>
																		<td><?php echo $form->$it_detalle->output; ?></td>
																		<td><?php echo $form->$it_f_frecuencia->output; ?></td>
																		<td><?php echo $form->$it_frecuencia->output; ?></td>
																		<td><?php echo $form->$it_ctotald->output; ?></td>
																		<td><?php echo $form->$it_ctotala->output; ?></td>
																		<td><?php echo $form->$it_ctotalm->output; ?></td>
																		<td><?php echo $form->$it_ctotals->output; ?></td>
																		<td><?php echo $form->$it_ctotaldiar->output; ?></td>
																		<td align='center'><a href='#' id='del_items1<?php echo $i ?>' title='Eliminar fila' onclick='del_items1(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
																	</tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
									<!-- Total proceso de Mantenimiento-->
									<table style='width: 100%; border: 0; margin-top: 10px;' cellpadding='0' cellspacing='0'>
										<tr>
											<td style='vertical-align: top;'>
												<table style='width: 100%; border: 1px outset #D6D8DA;'>
													<tr>
														<td>
															<table style='width: 100%; border: 0px outset #FEB404;'>
																<tr>
																	<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalcd->label ?></strong>&nbsp;</td>
																	<td style='font-size:15px;'id='totalcd'><strong><?php echo nformat($form->totalcd->value) ?></strong>&nbsp;</td>

																	<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalca->label ?></strong>&nbsp;</td>
																	<td style='font-size:15px;'id='totalca'><strong><?php echo nformat($form->totalca->value) ?></strong>&nbsp;</td>

																	<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalcm->label ?></strong>&nbsp;</td>
																	<td style='font-size:15px;'id='totalcm'><strong><?php echo nformat($form->totalcm->value) ?></strong>&nbsp;</td>

																	<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalcs->label ?></strong>&nbsp;</td>
																	<td style='font-size:15px;'id='totalcs'><strong><?php echo nformat($form->totalcs->value) ?></strong>&nbsp;</td>

																	<td style='font-size:15px;text-align: center;'><strong><?php echo $form->totalcdiar->label ?></strong>&nbsp;</td>
																	<td style='font-size:15px;'id='totalcdiar'><strong><?php echo nformat($form->totalcdiar->value) ?></strong>&nbsp;</td>
																</tr>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
		</table>
	</div>
	<!-- CARGA FABRIL Y MANO DE OBRA -->
	<div id='tab4' style='background: #FFFFFF; height: 400px; display: flex; justify-content: center; align-items: center;'>
		<table style='width: 70%; border: 0px; height: auto;'>
			<tr>
				<td valign='top'>
					<table style='width: 100%; border: 0px outset #EDDA4E; height: auto;' cellpadding='1' cellspacing='0'>
						<tr>
							<td style='vertical-align: top; height: 25px;'>
								<table style='width: 100%; border: 0;' cellpadding='0' cellspacing='0'>
									<tr>
										<td class='littletablerowth' style='background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;'>Carga Fabril y Mano de Obra</td>
									</tr>
									<tr>
										<td style='vertical-align: top; height: 40px;'>
											<table style='width: 100%; border: 1px outset #D6D8DA;'>
												<tr>
													<td style='font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold;'>Mano de obra</td>
												</tr>
												<tr>
													<td>
														<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height: 98px;' id='tsalida2'>
															<tr id='__PNPL2__'>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Descripcion</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Mensual $</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Semanal $</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Diario $</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Hora $</td>
																<td class='littletablerowth' style='text-align: center;'><a href='#' onclick='add_items2()' title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
															</tr>
															<?php
																for ($i = 0; $i < $form->max_rel_count['cargafmano']; $i++) {
																	$it_detallec  	= "detallec_${i}";
																	$it_cmensualdo  = "cmensualdo_${i}";
																	$it_csemanaldo	= "csemanaldo_${i}";
																	$it_cdiariodo	= "cdiariodo_${i}";
																	$it_chorad  	= "chorad_${i}";
															?>
															<tr id='tr_cargaf1_<?php echo $i; ?>' style='width:80%;'>
																<td><?php echo $form->$it_detallec->output;   ?></td>
																<td><?php echo $form->$it_cmensualdo->output; ?></td>
																<td><?php echo $form->$it_csemanaldo->output; ?></td>
																<td><?php echo $form->$it_cdiariodo->output;  ?></td>
																<td><?php echo $form->$it_chorad->output;     ?></td>
																<td align='center'><a href='#' id='del_items2<?php echo $i ?>' title='Eliminar fila' onclick='del_items2(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
															</tr>
															<?php } ?>
														</table>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
								<table style='width: 100%; border: 0; margin-top: 10px;' cellpadding='0' cellspacing='0'>
									<tr>
										<td style='vertical-align: top;'>
											<table style='width: 100%; border: 1px outset #D6D8DA;'>
												<tr>
													<td>
														<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height:35px;' id='tsalida6'>
															<tr>
																<td class='littletableheader'><strong><?php echo $form->totalcme->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalcme'><?php echo nformat($form->totalcme->value) ?>&nbsp;</td>

																<td class='littletableheader'><strong><?php echo $form->totalcse->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalcse'><?php echo nformat($form->totalcse->value) ?>&nbsp;</td>

																<td class='littletableheader'><strong><?php echo $form->totalcdiari->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalcdiari'><?php echo nformat($form->totalcdiari->value) ?>&nbsp;</td>
																<td class='littletableheader'><strong><?php echo $form->totalchd->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalchd'><?php echo nformat($form->totalchd->value) ?>&nbsp;</td>
															</tr>
														</table>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<!-- Carga Fabril -->
			<tr>
				<td valign='top'>
					<table style='width: 100%; border: 0px outset #EDDA4E; height: auto;' cellpadding='1' cellspacing='0'>
						<tr>
							<td style='vertical-align: top; height: 25px;'>
								<table style='width: 100%; border: 0;' cellpadding='0' cellspacing='0'>
									<tr>
										<td style='vertical-align: top; height: 40px;'>
											<table style='width: 100%; border: 1px outset #D6D8DA;'>
												<tr>
													<td style='font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold;'>Carga Fabril</td>
												</tr>
												<tr>
													<td>
														<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height: 98px;' id='tsalida3'>
															<tr id='__PNPL3__'>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Descripcion</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Mensual $</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Semanal $</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Diario $</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 120px;' align='center'>Hora $</td>
																<td class='littletablerowth' style='text-align: center;'><a href='#' onclick='add_items3()' title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
															</tr>
															<?php
																for ($i = 0; $i < $form->max_rel_count['cargafmano']; $i++) {
																	$detallecf  	    = "detallecf_${i}";
																	$it_cmensualdocf    = "cmensualdocf_${i}";
																	$it_csemanaldocf	= "csemanaldocf_${i}";
																	$it_cdiariodocf 	= "cdiariodocf_${i}";
																	$it_choradcf  	    = "choradcf_${i}";
															?>
															<tr id='tr_cargaf2_<?php echo $i; ?>' style='width:80%;'>
																	<td ><?php echo $form->$detallecf->output;   ?></td>
																	<td><?php echo $form->$it_cmensualdocf->output; ?></td>
																	<td ><?php echo $form->$it_csemanaldocf->output; ?></td>
																	<td ><?php echo $form->$it_cdiariodocf->output;  ?></td>
																	<td><?php echo $form->$it_choradcf->output;     ?></td>
																<td align='center'><a href='#' id='del_items3<?php echo $i ?>' title='Eliminar fila' onclick='del_items3(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
															</tr>
															<?php } ?>
														</table>
													</td>
												</tr>
											</table>
											<table style='width: 100%; border: 0; margin-top: 10px;' cellpadding='0' cellspacing='0'>
												<tr>
													<td style='vertical-align: top;'>
														<table style='width: 100%; border: 1px outset #D6D8DA;'>
															<tr>
																<td>
																	<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height:35px;' id='tsalida6'>
																		<tr>
																			<td class='littletableheader'><strong><?php echo $form->totalcmecf->label ?>&nbsp;</strong></td>
																			<td style='font-size: 22px; font-weight: bold; text-align: right;'id ='totalcmecf'><?php echo nformat($form->totalcmecf->value) ?>&nbsp;</td>

																			<td class='littletableheader'><strong><?php echo $form->totalcsecf->label ?>&nbsp;</strong></td>
																			<td style='font-size: 22px; font-weight: bold; text-align: right;'id ='totalcsecf'><?php echo nformat($form->totalcsecf->value) ?>&nbsp;</td>

																			<td class='littletableheader'><strong><?php echo $form->totalcdiaricf->label ?>&nbsp;</strong></td>
																			<td style='font-size: 22px; font-weight: bold; text-align: right;'id ='totalcdiaricf'><?php echo nformat($form->totalcdiaricf->value) ?>&nbsp;</td>
																			<td class='littletableheader'><strong><?php echo $form->totalchdcf->label ?>&nbsp;</strong></td>
																			<td style='font-size: 22px; font-weight: bold; text-align: right;'id ='totalchdcf'><?php echo nformat($form->totalchdcf->value) ?>&nbsp;</td>
																		</tr>
																	</table>
																</td>
															</tr>
														</table>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>
	<!-- EMPAQUE -->
	<div id='tab5' style='background: #FFFFFF; height: 200px; display: flex; justify-content: center; align-items: center;'>
		<table style='width: 70%; border: 0px; height: auto;'>
			<tr>
				<td valign='top'>
					<table style='width: 100%; border: 0px outset #EDDA4E; height: auto;' cellpadding='1' cellspacing='0'>
						<tr>
							<td style='vertical-align: top; height: 25px;'>
								<table style='width: 100%; border: 0;' cellpadding='0' cellspacing='0'>
									<tr>
										<td class='littletablerowth' style='background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;'>Empaque</td>
									</tr>
									<tr>
										<td style='vertical-align: top; height: 30px;'>
											<table style='width: 100%; border: 1px outset #D6D8DA;'>
												<tr>
													<td>
														<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height: 98px;' id='tsalida4'>
															<tr id='__PNPL4__'>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 150px;' align='center'>Descripcion</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 150px;' align='center'>1 KG</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 150px;' align='center'>500KGr</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 150px;' align='center'>250KGr</td>
																<td class='littletablerowth' style='color: #437BA5; font-size: 8pt; width: 150px;' align='center'>200KGr</td>
																<td class='littletablerowth' style='text-align: center;'><a href='#' onclick='add_items4()' title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>'images/agrega4.png', 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
															</tr>
															<?php
																for ($i = 0; $i < $form->max_rel_count['empaque']; $i++) {
																	$it_detalleemp   = 'detalleemp_'.$i;
																	$it_e1kgr        = 'e1kgr_'.$i;
																	$it_e500kgr      = 'e500kgr_'.$i;
																	$it_e250kgr      = 'e250kgr_'.$i;
																	$it_e200kgr      = 'e200kgr_'.$i;
															?>
															<tr id='tr_empaque1_<?php echo $i; ?>' style='width:80%;'>
																<td><?php echo $form->$it_detalleemp->output; ?></td>
																<td><?php echo $form->$it_e1kgr->output; ?></td>
																<td><?php echo $form->$it_e500kgr->output; ?></td>
																<td><?php echo $form->$it_e250kgr->output; ?></td>
																<td><?php echo $form->$it_e200kgr->output; ?></td>
																<td align='center'> <a href='#' id='del_items4<?php echo $i ?>' title='Eliminar fila' onclick='del_items4(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
															</tr>
															<?php } ?>
														</table>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
								<table style='width: 100%; border: 0; margin-top: 10px;' cellpadding='0' cellspacing='0'>
									<tr>
										<td style='vertical-align: top;'>
											<table style='width: 100%; border: 1px outset #D6D8DA;'>
												<tr>
													<td>
														<table style='width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height:70px;' id='tsalida6'>
															<tr>
																<td class='littletableheader'><strong><?php echo $form->total1kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='total1kg'><?php echo nformat($form->total1kg->value) ?>&nbsp;</td>
																<td style=' width: 70px;'></td>
																<td class='littletableheader'><strong><?php echo $form->total500kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='total500kg'><?php echo nformat($form->total500kg->value) ?>&nbsp;</td>
																<td style=' width: 70px;'></td>
																<td class='littletableheader'><strong><?php echo $form->total250kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='total250kg'><?php echo nformat($form->total250kg->value) ?>&nbsp;</td>
																<td class='littletableheader'><strong><?php echo $form->total200kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='total200kg'><?php echo nformat($form->total200kg->value) ?>&nbsp;</td>
															</tr>
															<tr>
																<td class='littletableheader'><strong><?php echo $form->btotal1kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='btotal1kg'><?php echo nformat($form->btotal1kg->value) ?>&nbsp;</td>
																<td style=' width: 70px;'></td>
																<td class='littletableheader'><strong><?php echo $form->btotal500kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='btotal500kg'><?php echo nformat($form->btotal500kg->value) ?>&nbsp;</td>
																<td style=' width: 70px;'></td>
																<td class='littletableheader'><strong><?php echo $form->btotal250kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='btotal250kg'><?php echo nformat($form->btotal250kg->value) ?>&nbsp;</td>
																<td class='littletableheader'><strong><?php echo $form->total200kg->label ?>&nbsp;</strong></td>
																<td style='font-size: 22px; font-weight: bold; text-align: right;' id='btotal200kg'><?php echo nformat($form->btotal200kg->value) ?>&nbsp;</td>
															</tr>
														</table>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>
	<!-- Resumen y Premisas -->
	<div id="tab6" style="background: #FFFFFF; height: auto; display: flex; justify-content: center; align-items: center; overflow-x: auto;">
		<table style="width: 100%; border: 1px outset #D6D8DA; table-layout: fixed;">
			<thead>
				<tr>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 100px;">Frecuencia</th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 100px;">Producción Estimada </th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 90px;">Merma %</th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 90px;">Kgs por Bulto</th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 90px;">Participación Grano %</th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 90px;">Molido 500Grs %</th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 90px;">Molido 250Grs</th>
					<th style="font-size: 9pt; background: #D6D8DA; text-align: center; font-weight: bold; width: 90px;">Molido 200Grs</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$max_iterations = min($form->max_rel_count['resumpremisa'], 1); 
					for ($i = 0; $i < $max_iterations; $i++) {
						$it_frecuenciap = "frecuenciap_${i}";
						$it_prodesema   = "prodesema_${i}";
						$it_merma       = "merma_${i}";
						$it_kgxbulto    = "kgxbulto_${i}";
						$it_pertigrano  = "pertigrano_${i}";
						$it_molido500   = "molido500_${i}";
						$it_molido250   = "molido250_${i}";
						$it_molido200   = "molido200_${i}";
					?>
					<tr>
						<td style="max-width: 100px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_frecuenciap->output; ?></td>
						<td style="max-width: 100px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_prodesema->output; ?></td>
						<td style="max-width: 100px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_merma->output; ?></td>
						<td style="max-width: 100px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_kgxbulto->output; ?></td>
						<td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_pertigrano->output; ?></td>
						<td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; text-align: left;"><?php echo $form->$it_molido500->output; ?></td>
						<td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_molido250->output; ?></td>
						<td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; text-align: right;"><?php echo $form->$it_molido200->output; ?></td>
					</tr>
				<?php } ?>
			</tbody>
			<!-- ajuste para tabla 2 materia prima-->
			<tr>
				<td valign="top" colspan="6" style="padding: 0; text-align: center;">
					<div style="display: inline-block; text-align: left; width: 100%; margin: 0 auto;">
						<table style="width: 80%; border: 0px outset #EDDA4E; height: auto;" cellpadding="1" cellspacing="0" align="center">
							<tr>
								<td style="vertical-align: top; height: 25px;">
									<table style="width: 100%; border: 0;" cellpadding="0" cellspacing="0">
										<tr>
											<td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;">Proceso de Producción</td>
										</tr>
										<tr>
											<td style="vertical-align: top; height: 40px;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 0px outset #FEB404; overflow-y: auto; display: block; height: 150px;">
																<tr id="__PNPL5__">
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Material</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Recetax1</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Cantidad</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">C/U</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Cantidad Total</td>
																	<td class="littletablerowth" style="text-align: center;"><a href="#" onclick="add_items5()" title="Agregar"><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
																</tr>
																<?php
																	$max_iterations = min($form->max_rel_count['resumpremisa'], 5);
																	for ($i = 0; $i < $max_iterations; $i++) {
																		$it_materialc        = "materialc_${i}";
																		$it_recetax1         = "recetax1_${i}";
																		$it_cantidad         = "cantidad_${i}";
																		$it_candauno         = "cadauno_${i}";
																		$it_cantidadtota     = "cantidadtota_${i}";
																?>
																<tr id='tr_resumpremisa1_<?php echo $i; ?>' style='width:80%;'>
																	<td style="text-align: center;"><?php echo $form->$it_materialc->output; ?></td>
																	<td style="text-align: center;"><?php echo $form->$it_recetax1->output; ?></td>
																	<td style="text-align: center;"><?php echo $form->$it_cantidad->output; ?></td>
																	<td style="text-align: center;"><?php echo $form->$it_candauno->output; ?></td>
																	<td style="text-align: center;"><?php echo $form->$it_cantidadtota->output; ?></td>
																	<td style="text-align: center;"><a href='#' id="del_items5<?php echo $i ?>" title='Eliminar fila' onclick='del_items5(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td></tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
									<table style="width: 100%; border: 0; margin-top: 10px; border-collapse: collapse;">
										<tr>
											<td style="vertical-align: top; height: 40px; border: 1px solid #D6D8DA;">
												<table style="width: 100%; border: 1px solid #D6D8DA; border-collapse: collapse;">
													<tr>
														<td style="border: 1px solid #FEB404;">
															<table style="width: 100%; border: 0px outset #FEB404; overflow-y: auto; display: block; height: 41px; border-collapse: collapse;">
																<tr>
																	<td style="font-weight: bold; background-color: #F1C40F; border: 1px solid #FEB404;"><strong>Total MP e Insumos&nbsp;</strong></td>
																	<td style="font-size: 22px; font-weight: bold; text-align: left; background:#00FF00; border: 1px solid #FEB404;" id='totalmpi'><?php echo nformat($form->totalmpi->value) ?>&nbsp;</td>
																</tr>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
									<table style="width: 100%; border: 1px solid #D6D8DA; margin-top: 10px; border-collapse: collapse;">
										<tbody>
											<?php
												$max_iterations = min($form->max_rel_count['resumpremisa'], 1); // Cambia 10 por el límite deseado
												for ($i = 0; $i < $max_iterations; $i++) {
													$canthr         = "canthr_${i}";
													$canthrsem      = "canthrsem_${i}";
													$canttmo        = "canttmo_${i}";
													$porcentcf      = "porcentcf_${i}";
													$canthrcf       = "canthrcf_${i}";
													$canthfinalcf   = "canthfinalcf_${i}";
													$totalcf        = "totalcf_${i}";
													$costotp        = "costotp_${i}";
													$costoxkgr 	    = "costoxkgr_${i}";
												?>
												<tr>
													<td style="background-color: #FFFF99; font-weight: bold; text-align: center; border: 1px solid #D6D8DA; width: 20%;">MOD (Mano Obra Directa)</td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 10%;"></td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%;"id='canthr'><?php echo $form->$canthr->output ?></td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%;"id='canthrsem'><?php echo $form->$canthrsem->output ?></td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%;" id='canttmo'><?php echo $form->$canttmo->output ?></td>
												</tr>
												<tr>
													<td style="background-color: #FFCC99; font-weight: bold; text-align: center; border: 1px solid #D6D8DA; width: 20%;">CIF</td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 10%;"id='porcentcf'><?php echo $form->$porcentcf->output ?>%</td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%;"id='canthrcf'><?php echo $form->$canthrcf->output ?></td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%;"id='canthfinalcf'><?php echo $form->$canthfinalcf->output ?></td>
													<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%;"id='totalcf'><?php echo$form->$totalcf->output ?></td>
												</tr>
												<tr style="background-color: #FFEB3B; font-weight: bold; border: 1px solid #D6D8DA;">
													<td colspan="4" style="text-align: center; border: 1px solid #D6D8DA;">Costo total de producción</td>
													<td style="text-align: center; border: 1px solid #D6D8DA;" id='costotp'><?php echo $form->$costotp->output ?></td>
												</tr>
											<?php } ?>
										</tbody>
									</table>
								</td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
			<!-- productos terminados -->
			<tr>
				<td valign="top" colspan="6" style="padding: 0; text-align: center;">
					<div style="display: inline-block; text-align: left;">
						<table style="width: 100%; border: 0px outset #EDDA4E;" cellpadding="1" cellspacing="0">
							<tr>
								<td style="vertical-align: top; height: 25px;">
									<table style="width: 100%; border: 0;" cellpadding="0" cellspacing="0">
										<tr>
											<td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF;">Productos terminados</td>
										</tr>
										<tr>
											<td style="vertical-align: top;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height:150px;" id="tsalida6">
																<tr id="__PNPL6__">
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 160px;" align="center">Descripcion</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Bultos</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Kgrs</td>
																	<td class="littletablerowth" style="color: #437BA5; font-size: 8pt; width: 140px;" align="center">Costo Total</td>
																	<td class="littletablerowth" style="text-align: center;"><a href="#" onclick="add_items6()" title="Agregar"><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
																</tr>
																<?php
																	$max_iterations = min($form->max_rel_count['resumpremisa'], 4); // Cambia 10 por el límite deseado
																	for ($i = 0; $i < $max_iterations; $i++) {
																		$it_detallept        = "detallept_${i}";
																		$it_bultost          = "bultost_${i}";
																		$it_kgrter           = "kgrter_${i}";
																		$it_costotterm       = "costotterm_${i}";
																?>
																<tr id='tr_resumpremisa2_<?php echo $i; ?>' style='width:80%;'>
																	<td style="width: 140px;"><?php echo $form->$it_detallept->output; ?></td>
																	<td style="width: 140px;"><?php echo $form->$it_bultost->output; ?></td>
																	<td style="width: 140px;"><?php echo $form->$it_kgrter->output; ?></td>
																	<td style="width: 140px;"><?php echo $form->$it_costotterm->output; ?></td>
																	<td align='center' style="width: 140px;"><a href='#' id="del_items6<?php echo $i ?>" title='Eliminar fila' onclick='del_items6(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
																</tr>
																<?php } ?>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
									<!-- Sección Parte 2 productos terminados -->
									<table style="width: 100%; border: 0; margin-top: 10px;" cellpadding="0" cellspacing="0">
										<tr>
											<td style="vertical-align: top;">
												<table style="width: 100%; border: 1px outset #D6D8DA;">
													<tr>
														<td>
															<table style="width: 100%; border: 0px outset #FEB404; overflow-y: auto; overflow-x: hidden; display: block; height:110px;" id="tsalida6">
																<tr>
																	<td class="littletableheader"><strong><?php echo $form->totalbul->label ?>&nbsp;</strong></td>
																	<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalbul'><?php echo nformat($form->totalbul->value) ?>&nbsp;</td>
																	<td class="littletableheader"><strong><?php echo $form->totalkgr->label ?>&nbsp;</strong></td>
																	<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalkgr'><?php echo nformat($form->totalkgr->value) ?>&nbsp;</td>
																	<td class="littletableheader"><strong><?php echo $form->totalcantto->label ?>&nbsp;</strong></td>
																	<td style='font-size: 22px; font-weight: bold; text-align: right;'id='totalcantto'><?php echo nformat($form->totalcantto->value) ?>&nbsp;</td>
																</tr>
																<tr>
																	<td class="littletableheader" style='background:#FFC000;'><strong>Costo Kgr</strong></td>
																	<td style="background:#FFC000;text-align: center; border: 1px solid #D6D8DA;" id='costoxkgr'><?php echo $form->$costoxkgr->output ?></td>
																</tr>
																<tbody>
																	<?php
																		$max_iterations = min($form->max_rel_count['resumpremisa'], 1); // Cambia 10 por el límite deseado
																		for ($i = 0; $i < $max_iterations; $i++) {
																			$preciovent     = "preciovent_${i}";
																			$margen         = "margen_${i}";
																		?>
																		<tr>
																			<td class="littletableheader">Precio de Venta</td>
																			<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%; "><?php echo $form->$preciovent->output ?>&nbsp;</td>
																			<td style="width: 150px;"></td>
																			<td class="littletableheader">Margen</td>
																			<td style="text-align: right; border: 1px solid #D6D8DA; width: 1%; "><?php echo $form->$margen->output ?>&nbsp;</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
		</table>
	</div>
	<div id="tab0" style="background: #FFFFFF; height: auto; display: flex; flex-direction: column; justify-content: center; align-items: center; overflow-x: auto;">
		<h1 style="font-size: 36px; color: #2E7EB5;">Premisas</h1>
		<table style="width: 80%; border-collapse: collapse; table-layout: fixed; margin-bottom: 20px;">
			<tbody>
				<?php
					$max_iterations = min($form->max_rel_count['premisa'], 1); // Cambia 10 por el límite deseado
					for ($i = 0; $i < $max_iterations; $i++) {
						$dolarbcv       = "dolarbcv_${i}";
						$dolarprom      = "dolarprom_${i}";
						$diaslm         = "diaslm_${i}";
						$horasl         = "horasl_${i}";
						$cestat  		= "cestat_${i}";
						$sueldmm  	    = "sueldmm_${i}";
						$bonot          = "bonot_${i}";
						$vacaano  	    = "vacaano_${i}";
						$utilidaano     = "utilidaano_${i}";
						$antiguedadano  = "antiguedadano_${i}";
						$vacames  	    = "vacames_${i}";
						$utilidames     = "utilidames_${i}";
						$antiguedadmes  = "antiguedadmes_${i}";
						$sso  			= "sso_${i}";
						$parof 		    = "parof_${i}";
						$faov           = "faov_${i}";
						$inces          = "inces_${i}";
					?>
					<tr>
						<td style="vertical-align: top; padding: 10px;">
							<table style="width: 100%; border: 1px solid #D6D8DA; border-collapse: collapse; margin-bottom: 10px;">
								<tr>
									<th colspan="2" style="background-color: #E8F4E8; color: green; text-align: center; border: 1px solid #D6D8DA;">Indicadores Financieros</th>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Dólar Promedio</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='dolarpromp'><?php echo $form->$dolarprom->value ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Dólar Referencial BCV</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right;' id='dolarbcvp'><?php echo $form->$dolarbcv->value ?>&nbsp;</td>
								</tr>
							</table>
							<table style="width: 100%; border: 1px solid #D6D8DA; border-collapse: collapse; margin-bottom: 10px;">
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Días laborables mes</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right;' id='diaslmp'><?php echo $form->$diaslm->output ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Horas laborables día</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='horaslp'><?php echo $form->$horasl->output ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Cesta Ticket Mensual</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='cestatp'><?php echo $form->$cestat->output ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Sueldo Mínimo Mes</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='sueldmmp'><?php echo $form->$sueldmm->output ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Bono de transporte</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='bonotp'><?php echo $form->$bonot->output ?>&nbsp;</td>
								</tr>
							</table>
						</td>
						<td style="vertical-align: top; padding: 10px;">
							<table style="width: 100%; border: 1px solid #D6D8DA; border-collapse: collapse; margin-bottom: 10px;">
								<tr>
									<th colspan="3" style="background-color: #E8F4E8; color: green; text-align: center; border: 1px solid #D6D8DA;">Beneficios Laborales</th>
								</tr>
								<tr>
									<th></th>
									<th style="text-align: center; border: 1px solid #D6D8DA;">Año</th>
									<th style="text-align: center; border: 1px solid #D6D8DA;">Mes</th>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Vacaciones</td>
									<td class="littletableheader" style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='vacaanop'><strong><?php echo $form->$vacaano->output ?>&nbsp;</strong></td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='vacamesp'><?php echo $form->$vacames->output ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Utilidades</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='utilidaanop'><?php echo $form->$utilidaano->output ?>&nbsp;</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='utilidamesp'><?php echo $form->$utilidames->output ?>&nbsp;</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Antigüedad</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='antiguedadanop'><?php echo $form->$antiguedadano->output ?>&nbsp;</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='antiguedadmesp'><?php echo $form->$antiguedadmes->output ?>&nbsp;</td>
								</tr>
							</table>
							<table style="width: 100%; border: 1px solid #D6D8DA; border-collapse: collapse; margin-bottom: 10px;">
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">S.S.O.</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' ><?php echo $form->$sso->output ?>&nbsp;%</td>
									<td style="text-align: right; border: 1px solid #D6D8DA;">sueldo Normal</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">Paro Forzoso</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='parofp'><?php echo $form->$parof->output ?>&nbsp;%</td>
									<td style="text-align: right; border: 1px solid #D6D8DA;">sueldo Normal</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">F.A.O.V.</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' ><?php echo $form->$faov->output ?>&nbsp;%</td>
									<td style="text-align: right; border: 1px solid #D6D8DA;">sueldo Normal</td>
								</tr>
								<tr>
									<td style="text-align: left; border: 1px solid #D6D8DA;">INCE</td>
									<td style='font-size: 12px; font-weight: bold; text-align: right; border: 1px solid #D6D8DA;' id='incesp'><?php echo $form->$inces->output ?>&nbsp;%</td>
									<td style="text-align: right; border: 1px solid #D6D8DA;">Total Asignaciones</td>
								</tr>
							</table>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>
<?php echo $form_end; ?>
