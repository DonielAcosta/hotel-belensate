<?php
//Permite cambiar tasa en nota
$sntetasa=$this->datasis->traevalor('SNTETASA','(S/N)Permite cambiar tasa en nota');

//Variable para campos en dolares
$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');

$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$campos=$form->template_details('itsnte');
$scampos  ='<tr id="tr_itsnte_<#i#>">';
$scampos .='<td class="littletablerow" align="left" nowrap>'.$campos['codigo']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['lote']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['desca']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['cana']['field'].  '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['precio']['field']. '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['importe']['field'];
if($sntedolar=='S')$scampos .='<td class="littletablerow" align="right">'.$campos['imported']['field']. '</td>';
for($o=1;$o<5;$o++){
	$it_obj   = "precio${o}";
	$scampos .= $campos[$it_obj]['field'];
}
$scampos .= $campos['itiva']['field'];
$scampos .= $campos['sinvpeso']['field'];
$scampos .= $campos['sinvtipo']['field'];

$scampos .= $campos['sinvpond']['field'];
$scampos .= $campos['sinvultimo']['field'];
$scampos .= $campos['sinvstandard']['field'];
$scampos .= $campos['sinvdolar']['field'].'</td>';

$scampos .= '<td class="littletablerow" align=\'center\'><a href=# onclick="del_itsnte(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($scampos);

//Define el tipo de doc
$tipodoc = $form->tipo_doc->value;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

//echo $form_scripts;
echo $form_begin;
if($form->_status!='show'){ ?>

<script language="javascript" type="text/javascript">
var itsnte_cont=<?php echo $form->max_rel_count['itsnte']; ?>;

$(function(){
	selectmascara();
	
	$('#ecxciva').hide();
	$(".inputnum").numeric(".");
	$("#fecha").datepicker({dateFormat:"dd/mm/yy"});

	$('input[id^="cana_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itsnte();
			return false;
		}
	});

	$('input[id^="cana_"]').focus(function() {
		$(this).select();
	});

	totalizar();
	for(var i=0;i < <?php echo $form->max_rel_count['itsnte']; ?>;i++){
		cdropdown(i);
		autocod(i.toString());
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
							$('#nombre_val').text('');

							$('#rifci').val('');
							$('#rifci_val').text('');
							$('#sclitipo').val('1');

							$('#dir_cli').val('');
							$('#dir_cli_val').text('');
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
			$('#nombre_val').text(ui.item.nombre);

			$('#rifci').val(ui.item.rifci);
			$('#rifci_val').text(ui.item.rifci);

			$('#cod_cli').val(ui.item.cod_cli);
			if(Number(ui.item.tipo)>4){
				ui.item.tipo=4;
			}
			$('#sclitipo').val(ui.item.tipo);

			$('#dir_cli').val(ui.item.direc);
			$('#dir_cli_val').text(ui.item.direc);
			setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
			post_modbus_scli();
		}
	});

});

let timeout;
function canachan(i){
	console.log('canachan');
	var clave = '';
	
	$.ajax({
		url:  "<?php echo site_url('ventas/snterm/dameclave'); ?>",
		type: "POST",
		dataType: "json",
		async: false,
		data: {'codigo': $('#codigo_'+i).val()},
		success:
			function(data){
				clave = data.clave;
			},
	})
	
	clearTimeout(timeout);
	timeout = setTimeout(function(){
	//var clave  = $('#sinvclave_'+i).val();
	var cana   = Number($('#cana_'+i).val());
	var ncana  = cana;

	console.log(clave);
	//var tipo_doc = $('#tipo_doc').val();
	if(clave.match(/^VX[0-9\.]+$/)){
		var factor = Number(clave.replace(/^VX0*/g,""));
		console.log(factor);
		if(cana>0){
			if(factor>1){
				console.log(cana%factor);
				console.log("cana:", cana, "type:", typeof cana);
				if(cana%factor!==0){
					 ncana= Math.ceil(cana/factor)*factor;
				}
			}
			
		}
	}
	if(ncana!=cana){
		$('#cana_'+i).val(ncana);
	}
	
	//importe(i);
		}, 300);
 }

