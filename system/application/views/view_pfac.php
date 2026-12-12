<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);
$_estado = '';
$_email  = '';
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$campos=$form->template_details('itpfac');
$scampos  ='<tr id="tr_itpfac_<#i#>">';
$scampos .='<td class="littletablerow" align="left" >'.$campos['codigoa']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['desca']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['cana']['field'].  '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['preca']['field']. '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['tota']['field'];
for($o=1;$o<5;$o++){
	$it_obj   = "precio${o}";
	$scampos .= $campos[$it_obj]['field'];
}
$scampos .= $campos['itiva']['field'];
$scampos .= $campos['sinvtipo']['field'];
$scampos .= $campos['itpvp']['field'];
$scampos .= $campos['itcosto']['field'];
$scampos .= $campos['sinvpeso']['field'];
$scampos .= $campos['itmmargen']['field'];
$scampos .= $campos['itformcal']['field'];
$scampos .= $campos['itultimo']['field'];
$scampos .= $campos['itpond']['field'];
$scampos .= $campos['precat']['field'];
$scampos .= $campos['itpm']['field'].'</td>';
$scampos .= '<td class="littletablerow"  align="center"><a href=# onclick="del_itpfac(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($scampos);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

echo $form_scripts;
echo $form_begin;

if($form->_status=='show'){
	$dbcliente = $this->db->escape($form->cliente->value);
	$mSQL = 'SELECT  b.entidad FROM scli a JOIN estado b ON a.estado = b.codigo WHERE a.cliente='.$dbcliente;
	$_estado  = 'ESTADO '.$this->datasis->dameval($mSQL);
	$_email   = $this->datasis->dameval('SELECT email FROM scli WHERE cliente='.$dbcliente);
}

if($form->_status!='show'){
	$_ivas    = $this->datasis->ivaplica();
?>
<script language="javascript" type="text/javascript">
var itpfac_cont=<?php echo $form->max_rel_count['itpfac']; ?>;
var actcodigo= '';
var ptasa      = <?php echo $_ivas['tasa']; ?>;
var padicional = <?php echo $_ivas['sobretasa']; ?>;
var preducida  = <?php echo $_ivas['redutasa']; ?>;

$(function(){
	/*$(document).keydown(function(e){
		if (e.which == 13) return false;
	});*/
	$("#mmargen").hide();
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });

	$(".inputnum").numeric(".");
	totalizar();
	for(var i=0;i < <?php echo $form->max_rel_count['itpfac']; ?>;i++){
		<?php if(!($faplica < $fenvia)){ ?>
		cdropdown(i);
		<?php }?>
		autocod(i.toString());

		$('#cana_'+i.toString()).focus(function (){
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				if(this.value!=''){
					var ind = this.name.substring(pos+1);
					var cod = $('#codigoa_'+ind).val();
					if(cod != ""){
						codesta(cod,ind);
					}
				}
			}
		});
	}

	$('#cod_cli').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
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
							$('#sclitipo').val('1');
							$('#direc').val('');
							$('#direc_val').text('');
						}else{
							$.each(data,
								function(i, val){
									sugiere.push(val);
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
			$('#direc').val(ui.item.direc);
			$('#direc_val').text(ui.item.direc);

			$('#vd').val(ui.item.vendedor);

			$('#direc').val(ui.item.direc);

			ihtml  = '<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD">';
			ihtml += '<tr><td>Grupo:<b>'+ui.item.grupo+  '</b></td></tr>';
			if(ui.item.observa !== null)
			ihtml += '<tr><td><b>'      +ui.item.observa+'</b></td></tr>';
			if(ui.item.contacto !== null)
			ihtml += '<tr><td><b>'      +ui.item.contacto+'</b></td></tr>';
			ihtml += '</table>';
			$('#informa').html(ihtml);

			$.ajax({
				url: "<?php echo site_url('ajax/ajaxsaldoscliven'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'clipro' : ui.item.cod_cli},
				success: function(data){
					if(data>0){
						$('#informa').append("Saldo: "+nformat(data,2));

					}
				},
			});

			setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
		}
	});

	$('input[name^="cana_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itpfac();
			return false;
		}
	});
	$("#fecha").change(function (){ chfecha(); });
	chfecha();
});

