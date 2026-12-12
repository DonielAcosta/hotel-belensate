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

function scliadd(){
	$.post("<?php echo site_url('ventas/scli/dataeditdialog/create') ?>", function(data){
		$('#scliexp').html(data);
		$('#scliexp').dialog('open');
	});
};

</script>
<?php } ?>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->cliente->label;  ?>
		<?php
		if($form->_status ='create'){ ?>
				<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente')); ?></a>
			<?php } 
			else echo '&nbsp;'; ?>
		</td>
		<td class="littletablerow"  ><?php echo $form->cliente->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow" colspan='3' ><?php echo $form->nombre->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
		<td class="littletablerowth"><?php echo $form->status->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->status->output; ?></td>
	</tr>
</table>
</fieldset>


<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->grupo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->grupo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->marca->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->marca->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->modelo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->modelo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->descrip->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->falla->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->falla->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
