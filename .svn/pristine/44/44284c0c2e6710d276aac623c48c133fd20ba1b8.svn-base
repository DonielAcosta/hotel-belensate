<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'){
	echo $form->output;
} else {
	$html='<tr id="tr_itreclp_<#i#>">';
	$campos=$form->template_details('itreclp');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itreclp(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itreclp_cont=<?php echo $form->max_rel_count['itreclp'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	$("#proveed").focus();

	for(var i=0;i < <?php echo $form->max_rel_count['itreclp']; ?>;i++){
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
							$('#proveed').val('');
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
			$('#proveed').attr("readonly", "readonly");
			$('#nombre').val(ui.item.nombre);
			$('#proveed').val(ui.item.proveed);
			setTimeout(function() {  $('#proveed').removeAttr("readonly"); }, 1500);
		}
	});

	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
			add_itreclp();
			return false;
		}
	});
});

//Agrega el autocomplete
function autocod(id){
	$('#factura_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('compras/reclp/buscafac'); ?>",
				type: 'POST',
				dataType: 'json',
				dataType: "json",
				data: "q="+encodeURIComponent(req.term)+"&sprv="+encodeURIComponent($("#proveed").val()),
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#codigo_'+id).val('');
							$('#codigo_val_'+id).text('');

							$('#descrip_'+id).val('');
							$('#descrip_val_'+id).text('');

							$('#cantidad_'+id).val('');
							$('#cantidad_val_'+id).text('');

							$('#costo_'+id).val('');

							$('#importe_'+id+'_val').text('');
							$('#importe_'+id).val('');

							totalizar();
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
			$('#factura_'+id).attr('readonly','readonly');
			$('#factura_'+id).val(ui.item.factura);
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			$('#descrip_val_'+id).text(ui.item.descrip);
			$('#costo_'+id).val(ui.item.costo);
			$('#cantidad_'+id).val(1);
			$('#importe_'+id).val(ui.item.costo);
			setTimeout(function(){ $('#factura_'+id).removeAttr('readonly'); }, 1500);
		}
	});
}

function totalizar(){
	var iva    =0;
	var gtotal =0;
	var itiva  =0;
	var itpeso =0;
	var stotal =0;
	var tota   =0;
	var cana   =0;
	var arr=$('input[name^="tota_"]');
	$.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind   = this.name.substring(pos+1);
			cana  = Number($("#cantidad_"+ind).val());
			tota  = Number(this.value);

			//iva     = iva+importe*(itiva/100);
			stotal  = stotal+tota;
		}
	});
	$("#stotal").val(roundNumber(stotal,2));
	$("#stotal_val").text(nformat(stotal,2));

}


function add_itreclp(){
	var htm = <?php echo $campos; ?>;
	can = itreclp_cont.toString();
	con = (itreclp_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__UTPL__").before(htm);
	$("#codigo_"+can).focus();
	$("#cantidad_"+can).numeric(".");
	autocod(can);
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itreclp();
			return false;
		}
	});
	itreclp_cont=itreclp_cont+1;
}

function importe(id){
	var ind     = id.toString();
	var cana    = Number($("#cantidad_"+ind).val());
	var costo   = Number($("#costo_"+ind).val());
	var importe = roundNumber(cana*costo,2);
	$("#importe_"+ind).val(importe);
	totalizar();
}


function del_itreclp(id){
	id = id.toString();
	$('#tr_itreclp_'+id).remove();
}
</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFFFF;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->proveed->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->proveed->output; ?></td>
			<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
			<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
			<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
			
			
		</tr>
	</table>
	</fieldset>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFFFF;'>
	<table width='100%'>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:200px'>
			<table width='100%'>
				<tr>
					<td bgcolor='#7098D0' style='color:white;' width= "70"><strong>Factura</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width="100"><strong>Codigo</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width="250"><strong>Descripcion</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width= "30"><strong>Cant</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width= "60"><strong>Costo</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width= "60"><strong>Importe</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width= "60"><strong>Motivo</strong></td>
				<?php if($form->_status!='show') {?>
					<th bgcolor='#7098D0'><a href="#" onClick="add_itreclp();"><?php echo image('add1-.png'); ?></a></th>
				<?php } ?>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['itreclp'];$i++) {
					$obj1  = "factura_$i";
					$obj2  = "codigo_$i";
					$obj3  = "descrip_$i";
					$obj4  = "cantidad_$i";
					$obj5  = "costo_$i";
					$obj6  = "importe_$i";
					$obj7  = "motivo_$i";
				?>

				<tr id='tr_itreclp_<?php echo $i; ?>'>
					<td class="littletablerow"><?php echo $form->$obj1->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj6->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow"><a href="#" onclick='del_itreclp(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
					<?php } ?>
				</tr>
				<?php } ?>
				<tr id='__UTPL__'>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<?php if($form->_status!='show') {?>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<?php } ?>
				</tr>
			</table>
			</div>
			</td>
		</tr>
	</table>
	</fieldset>

	<fieldset style='border: 1px outset #FEB404;background: #FFFFFF;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
			<td class="littletablerowth"><?php echo $form->prvobser->label;  ?></td>
		</tr>
		<tr>
			<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
			<td class="littletablerow"  ><?php echo $form->prvobser->output; ?></td>
		</tr>
	</table>
	</fieldset>

<?php echo $form_end; ?>

