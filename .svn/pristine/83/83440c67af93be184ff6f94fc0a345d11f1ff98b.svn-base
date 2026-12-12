<?php echo $form_scripts; ?>
<?php echo $form_begin;   ?>
<?php
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

if(isset($form->error_string))echo '<div class="alert">'.$form->error_string.'</div>'; ?>


<script language="javascript" type="text/javascript">
	$('#cliente').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function(req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscascli'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							//$('#sclinombre').val('');
							//$('#sclinombre_val').text('');
						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
						}
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#cliente').attr("readonly", "readonly");
			//$('#sclinombre').val(ui.item.nombre);
			setTimeout(function() {  $("#cliente").removeAttr("readonly"); }, 1500);
		}
	});
</script>


<table style="width:100%;border-collapse:collapse;padding:0px;">
	<tr>
		<td>
			<fieldset style='border: 1px outset #9AC8DA;background: #FFFDFF;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
				<td             class="littletableheaderc"><?php echo $form->proveed->label;  ?></td>
				<td width='130' class="littletablerow"    ><?php echo $form->proveed->output; ?></td>
				<td             class="littletableheaderc"><?php echo $form->rif->label;  ?></td>
				<td             class="littletablerow"    ><?php echo $form->rif->output.'<a href="javascript:consulrif(\'rifci\');" title="Consultar RIF en el SENIAT">'.image('system-search.png','Consultar RIF en el SENIAT',array("border"=>"0")).'</a>'; ?></td>
			</tr><tr>
				<td             class="littletableheaderc"><?php echo $form->nombre->label;  ?></td>
				<td colspan='3' class="littletablerow"    ><?php echo $form->nombre->output; ?></td>
			</tr><tr>
				<td             class="littletableheaderc"><?php echo $form->contacto->label;  ?></td>
				<td colspan='3' class="littletablerow"    ><?php echo $form->contacto->output; ?></td>
			</tr><tr>
				<td             class="littletablerow"><?php echo $form->nomfis->label; ?></td>
				<td colspan='3' class="littletablerow"><?php echo $form->nomfis->output ?></td>
			</tr>
			</table>
			</fieldset>
		</td>
		<td>
			<fieldset style='border: 1px outset #9AC8DA;background: #FFFDFF;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
				<td class="littletableheaderc"><?php echo $form->grupo->label;   ?></td>
				<td colspan="3" class="littletablerow"    ><?php echo $form->grupo->output;  ?></td>
			</tr><tr>
				<td class="littletableheaderc"><?php echo $form->tipo->label;    ?></td>
				<td colspan="3" class="littletablerow"    ><?php echo $form->tipo->output;   ?></td>
			</tr><tr>
				<td class="littletableheaderc"><?php echo $form->fiscal->label;    ?></td>
				<td colspan="3" class="littletablerow"    ><?php echo $form->fiscal->output;   ?></td>
			</tr><tr>
				<td class="littletableheaderc"><?php echo $form->tiva->label;    ?></td>
				<td colspan="3" class="littletablerow"    ><?php echo $form->tiva->output;   ?></td>
			</tr><tr>
				<td class="littletableheaderc"><?php echo $form->url->label;     ?></td>
				<td colspan="3" class="littletablerow"    ><?php echo $form->url->output.'<a href="javascript:iraurl();" title="Abrir sitio Web">'.image('system-search.png','Abrir sitio Web',array("border"=>"0")).'</a>';    ?></td>
			<tr><tr>
				<td class="littletableheaderc"><?php echo $form->codigo->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->codigo->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->dcredito->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->dcredito->output; ?></td>
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
	<tr>
		<td valign='top'>
			<fieldset style='border: 1px outset #9AC8DA;background: #F8FCFF;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
					<td class="littletablerow"><?php echo $form->estado->label; ?>&nbsp;</td>
					<td class="littletablerow"><?php echo $form->estado->output; ?>&nbsp;</td>
			</tr>
				<tr>
					<td class="littletablerow"><?php echo $form->direc1->label; ?>&nbsp;</td>
					<td class="littletablerow"><?php echo $form->direc1->output; ?>&nbsp;</td>
				</tr>
				<tr>
					<td class="littletablerow"><?php echo $form->direc2->label; ?>&nbsp;</td>
					<td class="littletablerow"><?php echo $form->direc2->output; ?>&nbsp;</td>
				</tr>
				<tr>
					<td class="littletableheaderc"><?php echo $form->telefono->label  ?></td>
					<td class="littletablerow"    ><?php echo $form->telefono->output ?></td>
				</tr>
			</table>
			</fieldset>
		</td>
		<td valign='top'>
			<fieldset style='border: 1px outset #9AC8DA;background: #F8FCFF;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;">
				<tr>
					<td class="littletableheaderc"><?php echo $form->email->label  ?> 1</td>
					<td class="littletablerow"    ><?php echo $form->email->output ?></td>
				</tr><tr>
					<td class="littletableheaderc"><?php echo $form->email1->label  ?> 2</td>
					<td class="littletablerow"    ><?php echo $form->email1->output ?></td>
				</tr><tr>
					<td class="littletableheaderc"><?php echo $form->email2->label  ?> 3</td>
					<td class="littletablerow"    ><?php echo $form->email2->output ?></td>
				</tr><tr>
					<td class="littletableheaderc"><?php echo $form->email3->label  ?> 4</td>
					<td class="littletablerow"    ><?php echo $form->email3->output ?></td>
				</tr><tr>
					<td colspan='2'>
						<table><tr>
							<td class="littletableheaderc"><?php echo $form->cliente->label  ?></td>
							<td class="littletablerow"    ><?php echo $form->cliente->output ?></td>
							<td class="littletableheaderc"><?php echo $form->fp->label;  ?></td>
			        		<td class="littletablerow"    ><?php echo $form->fp->output; ?></td>
						</tr></table>
					</td>
				</tr>
			</table>
			</fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBFA;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;" >
				<tr>
					<td class="littletableheaderc">Banco 1</td>
					<td class="littletablerow"><?php echo $form->banco1->output;  ?></td>
					<td class="littletablerow"><?php echo $form->cuenta1->output; ?></td>
				</tr><tr>
					<td class="littletableheaderc">Banco 2</td>
					<td class="littletablerow"><?php echo $form->banco2->output;  ?></td>
					<td class="littletablerow"><?php echo $form->cuenta2->output; ?></td>
				</tr><tr>
					<td class="littletablerow" colspan='2'><?php echo $form->prefpago->label;  ?></td>
					<td class="littletablerow"><?php echo $form->prefpago->output; ?></td>
				</tr>
			</table>
			</fieldset>
		</td><td>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBFA;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;" >
				<tr>
					<td class="littletableheaderc"><?php echo $form->cuenta->label;  ?></td>
					<td colspan="3" class="littletablerow"    ><?php echo $form->cuenta->output; ?>-<?php echo $form->auxiliar->output; ?></td>
				</tr><tr>
					<td class="littletableheaderc"><?php echo $form->canticipo->label; ?></td>
					<td colspan="3" class="littletablerow"><?php echo $form->canticipo->output;?></td>
				<tr><tr>
					<td class="littletableheaderc"><?php echo $form->reteiva->label;  ?></td>
					<td class="littletablerow"    ><?php echo $form->reteiva->output; ?></td>
					<td class="littletableheaderc"><?php echo $form->consigna->label;  ?></td>
					<td class="littletablerow"    ><?php echo $form->consigna->output; ?></td>
				</tr><tr>
					<td colspan='3' class="littletableheaderc"><?php echo $form->ndagrupa->label; ?></td>
					<td class="littletablerow"><?php echo $form->ndagrupa->output;?></td>
				</tr>
			</table>
			</fieldset>
		</td>
		<?php if( $form->_status == 'show') {  ?>
		<?php } ?>
	</tr>
</table>
<?php echo $container_bl.$container_br; ?>
<?php echo $form_end?>
<?php
endif;
?>
