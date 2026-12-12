<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sinvactu extends Controller {
	var $mModulo = 'SINVACTU';
	var $titp    = 'Actualizaciones de maestro de inventario';
	var $tits    = 'Actualizaciones de maestro de inventario';
	var $url     = 'inventario/sinvactu/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('SINVACTU', $ventana=0, $this->titp);
	}

	function index(){
		//$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->instalar();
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
		$grid->wbotonadd(array('id'=>'barc',  'img'=>'images/arrow_down.png',      'alt' => 'Arc.', 'label'=>'Cargar Archivo'));
		if($this->datasis->sidapuede('SINVACTU','MODIFICA%'))
			$grid->wbotonadd(array('id'=>'besp',  'img'=>'images/circuloamarillo.png', 'alt' => 'Esp.', 'label'=>'Esparcir data'));
		$grid->wbotonadd(array('id'=>'bact',  'img'=>'images/engrana.png',  'alt' => 'Act.', 'label'=>'Actualizar Inv.'));
		$grid->wbotonadd(array('id'=>'bund',  'img'=>'images/engrana.png',  'alt' => 'Des.', 'label'=>'Deshacer Ult.Cambio'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'fforma',  'title'=>'Esparcir Data')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SINVACTU', 'JQ');
		$param['otros']       = $this->datasis->otros('SINVACTU', 'JQ');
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
	function bodyscript($grid0){
		$bodyscript = '<script type="text/javascript">
		var scrollPosition = 0;';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= '
		function subtractLight(color, amount){
			let cc = parseInt(color,16) - amount;
			let c = (cc < 0) ? 0 : (cc);
			c = (c.toString(16).length > 1 ) ? c.toString(16) : `0${c.toString(16)}`;
			return c;
		}

		function darken(color, amount){
			color = (color.indexOf("#")>=0) ? color.substring(1,color.length) : color;
			amount = parseInt((255*amount)/100);
			return color = `#${subtractLight(color.substring(0,2), amount)}${subtractLight(color.substring(2,4), amount)}${subtractLight(color.substring(4,6), amount)}`;
		}';

		$bodyscript .= $this->jqdatagrid->bsshow('sinvactu', $ngrid, $this->url);
		$bodyscript .= $this->jqdatagrid->bsadd( 'sinvactu', $ngrid, $this->url);
		$bodyscript .= $this->jqdatagrid->bsdel( 'sinvactu', $ngrid, $this->url);
		$bodyscript .= $this->jqdatagrid->bsedit('sinvactu', $ngrid, $this->url);

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#barc").click(function (){
			window.location.href = "'.site_url('sincro/extimpor/load/S').'";
		});';

		$bodyscript .= '
		$("#bact").click(function(){
			var mprompt =
			{
				state0: {
					html: "<h1>Seguro desea realizar la actualizaci&oacute;n de maestro de inventario?</h1> Si esta actualizando precios solo ser&aacute;n cambiados los productos cuyo precio importado sea mayor al guardado.",
					buttons: {Si: true, No: false},
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'actualizaramayor').'", { }).done(
							function(data){
								try{
									var json = JSON.parse(data);
									if(json.status == "A"){
										jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
										$("#in_me").text(json.msj);
									}else{
										$("#in_me").text(json.msj);
									}
								}catch(e){
									$("#in_me").text("No se puede realizar el cambio");
								}
								$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_me\'></span>",
					focus: 1,
					buttons: { Ok:true }
				}
			};
			$.prompt(mprompt);
		});';

		$bodyscript .= '
		$("#bund").click(function(){
			var mprompt =
			{
				state0: {
					html: "<h1>Seguro desea reversar el &uacute;ltimo cambio?</h1>",
					buttons: {Si: true, No: false},
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'deshacer').'", { }).done(
							function(data){
								try{
									var json = JSON.parse(data);
									if(json.status == "A"){
										jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
										$("#in_me").text(json.msj);
									}else{
										$("#in_me").text(json.msj);
									}
								}catch(e){
									$("#in_me").text("No se puede realizar el cambio");
								}
								$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_me\'></span>",
					focus: 1,
					buttons: { Ok:true }
				}
			};
			$.prompt(mprompt);
		});';

		$bodyscript .= '
		$("#besp").click(function(){
			$.post("'.site_url($this->url.'esparcir').'/", function(data){
				$("#fforma").html(data);
				$("#fforma").dialog("open");
			});
		});';

		$bodyscript .= '
		$("#fforma").dialog({
			autoOpen: false, height: 300, width: 360, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");

					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if(json.status == "A"){
									$("#fforma").html("");
									$("#fforma").dialog("close");
									$("'.$ngrid.'").trigger("reloadGrid",[{current:true}]);
									activacol();
								}else{
									apprise("No realizar la operaci&oacute;n");
								}
							}catch(e){
								$("#fzona").html(r);
								$("#fzona").dialog( "open" );
							}
						}
				})},
				"Cancelar": function(){
					$("#fzona").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#fzona").html("");
			}
		});';

		$bodyscript .= '
		function activacol(){
			$.post("'.site_url($this->url.'activacol').'", { }).done(function(data){
				//try{
					var json = JSON.parse(data);
					$.each(json,function(index, value){
						if(value>0){
							$("'.$ngrid.'").showCol(index);
							$("'.$ngrid.'").showCol("sinv"+index);
						}
					});
				//}catch(e){ }
			});
		}';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid($deployed = false){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
		));

		$mSQL="SELECT
			SUM(LENGTH(TRIM(COALESCE(descrip,''))))  AS descrip,
			SUM(LENGTH(TRIM(COALESCE(clave,''))))    AS clave,
			SUM(LENGTH(TRIM(COALESCE(descrip2,'')))) AS descrip2,
			SUM(LENGTH(TRIM(COALESCE(grupo,''))))    AS grupo,
			SUM(LENGTH(TRIM(COALESCE(codsprv,''))))  AS codsprv,
			SUM(COALESCE(costo,0))   AS costo,   SUM(COALESCE(iva,0))     AS iva,
			SUM(COALESCE(precio1,0)) AS precio1, SUM(COALESCE(precio2,0)) AS precio2, SUM(COALESCE(precio3,0)) AS precio3, SUM(COALESCE(precio4,0)) AS precio4,
			SUM(COALESCE(base1,0))   AS base1,   SUM(COALESCE(base2,0))   AS base2,   SUM(COALESCE(base3,0))   AS base3,   SUM(COALESCE(base4,0))   AS base4,
			SUM(COALESCE(margen1,0)) AS margen1, SUM(COALESCE(margen2,0)) AS margen2, SUM(COALESCE(margen3,0)) AS margen3, SUM(COALESCE(margen4,0)) AS margen4
		FROM sinvactu";
		$rowval = $this->datasis->damerow($mSQL);
		$rowval = array_map('floatval', $rowval);

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ }',
			'editoptions'   => '{'.$grid->autocomplete(site_url('ajax/buscasinvart/N/S'), 'codigo','lcod','').',size:15, maxlength: 15 }'
		));

		$grid->addField('sinvcodigo');
		$grid->label('Inv.C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'hidden'        => 'true'
		));

		$grid->addField('alterno');
		$grid->label('Alterno');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
			'hidden'        => 'true'
		));

		$grid->addField('codsprv');
		$grid->label('Cod.Prov.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
			'hidden'        => ($rowval['codsprv']>0)? 'false' : 'true'
		));

		$grid->addField('sinvgrupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }'
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
			'hidden'        => ($rowval['descrip']>0)? 'false' : 'true'
		));

		$grid->addField('sinvdescrip');
		$grid->label('Inv.Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
		));

		$grid->addField('sinvfechav');
		$grid->label('Ult.Venta');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 55,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }',
		));

		$grid->addField('sinvfechac');
		$grid->label('Ult.Compra');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 55,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }',
		));

		$grid->addField('descrip2');
		$grid->label('Descripci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
			'hidden'        => 'true'
		));

		$grid->addField('clave');
		$grid->label('Clave');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
			'hidden'        => 'true'
		));


		$grid->addField('costo');
		$grid->label('<b style="color:#BA9800">*Costo</b>');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'hidden'        => ($rowval['costo']>0)? 'false' : 'true'
		));

		for($i=1;$i<=4;$i++){
			foreach(array('precio','base','margen') as $uni){
				$ind = $uni.$i;
				$anchopx = (in_array($uni,array('precio','base')))? 120 : 80;

				$tit = ucfirst($uni);
				$grid->addField($ind);
				$grid->label('<b style="color:#BA9800">*'.$tit.' '.$i.'</b>');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => 'false',
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => $anchopx,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
					'hidden'        => ($rowval[$ind]>0)? 'false' : 'true'
				));

				$grid->addField('sinv'.$ind);
				$grid->label('Inv.'.$tit.' '.$i);
				$grid->params(array(
					'search'        => 'true',
					'editable'      => 'false',
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => $anchopx,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
					'hidden'        => ($rowval[$ind]>0)? 'false' : 'true'
				));
			}
		}

		$grid->addField('iva');
		$grid->label('<b style="color:#BA9800">*Iva</b>');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }}',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'hidden'        => ($rowval['iva']>0)? 'false' : 'true'
		));

		$grid->addField('sinviva');
		$grid->label('Inv.Iva');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'hidden'        => ($rowval['iva']>0)? 'false' : 'true'
		));

		$grid->addField('antdescrip2');
		$grid->label('Ant.Descripci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
			'hidden'        => 'true'
		));

		$grid->addField('antiva');
		$grid->label('Ant.Iva');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'hidden'        => 'true'
		));

		$grid->addField('antcosto');
		$grid->label('Ant.Costo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'hidden'        => 'true'
		));

		$grid->addField('antdescrip');
		$grid->label('Ant.Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
			'hidden'        => 'true'
		));

		$grid->addField('antclave');
		$grid->label('Ant.Clave');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
			'hidden'        => 'true'
		));

		$grid->addField('antgrupo');
		$grid->label('Ant.Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
			'hidden'        => 'true'
		));

		for($i=1;$i<=4;$i++){
			$grid->addField('antprecio'.$i);
			$grid->label('Ant.Precio'.$i);
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'false',
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
				'hidden'        => 'true'
			));
		}

		for($i=1;$i<=4;$i++){
			$grid->addField('antbase'.$i);
			$grid->label('Ant.Base'.$i);
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'false',
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
				'hidden'        => 'true'
			));
		}

		for($i=1;$i<=4;$i++){
			$grid->addField('antmargen'.$i);
			$grid->label('Ant.Margen'.$i);
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'false',
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 400,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
				'hidden'        => 'true'
			));
		}

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 50
		));

		$grid->addField('sinvexisten');
		$grid->label('Existencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'formatter'     => "'number'",
			'width'         => 60
		));

		$grid->addField('sinvactivo');
		$grid->label('Activo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 50
		));

		$grid->addField('sinvultimo');
		$grid->label('C.&Uacute;ltimo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		//$grid->setOndblClickRow('');
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete($this->datasis->sidapuede('SINVACTU','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('SINVACTU','BUSQUEDA%'));
		$grid->setRowNum(100);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sinvactuadd, editfunc: sinvactuedit, delfunc: sinvactudel, viewfunc: sinvactushow');

		$grid->setafterInsertRow('
			function(rid, aData, rowe){
				if(aData !== undefined || aData !== null){
					if(aData.status=="P"){
						var iva = 0; var costo=0;
						if(aData.sinviva    !== null){ iva  = Number(aData.sinviva);    }
						if(aData.sinvultimo !== null){ costo= Number(aData.sinvultimo); }

						$(this).jqGrid( "setCell", rid, "status","", {color:"darkgreen"},{title:"Pendiente"});

						var codigo  = aData.sinvcodigo;
						var precio1 = Number(aData.precio1); var sinvprecio1 = Number(aData.sinvprecio1);
						var precio2 = Number(aData.precio2); var sinvprecio2 = Number(aData.sinvprecio2);
						var precio3 = Number(aData.precio3); var sinvprecio3 = Number(aData.sinvprecio3);
						var precio4 = Number(aData.precio4); var sinvprecio4 = Number(aData.sinvprecio4);

						if(codigo == null || codigo == ""){
							$(this).jqGrid("setCell", rid, "codigo","", {color:"#FFFFFF", background:"#FF5454"});
						}else{
							if(precio1 > 0){
								var color ="";
								var vcolor="#FFFFFF";
								if(precio1 > sinvprecio1){
									color = "#5BDB5B";
								}else if(precio1 < sinvprecio1){
									color = "#FF5454";
								}

								if(costo > precio1/(1+(iva/100))){
									vcolor="#FFF518";
								}

								if(color.length>0 && (precio1/sinvprecio1>2 || sinvprecio1/precio1>2)) color = darken(color,50);
								$(this).jqGrid( "setCell", rid, "precio1","", {color:vcolor, background:color});
							}

							if(precio2 > 0){
								var color="";
								var vcolor="#FFFFFF";
								if(precio2 > sinvprecio2){
									color = "#5BDB5B";
								}else if(precio2 < sinvprecio2){
									color = "#FF5454";
								}

								if(costo > precio2/(1+(iva/100))){
									vcolor="#FFF518";
								}

								if(color.length>0 && (precio2/sinvprecio2>2 || sinvprecio2/precio2>2)) color = darken(color,50);
								$(this).jqGrid( "setCell", rid, "precio2","", {color:vcolor, background:color});
							}

							if(precio3 > 0){
								var color="";
								var vcolor="#FFFFFF";
								if(precio3 > sinvprecio3){
									color = "#5BDB5B";
								}else if(precio3 < sinvprecio3){
									color = "#FF5454";
								}

								if(costo > precio3/(1+(iva/100))){
									vcolor="#FFF518";
								}

								if(color.length>0 && (precio3/sinvprecio3>2 || sinvprecio3/precio3>2)) color = darken(color,50);
								$(this).jqGrid( "setCell", rid, "precio3","", {color:vcolor, background:color});
							}

							if(precio4 > 0){
								var color="";
								var vcolor="#FFFFFF";
								if(precio4 > sinvprecio4){
									color = "#5BDB5B";
								}else if(precio4 < sinvprecio4){
									color = "#FF5454";
								}

								if(costo > precio4/(1+(iva/100))){
									vcolor="#FFF518";
								}

								if(color.length>0 && (precio4/sinvprecio4>2 || sinvprecio4/precio4>2)) color = darken(color,50);
								$(this).jqGrid( "setCell", rid, "precio4","", {color:vcolor, background:color});
							}
						}
					}else{
						$(this).jqGrid( "setCell", rid, "status","", {color:"navy"},{title:"Actualizado"});
					}
				}
			}
		');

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

	function esparcir(){
		$this->rapyd->load('dataform');

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvactu WHERE status='P'"));
		if($cana>0){
			$script= '
			$(function(){
				$("#precio").change(function (){
					var valor = $("#precio").val();
					if(valor!=""){
						$("#tr_p1").show();
						$("#tr_p2").show();
						$("#tr_p3").show();
						$("#tr_p4").show();
						$("#tr_p"+valor[1]).hide();
					}
				});

				$("#precio").change();
			});';

			$form = new DataForm($this->url.'esparcir/process');
			$form->script($script);

			$form->precio = new dropdownField('Esparcir', 'precio');
			$form->precio->rule = 'trim|required';
			$form->precio->option('','Seleccionar');
			$form->precio->option('p1','Precio 1');
			$form->precio->option('p2','Precio 2');
			$form->precio->option('p3','Precio 3');
			$form->precio->option('p4','Precio 4');
			$form->precio->option('b1','Base 1');
			$form->precio->option('b2','Base 2');
			$form->precio->option('b3','Base 3');
			$form->precio->option('b4','Base 4');
			$form->precio->style = 'width:166px';
			$form->precio->rule  = 'required|enum[p1,p2,p3,p4,b1,b2,b3,b4]';

			$form->p1 = new checkboxField('Posici&oacute;n 1', 'p1', 'S','N');
			$form->p1->insertValue='N';
			$form->p1->rule='enum[S,N]';
			$form->p1->group = 'Esparcir a:';

			$form->p2 = new checkboxField('Posici&oacute;n 2', 'p2', 'S','N');
			$form->p2->insertValue='N';
			$form->p2->rule='enum[S,N]';
			$form->p2->group = 'Esparcir a:';

			$form->p3 = new checkboxField('Posici&oacute;n 3', 'p3', 'S','N');
			$form->p3->insertValue='N';
			$form->p3->rule='enum[S,N]';
			$form->p3->group = 'Esparcir a:';

			$form->p4 = new checkboxField('Posici&oacute;n 4', 'p4', 'S','N');
			$form->p4->insertValue='N';
			$form->p4->rule='enum[S,N]';
			$form->p4->group = 'Esparcir a:';

			$form->build_form();

			if($form->on_success() && $this->datasis->sidapuede('SINVACTU','MODIFICA%')){
				$pp = $form->precio->newValue;
				$patro = $pp[1];
				$campo = '';
				if($pp[0]=='b'){
					$campo = 'base';
				}elseif($pp[0]=='p'){
					$campo = 'precio';
				}elseif($pp[0]=='m'){
					$campo = 'margen';
				}

				$data=array();
				if($patro != '1' && $form->p1->newValue=='S'){ $data[]="${campo}1=IF(COALESCE(${campo}${patro},0)>0,${campo}${patro},${campo}1)"; }
				if($patro != '2' && $form->p2->newValue=='S'){ $data[]="${campo}2=IF(COALESCE(${campo}${patro},0)>0,${campo}${patro},${campo}2)"; }
				if($patro != '3' && $form->p3->newValue=='S'){ $data[]="${campo}3=IF(COALESCE(${campo}${patro},0)>0,${campo}${patro},${campo}3)"; }
				if($patro != '4' && $form->p4->newValue=='S'){ $data[]="${campo}4=IF(COALESCE(${campo}${patro},0)>0,${campo}${patro},${campo}4)"; }

				$sdata = implode(',',$data);
				$mSQL="UPDATE sinvactu SET ${sdata} WHERE status='P'";
				$ban=$this->db->simple_query($mSQL);
				if($ban){
					logusu('sinvactu',"Esparcio precio ${patro}");
					$rt=array(
							'status' =>'A',
							'mensaje'=>'Realizado',
							'pk'     =>null
						);
				}else{
					$rt=array(
							'status' =>'B',
							'mensaje'=>'No se pudo realizar',
							'pk'     =>null
						);
				}
				echo json_encode($rt);
			}else{
				echo $form->output;
			}
		}else{
			echo 'No ha registro disponibles para el cambio';
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid   = $this->jqdatagrid;
		$fields = array(
			'precio1 AS sinvprecio1', 'precio2  AS sinvprecio2',
			'precio3 AS sinvprecio3', 'precio4  AS sinvprecio4',
			'margen1 AS sinvmargen1', 'margen2  AS sinvmargen2',
			'margen3 AS sinvmargen3', 'margen4  AS sinvmargen4',
			'base1   AS sinvbase1'  , 'base2    AS sinvbase2',
			'base3   AS sinvbase3'  , 'base4    AS sinvbase4',
			'descrip AS sinvdescrip', 'descrip2 AS sinvdescrip2',
			'iva     AS sinviva'    , 'standard AS sinvstandard',
			'grupo   AS sinvgrupo'  , 'fechav   AS sinvfechav',
			'fechac  AS sinvfechac' , 'codigo   AS sinvcodigo',
			'existen AS sinvexisten', 'activo   AS sinvactivo',
			'pond    AS sinvpond'   , 'ultimo   AS sinvultimo'
		);

		$join   = array(array('table'=>'sinv', 'join'=>'sinvactu.codigo=sinv.codigo', 'fields'=>$fields, 'type'=>'left'));
		$mWHERE = $grid->geneSqlWhere('sinvactu', $join);

		$response = $grid->getData('sinvactu', $join, array(), false, $mWHERE);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'edit'){

			$posibles = array('codigo');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					unset($data[$ind]);
				}
			}
			if(count($data)>0){
				$row = $this->datasis->damerow("SELECT status FROM sinvactu WHERE id=${id}");
				if(empty($row)){
					echo 'Registro no encontrado';
					return false;
				}
				if($row['status']!='P'){
					echo 'Solo se pueden modificar los registros pendientes.';
					return false;
				}

				$this->load->library('validation');
				if(isset($data['codigo'])){
					if(!empty($data['codigo'])){
						if(!$this->validation->existesinv($data['codigo'])){
							echo 'Codigo no valido '.$data['codigo'];
							return false;
						}
					}
				}

				$codigo = $data['codigo'];
				$this->db->where('id', $id);
				$this->db->update('sinvactu', $data);
				logusu('sinvactu',"Producto ${codigo} MODIFICADO");
				echo 'Modificado';
			}else{
				echo 'No hay datos para actualizar';
			}

		}
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'sinvactu');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->alterno = new inputField('Alterno','alterno');
		$edit->alterno->rule='';
		$edit->alterno->size =17;
		$edit->alterno->maxlength =15;

		$edit->codsprv = new inputField('Codsprv','codsprv');
		$edit->codsprv->rule='';
		$edit->codsprv->size =17;
		$edit->codsprv->maxlength =15;

		$edit->grupo = new inputField('Grupo','grupo');
		$edit->grupo->rule='';
		$edit->grupo->size =6;
		$edit->grupo->maxlength =4;

		$edit->descrip = new inputField('Descripci&oacute;n','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =47;
		$edit->descrip->maxlength =45;

		/*$edit->descrip2 = new inputField('Descrip2','descrip2');
		$edit->descrip2->rule='';
		$edit->descrip2->size =47;
		$edit->descrip2->maxlength =45;*/

		$edit->clave = new inputField('Clave','clave');
		$edit->clave->rule='';
		$edit->clave->size =10;
		$edit->clave->maxlength =8;

		$edit->costo = new inputField('Costo','costo');
		$edit->costo->rule='numeric';
		$edit->costo->css_class='inputnum';
		$edit->costo->size =15;
		$edit->costo->maxlength =13;

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =8;
		$edit->iva->maxlength =6;

		$edit->precio1 = new inputField('Precio1','precio1');
		$edit->precio1->rule='numeric';
		$edit->precio1->css_class='inputnum';
		$edit->precio1->size =15;
		$edit->precio1->maxlength =13;

		$edit->precio2 = new inputField('Precio2','precio2');
		$edit->precio2->rule='numeric';
		$edit->precio2->css_class='inputnum';
		$edit->precio2->size =15;
		$edit->precio2->maxlength =13;

		$edit->precio3 = new inputField('Precio3','precio3');
		$edit->precio3->rule='numeric';
		$edit->precio3->css_class='inputnum';
		$edit->precio3->size =15;
		$edit->precio3->maxlength =13;

		$edit->precio4 = new inputField('Precio4','precio4');
		$edit->precio4->rule='numeric';
		$edit->precio4->css_class='inputnum';
		$edit->precio4->size =15;
		$edit->precio4->maxlength =13;

		$edit->base1 = new inputField('Base1','base1');
		$edit->base1->rule='numeric';
		$edit->base1->css_class='inputnum';
		$edit->base1->size =15;
		$edit->base1->maxlength =13;

		$edit->base2 = new inputField('Base2','base2');
		$edit->base2->rule='numeric';
		$edit->base2->css_class='inputnum';
		$edit->base2->size =15;
		$edit->base2->maxlength =13;

		$edit->base3 = new inputField('Base3','base3');
		$edit->base3->rule='numeric';
		$edit->base3->css_class='inputnum';
		$edit->base3->size =15;
		$edit->base3->maxlength =13;

		$edit->base4 = new inputField('Base4','base4');
		$edit->base4->rule='numeric';
		$edit->base4->css_class='inputnum';
		$edit->base4->size =15;
		$edit->base4->maxlength =13;

		$edit->margen1 = new inputField('Margen1','margen1');
		$edit->margen1->rule='numeric';
		$edit->margen1->css_class='inputnum';
		$edit->margen1->size =15;
		$edit->margen1->maxlength =13;

		$edit->margen2 = new inputField('Margen2','margen2');
		$edit->margen2->rule='numeric';
		$edit->margen2->css_class='inputnum';
		$edit->margen2->size =15;
		$edit->margen2->maxlength =13;

		$edit->margen3 = new inputField('Margen3','margen3');
		$edit->margen3->rule='numeric';
		$edit->margen3->css_class='inputnum';
		$edit->margen3->size =15;
		$edit->margen3->maxlength =13;

		$edit->margen4 = new inputField('Margen4','margen4');
		$edit->margen4->rule='numeric';
		$edit->margen4->css_class='inputnum';
		$edit->margen4->size =15;
		$edit->margen4->maxlength =13;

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

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='Inhabilitado';
		return false;
	}

	function _pre_update($do){
		$status = $do->get('status');
		if($status!='P'){
			$do->error_message_ar['pre_upd']='Solo se pueden modificar los pendientes';
			return false;
		}

		return true;
	}

	function _pre_delete($do){
		$status = $do->get('status');
		if($status!='P'){
			$do->error_message_ar['pre_del']='Solo puede eliminar los registros pendientes (Que no han sido procesados)';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$codigo = $do->get('codigo');

		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits ${primary} AGREGADO, Codigo: ${codigo}");
	}

	function _post_update($do){
		$codigo = $do->get('codigo');

		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits ${primary} MODIFICADO, Codigo: ${codigo}");
	}

	function _post_delete($do){
		$codigo = $do->get('codigo');

		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits ${primary} ELIMINADO, Codigo: ${codigo}");
	}

	function _respaldo(){
		$ban=$this->db->simple_query("UPDATE sinvactu AS a LEFT JOIN sinv b ON a.codigo = b.codigo
			SET
				a.antdescrip =b.descrip, a.antdescrip2=b.descrip2,
				a.antclave   =b.clave,   a.antcosto   =b.standard,
				a.antgrupo   =b.grupo,   a.antiva     =b.iva,
				a.antprecio1 =b.precio1, a.antmargen1 =b.margen1, a.antbase1   =b.base1,
				a.antprecio2 =b.precio2, a.antmargen2 =b.margen2, a.antbase2   =b.base2,
				a.antprecio3 =b.precio3, a.antmargen3 =b.margen3, a.antbase3   =b.base3,
				a.antprecio4 =b.precio4, a.antmargen4 =b.margen4, a.antbase4   =b.base4
			WHERE a.status='P'");
		return $ban;
	}

	function _deshacer(){
		$ban1=$this->db->simple_query("UPDATE sinv AS a JOIN sinvactu b ON a.codigo = b.codigo
			SET
				a.descrip  =b.antdescrip, a.descrip2 =b.antdescrip2,
				a.clave    =b.antclave,   a.ultimo   =b.antcosto,
				a.grupo    =b.antgrupo,   a.iva      =b.antiva,
				a.precio1  =b.antprecio1, a.margen1  =b.antmargen1, a.base1    =b.antbase1,
				a.precio2  =b.antprecio2, a.margen2  =b.antmargen2, a.base2    =b.antbase2,
				a.precio3  =b.antprecio3, a.margen3  =b.antmargen3, a.base3    =b.antbase3,
				a.precio4  =b.antprecio4, a.margen4  =b.antmargen4, a.base4    =b.antbase4
			WHERE b.status='A'");

		$ban2=$this->db->simple_query("UPDATE sinvactu
			SET status = 'P',
				antdescrip =NULL, antdescrip2=NULL,
				antclave   =NULL, antcosto   =NULL,
				antgrupo   =NULL, antiva     =NULL,
				antprecio1 =NULL, antmargen1 =NULL, antbase1   =NULL,
				antprecio2 =NULL, antmargen2 =NULL, antbase2   =NULL,
				antprecio3 =NULL, antmargen3 =NULL, antbase3   =NULL,
				antprecio4 =NULL, antmargen4 =NULL, antbase4   =NULL
			WHERE status='A'");
		return $ban1 && $ban2;
	}

	function limpiar(){
		$mSQL='DELETE sinvactu FROM sinvactu LEFT JOIN sinv ON sinv.codigo=sinvactu.codigo WHERE sinv.codigo IS NULL AND sinvactu.status=\'P\'';
		$ban=$this->db->simple_query($mSQL);
		$affected=$this->db->affected_rows();
		echo "Fueron eliminados ${affected} registros";
	}

	function _validar(){
		$rt    = array('status'=>'A','msj'=>'');
		$mSQL  = "SELECT a.codigo, COUNT(*) AS cana FROM sinvactu AS a JOIN sinv AS b ON a.codigo=b.codigo WHERE a.status='P' GROUP BY a.codigo HAVING cana>1";
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$rt['status']='B';
			foreach($query->result() as $row){
				if(strlen($rt['msj'])>0) $rt['msj'] .= ', ';
				$rt['msj'] .= 'El producto: '.$row->codigo.' esta repetido ('.$row->cana.')';
			}
		}

		return $rt;
	}

	function actualizaramayor(){
		$rt = $this->_validar();
		if($rt['status']=='A'){
			if($this->_respaldo()==1){
				$affected = 0;
				$this->db->select('b.codigo,a.codsprv,a.sprv,a.id,a.grupo,a.descrip,a.descrip2,a.costo,a.precio1,a.precio2,a.precio3,a.precio4,a.margen1,a.margen2,a.margen3,a.margen4,a.base1,a.base2,a.base3,a.base4,a.antmargen1,a.antmargen2,a.antmargen3,a.antmargen4,a.antcosto,a.iva,a.clave,a.antiva');
				$this->db->from('sinvactu AS a');
				$this->db->join('sinv AS b', 'b.codigo=a.codigo');
				$this->db->where('a.status','P');
				$query = $this->db->get();
				if($query->num_rows()>0){
					foreach($query->result_array() as $row){
						$data     = array();
						$codigo   = $row['codigo'];
						$dbcodigo = $this->db->escape($codigo);
						$standard = 'standard'; $iva='iva';

						//if(!empty($row['descrip'])) { $data[] = 'descrip ='.$this->db->escape($row['descrip']); }
						//if(!empty($row['descrip2'])){ $data[] = 'descrip2='.$this->db->escape($row['descrip2']);}
						if(!empty($row['grupo']))   { $data[] = 'grupo='.$this->db->escape($row['grupo']);      }
						//if(!empty($row['clave']))   { $data[] = 'clave='.$this->db->escape($row['clave']);      }

						if(!empty($row['costo']))   { $standard=floatval($row['costo']); $data[] = 'standard='.$standard; }
						if(!empty($row['iva']  ))   { $iva     =floatval($row['iva'])  ; $data[] = 'iva='.$iva;           }

						for($i=1;$i<=4;$i++){
							$indp = 'precio'.$i; $precio = floatval($row[$indp]);
							$indb = 'base'.$i;   $base   = floatval($row[$indb]);
							$indm = 'margen'.$i; $margen = floatval($row[$indm]);
							if($precio>0){
								$data[] = "precio${i}=IF(COALESCE(precio${i},0)>${precio}, precio${i} ,${precio})";
								$data[] = "base${i}  =IF(COALESCE(precio${i},0)>${precio}, base${i}   ,ROUND(${precio}*100/(100+${iva}),2))";
								$data[] = "margen${i}=IF(COALESCE(precio${i},0)>${precio}, margen${i} ,100-ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',${standard},GREATEST(ultimo,pond))))*100/ROUND(${precio}*100/(100+${iva}),2),2))";
							}elseif($base>0){
								$data[] = "base${i}  =IF(COALESCE(base${i},0)>${base}, base${i}   ,${base})";
								$data[] = "precio${i}=IF(COALESCE(base${i},0)>${base}, precio${i} ,ROUND(${base}*(1+(${iva}/100)),2))";
								$data[] = "margen${i}=IF(COALESCE(base${i},0)>${base}, margen${i} ,100-ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',${standard},GREATEST(ultimo,pond))))*100/${base},2),2))";
							}elseif($margen>0){
								$data[] = "margen${i}=IF(COALESCE(margen${i},0)>${margen}, margen${i} ,${margen})";
								$data[] = "base${i}  =IF(COALESCE(margen${i},0)>${margen}, base${i}   ,ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',${standard},GREATEST(ultimo,pond))))*100/(100-${margen}),2))";
								$data[] = "precio${i}=IF(COALESCE(margen${i},0)>${margen}, precio${i} ,ROUND(ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',${standard},GREATEST(ultimo,pond))))*100/(100-${margen}),2)*(1+(${iva}/100)),2))";
							}
						}

						if(count($data)>0){
							$sset = implode(',',$data);
							$mSQL = "UPDATE sinv SET ${sset} WHERE codigo=${dbcodigo}";
							$ban  = $this->db->simple_query($mSQL);
							$affected += $this->db->affected_rows();
							$this->datasis->sinvredondear($codigo);
							$mSQL = 'UPDATE sinvactu SET status=\'A\', actfecha=NOW() WHERE id='.$row['id'];
							$ban  = $this->db->simple_query($mSQL);

							if(!empty($row['codsprv']) && !empty($row['sprv'])){
								$dbsprv    = $this->db->escape($row['sprv']);
								$dbcodigop = $this->db->escape($row['codsprv']);
								$mSQL = "INSERT IGNORE INTO sinvprov (`proveed`, `codigop`, `codigo` ) VALUES (${dbsprv},${dbcodigop},${dbcodigo})";
								$ban  = $this->db->simple_query($mSQL);
							}
							logusu('sinvactu', "Articulo ${codigo} MODIFICADO");
						}
					}
					$rt['status'] = 'A';
					$rt['msj']    = 'Actualizados: '.$affected;
					echo json_encode($rt);
				}else{
					$rt['status'] = 'B';
					$rt['msj']    = 'No hay registros para actualizar';
					echo json_encode($rt);
				}
			}else{
				$rt['status'] = 'B';
				$rt['msj']    = 'No se pudo realizar el respaldo';
				echo json_encode($rt);
			}
		}else{
			echo json_encode($rt);
		}
	}

	function deshacer(){
		$rt   = array('status'=>'A','msj'=>'');
		$mSQL = "SELECT COUNT(*) AS cana FROM sinvactu WHERE status='A' AND TIMESTAMPDIFF(MINUTE,actfecha,NOW())<60";
		$cana = intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$ban=$this->_deshacer();
			$rt['msj']    = 'Cambio realizado';
		}else{
			$rt['status'] = 'B';
			$rt['msj']    = 'No hay registros para restaurar';
		}

		echo json_encode($rt);
	}

	function activacol(){
		$mSQL="SELECT
			SUM(COALESCE(precio1,0)) AS precio1, SUM(COALESCE(precio2,0)) AS precio2, SUM(COALESCE(precio3,0)) AS precio3, SUM(COALESCE(precio4,0)) AS precio4,
			SUM(COALESCE(base1,0))   AS base1,   SUM(COALESCE(base2,0))   AS base2,   SUM(COALESCE(base3,0))   AS base3,   SUM(COALESCE(base4,0))   AS base4,
			SUM(COALESCE(margen1,0)) AS margen1, SUM(COALESCE(margen2,0)) AS margen2, SUM(COALESCE(margen3,0)) AS margen3, SUM(COALESCE(margen4,0)) AS margen4
		FROM sinvactu";
		$rowval = $this->datasis->damerow($mSQL);
		$rowval = array_map('floatval', $rowval);
		echo json_encode($rowval);
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'328','titulo'=>'Importar data inv.','mensaje'=>'Importar data inventario','panel'=>'REGISTROS','ejecutar'=>'inventario/sinvactu','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
		if (!$this->db->table_exists('sinvactu')){
			$mSQL="CREATE TABLE `sinvactu` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`codigo` VARCHAR(15) NOT NULL DEFAULT '',
				`alterno` VARCHAR(15) NOT NULL DEFAULT '',
				`codsprv` VARCHAR(15) NOT NULL DEFAULT '',
				`status` CHAR(1) NOT NULL DEFAULT 'P' COMMENT 'Pendiente, Actualizado',
				`actfecha` DATETIME NOT NULL,
				`sprv` CHAR(5) NOT NULL DEFAULT '',
				`descrip` VARCHAR(45) NULL DEFAULT NULL,
				`clave` VARCHAR(8) NULL DEFAULT NULL,
				`descrip2` VARCHAR(45) NULL DEFAULT NULL,
				`grupo` VARCHAR(4) NULL DEFAULT NULL,
				`costo` DECIMAL(13,2) UNSIGNED NULL DEFAULT NULL,
				`iva` DECIMAL(6,2) UNSIGNED NULL DEFAULT NULL,
				`precio1` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`precio2` DECIMAL(18,2) NULL DEFAULT NULL,
				`precio3` DECIMAL(18,2) NULL DEFAULT NULL,
				`precio4` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`base1`   DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`base2`   DECIMAL(18,2) NULL DEFAULT NULL,
				`base3`   DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`base4`   DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`margen1` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`margen2` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`margen3` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`margen4` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antdescrip` VARCHAR(45) NULL DEFAULT NULL,
				`antdescrip2` VARCHAR(45) NULL DEFAULT NULL,
				`antclave` VARCHAR(8) NULL DEFAULT NULL,
				`antgrupo` VARCHAR(4) NULL DEFAULT NULL,
				`antcosto` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antiva` DECIMAL(6,2) UNSIGNED NULL DEFAULT NULL,
				`antprecio1` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antprecio2` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antprecio3` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antprecio4` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antbase1` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antbase2` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antbase3` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antbase4` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antmargen1` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antmargen2` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antmargen3` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				`antmargen4` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				INDEX `codigo` (`codigo`),
				INDEX `alterno` (`alterno`),
				INDEX `codsprv` (`codsprv`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		//$campos=$this->db->list_fields('sinvactu');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
