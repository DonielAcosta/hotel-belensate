<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

//**********************************************************************
//Valiable para dolarizacion
//
$scstdolar=$this->datasis->traevalor('SCSTDOLARIZADA','(S/N)Muestra modulo de compras con campos dolarizados');
$idscst = 0;
if($form->_status=='show') $idscst = $this->uri->segment($this->uri->total_segments());
//
//**********************************************************************
$this->load->library('jsmin');

$container_bl=(count($form->_button_container['BL'])>0)? $form->_button_container['BL'][0]:'';
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:
$aplrete=false;
$campos=$form->template_details('itscst');
$scampos  ='<tr id="tr_itscst_<#i#>"  ondblclick="marcar(this)">';
$scampos .='<td class="littletablerow" align="center" >'.$campos['posicion']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['codigo']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" ><b id="it_descrip_val_<#i#>"></b> <span id="it_tiva_<#i#>"></span>'.$campos['descrip']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['cantidad']['field'].$campos['apldesc']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['costo']['field'].$campos['aplica']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['importe']['field'];
//if($scstdolar=='S') $scampos .='<td class="littletablerow" align="right">'.$campos['endolar']['field'];
$scampos .= $campos['sinvpeso']['field'].$campos['sinvtipo']['field'].$campos['iva']['field'].$campos['nentrega']['field'].$campos['lote']['field'].'<div >'.$campos['flote']['field'].'</div>'.$campos['marcado']['field'].'</td>';
$scampos .='<td class="littletablerow" align="center"><a href=# onclick="del_itscst(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';

$campos=$form->js_escape($scampos);

