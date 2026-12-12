<?php
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$campos=$form->template_details('itscon');
$scampos  ='<tr id="tr_itscon_<#i#>">';
$scampos .='<td class="littletablerow" align="left" >'.$campos['codigo']['field']. '</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['desca']['field'].  '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['cana']['field'].   '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['precio']['field']. '</td>';
$scampos .='<td class="littletablerow" align="right"><div style="color:green;" id="preciod_<#i#>">0.00</div>';
$scampos .='<td class="littletablerow" align="right">'.$campos['importe']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right"><div style="color:green;" id="imported_<#i#>">0.00</div>';

for($o=1;$o<5;$o++){
	$it_obj   = "precio${o}";
	$scampos .= $campos[$it_obj]['field'];
}
$scampos .= $campos['itiva']['field'];
$scampos .= $campos['sinvpeso']['field'];
$scampos .= $campos['sinvtipo']['field'].'</td>';
$scampos .= '<td class="littletablerow"><a href=# onclick="del_itscon(<#i#>);return false;">'.img('images/delete.png').'</a></td>';
$scampos .= '<td>'.$campos['lote']['field'].$campos['flote']['field'].$campos['pvp']['field'].'</td></tr>';

$campos=$form->js_escape($scampos);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

//echo $form_scripts;
echo $form_begin;
if($form->_status!='show'){ ?>

<script language="javascript" type="text/javascript">
var itscon_cont=<?php echo $form->max_rel_count['itscon']; ?>;
var actcodigo= '';
$(function(){
	showfac();
	$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
	$('#flote').datepicker({ dateFormat: 'dd/mm/yy' });
	$('input[id^="cana_"]').keypress(function(e){
		if(e.keyCode == 13){
			add_itscon();
			return false;
		}
	});

	$(".inputnum").numeric(".");
	totalizar();

	$("#idlotes").hide();




	for(var i=0;i < <?php echo $form->max_rel_count['itscon']; ?>;i++){
	<?php if($opttipo=='C'){ ?>
		cdropdown(i);
	<?php }?>
		autocod(i.toString());
	}

	$('#clipro').autocomplete({
		<?php if($opttipo=='C'){ ?>
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "<?php echo site_url('ajax/buscascli'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$('#nombre').val('');
								$('#nombre_val').text('');

								$('#rifci').val('');
								$('#rifci_val').text('');
								$('#cliprotipo').val('1');

								$('#direc1').val('');
								$('#direc1_val').text('');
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
				var meco;
				$('#clipro').attr("readonly", "readonly");
				$('#nombre').val(ui.item.nombre);
				$('#rifci').val(ui.item.rifci);
				$('#clipro').val(ui.item.cod_cli);
				$('#cliprotipo').val(ui.item.tipo);
				$('#direc1').val(ui.item.direc);
				post_modbus_scli();
				setTimeout(function() {  $("#clipro").removeAttr("readonly"); }, 1500);
			}
		<?php } else { ?>
			// Proveedor
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url:  "<?php echo site_url('ajax/buscasprv'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$('#nombre').val('');
								$('#nombre_val').text('');

								$('#rifci').val('');
								$('#rifci_val').text('');
								$('#cliprotipo').val('1');

								$('#direc1').val('');
								$('#direc1_val').text('');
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
				$('#clipro').attr("readonly", "readonly");

				$('#nombre').val(ui.item.nombre);
				$('#clipro').val(ui.item.proveed);
				$('#cliprotipo').val('1');
				$('#direc1').val(ui.item.direc);

				setTimeout(function(){ $('#clipro').removeAttr("readonly"); }, 1500);
				post_modbus_scli();
				post_modbus_sprv(ui.item.proveed);
			}
		<?php } ?>
	});

	$("#tipod option").each(function(){
		var val = $(this).val();
		if(val=='R'){
			$(this).css('background-color','#5BDB5B');
		}else if(val=='E'){
			$(this).css('background-color','#FF5454');
		}else{
			$(this).css('background-color','');
		}
	});

	$("#tipod").change(function(){
		var val = $(this).val();

		if(val=='R'){
			$('#dolar').val(<?php echo  round($this->datasis->dameval('SELECT referencia FROM monecam ORDER BY fecha DESC LIMIT 1'),2); ?>);
		}

		$('#clipro').prop('disabled'  ,false);
		$('#almacen').prop('disabled' ,false);
		$('#fecha').prop('disabled'   ,false);
		$('#asociado').prop('disabled',false);
		$('#observ1').prop('disabled' ,false);
		$('input[id^="codigo_"]').prop('disabled' ,false);
		$('input[id^="cana_"]').prop('disabled'   ,false);
		<?php if($opttipo=='C'){ ?>
			$('select[name^="precio_"]').prop('disabled'  ,false);
		<?php }?>	
		$('input[id^="desca_"]').prop('disabled'  ,false);

		if(val=='R'){
			$(this).css('background-color','#5BDB5B');
			//versaldo();
			$('#clipro').focus();
		}else if(val=='E'){
			$(this).css('background-color','#FF5454');
			//versaldo();
			$('#clipro').focus();
		}else{
			$('#clipro').prop('disabled'  ,true);
			$('#almacen').prop('disabled' ,true);
			$('#fecha').prop('disabled'   ,true);
			$('#asociado').prop('disabled',true);
			$('#observ1').prop('disabled' ,true);
			$('input[id^="codigo_"]').prop('disabled' ,true);
			$('input[id^="cana_"]').prop('disabled'   ,true);
			<?php if($opttipo=='C'){ ?>
				$('select[name^="precio_"]').prop('disabled'  ,true);
			<?php }?>
			$('input[id^="desca_"]').prop('disabled'  ,true);

			$(this).css('background-color','');
		}

		if(val=='R' || val=='E'){
			var arr=$('input[name^="codigo_"]');
			$.each(arr, function() {
				nom=this.name
				pos=this.name.lastIndexOf('_');
				if(pos>0){
					ind = this.name.substring(pos+1);
					$('#'+nom).autocomplete('destroy');
					$('#'+nom).removeData('autocomplete');
					autocod(ind);
				}
			});
		}
	});

	$("#tipod").change();
});