function chfecha(){
	var femi;
	var arrfech=$('#fecha');
	if(arrfech.length>0){
		femi = $('#fecha').val();
	}else{
		femi = $('#fecha_val').text();
	}
	$.ajax({
		url: "<?php echo site_url('ajax/getivas'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'femision': femi },
		success: function(data){
			var aptasa      = ptasa     ;
			var apadicional = padicional;
			var apreducida  = preducida ;

			ptasa      = data.tasa;
			padicional = data.redutasa;
			preducida  = data.sobretasa;

			if(ptasa != aptasa  || padicional != apadicional || preducida != apreducida){
				var arr=$('input[name^="itiva_"]');
				jQuery.each(arr, function(){
					nom=this.name
					pos=this.name.lastIndexOf('_');
					if(pos>0){
						var viva = Number(this.value);
						if(viva>0){
							if(viva==aptasa){
								this.value=ptasa;
							}else if(viva==apreducida){
								this.value=preducida;
							}else if(viva==apadicional){
								this.value=padicional;
							}
							ind = this.name.substring(pos+1);
							importe(ind);
						}
					}
				});
			}
		}
	});
}

function diasinv(ind){
	var pend = Number($('#_codesta').attr('data-pend'));
	var desp = Number($('#_codesta').attr('data-desp'));
	var cant = Number($('#cana_'+ind).val());
	var dias = Math.ceil(desp-(pend*cant));

	if(!isNaN(dias) && dias>0){
		$('#diasinv').text("Días de Inv.: "+dias);
	}else{
		$('#diasinv').text('');
	}
}

function codesta(mcodigo,ind){
	if(actcodigo != mcodigo){
		$.post( "<?php echo site_url('ventas/pfac/codesta'); ?>/", {mCOD: mcodigo<?php echo ($form->_status=='modify')? ',orden:"'.trim($form->numero->value).'"' : ''; ?>})
		.done( function(data){
			$("#informa").html(data);
			actcodigo = mcodigo;
			diasinv(ind);
		});
	}
}

function cal_dxapli(nind){
	ind=nind.toString();
	cana2  =parseFloat($("#cana_"+ind).val());
	preca2 =parseFloat($("#precat_"+ind).val());
	dxapli2=parseFloat($("#dxapli_"+ind).val());

	$.post("<?php echo site_url('ventas/pfac/cal_dxapli')?>",{ preca:preca2,dxapli:dxapli2 },function(data){
		if(data=='_||_'){
			alert("El descuento a aplicar debe contener solo numeros y '+'. ejemplo:2+2");
			$("#preca_"+ind).val(preca2);
			$("#dxapli_"+ind).val('');
			$("#dxapli_"+ind).focus();
		}else{
			data=parseFloat(data);
			imp=cana2*data;
			imp=Math.round(imp*100)/100;
			$("#preca_"+ind).val(data);
			$("#tota_"+ind).val(imp);
		}
	})
}

function importe(id){
	var ind     = id.toString();
	var cana    = Number($("#cana_"+ind).val());
	var preca   = Number($("#preca_"+ind).val());
	var tota = roundNumber(cana*preca,2);
	$("#tota_"+ind).val(tota);
	$("#tota_"+ind+'_val').text(nformat(tota,2));

	diasinv(id);
	totalizar();
}

function totalizar(){
	var iva    =0;
	var totalg =0;
	var itiva  =0;
	var itpeso =0;
	var totals =0;
	var tota   =0;
	var peso   =0;
	var cana   =0;
	var tcana  =0;
	var arr=$('input[name^="tota_"]');
	sclitipo=$("#sclitipo").val();

	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cana_"+ind).val());
			itiva   = Number($("#itiva_"+ind).val());
			itpeso  = Number($("#sinvpeso_"+ind).val());
			tota    = Number(this.value);

			peso    = peso+(itpeso*cana);
			iva     = iva+tota*(itiva/100);
			totals  = totals+tota;
			tcana   = tcana + cana;
			if(sclitipo=='5'){
				$("#dxapli_"+ind).show();
			}
			else{
				$("#dxapli_"+ind).hide();
				$("#dxapli_"+ind).val('');
			}

		}
	});
	$("#peso").val(roundNumber(peso,2));
	$("#peso_val").text(nformat(peso,2));
	$("#totalg").val(roundNumber(totals+iva,2));
	$("#totals").val(roundNumber(totals,2));
	$("#iva").val(roundNumber(iva,2));

	$("#totalg_val").text(nformat(totals+iva,2));
	$("#totals_val").text(nformat(totals,2));
	$("#ivat_val").text(nformat(iva,2));
	$("#tcana").text(nformat(tcana,0));
}