function importe(id){
	canachan(id);
	/*var cambio	  = selectmascara();*/
	var mascara   = $('#mascara').val();
	<?php
	if($sntetasa=='S'){ ?>
		var cambio = Number($('#dolarcambio').val()); <?php
	}else{ ?>
		if(mascara=='VES')var cambio = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='USD')var cambio = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='EUR')var cambio = <?php echo $this->datasis->tasaeuro(); ?>;
		if(mascara=='COP')var cambio = <?php echo $this->datasis->tasapeso(); ?>;
	<?php
	}?>
	var ind       = id.toString();
	var cana      = Number($("#cana_"+ind).val());
	var precio    = Number($("#precio_"+ind).val());
	var iva       = Number($("#itiva_"+ind).val());
	var importe   = roundNumber(cana*precio,2);
	var decimales = <?php echo $this->datasis->decimalesdolar(); ?>;
	var origen	  = $('#origenn').text();
	
	if(mascara=='VES'){
		$("#importe_"+ind).val(importe);
		$("#importe_"+ind+"_val").text(nformat(importe*(100+iva)/100,2));
		importedolar=importe*(100+iva)/100;
	}else{
		if(origen!=''){
			$("#importe_"+ind).val(importe);
			$("#importe_"+ind+"_val").text(nformat((importe*(100+iva)/100),decimales));
		}else{
			$("#importe_"+ind).val(importe/cambio);
			$("#importe_"+ind+"_val").text(nformat((importe*(100+iva)/100)/cambio,decimales));
		}
		
		importedolar=importe*(100+iva)/100;
	}
	
	
		<?php
		//Importe en Dolar
		if($sntedolar=='S'){ ?>
			var importe_d  = 0;
			var importebs  = importedolar;
			var moneda     = $('#mascara').val();
			if(moneda=='VES'){
				var tasadolar  = <?php echo $this->datasis->tasadolar(); ?>;
				importe_d = nformat(importebs/tasadolar,decimales);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#008000');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
			if(moneda=='USD'){
				var tasadolar  = <?php echo $this->datasis->tasadolar(); ?>;
				if(origen!=''){
					importebs = importebs*tasadolar;
				}
				importe_d = nformat(importebs,decimales);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#171787');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
			if(moneda=='EUR'){
				var tasadolar  = <?php echo $this->datasis->tasaeuro(); ?>;
				importe_d = nformat(importebs,decimales);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#171787');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
			if(moneda=='COP'){
				var tasadolar  = <?php echo $this->datasis->tasapeso(); ?>;
				importe_d = nformat(importebs,decimales);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#171787');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
		<?php
		}
		
		?>
	
	totalizar();
}

function totalizar(){
	var iva    	  =0;
	var totalg 	  =0;
	var itiva  	  =0;
	var itpeso 	  =0;
	var totals 	  =0;
	var importe	  =0;
	var peso   	  =0;
	var cana   	  =0;
	var decimales = <?php echo $this->datasis->decimalesdolar(); ?>;
	/*var cambio	  = selectmascara();*/
	var mascara   = $('#mascara').val();
	<?php
	if($sntetasa=='S'){ ?>
		var cambio = Number($('#dolarcambio').val()); <?php
	}else{ ?>
		if(mascara=='VES')var cambio = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='USD')var cambio = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='EUR')var cambio = <?php echo $this->datasis->tasaeuro(); ?>;
		if(mascara=='COP')var cambio = <?php echo $this->datasis->tasapeso(); ?>;
	<?php
	}?>
	var arr=$('input[name^="importe_"]');
	jQuery.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cana_"+ind).val());
			itiva   = Number($("#itiva_"+ind).val());
			importe = Number(this.value);
			itpeso  = Number($("#sinvpeso_"+ind).val());

			peso    = peso+(itpeso*cana);
			iva     = iva+importe*(itiva/100);
			totals  = totals+importe;
		}
	});
	
	$("#peso").val(roundNumber(peso,2));
	if(mascara=='VES'){
		$("#gtotal").val(roundNumber(totals+iva,2));
		$("#stotal").val(roundNumber(totals,2));
		$("#impuesto").val(roundNumber(iva,2));
	
		$("#peso_val").text(nformat(peso,2));
		$("#gtotal_val").text(nformat(totals+iva,2));
		$("#stotal_val").text(nformat(totals,2));
		$("#impuesto_val").text(nformat(iva,2));
	}else{
		$("#gtotal").val(roundNumber(totals+iva,decimales));
		$("#stotal").val(roundNumber(totals,decimales));
		$("#impuesto").val(roundNumber(iva,decimales));
	
		$("#peso_val").text(nformat(peso,decimales));
		$("#gtotal_val").text(nformat(totals+iva,decimales));
		$("#stotal_val").text(nformat(totals,decimales));
		$("#impuesto_val").text(nformat(iva,decimales));
	}
	
	<?php
	//******************************************************************
	//Totales en dolares
	//
	if($sntedolar=='S'){
	?>
		//var descuentod = 0;
		var totalsd    = 0;
		var ivad       = 0;
		var totalgd    = 0;
		var moneda     = $('#mascara').val();
		if(moneda=='VES'){
			/*var tasadolar  = <?php echo $this->datasis->tasadolar(); ?>;*/
			totalsd = totals/cambio;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva/cambio;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)/cambio;
			$("#totalg_d").text(nformat(totalgd,decimales));
			
			$("#signo1").text("$");
			$("#signo2").text("$");
			$("#signo3").text("$");
			$("#signo1").css('color','#008000');
			$("#signo2").css('color','#008000');
			$("#signo3").css('color','#008000');
			
			$("#signo4").text("Bs");
			$("#signo5").text("Bs");
			$("#signo6").text("Bs");
			$("#signo4").css('color','#171787');
			$("#signo5").css('color','#171787');
			$("#signo6").css('color','#171787');
		}
		if(moneda=='USD'){
			decimales=2;
			/*var tasadolar  = <?php echo $this->datasis->tasadolar(); ?>;*/
			totalsd = totals*cambio;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva*cambio;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)*cambio;
			$("#totalg_d").text(nformat(totalgd,decimales));
			
			$("#signo1").text("Bs");
			$("#signo2").text("Bs");
			$("#signo3").text("Bs");
			$("#signo1").css('color','#171787');
			$("#signo2").css('color','#171787');
			$("#signo3").css('color','#171787');
			
			$("#signo4").text("$");
			$("#signo5").text("$");
			$("#signo6").text("$");
			$("#signo4").css('color','#008000');
			$("#signo5").css('color','#008000');
			$("#signo6").css('color','#008000');
		}
		if(moneda=='COP'){
			decimales=2;
			/*var tasadolar  = <?php echo $this->datasis->tasapeso(); ?>;*/
			totalsd = totals/cambio;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva*cambio;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)*cambio;
			$("#totalg_d").text(nformat(totalgd,decimales));
		}
		if(moneda=='EUR'){
			decimales=2;
			/*var tasadolar  = <?php echo $this->datasis->tasaeuro(); ?>;*/
			totalsd = totals*cambio;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva*cambio;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)*cambio;
			$("#totalg_d").text(nformat(totalgd,decimales));
		}
		
		
		//descuentod = descuento/tasadolar;
		//$("#descuento_d").text(nformat(descuentod,decimales));
		
	<?php
	}
	//
	//******************************************************************
	?>

}

function add_itsnte(){
	var origen	= $('#origenn').text();
	if(origen!=''){
		alert("El origen es un pedido, modifique el pedido");
		return false;
	}
	var htm = <?php echo $campos; ?>;
	can = itsnte_cont.toString();
	con = (itsnte_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__INPL__").after(htm);
	$("#cana_"+can).numeric(".");
	cdropdown(itsnte_cont);
	autocod(can);
	$('#codigo_'+can).focus();

	$('#cana_'+can).focus(function() {
		$(this).select();
	});
	//$('#cana_'+can).select();

	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itsnte();
			return false;
		}
	});

	itsnte_cont=itsnte_cont+1;
}