function versaldo(){
	var vclipro= $('#clipro').val();
	var vtipod = $('#tipod').val();
	if(vclipro!='' && vtipod!=''){
		$.ajax({
			url: "<?php echo site_url('ajax/saldoscon'); ?>",
			dataType: 'json', type: 'POST',
			data: {'clipro': vclipro, 'tipo': '<?php echo addslashes($opttipo); ?>', 'tipod': vtipod},
			success: function(data){
				if(data.length>0){
					$.prompt('Desea extraer los productos con saldo pendiente?', {
						title: "<span>Productos pendientes</span>",
						buttons: { 'Si': true, 'No':false },
						submit: function(e,v,m,f){
							if(v){
								truncate();
								for(var i = 0; i < data.length; i+=1){
									id   = add_itscon();
									item = data[i];
									$('#codigo_'+id).val(item.codigo);
									$('#desca_'+id).val(item.descrip);
									$('#precio1_'+id).val(item.base1);
									$('#precio2_'+id).val(item.base2);
									$('#precio3_'+id).val(item.base3);
									$('#precio4_'+id).val(item.base4);
									$('#itiva_'+id).val(item.iva);
									$('#sinvtipo_'+id).val(item.tipo);
									$('#sinvpeso_'+id).val(item.peso);
									$('#itpvp_'+id).val(item.base1);
									$('#costo_'+id).val(item.pond);
									$('#cana_'+id).val(item.cana);
									$('#cana_'+id).focus();
									$('#cana_'+id).select();
									post_modbus_sinv(Number(id));
								}
								showfac();
							}
						},
						focus: 0,
						defaultButton: 0
					});
				}
			}
		});
	}
}

