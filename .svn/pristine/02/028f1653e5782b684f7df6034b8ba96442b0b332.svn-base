<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'){
	$html ='<tr>';
	echo $form->output;
} else {
	$html='<tr id="tr_itrecla_<#i#>">';
	$campos=$form->template_details('itrecla');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itrecla(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itrecla_cont=<?php echo $form->max_rel_count['itrecla'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	$("#cod_cli").focus();
	
	for(var i=0;i < <?php echo $form->max_rel_count['itrecla']; ?>;i++){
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
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#nombre').val('');
							$('#cod_cli').val('');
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
			$('#cod_cli').attr("readonly", "readonly");
			$('#nombre').val(ui.item.nombre);
			$('#cod_cli').val(ui.item.cod_cli);
			setTimeout(function() {  $('#cod_cli').removeAttr("readonly"); }, 1500);
		}
	});

	$('input[name^="cana_"]').keypress(function(e) {
		if(e.keyCode == 13) {
			add_itrecla();
			return false;
		}
	});
});
/*
function post_modbus(id){
	//var id      = i.toString();
	var descrip = $('#desca_'+id).val();
	$('#desca_'+id+'_val').text(descrip);
	$('#cana_'+id).focus();
}
*/
//Agrega el autocomplete
function autocod(id){
	$('#factura_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ventas/recla/buscafac'); ?>",
				type: 'POST',
				dataType: 'json',
				data: "q="+encodeURIComponent(req.term)+"&scli="+encodeURIComponent($("#cod_cli").val()),
				success:
					function(data){
						var sugiere = [];
						if (data == null && data === undefined) {
							$('#codigo_'+id).val('');
							$('#codigo_val_'+id).text('');

							$('#desca_'+id).val('');
							$('#desca_val_'+id).text('');
							$('#desca_'+id+'_val').text('');

							$('#cana_'+id).val('');
							$('#cana_val_'+id).text('');

							$('#preca_'+id).val('');

							$('#tota_'+id+'_val').text('');
							$('#tota_'+id).val('');

							totalizar();
						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
						}
						add(sugiere);
					}
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#factura_'+id).attr('readonly','readonly');
			$('#factura_'+id).val(ui.item.factura);
			$('#codigo_'+id).val(ui.item.codigo);
			$('#desc_'+id).val(ui.item.desca);
			$('#desca_'+id+'_val').text(ui.item.desca);
			$('#preca_'+id).val(ui.item.preca);
			$('#cana_'+id).val(1);
			$('#tota_'+id).val(ui.item.preca);
			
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
			cana  = Number($("#cana_"+ind).val());
			tota  = Number(this.value);

			//iva     = iva+importe*(itiva/100);
			stotal  = stotal+tota;
		}
	});
	$("#stotal").val(roundNumber(stotal,2));
	$("#stotal_val").text(nformat(stotal,2));

}


function add_itrecla(){
	var htm = <?php echo $campos; ?>;
	can = itrecla_cont.toString();
	con = (itrecla_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__UTPL__").before(htm);
	$("#codigo_"+can).focus();
	$("#cana_"+can).numeric(".");
	autocod(can);
	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itrecla();
			return false;
		}
	});
	itrecla_cont=itrecla_cont+1;
}

function importe(id){
	var ind     = id.toString();
	var cana    = Number($("#cana_"+ind).val());
	var preca   = Number($("#preca_"+ind).val());
	var importe = roundNumber(cana*preca,2);
	$("#tota_"+ind).val(importe);
	totalizar();
}


function del_itrecla(id){
	id = id.toString();
	$('#tr_itrecla_'+id).remove();
}
</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFFFF;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->cod_cli->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->cod_cli->output; ?></td>
			<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
			<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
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
					<td bgcolor='#7098D0' style='color:white;' width= "60"><strong>Precio</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width= "60"><strong>Importe</strong></td>
					<td bgcolor='#7098D0' style='color:white;' width= "60"><strong>Motivo</strong></td>
				<?php if($form->_status!='show') {?>
					<th bgcolor='#7098D0'><a href="#" onClick="add_itrecla();"><?php echo image('add1-.png'); ?></a></th>
				<?php } ?>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['itrecla'];$i++) {
					$obj1  = "factura_$i";
					$obj2  = "codigo_$i";
					$obj3  = "desca_$i";
					$obj4  = "cana_$i";
					$obj5  = "preca_$i";
					$obj6  = "tota_$i";
					$obj7  = "motivo_$i";
				?>

				<tr id='tr_itrecla_<?php echo $i; ?>'>
					<td class="littletablerow"><?php echo $form->$obj1->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj6->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow"><a href="#" onclick='del_itrecla(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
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
			<td class="littletablerowth"><?php echo $form->cliobser->label;  ?></td>
		</tr>
		<tr>
			<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
			<td class="littletablerow"  ><?php echo $form->cliobser->output; ?></td>
		</tr>
	</table>
	</fieldset>

<?php echo $form_end; ?>
