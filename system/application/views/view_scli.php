<?php
$container_tr=join('&nbsp;', $form->_button_container['TR']);
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	$meco = $form->output;
	$meco = str_replace('class="tablerow"','class="tablerow" style="font-size:20px; align:center;" ',$meco);
	echo $meco."</td><td align='center'>".img('images/borrar.jpg');
else:

$ccampos=$form->detail_fields['sclicuent'];
$campos='<tr id="tr_sclicuent_<#i#>">';
$campos.=' <td class="littletablerow">'.$ccampos['banco']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['itcuenta']['field'].'</td>';
$campos.=' <td class="littletablerow" align="right">'.$ccampos['ittipo']['field'].'</td>';
$campos.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_sclicuent(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($campos);

$ccampos2=$form->detail_fields['sclisucu'];
$campos2='<tr id="tr_sclisucu_<#i#>">';
$campos2.=' <td class="littletablerow">'.$ccampos2['itnombre']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['itdirec']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['itestado']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['itciudad']['field'].'</td>';
$campos2.=' <td class="littletablerow">'.$ccampos2['ittelefono']['field'].'</td>';
$campos2.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_sclisucu(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos2=$form->js_escape($campos2);

$ccampos3=$form->detail_fields['sclicontacto'];
$campos3='<tr id="tr_sclicontacto_<#i#>">';
$campos3.=' <td class="littletablerow">'.$ccampos3['contactot']['field'].'</td>';
$campos3.=' <td class="littletablerow">'.$ccampos3['ittipot']['field'].'</td>';
$campos3.=' <td class="littletablerow" align="right">'.$ccampos3['itttlf']['field'].'</td>';
$campos3.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_contacto(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos3=$form->js_escape($campos3);

$clave = $this->datasis->dameval("SELECT clave FROM scliuser WHERE cliente=?",$form->cliente->value);

echo $script;
echo $form_scripts;
echo "\n<div id='diveditor' style='font-size:'10px;'>\n";
echo $form_begin;
?>
<script>
var sclicuent_cont =<?php echo $form->max_rel_count['sclicuent']; ?>;
var sclisucu_cont  =<?php echo $form->max_rel_count['sclisucu'];  ?>;
var sclicontacto_cont =<?php echo $form->max_rel_count['sclicontacto']; ?>;
$(function(){
	$( "#aplicacion" ).chosen({
		disable_search_threshold: 10,
		no_results_text: "No encontrado!",
		width: "99%"
	});
	$( "#area" ).chosen({
		disable_search_threshold: 10,
		no_results_text: "No encontrado!",
		width: "99%"
	});
});

function estado_change( mun ){
	$.post("<?php echo site_url('ajax/traemunicipio'); ?>",
		{ estado:$("#estado").val() },
		function(data){
			$("#municipio").html(data);
			if ( mun > 0 ){
				$("#municipio").val(mun);
			}
	})
}

function add_sclicuent(){
	var htm = <?php echo $campos; ?>;
	can = sclicuent_cont.toString();
	con = (sclicuent_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__").after(htm);
	$("#itcuenta_"+can).focus();

	sclicuent_cont=sclicuent_cont+1;
}

function add_sclisucu(){
	var htm = <?php echo $campos2; ?>;
	can = sclisucu_cont.toString();
	con = (sclisucu_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL2__").after(htm);

	sclisucu_cont=sclisucu_cont+1;
}

function add_contacto(){
	var htm = <?php echo $campos3; ?>;
	can = sclicontacto_cont.toString();
	con = (sclicontacto_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL3__").after(htm);
	$("#itcontacto_"+can).focus();

	sclicontacto_cont=sclicontacto_cont+1;
}

function del_sclicuent(id){
	id = id.toString();
	$('#tr_sclicuent_'+id).remove();
}

function del_sclisucu(id){
	id = id.toString();
	$('#tr_sclisucu_'+id).remove();
}

function del_sclicontacto(id){
	id = id.toString();
	$('#tr_sclicontacto_'+id).remove();
}

$("#ftp").change(function (){
		ftpclave = $('#ftpclave').val(); 
		if (ftpclave==''){
			$.post("<?php echo site_url('ventas/scli/geneclave') ?>", function(data){
				$('#ftpclave').val(data);
			});
		}
	}
);

$("#web").change(function (){
		clave = $('#clave').val(); 
		if (clave==''){
			$.post("<?php echo site_url('ventas/scli/geneclave') ?>", function(data){
				$('#clave').val(data);
			});
		}
	}
);

</script>

<style>
#maintabcontainer ul { font-size: 9px; }
</style>

<?php if(isset($form->error_string))echo '<div class="alert">'.$form->error_string.'</div>'; ?>
<table border='0' width="100%"  >
	<tr>
		<td>
			<table border='0' width="100%" cellspacing='0' cellpadding='0' >
				<tr>
					<td class="littletableheaderc" width="65" ><?php echo $form->cliente->label;  ?></td>
					<td class="littletablerow"     width="60" ><?php echo $form->cliente->output; ?></td>
					<td class="littletableheaderc" width="40" ><?php echo $form->rifci->label;    ?></td>
					<td class="littletablerow"                ><?php echo $form->rifci->output;   ?></td>
					<td class="littletablerow" align="right"  ><?php echo $form->tiva->label.' '.$form->tiva->output;    ?></td>
				</tr><tr>
					<td class="littletableheaderc"        ><?php echo $form->nombre->label     ?></td>
					<td class="littletablerow" colspan='4'><?php echo $form->nombre->output    ?></td>
				</tr><tr>
					<td class="littletableheaderc"        ><?php echo $form->nomfis->label;    ?></td>
					<td class="littletablerow" colspan='4'><?php echo $form->nomfis->output;   ?></td>
				</tr><tr>
					<td class="littletableheaderc"        ><?php echo $form->contacto->label;  ?></td>
					<td class="littletablerow" colspan='4'><?php echo $form->contacto->output; ?></td>
				</tr>
			</table>
		</td>
		<td valign='top' width='25%'>
			<table border=0 width="100%"  cellspacing='0' cellpadding='0'>
				<tr>
					<td class="littletableheaderc"><?php echo $form->tipo->label;  ?></td>
					<td class="littletablerow"    ><?php echo $form->tipo->output; ?></td>
				</tr><tr>
					<td colspan='2'>
					<fieldset style='border: 1px dotted #8AF8F8;background: #FAFAFF;'>
						<table width= '100%'  cellspacing='0' cellpadding='0'>
							<tr>
								<td class="littletableheaderc"><?php echo $form->estado->label;  ?></td>
								<td class="littletableheaderc"><?php echo $form->estado->output;  ?></td>
							</tr><tr>
								<td class="littletableheaderc"><?php echo $form->municipio->label;  ?></td>
								<td class="littletableheaderc"><?php echo $form->municipio->output; ?></td>
							</tr><tr>
								<td class="littletableheaderc"><?php echo $form->zona->label;  ?></td>
								<td class="littletableheaderc"><?php echo $form->zona->output; ?></td>
							</tr>
						</table>
					</fieldset>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<table width='100%' style='border: 1px dotted #8AF8F8;background: #FFFBE9;'>
	<tr>
		<td class="littletableheaderc" ><?php echo $form->grupo->label;  ?></td>
		<td class="littletablerow"     ><?php echo $form->grupo->output; ?></td>
		<td class="littletableheaderc" ><?php echo $form->socio->label;  ?></td>
		<td class="littletablerow"     ><?php echo $form->socio->output; ?></td>
<?php if (!empty($form->socio->value)) { ?>
		<td class="littletablerow"     ><?php echo $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente='".$form->socio->value."'") ?></td>
<?php }; ?>
	</tr>
</table>

<div id="maintabcontainer">
	<ul>
		<li><a href="#tab1">Direcciones</a></li>
		<li><a href="#tab2">Valores</a></li>
		<li><a href="#tab3">Anexo</a></li>
		<li><a href="#tab4">Cuentas Bancarias</a></li>
		<li><a href="#tab5">Sucursales</a></li>
		<li><a href="#tab6">Informaci&oacute;n Legal</a></li>
		<li><a href="#tab7">Contactos</a></li>
	</ul>
	<div id="tab1">
	<table border='0' width="100%">
	<tr>
		<td valign='top' width='50%'>
			<table border='0' width='100%' cellspacing='0' cellpadding='0'>
				<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>DIRECCI&Oacute;N DE OFICINA</caption>
				<tr>
					<td colspan='2' class="littletablerow"><?php echo $form->dire11->output; ?>&nbsp;</td>
				</tr><tr>
					<td class="littletableheaderc"><?php echo $form->ciudad1->label;   ?></td>
					<td class="littletablerow"    ><?php echo $form->ciudad1->output;  ?>&nbsp;</td>
				</tr>
			</table>
		</td>
		<td valign='top' width='50%'>
			<table border='0'  width='100%' cellspacing='0' cellpadding='0'>
				<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>DIRECCI&Oacute;n DE ENV&Iacute;O</caption>
				<tr>
					<td colspan='2' class="littletablerow"><?php echo $form->dire21->output ?>&nbsp;</td>
				</tr><tr>
					<td class="littletableheaderc"><?php echo $form->ciudad2->label ?></td>
					<td class="littletablerow" style='font-size:11;'><?php echo $form->ciudad2->output ?>&nbsp;</td>
				</tr>
			</table>
		</td>
	</tr>
	</table>
	<br />
	<table style='height: 100%;width: 100%;border: 1px dotted;' cellspacing='0' cellpadding='0' >
	<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>CONTACTO Y REDES SOCIALES</caption>
	<tr>
		<td class="littletableheaderc" width="100"><?php echo $form->telefono->label;  ?></td>
		<td class="littletablerow"               ><?php echo $form->telefono->output; ?></td>
		<td class="littletableheaderc"           ><?php echo $form->url->label;       ?></td>
		<td class="littletablerow" colspan="3"   ><?php echo $form->url->output;      ?></td>
	</tr><tr>
		<td class="littletableheaderc"><?php echo $form->telefon2->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->telefon2->output; ?></td>
		<td class="littletableheaderc"><?php echo $form->fb->label;        ?></td>
		<td class="littletablerow"    ><?php echo $form->fb->output;       ?></td>
		<td class="littletableheaderc"><?php echo $form->pin->label;       ?></td>
		<td class="littletablerow"    ><?php echo $form->pin->output;      ?></td>
	</tr><tr>
		<td class="littletableheaderc"><?php echo $form->email->label;     ?></td>
		<td class="littletablerow"    ><?php echo $form->email->output;    ?></td>
		<td class="littletableheaderc"><?php echo $form->twitter->label;   ?></td>
		<td class="littletablerow"    ><?php echo $form->twitter->output;  ?></td>
		<td class="littletableheaderc"><?php echo $form->mercalib->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->mercalib->output; ?></td>
	</tr>
	<tr>
		<td class="littletableheaderc"><?php echo $form->emailnoti->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->emailnoti->output; ?></td>
		<td class="littletableheaderc"><?php echo $form->telegram->label;   ?></td>
		<td class="littletablerow"    ><?php echo $form->telegram->output;  ?></td>
		<td class="littletableheaderc"></td>
		<td class="littletablerow"    ></td>
	</tr>
	</table>
	<table width="100%" cellspacing='1' cellpadding='1'>
		<tr>
			<td>
				<table width="100%" cellspacing='2' cellpadding='2'>
				<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>ACCESO REMOTO FTP</caption>
				<tr>
					<td class="littletableheaderc"><?php echo $form->ftp->label;  ?></td>
					<td class="littletablerow"    ><?php echo $form->ftp->output; ?></td>
					<td class="littletableheaderc"><?php echo $form->ftpclave->label;  ?></td>
					<td class="littletablerow"    ><?php echo $form->ftpclave->output; ?></td>
				</tr>
				</table>
			</td><td>
				<table width="100%" cellspacing='2' cellpadding='2'>
				<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>ACCESO REMOTO WEB</caption>
				<tr>
					<td class="littletableheaderc"><?php echo $form->web->label;    ?></td>
					<td class="littletablerow"    ><?php echo $form->web->output;   ?></td>
					<td class="littletableheaderc"><?php echo $form->clave->label;  ?></td>
					<td class="littletablerow"    ><?php echo $form->clave->output; ?></td>
					<td class="littletablerow" align="left">(<?php echo $clave; ?>)  </td>
					</td>
				</tr>
				</table>
			</td>
		</tr>
	</table>
	</div>

	<div id="tab2">
	<table style='background:#FFFFFF;width:100%;' cellspacing='0' cellpadding='0'>
	<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>INFORMACI&Oacute;N PARA VENTAS</caption>
	<tr>
		<td class="littletableheaderc"><?php echo $form->vendedor->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->vendedor->output; ?></td>
		<td class="littletableheaderc"><?php echo $form->porvend->label    ?></td>
		<td class="littletablerow"    ><?php echo $form->porvend->output   ?>%</td>
		<td class="littletableheaderc"><?php echo $form->fpago->label;     ?></td>
		<td class="littletablerow"    ><?php echo $form->fpago->output;    ?></td>
	</tr><tr>
		<td class="littletableheaderc"><?php echo $form->cobrador->label  ?></td>
		<td class="littletablerow"    ><?php echo $form->cobrador->output ?></td>
		<td class="littletableheaderc"><?php echo $form->porcobr->label   ?></td>
		<td class="littletablerow"    ><?php echo $form->porcobr->output  ?>%</td>
		<td class="littletableheaderc"><?php echo $form->moneda->label;   ?></td>
		<td class="littletablerow"    ><?php echo $form->moneda->output;  ?></td>
	</tr><tr>
		<td class="littletableheaderc"><?php echo $form->cpfac->label;    ?></td>
		<td class="littletablerow"    ><?php echo $form->cpfac->output;   ?></td>
		<td class="littletableheaderc"><?php echo $form->mmargen->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->mmargen->output; ?>%</td>
		<td class="littletableheaderc"><?php echo $form->visita->label;   ?></td>
		<td class="littletablerow"    ><?php echo $form->visita->output;  ?></td>
	</tr><tr>
		<td class="littletableheaderc"><?php echo $form->sucursal->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->sucursal->output; ?></td>
		<td class="littletableheaderc">&nbsp;</td>
		<td class="littletablerow"    >&nbsp;</td>
		<td class="littletableheaderc"><?php echo $form->aniversario->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->aniversario->output; ?></td>
		</td>
	</tr>
	</table>
	<br>
	<table width="100%" border='0' cellspacing='0' cellpadding='0'>
	<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>INFORMACI&Oacute;N PARA CONTABILIDAD</caption>
	<tr>
		<td class="littletableheaderc">Cuenta Contable</td>
		<td colspan='2' class="littletablerow"    ><?php echo $form->cuenta->output; ?> 
		<?php
		if(!empty($form->cuenta->value)){
			$dbcuenta=$this->db->escape(trim($form->cuenta->value));
			$mSQL = "SELECT descrip FROM cpla WHERE codigo=${dbcuenta} limit 1";
			echo $this->datasis->dameval($mSQL);
		}
		?>
		</td>
	</tr><tr>
		<td class="littletableheaderc">Cuenta Anticipo</td>
		<td class="littletablerow"    ><?php echo $form->canticipo->output; ?>
		<?php
		if(!empty($form->canticipo->value)){
			$dbcanticipo=$this->db->escape(trim($form->canticipo->value));
			$mSQL = "SELECT descrip FROM cpla WHERE codigo=${dbcanticipo} LIMIT 1";
			echo $this->datasis->dameval($mSQL);
		}
		?>
	</tr>
	</table>
	<br>
	<table  width="100%" cellspacing='2' cellpadding='2'>
	<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>CONDICIONES DE VENTAS</caption>
	<tr>
		<td class="littletableheaderc"><?php echo $form->auxiliar->label; ?></td> 
		<td class="littletablerow"    ><?php echo $form->auxiliar->output; ?></td>
		<td class="littletableheaderc"><?php echo $form->pcobroe->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->pcobroe->output; ?></td>
		<td class="littletableheaderc"><?php echo $form->pcobror->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->pcobror->output; ?></td>
	</tr>
	</table>
	</div>
	<div id="tab3">
	<table width= '100%' >
	<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>CLASIFICACION SEGUN LA NATURALEZA DEL CLIENTE</caption>
		<tr>
			<td class="littletablerow"><?php echo $form->aplicacion->label;?>
		</td>
			<td class="littletablerow">
<?php
	$meco = $form->aplicacion->output;
	$meco = str_replace("title"," multiple title",$meco);
	$aapli =  explode(', ',$form->aplicacion->value);
	foreach( $aapli as $valor ){
		$meco = str_replace('value="'.$valor.'"','selected value="'.$valor.'"',$meco);
	}
	echo $meco;
?>
			</td>
		</tr>
		<tr>
			<td class="littletablerow"><?php echo $form->area->label ?></td>
			<td class="littletablerow">
<?php
	$meco2 = $form->area->output;
	$meco2 = str_replace("title"," multiple title",$meco2);
	$aarea =  explode(', ',$form->area->value);
	foreach( $aarea as $valor ){
		$meco2 = str_replace('value="'.$valor.'"','selected value="'.$valor.'"',$meco2);
	}
	echo $meco2;
?>
			</td>
		</tr>

		<tr>
			<td class="littletableheaderc"><?php echo $form->mensaje->label;  ?></td>
			<td class="littletablerow"    ><?php echo $form->mensaje->output; ?></td>
		</tr>
		<tr>
			<td class="littletableheaderc"><?php echo $form->observa->label;  ?></td>
			<td class="littletablerow"    ><?php echo $form->observa->output; ?></td>
		</tr>
	</table>

	<table width= '100%' >
	<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>INFORMACION PARA CLIENTES POR TARIFA PERIODICA</caption>
	<tr>
		<td class="littletableheaderc" width='100'><?php echo $form->tarifa->label;  ?></td>
		<td class="littletablerow"><?php
			echo $form->tarifa->output.$form->tactividad->output;
			echo ' ('.$form->tminimo->output.')';
			?></td>
		<td class="littletableheaderc"><?php echo $form->upago->label;      ?></td>
		<td class="littletablerow"    ><?php echo $form->upago->output;     ?></td>
		<td class="littletableheaderc"><?php echo $form->tarimonto->label;  ?></td>
		<td class="littletablerow"    ><?php echo $form->tarimonto->output; ?></td>
	</tr>
	</table>
	</div>

	<div id="tab4" style='background:#EEFFFF'>
		<table width='100%'>
			<tr id='__PTPL__' style='color:white;font-weight:bold'>
				<td bgcolor='#7098D0' align='center'>Banco</td>
				<td bgcolor='#7098D0' align='center'>Nro. Cuenta</td>
				<td bgcolor='#7098D0' align='center'>Tipo</td>
				<?php if($form->_status!='show'){ ?>
					<td style='background:#7098D0;width:20px;text-align:center'><a href='#' id='addlink' onclick='add_sclicuent()' title='Agregar otra cuenta'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
				<?php } ?>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['sclicuent'];$i++) {
				$it_banco    = "banco_${i}";
				$it_cuenta   = "itcuenta_${i}";
				$it_tipo     = "ittipo_${i}";
			?>
			<tr id='tr_sclicuent_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" ><?php echo $form->$it_banco->output;  ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_cuenta->output; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_tipo->output;   ?></td>
				<?php if($form->_status!='show') {?>
				<td class="littletablerow" style='text-align:center'>
					<a href='#' onclick='del_sclicuent(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>

		</table>
	</div>

	<div id="tab5" style='background:#EEFFFF'>
		<table width='100%'>
			<tr id='__PTPL2__' style='color:white;font-weight:bold'>
				<td bgcolor='#7098D0' align='center'>Nombre</td>
				<td bgcolor='#7098D0' align='center'>Direcci&oacute;n</td>
				<td bgcolor='#7098D0' align='center'>Estado</td>
				<td bgcolor='#7098D0' align='center'>Ciudad</td>
				<td bgcolor='#7098D0' align='center'>Tel&eacute;f.</td>
				<?php if($form->_status!='show'){ ?>
					<td style='background:#7098D0;width:20px;text-align:center'><a href='#' id='addlink' onclick='add_sclisucu()' title='Agregar otra sucursal'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
				<?php } ?>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['sclisucu'];$i++) {
				$it_id       = "itid_${i}";
				$it_nombre   = "itnombre_${i}";
				$it_direc    = "itdirec_${i}";
				$it_estado   = "itestado_${i}";
				$it_ciudad   = "itciudad_${i}";
				$it_telefono = "ittelefono_${i}";
			?>
			<tr id='tr_sclisucu_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" ><?php echo $form->$it_nombre->output.$form->$it_id->output;   ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_direc->output;    ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_estado->output;   ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_ciudad->output;   ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_telefono->output; ?></td>

				<?php if($form->_status!='show') {?>
				<td class="littletablerow" style='text-align:center'>
					<a href='#' onclick='del_sclisucu(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>

		</table>
	</div>

	<div id="tab6">
		<table style="border-collapse:collapse;padding:0px;width:100%;">
			<tr>
				<td>
					<table style='width:100%;background:#FFFFFF;border: 1px solid black;'>
						<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>REGISTRO DE DOCUMENTO CONSTITUTIVO</caption>
						<tr>
							<td valign='top' width='100%'>
								<table border='0' width='100%' cellspacing='0' cellpadding='0'>
									<tr>
										<td class="littletableheaderc"><?php echo $form->registro->label;   ?></td>
										<td colspan='5' class="littletablerow"    ><?php echo $form->registro->output;   ?></td>
									</tr>
									<tr>
										<td class="littletableheaderc"><?php echo $form->r_domicilio->label;   ?></td>
										<td colspan='5' class="littletablerow"    ><?php echo $form->r_domicilio->output;   ?></td>
									</tr>
									<tr>
										<td class="littletableheaderc"><?php echo $form->r_fecha->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->r_fecha->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->r_numero->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->r_numero->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->r_tomo->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->r_tomo->output;   ?></td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td><td>
					<table style='width:100%;border: 1px solid black;'>
						<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>DATOS DE LA &Uacute;LTIMA MODIFICACI&Oacute;N</caption>
						<tr>
							<td valign='top' width='100%'>
								<table border='0' width='100%' cellspacing='0' cellpadding='0'>
									<tr>
										<td class="littletableheaderc"><?php echo $form->ultima->label;   ?></td>
										<td colspan='5' class="littletablerow"    ><?php echo $form->ultima->output;   ?></td>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->u_domicilio->label;   ?></td>
										<td colspan='5' class="littletablerow"    ><?php echo $form->u_domicilio->output;   ?></td>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->u_fecha->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->u_fecha->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->u_numero->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->u_numero->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->u_tomo->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->u_tomo->output;   ?></td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<table border='0' width="100%" style='border: 1px solid black;'>
			<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>REPRESENTANTES LEGALES</caption>
			<tr>
				<td valign='top' width='10%'>
					<table border='0' width='100%' cellspacing='0' cellpadding='0'>
						<tr>
							<td>
								<table border='0' width='100%' cellspacing='0' cellpadding='0'>
									<tr>
										<td class="littletableheaderc"><?php echo $form->repre1->label;   ?></td>
										<td colspan='3' class="littletablerow"    ><?php echo $form->repre1->output;   ?></td>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->repre1_nlad->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre1_nlad->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->repre1_tel->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre1_tel->output;   ?></td>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->repre1_ci->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre1_ci->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->repre1_rif->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre1_rif->output;   ?></td>
									</tr>
									</tr><tr>
										<td class="littletableheaderc"         ><?php echo $form->repre1_mail->label;   ?></td>
										<td colspan='3' class="littletablerow" ><?php echo $form->repre1_mail->output;   ?></td>
									</tr>
								</table>
							</td><td>
								<table border='0' width='100%' cellspacing='0' cellpadding='0'>
									<tr>
										<td class="littletableheaderc"><?php echo $form->repre2->label;   ?></td>
										<td colspan='3' class="littletablerow"    ><?php echo $form->repre2->output;   ?></td>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->repre2_nlad->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre2_nlad->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->repre2_tel->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre2_tel->output;   ?></td>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->repre2_ci->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre2_ci->output;   ?></td>
										<td class="littletableheaderc"><?php echo $form->repre2_rif->label;   ?></td>
										<td class="littletablerow"    ><?php echo $form->repre2_rif->output;   ?></td>
									</tr>
									</tr><tr>
										<td class="littletableheaderc"><?php echo $form->repre2_mail->label;   ?></td>
										<td colspan='3' class="littletablerow"    ><?php echo $form->repre2_mail->output;   ?></td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<table  width="100%" cellspacing='2' cellpadding='2'>
			<caption style='text-align:left;font-size:10px;background:#1F65B1;color:white;'>REGISTROS EN ORGANISMOS OFICIALES</caption>
			<tr>
				<td class="littletableheaderc"><?php echo $form->sada->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->sada->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->sicm->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->sicm->output; ?></td>
			</tr>
		</table>
	</div>
	<div id="tab7" style='background:#EEFFFF'>
		<table width='100%'>
			<tr id='__PTPL3__' style='color:white;font-weight:bold'>
				<td bgcolor='#7098D0' align='center'>Contacto</td>
				<td bgcolor='#7098D0' align='center'>Departamento</td>
				<td bgcolor='#7098D0' align='center'>Telefono</td>
				<?php if($form->_status!='show'){ ?>
					<td style='background:#7098D0;width:20px;text-align:center'><a href='#' id='addlink' onclick='add_contacto()' title='Agregar otro contacto'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agrega otro contacto', 'border'=>'0')); ?></a></td>
				<?php } ?>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['sclicontacto'];$i++) {
				$it_contactot    = "contactot_${i}";
				$it_tipot  = "ittipot_${i}";
				$it_tlf     = "itttlf_${i}";
			?>
			<tr id='tr_sclicontacto_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" ><?php echo $form->$it_contactot->output;  ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_tipot->output; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_tlf->output;   ?></td>
				<?php if($form->_status!='show') {?>
				<td class="littletablerow" style='text-align:center'>
					<a href='#' onclick='del_sclicontacto(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>
		</table>
	</div>
</div>

<?php echo $container_bl.$container_br; ?>
<?php echo $form_end?>
</div>
<?php endif; ?>


<script language="javascript" type="text/javascript">
$("#estado").change(function(){ estado_change(0);    });
</script>
