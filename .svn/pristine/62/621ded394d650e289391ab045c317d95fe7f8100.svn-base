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
	$('#codigo').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv_dolar_sfac'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term.trim()},
				success:
					function(data){
						var sugiere = [];

						$.each(data,
							function(i, val){
								sugiere.push( val );
							}
						);
						add(sugiere);
					}
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo').attr("readonly", "readonly");
			$('#descrip').attr("readonly", "readonly");
			$('#descrip').val(ui.item.descrip);
		}
	});
});
</script>
<?php } ?>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->descrip->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->recargo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->recargo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->comivend->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comivend->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