function post_precioselec(ind,obj){
	var mascara   = $('#mascara').val();
	<?php
	if($sntetasa=='S'){ ?>
		var tasadolar = Number($('#dolarcambio').val()); <?php
	}else{ ?>
		if(mascara=='VES')var tasadolar = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='USD')var tasadolar = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='EUR')var tasadolar = <?php echo $this->datasis->tasaeuro(); ?>;
		if(mascara=='COP')var tasadolar = <?php echo $this->datasis->tasapeso(); ?>;
	<?php
	}?>
	var moneda = $('#mascara').val();
	
	if(obj.value=='o'){
		var itiva = Number($('#itiva_'+ind).val());
		otro = prompt('Precio nuevo','');
		otro = Number(otro);
		if(otro>0){
			if(moneda=='VES'){
				var opt=document.createElement("option");
				opt.value= roundNumber(otro*100/(100+itiva),2);
				opt.text = nformat(otro,2);
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
			if(moneda=='USD'){
				var opt=document.createElement("option");
				opt.value= roundNumber((otro*100/(100+itiva))*tasadolar,2);
				opt.text = nformat(otro,2);
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
			if(moneda=='EUR'){
				var opt=document.createElement("option");
				opt.value= roundNumber((otro*100/(100+itiva))*tasadolar,2);
				opt.text = nformat(otro,2);
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
			if(moneda=='COP'){
				var opt=document.createElement("option");
				opt.value= roundNumber((otro*100/(100+itiva))/tasadolar,2);
				opt.text = nformat(otro,2);
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
		}
	}
	importe(ind);
}

function post_modbus_scli(){
	var tipo  =Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;

	$('#nombre_val').text($('#nombre').val());
	$('#rifci_val').text($('#rifci').val());
	$('#dir_cli_val').text($('#dir_cli').val());

	//var cambio=confirm('Deseas cambiar los precios por los que tenga asginado el cliente?');

	var arr=$('select[name^="precio_"]');
	jQuery.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			id  = Number(ind);
			this.selectedIndex=tipo;
			importe(id);
		}
	});

	$('input[id^="codigo_"]').first().focus();
	totalizar();
}

function post_modbus_sinv(nind){
	ind=nind.toString();
	var tipo =Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;
	$("#precio_"+ind).empty();
	cdropdown(nind);
	//cdescrip(nind);
	var arr=$('#precio_'+ind);
	jQuery.each(arr, function() {
		//this.selectedIndex=tipo;
		$('#'+this.id).prop('selectedIndex', tipo);
	});
	importe(nind);
	/*$('#cana_'+ind).val('1');*/
	$('#cana_'+ind).focus();
	$('#cana_'+ind).select();
	totalizar();
}

function cdropdown(nind){
	var ind       = nind.toString();
	var preca     = $("#precio_"+ind).val();
	var itiva     = Number($('#itiva_'+ind).val());
	var pprecio   = document.createElement("select");
	
	var codigoa=$("#codigo_"+ind).val();

	var mascara   = $('#mascara').val();

	$.ajax({
		url: "<?php echo site_url('ajax/validacosto'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'codigoa': codigoa },
		success: function(data){
			

			estandar = data.estandar;
			dolar = data.dolar;
			
			pprecio.addEventListener("change", function() {
				if(mascara=='USD'){

					var selectedOptionIndex = pprecio.selectedIndex;
					var precio = pprecio.options[selectedOptionIndex].value; 
					var optionValue3 = pprecio.options[3].value;
					var optionValue0 = pprecio.options[0].value;

					if (selectedOptionIndex==3) {
						
						pprecio.style.backgroundColor = "#ff8300";
				 	}	

				if(selectedOptionIndex===1 || selectedOptionIndex===2   || selectedOptionIndex===0){
					pprecio.style.backgroundColor = ""; }
					if(precio<dolar){
						pprecio.style.backgroundColor = "red";
					}
				
				}else{

					var selectedOptionIndex = pprecio.selectedIndex;
					var precio = pprecio.options[selectedOptionIndex].value; 
					var optionValue3 = pprecio.options[3].value;
					var optionValue0 = pprecio.options[0].value;

					if (selectedOptionIndex==3) {
						
						pprecio.style.backgroundColor = "#ff8300";
				 	}	

				 				


					if(selectedOptionIndex===1 || selectedOptionIndex===2   || selectedOptionIndex===0){
					pprecio.style.backgroundColor = ""; }
					if(precio<estandar){
						pprecio.style.backgroundColor = "red";
					}
					
				

				}
			});

		}

		
	});	
	/*var cambio	  = selectmascara();*/
	<?php
	if($sntetasa=='S'){ ?>
		var cambio = Number($('#dolarcambio').val()); <?php
	}else{ ?>
		if(mascara=='VES')var cambio = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='USD')var cambio = <?php echo $this->datasis->tasadolar(); ?>;
		if(mascara=='EUR')var cambio = <?php echo $this->datasis->tasaeuro(); ?>;
		if(mascara=='COP')var cambio = <?php echo $this->datasis->tasapeso(); ?>;
	<?php
	}?>
	var decimales = <?php echo $this->datasis->decimalesdolar(); ?>;
	
	pprecio.setAttribute("id"    , "precio_"+ind);
	pprecio.setAttribute("name"  , "precio_"+ind);
	pprecio.setAttribute("class" , "select");
	pprecio.setAttribute("style" , "width: 100px");
	pprecio.setAttribute("onchange" , "post_precioselec("+ind+",this)");

	var ban=0;
	var ii=0;
	var id='';
	
	if(preca==null || preca.length==0 || Number(preca)==0) ban=1;
	if(mascara=='VES'){
		for(ii=1;ii<5;ii++){
			id =ii.toString();
			val=Number($("#precio"+id+"_"+ind).val());
			ntt=val*(1+(itiva/100));
			opt=document.createElement("option");
			opt.text =nformat(ntt,2);
			opt.value=val;
			pprecio.add(opt,null);
			if(val==preca){
				ban=1;
				pprecio.selectedIndex=ii-1;
			}
		}
	}else{
		for(ii=1;ii<5;ii++){
			id =ii.toString();
			val=Number($("#precio"+id+"_"+ind).val());
			ntt=(val*(1+(itiva/100))/cambio);
			opt=document.createElement("option");
			opt.text =nformat(ntt,decimales);
			opt.value=val;
			pprecio.add(opt,null);
			if(val==preca){
				ban=1;
				pprecio.selectedIndex=ii-1;
			}
		}
	}
	if(ban==0){
		opt=document.createElement("option");
		opt.text = nformat(Number(preca)*(1+(itiva/100)),2);
		opt.value= preca;
		pprecio.add(opt,null);
		pprecio.selectedIndex=4;
	}

	opt=document.createElement("option");
	opt.text = 'Otro';
	opt.value= 'o';
	pprecio.add(opt,null);

	$("#precio_"+ind).replaceWith(pprecio);
}

