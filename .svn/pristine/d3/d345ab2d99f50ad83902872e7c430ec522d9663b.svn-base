<?php
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$campos   = $form->template_details('itordc');
$scampos  ='<tr id="tr_itordc_<#i#>">';
$scampos .='<td class="littletablerow" align="left" >'.$campos['codigo']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['descrip']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['cantidad']['field'].  '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['costo']['field']. '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['importe']['field'];
$scampos .='<td class="littletablerow" align="right"><div style="color:green;" id="imported_<#i#>">0.00</div>';
for($o=1;$o<5;$o++){
	$it_obj   = "precio${o}";
	$scampos .= $campos[$it_obj]['field'];
}
$scampos .= $campos['iva']['field'];
$scampos .= $campos['ultimo']['field'];
$scampos .= $campos['pond']['field'];
$scampos .= $campos['recibido']['field'];
$scampos .= $campos['sinvpeso']['field'];
$scampos .= $campos['codprv']['field'].'</td>';

$scampos .= '<td class="littletablerow" align="center"><a href=# onclick="del_itordc(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($scampos);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

//echo $form_scripts;
echo $form_begin;
if($form->_status!='show'){
 $atts = array(
              'width'      => '800',
              'height'     => '600',
              'scrollbars' => 'yes',
              'status'     => 'yes',
              'resizable'  => 'yes',
              'screenx'    => '0',
              'screeny'    => '0'
            );

$sug = anchor_popup('compras/ordc/bussug', 'Buscar Sugerencias', $atts);

?>

<script language="javascript" type="text/javascript">
var itordc_cont=<?php echo $form->max_rel_count['itordc']; ?>;
var actcodigo='';
var indice = 0;

$(function(){
	$(".inputnum").numeric(".");
	totalizar();

	$("#fecha").datepicker({    dateFormat: "dd/mm/yy" });
	$("#arribo").datepicker({   dateFormat: "dd/mm/yy" });

	$('input[id^="cana_"]').keypress(function(e){
		if(e.keyCode == 13){
			add_itordc();
			return false;
		}
	});

	for(var i=0;i < <?php echo $form->max_rel_count['itordc']; ?>;i++){
		autocod(i.toString());
	}

	$('#proveed').autocomplete({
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
							$('#sprvreteiva').val('0');
						}else if(data.length==1){
								$('#proveed').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
								$('#proveed').autocomplete('close');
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
			$('#proveed').attr("readonly", "readonly");

			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text(ui.item.nombre);
			$('#proveed').val(ui.item.proveed);

			setTimeout(function() {  $('#proveed').removeAttr("readonly"); }, 1500);
		}
	});

	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
			var nom=this.name
			var pos=this.name.lastIndexOf('_');
			if(pos>0){
				var ind = this.name.substring(pos+1);
				$('#costo_'+ind).focus();
				$('#costo_'+ind).select();
			}
			return false;
		}
	});

	$('input[name^="costo_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itordc();
			return false;
		}
	});

	$('#codprv').focusout(function(){
		var can = 0;
		can   = indice.toString();
		texto = $('#codprv').val();
		$('#codprv_'+can).val(texto);
	});

});

function post_modbus_sprv(){
	$('#nombre_val').text($('#nombre').val());
}

function diasinv(ind){
	var pend = Number($('#_codesta').attr('data-pend'));
	var desp = Number($('#_codesta').attr('data-desp'));
	var cant = Number($('#cantidad_'+ind).val());
	var dias = Math.ceil(desp+(pend*cant));

	if(!isNaN(dias) && dias>0){
		$('#diasinv').text("Días de Inv.: "+dias);
	}else{
		$('#diasinv').text('');
	}
}

