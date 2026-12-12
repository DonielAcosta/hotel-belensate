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

<table style='width:100%;background:#E5E5E5;' >
	<caption style="background:#2E4B77;color:white;font-size:12pt;">Identificacion del Activo</caption>
	<tr><td>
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
				<td class="littletablerowth"><?php echo $form->ficha->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->ficha->output; ?></td>
			</tr>
		</table>
	</td><td style='width:100%;background:#F7F4F4;'>
		<table width='100%'>
			<tr>
				<td class="littletablerowth"><?php echo $form->fcompra->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->fcompra->output; ?></td>
			</tr><tr>
				<td class="littletablerowth"><?php echo $form->ncompra->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->ncompra->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerowth"><?php echo $form->incorpora->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->incorpora->output; ?></td>
			</tr><tr>
				<td class="littletablerowth"><?php echo $form->vidautil->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->vidautil->output; ?> Meses</td>
			</tr>
		</table>
	</td>
	<td>
		<table width='100%'>
			<tr>
				<td class="littletablerowth"><?php echo $form->idgr->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->idgr->output; ?></td>
			<tr></tr>
				<td class="littletablerowth"><?php echo $form->idfami->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->idfami->output; ?></td>
			<tr></tr>
				<td class="littletablerowth"><?php echo $form->ubica->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->ubica->output; ?></td>
			<tr></tr>
				<td class="littletablerowth"><?php echo $form->origen->label;   ?></td>
				<td class="littletablerow"  ><?php echo $form->origen->output;  ?></td>
			</tr>
		</table>
	</td>	
</tr>
</table>

<table width='100%'>
	<caption style="background:#2E4B77;color:white;font-size:12pt;">Valores</caption>
	<tr>
		<td class="littletablerowth">&nbsp;</td>
		<td class="littletablerow"  >&nbsp;</td>
		<td class="littletablerowth">&nbsp;</td>
		<td class="littletablerow"  >&nbsp;</td>
		<td class="littletablerowth"><?php echo $form->udepre->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->udepre->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->costo->label;     ?></td>
		<td class="littletablerow"  ><?php echo $form->costo->output;    ?></td>
		<td class="littletablerowth"><?php echo $form->residual->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->residual->output; ?></td>
		<td class="littletablerowth"><?php echo $form->depacum->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->depacum->output;  ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->costous->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->costous->output; ?></td>
		<td class="littletablerowth"><?php echo $form->valora->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->valora->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->valorl->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->valorl->output;  ?></td>
	</tr>
</table>

<table width='100%'>
	<caption style="background:#2E4B77;color:white;font-size:12pt;">Caracteristicas del Activo</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->serial1->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->serial1->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->matricula->label; ?></td>
		<td class="littletablerow"  ><?php echo $form->matricula->output;?></td>
		<td class="littletablerowth"><?php echo $form->status->label;    ?></td>
		<td class="littletablerow"  ><?php echo $form->status->output;   ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->serial2->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->serial2->output; ?></td>
		<td class="littletablerowth"><?php echo $form->marca->label;    ?></td>
		<td class="littletablerow"  ><?php echo $form->marca->output;   ?></td>
		<td class="littletablerowth"><?php echo $form->metodo->label;    ?></td>
		<td class="littletablerow"  ><?php echo $form->metodo->output;   ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->serial3->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->serial3->output; ?></td>
		<td class="littletablerowth"><?php echo $form->modelo->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->modelo->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->ano->label;      ?></td>
		<td class="littletablerow"  ><?php echo $form->ano->output;     ?></td>
	</tr>
	<tr>
		
	</tr>
</table>

<table width='100%'>
	<tr>
		<td valign='top'>
			<table width='100%' >
				<caption style="background:#2E4B77;color:white;font-size:12pt;">Registro de Inmuebles</caption>
				<tr>
					<td class="littletablerowth"><?php echo $form->oregistro->label;   ?></td>
					<td class="littletablerow" colspan='5' ><?php echo $form->oregistro->output;  ?></td>
				</tr><tr>
					<td class="littletablerowth"><?php echo $form->nregistro->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->nregistro->output; ?></td>
					<td class="littletablerowth"><?php echo $form->tregistro->label;    ?></td>
					<td class="littletablerow"  ><?php echo $form->tregistro->output;   ?></td>
					<td class="littletablerowth"><?php echo $form->pregistro->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->pregistro->output; ?></td>
				</tr>
			</table>
		</td><td>
			<table width='100%'>
				<caption style="background:#2E4B77;color:white;font-size:12pt;">Desincorporaci&oacute;n</caption>
				<tr>
					<td class="littletablerowth"><?php echo $form->retiro->label;  ?></td>
					<td class="littletablerow"  ><?php echo $form->retiro->output; ?></td>
				</tr><tr>
					<td class="littletablerowth"><?php echo $form->motivo->label;  ?></td>
					<td class="littletablerow" colspan='3' ><?php echo $form->motivo->output; ?></td>
				</tr>
			</table>
		</td>
	</tr>
</table>

<?php echo $form_end; ?>
