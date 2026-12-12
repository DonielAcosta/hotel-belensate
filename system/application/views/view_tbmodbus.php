<?php
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
</script>
<?php } ?>

<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->tipbus->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipbus->output; ?></td>
		<!-- td class="littletablerowth"><?php echo $form->desbus->label;  ?></td -->
		<td class="littletablerow"  ><?php echo $form->desbus->output; ?></td>

		<td class="littletablerowth"><?php echo $form->pisos->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->pisos->output; ?></td>

		<td class="littletablerowth"><?php echo $form->puestos->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->puestos->output; ?></td>


	</tr>
</table>
</fieldset>
<br>
<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<label>Planta Baja</label>
<table width='100%' cellpadding='0' cellspacing='0'>
	<tr>
<?php
		for( $i=13; $i>=0; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>
	<tr>
<?php
		for( $i=27; $i>=14; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>

	<tr>
		<td colspan='12'>&nbsp;</td>
	</tr>

	<tr>
<?php
		for( $i=41; $i>=28; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>
	<tr>
<?php
		for( $i=55; $i>=42; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>
</table>
</fieldset>
<br>
<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
<label>Planta Alta</label>
<table width='100%' cellpadding='0' cellspacing='0'>
	<tr>
<?php
		for( $i=113; $i>=100; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>
	<tr>
<?php
		for( $i=127; $i>=114; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>

	<tr>
		<td colspan='12'>&nbsp;</td>
	</tr>

	<tr>
<?php
		for( $i=141; $i>=128; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>
	<tr>
<?php
		for( $i=155; $i>=142; $i-- ){
			$objeto="asiento$i";
			echo '<td class="littletablerow"  >'.$form->$objeto->output.'</td>';
		}
?>
	</tr>


</table>
</fieldset>

<?php echo $form_end; ?>