function del_itsnte(id){
	id = id.toString();
	$('#tr_itsnte_'+id).remove();
	totalizar();
}

//Agrega el autocomplete
function autocod(id){
	<?php 
	if($sntedolar=='S'){ ?>
		var decimales = <?php echo $this->datasis->decimalesdolar(); ?>;
	<?php } ?>
	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv_dolar_snte/S'); ?>",
				type: "POST",
				dataType: "json",
				data: {"codcli":$('#cod_cli').val(), 'q': req.term, "alma": $('#almacen').val().trim()},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#codigo_'+id).val('');
							$('#lote_'+id).val('');
							$('#desca_'+id).val('');
							$('#precio1_'+id).val('');
							$('#precio2_'+id).val('');
							$('#precio3_'+id).val('');
							$('#precio4_'+id).val('');
							$('#itiva_'+id).val('');
							$('#sinvtipo_'+id).val('');
							$('#sinvpeso_'+id).val('');
							$('#itcosto_'+id).val('');
							$('#itpvp_'+id).val('');
							$('#cana_'+id).val('');
							$('#sinvpond_'+id).val('');
							$('#sinvultimo_'+id).val('');
							$('#sinvstandard_'+id).val('');
							$('#sinvdolar_'+id).val('');
						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo_'+id).attr("readonly", "readonly");

			$('#codigo_'+id).val(ui.item.codigo);
			$('#desca_'+id).val(ui.item.descrip);
			$('#lote_'+id).val(ui.item.lote);
			$('#precio1_'+id).val(ui.item.base1);
			$('#precio2_'+id).val(ui.item.base2);
			$('#precio3_'+id).val(ui.item.base3);
			$('#precio4_'+id).val(ui.item.base4);
			$('#itiva_'+id).val(ui.item.iva);
			$('#sinvtipo_'+id).val(ui.item.tipo);
			$('#sinvpeso_'+id).val(ui.item.peso);
			$('#itcosto_'+id).val(ui.item.pond);
			$('#itpvp_'+id).val(ui.item.ultimo);
			
			$('#sinvpond_'+    id).val(ui.item.pond);
			$('#sinvultimo_'+  id).val(ui.item.ultimo);
			$('#sinvstandard_'+id).val(ui.item.standard);
			$('#sinvdolar_'   +id).val(ui.item.dolar);


			$('#cana_'+id).val('1');
			$('#cana_'+id).focus();
			$('#cana_'+id).select();
			if(ui.item.iva==0){

$('#codigo_' + id).css('background', '#F57979'); // Cambia el color del texto a rojo

}else{
$('#codigo_' + id).css('background', ''); 
}

			var tipo = Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;
			cdropdown(id);
			//cdescrip(id);
			var arr  = $('#precio_'+id);
			jQuery.each(arr, function() {
				$('#'+this.id).prop('selectedIndex', tipo);
				//this.selectedIndex=tipo;
			});
			importe(id);
			totalizar();
			setTimeout(function(){ $('#codigo_'+id).removeAttr("readonly"); }, 1500);
		},
		open: function() { $('#codigo_'+id).autocomplete("widget").width(500) }
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $( "<li>" )
		<?php
		//Datos a mostrar en busqueda de producto si es Bolivar
		if($sntedolar<>'S'){ ?>
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr>"+
			"<td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr>"+
			"<td>C&oacute;digo:</td><td>" + item.codigo + "</td>"+
			((item.alterno != '')? "<td>Alt:</td><td>" + item.alterno+"</td>" : "<td colspan='2'></td>")+
			"<td>Precio: </td><td><b>" + snformat(item.base1,2) + "</b></td>"+
			"<td>Exist.:</td><td>"+snformat(item.existen,2)+"</td>"+
			"</tr></table></a>").appendTo(ul);
		<?php }
		
		?>
		
		<?php
		
		//Datos a mostrar en busqueda de producto si es Dolar
		if($sntedolar=='S'){ ?>
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr>"+
			"<td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr>"+
			"<td>C&oacute;digo:</td><td>" + item.codigo + "</td>"+
			((item.alterno != '')? "<td>Alt:</td><td>" + item.alterno+"</td>" : "<td colspan='2'></td>")+
			"<td>Precio: </td><td><b>" + snformat(item.base1,2) + "</b></td>"+
			"<td>Exist.:</td><td>"+snformat(item.existen,2)+"</td>"+
			((item.dolar != '')? "<td>Dolar:</td><td style='font-weight: bold;font-size:1.2em;color:#008000'>"+ nformat(item.dolar,decimales)+"</td>" : "<td colspan='2'></td>")+
			"</tr></table></a>").appendTo(ul);
		<?php }
		
		?>
	};
}

