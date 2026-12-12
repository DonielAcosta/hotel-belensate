<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class extimpor extends Controller {
	var $url ='sincro/extimpor/';

	function __construct(){
		parent::__construct();
		if($this->datasis->puede(328)==false){
			$this->datasis->modulo_id(927,1);
		}
		$this->load->library('rapyd');
		$this->titulo   = 'Tabla importada';
		$this->tabla    = 'impor_data';
		$this->val_error= '';
		$this->afecta = 0;
	}

	function index(){
		$this->instalar();
		redirect($this->url.'load');
	}

	function procesar($id_tabla=null){
		$this->rapyd->load('dataedit','datagrid','fields');
		if(empty($id_tabla)){ show_error('Faltan parametros'); }
		$id_tabla = intval($id_tabla);
		if($id_tabla<=0){ show_error('Error en parametros'); }

		$tabla    = $this->tabla;
		$select   = $titu=array();

		//Se trae la cantidad de columnas
		$dbide_tabla = $this->db->escape($id_tabla);
		$ccolum  = $this->datasis->dameval("SELECT MAX(aa.cana) FROM (SELECT COUNT(*) AS cana FROM ${tabla} WHERE id_tabla=${dbide_tabla} GROUP BY fila) AS aa");
		$destino = $this->datasis->dameval("SELECT destino FROM ${tabla} WHERE id_tabla=${dbide_tabla} LIMIT 1");
		if(empty($destino)) $destino='sinv';


		if($destino=='sinv'){
			$options = array(
				''        => 'Ignorar',
				'codigo'  => 'Código',
				'alterno' => 'Alterno',
				'descrip' => 'Descripción',
				'standard'=> 'Costo Estandar',
				'exmin'   => 'Mínimo',
				'exmax'   => 'Máximo',
				'marca'   => 'Marca',
				'ubica'   => 'Ubicación',
				'base1'   => 'Precio Base 1'
			);

			if($this->secu->essuper()){
				$options['ultimo'] = 'Costo Último';
				$options['pond']   = 'Costo Promedio';
			}
		}elseif($destino=='sinvactu'){
			$options = array(
				''        => 'Ignorar',
				'codigo'  => 'Código',
				'codsprv' => 'Código Prov.',
				'alterno' => 'Alterno',
				'descrip' => 'Descripción',
				//'costo'   => 'Costo',
				'precio1' => 'Precio 1',
				'precio2' => 'Precio 2',
				'precio3' => 'Precio 3',
				'precio4' => 'Precio 4'
			);
		}

		$colunma = new dropdownField('Tabla', 'tabla');
		$colunma->options($options);
		$colunma->status= 'create';
		$colunma->style = 'width:100%;font-size:0.8em;';
		$colunma->rule  = 'required';

		$grid = new DataGrid('Tabla importada #'.$id_tabla);
		$grid->db->from($tabla);
		$grid->db->where('id_tabla',$id_tabla);
		$grid->db->groupby('fila');
		$grid->db->orderby('fila');
		$grid->per_page = 25;

		$select[]='(fila+1) AS fila';
		$grid->column('Fila','<b><#fila#></b>','align="right"');
		for($i=0;$i<$ccolum;$i++){
			$select[]="GROUP_CONCAT(IF(columna=${i},valor,NULL)) AS c${i}";
			//$titulo=(isset($titu[$i]))? $titu[$i]: 'Columna '.($i+1);

			$colunma->name=$colunma->id="c${i}";
			$colunma->build();
			$titulo='<div style="text-align:center">Columna '.($i+1).'</div> '.$colunma->output;
			$grid->column($titulo,"c${i}");
		}
		$grid->db->select($select);

		$action = "javascript:window.location='".site_url($this->url.'load').(($destino=='sinvactu')?'/S':'/N')."'";
		$grid->button('btn_regresa', 'Regresar', $action, 'TR');
		$grid->build();
		//echo $grid->db->last_query();

		$filaini = intval($this->datasis->dameval("SELECT fila, COUNT(*) AS cana FROM impor_data WHERE id_tabla=${dbide_tabla} AND LENGTH(TRIM(COALESCE(valor,'')))>0 GROUP BY fila ORDER BY cana DESC LIMIT 1"));
		$filaini = $filaini+2;

		$form = new DataForm($this->url.'procesar/'.$id_tabla.'/process');

		$form->fila = new inputField('Procesar a partir de la fila', 'fila');
		$form->fila->append(' Incluyente.');
		$form->fila->size = 5;
		$form->fila->insertValue = $filaini;
		$form->fila->rule = 'numeric|positive';

		if($destino=='sinvactu'){
			$modbus=array(
				'tabla'   =>'sprv',
				'columnas'=>array(
					'proveed' =>'Código Proveedor',
					'nombre'=>'Nombre',
					'rif'=>'RIF'),
				'filtro'  =>array('proveed'=>'Código Proveedor','nombre'=>'Nombre'),
				'retornar'=>array('proveed'=>'sprv'),
				'titulo'  =>'Buscar Proveedor');
			$bPrvd = $this->datasis->modbus($modbus);

			$form->sprv = new inputField('Proveedor', 'sprv');
			$form->sprv->append($bPrvd);
			$form->sprv->size=15;
			$form->sprv->rule='existesprv';
		}

		$form->errores = new checkboxField('Ignorar Errores', 'errores', 'S','N');
		$form->errores->insertValue = 'N';
		$form->errores->rule = 'enum[S,N]';

		$form->instruc   = new containerField('instruc','Seleccione el contenido de las columnas que desea importar, debe tener al menos una columna para el C&oacute;digo y al menos una de datos.');
		$form->container = new containerField('tabla',$grid->output);

		$form->submit('btnsubmit','Procesar');
		$form->build_form();

		if($form->on_success()){
			$def = array();
			$val = false;
			for($o=0;$o<$i;$o++){
				$itdef=$this->input->post('c'.$o);
				if(!empty($itdef)){
					if(!in_array($itdef,$def)){
						$def[$o]=$itdef;
					}else{
						$val = true;
						$form->error_string ='Columna '.($o+1).' tiene la defición repetida.';
						$form->build_form();
						break;
					}

					if($itdef=='codsprv'){
						if(!isset($_POST['sprv']) || empty($_POST['sprv'])){
							$val = true;
							$form->error_string .='No indico el c&oacute;digo de proveedor.';
							$form->build_form();
						}
					}
				}
			}

			if(!$val){
				$rt = $this->_validar($destino ,$id_tabla,$def,intval($form->fila->newValue),$form->errores->newValue);
				if(!$rt){
					$form->error_string =$this->val_error;
					$form->build_form();
				}else{
					$rt=$this->_procesar($destino,$id_tabla,$def);
					if($rt){
						if($destino=='sinvactu'){
							redirect('inventario/sinvactu/jqdatag');
						}
						redirect($this->url.'resultado/'.$this->afecta);
					}else{
						$form->error_string = 'Hubo problemas para cagar la data.';
						$form->build_form();
					}
				}
			}
		}

		$data['content'] = $form->output;
		$data['title']   = heading('Tabla Importada');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function _procesar($tabla,$idtabla,$def){
		$ttabla = $this->ttabla;
		$pos    = array_flip($def);

		if($tabla=='sinv'){

			$join = 'a.codigo=b.codigo';
			if(in_array('codigo',$def)) unset($def[$pos['codigo']]);

			//Guarda los valores anteriores
			$sel=array('a.fila');
			foreach($def as $campo){
				$sel[]="a.${campo}";
				$sel[]="b.${campo} AS sinv${campo}";
			}
			$this->db->select($sel);
			$this->db->from($ttabla.' AS a');
			$this->db->join('sinv AS b','a.codigo=b.codigo');
			$query = $this->db->get();
			foreach($query->result() as $row){
				foreach($def as $columna=>$campo){
					$obj   = 'sinv'.$campo;
					$where = "columna = ${columna} AND fila = ".$row->fila." AND id_tabla = ${idtabla}";
					$mSQL  = $this->db->update_string($this->tabla, array('anterior' => $row->$obj), $where);
					$this->db->simple_query($mSQL);
				}
			}
			//Fin del respaldo de los valores anteriores

			//Pasa la data
			$cprecio=false;
			$set=array();
			foreach($def as $campo){
				if('ultimo'==$campo || 'pond'==$campo || 'standard'==$campo){
					//$set[]="a.${campo} =IF(b.${campo}>a.${campo},ROUND(b.${campo},2),a.${campo})";
					$set[]="a.${campo} = ROUND(b.${campo},2)";
					$cprecio=true;
				}elseif('base1'==$campo){
					$set[]="a.${campo} = ROUND(b.${campo},2)";
				}else{
					$set[]="a.${campo} = b.${campo}";
				}
			}

			if($cprecio){
				$cultimo  = 'a.ultimo';
				$cpond    = 'a.pond';
				$cstandard= 'a.standard';
				if(in_array('ultimo',$def)){
					$cultimo= 'b.ultimo';
					$costo  = 'b.ultimo';
					$set[]  = "a.formcal = 'U'";
				}
				if(in_array('pond',$def)){
					$cpond = 'b.pond';
					$costo = 'b.pond';
					$set[] = "a.formcal = 'P'";
				}
				if(in_array('standard',$def)){
					$cstandard= 'b.standard';
					$costo    = 'b.standard';
					$set[]    = "a.formcal = 'S'";
				}

				if(in_array('base1',$def)){
					$margen1 = "100-ROUND(b.standard*100/ROUND(b.base1,2),2)";
					$margen2 = "100-ROUND(b.standard*100/ROUND(b.base1,2),2)";
					$margen3 = "100-ROUND(b.standard*100/ROUND(b.base1,2),2)";
					$margen4 = "100-ROUND(b.standard*100/ROUND(b.base1,2),2)";

					$set[]="a.margen1=${margen1}";
					$set[]="a.margen2=${margen2}";
					$set[]="a.margen3=${margen3}";
					$set[]="a.margen4=${margen4}";

					$set[]="a.base1=ROUND(b.base1,2)";
					$set[]="a.base2=ROUND(b.base1,2)";
					$set[]="a.base3=ROUND(b.base1,2)";
					$set[]="a.base4=ROUND(b.base1,2)";
					$set[]="a.precio1=ROUND(ROUND(b.base1,2)*(1+(a.iva/100)),2)";
					$set[]="a.precio2=ROUND(ROUND(b.base1,2)*(1+(a.iva/100)),2)";
					$set[]="a.precio3=ROUND(ROUND(b.base1,2)*(1+(a.iva/100)),2)";
					$set[]="a.precio4=ROUND(ROUND(b.base1,2)*(1+(a.iva/100)),2)";

				}else{
					$base1 = "ROUND(${costo}*100/(100-a.margen1),2)";
					$base2 = "ROUND(${costo}*100/(100-a.margen2),2)";
					$base3 = "ROUND(${costo}*100/(100-a.margen3),2)";
					$base4 = "ROUND(${costo}*100/(100-a.margen4),2)";

					$set[]="a.base1=${base1}";
					$set[]="a.base2=${base2}";
					$set[]="a.base3=${base3}";
					$set[]="a.base4=${base4}";
					$set[]="a.precio1=ROUND(${base1}*(1+(a.iva/100)),2)";
					$set[]="a.precio2=ROUND(${base2}*(1+(a.iva/100)),2)";
					$set[]="a.precio3=ROUND(${base3}*(1+(a.iva/100)),2)";
					$set[]="a.precio4=ROUND(${base4}*(1+(a.iva/100)),2)";
				}
			}

			$mSQL="UPDATE sinv AS a JOIN ${ttabla} AS b ON ${join} SET ".implode(',',$set);
			$ban=$this->db->simple_query($mSQL);

			$this->afecta = $this->db->affected_rows();

			if(in_array('marca',$def)){
				$mSQL= "INSERT IGNORE INTO marc (marca,margen) SELECT TRIM(marca),0 FROM sinv GROUP BY marca";
				$ban=$this->db->simple_query($mSQL);
			}
			if(in_array('ubica',$def)){
				$mSQL = "INSERT IGNORE INTO sinvubica (ubica,descrip) SELECT TRIM(ubica) AS u, TRIM(ubica) AS d FROM sinv WHERE LENGTH(TRIM(ubica))>0 GROUP BY ubica";
				$ban=$this->db->simple_query($mSQL);
			}
			$this->datasis->sinvredondear();

			return $ban;
		}elseif($tabla=='sinvactu'){
			$mSQL='TRUNCATE sinvactu';
			$ban=$this->db->simple_query($mSQL);

			$sel=array();
			foreach($def as $campo){
				$sel[]="a.${campo}";
			}
			$datanum=array('precio1','precio2','precio3','precio4','base1','base2','base3','base4','margen1','margen2','margen3','margen4','costo','ultimo','standard');
			$intecep=array_intersect($def,$datanum);

			$this->db->select($sel);
			$this->db->from($ttabla.' AS a');
			$query = $this->db->get();
			foreach($query->result() as $row){
				if(isset($_POST['sprv'])){
					$row->sprv = $_POST['sprv'];
				}
				$row->status = 'P';

				$binsert=true;
				foreach($intecep as $mval){
					if(empty($row->$mval) || !is_numeric($row->$mval)){
						$binsert=false;
						continue;
					}
				}

				if($binsert){
					$mSQL  = $this->db->insert_string($tabla, $row);
					$ban=$this->db->simple_query($mSQL);
				}
			}

			if(isset($_POST['sprv']) && !empty($_POST['sprv'])){
				$dbsprv = $this->db->escape($_POST['sprv']);
				$mSQL   = "UPDATE sinvactu AS a JOIN sinvprov AS b ON b.codigop=a.codsprv SET a.codigo=b.codigo WHERE b.proveed=${dbsprv}";
				$ban=$this->db->simple_query($mSQL);
			}

			if(in_array('alterno',$def)){
				$mSQL   = "UPDATE sinvactu AS a JOIN sinv AS b ON a.alterno=b.alterno SET a.codigo=b.codigo WHERE LENGTH(TRIM(a.alterno))>0";
				$ban=$this->db->simple_query($mSQL);
			}
			return true;

		}else{
			$this->pros_error='Tabla no valida.';
			return false;
		}
	}

	function _validar($tabla,$idtabla,$def,$apartir,$ignorar){
		if($tabla=='sinv' || $tabla=='sinvactu'){
			if(!in_array('codigo',$def) && !in_array('alterno',$def) && !in_array('codsprv',$def)){
				$this->val_error='Debe tener al menos una columna de codigo o alterno.';
				return false;
			}
			if(count($def)<2){
				$this->val_error='Debe tener al menos una columna de data.';
				return false;
			}

			$campos=$this->db->list_fields($tabla);

			$select=array();
			foreach($def as $i=>$nombre){
				if(!in_array($nombre,$campos)){
					continue;
				}
				$select[]="GROUP_CONCAT(IF(columna=${i},TRIM(valor),NULL)) AS ${nombre}";
			}

			if($apartir>0) $ww='AND fila > '.($apartir-1); else $ww='';
			$content_id = md5(uniqid(time()));
			$ttabla = $tabla.'_'.$content_id;
			$this->ttabla = $ttabla;
			$mSQL  = "CREATE TEMPORARY TABLE ${ttabla} (codigo VARCHAR(15) NULL) ";
			$mSQL .= 'SELECT '.implode(',',$select).',fila FROM '.$this->tabla." WHERE id_tabla=${idtabla} ${ww} GROUP BY fila ORDER BY fila";
			$this->db->simple_query($mSQL);
		}


		if($tabla=='sinv'){
			// Para resolver lo del codigo si usa alterno
			if(!in_array('codigo',$def)){
				$mSQL  = "UPDATE ${ttabla} a JOIN sinv b ON a.alterno=b.alterno SET a.codigo = b.codigo";
				$this->db->simple_query($mSQL);
			}

			$mSQL = "DELETE FROM ${ttabla} WHERE codigo IS NULL OR LENGTH(codigo)=0";
			$query = $this->db->query($mSQL);

			$error=false;
			$mSQL="SELECT codigo, COUNT(*) AS cana FROM ${ttabla} GROUP BY codigo HAVING cana>1";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				if($ignorar=='S'){
					$dbcodigo=$this->db->escape($row->codigo);
					$mSQL="DELETE FROM ${ttabla} WHERE codigo=${dbcodigo}";
					$ban=$this->db->simple_query($mSQL);
				}else{
					$this->val_error .= 'El código '.$row->codigo.' esta repetido '.$row->cana.".<br>";
					$error=true;
				}
			}

			$cnumero = array('ultimo','pond','standard');
			foreach($cnumero as $colum){
				if(in_array($colum,$def)){
					$mSQL="SELECT codigo  FROM ${ttabla} WHERE ${colum} NOT REGEXP '^[0-9\.]+$'";
					$query = $this->db->query($mSQL);
					foreach($query->result() as $row){
						if($ignorar=='S'){
							$dbcodigo=$this->db->escape($row->codigo);
							$mSQL="DELETE FROM ${ttabla} WHERE codigo=${dbcodigo}";
							$ban=$this->db->simple_query($mSQL);
						}else{
							$this->val_error .= 'El código "'.$row->codigo.'" tiene un valor no apto para el costo.<br>';
							$error=true;
						}
					}
				}
			}

			$ww = array();
			if(!$error){
				$mSQL="ALTER TABLE `${ttabla}` ADD PRIMARY KEY (`codigo`)";
				$this->db->simple_query($mSQL);

				foreach($cnumero as $colum){
					if(in_array($colum,$def)){
						$mSQL="ALTER TABLE `${ttabla}` CHANGE COLUMN `ultimo` `${colum}` FLOAT NULL";
						$this->db->simple_query($mSQL);
						$mSQL="UPDATE `${ttabla}` SET `${colum}` = ROUND(`${colum}`,2)";
						$this->db->simple_query($mSQL);
						$ww[] = "a.${colum} <= 0";
					}
				}

				if($ignorar=='S'){
					$mSQL="DELETE FROM ${ttabla} AS a WHERE ".implode(' AND ',$ww);
					$ban=$this->db->simple_query($mSQL);
				}else{
					if(count($ww)>0){
						$mSQL="SELECT a.codigo FROM ${ttabla} AS a JOIN sinv AS b ON a.codigo=b.codigo WHERE ".implode(' AND ',$ww);
						$query = $this->db->query($mSQL);
						foreach($query->result() as $row){
							$this->val_error .= 'El producto código "'.$row->codigo.'" tiene costo menor o igual a cero.<br>';
							$error=true;
						}
					}
					if($error){
						return false;
					}
				}
			}else{
				return false;
			}

			if($ignorar=='S'){
				return true;
			}else{
				$mSQL="SELECT GROUP_CONCAT(a.codigo SEPARATOR ', ') AS codigo FROM ${ttabla} AS a LEFT JOIN sinv AS b ON a.codigo=b.codigo WHERE b.codigo IS NULL";
				$query = $this->db->query($mSQL);
				foreach($query->result() as $row){
					$this->val_error .= 'Código(s) no registrado(s) en el inventario: '.$row->codigo."<br>";
					$error=false;
				}
			}
		}elseif($tabla=='sinvactu'){
			return true;
		}else{
			$this->val_error='Tabla no valida.';
			return false;
		}
	}

	function load($origen='N'){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'load/'.$origen.'/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx|xls';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->tabla = new dropdownField('Tabla', 'tabla');
		$form->tabla->option(''        ,'Seleccionar');
		if($origen=='S'){
			$form->tabla->option('sinvactu','Pre-proceso Inventario');
			$form->tabla->insertValue='sinvactu';
		}else{
			$form->tabla->option('sinv'    ,'Inventario' );
		}
		$form->tabla->rule = 'required|enum[sinv,sinvactu]';

		if($origen=='S'){
			$accion="javascript:window.location='".site_url('inventario/sinvactu/jqdatag')."'";
			$form->button('btn_regre','Regresar',$accion);
		}

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti='';
		if($form->on_success()){
			$idtabla = intval($this->datasis->dameval('SELECT MAX(id_tabla) AS maxid FROM '.$this->tabla));
			$idtabla++;

			$arch= '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt=$this->_xlsread($arch,$idtabla,$form->tabla->newValue);
			$rti="<p>${rt}</p>";
		}

		//Limpia la data vieja
		$this->db->simple_query("DELETE FROM `".$this->tabla."` WHERE estampa <= DATE_ADD(NOW(), INTERVAL -1 DAY)");


		$lista=array();
		$mSQL='SELECT id_tabla,COUNT(*) AS cana  FROM '.$this->tabla .' GROUP BY id_tabla ORDER BY id_tabla DESC LIMIT 10';
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$lista[]=anchor($this->url.'procesar/'.$row->id_tabla,'Tabla: '.$row->id_tabla.' ('.$row->cana.' elementos).');
			}
			$listaul= '<h2>Tablas ya importadas</h2>'.ul($lista);
		}else{
			$listaul='';
		}

		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function _xlsread($arch='',$tablaid=1,$destino=''){
		$pinfo = pathinfo($arch);

		$tabla = $this->tabla;
		$mSQL  = "DELETE FROM ${tabla} WHERE id_tabla=".$tablaid;
		$this->db->simple_query($mSQL);

		$estampa = date('Y-m-d H:i:s');
		$cana=$error=$c=$f=0;
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					foreach($row as $idr=>$val){
						$c=$idr;
						if(!empty($val)){
							$data = array('id_tabla'=>$tablaid,'fila'=> $f,'columna'=>$c,'valor'=>$val,'destino'=>$destino,'estampa'=>$estampa);
							$mSQL = $this->db->insert_string($tabla, $data);

							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'extimpor'); $error++; }
						}
					}
					$cana++;
					$f++;
				}
			}
		}else{
			$this->load->library('Spreadsheet_Excel_Reader');
			$this->spreadsheet_excel_reader->setOutputEncoding('CP1251');
			$this->spreadsheet_excel_reader->read($arch);
			//$hojas=count($this->spreadsheet_excel_reader->sheets);
			foreach($this->spreadsheet_excel_reader->sheets[0]['cells'] as $row){
				foreach($row as $idr=>$val){
					$c=$idr-1;
					if(!empty($val)){
						$data = array('id_tabla'=>$tablaid,'fila'=> $f,'columna'=>$c,'valor'=>$val, 'estampa'=>$estampa);
						$mSQL = $this->db->insert_string($tabla, $data);

						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'extimpor'); $error++; }
					}
				}
				$cana++;
				$f++;
			}
		}

		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';
		}else{
			return "<p style='font-size:1.3em'>Fueron cargadas ${cana} registro, Tabla: <b>${tablaid}</b>.</p>";
		}
	}

	function resultado($afecta=null){
		$msj = (empty($afecta))? '' : ", Registros cargados: <b>${afecta}</b>";
		$data['content'] = "<p style='text-align:center'><span style='font-size:2em;'>Data cargada con &eacute;xito${msj} </span><br>".anchor($this->url.'load','Regresar').'</p>';
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function eliminar($id_table=null){
		$id_table=intval($id_table);
		if($id_table>0){
			$mSQL = 'DELETE FROM '.$this->tabla.' WHERE id_tabla='.$id_table;
			$this->db->simple_query($mSQL);
		}
		redirect($this->url.'load');
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'927','titulo'=>'Importar archivo','mensaje'=>'Importar archivo xls, csv...','panel'=>'EXPORT/IMPORT','ejecutar'=>'sincro/extimpor','target'=>'popu','visible'=>'S','pertenece'=>'9','ancho'=>960,'alto'=>600));
		if(!$this->db->table_exists($this->tabla)){
			$mSQL="CREATE TABLE IF NOT EXISTS  `".$this->tabla."` (
				`id` INT(10) NOT NULL AUTO_INCREMENT,
				`id_tabla` INT(10) NULL DEFAULT '0',
				`fila` INT(10) NULL DEFAULT NULL,
				`columna` INT(10) NULL DEFAULT NULL,
				`valor` VARCHAR(200) NULL DEFAULT NULL,
				`tipo` VARCHAR(20) NULL DEFAULT NULL,
				`destino` VARCHAR(100) NULL DEFAULT NULL,
				`anterior` VARCHAR(200) NULL DEFAULT NULL,
				`valida` CHAR(1) NULL DEFAULT NULL,
				`msj` VARCHAR(100) NULL DEFAULT NULL,
				`estampa` DATETIME NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `id_tabla` (`id_tabla`, `fila`, `columna`)
			)
			COMMENT='Contenido de las tablas importadas'
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields($this->tabla);
		if(!in_array('estampa',$campos)){
			$mSQL = "ALTER TABLE `".$this->tabla."` ADD COLUMN `estampa` DATETIME NULL DEFAULT NULL AFTER `msj`";
			$this->db->simple_query($mSQL);
			$this->db->simple_query("UPDATE `".$this->tabla."` SET estampa=NOW()");
		}
	}
}
