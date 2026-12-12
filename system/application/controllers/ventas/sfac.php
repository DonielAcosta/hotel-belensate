<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Sfac extends Controller {
	var $mModulo   = 'SFAC';
	var $titp      = 'Facturaci&oacute;n';
	var $tits      = 'Facturaci&oacute;n';
	var $url       = 'ventas/sfac/';
	var $genesal   = true;
	var $_creanfac = false;
	var $_modifica = true;  //Modifica la Factura
	var $_sfpadiff = 0;
	var $vista     = 'view_sfac_pos1';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SFAC', 0, 'Facturacion' );
		$this->vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA','Permite la venta negativa de productos (Si/No/C) Condicional segun inventario)','SFAC')));
		if(empty($this->vnega)) $this->vnega='N';
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1000, 650, $this->url );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Ventana principal de facturacion
	function jqdatag(){
		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');

		$WpAdic = "
		<tr><td><div class='anexos'>
			<table cellpadding='0' cellspacing='0'>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:49px;text-align:left;color:white; vertical-align:top;' href='#' id='fimprime'>".img(array('src' =>'assets/default/images/print.png',  'height' => 15, 'alt' => 'Imprimir',      'title' => 'Imprimir una factura',   'border'=>'0'))."&nbsp;</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:83px;text-align:center;vertical-align:top;' href='#' id='fvarias' title='Imprime varias facturas'>".img(array('src' =>'assets/default/images/print.png',  'height' => 15, 'alt' => 'Imprimir por lotes', 'border'=>'0'))."Varias</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:50px;text-align:left;color:white; vertical-align:top;' href='#' id='bcorreo' title='Enviar la factura por eMail'>".img(array('src' =>'assets/default/images/mail_btn.png','height' => 15, 'alt' => 'Enviar Correo', 'title' => 'Enviar la factura por eMail', 'border'=>'0'))."e</a></div></td>
				</tr>
			</table>
			</div>
		</td></tr>\n
		";

		$cajero=$this->secu->getcajero();
		if(!empty($cajero)){
			$grid->wbotonadd(array('id'=>'precierre','img'=>'images/dinero.png', 'alt' => 'Cierre de Caja', 'tema'=>'anexos', 'label'=>'Cierre de Caja'));
		}

		$canaact = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM tmenus WHERE ejecutar LIKE "SFACDIASDEV%"');
		$canaact = intval($canaact);
		if($canaact == 0){
			$devopuede = $sidaincluir;
		}else{
			$devopuede = $this->datasis->sidapuede('SFACOTR','SFACDIASDEV%');
		}
		if($devopuede){
			$grid->wbotonadd(array('id'=>'bdevolu', 'img'=>'images/regresar.jpg', 'alt' => 'Devolver Factura/Nota de Credito',    'tema'=>'anexos', 'label'=>'N.Credito'));
		}
		$grid->wbotonadd(array('id'=>'bcobro', 'img'=>'images/ventafon.png', 'alt' => 'Cobrar doc. pendiente','tema'=>'anexos', 'label'=>'Cobrar'));

		$botrest = $this->botonesresta();
		if ( !empty($botrest)){
			foreach ( $botrest as $bt ){
				$grid->wbotonadd($bt);
			}
		}

		if($this->datasis->sidapuede('SMOV','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'nccob', 'img'=>'images/check.png', 'alt' => 'Nota de credito a factura pagada', 'label'=>'NC a Factura Cobrada'));
		}

		$inserta = $this->datasis->traevalor('SFACINSERTA','DB donde insertar factura', 'SFAC');
		if ( $inserta ){
			if($this->datasis->sidapuede('SFACOTR','factercero%')){
				$grid->wbotonadd(array('id'=>'factercero', 'img'=>'images/check.png', 'alt' => 'Facturar Externa', 'label'=>'Factura Externa'));
			}
		}

		$inserta = $this->datasis->traevalor('SFACDBTRAE','DB de donde trae facturas','SFAC');
		if ( $inserta ){
			$grid->wbotonadd(array('id'=>'factmaster', 'img'=>'images/check.png', 'alt' => 'Traer Facturar', 'label'=>'Traer Factura '));
		}

		$guia = $this->datasis->traevalor('SFACUGUIA','Usa guias de movilizacion','SFAC');
		if ( $guia == 'S' ){
			$grid->wbotonadd(array('id'=>'meteguia', 'img'=>'images/check.png', 'alt' => 'Asignar guia de movilizacion', 'label'=>'Guia de movilizacion'));
		}

		$fiscal=$this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z (s/N)','SFAC');
		if($fiscal=='S'){
			$WpAdic .= "<tr><td>
				<div class=\"anexos\">
					<table cellpadding='0' cellspacing='0' style='width:188px;text-align:center;border:0;margin:0;padding:0'>
						<tr>
							<td colspan='3' style='font-size:0.9em;border:0;margin:0;padding:0'><b>Operaciones para la impresora fiscal</b></td>
						</tr><tr>
							<td style='width:33.33%;vertical-align:top;'><div class='botones' style='text-align:center'><a href='#' style='width:100%;font-size:0.9em;' id='bcierrex' title='Imprimir cierre X'>Cierre X</a></div></td>
							<td style='width:33.33%;vertical-align:top;'><div class='botones' style='text-align:center'><a href='#' style='width:100%;font-size:0.9em;' id='bcierrez' title='Imprimir cierre Z'>Cierre Z</a></div></td>
							<td style='width:33.33%;vertical-align:top;'><div class='botones' style='text-align:center'><a href='#' style='width:100%;font-size:0.9em;' id='bfanular' title='Anular transacci&oacute;n pendiente en impresora fiscal'>Anular</a></div></td>
						</tr>
					</table>
				</div>
			</td></tr>";
		}

		$sfacman   =  $this->datasis->traevalor('SFACMANUAL','Permitir facturas manuales (S/N)','SFAC');
		if($sfacman=='S' && $sidaincluir){
			$WpAdic .= "<tr><td>
				<div class=\"anexos\">
					<table cellpadding='0' cellspacing='0' style='width:188px;text-align:center;border:0;margin:0;padding:0'>
						<tr>
							<td style='width:50%;vertical-align:top;'><div class='botones' style='text-align:center'><a href='#' style='width:100%;font-size:0.9em;color:olive' id='fmanual'  title='Factura Manual'    >Fac. Manual</a></div></td>
							<td style='width:50%;vertical-align:top;'><div class='botones' style='text-align:center'><a href='#' style='width:100%;font-size:0.9em;color:olive' id='fdmanual' title='Devolucion Manual' >Dev. Manual</a></div></td>
						</tr>
					</table>
				</div>
			</td></tr>";
		}


		$WpAdic .= $this->wpadicional();

		$grid->setWpAdicional($WpAdic);

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita' ,  'title'=>'Agregar Factura Fecha '.date('d/m/Y')),
			array('id'=>'scliexp',  'title'=>'Ficha de Cliente' ),
			array('id'=>'fshow'  ,  'title'=>'Mostrar registro' ),
			array('id'=>'fborra' ,  'title'=>'Anula Factura'    ),
			array('id'=>'fncob'  ,  'title'=>'NC a factura cobrada'),
			array('id'=>'fsclisel', 'title'=>'Seleccionar cliente'),
			array('id'=>'fedsmov',  'title'=>'Cobrar factura'),
			array('id'=>'fsfacau',  'title'=>'Autorizaci&oacute;n de venta')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$funciones .= '
		function litlote(el, val, opts){
			var link=\'<div><a href="#" onclick="titlote(\'+"\'"+val.rowId+"\'"+\');">*</a>\'+el+ \'</div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['modulo']       = 'SFAC';
		$param['listados']     = $this->datasis->listados('SFAC', 'JQ');
		$param['otros']        = $this->datasis->otros('SFAC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	function wpadicional(){
		return '';
	}
	
	// Botones de Restaurante
	function botonesresta(){
		return array();
	}

	//******************************************************************
	// Ventana principal de facturacion de servicios
	function jqmes(){
		$mModulo='SFAC';

		$grid = $this->defgrid( false, 'false' );
		$grid->setAdd(false);
		#Set url
		$grid->setUrlput(site_url($this->url.'setdatam/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatam/'));
		$grid->setTitle('Facturacion de Servicio Mensual');

		//$grid->params['editable'] = 'true';

		$param['grids'][] = $grid->deploy();
		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'cobroser' ,'img' =>'images/agrega4.png',              'alt' => 'Cobro de Servicio','label'=>'Cobro de Servicio'));
		$grid->wbotonadd(array('id'=>'imptxt'   ,'img' =>'assets/default/images/print.png', 'alt' => 'Imprimir Servicio','label'=>'Imprimir Factura/Estado de Cuenta'));
		$grid->wbotonadd(array('id'=>'precierre','img' =>'images/dinero.png',               'alt' => 'Cierre de Caja'   ,'label'=>'Cierre de Caja'));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fcobroser', 'title'=>'Cobro de servicio'  ),
			array('id'=>'fcobrogas', 'title'=>'Cobro de servicio de Gas'  ),
			array('id'=>'fimpser'  , 'title'=>'Imprimir Factura'   ),
			array('id'=>'fborra'   , 'title'=>'Anula Factura'      ),
			array('id'=>'scliexp'  , 'title'=>'Ficha de Cliente'   )
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		//$param['listados']     = $this->datasis->listados('SFAC', 'JQ');
		//$param['otros']        = $this->datasis->otros('SFAC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = 'Cobro de Servicio';
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Ventana principal de facturacion de gas
	//
	function jqgas(){
		$mModulo='SFAC';

		$grid = $this->defgrid( false, 'false' );
		$grid->setAdd(false);
		#Set url
		$grid->setUrlput(site_url($this->url.'setdatam/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatam/'));
		$grid->setTitle('Facturacion de Servicio de Gas');

		//$grid->params['editable'] = 'true';

		$param['grids'][] = $grid->deploy();
		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( 
			$param['grids'][0]['gridname'], 
			$param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'cobrogas' ,'img' =>'images/agrega4.png',              'alt' => 'Cobro de Servicio','label'=>'Cobro de Gas'));
		$grid->wbotonadd(array('id'=>'imptxt'   ,'img' =>'assets/default/images/print.png', 'alt' => 'Imprimir Servicio','label'=>'Imprimir Factura'));
		$grid->wbotonadd(array('id'=>'precierre','img' =>'images/dinero.png',               'alt' => 'Cierre de Caja'   ,'label'=>'Cierre de Caja'));
		$grid->wbotonadd(array('id'=>'gasanula', 'img' =>'images/elimina4.png',             'alt' => 'Anular Factura'   ,'label'=>'Anular Factura'));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fcobrogas', 'title'=>'Cobro de servicioc de Gas'  ),
			array('id'=>'fimpser'  , 'title'=>'Imprimir Factura'   ),
			array('id'=>'fborra'   , 'title'=>'Anula Factura'      ),
			array('id'=>'scliexp'  , 'title'=>'Ficha de Cliente'   )
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = 'Cobro de Servicio de GAS';
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Cobro de Factrua
	function cfactura($id){
		$id        = intval($id);
		$vreduiva  = 'N'; 
		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N','HRES'));
		$this->aplicadesc($id);

		$mSQL = '
			SELECT a.numero, a.tipo_doc, a.totalg, a.totals, a.cod_cli, b.nombre,b.rifci,
				   a.manual,a.factura,a.montasa,a.reduiva,a.rebamonto, a.descuento, descutot, aplicadesc
			FROM sfac a
			JOIN scli b ON a.cod_cli=b.cliente
			WHERE a.id='.$id.' AND referen="P" AND MID(a.numero,1,1)="_"';
		$rowval = $this->datasis->damerow($mSQL);
		
		
		if(empty($rowval)){
			echo 'Documento no cobrable';
			return false;
		}
		$numero = $this->datasis->dameval('SELECT numero FROM sfac WHERE id='.$id);
		$this->arreglarest($numero);

		$sfpas = array();
		if($rowval['tipo_doc']=='D'){
			$dbfactura = $this->db->escape($rowval['factura']);
			if($vreduiva=='S'){
				$rowval['reduiva'] = $this->datasis->dameval("SELECT reduiva FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura}");
				$rowval['reduiva'] = floatval($rowval['reduiva']);
			}
			$mSQL   = '
					SELECT a.tipo,a.monto,b.nombre 
					FROM sfpa AS a 
					JOIN tarjeta AS b ON a.tipo=b.tipo 
					WHERE numero='.$dbfactura.' AND tipo_doc="FE"';
			$query = $this->db->query($mSQL);
			if($query->num_rows()>0){
				foreach($query->result_array() as $row){
					$sfpas[] = $row;
				}
			}
		}
		
		$this->rapyd->load('fields');
		$tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');

		$tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo="S" AND mostrar="S" ORDER BY nombre');
		$tipo->option('DF','DIFERENCIA');
		$tipo->db_name     = 'tipo';
		$tipo->rel_id      = 'sfpa';
		$tipo->updateValue = 'EF';
		$tipo->style       = 'width:80px;';
		$tipo->onchange    = 'sfpatipo(<#i#>)';
		$tipo->status      = 'modify';
		$tipo->build();

		$moneda = new inputField('Monda <#o#>', 'moneda_<#i#>');
		$moneda->db_name = 'moneda';
		$moneda->rel_id  = 'sfpa';
		$moneda->size    = 5;
		$moneda->rule    = 'required';
		$moneda->status  = 'modify';
		$moneda->build();

		$numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$numref->size    = 20;
		$numref->db_name = 'num_ref';
		$numref->rel_id  = 'sfpa';
		$numref->rule    = 'condi_required|callback_chtipo[<#i#>]';
		$numref->status  = 'modify';
		$numref->build();

		$percep = new hiddenField('Percepcion <#o#>', 'percep_<#i#>');
		$percep->size      = 8;
	    $percep->db_name   = 'percepcion';
		$percep->rel_id    = 'sfpa';
		$percep->rule      = '';
		$percep->css_class = 'inputnum';
		$percep->status    = 'modify';
		$percep->build();
		
		$igtf = new inputField('IGTF <#o#>', 'igtf_<#i#>');
		$igtf->size      = 8;
		$igtf->db_name   = 'igtf';
		$igtf->rel_id    = 'sfpa';
		$igtf->css_class = 'inputnum';
		$igtf->rule      = '';
		$igtf->status    = 'modify';
		$igtf->readonly  = true;
		$igtf->type      = 'inputhidden';
		$igtf->build();

		$banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$banco->db_name = 'banco';
		$banco->rel_id  = 'sfpa';
		$banco->style   = 'width:200px;';
		$banco->rule    = 'condi_required|callback_chtipo[<#i#>]';
		$banco->option('','Ninguno');
		$banco->options('
			SELECT cod_banc,nomb_banc
			FROM tban WHERE cod_banc<>"CAJ" AND activo="S"
			UNION ALL
			SELECT a.codbanc,CONCAT_WS(" ",TRIM(a.banco),a.numcuent)
			FROM banc  AS a
			JOIN tban  AS b ON a.tbanco=b.cod_banc
			WHERE a.tbanco <> "CAJ" AND  b.activo="S"
			ORDER BY nomb_banc');
		$banco->status = 'modify';
		$banco->build();

		$monto = new inputField('Monto <#o#>', 'monto_<#i#>');
		$monto->db_name    = 'monto';
		$monto->css_class  = 'inputnum';
		$monto->rel_id     = 'sfpa';
		$monto->size       = 15;
		$monto->rule       = 'required|mayorcero';
		$monto->showformat = 'decimal';
		$monto->status     = 'modify';
		$monto->onkeyup    = 'sfpadolar(<#i#>)';
		$monto->build();

		$requerido = new inputField('Requerido <#o#>', 'requerido_<#i#>');
		$requerido->db_name    = 'montod';
		$requerido->rel_id     = 'sfpa';
		$requerido->size       = 15;
		$requerido->readonly   = true;
		$requerido->type       = 'inputhidden';
		$requerido->showformat = 'decimal';
		$requerido->status     = 'modify';
		$requerido->build();

		$montod = new inputField('Divisa <#o#>', 'montod_<#i#>');
		$montod->db_name    = 'montod';
		$montod->css_class  = 'inputnum';
		$montod->rel_id     = 'sfpa';
		$montod->size       = 10;
		$montod->showformat = 'decimal';
		$montod->status     = 'modify';
		$montod->onkeyup    = 'sfpabolivar(<#i#>)';
		$montod->style      = 'background-color: #FFFFE5'; 
		$montod->build();

		$observa         = new textareaField('Observaci&oacute;n', 'observa');
		$observa->cols   = 50;
		$observa->rows   = 2;
		$observa->status = 'modify';
		$observa->build();

		$pagacon = new inputField('Paga con', 'pagacon');
		$pagacon->css_class   = 'inputnum';
		$pagacon->size        = 15;
		$pagacon->insertValue = '0.00';
		$pagacon->onkeyup     = 'fvuelto(\'B\')';
		$pagacon->status      = 'modify';
		$pagacon->build();

		$pagacond = new inputField('Paga con $', 'pagacond');
		$pagacond->css_class   = 'inputnum';
		$pagacond->size        = 10;
		$pagacond->insertValue = '0.00';
		$pagacond->onkeyup     = 'fvuelto(\'D\')';
		$pagacond->status      = 'modify';
		$pagacond->build();

		$mmanual = $rowval['manual'];
		if ($mmanual <> 'S') $mmanual = 'N';

		$data=array(
			'id'         => $id,
			'fmonto'     => $monto->output,
			'fmontod' 	 => $montod->output,
			'fmoneda'    => $moneda->output,
			'ftipo'      => $tipo->output,
			'frequerido' => $requerido->output,
			'fpercep'    => $percep->output,
			'figtf'      => $igtf->output,
			'fnumref'    => $numref->output,
			'fbanco'     => $banco->output,
			'fpagacon'   => $pagacon->output,
			'fpagacond'  => $pagacond->output,
			'fobserva'   => $observa->output,
			'tipo_doc'   => $rowval['tipo_doc'],
			'totalg'     => $rowval['totalg'],
			'totals'     => $rowval['totals'],
			'cod_cli'    => $rowval['cod_cli'],
			'nombre'     => $rowval['nombre'],
			'rifci'      => $rowval['rifci'],
			'afecta'     => $rowval['factura'],
			'url'        => site_url($this->url.'dataeditcfac/'.$mmanual.'/update/'.$id),
			'sfpas'      => $sfpas,
			'montasa'    => $rowval['montasa'],
			'descuento'  => $rowval['descuento'],
			'referen'    => 'E',
			'nbono'      => $this->datasis->dameval('SELECT numero FROM restbono WHERE factura="'.$rowval['numero'].'"'),
			'descutot'   => $rowval['descutot'],
		);

		$this->load->view('view_sfac_cobro',$data);
	}

	//******************************************************************
	// Aplica Descuento
	function aplicadesc($id){
		$mSQL = '
			SELECT a.numero, a.tipo_doc, a.totalg, a.totals, a.cod_cli, b.nombre,b.rifci,
				   a.manual,a.factura,a.montasa,a.reduiva,a.rebamonto, a.descuento, descutot, aplicadesc
			FROM sfac a
			JOIN scli b ON a.cod_cli=b.cliente
			WHERE a.id='.$id.' AND referen="P" AND MID(a.numero,1,1)="_"';
		$sfac = $this->datasis->damereg($mSQL);

		if(empty($sfac)) return;
		if($sfac['aplicadesc']) return;
		if($sfac['descutot']<=0) return;

		// Pasa a porcentaje
		$descu = $sfac['descutot']*100/$sfac['totalg'];
	
		// Todo bien aplica el descuento
		$this->aplides($sfac['numero'], $descu);
		$this->db->query('UPDATE sfac SET aplicadesc=1 WHERE id='.$id);
		return;
	}

	//******************************************************************
	// Devolucion de Lotes
	function devlotes($a) {
		$num = str_pad(intval($a), 8, "0", STR_PAD_LEFT);
		$mSQL = "
			SELECT b.lote, b.cana, b.codigoa, b.lote
			FROM sfac   a
			JOIN sitems b ON b.tipoa='F' AND b.numa=a.factura
			WHERE tipo_doc='D' AND numero='${num}'
		";
		$bd = $this->datasis->dameareg($mSQL);
		foreach ($bd as $dt) {
			$dblote   = $this->db->escape($dt['lote']);
			$dbcodigo = $this->db->escape($dt['codigoa']);

			$mSQL = "
			SELECT id, existen, vence 
			FROM lotesinv 
			WHERE codigo=${dbcodigo} && lote=${dblote}"; 
			$bd2 = $this->datasis->damereg($mSQL);
			
			if(!empty($bd2)){
				$mSQL = "
				SELECT id, existen, vence 
				FROM lotesinv 
				WHERE codigo=${dbcodigo} AND lote=${dblote} AND consig='N'"; 
				
				$val  = $this->datasis->damereg($mSQL); 
				if(empty($val)) {
					$datos=array(
						'codigo'  => $dt['codigoa'],
						'alma'    => '0001',
						'lote'    => $dt['lote'],
						'vence'   => $bd2['vence'],
						'existen' => $dt['cana'],
						'precio'  => '0,00',
						'consig'  => 'N',
						'ubica'   => '0'
					);
					$this->db->insert('lotesinv',$datos);
				} else {
					if($val['existen']>0) { 
						$existen = $val['existen']; 
					} else { 
						$existen = 0;
					}
					$cantnew = $existen+$dt['cana']; 
					$datos   = array('existen'=>$cantnew); 
					$this->db->where('id',$val['id']);
					$this->db->update('lotesinv',$datos);
				}
			} else {
				$datos=array(
					'codigo' => $dt['codigoa'],
					'alma'   => '0001',
					'lote'   => $dt['lote'],
					'vence'  => '000-00-00',
					'existen'=> $dt['cana'],
					'precio' => '0,00',
					'consig' => 'N',
					'ubica'  => '0'
				);
				$this->db->insert('lotesinv',$datos);
			}
		}
	}

	//******************************************************************
	// Devolucion de Lotes
	function devlotes2($a) {
		$bd = $this->datasis->dameareg("SELECT lote, cana, codigoa FROM sitems WHERE numa=${a}");
		foreach ($bd as $dt) {
			$dbcodigoa = $this->db->escape($dt['codigoa']);
			$dblote    = $this->db->escape($dt['lote']);
			$mSQL = "SELECT id, existen FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote} AND consig='S'"; 
			$dt2  = $this->datasis->damereg($mSQL);
			if(!empty($dt2)){
				if($dt2['existen']>0)
					$existen = $dt2['existen']; 
				else 
					$existen = 0;

				$cantnew = $existen+$bd['cana']; 
				$datos   = array('existen'=>$cantnew,'consig'=>'S');

				$this->db->where('id',$dt2['id']);
				$this->db->update('lotesinv',$datos);
			} else {
				$datos=array(
					'codigo' => $dt['codigoa'],
					'alma'   => '0001',
					'lote'   => $dt['lote'],
					'vence'  => '0000-00-00',
					'existen'=> $dt['cana'],
					'precio' => '0,00',
					'consig' => 'S',
					'ubica'  => '0');
				$this->db->insert('lotesinv',$datos);
			}
		}
	}

	//******************************************************************
	// Cobro de facturas pendientes
	function dataeditcfac($manual,$status,$id){
		$referen = $this->input->post('referen');
		$this->genesal=false;
		$mSQL='
		SELECT a.manual,a.tipo_doc,a.nombre,a.factura,a.cod_cli,b.tipo AS sclitipo,a.upago,b.rifci,
			   a.numero,a.vd,a.almacen,a.fecha,a.orden,a.bultos,a.observa,a.pagacon,a.referen,
			   a.descuento,a.totals,a.iva,a.totalg
		FROM sfac AS a
		JOIN scli AS b ON a.cod_cli=b.cliente
		WHERE a.id = '.$id;
		//#AND referen='P' AND MID(numero,1,1)='_'

		$numero = $this->datasis->dameval('SELECT numero FROM sfac WHERE id='.$id);
		$this->arreglarest($numero);

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$vreduiva = $this->datasis->traevalor('REDUIVA','Reduccion de IVA','SFAC');

			$_ivas   = $this->datasis->ivaplica();
			if($vreduiva!='S'){
				$_POST['reduiva']=0;
			}
			$reduiva = floatval($_POST['reduiva']);
			$tasag   = floatval($_ivas['tasa']);

			$row = $query->row();

			$dbnumero = $this->db->escape($row->numero);
			$snte = $this->datasis->dameval("SELECT TRIM(numero) AS v FROM snte WHERE factura=${dbnumero} LIMIT 1");
			if(strlen($snte)>0){
				$_POST['snte']=$snte;
			}else{
				$_POST['snte']='';
			}

			$_POST['pfac']      = '';
			$_POST['spre']      = '';

			$_POST['manual']    = $row->manual  ;
			$_POST['tipo_doc']  = $row->tipo_doc;
			$_POST['nombre']    = $row->nombre  ;
			$_POST['factura']   = $row->factura ;
			$_POST['cod_cli']   = $row->cod_cli ;
			$_POST['sclitipo']  = $row->sclitipo;
			$_POST['upago']     = $row->upago   ;
			$_POST['rifci']     = $row->rifci   ;
			$_POST['vd']        = $row->vd      ;
			$_POST['almacen']   = $row->almacen ;
			$_POST['fecha']     = dbdate_to_human($row->fecha);
			$_POST['orden']     = $row->orden   ;
			$_POST['bultos']    = $row->bultos  ;
			$_POST['observa']   = $row->observa ;
			$_POST['pagacon']   = $row->pagacon ;
			$_POST['descuento'] = $row->descuento;
			$_POST['totals']    = $row->totals  ;
			$_POST['iva']       = $row->iva     ;
			$_POST['totalg']    = $row->totalg  ;

			if ( $referen == 'C' ) $_POST['referen'] = 'C';

			$campos = array(
				'codigoa','lote','desca','detalle','cana','preca','descu',
				'tota','precio1','precio2','precio3','precio4',
				'itiva','sinvpeso','sinvtipo','combo','despacha','itbarra'
			);

			$mSQL='
			SELECT a.codigoa,a.lote,b.descrip AS desca,a.detalle,a.cana, a.preca, 
				   a.descu, a.tota,b.precio1,b.precio2,b.precio3,b.precio4,a.iva itiva, 
				   TRIM(a.despacha) AS despacha,b.peso AS sinvpeso,b.tipo AS sinvtipo,
				   a.combo, TRIM(a.barra) AS itbarra
			FROM sitems AS a
			JOIN sinv   AS b ON a.codigoa=b.codigo
			WHERE tipoa="'.$row->tipo_doc.'" AND numa="'.$numero.'"';
			$qq = $this->db->query($mSQL);
			foreach($qq->result_array() as $i=>$itrow){
				foreach($campos as $cam){
					$ind="${cam}_${i}";
					$_POST[$ind] = $itrow[$cam];
				}
			}
			$this->dataedit();
		}
	}

	//******************************************************************
	// Arregla la cuenta de restaurante
	function arreglarest($numero){
		// Borra las devoluciones
		$mSQL = '
			SELECT codigoa, SUM(cana) cana 
			FROM sitems 
			WHERE tipoa="F" AND numa="'.$numero.'"
			GROUP BY codigoa
			HAVING cana=0';
		$borra = $this->datasis->dameareg($mSQL);
		if (!empty($borra)){
			foreach($borra as $item){
				$this->db->query('DELETE FROM sitems WHERE tipoa="F" AND numa="'.$numero.'" AND codigoa='.$this->db->escape($item['codigoa']));
			}
		}
		
		$mSQL = '
			SELECT codigoa, TRUNCATE(ABS(SUM(cana)),0) cana 
			FROM sitems 
			WHERE tipoa="F" AND numa="'.$numero.'" AND cana < 0
			GROUP BY codigoa';
		$borra = $this->datasis->dameareg($mSQL);
		if (!empty($borra)){
			foreach($borra as $item){
				// Elimina tantos como den positivo
				$this->db->query('DELETE FROM sitems WHERE tipoa="F" AND cana>0 AND numa="'.$numero.'" AND codigoa='.$this->db->escape($item['codigoa']).' LIMIT '.$item['cana']);
				$this->db->query('DELETE FROM sitems WHERE tipoa="F" AND cana<0 AND numa="'.$numero.'" AND codigoa='.$this->db->escape($item['codigoa']));
			}
		}
		// dolariza

		$this->totalizaf($numero);
	}
	
	//******************************************************************
	// Totaliza las factura
	function totalizaf($dbnuma){
		if (empty($dbnuma)) return;
		$mSQL = "
			UPDATE sfac aa JOIN
			(
				SELECT a.tipoa, a.numa, 
				sum(a.tota) itotals, 
				round(sum(a.tota*(100+a.iva)/100),2) itotalg, 
				round(sum(a.tota*(100+a.iva)/100),2)-sum(a.tota) impu,
				sum(tota*(a.iva=0)) iexento,
				sum(a.totad) itotalsd, 
				round(sum(a.totad*(100+a.iva)/100),2) itotalgd, 
				round(sum(a.totad*(100+a.iva)/100),2)-sum(a.totad) impud,
				sum(totad*(a.iva=0)) iexentod
				FROM sitems a
				JOIN sfac   b  ON a.tipoa=b.tipo_doc AND a.numa = b.numero
				WHERE a.tipoa='F' AND a.numa = '${dbnuma}'
				GROUP BY a.numa
			) bb ON aa.numero = bb.numa AND aa.tipo_doc = bb.tipoa
			SET
			aa.totals   = bb.itotals,
			aa.totalg   = bb.itotalg,
			aa.iva      = bb.impu,
			aa.exento   = bb.iexento, 
			aa.tasa     = bb.impu,
			aa.montasa  = bb.itotals-bb.iexento,
			aa.totalsd  = bb.itotalsd,
			aa.totalgd  = bb.itotalgd,
			aa.ivad     = bb.impud,
			aa.exentod  = bb.iexentod,
			aa.montasad = bb.itotalsd-bb.iexentod
			WHERE aa.tipo_doc='F' AND aa.numero = '${dbnuma}'";
		$this->db->query($mSQL);
		return;
	}

	//******************************************************************
	// Funciones de los Botones
	function bodyscript($grid0, $grid1){
		// Crea la opcion de autorizacion de facturas
		$this->datasis->creaentmenus( 'SFACOTR', 'sfacautoriza', 'Autorizar',          'Autorizar precios' );
		$this->datasis->creaentmenus( 'SFACOTR', 'factercero',   'Factura Externa',    'Inserta factura en otra empresa' );
		$this->datasis->creaentmenus( 'SFACOTR', 'facvence',     'Vencimiento',        'Cambia la fecha de vencimiento' );
		$this->datasis->creaentmenus( 'SFACOTR', 'devcamb',      'Dev/Cambio/Cliente', 'Devolucion con cambio de Cliente' );
		$this->datasis->creaentmenus( 'SFACOTR', 'numfiscal',    'Renumerar Control',  'Renumerar control fiscal' );

		$bodyscript = '<script type="text/javascript">';
			$ngrid = '#newapi'.$grid0;
			$ngrid1 = '#newapi'.$grid1;

			$bodyscript.= '
			function tconsulta(transac) {
				if (transac) {
					window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
					$.prompt("<h1>Transacci&oacute;n invalida</h1>");
				}
			}; ';

			// Cambia el Lote
			$bodyscript.= '
			function titlote(id) {
				var opciones = "";
				$.post("'.site_url($this->url.'buscalotes').'/" + id,
					function (data) {
						opciones = data;

						$.prompt("<h1>Cambiar lote </h1>" + opciones, {
							buttons: { Aceptar: true, Cancelar: false },
							submit: function (e, v, m, f) {
								if (v) {
									$.post("'.site_url($this->url.'camlote').'",
										{ "id": id, "lote": f.mlote },
										function (data) {
											alert(data);
										}
									);
								}
							}
						});
					}
				);
			}; ';

			// Muestra Edo de Cuenta Hotel
			$bodyscript.= '
			function impriedo(localiza) {
				window.open("'.site_url('reportes/ver/HCONEDO').'/" + localiza, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
		} ';

			// Muestra nota de entrega
			$bodyscript.= '
			function snteshw(snteid) {
				window.open(\''.site_url('ventas/snte/dataedit/show').'/\'+snteid, \'_blank\', \'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		} ';

			$bodyscript.= $this -> jqdatagrid -> bsshow('sfac', $ngrid, $this -> url);

			$bodyscript.= '
			function sfacrecarga() {
				$("'.$ngrid.'").trigger("reloadGrid");
			}; ';

			$nependientes = $this -> datasis -> dameval('SELECT COUNT(*) FROM snte WHERE (factura IS NULL OR factura = "") AND tipo_doc = "NE"');

			$bodyscript.= '
			function sfacadd() {
				$.post(xurl + "/N/create",
					function (data) {
						$("#fimpser").html("");
						$("#fedita").dialog({ title: "Agregar Factura Fecha '.date('d/m/Y').'" });
						$("#fedita").html(data);
						$("#fedita").dialog("open");
						$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
						$("#cod_cli").focus(); ';

						$bodyscript.= '
					});
			}; ';


			$bodyscript.= '
			function sfacedit() {
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					if (ret.referen == "P") {
						$.post(xurl + "/" + ret.manual + "/modify/" + id, function (data) {
							$("#fborra").html("");
							$("#fimpser").html("");
							$("#fedita").html(data);
							$("#fedita").dialog("open", { title: "Editar documento" });
							$("#cod_cli").focus();
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show(); ';

							$bodyscript.= '
							//bloqueosnte();
						});
					} else {
						$.prompt("<h1>Solo se pueden modificar las facturas pendientes</h1>");
					}
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}; ';

			$bodyscript.= 'function devitload(id){$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this -> url.'getdatait/').'/"+id+"/", page:1}); $(gridId2).trigger("reloadGrid");}';

			//$forma = $this->datasis->dameval('SELECT nombre FROM formatos WHERE descrip = "correo" AND nombre LIKE "FACTURA%"');
			//if ( empty($forma) )
			$forma = 'FACTURA';
			$bodyscript.= '
			$("#bcorreo").click(function () {
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					if (ret.nfiscal.trim() != "") {
						var mgene = {
							state0: {
								html: "<h1>Enviar notificaci&oacute;n por email?</h1>",
								buttons: { Cancelar: false, Aceptar: true },
								focus: 1,
								submit: function (e, v, m, f) {
									if (v) {
										e.preventDefault();
										$.prompt.goToState("state2");
										$.post(\''.site_url('formatos/archivo/'.$forma).'/\'+id+\'/COPIA\',
										function (adjunto) {
												$.post("'.site_url($this->url.'notifica').'",
													{ reg: id, forma: "FACTURA", "adjunto": adjunto }).done(
														function (data) {
															$.prompt.goToState("state1");
														});
											});
										return false;
									}
								}
							},
							state1: {
								html: "<h2>Env&iacute;o efectuado!</h2> ",
								buttons: { Salir: 0 },
								focus: 1,
								submit: function (e, v, m, f) {
									$.prompt.close();
								}
							},
							state2: {
								html: "<h2>Realizando el env&iacute;o...</h2> ",
								buttons: {},
								focus: 1
							}
						};
						$.prompt(mgene);
					} else {
						$.prompt("<h1>Debe introducir el n&uacute;mero fiscal</h1>");
					}
				} else { $.prompt("<h1>Por favor Seleccione una Factura</h1>"); }
			}); ';

			$bodyscript.= '
			function sfacdel() {
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					if (ret.tipo_doc != "X" || (ret.manual == "S" && ret.tipo_doc == "X")) {
						var tfpago = (ret.manual == "S" && ret.tipo_doc == "X") ? "eliminar" : "anular";
						var cfpago = "<span>Seguro desea " + tfpago + " el documento " + ret.tipo_doc + ret.numero + " a nombre de " + ret.nombre + "?</span>";
						var d = new Date();
						var mes = d.getMonth() + 1;
						var dia = d.getDate();
						if (mes < 10) mes = "0" + mes;
						if (dia < 10) dia = "0" + dia;
						var hoy = d.getFullYear() + "-" + mes + "-" + dia;

						if (ret.referen != "C" && ret.referen != "P" && ret.tipo_doc == "F" && ret.fecha == hoy) {
							//cfpago = cfpago + "<p style=\'text-align:center;font-size:1.4em\'>Conservar pago: <input type=\'checkbox\' name=\'cpago\' value=\'S\' title=\'Convierte la forma de pago en un anticipo de cliente\'></p>";
						}

						$.prompt(cfpago, {
							title: "<span style=\'color:red;\'>Confirmaci&oacute;n</span>",
							buttons: {
								\'Continuar\': true, \'Cancelar\':false },
						submit: function(e, v, m, f) {
									if (v) {
										var datapos = {};
										if (typeof f.cpago !== \'undefined\'){
										datapos = { cpago: "S" };
									}
									$.post(xurl + "/do_delete/" + id, datapos, function (data) {
										$("#fedita").html("");
										$("#fimpser").html("");
										try {
											var json = JSON.parse(data);
											if (json.status == "A") {
												$("'.$ngrid.'").trigger("reloadGrid", [{ current: true }]);
												return true;
											} else {
												apprise(json.mensaje);
											}
										} catch (e) {
											$("#fborra").html(data);
											$("#fborra").dialog("open");
											$("'.$ngrid.'").trigger("reloadGrid", [{ current: true }]);
										}
										$("'.$ngrid.'").trigger("reloadGrid", [{ current: true }]);
									});
								}
							},
							focus: 0,
							defaultButton: 0
						});

					} else {
						$.prompt("<h1>El documento elegido ya esta anulado</h1>");
					}

				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}; ';

			$bodyscript.= '
			function printotin(id) {
				window.open(\''.site_url($this -> url.'dataprintotin').'/modify/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
		} ';

			$bodyscript.= '
			function printsmov(id) {
				window.open(\''.site_url($this -> url.'dataprintsmov').'/modify/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
		} ';

			// Devolucion con cambio de cliente
			if ($this -> datasis -> sidapuede('SFACOTR', 'devcamb%')) {
				$bodyscript.= '
				function devcamb() {
					var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id > 0) {
						var ret = $("'.$ngrid.'").getRowData(id);
						var cod_cli = null;
						$.prompt("<h1>Cambio de cliente y Devolucion:</h1><br/><table><tr><td>Factura:</td><td>" + ret.numero + "</td></tr><tr><td>Cliente:</td><td>" + ret.cod_cli + "</td></tr><tr><td>Nombre:</td><td>" + ret.nombre + "</td></tr></table><br/><div id=\'tono\'>Cliente Nuevo: <input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></div><div id=\'mnombrec\'></div><br/><input id=\'mid\' name=\'mid\'  type=\'hidden\'>", {
							buttons: { Continuar: true, Cancelar: false },
							position: {
								width: 450, arrow: \'lm\'},
						submit: function(e, v, m, f) {
									if (v) {
										$.ajax({
											url: "'.site_url($this->url.'devcamb').'",
											type: "POST", dataType: "json",
											data: { "idscli": f.mid, "id": id },
											success: function (data) {
												if (data.status == "A") {
													var scrollPosition = $("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop();
													$("#newapi'.$grid0.'").trigger("reloadGrid", [{ current: true }]);
													$("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop(scrollPosition);
												} else {

												}
												alert(data.msj);
											}
										});
									}
								},
								loaded: function (e) {
									$("#mcliente").autocomplete({
										appendTo: "#tono", delay: 600, autoFocus: true,
										source: function (req, add) {
											$.ajax({
												url: "'.site_url('ajax/buscascli').'",
												type: "POST", dataType: "json",
												data: { "q": req.term },
												success:
													function (data) {
														var sugiere = [];
														if (data.length == 0) {
															$("#mnombrec").text("");
															$("#mid").val("");
														} else {
															$.each(data, function (i, val) { sugiere.push(val); });
														}
														add(sugiere);
													},
											});
										},
										minLength: 2,
										select: function (event, ui) {
											var tdirec;
											$("#cod_cli").attr("readonly", "readonly");
											$("#mnombrec").text(ui.item.nombre);
											$("#mid").val(ui.item.id);
											setTimeout(function () { $("#cod_cli").removeAttr("readonly"); }, 1500);
										}
									});
								}
							});
					} else {
						$.prompt("<h1>Por favor Seleccione una Factura</h1>");
					}
				}; ';
			}

			//Busca valores por defecto
			$ufecha = $this -> datasis -> dameval('SELECT MAX(fecha) FROM sfac');
			$mSQL = 'SELECT MIN(numero) 
				FROM sfac 
				WHERE tipo_doc = "F" AND nfiscal = "" AND fecha = "'.$ufecha.'"';
			$pnumero = $this -> datasis -> dameval($mSQL);

			$mSQL = 'SELECT MAX(numero) 
				FROM sfac 
				WHERE tipo_doc = "F" AND nfiscal = "" AND fecha = "'.$ufecha.'" ';
			$fnumero = $this -> datasis -> dameval($mSQL);

			$bodyscript.= '
			function numfiscal() {
				$.prompt("<h1>Colocar controles fiscales</h1><center>\
			<table>\
				<tr>\
					<td>Tipo </td>\
					<td><input type=\'text\' id=\'mtipo\' name=\'mtipo\' value=\'F\' maxlengh=\'1\' size=\'3\' > Tipo de documento (F/D)</td>\
				</tr><tr>\
					<td>Factura inicial </td>\
					<td><input type=\'text\' id=\'mdesde\' name=\'mdesde\' value=\''.$pnumero.'\' maxlengh=\'8\' size=\'10\' ></td>\
				</tr><tr>\
					<td>Nro de Control inicial</td>\
					<td><input type=\'text\' id=\'mnfiscal\' name=\'mnfiscal\' value=\'\' maxlengh=\'25\' size=\'10\' ></td>\
				</tr><tr>\
					<td>Nro de factura final</td>\
					<td><input type=\'text\' id=\'mhasta\' name=\'mhasta\' value=\''.$fnumero.'\' maxlengh=\'8\' size=\'10\' ></td>\
				</tr>\
			</table>\
			</center><br />", {
					buttons: { Guardar: true, Cancelar: false },
					submit: function (e, v, m, f) {
						if (v) {
							if (f.mnfiscal.length > 0 && f.mdesde.length > 0 && f.mhasta.length > 0) {
								$.post("'.site_url('ventas/sfac/numfiscal').'", { tipo: f.mtipo, desde: f.mdesde, nfiscal: f.mnfiscal, hasta: f.mhasta }).done(function () { $("'.$ngrid.'").trigger("reloadGrid"); });
							} else {
								alert("Colocar los numeros iniciales y finales ");
							}
						}
					}
				});
			}; ';


			/*
					$bodyscript .= '
					function numfiscal() {
						var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
						if (id)	{
							var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
							$.prompt( "<h1>Renumeracion de controles fiscales</h1><center>\
							<table>\
								<tr>\
									<td>Factura inicial </td>\
									<td>"+ret.numero+"</td></tr>\
								<tr>\
									<td>Nro de Control inicial</td>\
									<td><input type=\'text\' id=\'mnfiscal\' name=\'mnfiscal\' value=\'\' maxlengh=\'25\' size=\'15\' ></td>\
								</tr>\
								<tr>\
									<td>Nro de factura final</td>\
									<td><input type=\'text\' id=\'mhasta\' name=\'mhasta\' value=\'\' maxlengh=\'8\' size=\'15\' ></td>\
								</tr>\
							</table>\
							</center><br />", {
								buttons: { Guardar: true, Cancelar: false },
								submit: function(e,v,m,f){
									if(v){
										if( f.mnfiscal.length > 0 ) {
											$.post("'.site_url('ventas/sfac/numfiscal').'",{ id: id, nfiscal: f.mnfiscal, hasta:f.mhasta }).done(function(){$("'.$ngrid.'").trigger("reloadGrid");});
										} else {
											alert("Debe colocar un numero");
										}
									}
								}});
						} else {
							$.prompt("<h1>Por favor Seleccione un Registro</h1>");
						}
					};';
			*/

			$bodyscript.= '
			$("#bcobro").click(function () {
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var mmanual = "N";
				if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					mmanual = ret.manual;
					if (mmanual != "S") {
						mmanual = "N";
					}
					if (ret.numero.substr(0, 1) == "_" && ret.referen == "P") {
						$.prompt("<h1>Pagar Pre-Factura " + ret.numero + "</h1><center>" + ret.nombre + "<br><h2>Monto: " + nformat(ret.totalg, 2) + "</h2></center><br/>", {
							buttons: { Contado: 2, Credito: 1, Cancelar: 0 },
							submit: function (e, v, m, f) {
								if (v == 1) {
									$.post("'.site_url($this->url.'dataeditcfac/').'/" + mmanual + "/update/" + id, { "referen": "C" },
										function (data) {
											window.open(\''.site_url($this -> url.'dataprint/modify').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										$("#newapi'.$grid0.'").trigger("reloadGrid", [{ current: true }]);
											$("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop(scrollPosition);
										}
									);
								} else if (v == 2) {
									$.post("'.site_url($this->url.'cfactura').'/" + id,
										function (data) {
											$("#fedita").html(data);
											$("#fedita").dialog({ height: 410, width: 820 });

											$("#fedita").dialog("open", { title: "Cobro de documento" });
											$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").button("disable");
											$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").hide();
										}
									);
								}
							}
						});
					} else {
						$.prompt("<h1>No puede realizar esta operaci&oacute;n con el documento seleccionado</h1>");
					}
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}); ';


			// Cobro a cliente
			$bodyscript.= '
			$("#nccob").click(function () {
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					if (ret.numero.substr(0, 1) != "_" && ret.tipo_doc == "F") {
						$.post("'.site_url('finanzas/smov/ncfac').'/" + ret.numero + "/create",
							function (data) {
								$("#fncob").html(data);
								$("#fncob").dialog("open");
							}
						);
					} else {
						$.prompt("<h1>No puede realizar esta operaci&oacute;n con el documento seleccionado</h1>");
					}
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}); ';


			$bodyscript.= '$(function(){';

			$bodyscript.= '
			$("#bdevolu").click(function () {
				var id = $("'. $ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					if (ret.numero.substr(0, 1) == "_") {
						alert("Debe seleccionar una factura.");
						return false;
					}
					if (ret.tipo_doc != "F") {
						alert("Debe seleccionar una factura.");
						return false;
					}
					$.post(xurl + "/N/create", function (data) {
						$("#fimpser").html("");
						$("#fedita").dialog({ title: "Agregar Devolucion Fecha '.date('d/m/Y').'" });
						$("#fedita").html(data);
						$("#fedita").dialog("open");
						$("#factura").val(ret.numero);
						$("#tipo_doc").val("D");
						itdevolver(ret.numero);
					});
				}
			}); ';

			$bodyscript.= '
			$("#fmanual").click(function () {
				var promp = $.prompt("<span style=\'font-size:1.5em\'>Esta opci&oacute;n es para registrar facturas que fueron emitidas usando talonarios manuales, este tipo de documento no se puede imprimir, si no es este el caso <b>no debe usar esta opci&oacute;n</b>.</span>", {
					title: "Facturaci&oacute;n Manual",
					buttons: { "Continuar": true },
					submit: function (e, v, m, f) {
						$.post(xurl + "/S/create",
							function (data) {
								$("#fimpser").html("");
								$("#fedita").html(data);
								$("#fedita").dialog({ title: "Agregar Factura ******** MANUAL ********" });
								$("#fedita").dialog("open");
								$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
							});
					},
					focus: 0,
					defaultButton: 0
				});
			}); ';

			$bodyscript.= '
			$("#fdmanual").click(function () {
				var id = $("'. $ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					if (ret.numero.substr(0, 1) == "_") {
						alert("Debe seleccionar una factura.");
						return false;
					}
					if (ret.tipo_doc != "F") {
						alert("Debe seleccionar una factura.");
						return false;
					}

					var promp = $.prompt("<span style=\'font-size:1.5em\'>Esta opci&oacute;n es para registrar devoluciones que fueron emitidas usando talonarios manuales, este tipo de documento no se puede imprimir, si no es este el caso <b>no debe usar esta opci&oacute;n</b>.</span>", {
						title: "Devoluci&oacute;n Manual",
						buttons: { "Continuar": true },
						submit: function (e, v, m, f) {
							$.post(xurl + "/S/create",
								function (data) {
									$("#fimpser").html("");
									$("#fedita").html(data);
									$("#fedita").dialog({ title: "Agregar Devolución ******** MANUAL ********" });
									$("#fedita").dialog("open");
									$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
									$("#factura").val(ret.numero);
									$("#tipo_doc").val("D");
									itdevolver(ret.numero);
								});
						},
						focus: 0,
						defaultButton: 0
					});
				} else {
					alert("Debe seleccionar una factura.");
					return false;
				}
			}); ';

			$sfacimpven = $this -> datasis -> traevalor('SFACIMPVEN', 'Especifica si muestra o no la pantalla que pide control fiscal (S/N)', 'SFAC');
			$sfacimpven = trim($sfacimpven);
			if ($sfacimpven == 'N') {
				$url = $this -> _urllinkfact();
				$link_sfac = 'window.location = "'.$url.'/"+id;';
			} else {
				$link_sfac = 'window.open(\''.site_url($this -> url.'dataprint/modify').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');';
			}

			$sfacpen = $this -> datasis -> traevalor('FORMATOPEND', 'Especifica el metodo para la descarga del formato de prefactura', 'SFAC');
			if (empty($sfacpen)) $sfacpen = 'descargar';
			if ($sfacpen != 'descargar') $sfacpen = 'descargartxt';
			$bodyscript.= 'function printpend(id){
			window.location = "'.site_url('formatos/'.$sfacpen.'/FACTURA').'/" + id;
		}';

			$fiscal = $this -> datasis -> traevalor('IMPFISCAL', 'Usa Impresora Fiscal (S/N)', 'SFAC');
			// Para imprimir despacho desde aqui
			$ndespa = intval($this -> datasis -> dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre="NDESPACHO" AND proteo IS NOT NULL'));
			if ($ndespa == 0) {
				$bodyscript.= '
				$("#fimprime").click(function () {
					var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {
						var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
					if (ret.manual == "S") {
							window.open(\''.site_url($this -> url.'dataprint/modify').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
					} else if (ret.referen == "P") {
							printpend(id);
						} else {
							';
							if ($fiscal == 'S') {
								$bodyscript.= '
								if (ret.nfiscal.length == 0 && ret.referen != "P" && ret.tipo_doc != "X") {
									$.prompt("<h3>Advertencia</h3>Es posible que el documento ya este impreso y si continua se podria duplicar en la impresora f&iacute;scal, en caso de ya estar impreso solo debe colocarle n&uacute;mero y serial haciendo doble click sobre el documento, <b>confirme que NO tiene el documento impreso (" + ret.tipo_doc + ret.numero + ") y desea continuar con la impresi&oacute;n</b>", {
										buttons: { "Confirmo que NO esta impreso": 1, Cancelar: 0 },
										submit: function (e, v, m, f) {
											if (v == 1) {
												'.$link_sfac.'
											}
										}
									});
								} else {
									'.$link_sfac.'
								} ';
							} else {
								$bodyscript.= $link_sfac;
							}
							$bodyscript.= '
						}
					} else {
						$.prompt("<h1>Por favor Seleccione una Factura</h1>");
					}
				}); ';
			} else {
				$bodyscript.= '
				$("#fimprime").click(function () {
					var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {
						var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
					$.prompt("<h1>Imprimir Documento</h1>Cliente: <b>" + ret.nombre + "</b><br>Factura Nro: <b>" + ret.numero + "</b><br><br> ", {
							buttons: { Factura: 1, Despacho: 2, Salir: 0 },
							submit: function (e, v, m, f) {
								if (v == 1) {
									window.open(\''.site_url($this -> url.'dataprint/modify').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
						} else if (v == 2) {
									window.open(\''.site_url('formatos/ver/NDESPACHO').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
						}
							}
						});
					} else {
						$.prompt("<h1>Por favor Seleccione una Factura</h1>");
					}
				}); ';
			}

			$bodyscript.= '
			$("#boton2").click(function () {
				window.open(\''.site_url($this -> url.'dataedit/create').'\', \'_blank\', \'width=900,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-350)\');
			}); ';

			if ($fiscal == 'S') {
				$bodyscript.= '
				$("#bcierrex").click(function () {
					window.location = "'.site_url('formatos/descargartxt/CIERREX').'";
				}); ';

				$bodyscript.= '
				$("#bcierrez").click(function () {
					window.location = "'.site_url('formatos/descargartxt/CIERREZ').'";
				}); ';

				$bodyscript.= '
				$("#bfanular").click(function () {
					$.prompt("<h2>Esta funci&oacute;n solo anula una transacci&oacute;n pendiente en la impresora fiscal.</h2>Utilice esta funci&oacute;n <b>solo si</b> durante la impresi&oacute;n de un documento fiscal este se interrumpio por causas ajenas como una falla de luz o problemas con el papel. Esta opci&oacute;n no anula o modifica ning&uacute;n documento en el sistema.<br> <b>&iquest;Seguro desea continuar?</b>", {
						buttons: { Si: 1, No: 2 },
						submit: function (e, v, m, f) {
							if (v == 1) {
								window.location = "'.site_url('formatos/descargartxt/ANULAFIS').'";
							}
						}
					});
				}); ';
			}

			$cuantos = "<br>Empezando por la Fact: <input class='inputnum' type='text' id='porcen' name='porcen' value='10' maxlengh='10' size='6' autocomplete='off'>";
			$cuantos = "<br>Cantidad de Facturas : <input class='inputnum' type='text' id='cuantos' name='cuantos' value='10' maxlengh='10' size='6' autocomplete='off'>";


			$bodyscript.= '
			function download(filename, text) {
				var element = document.createElement("a");
				element.setAttribute("href", "data:text/plain;charset=utf-8," + encodeURIComponent(text));
				element.setAttribute("download", filename);
				element.style.display = "none";
				document.body.appendChild(element);
				element.click();
				document.body.removeChild(element);
			} ';

			$bodyscript.= '
			$("#fvarias").click(function () {
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var desde = "";
				var cana = 10;
				if (id) {
					var ret = $("'.$ngrid.'").getRowData(id);
					desde = ret.numero;

					$.prompt("<h1>Imprimir facturas por lotes</h1><br>empezando por " + desde + " '.$cuantos.'", {
						buttons: { Imprimir: 1, Directo: 2, Cancelar: 0 },
						submit: function (e, v, m, f) {
							if (v == 1) {
								window.open(\''.site_url('formatos/ver/FACBATCH').'/\'+id+\'/\'+f.cuantos, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
					} else if (v == 2) {
								download(\'directourl\',\''.strtolower($_SERVER['REQUEST_SCHEME']).'://'.$_SERVER['HTTP_HOST'].site_url('formatos/ver/FACBATCH').'/\'+id+\'/\'+f.cuantos);
					}
						}
					});
				}
			}); ';


			// Precierre
			$bodyscript.= '
			$("#precierre").click(function () {
				window.open(\''.site_url('ventas/rcaj/precierreh/').'/'.$this -> secu -> getcajero().'\', \'_blank\', \'width=900,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-350)\');
			}); ';

			// Prepara Pago o Abono
			$bodyscript.= '
			$("#cobroser").click(function () {
				$.post("'.site_url($this->url.'fcobroser').'", function (data) {
					$("#fcobroser").html(data);
				});
				$("#fcobroser").dialog("open");
			}); ';

			// Prepara Pago o Abono
			$bodyscript.= '
			$("#cobrogas").click(function () {
				$.post("'.site_url($this->url.'fcobrogas').'", function (data) {
					$("#fcobrogas").html(data);
				});
				$("#fcobrogas").dialog("open");
			}); ';

			// Anula factura de gas
			$bodyscript.= '
			$("#gasanula").click(function () {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {
					if (confirm(" Seguro desea anular la Factura?")) {
						$.post("'.site_url('ventas/mensualidad/gasanula').'/" + id, function (data) {
							$.prompt("<h1>Resultado:</h1> " + data);
							$("'.$ngrid.'").trigger("reloadGrid");
						});
					}
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}); ';


			// Factura en una tercera empresa
			$inserta = $this -> datasis -> traevalor('SFACINSERTA', 'DB donde insertar factura', 'SFAC');

			if ($inserta) {
				$asocia = explode(' ', $inserta);
				$db = $asocia[0];
				$mSQL = "SELECT codigo, descrip FROM ".$db.".sinv WHERE MID(tipo,1,1)='S' AND activo='S' ORDER BY descrip";
				$productos = $this -> datasis -> llenaopciones($mSQL, true, 'mcodigo');
				$productos = str_replace('"', "'", $productos);

				$bodyscript.= '
				$("#factercero").click(function () {
					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {
						var pantalla = {
							state0: {
								html: "<h1>Facturar en Empresa Externa</h1><br/><center>Codigo: '.$productos.'</center><br/>Porcentaje: <center><input class=\'inputnum\' type=\'text\' id=\'porcen\' name=\'porcen\' value=\'5.00\' maxlengh=\'10\' size=\'10\' ></center><br/>",
								buttons: { Aceptar: true, Cancelar: false },
								focus: 1,
								submit: function (e, v, m, f) {
									if (v) {
										if (f.mcodigo == null) {
											alert("Cancelado por el usuario"); // No se da
										} else if (f.mcodigo == "-") {
											$.prompt.goToState("state0");
										} else {
											e.preventDefault();
											$.ajax({
												url: "'.site_url($this->url.'creafromotro').'",
												global: false,
												type: "POST",
												data: ({ "id": id, "codigo": f.mcodigo, "porcen": f.porcen }),
												dataType: "text",
												async: false,
												success: function (sino) {
													$("#newapi'.$grid0.'").trigger("reloadGrid");
													$.prompt.getState(\'state1\').find(\'#in_prome1\').text(sino);
										$.prompt.goToState(\'state1\');
									},
												error: function (h, t, e) {
													$.prompt.getState(\'state1\').find(\'#in_prome1\').text("Error..marca="+f.marca+" "+e);
										$.prompt.goToState(\'state1\');
								}
											});
										}
									}
								}
							},
							state1: {
								html: "<h1><div id=\'in_prome1\'></div></h1>",
								buttons: { Volver: -1, Salir: 0 },
								submit: function (e, v, m, f) {
									if (v == 0) $.prompt.close()
									else $.prompt.goToState("state0");
									e.preventDefault();
								}
							}
						};
						$.prompt(pantalla);

					} else {
						$.prompt("<h1>Por favor Seleccione un Registro</h1>");
					}
				}); ';
			}


			// Factura desde Master
			$inserta = $this -> datasis -> traevalor('SFACDBTRAE', 'DB de donde traer facturas', 'SFAC');

			if ($inserta) {
				$asocia = explode(' ', $inserta);
				$db = $asocia[0];
				$mSQL = "SELECT numero, CONCAT(numero, ' ',cod_cli,' ', MID(nombre,1,25)) nombre  FROM ".$db.".sfac WHERE tipo_doc='F'  ORDER BY fecha DESC LIMIT 10";
				$numeros = $this -> datasis -> llenaopciones($mSQL, true, 'mnumero');
				$numeros = str_replace('"', "'", $numeros);
				$dolar = $this -> datasis -> tasafechaeu('', 'oficial');
				$bodyscript.= '
				$("#factmaster").click(function () {
					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				
				var demaster = {
						state0: {
							html: "<h1>Traer Factura de Master</h1><br/><center><table><tr><td>Factura:</td><td>'.$numeros.'</td></tr><tr><td>Porcentaje:</td><td><input class=\'inputnum\' type=\'text\' id=\'porcen\' name=\'porcen\' value=\'5.00\' maxlengh=\'10\' size=\'10\' ></td></tr><tr><td colspan=\'2\'>Convertir a Bolivares:<input type=\'checkbox\' id=\'mdolar\' name=\'mdolar\' ></td></tr><tr><td>Cambio BCV:</td><td><input class=\'inputnum\' type=\'text\' id=\'mtasa\' name=\'mtasa\' value=\''.$dolar.'\' maxlengh=\'10\' size=\'10\' ></td></tr></table></center><br/>",
							buttons: { Aceptar: true, Cancelar: false },
							position: {
								width: 500, arrow: \'lm\'},
					focus: 1,
								submit: function (e, v, m, f) {
									if (v) {
										if (f.mnumero == null) {
											alert("Cancelado por el usuario"); // No se da
										} else if (f.mnumero == "-") {
											$.prompt.goToState("state0");
										} else {
											e.preventDefault();
											$.ajax({
												url: "'.site_url($this->url.'creafrommaster').'/N/create",
												global: false,
												type: "POST",
												data: ({ "numero": f.mnumero, "porcen": f.porcen, "dolar": f.mdolar, "tasa": t.mtasa }),
												dataType: "text",
												async: false,
												success: function (data) {
													$.prompt.close();
													$("#fimpser").html("");
													$("#fedita").dialog({ title: "Agregar Factura Fecha '.date('d/m/Y').'" });
													$("#fedita").html(data);
													$("#fedita").dialog("open");
													$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
													$("#cod_cli").focus();
												},
												error: function (h, t, e) {
													$.prompt.getState(\'state1\').find(\'#in_prome1\').text("Error..marca="+f.marca+" "+e);
										$.prompt.goToState(\'state1\');
								}
											});
										}
									}
								}
							},
							state1: {
								html: "<h1><div id=\'in_prome1\'></div></h1>",
								buttons: { Volver: -1, Salir: 0 },
								submit: function (e, v, m, f) {
									if (v == 0) $.prompt.close()
									else $.prompt.goToState("state0");
									e.preventDefault();
								}
							}
						};
						$.prompt(demaster);

					}); ';
			}



			if ($this -> datasis -> sidapuede('SFACOTR', 'facvence%')) {
				$bodyscript.= '
				$("#facvence").click(function () {
					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {

						//					$.post("'.site_url($this->url.'creafromotro').'/"+id, function(data){
						//						alert("Resultado: "+data);
						//						$("'.$ngrid.'").trigger("reloadGrid");
						//					});

					} else {
						$.prompt("<h1>Por favor Seleccione un Registro</h1>");
					}
				}); ';
			}


			$bodyscript.= '
			$("#meteguia").click(function () {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id) {
					var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				$.prompt("<h1>Nro de Guia Para el Documento " + ret.numero + "</h1><center><input type=\'text\' id=\'mguia\' name=\'mguia\' value=\'\' maxlengh=\'25\' size=\'15\' ></center><br/>", {
						buttons: { Guardar: true, Cancelar: false },
						submit: function (e, v, m, f) {
							if (v) {
								if (f.mguia > 0) {
									$.post("'.site_url('ventas/sfac/meteguia').'", { id: id, guia: f.mguia }).done(function () { $("'.$ngrid.'").trigger("reloadGrid"); });
								} else {
									alert("Debe colocar un numero");
								}
							}
						}
					});
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}); ';

			$bodyscript.= '
			$("#imptxt").click(function () {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id) {
					$.post("'.site_url($this->url.'dataprintser/modify').'/" + id, function (data) {
						$("#fimpser").html(data);
					});
					$("#fimpser").dialog("open");
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}); ';

			$bodyscript.= '
			$("#fimpser").dialog({
				autoOpen: false, height: 420, width: 400, modal: true,
				buttons: {
					"Guardar": function () {
						var bValid = true;
						var murl = $("#df1").attr("action");
						$.ajax({
							type: "POST",
							dataType: "html",
							async: false,
							url: murl,
							data: $("#df1").serialize(),
							success: function (r, s, x) {
								try {
									var json = JSON.parse(r);
									if (json.status == "A") {
										$("#fimpser").dialog("close");
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										return true;
									} else {
										apprise(json.mensaje);
									}
								} catch (e) {
									$("#fimpser").html(r);
								}
							}
						})
					},
					"Imprimir": function () {
						var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
							var murl = $("#df1").attr("action");
						if (!id) {
							id = murl.split("/").pop();
						}
						//alert(id);
						location.href = "'.site_url('formatos/descargartxt/FACTSER').'/" + id;
					},
					"Cancelar": function () {
						$("#fimpser").html("");
						$(this).dialog("close");
					}
				},
				close: function () {
					$("#fimpser").html("");
				}
			}); ';

			$bodyscript.= '
			$("#fshow").dialog({
				autoOpen: false, height: 550, width: 870, modal: true,
				buttons: {
					"Desgargar PDF": function () {
						var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
						if (id) {
							var ret = $("'.$ngrid.'").getRowData(id);
							window.open(\''.site_url('formatos/descargar/FACTURA').'/\'+ret.id+\'/\'+\'COPIA\', \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
						}
					},
					"Aceptar": function () {
						$("#fshow").html("");
						$(this).dialog("close");
					},
				},
				close: function () {
					$("#fshow").html("");
				}
			}); ';

			$bodyscript.= '
			$("#fborra").dialog({
				autoOpen: false, height: 300, width: 400, modal: true,
				buttons: {
					"Aceptar": function () {
						$("#fborra").html("");
						$(this).dialog("close");
					},
				},
				close: function () {
					$("#fborra").html("");
				}
			}); ';

			$sfacforma = $this -> datasis -> traevalor('FORMATOSFAC', 'Formato de factura', 'SFAC');
			if (empty($sfacforma)) $sfacforma = 'descargar';
			//Agregar Factura



			$ancho = '870';
			//if ($this->vista == '2') $ancho = '1000';
			$bodyscript.= '
			// Funcion que guarda la factura (se saco del boton "Guardar" para poder poner el dialogo de confirmacion)
			function procederGuardar() {
				if ($("#df1").length > 0) {
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST",
						dataType: "html",
						async: false,
						url: murl,
						data: $("#df1").serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function (r, s, x) {
							try {
								var json = JSON.parse(r);
								if (json.status == "A") {
									if (json.manual == "N") {
										var id = json.pk.id;
										if (json.numero.substring(0, 1) != "_") {
											'.$link_sfac.'
										}
									} else {
										window.open(\''.site_url($this -> url.'dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
									}
									setTimeout(function () { $("#newapi'.$grid0.'").jqGrid("setSelection", json.pk.id); }, 500);
									var fnclose = $("#fedita").dialog("option", "beforeClose");
									$("#fedita").dialog("option", "beforeClose", null);
									$("#fedita").dialog("close");
									$("#fedita").dialog("option", "beforeClose", fnclose);
									$("#newapi'.$grid0.'").trigger("reloadGrid", [{ current: true }]);
									return true;
								} else {
									apprise(json.mensaje);
									$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
								}
							} catch (e) {
								$("#fedita").html(r);
								$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							}
						}
					});
				}
			}

			// Funcion que guarda la factura (se saco del boton "guardar y seguir" para poder poner el dialogo de confirmacion)
			function procederGuardarySeguir() {
				if ($("#df1").length > 0) {
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var murl = $("#df1").attr("action");
					//limpiavacio();
					$.ajax({
						type: "POST",
						dataType: "html",
						async: false,
						url: murl,
						data: $("#df1").serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function (r, s, x) {
							try {
								var json = JSON.parse(r);
								if (json.status == "A") {
									if (json.manual == "N") {
										var id = json.pk.id;
										if (json.numero.substring(0, 1) != "_") {
											'.$link_sfac.'
										}
									} else {
										window.open(\''.site_url($this -> url.'dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
									}
									$("#newapi'.$grid0.'").trigger("reloadGrid", [{ current: true }]);
									$.post("'.site_url($this->url.'dataedit').'/" + json.manual + "/create", function (data) {
										$("#fedita").html(data);
										$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
									});
									return true;
								} else {
									apprise(json.mensaje);
									$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
								}
							} catch (e) {
								$("#fedita").html(r);
								$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							}
						}
					});
				}
			}

			$("#fedita").dialog({
				autoOpen: false, height: 590, width: '.$ancho.', modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function () {
						if ($("#scliexp").dialog("isOpen") === true) {
							$("#scliexp").dialog("close");
						}
						';

						if ($nependientes > 0) {
							$bodyscript.= '
							$("<div><p style=\'font-size:12px;\'>Estimado usuario, Segun el Articulo 20 de la Providencia SNAT/2011/00071 del SENIAT, las notas de entrega deben facturarse dentro del mismo periodo de imposicion. Facture sus ordenes pendientes a tiempo para evitar inconvenientes.</p></div>").dialog({
								title: "Advertencia Legal",
								resizable: false,
								height: "auto",
								width: 400,
								modal: true,
								buttons: {
									"Entendido y Guardar": function () {
										$(this).dialog("close"); // Cierra este aviso
										procederGuardar();       // LLAMA A LA FUNCIÓN DE GUARDADO
									},
									"Cancelar": function () {
										$(this).dialog("close"); // No hace nada
									}
								}
							}); ';
						} else {
							$bodyscript.= 'procederGuardar()';
						}

						$bodyscript.= '
					},
					"Guardar y Seguir": function () {
						if ($("#scliexp").dialog("isOpen") === true) {
							$("#scliexp").dialog("close");
						} ';

						if ($nependientes > 0) {
							$bodyscript.= '
							$("<div><p style=\'font-size:12px;\'>Estimado usuario, Segun el Articulo 20 de la Providencia SNAT/2011/00071 del SENIAT, las notas de entrega deben facturarse dentro del mismo periodo de imposicion. Facture sus ordenes pendientes a tiempo para evitar inconvenientes.</p></div>").dialog({
								title: "Advertencia Legal",
								resizable: false,
								height: "auto",
								width: 400,
								modal: true,
								buttons: {
									"Entendido y Guardar": function () {
										$(this).dialog("close"); // Cierra este aviso
										procederGuardarySeguir();       // LLAMA A LA FUNCIÓN DE GUARDADO
									},
									"Cancelar": function () {
										$(this).dialog("close"); // No hace nada
									}
								}
							}); ';
						} else {
							$bodyscript.= 'procederGuardarySeguir()';
						}

						$bodyscript.= '

					},
					"Cancelar": function () {
						$("#fedita").html("");

						var fnclose = $("#fedita").dialog("option", "beforeClose");
						$("#fedita").dialog("option", "beforeClose", null);
						$("#fedita").dialog("close");
						$("#fedita").dialog("option", "beforeClose", fnclose);

						$("#newapi'.$grid0.'").trigger("reloadGrid", [{ current: true }]);
						if ($("#scliexp").dialog("isOpen") === true) {
							$("#scliexp").dialog("close");
						}
					}
				},
				close: function () {
					$("#fedita").html("");
					if ($("#scliexp").dialog("isOpen") === true) {
						$("#scliexp").dialog("close");
					}
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
				},
				open: function () {
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
				},
				beforeClose: function (event, ui) {
					return confirm("Seguro desea cerrar?");
				}
			}); ';







			$bodyscript.= '
			$("#fcobroser").dialog({
				autoOpen: false, height: 430, width: 540, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function () {
						$.post("'.site_url('ventas/mensualidad/servxmes/insert').'",
							{ cod_cli: $("#fcliente").val(), cana_0: $("#fmespaga").val(), tipo_0: $("#fcodigo").val(), num_ref_0: $("#fcomprob").val(), preca_0: $("#ftarifa").val(), fnombre: $("#fnombre").val(), utribu: $("#utribu").val() },
							function (data) {
								if (data.substr(0, 14) == "Venta Guardada") {
									$("#fcobroser").dialog("close");
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									//apprise(data);
									$("#fcobroser").html("");
									$.post("'.site_url($this->url.'dataprintser/modify').'/" + data.substr(15, 10), function (data) {
										$("#fimpser").html(data);
									});
									$("#fimpser").dialog("open");
									return true;
								} else {
									apprise("<div style=\"font-size:16px;font-weight:bold;background:red;color:white\">Error:</div> <h1>" + data);
								}
							}
						);
					},
					Cancel: function () {
						$("#fcobroser").html("");
						$(this).dialog("close");
					}
				},
				close: function () {
					$("#fcobroser").html("");
				}
			}); ';


			$bodyscript.= '
			$("#fcobrogas").dialog({
				autoOpen: false, height: 500, width: 540, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function () {
						$.post("'.site_url('ventas/mensualidad/gasxmes/insert').'", { cod_cli: $("#fcliente").val(), cana: $("#fmespaga").val(), preca: $("#ftarifa").val(), formap: $("#fcodigo").val(), num_ref: $("#fcomprob").val(), rifci: $("#fcedula").val(), email: $("#femail").val(), telefono: $("#ftelefono").val(), suspende: $("#fsuspende").prop("checked") },
							function (data) {
								var json = JSON.parse(data);
								if (json.status == "A") {
									$("#fcobrogas").dialog("close");
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									$("#fcobrogas").html("");

									$.post("'.site_url($this->url.'dataprintser/modify').'/" + json.pk.id, function (data) {
										$("#fimpser").html(data);
									});

									$("#fimpser").dialog("open");
									return true;
								} else {
									apprise("<div style=\"font-size:16px;font-weight:bold;background:red;color:white\">Error:</div> <h1>" + json.mensaje);
								}
							}
						);
					},
					Cancel: function () {
						$("#fcobrogas").html("");
						$(this).dialog("close");
					}
				},
				close: function () {
					$("#fcobrogas").html("");
				}
			}); ';


			$bodyscript.= '
			$("#fncob").dialog({
				autoOpen: false, height: 350, width: 600, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function () {
						var bValid = true;
						if ($("#df1")[0] !== undefined) {
							var murl = $("#df1").attr("action");
							$.ajax({
								type: "POST",
								dataType: "html",
								async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function (r, s, x) {
									try {
										var json = JSON.parse(r);
										if (json.status == "A") {
											$("#fncob").dialog("close");
											//$("#newapi'.$grid0.'").trigger("reloadGrid");
											window.open(\''.site_url('finanzas/smov/smovprint').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
											return true;
										} else {
											apprise(json.mensaje);
										}
									} catch (e) {
										$("#fncob").html(r);
									}
								}
							});
						}
					},
					"Cancelar": function () {
						$("#fncob").html("");
						$(this).dialog("close");
					}
				},
				close: function () {
					$("#fncob").html("");
				}
			}); ';

			$bodyscript.= '
			$("#scliexp").dialog({
				autoOpen: false, modal: true, width: 500, height: 350, closeOnEscape: false,
				buttons: {
					"Guardar": function () {
						if ($("#sclidialog")[0] !== undefined) {
							var murl = $("#sclidialog").attr("action");
							$.ajax({
								type: "POST", dataType: "json", async: false,
								url: murl,
								data: $("#sclidialog").serialize(),
								success: function (r, s, x) {
									if (r.status == "B") {
										$("#sclidialog").find(".alert").html(r.mensaje);
										$("#sclidialogrifci").focus();
									} else {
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
										$(\'input[id^="codigoa_"]\').first().focus();
									return true;
									}
								}
							});
						}
					},
					"Cancelar": function () {
						$("#scliexp").html("");
						$(this).dialog("close");
						$("#cod_cli").focus();
					}
				},
				close: function () {
					$("#scliexp").html("");
					$("#cod_cli").focus();
				}
			}); ';

			$bodyscript.= '
			$("#fsfacau").dialog({
				autoOpen: false, height: 240, width: 330, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function () {
						var bValid = true;
						if ($("#df1")[0] !== undefined) {
							var murl = $("#df1").attr("action");
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function (r, s, x) {
									try {
										var json = JSON.parse(r);
										if (json.status == "A") {
											apprise("Registro Guardado");
											$("#fsfacau").dialog("close");
											grid.trigger("reloadGrid");
											return true;
										} else {
											apprise(json.mensaje);
										}
									} catch (e) {
										$("#fsfacau").html(r);
									}
								}
							});
						}
					},
					"Cancelar": function () {
						$("#fsfacau").html("");
						$(this).dialog("close");
					}
				},
				close: function () {
					$("#fsfacau").html("");
				}
			}); ';

			$bodyscript.= $this -> bodysrest($ngrid, $grid0, $ngrid1);

			$bodyscript.= '
			$("#bdevolu").hide();
			$("#bcorreo1").hide();
			$("#bcobro").hide();
			$("#nccob").hide();
			';

			$bodyscript.= '});';

			$bodyscript.= '
			function bloqueosnte() {
				var vsnte = $("#snte").val();
				vsnte = vsnte.trim();
				if (vsnte.length > 0) {
					$("#addlink").hide();
					//$(\'a[onclick^="del_sitems"]\').hide();
					$(\'input[id^="cana_"]\').attr("readonly","readonly");
				$(\'input[id^="codigoa_"]\').attr("readonly","readonly");
			}
			}; ';

			$bodyscript.= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Funciones de restaurante
	function bodysrest($ngrid,$grid0,$ngrid1){
		$bodys = '';
		return $bodys;
	}

	//******************************************************************
	// Busca Lotes disponibles
	function buscalotes($id){
		$id = intval($id);
		if ($id > 0 ){
			$sitems   = $this->datasis->damereg("SELECT codigoa, lote, cana FROM sitems WHERE id=${id}");
			$dbcodigo = $this->db->escape($sitems['codigoa']);
			$dblote   = $this->db->escape($sitems['lote']);

			$mSQL = "SELECT id, CONCAT_WS(' ',lote, DATE_FORMAT(vence,'%d/%m/%Y'), 'PVP:', format(precio,2),' Exist:',format(existen,0)) descrip FROM lotesinv WHERE codigo=${dbcodigo} AND existen>0 AND lote<>${dblote}";
			$mlotes = $this->datasis->llenaopciones($mSQL, true, 'mlote');
			$mlotes = str_replace('"',"'",$mlotes);

			echo $mlotes;
		} else
			echo '';
	}


	//******************************************************************
	// Cambia lote
	function camlote(){
		$id     = intval($this->input->post('id'));
		$idlote = intval($this->input->post('lote')); //id en lotesinv
		if ( $id>0 && $idlote>0 ){
			$sitems   = $this->datasis->damereg("SELECT codigoa, lote, cana FROM sitems WHERE id=${id}");
			$dbcodigo = $this->db->escape($sitems['codigoa']);
			$dblote   = $this->db->escape($sitems['lote']);
			$dbidlote = $this->db->escape($idlote);
			$loten    = $this->datasis->dameval('SELECT lote FROM lotesinv WHERE id='.$dbidlote);
			$lotenovo = $this->db->escape($loten);
			$dblotenovo = $this->db->escape($lotenovo);
						
			$this->db->query('UPDATE lotesinv SET existen=existen+'.$sitems['cana'].' WHERE codigo='.$dbcodigo.' AND lote='.$dblote);
			$this->db->query('UPDATE lotesinv SET existen=existen-'.$sitems['cana'].' WHERE codigo='.$dbcodigo.' AND lote='.$lotenovo);

			$this->db->where('id',$id);
			$this->db->update('sitems',array('lote'=>$loten));

			echo 'Lote cambiado de '.$sitems['lote'].' a '.$loten;
		} else
			echo 'Registro invalido';
	}

	//******************************************************************
	// Devolucion y cambio de cliente
	function devcamb(){
		$id     = $this->input->post('id');
		$idscli = $this->input->post('idscli');
		$rt     = array('status'=>'B', 'msj'=>'');
		$id     = intval($id);
		$idscli = intval($idscli);

		if ($id > 0 && $idscli > 0){
			$hay = $this->datasis->dameval('SELECT COUNT(*) FROM scli WHERE id='.$idscli);
			if($hay==1){
				$scli = $this->datasis->damereg('SELECT * FROM scli WHERE id='.$idscli);
				$sfac = $this->datasis->damereg('SELECT * FROM sfac WHERE id='.$id);
				// Si no es factura la devuelve
				if ( $sfac['tipo_doc'] != 'F'){
					$rt['msj'] =  'Solo puede devolver facturas';
					echo json_encode($rt);
					return;
				}
				
				// Si esta abonada no deja
				$abonada = $this->datasis->dameval('SELECT abonos FROM smov WHERE tipo_doc="FC" AND numero="'.$sfac['numero'].'"');
				if ( $abonada > 0){
					$rt['msj'] =  'Esta factura no cumple con las condiciones o tiene abonos';
					echo json_encode($rt);
					return;
				}

				$usu  = $this->secu->usuario();
				// Crea la devolucion
				$numero  = $this->datasis->fprox_numero('nccli');
				$transac = $this->datasis->fprox_numero('ntransa');
				$nccli   = $numero;

				$mSQL = "
				INSERT INTO sfac (tipo_doc, numero, fecha, vence, vd, cod_cli, 
						sclisucu, rifci, nombre, direc, dire1, orden, referen, iva, inicial, 
						totals, totalg, cajero, almacen, peso, factura, usuario, estampa,
						hora,  transac, zona, ciudad, dias, comical, exento, tasa, reducida, 
						sobretasa, montasa, monredu, monadic, maestra, 	manual, bultos, 
						entregable, totalcana, renglones, reduiva,rebamonto, moneda, cambio, 
						dolar,dolarcambio,unidades,envmail,tipofac, zonares)

				SELECT 'D' tipo_doc, '${numero}' numero, curdate() fecha, curdate() vence, vd, cod_cli, 
						sclisucu, rifci, nombre, direc, dire1, orden, referen, iva, inicial, totals, 
						totalg, cajero, almacen, peso, numero factura, '${usu}' usuario, curdate() estampa,
						curtime() hora, '${transac}' transac, zona, ciudad, dias, comical, exento, tasa, 
						reducida, sobretasa, montasa, monredu, monadic, '${numero}' maestra, 'N' manual, 
						bultos, entregable, totalcana, renglones, reduiva, rebamonto, moneda, cambio, 
						dolar,dolarcambio,unidades,envmail,tipofac, zonares
				FROM sfac 
				WHERE id = ${id} ";
				$this->db->query($mSQL);
				$idfac = $this->db->insert_id();

				// Los items
				$numfac = $sfac['numero'];
				$mSQL = "
				INSERT INTO sitems (tipoa, numa, codigoa, desca, cana, preca, tota, iva, fecha,
						vendedor, costo, ultimo, pos, pvp, comision, cajero, mostrado, usuario, estampa,
						hora, transac, despacha, flote, precio4, detalle, fdespacha, udespacha, combo,
						descuento, descu, lote, bonifica, id_sfac, recurso, upago, contrato, 
						barra)
				SELECT  'D' tipoa, '${numero}' numa, codigoa, desca, cana, preca, tota, iva, curdate() fecha,
						vendedor, costo, ultimo, pos, pvp, comision, cajero, mostrado, '${usu}' usuario, 
						curdate() estampa, curtime() hora, '${transac}' transac, despacha, flote, precio4, 
						detalle, fdespacha, udespacha, combo, descuento, descu, lote, bonifica, '${idfac}' 
						id_sfac, recurso, upago, contrato, 
						barra
				FROM sitems 
				WHERE numa = ${numfac} AND tipoa='F' ";
				$this->db->query($mSQL);


				// La forma de pago
				$mSQL = "
				INSERT INTO sfpa (
					tipo_doc, numero, tipo, monto, num_ref, clave, fecha,banco,
					f_factura,cod_cli,vendedor,cobrador,status,cobro, cambio,	
					almacen, transac, usuario, estampa, hora,cierre,deposito,
					cuentach,moneda,montodiv,montod,cambiod,montodivd,dolarcambio,
					percepcion,	igtf, estado, numero_bcaj, fechap, nconfirmacion 
				)
				SELECT 
					'DE' tipo_doc, '${numero}' numero, tipo,-1*monto monto, num_ref,clave,
					fecha,banco,f_factura,cod_cli,vendedor,cobrador,status,cobro,cambio,
					almacen,'${transac}' transac, '${usu}' usuario, CURDATE() estampa, 
					curtime() hora,cierre,deposito,cuentach,moneda,montodiv,montod,cambiod,
					montodivd,dolarcambio,percepcion,igtf,estado,numero_bcaj,fechap,
					nconfirmacion 
				FROM sfpa 
				WHERE numero = ${numfac} AND tipo_doc='FE' 
				";
				$this->db->query($mSQL);

				// Cambia la factura en el pedido
				$this->db->query('UPDATE pfac SET factura="'.$numero.'" WHERE factura="'.$numfac.'"');
				// Crea la Nota de Credito
				$idnc = $this->creacxc( $transac, $numero, 'D', 0, 'a.totalg' );
				$this->db->where('id',$idnc);
				$this->db->update('smov',array('observa1'=>'POR DEVOLUCION DE '.$sfac['numero'],'tipo_ref'=>'DV','num_ref'=>$numero));
				
				// Abona a la FC
				$this->db->query('UPDATE smov SET abonos=monto WHERE tipo_doc="FC" AND numero="'.$numfac.'"');

				//Crea la factura nueva
				$numero  = $this->datasis->fprox_numero('nsfac');
				$transac = $this->datasis->fprox_numero('ntransa');

				$cod_cli = $this->db->escape($scli['cliente']);
				$rifci   = $this->db->escape($scli['rifci']);
				$nombre  = $this->db->escape($scli['nombre']);
				$direc   = $this->db->escape($scli['dire11']);
				$dire1   = $this->db->escape($scli['dire12']);
				$vd		 = $this->db->escape($scli['vendedor']);

				if (empty($scli['vendedor'])) $vd = 'vd';
				
				$mSQL = "
				INSERT INTO sfac (tipo_doc, numero, fecha, vence, vd, cod_cli, sclisucu, rifci, 
						nombre, direc, dire1, orden, referen, iva, inicial, totals, totalg, cajero, 
						almacen, peso, factura, usuario, estampa, hora,  transac, zona, ciudad, dias, 
						comical, exento, tasa, reducida, sobretasa, montasa, monredu, monadic, maestra, 
						manual, bultos, entregable, totalcana, renglones, reduiva, rebamonto, moneda, 
						cambio, dolar, dolarcambio,unidades,tipofac, reparto, zonares)
						
				SELECT 'F' tipo_doc, '${numero}' numero, curdate() fecha, vence, ${vd}, ${cod_cli} cod_cli, 
						sclisucu, ${rifci} rifci, $nombre nombre, ${direc} direc, ${dire1} dire1, orden, 
						referen, iva, inicial, totals, totalg, cajero, almacen, peso, numero factura, 
						'${usu}' usuario, curdate() estampa, curtime() hora, '${transac}' transac, zona, 
						ciudad, dias, comical, exento, tasa, reducida, sobretasa, montasa, monredu, 
						monadic, '${numero}' maestra, 'N' manual, bultos, entregable, totalcana, 
						renglones, reduiva, rebamonto, moneda, cambio, dolar, dolarcambio, unidades, 
						tipofac, reparto, zonares
				FROM sfac 
				WHERE id = ${id} ";
				$this->db->query($mSQL);
				$idfac = $this->db->insert_id();

				// Los items
				$numfac = $sfac['numero'];
				$mSQL = "
				INSERT INTO sitems (tipoa, numa, codigoa, desca, cana, preca, tota, iva, fecha,
						vendedor, costo, ultimo, pos, pvp, comision, cajero, mostrado, usuario, estampa,
						hora, transac, despacha, flote, precio4, detalle, fdespacha, udespacha, combo,
						descuento, descu, lote, bonifica, id_sfac, recurso, upago, contrato, 
						barra)
				SELECT a.tipoa, '${numero}' numa, a.codigoa, a.desca, a.cana, a.preca, a.tota, b.iva, curdate() fecha,
					a.vendedor, a.costo, a.ultimo, a.pos, a.pvp, a.comision, a.cajero, a.mostrado, '${usu}' usuario, 
					curdate() estampa, curtime() hora, '${transac}' transac, a.despacha, a.flote, a.precio4, 
					a.detalle, fdespacha, udespacha, a.combo, a.descuento, a.descu, a.lote, a.bonifica, 
					'${idfac}' id_sfac, a.recurso, a.upago, a.contrato, 
					a.barra
				FROM sitems a
				JOIN sinv   b ON a.codigoa = b.codigo
				WHERE a.numa = ${numfac} AND a.tipoa='F' ";
				$this->db->query($mSQL);

				// La forma de pago
				$mSQL = "
				INSERT INTO sfpa (
					tipo_doc, numero, tipo, monto, num_ref, clave, fecha,banco,
					f_factura,cod_cli,  vendedor, cobrador, status, cobro, cambio,	
					almacen, transac, usuario, estampa, hora,cierre,deposito,
					cuentach,moneda,montodiv,montod,cambiod,montodivd,dolarcambio,
					percepcion,	igtf, estado, numero_bcaj, fechap, nconfirmacion 
				)
				SELECT 
					'F' tipo_doc, '${numero}' numero, tipo, monto, num_ref,clave,
					fecha,banco,f_factura, ${cod_cli} cod_cli,vendedor,cobrador,status,cobro,cambio,
					almacen,'${transac}' transac, '${usu}' usuario, CURDATE() estampa, 
					curtime() hora,cierre,deposito,cuentach,moneda,montodiv,montod,cambiod,
					montodivd,dolarcambio,percepcion,igtf,estado,numero_bcaj,fechap,
					nconfirmacion 
				FROM sfpa 
				WHERE numero = ${numfac} AND tipo_doc='FE' 
				";
				$this->db->query($mSQL);

				// Recalcula por si cambio el iva
				$totales = $this->recalcula($numero);

				// Crea la Factura por Pagar
				//$this->creacxc( $transac, $numero, 'F', 0, 'a.totalg' );			
				// Abona la factura
				$data=array();
				$data['numccli']    = $nccli;
				$data['tipoccli']   = 'NC';
				$data['cod_cli']    = $cod_cli;
				$data['tipo_doc']   = 'FC';
				$data['numero']     = $sfac['numero'];
				$data['fecha']      = $sfac['fecha'];
				$data['monto']      = $sfac['totalg'];
				$data['abono']      = $sfac['totalg'];
				$data['ppago']      = 0;
				$data['reten']      = 0;
				$data['cambio']     = 0;
				$data['mora']       = 0;
				$data['transac']    = $transac;
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('h:i:s');
				$data['usuario']    = $usu;
				$data['reteiva']    = 0;
				$data['nroriva']    = '';
				$data['emiriva']    = '';
				$data['recriva']    = '';

				$sql = $this->db->insert_string('itccli', $data);
				$ban = $this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'sfac'); $error++;}

				$rt['status'] = 'A';
				$rt['msj']    = 'Factura devuelta: ';
				
			}else{
				$rt['msj'] =  'Cliente no encontrado';
			}
		} else
			$rt['msj'] =  'Registro invalido';
			
		echo json_encode($rt);		
	}

	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id       = $this->input->post('reg');
		$forma    = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$centimos = (is_null(constant('RAPYD_DECIMALS'))) ? ',' : RAPYD_DECIMALS;
        $miles    = (is_null(constant('RAPYD_THOUSANDS')))? '.' : RAPYD_THOUSANDS;
        $num      = (is_null(constant('RAPYD_NUM')))      ?  2  : RAPYD_NUM;

		$id   = intval($id);
		$mSQL = 'SELECT a.id, a.numero, b.email correo,
			a.fecha, DATE_FORMAT(a.fecha, "%d/%m/%Y") AS ffecha,
			a.totalg,CONCAT(REPLACE(FORMAT(a.totalg,0),\',\',\''.$miles.'\'),\''.$centimos.'\',SUBSTRING_INDEX(FORMAT(a.totalg,'.$num.'),\'.\',-1)) AS ftotalg,
			IF(a.tipo_doc="F", "FACTURA","DEVOLUCION") documento,b.nombre,a.nfiscal, TRIM(b.cliente) AS cliente
		FROM sfac a
		JOIN scli b ON a.cod_cli = b.cliente
		WHERE a.id='.$id;

		if($id>0) $this->datasis->mandaemail($id, $forma, $mSQL, array() ,$adjunto);
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false, $xmes = 'true' ){
		$i      = 1;
		$editar = 'false';
		$fiscal=$this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z (s/N)','SFAC');

		$grid  = new $this->jqdatagrid;

		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.numero !== undefined){
					if(aData.tipo_doc=="X"){
						tips = "Documento Anulada";
					}else if(aData.numero.substr(0, 1) == "_" && aData.tipo_doc=="F"){
						tips = "Factura Pendiente";
					}else if(aData.numero.substr(0, 1) == "_" && aData.tipo_doc=="D"){
						tips = "Devolucion Pendiente";
					}else if(aData.tipo_doc=="D"){
						tips = "Devolucion";
					}else if(aData.tipo_doc=="F"){
						tips = "Factura guardada";
					}else{
						tips = aData.tipo_doc;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));



		$sfacfecha=$this->datasis->traevalor('SFACAMBFECHA','Permitir cambiar la Fecha de facturas a Credito (S/N)','SFAC');
		if( $sfacfecha == 'S' ){
			$grid->addField('fecha');
			$grid->label('Fecha');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 75,
				'align'         => "'center'",
				'edittype'      => "'text'",
				'editrules'     => '{ required:true,date:true}',
				'formoptions'   => '{ label:"Fecha" }',
			));

		} else {
			$grid->addField('fecha');
			$grid->label('Fecha');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 75,
				'align'         => "'center'",
				'edittype'      => "'text'",
				'editrules'     => '{ required:true,date:true}',
				'formoptions'   => '{ label:"Fecha" }',
			));
		}

		$grid->addField('entregado');
		$grid->label('Entregado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $xmes,
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false, date:true}',
			'formoptions'   => '{ label:"Fecha de Entrega" }'
		));


		$grid->addField('pagada');
		$grid->label('Pagada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


/*
		$grid->addField('orden');
		$grid->label('Orden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 10 }',
		));
*/		

		$grid->addField('guia');
		$grid->label('Guia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 10 }',
		));

		$mSQL = "SELECT vendedor, concat( vendedor, ' ',TRIM(nombre)) nombre FROM vend WHERE tipo!='I' ORDER BY nombre ";
		$avende  = $this->datasis->llenajqselect($mSQL, true );

		$grid->addField('vd');
		$grid->label('Vend.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $xmes,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$avende.',  style:"width:200px"}',
			'stype'         => "'text'",
		));

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('rifci');
		$grid->label('RIF/CI');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 13 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 170,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));

		$grid->addField('referen');
		$grid->label('Ref.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.referen !== undefined){
					if(aData.referen=="P"){
						tips = "Pendiente";
					}else if(aData.referen=="E"){
						tips = "Contado en Efectivo";
					}else if(aData.referen=="M"){
						tips = "Mixto";
					}else{
						tips = aData.referen;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('totals');
		$grid->label('Sub Total');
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

		$grid->addField('iva');
		$grid->label('I.V.A.');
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

		$grid->addField('totalg');
		$grid->label('Total');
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

		$grid->addField('bultos');
		$grid->label('Bultos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('unidades');
		$grid->label('Unid.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));

/*
		$grid->addField('devolu');
		$grid->label('Devoluci&oacute;n');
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


		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));
*/

		$grid->addField('almacen');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 4 }',
		));
/*
		$grid->addField('montasa');
		$grid->label('Base G.');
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


		$grid->addField('monredu');
		$grid->label('Base R.');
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


		$grid->addField('monadic');
		$grid->label('Base A.');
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


		$grid->addField('tasa');
		$grid->label('Impuesto G.');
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


		$grid->addField('reducida');
		$grid->label('Impuesto R.');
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


		$grid->addField('sobretasa');
		$grid->label('Impuesto A.');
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
*/

		$grid->addField('exento');
		$grid->label('Exento');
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

		$grid->addField('peso');
		$grid->label('Peso');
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

		$grid->addField('nromanual');
		$grid->label('# Manual');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));
/*
		$grid->addField('reduiva');
		$grid->label('Reb. IVA G.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('rebamonto');
		$grid->label('R.Monto IVA G.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
*/
		$grid->addField('renglones');
		$grid->label('Renglones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));
/*
		$grid->addField('descuento');
		$grid->label('Des.%');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
*/
		$grid->addField('spre');
		$grid->label('Presupuesto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 8 }',
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));


		$grid->addField('estampa');
		$grid->label('Registro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));


		$grid->addField('transac');
		$grid->label('Transacci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));

		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 12 }',
		));

		$grid->addField('nfiscal');
		$grid->label('No.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 12 }',
		));


/*

		$grid->addField('ciudad');
		$grid->label('Ciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));

		$grid->addField('comiadi');
		$grid->label('Bono');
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


		$grid->addField('comision');
		$grid->label('Comisi&oacute;n');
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
*/
		$grid->addField('manual');
		$grid->label('Manual');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));
/*
		$grid->addField('sepago');
		$grid->label('Pago Comi.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));
*/
		$grid->addField('dias');
		$grid->label('D&iacute;as');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		if($fiscal=='S'){
			$grid->addField('maqfiscal');
			$grid->label('Maq.Fiscal');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $xmes,
				'width'         => 100,
				'edittype'      => "'text'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ size:15, maxlength: 20 }',
			));
		
			$grid->addField('dmaqfiscal');
			$grid->label('Devolu.M.Fiscal');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $xmes,
				'width'         => 100,
				'edittype'      => "'text'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ size:15, maxlength: 20 }',
			));
		}

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $xmes,
			'width'         => 200,
			'edittype'      => "'textarea'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ cols:27, rows:2, maxlength: 500 }',
			'formoptions'   => '{ label:"Observacion 1" }'
		));

		$grid->addField('spre');
		$grid->label('Presupuesto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:10, maxlength: 8 }',
		));

		$grid->addField('snteu');
		$grid->label('N.E.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:10, maxlength: 8 }',
		));


		$grid->addField('maestra');
		$grid->label('Maestra');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('reparto');
		$grid->label('Reparto');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'width'         => 60,
			'editable'      => 'false',
		));

		$grid->addField('entregable');
		$grid->label('Entregable');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'width'         => 60,
			'editable'      => 'false',
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('165');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if(id){
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					if(ret.tipo_doc=="F" && ret.referen!="P"){
						$("#bdevolu").show();
						$("#nccob").show();
					} else {
						$("#bdevolu").hide();
						$("#nccob").hide();
					}
					if(ret.referen=="P" && ret.numero.substr(0,1)=="_"){
						$("#bcobro").show();
						$("#bsnte").show();
						$("#bccli").show();
						$("#bccred").show();
						$("#bpropi").show();
						$("#bccont").show();
					} else {
						$("#bcobro").hide();
						$("#bsnte").hide();
						$("#bccli").hide();
						$("#bccred").hide();
						$("#bpropi").hide();
						$("#bccont").hide();
					}
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							if ( msg.substring(0,5) == "email" ){
								$("#bcorreo1").show();
							} else {
								$("#bcorreo1").hide();
							}
							$("#ladicional").html(msg);
						}
					});
				}
			}
		');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.numero !== undefined){
					if(aData.tipo_doc == "X"){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#C90623" });
					}else if(aData.numero.substr(0, 1) == "_"){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#FFDD00" });
					}else if(aData.numero.substr(0, 1) == "M"){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#B43104"});
						$(this).jqGrid( "setCell", rid, "numero","", { },{title: aData.nromanual});

					}
				}
				if(aData.nfiscal !== undefined && aData.nfiscal !== null ){
					var nfiscal = aData.nfiscal.trim();
					if(nfiscal=="" && aData.numero.substr(0, 1)!="_"){
						$(this).jqGrid( "setCell", rid, "numero","", {color:"#0808F8" });
					}
				}
			}
		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width:450, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width:450, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$pmodif = $this->datasis->sidapuede('SFAC','MODIFICA%') || $this->datasis->sidapuede('SFAC','SFACMODI%');
		if(!$pmodif){
			$grid->setOndblClickRow('');
		}

		//$grid->setEdit(  true);
		$grid->setEdit( $pmodif );
		$grid->setAdd(   $this->datasis->sidapuede('SFAC','INCLUIR%' ));
		$grid->setDelete(false); //$this->datasis->sidapuede('SFAC','BORR_REG%') || $this->datasis->sidapuede('SFAC','SFACANU%'));
		$grid->setSearch($this->datasis->sidapuede('SFAC','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setBarOptions('addfunc: sfacadd, editfunc: sfacedit, delfunc: sfacdel, viewfunc: sfacshow');
		$grid->setShrinkToFit('false');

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
	function getdata(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sfac');

		$response   = $grid->getData('sfac', array(array()), array(), false, $mWHERE, 'fecha desc, tipo_doc, numero', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	function getdatam(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sfac');
		$mWHERE[] = array('', 'fecha', date('Ymd'), '');
		$mWHERE[] = array('', 'usuario', $this->session->userdata('usuario'),'');

		$response   = $grid->getData('sfac', array(array()), array(), false, $mWHERE, 'id', 'desc');
		$rs = $grid->jsonresult($response);
		echo $rs;
	}


	//******************************************************************
	// Guarda la Informacion
	function setData(){
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;
		$fecha  = '';

		unset($data['oper']);
		unset($data['id']);
		if($id>0){
			if($oper == 'edit'){
				if(!($this->datasis->sidapuede('SFAC','MODIFICA%') || $this->datasis->sidapuede('SFAC','SFACMODI%'))){
					echo 'No tiene permisos necesarios';
					return false;
				}

				$this->load->library('validation');

				$row = $this->datasis->damerow("SELECT tipo_doc, numero, vd, transac, cod_cli AS cliente, fecha, nfiscal, referen, factura, totals, referen, entregado FROM sfac WHERE id=${id}");
				if(empty($row)){
					echo 'Registro no encontrado';
					return false;
				}

				if(empty($data['entregado'])){
					unset($data['entregado']);
				}else{
					if(!$this->validation->chfecha($data['entregado'],'Y-m-d')){
						echo 'Fecha de entregado invalida';
						return false;
					}else{
						$ff = intval(str_replace('-','',$row['fecha']));
						$fe = intval(str_replace('-','',$data['entregado']));
						if($fe<$ff){
							echo 'La fecha de entrega es inferior a la fecha de emision';
							return false;
						}
					}
				}

				$referen    = trim($row['referen']);
				$tipo_doc   = trim($row['tipo_doc']);
				if($tipo_doc=='X'){
					echo 'Registro anulado, no se puede modificar';
					return false;
				}


				$dbtipo_doc = $this->db->escape($tipo_doc);
				$dbnumero   = $this->db->escape($row['numero']);
				$dbtransac  = $this->db->escape($row['transac']);

				$posibles=array('entregado','bultos','unidades','nfiscal','maqfiscal','comiadi','observa','observ1','dmaqfiscal','vd', 'spre');
				$fechavalida = false;
				$sfacfecha = $this->datasis->traevalor('SFACAMBFECHA','Permite cambiar fechas (S/N)','SFAC');
				if($sfacfecha=='S'){
					$posibles[]='fecha';
					if(!empty($data['fecha'])){
						$fecha    = $data['fecha'];
						$refechan = intval(preg_replace('/[^0-9]+/','',$fecha));
						$refechao = intval(preg_replace('/[^0-9]+/','',$row['fecha']));
						$refechah = intval(date('Ymd'));

						if($refechah>=$refechan && $refechan!=$refechao){
							if(!$this->validation->chfecha($data['fecha'],'Y-m-d')){
								echo 'Fecha de factura invalida';
							}else{
								$pref= substr($row['numero'],0,1);
								$sql = "SELECT COUNT(*) AS cana FROM sfac WHERE referen<>'P' AND tipo_doc=${dbtipo_doc} AND id<>${id} AND manual<>'S' AND numero LIKE '${pref}%' AND ";
								if($refechao>$refechan){
									$sql .= "numero<${dbnumero} AND fecha>${refechan}";
								}else{
									$sql .= "numero>${dbnumero} AND fecha<${refechan}";
								}
								$cana = $this->datasis->dameval($sql);
								$cana = intval($cana);
								if($cana>0){
									echo 'No se puede cambiar la fecha por alteracion del orden cronologico ';
								}else{
									$smovtipo = ($tipo_doc=='F')? 'FC':'NC';
									$sql   = "SELECT abonos FROM smov WHERE tipo_doc='${smovtipo}' AND numero=${dbnumero} AND transac=${dbtransac}";
									$abono = $this->datasis->dameval($sql);
									$abono = floatval($abono);
									if($abono==0){
										$fechavalida = true;
									}else{
										if($tipo_doc=='D'){
											$dbfactura = $this->db->escape($row['factura']);
											$fffactura = $this->datasis->dameval("SELECT fecha FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura}");
											$fffactura = intval(preg_replace('/[^0-9]+/','',$fffactura));
											if($refechan>=$fffactura){
												$fechavalida = true;
											}else{
												echo 'No se puede colocar una fecha menor a la emision de la factura ';
											}
										}else{
											echo 'Efecto abonado, no se puede cambiar la fecha ';
										}
									}
								}
							}
						}else{
							echo 'Fecha no cambiada ';
						}
					}
					unset($data['fecha']);
				}else{
					if(isset($data['fecha'])){
						unset($data['fecha']);
					}
				}

				foreach($data as $ind=>$val){
					if(!in_array($ind,$posibles)){
						echo 'Campo no permitido ('.$ind.')';
						return false;
					}
				}

				if($referen=='P'){
					if(isset($data['nfiscal']))    $data['nfiscal']   = '';
					if(isset($data['maqfiscal']))  $data['maqfiscal'] = '';
					if(isset($data['dmaqfiscal'])) $data['dmaqfiscal']= '';
				}

				$this->db->where('id', $id);
				$this->db->update('sfac', $data);

				if($referen!='P'){
					if($row['nfiscal']!=$data['nfiscal']){
						$this->db->where('tipo_doc' , $tipo_doc.'C');
						$this->db->where('numero'   , $row['numero']);
						$this->db->where('cod_cli'  , $row['cliente']);
						$this->db->where('transac'  , $row['transac']);
						$this->db->update('smov', array('nfiscal'=>$data['nfiscal']));
					}

					if($row['vd']!=$data['vd']){
						$this->db->where('id_sfac', $id);
						$this->db->update('sitems', array('vendedor'=>$data['vd']));

						$this->db->where('numero'   , $row['numero']);
						$this->db->where('cod_cli'  , $row['cliente']);
						$this->db->where('transac'  , $row['transac']);
						$this->db->update('smov', array('vendedor'=>$data['vd']));

						$this->db->where('numero'   , $row['numero']);
						$this->db->where('f_factura', $row['fecha']);
						$this->db->where('cod_cli'  , $row['cliente']);
						$this->db->where('transac'  , $row['transac']);
						$this->db->update('sfpa', array('vendedor'=>$data['vd']));
					}

					// Modifica la fecha
					if($sfacfecha=='S' && $fechavalida && isset($fecha)){
						if($fecha <> $row['fecha'] && $row['referen']=='C'){
							$dbfecha    = $this->db->escape($fecha);
							$smovtipo   = ($tipo_doc=='F')? 'FC':'NC';

							$this->db->query("UPDATE sfac   SET fecha=${dbfecha} WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND transac=${dbtransac}");
							$this->db->query("UPDATE sitems SET fecha=${dbfecha} WHERE tipoa=${dbtipo_doc}    AND numa=${dbnumero}   AND transac=${dbtransac}");
							$this->db->query("UPDATE smov   SET fecha=${dbfecha} WHERE tipo_doc='${smovtipo}' AND numero=${dbnumero} AND transac=${dbtransac}");
							if($tipo_doc=='D'){
								$dbcliente = $this->db->escape($row['cliente']);
								$this->db->query("UPDATE itccli SET fecha=${dbfecha} WHERE tipoccli='${smovtipo}' AND numccli=${dbnumero} AND cod_cli=${dbcliente}");
							}
						}
					}
					//Fin de la modificacion de la fecha
				}

				$numero  = $row['numero'];
				$vd      = $data['vd'];
				$doc     = ($tipo_doc=='D')? 'Devolucion' : 'Factura';
				$totneto = $row['totals'];
				$control = (isset($data['nfiscal']))? $data['nfiscal'] : '';
				$entrega = (isset($data['entregado']))? $data['entregado']: $row['entregado'];

				//Cambia la fecha de vencimiento en smov
				$cfven      = 'N';
				$sfacfentre = $this->datasis->traevalor('SFACFENTRE','Cambia la fecha en SMOV por la de entrega (S/N)','SFAC');
				if($tipo_doc=='F' && isset($data['entregado']) && $sfacfentre== 'S'){
					$mSQL = "
					UPDATE smov a
					JOIN sfac b ON a.transac = b.transac AND a.numero = b.numero AND a.tipo_doc = 'FC'
					SET a.vence = COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY), b.vence)
					WHERE a.monto<>a.abonos AND b.entregado IS NOT NULL AND b.id=${id}";
					$this->db->simple_query($mSQL);
					$affec = $this->db->affected_rows();
					if($affec>0) $cfven='S';
				}

				logusu('sfac',"${doc} ${tipo_doc}${numero} MODIFICADA, Control: ${control}, Vend: ${vd}, Subtotal: ${totneto}, Entregado: ${entrega}, Cambio F.Vencimiento: ${cfven},id=${id}");
				echo 'Registro Modificado';
			}elseif($oper == 'del'){
				echo 'Deshabilitado';
			}
		}
	}

	//******************************************************************
	//Guarda la Informacion
	function setDatam(){
		echo 'Deshabilitado';
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Doc.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => "'false'",
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('codigoa');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));


		$grid->addField('desca');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));


		$grid->addField('cana');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('preca');
		$grid->label('Precio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 85,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('tota');
		$grid->label('Total');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'formatter'     => 'litlote'
		));

		$grid->addField('iva');
		$grid->label('IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

/*
		$grid->addField('comision');
		$grid->label('Comisi&oacute;n');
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

		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));
*/

		$grid->addField('despacha');
		$grid->label('Despacha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));


		$grid->addField('pvp');
		$grid->label('Precio 1');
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

		$grid->addField('precio4');
		$grid->label('Precio 4');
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


		$grid->addField('detalle');
		$grid->label('Detalle');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('fdespacha');
		$grid->label('F.Despacho');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"F.Despacho" }'
		));

		$grid->addField('udespacha');
		$grid->label('U.Despacho');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));

		$grid->addField('combo');
		$grid->label('Combo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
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

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('190');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(1000);
		$grid->setShrinkToFit('false');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				var preca   = Number(aData.preca);
				var precio4 = Number(aData.precio4)*100/(100+Number(aData.iva));
				var costo   = Number(aData.costo);

				if(costo > preca){
					$(this).jqGrid( "setCell", rid, "preca","", {color:"#FFFFFF", background:"#C90623" });
				}else if(precio4-preca>0.02 && preca>costo){
					$(this).jqGrid( "setCell", rid, "preca","", {color:"#000000", background:"#FFDD00" });
				}
			}
		');

		if($this->datasis->puede_proteo('sfacautoriza')){
			$grid->setOndblClickRow(',ondblClickRow:
			function(rid){
				$.post("'.site_url($this->url).'/autoriza/"+rid, function(data){
					$("#fsfacau").html(data);
					$("#fsfacau").dialog("open");
				});
			}');
		}else{
			$grid->setOndblClickRow('');
		}

		//$grid->footerrow=true;
		//$grid->setGridComplete('
		//	function(){
		//		//var cana = $(this).jqGrid("getGridParam", "records")+1;
		//		//$(this).jqGrid("addRowData", cana, {codigoa:"Total:",desca:"",cana:"",costo:"averr"});
        //
		//		var totalutil = $(this).jqGrid("getCol", "utilidad", false, "sum");
		//		var totalsub  = $(this).jqGrid("getCol", "tota"    , false, "sum");
		//		var totalcosto= $(this).jqGrid("getCol", "costo"   , false, "sum");
		//		//	grid.jqGrid("footerData", "set", { DriverEn: "Total FTE:", FTEValue: sum });
		//		$(this).jqGrid("footerData", "set", { codigoa: "TOTALES:",tota:totalsub,costo:totalcosto,utilidad: totalutil});
		//	}'
		//);

		//$grid->setGridComplete('
		//	function(){
		//		//alert($(this).getGridParam("datatype"));
		//		$(this).setGridParam({datatype: "local"});
		//	}
		//');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	function getdatait(){
		$id = $this->uri->segment(4);
		if($id === false){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM sfac');
		}
		if(empty($id)) return '';
		$dbid     = $this->db->escape($id);
		$row      = $this->datasis->damerow("SELECT tipo_doc,numero FROM sfac WHERE id=${dbid}");
		if(empty($row)){
			return null;
		}

		$tipo_doc = $row['tipo_doc'];
		$numero   = $row['numero'];
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbnumero   = $this->db->escape($numero);

		$orderby= ' ORDER BY codigoa DESC ';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos   = $this->db->list_fields('sitems');
			$campos[] = 'utilidad';
			$campos[] = 'porcen';
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT *,(preca-costo)*cana AS utilidad,((preca*100/costo)-100) AS porcen, CONCAT(tipoa,numa) numero FROM sitems WHERE tipoa=${dbtipo_doc} AND numa=${dbnumero} ${orderby}";
		$response= $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	//
	function autoriza($id=0){
		$id = intval($id);
		if($id>0 && $this->datasis->puede_proteo('sfacautoriza')){
			$this->rapyd->load('dataform');
			$sql="SELECT c.id,
				b.codigo,b.descrip AS desca,a.detalle,a.preca,a.cana,c.referen,d.nombre,d.cliente,b.ultimo,
				COALESCE(e.autoriza,'N') AS autoriza, e.id AS auexist, c.numero, c.tipo_doc
				FROM sitems AS a
				JOIN sinv   AS b ON a.codigoa=codigo
				JOIN sfac   AS c ON a.id_sfac=c.id
				JOIN scli   AS d ON c.cod_cli=d.cliente
				LEFT JOIN sitemsaupreca AS e ON
					a.id_sfac=e.id_sfac AND
					a.codigoa=e.codigo AND
					c.cod_cli=e.cliente AND
					a.preca = e.preca AND
					a.cana  = e.cana AND
					e.autoriza='S'
				WHERE a.id=${id}";

			$rowval = $this->datasis->damerow($sql);
			if(empty($rowval)){
				echo '<p style="text-align:center">No disponible.</p>';
				return false;
			}elseif($rowval['referen']!='P'){
				echo '<p style="text-align:center">No hay autorizaci&oacute;n disponible.</p>';
				return false;
			}

			$costo = floatval($rowval['ultimo']);
			$preca = floatval($rowval['preca']);
			if($costo>$preca){
				$st=';color:red;';
				$str='<span style=\'color:red\'>Por debajo del costo<span>';
			}elseif($costo==$preca){
				$st=';color:orange;';
				$str='<span style=\'color:orange\'>Igual al costo<span>';
			}else{
				$st='';
				$str='';
			}

			$htmltabla="<table width='100%' style='background-color:#FBEC88;text-align:center;font-size:12px'>
				<tr>
					<td colspan='4' style='font-size:0.9em'>".($rowval['cliente'].' - '.$rowval['nombre'])."</b></td>
				</tr><tr>
					<td>C&oacute;digo:</td>
					<td><b>".htmlspecialchars($rowval['codigo'])."</b></td>
					<td>Cantidad:</td>
					<td align='right'><b>".nformat($rowval['cana'])."</b></td>
				</tr><tr>
					<td colspan='4' style='font-size:0.8em'>".htmlspecialchars($rowval['desca'].' '.$rowval['detalle'])."</b></td>
				</tr><tr>
					<td>Costo:</td>
					<td align='right' style='font-size:1.2em'><b>".nformat($costo)."</b></td>
					<td>Precio U.:</td>
					<td align='right' style='font-size:1.2em${st}'><b>".nformat($preca)."</b></td>
				</tr>
			</table>";
			$edit = new DataForm($this->url.'autoriza/'.$id.'/process');
			//$edit->title('Autorizar venta');

			$edit->tablafo = new containerField('tablafo',$htmltabla);

			$edit->autoriza = new checkboxField('Autorizar venta', 'autoriza', 'S','N');
			$edit->autoriza->insertValue = ($rowval['autoriza']=='S')? 'S': 'N';
			$edit->autoriza->rule = 'enum[S,N]';
			$edit->autoriza->append($str);

			$edit->build_form();

			if($edit->on_success()){
				$msj = '';
				$rt  = false;
				$autoriza = $edit->autoriza->newValue;
				if($autoriza=='S'){
					if(empty($rowval['auexist'])){
						$regalar = $this->datasis->traevalor('REGALAR','Permite facturar mercancia por debajo del costo','SFAC');
						if($costo > $preca && $regalar != 'S'){
							$msj='No puede autorizar precios por debajo del costo';
							$rt=false;
						}else{
							$data = array(
								'id_sfac'  =>$rowval['id'],
								'codigo'   =>$rowval['codigo'],
								'cliente'  =>$rowval['cliente'],
								'usuario'  =>$this->secu->usuario(),
								'estampa'  =>date('Y-m-d H:i:s'),
								'preca'    =>$preca,
								'cana'     =>$rowval['cana'],
								'autoriza' =>'S'
							);
							$sql = $this->db->insert_string('sitemsaupreca', $data);
							$rt  = $this->db->simple_query($sql);
							if($rt){
								logusu('sfac','Pre-Factura '.$rowval['tipo_doc'].$rowval['numero'].' AUTORIZADA, Codigo: '.$rowval['codigo'].', Precio: '.$preca.', Cant: '.$rowval['cana']);
							}
						}
					}else{
						$rt=array(
							'status' => 'B',
							'mensaje'=> 'Cambio ya fue autorizado',
							'pk'     => null
						);
						echo json_encode($rt);
						return false;
					}
				}else{
					if(!empty($rowval['auexist'])){
						$dbid_sfac  = $this->db->escape($rowval['id']);
						$dbcodigo   = $this->db->escape($rowval['codigo']);
						$dbcliente  = $this->db->escape($rowval['cliente']);

						$sql = "DELETE FROM sitemsaupreca WHERE cliente=${dbcliente} AND id_sfac=${dbid_sfac} AND codigo=${dbcodigo}";
						$rt  = $this->db->simple_query($sql);
					}else{
						$rt=true;
					}
				}
				if($rt){
					$rt=array(
						'status' =>'A',
						'mensaje'=>'Aprobado',
						'pk'     => null
					);
					echo json_encode($rt);
				}else{
					$rt=array(
						'status' =>'B',
						'mensaje'=>(empty($msj))? 'Cambio no aprobado': $msj,
						'pk'     =>null
					);
					echo json_encode($rt);
				}
				return true;
			}

			if($edit->on_show()){
				echo $edit->output;
			}
		}
	}

	//******************************************************************
	//Guarda la Informacion
	function setdatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

	}

	//******************************************************************
	//Forma de Cobro de Servicio
	function fcobroser(){
		$mSQL    = "SELECT tipo, CONCAT(tipo, ' ', nombre) descrip FROM tarjeta WHERE tipo NOT IN ('DE','NC','IR') AND mostrar='S' ORDER BY tipo ";
		$tarjeta = $this->datasis->llenaopciones($mSQL, true, 'fcodigo');
		$ivas=$this->datasis->ivaplica();

		$buscaen = 'ajax/buscascliser';

		$salida = '
		<script type="text/javascript">

			var totaliza = function () {
				var taritipo = $("#taritipo").val();
				var iva = 1;
				if (taritipo == "C") {
					iva = 1 + '.($ivas['tasa']/100).';
				}
				var meses = Number($("#fmespaga").val());
				var monto = Number($("#ftarifa").val());
				var pagado = Number($("#pagado").val());
				var total = meses * monto * iva;
				var vuelto = 0;

				if (pagado > total) vuelto = pagado - total;
				$("#fmonto").val(nformat(total, 2));
				$("#montotot").text(nformat(total, 2));
				$("#vuelto").text(nformat(vuelto, 2));
			}

			var mespaga = function () {
				$.post("'.site_url('ventas/mensualidad/tarifa').'", { cliente: $("#fcliente").val(), cana: $("#fmespaga").val() }, function (data) {
					var monto = roundNumber(Number(data), 2);
					var cana = $("#fmespaga").val();
					var utribu = $("#utribu").val();
					$("#ftarifa").val(roundNumber(monto * utribu, 2));
					totaliza();
				});

			}

			$("#fmespaga").keyup(mespaga);
			$("#pagado").keyup(totaliza);
			$(".inputonlynum").numeric();

			$("#fcliente").autocomplete({
				source: function (req, add) {
					$.ajax({
						url: "'.site_url($buscaen).'",
						type: "POST",
						dataType: "json",
						data: { "q": req.term },
						success:
							function (data) {
								var sugiere = [];
								if (data.length == 0) {
									$("#fcliente").val("");
									$("#fnombre").val("");
									$("#fdire11").val("");
									$("#ftelefono").val("");
									$("#ftarifa").val("");
									$("#fupago").val("");
									$("#utribu").val("0");
									$("#utribu_val").text("0,000");
									$("#taritipo").val("");
									$("#fmespaga").val("12");
									apprise("Cliente inexistente");
								} else {
									$.each(data,
										function (i, val) {
											sugiere.push(val);
										}
									);
								}
								add(sugiere);
								totaliza();
							},
					})
				},
				minLength: 2,
				select: function (event, ui) {
					$("#fcliente").attr("readonly", "readonly");

					$("#fcliente").val(ui.item.value);
					$("#fnombre").val(ui.item.nombre);
					$("#ftelefono").val(ui.item.telefono);
					$("#ftarifa").val(ui.item.precio1);
					$("#fcodtar").val(ui.item.codigo);
					$("#fdire11").val(ui.item.direc);
					$("#fupago").val(ui.item.upago);
					$("#taritipo").val(ui.item.taritipo);
					$("#utribu").val(ui.item.utribu);
					$("#utribu_val").text(nformat(ui.item.utribu, 3));
					$("#fmespaga").val(ui.item.cana);
					mespaga();
					setTimeout(function () { $("#fcliente").removeAttr("readonly"); }, 1500);
				}
			});
		</script>

		<div style="background-color:#D0D0D0;font-weight:bold;font-size:14px;text-align:center"><table width="100%"><tr><td>Cobro de Servicios Mensuales</td><td></td><td> </td></tr></table></div>
		<p class="validateTips"></p>
		<form id="formcobroser">
		<fieldset style="border: 2px outset #9AC8DA;background: #FFFDE9;">
		<table width="90%" align="center" border="0">
		<tr>
			<td class="CaptionTD" align="right">Cliente:</td>
			<td>&nbsp;<input name="fcliente" id="fcliente" type="text" value="" maxlength="12" size="12" />
			<a href="'.site_url('ventas/scli/dataeditexpresser/create').'" target="_blank" onClick="window.open(this.href, this.target, \'width=500,height=550,screenx=\'+((screen.availWidth/2)-250)+\',screeny=\'+((screen.availHeight/2)-200)); return false;">'.image('add1-.png').'</a>
			</td>
			<td class="CaptionTD" align="right">Tel&eacute;fono: </td>
			<td>&nbsp;<input name="ftelefono" id="ftelefono" type="text" value="" maxlength="12" size="12" /></td>
		</tr>
		<tr>
			<td class="CaptionTD" align="right">Nombre: </td>
			<td colspan="3">&nbsp;<input name="fnombre" id="fnombre" value="" size="50" ></td>
		</tr>
		<tr>
			<td class="CaptionTD" align="right">Direcci&oacute;n: </td>
			<td colspan="3">&nbsp;<input name="fdire11" id="fdire11" value="" size="50"></td>
		</tr>
		<tr>
			<td class="CaptionTD" align="right">&nbsp;</td>
			<td colspan="3">&nbsp;<input name="fdire12" id="fdire12" value="" size="50"></td>
		</tr>
		</table>

		</fieldset>
		<fieldset style="border: 2px outset #9AC8DA;background: #FFFDE9;">
		<table width="90%" align="center" border="0">
		<tr>
			<td class="CaptionTD" align="right">&Uacute;ltimo Pago: </td>
			<td>&nbsp;<input name="fupago" id="fupago" type="text" value="201112" maxlength="6" size="9" class="inputonlynum" /></td>
			<td  class="CaptionTD"  align="right">Unidades Trub.</td>
			<td>&nbsp;<b id="utribu_val">0,000</b><input type="hidden" name="utribu"  id="utribu"  value="0" />
				<input type="hidden" name="fcodtar"  id="fcodtar"  value="" />
				<input type="hidden" name="taritipo" id="taritipo" value="" />
			</td>
			<td  class="CaptionTD"  align="right">Monto</td>
			<td>&nbsp;<input name="ftarifa" id="ftarifa" type="text" value="" maxlength="12" size="12"  class="inputonlynum" /></td>
		</tr>
		</table>
		</fieldset>

		</fieldset>
		<fieldset style="border: 2px outset #9AC8DA;background: #FFFDE9;">
		<table width="90%" align="center" border="0">
		<tr>
			<td class="CaptionTD" align="right">Nro de meses que paga: </td>
			<td>&nbsp;<input name="fmespaga" id="fmespaga" type="text" value="12" maxlength="12" size="8"  class="inputonlynum" /></td>
		</tr>
		</table>
		</fieldset>

		<fieldset style="border: 2px outset #9AC8DA;background: #FFFDE9;">
		<table style="width:93%;border-collapse:collapse;padding:0px;" align="center">
		<tr>
			<td class="CaptionTD" align="right">Forma de Pago</td>
			<td>&nbsp;'.$tarjeta.'</td>
			<td  class="CaptionTD"  align="right">N&uacute;mero</td>
			<td>&nbsp;<input name="fcomprob" id="fcomprob" type="text" value="" maxlength="12" size="12" /></td>
		</tr>
		<tr>
			<td align="right">Paga con:</td>
			<td ><input name="pagado" id="pagado" type="text" value="" maxlength="12" size="12"  class="inputonlynum" /></td>
			<td colspan="2" align="center"><div style="font-size:12px;font-weight:bold">Vuelto: <span id="vuelto">0,00</span></div></td>
		</tr>
		</tr>
		</table>
		</fieldset>

		<input id="fmonto"   name="fmonto"   type="hidden">
		<input id="fsele"    name="fsele"    type="hidden">
		<input id="fid"      name="fid"      type="hidden" value="">
		<input id="fgrid"    name="fgrid"    type="hidden">
		<br>
		<center><table id="abonados"><table></center>
		<table width="100%">
		<tr>
			<td align="center"><div id="grantotal" style="font-size:20px;font-weight:bold">Monto a pagar: <span id="montotot">0,00</span></div></td>
		</tr>
		</table>
		</form>';
		echo $salida;
	}

	//******************************************************************
	// Forma de Cobro de Gas por tarifa fija
	function fcobrogas(){
		$mSQL    = "SELECT tipo, CONCAT(tipo, ' ', nombre) descrip FROM tarjeta WHERE tipo NOT IN ('DE','NC','IR') AND mostrar='S' ORDER BY tipo ";
		$tarjeta = $this->datasis->llenaopciones($mSQL, true, 'fcodigo');
		$ivas    = $this->datasis->ivaplica();

		$suspe = $this->datasis->dameval('SELECT precio1 FROM sinv WHERE codigo="SUSPE"');

		$salida = '
		<script type="text/javascript">
			var msuspende = '.$suspe.';
			var totaliza = function () {
				var taritipo = $("#taritipo").val();
				var iva = 1;
				if (taritipo == "C") {
					iva = 1 + '.($ivas['tasa']/100).';
				}
				var meses = Number($("#fmespaga").val());
				var monto = Number($("#ftarifa").val());
				var pagado = Number($("#pagado").val());
				var total = meses * monto * iva;
				var vuelto = 0;
				if ($("#fsuspende").prop("checked")) {
					total = total + msuspende;
				}

				if (pagado > total) vuelto = pagado - total;
				$("#fmonto").val(nformat(total, 2));
				$("#montotot").text(nformat(total, 2));
				$("#vuelto").text(nformat(vuelto, 2));
			}';

			$salida.= '
			var mespaga = function () {
				$.post("'.site_url('ventas/mensualidad/tarigas').'", { cliente: $("#fcliente").val(), cana: $("#fmespaga").val() },
					function (data) {
						var json = JSON.parse(data);
						var monto = roundNumber(Number(json.promedio), 2);
						var cana = $("#fmespaga").val(json.cana);
						$("#ftarifa").val(json.promedio);
						$("#detames").html(json.deta);
						totaliza();
					});
			}';

			$salida.= '
			$("#fmespaga").keyup(mespaga);
			$("#pagado").keyup(totaliza);
			$(".inputonlynum").numeric(); ';

			$buscaen = 'ajax/buscascligas';

			$salida.= '
			$("#fcliente").autocomplete({
				source: function (req, add) {
					$.ajax({
						url: "'.site_url($buscaen).'",
						type: "POST",
						dataType: "json",
						data: { "q": req.term },
						success:
							function (data) {
								var sugiere = [];
								if (data.length == 0) {
									$("#fcliente").val("");
									$("#fnombre").val("");
									$("#fdire11").val("");
									$("#ftelefono").val("");
									$("#ftarifa").val("");
									$("#fupago").val("");
									$("#estatus").html("");
									$("#taritipo").val("");
									$("#fmespaga").val("1");
									$("#codapto").val("1");
									$("#direccion").html("");
									$("#aparto").val("");
									$("#fcedula").val("");
									$("#femail").val("");

								} else {
									$.each(data,
										function (i, val) {
											sugiere.push(val);
										}
									);
								}
								add(sugiere);
								totaliza();
							},
					})
				},
				minLength: 2,
				select: function (event, ui) {
					$("#fcliente").attr("readonly", "readonly");
					$("#fcliente").val(ui.item.value);
					$("#fnombre").val(ui.item.nombre);
					$("#ftelefono").val(ui.item.telefono);
					$("#ftarifa").val(ui.item.precio1);
					$("#fcodtar").val(ui.item.codigo);
					$("#fdire11").val(ui.item.direc);
					$("#fupago").val(ui.item.upago);
					$("#taritipo").val(ui.item.taritipo);
					$("#estatus").html(ui.item.estatus);
					$("#fmespaga").val(ui.item.cana);
					$("#codapto").val(ui.item.codapto);
					$("#direccion").html(ui.item.direccion);
					$("#aparto").val(ui.item.aparto);
					$("#fcedula").val(ui.item.rifci);
					$("#femail").val(ui.item.email);
					mespaga();
					setTimeout(function () { $("#fcliente").removeAttr("readonly"); }, 1500);
				}
			});
			$("#fsuspende").change(function () { totaliza(); });
		</script>

		<div style="background-color:#D0D0D0;font-weight:bold;font-size:14px;text-align:center">Cobro de Servicios de Gas</div>
		<p class="validateTips"></p>
		<form id="formcobroser">
		<table style="border:1px outset #9AC8DA;border-collapse: collapse;width:100%;align:center;" >
			<tr>
				<td class="CaptionTD" align="right">Cliente:</td>
				<td>&nbsp;<input name="fcliente" id="fcliente" type="text" value="" maxlength="12" size="12" /></td>
				<td class="CaptionTD" align="right">Telefono: </td>
				<td>&nbsp;<input name="ftelefono" id="ftelefono" type="text" value="" maxlength="12" size="12" /></td>
				<td class="CaptionTD" align="right">Cod.Apto: </td>
				<td>&nbsp;<input name="codapto" id="codapto" type="text" value="" maxlength="10" size="10" /></td>
			</tr><tr>
				<td class="CaptionTD" align="right">Nombre: </td>
				<td colspan="3">&nbsp;<input name="fnombre" id="fnombre" value="" size="40" ></td>
				<td class="CaptionTD" align="right">Nro. Apto: </td>
				<td>&nbsp;<input name="aparto" id="aparto" type="text" value="" maxlength="10" size="10" /></td>
			</tr><tr>
				<td class="CaptionTD" align="right">Cedula: </td>
				<td>&nbsp;<input name="fcedulo" id="fcedula" value="" size="13" ></td>
				<td class="CaptionTD" align="right">Email: </td>
				<td colspan="3">&nbsp;<input name="femail" id="femail" type="text" value="" maxlength="100" size="40" /></td>
			</tr><tr>
				<td colspan="6">&nbsp;<div id="direccion"></div></td>
			</tr>
		</table>
		<table width="100%"><tr>
		<td>
			<div id="detames" style="overflow:auto;border:1px solid #9AC8DA;background: #FAFAFA;height:220px;width:200px;font-size:1.2em;"></div>
		</td><td>
			<div style="border:1px outset #9AC8DA;text-align:center;font-size:1.8em;" >Estatus: <span id="estatus"></div></span>
			<table style="width:100%; text-align:center;border:1px outset #9AC8DA;" >
				<tr>
					<td class="CaptionTD" align="right">&Uacute;ltimo Pago: </td>
					<td>&nbsp;<input name="fupago" id="fupago" type="text" value="'.date('m-Y').'" maxlength="7" size="8" class="inputonlynum" /></td>
				</tr><tr>
					<td  class="CaptionTD"  align="right">Numero de Meses que paga:</td>
					<td><input name="fmespaga" id="fmespaga" type="text" value="1" maxlength="4" size="4"  class="inputonlynum" />
						<input type="hidden" name="fcodtar"  id="fcodtar"  value="" />
						<input type="hidden" name="taritipo" id="taritipo" value="" />
					</td>
				</tr><tr>
					<td  class="CaptionTD"  align="right">Promedio</td>
					<td>&nbsp;<input name="ftarifa" id="ftarifa" type="text" value="" maxlength="10" size="10"  class="inputonlynum" /></td>
				</tr><tr>
					<td align="center" colspan="2"><div id="grantotal" style="font-size:20px;font-weight:bold">Total: <span id="montotot">0,00</span></div></td>
				</tr>
			</table>

			<table style="width:100%; text-align:center;border:1px outset #9AC8DA;" >
				<tr>
					<td class="CaptionTD" align="right">Medio de Pago</td>
					<td>'.$tarjeta.'</td>
				</tr><tr>
					<td  class="CaptionTD"  align="right">N&uacute;mero de Cheque:</td>
					<td>&nbsp;<input name="fcomprob" id="fcomprob" type="text" value="" maxlength="12" size="12"  class="inputonlynum"/></td>
				</tr><tr>
					<td   class="CaptionTD" align="right">Paga con:</td>
					<td>&nbsp;<input name="pagado"   id="pagado"   type="text" value="" maxlength="12" size="12" class="inputonlynum" /></td>
				</tr><tr>
					<td class="CaptionTD" align="right"><span style="font-size:12px;font-weight:bold">Vuelto</span></td>
					<td><span id="vuelto">0,00</span></td>
				</tr>
			</table>
		</td>
		</tr><tr>
		<td colspan="2" style="font-size: 1.6em;background:#FFFF00;text-align:center;">
			  SUSPENDER ESTE CLIENTE (Bs. '.$suspe.') <input type="checkbox" id="fsuspende" name="fsuspende" >
		</td>
		</tr>

		</table>
		<input id="fmonto"   name="fmonto"   type="hidden">
		<input id="fsele"    name="fsele"    type="hidden">
		<input id="fid"      name="fid"      type="hidden" value="">
		<input id="fgrid"    name="fgrid"    type="hidden">
		<br>
		<center><table id="abonados"><table></center>
		</form>';
		echo $salida;
	}


	//******************************************************************
	//Json para llena la tabla de inventario
	function sfacsitems() {
		$numa    = $this->uri->segment($this->uri->total_segments());
		$tipoa   = $this->uri->segment($this->uri->total_segments()-1);
		$dbnuma  = $this->db->escape($numa);
		$dbtipoa = $this->db->escape($tipoa );


		$mSQL  = 'SELECT a.codigoa, a.desca, a.cana, a.preca, a.tota, a.iva, IF(a.pvp < a.preca, a.preca, a.pvp)  pvp, ROUND(100-a.preca*100/IF(a.pvp<a.preca,a.preca, a.pvp),2) descuento, ROUND(100-ROUND(a.precio4*100/(100+a.iva),2)*100/a.preca,2) precio4, a.detalle, a.fdespacha, a.udespacha, a.bonifica, b.id url ';
		$mSQL .= "FROM sitems a LEFT JOIN sinv b ON a.codigoa=b.codigo WHERE a.tipoa=${dbtipoa} AND a.numa=${dbnuma} ";
		$mSQL .= "ORDER BY a.codigoa";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			$retArray = array();
			foreach( $query->result_array() as  $row ) {
				$retArray[] = $row;
			}
			$data = json_encode($retArray);
			$ret = "{data:" . $data .",\n";
			$ret .= "recordType : 'array'}";
		} else {
			$ret = '{data : []}';
		}
		echo $ret;
	}

	//******************************************************************
	// Recibir retencion de IVA
	function sfacreiva(){
		$reinte = $this->uri->segment($this->uri->total_segments());
		$efecha = $this->uri->segment($this->uri->total_segments()-1);
		$fecha  = $this->uri->segment($this->uri->total_segments()-2);
		$numero = $this->uri->segment($this->uri->total_segments()-3);
		$id     = intval($this->uri->segment($this->uri->total_segments()-4));
		$mdevo  = 'Exito';

		// status de la factura
		$fecha  = substr($fecha, 6,4).substr($fecha, 3,2).substr($fecha, 0,2);
		$efecha = substr($efecha,6,4).substr($efecha,3,2).substr($efecha,0,2);

		$tipo_doc = $this->datasis->dameval("SELECT tipo_doc FROM sfac WHERE id=${id}");
		$referen  = $this->datasis->dameval("SELECT referen  FROM sfac WHERE id=${id}");
		$numfac   = $this->datasis->dameval("SELECT numero   FROM sfac WHERE id=${id}");
		$cod_cli  = $this->datasis->dameval("SELECT cod_cli  FROM sfac WHERE id=${id}");
		$monto    = $this->datasis->dameval("SELECT ROUND(iva*0.75,2)  FROM sfac WHERE id=${id}");
		$factura  = $this->datasis->dameval("SELECT factura  FROM sfac WHERE id=${id}");

		$anterior = $this->datasis->dameval("SELECT reiva FROM sfac WHERE id=${id}");
		$usuario = addslashes($this->session->userdata('usuario'));

		if(strlen($numero) == 14){
			if($anterior == 0){
				$mSQL = "UPDATE sfac SET reiva=round(iva*0.75,2), creiva='${numero}', freiva='${fecha}', ereiva='${efecha}' WHERE id=${id}";
				$this->db->simple_query($mSQL);

				$transac = $this->datasis->prox_sql('ntransa');
				$transac = str_pad($transac, $this->datasis->long, "0", STR_PAD_LEFT);

				if ($referen == 'C') {
					$saldo =  $this->datasis->dameval("SELECT monto-abonos FROM smov WHERE tipo_doc='FC' AND numero='${numfac}'");
				}

				if ( $tipo_doc == 'F') {
					if ($referen == 'E') {
						// FACTURA PAGADA AL CONTADO GENERA ANTICIPO
						$mnumant = $this->datasis->prox_sql('nancli');
						$mnumant = str_pad($mnumant, $this->datasis->long, "0", STR_PAD_LEFT);

						$mSQL = "INSERT INTO smov  (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, nroriva, emiriva )
						SELECT cod_cli, nombre, 'AN' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, freiva vence,
							CONCAT('RET/IVA DE ',cod_cli,' A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
							CURDATE() estampa, CURTIME() hora, '$transac' transac, '".$usuario."' usuario, creiva, ereiva
						FROM sfac WHERE id=${id}";
						$this->db->simple_query($mSQL);
						$mdevo = "<h1 style='color:green;'>EXITO</h1>Retenci&oacute;n Guardada, Anticipo Generado por factura pagada al contado";
					} elseif ($referen == 'C') {
						// Busca si esta cancelada
						$tiposfac = 'FC';
						if ( $tipo_doc == 'D') $tiposfac = 'NC';
						$mSQL = "SELECT monto-abonos saldo FROM smov WHERE numero='${numfac}' AND cod_cli='${cod_cli}' AND tipo_doc='${tiposfac}'";
						$saldo = $this->datasis->dameval($mSQL);
						if ( $saldo < $monto ) {  // crea anticipo
							$mnumant = $this->datasis->prox_sql('nancli');
							$mnumant = str_pad($mnumant, $this->datasis->long, '0', STR_PAD_LEFT);
							$mSQL = "INSERT INTO smov  (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, nroriva, emiriva )
							SELECT cod_cli, nombre, 'AN' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, freiva vence,
								CONCAT('APLICACION DE RETENCION A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
								curdate() estampa, curtime() hora, '$transac' transac, '".$usuario."' usuario, creiva, ereiva
							FROM sfac WHERE id=$id";
							$this->db->simple_query($mSQL);
							$mdevo = "<h1 style='color:green;'>EXITO</h1>Cambios Guardados, Anticipo Generado por factura ya pagada";
							memowrite($mSQL,"sfacreivaAN");
						} else {
							$mnumant = $this->datasis->prox_sql('nccli');
							$mnumant = str_pad($mnumant, $this->datasis->long, '0', STR_PAD_LEFT);
							$mSQL = "INSERT INTO smov (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, codigo, descrip, nroriva, emiriva )
								SELECT cod_cli, nombre, 'NC' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, reiva abonos, freiva vence,
								CONCAT('APLICACION DE RETENCION A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
								curdate() estampa, curtime() hora, '$transac' transac, '".$usuario."' usuario,
								'NOCON 'codigo, 'NOTA DE CONTABILIDAD' descrip, creiva, ereiva
								FROM sfac WHERE id=$id";
							$this->db->simple_query($mSQL);

							// ABONA A LA FACTURA
							$mSQL = "UPDATE smov SET abonos=abonos+$monto WHERE numero='${numfac}' AND cod_cli='${cod_cli}' AND tipo_doc='$tiposfac'";
							$this->db->simple_query($mSQL);

							//Crea la relacion en ccli
							$mdevo = "<h1 style='color:green;'>EXITO</h1>Cambios Guardados, Nota de Credito generada y aplicada a la factura";
						}
					}
					//$mnumant = $this->datasis->prox_sql("ndcli");
					//$mnumant = str_pad($mnumant, 8, "0", STR_PAD_LEFT);
					$mnumant = 'I'.$this->datasis->fprox_numero('ndint',-1);
					$mSQL = "INSERT INTO smov (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, tipo_ref, num_ref, estampa, hora, usuario, transac, codigo, descrip, nroriva, emiriva )
						SELECT 'REIVA' cod_cli, 'RETENCION DE I.V.A. POR COMPENSAR' nombre, 'ND' tipo_doc, '$mnumant' numero, freiva fecha,
						reiva monto, 0 impuesto, 0 abonos, freiva vence, CONCAT('RET/IVA DE ',cod_cli,' A ',tipo_doc,numero) observa1,
						IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref, curdate() estampa,
						curtime() hora, '".$usuario."' usuario, '$transac' transac, 'NOCON 'codigo,
						'NOTA DE CONTABILIDAD' descrip, creiva, ereiva
					FROM sfac WHERE id=$id";
					$this->db->simple_query($mSQL);
				} else {
					// DEVOLUCIONES GENERA ND AL CLIENTE
					$mnumant = 'I'.$this->datasis->fprox_numero('ndint',-1);

					$mSQL = "INSERT INTO smov  (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, nroriva, emiriva )
					SELECT cod_cli, nombre, 'ND' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, freiva vence,
						CONCAT('RET/IVA DE ',cod_cli,' A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
						CURDATE() estampa, CURTIME() hora, '${transac}' transac, '".$usuario."' usuario, creiva, ereiva
					FROM sfac WHERE id=${id}";
					$this->db->simple_query($mSQL);
					$mdevo = "<h1 style='color:green;'>EXITO</h1>Retenci&oacute;n Guardada, Anticipo Generado por factura pagada al contado";

					// Debe abonar la ND si existe un AN
					/*
					if ($referen == 'E') {
						// DEVOLUCIONES PAGADA AL CONTADO GENERA
						$mnumant = $this->datasis->prox_sql("ndcli");
						$mnumant = str_pad($mnumant, 8, "0", STR_PAD_LEFT);

						$mSQL = "INSERT INTO smov  (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, nroriva, emiriva )
						SELECT cod_cli, nombre, 'ND' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, freiva vence,
							CONCAT('RET/IVA DE ',cod_cli,' A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
							curdate() estampa, curtime() hora, '$transac' transac, '".$usuario."' usuario, creiva, ereiva
						FROM sfac WHERE id=$id";
						$this->db->simple_query($mSQL);
						$mdevo = "<h1 style='color:green;'>EXITO</h1>Retencion Guardada, Anticipo Generado por factura pagada al contado";
					} elseif ($referen == 'C') {
						// B
						$tiposfac = 'FC';
						if ( $tipo_doc == 'D') $tiposfac = 'NC';
						$mSQL = "SELECT monto-abonos saldo FROM smov WHERE numero='$numfac' AND cod_cli='$cod_cli' AND tipo_doc='$tiposfac'";
						$saldo = $this->datasis->dameval($mSQL);
						if ( $saldo < $monto ) {  // crea anticipo
							$mnumant = $this->datasis->prox_sql("nancli");
							$mnumant = str_pad($mnumant, 8, "0", STR_PAD_LEFT);
							$mSQL = "INSERT INTO smov  (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, nroriva, emiriva )
							SELECT cod_cli, nombre, 'AN' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, freiva vence,
								CONCAT('APLICACION DE RETENCION A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
								curdate() estampa, curtime() hora, '$transac' transac, '".$usuario."' usuario, creiva, ereiva
							FROM sfac WHERE id=$id";
							$this->db->simple_query($mSQL);
							$mdevo = "<h1 style='color:green;'>EXITO</h1>Cambios Guardados, Anticipo Generado por factura ya pagada";
							memowrite($mSQL,"sfacreivaAN");
						} else {
							$mnumant = $this->datasis->prox_sql("nccli");
							$mnumant = str_pad($mnumant, 8, "0", STR_PAD_LEFT);
							$mSQL = "INSERT INTO smov (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, tipo_ref, num_ref, estampa, hora, transac, usuario, codigo, descrip, nroriva, emiriva )
								SELECT cod_cli, nombre, 'NC' tipo_doc, '$mnumant' numero, freiva fecha, reiva monto, 0 impuesto, reiva abonos, freiva vence,
								CONCAT('APLICACION DE RETENCION A DOC. ',tipo_doc,numero) observa1, IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref,
								curdate() estampa, curtime() hora, '$transac' transac, '".$usuario."' usuario,
								'NOCON 'codigo, 'NOTA DE CONTABILIDAD' descrip, creiva, ereiva
								FROM sfac WHERE id=$id";
							$this->db->simple_query($mSQL);

							// ABONA A LA FACTURA
							$mSQL = "UPDATE smov SET abonos=abonos+$monto WHERE numero='$numfac' AND cod_cli='$cod_cli' AND tipo_doc='$tiposfac'";
								$this->db->simple_query($mSQL);

							//Crea la relacion en ccli

							$mdevo = "<h1 style='color:green;'>EXITO</h1>Cambios Guardados, Nota de Credito generada y aplicada a la factura";
						}
					}*/

					//Devoluciones debe crear un NC si esta en el periodo
					$mnumant = $this->datasis->prox_sql('nccli');
					$mnumant = str_pad($mnumant, $this->datasis->long, '0', STR_PAD_LEFT);
					$mSQL = "INSERT INTO smov (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, tipo_ref, num_ref, estampa, hora, usuario, transac, codigo, descrip, nroriva, emiriva )
						SELECT 'REIVA' cod_cli, 'RETENCION DE I.V.A. POR COMPENSAR' nombre, 'NC' tipo_doc, '$mnumant' numero, freiva fecha,
						reiva monto, 0 impuesto, 0 abonos, freiva vence, CONCAT('RET/IVA DE ',cod_cli,' A ',tipo_doc,numero) observa1,
						IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref, curdate() estampa,
						curtime() hora, '".$usuario."' usuario, '$transac' transac, 'NOCON 'codigo,
						'NOTA DE CONTABILIDAD' descrip, creiva, ereiva
					FROM sfac WHERE id=$id";
					$this->db->simple_query($mSQL);
					memowrite($mSQL,"sfacreivaND");

				}
			}else{
				$mdevo = "<h1 style='color:red;'>ERROR</h1>Retenci&oacute;n ya aplicada";
			}
		}else
			$mdevo = "<h1 style='color:red;'>ERROR</h1>Longitud del comprobante menor a 14 caracteres, corrijalo y vuelva a intentar";
		echo $mdevo;
	}

	//******************************************************************
	// Reintegrar retencion de IVA
	function sfacreivaef(){
		$id     = intval($this->uri->segment($this->uri->total_segments()));
		$reinte = 0;
		$numero = rawurldecode($this->input->post('numero'));
		$fecha  = rawurldecode($this->input->post('fecha'));
		$efecha = rawurldecode($this->input->post('efecha'));
		$caja   = rawurldecode($this->input->post('caja'));
		$cheque = rawurldecode($this->input->post('cheque'));
		$benefi = rawurldecode($this->input->post('benefi'));

		$mdevo  = 'Exito';

		// status de la factura
		$fecha  = substr($fecha, 6,4).substr($fecha, 3,2).substr($fecha, 0,2);
		$efecha = substr($efecha,6,4).substr($efecha,3,2).substr($efecha,0,2);

		$tipo_doc = $this->datasis->dameval("SELECT tipo_doc FROM sfac WHERE id=${id}");
		$referen  = $this->datasis->dameval("SELECT referen  FROM sfac WHERE id=${id}");
		$numfac   = $this->datasis->dameval("SELECT numero   FROM sfac WHERE id=${id}");
		$cod_cli  = $this->datasis->dameval("SELECT cod_cli  FROM sfac WHERE id=${id}");
		$monto    = $this->datasis->dameval("SELECT ROUND(iva*0.75,2)  FROM sfac WHERE id=${id}");
		$anterior = $this->datasis->dameval("SELECT reiva FROM sfac WHERE id=${id}");

		$usuario  = addslashes($this->session->userdata('usuario'));
		$codbanc  = substr($caja,0,2);

		$dbcodbanc= $this->db->escape($codbanc);
		$dbcheque = $this->db->escape($cheque);
		$dbfecha  = $this->db->escape($fecha);
		$dbnumero = $this->db->escape($numero);
		$dbefecha = $this->db->escape($efecha);
		$dbcaja   = $this->db->escape($caja  );
		$dbcheque = $this->db->escape($cheque);
		$dbbenefi = $this->db->escape($benefi);
		$dbnumfac = $this->db->escape($numfac);

		$verla = 0;

		if ($codbanc == '__') {
			$tbanco  = '';
			$cheque  = '';
		} else {
			$tbanco  = $this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc=${dbcodbanc}");
			$cheque  = str_pad($cheque, 12, '0', STR_PAD_LEFT);
			$query   = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op='CH' AND codbanc=${dbcodbanc} AND numero=${dbcheque}";
			if($tbanco != 'CAJ'){
				$verla = $this->datasis->dameval($query);
			}
		}

		if($verla == 0){
			if ( strlen($numero) == 14 ){
				if($anterior == 0){
					$mSQL = "UPDATE sfac SET reiva=ROUND(iva*0.75,2), creiva=${dbnumero}, freiva=${dbfecha}, ereiva=${dbefecha} WHERE id=${id}";
					$this->db->simple_query($mSQL);

					$transac = $this->datasis->prox_sql('ntransa');
					$transac = str_pad($transac, $this->datasis->long, '0', STR_PAD_LEFT);

					if($codbanc == '__'){  // manda a cxp
						if ( $tipo_doc == 'F' ) {
							// crea un registro en sprm
							$this->db->simple_query($mSQL);
							$mnumant  = $this->datasis->prox_sql('num_nd');
							$mnumant  = str_pad($mnumant, $this->datasis->long, '0', STR_PAD_LEFT);
							$dbobserva= $this->db->escape("REINTEGRO POR RETENCION A DOCUMENTO ${numfac}");
							$mSQL = "INSERT INTO sprm (cod_prv, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, tipo_ref, num_ref, estampa, hora, usuario, transac, codigo, descrip )
								SELECT 'REINT' cod_prv, 'REINTEGRO A CLIENTE' nombre, 'ND' tipo_doc, '${mnumant}' numero, freiva fecha,
								reiva monto, 0 impuesto, 0 abonos, freiva vence, ${dbobserva} observa1,
									IF(tipo_doc='F','FC', 'DV') tipo_ref, numero num_ref, CURDATE() estampa,
								CURTIME() hora, '".$usuario."' usuario, '${transac}' transac, 'NOCON' codigo,
								'NOTA DE CONTABILIDAD' descrip
							FROM sfac WHERE id=${id}";
							$this->db->simple_query($mSQL);

							$mdevo = "<h1 style='color:green;'>EXITO</h1>Cambios Guardados, Nota de Cr&eacute;dito generada y ND en CxP por Reintero (REINT) ";
						} else {
							//Devoluciones
						}


					}else{
						if($tbanco == 'CAJ'){
							$m = 1;
							while ( $m > 0 ) {
								$cheque = $this->datasis->prox_sql("ncaja${codbanc}");
								$cheque = str_pad($cheque, 12, '0', STR_PAD_LEFT);
								$m = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE codbanc=${dbcodbanc} AND tipo_op='ND' AND numero=${dbcheque}");
							}
						}

						$negreso = $this->datasis->prox_sql('negreso');
						$negreso = str_pad($negreso, $this->datasis->long, '0', STR_PAD_LEFT);

						$saldo = 0;
						if ($referen == 'C') {
							$saldo =  $this->datasis->dameval("SELECT monto-abonos FROM smov WHERE tipo_doc='FC' AND numero=${dbnumfac}");
						}
						if ( $tipo_doc == 'F' ) {
							// crea un registro en bmov
							$dbconcepto="REINTEGRO DE RETENCION APLICADA A FC ${numfac}";
							$mSQL  = "INSERT INTO bmov ( codbanc, moneda, numcuent, banco, saldo, tipo_op, numero,fecha, clipro, codcp, nombre, monto, concepto, benefi, posdata, liable, transac, usuario, estampa, hora, negreso ) ";
							$mSQL .= "SELECT ${dbcodbanc} codbanc, b.moneda, b.numcuent, ";
							$mSQL .= "b.banco, b.saldo, IF(b.tbanco='CAJ','ND','CH') tipo_op, ${dbcheque} numero, ";
							$mSQL .= "a.freiva, 'C' clipro, a.cod_cli codcp, a.nombre, a.reiva monto, ";
							$mSQL .= "${dbconcepto} concepto, ";
							$mSQL .= "${dbbenefi} benefi, a.freiva posdata, 'S' liable, '${transac}' transac, ";
							$mSQL .= "'${usuario}' usuario, CURDATE() estampa, CURTIME() hora, '${negreso}' negreso ";
							$mSQL .= "FROM sfac a JOIN banc b ON b.codbanc=${dbcodbanc}";
							$mSQL .= "WHERE a.id=${id}";
							$this->db->simple_query($mSQL);

							$mdevo = "<h1 style='color:green;'>EXITO</h1>Cambios Guardados, Nota de Cr&eacute;dito generada y cargo en caja generado";
						} else {
							//Devoluciones
						}
					}
					if($tipo_doc == 'F'){
						$this->db->simple_query($mSQL);
						//$mnumant  = $this->datasis->prox_sql('ndcli');
						//$mnumant  = str_pad($mnumant, 8, '0', STR_PAD_LEFT);
						$mnumant  = 'I'.$this->datasis->fprox_numero('ndint',-1);
						$dbobserva= $this->db->escape("APLICACION DE RETENCION A DOCUMENTO ${numfac}");
						$mSQL = "INSERT INTO smov (cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, tipo_ref, num_ref, estampa, hora, usuario, transac, codigo, descrip, nroriva, emiriva )
							SELECT 'REIVA' cod_cli, 'RETENCION DE IVA POR COMPENSAR' nombre, 'ND' tipo_doc, '${mnumant}' numero, freiva fecha,
							reiva monto, 0 impuesto, 0 abonos, freiva vence, ${dbobserva} observa1,
								IF(tipo_doc='F','FC', 'DV' ) tipo_ref, numero num_ref, CURDATE() estampa,
							CURTIME() hora, '".$usuario."' usuario, '${transac}' transac, 'NOCON' codigo,
							'NOTA DE CONTABILIDAD' descrip, creiva, ereiva
						FROM sfac WHERE id=${id}";
						$this->db->simple_query($mSQL);
					} else {
						//Devoluciones
					}
				}else{
					$mdevo = "<h1 style='color:red;'>ERROR</h1>Retenci&oacute;n ya aplicada";
				}
			}else{
				$mdevo = "<h1 style='color:red;'>ERROR</h1>Longitud del comprobante menor a 14 caracteres, corrijalo y vuelva a intentar";
			}
		}else{
			$mdevo = "<h1 style='color:red;'>ERROR</h1>Un cheque con ese n&uacute;mero ya existe (${cheque}) ";
		}
		echo $mdevo;
	}

	//******************************************************************
	// json para llena la tabla de inventario
	function sfacsig() {
		$numa    = $this->uri->segment($this->uri->total_segments());
		$tipoa   = $this->uri->segment($this->uri->total_segments()-1);
		$dbnuma  = $this->db->escape($numa);
        $dbtipoa = $this->db->escape($tipoa);

		$mSQL  = 'SELECT a.codigoa, a.desca, a.cana, a.preca, a.tota, a.iva, IF(a.pvp < a.preca, a.preca, a.pvp)  pvp, ROUND(100-a.preca*100/IF(a.pvp<a.preca,a.preca, a.pvp),2) descuento, ROUND(100-ROUND(a.precio4*100/(100+a.iva),2)*100/a.preca,2) precio4, a.detalle, a.fdespacha, a.udespacha, a.bonifica, b.id url ';
		$mSQL .= "FROM sitems a LEFT JOIN sinv b ON a.codigoa=b.codigo WHERE a.tipoa=${dbtipoa} AND a.numa=${dbnuma} ";
		$mSQL .= "ORDER BY a.codigoa";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			$retArray = array();
			foreach( $query->result_array() as  $row ) {
				$retArray[] = $row;
			}
			$data = json_encode($retArray);
			$ret = "{data:" . $data .",\n";
			$ret .= "recordType : 'array'}";
		} else {
			$ret = '{data : []}';
		}
		echo $ret;
	}

	function creadpfacf($numero){
		$this->rapyd->load('dataform');

		$form = new DataForm($this->url.'creadpfac/'.$numero);
		$form->title('Sellecione el Almac&eacute;n');

		$form->alma = new dropdownField('Almac&eacute;n', 'alma');
		$form->alma->options("SELECT ubica,ubides FROM caub WHERE invfis='N' AND gasto='N'");

		$form->submit('btnsubmit','Facturar');
		$form->build_form();

		$data['content'] = $form->output;
		$data['title']   = heading('Convertir Pedido en Factura');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function creadpfac($numero){
		//inhabilitado por no pasar por las validaciones
		return false;
/*
		$alma    =$this->input->post('alma');
		$numeroe =$this->db->escape($numero);
		$user    =$this->session->userdata('usuario');
		$nsfac   =$this->datasis->fprox_numero('nsfac');
		$transac =$this->datasis->fprox_numero('transac');
		$almae   =$this->db->escape($alma);

		// CREA ENCABEZADO DE LA FACTURA SFAC
		$query="
		INSERT INTO sfac (`tipo_doc`,`numero`,`fecha`,`vence`,`vd`,`cod_cli`,`rifci`,`nombre`,`direc`,`dire1`,`referen`,`iva`,`inicial`,`totals`,`totalg`,`observa`,`observ1`,`cajero`,`almacen`,`peso`,`pedido`,`usuario`,`estampa`,`hora`,`transac`,`zona`,`ciudad`,`comision`,`exento`,`tasa`,`reducida`,`sobretasa`,`montasa`,`monredu`,`monadic`)
		SELECT 'F','$nsfac',a.fecha,DATE_ADD(a.fecha, INTERVAL (SELECT b.formap FROM scli b WHERE b.cliente=a.cod_cli) DAY) vence,
		a.vd,a.cod_cli,a.rifci,a.nombre,a.direc,a.dire1,'C' referen,a.iva,0 inicial,a.totals,a.totalg,a.observa,a.observ1,
		a.cajero,$almae,a.peso,a.numero,'$user',now() estampa,CURTIME() hora,'$transac',a.zona,a.ciudad,0,SUM(d.tota)*(d.iva=0) exento,
		ROUND(SUM(d.tota*(SELECT tasa FROM civa e ORDER BY fecha desc LIMIT 1)/100)*(d.iva=(SELECT tasa FROM civa e ORDER BY fecha desc LIMIT 1))) tasa,
		ROUND(SUM(d.tota*(SELECT redutasa FROM civa e ORDER BY fecha desc LIMIT 1)/100)*(d.iva=(SELECT redutasa FROM civa e ORDER BY fecha desc LIMIT 1))) redutasa,
		ROUND(SUM(d.tota*(SELECT sobretasa FROM civa e ORDER BY fecha desc LIMIT 1)/100)*(d.iva=(SELECT sobretasa FROM civa e ORDER BY fecha desc LIMIT 1))) sobretasa,
		ROUND(SUM(d.tota)*(d.iva=(SELECT tasa FROM civa e ORDER BY fecha desc LIMIT 1))) montasa,
		ROUND(SUM(d.tota)*(d.iva=(SELECT redutasa FROM civa e ORDER BY fecha desc LIMIT 1))) monredu,
		ROUND(SUM(d.tota)*(d.iva=(SELECT sobretasa FROM civa e ORDER BY fecha desc LIMIT 1))) monadic
		FROM pfac a
		JOIN itpfac d ON a.numero=d.numa
		WHERE a.numero=${numeroe}";

		$this->db->query($query);
		$id_sfac=$this->db->insert_id();


		INSERT INTO sfac (tipo_doc, numero, fecha, vence,vd, cod_cli, rifci, nombre, direc, dire1, referen, iva, inicial,totals,totalg, observa, cajero, almacen, peso, pedido, usuario, estampa, hora,transac, zona, ciudad, comision, exento, tasa, reducida, sobretasa, montasa, monredu, monadic)
		SELECT 'F' tipo_doc, a.numero, a.fecha,a.vence, a.vendedor, a.cod_cli, b.rifci, a.nombre, b.dire11 direc, b.dire12 dire1, 'C' referen, a.impuesto iva, 0 inicial,a.monto-a.impuesto totals,a.monto totalg,  "FACTURA DE CREDITO" observa, b.vendedor cajero, '0001' almacen, 0 peso, '' pedido, a.usuario, a.estampa, a.hora, a.transac, b.zona,b.ciudad1,0 comision, a.exento, a.tasa, 0 redutasa, a.sobretasa, a.montasa, a.monredu, a.monadic
		FROM smov a
		JOIN scli b ON a.cod_cli=b.cliente
		WHERE a.numero IN ('00028511','00028510','00028508') AND tipo_doc='FC' AND fecha = '2020-09-22'


		// CREA ENCABEZADO DE LA FACTURA SFAC
		$query="
		INSERT INTO sitems (`tipoa`,`numa`,`codigoa`,`desca`,`cana`,`preca`,`tota`,`iva`,`fecha`,`vendedor`,`costo`,`pvp`,`cajero`,`mostrado`,`usuario`,`estampa`,`hora`,`transac`,`precio4`,`id_sfac`)
		SELECT 'F','$nsfac',d.codigoa,d.desca,d.cana,d.preca,d.tota,d.iva,CURDATE(),d.vendedor,d.costo,d.pvp,
		d.cajero,d.mostrado,'$user' usuario,NOW() estampa,CURTIME(),'$transac',c.precio4,$id_sfac idsfac
		FROM pfac a
		JOIN itpfac d ON a.numero=d.numa
		JOIN sinv c ON d.codigoa=c.codigo
		WHERE a.numero=${numeroe}";
		$this->db->query($query);

		$query="
		INSERT IGNORE INTO smov ( cod_cli, nombre, dire1, dire2, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, estampa, usuario, hora, transac, tasa, montasa, reducida, monredu, sobretasa, monadic, exento )
		SELECT cod_cli, nombre, direc, dire1, tipo_doc, numero, fecha, totalg, iva,   0 abonos, vence,
		if(tipo_doc='D', 'DEVOLUCION EN VENTAS', 'FACTURA DE CREDITO' ) observa1, estampa, usuario, hora, transac, tasa, montasa, reducida, monredu, sobretasa, monadic, exento
		FROM sfac WHERE transac='$transac' AND referen='C'
		LIMIT 1";
		$this->db->query($query);

		$query="
		SELECT a.codigoa,b.almacen,-1*a.cana cana
		FROM sitems a
		JOIN sfac b ON a.id_sfac=b.id
		JOIN caub c ON b.almacen=c.ubica
		WHERE b.transac='$transac'
		";

		$query=$this->db->query($query);
		foreach($query->result as $row)
		$this->datasis->sinvcarga($row->codigoa,$row->almacen,$row->cana);

		redirect($this->url."dataedit/show/${id_sfac}");
*/
	}

	//******************************************************************
	//
	function tabla(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$dbid = $this->db->escape($id);

		$estilo = 'width:100%;border-collapse:collapse;padding:0px;';
		$mSQL = "
		SELECT a.cod_cli,a.transac,a.referen,a.tipo_doc,a.numero,a.reparto,a.fecha, 
			   b.email, a.spre, a.maestra, a.factura,a.totals, a.inicial, b.tiva
		FROM sfac a
		JOIN scli b ON a.cod_cli = b.cliente
		WHERE a.id=${dbid}";
		$row = $this->datasis->damerow($mSQL);

		if(empty($row)){
			return false;
		}
		$tiva     = $row['tiva'];
		$cliente  = $row['cod_cli'];
		$transac  = $row['transac'];
		$referen  = $row['referen'];
		$numero   = $row['numero'];
		$reparto  = intval($row['reparto']);
		$orgtipo  = $row['tipo_doc'];
		$fecha    = $row['fecha'];
		$email    = strtolower(trim($row['email']));
		$spre     = $row['spre'];
		$maestra  = $row['maestra'];
		$factura  = $row['factura'];
		$totals   = floatval($row['totals']);
		$inicial  = floatval($row['inicial']);
		
		
		if($orgtipo=='F'){
			$tipo_doc  = 'FC';
		}elseif($orgtipo=='D'){
			$tipo_doc  = 'NC';
		}elseif($orgtipo=='T'){
			$tipo_doc  = 'ND';
		}else{
			return false;
		}

		if(empty($transac) && $referen<>'P'){
			return false; //Proveniente de migracion
		}

		$bono = $this->datasis->dameval('SELECT numero FROM restbono WHERE factura="'.$numero.'"');

		$this->db->query("UPDATE sfac SET manual='N' WHERE manual<>'S' AND id=${dbid}");

		$dbcliente = $this->db->escape($cliente);
		$dbtransac = $this->db->escape($transac);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbnumero  = $this->db->escape($numero);
		$dbfecha   = $this->db->escape($fecha);

		// Elimina de SMOV cuando tipo_doc es 'X'
		if($referen=='C' && $orgtipo=='X'){
			$mSQL = "DELETE FROM smov WHERE transac=${dbtransac} AND cod_cli=${dbcliente} AND numero=${dbnumero} LIMIT 1";
			$this->db->simple_query($mSQL);
		}

		//Arregla la CxC
		if($referen=='C' && in_array($tipo_doc,array('NC','FC'))){
			$pivaret=0;
			if($tipo_doc=='FC' && $tiva=='E'){
				$pivaret=$this->datasis->traevalor('IVARET','Porcentaje del impuesto que deben retener los clientes (75, 100, 0)','SFAC');
				if($pivaret=='' || is_null($pivaret)){ $pivaret=75; }
				$pivaret=floatval($pivaret);
			}

			$mSQL = "SELECT COUNT(*) AS cana FROM smov WHERE transac=${dbtransac} AND cod_cli=${dbcliente} AND tipo_doc=${dbtipo_doc}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana==0){
				$this->creacxc( $transac, $numero, $orgtipo, $pivaret );
			} 
		}

		$salida = '';
		if($email!='') $salida = 'email: <b>'.$email.'</b>';

		$salida .= '<br>';
		if($referen!='P'){
			$salida .= '<table style="'.$estilo.'" border="1">';
			$pago  = 0;
			$pagod = 0;
			$encab = false;
			//Revisa formas de pago sfpa
			$mSQL = "SELECT tipo, num_ref, monto, montod 
					 FROM sfpa 
					 WHERE transac=${dbtransac} AND numero=${dbnumero} AND monto<>0";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$encab = true;
				$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan="3">Forma de Pago</td></tr>';
				$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tipo</td><td align="center">Monto</td><td align="center">USD</td></tr>';
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['montod']).'</td>';
					$salida .= '</tr>';
					$pago   += $row['monto'];
					$pagod  += $row['montod'];
				}
			}

			$mSQL = "SELECT a.tipoccli AS tipo, a.numccli AS numero,a.abono AS monto,a.reteiva,a.reten,a.mora,a.ppago,a.cambio,a.transac, b.nfiscal,b.id, TRIM(b.codigo) AS codigo
			FROM itccli AS a
			JOIN smov   AS b ON a.tipoccli=b.tipo_doc AND a.numccli= b.numero
			WHERE a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero}";
			$qquery = $this->db->query($mSQL);
			if($qquery->num_rows() > 0){
				if(!$encab){
					$salida .= '<tr bgcolor="#E7E3E7"><td colspan="3">Forma de Pago</td></tr>';
					$salida .= '<tr bgcolor="#E7E3E7"><td>Tipo</td><td align="center">N&uacute;mero</td><td align="center">Monto</td></tr>';
				}
				foreach($qquery->result_array() as $row){
					if($row['transac']==$transac && $inicial-$row['monto']==0){ continue; }

					$salida .= '<tr bgcolor="#D3D3FF">';
					$salida .= '<td>'.$row['tipo'].'</td>';
					if(empty($row['codigo']) || $row['codigo']=='NOCON' || $row['tipo']!='NC'){
						$salida .= '<td>'.$row['numero'].'</td>';
					}else{
						$ndnfiscal= trim($row['nfiscal']);
						if(empty($ndnfiscal)){
							$oclick = " ondblclick='printsmov(".$row['id'].")'";
							$color  = '5A5AA1';
						}else{
							$oclick = '';
							$color  = '000000';
						}
						$salida .= '<td><b style="cursor: pointer;color:#'.$color.'" '.$oclick.' title="Doble click para imprimir documento">'.$row['numero'].'</b></td>';
					}
					$salida .= '<td align="right">'.nformat($row['monto']).'</td>';
					$salida .= '</tr>';
					$pago += $row['monto'];
				}
			}
			if($pago>0){
				$salida .= '<tr bgcolor="#E7E3E7"><td align="right">Total<td align="right"><b>'.nformat($pago).'</b></td><td align="right"><b>'.nformat($pagod).'</b></td></tr>';
			}
			$salida .= '</table>';
		}

		//Cuentas por Cobrar
		$mSQL = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha DESC ";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= '<br><table style="'.$estilo.'" border="1">';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'3\'>Movimiento Pendientes en CxC</td></tr>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
			$i = 1;
			foreach($query->result_array() as $row){
				if($i < 6){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
					$salida .= '</tr>';
				}
				if($i == 6){
					$salida .= '<tr>';
					$salida .= '<td colspan=\'3\'>Mas......</td>';
					$salida .= '</tr>';
				}
				if($row['tipo_doc'] == 'FC' or $row['tipo_doc'] == 'ND' or $row['tipo_doc'] == 'GI'){
					$saldo += $row['monto']-$row['abonos'];
				}else{
					$saldo -= $row['monto']-$row['abonos'];
				}
				$i ++;
			}
			$salida .= '<tr bgcolor=\'#D7C3C7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}
		$query->free_result();

		// Revisa movimiento de bancos
		if($referen!='P'){
			$mSQL  = "SELECT codbanc, numero, monto FROM bmov WHERE transac=${dbtransac}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= '<br><table style="'.$estilo.'" border=\'1\'>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Movimiento en Caja o Banco</td></tr>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Bco.</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['codbanc'].'</td>';
					$salida .= '<td>'.$row['numero']. '</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table>';
			}

			//Revisa las devoluciones
			$ttitu='';
			if($orgtipo == 'F' || $orgtipo == 'T'){
				$ttitu='Devoluciones';
				$mSQL  = "SELECT id, numero, fecha, totalg, totals FROM sfac WHERE factura=${dbnumero} AND tipo_doc='D'";
			}else{
				$ttitu='Factura';
				$dbfactura = $this->db->escape($factura);
				$mSQL  = "SELECT id, numero, fecha, totalg, reparto, totals FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'";
			}
			$devsalida = '';
			$reltotals = 0;
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$devsalida = '<br><table style="'.$estilo.'" border=\'1\' title=\'<#httitle#>\'>';
				$devsalida .= '<tr bgcolor=\'<#htcolor#>\'><td colspan=\'3\'>'.$ttitu.'</td></tr>';
				$devsalida .= '<tr bgcolor=\'#E7E3E7\'><td>N&uacute;mero</td><td align=\'center\'>Fecha</td><td align=\'center\'>Monto</td></tr>';
				foreach ($query->result_array() as $row){
					$reltotals += $row['totals'];
					$devsalida .= '<tr>';
					$devsalida .= '<td><b style="cursor: pointer;" onclick="devitload('.$row['id'].')">'.$row['numero'].'</b></td>';
					$devsalida .= '<td style="text-align:center">'.dbdate_to_human($row['fecha']).'</td>';
					$devsalida .= '<td align=\'right\'>'.nformat($row['totalg']).'</td>';
					$devsalida .= '</tr>';
					if($orgtipo=='D'){
						$reparto = $row['reparto'];
					}
				}
				$devsalida .= '</table>';
				if($totals-$reltotals == 0){
					$devsalida = str_replace('<#htcolor#>','#FFCC33',$devsalida);
					$devsalida = str_replace('<#httitle#>','Total',$devsalida);
				}else{
					$devsalida = str_replace('<#htcolor#>','#E7E3E7',$devsalida);
					$devsalida = str_replace('<#httitle#>','Parcial',$devsalida);
				}
				$salida .= $devsalida;
			}

			//Revisa las notas de debito
			if(!empty($maestra)){
				$dbmaestra = $this->db->escape($maestra);
				if($orgtipo == 'F' || $orgtipo == 'T'){
					$mSQL  = "SELECT id,numero, fecha, totalg, nfiscal FROM otin WHERE afecta=${dbmaestra}";
				}else{
					$dbfactura = $this->db->escape($factura);
					$mSQL  = "SELECT id,numero, fecha, totalg, nfiscal FROM otin WHERE transac=${dbtransac} AND cod_cli=${dbcliente} AND afecta=${dbfactura}";
				}
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					$salida .= '<br><table style="'.$estilo.'" border=\'1\'>';
					$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Notas de d&eacute;bito</td></tr>';
					$salida .= '<tr bgcolor=\'#e7e3e7\'><td>N&uacute;mero</td><td align=\'center\'>Fecha</td><td align=\'center\'>Monto</td></tr>';
					foreach ($query->result_array() as $row){
						$ndnfiscal= trim($row['nfiscal']);
						if(empty($ndnfiscal)){
							$oclick = " ondblclick='printotin(".$row['id'].")'";
							$color  = '5A5AA1';
						}else{
							$oclick = '';
							$color  = '000000';
						}
						$salida .= '<tr>';
						$salida .= '<td><b style="cursor: pointer;color:#'.$color.'" '.$oclick.' title="Doble click para imprimir documento">'.$row['numero'].'</b></td>';
						$salida .= '<td style="text-align:center">'.dbdate_to_human($row['fecha']).'</td>';
						$salida .= '<td align=\'right\'>'.nformat($row['totalg']).'</td>';
						$salida .= '</tr>';
					}
					$salida .= '</table>';
				}

				// Revisa los despachos
				$dbmaestra = $this->db->escape($maestra);
				$mSQL      = "SELECT numero, fecha, peso FROM snot WHERE factura=${dbmaestra}";
				$query     = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					$salida .= '<br><table style="'.$estilo.'" border=\'1\'>';
					$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Despachos realizados</td></tr>';
					$salida .= '<tr bgcolor=\'#e7e3e7\'><td>N&uacute;mero</td><td align=\'center\'>Fecha</td><td align=\'center\'>Peso</td></tr>';
					foreach($query->result_array() as $row){
						$salida .= '<tr>';
						$salida .= '<td>'.$row['numero'].'</td>';
						$salida .= '<td style="text-align:center">'.dbdate_to_human($row['fecha']).'</td>';
						$salida .= '<td align=\'right\'>'.nformat($row['peso']).'</td>';
						$salida .= '</tr>';
					}
					$salida .= '</table>';
				}
			}
			$dborgtipo = $this->db->escape($orgtipo);
			//Revisa las retenciones
			$mSQL="
			SELECT 'IVA' AS tipo, a.fecha, a.reiva AS monto, b.nrocomp
				FROM itrivc AS a
				JOIN rivc AS b ON a.idrivc=b.id
			WHERE b.anulado='N' AND a.tipo_doc=${dborgtipo} AND a.numero=${dbnumero}
			UNION ALL
			SELECT 'ISLR' AS tipo, a.fecha, a.monto, b.id AS nrocomp
				FROM itretc AS a
				JOIN retc AS b ON a.idretc=b.id
			WHERE b.anulado='N' AND a.tipo_doc=${dborgtipo} AND a.numero=${dbnumero}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= '<br><table style="'.$estilo.'" border="1">';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Retenciones aplicadas</td></tr>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td align=\'center\'>Tipo</td><td align=\'center\'>Fecha</td><td align=\'center\'>Monto</td></tr>';
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td title="'.$row['nrocomp'].'">'.$row['tipo'].'</td>';
					$salida .= '<td style="text-align:center">'.dbdate_to_human($row['fecha']).'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table>';
			}

			// Revisa los repartos
			if(!empty($reparto)){
				$rrow = $this->datasis->damerow("SELECT b.nombre,b.telefono,a.tipo  FROM reparto AS a JOIN chofer AS b ON a.chofer=b.codigo WHERE a.id=${reparto}");
				if(!empty($rrow)){
					if(empty($rrow['telefono'])){
						$telf='';
					}else{
						$telf=' Telef: '.$rrow['telefono'];
					}
					$salida .= '<p style=\'text-align:center\'>Reparto: <b>'.$rrow['tipo'].' '.str_pad($reparto,8,'0',0).'</b> Chofer: <b>'.$rrow['nombre'].'</b>'.$telf.'</p>';
				}
			}
		}

		$row=$this->datasis->damerow("SELECT SUM(tipo_doc IN ('F','T')) AS fac,SUM(tipo_doc='D') AS dev,SUM(tipo_doc='X') AS anu FROM sfac WHERE fecha=${dbfecha} AND MID(numero,1,1)<>'_'");
		if(!empty($row)){
			$salida .= "<p style='text-align:left;'>Resumen del d&iacute;a ".dbdate_to_human($fecha).": Facturas <b>$row[fac]</b>, Devoluciones <b>$row[dev]</b>, Anuladas <b>$row[anu]</b></p>";
			if (!empty($bono)) $salida .=  "<p style='font-size:14pt;'>Bono asignado: <b>$bono</b></p>";
		}
		if($spre) $salida .= "<p style='text-align:center; background: #FFFF00;'>Presupuesto ".$spre."</p>";

		if($orgtipo!='D' && $referen!='P'){
			$row=$this->datasis->damerow("SELECT a.id, a.numero, a.fecha FROM pfac AS a WHERE a.factura=${dbmaestra}");
			if(!empty($row)){
				$salida .= "<p style='text-align:center;'>Pedido <b>$row[numero]</b> ".dbdate_to_human($row['fecha'])."</p>";
			}
		}

		//Revisa las notas de debito
		if(!empty($maestra)){
			$dbmaestra = $this->db->escape($maestra);
			$localiza  = '0';
			$mSQL      = 'SELECT * FROM snte WHERE factura='.$dbmaestra;
			$query     = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= '<br><table style="'.$estilo.'" border="1">';
				$salida .= '<tr bgcolor=\'#e7e0e7\'><td colspan=\'3\'>Notas de entrega/consumo</td></tr>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td>N&uacute;mero</td><td align=\'center\'>Fecha</td><td align=\'center\'>Monto</td></tr>';
				foreach ($query->result_array() as $row){
					$oclick   = " ondblclick='snteshw(".$row['id'].")'";
					$localiza = $row['localiza']; 
					$color    = '5A5AA1';
					$salida  .= '<tr>';
					$salida  .= '<td><b style="cursor: pointer;color:#'.$color.'" '.$oclick.' title="Doble click para ver nota">'.$row['numero'].'</b></td>';
					$salida  .= '<td style="text-align:center">'.dbdate_to_human($row['fecha']).'</td>';
					$salida  .= '<td align=\'right\'>'.nformat($row['gtotal']).'</td>';
					$salida  .= '</tr>';
				}
				if ($localiza>0)
					$salida .= '<tr bgcolor="#D7C3C7"><td colspan="4" align="center">Localizador: <a href="#" onclick="impriedo(\''.$localiza.'\')">'.$localiza.'</a></td></tr>';
					
				$salida .= '</table>';
			}
		}

		echo $salida;
	}

	//******************************************************************
	// Crea mov en cxc si no esta
	function creacxc( $transac, $numero, $tipo_doc, $pivaret=0, $abonos='0' ){
		$dbtransac = $this->db->escape($transac);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbnumero  = $this->db->escape($numero);
		
		$mSQL="
		INSERT IGNORE INTO smov (cod_cli,numero,nombre,dire1,dire2,tipo_doc,fecha, monto,impuesto,
			abonos,vence,tipo_ref,num_ref,usuario,estampa,hora,transac,observa1,montasa,monredu,
			monadic,tasa,reducida,sobretasa,exento,vendedor,reduiva,rebamonto,reteiva)
		SELECT
			a.cod_cli,a.numero,b.nombre,
			b.dire11 AS dire1,
			b.dire12 AS dire2,
			IF(a.tipo_doc='D','NC','FC') AS tipo_doc,
			a.fecha,
			a.totalg AS monto,
			a.iva AS impuesto,
			${abonos} AS abonos,
			a.vence,
			IF(a.tipo_doc='D','DV','FC') AS tipo_ref,
			a.numero AS num_ref,
			a.usuario,
			a.estampa,
			a.hora,
			a.transac,
			'' AS observa1,
			a.montasa ,a.monredu ,a.monadic ,a.tasa ,a.reducida ,
			a.sobretasa, a.exento,a.vd,
			a.reduiva,a.rebamonto, ROUND(a.iva*${pivaret}/100,2) AS reteiva
		FROM sfac AS a
		JOIN scli AS b ON a.cod_cli=b.cliente
		WHERE a.transac=${dbtransac} AND a.numero=${dbnumero} AND a.tipo_doc=${dbtipo_doc}";
		$this->db->query($mSQL);
		return $this->db->insert_id();
	}

	//******************************************************************
	//
	function sclibu(){
		$numero   = $this->uri->segment(4);
		$dbnumero = $this->db->escape($numero);
		$id = $this->datasis->dameval("SELECT b.id FROM sfac a JOIN scli b ON a.cod_cli=b.cliente WHERE numero=${dbnumero}");
		redirect('ventas/scli/dataedit/show/'.$id);
	}

	//******************************************************************
	// Recalcula factura en funcion de los items
	function recalcula($numero,$tipo='F'){
		$mSQL = "
			SELECT 
				sum(tota) totals, 
				round(sum(tota*(100+iva)/100),2) 
				totalg, round(sum(tota*(100+iva)/100),2) - sum(tota) impuesto, 
				sum(tota*(iva=0)) exento
			FROM sitems 
			WHERE numa='${numero}'
		";
		// Falta hacerlo por tipo de IVA
		$montos = $this->datasis->damereg($mSQL);
		if (!empty($montos)){
			$montasa = $montos['totals']-$montos['exento'];
			$mSQL = "
			UPDATE sfac SET
				iva     = ".$montos['impuesto'].", 
				totals  = ".$montos['totals'].", 
				totalg  = ".$montos['totalg'].", 
				exento  = ".$montos['exento'].", 
				tasa    = ".$montos['impuesto'].", 
				montasa = ".$montasa." 
			WHERE tipo_doc='${tipo}' AND numero='${numero}' ";
			$this->db->query($mSQL);
			// Arregla smov
			if( $tipo == 'D') $tipo = 'N';
			$mSQL = "UPDATE smov SET 
				monto    = ".$montos['totalg'].", 
				impuesto = ".$montos['impuesto'].", 
				tasa     = ".$montos['impuesto'].",
				exento   = ".$montos['exento'].",  
				montasa  = ".$montasa." 
			WHERE tipo_doc='${tipo}C' AND numero='${numero}'";
			$this->db->query($mSQL);
			
		}
		return $montos;
	}
	
	//******************************************************************
	//
	function meteguia(){
		$guia = $this->input->post('guia');
		$id   = $this->input->post('id');
		$usuario = $this->db->escape($this->session->userdata('usuario'));

		$dbguia = $this->db->escape($guia);
		$dbid   = $this->db->escape($id);

		$this->db->query("UPDATE sfac SET guia=${dbguia} WHERE id=${dbid}");

		$mSQL = '
		INSERT INTO sfacguia (numero, tipo_doc, guia, usuario) 
		SELECT numero, tipo_doc, '.$dbguia.' guia, '.$usuario.' usuario FROM sfac WHERE id='.$dbid;
		$this->db->query($mSQL);
		
		echo 'Guia guardada';
	}

	//******************************************************************
	// Renumera los numeros fiscales
	function numfiscal(){
		$tipo    = $this->input->post('tipo');
		$nfiscal = $this->input->post('nfiscal');
		$hasta   = $this->input->post('hasta');
		$desde   = $this->input->post('desde');

		if ($desde > $hasta){
			echo 'Numero de documento final menor al inicial '.$hasta;
			return;
		}

		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$mSQL    = '
				SELECT id, numero, tipo_doc 
				FROM sfac 
				WHERE tipo_doc= "'.$tipo. '" AND 
					  numero >= "'.$desde.'" AND 
					  numero <= "'.$hasta.'" 
				ORDER BY numero';
		$query   = $this->db->query($mSQL);
		$i = 0;
		foreach ($query->result() as $row){
			$mSQL = 'UPDATE sfac SET nfiscal="'.$nfiscal.'" WHERE id='.$row->id;
			$this->db->query($mSQL);
			$nfiscal = $this->datasis->siguiente($nfiscal);
			$i++;
		}
		echo 'Secuencia generada '.$i.' '.$nfiscal;
	}


	//******************************************************************
	// Forma de facturacion
	//
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');

		if(isset($this->_creanfac) && $this->_creanfac){
			//Para hacer el corte por maxlin en las facturas pendientes
			$this->rapyd->uri->un_set('update');
			$this->rapyd->uri->set('insert');
		}

		$manual = $this->uri->segment(4);
		if($manual <> 'S') $manual = 'N';

		$do = new DataObject('sfac');
		$do->rel_one_to_many('sitems', 'sitems', array('id'=>'id_sfac'));
		$do->rel_one_to_many('sfpa',   'sfpa'  , array('numero','transac'));
		$do->pointer('scli' ,'scli.cliente=sfac.cod_cli','scli.tipo AS sclitipo, scli.tiva AS sclitiva','left');
		$do->rel_pointer('sitems','sinv','sitems.codigoa=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo,sinv.modides AS sinvmodides,sinv.clave AS sinvclave, sinv.maxven AS sinvmaxven, sinv.minven AS sinvminven');

		$edit = new DataDetails('', $do);
		$edit->on_save_redirect=false;
		$edit->cid='df1';

		$edit->set_rel_title('sitems','Producto <#o#>');
		$edit->set_rel_title('sfpa'  ,'Forma de pago <#o#>');

		$edit->pre_process( 'insert', '_pre_insert' );
		$edit->pre_process( 'update', '_pre_update' );
		$edit->pre_process( 'delete', '_pre_delete' );
		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');

		$edit->sclitipo = new hiddenField('', 'sclitipo');
		$edit->sclitipo->db_name     = 'sclitipo';
		$edit->sclitipo->pointer     = true;
		$edit->sclitipo->insertValue = 1;

		$edit->sclitiva = new hiddenField('', 'sclitiva');
		$edit->sclitiva->db_name     = 'sclitiva';
		$edit->sclitiva->pointer     = true;

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->rule = 'required|chfecha';
		$edit->fecha->calendar = false;
		$edit->fecha->size = 12;
		if($manual <> 'S'){
			$edit->fecha->insertValue = date('Y-m-d');
			$edit->fecha->readonly    = true;
		}else{
			$edit->fecha->onchange='chfechamanual();';
		}

		$edit->tipo_doc = new  inputField('Documento', 'tipo_doc');
		$edit->tipo_doc->insertValue = 'F';
		$edit->tipo_doc->type='inputhidden';

		$edit->manual = new hiddenField('Manual', 'manual');
		$edit->manual->insertValue = $manual;

		$edit->vd = new  dropdownField ('Vendedor', 'vd');
		$edit->vd->option('', 'Selecciones un vendedor');
		$edit->vd->options('SELECT TRIM(vendedor) AS vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo<>\'I\' ORDER BY vendedor');
		$edit->vd->style='width:150px;font-size:0.9em';
		$edit->vd->insertValue=trim($this->secu->getvendedor());
		$edit->vd->rule='required';

		$alma = $this->secu->getalmacen();
		if(empty($alma)){
			$edit->almacen= new dropdownField ('Almac&eacute;n', 'almacen');
			$edit->almacen->options('SELECT ubica,ubides FROM caub WHERE gasto="N" AND invfis="N" AND tipo<>"N" ORDER BY ubides');
			$edit->almacen->style='width:200px;font-size:0.9em';
			$alma = $this->datasis->traevalor('ALMACEN','Almacen por defecto','SFAC');
			$edit->almacen->insertValue=$alma;
		}else{
			$edit->almacen= new inputField ('Almac&eacute;n', 'almacen');
			$edit->almacen->readonly  = true;
			$edit->almacen->size      = 8;
			$edit->almacen->insertValue=$alma;
		}
		$edit->almacen->rule='required|existecaub';

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->nromanual = new inputField('# Manual', 'nromanual');
		$edit->nromanual->size = 10;
		$edit->nromanual->when=array('show');

		$edit->factura = new inputField('Factura', 'factura');
		$edit->factura->size = 12;
		$edit->factura->rule='condi_required|callback_chfactura';

		$edit->spre = new inputField('Presupuesto', 'spre');
		$edit->spre->size = 12;

		$edit->pfac = new inputField('Pedido', 'pfac');
		$edit->pfac->size = 12;

		$edit->encom = new inputField('Encomiendas', 'encom');
		$edit->encom->size = 12;

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->insertValue= '0';
		$edit->peso->showformat= 'decimal';
		$edit->peso->type      = 'inputhidden';
		$edit->peso->css_class = 'inputnum';
		$edit->peso->readonly  = true;
		$edit->peso->size      = 10;

		$edit->cliente = new inputField('Cliente','cod_cli');
		$edit->cliente->size = 8;
		$edit->cliente->autocomplete=false;
		$edit->cliente->rule='required|trim|existescli';

		$edit->sclisucu = new dropdownField ('Sucursal', 'sclisucu');
		$edit->sclisucu->rule  = 'condi_required|callback_chsclisucu';
		$edit->sclisucu->style = 'width:150px';
		$cod_cli=$edit->getval('cliente');
		if($cod_cli!==false){
			$dbcod_cli=$this->db->escape($cod_cli);
			$c = $this->datasis->dameval("SELECT COUNT(*) AS v FROM sclisucu WHERE cliente=${dbcod_cli} ORDER BY nombre");
			$c = intval($c);
			if($c>0){
				$edit->sclisucu->option('','Seleccionar');
			}
			$edit->sclisucu->options("SELECT id, nombre AS v FROM sclisucu WHERE cliente=${dbcod_cli} ORDER BY nombre");
		} else {
			$edit->sclisucu->insertValue = '0';
		}

		$edit->bultos = new hiddenField('Bultos', 'bultos');
		$edit->bultos->css_class = 'inputnum';
		$edit->bultos->size = 10;

		$edit->nombre = new hiddenField('Nombre', 'nombre');
		$edit->nombre->size      = 25;
		$edit->nombre->maxlength = 40;
		$edit->nombre->readonly  = true;
		$edit->nombre->autocomplete=false;
		$edit->nombre->rule= 'required';

		$edit->upago = new hiddenField('Ultimo pago de servicio', 'upago');
		$edit->upago->readonly    = true;
		$edit->upago->autocomplete= false;

		$edit->rifci   = new hiddenField('RIF/CI','rifci');
		$edit->rifci->autocomplete = false;
		$edit->rifci->readonly     = true;
		$edit->rifci->size         = 15;

		$edit->direc = new hiddenField('Direcci&oacute;n','direc');
		$edit->direc->readonly =true;
		$edit->direc->size = 40;

		$edit->codmone = new hiddenField('Moneda', 'codmone');
		$edit->codmone->insertValue = 'VES';
		$edit->codmone->readonly =true;
		$edit->codmone->autocomplete=false;

		$edit->cajero = new autoUpdateField('cajero' ,$this->secu->getcajero(), $this->secu->getcajero());

		$edit->descuento = new hiddenField('Desc.','descuento');
		$edit->descuento->insertValue = '0';

		$edit->descu1 = new inputField('Descuento 1', 'descu1');
		$edit->descu1->css_class   = 'inputnum';
		$edit->descu1->size        = 5;
		$edit->descu1->insertValue = '0';
		$edit->descu1->onkeyup     ='totalizar()';

		$edit->descu2 = new inputField('Descuento 2', 'descu2');
		$edit->descu2->css_class   = 'inputnum';
		$edit->descu2->size        = 5;
		$edit->descu2->insertValue = '0';
		$edit->descu2->onkeyup     ='totalizar()';

		$edit->descu3 = new inputField('Descuento 3', 'descu3');
		$edit->descu3->css_class   = 'inputnum';
		$edit->descu3->size        = 5;
		$edit->descu3->insertValue = '0';
		$edit->descu3->onkeyup     ='totalizar()';

		$edit->orden = new inputField ('Orden', 'orden');
		$edit->orden->size = 12;

		$vreduiva = $this->datasis->traevalor('REDUIVA','Aplica reduccion del iva','SFAC');
		//$vreduiva = 'N';
		if($vreduiva=='S'){
			$edit->reduiva = new inputField('','reduiva');
			$edit->reduiva->type='inputhidden';
			$edit->reduiva->insertValue = '0';
			$edit->reduiva->showformat = 'integer';

			$edit->rebamonto = new inputField('','rebamonto');
			$edit->rebamonto->type='inputhidden';
			$edit->rebamonto->insertValue = '0';
			$edit->rebamonto->showformat = 'decimal';

			$edit->pelectro = new checkboxField('Pago electr&oacute;nico', 'pelectro', 'S','N');
			$edit->pelectro->insertValue='N';
			$edit->pelectro->rule='enum[S,N]';
			$edit->pelectro->onchange='aplivatar(true);';
		}

		//**************************************************************
		// Campos para el detalle 1 sitems
		// todo campo que se agrege aqui debe
		// tomarse en cuenta en el post_process

		$edit->codigoa = new inputField('C&oacute;digo <#o#>', 'codigoa_<#i#>');
		$edit->codigoa->size     = 12;
		$edit->codigoa->db_name  = 'codigoa';
		$edit->codigoa->rel_id   = 'sitems';
		$edit->codigoa->rule     = 'required';

		$edit->lote = new inputField('Lote <#o#>', 'lote_<#i#>');
		$edit->lote->db_name  = 'lote';
		$edit->lote->rel_id   = 'sitems';
		$edit->lote->maxlength= 7;
		$edit->lote->size     = 4;
		$edit->lote->autocomplete=false;
		$edit->lote->disable_paste=true;

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		//$edit->desca->size=40;
		$edit->desca->db_name='desca';
		$edit->desca->maxlength=50;
		$edit->desca->readonly  = true;
		$edit->desca->rel_id='sitems';
		$edit->desca->style='width:100%;';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name  = 'cana';
		$edit->cana->css_class= 'inputnum';
		$edit->cana->rel_id   = 'sitems';
		$edit->cana->maxlength= 10;
		$edit->cana->size     = 6;

		if($this->datasis->traevalor('SFACCANANEG','Permitir cantidades negativas en facturas','SFAC') != 'S')
			$edit->cana->rule     = 'required|mayorcero|callback_chcanadev[<#i#>]|callback_chcananeg[<#i#>]';
		else
			$edit->cana->rule     = 'required|callback_chcanadev[<#i#>]|callback_chcananeg[<#i#>]';

		$edit->cana->autocomplete=false;
		$edit->cana->onkeyup  ='canachan(<#i#>)';
		$edit->cana->showformat ='decimal';
		$edit->cana->disable_paste=true;

		$edit->preca = new inputField('Precio <#o#>', 'preca_<#i#>');
		$edit->preca->db_name   = 'preca';
		$edit->preca->css_class = 'inputnum';
		$edit->preca->rel_id    = 'sitems';
		$edit->preca->size      = 9;
		$edit->preca->rule      = 'required|callback_chpreca[<#i#>]';
		//$edit->preca->rule      = 'required|positive|callback_chpreca[<#i#>]';
		$edit->preca->onkeyup   = 'post_precioselec(<#i#>,this);';
		$edit->preca->showformat ='decimal';

		$pidescu = $this->datasis->traevalor('SFACDESCU','ApLica Descuentos en facturacio','SFAC');

		if($pidescu == 'S'){
			$edit->descu = new inputField('Descuento <#o#>', 'descu_<#i#>');
			$edit->descu->db_name  = 'descu';
			$edit->descu->css_class= 'inputnum';
			$edit->descu->rel_id   = 'sitems';
			$edit->descu->maxlength= 6;
			$edit->descu->size     = 4;
			$edit->descu->autocomplete=false;
			$edit->descu->onkeyup  ='importe(<#i#>)';
			$edit->descu->showformat ='decimal';
			$edit->descu->disable_paste=true;
			$edit->descu->insertValue = 0;
		}else{
			$edit->descu = new hiddenField('Descuento <#o#>', 'descu_<#i#>');
			$edit->descu->db_name  = 'descu';
			$edit->descu->rel_id   = 'sitems';
		}

		$edit->detalle = new hiddenField('', 'detalle_<#i#>');
		$edit->detalle->db_name  = 'detalle';
		$edit->detalle->rel_id   = 'sitems';

		$edit->tota = new inputField('Importe <#o#>', 'tota_<#i#>');
		$edit->tota->db_name='tota';
		$edit->tota->type      ='inputhidden';
		$edit->tota->size=10;
		$edit->tota->css_class='inputnum';
		$edit->tota->rel_id   ='sitems';
		$edit->tota->showformat ='decimal';

		//Importe en dolares
		$sfacdolar='S'; //$this->datasis->traevalor('SFACDOLARIZADA','(S/N)Muestra modulo de facturacion con campos dolarizados');

		$edit->imported = new inputField('Importe <#o#>', 'imported_<#i#>');
		$edit->imported->db_name='totad';
		$edit->imported->type      ='inputhidden';
		$edit->imported->size=10;
		$edit->imported->css_class='inputnum';
		$edit->imported->rel_id   ='sitems';
		$edit->imported->showformat ='decimal';

		for($i=1;$i<4;$i++){
			$obj='precio'.$i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
			$edit->$obj->db_name   = 'sinv'.$obj;
			$edit->$obj->rel_id    = 'sitems';
			$edit->$obj->pointer   = true;
		}

		$edit->precio4 = new hiddenField('', 'precio4_<#i#>');
		$edit->precio4->db_name   = 'precio4';
		$edit->precio4->rel_id    = 'sitems';

		$edit->despacha = new hiddenField('', 'despacha_<#i#>');
		$edit->despacha->db_name    = 'despacha';
		$edit->despacha->rel_id     = 'sitems';
		$edit->despacha->insertValue= 'N';

		$edit->combo = new hiddenField('', 'combo_<#i#>');
		$edit->combo->db_name   = 'combo';
		$edit->combo->rel_id    = 'sitems';

		$edit->recurso = new hiddenField('', 'recurso_<#i#>');
		$edit->recurso->db_name   = 'recurso';
		$edit->recurso->rel_id    = 'sitems';

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name  = 'iva';
		$edit->itiva->rel_id   = 'sitems';

		$edit->itbarra = new hiddenField('', 'itbarra_<#i#>');
		$edit->itbarra->db_name  = 'barra';
		$edit->itbarra->rel_id   = 'sitems';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name   = 'sinvpeso';
		$edit->sinvpeso->rel_id    = 'sitems';
		$edit->sinvpeso->pointer   = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name   = 'sinvtipo';
		$edit->sinvtipo->rel_id    = 'sitems';
		$edit->sinvtipo->pointer   = true;

		$edit->sinvmodides = new hiddenField('', 'sinvmodides_<#i#>');
		$edit->sinvmodides->db_name   = 'sinvmodides';
		$edit->sinvmodides->rel_id    = 'sitems';
		$edit->sinvmodides->pointer   = true;

		$edit->sinvclave = new hiddenField('', 'sinvclave_<#i#>');
		$edit->sinvclave->db_name   = 'sinvclave';
		$edit->sinvclave->rel_id    = 'sitems';
		$edit->sinvclave->pointer   = true;

		$edit->sinvmaxven = new hiddenField('', 'sinvmaxven_<#i#>');
		$edit->sinvmaxven->db_name   = 'sinvmaxven';
		$edit->sinvmaxven->rel_id    = 'sitems';
		$edit->sinvmaxven->pointer   = true;

		$edit->sinvminven = new hiddenField('', 'sinvminven_<#i#>');
		$edit->sinvminven->db_name   = 'sinvminven';
		$edit->sinvminven->rel_id    = 'sitems';
		$edit->sinvminven->pointer   = true;
		//fin de campos para sitems

		//**************************************
		//Inicio detalle2 sfpa
		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo="S" AND mostrar="S" ORDER BY nombre');
		$edit->tipo->option('DF','DIFERENCIA');
		$edit->tipo->db_name     = 'tipo';
		$edit->tipo->rel_id      = 'sfpa';
		$edit->tipo->insertValue = 'EF';
		$edit->tipo->style       = 'width:100px;';
		$edit->tipo->onchange    = 'sfpatipo(<#i#>)';

		$edit->moneda = new inputField('Moneda <#o#>', 'moneda_<#i#>');
		$edit->moneda->db_name   = 'moneda';
		$edit->moneda->rel_id    = 'sfpa';
		$edit->moneda->size      = 4;
		$edit->moneda->rule      = '';
		$edit->moneda->status    = 'modify';
		$edit->moneda->insertValue = 'VES';

		$edit->montod = new inputField('Divisa <#o#>', 'montod_<#i#>');
		$edit->montod->db_name   = 'montod';
		$edit->montod->css_class = 'inputnum';
		$edit->montod->rel_id    = 'sfpa';
		$edit->montod->size      = 10;
		$edit->montod->showformat= 'decimal';
		$edit->montod->status    = 'modify';
		$edit->montod->onkeyup   = 'sfpabolivar(<#i#>)';

		$edit->monto = new inputField('Monto <#o#>', 'monto_<#i#>');
		$edit->monto->db_name   = 'monto';
		$edit->monto->css_class = 'inputnum';
		$edit->monto->rel_id    = 'sfpa';
		$edit->monto->size      = 15;
		$edit->monto->onkeyup   = 'montochan(<#i#>);';
		$edit->monto->rule      = 'callback_chreqmon';
		$edit->monto->showformat ='decimal';
		$edit->monto->onkeyup   = 'sfpadolar(<#i#>)';

		$edit->numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$edit->numref->size     = 15;
		$edit->numref->db_name  = 'num_ref';
		$edit->numref->rel_id   = 'sfpa';
		$edit->numref->rule     = 'condi_required|callback_chtipo[<#i#>]';

		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT cod_banc,nomb_banc
		FROM tban WHERE cod_banc<>"CAJ" AND activo="S"
		UNION ALL
		SELECT a.codbanc,CONCAT_WS(" ",TRIM(a.banco),a.numcuent)
		FROM banc  AS a
		JOIN tban  AS b ON a.tbanco=b.cod_banc
		WHERE a.tbanco <> "CAJ" AND  b.activo="S"
		ORDER BY nomb_banc');

		$edit->banco->db_name='banco';
		$edit->banco->rel_id ='sfpa';
		$edit->banco->style  ='width:180px;';
		$edit->banco->rule   ='condi_required|callback_chtipo[<#i#>]';

		$edit->requerido = new inputField('Requerido <#o#>', 'requerido_<#i#>');
		$edit->requerido->db_name    = 'montod';
		$edit->requerido->rel_id     = 'sfpa';
		$edit->requerido->size       = 15;
		$edit->requerido->readonly   = true;
		$edit->requerido->type       = 'inputhidden';
		$edit->requerido->showformat = 'decimal';
		$edit->requerido->status     = 'modify';
		$edit->requerido->rule       ='callback_chnetipo[<#i#>]';

		$edit->percep = new hiddenField('Percepcion <#o#>', 'percep_<#i#>');
		$edit->percep->size     = 8;
	    $edit->percep->db_name  = 'percepcion';
		$edit->percep->rel_id   = 'sfpa';
		$edit->percep->rule     = '';
		$edit->percep->css_class = 'inputnum';
		$edit->percep->status = 'modify';
		
		$edit->igtf = new inputField('IGTF <#o#>', 'igtf_<#i#>');
		$edit->igtf->size      = 8;
		$edit->igtf->db_name   = 'igtf';
		$edit->igtf->rel_id    = 'sfpa';
		$edit->igtf->css_class = 'inputnum';
		$edit->igtf->rule      = '';
		$edit->igtf->status    = 'modify';
		$edit->igtf->readonly  = true;
		$edit->igtf->type      = 'inputhidden';

		// Fin detalle 2 (sfpa)
		//**************************************************************

		$edit->ivat = new hiddenField('I.V.A', 'iva');
		$edit->ivat->css_class ='inputnum';
		$edit->ivat->readonly  =true;
		$edit->ivat->size      = 10;

		$edit->totals = new hiddenField('Sub-Total', 'totals');
		$edit->totals->css_class ='inputnum';
		$edit->totals->readonly  =true;
		$edit->totals->size      = 10;

		$edit->totalg = new hiddenField('Total', 'totalg');
		$edit->totalg->css_class ='inputnum';
		$edit->totalg->readonly  =true;
		$edit->totalg->size      = 10;

		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 80;
		$edit->observa->rows = 2;
		$edit->observa->rule = 'condi_required|trim|callback_chobserva';

		$edit->pagacon = new inputField('Paga con', 'pagacon');
		$edit->pagacon->css_class   = 'inputnum';
		$edit->pagacon->size        = 15;
		$edit->pagacon->insertValue = '0.00';
		$edit->pagacon->style       = 'font-size:1.3em;';
		$edit->pagacon->onkeyup     = 'fvuelto(\'B\')';

		$edit->pagacond = new inputField('Paga con $', 'pagacond');
		$edit->pagacond->css_class   = 'inputnum';
		$edit->pagacond->size        = 10;
		$edit->pagacond->insertValue = '0.00';
		$edit->pagacond->onkeyup     = 'fvuelto(\'D\')';

		$edit->nfiscal   = new inputField('No.Fiscal', 'nfiscal');
		$edit->observ1   = new inputField('Observaci&oacute;n', 'observ1');
		$edit->zona      = new inputField('Zona', 'zona');
		$edit->ciudad    = new inputField('Ciudad', 'ciudad');
		$edit->exento    = new inputField('Exento', 'exento');
		$edit->maqfiscal = new inputField('Mq.Fiscal', 'maqfiscal');
		$edit->snte      = new hiddenField('Nota de entrega', 'snte');
		$edit->snteu     = new hiddenField('NE parcial o unica', 'snteu');
		$edit->corte     = new hiddenField('Corte de consignacion', 'corte');

		$tipo_doc = $edit->getval('tipo_doc');
		if($tipo_doc=='F'){
			$numero   = $edit->getval('numero');
			if(strlen(trim($numero))){
				$dbnumero = $this->db->escape($numero);
				$snte     = $this->datasis->dameval("SELECT numero v FROM snte WHERE factura=${dbnumero} LIMIT 1");
				if(strlen($snte)>0){
					$edit->snte->updateValue = $snte;
				}
			}
		}

		$edit->reiva     = new inputField('Retencion de IVA', 'reiva');
		$edit->creiva    = new inputField('Comprobante', 'creiva');
		$edit->freiva    = new inputField('Fecha', 'freiva');
		$edit->ereiva    = new inputField('Emision', 'ereiva');

		$edit->usuario   = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa   = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora      = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$sfacreferen   = trim($this->datasis->traevalor('SFACREFEREN','Forma de pago predeterminada en facturacion Ej. E, C o P','SFAC'));
		$edit->referen = new radiogroupField('', 'referen', array('P'=>'Dejar Pendiente','E'=>'Efectivo','C'=>'Credito','M'=>'Multiple/Otros'));
		$edit->referen->insertValue = empty($sfacreferen)? 'P': $sfacreferen;
		$edit->referen->onchange    = 'chreferen()';

		$edit->auser = new inputField('Autoriza', 'auser');
		$edit->auser->size = 10;

		$edit->clave = new passwordField('Clave', 'clave');
		$edit->clave->size = 10;
		$edit->origen      = new hiddenField('Origen', 'origen');
		$edit->origen->insertValue = '';

		// Modificar los dias de credito
		$edit->dias = new inputField('D&iacute;as de Cr&eacute;dito', 'dias');
		$edit->dias->css_class   = 'inputnum';
		$edit->dias->size        = 6;

		if($manual=='S'){
			$edit->referen->when=array('');
		}else{
			$edit->referen->when=array('create','modify');
		}
		//Fin de los campos comodines

		// Si permite modificar
		if(!$this->_modifica){

			$edit->vd = new  inputField ('Vendedor', 'vd');
			$edit->vd->size        = 10;
			$edit->vd->readonly    = true;

			$edit->numero->readonly   = true;
			$edit->peso->readonly     = true;
			$edit->cliente->readonly  = true;
			$edit->nombre->readonly   = true;
			$edit->descu1->readonly   = true;
			$edit->descu2->readonly   = true;
			$edit->descu3->readonly   = true;
			$edit->orden->readonly    = true;

			// SITEMS
			$edit->codigoa->readonly = true;
			$edit->lote->readonly    = true;
			$edit->desca->readonly   = true;
			$edit->cana->readonly    = true;
			$edit->preca->readonly   = true;
			$edit->descu->readonly   = true;
			$edit->tota->readonly    = true;
			for($i=1;$i<4;$i++){
				$obj='precio'.$i;
				$edit->$obj->readonly    = true;
			}
		}

		$edit->buttons('add_rel');
		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde presupuesto o pedido

		$edit->build();

		if($edit->on_success()){
			$numero = $edit->_dataobject->get('numero');
			if(isset($this->_sfacmaestra)){
				if($numero==$this->_sfacmaestra){
					$rt=array(
						'status' =>'A',
						'mensaje'=>'Registro guardado',
						'pk'     =>$edit->_dataobject->pk,
						'manual' =>$manual,
						'numero' =>$numero,
						'vuelto' =>$edit->pagacon->newValue - $edit->totalg->newValue
					);
					if($rt['vuelto']<0) $rt['vuelto'] = 0;
					echo json_encode($rt);
				}
			}else{
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     =>$edit->_dataobject->pk,
					'manual' =>$manual,
					'numero' =>$numero,
					'vuelto' =>$edit->pagacon->newValue - $edit->totalg->newValue
				);
				if($rt['vuelto']<0) $rt['vuelto'] = 0;
				$this->devlotes($numero);
				echo json_encode($rt);
			}
		}else{
			if($this->genesal){
				$conten['manual']    =  $manual;
				$conten['form']      =& $edit;
				$conten['_modifica'] =  true; //$this->_modifica;
				$this->load->view($this->vista, $conten);
			} else {
				if(!defined('ENT_HTML401')) define('ENT_HTML401',0);
				$rt=array(
					'status'  => 'B',
					'mensaje' => html_entity_decode(preg_replace('/<[^>]*>/', '', preg_replace('/<br *\/??|<\/p *>/i', "\n", $edit->error_string)),ENT_COMPAT | ENT_HTML401,'UTF-8'),
					'pk'      => '',
					'manual'  => $manual,
					'vuelto'  => 0,
					'cerrores'=> $edit->validation->get_error_array()
				);
				echo json_encode($rt);
				return $edit;
			}
		}
	}

	function dataeditnsal($manual,$status=null,$id=0){
		$this->genesal=false;
		$this->dataedit();
	}

	//******************************************************************
	// Imprime la factura segun el caso
	function dataprintser($st,$uid){
		$this->rapyd->load('dataedit');

		$edit  = new DataEdit('Imprimir factura', 'sfac');
		$id    = $edit->get_from_dataobjetct('id');
		$urlid = $edit->pk_URI();
		$sfacforma=$this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...','SFAC');
		if(empty($sfacforma)) $sfacforma='descargartxt';
		$url = site_url('formatos/'.$sfacforma.'/FACTURA'.$urlid);

		if(isset($this->back_url))
			$edit->back_url = site_url($this->back_url);
		else
			$edit->back_url = site_url('ajax/reccierraventana');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;

		$edit->pre_process('insert' ,'_pre_print_insert');
		$edit->pre_process('delete' ,'_pre_print_delete');

		$edit->nfiscal = new inputField('Control F&iacute;scal','nfiscal');
		$edit->nfiscal->rule='max_length[12]|required';
		$edit->nfiscal->size =14;
		$edit->nfiscal->maxlength =12;
		$edit->nfiscal->autocomplete=false;

		$edit->tipo_doc = new inputField('Factura','tipo_doc');
		$edit->tipo_doc->rule='max_length[1]';
		$edit->tipo_doc->size =3;
		$edit->tipo_doc->mode='autohide';
		$edit->tipo_doc->maxlength =1;

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->mode='autohide';
		$edit->numero->size =10;
		$edit->numero->in='tipo_doc';
		$edit->numero->maxlength =8;

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->rule = 'chfecha';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 10;
		$edit->fecha->maxlength =8;

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='max_length[5]';
		$edit->cod_cli->size =7;
		$edit->cod_cli->mode='autohide';
		$edit->cod_cli->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';
		$edit->nombre->maxlength =40;

		$edit->rifci = new inputField('Rif/Ci','rifci');
		$edit->rifci->rule='max_length[13]';
		$edit->rifci->size =15;
		$edit->rifci->mode='autohide';
		$edit->rifci->maxlength =13;

		$total   = $edit->get_from_dataobjetct('totalg');
		$edit->totalg = new freeField('<b>Monto a pagar</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);

			echo json_encode($rt);
		}else{
			$rt=array(
				'status' =>'B',
				'mensaje'=> utf8_encode(html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string))),
				'pk'     =>''
			);
			//echo json_encode($rt);
			echo $edit->output;
		}
	}

	//******************************************************************
	// Imprimir por lotes
	function dataprintbatch($st,$uid){
		$this->rapyd->load('dataedit');

		$edit  = new DataEdit('Imprimir factura', 'sfac');
		$id    = $edit->get_from_dataobjetct('id');
		$urlid = $edit->pk_URI();
		$sfacforma=$this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...','SFAC');
		if(empty($sfacforma)) $sfacforma='descargartxt';
		$url = site_url('formatos/'.$sfacforma.'/FACTURA'.$urlid);

		if(isset($this->back_url))
			$edit->back_url = site_url($this->back_url);
		else
			$edit->back_url = site_url('ajax/reccierraventana');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;

		$edit->pre_process('insert' ,'_pre_print_insert');
		$edit->pre_process('delete' ,'_pre_print_delete');

		$edit->nfiscal = new inputField('Control F&iacute;scal','nfiscal');
		$edit->nfiscal->rule='max_length[12]|required';
		$edit->nfiscal->size =14;
		$edit->nfiscal->maxlength =12;
		$edit->nfiscal->autocomplete=false;

		$edit->tipo_doc = new inputField('Factura','tipo_doc');
		$edit->tipo_doc->rule='max_length[1]';
		$edit->tipo_doc->size =3;
		$edit->tipo_doc->mode='autohide';
		$edit->tipo_doc->maxlength =1;

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->mode='autohide';
		$edit->numero->size =10;
		$edit->numero->in='tipo_doc';
		$edit->numero->maxlength =8;

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->rule = 'chfecha';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 10;
		$edit->fecha->maxlength =8;

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='max_length[5]';
		$edit->cod_cli->size =7;
		$edit->cod_cli->mode='autohide';
		$edit->cod_cli->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';
		$edit->nombre->maxlength =40;

		$edit->rifci = new inputField('Rif/Ci','rifci');
		$edit->rifci->rule='max_length[13]';
		$edit->rifci->size =15;
		$edit->rifci->mode='autohide';
		$edit->rifci->maxlength =13;

		$total   = $edit->get_from_dataobjetct('totalg');
		$edit->totalg = new freeField('<b>Monto a pagar</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);

			echo json_encode($rt);
		}else{
			$rt=array(
				'status' =>'B',
				'mensaje'=> utf8_encode(html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string))),
				'pk'     =>''
			);
			//echo json_encode($rt);
			echo $edit->output;
		}
	}

	//******************************************************************
	// Devuelve el tipo
	function tipopre($tipo){
		if(intval($tipo)>4) $tipo = '4';
		if(intval($tipo)<1) $tipo = '1';
		return $tipo;
	}

	//******************************************************************
	//Validacion previa a la cobranza
	function chprevcob($id_sfac=0){
		$id_sfac = intval($id_sfac);

		if($id_sfac>0){
			$this->_id_sfac = $id_sfac;
			$_POST = array();

			$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen','a.cajero','a.tipo_doc','a.numero'
			,'a.totals','a.iva','a.totalg','TRIM(a.factura) AS factura','a.vd','a.almacen','a.bultos','a.transac');
			$this->db->select($sel);
			$this->db->from('sfac AS a');
			$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
			$this->db->where('a.id',$id_sfac);
			$this->db->where('a.referen =','P');
			$query = $this->db->get();

			if($query->num_rows() > 0){
				$row = $query->row();
				$tipoprec = $this->tipopre($row->tipo);
				$_POST=array(
					'btn_submit' => 'Guardar',
					'fecha'      => '',
					'cajero'     => $row->cajero,
					'vd'         => trim($row->vd),
					'almacen'    => trim($row->almacen),
					'tipo_doc'   => $row->tipo_doc,
					'factura'    => '',
					'cod_cli'    => $row->cod_cli,
					'sclitipo'   => $tipoprec,
					'nombre'     => rtrim($row->nombre),
					'rifci'      => $row->rifci,
					'direc'      => rtrim($row->direc),
					'totals'     => $row->totals,
					'iva'        => $row->iva,
					'totalg'     => $row->totalg,
					'pfac'       => $row->numero,
					'descuento'  => floatval($row->mmargen),
					'bultos'     => $row->bultos
				);
				$dbnumero = $this->db->escape($row->numero);
				$snte = $this->datasis->dameval("SELECT TRIM(numero) AS v FROM snte WHERE factura=${dbnumero} LIMIT 1");
				if(strlen($snte)>0){
					$_POST['snte']=$snte;
				}

				$itsel=array('a.codigoa','b.descrip AS desca',
				'a.cana','a.preca','a.tota','b.iva',
				'ROUND(b.precio1*100/(100+b.iva),2) AS precio1',
				'ROUND(b.precio2*100/(100+b.iva),2) AS precio2',
				'ROUND(b.precio3*100/(100+b.iva),2) AS precio3',
				'ROUND(b.precio4*100/(100+b.iva),2) AS precio4','b.tipo','b.peso',
				'b.modides','b.maxven','b.minven','a.lote','a.barra','a.detalle','a.combo');

				$dbalma = $this->db->escape($_POST['almacen']);
				$this->db->select($itsel);
				$this->db->from('sitems AS a');
				$this->db->join('sinv   AS b','b.codigo=a.codigoa');
				$this->db->where('a.numa'   ,$row->numero);
				$this->db->where('a.tipoa'  ,$row->tipo_doc);
				$this->db->where('a.transac',$row->transac);

				$i=0;
				$qquery = $this->db->get();
				foreach($qquery->result() as $itrow){
					$_POST["codigoa_${i}"]    = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]       = $itrow->lote;
					$_POST["desca_${i}"]      = rtrim($itrow->desca);
					$_POST["cana_${i}"]       = $itrow->cana;
					$_POST["preca_${i}"]      = $itrow->preca;
					$_POST["tota_${i}"]       = $itrow->tota;
					$_POST["precio1_${i}"]    = $itrow->precio1;
					$_POST["precio2_${i}"]    = $itrow->precio2;
					$_POST["precio3_${i}"]    = $itrow->precio3;
					$_POST["precio4_${i}"]    = $itrow->precio4;
					$_POST["descu_${i}"]      = 0;
					$_POST["itiva_${i}"]      = $itrow->iva;
					$_POST["sinvpeso_${i}"]   = $itrow->peso;
					$_POST["sinvtipo_${i}"]   = $itrow->tipo;
					$_POST["detalle_${i}"]    = $itrow->detalle;
					$_POST["combo_$i"]        = $itrow->combo;
					$_POST["barra_$i"]        = $itrow->barra;
					$_POST["sinvmodides_${i}"]= $itrow->modides;
					$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"] = floatval($itrow->minven);
					$i++;
				}
			}
		}

		$this->load->library('validation');
		$ind    = array_keys($_POST);
		$pcaneg = $this->datasis->traevalor('SFACCANANEG','Permite cantidades negativas (S/N)','SFAC');

		$cana = 0;
		$rt   = array('status'=>'A','errors'=>array());
		$data = array('cod_cli' => 'required|existescli');
		$nomb = array('cod_cli' => 'cliente');
		$this->validation->set_fields('cod_cli','cliente');
		foreach($ind as $val){
			if(preg_match('/^codigoa_(?P<i>[0-9]+)/', $val,$m)>0){
				$cana++;
				$i = intval($m['i']);
				$o = $i+1;
				if($pcaneg != 'S')
					$rule = 'required|mayorcero|callback_chcanadev['.$i.']|callback_chcananeg['.$i.']';
				else
					$rule = 'required|callback_chcanadev['.$i.']|callback_chcananeg['.$i.']';

				$nomb['codigoa_'.$i] = 'codigo '.$o;
				$nomb['preca_'.$i]   = 'precio '.$o;
				$nomb['cana_'.$i]    = 'cantidad '.$o;
				$data['codigoa_'.$i] = 'required';
				$data['preca_'.$i]   = 'required|callback_chpreca['.$i.']';
				$data['cana_'.$i]    = $rule;
			}
		}
		$this->validation->set_fields($nomb);
		$this->validation->set_rules($data);

		if(!$this->validation->run()){
			$rt['status'] = 'B';
			$rt['errors']  = $this->validation->get_error_array();
		}elseif($cana==0){
			$rt['status'] = 'B';
			$rt['errors']  = 'Documento sin articulos';
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Guarda el Nro Fiscal
	function guardafiscal() {
		$factura = $this->input->post('factura');
		$nfiscal = $this->input->post('nfiscal');
		$this->db->where('id',$factura);
		$this->db->update('sfac',array('nfiscal'=>$nfiscal));
		echo 'Nro fiscal Guardado';
	}

	function _urllinkfact($ban=true){
		$sfacforma =$this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...','SFAC');
		if(empty($sfacforma)) $sfacforma='descargar';
		$_url = 'formatos/'.$sfacforma.'/FACTURA';
		if($ban)
			return site_url($_url);
		else
			return $_url;
	}

	//******************************************************************
	//  Reimprimir Factura y cambia Nro Fiscal
	function _dataprint($st, $uid){
		$referen = $this->datasis->dameval('SELECT referen FROM sfac WHERE id='.$this->db->escape($uid));
		if($referen=='P'){
			redirect('formatos/descargar/FACTURA/'.$uid);
		}

		$sfacforma  = $this->datasis->traevalor('FORMATOSFAC','Formato de factura','SFAC');
		$multiforma = $this->datasis->traevalor('MULTIFORMATO','Da la posibilidad de que el usuario elija PDF o TXT al momento de imprimri una factura,si es S su valor FORMATOSFAC es irrelevante.','SFAC');

		$_url = $this->_urllinkfact(false).'/'.$uid;
		$url  = $this->_urllinkfact().'/'.$uid;

		$dprintnt   = (isset($this->dataprintnt) && $this->dataprintnt);
		$manual     = $this->datasis->dameval('SELECT manual FROM sfac WHERE id='.$this->db->escape($uid));
		$sfacimpven = $this->datasis->traevalor('SFACIMPVEN','Especifica si muestra o no la pantalla que pide control fiscal (S/N)','SFAC');
		$sfacimpven = trim($sfacimpven);
		if($sfacimpven == 'N' && $manual<>'S'){
			redirect($_url);
		}

		$this->rapyd->load('dataedit');

		$edit = new DataEdit(($dprintnt)? 'Imprimir factura':'', 'sfac');
		$edit->cid = 'formcontrol';
		if(isset($this->back_url)){
			if(empty($this->back_url)){
				$edit->on_save_redirect=false;
			}else{
				$edit->back_url = site_url($this->back_url);
			}
		}else{
			$edit->back_url = site_url('ajax/reccierraventana/N');
		}

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;

		$edit->post_process('update','_post_print_update');
		$edit->pre_process( 'insert','_pre_print_insert');
		$edit->pre_process( 'delete','_pre_print_delete');

		if($manual!='S' && $multiforma!='S'){
			if(empty($sfacforma)) $sfacforma='descargar';
			$edit->container = new containerField('impresion',
			'La descarga se realizara en algunos segundos, 
			en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/FACTURA/'.$uid,'aqui','onclick="$(\'#nfiscal\').focus();"'));
		}elseif($multiforma=='S'){
			$edit->container = new containerField('impresion','Elija el formato: '.anchor('formatos/descargar/FACTURA/'.$uid,'PDF').' '.anchor('formatos/descargartxt/FACTURA/'.$uid,'TXT'));
		}else{
			$edit->container = new containerField('impresion','Haga click '.anchor('formatos/descargar/FACTURA/'.$uid,'aqui').' para descargar el comprobante de registro');
		}

		$edit->forma = new dropdownField ('Elija la forma:', 'forma');
		$edit->forma->options('SELECT nombre cod, if(descrip IS NULL OR descrip="",nombre,descrip) val FROM formatos WHERE nombre LIKE "FACTURA%" ORDER BY nombre');
		$edit->forma->style = 'width:200px;';
		$edit->forma->updateValue = 'FACTURA';

		$edit->nfiscal = new inputField('Control f&iacute;scal','nfiscal');
		$edit->nfiscal->rule='max_length[12]|required|alpha_dash_slash|trim';
		$edit->nfiscal->size =16;
		$edit->nfiscal->maxlength =12;
		$edit->nfiscal->autocomplete=false;

		if($manual=='S'){
			$edit->nromanual = new inputField('N&uacute;mero de factura manual','nromanual');
			$edit->nromanual->rule='max_length[14]|required|alpha_dash_slash|trim';
			$edit->nromanual->size =18;
			$edit->nromanual->maxlength =14;
			$edit->nromanual->autocomplete=false;
		}
		$usr  = $this->secu->usuario();
		$dbusr= $this->db->escape($usr);

		$chkval   = false;
		$dbid     = intval($uid);
		$mmsj     = 'Dato sugerido por el sistema, no esta guardado';
		$tipo     = $edit->get_from_dataobjetct('tipo_doc');
		$dbtipo   = $this->db->escape($tipo );
		$dbcajero = $this->db->escape($edit->get_from_dataobjetct('cajero'));
		$numfis   = trim($edit->get_from_dataobjetct('nfiscal'));
		$fiscal   = $this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z','SFAC');
		if($fiscal == 'S' && $manual != 'S'){
			if(empty($numfis)){
				$num = $this->datasis->dameval("SELECT trim(nfiscal) nfiscal FROM sfac WHERE cajero=${dbcajero} AND usuario=${dbusr} AND manual<>'S' AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_' AND id<>${dbid} ORDER BY numero DESC LIMIT 1");
				if($tipo=='D'){
					$nums = trim($this->datasis->dameval("SELECT trim(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC') AND fecha=CURDATE() AND id<>${dbid}  ORDER BY numero DESC LIMIT 1"));
					
					if(intval($nums)>intval($num)){
						$num = $nums;
					}
				}
				if(!empty($num)){
					$num = intval($num);
					$nn  = $num+1;
					$edit->nfiscal->updateValue = str_pad($nn,8,'0',STR_PAD_LEFT);
					$edit->nfiscal->style = 'background-color:#FFDD00';
					$chkval = true;
				}
			}

			$edit->maqfiscal = new inputField('Serial m&aacute;quina f&iacute;scal','maqfiscal');
			$edit->maqfiscal->rule='max_length[15]|strtoupper';
			$edit->maqfiscal->size =16;
			$edit->maqfiscal->maxlength =15;

			$smaqfiscal=trim($edit->get_from_dataobjetct('maqfiscal'));
			if(empty($smaqfiscal)){
				$maqfiscal=$this->datasis->dameval("SELECT maqfiscal FROM sfac WHERE cajero=${dbcajero} AND usuario=${dbusr} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_' AND manual<>'S' AND id<>${dbid} ORDER BY id DESC LIMIT 1");
				$edit->maqfiscal->updateValue=trim($maqfiscal);
				if(!empty($maqfiscal)){
					$edit->maqfiscal->style = 'background-color:#FFDD00';
					$edit->maqfiscal->title = $mmsj;
					$chkval = true;
				}
			}

			if($tipo=='D'){
				$edit->dmaqfiscal = new inputField('Serial m&aacute;quina f&iacute;scal de la factura de or&iacute;gen','dmaqfiscal');
				$edit->dmaqfiscal->rule='max_length[15]|strtoupper';
				$edit->dmaqfiscal->size =16;
				$edit->dmaqfiscal->maxlength =15;

				$dmaqfiscal=trim($edit->get_from_dataobjetct('dmaqfiscal'));
				if(empty($dmaqfiscal)){
					$dbnumero=$this->db->escape($edit->get_from_dataobjetct('factura'));
					$mfiscal=$this->datasis->dameval("SELECT maqfiscal FROM sfac WHERE numero=${dbnumero} AND usuario=${dbusr} AND tipo_doc='F'");
					$edit->dmaqfiscal->updateValue=$mfiscal;
					if(!empty($mfiscal)){
						$edit->dmaqfiscal->style = 'background-color:#FFDD00';
						$edit->dmaqfiscal->title = $mmsj;
						$chkval = true;
					}
				}
			}
		}elseif($manual!='S'){
			$numfis = trim($edit->get_from_dataobjetct('nfiscal'));
			if(empty($numfis)){
				$numf = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM sfac WHERE cajero=${dbcajero} AND tipo_doc<>'X' AND MID(numero,1,1)!='_' AND manual<>'S' AND fecha=CURDATE()"));
				$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC','FC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));

				if($numf>$nums){
					$num=$numf;
				}else{
					$num=$nums;
				}

				if(!empty($num)){
					$arr_num  = explode('-',$num);
					$last     = count($arr_num)-1;
					if($last>=0){
						if(is_numeric($arr_num[$last])){
							$long = strlen($arr_num[$last]);
							$arr_num[$last] = $arr_num[$last]+1;
							$arr_num[$last] = str_pad($arr_num[$last],$long,'0',STR_PAD_LEFT);
							$nn = implode('-',$arr_num);
							$edit->nfiscal->updateValue=$nn;
							$edit->nfiscal->style = 'background-color:#FFDD00';
							$edit->nfiscal->title = $mmsj;
							$chkval = true;
						}
					}
				}
			}
		}

		$edit->tipo_doc = new inputField('Factura','tipo_doc');
		$edit->tipo_doc->mode='autohide';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->mode='autohide';
		$edit->numero->in='tipo_doc';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->mode = 'autohide';

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->mode='autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';

		$edit->rifci = new inputField('Rif/Ci','rifci');
		$edit->rifci->mode='autohide';

		$total   = $edit->get_from_dataobjetct('totalg');
		$edit->totalg = new freeField('<b>Monto a pagar</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$ccopia=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'FACTURA\' AND proteo LIKE \'%$copia%\''));
		$nfiscal = $edit->get_from_dataobjetct('nfiscal');
		if(!empty($nfiscal) && $ccopia>0){
			$edit->container2 = new containerField('copia','<p style="font-size:0.8em; text-align:center;margin:0">Si desea una copia con encabezado haga click '.anchor('formatos/descargar/FACTURA/'.$uid.'/COPIA','aqui').'</p>');
		}

		$dbuid = intval($uid);
		$rowval = $this->datasis->damerow("SELECT tipo_doc, numero, maestra FROM sfac WHERE id=${uid}");
		if(!empty($rowval)){
			$tipo_doc = $rowval['tipo_doc'];
			$maestra  = $rowval['maestra'];
			$numero   = $rowval['numero'];
		}else{
			$tipo_doc = $edit->get_from_dataobjetct('tipo_doc');
			$maestra  = $edit->get_from_dataobjetct('maestra');
			$numero   = $edit->get_from_dataobjetct('numero');
		}

		$sfacforma = $this->datasis->traevalor('IMPFISCAL');
		if($sfacforma != 'S' ){
			 $edit->borrador = new containerField('borrador',
		    'Para imprimir un borrador haga click '.anchor('formatos/'.$sfacforma.'/FACTURA/'.$uid.'/B','aqui','onclick="$(\'#nfiscal\').focus();"'));
		}

		$edit->buttons('save');
		//$edit->build();

		$nurl='';
		if($tipo_doc=='F' || $tipo_doc=='D'){
			$dbnumero = $this->db->escape($numero);
			$dbmaestra= $this->db->escape($maestra );
			if(!empty($maestra) && $maestra!=$numero){
				$ww= "numero=${dbmaestra} OR maestra=${dbmaestra}";
			}else{
				$ww= "maestra = ${dbnumero}";
			}

			$mSQL = "SELECT id,numero,TRIM(nfiscal) AS nfiscal FROM sfac WHERE ${ww} ORDER BY numero LIMIT 100";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$cont = '';
				$ft   = true;
				foreach ($query->result() as $row){
					$style='';
					if($row->numero==$numero) continue;
					if(empty($row->nfiscal)){
						$adi='';
						if($ft){
							//$edit->back_save = false;
							$edit->back_url = $edit->back_uri = $edit->_postprocess_uri= $this->url.'dataprint/modify/'.$row->id;
							$nurl=site_url($edit->back_url);
							$ft=false;
						}
						$style='font-weight: bold;';
					}else{
						$adi=' ('.$row->nfiscal.')';
					}
					$cont.= ' '.anchor($this->url.'dataprint/modify/'.$row->id,$row->numero.$adi,"class='relfact' style='${style}'").br();
				}
				if(!empty($cont)){
					$sdocu = ($tipo_doc=='F')? 'Facturas': 'Devoluciones' ;
					$edit->free = new freeField($sdocu.' relacionadas','maestro',$cont);
				}
			}
		}
		$edit->build();

		$script  = '<script type="text/javascript" >

			$(function () {
				$("form#formcontrol :input:not(:button)").keydown(function (e) {
					var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
					if (key == 13) {
						e.preventDefault();
						var inputs = $(this).closest("form").find(":input:visible");
						var ind = inputs.index(this) + 1;
						if (ind < inputs.length) {
							inputs.eq(ind).focus();
						} else {
							if (typeof eocon == "function") {
								eocon();
							} else {
								inputs.eq(0).focus();
							}
						}
					}
				});

				$("#nfiscal").focus();
				$("#nfiscal").select();
				';

				$fiscal = $this -> datasis -> traevalor('IMPFISCAL');
				if (!$dprintnt) {
					$script.= '
					var mgene = {
						state0: {
							html: "<span style=\'font-size:1.5em\'>Seguro desea imprimir el documento?</span>",
							title: "Imprimir documento",
							buttons: { "Si": true, "No": false },
							submit: function (e, v, m, f) {
								$("#nfiscal").focus();
								if (v) {
									'.(($fiscal!='S')? 'e.preventDefault(); $.prompt.goToState("state1"); ':'').' window.location = "'.$url.'";
								} else {
									return true;
								}
							},
							focus: 0,
							defaultButton: 0
						},
						state1: {
							html: "<span style=\'font-size:1.5em\'>Seguro desea imprimir otra copia?</span>",
							title: "Imprimir documento",
							buttons: { "Si": true, "No": false },
							submit: function (e, v, m, f) {
								$("#nfiscal").focus();
								if (v) {
									window.location = "'.$url.'";
								} else {
									return true;
								}
							},
							focus: 0,
							defaultButton: 0
						}
					};
					$.prompt(mgene);

					';
				} elseif($st == 'modify' && $manual != 'S' && $multiforma != 'S'){
					$script.= 'setTimeout( function(){ window.location="'.$url.'";}, 100);';
				}

				$script.= "\n".'}); </script>';

		$data = array();
		$data['edit']   = $edit;
		$data['script'] = $script;
		$data['nurl']   = $nurl;
		return $data;
	}

	//******************************************************************
	// Imprimir Factura
	function dataprint($st, $uid){
		$this->dataprintnt=true;
		$content = $this->_dataprint($st, $uid);
		$data['content'] = $content['edit']->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= $content['script'];
		$data['title']   = heading($this->tits);
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Imprimir POS
	function dataprintpos($st, $uid){
		$this->dataprintnt = false;
		$this->genesal     = false;
		$this->back_url    = '';

		$content = $this->_dataprint($st, $uid);
		$obj = $content['edit'];
		if($obj->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$obj->_dataobject->pk,
				'nurl'   =>$content['nurl']
			);
			echo json_encode($rt);
		}elseif($obj->on_error()){
			if(!defined('ENT_HTML401')) define('ENT_HTML401',0);
			$rt=array(
				'status' =>'B',
				'mensaje'=> html_entity_decode(preg_replace('/<[^>]*>/', '', preg_replace('/<br *\/??|<\/p *>/i', "\n", $obj->error_string)),ENT_COMPAT | ENT_HTML401,'UTF-8'),
				'pk'     =>null,
				'nurl'   =>$content['nurl']
			);
			echo json_encode($rt);
		}else{
			echo $content['script'];
			echo $obj->output;
		}
	}

	function _pre_print_insert($do){ return false;}
	function _pre_print_delete($do){ return false;}

	//******************************************************************
	// Imprime otros ingresos
	function dataprintotin($st,$uid){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Imprimir ingreso', 'otin');
		$tipo     = $edit->get_from_dataobjetct('tipo_doc');
		//$id=$edit->get_from_dataobjetct('id');

		$sfacforma=$this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...','SFAC');
		if(empty($sfacforma)) $sfacforma='descargar';
		$url=site_url('formatos/'.$sfacforma.'/OTINND/'.$uid);
		if(isset($this->back_url))
			$edit->back_url = site_url($this->back_url);
		else
			$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		//$edit->on_save_redirect   = false;

		$edit->post_process('update','_post_printotin_update');
		$edit->pre_process( 'insert','_pre_print_insert');
		$edit->pre_process( 'delete','_pre_print_delete');

		$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/OTINND/'.$uid,'aqui'));

		$edit->nfiscal = new inputField('N&uacute;mero f&iacute;scal','nfiscal');
		$edit->nfiscal->rule='max_length[12]|required';
		$edit->nfiscal->size =14;
		$edit->nfiscal->maxlength =12;
		$edit->nfiscal->autocomplete=false;

		$fiscal   = $this->datasis->traevalor('IMPFISCAL');
		if($fiscal=='S' && $tipo=='ND'){
			$edit->maqfiscal = new inputField('Serial m&aacute;quina f&iacute;scal','maqfiscal');
			$edit->maqfiscal->rule='max_length[15]|strtoupper';
			$edit->maqfiscal->size =16;
			$edit->maqfiscal->maxlength =15;
		}

		$edit->tipo_doc = new inputField('Factura','tipo_doc');
		$edit->tipo_doc->mode='autohide';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->mode='autohide';
		$edit->numero->in='tipo_doc';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->mode = 'autohide';

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->mode='autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';

		$edit->rifci = new inputField('Rif/Ci','rifci');
		$edit->rifci->mode='autohide';

		$total   = $edit->get_from_dataobjetct('totalg');
		$edit->totalg = new freeField('<b>Monto a pagar</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$edit->buttons('save', 'undo');
		$edit->build();

		if($st=='modify'){
			$script= '<script type="text/javascript" >
				$(function () {
					setTimeout(\'window.location="'.$url.'"\',100);
			});
			</script>';
		}else{
			$script='';
		}

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$data['script'] .= $script;
		$data['title']   = heading($this->tits);
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	function _post_printotin_update($do){
		$numero   = $do->get('numero');
		$tipo_doc = $do->get('tipo_doc');
		$nfiscal  = $do->get('nfiscal');
		if($tipo_doc=='ND'){
			$transac  = $do->get('transac');
			$dbttipo  = $this->db->escape($tipo_doc);
			$dbnumero = $this->db->escape($numero);
			$dbtransac= $this->db->escape($transac);

			$data  = array('nfiscal' => $nfiscal);
			$where = "numero=${dbnumero} AND tipo_doc=${dbttipo} AND transac=${dbtransac}";
			$sql   = $this->db->update_string('smov', $data, $where);
			$this->db->simple_query($sql);
		}

		logusu('sfac',"Documento ${tipo_doc}${numero} IMPRESO, Control: ${nfiscal}");
	}

	//******************************************************************
	function dataprintsmov($st,$uid){
		$this->rapyd->load('dataedit');

		$sfacforma=$this->datasis->traevalor('FORMATOSFAC');
		if(empty($sfacforma)) $sfacforma='descargar';

		$multiforma=$this->datasis->traevalor('MULTIFORMATO','Da la posibilidad de que el usuario elija PDF o TXT al momento de imprimri una factura,si es S su valor FORMATOSFAC es irrelevante.','SFAC');

		$url=site_url('formatos/'.$sfacforma.'/CCLINC/'.$uid);
		$edit = new DataEdit('Imprimir Nota de Cr&eacute;dito', 'smov');
		//$id=$edit->get_from_dataobjetct('id');

		$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;

		$edit->post_process('update','_post_printsmov_update');
		$edit->pre_process( 'insert','_pre_print_insert');
		$edit->pre_process( 'delete','_pre_print_delete');

		if($multiforma != 'S')
			$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/CCLINC/'.$uid,'aqui'));
		else
			$edit->container = new containerField('impresion','Elija el formato: '.anchor('formatos/'.$sfacforma.'/OTINND/'.$uid,'PDF').' '.anchor('formatos/descargartxt/CCLINC/'.$uid,'TXT'));

		$edit->tipo_doc = new inputField('Nota de Cr&eacute;dito','tipo_doc');
		$edit->tipo_doc->mode='autohide';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->mode='autohide';
		$edit->numero->in='tipo_doc';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->mode = 'autohide';

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->mode='autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';

		$edit->nfiscal = new inputField('Nro. Control','nfiscal');
		$edit->nfiscal->rule='max_length[15]|strtoupper|required';
		$edit->nfiscal->size=16;
		$edit->nfiscal->maxlength =15;

		$chkval   = false;
		$mmsj     = 'Dato sugerido por el sistema, no esta guardado';
		$tipo     = $edit->get_from_dataobjetct('tipo_doc');
		$dbtipo   = $this->db->escape($tipo);
		$dbcajero = $this->db->escape($edit->get_from_dataobjetct('cajero'));
		$numfis   = trim($edit->get_from_dataobjetct('nfiscal'));
		$fiscal=$this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z','SFAC');
		if($fiscal=='S'){
			if(empty($numfis)){
				$num = $this->datasis->dameval("SELECT MAX(nfiscal) FROM sfac WHERE cajero=${dbcajero} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_'");
				if($tipo=='NC'){
					$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));
					if($nums>$num){
						$num=$nums;
					}
				}
				if(!empty($num)){
					$nn       = $num+1;
					$edit->nfiscal->updateValue=str_pad($nn,8,'0',STR_PAD_LEFT);
					$edit->nfiscal->style = 'background-color:#FFDD00';
				}
			}

			$edit->maqfiscal = new inputField('Serial m&aacute;quina f&iacute;scal','maqfiscal');
			$edit->maqfiscal->rule='max_length[15]|strtoupper|required';
			$edit->maqfiscal->size =16;
			$edit->maqfiscal->maxlength =15;

			$smaqfiscal=trim($edit->get_from_dataobjetct('maqfiscal'));
			if(empty($smaqfiscal)){
				$maqfiscal=trim($this->datasis->dameval("SELECT maqfiscal FROM sfac WHERE cajero=${dbcajero} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_' ORDER BY id DESC LIMIT 1"));
				if(!empty($smaqfiscal)){
					$edit->maqfiscal->updateValue=trim($maqfiscal);
					$edit->maqfiscal->style = 'background-color:#FFDD00';
					$edit->maqfiscal->title = $mmsj;
					$chkval = true;
				}
			}

		}else{
			if(empty($numfis)){

				$numf = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM sfac WHERE cajero=${dbcajero} AND tipo_doc<>'X' AND MID(numero,1,1)!='_' AND fecha=CURDATE()"));
				$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC','FC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));
				if($numf>$nums){
					$num=$numf;
				}else{
					$num=$nums;
				}

				if(!empty($num)){
					$arr_num  = explode('-',$num);
					$last     = count($arr_num)-1;
					if($last>=0){
						if(is_numeric($arr_num[$last])){
							$long = strlen($arr_num[$last]);
							$arr_num[$last] = $arr_num[$last]+1;
							$arr_num[$last] = str_pad($arr_num[$last],$long,'0',STR_PAD_LEFT);
							$nn = implode('-',$arr_num);
							$edit->nfiscal->updateValue=$nn;
							$edit->nfiscal->style = 'background-color:#FFDD00';
							$edit->nfiscal->title = $mmsj;
							$chkval = true;
						}
					}
				}
			}

		}

		$total   = $edit->get_from_dataobjetct('monto');
		$edit->totalg = new freeField('<b>Monto total</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$edit->buttons('save');
		$edit->build();

		if($st=='modify' && $multiforma <> 'S'){
			$script= '<script type="text/javascript" >
				$(function () {
					setTimeout(\'window.location="'.$url.'"\',100);
			});
			</script>';
		}else{
			$script='';
		}

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= $script;
		$data['title']   = '';
		$this->load->view('view_ventanas_sola', $data);
	}

	function _post_printsmov_update($do){
		$numero   = $do->get('numero');
		$tipo_doc = $do->get('tipo_doc');
		$nfiscal  = $do->get('nfiscal');

		logusu('sfac',"Documento ${tipo_doc}${numero} IMPRESO, Control: ${nfiscal}");
	}


	//******************************************************************
	// Chequea que el precio de los articulos de la devolucion
	// sean los facturados y que no sean menores al precio 4
	function chpreca($val,$i){
		if(isset($this->_sfacmaestra) && !empty($this->_sfacmaestra)) return true;

		$tipo_doc = $this->input->post('tipo_doc');
		$codigo   = $this->input->post('codigoa_'.$i);
		$manual   = $this->input->post('manual');
		$referen  = $this->input->post('referen');
		$spre     = $this->input->post('spre');
		$snteu    = (isset($_POST['snteu']))? $_POST['snteu'] : '';    // NE parcial o sola
		$corte    = (isset($_POST['corte']))? $_POST['corte'] : '';    // Corte

		if( !empty($snteu) ){  // Solo si no viene de nota de entrega
			if($this->datasis->traevalor('SFACREGALASNTE','Validar precios si vienen de NE','SFAC')=='N' )
				return true;
		}

		if( !empty($corte) ){  
			return true;
		}

		$clave    = '';
		$auser    = '';

		$tipo = $this->datasis->dameval('SELECT mid(tipo,1,1) tipo FROM sinv WHERE codigo='.$this->db->escape($codigo));
		if ( $tipo == 'S' ) return true;

		if(isset($_POST['clave'])){
			$clave    = $this->input->post('clave');
			$auser    = $this->input->post('auser');
		}

		if($spre > 0)
			$pvence = $this->datasis->dameval('SELECT vence FROM spre WHERE numero='.$this->db->escape($spre));

		if($manual=='S') return true;
		$dbcodigo = $this->db->escape($codigo);
		$val      = floatval($val);

		if($tipo_doc == 'D'){
			$factura   = $this->input->post('factura');
			$dbfactura = $this->db->escape($factura);

			if(!isset($this->devperca)){
				$this->devpreca=array();
				$mSQL="SELECT b.codigoa,b.preca
				FROM sitems AS b
				WHERE b.numa=${dbfactura} AND b.tipoa='F'
				GROUP BY b.codigoa,b.preca";
				$query = $this->db->query($mSQL);
				foreach ($query->result() as $row){
					$ind=trim($row->codigoa);
					$this->devpreca[$ind][]=$row->preca;
				}
			}

			if(isset($this->devpreca[$codigo])){
				$rt = false;
				$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' se esta devolviendo por un monto distinto al facturado que fue de '.implode(', ',$this->devpreca[$codigo]));
				foreach($this->devpreca[$codigo] as $precio){
					if($precio-$val==0){
						$rt = true;
					}
				}
				return $rt;
			}else{
				$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' no fue facturado');
				return false;
			}

		}elseif($tipo_doc == 'F'){
			$combo = $this->input->post('combo_'.$i);
			if(!empty($combo)){
				$dbcombo = $this->db->escape($combo);
				$precio  = $this->datasis->dameval("SELECT a.precio FROM sinvcombo AS a WHERE a.combo=${dbcombo} AND a.codigo=${dbcodigo}");
				if(empty($precio)){
					$this->validation->set_message('chpreca', 'El art&iacute;culo "'.$codigo.'" no parece ser del combo "'.$combo.'" o presenta problema con el precio');
					return false;
				}
				if(abs($val-$precio)!=0){
					$this->validation->set_message('chpreca', 'El art&iacute;culo "'.$codigo.'" del combo "'.$combo.'" debe contener un precio igual a '.nformat($precio));
					return false;
				}
				return true;
			}else{
				if(!isset($this->sclitipo)){
					$cliente  = $this->input->post('cod_cli');
					$this->sclitipo = $this->datasis->dameval('SELECT tipo FROM scli WHERE cliente='.$this->db->escape($cliente));
				}
				$row = $this->datasis->damerow('SELECT ultimo,ROUND(precio4*100/(100+iva),2) AS base4,ROUND(precio3*100/(100+iva),2) AS base3,ROUND(precio2*100/(100+iva),2) AS base2,ROUND(precio1*100/(100+iva),2) AS base1,premin FROM sinv WHERE codigo='.$dbcodigo);
				if(empty($row)){
					$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' no existe');
					return false;
				}

				if($referen=='P') return true;

				$costo = floatval($row['ultimo']);
				if($this->sclitipo=='5'){
					$precio4 = $costo;
				}else{
					if(preg_match('/^[1234]$/',$row['premin'])){
						$ind = 'base'.$row['premin'];
						$precio4 = floatval($row[$ind]);
					}else{
						$arr_prec= array(floatval($row['base4']), floatval($row['base3']), floatval($row['base2']), floatval($row['base1']));
						sort($arr_prec);
						$precio4 = round($arr_prec[0],2); //Ahora toma el menor de los precios
						//$precio4 = floatval($row['base4']);
					}
				}

				// POR FECHA DE PRESUPUESTO
				if($spre > 0){
					$pvence = $this->datasis->dameval('SELECT vence FROM spre WHERE numero='.$this->db->escape($spre));
					$hoy = date('Y-m-d');
					if($pvence >= $hoy) return true;
				}

				$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' debe contener un precio base de por lo menos '.nformat($precio4));
				if(empty($precio4)) $precio4=0; else $precio4=round($precio4,2);
				$regalar = $this->datasis->traevalor('REGALAR');

				if($val-$precio4 > -0.01){
					//Quitado por que a veces se tiene mercancia con precio viejo cuyo precio viejo es menor al costo nuevo
					//if($regalar != 'S' && $val<$costo){
					//	$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' debe contener un precio de al menos '.nformat($costo));
					//	return false;
					//}

					return true;
				}else{
					if($costo>$val && $regalar!='S' && $this->datasis->puede_proteo('sfacautoriza')){
						return false;
					}

					if($this->datasis->puede_proteo('sfacautoriza')){
						return true;
					}

					if($this->datasis->puede_especial('sfacautoriza', $auser ,$clave)){
						return true;
					}

					//Chequea si hay una autorizacion
					$cana      = floatval($this->input->post('cana_'.$i));
					$dbcliente = $this->db->escape($this->input->post('cod_cli'));
					$id_sfac   = (isset($this->_id_sfac) && $this->_id_sfac>0)? $this->_id_sfac : intval($this->rapyd->uri->get_edited_id());

					if( $id_sfac > 0 ){
						if(!isset($this->useidaudit)){
							$this->_useidaudit=array();
						}
						if(count($this->_useidaudit)>0){
							$ww='AND id NOT IN ('.implode(',',$this->_useidaudit).') ';
						}else{
							$ww='';
						}
						$sql    = "SELECT id,preca,autoriza,cana FROM sitemsaupreca WHERE codigo=${dbcodigo} AND cliente=${dbcliente} AND id_sfac=${id_sfac} ${ww}";
						$query  = $this->db->query($sql);
						foreach($query->result_array() as $rowval){
							if($rowval['autoriza']=='S' && round($val-$rowval['preca'],2)==0 && $cana-$rowval['cana']==0){
								$this->_useidaudit[]=$rowval['id'];
								return true;
							}
						}
					}
					//Fin del chequeo por autorizacion

					$this->validation->set_message('chpreca', 'El art&iacute;culo "'.$codigo.'" debe tener un precio de al menos '.nformat($precio4));
					return false;
				}
			}
		}
		$this->validation->set_message('chpreca', 'Tipo errado de documento "'.$tipo_doc.'"');
		return false;
	}

	//******************************************************************
	//Chequea el cajero
	function chcajero($scaj){
		$referen=$this->input->post('referen');

		if($referen===false) return true; //En estos caso se evalua en el pre-process
		if($referen=='E' || $referen=='M'){
			if(empty($scaj)){
				$this->validation->set_message('chcajero', 'No posee cajero asignado');
				return false;
			}
			$rt=$this->validation->cajerostatus($scaj);
			if(isset($this->validation->_error_messages['cajerostatus'])){
				$this->validation->set_message('chcajero', $this->validation->_error_messages['cajerostatus']);
			}else{
				$this->validation->set_message('chcajero', "El cajero ${scaj} ya fue cerrado para esta fecha");
			}
			return $rt;
		}else{
			return true;
		}
	}

	//******************************************************************
	function chreqmon($monto){
		$monto   = floatval($monto);
		$referen = $this->input->post('referen');
		if($referen=='M' && $monto<=0){
			//$this->validation->set_message('chreqmon','El campo %s en la forma de pago es requerido');
			//return false;
		}
		return true;
	}

	//******************************************************************
	//Chequea si puede o no vender negativo
	function chcananeg($val,$i){
		$tipo_doc = $this->input->post('tipo_doc');
		$almacen  = $this->input->post('almacen');
		$codigo   = trim($this->input->post('codigoa_'.$i));
		$barra    = $this->input->post('itbarra_'.$i);
		$dbcodigo = $this->db->escape($codigo);
		$dbalmacen= $this->db->escape($almacen);

		$rowval   = $this->datasis->damerow("SELECT tipo, vnega, fracci, enlace, maxven, minven FROM sinv WHERE codigo=${dbcodigo}");
		if(empty($rowval)){
			$this->validation->set_message('chcananeg', 'El art&iacute;culo '.htmlspecialchars($codigo).' no fue encontrado');
			return false;
		}

		if($tipo_doc!='D'){
			$maxven = floatval($rowval['maxven']);
			$minven = floatval($rowval['minven']);

			if($maxven>0 && $val>$maxven){
				$this->validation->set_message('chcananeg', 'No puede vender mas de '.$maxven.' unidades del art&iacute;culo '.htmlspecialchars($codigo));
				return false;
			}

			if($minven>0 && $val<$minven){
				$this->validation->set_message('chcananeg', 'No puede vender mmenos de '.$minven.' unidades del art&iacute;culo '.htmlspecialchars($codigo));
				return false;
			}
		}

		$pfac = $this->input->post('pfac');
		$reserva = 'N';
		if(strlen($pfac)>7 && $tipo_doc == 'F'){
			$reserva = $this->datasis->dameval('SELECT reserva FROM pfac WHERE numero="'.$pfac.'"');
			if ( $reserva <> 'S' ) $reserva == 'N';
		}

		if( $reserva == 'S') return true;

		if(($this->vnega=='N' || $this->vnega=='C') && $tipo_doc=='F'){
			$snte = $this->input->post('snte');
			if(!empty($snte)){
				return true;
			}
			$corte = $this->input->post('corte');
			if(!empty($corte)){
				return true;
			}

			$barra = trim($barra);
			if(!empty($barra)){
				return true;
			}

			$tipo   = trim($rowval['tipo']);
			$vnega  = strtoupper(trim($rowval['vnega']));
			if(!empty($tipo)){
				if($tipo[0]=='S' || ($vnega=='S' && $this->vnega=='C')) return true;
			}else{
				$this->validation->set_message('chcananeg', 'El art&iacute;culo '.htmlspecialchars($codigo).' no tiene tipo');
				return false;
			}

			$mSQL = "SELECT SUM(COALESCE(a.existen,0)) AS cana
				FROM itsinv AS a
				JOIN caub AS b ON a.alma=b.ubica AND b.tipo<>'N'
				WHERE a.codigo=${dbcodigo} AND b.ubica=${dbalmacen}";

			$existen = $this->datasis->dameval($mSQL);
			$existen = floatval($existen);
			if($tipo[0]=='F'){
				$fracci=floatval($rowval['fracci']);
				$dbenlace=$this->db->escape($rowval['enlace']);
				$mSQL = "SELECT SUM(${fracci}*COALESCE(a.existen,0)) AS cana
				FROM itsinv AS a
				JOIN caub AS b ON a.alma=b.ubica AND b.tipo<>'N'
				WHERE a.codigo=${dbenlace} AND b.ubica=${dbalmacen}";
				$efracci = $this->datasis->dameval($mSQL);
				$existen +=  floatval($efracci);
			}

			$val     = floatval($val);
			if(isset($this->_cananeg) && isset($this->_cananeg[$codigo])) $val +=$this->_cananeg[$codigo];
			if($val>$existen){
				$this->validation->set_message('chcananeg', 'El art&iacute;culo '.htmlspecialchars($codigo).' no tiene cantidad suficiente para facturarse ('.nformat($existen).') Almacen: '.$almacen);
				return false;
			}
			if(!isset($this->_cananeg)) $this->_cananeg = array();
			$this->_cananeg[$codigo]=$val;
		}
		return true;
	}

	//******************************************************************
	function chobserva($val){
		$obligaobs=$this->datasis->traevalor('SFACOBSERVADEV','Obliga una observacion al devolver factura (S/N)','SFAC');
		$tipo_doc = $this->input->post('tipo_doc');
		$val = trim($val);
		if($tipo_doc=='D' && $obligaobs=='S' && empty($val)){
			$this->validation->set_message('chobserva', 'Debe colocar el motivo del retorno en la observacion');
			return false;
		}else{
			return true;
		}
	}

	//******************************************************************
	// Tipos negativos
	function chnetipo($val,$i){
		if ($val > 0 ) return true;
		$tipo = $this->input->post('tipo_'.$i);
		$neg  = $this->datasis->dameval('SELECT negativo FROM tarjeta WHERE tipo="'.$tipo.'"');
		if($neg =='N'){
			$this->validation->set_message('chnetipo', 'Forma de pago "'.$tipo.'" debe ser positiva!');
			return false;
		}else{
			return true;
		}
	}


	//******************************************************************
	//Chequea que la cantidad devuelta no sea mayor que la facturada
	function chcanadev($val,$i){
		$val      = floatval($val);
		$tipo_doc = $this->input->post('tipo_doc');
		$factura  = $this->input->post('factura');
		$codigo   = $this->input->post('codigoa_'.$i);
		$precio   = number_format($this->input->post('preca_'.$i),2);

		if($tipo_doc=='D'){
			$dbfactura=$this->db->escape($factura);

			if(!isset($this->devitems)){
				$this->devitems=array();

				$mSQL="SELECT
				aa.cana,SUM(COALESCE(d.cana,0)) AS dev,aa.codigo AS codigoa,aa.preca
				FROM (SELECT SUM(b.cana) AS cana,TRIM(a.codigo) AS codigo,b.preca,b.numa
				FROM sinv AS a
				JOIN sitems AS b ON a.codigo=b.codigoa
				WHERE b.numa=${dbfactura} AND b.tipoa='F'
				GROUP BY b.codigoa,b.preca) AS aa
				LEFT JOIN sfac   AS c  ON aa.numa=c.factura AND c.tipo_doc='D' AND c.referen<>'P'
				LEFT JOIN sitems AS d ON c.numero=d.numa AND c.tipo_doc=d.tipoa AND aa.codigo=d.codigoa AND aa.preca=d.preca
				GROUP BY aa.codigo,aa.preca";

				$query = $this->db->query($mSQL);
				foreach ($query->result() as $row){
					$ind =trim($row->codigoa);
					$ind2=number_format($row->preca,2);
					$c=(empty($row->cana))? 0 : floatval($row->cana);
					$d=(empty($row->dev))?  0 : floatval($row->dev);
					$this->devitems[$ind][$ind2]=$c-$d;
				}
			}

			if(isset($this->devitems[$codigo][$precio])){
				if($val <= $this->devitems[$codigo][$precio]){
					$this->devitems[$codigo][$precio] -= $val;
					return true;
				}
				$this->validation->set_message('chcanadev', 'Esta devolviendo m&aacute;s de lo que se facturo del art&iacute;culo '. htmlspecialchars($codigo).' puede devolver m&aacute;ximo '.implode(', ',$this->devitems[$codigo]));
			}else{
				$this->validation->set_message('chcanadev', 'El art&iacute;culo '. htmlspecialchars($codigo).' no se puede devolver, nunca fue facturado o ya esta devuelto');
			}
			return false;
		}
		return true;
	}

	//******************************************************************
	// Chequea los campos de numero y fecha en las formas de pago
	// cuando deban corresponder
	function chtipo($val,$i){
		$referen=$this->input->post('referen');
		if($referen=='P' || $referen=='C' || $referen=='E') return true;

		$tipo=$this->input->post('tipo_'.$i);
		if(empty($tipo)) return true;
		$this->validation->set_message('chtipo', 'El campo %s es obligatorio');

		if(empty($val) && ($tipo=='NC' || $tipo=='DP' || $tipo=='DE' || $tipo=='CH'))
			return false;
		else
			return true;
	}

	//******************************************************************
	function chsclisucu($sucu){
		$cliente   = $this->input->post('cod_cli');
		$dbcliente = $this->db->escape($cliente);
		$dbsucu    = intval($sucu);

		$row = $this->datasis->damerow("SELECT COUNT(*) AS c, SUM((id=${dbsucu})) AS v FROM sclisucu WHERE cliente=${dbcliente} AND LENGTH(TRIM(nombre))>0");
		if(empty($row)) return true;

		$cana = intval($row['c']);
		$tana = intval($row['v']);
		if($cana>0 && $tana==0){
			$this->validation->set_message('chsclisucu', 'El campo %s es obligatorio');
			return false;
		}
		return true;
	}

	//******************************************************************
	// Chequea que la factura a devolver exista
	function chfactura($factura){
		$tipo_doc=$this->input->post('tipo_doc');
		$this->validation->set_message('chfactura', 'El campo %s debe contener un numero de factura v&aacute;lido');
		if($tipo_doc=='D' && empty($factura)){
			return false;
		}
		return true;
	}

	//******************************************************************
	// Pre insert
	function _pre_insert( $do, $action='I'){
		$cliente  = $do->get('cod_cli');
		$tipoa    = $do->get('tipo_doc');
		$manual   = $do->get('manual');
		$fecha    = $do->get('fecha');
		$vence    = $do->get('vence');
		$estampa  = $do->get('estampa');
		$referen  = $do->get('referen');
		$cajero   = $do->get('cajero');
		$numero   = $do->get('numero');
		$tipo_doc = $do->get('tipo_doc');
		$descuento= floatval($do->get('descuento'));

		$sfacdolar = $this->datasis->traevalor('SFACDOLARIZADA','(S/N)Muestra modulo de facturacion con campos dolarizados','SFAC');
		$tasadolar = $this->datasis->tasafechaeu('','oficial');
		if ($tasadolar == 0 ) $sfacdolar;

		if($action=='U'){
			$dbnumero = $this->db->escape($numero);
			$dbtipoa  = $this->db->escape($tipoa);

			$referendb = $this->datasis->dameval("SELECT referen FROM sfac WHERE numero=${dbnumero} AND tipo_doc=${dbtipoa}");
			if($referendb!='P'){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Documento ya no esta disponible para modificar ('.$numero.').';
				return false;
			}
		}

		$descu1    = floatval($do->get('descu1'));
		$descu2    = floatval($do->get('descu2'));
		$descu3    = floatval($do->get('descu3'));
		$dias      = intval($do->get('dias'));
		$globaldes = $descuento/100;

		$corte    = (isset($_POST['corte']))? $_POST['corte'] : '';    // Corte de Consignacion
		$do->set('corte',$corte);
		$snteu    = (isset($_POST['snteu']))? $_POST['snteu'] : '';    // NE parcial o sola
		$do->set('snteu',$snteu);
		if( !empty($snteu) ){
			$mSQL = "
			SELECT codigoa, SUM(cana) cana 
			FROM (
				SELECT a.codigo AS codigoa, SUM(a.cana) cana
				FROM snte   AS c
				JOIN itsnte AS a ON a.numero=c.numero
				JOIN sinv   AS b ON b.codigo=a.codigo
				WHERE a.numero='${snteu}' #AND MID(b.tipo,1,1)!='S'
				GROUP BY a.codigo, a.lote
			UNION ALL
				SELECT a.codigoa, SUM(-1*a.cana) cana
				FROM sfac   AS c
				JOIN sitems AS a ON a.tipoa=c.tipo_doc AND a.numa   = c.numero
				JOIN sinv   AS b ON b.codigo = a.codigoa
				WHERE c.snteu='${snteu}' AND c.tipo_doc='F' #AND MID(b.tipo,1,1)!='S'
				GROUP BY a.codigoa, a.lote
			) aaa
			GROUP BY codigoa
			HAVING cana > 0
			";

			$original = $this->datasis->dameareg($mSQL);
			$cana     = $do->count_rel('sitems');
			$canai    = $cana;
			if($cana <= 0){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un producto';
				return false;
			}
			for($i=0;$i<$cana;$i++){
				$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));
				$itcana    = $do->get_rel('sitems', 'cana',  $i);

				$codi = array_column($original, 'codigoa');
				$key  = array_search($itcodigoa, $codi);
				if ( $original[$key]['cana'] < $itcana ){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No puede facturar mas cantidad que la entregada cod:'.$itcodigoa.' cantidad maxima:'.$original[$key]['cana'];
					$do->set_rel('sitems','cana',$original[$key]['cana'],$i);	
					return false;
				}
			}
		}

		$dbcliente = $this->db->escape($cliente);
		if(empty($cajero) && $referen!='C' && $referen!='P'){
			$cajero=$this->secu->getcajero();
			if(empty($cajero)){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El usuario no tiene un cajero asignado';
				return false;
			}
			$do->set('cajero',$cajero);
		}

		$con = array();
		$t = $rt = $st = 0;
		if($tipoa=='D'){
			$factura   = $do->get('factura');
			$dbfactura = $this->db->escape($factura);
			$ffactura  = $this->datasis->dameval("SELECT fecha FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
			$con       = $this->datasis->ivaplica($ffactura);
		}else{
			if($manual=='S'){
				$con=$this->datasis->ivaplica($fecha);
			}else{
				$con=$this->datasis->ivaplica();
			}
		}
		if(count($con) > 0){
			$t=$con['tasa']; $rt=$con['redutasa']; $st=$con['sobretasa'];
		}else{
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe cargar la tabla de IVA.';
			return false;
		}

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		//$vreduiva = 'N';
		if($vreduiva!='S'){
			$do->rm_get('pelectro');
			$do->set('reduiva'  ,0);
			$do->set('rebamonto',0);
		}else{
			if($tipoa=='D'){
				$factura   = $do->get('factura');
				$dbfactura = $this->db->escape($factura);
				$freduiva  = $this->datasis->dameval("SELECT reduiva FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
				$do->set('reduiva',$freduiva);
			}
		}
		$reduiva = $do->get('reduiva');

		//Chequea si el cliente tiene cheques devueltos (Opcional por valores)
		$vchdev=$this->datasis->traevalor('SFACCHDEV','Solo factura si el cliente no tiene cheques devueltos (S/N)','SFAC');
		if($vchdev=='S' && $referen!='P' && $tipo_doc=='F'){
			$this->db->select_sum('a.monto','saldo');
			$this->db->from('smov AS a');
			$this->db->join('prmo AS c','a.transac=c.transac');
			$this->db->where('a.cod_cli',$cliente);
			$this->db->where('a.abonos < a.monto');
			$this->db->where('a.tipo_doc','ND');
			$this->db->where('c.tipop','3');

			$q=$this->db->get();
			$row = $q->row_array();
			$chdevsal=floatval($row['saldo']);
			if($chdevsal>0){
				if( empty($snteu) ){  // Solo si no viene de nota de entrega
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se le puede facturar por tener cheques devueltos por '.nformat($chdevsal);
					return false;
				}
			}
		}
		//Fin del chequeo de cheques devueltos

		//Totaliza la factura
		$canacont = $totalg = $montasa = 0;
		$cana     = $do->count_rel('sitems');
		$canai    = $cana;
		if($cana <= 0){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un producto';
			return false;
		}

		for($i=0;$i<$cana;$i++){
			$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));
			if(!empty($itcodigoa)) $canacont++;

			$itcana   = $do->get_rel('sitems', 'cana',  $i);
			$itpreca  = $do->get_rel('sitems', 'preca', $i);
			$ittota   = $do->get_rel('sitems', 'tota',  $i);
			$itiva    = $do->get_rel('sitems', 'iva',   $i);
			$itdescu  = $do->get_rel('sitems', 'descu', $i);

			// Si el precio viene en $
			if($sfacdolar=='S'){
					$do->set_rel('sitems','preca', round($ittota/$itcana,2), $i);
					$itpreca = round($ittota/$itcana,2);
			}

			if($referen!='P'){
				if($descuento > 0 || $itdescu > 0 || $descu1 > 0 || $descu2 > 0 || $descu3 > 0){
					if($descuento > 0){
						$itpreca = round($itpreca*(1-$globaldes),2);
					}
					if($itdescu > 0){
						$itpreca = round($itpreca*(100-$itdescu)/100,2);
					}
					if($descu1 > 0){
						$itpreca = round($itpreca*(100-$descu1)/100,2);
					}
					if($descu2 > 0){
						$itpreca = round($itpreca*(100-$descu2)/100,2);
					}
					if($descu3 > 0){
						$itpreca = round($itpreca*(100-$descu3)/100,2);
					}
					$do->set_rel('sitems','preca',$itpreca,$i);
				}
			}

			if(!empty($itcodigoa)){ 
				$sinv = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$this->db->escape($itcodigoa));
				if($tipoa!='D'){  //No es devolucion
					$desne = '';  // Si aplica descuentos a SNTE
					if ( !empty($snteu) )
						$desne = $this->datasis->traevalor('SFACNEADES','Evitar descuento cuando viene de NE','SFAC');

					if ( !empty($corte) ){ //Evitar descuentos si viene de corte de consignacion
						if($this->datasis->traevalor('CORTEDESCU','(S/N)Aplicar descuentos a cortes','SFAC')!='S')
							$desne = 'S';
					}

					if ( $desne == ''){
						// Busca si tiene Oferta por volumen o por cantidad
						if ( substr($sinv['tipo'],0,1) == 'A' ){ // Si es Articulo
							$fdesde = str_replace('-','',$sinv['fdesde']);
							$fhasta = str_replace('-','',$sinv['fhasta']);
							if ($fdesde <= $fecha && $fhasta >= $fecha ){
								// Descuento por escala
								if ( $sinv['escala1'] > 0 && $sinv['pescala1'] > 0  ) {
									$aplica = 0;
									if ($itcana >= $sinv['escala1'] && $sinv['escala1']>0 ) 
										$aplica = $sinv['pescala1'];
									if ($itcana >= $sinv['escala2'] && $sinv['escala2']>0 ) 
										$aplica = $sinv['pescala2'];
									if ($itcana >= $sinv['escala3'] && $sinv['escala3']>0 ) 
										$aplica = $sinv['pescala3'];
									// Aplica el descuento
									if ($aplica > 0 ){
										$itpreca = round($itpreca*(100-$aplica)/100,2);
										$do->set_rel('sitems','preca',$itpreca,$i);
									}
								}
								// Descuento por bonificacion
								if ($tipo_doc == 'F'){
									if ( $sinv['bonifica'] > 0 && $itcana >= $sinv['bonicant']   ) {
										$canacal = $itcana;
										$maximo  = intval($sinv['bonimax']);
										if ( $maximo == 0 ) $maximo = $itcana*10; 
										if ( $itcana > $maximo ) $canacal = $maximo;
										$boni = intdiv($canacal, $sinv['bonicant'])*$sinv['bonifica'];
										$itpreca = $itpreca*$itcana/($itcana + $boni);
										$do->set_rel('sitems','cana',    $itcana+$boni,$i);
										$do->set_rel('sitems','preca',   $itpreca,     $i);
										$do->set_rel('sitems','bonifica',$boni,        $i);
									}
								}
							} else {
								// Si viene de pedido y tiene uno por producto
								if (isset($_POST['pfac']) && !empty($_POST['pfac'])){
									$pedido = $_POST['pfac'];
									$boni   = $this->datasis->dameval('SELECT COALESCE(bonifica,0) bonifica FROM itpfac WHERE codigoa='.$this->db->escape($itcodigoa).' AND numa='.$this->db->escape($pedido));
									$itpreca = $itpreca*$itcana/($itcana + $boni);
									if ( $boni > 0) {
										$do->set_rel('sitems','cana',    $itcana+$boni,$i);
										$do->set_rel('sitems','preca',    $itpreca,  $i);
										$do->set_rel('sitems','bonifica', $boni,     $i);
										$do->set_rel('sitems','tota',     0,         $i);
										$itcana = 0;
									}
								}
							}
						}
					}
				//Combos
				}elseif ( substr($sinv['tipo'],0,1) == 'C' ){
					// Trata con los combos
					$mmargen = $this->datasis->dameval('SELECT mmargen FROM sinv WHERE codigo='.$this->db->escape($itcodigoa));
					if ($mmargen == '') $mmargen = 0;
					$mmargen = (100-$mmargen)/100;
					$mSQL="
					SELECT a.codigo, a.descrip, b.tipo, b.ultimo, b.pond, a.precio, b.peso, COALESCE(f.lote,'') lote, 
						   b.precio1, b.precio4, b.iva, a.cantidad, b.clave, b.talicuota, b.mmargen
					FROM sinvcombo AS a
					JOIN sinv AS b ON a.codigo=b.codigo
					LEFT JOIN lotesinv AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE a.combo=".$this->db->escape($itcodigoa)."
					GROUP BY a.codigo ";
					$query = $this->db->query($mSQL);
					if($query->num_rows() > 0){
						$do->set_rel('sitems','cana',  0, $i);
						$do->set_rel('sitems','preca', 0, $i);
						$do->set_rel('sitems','tota',  0, $i);

						foreach( $query->result_array() as $id=>$row ){
							$canta = $row['cantidad']*$itcana;
							$precio = $row['precio'];
							if ( $precio > 0 )
								$precio=round($row['precio1']*$mmargen,2);
							$do->set_rel('sitems','codigoa',  $row['codigo'],    $canai);
							$do->set_rel('sitems','lote',     $row['lote'],      $canai);
							$do->set_rel('sitems','desca',    $row['descrip'],   $canai);
							$do->set_rel('sitems','cana',     $canta,            $canai);
							$do->set_rel('sitems','preca',    $precio,           $canai);
							$do->set_rel('sitems','tota',     $precio*$canta,    $canai);
							$do->set_rel('sitems','descu',    '',                $canai);
							$do->set_rel('sitems','detalle',  '',                $canai);
							$do->set_rel('sitems','precio4',  $row['precio4'],   $canai);
							$do->set_rel('sitems','despacha', 'N',               $canai);
							$do->set_rel('sitems','combo',    $itcodigoa,        $canai);
							$do->set_rel('sitems','recurso',  '',                $canai);
							$do->set_rel('sitems','iva',      $row['iva'],       $canai);
							$do->set_rel('sitems','barra',    '',                $canai);
							$canai++;
						}
					}
				}
			}

			$itimporte = round($itpreca*$itcana,2);

			if(empty($itiva)) $itiva = 0;
			$iva       = $itimporte*($itiva/100);
			$totalg   += $itimporte+$iva;

			if($itiva-$t==0) {
				$montasa+=$itimporte;
			}

			//Llena los contratos si existen
			if(isset($_POST['contrato_'.$i])){ $do->set_rel('sitems', 'contrato', $_POST['contrato_'.$i] ,$i); }
			if(isset($_POST['upago_'.$i])){    $do->set_rel('sitems', 'upago'   , $_POST['upago_'.$i]    ,$i); }

			// Revisa si tiene decimales
			if ($sinv['tdecimal'] == 'N'){
				if( fmod($itcana, 1) > 0 ){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Error: El producto '.$itcodigoa.' no acepta decimales';
					return false;
				}
			}
		}
		if($canacont==0){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un producto';
			return false;
		}

		if($reduiva>0){
			$rebamonto = round($montasa*$reduiva/100,2);
		}else{
			$rebamonto = 0;
		}
		$totalg = round($totalg-$rebamonto,2);
		//Fin de la totalizacion de facturas

		if($referen=='P'){
			if($manual=='S'){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se puede dejar una factura pendiente manual';
				return false;
			}
			$do->truncate_rel('sfpa');
		}elseif($referen=='E'){
			$do->truncate_rel('sfpa');
			$do->set_rel('sfpa','tipo' ,'EF'   ,0);
			$do->set_rel('sfpa','monto',$totalg,0);
		}elseif($referen=='C'){
			$do->truncate_rel('sfpa');
			$do->set_rel('sfpa','tipo' ,''     ,0);
			$do->set_rel('sfpa','monto',$totalg,0);
			// Valida la fecha de vencimiento
		}

		//Totaliza los pagos
		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N','HRES'));
		$picable   = true;
		$sfpa      = 0;
		$tcredito  = 0; 
		$tefectivo = 0;
		$sfpa_igtf = 0;
		$tienepi   = false;
		$tienetx   = false;
		$cana      = $do->count_rel('sfpa');
		$propina   = -1;
		for($i=0;$i<$cana;$i++){
			$sfpa_tipo  = $do->get_rel('sfpa','tipo',$i);

			if($sfpa_tipo=='PI') $tienepi = true;
			if($sfpa_tipo=='TX') $tienetx = true;

			if($sfpa_tipo=='PP'){ 
				$propina = $i;
				// si la propina es < 0 aaborta
				if( floatval($do->get_rel('sfpa','monto',$i)) > 0){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La propina no puede ser positiva';
					return false;
				}
			}

			//Busca si tiene IGTF
			$mSQL   = "
				SELECT coalesce(percepcion,0) percep 
				FROM tarjeta 
				WHERE tipo='$sfpa_tipo'";
			$percep = $this->datasis->dameval($mSQL);
			$percep = floatval($percep);
			
			$sfpa_monto = floatval($do->get_rel('sfpa','monto',$i));
			$sfpa_monto = round($sfpa_monto,2);
			$sfpa      += $sfpa_monto;

			if( $asumeigtf == 'S' && $percep > 0 ){
				$igtf = round(($sfpa_monto*100/(100+$percep))*$percep/100,2);
				$do->set_rel('sfpa','igtf', $igtf, $i);
			}else{
				$igtf = round(floatval($do->get_rel('sfpa','igtf',$i)),2);
			}
			
			$sfpa_igtf += $igtf;
		
			if($sfpa_tipo=='EF'){
				$tefectivo += $sfpa_monto;
			}elseif(empty($sfpa_tipo)){
				$tcredito  += $sfpa_monto;
			}
			if($sfpa_tipo!='EF' && $sfpa_tipo!='FD' && $sfpa_tipo!=''){
				$picable = false;
			}
		}

		if (!$tienepi && $sfpa_igtf>0){ // Si no tiene PI
			// Agrega PI
			$do->set_rel('sfpa','tipo',      'PI',   $i);
			$do->set_rel('sfpa','moneda',    'VES',  $i);
			$do->set_rel('sfpa','montod',    '0.00', $i);
			$do->set_rel('sfpa','monto',    -$sfpa_igtf, $i);
			$do->set_rel('sfpa','igtf',      '0',    $i);
			$do->set_rel('sfpa','num_ref',   '',     $i);
			$do->set_rel('sfpa','banco',     '',     $i);
			$do->set_rel('sfpa','percepcion','0',    $i);
			$sfpa = $sfpa - $sfpa_igtf;
			$dice = 'creo PI';
		}

		// Revisa si tiene PI asumido
		if( $asumeigtf=='S' && !$tienetx && $sfpa_igtf>0 ){
			$i++;
			$do->set_rel('sfpa','tipo',       'TX',   $i);
			$do->set_rel('sfpa','moneda',     'VES',  $i);
			$do->set_rel('sfpa','montod',     '0.00', $i);
			$do->set_rel('sfpa','monto',  $sfpa_igtf, $i);
			$do->set_rel('sfpa','igtf',       '0',    $i);
			$do->set_rel('sfpa','num_ref',    '',     $i);
			$do->set_rel('sfpa','banco',      '',     $i);
			$do->set_rel('sfpa','percepcion', '0',    $i);
			$sfpa = $sfpa + $sfpa_igtf;
		}

		$sfpa = round($sfpa,2);

		//
		$difed = round($sfpa/$tasadolar,2)-round($totalg/$tasadolar,2);

		//Fin de la totalizacion del pago

		//Valida el cajero (obligado si hay forma de pago)
		$contado = round(abs($sfpa-$tcredito),2);
		if($contado > 0){
			$chcaj=$this->validation->cajerostatus($cajero);
			if(!$chcaj){
				if(isset($this->validation->_error_messages['cajerostatus'])){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']=$this->validation->_error_messages['cajerostatus'];
				}else{
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Cajero inexistente o cerrado para la fecha';
				}
				return false;
			}
		}
		if($tcredito<0.01) $tcredito=0;
		//fin de la validacion del cajero

		//Validaciones del pago
		$sfpafactor=0.02;
		if(abs($sfpa-$totalg) > $sfpafactor && $referen!='P'){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El monto del pago no coincide con el monto de la factura ( Pago:'.$sfpa.', Factura: '.$totalg.') ';
			return false;
		}
		//Fin de la validacion de pago

		//Valida la devolucion
		if($tipo_doc=='D'){
			$totrasfpa = $sfpa-($tefectivo+$tcredito);
			$devsfpa = $this->datasis->traevalor('SFACDEVSFPA','Permitir devolucion igual a la forma de pago de la factura (Si, No, solo si fue Efectivo en su totalidad)','SFAC');
			if($devsfpa != 'S'){
				if($totrasfpa>0){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La devolucion solo puede ser en efectivo o credito';
					return false;
				}
			}

			$factura = trim($do->get('factura'));
			if($factura[0]=='_'){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No puede devolver una prefactura';
				return false;
			}

			$nodevefe = $this->datasis->traevalor('SFACNODEFEFE','Permitir devolver al contado cuando el cliente tiene saldo vencido (S/N)','SFAC');
			if($nodevefe!='S'){
				if($contado>0){
					$sql="SELECT SUM(monto*IF(tipo_doc IN ('FC','GI','ND'),1,-1)) AS saldo FROM smov WHERE vence<=CURDATE() AND cod_cli=${dbcliente}";
					$fsaldo = $this->datasis->dameval($sql);
					$fsaldo = floatval($fsaldo);

					$pcontado = $totalg-$fsaldo;
					if($pcontado<0) $pcontado=0;

					if($contado > $pcontado){
						$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Solo le puede devolver al contado '.nformat($pcontado);
						return false;
					}
				}
			}
		}
		//Fin de la validacion de la devolucion

		//Calcula totalizacion y corte por maxlin
		$maxlin  = intval($this->datasis->traevalor('MAXLIN','Maximo de lineas por factura','SFAC'));
		$maxldev = strtoupper($this->datasis->traevalor('MAXLINDEV','Indica si aplica corte por MAXLIN en las devoluciones (S/n)','SFAC'));
		$this->_creanfac=false;

		$tasa = $montasa=$reducida=$monredu=$sobretasa=$monadic=$exento=$totalg=$totals=0;
		$cana = $do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			//Aplica el corte segun maxlin
			if($maxlin>0 && $i>=$maxlin && $manual!='S' && $referen!='P'){
				if(!($tipo_doc=='D' && $maxldev=='N')){
					$this->_creanfac=true;
					$do->rel_rm('sitems',$i);
					continue;
				}
			}
			//fin del corte por maxlin

			$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));
			$itcana    = $do->get_rel('sitems','cana' ,$i);
			$itboni    = $do->get_rel('sitems','bonifica' ,$i);
			$itpreca   = round($do->get_rel('sitems','preca',$i),2);
			$itiva     = $do->get_rel('sitems','iva'  ,$i);
			if ( $itcana == $itboni ) $itcana =0;
			
			if(empty($itiva)) $itiva = 0;
			$itimporte = $itpreca*$itcana;
			$iva       = $itimporte*($itiva/100);

			if($itiva==0){
				$exento += $itimporte;
			}elseif($itiva-$t==0){
				$tasa   +=$iva;
				$montasa+=$itimporte;
			}elseif($itiva-$rt==0){
				$reducida+=$iva;
				$monredu +=$itimporte;
			}elseif($itiva-$st==0){
				$sobretasa+=$iva;
				$monadic  +=$itimporte;
			}else{
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Alicuota no reconocida '.$itiva;
				return false;
			}
			$totals += $itimporte;
			$totalg += $itimporte+$iva;
		}

		if($montasa==0 && $reduiva>0){
			$do->set('reduiva',0);
			$reduiva = 0;
		}

		$rebamonto = round($montasa*$reduiva/100,2);
		$totalg    = round($totalg-$rebamonto,2);		
		//Fin de la totalizacion de los montos

		//Ajusta la forma de pago en caso de limitar las facturas
		$this->_sfpadiff = $contado-$totalg; //$contado = Monto pagado de la factura sin aplicar maxlin
		if($this->_creanfac){
			$cana=$do->count_rel('sfpa');
			if($picable){ //si el 100% de la forma de pago es dividible
				$sfpa = 0;
				$laid = 0;
				for($i=0;$i<$cana;$i++){
					if($sfpa>=$totalg){
						$do->rel_rm('sfpa',$i);
						continue;
					}
					$sfpa_tipo = $do->get_rel('sfpa','tipo',$i);
					$sfpa_monto= $do->get_rel('sfpa','monto',$i);
					$sfpa+=$sfpa_monto;
					$laid=$i;
				}
				if($sfpa>$totalg){
					$ult = $do->get_rel('sfpa','monto',$laid);
					$do->set_rel('sfpa','monto',$ult-($sfpa-$totalg),$laid);

				}
				$sfpa=round($sfpa,2);
			}else{
				if($cana > 0){
					$lasid = $cana-1;

					if($this->_sfpadiff>0){
						$do->set_rel('sfpa','tipo' ,'FD',$cana);
						$do->set_rel('sfpa','monto',(-1)*$this->_sfpadiff,$cana);
					}
					//else{
					//	$do->set_rel('sfpa','tipo' ,'',$cana);
					//	$do->set_rel('sfpa','monto',abs($this->_sfpadiff),$cana);
					//}

					//Elimina el credito
					for($i=0;$i<$cana;$i++){
						$sfpa_tipo = $do->get_rel('sfpa','tipo',$i);
						if(empty($sfpa_tipo)){
							$do->rel_rm('sfpa',$i);
						}
					}
					$do->reindex_rel('sfpa');
					//Fin elimnacion del credito
				}
			}
		}

		//Calcula el credito
		$sfpancre = $credito = 0;
		$cana = $do->count_rel('sfpa');
		for($i=0;$i<$cana;$i++){
			$sfpa_tipo = $do->get_rel('sfpa','tipo',$i);
			$sfpa_monto= $do->get_rel('sfpa','monto',$i);
			if(empty($sfpa_tipo)){
				$credito+=$sfpa_monto;
			}else{
				$sfpancre++;
			}
		}
		if($credito<0.01) $credito=0;
		//Fin del calculo a credito

		if($manual=='S' && $fecha!=$estampa && $credito-$sfpa!=0 ){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Una factura manual solo se puede pagar en efectivo si es el mismo d&iacute;a, en caso contrario se debe cargar a cr&eacute;dito y luego hacer la cobranza.';
			return false;
		}

		$do->set('entregable', 'S'      );
		$do->set('exento',     $exento   );
		$do->set('tasa',       $tasa     );
		$do->set('reducida',   $reducida );
		$do->set('sobretasa',  $sobretasa);
		$do->set('montasa',    $montasa  );
		$do->set('monredu',    $monredu  );
		$do->set('monadic',    $monadic  );
		if($manual!='S'){
			$do->set('fecha' ,date('Y-m-d'));
		}
		$fecha  = $do->get('fecha');

		//Validacion del limite de credito del cliente
		$isnot_div = !(isset($this->_sfacmaestra) && !empty($this->_sfacmaestra));
		if($tcredito>0 && $tipoa=='F' && $manual!='S' && $referen!='P'){
			$vven=$this->datasis->traevalor('SFACNVENCIDO','Bloquea la venta al tener saldo vencido (S/N)','SFAC');
			if($vven=='S'){
				if (!$this->datasis->puede_proteo('sfacautoriza')){
					$diastole = $this->datasis->dameval("SELECT diastole FROM scli WHERE cliente=${dbcliente}");
					$diastole = intval($diastole);
					$vencido = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a WHERE a.tipo_doc NOT IN ('NC','AB','AN') AND DATE_ADD(vence,INTERVAL ${diastole} DAY)<=CURDATE() AND monto>abonos AND cod_cli=${dbcliente}");
					$vencido = floatval($vencido);
					if($vencido > 0 && $isnot_div){
						if(empty($snteu)){  //Solo si no viene de NE
							$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El cliente tiene un saldo vencido de '.nformat($vencido);
							return false;
						}
					}
				}
			}

			$socio = null;
			$mSQL  = "
				SELECT limite,formap,credito,tolera,TRIM(socio) AS socio 
				FROM scli 
				WHERE cliente=${dbcliente}";
			$rrow  = $this->datasis->damerow($mSQL);
			if($rrow!=false){
				if(empty($rrow['tolera']))  $rrow['tolera']  = 0;
				if(empty($rrow['limite']))  $rrow['limite']  = 0;
				if(empty($rrow['credito'])) $rrow['credito'] ='N';

				$pcredito = trim($rrow['credito']);
				$tolera   = (100+$rrow['tolera'])/100;
				$socio    = $rrow['socio'];
				$limite   = $rrow['limite']*$tolera;
				$reqant   = 0;

				$cdias = (empty($rrow['formap']))? 0: $rrow['formap'];
				if($dias>0) $cdias = $dias;

				//Manejo de credito variable por anticipo
				if($pcredito=='A'){  // Credito activo
					$limite = 0;
					$mSQL   = "
						SELECT SUM(monto) AS v 
						FROM smov 
						WHERE tipo_doc='AN' AND monto>abonos AND cod_cli=${dbcliente}";
						
					$aant = $this->datasis->dameval($mSQL);
					$aant = floatval($aant);
					if($aant>0){
						$mSQL = "
							SELECT credivar 
							FROM scli 
							WHERE cliente=${dbcliente}";
						$credivar = $this->datasis->dameval($mSQL);
						$credivar = floatval($credivar);
						$pcredito = 'S';
						if($credivar>0 && $credivar<100){
							$limite   = $aant*$credivar/(100-$credivar);
						}
						$reqant   = 100-$credivar;
					}
				}
				//Fin del credito variable por anticipo
			}else{
				$limite   = $cdias  = $tolera = 0;
				$pcredito = 'N';
				$socio    = null;
			}

			//Chequea la cuenta propia
			$mSQL="
				SELECT SUM(monto*(tipo_doc IN ('FC','GI','ND'))) AS debe, SUM(monto*(tipo_doc IN ('NC','AB','AN'))) AS haber 
				FROM smov 
				WHERE cod_cli=${dbcliente}";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$row   = $query->row();
				$saldo = $row->debe-$row->haber;
			}else{
				$saldo = 0;
			}

			// Si considera los pagos no conciliados
			$porpagar = 0;
			$ppag = $this->datasis->traevalor('SFACGECLI','Si considera los pagos no conciliados en gecli (S/N)','SFAC');
			if($ppag == 'S'){
				$cliid    = $this->datasis->dameval('SELECT id         FROM scli WHERE cLiente='.$dbcliente);
				$porpagar = $this->datasis->dameval('SELECT SUM(monto) FROM gecli WHERE status="A" AND cliente='.$cliid);
			}

			if($isnot_div){
				if(($tcredito > ($limite-$saldo+$porpagar) || $cdias<=0 || $pcredito=='N') && !($saldo<0 && abs($saldo)+$limite>=$tcredito)){
					$aa  = 'El cliente no tiene suficiente cr&eacute;dito propio.
					<table width="100%">
						<tr><td>Saldo='.$saldo.'</td><td>Limite='.$limite.'</td><td>Credito: '.$tcredito.'</td></tr>
						<tr><td>Por pagar='.$porpagar.'</td><td>Dias: '.$cdias.'<=0</td><td> pcredito: '.$pcredito.'=="N"</td></tr>';
					$aa .= '<tr><td colspan="3">('.$tcredito.' > '.nformat($limite-$saldo+$porpagar).' ) && !('.$saldo.'<0 && abs('.$saldo.')+'.$limite.'))</td></tr>
					</table>';
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']=$aa;
					//'El cliente no tiene suficiente cr&eacute;dito propio. Sal='.$saldo.'+ Lim='.$limite.'>='.$tcredito.' PP='.$porpagar;
					return false;
				}
			}

			$asaldo=0;
			if ($this->datasis->traevalor('SFACREDITOSOCIO','Tomar en cuenta el credito del grupo','SFAC') == 'S'){
				//Chequea la cuenta de sus asociados (si es responsables de otros clientes)
				$mSQL="SELECT SUM(a.monto*(a.tipo_doc IN ('FC','GI','ND'))) AS debe, SUM(a.monto*(a.tipo_doc IN ('NC','AB','AN'))) AS haber
					FROM smov AS a
					JOIN scli AS b ON a.cod_cli=b.socio
					WHERE b.socio=${dbcliente} AND a.cod_cli<>${dbcliente}";
				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					$row = $query->row();
					$asaldo=$row->debe-$row->haber;
				}

				if($isnot_div){
					if($tcredito > ($limite-$saldo-$asaldo)){
						if(empty($snteu)){  //Solo si no viene de NE
							$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El cliente no tiene suficiente cr&eacute;dito de grupo';
							return false;
						}
					}
				}
			}

			//Chequea el credito de su maestro (si es subordinado)
			$mastersaldo = 0;
			if ($this->datasis->traevalor('SFACREDITOSOCIO','Tomar en cuenta el credito del grupo','SFAC') == 'S'){
				if(!empty($socio) && $isnot_div &&  $cliente!=$socio){
					$dbsocio= $this->db->escape($socio);
					$rrow   = $this->datasis->damerow("SELECT limite,formap,credito,tolera,socio FROM scli WHERE cliente=${dbsocio}");
					if($rrow!=false){
						if(empty($rrow['tolera']))  $rrow['tolera'] =0;
						if(empty($rrow['limite']))  $rrow['limite'] =0;
						if(empty($rrow['credito'])) $rrow['credito']='N';
	
						$mastercdias   = (empty($rrow['formap']))? 0: $rrow['formap'];
						$mastercredito = $rrow['credito'];
						$mastertolera  = (100+$rrow['tolera'])/100;
						$mastersocio   = $rrow['socio'];
						$masterlimite  = $rrow['limite']*$tolera;
					}else{
						$masterlimite = $mastercdias = $mastertolera = 0;
						$mastercredito= 'N';
						$mastersocio  = null;
					}
	
					$mSQL="SELECT SUM(a.monto*(a.tipo_doc IN ('FC','GI','ND'))) AS debe, SUM(a.monto*(a.tipo_doc IN ('NC','AB','AN'))) AS haber
					FROM smov AS a
					JOIN scli AS b ON a.cod_cli=b.socio
					WHERE b.socio=${dbsocio} AND  a.cod_cli<>${dbcliente}";
					$query = $this->db->query($mSQL);
					if ($query->num_rows() > 0){
						$row = $query->row();
						$mastersaldo=$row->debe-$row->haber;
					}else{
						$mastersaldo=0;
					}

					if($tcredito > ($masterlimite-$saldo-$mastersaldo) || $mastercdias<=0 || $mastercredito=='N'){
						if(empty($snteu)){  //Solo si no viene de NE
							$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El fiador del cliente no tiene suficiente saldo';
							return false;
						}
					}
				}
			}
			
			$vence = '';
			if ( !empty($_POST['vence']) ){
				$vence = $_POST['vence'];
			}
			if (empty($vence)){
				$objdate = date_create($fecha);
				$objdate->add(new DateInterval('P'.$cdias.'D'));
				$vence   = date_format($objdate, 'Y-m-d');
			}
			$do->set('vence',$vence);
		}else{
			$vence = $fecha;
			$do->set('vence',$vence);
		}

		if($manual=='S'){
			$cdias = ($dias>0)? $dias: 0;
			$objdate = date_create($fecha);
			$objdate->add(new DateInterval('P'.$cdias.'D'));
			$vence   = date_format($objdate, 'Y-m-d');
			$do->set('vence',$vence);
		}

		$sclitipo=0;
		$rrow    = $this->datasis->damerow('SELECT nombre,rifci,dire11,dire12,zona,tipo FROM scli WHERE cliente='.$dbcliente);
		if($rrow!=false){
			$do->set('nombre',$rrow['nombre']);
			$do->set('direc' ,$rrow['dire11']);
			$do->set('dire1' ,$rrow['dire12']);
			$do->set('zona'  ,$rrow['zona']);
			$sclitipo = intval($rrow['tipo']);
		}

		if($sclitipo==0){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El cliente esta inactivo';
			return false;
		}

		//Fin de las validaciones

		//Marca si la factura viene de otro lado
		$this->snte = (isset($_POST['snte']))? $_POST['snte'] : '';
		if(!empty($this->snte)){
			$do->set('entregable','N');
		}
		if (!empty($snteu)) $do->set('entregable','N');
		
		$do->rm_get('snte');
		if(empty($this->snte) && substr($numero,0,1)=='_'){
			$dbfactura = $this->db->escape($numero);
			$mSQL="SELECT numero FROM snte WHERE factura=${dbfactura}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$arr_snte=array();
				foreach ($query->result() as $row){
					$arr_snte[]=$row->numero;
				}
				$this->snte=implode('-',$arr_snte);
			}
		}
		if ( empty($this->snte) && !empty($snteu)){
			$this->snte = $snteu;
		}

		$this->pfac = (isset($_POST['pfac']))? $_POST['pfac'] : '';
		$do->rm_get('pfac');
		if(empty($this->pfac) && substr($numero,0,1)=='_'){
			$dbfactura=$this->db->escape($numero);
			$mSQL="SELECT numero FROM pfac WHERE factura=${dbfactura}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$arr_pfac=array();
				foreach ($query->result() as $row){
					$arr_pfac[]=$row->numero;
				}
				$this->pfac=implode('-',$arr_pfac);
			}
		}
		//Fin de la marca

		$this->encom = (isset($_POST['encom']))? $_POST['encom'] : '';
		//$do->rm_get('encom');

		//Determina la transaccion
		if($referen=='P'){
			if($action=='U'){
				$transac = $do->get('transac');
			}else{
				$transac = $this->datasis->fprox_numero('ntransap');
			}
		}else{
			$transac = $this->datasis->fprox_numero('ntransa');
			$canatran= intval($this->datasis->dameval("SELECT COUNT(*) AS v FROM sfac WHERE transac='${transac}'"));
			if($canatran>0){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Problemas en el numero de transaccion, solicite soporte';
			}

			if($isnot_div){
				$do->set('referen',($credito>0)? 'C': 'E');
			}else{
				//Puede haber una dif consecuencia del picado de facturas
				$do->set('referen',($credito>0.02)? 'C': 'E');
			}
		}
		$do->set('transac',$transac);
		//Fin de la transaccion

		//Determina el numero de factura
		$prefijo='';
		if($referen=='P'){
			if($action=='U'){
				$numero  = $do->get('numero');
			}else{
				$numero = '_'.$this->datasis->fprox_numero('nsfacp',7);
			}
		}else{
			//Toma si hay un prefijo por la sucursal
			$sucursal=$this->secu->getsucursal();
			if(!empty($sucursal)){
				$dbsucu =$this->db->escape($sucursal);
				$prefijo=trim($this->datasis->dameval("SELECT prefijo FROM sucu WHERE codigo=${dbsucu}"));
				if((preg_match('/^[a-zA-Z0-9]+$/',$prefijo)==0) || (preg_match('/^0+$/',$prefijo)>0)){
					$prefijo='';
				}
			}
			//Fin de la toma de prefijo

			if($tipoa=='F'){
				if($manual!='S'){
					$numero = $this->datasis->fprox_numero('nsfac'.$prefijo);
				}else{
					$numero = 'M'.substr($this->datasis->fprox_numero('nsfacman'),1);
				}
			}else{
				if($manual!='S'){
					$numero = $this->datasis->fprox_numero('nccli'.$prefijo);
				}else{
					$numero = 'M'.substr($this->datasis->fprox_numero('nccliman'),1);
				}
			}
		}
		if($manual!='S' && strlen($prefijo)>0){
			$len=strlen($prefijo);
			for($jj=0;$jj<$len;$jj++){
				$numero[$jj]=$prefijo[$jj];
			}
		}

		if($referen!='P'){
			//$dbmanual = $this->db->escape($manual);
			$dbtipoa  = $this->db->escape($tipoa);
			$dbnnumero= $this->db->escape($numero);
			$csfac    = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE numero=${dbnnumero} AND tipo_doc=${dbtipoa}");
			$csfac    = intval($csfac);

			if($csfac>0){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Error en la numeracion, contacte a soporte';
				return false;
			}
		}
		$do->set('numero' ,$numero);
		//Fin del numero de factura

		$vd      = $do->get('vd');
		$cajero  = $do->get('cajero');
		$almacen = $do->get('almacen');
		$estampa = $do->get('estampa');
		$usuario = $do->get('usuario');
		$hora    = $do->get('hora');

		$soloser=true;
		$iva=$totals=$tpeso=$totalcana=0;
		$cana=$do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			$itcodigo  = $do->get_rel('sitems','codigoa',          $i);
			$itcana    = floatval($do->get_rel('sitems','cana',    $i));
			$itboni    = floatval($do->get_rel('sitems','bonifica',$i));
			$itpreca   = floatval($do->get_rel('sitems','preca',   $i));
			$itiva     = floatval($do->get_rel('sitems','iva',     $i));
			if( $itcana == $itboni ) $itcana = 0;
			$itimporte = $itpreca*$itcana;
			$do->set_rel('sitems','tota'    ,$itimporte,$i);
			$do->set_rel('sitems','mostrado',0,$i);

			$rowval = $this->datasis->damerow('SELECT pond,ROUND(precio4*100/(100+iva),2) AS base4,ROUND(precio3*100/(100+iva),2) AS base3,ROUND(precio2*100/(100+iva),2) AS base2,ROUND(precio1*100/(100+iva),2) AS base1,peso,descrip,premin,precio4,modides,tipo,ultimo FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
			if(empty($rowval)){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Producto no encontrado ('.$itcodigo.') '.$cana;
				continue; //return false;
			}

			if(preg_match('/^[1234]$/',$rowval['premin'])){
				$ind = 'base'.$rowval['premin'];
				$premin = floatval($rowval[$ind]);
			}else{
				$premin = floatval($rowval['base4']);
			}

			if(strlen($rowval['tipo'])>0 && $rowval['tipo'][0]!='S') $soloser=false;

			$totalcana += $itcana;
			$tpeso     += floatval($rowval['peso'])*$itcana;
			$do->set_rel('sitems','costo'  , $rowval['pond']   ,$i);
			$do->set_rel('sitems','ultimo' , $rowval['ultimo'] ,$i);
			$do->set_rel('sitems','pvp'    , $rowval['base1']  ,$i);
			$do->set_rel('sitems','precio4', $rowval['precio4'],$i);
			$do->set_rel('sitems','desca'  , trim($rowval['descrip']),$i);

			$iva    +=$itimporte*($itiva/100);
			$totals +=$itimporte;

			$do->set_rel('sitems','despacha','N'     ,$i);
			$do->set_rel('sitems','numa'    ,$numero ,$i);
			$do->set_rel('sitems','tipoa'   ,$tipoa  ,$i);
			$do->set_rel('sitems','transac' ,$transac,$i);
			$do->set_rel('sitems','fecha'   ,$fecha  ,$i);
			$do->set_rel('sitems','vendedor',$vd     ,$i);
			$do->set_rel('sitems','usuario' ,$usuario,$i);
			$do->set_rel('sitems','estampa' ,$estampa,$i);
			$do->set_rel('sitems','hora'    ,$hora   ,$i);

		}
		$totalg = $totals+$iva-$rebamonto;

		$v_entregaser = $this->datasis->traevalor('SFACENTREGASER','Marca como entregables las facturas con solo servicios (N/s)','SFAC');
		if($soloser && $v_entregaser!='S') $do->set('entregable','N'); //Marca no entregable por se solo de servicio

		$cana=$do->count_rel('sfpa');
		for($i=0;$i<$cana;$i++){
			$sfpatip   = $do->get_rel('sfpa', 'tipo',$i);
			if(!empty($sfpatip)){
				$sfpa_monto= $do->get_rel('sfpa','monto'    ,$i);
				$sfpa_fecha= $do->get_rel('sfpa','fecha'    ,$i);
				if($tipoa=='D'){
					$sfpa_monto *= -1;
				}

				if($sfpatip=='EF'){
					$do->set_rel('sfpa', 'fecha' , $fecha , $i);
				}elseif(empty($sfpa_fecha)){
					$do->set_rel('sfpa', 'fecha' , $fecha , $i);
				}

				$do->set_rel('sfpa','tipo_doc' ,($tipoa=='F')? 'FE':'DE',$i);
				$do->set_rel('sfpa','transac'  ,$transac   ,$i);
				$do->set_rel('sfpa','vendedor' ,$vd        ,$i);
				$do->set_rel('sfpa','cod_cli'  ,$cliente   ,$i);
				$do->set_rel('sfpa','f_factura',$fecha     ,$i);
				$do->set_rel('sfpa','cobrador' ,$cajero    ,$i);
				$do->set_rel('sfpa','numero'   ,$numero    ,$i);
				$do->set_rel('sfpa','almacen'  ,$almacen   ,$i);
				$do->set_rel('sfpa','usuario'  ,$usuario   ,$i);
				$do->set_rel('sfpa','estampa'  ,$estampa   ,$i);
				$do->set_rel('sfpa','hora'     ,$hora      ,$i);
				$do->set_rel('sfpa','monto'    ,$sfpa_monto,$i);
			}else{
				$do->rel_rm('sfpa',$i);
			}
		}

		$inicial = ($credito>0 && $sfpancre>0)? $totalg-$credito : 0;
		$do->set('inicial'  ,($inicial>0)? $inicial : 0);
		$do->set('totals'   ,round($totals   ,2));
		$do->set('totalg'   ,round($totalg   ,2));
		$do->set('iva'      ,round($iva      ,2));
		$do->set('peso'     ,round($tpeso    ,2));
		$do->set('totalcana',round($totalcana,2));
		$do->set('renglones',$do->count_rel('sitems'));
		if ( $iva == 0) $do->set('exento', $totals );

		if(isset($this->_sfacmaestra)){
			$do->set('maestra',$this->_sfacmaestra);
		}else{
			$do->set('maestra',$numero);
		}

		$do->rm_get('treduiva');
		return true;
		
	}

	//******************************************************************
	//
	function _pre_update($do){
		$numero    = $do->get('numero');
		$tipo_doc  = $do->get('tipo_doc');
		$dbid      = $this->db->escape($do->get('id'));
		$referendb = $this->datasis->dameval('SELECT referen FROM sfac WHERE id='.$dbid);

		if($tipo_doc=='F'){
			$dbnumero = $this->db->escape($numero);
			$snte     = $this->datasis->dameval("SELECT TRIM(numero) AS v FROM snte WHERE factura=${dbnumero} LIMIT 1");
			if(strlen($snte)>0){
				$_POST['snte']=$snte;
			}
		}

		if($this->_creanfac){
			//Para hacer el corte por maxlin en las facturas pendientes
			$do->loaded=false;
			$this->rapyd->uri->un_set('modify');
			$this->rapyd->uri->set('create');
			return $this->_pre_insert($do,'I');
		}elseif((substr($numero,0,1)=='_' && $referendb=='P')){
			$this->_prefac = $numero;
			return $this->_pre_insert($do,'U');
		}else{
			$do->error_message_ar['pre_upd']='No se pueden modificar facturas guardadas';
			return false;
		}
	}

	function _pre_delete($do){
		$tipo_doc = $do->get('tipo_doc');
		$numero   = $do->get('numero');
		$transac  = $do->get('transac');
		$referen  = $do->get('referen');
		$sprv     = $do->get('sprv');
		$cod_cli  = $do->get('cod_cli');
		$maestra  = $do->get('maestra');
		$manual   = $do->get('manual');
		$snteu    = $do->get('snteu');

		//Pasa si es una prefactura
		if($numero[0]=='_' && ($tipo_doc=='F' || $tipo_doc=='D') && $referen=='P'){
			return true;
		}

		if($manual=='S' && $tipo_doc=='X'){
			return true;
		}

		$doc        = ($tipo_doc=='D')? 'Devolucion' : 'Factura' ;
		$renglones  = $do->count_rel('sitems');
		$totalcana  = $do->get('totalcana');
		$totneto    = $do->get('totalg');
		$vd         = $do->get('vd');

		$fecha      = $do->get('fecha');
		$referen    = $do->get('referen');
		$cajero     = $do->get('cajero');
		$mandatario = $do->get('mandatario');
		$inicial    = floatval($do->get('inicial'));

		$dbtransac    = $this->db->escape($transac);
		$dbtipo_doc   = $this->db->escape($tipo_doc);
		$dbnumero     = $this->db->escape($numero);
		$dbfecha      = $this->db->escape($fecha);
		$dbcod_cli    = $this->db->escape($cod_cli);
		$dbmaestra    = $this->db->escape($maestra);
		$dbmandatario = $this->db->escape($mandatario);
		$hoy          = date('Y-m-d');

		$cpago = $this->input->post('cpago');
		if($fecha!=$hoy || $cpago===false || $tipo_doc!='F'){
			$cpago = 'N';
		}

		if($tipo_doc=='X'){
			$do->error_message_ar['pre_del']='El documento ya esta anulada.';
			return false;
		}

		if($tipo_doc=='F'){
			$mSQL="SELECT COUNT(*) AS a FROM sfac WHERE tipo_doc='D' AND factura=${dbnumero}";
			$cana=intval($this->datasis->dameval($mSQL));
			if($cana>0){
				$do->error_message_ar['pre_del']='No se puede anular la factura por tener devoluciones.';
				return false;
			}
		}

		if($this->db->table_exists('costosprece')){
			$ifecha = intval(substr(preg_replace('/[^0-9]+/','',trim($fecha)),0,8));
			$cpkar  = $this->datasis->dameval("SELECT COALESCE(MAX(fecha),0) AS v FROM costos WHERE contado=0 AND origen='CP'");
			$icpkar = intval(substr(preg_replace('/[^0-9]+/','',trim($cpkar)),0,8));
			if($icpkar>$ifecha){
				$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede anular un movimiento posterior al ultimo control del kardex';
				return false;
			}
		}

		$mSQL="SELECT COUNT(*) AS a FROM itrivc AS a JOIN rivc AS b ON a.idrivc=b.id WHERE b.anulado='N' AND a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero}";
		$cana=intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_del']='No se puede anular la factura por tener retenciones de iva aplicadas.';
			return false;
		}

		$mSQL="SELECT COUNT(*) AS a FROM itretc AS a JOIN retc AS b ON a.idretc=b.id WHERE b.anulado='N' AND a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero}";
		$cana=intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_del']='No se puede anular la factura por tener retenciones de ISLR aplicadas.';
			return false;
		}

		$mSQL ="SELECT abonos FROM smov WHERE numero=${dbnumero} AND fecha=${dbfecha} AND transac=${dbtransac}";
		$abono=floatval($this->datasis->dameval($mSQL));
		if( $abono-$inicial > 0 ){
			if( $tipo_doc=='F' ){
				$do->error_message_ar['pre_del']='No se puede anular el documento por tener abonos. (1)';
				return false;
			}
		}

		if($fecha != $hoy){
			if($referen!='C'){
				if(!$this->secu->essuper()){
					$do->error_message_ar['pre_del']='No se puede anular documentos de dias pasados.';
					return false;
				}
			}elseif($inicial>0 || $abono>0){
				if( $tipo_doc=='F' ){
					$do->error_message_ar['pre_del']='No se puede anular el documento por tener abonos. (2)';
					return false;
				}
			}
		}

		$sotin=false;
		if($tipo_doc=='F'){
			$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE tipo_doc='D' AND factura=${dbnumero}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana>0){
				$do->error_message_ar['pre_del'] = 'No se puede anular una factura con devolucion.';
				return false;
			}
		}elseif($tipo_doc=='T'){
			$mSQL ="SELECT abonos FROM smov WHERE cod_cli=${dbmandatario} AND fecha=${dbfecha} AND transac=${dbtransac} AND tipo_doc='ND'";
			$abono=floatval($this->datasis->dameval($mSQL));
			if($abono>0){
				$do->error_message_ar['pre_del']='No se puede anular el documento por tener abonos al mandatario.';
				return false;
			}
		}elseif($tipo_doc=='D'){
			$factura   = $do->get('factura');
			$dbfactura = $this->db->escape($factura);
			$mSQL  = "SELECT numero FROM otin WHERE afecta=${dbfactura} AND transac=${dbtransac} AND tipo_doc='ND'";
			$ndnum = trim($this->datasis->dameval($mSQL));
			if(!empty($ndnum)){
				$dbndnum = $this->db->escape($ndnum);
				$mSQL="SELECT abonos FROM smov WHERE tipo_doc='ND' AND numero=${dbndnum} AND fecha=${dbfecha} AND cod_cli=${dbcod_cli}";
				$abono=floatval($this->datasis->dameval($mSQL));
				if($abono>0){
					$do->error_message_ar['pre_del']='La ND asociada a la devolucion ya esta abonada.';
					return false;
				}else{
					$sotin=true;
				}
			}
		}

		$tercero=false;
		if(!empty($sprv)){
			$dbsprv= $this->db->escape($sprv);
			$mSQL  = "SELECT abonos FROM sprm WHERE cod_prv=${dbsprv} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$abono = floatval($this->datasis->dameval($mSQL));
			if($abono>0){
				$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener una cuenta a terceros abonada.';
				return false;
			}
			$tercero=true;
		}

		//Revisa que no tenga retenciones de iva aplicada
		$mSQL = "SELECT COUNT(*) AS cana FROM itrivc AS a JOIN rivc AS b ON a.idrivc=b.id WHERE a.numero=${dbnumero} AND a.tipo_doc=${dbtipo_doc} AND anulado='N'";
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener una retencion de iva asociada.';
			return false;
		}

		//Revisa que no tenga retenciones de islr aplicadas
		$mSQL = "SELECT COUNT(*) AS cana FROM itretc AS a JOIN retc AS b ON a.idretc=b.id WHERE a.numero=${dbnumero} AND a.tipo_doc=${dbtipo_doc} AND anulado='N'";
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener una retencion de islr asociada.';
			return false;
		}

		//Revisa si retencion pendiente aplicada
		if($tipo_doc=='F'){
			$mSQL = "SELECT COUNT(*) AS cana FROM smov AS a  WHERE a.num_ref=${dbmaestra} AND a.tipo_doc='ND' AND fecha=${dbfecha} AND tipo_ref IN ('RP','RI') AND cod_cli=${dbcod_cli}";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);
			if($cana>0){
				$mSQL = "SELECT a.abonos FROM smov AS a  WHERE a.num_ref=${dbmaestra} AND a.tipo_doc='ND' AND fecha=${dbfecha} AND tipo_ref IN ('RP','RI') AND cod_cli=${dbcod_cli}";
				$abns = $this->datasis->dameval($mSQL);
				$abns = intval($saldo);
				if($abns>0){
					$do->error_message_ar['pre_del'] = 'El documento tiene una retencion pendiente abonada.';
					return false;
				}
			}
		}

		$cana=$do->count_rel('sfpa');
		for($i=0;$i<$cana;$i++){
			$sfpa_tipo = $do->get_rel('sfpa','tipo',$i);
			if($sfpa_tipo=='FD'){
				$do->error_message_ar['pre_del'] = 'No puede anular una factura que fue dividida.';
				return false;
			}
		}


		if(!$this->secu->essuper()){
			$mSQL="SELECT COUNT(*) AS cana
				FROM stra   AS a
				JOIN itstra AS b ON a.numero=b.numero
				JOIN sitems AS c ON b.codigo=c.codigoa AND c.numa=${dbnumero}
				WHERE a.envia='INFI' AND a.fecha>${dbfecha}";
			$invfis=intval($this->datasis->dameval($mSQL));
			if($invfis>0){
				$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener un inventario físico intercalado, debe realizar la operación inversa.';
				return false;
			}
		}

		//Chequea si viene de una SNTE
		$vsnte=false;
		if($tipo_doc=='F'){
			$mSQL  = "SELECT COUNT(*) FROM snte WHERE factura=${dbmaestra} AND tipo<>'A'";
			$ccana = intval($this->datasis->dameval($mSQL));
			if($ccana>0){
				$vsnte=true;
				//Revisa si es dividida
				$divi = $this->datasis->dameval("SELECT COUNT(*) AS v FROM sfac WHERE maestra=${dbmaestra} AND tipo_doc='F'");
				$divi = intval($divi);
				if($divi>1){
					$do->error_message_ar['pre_del'] = 'Factura dividida proveniente de una nota de entrega, no puede anularla, solo devolverla.';
					return false;
				}
			}
		}
		// Si viene por factura parcial tampoco toca inventario
		if(!empty($snteu)) $vsnte = true;
		
		//Fin chequeo SNTE

		//Descuento del inventario
		$quita   = $this->datasis->traevalor('SFACARGAINV','Carga Inventario al facturar','SFAC');
		$factor=($tipo_doc=='F' || $tipo_doc=='T')? 1:-1;
		$almacen=$do->get('almacen');
		$dbalma = $this->db->escape($almacen);
		$cana=$do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			$itcontrato= trim($do->get_rel('sitems','contrato',$i));
			$itcana    = $do->get_rel('sitems','cana',$i);
			$itcodigoa = $do->get_rel('sitems','codigoa',$i);
			$dbcodigoa = $this->db->escape($itcodigoa);
			if($quita!='N' && !$vsnte){
				$this->datasis->sinvcarga($itcodigoa, $almacen, $factor*$itcana);
			}

			//Revisa si viene de un contrato
			if(!empty($itcontrato)){
				$dbcontrato= $this->db->escape($itcontrato);
				$contcana  = floatval($this->datasis->dameval("SELECT cantidad FROM sclicont WHERE numero=${dbcontrato}"));
				if($contcana<=0) $contcana = 1;

				$itupago   =  $do->get_rel('sitems','upago',$i);
				$dbitupago = $this->db->escape($itupago);
				$arr_upago = explode('-',$itupago);
				$mk_upago  = mktime(0, 0, 0, intval($arr_upago[1])-ceil($itcana/$contcana), 1, $arr_upago[0]);
				$upago     = date('Ymd',$mk_upago);
				$ban = $this->db->simple_query("UPDATE sclicont SET upago=${upago} WHERE numero=${dbcontrato} AND upago=${dbitupago}");
			}
			//Fin del contrato
		}

		if($tipo_doc=='D'){
			//Toma si hay un prefijo por la sucursal
			$sucursal=$this->secu->getsucursal();
			if(!empty($sucursal)){
				$dbsucu =$this->db->escape($sucursal);
				$prefijo=trim($this->datasis->dameval("SELECT prefijo FROM sucu WHERE codigo=${dbsucu}"));
				if((preg_match('/^[a-zA-Z0-9]+$/',$prefijo)==0) || (preg_match('/^0+$/',$prefijo)>0)){
					$prefijo='';
				}
			}else{
				$prefijo = '';
			}
			//Fin de la toma de prefijo

			$dbnnumero= $this->db->escape('N'.$prefijo.substr($numero,1+strlen($prefijo)));

			//Deshace las aplicaciones del efecto a eliminar
			$mSQL = "SELECT tipo_doc,numero,numccli,tipoccli,monto,abono,cod_cli,fecha FROM itccli WHERE transac=${dbtransac}";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$it_tipo_doc= $this->db->escape($row->tipo_doc);
				$it_cod_cli = $this->db->escape($row->cod_cli);
				$it_numero  = $this->db->escape($row->numero);
				$it_fecha   = $this->db->escape($row->fecha);
				$it_abono   = floatval($row->abono);

				$mSQL="UPDATE smov SET abonos=abonos-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac'); }
			}
			//Fin

			$mSQL="DELETE FROM itccli WHERE transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

		}else if($tipo_doc=='T'){
			$dbnnumero= $this->db->escape('T'.substr($numero,1));
			$mSQL="DELETE FROM smov WHERE cod_cli=${dbmandatario} AND transac=${dbtransac} AND tipo_doc='ND'";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

		}else{
			$dbnnumero= $dbnumero;
		}

		if($tercero){
			$mSQL ="DELETE FROM sprm WHERE cod_prv=${dbsprv} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }
		}

		if($sotin){
			$mSQL ="DELETE FROM smov WHERE tipo_doc='ND' AND numero=${dbndnum} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

			$mSQL ="DELETE FROM otin WHERE tipo_doc='ND' AND numero=${dbndnum} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

			$mSQL ="DELETE FROM itotin WHERE tipo_doc='ND' AND numero=${dbndnum} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }
		}

		$mSQL ="DELETE FROM smov WHERE numero=${dbnumero} AND fecha=${dbfecha} AND transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sfac'); }

		$mSQL ="UPDATE pigtf set tipo_doc ='X' WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sfac'); }

		if($cpago=='S'){
			$mSQL = "SELECT
				a.cod_cli, b.nombre, b.dire11,b.dire12, SUM(a.monto) AS monto, a.vendedor,a.usuario
			FROM sfpa AS a
			JOIN scli AS b ON a.cod_cli=b.cliente
			WHERE a.numero=${dbnumero} AND a.tipo_doc='FE' AND a.transac=${dbtransac}";
			$anrow = $this->datasis->damerow($mSQL);
			if(!empty($anrow)){
				$nnumero    = $this->datasis->fprox_numero('nancli');
				$ntransac   = $this->datasis->fprox_numero('ntransa');
				$dbnnumero  = $this->db->escape($nnumero);
				$dbntransac = $this->db->escape($ntransac);

				$anrow['depto']    = $this->datasis->dameval("SELECT depto FROM dpto WHERE tipo='G' AND descrip LIKE '%VENTA%' LIMIT 1");
				$anrow['hora']     = $do->get('hora');
				$anrow['sucursal'] = $do->get('sucursal');
				$anrow['numero']   = $nnumero;
				$anrow['transac']  = $ntransac;
				$anrow['ningreso'] = $this->datasis->fprox_numero('ningreso');
				$anrow['observa1'] = "ANTICIPO POR ANULACION DE FACTURA ${numero}";
				$anrow['usuario']  = $anrow['usuario'];
				$anrow['fecha']    = $anrow['vence'] = $anrow['estampa'] =  $do->get('estampa');
				$anrow['impuesto'] = $anrow['abonos']    = $anrow['ppago']  = 0;
				$anrow['reten']    = $anrow['cambio']    = $anrow['mora']   = 0;
				$anrow['reteiva']  = $anrow['montasa']   = $anrow['reduiva']= 0;
				$anrow['monredu']  = $anrow['monadic']   = $anrow['tasa']   = 0;
				$anrow['reducida'] = $anrow['sobretasa'] = $anrow['exento'] = 0;
				$anrow['rebamonto'] =  0;

				$mSQL = $this->db->insert_string('smov', $anrow);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac'); }

				$mSQL = "UPDATE sfpa SET
					transac  = ${dbntransac},
					numero   = ${dbnnumero},
					tipo_doc = 'AN'
				WHERE numero=${dbnumero} AND tipo_doc='FE' AND transac=${dbtransac}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac'); }
			}

		}else{
			$mSQL="DELETE FROM sfpa WHERE transac=${dbtransac} AND numero=${dbnumero}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }
		}

		$idreparto = intval($do->get('reparto'));
		if($idreparto>0){
			$this->_valoresreparto($idreparto);
		}

		$mSQL="UPDATE sfac SET tipo_doc='X', numero=${dbnnumero}, reparto=0, snteu='' WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
		$ban=$this->db->simple_query($mSQL);

		if($ban==false){ 
			memowrite($mSQL,'sfac'); 
		} else { 
			$this->devlotes2($dbnnumero); 
		}

		$mSQL="UPDATE sitems SET tipoa='X', numa=${dbnnumero} WHERE tipoa=${dbtipo_doc} AND numa=${dbnumero}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sfac'); }

		if($vsnte){
			$mSQL="UPDATE snte SET factura='' WHERE factura=${dbmaestra} AND tipo!='A'";
			$ban = $this->db->simple_query($mSQL);
			// Quita las parciales de sfac campo snte
		}

		$id = $do->get('id');
		logusu('sfac',"${doc} ${tipo_doc}${numero} ANULADO, Subtotal: ${totneto}, Renglones: ${renglones}, Articulos: ${totalcana}, Cliente: ${cod_cli}, Vend: ${vd}, Referen: ${referen}, Transac: ${transac} id: ${id}");

		if($tipo_doc=='D'){
			$do->error_message_ar['pre_del']='Devolucion '.$numero.' anulada';
		}else{
			$do->error_message_ar['pre_del']='Factura '.$numero.' anulada';
		}

		$upago   = trim($do->get('upago'));
		$cliente = trim($do->get('cod_cli'));
		if(!empty($upago)){
			$dbcliente = $this->db->escape($cliente);
			$dbupago   = $this->db->escape($upago);
			$mSQL = "UPDATE scli SET upago=${dbupago} WHERE cliente=${dbcliente}";
			$this->db->simple_query($mSQL);
		}

		//Chequea si es una venta vehicular
		if($this->db->table_exists('sinvehiculo') && $tipo_doc=='F'){
			$id=$do->get('id');
			$this->db->simple_query("UPDATE sinvehiculo SET id_sfac=NULL WHERE id_sfac=${id}");
		}

		//Si tiene tickets asociados
		if($this->db->table_exists('ticketitcli') && $tipo_doc=='F'){
			$dbcliente = $this->db->escape($cliente);
			$sql = "UPDATE ticketitcli SET estado='A', factura='' WHERE estado='F' AND factura=${dbmaestra} AND cliente=${dbcliente}";
			$ban = $this->db->simple_query($sql);
		}

		//Revisa si debe reversar un pedido
		$query=$this->db->query("SELECT numero FROM pfac WHERE factura=${dbmaestra}");
		if($query->num_rows()>0){
			$ent_saldos=array();
			$cana = $do->count_rel('sitems');
			for($i=0;$i<$cana;$i++){
				$itcana    = floatval($do->get_rel('sitems','cana',$i));
				$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));

				if(!isset($ent_saldos[$itcodigoa])){
					$ent_saldos[$itcodigoa] = $itcana;
				}else{
					$ent_saldos[$itcodigoa]+= $itcana;
				}
			}

			foreach($query->result() as $itrow){
				$pfac  = $itrow->numero;
				$dbpfac= $this->db->escape($pfac);

				//Descuenta lo entregado
				$cana = $do->count_rel('sitems');
				for($i=0;$i<$cana;$i++){
					$itcana    = floatval($do->get_rel('sitems','cana',$i));
					$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));

					if(isset($ent_saldos[$itcodigoa])){
						$dbcodigoa = $this->db->escape($itcodigoa);

						$qq=$this->db->query("SELECT entregado,id FROM itpfac WHERE numa=${dbpfac} AND codigoa=${dbcodigoa} AND entregado>0");
						foreach($qq->result_array() as $drow){
							$drow['entregado'] = floatval($drow['entregado']);
							if($drow['entregado']< 0) $drow['entregado']=0;

							$itent = 0;
							if($drow['entregado']-$ent_saldos[$itcodigoa] >= 0){
								$itent = floatval($ent_saldos[$itcodigoa]);
							}else{
								$itent = floatval($drow['entregado']);
							}
							$ent_saldos[$itcodigoa] = $ent_saldos[$itcodigoa]-$itent;
							$itid = intval($drow['id']);
							$sql  = "UPDATE itpfac SET entregado=IF(COALESCE(entregado,0)-${itent}>0,COALESCE(entregado,0)-${itent},0) WHERE id=${itid}";
							$ban  = $this->db->simple_query($sql);
							if($ban==false){ memowrite($sql,'sfac'); $error++;}
						}
					}
				}

				//Cierra o deja el pedido en backorder
				$factura = '';
				$pfacresta = intval($this->datasis->dameval("SELECT SUM(a.entregado>0) AS saldo FROM itpfac AS a JOIN sinv AS b ON a.codigoa=b.codigo WHERE a.numa=${dbpfac} AND b.activo='S'"));
				if($pfacresta>0){
					$pfacstatus= 'B';
					$factura   = $maestra;
				}else{
					$pfacstatus='P';
				}
				$this->db->where('numero', $pfac);
				$this->db->update('pfac', array('factura' => $factura,'status' => $pfacstatus));
			}
		}
		//Fin del reverso pedido

		return false;
	}


	function _pre_delete1($do){
		$tipo_doc = $do->get('tipo_doc');
		$numero   = $do->get('numero');
		$transac  = $do->get('transac');
		$referen  = $do->get('referen');
		$sprv     = $do->get('sprv');
		$cod_cli  = $do->get('cod_cli');
		$maestra  = $do->get('maestra');
		$manual   = $do->get('manual');

		//Pasa si es una prefactura
		if($numero[0]=='_' && ($tipo_doc=='F' || $tipo_doc=='D') && $referen=='P'){
			return true;
		}

		if($manual=='S' && $tipo_doc=='X'){
			return true;
		}

		$doc       = ($tipo_doc=='D')? 'Devolucion' : 'Factura' ;
		$renglones = $do->count_rel('sitems');
		$totalcana = $do->get('totalcana');
		$totneto   = $do->get('totalg');
		$vd        = $do->get('vd');

		$fecha     = $do->get('fecha');
		$referen   = $do->get('referen');
		$cajero    = $do->get('cajero');
		$mandatario= $do->get('mandatario');
		$inicial   = floatval($do->get('inicial'));

		$dbtransac   = $this->db->escape($transac);
		$dbtipo_doc  = $this->db->escape($tipo_doc);
		$dbnumero    = $this->db->escape($numero);
		$dbfecha     = $this->db->escape($fecha);
		$dbcod_cli   = $this->db->escape($cod_cli);
		$dbmaestra   = $this->db->escape($maestra);
		$dbmandatario= $this->db->escape($mandatario);
		$hoy         = date('Y-m-d');

		$cpago = $this->input->post('cpago');
		if($fecha!=$hoy || $cpago===false || $tipo_doc!='F'){
			$cpago = 'N';
		}

		if($tipo_doc=='X'){
			$do->error_message_ar['pre_del']='El documento ya esta anulada.';
			return false;
		}

		if($tipo_doc=='F'){
			$mSQL="SELECT COUNT(*) AS a FROM sfac WHERE tipo_doc='D' AND factura=${dbnumero}";
			$cana=intval($this->datasis->dameval($mSQL));
			if($cana>0){
				$do->error_message_ar['pre_del']='No se puede anular la factura por tener devoluciones.';
				return false;
			}
		}

		if($this->db->table_exists('costosprece')){
			$ifecha = intval(substr(preg_replace('/[^0-9]+/','',trim($fecha)),0,8));
			$cpkar  = $this->datasis->dameval("SELECT COALESCE(MAX(fecha),0) AS v FROM costos WHERE contado=0 AND origen='CP'");
			$icpkar = intval(substr(preg_replace('/[^0-9]+/','',trim($cpkar)),0,8));
			if($icpkar>$ifecha){
				$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede anular un movimiento posterior al ultimo control del kardex';
				return false;
			}
		}

		$mSQL="SELECT COUNT(*) AS a FROM itrivc AS a JOIN rivc AS b ON a.idrivc=b.id WHERE b.anulado='N' AND a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero}";
		$cana=intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_del']='No se puede anular la factura por tener retenciones de iva aplicadas.';
			return false;
		}

		$mSQL="SELECT COUNT(*) AS a FROM itretc AS a JOIN retc AS b ON a.idretc=b.id WHERE b.anulado='N' AND a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero}";
		$cana=intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_del']='No se puede anular la factura por tener retenciones de ISLR aplicadas.';
			return false;
		}

		$mSQL ="SELECT abonos FROM smov WHERE numero=${dbnumero} AND fecha=${dbfecha} AND transac=${dbtransac}";
		$abono=floatval($this->datasis->dameval($mSQL));
		if( $abono-$inicial > 0 ){
			if( $tipo_doc=='F' ){
				$do->error_message_ar['pre_del']='No se puede anular el documento por tener abonos. (1)';
				return false;
			}
		}

		if($fecha != $hoy){
			if($referen!='C'){
				if(!$this->secu->essuper()){
					$do->error_message_ar['pre_del']='No se puede anular documentos de dias pasados.';
					return false;
				}
			}elseif($inicial>0 || $abono>0){
				if( $tipo_doc=='F' ){
					$do->error_message_ar['pre_del']='No se puede anular el documento por tener abonos. (2)';
					return false;
				}
			}
		}

		$sotin=false;
		if($tipo_doc=='F'){
			$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE tipo_doc='D' AND factura=${dbnumero}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana>0){
				$do->error_message_ar['pre_del'] = 'No se puede anular una factura con devolucion.';
				return false;
			}
		}elseif($tipo_doc=='T'){
			$mSQL ="SELECT abonos FROM smov WHERE cod_cli=${dbmandatario} AND fecha=${dbfecha} AND transac=${dbtransac} AND tipo_doc='ND'";
			$abono=floatval($this->datasis->dameval($mSQL));
			if($abono>0){
				$do->error_message_ar['pre_del']='No se puede anular el documento por tener abonos al mandatario.';
				return false;
			}
		}elseif($tipo_doc=='D'){
			$factura   = $do->get('factura');
			$dbfactura = $this->db->escape($factura);
			$mSQL  = "SELECT numero FROM otin WHERE afecta=${dbfactura} AND transac=${dbtransac} AND tipo_doc='ND'";
			$ndnum = trim($this->datasis->dameval($mSQL));
			if(!empty($ndnum)){
				$dbndnum = $this->db->escape($ndnum);
				$mSQL="SELECT abonos FROM smov WHERE tipo_doc='ND' AND numero=${dbndnum} AND fecha=${dbfecha} AND cod_cli=${dbcod_cli}";
				$abono=floatval($this->datasis->dameval($mSQL));
				if($abono>0){
					$do->error_message_ar['pre_del']='La ND asociada a la devolucion ya esta abonada.';
					return false;
				}else{
					$sotin=true;
				}
			}
		}

		$tercero=false;
		if(!empty($sprv)){
			$dbsprv= $this->db->escape($sprv);
			$mSQL  = "SELECT abonos FROM sprm WHERE cod_prv=${dbsprv} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$abono = floatval($this->datasis->dameval($mSQL));
			if($abono>0){
				$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener una cuenta a terceros abonada.';
				return false;
			}
			$tercero=true;
		}

		//Revisa que no tenga retenciones de iva aplicada
		$mSQL = "SELECT COUNT(*) AS cana FROM itrivc AS a JOIN rivc AS b ON a.idrivc=b.id WHERE a.numero=${dbnumero} AND a.tipo_doc=${dbtipo_doc} AND anulado='N'";
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener una retencion de iva asociada.';
			return false;
		}

		//Revisa que no tenga retenciones de islr aplicadas
		$mSQL = "SELECT COUNT(*) AS cana FROM itretc AS a JOIN retc AS b ON a.idretc=b.id WHERE a.numero=${dbnumero} AND a.tipo_doc=${dbtipo_doc} AND anulado='N'";
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener una retencion de islr asociada.';
			return false;
		}

		//Revisa si retencion pendiente aplicada
		if($tipo_doc=='F'){
			$mSQL = "SELECT COUNT(*) AS cana FROM smov AS a  WHERE a.num_ref=${dbmaestra} AND a.tipo_doc='ND' AND fecha=${dbfecha} AND tipo_ref IN ('RP','RI') AND cod_cli=${dbcod_cli}";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);
			if($cana>0){
				$mSQL = "SELECT a.abonos FROM smov AS a  WHERE a.num_ref=${dbmaestra} AND a.tipo_doc='ND' AND fecha=${dbfecha} AND tipo_ref IN ('RP','RI') AND cod_cli=${dbcod_cli}";
				$abns = $this->datasis->dameval($mSQL);
				$abns = intval($saldo);
				if($abns>0){
					$do->error_message_ar['pre_del'] = 'El documento tiene una retencion pendiente abonada.';
					return false;
				}
			}
		}

		$cana=$do->count_rel('sfpa');
		for($i=0;$i<$cana;$i++){
			$sfpa_tipo = $do->get_rel('sfpa','tipo',$i);
			if($sfpa_tipo=='FD'){
				$do->error_message_ar['pre_del'] = 'No puede anular una factura que fue dividida.';
				return false;
			}
		}


		if(!$this->secu->essuper()){
			$mSQL="SELECT COUNT(*) AS cana
				FROM stra   AS a
				JOIN itstra AS b ON a.numero=b.numero
				JOIN sitems AS c ON b.codigo=c.codigoa AND c.numa=${dbnumero}
				WHERE a.envia='INFI' AND a.fecha>${dbfecha}";
			$invfis=intval($this->datasis->dameval($mSQL));
			if($invfis>0){
				$do->error_message_ar['pre_del'] = 'No se puede anular el documento por tener un inventario físico intercalado, debe realizar la operación inversa.';
				return false;
			}
		}

		//Chequea si viene de una SNTE
		$vsnte=false;
		if($tipo_doc=='F'){
			$mSQL  = "SELECT COUNT(*) FROM snte WHERE factura=${dbmaestra} AND tipo<>'A'";
			$ccana = intval($this->datasis->dameval($mSQL));
			if($ccana>0){
				$vsnte=true;

				//Revisa si es dividida
				$divi = $this->datasis->dameval("SELECT COUNT(*) AS v FROM sfac WHERE maestra=${dbmaestra} AND tipo_doc='F'");
				$divi = intval($divi);
				if($divi>1){
					$do->error_message_ar['pre_del'] = 'Factura dividida proveniente de una nota de entrega, no puede anularla, solo devolverla.';
					return false;
				}

			}
		}
		//Fin chequeo SNTE

		//Descuento del inventario
		$quita   = $this->datasis->traevalor('SFACARGAINV','Carga Inventario al facturar','SFAC');
		$factor=($tipo_doc=='F' || $tipo_doc=='T')? 1:-1;
		$almacen=$do->get('almacen');
		$dbalma = $this->db->escape($almacen);
		$cana=$do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			$itcontrato= trim($do->get_rel('sitems','contrato',$i));
			$itcana    = $do->get_rel('sitems','cana',$i);
			$itcodigoa = $do->get_rel('sitems','codigoa',$i);
			$dbcodigoa = $this->db->escape($itcodigoa);
			if($quita!='N' && !$vsnte){
				$this->datasis->sinvcarga($itcodigoa, $almacen, $factor*$itcana);
			}

			//Revisa si viene de un contrato
			if(!empty($itcontrato)){
				$dbcontrato= $this->db->escape($itcontrato);
				$contcana  = floatval($this->datasis->dameval("SELECT cantidad FROM sclicont WHERE numero=${dbcontrato}"));
				if($contcana<=0) $contcana = 1;

				$itupago   =  $do->get_rel('sitems','upago',$i);
				$dbitupago = $this->db->escape($itupago);
				$arr_upago = explode('-',$itupago);
				$mk_upago  = mktime(0, 0, 0, intval($arr_upago[1])-ceil($itcana/$contcana), 1, $arr_upago[0]);
				$upago     = date('Ymd',$mk_upago);
				$ban = $this->db->simple_query("UPDATE sclicont SET upago=${upago} WHERE numero=${dbcontrato} AND upago=${dbitupago}");
			}
			//Fin del contrato
		}

		if($tipo_doc=='D'){
			//Toma si hay un prefijo por la sucursal
			$sucursal=$this->secu->getsucursal();
			if(!empty($sucursal)){
				$dbsucu =$this->db->escape($sucursal);
				$prefijo=trim($this->datasis->dameval("SELECT prefijo FROM sucu WHERE codigo=${dbsucu}"));
				if((preg_match('/^[a-zA-Z0-9]+$/',$prefijo)==0) || (preg_match('/^0+$/',$prefijo)>0)){
					$prefijo='';
				}
			}else{
				$prefijo = '';
			}
			//Fin de la toma de prefijo

			$dbnnumero= $this->db->escape('N'.$prefijo.substr($numero,1+strlen($prefijo)));

			//Deshace las aplicaciones del efecto a eliminar
			$mSQL = "SELECT tipo_doc,numero,numccli,tipoccli,monto,abono,cod_cli,fecha FROM itccli WHERE transac=${dbtransac}";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$it_tipo_doc= $this->db->escape($row->tipo_doc);
				$it_cod_cli = $this->db->escape($row->cod_cli);
				$it_numero  = $this->db->escape($row->numero);
				$it_fecha   = $this->db->escape($row->fecha);
				$it_abono   = floatval($row->abono);

				$mSQL="UPDATE smov SET abonos=abonos-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac'); }
			}
			//Fin

			$mSQL="DELETE FROM itccli WHERE transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

		}else if($tipo_doc=='T'){
			$dbnnumero= $this->db->escape('T'.substr($numero,1));
			$mSQL="DELETE FROM smov WHERE cod_cli=${dbmandatario} AND transac=${dbtransac} AND tipo_doc='ND'";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

		}else{
			$dbnnumero= $dbnumero;
		}

		if($tercero){
			$mSQL ="DELETE FROM sprm WHERE cod_prv=${dbsprv} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }
		}

		if($sotin){
			$mSQL ="DELETE FROM smov WHERE tipo_doc='ND' AND numero=${dbndnum} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

			$mSQL ="DELETE FROM otin WHERE tipo_doc='ND' AND numero=${dbndnum} AND fecha=${dbfecha} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }

			$mSQL ="DELETE FROM itotin WHERE tipo_doc='ND' AND numero=${dbndnum} AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }
		}

		$mSQL ="DELETE FROM smov WHERE numero=${dbnumero} AND fecha=${dbfecha} AND transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sfac'); }

		if($cpago=='S'){
			$mSQL = "SELECT
				a.cod_cli, b.nombre, b.dire11,b.dire12, SUM(a.monto) AS monto, a.vendedor,a.usuario
			FROM sfpa AS a
			JOIN scli AS b ON a.cod_cli=b.cliente
			WHERE a.numero=${dbnumero} AND a.tipo_doc='FE' AND a.transac=${dbtransac}";
			$anrow = $this->datasis->damerow($mSQL);
			if(!empty($anrow)){
				$nnumero    = $this->datasis->fprox_numero('nancli');
				$ntransac   = $this->datasis->fprox_numero('ntransa');
				$dbnnumero  = $this->db->escape($nnumero);
				$dbntransac = $this->db->escape($ntransac);

				$anrow['depto']    = $this->datasis->dameval("SELECT depto FROM dpto WHERE tipo='G' AND descrip LIKE '%VENTA%' LIMIT 1");
				$anrow['hora']     = $do->get('hora');
				$anrow['sucursal'] = $do->get('sucursal');
				$anrow['numero']   = $nnumero;
				$anrow['transac']  = $ntransac;
				$anrow['ningreso'] = $this->datasis->fprox_numero('ningreso');
				$anrow['observa1'] = "ANTICIPO POR ANULACION DE FACTURA ${numero}";
				$anrow['usuario']  = $anrow['usuario'];
				$anrow['fecha']    = $anrow['vence'] = $anrow['estampa'] =  $do->get('estampa');
				$anrow['impuesto'] = $anrow['abonos']    = $anrow['ppago']  = 0;
				$anrow['reten']    = $anrow['cambio']    = $anrow['mora']   = 0;
				$anrow['reteiva']  = $anrow['montasa']   = $anrow['reduiva']= 0;
				$anrow['monredu']  = $anrow['monadic']   = $anrow['tasa']   = 0;
				$anrow['reducida'] = $anrow['sobretasa'] = $anrow['exento'] = 0;
				$anrow['rebamonto'] =  0;

				$mSQL = $this->db->insert_string('smov', $anrow);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac'); }

				$mSQL = "UPDATE sfpa SET
					transac  = ${dbntransac},
					numero   = ${dbnnumero},
					tipo_doc = 'AN'
				WHERE numero=${dbnumero} AND tipo_doc='FE' AND transac=${dbtransac}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac'); }
			}

		}else{
			$mSQL="DELETE FROM sfpa WHERE transac=${dbtransac} AND numero=${dbnumero}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac'); }
		}

		$idreparto = intval($do->get('reparto'));
		if($idreparto>0){
			$this->_valoresreparto($idreparto);
		}

		$mSQL="UPDATE sfac SET tipo_doc='X', numero=${dbnnumero}, reparto=0 WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sfac'); }

		$mSQL="UPDATE sitems SET tipoa='X', numa=${dbnnumero} WHERE tipoa=${dbtipo_doc} AND numa=${dbnumero}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sfac'); }

		if($vsnte){
			$mSQL="UPDATE snte SET factura='' WHERE factura=${dbmaestra} AND tipo!='A'";
			$ban = $this->db->simple_query($mSQL);
		}

		$id = $do->get('id');
		logusu('sfac',"${doc} ${tipo_doc}${numero} ANULADO, Subtotal: ${totneto}, Renglones: ${renglones}, Articulos: ${totalcana}, Cliente: ${cod_cli}, Vend: ${vd}, Referen: ${referen}, Transac: ${transac} id: ${id}");

		if($tipo_doc=='D'){
			$do->error_message_ar['pre_del']='Devolucion '.$numero.' anulada';
		}else{
			$do->error_message_ar['pre_del']='Factura '.$numero.' anulada';
		}

		$upago   = trim($do->get('upago'));
		$cliente = trim($do->get('cod_cli'));
		if(!empty($upago)){
			$dbcliente = $this->db->escape($cliente);
			$dbupago   = $this->db->escape($upago);
			$mSQL = "UPDATE scli SET upago=${dbupago} WHERE cliente=${dbcliente}";
			$this->db->simple_query($mSQL);
		}

		//Chequea si es una venta vehicular
		if($this->db->table_exists('sinvehiculo') && $tipo_doc=='F'){
			$id=$do->get('id');
			$this->db->simple_query("UPDATE sinvehiculo SET id_sfac=NULL WHERE id_sfac=${id}");

		}

		//Si tiene tickets asociados
		if($this->db->table_exists('ticketitcli') && $tipo_doc=='F'){
			$dbcliente = $this->db->escape($cliente);
			$sql = "UPDATE ticketitcli SET estado='A', factura='' WHERE estado='F' AND factura=${dbmaestra} AND cliente=${dbcliente}";
			$ban = $this->db->simple_query($sql);
		}

		//Revisa si debe reversar un pedido
		$query=$this->db->query("SELECT numero FROM pfac WHERE factura=${dbmaestra}");
		if($query->num_rows()>0){
			$ent_saldos=array();
			$cana = $do->count_rel('sitems');
			for($i=0;$i<$cana;$i++){
				$itcana    = floatval($do->get_rel('sitems','cana',$i));
				$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));

				if(!isset($ent_saldos[$itcodigoa])){
					$ent_saldos[$itcodigoa] = $itcana;
				}else{
					$ent_saldos[$itcodigoa]+= $itcana;
				}
			}

			foreach($query->result() as $itrow){
				$pfac  = $itrow->numero;
				$dbpfac= $this->db->escape($pfac);

				//Descuenta lo entregado
				$cana = $do->count_rel('sitems');
				for($i=0;$i<$cana;$i++){
					$itcana    = floatval($do->get_rel('sitems','cana',$i));
					$itcodigoa = trim($do->get_rel('sitems','codigoa',$i));

					if(isset($ent_saldos[$itcodigoa])){
						$dbcodigoa = $this->db->escape($itcodigoa);

						$qq=$this->db->query("SELECT entregado,id FROM itpfac WHERE numa=${dbpfac} AND codigoa=${dbcodigoa} AND entregado>0");
						foreach($qq->result_array() as $drow){
							$drow['entregado'] = floatval($drow['entregado']);
							if($drow['entregado']< 0) $drow['entregado']=0;

							$itent = 0;
							if($drow['entregado']-$ent_saldos[$itcodigoa] >= 0){
								$itent = floatval($ent_saldos[$itcodigoa]);
							}else{
								$itent = floatval($ent_saldos['entregado']);
							}
							$ent_saldos[$itcodigoa] = $ent_saldos[$itcodigoa]-$itent;
							$itid = intval($drow['id']);
							$sql  = "UPDATE itpfac SET entregado=IF(COALESCE(entregado,0)-${itent}>0,COALESCE(entregado,0)-${itent},0) WHERE id=${itid}";
							$ban  = $this->db->simple_query($sql);
							if($ban==false){ memowrite($sql,'sfac'); $error++;}
						}
					}
				}

				//Cierra o deja el pedido en backorder
				$factura = '';
				$pfacresta = intval($this->datasis->dameval("SELECT SUM(a.entregado>0) AS saldo FROM itpfac AS a JOIN sinv AS b ON a.codigoa=b.codigo WHERE a.numa=${dbpfac} AND b.activo='S'"));
				if($pfacresta>0){
					$pfacstatus= 'B';
					$factura   = $maestra;
				}else{
					$pfacstatus='P';
				}
				$this->db->where('numero', $pfac);
				$this->db->update('pfac', array('factura' => '','status' => $pfacstatus));
			}
		}
		//Fin del reverso pedido
		return false;
	}

	//******************************************************************
	// Post insert
	function _post_insert($do,$action='I'){
		$numero  = $do->get('numero');
		$fecha   = $do->get('fecha');
		$vence   = $do->get('vence');
		$totneto = $do->get('totalg');
		$hora    = $do->get('hora');
		$usuario = $do->get('usuario');
		$transac = $do->get('transac');
		$nombre  = $do->get('nombre');
		$cod_cli = $do->get('cod_cli');
		$estampa = $do->get('estampa');
		$anticipo= round(floatval($do->get('inicial')),2);
		$referen = $do->get('referen');
		$tipo_doc= $do->get('tipo_doc');
		$iva     = $do->get('iva');
		$direc   = $do->get('direc');
		$dire1   = $do->get('dire1');
		$vd      = $do->get('vd');
		$reduiva = $do->get('reduiva');

		$exento   = $do->get('exento'   );
		$tasa     = $do->get('tasa'     );
		$reducida = $do->get('reducida' );
		$sobretasa= $do->get('sobretasa');
		$montasa  = $do->get('montasa'  );
		$monredu  = $do->get('monredu'  );
		$monadic  = $do->get('monadic'  );
		$maestra  = $do->get('maestra'  );
		$factura  = $do->get('factura'  );
		$dias     = $do->get('dias');
		$doc      = ($tipo_doc=='D')? 'Devolucion' : 'Factura';
		$renglones= $do->count_rel('sitems');
		$totalcana= $do->get('totalcana');
		$rebamonto= $do->get('rebamonto');
		$snteu    = $do->get('snteu');  // NE si es una sola o parcial
		$corte    = $do->get('corte');  // Si viene de un corte

		$zonares = '';
		if ($tipo_doc=='D')
			$zonares  = $this->datasis->dameval('SELECT zonares FROM sfac WHERE tipo_doc="F" AND numero="'.$factura.'"');

		$accion   = ($action=='I')? 'CREADA' : (($referen!='P')? 'GUARDADA' : 'MODIFICADA');
		$error    = 0;
		$pfacdesc = 0;

		$dbfecha   = $this->db->escape($fecha);
		$dbcod_cli = $this->db->escape($cod_cli);
		$mSQL      ="
			UPDATE scli 
			SET fecha1=LEAST(${dbfecha},COALESCE(fecha1,${dbfecha})), fecha2=${dbfecha} 
			WHERE cliente=${dbcod_cli}";
			
		$ban       = $this->db->simple_query($mSQL);
		if($ban==false){ memowrite($sql,'sfac'); $error++;}

		//Si viene de pfac
		if(strlen($this->pfac)>7 && $tipo_doc == 'F'){
			$ent_saldos=array();
			$arr_pfac=explode('-',$this->pfac);
			foreach($arr_pfac as $pfac){
				if(strlen($pfac)>7){
					$dbpfac= $this->db->escape($pfac);
					$mSQL   = "
						UPDATE itpfac AS c JOIN sinv   AS d ON d.codigo=c.codigoa
						SET d.exdes=IF(d.exdes>c.cana,d.exdes-c.cana,0)
						WHERE c.numa = ${dbpfac}";
					$ban   = $this->db->simple_query($mSQL);
					if($ban==false){ memowrite($sql,'sfac'); $error++;}

					//Descuenta lo entregado
					$cana = $do->count_rel('sitems');
					for($i=0;$i<$cana;$i++){
						$itcana    = floatval($do->get_rel('sitems','cana',$i));
						$itcodigoa = $do->get_rel('sitems','codigoa',$i);
						$dbcodigoa = $this->db->escape($itcodigoa);

						if(!isset($ent_saldos[$itcodigoa])){
							$ent_saldos[$itcodigoa] = $itcana;
						}else{
							$ent_saldos[$itcodigoa]+= $itcana;
						}

						$drow=$this->datasis->damerow("SELECT entregado,cana FROM itpfac WHERE numa=${dbpfac} AND codigoa=${dbcodigoa}");
						if(!empty($drow)){
							$drow['cana']      = floatval($drow['cana']     );
							$drow['entregado'] = floatval($drow['entregado']);
							if($drow['entregado']< 0) $drow['entregado']=0;

							if($ent_saldos[$itcodigoa]+$drow['entregado'] > $drow['cana']){
								$itent=$drow['cana']-$drow['entregado'];
							}else{
								$itent=$ent_saldos[$itcodigoa];
							}
							$ent_saldos[$itcodigoa] = $ent_saldos[$itcodigoa]-$itent;

							$sql= "UPDATE itpfac SET entregado=IF(entregado+${itent}>cana,cana,entregado+${itent}) WHERE numa=${dbpfac} AND codigoa=${dbcodigoa}";
							$ban=$this->db->simple_query($sql);
							if($ban==false){ memowrite($sql,'sfac'); $error++;}
						}
					}

					//Cierra o deja el pedido en backorder
					$mSQL = "
						SELECT SUM(a.cana>a.entregado) AS saldo 
						FROM itpfac AS a 
						JOIN sinv AS b ON a.codigoa=b.codigo 
						WHERE a.numa=${dbpfac} AND b.activo='S'";
					$pfacresta = floatval($this->datasis->dameval($mSQL));
					if($pfacresta>0){
						$pfacstatus='B';
					}else{
						$pfacstatus='C';
					}
					$this->db->where('numero', $pfac);
					$this->db->update('pfac', array('factura' => $maestra,'status' => $pfacstatus));
					$pfacdesc = $this->datasis->dameval('SELECT descuento FROM pfac WHERE numero='.$pfac);
				}
			}
		}

		//Si viene desde la encomienda
		if(!empty($this->encom) && $tipo_doc == 'F'){
			$this->db->where('id IN('.$this->encom.')');
			$this->db->update('encom', array('factura' => $maestra));
		}

		//Si viene de snte coloca el nro de factura en snte
		if ( empty($snteu) ){
			if(strlen($this->snte)>7 && $tipo_doc == 'F'){
				$arr_snte = explode('-',$this->snte);
				foreach($arr_snte as $snte){
					if(strlen($snte)>7){
						$this->db->where('numero', $snte);
						$this->db->update('snte' , array('factura' => $maestra, 'fechafac' => $fecha, 'tipo' => 'E'));
					}
				}
			}
		} else {
			// Si la facturo toda 
			$mSQL = "
			SELECT SUM(cana) cana 
			FROM (
				SELECT a.codigo AS codigoa, SUM(a.cana) cana
				FROM snte   AS c
				JOIN itsnte AS a ON a.numero=c.numero
				JOIN sinv   AS b ON b.codigo=a.codigo
				WHERE a.numero='${snteu}' AND MID(b.tipo,1,1)!='S'
				GROUP BY a.codigo, a.lote
				UNION ALL
				SELECT a.codigoa, SUM(-1*a.cana) cana
				FROM sfac   AS c
				JOIN sitems AS a ON a.tipoa=c.tipo_doc AND a.numa   = c.numero
				JOIN sinv   AS b ON b.codigo = a.codigoa
				WHERE c.maestra='${maestra}' AND c.tipo_doc='F' AND MID(b.tipo,1,1)!='S'
				GROUP BY a.codigoa, a.lote
			) aaa ";
			$completa = $this->datasis->dameval($mSQL);
			if ( $completa == 0 ){
				$this->db->where('numero', $snteu);
				$this->db->update('snte' , array('factura'=>$maestra, 'fechafac'=>$fecha, 'tipo'=>'E'));
			}
		}

		if(isset($this->_prefac)){
			$this->db->where('factura', $this->_prefac);
			$this->db->update('snte' , array('factura'=>$maestra, 'fechafac'=>$fecha));
		}

		if($referen=='P'){
			$id_sfac = $do->get('id');

			//Crea las autorizaciones en caso de que el usuario tenga el acceso
			if($tipo_doc=='F' && $this->datasis->puede_proteo('sfacautoriza')){
				$this->db->simple_query("DELETE FROM sitemsaupreca WHERE id_sfac=${id_sfac}");
				$dbnumero = $this->db->escape($numero);
				$mSQL="INSERT INTO sitemsaupreca (id_sfac,codigo,cliente,usuario,estampa,preca,cana,autoriza)
				SELECT c.id,a.codigoa,c.cod_cli, c.usuario,c.estampa,a.preca,a.cana,'S'
				FROM sitems AS a
				JOIN sinv AS b ON a.codigoa=b.codigo
				JOIN sfac AS c ON c.numero=a.numa AND c.tipo_doc=a.tipoa
				WHERE  a.preca < ROUND(LEAST(b.precio1/(1+(b.iva/100)), b.precio2/(1+(b.iva/100)), b.precio3/(1+(b.iva/100)), b.precio4/(1+(b.iva/100))),2)
					AND a.tipoa='F' AND a.numa=${dbnumero}";
				$this->db->simple_query($mSQL);
			}
			//Fin de la creacion de las autorizaciones

			logusu('sfac',"Pre-${doc} ${tipo_doc}${numero} ${accion}, Total: ${totneto}, Renglones: ${renglones}, Articulos: ${totalcana}, Cliente: ${cod_cli}, Vend: ${vd}, id: ${id_sfac}");
			return true;
		}elseif($referen=='C'){
			$error   = 0;
			if($tipo_doc=='F'){
				// Valida el vencimiento
				if ( $fecha > $vence ){
					//Cambia el vencimiento y actualiza sfac
					$mSQL = '
						UPDATE sfac a JOIN scli b ON a.cod_cli=b.cliente 
						SET   a.vence = ADDDATE(fecha, INTERVAL b.formap DAY) 
						WHERE transac="'.$transac.'"';
					$this->db->query($mSQL);
					$vence = $this->datasis->dameval('SELECT vence FROM sfac WHERE transac="'.$transac.'"');
				}

				//Inserta en smov
				$data=array();
				$data['cod_cli']   = $cod_cli;
				$data['nombre']    = $nombre;
				$data['dire1']     = $direc;
				$data['dire2']     = $dire1;
				$data['tipo_doc']  = 'FC';
				$data['numero']    = $numero;
				$data['fecha']     = $fecha;
				$data['monto']     = $totneto;
				$data['impuesto']  = $iva;
				$data['abonos']    = $anticipo;
				$data['vence']     = $vence;
				$data['tipo_ref']  = '';
				$data['num_ref']   = '';
				$data['observa1']  = 'FACTURA DE CREDITO';
				$data['estampa']   = $estampa;
				$data['hora']      = $hora;
				$data['transac']   = $transac;
				$data['usuario']   = $usuario;
				$data['codigo']    = '';
				$data['descrip']   = '';
				$data['montasa']   = $montasa;
				$data['monredu']   = $monredu;
				$data['monadic']   = $monadic;
				$data['tasa']      = $tasa;
				$data['reducida']  = $reducida;
				$data['sobretasa'] = $sobretasa;
				$data['exento']    = $exento;
				$data['vendedor']  = $vd;
				$data['reduiva']   = $reduiva;
				$data['rebamonto'] = $rebamonto;

				$tiva = $this->datasis->dameval("SELECT tiva FROM scli WHERE cliente=${dbcod_cli}");
				if($iva>0 && $tiva=='E'){
					$pivaret=$this->datasis->traevalor('IVARET','Porcentaje del impuesto que deben retener los clientes (75, 100, 0)','SFAC');
					if($pivaret=='' || is_null($pivaret)){ $pivaret=75; }
					$pivaret=floatval($pivaret);
					$data['reteiva'] = round($iva*$pivaret/100,2);
				}else{
					$data['reteiva'] = 0;
				}

				$sql= $this->db->insert_string('smov', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'sfac'); $error++;}

				//Chequea si debe crear el abono
				if($anticipo>0){
					$mnumab = $this->datasis->fprox_numero('nabcli');
					$data=array();
					$data['cod_cli']  = $cod_cli;
					$data['nombre']   = $nombre;
					$data['dire1']    = $direc;
					$data['dire2']    = $dire1;
					$data['tipo_doc'] = 'AB';
					$data['numero']   = $mnumab;
					$data['fecha']    = $fecha;
					$data['monto']    = $anticipo;
					$data['impuesto'] = 0;
					$data['vence']    = $fecha;
					$data['tipo_ref'] = 'FC';
					$data['num_ref']  = $numero;
					$data['observa1'] = 'ABONO POR INICIAL DE FACTURA '.$numero;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$data['transac']  = $transac;
					$data['fecdoc']   = $fecha;
					$data['vendedor'] = $vd;

					$mSQL = $this->db->insert_string('smov', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'sfac'); }

					//Aplica la AB a la FC
					$data=array();
					$data['numccli']    = $mnumab; //numero abono
					$data['tipoccli']   = 'AB';
					$data['cod_cli']    = $cod_cli;
					$data['tipo_doc']   = ($tipo_doc=='F')? 'FC' : 'DV';
					$data['numero']     = $numero;
					$data['fecha']      = $fecha;
					$data['monto']      = $totneto;
					$data['abono']      = $anticipo;
					$data['ppago']      = 0;
					$data['reten']      = 0;
					$data['cambio']     = 0;
					$data['mora']       = 0;
					$data['transac']    = $transac;
					$data['estampa']    = $estampa;
					$data['hora']       = $hora;
					$data['usuario']    = $usuario;
					$data['reteiva']    = 0;
					$data['nroriva']    = '';
					$data['emiriva']    = '';
				                                                                                                                             	$data['recriva']    = '';
					$mSQL = $this->db->insert_string('itccli', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'sfac');}
				}
			}else{ //Si es devolucion
				$dbfactura = $this->db->escape($factura);
				$debe      = $this->datasis->dameval("SELECT monto-abonos AS saldo FROM smov WHERE tipo_doc='FC' AND numero=${dbfactura}");
				$haber     = $totneto;
				if(empty($debe)) $debe=0;

				if($debe >= $haber){
					$abono=$haber;
				}else{
					$abono=$debe;
				}

				$data=array();
				$data['cod_cli']    = $cod_cli;
				$data['nombre']     = $nombre;
				$data['dire1']      = $direc;
				$data['dire2']      = $dire1;
				$data['tipo_doc']   = 'NC';
				$data['numero']     = $numero;
				$data['fecha']      = $fecha;
				$data['monto']      = $totneto;
				$data['impuesto']   = $iva;
				$data['abonos']     = $abono;
				$data['vence']      = $fecha;
				$data['tipo_ref']   = 'DV';
				$data['num_ref']    = $numero;
				$data['observa1']   = 'POR DEVOLUCION DE '.$factura ;
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
				$data['transac']    = $transac;
				$data['usuario']    = $usuario;
				$data['codigo']     = '';
				$data['descrip']    = '';
				$data['montasa']    = $montasa;
				$data['monredu']    = $monredu;
				$data['monadic']    = $monadic;
				$data['tasa']       = $tasa;
				$data['reducida']   = $reducida;
				$data['sobretasa']  = $sobretasa;
				$data['exento']     = $exento;
				$data['vendedor']   = $vd;
				$data['reduiva']    = $reduiva;
				$data['rebamonto']  = $rebamonto;

				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sfac');}

				if($abono>0){
					//Aplica la NC a la FC
					$data=array();
					$data['numccli']    = $numero;
					$data['tipoccli']   = 'NC';
					$data['cod_cli']    = $cod_cli;
					$data['tipo_doc']   = 'FC';
					$data['numero']     = $factura;
					$data['fecha']      = $fecha;
					$data['monto']      = $totneto;
					$data['abono']      = $abono;
					$data['ppago']      = 0;
					$data['reten']      = 0;
					$data['cambio']     = 0;
					$data['mora']       = 0;
					$data['transac']    = $transac;
					$data['estampa']    = $estampa;
					$data['hora']       = $hora;
					$data['usuario']    = $usuario;
					$data['reteiva']    = 0;
					$data['nroriva']    = '';
					$data['emiriva']    = '';
					$data['recriva']    = '';

					$sql= $this->db->insert_string('itccli', $data);
					$ban=$this->db->simple_query($sql);
					if($ban==false){ memowrite($sql,'sfac'); $error++;}

					$sql="UPDATE smov SET abonos=abonos+${abono} WHERE tipo_doc='FC' AND cod_cli=${dbcod_cli} AND numero=${dbfactura}";
					$ban=$this->db->simple_query($sql);
					if($ban==false){ memowrite($sql,'sfac'); $error++;}
				}

				//Revisa si se devolvio completa para macarla no entregable
				$mdev = floatval($this->datasis->dameval("SELECT SUM(totals) AS suma FROM sfac WHERE numero='${numero}' AND tipo_doc='D'"));
				$mfac = floatval($this->datasis->dameval("SELECT totals FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'"));
				if(round($mfac-$mdev,2)==0.0){
					$aact = false;
					$idreparto= 0;
					$updrep   = '';
					$rowval   = $this->datasis->damerow("SELECT b.tipo, b.id AS idreparto FROM sfac AS a JOIN reparto AS b ON a.reparto=b.id WHERE a.tipo_doc='F' AND a.numero=${dbfactura}");
					if(!empty($rowval)){
						$tiporep  = trim($rowval['tipo']);
						$idreparto= intval($rowval['idreparto']);
						if($tiporep=='P'){
							$updrep=', reparto=0';
							$aact = true;
						}
					}
					$this->db->simple_query("UPDATE sfac SET entregable='N' ${updrep} WHERE tipo_doc='F' AND numero=${dbfactura}");
					if($aact && $idreparto>0){
						$this->_valoresreparto($idreparto);
					}

				}
				//Fin de la marca de no entregable

				//Revisa si tiene un descuento financiero para hacer la ND
				$arr_ncfin = array();
				$mSQL  = "SELECT TRIM(b.codigo) AS codigo, d.nombre, SUM(a.abono) AS abono
					FROM itccli    AS a
					JOIN smov      AS b ON a.numccli=b.numero AND a.tipoccli=b.tipo_doc
					JOIN botr      AS d ON b.codigo=d.codigo
					LEFT JOIN sfac AS c ON c.numero=b.numero AND c.tipo_doc='D' AND c.cod_cli=b.cod_cli
					WHERE a.tipo_doc='FC' AND a.numero=${dbfactura} AND a.tipoccli='NC' AND b.codigo<>'NOCON' AND c.numero IS NULL
					GROUP BY b.codigo";

				$mncg  = 0;
				$query = $this->db->query($mSQL);
				foreach($query->result() as $itrow){
					$arr_ncfin[$itrow->codigo]=array(trim($itrow->nombre), floatval($itrow->abono));
					$mncg += floatval($itrow->abono);
				}

				if($this->datasis->traevalor('SFACDESCFIN','Aplica descuento financiero (S/N)','SFAC') == 'N'){
					$mncg  = 0;
				}

				if($mncg>0){
					$rowval = $this->datasis->damerow("SELECT totalg, fecha, rifci FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
					if(!empty($rowval)){
						$mfacg = floatval($rowval['totalg']);
						$pornc = $mncg/$mfacg;
						if($pornc>1) $pornc=1;

						$ndmonto     = $pornc*$totneto;
						$ndexento    = $pornc*$exento;
						$ndiva       = $pornc*$iva;
						$ndtasa      = $pornc*$tasa;
						$ndreducida  = $pornc*$reducida;
						$ndsobretasa = $pornc*$sobretasa;
						$ndmontasa   = $pornc*$montasa;
						$ndmonredu   = $pornc*$monredu;
						$ndmonadic   = $pornc*$monadic;
						$ndrebamonto = round($ndmontasa*$reduiva/100,2);

						$ndnumero = $this->datasis->fprox_numero('ndcli');
						$data=array();
						$data['cod_cli']   = $cod_cli;
						$data['nombre']    = $nombre;
						$data['dire1']     = $direc;
						$data['dire2']     = $dire1;
						$data['tipo_doc']  = 'ND';
						$data['numero']    = $ndnumero;
						$data['fecha']     = $fecha;
						$data['monto']     = round($ndmonto,2);
						$data['impuesto']  = round($ndiva  ,2);
						$data['abonos']    = 0;
						$data['vence']     = $fecha;
						$data['tipo_ref']  = '';
						$data['num_ref']   = '';
						$data['observa1']  = 'REVERSOS DESC. FINANCIEROS';
						$data['observa2']  = '';
						$data['estampa']   = $estampa;
						$data['hora']      = $hora;
						$data['transac']   = $transac;
						$data['usuario']   = $usuario;
						$data['codigo']    = '';
						$data['descrip']   = '';
						$data['exento']    = $ndexento;
						$data['tasa']      = $ndtasa;
						$data['reducida']  = $ndreducida;
						$data['sobretasa'] = $ndsobretasa;
						$data['montasa']   = $ndmontasa;
						$data['monredu']   = $ndmonredu;
						$data['monadic']   = $ndmonadic;
						$data['reduiva']   = $reduiva;
						$data['rebamonto'] = $ndrebamonto;

						$mSQL = $this->db->insert_string('smov', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'SFAC'); }

						$data=array();
						$data['tipo_doc']  = 'ND';
						$data['numero']    = $ndnumero;
						$data['fecha']     = $fecha;
						$data['orden']     = '';
						$data['cod_cli']   = $cod_cli;
						$data['rifci']     = $rowval['rifci'];
						$data['nombre']    = $nombre;
						$data['direc']     = $direc;
						$data['dire1']     = $dire1;
						$data['totals']    = round($ndmonto,2)-round($ndiva,2);
						$data['iva']       = round($ndiva  ,2);
						$data['totalg']    = round($ndmonto,2);
						$data['vence']     = $fecha;
						$data['observa1']  = 'REVERSO DESC. FINANCIEROS D'.$numero;
						$data['observa2']  = '';
						$data['transac']   = $transac;
						$data['usuario']   = $usuario;
						$data['estampa']   = $estampa;
						$data['hora']      = $hora;
						$data['nfiscal']   = '';
						$data['maqfiscal'] = '';
						$data['afecta']    = $factura;
						$data['fafecta']   = $rowval['fecha'];
						$data['montasa']   = $ndmontasa;
						$data['monredu']   = $ndmonredu;
						$data['monadic']   = $ndmonadic;
						$data['tasa']      = $ndtasa;
						$data['reducida']  = $ndreducida ;
						$data['sobretasa'] = $ndsobretasa;
						$data['exento']    = $ndexento;
						$data['sucu']      = $this->secu->getsucursal();
						$data['depto']     = '';
						$data['libro']     = 'S';
						$data['reduiva']   = $reduiva;
						$data['rebamonto'] = $ndrebamonto;

						$mSQL = $this->db->insert_string('otin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'SFAC'); }

						foreach($arr_ncfin as $codb=>$ncfin){
							$factor = $ncfin[1]/$mncg;

							$data=array();
							$data['tipo_doc'] = 'ND';
							$data['numero']   = $ndnumero;
							$data['codigo']   = $codb;
							$data['descrip']  = $ncfin[0];
							$data['transac']  = $transac;
							$data['usuario']  = $usuario;
							$data['estampa']  = $estampa;
							$data['hora']     = $hora;
							$data['cantidad'] = 1;
							$data['larga']    = 'REV. '.$ncfin[0];
							
							if($ndexento>0){
								$data['precio']   = $factor*$ndexento;
								$data['impuesto'] = 0.00;
								$data['importe']  = $factor*($ndexento);

								$mSQL = $this->db->insert_string('itotin', $data);
								$ban=$this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'SFAC'); }
							}
							if($ndmontasa>0){
								$data['precio']   = $factor*$ndmontasa;
								$data['impuesto'] = $factor*$ndtasa;
								$data['importe']  = $factor*($ndmontasa+$ndtasa);

								$mSQL = $this->db->insert_string('itotin', $data);
								$ban=$this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'SFAC'); }
							}

							if($ndmonadic>0){
								$data['precio']   = $factor*$ndmonadic;
								$data['impuesto'] = $factor*$ndsobretasa;
								$data['importe']  = $factor*($ndmonadic+$ndsobretasa);

								$mSQL = $this->db->insert_string('itotin', $data);
								$ban=$this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'SFAC'); }
							}

							if($ndmonredu>0){
								$data['precio']   = $factor*$ndmonredu;
								$data['impuesto'] = $factor*$ndreducida;
								$data['importe']  = $factor*($ndmonredu+$ndreducida);

								$mSQL = $this->db->insert_string('itotin', $data);
								$ban=$this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'SFAC'); }
							}
						}
					}
				}
				//Fin descuento financiero
				// Si tene NE asociada la quita
				$this->db->query("UPDATE sfac SET snteu='' WHERE tipo_doc='F' AND numero=${dbfactura}");
			}
		}

		//Guarda el igtf 
		$igtfs = $this->datasis->dameval("SELECT sum(igtf) FROM sfpa WHERE transac='$transac' AND tipo!='FD'");
		if($igtfs>0){
			$rowval = $this->datasis->damerow("SELECT percepcion, sum(igtf) AS igtf FROM sfpa WHERE transac='$transac' AND tipo!='FD'");
			$igtf     = trim($rowval['igtf']);
			$percep   = intval($rowval['percepcion']);
			$numeropi = $this->datasis->fprox_numero('nigtf');
			$data=array();
			$data['numero']     = $numeropi;
			$data['fecha']      = $fecha;
			$data['tipo_doc']   = 'FC';
			$data['no_doc']     = $numero;
			$data['cod_cli']    = $cod_cli;
			$data['base_imp']   = $totneto;
			$data['tasa']       = $percep;
			$data['percepcion'] = $igtf;
			$data['transac']    = $transac;
			$mSQL = $this->db->insert_string('pigtf', $data);
			$ban  = $this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'SFAC'); }
			
			// Crea la cxp en sprm
			$xnumero = 'P'.$this->datasis->fprox_numero('npigtf',-1);
			$fechadb = substr(human_to_dbdate($fecha),0,10);
			$data=array();
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $xnumero;
			$data['cod_prv']  = 'PIGTF';
			$data['nombre']   = 'IGTF PERCIBIDO POR ENTERAR';
			$data['fecha']    = $fecha;
			$data['monto']    = $igtf;
			$data['impuesto'] = 0;
			$data['vence']    = date('Ymd',mktime(0, 0, 0, substr($fecha,5,2)+1, 3, substr($fecha,0,4)));
			$data['observa1'] = 'PIGTF VTAS M.E, FC '.$numero; 
			$data['tipo_op']  = '';
			$data['reten']    = 0 ;
			$data['ppago']    = 0 ;
			$data['control']  = '';
			$data['cambio']   = 0 ;
			$data['mora']     = 0 ;
			$data['abonos']   = 0 ;
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$this->db->insert('sprm', $data);



		}

		//Descuento del inventario
		$quita   = $this->datasis->traevalor('SFACARGAINV','Carga Inventario al facturar','SFAC');
		if(isset($this->_sumainv) && $this->_sumainv==false){
			$quita='N';
		}
		$almacen = $do->get('almacen');
		$dbalma  = $this->db->escape($almacen);
		$cana    = $do->count_rel('sitems');
		// Busca si el pedido descuenta
		$reserva = 'N';
		if(strlen($this->pfac)>7 && $tipo_doc == 'F'){
			$reserva = $this->datasis->dameval('SELECT reserva FROM pfac WHERE numero="'.$this->pfac.'"');
			if ( $reserva <> 'S' ) $reserva == 'N';
		}
		for($i=0;$i<$cana;$i++){
			$itcana    = $do->get_rel('sitems','cana',$i);
			$itcodigoa = $do->get_rel('sitems','codigoa',$i);
			$dbcodigoa = $this->db->escape($itcodigoa);
			$factor    = ($tipo_doc=='F')? -1:1;

			$lote = $do->get_rel('sitems','lote',$i);

			if (!empty($snteu)) $this->snte = $snteu;

			if(!(strlen($this->snte)>7 && $tipo_doc == 'F')){
				// Si esta en modo no descontar en facturacion
				if (!empty($corte)) $quita = 'N'; //No descontar si viene de corte
				if($quita != 'N'){
					if( $reserva != 'S' ){
						$this->datasis->sinvcarga($itcodigoa, $almacen, $factor*$itcana);
					}
					// Descuenta los lotes
					$usalote = $this->datasis->dameval('SELECT lote FROM sinv WHERE codigo='.$dbcodigoa);
					if(strlen(trim($lote)) > 0 && $usalote == 'S'){
						// Busca el lote y trae vencimiento
						$dblote    = $this->db->escape($lote);
						$dbtransac = $this->db->escape($transac);
						$dbdepo    = $this->db->escape($almacen);
						$canti     = $factor*$itcana;
						$flote     = $this->datasis->dameval("SELECT vence FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote}");
						if(empty($flote)) $flote='0000-00-00';
						$flote     = $this->db->escape($flote);
						$preca     = $do->get_rel('sitems','preca',$i);
						$mSQL = "SELECT COUNT(*) AS c FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote}";
						if($this->datasis->dameval($mSQL) == 1){
							$mSQL = "UPDATE lotesinv SET existen=existen+${canti} WHERE codigo=${dbcodigoa} AND lote=${dblote}";
							$ban=$this->db->query($mSQL);
							if(!$ban){ memowrite($mSQL,'sitems'); $error++; }
						}
						$mSQL = "INSERT INTO lotesmov SET codigo=".$dbcodigoa.
							", cantidad=".$canti.
							", lote=".$dblote.
							", origen='SFAC'".
							", alma=".$dbdepo.
							", precio=".$preca.
							", vence=".$flote.
							", transac=".$dbtransac.
							", id_linea='".$do->get_rel('sitems','id',$i)."'";
						$ban=$this->db->query($mSQL);
						if(!$ban){ memowrite($mSQL,'sitems'); $error++; }
						$this->db->simple_query('UPDATE sitems SET flote="'.$flote.'" WHERE id="'.$do->get_rel('sitems','id',$i).'"');
					}
				//Fin de lotes  lotesinv
				}
				$this->db->simple_query("UPDATE sinv SET fechav=CURDATE() WHERE codigo=${dbcodigoa}");
			}
		}

		//Chequea si es una venta vehicular
		if($tipo_doc=='D' && $this->db->table_exists('sinvehiculo')){
			$dbfactura=$this->db->escape($factura);
			$id=$this->datasis->dameval("SELECT id FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
			if(!empty($id)){
				$this->db->simple_query("UPDATE sinvehiculo SET id_sfac=NULL WHERE id_sfac=${id}");
			}
		}

		$id_sfac = $do->get('id');
		$prefac  = (isset($this->_prefac))? ', Pre-'.$doc.': '.$this->_prefac : '';
		if(!empty($factura)) $prefac .= ", Afecta: ${factura}";
		logusu('sfac',"${doc} ${tipo_doc}${numero} ${accion}, Total: ${totneto}, Renglones: ${renglones}, Articulos: ${totalcana}, Cliente: ${cod_cli}, Vend: ${vd}, Almacen: ${almacen}, id: ${id_sfac}${prefac}");

		//Revisa si hay forma de pago RP para crear la ND
		if($tipo_doc=='F'){
			$cana = $do->count_rel('sfpa');
			for($i=0;$i<$cana;$i++){
				$ittipo = trim($do->get_rel('sfpa','tipo',$i));
				if($ittipo=='RP'){
					$mnumnd    = 'I'.$this->datasis->fprox_numero('ndint',-1);
					$sfpamonto = floatval($do->get_rel('sfpa','monto',$i));
					$sfpamonto = round($sfpamonto,2);

					$data=array();
					$data['cod_cli']    = $cod_cli;
					$data['nombre']     = $nombre;
					$data['dire1']      = $direc;
					$data['dire2']      = $dire1;
					$data['tipo_doc']   = 'ND';
					$data['numero']     = $mnumnd;
					$data['fecha']      = $fecha;
					$data['monto']      = $sfpamonto;
					$data['impuesto']   = 0;
					$data['abonos']     = 0;
					$data['vence']      = $fecha;
					$data['tipo_ref']   = 'RP';
					$data['num_ref']    = (isset($this->_sfacmaestra))? $this->_sfacmaestra: $numero;
					$data['observa1']   = 'RETENCION DE IVA A F'.$numero;
					$data['estampa']    = $estampa;
					$data['hora']       = $hora;
					$data['transac']    = $transac;
					$data['usuario']    = $usuario;
					$data['codigo']     = '';
					$data['descrip']    = '';
					$data['reduiva']    = 0;
					$data['rebamonto']  = 0;

					$mSQL = $this->db->insert_string('smov', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'sfac');}
				}
			}
		}
		$tasa = $this->datasis->tasafechaeu('','oficial');
		if($tasa>0){
			$referen = $do->get('referen');
			$this->dolarizacampos($transac, $referen);
			// Ajusta segun hotel
			if ( !empty($snteu) ) {
				$this->dolarizahotel($transac, $snteu);
			}
		}
		
		//Fin revision de RP
		if($this->_creanfac){
			//Realiza el corte por maxlin ****
			unset($this->devitems);
			unset($this->_cananeg);
			$maxlin=intval($this->datasis->traevalor('MAXLIN','','SFAC'));
			for($i=0;$i<$maxlin;$i++){
				unset($_POST["codigoa_$i"]);
				unset($_POST["desca_$i"]);
				unset($_POST["cana_$i"]);
				unset($_POST["preca_$i"]);
				unset($_POST["detalle_$i"]);
				unset($_POST["tota_$i"]);
				unset($_POST["precio1_$i"]);
				unset($_POST["precio2_$i"]);
				unset($_POST["precio3_$i"]);
				unset($_POST["precio4_$i"]);
				unset($_POST["itiva_$i"]);
				unset($_POST["sinvpeso_$i"]);
				unset($_POST["sinvtipo_$i"]);
				unset($_POST["combo_$i"]);
				unset($_POST["lote_$i"]);
				unset($_POST["descu_$i"]);
				unset($_POST["mostrado_$i"]);
				unset($_POST["tota_$i"]);
				unset($_POST["recurso_$i"]);
				unset($_POST["despacha_$i"]);
				unset($_POST["sinvmodides_$i"]);
				unset($_POST["sinvclave_$i"]);
				unset($_POST["sinvmaxven_$i"]);
				unset($_POST["sinvminven_$i"]);
				unset($_POST["itbarra_${i}"]);

			}
			//Fin del corte por maxlin

			$cana = $do->count_rel('sfpa');
			//Realiza el corte de pago por maxlin
			$lasid= ($cana>0)? $cana-1 : 0;
			if(isset($this->_sfpadiff)){
				//Elimina las formas de pago
				$claves   = array();
				$postkeys = array_keys($_POST);
				foreach($postkeys as $vales){
					if(preg_match('/^tipo\_(?P<id>[0-9])+$/',$vales,$m)){
						$claves[]=$m['id'];
					}
				}
				foreach($claves as $i){
					unset($_POST["tipo_${i}"]);
					//unset($_POST["sfpafecha_${i}"]);
					unset($_POST["num_ref_${i}"]);
					unset($_POST["banco_${i}"]);
					unset($_POST["monto_${i}"]);
				}
				////Fin elimina las formas de pago

				$faltante = $_POST['totalg']-$do->get('totalg');
				if($this->_sfpadiff>0){
					$_POST['tipo_0']  = 'FD';
					$_POST['monto_0'] = ($faltante>$this->_sfpadiff)? $this->_sfpadiff:$faltante;

					$faltante = round($faltante-$this->_sfpadiff,2);
					if($faltante>0){
						$_POST['tipo_1']  = '';
						$_POST['monto_1'] = $faltante;
						$_POST['sfpafecha_1'] = $_POST['num_ref_1'] = $_POST['banco_1'] = '';
					}
				}elseif($this->_sfpadiff==0){
					$_POST['tipo_0']  = 'FD';
					$_POST['monto_0'] = $faltante;

					exit('Sfacdiff:: '.$this->_sfpadiff);
				}elseif($this->_sfpadiff<=0){
					$_POST['tipo_0']  = '';
					$_POST['monto_0'] = $faltante;
				}
				$_POST['sfpafecha_0'] = $_POST['num_ref_0'] = $_POST['banco_0'] = '';
			}else{
				$monto  = floatval($_POST["monto_${lasid}"]);
				$ajmonto= floatval($do->get_rel('sfpa','monto',$lasid));

				if($cana>0){
					if($monto>$ajmonto){
						$_POST["monto_${lasid}"]=$monto-$ajmonto;
					}else{
						unset($_POST["tipo_${lasid}"]);
						unset($_POST["num_ref_${lasid}"]);
						unset($_POST["banco_${lasid}"]);
						unset($_POST["monto_${lasid}"]);
					}
				}else{
					$_POST["monto_${lasid}"] = $_POST['totalg']-$do->get('totalg');
				}

				if($lasid>0){
					for($i=0;$i<$lasid;$i++){
						unset($_POST["tipo_${i}"]);
						unset($_POST["num_ref_${i}"]);
						unset($_POST["banco_${i}"]);
						unset($_POST["monto_${i}"]);
					}
				}
			}
			$_POST['totals']=$_POST['totals']-$do->get('totals');
			$_POST['totalg']=$_POST['totalg']-$do->get('totalg');
			$_POST['iva']   =$_POST['iva']-$do->get('iva');
			//Fin del corte de pago por maxlin

			//Limpia las validaciones
			$this->validation->_error_array    = array();
			$this->validation->_rules          = array();
			$this->validation->_fields         = array();
			$this->validation->_error_messages = array();
			//Fin de la limpieza de validaciones

			if(!isset($this->_sfacmaestra)){
				$this->_sfacmaestra=$do->get('numero');
			}
			$this->dataedit();
		}

		if($tipo_doc=='F' && isset($this->_prefac)){
			$ticcod   = $this->datasis->traevalor('SINVTICKET','Emite cupones por la compra','SFAC');
			$dbticcod = $this->db->escape($ticcod);
			if(!empty($ticcod)){
				$horatrow = $this->datasis->damerow("SELECT descrip,iva,precio1,precio2,precio3,precio4,tipo FROM sinv WHERE codigo=${dbticcod}");
				if(!empty($horatrow) && $this->db->table_exists('ticketitcli')){
					$dbprefa  = $this->db->escape($this->_prefac);
					$dbnumero = $this->db->escape($numero);
					$mSQL="UPDATE ticketitcli SET factura=${dbnumero} WHERE factura=${dbprefa} AND estado='F' AND cliente=${dbcod_cli}";
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'sfac');}
				}
			}
		}

		//Suma las unidades en sfac
		$this->db->query('
			UPDATE sfac 
			SET sfac.unidades=( SELECT SUM(sitems.cana) 
								FROM sitems 
								WHERE sfac.tipo_doc=sitems.tipoa AND sitems.numa=sfac.numero) 
			WHERE tipo_doc="'.$tipo_doc.'" AND numero='.$this->db->escape($numero) 
		);

		$ptrigger = $this->datasis->traevalor('POSTTIGGER','Activa los trigger en los post-process','SFAC');
		if($ptrigger=='S'){
			$trigger = $this->datasis->dameval('SELECT accion FROM eventos WHERE trigger="post_sfac" AND activo="S" LIMIT 1');
			if(!empty($trigger)){
				$id = $do->get('id');
				eval($trigger);
			}
		}

		// Si tiene descuento lo aplica
		if ( $pfacdesc > 0 && $maestra == $numero){
			$desne = '';
			if ( !empty($snteu) )
				$desne = $this->datasis->traevalor('SFACNEADES','Aplica descuento cuando viene de NE','SFAC');
				
			if ( $desne == '') $this->aplides( $maestra, $pfacdesc );
			$pfacdesc == 0;
		}

		// Si NE 
		if ( $tipo_doc == 'D' ){
			if ( !empty($factura)){
				$hay      = $this->datasis->dameval('SELECT count(*) cana FROM snte WHERE factura="'.$factura.'"');
				if ($hay == 1){
					$localiza = $this->datasis->dameval('SELECT a.localiza FROM snte a WHERE factura="'.$factura.'"');
					if (!empty($localiza)){
						// Revisa si esta cerrada la cuenta
						$checkout = $this->datasis->dameval('SELECT checkout FROM hres WHERE localiza="'.$localiza.'"');
						if ($checkout=='000-00-00'){
							$this->db->query('UPDATE snte SET tipo="A" WHERE factura="'.$factura.'"');
							$nsnte = $this->datasis->dameval('SELECT numero FROM snte WHERE factura="'.$factura.'"');
							// Esta abierta Quita de HCON
							$this->db->query('UPDATE hcon SET factura="" WHERE factura="'.$factura.'" AND numa="'.$localiza.'"');
							$this->db->query('UPDATE hcon SET factura="" WHERE factura="'.$nsnte.'" AND numa="'.$localiza.'"');
						} else {
							$this->db->query('UPDATE snte SET tipo="E", factura="" WHERE factura="'.$factura.'"');
							$nsnte = $this->datasis->dameval('SELECT numero FROM snte WHERE factura="'.$factura.'"');
						}
					}
				}
			}
			// Coloca la misma zonares de la factura
			$this->db->query("UPDATE sfac SET zonares='${zonares}' WHERE tipo_doc='D' AND numero='${numero}'");
		}
		// Genera factura asociada si corresponde
		$this->fcreafromotro( $do->get('id'), '', 0);
		return true;
	}

	function _post_update($do){
		$this->_post_insert($do,'U');
	}

	function _post_delete($do){
		$numero   = $do->get('numero');
		$maestra  = $do->get('maestra');
		$tipo_doc = $do->get('tipo_doc');
		$doc      = ($tipo_doc=='D')? 'Devolucion' : 'Factura' ;
		$renglones= $do->count_rel('sitems');
		$totalcana= $do->get('totalcana');
		$totneto  = $do->get('totalg');
		$cod_cli  = $do->get('cod_cli');
		$referen  = $do->get('referen');
		$nromanual= $do->get('nromanual');
		$manual   = $do->get('manual');
		$vd       = $do->get('vd');

		$dbnumero = $this->db->escape($numero);
		if($tipo_doc=='F' && $this->db->table_exists('ticketitcli')){
			$dbcliente = $this->db->escape($cod_cli);
			$dbmaestra = $this->db->escape($maestra);
			$sql = "UPDATE ticketitcli SET estado='A', factura='' WHERE estado='F' AND factura=${dbmaestra} AND cliente=${dbcliente}";
			$ban = $this->db->simple_query($sql);
		}

		//Vuelve a marcar entregable la factura
		if($tipo_doc=='D'){
			$factura   = $do->get('factura');
			$dbfactura = $this->db->escape($factura);
			$maestra   = $this->datasis->dameval("SELECT TRIM(maestra) AS v FROM sfac WHERE factura=${dbfactura} AND tipo_doc='F'");
			$dbmaestra = $this->db->escape($maestra);
			$sntes     = $this->datasis->dameval("SELECT COUNT(*) AS v FROM snte WHERE factura=${dbmaestra}");
			$sntes     = intval($sntes);
			if($sntes==0){
				$this->db->simple_query("UPDATE sfac SET entregable='S' WHERE tipo_doc='F' AND numero=${dbfactura}");
			}
		}
		//Fin de la marca de no entregable

		$cana=$do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			$itcontrato= trim($do->get_rel('sitems','contrato',$i));
			//Revisa si viene de un contrato
			if(!empty($itcontrato)){
				$itcana    = $do->get_rel('sitems','cana',$i);
				$dbcontrato= $this->db->escape($itcontrato);
				$contcana  = floatval($this->datasis->dameval("SELECT cantidad FROM sclicont WHERE numero=${dbcontrato}"));
				if($contcana<=0) $contcana = 1;

				$itupago   =  $do->get_rel('sitems','upago',$i);
				$dbitupago = $this->db->escape($itupago);
				$arr_upago = explode('-',$itupago);
				$mk_upago  = mktime(0, 0, 0, intval($arr_upago[1])-ceil($itcana/$contcana), 1, $arr_upago[0]);
				$upago     = date('Ymd',$mk_upago);
				$ban = $this->db->simple_query("UPDATE sclicont SET upago=${upago} WHERE numero=${dbcontrato} AND upago=${dbitupago}");
			}
			//Fin del contrato
		}

		if($tipo_doc=='F' && $numero[0]=='_'){
			$mSQL="UPDATE snte SET factura='' WHERE factura=${dbnumero}";
			$ban = $this->db->simple_query($mSQL);
		}

		$addlog = ($manual=='S')? " Nro.Manual: ${nromanual},":'';

		$id = $do->get('id');
		if($referen=='P') $doc = 'Pre-'.$doc;
		logusu('sfac',"${doc} ${tipo_doc}${numero} ELIMINADA, Total: ${totneto}, Renglones: ${renglones}, Articulos: ${totalcana}, Cliente: ${cod_cli}, Vend: ${vd}, Manual: ${manual},${addlog} id: ${id}");
	}

	function _post_print_update($do){
		$numero   = $do->get('numero');
		$tipo_doc = $do->get('tipo_doc');
		$nfiscal  = $do->get('nfiscal');
		$referen  = $do->get('referen');
		$nromanual= $do->get('nromanual');
		if($referen!='E' && $referen!='P' && ($tipo_doc=='F' || $tipo_doc='D')){
			$transac  = $do->get('transac');
			$dbttipo  = $this->db->escape($tipo_doc.'C');
			$dbnumero = $this->db->escape($numero);
			$dbtransac= $this->db->escape($transac);

			$data  = array('nfiscal' => $nfiscal);
			if(!empty($nromanual)) $data['nromanual'] = $nromanual;
			$where = "numero=${dbnumero} AND tipo_doc=${dbttipo} AND transac=${dbtransac}";
			$sql   = $this->db->update_string('smov', $data, $where);
			$this->db->simple_query($sql);
		}

		$doc = ($tipo_doc=='D')? 'Devolucion' : 'Factura' ;
		if($referen=='P') $doc = 'Pre-'.$doc;
		logusu('sfac',"${doc} ${tipo_doc}${numero} IMPRESO, Control: ${nfiscal}");
	}

	function _valoresreparto($idreparto){
		$row = $this->datasis->damerow("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfac WHERE reparto=${idreparto}");
		if(!empty($row)){
			$peso    = floatval($row['peso']);
			$paradas = floatval($row['parada']);
			$cana    = floatval($row['cana']);

			$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
			FROM sfac   AS a
			JOIN sitems AS b ON a.id=b.id_sfac
			JOIN sinv   AS c ON b.codigoa=c.codigo
			WHERE a.reparto=${idreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

			$mSQL = "UPDATE reparto SET peso=${peso}, paradas=${paradas}, facturas=${cana}, volumen=${volumen} WHERE id=${idreparto}";
			$this->db->simple_query($mSQL);
		}
	}

	//******************************************************************
	//Llena campos en dolares
	function dolarizacampos($transac,$referen){
		$tasa	   = $this->datasis->tasafechaeu();
		$decimales = $this->datasis->decimalesdolar();

		// Llena sfac
		$mSQL="
			UPDATE sfac
			SET
			ivad        = ROUND(IF(iva=0,0,iva/$tasa),$decimales),
			iniciald    = ROUND(IF(inicial=0,0,inicial/$tasa),$decimales),
			totalsd     = ROUND(IF(totals=0,0,totals/$tasa),$decimales),
			totalgd     = ROUND(IF(totalg=0,0,totalg/$tasa),$decimales),
			comicald    = ROUND(IF(comicald=0,0,comical/$tasa),$decimales),
			exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
			tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
			reducidad   = ROUND(IF(reducida=0,0,reducida/$tasa),$decimales),
			sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$tasa),$decimales),
			montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
			monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
			monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
			reivad      = ROUND(IF(reiva=0,0,reiva/$tasa),$decimales),
			comiadid    = ROUND(IF(comiadi=0,0,comiadi/$tasa),$decimales),
			pagacond    = ROUND(IF(pagacon=0,0,pagacon/$tasa),$decimales),
			basecomid   = ROUND(IF(basecomi=0,0,basecomi/$tasa),$decimales),
			dolarcambio = $tasa
			WHERE transac='$transac'";
			
		$this->db->query($mSQL);
		
		//**************************************************************
		//Llena sitems
		$mSQL="
			UPDATE sitems
			SET
			precad      = ROUND(IF(preca=0,0,preca/$tasa),$decimales),
			totad       = ROUND(IF(tota=0,0,tota/$tasa),$decimales),
			costod      = ROUND(IF(costo=0,0,costo/$tasa),$decimales),
			ultimod     = ROUND(IF(ultimo=0,0,ultimo/$tasa),$decimales),
			pvpd        = ROUND(IF(pvp=0,0,pvp/$tasa),$decimales),
			mostradod   = ROUND(IF(mostrado=0,0,mostrado/$tasa),$decimales),
			precio4d    = ROUND(IF(precio4=0,0,precio4/$tasa),$decimales),
			dolarcambio = $tasa
			
			WHERE transac='$transac'";
			
		$this->db->query($mSQL);
		
		//**************************************************************
		//Llena smov
		if($referen=='C'){
			$mSQL="
				UPDATE smov
				SET
				montod      = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
				impuestod   = ROUND(IF(impuesto=0,0,impuesto/$tasa),$decimales),
				abonosd     = ROUND(IF(abonos=0,0,abonos/$tasa),$decimales),
				cambiod     = ROUND(IF(cambio=0,0,cambio/$tasa),$decimales),
				reteivad    = ROUND(IF(reteiva=0,0,reteiva/$tasa),$decimales),
				montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
				monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
				monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
				tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
				reducidad   = ROUND(IF(reducida=0,0,reducida/$tasa),$decimales),
				sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$tasa),$decimales),
				exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
				rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$tasa),$decimales),
				dolarcambio = $tasa
				WHERE transac='$transac'";
				$this->db->query($mSQL);
		}
		
		//**************************************************************
		//Llena sfpa
		if($referen=='E'){
			$mSQL="
				UPDATE sfpa
				SET
				montod      = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
				cambiod     = ROUND(IF(cambio=0,0,cambio/$tasa),$decimales),
				montodivd   = ROUND(IF(montodiv=0,0,montodiv/$tasa),$decimales),
				dolarcambio = $tasa
				WHERE transac='$transac'";
				$this->db->query($mSQL);
		}
	}


	//******************************************************************
	//Llena campos en dolares
	//
	function dolarizahotel($transac,$snteu){
		// Determina si viene del hotel
		$snte = $this->datasis->damereg('SELECT * FROM snte WHERE numero="'.$snteu.'"');
		$localiza = $snte['localiza'];

		if (empty($localiza)) return;
		
		$dbtransac  = $this->db->escape($transac);
		$dblocaliza = $this->db->escape($localiza);
		$cod_cli    = $snte['cod_cli'];
		$dbcod_cli  = $this->db->escape($cod_cli);
		$tasa	    = $snte['dolarcambio']; //$this->datasis->tasafecha();
		$decimales  = 2;                    //$this->datasis->decimalesdolar();

		//Llena sfac
		$mSQL="
			UPDATE sfac
			SET
			ivad        = ROUND(IF(iva=0,0,iva/$tasa),$decimales),
			iniciald    = ROUND(IF(inicial=0,0,inicial/$tasa),$decimales),
			totalsd     = ROUND(IF(totals=0,0,totals/$tasa),$decimales),
			totalgd     = ROUND(IF(totalg=0,0,totalg/$tasa),$decimales),
			comicald    = ROUND(IF(comicald=0,0,comical/$tasa),$decimales),
			exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
			tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
			reducidad   = ROUND(IF(reducida=0,0,reducida/$tasa),$decimales),
			sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$tasa),$decimales),
			montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
			monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
			monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
			reivad      = ROUND(IF(reiva=0,0,reiva/$tasa),$decimales),
			comiadid    = ROUND(IF(comiadi=0,0,comiadi/$tasa),$decimales),
			pagacond    = ROUND(IF(pagacon=0,0,pagacon/$tasa),$decimales),
			basecomid   = ROUND(IF(basecomi=0,0,basecomi/$tasa),$decimales),
			dolarcambio = $tasa
			WHERE transac=${dbtransac}";
		$this->db->query($mSQL);
		
		//Llena sitems
		$mSQL="
			UPDATE sitems
			SET
			precad      = ROUND(IF(preca= 0,0, preca/$tasa),$decimales),
			totad       = ROUND(IF(tota = 0,0,  tota/$tasa),$decimales),
			costod      = ROUND(IF(costo= 0,0, costo/$tasa),$decimales),
			ultimod     = ROUND(IF(ultimo=0,0,ultimo/$tasa),$decimales),
			pvpd        = ROUND(IF(pvp   =0,0,   pvp/$tasa),$decimales),
			mostradod   = ROUND(IF(mostrado=0,0,mostrado/$tasa),$decimales),
			precio4d    = ROUND(IF(precio4=0,0,  precio4/$tasa),$decimales),
			dolarcambio = ${tasa}
			WHERE transac=${dbtransac}";
		$this->db->query($mSQL);
		
		//Llena smov
		$mSQL="
			UPDATE smov
			SET
			montod      = ROUND(IF(monto=0,0,monto/        ${tasa}),2),
			impuestod   = ROUND(IF(impuesto=0,0,impuesto/  ${tasa}),2),
			abonosd     = ROUND(IF(abonos=0,0,abonos/      ${tasa}),2),
			cambiod     = ROUND(IF(cambio=0,0,cambio/      ${tasa}),2),
			reteivad    = ROUND(IF(reteiva=0,0,reteiva/    ${tasa}),2),
			montasad    = ROUND(IF(montasa=0,0,montasa/    ${tasa}),2),
			monredud    = ROUND(IF(monredu=0,0,monredu/    ${tasa}),2),
			monadicd    = ROUND(IF(monadic=0,0,monadic/    ${tasa}),2),
			tasad       = ROUND(IF(tasa=0,0,tasa/          ${tasa}),2),
			reducidad   = ROUND(IF(reducida=0,0,reducida/  ${tasa}),2),
			sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/${tasa}),2),
			exentod     = ROUND(IF(exento=0,0,exento/      ${tasa}),2),
			rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/${tasa}),2),
			dolarcambio = ${tasa},
			localiza    = ${dblocaliza}
			WHERE transac='${transac}'";
		$this->db->query($mSQL);
		
		//Llena sfpa
		$mSQL="
			UPDATE sfpa
			SET
			montod      = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
			cambiod     = ROUND(IF(cambio=0,0,cambio/$tasa),$decimales),
			montodivd   = ROUND(IF(montodiv=0,0,montodiv/$tasa),$decimales),
			dolarcambio = $tasa
			WHERE transac='$transac'";
		$this->db->query($mSQL);

		// Cambia el cliente de CCIUD
		$mSQL="UPDATE smov SET cod_cli=${dbcod_cli} WHERE localiza=${dblocaliza} AND cod_cli='CCIUD'";
		$this->db->query($mSQL);

		// Cambia formas de pago
		$mSQL = "
		UPDATE smov a
		JOIN sfpa b ON a.transac=b.transac
		SET b.cod_cli=a.cod_cli
		WHERE a.localiza>${dblocaliza} AND a.cod_cli<>'CCIUD'";
		$this->db->query($mSQL);

		// Agrega Factura a smov
		$sfac = $this->datasis->damereg('SELECT numero, tipo_doc, totalg FROM sfac WHERE transac='.$dbtransac);
		$this->db->query('UPDATE sfac SET referen="C" WHERE transac='.$dbtransac);

		// Abona los Anticipos
		$monto   = $sfac['totalg'];
		$montond = $this->datasis->dameval('SELECT SUM(monto) monto FROM smov WHERE tipo_doc="ND" AND localiza='.$dblocaliza);
		$montond = floatval($montond);
		$monto  += $montond;

		$query = $this->db->query('SELECT id, transac, monto, abonos, monto-abonos saldo FROM smov WHERE tipo_doc="AN" AND localiza='.$dblocaliza);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				if ( $row->saldo  >= $monto ){
					$this->db->query('UPDATE smov SET abonos=abonos+'.$monto.' WHERE id='.$row->id);
					$monto = 0;
					break;
				}else{
					$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row->id);
					$monto = $monto - $row->saldo;
				}
			}
		}

		// Pasa la FC a cxc 
		$this->creacxc( $transac, $sfac['numero'], $sfac['tipo_doc'] );		
		$this->db->query('UPDATE smov SET abonos=monto-'.$monto.', localiza='.$dblocaliza.' WHERE numero="'.$sfac['numero'].'" AND transac='.$dbtransac);
		$this->db->query('UPDATE smov SET abonos=monto  WHERE tipo_doc="ND" AND localiza='.$dblocaliza);
		// Deberia eliminar de sfpa 
		$this->db->query('DELETE FROM sfpa WHERE tipo="PH" AND transac='.$dbtransac);

		//Fija la inicial
		$abonos = $this->datasis->dameval('SELECT abonos FROM smov WHERE tipo_doc="FC" AND numero="'.$sfac['numero'].'" AND transac='.$dbtransac);
		$this->db->query('UPDATE sfac SET inicial='.$abonos.' WHERE transac='.$dbtransac);

		
	}



	//******************************************************************
	// Crea una factura desde un pedido
	function creafrompfac($manual,$numero,$status=null){
		$this->_url = $this->url.'dataedit/insert';
		$color   = $this->input->post('color');
		$cprecio = $this->input->post('cprecio');

		// Tasa proyectada
		if ( $cprecio <> 'S' ) $cprecio = 'N';
		$proye  = $this->datasis->traevalor('PFACPROY','Usar tasa proyectada',     'PFAC');
		$tasap  = 1;
		
		if ($proye == 'S')
			$tasap = $this->datasis->tasafecha('','proyecta');

		$dbnumero = $this->db->escape($numero);
		$mSQL = "UPDATE pfac SET cprecio= '${cprecio}' WHERE numero=".$dbnumero;
		$this->db->query($mSQL);

		if($status=='insert'){
			// Arregla el vendedor
			$vd = $this->datasis->dameval('SELECT vd FROM pfac WHERE numero='.$dbnumero);
			if ( empty($vd)){
				$mSQL = '
				SELECT if(c.vendedor="", b.vendedor, c.vendedor ) vendedor
				FROM pfac a
				JOIN scli b ON a.cod_cli = b.cliente
				JOIN zona c ON b.zona = c.codigo
				WHERE a.numero = '.$dbnumero;
				$vd = $this->datasis->dameval($mSQL);
				if ( !empty($vd)){
					$this->db->query('UPDATE pfac SET vd='.$this->db->escape($vd).' WHERE numero='.$dbnumero);
				}
			}
		}

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','a.status','b.mmargen', 'a.vence'
		,'a.totals','a.observa','a.iva','a.totalg','TRIM(a.factura) AS factura','a.vd','c.almacen','a.bultos','a.prepara');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->join('vend AS c','c.vendedor=a.vd','left');
		$this->db->where('a.numero',$numero);
		$this->db->where_in('a.status',array('P','A','B'));
		$query = $this->db->get();

		if($query->num_rows() > 0 && ($status=='create' || $status=='insert')){
			$row = $query->row();
			// En proceso no se debe facturar
			if ( $row->prepara == 'P' ){
				echo 'Pedido en proceso de Preparacion';
				return;
			}
			if(empty($row->factura) || $row->status=='B'){
				$tipoprec = $this->tipopre($row->tipo);
				$_POST=array(
					'btn_submit' => 'Guardar',
					'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
					'cajero'     => trim($this->secu->getcajero()),
					'vd'         => (empty($row->vd))? trim($this->secu->getvendedor()) :  trim($row->vd),
					'almacen'    => (empty($row->almacen))? trim($this->secu->getalmacen()) : trim($row->almacen),
					'tipo_doc'   => 'F',
					'factura'    => '',
					'cod_cli'    => $row->cod_cli,
					'sclitipo'   => $tipoprec,
					'nombre'     => rtrim($row->nombre),
					'observa'    => rtrim($row->observa),
					'rifci'      => $row->rifci,
					'direc'      => rtrim($row->direc),
					'totals'     => $row->totals,
					'iva'        => $row->iva,
					'totalg'     => $row->totalg,
					'pfac'       => $numero,
					'descuento'  => floatval($row->mmargen)
				);

				if ( !empty($row->vence) )
					$_POST['vence'] = $row->vence;

				// Actualiza los precios al del dia
				if ( $proye == 'S') {
					$itsel=array('a.codigoa','b.descrip AS desca','a.cana - a.entregado AS cana',
					'a.preca','a.tota','b.iva','b.modides','b.maxven','b.minven',
					'ROUND(b.preciod1*100*'.$tasap.'/(100+b.iva),2) AS precio1',
					'ROUND(b.preciod2*100*'.$tasap.'/(100+b.iva),2) AS precio2',
					'ROUND(b.preciod3*100*'.$tasap.'/(100+b.iva),2) AS precio3',
					'ROUND(b.preciod4*100*'.$tasap.'/(100+b.iva),2) AS precio4',
					'b.tipo','b.peso','b.lote', 'c.margen AS dgrupo','a.lote loteit');
				} else {
					$itsel=array('a.codigoa','b.descrip AS desca','a.cana - a.entregado AS cana',
					'a.preca','a.tota','b.iva','b.modides','b.maxven','b.minven',
					'ROUND(b.precio1*100/(100+b.iva),2) AS precio1',
					'ROUND(b.precio2*100/(100+b.iva),2) AS precio2',
					'ROUND(b.precio3*100/(100+b.iva),2) AS precio3',
					'ROUND(b.precio4*100/(100+b.iva),2) AS precio4',
					'b.tipo','b.peso','b.lote','c.margen AS dgrupo','a.lote loteit');
				}

				$this->db->select($itsel);
				$this->db->from('itpfac AS a');
				$this->db->join('sinv  AS b','b.codigo=a.codigoa');
				$this->db->join('grup  AS c','c.grupo=b.grupo','left');
				$this->db->where('a.numa',$numero);
				$this->db->where('a.cana >',0);
				$this->db->where('a.cana > a.entregado');
				if($color!=false){
					$this->db->where('b.color',$color);
				}
				$orden = $this->datasis->traevalor('SFACORDENIT','ORDEN DE LOS ARTICULOS ','SFAC');
				if($orden == 'alterno'){
					$this->db->orderby('b.alterno');
				}else{
					$this->db->orderby('a.codigoa');
				}

				$i=0;
				$qquery = $this->db->get();
				foreach ($qquery->result() as $itrow){
					$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]     = rtrim($itrow->loteit);
					if( $itrow->lote == 'S' && empty($itrow->loteit) ){
						//Busca lote disponible y si tiene precio marcado
						$lote = $this->datasis->dameval('SELECT lote FROM lotesinv WHERE existen>0 AND codigo='.$this->db->escape(rtrim($itrow->codigoa)).' ORDER BY vence DESC LIMIT 1');
						$_POST["lote_${i}"]  = $lote;
					}
					$_POST["desca_${i}"]    = rtrim($itrow->desca);
					$_POST["cana_${i}"]     = $itrow->cana;

					$descufijo=floatval($itrow->dgrupo)/100;
					if($descufijo>1) $descufijo = 0;

					// Actualiza los precios al del dia
					if($cprecio == 'S'){
						$obj='precio'.$tipoprec;
						$_POST["preca_${i}"] = $itrow->$obj;
						$_POST["tota_${i}"]  = $itrow->$obj*$itrow->cana;
					}else{
						$_POST["preca_${i}"] = $itrow->preca;
						$_POST["tota_${i}"]  = $itrow->tota;
					}
					$_POST["precio1_${i}"]     = $itrow->precio1;
					$_POST["precio2_${i}"]     = $itrow->precio2;
					$_POST["precio3_${i}"]     = $itrow->precio3;
					$_POST["precio4_${i}"]     = $itrow->precio4;
					$_POST["descu_${i}"]       = 0;
					$_POST["itiva_${i}"]       = $itrow->iva;
					$_POST["sinvpeso_${i}"]    = $itrow->peso;
					$_POST["sinvtipo_${i}"]    = $itrow->tipo;
					$_POST["detalle_${i}"]     = '';
					$_POST["combo_$i"]         = '';
					$_POST["sinvmodides_${i}"] = $itrow->modides;
					$_POST["sinvmaxven_${i}"]  = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"]  = floatval($itrow->minven);
					$i++;
				}

				// SFAC
				$_POST['bultos'] = $row->bultos;
				$_POST['origen'] = 'PFAC';

				$i = 0;
				$_POST["tipo_${i}"]    = '';
				$_POST["num_ref_${i}"] = '';
				$_POST["banco_${i}"]   = '';
				$_POST["monto_${i}"]   = 0;

				$this->_modifica = true;
				$this->dataedit();

			}else{
				echo 'Pedido ya facturado';
			}
		}else{
			echo 'Pedido cerrado o ya fue facturado '.$status;
		}
	}
	
	//******************************************************************
	// Crea una factura desde una encomienda
	function creafromencom($manual,$numero,$status='insert'){
		//$numero = $this->uri->segment(5);
		$this->_url = $this->url.'dataedit/insert';
		$color   = $this->input->post('color');
		$cprecio = $this->input->post('cprecio');
		$id		 = $this->input->post('mid');
		$porcen  = $this->input->post('porcentaje');

		$sel=array('a.id','a.sucursal','a.fecha','a.reparto','a.factura','b.rifci','b.dire11 AS direc','a.ruta','a.codcli_org','a.nomcli_org','a.origen','b.mmargen',
		'a.destino','a.dirdes','a.anula','a.nrofact','a.tipo','a.cant','a.envio','a.fecent','a.fecrec','SUM(a.subtotal)','a.iva','SUM(a.total) total','a.usuario','a.estampa','a.hora','a.entregado');
		$this->db->select($sel);
		$this->db->from('encom AS a');
		$this->db->join('scli AS b','a.codcli_org=b.cliente');
		$this->db->where('a.id IN('.implode($id,',').')');
		$this->db->groupby('a.codcli_org');
		$query = $this->db->get();

		if($query->num_rows() == 1 && $status=='insert'){
			$row = $query->row();
	
			if($row->factura == ''){

				if($porcen <> ''){
					$totalizar = $row->total*$porcen;
					$totalizar2 = $totalizar/100;

					$_POST=array(
						'btn_submit' => 'Guardar',
						'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
						'cajero'     => '01',
						'vd'         => '003',
						'almacen'    => '0001',
						'tipo_doc'   => 'F',
						'factura'    => '',
						'cod_cli'    => $row->codcli_org,
						'sclitipo'   => '1',
						'nombre'     => rtrim($row->nomcli_org),
						'observa'    => 'Facturado de encomiendas '.implode($id,','),
						'rifci'      => $row->rifci,
						'direc'      => rtrim($row->direc),
						'totals'     => $totalizar2,
						'iva'        => 0,
						'totalg'     => $totalizar2,
						'encom'      => implode($id,','),
						'descuento'  => 0
					);

					// Actualiza los precios al del dia
					$itsel=array('a.codigo','a.grupo','a.descrip');

					$this->db->select($itsel);
					$this->db->from('sinv AS a');
					$this->db->where('a.codigo = "FLETE"');
					
			
					$i=0;
					$qquery = $this->db->get();
					foreach ($qquery->result() as $itrow){
						$_POST["codigoa_${i}"]  = rtrim($itrow->codigo);
						$_POST["lote_${i}"]     = '';

						$_POST["desca_${i}"]    = rtrim($itrow->descrip);
						$_POST["cana_${i}"]     = '1';

						// Actualiza los precios al del dia
						
						$_POST["preca_${i}"] = $totalizar2;
						$_POST["tota_${i}"]  = $totalizar2;
							
						$_POST["precio1_${i}"]     = $totalizar2;
						$_POST["precio2_${i}"]     = $totalizar2;
						$_POST["precio3_${i}"]     = $totalizar2;
						$_POST["precio4_${i}"]     = $totalizar2;
						$_POST["descu_${i}"]       = 0;
						$_POST["itiva_${i}"]       = 0;
						$_POST["sinvpeso_${i}"]    = '';
						$_POST["sinvtipo_${i}"]    = '';
						$_POST["detalle_${i}"]     = '';
						//$_POST["combo_$i"]         = '';
						//$_POST["sinvmodides_${i}"] = $itrow->modides;
						//$_POST["sinvmaxven_${i}"]  = floatval($itrow->maxven);
						//$_POST["sinvminven_${i}"]  = floatval($itrow->minven);
						$i++;
					}

					// SFAC
					$_POST['bultos'] = '1';
					$_POST['origen'] = 'ENCOM';

					$i = 0;
					$_POST["tipo_${i}"]    = '';
					$_POST["num_ref_${i}"] = '';
					$_POST["banco_${i}"]   = '';
					$_POST["monto_${i}"]   = 0;

					$this->_modifica = true;
					$this->dataedit();
						
					//$fact = strval($this->datasis->dameval('SELECT numero FROM sfac WHERE observa <> "" AND MID(observa,26,20) ='.$id));

					//$factura ="UPDATE encom SET factura='S' WHERE id IN(".implode($id,',').")";
					//$this->db->query($factura);

				}else{
					echo 'Debe colocar el porcentaje para facturar!';
				}	
			}else{
				echo 'Esta encomienda ya fue facturada ';
			}
		} elseif($query->num_rows > 1){
			echo 'Solo se pueden facturar varias encomiendas del mismo cliente';
		} else {
			echo 'Esta encomienda ya fue facturada ';
		}

	}

	//******************************************************************
	// Crea una factura desde hotel
	function creafromhres($manual,$numero,$status=null){
		$this->_url = $this->url.'dataedit/insert';
		$id         = intval($numero);
		if ( $id < 1 ){
			$rt=array(
				'status' => 'C',
				'mensaje'=> 'Nota de entrega no encontrada',
				'pk'     => '',
				'manual' => '',
				'vuelto' => 0.00
			);
			echo json_encode($rt);
			return;
		}
		$numero = $this->datasis->dameval('SELECT numero FROM snte WHERE id='.$id);

		$complemen = $this->datasis->dameval("SELECT SUM(importe) FROM itsnte a WHERE a.numero='${numero}'");
		if( $complemen == 0){
			$rt=array(
				'status' => 'C',
				'mensaje'=> 'Cuenta complementaria, no se factura',
				'pk'     => '',
				'manual' => '',
				'vuelto' => 0.00
			);
			echo json_encode($rt);
			return true;
		}
		$snte       = $this->datasis->damereg("SELECT * FROM snte WHERE id='${id}'");
		$dblocaliza = $this->db->escape($snte['localiza']);
		$hres = $this->datasis->damereg('SELECT * FROM hres WHERE localiza="'.$snte['localiza'].'"');;
		$observa = '';
		if (!empty($hres)){
			$observa  = "H: ".$hres['nombre'].' '.$hres['apellido']."\n";
			$observa .= 'IN: '.substr(dbdate_to_human($hres['checkin']),0,10).' OU: '.substr(dbdate_to_human($hres['checkout']),0,10)."\n";
		}

		$sel=array(
		'a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen',
		'a.stotal AS totals','a.impuesto AS iva','a.gtotal AS totalg',
		'TRIM(a.factura) AS factura','a.vende AS vd','c.almacen','localiza'
		);
		$this->db->select($sel);
		$this->db->from('snte AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->join('vend AS c','c.vendedor=a.vende','left');
		$this->db->where('a.numero',$numero);
		$this->db->where('a.tipo','E');
		$query = $this->db->get();

		if ($query->num_rows() > 0){
			$row = $query->row();
			if(empty($row->factura)){
				$_POST=array(
					'btn_submit' => 'Guardar',
					'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
					'cajero'     => $this->secu->getcajero(),
					'vd'         => (empty($row->vd))? $this->secu->getvendedor() :  $row->vd,
					'almacen'    => (empty($row->almacen))? $this->secu->getalmacen() : $row->almacen,
					'tipo_doc'   => 'F',
					'factura'    => '',
					'cod_cli'    => $row->cod_cli,
					'sclitipo'   => $row->tipo,
					'nombre'     => rtrim($row->nombre),
					'rifci'      => $row->rifci,
					'direc'      => rtrim($row->direc),
					'totals'     => $row->totals,
					'iva'        => $row->iva,
					'totalg'     => $row->totalg,
					'snte'       => $numero,
					'snteu'      => $numero,
					'descuento'  => floatval($row->mmargen),
					'observa'    => $observa,
					'referen'    => 'M'
				);

				$mSQL ="
				SELECT codigoa, desca, 1 AS cana, SUM(tota) AS tota, 
					   SUM(tota) precio, iva, precio1, precio2, precio3, precio4, 
					   tipo, peso, modides, maxven, minven, lote, habit
				FROM (
					SELECT a.codigo AS codigoa, a.desca AS desca, 
						SUM(a.cana) AS cana,
						SUM(a.importe)  AS tota,
						SUM(a.imported) AS totad,
						a.precio, b.iva, 
						ROUND(b.precio1*100/(100+b.iva),2) AS precio1,
						ROUND(b.precio2*100/(100+b.iva),2) AS precio2,
						ROUND(b.precio3*100/(100+b.iva),2) AS precio3,
						ROUND(b.precio4*100/(100+b.iva),2) AS precio4,
						b.tipo,b.peso,b.modides,b.maxven,b.minven,a.lote, d.habit
					FROM snte   AS c
					JOIN itsnte      AS a ON a.numero=c.numero
					JOIN sinv        AS b ON b.codigo=a.codigo
					LEFT JOIN hcon   AS d ON c.localiza=d.numa AND a.hcon=d.id AND (d.factura IS NULL OR d.factura='') 
					WHERE a.numero='${numero}' 
					GROUP BY a.codigo, d.habit
				) aaa
				GROUP BY codigoa, habit
				HAVING cana > 0
				";
				$qquery = $this->db->query($mSQL);

				$i=0;
				foreach ($qquery->result() as $itrow){
					$_POST["codigoa_${i}"]     = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]        = rtrim($itrow->lote);
					$_POST["desca_${i}"]       = rtrim($itrow->desca);
					$_POST["cana_${i}"]        = $itrow->cana;
					$_POST["preca_${i}"]       = $itrow->precio;
					$_POST["tota_${i}"]        = $itrow->tota;
					$_POST["precio1_${i}"]     = $itrow->precio1;
					$_POST["precio2_${i}"]     = $itrow->precio2;
					$_POST["precio3_${i}"]     = $itrow->precio3;
					$_POST["precio4_${i}"]     = $itrow->precio4;
					$_POST["descu_${i}"]       = 0;
					$_POST["itiva_${i}"]       = $itrow->iva;
					$_POST["sinvpeso_${i}"]    = $itrow->peso;
					$_POST["sinvtipo_${i}"]    = $itrow->tipo;
					$_POST["detalle_${i}"]     = ''; //rtrim($itrow->desca);
					$_POST["combo_${i}"]       = '';
					$_POST["lote_${i}"]        = '';
					$_POST["sinvmodides_${i}"] = $itrow->modides;
					$_POST["sinvmaxven_${i}"]  = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"]  = floatval($itrow->minven);
					$i++;
				}

				// Determina si es a credito ...... SFPA
				$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N','SFAC'));
				if ($asumeigtf=='S'){
					if ($snte['parcial']=='S')
						$mSQL = 'SELECT SUM(tota) total FROM hcon WHERE factura="'.$numero.'" AND marca="S" AND numa='.$dblocaliza;
					else
						$mSQL = 'SELECT SUM(tota) total FROM hcon WHERE factura="'.$numero.'" AND codigoa<>"IGTF" AND numa='.$dblocaliza;
				} else {
					if ($snte['parcial']=='S')
						$mSQL = 'SELECT SUM(tota) total FROM hcon WHERE factura="'.$numero.'" AND marca="S" AND numa='.$dblocaliza;
					else
						$mSQL = 'SELECT SUM(tota) total FROM hcon WHERE factura="'.$numero.'" AND numa='.$dblocaliza;
				}

				$saldohcon = $this->datasis->dameval($mSQL);
				$_POST['origen'] = 'SNTE';
				$i = 0;

				$mSQL = 'UPDATE smov SET cod_cli='.$this->db->escape($row->cod_cli).' WHERE cod_cli="CCIUD" AND localiza='.$dblocaliza;
				$this->db->query($mSQL);
				if ( $saldohcon > 0 ){
					// Cambia los AN a la cuenta del cliente
					$_POST["referen"] = 'C';
				} else {
					$_POST["tipo_${i}"]    = 'PH';
					$_POST["num_ref_${i}"] = $row->totalg;
					$_POST["banco_${i}"]   = 'CCIUDAD';
					$_POST["monto_${i}"]   = $row->totalg;
					$_POST["igtf_${i}"]    = 0;
				}
//var_dump($_POST);die();
				$this->dataedit();
			}else{
				$rt=array(
					'status' => 'B',
					'mensaje'=> 'Nota de entrega ya facturada',
					'pk'     => '',
					'manual' => '',
					'vuelto' => 0.00
				);
				echo json_encode($rt);
			}
		}else{
			$rt=array(
				'status' => 'B',
				'mensaje'=> 'Nota de entrega no encontrada o cerrada',
				'pk'     => '',
				'manual' => '',
				'vuelto' => 0.00
			);
			echo json_encode($rt);

		}
	}


	//******************************************************************
	// Crea una factura desde un presupuesto
	//
	function creafromspre($manual, $numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen','a.totals','a.iva','a.totalg','a.moneda');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();
		$cambio = 1;

		if ($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();
			if ( $row->moneda = 'USD' ){
				//$cambio = $this->datasis->tasafecha('','referencia');
			}
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => $this->secu->getcajero(),
				'vd'         => $this->secu->getvendedor(),
				'almacen'    => $this->secu->getalmacen(),
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $row->cod_cli,
				'sclitipo'   => $row->tipo,
				'nombre'     => rtrim($row->nombre),
				'rifci'      => $row->rifci,
				'direc'      => rtrim($row->direc),
				'totals'     => round($row->totals*$cambio,2),
				'iva'        => round($row->iva*$cambio,2),
				'totalg'     => round($row->totalg*$cambio,2),
				'pfac'       => $numero,
				'spre'       => $numero,
				'bultos'     => 0,
				'descuento'  => floatval($row->mmargen)
			);

			$itsel=array(
				'a.codigo',
				'b.descrip AS desca',
				'a.cana',
				'a.preca - a.descu preca',
				'a.descu',
				'a.importe AS tota',
				'b.iva',
				'b.precio1',
				'b.precio2',
				'b.precio3',
				'b.precio4',
				'b.tipo',
				'b.peso',
				'a.recurso',
				'a.detalle',
				'b.modides',
				'b.maxven',
				'b.minven'
			);
			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('b.activo','S');
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;

			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]  = rtrim($itrow->codigo);
				$_POST["lote_${i}"]     = '0';
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;
				$_POST["preca_${i}"]    = round($itrow->preca*$cambio,2);
				$_POST["tota_${i}"]     = round($itrow->tota*$cambio,2);
				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["descu_${i}"]    = 0;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["detalle_${i}"]  = $itrow->detalle;
				$_POST["combo_${i}"]    = '';
				$_POST["recurso_${i}"]  = $itrow->recurso;
				
				$_POST["sinvmodides_${i}"] = $itrow->modides;
				$_POST["sinvmaxven_${i}"]  = floatval($itrow->maxven);
				$_POST["sinvminven_${i}"]  = floatval($itrow->minven);
				$i++;
			}

			//sfpa
			$_POST['origen'] = 'SPRE';
			$i=0;
			$_POST["tipo_${i}"]      = '';
			$_POST["num_ref_${i}"]   = '';
			$_POST["banco_${i}"]     = '';
			$_POST["monto_${i}"]     = 0;

			$this->_modifica = true;
			$this->dataedit();
		}else{
			echo 'Presupuesto no existe';
		}
	}

	//******************************************************************
	// Crea una factura desde un presupuesto a la sucursal
	function insertfromsprep($numero){
		// Mira si ya fue facturado
		$mSQL = "SELECT COUNT(*) FROM sfac WHERE tipo_doc='F' AND spre = ".$this->db->escape($numero);
		$hay  = $this->datasis->dameval($mSQL);
		if ( $hay > 0){
			echo "<h1>Presupuesto ya facturado</h1>";
			return;
		}
		
		$mSQL = '
			SELECT cod_cli 
			FROM spre 
			WHERE numero='.$this->db->escape($numero);
		$cod_cli   = $this->datasis->dameval($mSQL);
		$dbcod_cli = $this->db->escape($cod_cli);
		$dbsucu    = $this->load->database('sucursal',TRUE);

		// Revisa si el cliente esta en la sucursal
		$this->sucupasacli($dbsucu, $cod_cli);

		$cdolar = $this->datasis->tasafechaeu(date('Y-m-d'),'oficial'); 

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg','a.vence','a.moneda');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();
		$cambio = 1;

		if ($query->num_rows() > 0 ){
			$usr   = $this->session->userdata('usuario');
			$dbusr = $this->db->escape($usr);
			
			$fecha = date('Y-m-d');
			$hora  = date('H:i:s');
			
			$numerof  = $this->datasis->fprox_numero('nsfac',  8,'sucursal');
			$transacf = $this->datasis->fprox_numero('ntransa',8,'sucursal');

			$estampa = date('Y-m-d');

			$row  = $query->row();
			$data = array(
				'tipo_doc' => 'F',
				'numero'   => $numerof,
				'maestra'  => $numerof,
				'transac'  => $transacf,
				'fecha'    => $fecha,
				'cajero'   => $this->secu->getcajero(),
				'vd'       => $this->secu->getvendedor(),
				'almacen'  => $this->secu->getalmacen(),
				'tipo_doc' => 'F',
				'referen'  => 'C',
				'factura'  => '',
				'orden'    => '',
				'sclisucu' => '0',
				'cod_cli'  => $row->cod_cli,
				'nombre'   => rtrim($row->nombre),
				'rifci'    => $row->rifci,
				'direc'    => rtrim($row->direc),
				'totals'   => round($row->totals/$cdolar,2),
				'totalsd'  => round($row->totals/$cdolar,2),
				'iva'      => 0,
				'inicial'  => 0,
				'peso'     => 0,
				'totalg'   => round($row->totals/$cdolar,2),
				'totalgd'  => round($row->totals/$cdolar,2),
				'spre'     => $numero,
				'zona'     => $this->datasis->traevalor('ZONAXDEFECTO','Zona por defecto','SFAC'),
				'bultos'   => 0,
				'vence'    => $hora,
				'estampa'  => $estampa,
				'usuario'  => $usr,
				'hora'     => date('H:i:s'),
			);
			$dbsucu->insert('sfac',$data);
			$id_sfac = $dbsucu->insert_id();
			
			$itsel=array(
				'a.codigo',
				'IF(MID(b.tipo,1,1)="S", a.desca, b.descrip) AS desca',
				'a.cana',
				'a.preca',
				'a.precad',
				'a.importe AS tota',
				'b.iva',
				'b.precio1',
				'b.precio4',
				'b.preciod1',
				'b.preciod4',
				'b.base1',
				'b.based1',
				'b.tipo',
				'b.peso',
				'a.recurso',
				'a.detalle',
				'b.pond',
				'b.ultimo',
				'b.pondd',
				'b.ultimod',
				'b.minven'
			);

			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('b.activo','S');
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i = 0;

			foreach ($qquery->result() as $itrow){
				$data = [
					'tipoa'       => 'F',
					'numa'        => $numerof,
					'codigoa'     => rtrim($itrow->codigo),
					'lote'        => '0',
					'desca'       => rtrim($itrow->desca),
					'cana'        => $itrow->cana,
					'preca'       => round($itrow->preca/$cdolar,2),
					'tota'        => round($itrow->tota/$cdolar,2),
					'iva'         => 0,
					'fecha'       => $fecha,
					'vendedor'    => $this->secu->getvendedor(),
					'precio4'     => $itrow->preciod4,
					'descu'       => 0,
					'detalle'     => $itrow->detalle,
					'combo'       => '',
					'recurso'     => $itrow->recurso,
					'transac'     => $transacf,
					'estampa'     => $estampa,
					'usuario'     => $usr,
					'hora'        => $hora,
					'id_sfac'     => $id_sfac,
					'costo'       => $itrow->pondd,
					'ultimo'      => $itrow->ultimod,
					'pvp'         => $itrow->based1,
					'comision'    => 0,
					'cajero'      => $this->secu->getcajero(),
					'precad'      => round($itrow->preca/$cdolar,2),
					'totad'       => round($itrow->tota/$cdolar,2),
					'costod'      => round($itrow->pond/$cdolar,2),
					'ultimod'     => round($itrow->ultimo/$cdolar,2),
					'pvpd'        => round($itrow->base1/$cdolar,2),
					'precio4d'    => round($itrow->precio4/$cdolar,2),
					'dolarcambio' => $cdolar,
				];
				$dbsucu->insert('sitems',$data);
				$this->datasis->sinvcarga(rtrim($itrow->codigo), '0001', -$itrow->cana);
			};

			$mSQL="
			INSERT IGNORE INTO smov (cod_cli,numero,nombre,dire1,dire2,tipo_doc,fecha, monto,impuesto,
				abonos,vence,tipo_ref,num_ref,usuario,estampa,hora,transac,observa1,montasa,monredu,
				monadic,tasa,reducida,sobretasa,exento,vendedor,reduiva,rebamonto,reteiva)
			SELECT
				a.cod_cli,a.numero,b.nombre,
				b.dire11 AS dire1,
				b.dire12 AS dire2,
				IF(a.tipo_doc='D','NC','FC') AS tipo_doc,
				a.fecha,
				a.totalg AS monto,
				a.iva AS impuesto,
				0 AS abonos,
				a.vence,
				IF(a.tipo_doc='D','DV','FC') AS tipo_ref,
				a.numero AS num_ref,
				a.usuario,
				a.estampa,
				a.hora,
				a.transac,
				'' AS observa1,
				a.montasa ,a.monredu ,a.monadic ,a.tasa ,a.reducida ,
				a.sobretasa, a.exento,a.vd,
				a.reduiva,a.rebamonto, 0 AS reteiva
			FROM sfac AS a
			JOIN scli AS b ON a.cod_cli=b.cliente
			WHERE a.transac='${transacf}' AND a.numero='${numerof}' AND a.tipo_doc='F'";
			$dbsucu->query($mSQL);

			//Marca el presupuesto
			$mSQL = "UPDATE spre SET nsucu='".'S'.substr($numerof,-7)."' WHERE numero=".$this->db->escape($numero);
			$this->db->query($mSQL);

			// Crea la transferencia
			$nstraf = $this->datasis->fprox_numero('nstra',  8,'sucursal');
			$nstra  = $this->datasis->fprox_numero('nstra');

			// Transferencia en la sucursal
			$data = [
				'numero'  => $nstraf,
				'fecha'   => $fecha,
				'envia'   =>'PRIN',
				'recibe'  => '0001',
				'observ1' => 'Presupuesto '.$numero.' Factura:'.$numerof, 
				'usuario' => $usr,
				'estampa' => $estampa,
				'hora'    => $hora,
				'transac'  => $transacf,
			];
			$dbsucu->insert('stra',$data);
			$id_insertf = $dbsucu->insert_id();

			$transac = $this->datasis->fprox_numero('ntransa');
			// Transferencia en la local
			$data = [
				'numero'  => $nstra,
				'fecha'   => $fecha,
				'envia'   =>'0001',
				'recibe'  => 'SUCU',
				'observ1' => 'Presupuesto '.$numero.' Factura:'.$numerof, 
				'usuario' => $usr,
				'estampa' => $estampa,
				'hora'    => $hora,
				'transac' => $transac,
			];
			$this->db->insert('stra',$data);
			$id_insert = $this->db->insert_id();

			// Guarda el detalle  
			$mSQL="INSERT INTO itstra (numero,codigo,descrip,cantidad)
				SELECT '${nstraf}',a.codigoa, b.descrip, a.cana 
				FROM sitems a 
				JOIN sinv   b ON a.codigoa=b.codigo 
				WHERE a.tipoa='F' AND a.numa='${numerof}'";
			$dbsucu->query($mSQL);
				
			$mSQL="INSERT INTO itstra (numero,codigo,descrip,cantidad)
				SELECT '${nstra}',a.codigo, b.descrip, a.cana 
				FROM itspre a 
				JOIN sinv   b ON a.codigo=b.codigo 
				WHERE a.numero='${numero}'";
			$this->db->query($mSQL);
			
			echo 'Presupuesto transferido';
		}else{
			echo 'Presupuesto no existe';
		}
	}


	//******************************************************************
	// Crea una devolucion desde un presupuesto a la sucursal
	function devfromsprep($numero){
		// Mira fue facturado
		$spre = $this->datasis->damereg("SELECT * FROM spre WHERE numero=".$this->db->escape($numero));

		if (empty($spre['nsucu'])){
			echo "Presupuesto no faturado";
			return;
		}
		$numerof = str_replace('S','0',$spre['nsucu']);
		$cod_cli   = $spre['cod_cli'];
		$dbcod_cli = $this->db->escape($cod_cli);

		$dbsucu   = $this->load->database('sucursal',TRUE);
		$cdolar   = $this->datasis->tasafechaeu(date('Y-m-d'),'oficial'); 

		$qq = $dbsucu->query('SELECT transac FROM sfac WHERE tipo_doc="F" AND numero="'.$numerof.'"');
		$rr = $qq->row_array();
		$transacf = $rr[key($rr)];

		$dbsucu->query('DELETE FROM sfac   WHERE transac=?',[$transacf]);
		$dbsucu->query('DELETE FROM sitems WHERE transac=?',[$transacf]);
		$dbsucu->query('DELETE FROM smov   WHERE transac=?',[$transacf]);
		$mSQL = 'DELETE FROM itstra WHERE numero=(SELECT numero FROM stra WHERE transac=?)';
		$dbsucu->query($mSQL,[$transacf]);
		$dbsucu->query('DELETE FROM stra   WHERE transac=?',[$transacf]);
		
		$this->db->select(['a.codigo','a.cana']);
		$this->db->from('itspre AS a');
		$this->db->join('sinv AS b','b.codigo=a.codigo');
		$this->db->where('a.numero',$spre['numero']);
		$this->db->where('a.cana >','0');
		$qquery = $this->db->get();
		foreach ($qquery->result() as $itrow){
			$this->datasis->sinvcarga(rtrim($itrow->codigo), '0001', $itrow->cana);
		};

		//Desmarca el presupuesto
		$mSQL = "UPDATE spre SET nsucu='' WHERE numero=".$this->db->escape($numero);
		$this->db->query($mSQL);

		$numstra = $this->datasis->dameval('SELECT numero FROM stra WHERE observ1 like "%'.$numerof.'%"');
		$this->db->query('DELETE FROM stra   WHERE numero=?',[$numstra]);
		$this->db->query('DELETE FROM itstra WHERE numero=?',[$numstra]);
		
		echo 'Factura eliminada';
		
	}


	//******************************************************************
	// Crea una factura desde un pedido a la sucursal
	function insertfromspfac($numero){
		// Mira si ya fue facturado
		$mSQL = "SELECT COUNT(*) FROM pfac WHERE factura!='' AND numero=".$this->db->escape($numero);
		$hay  = $this->datasis->dameval($mSQL);
		if ( $hay > 0){
			echo "<h1>Pedido ya facturado.</h1>";
			return;
		}
		
		$cod_cli   = $this->datasis->dameval('SELECT cod_cli FROM pfac WHERE numero='.$this->db->escape($numero));
		$dbcod_cli = $this->db->escape($cod_cli);
		$dbsucu    = $this->load->database('sucursal',TRUE);

		// Revisa si el cliente esta en la sucursal
		$this->sucupasacli($dbsucu, $cod_cli);

//echo "<h1>Prueba</h1>";
//return;

		$cdolar = $this->datasis->tasafechaeu(date('Y-m-d'),'oficial'); 

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg','a.vence');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();
		$cambio = 1;

		if ($query->num_rows() > 0 ){
			$usr   = $this->session->userdata('usuario');
			$dbusr = $this->db->escape($usr);
			
			$fecha = date('Y-m-d');
			$hora  = date('H:i:s');
			
			$numerof  = $this->datasis->fprox_numero('nsfac',  8,'sucursal');
			$transacf = $this->datasis->fprox_numero('ntransa',8,'sucursal');

			$estampa = date('Y-m-d');

			$row  = $query->row();
			$data = array(
				'tipo_doc' => 'F',
				'numero'   => $numerof,
				'maestra'  => $numerof,
				'transac'  => $transacf,
				'fecha'    => $fecha,
				'cajero'   => $this->secu->getcajero(),
				'vd'       => $this->secu->getvendedor(),
				'almacen'  => $this->secu->getalmacen(),
				'tipo_doc' => 'F',
				'referen'  => 'C',
				'factura'  => '',
				'orden'    => '',
				'sclisucu' => '0',
				'cod_cli'  => $row->cod_cli,
				'nombre'   => rtrim($row->nombre),
				'rifci'    => $row->rifci,
				'direc'    => rtrim($row->direc),
				'totals'   => round($row->totals/$cdolar,2),
				'totalsd'  => round($row->totals/$cdolar,2),
				'iva'      => 0,
				'inicial'  => 0,
				'peso'     => 0,
				'totalg'   => round($row->totals/$cdolar,2),
				'totalgd'  => round($row->totals/$cdolar,2),
				'spre'     => $numero,
				'zona'     => $this->datasis->traevalor('ZONAXDEFECTO','Zona por defecto','SFAC'),
				'bultos'   => 0,
				'vence'    => $hora,
				'estampa'  => $estampa,
				'usuario'  => $usr,
				'hora'     => date('H:i:s'),
			);
			$dbsucu->insert('sfac',$data);
			$id_sfac = $dbsucu->insert_id();
			
			$itsel=array(
				'a.codigoa codigo',
				'IF(MID(b.tipo,1,1)="S", a.desca, b.descrip) AS desca',
				'a.cana',
				'a.preca',
				'a.tota',
				'b.iva',
				'b.precio1',
				'b.precio4',
				'b.preciod1',
				'b.preciod4',
				'b.base1',
				'b.based1',
				'b.tipo',
				'b.peso',
				'b.pond',
				'b.ultimo',
				'b.pondd',
				'b.ultimod',
				'b.minven'
			);

			$this->db->select($itsel);
			$this->db->from('itpfac AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigoa');
			$this->db->where('a.numa',$numero);
			$this->db->where('b.activo','S');
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i = 0;

			foreach ($qquery->result() as $itrow){
				$data = [
					'tipoa'       => 'F',
					'numa'        => $numerof,
					'codigoa'     => rtrim($itrow->codigo),
					'lote'        => '0',
					'desca'       => rtrim($itrow->desca),
					'cana'        => $itrow->cana,
					'preca'       => round($itrow->preca/$cdolar,2),
					'tota'        => round($itrow->tota/$cdolar,2),
					'iva'         => 0,
					'fecha'       => $fecha,
					'vendedor'    => $this->secu->getvendedor(),
					'precio4'     => $itrow->preciod4,
					'descu'       => 0,
					'detalle'     => '',
					'combo'       => '',
					'recurso'     => '',
					'transac'     => $transacf,
					'estampa'     => $estampa,
					'usuario'     => $usr,
					'hora'        => $hora,
					'id_sfac'     => $id_sfac,
					'costo'       => $itrow->pondd,
					'ultimo'      => $itrow->ultimod,
					'pvp'         => $itrow->based1,
					'comision'    => 0,
					'cajero'      => $this->secu->getcajero(),
					'precad'      => round($itrow->preca/$cdolar,2),
					'totad'       => round($itrow->tota/$cdolar,2),
					'costod'      => round($itrow->pond/$cdolar,2),
					'ultimod'     => round($itrow->ultimo/$cdolar,2),
					'pvpd'        => round($itrow->base1/$cdolar,2),
					'precio4d'    => round($itrow->precio4/$cdolar,2),
					'dolarcambio' => $cdolar,
				];
				$dbsucu->insert('sitems',$data);
				$this->datasis->sinvcarga(rtrim($itrow->codigo), '0001', -$itrow->cana);
			};

			$mSQL="
			INSERT IGNORE INTO smov (cod_cli,numero,nombre,dire1,dire2,tipo_doc,fecha, monto,impuesto,
				abonos,vence,tipo_ref,num_ref,usuario,estampa,hora,transac,observa1,montasa,monredu,
				monadic,tasa,reducida,sobretasa,exento,vendedor,reduiva,rebamonto,reteiva)
			SELECT
				a.cod_cli,a.numero,b.nombre,
				b.dire11 AS dire1,
				b.dire12 AS dire2,
				IF(a.tipo_doc='D','NC','FC') AS tipo_doc,
				a.fecha,
				a.totalg AS monto,
				a.iva AS impuesto,
				0 AS abonos,
				a.vence,
				IF(a.tipo_doc='D','DV','FC') AS tipo_ref,
				a.numero AS num_ref,
				a.usuario,
				a.estampa,
				a.hora,
				a.transac,
				'' AS observa1,
				a.montasa ,a.monredu ,a.monadic ,a.tasa ,a.reducida ,
				a.sobretasa, a.exento,a.vd,
				a.reduiva,a.rebamonto, 0 AS reteiva
			FROM sfac AS a
			JOIN scli AS b ON a.cod_cli=b.cliente
			WHERE a.transac='${transacf}' AND a.numero='${numerof}' AND a.tipo_doc='F'";
			$dbsucu->query($mSQL);

			//Marca el pedido
			$mSQL = "UPDATE pfac SET factura='".'S'.substr($numerof,-7)."' WHERE numero=".$this->db->escape($numero);
			$this->db->query($mSQL);

			// Crea la transferencia
			$nstraf = $this->datasis->fprox_numero('nstra',  8,'sucursal');
			$nstra  = $this->datasis->fprox_numero('nstra');

			// Transferencia en la sucursal
			$data = [
				'numero'  => $nstraf,
				'fecha'   => $fecha,
				'envia'   =>'PRIN',
				'recibe'  => '0001',
				'observ1' => 'Pedido '.$numero.' Factura:'.$numerof, 
				'usuario' => $usr,
				'estampa' => $estampa,
				'hora'    => $hora,
				'transac'  => $transacf,
			];
			$dbsucu->insert('stra',$data);
			$id_insertf = $dbsucu->insert_id();

			$transac = $this->datasis->fprox_numero('ntransa');
			// Transferencia en la local
			$data = [
				'numero'  => $nstra,
				'fecha'   => $fecha,
				'envia'   =>'0001',
				'recibe'  => 'SUCU',
				'observ1' => 'Pedido '.$numero.' Factura:'.$numerof, 
				'usuario' => $usr,
				'estampa' => $estampa,
				'hora'    => $hora,
				'transac' => $transac,
			];
			$this->db->insert('stra',$data);
			$id_insert = $this->db->insert_id();

			// Guarda el detalle  
			$mSQL="INSERT INTO itstra (numero,codigo,descrip,cantidad)
				SELECT '${nstraf}',a.codigoa, b.descrip, a.cana 
				FROM sitems a 
				JOIN sinv   b ON a.codigoa=b.codigo 
				WHERE a.tipoa='F' AND a.numa='${numerof}'";
			$dbsucu->query($mSQL);
				
			$mSQL="INSERT INTO itstra (numero,codigo,descrip,cantidad)
				SELECT '${nstra}',a.codigo, b.descrip, a.cana 
				FROM itspre a 
				JOIN sinv   b ON a.codigo=b.codigo 
				WHERE a.numero='${numero}'";
			$this->db->query($mSQL);
			
			echo 'Pedido transferido';
		}else{
			echo 'Pedido no existe';
		}
	}

	//******************************************************************
	// Pasa el cliente a la sucursal
	function sucupasacli($dbsucu, $cod_cli){
		$dbcod_cli = $this->db->escape($cod_cli);
		// Revisa si el cliente esta en la sucursal
		$qq = $dbsucu->query('SELECT count(*) FROM scli WHERE cliente='.$dbcod_cli);
		$rr = $qq->row_array();
		$aa = $rr[key($rr)];

		if ( $aa == 0){
			$mSQL = '
			SELECT 	cliente,nombre,grupo,gr_desc,nit,formap,contacto,tipo,limite,credito,tolera,
					maxtole,socio,dire11,dire12,ciudad1,dire21,dire22,ciudad2,telefono,
					telefon2,zona,estado,pais,email,emailnoti,vendedor,porvend,cobrador,porcobr,
					repre,cirepre,ciudad,separa,copias,regimen,comisio,porcomi,rifci,observa,fecha1,
					fecha2,tiva,cuenta,canticipo,nomfis,riffis,mensaje,modifi,sucursal,
					mmargen,url,pin,fb,twitter,mercalib,upago,tarifa,tarimonto,aniversario,
					registrado,longitud,latitud,fpago,sada,visita,diastole,aplicacion,area,
					municipio,auxiliar,sicm,fechag,login,clave,credivar,cpfac,registro,r_domicilio,
					r_fecha,r_numero,r_tomo,ultima,u_domicilio,u_fecha,u_numero,u_tomo,repre1,
					repre1_nlad,repre1_ci,repre1_rif,repre2,repre2_nlad,repre2_ci,repre2_rif,
					repre1_mail,repre1_tel,repre2_mail,repre2_tel,limdol,limited  
			FROM scli 
			WHERE cliente='.$dbcod_cli;

			$data = $this->datasis->damereg($mSQL);
			$dbsucu->insert('scli',$data);
		}
	}


/*
	function f_prox(){
		$dbsucu->query("INSERT INTO ntransa VALUES(null, ${dbusr}, NOW())");
		$transacf = str_pad($dbsucu->insert_id(), 8, '0', STR_PAD_LEFT);
		$estampa = date('Y-m-d');
	}
*/

	//******************************************************************
	// Crea una factura desde un presupuesto
	function insertfromspre( $manual, $numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		// Mira si ya fue facturado
		$mSQL = '
			SELECT COUNT(*) 
			FROM sfac 
			WHERE tipo_doc="F" AND spre = '.$this->db->escape($numero);
		$hay = $this->datasis->dameval($mSQL);
		if ( $hay > 0){
			echo '<h1>Presupuesto ya facturado</h1>';
			return;
		}

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc',
				   'a.totals','a.iva','a.totalg','a.vence','a.moneda');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query  = $this->db->get();
		$cambio = 1;

		if ($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();

			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => $this->secu->getcajero(),
				'vd'         => $this->secu->getvendedor(),
				'almacen'    => $this->secu->getalmacen(),
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $row->cod_cli,
				'sclitipo'   => $row->tipo,
				'nombre'     => rtrim($row->nombre),
				'rifci'      => $row->rifci,
				'direc'      => rtrim($row->direc),
				'totals'     => round($row->totals*$cambio,2),
				'iva'        => round($row->iva*$cambio,2),
				'totalg'     => round($row->totalg*$cambio,2),
				'pfac'       => '',
				'spre'       => $numero,
				'bultos'     => 0,
				'pvence'     => $row->vence,
			);

			$itsel = array(
				'a.codigo',
				'IF(MID(b.tipo,1,1)="S", a.desca, b.descrip) AS desca',
				'a.cana',
				'a.preca',
				'a.importe AS tota',
				'b.iva',
				'b.precio1',
				'b.precio2',
				'b.precio3',
				'b.precio4',
				'b.tipo',
				'b.peso',
				'a.recurso',
				'a.detalle',
				'b.modides',
				'b.maxven',
				'b.minven',
				'a.descu'
			);

			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('b.activo','S');
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;

			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]      = rtrim($itrow->codigo);
				$_POST["lote_${i}"]         = '0';
				$_POST["desca_${i}"]        = rtrim($itrow->desca);
				$_POST["cana_${i}"]         = $itrow->cana;
				$_POST["preca_${i}"]        = round($itrow->preca*$cambio,2);
				$_POST["tota_${i}"]         = round($itrow->tota*$cambio,2);
				$_POST["precio1_${i}"]      = $itrow->precio1;
				$_POST["precio2_${i}"]      = $itrow->precio2;
				$_POST["precio3_${i}"]      = $itrow->precio3;
				$_POST["precio4_${i}"]      = $itrow->precio4;
				if($itrow->descu <= 0 )
					$_POST["descu_${i}"]    = 0;
				else
					$_POST["descu_${i}"]    = ROUND($itrow->descu*100/$itrow->preca,2);
				$_POST["itiva_${i}"]        = $itrow->iva;
				$_POST["sinvpeso_${i}"]     = $itrow->peso;
				$_POST["sinvtipo_${i}"]     = $itrow->tipo;
				$_POST["detalle_${i}"]      = $itrow->detalle;
				$_POST["combo_$i"]          = '';
				$_POST["recurso_$i"]        = $itrow->recurso;
				$_POST["sinvmodides_${i}"]  = $itrow->modides;
				$_POST["sinvmaxven_${i}"]   = floatval($itrow->maxven);
				$_POST["sinvminven_${i}"]   = floatval($itrow->minven);
				$i++;
			}

			//sfpa
			$i = 0;
			$_POST['origen']       = 'SPRE';
			$_POST["tipo_${i}"]    = '';
			$_POST["num_ref_${i}"] = '';
			$_POST["banco_${i}"]   = '';
			$_POST["monto_${i}"]   = 0;
//var_dump($_POST);die();
			//$this->_modifica = false;
			$this->dataedit();
		}else{
			echo 'Presupuesto no existe';
		}
	}


	//******************************************************************
	// Crea una factura desde un presupuesto
	function creafromspreml( $numero, $status=null ){
		$this->_url= $this->url.'dataedit/insert';

		$this->db->from('spreml AS a');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();
		if ($query->num_rows() <> 1 ){
			echo 'Orden no existe '.$numero;
			return false;
		}

		// Crea Cliente si no existe
		$spreml   = $query->row();
		$rifci    = $spreml->rifci;
		$mSQL = 'SELECT COUNT(*) AS cana FROM scli WHERE rifci='.$this->db->escape($rifci);
		$hay = $this->datasis->dameval($mSQL);
		$hay = intval($hay);
		if ($hay == 0 ){
			//CREA EL CLIENTE
			$cod_cli = $this->datasis->proxcli($spreml->rifci);
			$data = array (
				'cliente'    => $cod_cli,
				'rifci'      => $spreml->rifci,
				'nombre'     => $spreml->nombre,
				'nomfis'     => $spreml->nombre,
				'mercalib'   => $spreml->mercalib,
				'estado'     => $spreml->estado,
				'tipo'       => '1',
				'tiva'       => 'N',
				'zona'       => $this->datasis->traevalor('ZONAXDEFECTO','Zona por defecto','SFAC'),
				'grupo'      => $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "%CONSUMIDOR%" OR gr_desc like "%FINAL%" OR gr_desc like "%PARTICULAR%"'),
				'socio'      => $row->estado,
				'dire11'     => substr($spreml->direccion,0,40),
				'dire12'     => substr($spreml->direccion,40,40),
				'ciudad1'    => $spreml->ciudad,
				'telefono'   => $spreml->telefono,
				'fb'         => '',
				'pin'        => '',
				'email'      => $spreml->email,
				'twitter'    => '',
				'cuenta'     => $this->datasis->dameval('SELECT cuenta FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"'),
				'observa'    => ''
				);
				$this->db->insert('scli',$data);
		} else {
			$mSQL    = 'SELECT cliente FROM scli WHERE rifci='.$this->db->escape($rifci);
			$cod_cli = $this->datasis->dameval($mSQL);
		}
		// Coloca el cliente en spre
		$this->db->where('numero',$numero);
		$this->db->update('spre',array('cod_cli'=>$cod_cli));

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if ($query->num_rows() > 0 && $status=='insert'){
			$row = $query->row();
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => $this->secu->getcajero(),
				'vd'         => $this->secu->getvendedor(),
				'almacen'    => $this->secu->getalmacen(),
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $row->cod_cli,
				'sclitipo'   => $row->tipo,
				'nombre'     => rtrim($row->nombre),
				'rifci'      => $row->rifci,
				'direc'      => rtrim($row->direc),
				'totals'     => $row->totals,
				'iva'        => $row->iva,
				'totalg'     => $row->totalg,
				'pfac'       => $numero,
				'referen'    => 'M',
				'snte'       => ''
			);

			$itsel=array('a.codigo','b.descrip AS desca','a.cana','a.preca','a.importe AS tota','b.iva',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso','b.modides','b.maxven','b.minven');
			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;
			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]  = rtrim($itrow->codigo);
				$_POST["lote_${i}"]     = '0';
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;
				$_POST["preca_${i}"]    = $itrow->preca;
				$_POST["tota_${i}"]     = $itrow->tota;
				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["descu_${i}"]    = 0;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["detalle_${i}"]  = '';
				$_POST["combo_${i}"]    = '';
				$_POST["sinvmodides_${i}"]=$itrow->sinvmodides;
				$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
				$_POST["sinvminven_${i}"] = floatval($itrow->minven);
				$i++;
			}
			// SFPA
			$i=0;
			$_POST["tipo_${i}"]      = $spreml->tipo_op;
			$_POST["sfpafecha_${i}"] = $spreml->fechadep;
			$_POST["num_ref_${i}"]   = $spreml->num_ref;
			$_POST["banco_${i}"]     = $spreml->codbanc;
			$_POST["monto_${i}"]     = $row->totalg;

			ob_start();
				$this->dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();
			$id=0;
			$getdata=json_decode($rt,true);
			if($getdata['status']=='A'){
				$id = $getdata['pk']['id'];
				$transac = $this->datasis->damerow("SELECT usuario, transac, estampa, hora FROM sfac WHERE id=".$id);

				$this->db->where('numero',$numero);
				$this->db->update("spreml",array( 'status'=>'F','transac'=>$transac['transac']));

				// Guarda el deposito
				$sfpatipo  = $spreml->tipo_op;
				$codbanc   = $spreml->codbanc;
				$monto     = $spreml->totalg;
				$fecha     = $spreml->fechadep;
				$num_ref   = $spreml->num_ref;
				$dbcodbanc = $this->db->escape($codbanc);

				// Crea en bmov el movimiento
				$sql ='SELECT tbanco,moneda,banco,saldo,depto,numcuent FROM banc WHERE codbanc='.$dbcodbanc;
				$fila=$this->datasis->damerow($sql);

				$ffecha  = $fecha;
				$itdbdata=array();
				$itdbdata['codbanc']  = $codbanc;
				$itdbdata['moneda']   = $fila['moneda'];
				$itdbdata['numcuent'] = $fila['numcuent'];
				$itdbdata['banco']    = $fila['banco'];
				$itdbdata['saldo']    = $monto;
				$itdbdata['tipo_op']  = $sfpatipo;
				$itdbdata['numero']   = $num_ref;
				$itdbdata['fecha']    = $fecha;
				$itdbdata['clipro']   = 'C';
				$itdbdata['codcp']    = $cod_cli;
				$itdbdata['nombre']   = $spreml->nombre;
				$itdbdata['monto']    = $monto;
				$itdbdata['bruto']    = $monto;
				$itdbdata['concepto'] = 'INGRESO POR ORDEN ML';
				$itdbdata['concep2']  = '';
				$itdbdata['status']   = 'P';
				$itdbdata['liable']   = 'S';

				$itdbdata['transac']  = $transac['transac'];
				$itdbdata['usuario']  = $transac['usuario'];
				$itdbdata['estampa']  = $transac['estampa'];
				$itdbdata['hora']     = $transac['hora'];

				$itdbdata['negreso']  = '';
				$itdbdata['anulado']  = 'N';
				$mSQL = $this->db->insert_string('bmov', $itdbdata);
				$ban=$this->db->simple_query($mSQL);
				//if($ban==false){ memowrite($mSQL,'ccli'); }

				$fecha=str_replace( '-', '', $fecha );
				$this->datasis->actusal($codbanc, $fecha, $monto);

				echo $rt;
			}else{
				echo $rt;
			}
		}else{
			echo 'Orden no existe';
		}
	}


	//******************************************************************
	// Factura desde una nota de entrega parcial o total 
	function creafromsnte($manual, $numero, $status=null){
		//Revisa si es de hotel
		$localiza = $this->datasis->dameval('SELECT localiza FROM snte WHERE id='.$numero);
		if (!empty($localiza)){
			$this->creafromhres($manual,$numero,$status=null);
			return;
		}

		// Revisa si ya esta facturada o es recepcion
		$this->_url= $this->url.'dataedit/insert';
		$id     = $numero;
		$numero = $this->datasis->dameval('SELECT numero FROM snte WHERE id='.$id);

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen'
		,'a.stotal AS totals','a.impuesto AS iva','a.gtotal AS totalg','TRIM(a.factura) AS factura','a.vende AS vd','c.almacen');
		$this->db->select($sel);
		$this->db->from('snte AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->join('vend AS c','c.vendedor=a.vende','left');
		$this->db->where('a.numero',$numero);
		$this->db->where('a.tipo','E');
		$this->db->where('a.tipo_doc','NE');
		$query = $this->db->get();

		if ($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();
			if(empty($row->factura)){
				$_POST=array(
					'btn_submit' => 'Guardar',
					'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
					'cajero'     => $this->secu->getcajero(),
					'vd'         => (empty($row->vd))? $this->secu->getvendedor() :  $row->vd,
					'almacen'    => (empty($row->almacen))? $this->secu->getalmacen() : $row->almacen,
					'tipo_doc'   => 'F',
					'factura'    => '',
					'cod_cli'    => $row->cod_cli,
					'sclitipo'   => $row->tipo,
					'nombre'     => rtrim($row->nombre),
					'rifci'      => $row->rifci,
					'direc'      => rtrim($row->direc),
					'totals'     => $row->totals,
					'iva'        => $row->iva,
					'totalg'     => $row->totalg,
					'snte'       => $numero,
					'snteu'      => $numero,
					'descuento'  => floatval($row->mmargen)
				);

				$mSQL = "
				SELECT codigoa, desca, SUM(cana) AS cana, SUM(tota) AS tota, precio, iva, precio1, precio2, precio3, precio4, tipo, 
						coalesce(peso,0.00) peso, coalesce(modides,'N') modides, maxven, minven, lote
				FROM (
				SELECT a.codigo AS codigoa, b.descrip AS desca,
					SUM(a.cana) AS cana,
					SUM(a.importe) AS tota,
					a.precio, b.iva, 
					ROUND(b.precio1*100/(100+b.iva),2) AS precio1,
					ROUND(b.precio2*100/(100+b.iva),2) AS precio2,
					ROUND(b.precio3*100/(100+b.iva),2) AS precio3,
					ROUND(b.precio4*100/(100+b.iva),2) AS precio4,
					b.tipo,b.peso,b.modides,b.maxven,b.minven,a.lote
				FROM snte   AS c
				JOIN itsnte AS a ON a.numero=c.numero
				JOIN sinv   AS b ON b.codigo=a.codigo
				WHERE a.numero='${numero}' 
				GROUP BY a.codigo, a.lote
				UNION ALL
				SELECT a.codigoa, b.descrip AS desca,
					SUM(-1*a.cana) AS cana,
					SUM(a.tota) AS tota,
					a.preca, b.iva, 
					ROUND(b.precio1*100/(100+b.iva),2) AS precio1,
					ROUND(b.precio2*100/(100+b.iva),2) AS precio2,
					ROUND(b.precio3*100/(100+b.iva),2) AS precio3,
					ROUND(b.precio4*100/(100+b.iva),2) AS precio4,
					b.tipo,b.peso,b.modides,b.maxven,b.minven,a.lote
				FROM sfac   AS c
				JOIN sitems AS a ON a.tipoa=c.tipo_doc AND a.numa = c.numero
				JOIN sinv   AS b ON b.codigo = a.codigoa
				WHERE c.snteu='${numero}' AND c.tipo_doc='F'
				GROUP BY a.codigoa, a.lote
				) aaa
				GROUP BY codigoa
				HAVING cana > 0
				";

				//Lo trae de uno subido
				$tienepre = $this->datasis->dameval('SELECT COUNT(*) FROM sntefac');
			
				if ($tienepre > 0){
					$mSQL = "
					SELECT mm.codigoa, mm.desca,  bb.cancorte cana, bb.cancorte*bb.precorte tota, 
						bb.precorte precio, mm.iva, mm.precio1, mm.precio2, mm.precio3, mm.precio4, mm.tipo, 
						mm.peso, mm.modides, mm.maxven, mm.minven, mm.lote
					FROM ( ".$mSQL." 
						) mm
						JOIN sntefac bb ON mm.codigoa=bb.codigo ";
				}
				$mSQL .= " ORDER BY desca ";
				$qquery = $this->db->query($mSQL);

				$i=0;
				foreach ($qquery->result() as $itrow){
					$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]     = rtrim($itrow->lote);
					$_POST["desca_${i}"]    = rtrim($itrow->desca);
					$_POST["cana_${i}"]     = $itrow->cana;
					$_POST["preca_${i}"]    = $itrow->precio;
					$_POST["tota_${i}"]     = $itrow->tota;
					$_POST["precio1_${i}"]  = $itrow->precio1;
					$_POST["precio2_${i}"]  = $itrow->precio2;
					$_POST["precio3_${i}"]  = $itrow->precio3;
					$_POST["precio4_${i}"]  = $itrow->precio4;
					$_POST["descu_${i}"]    = 0;
					$_POST["itiva_${i}"]    = $itrow->iva;
					$_POST["sinvpeso_${i}"] = $itrow->peso;
					$_POST["sinvtipo_${i}"] = $itrow->tipo;
					$_POST["detalle_${i}"]  = '';
					$_POST["combo_${i}"]    = '';
					$_POST["lote_${i}"]     = '';
					$_POST["sinvmodides_${i}"]  = $itrow->modides;
					$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"] = floatval($itrow->minven);
					$i++;
				}

				//sfpa
				$_POST['origen'] = 'SNTE';
				$i=0;
				$_POST["tipo_${i}"]      = '';
				$_POST["num_ref_${i}"]   = '';
				$_POST["banco_${i}"]     = '';
				$_POST["monto_${i}"]     = 0;

				//$this->_modifica = true;
				$this->dataedit();
			}else{
				echo 'Nota de entrega ya facturada';
			}
		}else{
			echo 'Nota de entrega no encontrada o cerrada';
		}
	}

	//******************************************************************
	// Factura desde varias notas de entrega
	function creafromsntes($manual,$numero,$status=null){
		$this->_url= $this->url.'dataedit/insert';
		$numero = str_replace( 'm', '-', $numero );
		$ids = explode('-',$numero);

		// Revisa si alguno fue hecho por el modo parcial
		$hay = 'SELECT numero FROM snte WHERE id IN ("'.implode('","',$ids).'")';
		$ver = $this->db->query($hay);
		foreach($ver->result() AS $mver){
			$hay = $this->datasis->dameval('SELECT count(*) FROM sfac WHERE tipo_doc="F" AND snteu="'.$mver->numero.'"');
			if ($hay > 0){
				echo 'La nota de entrega '.$mver->numero.' esta parcialmente facturada, no puede ser facturada junto a otras ';
				return;
			}
		}

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'SUM(a.stotal) AS totals','SUM(a.impuesto) AS iva','SUM(a.gtotal) AS totalg','GROUP_CONCAT(TRIM(a.factura) SEPARATOR "") AS factura',
		'a.vende AS vd','c.almacen','GROUP_CONCAT(TRIM(a.numero) SEPARATOR "-") AS numeros');
		$this->db->select($sel);
		$this->db->from('snte AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->join('vend AS c','c.vendedor=a.vende','left');
		$this->db->where_in('a.id',$ids);
		$this->db->group_by('a.cod_cli');
		$this->db->where('a.tipo','E');
		$this->db->where('a.tipo_doc','NE');
		$query = $this->db->get();

		if ($query->num_rows() > 0 && $status=='create'){
			if($query->num_rows()>1){
				echo 'Las notas no pertenecen a un mismo cliente';
				return false;
			}

			$row = $query->row();
			if(empty($row->factura)){

				$_POST=array(
					'btn_submit' => 'Guardar',
					'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
					'cajero'     => $this->secu->getcajero(),
					'vd'         => (empty($row->vd))? $this->secu->getvendedor() :  $row->vd,
					'almacen'    => (empty($row->almacen))? $this->secu->getalmacen() : $row->almacen,
					'tipo_doc'   => 'F',
					'factura'    => '',
					'cod_cli'    => $row->cod_cli,
					'sclitipo'   => $row->tipo,
					'nombre'     => rtrim($row->nombre),
					'rifci'      => $row->rifci,
					'direc'      => rtrim($row->direc),
					'totals'     => $row->totals,
					'iva'        => $row->iva,
					'totalg'     => $row->totalg,
					'snte'       => $row->numeros,
				);

				// Los Articulos
				$itsel=array('a.codigo AS codigoa','b.descrip AS desca','SUM(a.cana) AS cana','SUM(a.importe) AS tota','a.lote',
				'b.iva','b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso','b.modides','b.maxven','b.minven');
				$this->db->select($itsel);
				$this->db->from('snte AS c');
				$this->db->join('itsnte AS a','a.numero=c.numero');
				$this->db->join('sinv AS b','b.codigo=a.codigo');
				$this->db->where_in('c.id',$ids);
				$this->db->where('MID(b.tipo,1,1) <>','S');
				$this->db->group_by('a.codigo','a.lote');
				$this->db->having('cana > 0');
				$qquery = $this->db->get();
				$i=0;

				foreach ($qquery->result() as $itrow){
					$preca=round($itrow->tota/$itrow->cana,2);
					$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]     = rtrim($itrow->lote);
					$_POST["desca_${i}"]    = rtrim($itrow->desca);
					$_POST["cana_${i}"]     = $itrow->cana;
					$_POST["preca_${i}"]    = $preca;
					$_POST["tota_${i}"]     = $preca*$itrow->cana;
					$_POST["precio1_${i}"]  = $itrow->precio1;
					$_POST["precio2_${i}"]  = $itrow->precio2;
					$_POST["precio3_${i}"]  = $itrow->precio3;
					$_POST["precio4_${i}"]  = $itrow->precio4;
					$_POST["descu_${i}"]    = 0;
					$_POST["itiva_${i}"]    = $itrow->iva;
					$_POST["sinvpeso_${i}"] = $itrow->peso;
					$_POST["sinvtipo_${i}"] = $itrow->tipo;
					$_POST["detalle_${i}"]  = '';
					$_POST["combo_$i"]      = '';
					$_POST["sinvmodides_${i}"]  = $itrow->modides;
					$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"] = floatval($itrow->minven);
					$i++;
				}

				// Los Servicios no se agrupan y mantiene la descripcion
				$itsel=array('a.codigo AS codigoa','a.desca AS desca','a.cana AS cana','a.importe AS tota','a.lote',
				'b.iva','b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso','b.modides','b.maxven','b.minven');
				$this->db->select($itsel);
				$this->db->from('snte AS c');
				$this->db->join('itsnte AS a','a.numero=c.numero');
				$this->db->join('sinv AS b','b.codigo=a.codigo');
				$this->db->where_in('c.id',$ids);
				$this->db->where('MID(b.tipo,1,1) =','S');
				//$this->db->group_by('a.codigo');
				$this->db->having('cana > 0');
				$qquery = $this->db->get();
				//$i=0;

				foreach ($qquery->result() as $itrow){
					$preca = round($itrow->tota/$itrow->cana,2);
					$_POST["codigoa_${i}"]      = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]         = rtrim($itrow->lote);
					$_POST["desca_${i}"]        = rtrim($itrow->desca);
					$_POST["cana_${i}"]         = $itrow->cana;
					$_POST["preca_${i}"]        = $preca;
					$_POST["tota_${i}"]         = $preca*$itrow->cana;
					$_POST["precio1_${i}"]      = $itrow->precio1;
					$_POST["precio2_${i}"]      = $itrow->precio2;
					$_POST["precio3_${i}"]      = $itrow->precio3;
					$_POST["precio4_${i}"]      = $itrow->precio4;
					$_POST["descu_${i}"]        = 0;
					$_POST["itiva_${i}"]        = $itrow->iva;
					$_POST["sinvpeso_${i}"]     = $itrow->peso;
					$_POST["sinvtipo_${i}"]     = $itrow->tipo;
					$_POST["detalle_${i}"]      = '';
					$_POST["combo_$i"]          = '';
					$_POST["sinvmodides_${i}"]  = $itrow->modides;
					$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"] = floatval($itrow->minven);
					$i++;
				}

				//sfpa
				$i=0;
				$_POST["tipo_${i}"]      = '';
				//$_POST["sfpafecha_${i}"] = '';
				$_POST["num_ref_${i}"]   = '';
				$_POST["banco_${i}"]     = '';
				$_POST["monto_${i}"]     = 0;

				//$this->_modifica = true;
				$this->dataedit();
			}else{
				echo 'Algunas notas ya estan facturadas '.$row->numeros;
			}
		}else{
			echo 'Nota de entrega no encontrada ';
		}
	}

	//******************************************************************
	// Crea desde corte de consignacion
	function creafromcorte($id, $status=null){
		$this->_url = $this->url.'dataedit/insert';
		$id = intval($id);

		$numero = $this->datasis->dameval('SELECT numero FROM sntecrte WHERE id='.$id);
		// Quita los anulados
		$this->db->query('UPDATE sfac SET corte="" WHERE corte="'.$numero.'" AND tipo_doc="X"');
		// Revisa si ya se facturo
		$hay = $this->datasis->dameval('SELECT COUNT(*) nn FROM sfac WHERE corte="'.$numero.'"');
		if ($hay>0){
			$factura = $this->datasis->dameval('SELECT CONCAT(tipo_doc,numero," del ",DATE_FORMAT(fecha,"%d-%m-%Y")) nn FROM sfac WHERE corte="'.$numero.'"');
			echo 'Corte ya facturado con el numero: '.$factura;
			return false;
		}
		
		$mSQL   = '
		SELECT 
			SUM(a.cana*a.precio) totals, 
			SUM(ROUND(a.cana*a.precio*(100+b.iva)/100,2)) totalg,
			SUM(ROUND(a.cana*a.precio*(100+b.iva)/100,2))-SUM(a.cana*a.precio) iva 
		FROM sntecrte a
		JOIN sinv     b ON a.codigo=b.codigo
		WHERE a.numero="'.$numero.'"';
		$montos = $this->datasis->damereg($mSQL);

		$mSQL = '
		SELECT *
		FROM sntecrte a
		JOIN scli     b ON a.cliente = b.cliente
		WHERE a.numero="'.$numero.'"';
		$scli = $this->datasis->damereg($mSQL);

		$mSQL = '
		SELECT a.*, b.iva, b.precio1, b.precio2, b.precio3, b.precio4, b.modides, b.maxven, b.minven, b.peso, b.tipo
		FROM sntecrte a 
		JOIN sinv b ON a.codigo=b.codigo 
		WHERE a.numero="'.$numero.'"';
		$corte = $this->datasis->dameareg($mSQL);
		if( count($corte) > 0  && $status=='create' ){
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => $this->secu->getcajero(),
				'vd'         => (empty($scli['vendedor']))? $this->secu->getvendedor() :  $scli['vendedor'],
				'almacen'    => '0001', 
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $scli['cliente'],
				'sclitipo'   => $scli['tipo'],
				'nombre'     => rtrim($scli['nombre']),
				'rifci'      => $scli['rifci'],
				'direc'      => $scli['dire11'],
				'totals'     => $montos['totals'],
				'iva'        => $montos['iva'],
				'totalg'     => $montos['totalg'],
				'corte'      => $numero,
			);

			// Los Articulos
			$i=0;
			foreach ($corte as $itrow){
				//$preca=round($itrow->tota/$itrow->cana,2);
				$_POST["codigoa_${i}"]  = rtrim($itrow['codigo']);
				$_POST["lote_${i}"]     = ''; //rtrim($itrow['lote']);
				$_POST["desca_${i}"]    = rtrim($itrow['desca']);
				$_POST["cana_${i}"]     = $itrow['cancorte'];
				$_POST["preca_${i}"]    = $itrow['precorte'];
				$_POST["tota_${i}"]     = $itrow['precorte']*$itrow['cancorte'];
				$_POST["precio1_${i}"]  = $itrow['precio1'];
				$_POST["precio2_${i}"]  = $itrow['precio2'];
				$_POST["precio3_${i}"]  = $itrow['precio3'];
				$_POST["precio4_${i}"]  = $itrow['precio4'];
				$_POST["descu_${i}"]    = 0;
				$_POST["itiva_${i}"]    = $itrow['iva'];
				$_POST["sinvpeso_${i}"] = $itrow['peso'];
				$_POST["sinvtipo_${i}"] = $itrow['tipo'];
				$_POST["detalle_${i}"]  = '';
				$_POST["combo_$i"]      = '';
				$_POST["sinvmodides_${i}"] = $itrow['modides'];
				$_POST["sinvmaxven_${i}"]  = floatval($itrow['maxven']);
				$_POST["sinvminven_${i}"]  = floatval($itrow['minven']);
				$i++;
			}
			//sfpa
			$i=0;
			$_POST["tipo_${i}"]      = '';
			$_POST["num_ref_${i}"]   = '';
			$_POST["banco_${i}"]     = '';
			$_POST["monto_${i}"]     = 0;

			//$this->_modifica = true;
			$this->dataedit();
		}else{
			echo 'Corte no encontrado ';
		}
	}
	
	//******************************************************************
	// Crea una factura desde una nota de entrega
	function creafrommovil($manual,$status=null){
		$this->_url    = $this->url.'dataedit/insert';
		$this->genesal = false;

		$rt=array(
			'status' => 'B',
			'mensaje'=> 'Debe asignarle un cajero al usuario',
			'pk'     => '',
			'manual' => $manual,
			'vuelto' => 0.00
		);

		$cajero = $this->secu->getcajero();
		$vende  = $this->secu->getvendedor();
		$almace = $this->secu->getalmacen();

		if(empty($cajero )){
			$rt['mensaje'] = 'Debe asignarle un cajero al usuario';
			echo json_encode($rt);
			return false;
		}

		if(empty($vende )){
			$rt['mensaje'] = 'Debe asignarle un vendedor al usuario';
			echo json_encode($rt);
			return false;
		}

		if(empty($almace)){
			$rt['mensaje'] = 'Debe asignarle un almacen al usuario';
			echo json_encode($rt);
			return false;
		}

		$post  = $_POST;
		$_POST=array(
			'btn_submit' => 'Guardar',
			'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
			'cajero'     => $cajero,
			'vd'         => $vende ,
			'almacen'    => $almace,
			'tipo_doc'   => 'F',
			'factura'    => '',
			'referen'    => 'P',
			'cod_cli'    => $post['scli']['cliente'],
			'sclitipo'   => $post['scli']['tipo'],
			'nombre'     => $post['scli']['nombre'],
			'rifci'      => $post['scli']['rifci'],
			'direc'      => $post['scli']['direc'],
			'totals'     => 0,
			'iva'        => 0,
			'totalg'     => 0,
		);
		$tipop=intval($post['scli']['tipo']);

		$i=$totals=$totalg=$iva=0;
		foreach($post['sitems'] as $val){
			if($tipop==4){
				$preca=floatval($val['base4']);
			}elseif($tipop==3){
				$preca=floatval($val['base3']);
			}elseif($tipop==2){
				$preca=floatval($val['base4']);
			}else{
				$preca=floatval($val['base1']);
			}
			$tota = round($preca*floatval($val['cana']),2);

			$iiva   = round($tota*($val['iva']/100),2);
			$iva    += $iiva;
			$totals += $tota;
			$totalg += $tota+$iiva ;

			$_POST["codigoa_${i}"]  = rtrim($val['codigo']);
			$_POST["lote_${i}"]     = 0;
			$_POST["desca_${i}"]    = rtrim($val['descrip']);
			$_POST["cana_${i}"]     = $val['cana'];
			$_POST["preca_${i}"]    = $preca;
			$_POST["tota_${i}"]     = $tota;
			$_POST["precio1_${i}"]  = $val['base1'];
			$_POST["precio2_${i}"]  = $val['base2'];
			$_POST["precio3_${i}"]  = $val['base3'];
			$_POST["precio4_${i}"]  = $val['base4'];
			$_POST["descu_${i}"]    = 0;
			$_POST["itiva_${i}"]    = $val['iva'];
			$_POST["sinvpeso_${i}"] = $val['sinvpeso'];
			$_POST["sinvtipo_${i}"] = $val['sinvtipo'];
			$_POST["detalle_${i}"]  = '';
			$_POST["combo_${i}"]    = '';
			$_POST["sinvmodides_${i}"]  = 'N';
			$i++;
		}

		$_POST['totals'] = $totals;
		$_POST['iva']    = $iva;
		$_POST['totalg'] = $totalg;

		//sfpa
		$i=0;
		$_POST["tipo_${i}"]      = '';
		$_POST["num_ref_${i}"]   = '';
		$_POST["banco_${i}"]     = '';
		$_POST["monto_${i}"]     = $totals;

		//print_r($_POST);

		$this->dataedit();
	}

	//******************************************************************
	// Crea una factura desde otra factura (duplicar)
	//
	function creafromsfac($manual,$numero,$status=null){
		$this->_url = $this->url.'dataedit/insert';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen'
		,'a.totals','a.iva','a.totalg','TRIM(a.factura) AS factura','a.vd','c.almacen','a.bultos','a.transac');
		$this->db->select($sel);
		$this->db->from('sfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->join('vend AS c','c.vendedor=a.vd','left');
		$this->db->where('a.numero',$numero);
		$this->db->where_in('a.tipo_doc',array('F','X'));
		$this->db->where('a.referen <>','P');
		$query = $this->db->get();

		if($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();
			$transac = trim($row->transac);
			if(!isset($_POST['almacen'])) $_POST['almacen']='';
			$tipoprec = $this->tipopre($row->tipo);
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => trim($this->secu->getcajero()),
				'vd'         => (empty($row->vd))? trim($this->secu->getvendedor()) :  trim($row->vd),
				'almacen'    => (empty($_POST['almacen']))? (empty($row->almacen))? trim($this->secu->getalmacen()) : trim($row->almacen) : $_POST['almacen'],
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $row->cod_cli,
				'sclitipo'   => $tipoprec,
				'nombre'     => rtrim($row->nombre),
				'rifci'      => $row->rifci,
				'direc'      => rtrim($row->direc),
				'totals'     => $row->totals,
				'iva'        => $row->iva,
				'totalg'     => $row->totalg,
				'pfac'       => $numero,
				'descuento'  => floatval($row->mmargen)
			);

			$itsel=array('a.codigoa','b.descrip AS desca','a.cana','a.preca','a.tota','b.iva',
			'ROUND(b.precio1*100/(100+b.iva),2) AS precio1',
			'ROUND(b.precio2*100/(100+b.iva),2) AS precio2',
			'ROUND(b.precio3*100/(100+b.iva),2) AS precio3',
			'ROUND(b.precio4*100/(100+b.iva),2) AS precio4','b.tipo','b.peso',
			'b.modides','b.maxven','b.minven');

			$dbalma = $this->db->escape($_POST['almacen']);
			$this->db->select($itsel);
			$this->db->from('sitems AS a');
			$this->db->join('sinv   AS b','b.codigo=a.codigoa');
			$this->db->join('itsinv AS c','b.codigo=c.codigo AND c.existen>0 AND c.alma='.$dbalma);
			$this->db->where('a.numa',$numero);
			$this->db->where('a.cana >',0);
			$this->db->where('b.activo','S');
			$this->db->where('a.transac',$transac);
			$this->db->where_in('a.tipoa',array('F','X'));


			$orden = $this->datasis->traevalor('SFACORDENIT','ORDEN DE LOS ARTICULOS','SFAC');
			if($orden == 'alterno'){
				$this->db->orderby('b.alterno');
			}else{
				$this->db->orderby('a.codigoa');
			}

			$i=0;
			$qquery = $this->db->get();
			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
				$_POST["lote_${i}"]     = '0';
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;

				// Actualiza los precios al del dia
				$obj='precio'.$tipoprec;
				$_POST["preca_${i}"] = $itrow->$obj;
				$_POST["tota_${i}"]  = $itrow->$obj*$itrow->cana;

				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["descu_${i}"]    = 0;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["detalle_${i}"]  = '';
				$_POST["combo_$i"]      = '';
				$_POST["sinvmodides_${i}"]  = $itrow->modides;
				$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
				$_POST["sinvminven_${i}"] = floatval($itrow->minven);

				$i++;
			}

			// SFAC
			$_POST['bultos'] = $row->bultos;
			$_POST['origen'] = 'SFAC';

			$i=0;
			$_POST["tipo_${i}"]      = '';
			$_POST["num_ref_${i}"]   = '';
			$_POST["banco_${i}"]     = '';
			$_POST["monto_${i}"]     = 0;
			//$_POST["sfpafecha_${i}"] = '';

			$this->_modifica = true;
			$this->dataedit();
		}else{
			echo 'Facturado no encontrada';
		}
	}


	//******************************************************************
	// Crea una factura desde otra empresa 
	function creafrommaster(){
		$numero = $this->input->post('numero');
		$porcen = $this->input->post('porcen');
		$dolar  = $this->input->post('dolar');
		$tasa   = $this->input->post('tasa');
		$status = 'create';

		$this->_url = $this->url.'dataedit/N/create';
		$traedb = $this->datasis->traevalor('SFACDBTRAE','Bd de Empreas donde leer las facturas','SFAC');
		if (empty($traedb)){
			echo 'No esta configurada la base de datos en valores';
			return false;
		}

		// Busca si existe
		$existe = $this->datasis->dameval('SELECT count(*) FROM '.$traedb.'.sfac WHERE tipo_doc="F" AND numero="'.$numero.'"');
		if ($existe <> 1){
			echo 'Factura no encontrada';
			return false;
		}
		
		// Garantiza los clientes
		$mSQL = '
			INSERT IGNORE INTO scli
			(cliente, nombre, grupo, gr_desc, nit, formap, contacto, tipo, limite, credito, tolera,
			maxtole, dialimi, socio, dire11, dire12, ciudad1, dire21, dire22, ciudad2, telefono, telefon2,
			zona, estado, pais, email, vendedor, porvend, cobrador, porcobr, repre, cirepre, ciudad, separa,
			copias, regimen, comisio, porcomi, rifci, observa, fecha1, fecha2, tiva, cuenta, canticipo,
			nomfis, riffis, mensaje, modifi, alterno, sucursal, mmargen, url, pin, fb, twitter, mercalib,
			upago, tarifa, tarimonto, aniversario, registrado, longitud, latitud, fpago, sada, visita, diastole,
			aplicacion, area
			)
			SELECT 
			cliente, nombre, grupo, gr_desc, nit, formap, contacto, tipo, limite, credito, tolera,
			maxtole, dialimi, socio, dire11, dire12, ciudad1, dire21, dire22, ciudad2, telefono, telefon2,
			zona, estado, pais, email, vendedor, porvend, cobrador, porcobr, repre, cirepre, ciudad, separa,
			copias, regimen, comisio, porcomi, rifci, observa, fecha1, fecha2, tiva, cuenta, canticipo,
			nomfis, riffis, mensaje, modifi, alterno, sucursal, mmargen, url, pin, fb, twitter, mercalib,
			upago, tarifa, tarimonto, aniversario, registrado, longitud, latitud, fpago, sada, visita, diastole,
			aplicacion, area
			FROM '.$traedb.'.scli;
			';
		$this->db->query($mSQL);

		// Garantiza inventario
		$mSQL = '
		INSERT IGNORE INTO sinv (codigo,grupo,descrip,descrip2,unidad,ubica,tipo,clave,comision,enlace,prov1,prepro1,pfecha1,prov2,prepro2,pfecha2,prov3,prepro3,pfecha3,pond,ultimo,pvp_s,pvp_bs,pvpprc,contbs,contprc,mayobs,mayoprc,exmin,exord,exdes,existen,fechav,fechac,iva,fracci,codbar,barras,exmax,margen1,margen2,margen3,margen4,base1,base2,base3,base4,precio1,precio2,precio3,precio4,serial,tdecimal,activo,dolar,redecen,formcal,fordeci,garantia,costotal,fechac2,peso,pesoneto,pondcal,alterno,aumento,modelo,marca,clase,oferta,fdesde,fhasta,derivado,cantderi,ppos1,ppos2,ppos3,ppos4,linea,depto,gasto,bonifica,bonicant,bonimax,fraccaja,standard,modificado,descufijo,exento,alto,ancho,largo,forma,mmargen,servidor,pm,pmb,mmargenplus,escala1,pescala1,escala2,pescala2,escala3,pescala3,url,ficha,maxven,minven,premin,vnega,mpps,cpe,linfe,lindia,lincan,margenu,sada,color,etiqueta,exhimax,exhimin,exhalma,aplicacion,area,modides,preciomar,conjunto,lote,pmarcado,talicuota,dcomercial,rubro,subrubro,cunidad,cmarca,cmaterial,cforma,cpactivo,codigofp,preciod1,preciod2,preciod3,preciod4,ultimod,pondd,standardd,origen,cotizacion,cotizaciond,tasad,moneda,consigna,based1,based2,based3,based4,preprod1,preprod2,preprod3,codfp,canxdtal)
		SELECT codigo,grupo,descrip,descrip2,unidad,ubica,tipo,clave,comision,enlace,prov1,prepro1,pfecha1,prov2,prepro2,pfecha2,prov3,prepro3,pfecha3,pond,ultimo,pvp_s,pvp_bs,pvpprc,contbs,contprc,mayobs,mayoprc,exmin,exord,exdes,existen,fechav,fechac,iva,fracci,codbar,barras,exmax,margen1,margen2,margen3,margen4,base1,base2,base3,base4,precio1,precio2,precio3,precio4,serial,tdecimal,activo,dolar,redecen,formcal,fordeci,garantia,costotal,fechac2,peso,pesoneto,pondcal,alterno,aumento,modelo,marca,clase,oferta,fdesde,fhasta,derivado,cantderi,ppos1,ppos2,ppos3,ppos4,linea,depto,gasto,bonifica,bonicant,bonimax,fraccaja,standard,modificado,descufijo,exento,alto,ancho,largo,forma,mmargen,servidor,pm,pmb,mmargenplus,escala1,pescala1,escala2,pescala2,escala3,pescala3,url,ficha,maxven,minven,premin,vnega,mpps,cpe,linfe,lindia,lincan,margenu,sada,color,etiqueta,exhimax,exhimin,exhalma,aplicacion,area,modides,preciomar,conjunto,lote,pmarcado,talicuota,dcomercial,rubro,subrubro,cunidad,cmarca,cmaterial,cforma,cpactivo,codigofp,preciod1,preciod2,preciod3,preciod4,ultimod,pondd,standardd,origen,cotizacion,cotizaciond,tasad,moneda,consigna,based1,based2,based3,based4,preprod1,preprod2,preprod3,codfp,canxdtal
		FROM '.$traedb.'.sinv';
		$this->db->query($mSQL);

		// Garantiza vendedor
		$mSQL = '
		INSERT IGNORE INTO vend (vendedor,clave,nombre,direc1,direc2,telefono,comive,comicob,recargo,tipo,almacen,pmargen,grupo,vendsup,email,cliente)
		SELECT vendedor,clave,nombre,direc1,direc2,telefono,comive,comicob,recargo,tipo,almacen,pmargen,grupo,vendsup,email,cliente
		FROM '.$traedb.'.vend';
		$this->db->query($mSQL);

		// Comienza
		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen'
		,'a.totals','a.iva','a.totalg','TRIM(a.factura) AS factura','a.vd','c.almacen','a.bultos','a.transac');
		$this->db->select($sel);
		$this->db->from($traedb.'.sfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->join('vend AS c','c.vendedor=a.vd','left');
		$this->db->where('a.numero',$numero);
		$this->db->where('a.tipo_doc','F');
		$this->db->where('a.referen <>','P');
		$query = $this->db->get();

		if($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();
			$transac = trim($row->transac);
			if(!isset($_POST['almacen'])) $_POST['almacen']='';
			$tipoprec = $this->tipopre($row->tipo);
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => trim($this->secu->getcajero()),
				'vd'         => (empty($row->vd))? trim($this->secu->getvendedor()) :  trim($row->vd),
				'almacen'    =>  (empty($_POST['almacen']))? (empty($row->almacen))? trim($this->secu->getalmacen()) : trim($row->almacen) : $_POST['almacen'],
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $row->cod_cli,
				'sclitipo'   => $tipoprec,
				'nombre'     => rtrim($row->nombre),
				'rifci'      => $row->rifci,
				'direc'      => rtrim($row->direc),
				'totals'     => $row->totals,
				'iva'        => $row->iva,
				'totalg'     => $row->totalg,
				'pfac'       => $numero,
				'descuento'  => floatval($row->mmargen)
			);

			$itsel=array('a.codigoa','b.descrip AS desca','a.cana','a.preca','a.tota','b.iva',
			'ROUND(b.precio1*100/(100+b.iva),2) AS precio1',
			'ROUND(b.precio2*100/(100+b.iva),2) AS precio2',
			'ROUND(b.precio3*100/(100+b.iva),2) AS precio3',
			'ROUND(b.precio4*100/(100+b.iva),2) AS precio4','b.tipo','b.peso',
			'b.modides','b.maxven','b.minven');

			$dbalma = $this->db->escape($_POST['almacen']);
			$this->db->select($itsel);
			$this->db->from($traedb.'.sitems AS a');
			$this->db->join('sinv   AS b','b.codigo=a.codigoa');
			$this->db->join('itsinv AS c','b.codigo=c.codigo AND c.existen>0 AND c.alma='.$dbalma);
			$this->db->where('a.numa',$numero);
			$this->db->where('a.cana >',0);
			$this->db->where('b.activo','S');
			$this->db->where('a.transac',$transac);
			$this->db->where('a.tipoa','F');

			$orden = $this->datasis->traevalor('SFACORDENIT','ORDEN DE LOS ARTICULOS','SFAC');
			if($orden == 'alterno'){
				$this->db->orderby('b.alterno');
			}else{
				$this->db->orderby('a.codigoa');
			}

			$factor = 1;
			if ($dolar == 'on'){
				if ($tasa == 0)
					$factor = $this->datasis->tasafechaeu('','oficial');
				else
					$factor = $tasa;
			}
			$i=0;
			$qquery = $this->db->get();
			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
				$_POST["lote_${i}"]     = '0';
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;

				// Actualiza los precios al del dia
				$obj='precio'.$tipoprec;
				//$_POST["preca_${i}"] = $itrow->$obj;
				$_POST["preca_${i}"] = round($itrow->preca*(100-$porcen)/100,2)*$factor;
				$_POST["tota_${i}"]  = round($itrow->preca*(100-$porcen)/100,2)*$itrow->cana;

				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["descu_${i}"]    = 0;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["detalle_${i}"]  = '';
				$_POST["combo_$i"]      = '';
				$_POST["sinvmodides_${i}"]  = $itrow->modides;
				$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
				$_POST["sinvminven_${i}"] = floatval($itrow->minven);
				$i++;
			}

			// SFAC
			$_POST['bultos'] = $row->bultos;
			$_POST['origen'] = 'SFAC';

			$i=0;
			$_POST["tipo_${i}"]      = '';
			$_POST["num_ref_${i}"]   = '';
			$_POST["banco_${i}"]     = '';
			$_POST["monto_${i}"]     = 0;
			//$_POST["sfpafecha_${i}"] = '';

			$this->_modifica = true;
			$this->dataedit();
		}else{
			echo 'Facturado no encontrada';
		}
	}


	//******************************************************************
	// Factura Mensualidades por contratos
	function lote($status=null){
		$this->genesal=false;

		if($status=='insert'){
			$horatrow = array();
			$ticcod   = $this->datasis->traevalor('SINVTICKET','Codigo del servicio para factura de tickets en sinv','SFAC');
			$dbticcod = $this->db->escape($ticcod);
			$this->_eticketc = false;
			if(!empty($ticcod)){
				$horatrow = $this->datasis->damerow("SELECT descrip,iva,precio1,precio2,precio3,precio4,tipo FROM sinv WHERE codigo=${dbticcod}");
				$this->_eticketc = (!empty($horatrow) && $this->db->table_exists('ticketitcli'));
			}

			$rrt = array(
				'status'=>'A',
				'msj'   =>'',
				'cana'  =>0
			);
			$ids = array();

			$ww = '';
			$contrato = $this->input->post('contrato');
			$cliente  = $this->input->post('cliente');

			if(!empty($contrato)){ $ww .= ' AND a.numero='.$this->db->escape($contrato); }
			if(!empty($cliente) ){ $ww .= ' AND a.cliente='.$this->db->escape(trim($cliente)); }

			$alma = trim($this->datasis->traevalor('ALMACEN','Almacen por defecto','SFAC'));
			if(empty($alma)){
				$alma = trim($this->secu->getalmacen());
				if(empty($alma)){
					$alma = $this->datasis->dameval('SELECT ubica FROM caub WHERE gasto="N" ORDER BY ubides LIMIT 1');
				}
			}

			$pend = ($this->input->post('pend')=='S')? true: false;
			$smes = ($this->input->post('smes')=='S')? true: false;
			$sven = ($this->input->post('sven')=='S')? true: false;

			$mhasta = ($this->input->post('mhasta'))? intval($this->input->post('mhasta')): date('Ymd');
			if(!$smes && ($mhasta > date('Ymd') && $mhasta < (date('Y')+2)*10000+1231)){
				$mk_actual = mktime(0, 0, 0, intval(substr($mhasta,4,2)), 1, substr($mhasta,0,4));
				$sven = false;
			}else{
				$mk_actual = mktime(0, 0, 0, date('n'), 1, date('Y'));
			}

			if($sven){
				$operator='>';
			}else{
				$operator='>=';
			}

			$fecha=$this->db->escape(date('Y-m-d',$mk_actual));
			$break=false;
			$mSQL ="
				SELECT a.id, a.numero contrato, TRIM(b.nombre) AS nombre, TRIM(b.rifci) AS rifci, TRIM(b.cliente) AS cliente, b.tipo,
					a.codigo, b.dire11 AS direc, a.cantidad, a.precio, a.base, b.telefono, a.descrip, c.iva, a.upago,
					EXTRACT(YEAR_MONTH FROM a.inicio ) inicio, TRIM(b.vendedor) AS vendedor, a.inicio AS inic,
					c.precio1,c.precio2,c.precio3,c.precio4,c.modides
				FROM sclicont a
				JOIN scli b ON a.cliente=b.cliente
				JOIN sinv c ON a.codigo=c.codigo
				WHERE a.status = 'A' AND  ${fecha} ${operator} DATE_FORMAT(COALESCE(a.upago,(a.inicio - INTERVAL DAY(a.inicio)-1 DAY)), '%Y-%m-01') ${ww}
				ORDER BY b.rifci";

			$_POST = array();
			$query = $this->db->query($mSQL);
			$arow  = $i = 0;
			$crow  = $query->num_rows();
			$cliente=$dbcliente='';
			foreach($query->result() as $row){ 
				$arow++;

				if($row->cliente!=$cliente){ //Guarda la factura
dk:   // No quitar es una cabra mientras se busca una solucion mejor
					if(!empty($cliente) && $i>0){
						$dbcliente = $this->db->escape($cliente);

						if($this->_eticketc){ //Inicio servicio de ticket
							//Marca las que va a facturar
							$sql = "UPDATE ticketitcli SET factura='PEN' WHERE estado='A' AND cliente=${dbcliente}";
							$ban = $this->db->simple_query($sql);

							//Servicio de tickets standar
							$sql = "SELECT SUM(COALESCE(a.montohora*a.hora,0)) AS monto, SUM(a.hora) AS horas
							FROM ticketitcli AS a
							LEFT JOIN sinv AS b ON a.codigo=b.codigo
							WHERE a.estado='A' AND a.cliente=${dbcliente} AND a.factura='PEN' AND b.codigo IS NULL";
							$qquery = $this->db->query($sql);
							if($qquery->num_rows()>0){
								foreach($qquery->result() as $itrrow){
									if($itrrow->horas<=0) continue;
									$preca = round(($itrrow->monto/(1+($horatrow['iva']/100)))/$itrrow->horas,2);

									$_POST['codigoa_'.$i]   = $ticcod;
									$_POST['lote_'.$i]      = 0;
									$_POST['desca_'.$i]     = $horatrow['descrip'];
									$_POST['detalle_'.$i]   = $horatrow['descrip'];
									$_POST['cana_'.$i]      = $itrrow->horas;
									$_POST['preca_'.$i]     = $preca;
									$_POST['tota_'.$i]      = round($preca*$itrrow->horas,2);
									$_POST['precio1_'.$i]   = $horatrow['precio1'];
									$_POST['precio2_'.$i]   = $horatrow['precio2'];
									$_POST['precio3_'.$i]   = $horatrow['precio3'];
									$_POST['precio4_'.$i]   = $horatrow['precio4'];
									$_POST['descu_'.$i]     = 0;
									$_POST['itiva_'.$i]     = $horatrow['iva'];
									$_POST['sinvpeso_'.$i]  = 0;
									$_POST['sinvtipo_'.$i]  = $horatrow['tipo'];

									$monto += round($_POST['tota_'.$i]*(1+($horatrow['iva']/100)),2);
									$i++;
								}
							}

							//Servicios especiales
							$sql = "
							SELECT  TRIM(b.codigo) AS codigo, TRIM(a.descrip) AS descrip, a.monto, b.descrip AS sinvdescrip,
									b.precio1, b.precio2, b.precio3, b.precio4, b.tipo, b.iva
							FROM ticketitcli AS a
							JOIN sinv AS b ON a.codigo=b.codigo
							WHERE a.estado='A' AND a.monto>0 AND a.factura='PEN' AND a.cliente=${dbcliente}";
							$qquery = $this->db->query($sql);
							if($qquery->num_rows()>0){
								foreach($qquery->result() as $itrrow){
									$preca = round($itrrow->monto/(1+($itrrow->iva/100)),2);

									$_POST['codigoa_'.$i]   = $itrrow->codigo;
									$_POST['lote_'.$i]      = 0;
									$_POST['desca_'.$i]     = $itrrow->sinvdescrip;
									$_POST['detalle_'.$i]   = $itrrow->descrip;
									$_POST['cana_'.$i]      = 1;
									$_POST['preca_'.$i]     = $preca;
									$_POST['tota_'.$i]      = $preca;
									$_POST['precio1_'.$i]   = $itrrow->precio1;
									$_POST['precio2_'.$i]   = $itrrow->precio2;
									$_POST['precio3_'.$i]   = $itrrow->precio3;
									$_POST['precio4_'.$i]   = $itrrow->precio4;
									$_POST['descu_'.$i]     = 0;
									$_POST['itiva_'.$i]     = $itrrow->iva;
									$_POST['sinvpeso_'.$i]  = 0;
									$_POST['sinvtipo_'.$i]  = $itrrow->tipo;

									$monto += round($_POST['tota_'.$i]*(1+($itrrow->iva/100)),2);
									$i++;
								}
							}
						} //Fin servicio de tickets


						$_POST['tipo_0']      = '';
						$_POST['sfpafecha_0'] = '';
						$_POST['num_ref_0']   = '';
						$_POST['banco_0']     = '';
						$_POST['monto_0']     = $monto;

						if(!$pend){
							$sql    = "SELECT SUM(monto*(tipo_doc IN ('FC','GI','ND'))) AS debe, SUM(monto*(tipo_doc IN ('NC','AB','AN'))) AS haber FROM smov WHERE cod_cli=${dbcliente}";
							$qquery = $this->db->query($sql);
							if($qquery->num_rows()>0){
								$rrow  = $qquery->row();
								$saldo = $rrow->debe-$rrow->haber;
							}

							$saldo += $monto;
							$sql="UPDATE scli SET credito='S',tolera=10,maxtole=10,limite=IF(${saldo}>limite,${saldo},limite), formap=IF(formap=0 OR formap IS NULL,10,formap) WHERE cliente=${dbcliente}";
							$this->db->query($sql);
						}

						ob_start();
							$this->dataedit();
							$rt = ob_get_contents();
						@ob_end_clean();
						$getdata=json_decode($rt,true);

						//Limpia las validaciones
						$this->validation->_error_array    = array();
						$this->validation->_rules          = array();
						$this->validation->_fields         = array();
						$this->validation->_error_messages = array();
						//Fin de la limpieza de validaciones

						if($getdata['status']=='A'){
							//$id = $getdata['pk']['id'];
							$rrt['cana']++;
							//Actualiza la fecha de pago
							foreach($ids as $iid=>$fpag){
								$dbfpag= $this->db->escape($fpag);
								$ban = $this->db->simple_query("UPDATE sclicont SET upago=${dbfpag} WHERE id=".$iid);
							}

							if($this->_eticketc){ //Marca los ticket como facturados
								$dbsfacnum = $this->db->escape($getdata['numero']);
								$sql = "UPDATE ticketitcli SET estado='F', factura=${dbsfacnum} WHERE estado='A' AND factura='PEN' AND cliente=${dbcliente}";
								$ban = $this->db->simple_query($sql);
							}
						}else{
							$rrt['status'] = 'B';
							$rrt['msj']   .= $getdata['mensaje'];
						}
						if($break) break;
					}
					//Fin de guardar la factura

					$vd = (empty($row->vendedor))?$this->secu->getvendedor():$row->vendedor;
					if(empty($vd)) $vd = $this->datasis->dameval('SELECT vendedor FROM scli WHERE cliente='.$dbcliente);
					//Crea el encabezado para la proxima
					$_POST=array();
					$_POST['btn_submit']  = 'Guardar';
					$_POST['pfac']        = '';
					$_POST['fecha']       = dbdate_to_human(date('Y-m-d'));
					$_POST['cajero']      = '';
					$_POST['vd']          = (empty($row->vendedor))?$this->secu->getvendedor():$row->vendedor;
					$_POST['almacen']     = $alma;
					$_POST['tipo_doc']    = 'F';
					$_POST['referen']     = $pend? 'P' :'C';
					$_POST['factura']     = '';
					$_POST['cod_cli']     = $row->cliente;
					$_POST['sclitipo']    = '1';
					$_POST['nombre']      = $row->nombre;
					$_POST['rifci']       = $row->rifci;
					$_POST['direc']       = $row->direc;
					$_POST['snte']        = '';
					$_POST['observ1']     = '';

					$ids=array();
					$i = $saldo = $monto =0;
					$dbcliente= $this->db->escape($row->cliente);
					$cliente=$row->cliente;
				}

				if(empty($row->upago)){
					$up_actual = mktime(0, 0, 0, intval(substr($row->inic,5,2))-1, 1, substr($row->inic,0,4));
					//if($up_actual>=$mk_actual) continue;
					$row->upago = date('Y-m-d',$up_actual);
				}
				$imas=1;

				$arr_upago = explode('-',$row->upago);
				$mk_upago  = mktime(0, 0, 0, intval($arr_upago[1])+$imas, 1, $arr_upago[0]);

				$canaren=0;
				do{
					$canaren++;
					$upago = date('Y-m-d',$mk_upago);
					$desde = substr($upago,5,2).'/'.substr($upago,0,4);

					if($canaren>1){
						$_POST['detalle_'.$i]  .= ", ${desde}";
						$_POST['cana_'.$i]     += $row->cantidad;
						$_POST['tota_'.$i]     += $row->base;
					}else{
						$contrato = $row->contrato;
						$_POST['codigoa_'.$i]   = $row->codigo;
						$_POST['lote_'.$i]      = 0;
						$_POST['desca_'.$i]     = $row->descrip;
						$_POST['detalle_'.$i]   = $row->descrip." Contrato Nro. ${contrato} <#mes#>: ${desde}";
						$_POST['cana_'.$i]      = $row->cantidad;
						$_POST['preca_'.$i]     = $row->precio;
						$_POST['tota_'.$i]      = $row->base;
						$_POST['precio1_'.$i]   = $row->precio1;
						$_POST['precio2_'.$i]   = $row->precio2;
						$_POST['precio3_'.$i]   = $row->precio3;
						$_POST['precio4_'.$i]   = $row->precio4;
						$_POST['descu_'.$i]     = 0;
						$_POST['itiva_'.$i]     = $row->iva;
						$_POST['sinvpeso_'.$i]  = 0;
						$_POST['sinvtipo_'.$i]  = 'Servicio';
						//$_POST['upago']         = $upago;

						$_POST['sinvmodides_'.$i] = $row->modides;
						$_POST['contrato_'.$i]    = $row->contrato;
					}
					$_POST['upago_'.$i] = $upago;

					$monto += round($row->base*(1+($row->iva/100)),2);
					$ids[$row->id] = $upago;

					$arr_upago = explode('-',$upago);
					$mk_upago  = mktime(0, 0, 0, intval($arr_upago[1])+1, 1, $arr_upago[0]);

					if($sven){
						$ccondi = ($mk_upago< $mk_actual);
					}else{
						$ccondi = ($mk_upago<=$mk_actual);
					}
				}while($ccondi && (!$smes));

				if($canaren>1){
					$_POST['detalle_'.$i] = str_replace('<#mes#>','meses',$_POST['detalle_'.$i]);
				}else{
					$_POST['detalle_'.$i] = str_replace('<#mes#>','mes',$_POST['detalle_'.$i]);
				}

				$i++;

				if($arow==$crow && $i>0){
					$break=true;
					goto dk;
				}
			}
			echo json_encode($rrt);
		}
	}

	//******************************************************************
	// Crea una factura desde una factura de otra empresa
	function creafromotro(){
		$id     = $this->input->post('id');
		$codigo = $this->input->post('codigo');
		$porcen = $this->input->post('porcen');
		$db     = $this->datasis->traevalor('SFACINSERTA','Crea factura en otra empresa','SFAC');
		if ( $db != '')
			$this->fcreafromotro( $id, $codigo, $porcen);
	}

	//******************************************************************
	function fcreafromotro( $id, $codigo = '', $porcen = 0){
		$inserta = $this->datasis->traevalor('SFACINSERTA','Empresas donde insertar las facturas','SFAC');
		if ( $inserta == '') return false;
		$asocia = explode(' ',$inserta);
		foreach($asocia as $db ){
			//El item a utilizar debe tener en modelo la palabra defecto y el % debe ser margenu
			if ( $codigo == '')
				$codigo = $this->datasis->dameval('SELECT codigo  FROM '.$db.'.sinv WHERE modelo="DEFECTO" AND MID(tipo,1,1)="S" LIMIT 1');

			// El porcentaje sale de la zona
			$mSQL = 'SELECT c.margen FROM sfac a JOIN scli b ON a.cod_cli = b.cliente JOIN zona c ON b.zona = c.codigo WHERE a.id = '.$id;

			if( $porcen == 0 )
				$porcen = $this->datasis->dameval($mSQL);

			if( $porcen == 0 ) $porcen=3;
	
			if ( $codigo == '') return false;

			$factura = $this->datasis->damereg("SELECT * FROM sfac WHERE id=".$this->db->escape($id));
			$usr   = $this->session->userdata('usuario');
			$dbusr = $this->db->escape($usr);
			$item  = $this->datasis->damereg('SELECT * FROM '.$db.'.sinv WHERE codigo='.$this->db->escape($codigo));

			$this->db->query("INSERT INTO ".$db.".nsfacp VALUES(null, ${dbusr}, now())");
			$numero = '_'.str_pad($this->db->insert_id(), 7, '0', STR_PAD_LEFT);

			$this->db->query("INSERT INTO ".$db.".ntransap VALUES(null, ${dbusr}, now())");
			$transac =  str_pad($this->db->insert_id(), 8, '0', STR_PAD_LEFT);

			$data = array();

			$data['tipo_doc']  = 'F';
			$data['numero']    = $numero;
			$data['fecha']     = $factura['fecha'];
			$data['vence']     = $factura['vence'];
			$data['vd']        = $factura['vd'];
			$data['cod_cli']   = $factura['cod_cli'];
			$data['rifci']     = $factura['rifci'];
			$data['nombre']    = $factura['nombre'];
			$data['direc']     = $factura['direc'];
			$data['dire1']     = $factura['dire1'];
			$data['orden']     = $factura['orden'];
			$data['referen']   = 'P';
			$data['iva']       = round($factura['iva']*$porcen/100,2);
			$data['inicial']   = 0;
			$data['totals']    = round($factura['totals']*$porcen/100,2);
			$data['totalg']    = round($factura['totalg']*$porcen/100,2);
			$data['observa']   = $factura['observa'];
			$data['observ1']   = $factura['numero'];
			$data['almacen']   = '0001';
			$data['peso']      = 0;
			$data['usuario']   = $factura['usuario'];
			$data['estampa']   = $factura['estampa'];
			$data['hora']      = $factura['hora'];
			$data['transac']   = $transac;
			$data['exento']    = $factura['exento'];
			$data['montasa']   = $factura['montasa'];
			$data['tasa']      = $factura['tasa'];
			$data['monadic']   = $factura['monadic'];
			$data['sobretasa'] = $factura['sobretasa'];
			$data['reducida']  = $factura['reducida'];
			$data['monredu']   = $factura['monredu'];
			$data['maestra']   = $numero;

			$this->db->insert($db.'.sfac',$data);
			$idfac = $this->db->insert_id();

			// Guarda el detalle *******************************************
			$data = array();
			$data['tipoa']    = 'F';
			$data['numa']     = $numero;
			$data['codigoa']  = $codigo;
			$data['lote']     = '0';
			$data['desca']    = $item['descrip'];
			$data['cana']     = 1;
			$data['preca']    = round($factura['totals']*$porcen/100,2);
			$data['tota']     = round($factura['totals']*$porcen/100,2);
			$data['iva']      = $item['iva'];
			$data['precio4']  = $item['precio4'];
			$data['descu']    = 0;
			$data['detalle']  = '';
			$data['combo']    = '';
			$data['usuario']  = $factura['usuario'];
			$data['estampa']  = $factura['estampa'];
			$data['hora']     = $factura['hora'];
			$data['transac']  = $transac;
			$data['id_sfac']  = $idfac;
			$this->db->insert($db.'.sitems',$data);
		}

		return 'Facturas generadas '.$numero.' por un monto de '.nformat($data["tota"]);
	}

	//******************************************************************
	// Ejecuta codigo desde la bd
	function ejeval(){
		$nombre    = $this->uri->segment($this->uri->total_segments()-1);
		$parametro = $this->uri->segment($this->uri->total_segments());
		$code      = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre='.$this->db->escape($nombre));
		$code = '$parametro="'.$parametro.'";'."\n".$code;
		$this->datasis->meval($code);
	}

	//******************************************************************
	// Notificar por Correo
	function mailnoti($id = 0){
		$puede = $this->datasis->traevalor('SFACMAIL','Activa el envio de correos al facturar','SFAC');
		if ( $puede != 'S' ) return;
		$id = intval($id);
		if ($id == 0)
			$id = intval($this->uri->segment($this->uri->total_segments()));

		if ($id == 0)  return;
		$numero   = $this->datasis->dameval('SELECT maestra FROM sfac WHERE id='.$id);
		if(empty($numero)) return;
		$dbnumero = $this->db->escape($numero);
		$pfac   = $this->datasis->damereg('SELECT a.*, b.email, b.zona FROM sfac a JOIN scli b ON a.cod_cli=b.cliente WHERE a.numero='.$dbnumero);
		$email  = $pfac['email'];
		if(empty($email)) return;
		$salida = $this->datasis->formato('SFACMAIL',$pfac['id']);
		if ($salida == '' ) return;
		$titulo = $this->datasis->traevalor('TITULO1');
		
		$zona = $this->datasis->damereg('SELECT * FROM zona WHERE codigo='.$this->db->escape($pfac['zona']));
		if (empty($zona)){
			$ret = $this->datasis->correo( $email, $titulo.' factura cargada', $salida, $tipo='html' );	
		} else {
			$user   = trim($zona['correo']);
			$from   = 'Zona '.$zona['nombre'].' <'.$user.'>';
			$pass   = trim($zona['clave']);
			//echo $salida;
			$ret = $this->datasis->correoenv( $from, $user, $pass, $email, $titulo.' factura cargada', $salida, $tipo='html' );	
		}
	}

	//******************************************************************
	// Aplica descuento a Factura
	function aplides($numero, $descu){
		$dbnumero = $this->db->escape($numero);

		if ($descu <= 0){
			//echo 'El descuento no puede ser '.$descu;
			return true;
		}
		$descu = (100-$descu)/100;

		$hay = $this->datasis->dameval('SELECT count(*) FROM sfac WHERE tipo_doc="F" AND numero='.$dbnumero);

		if ($hay <> 1){
			//echo 'La factura no existe '.$numero;
			return true;
		}

		$mSQL = 'SELECT numero 
				FROM sfac 
				WHERE if(maestra="" OR maestra IS null, numero='.$dbnumero.',maestra='.$dbnumero.')';

		$factus = $this->db->query($mSQL);
		foreach( $factus->result_array() as $numa ){
			$dbnuma = $this->db->escape($numa['numero']);
			// Cambia precio
			$mSQL = "
				UPDATE sitems  a SET a.preca   = ROUND(a.preca*${descu},2)
				WHERE a.tipoa = 'F' AND a.numa = ${dbnuma}";
			$this->db->query($mSQL);
			$mSQLs = $mSQL;

			$mSQL = "UPDATE sitems  a SET a.tota = a.cana*a.preca 
					WHERE a.tipoa='F' AND a.numa = ${dbnuma}";
			$this->db->query($mSQL);
			$mSQLs .= $mSQL;

			// Totaliza las factura
			$mSQL = "
				UPDATE sfac aa JOIN
				(
					SELECT a.tipoa, a.numa, 
					sum(a.tota) itotals, 
					round(sum(a.tota*(100+a.iva)/100),2) itotalg, 
					round(sum(a.tota*(100+a.iva)/100),2)-sum(a.tota) impu,
					sum(tota*(a.iva=0)) iexento
					FROM sitems a
					JOIN sfac   b  ON a.tipoa=b.tipo_doc AND a.numa = b.numero
					WHERE a.tipoa='F' AND a.numa = ${dbnuma}
					GROUP BY a.numa
				) bb ON aa.numero = bb.numa AND aa.tipo_doc = bb.tipoa
				SET
				aa.totals  = bb.itotals,
				aa.totalg  = bb.itotalg,
				aa.iva     = bb.impu,
				aa.exento  = bb.iexento, 
				aa.tasa    = bb.impu,
				aa.montasa = bb.itotals-bb.iexento
				WHERE aa.tipo_doc='F' AND aa.numero = ${dbnuma}";
			$this->db->query($mSQL);
			$mSQLs .= $mSQL;
		
			// Cambia smov
			$mSQL = "
				UPDATE sfac a 
				JOIN smov b ON a.transac=b.transac
				SET
				b.monto    = a.totalg, 
				b.impuesto = a.iva, 
				b.montasa  = a.montasa, 
				b.tasa     = a.tasa, 
				b.exento   = b.exento
				WHERE a.tipo_doc='F' AND a.numero  = ${dbnuma}";
			$this->db->query($mSQL);
			$mSQLs .= $mSQL;
			logusu('sfac','aplicades '.$mSQLs.' '.$numa['numero']);
		}
	}

	//******************************************************************
	//
	function instalar(){
		$this->datasis->traevalor('SFACDESCFIN','Aplicar descuento financiero automatico en devoluciones','SFAC');
		$this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');

		$campos = $this->db->list_fields('sfac');
		if(!in_array('freiva',$campos)) $this->db->query("ALTER TABLE sfac ADD freiva DATE ");
		if(!in_array('ereiva',$campos)) $this->db->query("ALTER TABLE sfac ADD ereiva DATE AFTER freiva");

		if(!in_array('entregado',$campos)){
			$this->db->query("ALTER TABLE sfac ADD entregado DATE ");
			$this->db->query("UPDATE sfac SET entregado=fecha");
		}

		if(!in_array('reiva', 	 $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN reiva     DECIMAL(19,4) NULL COMMENT "Retencion de IVA"');
		if(!in_array('comiadi',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN comiadi   DECIMAL(10,2) DEFAULT 0 ');
		if(!in_array('upago',    $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN upago     INT(10)');
		if(!in_array('manual',   $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN manual    CHAR(1)       NULL DEFAULT "N"');
		if(!in_array('descuento',$campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN descuento DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('pagacon',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN pagacon   DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('maestra',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN maestra   VARCHAR(8)    NULL DEFAULT "" AFTER descuento');
		if(!in_array('reparto',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN reparto   INT(11)       NULL DEFAULT "0" AFTER manual');
		if(!in_array('embalada', $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN embalada  CHAR(1)       NULL DEFAULT "N" AFTER reparto');
		if(!in_array('fembalada',$campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN fembalada DATETIME NULL DEFAULT NULL AFTER embalada');
		if(!in_array('rcobro',   $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN rcobro    INT(11)       NULL DEFAULT 0 AFTER reparto');
		if(!in_array('basecomi', $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN basecomi  DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('totalcana',$campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN totalcana DECIMAL(13,3) NULL DEFAULT "0"');
		if(!in_array('reduiva',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN reduiva   DECIMAL(10,2) NULL DEFAULT "0.00"');
		if(!in_array('rebamonto',$campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN rebamonto DECIMAL(17,2) NULL DEFAULT "0.00" AFTER reduiva');
		if(!in_array('guia',     $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN guia      VARCHAR(50)   NULL DEFAULT NULL COMMENT "Guia de traslado"');
		if(!in_array('unidades', $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN unidades INT NULL DEFAULT "0" COMMENT "Cantidad de unidades" AFTER guia');

		if(!in_array('fprevisada',$campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN fprevisada CHAR(1) NULL DEFAULT "N"');
		if(!in_array('bloquea',   $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN bloquea VARCHAR(1) NULL DEFAULT "N" COMMENT "No permite mas cambios"');
		if(!in_array('estado',    $campos)) $this->db->query('ALTER TABLE sfac ADD estado VARCHAR(8)');
		if(!in_array('percepcion',$campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN percepcion DECIMAL(18,4) NULL DEFAULT "0.0000"');
		if(!in_array('igtf',      $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN igtf       DECIMAL(18,4) NULL DEFAULT "0.0000"');

		if(!in_array('renglones',$campos)){
			$this->db->query("ALTER TABLE sfac ADD COLUMN renglones INT NULL DEFAULT '0' AFTER `totalcana`");
			$sql = "UPDATE  sfac AS a
				JOIN (SELECT numa, tipoa,COUNT(*) AS cana FROM sitems GROUP BY numa, tipoa) AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
				SET a.renglones=b.cana WHERE a.renglones<=0";
			$this->db->query($sql);
		}

		if(!in_array('repcob',$campos)){
			$mSQL="ALTER TABLE sfac ADD COLUMN repcob CHAR(2) NULL DEFAULT NULL COMMENT 'Cobro en reparto' AFTER `basecomi`";
			$this->db->query($mSQL);
			$mSQL="ALTER TABLE sfac CHANGE COLUMN entregado entregado DATETIME NULL DEFAULT NULL AFTER `maestra`;";
			$this->db->query($mSQL);
		}

		if(!in_array('descu1',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN descu1     DECIMAL(10,2) NULL DEFAULT '0' AFTER descuento ");
		if(!in_array('descu2',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN descu2     DECIMAL(10,2) NULL DEFAULT '0' AFTER descu1 ");
		if(!in_array('descu3',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN descu3     DECIMAL(10,2) NULL DEFAULT '0' AFTER descu2 ");
		if(!in_array('bultos',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN bultos     INT(10)       NULL DEFAULT '0' ");
		if(!in_array('descutot',  $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN descutot   DECIMAL(17,2) NULL DEFAULT '0' ");
		if(!in_array('aplicades', $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN aplicadesc BOOLEAN       NULL DEFAULT '0' AFTER descutot");

		if(!in_array('spre',     $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN spre     VARCHAR(8) NULL DEFAULT '' ");

		if(!in_array('prepara',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN prepara    VARCHAR(1) NULL DEFAULT 'N' AFTER spre ");
		if(!in_array('imprepa',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN imprepa    VARCHAR(1) NULL DEFAULT 'N' AFTER prepara ");
		if(!in_array('fprepa',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN fprepa     DATETIME   NULL        COMMENT 'Hora de Preparacion' AFTER rebamonto");
		if(!in_array('fimpre',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN fimpre     DATETIME   NULL        COMMENT 'Hora de impresion de hoja de picking' AFTER fprepa");
		if(!in_array('entregable',$campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN entregable CHAR(1)    NULL DEFAULT 'S' COMMENT 'Si la factura se puede entregar o repartir'");
		if(!in_array('envmail',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN envmail    CHAR(1)    NULL DEFAULT 'N' COMMENT 'Si se envio por email'");
		if(!in_array('tipofac',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN tipofac    CHAR(1)    NULL DEFAULT 'I' COMMENT 'Tipo de factura Inv, Serv, Mix'");
		if(!in_array('snteu',     $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN snteu      VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de NE parcial o unica'");
		if(!in_array('comidoc',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN comidoc    VARCHAR(8) NULL DEFAULT NULL COMMENT 'Relacion de Pago de Comisiones'");
		if(!in_array('zonares',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN zonares    VARCHAR(8) NULL DEFAULT NULL COMMENT 'Zona de Restaurante'");
		if(!in_array('corte',     $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN corte      VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de corte'");

		//Creacion de campos dolarizados en sfac
		$campos = $this->db->list_fields('sfac');
		if(!in_array('ivad', 	    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN ivad 	    DECIMAL(19,4) NULL COMMENT 'IVA dolar'");
		if(!in_array('iniciald',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN iniciald    DECIMAL(19,4) NULL COMMENT 'Inicial dolar'");
		if(!in_array('totalsd',     $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN totalsd     DECIMAL(19,4) NULL COMMENT 'Subtotal dolar'");
		if(!in_array('totalgd',     $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN totalgd     DECIMAL(19,4) NULL COMMENT 'Total dolar'");
		if(!in_array('comicald',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN comicald    DECIMAL(19,4) NULL COMMENT 'Comision dolar'");
		if(!in_array('exentod',     $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN exentod     DECIMAL(19,4) NULL COMMENT 'Exento dolar'");
		if(!in_array('tasad', 	    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN tasad       DECIMAL(19,4) NULL COMMENT 'Tasa dolar'");
		if(!in_array('reducidad',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN reducidad   DECIMAL(19,4) NULL COMMENT 'Reducida dolar'");
		if(!in_array('sobretasad',  $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN sobretasad  DECIMAL(19,4) NULL COMMENT 'Sobre tasa dolar'");
		if(!in_array('montasad',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN montasad    DECIMAL(19,4) NULL COMMENT 'Montasa dolar'");
		if(!in_array('monredud',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN monredud    DECIMAL(19,4) NULL COMMENT 'Monredu dolar'");
		if(!in_array('monadicd',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN monadicd    DECIMAL(19,4) NULL COMMENT 'Monadic dolar'");
		if(!in_array('reivad', 	    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN reivad      DECIMAL(19,4) NULL COMMENT 'Retencion IVA dolar'");
		if(!in_array('comiadid',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN comiadid    DECIMAL(19,4) NULL COMMENT 'Comision adicional dolar'");
		if(!in_array('pagacond',    $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN pagacond    DECIMAL(19,4) NULL COMMENT 'Pagacon dolar'");
		if(!in_array('basecomid',   $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN basecomid   DECIMAL(19,4) NULL COMMENT 'Base comision dolar'");
		if(!in_array('dolarcambio', $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN dolarcambio DECIMAL(19,4) NULL COMMENT 'Tasa dolar'");
		if(!in_array('moneda',      $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN moneda      VARCHAR(3)    NULL COMMENT 'Moneda'");
		if(!in_array('cambio',      $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN cambio      DECIMAL(19,4) NULL COMMENT 'Tasa dolar'");
		if(!in_array('dolar',       $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN dolar       DECIMAL(19,4) NULL COMMENT 'Tasa dolar'");
		//**************************************

		if(!in_array('id'  ,$campos)){
			$this->db->simple_query('ALTER TABLE sfac DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE sfac ADD UNIQUE INDEX tipo_doc, numero (numero)');
			$this->db->simple_query('ALTER TABLE sfac ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('sclisucu' ,$campos)){
			$this->db->simple_query('ALTER TABLE `sfac` ADD COLUMN `sclisucu` INT(11) NULL DEFAULT NULL AFTER `cod_cli`');
			$this->db->simple_query('ALTER TABLE `smov` ADD COLUMN `sclisucu` INT(11) NULL DEFAULT NULL AFTER `nroriva`');

			$mSQL='CREATE TABLE IF NOT EXISTS sclisucu (
				 id       INT(11) NOT NULL AUTO_INCREMENT,
				 cliente  CHAR(5) NULL DEFAULT NULL,
				 nombre   VARCHAR(100) NULL DEFAULT NULL,
				 direc    TEXT NULL,
				 telefono VARCHAR(50) NULL DEFAULT NULL,
				 ciudad   VARCHAR(40) NULL DEFAULT NULL,
				 estado   INT(11) NULL DEFAULT NULL,
				 vendedor VARCHAR(5) NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX cliente (cliente)
			)
			COMMENT="Sucursal de clientes"';
			$this->db->simple_query($mSQL);
		}

		$campos = $this->db->list_fields('sitems');
		if(!in_array('descu',   $campos)) $this->db->query('ALTER TABLE sitems ADD descu    DECIMAL(10,2) NULL DEFAULT "0" ');
		if(!in_array('lote',    $campos)) $this->db->query('ALTER TABLE sitems ADD lote     VARCHAR(12)   NULL DEFAULT "" AFTER descu');
		if(!in_array('recurso', $campos)) $this->db->query('ALTER TABLE sitems ADD recurso  VARCHAR(10)   NULL DEFAULT NULL');
		if(!in_array('upago',   $campos)) $this->db->query('ALTER TABLE sitems ADD upago    DATE          NULL DEFAULT NULL');
		if(!in_array('contrato',$campos)) $this->db->query('ALTER TABLE sitems ADD contrato CHAR(8)       NULL DEFAULT NULL');
		if(!in_array('ultimo',  $campos)) $this->db->query('ALTER TABLE sitems ADD ultimo   DECIMAL(18,2) NULL DEFAULT NULL AFTER costo');
		if(!in_array('barra',   $campos)) $this->db->query('ALTER TABLE sitems ADD barra    VARCHAR(15)   NULL DEFAULT NULL COMMENT "Cod de barras por el que paso el producto en el POS"');
		if(!in_array('comanda', $campos)) $this->db->query('ALTER TABLE sitems ADD comanda  INT(11)       NULL DEFAULT "0"  COMMENT "Numero de comanda a la cocina"');
		if(!in_array('combo',   $campos)) $this->db->query('ALTER TABLE sitems ADD combo    VARCHAR(15)   NULL DEFAULT NULL COMMENT "Codigo del Combo"');
		if(!in_array('id_sfac', $campos)) $this->db->query('ALTER TABLE sitems ADD id_sfac  INT(11)       NULL DEFAULT "0"  COMMENT "Id del encabezado"');

		//****************************************
		//Creacion de campos dolarizados en sitems
		$campos = $this->db->list_fields('sitems');
		if(!in_array('precad', 	    $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN precad      DECIMAL(19,4) NULL COMMENT "Precio unitario dolar"');
		if(!in_array('totad', 	    $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN totad       DECIMAL(19,4) NULL COMMENT "Total dolar"');
		if(!in_array('costod', 	    $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN costod      DECIMAL(19,4) NULL COMMENT "Costo dolar"');
		if(!in_array('ultimod',	    $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN ultimod     DECIMAL(19,4) NULL COMMENT "Ultimo precio compra dolar"');
		if(!in_array('pvpd', 	    $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN pvpd        DECIMAL(19,4) NULL COMMENT "PVP dolar"');
		if(!in_array('mostradod',   $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN mostradod   DECIMAL(19,4) NULL COMMENT "Precio umostrado dolar"');
		if(!in_array('precio4d',    $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN precio4d    DECIMAL(19,4) NULL COMMENT "Precio4 dolar"');
		if(!in_array('dolarcambio', $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN dolarcambio DECIMAL(19,4) NULL COMMENT "Tasa dolar"');

		//Creacion de campos dolarizados en sfpa
		$campos = $this->db->list_fields('sfpa');
		if(!in_array('cuentach',    $campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN cuentach    VARCHAR(22)   NULL DEFAULT NULL');
		if(!in_array('cierre', 		$campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN cierre      VARCHAR(*)    NULL DEFAULT NULL');
		if(!in_array('montod', 	    $campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN montod      DECIMAL(19,4) NULL COMMENT "Monto dolar"');
		if(!in_array('cambiod', 	$campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN cambiod     DECIMAL(19,4) NULL COMMENT "Cambiod dolar"');
		if(!in_array('montodivd', 	$campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN montodivd   DECIMAL(19,4) NULL COMMENT "Montodiv dolar"');
		if(!in_array('dolarcambio', $campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN dolarcambio DECIMAL(19,4) NULL COMMENT "Tasa dolar"');

		//Creacion de campos igtf 
		if(!in_array('percepcion', 	$campos)) $this->db->query("ALTER TABLE sfpa ADD COLUMN percepcion DECIMAL(18,4) NULL DEFAULT '0.0000'");
		if(!in_array('igtf', 		$campos)) $this->db->query("ALTER TABLE sfpa ADD COLUMN igtf       DECIMAL(18,4) NULL DEFAULT '0.0000'");

		$campos = $this->db->list_fields('spre');
		if(!in_array('vence',  $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN vence    DATE         NULL DEFAULT NULL AFTER peso' );

		$campos = $this->db->list_fields('sinv');
		if(!in_array('modides', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN modides CHAR(1) NULL COMMENT 'Evita modificar descripcion en servicios'");

		$campos=$this->db->list_fields('grup');
		if(!in_array('status',  $campos)) 
			$this->db->query('ALTER TABLE grup ADD COLUMN status CHAR(1) NULL DEFAULT "A"');
		$this->db->simple_query('UPDATE grup SET status="A" WHERE status IS NULL');

		$mSQL = 'INSERT INTO tarjeta (tipo, nombre, activo) 
				 VALUES ("FD", "FACTURA DIVIDIDA", "S")';
		$this->db->simple_query($mSQL);

		$campos = $this->db->list_fields('snte');
		if(!in_array('prefac',   $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN prefac   VARCHAR(8) NULL DEFAULT NULL COMMENT "Numero de prefactura"');
		if(!in_array('zonares',  $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN zonares  VARCHAR(8) NULL DEFAULT NULL COMMENT "Zona de Restaurante"');

		$campos = $this->db->list_fields('itsnte');
		if(!in_array('lote',     $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN lote     VARCHAR(12)   NULL DEFAULT ""  ');
		if(!in_array('pond',     $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN pond     DECIMAL(17,2) NULL DEFAULT "0" ');
		if(!in_array('ultimo',   $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN ultimo   DECIMAL(17,2) NULL DEFAULT "0" ');
		if(!in_array('standard', $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN standard DECIMAL(17,2) NULL DEFAULT "0" ');
		if(!in_array('dolar',    $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN dolar    DECIMAL(17,4) NULL DEFAULT "0" ');
		if(!in_array('id_sitems',$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN id_sitems INT(11)     NULL DEFAULT "0" ');


		if(!$this->db->table_exists('sitemsaupreca')){
			$mSQL='CREATE TABLE sitemsaupreca (
				id        INT(11) NOT   NULL AUTO_INCREMENT,
				id_sfac   INT(11) NOT   NULL DEFAULT "0",
				codigo    VARCHAR(15)   NULL DEFAULT NULL,
				cliente   VARCHAR(15)   NULL DEFAULT NULL,
				usuario   VARCHAR(15)   NULL DEFAULT NULL,
				estampa   TIMESTAMP     NULL DEFAULT CURRENT_TIMESTAMP,
				preca     DECIMAL(19,2) NULL DEFAULT NULL,
				cana      DECIMAL(10,2) NULL DEFAULT NULL,
				autoriza  CHAR(1)       NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX id_sfac (id_sfac),
				INDEX id_sfac_codigo_cliente (id_sfac, codigo, cliente)
			)
			COMMENT="Autorizacion de venta con precios bajos"';
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('lotesmov')){
			$mSQL='
				CREATE TABLE lotesmov (
					codigo   VARCHAR(15) NOT NULL DEFAULT "",
					lote     VARCHAR(12) NOT NULL DEFAULT "",
					origen   VARCHAR(10) NOT NULL,
					alma     VARCHAR(4)  NOT NULL,
					vence    DATE        NOT NULL,
					transac  VARCHAR(8)  NOT NULL,
					id_linea INT(11)     NOT NULL DEFAULT "0",
					cantidad DECIMAL(13,3)   NULL DEFAULT "0.000",
					precio   DECIMAL(17,2)   NULL DEFAULT "0.00",
					id       INT(11)     NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX codigolote (codigo, lote, transac)
				)
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		//Si existe y es la version vieja la borra
		if( $this->db->table_exists('lotesinv') ){
			$tiene = $this->datasis->damereg('SHOW COLUMNS FROM lotesinv WHERE Field="vence"');
			if ( sizeof($tiene) == 0 ){
				$this->db->query('DROP TABLE lotesinv');
				$this->crealotsinv();
			}
		}
		if(!$this->db->table_exists('lotesinv')) $this->crealotsinv();

		$campos = $this->db->list_fields('lotesinv');
		if(!in_array('consig',   $campos)) $this->db->query('ALTER TABLE lotesinv ADD COLUMN consig CHAR(1) NULL DEFAULT "S" ');
		if(!in_array('ubica',    $campos)) $this->db->query('ALTER TABLE lotesinv ADD COLUMN ubica INT(11) NULL DEFAULT "0" ');

		if( $this->db->table_exists('lotesfac') ){
			$tiene = $this->datasis->damereg('SHOW COLUMNS FROM lotesfac WHERE Field="cantidad"');
			if ( sizeof($tiene) == 0 ){
				$this->db->query('DROP TABLE lotesfac');
				$this->crealotsinv();
			}
		}
		
		//$this->db->query("FLUSH TABLES");
		if(!$this->db->table_exists('lotesfac')){
			$mSQL='
				CREATE TABLE lotesfac (
					codigo   VARCHAR(15) NOT NULL DEFAULT "",
					lote     VARCHAR(12) NOT NULL DEFAULT "",
					transac  DATE NOT        NULL DEFAULT "0000-00-00",
					cantidad INT(11)         NULL DEFAULT "0",
					id INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigol (codigo, lote, transac)
				)
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('sfacguia')){
			$mSQL='
				CREATE TABLE sfacguia (
					numero    VARCHAR(8)      NULL DEFAULT NULL,
					tipo_doc  VARCHAR(2)      NULL DEFAULT NULL,
					guia      VARCHAR(20)     NULL DEFAULT NULL,
					usuario   CHAR(12)        NULL DEFAULT NULL,
					estampa   TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
					id        INT(11)     NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id)
				)
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('pfac');
		if(!in_array('reserva', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN reserva CHAR(1) NULL DEFAULT 'N'");
		if(!in_array('autoriza',$campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN autoriza CHAR(1) NULL DEFAULT 'N'    COMMENT 'Autoriza facturar'");
		$itcampos=$this->db->list_fields('itpfac');
		if(!in_array('dxapli',   $itcampos)) $this->db->query("ALTER TABLE itpfac ADD COLUMN dxapli    VARCHAR(20)   NULL DEFAULT '0'  COMMENT 'descuento por aplicar'");
		if(!in_array('producido',$itcampos)) $this->db->query("ALTER TABLE itpfac ADD COLUMN producido DECIMAL(12,3) NULL DEFAULT '0'  COMMENT 'Cantidad producida'");
		if(!in_array('lote',     $itcampos)) $this->db->query("ALTER TABLE itpfac ADD COLUMN lote      VARCHAR(12)   NULL DEFAULT NULL COMMENT 'Lote'");
		if(!in_array('bonifica', $itcampos)) $this->db->query("ALTER TABLE itpfac ADD COLUMN bonifica  DECIMAL(12,3) NULL DEFAULT '0'  COMMENT 'Bonificacion por unidades'");
		if(!in_array('combo',    $itcampos)) $this->db->query("ALTER TABLE itpfac ADD COLUMN combo     VARCHAR(15)   NULL DEFAULT NULL COMMENT 'Codigo del Combo'");

		// Para colocar las transacciones
		$hay = $this->datasis->dameval('SELECT count(*) FROM sfac WHERE transac IS NULL');
		if ($hay > 10){
			$query = $this->db->query('SELECT tipo_doc, numero, fecha, id FROM sfac WHERE transac IS NULL ORDER BY tipo_doc, numero');
			if ($query->num_rows() > 0){
				foreach ($query->result() as $row){
					$transac = $this->datasis->fprox_numero('ntransa');
					$data = array(
						'estampa'=>$row->fecha,
						'transac'=>$transac,
						'usuario'=>'321'
					);
					$this->db->where('id = '.$row->id);
					$this->db->update('sfac',$data);
					$mSQL = 'UPDATE sitems SET transac="'.$transac.'" WHERE numa="'.$row->numero.'" AND tipoa="'.$row->tipo_doc.'"';
					$this->db->query($mSQL);
					
				}
			}
		}

		if (!$this->db->table_exists('zonarest')) {
			$mSQL="
			CREATE TABLE zonarest (
				 codigo    VARCHAR(8) NOT NULL DEFAULT '',
				 nombre    VARCHAR(30) NULL DEFAULT NULL,
				 descrip   TEXT        NULL DEFAULT NULL,
				 prefijo   CHAR(1) NOT NULL              COMMENT 'Prefijo de mesas',
				 deposito  VARCHAR(20) NULL DEFAULT NULL COMMENT 'Deposito mas cercano',
				 activa    VARCHAR(1)  NULL DEFAULT 'S'  COMMENT 'Activa Si o No',
				 icocina   VARCHAR(20) NULL DEFAULT NULL COMMENT 'Impresora de Cocina',
				 ibar      VARCHAR(20) NULL DEFAULT NULL COMMENT 'Impresora de Bar',
				 cod_gas   VARCHAR(4)  NULL DEFAULT NULL COMMENT 'Codigo en hgas',
				 color     VARCHAR(6)  NULL DEFAULT NULL COMMENT 'Color de presentacion',
				 id        INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo)
			)
			COMMENT='Zonas de Restaurante'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('zonarest');
		if(!in_array('cod_gas', $campos)) $this->db->query('ALTER TABLE zonarest ADD COLUMN cod_gas VARCHAR(4) NULL DEFAULT NULL COMMENT "Codigo en hgas" AFTER ibar');
		if(!in_array('color',   $campos)) $this->db->query('ALTER TABLE zonarest ADD COLUMN color   VARCHAR(4) NULL DEFAULT NULL COMMENT "Color de presentacion" AFTER cod_gas');

		//creacion tabla registro percepcion igtf 
		if(!in_array('pigtf' ,$campos)){
			$mSQL="
			CREATE TABLE IF NOT EXISTS pigtf (
				id         INT(11)       NOT NULL AUTO_INCREMENT,
				numero     VARCHAR(8)    DEFAULT NULL COMMENT 'Número de IGTF',
				fecha      DATE          DEFAULT NULL,
				tipo_doc   VARCHAR(2)    DEFAULT NULL COMMENT 'Tipo de documento',
				no_doc     VARCHAR(8)    DEFAULT NULL COMMENT 'Número de documento',
				cod_cli    VARCHAR(5)    DEFAULT NULL COMMENT 'Código del cliente',
				base_imp   DECIMAL(17,2) DEFAULT NULL COMMENT 'Monto Base',
				tasa       DECIMAL(10,2) DEFAULT '0'  COMMENT 'Tasa del IGTF',
				percepcion DECIMAL(17,2) DEFAULT NULL COMMENT 'Percepción del IGTF',
				transac    VARCHAR(8)    DEFAULT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY Numero (numero)
			) 
			ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}

		$campos = $this->db->list_fields('tarjeta');
		if(!in_array('percepcion', $campos)) 
			$this->db->query("ALTER TABLE tarjeta ADD COLUMN percepcion DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Tasa de Percepcion IGTF' ");

		if(!in_array('negativo',$campos)) 
			$this->db->query("ALTER TABLE tarjeta ADD COLUMN negativo CHAR(1) NULL DEFAULT 'S' AFTER cierre");

		if(!in_array('mostrar',$campos))
			$this->db->query("ALTER TABLE tarjeta ADD COLUMN mostrar CHAR(1) NULL DEFAULT 'S' AFTER negativo");


		if(!in_array('restbono' ,$campos)){
			$mSQL="
			CREATE TABLE restbono (
				numero   VARCHAR(10)   NULL DEFAULT NULL,
				factura  VARCHAR(8)    NULL DEFAULT '',
				monto    DECIMAL(10,2) NULL DEFAULT '0.00',
				montod   DECIMAL(10,2) NULL DEFAULT '0.00',
				fecha    DATE          NULL DEFAULT '0000-00-00',
				id       INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
	}

	function crealotsinv(){
		$mSQL='
			CREATE TABLE IF NOT EXISTS lotesinv (
				codigo  VARCHAR(15)   NOT NULL DEFAULT "",
				alma    VARCHAR(4)    NOT NULL DEFAULT "",
				lote    VARCHAR(12)   NOT NULL DEFAULT "",
				vence   DATE          NULL DEFAULT "0000-00-00",
				existen DECIMAL(13,3) NULL DEFAULT "0.00",
				precio  DECIMAL(17,2) NULL DEFAULT "0.00",
				id      INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigoalma (codigo, alma, lote)
			)
			ENGINE=MyISAM';
		$this->db->query($mSQL);
	}
}
/*
# Coloca los precios del inventario de ayer
UPDATE sitems  a 
JOIN test.sinv b ON a.codigoa = b.codigo
SET a.preca=b.base1, a.tota=ROUND(a.cana*b.base1,2), a.pvp = b.base1 , a.precio4=b.precio4
WHERE a.tipoa='F' AND a.numa IN ('00063861','00063860','00063859','00063858','00063857','00063856','00063855','00063854','00063853','00063852','00063851','00063850','00063849','00063848','00063847','00063846','00063845','00063844','00063843','00063842','00063841','00063840','00063839','00063838','00063837','00063836','00063835','00063834','00063833','00063832','00063831','00063830','00063829','00063828','00063827','00063826','00063825','00063824','00063823','00063822','00063821','00063820','00063819','00063818','00063817','00063816')

#Totaliza las factura
UPDATE sfac aa
JOIN
(
SELECT a.tipoa, a.numa, 
sum(a.tota) itotals, 
round(sum(a.tota*(100+a.iva)/100),2) itotalg, 
round(sum(a.tota*(100+a.iva)/100),2)-sum(a.tota) impu,
sum(tota*(a.iva=0)) iexento
FROM sitems a
JOIN sfac   b  ON a.tipoa=b.tipo_doc AND a.numa = b.numero
WHERE a.tipoa='F' AND a.numa IN ('00063861','00063860','00063859','00063858','00063857','00063856','00063855','00063854','00063853','00063852','00063851','00063850','00063849','00063848','00063847','00063846','00063845','00063844','00063843','00063842','00063841','00063840','00063839','00063838','00063837','00063836','00063835','00063834','00063833','00063832','00063831','00063830','00063829','00063828','00063827','00063826','00063825','00063824','00063823','00063822','00063821','00063820','00063819','00063818','00063817','00063816')
GROUP BY a.numa
) bb ON aa.numero = bb.numa AND aa.tipo_doc = bb.tipoa
SET
aa.totals  = bb.itotals,
aa.totalg  = bb.itotalg,
aa.iva     = bb.impu,
aa.exento  = bb.iexento, 
aa.tasa    = bb.impu,
aa.montasa = bb.itotals-bb.iexento
WHERE aa.tipo_doc='F' AND aa.numero IN ('00063861','00063860','00063859','00063858','00063857','00063856','00063855','00063854','00063853','00063852','00063851','00063850','00063849','00063848','00063847','00063846','00063845','00063844','00063843','00063842','00063841','00063840','00063839','00063838','00063837','00063836','00063835','00063834','00063833','00063832','00063831','00063830','00063829','00063828','00063827','00063826','00063825','00063824','00063823','00063822','00063821','00063820','00063819','00063818','00063817','00063816');

# Cambia 
UPDATE sfac a 
JOIN smov b ON a.transac=b.transac
SET
b.monto    = a.totalg, 
b.impuesto = a.iva, 
b.montasa  = a.montasa, 
b.tasa     = a.tasa, 
b.exento   = b.exento
WHERE a.tipo_doc='F' AND a.numero IN ('00063861','00063860','00063859','00063858','00063857','00063856','00063855','00063854','00063853','00063852','00063851','00063850','00063849','00063848','00063847','00063846','00063845','00063844','00063843','00063842','00063841','00063840','00063839','00063838','00063837','00063836','00063835','00063834','00063833','00063832','00063831','00063830','00063829','00063828','00063827','00063826','00063825','00063824','00063823','00063822','00063821','00063820','00063819','00063818','00063817','00063816');

*/
