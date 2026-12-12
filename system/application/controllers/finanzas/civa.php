<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Civa extends Controller{
	var $mModulo='CIVA';
	var $titp='Alícuotas de IVA';
	var $tits='Alícuotas de IVA';
	var $url ='finanzas/civa/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CIVA', $ventana=0, $this->titp);
		$this->datasis->modulo_id(509,1);
	}

	function index(){
		$this->instalar();
		//$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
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
		//$grid->wbotonadd(array('id'=>'funcion',   'img'=>'images/engrana.png',  'alt' => 'Formato PDF', 'label'=>'Ejemplo'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		//$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('CIVA', 'JQ');
		$param['otros']       = $this->datasis->otros('CIVA', 'JQ');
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
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('civa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'civa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'civa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('civa', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('tasa');
		$grid->label('T.General (G)');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 130,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('redutasa');
		$grid->label('T.Reducida (R)');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 130,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('sobretasa');
		$grid->label('T.General+Adicional (A)');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 130,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('id');
		$grid->label('id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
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

		$grid->setOndblClickRow(',ondblClickRow: function(id){
			var mgene = {
				state0: {
					html:"<h1>Aplicar esta alicuota a inventario?</h1>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.prompt.goToState("state2");
							$.post(\''.site_url($this->url.'apl_tasainv').'/\'+id,
								function(res){
									$.prompt.goToState("state1");
								});
							return false;
						}
					}
				},
				state1: {
					html:"<h2>Cambio realizado!</h2>",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				},
				state2: {
					html:"<h2>Realizando el cambio...</h2> ",
					buttons: { },
					focus: 1
				},
				state3: {
					html:"<h2>Cambio no se pudo realizar, consulte a soporte</h2>",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				},
			};
			$.prompt(mgene);
		}');
		$grid->setAdd(    $this->datasis->sidapuede('CIVA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CIVA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CIVA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CIVA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: civaadd, editfunc: civaedit, delfunc: civadel, viewfunc: civashow');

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

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('civa');
		$response = $grid->getData('civa', array(array()), array(), false, $mWHERE, 'fecha','DESC');
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setData(){
		echo 'Inhabilitado';
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function(){
			$(".inputnum").numeric(".");
			$("#tasa").focus();
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$edit = new DataEdit('', 'civa');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_inserup');
		$edit->pre_process( 'update','_pre_inserup');
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->tasa= new inputField('Tasa General', 'tasa');
		$edit->tasa->size =10;
		$edit->tasa->maxlength=6;
		$edit->tasa->rule= 'trim|required|numeric|mayorcero|porcent';
		$edit->tasa->css_class='inputnum';
		$edit->tasa->append('%');

		$edit->redutasa = new inputField('Tasa Reducida', 'redutasa');
		$edit->redutasa->size =10;
		$edit->redutasa->maxlength=6;
		$edit->redutasa->css_class='inputnum';
		$edit->redutasa->rule='trim|required|numeric|mayorcero|porcent';
		$edit->redutasa->append('%');

		$edit->sobretasa =new inputField('Tasa General+Adicional', 'sobretasa');
		$edit->sobretasa->size =10;
		$edit->sobretasa->maxlength=6;
		$edit->sobretasa->css_class='inputnum';
		$edit->sobretasa->rule='trim|required|numeric|mayorcero|porcent';
		$edit->sobretasa->append('%');

		$edit->fecha = new dateonlyField('Fecha de aplicaci&oacute;n','fecha');
		$edit->fecha->rule='uniquedate|chfecha|required';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->append('Fecha de aplicaci&oacute;n de la tasa');

		$edit->tablafo = new containerField('tablafo','<span style="color:red"><b>Advertencia</b>: El cambio de al&iacute;cuotas mal realizado puede generar problemas irreversibles en el sistema, proceda solo en caso de estar seguro, de lo contrario solicite soporte t&eacute;cnico.</span>');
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

	function _post_insert($do){
		$fecha     = $do->get('fecha');
		$tasa      = floatval($do->get('tasa'));
		$redutasa  = floatval($do->get('redutasa'));
		$sobretasa = floatval($do->get('sobretasa'));

		$sinvc = $this->_sinvctasa();
		$cinv  = ($sinvc)? 'Si':'No';

		$atasa      = $this->_ivaplica['tasa'];
		$aredutasa  = $this->_ivaplica['redutasa'];
		$asobretasa = $this->_ivaplica['sobretasa'];

		$ivaplica = $this->datasis->ivaplica();
		$ptasa      = $ivaplica['tasa'];
		$predutasa  = $ivaplica['redutasa'];
		$psobretasa = $ivaplica['sobretasa'];

		$fecha = intval(substr(preg_replace('/[^0-9]+/','',$fecha),0,8));
		$fecha = substr($fecha,0,4).'-'.substr($fecha,4,2).'-'.substr($fecha,-2);
		logusu('civa',"Alicuotas fecha: ${fecha} CREADO, (G) ${tasa} (R) ${redutasa} (A) ${sobretasa}, Cambiado inv: ${cinv}, Alicuotas Anteriores: (G) ${atasa} (R) ${aredutasa} (A) ${asobretasa}, Alicuotas Posteriores: (G) ${ptasa} (R) ${predutasa} (A) ${psobretasa}");
	}

	function _post_update($do){
		$fecha     = $do->get('fecha');
		$tasa      = $do->get('tasa');
		$redutasa  = $do->get('redutasa');
		$sobretasa = $do->get('sobretasa');

		$sinvc = $this->_sinvctasa();
		$cinv  = ($sinvc)? 'Si':'No';

		$atasa      = $this->_ivaplica['tasa'];
		$aredutasa  = $this->_ivaplica['redutasa'];
		$asobretasa = $this->_ivaplica['sobretasa'];

		$ivaplica   = $this->datasis->ivaplica();
		$ptasa      = $ivaplica['tasa'];
		$predutasa  = $ivaplica['redutasa'];
		$psobretasa = $ivaplica['sobretasa'];

		$fecha = intval(substr(preg_replace('/[^0-9]+/','',$fecha),0,8));
		$fecha = substr($fecha,0,4).'-'.substr($fecha,4,2).'-'.substr($fecha,-2);
		logusu('civa',"Alicuotas fecha: ${fecha} MODIFICADO, (G) ${tasa} (R) ${redutasa} (A) ${sobretasa}, Cambiado inv: ${cinv}, Alicuotas Anteriores: (G) ${atasa}, (R) ${aredutasa}, (A) ${asobretasa}, Alicuotas Posteriores: (G) ${ptasa} (R) ${predutasa} (A) ${psobretasa}");
	}

	function _post_delete($do){
		$fecha     = $do->get('fecha');
		$tasa      = $do->get('tasa');
		$redutasa  = $do->get('redutasa');
		$sobretasa = $do->get('sobretasa');

		$sinvc = $this->_sinvctasa();
		$cinv  = ($sinvc)? 'Si':'No';

		$atasa      = $this->_ivaplica['tasa'];
		$aredutasa  = $this->_ivaplica['redutasa'];
		$asobretasa = $this->_ivaplica['sobretasa'];

		$ivaplica = $this->datasis->ivaplica();
		$ptasa      = $ivaplica['tasa'];
		$predutasa  = $ivaplica['redutasa'];
		$psobretasa = $ivaplica['sobretasa'];

		logusu('civa',"Alicuotas fecha: ${fecha} ELIMINADO, (G) ${tasa} (R) ${redutasa} (A) ${sobretasa}, Cambiado inv: ${cinv}, Alicuotas Anteriores: (G) ${atasa}, (R) ${aredutasa}, (A) ${asobretasa}, Alicuotas Posteriores: (G) ${ptasa} (R) ${predutasa} (A) ${psobretasa}");
	}

	function _pre_inserup($do){
		$this->_reliva();
		$tasa      = $do->get('tasa');
		$redutasa  = $do->get('redutasa');
		$sobretasa = $do->get('sobretasa');

		if($tasa==$redutasa || $tasa==$sobretasa || $redutasa==$sobretasa){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Las tasas debe ser todas diferentes entre si';
			return false;
		}

		$this->_ivaplica = $this->datasis->ivaplica();
		return true;
	}

	function _pre_delete($do){
		$this->_reliva();
		$this->_ivaplica = $this->datasis->ivaplica();
		$do->error_message_ar['pre_del']='';
		return true;
	}

	function apl_tasainv($id){
		$dbid = intval($id);
		$rowval   = $this->datasis->damerow("SELECT id, fecha, tasa, redutasa, sobretasa FROM civa WHERE id=${dbid}");
		if(!empty($rowval)){
			//Arregla las bases
			$mSQL="UPDATE sinv SET base1 = ROUND(precio1/((100+iva)/100),2), base2 = ROUND(precio2/((100+iva)/100),2), base3 = ROUND(precio3/((100+iva)/100),2), base4 = ROUND(precio4/((100+iva)/100),2)";
			$ban = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'civa');}
			//Fin de arreglo de las bases

			//Arregla los margenes
			$mSQL="UPDATE sinv SET
				margen1=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base1),2),
				margen2=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base2),2),
				margen3=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base3),2),
				margen4=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base4),2)";
			$ban = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'civa');}
			//Fin del arreglo de los margenes


			$tasa       = round(floatval($rowval['tasa']),2);
			$redutasa   = round(floatval($rowval['redutasa']),2);
			$sobretasa  = round(floatval($rowval['sobretasa']),2);

			$mSQL="UPDATE sinv SET
			iva = IF(talicuota='G',${tasa},IF(talicuota='R',${redutasa},IF(talicuota='A',${sobretasa},IF(talicuota='E',0,${tasa}))))
			WHERE iva>0";
			$ban = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'civa');}
			$affec= $this->db->affected_rows();

			if($affec>0){
				$mSQL="UPDATE sinv SET
					precio1=ROUND(base1*(100+iva)/100,2),
					precio2=ROUND(base2*(100+iva)/100,2),
					precio3=ROUND(base3*(100+iva)/100,2),
					precio4=ROUND(base4*(100+iva)/100,2)
					WHERE iva>0";
				$ban = $this->db->simple_query($mSQL);
				if($ban == false){ memowrite($mSQL,'civa');}
				$this->datasis->sinvredondear();
			}

		}
	}

	//Cambia las tasas en el inventario
	function _sinvctasa(){
		if(!isset($this->_ivaplica)){ return false; }
		$mfecha   = date('Ymd');
		$dbmfecha = $this->db->escape($mfecha);
		$rowval   = $this->datasis->damerow("SELECT id, fecha, tasa, redutasa, sobretasa FROM civa WHERE fecha <= ${dbmfecha} ORDER BY fecha DESC LIMIT 1");
		if(!empty($rowval)){
			//Arregla las bases
			$mSQL="UPDATE sinv SET base1 = ROUND(precio1/((100+iva)/100),2), base2 = ROUND(precio2/((100+iva)/100),2), base3 = ROUND(precio3/((100+iva)/100),2), base4 = ROUND(precio4/((100+iva)/100),2)";
			$ban = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'civa');}
			//Fin de arreglo de las bases

			//Arregla los margenes
			$mSQL="UPDATE sinv SET
				margen1=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base1),2),
				margen2=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base2),2),
				margen3=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base3),2),
				margen4=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(pond,ultimo))))*100)/base4),2)";
			$ban = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'civa');}
			//Fin del arreglo de los margenes


			$atasa      = round(floatval($this->_ivaplica['tasa']),2);
			$aredutasa  = round(floatval($this->_ivaplica['redutasa']),2);
			$asobretasa = round(floatval($this->_ivaplica['sobretasa']),2);
			$tasa       = round(floatval($rowval['tasa']),2);
			$redutasa   = round(floatval($rowval['redutasa']),2);
			$sobretasa  = round(floatval($rowval['sobretasa']),2);

			$mSQL="UPDATE sinv SET
			iva = IF(talicuota='G',${tasa},IF(talicuota='R',${redutasa},IF(talicuota='A',${sobretasa},IF(talicuota='E',0,${tasa}))))
			WHERE iva>0";
			$ban = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'civa');}
			$affec= $this->db->affected_rows();

			if($affec>0){
				$mSQL="UPDATE sinv SET
					precio1=ROUND(base1*(100+iva)/100,2),
					precio2=ROUND(base2*(100+iva)/100,2),
					precio3=ROUND(base3*(100+iva)/100,2),
					precio4=ROUND(base4*(100+iva)/100,2)
					WHERE iva>0";
				$ban = $this->db->simple_query($mSQL);
				if($ban == false){ memowrite($mSQL,'civa');}
				$this->datasis->sinvredondear();
			}
			return true;
		}

		return false;
	}

	function chexiste($hfecha){
		$fecha  = human_to_dbdate($hfecha);
		$ifecha = intval(substr(preg_replace('/[^0-9]+/','',$fecha),0,8));
		$dbfecha= $this->db->escape($ifecha);
		$check  = $this->datasis->dameval("SELECT COUNT(*) AS v FROM civa WHERE fecha=${dbfecha}");
		$check  = intval($check);
		if($check > 0){
			$tasa=$this->datasis->dameval("SELECT tasa FROM civa WHERE fecha=${dbfecha}");
			$this->validation->set_message('chexiste',"La fecha ${hfecha} ya existe para la tasa (G) ${tasa}");
			return false;
		}else {
			return true;
		}
	}

	function _reliva(){
		$ivaplica   = $this->datasis->ivaplica();
		$ptasa      = $ivaplica['tasa'];
		$predutasa  = $ivaplica['redutasa'];
		$psobretasa = $ivaplica['sobretasa'];

		$this->db->simple_query("UPDATE sinv SET talicuota='E', iva=0 WHERE iva IS NULL");
		$this->db->simple_query("UPDATE sinv SET talicuota='E' WHERE iva=0");
		if($ptasa      > 0) $this->db->simple_query("UPDATE sinv SET talicuota='G' WHERE iva=${ptasa}");
		if($predutasa  > 0) $this->db->simple_query("UPDATE sinv SET talicuota='R' WHERE iva=${predutasa}");
		if($psobretasa > 0) $this->db->simple_query("UPDATE sinv SET talicuota='A' WHERE iva=${psobretasa}");
	}

	function instalar(){
		if(!$this->db->table_exists('civa')){
			$mSQL="CREATE TABLE `civa` (
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `tasa` decimal(6,2) DEFAULT NULL,
			  `redutasa` decimal(6,2) DEFAULT NULL,
			  `sobretasa` decimal(6,2) DEFAULT NULL,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `fecha` (`fecha`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('sinv');
		if(!in_array('talicuota',$campos)){
			$mSQL="ALTER TABLE `sinv` ADD COLUMN `talicuota` CHAR(1) NULL DEFAULT NULL COMMENT 'Tipo de alicuota G, R, A, E' AFTER `pmarcado`";
			$this->db->simple_query($mSQL);
			$this->_reliva();

			//$this->db-simple_query("TRUNCATE `civa`");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('1993-10-01', 10.00, 8.00, 10.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('1995-01-01', 12.50, 8.00, 12.50)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('1996-08-01', 16.50, 8.00, 16.50)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('1999-06-01', 15.50, 8.00, 15.50)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2000-08-01', 14.50, 8.00, 14.50)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2002-09-01', 16.00, 8.00, 16.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2004-09-01', 15.00, 8.00, 15.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2005-10-01', 14.00, 8.00, 14.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2007-03-01', 11.00, 8.00, 11.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2007-07-01',  9.00, 8.00,  9.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2009-04-01', 12.00, 8.00, 22.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2014-12-01', 12.00, 8.00, 27.00)");
			//$this->db-simple_query("INSERT INTO `civa` (`fecha`, `tasa`, `redutasa`, `sobretasa`) VALUES ('2018-09-01', 16.00, 8.00, 31.00)");
		}
	}
}
