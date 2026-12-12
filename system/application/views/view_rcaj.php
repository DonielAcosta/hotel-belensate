<?php reset($form->_fields); ?>
<?php if(strlen($form->error_string)>0){ ?>
<div class="ui-state-error ui-corner-all" style="padding: 0pt 0.7em;">
<p><span class="ui-icon ui-icon-alert" style="float: left; margin-right: 0.3em;"></span>
	<?php echo $form->error_string; ?>
</p>
</div>
<?php }
if(!isset($efeadic)){
	$efeadic=2;
}

$monencab = '';
foreach($monedas as $mm){
	$monencab .= '<th class="ui-widget-header" style="width:120px;">'.$mm['descrip'].'</th>';	
}

echo $form->form_open; 
?>
<table align='center' style='width:90%;font-size:14px;'>
	<tr>
		<td valign='top'>
			<table class="ui-widget ui-widget-content ui-corner-all" style='width:100%;font-size:14px;'>
				<tr>
					<th class="ui-widget-header" style='background:green;'>Pagos en efectivo</th><?php echo $monencab; ?>
				</tr>
<?php
				foreach($form->_fields as $obj){
					if( substr($obj->name,0,1)=='S'){
						echo '<td>'.$obj->label.'</td>';
						foreach($monedas as $mm){
							if(substr($obj->name,1,3) == $mm['moneda'])
								echo '<td align="right">'.$obj->output.'</td>';
							else
								echo '<td>&nbsp;</td>';
						}
						echo '</tr>';
					}
				}
?>
			</table>
		</td>
	</tr><tr>
		<td valign='top'>
			<table class="ui-widget ui-widget-content ui-corner-all" style="width:100%;font-size:14px;">
				<tr>
					<th class="ui-widget-header" style='background:#B95208;'>Otras formas de pago</th><?php echo $monencab; ?>
				</tr>
<?php
				foreach($form->_fields as $obj){
					if( substr($obj->name,0,1)=='N'){
						echo '<td>'.$obj->label.'</td>';
						foreach($monedas as $mm){
							if(substr($obj->name,1,3) == $mm['moneda'])
								echo '<td align="right">'.$obj->output.'</td>';
							else
								echo '<td>&nbsp;</td>';
							
						}
						echo '</tr>';
					}
				}
?>
			</table>

			<table class="ui-widget ui-widget-content ui-corner-all" style="width:100%;font-size:14px;">
				<tr>
					<th class="ui-widget-header" style='background:black;'>Resumen global</th><?php echo $monencab; ?>
				</tr>
<?php
				echo '<td style="font-size:18px;">Totales por moneda</td>';
				foreach($monedas as $mm){
					echo '<td style="text-align:right;font-size:18px;"><div id="T'.$mm['moneda'].'">0.00</div></td>';
				}
?>
				<tr>
					<td>&nbsp;</td>
					<td><?php echo $regresa; ?></td>
					<td align="right"><?php
					$attr=array(
						'name' =>'submitform',
						'value'=>'Guardar',
						'class'=>'fg-buttons ui-state-default ui-corner-all');
					echo form_submit($attr);
					?></td>
				</tr>
			</table>
		</td>
	</tr>
</tabla>
<?php echo $form->form_close; ?>