//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).click(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#cantidad_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#cantidad_'+id).focusout(function (){
		//importe(id);
	});

	$('#costo_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#costo_'+id).focusout(function (){
		//importe(id);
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
				url:  "<?php echo site_url('ajax/buscascstart'); ?>",
				type: "POST",
				dataType: "json",
				data: {'q':req.term,'sprv':$('#proveed').val(), 'alma':$('#almacen').val().trim() },
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							//$('#codigo_'+id).val("");
							$('#descrip_'+id).val("");
							$('#descrip_'+id+'_val').text("");
							$('#iva_'+id).val(0);
							$('#sinvpeso_'+id).val(0);
							$('#costo_'+id).val(0);
							$('#cantidad_'+id).val('');
							$('#codprv_'+id).val('');
						}else{
							if(data.length==1){
								$('#audioclick')[0].play();
								$('#codigo_'+id).data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
								$('#codigo_'+id).autocomplete('close');
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
							}
						}
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			var dolar    = Number($('#dolar').val());
			var preca    = 0;
			var importe  = 0;
			var imported = 0;

			$('#codigo_'+id).attr("readonly", "readonly");

			//var cana=Number($('#cantidad_'+id).val());
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			$('#descrip_'+id+'_val').text(ui.item.descrip);
			$('#iva_'+id).val(ui.item.iva);
			$('#sinvpeso_'+id).val(ui.item.peso);
		<?php 
			$ultimo = $this->datasis->traevalor('ORDCULTIMO','(S/N) Usar el precio ultimo en las ordenes de compra');
			if($ultimo == 'S'){
		?>
				$('#costo_'+id).val(ui.item.ultimo);
				preca    = Number(ui.item.ultimo);
				importe  = roundNumber(ui.item.ultimo,2);
				imported = roundNumber(ui.item.ultimo/dolar,2);
		<?php }else{ ?>
				$('#costo_'+id).val(ui.item.pond);
				preca    = Number(ui.item.pond);
				importe  = roundNumber(ui.item.pond,2);
				imported = roundNumber(ui.item.pond/dolar,2);
		<?php }?>

			$('#codprv_'+id).val(ui.item.codprv);
			$('#codprv').val(ui.item.codprv);
			$('#cantidad_'+id).val('1');


			$('#importe_'+id).val(importe);
			$('#imported_'+id).text(nformat(imported,2));

			importe(parseInt(id));

			//totalizar();
			setTimeout(function(){  $('#codigo_'+id).removeAttr("readonly"); }, 1500);

			$('#cantidad_'+id).focus();
			$('#cantidad_'+id).select();

			//codesta(ui.item.codigo,id);
		}
	});
}

function codesta(mcodigo,ind){
	indice = ind;
	if(actcodigo != mcodigo){
		$.post( "<?php echo site_url('ajax/codesta'); ?>/", 
		{
			mCOD: mcodigo <?php echo ($form->_status=='modify')? ',orden:"'.trim($form->numero->value).'"' : ''; ?>,
			mPROV: $('#proveed').val()
		})
		.done(function(data){
			$("#idcodesta").html(data);
			actcodigo = mcodigo;
			if($("#_codesta").length){
				$("#_codesta").click(function(){
					var iid = $("#_codesta").attr('data-id');
					mgraf(iid);
				});
				$("#_codesta").css('cursor', 'pointer');
			}
			diasinv(ind);
		});
	}else{
		diasinv(ind);
	}
	//Actualiza codigo de proveedor
	$('#codprv').val( $('#codprv_' + ind).val());
}

function mgraf(iid){
	$.post("<?php echo site_url('compras/ordc/grafico') ?>/"+iid, function(data){
		$("#fshow").dialog( {height: 500, width: 750, title: "Gráfico"} );
		$("#fshow").html(data);
		$("#fshow").dialog("open");
	});
}

function importe(id){
	var ind      = id.toString();
	var cana     = Number($("#cantidad_"+ind).val());
	var costo    = Number($("#costo_"+ind).val());
	var importe  = roundNumber(cana*costo,2);
	var dolar    = Number($('#dolar').val());
	var imported = roundNumber(cana*costo/dolar,2);

	$('#importe_'+ind).val(importe);
	$('#imported_'+ind).text(nformat(imported,2));

	totalizar();
}

