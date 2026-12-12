<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'){
	echo $form->output;
	exit();
}else{
	$amost = array('codigo','descrip','vence','lote','cana');
	$html='<tr id="tr_depomovit_<#i#>">';
	$campos=$form->template_details('depomovit');
	foreach($amost as $amos){
		//foreach($campos as $nom=>$nan){
		$pivot = $campos[$amos]['field'];
		//$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show'){
	$html.='<td class="littletablerow"><a href=# onclick=\'del_depomovit(<#i#>);return false;\'>'.img('images/delete.png').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
depomovit_cont=<?php echo $form->max_rel_count['depomovit'] ?>;
$(function(){
	var finit=true;
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['depomovit']; ?>;i++){
		$("#vence_"+i.toString()).datepicker({ dateFormat: "dd/mm/yy" });
		autocod(i.toString());
	}
	$('input[name^="cana_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_depomovit();
			return false;
		}
	});

	$("#tipo option").each(function(){
		var val = $(this).val();
		if(val=='E'){
			$(this).css('background-color','#5BDB5B');
		}else if(val=='S'){
			$(this).css('background-color','#FF5454');
		}else{
			$(this).css('background-color','#EFF0F1');
		}
	});

	$("#origen").change(function(){
		var val = $(this).val();

		if(val.length>0){
			$("#numero").prop('readonly',false);
		}else{
			$("#numero").prop('readonly',true);
		}

		$('#clipro').unbind();
		if(val=='C'){
			$('#clipro').prop('readonly',false);
			$('#clipro').autocomplete({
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
									$('#clipro').val('');
								}else if(data.length==1){
									$('#clipro').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
									$('#clipro').autocomplete('close');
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
					$('#clipro').val(ui.item.value);

					$('#nombre').val(ui.item.nombre);
					$('#nombre_val').text(ui.item.nombre);
					$('#clipro').val(ui.item.proveed);

					//Busca ordenes de compras
					var ttipo = $('#tipo').val();
					if(ttipo=='E'){
						$.ajax({
							url: "<?php echo site_url('ajax/traeorden'); ?>",
							dataType: 'json',
							type: 'POST',
							data: {'cod_prv' : ui.item.proveed},
							success: function(data){
								if(data != null){
									var pant  = "<table id='tordc'></table>";

									var promt = $.prompt(pant, {
										position: { width: 450 },
										title: "El proveedor posee la siguiente lista de ordenes",
										buttons: { "Continuar": true },
										submit: function(e,v,m,f){
											var srows = jQuery("#tordc").jqGrid('getGridParam','selarrrow');
											if(srows.length>0){
												var arr_num = [];
												for(var i=0;i < srows.length;i++){
													ret  = $("#tordc").getRowData(srows[i]);
													if(ret.id.search(/^OC_[0-9]+$/i) >= 0){
														arr_num.push(ret.numero);
													}
												}

												var ubica = $('#ubica').val();
												$.ajax({
													url: "<?php echo site_url('ajax/traeitordc'); ?>",
													dataType: 'json',
													type: 'POST',
													data: {'ids' : srows},
													success: function(dat){
														if(dat=== null) return false;
														if(dat.length>0){
															truncate();
															var can, item;
															for(var i=0;i < dat.length;i++){
																item=dat[i];
																if(ubica=="" || item.ubica=="" || ubica==item.ubica){
																	can=add_depomovit();
																	$("#codigo_"+can).val(item.codigo);
																	$("#cana_"+can).val(item.cantidad);
																	$("#descrip_"+can).val(item.descrip);
																	post_modbus(can);
																}
															}

															var auxiliar = arr_num.join();
															$("#auxiliar").val(auxiliar);
														}
													},
												});

											}
										}
									});

									jQuery("#tordc").jqGrid({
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
										jQuery("#tordc").jqGrid('addRowData',data[i].id,data[i]);
									}

								}
							},
						});
					}
					//Fin de las ordenes de compras

					setTimeout(function(){ $('#clipro').removeAttr("readonly"); }, 1500);
				}
			});
		}else{
			$("#clipro").prop('readonly',true);
		}
	});

	$("#tipo").change(function(){
		var val    = $(this).val();
		var origen = $('#origen').val();

		if(val=='E'){
			$(this).css('background-color','#5BDB5B');
			$("#origen").prop('disabled',false);
			$("#origen option[value*='R']").prop('disabled',true);
			$("#origen option[value*='V']").text('Dev. de Venta');
			$("#origen option[value*='C']").text('Compra');
			$("#origen option[value*='S']").prop('disabled',true);
		}else if(val=='S'){
			$(this).css('background-color','#FF5454');
			$("#origen").prop('disabled',false);
			$("#origen option[value*='R']").prop('disabled',false);
			$("#origen option[value*='V']").text('Venta');
			$("#origen option[value*='C']").text('Dev. de Compra');
			$("#origen option[value*='S']").prop('disabled',false);
		}else{
			$("#origen").prop('disabled',true);
			$(this).css('background-color','#EFF0F1');
		}

		if(!finit){
			if(origen!='C'){
				$('#origen').val('');
				$('#numero').val('');
				$('#clipro').val('');
				$('#nombre').val('');
				$('#nombre_val').text('');
				$("#origen").change();

				truncate();
				add_depomovit();
			}
		}
	});

	$('#origen').change(function(){
		var val = $(this).val();

		if(val=='R' || val=='V' || val=='S'){
			if(!finit){
				$('#clipro').val('');
				$('#nombre').val('');
				$('#nombre_val').text('');
			}
			$('#clipro').attr('readonly','readonly');
		}else{
			$('#clipro').removeAttr('readonly');
		}

		$('#numero').focus();
		$('#numero').select();
	});

	$("#ubica").change(function(){
		var origen = $('#origen').val();
		$('#numero').focus();

		if(origen!='C' && origen!='T'){
			ajaxit();
		}
	});

	$("#tipo").css('font-weight','bold');

	$('#numero').autocomplete({
		source: function(req, add){
			var origen = $('#origen').val();
			$.ajax({
				url:  "<?php echo site_url('inventario/depomov/ajaxbus'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {'q':req.term , 'origen':origen, 'ubica':$('#ubica').val(), 'tipo':$('#tipo').val()},
				success:
					function(data){
						if(data.length==1){
							$('#numero').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
							$('#numero').autocomplete('close');
						}else if(data.length==0){
							if(origen!='C' && origen!='T'){
								truncate();

								$('#clipro').val('');
								$('#nombre').val('');
								$('#nombre_val').text('');
							}

						}else{
							var sugiere = [];
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					},
			});
		},
		minLength: 1,
		select: function( event, ui ) {
			var origen = $('#origen').val();
			$('#numero').attr('readonly','readonly');
			$('#numero').val(ui.item.value);
			$('#clipro').val(ui.item.clipro);
			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text(ui.item.nombre);
			$('#tipo').val(ui.item.tipo);
			setTimeout(function(){ $('#numero').removeAttr('readonly'); }, 1500);

			if(origen!='C' && origen!='T'){
				ajaxit();
			}
		},
		open: function() { $('#numero').autocomplete("widget").width(250); }
	});

	$("#origen").change();
	$("#tipo").change();
	finit=false;
});

