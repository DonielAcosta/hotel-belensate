<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Prenom extends Controller {

	function Prenom(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->titulo='Generar Prenomina';
	}

	function index(){
		$this->rapyd->load('dataform');
		$form = new DataForm('nomina/prenom/index/process');

		$script = '
		$(function() {
			$("#fechac").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechap").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$form->script($script,'modify');
		$form->script($script,'create');

		$form->contrato = new dropdownField('Contrato', 'contrato');
		$form->contrato->option('','Seleccionar');
		$form->contrato->options("SELECT codigo, concat(codigo,' ',nombre) nombre FROM noco ORDER BY nombre");
		$form->contrato->rule='required';

		$form->fechac = new dateonlyField('Fecha de corte', 'fechac');
		$form->fechac->rule='required|chfecha';
		$form->fechac->insertValue = date('Y-m-d');
		$form->fechac->size     = 12;
		$form->fechac->calendar = false;

		$form->fechap = new dateonlyField('Fecha de pago', 'fechap');
		$form->fechap->rule='required|chfecha';
		$form->fechap->insertValue = date('Y-m-d');
		$form->fechap->size=12;
		$form->fechap->calendar = false;

		$form->build_form();

		if ($form->on_success()){
			$this->load->dbforge();

			$prenom  ='prenom';
			$pretab  ='pretab';

			$contrato= $form->contrato->newValue;
			$fechap  = $form->fechap->newValue;

			$fechac = $form->fechac->newValue;
			$date   = DateTime::createFromFormat('Ymd', $fechac);
			$ultdia = intval(days_in_month(substr($fechac,4,2), substr($fechac,0,4)));
			$dia    = intval(substr($fechac,6,2));

			$dbcont = $this->db->escape($contrato);
			$tipo = $this->datasis->dameval('SELECT tipo FROM noco WHERE codigo='.$dbcont);
			if($tipo=='Q'){
				if($dia != $ultdia || $dia != 15){
					if($dia<15){
						$fechac = substr($fechac,0,6).'15';
					}else{
						$fechac = substr($fechac,0,6).$ultdia;
					}
				}
			}elseif($tipo=='M'){
				if($dia != $ultdia){
					$fechac = substr($fechac,0,6).$ultdia;
				}
			}elseif($tipo=='S'){ //Fecha - 7
				$date->sub(new DateInterval('P7D'));
				$fechac = $date->format('Ymd');

			}elseif($tipo=='S'){ //Fecha -14
				$date->sub(new DateInterval('P14D'));
				$fechac = $date->format('Ymd');
			}else{

			}
			$this->_creaprenom($contrato, $fechac, $fechap,true);
			$this->_creapretab();  // Crea Pretabla
			$this->calcuto(true);      // Calcula todos

			echo "Crea los 2 ${contrato}, ${fechac}, ${fechap}";
		} else
			echo $form->output;

	}


	//******************************************************************
	//  Genera Prenomina
	//
	function geneprenom(){
		$this->load->helper('date');
		$contrato = $this->input->post('contrato');
		$fechac   = $this->input->post('fechac');
		$fechap   = $this->input->post('fechap');
		$pers  	  = $this->input->post('pers');
		//Tasa dolar
		$tasa  	  = $this->input->post('tasa');
		$base  	  = $this->input->post('base');
		//Actualiza campo prenom en monecam
		$idmonecam = $this->datasis->dameval("SELECT id FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1");


		if ($tasa <= 0) {
		$tasa = floatval($this->datasis->dameval(
		"SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1"
		));
		}

		if (!empty($idmonecam)) {
		$this->db->query("UPDATE monecam SET prenom={$tasa} WHERE id={$idmonecam}");
		$this->db->query("UPDATE monecam SET basenom={$base} WHERE id={$idmonecam}");
		}

		$date   = DateTime::createFromFormat('d/m/Y', $fechap);
		$fechap = $date->format('Ymd');

		$date   = DateTime::createFromFormat('d/m/Y', $fechac);
		$fechac = $date->format('Ymd');

		$ultdia = intval(days_in_month(substr($fechac,4,2), substr($fechac,0,4)));
		$dia    = intval(substr($fechac,6,2));

		$dbcont = $this->db->escape($contrato);
		$tipo = trim($this->datasis->dameval('SELECT tipo FROM noco WHERE codigo='.$dbcont));
		if($tipo == 'Q'){
			if($dia != $ultdia || $dia != 15){
				if($dia<=15){
					$fechac = substr($fechac,0,6).'15';
				}else{
					$fechac = substr($fechac,0,6).$ultdia;
				}
			}
			$pers = null;
		}elseif($tipo=='M'){
			if($dia != $ultdia){
				$fechac = substr($fechac,0,6).$ultdia;
			}
			$pers = null;
		}elseif($tipo=='S'){ //Fecha - 7
			//$date->sub(new DateInterval('P7D'));
			$fechac = $date->format('Ymd');
			$pers = null;
		}elseif($tipo=='B'){ //Fecha -14
			//$date->sub(new DateInterval('P14D'));
			$fechac = $date->format('Ymd');
			$pers = null;
		}else{
			if(empty($pers)){
				$pers = $contrato;
			}
		}

		$this->_creaprenom($contrato, $fechac, $fechap,true,$pers);
		$this->_creapretab();       // Crea Pretabla
		$cresul = $this->calcuto(true); // Calcula todos

		if(empty($cresul)){
			logusu('nomi',"Prenomina generada exitosamente ${contrato} ${fechac}");
			echo 'Prenomina Generada exitosamente, Contrato: '.$contrato.' Fecha de Corte: '.dbdate_to_human($fechac).' Fecha de pago: '.dbdate_to_human($fechap);
		}else{
			echo 'Hubo problemas generando la pre-nomina: '.$cresul;
		}
	}

	//******************************************************************
	//  ReGenera Prenomina
	//
	function regenepre(){
		$this->load->helper('date');

		$mreg = $this->datasis->damereg('SELECT contrato, trabaja, fecha, fechap FROM prenom LIMIT 1');
		$contrato = $mreg['contrato'];
		$fechac   = $mreg['fecha'];
		$fechap   = $mreg['fechap'];

		$prenom  ='prenom';
		$pretab  ='pretab';

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Nomina Regenerada Contrato: '.$contrato.' Fecha de Corte: '.$fechac.' Fecha de pago: '.$fechap,
			'pk'      => $contrato
		);

		$dbcont = $this->db->escape($contrato);
		$tipo = $this->datasis->dameval('SELECT tipo FROM noco WHERE codigo='.$dbcont);

		// Elimina los Trabajadores que no estan en el contrato
		$mSQL = 'DELETE prenom FROM prenom LEFT JOIN pers ON prenom.codigo = pers.codigo AND prenom.contrato=pers.contrato WHERE prenom.contrato IS NULL';
		$this->db->query($mSQL);

		// Elimina los Conceptos que no estan en el contrato
		$mSQL = 'DELETE prenom FROM prenom LEFT JOIN itnoco ON prenom.contrato = itnoco.codigo WHERE itnoco.codigo IS NULL';
		$this->db->query($mSQL);

		$this->_creaprenom($contrato, $fechac, $fechap, false );
		$this->_creapretab();  // Crea Pretabla
		$cresul = $this->calcuto(false); // Calcula todos

		if(!empty($cresul)){
			$rt['status']  = 'b';
			$rt['mensaje'] = 'Hubo problemas generando la pre-nomina: '.$cresul;
		}

		logusu('nomi',"Prenomina RE-generada ${contrato} ${fechac}");
		echo json_encode($rt);
	}

	//******************************************************************
	//  Crea Pretab => Tabla de Prenomina Detalle
	//
	function _creaprenom($contrato, $fecha, $fechap, $sobrescribe = true ,$pers=null){
		$prenom  = 'prenom';
		$pretab  = 'pretab';

		$contdb = $this->db->escape($contrato);
		if(!empty($pers)){
			if(is_array($pers)){
				//Implementar
			}else{
				$contpr=$this->db->escape($pers);
			}
		}else{
			$contpr=$contdb;
		}

		// APLICA AUMENTOS DE SUELDO
		$mSQL  = "UPDATE ausu a JOIN pers b ON a.codigo=b.codigo ";
		$mSQL .= "SET b.sueldo=a.sueldo WHERE a.fecha<='${fecha}'";
		//$this->db->query($mSQL);

		// TRAE FRECUENCIA DE CONTRATO
		$FRECUEN  = $this->datasis->dameval("SELECT tipo FROM noco WHERE codigo=".$contdb);
		$dbFRECUEN= $this->db->escape($FRECUEN);
		$this->db->query("UPDATE pers SET tipo=${dbFRECUEN} WHERE contrato=".$contdb);

		if($sobrescribe){
			$this->db->query("TRUNCATE ${prenom}");
		}

		// ---- CONCEPTOS PARTICULARES ---- //
		$mSQL  = "INSERT IGNORE INTO ${prenom} (contrato, codigo, nombre, concepto, grupo, tipo, descrip, formula, monto, fecha, fechap ) ";
		$mSQL .= "SELECT ${contdb} contrato, b.codigo, CONCAT(RTRIM(b.apellido),', ',b.nombre) nombre,";
		$mSQL .= "a.concepto, c.grupo, a.tipo, a.descrip, a.formula, 0, '${fecha}', '${fechap}' ";
		$mSQL .= "FROM asig AS a ";
		$mSQL .= "JOIN pers AS b ON a.codigo=b.codigo ";
		$mSQL .= "JOIN conc AS c ON a.concepto=c.concepto ";
		$mSQL .= "WHERE b.tipo=${dbFRECUEN} AND b.contrato=${contpr} AND b.status='A' ";
		$this->db->query($mSQL);

		$mSQL  = "INSERT IGNORE INTO ${prenom} (contrato, codigo,nombre, concepto, grupo, tipo, descrip, formula, monto, fecha, fechap ) ";
		$mSQL .= "SELECT ${contdb}, b.codigo, CONCAT(RTRIM(b.apellido),', ',b.nombre) nombre, ";
		$mSQL .= "a.concepto, a.grupo, a.tipo, a.descrip, a.formula, 0, '${fecha}', '${fechap}' ";
		$mSQL .= "FROM conc   AS a ";
		$mSQL .= "JOIN itnoco AS c ON a.concepto=c.concepto ";
		$mSQL .= "JOIN pers   AS b ON b.contrato=${contpr} ";
		$mSQL .= "WHERE c.codigo=${contdb} AND b.status='A' ";
		$this->db->query($mSQL);

		$this->db->query("UPDATE ${prenom} SET trabaja=contrato");

	}

	//******************************************************************
	//  Crea Pretab => Tabla de Prenomina Resumen
	//
	function _creapretab(){
		$this->load->library('pnomina');
		$this->pnomina->creapretab();
	}

	//******************************************************************
	// Valida la Fecha
	//
	function chcfecha($fecha){
		$cont=$this->input->post('contrato');
		$arr_fecha = explode('/',$fecha);
		$ultdia    = days_in_month($arr_fecha[1], $arr_fecha[2]);
		$dia       = $arr_fecha[0];

		if($cont!==false){
			$dbcont = $this->db->escape($cont);
			$tipo = $this->datasis->dameval('SELECT tipo FROM noco WHERE codigo='.$dbcont);
			if($tipo=='Q'){
				if($dia != $ultdia || $dia != '15'){
					$this->validation->set_message('chcfecha', "La nomina quincenal solo se puede cortar el 15 o el ${ultdia} del mes.");
					return false;
				}
			}elseif($tipo=='M'){
				if($dia != $ultdia){
					$this->validation->set_message('chcfecha', "La nomina mensual solo se puede cortar el ${ultdia} del mes.");
					return false;
				}
			}elseif($tipo=='S'){

			}

		}
		return true;
	}


	//******************************************************************
	// Calcula un Trabajador
	//
	function calcula($codigo='', $fr=false){
		$retorna=array('error'=>0,'msj'=>'');

		if(!$codigo){
			$retorna['error']= 1;
			$retorna['msj']  = 'Codigo vacio';
			return $retorna;
		}

		$dbcodigo=$this->db->escape($codigo);

		$this->load->library('pnomina');
		$this->pnomina->CODIGO = $codigo;

		$mCONTRATO = $this->datasis->dameval('SELECT contrato FROM prenom LIMIT 1');
		$fhasta    = $this->datasis->dameval('SELECT fecha FROM prenom LIMIT 1');

		$this->pnomina->fhasta = $fhasta;

		// Busca la Frecuencia en el Contrato
		$mFREC = $this->datasis->dameval("SELECT tipo FROM noco WHERE codigo=".$this->db->escape($mCONTRATO));

		// Busca la fecha inical
		if($mFREC == 'Q'){        // Quincenal
			if(substr($fhasta,8,2) > 15){
				$this->pnomina->fdesde = substr($fhasta,0,8).'16' ;
			}else{
				$this->pnomina->fdesde = substr($fhasta,0,8).'01' ;
			}
		}elseif($mFREC == 'M'){   // Mensual
			$this->pnomina->fdesde = substr($fhasta,0,8).'01' ;
		}elseif($mFREC == 'S'){   // Semanal
			$d = new DateTime($fhasta);
			$d->sub(new DateInterval('P7D'));
			$this->pnomina->fdesde = $d->format('Y-m-d');
		}elseif($mFREC == 'B'){   // Bisemanal
			$d = new DateTime($fhasta);
			$d->sub(new DateInterval('P14D'));
			$this->pnomina->fdesde = $d->format('Y-m-d');
		}else{
			$this->pnomina->fdesde = $this->pnomina->fhasta;
		}

		//Calcula los dias laborables y no laborables
		$ffdesde = preg_replace('/[^0-9]+/', '' , $this->pnomina->fdesde);
		$ffhasta = preg_replace('/[^0-9]+/', '' , $this->pnomina->fhasta);
		$anio    = substr($ffdesde,0,4);
		$mes     = intval(substr($ffdesde,4,2));
		$dia     = intval(substr($ffdesde,6,2));
		$mkhasta = mktime(0, 0, 0, intval(substr($ffhasta,4,2)), intval(substr($ffhasta,6,2)), substr($ffhasta,0,4));
		$this->pnomina->DSILAB = $this->pnomina->DNOLAB = 0;
		$i = $mk = 0;
		while($mkhasta > $mk){
			$mk   = mktime(0, 0, 0, $mes, $dia+$i, $anio);
			$week = intval(date('N',$mk));
			if($week<6){
				$this->pnomina->DSILAB++;
			}else{
				$this->pnomina->DNOLAB++;
			}
			$i++;
		}
		// Busca dias feriados en cale
		if($this->db->table_exists('cale')){
			$diasfer = $this->datasis->dameval("SELECT count(*) cue FROM cale WHERE feria >= '".$ffdesde."' AND feria <= '".$ffhasta."'" );
			$this->pnomina->DSILAB -= $diasfer;
			$this->pnomina->DNOLAB += $diasfer;
		}
		//Fin calculo dias laborables y no laborables

		$query = $this->db->query('SELECT a.*, b.*, c.dias, c.psueldo, c.minicial FROM prenom a JOIN pers b ON a.codigo=b.codigo JOIN conc c ON a.concepto=c.concepto WHERE a.codigo='.$this->db->escape($codigo).' ORDER BY a.tipo, a.concepto');
		if($query->num_rows() > 0) {
			$this->db->query("UPDATE pretab SET total=0 WHERE codigo=${dbcodigo}");
			$SPROME = 0;
			$DIAS   = 0;
			foreach($query->result() as $row){
				$dbconcepto= $this->db->escape($row->concepto);
				$minicial  = trim($row->minicial);
				$row->monto= floatval($row->monto);

				//Coloca los valores iniciales del monto
				//if(!empty($minicial) && strpos($row->formula, 'XMONTO')===false){
				//if(!empty($minicial) && empty($row->monto)){
				if(!empty($minicial) && $fr){
					if(preg_match('/^[0-9]*(\.[0-9]*)?$/',$minicial)>0){
						$fminicial = floatval($minicial);
					}else{
						$fminicial = $this->pnomina->evalform($minicial);
					}
					$dbminicial = $this->db->escape($fminicial);
					$this->db->query("UPDATE prenom SET monto=${dbminicial} WHERE concepto=${dbconcepto} AND codigo=${dbcodigo}");
					$row->monto = $fminicial;
				}
				//Fin de los valores iniciales del monto

				$this->pnomina->MONTO   = $row->monto;
				$this->pnomina->SUELDO  = $row->sueldo;
				$this->pnomina->SPROME  = $row->sueldo;
				$this->pnomina->DIAS    = 1;

				$this->pnomina->VARI1  = $row->vari1;
				$this->pnomina->VARI2  = $row->vari2;
				$this->pnomina->VARI3  = $row->vari3;
				$this->pnomina->VARI4  = $row->vari4;
				$this->pnomina->VARI5  = $row->vari5;
				$this->pnomina->VARI6  = $row->vari6;

				$this->pnomina->FORMULA = $row->formula;
				$this->pnomina->CONCEPTO= $row->concepto;

				$valor = $this->pnomina->evalform($row->formula);
				$errfo = $this->pnomina->get_error();
				if($errfo !== false){
					$retorna['error']= 1;
					$retorna['msj']  = 'Error en la formula del concepto '.$row->concepto.' : '.$row->formula;
					return $retorna;
				}

				$this->db->query("UPDATE prenom SET valor=${valor} WHERE concepto='".$row->concepto."' AND codigo=${dbcodigo}");
				$this->db->query("UPDATE pretab SET c".$row->concepto."=${valor} WHERE codigo=${dbcodigo}");

				if(substr($row->concepto,0,1) != '9'){
					$this->db->query("UPDATE pretab SET total=total+${valor} WHERE codigo=${dbcodigo}");
				}

				// Calcula los dias Trabajados
				if($valor <> 0){
					if($row->monto <> 0){
						$DIAS += $row->dias*$row->monto;
					}else{
						$DIAS += $row->dias;
					}
				}
				// Calcula Sueldo Promedio
				if($row->psueldo == 'S'){
					$SPROME += $valor;
				}
			}

			$this->db->query("UPDATE pretab SET total=0 WHERE codigo=${dbcodigo}");
			foreach($query->result() as $row){
				$dbconcepto= $this->db->escape($row->concepto);
				$minicial  = trim($row->minicial);
				$row->monto= floatval($row->monto);

				//Coloca los valores iniciales del monto
				//if(!empty($minicial) && strpos($row->formula, 'XMONTO')===false){
				//if(!empty($minicial) && empty($row->monto)){
				if(!empty($minicial) && $fr){
					if(preg_match('/^[0-9]*(\.[0-9]*)?$/',$minicial)>0){
						$fminicial = floatval($minicial);
					}else{
						$fminicial = $this->pnomina->evalform($minicial);
					}
					$dbminicial = $this->db->escape($fminicial);
					$this->db->query("UPDATE prenom SET monto=${dbminicial} WHERE concepto=${dbconcepto} AND codigo=${dbcodigo}");
					$row->monto = $fminicial;
				}
				//Fin de los valores iniciales del monto


				$this->pnomina->MONTO   = $row->monto;
				$this->pnomina->SUELDO  = $row->sueldo;
				$this->pnomina->SPROME  = $SPROME;
				$this->pnomina->DIAS    = $DIAS;

				$this->pnomina->VARI1  = $row->vari1;
				$this->pnomina->VARI2  = $row->vari2;
				$this->pnomina->VARI3  = $row->vari3;
				$this->pnomina->VARI4  = $row->vari4;
				$this->pnomina->VARI5  = $row->vari5;
				$this->pnomina->VARI6  = $row->vari6;

				$valor = $this->pnomina->evalform($row->formula);
				$errfo = $this->pnomina->get_error();
				if($errfo !== false){
					$retorna['error']= 1;
					$retorna['msj']  = 'Error en la formula del concepto '.$row->concepto.' : '.$row->formula;
					return $retorna;
				}


				$this->db->query("UPDATE prenom SET valor=${valor} WHERE concepto=${dbconcepto} AND codigo=${dbcodigo}");
				$this->db->query("UPDATE pretab SET `c".$row->concepto."`=${valor} WHERE codigo=${dbcodigo}");

				if(substr($row->concepto,0,1) != '9'){
					$this->db->query("UPDATE pretab SET total=total+${valor} WHERE codigo=${dbcodigo}");
				}
			}
		}
		return $retorna;
	}

	//******************************************************************
	// Calcula todos los Trabajadores
	//
	function calcuto($fr=false){
		$rt = '';
		$query = $this->db->query('SELECT codigo FROM prenom GROUP BY codigo');
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$_rt=$this->calcula($row->codigo,$fr);
				if($_rt['error']>0){
					$rt = $_rt['msj'];
					break;
				}
			}
		}else{
			$rt='Prenomina sin trabajadores o sin conceptos';
		}
		return $rt;
	}


	function montos(){
		$this->rapyd->load('datagrid','fields','datafilter');

		$error='';
		if($this->input->post('pros')!==false){
			$concepto = $this->db->escape($this->input->post('concepto'));
			$pmontos  = $this->input->post('monto');

			$this->load->library('pnomina');
			$formula=$this->datasis->dameval("SELECT formula FROM conc WHERE concepto=$concepto");

			foreach($pmontos as $cod=>$cant){
				if(!is_numeric($cant)){
					$error.="$cant no es un valor num&eacute;rico<br>";
				}else{
					$this->pnomina->CODIGO = $cod;
					$this->pnomina->MONTO  = $cant;
					//$valor=0;
					$valor=$this->pnomina->evalform($formula);

					$cod = $this->db->escape($cod);
					$data  = array('monto' => $cant,'valor'=>$valor);
					$where = "codigo = $cod  AND concepto =$concepto ";
					$mSQL  = $this->db->update_string('prenom', $data, $where);
					$this->db->simple_query($mSQL);
				}
			}
		}

		$filter = new DataFilter('&nbsp;', 'prenom');
		$filter->error_string=$error;

		$filter->concepto = new dropdownField('Concepto', 'concepto');
		$filter->concepto->option('','Seleccionar');
		$filter->concepto->options("SELECT concepto,descrip FROM prenom GROUP BY concepto ORDER BY descrip");
		$filter->concepto->clause  ='where';
		$filter->concepto->operator='=';
		$filter->concepto->rule    = 'required';

		$filter->buttons('reset','search');
		$filter->build();

		$ggrid='';
		if ($filter->is_valid()){
			$ggrid =form_open('/nomina/prenom/montos/search/osp');
			$ggrid.=form_hidden('concepto', $filter->concepto->newValue);

			$monto = new inputField('Monto', 'monto');
			$monto->grid_name='monto[<#codigo#>]';
			$monto->status   ='modify';
			$monto->size     =12;
			$monto->css_class='inputnum';

			$grid = new DataGrid("Concepto (".$filter->concepto->newValue.") ".$filter->concepto->options[$filter->concepto->newValue]);
			$grid->column('C&oacute;digo', 'codigo');
			$grid->column('Nombre', 'nombre');
			$grid->column('Monto' , $monto  ,'align=\'right\'');
			$grid->column('Valor' , 'valor' ,'align=\'right\'');
			$grid->submit('pros', 'Guardar','BR');
			$grid->build();
			$ggrid.=$grid->output;
			$ggrid.=form_close();

		}
		$script ='
		<script type="text/javascript">
		$(function() {
			$(".inputnum").numeric(".");
		});
		</script>';
		$data['content'] = $filter->output.$ggrid;
		$data['title']   = '<h1>Asignaci&oacute;n de montos</h1>';
		$data['script']  = $script;
		$data['head']    = $this->rapyd->get_head().script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$this->load->view('view_ventanas', $data);
	}

	function formulas(){
		$this->load->library('pnomina');
		$this->pnomina->CODIGO='002';
		$this->pnomina->MONTO =2500;

		$query = $this->db->query('SELECT * FROM conc');
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				echo $row->formula." = ";
				echo $this->pnomina->evalform($row->formula);
				echo "\n";
			}
		}
	}

	function tabla(){
		$this->rapyd->load('datagrid','fields');
		$contrato="'DIR01'";

		$ggrid =form_open('/nomina/prenom/montos/search/osp');
		$ggrid.=form_hidden('concepto', 'alguno');

		$grid = new DataGrid('Asignaciones','pretab');

		$grid->column('C&oacute;digo', 'codigo');
		$grid->column('Nombre', 'nombre');

		$query = $this->db->query("SELECT descrip,concepto FROM itnoco WHERE codigo=$contrato ORDER BY concepto");
		foreach ($query->result() as $row){
			$ind = 'c'.trim($row->concepto);

			$campo = new inputField('Campo', $ind);
			$campo->grid_name=$ind.'[<#codigo#>]';
			$campo->status   ='modify';
			$campo->size     =12;
			$campo->css_class='inputnum';

			$grid->column($row->descrip , $campo,'align=\'center\'');
		}
		$grid->submit('pros', 'Guardar','BR');
		$grid->build();

		$ggrid.=$grid->output;
		$ggrid.=form_close();

		$data['content'] = $ggrid;
		$data['title']   = '<h1>Tabla de montos</h1>';
		//$data['script']  = $script;
		$data['head']    = $this->rapyd->get_head().script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$this->load->view('view_ventanas', $data);

	}
}
