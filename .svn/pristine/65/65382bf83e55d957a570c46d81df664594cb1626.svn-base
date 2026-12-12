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

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$campos   = $form->template_details('itssal');
$scampos  = '<tr id="tr_itssal_<#i#>">';
$scampos .= '<td class="littletablerow" align="left" >'.$campos['codigo']['field'].'</td>';
$scampos .= '<td class="littletablerow" align="left" >'.$campos['itdescrip']['field'].'</td>';
$scampos .= '<td class="littletablerow" align="right">'.$campos['cantidad']['field'].  '</td>';
if($tipo=='P') {
	$scampos .= '<td class="littletablerow" align="right">'.$campos['lote']['field'].  '</td>';
}
$scampos .= '<td class="littletablerow" align="right">'.$campos['costo']['field']. '</td>';
$scampos .= '<td class="littletablerow" align="left" >'.$campos['concepto']['field']. '</td>';
$scampos .= '<td class="littletablerow"><a href=# onclick="del_itssal(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($scampos);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

//echo $form_scripts;
echo $form_begin;
if($form->_status!='show'){ ?>

<script language="javascript" type="text/javascript">
var itssal_cont=<?php echo $form->max_rel_count['itssal']; ?>;
var concepto  = '';

//Para que el proximo registro tenga el mismo concepto
function fconcepto(val){
	concepto=val;
}

$(function(){
	$("#fecha").datepicker({   dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itssal']; ?>;i++){
<?php if($tipo=='P') {?>
		cddlote(i.toString());
<?php }else{ ?>
		autocod(i.toString());
		autoicon(i.toString());
<?php } ?>
	}
	chtipo();

});
<?php if($tipo=='P') {?>
//Desactiva los campos al editar
	//$("#tipo, #fecha,#almacen,#depto,#cargo,#descrip,#motivo,#caububides").prop("disabled", true);
<?php } ?>



function chtipo(){
	var tipo=$('#tipo').val();
	if(tipo=='E'){
		$('span[id^="mbI_"]').show();
		$('span[id^="mbE_"]').hide();
	}else{
		$('span[id^="mbE_"]').show();
		$('span[id^="mbI_"]').hide();
	}
}

//Agrega el autocomplete para el codigo
function autocod(id){
	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		open: function(){
			$('.ui-autocomplete').css('width', '400px');
		},
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart/N/S'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];

						if(data.length==0){
							$('#codigo_'+id).val("");
							$('#itdescrip_'+id).val("");
							$('#lote_'+id).val("");
							$('#costo_'+id).val(0);
							$('#cantidad_'+id).val('');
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
			$('#codigo_'+id).attr("readonly", "readonly");

			var cana=Number($("#cantidad_"+id).val());
			$('#codigo_'+id).val(ui.item.codigo);
			$('#itdescrip_'+id).val(ui.item.descrip);
			$('#costo_'+id).val(<?php $tcos=$this->datasis->traevalor('SSALCOS','Costo a usar el ajuste de inv, Ultimo, Ponderado (defecto P)'); echo ($tcos=='U')? 'ui.item.ultimo' : 'ui.item.pond'; ?>);
			if(cana<=0) $("#cantidad_"+id).val('1');
			$('#cantidad_'+id).focus();
			$('#cantidad_'+id).select();

			$('#concepto_'+id).val(concepto);


			setTimeout(function() {  $('#codigo_'+id).removeAttr("readonly"); }, 1500);
		}
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $( "<li>" )
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>C&oacute;digo:</td><td>" + item.codigo + "</td><td>Existencia: </td><td><b style='font-size:1.2em'>" + item.existen + "</b></td><td>Costo:</td><td>" + nformat(item.pond,2) + "</td><td></td></tr></table></a>" )
		.appendTo( ul );
	};
}

//Agrega el autocomplete para el concepto
function autoicon(id){
	$('#concepto_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscaicon'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term,"tipo":$('#tipo').val()},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#concepto_'+id).val("");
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
		minLength: 1,
		select: function( event, ui ) {
			$('#concepto_'+id).attr("readonly", "readonly");
			setTimeout(function() {  $('#concepto_'+id).removeAttr("readonly"); }, 1500);
		}
	});
}

// Carga el select
function cddlote(nind){
	var ind    = nind.toString();
	var codigo = $('#codigo_'+ind).val();
	$('#lote_'+ind).val(
		function(){ 
			$.post("<?php echo site_url('inventario/ssal/buscalote'); ?>",
				{ 'codigo':codigo },
				function(data){
					$('#lote_'+ind).html(data);
				}
			) 
		}
	);
}


function add_itssal(){
	var htm = <?php echo $campos; ?>;
	can = itssal_cont.toString();
	con = (itssal_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#cantidad_"+can).numeric(".");
	$("#concepto_"+can).val(concepto);

	autocod(can);
	autoicon(can);
	chtipo();
	$("#codigo_"+can).focus();
	itssal_cont=itssal_cont+1;
}

function del_itssal(id){
	id = id.toString();
	$('#tr_itssal_'+id).remove();

	var arr = $('input[id^="codigo_"]');
	if(arr.length<=0){
		add_itssal();
	}

}
</script>
<?php } 

