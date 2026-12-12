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
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
$('#fiscal').attr("readonly", "readonly");

var fiscal 	= $('#fiscal').val();
var codigoa	= $('#codigoa').val();

$(document).ready(function() {
	if(codigoa!=''){
		if(fiscal=='E'){
			$('#tipo').text('ESPECIAL');
		}else{
			$('#tipo').text('ORDINARIO');
		}
	}else{
		$('#fiscal').val('');
	}
			
	$('#codigoa').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"codcli":$('#cod_cli').val(), "q":req.term},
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
			$('#codigoa').attr("readonly", "readonly");
			$('#vehiculo').attr("readonly", "readonly");
			$('#codigoa').val(ui.item.codigo);
			$('#vehiculo').val(ui.item.descrip);
		}
	});
	
	$('#cod_prv').autocomplete({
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
			$("#cod_prv").attr("readonly", "readonly");
			$("#proveed").attr("readonly", "readonly");
			$('#proveed').val(ui.item.nombre);
			$('#fiscal').val(ui.item.fiscal);
			if(fiscal=='E'){
				$('#tipo').text('ESPECIAL');
			}else{
				$('#tipo').text('ORDINARIO');
			}
		}
	});
	
	changeaccion();
});

function changeaccion(){
	let accion = $('#accion').val();
	console.log('changeaccion: '+accion);
	
	if(accion == 'F'){
		$('#porcinicial').val(0);
		$('#setra').val(0);
		$('#titulo').val(0);
		$('#porcseguro').val(0);
		
		$('#porcinicial').attr("readonly", "readonly");
		$('#setra').attr("readonly", "readonly");
		$('#titulo').attr("readonly", "readonly");
		$('#porcseguro').attr("readonly", "readonly");
	}else{
		$('#porcinicial').prop("readonly", false);
		$('#setra').prop("readonly", false);
		$('#titulo').prop("readonly", false);
		$('#porcseguro').prop("readonly", false);
	}
}
</script>
<?php } ?>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->codigoa->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigoa->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->vehiculo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->vehiculo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->accion->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->accion->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->porcinicial->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->porcinicial->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->setra->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->setra->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->titulo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->titulo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->porcseguro->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->porcseguro->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->porcadmon->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->porcadmon->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->porcflat->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->porcflat->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->tasainteresmin->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tasainteresmin->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->tasacuotas->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tasacuotas->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->tasainteresmax->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tasainteresmax->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->cobranza->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cobranza->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->maxcuotaini->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->maxcuotaini->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->maxpagos->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->maxpagos->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->nrocuotas->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nrocuotas->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->cod_prv->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cod_prv->output.' '.$form->fiscal->output;?> <a id="tipo" style = 'font-weight: bold;text-align: center;background: #000000; color: #FFFF00;'></a></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->proveed->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->proveed->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
