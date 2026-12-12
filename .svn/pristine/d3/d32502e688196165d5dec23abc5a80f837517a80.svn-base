<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

$ccampos=$form->detail_fields['itprods'];
$campos='<tr id="tr_itprod1_<#i#>">';
$campos.=' <td class="littletablerow" style="text-align:right;"><#i#></td>';
$campos.=' <td class="littletablerow">'.$ccampos['tipo']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['tp']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['codigo']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['descrip']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['und']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['cana']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['kgs']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['costobs']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['costod']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['importebs']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['imported']['field'].'</td>';
$campos.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items1(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($campos);

$ccampos2=$form->detail_fields['itprode'];
$campos2='<tr id="tr_itprod2_<#i#>">';
$campos2.=' <td class="littletablerow" style="text-align:right;"><#i#></td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['tipo2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['tp2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['codigo2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['descrip2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['und2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['cana2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['kgs2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['costobs2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['costod2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['importebs2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['imported2']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['pp']['field'].'</td>';
$campos2.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_items2(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos2=$form->js_escape($campos2);

echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
	$(document).ready(function() {

		applyLogicToAll();

		// Detectar cambios en el valor de estacion 
		$("#estacion").on("change input", function () {
			console.log("Cambio detectado en estacion:", $(this).val());
			applyLogicToAll();
		});

		// // Ejecutar calc pasando el id del elemento que se edita
		// $(document).on("input change", "input[id^='cana_']", function () {
		// 	var id = $(this).attr("id").split("_")[1]; // Obtener el número del id
		// 	canaescribe(id); 
		// });
		// $(document).on("input change", "input[id^='cana_']", function () {
		// 	var id = $(this).attr("id").split("_")[1]; // Obtener el número del id
		// 	canaescribe2(id); 
		// });
		// Opcional:  ojo si necesario
		// setInterval(applyLogicToAll, 1000); // Reaplica cada segundo
	});
	function applyLogicToAll(){
		$("select[id^='tp2_']").each(function () {
			var id = $(this).attr("id").split("_")[1]; 
			cambiatp2(id);
		});
	}

	var itprods_cont =<?php echo $form->max_rel_count['itprods']; ?>;
	var itprode_cont =<?php echo $form->max_rel_count['itprode']; ?>;

	var itprod_cont = 0;

	function add_items1(){
		var estacion = $("#estacion").val();
		if(estacion===''){
			alert("Debe seleccionar una estacion");
		}else{
			var htm = <?php echo $campos; ?>;
			can = itprod_cont.toString();
			con = (itprod_cont+1).toString();
			htm = htm.replace(/<#i#>/g,can);
			htm = htm.replace(/<#o#>/g,con);
			$("#__PNPL1__").after(htm);
			$("#codigo_"+can).focus();
			itprod_cont=itprod_cont+1;
			componentes();
			$('input[id^="costobs_"]').hide();// campo oculto para costo en bs
			$('input[id^="costod_"]').hide();// campo oculto para costo en dolar
			$('input[id^="importebs_"]').hide();// campo oculto para importe en BS
			$('input[id^="imported_"]').hide();// campo oculto para importe en BS
		}
	}
	function add_items2(){

		var estacion = $("#estacion").val();
		if(estacion===''){
			alert("Debe seleccionar una estacion");
		}else{
			var htm = <?php echo $campos2; ?>;
			can = itprod_cont.toString();
			con = (itprod_cont+1).toString();
			htm = htm.replace(/<#i#>/g,can);
			htm = htm.replace(/<#o#>/g,con);
			$("#__PNPL2__").after(htm);
			$("#codigo2_"+can).focus();
			itprod_cont=itprod_cont+1;
			$('input[id^="costobs2_"]').hide();// campo oculto para costo en bs
			$('input[id^="costod2_"]').hide();// campo oculto para costo en dolar
			$('input[id^="importebs2_"]').hide();// campo oculto para importe en BS
			$('input[id^="imported2_"]').hide();// campo oculto para importe en BS2
			$('input[id^="pp_"]').hide();// campo oculto para importe en BS2

			applyLogicToAll(); //para que no salgan las otras opciones ojo lo pidio el sr marcos 
		}
	}
	function del_items1(id){
		id = id.toString();
		$('#tr_itprod1_'+id).remove();
	}
	function del_items2(id){
		id = id.toString();
		$('#tr_itprod2_'+id).remove();
	}
	function estacambia(){
		var arr		= $('input[name^="codigo_"]');
		var estacion= $("#estacion").val();
		var bandera	= $("#bandera").text();
		var cuenta	= 0;

		jQuery.each(arr, function() {
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				cuenta++;
			}
		});

		if(cuenta>0){
			if(estacion!=bandera){
				var r = confirm("Tiene valores insertados, si continua con este cambio se limpiara el formulario");
				if(r){
					limpiarform();
					$("#bandera").text(estacion);
				}else{
					$("#estacion").val(bandera);
				}
			}
		}else{
			$("#bandera").text(estacion);
		}
	}
	function componentes(){
		var arr		= $('input[name^="codigo_"]');
		var estacion= $("#estacion").val();
		var ind		= itprod_cont-1;
		var pprecio	= document.createElement("select");

		$.ajax({
			url: "<?php echo site_url('inventario/prod/bcomponentes'); ?>",
			dataType: "json",
			type: "POST",
			data: {"estacion": estacion},
			success: function(data){
				pprecio.addEventListener("change", function() {
					var selectedOptionIndex = pprecio.selectedIndex;
					var precio = pprecio.options[selectedOptionIndex].value;
				});

				pprecio.setAttribute("id"    	, "tp_"+ind);
				pprecio.setAttribute("name"  	, "tp_"+ind);
				pprecio.setAttribute("class" 	, "select");
				pprecio.setAttribute("style" 	, "width: 100px");
				pprecio.setAttribute("onchange" , "estacambia("+ind+",this)");

				$.each(data.componentes, function(index, value){
					console.log(value);
					id = index.toString();
					opt=document.createElement("option");
					opt.text =value.descrip;
					opt.value=value.codcomp;
					pprecio.add(opt,null);

					$("#tp_"+ind).replaceWith(pprecio);
				});

				/*
				console.log(ind);
				$("#tp_"+ind).empty();

				var optionText = 'Seleccionar';
				var optionValue= '';

				$('#tp_'+ind).append($('<option>').val(optionValue).text(optionText));

				$.each(data.componentes, function(index, value){
					var optionText = value.descrip;
					var optionValue= value.codcomp;

					$('#tp_'+ind).append($('<option>').val(optionValue).text(optionText));
				});
				*/
			}
		});
	}

	function limpiarform(){
		var arr	= $('input[name^="codigo_"]');
		var arr2= $('input[name^="codigo2_"]');

		jQuery.each(arr, function() {
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#tr_itprod1_'+ind).remove();
			}
		});

		jQuery.each(arr2, function() {
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				$('#tr_itprod2_'+ind).remove();
			}
		});

		add_items1();
		add_items2();
	}
	function cambiatp2(id) {
		id = id.toString();
		var estacion = $("#estacion").val();
		
		var tp = $("#tp2_" + id); 
		tp.val(""); // Limpia cualquier selección previa

		if(estacion === '01'){
			tp.find("option[value='TERM']").hide();
			tp.find("option[value='EMBA']").hide();

			if(tp.find("option[value='SEMI']").length) {
            	tp.val("SEMI");
       		}
		}else if(estacion === '02'){
			tp.find("option[value='TERM']").hide();
			tp.find("option[value='EMBA']").hide();
			if(tp.find("option[value='SEMI']").length){
            	tp.val("SEMI");
       		}
		}else if(estacion === '03'){
			tp.find("option[value='TERM']").hide();
			tp.find("option[value='EMBA']").hide();
			if(tp.find("option[value='SEMI']").length){
            	tp.val("SEMI");
       		}
		}else if(estacion === '04'){
			tp.find("option[value='TERM']").hide();
			tp.find("option[value='EMBA']").hide();
			if(tp.find("option[value='SEMI']").length){
            	tp.val("SEMI");
       		}
		}else if(estacion === '05'){
			tp.find("option[value='TERM']").hide();
			tp.find("option[value='EMBA']").hide();
			if(tp.find("option[value='SEMI']").length){
            	tp.val("SEMI");
       		}
		}else if(estacion === '06'){
			tp.find("option[value='SEMI']").hide();
			tp.find("option[value='EMBA']").hide();
			if(tp.find("option[value='TERM']").length){
            	tp.val("TERM");
       		}
		}else if(estacion === '07'){
			tp.find("option[value='SEMI']").hide();
			tp.find("option[value='EMBA']").hide();

			if(tp.find("option[value='TERM']").length){
            	tp.val("TERM");
       		}
		}
	}
	function cambiatp(id){
		id 		= id.toString();
		var tp 	= $("#tp_"+id).val();

		$("#und_"+id).empty();
		$.ajax({
			url: "<?php echo site_url('inventario/prod/getunidad'); ?>",
			dataType: "json",
			type: "POST",
			data: {"tp":tp},
			success: function(data){
				$('#und_'+id).val(data.unidad);
				var und	= data.unidad;
				if(und=='KG'){
					var cana = $("#cana_"+id).val();
					$("#kgs_"+id).val(cana);
				}else{
					$("#kgs_"+id).val(0);
				}
				$('#kgs_'+id).prop("readonly", true);
			}
		});
		cambiatp2(id)
	}

	function autcomp2(id){
		id 		= id.toString();
		var tp 	= $("#tp2_"+id).val();
		var estacion = $("#estacion").val();

		$('#codigo2_'+id).autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url:  "<?php echo site_url('ajax/buscasinventrada_prodc'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term.trim(),"estacion":estacion,"tp":tp},
					success:
						function(data){
							var sugiere = [];
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$('#codigo2_'+id).attr("readonly", "readonly");
				$('#descrip2_'+id).val(ui.item.descrip);
				$("#cana2_"+id).focus();
				$('#und2_'+id).val(ui.item.unidad);
			}
		});
	}

	function autcomp(id){
		id 		= id.toString();
		var tp 	= $("#tp_"+id).val();
		var estacion = $("#estacion").val();

		if(tp=='MO'){
			$('#codigo_'+id).autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "<?php echo site_url('ajax/buscaencargados_prodc'); ?>",
						type: "POST",
						dataType: "json",
						data: {"q":req.term.trim()},
						success:
							function(data){
								var sugiere = [];
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$('#codigo_'+id).attr("readonly", "readonly");
					$('#descrip_'+id).val(ui.item.descrip);
					$("#cana_"+id).focus();
				}
			});
		}

		if(tp=='MP' || tp=='PP' || tp=='PT'|| tp=='EMP'||tp=='BULTO'){
			$('#codigo_'+id).autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "<?php echo site_url('ajax/buscasinv_prodc'); ?>",
						type: "POST",
						dataType: "json",
						data: {"q":req.term.trim(),"estacion":estacion,"tp":tp},
						success:
							function(data){
								var sugiere = [];
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$('#codigo_'+id).attr("readonly", "readonly");
					$('#descrip_'+id).val(ui.item.descrip);
					$("#cana_"+id).focus();
				}
			});

		}

		if(tp=='MAQ'){
			$('#codigo_'+id).autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "<?php echo site_url('ajax/buscamaq_prodc'); ?>",
						type: "POST",
						dataType: "json",
						data: {"q":req.term.trim()},
						success:
							function(data){
								var sugiere = [];
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$('#codigo_'+id).attr("readonly", "readonly");
					$('#descrip_'+id).val(ui.item.descrip);
					$("#cana_"+id).focus();
				}
			});
		}
		cambiatp(id);
	}
	function canaescribe(id){
		id 		= id.toString();
		var und	= $("#und_"+id).val();

		if(und=='KG'){
			var cana = $("#cana_"+id).val();
			$("#kgs_"+id).val(cana);
		}
		calc(id);
	}
	var sumtota = 0; 
	var totalImporteBs = 0;
	var totalImporteD = 0;
	var totaMp=0
	var cnt1 = 0, cnt2 = 0, cnt3 = 0, cnt4 = 0, cnt5 = 0,cnt6 = 0,cnt7=0;

	function calc(id){

		var estacion = $("#estacion").val();

		// Obtener valores necesarios
		var costobs   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='CAFEVE'")); ?>);
		var costod    = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT pondd FROM sinv WHERE codigo='CAFEVE'")); ?>);
		var tasadolar = parseFloat(<?php echo json_encode($this->datasis->tasadolar()); ?>);
		var manoo     = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT valor FROM valores WHERE nombre ='MANOOB'")); ?>);
		var cargaF    = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT valor FROM valores WHERE nombre ='CARGAF'")); ?>);

		//costo bs zaranda 1
		var costobs01   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='01' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);
		//costo de seleccion
		var costobs02   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='02' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);
		//costo del tostado
		var costobs03   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='03' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);
		//costo zaranda2
		var costobs04   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='04' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);
		//costo seleccion2
		var costobs05   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='05' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);
		// molido
		var costobs06   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='06' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);
		//empaquetados
		var costobs07   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT b.costobs FROM prod a JOIN itprode b ON a.numero=b.numero WHERE b.tipo='E' AND a.estacion ='07' GROUP BY a.numero ORDER BY a.estampa DESC LIMIT 1")); ?>);

		// EMPAQUES

		var emp1kgbs   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP1KG'")); ?>);
		var emp1kgd    = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP1KG'")); ?>);
		var emp500gbs  = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP500G'")); ?>);
		var emp500gd   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP500G'")); ?>);
		var emp250gbs  = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP250G'")); ?>);
		var emp250gd   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP250G'")); ?>);
		var emp250negbs= parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP250NE'")); ?>);
		var emp250negd = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP250NE'")); ?>);

		//BULTOS
		var bult1kgbs  = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT1KG'")); ?>);
		var bult1kgd   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT1KG'")); ?>);
		var bult250kgbs= parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT250G'")); ?>);
		var bult250kgd = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT250G'")); ?>);
		var bult500bs  = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT500G'")); ?>);
		var bult500d   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT500G'")); ?>);
		var bult5kbs   = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT5K'")); ?>);
		var bult5kd    = parseFloat(<?php echo json_encode($this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT5K'")); ?>);

		// Obtener valores de los inputs
		var codigo = $("#codigo_" + id).val(); // Código del producto
		var tp     = $("#tp_" + id).val(); // Tipo de operación
		var cana   = parseFloat($("#cana_" + id).val()) || 0; // Cantidad ingresada

		var importetotabs = 0, importetotabsmo = 0, importetotabsmaq = 0, costonew =0;

		if(estacion === '01'){//ZARANDA
			switch (tp) {
				case 'MP':
					$("#costobs_" + id).val(costobs.toFixed(2));
					$("#costod_" + id).val(costod.toFixed(2));
					importetotabs = cana * costobs;
					$("#importebs_" + id).val(importetotabs.toFixed(2));

					var importetotald = importetotabs / tasadolar;
					$("#imported_" + id).val(importetotald.toFixed(2));
					cnt1=cana;
					break;

				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;

				case 'MAQ':
					if(cana > 0 && importetotabsmo === 0){
						console.log("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						importetotabsmo = cana * manoo;
					}
					$("#costobs_" + id).val(0);

					importetotabsmaq = importetotabsmo * (cargaF / 100);
					// $("#importebs_" + id).val(importetotabsmaq.toFixed(2));
					$("#importebs_" + id).val(0);

					var importetotaldmaq = importetotabsmaq / tasadolar;
					// $("#imported_" + id).val(importetotaldmaq.toFixed(2));
					$("#imported_" + id).val(0);

					break;
			}
			// Actualizar las variables globales para la suma general
			totalImporteBs += importetotabs + importetotabsmo + importetotabsmaq;
			totalImporteD += (importetotabs + importetotabsmo + importetotabsmaq) / tasadolar;

		}else if(estacion === '02'){//SELECCION
			switch (tp){
				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;
				case 'PP':
					if(codigo == "PASILLAZ"){
						$("#costobs_" + id).val(costobs01.toFixed(2));
						costod = costobs01/tasadolar

						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs01;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt1=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVEZB1"){ 
						$("#costobs_" + id).val(costobs01.toFixed(2));
						costod = costobs01/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs01;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt2=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVEZA3"){
						$("#costobs_" + id).val(costobs01.toFixed(2));
						costod = costobs01/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs01;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt3=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZA2"){
						$("#costobs_" + id).val(costobs01.toFixed(2));
						costod = costobs01/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs01;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt4=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZA1"){
						$("#costobs_" + id).val(costobs01.toFixed(2));
						costod = costobs01/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs01;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt5=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
				break;
			}
		}else if(estacion === '03'){//TOSTADO
			switch (tp) {
				case 'PP':
					if(codigo == "PASILLAS"){
						$("#costobs_" + id).val(costobs02.toFixed(2));
						costod = costobs02/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs02;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt1=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVESB1"){ 
						$("#costobs_" + id).val(costobs02.toFixed(2));
						costod = costobs02/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs02;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt2=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVESA3"){
						$("#costobs_" + id).val(costobs02.toFixed(2));
						costod = costobs02/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs02;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt3=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVESA2"){
						$("#costobs_" + id).val(costobs02.toFixed(2));
						costod = costobs02/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs02;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt4=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVESA1"){
						$("#costobs_" + id).val(costobs02.toFixed(2));
						costod = costobs02/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs02;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt5=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2)); 
					}
					break;

				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;

				case 'MAQ':
					if (cana > 0 && importetotabsmo === 0) {
						console.log("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						importetotabsmo = cana * manoo;
					}
					$("#costobs_" + id).val(0);

					importetotabsmaq = importetotabsmo * (cargaF / 100);
					// $("#importebs_" + id).val(importetotabsmaq.toFixed(2));
					$("#importebs_" + id).val(0);


					var importetotaldmaq = importetotabsmaq / tasadolar;
					// $("#imported_" + id).val(importetotaldmaq.toFixed(2));
					$("#imported_" + id).val(0);

					break;
			}
		}else if(estacion === '04'){//ZARANDA2
			switch (tp) {
				case 'MP':
					if(codigo == "PASILLAT") {
						$("#costobs_" + id).val(costobs03.toFixed(2));
						costod = costobs03/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs03;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt1=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVETB1"){ 
						$("#costobs_" + id).val(costobs03.toFixed(2));
						costod = costobs03/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs03;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt2=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVETA3"){
						$("#costobs_" + id).val(costobs03.toFixed(2));
						costod = costobs03/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs03;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt3=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVETA2"){
						$("#costobs_" + id).val(costobs03.toFixed(2));
						costod = costobs03/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs03;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt4=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVETA1"){
						$("#costobs_" + id).val(costobs03.toFixed(2));
						costod = costobs03/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs03;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt5=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
					break;
				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;
				case 'MAQ':
					if (cana > 0 && importetotabsmo === 0) {
						console.log("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						importetotabsmo = cana * manoo;
					}
					$("#costobs_" + id).val(0);

					importetotabsmaq = importetotabsmo * (cargaF / 100);
					// $("#importebs_" + id).val(importetotabsmaq.toFixed(2));
					$("#importebs_" + id).val(0);


					var importetotaldmaq = importetotabsmaq / tasadolar;
					// $("#imported_" + id).val(importetotaldmaq.toFixed(2));
					$("#imported_" + id).val(0);

					break;
			}
		}else if(estacion === '05'){//SELECCION2
			switch (tp){
				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;
				case 'PP':
					if(codigo == "PASILLAZ2"){
						$("#costobs_" + id).val(costobs04.toFixed(2));
						costod = costobs04/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs04;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt1=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVEZ2B1"){ 
						$("#costobs_" + id).val(costobs04.toFixed(2));
						costod = costobs04/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs04;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt2=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CAFEVEZ2A3"){
						$("#costobs_" + id).val(costobs04.toFixed(2));
						costod = costobs04/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs04;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt3=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2A2"){
						$("#costobs_" + id).val(costobs04.toFixed(2));
						costod = costobs04/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs04;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt4=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2A1"){
						$("#costobs_" + id).val(costobs04.toFixed(2));
						costod = costobs04/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs04;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						cnt5=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
				break;
			}
		}else if(estacion === '06'){//MOLIDO
			switch (tp) {
				case 'PP':
					if(codigo == "PASILLAZ2S"){
						$("#costobs_" + id).val(costobs05.toFixed(2));
						costod = costobs05/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs05;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt1=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2SB1"){ 
						$("#costobs_" + id).val(costobs05.toFixed(2));
						costod = costobs05/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs05;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt2=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2SA3"){
						$("#costobs_" + id).val(costobs05.toFixed(2));
						costod = costobs05/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs05;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt3=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2)); 
					}else if(codigo == "CAFEVEZ2SA2"){
						$("#costobs_" + id).val(costobs05.toFixed(2));
						costod = costobs05/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs05;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt4=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZS2A1"){
						$("#costobs_" + id).val(costobs05.toFixed(2));
						costod = costobs05/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs05;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt5=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
					break;
				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;

				case 'MAQ':
					if(cana > 0 && importetotabsmo === 0){
						console.log("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						importetotabsmo = cana * manoo;
					}
					$("#costobs_" + id).val(0);

					importetotabsmaq = importetotabsmo * (cargaF / 100);
					// $("#importebs_" + id).val(importetotabsmaq.toFixed(2));
					$("#importebs_" + id).val(0);

					var importetotaldmaq = importetotabsmaq / tasadolar;
					// $("#imported_" + id).val(importetotaldmaq.toFixed(2));
					$("#imported_" + id).val(0);

					break;
			}
		}else if(estacion === '07'){//EMPAQUETADO
			costonew = (codigo==='MOLIDOTIPO2' || codigo==='MOLIDOTIPO1') ? costobs06 :costobs05;
			switch (tp) {
				case 'PP':
					if (codigo == "PASILLAZ2S"){
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt1=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2SB1"){ 
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt2=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2SA3"){
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt3=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "CAFEVEZ2SA2"){
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt4=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2)); 
					}else if(codigo == "CAFEVEZS2A1"){
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt5=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "MOLIDOTIPO2"){
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt6=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo == "MOLIDOTIPO1"){
						$("#costobs_" + id).val(costonew.toFixed(2));
						costod = costonew/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costonew;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						cnt7=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
					break;
				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;
				case 'MAQ':
					if (cana > 0 && importetotabsmo === 0) {
						console.log("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						importetotabsmo = cana * manoo;
					}
					$("#costobs_" + id).val(0);

					importetotabsmaq = importetotabsmo * (cargaF / 100);
					// $("#importebs_" + id).val(importetotabsmaq.toFixed(2));
					$("#importebs_" + id).val(0);


					var importetotaldmaq = importetotabsmaq / tasadolar;
					// $("#imported_" + id).val(importetotaldmaq.toFixed(2));
					$("#imported_" + id).val(0);

					break;
				case 'EMP':
					if(codigo === "EMP1KG" ) {
						$("#costobs_" + id).val(emp1kgbs.toFixed(2));
						costod = emp1kgbs/emp1kgd //para transformar $ ya que en algunos casos en sinv el valor esta en 0 y se toma la tasa que esta registrada para sacar el costo en $$
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * emp1kgbs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; //tasa del dia
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo === "EMP500G"){
						$("#costobs_" + id).val(emp500gbs.toFixed(2));
						costod = emp500gbs/emp500gd;
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * emp500gbs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; 
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo === "EMP250G"){
						$("#costobs_" + id).val(emp250gbs.toFixed(2));
						costod = emp250gbs/emp250gd;
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * emp250gbs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; 
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo === "EMP250NE"){
						$("#costobs_" + id).val(emp250negbs.toFixed(2));
						costod = emp250negbs/emp250negd;
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * emp250negbs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; 
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
				break;
			}
		}else if(estacion === '08'){//EMBALAJE
			switch (tp) {
				case 'PT':
					if (codigo == "CG1K") {
						$("#costobs_" + id).val(costobs07.toFixed(2));
						costod = costobs07/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs07;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						// cnt1=cana;
						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CM1K"){ 
						$("#costobs_" + id).val(costobs07.toFixed(2));
						costod = costobs07/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs07;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						// cnt2=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CM250"){
						$("#costobs_" + id).val(costobs07.toFixed(2));
						costod = costobs07/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs07;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						// cnt3=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CM250DEGU"){
						$("#costobs_" + id).val(costobs07.toFixed(2));
						costod = costobs07/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs07;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						// cnt4=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));

					}else if(codigo == "CM500"){
						$("#costobs_" + id).val(costobs06.toFixed(2));
						costod = costobs06/tasadolar
						$("#costod_" + id).val(costod.toFixed(2));
						importetotabs = cana * costobs06;
						$("#importebs_" + id).val(importetotabs.toFixed(2));
						// cnt5=cana;

						var importetotald = importetotabs / tasadolar;
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
					break;
				case 'MO':
					$("#costobs_" + id).val(manoo.toFixed(2));
					importetotabsmo = cana * manoo;
					$("#importebs_" + id).val(importetotabsmo.toFixed(2));
					costod = manoo/tasadolar
					$("#costod_" + id).val(costod.toFixed(2));
					var importetotaldmo = importetotabsmo / tasadolar;
					$("#imported_" + id).val(importetotaldmo.toFixed(2));
					break;
				case 'MAQ':
					if (cana > 0 && importetotabsmo === 0) {
						console.log("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						importetotabsmo = cana * manoo;
					}
					$("#costobs_" + id).val(0);

					importetotabsmaq = importetotabsmo * (cargaF / 100);
					// $("#importebs_" + id).val(importetotabsmaq.toFixed(2));
					$("#importebs_" + id).val(0);


					var importetotaldmaq = importetotabsmaq / tasadolar;
					// $("#imported_" + id).val(importetotaldmaq.toFixed(2));
					$("#imported_" + id).val(0);

					break;
				case 'BULTO':
					if(codigo === "BULT1KG" ) {
						costobs =bult1kgbs*bult1kgd; // el costo en bs no se guarda entonces aca se saca 
						$("#costobs_" + id).val(costobs.toFixed(2));
						// costod = emp1kgbs/emp1kgd //para transformar $ ya que en algunos casos en sinv el valor esta en 0 y se toma la tasa que esta registrada para sacar el costo en $$
						$("#costod_" + id).val(bult1kgd.toFixed(2));
						importetotabs = cana * costobs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; //tasa del dia
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo === "BULT250G"){
						costobs =bult250kgbs*bult250kgd; // el costo en bs no se guarda entonces aca se saca 

						$("#costobs_" + id).val(costobs.toFixed(2));
						// costod = emp500gbs/emp500gd;
						$("#costod_" + id).val(bult250kgd.toFixed(2));
						importetotabs = cana * costobs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; 
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo === "BULT500G"){
						costobs =bult500bs*bult500d; // el costo en bs no se guarda entonces aca se saca 
						$("#costobs_" + id).val(costobs.toFixed(2));
						// costod = emp250gbs/emp250gd;
						$("#costod_" + id).val(bult500d.toFixed(2));
						importetotabs = cana * costobs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; 
						$("#imported_" + id).val(importetotald.toFixed(2));
					}else if(codigo === "BULT5K"){
						costobs =bult5kbs*bult5kd; // el costo en bs no se guarda entonces aca se saca 

						$("#costobs_" + id).val(costobs.toFixed(2));
						// costod = emp250negbs/emp250negd;
						$("#costod_" + id).val(bult5kd.toFixed(2));
						importetotabs = cana * costobs;
						$("#importebs_" + id).val(importetotabs.toFixed(2));

						var importetotald = importetotabs / tasadolar; 
						$("#imported_" + id).val(importetotald.toFixed(2));
					}
				break;

			}
		}
		totaMp = cnt1+cnt2+cnt3+cnt4+cnt5+cnt6+cnt7;
		console.log("Total Materia prima", totaMp);
	   var reta =  totaMp;
	
	   $("#totalap").text(reta.toFixed(2));
	   $("input[name='totalap']").val(reta.toFixed(2)); 
	}

	function canaescribe2(id){
		id 		= id.toString();
		var und	= $("#und2_"+id).val();
		var cana = $("#cana2_"+id).val();
		$("#kgs2_"+id).val(cana);
		calc2(id);
	}
	var  totalCant = 0;
	var cant1 = 0, cant2 = 0, cant3 = 0, cant4 = 0, cant5 = 0,cant6 = 0,cant7 =0;
	function calc2(id) {
		var estacion = $("#estacion").val();
		var codigo = $("#codigo2_" + id).val();
		var cana = parseFloat($("#cana2_" + id).val()) || 0;

		if(estacion === '01'){//ZARANDA
			if(codigo === "PASILLAZ" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "CAFEVEZA1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}else if(codigo === "CAFEVEZA2"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant3= cana;
			}else if(codigo === "CAFEVEZA3"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant4= cana;
			}else if(codigo === "CAFEVEZB1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant5= cana;
			}
		}else if(estacion == '02'){//SELECCION
			if(codigo === "PASILLAS" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "CAFEVESB1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}else if(codigo === "CAFEVESA3"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant3= cana;
			}else if(codigo === "CAFEVESA2"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant4= cana;
			}else if(codigo === "CAFEVESA1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant5= cana;
			}
		}else if(estacion =='03'){//TOSTADO
			if(codigo === "PASILLAT" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "CAFEVETB1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}else if(codigo === "CAFEVETA3"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant3= cana;
			}else if(codigo === "CAFEVETA2"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant4= cana;
			}else if(codigo === "CAFEVETA1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant5= cana;
			}
		}else if(estacion =='04'){//ZARANDA2
			if(codigo === "PASILLAZ2" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "CAFEVEZ2B1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}else if(codigo === "CAFEVEZ2A3"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant3= cana;
			}else if(codigo === "CAFEVEZ2A2"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant4= cana;
			}else if(codigo === "CAFEVEZ2A1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant5= cana;
			}
		}else if(estacion == '05'){//SELECCION2
			if(codigo === "PASILLAZ2S" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "CAFEVEZ2SB1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}else if(codigo === "CAFEVEZ2SA3"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant3= cana;
			}else if(codigo === "CAFEVEZ2SA2"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant4= cana;
			}else if(codigo === "CAFEVEZS2A1"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant5= cana;
			}
		}else if(estacion =='06'){//MOLIDO
			if(codigo === "MOLIDOTIPO1" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "MOLIDOTIPO2"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}
		}else if(estacion =='07'){//EMPAQUETADO
			if(codigo === "CG1K" ) {
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant1= cana;
			}else if(codigo === "CM1K"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant2= cana;
			}else if(codigo === "CM250"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant3= cana;
			}else if(codigo === "CM250DEGU"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant4= cana;
			}else if(codigo === "CM500"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				cant5= cana;
			}
		}else if(estacion =='08'){//EMBALAJE
			if(codigo === "BULT1KG" ){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				// cant1= cana;
			}else if(codigo === "BULT250G"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				// cant2= cana;
			}else if(codigo === "BULT500G"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				// cant3= cana;
			}else if(codigo === "BULT5K"){
				$("#costobs_" + id).val(0);
				$("#costod_" + id).val(0);
				$("#importebs_" + id).val(0);
				$("#imported_" + id).val(0);
				$("#pp_" + id).val();
				// cant4= cana;
			}
		}

		totalCant = cant1+cant2+cant3+cant4+cant5+cant6+cant7;
	   	var reta =  totalCant;
		var totalp =totaMp;
		var mermat =totaMp-totalCant;
	
		$("#totalm").text(mermat.toFixed(2));
		$("input[name='totalm']").val(mermat.toFixed(2)); 

	   $("#totalac").text(reta);
	   $("input[name='totalac']").val(reta.toFixed(2)); 

	}
</script>
<?php } ?>

<table width='100%'>
	<tr>
		<td valign='top'>
			<table width='100%' style='border: 0px outset #EDDA4E;height: 350px;' cellpadding='1' cellspacing='0'>
				<tr>
					<td style='vertical-align:top;height: 25px;'>
						<table width='100%' border='0' cellpadding='0' cellspacing='0'>
							<tr>
								<td class="littletablerowth" style='background: #4C6C84;text-align:center;font-size:12pt;font-weight:bold;color:#FFFFFF;'>PROCESO DE PRODUCCION</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td style='vertical-align:top;height: 40px;'>
						<table style='vertical-align:top;width:100%;border: 1px outset #D6D8DA;'>
							<tr>
								<td style='font-size:9pt; background: #D6D8DA;text-align:center;font-weight:bold;'>Detalles del Proceso</td>
							</tr>
							<tr>
								<td>
									<table style='border: 0px outset #FEB404;width:100%;height: 39px;' id='tdetalles'>
										<tr>
											<td class="littletablerowth" style='font-size:8pt;'>Estaci&oacute;n</td>
											<td><?php echo $form->estacion->output; ?></td>
											<td class="littletablerowth" style='font-size:8pt;'>Fecha</td>
											<td><?php echo $form->fecha->output; ?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td style='vertical-align:top;height: 100px;'>
						<table style='vertical-align:top;width:100%;border: 1px outset #D6D8DA;'>
							<tr>
								<td style='font-size:9pt; background: #D6D8DA;text-align:center;font-weight:bold;'>Material, Insumos y Recursos Usados</td>
							</tr>
							<tr>
								<td>
									<table style='border: 0px outset #FEB404;width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 98px;' id='tsalida'>
										<tr id='__PNPL1__'>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:15px;'  align='center'>Id</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:40px;'  align='center'>Tipo</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:120px;' align='center'>TP</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:60px;'  align='center'>Codigo</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:250px;' align='center'>Descrip</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:20px;'  align='center'>Unidad</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:20px;'  align='center'>Cantidad</td>
                                            <td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:20px;'  align='center'>Kg.</td>
											<td class="littletablerowth" style='text-align:center'><a href='#' onclick="add_items1()" title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
										</tr>
										<?php for($i=0;$i<$form->max_rel_count['itprods'];$i++) {
											$it_tipo  	  = "tipo_${i}";
											$it_tp  	  = "tp_${i}";
											$it_codigo	  = "codigo_${i}";
											$it_descrip	  = "descrip_${i}";
											$it_und  	  = "und_${i}";
											$it_cana  	  = "cana_${i}";
											$it_kgs  	  = "kgs_${i}";
											$it_costobs   = "costobs_${i}";
											$it_costod    = "costod_${i}";
											$it_importebs = "importebs_${i}";
											$it_imported = "imported_${i}";
										?>
										<tr id='tr_itprod1_<?php echo $i; ?>' style='width:80%;'>
											<td><?php echo $i; ?></td>
											<td><?php echo $form->$it_tipo->output;    ?></td>
											<td><?php echo $form->$it_tp->output;      ?></td>
											<td><?php echo $form->$it_codigo->output;  ?></td>
											<td><?php echo $form->$it_descrip->output; ?></td>
											<td><?php echo $form->$it_und->output;     ?></td>
											<td><?php echo $form->$it_cana->output;    ?></td>
											<td><?php echo $form->$it_kgs->output;     ?></td>
											<td><?php  $form->$it_costobs->output;     ?></td>
											<td><?php  $form->$it_costod->output;      ?></td>
											<td><?php  $form->$it_importebs->output;   ?></td>
											<td><?php  $form->$it_imported->output;   ?></td>
											<td align='center'><a href='#' id="del_items1<?php echo $i ?>" title='Eliminar fila' onclick='del_items1(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
										</tr>
										<?php } ?>
									</table>
								</tr>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td style='vertical-align:top;height: 100px;'>
						<table style='vertical-align:top;width:100%;border: 1px outset #D6D8DA;'>
							<tr>
								<td style='font-size:9pt; background: #D6D8DA;text-align:center;font-weight:bold;'>Semi_productos y/o Articulos Terminados Obtenidos </td>
							</tr>
							<tr>
								<td>
									<table style='border: 0px outset #FEB404;width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 98px;' id='tentrada'>
										<tr id='__PNPL2__'>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:15px;'  align='center'>Id</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:40px;'  align='center'>Tipo</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:120px;' align='center'>TP</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:60px;'  align='center'>Codigo</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:250px;' align='center'>Descrip</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:20px;'  align='center'>Unidad</td>
											<td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:20px;'  align='center'>Cantidad</td>
                                            <td class="littletablerowth" style='color: #437BA5;font-size:8pt;width:20px;'  align='center'>Kg.</td>
											<td class="littletablerowth" style='text-align:center'><a href='#' onclick="add_items2()" title='Agregar'><?php echo img(array('id'=>'addlinkc','src' =>"images/agrega4.png", 'height' => 14, 'alt'=>'Agregar', 'title' => 'Agregar', 'border'=>'0')); ?></a></td>
										</tr>
										<?php for($i=0;$i<$form->max_rel_count['itprode'];$i++) {
											$it_tipo  	  = "tipo2_${i}";
											$it_tp  	  = "tp2_${i}";
											$it_codigo	  = "codigo2_${i}";
											$it_descrip	  = "descrip2_${i}";
											$it_und  	  = "und2_${i}";
											$it_cana  	  = "cana2_${i}";
											$it_kgs  	  = "kgs2_${i}";
											$it_costobs2  = "costobs2_${i}";
											$it_costod2   = "costod2_${i}";
											$it_importebs2= "importebs2_${i}";
											$it_imported2 = "imported2_${i}";
											$it_pp        = "pp_${i}";

										?>
										<tr id='tr_itprod2_<?php echo $i; ?>' style='width:80%;'>
											<td><?php echo $i; ?></td>
											<td><?php echo $form->$it_tipo->output;    ?></td>
											<td><?php echo $form->$it_tp->output;      ?></td>
											<td><?php echo $form->$it_codigo->output;  ?></td>
											<td><?php echo $form->$it_descrip->output; ?></td>
											<td><?php echo $form->$it_und->output;     ?></td>
											<td><?php echo $form->$it_cana->output;    ?></td>
											<td><?php echo $form->$it_kgs->output;     ?></td>
											<td><?php  $form->$it_costobs2->output;     ?></td>
											<td><?php  $form->$it_costod2->output;      ?></td>
											<td><?php  $form->$it_importebs2->output;   ?></td>
											<td><?php  $form->$it_imported2->output;   ?></td>      
											<td><?php  $form->$it_pp->output;   ?></td>               
											<td align='center'><a href='#' id="del_items2<?php echo $i ?>" title='Eliminar fila' onclick='del_items2(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
										</tr>
										<?php } ?>
									</table>
								</tr>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td style="vertical-align: top; height: 40px; border: 1px solid #D6D8DA;">
						<table style="width: 100%; border: 1px solid #D6D8DA; border-collapse: collapse;">
							<tr>
								<td style="border: 1px solid #D6D8DA;">
									<table style="width: 100%; border: 0px outset #D6D8DA; overflow-y: auto; display: block; height: 41px; border-collapse: collapse;">
									<tr>
										<td style="font-size: 22px; font-weight: bold; text-align: left;"><strong>Produccion&nbsp;</strong></td><td style="font-size: 22px; font-weight: bold; text-align: left ;" id="totalap"><?php echo nformat($form->totalap->value); ?>&nbsp;</td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										
										<td style="font-size: 22px; font-weight: bold; text-align: left;"><strong>Producido&nbsp;</strong></td><td style="font-size: 22px; font-weight: bold; text-align: left ;" id="totalac"><?php echo nformat($form->totalac->value); ?>&nbsp;</td>
									
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td style="font-size: 22px; font-weight: bold; text-align: left;"><strong>Merma&nbsp;</strong></td><td style="font-size: 22px; font-weight: bold; text-align: left ;" id="totalm"><?php echo nformat($form->totalm->value); ?>&nbsp;</td>
									</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td style='vertical-align:top;height: 40px;'>
						<table style='vertical-align:top;width:100%;border: 1px outset #D6D8DA;'>
							
							<tr>
								<td style='font-size:9pt; background: #D6D8DA;text-align:center;font-weight:bold;'>Observaciones</td>
							</tr>
							<tr>
								<td>
									<table style='border: 0px outset #FEB404;width:100%;height: 39px;' id='tobserva'>
										<tr>
											<td><?php echo $form->observa->output    ?></td>
										</tr>
										<tr>
											<td id='bandera' style='font-size:2pt;'></td>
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
<?php echo $form_end; ?>
