<?php
//**********************************************************************
//Variable usada para la dolarizacion
//$spredolar=$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados');

$modocal  = $this->datasis->traevalor('SINVMODOCAL','Calculo de precio en USD a tasa oficial ');
if ($modocal <> 'S') $modocal = 'N';

if ($modocal == 'S') 
	$tasadolar = $this->datasis->tasafechaeu();
else
	$tasadolar = $this->datasis->tasafechaeu('','referencia');

$monemas = 'USD';
$monesim = '$';
$eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
if ($eurodolar=='S') {
	$monemas = 'EUR';
	$monesim = '€';
}


//
//**********************************************************************
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

$campos=$form->template_details('itspre');
$scampos  ='<tr id="tr_itspre_<#i#>">';
$scampos .='<td class="littletablerow" align="left" >'.$campos['codigo']['field'].'</td>';
$scampos .='<td class="littletablerow" align="left" >'.$campos['desca']['field'].$campos['detalle']['field'].'</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['cana']['field'].  '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['preca']['field']. '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['descu']['field']. '</td>';
$scampos .='<td class="littletablerow" align="right">'.$campos['importe']['field'];
$scampos .='<td class="littletablerow" align="right">'.$campos['imported']['field']. '</td>';
for($o=1;$o<5;$o++){
	$it_obj   = "precio${o}";
	$scampos .= $campos[$it_obj]['field'];
}
$scampos .= $campos['itiva']['field'];
$scampos .= $campos['sinvtipo']['field'];
$scampos .= $campos['ultimo']['field'];
$scampos .= $campos['pond']['field'];
$scampos .= $campos['sinvclave']['field'];
$scampos .= $campos['sinvpeso']['field'].'</td>';
$scampos .= '<td class="littletablerow"  align="center"><a href=# onclick="del_itspre(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($scampos);

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

echo $form_scripts;
echo $form_begin;

$nomtitu = $this->datasis->dameval('SELECT descrip FROM sinv WHERE codigo='.$this->db->escape($form->titulo->value));

$modoiva = $this->datasis->traevalor('SPREMODOIVA','Modo de IVA, Incluido o Excluido');

if($form->_status!='show'){
	$_ivas = $this->datasis->ivaplica();
?>

<script language="javascript" type="text/javascript">
var itspre_cont= <?php echo $form->max_rel_count['itspre']; ?>;
var ptasa      = <?php echo $_ivas['tasa']; ?>;
var padicional = <?php echo $_ivas['sobretasa']; ?>;
var preducida  = <?php echo $_ivas['redutasa']; ?>;

$(function(){

	$(".inputnum").numeric(".");
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$("#vence").datepicker({ dateFormat:"dd/mm/yy"});
	$("#fechadep").datepicker({ dateFormat:"dd/mm/yy"});
	$("#fechaeve").datepicker({ dateFormat:"dd/mm/yy"});
	$("#cod_cli").focus();

	if ( $('#moneda').val() == 'USD'){
		cmoneda();
	} else {
		totalizar();
	}

	for(var i=0;i < <?php echo $form->max_rel_count['itspre']; ?>;i++){
		cdropdown(i);
		cdescrip(i);
		autocod(i.toString());
	}

	$("#fecha").change(function (){ chfecha(); });

	$('#cod_cli').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscascli'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$('#nombre').val('');
							$('#rifci').val('');
							$('#cod_cli').val('');
							$('#sclitipo').val('');
							$('#direc').val('');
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
			$('#cod_cli').attr("readonly", "readonly");

			$('#nombre').val(ui.item.nombre);
			$('#rifci').val(ui.item.rifci);
			$('#cod_cli').val(ui.item.cod_cli);
			$('#sclitipo').val(ui.item.tipo);
			$('#direc').val(ui.item.direc);
			$('#vd').val(ui.item.vendedor);

			setTimeout(function() {  $('#cod_cli').removeAttr("readonly"); }, 1500);
		}
	});

	$('input[name^="cana_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itspre();
			return false;
		}
	});

	$('#historia').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('medico/medhisto/buscahisto'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length != 0){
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
			$('#historia').attr("readonly", "readonly");
			setTimeout(function() {  $('#historia').removeAttr("readonly"); }, 1500);
		}
	});
	chfecha();
});


