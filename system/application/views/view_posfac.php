<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Punto de Venta</title>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<?php
echo styledi('rapyd.css');
echo styledi('ventanas.css');
?>
<link rel="stylesheet" href="<?php echo site_url('system/application/rapyd/libraries/jscalendar/calendar.css')        ?>" type="text/css" />
<link rel="stylesheet" href="<?php echo site_url('system/application/rapyd/elements/proteo/css/rapyd_components.css') ?>" type="text/css" />
<?php
//Array de Temas Adicionales
if(isset($temas)){
	foreach( $temas as $temaco ){echo style('themes/'.$temaco.'/'.$temaco.'.css');}
}

echo style('themes/proteo/proteo.css');
echo style('slidebars.min.css');
echo script('jquery-min.js');
echo script('jquery-migrate-min.js');
echo phpscript('nformat.js');
echo script('jquery-ui.custom.min.js');
echo script('jquery.ui.selectmenu.js');
echo style('jquery.ui.selectmenu.css');
echo script('plugins/jquery.numeric.pack.js');
echo script('plugins/jquery.floatnumber.js');
echo script('plugins/slidebars.min.js');

if(isset($jquerys)){
	foreach($jquerys as $jq){ echo script($jq); }
}

echo "\n<!-- Block Out -->\n";
echo script('plugins/jquery.blockUI.js');

echo "\n<!-- Impromptu -->\n";
echo script('jquery-impromptu.js');
echo style('impromptu/default.css');

echo script('apprise-1.5.min.js');
echo style('apprise.min.css');

echo "\n<!-- JQGRID -->\n";
echo style('themes/ui.jqgrid.css');
echo script('i18n/grid.locale-sp.js');
echo script('jquery.jqGrid.min.js');

echo "\n<!-- DATAGRID -->\n";
echo script('datagrid/datagrid.js');
echo style('../datagrid/datagrid.css');

echo "\n<!-- LAYOUT -->\n";
echo script('jquery.layout.js');
//echo style('layout-pos.css');

echo "\n<!-- RAPYD -->\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">'."\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";
echo '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.js"></script>'."\n";
echo '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar-setup.js"></script>'."\n";

?>
<style>
html, body {margin: 0; padding: 0;/*overflow: hidden;*/}

#pendlist {
    counter-reset: li;
    list-style: none;
    *list-style: decimal;
    font: 12px 'trebuchet MS', 'lucida sans';
    padding: 0;
    margin-bottom: 4em;
    text-shadow: 0 1px 0 rgba(255,255,255,.5);
}

#pendlist ol {
    margin: 0 0 0 2em;
}

#pendlist li {
    position: relative;
    display: block;
    padding: .4em .4em .4em .8em;
    *padding: .4em;
    margin: .5em 0 .5em 2.5em;
    background: #ddd;
    color: #444;
    text-decoration: none;
    transition: all .3s ease-out;
}

#pendlist li a {
	 text-decoration: none;
}
#pendlist li:hover{
    background: #eee;
}

#pendlist li:before{
    content: counter(li);
    counter-increment: li;
    position: absolute;
    left: -2.5em;
    top: 50%;
    margin-top: -1em;
    background: #fa8072;
    height: 2em;
    width: 2em;
    line-height: 2em;
    text-align: center;
    font-weight: bold;
}

#pendlist li:after{
    position: absolute;
    content: '';
    border: .5em solid transparent;
    left: -1em;
    top: 50%;
    margin-top: -.5em;
    transition: all .3s ease-out;
}

#pendlist li:hover:after{
    left: -.5em;
    border-left-color: #fa8072;
}

#faclist {
    counter-reset: li;
    list-style: none;
    *list-style: decimal;
    font: 12px 'trebuchet MS', 'lucida sans';
    padding: 0;
    margin-bottom: 4em;
    text-shadow: 0 1px 0 rgba(255,255,255,.5);
}

#faclist ol {
    margin: 0 0 0 2em;
}

#faclist li {
    position: relative;
    display: block;
    padding: .4em .4em .4em .8em;
    *padding: .4em;
    margin: .5em 0 .5em 2.5em;
    background: #ddd;
    color: #444;
    text-decoration: none;
    transition: all .3s ease-out;
}

#faclist li a {
	 text-decoration: none;
}
#faclist li:hover{
    background: #eee;
}

#faclist li:before{
    content: counter(li);
    counter-increment: li;
    position: absolute;
    left: -2.5em;
    top: 50%;
    margin-top: -1em;
    background: #87CEEB;
    height: 2em;
    width: 2em;
    line-height: 2em;
    text-align: center;
    font-weight: bold;
}

#faclist li:after{
    position: absolute;
    content: '';
    border: .5em solid transparent;
    left: -1em;
    top: 50%;
    margin-top: -.5em;
    transition: all .3s ease-out;
}

