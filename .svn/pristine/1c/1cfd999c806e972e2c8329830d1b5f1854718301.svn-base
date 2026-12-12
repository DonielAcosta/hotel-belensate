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
	
});

function btipo(){
	var tipo = $("#tipo").val();

	$.ajax({
		url: "<?php echo site_url('ventas/descu/buscatipo'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo },
		success: function(data){
			$("#descrip").val(data.nombre);
			$("#moneda").val(data.moneda);
		},
	});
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
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->descrip->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->moneda->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->moneda->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->activo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->activo->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
