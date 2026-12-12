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
</script>
<?php } ?>


<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->descrip->label;  ?></td>
		<td colspan='3' class="littletablerow"  ><?php echo $form->descrip->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->grupo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->grupo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->iva->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->iva->output; ?></td>
    </tr>
</table>

<table width='100%'>
    <tr>
		<td class="littletablerowth"><?php echo $form->medida->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->medida->output; ?></td>
    </tr>
</table>

<table width='100%'>
    <tr>
		<td class="littletablerowth"><?php echo $form->minimo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->minimo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->ultimo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ultimo->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->maximo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->maximo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->promedio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->promedio->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->existen->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->existen->output; ?></td>
		<td class="littletablerowth"><?php echo $form->gasto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->gasto->output; ?></td>
    </tr>
</table>

<?php echo $form_end; ?>