function totalizar(){
	var iva     = 0;
	var totalg  = 0;
	var itpeso  = 0;
	var totals  = 0;
	var importe = 0;
	var peso    = 0;
	var cana    = 0;
	var itiva   = 0;
	var itpeso  = 0;
	var dolar   = Number($('#dolar').val());
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cantidad_"+ind).val());
			iva     = Number($("#iva_"+ind).val());
			itpeso  = Number($("#sinvpeso_"+ind).val());
			importe = Number(this.value);

			peso    = peso+(itpeso*cana);
			iva     = iva+importe*(iva/100);
			totals  = totals+importe;

			$('#imported_'+ind).text(nformat(roundNumber(importe/dolar,2),2));

		}
	});
	$("#peso").val(roundNumber(peso,2));
	$("#montonet").val(roundNumber(totals+iva,2));
	$("#montotot").val(roundNumber(totals,2));
	$("#montoiva").val(roundNumber(iva,2));

	$("#peso_val").text(nformat(peso,2));
	$("#montonet_val").text(nformat(totals+iva,2));
	$("#montotot_val").text(nformat(totals,2));
	$("#montoiva_val").text(nformat(iva,2));

	$("#montonetd").text(nformat((totals+iva)/dolar,2));
	$("#montototd").text(nformat(totals/dolar,2));
	$("#montoivad").text(nformat(iva/dolar,2));

}

// Convertir a Dolar
function adolar(){
	var importe = 0;
	var costo   = 0;
	var cana    = 0;
	var dolar   = Number($('#dolar').val());
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom = this.name
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cantidad_"+ind).val());
			costo   = Number($("#costo_"+ind).val());
			costo   = roundNumber(costo/dolar,2);
			importe = roundNumber(cana*costo,2);;
			$('#costo_'+ind).val(costo);
			this.value = importe;
		}
	});
	totalizar();
	$(':button').prop('disabled', true); 
	$('#enmoneda').html('<span style="color:green;"><b>Moneda: US$</b></span>');
}

// Convertir a Bolivar
function abolivar(){
	var importe= 0;
	var costo  = 0;
	var cana   = 0;
	var dolar  = Number($('#dolar').val());
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cantidad_"+ind).val());
			costo   = Number($("#costo_"+ind).val());
			costo   = roundNumber(costo*dolar,2);
			importe = roundNumber(cana*costo,2);;
			$('#costo_'+ind).val(costo);
			this.value = importe;
		}
	});
	totalizar();
	$(':button').prop('disabled', false); 
	$('#enmoneda').html(' ');
}


function post_modbus_sinv(id){
	var cana    = Number($("#cantidad_"+id).val());
	var descrip = $('#descrip_'+id).val();

	if(cana<=0) $("#cantidad_"+id).val('1');
	$('#cantidad_'+id).focus();
	$('#cantidad_'+id).select();
	$('#descrip_'+id+'_val').text(descrip);
}

function add_itordc(){
	var htm = <?php echo $campos; ?>;
	can = itordc_cont.toString();
	con = (itordc_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#cantidad_"+can).numeric(".");
	$("#codigo_"+can).focus();

	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    $('#costo_'+can).focus();
			$('#costo_'+can).select();
			return false;
		}
	});

	$("#costo_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itordc();
			return false;
		}
	});

	itordc_cont=itordc_cont+1;
	autocod(can);
	return can;

}

function del_itordc(id){
	id = id.toString();
	$('#tr_itordc_'+id).remove();

	var arr = $('input[id^="codigo_"]');
	if(arr.length<=0){
		add_itordc();
	}
	totalizar();
}

</script>
<?php } ?>