$ccampos=$form->detail_fields['gereten'];
$cgereten ='<tr id="tr_gereten_<#i#>">';
$cgereten.=' <td class="littletablerow" nowrap>       '.$ccampos['codigorete']['field'].'</td>';
$cgereten.=' <td class="littletablerow" align="right">'.$ccampos['base']['field']      .'</td>';
$cgereten.=' <td class="littletablerow" align="right">'.$ccampos['porcen']['field']    .'</td>';
$cgereten.=' <td class="littletablerow" align="right">'.$ccampos['monto']['field']     .'</td>';
$cgereten.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_gereten(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$cgereten=$form->js_escape($cgereten);

$cscstordc = $form->detail_fields['scstordc']['ordc']['field'];
$cscstordc = $form->js_escape($cscstordc);

$scstpolit = $this->datasis->traevalor('SCSTPPAGOPOLIT');
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

$vreduiva = $this->datasis->traevalor('REDUIVA');
echo $form_begin;
if($form->_status!='show'){

	$rete=array();
	$mSQL='SELECT TRIM(codigo) AS codigo,TRIM(CONCAT_WS("-",codigo,activida)) AS activida ,base1,tari1,pama1,TRIM(tipo) AS tipo FROM rete ORDER BY codigo';
	$query = $this->db->query($mSQL);
	if ($query->num_rows() > 0){
		foreach ($query->result() as $row){
			$ind='_'.$row->codigo;
			$rete[$ind]=array($row->activida,$row->base1,$row->tari1,$row->pama1,$row->tipo);
		}
	}
	$json_rete=json_encode($rete);

	$sql='SELECT TRIM(a.codbanc) AS codbanc,tbanco FROM banc AS a';
	$query = $this->db->query($sql);
	$comis=array();
	if ($query->num_rows() > 0){
		foreach ($query->result() as $row){
			$ind='_'.$row->codbanc;
			$comis[$ind]['tbanco']  =$row->tbanco;
		}
	}
	$json_comis=json_encode($comis);
	$contribu= $this->datasis->traevalor('CONTRIBUYENTE');
	$rif     = $this->datasis->traevalor('RIF');

	$_ivas   = $this->datasis->ivaplica();
?>
<script language="javascript" type="text/javascript">
var itscst_cont =<?php echo $form->max_rel_count['itscst']; ?>;
var tasa_general=<?php echo $alicuota['tasa'];     ?>;
var tasa_reducid=<?php echo $alicuota['redutasa']; ?>;
var tasa_adicion=<?php echo $alicuota['sobretasa'];?>;
var gereten_cont=<?php echo $form->max_rel_count['gereten'];?>;
var tservicio   = 0;
var oaplrete    = <?php echo $form->aplrete->value; ?>;
var cexento     = 0;
var cgenera     = 0;
var civagen     = 0;
var creduci     = 0;
var civared     = 0;
var cadicio     = 0;
var civaadi     = 0;
var montotot    = 0;
var montoiva    = 0;

var comis     = <?php echo $json_comis; ?>;
var rete      = <?php echo $json_rete;  ?>;
var ctimeout  = -1;
var actcodigo = '';
var hertolera = <?php echo $tolera;  ?>;
var ajmanual  = false;
var indice    = 0;

<?php if($vreduiva=='S'){ ?>
var man_reduiva = false;
<?php } ?>
$(function(){
	$('.inputnum').numeric(".");

	$('#fecha').datepicker({   dateFormat: 'dd/mm/yy' });
	$('#vence').datepicker({   dateFormat: 'dd/mm/yy' });
	$('#actuali').datepicker({ dateFormat: 'dd/mm/yy' });
	$('#flote').datepicker({   dateFormat: 'dd/mm/yy' });

	$('idlotes').hide();

	$('#fecha').change(function (){
		var tipo=$('#tipo_doc').val();
		if(tipo=='FC'){
			var femi = $("#fecha").val();
			calicuotas(femi);
			femi1 = femi.replace(/\//g, "");
			$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+femi1+"/oficial", 
			function( data ) {
				var json  = JSON.parse(data);
				tasad     = json.cambio;
				$("#cdolar").val(tasad);
			});
		}
	});

	if ( $('#moneda').val() == 'USD'){
		cmoneda();
	}

	<?php if($vreduiva=='S'){ ?>
	$("#reduiva_val").attr('title','Doble click para cambiar el % de rebaja manualmente');
	$("#reduiva_val").css('cursor','pointer');
	$("#reduiva_val").dblclick(function(){
		if($('#pelectro').is(':checked')){
			var tipo_doc=$('#tipo_doc').val();
			if(tipo_doc=='NC'){ return false; }

			var reduiva = Number($("#reduiva").val());
			if(reduiva==3){
				$("#reduiva").val(5);
				$("#reduiva_val").text(5);
				man_reduiva = true;
			}else if(reduiva==5){
				$("#reduiva").val(3);
				$("#reduiva_val").text(3);
				man_reduiva = true;
			}
			totalizar();
		}
	});

	//Detecta si fue alterado manualmente
	if($('#pelectro').is(':checked')){
		var montop  = <?php echo floatval($form->montotot->value);?>;
		var rreduiva= <?php echo floatval($form->reduiva->value);?>;
		if((montop>2000000 && rreduiva==3) || (montop<=2000000 && rreduiva==5)){
			man_reduiva=true;
		}
	}
	<?php } ?>

	totalizar();
	for(var i=0;i < <?php echo $form->max_rel_count['itscst']; ?>;i++){
		pos = $("#posicion_"+i).val();
		if(pos==''){
			$("#posicion_"+i).val(getpos());
		}
		autocod(i.toString());

		var ittipo=$("#sinvtipo_"+i).val();
		if(ittipo.substr(0,1)=='S'){
			$('#cantidad_'+i).prop( 'type','hidden');

			$('#apldesc_'+i).show();
			$('#aplica_'+i).show();
			$('#costo_'+i).hide();
		}else{
			$('#cantidad_'+i).prop( 'type','input');

			$('#apldesc_'+i).hide();
			$('#aplica_'+i).hide();
			$('#costo_'+i).show();
		}
	}

	$("#montotot").keypress(function(){
		ajmanual = true;
	});

	$("#montoiva").keypress(function(){
		ajmanual = true;
	});

	$("#montotot").focusout(function(){
		cmontotot();
	});

	$("#montoiva").focusout(function(){
		cmontoiva();
	});

	$('input[name^="posicion_"]').focus(function(e) {
		$(this).select();
	});

	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
			var nom=this.name
			var pos=this.name.lastIndexOf('_');
			if(pos>0){
				var ind = this.name.substring(pos+1);
				$('#costo_'+ind).focus();
				$('#costo_'+ind).select();
			}
			return false;
		}
	});

	$('input[name^="costo_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itscst();
			return false;
		}
	});

	$('input[name^="importe_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itscst();
			return false;
		}
	});

	$('#proveed').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasprv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term, "tipo":"M"},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#nombre').val('');
							$('#nombre_val').text('');
							$('#proveed').val('');
							$('#sprvreteiva').val('0');
							$('#sprvdirec').text('');
						}else{
							if(data.length==1){
								$('#proveed').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
								$('#proveed').autocomplete('close');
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
			$("#proveed").attr("readonly", "readonly");
			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text(ui.item.nombre);
			$('#proveed').val(ui.item.proveed);
			$('#sprvreteiva').val(ui.item.reteiva);
			$('#sprvdirec').text(ui.item.direc);
			setTimeout(function(){ $("#proveed").removeAttr("readonly"); }, 1500);
			$('#serie').change();
			post_modbus_sprv();
		}
	});

	$('#serie').change(function (){
		var proveed = $('#proveed').val();
		var numero  = $('#serie').val();
		var tipo    = $('#tipo_doc').val();

		if(numero!='' && proveed!='' && tipo!=''){
			$.ajax({
				url: "<?php echo site_url('ajax/scstdupli'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'proveed' : proveed, 'numero': numero, 'tipo_doc':tipo},
				success: function(data){
					if(data.status=='A'){
						$.prompt("<span style='font-size:1.5em'>Ya existe un registro con el mismo n&uacute;mero y el mismo proveedor de fecha <b>"+data.fecha+"</b>, control <b>"+data.nfiscal+"</b> y monto <b>"+nformat(data.monto,2)+"</b></span>", {
							title: "Posible registro duplicado",
							buttons: { "Continuar": true }
						});
					}
				},
			});
		}
	});
	chtipodoc();

	$('#fafecta').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscascstdev'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term, "sprv":$('#proveed').val()},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#fafecta').val('');
							$('#feafecta').val('');
							$('#aplrete').val(oaplrete);
							$('#reduiva').val('0');
							<?php if($vreduiva=='S'){ ?>
							if(ui.item.reduiva>0){
								$('#pelectro').prop('checked', false);
							}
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
			$('#fafecta').attr("readonly", "readonly");
			$('#fafecta').val(ui.item.value);
			$('#feafecta').val(ui.item.fecha);
			$('#aplrete').val(ui.item.aplrete);
			$('#reduiva').val(ui.item.reduiva);
			<?php if($vreduiva=='S'){ ?>
			if(ui.item.reduiva>0){
				$('#pelectro').prop('checked', true );
			}else{
				$('#pelectro').prop('checked', false);
			}
			<?php } ?>
			if(ui.item.control!=''){
				$('#sprvreteiva').val(ui.item.reteiva);
				truncate();
				$("#tipo_doc").val('NC');
				$.ajax({
					url: "<?php echo site_url('ajax/buscaitscstdev'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'q':ui.item.control},
					success: function(data){
						$.each(data,
							function(id, val){
								add_itscst();
								$('#posicion_'+id).val(val.posicion);
								$('#codigo_'+id).val(val.codigo);
								$('#descrip_'+id).val(val.descrip);
								$('#it_descrip_val_'+id).text(val.descrip);
								$('#iva_'+id).val(val.iva);
								$('#sinvpeso_'+id).val(val.peso);
								$('#sinvtipo_'+id).val(val.tipo);
								$('#costo_'+id).val(val.pond);
								$('#marcado_'+id).val(val.marcado);
								$('#cantidad_'+id).val(val.cana);

								nind=Number(id);
								post_modbus_sinv(nind);
							}
						);
					},
				});

				if(ui.item.msj != null){
					//$.prompt(ui.item.msj);
					alert(ui.item.msj);
				}
			}
			calicuotas(ui.item.fecha);
			setTimeout(function(){ $("#fafecta").removeAttr("readonly"); }, 1500);
		}
	});

	pintane();
	activadesc();
});

function cmoneda(){
	var cdolar = Number($('#cdolar').val());
    var moneda = $('#moneda').val();
	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			if (moneda=='USD'){
				tp1=roundNumber(Number($("#costo_"+ind).val())/cdolar,2);
			} else {
				tp1=roundNumber(Number($("#costo_"+ind).val())*cdolar,2);
			}
			
			$("#costo_"+ind).val(tp1);
			importe(ind);
		}
	});
	totalizar();
}


function pintane(){
	var arr=$('input[name^="nentrega_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			if(this.value!=''){
				ind = this.name.substring(pos+1);

				itnentrega= this.value.trim();
				if(itnentrega!=null){
					$('#codigo_'+ind).attr('readonly','readonly');
					$('#codigo_'+ind).attr('title'   ,'Nota de entrega control '+this.value);
					$('#codigo_'+ind).css('background','#95ACFE');
				}else{
					$('#codigo_'+ind).css('background','#FFFFFF');
				}

			}
		}
	});
}