//*************************************
//Verifica limete de credio
//
function cxclimite(){
	//Revisa si es devolucion
	<?php 
	if($tipodoc=='D'){ ?>
		alert('No puede ajustar este valor ya que esta devolviendo');
		$('#cxc').val('N');
		return false; <?php
	} ?>
	
	//Obtiene el total de la nota
	var iva    =0;
	var totalg =0;
	var itiva  =0;
	var itpeso =0;
	var totals =0;
	var importe=0;
	var peso   =0;
	var cana   =0;
	var arr=$('input[name^="importe_"]');
	jQuery.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cana_"+ind).val());
			itiva   = Number($("#itiva_"+ind).val());
			importe = Number(this.value);
			itpeso  = Number($("#sinvpeso_"+ind).val());

			peso    = peso+(itpeso*cana);
			iva     = iva+importe*(itiva/100);
			totals  = totals+importe;
			totalg  = totals+iva;
		}
	});
	if(totalg==0){
		alert('Debe introducir al menos un item');
		$('#cxc').val('N');
		return false;
	}
	
	//Compara monto con limite y saldo
	var codcli = $('#cod_cli').val();
	if (codcli!==''){
		$.ajax({
			url:  "<?php echo site_url('ajax/sntelimite'); ?>",
			type: "POST",
			dataType: "json",
			data: {'codcli': codcli, 'totalg': totalg},
			success:
			function(data){
				var aprueba = data.aprueba;
				var limite  = data.limite;
				var saldo   = data.saldo;
				var credito = data.credito;
				if(credito=='N'){
					alert('El cliente posee el credito inactivo');
					$('#cxc').val('N');
					$('#ecxciva').hide();
					return false;
				}
				if(aprueba=='N' && saldo==0){
					alert('El cliente no tiene suficiente limite de credito');
					$('#cxc').val('N');
					$('#ecxciva').hide();
					return false;
				}
				if(aprueba=='N' && saldo>0){
					alert('El cliente no tiene suficiente limite de credito, posee un saldo de Bs: '+snformat(saldo));
					$('#cxc').val('N');
					$('#ecxciva').hide();
					return false;
				}
			}
		});
	}else{
		alert('Debe seleccionar un cliente');
		$('#cxc').val('N');
		return false;
	}
	
	var cxc = $('#cxc').val();
	if(cxc=='S'){
		$('#ecxciva').show();
	}else{
		$('#ecxciva').hide();
	}
	
}

//**********************************************************************
//Funcion para mascara
//
function selectmascara(){
	var origen	= $('#origenn').text();
	var moneda  = $('#mascara').val();
	var cambio  = 0;
	var mone	= '';
	var masca	= $('#masca').text();
	
	/*
	if(origen!='' && moneda!=masca){
		alert("No puede cambiar la moneda ya que viene definida en el pedido del cliente");
		$('#mascara').val(masca);
		return false;
	}*/
	
	if(moneda=='USD'){
		mone = 'DOLAR';
		$('#mone').css('color','#FFFFFF');
		$("#mone").css("background-color","#008000");
	}else{
		mone = 'BOLIVAR';
		$('#mone').css('color','#FFFFFF');
		$("#mone").css("background-color","#171787");
	}
	$('#mone').text(mone);
	
	
	if(moneda!='VES'){
		$.ajax({
				url:  "<?php echo site_url('ajax/monetasa'); ?>",
				type: "POST",
				dataType: "json",
				async: false,
				data: {'moneda': moneda},
				success:
				function(data){
					cambio = data.cambio;
					if(cambio==0){
						alert('No existe una tasa registrada en moneda '+moneda);
						$('#mascara').val('VES');
						return false;
					}
				}
		});
		$('#totals_d').css('color','#171787');
		$('#totalg_d').css('color','#171787');
		$('#iva_d').css('color','#171787');
		
		$('#stotal_val').css('color','#008000');
		$('#gtotal_val').css('color','#008000');
		$('#impuesto_val').css('color','#008000');
		
		$("#signo1").text("Bs");
		$("#signo2").text("Bs");
		$("#signo3").text("Bs");
		
		$("#signo4").text("$");
		$("#signo5").text("$");
		$("#signo6").text("$");
		
		$("#signo1").css('color','#171787');
		$("#signo2").css('color','#171787');
		$("#signo3").css('color','#171787');
		
		$("#signo4").css('color','#008000');
		$("#signo5").css('color','#008000');
		$("#signo6").css('color','#008000');
	}else{
		$('#totals_d').css('color','#008000');
		$('#totalg_d').css('color','#008000');
		$('#iva_d').css('color','#008000');
		
		$('#stotal_val').css('color','#171787');
		$('#gtotal_val').css('color','#171787');
		$('#impuesto_val').css('color','#171787');
		
		$("#signo1").text("$");
		$("#signo2").text("$");
		$("#signo3").text("$");
		
		$("#signo4").text("Bs");
		$("#signo5").text("Bs");
		$("#signo6").text("Bs");
		
		$("#signo1").css('color','#008000');
		$("#signo2").css('color','#008000');
		$("#signo3").css('color','#008000');
		
		$("#signo4").css('color','#171787');
		$("#signo5").css('color','#171787');
		$("#signo6").css('color','#171787');
	}
	
	<?php
	if($sntetasa=='S'){ ?>
		cambio = ubicatasa(); <?php
	} ?>
	
	cambiomoneda();
	return cambio;
}

