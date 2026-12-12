<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

if($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

echo $form_begin;
if($form->_status!='show'){ ?>
<script language="javascript" type="text/javascript">
$(function(){
	$(".inputnum").numeric(".");

	$('#base_val').text(nformat($('#base').val(),2));

	$('#aplicado').keyup(function(){
		var tipo = $('#tipo').val();
		if(tipo=='G'){
			var vloc = Number($(this).val());
			var base = Number($('#base').val());
			var sali = 0;
			if(base>0){
				sali = vloc*100/base;
			}
			$('#porcen').val(roundNumber(sali,3));
		}
	});

	$('#porcen').keyup(function(){
		var vloc = Number($(this).val());
		var base = Number($('#base').val());
		var sali = 0;
		if(base>0){
			sali = base*vloc/100;
		}
		$('#aplicado').val(roundNumber(sali,2));
	});

	$('#porcen').focus(function(){ $(this).select(); });
	$('#aplicado').focus(function(){ $(this).select(); });

	$('#gserserie').autocomplete({
		delay: 600,
		autoFocus: true,
		open: function(){
			$('.ui-autocomplete').css('width', '500px');
		},
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscagser'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#gserserie').val('');
							$('#gsercontrol').val('');
							$('#gsercontrol_val').text('');
							$('#gsernombre').val('');
							$('#gsernombre_val').text('');
							$('#base').val('');
							$('#base_val').text(nformat(0,2));
							$('#aplicado').val('0');
							$('#id_gser').val('');
						}else{
							if(data.length==1){
								$('#gserserie').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
								$('#gserserie').autocomplete('close');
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
			$('#gserserie').attr('readonly', 'readonly');

			$('#gserserie').val(ui.item.value);
			$('#gsercontrol').val(ui.item.nfiscal);
			$('#gsercontrol_val').text(ui.item.nfiscal);
			$('#gsernombre').val(ui.item.nombre);
			$('#gsernombre_val').text(ui.item.nombre);
			$('#base').val(ui.item.totals);
			$('#base_val').text(nformat(ui.item.totals,2));
			$('#id_gser').val(ui.item.id);

			var porcen = Number($('#porcen').val());
			if(isNaN(porcen)){ porcen=100;}
			if(porcen == 0){
				porcen=100;
				$('#porcen').val(porcen);
			}
			porcen = porcen/100;
			$('#aplicado').val(ui.item.totals*porcen);

			setTimeout(function(){ $('#gserserie').removeAttr('readonly'); }, 1500);
		}
	});

	chtipodoc();
});

function chtipodoc(){
	var tipo = $('#tipo').val();
	if(tipo=='G'){
		$('#fsgasto').show();
		$('#porcen').show();
		$('#lporcen').show();
	}else{
		$('#fsgasto').hide();
		$('#porcen').hide();
		$('#lporcen').hide();
		$('#porcen').val('100');
	}
}

function modi(id){
	var url;
	if(id==0){
		url = '<?php echo site_url($this->url.'recargo')."/${id_scst}/create"; ?>';
	}else{
		url = '<?php echo site_url($this->url.'recargo')."/${id_scst}/modify/"; ?>'+id;
	}
	$.post(url, function(data){
		$("#fvehi").html(data);
	});
}

function dele(id){
	var r=confirm("Confirma eliminar el registro?");
	if(r==true){
		var url = '<?php echo site_url($this->url.'recargo')."/${id_scst}/do_delete/"; ?>'+id;
		$.post(url, function(data){
			var json = JSON.parse(data);
			if(json.status=='A'){
				modi(0);
			}else{
				$.prompt(json.mensaje);
			}
		});
	}
}
</script>
<?php } ?>
<fieldset>
	<legend>Compra</legend>
	<table>
		<tr>
			<th><?php echo $form->scstserie->label;   ?></th><td><?php echo $form->scstserie->output;   ?></td>
			<th><?php echo $form->scstcontrol->label; ?></th><td><?php echo $form->scstcontrol->output; ?></td>
		</tr><tr>
			<td colspan='4'><?php echo $form->scstnombre->output.$form->id_scst->output; ?></td>
		</tr>
	</table>
</fieldset>

<p style='text-align:center'>
<b><?php echo $form->tipo->label;  ?></b>
<?php echo $form->tipo->output; ?>
<b><?php echo $form->aplica->label;  ?></b>
<?php echo $form->aplica->output; ?>
</p>

<fieldset id='fsgasto'>
	<legend>Gasto</legend>
	<?php echo '<b>'.$form->gserserie->label.'</b> '.$form->gserserie->output.$form->id_gser->output; ?>
	<b><?php echo $form->base->label;  ?></b> <?php echo $form->base->output; ?>
	<br>&nbsp;
	<?php echo $form->gsercontrol->output; ?>
	<?php echo $form->gsernombre->output;  ?>

</fieldset>

<b><?php echo $form->aplicado->label;  ?></b>
<?php echo $form->aplicado->output; ?>

<b id='lporcen'><?php echo $form->porcen->label;  ?></b>
<?php echo $form->porcen->output; ?>

<!--<?php echo $form->nota->label;  ?>-->
<?php echo $form->nota->output; ?>

<?php echo $form_end; endif; ?>


<?php
if(count($arr_apl)>0){
	$idmodi = $form->get_from_dataobjetct('id');
	echo '<ul style="margin: 15; padding: 0;">';
	if(!empty($idmodi)){
		echo '<li>';
		echo img(array('src'=>'images/agrega4.png'  ,'alt'=>'Agregar registro','title'=>'Agregar registro','style'=>'cursor:pointer','width'=>16,'onclick'=>'modi(0)')).' ';
		echo '<b style="cursor:pointer;color:navy" title="Nuevo registro" onclick="modi(0)">Nuevo</b></li>';
	}
	foreach($arr_apl as $row){
		if($idmodi==$row['id']) continue;
		if($row['tipo']=='G'){
			$title = 'N&uacute;mero: '.addslashes($row['serie']);
		}else{
			$title = 'Estimaci&oacute;n';
		}
		echo '<li>';
		if($row['modi']){
			echo img(array('src'=>'images/editar.png'  ,'alt'=>'Modificar registro','title'=>'Modificar registro','style'=>'cursor:pointer','width'=>16,'onclick'=>'modi('.$row['id'].')')).' ';
			echo img(array('src'=>'images/elimina4.png','alt'=>'Eliminar registro' ,'title'=>'Eliminar registro' ,'style'=>'cursor:pointer','width'=>16,'onclick'=>'dele('.$row['id'].')')).' ';
			//echo ' <b title="Modificar registro" style="cursor:pointer;color:navy" onclick="modi('.$row['id'].')">Modificar</b> ';
		}
		echo '<b title=\''.$title.'\'>'.$row['tipo'].'</b> <b style="color:navy">'.nformat($row['aplicado']).'</b> '.snformat($row['porcen']).'% '.dbdate_to_human($row['fecha']);
		echo '</li>';
	}
	echo '</ul>';
}
?>