function ajaxit(){
	var origen = $('#origen').val();
	var numero = $('#numero').val();
	var ubica  = $('#ubica').val();
	var tipo   = $('#tipo').val();

	if(numero.length>0 && tipo.length>0){
		$.ajax({
			url:  "<?php echo site_url('inventario/depomov/ajaxit'); ?>",
			type: 'POST',
			dataType: 'json',
			data: {'numero':numero, 'origen':origen, 'ubica':ubica, 'tipo':tipo},
			success:
				function(data){
					truncate();
					$.each(data,
						function(i, val){
							if(val.codigo!=""){
								can=add_depomovit();
								$("#codigo_"+can).val(val.codigo);
								$("#cana_"+can).val(val.cana);
								$("#descrip_"+can).val(val.descrip);
								$("#lote_"+can).val(val.lote);
								$("#vence_"+can).val(val.vence);
								post_modbus(can);
							}
						}
					);
				},
			}
		);
	}
}

function post_modbus(id){
	//var id      = i.toString();
	var descrip = $('#descrip_'+id).val();
	$('#descrip_'+id+'_val').text(descrip);
	$('#cana_'+id).focus();
}
//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscascstart'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {"q":req.term},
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
			$('#codigo_'+id).attr('readonly','readonly');
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			post_modbus(id);
			setTimeout(function(){ $('#codigo_'+id).removeAttr('readonly'); }, 1500);
		}
	});
}

