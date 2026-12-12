<?php
//echo $form_scripts;
echo $form_begin;
$frec = '';
if ( $form->frec->value == 'Q' )
	$frec = 'Quncenal';
elseif ( $form->frec->value == 'S' )
	$frec = 'Semanal';
elseif ( $form->frec->value == 'B' )
	$frec = 'Bi-Semanal';
elseif ( $form->frec->value == 'M' )
	$frec = 'Mensual';


if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>


<?php } ?>
<style type="text/css">#pretabedit tr:hover { background-color: #ffff99; }</style>
<script language="javascript" type="text/javascript">
$(function(){
	$('.inputnum').numeric(".");
	$('.inputnum').focus(function (){ $(this).select(); });
	$('.adva').hide();

	$('#otps').click(function (){
		$('.adva').toggle(1, function () {
			if($('.adva').is(':visible')){
				$('#otps').text('- Vista clasica');
			}else{
				$('#otps').text('+ Vista avanzada');
			}
		});
	});
});
function vista(){

}
</script>
<?php echo $form->id->output; ?>
<fieldset  style='border: 2px outset #DADADA;background: #EAEADA;'>
<table width='100%'>
	<tr>
		<td colspan="4" class="littletablerow" style='font-size:1.5em;' ><?php echo $form->nombre->value; ?></td>
		<td class="littletablerow" style='font-size:1.5em;text-align:right;' >Total: <?php echo nformat($form->total->value); ?></td>
	</tr>
	<tr>
		<td class="littletablerowth" width='50'><?php echo $form->codigo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->codigo->value; ?></td>

		<td class="littletablerowth" width='50'><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo dbdate_to_human($form->fecha->value); ?></td>
		<td class="littletablerowth" align='right'><?php echo $form->frec->label.' '.$frec;  ?></td>
	</tr>
</table>
</fieldset>

<fieldset  style='border: 2px groove #DADADA;background: #FFFDFC;'>
<div style='text-align:right;font-size:0.9em;font-weight:bold;'><span id='otps' style='cursor:pointer'>+ Vista avanzada</span></div>
<table width='100%' id='pretabedit'>
<?php
	//$i = false;
	foreach($arr_concs as $concepto){
		$obj      = 'c'.$concepto;
		$objf     = 'f'.$obj;
		$dbcodigo = $this->db->escape($form->codigo->value);
		$montoa   = $this->datasis->dameval('SELECT '.$obj.' FROM pretab WHERE codigo='.$dbcodigo);
		if(isset($form->$obj->label)){
			echo '<tr>';
			echo '<td class="littletablerowth" style="font-size:0.7em">'.$concepto.'</td>';
			echo '<td class="littletablerowth" title="'.$concepto.'">'.$form->$obj->label.'</td>';
			echo '<td class="littletablerow" style="text-align:right">'.nformat($montoa).'</td>';
			echo '<td class="littletablerow" style="text-align:right">'.$form->$obj->output.'</td>';
			echo '<td class="adva">'.$form->$objf->output.'</td>';
			echo '</tr>';
			//$i= !$i;
		}
	}
?>
</table>
</fieldset>
<?php echo $form_end; ?>
