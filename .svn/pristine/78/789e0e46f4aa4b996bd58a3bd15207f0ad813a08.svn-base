<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sinvprec extends Controller {
	var $mModulo = 'SINVPREC';
	var $titp    = 'CAMBIO DE PRECIOS';
	var $tits    = 'CAMBIO DE PRECIOS';
	var $url     = 'inventario/sinvprec/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SINVPREC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'334','titulo'=>'Cambio de Precios','mensaje'=>'Cambio de Precios','panel'=>'REGISTROS','ejecutar'=>'inventario/sinvprec','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){
		$this->instalar();
		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'biniciar',  'img'=>'images/engrana.png','alt' => 'Iniciae en limpio',    'label'=>'Iniciar en Limpio'));
		$grid->wbotonadd(array('id'=>'bcargar',   'img'=>'images/engrana.png','alt' => 'Cargar de Excel',      'label'=>'Cargar de Excel'));
		$grid->wbotonadd(array('id'=>'bcalcula',  'img'=>'images/engrana.png','alt' => 'Calcular',             'label'=>'Calcular Precios'));
		$grid->wbotonadd(array('id'=>'bactua',    'img'=>'images/engrana.png','alt' => 'Actualizar Inventario','label'=>'Actualizar Inventario'));
		
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SINVPREC', 'JQ');
		$param['otros']       = $this->datasis->otros('SINVPREC', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('sinvprec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sinvprec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sinvprec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sinvprec', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		// Cargar de Excel
		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('inventario/sinvprec/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

/*
		$bodyscript .= '
		$("#bcargar2").click( function(){
			window.open(\''.site_url('inventario/sinvprec/cargar2').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';
*/

		// Cambiar iniciar
		$bodyscript .= '
		$("#biniciar").click( function(){
			$.prompt( "<h1>Iniciar el archivo con los precios del inventario:</h1>", {
				buttons: { Iniciar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/sinvprec/inicia').'",
							complete: function(){ sede_precios();  }
						});
					}
				}
			});
		});
		';

		// Recalcular Precios
		$bodyscript .= '
		$("#bcalcula").click( function(){
			$.prompt( "<h1>Recalcular los precios segun los nuevos costos:</h1><br/>", {
				buttons: { Calcular: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.post( "'.site_url('inventario/sinvprec/calcula').'", 
							function( data ) {
								alert("Inicializacion Finalizado "+data);
						});
					}
				}
			});
		});
		';

		$mSQL = 'SELECT sucursal, sucursal sede FROM sucu WHERE tipo="R"';
		$sucu = $this->datasis->llenaopciones($mSQL, true, 'msucu');
		$sucu = str_replace('"',"'",$sucu);

		$bodyscript .= '
		$("#bactua").click( function(){
			$.prompt( "<h1>Actualizar Precios en las sedes:</h1><br/><table><tr><td>Proveedor:</td><td><div id=\'tono\'><input type=\'text\' name=\'mproveed\' value=\'\' id=\'mproveed\' class=\'input\' size=\'20\' autocomplete=\'off\' /></td></tr><tr><td>Nombre: </td><td><div id=\'mnombrec\'></div></td></tr><tr><td>Sucursal/Sede:</td><td>'.$sucu.'</td></tr></table>", {
				buttons: { Actualizar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v){
						$.blockUI({message: "<h1>Enviando Inventario</h1><img src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post( "'.site_url('inventario/sinvprec/actua').'",{ proveed:f.mproveed, sucu:f.msucu})
							.done(function( data ){
								$.unblockUI();
								alert("Actualizacion Finalizada "+data);
						});
					}
				}
			});
			$("#mproveed").autocomplete({
				appendTo: "#tono",	delay: 600, autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",dataType: "json",
						data: {"q":req.term, "solo":"C"},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#mnombrec").text("");
									$("#mid").val("");
								}else{
									$.each(data,function(i,val){sugiere.push(val);});
								}
								add(sugiere);
							}
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					var tdirec;
					$("#cod_prv").attr("readonly", "readonly");
					$("#mnombrec").text(ui.item.nombre);
					$("#mid").val(ui.item.id);
					setTimeout(function(){  $("#cod_prv").removeAttr("readonly"); }, 1500);
				}
			});
		});
		';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	// Inicia el archivo sinvprec
	function inicia(){
		$this->db->query('TRUNCATE sinvprec');
		$mSQL = "
		INSERT INTO sinvprec (proveed,codigo, descrip, fecha, ultimo, base1, base2, base3, base4, oultimo, obase1,obase2,obase3,obase4, omargen1, omargen2, omargen3, omargen4,moneda,escala1,escala2,escala3,pescala1,pescala2,pescala3,fdesde,fhasta) 
		SELECT
			prov1, 
			codigo, 
			descrip, 
			now() fecha, 
			0 ultimo, 
			IF(moneda='VES',COALESCE(base1,0),COALESCE(based1,0)) base1, 
			IF(moneda='VES',COALESCE(base2,0),COALESCE(based2,0)) base2, 
			IF(moneda='VES',COALESCE(base3,0),COALESCE(based3,0)) base3, 
			IF(moneda='VES',COALESCE(base4,0),COALESCE(based4,0)) base4, 
			IF(moneda='VES',COALESCE(if(formcal='S', standard, ultimo),0),COALESCE(if(formcal='S', standardd, ultimod),0)) ultimo, 
			IF(moneda='VES',COALESCE(base1,0),COALESCE(based1,0)) base1, 
			IF(moneda='VES',COALESCE(base2,0),COALESCE(based2,0)) base2, 
			IF(moneda='VES',COALESCE(base3,0),COALESCE(based3,0)) base3, 
			IF(moneda='VES',COALESCE(base4,0),COALESCE(based4,0)) base4,  
			COALESCE(margen1,0) margen1,
			COALESCE(margen2,0) margen2,
			COALESCE(margen3,0) margen3,
			COALESCE(margen4,0) margen4,
			moneda,
			COALESCE(escala1,0) escala1,
			COALESCE(escala2,0) escala2,
			COALESCE(escala3,0) escala3,
			COALESCE(pescala1,0) pescala1,
			COALESCE(pescala2,0) pescala2,
			COALESCE(pescala3,0) pescala3,
			fdesde,
			fhasta
		FROM sinv 
		WHERE activo='S'
		";
		$this->db->query($mSQL);
	}

	// Calcula los precios
	function calcula(){
		$mSQL = '
			UPDATE sinvprec a
			SET
				a.base1=ROUND(a.ultimo*100/(100-a.omargen1),2),
				a.prec_ccs=ROUND(a.ultimo*100/(100-a.omargen1),2),
				a.prec_ori=ROUND(a.ultimo*100/(100-a.omargen1),2),
				a.base2=ROUND(a.ultimo*100/(100-a.omargen2),2),
				a.base3=ROUND(a.ultimo*100/(100-a.omargen3),2),
				a.base4=ROUND(a.ultimo*100/(100-a.omargen4),2)
			WHERE 
			(100-a.omargen1)<>0 AND (100-a.omargen2)<>0 AND (100-a.omargen3)<>0 AND (100-a.omargen4)<>0
			AND a.ultimo > 0 
		';
		$this->db->query($mSQL);
	}


	//******************************************************************
	// Actualiza los precios
	function actua($p='C'){
		$cod_prv = $this->input->post('proveed');
		$sede    = $this->input->post('sucu');
		$ini     = 'Hora de inicio: '.date('H:i:s');
		$salida  = 'P='.$p.' '.$ini."\n";
		$mSQL    = "
		SELECT CONCAT(codigo, ' Ultimo: ', ultimo, ' Genero: ', fecha, ' Ultimo anterior: ', oultimo ) uslog 
		FROM sinvprec a 
		WHERE a.ultimo > 0 AND ultimo <> oultimo";
		$query = $this->db->query($mSQL);
		$dbcod_prv = $this->db->escape($cod_prv);

		$escala = '
			UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
			SET 
				b.escala1  = a.escala1,
				b.escala2  = a.escala2,
				b.escala3  = a.escala3,
				b.pescala1 = a.pescala1,
				b.pescala2 = a.pescala2,
				b.pescala3 = a.pescala3,
				b.fdesde   = a.fdesde,
				b.fhasta   = a.fhasta
			WHERE a.escala1<>0 ';
		if(!empty($cod_prv))
			$mSQL .= ' AND prvreg='.$dbcod_prv;

		if ( $p == 'C' ){  // Actualiza costos
			// Precio Ultimo
			$mSQL = '
				UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
				SET b.ultimo = a.ultimo
				WHERE a.ultimo > 0 AND b.formcal = "U" AND b.moneda="VES"';
			if(!empty($cod_prv))
					$mSQL .= ' AND b.prvreg='.$dbcod_prv;

			$this->db->query($mSQL);

			// Precio standard
			$mSQL = '
				UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
				SET b.standard = a.ultimo
				WHERE a.ultimo > 0 AND b.formcal = "S" AND b.moneda="VES"';
			if(!empty($cod_prv))
				$mSQL .= ' AND b.prvreg='.$dbcod_prv;
			$this->db->query($mSQL);

			// Precio promedio
			$mSQL = '
				UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
				SET b.pond = a.ultimo
				WHERE a.ultimo > 0 AND b.formcal = "P" AND b.moneda="VES"';
			if(!empty($cod_prv))
				$mSQL .= ' AND b.prvreg='.$dbcod_prv;
			$this->db->query($mSQL);
			
			// USD
			// Precio Ultimo
			$mSQL = '
				UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
				SET b.ultimod = a.ultimo
				WHERE a.ultimo > 0 AND b.formcal = "U" AND b.moneda="USD"';
			if(!empty($cod_prv))
				$mSQL .= ' AND b.prvreg='.$dbcod_prv;
			$this->db->query($mSQL);

			// Precio standard
			$mSQL = '
				UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
				SET b.standardd = a.ultimo
				WHERE a.ultimo > 0 AND b.formcal = "S" AND b.moneda="USD"';
			if(!empty($cod_prv))
				$mSQL .= ' AND b.prvreg='.$dbcod_prv;
			$this->db->query($mSQL);

			// Precio promedio
			$mSQL = '
				UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
				SET b.pondd = a.ultimo
				WHERE a.ultimo > 0 AND b.formcal = "P" AND b.moneda="USD"';
			if(!empty($cod_prv))
				$mSQL .= ' AND b.prvreg='.$dbcod_prv;
			$this->db->query($mSQL);

			// pasa las escalas
			$this->db->query($escala);

			$this->datasis->sinvrecalcular('P');  // Calcual precios
			$this->datasis->sinvredondear();
			$salida .= 'Terminada Actualizacion local: '.date('H:i:s')." \n";
		} else {  // Actualiza precios
			$mSQL = '
				UPDATE sinvprec a 
				JOIN sinv b ON a.codigo=b.codigo 
				SET b.base1 = a.base1, b.base2 = a.base2, b.base3 = a.base3, b.base4 = a.base4,
					b.precio1 = round(a.base1*(100+b.iva)/100,2), 
					b.precio2 = round(a.base2*(100+b.iva)/100,2), 
					b.precio3 = round(a.base3*(100+b.iva)/100,2), 
					b.precio4 = round(a.base4*(100+b.iva)/100,2)
				WHERE a.ultimo > 0 AND a.base1 > b.base1 AND b.moneda="VES"';
			if(!empty($cod_prv))
				$mSQL .= ' AND b.prvreg='.$dbcod_prv;
			$this->db->query($mSQL);

			$mSQL = '
				UPDATE sinvprec a 
				JOIN sinv b ON a.codigo=b.codigo 
				SET b.based1 = a.base1, b.based2 = a.base2, b.based3 = a.base3, b.based4 = a.base4,
					b.preciod1 = round(a.base1*(100+b.iva)/100,2), 
					b.preciod2 = round(a.base2*(100+b.iva)/100,2), 
					b.preciod3 = round(a.base3*(100+b.iva)/100,2), 
					b.preciod4 = round(a.base4*(100+b.iva)/100,2)
				WHERE a.ultimo > 0 AND a.base1 > b.base1 AND b.moneda="USD"';
			if(!empty($cod_prv))
				$mSQL .= ' AND prvreg='.$dbcod_prv;
			$this->db->query($mSQL);

			// pasa las escalas
			$this->db->query($escala);

			$this->datasis->sinvrecalcular('M');  // Calcula Margen
			$this->datasis->sinvredondear();
			$salida .= 'Terminada Actualizacion local: '.date('H:i:s')." \n";
		}

		// Pasa a las sucursales
		if($sede == '-')
			$mSQL = 'SELECT lower(sucursal) sucursal FROM sucu WHERE tipo="R"';
		else
			$mSQL = 'SELECT lower(sucursal) sucursal FROM sucu WHERE tipo="R" AND sucursal='.$this->db->escape($sede);

		$sucus = $this->datasis->dameareg($mSQL);
		if (!empty($sucus)){
			foreach( $sucus AS $sucu){
				$mSQL = '
				SELECT codigo,  
					   base1,    base2,    base3,    base4,
					   based1,   based2,   based3,   based4,
					   precio1,  precio2,  precio3,  precio4, 
					   preciod1, preciod2, preciod3, preciod4, 
					   margen1,  margen2,  margen3,  margen4, 
					   ultimo,   standard, pond
				FROM sinv ';
				if(!empty($cod_prv))
					$mSQL .= ' WHERE codigo IN (SELECT codigo FROM sinvprec WHERE prvreg='.$dbcod_prv.')';
				else
					$mSQL .= ' WHERE codigo IN (SELECT codigo FROM sinvprec)';

				$pasa = $this->datasis->dameareg($mSQL);
				$conexion = $this->load->database($sucu['sucursal'],TRUE);
				foreach($pasa AS $pp ){
					$codigo = $pp['codigo'];
					$conexion->where('codigo',$codigo);
					unset($pp['codigo']);
					$conexion->update('sinv',$pp);
				}
				$salida .= 'Actualizada '.$sucu['sucursal'].': '.date('H:i:s')." \n";
			}
		}
/*
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				//echo $row->uslog. '<br>';
				//logusu('sinvprec',"Actualizo precios inv de ".date()); //.$row->uslog);
			}
		}
*/
		$salida .= "Actualizados precios hora: ".date('H:i:s');
		logusu('sinvprec',"Actualizo precios inv de ".date('H:i:s')); //.$row->uslog);
		echo $salida;
	}
	
	//******************************************************************
	//Actualiza los precios en las sedes