function calicuotas(femi){
	$.ajax({
		url: "<?php echo site_url('ajax/getivas'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'femision': femi},
		success: function(data){
			var atasa_general = tasa_general;
			var atasa_reducid = tasa_reducid;
			var atasa_adicion = tasa_adicion;

			tasa_general = data.tasa;
			tasa_reducid = data.redutasa;
			tasa_adicion = data.sobretasa;

			if(atasa_general!=tasa_general || atasa_reducid!=tasa_reducid || atasa_adicion!=tasa_adicion){
				var arr=$('input[name^="iva_"]');
				$.each(arr, function(){
					nom=this.name
					pos=this.name.lastIndexOf('_');
					if(pos>0){
						var viva = Number(this.value);
						if(viva>0){
							if(viva==atasa_general){
								this.value=tasa_general;
							}else if(viva==atasa_reducid){
								this.value=tasa_reducid;
							}else if(viva==atasa_adicion){
								this.value=tasa_adicion;
							}
						}
					}
				});
				$('#reteiva').val('0');
				totalizar();
			}
		},
	});
}

function marcar(obj){
	var color = $(obj).css("background-color");
	if(color=='transparent'){
		$(obj).css("background-color", "#FFFF28");
	}else{
		$(obj).css("background-color", 'transparent');
	}
}

function chtipodoc(){
	var femi = '';
	var tipo=$('#tipo_doc').val();
	if(tipo=='NC'){
		femi = $("#feafecta").val();
		$('#td_fafecta').show();
		$('#fafecta').attr('type','text');
		<?php if($scstpolit == 'S'){ ?>
		$('#ppago').attr('type','hidden');
		$('#lppago').hide();
		<?php } ?>
		$('#reteiva').attr('type','text');
		$('#lriva').show();

		$('#divgereten').show();
	}else if(tipo=='FC'){
		femi = $("#fecha").val();
		$('#td_fafecta').hide();
		$('#fafecta').attr('type','hidden');
		<?php if($scstpolit == 'S'){ ?>
		$('#ppago').attr('type','text');
		$('#lppago').show();
		<?php } ?>
		$('#reteiva').attr('type','text');
		$('#lriva').show();

		$('#divgereten').show();
	}else{
		femi = $("#fecha").val();
		$('#td_fafecta').hide();
		$('#fafecta').attr('type','hidden');
		<?php if($scstpolit == 'S'){ ?>
		$('#ppago').attr('type','hidden');
		$('#lppago').hide();
		<?php } ?>
		$('#reteiva').attr('type','hidden');
		$('#lriva').hide();

		$('#divgereten').hide();
	}
	if(femi!=''){
		calicuotas(femi);
	}
}

function importe(id){
	var ind     = id.toString();
	var cana    = Number($("#cantidad_"+ind).val());
	var precio  = Number($("#costo_"+ind).val());

	var cdolar  = Number($("#cdolar").val());

	var iimporte = roundNumber(cana*precio,2);
	var endolar = '';
	if ( cdolar > 0){ endolar=roundNumber(iimporte/cdolar,4);}
	$("#importe_"+ind).val(iimporte);
	$("#endolar_"+ind).val(endolar);
	totalizar();
}

function costo(id){
	var ind     = id.toString();
	var cana    = Number($("#cantidad_"+ind).val());
	var importe = Number($("#importe_"+ind).val());

	if(cana>0){
		var precio  = roundNumber(importe/cana,2);
		$("#costo_"+ind).val(precio);
	}else{
		$("#importe_"+ind).val('0.0');
		$("#endolar_"+ind).text('0.0');
	}
	totalizar(1);
}

function diasinv(ind){
	var pend = Number($('#_codesta').attr('data-pend'));
	var desp = Number($('#_codesta').attr('data-desp'));
	var cant = Number($('#cantidad_'+ind).val());
	var dias = 0;

	var tipo=$('#tipo_doc').val();
	if(tipo=='NC'){
		dias = 0;
	}else{
		var nentr = $('#nentrega_'+ind).val();
		if(nentr!=''){
			cant = 0;
		}

		dias = Math.ceil(desp+(pend*cant));
	}

	if(!isNaN(dias) && dias>0){
		$('#diasinv').text("Días de Inv.: "+dias);
	}else{
		$('#diasinv').text('');
	}
}

function buscarep(id,codigo){
	codigo=codigo.trim();
	var arr=$('input[name^="codigo_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			if(this.value!=''){
				ind     = this.name.substring(pos+1);
				if(ind!=id){
					itcodigo= this.value.trim();
					if(itcodigo==codigo){
						alert('El codigo introducido ya esta repetido ('+codigo+')');
						$('#codigo_'+ind).focus();
						$('#codigo_'+ind).select();
						$('#tr_itscst_'+id).css("background-color", "#FFFF28");
					}
				}
			}
		}
	});
}

function activadesc(){
	var ppago = Number($('#ppago').val());
	var arr   = $('input[name^="apldesc_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			if(this.value!=''){
				ind     = this.name.substring(pos+1);
				stipo   = $("#sinvtipo_"+ind).val();
				if(stipo.substr(0,1)=='S'){
					if(ppago>0){
							$(this).show();
					}else{
						$(this).hide();
					}
				}else{
					$(this).hide();
				}
			}
		}
	});
}

