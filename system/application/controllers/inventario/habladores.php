<?php
/**
 * ProteoERP
 *
 * @autor Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(APPPATH.'/controllers/inventario/consultas.php');

class habladores extends Controller {
	var $formato = 'ETIQUETA1';
	var $url     = 'inventario/habladores/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'31C','titulo'=>'Etiquetas','mensaje'=>'Etiquetas y Hablasores','panel'=>'REPORTES','ejecutar'=>'inventario/habladores','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>620,'alto'=>600));
		$this->datasis->modintramenu(620, 600, substr($this->url,0,-1));

		$mSQL = "SELECT id, CONCAT_WS(' ',proveed, nombre, fecha, numero) descrip FROM scst ORDER BY fecha DESC,control DESC LIMIT 100";
		$scst = $this->datasis->llenaopciones($mSQL, true, 'mcompra','width:100%;');
		$mSQL = "SELECT num_entrega AS id,
		                    CONCAT('N° ', num_entrega, ' - Conf: ', COUNT(codigo_articulo), ' Arts. (', DATE_FORMAT(fecha_impresion, '%d/%m/%Y'), ')') AS descrip
		             FROM temp_entregado
		             GROUP BY num_entrega
		             ORDER BY num_entrega DESC LIMIT 100";
		$ncontrol = $this->datasis->llenaopciones($mSQL, true, 'ngalpon15', 'width:100%;');

		$mSQL = "SELECT TRIM(a.clase) id, TRIM(b.descrip) descrip
		FROM sinv  AS a
		JOIN sinvclase AS b ON a.clase=b.codigo
		WHERE existen<>0 AND activo='S' AND MID(tipo,1,1)<>'S'
		GROUP BY clase
		 ORDER BY clase";
		$clase= $this->datasis->llenaopciones($mSQL, true, 'clase','width:100%;');

		//Departamento
		$mSQL = "SELECT TRIM(depto) AS depto, descrip FROM dpto WHERE tipo='I' ORDER BY depto";
		$depto= $this->datasis->llenaopciones($mSQL, true, 'depto','width:100%;');

		//Linea
		$mSQL = "SELECT  TRIM(linea) AS linea,CONCAT(linea,'-',descrip) AS descip FROM line WHERE descrip <> '' ORDER BY linea";
		//$linea= $this->datasis->llenaopciones($mSQL, true, 'linea','width:100%;');

		$linea = '<select name="linea" id="linea" style="width:100%;"><option value="">Seleccione un Departamento</option></select>';
		$mSQL = "SELECT TRIM(marca) id, TRIM(marca) descrip FROM sinv WHERE existen<>0 AND activo='S' AND MID(tipo,1,1)<>'S' AND marca<>'' AND marca IS NOT NULL GROUP BY marca ORDER BY marca";
		$marca= $this->datasis->llenaopciones($mSQL, true, 'marca','width:100%;');
		$mSQL = "SELECT	TRIM(color) id,	TRIM(color) descrip FROM sinv WHERE	existen <> 0 AND activo = 'S' AND MID(tipo, 1, 1)<> 'S'	AND color <> '' AND color IS NOT NULL GROUP BY	color ORDER BY color";
		$color= $this->datasis->llenaopciones($mSQL, true, 'color','width:100%;');

		$mSQL = "SELECT TRIM(b.proveed) id, TRIM(b.nombre) descrip FROM sinv AS a JOIN sprv AS b ON a.prov1=b.proveed WHERE a.existen<>0 AND a.activo='S' AND MID(a.tipo,1,1)<>'S' GROUP BY a.prov1 ORDER BY b.nombre";
		$sprv = $this->datasis->llenaopciones($mSQL, true, 'sprv','width:100%;');

		$ubica = '';
		$cc = intval($this->datasis->dameval("SELECT COUNT(*) AS v FROM sinv WHERE existen<>0 AND activo='S' AND MID(tipo,1,1)<>'S' AND ubica<>'' AND ubica IS NOT NULL"));
		if($cc>0){
			$mSQL = "SELECT TRIM(ubica) id, TRIM(ubica) descrip FROM sinv WHERE existen<>0 AND activo='S' AND MID(tipo,1,1)<>'S' AND ubica<>'' AND ubica IS NOT NULL GROUP BY ubica ORDER BY ubica";
			$ubica = $this->datasis->llenaopciones($mSQL, true, 'ubica','width:100%;');
		}
		$alma = '';
		$cc1 = intval($this->datasis->dameval("SELECT COUNT(*) FROM caub WHERE invfis='N' AND gasto='N'"));
		if($cc>0){
			$mSQL = "SELECT trim(ubica) id,TRIM(ubides) descrip FROM caub WHERE invfis='N' AND gasto='N'";
			$alma = $this->datasis->llenaopciones($mSQL, true, 'alma','width:100%;');
		}

		$arr_for = array('txt'=>array(), 'pdf'=>array(), 'tpdf'=>array());
		$fforma  = array();
		$mSQL = "SELECT nombre, LENGTH(proteo) AS pdf, LENGTH(txt) AS txt, LENGTH(tcpdf) AS tpdf FROM formatos WHERE nombre LIKE 'ETIQUET%' ORDER BY nombre";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				if(intval($row->txt)>0){
					$arr_for['txt'][] = trim($row->nombre);
				}
				if(intval($row->pdf)>0){
					$arr_for['pdf'][] = trim($row->nombre);
				}
				if(intval($row->tpdf)>0){
					$arr_for['tpdf'][] = trim($row->nombre);
				}
			}
		}
		foreach($arr_for as $ind=>$v){
			if(count($v)>0){
				$fforma[$ind]= strtoupper($ind);
			}
		}
		$foma = form_dropdown('forma', $fforma, '',"id='forma' style='width:75px'");
		$etiq = form_dropdown('metiqueta', array(), '',"id='metiqueta' style='width:135px'");

		$tabla  = form_open('', array('id' => 'aforma'));
		$tabla .= '<table style="font-size:1.8em;width:100%;"><tr>
			<td>Salida: '.$foma.'</td>
			<td style="text-align:center">Formato: '.$etiq.'</td>
			<td style="text-align:center">Cantidad: <input type="text" name="cant" style="text-align:right" value="1" id="cant" size="3" maxlength="2" title="Cantidad de etiquetas por art&iacute;culo"></td>
			<td style="text-align:right"><button type="button" onclick="generar();">Generar</button></td>
				<td style="text-align:right"><button type="button" onclick="buscarfiltros();">Buscar </button></td></tr></table>
		<fieldset><legend>Art&iacute;culos por <b>Factura o Nota de Entrega</b></legend><input name="numero" id="numero" style="width:97%;" type="text"></fieldset>
		<fieldset><legend>Art&iacute;culos por <b>Nota Entrega Galpon 15</b></legend><input name="ncontrol" id="ncontrol" style="width:97%;" type="text"></fieldset>
		<fieldset><legend>Art&iacute;culos con <b>Cambio de Precio</b></legend>
<input name="ccosto" id="ccosto" style="width:97%;"
    type="text" placeholder="Escriba n&uacute;mero o proveedor...">
</fieldset>
	<!--<fieldset><legend>Art&iacute;culos por <b>Compra</b></legend>'.$scst.'</fieldset>-->
		<fieldset><legend>Art&iacute;culos por <b>Marca</b></legend>'.$marca.'</fieldset>
		<fieldset><legend>Art&iacute;culos por <b>Proveedor</b></legend>'.$sprv.'</fieldset>
		'.((!empty($ubica))?'<fieldset><legend>Art&iacute;culos por <b>Ubicaci&oacute;n</b></legend>'.$ubica.'</fieldset>':'').'
		'.((!empty($alma))?'<fieldset disabled"><legend>Art&iacute;culos por <b>Almacen</b></legend>'.$alma.'</fieldset>':'').'
		<fieldset><legend>Art&iacute;culos por <b>Clase</b></legend>'.$clase.'</fieldset>
		<fieldset><legend>Art&iacute;culos por <b>Color</b></legend>'.$color.'</fieldset>
			<fieldset><legend>Art&iacute;culos por <b>Departamento</b></legend>'.$depto.'</fieldset>
				<fieldset><legend>Art&iacute;culos por <b>Linea</b></legend>'.$linea.'</fieldset>
		<fieldset><legend>Artículos por <b>Grupo</b></legend>
    <input name="grupo" id="grupo" style="width:97%;display:none;" type="text">
    <div id="grupo_container" style="max-height:150px; overflow-y:auto; border:1px solid #ccc; padding:5px;">
        Seleccione una línea primero
    </div>
</fieldset>
		<fieldset><legend>Art&iacute;culos por <b>C&oacute;digo</b></legend><input name="codigo" id="codigo" style="width:97%;" type="text"></fieldset>
		<fieldset><legend>Art&iacute;culos por <b>Descripci&oacute;n</b></legend><input name="descrip" id="descrip" style="width:97%;" type="text"></fieldset>

		<table style="display:none;width:100%;font-size:1.5em;" id="implist">
			<tr>
				<th colspan="6" style="font-size:0.8em">Lista de art&iacute;culos a imprimir etiquetas</th>
			</tr>
			<tr id="_ipl">
				<th style="background-color:#E4E4E4">C&oacute;digo</th>
				<th style="background-color:#E4E4E4">Descripci&oacute;n</th>
				<th style="background-color:#E4E4E4">Ult.Compra</th>
				<th style="background-color:#E4E4E4">Existencia</th>
				<th style="background-color:#E4E4E4">Base 1</th>
				<th style="background-color:#E4E4E4">Precio 1</th>
				<th style="background-color:#E4E4E4;text-align:center"><a style=\'text-decoration:none;font-weight: bold;\' href=\'#\' title=\'Eliminar toda la lista\' onclick=\'truncate();return false;\'><span style=\'color:darkred;font-wigth:bold;text-decoration:none;font-family:verdana;font-size:0.8em\'>X</span></a></th>
			</tr>
		</table>';
		$tabla .= form_close();

		$script = '<script type="text/javascript">
		var items   = 0;
		var dformas ='.json_encode($arr_for).';
			var gruposSeleccionados = [];

	function limpiarGrupos(){
		console.log("entra en limpiar");
		gruposSeleccionados = [];
		$(".grupo-item").removeClass("selected");
		$("#grupo").val("");
		}
		$(function(){
			if(items==0) $("#implist").hide();
			$("#cant").numeric();

			$("#forma").on("change", function(){
				var ind = $(\'select[name="forma"]\').val();
				$("#metiqueta  option").remove();
				$.each(dformas[ind], function(i, val){
					$("#metiqueta").append($("<option></option>").val(val).html(val));
				});
			});
$("#ccosto").autocomplete({
    source: function(req, add) {
        $.ajax({
            url:      "'.site_url('ajax/buscascstcambio').'",
            type:     "POST",
            dataType: "json",
            data:     {"q": req.term},
            success:  function(data) {
                var sugiere = [];
                $.each(data, function(i, val) { sugiere.push(val); });
                add(sugiere);
            }
        });
    },
    open: function() {
        $(".ui-autocomplete").css("width", "500px");
    },
    minLength: 2,
    select: function(event, ui) {
        $.ajax({
            url:      "'.site_url($this->url.'cambiocosto').'",
            type:     "POST",
            dataType: "json",
            data:     { tipo_doc: ui.item.tipo_doc, numero_compra: ui.item.numero },
            success:  function(data) {
                if (data.length === 0) {
                    alert("No hay productos con cambio de costo sin imprimir para esa compra.");
                    return;
                }
                $.each(data, function(id, val) {
                    agrega(val.codigo, val.descrip, val.base1, val.precio1,
                           val.id, val.existen, val.pfecha1);
                });
            },
            error: function() {
                alert("Error al consultar cambios de costo.");
            }
        });
        setTimeout(function() { $("#ccosto").val(""); }, 1500);
    }
});
			$("#descrip").on("keypress",function(e){
				if(e.which == 13) {
					$.ajax({
						url: "'.site_url($this->url.'descrip').'/",
						dataType: \'json\',
						type: \'POST\',
						data: {"descrip": this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });*/
							/*setTimeout(function(){ $("#descrip").val(""); }, 1500);*/
						}
					});
				}
			});

			$("#mcompra").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'compra').'/"+this.value,
						dataType: \'json\',
						type: \'POST\',
						data: {"scst": this.value},
						success: function(data){
							$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });
							setTimeout(function(){ $("#mcompra").val(""); }, 1500);
						}
					});
				}
			});

			$("#ubica").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'ubica').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"ubica":this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });*/
							/*setTimeout(function(){ $("#ubica").val(""); }, 1500);*/
						}
					});
				}
			});


			$("#alma").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'alma').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"ubica":this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });*/
							/*setTimeout(function(){ $("#ubica").val(""); }, 1500);*/
						}
					});
				}
			});

			$("#depto").on("change", function(){

			  // Limpiar grupos directamente
				gruposSeleccionados = [];
				$(".grupo-item").removeClass("selected");
				$("#grupo").val("");
				$("#grupo_container").html("Seleccione una línea primero");

				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'sinvlineas').'",
						dataType: \'html\',
						type: \'POST\',
						data: {"dpto": this.value},
						success: function(data){

							$("#linea").replaceWith(data);
						}
					});
				}
					 limpiarGrupos();
			});

			$("#sprv").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'sprv').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"sprv":this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });*/
							/*setTimeout(function(){ $("#sprv").val(""); }, 1500);*/
						}
					});
				}
			});

			$("#marca").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'marca').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"marca":this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });*/
							/*setTimeout(function(){ $("#marca").val(""); }, 1500);*/
						}
					});
				}
			});

			$("#clase").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'clase').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"clase":this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1,val.ncompra); });*/
							/*setTimeout(function(){ $("#clase").val(""); }, 1500);*/
						}
					});
				}
			});

			$("#color").on("change", function(){
				if(this.value!=""){
					$.ajax({
						url: "'.site_url($this->url.'color').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"clase":this.value},
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1,val.ncompra); });*/
							/*setTimeout(function(){ $("#clase").val(""); }, 1500);*/
						}
					});
				}
			});

			$("#grupo").autocomplete({
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscagrupo').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								$.each(data, function(i, val){ sugiere.push( val );	});
								add(sugiere);
							},
					})
				},
				open: function(){
					$(".ui-autocomplete").css("width", "400px");
				},
				minLength: 2,
				select: function(event,ui){
					$.ajax({
						url: "'.site_url($this->url.'grupo').'/",
						dataType: \'json\',
						type: \'POST\',
						data: {"grupo": ui.item.grupo },
						success: function(data){
							/*$.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });*/
						}
					});
					/*setTimeout(function(){ $("#grupo").removeAttr("readonly"); $("#grupo").val(""); }, 1500);*/
				}
			});

		$("#numero").autocomplete({
			source: function(req, add){
				$.ajax({
				url:  "'.site_url('ajax/buscafactura').'",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
					var sugiere = [];
					$.each(data, function(i, val){ sugiere.push( val );	});
					add(sugiere);
					},
				})
		},
		open: function(){
		    $(".ui-autocomplete").css("width", "400px");
		},
		minLength: 2,
		select: function(event,ui){
		    $.ajax({
			url: "'.site_url($this->url.'factura').'/",
			dataType: \'json\',
			type: \'POST\',
			data: {"numero": ui.item.numero,"fecha": ui.item.fecha},
			success: function(data){
			    $.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });
			}
		    });
		    setTimeout(function(){ $("#numero").removeAttr("readonly"); $("#numero").val(""); }, 1500);
		}
	    });
		$("#ncontrol").autocomplete({
			source: function(req, add){
				$.ajax({
				url:  "'.site_url('ajax/buscanentrega').'",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
					var sugiere = [];
					$.each(data, function(i, val){ sugiere.push( val );	});
					add(sugiere);
					},
				})
		},
		open: function(){
		    $(".ui-autocomplete").css("width", "400px");
		},
		minLength: 2,
		select: function(event,ui){
		    $.ajax({
			url: "'.site_url($this->url.'nentrega').'/",
			dataType: \'json\',
			type: \'POST\',
			data: {"ncontrol": ui.item.numero},
			success: function(data){
			console.log(ncontrol);
			    $.each(data, function(id, val){ agrega(val.codigo,val.descrip,val.base1,val.precio1,val.id,val.existen,val.pfecha1); });
			}
		    });
		   /* setTimeout(function(){ $("#ncontrol").removeAttr("readonly"); $("#ncontrol").val(""); }, 1500);*/
		}
	    });


			$("#codigo").autocomplete({
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasinvart/N/S').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								$.each(data, function(i, val){ sugiere.push( val );	});
								add(sugiere);
							},
					})
				},
				open: function(){
					$(".ui-autocomplete").css("width", "400px");
				},
				minLength: 2,
				select: function(event,ui){
					agrega(ui.item.codigo,ui.item.descrip,ui.item.base1,ui.item.precio1,ui.item.id,ui.item.existen,ui.item.pfecha1);
					/*sprvsetTimeout(function(){ $("#codigo").removeAttr("readonly"); $("#codigo").val(""); }, 1500);*/

				}
			});

			$("#forma").change();
		});
		function get_grupo(){
	 limpiarGrupos();
    var dpto = $("#depto").val();
    var linea = $("#linea").val();

    if(dpto != "" && linea != ""){
        $.ajax({
            url: "'.site_url($this->url.'sinvgrupos_list').'",
            dataType: \'json\',
            type: \'POST\',
            data: {"dpto": dpto, "linea": linea},
            success: function(data){
                var html = \'<div class="grupo-list">\';
                if(data.length > 0){
                    html += \'<div style="padding:5px; font-size:0.9em; color:#666; border-bottom:2px solid #ccc;">Haga click para seleccionar (puede seleccionar varios)</div>\';
                    $.each(data, function(i, val){
                        html += \'<div class="grupo-item" data-grupo="\'+val.grupo+\'" onclick="toggleGrupo(\\\'\'+val.grupo+\'\\\', \\\'\'+val.descrip+\'\\\');">\'+val.descrip+\'</div>\';
                    });
                } else {
                    html += \'<div style="padding:10px; color:#666;">No hay grupos disponibles</div>\';
                }
                html += \'</div>\';
                $("#grupo_container").html(html);
            }
        });
    } else {
        $("#grupo_container").html("Seleccione una línea primero");
        $("#grupo").val("");
    }
}



