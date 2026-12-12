<style>
.tooltip{position: absolute;color: #FFFFFF;border-radius:5px;font-family: "Lucida Grande", Lucida, Verdana, sans-serif;font-weight: bold;padding: 10px;margin-top: -10px;margin-left: 10px;z-index: 3;display: none;background-color: #B45F04;}
</style>
<?php
//**********************************************************************
//Variable para campos en dolares
$sfacdolar      = 'S'; //$this->datasis->traevalor('SFACDOLARIZADA','(S/N)Muestra modulo de facturacion con campos dolarizados');
$tasadolar      = $this->datasis->tasafechaeu('','oficial');
$decimalesdolar = 2; //$this->datasis->decimalesdolar();
if ($tasadolar == 0 ) $tasadolar == 1; //$sfacdolar;

$monemas = 'USD';
$monesim = '$';
$eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
if ($eurodolar=='S') {
	$monemas = 'EUR';
	$monesim = '€';
}

$decimales = 2; 
$tasa   = $this->datasis->tasafechaeu();
$tasae  = $this->datasis->tasafecha('','','EUR');
$tasap  = $this->datasis->tasafecha('','','COP');
$percep = $this->datasis->dameval('SELECT percepcion FROM tarjeta WHERE percepcion>0 LIMIT 1');
if(empty($percep)) $percep=0;

$totals_d = '';
$totalg_d = '';
$iva_d    = '';
$totalg   = 0;

$container_bl = join('&nbsp;', $form->_button_container['BL']);
$container_br = join('&nbsp;', $form->_button_container['BR']);
$container_tr = join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record' || strlen($form->output)==0):
	echo $form->output;
else:
$campos   = $form->template_details('sitems');
$scampos  = '<tr id="tr_sitems_<#i#>" ondblclick="marcar(this)">';
$scampos .= '<td class="littletablerow" align="left" >'.$campos['codigoa']['field'].'</td>';
$scampos .= '<td class="littletablerow" align="left" >'.$campos['lote']['field'].'</td>';
$scampos .= '<td class="littletablerow" align="left" >'.$campos['desca']['field'].$campos['detalle']['field'].'</td>';
$scampos .= '<td class="littletablerow" align="right">'.$campos['cana']['field'].  '</td>';
$scampos .= '<td class="littletablerow" align="right">'.$campos['preca']['field']. '</td>';
$scampos .= '<td class="littletablerow" align="right">'.$campos['descu']['field']. '</td>';
$scampos .= '<td class="littletablerow" align="right">'.$campos['tota']['field'];
if($sfacdolar=='S') 
	$scampos .='<td class="littletablerow" align="right">'.$campos['imported']['field']. '</td>';
for($o=1;$o<5;$o++){
	$it_obj   = "precio${o}";
	$scampos .= $campos[$it_obj]['field'];
}
$scampos .= $campos['despacha']['field'];
$scampos .= $campos['itiva']['field'];
$scampos .= $campos['sinvtipo']['field'];
$scampos .= $campos['combo']['field'];
$scampos .= $campos['sinvpeso']['field'].'</td>';
$scampos .= $campos['recurso']['field'];
$scampos .= $campos['sinvmodides']['field'];
$scampos .= $campos['sinvclave']['field'];
$scampos .= $campos['sinvmaxven']['field'];
$scampos .= $campos['sinvminven']['field'];
$scampos .= $campos['itbarra']['field'];
$scampos .= '<td class="littletablerow" align="center"><a href="#" id="adel_sitems_<#i#>" onclick="del_sitems(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos   = $form->js_escape($scampos);

$sfpa_campos = $form->template_details('sfpa');

$sfpa_scampos  ='<tr id="tr_sfpa_<#i#>" style=\'vertical-align:top\'>';

$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['tipo']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" align="center">'.$sfpa_campos['moneda']['field'].'</td>';
//$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['requerido']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['montod']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['monto']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['igtf']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['numref']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" align="left" >'.$sfpa_campos['banco']['field'].$sfpa_campos['percep']['field'].'</td>';
//$sfpa_scampos .='<td class="littletablerow" align="right">'.$sfpa_campos['itmonto2']['field'].'</td>';
$sfpa_scampos .='<td class="littletablerow" style=\'text-align:center\'><a href=# onclick="del_sfpa(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$sfpa_campos=$form->js_escape($sfpa_scampos);

$pidescu   = $this->datasis->traevalor('SFACDESCU', 'Aplica Descuentos en facturacion');
$moddias   = $this->datasis->traevalor('SFACMODIAS','Modifica dias de credito en la factura');
$modoiva   = $this->datasis->traevalor('SFACMODOIVA','Modo de IVA, Incluido o Excluido (I/E)');
$cajero    = $this->secu->getcajero();
$bancaj    = empty($cajero);

echo $form_begin;
if($form->_status!='show'){
	$vreduiva = $this->datasis->traevalor('REDUIVA');

	if($vreduiva=='S') $tarlimit= 2000000; else $tarlimit= 0;

	$sfpade = $sfpach="<option value=''>Ninguno</option>";
	$mSQL   = "SELECT cod_banc,nomb_banc FROM tban WHERE cod_banc<>'CAJ'";
	$query  = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$sfpach .= "<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
		$sfpach .= "<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
	}
	$mSQL  = "SELECT codbanc AS cod_banc,CONCAT_WS(' ',TRIM(banco),numcuent) AS nomb_banc FROM banc WHERE tbanco <> 'CAJ' ORDER BY nomb_banc";
	$query = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$sfpade.="<option value='".trim($row->cod_banc)."'>".trim($row->nomb_banc)."</option>";
	}

	$_ivas   = $this->datasis->ivaplica();
	$medione = array();
	$mSQL    = "SELECT TRIM(tipo) AS tipo FROM tarjeta WHERE medioe='N' AND activo='S' AND mostrar='S' ";
	$query   = $this->db->query($mSQL);
	foreach ($query->result() as $row){
		$medione[]=$row->tipo;
	}
?>
<script language="javascript" type="text/javascript">
var sitems_cont=<?php echo $form->max_rel_count['sitems']; ?>;
var sfpa_cont  =<?php echo $form->max_rel_count['sfpa'];?>;
var maxlin     =<?php echo intval($this->datasis->traevalor('MAXLIN')); ?>;
var sclidescu  =0; <?php // Porcentaje de descuento mayor dado en ficha de cliente ?>
var bprevalida =true;

var tasa      = 0;
var adicional = 0;
var reducida  = 0;
var montasa   = 0;
var monadic   = 0;
var monredu   = 0;
var totalg    = 0;
var totalgg   = 0;
var tigtf     = 0;

var ptasa      = <?php echo $_ivas['tasa']; ?>;
var padicional = <?php echo $_ivas['sobretasa']; ?>;
var preducida  = <?php echo $_ivas['redutasa']; ?>;

var mediosne = <?php echo json_encode($medione); ?>;

$(function(){
	$('#nombre_val').bind('mouseover mousemove', function(e){
		var dirr = $('#direc_val').text().trim();
		if(dirr!=''){
			if($('#direc_val').css('display')=='none'){
				$('#direc_val').fadeIn('fast');
			}
			var ldesp = 0;
			var tdesp = 0;
			if($('#fedita').length>0){
				coord = $('#fedita').offset();
				ldesp = coord.left;
				tdesp = coord.top;
			}
			$('#direc_val').css({left: e.pageX-ldesp, top: e.pageY-tdesp});
		}
	}).mouseout(function(e){
		$('#direc_val').fadeOut('fast');
	});

	if($('#sclisucu  option').length>0){
		$('#sclisucu').show();
	}else{
		$('#sclisucu').hide();
	}

	if($("select[id='almacen']").length>0 && $('#almacen option').length==0){
		$('#almacen').css('background-color','red');
		$('#almacen').prop('title','No hay almacen de venta disponible');
	}

	//$('#factura').attr('type', 'hidden');
	var tipod  = $('#tipo_doc').val();
	var manual = $('#manual').val();
	if(manual=='S'){
		$('#fecha').datepicker({dateFormat: 'dd/mm/yy'});
		if(tipod=='F'){
			var ffman = $('#fecha').val();
			if(ffman!=''){
				chfechamanual();
			}
		}
	}

	if(tipod=='D'){
		$.ajax({
			url: "<?php echo site_url('ajax/getivasdev'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'factura': $('#factura').val()},
			success: function(data){
				ptasa      = data.tasa;
				padicional = data.redutasa;
				preducida  = data.sobretasa;
			}
		});
	}

	$('.inputnum').numeric('.');

	totalizar();
	for(var i=0;i < <?php echo $form->max_rel_count['sitems']; ?>;i++){
		ind = i.toString();
		codigoa = $("#codigoa_"+ind).val();
		if(codigoa!=''){
			var combo  = $("#combo_"+ind).val();
			if(combo==''){
				cdropdown(i);
			}
			cdescrip(i);
		}
		autocod(i.toString());
		importe(i);
		buscarep(i.toString(),codigoa,1);
	}
	for(var i=0;i < <?php echo $form->max_rel_count['sfpa']; ?>;i++){
		sfpatipo(i);
		$('#monto_'+i).focus(function (){
			var ttipo = $('#tipo_'+i).val();
			if(ttipo!='RP'){
				fresto(i);
			}
			$(this).select();
			$('#format_monto').text(nformat(Number($(this).val()),2));
		});

		tabsform('#tipo_'+i);
		tabsform('#num_ref_'+i);
		tabsform('#banco_'+i);
		tabsform('#monto_'+i);
		deloptsfpa('#tipo_'+i);
		$('#tipo_'+i).focusout(function (){ $(this).attr('size',0);  });
		$('#banco_'+i).focusout(function (){ $(this).attr('size',0); });
	}

	$('#cod_cli').autocomplete({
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
						$('#nombre').val('');
						$('#nombre_val').text('');

						$('#rifci').val('');
						$('#rifci_val').text('');
						$('#sclitipo').val('1');
						$('#sclitiva').val('');

						$('#direc').val('');
						$('#direc_val').text('');

						$('#descuento').val('0');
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
			$('#cod_cli').attr("readonly", "readonly");

			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text('('+ui.item.tiva+') '+ui.item.nombre);

			$('#rifci').val(ui.item.rifci);
			$('#rifci_val').text(ui.item.rifci);
			$('#sclitiva').val(ui.item.tiva);

			$('#dias').val(ui.item.dias);
			$('#dias_val').text(ui.item.dias);

			$('#cod_cli').val(ui.item.cod_cli);
			if(Number(ui.item.tipo)>4){
				ui.item.tipo=4;
			}
			$('#sclitipo').val(ui.item.tipo);

			<?php
			$uvend = trim($this->secu->getvendedor());
			if(empty($uvend)){
			?>
			if(ui.item.vendedor != ''){
				$('#vd').val(ui.item.vendedor);
			}
			<?php }else{ ?>
			$('#vd').val('<?php echo $uvend; ?>');
			<?php } ?>

			tdirec = 'Dirección: ';
			if(ui.item.direc != ''){
				tdirec = tdirec + ui.item.direc;
			}else{
				tdirec = tdirec + ' - ';
			}

			tdirec = tdirec + ' Teléfono: ';
			if(ui.item.telefono != '' && ui.item.telefono !== null){
				tdirec = tdirec + ui.item.telefono;
			}else{
				tdirec = tdirec + ' - ';
			}

			tdirec = tdirec + ' Ciudad: ';
			if(ui.item.ciudad != ''  && ui.item.ciudad !== null){
				tdirec = tdirec + ui.item.ciudad;
			}else{
				tdirec = tdirec + ' - ';
			}

			$('#direc').val(tdirec);
			$('#direc_val').text(tdirec);

			var manual = $("#manual").val();
			if(manual=='S'){
				$('#descuento').val('0');
			}else{
				$('#descuento').val(ui.item.desc);
			}

			fpaga('-');
			post_modbus_scli();
			setTimeout(function(){  $("#cod_cli").removeAttr("readonly"); }, 1500);
		}
	});

	$('#factura').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasfacdev'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#factura').val('');

							$('#nombre').val('');
							$('#nombre_val').text('');

							$('#rifci').val('');
							$('#rifci_val').text('');

							$('#cod_cli').val('');
							$('#sclitipo').val('1');
							$('#sclitiva').val('');

							$('#direc').val('');
							$('#direc_val').text('');

							<?php if($vreduiva=='S'){ ?>
								$('#reduiva').val('0');
								$('#reduiva_val').text('0');
							<?php } ?>

							truncate();
						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			if($('#fac_tip').css('display')!='none'){
				$('#fac_tip').fadeOut('fast');
			}

			$('#factura').attr("readonly", "readonly");
			$('#factura').val(ui.item.value);

			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text('('+ui.item.tiva+') '+ui.item.nombre);

			$('#rifci').val(ui.item.rifci);
			$('#rifci_val').text(ui.item.rifci);
			$('#sclitiva').val(ui.item.tiva);

			$('#cod_cli').val(ui.item.cod_cli);
			$('#sclitipo').val(ui.item.tipo);

			$('#direc').val(ui.item.direc);
			$('#direc_val').text(ui.item.direc);

			$('#vd').val(ui.item.vd);

			$('#almacen').val(ui.item.almacen);

			$('#descuento').val('0');

			<?php if($vreduiva=='S'){ ?>
				$('#reduiva').val(ui.item.reduiva);
				$('#reduiva_val').text(snformat(ui.item.reduiva,2));
			<?php } ?>

			truncate();
			$("#tipo_doc").val('D');
			$.ajax({
				url: "<?php echo site_url('ajax/buscasinvdev'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {"q":ui.item.value},
				success: function(data){
						$.each(data,
							function(id, val){
								add_sitems();
								$('#codigoa_'+id).val(val.codigo);
								$('#lote_'+id).val(0);
								$('#detalle_'+id).val(val.detalle);
								$('#desca_'+id).val(val.descrip);
								$('#preca_'+id).val(val.preca);
								$('#descu_'+id).val(0);
								$('#precio1_'+id).val(val.base1);
								$('#precio2_'+id).val(val.base2);
								$('#precio3_'+id).val(val.base3);
								$('#precio4_'+id).val(val.base4);
								$('#itiva_'+id).val(val.iva);
								$('#sinvtipo_'+id).val(val.tipo);
								$('#sinvpeso_'+id).val(val.peso);
								$('#pond_'+id).val(val.pond);
								$('#ultimo_'+id).val(val.ultimo);
								$('#cana_'+id).val(val.cana);
								$('#sinvmodides_'+id).val(val.modides);
								$('#sinvclave_'+id).val(val.clave);
								$('#lote_'+id).val(val.lote);
								$('#flote_'+id).val(val.flote);
								$('#sinvmaxven_'+id).val('0');
								$('#sinvminven_'+id).val('0');
								post_modbus_sinv(id);
							}
						);
					},
			});

			$.ajax({
				url: "<?php echo site_url('ajax/buscasfpadev'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {"q":ui.item.value},
				success: function(data){
						$.each(data,
							function(id, val){
								add_sfpa();
								$('#tipo_'+id).val(val.tipo);
								$('#num_ref_'+id).val(val.num_ref);
								$('#banco_'+id).val(val.banco);
								$('#monto_'+id).val(val.monto);
							}
						);
						falta=faltante();
						if(falta>0.0099){
							can=add_sfpa();
							$('#tipo_'+can).val('');
						}
					},
			});

			$.ajax({
				url: "<?php echo site_url('ajax/getivas'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'femision': ui.item.fecha},
				success: function(data){
					ptasa      = data.tasa;
					padicional = data.redutasa;
					preducida  = data.sobretasa;
				},
			});

			setTimeout(function(){ $("#factura").removeAttr("readonly"); }, 1500);
			tleyen();
		}
	});

	$('input[name^="cana_"]').keypress(function(e) {
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key == 13){
		    add_sitems();
			return false;
		}
	});

	$('input[name^="codigoa_"]').keypress(function(e) {
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key == 13){
			return false;
		}
	});

	$("input[name='referen']:radio").keypress(function(e){
		var radios = $("input[name='referen']:radio");
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key==112 || key==80){ //Pendiente
			e.preventDefault();
			radios.filter('[value=P]').prop('checked', true);
			radios.filter('[value=P]').focus();
			radios.filter('[value=P]').click();
		}else if(key==99 || key==67){ //Credito
			e.preventDefault();
			radios.filter('[value=C]').prop('checked', true);
			radios.filter('[value=C]').focus();
			radios.filter('[value=C]').click();
		}<?php if(!$bancaj){ ?>else if(key==101 || key==69){ //Efectivo
			e.preventDefault();
			radios.filter('[value=E]').prop('checked', true);
			radios.filter('[value=E]').focus();
			radios.filter('[value=E]').click();
		}else if(key==109 || key==77){ //Mixto
			e.preventDefault();
			radios.filter('[value=M]').prop('checked', true);
			radios.filter('[value=M]').focus();
			radios.filter('[value=M]').click();
		}<?php } ?>else if(key==27){
			e.preventDefault();
			$("#cod_cli").focus();
			$("#cod_cli").select();
		}else if(key==13){
			e.preventDefault();
			var fp = $("input[name='referen']:radio:checked").val();
			if(fp=='C' || fp=='P'){
				findoc();
			}
		}
	});

	//chreferen();
	totalizar();
	fpaga('C');
	$('#cod_cli').focus();
	//$("#scliexp").dialog({ autoOpen: false, height: 420, width: 400, modal: true });