function totalizar(taca){
	var tolera;
    var moneda = $('#moneda').val();

	if(taca){
		tolera = 0;
	}else{
		if(ajmanual)
			tolera = hertolera;
		else
			tolera = 0;
	}
	var iva      =0;
	var totalg   =0;
	var itiva    =0;
	var itpeso   =0;
	var totals   =0;
	var importe  =0;
	var peso     =0;
	var cana     =0;
	var stipo    ='';
	var tdolar   =0;
	var ttdolar  =0;
	var cdolar   = Number($("#cdolar").val());
	var texento  =0;
	var tbase    =0;

	tservicio    =0;
	cexento = cgenera =	civagen = creduci = civared = cadicio = civaadi = montotot = montoiva = 0;

	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			if(this.value!=''){
				ind     = this.name.substring(pos+1);
				stipo   = $("#sinvtipo_"+ind).val();
				cana    = Number($("#cantidad_"+ind).val());
				itiva   = Number($("#iva_"+ind).val());
				importe = Number(this.value);
				itpeso  = Number($("#sinvpeso_"+ind).val());
				if ( cdolar > 0){
					tdolar = tdolar+roundNumber(importe/cdolar,4);
				}
				if(itiva==0){
					$("#it_tiva_"+ind).text('(E)');
				}else if(itiva==tasa_general){
					$("#it_tiva_"+ind).text('(G)');
				}else if(itiva==tasa_reducid){
					$("#it_tiva_"+ind).text('(R)');
				}else if(itiva==tasa_adicion){
					$("#it_tiva_"+ind).text('(A)');
				}

				peso    = peso+(itpeso*cana);
				iva     = importe*(itiva/100);
				totals  = totals+importe;

				if(itiva-tasa_general==0){
					cgenera = cgenera+importe;
					civagen = civagen+iva;
				}else if(itiva-tasa_reducid==0){
					creduci = creduci+importe;
					civared = civared+iva;
				}else if(itiva-tasa_adicion==0){
					cadicio = cadicio+importe;
					civaadi = civaadi+iva;
				}else{
					cexento = cexento+importe;
				}

				if(stipo.substr(0,1)=='S'){
					tservicio = tservicio+importe;
				}
			}
		}
	});

	civas=roundNumber((cgenera*tasa_general+creduci*tasa_reducid+cadicio*tasa_adicion)/100,2);
	montotot = Number($("#montotot").val());
	montoiva = Number($("#montoiva").val());
	porreten = Number($("#sprvreteiva").val());
	tipodoc  = $("#tipo_doc").val();

	$("#peso").val(roundNumber(peso,2));

	if(Math.abs(totals-montotot) >= tolera){
		$("#montotot").val(roundNumber(totals,2));
	}else{
		totals = montotot;
	}
	if(Math.abs(civas-montoiva) >=tolera){
		$("#montoiva").val(roundNumber(civas,2));
		montoiva = civas;
	}else{
		iva = montoiva;
	}


	<?php if($vreduiva=='S'){ ?>
	aplivatar(false);
	var rebamonto = Number($("#rebamonto").val());
	var monnet    = roundNumber(totals+civas-rebamonto,2);
	<?php }else{ ?>
	var monnet    = roundNumber(totals+civas,2);
	<?php } ?>

	<?php
	if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
		$aplrete=true;

		echo "\tvar rretiva   = Number($('#reteiva').val());\n";
		if($vreduiva=='S'){
			echo "\tvar mmontoiva = Number($('#montoiva').val()-rebamonto);\n";
		}else{
			echo "\tvar mmontoiva = Number($('#montoiva').val());\n";
		}
		echo "\tif(rretiva>0){
			var ddiff= roundNumber(mmontoiva-rretiva,2);
			if(ddiff==0){
				porreten=100;
				$('#sprvreteiva').val(porreten);
			}
		}";

		echo "\tvar aplrete=Number($('#aplrete').val());\n";
		echo "\tif(tipodoc=='FC' || (tipodoc=='NC' && aplrete>0)){ ";
		if($vreduiva=='S'){
			echo '$("#reteiva").val(roundNumber((montoiva-rebamonto)*porreten/100,2));';
		}else{
			echo '$("#reteiva").val(roundNumber(montoiva*porreten/100,2));';
		}
		echo '}';
	}
	?>

	if (moneda=='USD'){
		if ( cdolar > 0){
			ttdolar = roundNumber(monnet*cdolar,4);
			idolar  = roundNumber((monnet-totals)*cdolar,4);
		}
		tdolar = roundNumber(ttdolar-idolar,4);

		$("#ttdolar").text('Bs:'+nformat(ttdolar,2));
		$("#tdolar").text('Bs:'+nformat(tdolar,2));
		$("#idolar").text('Bs:'+nformat(idolar,2));
	} else {
		if ( cdolar > 0){
			ttdolar = roundNumber(monnet/cdolar,4);
			idolar  = roundNumber((monnet-totals)/cdolar,4);
		}
		tdolar = roundNumber(ttdolar-idolar,4);
		$("#ttdolar").text('$:'+nformat(ttdolar,2));
		$("#tdolar").text('$:'+nformat(tdolar,2));
		$("#idolar").text('$:'+nformat(idolar,2));
	}

	$("#peso_val").text(nformat(peso,2));
	$("#montotot_val").text(nformat(totals,2));
	
	$("#montonet").val(roundNumber(monnet,2));
	$("#montonet_val").text(nformat(monnet,2));

	$('#mexento').html('Exento: <br>'+nformat(cexento,2));
	$('#mbase').html('Base Imp: <br>'+nformat(monnet-cexento-civas,2));
	//$('#mbase').html('Base Imp: <br>'+nformat(civas,2));

}

//Calcula los montos que van a CxP
function ctotales(){
	var base=0;
	var impu=0;
	base += Number($("#cexento").val());
	base += Number($("#cgenera").val());
	base += Number($("#creduci").val());
	base += Number($("#cadicio").val());

	impu += Number($("#civaadi").val());
	impu += Number($("#civagen").val());
	impu += Number($("#civared").val());

	$("#cstotal").val(roundNumber(base,2));
	$("#ctotal").val(roundNumber(base+impu,2));
	$("#cimpuesto").val(roundNumber(impu,2));

	$("#cimpuesto_val").text(nformat(impu,2));
	$("#ctotal_val").text(nformat(base+impu,2));
	$("#cstotal_val").text(nformat(base,2));
}

function getpos(){
	var arr=$('input[name^="posicion_"]');
	var pivo=valu=0;
	jQuery.each(arr, function(ind,val) {
		valu = Number(this.value);
		if(!isNaN(valu)){
			if(valu>pivo) pivo=valu;
		}
	});
	return pivo+1;
}

function add_itscst(){
	var htm = <?php echo $campos; ?>;
	can = itscst_cont.toString();
	con = (itscst_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__INPL__").after(htm);
	$("#cantidad_"+can).numeric(".");
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    $('#costo_'+can).focus();
			$('#costo_'+can).select();
			return false;
		}
	});

	$("#posicion_"+can).numeric();
	$("#posicion_"+can).val(getpos());
	$("#posicion_"+can).focus(function(e){
		$("#posicion_"+can).select();
	});

	$("#costo_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itscst();
			return false;
		}
	});

	$("#importe_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itscst();
			return false;
		}
	});

	$("#costo_"+can).numeric(".");
	$("#importe_"+can).numeric(".");
	autocod(can);
	$('#codigo_'+can).focus();

	$('#apldesc_'+can).hide();
	$('#aplica_'+can).hide();

	itscst_cont=itscst_cont+1;
	return can;
}

function post_modbus_sinv(nind){
	ind=nind.toString();
	var ittipo=$("#sinvtipo_"+ind).val();
	if(ittipo.substr(0,1)=='S'){
		$('#cantidad_'+ind).val(1);
		$('#cantidad_'+ind).prop( 'type','hidden');
		$('#costo_'+ind).prop( 'type','hidden');
	}else{
		$('#cantidad_'+ind).prop( 'type','input');
		var cana=Number($("#cantidad_"+ind).val());
		if(cana<=0) $("#cantidad_"+ind).val(1);
		$('#cantidad_'+ind).focus();
		$('#cantidad_'+ind).select();
		$('#costo_'+ind).prop( 'type','input');
	}

	$('#it_descrip_val_'+ind).text($('#descrip_'+ind).val());
	buscarep(ind,$("#codigo_"+ind).val());
	importe(nind);
	totalizar();
}

function cmontotot(){
	timecmontotot();
}

function timecmontotot(){
	var totals   = 0;
	var vimporte = $("#montotot").val();
	var iva      = Number($("#montoiva").val());
	var arr      = $('input[name^="importe_"]');
	$.each(arr, function() {
		totals  = totals+Number(this.value);
	});

	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			id  = Number(this.name.substring(pos+1));
			val = Number(this.value);
			part= val/totals;
			$(this).val(roundNumber(vimporte*part,2));
			costo(id);
		}
	});
}