function toggleGrupo(grupo, descrip){
    var index = gruposSeleccionados.indexOf(grupo);

    if(index > -1){
        // Si ya está seleccionado, lo quitamos
        gruposSeleccionados.splice(index, 1);
        $("[data-grupo=\'"+grupo+"\']").removeClass("selected");
    } else {
        // Si no está seleccionado, lo agregamos
        gruposSeleccionados.push(grupo);
        $("[data-grupo=\'"+grupo+"\']").addClass("selected");
    }

    // Actualizar el input oculto con los grupos seleccionados separados por coma
    $("#grupo").val(gruposSeleccionados.join(","));

    console.log("Grupos seleccionados: " + gruposSeleccionados.join(", "));
}


		function buscarfiltros(){
					console.log("entra");

				var filtros = {
					numero: $("#numero").val(),
					mcompra: $("#mcompra").val(),
					marca: $("#marca").val(),
					sprv: $("#sprv").val(),
					ubica: $("#ubica").val(),
					alma: $("#alma").val(),
					clase: $("#clase").val(),
					color: $("#color").val(),
					depto: $("#depto").val(),
					linea: $("#linea").val(),
					grupo: $("#grupo").val(),
					codigo: $("#codigo").val(),
					descrip: $("#descrip").val()
				};
					var hayFiltros = false;
				var soloAlmacen = true;

				for (var key in filtros) {
					if (filtros[key] !== "" && filtros[key] !== "-") {
						hayFiltros = true;
						if (key !== "alma") {
							soloAlmacen = false;
						}
					}
				}


				if (soloAlmacen && filtros.alma !== "-") {
					alert("No se puede realizar la búsqueda solo con el filtro de almacen. Por favor, seleccione otro filtro.");
					return;
				}


				if (!hayFiltros) {
					alert("Por favor, seleccione al menos un filtro para realizar la búsqueda.");
					return;
				}

			$.ajax({
						url: "'.site_url($this->url.'busca_filtros').'",
				type: "POST",
				dataType: "json",
				data: filtros,
				success: function(data){

					$.each(data, function(id, val) {
						console.log("entra"+val.codigo);
						agrega(val.codigo, val.descrip, val.base1, val.precio1, val.id, val.existen, val.pfecha1);

					});
				},
				error: function() {
					alert("Error al realizar la búsqueda.");
				}
			});
		}


		function generar(){
			var url = "";
			var compra   = $("#mcompra").val();
			var etiqueta = $("#metiqueta").val();
			var cantidad = $("#cant").val();
			var formato  = $("#forma").val();
			var codigo   = $("#codigo").val();


			if(cantidad>0 && $(\'input[name^="id_sinv"]\').length>0 && etiqueta.trim()!=""){
				if(formato=="pdf"){
					url = "'.site_url('formatos/descargar').'/'.'"+etiqueta;
				}else if(formato=="tpdf"){
					url = "'.site_url('forma/ver').'/'.'"+etiqueta;
				}else{
					url = "'.site_url('formatos/descargartxt').'/'.'"+etiqueta;
				}

				$("#aforma").attr("action", url);
				$("#aforma").submit();
			}else{
				$.prompt("<span style=\'font-size:1.5em\'>Verifique que tenga al menos un art&iacute;culo en lista, tenga elejido un formato y al menos 1 en la cantidad de etiquetas a generar antes de proceder</span>", {
					title: "<b>No se puede procesar la solicitud</b>",
					buttons: { "Aceptar": true },
					focus: 0,
					defaultButton: 0
				});
			}
		}

		function agrega(codigo,descrip,base1,precio1,id,existen,ufecha){
			$("#implist").show();
			var iid=0;
			var apl = true;
			$.each($(\'input[name^="id_sinv"]\'), function() {
				iid=Number($(this).val());
				if(iid==id){
					apl = false;
					return false;
				}
			});

			if(apl){
				items = items + 1;
				var htm = "<tr id=\'items_"+items+"\'><td>"+codigo+"</td>";
				htm = htm + "<td style=\'font-size:0.8em;\'>"+descrip+"</td>";
				htm = htm + "<td style=\'text-align:center;font-size:0.8em;\'>"+ufecha+"</td>";
				htm = htm + "<td style=\'text-align:right\'>"+snformat(existen,2)+"</td>";
				htm = htm + "<td style=\'text-align:right\'>"+nformat(base1,2)+"</td>";
				htm = htm + "<td style=\'text-align:right\'>"+nformat(precio1,2)+"</td>";
				htm = htm + "<td style=\'text-align:center\'><a style=\'text-decoration:none;font-weight: bold;\' href=\'#\' title=\'Eliminar articulo\' onclick=\'del_sitems("+items+");return false;\'><span style=\'color:red;font-wigth:bold;text-decoration:none;font-family:verdana;font-size:1.3em\'>X</span></a>";
				htm = htm + "<input name=\'id_sinv[]\' value=\'"+id+"\' type=\'hidden\'></td>";
				htm = htm + "</tr>";

				$("#_ipl").after(htm);
			}
		}

		function del_sitems(id){
			$(\'#items_\'+id).remove();
			if($(\'input[name^="id_sinv"]\').length==0){
				$("#implist").hide();
			}
			$("#mcompra").val("");
			$("#codigo").val("");
			$("#grupo").val("");
			$("#ubica").val("");
			$("#marca").val("");
		}

		function truncate(){
			items = 0;
			if(items==0) $("#implist").hide();
			$(\'tr[id^="items_"]\').remove();
			$("#mcompra").val("");
			$("#codigo").val("");
			$("#grupo").val("");
			$("#ubica").val("");
			$("#marca").val("");
		}
		</script>';

		$data['head']    = style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');

		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= script('plugins/jquery.maskedinput.min.js');
		$data['head']   .= script('jquery.plugin.js');
		$data['head']   .= script('jquery.timeentry.min.js');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= script('i18n/grid.locale-es.js');
		$data['head']   .= script('jquery.jqGrid.min.js');
		$data['head']   .= '<style type="text/css">
		#implist tr:hover { background-color: #ffff99; }

		.grupo-item {

			cursor: pointer;
			border-bottom: 1px solid #eee;
			transition: background-color 0.2s;
		}
		.grupo-item:hover {
			background-color: #f0f0f0;
		}
		.grupo-item.selected {
			background-color: #007cba;
			color: white;
		}
		.grupo-item:last-child {
			border-bottom: none;
		}
		</style>';

		$data['title']    = '<h1>Men&uacute; de Habladores y Etiquetas</h1>';
		$data['script']   = $script;

		$data['content']  = $tabla;


		$this->load->view('view_ventanas', $data);
	}
	function cambiocosto() {
    $rt       = array();
    $tipo_doc = strtoupper(trim($this->input->post('tipo_doc')));
    $numero   = trim($this->input->post('numero_compra'));

    if (empty($tipo_doc) || empty($numero)) {
        echo json_encode($rt);
        return;
    }

    $dbtipo   = $this->db->escape($tipo_doc);
    $dbnumero = $this->db->escape($numero);

    $mSQL = "
        SELECT
            it.codigo,
            TRIM(s.descrip)                            AS descrip,
            s.precio1,
            s.precio2,
            s.id,
            ROUND(s.precio1 * 100 / (100 + s.iva), 2) AS base1,
            s.existen,
            s.pfecha1,
            ROUND(s.preciod1, 2)                       AS precio_actual,
            ult.precio4d                               AS precio_ultima_venta,
            ROUND(s.preciod1 - ult.precio4d, 4)        AS diferencia
        FROM itscst it
        JOIN scst c  ON c.control  = it.control
                     AND c.tipo_doc = {$dbtipo}
                     AND c.numero   = {$dbnumero}
        JOIN sinv s  ON s.codigo   = it.codigo
                     AND MID(s.tipo, 1, 1) <> 'S'
        LEFT JOIN sitems ult ON ult.codigoa = it.codigo
                             AND ult.fecha  = s.fechav
        WHERE s.preciod1 != ult.precio4d
          AND ult.codigoa IS NOT NULL

        ORDER BY s.descrip";

    $query = $this->db->query($mSQL);
    if ($query->num_rows() > 0) {
        foreach ($query->result_array() as $row) {
            $row['pfecha1'] = dbdate_to_human($row['pfecha1']);
            $row['descrip'] = (preg_match('//u', $row['descrip']))
                ? $row['descrip']
                : utf8_encode($row['descrip']);
            $rt[] = $row;
        }
    }
    echo json_encode($rt);
}
	function compra($id = 0){
		if($id==0) return false;
		$rt = array();
		$control = $this->datasis->dameval('SELECT control FROM scst WHERE id='.$this->db->escape($id));
		if(!empty($control)){
			$mSQL = "SELECT TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2,b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM itscst a JOIN sinv b ON a.codigo=b.codigo
				WHERE MID(b.tipo,1,1)<>'S' AND a.control=${control} ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}
	function sinvlineas(){
		if (!empty($_POST['dpto'])){
			$departamento=$_POST['dpto'];
		}elseif (!empty($_POST['depto'])){
			$departamento=$_POST['depto'];
		}

		$this->rapyd->load('fields');
		$where = '';
		$sql = "SELECT linea, CONCAT_WS('-',linea,descrip) FROM line $where";
		$linea = new dropdownField("linea", "linea");


		if (!empty($departamento)){
			$where = "WHERE depto = ".$this->db->escape($departamento);
			$sql = "SELECT linea,CONCAT_WS('-',linea,descrip) FROM line $where";
			$linea->option("","");
			$linea->options($sql);
		}else{
			$linea->option('','Seleccione Un Departamento');
		}
		$linea->status   = 'modify';
		$linea->onchange = 'get_grupo();';
		$linea->build();
		echo $linea->output;
	}


	 function sinvgrupos_list(){
     $rt = array();
     $where = 'WHERE ';

     if (!empty($_POST["linea"]) AND !empty($_POST["dpto"])) {
         if($_POST["dpto"]!='T') {
             $where .= "depto = ".$this->db->escape($_POST["dpto"]).' AND ';
         }
         $where .= "linea = ".$this->db->escape($_POST["linea"]);


         $this->db->query("SET NAMES 'utf8'");

         $sql = "SELECT grupo, CONCAT_WS('-', grupo, nom_grup) as descrip FROM grup ${where}";

         $query = $this->db->query($sql);
         if($query->num_rows() > 0){
             foreach ($query->result_array() as $row){
                 $rt[] = array('grupo' => trim($row['grupo']), 'descrip' => trim($row['descrip']));
             }
         }
     }
     echo json_encode($rt, JSON_UNESCAPED_UNICODE);
 }
	function sinvgrupos_datalist(){
		$rt = array();
		$where = 'WHERE ';

		if (!empty($_POST["linea"]) AND !empty($_POST["dpto"])) {
			if($_POST["dpto"]!='T') $where .= "depto = ".$this->db->escape($_POST["dpto"]).' AND ';
			$where .= "linea = ".$this->db->escape($_POST["linea"]);
			$sql = "SELECT grupo, CONCAT_WS('-',grupo,nom_grup) as descrip FROM grup ${where}";

			$query = $this->db->query($sql);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$rt[] = array('grupo' => trim($row['grupo']), 'descrip' => trim($row['descrip']));
				}
			}
		}
		echo json_encode($rt);
	}

	function busca_filtros(){

		$rt = array();
		 // Recoger los filtros enviados por POST
		 $numero  = trim($this->input->post('numero'));
		 $mcompra = trim($this->input->post('mcompra'));
		 $marca   = trim($this->input->post('marca'));
		 $sprv    = trim($this->input->post('sprv'));
		 $ubica   = trim($this->input->post('ubica'));
		 $alma   = trim($this->input->post('alma'));
		 $clase   = trim($this->input->post('clase'));
		 $color   = trim($this->input->post('color'));
		 $grupo   = trim($this->input->post('grupo'));
		  $depto   = trim($this->input->post('depto'));
		   $linea   = trim($this->input->post('linea'));
		 $codigo  = trim($this->input->post('codigo'));
		 $descrip = trim($this->input->post('descrip'));
		$where_conditions = array();


		if ($numero !== '' && $numero !== '-') {
			$dbnumero = $this->db->escape_like_str($numero);
			$where_conditions[] = "b.numero LIKE '%$dbnumero%'";
		}
		if ($mcompra !== '' && $mcompra !== '-') {
			$dbmcompra = $this->db->escape($mcompra);
			$where_conditions[] = "b.ncompra = $dbmcompra";
		}
		if ($marca !== '' && $marca !== '-') {
			$dbmarca = $this->db->escape_like_str($marca);
			$where_conditions[] = "b.marca LIKE '%$dbmarca%'";
		}
		if ($sprv !== '' && $sprv !== '-') {
			$dbsprv = $this->db->escape($sprv);
			$where_conditions[] = "b.prov1 = $dbsprv";
		}
		if ($ubica !== '' && $ubica !== '-') {
			$dbubica = $this->db->escape_like_str($ubica);
			$where_conditions[] = "b.ubica LIKE '%$dbubica%'";
		}
		if ($alma !== '' && $alma !== '-') {
        $dbalma = $this->db->escape_like_str($alma);
        $where_conditions[] = "c.alma = '$dbalma'";
        $where_conditions[] = "c.existen > 0";
    	}
		if ($clase !== '' && $clase !== '-') {
			$dbclase = $this->db->escape_like_str($clase);
			$where_conditions[] = "b.clase LIKE '%$dbclase%'";
		}
		if ($color !== '' && $color !== '-') {
			$dbcolor = $this->db->escape_like_str($color);
			$where_conditions[] = "b.color = '$dbcolor'";
		}

		if ($depto !== '' && $depto !== '-') {
			$dbdepto = $this->db->escape_like_str($depto);
			$where_conditions[] = "b.depto = '$dbdepto'";
		}
		if ($linea !== '' && $linea !== '-') {
			$dblinea= $this->db->escape_like_str($linea);
			$where_conditions[] = "b.linea = '$dblinea'";
		}


		if ($grupo !== '' && $grupo !== '-') {
			$grupos = explode(',', $grupo);
			$grupo_conditions = array();
			foreach($grupos as $g){
				$g = trim($g);
				if(!empty($g)){
					$dbgrupo = $this->db->escape($g);
					$grupo_conditions[] = "b.grupo = $dbgrupo";
				}
			}
			if(!empty($grupo_conditions)){
				$where_conditions[] = "(" . implode(" OR ", $grupo_conditions) . ")";
			}
		}
		if ($codigo !== '' && $codigo !== '-') {
			$dbcodigo = $this->db->escape_like_str($codigo);
			$where_conditions[] = "b.codigo LIKE '%$dbcodigo%'";
		}
		if ($descrip !== '' && $descrip !== '-') {
			$dbdescrip = $this->db->escape_like_str($descrip);
			$where_conditions[] = "b.descrip LIKE '%$dbdescrip%'";
		}
			$where = "b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0";
			if (!empty($where_conditions)) {
				$where .= " AND " . implode(" AND ", $where_conditions);
			}




			$mSQL = "SELECT TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
					 b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1,
					 b.existen, b.pfecha1

					 FROM sinv b
					 LEFT JOIN itsinv c ON b.codigo=c.codigo
					 WHERE ${where}
					 ORDER BY b.grupo ASC , b.descrip DESC ";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0) {
				foreach ($query->result_array() as $row) {
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip'])) ? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[] = $row;
				}
			}


		echo json_encode($rt);
	}
	function grupo(){
		$rt = array();
		$grupo = $this->input->post('grupo');
		if(!empty($grupo)){
			$dbgrupo = $this->db->escape($grupo);
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.grupo=${dbgrupo}
				ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}
		function factura(){
	$rt = array();
	$numero = $this->input->post('numero');
	$fecha = $this->input->post('fecha');
	if(!empty($numero)){
	    $dbnumero = $this->db->escape($numero);
	    $mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
	    b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
		FROM sinv b
		join itscst a ON a.codigo = b.codigo
		WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND a.numero=${dbnumero} AND a.fecha=".$this->db->escape($fecha)."
		ORDER BY b.descrip DESC ";
	    $query = $this->db->query($mSQL);
	    if($query->num_rows() > 0){
		foreach ($query->result_array() as $row){
		    $row['pfecha1'] = dbdate_to_human($row['pfecha1']);
		    $row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
		    $rt[]=$row;
		}
	    }
	}
	echo json_encode($rt);
    }

	function marca(){
		$rt = array();
		$marca = $this->input->post('marca');
		if(!empty($marca)){
			$dbmarca = $this->db->escape($marca);
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.marca=${dbmarca}
				ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}

	function nentrega(){
        $rt = array();
        // Capturamos el parámetro exacto que envía el AJAX del Autocomplete
        $numero = $this->input->post('ncontrol');

        if(!empty($numero)){
            $dbnumero = $this->db->escape($numero);

            // Adaptamos el query cruzando temp_entregado (lote) con sinv (precios e IVA)
            $mSQL = "SELECT
                        TRIM(b.codigo) AS codigo,
                        TRIM(b.descrip) AS descrip,
                        b.precio1,
                        b.precio2,
                        b.id,
                        ROUND(b.precio1 * 100 / (100 + b.iva), 2) AS base1,
                        -- Tomamos la cantidad del lote despachado como la cantidad para las etiquetas
                        a.cantidad AS existen,
                        b.pfecha1
                     FROM sinv b
                     JOIN temp_entregado a ON a.codigo_articulo = b.codigo
                     WHERE b.activo = 'S'
                       AND MID(b.tipo, 1, 1) <> 'S'
                       AND a.num_entrega = ${dbnumero}
                     ORDER BY b.descrip DESC";

            $query = $this->db->query($mSQL);
            if($query->num_rows() > 0){
                foreach ($query->result_array() as $row){
                    $row['pfecha1'] = dbdate_to_human($row['pfecha1']);
                    $row['descrip'] = (preg_match('//u', $row['descrip'])) ? $row['descrip'] : utf8_encode($row['descrip']);
                    $rt[] = $row;
                }
            }
        }
        echo json_encode($rt);

    }

	function clase(){
		$rt = array();
		$clase = $this->input->post('clase');
		if(!empty($clase)){
			$dbclase = $this->db->escape($clase);
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.clase=${dbclase}
				ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}
		function color(){
		$rt = array();
		$color = $this->input->post('color');
		if(!empty($color)){
			$dbcolor = $this->db->escape($color);
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.color=${dbclase}
				ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}

	function sprv(){
		$rt = array();
		$sprv = $this->input->post('sprv');
		if(!empty($sprv)){
			$dbsprv = $this->db->escape($sprv);
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.prov1=${dbsprv}
				ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}

	function ubica(){
		$rt = array();
		$ubica = $this->input->post('ubica');
		if(!empty($ubica)){
			$dbubica = $this->db->escape($grupo);
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.ubica=${dbubica}
				ORDER BY b.descrip DESC";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}

	function alma(){
		$rt = array();
		$alma = $this->input->post('alma');
		if(!empty($alma)){
			$dbalma= $this->db->escape($alma);
			$mSQL = "SELECT	TRIM(b.codigo) AS codigo,	TRIM(b.descrip) AS descrip,	b.precio1,	b.precio2,	b.id,	ROUND(b.precio1 * 100 /(100 + b.iva),2 AS base1,
				b.existen,	b.pfecha1,FROM	sinv b	LEFT JOIN itsinv c ON b.codigo=c.codigo WHERE	b.activo = 'S'	AND MID(b.tipo, 1, 1)<> 'S'
			AND b.existen > 0	AND c.alma = ${dbalma} ORDER BY	b.descrip DESC limit 5";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}

	function descrip(){
		$rt = array();
		$descrip = $this->input->post('descrip');
		if(!empty($descrip)){
			$dbdescrip = $this->db->escape('%'.$descrip.'%');
			$mSQL = "SELECT  TRIM(b.codigo) AS codigo, TRIM(b.descrip) AS descrip,
			b.precio1, b.precio2, b.id, ROUND(b.precio1*100/(100+b.iva),2) AS base1, b.existen, b.pfecha1
				FROM sinv b
				WHERE b.activo='S' AND MID(b.tipo,1,1)<>'S' AND b.existen>0 AND b.descrip LIKE ${dbdescrip}
				ORDER BY b.descrip DESC LIMIT 300";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result_array() as $row){
					$row['pfecha1'] = dbdate_to_human($row['pfecha1']);
					$row['descrip'] =  (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$rt[]=$row;
				}
			}
		}
		echo json_encode($rt);
	}
}
