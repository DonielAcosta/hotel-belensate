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
	$html='<tr id="tr_itstra_<#i#>">';
	$campos=$form->template_details('itprdop');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
/* Elimina item en el detalle de la orden
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itprdop(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}*/

$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itstra_cont=<?php echo $form->max_rel_count['itprdop'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$("input[name^='vence_']").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itprdop']; ?>;i++){
		autocod(i.toString());
	}
	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itprdop();
			return false;
		}
	});
});
function post_modbus(id){
	//var id      = i.toString();
	var descrip = $('#descrip_'+id).val();
	$('#descrip_'+id+'_val').text(descrip);
	$('#cantidad_'+id).focus();
}
//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart'); ?>",
				type: 'POST',
				dataType: 'json',
				data: "q="+req.term,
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

function add_itprdop(){
	var htm = <?php echo $campos; ?>;
	can = itprdop_cont.toString();
	con = (itprdop_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__UTPL__").before(htm);
	$("#cantidad_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itprdop();
			return false;
		}
	});
	itstra_cont=itprdop_cont+1;
}
function del_itprdop(id){
	id = id.toString();
	$('#tr_itprdop_'+id).remove();
}
</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<table width='100%'>

		<tr>
			<td class="littletablerowth" style='width:35pt;'><?php echo $form->numero->label;  ?></td>
			<td class="littletablerow" style='width:80pt;'><?php echo $form->numero->output; ?></td>
			<td class="littletablerowth" style='width:50pt;'><?php echo $form->almacen->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->almacen->output; ?></td>
		</tr>
	
		<tr>
			<td class="littletablerowth" ><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow" ><?php echo $form->fecha->output; ?></td>
			<td class="littletablerowth" ><?php echo $form->status->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->status->output; ?></td>
		</tr>


		<tr hidden>
			<td class="littletablerowth"><?php echo $form->fechap->label;  ?></td>
			<td class="littletablerow"><?php echo $form->fechap->output; ?></td>
		</tr>
		<tr><td>&nbsp;</td></tr>
		</table>
		</fieldset>
		<tr>
			<td>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
			<table width='100%'>
				<tr>
				<th bgcolor='#7098D0' style='color:white;width:20px;'><strong>C&oacute;digo</strong></th>
					<th bgcolor='#7098D0' style='color:white;width:90px;'><strong>Descripci&oacute;n</strong>&nbsp;</th>
					<th bgcolor='#7098D0' style='color:white;width:70px;'><strong>Ordenado</strong></th>
					<th bgcolor='#7098D0' style='color:white;width:70px;'><strong>Producido</strong></th>
					<th bgcolor='#7098D0' style='color:white;width:70px;'><strong>Lote</strong></th>
					<th bgcolor='#7098D0' style='color:white;width:70px;'><strong>Vence</strong></th>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['itprdop'];$i++) {
					//$obj1 = "numero_$i";
					$obj2 = "codigo_$i";
					$obj3 = "descrip_$i";
					$obj4 = "ordenado_$i";
					$obj5 = "producido_$i";
					//$obj6 = "id_$i";
					$obj7 = "lote_$i";
					$obj8 = "vence_$i";

				?>

				<tr id='tr_itprdop_<?php echo $i; ?>'>
					
					<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
				
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj8->output ?></td>
					
					<?php /*if($form->_status!='show') {?>
						<td class="littletablerow"><a href="#" onclick='del_itprdop(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
					<?php } */?>
				</tr>
				<?php } ?>
			</table>
			</div>
			</td>
		</tr>

		<table>
		<tr>
			<td class="littletablerowth"><?php echo $form->comenta->label;  ?></td>
		</tr>
		<tr>
			<td class="littletablerow"  ><?php echo $form->comenta->output; ?></td>
		</tr>
		</table>

<?php echo $form_end; ?>