<?php
	if(isset($form->error_string)){
		if(!empty($form->error_string)){
			$mensaje = preg_replace("/\r|\n/",'',$form->error_string);
			$mensaje = str_replace('<p>','',$mensaje);
			$mensaje = str_replace('</p>','<br />',$mensaje);
			$mensaje = str_replace('"','',$mensaje);
?>
			$.prompt("<div id='_errshow' style='max-height: 150px;overflow-y: scroll; overflow-x: hidden;'><?php echo $mensaje; ?></div>", {
				title: '<span style=\'color:red;\'>Advertencias</span>',
				buttons: { 'Continuar': true },
				loaded: function(e){
						var h = $('#_errshow').height();
						if(h < 150){
							$('#_errshow').css('overflow-y','hidden');
						}
					},
				submit: function(e,v,m,f){
					return true;
				},
				focus: 0,
				defaultButton: 0
			});
<?php
		}else{
			echo 'saldoven();';
		}
	}else{
		echo 'saldoven();';
	}
?>

	$('#cod_cli').keypress(function(e) {
		if(e.keyCode == 13) {
		    $('input[name^="codigoa_"]').first().focus();
			return false;
		}
	});

	$('#tipo_doc_val').css('font-size'  ,'1.5em');
	$('#tipo_doc_val').css('font-weight','bold');
	tleyen();
	adddelmov("a[id^='adel_sitems_']",'sitems');
	adddelmov("a[id^='adel_sfpa_']"  ,'sfpa');

	$('#ditems01').keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		var focused = $(':focus');
		if(key==27 && focused.length>0){ //escape
			var nom=focused.prop('id');
			if(!nom.startsWith('adel_sitems_')){
				pos=nom.lastIndexOf('_');
				if(pos>0){
					ind = nom.substring(pos+1);
					$('#adel_sitems_'+ind).focus();
				}
			}
		}
	});


	$('#formapago').keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		var focused = $(':focus');

		if(key==27 && focused.length>0){ //escape
			var nom=focused.prop('id');
			if(!nom.startsWith('adel_sfpa_')){
				pos=nom.lastIndexOf('_');
				if(pos>0){
					ind = nom.substring(pos+1);
					$('#adel_sfpa_'+ind).focus();
				}
			}
		}
	});

	$('#pagacon').keydown(function (e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key==27){
			e.preventDefault();
			$("input[name='referen']:radio:checked").focus();
		}else if(key==13){
			e.preventDefault();
			var vuelto = roundNumber($('#pagacon').val()-$('#totalg').val(),2);
			if(vuelto>=0){
				findoc();
			}
		}
	});

	$('#pagacond').keydown(function (e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		if(key==27){
			e.preventDefault();
			$("input[name='referen']:radio:checked").focus();
		}else if(key==13){
			e.preventDefault();
			var vuelto = roundNumber($('#pagacon').val()-$('#totalg').val(),2);
			if(vuelto>=0){
				findoc();
			}
		}
	});

	<?php if($bancaj){ ?>
		var titleref = 'Debe tener un cajero asignado para esta habilitar esta opción';
		$("input[name='referen']:radio").filter("[value='M']").attr('disabled', 'disabled').prop('title', titleref);
		$("input[name='referen']:radio").filter("[value='E']").attr('disabled', 'disabled').prop('title', titleref);
		$("label[for='referenm']").css("color","#E4E4E4").prop('title', titleref);
		$("label[for='referene']").css("color","#E4E4E4").prop('title', titleref);
	<?php } ?>


});

function chfechamanual(){
	var tipo = $("#tipo_doc").val();
	if(tipo=='F'){
		$.ajax({
			url: "<?php echo site_url('ajax/getivas'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'femision': $('#fecha').val()},
			success: function(data){
				var aptasa      = ptasa     ;
				var apadicional = padicional;
				var apreducida  = preducida ;

				ptasa      = data.tasa;
				padicional = data.redutasa;
				preducida  = data.sobretasa;

				if(ptasa != aptasa  || padicional != apadicional || preducida != apreducida){
					var arr=$('input[name^="itiva_"]');
					$.each(arr, function(){
						nom=this.name
						pos=this.name.lastIndexOf('_');
						if(pos>0){
							var viva = Number(this.value);
							if(viva>0){
								if(viva==aptasa){
									this.value=ptasa;
								}else if(viva==apreducida){
									this.value=preducida;
								}else if(viva==apadicional){
									this.value=padicional;
								}
								ind = this.name.substring(pos+1);
								importe(ind);
							}
						}
					});
				}
			}
		});
	}
}

function montochan(ind){
	$('#format_monto').text(nformat(Number($("#monto_"+ind).val()),2));
}

function deloptsfpa(selector){
	$(selector+" option[value='FD']").remove();
}

function findoc(){
	if(typeof eodoc == 'function'){
		eodoc();
	}else{
		$('#cod_cli').focus();
	}
}

function tabsform(selector){
	$(selector).keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		var inputs = $(this).closest("form").find(":input:visible:not(:checkbox):not(:button)");
		var nom = this.name;
		if(key == 13){
			e.preventDefault();
			var val = $(this).val();
			if(nom.startsWith('tipo_') && (val=='EF' || val=='' || val=='RP')){
				pos=nom.lastIndexOf('_');
				if(pos>0){
					ind = nom.substring(pos+1);
					$('#monto_'+ind).focus();
					$('#monto_'+ind).select();
				}
			}else if(nom.startsWith('monto_')){
				var resta = faltante();
				if(resta > 0){
					add_sfpa();
				}else{
					findoc();
				}
			}else{
				var ind = inputs.index(this)+1;
				inputs.eq(ind).focus();
			}
		}

		if((nom.startsWith('tipo_') || nom.startsWith('banco_')) && (key==38 || key==40)){
			$(this).attr('size',8);
		}
	});

}

function adddelmov(selector,lugar){
	$(selector).keydown(function(e){
		var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
		var tas = $("a[id^='adel_"+lugar+"_\']");
		if(key==38){       //arriba
			e.preventDefault();
			var ind = tas.index(this)-1;
			tas.eq(ind).focus();
		}else if(key==40){ //Abajo
			e.preventDefault();
			var ind = tas.index(this)+1;
			tas.eq(ind).focus();
		}else if(key==13){
			e.preventDefault();
			nom=this.id;
			pos=nom.lastIndexOf('_');
			if(pos>0){
				ind = nom.substring(pos+1);
				if(lugar=='sitems'){
					$("#codigoa_"+ind).focus();
					$("#codigoa_"+ind).select();
				}else{
					$("#tipo_"+ind).focus();
					$("#tipo_"+ind).select();
				}
			}
		}else if(key==46){ //sup
			e.preventDefault();
			$(this).click();
		}else if(key==27){
			e.preventDefault();
			$("input[name='referen']:radio:checked").focus();
		}
	});
}

function tleyen(){
	var tipo = $("#tipo_doc").val();
	if(tipo=='D'){
		$("#tipo_doc_val").html("<span style='color:darkred'>Dev.</span>");
		$("#tipo_doc_val").attr('title','Devolución');
		$("#titlepag").css('background','darkred');
		$("#titlesfpa").css('background','darkred');
		$("#__INPL__ .littletableheaderdet").css('background','darkred');
		$("#fpefectivo .littletableheaderdet").css('background','darkred');
		//$("#__ITPL__sfpa .littletableheaderdet").css('background','darkred');
	}else{
		$("#tipo_doc_val").html("<span style='color:#0B3861'>F</span>");
		$("#tipo_doc_val").attr('title','Facturación');
		$("#titlepag").css('background','#0B3861');
		$("#titlesfpa").css('background','#0B3861');
		$("#__INPL__ .littletableheaderdet").css('background','#0B3861');
		$("#fpefectivo .littletableheaderdet").css('background','#0B3861');
		//$("#__ITPL__sfpa .littletableheaderdet").css('background','#0B3861');
	}
}


function canachan(i){
	var clave  = $('#sinvclave_'+i).val();
	var cana   = Number($('#cana_'+i).val());
	var ncana  = cana;

	if(clave.match(/^VX[0-9\.]+$/)){
		var factor = Number(clave.replace(/^VX0*/g,""));
		if(cana>0){
			if(factor>1){
				if(cana%factor!==0){
					 ncana= Math.ceil(cana/factor)*factor;
				}
			}
		}
	}

	if(ncana!=cana){
		$('#cana_'+i).val(ncana);
		cana = ncana;
	}

	importe(i);
}


function prevalidajax(){
	var arr = $("[data-valida*='false']");
	arr.css('border','');
	arr.attr('data-valida','');
	arr.prop('title','');

	$.ajax({
		type: 'POST',
		dataType: 'json',
		async: false,
		url: "<?php echo site_url($this->url.'chprevcob') ?>",
		data: $('#df1').serialize(),
		success: function(r,s,x){
			if(r.status=='B'){
				var tmsj = '';
				var ffoc = '';
				$.each(r.errors, function(field, msj){
					if(ffoc==''){
						ffoc=field;
					}
					tmsj = tmsj+msj+'<br />';
					hmsj = $('<div />').html(msj).text();
					$('#'+field).css('border','2px solid #FF3300');
					$('#'+field).prop('title',hmsj);
					$('#'+field).attr('data-valida','false');
				});
				fpaga('-');

				$.prompt("<div id='_errshow' style='max-height: 150px;overflow-y: scroll; overflow-x: hidden;'>"+tmsj+"</div>", {
					title: '<span style=\'color:red;\'>Advertencias</span>',
					buttons: { 'Continuar': true },
					loaded: function(e){
							var h = $('#_errshow').height();
							if(h<150){
								$('#_errshow').css('overflow-y','hidden');
							}
						},
					submit: function(e,v,m,f){
						$('#'+ffoc).focus();
						$('#'+ffoc).select();
						return true;
					},
					focus: 0,
					defaultButton: 0
				});

			}
		}
	});
}

function prevalida(){
	bprevalida = true;
	var tipo = $("#tipo_doc").val();
	if(tipo!='D'){
		var arr=$('input[id^="cana_"]');
		$.each(arr, function() {
			cana=Number(this.value);
			nom=this.name
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				if(this.value!=''){
					i = Number(this.name.substring(pos+1));
					if(i >= 0){
						minven = Number($('#sinvminven_'+i).val());
						maxven = Number($('#sinvmaxven_'+i).val());
						if(minven>0 && cana<minven){
							$(this).css('background-color','red');
							$(this).prop('title','Cantidad por debajo del mínimo de venta ('+snformat(minven,2)+')');
							$(this).attr('data-valida','false');
							bprevalida = false;
						}

						if(maxven>0 && cana>maxven){
							$(this).css('background-color','red');
							$(this).prop('title','Cantidad por encima del máximo de venta ('+snformat(maxven,2)+')');
							$(this).attr('data-valida','false');
							bprevalida = false;
						}

						if(bprevalida){
							$(this).css('background-color','');
							$(this).attr('data-valida','');
							$(this).prop('title','');
						}
					}
				}
			}
		});
	}

}

function buscarep(id,codigo,cascada){
	codigo=codigo.trim();
	$('#tr_sitems_'+id).css("background-color", "transparent");
	var arr=$('input[name^="codigoa_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			if(this.value!=''){
				ind     = this.name.substring(pos+1);
				if(ind!=id){
					var nind=Number(ind);
					var nid =Number(id);
					if(cascada){
						if(nind>nid){
							return true;
						}
					}

					itcodigo= this.value.trim();
					if(itcodigo==codigo){
						$('#codigoa_'+ind).focus();
						$('#codigoa_'+ind).select();
						$('#tr_sitems_'+id).css("background-color", "#FFFF28");
					}
				}
			}
		}
	});
}

