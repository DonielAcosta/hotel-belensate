<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
if($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'){
	echo $form->output;
}else{

$campos=$form->template_details('itnotdev');
$html = '<tr id="tr_itnotdev_<#i#>">';
$html.= '<td class="littletablerow">'.$campos['codigo']['field'].'</td>';
$html.= '<td class="littletablerow">'.$campos['descrip']['field'].'</td>';
$html.= '<td class="littletablerow" align=\'right\'>'.$campos['cana']['field'].'</td>';
$html.= '<td class="littletablerow" align=\'right\'>'.$campos['preca']['field'].'</td>';
$html.= '<td class="littletablerow" align=\'right\'>'.$campos['tota']['field'].$campos['sinviva']['field'].'</td>';
$html.= '<td class="littletablerow" align=\'center\'><a href=# onclick=\'del_itnotdev(<#i#>);return false;\'>'.img('images/delete.png').'</a></td></tr>';

$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){ ?>
<script language="javascript" type="text/javascript">
itnotdev_cont=<?php echo $form->max_rel_count['itnotdev'] ?>;
$(function(){
	$("#monto_val").css('font-weight','bold');
	$("#monto_val").css('font-size','1.2em');
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itnotdev']; ?>;i++){
		autocod(i.toString());
		importe(i.toString());
	}

	$('input[name^="cana_"]').keypress(function(e){
		if(e.keyCode == 13) {
			add_itnotdev();
			return false;
		}
	});

	$('input[name^="preca_"]').keypress(function(e){
		if(e.keyCode == 13) {
			add_itnotdev();
			return false;
		}
	});

	$('#cliente').autocomplete({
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

							//$('#rifci').val('');
							//$('#rifci_val').text('');
							//$('#direc').val('');
							//$('#direc_val').text('');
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
			$('#cliente').attr("readonly", "readonly");

			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text(ui.item.nombre);
			//$('#rifci').val(ui.item.rifci);
			//$('#rifci_val').text(ui.item.rifci);

			$('#cliente').val(ui.item.cod_cli);

			setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
		}
	});

	$('#factura').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasfacdev'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term, "scli":$('#cliente').val()},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#factura').val('');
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
		select: function(event, ui){
			$('#factura').attr("readonly", "readonly");
			$('#factura').val(ui.item.value);

			$('#sfactotals').val(ui.item.totals);
			$('#sfactotals_val').text(nformat(ui.item.totals,2));

			$('#sfactotalg').val(ui.item.totals);
			$('#sfactotalg_val').text(nformat(ui.item.totalg,2));

			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text(ui.item.nombre);

			$('#cliente').val(ui.item.cod_cli);

			setTimeout(function(){ $("#factura").removeAttr("readonly"); }, 1500);
		}
	});

});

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
				url: "<?php echo site_url($this->url.'buscasinvart'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {"q":req.term,"scli":$('#cliente').val()},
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
		select: function(event, ui){
			$('#codigo_'+id).attr('readonly','readonly');
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			$('#descrip_'+id+'_val').text(ui.item.descrip);
			$('#sinviva_'+id).val(ui.item.iva);

			if(ui.item.base.length>0){
				var drd = $("<select></select>").attr("id", 'preca_'+id).attr('name', name).attr('class','select').css('width','100px').change(function (){ chpreca(id); });
				var ii=0;
				$.each(ui.item.base, function (i, preca){
					ii=ii+1;
					drd.append("<option value='"+preca+"'>"+nformat(preca,2)+"</option>");
				});
				if(ii>0){
					drd.append("<option value='o'>Otro</option>");
					$("#preca_"+id).replaceWith(drd);
				}
			}

			post_modbus(id);
			setTimeout(function(){ $('#codigo_'+id).removeAttr('readonly'); }, 1500);
		}
	});
}

function chpreca(id){
	var val = $('#preca_'+id).val();
	if(val=='o'){
		var renum = /^[0-9]+\.?[0-9*]*$/;
		var otro  = prompt('Base nueva (Sin IVA)','');
		if(renum.test(otro)){
			otro = Number(otro);
			if(otro>0){
				$('#preca_'+id).append("<option value='"+otro+"'>"+nformat(otro)+"</option>");
			}
			$('#preca_'+id).val(otro);
		}else{
			$('#preca_'+id).val($("#preca_"+id+" option:first").val());
		}
	}
	importe(id);
}

function add_itnotdev(){
	var htm = <?php echo $campos; ?>;
	can = itnotdev_cont.toString();
	con = (itnotdev_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#cana_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13){
		    add_itnotdev();
			return false;
		}
	});

	$("#preca_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itnotdev();
			return false;
		}
	});
	itnotdev_cont=itnotdev_cont+1;
}

