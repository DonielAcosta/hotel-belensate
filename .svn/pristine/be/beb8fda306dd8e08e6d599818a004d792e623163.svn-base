<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){
?>

<script language="javascript" type="text/javascript">
$(function(){
	$('#codigo').autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart/N'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {"q":req.term,"alma":$('#envia').val()},
				success:
					function(data){
						if(data.length==1){
							$('#codigo').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
							$('#codigo').autocomplete('close');
						}else{
							var sugiere = [];
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					},
			});
		},
		open: function(){
			$('.ui-autocomplete').css('width', '400px');
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo').attr('readonly','readonly');

			$('#codigo').val(ui.item.codigo);
			$('#descrip').text(ui.item.descrip);
			$('#conteo').focus();
			$('#conteo').select();
			setTimeout(function(){ $('#codigo').removeAttr('readonly'); }, 1500);
			buscaslote();
		}
	}).data("ui-autocomplete")._renderItem = function( ul, item ){
		return $("<li>")
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:12px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Existencia:</td><td style='text-align:right'><b>" + item.existen + "</b></td><td></td></tr></table></a>" )
		.appendTo( ul );
	}

	tablaprev();

});





function buscaslote(){
	$.ajax({
			url: "<?php echo site_url('ajax/traelote'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'codigo' : $("#codigo").val(), 'todos':'S'},
			success: function(data){
				var vacio=''
				if(data != null){
					var pant  = "<table id='tordc'></table>";

					var promt = $.prompt(pant, {
						position: { width: 450 },
						title: "Lotes Disponibles",
						buttons: { "Continuar": true },
						submit: function(e,v,m,f){

							var srows = $("#tordc").jqGrid('getGridParam','selrow');
								var arr_num = [];
								var ret  = $("#tordc").getRowData(srows);
								var ret1=Object.values(ret);
								var lotesel=ret1[2];
								var fechasel=ret1[3];
								var ubica=ret1[4];
								fechasel = fechasel.substr(3, fechasel.length);
								
									$("#lote").attr("readonly", "readonly");
									$("#flote").attr("readonly", "readonly");
									$("#ubica").attr("readonly", "readonly");
									$('#lote').val(lotesel);
									$('#flote').val(fechasel);
									$('#ubica').val(ubica);

						}
					});

					$("#tordc").jqGrid({
						datatype: "local",
						height: 150,
						colNames:["id","Codigo","Lote","Vencimiento", "Almacen","Exist. Actual"],
						colModel:[
							{name:"id"     , index:"id"     , key: true, hidden: true },
							{name:"codigo"   , index:"codigo"   , width:80 , align:"center"},
							{name:"lote" , index:"lote" , width:80 , align:"center"},
							{name:"vence"  , index:"vence"  , width:70 , align:"center"},
							{name:"alma"  , index:"alma"  , width:70 , align:"center"},
							{name:"existen"   , index:"existen"   , width:90 , align:"right"  , sorttype:"float"}
						],
						multiselect: false,
						caption: "Doble click en el Lote que acaba de contar",
						rowNum:20,
						afterInsertRow:
							function( rid, aData, rowe){
									$(this).jqGrid( "setCell", rid, "id","", {color:"#FFFFFF", background:"#166D05" });
	
							},
					});

					for(var i=0;i<data.length;i++){
						$("#tordc").jqGrid('addRowData',data[i].id,data[i]);
					}

				}else{				$('#lote').val(vacio);
									$('#ubica').val(vacio);
									$('#ubica').removeAttr('disabled');
									$('#flote').datepicker({ dateFormat: 'mm/yy' });
				}
			},
		});
}












function tablaprev(){
	$.ajax({
		url:  "<?php echo site_url('inventario/invfel/tablaprev'); ?>",
		type: 'POST',
		dataType: 'html',
		data: {},
		success:
			function(data){
				$("#tconteo").html(data);
			}
		}
	);
}

function fclear(){
	$('#codigo').val('');
	$('#descrip').text('');
	$('#conteo').val('');
	$('#codigo').focus();
}
</script>
<?php } ?>

<fieldset  style='border: 1px outset #FEB404;background: #FFFFFF;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth" style='width:70px'><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"   style='width:110px'><?php echo $form->codigo->output; ?></td>
		<td class="littletablerowth" colspan='2'><div id='descrip'></div></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->conteo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->conteo->output; ?></td>
		<td class="littletablerowth" style='text-align:right'><?php echo $form->ubica->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ubica->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->lote->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->lote->output; ?></td>
		<td class="littletablerowth" style='text-align:right'><?php echo $form->flote->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->flote->output; ?></td>
	</tr>
</table>
</fieldset>

<div id='tconteo' style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>

</div>

<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:50px' id='mensaje'>
<?php //echo $ubica; ?>
</div>

<?php echo $form_end; ?>