function add_itpfac(){
	var htm = <?php echo $campos; ?>;
	can = itpfac_cont.toString();
	con = (itpfac_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__INPL__").after(htm);
	$("#cana_"+can).numeric(".");
	autocod(can);
	$('#codigoa_'+can).focus();
	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itpfac();
			return false;
		}
	});

	$('#cana_'+can).focus(function (){
		var cod = $('#codigoa_'+can).val();
		if(cod != ""){
			codesta(cod,can);
		}
	});
	itpfac_cont=itpfac_cont+1;
}

function post_precioselec(ind,obj){
	if(obj.value=='o'){
		otro = prompt('Precio nuevo','');
		otro = Number(otro);
		if(otro>0){
			var opt=document.createElement("option");
			opt.text = nformat(otro,2);
			opt.value= otro;
			obj.add(opt,null);
			obj.selectedIndex=obj.length-1;
			$('#preca_'+ind).css('background-color','#FFDD00');
		}
	}
	importe(ind);
}

function post_modbus_scli(){
	var tipo  =Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;
	//var cambio=confirm('¿Deseas cambiar los precios por los que tenga asginado el cliente?');

	var arr=$('select[name^="preca_"]');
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
	totalizar();

	nombre = $('#nombre').val();
	direc  = $('#direc').val();
	rifci  = $('#rifci').val();
	$('#nombre_val').text(nombre);
	$('#rifci_val').text(rifci);
	$('#direc_val').text(direc);
}


function post_modbus_sinv(nind){
	ind=nind.toString();
	var tipo = Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;
	$("#preca_"+ind).empty();
	var arr=$('#preca_'+ind);

	cdropdown(nind);

	if(tipo!=5){
		jQuery.each(arr, function(){
			$('#'+this.id).prop('selectedIndex', tipo);
		});
	}else{
		sclimmargen=parseFloat($("#mmargen").val());
		sinvmmargen=parseFloat($("#mmargen_"+ind).val());
		sinvformcal=$("#formcal_"+ind).val();
		sinvpond=parseFloat($("#pond_"+ind).val());
		sinvultimo=parseFloat($("#ultimo_"+ind).val());
		sinvpm=parseFloat($("#pm_"+ind).val());
		if(sinvformcal=='U'){
			p=sinvultimo+(sinvultimo*sinvpm/100);
		}

		if(sinvformcal=='P'){
			p=sinvultimo+(sinvultimo*sinvpm/100);
		}

		if(sinvformcal=='M'){
			if(sinvultimo>sinvpond){
				p=sinvultimo+(sinvultimo*sinvpm/100);
			}else{
				p=sinvultimo+(sinvultimo*sinvpm/100);
			}
		}
		p=Math.round(p*100)/100;

		r=((p*(100-sclimmargen)*(100-sinvmmargen))/(100*100));
		valor=Math.round(r*100)/100;

		var pprecio  = document.createElement("input");
		pprecio.setAttribute("id"    , "preca_"+ind);
		pprecio.setAttribute("name"  , "preca_"+ind);
		pprecio.setAttribute("size"  , "10");
		pprecio.setAttribute("value" , valor);
		pprecio.setAttribute("readonly" , "true");
		pprecio.setAttribute("align"    , "right");
		pprecio.setAttribute("class"    , "inputnum");
		$("#preca_"+ind).replaceWith(pprecio);
	}
	$("#cana_"+ind).text();
	descrip=$("#desca_"+ind).val();
	$("#desca_"+ind+'_val').text(descrip);
	importe(nind);
	totalizar();
}

function cdropdown(nind){
	var ind=nind.toString();
	var preca=$("#preca_"+ind).val();
	var pprecio  = document.createElement("select");

	pprecio.setAttribute("id"    , "preca_"+ind);
	pprecio.setAttribute("name"  , "preca_"+ind);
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
		opt.text = nformat(preca,2);
		opt.value= preca;
		pprecio.add(opt,null);
		pprecio.selectedIndex=4;
	}

	opt=document.createElement("option");
	opt.text = 'Otro';
	opt.value= 'o';
	pprecio.add(opt,null);

	$("#preca_"+ind).replaceWith(pprecio);
	if(ban==0){
		$('#preca_'+ind).css('background-color','#FFDD00');
	}

}

function del_itpfac(id){
	id = id.toString();
	$('#tr_itpfac_'+id).remove();
	totalizar();
}