#faclist li:hover:after{
    left: -.5em;
    border-left-color: #87CEEB;
}

#faclist {
    counter-reset: li;
    list-style: none;
    *list-style: decimal;
    font: 12px 'trebuchet MS', 'lucida sans';
    padding: 0;
    margin-bottom: 4em;
    text-shadow: 0 1px 0 rgba(255,255,255,.5);
}
[off-canvas*=left]{width:355px;height:100%;top:0;right:0}

.ui-autocomplete {
    max-height: 320px;
    overflow-y: auto;   /* prevent horizontal scrollbar */
    overflow-x: hidden; /* add padding to account for vertical scrollbar */
    z-index:1000 !important;
}

.button {
  font: bold 11px Arial;
  text-decoration: none;
  background-color: #EEEEEE;
  color: #333333;
  padding: 2px 6px 2px 6px;
  border-top: 1px solid #CCCCCC;
  border-right: 1px solid #333333;
  border-bottom: 1px solid #333333;
  border-left: 1px solid #CCCCCC;
}

.tooltip2{position: absolute;color: #FFFFFF;border-radius:5px;font-family: "Lucida Grande", Lucida, Verdana, sans-serif;font-weight: bold;padding: 10px;margin-top: -10px;margin-left: 10px;z-index: 3;display: none;background-color: #B45F04;}

</style>

<script language="javascript" type="text/javascript">
Calendar._DN  = new Array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
Calendar._SMN = new Array("Ene", "Feb", "Mar", "Abr", "Mayo", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic");
Calendar._SDN = new Array("Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa", "Do");
Calendar._MN  = new Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
Calendar._TT  = {};
Calendar._TT["TODAY"] = "Hoy";

function fireEvent(name, data){
	var event = new MessageEvent(name,{'view': window, 'bubbles': false, 'cancelable': false, 'data': data});
	document.dispatchEvent(event);
}
var pkid=0;


$(document).ready(function(){
	var controller = new slidebars();
	controller.init();

	$(document).on('click', function (event){
		if(controller.getActiveSlidebar()){
			event.preventDefault();
			event.stopPropagation();
			controller.close();
			var arr = $("#cod_cli");
			if(arr.length > 0){
				$("#cod_cli").focus();
			}
		}
	});

	$('#btn_rei').on('click', function (event){
		if(pkid>0){
			var ur = '<?php echo site_url('ventas/sfac/dataprintpos/modify/') ?>/'+pkid;
			fcontrol(ur);
		}
	});

	$('#btn_nue').on('click', function (event){
		pkid = 0;
		$('#btn_rei').hide();
		$('#btn_dev').show();
		$('#btn_pre').show();
		$('#btn_ped').show();
		$('#btn_dup').show();
		$('#btn_gua').show();
		$('#btn_can').show();
		event.stopPropagation();
		$.post("<?php echo site_url('ventas/sfac/dataedit/N/create'); ?>",function(data){
			$('#_fedita').html(data);
			$("#cod_cli").focus();

			$('#spre').autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "<?php echo site_url('ventas/pos/ajaxspre'); ?>",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								$.each(data,
									function(i, val){
										sugiere.push(val);
									}
								);
								add(sugiere);
							},
					});
				},
				minLength: 2,
				select: function(event, ui){
					$('#spre').attr('readonly', 'readonly');
					$('#spre').val(ui.item.value);

					$.post("<?php echo site_url('ventas/sfac/creafromspre/N'); ?>/"+ui.item.numero+"/create",function(data){
						$('#_fedita').html(data);
						$('#cod_cli').focus();

						$('#btn_rei').hide();
						$('#btn_dev').show();
						$('#btn_pre').show();
						$('#btn_ped').show();
						$('#btn_dup').show();
						$('#btn_gua').show();
						$('#btn_can').show();
					});

					setTimeout(function() {  $('#spre').removeAttr('readonly'); }, 1500);
					tleyen();
				}
			});
			$('#pfac').autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "<?php echo site_url('ventas/pos/ajaxpfac'); ?>",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								$.each(data,
									function(i, val){
										sugiere.push(val);
									}
								);
								add(sugiere);
							},
					});
				},
				minLength: 2,
				select: function(event, ui){
					$('#pfac').attr('readonly', 'readonly');
					$('#pfac').val(ui.item.value);

					$.post("<?php echo site_url('ventas/sfac/creafrompfac/N'); ?>/"+ui.item.numero+"/create",function(data){
						$('#_fedita').html(data);
						$('#cod_cli').focus();

						$('#btn_rei').hide();
						$('#btn_dev').show();
						$('#btn_pre').show();
						$('#btn_ped').show();
						$('#btn_dup').show();
						$('#btn_gua').show();
						$('#btn_can').show();
					});

					setTimeout(function() {  $('#spre').removeAttr('readonly'); }, 1500);
					tleyen();
				}
			});
		});
	});

	$('#btn_can').on('click', function (event){
		event.stopPropagation();
		$('#btn_nue').click();
	});

	$('#btn_dev').on('click', function (event){
		event.stopPropagation();
		if($('#fac_tip').css('display')=='none'){
			$('#fac_tip').fadeIn('fast');
		}else{
			$('#fac_tip').fadeOut('fast');
		}
		var ldesp = 30;
		var tdesp = 40;
		$('#fac_tip').css({left: ldesp, top: tdesp});
		$('#factura').focus();
	});

	$('#btn_pre').on('click', function (event){
		event.stopPropagation();
		if($('#pre_tip').css('display')=='none'){
			$('#pre_tip').fadeIn('fast');
		}else{
			$('#pre_tip').fadeOut('fast');
		}
		var ldesp = 30;
		var tdesp = 40;
		$('#pre_tip').css({left: ldesp, top: tdesp});
		$('#spre').focus();
	});

	$('#btn_ped').on('click', function (event){
		event.stopPropagation();
		if($('#ped_tip').css('display')=='none'){
			$('#ped_tip').fadeIn('fast');
		}else{
			$('#ped_tip').fadeOut('fast');
		}
		var ldesp = 30;
		var tdesp = 40;
		$('#ped_tip').css({left: ldesp, top: tdesp});
		$('#pfac').focus();
	});

	$('#btn_dup').on('click', function (event){
		event.stopPropagation();
		if($('#dup_tip').css('display')=='none'){
			$('#dup_tip').fadeIn('fast');
		}else{
			$('#dup_tip').fadeOut('fast');
		}

		var ldesp = 30;
		var tdesp = 40;

		$('#dup_tip').css({left: ldesp, top: tdesp});
		$('#duplica').focus();
	});

    $('#btn_pan').on('click', function (event){
        event.stopPropagation();
        controller.toggle('slidebar-1');

        var sl = controller.getSlidebar('slidebar-1');

		if(sl.active){
			var lista = $('#pendlist');
			lista.empty();
			$.ajax({
				type: 'POST',
				dataType: 'json',
				async: false,
				url: '<?php echo site_url('ajax/facturapend') ?>',
				data: [],
				success: function(r,s,x){
					if(r.length>0){
						$("#ipend").show();
						$("#ipend").val("");
						$("#ipend").focus();
						//ibuscapend();
						$.each(r,function(id, val){
							var stilo = "";
							if(val.usuario=='<?php echo $this->secu->usuario(); ?>'){
								stilo="style='font-weight: bold;'";
							}
							lista.append('<li><b>'+val.tipo+'.</b> <a href="#" '+stilo+' onclick="edit('+val.id+')" title="'+val.tipo+'. Monto: '+nformat(val.totalg,2)+'">'+val.nombre+'</a></li>');
						});
					}else{
						$("#ipend").hide();
						lista.append('<li>No hay documentos pendientes</li>');
					}
				}
			});
			var lista1 = $('#faclist');
			lista1.empty();

			//var lista2 = $('#clilist');
			//lista2.empty();
			$.ajax({
				type: 'POST',
				dataType: 'json',
				async: false,
				url: '<?php echo site_url('ventas/pos/ajaxfacclis') ?>',
				data: [],
				success: function(r,s,x){
					if(r.sfac.length>0){
						$.each(r.sfac,function(id, val){
							var stilo = "";
							var contr = ""
							if(val.control==''){
								contr = '--';
								stilo="style='font-weight: bold;'";
							}else{
								contr = val.control;
							}
							lista1.append('<li><a href="#" '+stilo+' onclick="show('+val.id+')" title="'+val.tipo+'. '+val.numero+' Monto: '+nformat(val.totalg,2)+', Control: '+contr+'">'+val.nombre+'</a></li>');
						});
					}else{
						lista1.append('<li>No hay documentos recientes</li>');
					}
				}
			});
		}
	});

	$('#btn_gua').on('click', function (event){
		event.stopPropagation();
		$('#btn_gua').hide();
		$('#btn_can').hide();
		var fp   = $("input[name='referen']:radio:checked").val();
		var td   = $("input[name='tipo_doc']:radio:checked").val();
		var murl = $('#df1').attr('action');
		murl     = murl.replace('dataedit', 'dataeditnsal');
		limpiavacio();
		$.ajax({
			type: 'POST',
			dataType: 'html',
			async: false,
			url: murl,
			data: $('#df1').serialize(),
			success: function(r,s,x){
				$('#btn_gua').show();
				$('#btn_can').show();
				try{
					var json = JSON.parse(r);
					if(json.status == 'A'){
						if(fp='P'){
							//var ur = '<?php echo site_url('ventas/sfac/dataprintpos/modify/') ?>/'+json.pk.id;
							console.log("<?php echo site_url('formatos/solotxt/FACTURA') ?>/" + json.pk.id);
							idocumento("<?php echo site_url('formatos/solotxt/FACTURA') ?>/" + json.pk.id);
							fcontrol(ur);
						}else{
							$('#btn_can').click();
						}
						return true;
					}else{
						var hmsj;
						var arr = $("[data-valida*='false']");
						arr.css('border','');
						arr.attr('data-valida','');
						arr.prop('title','');
						$.each(json.cerrores, function (field, msj){
							hmsj = $("<div />").html(msj).text();
							$('#'+field).css('border','2px solid #FF3300');
							$('#'+field).prop('title',hmsj);
							$('#'+field).attr('data-valida','false');
						});

						var mmsj = json.mensaje.replace(/\n+/g, "<br />");

						$.prompt.close();
						setTimeout(function(){
							$.prompt("<div id='_errshow' style='max-height: 150px;overflow-y: scroll; overflow-x: hidden;'>"+mmsj+"</div>", {
								title: '<span style=\'color:red;\'>Advertencias</span>',
								buttons: { 'Continuar': true },
								loaded: function(e){
										var h = $('#_errshow').height();
										if(h < 150){
											$('#_errshow').css('overflow-y','hidden');
										}
									},
								submit: function(e,v,m,f){
									$("#cod_cli").focus();
									return true;
								},
								focus: 0,
								defaultButton: 0
							});
						}, 255);

					}
				}catch(e){
					apprise('Problema para continuar');
				}
			}
		});
	});

	$('#scliexp').dialog({
		autoOpen:false, modal:true, width:500, height:370, closeOnEscape: false,
		buttons: {
			"Guardar": function(){
				if($("#sclidialog")[0]!== undefined){
					var murl = $("#sclidialog").attr("action");
					$("div[aria-describedby='scliexp'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					$.ajax({
						type: "POST", dataType: "json", async: false,
						url: murl,
						data: $("#sclidialog").serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby='scliexp'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function(r,s,x){
							$("div[aria-describedby='scliexp'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							if(r.status=="B"){
								$("#sclidialog").find(".alert").html(r.mensaje);
								$("#sclidialogrifci").focus();
							}else{
								$("#scliexp").dialog("close");
								$("#cod_cli").val(r.data.cliente);
								$("#sclitiva").val(r.data.tiva);
								$("#nombre").val(r.data.nombre);
								$("#nombre_val").text(r.data.nombre);
								$("#rifci").val(r.data.rifci);
								$("#rifci_val").text(r.data.rifci);
								$("#sclitipo").val(r.data.tipo);
								$("#direc").val(r.data.direc);
								$("#direc_val").text(r.data.direc);
								$("#descuento").val("0");
								$('input[id^="codigoa_"]').first().focus();
								return true;
							}
						}
					});
				}
			},
			"Cancelar": function(){
				$("#scliexp").html("");
				$(this).dialog("close");
				$("#cod_cli").focus();
			}
		},
		close: function(){
			$("#scliexp").html("");
			$("#cod_cli").focus();
			$("div[aria-describedby='scliexp'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
		},
		open: function(){
			$("div[aria-describedby='scliexp'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
		}
	});

	$('#diacont').dialog({
		autoOpen:false, modal:false, width:450, height:370, closeOnEscape: false,
		buttons: {
			'Guardar': function(){
				if($("#formcontrol").length>0){
					$("div[aria-describedby='diacont'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var murl = $('#formcontrol').attr('action');
					$.ajax({
						type: 'POST', dataType: 'json', async: false,
						url: murl,
						data: $('#formcontrol').serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby='diacont'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function(r,s,x){
							$("div[aria-describedby='diacont'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							if(r.status=="B"){
								$("#nfiscal").focus();
								$("#formcontrol").find(".alert").html(r.mensaje);
							}else{
								if(r.nurl!=''){
									fcontrol(r.nurl.replace("dataprint", "dataprintpos"));
								}else{
									$('#diacont').dialog('close');
									$('#btn_nue').click();
									$('#cod_cli').focus();
									$('#btn_can').click();
									return true;
								}
							}
						}
					});
				}
			},
			'Cancelar': function(){
				$('#diacont').html('');
				$('#btn_can').click();
				$('#diacont').dialog('close');
				$('#cod_cli').focus();
			}
		},
		close: function(){
			$('#diacont').html('');
			$('#btn_can').click();
			$("div[aria-describedby='diacont'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
		},
		open: function(){
			$("div[aria-describedby='diacont'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
		}
	});


	$('#duplica').autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ventas/pos/ajaxsfac'); ?>",
				type: "POST",
				dataType: "json",
				data: {"q":req.term },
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
		select: function(event, ui){
			if($('#dup_tip').css('display')!='none'){
				$('#dup_tip').fadeOut('fast');
			}

			$.post("<?php echo site_url('ventas/sfac/creafromsfac/N'); ?>/"+ui.item.numero+"/create",{ "almacen": $("#almacen").val() },function(data){
				$('#_fedita').html(data);
				$('#cod_cli').focus();

				$('#btn_rei').hide();
				$('#btn_dev').show();
				$('#btn_pre').show();
				$('#btn_ped').show();
				$('#btn_dup').show();
				$('#btn_gua').show();
				$('#btn_can').show();
			});

			setTimeout(function(){  $('#duplica').removeAttr('readonly'); }, 1500);
		}
	});

	<?php
	$fiscal = $this->datasis->traevalor('IMPFISCAL');
	if($fiscal=='S'){
		echo '
		$("#bcierrex").click( function(){
			ejecutarCierreX();
		});';

		echo '
		$("#bcierrez").click( function(){
			ejecutarCierreZ();
		});';

		echo '
		$("#bfanular").click( function(){
			$.prompt("<h2>Esta funci&oacute;n solo anula una transacci&oacute;n pendiente en la impresora fiscal.</h2>Utilice esta funci&oacute;n <b>solo si</b> durante la impresi&oacute;n de un documento fiscal este se interrumpio por causas ajenas como una falla de luz o problemas con el papel. Esta opci&oacute;n no anula o modifica ning&uacute;n documento en el sistema.<br> <b>&iquest;Seguro desea continuar?</b>",{
			buttons: { Si: 1, No: 2 },
			submit: function(e,v,m,f){
				if(v == 1){
					window.location = "'.site_url('formatos/descargartxt/ANULAFIS').'";
				}
			}
			});
		});';

		echo '
		$("#bultimo").click( function(){
			getPrinterStatus();			
		});';

		echo '
		$("#bprogra").click( function(){
			ejecutarProgramacion();			
		});';

		echo '
		$("#breset").click( function(){
			ejecutarReset();			
		});';

		echo '
		$("#bstatus1").click( function(){
			ejecutarStatusS1();			
		});';

		echo '
		$("#bfactura").click( function(){
			idocumento("'.site_url('formatos/solotxt/FACTURA').'/112470");
		});';
		echo '
		$("#bncredito").click( function(){
			idocumento("'.site_url('formatos/solotxt/FACTURA').'/112471");
		});';
	}
	?>

	$('#btn_can').click();

});