function chfecha(){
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

function buscarep(id,codigo){
	$('#tr_itspre_'+id).css("background-color", "transparent");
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
						$('#codigo_'+ind).focus();
						$('#codigo_'+ind).select();
						$('#tr_itspre_'+id).css("background-color", "#FFFF28");
					}
				}
			}
		}
	});
}

function canachan(i){
	var clave  = $('#sinvclave_'+i).val();
	var cana   = Number($('#cana_'+i).val());
	var ncana  = cana;
	//var tipo_doc = $('#tipo_doc').val();
	if(clave.match(/^VX[0-9\.]+$/)){
		var factor = Number(clave.replace(/^VX0*/g,""));
		if(cana > 0){
			if(factor>1){
				if(cana%factor!==0){
					 ncana= Math.ceil(cana/factor)*factor;
				}
			}
		}
	}
	if(ncana!=cana){
		$('#cana_'+i).val(ncana);
	}

	importe(i);
}

//**********************************************************************
// Cambia de moneda
function cmoneda(){
	var cdolar = Number($('#cdolar').val());
    var moneda = $('#moneda').val();
	var arr    = $('input[name^="importe_"]');
	var cana   = 0;
	var preca  = 0;
	var ind    = 0;

	$.each(arr, function() {
		pos = this.name.lastIndexOf('_');
//console.log('arreglo='+pos+' Codigo='+$('#codigo_'+ind).val());
		if(pos>0){
			ind   = this.name.substring(pos+1);
			cana  = $('#cana_'+ind).val();
			preca = Number($('#preca_'+ind).val());
			descu = Number($('#descu_'+ind).val());
			iva   = Number($('#itiva_'+ind).val());

//console.log($('#preca_'+ind).val()+moneda+cdolar);

			$("#preca_"+ind+" option").each(function(index,el){
				$nuevo = 0;
				if(el.value!='o'){
					if (moneda=='USD'){
						nuevo = Number(el.value)/cdolar;
					}else{
						nuevo = Number(el.value)*cdolar;
					}
					nuevo = roundNumber(nuevo,2);
					idp = index+1;
					if (idp <= 4) {
						$('#precio'+idp+'_'+ind).val(nuevo);
					}
					el.value = nuevo;
					el.text  = nformat(nuevo,2);
					//console.log(index+' Antes='+el.value+' Nuevo='+nuevo);
				}
			});

			if(!$('#preca_'+ind).is("select")) {
				for(ii=1;ii<5;ii++){
					if (moneda=='USD'){
						nuevo = $('#precio'+ii+'_'+ind).val();
						$('#precio'+ii+'_'+ind).val(roundNumber(nuevo/cdolar,2));
					}else{
						nuevo = $('#precio'+ii+'_'+ind).val();
						$('#precio'+ii+'_'+ind).val(roundNumber(nuevo*cdolar,2));
					}
				}
			}

			if (moneda=='USD'){
				tp1 = roundNumber(preca/cdolar,2);
				tp2 = roundNumber(descu/cdolar,2);
			} else {
				tp1 = roundNumber(preca*cdolar,2);
				tp2 = roundNumber(descu*cdolar,2);
			}
//console.log('preca(tp1)='+tp1+'  Descu(tp2)='+tp2);

			$('#descu_'+ind).val(tp2);
			$('#preca_'+ind).val(tp1);
			$('#importe_'+ind).val((tp1-tp2)*cana)
			importe(ind);
			cdropdown(ind);
		}
	});
	totalizar();
}

//**********************************************************************
// Cambia la tasa
function cadolar(){
	totalizar();
}


function scliadd() {
	$.post("<?php echo site_url('ventas/scli/dataeditdialog/create') ?>", function(data){
		$('#scliexp').html(data);
		$('#scliexp').dialog('open');
	});
};

function descuentochan(i){
	importe(i);
}