function showfac(){
	<?php if($opttipo=='C'){ ?>
	var vtipod = $('#tipod').val();
	if(vtipod == 'R'){
		$(".fcfs").show();
	}else{
		$(".fcfs").hide();
	}
	<?php }else{ ?>
	$(".fcfs").hide();
	<?php } ?>
}

//Agrega el autocomplete
function autocod(id){
	var ajaxsinve = "<?php echo site_url('ajax/buscasinvart/S'); ?>";
	var ajaxsinvr = "<?php echo site_url('ajax/buscasinvart/S'); ?>";
	var vtipod    = $('#tipod').val();
	var ancho='.ui-autocomplete-input#codigoa_'+id;
	var ihtml;
	
	$('#codigo_'+id).click(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#cana_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#precio_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#precio_'+id).focusout(function (){
		importe(id);
	});

	$('#importe_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url: vtipod == 'R'? ajaxsinvr: ajaxsinve,
				type: "POST",
				dataType: "json",
				data: {"q":req.term.trim(), "alma": $('#almacen').val().trim(), "clipro": $('#clipro').val() },
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#codigo_'+id).val('')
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
							$('#lote_'+id).val('');
							$('#flote_'+id).val('');
							$('#pvp_'+id).val('');
							<?php if($opttipo=='P'){ ?>
								$('#precio_'+id).val('');
							<?php } ?>
							post_modbus_sinv(Number(id));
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
			if(ui.item.tipo.substr(0,1)=='C'){
				return true;
			}else{
				$('#codigo_'+id).val(ui.item.codigo);
				$('#desca_'+id).val(ui.item.descrip);
				$('#precio1_'+id).val(ui.item.base1);
				$('#preciod_'+id).text(roundNumber(ui.item.standardd,2));
				$('#precio2_'+id).val(ui.item.base2);
				$('#precio3_'+id).val(ui.item.base3);
				$('#precio4_'+id).val(ui.item.base4);
				$('#itiva_'+id).val(ui.item.iva);
				$('#sinvtipo_'+id).val(ui.item.tipo);
				$('#sinvpeso_'+id).val(ui.item.peso);
				$('#itpvp_'+id).val(ui.item.base1);
				$('#costo_'+id).val(ui.item.pond);
				<?php if($opttipo=='P'){ ?>
					$('#precio_'+id).val(ui.item.ultimo);
				<?php } ?>
				$('#cana_'+id).val('1');
				$('#cana_'+id).focus();
				$('#cana_'+id).select();
				$('#lote_'+id).val('');
				$('#flote_'+id).val('');
				$('#pvp_'+id).val('');
				post_modbus_sinv(Number(id));

			}
			setTimeout(function() {  $('#codigo_'+id).removeAttr("readonly"); }, 1500);
		},
		open: function() { $('#codigo_'+id).autocomplete("widget").width(420) }
	})
	.data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $( "<li>" )
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Existencia:</td><td>" + item.existen + "</td><td></td></tr></table></a>" )
		.appendTo( ul );
	};
}

//**********************************************************************
function codesta(mcodigo,ind){
	$('#idlotes').show();
	can = ind.toString();
	indice = ind;
	if(actcodigo != mcodigo){
		$.post( "<?php echo site_url('ajax/codesta'); ?>/", {mCOD: mcodigo})
		.done( function( data ) {
			$('#idcodesta').html(data);
			actcodigo = mcodigo;
			//diasinv(ind);
			var vcost = Number($('#_codesta').attr('data-costo'));
			if(!isNaN(vcost)){
				var valor = $("#costo_"+ind).val();
				if(valor==''){
					$("#costo_"+ind).val(vcost);
					importe(ind);
					$("#costo_"+ind).select();
				}
			}
		});
	}else{
		//diasinv(ind);
	}
	//Actualiza lote
	$('#lote' ).val( $('#lote_'  + can).val());
	$('#flote').val( $('#flote_' + can).val());
	$('#pvp'  ).val( $('#pvp_'+can).val());

	$('#baja').html('Indice: '+can+'<br>Lote:'+$('#lote_'+can).val()); 

}

