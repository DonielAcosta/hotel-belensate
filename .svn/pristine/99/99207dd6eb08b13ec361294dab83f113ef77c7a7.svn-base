<?php
//**********************************************************************
//Variable para campos en dolares
$sntedolar="S";$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de ordenes de entrega con campos dolarizados');
//
//**********************************************************************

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
//if($sntedolar=='S') $scampos .='<td class="littletablerow" align="right">'.$campos['imported']['field']. '</td>';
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

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

$tasadolar = $this->datasis->tasafecha('','referencia');

//echo $form_scripts;
echo $form_begin;
if($form->_status!='show'){ ?>

<script language="javascript" type="text/javascript">
var itsnte_cont=<?php echo $form->max_rel_count['itsnte']; ?>;

$(function(){
	$(".inputnum").numeric(".");
	$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
	$("#vence").datepicker({dateFormat:"dd/mm/yy"});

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

function importe(id){
	var cambio	  = selectmascara();
	var moneda   = $('#moneda').val();
	var ind       = id.toString();
	var cana      = Number($("#cana_"+ind).val());
	var precio    = Number($("#precio_"+ind).val());
	var iva       = Number($("#itiva_"+ind).val());
	var importe   = roundNumber(cana*precio,2);

	if(moneda=='VES'){
		$("#importe_"+ind).val(importe);
		$("#importe_"+ind+"_val").text(nformat(importe*(100+iva)/100,2));
		importedolar=importe*(100+iva)/100;
	}else{
		$("#importe_"+ind).val(importe/cambio);
		$("#importe_"+ind+"_val").text(nformat((importe*(100+iva)/100)/cambio,2));
		importedolar=importe*(100+iva)/100;
	}
	

	
<?php
		//**********************************************************************
		//Importe en Dolar
		//
		if($sntedolar=='XXS'){ 
?>
			var importe_d  = 0;
			var importebs  = importedolar;
			var moneda     = $('#moneda').val();
			if(moneda=='VES'){
				var tasadolar  = <?php echo $tasadolar; ?>;
				importe_d = nformat(importebs/tasadolar,2);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#008000');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
			if(moneda=='USD'){
				var tasadolar  = <?php echo $tasadolar; ?>;
				importe_d = nformat(importebs);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#171787');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
			if(moneda=='EUR'){
				var tasadolar  = <?php echo $this->datasis->tasaeuro(); ?>;
				importe_d = nformat(importebs);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#171787');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
			if(moneda=='COP'){
				var tasadolar  = <?php echo $this->datasis->tasapeso(); ?>;
				importe_d = nformat(importebs);
				$("#imported_"+ind+"_val").text(importe_d);
				$("#imported_"+ind+"_val").css('color','#171787');
				$("#imported_"+ind+"_val").css({"font-weight": "bold"});
			}
<?php
		}
		//
		//**********************************************************************
?>
	
	totalizar();
}

function totalizar(){
	var cana   	  =0;
	var itiva  	  =0;
	var importe	  =0;
	var itpeso 	  =0;

	var iva    	  =0;
	var totalg 	  =0;
	var totals 	  =0;

	// Dolares
	var ivad      =0;
	var totalgd   =0;
	var totalsd   =0;

	var peso   	  =0;
	
	var tasadolar  = <?php echo $tasadolar; ?>;

	var cambio	   = selectmascara();
	var moneda     = $('#moneda').val();
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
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


	if(moneda=='VES'){
		// En Bolivares
		$("#gtotal").val(roundNumber(totals+iva,2));
		$("#stotal").val(roundNumber(totals,2));
		$("#impuesto").val(roundNumber(iva,2));
		$("#gtotal_val").text(nformat(totals+iva,2));
		$("#stotal_val").text(nformat(totals,2));
		$("#impuesto_val").text(nformat(iva,2));
		// En USD
		$("#gtotald").val(roundNumber(totals/tasadolar+iva/tasadolar,2));
		$("#stotald").val(roundNumber(totals/tasadolar,2));
		$("#impuestod").val(roundNumber(iva/tasadolar,2));
		$("#gtotald_val").text(nformat(totals/tasadolar+iva/tasadolar,2));
		$("#stotald_val").text(nformat(totals/tasadolar,2));
		$("#impuestod_val").text(nformat(iva/tasadolar,2));
	}else{
		// En Bolivares
		$("#gtotald").val(roundNumber(totals+iva,2));
		$("#stotald").val(roundNumber(totals,2));
		$("#impuestod").val(roundNumber(iva,2));
		$("#gtotald_val").text(nformat(totals+iva,2));
		$("#stotald_val").text(nformat(totals,2));
		$("#impuestod_val").text(nformat(iva,2));
		// En USD
		$("#gtotal").val(roundNumber(totals*tasadolar+iva*tasadolar, 2));
		$("#stotal").val(roundNumber(totals*tasadolar, 2));
		$("#impuesto").val(roundNumber(iva*tasadolar,2));
		$("#gtotal_val").text(nformat(totals*tasadolar+iva*tasadolar, 2));
		$("#stotal_val").text(nformat(totals*tasadolar, 2));
		$("#impuesto_val").text(nformat(iva*tasadolar, 2));

	}
	$("#peso").val(roundNumber(peso,2));
	$("#peso_val").text(nformat(peso,2));

	<?php
	//Totales en dolares
	if($sntedolar=='SXXX'){
	?>
/*
		//var descuentod = 0;
		var totalsd    = 0;
		var ivad       = 0;
		var totalgd    = 0;
		var moneda     = $('#mascara').val();
		if(moneda=='VES'){
			var tasadolar  = <?php echo $tasadolar; ?>;
			totalsd = totals/tasadolar;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva/tasadolar;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)/tasadolar;
			$("#totalg_d").text(nformat(totalgd,decimales));
		}
		if(moneda=='USD'){
			decimales=2;
			var tasadolar  = <?php echo $tasadolar; ?>;
			totalsd = totals*tasadolar;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva*tasadolar;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)*tasadolar;
			$("#totalg_d").text(nformat(totalgd,decimales));
		}
		if(moneda=='COP'){
			decimales=2;
			var tasadolar  = <?php echo $this->datasis->tasapeso(); ?>;
			totalsd = totals*tasadolar;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva*tasadolar;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)*tasadolar;
			$("#totalg_d").text(nformat(totalgd,decimales));
		}
		if(moneda=='EUR'){
			decimales=2;
			var tasadolar  = <?php echo $this->datasis->tasaeuro(); ?>;
			totalsd = totals*tasadolar;
			$("#totals_d").text(nformat(totalsd,decimales));
			ivad = iva*tasadolar;
			$("#iva_d").text(nformat(ivad,decimales));
			totalgd = (totals+iva)*tasadolar;
			$("#totalg_d").text(nformat(totalgd,decimales));
		}
*/		
		
		//descuentod = descuento/tasadolar;
		//$("#descuento_d").text(nformat(descuentod,decimales));
		
<?php
	}
	//
	//******************************************************************
?>

}

function add_itsnte(){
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
	if(obj.value=='o'){
		var itiva = Number($('#itiva_'+ind).val());
		otro = prompt('Precio nuevo','');
		otro = Number(otro);
		if(otro>0){
			var opt=document.createElement("option");
			opt.value= roundNumber(otro*100/(100+itiva),2);
			opt.text = nformat(otro,2);
			obj.add(opt,null);
			obj.selectedIndex=obj.length-1;
		}
	}
	importe(ind);
}

function post_modbus_scli(){
	var tipo  =Number($("#sclitipo").val()); 
	if(tipo>0) tipo=tipo-1;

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

function scliadd() {
	$.post("<?php echo site_url('ventas/scli/dataeditdialog/create') ?>", function(data){
		$('#scliexp').html(data);
		$('#scliexp').dialog('open');
	});
};


function post_modbus_sinv(nind){
	ind=nind.toString();
	var tipo =Number($("#sclitipo").val()); 
	if(tipo>0) tipo=tipo-1;
	$("#precio_"+ind).empty();
	cdropdown(nind);
	//cdescrip(nind);
	var arr=$('#precio_'+ind);
	jQuery.each(arr, function() {
		//this.selectedIndex=tipo;
		$('#'+this.id).prop('selectedIndex', tipo);
	});
	importe(nind);
	$('#cana_'+ind).val('1');
	$('#cana_'+ind).focus();
	$('#cana_'+ind).select();
	totalizar();
}

function cdropdown(nind){
	var ind       = nind.toString();
	var preca     = $("#precio_"+ind).val();
	var itiva     = Number($('#itiva_'+ind).val());
	var pprecio   = document.createElement("select");
	var moneda   = $('#moneda').val();
	var cambio	  = selectmascara();
	
	pprecio.setAttribute("id"    , "precio_"+ind);
	pprecio.setAttribute("name"  , "precio_"+ind);
	pprecio.setAttribute("class" , "select");
	pprecio.setAttribute("style" , "width: 100px");
	pprecio.setAttribute("onchange" , "post_precioselec("+ind+",this)");

	var ban=0;
	var ii=0;
	var id='';

	if(preca==null || preca.length==0 || Number(preca)==0) ban=1;
	if(moneda=='VES'){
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
			opt.text =nformat(ntt,2);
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
	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({ 
				url:  "<?php echo site_url('ajax/buscasinv_dolar_snte/S/N'); ?>",
				type: "POST",
				dataType: "json",
				data: {'q': req.term, "alma": $('#almacen').val().trim(), "tipo": $('#tipo_doc').val()},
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

			var tipo = Number($("#sclitipo").val()); 
			if(tipo>0) tipo=tipo-1;
			cdropdown(id);
			//cdescrip(id);
			var arr  = $('#precio_'+id);
			$.each(arr, function() {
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
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr>"+
			"<td colspan='6' style='font-size:14px;color:#0B0B61;'><b>"+item.descrip+"</b></td></tr><tr>"+
			"<td width=\'50\'>C&oacute;digo:</td><td>"+item.codigo+"</td>"+
			((item.alterno != '')? "<td>Alt:</td><td>"+item.alterno+"</td>" : "<td colspan='2'></td>")+
			"<td align=\'right\'>Precio: </td><td><b>"+snformat(item.base1,2)+"</b></td>"+
			((item.dolar != '')? "<td>US$: </td><td style='font-weight: bold;font-size:1.2em;color:#008000'>"+snformat(item.based1,2)+"</td>" : "<td colspan='2'></td>")+
			"<td>Exist.:</td><td>"+snformat(item.existen,2)+"</td>"+
			"</tr></table></a>").appendTo(ul);
	};
}

//*************************************
//Verifica limite de credito
//
function cxclimite(){
	//**************************************************************
	//Obtiene el total de la orden
	//
	var iva    =0;
	var totalg =0;
	var itiva  =0;
	var itpeso =0;
	var totals =0;
	var importe=0;
	var peso   =0;
	var cana   =0;
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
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
	//
	//**************************************************************
	
	//**************************************************************
	//Compara monto con limite y saldo
	//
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
					return false;
				}
				if(aprueba=='N' && saldo==0){
					alert('El cliente no tiene suficiente limite de credito');
					$('#cxc').val('N');
					return false;
				}
				if(aprueba=='N' && saldo>0){
					alert('El cliente no tiene suficiente limite de credito, posee un saldo de Bs: '+snformat(saldo));
					$('#cxc').val('N');
					return false;
				}
			}
		});
	}else{
		alert('Debe seleccionar un cliente');
		$('#cxc').val('N');
		return false;
	}
	
	//
	//**************************************************************
}

//**********************************************************************
//Funcion para mascara
//
function selectmascara(){
	var moneda  = $('#mascara').val();
	var cambio  = 0;
	if(moneda!='VES'){
		$.ajax({
				url:  "<?php echo site_url('ajax/tasafecha'); ?>",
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
		//$("#totals_d").hide();
		//$("#totalg_d").hide();
		//$("#iva_d").hide();
	}else{
		$('#totals_d').css('color','#008000');
		$('#totalg_d').css('color','#008000');
		$('#iva_d').css('color','#008000');
		//$("#totals_d").show();
		//$("#totalg_d").show();
		//$("#iva_d").show();
	}
	
	return cambio;
}

</script>
<?php } ?>

<table align='center' width="100%" border='0'>
	<tr>
		<td colspan=2>
			<table style="width:100%;border-collapse:collapse;padding:0px;border:1px solid;">
				<tr>
					<td>
						<table width="100%" style="width:100%;border-collapse:collapse;padding:0px;">
							<tr>
								<td class="littletableheader"><?php echo $form->moneda->label;  ?>&nbsp;</td>
								<td class="littletablerow"   ><?php echo $form->moneda->output; ?>&nbsp;</td>
								<td class="littletableheader"><?php echo $form->cliente->label; ?>*&nbsp;
<?php if($form->_status!='show'){ ?>
								<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente')); ?></a>
<?php } ?>
								</td>
								<td colspan='9' class="littletablerow"><?php echo $form->cliente->output,$form->sclitipo->output,$form->nombre->output; ?>&nbsp;</td>
							</tr>
							<tr>
								<td class="littletableheader"><?php echo $form->tipo_doc->label;  ?>&nbsp;</td>
								<td class="littletablerow"   ><?php echo $form->tipo_doc->output; ?>&nbsp;</td>
								
								<td class="littletableheader"><?php echo $form->dir_cli->label  ?>&nbsp;</td>
								<td colspan='9' class="littletablerow"   ><?php echo $form->dir_cli->output ?>&nbsp;</td>
							</tr>
							<tr>
								<td class="littletableheader"><?php echo $form->almacen->label;     ?>&nbsp;</td>
								<td class="littletablerow">   <?php echo $form->almacen->output;    ?>&nbsp;</td>
								<td class="littletableheader"><?php echo $form->cxc->label;  ?>&nbsp;</td>
								<td class="littletableheader">&nbsp;</td>
								<td class="littletablerow" align="left"><?php echo $form->cxc->output; ?>&nbsp;</td>
								<td class="littletablerow" align="left">&nbsp;</td>
								<td class="littletableheader"><?php echo $form->vende->label     ?>&nbsp;</td>
								<td class="littletablerow">   <?php echo $form->vende->output    ?>&nbsp;</td>
								<td class="littletableheader"><?php echo $form->fecha->label;    ?>*&nbsp;</td>
								<td class="littletablerow">   <?php echo $form->fecha->output;   ?>&nbsp;</td>
								<td class="littletableheader"><?php echo $form->vence->label;  ?>&nbsp;</td>
								<td class="littletablerow" align="left"><?php echo $form->vence->output; ?>&nbsp;</td>
							</tr>
						</table>


				<!--table width="100%" style="margin: 0; width: 100%;">
				<tr>
					<td class="littletableheader"><?php echo $form->moneda->label;  ?>&nbsp;</td>
					<td class="littletablerow"   ><?php echo $form->moneda->output; ?>&nbsp;</td>
				</tr>
				<tr>
					<td class="littletableheader"><?php echo $form->vende->label     ?>&nbsp;</td>
					<td class="littletablerow">   <?php echo $form->vende->output    ?>&nbsp;</td>
					<?php
					/*
					//Mascara de N.E. en dolares
					//$mascara=$this->datasis->traevalor('SNTEMASCARAD','(S/N)Mascara de N.E. en dolares');
					//if($mascara=='S'){ 
						//<td class="littletableheader"><?php echo $form->mascara->label     ?>&nbsp;</td>
						//<td class="littletablerow">   <?php echo $form->mascara->output    ?>&nbsp;</td>
					//}*/
					?>
				</tr>
				<tr>
					<td class="littletableheader"><?php echo $form->fecha->label;    ?>*&nbsp;</td>
					<td class="littletablerow">   <?php echo $form->fecha->output;   ?>&nbsp;</td>
				</tr>
				</table-->
			</td><!--td>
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
			</td--></tr></table>
		</td>
	</tr>
</table>
<table align='center' width="100%">
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:190px'>
		<table width='100%'>
			<tr id='__INPL__' style='color:white;font-weight:bold'>
				<td bgcolor='#7098D0'><b>C&oacute;digo</b></td>
				<td bgcolor='#7098D0'><b>Lote</b></td>
				<td bgcolor='#7098D0'><b>Descripci&oacute;n</b></td>
				<td bgcolor='#7098D0'><b>Cantidad</b></td>
				<td bgcolor='#7098D0'><b>Precio</b></td>
				<td bgcolor='#7098D0'><b>Importe</b></td>
				<?php		
				//******************************************************
				//Campo importe en Bolivares
				//
				if($sntedolar=='SXXX'){ ?> 
					<td bgcolor='#7098D0'><b>Importe$</b></td>
				<?php } 
				//
				//******************************************************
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
				
				if($sntedolar=='SXXX'){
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
				//******************************************************
				//Importe dolar
				//
				if($sntedolar=='SXXX'){ ?>
					<td class="littletablerow" align="right"><?php echo $form->$it_imported->output; ?></td>
				<?php }
				//
				//******************************************************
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
		<table style="width:100%;border-collapse:collapse;padding:0px;border:1px solid;">
			<tr>
				<td width='335'>
					<table style="width:100%;border-collapse:collapse;padding:0px;">
						<tr>
							<td colspan='2' class="littletableheader"><?php echo $form->observa->label;  ?></td>
						</tr><tr>
							<td colspan='2' class="littletablerow"   ><?php echo $form->observa->output; ?>&nbsp;</td>
						</tr><tr>
							<td class="littletableheader"><?php echo $form->orden->label;  ?>&nbsp;</td>
							<td class="littletablerow" align="left"><?php echo $form->orden->output; ?>&nbsp;</td>
						</tr><!--tr>
							<td class="littletableheader"><?php echo $form->factura->label;  ?>&nbsp;</td>
							<td class="littletablerow" align="left"><?php echo $form->factura->output; ?>&nbsp;</td>
						</tr-->
					</table>
				</td>
				<td>
					<table style="width:100%;border-collapse:collapse;padding:0px;">
						<tr>
							<td class="littletableheader"><?php echo $form->stotal->label;  ?></td>

							<td class="littletableheader" align='right'>$</td>
							<td class="littletablerow" align='right' style='font-size:18px;font-weight: bold;color:green;'><b id='stotald_val'><?php echo nformat($form->stotald->value); ?></b><?php echo $form->stotald->output; ?></td>
							<td class="littletableheader" align='right'>Bs</td>
							<td class="littletablerow" align='right' style='font-size:18px;font-weight: bold'><b id='stotal_val'><?php echo nformat($form->stotal->value); ?></b><?php echo $form->stotal->output; ?></td>
						</tr><tr>
							<td class="littletableheader"><?php echo $form->impuesto->label;    ?></td>
							<td class="littletableheader" align='right'>$</td>
							<td class="littletablerow" align='right' style='font-size:18px;font-weight: bold;color:green;'><b id='impuestod_val'><?php echo nformat($form->impuestod->value); ?></b><?php echo $form->impuestod->output; ?></td>
							<td class="littletableheader" align='right'>Bs</td>
							<td class="littletablerow" align='right' style='font-size:18px;font-weight: bold'><b id='impuesto_val'><?php echo nformat($form->impuesto->value); ?></b><?php echo $form->impuesto->output; ?></td>
						</tr><tr>
							<td class="littletableheader"><?php echo $form->gtotal->label;  ?></td>
							<td class="littletableheader" align='right'>$</td>
							<td class="littletablerow" align='right'  style='font-size:18px;font-weight: bold;color:green;'><b id='gtotald_val'><?php echo nformat($form->gtotald->value); ?></b> <?php echo $form->gtotald->output; ?> </td>
							<td class="littletableheader" align='right'>Bs</td>
							<td class="littletablerow" align='right'  style='font-size:18px;font-weight: bold'><b id='gtotal_val'><?php echo nformat($form->gtotal->value); ?></b> <?php echo $form->gtotal->output; ?> </td>
						</tr>
					</table>
				</td>
			</tr>
		</table>


		<!--table width='100%'>
		
			<tr>
				<td class="littletableheader"><?php echo $form->stotal->label;  ?></td>
				<td class="littletablerow" align='right'><b id='stotal_val'><?php echo nformat($form->stotal->value); ?></b><?php echo $form->stotal->output; ?></td>
				<td class="littletableheader" align='right'>$</td>
				<td class="littletablerow"    align='right' style='font-size:16px;color:#008000'><b id='totals_d'></b></td>
			</tr><tr>
				
				<td class="littletableheader"><?php echo $form->impuesto->label;    ?></td>
				<td class="littletablerow" align='right'><b id='impuesto_val'><?php echo nformat($form->impuesto->value); ?></b><?php echo $form->impuesto->output; ?></td>
				
				<td class="littletableheader" align='right'>$</td>
				<td class="littletablerow"    align='right' style='font-size:16px;color:#008000'><b id='iva_d'></b></td>

			</tr><tr>
				<td class="littletableheader"><?php echo $form->gtotal->label;  ?></td>
				<td class="littletablerow" align='right'  style='font-size:18px;font-weight: bold'><b id='gtotal_val'><?php echo nformat($form->gtotal->value); ?></b> <?php echo $form->gtotal->output; ?> </td>
				<td class="littletableheader" align='right'>$</td>
				<td class="littletablerow"    align='right' style='font-size:16px;color:#008000'><b style='font-size:1.2em' id='totalg_d'></b></td>
			</tr>
		</table-->


		<?php echo $form_end; ?>
		</td>
	</tr>
</table>
<?php endif; ?>