function importe(id){
	var ind      = id.toString();
	var descu    = Number($('#descu_'+ind).val());
	var cana     = Number($('#cana_' +ind).val());
	var preca    = Number($('#preca_'+ind).val());
	var iva      = Number($('#itiva_'+ind).val());
	var importe  = 0;
	var imported = 0;
	var modoiva  = "<?php echo $modoiva; ?>";

	var importe_d  = 0;
	var importebs  = 0;
	//var tasadolar  = <?php echo $tasadolar; ?>;
	var tasadolar  = Number($('#cdolar').val());
	var decimales  = 2; 
	var moneda     = $('#moneda').val();
	
	if(descu>0){
		descu = roundNumber(descu*100/(100+iva),2)
		preca = preca - descu;
	}

	importe = roundNumber(cana*preca,2);
	$('#importe_'+ind).val(importe);
	$('#importe_'+ind+'_val').text(nformat(importe,2));

	if (modoiva == 'E'){
		$('#importe_'+ind+'_val').text(nformat(importe,2));
		imported = importe;
	} else {
		$('#importe_'+ind+'_val').text(nformat(importe*(100+iva)/100,2));
		imported = importe*(100+iva)/100;
	}

	importebs  = imported;
	if (moneda == 'VES'){
		importe_d = nformat(importebs/tasadolar,2);
	} else {
		importe_d = nformat(importebs*tasadolar,2);
	}
	$('#imported_'+ind+'_val').text(importe_d);
	$('#imported_'+ind+'_val').css('color','#008000');
	$('#imported_'+ind+'_val').css({'font-weight': 'bold'});

	totalizar();
}

function totalizar(){
	var iva     = 0;
	var totalg  = 0;
	var itiva   = 0;
	var itpeso  = 0;
	var totals  = 0;
	var importe = 0;
	var peso    = 0;
	var cana    = 0;
	var descu   = 0;
	// En divisa
	var totalsd = 0;
	var ivad    = 0;
	var totalgd = 0;
	var descud  = 0;

	//var tasadolar = <?php echo $tasadolar; ?>;
	var tasadolar  = Number($('#cdolar').val());
	var decimales = 2; 
	var moneda    = $('#moneda').val();

	var arr=$('input[name^="importe_"]');
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(pos>0){
			ind     = this.name.substring(pos+1);
			cana    = Number($('#cana_'+ind).val());
			itiva   = Number($('#itiva_'+ind).val());
			itpeso  = Number($('#sinvpeso_'+ind).val());
			importe = Number(this.value);

			peso    = peso+(itpeso*cana);
			iva     = iva+importe*(itiva/100);
			totals  = totals+importe;
		}
	});
	$('#peso').  val(roundNumber(peso,2));
	$('#totalg').val(roundNumber(totals+iva,2));
	$('#totals').val(roundNumber(totals,2));
	$('#iva').   val(roundNumber(iva,2));
	
	$('#peso_val').  text(nformat(peso,2));
	$('#totalg_val').text(nformat(totals+iva,2));
	$('#totals_val').text(nformat(totals,2));
	$('#ivat_val').  text(nformat(iva,2));
	
	if ( moneda == 'VES'){
		totalsd = totals/tasadolar;
		ivad    = iva/tasadolar;
		totalgd = (totals+iva)/tasadolar;
	} else {
		totalsd = totals*tasadolar;
		ivad    = iva*tasadolar;
		totalgd = (totals+iva)*tasadolar;
	}
	$('#totals_d').text(nformat(totalsd,decimales));
	$('#iva_d').   text(nformat(ivad,decimales));
	$('#totalg_d').text(nformat(totalgd,decimales));

}

function add_itspre(){
	var htm = <?php echo $campos; ?>;
	can = itspre_cont.toString();
	con = (itspre_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$('#__INPL__').after(htm);
	$('#cana_'+can).numeric(".");
	$('#cana_'+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itspre();
			return false;
		}
	});
	autocod(can);
	$('#codigo_'+can).focus();
	$('#descu_'+can).val('0');
	itspre_cont=itspre_cont+1;
}

