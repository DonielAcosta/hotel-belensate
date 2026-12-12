<?php
class Libroinv extends Controller {
	var $mModulo= 'INVRESU';
	var $titp   = 'Libro de Inventario Entradas/Salidas';
	var $tits   = 'Libro de Inventario Entradas/Salidas';
	var $url    = 'finanzas/libroinv/';

	function Libroinv(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'INVRESU', $ventana=0 );

		$bd   = $this->db->database;
		$sql  = "SELECT COUNT(*) AS cana FROM INFORMATION_SCHEMA.ROUTINES WHERE ROUTINE_SCHEMA = '${bd}' AND ROUTINE_NAME   = 'sp_invresuafix' AND ROUTINE_TYPE   = 'PROCEDURE'";
		$this->dbsp = $this->datasis->dameval($sql);
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'genera', 'img'=>'images/engrana.png', 'alt' => 'Gestionar Libro', 'label'=>'Gestionar Libro'));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita' , 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow'  , 'title'=>'Mostrar registro'),
			array('id'=>'fborra' , 'title'=>'Eliminar registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('INVRESU', 'JQ');
		$param['otros']       = $this->datasis->otros('INVRESU', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function invresuadd() {
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function invresuedit() {
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		};';

		$bodyscript .= '
		function invresudel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				if(confirm(" Seguro desea anular el registro?")){
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						$("#fborra").html(data);
						$("#fborra").dialog( "open" );
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function invresushow() {
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				$.post("'.site_url($this->url.'dataedit/show').'/"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( "open" );
					});
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		};';


		//Wraper de javascript
		$bodyscript .= '
		$(function(){
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = jQuery("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';
		$bodyscript .= '
		$("#genera").click(function(){
			window.open(\''.site_url($this->url.'genelibro').'\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function(){
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/INVRESU').'/\'+res.id+\'/id\'').';
									return true;
								}else{
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					});
				},
				"Cancelar": function(){
					$("#fedita").html("");
					$( this ).dialog("close");
				}
			},
			close: function(){
				$("#fedita").html("");
				allFields.val("").removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fshow").html("");
					$(this).dialog( "close" );
				},
			},
			close: function() {
				$("#fshow").html("");
			}
		});';

		$bodyscript .= '
		$("#fborra").dialog({
			autoOpen: false, height: 300, width: 400, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fborra").html("");
					$("#newapi'.$grid0.'").trigger("reloadGrid");
					$(this).dialog( "close" );
				},
			},
			close: function() {
				$("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('mes');
		$grid->label('A&ntilde;o Mes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }',
			//'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		/*$grid->addField('mes');
		$grid->label('Mes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));*/


		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
		));


		$grid->addField('inicial');
		$grid->label('Cant.Inicial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('minicial');
		$grid->label('Monto inicial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('final');
		$grid->label('Cant.Final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mfinal');
		$grid->label('Monto final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('compras');
		$grid->label('Compras');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('conver');
		$grid->label('Conversiones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('ventas');
		$grid->label('Ventas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('trans');
		$grid->label('Transferencias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('ajuste');
		$grid->label('Ajustes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('fisico');
		$grid->label('F&iacute;sico');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('notas');
		$grid->label('Notas de Entrega');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('consigna');
		$grid->label('Consignaciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('entradas');
		$grid->label('Total Entradas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('salidas');
		$grid->label('Total Salidas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('diff');
		$grid->label('Total Diferencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mcompras');
		$grid->label('Monto Compras');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mconver');
		$grid->label('Monto Conversiones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mventas');
		$grid->label('Monto Ventas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('mtrans');
		$grid->label('Monto Transferencias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('majuste');
		$grid->label('Monto Ajustes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mfisico');
		$grid->label('Monto F&iacute;sico');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('mnotas');
		$grid->label('Monto Notas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mconsigna');
		$grid->label('Monto Consignaciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mentradas');
		$grid->label('Monto T.Entradas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('msalidas');
		$grid->label('Monto T.Salidas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mdiff');
		$grid->label('Monto T.Diferencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('mpventa');
		$grid->label('Monto precio venta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		/*$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));*/


		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('290');
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('INVRESU','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('INVRESU','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('INVRESU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('INVRESU','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: invresuadd,editfunc: invresuedit,delfunc: invresudel, viewfunc: invresushow');
		//$grid->setBarOptions("addfunc: sfacadd, editfunc: sfacedit, delfunc: sfacdel, viewfunc: sfacshow");

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('invresu');
		$response   = $grid->getData('invresu', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = 'mes';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM invresu WHERE mes=".$data['mes']." AND codigo=".$this->db->escape($data['codigo'])  );
				if ( $check == 0 ){
					$this->db->insert('invresu', $data);
					echo 'Registro Agregado';
					logusu('invresu',"Registro ".$data['mes']." ".$data['codigo']." INCLUIDO");
				} else
					echo "Ya existe un registro con ese mes y codigo";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM invresu WHERE id=$id");
			unset($data[$mcodp]);
			$this->db->where("id", $id);
			$this->db->update('invresu', $data);
			logusu('invresu',"Libro de Inventario  ".$nuevo." MODIFICADO");
			echo "$mcodp Modificado";

		} elseif($oper == 'del') {
			//$codigo = $this->datasis->dameval("SELECT $mcodp FROM invresu WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM invresu WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM invresu WHERE id=$id ");
				logusu('invresu',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function dataedit(){
		$this->rapyd->load('dataedit');

		$script="
		$(function(){
			$('#codigo').autocomplete({
				source: function( req, add){
					$.ajax({
						url:  '".site_url('ajax/buscasinv')."',
						type: 'POST',
						dataType: 'json',
						data: 'q='+req.term,
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$('#codigo').val('');
									$('#descrip').val('');
									$('#descrip_val').text('');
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
					$('#codigo').attr('readonly', 'readonly');

					$('#codigo').val(ui.item.codigo);
					$('#descrip').val(ui.item.descrip);
					$('#descrip_val').text(ui.item.descrip);

					setTimeout(function() {  $('#codigo').removeAttr('readonly'); }, 1500);
				}
			})
		});
		";

		$edit = new DataEdit($this->tits, 'invresu');
		$edit->script($script,'create');
		$edit->script($script,'modify');
		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');
		$edit->pre_process( 'insert', '_pre_insert');
		$edit->pre_process( 'update', '_pre_update');
		$edit->pre_process( 'delete', '_pre_delete');

		$edit->mes = new inputField('A&ntilde;o/Mes','mes');
		$edit->mes->rule='max_length[6]||integer';
		$edit->mes->css_class='inputonlynum';
		$edit->mes->insertValue=date('Ym');
		$edit->mes->maxlength =6;
		$edit->mes->size = 8;
		$edit->mes->append('Formato AAAAMM');

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->rule='max_length[15]|existesinv';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descripici&oacute;n','descrip');
		$edit->descrip->rule='max_length[45]';
		$edit->descrip->size =47;
		$edit->descrip->maxlength =45;
		$edit->descrip->type='inputhidden';
		$edit->descrip->in = 'codigo';

		$edit->inicial = new inputField('Cant. Inicial','inicial');
		$edit->inicial->rule='max_length[20]|numeric|required';
		$edit->inicial->css_class='inputnum';
		$edit->inicial->size =22;
		$edit->inicial->insertValue='0';
		$edit->inicial->maxlength =20;

	    $edit->inilabel = new freeField('','','Monto Bs.');
	    $edit->inilabel->in = 'inicial';

		$edit->minicial = new inputField('Monto inicial','minicial');
		$edit->minicial->rule='max_length[20]|numeric|required';
		$edit->minicial->css_class='inputnum';
		$edit->minicial->insertValue='0';
		$edit->minicial->size =22;
		$edit->minicial->maxlength =20;
		$edit->minicial->in = 'inicial';

		$edit->final = new inputField('Cant. Final','final');
		$edit->final->rule='max_length[20]|numeric|required';
		$edit->final->insertValue='0';
		$edit->final->css_class='inputnum';
		$edit->final->size =22;
		$edit->final->maxlength =20;

	    $edit->ini2label = new freeField('','','Monto Bs.');
	    $edit->ini2label->in = 'final';

		$edit->mfinal = new inputField('Monto final','mfinal');
		$edit->mfinal->rule='max_length[20]|numeric|required';
		$edit->mfinal->insertValue='0';
		$edit->mfinal->css_class='inputnum';
		$edit->mfinal->size =22;
		$edit->mfinal->maxlength =20;
		$edit->mfinal->in='final';

		$edit->compras = new inputField('Compras','compras');
		$edit->compras->rule='max_length[20]|numeric';
		$edit->compras->css_class='inputnum';
		$edit->compras->size =22;
		$edit->compras->maxlength =20;
		$edit->compras->group='Detalle';

	    $edit->ini3label = new freeField('','','Monto Bs.');
	    $edit->ini3label->in = 'compras';

		$edit->mcompras = new inputField('Mcompras','mcompras');
		$edit->mcompras->rule='max_length[20]|numeric';
		$edit->mcompras->css_class='inputnum';
		$edit->mcompras->size =22;
		$edit->mcompras->maxlength =20;
		$edit->mcompras->group='Detalle';
		$edit->mcompras->in = 'compras';

		$edit->ventas = new inputField('Cant. Ventas','ventas');
		$edit->ventas->rule='max_length[20]|numeric';
		$edit->ventas->css_class='inputnum';
		$edit->ventas->size =22;
		$edit->ventas->maxlength =20;
		$edit->ventas->group='Detalle';

	    $edit->ini4label = new freeField('','','Monto Bs.');
	    $edit->ini4label->in = 'ventas';

		$edit->mventas = new inputField('Monto de ventas','mventas');
		$edit->mventas->rule='max_length[20]|numeric';
		$edit->mventas->css_class='inputnum';
		$edit->mventas->size =22;
		$edit->mventas->maxlength =20;
		$edit->mventas->group='Detalle';
		$edit->mventas->in = 'ventas';

		$edit->mpventa = new inputField('Monto precio venta','mpventa');
		$edit->mpventa->rule='max_length[20]|numeric';
		$edit->mpventa->css_class='inputnum';
		$edit->mpventa->size =22;
		$edit->mpventa->maxlength =20;
		$edit->mpventa->group='Detalle';

		$edit->trans = new inputField('Cant. Transferencias','trans');
		$edit->trans->rule='max_length[20]|numeric';
		$edit->trans->css_class='inputnum';
		$edit->trans->size =22;
		$edit->trans->maxlength =20;
		$edit->trans->group='Detalle';

	    $edit->ini6label = new freeField('','','Monto Bs.');
	    $edit->ini6label->in = 'trans';

		$edit->mtrans = new inputField('Monto transferencia','mtrans');
		$edit->mtrans->rule='max_length[20]|numeric';
		$edit->mtrans->css_class='inputnum';
		$edit->mtrans->size =22;
		$edit->mtrans->maxlength =20;
		$edit->mtrans->group='Detalle';
		$edit->mtrans->in = 'trans';

		$edit->fisico = new inputField('F&iacute;sico','fisico');
		$edit->fisico->rule='max_length[20]|numeric';
		$edit->fisico->css_class='inputnum';
		$edit->fisico->size =22;
		$edit->fisico->maxlength =20;
		$edit->fisico->group='Detalle';

	    $edit->ini7label = new freeField('','','Monto Bs.');
	    $edit->ini7label->in = 'fisico';

		$edit->mfisico = new inputField('Mfisico','mfisico');
		$edit->mfisico->rule='max_length[20]|numeric';
		$edit->mfisico->css_class='inputnum';
		$edit->mfisico->size =22;
		$edit->mfisico->maxlength =20;
		$edit->mfisico->group='Detalle';
		$edit->mfisico->in = 'fisico';

		$edit->notas = new inputField('Cant. Notas de entrega','notas');
		$edit->notas->rule='max_length[20]|numeric';
		$edit->notas->css_class='inputnum';
		$edit->notas->size =22;
		$edit->notas->maxlength =20;
		$edit->notas->group='Detalle';

	    $edit->ini8label = new freeField('','','Monto Bs.');
	    $edit->ini8label->in = 'notas';

		$edit->mnotas = new inputField('Monto notas','mnotas');
		$edit->mnotas->rule='max_length[20]|numeric';
		$edit->mnotas->css_class='inputnum';
		$edit->mnotas->size =22;
		$edit->mnotas->maxlength =20;
		$edit->mnotas->in = 'notas';
		$edit->mnotas->group='Detalle';

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			echo $edit->output;
		}
	}

	function genelibro(){
		$this->rapyd->load('datafilter','datagrid2','fields');
		$this->rapyd->uri->keep_persistence();

		$filter = new DataFilter('');
		/*
		$select=array('anio', 'MID(mes,-2) AS mmes','mes',
			'SUM(inicial)   AS inicial' ,'SUM(minicial) AS minicial',
			'SUM(entradas)  AS entradas','SUM(mentradas) AS mentradas',
			'SUM(salidas)   AS salidas' ,'SUM(msalidas)  AS msalidas',
			'SUM(diff)      AS diff'    ,'SUM(mdiff)     AS mdiff',
			'SUM(final)     AS final'   ,'SUM(mfinal)    AS mfinal',
			'SUM((diff*mdiff<0)+(minicial<0)+(mentradas<0)+(msalidas<0)+(mfinal<0)+(inicial*minicial<0)+(entradas*mentradas<0)+(salidas*msalidas<0)+(final*mfinal<0)+(mdiff<>0 AND diff=0)+(entradas=0 AND mentradas<>0)+(inicial=0 AND minicial<>0)+(final=0 AND mfinal<>0)+(salidas=0 AND msalidas<>0)) AS ohoo',
			'SUM((diff<>0 AND mdiff=0)+(entradas<>0 AND mentradas=0)+(salidas<>0 AND msalidas=0)+(inicial<>0 AND minicial=0)+(final<>0 AND mfinal=0)) AS moncero',
			'SUM(ROUND(minicial+mentradas-msalidas+mdiff-mfinal,2)) AS fdi'
		);
		*/ 

		$select=array('anio', 'MID(mes,-2) AS mmes','mes',
			'(mes-89) AS a', '(anio-1) AS b',
			'SUM(inicial)   AS inicial' ,'IF(MID(mes,-2)="01", (SELECT SUM(mfinal) FROM invresu WHERE anio = b AND mes = a), IF(MID(mes,-2)>"09" AND anio="2021",SUM(minicial),SUM(minicial))) AS minicial',
			'SUM(entradas)  AS entradas','SUM(mentradas) AS mentradas',
			'SUM(salidas)   AS salidas' ,'SUM(msalidas)  AS msalidas',
			'SUM(diff)      AS diff'    ,'SUM(mdiff)     AS mdiff',
			'SUM(final)     AS final'   ,'SUM(mfinal)    AS mfinal',
			'SUM((diff*mdiff<0)+(minicial<0)+(mentradas<0)+(msalidas<0)+(mfinal<0)+(inicial*minicial<0)+(entradas*mentradas<0)+(salidas*msalidas<0)+(final*mfinal<0)+(mdiff<>0 AND diff=0)+(entradas=0 AND mentradas<>0)+(inicial=0 AND minicial<>0)+(final=0 AND mfinal<>0)+(salidas=0 AND msalidas<>0)) AS ohoo',
			'SUM((diff<>0 AND mdiff=0)+(entradas<>0 AND mentradas=0)+(salidas<>0 AND msalidas=0)+(inicial<>0 AND minicial=0)+(final<>0 AND mfinal=0)) AS moncero',
			'SUM(ROUND(minicial+mentradas-msalidas+mdiff-mfinal,2)) AS fdi'
		);

		$filter->db->select($select);
		$filter->db->from('invresu AS a');
		$filter->db->groupby('mes');

		$datey    = date('Y');
		$estFecha = $this->datasis->dameval('SELECT MAX(fecha) AS fecha FROM costos');
		if(empty($estFecha)){
			$mes   = $datey-1;
			$estMsj= 'No existen estad&iacute;sticas generadas, debe generarse primero para usar este modulo.';
		}else{
			$natey = intval(substr($estFecha,0,4));
			$mes   = ($natey<=$datey)? $natey : $datey;
			$estMsj= 'Por favor tenga en cuenta que este modulo utiliza las estad&iacute;sticas del sistema, por lo tanto los movimientos se podr&aacute;n generar solo hasta el '.dbdate_to_human($estFecha).'.';
		}

		$vertabla = $this->input->post('vertabla');
		if($vertabla!='C') $vertabla='M';
		$filter->container = new containerField('alert',"<b style='color:#E50E0E;'>${estMsj}</b><input type='hidden' name='vertabla' value='${vertabla}' id='_vertabla'>");
		$filter->container->clause='';

		$filter->fecha= new dropdownField('<b id="aniolabel">A&ntilde;o</b>', 'anio');
		$filter->fecha->style    = 'width:100px;';
		$filter->fecha->operator = '=';
		$filter->fecha->clause   = 'where';
		$filter->fecha->insertValue = $mes;
		for($i=$datey; $i>=$datey-10;$i--) $filter->fecha->option($i,$i);

		$filter->usacubo = new checkboxField('No usar informaci&oacute;n del cubo', 'usacubo', 'S','N');
		$filter->usacubo->rule='enum[S,N]';
		$filter->usacubo->insertValue='N';
		$filter->usacubo->clause='';
		$filter->usacubo->operator='';
		$filter->usacubo->in = 'fecha';
		$filter->usacubo->append('No usar informaci&oacute;n del cubo');

		$actionb = 'bobo(\''.site_url($this->url.'calcula').'/\'+$(\'#anio\').val()+\'/\'+($(\'#usacubo\').is(\':checked\')? \'S\':\'N\'));return true;';
		$filter->button('btn_recalculo', 'Generar todo el A&ntilde;o', $actionb, 'BR','show');
		$filter->buttons('search');
		$filter->build();

		$ffecha = $this->input->post('anio');
		if(empty($ffecha)){
			$filter->db->where('anio',$mes);
			$filter->fecha->newValue = $mes;
		}

		function cgal($val,$val2){
			if($val>0 && $val2==0){
				return 'red';
			}if($val==0 && $val2>0){
				return 'darkorange';
			}if($val>0 && $val2>0){
				return 'red';
			}else{
				return 'black';
			}
		}

		function cfal($val){
			if($val!=0){
				return 'DimGray';
			}else{
				return 'black';
			}
		}

		$optabla  = '<input type="radio" name="vertabla" value="M" '.(($vertabla=='M')?'checked':'').'> Ver montos ';
		$optabla .= '<input type="radio" name="vertabla" value="C" '.(($vertabla=='C')?'checked':'').'> Ver cantidades';

		$grid = new DataGrid2('Listado <b style="font-size:1.2em">'.$filter->fecha->newValue.'</b> '.$optabla);
		$grid->use_function('cgal','cfal');
		$grid->table_id = 'tinvresu';
		$grid->per_page = 12;

		$uri2  = anchor('#',img(array('src'=>'images/engrana.png','border'=>'0','alt'=>'Generar'   ,'title'=>'Generar'   ,'height'=>'18')), array('onclick'=>'bobo(\''.site_url($this->url).'/calcula/<#mes#>/\'+($(\'#usacubo\').is(\':checked\')? \'S\':\'N\'));return false;'));
		$uri2 .= '&nbsp;&nbsp;';
		$uri2 .= anchor('#',img(array('src'=>'images/refresh.png','border'=>'0','alt'=>'Recalcular','title'=>'Recalcular','height'=>'18')), array('onclick'=>'foo(\''.site_url($this->url).'/recalcula/<#mes#>/\');return false;'));
		$uri2 .= '&nbsp;&nbsp;';
		$uri2 .= anchor('#',img(array('src'=>'images/ojo.png'    ,'border'=>'0','alt'=>'Consulta'  ,'title'=>'Consultar' ,'height'=>'18')), array('onclick'=>'fconsulta(\'<#mes#>\'); return false;'));

		$grid->column('Acciones',$uri2,'align=\'center\' bgcolor=\'#041C87\' width=\'90\'');
		$grid->column('A&ntilde;o'    ,'anio' ,'align="center"');
		$grid->column('Mes'           ,'<b style="color:<cgal><#ohoo#>|<#moncero#></cgal>"><#mmes#></b>' ,'align="center"');
		$grid->column('<b>Inicial</b>','<b class="montos" style="color:green" ><nformat><#minicial#></nformat></b><b class="cana" style="color:green"><nformat><#inicial#></nformat></b>', 'align=\'right\'');
		$grid->column('Entradas'      ,'<b class="montos" style="color:blue"><nformat><#mentradas#></nformat></b><b class="cana" style="color:blue"><nformat><#entradas#></nformat></b>', 'align=\'right\'');
		$grid->column('Salidas'       ,'<b class="montos" style="color:red"><nformat><#msalidas#></nformat></b><b class="cana" style="color:red"><nformat><#salidas#></nformat></b>'  , 'align=\'right\'');
		$grid->column('Ret./Auto.'    ,'<b class="montos" style="color:orange"><nformat><#mdiff#></nformat></b><b class="cana" style="color:orange"><nformat><#diff#></nformat></b>'  , 'align=\'right\'');
		$grid->column('<b>Final</b>'  ,'<b style="color:<cfal><#fdi#></cfal>" class="montos" title="Diferencia: <#fdi#>"><nformat><#mfinal#></nformat></b><b class="cana"><nformat><#final#></nformat></b>', 'align=\'right\'');
		//$grid->totalizar('anio');
		$grid->build();

		$ggrid =form_open('finanzas/invresu/index/search');
		$ggrid.=form_hidden('fecha', $filter->fecha->newValue);
		$ggrid.=$grid->output;
		$ggrid.=form_close();

		$script ='<script type="text/javascript">
		var lstore=false;
		$(function(){';

		if($this->dbsp){
			$ames   = $filter->fecha->newValue;
			$mfinal = $this->datasis->dameval("SELECT SUM(mfinal) AS val FROM invresu WHERE mes=${ames}12");

			$script.='
			if(typeof(Storage) !== "undefined"){
				lstore=true;
				var lparr;
				if(localStorage.getItem("parr") !== null){
					try{
						lparr = JSON.parse(localStorage.getItem("parr"));
						$("#porcent").val(lparr);
					}catch(e){
						localStorage.setItem("parr","0");
					}
				}
				$("#porcent").keyup(function() { localStorage.setItem("parr",$(this).val()); });
			}
			$("#porcent").focus(function() { $(this).select(); });
			$("#porcent").dblclick(function() { if(!isNaN($("#porcent").val())){ bobo(\''.site_url($this->url).'/spcalcula/'.$filter->fecha->newValue.'/\'+$("#porcent").val()); }});
			$("#aniolabel").dblclick(function() {var mont = prompt("Monto final", "'.$mfinal.'"); if(mont!=null){ $.get("'.site_url($this->url.'milimetrica/'.$ames).'/"+mont, function(data){ if(data.length>0){ alert(data); } $("#df1").submit(); });}});
			';
		}

		$script.='
			$("#anio").change(function() { $("#df1").submit(); });
			$(".inputnum").numeric(".");
			$(":radio[name=\'vertabla\']").change(function() { vistatbl(); });
			vistatbl();

			$("#consulta").dialog({
				autoOpen: false, height: 400, width: 600, modal: true,
				buttons: {
					"Salir": function() {
						$("#consulta").html("");
						$( this ).dialog( "close" );
					}
				},
				close: function() {
					$("#consulta").html("");
				}
			});
		});

		function vistatbl(){
			var vist=$(":radio[name=\'vertabla\']:checked").val();
			if(vist=="M"){
				$(".cana").hide();
				$(".montos").show();
			}else{
				$(".cana").show();
				$(".montos").hide();
			}
			$("#_vertabla").val(vist);
		}

		function foo(url){ ';
		if($this->dbsp){
			$script.='valor=Number($("#porcent").val());';
		}else{
			$script.='valor=0;';
		}
		$script.='
			uurl=url+"/"+valor;
			$.blockUI({
				message: $("#displayBox"),
				css: {
					top:  ($(window).height() - 400) /2 + "px",
					left: ($(window).width() - 400) /2 + "px",
					width: "400px"
				}
			});
			$.get(uurl, function(data) {
				setTimeout($.unblockUI, 2);
				alert(data);
				$("#df1").submit();
				vistatbl();
			});
			return false;
		}

		function bobo(url){
			if(confirm("Al generar de nuevo el libro se perderan los cambios realizados, Seguro desea continuar?")){
				$.blockUI({
					message: $("#displayBox"),
					css: {
						top:  ($(window).height() - 400) /2 + "px",
						left: ($(window).width() - 400) /2 + "px",
						width: "400px"
					}
				});

				$.get(url, function(data){
					setTimeout($.unblockUI, 2);
					alert(data);
					$("#df1").submit();
					vistatbl();
				});
			}
			return false;
		}

		function fconsulta(mes){
			$.post("'.site_url($this->url.'consulta/').'"+\'/\'+mes,
			function(data){
				$("#consulta").html(data);
				$("#consulta").dialog("open");
			})
		};
		</script>';

		$espera  = '<div id="displayBox" style="display:none"><p>Espere.....</p><img src="'.base_url().'images/doggydig.gif" width="131px" height="79px" /></div>';
		$espera .= '<div id="consulta" name="consulta" title="Detalle del Mes"></div>';

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);
		$rlink=anchor_popup('reportes/ver/INOUT/SINV','Emitir Listado',$atts);

		$porcent  = '<div align="center" style="font-size:14pt;">'.$rlink.'</div>';
		if($this->dbsp){
			$porcent .= '<div align=\'right\'>Variaci&oacute;n: ';
			$porcent .= form_input(array('name'=>'porcent','id'=>'porcent','value'=>'0','size'=>'8','style'=>'text-align:right', 'class'=>'inputnum"'));
			$porcent .= '%</div>';
		}

		$data['content'] = $filter->output.$porcent.$ggrid.$espera;
		$data['title']   = heading('Libro de inventario Entradas/Salidas');
		$data['style']   = style('impromptu/default.css');
		$data['style']  .= style('themes/proteo/proteo.css');
		$data['style']  .= '<style type="text/css">#tinvresu tr:hover { background-color: #ffff99; }</style>';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= script('jquery-migrate-min.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= script('plugins/jquery.blockUI.js');
		$data['script'] .= script('jquery-ui.custom.min.js');
		$data['script'] .= script('jquery-impromptu.js');
		$data['script'] .= $script;

		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function consulta($mes){

		$mSQL = '
		SELECT a.mes   AS mes, a.codigo AS codigo, if(isnull(b.descrip),
			CONCAT(a.codigo, "Articulo fusionado"), b.descrip) AS descrip,
			SUM(a.minicial) AS minicial,
			SUM(a.mcompras) AS mcompras,
			SUM(a.mconver)  AS mconver,
			SUM(a.mventas)  AS mventas,
			SUM(a.mtrans)   AS mtrans,
			SUM(a.majuste)  AS majuste,
			SUM(a.mfisico)  AS mfisico,
			SUM(a.mnotas)   AS mnotas,
			SUM(a.mfinal)   AS mfinal,
			SUM(a.minicial*(minicial<0) ) AS ininega,
			SUM(a.mfinal*(mfinal<0) )     AS finnega
 		FROM invresu a LEFT JOIN sinv b ON a.codigo = b.codigo
		WHERE a.mes='.$mes.'
		GROUP BY a.mes';

		$reg = $this->datasis->damereg($mSQL);
		$sale = "<div style='font-size:12pt;font-weight:bold;text-align:center;'>RESUMEN DE MOVIMIENTO DEL ${mes}</div>";

		$sale .= "
		<table align='center' width='95%'>
			<tr>
				<td>Valor Inicial</td><td>&nbsp;</td><td align='right'><b>".nformat($reg['minicial'])."</b></td>
			</tr>
			<tr>
				<td>Compras</td><td align='right'>".nformat($reg['mcompras'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Ventas</td><td align='right'>".nformat($reg['mventas'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Compra-Venta</td><td>&nbsp;</td><td align='right'><b>".nformat($reg['mcompras']-$reg['mventas'])."</b></td>
			</tr>
			<tr>
				<td>Conversiones</td><td align='right'>".nformat($reg['mconver'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Transferencias</td><td align='right'>".nformat($reg['mtrans'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Ajustes de Inventario</td><td align='right'>".nformat($reg['majuste'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Notas de Entrega</td><td align='right'>".nformat($reg['mnotas'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Inventario Fisico</td><td align='right'>".nformat($reg['mfisico'])."</td><td>&nbsp;</td>
			</tr>
			<tr>
				<td>Total Retiros</td><td>&nbsp;</td><td align='right'><b>".nformat($reg['mconver']+$reg['mtrans']-$reg['mnotas']+$reg['mfisico'])."</b></td>
			</tr>
			<tr>
				<td>Valor Final</td><td align='right'>".nformat($reg['mfinal'])."</td><td align='right'><b>".nformat($reg['minicial']+$reg['mcompras']-$reg['mventas']+$reg['mconver']+$reg['mtrans']-$reg['mnotas']+$reg['mfisico']  )."</b></td>
			</tr>
		</table>
		<br>
		<table align='center' width='95%' style='border:1px solid;' cellspacing='2' cellpadding='2'>
			<tr>
				<td>Productos en Negativo</td><td align='right'>".nformat($reg['ininega'])."</td><td>Inicial Ajustado</td><td align='right'><b>".nformat($reg['minicial']-$reg['ininega'])."</b></td>
			</tr>
			<tr>
				<td>Monto Final Negativo</td><td align='right'>".nformat($reg['finnega'])."</td><td>Final Ajustado</td><td align='right'><b>".nformat($reg['mfinal']-$reg['finnega'])."</b></td>
			</tr>
		</table>
		";

		echo $sale;
	}

	function calcula($par,$dcubo='S'){
		$mes = intval($par);
		$aniomes = date('Ym');
		if($mes>190000 && $mes<=$aniomes){
			$this->_calcula($mes,(($dcubo=='S')? true : false));
			$this->_recalcular($mes);
			logusu('invresu','Regenero IN/OUT para el mes '.$mes);
		}elseif($mes>1900 && $mes<=date('Y')){
			$anio = $mes;
			$mfin=12;
			//if($anio==date('Y')){
			//	$mfin=date('n');
			//}else{
			//	$mfin=12;
			//}
			for($i=1;$i<=$mfin;$i++){
				$mes = $anio.str_pad($i, 2, '0', STR_PAD_LEFT);
				$this->_calcula($mes,(($dcubo=='S')? true : false));
			}
			logusu('invresu','Genero IN/OUT para todo el '.$anio);
		}else{
			echo 'Nada que hacer';
			return false;
		}

		echo 'Calculo Concluido';
	}

	function _calcula($mes,$dcubo=false){
		$anio= substr($mes,0,4);
		$fom = $mes.'01';
		$lom = date('Ymd', mktime(0, 0, 0, substr($mes,4,2)+1, 0, $anio));
		$maxcostos = $this->datasis->dameval('SELECT MAX(fecha) AS f FROM costos');
		$maxcostos = intval(preg_replace('/[^0-9]+/','',$maxcostos));

		//Limpia los registros anteriores
		$this->db->query("DELETE FROM invresu WHERE mes=${mes}");

		//Carga desde costos
		$mSQL = "
		INSERT INTO invresu (mes, codigo, descrip, anio, inicial, compras, conver, ventas, trans, ajuste, fisico, notas, consigna, final, minicial, mcompras, mconver, mventas, mtrans, majuste, mfisico, mnotas, mconsigna, mfinal, mpventa,copromedio)
		SELECT
			EXTRACT(YEAR_MONTH FROM a.fecha) AS mes, TRIM(a.codigo) AS codigo, b.descrip, YEAR(a.fecha) AS anio,
			0                                                                     AS inicial,
			SUM(a.cantidad*(a.origen IN ('2C','2D'))*IF(a.origen='2D',-1,1))      AS compras,
			SUM(a.cantidad*(a.origen IN ('6C')))                                  AS conver,
			SUM(-1*a.cantidad*(a.origen IN ('3I','3M','3D')))                     AS ventas,
			0                                                                     AS trans,
			SUM(a.cantidad*(a.origen IN ('5C')))                                  AS ajuste,
			SUM((a.cantidad-a.anteri)*(a.origen IN ('0F','9F')))                  AS fisico,
			SUM(-1*a.cantidad*(a.origen='4N'))                                    AS notas,
			SUM(a.cantidad*(a.origen='5D'))                                       AS consigna,
			0                                                                     AS final,
			0                                                                     AS minicial,
			SUM(a.monto*(a.origen IN ('2C','2D'))*IF(a.origen='2D',-1,1))         AS mcompras,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen IN ('6C')))                  AS mconver,
			SUM(-1*a.cantidad*ABS(a.promedio)*(a.origen IN ('3I','3M','3D')))        AS mventas,
			0                                                                     AS mtrans,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen IN ('5C')))                  AS majuste,
			SUM((a.cantidad-a.anteri)*ABS(a.promedio)*(a.origen IN ('0F','9F')))  AS mfisico,
			SUM(-1*a.cantidad*ABS(a.promedio)*(a.origen='4N'))                       AS mnotas,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen='5D'))                       AS mconsigna,
			0                                                                     AS mfinal,
			SUM(venta)                                                            AS mpventas,
			ROUND(IF(SUM(ABS(a.cantidad))>0,SUM(ABS(a.cantidad)*ABS(a.promedio))/SUM(ABS(a.cantidad)),0),3) AS copromedio
		FROM costos AS a
		LEFT JOIN sinv AS b ON a.codigo=b.codigo
		WHERE a.fecha BETWEEN ${fom} AND ${lom} AND MID(b.tipo,1,1) != 'S'
		GROUP BY a.codigo";
		$this->db->query($mSQL);
		//Fin carga desde costos

		//Calcula las tansferencias a gastos
		$mSQL="SELECT ubica FROM caub WHERE gasto='S' AND ubica<>'INFI'";
		$arr_caub = array();
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$arr_caub[] = $this->db->escape($row->ubica);
		}
		$caubs = implode(',',$arr_caub); //Almacenes de ajuste

		$mSQL="SELECT TRIM(a.codigo) AS codigo,SUM(IF(b.recibe IN (${caubs}),-1,1)*a.cantidad) AS cantidad,
			SUM(IF(b.recibe IN (${caubs}),-1,1)*a.cantidad*COALESCE(ABS(a.costo),0)) AS costo
		FROM itstra AS a
		JOIN stra   AS b ON a.numero=b.numero
		WHERE (b.envia IN (${caubs}) OR b.recibe IN (${caubs}))
		AND b.fecha BETWEEN ${fom} AND ${lom}
		GROUP BY a.codigo";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $this->db->escape($row->codigo);
			$data = array('trans' => $row->cantidad, 'mtrans' => $row->costo);
			$mSQL = $this->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$this->db->simple_query($mSQL);
		}
		//Fin de las transferencias a gastos

		//Calcula las transferencias por inventarios fisicos
		$mSQL="SELECT TRIM(a.codigo) AS codigo,SUM(a.cantidad) AS cantidad, SUM(a.cantidad*COALESCE(ABS(a.costo),0)) AS costo
		FROM itstra AS a
		JOIN stra   AS b ON a.numero=b.numero
		WHERE b.envia = 'INFI'
		AND b.fecha BETWEEN ${fom} AND ${lom}
		GROUP BY a.codigo";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $this->db->escape($row->codigo);
			$data = array('fisico' => $row->cantidad, 'mfisico' => $row->costo);
			$mSQL = $this->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$this->db->simple_query($mSQL);
		}
		//Fin de las transferencias por inventarios fisicos

		//Calcula los costos de las ventas (No siempre estan bien en costos)
		//$mSQL="SELECT a.codigoa, AVG(ABS(a.costo)) AS costo
		//FROM sitems AS a
		//WHERE a.fecha BETWEEN ${fom} AND ${lom} AND tipo_doc<>'X' AND MID(numero,1,1)<>'_'
		//GROUP BY a.codigoa";
		//$query = $this->db->query($mSQL);
		//foreach($query->result() as $row){
		//	$dbcodigo = $this->db->escape($row->codigoa);
		//	$dbcosto  = floatval($row->costo);
		//	$mSQL = "UPDATE invresu SET mventas=ventas*${dbcosto} WHERE mes=${mes} AND codigo=${dbcodigo}";
		//	$this->db->simple_query($mSQL);
		//}
		//Fin del calculo del costo promedio de las ventas

		// Trae saldos Iniciales
		$mesante = $this->datasis->dameval("SELECT mes FROM invresu WHERE mes < ${mes} ORDER BY mes DESC LIMIT 1");
		if(!empty($mesante)){
			// Agrega codigos desde los anteriores
			$mSQL = "INSERT IGNORE INTO
			invresu      (mes,    anio, codigo, descrip, inicial,   compras,   conver,   ventas,   trans,   ajuste,   fisico,   notas,   consigna,  final,   minicial,   mcompras,   mconver,   mventas,   mtrans,   majuste,   mfisico,   mnotas,    mfinal,   mconsigna,   mpventa,   entradas,   salidas,   diff,   mdiff)
			SELECT ${mes} mes, ${anio},TRIM(codigo), '',    0 inicial, 0 compras, 0 conver, 0 ventas, 0 trans, 0 ajuste, 0 fisico, 0 notas, 0 consigna,0 final, 0 minicial, 0 mcompras, 0 mconver, 0 mventas, 0 mtrans, 0 majuste, 0 mfisico, 0 mnotas, 0 mfinal, 0 mconsigna, 0 mpventa, 0 entradas, 0 salidas, 0 diff, 0 mdiff
			FROM invresu WHERE mes=${mesante}";
			$this->db->query($mSQL);
			$afecta = $this->db->affected_rows();

			// Coloca saldos anteriores
			$mSQL = "UPDATE invresu a JOIN  invresu b ON a.codigo=b.codigo AND a.mes=${mes} AND b.mes=${mesante}
			SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0 AND b.mfinal>0";
			$this->db->query($mSQL);

			if($afecta>0){
				$mSQL = "UPDATE invresu AS a JOIN sinv AS b ON a.codigo=b.codigo SET a.descrip=b.descrip WHERE a.mes=${mes}";
				$this->db->query($mSQL);
			}
		}
		//Fin de los saldos iniciales

		//Coloca los saldos finales
		$hoy = date('Ymd');

		if(!$dcubo && $this->_issetolap() && $lom<$hoy){ //Si tiene cubo saca el inv del cubo
			$olap = $this->load->database('olap', true);
			$mSQL = "SELECT
				TRIM(b.codigo) AS codigo, a.salcant, a.saldo, a.promedio
			FROM fact_calcosto AS a
			JOIN dim_producto AS b ON a.fk_dim_producto=b.id
			WHERE a.fk_dim_tiempo=${lom} AND a.salcant>=0";
			$query = $olap->query($mSQL);
		}elseif(substr($lom,0,6) <= substr($maxcostos,0,6)){ //Saca de costos si tiene movimientos

			//Ajuste de costos en las transferencias (Problemas con las transfencias que salen con costos diferentes de un almacen y entra con otro costo en el otro almacen)
			$mSQL = "SELECT
				TRIM(aa.codigo) AS codigo, aa.ubica, aa.origen, MIN(aa.fecha) AS minfecha
			FROM (
				SELECT a.codigo, MAX(a.fecha) fecha, a.ubica,
					(SELECT MAX(costoint.origen) FROM costos AS costoint WHERE a.codigo=costoint.codigo AND MAX(a.fecha)=costoint.fecha AND a.ubica=costoint.ubica) AS origen
				FROM costos AS a
				WHERE a.fecha<=${lom}
				GROUP BY a.codigo,a.ubica
			) AS aa
			JOIN costos AS bb ON aa.codigo = bb.codigo AND aa.fecha=bb.fecha AND aa.origen=bb.origen AND aa.ubica=bb.ubica AND bb.salcant>=0
			GROUP BY bb.codigo, aa.ubica
			HAVING origen IN ('1T','2T')";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$dbffecha  = $this->db->escape($row->minfecha);
				$dbccodigo = $this->db->escape($row->codigo);
				if($row->origen=='1T' || $row->origen=='2T'){
					$sql = "SELECT aa.fecha, aa.codigo, aa.ubica, aa.origen,aa.monto,aa.montoo, aa.saldo, aa.saldoo
					FROM (SELECT
						a.fecha, a.codigo, a.ubica AS ubicao, a.origen, b.ubica ,a.monto AS montoo, b.monto, a.saldo AS saldoo, b.saldo, a.cantidad AS cantidado, b. cantidad,
						(SELECT aa.depo FROM itscst AS aa JOIN scst   AS bb ON aa.control=bb.control WHERE aa.codigo=a.codigo AND bb.recep<=${dbffecha} AND bb.actuali>=bb.fecha AND aa.codigo=${dbccodigo} ORDER BY bb.recep DESC LIMIT 1) AS cdepo
						FROM costos AS a
						JOIN costos AS b ON a.fecha=b.fecha AND a.codigo=b.codigo AND a.origen=b.origen AND a.ubica<>b.ubica AND a.cantidad+b.cantidad=0
						WHERE a.origen='1T'
							AND a.fecha=${dbffecha}  AND a.codigo=${dbccodigo} AND  a.monto+b.monto!=0) AS aa
					WHERE aa.ubica<>aa.cdepo AND aa.cdepo=aa.ubicao";
					$qq = $this->db->query($sql);
					foreach($qq->result() as $rr){
						$fechaa  = $this->db->escape($rr->fecha);
						$codigoo = $this->db->escape($rr->codigo);
						$ubicaa  = $this->db->escape($rr->ubica);
						$origenn = $this->db->escape($rr->origen);

						$montoo  = (-1)*$rr->montoo;
						$saldoo  = (-1)*$rr->saldoo;

						$ssql = "UPDATE costos SET monto=${montoo}, saldo=ROUND(ABS(${montoo}*salcant/cantidad),2), promedio=ROUND(ABS(${montoo}/cantidad),2) WHERE fecha=${fechaa} AND codigo=${codigoo} AND ubica=${ubicaa} AND origen=${origenn}";
						$ban  = $this->db->simple_query($ssql);
					}
				}
			}
			//Fin del ajuste de los costos en las transferencias

			$mSQL = "SELECT
				TRIM(aa.codigo) AS codigo,
				SUM(bb.salcant) AS salcant,
				SUM(bb.salcant*ABS(bb.promedio)) AS saldo,
				SUM(IF(bb.salcant>0,bb.salcant,0)*ABS(bb.promedio))/SUM(IF(bb.salcant>0,bb.salcant,0)) AS promedio
			FROM (
				SELECT a.codigo, MAX(a.fecha) fecha, a.ubica,
					(SELECT MAX(costoint.origen) FROM costos AS costoint WHERE a.codigo=costoint.codigo AND MAX(a.fecha)=costoint.fecha AND a.ubica=costoint.ubica) AS origen
				FROM costos AS a
				WHERE a.fecha<=${lom}
				GROUP BY a.codigo,a.ubica
			) AS aa
			JOIN costos AS bb ON aa.codigo = bb.codigo AND aa.fecha=bb.fecha AND aa.origen=bb.origen AND aa.ubica=bb.ubica AND bb.salcant>=0
			GROUP BY bb.codigo";
			$query = $this->db->query($mSQL);
		}else{ //Los iguala al mes anterior ya que no hay movimientos
			$mSQL = "SELECT
				TRIM(codigo)   AS codigo,
				final          AS salcant,
				mfinal         AS saldo,
				mfinal/final   AS promedio
			FROM invresu WHERE mes=${mesante} AND final>0";
			$query = $this->db->query($mSQL);
		}

		foreach($query->result() as $row){
			$dbcodigo = $this->db->escape($row->codigo);
			$promedio = floatval($row->promedio);

			if($row->salcant>0){
				$saldo = $row->saldo;
			}else{
				$saldo = 0;
			}

			$data = array('final' => $row->salcant, 'mfinal' => $saldo);
			if($promedio>0){
				$data['copromedio'] = $promedio;
			}
			$mSQL = $this->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$this->db->query($mSQL);
			$afecta = $this->db->affected_rows();
			if($afecta==0 && $row->salcant>0){
				$datain = array(
					'mes'      =>$mes,
					'anio'     =>substr($mes,0,4),
					'codigo'   =>$row->codigo,
					'descrip'  =>$this->datasis->dameval("SELECT TRIM(descrip) AS v FROM sinv WHERE codigo=${dbcodigo}"),
					'inicial'  =>0, 'minicial' =>0,
					'compras'  =>0, 'mcompras' =>0,
					'conver'   =>0, 'mconver'  =>0,
					'ventas'   =>0, 'mventas'  =>0,
					'trans'    =>0, 'mtrans'   =>0,
					'ajuste'   =>0, 'majuste'  =>0,
					'fisico'   =>0, 'mfisico'  =>0,
					'notas'    =>0, 'mnotas'   =>0,
					'consigna' =>0, 'mconsigna'=>0,
					'diff'     =>0, 'mdiff'    =>0,
					'entradas' =>0, 'salidas'  =>0,
					'final'    =>$row->salcant,
					'mfinal'   =>$saldo,
					'mpventa'  =>0
				);

				$mSQL = $this->db->insert_string('invresu', $datain);
				$mSQL.= ' ON DUPLICATE KEY UPDATE final='.$row->salcant.', mfinal='.$saldo;
				if($promedio>0){
					$mSQL .= ', copromedio='.$promedio;
				}
				$this->db->query($mSQL);
			}

			$mSQL = "UPDATE invresu SET mtrans=${promedio}*trans WHERE mes=${mes} AND codigo=${dbcodigo} AND trans!=0";
			$this->db->query($mSQL); //Les agrega costos a las transferencias
			$mSQL = "UPDATE invresu SET mfisico=${promedio}*fisico WHERE mes=${mes} AND codigo=${dbcodigo} AND fisico!=0";
			$this->db->query($mSQL); //Les agrega costos a los fisicos
		}
		//Fin de los saldos finales

		//Arregla el costos de las transferencias
		$mSQL = "UPDATE invresu SET mtrans=copromedio*trans WHERE mes=${mes} AND trans!=0 AND mtrans=0 AND copromedio>0";
		$this->db->query($mSQL);
		//Fin del arreglo de costo de las transferencias

		//Arregla el costos de los fisicos
		$mSQL = "UPDATE invresu SET mfisico=copromedio*fisico WHERE mes=${mes} AND fisico!=0 AND mfisico=0 AND copromedio>0";
		$this->db->query($mSQL);
		//Fin del arreglo de costo de los fisicos


		//Casos aislados para calculo de costo de productos que entraron por fisico y nunca se compraron
		$mSQL = "SELECT codigo FROM invresu WHERE
			mfisico=0 AND fisico<>0 AND ajuste=0   AND
			compras=0 AND notas=0   AND consigna=0 AND
			trans=0   AND inicial=0 AND conver=0   AND
			final>0   AND mfinal=0  AND mes=${mes}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $this->db->escape($row->codigo);
			$rowval   = $this->datasis->damerow("SELECT AVG(preca) AS pventa, AVG(costo) AS costo FROM sitems WHERE codigoa=${dbcodigo} AND fecha BETWEEN ${anio}0101 AND ${anio}1231");
			if(!empty($rowval)){
				if($rowval['costo']>0){
					$costo = floatval($rowval['costo']);
				}else{
					$costo = floatval($rowval['pventa']);
				}
				$mSQL = "UPDATE invresu SET mfisico=${costo}*fisico, mfinal=${costo}*final WHERE mes=${mes} AND codigo=${dbcodigo}";
				$this->db->simple_query($mSQL);
			}
		}
		//Fin casos aislados


		//Calcula las entradas y salidas
		$mSQL = "SELECT TRIM(codigo) AS codigo,
			inicial, compras, conver, ventas, trans, ajuste, fisico, notas, consigna, final,
			minicial, mcompras, mconver, mventas, mtrans, majuste, mfisico, mnotas, mconsigna, mfinal, mpventa
		FROM invresu WHERE mes=${mes}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $this->db->escape($row->codigo);
			$entradas=$salidas=$mentradas=$msalidas=0;

			$inicial = round(floatval($row->inicial ),3);  if($inicial !=0){ $minicial = floatval($row->minicial ); }else{ $minicial = 0; }
			$compras = round(floatval($row->compras ),3);  if($compras !=0){ $mcompras = floatval($row->mcompras ); }else{ $mcompras = 0; }
			$conver  = round(floatval($row->conver  ),3);  if($conver  !=0){ $mconver  = floatval($row->mconver  ); }else{ $mconver  = 0; }
			$ventas  = round(floatval($row->ventas  ),3);  if($ventas  !=0){ $mventas  = floatval($row->mventas  ); }else{ $mventas  = 0; }
			$trans   = round(floatval($row->trans   ),3);  if($trans   !=0){ $mtrans   = floatval($row->mtrans   ); }else{ $mtrans   = 0; }
			$ajuste  = round(floatval($row->ajuste  ),3);  if($ajuste  !=0){ $majuste  = floatval($row->majuste  ); }else{ $majuste  = 0; }
			$fisico  = round(floatval($row->fisico  ),3);  if($fisico  !=0){ $mfisico  = floatval($row->mfisico  ); }else{ $mfisico  = 0; }
			$notas   = round(floatval($row->notas   ),3);  if($notas   !=0){ $mnotas   = floatval($row->mnotas   ); }else{ $mnotas   = 0; }
			$consigna= round(floatval($row->consigna),3);  if($consigna!=0){ $mconsigna= floatval($row->mconsigna); }else{ $mconsigna= 0; }
			$final   = round(floatval($row->final   ),3);  if($final    >0){ $mfinal   = floatval($row->mfinal   ); }else{ $mfinal   = 0; }

			$salidas += $notas; $msalidas += $mnotas; //Las notas de entrega siempre son de salida
			if($compras >0){ $entradas += $compras;  $mentradas += abs($mcompras); }else{ $salidas  += abs($compras);  $msalidas  += abs($mcompras); }
			if($conver  >0){ $entradas += $conver;   $mentradas += abs($mconver);  }else{ $salidas  += abs($conver);   $msalidas  += abs($mconver);  }
			if($trans   >0){ $entradas += $trans;    $mentradas += abs($mtrans);   }else{ $salidas  += abs($trans);    $msalidas  += abs($mtrans);   }
			if($ajuste  >0){ $entradas += $ajuste;   $mentradas += abs($majuste);  }else{ $salidas  += abs($ajuste);   $msalidas  += abs($majuste);  }
			if($consigna>0){ $entradas += $consigna; $mentradas += abs($mconsigna);}else{ $salidas  += abs($consigna); $msalidas  += abs($mconsigna);}
			if($ventas  >0){ $salidas  += $ventas;   $msalidas  += abs($mventas);  }else{ $entradas += abs($ventas);   $mentradas += abs($mventas);  }
			
			$cfinal = round($inicial+$entradas-$salidas,3);
			$cmfinal= round($minicial+$mentradas-$msalidas,3);

			$diff  = round($final-$cfinal,3);
			$mdiff = round($mfinal-$cmfinal,3);
			if($diff!=0 && ($diff == $fisico)){
				if($diff >0){ $entradas += $diff;  $mentradas += $mdiff; }else{ $salidas  += abs($diff);  $msalidas  += abs($mdiff); }
				$cfinal = $inicial+$entradas-$salidas;
				$cmfinal= $minicial+$mentradas-$msalidas;

				$diff  = round($final-$cfinal  ,3);
				$mdiff = round($mfinal-$cmfinal,3);
			}


			$data = array(
				'entradas'  => $entradas ,
				'salidas'   => $salidas  ,
				'mentradas' => $mentradas,
				'msalidas'  => $msalidas ,
				'diff'      => $diff     ,
				'mdiff'     => $mdiff
			);

			if($entradas==0 && $salidas==0 && $diff==0){
				$mdiff=0;
				if($minicial==0 && $mes==$anio.'01'){
					$data['mfinal']=$data['final']=0;
				}else{
					$data['mfinal']=$minicial;
				}
				$data['mentradas']= 0;
				$data['msalidas'] = 0;
				$data['mdiff']    = 0;
			}

			if($diff==0 && $mdiff<>0){
				if($mdiff >0 && $entradas>0){
					$mentradas += $mdiff; $mdiff = 0;
					$data['mentradas']= $mentradas;
					$data['mdiff']    = $mdiff;
				}elseif($mdiff<0 && $msalidas > 0 && ($minicial+$mentradas-$msalidas-abs($mdiff))>0){
					$msalidas  += abs($mdiff); $mdiff = 0;
					$data['msalidas'] = $msalidas;
					$data['mdiff']    = $mdiff;
				}
			}

			if($mentradas<0 || $msalidas<0 || ($diff*$mdiff<0) || ($diff==0 && $mdiff<>0)){ //ohoo
				$posibles = array('inicial','compras','ventas','final');
				foreach($posibles as $cobj){
					$promedio = 0;
					$mobj = 'm'.$cobj;
					if($$mobj!=0 && $$cobj!=0){
						$promedio = abs($$mobj/$$cobj);

						$data['mentradas'] = round($promedio*$entradas,2);
						$data['msalidas']  = round($promedio*$salidas ,2);
						$data['mdiff']     = round($promedio*$diff    ,2);

						$data['mfinal']    = $minicial+$data['mentradas']-$data['msalidas']+$data['mdiff'];
						if($final==0 && $data['mfinal']!=0){
							if($diff!=0 && abs($data['mdiff'])>abs($data['mfinal'])){
								$data['mdiff'] += (-1)*$data['mfinal'];
								$data['mfinal'] = 0;
							}elseif($data['mfinal']>0 && $data['msalidas']>0){
								$data['msalidas'] += $data['mfinal'];
								$data['mfinal'] = 0;
							}elseif($data['mfinal']<0 && $data['mentradas']>0){
								$data['mentradas'] += abs($data['mfinal']);
								$data['mfinal'] = 0;
							}elseif($data['mfinal']>0 && $data['mentradas']>$data['mfinal']){
								$data['mentradas'] -= $data['mfinal'];
								$data['mfinal'] = 0;
							}elseif($data['mfinal']<0 && $data['msalidas']>abs($data['mfinal'])){
								$data['msalidas'] -= abs($data['mfinal']);
								$data['mfinal'] = 0;
							}
						}
						if($data['mentradas']>=0  && $data['msalidas']>=0 && ($data['mdiff']*$data['diff']>=0)) break;
					}
				}
			}

			//Ajusta la diferencia por decimas
			if($diff==0 && $data['mdiff']!=0){
				if($data['mdiff']>0 && $data['msalidas']>0){
					$data['msalidas'] += $data['mdiff'];
					$data['mdiff'] = 0;
				}elseif($data['mdiff']<0 && $data['mentradas']>0){
					$data['mentradas'] -= $data['mdiff'];
					$data['mdiff'] = 0;
				}elseif($data['mdiff']>0 && $data['mentradas']>$data['mdiff']){
					$data['mentradas'] -= $data['mdiff'];
					$data['mdiff'] = 0;
				}elseif($data['mdiff']<0 && $data['msalidas']>abs($data['mdiff'])){
					$data['msalidas'] += $data['mdiff'];
					$data['mdiff'] = 0;
				}
			}
			
			
			
			//Fin del ajuste por diferencia de decimas

			$mSQL = $this->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$this->db->query($mSQL);
		}
		//Fin de las entradas y salidas

		$mSQL = "UPDATE invresu SET fecha = LAST_DAY(CONCAT(mes,'01')) WHERE mes=${mes}";
		$this->db->simple_query($mSQL);
		
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201902 AND b.mes=201901 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201903 AND b.mes=201902 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201904 AND b.mes=201903 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201905 AND b.mes=201904 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201906 AND b.mes=201905 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201907 AND b.mes=201906 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201908 AND b.mes=201907 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201909 AND b.mes=201908 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201910 AND b.mes=201909 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201911 AND b.mes=201910 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("UPDATE invresu a JOIN invresu b ON a.codigo=b.codigo AND a.mes=201912 AND b.mes=201911 SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0");
		$this->db->query("update invresu set diff=final-(inicial+entradas-salidas) where mes >=201901");
		
		
	}

	function fix($mes){
		$mSQL = "SELECT
			codigo, IF(diff=0,0,mdiff) AS mdiff, mentradas, msalidas, diff,
			mfinal-(minicial+mentradas-msalidas+mdiff) AS cmdiff
		FROM invresu
		WHERE mfinal<>(minicial+mentradas-msalidas+mdiff) AND mes=${mes}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $this->db->escape($row->codigo);
			$diff     = floatval($row->diff);
			$cmdiff   = floatval($row->cmdiff);
			$mdiff    = floatval($row->mdiff);
			$mentradas= floatval($row->mentradas);
			$msalidas = floatval($row->msalidas);

			if($mdiff*$cmdiff>0 && $mdiff!=0 && $diff!=0){
				$campo = 'mdiff';
			}elseif($cmdiff>0 && $mentradas>0){
				$campo = 'mentradas';
			}elseif($cmdiff<0 && $msalidas>0){
				$campo = 'msalidas';
				$cmdiff= abs($cmdiff);
			}elseif($cmdiff>0 &&  $msalidas>$cmdiff){
				$campo = 'msalidas';
				$cmdiff= (-1)*$cmdiff;
			}elseif($cmdiff<0 &&  $mentradas>abs($cmdiff)){
				$campo = 'mentradas';
			}else{
				//$mSQL = "UPDATE invresu SET mfinal=minicial+mentradas-msalidas, mdiff=0 WHERE mes=${mes} AND `codigo`=${dbcodigo}";
				//$this->db->query($mSQL);
				continue;
			}
			if($diff==0){
				$addupd=",`mdiff`=0";
			}else{
				$addupd='';
			}

			$mSQL = "UPDATE invresu SET `${campo}`=`${campo}`+(${cmdiff}) ${addupd} WHERE `mes`=${mes} AND `codigo`=${dbcodigo}";
			$this->db->query($mSQL);
			//$mSQL = "UPDATE invresu SET mfinal=minicial+mentradas-msalidas+mdiff WHERE mes=${mes} AND `codigo`=${dbcodigo}";
			//$this->db->query($mSQL);
		}
	}

	function _recalcular($mmes){
		$anio  = substr($mmes,0,4);
		$mmes  = intval($mmes);
		$final = intval($anio.'12');

		for($mes=$mmes;$mes<=$final;$mes++){
			$canames = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM invresu WHERE mes = ${mes}");
			$canames = intval($canames);
			if($canames>0){
				$mesante = $this->datasis->dameval("SELECT mes FROM invresu WHERE mes < ${mes} ORDER BY mes DESC LIMIT 1");
				$mesante = intval($mesante);
				if($mesante>0 && $mes>$mmes){

					// Agrega codigos desde los anteriores
					$mSQL = "INSERT IGNORE
					INTO invresu (mes,    anio, codigo, descrip, inicial,   compras,   conver,   ventas,   trans,   ajuste,   fisico,   notas,   consigna,  final,   minicial,   mcompras,   mconver,   mventas,   mtrans,   majuste,   mfisico,   mnotas,    mfinal,   mconsigna,   mpventa,   entradas,   salidas,   diff,   mdiff)
					SELECT ${mes} mes, ${anio}, codigo, '',    0 inicial, 0 compras, 0 conver, 0 ventas, 0 trans, 0 ajuste, 0 fisico, 0 notas, 0 consigna,0 final, 0 minicial, 0 mcompras, 0 mconver, 0 mventas, 0 mtrans, 0 majuste, 0 mfisico, 0 mnotas, 0 mfiscal, 0 mconsigna, 0 mpventa, 0 entradas, 0 salidas, 0 diff, 0 mdiff
					FROM invresu WHERE mes=${mesante}";
					$this->db->query($mSQL);
					$afecta = $this->db->affected_rows();

					// Coloca saldos anteriores
					$mSQL = "UPDATE invresu a JOIN  invresu b ON a.codigo=b.codigo AND a.mes=${mes} AND b.mes=${mesante}
					SET a.inicial=b.final, a.minicial=b.mfinal";
					$this->db->query($mSQL);

					if($afecta>0){
						$mSQL = "UPDATE invresu AS a JOIN sinv AS b ON a.codigo=b.codigo SET a.descrip=b.descrip WHERE a.mes=${mes}";
						$this->db->query($mSQL);
					}
				}

				$mSQL = "UPDATE invresu SET mfinal = minicial+mentradas-msalidas+mdiff WHERE mes=${mes}";
				$this->db->query($mSQL);

				//Revisa si hay desajuste por decimas
				$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM invresu WHERE mfinal<>(minicial+mentradas-msalidas+mdiff) AND mes=${mes}");
				if($cana>0){
					$this->fix($mes);
				}
			}
		}
	}

	function recalcula($mes,$limite=0){
		$mes    = intval($mes);
		$limite = floatval($limite);
		$aactual= date('Y');
		if($mes > ($aactual-10)*100 && $mes < $aactual*100+12){
			$anio = substr($mes,0,4);
			$mmes = substr($mes,-2);
			$msj = 'Recalculo Concluido '.$anio.'-'.$mmes;
			if($this->dbsp){
				$ban = $this->db->simple_query("CALL sp_invresuafix(${mes},${limite})");
				if(!$ban){
					$msj ='Problema en el procedimiento almacenado';
				}
			}
			$this->_recalcular($mes);
			logusu('invresu',"Recalculo para el mes ${mmes}-${anio} ${limite}.");
			echo $msj;
		}
	}

	function spcalcula($par,$limite=0){
		if($this->dbsp && $limite!=0){
			$anio  = intval($par);
			$limite= floatval($limite);
			$msj   = 'Calculo terminado';
			if($anio>1900 && $anio<=date('Y')){
				$mfin=12;
				//if($anio==date('Y')){
				//	$mfin=date('n');
				//}else{
				//	$mfin=12;
				//}

				for($i=1;$i<=$mfin;$i++){
					$mes = $anio.str_pad($i, 2, '0', STR_PAD_LEFT);
					$ban = $this->db->simple_query("CALL sp_invresuafix(${mes},${limite})");
					if(!$ban){ $msj ='Problema en el procedimiento almacenado'; }
					$this->_recalcular($mes);
				}
				echo $msj;
				logusu('invresu','Recalculo IN/OUT para todo el '.$anio);
			}else{
				echo 'Nada que hacer';
				return false;
			}
		}
	}

	function milimetrica($anio,$val){ //Ajuste milimetrico por errores de redondeo
		$anio=intval($anio);
		$val =floatval($val);
		if($anio >= (date('Y')-10) && $val>0){
			$mes = ($anio*100)+12;
			$mfinal = $this->datasis->dameval("SELECT SUM(mfinal) AS val FROM invresu WHERE mes=${mes}");
			$mfinal = floatval($mfinal);
			$diff   = round($val-$mfinal,2);
			if($mfinal>0 && abs($diff)<($mfinal*0.01) && $diff!=0){
				if($diff>0){
					$mSQL="SELECT mes, codigo, mentradas, msalidas,mdiff FROM invresu WHERE mentradas>0 AND mentradas<>msalidas AND mfinal>0 AND mes=${mes} AND (minicial+(mentradas+${diff})-msalidas+mdiff)   > 0 ORDER BY mentradas DESC LIMIT 1";
				}else{
					$mSQL="SELECT mes, codigo, mentradas, msalidas,mdiff FROM invresu WHERE msalidas>0  AND mentradas<>msalidas AND mfinal>0 AND mes=${mes} AND (minicial+mentradas-(msalidas-(${diff}))+mdiff) > 0 ORDER BY msalidas  DESC LIMIT 1";
				}
				$query = $this->db->query($mSQL);
				$cana  = $query->num_rows();
				if($cana > 0){
					$diff=$diff/$cana;
					foreach($query->result() as $row){
						$mmes     = intval($row->mes);
						$dbcodigo = $this->db->escape($row->codigo);
						if($diff>0){
							$sql="UPDATE invresu SET mentradas=mentradas+${diff} WHERE codigo=${dbcodigo} AND mes=${mmes}";
						}else{
							$sql="UPDATE invresu SET msalidas=msalidas-(${diff}) WHERE codigo=${dbcodigo} AND mes=${mmes}";
						}
						$this->db->simple_query($sql);
						$afecta = $this->db->affected_rows();
						if($afecta>0){
							$this->db->simple_query("UPDATE invresu SET mfinal=minicial+mentradas-msalidas+mdiff WHERE codigo=${dbcodigo} AND mes=${mmes}");
							if($mmes<$mes){
								$this->_recalcular($mmes);
							}
						}
					}
				}else{
					echo 'No se puede ajustar';
				}
			}
		}
	}

	function fusiones(){
		$i = 0;
		$sql = "SELECT DISTINCT TRIM(a.codigo) AS codigo FROM invresu AS a LEFT JOIN sinv AS b ON a.codigo=b.codigo WHERE b.codigo IS NULL";
		$qq  = $this->db->query($sql);
		if($qq->num_rows()>0){
			foreach($qq->result() as $rr){
				$mviejo   = $this->db->escape($rr->codigo);
				$consul   = "SELECT nuevo FROM sinvfusion WHERE anterior=? ORDER BY fecha LIMIT 1";
				$mmcodigo = $this->datasis->dameval($consul,array($rr->codigo));
				$mmcodigo = trim($mmcodigo);

				if(!empty($mmcodigo)){
					$mcodigo = $this->db->escape($mmcodigo);

					$mSQL = "SELECT mes, codigo, inicial, compras, conver, ventas,
						trans, ajuste, fisico, notas, final, minicial,
						mcompras, mconver, mventas, mtrans, majuste, mfisico,
						mnotas, mfinal, mpventa, entradas, salidas, mentradas,
						msalidas, consigna, mconsigna, diff, mdiff, copromedio, anio, fecha
					FROM invresu WHERE codigo=${mviejo}";
					$query = $this->db->query($mSQL);
					if($query->num_rows()>0){
						$data=array();
						foreach($query->result() as $row){
							$datain = array(
								'inicial'  =>$row->inicial , 'minicial' =>$row->minicial ,
								'compras'  =>$row->compras , 'mcompras' =>$row->mcompras ,
								'conver'   =>$row->conver  , 'mconver'  =>$row->mconver  ,
								'ventas'   =>$row->ventas  , 'mventas'  =>$row->mventas  ,
								'trans'    =>$row->trans   , 'mtrans'   =>$row->mtrans   ,
								'ajuste'   =>$row->ajuste  , 'majuste'  =>$row->majuste  ,
								'fisico'   =>$row->fisico  , 'mfisico'  =>$row->mfisico  ,
								'notas'    =>$row->notas   , 'mnotas'   =>$row->mnotas   ,
								'consigna' =>$row->consigna, 'mconsigna'=>$row->mconsigna,
								'diff'     =>$row->diff    , 'mdiff'    =>$row->mdiff    ,
								'entradas' =>$row->entradas, 'salidas'  =>$row->salidas  ,
								'final'    =>$row->final   , 'mfinal'   =>$row->mfinal   ,
								'mpventa'  =>$row->mpventa
							);

							$dupli = array();
							foreach($datain as $col=>$dat){
								$dat     = floatval($dat);
								$dupli[] = "${col}=${col}+${dat}";
							}
							$str_dupli = implode(', ',$dupli);

							$datain['mes']     = $row->mes;
							$datain['anio']    = substr($row->mes,0,4);
							$datain['codigo']  = $mmcodigo;
							$datain['fecha']   = $row->fecha;
							$datain['descrip'] = $this->datasis->dameval("SELECT TRIM(descrip) AS v FROM sinv WHERE codigo=${mcodigo}");

							$mSQL = $this->db->insert_string('invresu', $datain);
							$mSQL.= ' ON DUPLICATE KEY UPDATE '.$str_dupli;
							$this->db->query($mSQL);
						}
						$i++;
					}

					$mSQL = "DELETE FROM invresu WHERE codigo=${mviejo}";
					$this->db->query($mSQL);
				}
			}
		}
		echo "Productos arreglados: ${i}";
	}

	function _issetolap(){
		include(APPPATH.'config/database'.EXT);
		return false; //isset($db['olap']);
	}

	function _pre_insert($do){
		return true;
	}

	function _pre_update($do){
		return true;
	}

	function _pre_delete($do){
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu('invresu',"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu('invresu',"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu('invresu',"Elimino $this->tits $primary ");
	}

	function instalar(){
		$campos=$this->db->list_fields('invresu');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE invresu DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE `invresu` ADD UNIQUE INDEX `mes_codigo` (`mes`, `codigo`);');
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('conver',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN conver  DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "CONVERSIONES" AFTER compras');
		}

		if(!in_array('mconver',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mconver DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "CONVERSIONES" AFTER mcompras');
		}

		if(!in_array('ajuste',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN ajuste  DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "AJUSTES DE INVENTARIO" AFTER trans');
		}

		if(!in_array('majuste',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN majuste DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "AJUSTES DE INVENTARIO" AFTER mtrans ');
		}

		if(!in_array('entradas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN entradas  DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "ENTRADAS TOTALES DE INVENTARIO"');
		}

		if(!in_array('salidas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN salidas DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "SALIDAS TOTALES DE INVENTARIO"');
		}

		if(!in_array('mentradas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mentradas DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO ENTRADAS"');
		}

		if(!in_array('msalidas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN msalidas DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO SALIDAS"');
		}

		if(!in_array('consigna',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN consigna DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "CONSIGNACIONE DE INVENTARIO"');
		}

		if(!in_array('mconsigna',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mconsigna DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO CONSIGNACIONES DE INVENTARIO"');
		}

		if(!in_array('diff',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN diff DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "DIFERENCIA"');
		}

		if(!in_array('mdiff',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mdiff DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO DIFERENCIA"');
		}

		if(!in_array('copromedio',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `copromedio` DECIMAL(20,3) NULL DEFAULT "0.000" COMMENT "COSTO PROMEDIO CALCULADO DE COSTOS" AFTER `mdiff`');
		}

		if(!in_array('anio',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `anio` INT(6) NULL DEFAULT NULL, ADD INDEX `anio` (`anio`)');
			$this->db->simple_query('UPDATE invresu SET anio = MID(mes,1,4)');
		}

		if(!in_array('utarget',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `utarget` CHAR(1) NULL DEFAULT NULL AFTER `anio`');
		}

		if(!in_array('fecha',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `fecha` DATE NULL DEFAULT NULL AFTER `anio`');
			$this->db->simple_query('ALTER TABLE `invresu` ADD INDEX `fecha` (`fecha`)');
			$this->db->simple_query('UPDATE invresu SET fecha = LAST_DAY(CONCAT(mes,\'01\'))');
		}

	}
}