function padDigits(number, digits){
    return Array(Math.max(digits - String(number).length + 1, 0)).join(0) + number;
}

<?php if($fiscal=='S'){ ?>
function snfiscal(tipo_doc,numero,nfiscal,maqfiscal){
	if(nfiscal>0){
		$('#nfiscal').val(padDigits(nfiscal, 8));
	}
	$('#maqfiscal').val(maqfiscal);
	$('#maqfiscal').focus();
}
<?php } ?>

function eodoc(){
	var promp = $.prompt("<span style='font-size:1.5em'>Desea guardar el documento?</span>", {
		title: 'Guardar documento',
		buttons: { 'Si': true, 'No': false },
		submit: function(e,v,m,f){
			if(v){
				$('#btn_gua').click();
			}else{
				$('#cod_cli').focus();
			}
			return true;
		},
		focus: 0,
		defaultButton: 0
	});
}

function eocon(){
	var buttons = $("#diacont").dialog("option", "buttons");
	buttons.Guardar();
}

function fcontrol(ur){
	$.ajax({
		type: 'POST',
		dataType: 'html',
		async: false,
		url: ur,
		success: function(rr,ss,xx){
			$('#diacont').html(rr);
			$('a[class="relfact"]').click(function (){
				ur = this.href.replace("dataprint", "dataprintpos");
				fcontrol(ur);
				return false;
			});
			$('#diacont').dialog('open');
			$('#nfiscal').focus();
		}
	});
}

