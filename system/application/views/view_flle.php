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
	$html='<tr id="tr_itflle_<#i#>">';
	$campos = $form->template_details('itflle');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		if ( strpos($pivot, 'tanqued_') > 0 )
			$html.= $pivot;
		else
			$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if (!isset($html)) $html = '';
if($form->_status!='show') {
	$html.='<td class="littletablerow" align="center"><a href=# onclick=\'del_itflle(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itflle_cont=<?php echo $form->max_rel_count['itflle'] ?>;

$('input[name^="litros_"]').keypress(function(e) {
	if(e.keyCode == 13) {
		add_itflle();
		return false;
	}
});
$('#tlitros').click( function() { totalizar();});

$('input[name^="cliente_"]').click(function() { 
	nom = this.name;
	pos   = nom.lastIndexOf('_');
	if( pos > 0 ){
		ind = nom.substring(pos+1);
		mtanque = $("#tanque_"+ind).val();
		if ( mtanque.length == 0 ) {
			$.post("<?php echo site_url('gas/flle/buscatan'); ?>",{cliente: this.value, tanque: $("#tanqued_"+ind).val() }).
				done( function (data){$('#tanque_'+ind).html(data);});
		}
	}
});

function totalizar(){
	var litros  = 0;
	var tlitros = 0;
	var arr=$('input[name^="litros_"]');
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			litros = Number(this.value);
			tlitros  = tlitros+litros;
		}
	});
	$("#tlitros").val(roundNumber(tlitros,2));
}

//Autocomplete de Cliente
function autocliente(id){
	$('#cliente_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('gas/flle/buscagascli'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){ 
							$('#nombre_'+id).val(''); 
						}else{
							$.each(data,
								function(i, val){sugiere.push( val );}
							);
							add(sugiere);
						}},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#cliente_'+id).attr("readonly", "readonly");
			$('#nombre_'+id).val(ui.item.nombre);
			setTimeout(function() {  $('#cliente_'+id).removeAttr("readonly"); }, 1500);
			$.post("<?php echo site_url('gas/flle/buscatan'); ?>",{cliente: ui.item.cod_cli, tanque: ui.item.tanque  }).
			done( function (data){$('#tanque_'+id).html(data);});
		}
	});
}

$('input[name^="cliente_"]').keypress(function(e) {
	if(e.keyCode == 13) {
	    add_itflle();
		return false;
	} else {
		//alert('Hola '+itflle_cont);
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			id  = Number(ind);
			autocliente(id)
		}
	}
});

function add_itflle(){
	var htm = <?php echo $campos; ?>;
	can = itflle_cont.toString();
	con = (itflle_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__UTPL__").before(htm);
	$("#cliente_"+can).focus();

	autocliente(can);
	$('#tanqued_'+can).hide();

	$('#litros_'+can).change( function(){ totalizar(); });
	$('#litros_'+can).keypress(function(e) {
		if(e.keyCode == 13){ add_itflle();return false;	}});

	itflle_cont=itflle_cont+1;
}

function del_itflle(id){
	id = id.toString();
	$('#tr_itflle_'+id).remove();
}

</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
			<td class="littletablerowth"><?php echo $form->vehiculo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->vehiculo->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
			<td class="littletablerowth"><?php echo $form->chofer->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->chofer->output; ?></td>
		</tr>
	</table>
	</fieldset>

	<table width='100%'>
		<tr>
			<td>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
			<table width='100%'>
				<tr>
					<td bgcolor='#7098D0' align='center' colspan='2'>Cliente</td>
					<td bgcolor='#7098D0' width= "85" align='center'>Tanque</td>
					<td bgcolor='#7098D0' width= "60" align='center'>Factura</td>
					<td bgcolor='#7098D0' width= "40" align='center'>%Inicial</td>
					<td bgcolor='#7098D0' width= "40" align='center'>%Final</td>
					<td bgcolor='#7098D0' width= "60" align='center'>Litros</td>
					<td class="littletableheaderdet"  style='background:#7098D0;width:25px;'><a href='#' id='addlink' onclick="add_itflle()" title='Agregar otro llenado'><?php echo img(array('src' =>"images/agrega4.png", 'height' => 18, 'alt'=>'Agregar otro llenado', 'title' => 'Agregar otro llenado', 'border'=>'0')); ?></a></td>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['itflle'];$i++) {
					$obj1 = "cliente_$i";
					$obj2 = "nombre_$i";
					$obj3 = "tanque_$i";
					$obj4 = "factura_$i";
					$obj5 = "inicial_$i";
					$obj6 = "final_$i";
					$obj7 = "litros_$i";
					$obj8 = "tanqued_$i";
				?>
				<tr id='tr_itflle_<?php echo $i; ?>'>
					<td class="littletablerow"><?php echo $form->$obj1->output;?></td>
					<td class="littletablerow"><?php echo $form->$obj2->output;?></td>
					<td class="littletablerow"><?php echo $form->$obj3->output.$form->$obj8->output; ?></td-->
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj6->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow" align='center'><a href="#" onclick='del_itflle(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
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
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->tlitros->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tlitros->output; ?></td>
			<td class="littletablerowth"><?php echo $form->precio->label;   ?></td>
			<td class="littletablerow"  ><?php echo $form->precio->output;  ?></td>
			<td class="littletablerowth"><?php echo $form->iva->label;      ?></td>
			<td class="littletablerow"  ><?php echo $form->iva->output;     ?></td>
			<td class="littletablerowth"><?php echo $form->total->label;    ?></td>
			<td class="littletablerow"  ><?php echo $form->total->output;   ?></td>
		</tr>
	</table>
<?php echo $form_end; ?>

<script>
$(function(){
	var longi = <?php echo $form->max_rel_count['itflle']; ?>;
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	
	for(var i = 0; i < longi; i++){ autocliente(i.toString()); }

/*
	for(var i = 0; i < longi; i++){
		$.post("<?php echo site_url('gas/flle/buscatan'); ?>",{cliente: $("#cliente_"+i).val(), tanque: $("#tanqued_"+i).val() }).
			done( function (data){$('#tanque_'+i).html(data);});
	}
*/

});
</script>
