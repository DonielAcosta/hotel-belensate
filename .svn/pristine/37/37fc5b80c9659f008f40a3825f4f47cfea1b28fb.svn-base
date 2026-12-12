<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Invtota extends Controller {
	var $mModulo = 'INVTOTA';
	var $titp    = 'TOTALES MENSUALES';
	var $tits    = 'TOTALES MENSUALES';
	var $url     = 'finanzas/invtota/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'INVTOTA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'590','titulo'=>'Resumen Totales','mensaje'=>'Resumen Totales','panel'=>'OBLIGACIONES','ejecutar'=>'finanzas/invtota','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){
		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"btraer",   "img"=>"images/engrana.png",  "alt" => "Traer data", "label"=>"Traer data"));
		$grid->wbotonadd(array("id"=>"bcalcu",   "img"=>"images/engrana.png",  "alt" => "Inicializa",   "label"=>"Inicializa"));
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
		$param['listados']    = $this->datasis->listados('INVTOTA', 'JQ');
		$param['otros']       = $this->datasis->otros('INVTOTA', 'JQ');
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
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('invtota', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'invtota', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'invtota', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('invtota', $ngrid, $this->url );

		$bodyscript .= '
		$("#btraer").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Traer compras y  ventas?</h1> ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
						$.blockUI({message: "<h1>Calculando inventario.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post("'.site_url($this->url.'traemov').'/"+id,
							function(data){
								$.unblockUI();
								alert(data);
							});
					}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un periodo</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#bcalcu").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Inicializa mes?</h1> ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
						$.post("'.site_url($this->url.'initotal').'/"+id,
							function(data){
								alert(data);
							});
					}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un periodo</h1>");
			}
		});';


		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow(          '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}


	//******************************************************************
	// Carga saldos en invtotal
	function initotal($id=0){
		$mes = $this->datasis->dameval('SELECT mes FROM invtota WHERE id=?',[$id]); 
		// Mes anterior
		$ames = $mes-1 ;
		if ( substr($ames,-2) == 0){
			$ames = substr($ames,0,4)-1;
			$ames = $ames.'12';
		}

		$inicial = $this->datasis->dameval('SELECT final FROM invtota WHERE mes='.$ames);
		$this->db->query('UPDATE invtota SET inicial=? WHERE id=?',[$inicial,$id]);

		// Trae todos los movimientos de ventas
		$mSQL = '
			SELECT SUM(monto) monto
			FROM costos 
			WHERE EXTRACT(YEAR_MONTH FROM fecha)='.$mes.' AND origen IN ("3D","3I")';
		$ventas = $this->datasis->dameval($mSQL);
		$this->db->query('UPDATE invtota SET vereal=? WHERE id=?',[$ventas,$id]);

		// Trae todos los movimientos de compras
		$mSQL = '
			SELECT SUM(monto) monto
			FROM costos 
			WHERE EXTRACT(YEAR_MONTH FROM fecha)='.$mes.' AND origen = "2C"';

		$compras = $this->datasis->dameval($mSQL);
		$this->db->query('UPDATE invtota SET compra=? WHERE id=?',[$compras,$id]);

		$this->db->query('UPDATE invtota SET venta=final-inicial-compra WHERE id=?',[$id]);

		echo 'Inicializado';

	}


	//******************************************************************
	// Traer movimiento de inventario
	function traemov($id=0){
		$mes = $this->datasis->dameval('SELECT mes FROM invtota WHERE id=?',[$id]); 

		//Si es > a 202201 se trae el saldo anterior
		if($mes<202201){
			die('No se pueden calcular antes del 01/01/2022');
		}

		//Trae nuevos
		$mSQL = '
			INSERT IGNORE INTO invrlista (mes, codigo) 
			SELECT "'.$mes.'" mes, codigo 
			FROM costos 
			WHERE EXTRACT(YEAR_MONTH FROM fecha)='.$mes.' 
			GROUP BY codigo';
		$this->db->query($mSQL);

		// Quita nulos
		$mSQL = 'UPDATE invrlista SET mretiros=0 WHERE mretiros IS NULL AND mes>='.$mes;
		$this->db->query($mSQL);
		$mSQL = 'UPDATE invrlista SET retiros=0 WHERE  retiros IS NULL AND mes>='.$mes;
		$this->db->query($mSQL);

		$mSQL = 'UPDATE invrlista SET mautos=0 WHERE mautos IS NULL AND mes>='.$mes;
		$this->db->query($mSQL);
		$mSQL = 'UPDATE invrlista SET  autos=0 WHERE  autos IS NULL AND mes>='.$mes;
		$this->db->query($mSQL);

		// Pone todo en blanco
		$mSQL = '
		UPDATE 
			invrlista 
			SET 
				entradas = 0, mentradas = 0,
				salidas  = 0, msalidas  = 0,
				retiros  = 0, mretiros  = 0,
				mautos   = 0, autos     = 0,
				mfinal   = 0, final     = 0
			WHERE mes='.$mes;
		$this->db->query($mSQL);

		// Trae todos los movimientos de ventas
		$mSQL = '
			UPDATE 
			invrlista a
			JOIN (
				SELECT codigo, SUM(monto) monto, SUM(cantidad) cana
				FROM costos 
				WHERE EXTRACT(YEAR_MONTH FROM fecha)='.$mes.' AND origen IN ("3D","3I")
				GROUP BY codigo
			) meco ON a.codigo=meco.codigo
			SET a.salidas=meco.cana, a.msalidas = meco.monto 
			WHERE a.mes='.$mes;
		$this->db->query($mSQL);

		// Trae todos los movimientos de compras
		$mSQL = '
			UPDATE 
			invrlista a
			JOIN (
				SELECT codigo, SUM(monto) monto, SUM(cantidad) cana
				FROM costos 
				WHERE EXTRACT(YEAR_MONTH FROM fecha)='.$mes.' AND origen = "2C"
				GROUP BY codigo
			) meco ON a.codigo=meco.codigo
			SET a.entradas=meco.cana, a.mentradas=meco.monto 
			WHERE a.mes='.$mes;
		$this->db->query($mSQL);

		// Trae todos los movimientos de consumo
		$mSQL = '
			UPDATE invrlista a
			JOIN (
				SELECT codigo, SUM(monto) monto, SUM(cantidad) cana
				FROM costos 
				WHERE extract(year_month FROM fecha)='.$mes.' AND origen IN ("4N","6C","5C")
				GROUP BY codigo
			) meco ON a.codigo=meco.codigo
			SET a.retiros=meco.cana, a.mretiros=meco.monto 
			WHERE a.mes='.$mes;
		//$this->db->query($mSQL);

		// Elimina los que que suman en negativo


		// Calcula ajusta
		$mSQL = '
			SELECT 
				inicial/compra fcompra, 
				inicial/venta  fventa,
				compra/venta   fcomven,
				inicial, compra, venta, final
			FROM invtota 
			WHERE mes=? 
			GROUP BY mes';
		$fact = $this->datasis->damereg($mSQL,[$mes]);

		// Elimina los que entran a negativo
		$mSQL = '
			UPDATE invrlista SET 
				salidas  = inicial  + entradas,
				msalidas = minicial + mentradas
			WHERE inicial+entradas < -1*salidas AND mes='.$mes;
		$this->db->query($mSQL);

		$this->recalfinal($mes);

		$this->quitaneg($mes);
		$this->recalfinal($mes);

		// Calcula los totales
		$mSQL = '
		SELECT sum(mentradas) mentradas, sum(msalidas) msalidas, sum(mfinal) mfinal
		FROM invrlista
		WHERE mes = '.$mes;
		$totpar = $this->datasis->damereg($mSQL);

		if ( abs($totpar['mentradas']-$fact['compra'])>100 ){
			$mSQL = '
				UPDATE invrlista 
				SET mentradas = minicial/'.$fact['fcompra'].'
				WHERE minicial>0 AND mes='.$mes;
			$this->db->query($mSQL);
		}

		$this->arresali($mes);

		$this->recalfinal($mes);
		// Proximo mes
		$this->saldoini($mes);

		$this->forza($mes);
		echo 'Proceso concluido '.$mes;
	}

	//******************************************************************
	// Calcula el listado
	function forza($mes){
		// Colocal precio promedio de sinv
		$mSQL = "
		UPDATE invrlista a
		JOIN sinv b ON a.codigo=b.codigo
		SET a.promedio=b.standard/2
		WHERE mes=${mes} ";
		$this->db->query($mSQL);

		$mSQL = "
		UPDATE invrlista 
		SET 
			minicial  = inicial*promedio, 
			mentradas = entradas*promedio,
			msalidas  = salidas*promedio,
			mautos    = autos*promedio,
			mretiros  = retiros*promedio
		WHERE mes=${mes} AND promedio>0";
		$this->db->query($mSQL);

		$mSQL = "
		UPDATE invrlista 
		SET mfinal = minicial + mentradas + msalidas + mretiros - mautos
		WHERE mes=${mes} ";
		$this->db->query($mSQL);


		$mSQL = "
		SELECT sum(minicial) ini, SUM(mentradas) com,  SUM(msalidas) ven, SUM(mfinaL) fin
		FROM invrlista 
		WHERE mes=${mes} ";
		$lista = $this->datasis->damereg($mSQL);

		$mSQL = "
		SELECT * 
		FROM invtota 
		WHERE mes=${mes} ";
		$tota = $this->datasis->damereg($mSQL);

		$ini = $tota['inicial'] / $lista['ini'];
		$com = $tota['compra']  / $lista['com'];
		$ven = $tota['venta']   / $lista['ven'];
		$fin = $tota['final']   / $lista['fin'];

		$mSQL = "
		UPDATE invrlista 
		SET 
			minicial  = minicial *${ini}, 
			mentradas = mentradas*${com},
			msalidas  = msalidas *${ven},
			mfinal    = mfinal   *${fin}
		WHERE mes=${mes} ";
		$this->db->query($mSQL);
		return;

	}
	
	//******************************************************************
	// Calcula el listado
	function calcula($id){
		return;
/*
		// Recalcula el final
		$this->recalfinal($mes);

		$i=0;
		while ( $i<2){
			$i++;
			// Totaliza
			$mSQL = '
			SELECT 
				b.inicial, b.compra, b.venta, b.final, 
				SUM(a.minicial) minicial, 
				SUM(mentradas)  mcompra, 
				SUM(msalidas+mretiros+mautos) mventa,
				SUM(a.mfinal)   mfinal
			FROM invrlista a
			JOIN invtota b ON a.mes=b.mes
			WHERE a.mes=? 
			GROUP BY a.mes';
			$totales = $this->datasis->damereg($mSQL,[$mes]);

			if ($i==1){
				// Recalcula en monto inicial por prevencion
				$mSQL = '
				UPDATE invrlista SET minicial = minicial*?/? WHERE mes=?';
				$this->db->query($mSQL,[$totales['inicial'],$totales['minicial'],$mes]);
			}

			// Recalcula Compras
			$factor = $totales['compra']/$totales['mcompra'];
			$mSQL = '
			UPDATE invrlista SET mentradas=mentradas*? WHERE mes=?';
			$this->db->query($mSQL,[$factor,$mes]);

			// Recalcula Ventas
			$factor = $totales['venta']/$totales['mventa'];
			$mSQL = '
			UPDATE invrlista SET msalidas=msalidas*? WHERE mes=?';
			$this->db->query($mSQL,[$factor,$mes]);
			$mSQL = '
			UPDATE invrlista SET mretiros=mretiros*? WHERE mes=?';
			$this->db->query($mSQL,[$factor,$mes]);

			// Recalcula final
			$factor = $totales['final']/$totales['mfinal'];
			$mSQL = '
			UPDATE invrlista SET mfinal=mfinal*? WHERE mes=?';
			$this->db->query($mSQL,[$factor,$mes]);
		}
		$mSQL = '
		UPDATE invrlista 
		SET
			final    = inicial +   entradas +  salidas +  retiros -  autos,
			msalidas = mfinal - minicial - mentradas - mretiros + mautos 
		WHERE mes=? ';
		//$this->db->query($mSQL,[$mes]);

		$this->recalfinal($mes);


		echo 'calculo concuido';
*/
	}

	//******************************************************************
	// Arregla os negativos
	function saldoini($mes){
		// Mes siguiente
		$pmes = $mes+1 ;
		if ( substr($pmes,-2) == 13){
			$pmes = substr($pmes,0,4)+1;
			$pmes = $pmes.'01';
		}

		// Crea los codigos que no estan para el es proximo
		$mSQL = '
		INSERT IGNORE INTO invrlista  (mes,  codigo, descrip)
		SELECT ? mes, codigo, descrip 
		FROM invrlista 
		WHERE mes = ?';
		$this->db->query($mSQL,[$pmes,$mes]);

		// Coloca saldos iniciales del proxima mes
		$mSQL = '
		UPDATE invrlista SET inicial=0, minicial=0 WHERE mes=?';
		$this->db->query($mSQL,[$pmes]);

		$mSQL = '
		UPDATE invrlista a
		JOIN  invrlista  b ON  a.codigo = b.codigo
		SET b.inicial=a.final, b.minicial=a.mfinal, b.promedio=a.promedio
		WHERE a.mes=? AND b.mes=?';
		$this->db->query($mSQL,[$mes,$pmes]);
	}


	//******************************************************************
	// Arregla os negativos
	function quitaneg($mes){
		// Arregla los negativos
		$enrev='XZYTT020897';
		$mSQL  = 'SELECT codigo FROM invrlista WHERE  mes='.$mes;
		$inve = $this->db->query($mSQL);
		if($inve->num_rows() > 0){
			foreach ($inve->result() as $row){
				$regi = $this->datasis->damereg('SELECT * FROM invrlista WHERE codigo=? AND mes='.$mes,[$row->codigo]);
				// si entra lo que sale
				if(($regi['inicial']+$regi['entradas']+$regi['salidas']+$regi['retiros']) == 0){
					$msalidas = -($regi['minicial']+$regi['mentradas']);
					$mSQL     = 'UPDATE invrlista SET msalidas='.$msalidas.', final=0, mfinal=0 WHERE mes=? AND codigo=?';
					$this->db->query($mSQL,[$mes,$row->codigo]);
					continue;
				}
				
				$prome  = $regi['promedio'];
				$promec = $prome;
				if (($regi['inicial']+$regi['entradas'])>0)
					$promec =  ($regi['minicial']+$regi['mentradas'])/($regi['inicial']+$regi['entradas']);
				if($prome==0) $prome = $promec;
				if(empty($prome)) $prome=$prome;

				if($row->codigo==$enrev){ print_r($regi); die('0000');}

				if ($regi['final'] == 0){
					if (($regi['inicial']+$regi['entradas']) == 0){
						if ($regi['inicial'] <> 0)
							if ($prome<=0)
								$prome = $this->datasis->dameval('SELECT promedio FROM costos WHERE codigo=? AND fecha<=LAST_DAY('.$mes.') ORDER BY fecha LIMIT 1',[$row->codigo]);
					} else {
						$prome = ($regi['minicial']+$regi['mentradas'])/($regi['inicial']+$regi['entradas']);
					}
					$mSQL = '
					UPDATE invrlista SET 
						msalidas = salidas*'.$prome.', 
						mretiros = retiros*'.$prome.', 
						mautos   = autos*'.$prome.', 
						mfinal   = final*'.$prome.'
					WHERE mes=? AND codigo=?';
//if($row->codigo==$enrev){ die('111'); }
					if (!empty($prome))
					$this->db->query($mSQL,[$mes,$row->codigo]);

				// Si es menor que 0
				} else if ($regi['final'] < 0){
					//Disminuye las ventas
					$final = abs($regi['final']);
					$mSQL = '
					UPDATE invrlista 
					SET 
						salidas   = salidas+'.$final.', 
						msalidas  = (salidas+'.$final.')*promedio,
						final     = 0, 
						mfinal    = 0 
					WHERE mes=? AND codigo=?';
//					$this->db->query($mSQL,[ $mes, $row->codigo ]);
					$msalidas = $regi['salidas']*$promec;
					$mSQL = 'UPDATE invrlista SET msalidas='.$msalidas.' WHERE mes=? AND codigo=?';
//if($row->codigo==$enrev){ die('222'); }
					$this->db->query($mSQL,[$mes,$row->codigo]);

	
				} else if($regi['mfinal']<0 && $regi['final']>=0){
					//Disminuye las ventas
					$mfinal = $regi['final']*$prome;
					if ($mfinal-$regi['minicial']-$regi['mentradas']>0){
						//$mfinal = $regi['final']*($regi['minicial']-$regi['mentradas'])/($regi['inicial']-$regi['entradas']);
						$msalidas = $regi['salidas']*$promec;
						$mSQL     = 'UPDATE invrlista SET msalidas='.$msalidas.' WHERE mes=? AND codigo=?';
						$this->db->query($mSQL,[$mes,$row->codigo]);
//if($row->codigo==$enrev){ die('333');}
						
					}
					if ($mfinal>0){
						$msalidas = $mfinal-$regi['minicial']-$regi['mentradas']-$regi['mretiros']+$regi['mautos'];
						if ($msalidas<0){
							$final = $regi['minicial']+$regi['mentradas']-$msalidas+$regi['mretiros']-$regi['mautos'];
							if ($final>0){
								$mSQL = 'UPDATE invrlista SET msalidas='.$msalidas.' WHERE mes=? AND codigo=?';
								$this->db->query($mSQL,[$mes,$row->codigo]);
							}else{
								$msalidas = $regi['salidas']*$promec;
								$mSQL = 'UPDATE invrlista SET msalidas='.$msalidas.' WHERE mes=? AND codigo=?';
								$this->db->query($mSQL,[$mes,$row->codigo]);
							}
//if($row->codigo==$enrev){ die($mfinal.'  444-1'); }
						} else {
							$msalidas = $regi['salidas']*$promec;
							$mSQL = 'UPDATE invrlista SET msalidas='.$msalidas.' WHERE mes=? AND codigo=?';
							$this->db->query($mSQL,[$mes,$row->codigo]);
//if($row->codigo==$enrev){ die('444-3'); }
						}
//if($row->codigo==$enrev){ die('444'); }
					}
//if($row->codigo==$enrev){ print_r($regi);die('555'); }

//                              msalidas= -2665.54     final=-704.19    - 601.346 - 1360.00 - 0.00 + 0.00 Prorm=17.580
				}

			}
			$this->recalfinal($mes);
		}
	}

	//******************************************************************
	// Arregla salidas
	function arresali($mes){
		$montoo = $this->datasis->dameval('SELECT venta FROM invtota WHERE mes='.$mes);
		$si = true;
		$i  = 0; 
		while( $si ){
			$montoa = $this->datasis->dameval('SELECT SUM(msalidas) sali FROM invrlista WHERE mes='.$mes);
			$factor = $montoo/$montoa;
			$mSQL = '
				SELECT *  
				FROM invrlista 
				WHERE mes=? AND salidas < 0
				ORDER BY mfinal DESC
			';
			$query = $this->db->query($mSQL,[$mes]);
			if($query->num_rows() > 0){
				foreach ($query->result() as $row){
					//Calcula el aumento
					//if($row->codigo == '120012') {var_dump($row);die();}
					$salida = $row->msalidas*$factor;
					$mfinal = $row->minicial + $row->mentradas + $salida;
					if ($mfinal>0){
						$this->db->query('UPDATE invrlista SET msalidas='.$salida.' WHERE codigo=? AND mes='.$mes,[$row->codigo]);
						//die('UPDATE invrlista SET msalidas='.$salida.' WHERE codigo=? AND mes='.$mes.'  codigo'.$row->msalidas);
					}
				}
				$this->recalfinal($mes);
			}
			$i++;
			$this->quitaneg($mes);
			if ($i>20) break;
		}
	}
	
	
	//******************************************************************
	// Recalcula saldo final
	function recalfinal($mes){
		$mSQL = '
		UPDATE invrlista 
		SET
			final  = inicial +   entradas +  salidas +  retiros -  autos,
			mfinal = minicial + mentradas + msalidas + mretiros - mautos
		WHERE mes=? ';
		$this->db->query($mSQL,[$mes]);
		
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('mes');
		$grid->label('Mes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));


		$grid->addField('inicial');
		$grid->label('Inicial');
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


		$grid->addField('compra');
		$grid->label('Compra');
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


		$grid->addField('venta');
		$grid->label('Venta');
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

		$grid->addField('final');
		$grid->label('Final');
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

		$grid->addField('vereal');
		$grid->label('Vereal');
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

		$grid->addField('factor');
		$grid->label('Factor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 5 }'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'         => "true",
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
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

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('INVTOTA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('INVTOTA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('INVTOTA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('INVTOTA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: invtotaadd, editfunc: invtotaedit, delfunc: invtotadel, viewfunc: invtotashow");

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
		$mWHERE = $grid->geneTopWhere('invtota');

		$response   = $grid->getData('invtota', array(array()), array(), false, $mWHERE, 'mes', 'DESC' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM invtota WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('invtota', $data);
					echo "Registro Agregado";

					logusu('INVTOTA',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM invtota WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM invtota WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE invtota SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("invtota", $data);
				logusu('INVTOTA',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('invtota', $data);
				logusu('INVTOTA',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM invtota WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM invtota WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM invtota WHERE id=$id ");
				logusu('INVTOTA',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'invtota');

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

		$edit->mes = new inputField('Mes','mes');
		$edit->mes->rule='';
		$edit->mes->size =8;
		$edit->mes->maxlength =6;
		//$edit->mes->readonly = true;

		$edit->inicial = new inputField('Inicial','inicial');
		$edit->inicial->rule='numeric';
		$edit->inicial->css_class='inputnum';
		$edit->inicial->size =22;
		$edit->inicial->maxlength =20;
		//$edit->inicial->readonly = true;

		$edit->compra = new inputField('Compra','compra');
		$edit->compra->rule='numeric';
		$edit->compra->css_class='inputnum';
		$edit->compra->size =22;
		$edit->compra->maxlength =20;
		//$edit->compra->readonly = true;

		$edit->venta = new inputField('Venta','venta');
		$edit->venta->rule      = 'numeric';
		$edit->venta->css_class = 'inputnum';
		$edit->venta->size      = 22;
		$edit->venta->maxlength = 20;
		$edit->venta->readonly  = true;

		$edit->vereal = new inputField('Vereal','vereal');
		$edit->vereal->rule      = 'numeric';
		$edit->vereal->css_class = 'inputnum';
		$edit->vereal->size      = 22;
		$edit->vereal->maxlength = 20;
		$edit->vereal->readonly  = true;

		$edit->final = new inputField('Final','final');
		$edit->final->rule      = 'numeric';
		$edit->final->css_class = 'inputnum';
		$edit->final->size      = 22;
		$edit->final->maxlength = 20;

		$edit->factor = new inputField('Factor','factor');
		$edit->factor->rule      = 'numeric';
		$edit->factor->css_class = 'inputnum';
		$edit->factor->size      = 22;
		$edit->factor->maxlength = 20;
		$edit->factor->readonly  = true;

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
			//$data['content']  =  $this->load->view('view_invtota', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		// Calcula la ventas
		$venta = $do->get('final')-$do->get('inicial')-$do->get('compra');
		$do->set('venta',$venta);
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		// Calcula la ventas
		$venta = $do->get('final')-$do->get('inicial')-$do->get('compra');
		$do->set('venta',$venta);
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

	function instalar(){
		if (!$this->db->table_exists('invtota')) {
			$mSQL="
			CREATE TABLE invtota (
			   mes      varchar(6)    DEFAULT NULL,
			   inicial  decimal(20,2) NOT NULL DEFAULT 0.00,
			   compra   decimal(40,2) DEFAULT NULL,
			   venta    decimal(41,2) DEFAULT NULL,
			   vereal   decimal(40,2) DEFAULT NULL,
			   factor   decimal(47,6) DEFAULT NULL,
			   final    decimal(41,2) DEFAULT NULL,
			   id       int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  UNIQUE KEY mes (mes)
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('invtota');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