function edit(id){
	pkid = 0;
	$('#btn_gua').show();
	$('#btn_can').show();
	$('#btn_dev').hide();
	$('#btn_pre').hide();
	$('#btn_ped').hide();
	$('#btn_dup').hide();
	$('#btn_rei').hide();
	$.post("<?php echo site_url('ventas/sfac/dataedit/N/modify'); ?>/"+id,function(data){
		$('#_fedita').html(data);
		$("#cod_cli").focus();
	});
}

function show(id){
	pkid = id;
	$('#btn_gua').hide();
	$('#btn_can').hide();
	$('#btn_dev').hide();
	$('#btn_pre').hide();
	$('#btn_ped').hide();
	$('#btn_dup').hide();
	$('#btn_rei').show();
	$.post("<?php echo site_url('ventas/sfac/dataedit/N/show'); ?>/"+id,function(data){
		$('#_fedita').html(data);
	});
}

function ibuscapend(){
	var value = $('#ipend').val().trim();
	value = value.toUpperCase();

	$("#pendlist > li").each(function() {
		var texto = $(this).text().toUpperCase();
		if (texto.search(value) > -1) {
			$(this).show();
		}else{
			$(this).hide();
		}
	});
}
</script>

</head>
<body>

<div canvas="container" style="width:100%" id="_fmenu">
	<div style="width:100%;" id='_fmenu' >
		<table style='width:100%;border-spacing: 0;border-collapse: collapse;background-color:#42647D'>
			<tr>
				<td>
					<button id='btn_pan' type='button' title='Ver panel'>Panel</button>
					<button id='btn_nue' type='button' title='Nuevo Doc.'>Nuevo</button>
					<button id='btn_dev' type='button' title='Devolver una factura'>Devolver</button>
					<button id='btn_pre' type='button' title='Facturar un presupuesto'>Presupuesto</button>
					<button id='btn_ped' type='button' title='Facturar un pedido'>Pedido</button>
					<button id='btn_dup' type='button' title='Duplicar una factura'>Duplicar</button>
					<button id='btn_rei' type='button' title='Reimprimir documento'>Reimprimir</button>

				</td><td>
					<span id="tauri-output"  style='text-align:right;color:white;'>Esperando acción...</span>

					<!-- class="ui-icon ui-icon-plus -->
				</td><td style='text-align:right'>
					<button id='btn_gua' type='button' title='Guardar Documento'>Guardar</button>
					<button id='btn_can' type='button' title='Cancelar Documento'>Cancelar</button>
				</td>
			</tr>
		</table>
	</div>
	<div style="width:100%;" id='_fedita'><p style='text-align:center'><b>Cargando Punto de Venta...</b></p></div>