$('#lote').focusout(function(){
	can = indice.toString();
	texto = $('#lote').val();
	$('#lote_'+can).val(texto);
	$('#baja').html('#lote_'+can+'='+texto+'<br>'+$('#lote_'+can).val());
});

$('#flote').change(function(){
	can = indice.toString();
	texto = $('#flote').val();
	$('#flote_'+can).val(texto);
});

$('#pvp').focusout(function(){
	can = indice.toString();
	texto = $("#pvp").val();
	$("#pvp_"+can).val(texto);
});


function importe(id){
	var ind     = id.toString();
	var cana    = Number($('#cana_'+ind).val());
	var precio  = Number($('#precio_'+ind).val());
	var importe = roundNumber(cana*precio,2);

	var dolar   = Number($('#dolar').val());
	var imported= roundNumber(cana*precio/dolar,2);
	
	$('#importe_'+ind).val(importe);
	$('#importe_'+ind+'_val').text(nformat(importe,2));
	$('#imported_'+ind).text(nformat(imported,2));

	totalizar();
}

function totalizar(){
	var iva    =0;
	var totalg =0;
	var itiva  =0;
	var itpeso =0;
	var totals =0;
	var importe=0;
	var peso   =0;
	var cana   =0;
	var dolar = Number($('#dolar').val());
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
			$('#imported_'+ind).text(nformat(roundNumber(importe/dolar,2),2));
		}
	});
	$("#peso").val(roundNumber(peso,2));
	$("#gtotal").val(roundNumber(totals+iva,2));
	$("#stotal").val(roundNumber(totals,2));
	$("#impuesto").val(roundNumber(iva,2));

	$("#peso_val").text(nformat(peso,2));
	$("#gtotal_val").text(nformat(totals+iva,2));
	$("#stotal_val").text(nformat(totals,2));
	$("#impuesto_val").text(nformat(iva,2));

	$("#gtotald").text(nformat((totals+iva)/dolar,2));
	$("#stotald").text(nformat(totals/dolar,2));
	$("#impuestod").text(nformat(iva/dolar,2));
}

// Convertir a Dolar
function adolar(){
	var importe= 0;
	var precio = 0;
	var cana   = 0;
	var dolar  = Number($('#dolar').val());
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cana_"+ind).val());
			precio  = Number($("#precio_"+ind).val());
			precio  = roundNumber(precio/dolar,2);
			importe = roundNumber(cana*precio,2);;
			$('#precio_'+ind).val(precio);
			//$('#importe_'+ind).val(importe);
			this.value = importe;
			//$('#importe_'+ind).val(importe);
			$('#importe_'+ind+'_val').text(nformat(importe,2));
		}
	});
	totalizar();
	$(':button').prop('disabled', true); 
	$('#enmoneda').html('<span style="color:green;"><b>Moneda: US$</b></span>');
}

// Convertir a Bolivar
function abolivar(){
	var importe= 0;
	var precio = 0;
	var cana   = 0;
	var dolar  = Number($('#dolar').val());
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cana_"+ind).val());
			precio  = Number($("#precio_"+ind).val());
			precio  = roundNumber(precio*dolar,2);
			importe = roundNumber(cana*precio,2);;
			$('#precio_'+ind).val(precio);
			//$('#importe_'+ind).val(importe);
			this.value = importe;
			//$('#importe_'+ind).val(importe);
			$('#importe_'+ind+'_val').text(nformat(importe,2));
		}
	});
	totalizar();
	$(':button').prop('disabled', true); 
	$('#enmoneda').html(' ');
}