<table align="center" style="border-spacing: 0;border-collapse: collapse;width:100%">
	<tr>
		<td>
		<table width="100%" style="margin: 0; width: 100%;border: 1px outset #9AC8DA;background: #FFFDE9;">
			<tr>
				<td class="littletableheader" width="100"> <?php echo $form->proveed->label;  ?>&nbsp;</td>
				<td class="littletablerow"    width="75"><?php echo $form->proveed->output ?></td>
				<td class="littletablerow" colspan='3' ><b id='nombre_val'><?php echo $form->nombre->value ?></b><?php echo $form->nombre->output ?></td>
				<td class="littletableheader" width="60"><?php echo $form->fecha->label;    ?>*&nbsp;</td>
				<td class="littletablerow"    width="100"><?php echo $form->fecha->output;   ?>&nbsp;</td>
				<td style='background:white;' width="20"><a href='#' style='background:#09FF00;' onclick="adolar()"   title='Convertir precios a US$.'><?php echo img(array('src' =>'images/MonUSD.jpeg', 'height' => 25, 'alt'=>'Convertir precios a US$.', 'title' => 'Convertir precios a US$.', 'border'=>'0')); ?></a></td>
			</tr><tr>
				<td class="littletableheader"><?php echo $form->almacen->label  ?>&nbsp;</td>
				<td class="littletablerow" >  <?php echo $form->almacen->output ?>&nbsp;</td>
				<td class="littletablerow" align='center'  >
					<?php if($form->_status!='show'){ ?>
						<a href="#" style='font-size:10px;border-radius: 2px;background-color: #95F999;padding: 2px 16px;text-decoration:none;font-weight:bold;color:#0C3803' onclick="bus_sug=window.open('/proteoerp/compras/ordc/bussug', 'bussug', 'width=850,height=650,scrollbars=yes,status=yes,resizable=yes,screenx=0,screeny=0')">SUGERENCIAS</a>
					<?php } ?>
				</td>
				<td class="littletableheader" align='right'><?php echo $form->dolar->label;  ?>&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->dolar->output; ?>&nbsp;</td>
				<td class="littletableheader"><?php echo $form->arribo->label;  ?>&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->arribo->output; ?>&nbsp;</td>
				<td style='background:white;'><a href='#' style='background:#FFFF00;' onclick="abolivar()" title='Convertir precios a BsV.'><?php echo img(array('src' =>'images/MonBs.jpeg',  'height' => 25, 'alt'=>'Convertir precios a BsV.', 'title' => 'Convertir precios a BsV.', 'border'=>'0')); ?></a></td>
			</tr>
		</table>
		</td>
	</tr>
	<tr>
		<td>
		<table>
			<tr>
				<td valign='top'>
				<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:230px;width:650px;'>
				<table width='100%'>
					<tr id='__PTPL__'>
						<td style='width:105px;' class="littletableheaderdet">C&oacute;digo</td>
						<td class="littletableheaderdet">Descripci&oacute;n</td>
						<td style='width: 60px;' class="littletableheaderdet">Cantidad</td>
						<td style='width: 75px;' class="littletableheaderdet">Costo</td>
						<td style='width: 75px;' class="littletableheaderdet">Importe</td>
						<td style='width: 40px;' class="littletableheaderdet">US$</td>
						<?php if($form->_status!='show') {?>
							<td style='width: 15px;' class="littletableheaderdet" align='center'><a href='#' onclick="add_itordc()" title='Agregar fila'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 16, 'alt'=>'Agregar fila', 'title' => 'Agregar fila', 'border'=>'0')); ?></a></td>
						<?php } ?>
					</tr>

					<?php for($i=0;$i<$form->max_rel_count['itordc'];$i++) {
						$it_codigo    = "codigo_$i";
						$it_descrip   = "descrip_$i";
						$it_cantidad  = "cantidad_$i";
						$it_costo     = "costo_$i";
						$it_importe   = "importe_$i";
						$it_iva       = "iva_$i";
						$it_ultimo    = "ultimo_$i";
						$it_pond      = "pond_$i";
						$it_peso      = "sinvpeso_$i";
						$it_tipo      = "sinvtipo_$i";
						$it_recibido  = "recibido_$i";
						$it_codprv    = "codprv_$i";
						$it_imported = "imported_$i";

						$pprecios='';
						for($o=1;$o<5;$o++){
							$it_obj   = "precio${o}_${i}";
							$pprecios.= $form->$it_obj->output;
						}
						$pprecios .= $form->$it_ultimo->output;
						$pprecios .= $form->$it_pond->output;
						$pprecios .= $form->$it_iva->output;
						$pprecios .= $form->$it_peso->output;
						$pprecios .= $form->$it_recibido->output;
						$pprecios .= $form->$it_codprv->output;
					?>
		
					<tr id='tr_itordc_<?php echo $i; ?>'>
						<td class="littletablerow" align="left" nowrap><?php echo $form->$it_codigo->output; ?></td>
						<td class="littletablerow" align="left" ><?php echo $form->$it_descrip->output;  ?></td>
						<td class="littletablerow" align="right"><?php echo $form->$it_cantidad->output;   ?></td>
						<td class="littletablerow" align="right"><?php echo $form->$it_costo->output;  ?></td>
						<td class="littletablerow" align="right"><?php echo $form->$it_importe->output.$pprecios;?></td>
						<td class="littletablerow" align="right"><div  style="color:green;" id='<?php echo $it_imported; ?>'>0.00</div></td>
		
						<?php if($form->_status!='show') {?>
						<td class="littletablerow" align='center'>
							<a href='#' onclick='del_itordc(<?php echo $i ?>);return false;'><?php echo img('images/delete.png');?></a>
						</td>
						<?php } ?>
					</tr>
					<?php } ?>
				</table>
				</div>
				<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;width:650px;'>
				<table width='100%'>
					<tr>
						<td rowspan='3' valign='top' style='width: 120px;'>
							<?php echo $container_bl.$container_br; ?>
							Condiciones<br>
							<?php echo $form->condi->output;  ?>
						</td>
						<td class="littletablerowth" align="right" ><?php echo $form->montotot->label; ?></td>
						<td class="littletablerow"   align="right" style='font-size:1.2em;font-weight:bold;'><?php echo $form->montotot->output; ?></td>
						<td align='right'><b>US$</b></td>
						<td align='right' style='font-size:10pt;font-weight: bold;color:green;'><div id='montototd'>0.00</div></td>
					</tr><tr>
						<td class="littletablerowth" align="right" ><?php echo $form->montoiva->label; ?></td>
						<td class="littletablerow"   align="right" style='font-size:1.2em;font-weight:bold;'><?php echo $form->montoiva->output;   ?></td>
						<td align='right'><b>US$</b></td>
						<td align='right' style='font-size:10pt;font-weight: bold;color:green;'><b><div id='montoivad'>0.00</div></b></td>
					</tr><tr>
						<td class="littletablerowth" align="right" ><?php echo $form->montonet->label; ?></td>
						<td class="littletablerow"   align="right" style='font-size:1.5em;font-weight:bold;'><?php echo $form->montonet->output; ?></td>
						<td align='right'><b>US$</b></td>
						<td align='right' style='font-size:12pt;font-weight: bold;color:green;'><div id='montonetd'>0.00</div></td>
					</tr>
				</table>
				</div>
				</td>
				<td valign='top'>
					<table width="100%" style="border: 1px solid #AFAFAF;background:#CFCFCF;">
						<tr>
							<td align='center'>Codigo segun el Proveedor</td>
						</tr><tr>
							<td class="littletablerow" align="center"><input type="text" name="codprv" id="codprv" type="input" class="input" size="20" autocomplete="off" /></td>
						</tr>
					</table>
					<div id='diasinv' style='font-size:1.5em;font-weight: bold;'></div>
					<div id='idcodesta' style='overflow:auto;height:290px;width:190px'></div>
				</td>
			<tr>
		</table>
		</td>
	</tr>

<?php echo $form_end; ?>


	<?php if($form->_status == 'show'){ ?>
	<tr>
		<td>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
			<table width='100%' cellspacing='1' >
				<tr style='font-size:12px;color:#0B3B0B;background-color: #F7BE81;'>
					<td align='center' >Usuario</td>
					<td align='center' >Nombre </td>
					<td align='center' >Fecha  </td>
					<td align='center' >Hora   </td>
					<td align='center' >Transacci&oacute;n</td>
				</tr>
				<tr>
					<?php
						$mSQL='SELECT us_nombre FROM usuario WHERE us_codigo='.$this->db->escape(trim($form->_dataobject->get('usuario')));
						$us_nombre = $this->datasis->dameval($mSQL);

					?>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('usuario'); ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $us_nombre ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('estampa'); ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('hora'); ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('transac'); ?>&nbsp;</td>
				</tr>
			</table>
			</fieldset>
		</td>
	</tr>
	<?php } ?>
</table>
<?php endif; ?>
