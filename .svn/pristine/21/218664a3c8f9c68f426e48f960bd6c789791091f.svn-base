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

	$('#proveed').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasprv'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {"q":req.term, "tipo":"M"},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#nomprv').html('');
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
			$('#proveed').attr('readonly', 'readonly');
			$('#nomprv').html(ui.item.nombre);
			$('#proveed').val(ui.item.proveed);
			setTimeout(function(){ $('#proveed').removeAttr('readonly'); }, 1500);
			$('#serie').change();
		}
	});
	
</script>
<?php } ?>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
		<td class="littletablerowth"><?php echo $form->activo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->activo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->moneda->label;  ?></td>
		<td colspan='3' class="littletablerow"  ><?php echo $form->moneda->output; ?></td>
		<td class="littletablerowth"><?php echo $form->comision->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comision->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->caja->label;  ?></td>
		<td colspan='3' class="littletablerow"  ><?php echo $form->caja->output; ?></td>
		<td class="littletablerowth"><?php echo $form->impuesto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->impuesto->output; ?></td>
	</tr>
</table>
<table width='100%'>
	<tr>
		<td class="littletablerowth" width='100'><?php echo $form->proveed->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->proveed->output; ?></td>
		<td pan='5' class="littletablerow"><div id='nomprv'></div></td>
	</tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->mensaje->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->mensaje->output; ?></td>
</table>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->efectivo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->efectivo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->cierre->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cierre->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->medioe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->medioe->output; ?></td>
		<td class="littletablerowth"><?php echo $form->mostrar->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->mostrar->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->percepcion->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->percepcion->output; ?></td>
		<td class="littletablerowth"><?php echo $form->negativo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->negativo->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->dbanco->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->dbanco->output; ?></td>
		<td class="littletablerowth"><?php echo $form->positivo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->positivo->output; ?></td>
    </tr>
</table>

<?php echo $form_end; ?>