function post_precioselec(ind,obj){
	var modoiva = "<?php echo $modoiva; ?>";
	if(obj.value=='o'){
		var itiva = Number($('#itiva_'+ind).val());
		var ittipo= $('#sinvtipo_'+ind).val();
		var renum = /^[0-9]+\.?[0-9*]*$/;
		var repor = /^[0-9]+\.?[0-9*]*%$/;

		otro = prompt('Precio nuevo','');
		if(renum.test(otro)){
			otro = Number(otro);
			if(otro>0){
				var opt  = document.createElement("option");
				opt.text = nformat(otro,2);
				if ( modoiva == 'E'){
					opt.value= roundNumber(otro,2);
				} else {
					opt.value= roundNumber(otro*100/(100+itiva),2);
				}
				obj.add(opt,null);
				obj.selectedIndex=obj.length-1;
			}
		}else if(repor.test(otro) && ittipo.substr(0,1)=='S'){
			otro = otro.replace("%","");
			$('#importe_'+ind).val('0');
			totalizar(ind);
			otro = Number(otro)/100;
			if(otro>0){
				var valor = Number($('#totalg').val())*otro;
				var opt   = document.createElement('option');
				opt.text  = nformat(valor,2);
				if (modoiva == 'E'){ 
					opt.value = roundNumber(otro,2);
				} else {
					opt.value = roundNumber(valor*100/(100+itiva),2);
				}
				obj.add(opt,null);
				obj.selectedIndex = obj.length-1;
			}
		}else{
			var ctipo = $('#sclitipo').val();
			var tipo  = Number(ctipo); 
			if(tipo>0) tipo=tipo-1;
			obj.selectedIndex = tipo;
		}
console.log('post_precioselec Con objeto'+ind);
	} else {
console.log('post_precioselec Sin objeto'+ind);
	}
	importe(ind);
}

function post_modbus_scli(){
	var tipo = Number($('#sclitipo').val()); if(tipo>0) tipo=tipo-1;

	var arr=$('select[name^="preca_"]');
	$.each(arr, function() {
		nom = this.name;
		pos = this.name.lastIndexOf('_');
		if(!otro){
			obj.selectedIndex=tipo;
		}else{
			if(pos>0){
				ind  = this.name.substring(pos+1);
				id   = Number(ind);
				tipo = $('#sinvtipo_'+ind).val();
				if(tipo!='Servicio'){
					this.selectedIndex=tipo;
					importe(id);
				}
			}
		}
	});
	totalizar();
}

function post_modbus_sinv(nind){
	ind = nind.toString();
	var tipo =Number($('#sclitipo').val()); if(tipo>0) tipo=tipo-1;
	$('#preca_'+ind).empty();
	var arr=$('#preca_'+ind);
	cdropdown(nind);
	cdescrip(nind);
	$.each(arr, function() { this.selectedIndex=tipo; });
	importe(nind);
	totalizar();
}

function cdropdown(nind){
	var ind     = nind.toString();
	var preca   = $('#preca_'+ind).val();
	var itiva   = Number($('#itiva_'+ind).val());
	var pprecio = document.createElement('select');
	var cdolar  = $('#moneda').val();
	var modoiva = "<?php echo $modoiva; ?>";
    var moneda  = $('#moneda').val();

	pprecio.setAttribute('id',       'preca_'+ind);
	pprecio.setAttribute('name',     'preca_'+ind);
	pprecio.setAttribute('class',    'select');
	pprecio.setAttribute('style',    'width: 100px');
	pprecio.setAttribute('onchange', 'post_precioselec('+ind+',this)');

	var ban = 0;
	var ii  = 0;
	var id  = '';

	if(preca==null || preca.length==0 || Number(preca)==0) ban=1;
	for(ii=1;ii<5;ii++){
		id  = ii.toString();
		val = Number($('#precio'+id+'_'+ind).val());
		if (modoiva == 'E'){
			ntt = val;
		} else {
			ntt = val*(1+(itiva/100));
		}

		opt = document.createElement('option');
		opt.text  = nformat(ntt,2);
		opt.value = val;
		pprecio.add(opt,null);
		if(val==preca){
			ban = 1;
			pprecio.selectedIndex=ii-1;
		}
console.log('ntt='+ntt+' Indice='+ii);
	}

	if(ban==0){
		opt = document.createElement('option');
		if (modoiva == 'E'){ 
			opt.text = nformat(Number(preca),2);
		} else {
			opt.text = nformat(Number(preca)*(1+(itiva/100)),2);
		}
		opt.value = preca;
		pprecio.add(opt,null);
		pprecio.selectedIndex=4;
	}

	opt       = document.createElement("option");
	opt.text  = 'Otro';
	opt.value = 'o';
	pprecio.add(opt,null);
console.log('preca='+preca+' Codigo='+$('#codigo_'+ind,).val());

	$('#preca_'+ind).replaceWith(pprecio);
}