function cmontoiva(){
	var totals = Number($("#montotot").val());
	var iva    = Number($("#montoiva").val());

	<?php
	if($aplrete){

		echo "var aplrete  = Number($('#aplrete').val());\n";
		echo 'var porreten = Number($("#sprvreteiva").val());'."\n";
		echo 'var tipodoc  = $("#tipo_doc").val();'."\n";

		echo "\tvar rretiva   = Number($('#reteiva').val());\n";
		echo "\tvar mmontoiva = Number($('#montoiva').val());\n";
		echo "\tif(rretiva>0){
			var ddiff= roundNumber(mmontoiva-rretiva,2);
			if(ddiff==0){
				porreten=100;
				$('#sprvreteiva').val(porreten);
			}
		}";

		echo "\tif(tipodoc=='FC' || (tipodoc=='NC' && aplrete>0)){ ";
		echo '$("#reteiva").val(roundNumber(iva*porreten/100,2));';
		echo '}';
	}
	?>

	$("#montonet_val").text(nformat(totals+iva,2));
	$("#montonet").val(totals+iva);
}

function post_modbus_sprv(){
	$('#nombre_val').text($('#nombre').val());
	var tipo    = $('#tipo_doc').val();

	$.ajax({
		url: "<?php echo site_url('ajax/ajaxsanncprov'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'clipro' : $("#proveed").val()},
		success: function(data){
			if(data>0){
				alert("Proveedor presenta anticipos y/o NC por un monto de "+nformat(data,2)+" Bs.");
			}
		},
	});

	if(tipo=='FC'){
		$.ajax({
			url: "<?php echo site_url('ajax/traeordc'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'cod_prv' : $("#proveed").val(), 'todos':'S'},
			success: function(data){
				if(data != null){
					var pant  = "<table id='tordc'></table>";

					var promt = $.prompt(pant, {
						position: { width: 450 },
						title: "Ordenes y notas de entrega abiertas",
						buttons: { "Continuar": true },
						submit: function(e,v,m,f){
							var srows = $("#tordc").jqGrid('getGridParam','selarrrow');
							if(srows.length>0){
								var arr_num = [];
								for(var i=0;i < srows.length;i++){
									ret  = $("#tordc").getRowData(srows[i]);
									if(ret.id.search(/^OC_[0-9]+$/i) >= 0){
										arr_num.push(ret.numero);
									}
								}

								$.ajax({
									<?php if($this->datasis->traevalor('ORDCSCST','Cambia la funcion que se trae los items de las ordenes de compra en compras') == 'S'){?>
										url: "<?php echo site_url('ajax/traeitordc2'); ?>",

									<?php } else {?>
										url: "<?php echo site_url('ajax/traeitordc'); ?>",
									
									<?php }?>

									dataType: 'json',
									type: 'POST',
									data: {'ids' : srows},
									success: function(dat){
										if(dat=== null) return false;
										if(dat.length>0){
											truncate();
											var can;
											var item;
											for(var i=0;i < dat.length;i++){
												id   = add_itscst();
												item = dat[i];

												$('#codigo_'+id).val(item.codigo);
												$('#descrip_'+id).val(item.descrip);
												$('#it_descrip_val_'+id).text(item.descrip);
												$('#iva_'+id).val(item.iva);
												$('#sinvpeso_'+id).val(item.peso);
												$('#sinvtipo_'+id).val(item.tipo);
												$('#costo_'+id).val(item.pond);
												$('#marcado_'+id).val(item.marcado);
												<?php if($this->datasis->traevalor('ORDCSCST','Cambia la funcion que se trae los items de las ordenes de compra en compras') == 'S'){?>
													$('#cantidad_'+id).val(item.verificado);
												<?php } else {?>
													$('#cantidad_'+id).val(item.cantidad);
												<?php }?>
												if(item.control!=null){
													$('#nentrega_'+id).val(item.control);
												}

												importe(parseInt(id));
												if(item.activo=='N'){
													$('#tr_itscst_'+id).css("background-color","#FF7A46");
												}else{
													$('#tr_itscst_'+id).css("background-color", "transparent");
												}

												if(item.tipo.substr(0,1)=='S'){
													$('#cantidad_'+id).val(1);
													$('#cantidad_'+id).prop( 'type','hidden');
													$('#costo_'+id).hide();
												}else{
													$('#cantidad_'+id).prop( 'type','input');
													$('#costo_'+id).show();
												}
											}
											$('#observa1').val(item.numas);

											var numero,ret,can;
											var htm = <?php echo $cscstordc; ?>;
											$('input[id^="ordc_"]').remove();
											for(var i=0;i < arr_num.length;i++){
												can = i.toString();
												html = htm.replace(/<#i#>/g,can);
												$("#divgereten").after(html);
												$("#ordc_"+can).val(arr_num[i]);
											}
											pintane();
										}
									},
								});

							}
						}
					});

					$("#tordc").jqGrid({
						datatype: "local",
						height: 230,
						colNames:["id","Tipo","N&uacute;mero","Fecha", "Peso","Monto"],
						colModel:[
							{name:"id"     , index:"id"     , key: true, hidden: true },
							{name:"tipo"   , index:"tipo"   , width:30 , align:"center"},
							{name:"numero" , index:"numero" , width:80 , align:"center"},
							{name:"fecha"  , index:"fecha"  , width:70 , align:"center"},
							{name:"peso"   , index:"peso"   , width:90 , align:"right"  , sorttype:"float"},
							{name:"monto"  , index:"monto"  , width:100, align:"right"  , sorttype:"float"}
						],
						multiselect: true,
						caption: "Seleccione los efectos que desee importar",
						rowNum:20,
						afterInsertRow:
							function( rid, aData, rowe){
								if(aData.tipo == 'OC'){
									$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#166D05" });
								}else{
									$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#95ACFE" });
								}
							},
					});

					for(var i=0;i<data.length;i++){
						$("#tordc").jqGrid('addRowData',data[i].id,data[i]);
					}

				}
			},
		});
	}
}

function del_itscst(id){
	id = id.toString();
	$('#tr_itscst_'+id).remove();
	totalizar();

	var arr = $('input[id^="codigo_"]');
	if(arr.length<=0){
		add_itscst();
	}
}

//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).click(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#cantidad_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#costo_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#importe_'+id).focus(function (){
		var cod = $('#codigo_'+id).val();
		if(cod != ""){
			codesta(cod,id);
		}
	});

	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscascstart/S'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term,'sprv':$('#proveed').val(),'femision':$('#fecha').val(),'moneda':$('#moneda').val()},
				success:
					function(data){
						var sugiere = [];

						if(data.length==0){
							$('#codigo_'+id).val("");
							$('#descrip_'+id).val("");
							$('#it_descrip_val_'+id).text("");
							$('#iva_'+id).val(0);
							$('#sinvpeso_'+id).val(0);
							$('#sinvtipo_'+id).val("");
							$('#costo_'+id).val(0);
							$('#cantidad_'+id).val('');
							$('#marcado_'+id).val('');
						}else{
							if(data.length==1){
								$('#audioclick')[0].play();
								$('#codigo_'+id).data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
								$('#codigo_'+id).autocomplete('close');
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
						}
					},
			});
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo_'+id).attr("readonly", "readonly");

			var cana = Number($("#cantidad_"+id).val());
			var posi = Number($("#posicion_"+id).val());
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			$('#it_descrip_val_'+id).text(ui.item.descrip);
			$('#iva_'+id).val(ui.item.iva);
			$('#sinvpeso_'+id).val(ui.item.peso);
			$('#sinvtipo_'+id).val(ui.item.tipo);
			
			if ( ui.item.formcal=='S'){
				$('#costo_'+id).val(ui.item.standard);
			}else if ( ui.item.formcal=='U'){
				$('#costo_'+id).val(ui.item.ultimo);
			}else{
				$('#costo_'+id).val(ui.item.pond);
			}
			$('#marcado_'+id).val('');

			var ppago = Number($('#ppago').val());
			if(ui.item.tipo.substr(0,1)=='S'){
				$('#cantidad_'+id).val(1);
				$('#cantidad_'+id).prop( 'type','hidden');
				$('#costo_'+id).focus();
				$('#costo_'+id).select();
				if(ppago>0)
					$('#apldesc_'+id).show();
				else
					$('#apldesc_'+id).hide();
				
				$('#aplica_'+id).show();
				$('#costo_'+id).hide();
				$('#apldesc_'+id).attr('checked', true);
			}else{
				$('#cantidad_'+id).prop( 'type','input');
				if(cana<=0) $("#cantidad_"+id).val('1');
				$('#cantidad_'+id).focus();
				$('#cantidad_'+id).select();
				$('#apldesc_'+id).hide();
				$('#aplica_'+id).hide();
				$('#costo_'+id).show();
			}

			if(posi<=0) $("#posicion_"+id).val(Number(id)+1);

			importe(parseInt(id));
			if(ui.item.activo=='N'){
				$('#tr_itscst_'+id).css("background-color","#FF7A46");
			}else{
				$('#tr_itscst_'+id).css("background-color", "transparent");
			}

			setTimeout(function() {  $('#codigo_'+id).removeAttr("readonly"); }, 1500);
			buscarep(id,ui.item.codigo);
			codesta(ui.item.codigo,id);
		},
		open: function() { $('#codigo_'+id).autocomplete("widget").width(420) }
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $( "<li>" )
		.append( "<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td> " + item.codigo + "</td><td>Alt:</td><td>" + item.alterno+"</td><td>Ultimo: </td><td><b>" + item.ultimo + "</b></td><td>Exist.:</td><td>" + item.existen + "</td><td></td></tr></table></a>" )
		.appendTo( ul );
	};
