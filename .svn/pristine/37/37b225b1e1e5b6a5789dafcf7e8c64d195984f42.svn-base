<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$tipo_rete=strtoupper($this->datasis->traevalor('CONTRIBUYENTE'));

$idgser = 0;
if($form->_status=='show') {
	$idgser = $this->uri->segment($this->uri->total_segments());
	$mSQL = '
	UPDATE gser SET 
	totpred   = totpre/cdolar,
	totivad   = totiva/cdolar,
	totbrutod = totbruto/cdolar,
	totnetod  = totneto/cdolar,
	monto1d   = monto1/cdolar,
	creditod  = credito/cdolar,
	anticipod = anticipo/cdolar,
	exentod   = exento/cdolar
	WHERE id='.$idgser;

	$this->db->query($mSQL);
}

$ccampos=$form->detail_fields['gitser'];
$campos='<tr id="tr_gitser_<#i#>">';
$campos.=' <td class="littletablerow">'.$ccampos['codigo']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['descrip']['field'].'</td>';
$campos.=' <td class="littletablerow" align="right">'.$ccampos['precio']['field'].'</td>';
$campos.=' <td class="littletablerow" align="right" nowrap="nowrap"><#tivaelement#>'.$ccampos['ivater']['field'].'</td>';
$campos.=' <td class="littletablerow" align="right">'.$ccampos['iva']['field'].'</td>';
$campos.=' <td class="littletablerow" align="right">'.$ccampos['importe']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['departa']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['sucursal']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['cargo']['field'].'</td>';
$campos.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_gitser(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($campos);
$htmltasaiva=$form->js_escape($ccampos['tasaiva']['field']);

$ccampos=$form->detail_fields['gereten'];
$cgereten ='<tr id="tr_gereten_<#i#>">';
//$cgereten.=' <td class="littletablerow">'.join('</td><td align="right">',$ggereten).'</td>';
$cgereten.=' <td class="littletablerow" nowrap>       '.$ccampos['codigorete']['field'].'</td>';
$cgereten.=' <td class="littletablerow" align="left" >'.$ccampos['terceroi']['field']      .'</td>';
$cgereten.=' <td class="littletablerow" align="right">'.$ccampos['base']['field']      .'</td>';
$cgereten.=' <td class="littletablerow" align="right">'.$ccampos['porcen']['field']    .'</td>';
$cgereten.=' <td class="littletablerow" align="right">'.$ccampos['monto']['field']     .'</td>';
$cgereten.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_gereten(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$cgereten=$form->js_escape($cgereten);

$vreduiva = $this->datasis->traevalor('REDUIVA');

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

echo $form_begin;
if($form->_status!='show'){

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

$sql='SELECT TRIM(a.codbanc) AS codbanc, percepcion FROM banc AS a';
$query = $this->db->query($sql);
$apercep=array();
if ($query->num_rows() > 0){
	foreach ($query->result() as $row){
		$ind='_'.$row->codbanc;
		$apercep[$ind]['percepcion'] =$row->percepcion;
	}
}
$json_apercep=json_encode($apercep);

?>

<script language="javascript" type="text/javascript">
var gitser_cont =<?php echo $form->max_rel_count['gitser']; ?>;
var gereten_cont=<?php echo $form->max_rel_count['gereten'];?>;

var tivaelement =<?php echo $htmltasaiva; ?>;
var tasa_general=<?php echo $alicuota['tasa'];     ?>;
var tasa_reducid=<?php echo $alicuota['redutasa']; ?>;
var tasa_adicion=<?php echo $alicuota['sobretasa'];?>;
var cexento     = 0;
var cgenera     = 0;
var civagen     = 0;
var creduci     = 0;
var civared     = 0;
var cadicio     = 0;
var civaadi     = 0;
var montotot    = 0;
var montoiva    = 0;

var departa  = '';
var sucursal = '';
var cargo    = '';
var fpromo    = '';

var comis    = <?php echo $json_comis; ?>;
var rete     = <?php echo $json_rete;  ?>;
var apercep  = <?php echo $json_apercep;  ?>;
var terriva  = 0;
var tocoigtf = false;

<?php if($vreduiva=='S'){ ?>
var man_reduiva = false;
<?php } ?>

$(document).ready(function(){

<?php 
if($vreduiva=='S'){ ?>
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
		var montop  = <?php echo floatval($form->totpre->value);?>;
		var rreduiva= <?php echo floatval($form->reduiva->value);?>;
		if((montop>2000000 && rreduiva==3) || (montop<=2000000 && rreduiva==5)){
			man_reduiva=true;
		}
	}
<?php } ?>
	if ( $('#moneda').val() == 'USD'){
		cmoneda();
	}

	$('#_rivaex').change(function () {
		totalizar();
	});

	$('#igtf').change(function () {
		tocoigtf = true;
	});


	$('#tipo_doc').change(function () {
		var ttipo=$("#tipo_doc").val();
		if(ttipo=='ND'){
			$('.mccompra').hide();
			$('.mcafecta').show();
		}else{
			$('.mccompra').show();
			$('.mcafecta').hide();
		}
	});

	$(".inputnum").numeric(".");
	totalizar();

	$("#fecha").datepicker({    dateFormat: "dd/mm/yy" });
	$("#ffactura").datepicker({ dateFormat: "dd/mm/yy" });
	$("#vence").datepicker({    dateFormat: "dd/mm/yy" });

	$("#ffactura").change(function (){
		var femi = $("#ffactura").val();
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
					var arr=$('select[name^="tasaiva_"]');
					$.each(arr, function(){
						var nom=this.name
						var pos=this.name.lastIndexOf('_');
						if(pos>0){
							var ind = this.name.substring(pos+1);
							var viva = Number(this.value);
							var dd = $("#"+nom);
							dd.empty();
							dd.append($("<option></option>").attr("value",tasa_general).text(nformat(tasa_general,2)+'%'));
							dd.append($("<option></option>").attr("value",tasa_reducid).text(nformat(tasa_reducid,2)+'%'));
							dd.append($("<option></option>").attr("value",tasa_adicion).text(nformat(tasa_adicion,2)+'%'));
							dd.append($("<option></option>").attr("value",'0').text(nformat(0,2)+'%'));

							if(viva==atasa_general){
								dd.val(tasa_general);
							}else if(viva==atasa_reducid){
								dd.val(tasa_reducid);
							}else if(viva==atasa_adicion){
								dd.val(tasa_adicion);
							}else if(viva==0){
								dd.val('0');
							}
							importe(ind);
						}
					});
					var p = $('<p>'+tivaelement+'</p>');
					p.find('select').empty();
					p.find('select').append($("<option></option>").attr("value",tasa_general).text(nformat(tasa_general,2)+'%'));
					p.find('select').append($("<option></option>").attr("value",tasa_reducid).text(nformat(tasa_reducid,2)+'%'));
					p.find('select').append($("<option></option>").attr("value",tasa_adicion).text(nformat(tasa_adicion,2)+'%'));
					p.find('select').append($("<option></option>").attr("value",'0').text(nformat(0,2)+'%'));
					tivaelement = p.html();
					$('#reteiva').val('0');
					totalizar();
				}
			},
		});
		femi1 = femi.replace(/\//g, "");
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+femi1+"/oficial", 
		function( data ) {
			var json  = JSON.parse(data);
			tasad     = json.cambio;
			$("#cdolar").val(tasad);
		});

//		tasafecha($fecha='', $coti='oficial', $moneda = 'USD'){
	});


	$('#benefi').change(function () {
		$.prompt("<h1>Advertencia</h1><p>El beneficiario del cheque debe ser el mismo contribuyente o proveedor segun la normativa de la ley del Impuesto al Valor Agregado</p>");
	});

	codb1=$('#codb1').val();
	desactivacampo(codb1);

	var i;
	for(i=0;i < <?php echo $form->max_rel_count['gitser']; ?>;i++){
		autocod(i);
	}

	$('#numero').change(    function(){ repetido();});
	$('#proveed').focusout( function(){ repetido();});
	$('#nfiscal').focusout( function(){ repetido();});

	function repetido(){
		var proveed = $('#proveed').val();
		var numero  = $('#serie').val();
		var tipo    = $('#tipo_doc').val();

		if(numero!='' && proveed!='' && tipo!=''){
			$.ajax({
				url: "<?php echo site_url('ajax/gserdupli'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'proveed' : proveed, 'numero': numero, 'tipo_doc':tipo},
				success: function(data){
					if(data.status=='A'){
						$.prompt("<span style='font-size:1.5em'>Ya existe un gasto registrado con el mismo n&uacute;mero y el mismo proveedor de fecha <b>"+data.fecha+"</b>, contro <b>"+data.nfiscal+"</b> y monto <b>"+nformat(data.monto,2)+"</b></span>", {
							title: "Posible gasto duplicado",
							buttons: { "Continuar": true }
						});
					}
				},
			});
		}
	}

	$('#proveed').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasprv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#nombre').val('');
							$('#nombre_val').text('');
							$('#proveed').val('');
							$('#sprvreteiva').val('75');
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
			$('#proveed').attr('readonly', 'readonly');

			$('#nombre').val(ui.item.nombre);
			$('#nombre_val').text(ui.item.nombre);
			$('#proveed').val(ui.item.proveed);
			$('#sprvreteiva').val(ui.item.reteiva);

			setTimeout(function(){ $('#proveed').removeAttr('readonly'); }, 1500);
			$('#serie').change();
			ajaxsanncprov();
			$('#reteiva').val('0');
			totalizar();
		}
	});


	$('#tercero').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasprv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#tercero').val('');
							$('#nomter').text('');
							$('input[name^="ivater_"]').hide();
							$('input[name^="terceroi_"]').hide();
							$('#terlabel').hide();
						}else{
							$.each(data, function(i, val){
								sugiere.push(val);
							});
						}
						add(sugiere);
					},
			})
		},
		minLength: 0,
		select: function( event, ui ) {
			$('#tercero').attr("readonly", "readonly");
			$('#nomter').text(ui.item.nombre);
			$('#tercero').val(ui.item.proveed);
			acttercero();
			setTimeout(function(){ $('#tercero').removeAttr("readonly"); }, 1500);
		}
	});


	$('#afecta').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('finanzas/gser/buscagser/'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term,'proveed': $('#proveed').val(),'tipo_doc': $('#tipo_doc').val()},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#afecta').val('');
						}else{
							$.each(data, function(i, val){
								sugiere.push(val);
							});
						}
						add(sugiere);
					},
			})
		},
		minLength: 0,
		select: function( event, ui ) {
			$('#afecta').attr("readonly", "readonly");
			setTimeout(function(){ $('#afecta').removeAttr("readonly"); }, 1500);
			//fcotrand();
		}
	});

	// Alerta si la factura seleccionada ya afecta otra ND
	/*  una factura puede tener muchas ND
	function fcotrand(){
		var docafec = $('#afecta').val();
		if(docafec!=''){
			$.ajax({
				url: "<?php echo site_url('finanzas/gser/fcennd'); ?>",
				dataType: 'json', type: 'POST',
				data: {'afct': docafec},
				success: function(data){
					if(data.nfact!=''){
						$.prompt('<h3>Esta factura ya esta afectada por otra ND</h3>', {
							title: "<span><b>Alerta</b></span>",
							buttons: {'Continuar':false },
							submit: function(e,v,m,f){},
							focus: 0,
							defaultButton: 0
						});
					}
				}
			});
		}
	}
	*/


	$('input[name^="precio_"]').keypress(function(e) {
		if(e.keyCode == 13) {
			add_gitser();
			return false;
		}
	});

	$('#tercero').focus(function(event){ acttercero(); });

	$('#tipo_doc').change();
	acttercero();
});