//**********************************************************************
//Cambio de Moneda
//
function cambiomoneda(){
	var moneda 		= $('#mascara').val();
	var tot			= Number($("#gtotal").val());
	var arr			= $('input[name^="codigo_"]');

	if(tot > 0 && moneda=='USD'){
		$("#movido").val('S');
	}else{
		$("#movido").val('N');
	}

	jQuery.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);	
			cod = this.value;
			$("#precio_"+ind).empty();
			
			$.ajax({
				url:  "<?php echo site_url('ventas/snte/traeprecio'); ?>",
				type: "POST",
				dataType: "json",
				async: false,
				data: {'codigo': cod},
				success:
				function(data){
					if(moneda=='USD'){
						optionText = data.based1;
						optionValue= data.based1;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						optionText = data.based2;
						optionValue= data.based2;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						optionText = data.based3;
						optionValue= data.based3;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						optionText = data.based4;
						optionValue= data.based4;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						importe2(ind);
					}else{
						optionText = data.base1;
						optionValue= data.base1;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						optionText = data.base2;
						optionValue= data.base2;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						optionText = data.base3;
						optionValue= data.base3;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						optionText = data.base4;
						optionValue= data.base4;
						$('#precio_'+ind).append($('<option>').val(optionValue).text(optionText));
						importe2(ind);
					}
				}
			});
		}
	});

	totalizar();
}

function importe2(ind){
	var moneda 		= $('#mascara').val();
	var cambio 		= Number($('#dolarcambio').val());
	var decimales 	= <?php echo $this->datasis->decimalesdolar(); ?>;
	var arr			= $('input[name^="codigo_"]');

	jQuery.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind 		= this.name.substring(pos+1);
			var cana	= Number($("#cana_"+ind).val());
			var iva		= Number($("#itiva_"+ind).val());
			var precio	= Number($("#precio_"+ind).val());
			var importe	= roundNumber(cana*precio,2);
			var imporiva= roundNumber(importe*(100+iva)/100,2);
			$("#importe_"+ind).val(roundNumber(importe, 2));

			if(moneda=='USD'){
				$("#importe_"+ind+"_val").text(nformat(imporiva, 2));
				$("#imported_"+ind+"_val").text(nformat(imporiva*cambio, 2));
			}else{
				$("#importe_"+ind+"_val").text(nformat(imporiva, 2));
				$("#imported_"+ind+"_val").text(nformat(imporiva/cambio, 2));
			}
		}
	});
}

//**********************************************************************
//Asigna la tasa acorde a la fecha
//
function ubicatasa(){
	var fecha   = $('#fecha').val();
	var fecdoc  = fecha.split('/').reverse().join('-');
	var moneda  = $('#mascara').val();
	var dolar   = 0;
	var euro    = 0;
	var peso    = 0;
	
	$.ajax({
		url:  "<?php echo site_url('ajax/tasafechasmov'); ?>",
		type: "POST",
		dataType: "json",
		async: false,
		data: {'fecha': fecdoc},
		success:
		function(data){
			dolar = data.dolar;
			euro  = data.euro;
			peso  = data.peso;
			if(dolar==0){
				alert('No existe una tasa registrada en moneda '+moneda);
				$('#mascara').val('VES');
				return false;
			}
		}
	});
	
	if(moneda=='VES'){
		$('#dolarcambio').val(dolar);
		return dolar;
	}
	if(moneda=='USD'){
		$('#dolarcambio').val(dolar);
		return dolar;
	}
	if(moneda=='EUR'){
		$('#dolarcambio').val(euro);
		return euro;
	}
	if(moneda=='COP'){
		$('#dolarcambio').val(peso);
		return peso;
	}
}

//**********************************************************************
//Devolucion
//
function itdevolver(numero){
	truncate();
	/* Busca encabezado */
	$.ajax({
		url: "<?php echo site_url('ventas/snterm/buscasntedev'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {"numero":numero},
		success: function(data){
			$('#vende').val(data.vende);
			$('#mascara').val('VES');
			$('#peso_val').text(data.peso);
			$('#dolarcambio').val(data.tasa);
			$('#cod_cli').val(data.cod_cli);
			$('#nombre_val').text(data.nombre);
			$('#almacen').val(data.alma);
		}
	});
	
	/* Busca detalle */
	$.ajax({
		url: "<?php echo site_url('ventas/snterm/buscaitsntedev'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {"numero":numero},
		success: function(data){
			$.each(data,
				function(id, val){
					add_itsnte();
					$('#codigo_'+id).val(val.codigo);
					$('#desca_'+id).val(val.desca);
					$('#cana_'+id).val(val.cana);
					$('#precio1_'+id).val(val.precio1);
					$('#precio2_'+id).val(val.precio2);
					$('#precio3_'+id).val(val.precio3);
					$('#precio4_'+id).val(val.precio4);
					$('#itiva_'+id).val(val.iva);
					post_modbus_sinv(id);
				}
			);
		}
	});
	
}

function truncate(){
	$('tr[id^="tr_itsnte_"]').remove();
	itsnte_cont=itsnte_cont=0;
}
</script>
<?php } ?>