//Cambia el campo descripcion en caso ser servicio
function cdescrip(nind){
	var ind=nind.toString();
	var tipo =$("#sinvtipo_"+ind).val();

	if(tipo=='Servicio'){
		var desca  =$("#desca_"+ind).val();
		var detalle=$("#detalle_"+ind).val();
		var ddetalle = document.createElement("textarea");
		ddetalle.setAttribute("id"    , "detalle_"+ind);
		ddetalle.setAttribute("name"  , "detalle_"+ind);
		ddetalle.setAttribute("class" , "textarea");
		ddetalle.setAttribute("cols"  , 66);
		ddetalle.setAttribute("rows"  , 1);
		$("#detalle_"+ind).replaceWith(ddetalle);

		if(detalle.length==0){
			$("#detalle_"+ind).val(desca);
		}else{
			$("#detalle_"+ind).val(detalle);
		}

		var ddesca = document.createElement("input");
		ddesca.setAttribute("type",   "hidden");
		ddesca.setAttribute("id",     "desca_"+ind);
		ddesca.setAttribute("name",   "desca_"+ind);
		ddesca.setAttribute("value",   desca);
		$("#desca_"+ind).replaceWith(ddesca);
	}else{
		var ddetalle = document.createElement("input");
		ddetalle.setAttribute("type",  "hidden");
		ddetalle.setAttribute("id",    "detalle_"+ind);
		ddetalle.setAttribute("name",  "detalle_"+ind);
		ddetalle.setAttribute("value", "");
		$("#detalle_"+ind).replaceWith(ddetalle);

		var desca = $("#desca_"+ind).val();
		var ddeca = document.createElement("input");
		ddeca.setAttribute("id",        "desca_"+ind);
		ddeca.setAttribute("name",      "desca_"+ind);
		ddeca.setAttribute("class",     "input");
		ddeca.setAttribute("style",     'width:100%');
		ddeca.setAttribute("maxlength", 50);
		ddeca.setAttribute("readonly",  "readonly");
		ddeca.setAttribute("value",     desca);
		$("#desca_"+ind).replaceWith(ddeca);
	}
}

//Agrega el autocomplete
function autocod(id){
	var decimales = 2; 
	
	$('#codigo_'+id).autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinv'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term,"moneda":$("#moneda").val()},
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
			$('#codigo_'+id).attr('readonly', 'readonly');
			$('#codigo_'+id).val(ui.item.codigo);
			$('#desca_'+id).val(ui.item.descrip);
			$('#precio1_'+id).val(ui.item.base1);
			$('#precio2_'+id).val(ui.item.base2);
			$('#precio3_'+id).val(ui.item.base3);
			$('#precio4_'+id).val(ui.item.base4);
			$('#sinvtipo_'+id).val(ui.item.tipo);
			$('#sinvpeso_'+id).val(ui.item.peso);
			$('#sinvclave_'+id).val(ui.item.clave);
			$('#pond_'+id).val(ui.item.pond);
			$('#ultimo_'+id).val(ui.item.ultimo);

			$('#cana_'+id).val('1');
			if(ui.item.clave.match(/^VX[0-9\.]+$/)){
				var factor = Number(ui.item.clave.replace(/^VX0*/g,""));
				if(factor>1){
					$('#cana_'+id).val(factor);
				}
			}
			$('#cana_'+id).focus();
			$('#cana_'+id).select();

			if(ui.item.talicuota=='G'){
				$('#itiva_'+id).val(ptasa);
			}else if(ui.item.talicuota=='E'){
				$('#itiva_'+id).val('0');
			}else if(ui.item.talicuota=='R'){
				$('#itiva_'+id).val(preducida);
			}else if(ui.item.talicuota=='A'){
				('#itiva_'+id).val(padicional);
			}else{
				$('#itiva_'+id).val(ui.item.iva);
			}
			$('#infoprod').html(ui.item.cargo);


			var tipo = Number($('#sclitipo').val()); if(tipo>0) tipo=tipo-1;
			$('#preca_'+id).empty();
			cdropdown(id);
			cdescrip(id);

			var arr  = $('#preca_'+id);
			$.each(arr, function() { this.selectedIndex=tipo; });
			importe(id);
			totalizar();
			buscarep(id,ui.item.codigo);

			setTimeout(function() { $('#codigo_'+id).removeAttr("readonly"); }, 1500);
		},
		open: function() { $('#codigo_'+id).autocomplete("widget").width(420) }
	}).data( "ui-autocomplete" )._renderItem = function( ul, item ) {
		return $("<li>")
		.append("<a><table style='width:100%;border-collapse:collapse;padding:0px;'><tr><td colspan='6' style='font-size:14px;color:#0B0B61;'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td><td>Precio: </td><td><b>" + nformat(item.base1,2) + "</b></td><td>Existencia:</td><td>" + item.existen + "</td><td></td><td>Dolar:</td><td style='font-weight: bold;font-size:1.2em;color:#008000'>" + nformat(item.dolar,decimales) + "</td></tr></table></a>" )
		.appendTo(ul);
	};
}