function itdevolver(numero){
	truncate();
	$('#tipo_doc').val('D');

	$('input[name="referen"]:radio').each(function(){
		if($(this).val() == 'M'){
			$(this).attr('checked','checked');
		}else{
			$(this).removeAttr('checked');
		}
	});

	$.ajax({
		url: "<?php echo site_url('ajax/buscasfacdev'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {"q":numero},
		success: function(data){
			val=data[0];
			$('#factura').val(val.value);
			$('#nombre').val(val.nombre);
			$('#nombre_val').text('('+val.tiva+') '+val.nombre);
			$('#rifci').val(val.rifci);
			$('#rifci_val').text(val.rifci);
			$('#sclitiva').val(val.tiva);
			$('#cod_cli').val(val.cod_cli);
			$('#sclitipo').val(val.tipo);
			$('#direc').val(val.direc);
			$('#direc_val').text(val.direc);
			$('#vd').val(val.vd);
			$('#almacen').val(val.almacen);
			$('#descuento').val('0');
			<?php if($vreduiva=='S'){ ?>
				$('#reduiva').val(val.reduiva);
				$('#reduiva_val').text(snformat(val.reduiva,2));
			<?php } ?>

			$.ajax({
				url: "<?php echo site_url('ajax/getivas'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'femision': val.fecha},
				success: function(data){
					ptasa      = data.tasa;
					padicional = data.redutasa;
					preducida  = data.sobretasa;
				},
			});
		},
	});

	$.ajax({
		url: "<?php echo site_url('ajax/buscasinvdev'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {"q":numero},
		success: function(data){
				$.each(data,
					function(id, val){
						add_sitems();
						$('#codigoa_'+id).val(val.codigo);
						$('#detalle_'+id).val(val.detalle);
						$('#desca_'+id).val(val.descrip);
						$('#preca_'+id).val(val.preca);
						$('#descu_'+id).val(0);
						$('#precio1_'+id).val(val.base1);
						$('#precio2_'+id).val(val.base2);
						$('#precio3_'+id).val(val.base3);
						$('#precio4_'+id).val(val.base4);
						$('#itiva_'+id).val(val.iva);
						$('#sinvtipo_'+id).val(val.tipo);
						$('#sinvpeso_'+id).val(val.peso);
						$('#pond_'+id).val(val.pond);
						$('#ultimo_'+id).val(val.ultimo);
						$('#cana_'+id).val(val.cana);
						$('#sinvmodides_'+id).val(val.modides);
						$('#sinvclave_'+id).val(val.clave);
						$('#lote_'+id).val(val.lote);
						$('#flote_'+id).val(val.flote);
						$('#sinvmaxven_'+id).val('0');
						$('#sinvminven_'+id).val('0');
						post_modbus_sinv(id);
					}
				);
			},
	});

	$.ajax({
		url: "<?php echo site_url('ajax/buscasfpadev'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {"q":numero},
		success: function(data){
				$.each(data,
					function(id, val){
						add_sfpa();
						$('#tipo_'+id).val(val.tipo);
						$('#num_ref_'+id).val(val.num_ref);
						$('#banco_'+id).val(val.banco);
						$('#monto_'+id).val(val.monto);
					}
				);
				falta=faltante();
				if(falta>0.0099){
					can=add_sfpa();
					$('#tipo_'+can).val('');
				}
			},
	});

	setTimeout(function() {  $("#factura").removeAttr("readonly"); }, 1500);
	tleyen();
}

function marcar(obj){
	var color = $(obj).css("background-color");
	if(color=='transparent'){
		$(obj).css("background-color", "#FFFF28");
	}else{
		$(obj).css("background-color", 'transparent');
	}
}

function aplicadesc(){
	var descu = Number($('#descuento').val());
	return descu;
}

function scliadd(){
<?php if($_modifica){ ?>
	$.post("<?php echo site_url('ventas/scli/dataeditdialog/create') ?>", function(data){
		$('#scliexp').html(data);
		$('#scliexp').dialog('open');
	});
<?php }else{ ?>
		alert("En modo de no modificar");
<?php } ?>
};

function limpiavacio(){
	//Limpia sitems
	var arr=$('input[name^="codigoa_"]');
	if(arr.length > 0){
		$.each(arr, function() {
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				ind = this.name.substring(pos+1);
				if(this.value==''){
					del_sitems(parseInt(ind));
				}
			}
		});
	}

	//Limpia formas de pago
	var vfpagos=$('input[id^="monto_"]');
	if(vfpagos.length > 0){
		$.each(vfpagos, function() {
			nom = this.name;
			pos = this.name.lastIndexOf('_');
			if(pos>0){
				pago  = Number($(this).val());
				if(pago<=0){
					ind = this.name.substring(pos+1);
					del_sfpa(parseInt(ind));
				}
			}
		});
	}
}

function truncate(){
	$('tr[id^="tr_sitems_"]').remove();
	$('tr[id^="tr_sfpa_"]').remove();
	sitems_cont=sfpa_cont=0;
}

function importe(id){
	var ind      = id.toString();
	var cana     = Number($("#cana_"+ind).val());
	var preca    = Number($("#preca_"+ind).val());
	var iimporte = roundNumber(cana*preca,2);
	var itdescu  = Number($('#descu_'+ind).val());
	var importedolar=0;
/*console.log('importe() ');*/
	if(itdescu > 0){
		iimporte = roundNumber(iimporte*(100-itdescu)/100,2);
	}

	$("#tota_"+ind).val(iimporte);
<?php if ($modoiva == 'E'){ ?>
	$("#tota_"+ind+"_val").text(nformat(iimporte,2));
	importedolar = iimporte;
<?php } else { ?>
	var itiva   = Number($('#itiva_'+ind).val());
	$("#tota_"+ind+"_val").text(nformat(iimporte*(1+(itiva/100)),2));
	importedolar = iimporte*(1+(itiva/100));
<?php } ?>

	var importe_d  = 0;
	var importebs  = importedolar;
	var tasadolar  = <?php echo $tasadolar; ?>;
	var decimales  = <?php echo $decimalesdolar; ?>;
		
	importe_d = nformat(importebs/tasadolar,decimales);
	$("#imported_"+ind+"_val").text(importe_d);
	$("#imported_"+ind+"_val").css('color','#008000');
	$("#imported_"+ind+"_val").css({"font-weight": "bold"});
	totalizar();
}

function fresto(can){
	var val = $('#monto_'+can).val();
	var fal = 0;
	if(!isNaN(val)){
		fal =faltante();
		$('#monto_'+can).val(roundNumber(fal,2));
		$('#monto_'+can).select();
	}
/*console.log('fresto() ');*/
}

//Totaliza el monto por pagar
function apagar(){
	var pago   = 0;
	var igtf   = 0;
	var moneda = '';
	var ind    = 0;
	var monto  = 0;
	var tmonto = 0;
	var i
	$.each($('input[id^="monto_"]'), function() {
		pos = this.id.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
		    monto  = Number($(this).val());
		    if(isNaN(monto)){ monto=0;}
			tmonto += monto;
		}
	});
	$('#format_totali').text(nformat(totalgg+tigtf,2));
	pago = tmonto; //roundNumber(pago,2);
/*console.log('apagar() pago='+pago+' IGTF='+tigtf);*/
	return pago;
}

//Determina lo que falta por pagar
function faltante(p){
	var totalg = 0;
	var paga   = 0;
	var resto  = 0;
	var monto  = 0;
	var igtf   = 0;
	var pos    = 0;
	var ind    = 0;
	calcuigtf();
	
	totalg = roundNumber(totalgg+tigtf,2); 
	paga   = apagar();
	paga   = roundNumber(paga,2);
	resto  = roundNumber(totalg-paga,2);
	if ( p > 0){  //Ajusta le resto
		resto = roundNumber(resto*(100+p)/100,2)
	}
	/*console.log('faltante() totalgg='+totalgg+' totalg:'+totalg+' tigtf='+tigtf+' paga:'+paga+' resto:'+resto);*/
	return resto;
}

function calcuigtf(){
	var arr = $('input[name^="monto_"]');
	var p   = 0;
	var i   = 0;
	tigtf = 0;
	$.each(arr, function() {
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind    = this.name.substring(pos+1);
			monto  = $("#monto_"+ind).val();
			if ( isNaN(monto) )
				{monto = 0;}
			else
				{monto = Number(monto);}
				
			p = $("#percep_"+ind).val();
			if ( isNaN(p) )
				{p = 0;}
			else
				{p = Number(p);}

			tigtf  += caligtf( monto, p);
		}
	});
	tigtf = roundNumber(tigtf,2);
/*console.log('calcuigtf() tigtf='+tigtf);*/
	return tigtf;
}


// Totalizar
function totalizar(){
/*console.log('totalizar() ');*/
	var iva     = 0;
	var itiva   = 0;
	var itpeso  = 0;
	var totals  = 0;
	var importe = 0;
	var peso    = 0;
	var cana    = 0;
	var descui  = 0;
	var tsitems = 0;
	var descu   = aplicadesc()/100;
	var piva    = 0;

	// Descuentos escalados
	var descu1 = Number($('#descu1').val());
	var descu2 = Number($('#descu2').val());
	var descu3 = Number($('#descu3').val());
	var descuento = 0; //monto del descuento

	// Para los dolares
	var descuentod = 0;
	var totalsd    = 0;
	var ivad       = 0;
	var totalgd    = 0;
	var tasadolar  = <?php echo $tasadolar ?>;
	var decimales  = <?php echo $decimalesdolar; ?>;

	tasa = adicional = reducida = 0;
	montasa = monadic = monredu = 0;

	var arr=$('input[name^="tota_"]');
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($('#cana_'+ind).val());
			itiva   = Number($('#itiva_'+ind).val());
			itpeso  = Number($('#sinvpeso_'+ind).val());
			itpreca = Number($('#preca_'+ind).val());
			importe = Number(this.value);
			iimporte= roundNumber(cana*itpreca,2);
			descui  = Number($('#descu_'+ind).val());

			if(!isNaN(itpreca)){
				if(descu>0){
					nimporte  = roundNumber(importe*(1-descu),4);
					descuento = descuento+(importe-nimporte);
					importe   = roundNumber(nimporte,4);
				}
				if(descui>0){
					nimporte  = roundNumber(itpreca*(100-descui)*cana/100,4);
					importe   = roundNumber(nimporte,2);
				}
				if(descu1 > 0){
					nimporte  = roundNumber(importe*(100-descu1)/100,4);
					importe   = roundNumber(nimporte,4);
				}
				if(descu2 > 0){
					nimporte  = roundNumber(importe*(100-descu2)/100,4);
					importe   = roundNumber(nimporte,4);
				}
				if(descu3 > 0){
					nimporte  = roundNumber(importe*(100-descu3)/100,4);
					importe   = roundNumber(nimporte,4);
				}
			}else{
				importe   = 0;
			}

			tsitems = tsitems+1;
			importe = roundNumber(importe,2);
			peso    = peso+(itpeso*cana);
			piva    = importe*(itiva/100);
			iva     = iva+piva;
			totals  = totals+importe;
//console.log('itiva='+itiva);
			if(itiva-ptasa==0 && ptasa>0){
				montasa = montasa+ importe;
				tasa    = tasa + piva;
			}else if(itiva-preducida==0 && preducida>0){
				monredu  = monredu + importe;
				reducida = reducida + piva;
			}else if(itiva-padicional==0 && padicional>0){
				monadic   = monadic + importe;
				adicional = adicional + piva;
			}
		}
	});
	iva   = roundNumber(iva,2);

	if(descuento>0){
		$("#descuentomon_val").text(nformat(descuento,2));
	}else{
		$("#descuentomon_val").text(nformat(0,2));
	}

	$("#peso").val(roundNumber(peso,2));
	$("#peso_val").text(nformat(peso,2));

	$("#totals").val(roundNumber(totals,2));
	$("#totals_val").text(nformat(totals,2));

	totalg = totals + iva;

	$('#totalg').val(roundNumber(totalg,2));
	$('#totalg_val').text(nformat(totalg,2));

	$('#iva').val(roundNumber(iva,2));
	$('#ivat_val').text(nformat(iva,2));

	totalgg = roundNumber(totalg,2);

	var utmo;
	var utmod;
	var rpid = $('select[id^="tipo_"]').filter('[value="RP"]').prop('id');
	if(typeof rpid !== 'undefined'){
		pos=rpid.lastIndexOf('_');
		if(pos>0){
			var ind = rpid.substring(pos+1);
			utmo  = $('input[id^="monto_"][id!="monto_'+ind+'"]').first();
			utmod = $('input[id^="montod_"][id!="montod_'+ind+'"]').first();
		}else{
			utmo  = $('input[id^="monto_"]').first();
			utmod = $('input[id^="montod_"]').first();
		}
	}else{
		utmo  = $('input[id^="monto_"]').first();
		utmod = $('input[id^="montod_"]').first();
	}
	resto  = faltante();
	restod = roundNumber(resto/tasadolar,2);
	
	if(utmo.length>0){
		hay = Number(utmo.val());
		utmo.val(roundNumber(hay+resto,2));
		hayd = (hay+resto)/tasadolar;
		utmod.val(roundNumber(hay+resto,2));
	}

	if(maxlin>0){
		var cfacts = Math.ceil(tsitems/maxlin);
		if(cfacts>1){
			$('#infofac').html("**Se crearán <b style='font-size:1.2em;color:#EA0000'>"+cfacts+"</b> documentos por la cantidad de artículos que caben ("+maxlin+")**");
		}else{
			$('#infofac').text('');
		}
	}else{
		$('#infofac').text('');
	}

	descuentod = descuento/tasadolar;
	$('#descuento_d').text(nformat(descuentod,decimales));
	totalsd = totals/tasadolar;
	$('#totals_d').text(nformat(totalsd,decimales));
	ivad = iva/tasadolar;
	$('#iva_d').text(nformat(ivad,decimales));
	totalgd = totalg/tasadolar;
	$('#totalg_d').text(nformat(totalgd,decimales));
	prevalida();
	pintafalta();

}

function add_sitems(){
	var htm = <?php echo $campos; ?>;
	can = sitems_cont.toString();
	con = (sitems_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__INPL__").after(htm);
	$("#cana_"+can).numeric(".");
	$("#cana_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
			add_sitems();
			return false;
		}
	});
	autocod(can);
	$('#codigoa_'+can).focus();
	sitems_cont = sitems_cont+1;
	return can;
}

function add_sfpa(){
/*console.log('add_sfpa');*/
	var htm = <?php echo $sfpa_campos; ?>;
	can = sfpa_cont.toString();
	con = (sfpa_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);

	falta = faltante();
	$('#monto_'+can).val(falta);

	$('#monto_'+can).focus(function (){ 
		$(this).select(); 
		//fresto(can); 
	});

	$('#monto_'+can).keypress(function(e){
		if(e.keyCode == 13){
		    add_sfpa();
			return false;
		}
	});

	decimales  = <?php echo $decimales; ?>;
	$('#monto_'+can).keyup(function(e){
		tasa 	   = <?php echo $tasa; ?>;
		var totalg = <?php echo $totalg; ?>;
		var montoe = 0;
		var resta  = 0;
		var restad = 0;
		
		for (var i = 0; i < 10; i++) {
			n = Number($('#monto_'+i).val());
			if(n > 0) montoe = n+montoe;
		}
		
		resta  = totalg-montoe;
		restad = (totalg-montoe)/tasa;
		
	});

	$('#tipo_'+can).focus();
	$('#igtf_'+can).val('0.00');
	$('#igtf_'+can+'_val').html('0.00');

	tabsform("select[id^='tipo_']");
	tabsform("input[id^='num_ref_']");
	tabsform("select[id^='banco_']");
	tabsform("input[id^='monto_']");

	deloptsfpa('#tipo_'+can);
	sfpa_cont=sfpa_cont+1;
	sfpatipo(can);
	return can;

}

function fpaga(fp){
	//Oculta uno y prende el otro
	if( fp == 'M' ){
		prevalidajax();
		$("#fpefectivo").hide();
		$("#ditems01").hide();

		$("#formapago").show();
		$("#format_monto").show();
		$("#format_montod").show();
		$("#format_restante").show();

		$('select[id^="tipo_"]').first().focus();
		
		// Ubica el tipo de moneda

//console.log('fpaga() ');				

	}else if(fp == 'E'){
		$("#formapago").hide();
		$("#fpefectivo").show();
		$("#format_monto").hide();
		$("#format_montod").hide();
		$("#format_restante").hide();
	}else{
		$("#formapago").hide();
		$("#fpefectivo").hide();
		$("#format_monto").hide();
		$("#format_montod").hide();
		$("#format_restante").hide();
		$("#ditems01").show();
	}

	pintafalta();
}