;
}

function codesta(mcodigo,ind){
	$('#idlotes').show();
	can = ind.toString();
	indice = ind;
	if(actcodigo != mcodigo){
		$.post( "<?php echo site_url('ajax/codesta'); ?>/", {mCOD: mcodigo})
		.done( function( data ) {
			$('#idcodesta').html(data);
			actcodigo = mcodigo;
			diasinv(ind);

			var vcost = Number($('#_codesta').attr('data-costo'));
			if(!isNaN(vcost)){
				var valor = $("#costo_"+ind).val();
				if(valor==''){
					$("#costo_"+ind).val(vcost);
					importe(ind);
					$("#costo_"+ind).select();
				}
			}
		});
	}else{
		diasinv(ind);
	}
	//Actualiza lote
	$('#lote' ).val( $("#lote_"  + can).val());
	$('#flote').val( $("#flote_" + can).val());
	$('#pvp'  ).val( $("#marcado_"+can).val());
}

$("#lote").focusout(function(){
	can = indice.toString();
	texto = $("#lote").val();
	$("#lote_"+can).val(texto);
});
$("#flote").change(function(){
	can = indice.toString();
	texto = $("#flote").val();
	$("#flote_"+can).val(texto);
});
$("#pvp").focusout(function(){
	can = indice.toString();
	texto = $("#pvp").val();
	$("#marcado_"+can).val(texto);
});


function truncate(){
	$('tr[id^="tr_itscst_"]').remove();
	itscst_cont=0;
}

//retencion
function importerete(nind){
	var ind=nind.toString();
	var codigo  = $("#codigorete_"+ind).val();
	if(codigo.length>0){
		var importe = Number($("#base_"+ind).val());
		var base1   = Number(eval('rete._'+codigo+'[1]'));
		var tari1   = Number(eval('rete._'+codigo+'[2]'));
		var pama1   = Number(eval('rete._'+codigo+'[3]'));

		var tt=codigo.substring(0,1);
		if(tt=='1')
			monto=(importe*base1*tari1)/10000;
		else if(importe>pama1)
			monto=((importe-pama1)*base1*tari1)/10000;
		else
			monto = 0;

		$("#monto_"+ind).val(roundNumber(monto,2));
		$("#monto_"+ind+'_val').text(nformat(monto,2));
	}
	totalizar();
}

function totalrete(){
	var monto=0;
	var arr  =$('input[name^="monto_"]');
	jQuery.each(arr, function() {
		monto=monto+Number(this.value);
	});
	$("#reten").val(monto);
	$("#reten_val").text(nformat(monto,2));
	return monto;
}

function totalretebase(){
	var monto=0;
	var arr  =$('input[name^="base_"]');
	$.each(arr, function(){
		monto=monto+Number(this.value);
	});
	if(isNaN(monto)){ monto = 0; }
	return monto;
}

function restarete(ind){
	var valor = Number($("#base_"+ind).val());
	if(isNaN(valor)){ valor = 0; }
	if(valor == 0){
		var reten = totalretebase();
		var diff  = tservicio-reten;
		if(diff<0){ diff=0; }
		$("#base_"+ind).val(diff);
	}
}

function post_codigoreteselec(nind,cod){
	var ind=nind.toString();
	var porcen=eval('rete._'+cod+'[2]');
	var base1 =eval('rete._'+cod+'[1]');
	$("#porcen_"+ind).val(porcen);
	$("#porcen_"+ind+"_val").text(nformat(porcen,2));
	importerete(nind);
}