//Agrega el autocomplete
function autocod(id){
	$('#codigoa_'+id).click(function (){
		var cod = $('#codigoa_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});


	$('#codigoa_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv'); ?>",
				type: "POST",
				dataType: "json",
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
			$('#codigoa_'+id).attr("readonly", "readonly");

			$('#codigoa_'+id).val(ui.item.codigo);
			$('#desca_'+id).val(ui.item.descrip);
			$('#precio1_'+id).val(ui.item.base1);
			$('#precio2_'+id).val(ui.item.base2);
			$('#precio3_'+id).val(ui.item.base3);
			$('#precio4_'+id).val(ui.item.base4);
			$('#sinvtipo_'+id).val(ui.item.tipo);
			$('#sinvpeso_'+id).val(ui.item.peso);
			$('#itcosto_'+id).val(ui.item.pond);
			$('#itpvp_'+id).val(ui.item.base1);
			$('#cana_'+id).val('1');
			$('#cana_'+id).focus();
			$('#cana_'+id).select();

			if(ui.item.talicuota=='G'){
				$('#itiva_'+id).val(ptasa);
			}else if(ui.item.talicuota=='E'){
				$('#itiva_'+id).val('0');
			}else if(ui.item.talicuota=='R'){
				$('#itiva_'+id).val(preducida);
			}else if(ui.item.talicuota=='A'){
				('#itiva_'+id).val(padicional);
			}else{
				$('#itiva_'+id).val(ui.item.iva);
			}

			var arr  = $('#preca_'+id);
			var tipo = Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;
			cdropdown(id);
			post_modbus_sinv(id);
			//cdescrip(id);
			jQuery.each(arr, function() { this.selectedIndex=tipo; });
			importe(id);
			totalizar();
			codesta(ui.item.codigo,id);
			setTimeout(function() {  $("#codigoa_"+id).removeAttr("readonly"); }, 1500);
		},
		open: function(event, ui) {
			$(this).autocomplete("widget").css("width", "350px");
		}
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $( "<li>" )
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Existencia:</td><td>" + item.existen + "</td><td></td></tr></table></a>" )
		.appendTo( ul );
	};
}
</script>
<?php } ?>
<table align='center' width="100%">
	<tr>
		<td align=right><?php echo $container_tr?></td>
	</tr>