function add_itscon(){
	var vtipod = $('#tipod').val();
	var can = itscon_cont.toString();
	if(vtipod!=''){
		var htm = <?php echo $campos; ?>;
		con = (itscon_cont+1).toString();
		htm = htm.replace(/<#i#>/g,can);
		htm = htm.replace(/<#o#>/g,con);
		$("#__PTPL__").after(htm);
		$("#cana_"+can).numeric(".");
		itscon_cont=itscon_cont+1;
		autocod(can);
		$('#codigo_'+can).focus();
		$('#cana_'+can).keypress(function(e){
			if(e.keyCode == 13) {
				add_itscon();
				return false;
			}
		});
	}
	return can;
}

function post_precioselec(ind,obj){
	if(obj.value=='o'){
		otro = prompt('Precio nuevo','');
		otro = Number(otro);
		if(!otro){
			obj.selectedIndex=0;
		}else{
			if(otro>0){
				var opt=document.createElement("option");
				opt.text = nformat(otro,2);
				opt.value= otro;
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
		}
	}
	importe(ind);
}

function post_modbus_scli(){
	var tipo  =Number($("#cliprotipo").val()); if(tipo>0) tipo=tipo-1;

	var arr=$('select[name^="precio_"]');
	$.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			id  = Number(ind);
			this.selectedIndex=tipo;
			importe(id);
		}
	});
	totalizar();
	$('#direc1_val').text($('#direc1').val());
	$('#nombre_val').text($('#nombre').val());
	$('#rifci_val').text($('#rifci').val());
	versaldo();
}

function post_modbus_sinv(nind){
	ind=nind.toString();
	var tipo =Number($("#cliprotipo").val()); if(tipo>0) tipo=tipo-1;
	$("#precio_"+ind).empty();
	var arr=$('#precio_'+ind);
	<?php if($opttipo=='C'){ ?>
		cdropdown(nind);
	<?php }?>
	$.each(arr, function() { this.selectedIndex=tipo; });
	importe(nind);
	totalizar();
}