<table align='center' width="100%" border='0'>
	<?php
	
	if($tipodoc=='D'){ ?>
		<tr>
			<td colspan=2 style='border: 2px outset #9AC8DA;background: #A52A2A;font-size:12pt;text-align:center;font-weight:bold;color:#FFFFFF;'>Devolucion de Nota de Entrega</td>
		</tr> <?php
	}
	?>
	<tr>
		<td colspan=2>
			<table width='100%'><tr><td>
				<fieldset style='border: 2px outset #9AC8DA;background: #FFFDE9;'>
				<legend class="titulofieldset" style='color: #114411;'>Documento</legend>
				<table width="100%" style="margin: 0; width: 100%;">
				<tr>
					<td class="littletableheader"><?php echo $form->vende->label     ?>&nbsp;</td>
					<td class="littletablerow">   <?php echo $form->vende->output    ?>&nbsp;</td>
					<?php
					//Mascara de N.E. en dolares
					$mascara=$this->datasis->traevalor('SNTEMASCARAD','(S/N)Mascara de N.E. en dolares');
					if($mascara=='S'){ ?>
						<td class="littletableheader"><?php echo $form->mascara->label     ?>&nbsp;</td>
						<td class="littletablerow">   <?php echo $form->mascara->output    ?>&nbsp;</td>
					<?php
					}
					?>
				</tr>
				<tr>
					<td class="littletableheader"><?php echo $form->fecha->label;    ?>*&nbsp;</td>
					<td class="littletablerow">   <?php echo $form->fecha->output;   ?>&nbsp;</td>
					<?php
					if($mascara=='S'){ ?>
						<td align='center' class="littletablerow" id='mone' colspan='2' style='font-size:12pt;text-align:center;font-weight:bold;'></td>
					<?php
					}
					?>
				</tr>
				<tr>
					<td class="littletableheader"><?php echo $form->peso->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left"><?php echo $form->peso->output; ?>&nbsp;</td>
					<?php
					if($sntetasa=='S'){ ?>
					<td class="littletableheader" style='font-size:12pt;text-align:center;font-weight:bold;color:#008000;'><?php echo $form->dolarcambio->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left" style='font-size:12pt;text-align:center;font-weight:bold;color:#008000;'><?php echo $form->dolarcambio->output; ?>&nbsp;</td>
					<?php
					 } ?>
				</tr>
				</table>
				</fieldset>
			</td><td>
				<fieldset style='border: 2px outset #9AC8DA;background: #FFFDE9;'>
				<legend class="titulofieldset" style='color: #114411;'>Cliente</legend>
				<table width="100%" style="margin: 0; width: 100%;">
				<tr>
					<td class="littletableheader"><?php echo $form->cliente->label;  ?>*&nbsp;</td>
					<td class="littletablerow">   <?php echo $form->cliente->output,$form->sclitipo->output,$form->nombre->output; ?>&nbsp;</td>

				</tr>
				<tr>
					<td class="littletableheader"><?php echo $form->dir_cli->label  ?>&nbsp;</td>
					<td class="littletablerow"   ><?php echo $form->dir_cli->output ?>&nbsp;</td>
				</tr>
				<tr>
					<td class="littletableheader"><?php echo $form->almacen->label;     ?>&nbsp;</td>
					<td class="littletablerow">   <?php echo $form->almacen->output;    ?>&nbsp;</td>
				</tr>
				</table>
				</fieldset>
			</td></tr></table>
		</td>
	</tr>