// Calculo de los vueltos
function fvuelto(campo){
	var vuelto;
	var vueltod;
	var tasadolar = <?php echo $tasadolar; ?>;
	var totalg    = $('#totalg').val();
	var totalgd   = 0;
	var pagacon   = $('#pagacon').val();
	var pagacond  = $('#pagacond').val();
	totalgd = roundNumber(totalg/tasadolar,2);
	if ( campo == 'B'){
		vuelto  = roundNumber(pagacon-totalg,2);
		if ( vuelto >= 0 ){
			pagacond = 0;
			vueltod  = 0;
		} else {
			pagacond = roundNumber(-1*vuelto/tasadolar,2);
			vueltod  = 0; //roundNumber(pagacond-totalgd,2);
		}
		$('#pagacond').val(pagacond);
		$('#vuelto').html(nformat(vuelto,2));
		$('#vueltod').html(nformat(vueltod,2));
		if(vuelto>=0){
			$('#vuelto').css('color','black');
			$('#vueltod').css('color','black');
		}else{
			$('#vuelto').css('color','red');
			$('#vueltod').css('color','red');
		}
	} else {
		vueltod  = roundNumber(pagacond-totalgd,2);
		if ( vueltod >= 0 ){
			pagacon = 0;
			vuelto  = roundNumber(vueltod*tasadolar,2);
		} else {
			pagacon = roundNumber(-1*vueltod*tasadolar,2);
			vuelto  = roundNumber(vueltod*tasadolar,2);
		}
		$('#pagacon').val(pagacon);
		$('#vuelto').html(nformat(vuelto,2));
		$('#vueltod').html(nformat(vueltod,2));
		if(vuelto>=0){
			$('#vuelto').css('color','black');
			$('#vueltod').css('color','black');
		}else{
			$('#vuelto').css('color','red');
			$('#vueltod').css('color','red');
		}
	}
}

function post_precioselec(ind,obj){
	if(obj.value=='o'){
		var itiva = Number($('#itiva_'+ind).val());
		var ittipo= $('#sinvtipo_'+ind).val();
		var renum = /^[0-9]+\.?[0-9*]*$/;
		var repor = /^[0-9]+\.?[0-9*]*%$/;

		otro = prompt('Precio nuevo','');

		if(renum.test(otro)){
			otro = Number(otro);
			if(otro>0){
				var opt=document.createElement("option");
				opt.text = nformat(otro,2);
<?php if($modoiva == 'E'){ ?>
				opt.value= roundNumber(otro,2);
<?php }else{ ?>
				opt.value= roundNumber(otro*100/(100+itiva),2);
<?php } ?>
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
				$('#preca_'+ind).css('background-color','#FFDD00');
			}
		}else if(repor.test(otro) && ittipo.substr(0,1)=='S'){
			otro = otro.replace("%","");
			$("#tota_"+ind).val('0');
			totalizar(ind);
			otro = Number(otro)/100;
			if(otro>0){
				var descu = aplicadesc()/100;
				var valor = Number($("#totalg").val())*otro/(1-descu);

				var opt=document.createElement("option");
				opt.text = nformat(valor,2);
<?php if ($modoiva == 'E'){ ?>
				opt.value= roundNumber(valor,2);
<?php } else { ?>
				opt.value= roundNumber(valor*100/(100+itiva),2);
<?php } ?>
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
		}else{
			var ctipo  = $("#sclitipo").val();
			var tipo  = Number(ctipo); if(tipo>0) tipo=tipo-1;
			obj.selectedIndex=tipo;
		}
	}
	importe(ind);
}

function post_modbus_scli(){
	var tipo  =Number($("#sclitipo").val()); if(tipo>0) tipo=tipo-1;

	var arr=$('select[name^="preca_"]');
	$.each(arr, function() {
		nom=this.name;
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			id  = Number(ind);
			tipo=Number($('#sinvtipo_'+ind).val()); if(tipo>0) tipo=tipo-1;
			if(tipo!='Servicio'){
				//this.selectedIndex=tipo;
				$('#'+this.id).prop('selectedIndex', tipo);
				importe(id);
			}
		}
	});
	totalizar();
	saldoven();
	$('input[id^="codigoa_"]').first().focus();
}