function post_modbus_sprv(mclipro){
	<?php if($opttipo=='P'){ ?>
	var vtipod = $('#tipod').val();

	if(vtipod == 'R'){
		$.ajax({
			url: "<?php echo site_url('ajax/traeordc'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'cod_prv' : mclipro, 'todos':'N'},
			success: function(data){
				if(data != null){
					var pant  = "<table id='tordc'></table>";
					var promt = $.prompt(pant, {
						position: { width: 450 },
						title: "Seleccione solo una Orden o nota",
						buttons: { "Continuar": true },
						submit: function(e,v,m,f){
							var srows = $("#tordc").jqGrid('getGridParam','selarrrow');
							if(srows.length>0){
								var arr_num = [];
								for(var i=0;i < 1;i++){
									ret = $("#tordc").getRowData(srows[i]);
									if(ret.id.search(/^OC_[0-9]+$/i) >= 0){
										arr_num.push(ret.numero);
									}
								}
								$.ajax({
									url: "<?php echo site_url('inventario/scon/traeitordc2'); ?>",
									dataType: 'json',
									type: 'POST',
									data: {'ids' : srows},
									success: function(dat){
										if(dat=== null) return false;
										if(dat.length>0){
											truncate();
											var numero,ret,can;
											var can;
											var item;
											for(var i=0;i < dat.length;i++){
												id   = add_itscon();
												item = dat[i];
												$('#codigo_'+id).val(item.codigo);
												$('#desca_'+id).val(item.descrip);
												$('#cana_'+id).val(item.verificado); //cantidad);
												$('#precio_'+id).val(item.pond);
												$('#itiva_'+id).val(item.iva);
												$('#sinvtipo_'+id).val(item.tipo);
												$('#sinvpeso_'+id).val(item.peso);
												$('#marcado_'+id).val(item.marcado);
												if(item.control!=null){
													$('#nentrega_'+id).val(item.control);
												}
												importe(parseInt(id));
												if(item.activo=='N'){
													$('#tr_itscon_'+id).css("background-color","#FF7A46");
												}else{
													$('#tr_itscon_'+id).css("background-color", "transparent");
												}
												if(item.tipo.substr(0,1)=='S'){
													$('#cantidad_'+id).val(1);
													$('#cantidad_'+id).prop( 'type','hidden');
													$('#costo_'+id).hide();
												}else{
													$('#cantidad_'+id).prop( 'type','input');
													$('#costo_'+id).show();
												}
												if(item.numero!=null){
													$('#ordenc').val(item.numero);
												}
											}
											var htm = ''; //< ? php echo $cscstordc; ? >;
											$('input[id^="ordc_"]').remove();
											for(var i=0;i < 1;i++){
												can = i.toString();
												html = htm.replace(/<#i#>/g,can);
												$("#ordc_"+can).val(arr_num[i]);
											}
											//pintane();
										}

									},
								});
							}
						}
					});

					$("#tordc").jqGrid({
						datatype: "local",
						height: 230,
						colNames:["id","Tipo","N&uacute;mero","Fecha", "Peso","Monto"],
						colModel:[
							{name:"id"     , index:"id"     , key: true, hidden: true },
							{name:"tipo"   , index:"tipo"   , width:30 , align:"center"},
							{name:"numero" , index:"numero" , width:80 , align:"center"},
							{name:"fecha"  , index:"fecha"  , width:70 , align:"center"},
							{name:"peso"   , index:"peso"   , width:90 , align:"right"  , sorttype:"float"},
							{name:"monto"  , index:"monto"  , width:100, align:"right"  , sorttype:"float"}
						],
						multiselect: true,
						caption: "Seleccione los efectos que desee importar",
						rowNum:20,
						afterInsertRow:
							function( rid, aData, rowe){
								if(aData.tipo == 'OC'){
									$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#166D05" });
								}else{
									$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#95ACFE" });
								}
							},
					});
					for(var i=0;i<data.length;i++){
						$("#tordc").jqGrid('addRowData',data[i].id,data[i]);
					}
				}
				
			}
			
		});

	}
	<?php } ?>
}


function cdropdown(nind){
	var ind=nind.toString();
	var preca=$("#precio_"+ind).val();
	var pprecio  = document.createElement("select");

	pprecio.setAttribute("id"    , "precio_"+ind);
	pprecio.setAttribute("name"  , "precio_"+ind);
	pprecio.setAttribute("class" , "select");
	pprecio.setAttribute("style" , "width: 100px");
	pprecio.setAttribute("onchange" , "post_precioselec("+ind+",this)");

	var ban=0;
	var ii=0;
	var id='';

	if(preca==null || preca.length==0 || Number(preca)==0) ban=1;
	for(ii=1;ii<5;ii++){
		id =ii.toString();
		val=$("#precio"+id+"_"+ind).val();
		opt=document.createElement("option");
		opt.text =nformat(val,2);
		opt.value=val;
		pprecio.add(opt,null);
		if(val==preca){
			ban=1;
			pprecio.selectedIndex=ii-1;
		}
	}
	if(ban==0){
		opt=document.createElement("option");
		opt.text  = nformat(preca,2);
		opt.value = preca;
		pprecio.add(opt,null);
		pprecio.selectedIndex=4;
	}

	opt=document.createElement("option");
	opt.text = 'Otro';
	opt.value= 'o';
	pprecio.add(opt,null);

	$("#precio_"+ind).replaceWith(pprecio);
}

function del_itscon(id){
	var vtipod = $('#tipod').val();
	if(vtipod!=''){
		id = id.toString();
		$('#tr_itscon_'+id).remove();
		var arrs=$('input[id^="codigo_"]');
		if(arrs.length==0){
			add_itscon();
		}
		totalizar();
	}
}

function truncate(){
	$('tr[id^="tr_itscon_"]').remove();
	itscon_cont=0;
}
</script>
<?php } ?>