</table>
<table align='center' width="100%">
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:170px'>
		<table width='100%'>
			<tr id='__INPL__' style='color:white;font-weight:bold'>
				<td bgcolor='#7098D0'><b>C&oacute;digo</b></td>
				<td bgcolor='#7098D0'><b>Lote</b></td>
				<td bgcolor='#7098D0'><b>Descripci&oacute;n</b></td>
				<td bgcolor='#7098D0'><b>Cantidad</b></td>
				<td bgcolor='#7098D0'><b>Precio</b></td>
				<td bgcolor='#7098D0'><b>Importe</b></td>
				<?php		
				//Campo importe en Bolivares
				if($sntedolar=='S'){ ?> 
					<td bgcolor='#7098D0'><b>Importe$</b></td>
				<?php } 
				?>
				<?php if($form->_status!='show') {?>
					<td bgcolor='#7098D0' align='center'><a href='#' onclick="add_itsnte()" title='Agregar otro pago'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
				<?php } ?>
			</tr>

			<?php for($i=0;$i<$form->max_rel_count['itsnte'];$i++) {
				$it_codigo  = "codigo_$i";
				$it_desca   = "desca_$i";
				$it_cana    = "cana_$i";
				$it_precio  = "precio_$i";
				$it_importe = "importe_$i";
				$it_iva     = "itiva_$i";
				$it_tipo    = "sinvtipo_$i";
				$it_peso    = "sinvpeso_$i";
				$it_lote    = "lote_$i";

				$it_pond     = "sinvpond_$i";
				$it_ultimo   = "sinvultimo_$i";
				$it_standard = "sinvstandard_$i";
				$it_dolar    = "sinvdolar_$i";
				
				if($sntedolar=='S'){
					$it_imported = "imported_${i}";
				}


				$pprecios='';
				for($o=1;$o<5;$o++){
					$it_obj   = "precio${o}_${i}";
					$pprecios.= $form->$it_obj->output;
				}
				$pprecios .= $form->$it_iva->output;
				$pprecios .= $form->$it_tipo->output;
				$pprecios .= $form->$it_peso->output;

				$pprecios .= $form->$it_pond->output;
				$pprecios .= $form->$it_ultimo->output;
				$pprecios .= $form->$it_standard->output;
				$pprecios .= $form->$it_dolar->output;

			?>

			<tr id='tr_itsnte_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" nowrap><?php echo $form->$it_codigo->output; ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_lote->output;  ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_desca->output;  ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_cana->output;   ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_precio->output; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_importe->output.$pprecios;?></td>
				<?php
				
				//Importe dolar
				if($sntedolar=='S'){ ?>
					<td class="littletablerow" align="right"><?php echo $form->$it_imported->output; ?></td>
				<?php }
				
				?>

				<?php if($form->_status!='show') {?>
				<td class="littletablerow" align='center'>
					<a href='#' onclick='del_itsnte(<?=$i ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>
		</table>
		</div>
		<?php echo $container_bl ?>
		<?php echo $container_br ?>
		</td>
	</tr>
	<tr>
		<td>
		<fieldset style='border: 2px outset #9AC8DA;background: #FFFDE9;'>
		<table width='100%'>
			<?php		
			//Campos totales en Bolivares
			if($sntedolar<>'S'){ ?> 
			<tr>
				<td class="littletableheader" width='100'><?php echo $form->observa->label;  ?>&nbsp;</td>
				<td class="littletablerow"    width='400'><?php echo $form->observa->output; ?>&nbsp;</td>

				<td class="littletableheader"><?php echo $form->stotal->label;  ?></td>
				<td class="littletablerow" align='right'><b id='stotal_val'><?php echo nformat($form->stotal->value); ?></b><?php echo $form->stotal->output; ?></td>
			</tr><tr>
				<td class="littletableheader"><?php echo $form->orden->label;  ?>&nbsp;</td>
				<td class="littletablerow" align="left"><?php echo $form->orden->output; ?>&nbsp;</td>
				
				<td class="littletableheader"><?php echo $form->impuesto->label;    ?></td>
				<td class="littletablerow" align='right'><b id='impuesto_val'><?php echo nformat($form->impuesto->value); ?></b><?php echo $form->impuesto->output; ?></td>
			</tr><tr>
			<?php
				//Pasar a cxc
				$sntend    = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
				if($sntend=='S'){ ?>
					<td class="littletableheader" id='cxc1'><?php echo $form->cxc->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left" id='cxc1'><?php echo $form->cxc->output; ?>&nbsp;</td>
				<?php
				}else{ ?>
					<td class="littletableheader"><?php echo $form->factura->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left"><?php echo $form->factura->output; ?>&nbsp;</td>
				<?php
				}
				?>

				<td class="littletableheader"><?php echo $form->gtotal->label;  ?></td>
				<td class="littletablerow" align='right'  style='font-size:18px;font-weight: bold'><b id='gtotal_val'><?php echo nformat($form->gtotal->value); ?></b> <?php echo $form->gtotal->output; ?> </td>
			</tr>

			<?php
			if($sntend=='S'){ ?>
				<tr id='ecxciva'>
					<td class="littletableheader"><?php echo $form->cxciva->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left"><?php echo $form->cxciva->output; ?>
				</tr>
			<?php
			} ?>

			<?php }
			?>
			
			<?php
			
			//Campos totales en Dolares
			if($sntedolar=='S'){ ?> 
			<tr>
				<td class="littletableheader" width='100'><?php echo $form->observa->label;  ?>&nbsp;</td>
				<td class="littletablerow"    width='400'><?php echo $form->observa->output; ?>&nbsp;</td>

				<td class="littletableheader"><?php echo $form->stotal->label;  ?></td>
				<td class="littletableheader" align='right' id='signo4' style='font-weight:bold;'></td>
				<td class="littletablerow" align='right'><b id='stotal_val'><?php echo nformat($form->stotal->value); ?></b><?php echo $form->stotal->output; ?></td>
				
				<td class="littletableheader" align='right' id='signo1' style='font-weight:bold;'></td>
				<td class="littletablerow"    align='right' style='color:#008000'><b id='totals_d'></b></td>
			</tr><tr>
				<td class="littletableheader"><?php echo $form->orden->label;  ?>&nbsp;</td>
				<td class="littletablerow" align="left"><?php echo $form->orden->output; ?>&nbsp;</td>
				
				<td class="littletableheader"><?php echo $form->impuesto->label;    ?></td>
				<td class="littletableheader" align='right' id='signo5' style='font-weight:bold;'></td>
				<td class="littletablerow" align='right'><b id='impuesto_val'><?php echo nformat($form->impuesto->value); ?></b><?php echo $form->impuesto->output; ?></td>
				
				<td class="littletableheader" align='right' id='signo2' style='font-weight:bold;'></td>
				<td class="littletablerow"    align='right' style='color:#008000'><b id='iva_d'></b></td>
			</tr><tr>
				<?php
				
				//Pasar a cxc
				$sntend    = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
				if($sntend=='S'){ ?>
					<td class="littletableheader" id='cxc1'><?php echo $form->cxc->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left" id='cxc2'><?php echo $form->cxc->output; ?>&nbsp;</td>
				<?php
				}else{ ?>
					<td class="littletableheader"><?php echo $form->factura->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left"><?php echo $form->factura->output; ?>&nbsp;</td>
				<?php
				}
				
				?>
				
				<td class="littletableheader"><?php echo $form->gtotal->label;  ?></td>
				<td class="littletableheader" align='right' id='signo6' style='font-weight:bold;'></td>
				<td class="littletablerow" align='right'  style='font-size:18px;font-weight: bold'><b id='gtotal_val'><?php echo nformat($form->gtotal->value); ?></b> <?php echo $form->gtotal->output; ?> </td>
				
				<td class="littletableheader" align='right' id='signo3' style='font-weight:bold;'></td>
				<td class="littletablerow"    align='right' style='font-size:16px;color:#008000'><b style='font-size:1.2em' id='totalg_d'></b></td>
			</tr>

			<?php
			if($sntend=='S'){ ?>
				<tr id='ecxciva'>
					<td class="littletableheader"><?php echo $form->cxciva->label;  ?>&nbsp;</td>
					<td class="littletablerow" align="left"><?php echo $form->cxciva->output; ?>
				</tr>
			<?php
			} ?>

			<?php }
			?>
		</table>
		</fieldset>
		<?php echo $form_end; ?>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset style='border: 2px outset #9AC8DA;background: #FFFDE9;'>
				<table width='40%'>
					<tr>
						<td><?php echo $form->movido->output; ?></td>
						<td class="littletablerowth" style='width:120px'>Descuento I.V.A. %:</td>
						<td class="littletablerow"><?php echo $form->dolar->output; ?></td>
					</tr>
				</table>
			</fieldset>
		</td>
	</tr>
	<?php
	if($form->origen->value=='PFAC'){ ?>
		<tr>
			<td>
				<fieldset style='border: 2px outset #9AC8DA;background: #FFFDE9;'>
					<table width='100%'>
						<td class="littletablerowth" >Origen:</td>
						<td align="left">Pedido Cliente</td>
						<td class="littletablerowth" >Numero de Pedido:</td>
						<td align="left"><?php echo $form->orden->value; ?></td>
						<td class="littletablerowth" >Moneda del Pedido:</td>
						<td align="left" id='masca'><?php echo $form->mascara->value; ?></td>
						<td class="littletablerowth" >Precios:</td>
						<?php
						if($form->precioso->value=='N'){
							$prec = 'Del Pedido';
						}else{
							$prec = 'Del Inventario';
						}
						?>
						<td align="left" id='origenn'><?php echo $prec; ?></td>
					</table>
				</fieldset>
			</td>
		</tr>
	<?php
	} ?>
</table>
<?php endif; ?>