</div>

<div off-canvas="slidebar-1 left reveal">
	<div id="resultado-tauri" style="margin: 5px 0; padding: 2px; border: 1px solid #ccc; border-radius: 6px; background: #f9f9f9; min-height: 80px;color:black;">
		<strong>Resultado de impresora:</strong><br>
		<!--span id="tauri-output">Esperando acción...</span-->
	</div>

	<!--div style='text-align:center'>
		<input type="text" id="ipend" onkeyup="ibuscapend()" placeholder="Buscar.." style="width:95%">
	</div-->
	<!--p style='font-size:1.5em;font-weight: bold; padding:3px'>Documentos pendiente:</p>
	<ol id='pendlist'></ol>

	<p style='font-size:1.5em;font-weight: bold; padding:3px'>Documentos recientes:</p>
	<ol id='faclist'></ol-->

	<?php
		if($fiscal=='S'){
			$cosa = "<td style='width:25%;vertical-align:top;text-align:center'><a class='button' href='#' ";
			echo "<p style='font-size:1.5em;font-weight: bold; padding:3px'>Operaciones para la impresora fiscal</p>";
			echo "<table style='width:100%;text-align:center;' border='1'>
					<tr>
						${cosa} id='bcierrex' title='Imprimir cierre X'>Cierre X</a></td>
						${cosa} id='bcierrez' title='Imprimir cierre Z'>Cierre Z</a></td>
						${cosa} id='bfanular' title='Anular transacci&oacute;n pendiente en impresora fiscal'>Anular</a></td>
						${cosa} id='bultimo'  title='Estatus'>Estatus</a></td>
						${cosa} id='bprogra'  title='Imprime la programaci&oacute;n'>Progra.</a></td>
					</tr>
					<tr>
						${cosa} id='bfactura'  title='Factura'>Factura</a></td>
						${cosa} id='bncredito' title='Nota de Credito'>N.Credito</a></td>
						${cosa} id='bndebito'  title='Nota de Debito'>N.Debito</a></td>
						${cosa} id='breset'    title='Reimprime &uacute;ltima transacci&oacute;n'>Reset</a></td>
						${cosa} id='bstatus1'  title='Status S1'>Status 1</a></td>
					</tr>
				</table>";
		}
	?>
