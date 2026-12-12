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
	$html='<tr id="tr_itlistaprv_<#i#>">';
	$campos=$form->template_details('itlistaprv');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itlistaprv(<#i#>);return true;\'>'.img('images/delete.png').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itlistaprv_cont=<?php echo $form->max_rel_count['itlistaprv'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itlistaprv']; ?>;i++){
		autocod(i.toString());
	}
	$('input[name^="proveed"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itlistaprv();
			return false;
		}
	});
});
function post_modbus(id){
	//var id      = i.toString();
	var nombre = $('#nombre_'+id).val();
	$('#nombre_'+id+'_val').text(nombre);
	
}
//Agrega el autocomplete
function autocod(id){
	$('#proveed_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasprv'); ?>",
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
			$('#proveed_'+id).attr('readonly','readonly');
			$('#proveed_'+id).val(ui.item.proveed);
			$('#nombre_'+id).val(ui.item.nombre);
			post_modbus(id);
			setTimeout(function(){ $('#proveed_'+id).removeAttr('readonly'); }, 1500);
		}
	});
}

function add_itlistaprv(){
	var htm = <?php echo $campos; ?>;
	can = itlistaprv_cont.toString();
	con = (itlistaprv_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#proveed_"+can).focus();
	autocod(can);
	$("#proveed_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itlistaprv();
			return false;
		}
	});
	itlistaprv_cont=itlistaprv_cont+1;
}
function del_itlistaprv(id){
	id = id.toString();
	$('#tr_itlistaprv_'+id).remove();
}
</script>
<?php } ?>
<?php echo $form->numero->label;  ?>
<?php echo $form->numero->output; ?>


<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->titulo->label;  ?></td>
		<td colspan='3' class="littletablerow"  ><?php echo $form->titulo->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->usuario->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->usuario->output; ?></td>
	</tr>
</table>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
	</tr><tr>
		<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
	</tr>
</table>

<table width='100%'>
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
		<table width='100%'>
			<tr bgcolor='#7098D0' id='__PTPL__'>
				<td>Proveedor</td>
				<td>Nombre</td>
				<td>Alias</td>
				<td><a href='#' id='addlink' onclick='add_itlistaprv()' title='Agregar otro articulo' style='text-align:center'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['itlistaprv'];$i++) {
				$obj1 = "proveed_$i";
				$obj2 = "nombre_$i";
				$obj3 = "alias_$i";

			?>
			<tr id='tr_itlistaprv_<?php echo $i; ?>'>
				<td class="littletablerow" align="left"><?php echo $form->$obj1->output ?></td>
				<td class="littletablerow" align="left"><?php echo $form->$obj2->output ?></td>
				<td class="littletablerow" align="left"><?php echo $form->$obj3->output ?></td>

				<?php if($form->_status!='show') {?>
					<td class="littletablerow" style='width:20px;text-align:center'><a href="#" onclick='del_itlistaprv(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
				<?php } ?>
			</tr>
			<?php } ?>
			<tr id='__UTPL__'>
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
<?php echo $form_end; ?>