function del_itnotdev(id){
	id = id.toString();
	$('#tr_itnotdev_'+id).remove();
}

function importe(id){
	var ind     = id.toString();
	var cana    = Number($("#cana_"+ind).val());
	var preca   = Number($("#preca_"+ind).val());
	var tota = roundNumber(cana*preca,2);
	$("#tota_"+ind).val(tota);
	$("#tota_"+ind+'_val').text(nformat(tota,2));

	totalizar();
}

function totalizar(){
	var iva    =0;
	var totalg =0;
	var itiva  =0;
	var totals =0;
	var tota   =0;
	var cana   =0;
	var arr=$('input[name^="tota_"]');

	jQuery.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cana_"+ind).val());
			itiva   = Number($("#sinviva_"+ind).val());
			tota    = Number(this.value);

			iva     = iva+tota*(itiva/100);
			totals  = totals+tota;

		}
	});

	$("#monto").val(roundNumber(totals,2));
	$("#monto_val").text(nformat(totals,2));
	//$("#totalg").val(roundNumber(totals+iva,2));
	//$("#totals").val(roundNumber(totals,2));
	//$("#iva").val(roundNumber(iva,2));
	$("#totalg_val").text(nformat(totals+iva,2));
	//$("#totals_val").text(nformat(totals,2));
	//$("#ivat_val").text(nformat(iva,2));
}

</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->cliente->label;  ?></td>
			<td colspan='3' class="littletablerow"  ><?php echo $form->cliente->output; ?><?php echo $form->nombre->output; ?></td>
		</tr><tr>
			<td class="littletablerowth"><?php echo $form->ubica->label;    ?></td>
			<td class="littletablerow"  ><?php echo $form->ubica->output;   ?></td>
			<td class="littletablerowth"><?php echo $form->factura->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->factura->output; ?></td>
		</tr><tr>
			<td class="littletablerowth"><?php echo $form->sfactotals->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->sfactotals->output; ?></td>
			<td class="littletablerowth"><?php echo $form->sfactotalg->label;  ?></td>
			<td class="littletablerow" style='font-size:1.2em;font-weight: bold;' ><?php echo $form->sfactotalg->output; ?></td>
		</tr>
	</table>
</fieldset>
<table width='100%'>
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
		<table width='100%'>
			<tr id='__PTPL__'>
				<th bgcolor='#7098D0'>C&oacute;digo</th>
				<th bgcolor='#7098D0'>Descripci&oacute;n</th>
				<th bgcolor='#7098D0'>Cant.</th>
				<th bgcolor='#7098D0'>Base (Sin IVA)</th>
				<th bgcolor='#7098D0'>Importe</th>
				<?php if($form->_status!='show') {?>
					<th style='width:18px;' bgcolor='#7098D0' align='center'><a href='#' onclick="add_itnotdev()" title='Agregar otro producto'><?php echo img(array('src'=>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></th>
				<?php } ?>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['itnotdev'];$i++) {
				$obj3 = "codigo_$i";
				$obj4 = "descrip_$i";
				$obj5 = "cana_$i";
				$obj6 = "preca_$i";
				$obj7 = "tota_$i";
				$obj8 = "lote_$i";
				$obj9 = "sinviva_$i";
			?>
			<tr id='tr_itnotdev_<?php echo $i; ?>'>
				<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
				<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
				<td class="littletablerow" align='right'><?php echo $form->$obj5->output ?></td>
				<td class="littletablerow" align='right'><?php echo $form->$obj6->output ?></td>
				<td class="littletablerow" align='right'><?php echo $form->$obj7->output.$form->$obj9->output  ?></td>
				<?php if($form->_status!='show') {?>
					<td class="littletablerow" align='center'><a href="#" onclick='del_itnotdev(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
				<?php } ?>
			</tr>
			<?php } ?>
		</table>
		</div>
		</td>
	</tr>
</table>
<table width='100%'>
	<tr>
		<td rowspan="2" class="littletablerowth"><?php echo $form->observa->label;  ?></td>
		<td rowspan="2" class="littletablerow"  ><?php echo $form->observa->output; ?></td>
		<td class="littletablerow" align='right'><?php echo $form->monto->output; ?></td>
	</tr><tr>
		<td class="littletablerow" align='right'><b id='totalg_val' style='font-weight:bold;font-size:1.5em'></b></td>
	</tr>
</table>
<?php echo $form_end;
}
?>