function fconsulta(sfacid){
	window.open('<?php echo site_url('ventas/sfac/dataedit/show'); ?>/'+sfacid, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}

function saldoven(){
	var codcli=$('#cod_cli').val();
	if(codcli!=''){
		$.ajax({
			url: "<?php echo site_url('ajax/ajaxsaldosclivench'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'clipro' : codcli},
			success: function(data){
				if(data.saldo > 0 || data.chedev > 0){
					var sch = ''; var str = '';var promp;
					if(data.chedev>0){
						sch= " y <b style='color: black; animation: blink 1s steps(2, start) infinite;font-size:1.2em'>"+nformat(data.chedev,2)+"</b> en <span style='color: black; animation: blink 1s steps(2, start) infinite;'>cheques devueltos</span>,";
					}
					str ="<style>@keyframes blink { to { color: red;} }</style>Cliente presenta saldo vencido de <b>"+nformat(data.saldo,2)+" Bs.</b> "+sch+" debe ponerse al d&iacute;a.";

					$.post( "<?php echo site_url('ajax/scliminiecu'); ?>", { 'clipro' : codcli }).done(
						function( data ) {
							promp = $.prompt("<span>"+str+"</span>"+data, {
							title: '<span style=\'font-size:1.5em\'>Saldo vencido</span>',
							buttons: { "Continuar": true },
							submit: function(e,v,m,f){
								$('input[id^="codigoa_"]').first().focus();
							},
							statechanged: function(e){
								$("button[name='jqi_state0_buttonContinuar']").focus();
							},
							focus: 0,
							defaultButton: 0
						});
					});

				}

				$("#gestion").html(data.gestion);

				if(data.sucu.length>0){
					var sucuv = $('#sclisucu').val();
					var osucu = '';
					if(data.sucu.length>1){
						osucu += '<option value="">Seleccionar</option>';
					}
					for(var i=0;i<data.sucu.length;i++){
						osucu += '<option value="'+data.sucu[i].id+'">'+$("<div>").text(data.sucu[i].nombre).html()+'</option>';
					}
					$('#sclisucu').html(osucu);
					$('#sclisucu').show();
					if(sucuv!=''){
						$('#sclisucu').val(sucuv);
					}
				}else{
					$('#sclisucu').hide();
				}

			},
		});

		$.post( "<?php echo site_url('ajax/ajaxsaldoscliped'); ?>", { 'clipro' : codcli })
		.done(function(data){
			$('#pedpen').html( "Monto de Pedidos pendientes: <b>"+nformat(data,2)+"</b>" );
		});
	}
}

function post_modbus_sinv(nind){
	ind=nind.toString();
	var manual = $("#manual").val();
	var ctipo  = $("#sclitipo").val();
	var tipo   = Number(ctipo); if(tipo>0) tipo=tipo-1;
	var combo  = $("#combo_"+ind).val();
	var codigo = $("#codigoa_"+ind).val();
	if(combo==''){
		$("#preca_"+ind).empty();

		if(manual!='S'){
			var arr=$('#preca_'+ind);
			cdropdown(nind);
			$.each(arr, function(){
				//this.selectedIndex=tipo;
				$('#'+this.id).prop('selectedIndex', tipo);
			});
		}else{
			var prec = $('#precio'+ctipo+'_'+ind).val();
			if(prec!=undefined){
				$("#preca_"+ind).val(roundNumber(prec,2));
			}else{
				$("#preca_"+ind).val($('#precio1_'+ind).val());
			}
		}

	}
	buscarep(ind,codigo,0);
	cdescrip(nind);
	importe(nind);
	totalizar();
}

//Saca el dropdown de los precios
function cdropdown(nind){
	var manual  = $("#manual").val(); if(manual=='S') return true;
	var tipo_doc= $("#tipo_doc").val();
	var ind     = nind.toString();
	var combo   = $("#combo_"+ind).val();  if(combo!='') return true;
	var preca   = $("#preca_"+ind).val();
	var codigo  = $("#codigoa_"+ind).val(); if(codigo=='') return true;
	var itiva   = Number($('#itiva_'+ind).val());
	var pprecio = document.createElement("select");

<?php if($_modifica){ ?>

	if(tipo_doc=='D') return false;

	if(manual==='S'){
		$("#preca_"+ind).attr('readonly',false);
		$("#preca_"+ind).attr("onchange" , "post_precioselec("+ind+",this)");
		return true;
	}

	pprecio.setAttribute("id"    , "preca_"+ind);
	pprecio.setAttribute("name"  , "preca_"+ind);
	pprecio.setAttribute("class" , "select");
	pprecio.setAttribute("style" , "width: 95px");
	pprecio.setAttribute("onchange" , "post_precioselec("+ind+",this)");

	var ban=0;
	var ii=0;
	var id='';

	if(preca==null || preca.length==0 || Number(preca)==0) ban=1;
	for(ii=1;ii<5;ii++){
		id  = ii.toString();
		val = Number($("#precio"+id+"_"+ind).val());

<?php if ($modoiva == 'E'){ ?>
		ntt = val;
<?php } else { ?>
		ntt = val*(1+(itiva/100));
<?php } ?>

		opt = document.createElement("option");
		opt.text =nformat(ntt,2);
		opt.value=val;
		pprecio.add(opt,null);
		if(val == preca){
			ban=1;
			pprecio.selectedIndex=ii-1;
		}
	}

	if(ban==0){
		opt=document.createElement("option");
<?php if ($modoiva == 'E'){ ?>
		opt.text = nformat(Number(preca),2);
<?php } else { ?>
		opt.text = nformat(Number(preca)*(1+(itiva/100)),2);
<?php } ?>
		opt.value= preca;
		pprecio.add(opt,null);
		pprecio.selectedIndex=4;
		pprecio.style = 'width: 95px;background-color:#FFDD00';
	}

	opt=document.createElement("option");
	opt.text = 'Otro';
	opt.value= 'o';
	pprecio.add(opt,null);

	$("#preca_"+ind).replaceWith(pprecio);
<?php } else { echo 'return false;'; } ?>

}


//Cambia el campo descripcion en caso ser servicio
function cdescrip(nind){
	var ind=nind.toString();
	var tipo =$("#sinvtipo_"+ind).val();
	var vmodides=$('#sinvmodides_'+ind).val();
	var detalle= $("#detalle_"+ind).val();

	if(tipo=='Servicio' && vmodides != 'N' ){
		var desca  = $("#desca_"+ind).val();
		var ddetalle = document.createElement("textarea");
		ddetalle.setAttribute("id"    , "detalle_"+ind);
		ddetalle.setAttribute("name"  , "detalle_"+ind);
		ddetalle.setAttribute("class" , "textarea");
		ddetalle.setAttribute("cols"  , 40);
		ddetalle.setAttribute("rows"  , 2);
		ddetalle.setAttribute("style","width:100%");
		<?php if(!$_modifica) echo 'ddetalle.setAttribute("readonly",true);'; ?>

		$("#detalle_"+ind).replaceWith(ddetalle);

		if(typeof(detalle)=='undefined' || detalle.length==0){
			$("#detalle_"+ind).val(desca);
		}else{
			$("#detalle_"+ind).val(detalle);
		}

		var ddesca = document.createElement("input");
		ddesca.setAttribute("type"  , "hidden");
		ddesca.setAttribute("id"    , "desca_"+ind);
		ddesca.setAttribute("name"  , "desca_"+ind);
		ddesca.setAttribute("value" , desca);
		ddesca.setAttribute("style","width:100%");
		$("#desca_"+ind).replaceWith(ddesca);
	}else{
		var ddetalle = document.createElement("input");
		ddetalle.setAttribute("type", "hidden");
		ddetalle.setAttribute("id"    , "detalle_"+ind);
		ddetalle.setAttribute("name"  , "detalle_"+ind);

		if(typeof(detalle)!='undefined'){
			ddetalle.setAttribute("value" , detalle);
		}
		$("#detalle_"+ind).replaceWith(ddetalle);

		var desca = $("#desca_"+ind).val();
		var ddeca = document.createElement("input");
		ddeca.setAttribute("id"    , "desca_"+ind);
		ddeca.setAttribute("name"  , "desca_"+ind);
		ddeca.setAttribute("class" , "input");
		//ddeca.setAttribute("size"  , 40);
		ddeca.setAttribute("maxlength", 50);
		ddeca.setAttribute("readonly" ,"readonly");
		ddeca.setAttribute("value"    ,desca);
		ddeca.setAttribute("style","width:100%");
		$("#desca_"+ind).replaceWith(ddeca);
	}
}

//Agrega el autocomplete
function autocod(id){
	var ihtml;
	<?php 
	if($sfacdolar=='S'){ ?>
		var decimales = <?php echo $decimalesdolar; ?>;
	<?php } ?>

	$('#codigoa_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term.trim(), "alma": (($("select[id='almacen']").length>0 && $('#almacen option').length>0) || $("input[id='almacen']").length>0)? $('#almacen').val():'' },
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#codigoa_' +id).val('')
							$('#desca_'   +id).val('');
							$('#precio1_' +id).val('');
							$('#precio2_' +id).val('');
							$('#precio3_' +id).val('');
							$('#precio4_' +id).val('');
							$('#itiva_'   +id).val('');
							$('#sinvtipo_'+id).val('');
							$('#sinvpeso_'+id).val('');
							$('#pond_'    +id).val('');
							$('#despacha_'+id).val('N');
							$('#ultimo_'  +id).val('');
							$('#cana_'    +id).val('');
							$('#sinvmodides_'+id).val('');
							$('#sinvclave_'  +id).val('');
							$('#lote_'       +id).val('');
							$('#flote_'      +id).val('');
							$('#itbarra_'    +id).val('');
							$('#sinvmaxven_' +id).val('0');
							$('#sinvminven_' +id).val('0');
							post_modbus_sinv(Number(id));
						}else{
							var ccana=Number(data[0].cana);
							if(data.length==1 && ccana>0){
								$('#codigoa_'+id).data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
								$('#codigoa_'+id).autocomplete('close');
							}else{
								$('#desca_'+id).val('');
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
						}
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigoa_'+id).attr('readonly', 'readonly');
			var ejec = true;
			// Cambio la forma de funcionar, se resuelve al guardar
			if(ui.item.tipo.substr(0,1)=='CX'){
				$.ajax({
					url: "<?php echo site_url('ajax/buscasinvcombo'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {"q":ui.item.codigo.trim()},
					success: function(data){
							$.each(data,
								function(iid, val){
									$('#codigoa_' +id).val(val.codigo);
									$('#desca_'   +id).val(val.descrip);
									$('#preca_'   +id).val(val.preca);
									$('#precio1_' +id).val(val.base1);
									$('#precio2_' +id).val(val.base2);
									$('#precio3_' +id).val(val.base3);
									$('#precio4_' +id).val(val.base4);
									$('#sinvtipo_'+id).val(val.tipo);
									$('#sinvpeso_'+id).val(val.peso);
									$('#pond_'    +id).val(val.pond);
									$('#ultimo_'  +id).val(val.ultimo);
									$('#cana_'    +id).val(val.cana);
									$('#lote_'    +id).val(val.lote);
									$('#flote_'   +id).val(val.vence);
									$('#combo_'   +id).val(val.combo);
									$('#cana_'    +id).attr('readonly','readonly');
									$('#codigoa_' +id).attr('readonly','readonly');
									$('#desca_'   +id).attr('readonly','readonly');
									$('#desca_'   +id).setAttribute('style','width:100%');

									$('#preca_'   +id).attr('readonly','readonly');
									$('#itbarra_' +id).val('');
									$('#sinvmodides_'+id).val('N');
									$('#sinvclave_'  +id).val(val.clave);
									$('#sinvmaxven_' +id).val('0');
									$('#sinvminven_' +id).val('0');

									if(val.talicuota=='G'){
										$('#itiva_'+id).val(ptasa);
									}else if(val.talicuota=='E'){
										$('#itiva_'+id).val('0');
									}else if(val.talicuota=='R'){
										$('#itiva_'+id).val(preducida);
									}else if(val.talicuota=='A'){
										$('#itiva_'+id).val(padicional);
									}else{
										$('#itiva_'+id).val(val.iva);
									}

									if(val.clave.match(/^VX[0-9\.]+$/)){
										var factor = Number(val.clave.replace(/^VX0*/g,""));
										if(factor>1){
											$('#cana_'+id).val(factor);
										}
									}
									post_modbus_sinv(id);
									id=add_sitems();
								}
							);
						},
				});
			}else{
				var bbarra= ui.item.bbarras;
				if(bbarra=='S'){
					$('#despacha_'+id).val('S');
					var arr=$('input[name^="codigoa_"]');
					$.each(arr, function() {
						nom=this.name
						pos=this.name.lastIndexOf('_');
						if(pos>0){
							if(this.value!=''){
								ind     = this.name.substring(pos+1);
								if(ind!=id){
									var nind=Number(ind);
									var nid =Number(id);

									itcodigo= this.value.trim();
									if(itcodigo==ui.item.codigo){
										var ccana = Number($('#cana_'+ind).val());
										ejec = false;
										post_modbus_sinv(ind);
										del_sitems(id);
										$('#cana_'+ind).val(ccana+1);
										$('#cana_'+ind).focus();
										$('#cana_'+ind).select();
										$('#itbarra_'+ind).val(ui.item.barra);
										//add_sitems();
									}
								}
							}
						}
					});
				}else{
					$('#despacha_'   +id).val('N');
				}

				if(ejec){
					var ccana = Number($('#cana_'+id).val());
					$('#codigoa_'    +id).val(ui.item.codigo);
					$('#desca_'      +id).val(ui.item.descrip);
					$('#precio1_'    +id).val(ui.item.base1);
					$('#precio2_'    +id).val(ui.item.base2);
					$('#precio3_'    +id).val(ui.item.base3);
					$('#precio4_'    +id).val(ui.item.base4);
					$('#sinvtipo_'   +id).val(ui.item.tipo);
					$('#sinvpeso_'   +id).val(ui.item.peso);
					$('#pond_'       +id).val(ui.item.pond);
					$('#ultimo_'     +id).val(ui.item.ultimo);
					$('#sinvmodides_'+id).val(ui.item.modides);
					$('#sinvclave_'  +id).val(ui.item.clave);
					$('#lote_'       +id).val(ui.item.lote);
					$('#flote_'      +id).val(ui.item.vence);
					$('#sinvminven_' +id).val(ui.item.minven);
					$('#sinvmaxven_' +id).val(ui.item.maxven);
					$('#itbarra_'    +id).val(ui.item.barra);

					if(ui.item.talicuota=='G'){
						$('#itiva_'+id).val(ptasa);
					}else if(ui.item.talicuota=='E'){
						$('#itiva_'+id).val('0');
					}else if(ui.item.talicuota=='R'){
						$('#itiva_'+id).val(preducida);
					}else if(ui.item.talicuota=='A'){
						$('#itiva_'+id).val(padicional);
					}else{
						$('#itiva_'+id).val(ui.item.iva);
					}

					if(ui.item.clave.match(/^VX[0-9\.]+$/)){
						var factor = Number(ui.item.clave.replace(/^VX0*/g,""));
						if(factor>1){
							if(ccana>0){
								if(factor>1){
									if(ccana%factor!==0){
										$('#cana_'+id).val(Math.ceil(cana/factor)*factor);
									}
								}
							}else{
								$('#cana_'+id).val(factor);
							}
						}else{
							$('#cana_'+id).val('1');
						}
					}else if(ccana<=0){
						$('#cana_'+id).val('1');
					}
					$('#cana_'+id).focus();
					$('#cana_'+id).select();
					post_modbus_sinv(Number(id));
				}
			}

			ihtml  = '<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD">';
			ihtml += '<tr><td align="right">C&oacute;digo:</tdt><td><b>'   +ui.item.codigo+ '</b></td></tr>';
			if(ui.item.alterno!='')
				ihtml += '<tr><td align="right">Alterno:</tdt><td><b>'     +ui.item.alterno+'</b></td></tr>';
			ihtml += '<tr><td align="right">Tipo:</tdt><td><b>'            +ui.item.tipo+   '</b></td></tr>';
			ihtml += '<tr><td align="right">Exist.:</tdt><td><b style="font-size:1.2em;color:darkblue;">'+snformat(ui.item.existen,2)+'</b></td></tr>';
			if(ui.item.prefac > 0)
				ihtml += '<tr><td align="right">Pre-Fac.:</td><td><b>'+snformat(ui.item.prefac,2)+'</b></td></tr>';
			ihtml += '<tr><td align="right">I.V.A.:</td><td><b>'           +ui.item.iva+    '</b></td></tr>';
			ihtml += '<tr><td align="right">Marca:</td><td><b>'            +ui.item.marca+  '</b></td></tr>';
			if(ui.item.precio1 > 0)
				ihtml += '<tr><td align="right">PMVP:</td><td><b>'+snformat(ui.item.precio1,2)+'</b></td></tr>';
			if(ui.item.vence != '')
				ihtml += '<tr><td align="right">Vence:</td><td><b>'+ui.item.vence+'</b></td></tr>';
			if(ui.item.fracci>0)
				ihtml += '<tr><td align="right">Empaque:</tdt><td><b>'     +snformat(ui.item.fracci,0)+'</b></td></tr>';
			if(ui.item.peso>0)
				ihtml += '<tr><td align="right">Peso:</td><td><b>'             +snformat(ui.item.peso,2)+   '</b></td></tr>';
			if(ui.item.ubica!='')
				ihtml += '<tr><td align="right">Ubicaci&oacute;n:</td><td><b>' +ui.item.ubica+  '</b></td></tr>';
			if(ui.item.unidad!='')
				ihtml += '<tr><td align="right">Empaque:</td><td><b>'          +ui.item.unidad+ '</b></td></tr>';
			if(ui.item.minven>0)
				ihtml += '<tr><td align="right">Vent.M&iaacute;nima:</td><td><b style="color:red">'+ui.item.minven+'</b></td></tr>';
			if(ui.item.maxven>0)
				ihtml += '<tr><td align="right">Vent.M&aacute;xima:</td><td><b style="color:red">'+ui.item.maxven+'</b></td></tr>';

			if(ui.item.cargo!='')
				ihtml += '<tr><td align="right">Cargo:</td><td><b style="color:blue">'+ui.item.cargo+'</b></td></tr>';
				
			<?php
			//Dolar
			if($sfacdolar=='S'){ ?>
			
			if(ui.item.dolar>0)
				ihtml += '<tr><td align="right">Dolar:</td><td><b style="color:#008000">'+nformat(ui.item.dolar,decimales)+'</b></td></tr>';
			
			<?php } ?>

			ihtml += '</table>';

			$('#informa').html(ihtml);

			if(ejec){
				setTimeout(function(){  $('#codigoa_'+id).removeAttr("readonly"); }, 1500);
			}
		},
		open: function(){ $('#codigoa_'+id).autocomplete("widget").width(600) }
	})
	<?php 
	//******************************************************************
	//Datos a mostrar en busqueda de producto si es Bolivar
	//
	if($sfacdolar<>'S'){ 
	?>
	.data("ui-autocomplete")._renderItem = function(ul, item){
		return $("<li>")
		//.append("<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>C&oacute;digo:</td><td> " + item.codigo + "</td><td>Alt:</td><td>" + item.alterno+"</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Exist.:</td><td style='font-weight: bold;font-size:1.2em;color:darkblue'>" + item.existen + "</td><td></td></tr></table></a>")
		.append("<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr>"+
			"<td colspan='14' style='font-size:14px;color:#0B0B61;'><b>"+item.descrip+"</b></td></tr><tr>"+
			"<td>C&oacute;digo:</td><td>"+item.codigo+"</td>"+
			((item.alterno!='')? "<td>Alt:    </td><td>"+item.alterno+"</td>" : "<td colspan='2'></td>")+
			((item.precio >  0)? "<td>PMVP:   </td><td><b>"+nformat(item.precio,2)+"</b></td>" : "<td colspan='2'></td>")+
			<?php if($modoiva == 'E'){ ?>
			"<td>Base: </td><td><b>"+nformat(item.base1,2)+"</b></td>"+
			<?php }else{ ?>
			"<td>Precio: </td><td><b>"+nformat(item.base1*(1+(item.iva/100)),2)+"</b></td>"+
			<?php } ?>"<td>Exist.: </td>"+((item.prefac>0)? "<td>"+snformat(item.existen,2)+" / <b style='font-weight: bold;font-size:1.2em;color:darkblue'>"+snformat(item.existen-item.prefac,2)+"</b></td>" : "<td style='font-weight: bold;font-size:1.2em;color:darkblue'>"+snformat(item.existen,2)+"</td>")+
			((item.otalma > 0)? "<td>E.Otros: </td><td>"+snformat(item.otalma,2)+"</td>":"<td colspan='2'></td>")+
			((item.vence !='')? "<td>Vence:  </td><td>"+item.vence+"</td>" : "<td colspan='2'></td>")+
			"</tr></table></a>").appendTo(ul);
	};
	<?php } ?>
	
	<?php 
	//******************************************************************
	//Datos a mostrar en busqueda de producto si es Dolar
	//
	if($sfacdolar=='S'){ ?>
	.data("ui-autocomplete")._renderItem = function(ul, item){
		return $("<li>")
		//.append("<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>C&oacute;digo:</td><td> " + item.codigo + "</td><td>Alt:</td><td>" + item.alterno+"</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Exist.:</td><td style='font-weight: bold;font-size:1.2em;color:darkblue'>" + item.existen + "</td><td></td></tr></table></a>")
		.append("<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr>"+
			"<td colspan='14' style='font-size:14px;color:#0B0B61;'><b>"+item.descrip+"</b></td></tr><tr>"+
			"<td>C&oacute;digo:</td><td>"+item.codigo+"</td>"+
			((item.alterno!='')? "<td>Alt:    </td><td>"+item.alterno+"</td>" : "<td colspan='2'></td>")+
			((item.precio >  0)? "<td>PMVP:   </td><td><b>"+nformat(item.precio,2)+"</b></td>" : "<td colspan='2'></td>")+
			<?php if($modoiva == 'E'){ ?>
			"<td>Base: </td><td><b>"+nformat(item.base1,2)+"</b></td>"+
			<?php }else{ ?>
			"<td>Precio: </td><td><b>"+nformat(item.base1*(1+(item.iva/100)),2)+"</b></td>"+
			"<td>Dolar: </td><td><b style='font-weight: bold;font-size:1.2em;color:#008000'>"+nformat(item.dolar,decimales)+"</b></td>"+
			<?php } ?>"<td>Exist.: </td>"+((item.prefac>0)? "<td>"+snformat(item.existen,2)+" / <b style='font-weight: bold;font-size:1.2em;color:darkblue'>"+snformat(item.existen-item.prefac,2)+"</b></td>" : "<td style='font-weight: bold;font-size:1.2em;color:darkblue'>"+snformat(item.existen,2)+"</td>")+
			((item.otalma > 0)? "<td>E.Otros: </td><td>"+snformat(item.otalma,2)+"</td>":"<td colspan='2'></td>")+
			((item.vence !='')? "<td>Vence:  </td><td>"+item.vence+"</td>" : "<td colspan='2'></td>")+
			"</tr></table></a>").appendTo(ul);
	};
	<?php 
	//
	//******************************************************************
	} ?>
	adddelmov("#adel_sitems_"+id,'sitems');
}

function del_sitems(id){
	id = id.toString();
	var combo  = '';
	var scombo = $('#combo_'+id);
	if(scombo.lengths>0){
		combo = scombo.val().trim();
	}

	var inputs = $('input[id^="codigoa_"]');
	var ind    = inputs.index($('#codigoa_'+id));
	if(ind>=0 && inputs.length>1){
		if(ind+1<=(inputs.length-1)){
			inputs.eq(ind+1).focus();
			inputs.eq(ind+1).select();
		}else if(ind-1>=0){
			inputs.eq(ind-1).focus();
			inputs.eq(ind-1).select();
		}
	}

	$('#tr_sitems_'+id).remove();
	if(combo!=""){
		var arr=$('input[name^="combo_"]');
		$.each(arr, function() {
			nom=this.name;
			pos=this.name.lastIndexOf('_');
			if(pos>0){
				if(combo == this.value.trim()){
					ind = this.name.substring(pos+1);

					var inputs = $('input[id^="codigoa_"]');
					var iind   = inputs.index($('#codigoa_'+ind));
					if(iind>=0 && inputs.length>1){
						if(iind+1<=(inputs.length-1)){
							inputs.eq(iind+1).focus();
							inputs.eq(iind+1).select();
						}else if(iind-1>=0){
							inputs.eq(iind-1).focus();
							inputs.eq(iind-1).select();
						}
					}

					$('#tr_sitems_'+ind).remove();
				}
			}
		});
	}
	totalizar();
	var arr = $('input[id^="codigoa_"]');
	if(arr.length<=0){
		add_sitems();
	}
	//$('input[name^="codigoa_"]').first().focus();
}

function del_sfpa(id){
/*console.log('del_sfpa() ');*/
	id = id.toString();
	var inputs = $('select[id^="tipo_"]');
	var ind    = inputs.index($('#tipo_'+id));
	if(ind>=0 && inputs.length>1){
		if(ind+1<=(inputs.length-1)){
			inputs.eq(ind+1).focus();
		}else if(ind-1>=0){
			inputs.eq(ind-1).focus();
		}
	}

	$('#tr_sfpa_'+id).remove();
	//totalizar();
	var arr = $('input[id^="monto_"]');
	if(arr.length<=0){
		add_sfpa();
	}else{
		repsfpa();
	}
}

