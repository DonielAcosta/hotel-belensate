<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Banc extends Controller {
	var $mModulo='BANC';
	var $titp='Bancos y Cajas';
	var $tits='Bancos y Cajas';
	var $url ='finanzas/banc/';

	function Banc(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'BANC', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		//$grid->wbotonadd(array('id'=>'recalban', 'img'=>'images/pdf_logo.gif',  'alt' => 'Formato PDF', 'label'=>'Recalcular Saldo'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Banco o Caja'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'faplicadif' ,  'title'=>'Mostrar Registro DIF'),
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function factivo(el, val, opts){
			var meco=\'<div><img src="'.base_url().'images/S.gif" width="20" height="18" border="0" /></div>\';
			if ( el == "N" ){
				meco=\'<div><img src="'.base_url().'images/N.gif" width="20" height="20" border="0" /></div>\';
			}
			return meco;
		}
		';

		$param['WestPanel']   = $WestPanel;
		$param['funciones']   = $funciones;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('BANC', 'JQ');
		$param['otros']       = $this->datasis->otros('BANC', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$ngrid      = '#newapi'.$grid0;
		$bodyscript = '<script type="text/javascript">
		$(function(){
			$(".inputnum").numeric(".");
			$(".inputnum").focus(function (){ $(this).select(); });
		});';

		$mSQL = "INSERT IGNORE INTO bsal (codbanc,
		ano,  saldo,   saldo01, saldo02, saldo03, saldo04, saldo05,
		saldo06, saldo07, saldo08, saldo09, saldo10, saldo11, saldo12)
		SELECT codbanc, YEAR(CURDATE()), 0 saldo, 0 saldo01, 0 saldo02, 0 saldo03, 0 saldo04, 0 saldo05,
		0 saldo06, 0 saldo07, 0 saldo08, 0 saldo09, 0 saldo10, 0 saldo11, 0 saldo12
		FROM banc WHERE activo='S'";
		$this->db->query($mSQL);

		$mSQL = "SELECT ano, ano nombre FROM bsal WHERE ano <= YEAR(CURDATE()) GROUP BY ano ORDER BY ano DESC";
		$mano = $this->datasis->llenaopciones($mSQL, false, 'mmano');
		$mano = str_replace('"',"'",$mano);

		$bodyscript .= '
		function crecalban() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				$.prompt( "<h1>Recalcular Saldo de Banco:</h1><br/><center>Per&iacute;odo: '.$mano.' Saldo Inicial: <input class=\'inputnum\' type=\'text\' id=\'msaldo\' name=\'msaldo\' value=\'0.00\' maxlengh=\'10\' size=\'10\' ><p style=\'font-size:0.8em\'>dejar en cero para solo realcular.</p></center><br/>",
				{
					buttons: { Aplicar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							if( f.mmano==null ){
								apprise("Cancelado por el usuario");
							} else if( f.mmano=="" ) {
								apprise("<h1>Cancelado</h1>Fecha vacia");
							} else {
								saldo = Math.round(f.msaldo*100,0);
								frecalbanco(id, f.mmano, saldo );
								location.reload();	
							}
						}
					}
				});
			} else { $.prompt("<h1>Por favor Seleccione un Banco</h1>");}
		};
		';

		/*$bodyscript .= '
		function fresumen( id, ano ){
			$.post("'.site_url($this->url.'bancmone/"+id+"').'", function(data){
				var json = JSON.parse(data);
				if (json.r == "B"){
					$.ajax({
						url: "'.base_url().$this->url.'resumen/"+id+"/"+ano,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}else{
					var y = confirm("Desea ver montos en divisa?");
					if (y == true) {
						$.ajax({
						url: "'.base_url().$this->url.'resumend/"+id+"/"+ano,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
					} else {
						$.ajax({
						url: "'.base_url().$this->url.'resumen/"+id+"/"+ano,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
					}
				}
			});
		};
		';*/

		$bodyscript .= '
		function fresumen( id, ano ){
			var ids= id;  
			$.post("'.site_url($this->url.'bancmone/"+id+"').'", function(data){
				var json = JSON.parse(data);
				if (json.r == "B"){
					$.ajax({
						url: "'.base_url().$this->url.'resumen/"+id+"/"+ano,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}else{
					
					$.ajax({
						url: "'.base_url().$this->url.'resumend/"+id+"/"+ano,
						success: function(msg){
							
							$("#ladicional").html(msg);
						
							$("#ladicional").append("<button name=\"miBoton\" onclick=\"dauto()\" style=\" background-color: #4F4F4F; color: white; padding: 10px 20px; border: none; border-radius: 2px; font-size: 16px; font-weight: bold; display: block; margin: 20px auto; cursor: pointer; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);font-family: Trebuchet MS, Tahoma, Verdana, Arial, sans-serif;  font-size: 1.2em;\" >Aplicar Dif Monetaria</button>");
						}
					});
				}
			});

			
		};
		';
		$bodyscript .= "
		function aplicadife(id, ano) {
		  // Configuración del diálogo
		  $(\"#fshow\").dialog({
			autoOpen: false,
			height: 260,
			width: 350,
			modal: true,
			buttons: {
			  \"Aceptar\": function() {
				// Acciones al pulsar el botón Aceptar
				$(\"#fshow\").dialog(\"close\"); // Cerrar el diálogo
			  },
			  \"Cancelar\": function() {
				// Opcional: Botón para cancelar
				$(\"#fshow\").dialog(\"close\"); // Cerrar el diálogo
			  }
			},
			close: function() {
			  // Acciones al cerrar el diálogo
			  $(\"#fshow\").html(\"\"); // Limpiar contenido
			}
		  });
		
		  // Traer datos de la base de datos
		  $.ajax({
			url:  '".site_url('finanzas/banc/buscadif')."',
			type: 'POST',
			dataType: 'json',
			data: {
			  id: id,
			  ano: ano
			},
			success: function(data) {
				const fechaActual = new Date().toISOString().slice(0, 7);
				console.log(fechaActual);
				var tabla = \"<table border='0' style='border-collapse: collapse; table-layout: fixed; font-family: Arial, sans-serif; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 4px; overflow: hidden;'>\";
				tabla += \"<thead>\";
				tabla += \"<tr><th colspan='4' style='background-color: #f0f0f0; color: #004080; padding: 8px; text-align: left; border-bottom: 2px solid #004080; border-top: none; border-left: none; border-right: none; border-top-left-radius: 4px;'><label for='fecha'>Fecha:</label><input type='month' id='fecha' name='fecha' value='\" + fechaActual + \"'  required></th></tr>\";
				tabla += \"<tr><th colspan='2' style='background-color: #f0f0f0; color: #004080; padding: 8px; text-align: center; border-bottom: 2px solid #004080; border-top: none; border-left: none; border-right: none; border-top-left-radius: 4px;'>Banco o Caja</th><th colspan='2' style='background-color: #f0f0f0; color: #004080; padding: 8px; text-align: center; border-bottom: 2px solid #004080; border-top: none; border-left: none; border-right: none; border-top-right-radius: 4px;'>Dolares en Efectivo</th></tr>\";
				tabla += \"<tr><th style='background-color: #cce0ff; color: #000000; padding: 8px; text-align: center; border: 1px solid #ddd;'>TRC 60</th><th style='background-color: #cce0ff; color: #000000; padding: 8px; text-align: center; border: 1px solid #ddd;'>(s/libros)</th><th style='background-color: #cce0ff; color: #000000; padding: 8px; text-align: center; border: 1px solid #ddd;'>Ajustado</th><th style='background-color: #cce0ff; color: #000000; padding: 8px; text-align: center; border: 1px solid #ddd;'>Ajuste Monetario</th></tr>\";
				tabla += \"</thead>\";
				tabla += \"<tbody>\";
				tabla += \"<tr style='background-color:rgba(240, 240, 240, 0.88); font-weight: bold;'><td style='font-weight: bold; padding: 8px; border: 1px solid #ddd;'>Saldo Moneda</td><td style='padding: 8px; border: 1px solid #ddd;'>300,00</td><td style='padding: 8px; border: 1px solid #ddd;'>300,00</td><td style='padding: 8px; border: 1px solid #ddd; '></td></tr>\";
				tabla += \"<tr style='background-color:rgba(240, 240, 240, 0.88); font-weight: bold;'><td style='font-weight: bold; padding: 8px; border: 1px solid #ddd;'>Saldo Bs</td><td style='padding: 8px; border: 1px solid #ddd;'>13.411,05</td><td style='padding: 8px; border: 1px solid #ddd;'>18000</td><td style='padding: 8px; border: 1px solid #ddd; '>4.588,95</td></tr>\";
				tabla += \"</tbody>\";
				tabla += \"</table>\";
		
			  $(\"#fshow\").html(tabla);
		
		
			  $(\"#fshow\").dialog(\"open\");

			}
		  });
		}
		";
		
	//Diferencia Financiera
	$bodyscript .= '
    function dauto() {
        var id = $("'.$ngrid.'").jqGrid("getGridParam","selrow");
        var rowData = $("'.$ngrid.'").jqGrid("getRowData", id);
		var codbanc = rowData.codbanc;
		console.log(codbanc);
        $.post("'.site_url($this->url.'aplicadif/"+id+"/"+codbanc+"').'", function(data) {
            $("#fshow").dialog({height: 307, width: 371, title: "Diferencia Financiera"});
            $("#fshow").html(data);
            $("#fshow").dialog("open");
			$("#fshow").parent().find(".ui-dialog-buttonpane").hide();
        });
    }
';


$bodyscript .= '
			$("#dauto").click( function(){
				$.post("'.site_url($this->url.'depositoauto/create').'",
				function(data){
					$("#fshow").dialog( {height: 380, width: 580, title: "Deposito Automatico"} );
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				})
			});';

		$bodyscript .= '
		function frecalbanco( id, ano, saldo ){
			$.blockUI({message: "<h1>Calculando Saldos.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
			$.post("'.site_url('finanzas/banc/recalban').'/"+id+"/"+ano+"/"+saldo, function(){
				$.unblockUI();
				$("'.$ngrid.'").setSelection(id, true);
			})
		};
		';

		$bodyscript .= '
		function bancadd() {
			$.post("'.site_url('finanzas/banc/dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function bancshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function bancedit() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("'.$ngrid.'").getRowData(id);
				mId = id;
				$.post("'.site_url('finanzas/banc/dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			}else{ $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		};';

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);
		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, $height = '450', $width = '750' );
		$bodyscript .= $this->jqdatagrid->bsfshow( $height = '450', $width = '750' );

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}
	
	//******************************************************************
	//Devuelve moneda del banco
	//
	function bancmone($id){
		$data=array();
		$mone=$this->datasis->dameval("SELECT moneda FROM banc WHERE id=$id");
		if($mone!='VES'){
			$data['r']='D';
		}else{
			$data['r']='B';
		}
		echo json_encode($data);
	}



	//******************************************************************
	//Definicion del Grid y la Forma
	//
	function buscadif(){
		


		$data = array(); 

		//Valores
		
		$id = $this->input->post('id');
		$ano = $this->input->post('ano');
		
		$rows = $this->datasis->damerow("SELECT codbanc as codigo,numcuent FROM banc WHERE id=$id");
		
		
		$data['codigo'] = $rows['codigo'];
		$data['numcuent'] = $rows['numcuent'];
	
		echo json_encode($data);
	}

	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';
		$linea  = 1;
		$grid   = new $this->jqdatagrid;


		$grid->addField('activo');
		$grid->label('-');
		$grid->params(array(
			'align'         => '"center"',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 1 }',
			'formatter'     => 'factivo',
		));

		$grid->addField('codbanc');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'align'         => '"center"',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$mSQL = "SELECT cod_banc, CONCAT(cod_banc, ' ', nomb_banc) descrip FROM tban WHERE activo='S' ORDER BY cod_banc ";
		$tbanco = $this->datasis->llenajqselect($mSQL, false );

		$grid->addField('tbanco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: '.$tbanco.',  style:"width:300px" }',
			'editrules'     => '{ required:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$linea = $linea + 1;
		$grid->addField('banco');
		$grid->label('Nombre del Banco/Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Nombre" }'
		));

		$mSQL = "SELECT moneda, CONCAT(moneda, ' ', descrip) descrip FROM mone ORDER BY moneda ";
		$moneda  = $this->datasis->llenajqselect($mSQL, false );

		$linea = $linea + 1;
		$grid->addField('moneda');
		$grid->label('-');
		$grid->params(array(
			'align'         => '"center"',
			'search'        => 'false',
			'editable'      => $editar,
			'width'         => 30,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: '.$moneda.',  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Moneda" }'
		));

		$grid->addField('numcuent');
		$grid->label('Cuenta Nro.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:25, maxlength: 25 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('saldo');
		$grid->label('Saldo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
		
		$grid->addField('saldod');
		$grid->label('Saldo D');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$linea = $linea + 1;
		$grid->addField('tipocta');
		$grid->label('T.Cta.');
		$grid->params(array(
			'align'         => '"center"',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"C":"Corriente","K":"Caja","A":"Ahorro", "P":"Plazo", "T":"T. Credito", "Q":"Caja Chica" },  style:"width:120px" }',
			'editrules'     => '{ required:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Tipo" }'
		));

		$linea = $linea + 1;
		$grid->addField('dire1');
		$grid->label('Direcci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('dire2');
		$grid->label('Direcci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));


		$linea = $linea + 1;
		$grid->addField('telefono');
		$grid->label('Tel&eacute;fono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));


		$linea = $linea + 1;
		$grid->addField('nombre');
		$grid->label('Contacto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));


		$grid->addField('proxch');
		$grid->label('Pr&oacute;ximo cheque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Prox Cheque" }'
		));
		
		$linea = $linea + 1;
		$grid->addField('igtfme');
		$grid->label('IGTFME. %');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1  }'
		));

		$linea = $linea + 1;
		$grid->addField('dbporcen');
		$grid->label('I.D.B. %');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1  }'
		));


		$mSQL = "SELECT COUNT(*) FROM mgas a JOIN grga b ON a.grupo=b.grupo WHERE b.nom_grup='GASTOS FINANCIEROS' ORDER BY codigo ";
		$mgas = $this->datasis->dameval($mSQL) ;
		$mgas = intval($mgas);
		if ( $mgas  == 0 )
			$mSQL = "SELECT codigo, CONCAT(codigo,' ',descrip) descrip FROM mgas a JOIN grga b ON a.grupo=b.grupo ORDER BY codigo ";
		else
			$mSQL = "SELECT codigo, CONCAT(codigo,' ',descrip) descrip FROM mgas a JOIN grga b ON a.grupo=b.grupo WHERE b.nom_grup='GASTOS FINANCIEROS' ORDER BY codigo ";
		$gastocom  = $this->datasis->llenajqselect($mSQL, false );

		$grid->addField('gastoidb');
		$grid->label('Gasto IDB');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{value: '.$gastocom.',  style:"width:300px" }',
			'editrules'     => '{ required:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Gasto IDB" }'
		));


		$linea = $linea + 1;
		$grid->addField('gastocom');
		$grid->label('Comisiones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: '.$gastocom.',  style:"width:300px" }',
			'editrules'     => '{ required:false}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Comisiones" }'
		));