<table width="100%" style="margin: 0; width: 100%;">
	<tr>
		<td class="littletableheader" style='font-weight: bold;width:50px;'><?php echo $form->tipod->label;   ?>&nbsp;</td>
		<td class="littletablerow"    style='width:100px;'><?php echo $form->tipod->output;  ?>&nbsp;</td>
		<td class="littletableheader" style="width:70px;color:white;background-color:<?php echo ($opttipo=='C')? '#47D93D':'#0000EC';?>"><?php echo $form->clipro->label;  ?>*&nbsp;</td>
		<td colspan='2' class="littletablerow"> <?php echo $form->clipro->output,$form->cliprotipo->output,$form->nombre->output; ?>&nbsp;</td>
		<td class="littletablerow"    style='width:180px;align:center;'><div id='enmoneda'>&nbsp;</div></td>
	</tr><tr>
		<td class="littletableheader"><?php echo $form->fecha->label;      ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->fecha->output;     ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->dir_clipro->label  ?>&nbsp;</td>
		<td colspan='3' class="littletablerow"   ><?php echo $form->dir_clipro->output ?>&nbsp;</td>
	</tr><tr>
		<td class="littletableheader"          ><span class='fcfs'></span>&nbsp;</td>
		<td class="littletablerow" align="left"><span class='fcfs'></span>&nbsp;</td>
		<td class="littletableheader" ><?php echo $form->almacen->label;   "#0000EC"   ?>&nbsp;</td>
		<td class="littletablerow"    ><?php echo $form->almacen->output;    ?>&nbsp;</td>
		<td class="littletableheader" ><?php echo $form->dolar->label;  ?>&nbsp;</td>
		<td class="littletablerow" align="right"><?php echo $form->dolar->output; ?>&nbsp;
			<a href='#' style='background:#FFFF00;width:40pt;' onclick="abolivar()" title='Convertir precios a BsV.'>Bs.</a>
			<a href='#' style='background:#09FF00;width:40pt;' onclick="adolar()"   title='Convertir precios a US$.'>US$</a>
		</td>
	</tr>
</table>