function del_itspre(id){
	id = id.toString();
	$('#tr_itspre_'+id).remove();

	var arr = $('input[id^="codigo_"]');
	if(arr.length<=0){
		add_itspre();
	}

	totalizar();
}

</script>
<?php } ?>

<table style='align:center;border-collapse:collapse;padding:0px;width:100%;'>
	<tr>
		<td>
		<table width='100%'>
			<tr>
				<td>
				<table width="100%" style="margin:0;width:100%;border:1px solid #9AC8DA;border-collapse:collapse;padding:0px;">
					<tr>
						<td class="littletableheader"><?php echo $form->cliente->label;  ?>
						<?php if($form->_status!='show'){ ?>
						<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente')); ?></a>
						<?php } ?>
						</td>
						<td class="littletablerow"   ><?php echo $form->cliente->output,$form->sclitipo->output; ?></td>
						<td class="littletableheader" width='100'      ><?php echo $form->rifci->label; ?>&nbsp;</td>
						<td class="littletablerow"            ><?php echo $form->rifci->output;   ?>&nbsp;</td>
						<td class="littletableheader"><?php echo $form->fecha->label;    ?></td>
						<td class="littletablerow"   ><?php echo $form->fecha->output;   ?></td>
					</tr><tr>
						<td class="littletableheader"><?php echo $form->nombre->label;  ?></td>
						<td class="littletablerow" colspan='3'><?php echo $form->nombre->output;  ?>&nbsp;</td>
						<td class="littletableheader"><?php echo $form->vence->label;    ?></td>
						<td class="littletablerow"   ><?php echo $form->vence->output;   ?></td>
					</tr><tr>
						<td class="littletableheader"         ><?php echo $form->direc->label  ?>&nbsp;</td>
						<td class="littletablerow" colspan='3'><?php echo $form->direc->output ?>&nbsp;</td>
						<td class="littletableheader"><?php echo $form->cdolar->label;    ?></td>
						<td class="littletablerow"   ><?php echo $form->cdolar->output;   ?></td>
					</tr><tr>
						<td class="littletableheader"         ><?php echo $form->dire1->label  ?>&nbsp;</td>
						<td class="littletablerow" colspan='3'><?php echo $form->dire1->output ?>&nbsp;</td>
						<td class="littletableheader" ><?php echo $form->moneda->label; ?>&nbsp;</td>
						<td class="littletablerow"    ><?php echo $form->moneda->output; ?>&nbsp;</td>
					</tr>
				</table>
				</td>
				<td>
				<table width="100%" style="margin:0; width:100%;border:1px solid #9AC8DA;border-collapse:collapse;padding:0px;">
					<tr>
						<td class="littletableheader"><?php echo $form->vd->label     ?>&nbsp;</td>
						<td class="littletablerow">   <?php echo $form->vd->output    ?>&nbsp;</td>
					</tr><tr>
						<td class="littletableheader"><?php echo $form->telefono->label;    ?>*&nbsp;</td>
						<td class="littletablerow">   <?php echo $form->telefono->output;   ?>&nbsp;</td>
					</tr><tr>
						<td class="littletableheader"><?php echo $form->email->label  ?>&nbsp;</td>
						<td class="littletablerow"   ><?php echo $form->email->output ?>&nbsp;</td>
					</tr><tr>
