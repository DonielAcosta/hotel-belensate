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
	$html='<tr id="tr_itigmo_<#i#>">';
	$campos=$form->template_details('itigmo');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itigmo(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
$('#tipo').change(function(){
	// Dependiendo del tipo esconde campos
	var mtipo = $('#tipo').val();
	$('#total').hide();
	if (mtipo == 'S'){
		$('#tdocumen').hide();
		$('#documen').hide();
		$('#tproveed').hide();
		$('#tcargo').show();
		$('#cargo').show();
	}else{
		$('#tdocumen').show();
		$('#documen'). show();
		$('#tproveed').show();
		$('#tcargo').hide();
		$('#cargo').hide();
	}
	//alert('aver '+mtipo);
});

$('#proveed').autocomplete({
	delay: 600,
	autoFocus: true,
	source: function( req, add){
		$.ajax({
			url:  "<?php echo site_url('ajax/buscasprv'); ?>",
			type: "POST",
			dataType: "json",
			data: {"q":req.term, "tipo":"M"},
			success:
				function(data){
					var sugiere = [];
					if(data.length==0){
						$('#nombre').text('');
						$('#proveed').val('');
					}else{
						if(data.length==1){
							$('#proveed').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
							$('#proveed').autocomplete('close');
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
		$("#proveed").attr("readonly", "readonly");
		$('#nombre').text(ui.item.nombre);
		$('#proveed').val(ui.item.proveed);
		setTimeout(function(){ $("#proveed").removeAttr("readonly"); }, 1500);
		//post_modbus_sprv();
	}
});


itigmo_cont=<?php echo $form->max_rel_count['itigmo'] ?>;
$(function(){
    $("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
    $(".inputnum").numeric(".");
    for(var i=0;i < <?php echo $form->max_rel_count['itigmo']; ?>;i++){
	autocod(i.toString());
    }
    $('input[name^="cantidad_"]').keypress(function(e) {
	if(e.keyCode == 13) {
	    add_itigmo();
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
		url:  "<?php echo site_url('finanzas/igmo/buscaigas'); ?>",
		type: 'POST',
		dataType: 'json',
		data: "q="+req.term,
		success:
		    function(data){
				var sugiere = [];
				if(data.length==0){
					$('#descrip_'+id).val('');
				}else{
					if(data.length==1){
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
	    $('#codigo_'+id).attr('readonly','readonly');
	    $('#codigo_'+id).val(ui.item.codigo);
	    $('#descrip_'+id).val(ui.item.descrip);
	    $('#cantidad_'+id).val("1");
	    //post_modbus(id);
	    setTimeout(function(){ $('#codigo_'+id).removeAttr('readonly'); }, 1500);
	}
    });
}

function add_itigmo(){
    var htm = <?php echo $campos; ?>;
    can = itigmo_cont.toString();
    con = (itigmo_cont+1).toString();
    htm = htm.replace(/<#i#>/g,can);
    htm = htm.replace(/<#o#>/g,con);
    $("#__UTPL__").before(htm);
    $("#cantidad_"+can).numeric(".");
    $("#codigo_"+can).focus();
    autocod(can);
    $("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
			add_itigmo();
			return false;
		}
    });
    itigmo_cont=itigmo_cont+1;
}
function del_itigmo(id){
    id = id.toString();
    $('#tr_itigmo_'+id).remove();
}

function importe(id){
	var ind     = id.toString();
	var cana    = Number($("#cantidad_"+ind).val());
	var precio  = Number($("#precio_"+ind).val());
	var importe = roundNumber(cana*precio,2);
	$("#importe_"+ind).val(importe);
	$("#importe_"+ind+"_val").text(nformat(importe,2));
	totalizar();
}

function totalizar(){
	var totals = 0;
	var importe= 0;
	var cana   = 0;
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cantidad_"+ind).val());
			importe = Number(this.value);
			totals  += totals+importe;
		}
	});
	$("#total").val(roundNumber(totals,2));
	$("#total_val").text(nformat(totals,2));
	$("#mtotal").html(nformat(roundNumber(totals,2)));
}

</script>
<?php } ?>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
			<td class="littletablerowth"><?php echo $form->tipo->label;    ?></td>
			<td class="littletablerow"  ><?php echo $form->tipo->output;   ?></td>
			<td class="littletablerowth"><?php echo $form->fecha->label;   ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output;  ?></td>
			<td id='tdocumen' class="littletablerowth"><?php echo $form->documen->label; ?></td>
			<td class="littletablerow"  ><?php echo $form->documen->output;?></td>
		</tr>
	</table>

	<table width='100%'>
		<tr id='tproveed'>
			<td class="littletablerowth"><?php echo $form->proveed->label;  ?></td>
			<td class="littletablerow"><?php echo $form->proveed->output; ?> </td>
			<td class="littletablerow"><div id='nombre'></div></td>
		</tr>
		<tr id='tcargo'>
			<td class="littletablerowth"><?php echo $form->cargo->label;  ?></td>
			<td colspan='2' class="littletablerow"  ><?php echo $form->cargo->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
			<td colspan='2' class="littletablerow"  ><?php echo $form->observa->output; ?></td>
		</tr>
	</table>

    <?php echo $form->estampa->label;  ?>
    <?php echo $form->estampa->output; ?>
    <?php echo $form->hora->label;     ?>
    <?php echo $form->hora->output;    ?>
    <?php echo $form->usuario->label;  ?>
    <?php echo $form->usuario->output; ?>

    <table width='100%'>
	<tr>
	    <td>
	    <div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:230px'>
	    <table width='100%'>
		<tr>
		    <td bgcolor='#7098D0' width="80">Codigo</td>
		    <td bgcolor='#7098D0' width="80">Descripcion</td>
		    <td bgcolor='#7098D0' width="80">Cant</td>
		    <td bgcolor='#7098D0' width="80">Precio</td>
		    <td bgcolor='#7098D0' width="80">Importe</td>
		<?php if($form->_status!='show') {?>
			<td style='background:#7098D0;'><a href='#' id='addlink' onclick="add_itigmo()" title='Agregar otro articulo'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
		<?php } ?>
		</tr>
		<?php for($i=0;$i<$form->max_rel_count['itigmo'];$i++) {
		    $obj1 = "codigo_$i";
		    $obj2 = "descrip_$i";
		    $obj3 = "cantidad_$i";
		    $obj4 = "precio_$i";
		    $obj5 = "importe_$i";
		?>

		<tr id='tr_itigmo_<?php echo $i; ?>'>
		    <td class="littletablerow"><?php echo $form->$obj1->output ?></td>
		    <td class="littletablerow"><?php echo $form->$obj2->output ?></td>
		    <td class="littletablerow"><?php echo $form->$obj3->output ?></td>
		    <td class="littletablerow"><?php echo $form->$obj4->output ?></td>
		    <td class="littletablerow"><?php echo $form->$obj5->output ?></td>
	    <?php if($form->_status!='show') {?>
			<td class="littletablerow"><a href="#" onclick='del_itigmo(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
	    <?php } ?>
		</tr>
		<?php } ?>
		<tr id='__UTPL__'>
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
		</tr><tr>
			<td>
				<table width='100%' border='1'>
					<tr>
						<td class="littletablerowth"><?php echo $form->total->label;  ?></td>
						<td class="littletablerow"  ><?php echo $form->total->output; ?><div style='font-size:18px;' id='mtotal'>0.00</div></td>
					</tr>
				</table>
			</td>
		</tr>
    </table>
    </fieldset>
<?php echo $form_end; ?>