<table align='center' width="100%">
	<tr>
		<td style='width:650px;'>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:220px;width:730px;'>
		<table width='100%'>
			<tr  id='__PTPL__'>
				<td style='font-weight: bold;background-color:#7098D0;'>C&oacute;digo</td>
				<td style='font-weight: bold;background-color:#7098D0;'>Descripci&oacute;n</td>
				<td style='font-weight: bold;background-color:#7098D0;'>Cantidad</td>
				<td style='font-weight: bold;background-color:#7098D0;'>Precio</td>
				<td style='font-weight: bold;background-color:#7098D0;'>P.$</td>
				<td style='font-weight: bold;background-color:#7098D0;'>Importe</td>
				<td style='font-weight: bold;background-color:#7098D0;'>US$</td>
				<?php if($form->_status!='show') {?>
					<td style='font-weight: bold;background-color:#7098D0;text-align:center'><a href='#' onclick="add_itscon()" title='Agregar otro producto'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0'))?></a></td>
				<?php } ?>
			</tr>

			<?php for($i=0;$i<$form->max_rel_count['itscon'];$i++) {
				$it_codigo   = "codigo_$i";
				$it_desca    = "desca_$i";
				$it_cana     = "cana_$i";
				$it_precio   = "precio_$i";
				$it_preciod  = "preciod_$i";
				$it_importe  = "importe_$i";
				$it_iva      = "itiva_$i";
				$it_tipo     = "sinvtipo_$i";
				$it_peso     = "sinvpeso_$i";
				$it_pvp      = "pvp_${i}";
				$it_lote     = "lote_${i}";
				$it_flote    = "flote_${i}";
				$it_imported = "imported_$i";

				$pprecios='';
				for($o=1;$o<5;$o++){
					$it_obj   = "precio${o}_${i}";
					$pprecios.= $form->$it_obj->output;
				}
				$pprecios .= $form->$it_iva->output;
				$pprecios .= $form->$it_tipo->output;
				$pprecios .= $form->$it_peso->output;
			?>
			<tr id='tr_itscon_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" nowrap><?php echo $form->$it_codigo->output; ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_desca->output;  ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_cana->output;   ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_precio->output;  ?></td>
				<td class="littletablerow" align="right"><div  style="color:green;" id='<?php echo $it_preciod; ?>'>0.00</div>
				<td class="littletablerow" align="right"><?php echo $form->$it_importe->output.$pprecios;?></td>
				<td class="littletablerow" align="right"><div  style="color:green;" id='<?php echo $it_imported; ?>'>0.00</div>
				<?php echo $form->$it_lote->output ?>
				<?php echo $form->$it_flote->output ?>
				<?php echo $form->$it_pvp->output ?>
				</td>
		
				<?php if($form->_status!='show') {?>
				<td class="littletablerow" style="text-align:center">
					<a href='#' onclick='del_itscon(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>
		</table>
		</div>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;width:730px;'>
		<table width='100%'>
			<tr>
				<td><b><?php echo $form->peso->label;    ?></b></td>
				<td><?php echo $form->peso->output;      ?></td>
				<td><b><?php echo $form->ordenc->label;    ?></b></td>
				<td><?php echo $form->ordenc->output;      ?></td>
				<td><b><?php echo $form->stotal->label;  ?></b></td>
				<td align='right' style='font-size:10pt;font-weight: bold;'><?php echo $form->stotal->output;  ?></td>
				<td align='right'><b>US$</b></td>
				<td align='right' style='font-size:10pt;font-weight: bold;color:green;'><div id='stotald'>0.00</div></td>
			</tr><tr>
				<td colspan='4'><b><?php echo $form->observ1->label;  ?></b></td>
				<td><b><?php echo $form->impuesto->label; ?></b></td>
				<td align='right' style='font-size:10pt;font-weight: bold;'><?php echo $form->impuesto->output;?></td>
				<td align='right'><b>US$</b></td>
				<td align='right' style='font-size:10pt;font-weight: bold;color:green;'><b><div id='impuestod'>0.00</div></b></td>
			</tr><tr>
				<td colspan='4'><?php echo $form->observ1->output; ?></td>
				<td><b><?php echo $form->gtotal->label;  ?></b></td>
				<td align='right' style='font-size:12pt;font-weight: bold;'><?php echo $form->gtotal->output;  ?></td>
				<td align='right'><b>US$</b></td>
				<td align='right' style='font-size:12pt;font-weight: bold;color:green;'><div id='gtotald'>0.00</div></td>
			</tr>
		</table>
		</div>
		
		<?php echo $container_bl ?>
		<?php echo $container_br ?>
		</td>
		<td  valign='top'>
		<?php if($form->_status!='show') {?>
			<div id='idlotes'>
				<table width="100%" style="background:#CFCFCF;">
					<tr>
						<td>Lote</td>
						<td class="littletablerow" align="left"><input type="text" name="lote" id="lote" type="input" class="input" size="12" autocomplete="off" /></td>
					</tr><tr>
						<td>Vence</td>
						<td class="littletablerow" align="left">
							<input name="flote" value="" id="flote" size="12" onclick="" onchange="" class="input" style="" type="text"></td>
					</tr><tr>
						<td>P.V.P.</td>
						<td class="littletablerow" align="left"><input type="text" name="pvp" value="" id="pvp" class="inputnum" size="12" autocomplete="off" /></td>
					</tr>
				</table>
				<div id='diasinv'   style='font-size:1.5em;font-weight: bold;'></div>
				<div id='idcodesta' style='overflow:auto;height:220px;'></div>

			</div>
			<div id="baja"></div>
		<?php } ?>
		</td>
	</tr>
</table>
<?php echo $form_end; ?>
<?php endif; ?>