</table>
<table align='center' width="100%">
	<tr>
		<td colspan='2'>
		<fieldset style='border: 1px outset #9AC8DA;background: #FFFDE9;'>
			<table width='100%'>
				<tr>
					<td class="littletableheader" style='width:70px'><?php echo $form->cliente->label;  ?>*</td>
					<td class="littletablerow" colspan='3'><?php echo $form->cliente->output.' '.$form->rifci->output.' '.$form->sclitipo->output.$form->nombre->output.$form->direc->output; ?></td>
					<td class="littletableheader"><?php echo $form->fecha->label;   ?>*&nbsp;</td>
					<td class="littletablerow"   ><span id='fecha_val'><?php echo $form->fecha->output;  ?></span>&nbsp;</td>
				</tr><tr>
					<td class="littletableheader"><?php echo $form->vd->label       ?>&nbsp;</td>
					<td class="littletablerow"   ><?php echo $form->vd->output      ?>&nbsp;</td>
					<?php if($form->_status=='show'){ ?>
					<td class="littletableheader"><?php echo $form->status->label   ?>&nbsp;</td>
					<td class="littletablerow"   ><?php echo $form->status->output  ?>&nbsp;</td>
					<?php }else{ ?>
					<td class="littletablerow" colspan='2'></td>
					<?php } ?>
					<td class="littletableheader"><?php echo $form->peso->label     ?>&nbsp;</td>
					<td class="littletablerow"   ><?php echo $form->peso->output    ?>&nbsp;</td>
				</tr>
			</table>
		</fieldset>
		</td>
	</tr><tr>
		<td>
		<table width='100%' border='0'><tr><td style='width:622px;'>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px;width:620px;'>
			<table style='width:100%;'>
				<tr id='__INPL__' style='background:#7098D0;'>
					<td style='width:90px;text-align:center;' ><b>C&oacute;digo</b></td>
					<td ><b>Descripci&oacute;n</b></td>
					<td style='width:45px;text-align:center;'><b>Cant.</b></td>
					<td style='width:90px;text-align:center;'><b>Precio</b></td>
					<td style='width:80px;text-align:center;'><b>Importe</b></td>
					<?php if($form->_status!='show'  && !($faplica < $fenvia)) {?>
						<td style='width:25px;' bgcolor='#7098D0' align='center'><a href='#' onclick="add_itpfac()" title='Agregar otro producto'><?php echo img(array('src' =>"images/agrega4.png", 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
					<?php } ?>
				</tr>

				<?php for($i=0;$i<$form->max_rel_count['itpfac'];$i++) {
					$it_codigoa  = "codigoa_${i}";
					$it_desca    = "desca_${i}";
					$it_cana     = "cana_${i}";
					$it_preca    = "preca_${i}";
					$it_tota     = "tota_${i}";
					$it_iva      = "itiva_${i}";
					$it_peso     = "sinvpeso_${i}";
					$it_tipo     = "sinvtipo_${i}";
					$it_costo    = "itcosto_${i}";
					$it_pvp      = "itpvp_${i}";
					$it_mmargen  = "itmmargen_${i}";
					//$it_dxapli   = "dxapli_${i}";
					$it_pond     = "itpond_${i}";
					$it_ultimo   = "itultimo_${i}";
					$it_formcal  = "itformcal_${i}";
					$it_pm       = "itpm_${i}";
					$it_precat   = "precat_${i}";

					$pprecios='';
					for($o=1;$o<5;$o++){
						$it_obj   = "precio${o}_${i}";
						$pprecios.= $form->$it_obj->output;
					}
					$pprecios .= $form->$it_iva->output;
					$pprecios .= $form->$it_peso->output;
					$pprecios .= $form->$it_tipo->output;
					$pprecios .= $form->$it_costo->output;
					$pprecios .= $form->$it_pvp->output;
					$pprecios .= $form->$it_mmargen->output;
					$pprecios .= $form->$it_pond->output;
					$pprecios .= $form->$it_ultimo->output;
					$pprecios .= $form->$it_formcal->output;
					$pprecios .= $form->$it_pm->output;
					$pprecios .= $form->$it_precat->output;
				?>

				<tr id='tr_itpfac_<?php echo $i; ?>'>
					<td class="littletablerow" align="left" ><?php echo $form->$it_codigoa->output;       ?></td>
					<td class="littletablerow" align="left" ><?php echo $form->$it_desca->output;         ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_cana->output;          ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_preca->output;         ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_tota->output.$pprecios;?></td>

					<?php if($form->_status!='show' && !($faplica < $fenvia)) {?>
					<td class="littletablerow" align="center">
						<a href='#' onclick='del_itpfac(<?php echo $i ?>);return false;'><?php echo img('images/delete.png') ?></a>
					</td>
					<?php } ?>
				</tr>
				<?php } ?>
			</table>
		</div>
		</td><td>
			<?php if($form->_status!='show'){ ?>
			<div id='informa' style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px;width:100;'></div>
			<?php } ?>
		</td></tr></table>

		<?php echo $container_bl ?>
		</td>
	</tr>
	<tr>
		<td>
		<table width='100%'>
			<tr>
				<td style='width:622px;'>
					<fieldset style='border: 1px outset #9AC8DA;background: #FFFDE9;'>
					<table width='100%'>
						<tr>
							<td style='text-align:right'><?php echo $form->totals->label; ?></td>
							<td style='text-align:right'><b id='totals_val'><?php echo nformat($form->totals->value); ?></b><?php echo $form->totals->output; ?></td>
							<td style='text-align:right'><?php echo $form->ivat->label;   ?></td>
							<td style='text-align:right'><b id='ivat_val'><?php echo nformat($form->ivat->value); ?></b><?php echo $form->ivat->output; ?></td>
							<td style='text-align:right'><?php echo $form->totalg->label; ?></td>
							<td style='text-align:right'><b style='font-size:18px;font-weight: bold' id='totalg_val'><?php echo nformat($form->totalg->value); ?></b><?php echo $form->totalg->output; ?></td>
						</tr></tr>
							<td colspan='6'><?php echo $form->observa->output; ?></td>
						<tr>
					</tr><tr>
						<td colspan='6'><b><?php echo $_estado; ?></b> <?php echo $_email; ?></td>
					</tr>
					</table>
					</fieldset>
				</td>
				<td valign='top'>
					<fieldset style='border: 1px outset #9AC8DA;background: #FFFDE9;height:100%'>
					<table width='100%'><tr>
						<td class="littletableheader" style='text-align:left'><?php echo $form->producir->label;  ?></td>
						<td class="littletablerow"    style='text-align:center'><?php echo $form->producir->output; ?></td>
					</tr><tr>
						<td class="littletableheader"><?php echo $form->bultos->label;  ?>*&nbsp;</td>
						<td class="littletablerow"   ><?php echo $form->bultos->output; ?>&nbsp;</td>
					</tr><tr>
						<td class="littletableheader">Unidades</td>
						<td class="littletablerow"   ><div id='tcana' name='tcana'></div></td>
						
					</table>
					</fieldset>
				</td>
			</tr>
		</table>
		<?php echo $form->mmargen->output;  ?>
		<?php echo $form_end; ?>
		</td>
	</tr>
</table>
<?php endif; ?>