/*
		$grid->addField('dbcta');
		$grid->label('Gasto IDB');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('dbgas');
		$grid->label('Dbgas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));

		$grid->addField('impucu');
		$grid->label('Impucu');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 15 }',
		));


		$grid->addField('comicu');
		$grid->label('Comicu');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));


		$grid->addField('comipr');
		$grid->label('Comipr');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));
*/



		$linea = $linea + 1;
		$grid->addField('codprv');
		$grid->label('Proveedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{'.$grid->autocomplete(site_url('ajax/buscasprv'), 'codprv','ncodprv','<div id=\"ncodprv\"><b>"+ui.item.nombre+"</b></div>').', size:6}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Proveedor" }'
		));


		$mSQL = "SELECT depto, CONCAT( depto,' ', descrip ) FROM dpto  WHERE tipo='G' ORDER BY depto ";
		$dpto  = $this->datasis->llenajqselect($mSQL, false );
		$grid->addField('depto');
		$grid->label('Depto.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
//			'editoptions'   => '{value: '.$dpto.',  style:"width:250px" }',
			'editrules'     => '{ required:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Departamento" }'
		));

		$linea = $linea + 1;

		$grid->addField('cuenta');
		$grid->label('Contabilidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 110,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
//			'editoptions'   => '{'.$grid->autocomplete(site_url('ajax/buscacpla'), 'cuenta','cucucu','<div id=\"cucucu\"><b>"+ui.item.descrip+"</b></div>').', size:12}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Cta. Contable" }'
		));



		$mSQL = "SELECT codigo, CONCAT(codigo,' ',sucursal) sucursal FROM sucu ORDER BY codigo";
		$sucu = $this->datasis->llenajqselect($mSQL);
		$grid->addField('sucur');
		$grid->label('Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editrules'     => '{ required:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		// Activa el control por la bd
		//$grid->setTabla('banc');

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('360');
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setOnSelectRow('function(id){
			if(id){
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				fresumen(id, 0);
			}
		}');

		if($this->datasis->sidapuede('BANC','MODIFICA%')){
			$grid->setOndblClickRow(',ondblClickRow: function(id){
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				if(ret.tbanco!="CAJ"){
					var scrollPosition = $(gridId1).closest(".ui-jqgrid-bdiv").scrollTop();
					var gridwidth = $(gridId1).width();
					gridwidth = gridwidth/2;
					$(gridId1).editGridRow(id, {closeAfterEdit:true, reloadAfterSubmit:true, mtype:\'POST\', afterComplete: function(){ $(gridId1).closest(".ui-jqgrid-bdiv").scrollTop(scrollPosition); }});
				}
				return;
			}');
		}else{
			$grid->setOndblClickRow('');
		}

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('BANC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('BANC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('BANC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('BANC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: bancadd,editfunc: bancedit, viewfunc: bancshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('banc');

		$response = $grid->getData('banc', array(array()), array(), false, $mWHERE);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$dbid   = $this->db->escape($id);
		$data   = $_POST;
		$mcodp  = 'codbanc';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper=='add'){
			echo 'Opcion deshabilitada';
		}elseif($oper == 'edit'){
			$codbanc = $this->datasis->dameval("SELECT ${mcodp} FROM banc WHERE id=${dbid}");
			if(isset($data[$mcodp])) unset($data[$mcodp]);

			$posibles=array('codprv');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$codprv  = $data['codprv'];
			if(!empty($codprv)){
				$dbcodprv = $this->db->escape($codprv);
				$prif = $this->datasis->dameval("SELECT rif FROM sprv WHERE proveed=${dbcodprv} LIMIT 1");
				$brif = $this->datasis->dameval("SELECT rif FROM banc WHERE id=${dbid}");
				$prif = trim(strtoupper($prif));
                $brif = trim(strtoupper($brif));
				if($prif!=$brif){
					unset($data['codprv']);
				}
			}

			if(count($data)>0){
				$this->db->where('id', $id);
				$this->db->update('banc', $data);
				logusu('banc',"Banco/Caja  ${codbanc} MODIFICADO, Proveed: ${codprv}");
				echo 'Banco o Caja '.$codbanc.' Modificado';
			}
		}elseif($oper == 'del'){
			echo 'Opcion deshabilitada';
		}
	}


	//***************************************
	//
	//   Dataedit
	//
	function dataedit(){
		$this->rapyd->load('dataedit');

		$atts = array(
			'width'     =>'800',
			'height'    =>'600',
			'scrollbars'=>'yes',
			'status'    =>'yes',
			'resizable' =>'yes',
			'screenx'   =>'5',
			'screeny'   =>'5');

		$qformato=$this->qformato=$this->datasis->formato_cpla();

		$mCPLA=array(
			'tabla'   =>'cpla',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n'),
			'filtro'  =>array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'cuenta'),
			'titulo'  =>'Buscar Cuenta',
			'where'=>"codigo LIKE \"$qformato\"",
			);

		$bcpla = $this->datasis->modbus($mCPLA);

		$modbus=array(
			'tabla'   =>'sprv',
			'columnas'=>array(
			'proveed' =>'C&oacute;digo Proveedor',
			'nombre'=>'Nombre',
			'rif'=>'RIF'),
			'filtro'  =>array('proveed'=>'C&oacute;digo Proveedor','nombre'=>'Nombre'),
			'retornar'=>array('proveed'=>'codprv'),
			'titulo'  =>'Buscar Proveedor');

		$boton=$this->datasis->modbus($modbus);

		$mTBAN=array(
			'tabla'   =>'tban',
			'columnas'=>array(
				'cod_banc' =>'C&oacute;digo',
				'nomb_banc'=>'Banco'),
			'filtro'  =>array('cod_banc'=>'C&oacute;digo','nomb_banc'=>'Banco'),
			'retornar'=>array('cod_banc'=>'tbanco','nomb_banc'=>'banco'),
			'titulo'  =>'Buscar Banco'
			);

		$bTBAN =$this->datasis->modbus($mTBAN);

		$link=site_url('finanzas/banc/ubanc');

		$script ='
		function  add_proveed(){
			$.prompt("<h1>Opci&oacute;n no habilitada</h1>");
		}

		function gasto(){
			a=parseInt(dbporcen.value);
			if(a>0 && a<100){
				$("#tr_gastoidb").show();
			}else{
				$("#tr_gastoidb").hide();
			}
		}

		function ultimo(){
			$.ajax({
				url: "'.$link.'",
				success: function(msg){
				  alert( "El ultimo codigo ingresado fue: " + msg );
				}
			});
		}
		$(function() {
			gasto();
			$(".inputnum").numeric(".");
		});

		$("#rif").focusout(function(){
			if ( $(this).val() != "CAJ" && $(this).val() != "FO" ){
				rif = $(this).val().toUpperCase();
				$(this).val(rif);
				patt = /[EJPGV][0-9]{4,9} */g;
				if(!patt.test(rif)){
					alert("El RIF o Cedula introducida no es correcta, por favor verifique e intente de nuevo.");
					$(this).val("");
				}
			}
		});

		$("#tbanco").change(function(){
			tbanco = $(this).val();
			if ( tbanco != "CAJ" && $(this).val() != "FO" ){
				$.post("'.site_url('finanzas/banc/traerif').'/"+tbanco,
				function(data){
					$("#rif").val(data);
				})
			} else {
				$("#rif").val("");
			}
		});
		';

		$edit = new DataEdit('', 'banc');
		$edit->on_save_redirect=false;

		$edit->script($script, 'create');
		$edit->script($script, 'modify');

		$edit->pre_process( 'insert','_pre_insert');
		$edit->pre_process( 'update','_pre_update');
		$edit->pre_process( 'delete','_pre_delete' );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$lultimo='<a href="javascript:ultimo();" title="Consultar ultimo codigo ingresado" onclick="">Consultar ultimo codigo</a>';
		$edit->codbanc = new inputField('C&oacute;digo', 'codbanc');
		$edit->codbanc->rule = 'trim|required|alpha_numeric|callback_chexiste';
		$edit->codbanc->mode ='autohide';
		$edit->codbanc->maxlength = 2;
		$edit->codbanc->size = 3;
		//$edit->codbanc->append($lultimo);

		$edit->activo = new dropdownField('Activo', 'activo');
		$edit->activo->style ='width:50px;';
		$edit->activo->rule='required|enum[S,N]';
		$edit->activo->options(array('S'=>'Si','N'=>'No' ));
		
		$edit->principal = new dropdownField('Caja Principal', 'principal');
		$edit->principal->style ='width:50px;';
		$edit->principal->rule='required|enum[S,N]';
		$edit->principal->options(array('S'=>'Si','N'=>'No' ));
		$edit->principal->onchange   = 'princip()';
		$edit->principal->insertValue= 'N';

		$edit->tbanco = new dropdownField('Caja/Banco', 'tbanco');
		$edit->tbanco->option('','Seleccione');
		$edit->tbanco->options("SELECT cod_banc, CONCAT(cod_banc, '-',nomb_banc) descrip FROM tban ORDER BY nomb_banc");
		$edit->tbanco->rule='required';
		$edit->tbanco->style = "width:200px";

		$edit->banco = new inputField('Nombre', 'banco');
		$edit->banco->size =30;
		$edit->banco->maxlength=60;
		//$edit->banco->readonly=true;

		$edit->numcuent = new inputField('Nro. de Cuenta', 'numcuent');
		$edit->numcuent->rule='trim';
		$edit->numcuent->size = 24;
		$edit->numcuent->maxlength=25;

		$edit->dire1 = new inputField('Direcci&oacute;n', 'dire1');
		$edit->dire1->rule='trim';
		$edit->dire1->size =40;
		$edit->dire1->maxlength=40;

		$edit->dire2 = new inputField('', 'dire2');
		$edit->dire2->rule='trim';
		$edit->dire2->size =40;
		$edit->dire2->maxlength=40;

		$edit->telefono = new inputField('Tel&eacute;fono', 'telefono');
		$edit->telefono->rule='trim';
		$edit->telefono->size =40;
		$edit->telefono->maxlength=40;

		$edit->nombre = new inputField('Contacto', 'nombre');
		$edit->nombre->rule='trim';
		$edit->nombre->size =40;
		$edit->nombre->maxlength=40;

		$edit->moneda = new dropdownField('Moneda','moneda');
		$edit->moneda->options('SELECT moneda, descrip FROM mone ORDER BY moneda');
		$edit->moneda->style ='width:100px;';

		$edit->tipocta = new dropdownField('Cuenta Tipo', 'tipocta');
		$edit->tipocta->style ='width:100px;';
		$edit->tipocta->options(array('K'=>'Caja','C'=>'Corriente','A' =>'Ahorros','P'=>'Plazo Fijo', 'T'=>'Tarjeta', 'Q'=>'Caja Chica', 'F'=>'Fondo' ));

		$edit->proxch = new inputField('Pr&oacute;ximo CH', 'proxch');
		$edit->proxch->rule='trim';
		$edit->proxch->size =12;
		$edit->proxch->maxlength=12;

		$edit->saldo = new inputField('Saldo Actual','saldo');
		$edit->saldo->mode ='autohide';
		$edit->saldo->size = 12;
		$edit->saldo->when=array('show');
		$edit->saldo->css_class='inputnum';
		$edit->saldo->readonly=true;

		$edit->dbporcen = new inputField('Debito %','dbporcen');
		$edit->dbporcen->rule='trim';
		$edit->dbporcen->size =5;
		$edit->dbporcen->maxlength=5;
		$edit->dbporcen->css_class='inputnum';
		$edit->dbporcen->rule = 'callback_chporcent';
		$edit->dbporcen->onchange='gasto()';
		
		$edit->igtfme = new inputField('IGTFME %','igtfme');
		$edit->igtfme->rule='trim';
		$edit->igtfme->size =5;
		$edit->igtfme->maxlength=5;
		$edit->igtfme->css_class='inputnum';
		$edit->igtfme->rule = 'callback_chporcent';

		$edit->cuenta = new inputField('Cta. Contable', 'cuenta');
		$edit->cuenta->rule='trim|existecpla';
		$edit->cuenta->size =12;
		$edit->cuenta->append($bcpla);

		$lsprv='<a href="javascript:add_proveed();" title="Agregar un proveedor para este banco">'.image('list_plus.png','Agregar',array('border'=>'0')).'</a>';
		$edit->codprv = new inputField('Proveedor', 'codprv');
		$edit->codprv->rule= 'condi_required|callback_chiscaja|trim';
		$edit->codprv->append($boton);
		$edit->codprv->append($lsprv);
		$edit->codprv->size = 6;

		$edit->depto = new dropdownField('Departamento', 'depto');
		$edit->depto->option('','Seleccionar');
		$edit->depto->options("SELECT depto, descrip FROM dpto WHERE tipo IN ('G','A') ORDER BY descrip");
		$edit->depto->rule='condi_required|callback_chiscaja';
		$edit->depto->style ='width:180px;';

		$edit->sucur = new dropdownField('Sucursal', 'sucur');
		$edit->sucur->option('','Ninguna');
		$edit->sucur->options('SELECT codigo, TRIM(sucursal) FROM sucu ORDER BY sucursal');
		$edit->sucur->style ='width:150px;';

		$mSQL="SELECT codigo, CONCAT_WS('-',TRIM(descrip),TRIM(codigo)) AS descrip FROM mgas ORDER BY descrip";
		$edit->gastoidb = new dropdownField('Gasto I.D.B.','gastoidb');
		$edit->gastoidb->option('','Seleccionar');
		$edit->gastoidb->rule= 'condi_required|callback_chisidb';
		$edit->gastoidb->options($mSQL);
		$edit->gastoidb->style ='width:250px;';

		$edit->gastocom = new dropdownField('Comisi&oacute;n', 'gastocom');
		$edit->gastocom->rule= 'condi_required|callback_chiscaja|trim';
		$edit->gastocom->option('','Seleccionar');
		$edit->gastocom->options($mSQL);
		$edit->gastocom->style ='width:250px;';

		$rif = '';
		$tbanco = $edit->getval('tbanco');
		$tipoct = $edit->getval('tipocta');
		if($tbanco && $tbanco!='CAJ' && $tipoct!='F'){
			$dbtbanco = $this->db->escape($edit->getval('tbanco'));
			$rif = $this->datasis->dameval('SELECT rif FROM tban WHERE cod_banc='.$dbtbanco);
		}

		$edit->rif = new inputField('RIF del Banco', 'rif');
		$edit->rif->rule='trim';
		$edit->rif->size =12;
		$edit->rif->maxlength=12;
		$grif = $edit->getval('rif');
		if(empty($grif) && !empty($rif)){
			$edit->rif->insertValue = $rif;
			$edit->rif->updateValue = $rif;
			$edit->rif->showValue   = $rif;
		}

		$edit->formula = new textareaField('Formula','formula');
		$edit->formula->rule='';
		$edit->formula->cols = 40;
		$edit->formula->rows = 2;

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' => 'A',
				'mensaje'=> 'Registro guardado',
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_banc', $conten, false);
		}
	}
	//Aplica Diferencia por mes 
	function aplicadif($id, $codbanc){
		
	
		$this->load->helper('fecha');
		$this->rapyd->load('datafilter','datagrid');

		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/banc/aplicadif/process');
		$edit->title('Diferencia Monetaria');
		
		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'DIF';
		
		

		$edit->fecha = new dateonlyField('Fecha','fecha','DD/m/Y');
		$edit->fecha->mode = 'autohide';
		//$edit->fecha->rule = 'chfecha[m/Y]|callback_chfech';
		$edit->fecha->size = 7;
		$edit->fecha->maxlength =8;

		$edit->fecha->calendar=false;
		$edit->build_form();
		
		if($edit->on_success()){
			$tipo    	= $edit->tipo->newValue;
			//$rt=$this->_transferauto();

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $edit->_dataobject->pk
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}
		
		$conten['form']  =&  $edit;		
		$conten['id'] = $id;
		$conten['codbanc'] = $codbanc;
		$data['content']  =  $this->load->view('view_banc', $conten, false);
	}

	function saldo(){

		$mes=$this->input->post('mes');
		$ano=$this->input->post('ano');
		$id=$this->input->post('id');
		$codbanc = $this->db->escape($this->input->post('codbanc'));
		$ffecha = $this->db->escape($this->input->post('ffecha'));
		// $mSQL = "SELECT a.codbanc ,b.banco, a.saldo$mes as saldo, a.saldod$mes as saldod
		// FROM bsal AS a 
		// LEFT JOIN banc AS b  ON a.codbanc=b.codbanc
		// WHERE ano=${ano} AND a.codbanc=${codbanc}";
		// Convertimos $mes a número entero
			$mes_num = intval($mes);

			// Array para guardar los nombres de campos anteriores
			$campos_anteriores_bs = [];
			$campos_anteriores_moneda = [];

			for ($i = 1; $i < $mes_num; $i++) {
				// Formateamos el mes con dos dígitos: 1 -> '01'
				$mes_formateado = str_pad($i, 2, '0', STR_PAD_LEFT);
				$campos_anteriores_bs[] = "a.saldo{$mes_formateado}";
				$campos_anteriores_moneda[] = "a.saldod{$mes_formateado}";
			}

			// Si no hay meses anteriores (ej: mes=1), la suma será 0
			if (count($campos_anteriores_bs) > 0) {
				$suma_saldos_anteriores_bs = implode(' + ', $campos_anteriores_bs);
				$suma_saldos_anteriores_moneda = implode(' + ', $campos_anteriores_moneda);
			} else {
				$suma_saldos_anteriores_bs = '0';
				$suma_saldos_anteriores_moneda = '0';
			}

$mSQL = "
		SELECT 	a.codbanc,b.banco, a.saldo$mes AS saldo, a.saldod$mes AS saldod,   
		tasa.cambio AS tasa, 
		a.saldo+($suma_saldos_anteriores_bs)+a.saldo$mes AS saldobs,
		a.saldod +$suma_saldos_anteriores_moneda+a.saldod$mes AS saldomoneda,
		ROUND((a.saldod+$suma_saldos_anteriores_moneda+a.saldod$mes)*tasa.cambio,2) AS saldo_ajustado,
	
		ROUND((a.saldo+$suma_saldos_anteriores_bs+a.saldo$mes)-(a.saldod+$suma_saldos_anteriores_moneda+a.saldod$mes)*tasa.cambio,2) AS diferencia

		FROM
			bsal AS a
			LEFT JOIN banc AS b ON a.codbanc = b.codbanc
			JOIN (
    SELECT 
        ROUND(
            IF(
                (SELECT cambio FROM monecam WHERE SUBSTRING(fecha,1,10) = $ffecha AND moneda = 'USD' LIMIT 1) IS NULL,
                (SELECT cambio FROM monecam WHERE fecha < $ffecha AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
                (SELECT cambio FROM monecam WHERE SUBSTRING(fecha,1,10) = $ffecha AND moneda = 'USD' LIMIT 1)
            ), 4
        ) AS cambio
) AS tasa
		WHERE
			ano = ${ano}
			AND a.codbanc = ${codbanc}";


		$sql = $this->db->query($mSQL);
		$data['bsal'] = $sql->result();
		

		echo json_encode($data);
}
	
			
function guardadif(){

		
		$fecha  = $this->input->post('fecha');
	
		$codbanc  = $this->input->post('codbanc');
		//$dbcodbanc = $this->db->escape($this->input->post('codbanc'));
		$saldo = $this->input->post('saldo');
		$saldod = $this->input->post('saldod');
		$diferencia = $this->input->post('diferencia');
		$saldoajus = $this->input->post('saldoajus');
		$dbcodbanc= $this->db->escape($codbanc);

	
		$numero = $this->datasis->dameval('SELECT proxch FROM banc WHERE activo="S" AND codbanc='.$dbcodbanc);
		$ndnumero   = $this->db->escape($numero);
		$ntransac   = $this->datasis->fprox_numero('ntransa');

		
		if($diferencia > 0){
			$tipo = 'DIF';

			$data = array();
			$data['codbanc']  = $codbanc;
			$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc=${dbcodbanc}");
			$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc=${dbcodbanc}");
			$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc=${dbcodbanc}")+$diferencia;
			$data['tipo_op']  = 'NC';
			$data['numero']   = $numero;	
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['nombre']   = 'AJUSTE DIFERENCIAL CAMBIARIO';
			$data['monto']    = $diferencia;
			$data['concepto'] = "AJUSTE MONETARIO ${codbanc}";
			$data['concep2']  = '';
			$data['benefi']   = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $fecha;
			$data['hora']      = date('H:i:s');
			$data['transac']  = $ntransac;
			//$this->db->insert('bmov', $data);
			
			if($this->db->insert('bmov', $data)) {
				// Inserción exitosa, ejecutar lo siguiente
				$this->datasis->actusal($codbanc, $fecha, $diferencia);
		
				$mSQL = "UPDATE banc SET proxch=LPAD(proxch+1,12,'0') WHERE codbanc = ${dbcodbanc} AND tbanco = 'CAJ'";
				$this->db->query($mSQL);
			}
			
			$ndnumero    = $this->datasis->fprox_numero('notiot');
			$usuario  = $this->session->userdata('usuario');
			$data=array();
				$data['tipo_doc']  = 'NC';
				//$data['tipo_doc']  = $tipodocu;
				$data['numero']    = $ndnumero;
				$data['fecha']     = $fecha;
				$data['orden']     = '';
				$data['cod_cli']   = 'AJTXDC';
				$data['rifci']     = "";
				$data['nombre']    = "DIFERENCIA EN CAMBIO FINANCIERA";
				
				$data['totals']    = $diferencia;
				$data['iva']       = 0;
				$data['totalg']    = $diferencia;
				//$data['vence']     = $fecha;
				$data['vence']     = $fecha;
				$data['observa1']  = 'DIFERENCIA EN CAMBIO FINANCIERA';
				$data['observa2']  = '';
				$data['transac']   = $ntransac;
				$data['usuario']   = $usuario;
				$data['estampa']   = $fecha;
				$data['hora']      = date('H:i:s');
				$data['nfiscal']   = '';
				$data['maqfiscal'] = '';
				
				// $data['montasa']   = (-1)*$itdata['montasa'];
				// $data['monredu']   = (-1)*$itdata['monredu'];
				// $data['monadic']   = (-1)*$itdata['monadic'];
				// $data['tasa']      = (-1)*$itdata['tasa'];
				// $data['reducida']  = (-1)*$itdata['reducida'];
				// $data['sobretasa'] = (-1)*$itdata['sobretasa'];
				// $data['exento']    = (-1)*$itdata['exento'];
				// $data['sucu']      = $this->secu->getsucursal();
				// $data['depto']     = '';
				// $data['libro']     = 'S';
				// $data['reduiva']   = 0;
				// $data['rebamonto'] = 0;

				$mSQL = $this->db->insert_string('otin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'banc'); }

			$data=array();
			$data['tipo_doc']	= 'NC';
			$data['numero']  	= $ndnumero;
			$data['codigo']		= 'DFCAC';
			$data['descrip']	= 'DIFERENCIA EN CAMBIO CLIENTES';
			$data['precio']  	= $diferencia;
			$data['impuesto']  	= 0;
			$data['importe']  	= $diferencia;
			$data['transac']  	= $ntransac;
			$data['usuario']  	= $usuario;
			$data['estampa']  	= $fecha;
			$data['hora']  		= date('H:i:s');
			$data['cantidad']	= '1';
		    $data['larga']		= 'DIFERENCIA EN CAMBIO FINANCIERA';
			$data['afecta']  	= "";
			$data['fafecta']  	= "";
			$this->db->insert('itotin',$data);
		}else{
			$tipo = 'DIF';
			$ndnumero = $this->datasis->fprox_numero('num_nd',7);
			$data = array();
			$data['codbanc']  = $codbanc;
			$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc=${dbcodbanc}");
			$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc=${dbcodbanc}");
			$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc=${dbcodbanc}")+$diferencia;
			$data['tipo_op']  = 'ND';
			$data['numero']   = $ndnumero;	
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['nombre']   = 'AJUSTE DIFERENCIAL CAMBIARIO';
			$data['monto']    = $diferencia*(-1);
			$data['concepto'] = "AJUSTE MONETARIO ${codbanc}";
			$data['concep2']  = '';
			$data['benefi']   = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $fecha;
			$data['hora']      = date('H:i:s');
			$data['transac']  = $ntransac;
			//$this->db->insert('bmov', $data);
			
			if($this->db->insert('bmov', $data)) {
				// Inserción exitosa, ejecutar lo siguiente
				$this->datasis->actusal($codbanc, $fecha, $diferencia);
		
				$mSQL = "UPDATE banc SET proxch=LPAD(proxch+1,12,'0') WHERE codbanc = ${dbcodbanc} AND tbanco = 'CAJ'";
				$this->db->query($mSQL);
			}


			//Graba en gser
			$data=array();
			$data['fecha']      = $fecha;
			$data['numero']     = $ndnumero;
			$data['proveed']    = 'GFDICA';
			$data['nombre']     = 'DIFERENCIA EN CAMBIO';
			$data['vence']      = $fecha;
			$data['totpre']     = $diferencia*(-1);
			$data['totiva']     = 0;
			$data['totbruto']   = $diferencia*(-1);
			$data['reten']      = 0;
			$data['totneto']    = $diferencia*(-1);
			$data['codb1']      = '';
			$data['tipo1']      = '';
			$data['cheque1']    = '';
			$data['credito']    = 0;
			$data['tipo_doc']   = 'ND';
			$data['orden']      = '';
			$data['anticipo']   = 0;
			$data['benefi']     = $cambista;
			$data['mdolar']     = 0;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['transac']    = $transac;
			$data['preten']     = '';
			$data['creten']     = '';
			$data['breten']     = '';
			$data['huerfano']   = '';
			$data['reteiva']    = 0;
			$data['nfiscal']    = 0;
			$data['afecta']     = '';
			$data['fafecta']    = '';
			$data['ffactura']   = '';
			$data['cajachi']    = 'N';
			$data['montasa']    = 0;
			$data['monredu']    = 0;
			$data['monadic']    = 0;
			$data['tasa']       = 0;
			$data['reducida']   = 0;
			$data['sobretasa']  = 0;
			$data['exento']     = 0;
			$data['compra']     = '';
			$data['serie']      = $ndnumero;
			$data['reteica']    = 0;
			$data['retesimple'] = 0;
			$data['negreso']    = 0;
			$data['ncausado']   = $ndnumero;
			$data['tipo_or']    = '';
			$data['cargaidb']   = 'N';
			
			$this->db->insert('gser', $data);
			
			//Graba en gitser
			$data=array();
			$data['fecha']      = $fecha;
			$data['numero']     = $ndnumero;
			$data['proveed']    = 'AJTXD';
			$data['codigo']     = 'GFDICA';
			$data['descrip']    = 'DIFERENCIA EN CAMBIO FINANCIERA';
			$data['precio']     = $diferencia*(-1);
			$data['iva']        = 0;
			$data['importe']    = $diferencia*(-1);
			$data['unidades']   = '';
			$data['fraccion']   = '';
			$data['almacen']    = '';
			$data['sucursal']   = '01';
			$data['departa']    = '98';
			$data['transac']    = $transac;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['huerfano']   = '';
			$data['rif']        = '';
			$data['proveedor']  = '';
			$data['numfac']     = '';
			$data['fechafac']   = $fecha;
			$data['nfiscal']    = '';
			$data['feprox']     = '';
			$data['dacum']      = '';
			$data['residual']   = '';
			$data['vidau']      = '';
			$data['montasa']    = '';
			$data['monredu']    = '';
			$data['monadic']    = '';
			$data['tasa']       = '';
			$data['reducida']   = '';
			$data['sobretasa']  = '';
			$data['exento']     = 0;
			$data['reteica']    = 0;
			
			$this->db->insert('gitser', $data);
		}
	}
	
	function cajap(){
		$data = array();
		$mSQL = "SELECT COUNT(*) FROM banc WHERE principal='S'";
		$cana = $this->datasis->dameval($mSQL);
		$data['cana'] = $cana;
		echo json_encode($data);
	}

	function traerif($tbanco){
		$dbtbanco = $this->db->escape($tbanco);
		$rif = $this->datasis->dameval("SELECT rif FROM tban WHERE cod_banc=${dbtbanco}");
		echo $rif;
	}

	function _pre_delete($do){
		$codigo  =$do->get('codbanc');
		$dbcodigo=$this->db->escape($codigo);

		$check = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE codbanc=${dbcodigo}");
		$check = intval($check);
		if($check > 0){
			$do->error_message_ar['pre_del']='El banco presenta movimientos no puede ser eliminado';
			return false;
		}
		return true;
	}

	function _pre_insert($do){
		$rif    = trim($do->get('rif'));
		$tbanco = $do->get('tbanco');

		if($tbanco=='CAJ' || $tbanco=='FO'){
			$do->set('rif','');
		}elseif(empty($rif)){
			$dbtbanco = $this->db->escape($tbanco);
			$tbrif = $this->datasis->dameval('SELECT TRIM(rif) AS rif FROM tban WHERE cod_banc='.$dbtbanco);
			if(empty($tbrif)){
				$do->error_message_ar['pre_ins']='Favor coloque el RIF del banco';
				return false;
			}else{
				$do->set('rif',$tbrif);
			}
		}

		$this->bacsprv($do);
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$rif    = trim($do->get('rif'));
		$tbanco = $do->get('tbanco');

		if($tbanco=='CAJ' || $tbanco=='FO'){
			$do->set('rif','');
		}elseif(empty($rif)){
			$dbtbanco = $this->db->escape($tbanco);
			$tbrif = $this->datasis->dameval('SELECT TRIM(rif) AS rif FROM tban WHERE cod_banc='.$dbtbanco);
			if(empty($tbrif)){
				$do->error_message_ar['pre_upd']='Favor coloque el RIF del banco';
				return false;
			}else{
				$do->set('rif',$tbrif);
			}
		}

		$this->bacsprv($do);

		return true;
	}

	//******************************************************************
	// Crea el proveedor
	//
	function bacsprv($do){
		$rif     = trim($do->get('rif'));
		$tbanco  = $do->get('tbanco');
		$codbanc = $do->get('codbanc');
		$dbrif   = $this->db->escape($rif);
		$dbtbanco= $this->db->escape($tbanco);

		//Chequea si ya la relacion esta bien
		$ccodprv  = $do->get('codprv');
		if(!empty($ccodprv)){
			$dbccodprv = $this->db->escape($ccodprv);
			$chprv     = $this->datasis->dameval("SELECT (rif=${dbrif}) AS v FROM sprv WHERE proveed=${dbccodprv} LIMIT 1");
			$chprv     = intval($chprv);
			if($chprv>0){
				return true;
			}
		}

		// Si es banco revisa si existe el Proveedor
		if($tbanco!='CAJ' && $tbanco!='FO'){
			if(!empty($rif)){
				$tbrif = $this->datasis->dameval('SELECT TRIM(rif) AS rif FROM tban WHERE cod_banc='.$dbtbanco);
				if(empty($tbrif)){
					$this->db->simple_query("UPDATE tban SET rif=${dbrif} WHERE cod_banc=${dbtbanco}");
				}

				// Busca el Proveedor
				$codprv = $this->datasis->dameval("SELECT proveed FROM sprv WHERE rif=${dbrif} LIMIT 1");
				if(empty($codprv)){
					//Crea el Proveedor
					$grpr     = $this->datasis->dameval('SELECT grupo FROM grpr WHERE gr_desc LIKE "BANCO%"');
					$codprv   = '3B'.$tbanco;
					$dbcodprv = $this->db->escape($codprv);
					$hay      = $this->datasis->dameval("SELECT COUNT(*) AS val FROM sprv WHERE proveed=${dbcodprv}");
					$letras   = array('C','D','E','F','E','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
					$i   = 0;
					$hay = intval($hay);
					while($hay > 0){
						if(isset($letras[$i])){
							$codprv = '3'.$letras[$i].$tbanco;
							$hay = $this->datasis->dameval("SELECT COUNT(*) AS val FROM sprv WHERE proveed='${codprv}'");
							$i++;
						}else{
							break;
						}
					}
					if($hay==0){
						$data = array();
						$data['proveed']  = $codprv;
						$data['rif']      = $rif;
						$data['nombre']   = $do->get('banco');
						$data['nomfis']   = $do->get('banco');
						$data['contacto'] = $do->get('nombre');
						$data['direc1']   = $do->get('dire1');
						$data['direc2']   = $do->get('dire2');
						$data['telefono'] = $do->get('telefono');
						$data['grupo']    = $grpr;
						$data['prefpago'] = 'T';
						$data['reteiva']  = 0.00;
						$data['tipo']     = '5';
						$data['tiva']     = 'N';
						$this->db->insert('sprv',$data);
						$codprv='';
					}

				}
				$do->set('codprv',$codprv);
			}
		}else{
			$do->set('rif', '');
			if($tbanco == 'FO'){
				$data = array();
				$data['proveed']  = $codbanc;
				$data['rif']      = '';

				$data['nombre']   = $do->get('banco');
				$data['nomfis']   = $do->get('banco');
				$data['contacto'] = $do->get('nombre');
				$data['direc1']   = $do->get('dire1');
				$data['direc2']   = $do->get('dire2');
				$data['telefono'] = $do->get('telefono');

				$data['grupo']    = $grpr;
				$data['prefpago'] = 'T';
				$data['reteiva']  = 0.00;
				$data['tipo']     = '5';
				$data['tiva']     = 'N';

				$this->db->insert('sprv',$data);
			}
		}
		return true;
	}

	function _post_insert($do){
		$codigo  = $do->get('codbanc');
		$nombre  = $do->get('banco');
		$numcuent= $do->get('numcuent');
		$codprv  = $do->get('codprv');
		$activo  = $do->get('activo');
		$tbanco  = $do->get('tbanco');
		$tipocta = $do->get('tipocta');
		$cuenta  = $do->get('cuenta');
		$rif     = $do->get('rif');
		logusu('banc',"Banco/Caja ${codigo} CREADO, Nombre: ${nombre}, N.Cuenta: ${numcuent}, Proveed: ${codprv}, Activo: ${activo}, T.Banco: ${tbanco}, T.Cuenta: ${tipocta}, Cuenta: ${cuenta}, Rif: ${rif}");
	}

	function _post_update($do){
		$codigo  = $do->get('codbanc');
		$nombre  = $do->get('banco');
		$numcuent= $do->get('numcuent');
		$codprv  = $do->get('codprv');
		$activo  = $do->get('activo');
		$tbanco  = $do->get('tbanco');
		$tipocta = $do->get('tipocta');
		$cuenta  = $do->get('cuenta');
		$rif     = $do->get('rif');
		logusu('banc',"Banco/Caja ${codigo} MODIFICADO, Nombre: ${nombre}, N.Cuenta: ${numcuent}, Proveed: ${codprv}, Activo: ${activo}, T.Banco: ${tbanco}, T.Cuenta: ${tipocta}, Cuenta: ${cuenta}, Rif: ${rif}");
	}

	function _post_delete($do){
		$codigo  = $do->get('codbanc');
		$nombre  = $do->get('banco');
		$numcuent= $do->get('numcuent');
		$codprv  = $do->get('codprv');
		$activo  = $do->get('activo');
		$tbanco  = $do->get('tbanco');
		$tipocta = $do->get('tipocta');
		$cuenta  = $do->get('cuenta');
		$rif     = $do->get('rif');
		logusu('banc',"Banco/Caja ${codigo} ELIMINADO, Nombre: ${nombre}, N.Cuenta: ${numcuent}, Proveed: ${codprv}, Activo: ${activo}, T.Banco: ${tbanco}, T.Cuenta: ${tipocta}, Cuenta: ${cuenta}, Rif: ${rif}");
	}

	function chexiste($codigo){
		//$codigo=$this->input->post('codbanc');
		$dbcodigo=$this->db->escape($codigo);
		$check=$this->datasis->dameval("SELECT COUNT(*) FROM banc WHERE codbanc=${dbcodigo}");
		if ($check > 0){
			$banco=$this->datasis->dameval("SELECT banco FROM banc WHERE codbanc=${dbcodigo}");
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el banco ${banco}");
			return false;
		}else {
			return true;
		}
	}

	function chiscaja($proveed){
		$tbanco=$this->input->post('tbanco');
		if ($tbanco!='CAJ' && $tbanco!='FO' && strlen(trim($proveed))==0){
			$this->validation->set_message('chiscaja',"El campo '%s' es obligatorio cuando el registro no es una caja");
			return false;
		}else {
			return true;
		}
	}

	function chisidb($gastoidb){
		$dbporcen=$this->input->post('dbporcen');
		if ($dbporcen>0 && strlen(trim($gastoidb))==0){
			$this->validation->set_message('chisidb',"El campo '%s' es obligatorio cuando existe porcentaje de d&eacute;bito");
			return false;
		}else {
			return true;
		}
	}

	function banco_delete($llave) {
		return false;
	}

	function ubanc(){
		$consul=$this->datasis->dameval('SELECT codbanc FROM banc ORDER BY codbanc DESC');
		echo $consul;
	}

	function consulta(){
		$this->rapyd->load('datagrid');
		$fields = $this->db->field_data('banc');
		$url_pk = $this->uri->segment_array();
		$coun=0; $pk=array();
		foreach ($fields as $field){
			if($field->primary_key==1){
				$coun++;
				$pk[]=$field->name;
			}
		}
		$values=array_slice($url_pk,-$coun);
		$claves=array_combine (array_reverse($pk) ,$values );

		$grid = new DataGrid('Movimientos ultimos 30 dias');
		$grid->db->select( array('a.fecha', 'a.tipo_op','a.numero','CONCAT(a.concepto," ",a.concep2) concepto', 'a.monto') );
		$grid->db->from('bmov a');
		$grid->db->where('a.codbanc', $claves['codbanc'] );
		$grid->db->where('a.fecha > SUBDATE(curdate(),90)' );
		$grid->db->orderby('fecha DESC');
		//$grid->db->limit();

		$grid->column('Fecha'    ,'fecha' );
		$grid->column('Tipo'     ,'tipo_op' );
		$grid->column('Numero'   ,'numero');
		$grid->column('Concepto' ,'concepto' );
		//$grid->column("Nombre"  ,"nombre");
		$grid->column('Monto'   ,'<nformat><#monto#></nformat>','align="RIGHT"');
		$grid->build();
		//echo $grid->db->last_query();
		$descrip = $this->datasis->dameval("SELECT CONCAT(banco, '', cuenta) cuenta FROM banc WHERE codbanc=".$this->db->escape($claves['codbanc']));
		$data['content'] = "
		<table width='100%'>
			<tr>
				<td valign='top'>
					<div style='border: 2px outset #EFEFEF;background: #EFEFFF '>".
					$grid->output."
					</div>".
				"</td>
			</tr>
		</table>";
		$data['head']     = script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js').$this->rapyd->get_head();
		$data['title']    = '<h1>Consulta de Banco</h1>';
		$data['subtitle'] = "<div align='center' style='border: 2px outset #EFEFEF;background: #EFEFEF '><a href='javascript:javascript:history.go(-1)'>(".$claves['codbanc'].") ".$descrip."</a></div>";
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Resumen rapido
	function resumen($id, $ano = 0){
		$id  = intval($id);
		$ano = intval($ano);

		$row = $this->datasis->damereg("SELECT codbanc, saldo, activo, YEAR(CURDATE()) anno FROM banc WHERE id=${id}");
		if(empty($row)){
			return false;
		}

		$codbanc  = $row['codbanc'];
		$saldo    = floatval($row['saldo']);
		$activo   = trim($row['activo']);

		if($ano == 0) $ano = intval($row['anno']);

		$mSQL    = "SELECT saldo Inicial, saldo01 Ene, saldo02 Feb, saldo03 Mar, saldo04 Abr, saldo05 May, saldo06 Jun, saldo07 jul, saldo08 Ago, saldo09 Sep, saldo10 Oct, saldo11 Nov, saldo12 Dic  FROM bsal WHERE ano = ${ano} AND codbanc=".$this->db->escape($codbanc);
		$query   = $this->db->query($mSQL);
		$data    = $query->row();
		$salida  = '';
		$salida .= '<table width="90%" border="1" align="center">';
		if($activo == 'S'){
			$salida  .= '<tr><th colspan="2" style="background:#A6FAA6;">Movimientos para el '.$ano.'</th></tr>';
		}else{
			$salida  .= '<tr><th colspan="2" style="background:#F97070;">Movimientos por Mes</th></tr>';
		}
		$total = 0;
		foreach($data as $mes=>$saldo){
			$total += $saldo;
			$salida .= "<tr><td>${mes}</td>";
			if($saldo < 0){
				$salida .= "<td align='right' style='color:red;' title='Saldo: ".nformat($total)."'>".nformat($saldo)."</td>";
			}else{
				$salida .= "<td align='right' title='Saldo: ".nformat($total)."'>".nformat($saldo)."</td>";
			}
			$salida .= "</tr>\n";
		}
		$salida .= "<tr><td>Final</td><td align='right'>".nformat($total)."</td></tr>\n";
		$salida .= "</table>\n";
		$anterior = $ano-1;
		$proximo  = $ano+1;
		$salida  .= '<table width="90%" border="0" align="center" style="border:1px solid; background:#E4E4E4;"><tr>';
		$salida .= '<td align="center"><a href="#" onclick="fresumen('.$id.','.$anterior.')"> '.img('images/arrow_left.png').'</a></td>';
		$salida .= '<td align="center"><a href="#" onclick="crecalban()" >RECALCULAR</a></td>';
		$salida .= '<td align="center"><a href="#" onclick="fresumen('.$id.','.$proximo.')">'.img('images/arrow_right.png').'</a>';
		$salida .= "</td></tr></table>\n";

		echo $salida;
	}
	
	//******************************************************************
	// Resumen rapido divisa
	function resumend($id, $ano = 0){
		$id  = intval($id);
		$ano = intval($ano);
	
		$row = $this->datasis->damereg("SELECT codbanc, saldo,saldod ,activo, YEAR(CURDATE()) anno FROM banc WHERE id=${id}");
		if(empty($row)){
			return false;
		}

		$codbanc  = $row['codbanc'];
		$saldo    = floatval($row['saldo']);
		$saldod   = floatval($row['saldod']);
		$activo   = trim($row['activo']);

		if($ano == 0) $ano = intval($row['anno']);

		$mSQL    = "
		SELECT saldo  Inicial,  saldo01  Ene,  saldo02  Feb,  saldo03  Mar,saldo04  Abr,  saldo05  May,  saldo06  Jun, saldo07  Jul,  saldo08  Ago,  saldo09  Sep,  saldo10  Oct,  saldo11  Nov,  saldo12  Dic,
			   saldod Iniciald, saldod01 Ened, saldod02 Febd, saldod03 Mard, saldod04 Abrd, saldod05 Mayd, saldod06 Jund, saldod07 Juld, saldod08 Agod, saldod09 Sepd, saldod10 Octd, saldod11 Novd, saldod12 Dicd  
		FROM bsal 
		WHERE ano = ${ano} AND codbanc=".$this->db->escape($codbanc);
		$query   = $this->db->query($mSQL);
		$data    = $query->row();


		
		$meses = [
			'Ene' => ['Ened', 'Ene'], 'Feb' => ['Febd', 'Feb'], 'Mar' => ['Mard', 'Mar'],
			'Abr' => ['Abrd', 'Abr'], 'May' => ['Mayd', 'May'], 'Jun' => ['Jund', 'Jun'],
			'Jul' => ['Juld', 'Jul'], 'Ago' => ['Agod', 'Ago'], 'Sep' => ['Sepd', 'Sep'],
			'Oct' => ['Octd', 'Oct'], 'Nov' => ['Novd', 'Nov'], 'Dic' => ['Dicd', 'Dic']
		];

		

		$salida  = '';

		
			
		$salida .= '<table style="font-size:7pt;width:93%;border-collapse:collapse;padding:0px;" border="1" align="center">';
		if($activo == 'S'){
			$salida  .= '<tr><th colspan="2" style="background:#A6FAA6;">Movimientos '.$ano.'</th><th style="background:#0DC50D;">USD</th></tr>';
		}else{
			$salida  .= '<tr><th colspan="2" style="background:#F97070;">Movimientos por Mes</th><th>USD</th></tr>';
		}
		// Inicializa acumuladores
		$total = floatval($data->Inicial);
		$totald = floatval($data->Iniciald);
	
			// Agrega fila para el saldo inicial
			$salida .= "<tr><td>Inicial</td>";
			if ($data->Inicial < 0) {
				$salida .= "<td align='right' style='color:red;'>".nformat($data->Inicial)."</td>";
			} else {
				$salida .= "<td align='right'>".nformat($data->Inicial)."</td>";
			}
			if ($data->Iniciald < 0) {
				$salida .= "<td align='right' style='color:red;'>".nformat($data->Iniciald)."</td>";
			} else {
				$salida .= "<td align='right'>".nformat($data->Iniciald)."</td>";
			}
					// Itera sobre los meses para construir la tabla
			foreach ($meses as $mes => $saldod_mes) {
				$saldo_mes = $data->$mes; // Valor en bolívares
				$saldod_mes_val = $data->{$saldod_mes[0]}; // Valor en dólares

				$total += $saldo_mes;
				$totald += $saldod_mes_val;

				// Construcción de filas de la tabla
				$salida .= "<tr><td>{$saldod_mes[1]}</td>";
				// Columna para bolívares
				if ($saldo_mes < 0) {
					$salida .= "<td align='right' style='color:red;' title='Saldo:".nformat($total)."'>".nformat($saldo_mes)."</td>";
				} else {
					$salida .= "<td align='right' title='Saldo: ".nformat($total)."'>".nformat($saldo_mes)."</td>";
					
				}
				// Columna para dólares
				if ($saldod_mes_val < 0) {
				
					$salida .= "<td align='right' style='color:red;' title='Saldod: ".nformat($totald)."'>".nformat($saldod_mes_val)."</td>";
				} else {
					$salida .= "<td align='right' title='Saldod: ".nformat($totald)."'>".nformat($saldod_mes_val)."</td>";
					
				}
				$salida .= "</tr>\n";
			}
		$salida .= "<tr><td>Final</td><td align='right'>".nformat($total)."</td><td align='right'>".nformat($totald)."</td></tr>\n";
		$salida .= "</table>\n";
		$anterior = $ano-1;
		$proximo  = $ano+1;
		$salida  .= '<table align="center" style="width:93%;border-collapse:collapse;padding:0px;border:1px solid; background:#E4E4E4;"><tr>';
		$salida .= '<td align="center"><a href="#" onclick="fresumen('.$id.','.$anterior.')"> '.img('images/arrow_left.png').'</a></td>';
		$salida .= '<td align="center"><a href="#" onclick="crecalban()" >RECALCULAR</a></td>';
		$salida .= '<td align="center"><a href="#" onclick="fresumen('.$id.','.$proximo.')">'.img('images/arrow_right.png').'</a>';
		$salida .= "</td></tr></table>\n";

		echo $salida;
	}

	//*****************************
	//    RECALCULAR BSAL
	//
	function recalban($id, $ano = 0, $saldo = 0){
		$id      = intval($id);
		$ano     = intval($ano);
		$saldo   = floatval($saldo);
		$codbanc = trim($this->datasis->dameval("SELECT codbanc FROM banc WHERE id=${id}"));
		$mone = trim($this->datasis->dameval("SELECT moneda FROM banc WHERE id=${id}"));

		if(empty($codbanc)){ return false; }
		
		$aanio   = $ano-1;


			if($mone != 'VES'){
					$saldod = $saldo;
					$dbcodmon = $this->db->escape($mone);

					// 1. Buscar primera tasa del año actual
					$tasa = floatval($this->datasis->dameval(
						"SELECT Cambio FROM monecam WHERE moneda = ${dbcodmon} AND YEAR(fecha) = ${ano} ORDER BY fecha ASC LIMIT 1"
					));

					// 2. Si no hay, buscar última tasa del año anterior
					if($tasa <= 0){
						$ano_anterior = $ano - 1;
						$tasa = floatval($this->datasis->dameval(
							"SELECT Cambio FROM monecam WHERE moneda = ${dbcodmon} AND YEAR(fecha) = ${ano_anterior} ORDER BY fecha DESC LIMIT 1"
						));
					}

					// 3. Si sigue sin haber tasa, abortar
					if($tasa <= 0){
						log_message('error', "No se encontró tasa válida para la moneda ${mone} en el año ${ano} ni en el año anterior");
						return false;
					}

					// 4. Aplicar conversión según la moneda
					if($mone == 'USD'){
						$saldo = $saldo * $tasa;  // Dólares → Bolívares
					} elseif($mone == 'COP'){
						$saldo = $saldo / $tasa;  // Pesos → Bolívares
					} else {
						$saldo = $saldo * $tasa;  // Por defecto, multiplicar
					}
						}
		$anoactual = date('Y');
		if($ano>$anoactual || $ano<$anoactual-20){ $ano = $anoactual; }

		$saldo     = floatval($saldo)/100;
		$dbcodbanc = $this->db->escape($codbanc);

		$mSQL = "INSERT IGNORE INTO bsal SET
		codbanc=${dbcodbanc},ano=${ano},
		saldo=0,   saldo01=0, saldo02=0, saldo03=0, saldo04=0,saldo05=0,
		saldo06=0, saldo07=0, saldo08=0, saldo09=0, saldo10=0, saldo11=0, saldo12=0";
		$this->db->query($mSQL);

		//Coloca Saldo Inicial
		if($saldo <> 0){
			$inicial = $saldo;
		}else{
			//$inicial = $this->datasis->bsaldant($codbanc,$ano.'01');
			$aanio   = $ano-1;
			$mSQL    = "SELECT saldo+saldo01+saldo02+saldo03+saldo04+saldo05+saldo06+saldo07+saldo08+saldo09+saldo10+saldo11+saldo12 AS saldo FROM bsal WHERE ano=${aanio} AND codbanc=${dbcodbanc}";
			$inicial = $this->datasis->dameval($mSQL);
			$inicial = floatval($inicial);
		}
		$mSQL = 'UPDATE bsal SET saldo='.$inicial.' WHERE ano='.$ano.' AND codbanc='.$dbcodbanc;
		$this->db->query($mSQL);

		$mSQL = "SELECT
			COALESCE(SUM((MONTH(fecha)= 1)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo01,
			COALESCE(SUM((MONTH(fecha)= 2)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo02,
			COALESCE(SUM((MONTH(fecha)= 3)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo03,
			COALESCE(SUM((MONTH(fecha)= 4)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo04,
			COALESCE(SUM((MONTH(fecha)= 5)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo05,
			COALESCE(SUM((MONTH(fecha)= 6)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo06,
			COALESCE(SUM((MONTH(fecha)= 7)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo07,
			COALESCE(SUM((MONTH(fecha)= 8)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo08,
			COALESCE(SUM((MONTH(fecha)= 9)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo09,
			COALESCE(SUM((MONTH(fecha)=10)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo10,
			COALESCE(SUM((MONTH(fecha)=11)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo11,
			COALESCE(SUM((MONTH(fecha)=12)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo12
			FROM bmov WHERE fecha BETWEEN ${ano}0101 AND ${ano}1231 AND codbanc=${dbcodbanc} AND anulado <> 'S'";
		$query = $this->db->query($mSQL);
		if($query->num_rows() == 1){
			$data = $query->row();
		}else{
			//Coloca todo en 0
			$data = array(
				'saldo01'=>0, 'saldo02'=>0, 'saldo03'=>0, 'saldo04'=>0,
				'saldo05'=>0, 'saldo06'=>0, 'saldo07'=>0, 'saldo08'=>0,
				'saldo09'=>0, 'saldo10'=>0, 'saldo11'=>0, 'saldo12'=>0
			);
		}
		$this->db->where('codbanc', $codbanc);
		$this->db->where('ano'    , $ano);
		$this->db->update('bsal'  , $data);

		//Actualiza Banc
		$mSQL = 'SELECT saldo + saldo01 + saldo02 + saldo03 + saldo04 + saldo05 + saldo06 +
			saldo07 + saldo08 + saldo09 + saldo10 + saldo11 + saldo12
			FROM bsal
			WHERE codbanc='.$dbcodbanc.' AND ano='.$anoactual;
		$saldo = $this->datasis->dameval($mSQL);
		$saldo = floatval($saldo);
		
		$mSQL = 'UPDATE banc SET saldo='.$saldo.' WHERE codbanc='.$dbcodbanc;
		$this->db->query($mSQL);
		
		//**************************************************************
		//Proceso en caso de ser divisa
		//
		$mone = trim($this->datasis->dameval("SELECT moneda FROM banc WHERE id=${id}"));
		
		if($mone!='VES'){
			$id      = intval($id);
			$ano     = intval($ano);
			$saldod   = floatval($saldod);
			//var_dump( $saldo);
			//$saldod   = floatval(0);
			$codbanc = trim($this->datasis->dameval("SELECT codbanc FROM banc WHERE id=${id}"));
			if(empty($codbanc)){ return false; }
	
			$anoactual = date('Y');
			if($ano>$anoactual || $ano<$anoactual-20){ $ano = $anoactual; }
			$saldod     = floatval($saldod)/100;
			//$saldod     = floatval($saldod)/100;
			$dbcodbanc = $this->db->escape($codbanc);
	
			$mSQL = "INSERT IGNORE INTO bsal SET
			codbanc=${dbcodbanc},ano=${ano},
			saldod=0,   saldod01=0, saldod02=0, saldod03=0, saldod04=0,saldod05=0,
			saldod06=0, saldod07=0, saldod08=0, saldod09=0, saldod10=0, saldod11=0, saldod12=0";
			$this->db->query($mSQL);
	
			//Coloca Saldo Inicial
			if($saldod <> 0){
				$inicial = $saldod;
			}else{
				//$inicial = $this->datasis->bsaldant($codbanc,$ano.'01');
				$aanio   = $ano-1;
				$mSQL    = "SELECT saldod+saldod01+saldod02+saldod03+saldod04+saldod05+saldod06+saldod07+saldod08+saldod09+saldod10+saldod11+saldod12 AS saldo FROM bsal WHERE ano=${aanio} AND codbanc=${dbcodbanc}";
				$inicial = $this->datasis->dameval($mSQL);
				$inicial = floatval($inicial);
			}
			$mSQL = 'UPDATE bsal SET saldod='.$inicial.' WHERE ano='.$ano.' AND codbanc='.$dbcodbanc;

			$this->db->query($mSQL);
			
			if($mone!='COP'){
				$mSQL = "SELECT
					COALESCE(SUM((MONTH(fecha)= 1)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod01,
					COALESCE(SUM((MONTH(fecha)= 2)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod02,
					COALESCE(SUM((MONTH(fecha)= 3)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod03,
					COALESCE(SUM((MONTH(fecha)= 4)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod04,
					COALESCE(SUM((MONTH(fecha)= 5)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod05,
					COALESCE(SUM((MONTH(fecha)= 6)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod06,
					COALESCE(SUM((MONTH(fecha)= 7)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod07,
					COALESCE(SUM((MONTH(fecha)= 8)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod08,
					COALESCE(SUM((MONTH(fecha)= 9)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod09,
					COALESCE(SUM((MONTH(fecha)=10)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod10,
					COALESCE(SUM((MONTH(fecha)=11)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod11,
					COALESCE(SUM((MONTH(fecha)=12)*montod*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod12
					FROM bmov WHERE fecha BETWEEN ${ano}0101 AND ${ano}1231 AND codbanc=${dbcodbanc} AND anulado <> 'S'";
			}else{
				$mSQL = "SELECT
					COALESCE(SUM((MONTH(fecha)= 1)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod01,
					COALESCE(SUM((MONTH(fecha)= 2)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod02,
					COALESCE(SUM((MONTH(fecha)= 3)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod03,
					COALESCE(SUM((MONTH(fecha)= 4)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod04,
					COALESCE(SUM((MONTH(fecha)= 5)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod05,
					COALESCE(SUM((MONTH(fecha)= 6)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod06,
					COALESCE(SUM((MONTH(fecha)= 7)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod07,
					COALESCE(SUM((MONTH(fecha)= 8)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod08,
					COALESCE(SUM((MONTH(fecha)= 9)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod09,
					COALESCE(SUM((MONTH(fecha)=10)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod10,
					COALESCE(SUM((MONTH(fecha)=11)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod11,
					COALESCE(SUM((MONTH(fecha)=12)*mdivisa*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldod12
					FROM bmov WHERE fecha BETWEEN ${ano}0101 AND ${ano}1231 AND codbanc=${dbcodbanc} AND anulado <> 'S'";
			}
			$query = $this->db->query($mSQL);
			if($query->num_rows() == 1){
				$data = $query->row();
			}else{
				//Coloca todo en 0
				$data = array(
					'saldod01'=>0, 'saldod02'=>0, 'saldod03'=>0, 'saldod04'=>0,
					'saldod05'=>0, 'saldod06'=>0, 'saldod07'=>0, 'saldod08'=>0,
					'saldod09'=>0, 'saldod10'=>0, 'saldod11'=>0, 'saldod12'=>0
				);
			}
			$this->db->where('codbanc', $codbanc);
			$this->db->where('ano'    , $ano);
			$this->db->update('bsal'  , $data);
	
			//Actualiza Banc
			$mSQL = 'SELECT saldod + saldod01 + saldod02 + saldod03 + saldod04 + saldod05 + saldod06 +
				saldod07 + saldod08 + saldod09 + saldod10 + saldod11 + saldod12
				FROM bsal
				WHERE codbanc='.$dbcodbanc.' AND ano='.$anoactual;
			$saldo = $this->datasis->dameval($mSQL);
			$saldo = floatval($saldo);
			
			$mSQL = 'UPDATE banc SET saldod='.$saldod.' WHERE codbanc='.$dbcodbanc;
			$this->db->query($mSQL);
		}
		//
		//**************************************************************

		
		logusu('banc',"Banco ${codbanc} recalculado al ${ano} saldo ${saldo}");
	}

	function instalar(){
		$campos=$this->db->list_fields('banc');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE banc DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE banc ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE banc ADD UNIQUE INDEX codbanc (codbanc)');
		}
		if(!in_array('rif'    		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN rif VARCHAR(15) NULL DEFAULT NULL COMMENT 'RIF del Banco' AFTER tipocta;");
		if(!in_array('ctasoc' 		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN ctasoc  VARCHAR(2)  NULL DEFAULT NULL COMMENT 'Cuenta Asociada' AFTER rif");
		if(!in_array('formula'		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN formula TEXT        NULL DEFAULT NULL COMMENT 'Cuenta Asociada' AFTER ctasoc");
		if(!in_array('saldod' 		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN saldod   DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod' 		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN saldod   DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('percepcion'	,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN percepcion DECIMAL(18,4) NULL DEFAULT '0.0000'");
		if(!in_array('igtfme' 		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN igtfme DECIMAL(5,2) NOT NULL DEFAULT '0.00'");
		if(!in_array('principal'	,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN principal  CHAR(1)  NOT NULL DEFAULT 'N' COMMENT 'Define si es caja principal (S/N)'");
		if(!in_array('grupob'		,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN grupob  CHAR(6)  NOT NULL DEFAULT 'C'");
		#CAP-Numero entrada de dinero
		if(!in_array('proxnumin'    ,$campos)) $this->db->query("ALTER TABLE banc ADD COLUMN proxnumin VARCHAR(12) NULL DEFAULT NULL COMMENT 'Numero entrada de dinero'");

		$campos=$this->db->list_fields('tban');
		if(!in_array('rif'    ,$campos)) $this->db->query("ALTER TABLE tban ADD COLUMN rif     VARCHAR(15) NULL DEFAULT NULL COMMENT 'RIF del Banco'");
		if(!in_array('igtfme' ,$campos)) $this->db->query("ALTER TABLE tban ADD COLUMN`igtfme` DECIMAL(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT 'Porcentaje IGTF Percibido'");
		
		//**************************************************************
		//Campos dolarizados para bsal
		//
		$campos=$this->db->list_fields('bsal');
		if(!in_array('saldod'    ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod   DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod01'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod01 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod02'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod02 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod03'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod03 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod04'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod04 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod05'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod05 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod06'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod06 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod07'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod07 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod08'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod08 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod09'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod09 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod10'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod10 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod11'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod11 DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('saldod12'  ,$campos)) $this->db->query("ALTER TABLE bsal ADD COLUMN saldod12 DECIMAL(18,4) NULL DEFAULT '0'");
		//
		//**************************************************************
	}
}
