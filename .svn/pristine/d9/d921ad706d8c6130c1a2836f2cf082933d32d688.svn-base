<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class fnomina {

	var $ci;
	var $CODIGO;
	var $CONCEPTO;
	var $FORMULA;

	var $fdesde;
	var $fhasta;
	var $nolab;
	var $silab;
	var $feria=-1;
	var $smin=0;

	var $arr_dias_mes=array('totales'=>0,'slab'=>0,'nlab'=>0,'calcu'=>false);
	var $arr_notabu=array();
	var $arr_vars=array();
	var $_arr_notabu=array();

	function __construct(){
		$this->ci =& get_instance();
	}

	function SEMANAS_MES($tipo=0){
		if($tipo){
			$fecha = preg_replace('/[^0-9]+/', '' , $this->fdesde);
		}else{
			$fecha = preg_replace('/[^0-9]+/', '' , $this->fhasta);
		}

		$anio = substr($fecha,0,4);
		$mes = $nmes = intval(substr($fecha,4,2));

		$i  = $sem = 0;
		while($nmes==$mes){
			$i++;
			$mk   = mktime(0, 0, 0, $mes, $i, $anio);
			$nmes = intval(date('n',$mk));
			if($nmes!=$mes) break;
			$week = intval(date('N',$mk));
			if($week==1){
				$sem++;
			}
		}
		return $sem;
	}

	function FIN_MES(){
		$fhasta = intval(preg_replace('/[^0-9]+/', '' , $this->fhasta));
		$fmes   = intval(date('Ymd', mktime(0, 0, 0, intval(substr($fhasta,4,2))+1, 0, substr($fhasta,0,4))));

		if($fhasta==$fmes){
			return 1;
		}else{
			return 0;
		}
	}

	//******************************************************************
	//Busca tasa del dia
	function DOLARHOY(){
		$tasa = $this->ci->datasis->dameval('SELECT dolarcambio FROM prenom LIMIT 1');
		return $tasa;
	}

	//******************************************************************
	// Sueldo minimo
	function SUELDOMIN(){
		if(empty($this->smin)){
			$dbdesde= $this->ci->db->escape($this->fdesde);
			$mSQL   = "SELECT valor FROM sueldomin WHERE aplica <= ${dbdesde} ORDER BY aplica DESC LIMIT 1";
			$sueldo = $this->ci->datasis->dameval($mSQL);
			$this->smin = $sueldo;
		}else{
			$sueldo = $this->smin;
		}
		return floatval($sueldo);
	}

	//******************************************************************
	// Equivalente
	function SUELDO_MIN(){
		return $this->SUELDOMIN();
	}

	//******************************************************************
	// Consulta pers
	function consupers(){
		$codigo = $this->ci->db->escape($this->CODIGO);
		$mSQL   = "
			SELECT a.sueldo, b.tipo tipocon, a.moneda, a.tipo
			FROM pers a 
			JOIN noco b ON a.contrato=b.codigo 
			WHERE a.codigo=${codigo}";
		return $this->ci->datasis->damereg($mSQL);
	}

	//******************************************************************
	// Sueldo mensual en Bs
	function SUELDO(){
		$dolar   = $this->DOLARHOY();
		$pers    = $this->consupers();
		$SUELDOA = $pers['sueldo'];
		if ($pers['moneda'] == 'USD') 
			$SUELDOA = ROUND($SUELDOA*$dolar,2);
			
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo mensual en USD
	function SUELDOD(){
		$dolar   = $this->DOLARHOY();
		$pers    = $this->consupers();
		$SUELDOA = $pers['sueldo'];
		if ($pers['moneda'] != 'USD') 
			$SUELDOA = ROUND($SUELDOA/$dolar,2);

		return $SUELDOA;
	}
	
	//******************************************************************
	// Sueldo mensual en Bs
	function SUELDOVES(){
		return $this->SUELDO();
	}

	//******************************************************************
	// Sueldo mensual en $
	function SUELDOUSD(){
		$dolar   = $this->DOLARHOY();
		$pers   = $this->consupers();
		$SUELDOA = $pers['sueldo'];
		if ($pers['moneda'] != 'USD') $SUELDOA = ROUND($SUELDOA/$dolar,2);
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo mensual
	function SUELDO_MES($mSUELDO=0){
		$dolar   = $this->DOLARHOY();
		$SUELDOA = 0;

		$pers   = $this->consupers();
		$mFRECU = $pers['tipocon']; 

		if($mSUELDO == 0 ) $mSUELDO = floatval($pers['sueldo']);
		if($mFRECU  =='O') $mFRECU  = $pers['tipo'];
		
		if($mFRECU == 'S')      $SUELDOA = $mSUELDO*52/12;
		else if($mFRECU == 'B') $SUELDOA = $mSUELDO*26/12;
		else if($mFRECU == 'Q') $SUELDOA = $mSUELDO*2;
		else if($mFRECU == 'M') $SUELDOA = $mSUELDO;
		
		if ($pers['moneda'] == 'USD') $SUELDOA = ROUND($dolar*$SUELDOA,2);
			
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo quincenal
	function SUELDO_QUI($mSUELDO=0){
		$dolar   = $this->DOLARHOY();
		$SUELDOA = 0;
		$pers   = $this->consupers();
		$mFRECU = $pers['tipocon']; 

		if( $mSUELDO == 0  ) $mSUELDO = floatval($pers['sueldo']);
		if($mFRECU   == 'O') $mFRECU  = $pers['tipo'];

		else if($mFRECU == 'S') $SUELDOA = $mSUELDO*52/24;
		else if($mFRECU == 'B') $SUELDOA = $mSUELDO*26/24;
		else if($mFRECU == 'Q') $SUELDOA = $mSUELDO;
		else if($mFRECU == 'M') $SUELDOA = $mSUELDO/2;

		if ($pers['moneda'] == 'USD') $SUELDOA = ROUND($dolar*$SUELDOA,2);
		
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo semanal
	function SUELDO_SEM($mSUELDO=0){
		$dolar   = $this->DOLARHOY();
		$SUELDOA = 0;
		$pers   = $this->consupers();
		$mFRECU = $pers['tipocon']; 

		if($mSUELDO == 0  ) $mSUELDO = floatval($pers['sueldo']);
		if($mFRECU  == 'O') $mFRECU  = $pers['tipo'];
		
		if($mFRECU == 'S') $SUELDOA = $mSUELDO;
		if($mFRECU == 'B') $SUELDOA = $mSUELDO/2;
		if($mFRECU == 'Q') $SUELDOA = $mSUELDO*24/52;
		if($mFRECU == 'M') $SUELDOA = $mSUELDO*12/52 ;

		if ($pers['moneda'] == 'USD') $SUELDOA = ROUND($dolar*$SUELDOA,2);
		return $SUELDOA;
	}

	function SUELDO_SEMANA($mSUELDO=0){
		return $this->SUELDO_SEM($mSUELDO);
	}

	//******************************************************************
	// Calcula el sueldo por dia
	function SUELDO_DIA($mSUELDO=0){
		$dolar   = $this->DOLARHOY();
		$SUELDOA = 0;
		$pers    = $this->consupers();
		$mFRECU  = $pers['tipocon']; 

		if($mSUELDO == 0  ) $mSUELDO = floatval($pers['sueldo']);
		if($mFRECU  == 'O') $mFRECU  = $pers['tipo'];

		if($mFRECU == 'S') $SUELDOA = $mSUELDO/7 ;
		if($mFRECU == 'B') $SUELDOA = $mSUELDO/14;
		if($mFRECU == 'Q') $SUELDOA = $mSUELDO/15;
		if($mFRECU == 'M') $SUELDOA = $mSUELDO/30 ;

		if ($pers['moneda'] == 'USD') $SUELDOA = ROUND($dolar*$SUELDOA,2);
		return $SUELDOA;
	}

	//******************************************************************
	// Evaluzacion
	function EVALPERS(){
		$CODIGO  = $this->ci->db->escape($this->CODIGO);
		$porcentaje = $this->ci->datasis->dameval("SELECT ROUND((b.porcentaje)/100,2) FROM evalp a join pbes b on TRUNCATE(a.resultado,0)=b.puntaje  WHERE a.evaluado=${CODIGO} order by estampa desc limit 1");
		if (empty($porcentaje)) {
			$porcentaje=1;
		}
		return $porcentaje;
	}

	//******************************************************************
	// CALCULA EL SUELDO PROMEDIO POR DIA
	function SUELDO_DIA_PROM(){
		$dolar   = $this->DOLARHOY();
		$SUELDOA = 0;
		$pers    = $this->consupers();
		$mFRECU  = $pers['tipocon']; 

		$mMONTO  = $this->SPROME;

		if($mFRECU  == 'O') $mFRECU  = $pers['tipo'];
		if($mFRECU == 'S') $SUELDOA = $mMONTO/7 ;
		if($mFRECU == 'B') $SUELDOA = $mMONTO/14;
		if($mFRECU == 'Q') $SUELDOA = $mMONTO/15;
		if($mFRECU == 'M') $SUELDOA = $mMONTO/30 ;
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo dia base 8
	function SUELDO_HOR(){
		$SUELDOA = $this->SUELDO_DIA()/8;
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo dia base 7
	function SUELDO_HORN(){
		$SUELDOA = $this->SUELDO_DIA()/7;
		return $SUELDOA;
	}

	//******************************************************************
	// Sueldo dia base 7.5
	function SUELDO_HORM(){
		$SUELDOA = $this->SUELDO_DIA()/7.5;
		return $SUELDOA;
	}

	//******************************************************************
	// Antiguedad
	function ANTIGUEDAD($mHASTA = ''){
		$CODIGO = $this->ci->db->escape($this->CODIGO);
		$mDESDE = $this->ci->datasis->dameval("SELECT ingreso FROM pers WHERE codigo=${CODIGO}");
		if($mHASTA=='') $mHASTA = $this->fhasta;

		$desde = new DateTime($mDESDE);
		$hasta = new DateTime($mHASTA);
		$anti  = $desde->diff($hasta);
		//memowrite('Antiguedad: Ano='.$anti->format('%y').' Mes='.$anti->format('%m').' dia='.$anti->format('%d'),'Antiguedad');

		return [ $anti->format('%y'), $anti->format('%m'), $anti->format('%d') ];
	}

	//******************************************************************
	// Antiguedad
	function ANTIGUEDADES($mHASTA = ''){
		$CODIGO = $this->ci->db->escape($this->CODIGO);
		$mDESDE = $this->ci->datasis->dameval("SELECT ingreso FROM pers WHERE codigo=${CODIGO}");
		if($mHASTA=='') $mHASTA = $this->fhasta;

		$desde = new DateTime($mDESDE);
		$hasta = new DateTime($mHASTA);
		$anti  = $desde->diff($hasta)->format('%a');
		//memowrite('Antiguedad: Ano='.$anti->format('%y').' Mes='.$anti->format('%m').' dia='.$anti->format('%d'),'Antiguedad');

		return $anti;
	}

	//******************************************************************
	//
	function TABUSCA($par,$contrato=''){
		$par = strtolower($par);
		$CODIGO   = $this->ci->db->escape($this->CODIGO);
		$mREG     = $this->ANTIGUEDAD();
		$XTRABAJA = ''; 
		$mVALOR = 0;
		if(empty($contrato)){
			$XTRABAJA = $this->ci->datasis->dameval("SELECT contrato FROM pers WHERE codigo=${CODIGO} LIMIT 1");
		}else{
			$XTRABAJA = $contrato;
		}

		if(empty($XTRABAJA)) return $mVALOR;
		$mTABLA = $this->NOTABU($XTRABAJA, $mREG[0], $mREG[1], $mREG[2]);

		$arr=array_keys($mTABLA);
		if(in_array(strtoupper($par),array_map('strtoupper',$arr))){
			$mVALOR = $mTABLA[strtolower($par)]; echo ' ';
		}
		$this->FMONTO($mVALOR);
		return $mVALOR;
	}

	//******************************************************************
	//  Busca en notabu
	function NOTABU($mCONTRATO, $mANO, $mMES, $mDIA){
		if(count($this->arr_notabu)==0){
			$mSQL='SHOW FULL COLUMNS FROM notabu';
			$query = $this->ci->db->query($mSQL);
			foreach($query->result() as $row){
				if(!in_array(trim($row->Field),array('contrato','ano','mes','dia','id'))){
					$this->arr_notabu[]=trim($row->Field);
				}
			}
		}
		$ind = $mANO.$mMES.$mDIA;
		if(!isset($this->_arr_notabu[$mCONTRATO][$ind])){
			$campos     = implode(',',$this->arr_notabu);
			$dbcontrato = $this->ci->db->escape($mCONTRATO);
			$mSQL = "
				SELECT ${campos}
				FROM notabu WHERE ano<=${mANO} AND mes<=${mMES} AND dia<=${mDIA} AND contrato=${dbcontrato} 
				ORDER BY ano DESC, mes DESC, dia DESC 
				LIMIT 1";
			$rt  = $this->ci->datasis->damereg($mSQL);
			if(empty($rt)){
				foreach($this->arr_notabu as $val){
					$rt[$val]=0;
				}
			}
			$this->_arr_notabu[$mCONTRATO][$ind] = $rt;
		}else{
			$rt = $this->_arr_notabu[$mCONTRATO][$ind];
		}
		return $rt;
	}

	//******************************************************************
	// Sueldo Integrado
	function SUELDO_INT(){
		return 1;
	}

	//******************************************************************
	// Suma por Grupo valor
	function GRUPO($parr){
		$dbconc= $this->ci->db->escape($this->CONCEPTO);
		$CODIGO= $this->ci->db->escape($this->CODIGO);
		$mSQL  = "
			SELECT SUM(COALESCE(a.valor,0)) cuenta 
			FROM prenom a 
			WHERE a.codigo=${CODIGO} AND a.grupo REGEXP '[${parr}]+' AND MID(a.concepto,1,1)<9 AND a.concepto<>${dbconc}";
		$query = $this->ci->db->query($mSQL);
		$row   = $query->row();
		$suma  = floatval($row->cuenta);
		return $suma;
	}

	//******************************************************************
	// Suma por Grupo monto
	function GRUPOM($parr){
		$dbconc= $this->ci->db->escape($this->CONCEPTO);
		$CODIGO= $this->ci->db->escape($this->CODIGO);
		$mSQL  = "SELECT SUM(COALESCE(a.monto,0)) cuenta FROM prenom a WHERE a.codigo=${CODIGO} AND a.grupo REGEXP '[${parr}]+' AND MID(a.concepto,1,1)<9 AND a.concepto<>${dbconc}";
		$query = $this->ci->db->query($mSQL);
		$row   = $query->row();
		$suma  = floatval($row->cuenta);
		return $suma;
	}

	//******************************************************************
	// Trae el monto del concepto (monto= valor con formula aplicada)
	function TRAEMONTO($parr){
		if($this->CONCEPTO==$parr) return 0;
		$CODIGO= $this->ci->db->escape(trim($this->CODIGO));
		$dbconc= $this->ci->db->escape(trim($parr));
		$mSQL  = "SELECT a.monto FROM prenom a WHERE a.codigo=${CODIGO} AND a.concepto=${dbconc}";
		$query = $this->ci->db->query($mSQL);

		$suma = 0;
		if($query->num_rows() > 0){
			$row   = $query->row();
			$suma  = floatval($row->monto);
		}
		return $suma;

	}

	//******************************************************************
	// Trae el valor de un concepto
	function TRAESALDO($mmCONC){
		if($this->CONCEPTO==$parr) return 0;
		$mTEMPO = 0;
		$CODIGO = $this->ci->db->escape(trim($this->CODIGO));
		$mmCONC = $this->ci->db->escape(trim($mmCONC));
		$mTCONC = intval($this->ci->datasis->dameval("SELECT COUNT(*) AS cana FROM prenom WHERE codigo=${CODIGO} AND concepto=${mmCONC}"));
		if($mTCONC == 1)
			$mTEMPO = $this->ci->datasis->dameval("SELECT valor FROM prenom WHERE codigo=${CODIGO} AND concepto=${mmCONC}");
		return $mTEMPO;
	}

	function TRAE($parr){
		return $this->TRAESALDO($parr);
	}

	//Deprecate
	function VCONCEPTO($parr){
		return $this->TRAESALDO($parr);
	}

	//******************************************************************
	// Suma de todas las asignaciones
	function ASIGNA(){
		$CODIGO   = $this->ci->db->escape($this->CODIGO);
		$mSQL  = "SELECT SUM(valor) cuenta FROM prenom WHERE codigo=${CODIGO} AND tipo='A' AND MID(concepto,1,1)<9 ";
		$query = $this->ci->db->query($mSQL);
		$row   = $query->row();
		$suma  = floatval($row->cuenta);
		return $suma;
	}

	//******************************************************************
	// Reposo
	function REPOSO(){
		// VER SI ESTA EN REPOSO
		$mSQL  = "SELECT inicio, final FROM preposo WHERE descontar='S' AND codigo=".$this->ci->db->escape($this->CODIGO)." AND inicio<='".$this->fhasta."' AND final>'".$this->fdesde."'";
		//memowrite($mSQL, 'Reposo');
		$query = $this->ci->db->query($mSQL);
		$diasefect = 0;

		$reposos = $query->num_rows();
		if ( $query->num_rows() > 0 ){
			if ( $reposos == 1 ) {
				// Busca cuantos dias hay entre el periodo
				$row     = $query->row();
				$inicial = $row->inicio;
				$final   = min( $row->final, $this->fhasta);

				$d = new DateTime($inicial);
				$h = new DateTime($final);
				$diasantes = $d->diff($h)->format('%a');

				$d = new DateTime($this->fdesde);
				$h = new DateTime($final);
				$diasduran = $d->diff($h)->format('%a');

				$diasefect = min($diasantes-3, $diasduran);
				if ( $diasefect < 0 ) $diasefect = 0;

				if ( $row->final > $this->fhasta ){
					$diasefect = $diasefect+1 ;
				}
			}
		}

		return $diasefect;
	}

	//******************************************************************
	// Reposo promedio
	function REPOSO_PROM(){
		$CODIGO= $this->ci->db->escape($this->CODIGO);
		$mSQL  = "SELECT inicio, final FROM preposo WHERE descontar='S' AND codigo=${CODIGO} AND inicio<='".$this->fhasta."' AND final>'".$this->fdesde."'";
		$query = $this->ci->db->query($mSQL);
		$diasefect = 0;

		$reposos = $query->num_rows();
		if($query->num_rows() > 0){
			if($reposos == 1){
				// Busca cuantos dias hay entre el periodo
				$row     = $query->row();
				$inicial = $row->inicio;
				$final   = min($row->final, $this->fhasta);

				$d = new DateTime(date('Y-m-d',mktime(0, 0, 0, intval(substr($inicial,5,2)), substr($inicial,8,2)-1, substr($inicial,0,4))));
				$h = new DateTime($final);
				$diasantes = $d->diff($h)->format('%a');

				$d = new DateTime(date('Y-m-d',mktime(0, 0, 0, intval(substr($this->fdesde,5,2)), substr($this->fdesde,8,2)-1, substr($this->fdesde,0,4))));
				$h = new DateTime($final);
				$diasduran = $d->diff($h)->format('%a');

				$diasefect = min($diasantes-3, $diasduran);
				if($diasefect < 0) $diasefect = 0;

				if($row->final > $this->fhasta){
					$diasefect = $diasefect+1 ;
				}

				$mFRECU  = $this->ci->datasis->dameval("SELECT b.tipo FROM pers a JOIN noco b ON a.contrato=b.codigo WHERE a.codigo=${CODIGO}");
				if($mFRECU == 'O') $mFRECU  = $this->ci->datasis->dameval("SELECT tipo FROM pers WHERE codigo=${CODIGO}");

				$fanio = substr($final,0,4);
				$fmes  = intval(substr($final,5,2));
				$fdia  = substr($final,8,2);
				if($mFRECU == 'Q'){
					if($diasefect>15) $diasefect=15;
					if($fmes==2 && $fdia==28 && $diasefect==13) $diasefect=15;
					if($fmes==2 && $fdia==29 && $diasefect==14) $diasefect=15;
				}
				if($mFRECU == 'M'){
					if($diasefect>30) $diasefect=30;
					if($fmes==2 && $fdia==28 && $diasefect==28) $diasefect=30;
					if($fmes==2 && $fdia==29 && $diasefect==29) $diasefect=30;
				}
			}
		}

		return $diasefect;
	}

	//******************************************************************
	// Calcula los lunes del periodo
	function SEMANAS(){
		$desde = $this->fdesde;
		$hasta = $this->fhasta;

		$first_date = strtotime($desde.' -1 days');
		$first_date = strtotime(date('M d Y',$first_date).' next Monday');

		$last_date = strtotime($hasta.' +1 days');
		$last_date = strtotime(date('M d Y',$last_date).' last Monday');

		$dias = floor(($last_date - $first_date)/(7*86400)) + 1;

		return $dias;
	}

	function IIF($cond,$ontrue,$onfalse){
		if($cond){
			return $ontrue;
		}else{
			return $onfalse;
		}
	}

	function MAX($parr){
		$data= func_get_args();
		return  max($data);
	}

	//Devuelve los feriados entre lun-viernes
	function DFERIADOS(){
		if($this->feria<0){
			$desde  = $this->fdesde;
			$hasta  = $this->fhasta;
			$dbdesde= $this->ci->db->escape($desde);
			$dbhasta= $this->ci->db->escape($hasta);

			$mSQL = "SELECT COUNT(*) AS cana FROM cale WHERE
				DATE_FORMAT(feria,'%w') BETWEEN 1 AND 5
				AND feria BETWEEN ${dbdesde} AND ${dbhasta}";
			$cana = $this->ci->datasis->dameval($mSQL);
			$cana = floatval($cana);
			$this->feria = $cana;
		}

		return $this->feria;
	}

	//Calcula los dias totales del mes
	//0 totales
	//1 laborables
	//2 no laborables
	function DIAS_MES(){
		$rt = array(0,0,0);
		if($this->arr_dias_mes['calcu']==false){
			$ffdesde = preg_replace('/[^0-9]+/', '' , $this->fdesde);
			$anio    = substr($ffdesde,0,4);
			$mes     = intval(substr($ffdesde,4,2));
			$dia     = 0;
			$mkhasta = mktime(0, 0, 0, $mes+1, 0, $anio);

			$i = $mk = $ds = $ns = 0;
			while($mkhasta > $mk){
				$mk   = mktime(0, 0, 0, $mes, 1+$i, $anio);
				$week = intval(date('N',$mk));
				if($week<6){
					$ds++;
				}else{
					$ns++;
				}
				$i++;
			}
			$this->arr_dias_mes = array('totales'=>$i,'slab'=>$ds,'nlab'=>$ns,'calcu'=>true);
		}
		$rt[0] = ($this->arr_dias_mes['totales']);
		$rt[1] = ($this->arr_dias_mes['slab']);
		$rt[2] = ($this->arr_dias_mes['nlab']);

		return $rt;
	}

	function DIAS_MES_PRO(){
		$CODIGO = $this->ci->db->escape($this->CODIGO);
		$tipo   = $this->ci->datasis->dameval("SELECT tipo FROM pers WHERE codigo=${CODIGO}");
		$dias=15;
		if($tipo=='M'){
			$dias=30;
		}elseif($tipo=='S'){
			$dias=7;
		}elseif($tipo=='B'){
			$dias=14;
		}
		return $dias;
	}

	//funcion deshabilitada
	function MANDA($concepto,$valor){
		return 0;
	}

	function FMONTO($w,$rt=0){
		$CODIGO  = $this->ci->db->escape($this->CODIGO);
		$CONCEPTO= $this->ci->db->escape($this->CONCEPTO);
		$FORMULA = $this->FORMULA;

		if(strpos($FORMULA,'XMONTO')===false){
			$sql = "UPDATE prenom SET monto=${w} WHERE codigo=${CODIGO} AND concepto=${CONCEPTO}";
			$this->ci->db->simple_query($sql);
		}
		return $rt;
	}

	function SUELDO_PRO(){
		$CODIGO = $this->ci->db->escape($this->CODIGO);
		$tipo   = $this->ci->datasis->dameval("SELECT tipo FROM pers WHERE codigo=${CODIGO}");
		$hasta  = $this->fhasta;
		$dbhasta= $this->ci->db->escape($hasta);

		$fact=15;
		if($tipo=='M'){      $fact=30;
		}elseif($tipo=='S'){ $fact=7;
		}elseif($tipo=='B'){ $fact=14; }

		$pagos = $this->ci->datasis->traevalor('NOMIPAPRO','Numeros de pagos a tomar para el calculo del sueldo promedio para liquidacion, funcion SUELDO_PRO()');
		if(empty($pagos)){ $pagos = 6; }
		$mSQL = "SELECT
			AVG(aa.monto) AS v
		FROM (
			SELECT
			numero,fecha,
			SUM(a.valor) AS monto
			FROM nomina AS a
			JOIN conc   AS b ON a.concepto=b.concepto
			WHERE b.liquida='S' AND a.codigo=${CODIGO} AND b.tipo='A' AND a.fecha<=${dbhasta}
			GROUP BY numero
			ORDER BY a.fecha DESC
			LIMIT ${pagos}
		) AS aa";
		$sueldo = $this->ci->datasis->dameval($mSQL);
		$sueldo = floatval($sueldo);

		return $sueldo/$fact;
	}


	//******************************************************************
	//Aplicable a liquidacion

	function FIDEITASA($tipo='P'){
		$tipo    = strtoupper($tipo);
		$tasa    = 0;
		$dbdesde = $this->ci->db->escape($this->fhasta);
		$mSQL    = "SELECT promedio,activa,GREATEST(promedio,activa) AS mayor FROM intpresbcv WHERE fecha <= ${dbdesde} ORDER BY fecha DESC LIMIT 1";
		$rowval  = $this->ci->datasis->damerow($mSQL);
		if(!empty($rowval)){
			if($tipo=='P'){
				$tasa = $rowval['promedio'];
			}elseif($tipo=='A'){
				$tasa = $rowval['activa'];
			}elseif($tipo=='M'){
				$tasa = $rowval['mayor'];
			}
		}

		return floatval($tasa);
	}

	//Extrae el acumulado de fideicomisos
	function FIDEIACUM(){
		$dbdesde= $this->ci->db->escape($this->fdesde);
		$CODIGO = $this->ci->db->escape($this->CODIGO);
		$mSQL = "SELECT SUM(IF(tipo='A',1,-1)*monto) AS v FROM fidepers WHERE codigo=${CODIGO} AND corte<${dbdesde}";
		$acum = $this->ci->datasis->dameval($mSQL);
		$acum = floatval($acum);
		return $acum;
	}

	//Sueldo promedio mensual
	function SUELDPROM(){
		$dbdesde= $this->ci->db->escape($this->fdesde);
		$dbhasta= $this->ci->db->escape($this->fhasta);
		$CODIGO = $this->ci->db->escape($this->CODIGO);

		$tipo   = $this->ci->datasis->dameval("SELECT tipo FROM pers WHERE codigo=${CODIGO}");
		$pagos=2;
		if($tipo=='M'){      $fact=1;
		}elseif($tipo=='S'){ $fact=4;
		}elseif($tipo=='B'){ $fact=2; }

		$mSQL = "SELECT SUM(a.valor) AS monto
			FROM nomina AS a
			JOIN conc   AS b ON a.concepto=b.concepto
			WHERE b.liquida='S' AND a.codigo=${CODIGO} AND b.tipo='A' AND a.fecha<=${dbhasta}
			ORDER BY a.fecha DESC
			LIMIT ${pagos}";

		$sueldo = $this->ci->datasis->dameval($mSQL);
		$sueldo = floatval($sueldo);
		$dias   = 30;

		return $sueldo/$dias;
	}

	function DIASUTILIDAD(){
		$util=$this->ci->datasis->traevalor('DIASUTILIDAD','Dias de utilidad anual que paga la empresa');
		return floatval($util);
	}
	//Fin Aplicable a liquidacion
	//******************************************************************

}

//**********************************************************************
//
//
class Pnomina extends fnomina {

	var $MONTO = 0;
	var $SUELDO= 0;
	var $SPROME= 0;
	var $DIAS  = 0;

	var $VARI1 = 0;
	var $VARI2 = 0;
	var $VARI3 = 0;
	var $VARI4 = 0;
	var $VARI5 = 0;
	var $VARI6 = 0;

	var $DSILAB= 0;
	var $DNOLAB= 0;

	var $error=array();
	var $variables=array();


	function __constructor(){ //pnomina(){
		parent::fnomina();
	}

	//******************************************************************
	// Evalua la Formula del concepto
	//
	function evalform($formula){
		$MONTO  = $this->MONTO;
		$SUELDO = $this->SUELDO;
		$SPROME = $this->SPROME;
		$DIAS   = $this->DIAS;
		$FDESDE = $this->fdesde;
		$FHASTA = $this->fhasta;

		$VARI1  = $this->VARI1;
		$VARI2  = $this->VARI2;
		$VARI3  = $this->VARI3;
		$VARI4  = $this->VARI4;
		$VARI5  = $this->VARI5;
		$VARI6  = $this->VARI6;

		$DSILAB = $this->DSILAB;
		$DNOLAB = $this->DNOLAB;

		$INTFDESDE = preg_replace('/[^0-9]/','',$this->fdesde);
		$INTFHASTA = preg_replace('/[^0-9]/','',$this->fhasta);

		$SMINIMO = $this->ci->datasis->traevalor('SUELDOMINIMO');

		$CONTRAP = $this->ci->datasis->dameval("SELECT b.contrato  FROM prenom a JOIN pers b ON a.codigo = b.codigo GROUP BY b.contrato");
		$CONTRAA = $this->ci->datasis->dameval("SELECT contrato    FROM prenom GROUP BY contrato");
		$TASA    = $this->ci->datasis->dameval("SELECT dolarcambio FROM prenom LIMIT 1"); //GROUP BY contrato");
		$GSAL    = $this->ci->datasis->dameval("SELECT COALESCE(c.asigna,0) sala FROM prenom a JOIN pers b ON a.codigo=b.codigo LEFT JOIN gsal c ON b.gsal=c.id WHERE b.codigo=".$this->ci->db->escape($this->CODIGO)."  GROUP BY b.contrato");

		$fformula = $this->_traduce($formula);

		//die($fformula);
		//if(strpos($formula,'ADMIN')) memowrite($formula.' == >> '.$fformula, 'Formula');

		$rt = 0;
		if(stripos($fformula, 'return')===false){ //Si es una formula
			$retorna='$rt='.$fformula;
			memowrite($formula.' => '.$fformula,'prenom');

			$eval_ret = @eval($retorna);
			if($eval_ret === false){
				$rt=0;
				$this->error[]=$formula;
			}
		}else{ //Si es un script
			$rt = eval($fformula);
		}

		return $rt;
	}

	function _traduce($formula){
		$CODIGO    = $this->ci->db->escape($this->CODIGO);
		$INTFDESDE = preg_replace('/[^0-9]/','',$this->fdesde);
		
		$qq  = $this->ci->db->query("SELECT valor FROM utributa WHERE fecha<=${INTFDESDE} ORDER BY fecha DESC LIMIT 1");
		$rr  = $qq->row_array();
		$val = 1;
		if (!empty($rr))
			$val = $rr[key($rr)];

		$ut = $val;


		//Trata el caso de las funciones que retornan arreglo
		$antf='';
		if(preg_match_all('/ANTIGUEDAD\((?P<arg>[^\)]*)\)\[(?P<ind>[0-9]+)\]/',$formula, $mat)>0){
			foreach($mat[0] as $id=>$rp){
				if($rp!=$antf){
					$arg=$mat['arg'][$id];
					$ind=$mat['ind'][$id];

					$nf='$'."this->_getarray(ANTIGUEDAD(${arg}),${ind})";
					$formula=str_replace($rp,$nf,$formula);
					$antf=$rp;
				}
			}
		}
		//Finaliza el caso de las funciones que retornan arreglos

		//Transforma los IF
		$formula=str_replace('IF(','IIF(',$formula);

		$metodos=get_class_methods('fnomina');
		foreach($metodos as $metodo){
			$formula=str_replace($metodo.'(','$this->'.$metodo.'(',$formula);
		}

		$query = $this->ci->db->query("SELECT * FROM pers WHERE codigo=${CODIGO}");
		if($query->num_rows() > 0){
			$rows = $query->row_array();

			foreach($rows as $ind=>$valor){
				if($ind!='fnomina'){
					$valor=trim($valor);
					$ind='X'.strtoupper($ind);
					$formula=str_replace($ind,$valor,$formula);
				}
			}
		}

		//Extrae las variables
		if(preg_match_all("/[\s\t]*(?P<var>V[A-Z0-0]+)[\s\t]*=/i", $formula, $m)>0){
			foreach($m['var'] as $nvar){
				$this->arr_vars[$nvar]=null;
				$formula=str_replace($nvar, '$this->arr_vars[\''.$nvar.'\']',  $formula);
			}
		}

		//Fin de las variables
		$formula=str_replace('SUELDO_PROMEDIO', '$SPROME',   $formula);
		$formula=str_replace('XMONTO',          '$MONTO',    $formula);
		$formula=str_replace('XSUELDO',         'SUELDO()',  $formula);
		$formula=str_replace('XSUELDOD',        'SUELDOD()', $formula);
		$formula=str_replace('XDIAS',           '$DIAS',     $formula);
		$formula=str_replace('DIAS_TRABAJADOS', '$DIAS',     $formula);
		$formula=str_replace('SUELDO_MINIMO',   '$SMINIMO',  $formula);
		$formula=str_replace('DSILAB',          '$DSILAB',   $formula);
		$formula=str_replace('DNOLAB',          '$DNOLAB',   $formula);
		$formula=str_replace('XDOLAR',          '$TASA',     $formula);
		$formula=str_replace('GRUPO_SALARIAL',  '$GSAL',     $formula);


		$formula=str_replace('XVARI1' ,'$VARI1' ,$formula);
		$formula=str_replace('XVARI2' ,'$VARI2' ,$formula);
		$formula=str_replace('XVARI3' ,'$VARI3' ,$formula);
		$formula=str_replace('XVARI4' ,'$VARI4' ,$formula);
		$formula=str_replace('XVARI5' ,'$VARI5' ,$formula);
		$formula=str_replace('XVARI6' ,'$VARI6' ,$formula);
		$formula=str_replace('XFDESDE','$FDESDE',$formula);
		$formula=str_replace('XFHASTA','$FHASTA',$formula);
		$formula=str_replace('XINTFDESDE','$INTFDESDE',$formula);
		$formula=str_replace('XINTFHASTA','$INTFHASTA',$formula);

		$formula=str_replace('XUT',$ut,$formula);
		$formula=str_replace('VAL(','floatval(',$formula);
		$formula=str_replace('TRAEVALOR','$this->ci->datasis->traevalor',$formula);
		$formula=str_replace('XCONTRATOP','$CONTRAP',$formula);
		$formula=str_replace('XCONTRATOA','$CONTRAA',$formula);

		$formula=str_replace('.AND.','&&'   ,$formula);
		$formula=str_replace('.OR.' ,'||'   ,$formula);
		$formula=str_replace('.NOT.','!'    ,$formula);
		$formula=str_replace('.T.'  ,'true' ,$formula);
		$formula=str_replace('.F.'  ,'false',$formula);
		$formula=str_replace('RETURN','return',$formula);

		$formula=preg_replace('/[\t ]+/', ' ', $formula);
		$formula=preg_replace('/(?<=.)(\n+)/', ";\n", $formula);
		$formula.=';';

		return $formula;
	}

	//Retorna los errores durante la generacion de la nomina
	function get_error(){
		if(count($this->error)==0){
			return false;
		}else{
			$err=$this->error;
			$this->error=array();
			return $err;
		}
	}

	//******************************************************************
	//  Crea Pretab => Tabla de Prenomina Resumen
	//
	function creapretab(){
		$prenom  ='prenom';
		$pretab  ='pretab';

		$this->ci->db->query("DROP TABLE IF EXISTS  ${pretab}");
		$mSQL  = "CREATE TABLE ${pretab} (";
		$mSQL .= "	codigo   CHAR(15)      NOT NULL DEFAULT '', ";
		$mSQL .= "	frec     CHAR(1)       NULL DEFAULT NULL, ";
		$mSQL .= "	fecha    DATE          NULL DEFAULT NULL, ";
		$mSQL .= "	nombre   VARCHAR(200)  NULL DEFAULT NULL, ";
		$mSQL .= "	total    DECIMAL(17,2) NULL DEFAULT '0.00',";

		$query = $this->ci->db->query("SELECT concepto FROM ${prenom} GROUP BY concepto ");
		foreach ($query->result() as $row){
			$mSQL .= "	c".$row->concepto." DECIMAL(17,2) DEFAULT 0.00, ";
		}
		$mSQL .= "  dolarcambio DECIMAL(18,2) NOT NULL DEFAULT '1',";
		$mSQL .= "	id       INT(11)       NOT NULL AUTO_INCREMENT, ";
		$mSQL .= "	PRIMARY KEY (id), ";
		$mSQL .= "	UNIQUE INDEX codigo (codigo) ";
		$mSQL .= ") ";
		$mSQL .= "ENGINE=MyISAM; ";
		$this->ci->db->query($mSQL);

		// -- LLENA PRETAB
		$mSQL = "
		INSERT IGNORE INTO ${pretab} (codigo, frec, fecha, nombre, dolarcambio)
		SELECT a.codigo, b.tipo, a.fecha, a.nombre, dolarcambio
		FROM ${prenom} a JOIN noco b ON a.contrato=b.codigo
		GROUP BY a.codigo";
		$this->ci->db->query($mSQL);

	}

	//******************************************************************
	//  Crea Pretab => Tabla de Prenomina Resumen
	function llenapretab(){
		$prenom  ='prenom';
		$pretab  ='pretab';
		$query = $this->ci->db->query("SELECT codigo, concepto, valor FROM ${prenom}");
		if ( $query->num_rows() > 0 ) {
			foreach( $query->result() as $row){
				$mSQL = "UPDATE ${pretab} SET c".$row->concepto."=".$row->valor.', total=total+'.$row->valor.' WHERE codigo="'.$row->codigo.'"';
				$this->ci->db->query($mSQL);
			}
		}
	}

	function _getarray($arr,$ind){
		if(isset($arr[$ind])){
			return $arr[$ind];
		}else{
			return 0;
		}
	}
}