function acttercero(){
	var sprvter = $('#tercero').val();
	if(sprvter.length>0){
		$('input[name^="ivater_"]').show();
		$('input[name^="terceroi_"]').show();
		$('#terlabel').show();
	}else{
		$('input[name^="ivater_"]').hide();
		$('input[name^="terceroi_"]').hide();
		$('#terlabel').hide();
	}
}

function ajaxsanncprov(){
	$.ajax({
		url: "<?php echo site_url('ajax/ajaxsanncprov'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'clipro' : $("#proveed").val()},
		success: function(data){
			if(data>0){
				$.prompt("<span style='font-size:1.5em'>Proveedor presenta anticipos y/o Notas de cr&eacute;dito por un monto de <b>"+nformat(data,2)+" Bs.</b></span>", {
					title: "Saldo por aplicar",
					buttons: { "Continuar": true }
				});
			}
		},
	});
}

function post_sprv_modbus(){
	nombre=$('#nombre').val();
	$('#nombre_val').text(nombre);
	$("#reteiva").val('0');
	totalizar();
	ajaxsanncprov();
	$('#serie').change();
}

function calcularete(){
	codigos=$('input[name^="codigo_"]');
	precios=$('input[name^="precio_"]');
	proveed=$('#proveed');
	parr=$.param(codigos)+'&'+$.param(precios)+'&'+$.param(proveed);

	$.ajax({
		type: "POST",
		url: "<?php echo site_url('finanzas/gser/calcularete'); ?>",
		dataType: 'json',
		data: parr,
		success: function(cont){
			truncate_gereten();
			i=0;
			if(!cont){
				alert('Retenciones no Aplican');
				return false;
			}
			jQuery.each(cont, function() {
				add_gereten();
				si=i.toString()

				$('#codigorete_'+si).val(this.codigo);
				$('#base_'+si).val(this.base);
				$('#porcen_'+si).val(this.porcen);
				$('#porcen_'+si+'_val').text(nformat(this.porcen,2));
				$('#monto_'+si).val(this.monto);
				$('#monto_'+si+'_val').text(nformat(this.monto,2));
				totalizar();

				i+=1;
			});
		}
	});
}

