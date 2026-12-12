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
	$(document).ready(function() {
		tipochange();
		$('#nombres').attr("readonly", "readonly");
		$('#apellidos').attr("readonly", "readonly");
		$('#fecha').attr("readonly", "readonly");

		$('#accion').autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "<?php echo site_url('ajax/buscasocio'); ?>",
					type: "POST",
					dataType: "json",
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
				var tdirec;
				/*$('#derivado').attr("readonly", "readonly");*/
				$('#nombres').val(ui.item.nombres);
				$('#apellidos').val(ui.item.apellido);
				$('#cedula').val(ui.item.cedula);
			}
		});

		$('#cedula').autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "<?php echo site_url('ajax/buscaexterno'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term, "tipo": $("#tipo").val()},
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
				var tdirec;
				/*$('#derivado').attr("readonly", "readonly");*/
				$('#nombres').val(ui.item.nombre);
				$('#apellidos').val(ui.item.apellido);
				$('#cedula').val(ui.item.cedula);
			}
		});
	});

	function tipochange(){
		var tipo = $("#tipo").val();

		$('#cedula').val('');
		$('#nombres').val('');
		$('#apellidos').val('');
		$('#accion').val('');

		if(tipo=='ACCIONISTA'){
			$("#paccion").show();
			$("#pinvita").hide();
			$('#cedula').attr("readonly", "readonly");
		}else if(tipo=='EXTERNO'){
			$("#paccion").hide();
			$("#pinvita").hide();
			$('#cedula').removeAttr("readonly");
		}else if(tipo=='EVENTUAL'){
			$("#paccion").hide();
			$("#pinvita").hide();
			$('#cedula').removeAttr("readonly");
		}else{
			$("#paccion").hide();
			$("#pinvita").show();
			$('#cedula').removeAttr("readonly");
		}
	}
</script>
<?php } ?>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>
	<tr id='paccion'>
		<td class="littletablerowth"><?php echo $form->accion->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->accion->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->cedula->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cedula->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->apellidos->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->apellidos->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->nombres->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nombres->output; ?></td>
	</tr>
	<tr id='pinvita'>
		<td class="littletablerowth"><?php echo $form->accioninv->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->accioninv->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->incidente->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->incidente->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->descrip->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->vence->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->vence->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->realizada->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->realizada->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->aprobada->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->aprobada->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
