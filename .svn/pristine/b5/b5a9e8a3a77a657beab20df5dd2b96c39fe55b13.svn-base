<?php
//$container_bl=join('&nbsp;', $form->_button_container['BL']);
//$container_br=join('&nbsp;', $form->_button_container['BR']);
//$container_tr=join('&nbsp;', $form->_button_container['TR']);
//echo $form->_status.'   ';

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:
	$html   = '<tr id="tr_itstra_<#i#>">';
	$campos = $form->template_details('itstra');
	foreach($campos as $nom=>$nan){
		$pivot = $nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html .= '<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
	if($form->_status!='show') {
		$html .= '<td class="littletablerow" align="center"><a href=# onclick=\'del_itstra(<#i#>);return false;\'>'.img('images/delete.png').'</a></td>';
	}
	$html.='</tr>';

$campos=$form->js_escape($html);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

//echo $form_scripts;
echo $form_begin;
if($form->_status!='show'){
?>
<script language="javascript" type="text/javascript">
itstra_cont=<?php echo $form->max_rel_count['itstra'] ?>;

$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itstra']; ?>;i++){
		autocod(i.toString());
	}
	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itstra();
			return false;
		}
	});
});

function post_modbus(id){
	var descrip = $('#descrip_'+id).val();
	$('#descrip_'+id+'_val').text(descrip);
	$('#cantidad_'+id).focus();
}

//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart/S/N'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {"q":req.term,"alma":$('#envia').val()},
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
		open: function(){
			$('.ui-autocomplete').css('width', '550px');
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo_'+id).attr('readonly','readonly');

			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			$('#lote_'+id).val(ui.item.lote);
			post_modbus(id);
			buscarep(id,ui.item.codigo);
			setTimeout(function(){ $('#codigo_'+id).removeAttr('readonly'); }, 1500);
		}
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $( "<li>" )
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr>"+
			"<td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr>"+
			"<td>C&oacute;digo:</td><td>" + item.codigo + "</td>"+
			((item.alterno != '')? "<td>Alt:</td><td>" + item.alterno+"</td>" : "<td colspan='2'></td>")+
			"<td>Precio: </td><td><b>" + snformat(item.base1,2) + "</b></td>"+
			"<td>Exist.:</td><td>"+snformat(item.existen,2)+"</td>"+
			((item.flote != '')? "<td>Vence</td><td>"+item.flote+"</td>" : "<td colspan='2'></td>")+
			"</tr></table></a>").appendTo(ul);
	};
}

function buscarep(id,codigo){
	codigo=codigo.trim();
	var arr=$('input[name^="codigo_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			if(this.value!=''){
				ind     = this.name.substring(pos+1);
				if(ind!=id){
					itcodigo= this.value.trim();
					if(itcodigo==codigo){
						alert('El codigo introducido ya esta repetido ('+codigo+')');
						$('#codigo_'+ind).focus();
						$('#codigo_'+ind).select();
						$('#tr_itstra_'+id).css("background-color", "#FFFF28");
					}
				}
			}
		}
	});
}

function add_itstra(){
	var htm = <?php echo $campos; ?>;
	can = itstra_cont.toString();
	con = (itstra_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#cantidad_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itstra();
			return false;
		}
	});
	itstra_cont=itstra_cont+1;
}

function del_itstra(id){
	id = id.toString();
	$('#tr_itstra_'+id).remove();

	var arr = $('input[id^="codigo_"]');
	if(arr.length<=0){
		add_itstra();
	}
}
</script>
<?php } ?>

<table align='center' width='100%'>
	<tr>
		<td>
		<table style='align:center;border-collapse:collapse;padding:0px;width:100%;' >
			<tr>
				<td style='width:30pt;'  class="littletableheader"><?php echo $form->recibe->label  ?>*&nbsp;</td>
				<td style='width:190pt;' class="littletablerow">   <?php echo $form->recibe->output ?>&nbsp;</td>
				<td class="littletableheader"><?php echo $form->observ1->label  ?>&nbsp;</td>
			</tr><tr>
				<td class="littletableheader"><?php echo $form->envia->label   ?>*&nbsp;</td>
				<td class="littletablerow">   <?php echo $form->envia->output  ?>&nbsp;</td>
				<td  rowspan='2' valign='top' class="littletablerow">   <?php echo $form->observ1->output ?>&nbsp;</td>
			</tr><tr>
				<td class="littletableheader"><?php echo $form->fecha->label   ?>*&nbsp;</td>
				<td class="littletablerow">   <?php echo $form->fecha->output  ?>&nbsp;</td>

			</tr>
		</table>
		</td>
	</tr>
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>

		<table width='100%'>
			<tr id='__PTPL__' style='color:white;font-weight:bold;background:#7098D0;text-align:center;'>
				<th style='width:100pt;'>C&oacute;digo</th>
				<th>Descripci&oacute;n</th>
				<th style='width: 60pt;'>Cantidad</th>
				<th style='width: 50pt;'>Lote</th>
				<?php if($form->_status!='show') {?>
					<th  style='width: 20pt;'><a href='#' id='addlink' onclick='add_itstra()' title='Agregar otro articulo'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></th>
				<?php } ?>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['itstra'];$i++) {
				$obj1="codigo_$i";
				$obj2="descrip_$i";
				$obj3="cantidad_$i";
				$obj4="lote_$i";

			?>
			<tr id='tr_itstra_<?php echo $i; ?>'>
				<td class="littletablerow"><?php echo $form->$obj1->output ?></td>
				<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
				<td class="littletablerow"align="right"><?php echo $form->$obj3->output ?></td>
				<td class="littletablerow"align="right"><?php echo $form->$obj4->output ?></td>

				<?php if($form->_status!='show') {?>
					<td class="littletablerow" align='center'><a href="#" onclick='del_itstra(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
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
		<?php echo $form_end ?> <?php echo $container_bl ?> <?php echo $container_br ?>
		</td>
	</tr>
</table>
<?php endif; ?>