function truncate_gereten(){
	$('tr[id^="tr_gereten_"]').remove();
	gereten_cont=0;
}

function valida(i){
	ind    = i.toString();
	precio = Number($("#precio_"+ind).val());
	iva    = Number($("#tasaiva_"+ind).val());
	miva   = roundNumber(precio*iva/100,2);

	maiva = Number($("#iva_"+ind).val());

	if(Math.abs(maiva-miva) >= 0.1){
		alert("El ajuste del iva no puede exceder mas de unas decimas ");
	}else{
		impor  = precio+maiva;
		//$("#iva_"+ind).val(miva);
		//$("#iva_"+ind+"_val").text(nformat(maiva,2));
		$("#importe_"+ind).val(roundNumber(impor,2));
		$("#importe_"+ind+"_val").text(nformat(impor,2));
	}
	//totalizar();
	totalizar(i);
}

//Para que el proximo registro tenga el mismo departamento
function gdeparta(val){
	departa=val;
}

//Para que el proximo registro tenga la misma sucursal
function gsucursal(val){
	sucursal = val;
}

//Para que el proximo registro tenga el mismo cargo
function gcargo(val){
	cargo = val;
}

//Calcula la retencion del iva
function reteiva(){
	<?php
	$rif = strtoupper(trim($this->datasis->traevalor('RIF')));
	if($tipo_rete=='ESPECIAL' && strtoupper($rif[0])!='V'){ ?>

		if($('#_rivaex').attr('checked')){
			$("#reteiva").val(0.0);
			$("#reteiva").val(0.0);
			$("#reteter").val(0.0);
			$("#reteter_val").text(0);

			return 0.0;
		}

		reteval= Number($("#reteiva").val());
		<?php if($vreduiva=='S'){ ?>
		var rebamonto = Number($("#rebamonto").val());
		totiva = Number($("#totiva").val())-rebamonto;
		<?php }else{ ?>
		totiva = Number($("#totiva").val());
		<?php } ?>

		preten = Number($("#sprvreteiva").val());
		if(totiva!=0 && reteval-totiva==0){
			$("#sprvreteiva").val(100);
			riva=totiva;
		}else{
			riva = Math.round((totiva*preten).toFixed(2));
			riva = riva/100;
			$("#reteiva").val(riva);

			reteter=Math.round((terriva*preten).toFixed(2))/100;
			$("#reteter").val(reteter);
			$("#reteter_val").text(nformat(reteter,2));
		}
		return riva;
	<?php }else{?>
		$("#reteiva").val(0.0);
		$("#reteter").val(0.0);
		$("#reteter_val").text(0);

		return 0.0;
	<?php } ?>
}

$('#numero').change(function (){
	var proveed = $('#proveed').val();
	var numero  = $('#proveed').val();

	if(numero!='' && proveed!=''){
		$.ajax({
			url: "<?php echo site_url('ajax/gserdupli'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'proveed' : proveed, 'numero': numero},
			success: function(data){
				if(data){
					$.prompt("<span style='font-size:1.5em'>Ya existe un gasto registrado con el mismo n&uacute;mero y el mismo proveedor </span>", {
						title: "Gasto duplicado",
						buttons: { "Continuar": true }
					});
				}
			},
		});
	}
});

function importe(i){
	ind    = i.toString();
	precio = Number($("#precio_"+ind).val());
	iva    = Number($("#tasaiva_"+ind).val());

	miva   = roundNumber(precio*iva/100,2);
	impor  = precio+miva;
	$("#iva_"+ind).val(miva);
	$("#importe_"+ind).val(roundNumber(impor,2));
	$("#iva_"+ind+"_val").text(nformat(miva,2));
	$("#importe_"+ind+"_val").text(nformat(impor,2));
	totalizar();
}

function cmoneda(){
	var cdolar = Number($('#cdolar').val());
    var moneda = $('#moneda').val();
	arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			if (moneda=='USD'){
				tp1=roundNumber(Number($("#precio_"+ind).val())/cdolar,2);
				tiv=roundNumber(Number($("#iva_"+ind).val())/cdolar,2);
			} else {
				tp1=roundNumber(Number($("#precio_"+ind).val())*cdolar,2);
				tiv=roundNumber(Number($("#iva_"+ind).val())*cdolar,2);
			}
			
			$("#precio_"+ind).val(tp1);
			$("#iva_"+ind).val(tiv);
			importe(ind);
		}
	});

	arr  =$('input[name^="monto_"]');
	$.each(arr, function() {
		monto=monto+Number(this.value);
	});
	$("#reten").val(monto);
	$("#reten_val").text(nformat(monto,2));


	if (moneda=='USD'){
		$('#trtotalesb').css('background-color','#31E21F');
		$('#totalesb').text('Totales Base (USD):');
		$('#mfinal').html('<spam style="background:#31E21F"><b>&nbsp;&nbsp; LOS VALORES ESTAN EXPRESADOS EN USD $ &nbsp;&nbsp;</b></spam>');
	} else {
		$('#trtotalesb').css('background-color','#DFDFDF');
		$('#totalesb').text('Totales Base (VES):');
		$('#mfinal').html('LOS VALORES ESTAN EXPRESADOS EN BOLIVARES');
	}

	totalizar();
}