function add_gereten(){
	var htm = <?php echo $cgereten; ?>;
	var can = gereten_cont.toString();
	var con = (gereten_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__gereten").after(htm);
	gereten_cont=gereten_cont+1;
	restarete(can);
}

function del_gereten(id){
	id = id.toString();
	obj='#tr_gereten_'+id;
	$(obj).remove();
	totalizar();
}

function truncate_gereten(){
	$('tr[id^="tr_gereten_"]').remove();
	gereten_cont=0;
}
//fin de retenciones

function aplivatar(tot){
	<?php if($vreduiva=='S'){ ?>
	var tipo_doc=$('#tipo_doc').val();
	var reduiva = 0;

	if(tipo_doc=='NC'){
		reduiva=Number($("#reduiva").val());
		if(reduiva>0){
			$('#pelectro').attr('checked', true );
		}else{
			$('#pelectro').attr('checked', false);
		}
	}else{
		if($('#pelectro').is(':checked')){
			var montop = cexento+cgenera+creduci+cadicio;

			if(!man_reduiva){
				if(montop>2000000){
					reduiva = 5;
				}else{
					reduiva = 3;
				}
			}else{
				reduiva = Number($("#reduiva").val());
			}
		}
	}
	$("#reduiva").val(reduiva);
	$("#reduiva_val").text(snformat(reduiva,2));

	var rebatasa = reduiva/100;
	var rebamonto= roundNumber(cgenera*rebatasa,2);

	$("#rebamonto").val(rebamonto);
	$("#rebamonto_val").text(nformat(rebamonto,2));

	$("#reteiva").val('0');

	if(tot){
		totalizar();
	}
	<?php } ?>
}

</script>
<?php 
	$scstmonto = array('montototd'=>0.00, 'montonetd'=>0.00,'montoivad'=>0.00);
} else {  //show is ON
	$scstmonto = $this->datasis->damereg('SELECT montototd, montonetd, montoivad FROM scst WHERE id='.$idscst);
}
echo $form->aplrete->output;
?>

<table width='100%' align='center'>
<?php
if (!$solo){
?>
	<tr>
		<td align="right">
			<?php echo $container_tr; ?>
		</td>
	</tr>
<?php
}
?>
	<tr>
		<td>
			<fieldset  style='border: 1px outset #FEB404;background:#FFFCE8;'>
			<table style="margin:0;width:100%;" cellspacing='0' cellpadding='0' border='0'>
				<tr>
					<td style='border-right: 1px solid grey;width:210px;'>
						<table width='100%' border='0'>
							<tr>
								<td class="littletablerowth" ><?php echo $form->tipo->label  ?></td>
								<td class="littletablerow" align='left' ><?php echo $form->tipo->output   ?></td>
							</tr><tr>
								<td class="littletablerowth"><?php echo $form->almacen->label  ?>*</td>
								<td class="littletablerow">  <?php echo $form->almacen->output ?></td>
							</tr><tr>
								<td class="littletablerowth"><?php echo $form->moneda->label  ?>*</td>
								<td class="littletablerow">  <?php echo $form->moneda->output ?></td>
							</tr>
						</table>
					</td>
					<td style='border-left: 1px solid grey;' valign='top'>
						<table width='100%' border='0'>
							<tr>
								<td class="littletablerowth" align='right'><?php echo $form->proveed->label ?>*</td>
								<td  colspan='3' class="littletablerow">
									<?php echo $form->proveed->output ?>
									<b id='nombre_val'><?php echo $form->nombre->value ?></b> 
									<?php echo $form->nombre->output.$form->sprvreteiva->output ?></td>
								<td class="littletablerowth"><?php echo $form->fecha->label  ?></td>
								<td class="littletablerow">  <?php echo $form->fecha->output  ?></td>
							</tr><tr>
								<td colspan='4' class="littletablerow"><div style='font-size:7pt;' id='sprvdirec'></td>
								<td class="littletablerowth"><?php echo $form->vence->label ?></td>
								<td class="littletablerow">  <?php echo $form->vence->output ?></td>
							</tr><tr>
								<td class="littletablerowth" align='right'><?php echo $form->serie->label  ?></td>
								<td class="littletablerow">  <?php echo $form->serie->output ?></td>
								<td class="littletablerowth"><?php echo $form->cfis->label  ?>*</td>
								<td class="littletablerow">  <?php echo $form->cfis->output ?></td>
								<td class="littletablerowth"><?php echo $form->cdolar->label ?></td>
								<td class="littletablerow">  <?php echo $form->cdolar->output ?></td>
								
							</tr>
						</table>
					</td>
				</tr>
			</table>
			</fieldset>
		</tr>
	<tr>
</table>