/*
	function actualiza(){
		$mSQL  = 'SELECT * FROM sinvprec a WHERE ultimo > 0 ORDER BY ultimo DESC';
		$query = $this->db->query($mSQL);
		$data  = array();
		$actua = [];  // Lista de codigos que cambiaron
		// Chequea que haya precios por cambiar y los cambia
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$actua[] = $row['codigo'];
				if($row['moneda'] == 'VES'){
					$data['ultimo'] = $row['ultimo'];
	
				}elseif ($row['moneda'] == 'USD'){
					$data['standardd'] = $row['ultimo'];
				}
				if($row['escala1'] > 0){
					$data['escala1']  = $row['escala1'];
					$data['escala2']  = $row['escala2'];
					$data['escala3']  = $row['escala3'];

					$data['pescala1'] = $row['pescala1'];
					$data['pescala2'] = $row['pescala2'];
					$data['pescala3'] = $row['pescala3'];

					$data['fdesde']   = $row['fdesde'];
					$data['fhasta']   = $row['fhasta'];

				}
				$this->db->where('codigo',$row['codigo']);
				$this->db->update('sinv',$data);				
			}
			$this->datasis->sinvrecalcular('P');
			$this->datasis->sinvredondear();

			// Busca las sucursales
			$sucus = $this->datasis->damereg('SELECT lower(sucursal) sucursal FROM sucu WHERE tipo="R"');
			if (!empty($sucus)){
				foreach( $sucus AS $sucu){
					$conexion = $this->load->database($sucus,TRUE);
					foreach($actual AS $codigo){
						$this->datasis->damereg('SELECT ');
					}
				}
			}
		}else{
			echo 'No hay precios por cambiar';
		}
	}
*/

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('dif');
		$grid->label('Dif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('baj');
		$grid->label('Baj');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('proveed');
		$grid->label('Prov');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('oultimo');
		$grid->label('Ant.Ultimo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
		));

		$grid->addField('ultimo');
		$grid->label('Desp.Ultimo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
		));

		$grid->addField('obase1');
		$grid->label('Ant.Merida');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
		));

		$grid->addField('base1');
		$grid->label('Desp.Merida');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
		));

			$grid->addField('oprec_ccs');
			$grid->label('Ant.Centro');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 80,
				'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
			));

			$grid->addField('prec_ccs');
			$grid->label('Desp.Centro');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 80,
				'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
			));

			$grid->addField('oprec_ori');
			$grid->label('Antes.Oriente');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 80,
				'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
			));

			$grid->addField('prec_ori');
			$grid->label('Desp.Oriente');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 80,
				'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10  }'
			));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		/*$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));*/

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){

				if(aData.dif=="S"){
					$(this).jqGrid( "setCell", rid, "obase1","", {color:"#fff", background:"#5782a0"});
					$(this).jqGrid( "setCell", rid, "base1","", {color:"#fff", background:"#5782a0"});
					$(this).jqGrid( "setCell", rid, "oprec_ccs","", {color:"#fff", background:"#a8d42e"});
					$(this).jqGrid( "setCell", rid, "prec_ccs","", {color:"#fff", background:"#a8d42e"});
					$(this).jqGrid( "setCell", rid, "oprec_ori","", {color:"#fff", background:"#cccccc"});
					$(this).jqGrid( "setCell", rid, "prec_ori","", {color:"#fff", background:"#cccccc"});
				} else {
					$(this).jqGrid( "setCell", rid, "obase1","", {color:"#fff", background:"#FF0000"});
					$(this).jqGrid( "setCell", rid, "base1","", {color:"#fff", background:"#FF0000"});
					$(this).jqGrid( "setCell", rid, "oprec_ccs","", {color:"#fff", background:"#FF0000"});
					$(this).jqGrid( "setCell", rid, "prec_ccs","", {color:"#fff", background:"#FF0000"});
					$(this).jqGrid( "setCell", rid, "oprec_ori","", {color:"#fff", background:"#FF0000"});
					$(this).jqGrid( "setCell", rid, "prec_ori","", {color:"#fff", background:"#FF0000"});
				}

				if(aData.baj=="N"){
					$(this).jqGrid( "setCell", rid, "ultimo","", {color:"#fff", background:"#FF0000"});
					$(this).jqGrid( "setCell", rid, "oultimo","", {color:"#fff", background:"#FF0000"});
				} 

			}'
		);


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		//$grid->setMultiSelect(true);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SINVPREC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SINVPREC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SINVPREC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SINVPREC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sinvprecadd, editfunc: sinvprecedit, delfunc: sinvprecdel, viewfunc: sinvprecshow");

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

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sinvprec');

		$response   = $grid->getData('sinvprec', array(array()), array("proveed,descrip, codigo, fecha, IF(moneda='VES',CONCAT(base1,' Bs'),CONCAT(base1,' $')) base1, IF(moneda='VES',CONCAT(obase1,' Bs'),CONCAT(obase1,' $')) obase1,IF(moneda='VES', CONCAT(oultimo,' Bs'), CONCAT(oultimo,' $')) oultimo,IF(moneda='VES', CONCAT(ultimo,' Bs'), CONCAT(ultimo,' $')) ultimo,IF(moneda='VES', CONCAT(oprec_ori,' Bs'), CONCAT(oprec_ori,' $')) oprec_ori,IF(moneda='VES', CONCAT(prec_ori,' Bs'), CONCAT(prec_ori,' $')) prec_ori, IF(moneda='VES',CONCAT(oprec_ccs,' Bs'), CONCAT(oprec_ccs,' $')) oprec_ccs, IF(moneda='VES',CONCAT(prec_ccs,' Bs'), CONCAT(prec_ccs,' $')) prec_ccs,IF(base1!=prec_ccs || prec_ccs!=prec_ori,IF(prec_ccs>0 && prec_ori>0,'N','S'),'S') dif,IF(ultimo>0 && ultimo<oultimo,'N','S') baj"),false, $mWHERE,'dif,baj','asc' );
		$rs = $grid->jsonresult( $response);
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
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM sinvprec WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sinvprec', $data);
					echo "Registro Agregado";

					logusu('SINVPREC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sinvprec WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sinvprec WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sinvprec SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sinvprec", $data);
				logusu('SINVPREC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sinvprec', $data);
				logusu('SINVPREC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sinvprec WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sinvprec WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sinvprec WHERE id=$id ");
				logusu('SINVPREC',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'sinvprec');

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

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->ultimo = new inputField('Ultimo','ultimo');
		$edit->ultimo->rule='numeric';
		$edit->ultimo->css_class='inputnum';
		$edit->ultimo->size =19;
		$edit->ultimo->maxlength =17;

		$edit->base1 = new inputField('Base1','base1');
		$edit->base1->rule='numeric';
		$edit->base1->css_class='inputnum';
		$edit->base1->size =19;
		$edit->base1->maxlength =17;

		$edit->base2 = new inputField('Base2','base2');
		$edit->base2->rule='numeric';
		$edit->base2->css_class='inputnum';
		$edit->base2->size =19;
		$edit->base2->maxlength =17;

		$edit->base3 = new inputField('Base3','base3');
		$edit->base3->rule='numeric';
		$edit->base3->css_class='inputnum';
		$edit->base3->size =19;
		$edit->base3->maxlength =17;

		$edit->base4 = new inputField('Base4','base4');
		$edit->base4->rule='numeric';
		$edit->base4->css_class='inputnum';
		$edit->base4->size =19;
		$edit->base4->maxlength =17;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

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
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_sinvprec', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return false;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}


	//******************************************************************
	// Cargar precios desde excel precios en espera
	/*function cargar(){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->tipo = new dropdownField('Tipo', 'tipo');
		$form->tipo->option('U','Por costo Ultimo col(D)');
		$form->tipo->option('P','Por precio de venta sin iva col(E)');
		$form->tipo->option('C','Codigo de Proveedor (G)');
		$form->tipo->rule ='required|enum(E,R,C)';
		$form->tipo->style='width:250px';

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$tipo = $form->tipo->newValue;
			$arch = '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt   = $this->_xlsread($arch, $tipo);
			$rti  = $repe.$rt;
		}

		$listaul = '';
		$lista   = '';

		$script = "<script></script>";

		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// 
	function _xlsread($arch='', $tipo='U'){
		$pinfo = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana=$error=$c=$f=0;
		$prov1 = '';
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					if ($tipo == 'U'){
						if( $row[3] > 0  ){
							//Busca por codigo principal
							$dbcodigo = $this->db->escape(trim($row[0]));
							$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo);
							if ( $esta > 0 ){
								$mSQL = 'UPDATE sinvprec SET ultimo='.$row[3].' WHERE  codigo='.$dbcodigo;
								$ban = $this->db->simple_query($mSQL);

								$prov1 = $row[5];

								if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
								$cana++;
							} else {
								//Busca por codigo de barras
								$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE barras='.$dbcodigo);
								if ( $esta > 0 ){
									$codigo = $this->db->escape($this->datasis->dameval('SELECT codigo FROM sinv WHERE barras='.$dbcodigo));
									$mSQL = 'UPDATE sinvprec SET ultimo='.$row[3].' WHERE  codigo='.$codigo;
									$ban = $this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
									$cana++;
								}
							}
							$f++;
						}
					} elseif( $tipo == 'P') {
						if( $row[4] > 0  ){
							$dbcodigo = $this->db->escape($row[0]);
							$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
							if ( $esta == 1 ){
								$codigo = $this->db->escape($this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo));
								$mSQL = '
									UPDATE sinvprec 
									SET 
										base1='.$row[4].',
										base2='.$row[4].',
										base3='.$row[4].',
										base4='.$row[4].', 
										ultimo = oultimo*'.$row[4].'/obase1 ';
								if( isset($row[6])){
									$mSQL .= '
										proveed='.$row[5].', 
										codprv='.$row[6].', ';
								}
								$mSQL .= '
									WHERE  codigo='.$codigo;
								$ban = $this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
								$cana++;
							}
							$f++;
						}
					} elseif( $tipo == 'C'){
						if( isset($row[6]) ){
							$dbcodigo = $this->db->escape($row[0]);
							$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
							if ( $esta == 1 ){
								$codigo = $this->db->escape($this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo));
								$mSQL = '
									UPDATE sinvprec 
									SET proveed="'.$row[5].'", codprv="'.$row[6].'"
									WHERE  codigo='.$codigo;
								$ban = $this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
								$cana++;
							}
							$f++;
						}
					}
				}
			}
		}else{
			return '<p style="font-size:1.3em;color:red;">La extension del libreo de excel debe ser <b>.xlsx</b></p>';
		}
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';
		}else{
			$mSQL = "
			INSERT IGNORE INTO sinvprov 
			SELECT proveed, codprv, codigo
			FROM sinvprec
			WHERE proveed IS NOT NULL AND proveed!=''
			AND codprv IS NOT NULL AND codprv!=''";
			$this->db->query($mSQL);

			//$mSQL1 = $this->datasis->damerow('SELECT COUNT(*) cant, GROUP_CONCAT(codigo) codigos FROM sinvprec a JOIN sinv b ON a.codigo = b.codigo WHERE ultimo > oultimo AND ultimo > 0');
			
			$mSQL2 = $this->datasis->damerow('SELECT COUNT(*) cant, GROUP_CONCAT(a.codigo) codigos FROM sinvprec a JOIN sinv b ON a.codigo = b.codigo WHERE a.ultimo < a.oultimo AND a.ultimo > 0 AND b.prov1 ="'.$prov1.'"');
			

			if($mSQL2['cant'] > 0){
				return "<p style='font-size:1.3em'>Fueron cargadas ${cana} precios.</p> <p style ='color:red; font-size:1.3em'>Bajaron de precio ".$mSQL2['cant']." productos (".$mSQL2['codigos'].")</p>";
			}else{
				return "<p style='font-size:1.3em'>Fueron cargadas ${cana} precios.</p><br> <p>Ningun producto bajo de precio</p>";
			}

			
		}
	}*/

	function cargar(){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar2/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->tipo = new dropdownField('Tipo', 'tipo');
		$form->tipo->option('U','Por costo Ultimo col(D)');
		$form->tipo->option('C','Codigo de Proveedor (G)');
		$form->tipo->rule ='required|enum(E,R,C)';
		$form->tipo->style='width:250px';

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$tipo = $form->tipo->newValue;
			$arch = '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt   = $this->_xlsread($arch, $tipo);
			$rti  = $repe.$rt;
		}

		$listaul = '';
		$lista   = '';

		$script = "<script></script>";

		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// 
	function _xlsread($arch, $tipo){
		$this->instalar();
		$pinfo   = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana=$error=$c=$f=0;
		$prov1 = '';
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					if ($tipo == 'U'){
						if( $row[2] > 0  ){
							//Busca por codigo principal
							$dbcodigo = $this->db->escape($row[0]);
							$dbbarra  = $this->db->escape($row[3]);
							$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbbarra);
							if ( $esta == 1){
								$codigo = $this->db->escape($this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbbarra));
								$mSQL = 'UPDATE sinvprec SET ultimo='.$row[2].' WHERE  codigo='.$codigo;
								$ban = $this->db->simple_query($mSQL);
								if((($row[5]>0 && $row[6]) || ($row[7]>0 && $row[8]) || ($row[9]>0 && $row[10])) && ($row[11]>0 && $row[12]>0)){ 
									$fdesde = DateTime::createFromFormat('d/m/Y', $row[11])->format('Y-m-d'); 
									$fhasta = DateTime::createFromFormat('d/m/Y', $row[12])->format('Y-m-d');
									$dtoferta=array(
										'escala1' => $row[5],
										'escala2' => $row[7],
										'escala3' => $row[9],
										'pescala1'=> $row[6],
										'pescala2'=> $row[8],
										'pescala3'=> $row[10],
										'fdesde'  => $fdesde,
										'fhasta'  => $fhasta);
									$this->db->where('codigo',$row[0])->update('sinvprec',$dtoferta);
								}
								$prov1 = $row[4];
								if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
								$cana++;
							}  
							$f++;
						} else {
							$dbcodigo = $this->db->escape($row[0]);
							$dbbarra = $this->db->escape($row[3]);
							$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbbarra);
							if ( $esta==1){
								$codigo = $this->db->escape($this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbbarra));
								if((($row[5]>0 && $row[6]) || ($row[7]>0 && $row[8]) || ($row[9]>0 && $row[10])) && ($row[11]>0 && $row[12]>0)){ $fdesde=DateTime::createFromFormat('d/m/Y', $row[11])->format('Y-m-d'); $fhasta=DateTime::createFromFormat('d/m/Y', $row[12])->format('Y-m-d');
									$dtoferta=array('escala1'=>$row[5],'escala2'=>$row[7],'escala3'=>$row[9],'pescala1'=>$row[6],'pescala2'=>$row[8],'pescala3'=>$row[10],'fdesde'=>$fdesde,'fhasta'=>$fhasta);
									$this->db->where('codigo',$row[0])->update('sinvprec',$dtoferta);
									$prov1 = $row[4];
									$cana++;
								}
							} 
						}
					} elseif( $tipo == 'C'){
						if( isset($row[4]) ){
							$dbcodigo = $this->db->escape($row[0]);
							$dbbarra = $this->db->escape($row[3]);
							$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbbarra);
							if ( $esta == 1 ){
								$codigo = $this->db->escape($this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbbarra));
								$mSQL = '
									UPDATE sinvprec 
									SET proveed="'.$row[4].'", codprv="'.$row[4].'"
									WHERE  codigo='.$codigo;
								$ban = $this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
								$cana++;
							}
							$f++;
						}
					}
				}
			}
		}else{
			return '<p style="font-size:1.3em;color:red;">La extension del libreo de excel debe ser <b>.xlsx</b></p>';
		}
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';
		}else{
			$mSQL = "
			INSERT IGNORE INTO sinvprov 
			SELECT proveed, codprv, codigo
			FROM sinvprec
			WHERE proveed IS NOT NULL AND proveed!=''
			AND codprv IS NOT NULL AND codprv!=''";
			$this->db->query($mSQL);

			//$mSQL1 = $this->datasis->damerow('SELECT COUNT(*) cant, GROUP_CONCAT(codigo) codigos FROM sinvprec a JOIN sinv b ON a.codigo = b.codigo WHERE ultimo > oultimo AND ultimo > 0');
			
			$mSQL2 = $this->datasis->damerow('SELECT COUNT(*) cant, GROUP_CONCAT(a.codigo) codigos FROM sinvprec a JOIN sinv b ON a.codigo = b.codigo WHERE a.ultimo < a.oultimo && a.ultimo>0');
			
			if($mSQL2['cant'] > 0){
				return "<p style='font-size:1.3em'>Fueron cargadas ${cana} precios.</p> <p style ='color:red; font-size:1.3em'>Bajaron de precio ".$mSQL2['cant']." productos (".$mSQL2['codigos'].")</p>";
			}else{
				return "<p style='font-size:1.3em'>Fueron cargadas ${cana} precios.</p><br> <p>Ningun producto bajo de precio</p>";
			}

			
		}
	}

	function instalar(){
		if (!$this->db->table_exists('sinvprec')) {
			$mSQL="
			CREATE TABLE sinvprec (
				codigo   VARCHAR(15)   NOT NULL DEFAULT '',
				descrip  VARCHAR(50)   NOT NULL DEFAULT '',
				fecha    DATETIME      NULL,
				ultimo   DECIMAL(17,2) NOT NULL DEFAULT '0',
				base1    DECIMAL(17,2) NOT NULL DEFAULT '0',
				base2    DECIMAL(17,2) NOT NULL DEFAULT '0',
				base3    DECIMAL(17,2) NOT NULL DEFAULT '0',
				base4    DECIMAL(17,2) NOT NULL DEFAULT '0',
				usuario  VARCHAR(50)   NOT NULL DEFAULT '0.00',
				oultimo  DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase1   DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase2   DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase3   DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase4   DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen1 DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen2 DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen3 DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen4 DECIMAL(17,2) NOT NULL DEFAULT '0',
				proveed  VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Proveedor',
				codprv   VARCHAR(15)   NULL DEFAULT NULL COMMENT 'Codigo de producto en el proveedor',
				id       INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo)
			)
			ENGINE=MyISAM
			ROW_FORMAT=FIXED";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('sinvprec');
		if (!in_array('proveed', $campos)) $this->db->query("ALTER TABLE sinvprec ADD COLUMN proveed VARCHAR(5)  NULL COMMENT 'Proveedor'");
		if (!in_array('codprv',  $campos)) $this->db->query("ALTER TABLE sinvprec ADD COLUMN codprv  VARCHAR(15) NULL COMMENT 'Codigo de producto en el proveedor'");
		if (!in_array('prec_ccs',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN prec_ccs DECIMAL(17,2) NOT NULL DEFAULT '0'"); }
		if (!in_array('prec_ori',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN prec_ori DECIMAL(17,2) NOT NULL DEFAULT '0'"); }
		if (!in_array('oprec_ccs',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN oprec_ccs DECIMAL(17,2) NOT NULL DEFAULT '0'"); }
		if (!in_array('oprec_ori',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN oprec_ori DECIMAL(17,2) NOT NULL DEFAULT '0'"); }
		if (!in_array('moneda',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN moneda VARCHAR(3) NULl"); }
		if (!in_array('escala1',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN escala1 DECIMAL(12,2) NULL DEFAULT '0'"); }
		if (!in_array('escala2',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN escala2 DECIMAL(12,2) NULL DEFAULT '0'"); }
		if (!in_array('escala3',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN escala3 DECIMAL(12,2) NULL DEFAULT '0'"); }
		if (!in_array('pescala1',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN pescala1 DECIMAL(5,2) NULL DEFAULT '0'"); }
		if (!in_array('pescala2',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN pescala2 DECIMAL(5,2) NULL DEFAULT '0'"); }
		if (!in_array('pescala3',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN pescala3 DECIMAL(5,2) NULL DEFAULT '0'"); }
		if (!in_array('fdesde',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN fdesde date NULL"); }
		if (!in_array('fhasta',  $campos)) { $this->db->query("ALTER TABLE sinvprec ADD COLUMN fhasta date NULL"); }
	}
}

?>
