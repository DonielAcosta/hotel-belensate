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

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo (isset($form_begin))? $form_begin:'';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">

function totalizar(){
	var base = 0;
	var iva = 0;
			
	base = Number($('#subtotal').val())
	iva = Number($('#iva').val())
			
	var total = base+iva;
	$('#total').val(total);
	$('#total_val').text(nformat(total,2));			
}

$(function(){
	$('#subtotal').change(function(){totalizar();});
	$('#iva').change(function (){totalizar();});

//Recibe
	$('#codcli_org').autocomplete({

		delay: 600,
		autoFocus: true,
		source: function(req, add){
			$.ajax({
				url: "<?php echo site_url('ajax/buscacdest'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
				function(data){
					var sugiere = [];
					if(data.length==0){
						$('#nomcli_org').val('');
						$('#nomcli_org').text('');
						$('#direcret').text('');

						$('#codcli_org').val('1');
					}else{
						$.each(data,
							function(i, val){
								sugiere.push(val);
							}
						);
					}
					add(sugiere);	
				},
			})
		},
		minLength: 2,
		select: function( event, ui ){
			var meco;
			$('#codcli_org').attr("readonly", "readonly");
			$('#nomcli_org').val(ui.item.nombre);
			$('#codcli_org').val(ui.item.cod_cli);
			$('#direcret').val(ui.item.direc);
			setTimeout(function() { $("#codcli_org").removeAttr("readonly"); }, 1500);
		}

	});

	//Entrega

	$('#codcli_des').autocomplete({

delay: 600,
autoFocus: true,
source: function(req, add){
	$.ajax({
		url: "<?php echo site_url('ajax/buscacdest'); ?>",
		type: "POST",
		dataType: "json",
		data: {"q":req.term},
		success:
		function(data){
			var sugiere = [];
			if(data.length==0){
				$('#nomcli_des').val('');
				$('#nomcli_des').text('');
				$('#direcent').text('');

				$('#codcli_des').val('1');
			}else{
				$.each(data,
					function(i, val){
						sugiere.push(val);
					}
				);
			}
			add(sugiere);	
		},
	})
},
minLength: 2,
select: function( event, ui ){
	var meco;
	$('#codcli_des').attr("readonly", "readonly");
	$('#nomcli_des').val(ui.item.nombre);
	$('#codcli_des').val(ui.item.cod_cli);
	$('#direcent').val(ui.item.direc);
	setTimeout(function() { $("#codcli_des").removeAttr("readonly"); }, 1500);
}

});

//Solicitante

$('#cod_sol').autocomplete({

delay: 600,
autoFocus: true,
source: function(req, add){
	$.ajax({
		url: "<?php echo site_url('ajax/buscascli'); ?>",
		type: "POST",
		dataType: "json",
		data: {"q":req.term},
		success:
		function(data){
			var sugiere = [];
			if(data.length==0){
				$('#nom_sol').val('');

				$('#cod_sol').val('1');
			}else{
				$.each(data,
					function(i, val){
						sugiere.push(val);
					}
				);
			}
			add(sugiere);
		},
	})
},
minLength: 2,
select: function( event, ui ){
	var meco;
	$('#cod_sol').attr("readonly", "readonly");
	$('#nom_sol').val(ui.item.nombre);
	$('#cod_sol').val(ui.item.cod_cli);
	setTimeout(function() { $("#cod_sol").removeAttr("readonly"); }, 1500);
}
});


});

</script>
<?php }
echo $container_tr;
?>


<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<legend align="left">Fechas</legend>
	<table width="100%" style="margin: 0; width: 100%;">
		<tr>
			<td class="littletableheader"><?php echo $form->fecha->label;   ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output;   ?></td>
		</tr><tr>
			<td class="littletableheader"><?php echo $form->prioridad->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->prioridad->output; ?></td>
			<td class="littletableheader"><?php echo $form->tipo->label;    ?></td>
			<td class="littletablerow"  ><?php echo $form->tipo->output;    ?></td>
		</tr>
			<td class="littletableheader"><?php echo $form->origen->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->origen->output;  ?></td>
			<td class="littletableheader"><?php echo $form->destino->label; ?></td>
			<td class="littletablerow"  ><?php echo $form->destino->output; ?></td>
		</tr><tr>
			<td class="littletableheader"><?php echo $form->cod_sol->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->cod_sol->output; ?></td>
			<td class="littletableheader"><?php echo $form->nom_sol->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->nom_sol->output; ?></td>
		</tr>
		<tr>

		</tr>
		</table>
</fieldset>


