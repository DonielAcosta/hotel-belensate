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
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
		<td class="littletablerowth"><?php echo $form->ubica->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ubica->output; ?></td>
		<td class="littletablerowth"><?php echo $form->origen->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->origen->output; ?></td>
    </tr>
</table>
    
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->cantidad->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->vcantidad->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->salcant->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->salvcant->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->salcantot->label;  ?></td>
    </tr><tr>
		<td class="littletablerow"  ><?php echo $form->cantidad->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->vcantidad->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->salcant->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->salvcant->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->salcantot->output; ?></td>
	</tr>
</table>
    
<table width='100%'>
    <!--tr>
		<td class="littletablerowth"><?php echo $form->monto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->monto->output; ?></td>
    </tr><tr>
		<td class="littletablerowth"><?php echo $form->saldo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->saldo->output; ?></td>
    </tr-->
    <tr>
		<td class="littletablerowth"><?php echo $form->promedio->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->promedio->output; ?></td>
    </tr><tr>
		<td class="littletablerowth"><?php echo $form->promdif->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->promdif->output; ?></td>
    </tr>
    <!--tr>
		<td class="littletablerowth"><?php echo $form->anteri->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->anteri->output; ?></td>
    </tr-->
    <tr>
		<td class="littletablerowth"><?php echo $form->venta->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->venta->output; ?></td>
    </tr><tr>
		<td class="littletablerowth"><?php echo $form->salventa->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->salventa->output; ?></td>
    </tr>
    <!--tr>
		<td class="littletablerowth"><?php echo $form->contado->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->contado->output; ?></td>
    </tr>
    <tr>
		<td class="littletablerowth"><?php echo $form->cunitario->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cunitario->output; ?></td>
    </tr-->
    <tr>
		<td class="littletablerowth"><?php echo $form->ntrans->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ntrans->output; ?></td>
    </tr>
</table>
    
<table width='100%'>
    <tr>
		<td class="littletablerowth"><?php echo $form->centinela->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->centinela->output; ?></td>
    </tr>
</table>

<?php echo $form_end; ?>