<table width='100%'>
	<tr>
		<td style="width:680px;" valign='top'>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:200px;width:680px'>
			<table width='100%'>
				<tr id='__INPL__' >
					<th class="littletableheaderdet" style='width:15px' title='Posici&oacute;n en factura'>&#8226;</th>
					<th class="littletableheaderdet">C&oacute;digo     </th>
					<th class="littletableheaderdet">Descripci&oacute;n</th>
					<th class="littletableheaderdet">Cantidad          </th>
					<th class="littletableheaderdet">Precio            </th>
					<th class="littletableheaderdet">Importe           </th>
					<?php
					/*
					if($scstdolar=='S'){ ?>
					<th class="littletableheaderdet">Dolar</th>
					<?php }
					*/
					 ?>
					<!-- <th bgcolor='#7098D0'>PVP               </th> -->
					<?php if($form->_status!='show') {?>
						<td class="littletableheaderdet" align='center' style='width:18px'><a href='#' onclick="add_itscst()" title='Agregar fila'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 16, 'alt'=>'Agregar fila', 'title' => 'Agregar fila', 'border'=>'0', 'margin'=>'0')); ?></a></td>
					<?php } ?>
				</tr>

				<?php for($i=0;$i<$form->max_rel_count['itscst'];$i++) {
					$it_posicion = "posicion_${i}";
					$it_codigo   = "codigo_${i}";
					$it_desca    = "descrip_${i}";
					$it_cana     = "cantidad_${i}";
					$it_precio   = "costo_${i}";
					$it_importe  = "importe_${i}";
					//if($scstdolar=='S'){
						//$it_dolar = "endolar_${i}";
					//}
					$it_peso     = "sinvpeso_${i}";
					$it_tipo     = "sinvtipo_${i}";
					$it_iva      = "iva_${i}";
					$it_pvp      = "marcado_${i}";
					$it_nentrega = "nentrega_${i}";
					$it_aplica   = "aplica_${i}";
					$it_apldesc  = "apldesc_${i}";
					$it_lote     = "lote_${i}";
					$it_flote    = "flote_${i}";
					
				?>

				<tr id='tr_itscst_<?php echo $i; ?>'  ondblclick="marcar(this)">
					<td class="littletablerow" align="center" ><?php echo $form->$it_posicion->output; ?></td>
					<td class="littletablerow" align="left"   ><?php echo $form->$it_codigo->output; ?></td>
					<td class="littletablerow" align="left"   ><b id='it_descrip_val_<?php echo $i; ?>'><?php echo $form->$it_desca->value; ?></b> <span id="it_tiva_<?php echo $i; ?>"></span><?php echo $form->$it_desca->output;  ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_cana->output.$form->$it_apldesc->output; ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_precio->output.$form->$it_aplica->output; ?></td>
					<td class="littletablerow" align="right">
						<?php echo $form->$it_importe->output; ?>
						<?php echo $form->$it_peso->output.$form->$it_tipo->output.$form->$it_iva->output.$form->$it_nentrega->output; ?>
						<?php echo $form->$it_lote->output.$form->$it_flote->output.$form->$it_pvp->output; ?>
					</td>
					<?php if($form->_status!='show') {?>
					<td class="littletablerow" align='center'>
						<a href='#' onclick='del_itscst(<?php echo $i ?>);return false;'><?php echo img('images/delete.png');?></a></td>
					<?php } ?>
				</tr>
				<?php } ?>
			</table>
			</div>

			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;width:680px'>
				<table style="margin:0;width:100%;" border='0'>
					<tr>
						<td width="90" class="littletablerowth"  align='center'><span id='mexento'>Exento:<br> 0.00</span></td>
						<td width="90" class="littletablerowth"  align='center'><span id='mbase'>Base Imp:<br> 0.00</span></td>
						<td class="littletablerowth"             align='right'><span id='lppago'><?php echo $form->ppago->label;  ?></span></td>
						<td width="90" class="littletablerow"    align='right'><?php echo $form->ppago->output;    ?></td>
						<td width="90" class="littletablerowth"  align='right'><span id='lriva'><?php echo $form->riva->label; ?></span></td>
						<td class="littletablerow"               align='left' ><?php echo $form->riva->output;     ?></td>
						<td width="150" class="littletablerowth" align='right'><?php echo $form->montotot->label;  ?></td>
						<td width="139" class="littletablerow"   align='right'><?php echo $form->montotot->output; ?></td>
						<td class="littletablerow"               align='right' style='text-align:right;width:120px;color:green;font-size:12px;'><b><div id='tdolar'><?php echo nformat($scstmonto['montonetd']); ?></div></b></td>
					</tr><tr>
						<td colspan='6' rowspan='2'><?php echo $form->observa1->output;   ?><?php echo $form->observa2->output;   ?><?php echo $form->observa3->output;?></td>
						<td class="littletablerowth" align='right'>
							<?php if($vreduiva=='S'){
								echo $form->pelectro->label.' '.$form->pelectro->output;
							} ?>
							<?php echo $form->montoiva->label;  ?></td>
						<td class="littletablerow"   align='right'><?php echo $form->montoiva->output; ?></td>
						<td class="littletablerow"               align='right' style='text-align:right;width:120px;color:green;font-size:12px;'><b><div id='idolar'><?php echo nformat($scstmonto['montoivad']); ?></div></b></td>
					</tr><tr>
						<td class="littletablerowth" align='right'>
							<?php if($vreduiva=='S'){
								echo '-'.$form->reduiva->output.'% '.$form->rebamonto->output;
							} ?>
							<?php echo $form->montonet->label; ?></td>
						<td class="littletablerow"   align='right'><b id='montonet_val' style='font-size:18px;font-weight: bold' ><?php echo nformat($form->montonet->value); ?></b><?php echo $form->montonet->output; ?></td>
						<td class="littletablerow"   style='text-align:right;width:120px;color:green;font-size:16px;'><b><div id='ttdolar'><?php echo nformat($scstmonto['montototd']); ?></div></b></td>
					</tr>
				</table>
			</div>

			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:75px;width:680px;' id='divgereten'>
			<table width='100%'>
				<tr id='__PTPL__gereten'>
					<td class="littletableheaderdet">Retenci&oacute;n ISLR</td>
					<td class="littletableheaderdet">Base</td>
					<td class="littletableheaderdet" align="right">%</td>
					<td class="littletableheaderdet" align="right">Monto</td>
					<?php if($form->_status!='show') {?>
						<td class="littletableheaderdet" align='center' style='width:18px'><a href='#' onclick="add_gereten()" title='Agregar otro concepto'><?php echo img(array('src' =>'images/agrega4.png', 'height' => 16, 'alt'=>'Agregar otro concepto', 'title' => 'Agregar otro concepto', 'border'=>'0')); ?></a></td>
					<?php } ?>
				</tr>
				<?php for($i=0; $i < $form->max_rel_count['gereten']; $i++) {
					$it_codigorete= "codigorete_$i";
					//$it_actividad = "actividad_$i";
					$it_base      = "base_$i";
					$it_porcen    = "porcen_$i";
					$it_monto     = "monto_$i";
				?>
				<tr id='tr_gereten_<?php echo $i; ?>'>
					<td class="littletablerow" nowrap><?php echo $form->$it_codigorete->output ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_base->output      ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_porcen->output    ?></td>
					<td class="littletablerow" align="right"><?php echo $form->$it_monto->output     ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow" align="center"><a href='#' onclick='del_gereten(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
					<?php }
				}?>
				</tr>
			</table>
			</div>
		</td><td valign='top'>
			<?php if($form->_status!='show') {?>
			<table style="width:100%;border: 1px outset #FEB404;background:#FFFCE8;">
				<tr>
					<td class="littletablerowth" align='left' id='td_fafecta'><?php echo $form->fafecta->label ?></td>
					<tr></tr>
					<td class="littletablerow"   align='left' id='td_fafecta'><?php echo $form->fafecta->output.$form->feafecta->output ?></td>
				</tr>
			</table>
			<div id='idlotes'>
				<table width="100%" style="border: 1px solid #AFAFAF;background:#CFCFCF;">
					<tr>
						<td>Lote</td>
						<td class="littletablerow" align="left"><input type="text" name="lote" id="lote" type="input" class="input" size="12" autocomplete="off" /></td>
					</tr><tr>
						<td>Vence</td>
						<td class="littletablerow" align="left">
							<input name="flote" value="" id="flote" size="12" onclick="" onchange="" class="input" style="" type="text"></td>
					</tr><tr>
						<td>P.V.P.</td>
						<td class="littletablerow" align="left"><input type="text" name="pvp" value="" id="pvp" class="inputnum" size="12" autocomplete="off" /></td>
					</tr>
				</table>
			</div>
			<div id='diasinv'   style='font-size:1.5em;font-weight: bold;'></div>
			<div id='idcodesta' style='overflow:auto;height:310px;'></div>
			<?php } ?>
		</td>
	</tr>
</table>
<?php
for($i=0;$i<$form->max_rel_count['scstordc'];$i++){
	$it_ordc  = "ordc_${i}";
	echo $form->$it_ordc->output;
}
echo $form_end?>
<?php endif; ?>
