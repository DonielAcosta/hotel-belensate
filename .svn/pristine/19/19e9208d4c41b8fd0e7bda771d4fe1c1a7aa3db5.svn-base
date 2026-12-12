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
	$html='<tr id="tr_ithpaq_<#i#>">';
	$campos=$form->template_details('ithpaq');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_ithpaq(<#i#>);return false;\'>'.img('images/delete.png').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
ithpaq_cont=<?php echo $form->max_rel_count['ithpaq'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$("#vence").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['ithpaq']; ?>;i++){
		autocod(i.toString());
	}
	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_ithpaq();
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

function add_ithpaq(){
	var htm = <?php echo $campos; ?>;
	can = ithpaq_cont.toString();
	con = (ithpaq_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#cantidad_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_ithpaq();
			return false;
		}
	});
	ithpaq_cont=ithpaq_cont+1;
}
function del_ithpaq(id){
	id = id.toString();
	$('#tr_ithpaq_'+id).remove();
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
		<td class="littletablerowth" align='right' width='200'><?php echo $form->vence->label;  ?> </td>
		<td class="littletablerow"  ><?php echo $form->vence->output; ?></td>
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
				<td>C&oacute;digo</td>
				<td>Descripci&oacute;n</td>
				<td>Cantidad</td>
				<td>Porcent</td>
				<td><a href='#' id='addlink' onclick='add_ithpaq()' title='Agregar otro articulo' style='text-align:center'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['ithpaq'];$i++) {
				$obj1 = "codigo_$i";
				$obj2 = "descrip_$i";
				$obj3 = "cantidad_$i";
				$obj4 = "porcent_$i";
			?>
			<tr id='tr_ithpaq_<?php echo $i; ?>'>
				<td class="littletablerow"><?php echo $form->$obj1->output ?></td>
				<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$obj3->output ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$obj4->output ?></td>
				<?php if($form->_status!='show') {?>
					<td class="littletablerow" style='width:20px;text-align:center'><a href="#" onclick='del_ithpaq(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
				<?php } ?>
			</tr>
			<?php } ?>
			<tr id='__UTPL__'>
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
<?php echo $form_end; ?>