function totalizar(){
	var tipo_doc=$('#tipo_doc').val();
	var ter;
	var sprvter = $('#tercero').val();
	tp=tb=ti=ite=terriva=0;
	cgenera = civagen = creduci = civared = cadicio = civaadi = 0;

	arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf('_');
		if(pos>0){
			ind = this.name.substring(pos+1);
			tp1=Number($("#precio_"+ind).val());
			tiv=Number($("#iva_"+ind).val());
			ite=Number(this.value);

			tp=tp+tp1;
			tb=tb+ite;

			if($('#ivater_'+ind).is(':checked') &&  sprvter.length>0){
				terriva = terriva+(ite-tp1);
			}

			itiva = Number($("#tasaiva_"+ind).val());
			if (tipo_doc=='RE'){
				itiva = 0;
				$("#tasaiva_"+ind).val('0.00');
				$("#iva_"+ind).val('0.00');
			}
			
			if(itiva-tasa_general==0){
				cgenera = cgenera+tp1;
				civagen = civagen+tiv;
			}else if(itiva-tasa_reducid==0){
				creduci = creduci+tp1;
				civared = civared+tiv;
			}else if(itiva-tasa_adicion==0){
				cadicio = cadicio+tp1;
				civaadi = civaadi+tiv;
			}else{
				cexento = cexento+tp1;
			}
		}
	});

	$("#totpre").val(roundNumber(tp,2));
	$("#totpre_val").text(nformat(tp,2));
	$("#totbruto").val(roundNumber(tb,2));
	$("#totbruto_val").text(nformat(tb,2));
	totiva=roundNumber(tb-tp,2);
	$("#totiva").val(totiva);
	$("#totiva_val").text(nformat(totiva,2));
	var reten = totalrete();
	var riva  = reteiva();

	<?php if($vreduiva=='S'){ ?>
		aplivatar(false);

		var rebamonto = Number($("#rebamonto").val());

		var reten = totalrete();
		var riva  = reteiva();
		totneto   = roundNumber(tb-riva-reten-rebamonto,2);
	<?php }else{ ?>
		var reten = totalrete();
		var riva  = reteiva();
		totneto   = roundNumber(tb-riva-reten,2);
	<?php } ?>

	$("#totneto").val(totneto);
	$("#totneto_val").text(nformat(totneto));
	calcred();
}

function calcred(){
	var montonet = Number($("#totneto").val());
	var credito  = Number($("#credito").val());
	var monto1   = Number($("#monto1").val());

	if(montonet>0){
		if(monto1+credito <= 0){
			$("#monto1").val('0');
			$("#credito").val(roundNumber(montonet,2));
		}else if(monto1*credito == 0){
			if(monto1>0){
				$("#monto1").val(roundNumber(montonet,2));
				$("#credito").val('0');
			}else{
				$("#monto1").val('0');
				$("#credito").val(roundNumber(montonet,2));
			}
		}else{
			var diff= montonet-monto1;
			if(diff<0){
				$("#monto1").val(roundNumber(montonet,2));
				$("#credito").val('0');
			}else{
				$("#credito").val(roundNumber(diff,2));
			}
		}
	}else{
		$("#monto1").val('0');
		$("#credito").val('0');
	}
	poneigtf();


}

function ccredito(){
	credito =Number($("#credito").val());
	montonet=Number($("#totneto").val());
	if(credito>montonet){
		$("#credito").val(roundNumber(montonet,2));
		$("#monto1").val('0');
	}else{
		$("#monto1").val(roundNumber(montonet-credito,2));
	}
	poneigtf();
}

function contado(){
	monto1  = Number($("#monto1").val());
	montonet= Number($("#totneto").val());
	if( monto1 > montonet ){
		$("#credito").val('0');
		$("#monto1").val(roundNumber(montonet,2));
	}else{
		$("#credito").val(roundNumber(montonet-monto1,2));
	}
	poneigtf();
}

function esbancaja(codb1){
	var montonet = 0;
	if(codb1.length>0){
		desactivacampo(codb1);
		montonet=Number($("#totneto").val());
		$("#credito").val(0);
		$("#monto1").val(roundNumber(montonet,2));
		tocoigtf = false;
		// IGTF
		poneigtf();
	}
}

//**********************************************************************
function poneigtf(){
	if(tocoigtf){ return;} // para modidicar igtf
	var codb1  = $('#codb1').val();
	var monto  = 0;
	var percep = 0;
	var migtf  = Number($("#igtf").val());
	var aigtf  = 0;
	var dife   = 0;
	migtf      = roundNumber(migtf,2);
	if(codb1.length>0){
		monto=Number($("#monto1").val());
		// IGTF
		eval("percep=apercep._"+codb1+".percepcion;");
		aigtf = roundNumber(monto*(percep/100),2);
		$("#igtf").val(aigtf);
	}
}

//**********************************************************************
function desactivacampo(codb1){
	if(codb1.length>0){
		eval("tbanco=comis._"+codb1+".tbanco;"  );
		if(tbanco=='CAJ'){
			$("#tipo1").val('D');
			$('#tipo1').attr('readonly','readonly');
			$('#cheque1').attr('disabled','disabled');
		}else{
			$('#tipo1').attr('readonly',false);
			$('#cheque1').removeAttr('disabled');
		}
	}
}

//**********************************************************************
function add_gitser(){
	var htm = <?php echo $campos; ?>;
	can = gitser_cont.toString();
	con = (gitser_cont+1).toString();
	htm = htm.replace(/<#tivaelement#>/g,tivaelement);
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);

	$("#__PTPL__").after(htm);
	$("#departa_"+can).val(departa);
	$("#sucursal_"+can).val(sucursal);
	$("#cargo_"+can).val(cargo);
	$('#codigo_'+can).focus();

	$("#precio_"+can).numeric(".");
	$('#precio_'+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_gitser();
			return false;
		}
	});

	var sprvter = $('#tercero').val();
	if(sprvter.length>0){
		$('#ivater_'+can).show();
	}else{
		$('#ivater_'+can).hide();
	}

	autocod(gitser_cont);
	gitser_cont = gitser_cont+1;
}

