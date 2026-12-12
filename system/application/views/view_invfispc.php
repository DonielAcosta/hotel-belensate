<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
$form_begin = str_replace('df1','df2',$form_begin);
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">

	$('#codigoc').autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart/N'); ?>",
				type: 'POST',
				dataType: 'json',
				data: {"q":req.term,"alma":$('#envia').val()},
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
			});
		},
		open: function(){
			$('.ui-autocomplete').css('width', '400px');
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo').attr('readonly','readonly');

			$('#codigo').val(ui.item.codigo);
			$('#descrip1').text(ui.item.descrip);
			setTimeout(function(){ $('#codigo').removeAttr('readonly'); }, 1500);
		}
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ){
		return $( "<li>" )
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:12px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Existencia:</td><td style='text-align:right'><b>" + item.existen + "</b></td><td></td></tr></table></a>" )
		.appendTo( ul );
	}

	//$("#sustituir").val("");
	//$("#quitar").val("");
	//$("#agregar").val("");

</script>
<?php }
$value = $form->tablainv->value;
$titulo= 'Almac&eacute;n: <b>'.ucfirst(strtolower($this->datasis->dameval("SELECT ubides FROM caub WHERE ubica ='".substr($value,3,-8)."'"))).'</b> de Fecha: <b>'.dbdate_to_human(substr($value,-8)).'</b>';
?>
<fieldset  style='border: 1px outset #FEB404;background: #FFFFFF;'><?php echo $form->tablainv->output;?>
<table width='100%'>
	<tr>
		<td colspan='8' style='font-size:14px;text-align:center;'><?php echo $titulo; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->codigoc->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigoc->output; ?></td>
		<td class="littletablerowth" colspan='6' ><div id='descrip1'></div></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->sustituir->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->sustituir->output; ?></td>
		<td class="littletablerowth"><?php echo $form->agregar->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->agregar->output; ?></td>
		<td class="littletablerowth"><?php echo $form->quitar->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->quitar->output; ?></td>
		<td class="littletablerowth" style='background: #DFDFDF;'><?php echo $form->ubica->label;  ?></td>
		<td class="littletablerow"   style='background: #DFDFDF;'><?php echo $form->ubica->output; ?></td>
	</tr>
</table>
</fieldset>

<div id='mensaje' style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
<?php
	if(!empty($form->codigoc->value)){
		$mSQL = 'SELECT a.codigo, a.contado, b.descrip, TRIM(b.barras) AS barras FROM `'.$form->tablainv->value.'` a JOIN sinv b ON a.codigo=b.codigo  WHERE a.codigo='.$this->db->escape($form->codigoc->value);
		$reg = $this->datasis->damereg($mSQL);
		echo '<h2>'.$reg['codigo'].' '.$reg['descrip'].'<h2>';
		if(!empty($reg['barras'])){
			echo '<h2>C&oacute;digo de Barras: '.$reg['barras'].'<h2>';
		}
		echo '<h2>Unidades contadas hasta el momento:</h2><br>';
		echo '<h2 style="font-size:28px;text-align:center">'. $reg['contado'].'<h2>';
	}
?>
</div>
<?php echo $form_end; ?>