<table width="100%" style='border-collapse: collapse;'>
<tr>
<td>
<fieldset style='border: 1px outset #FEB404;'>
	<legend align="left">Datos de retiro:</legend>
	<table>
		<tr>
			<td class="littletableheader"  ><?php echo $form->ruta_org->label;  ?></td>
			<td class="littletablerow"     ><?php echo $form->ruta_org->output; ?></td>
		</tr><tr>
			<td class="littletableheader"><?php echo $form->codcli_org->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->codcli_org->output;  ?></td>
		</tr><tr>			
			<td class="littletableheader" ><?php echo $form->nomcli_org->label;   ?></td>
			<td class="littletablerow"    ><?php echo $form->nomcli_org->output;  ?></td>
		</tr><tr>
		</tr>
	</table>
</fieldset>
</td>


<td>
<fieldset style='border: 1px outset #FEB404;'>
<legend align="left">Datos de entrega:</legend>
	<table>
		<tr>
			<td class="littletableheader"  ><?php echo $form->ruta_des->label;  ?></td>
			<td class="littletablerow"     ><?php echo $form->ruta_des->output; ?></td>
		</tr><tr>
			<td class="littletableheader"><?php echo $form->codcli_des->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->codcli_des->output;  ?></td>
		</tr><tr>
			<td class="littletableheader"><?php echo $form->nomcli_des->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->nomcli_des->output;  ?></td>
		</tr>
	</table>
</fieldset>
</td>
</tr>
</table>


<td>
<fieldset style="border: 1px outset #FEB404;">
<legend align="left">Direcciones:</legend>
	<table width="100%">
		<tr>
			<td class="littletableheader"><?php echo $form->direcret->label;  ?></td>
			<td class="littletableheader"><?php echo $form->direcent->label;  ?></td>
		</tr>
			<td class="littletablerow"  style="font-size: 110%;"><?php echo $form->direcret->output; ?></td>
			<td class="littletablerow"  style="font-size: 110%;"><?php echo $form->direcent->output; ?></td>
	</table>
</fieldset>
</td>


<td>
<fieldset style="border: 1px outset #FEB404;">
<legend align="left">Contenido de envio:</legend>
	<table>
		<tr>
		<td class="littletableheader"><?php echo $form->contenido->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->contenido->output;  ?></td>
		<td class="littletableheader"><?php echo $form->numbul->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numbul->output; ?></td>
		</tr>
	</table>
</fieldset>
</td>
</tr>
</table>


<td>
<fieldset style="border: 1px outset #FEB404;">
<legend align="left">Transporte:</legend>
	<table width="100%">
	<tr>
		<td class="littletableheader"><?php echo $form->chofer->label;  ?></td>
		<td class="littletablerow"   ><?php echo $form->chofer->output; ?></td>
		<td class="littletableheader"><?php echo $form->ayudante->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ayudante->output; ?></td>
		<td class="littletableheader"><?php echo $form->unidad->label;  ?></td>
		<td class="littletablerow"   ><?php echo $form->unidad->output; ?></td>
	</tr>
 </table>
</fieldset>
</td>

<td>
	<fieldset style="border: 1px outset #FEB404;">
	<legend align="left">Transbordo:</legend>
		<table width="100%">
			<tr>
				<td class="littletableheader"><?php echo $form->chofer2->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->chofer2->output; ?></td>
				<td class="littletableheader"><?php echo $form->ayudante2->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->ayudante2->output; ?></td>
				<td class="littletableheader"><?php echo $form->unidad2->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->unidad2->output; ?></td>
			</tr>

		</table>
	</fieldset>
</td>
<tr>

<fieldset style='border: 1px outset #FEB404;background: #FFFCE8;'>
<legend align="left">Totales:</legend>
	<table width="100%">
	<tr style="font-weight: bold;"> 
	    <td class="littletableheader"	style="text-align: right;"><?php echo $form->subtotal->label;?> </td>
		<td class="littletablerow" 		style="text-align: right;" ><?php echo $form->subtotal->output;  ?></td>
		<td class="littletableheader"  	style="text-align: right;"><?php echo $form->iva->label;     ?></td>
		<td class="littletablerow"  	style="text-align: right;"><?php echo $form->iva->output;     ?></td>
		<td class="littletableheader"  	style="text-align: right;"><?php echo $form->total->label;   ?></td>
		<td class="littletablerow" 		style="text-align: right;font-size:2em"><?php echo $form->total->output;?></td>
		<td class="littletableheader"	style="text-align: right;"><?php echo $form->estampa->label; ?></td>
		<td class="littletablerow"  	style="text-align: right;"><?php echo $form->estampa->output; ?></td>
		<td class="littletableheader"	style="text-align: right;"><?php echo $form->usuario->label; ?></td>
		<td class="littletablerow" 		style="text-align: right;"><?php echo $form->usuario->output; ?></td>
	</tr>
	</table>
</fieldset>

<?php endif; ?>