function importerete(nind){
	var ind=nind.toString();
	var codigo  = $("#codigorete_"+ind).val();
	if(codigo.length>0){
		//var tari1   = Number($("#porcen_"+ind).val());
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
	monto=0;
	arr  =$('input[name^="monto_"]');
	$.each(arr, function() {
		monto=monto+Number(this.value);
	});
	$("#reten").val(monto);
	$("#reten_val").text(nformat(monto,2));
	return monto;
}

function post_codigoreteselec(nind,cod){
	var ind=nind.toString();
	if(cod.length > 0){
		var porcen=eval('rete._'+cod+'[2]');
		var base1 =eval('rete._'+cod+'[1]');
		$("#porcen_"+ind).val(porcen);
		$("#porcen_"+ind+"_val").text(nformat(porcen,2));
		importerete(nind);
	}else{
		$("#porcen_"+ind).val(0);
		$("#porcen_"+ind+"_val").text(nformat(0,2));
	}
}

function add_gereten(){
	var htm = <?php echo $cgereten; ?>;
	var can = gereten_cont.toString();
	var con = (gereten_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__PTPL__gereten").after(htm);

	var sprvter = $('#tercero').val();
	if(sprvter.length>0){
		$('#terceroi_'+can).show();
	}else{
		$('#terceroi_'+can).hide();
	}

	//autosprv(can);
	gereten_cont=gereten_cont+1;
}

function del_gereten(id){
	id = id.toString();
	obj='#tr_gereten_'+id;
	$(obj).remove();

	var arr = $("[id^='codigorete_']");
	if(arr.length<=0){
		add_gereten();
	}

	totalizar();
}

function del_gitser(id){
	id = id.toString();
	obj='#tr_gitser_'+id;
	$(obj).remove();

	var arr = $('input[id^="importe_"]');
	if(arr.length<=0){
		add_gitser();
	}
	totalizar();
}

//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/automgas'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q" :req.term},
				success:
					function(data){
						var sugiere = [];

						if(data.length==0){
							$('#codigo_'+id).val('');
							$('#descrip_'+id).val('');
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
		minLength: 1,
		select: function( event, ui ) {
			$('#codigo_'+id).attr("readonly", "readonly");
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			$('#precio_'+id).focus();
			setTimeout(function() {  $('#codigo_'+id).removeAttr("readonly"); }, 1500);
		}
	});
}


function aplivatar(tot){
	<?php if($vreduiva=='S'){ ?>
	var reduiva = 0;
	if($('#pelectro').is(':checked')){
		var montop = Number($("#totpre").val());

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
<?php } else { ?>
<script language="javascript" type="text/javascript">
function toggle(){
	var ele = document.getElementById("asociados");
	var text = document.getElementById("mostrasocio");
	if(ele.style.display == "block") {
		ele.style.display = "none";
		text.innerHTML = "Mostrar Complementos ";
	}
	else {
		ele.style.display = "block";
		text.innerHTML = "Ocultar Complementos";
	}
}
</script>
<?php } ?>

<table align='center' width="100%">
<?php if (!$solo){?>
	<tr>
		<td align='right'><?php echo $container_tr?></td>
	</tr>
<?php } ?>
	<tr>
		<td><div class="alert"> <?php if(isset($form->error_string)) echo $form->error_string; ?></div></td>
	</tr>
	<tr>
		<td style='border: 1px outset #9AC8DA;background: #EFEFFF;'>
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
				<td class="littletableheader" width='90;'><?php echo $form->tipo_doc->label  ?>*&nbsp;</td>
				<td class="littletablerow"    width='90;'><?php echo $form->tipo_doc->output ?>&nbsp; </td>
				<td class="littletableheader" width='90;'><?php echo $form->proveed->label   ?>*&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->proveed->output.$form->sprvtipo->output.$form->sprvreteiva->output  ?>&nbsp; </td>
				<td class="littletablerow" colspan='2'  ><?php echo $form->nombre->output ?>&nbsp; </td>
				<td class="littletableheader" width='70;'><?php echo $form->ffactura->label  ?>*&nbsp;</td>
				<td class="littletablerow"    width='90;'><?php echo $form->ffactura->output ?>&nbsp; </td>
			</tr>
			<tr>
				<td class="littletableheader"><?php echo $form->numero->label  ?>*</td>
				<td class="littletablerow"   ><?php echo $form->numero->output ?>&nbsp;</td>

				<td class="littletableheader"><?php echo $form->nfiscal->label  ?>&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->nfiscal->output ?>&nbsp;</td>
				<td class="littletableheader"><?php echo '<span class="mccompra" >'.$form->compra->label .'</span><span class="mcafecta">'.$form->afecta->label .'</span>'  ?>&nbsp;</td>
				<td class="littletablerow"   ><?php echo '<span class="mccompra" >'.$form->compra->output.'</span><span class="mcafecta">'.$form->afecta->output.'</span>'  ?>&nbsp;</td>

				<td class="littletableheader"><?php echo $form->fecha->label   ?>*&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->fecha->output  ?>&nbsp; </td>
			</tr>
			<tr>
				<td class="littletableheader"><?php echo $form->moneda->label  ?>*&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->moneda->output  ?>&nbsp; </td>
				<td class="littletableheader"><?php echo $form->cdolar->label  ?>*&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->cdolar->output  ?>&nbsp; </td>


				<td class="littletablerow" colspan='2'  >&nbsp; </td>

				<td class="littletableheader"><?php echo $form->vence->label    ?>&nbsp;</td>
				<td class="littletablerow"   ><?php echo $form->vence->output   ?>&nbsp;</td>
			</tr>
		</table>
		</td>
	</tr>
	<tr>
		<td>
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
				<td class="littletableheader" width='210;'><?php echo $form->tercero->label   ?>&nbsp;</td>
				<td class="littletablerow"    width='90;'><?php echo $form->tercero->output   ?>&nbsp; </td>
				<td class="littletablerow"   ><div id='nomter'>&nbsp;</div></td>
				<td class="littletableheader" width='90;'><?php echo $form->reteter->label   ?>&nbsp;</td>
				<td class="littletablerow"    width='90;' align="right"><?php echo $form->reteter->output   ?>&nbsp; </td>
			</tr>
		</table>
		</td>
	</tr>
	<tr>
		<td>
<?php if( !$solo) {?>
		<fieldset style='border: 1px outset #9AC8DA;background: #EFEFFF;'>
		<!--legend class="titulofieldset" style='color: #114411;'>Detalle</legend-->
<?php } else { ?>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:160px;'>
<?php } ?>
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr id='__PTPL__'>
				<td class="littletableheaderdet"              >C&oacute;digo</td>
				<td class="littletableheaderdet"              >Descripci&oacute;n del Gasto</td>
				<td class="littletableheaderdet" align="right">Precio</td>
				<td class="littletableheaderdet" align="right">Tasa</td>
				<td class="littletableheaderdet" align="center" width="110px">IVA</td>
				<td class="littletableheaderdet" align="right" width="110px">Importe</td>
				<td class="littletableheaderdet"              >Depto.</td>
				<td class="littletableheaderdet"              >Suc.</td>
				<td class="littletableheaderdet"              >Cargo</td>
				<?php if($form->_status!='show') {?>
					<td class="littletableheaderdet"><a href='#' onclick="add_gitser()" title='Agregar una linea'><?php echo img(array('src' =>"images/agrega4.png", 'height' => 16, 'alt'=>'Agregar otra linea', 'title' => 'Agregar otra linea', 'border'=>'0')); ?></a></td>
				<?php } ?>
			</tr>
			<?php for($i=0; $i < $form->max_rel_count['gitser']; $i++) {
				$obj1 ="codigo_$i";
				$obj2 ="descrip_$i";
				$obj3 ="precio_$i";
				$obj4 ="iva_$i";
				$obj5 ="importe_$i";
				$obj7 ="departa_$i";
				$obj8 ="sucursal_$i";
				$obj9 ="cargo_$i";
				$obj10="ivater_$i";
				$obj11="tasaiva_$i";

				if($form->_status=='show'){
					$ivaval=nformat(round($form->$obj4->value/$form->$obj3->value,2)*100,2);
				}else{
					$ivaval=$form->$obj11->output.$form->$obj10->output;
				}
			?>
			<tr id='tr_gitser_<?php echo $i ?>'>
				<td class="littletablerow" nowrap       ><?php echo $form->$obj1->output; ?></td>
				<td class="littletablerow"              ><?php echo $form->$obj2->output; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$obj3->output; ?></td>
				<td class="littletablerow" align="right" nowrap ><?php echo $ivaval; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$obj4->output; ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$obj5->output; ?></td>
				<td class="littletablerow"              ><?php echo $form->$obj7->output; ?></td>
				<td class="littletablerow"              ><?php echo $form->$obj8->output; ?></td>
				<td class="littletablerow"              ><?php echo $form->$obj9->output; ?></td>
				<?php if($form->_status!='show') { ?>
					<td class="littletablerow" align="center"><a href='#' onclick='del_gitser(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
				<?php }?>
			</tr>
				<?php if($form->_status == 'show' && $form->_dataobject->get('cajachi')=='S'){?>
				<tr id='tr_gitser_D<?php echo $i ?>'>
					<td style='font-size:11px;background: #DFEFFF;font-weight: bold;' colspan='8'>
					<?php
						echo '* '.$form->_dataobject->get_rel('gitser','rif',$i);
						echo ' '.$form->_dataobject->get_rel('gitser','proveedor',$i);
						echo ' Factura: '.$form->_dataobject->get_rel('gitser','numfac',$i);
						echo ' Fecha: '.dbdate_to_human($form->_dataobject->get_rel('gitser','fechafac',$i));
					?>
					</td>
				</tr>
				<?php } // caja chica show ?>
			<?php } // FOR ?>
		</table>
<?php if( !$solo) {?>
		</fieldset>
<?php } else { ?>
		</div>
<?php } 

if($form->_status=='show'){
	$gserd = $this->datasis->damereg('SELECT totpred, totivad, totbrutod, totnetod, creditod FROM gser WHERE id='.$idgser);
?>
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr id='trtotalesb' style="background:#DFDFDF;font-size:12px;font-weight:bold">
				<td align='right'><b><div id='totalesb'>Totales Base :</div></b></td>
				<td align='right'><?php echo $form->totpre->output   ?>&nbsp;</td>
				<td style='text-align:left;color:green;'>$<?php echo nformat($gserd['totpred']);  ?>&nbsp;</td>

				<td align='right'><b>Total I.V.A.:</b></td>
				<td align='right'><?php echo $form->totiva->output   ?>&nbsp;</td>
				<td style='text-align:left;color:green;'>$<?php echo nformat($gserd['totivad']);  ?>&nbsp;</td>

				<td align='right'><b>Total:</b></td>
				<td align='right'><?php echo $form->totbruto->output ?>&nbsp;</td>
				<td style='text-align:left;color:green;'>$<?php echo nformat($gserd['totbrutod']);  ?>&nbsp;</td>
			</tr>
		</table>
<?php } else { ?>
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr id='trtotalesb' style="background:#DFDFDF;font-size:12px;font-weight:bold">
				<td align='right'><b><div id='totalesb'>Totales Base (<?php echo $form->moneda->value;?>):</div></b></td>
				<td align='right'><?php echo $form->totpre->output   ?>&nbsp;</td>
				<td align='right'><b>Total I.V.A.:</b></td>
				<td align='right'><?php echo $form->totiva->output   ?>&nbsp;</td>
				<td align='right'><b>Total:</b></td>
				<td align='right'><?php echo $form->totbruto->output ?>&nbsp;</td>
			</tr>
		</table>
<?php } ?>

		</td>
	</tr>



	<?php if($form->max_rel_count['gereten']>0); ?>
	<tr>
		<td>
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
				<td>
					<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:90px;min-width:550px;width:100%;'>
					<table style="width:100%;border-collapse:collapse;padding:0px;">
						<tr id='__PTPL__gereten'>
							<td class="littletableheaderdet">Retenci&oacute;n ISLR</td>
							<td class="littletableheaderdet" align="center"><span id='terlabel'>Tercero</span></td>
							<td class="littletableheaderdet">Base</td>
							<td class="littletableheaderdet" align="right">Tasa%</td>
							<td class="littletableheaderdet" align="right">Monto</td>
							<?php if($form->_status!='show') {?>
								<td class="littletableheaderdet" align="center" width='18'><a href='#' onclick="add_gereten()" title='Agregar otra retencion'><?php echo img(array('src' =>"images/agrega4.png", 'height' => 16, 'alt'=>'Agregar otra retencion', 'title' => 'Agregar otra retencion', 'border'=>'0')); ?></a></td>
							<?php } ?>
						</tr>
						<?php for($i=0; $i < $form->max_rel_count['gereten']; $i++) {
							$it_codigorete= "codigorete_$i";
							//$it_actividad = "actividad_$i";
							$it_base      = "base_$i";
							$it_porcen    = "porcen_$i";
							$it_monto     = "monto_$i";
							$it_tercero   = "terceroi_$i";
						?>
						<tr id='tr_gereten_<?php echo $i; ?>'>
							<td class="littletablerow" nowrap><?php echo $form->$it_codigorete->output    ?></td>
							<td class="littletablerow" align="center"><?php echo $form->$it_tercero->output   ?></td>
							<td class="littletablerow" align="right"><?php echo $form->$it_base->output   ?></td>
							<td class="littletablerow" align="right"><?php echo $form->$it_porcen->output ?></td>
							<td class="littletablerow" align="right"><?php echo $form->$it_monto->output  ?></td>
							<?php if($form->_status!='show'){ ?>
								<td class="littletablerow" align="center"><a href='#' onclick='del_gereten(<?php echo $i; ?>);return false;'><?php echo img('images/delete.png'); ?></a></td>
							<?php } ?>
						</tr>
						<?php }?>
					</table>
					</div>
				</td><td>
					<div style='border: 1px outset #9AC8DA;background: #FFFBE9;height:90px;'>
					<table style="width:100%;border-collapse:collapse;padding:0px;">
						<tr>
							<td colspan='2' class="littletableheader"  style='background:#FFA500;color:blue;'>
								<table style="width:100%;border-collapse:collapse;padding:0px;"><tr>
									<td>Exonerar la Retencion de IVA</td>
									<td><input type="checkbox" name="_rivaex" id="_rivaex" value="S" title='Exonerar la retencioan de IVA'></td>
								</tr></table>
						</tr><tr>
							<td class="littletableheader">           <?php echo $form->reteiva->label  ?></td>
							<td class="littletablerow" align='right'><?php echo $form->reteiva->output; ?>&nbsp;</td>
						</tr><tr>
<?php if($form->_status=='show'){?>
							<td class="littletableheader">           <?php echo $form->totneto->label  ?>&nbsp;</td>
							<td class="littletablerow" align='right'><?php echo $form->totneto->output.' <span style="color:green"><b>$'.nformat($gserd['totnetod']).'</b></span>'; ?>&nbsp;</td>
<?php } else { ?>
							<td class="littletableheader">           <?php echo $form->totneto->label  ?>&nbsp;</td>
							<td class="littletablerow" align='right'><?php echo $form->totneto->output ?>&nbsp;</td>
<?php } ?>
						</tr>
						<?php
						$mSQL = "SELECT COUNT(*) AS cana FROM banc WHERE activo='S' AND tbanco='FO'";
						if($this->datasis->dameval($mSQL) > 0){ ?>
						<tr>
							<td class="littletableheader" colspan='2' ><?php echo $form->fondo->label  ?>&nbsp;<?php echo $form->fondo->output ?></td>
						</tr>
						<?php }?>
						<?php if($vreduiva=='S'){ ?>
						<tr>
							<td class="littletableheader">Rebaja IVA <?php echo $form->pelectro->output; ?></td>
							<td class="littletablerow" align='right'><?php echo $form->reduiva->output.'% -'.$form->rebamonto->output; ?></td>
						</tr>
						<?php } ?>
					</table>
					</div>
				<td>
			</tr>
		</table>
<?php if( !$solo) {?>
		<?php if( $form->_status != 'show') {?>
			<input name="btn_add_gereten" value="Agregar"  onclick="add_gereten()" class="button" type="button">
			<input name="btn_creten"      value="Calcular" onclick="calcularete()" class="button" type="button">
		<?php } ?>
<?php } ?>
		<?php echo $form_end     ?>
		</td>
	</tr>
	<tr>
		<td align='center'>
			<fieldset style='border: 1px outset #9AC8DA;background: #FFFBE9;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;">
				<tr>
					<td class="titulofieldset"    >Pago:</td>
					<td class="littletableheader" width= '70'  ><?php echo $form->codb1->label    ?>&nbsp;</td>
					<td class="littletablerow"    width='130'  ><?php echo $form->codb1->output   ?>&nbsp;</td>
					<td class="littletableheader" width= '30'  ><?php echo $form->tipo1->label    ?>&nbsp;</td>
					<td class="littletablerow"                 ><?php echo $form->tipo1->output   ?>&nbsp;</td>

					<td class="littletableheader"              ><?php echo $form->cheque1->label  ?>&nbsp;</td>
					<td class="littletablerow"                 ><?php echo $form->cheque1->output ?>&nbsp;</td>

					<td class="littletableheader" align='right'><?php echo $form->monto1->label   ?>&nbsp;</td>
					<td class="littletablerow"                 ><?php echo $form->monto1->output  ?>&nbsp;</td>

					<td class="littletableheader" style='background:#FFA500;color:blue;'><?php echo $form->cnd->label  ?>&nbsp;</td>
					<td class="littletablerow"    style='background:#FFA500;color:blue;'><?php echo $form->cnd->output ?>&nbsp;</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td class="littletableheader"><?php echo $form->benefi->label   ?>&nbsp;</td>
					<td colspan='3' class="littletablerow"><?php echo $form->benefi->output  ?>&nbsp;</td>

					<td class="littletableheader" align='right'><?php echo $form->igtf->label;  ?></td>
					<td class="littletablerow"    align='left' ><?php echo $form->igtf->output; ?></td>

					<td class="littletableheader" align='right'><?php echo $form->credito->label  ?>&nbsp;</td>
					<td class="littletablerow" align='left'    ><?php echo $form->credito->output ?>&nbsp;</td>

					<td class="littletableheader" style='background:#FFA500;color:blue;'><?php echo $form->cargaidb->label  ?>&nbsp;</td>
					<td class="littletablerow"    style='background:#FFA500;color:blue;'><?php echo $form->cargaidb->output ?>&nbsp;</td>
				</tr>
			</table>
			</fieldset>
			</td>
	</tr>

	<tr>
		<td align='center'>
			<fieldset style='border: 1px outset #9AC8DA;background: #FFFBE9;'>
			<table style="width:100%;border-collapse:collapse;padding:0px;">
				<tr>
					<td class="titulofieldset"    >Fondo Promocional:</td>
					<td class="littletablerow"    width='600'  ><?php echo $form->fpromo->output   ?>&nbsp;</td>
				
				    <td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				</tr>
			</table>
			</fieldset>
			</td>
	</tr>

	<tr>
		<td>
			<div id='mfinal' style='font-size:14px;text-align:center'>LOS VALORES ESTAN EXPRESADOS EN BOLIVARES</div>
		</td>
	</tr>
	<?php if($form->_status == 'show'){ ?>
	<tr>
		<td>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
			<legend class="titulofieldset" style='color: #114411;'>Informaci&oacute;n del Registro</legend>
			<table width='100%' cellspacing='1' >
				<tr style='font-size:12px;color:#0B3B0B;background-color: #F7BE81;'>
					<td align='center' >Usuario</td>
					<td align='center' >Nombre </td>
					<td align='center' >Fecha  </td>
					<td align='center' >Hora   </td>
					<td align='center' >Transacci&oacute;n</td>
				</tr>
				<tr>
					<?php
						$mSQL="SELECT us_nombre FROM usuario WHERE us_codigo='".trim($form->_dataobject->get('usuario'))."'";
						$us_nombre = $this->datasis->dameval($mSQL);
					?>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('usuario'); ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $us_nombre ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo dbdate_to_human($form->_dataobject->get('estampa')); ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('hora'); ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $form->_dataobject->get('transac'); ?>&nbsp;</td>
				</tr>
			</table>
			</fieldset>
		</td>
	</tr>
	<tr>
		<td align='center'>
			<a id="mostrasocio" href="javascript:toggle();">Mostrar Complementos</a>
			<div id='asociados' style='display: none'>
				<?php
					$mSQL = "SELECT periodo, nrocomp, emision, impuesto, reiva, round(reiva*100/impuesto,0) porcent FROM riva WHERE transac=? LIMIT 1";
					$query = $this->db->query($mSQL, array(TRIM($form->_dataobject->get('transac'))) );
					if ( $query->num_rows() > 0 ) {
						$row = $query->row();
				?>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
			<legend class="titulofieldset" style='color: #114411;'>Retenci&oacute;n de Impuesto</legend>
			<table width='100%' cellspacing='1' >
				<tr style='font-size:12px;color:#FFEEFF;background-color: #393B0B;'>
					<td align='center'>Per&iacute;odo &nbsp;</td>
					<td align='center'>N&uacute;mero &nbsp;</td>
					<td align='center'>Emisi&oacute;n &nbsp;</td>
					<td align='center'>Impuesto &nbsp;</td>
					<td align='center'>Monto &nbsp;</td>
					<td align='center'>% &nbsp;</td>
				</tr>
				<tr>
					<td class="littletablerow" align='center'><?php echo $row->periodo ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $row->nrocomp ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo dbdate_to_human($row->emision) ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo nformat($row->impuesto) ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo nformat($row->reiva) ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo nformat($row->porcent) ?>&nbsp;</td>
				</tr>
			</table>
			</fieldset>
				<?php }; ?>
				<?php
					$mSQL = "SELECT CONCAT(tipo_op, numero) numero, CONCAT(codbanc,'-', banco) codbanc, monto, concepto FROM bmov WHERE transac=? LIMIT 1";
					$query = $this->db->query($mSQL, array(trim($form->_dataobject->get('transac'))) );
					if ( $query->num_rows() > 0 ) {
						$row = $query->row(); ?>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
			<legend class="titulofieldset" style='color: #114411;'>Registro en Bancos</legend>
			<table width='100%' cellspacing='1'>
				<tr>
					<td align='center' style='font-size:12px;color:#FFEEFF;background-color: #582314;'>Numero&nbsp;</td>
					<td align='center' style='font-size:12px;color:#FFEEFF;background-color: #582314;'>Caja/Banco&nbsp;</td>
					<td align='center' style='font-size:12px;color:#FFEEFF;background-color: #582314;'>Monto &nbsp;</td>
					<td align='center' style='font-size:12px;color:#FFEEFF;background-color: #582314;'>Concepto &nbsp;</td>
				</tr>
				<tr>
					<td class="littletablerow" align='center'><?php echo $row->numero ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $row->codbanc ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo nformat($row->monto) ?>&nbsp;</td>
					<td class="littletablerow" align='center'><?php echo $row->concepto ?>&nbsp;</td>
				</tr>
			</table>
			</fieldset>
				<?php }; ?>
			<?php
				$mSQL = "SELECT CONCAT(tipo_doc, numero) numero, CONCAT(cod_prv,'-',nombre) cod_prv, monto*(tipo_doc IN ('FC','ND','GI')) debe, monto*(tipo_doc NOT IN ('FC','ND','GI')) haber , monto-abonos saldo FROM sprm WHERE transac=? ";
				$query = $this->db->query($mSQL, array(trim($form->_dataobject->get('transac'))) );
				if ( $query->num_rows() > 0 ) { ?>
			<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
			<legend class="titulofieldset" style='color: #114411;'>Estado de Cuenta</legend>
			<table width='100%' cellspacing='1'>
				<tr style='font-size:12px;color:#FFEEFF;background-color: #61380B;'>
					<td align='center'>Numero &nbsp;</td>
					<td align='center'>Proveedor &nbsp;</td>
					<td align='center'>Debe &nbsp;</td>
					<td align='center'>Haber &nbsp;</td>
					<td align='center'>Saldo &nbsp;</td>
				</tr>
					<?php foreach( $query->result() as $row ){ ?>
				<tr>
					<td class="littletablerow" align='center'><?php echo $row->numero ?>&nbsp;</td>
					<td class="littletablerow" align='left'>  <?php echo $row->cod_prv ?>&nbsp;</td>
					<td class="littletablerow" align='right'> <?php echo nformat($row->debe) ?>&nbsp;</td>
					<td class="littletablerow" align='right'> <?php echo nformat($row->haber) ?>&nbsp;</td>
					<td class="littletablerow" align='right'> <?php echo nformat($row->saldo) ?>&nbsp;</td>
				</tr>
					<?php }; ?>
			</fieldset>
			</table>
				<?php }; ?>
			</div>
		</td>
	</tr>
	<?php } ?>
</table>
<?php endif; ?>