</div>
<div id='scliexp' title='Ficha de Cliente'></div>
<div id='diacont' title='Control fiscal'></div>
<div id='dup_tip' class='tooltip2'>Factura: <br ><input name="duplica" value="" id="duplica" class="input ui-autocomplete-input" size="12" style="" autocomplete="off" type="text"></div>
<script>
// tauri-bridge.js - Para cargar desde la app en la nube
console.log("=== Tauri Bridge desde la Nube ===");

$(document).ready(function() {

//http://localhost/proteoorg/formatos/solotxt/FACTURA/458

	// Esperar a que Tauri esté disponible
	function initTauriBridge() {
		if (!window.__TAURI__ || !window.__TAURI__.core) {
			console.log("Esperando a Tauri...");
			setTimeout(initTauriBridge, 800);
			return;
		}
		const { invoke } = window.__TAURI__.core;
		console.log(" Tauri detectado desde la app en la nube");
		// Exponer funciones globales
		if (typeof window.tauriPrinter === "undefined") {
			window.tauriPrinter = {};
		}
		window.tauriPrinter = {
			// Estatus 
			estatus: async () => {
				const output = document.getElementById('tauri-output');
				if (output) output.textContent = "Consultando estatus de la impresora...";
				try {
					const status = await invoke('estatus'); 
					console.log("Estatus recibido:", status);
					if (output) {
						output.innerHTML = `
						${status.modo} |
						${status.error} |
						<strong>Puede imprimir:</strong> ${status.puede_transmitir ? 'Si' : 'No'}
						`;
					}
					return status;
				} catch (err) {
					//console.error("Error en estatus:", err);
					if (output) output.textContent = "Error: " + err;
					//throw err;
					return '[]';
				}
			},
			puedeI: async () => {
				console.log("Puede Imprimir...");
				try {
					const status = await invoke('estatus'); 
					return status.puede_transmitir;
				} catch (err) {
					//console.error("Error en estatus:", err);
					//throw err;
					return false;
				}
			},
			
			cierreX: async () => {
				console.log("Ejecutando Cierre X...");
				return await invoke('cierrex');
			},
			
			cierreZ: async () => {
				console.log("Ejecutando Cierre Z...");
				return await invoke('cierrez');
			},
			
			programacion: async () => {
				console.log("Programacion...");
				return await invoke('programacion');
			},

			reset: async () => {
				console.log("Reset...");
				return await invoke('reset');
			},

			status1: async () => {
				console.log("Status 1...");
				return await invoke('statusS1');
			},

			enviarConTrama: async (texto, mostrarEnDiv = true) => {
				const outputDiv = document.getElementById('resultado-tauri');
				if (mostrarEnDiv && outputDiv) {
					outputDiv.innerHTML = `<strong>Enviando:</strong> "${texto}"...`;
				}
				try {
					//const res = await invoke('enviar_comando_con_trama', { texto });
					const res = await invoke('enviar_data', { texto });
					console.log(`Comando "${texto}" ejecutado:`, res);
					if (mostrarEnDiv && outputDiv) {
						outputDiv.innerHTML = `
							<strong>Comando:</strong> "${texto}"<br>
							<strong>Resultado:</strong> ${res}
						`;
					}
					return res;
				} catch (err) {
					//console.error(`Error al enviar "${texto}":`, err);    
					if (mostrarEnDiv && outputDiv) {
						outputDiv.innerHTML = `
							<strong style="color:red;">Error al enviar "${texto}":</strong><br>
							${err}
						`;
					}
					throw err;
				}
			},

			imprimirDocumento: async (url) => {
				console.log("Imprimiendo documento desde URL:", url);
				try {
					// Verificar si la impresora está lista antes de imprimir
					const puedeImprimir = await invoke('puede_imprimir');
					if (!puedeImprimir) {
						throw new Error("La impresora no está lista para imprimir. Verifique el estatus.");
					}
					console.log("Impresora lista. Procediendo a imprimir...");
					const resultado = await invoke('imprimir_documento', { 
						url: url 
					});
					console.log("Resultado impresión:", resultado);
					return resultado;
				} catch (err) {
					console.error("Error al imprimir documento:", err);
					throw err;
				}
			}
		};

		console.log("tauriPrinter listo para usar desde la app en la nube");
	}
	// Iniciar
	initTauriBridge();

    // === FUNCIONES PARA LLAMAR DESDE LA APP ===
    window.getPrinterStatus = function(callback) {
		tauriPrinter.estatus();
    };

    window.ejecutarCierreX = function() {
		tauriPrinter.cierreX();
    };

    window.ejecutarCierreZ = function() {
        if (confirm("¡ATENCIÓN!\n\n¿Realizar Cierre Z?\nEsta acción es irreversible.")) {
			tauriPrinter.cierreZ();
        }
    };

    window.ejecutarProgramacion = function() {
        if (confirm("Imprimir la programacion?")) {
			tauriPrinter.programacion();
        }
    };

    window.ejecutarReset = function() {
        if (confirm("Resetear?")) {
			tauriPrinter.reset();
        }
    };

    window.ejecutarStatusS1 = async function() {
		try {
			const status = await tauriPrinter.status1();

			//console.log("Estatus S1 recibido:", status);
			console.log("Estatus S1 recibido (tipo):", typeof status);

			console.log(status);
			const htmlTabla = `
			<table style="width:100%; border-collapse: collapse; margin-top:1px;">
				<tr style="background:#2c3e50; color:white;">
					<th style="padding:8px; text-align:left;">Descripcion</th>
					<th style="padding:8px; text-align:left;">Valor</th></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Status</td>                                <td style="border-bottom:1px solid #ddd;">${status.status}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Sub Total de Ventas (Bs.)</td>             <td style="border-bottom:1px solid #ddd;">${status.subtotal_ventas}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Numero de la ultima Factura</td>           <td style="border-bottom:1px solid #ddd;">${status.ultima_factura}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Cant. de Facturas Emitidas en el dia</td>  <td style="border-bottom:1px solid #ddd;">${status.cant_facturas_dia}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Numero del ultimo Documento No Fiscal</td> <td style="border-bottom:1px solid #ddd;">${status.ultimo_doc_no_fiscal}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Cantidad de Documentos No Fiscales</td>    <td style="border-bottom:1px solid #ddd;">${status.cant_docs_no_fiscales}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Ultima nota de credito</td>                <td style="border-bottom:1px solid #ddd;">${status.ultima_notas_credito}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Cantidad de notas de credito</td>          <td style="border-bottom:1px solid #ddd;">${status.cant_notas_credito}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Ultima nota de debito</td>                 <td style="border-bottom:1px solid #ddd;">${status.ult_notas_debito}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Cantidad de notas de debito</td>           <td style="border-bottom:1px solid #ddd;">${status.cant_notas_debito}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Contador de cierres Z</td>                 <td style="border-bottom:1px solid #ddd;">${status.contador_cierres_z}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Contador de reportes de MF</td>            <td style="border-bottom:1px solid #ddd;">${status.contador_reportes_mf}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">R.I.F.</td>                                <td style="border-bottom:1px solid #ddd;">${status.rif}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Serial de la maquina fiscal</td>           <td style="border-bottom:1px solid #ddd;">${status.numero_registro}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Fecha de la maquina fiscal</td>            <td style="border-bottom:1px solid #ddd;">${status.fecha}</td></tr>
				<tr><td style="border-bottom:1px solid #ddd;">Hora de la maquina fiscal</td>             <td style="border-bottom:1px solid #ddd;">${status.hora}</td></tr>      
 			</table>
			`;
			//Mostrar en tu interfaz
			$('#resultado-tauri').html(htmlTabla);
			//return resultadoReal;
		} catch (err) {
			console.error("Error al obtener estatus S1:", err);
			$('#resultado-tauri').html("Error: " + err);
		}	
    };

	// Función genérica para enviar cualquier comando con trama completa
	window.tauriPrinter.enviarConTrama = async (texto) => {
		console.log(`Enviando con trama: "${texto}"`);
		try {
			//const res = await invoke('enviar_comando_con_trama', { texto });
			const res = await invoke('enviar_data', { texto });
			console.log("Resultado:", res);
			return res;
		} catch (err) {
			console.error("Error enviando con trama:", err);
			throw err;
		}
	};

	// Funcion para imprimir conjunto de comandos
	window.idocumento = async (texto) => {
		tauriPrinter.imprimirDocumento(texto)
			.then(res  => console.log("Impresion finalizada:", res))
			.catch(err => console.error("Fallo la impresion:", err));
	};

	// === ESCUCHAR RESPUESTAS DE TAURI ===
	window.addEventListener('message', function(event) {
		const data = event.data;
		if (!data || !data.type) return;
		switch (data.type) {
			case "PRINTER_STATUS_RESPONSE":
				if (data.success) {
					console.log("Estatus de impresora recibido:", data.status);
					// Ejemplo: actualizar interfaz
					if (data.status.puede_transmitir) {
						$("#estado-impresora").html(" Impresora lista");
						$("#btn-imprimir").prop("disabled", false);
					} else {
						$("#estado-impresora").html(" " + data.status.error);
					}
				} else {
					console.error("Error al obtener estatus:", data.error);
				}
				break;
			case "CIERRE_X_RESPONSE":
			case "CIERRE_Z_RESPONSE":
				if (data.success) {
					alert(data.result);
				} else {
					alert("Error: " + data.error);
				}
				break;
		}
    });
	tauriPrinter.estatus();
	ejecutarStatusS1();

	respu = tauriPrinter.puedeI();
	if(!respu){
		alert('No Puede Imprimir ' + respu);
	}
});

</script>

</body>
</html>