function add_depomovit(){
	var htm = <?php echo $campos; ?>;
	can = depomovit_cont.toString();
	con = (depomovit_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#cana_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#vence_"+can).datepicker({ dateFormat: "dd/mm/yy" });
	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_depomovit();
			return false;
		}
	});
	depomovit_cont=depomovit_cont+1;
	return can;
}

function truncate(){
	$('tr[id^="tr_depomovit_"]').remove();
	depomovit_cont=0;
}

function del_depomovit(id){
	id = id.toString();
	$('#tr_depomovit_'+id).remove();
}
</script>
<?php } ?>
<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->tipo->label;    ?>*</td>
			<td class="littletablerow"  ><?php echo $form->tipo->output;   ?></td>
			<td class="littletablerowth"><?php echo $form->ubica->label;   ?>*</td>
			<td class="littletablerow"  ><?php echo $form->ubica->output;  ?></td>
		</tr><tr>
			<td class="littletablerowth"><?php echo $form->origen->label;  ?>*</td>
			<td class="littletablerow"  ><?php echo $form->origen->output; ?></td>
			<td class="littletablerowth"><?php echo $form->numero->label;  ?>*</td>
			<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		</tr><tr>
			<td class="littletablerowth"><?php echo $form->clipro->label;  ?></td>
			<td class="littletablerow"  colspan='3'><?php echo $form->clipro->output; ?><?php echo $form->nombre->output; ?></td>
		</tr><tr>
			<td colspan='4'>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
			<table width='100%'>
				<tr id='__PTPL__'>
					<td bgcolor='#7098D0' width="80">C&oacute;digo</td>
					<td bgcolor='#7098D0' >Descripci&oacute;n</td>
					<td bgcolor='#7098D0' width="80">Vence</td>
					<td bgcolor='#7098D0' width="80">Lote</td>
					<td bgcolor='#7098D0' width="80">Cantidad</td>
					<?php if($form->_status!='show') {?>
					<td bgcolor='#7098D0' width="18"><a href='#' onclick="add_depomovit()" title='Agregar una linea'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 16, 'alt'=>'Agregar otra linea', 'title' => 'Agregar otra linea', 'border'=>'0')); ?></a></td>
					<?php } ?>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['depomovit'];$i++){
					$obj1 = "id_$i";
					$obj3 = "codigo_$i";
					$obj4 = "descrip_$i";
					$obj5 = "vence_$i";
					$obj6 = "lote_$i";
					$obj7 = "cana_$i";
				?>
				<tr id='tr_depomovit_<?php echo $i; ?>' id='__PTPL__'>
					<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj6->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow"><a href="#" onclick='del_depomovit(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
					<?php } ?>
				</tr>
				<?php } ?>
			</table>
			</div>
			</td>
		</tr><tr>
			<td colspan='4'><?php echo $form->observa->label.br().$form->observa->output.$form->auxiliar->output; ?></td>
		</tr>
	</table>
</fieldset>
<?php echo $form_end; ?>