if($tipo=='P') { // Pone Lotes  
	$depto = $this->datasis->dameval('SELECT concat(depto," ",descrip) descrip   FROM dpto WHERE depto ="'.$form->depto->value.'"');
	$cargo = $this->datasis->dameval('SELECT CONCAT(codigo, " ", nombre) descrip FROM usol WHERE codigo="'.$form->cargo->value.'"');
	
?>
<table width="100%" style="margin: 0; width: 100%;">
	<tr>
		<td class="littletableheader"><?php echo $form->numero->label;  ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->numero->value; ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->tipo->label;    ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->tipo->value;   ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->fecha->label;   ?>*&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->fecha->value;  ?></td>
		<td class="littletableheader"><?php echo $form->almacen->label; ?>*&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->almacen->value.$form->caububides->value; ?>&nbsp;</td>
	</tr>
</table>
<table width="100%" style="margin: 0; width: 100%;">
	<tr>
		<td class="littletableheader"><?php echo $form->depto->label;   ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $depto;   ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->cargo->label;  ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $cargo;  ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->descrip->label; ?>&nbsp;</td>
		<td class="littletablerow"   ><?php echo $form->descrip->value; ?>
		/<?php echo $form->motivo->value; ?>&nbsp;</td>
	</tr>
</table>

<?php } else { ?>
<table width="100%" style="margin: 0; width: 100%;">
	<tr>
		<td class="littletableheader"><?php echo $form->numero->label;  ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->numero->output; ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->tipo->label;    ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->tipo->output;   ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->fecha->label;   ?>*&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->fecha->output;  ?></td>
		<td class="littletableheader"><?php echo $form->almacen->label; ?>*&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->almacen->output.$form->caububides->output; ?>&nbsp;</td>
	</tr>
</table>
<table width="100%" style="margin: 0; width: 100%;">
	<tr>
		<td class="littletableheader"><?php echo $form->depto->label;    ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->depto->output;   ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->descrip->label;  ?>&nbsp;</td>
		<td class="littletablerow"   ><?php echo $form->descrip->output; ?>&nbsp;</td>
	</tr>
	<tr>
		<td class="littletableheader"><?php echo $form->cargo->label;   ?>&nbsp;</td>
		<td class="littletablerow">   <?php echo $form->cargo->output;  ?>&nbsp;</td>
		<td class="littletableheader"><?php echo $form->motivo->label;  ?>&nbsp;</td>
		<td class="littletablerow"   ><?php echo $form->motivo->output; ?>&nbsp;</td>
	</tr>
</table>
<?php } 
if($tipo=='P') { // Pone Lotes  ?>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:350px'>
<?php } else { ?>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
<?php } ?>
		<table width='100%'>
			<tr id='__PTPL__' style='color:white;font-weight:bold'>
				<td width='135' bgcolor='#7098D0' align='center'>C&oacute;digo</td>
				<td bgcolor='#7098D0'>Descripci&oacute;n</td>
				<td bgcolor='#7098D0'>Cantidad</td>
<?php if($tipo=='P') {?>
					<td bgcolor='#7098D0'>Lote</td>
<?php } else { ?>
				<td bgcolor='#7098D0'>Costo</td>
				<td bgcolor='#7098D0'>Conceptos</td>
<?php } 

if($form->_status!='show' && $tipo!='P') {?>
					<td style='background:#7098D0;'><a href='#' id='addlink' onclick="add_itssal()" title='Agregar otro articulo'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
<?php } ?>
			</tr>

			<?php for($i=0;$i<$form->max_rel_count['itssal'];$i++) {
				$it_codigo   = "codigo_${i}";
				$it_descrip  = "itdescrip_${i}";
				$it_cant     = "cantidad_${i}";
				$it_lote     = "lote_${i}";
				$it_costo    = "costo_${i}";
				$it_concepto = "concepto_${i}";
			?>

			<tr id='tr_itssal_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" ><?php echo $form->$it_codigo->output;  ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_descrip->output; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_cant->output;    ?></td>
<?php if($tipo=='P') {?>
					<td class="littletablerow" align="right"><?php echo $form->$it_lote->output;    ?></td>
<?php } else { ?>
				<td class="littletablerow" align="right"><?php echo $form->$it_costo->output;   ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_concepto->output;?></td>
<?php } ?>

<?php if($form->_status!='show' && $tipo!='P') {?>
				<td class="littletablerow">
					<a href='#' onclick='del_itssal(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
<?php } ?>
			</tr>
<?php } ?>

		</table>
		</div>
		<?php echo $container_bl ?>
		<?php echo $container_br ?>
		</td>
		<?php echo $form_end; ?>

<?php endif; ?>
