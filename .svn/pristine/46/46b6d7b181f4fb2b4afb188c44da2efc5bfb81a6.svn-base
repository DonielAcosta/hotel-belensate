<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
include('metodos.php');

class Generar extends Metodos {

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->modulo=602;
		set_time_limit(3600);
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'602','titulo'=>'Generar Contabilidad','mensaje'=>'Generar Contabilidad','panel'=>'GENERADOR','ejecutar'=>'/contabilidad/generar','target'=>'popu','visible'=>'S','pertenece'=>'6','ancho'=>900,'alto'=>600));
	}

	function index() {
		$this->datasis->modulo_id($this->modulo,1);
		$this->rapyd->load('datagrid','dataform','fields');

		$control=$this->uri->segment(4);
		$checkbox =  '<input type="checkbox" name="genera[]" value="<#modulo#>" CHECKED>';

		$grid = new DataGrid('Seleccione los m&oacute;dulos que desea generar ');
		$grid->table_id = 'reglastabla';
		$grid->db->select('modulo, descripcion');
		$grid->db->from('`reglascont`');
		$grid->db->groupby('modulo');
		$grid->db->orderby('modulo,regla');

		$grid->column('M&oacute;dulo'     , 'modulo'     );
		$grid->column('Descripci&oacute;n', 'descripcion');
		$grid->column('<a href="javascript:nada();" style="text-decoration:none;color;#FFF" onclick="chksel(1)">Todos</a>/<a style="text-decoration:none;color;#FFF" href="javascript:nada();" onclick="chksel(0)">Ninguno</a>'    , $checkbox,'align="center"');
		$grid->build();

		$form = new DataForm('contabilidad/generar/procesar');
		$form->title('Rango de fecha para la Generaci&oacute;n');

		$form->fechai = new dateonlyField('Fecha Desde', 'fechai','d/m/Y');
		$form->fechaf = new dateonlyField('Fecha Hasta', 'fechaf','d/m/Y');

		$form->fechaf->size = $form->fechai->size=10;

		$form->fechai->insertValue =($this->input->post('fechai') ? $this->input->post('fechai') : date('Ym01'));
		$form->fechaf->insertValue =($this->input->post('fechaf') ? $this->input->post('fechaf') : date('Ymd'));

		$form->tabla= new containerField('tabla',$grid->output);
		if ($control) $form->control= new containerField('control','Contabilidad Generada');
		//$form->submit("btn_submit","Generar Depurado");
		$form->build_form();

		$data['script']="<script type='text/javascript'>
		function nada(){}

		function chksel(valor){
			var form = $('df1');
			var checkboxes = form.getInputs('checkbox');
			checkboxes.each(function(e){ e.checked = valor });
			return false;
		}

		var handlerFunc = function(t) {
			document.getElementById('preloader').style.display='none';
			new Effect.Opacity('contenido', {duration:0.5, from:0.3, to:1.0});
			alert(t.responseText);
		}

		var errFunc = function(t) {
			document.getElementById('preloader').style.display='none';
			new Effect.Opacity('contenido', {duration:0.5, from:0.3, to:1.0});
			alert('Error ' + t.status + ' -- ' + t.statusText);
		}

		function generar() {
			new Effect.toggle('preloader', 'appear');
			new Effect.Opacity('contenido', {duration:0.5, from:1.0, to:0.3});
			new Ajax.Request('".site_url('contabilidad/generar/procesar')."',{
			method: 'post',
			parameters : Form.serialize('df1'),
			onSuccess:handlerFunc,
			onFailure:errFunc});
		}
		</script>";

		$data['extras']="<div id='preloader' style='display: none;	position:absolute; left:40%; top:40%; font-family:Verdana, Arial, Helvetica, sans-serif;'>
			<center>".image('loading4.gif')."<br>".image('loadingBarra.gif')."<br>
			<b>Generando . . . </b>
			</center>
		</div>";
		$data['content'] = $form->output."<input type=button value='Generar' onclick='generar()'>";
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#reglastabla tr:hover { background-color: #ffff99; }</style>';
		$data['head']   .= script('prototype.js');
		$data['head']   .= script('scriptaculous.js');
		$data['head']   .= script('effects.js');
		$data['title']   = heading('Generar Contabilidad');
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//Contabilidad en dolares
	function procesard($qfechai,$qfechaf){
		$fechai	  = substr(human_to_dbdate($qfechai),0,10);
		$fechaf	  = substr(human_to_dbdate($qfechaf),0,10);
		$dbfechai = $this->db->escape($fechai);
		$dbfechaf = $this->db->escape($fechaf);

		// Cambia itcasi
		$mSQL = '
			UPDATE itcasi
			SET tasad = 
			COALESCE(
			(
				SELECT oficial 
				FROM monecam 
				WHERE DATE(monecam.fecha)<=itcasi.fecha AND monecam.moneda="USD" 
				ORDER BY monecam.fecha DESC LIMIT 1
			),10)
			WHERE itcasi.fecha >= '.$dbfechai.' AND itcasi.fecha <= '.$dbfechaf;
		$this->db->query($mSQL);

		// Coloca los montos
		$mSQL = '
			UPDATE itcasi
			SET debed  = round(debe/tasad,2),
				haberd = round(haber/tasad,2)
			WHERE fecha BETWEEN '.$dbfechai.' AND '.$dbfechaf;
		$this->db->query($mSQL);

		// Cambia casi
		$mSQL = '
			UPDATE casi
			SET tasad = 
			COALESCE(
			(
				SELECT oficial 
				FROM monecam 
				WHERE DATE(monecam.fecha)<=casi.fecha AND monecam.moneda="USD" 
				ORDER BY monecam.fecha DESC LIMIT 1
			),10)
			WHERE casi.fecha BETWEEN '.$dbfechai.' AND '.$dbfechaf;
		$this->db->query($mSQL);

		// Coloca los montos
		$mSQL = '
			UPDATE casi
			SET debed  = round(debe/tasad,2),
				haberd = round(haber/tasad,2),
				totald = round(total/tasad,2)
			WHERE fecha BETWEEN '.$dbfechai.' AND '.$dbfechaf;
		$this->db->query($mSQL);

	}

	//******************************************************************
	// Procesa la contabilidad
	function procesar(){
		$this->datasis->modulo_id($this->modulo,1);
		$this->load->library('validation');
		$fechai = $this->input->post('fechai');
		$fechaf = $this->input->post('fechaf');

		$fechamin = $this->datasis->dameval('SELECT inicio FROM cemp LIMIT 1');

		if ( $fechamin > substr(human_to_dbdate($fechai),0,10) ){
			echo 'Error: Fecha inicial menor a la permitida '.substr(human_to_dbdate($fechai),0,10);
			return false;
		}

		$ban  = 0;
		$ban += $this->validation->chfecha($fechai);
		$ban += $this->validation->chfecha($fechaf);

		if($ban!=2) {echo 'Error: Fechas erroneas'; return false;}
		session_write_close();

		$qfechai = date('Ymd',timestampFromInputDate($fechai, 'd/m/Y'));
		$qfechaf = date('Ymd',timestampFromInputDate($fechaf, 'd/m/Y'));
		$generar = $this->input->post('genera');

		$salida  = $this->_procesar($qfechai,$qfechaf,$generar);
		$this->procesard($fechai,$fechaf);
		echo $salida;
		return true;
		//redirect('contabilidad/generar/index/completo');
	}

	//******************************************************************
	// Procesar mes desde CLI
	function procesarshellmes($anio=null,$mes=null,$modulos='APAN,BCAJ,CRUC,GSER,NOMI,OTIN,PRMO,RCAJ,SCST,SFAC,SMOV,SPRM'){
		session_write_close();
		if(empty($anio) || empty($mes) || strlen($anio)!=4 || strlen($mes)!=2){
			echo "USO: php index.php contabilidad generar procesarshellmems anio mes [modulos]\n";
			echo "  anio YYYY\n";
			echo "  mes   MM\n";
			echo "  modulos APAN,BCAJ,CRUC,GSER,NOMI,OTIN,PRMO,RCAJ,SCST,SFAC,SMOV,SPRM \n";
			return TRUE;
		}
		$this->load->helper('date');
		$udate   = days_in_month($mes, $anio);
		$qfechai = $anio.$mes.'01';
		$qfechaf = $anio.$mes.str_pad($udate, 2, '0', STR_PAD_LEFT);
		$this->procesarshell($qfechai,$qfechaf,$modulos);
		return false;
	}

	//******************************************************************
	// Procesar desde CLI
	function procesarshell($qfechai=null,$qfechaf=null,$modulos='APAN,BCAJ,CRUC,GSER,NOMI,OTIN,PRMO,RCAJ,SCST,SFAC,SMOV,SPRM'){
		session_write_close();
		if(isset($_SERVER['argv']) && !isset($_SERVER['SERVER_NAME'])){ //asegura que se ejecute desde shell
			if(empty($qfechai) || empty($qfechai) || strlen($qfechai)+strlen($qfechaf)<16){
				echo "USO: php index.php contabilidad generar procesarshell fecha_inicial fecha_final [modulos]\n";
				echo "  fecha_inicial YYYYMMDD\n";
				echo "  fecha_final   YYYYMMDD\n";
				echo "  modulos APAN,BCAJ,CRUC,GSER,NOMI,OTIN,PRMO,RCAJ,SCST,SFAC,SMOV,SPRM \n";
				return TRUE;
			}

			preg_match('/(?P<anio>\d{4})(?P<mes>\d{2})(?P<dia>\d{2})/', $qfechai, $matches);
			if(!checkdate($matches['mes'],$matches['dia'],$matches['anio'])) { echo 'Error: fecha inicial invalida'."\n"; return TRUE; }
			preg_match('/(?P<anio>\d{4})(?P<mes>\d{2})(?P<dia>\d{2})/', $qfechaf, $matches);
			if(!checkdate($matches['mes'],$matches['dia'],$matches['anio'])) { echo 'Error: fecha final invalida'."\n"; return TRUE; }

			$generar=explode(',',$modulos);
			$salida=$this->_procesar($qfechai,$qfechaf,$generar);
			echo $salida."\n";
			return FALSE;
		}else{
			show_404();
		}
		return TRUE;
	}

	//******************************************************************
	// Procesar las reglas
	function _procesar($qfechai, $qfechaf, $generar=false){
		$error=false;
		$empieza = microtime(true);
		// Limpia el log
		$this->db->query('TRUNCATE logcasi');
		// Por si no tiene origen el detalle
		$mSQL = 'UPDATE itcasi a JOIN casi b ON a.comprob = b.comprob SET a.origen = b.origen WHERE a.origen=""';
		$this->db->simple_query($mSQL);
		if($generar){
			foreach ($generar as $modulo){
				$modulo   = trim($modulo);
				$dbmodulo = $this->db->escape($modulo);
				$ldbmodulo= $this->db->escape($modulo.'%');

				$mod_query  = $this->db->query("SELECT origen, control, fecha FROM reglascont WHERE modulo=${dbmodulo} AND regla=1");
				if ($mod_query->num_rows() > 0){
					$mod_row = $mod_query->row_array();

					$mTABLA   = $mod_row['origen'];
					$mCONTROL = $mod_row['control'];
					$mFECHA   = $mod_row['fecha'];
					if (empty($mFECHA)) $mFECHA = 'a.fecha';

					$query=$this->db->query("DELETE FROM casi   WHERE fecha BETWEEN ${qfechai} AND ${qfechaf} AND origen=${dbmodulo}");
					$query=$this->db->query("DELETE FROM itcasi WHERE fecha BETWEEN ${qfechai} AND ${qfechaf} AND origen LIKE ${ldbmodulo}");
				}else{
					continue;
				}

				$pos = strpos($mCONTROL,'.');
				if($pos===false){
					$mCONTROL = 'a.'.$mCONTROL;
				}

				if($modulo == 'SCST'){
					$mSQL="UPDATE scst SET reten=0 WHERE reten IS NULL AND recep >= ${qfechai}";
					$query = $this->db->query($mSQL);

					$mSQL="UPDATE scst SET reteiva=0 WHERE reteiva IS NULL AND  recep >= ${qfechai}";
					$query = $this->db->query($mSQL);
				}
				
				$cual = strpos($mCONTROL,'.');
				if ( $cual===false) 
					$cualc = $mCONTROL;
				else
					$cualc = substr($mCONTROL,$cual+1,30);

				if($cualc=='transac'){
					$mSQL='
					CREATE OR REPLACE TEMPORARY TABLE genecontab (
						transac VARCHAR(8) NOT NULL,
					PRIMARY KEY (transac))';
					$query = $this->db->query($mSQL);
					
					$mSQL='
					INSERT INTO genecontab (transac)
					SELECT DISTINCT a.transac  
					FROM '.$mTABLA.'
					WHERE '.$mFECHA.' BETWEEN '.$qfechai.' AND '.$qfechaf;
					$query = $this->db->query($mSQL);

					$mgrupo = '(SELECT transac FROM genecontab)'; //"('".$this->datasis->dameval($mSQL)."')";
					$aregla = $this->_hace_regla($modulo, $mCONTROL, $mgrupo, $qfechai, 'IN');

					foreach ($aregla['casi'] as $casi){
						$ejecasi='INSERT IGNORE INTO casi ( comprob, fecha, descrip, origen ) '.$casi;
						//$ejec=$this->db->simple_query($ejecasi);
						$ejec=$this->db->query($ejecasi);

						if(!$ejec){
							memowrite($casi,'generarca');
							$error=true;
						}
						$this->logcasi($casi);
					}
					// Detalles
					$mm = 1;
					foreach ($aregla['itcasi'] as $itcasi){
						$ejeitcasi ='INSERT INTO itcasi (fecha, comprob, origen,  cuenta, referen, concepto, debe,  haber, sucursal, ccosto, auxiliar) '.$itcasi;
						//$ejec=$this->db->simple_query($ejeitcasi);

						$ejec = $this->db->query($ejeitcasi);
						if(!$ejec){
							memowrite($itcasi,'generarit'.$mm);
							$error=true;
						}
						$mm++;
						$this->logcasi($itcasi);
					}

				} else {
					$mSQL= "SELECT ${mCONTROL} mgrupo 
							FROM ${mTABLA} 
							WHERE a.fecha BETWEEN ${qfechai} AND ${qfechaf} 
							GROUP BY ${mCONTROL}";
					$query = $this->db->query($mSQL);
					foreach ($query->result_array() as $fila){
						$aregla = $this->_hace_regla($modulo, $mCONTROL, $fila['mgrupo'],$qfechai);
						// Encabezados
						foreach ($aregla['casi'] as $casi){
							$ejecasi='INSERT IGNORE INTO casi ( comprob, fecha, descrip, origen ) '.$casi;
							$ejec=$this->db->simple_query($ejecasi);
							if(!$ejec){
								memowrite($casi,'generarca');
								$error=true;
							}
							$this->logcasi($ejecasi);
						}
						// Detalles
						$mm = 1;
						foreach ($aregla['itcasi'] as $itcasi){
							$ejeitcasi ='INSERT INTO itcasi (fecha, comprob, origen,  cuenta, referen, concepto, debe,  haber, sucursal, ccosto, auxiliar) '.$itcasi;
							$ejec=$this->db->simple_query($ejeitcasi);
							if(!$ejec){
								memowrite($ejeitcasi,'generarit'.$mm);
								$error=true;
							}
							$mm++;
							$this->logcasi($itcasi);
						}
					}
				}
				$this->_borra_huerfano();
				//Redondeo
				$mSQL  ="
					SELECT comprob,SUM(debe)-SUM(haber) total, origen 
					FROM itcasi 
					WHERE (MID(comprob,1,2) IN ('VD','DV') OR MID(origen,1,4) IN ('SCOP','SCST')) AND fecha BETWEEN ${qfechai} AND ${qfechaf} 
					GROUP BY comprob 
					HAVING ABS(total)>0 AND ABS(total)<0.5";
				$query = $this->db->query($mSQL);
				foreach ($query->result_array() as $row){
					$mCOMPROB  = $row['comprob'];
					$mORIGEN   = $row['origen'] ;
					$mTOTAL    = floatval($row['total']);
					$dbmCOMPROB= $this->db->escape($mCOMPROB);
					$dbmORIGEN = $this->db->escape($mORIGEN);
					$this->db->simple_query("UPDATE itcasi SET haber=haber+${mTOTAL} WHERE comprob=${dbmCOMPROB} AND origen=${dbmORIGEN} ORDER BY haber DESC LIMIT 1");
					$this->db->simple_query("UPDATE casi SET debe =(SELECT SUM(itcasi.debe)  FROM itcasi WHERE casi.comprob=itcasi.comprob AND casi.comprob=${dbmCOMPROB} AND origen=${dbmORIGEN} GROUP BY itcasi.comprob) WHERE comprob=${dbmCOMPROB}");
					$this->db->simple_query("UPDATE casi SET haber=(SELECT SUM(itcasi.haber) FROM itcasi WHERE casi.comprob=itcasi.comprob AND casi.comprob=${dbmCOMPROB} AND origen=${dbmORIGEN} GROUP BY itcasi.comprob) WHERE comprob=${dbmCOMPROB}");
					$this->db->simple_query("UPDATE casi SET total=debe-haber WHERE comprob=${dbmCOMPROB} AND origen=${dbmORIGEN}");
				}
				
				$mSQL="SELECT comprob,SUM(debe)-SUM(haber) total, origen FROM itcasi WHERE fecha BETWEEN ${qfechai} AND ${qfechaf} GROUP BY comprob HAVING ABS(total)>0 AND ABS(total)<0.05";
				$query = $this->db->query($mSQL);
				foreach ($query->result_array() as $row){
					$mCOMPROB  = $row['comprob'];
					$mORIGEN   = $row['origen'] ;
					$mTOTAL    = floatval($row['total']);
					$dbmCOMPROB= $this->db->escape($mCOMPROB);
					$dbmORIGEN = $this->db->escape($mORIGEN);
					$this->db->simple_query("UPDATE itcasi SET haber=haber+${mTOTAL} WHERE comprob=${dbmCOMPROB} AND origen=${dbmORIGEN} ORDER BY haber DESC LIMIT 1");
					$this->db->simple_query("UPDATE casi SET debe =(SELECT SUM(itcasi.debe)  FROM itcasi WHERE casi.comprob=itcasi.comprob AND casi.comprob=${dbmCOMPROB} AND origen=${dbmORIGEN} GROUP BY itcasi.comprob) WHERE comprob=${dbmCOMPROB}");
					$this->db->simple_query("UPDATE casi SET haber=(SELECT SUM(itcasi.haber) FROM itcasi WHERE casi.comprob=itcasi.comprob AND casi.comprob=${dbmCOMPROB} AND origen=${dbmORIGEN} GROUP BY itcasi.comprob) WHERE comprob=${dbmCOMPROB}");
					$this->db->simple_query("UPDATE casi SET total=debe-haber WHERE comprob=${dbmCOMPROB} AND origen=${dbmORIGEN}");
				}
			}

			$lgenerar="'".implode("','",$generar)."'";
			$mSQL="SELECT comprob FROM itcasi WHERE fecha BETWEEN ${qfechai} AND ${qfechaf} GROUP BY comprob";

			//TOTALIZA EN ITCASI
			$query = $this->db->query($mSQL);
			foreach ($query->result_array() as $row){
				$usr    = $this->session->userdata('usuario');
				$comprob= $this->db->escape($row['comprob']);
				$dbusr  = $this->db->escape($usr);
				$sql="UPDATE casi
					SET debe=(SELECT SUM(debe) FROM itcasi WHERE itcasi.comprob=casi.comprob),
					haber=(SELECT SUM(haber) FROM itcasi WHERE itcasi.comprob=casi.comprob),
					total=(SELECT SUM(debe)-SUM(haber) FROM itcasi WHERE itcasi.comprob=casi.comprob),
					estampa=NOW(),
					usuario=${dbusr},
					hora=DATE_FORMAT(NOW(),'%H:%i:%s')
					WHERE comprob=${comprob} ";
				//$ejec=$this->db->simple_query($sql,array($row['comprob']));
				$ejec=$this->db->simple_query($sql);
				if($ejec==false){ memowrite($sql,'generar'); $error=true; }
			}

			$tiempo = round((microtime(true)-$empieza)/60,0);

			if($error){
				$salida=utf8_encode('Hubo algunos errores en el proceso, se genero un centinela');
			}else{
				$descuadre=$this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE fecha BETWEEN ${qfechai} AND ${qfechaf} AND total<>0");
				$salida=utf8_encode('Listo! Asientos descuadrados: '.$descuadre.' Tiempo: '.$tiempo.'min');
			}
			$this->db->simple_query("DELETE FROM itcasi WHERE debe=0 AND haber=0");
			$this->db->simple_query("DELETE FROM casi   WHERE debe=0 AND haber=0 AND total=0");

			$bd   = $this->db->database;
			$sql  = "SELECT COUNT(*) AS cana FROM INFORMATION_SCHEMA.ROUTINES WHERE ROUTINE_SCHEMA = '${bd}' AND ROUTINE_NAME   = 'sp_postgeneracasi' AND ROUTINE_TYPE   = 'PROCEDURE'";
			$cana = $this->datasis->dameval($sql);

			if($cana>0){
				$this->db->simple_query("CALL sp_postgeneracasi()");
			}

			logusu('generar',"Genero contabilidad ${qfechai}-${qfechaf} ".implode(',',$generar).'   Tiempo:'.$tiempo.'min');
		}else{
			$salida=utf8_encode('Seleccione al menos un Modulo');
		}
		$mSQL='UPDATE itcasi JOIN casi ON itcasi.comprob=casi.comprob SET itcasi.idcasi=casi.id WHERE itcasi.idcasi IS NULL';
		$rt=$this->db->simple_query($mSQL);
		$mSQL='UPDATE itcasi JOIN casi ON itcasi.comprob=casi.comprob SET itcasi.fecha=casi.fecha WHERE itcasi.fecha<>casi.fecha';
		$rt=$this->db->simple_query($mSQL);

		return $salida;
	}

	function _borra_huerfano(){
		$guery=$this->db->simple_query("DELETE FROM casi   WHERE comprob='' OR comprob IS NULL");
		$guery=$this->db->simple_query("DELETE FROM itcasi WHERE comprob='' OR comprob IS NULL");
		$guery=$this->db->simple_query("DELETE FROM itcasi USING itcasi LEFT JOIN casi ON itcasi.comprob=casi.comprob AND itcasi.origen LIKE CONCAT(casi.origen,'%') WHERE casi.comprob IS NULL");
		$guery=$this->db->simple_query("DELETE FROM casi   USING casi LEFT JOIN itcasi ON itcasi.comprob=casi.comprob AND itcasi.origen LIKE CONCAT(casi.origen,'%') WHERE itcasi.comprob IS NULL");
	}

	//******************************************************************
	// Guarda en el log
	function logcasi($mSQL){
		$usuario = $this->session->userdata('usuario');
		$this->db->insert('logcasi',['usuario'=>$usuario,'peticion'=>$mSQL]);
		return true;
	}

	function instalar(){
		if(!$this->db->table_exists('cplacierre')){
			$mSQL="
			CREATE TABLE IF NOT EXISTS cplacierre (
				id       INT(20)      unsigned NOT NULL AUTO_INCREMENT,
				anno     INT(10)      DEFAULT NULL,
				cuenta   VARCHAR(250) DEFAULT NULL,
				descrip  VARCHAR(250) DEFAULT NULL,
				monto    DECIMAL(15,2) DEFAULT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY ac (anno,cuenta)
			) 
			ENGINE=MyISAM 
			COMMENT='Cierres contables'";
			$this->db->simple_query($mSQL);
		}
		
		$campos=$this->db->list_fields('casi');
		if(!in_array('totald', $campos)) $this->db->query("ALTER TABLE casi ADD COLUMN  totald DECIMAL(19,6) NOT NULL DEFAULT '0'");
		if(!in_array('debed',  $campos)) $this->db->query("ALTER TABLE casi ADD COLUMN debed  DECIMAL(19,6) NOT NULL DEFAULT '0'");
		if(!in_array('haberd', $campos)) $this->db->query("ALTER TABLE casi ADD COLUMN haberd DECIMAL(19,6) NOT NULL DEFAULT '0'");
		if(!in_array('tasad',  $campos)) $this->db->query("ALTER TABLE casi ADD COLUMN tasad  DECIMAL(19,6) NOT NULL DEFAULT '0'");
		
		$campos=$this->db->list_fields('itcasi');
		if(!in_array('debed',  $campos)) $this->db->query("ALTER TABLE itcasi ADD COLUMN debed  DECIMAL(19,6) NOT NULL DEFAULT '0'");
		if(!in_array('haberd', $campos)) $this->db->query("ALTER TABLE itcasi ADD COLUMN haberd DECIMAL(19,6) NOT NULL DEFAULT '0'");
		if(!in_array('tasad',  $campos)) $this->db->query("ALTER TABLE itcasi ADD COLUMN tasad  DECIMAL(19,6) NOT NULL DEFAULT '0'");

		if(!$this->db->table_exists('logcasi')){
			$mSQL='
			CREATE TABLE IF NOT EXISTS logcasi (
				id       INT(11)    NOT NULL AUTO_INCREMENT,
				estampa  TIMESTAMP      NULL DEFAULT current_timestamp(),
				peticion TEXT           NULL DEFAULT NULL,
				usuario  VARCHAR(12)    NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM
			COMMENT="Log de sql"';
			$this->db->simple_query($mSQL);
		}

	}

}