function sfpatipo(id){
	id      = id.toString();
	var ele = $('input[name^="monto_"]').length;
	var decimales = <?php echo $decimales; ?>;
	var tasadolar = <?php echo $tasa; ?>;
	var tasapeso  = <?php echo $tasap; ?>;
	var tasaeuro  = <?php echo $tasae; ?>;
	var tipo      = $("#tipo_"+id).val();
	var moneda    = '';
	var manter    = '';
	var percep    = 0;
	var sfpade    = <?php echo $form->js_escape($sfpade); ?>;
	var sfpach    = <?php echo $form->js_escape($sfpach); ?>;
	var banco     = $("#banco_"+id).val();
	var igtf      = 0;
	var falta     = 0;
	var monto     = 0;
	var montodigtf= 0;
	var montod    = 0;	
	var lmonto    = '#monto_';
	var lmontod   = '#montod_';

	banco  = $("#banco_"+id).val();
	if(tipo=='DE' || tipo=='NC'){
		$("#banco_"+id).html(sfpade);
	}else{
		$("#banco_"+id).html(sfpach);
	}

	if(tipo==''){
		$("#tipo_"+id).css('background-color','#FFDD00');
	}else{
		$("#tipo_"+id).css('background-color','');
	}
	$("#banco_"+id).val(banco);

	lmonto    = lmonto+id;
	lmontod   = lmontod+id;
	
	//Ubica el tipo de moneda
	$.ajax({
		url: "<?php echo site_url('ajax/tarjetamonedaa'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo},
		success: function(data){
//console.log('sfpatipo');
			moneda = data.moneda;
			percep = Number(data.percep);

			$(lmonto).attr("readonly", "readonly");

			$("#moneda_"+id).val(moneda);
			$("#moneda_"+id).css('font-weight','bold');
			$("#moneda_"+id).attr("readonly", "readonly");
			
			monto      = Number($('#monto_'+id).val());
			montodigtf = $("#montod_"+id).val();
			montod     = 0;

			$("#percep_"+id).val(percep);
			var totalg = calculatotal();

			//Moneda Bs
			if(moneda=='VES'){
				montod = monto;
				$(lmontod).val(montod);
				$(lmontod).css('color','#000000');
				$(lmontod).css('font-weight','bold');

				$('#igtf_'+id).val('0.00');
				$('#igtf_'+id+'_val').html('0.00');

				$("#percep_"+id).val('0.00');

				$('requerido_'+id+'_val').html('<b>'+montod+'</b>');
				$("#requerido_"+id).val(montod);
				$("#requerido_"+id).css('color','#000000');
				$("#requerido_"+id).css('font-weight','bold');
				$("#requerido_"+id).attr("readonly", "readonly");
				
			} else {
				falta  = faltante(percep);
				igtf = 0;  
				//$("#igtf_"+id).val();
				//if( typeof igtf === 'undefined'){ igtf=0; }
				//console.log('igtf='+igtf);
				//if (ele==1 && igtf == 0){
				if ( ele==1 ){
					mante = roundNumber(monto*(100+percep)/100,2);
					//console.log('1 mante ='+mante);
				}else{
					mante = monto+falta;
					//console.log('2 mante ='+mante);
				}
				igtf = caligtf( mante , percep); 

				$("#igtf_"+id).val(igtf);
				$('#igtf_'+id+'_val').html('<b>'+nformat(igtf,2)+'</b>');
				//console.log('Aqui fue igtf='+igtf);
				monto = mante;
				montoigtf = monto+igtf;
			}

			//Moneda Dolar
			if(moneda=='USD'){
				montod = roundNumber(mante/tasadolar,2);
				//monto = monto+falta;
				$(lmonto).val(monto.toFixed(decimales));
				
				$(lmontod).val(montod.toFixed(decimales));
				$(lmontod).css('color','green');
				$(lmontod).css('font-weight','bold');
//console.log(ele+' caligtf( '+mante+', '+percep+')'+' = '+igtf+' '+montoigtf+' Montod='+montod+' Faltante:'+falta);
			
				montod = monto/tasadolar; 
				$('#requerido_'+id+'_val').html('<b>'+montod.toFixed(decimales)+'</b>');
				$('#requerido_'+id).val(montod.toFixed(decimales));
				$('#requerido_'+id).css('color','green');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
			}
									
			//Moneda euro
			if(moneda=='EUR'){
				montod = roundNumber(mante/tasaeuro,2);

				$(lmonto).val(monto.toFixed(decimales));

				$(lmontod).val(montod.toFixed(decimales));
				$(lmontod).css('color','green');
				$(lmontod).css('font-weight','bold');
				//console.log(ele+' caligtf( '+mante+', '+percep+')'+' = '+igtf+' '+montoigtf+' Montod='+montod+' Faltante:'+falta);
			
				montod = monto/tasaeuro; 
				$('#requerido_'+id+'_val').html('<b>'+montod.toFixed(decimales)+'</b>');
				$("#requerido_"+id).val(montod.toFixed(decimales));
				$("#requerido_"+id).css('color','green');
				$("#requerido_"+id).css('font-weight','bold');
				$("#requerido_"+id).attr("readonly", "readonly");
			}
			//Moneda peso
			if(moneda=='COP'){
				montod    = roundNumber(mante*tasapeso,2);

				$(lmonto).val(monto.toFixed(decimales));
				$(lmontod).val(montod.toFixed(decimales));
				$(lmontod).css('color','green');
				$(lmontod).css('font-weight','bold');

				montod = monto*tasapeso; 
				$('#requerido_'+id+'_val').html('<b>'+montod.toFixed(decimales)+'</b>');
				$('#requerido_'+id).val(montod.toFixed(decimales));
				$('#requerido_'+id).css('color','green');
				$('#requerido_'+id).css('font-weight','bold');
				$('#requerido_'+id).attr('readonly', 'readonly');
			}
		
			decimales  = <?php echo $decimales; ?>;
		}
	});
	return true;
}

function calculatotal(){
//console.log('calculatotal() ');
	var arr = $('input[name^="monto_"]');
	var tmonto  = 0;
	var tmontod = 0;
	var	igtf    = 0; 
	var	anter   = 0;
	var percep  = 0;
	var totalg  = 0;
	var totalpd = 0;
	var falta   = 0;
	var monto   = 0;
	var ind     = 0;
	var pos     = 0;

	var nom     = '';
	var tipo    = '';
	var moneda  = '';
	
	tigtf = 0;
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind      = this.name.substring(pos+1);
			tipo     = $("#tipo_"+ind).val();
			moneda   = $("#moneda_"+ind).val();

			monto    = $("#monto_"+ind).val();
			if ( isNaN(monto) )
				{monto = 0;}
			else
				{monto = Number(monto);}
	
			percep  = $("#percep_"+ind).val();
			if ( isNaN(percep) )
				{percep = 0;}
			else
				{percep = Number(percep);}
				
			igtf = caligtf( monto, percep );

			$('#igtf_'+ind).val(igtf);
			$('#igtf_'+ind+'_val').html('<b>'+nformat(igtf,2)+'</b>');

			tigtf  += igtf;
		}
	});
/*console.log('calculatotal() tigtf='+tigtf);*/
	totalg = totalgg+tigtf; 
	$("#totalg").val(totalg);
	$("#totalp").text(nformat(totalg,2));
	$("#igtf").text(nformat(tigtf,2));
/*console.log('calculatota() totalg='.totalg);*/

	pintafalta();
	return totalg;
}

function caligtf( m, p){
	var i = 0;
	m = roundNumber(m,2);
	if ( m == 0 || p == 0){
		return 0;
	}
	if( m > totalgg ){
		i = totalgg*(p)/100;
		i = roundNumber(i,2); 
	} else {
		i = m*(p)/100;
		i = roundNumber(i,2); 
	}
//console.log('caligtf( m='+m+' p='+p+') i='+i);
	return i;
}

function chreferen(){
	var fp;
	var pagac;
	var total;
	var pagacd;
	var totald;
	var tasadolar = <?php echo $tasadolar; ?>;

	fp = $("input[name='referen']:radio:checked").val();
	//alert('chreferen fp='+fp);
	if(fp == 'M'){
		fpaga('M');
		$('select[id^="tipo_"]').first().focus();
	}else if(fp == 'E'){
		pagac  = Number($('#pagacon').val());
		total  = Number($('#totalg').val());
		pagacd = pagac/tasadolar;
		totald = total/tasadolar;
		if(pagac < total){
			$('#pagacon').val(total);
			$('#pagacond').val(0);
		}
		fpaga('E');
		$('#pagacon').focus();
		$('#pagacon').select();

	}else{
		fpaga(fp);
	}
	totalizar();
}

function pintafalta(){
	var falta  = 0;
	var faltap = 0;

	var decimales  = <?php echo $decimales; ?>;
	var tasadolar  = <?php echo $tasa; ?>;
	var tasaeuro   = <?php echo $tasae; ?>;
	var tasapeso   = <?php echo $tasap; ?>;
	var percep     = <?php echo $percep; ?>;

	falta  = faltante();
	faltap = faltante(percep);

	$('#format_monto').text(nformat(falta,2));
	$('#format_montod').text(nformat(faltap/tasadolar,decimales));
	$('#format_montoe').text(nformat(faltap/tasaeuro,decimales));
	$('#format_montop').text(nformat(faltap*tasapeso,decimales));
/*console.log('Pintafalta()  Falta:'+falta+' faltap:'+faltap+' p='+percep);*/

}

function repsfpa(){
return;
/*console.log('repsfpa() ');*/
	var sfpas = $("select[id^='tipo_']");
	var sfpaf;
	var reff;
	var vval;
	var i;
	var arr = ['EF', 'RP', ''];
	for(i=0;i<arr.length;i++){
		vval  = arr[i];
		sfpaf = sfpas.filter("[value='"+vval+"']");
		if(sfpaf.length>0){
			reff = sfpas.filter("[value!='"+vval+"']").find("option[value='"+vval+"']");
			if(reff.length>0){
				reff.prop('disabled',true);
			}
		}else{
			reff = sfpas.filter("[value!='"+vval+"']").find("option[value='"+vval+"']");
			reff.prop('disabled',false);
		}
	}
}

function apldes(){
	var descu = aplicadesc();
	if(descu > 0){
		if(confirm("Seguro desea quitar el descuento de "+descu+"%?")){
			$('#descuento').val('0');
			sclidescu = descu;
			totalizar();
		}
	}else if(descu==0 && sclidescu>0){
		if(confirm("Seguro desea aplicar el descuento de "+sclidescu+"%?")){
			$('#descuento').val(sclidescu);
			sclidescu = 0;
			totalizar();
		}
	}
}

function pagoelec(){
	var fp  = $("input[name='referen']:radio:checked").val();
	if(fp=='M'){
		var boole = true;
		var vfpagos=$('input[id^="monto_"]');
		if(vfpagos.length > 0){
			$.each(vfpagos, function(){
				var key = '';
				nom = this.name;
				pos = this.name.lastIndexOf('_');
				if(pos>0){
					ind   = this.name.substring(pos+1);
					tipop = $("#tipo_"+ind).val();

					for(key in mediosne){
						if(mediosne[key] == tipop || tipop==''){
							boole = false;
							return false;
						}
					}
				}
			});

			return boole;
		}else{
			return false;
		}
	}else{
		return false;
	}
}

// Convertir a Dolar
function adolar(){
	var importe = 0;
	var costo   = 0;
	var cana    = 0;
	var dolar   = <?php echo $tasadolar;?>;
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom = this.name
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cantidad_"+ind).val());
			costo   = Number($("#costo_"+ind).val());
			costo   = roundNumber(costo/dolar,2);
			importe = roundNumber(cana*costo,2);;
			$('#costo_'+ind).val(costo);
			this.value = importe;
		}
	});
	totalizar();
	$(':button').prop('disabled', true); 
	$('#enmoneda').html('<span style="color:green;"><b>Moneda: US$</b></span>');
}

// Convertir a Bolivar
function abolivar(){
/*console.log('abolivar()');*/
	var importe= 0;
	var costo  = 0;
	var cana   = 0;
	var dolar  = <?php echo $tasadolar;?>;
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($("#cantidad_"+ind).val());
			costo   = Number($("#costo_"+ind).val());
			costo   = roundNumber(costo*dolar,2);
			importe = roundNumber(cana*costo,2);;
			$('#costo_'+ind).val(costo);
			this.value = importe;
		}
	});
	totalizar();
	$(':button').prop('disabled', false); 
	$('#enmoneda').html(' ');
}

function sfpadolar(id){
	id     		   = id.toString();
	tipo 		   = $("#tipo_"+id).val();
	$.ajax({
		url: "<?php echo site_url('ajax/tarjetamonedaa'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'tipo': tipo},
		success: function(data){
//console.log('sfpadolar');
			moneda = data.moneda;
			percep = Number(data.percep);

			var totalg 	   = <?php echo $totalg; ?>;
			var resta  	   = 0;
			var restad 	   = 0;
			
			var decimales  = <?php echo $decimales; ?>;
			var tasa       = <?php echo $tasa;  ?>;
			var tasaeuro   = <?php echo $tasae; ?>;
			var tasapeso   = <?php echo $tasap; ?>;
			
			var monto      = $("#monto_"+id).val();
			var montod     = 0;
				
			if(moneda=='VES'){
				
				var montoe = 0;
				var n	   = 0;

				for (var i = 0; i < 10; i++) {
					n = Number($('#monto_'+i).val());
					if(n > 0) montoe = n+montoe;
				}

				resta  = totalg-montoe;
				restad = (totalg-montoe)/tasa;
				
				montod = monto/tasa;
				$("#montod_"+id).val(montod.toFixed(decimales));
				$("#montod_"+id).css('color','green');
				$("#montod_"+id).css('font-weight','bold');

				//Restante euros
				var totalg 	  = <?php echo $totalg; ?>;
				resta  = 0;
				var restae = 0;
				resta  = totalg-montoe;
				restae = (totalg-montoe)/tasaeuro;

				//Restante pesos
				var totalg 	  = <?php echo $totalg; ?>;
				resta  = 0;
				var restap = 0;
				resta  = totalg-montoe;
				restap = (totalg-montoe)*tasapeso;
			}
		}
	});
}

//Ajusta el campo monto bolivar cuando se cambian los $
function sfpabolivar(id){
//console.log('sfpabolivar');
	var decimales  = <?php echo $decimales; ?>;
	var tasadolar  = <?php echo $tasa; ?>;
	var tasaeuro   = <?php echo $tasae; ?>;
	var tasapeso   = <?php echo $tasap; ?>;

	id   = id.toString();
	tipo = $("#tipo_"+id).val();
	
	moneda = $("#moneda_"+id).val();
	percep = $("#percep_"+id).val();
	
	if(isNaN(percep) ){
		percep = 0;
	}else{
		percep = Number(percep);
	}
	
	var monto      = 0;
	var montod     = $("#montod_"+id).val();
	var totalgv    = $("#totalg_val").text();
			
	var montoe	   = 0;
	var n		   = 0;
			
	if(moneda=='VES'){
		monto = montod;
		$("#monto_"+id).val(monto);
		$("#montod_"+id).val(monto);
		$("#igtf_"+id).val(0.00);
		$('#igtf_'+id+'_val').html('0.00');
		
		$("#percep_"+id).val(0.00);
	}

	if(moneda=='USD'){
		monto = montod*tasadolar;
		igtf     = caligtf( monto, percep); 
		$('#monto_'+id).val(monto.toFixed(2));
		$('#igtf_'+id).val(igtf);
		$('#igtf_'+id+'_val').html('0.00');

		//console.log('sfpabolivar m='+moneda+' p='+percep+' i='+igtf);
	}

	if(moneda=='EUR'){
		monto = montod*tasaeuro;
		igtf     = caligtf( monto, percep); 
		$("#monto_"+id).val(monto.toFixed(2));
	}

	if(moneda=='COP'){
		monto = montod/tasapeso;
		igtf     = caligtf( monto, percep); 
		$("#monto_"+id).val(monto.toFixed(2));
	}
	
	//Monto acumulado en Bs
	for (var i = 0; i < 10; i++) {
		n = Number($('#monto_'+i).val());
		if(n > 0) montoe = n+montoe;
	}
	
	var desc = 0; 
	var totalgdescu = Number(desc);
	if(totalgdescu>0){
		var totalg = totalgdescu;
	}else{
		var totalg = <?php echo $totalg; ?>;
	}
	calculatotal();
	//pintafalta()
}