<?php
if($this->db->table_exists('medhisto')){
	$hay = $this->datasis->dameval('SELECT COUNT(*) FROM medhisto');
	if($hay > 0){
?>
						<td class="littletableheader"><?php echo $form->historia->label  ?>&nbsp;</td>
						<td class="littletablerow"   ><?php echo $form->historia->output ?>&nbsp;</td>
<?php } else { ?>
						<td class="littletableheader"><?php echo $form->mercalib->label  ?>&nbsp;</td>
						<td class="littletablerow"   ><?php echo $form->mercalib->output ?>&nbsp;</td>
<?php }} else {	?>
						<td class="littletableheader"><?php echo $form->mercalib->label  ?>&nbsp;</td>
						<td class="littletablerow"   ><?php echo $form->mercalib->output ?>&nbsp;</td>
<?php }	?>

					</tr>
				</table>
				</td>
			<tr>
		</table>
		</td>
	</tr><tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:200px;width:100%;'>
		<table style='width:100%;' >
			<tr id='__INPL__' bgcolor='#7098D0'>
				<th style='color:white;width:120px;'><strong>C&oacute;digo</strong></th>
				<th style='color:white'><strong>Descripci&oacute;n</strong>&nbsp;</th>
				<th style='color:white;width: 70px;'><strong>Cantidad</strong></th>
				<th style='color:white;width:100px;'><strong>Precio</strong></th>
				<th style='color:white;width: 50px;'><strong>Descuento</strong></th>
				<th style='color:white;width: 90px;'><strong>Importe</strong></th>
				<th style='color:white;width: 90px;'><strong>Imp. <?php echo $monesim; ?></strong></th>
				<?php if($form->_status!='show') {?>
					<th bgcolor='#7098D0'><a href="#" onClick="add_itspre();"><?php echo image('add1-.png'); ?></a></th>
				<?php } ?>
			</tr>

			<?php for($i=0;$i<$form->max_rel_count['itspre'];$i++) {
				$it_codigo    = "codigo_${i}";
				$it_desca     = "desca_${i}";
				$it_cana      = "cana_${i}";
				$it_descu     = "descu_${i}";
				$it_preca     = "preca_${i}";
				$it_importe   = "importe_${i}";
				$it_iva       = "itiva_${i}";
				$it_ultimo    = "ultimo_${i}";
				$it_pond      = "pond_${i}";
				$it_peso      = "sinvpeso_${i}";
				$it_tipo      = "sinvtipo_${i}";
				$it_ultimo    = "ultimo_${i}";
				$it_detalle   = "detalle_${i}";
				$it_pond      = "pond_${i}";
				$it_clave     = "sinvclave_${i}";
				$it_imported  = "imported_${i}";

				$pprecios='';
				for($o=1;$o<5;$o++){
					$it_obj   = "precio${o}_${i}";
					$pprecios.= $form->$it_obj->output;
				}
				$pprecios .= $form->$it_ultimo->output;
				$pprecios .= $form->$it_pond->output;
				$pprecios .= $form->$it_iva->output;
				$pprecios .= $form->$it_peso->output;
				$pprecios .= $form->$it_tipo->output;
				$pprecios .= $form->$it_clave->output;
			?>

			<tr id='tr_itspre_<?php echo $i; ?>'>
				<td class="littletablerow" align="left" ><?php echo $form->$it_codigo->output; ?></td>
				<td class="littletablerow" align="left" ><?php
					if($form->_status=='show' && strlen($form->$it_detalle->value)>0){
						echo  '<pre>'.htmlspecialchars($form->$it_detalle->value).'</pre>';
					}else{
						echo $form->$it_desca->output.$form->$it_detalle->output;
					}
				?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_cana->output;   ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_preca->output;  ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_descu->output;   ?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_importe->output.$pprecios;?></td>
				<td class="littletablerow" align="right"><?php echo $form->$it_imported->output; ?></td>

				<?php if($form->_status!='show') {?>
				<td class="littletablerow" align='center'>
					<a href='#' onclick='del_itspre(<?php echo $i ?>);return false;'><?php echo img('images/delete.png'); ?></a>
				</td>
				<?php } ?>
			</tr>
			<?php } ?>
		</table>
		</div>
		</td>
	</tr>
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;width:100%;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;' border='1'>
			<tr>
				<td class="littletableheader" width= '70' rowspan='2'><?php echo $form->observa->label;  ?></td>
				<td class="littletablerow"    width='320' rowspan='2'><?php echo $form->observa->output; ?></td>
				<td class="littletableheader"             rowspan='2'><?php echo $form->peso->label; ?><br><?php echo $form->peso->output; ?>&nbsp;</td>
				<td class="littletableheader"                        ><?php echo $form->totals->label;   ?></td>
				<td class="littletablerow"    align='right' style='font-size:14px;color:#000800'><b id='totals_val'><?php echo nformat($form->totals->value); ?></b><?php echo $form->totals->output; ?></td>
				<td class="littletableheader" align='right'><?php echo $monesim; ?></td>
				<td class="littletablerow"    align='right' style='font-size:14px;color:#008000'><b id='totals_d'></b></td>
			</tr><tr>
				<td class="littletableheader"><?php echo $form->ivat->label;    ?></td>
				<td class="littletablerow" align='right'><b id='ivat_val'><?php echo nformat($form->ivat->value); ?></b><?php echo $form->ivat->output; ?></td>
				<td class="littletableheader" align='right'><?php echo $monesim; ?></td>
				<td class="littletablerow"    align='right' style='font-size:14px;color:#008000'><b id='iva_d'></b></td>
			</tr><tr>
				<td class="littletableheader" ><?php echo $form->titulo->label; ?>&nbsp;</td>
				<td class="littletablerow"    ><?php echo $form->titulo->output; ?>&nbsp;<div id='nomtitu'><?php echo $nomtitu; ?></div></td>
				<td class="littletableheader" >&nbsp;</td>
				<td class="littletableheader" ><?php echo $form->totalg->label;  ?></td>
				<td class="littletablerow"    align='right' style='font-size:14px;font-weight: bold'><b id='totalg_val'><?php echo nformat($form->totalg->value); ?></b><?php echo $form->totalg->output; ?></td>
				<td class="littletableheader" align='right'><?php echo $monesim; ?></td>
				<td class="littletablerow"    align='right' style='font-size:14px;color:#008000'><b style='font-size:1.2em' id='totalg_d'></b></td>
			</tr>
		</table>
		</div>
		</td>
	</tr>
	<tr>
		<td>
		<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;width:100%;'>
		<table width='100%'>
			<tr>
				<td>
					<table width='100%' border='0'>
						<tr>
							<td rowspan='2'><b>ANTICIPO</b></td>
							<td class="littletableheader"><?php echo $form->codbanc->label;   ?></td>
							<td class="littletablerow"   ><?php echo $form->codbanc->output;  ?></td>
							<td class="littletableheader"><?php echo $form->tipo_op->label;   ?></td>
							<td class="littletablerow"   ><?php echo $form->tipo_op->output;  ?></td>
						</tr><tr>
							<td class="littletableheader"><?php echo $form->fechadep->label;  ?></td>
							<td class="littletablerow"   ><?php echo $form->fechadep->output; ?></td>
							<td class="littletableheader"><?php echo $form->num_ref->label;   ?></td>
							<td class="littletablerow"   ><?php echo $form->num_ref->output;  ?></td>
						</tr>
					</table>
				</td><td>
					<table style='width:100%;border: 1px solid #9AC8DA;background:#F1F871;'>
						<tr>
							<td rowspan='2' style='background:#DCBA06;' ><b>EVENTO</b></td>
							<td class="littletablerow">Fecha: </td>
							<td class="littletablerow"   ><?php echo $form->fechaeve->output; ?></td>
						</tr><tr>
							<td class="littletablerow">Nro. de personas: </td>
							<td class="littletablerow"   ><?php echo $form->pax->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		</div>
		</td>
	</tr>
</table>
<div id="infoprod"></div>

<?php echo $form_end; ?>
<?php endif; ?>
