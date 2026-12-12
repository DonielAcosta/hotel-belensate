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
	$("#egasto").show();
	
	$('#codgasto').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function(req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscamgas'); ?>",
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
			$('#descrip').val(ui.item.descrip);
		}
	});
	
	$('#codprv').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function(req, add){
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
			var tdirec;
			$('#nombre').val(ui.item.nombre);
			$('#rif').val(ui.item.rif);
		}
	});
	
	$("#tipodoc").change(function() {
		var tipo = $("#tipodoc").val();
		
		if(tipo!='FC' && tipo!='RC'){
			$("#egasto").hide();
		}else{
			$("#egasto").show();
		}

		if(tipo!='FC'){

			$.ajax({
			url: "<?php echo site_url('finanzas/egrem/traenum'); ?>",
			dataType: 'json',
			type: 'POST',
			async: false,
			data: {'tipo': tipo},
				success: function(data){
					proxnum = data.proxnum;

					$("#numero").val(proxnum);
				}
					});

		}else {
			$("#numero").val('');
		}
	});
});
</script>
<?php } ?>

<fieldset  style='border: 1px outset #CCA390;border-style: solid;background: #F9ECE6;'>
<table width='100%' cellspacing='1' cellpadding='1'>
	<tr>
		<td style='width:100%;' colspan='2'>
			<table id='titulo' style='background-color:#C39B88;width:100%;border: 1px outset #CCA390;border-style: solid;' cellspacing='3' cellpadding='3'>
				<tr>
					<td style='text-align:center;font-size:8pt;font-weight:bold;color:#FFFFFF;'>REGISTRO GASTOS DOCUMENTOS</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td><img src="../../images/ella_low.png" alt="none" width="180" height="100%"></td>
		<td>
			<table>
				
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;'>
						<table style='width:100%;border: 1px outset #CCA390;border-style: solid;' cellspacing='3' cellpadding='3'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='separa1' style='font-weight:bold;text-align:center;background-color:#E0C3B5;width:100%;border: 1px outset #CCA390;border-style: solid;' >DATOS DE EMPRESA</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->caja->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->caja->output;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->sede->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->sede->output;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->dpto->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->dpto->output;  ?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;'>
						<table style='width:100%;border: 1px outset #CCA390;border-style: solid;' cellspacing='3' cellpadding='3'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='separa1' style='font-weight:bold;text-align:center;background-color:#E0C3B5;width:100%;border: 1px outset #CCA390;border-style: solid;' >DATOS DEL DOCUMENTO</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->codprv->label;  ?></td>
											<td style='width:90px;font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->codprv->output; ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->nombre->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->nombre->output; ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->rif->label;  ?></td>
											<td style='width:90px;font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->rif->output; ?></td>
										</tr>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->tipodoc->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->tipodoc->output; ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->numero->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->numero->output; ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->fecha->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->fecha->output; ?></td>
											
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;' id='egasto'>
					<td  style='width:100%;'>
						<table style='width:100%;border: 1px outset #CCA390;border-style: solid;' cellspacing='3' cellpadding='3'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='separa1' style='font-weight:bold;text-align:center;background-color:#E0C3B5;width:100%;border: 1px outset #CCA390;border-style: solid;' >CONCEPTO DEL GASTO</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->codgasto->label;  ?></td>
											<td style='width:90px;font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->codgasto->output;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->descrip->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->descrip->output;  ?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
					<td  style='width:100%;'>
						<table style='width:100%;border: 1px outset #CCA390;border-style: solid;' cellspacing='3' cellpadding='3'>
							<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
								<td id='separa1' style='font-weight:bold;text-align:center;background-color:#E0C3B5;width:100%;border: 1px outset #CCA390;border-style: solid;' >MONTO Y OBSERVACIONES</td>
							</tr>
							<tr>
								<td  style='width:100%;'>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->monto->label;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'>Observacion</td>
										</tr>
										<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>								
											<td style='width:160px;font-weight:bold;text-align:center;background-color:#F9ECE6;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->monto->output;  ?></td>
											<td style='font-weight:bold;text-align:center;background-color:#E0C3B5;border: 1px outset #CCA390;border-style: solid;'><?php echo $form->observa->output;  ?></td>								
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