function pigtf(){
	alert('El impuesto se carga automaticamente al guardar.');
	return;
/*
	var htm = <?php echo $sfpa_campos; ?>;
	var arr   = $('input[name^="igtf_"]');
	var igtf  = '';
	var suma  = 0;
	var can   = sfpa_cont.toString();
	var con   = (sfpa_cont+1).toString();
	var monto = '';
	var suma1 = 0;
	var arri  = '';
	var ind   = 0;
	var pos   = 0;
	var decimales = 2;
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__ITPL__sfpa").after(htm);
	calcuigtf();

	$("#monto_"+can).val(roundNumber(-tigtf,2));

	totalg = Number(totalgg);
	suma1 = apagar();
	
	$('#format_monto').text(nformat(totalg+suma1,2));
	$('#format_montoe').text(nformat(0,decimales));
	$('#format_montod').text(nformat(0,decimales));
	$('#format_montop').text(nformat(0,decimales));
	$('#tipo_'+can).val('PI');
	$('#moneda_'+can).val('VES');
*/
}

</script>
<?php 
} else {  //SHOW
 

//window.open(\''.site_url('formatos/descargar/FACTURA').'/\'+ret.id+\'/\'+\'COPIA\', \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');


	$fecha     = $form->fecha->value;
	$tasadolar = $this->datasis->tasafechaeu($fecha, 'oficial');

	$totals_d = round($form->totals->value/$tasadolar,2);
	$totalg_d = round($form->totalg->value/$tasadolar,2);
	$iva_d    = round($form->ivat->value/$tasadolar,2);

	$rif             = trim($this->datasis->traevalor('RIF'));
	$cintillo_titulo1= trim($this->datasis->traevalor('TITULO1'));
	$cintillo_titulo2= trim($this->datasis->traevalor('TITULO2'));
	$cintillo_titulo3= trim($this->datasis->traevalor('TITULO3'));

	$cintillo_titulo2= preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo2);
	$cintillo_titulo3= preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo3);



?>
<div id="section_header">
	<table style="width: 100%;" >
		<tr>
			<td><img src="<?php echo site_url('supervisor/logo/traera/logo250x60.png'); ?>" width="100"></td>
			<td><span style="text-align:left;font-size:18px;font-style:italic;font-weight: bold;"><?php echo $cintillo_titulo1; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>RIF: <?php echo $rif; ?></b></td>
		</tr>
	</table>
</div>
<?php
}
?>
<table align='center' style="width:100%;" cellpadding='0' cellspacing='0'>
	<tr>
		<td align=right><?php echo $container_tr; ?><?php echo $form->snteu->output.$form->snte->output.$form->corte->output.$form->origen->output; ?></td>
	</tr>
</table>
<?php
	// Campos hidden
	echo $form->manual->output;
	echo $form->cajero->output;
	echo $form->nombre->output;
	echo $form->sclitiva->output;
	echo $form->codmone->output;

?>

<div id='fac_tip'  class='tooltip'>
	Factura afectada:<br/>
<?php echo $form->factura->output; ?></div>
<div id='pre_tip'  class='tooltip'>Presupuesto:<br ><?php echo $form->spre->output; ?></div>
<div id='ped_tip'  class='tooltip'>Pedido: <br ><?php echo $form->pfac->output; ?></div>

<?php if($form->_status!='show'){ ?>
<table style="width:100%;border-collapse:collapse;padding:0px;background:#EFEFEF;">
	<tr>
		<td>
			<table style="width:100%;border-collapse:collapse;padding:0px;background:#EFEFEF;" border='0'>
				<tr>
					<td class="littletablerow" style=';white-space:nowrap;width:75px;align;right'>
						<?php echo $form->cliente->label; ?>*
					</td>
					<td class="littletablerow" style='width:85px;white-space:nowrap;' id='tr_cliente'><?php
						echo $form->cliente->output;
						if($form->_status!='show' && $_modifica){ ?>
						<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente','width'=>'12')); ?></a>
						<?php }
						echo $form->sclitipo->output.$form->upago->output; ?></td>
					<td class="littletablerow" style='background:#E0E6F8;'>
						<div id='nombre_val' style='text-align:left;font-weight:bold;white-space:nowrap;'><?php echo (!empty($form->sclitiva->value))? '('.$form->sclitiva->value.') ':'' ; echo $form->nombre->value;  ?>&nbsp;</div>
						<div id='direc_val'  class='tooltip'><?php echo $form->direc->value; ?></div><?php echo $form->direc->output; ?>
					</td>
					<td class="littletablerow" style='width:25px;background:#E0E6F8;text-align:right;'>RIF/CI</td>
					<td class="littletablerow" style='width:75px;background:#E0E6F8;'><b id='rifci_val'><?php echo $form->rifci->value; ?></b><?php echo $form->rifci->output;   ?>&nbsp;</td>
					<td class="littletablerow" style='width:35px;background:#EFEFEF;'>Vende</td>
					<td class="littletablerow" style='width:150px;background:#EAFAEA;'><?php echo $form->vd->output; ?></td>
				</tr><tr>
					<td class="littletablerow"><?php echo $form->almacen->label;  ?></td>
					<td class="littletablerow" colspan='2' style='text-align:left'><?php echo $form->almacen->output; ?>
					<?php if($moddias == 'S' || $manual == 'S'){ ?>
					 D&iacute;as de Cr&eacute;dito <?php echo $form->dias->output; ?>
					<?php } ?>
					</td>
					<td class="littletablerow"><?php echo $form->fecha->label;    ?></td>
					<td class="littletablerow"><?php echo $form->fecha->output;   ?></td>
					<td class="littletablerow"><?php echo $form->orden->label;    ?></td>
					<td class="littletablerow"><?php echo $form->orden->output;   ?></td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<?php } ?>

<?php if($form->_status=='show'){ 
	$sfacreg=$this->datasis->damereg('SELECT vence, transac, usuario FROM sfac WHERE tipo_doc="'.$form->tipo_doc->value.'" AND numero="'.$form->numero->value.'"');
?>
	<table style="width:100%;border-collapse:collapse;padding:0px;background:#EFEFEF;font-size:9pt;" border='0'>
		<tr>
			<td class="littletablerow">Numero</td>
			<td class="littletablerow"><?php 
			$idfac = $this->datasis->dameval('SELECT id FROM sfac WHERE tipo_doc="'.$form->tipo_doc->value.'" AND numero="'.$form->numero->value.'"');
			echo anchor('formatos/ver/FACTURA/'.$idfac.'/B',$form->tipo_doc->output.$form->numero->output.img(array('src' =>'assets/default/images/print.png',  'height' => 17,'alt'=>'Imprimir','title' => 'Imprimir Borrador', 'border'=>'0')));
			?></td>
			<td class="littletablerow" style='background:#E0E6F8;'>Vendedor: <?php echo $form->vd->output; ?></td>
			<td class="littletablerow" style='width:25px;background:#E0E6F8;text-align:right;'>Transac:</td>
			<td class="littletablerow" style='width:75px;background:#E0E6F8;'><?php echo$sfacreg['transac']; ?></td>
			<td class="littletablerow"><?php echo $form->fecha->label;    ?></td>
			<td class="littletablerow"><?php echo $form->fecha->output;   ?></td>
		</tr><tr>
			<td class="littletablerow" style=';white-space:nowrap;width:75px;align;right'>
				<?php echo $form->cliente->label; ?>*
			</td>
			<td class="littletablerow" style='width:85px;white-space:nowrap;' id='tr_cliente'><?php
				echo $form->cliente->output;
				if($form->_status!='show' && $_modifica){ ?>
				<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente','width'=>'12')); ?></a>
				<?php }
				echo $form->sclitipo->output.$form->upago->output; ?></td>
			<td class="littletablerow" style='background:#E0E6F8;'>
				<div id='nombre_val' style='text-align:left;font-weight:bold;white-space:nowrap;'><?php echo (!empty($form->sclitiva->value))? '('.$form->sclitiva->value.') ':'' ; echo $form->nombre->value;  ?>&nbsp;</div>
				<div id='direc_val'  class='tooltip'><?php echo $form->direc->value; ?></div><?php echo $form->direc->output; ?>
			</td>
			<td class="littletablerow" style='width:25px;background:#E0E6F8;text-align:right;'>RIF/CI</td>
			<td class="littletablerow" style='width:75px;background:#E0E6F8;'><b id='rifci_val'><?php echo $form->rifci->value; ?></b><?php echo $form->rifci->output;   ?>&nbsp;</td>
			<td class="littletablerow">Vence:</td>
			<td class="littletablerow"><?php echo dbdate_to_human($sfacreg['vence']);   ?></td>
		</tr><tr>
			<td class="littletablerow"><?php echo $form->almacen->label;  ?></td>
			<td class="littletablerow" colspan='2' style='text-align:left'><?php echo $form->almacen->output; ?>
			<?php if($moddias == 'S' || $manual == 'S'){ ?>
			 D&iacute;as de Cr&eacute;dito <?php echo $form->dias->output; ?>
			<?php } ?>
			</td>
			<td class="littletablerow"><?php echo $form->fecha->label;    ?></td>
			<td class="littletablerow"><?php echo $form->fecha->output;   ?></td>
			<td class="littletablerow"><?php echo $form->orden->label;    ?></td>
			<td class="littletablerow"><?php echo $form->orden->output;   ?></td>
		</tr>
	</table>
<?php } ?>


<?php echo $form->bultos->output; ?>
<div id='efecha' style='display:none;'></div>
<table style="width:100%;border-collapse:collapse;padding:0px;">
	<tr>
		<td style='text-align:left'>
		<div id='ditems01' style='overflow:auto;border: 1px solid #0B3861;background: #FAFAFA;height:305px;width:100%;'>
		<table style='width:100%;' border='0' cellpadding='0' cellspacing='0'>
			<tr id='__INPL__'>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:63pt;'><b>C&oacute;digo</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:30pt;'><b>Lote</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;'><b>Descripci&oacute;n</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:40pt;'><b>Cant.</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:50pt;'><b>Precio</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:20pt;'><b>-%</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:50pt;'><b>Importe</b></td>
				<td class="littletableheaderdet" style='background:#0B3861;color:white;width:50pt;'><b>Importe$</b></td>
				<?php if($form->_status!='show') {?>
					<?php if($_modifica){?>
					<td  class="littletableheaderdet"  style='background:#0B3861;text-align:center;color:white;'><a href='#' id='addlink' onclick="add_sitems()" title='Agregar otro articulo'><?php echo img(array('src' =>"images/agrega4.png", 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
					<?php } else echo '&nbsp;';   ?>
				<?php } ?>
			</tr>
			<?php for($i=0;$i<$form->max_rel_count['sitems'];$i++) {
				$it_codigo  = "codigoa_${i}";
				$it_lote    = "lote_${i}";
				$it_flote   = "flote_${i}";
				$it_desca   = "desca_${i}";
				$it_cana    = "cana_${i}";
				$it_preca   = "preca_${i}";
				$it_descu   = "descu_${i}";
				$it_importe = "tota_${i}";
				$it_iva     = "itiva_${i}";
				$it_peso    = "sinvpeso_${i}";
				$it_tipo    = "sinvtipo_${i}";
				$it_ultimo  = "ultimo_${i}";
				$it_detalle = "detalle_${i}";
				$it_pond    = "pond_${i}";
				$it_combo   = "combo_${i}";
				$it_modides = "sinvmodides_${i}";
				$it_clave   = "sinvclave_${i}";
				$it_despacha= "despacha_${i}";
				$it_maxven  = "sinvmaxven_${i}";
				$it_minven  = "sinvminven_${i}";
				$it_barra   = "itbarra_${i}";
				if($sfacdolar=='S'){
					$it_imported = "imported_${i}";
				}
				$pprecios='';
				for($o=1;$o<5;$o++){
					$it_obj   = "precio${o}_${i}";
					$pprecios.= $form->$it_obj->output;
				}
				$pprecios .= $form->$it_iva->output;
				$pprecios .= $form->$it_peso->output;
				$pprecios .= $form->$it_tipo->output;
				$pprecios .= $form->$it_combo->output;
				$pprecios .= $form->$it_modides->output;
				$pprecios .= $form->$it_clave->output;
				$pprecios .= $form->$it_despacha->output;
				$pprecios .= $form->$it_maxven->output;
				$pprecios .= $form->$it_minven->output;
				$pprecios .= $form->$it_barra->output;
			?>
			<tr id='tr_sitems_<?php echo $i; ?>' ondblclick="marcar(this)">
				<td class="littletablerow" align="left" ><?php echo $form->$it_codigo->output; ?></td>
				<td class="littletablerow" align="left" ><?php echo $form->$it_lote->output; ?></td>

				<td class="littletablerow" align="left" ><?php
					if($form->_status=='show' && strlen($form->$it_detalle->value)>0){
						echo  '<pre>'.htmlspecialchars($form->$it_detalle->value).'</pre>';
					}else{
						echo $form->$it_desca->output.$form->$it_detalle->output;
					}
				?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_cana->output;   ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_preca->output;  ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_descu->output;  ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_importe->output.$pprecios;?></td>
				<?php

				//Importe en dolares
				if($sfacdolar=='S'){ ?>
					<td class="littletablerow" align="right"><?php echo $form->$it_imported->output; ?></td>
				<?php
				}


				?>
				<?php if($form->_status!='show') {?>
				<td class="littletablerow" style="text-align:center">
<?php if($_modifica){ ?>
					<a href='#' id="adel_sitems_<?php echo $i ?>" title='Eliminar fila' onclick='del_sitems(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a>
<?php } else echo '&nbsp;';   ?>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>
		</table>
<?php
if(isset($manual)){
	if($manual == 'S'){
		echo '<p style="text-align:center;font-size:2em;font-weight:bold;margin:0;background-color:#9FF781;color:red">- DOCUMENTO MANUAL -<br><span style="font-size:0.6em;font-weight:normal">Utilice esta opci&oacute;n <b>solo si</b> el documento fue hecho a <b>mano</b> usando un talonario <b>manual</b></span></p>';
	}
}
?>
		</div>
		<div id='formapago' style='display:none;overflow:auto;background: #FAFAFA;height:280px;width:100%;'>
		<table style="border-collapse:collapse;padding:0px;border: 1px solid #0B3861;width:100%;">
			<tr>
				<td>
					<table style="width:100%;border-collapse:collapse;padding:0px;font-size:12px;">
						<tr>
							<td style='text-align:left;'><b>TASAS DE CAMBIO:</b></td>
							<td style='width:13%;text-align:right;background:#C1F792;'><b>US Dolar: </b></td>
							<td style='width:13%;text-align:left;background: #C1F792;'><b><?php echo nformat($tasa,5); ?></b></td>
							<td style='width:13%;text-align:right;background:#C0C0FA;'><b>Euros: </b></td>
							<td style='width:13%;text-align:left;background: #C0C0FA;'><b><?php echo nformat($tasae,5); ?></b></td>
							<td style='width:13%;text-align:right;background:#FFEFD2;'><b>Pesos: </b></td>
							<td style='width:13%;text-align:left;background: #FFEFD2;'><b><?php echo nformat($tasap,5); ?></b></td>
						</tr>
					</table>
					
				</td>
			</tr><tr>
				<td>
				<div style='overflow:auto;background: #FAFAFA;height:190px;width:100%;'>
					<table id='sfpatable' style="width:100%;border-collapse:collapse;padding:0px;">
						<caption id='titlepag' class="littletableheaderdet" colspan='8' style='text-align:center;font-weight:bold;background:#0B3861;'>Forma de pagos multiples</caption>
						<tr id='__ITPL__sfpa'>
							<td class="littletableheaderdet">Tipo</td>
							<td class="littletableheaderdet">Moneda</td>
							<!--td class="littletableheaderdet">Requerido</td-->
							<td class="littletableheaderdet">Recibido</td>
							<td class="littletableheaderdet">MontoBs</td>
							<td class="littletableheaderdet" style='cursor: pointer;' title='Aplicar PIGTF' onclick='pigtf();'>P IGTF</td> 
							<td class="littletableheaderdet">N&uacute;mero</td>
							<td class="littletableheaderdet">Banco</td>
							<?php if($form->_status!='show') {?>
								<td class="littletableheaderdet" align='center'><a href='#' onclick="add_sfpa()" title='Agregar otro pago'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar otro producto', 'title' => 'Agregar otro producto', 'border'=>'0')); ?></a></td>
							<?php } ?>
						</tr>
						<?php
						for($i=0; $i < $form->max_rel_count['sfpa']; $i++) {
							$tipo      = "tipo_${i}";
							$moneda    = "moneda_${i}";
							$requerido = "requerido_${i}";
							$montod    = "montod_${i}";
							$monto     = "monto_${i}";
							$numref    = "numref_${i}";
							$banco     = "banco_${i}";
							$igtf      = "igtf_${i}";
							$percep    = "percep_${i}";
						?>
						<tr id='tr_sfpa_<?php echo $i; ?>' style='vertical-align:top' >
							<td class="littletablerow" nowrap        ><?php echo $form->$tipo->output   ?></td>
							<td class="littletablerow"               ><?php echo $form->$moneda->output ?></td>
							<!--td class="littletablerow"               ><?php echo $form->$requerido->output ?></td-->
							<td class="littletablerow" align="right" ><?php echo $form->$montod->output  ?></td>
							<td class="littletablerow" align="right" ><?php echo $form->$monto->output  ?></td>
							<td class="littletablerow" align="right" ><?php echo $form->$igtf->output  ?></td>
							<td class="littletablerow"               ><?php echo $form->$numref->output ?></td>
							<td class="littletablerow"               ><?php echo $form->$banco->output.$form->$percep->output;  ?></td>
							<?php if($form->_status!='show') {?>
								<td class="littletablerow" align="center"><a href='#' id="adel_sfpa_<?php echo $i ?>" onclick="del_sfpa(<?php echo $i; ?>);return false;"><?php echo img('images/delete.png'); ?></a></td>
							<?php } ?>
						</tr>
						<?php } ?>

					</table>
				</div>
				</td>
			</tr><tr>
				<td style='text-align:left;border-top-style: solid;'>
					<table style='overflow:auto;width:99%;margin-left:auto;margin-right:auto;font-size: 14px;border: 1px outset #000000;' id="tableresta">
						<tr>
							<td style='width:60px;font-size:14px;font-weight:bold;'>Total+IGTF</td>
							<td><div style='float:left;text-align:left;font-weight:bold;color:green' id='format_totali'>0,00</div></td>
							<td      style='width:60px;font-size:14px;font-weight:bold;'>Restantes</td>
							<td      style='float:right;text-align:right;font-weight:bold;font-size:1.0em'>USD: </td>
							<td><div style='float:left;text-align:left;font-weight:bold;color:green' id='format_montod'>0,00</div></td>
							<td      style='float:right;text-align:right;font-weight:bold;font-size:1.0em'>EUR: </td>
							<td><div style='float:left;text-align:left;font-weight:bold;font-size:1.0em;color:#111180' id='format_montoe'>0,00</div></td>
							<td      style='float:right;text-align:right;font-weight:bold;font-size:1.0em'>COP: </td>
							<td><div style='float:left;text-align:left;font-weight:bold;font-size:1.0em;color:#C3AD19' id='format_montop'>0,00</div></td>
							<td      style='float:right;text-align:right;font-weight:bold;'>VES: </td>
							<td><div style='float:left;text-align:left;font-weight:bold;font-size:1.0em;' id='format_monto'>0,00</div></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		</div>
		<div id='fpefectivo' style='display:none;overflow:auto;background: #FAFAFA;height:280px;width:100%;'>
			<table style='border-collapse:collapse;padding:0px;border:1px solid #0B3861;'>
				<tr><td class='littletableheaderdet' colspan='3' style='text-align:center;font-size:18px;font-weight:bold;background:#0B3861;'>PAGO EN EFECTIVO</td></tr>
				<tr>
					<td class='littletableheader' valign='top' style='width:85px'><?php echo $form->pagacon->label; ?>&nbsp;</td>
					<td class='littletablerow'    valign='top'><?php echo $form->pagacon->output; ?></td>
					<td class='littletablerow'    valign='top'>$<?php echo $form->pagacond->output; ?></td>
				</tr><tr>
					<td class='littletableheader'>Cambio</td>
					<td class='littletablerow'><div id='vuelto'  style='font-size:16px;font-weight:bold;text-align:right'>0</div></td>
					<td class='littletablerow'><div id='vueltod' style='font-size:16px;font-weight:bold;text-align:right'>0</div></td>
				</tr><tr>
					<td colspan='2' style='text-align:right'>
						<input name='bpagar' value='Ver art&iacute;culos' onclick="fpaga('-')" class='button' type='button'>
					</td>
				</tr>
			</table>
		</div>
		</td>
		
		
<?php if($form->_status!='show') { $referen=$form->referen->value; ?>
		<td valign='top' rowspan='2' align='right' <?php if($form->_status!='show') {?> style="width:150px;" <?php } ?>>


<?php if($pidescu == 'S'){ ?>
			<table style='width:100%;border-collapse:collapse;padding:0px;border: 1px outset #9AC8DA;'>
				<tr>
					<td class="littletablerow"    align='center' colspan='5'   style='text-align:center;font-size:18px;font-weight:bold;background:#0B3861;color:#FFF;'>Descuentos % </td>
				</tr><tr>
					<td class="littletablerow"    align='center' style='background:#CFCFCF;'><?php echo $form->descu1->output; ?></td>
					<td class="littletablerow"    align='center' style='background:#CFCFCF;'>+</td>
					<td class="littletablerow"    align='center' style='background:#CFCFCF;'><?php echo $form->descu2->output; ?></td>
					<td class="littletablerow"    align='center' style='background:#CFCFCF;'>+</td>
					<td class="littletablerow"    align='center' style='background:#CFCFCF;'><?php echo $form->descu3->output; ?></td>
				</tr>
			</table>
<?php } ?>
			<table style='width:100%;border-collapse:collapse;padding:0px;border: 1px outset #9AC8DA;'>
				<tr>
					<td id='titlesfpa' colspan='2' style='text-align:center;font-size:18px;font-weight:bold;background:#0B3861;color:#FFF;'>FORMA DE PAGO</td>
				</tr><tr>
					<td><input id='referenp' name='referen' value='P' type='radio' onclick='chreferen()' <?php echo ($referen=='P' || empty($referen))? 'checked="checked"':''; ?>><label for='referenp'>Pendiente</label></td>
					<td><input id='referene' name='referen' value='E' type='radio' onclick='chreferen()' <?php echo ($referen=='E')? 'checked="checked"':''; ?>><label for='referene'>Efectivo</label></td>
				</tr><tr>
					<td><input id='referenm' name='referen' value='M' type='radio' onclick='chreferen()' <?php echo ($referen=='M')? 'checked="checked"':''; ?>><label for='referenm'>M&uacute;ltiple</label></td>
					<td><input id='referenc' name='referen' value='C' type='radio' onclick='chreferen()' <?php echo ($referen=='C')? 'checked="checked"':''; ?>><label for='referenc'>Cr&eacute;dito</label></td>
				</tr>
			</table>
<?php
	if( $form->origen->value == 'PFAC') { ?>
			<table style='width:100%;border-collapse:collapse;padding:0px;border: 1px outset #9AC8DA;'>
				<tr>
					<td><?php echo $form->auser->label; ?></td>
					<td><?php echo $form->auser->output; ?></td>
				</tr>
				<tr>
					<td><?php echo $form->clave->label; ?></td>
					<td><?php echo $form->clave->output; ?></td>
				</tr>
			</table>
<?php
	}
} ?>
		<?php
			echo $form->sclisucu->output;
			$vreduiva = $this->datasis->traevalor('REDUIVA');
			if($vreduiva=='S'){
				echo $form->reduiva->output.'% '.$form->pelectro->label.$form->pelectro->output.br();
				echo '-'.$form->rebamonto->output;
			}
		?>
		<br>

		<div id='informa'></div>
		<div id='gestion'></div>
		<?php
		if($form->_status=='show' && !empty($form->nromanual->value)){
			echo $form->nromanual->label.': <b>'.$form->nromanual->output.'</b>';
		}
		?>
		<div style='text-align:center;background:#F4F390;width:100%;'><?php echo $form->peso->label.' Total: <b>'.$form->peso->output.'</b>'; ?></div>
		</td>
	</tr><tr>
		<td>
			<div style='overflow:auto;border: 1px solid #0B3861;background: #FAFAFA;width:100%;'>
			<table style='width:100%;border-collapse:collapse;padding:0px;'>
				<tr>
					<td class='littletablerow'    align='left'   style='background:#CFCFCF;width:30px;'><span><?php echo $form->descuento->label;  ?></span></td>
					<td class='littletablerow'    align='center' style='background:#CFCFCF;'><b id='descuentomon_val' ondblclick='apldes();' style='cursor: hand'></b><?php echo $form->descuento->output; ?></td>
					<td class='littletableheader' align='right'><?php echo $form->totals->label; ?></td>
					<td class='littletablerow'    align='right'  style='font-size:14px;'><b id='totals_val'><?php echo nformat($form->totals->value); ?></b><?php echo $form->totals->output; ?></td>
					<td class='littletableheader' align='right'>Sub-Total<?php echo $monesim; ?></td>
					<td class='littletablerow'    align='right'  style='font-size:14px;color:#008000'><b id='totals_d'><?php echo $totals_d;?></b></td>
				</tr>
				<tr>
					<td colspan='2' class='littletablerow' align='center' style='background:#CFCFCF;width:30px;color:green'>Cambio de Hoy</td>
					<td class='littletableheader' align='right'><?php echo $form->ivat->label;    ?></td>
					<td class='littletablerow'    align='right' style='font-size:14px;'><b id='ivat_val'><?php echo nformat($form->ivat->value); ?></b><?php echo $form->ivat->output; ?></td>
					<td class='littletableheader' align='right'>I.V.A<?php echo $monesim; ?></td>
					<td class='littletablerow'    align='right' style='font-size:14px;color:#008000'><b id='iva_d'><?php echo $iva_d;?></b></td>
				</tr>
				<tr>
					<td colspan='2'  align='center'  style='background:#CFCFCF;width:30px;color:green;font-weight:bold;font-size:14px'><?php echo nformat($tasadolar); ?></td>
					<td class='littletableheader' align='right'><?php echo $form->totalg->label;  ?></td>
					<td class='littletablerow'    align='right' style='font-size:14px;'><b id='totalg_val'><?php echo nformat($form->totalg->value); ?></b><?php echo $form->totalg->output; ?></td>
					<td class='littletableheader' align='right'>Total<?php echo $monesim; ?></td>
					<td class='littletablerow'    align='right' style='font-size:14px;color:#008000'><b id='totalg_d'><?php echo $totalg_d;?></b></td>
				</tr>
			</table>
			<table style='width:100%'><tr>
				<td rowspan='3' class='littletableheader' valign='top' width='200'>
					<?php echo $form->observa->label; ?>
					<?php echo $form->observa->output; ?>
				</td>
				<td rowspan='3' class='littletablerow'    valign='center'><?php echo $form->tipo_doc->output; ?> <?php echo $_modifica.' '.$form->_status; ?></td>
				</tr><tr>
				<td style='background:white;'><a href='#' style='background:#FFFF00;' onclick="abolivar()" title='Convertir precios a BsV.'><?php echo img(array('src' =>'images/MonBs.jpeg',  'height' => 25, 'alt'=>'Convertir precios a BsV.', 'title' => 'Convertir precios a BsV.', 'border'=>'0')); ?></a></td>
				</tr><tr>
				<td style='background:white;' width="20"><a href='#' style='background:#09FF00;' onclick="adolar()"   title='Convertir precios a US$.'><?php echo img(array('src' =>'images/MonUSD.jpeg', 'height' => 25, 'alt'=>'Convertir precios a US$.', 'title' => 'Convertir precios a US$.', 'border'=>'0')); ?></a></td>
			</tr></table>
			</div>
		</td>
	</tr>
</table>

<?php echo $form_end; ?>
<div id='pedpen'></div>

<?php
if($form->_status=='show'){
	$transac=$form->get_from_dataobjetct('transac');
	$canasmov = intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM smov WHERE transac='.$this->db->escape($transac)));
	if($canasmov>0){
?>
<br>
<table  width='100%' style='margin:0;width:100%;' >
	<tr>
		<td colspan=10 class='littletableheader'>Movimientos relacionados</td>
	</tr>
	<?php
	$sql[]='SELECT cod_cli, nombre,tipo_doc, numero, monto, observa1 FROM smov WHERE transac='.$this->db->escape($transac).' ORDER BY num_ref,cod_cli';
	foreach($sql as $mSQL){
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
	?>
	<tr>
		<td class='littletablerowth' ><?php echo $row->cod_cli.' '.$row->nombre;    ?></td>
		<td class='littletablerowth' align='center'><?php echo $row->tipo_doc; ?></td>
		<td class='littletablerow'   ><?php echo $row->numero;   ?></td>
		<td class='littletablerowth' ><?php echo $row->observa1; ?></td>
		<td class='littletablerow'   align='right'><?php echo nformat($row->monto);?></td>
	</tr>
	<?php
			}
		}
	}?>

</table>
<?php
	}
}else{
	echo "<div style='text-align:center;font-weight: bold;' id='infofac'></div>";
}
endif; ?>
