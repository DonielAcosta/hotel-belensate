<?php
class Siva extends Controller {
	var $mModulo='SIVA';
	var $titp='Obligaciones de IVA';
	var $tits='Obligaciones de IVA';
	var $url ='finanzas/siva/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SIVA', $ventana=0 );
	}

	function index(){
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->db->query("UPDATE tmenus SET proteo='cargaiva' WHERE modulo='SIVAOTR' AND ejecutar LIKE 'CARGAIVA()%'");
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
		$grid->wbotonadd(array('id'=>'a1',   'img'=>'images/engrana.png',  'alt' => 'Formato PDF', 'label'=>'Imprimir Copia'));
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
		$param['listados']    = $this->datasis->listados('SIVA', 'JQ');
		$param['otros']       = $this->datasis->otros('SIVA', 'JQ');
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

		$bodyscript .= '
		$("#a1").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				window.open(\''.base_url().'formatos/ver/SIVA/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
		});';

		$anos = $this->datasis->llenaopsel( $this->datasis->aano(8), false, 'manos');
		$anos = str_replace('"',"'",$anos);

		$meses = $this->datasis->llenaopsel( $this->datasis->ames(), false, 'mmeses');
		$meses = str_replace('"',"'",$meses);

		$asema = '';
		$dpost = '{ ano: f.manos, mes: f.mmeses';
		$epost = '{ ventas: f1.ventas, compras: f1.compras, ano : $("#manos").val(), mes : $("#mmeses").val(), prorrata : f1.prorrata';
		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		if($contribu=='ESPECIAL'){
			$fsema  = $this->datasis->llenaopsel(array(''=>'Todo el mes'), false, 'msema');
			$asema  = '<tr><td>Semana: </td><td>'.str_replace('"',"'",$fsema).'</td></tr>';
			$dpost .= ', sem: f.msema';
			$epost .= ', sem: $("#msema").val()';

			$link2 = site_url('finanzas/libros/getsemanas');
			$bodyscript .= 'function getsem(){
				ano = $("select[name=\'manos\']").val();
				mes = $("select[name=\'mmeses\']").val();
				$.post("'.$link2.'",{ "ano": ano, "mes": mes },
					function(data){
						$("select[name=\'msema\']").html(data);
				});
			}';

		}else{
			$bodyscript .= 'function getsem(){ }';
		}
		$dpost .= '}';
		$epost .= '}';


		$bodyscript .= '
		function cargaiva(){
			var mgene = {
			state0: {
				html: "<h1>Generar Pasivos del per&iacute;odo</h1><br/><table align=\"center\"><tr><td>Año: </td><td>'.$anos.'</td></tr><tr><td>Mes: </td><td>'.$meses.'</td></tr>'.$asema.'</table>",
				buttons: { Cancelar: 0, Continuar: 1 },
				focus: 1,
				submit:function(e,v,m,f){
					if(v == 1){
						e.preventDefault();
						$.ajax({
							url: "'.site_url($this->url).'/traesaldos",
							global: false,
							type: "POST",
							data: '.$dpost.',
							dataType: "text",
							async: false,
							success: function(r,s,x){
								var json = JSON.parse(r);
								$("#ventas").val(json.ventas);
								$("#compras").val(json.compras);
								$.prompt.goToState("state1");
								$("#infodis").text($("select[name=\'mmeses\'] option:selected").text()+" "+$("select[name=\'manos\']").val()+" ("+$("select[name=\'msema\'] option:selected").text()+")");
							},
							error: function(h,t,e) { alert("Error.. ",e) }
						});

						return false;
					}else if(v == 2){
						$.post(\''.site_url('ventas/scli/reveracti').'\');
					}
				}
			},
			state1: {
				html:"<h1 style=\'font-size:1.2em\'>Monto de IVA para <span id=\'infodis\'></span></h1><br/><center><table><tr><td>Ventas: </td><td><input class=\'inputnum\' type=\'text\' id=\'ventas\' name=\'ventas\' value=\'0.00\' maxlengh=\'10\' size=\'10\' autocomplete=\'off\'></td></tr><tr><td>Compras: </td><td><input class=\'inputnum\' type=\'text\' id=\'compras\' name=\'compras\' value=\'0.00\' maxlengh=\'10\' size=\'10\' autocomplete=\'off\'></td></tr><tr><td>Prorrata: </td><td><input class=\'inputnum\' type=\'text\' id=\'prorrata\' name=\'prorrata\' value=\'0.00\' maxlengh=\'10\' size=\'10\' autocomplete=\'off\'></td></tr></table></center>",
				buttons: { Volver: -1, Guardar: 2, Salir: 0 },
				focus: 1,
				submit:function(e1,v1,m1,f1){
					e1.preventDefault();
					if(v1==0){
						$.prompt.close();
					}else if(v1==-1){
						$.prompt.goToState("state0");
					}else if(v1==2){
						$.ajax({
							url: "'.site_url($this->url).'/cargames",
							global: false,
							type: "POST",
							data: '.$epost.',
							dataType: "json",
							async: false,
							success: function(r1,s1,x1){
								$.prompt.goToState("state2");
								$("#resp").text(r1.msj);
							},
							error: function(h,t,e) { alert("Error.. ",e1) }
						});
					}
				}
			},
			state2: {
				html:"<span id=\'resp\'></span>",
				buttons: { Salir: 0 },
				submit:function(e1,v1,m1,f1){
					$.prompt.close();
				}
			}};

			$.prompt(mgene,{loaded: function (e){
				$("#manos").change( function (ev){ getsem(); });
				$("#mmeses").change(function (ev){ getsem(); });
				$("#ventas").numeric(".");
				$("#compras").numeric(".");
				getsem();
			}});
		};';

		$bodyscript .= $this->jqdatagrid->bsshow('siva', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'siva', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'siva', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('siva', $ngrid, $this->url );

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
	// Carga IVA
	function traesaldos(){
		$ano = $this->input->post('ano');
		$mes = $this->input->post('mes');
		$sem = $this->input->post('sem');

		if($ano!==false && $mes!==false){
			$dbfechal = $this->db->escape($ano.$mes.'01');
			if(!empty($sem)){
				$dbsem = $this->db->escape($sem);
				$fese  = $this->datasis->dameval("SELECT fecha FROM semanas WHERE id=${dbsem}");
				if(!empty($fese)){
					$dbfechal = $this->db->escape($fese);
				}
			}

			$mSQL = "SELECT
				SUM(impuesto*IF(tipo IN ('NC','DE'),-1,1)*(libro='V')) AS ventas,
				SUM(impuesto*IF(tipo IN ('NC','DE'),-1,1)*(libro='C')) AS compras,
				0 AS prorrata
			FROM siva
			WHERE fechal=${dbfechal} AND tipo != 'RI'
			GROUP BY fechal";

			$mREG = $this->datasis->damerow($mSQL);
			if(empty($mREG)) $mREG = array('ventas'=>'0.00','compras'=>'0.00','prorrata'=>'0.00');

			$rs = json_encode($mREG);
			echo $rs;
		}
	}

	//******************************************************************
	// Carga Mes
	function cargames(){
		header('Content-Type: application/json');

		$rt = array('status'=>'B','msj'=>'');
		$ano      = $this->input->post('ano');
		$mes      = $this->input->post('mes');
		$sem      = $this->input->post('sem');
		$ventas   = floatval($this->input->post('ventas'));
		$compras  = floatval($this->input->post('compras'));
		$prorrata = floatval($this->input->post('prorrata'));
		$prorra   = $prorrata;

		if(!($ano>=1900 && $ano<=date('Y'))){
			$rt['msj'] = "Año no valido (${ano})";
			echo json_encode($rt);
			return false;
		}

		if($ventas<0 || $compras<0 || $prorrata<0){
			$rt['msj'] = "Montos de compras,ventas o prorrata no validos (${ventas} - ${compras} - ${prorrata})";
			echo json_encode($rt);
			return false;
		}

		if($compras==0) $prorrata=0;

		if($prorrata>$compras){
			$rt['msj'] = "El monto de prorrata no puede mayor al monto de compras (Prorrata: ${prorrata}, Compras: ${compras})";
			echo json_encode($rt);
			return false;
		}

		if(preg_match('/^(0[1-9])|(1[0-2])$/', $mes)==0){
			$rt['msj'] = "Mes no valido (${mes})";
			echo json_encode($rt);
			return false;
		}

		$estampa  = date('Ymd');
		$hora     = date('H:i:s');
		$usr      = $this->secu->usuario();

		$d = new DateTime($ano.'-'.$mes.'-01');
		$finic = $d->format('Y-m-d');
		$fecha = $d->format('Y-m-t');
		if(!empty($sem)){
			$dbsem = $this->db->escape($sem);
			$fese  = $this->datasis->damerow("SELECT fecha, fin FROM semanas WHERE id=${dbsem}");
			if(!empty($fese)){
				$fecha = $fese['fin'];
				$finic = $fese['fecha'];
			}
		}
		$basenom = substr($ano,-2).$mes.substr($fecha,-2);
		$numero  = 'IA'.$basenom;
		$pnumero = 'PR'.$basenom;
		$hfecha  = dbdate_to_human($fecha);
		$dbfecha = $this->db->escape($fecha);

		//Reversa la venta (Si existe)
		$existe = intval($this->datasis->dameval("SELECT COUNT(*) AS c FROM sprm WHERE cod_prv='IVA' AND tipo_doc='ND' AND numero='${numero}' AND num_ref <> '${numero}'"));
		if($existe>0){
			$mSQL = "SELECT COUNT(*) AS c FROM sprm AS a
				JOIN itppro AS b ON  a.cod_prv=b.cod_prv AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero
				WHERE a.cod_prv='IVA' AND a.tipo_doc='ND' AND a.numero='${numero}' AND a.transac<>b.transac";
			$puede = intval($this->datasis->dameval($mSQL));

			$mSQL = "SELECT COUNT(*) AS c FROM sprm AS a
				JOIN itppro AS b ON  a.cod_prv=b.cod_prv AND a.tipo_doc=b.tipoppro AND a.numero=b.numppro
				WHERE a.cod_prv='IVA' AND a.tipo_doc='NC' AND a.numero='${numero}' AND a.transac<>b.transac";
			$puede = $puede + intval($this->datasis->dameval($mSQL));
			if($puede>0){
				$rt['msj'] = "No puede realizar nuevamente la carga de iva por que ya existe una previamente cargada y pagada (${numero}).";
				echo json_encode($rt);
				return false;
			}

			$mSQL = "DELETE FROM sprm WHERE cod_prv='IVA' AND tipo_doc='ND' AND numero='${numero}'";
			$this->db->simple_query($mSQL);
		}

		//Reversa la compra (Si existe)
		$rtransac='';
		$existe = intval($this->datasis->dameval("SELECT COUNT(*) AS c FROM sprm WHERE cod_prv='IVA' AND tipo_doc='NC' AND numero='${numero}' AND fecha=${dbfecha}"));
		if($existe>0){
			$ar_ids= array();
			$rtransac = $this->datasis->dameval("SELECT transac FROM sprm WHERE cod_prv='IVA' AND tipo_doc='NC' AND numero='${numero}' AND fecha=${dbfecha}");
			$mSQL  = "SELECT id,tipo_doc,numero,numppro,tipoppro,monto,abono,cod_prv,fecha,reteiva FROM itppro WHERE cod_prv='IVA' AND transac='${rtransac}'";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$ar_ids[]   = $row->id;
				$it_tipo_doc= $this->db->escape($row->tipoppro);
				$it_cod_prv = $this->db->escape($row->cod_prv);
				$it_numero  = $this->db->escape($row->numppro);
				$it_abono   = floatval($row->abono);

				$mSQL="UPDATE sprm SET abonos=abonos-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_prv=${it_cod_prv}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sprm'); }
			}

			$mSQL = "DELETE FROM sprm WHERE cod_prv='IVA' AND tipo_doc='NC' AND numero='${numero}' AND fecha=${dbfecha}";
			$this->db->simple_query($mSQL);

			if(count($ar_ids)>0){
				$li_ids= implode(',',$ar_ids);
				$mSQL = "DELETE FROM itppro WHERE id IN (${li_ids})";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sprm'); }
			}
		}

		//Reversa la prorrata (Si existe)
		$dbrtransac = $this->db->escape($rtransac);
		$existe = intval($this->datasis->dameval("SELECT COUNT(*) AS c FROM gser WHERE proveed='IVA' AND tipo_doc='ND' AND numero='${pnumero}' AND fecha=${dbfecha} AND transac=${dbrtransac}"));
		if($existe>0){
			$mSQL = "DELETE FROM gser WHERE proveed='IVA'   AND tipo_doc='ND' AND numero='${pnumero}' AND fecha=${dbfecha} AND transac=${dbrtransac}";
			$this->db->simple_query($mSQL);
			$mSQL = "DELETE FROM gitser WHERE proveed='IVA' AND tipo_doc='ND' AND numero='${pnumero}' AND fecha=${dbfecha} AND transac=${dbrtransac}";
			$this->db->simple_query($mSQL);
			$mSQL = "DELETE FROM sprm WHERE cod_prv='IVA'   AND tipo_doc='ND' AND numero='${pnumero}' AND fecha=${dbfecha} AND transac=${dbrtransac}";
			$this->db->simple_query($mSQL);
		}
		//Fin de los reversos

		$mtransac = $this->datasis->prox_sql('ntransa',$this->datasis->long);

		//Venta
		$ndsaldo = $ndid = 0;
		if($ventas>0){
			//$ndsaldo = ($ventas>$compras)? $compras : $ventas;
			$ndsaldo= $ventas;
			$aLISTA = array('transac' => $mtransac, 'estampa' => $estampa, 'usuario' => $usr, 'hora' => $hora);
			$aLISTA['cod_prv']  = 'IVA';
			$aLISTA['nombre']   = 'IMPUESTO AL VALOR AGREGADO';
			$aLISTA['tipo_doc'] = 'ND';
			$aLISTA['numero']   = $numero;
			$aLISTA['fecha']    = $fecha;
			$aLISTA['monto']    = $ventas;
			$aLISTA['impuesto'] = 0;
			$aLISTA['vence']    = $fecha;
			$aLISTA['abonos']   = 0;
			$aLISTA['tipo_ref'] = '';
			$aLISTA['num_ref']  = '';
			$aLISTA['observa1'] = 'DEBITOS FISCALES AL '.$hfecha;
			$aLISTA['observa2'] = '';

			$this->db->insert('sprm',$aLISTA);
			$ndid=$this->db->insert_id();
		}

		// Compra
		$mSALDO = 0;
		if($compras>0){
			//$ncsaldo= ($compras>$ventas)? $ventas: $compras;
			$aLISTA = array('transac' => $mtransac, 'estampa' => $estampa, 'usuario' => $usr, 'hora' => $hora);
			$aLISTA['cod_prv']  = 'IVA';
			$aLISTA['nombre']   = 'IMPUESTO AL VALOR AGREGADO';
			$aLISTA['tipo_doc'] = 'NC';
			$aLISTA['numero']   = $numero;
			$aLISTA['fecha']    = $fecha;
			$aLISTA['monto']    = $compras;
			$aLISTA['impuesto'] = 0;
			$aLISTA['vence']    = $fecha;
			$aLISTA['abonos']   = 0;
			$aLISTA['tipo_ref'] = '';
			$aLISTA['num_ref']  = '';
			$aLISTA['observa1'] = 'CREDITOS FISCALES AL '.$hfecha;
			$aLISTA['observa2'] =  '';

			$this->db->insert('sprm',$aLISTA);

			if($prorrata>0){
				$data=array('transac' => $mtransac, 'estampa' => $estampa, 'usuario' => $usr, 'hora' => $hora);
				$data['fecha']    = $fecha;
				$data['vence']    = $fecha;
				$data['numero']   = $data['serie'] = $pnumero;
				$data['proveed']  = 'IVA';
				$data['nombre']   = 'IMPUESTO AL VALOR AGREGADO';
				$data['credito']  = $data['totbruto'] = $data['totneto']  = $data['totpre']   = $prorrata;
				$data['totiva']   = $data['reten']    = $data['monto1']   = $data['anticipo'] = 0;
				$data['codb1']    = $data['tipo1']    = $data['cheque1']  = $data['orden']    = '';
				$data['tipo_doc'] = 'ND';
				$this->db->insert('gser', $data);


				$mgascod = $this->datasis->traevalor('PRORRATAMGAS','Detalle del gasto asociado a la prorrata (TXIVA)');
				if(empty($mgascod)) $mgascod = 'TXIVA';
				$data=array('transac' => $mtransac, 'estampa' => $estampa, 'usuario' => $usr, 'hora' => $hora);
				$data['fecha']    = $fecha;
				$data['numero']   = $pnumero;
				$data['proveed']  = 'IVA';
				$data['codigo']   = $mgascod;
				$data['descrip']  = 'Prorrata periodo '.$hfecha;
				$data['precio']   = $data['importe']  = $prorrata;
				$data['iva']      = 0;
				$data['departa']  = $data['sucursal'] = '';
				$this->db->insert('gitser', $data);

				$data=array('transac' => $mtransac, 'estampa' => $estampa, 'usuario' => $usr, 'hora' => $hora);
				$data['cod_prv']  = 'IVA';
				$data['nombre']   = 'IMPUESTO AL VALOR AGREGADO';
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $pnumero;
				$data['fecha']    = $fecha;
				$data['vence']    = $fecha;
				$data['monto']    = $prorrata;
				$data['impuesto'] = $data['abonos']   = 0;
				$data['tipo_ref'] = 'ND';
				$data['num_ref']  = $numero;
				$data['observa1'] = 'Prorrata periodo '.$hfecha;
				$this->db->insert('sprm',$data);
				$pdid=$this->db->insert_id();

				$abonado= $abonar=0;
				$itdata = array('transac'=>$mtransac, 'estampa'=>$estampa, 'usuario'=>$usr, 'hora'=>$hora, 'cod_prv'=>'IVA', 'tipo_doc'=>'ND', 'numero'=>$pnumero, 'fecha'=>$fecha, 'monto'=>$prorra);
				$itdata['preten']  = $itdata['creten']=$itdata['breten']='';
				$itdata['reteiva'] = $itdata['ppago']=$itdata['reten']=$itdata['cambio']=$itdata['mora']=0;
				$mSQL  = "SELECT tipo_doc, monto, numero, fecha, monto-abonos AS saldo,id FROM sprm WHERE cod_prv='IVA' AND tipo_doc IN ('NC') AND monto>abonos AND fecha<=${dbfecha} ORDER BY fecha";
				$query = $this->db->query($mSQL);
				foreach($query->result() as $mC){
					if(round($prorrata,2)<=0) break;
					$rid     = intval($mC->id);
					$mMONTO  = floatval($mC->saldo);
					$abonar  = ($prorrata>$mMONTO)? $mMONTO : $prorrata;
					$prorrata= $prorrata-$abonar;
					$abonado+= $abonar;

					$itdata['abono']   = $abonar;
					$itdata['numppro'] = $mC->numero;
					$itdata['tipoppro']= $mC->tipo_doc;
					$mSQL = $this->db->insert_string('itppro', $itdata);
					$ban  = $this->db->simple_query($mSQL);

					$mSQL = "UPDATE sprm SET abonos=abonos+${abonar} WHERE id=${rid}";
					$this->db->simple_query($mSQL);
				}
				if($abonado>0){
					$mSQL = "UPDATE sprm SET abonos=abonos+${abonado} WHERE id=${pdid}";
					$this->db->simple_query($mSQL);
				}
			}
		}

		if($ndsaldo>0){
			$abonado= $abonar = 0;
			$itdata = array('transac'=>$mtransac, 'estampa'=>$estampa, 'usuario'=>$usr, 'hora'=>$hora, 'cod_prv'=>'IVA', 'tipo_doc'=>'ND', 'numero'=>$numero, 'fecha'=>$fecha, 'monto'=>$ventas);
			$itdata['preten']  = $itdata['creten']=$itdata['breten']='';
			$itdata['reteiva'] = $itdata['ppago']=$itdata['reten']=$itdata['cambio']=$itdata['mora']=0;
			$mSQL  = "SELECT tipo_doc, monto, numero, fecha, monto-abonos AS saldo,id FROM sprm WHERE cod_prv='IVA' AND tipo_doc IN ('NC') AND monto>abonos AND fecha<=${dbfecha} ORDER BY fecha";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $mC){
				if(round($ndsaldo,2)<=0) break;
				$rid    = intval($mC->id);
				$mMONTO = floatval($mC->saldo);
				$abonar = ($ndsaldo>$mMONTO)? $mMONTO : $ndsaldo;
				$ndsaldo= $ndsaldo-$abonar;
				$abonado+=$abonar;

				$itdata['abono']   = $abonar;
				$itdata['numppro'] = $mC->numero;
				$itdata['tipoppro']= $mC->tipo_doc;
				$mSQL = $this->db->insert_string('itppro', $itdata);
				$ban  = $this->db->simple_query($mSQL);

				$mSQL = "UPDATE sprm SET abonos=abonos+${abonar} WHERE id=${rid}";
				$this->db->simple_query($mSQL);
			}
			if($abonado>0){
				$mSQL = "UPDATE sprm SET abonos=abonos+${abonado} WHERE id=${ndid}";
				$this->db->simple_query($mSQL);
			}
		}

		logusu('siva', "Genero pasivo impuesto ${finic} -> ${fecha}, Venta: ${ventas}, Compra: ${compras}, Prorrata: ${prorra}, Numero: ${numero}, Saldo: ${mSALDO}, Transac: ${mtransac}");

		$rt['status'] = 'A';
		$rt['msj']    = 'Carga realizada, Venta: '.nformat($ventas).', Compra: '.nformat($compras).', Prorrata: '.nformat($prorra);
		echo json_encode($rt);
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('libro');
		$grid->label('Libro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('fuente');
		$grid->label('Fuente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('sucursal');
		$grid->label('Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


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


		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('numhasta');
		$grid->label('Numhasta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('nfiscal');
		$grid->label('Nfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('nhfiscal');
		$grid->label('Nhfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('referen');
		$grid->label('Referen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('planilla');
		$grid->label('Planilla');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('clipro');
		$grid->label('Clipro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 80 }',
		));


		$grid->addField('contribu');
		$grid->label('Contribu');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('rif');
		$grid->label('Rif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 14 }',
		));


		$grid->addField('registro');
		$grid->label('Registro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('nacional');
		$grid->label('Nacional');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));


		$grid->addField('exento');
		$grid->label('Exento');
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


		$grid->addField('general');
		$grid->label('General');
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


		$grid->addField('geneimpu');
		$grid->label('Geneimpu');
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


		$grid->addField('adicional');
		$grid->label('Adicional');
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


		$grid->addField('adicimpu');
		$grid->label('Adicimpu');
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


		$grid->addField('reducida');
		$grid->label('Reducida');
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


		$grid->addField('reduimpu');
		$grid->label('Reduimpu');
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


		$grid->addField('stotal');
		$grid->label('Stotal');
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


		$grid->addField('impuesto');
		$grid->label('Impuesto');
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


		$grid->addField('gtotal');
		$grid->label('Gtotal');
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


		$grid->addField('reiva');
		$grid->label('Reiva');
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


		$grid->addField('fechal');
		$grid->label('Fechal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('fafecta');
		$grid->label('Fafecta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('afecta');
		$grid->label('Afecta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 10 }',
		));


		$grid->addField('comprobante');
		$grid->label('Comprobante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 20 }',
		));


		$grid->addField('fechacomp');
		$grid->label('Fechacomp');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('fecharece');
		$grid->label('Fecharece');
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
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('serial');
		$grid->label('Serial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));


		$grid->addField('serie');
		$grid->label('Serie');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 20 }',
		));

		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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
		//$grid->setHeight('290');
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SIVA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SIVA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SIVA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SIVA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sivaadd, editfunc: sivaedit, delfunc: sivadel, viewfunc: sivashow');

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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('siva');

		$response   = $grid->getData('siva', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				//$this->db->insert('siva', $data);
				echo "Registro Agregado";

				//logusu('SIVA',"Registro ????? INCLUIDO");
			} else
			echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			//unset($data['ubica']);
			$this->db->where('id', $id);
			$this->db->update('siva', $data);
			logusu('SIVA',"Registro ????? MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM siva WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				//$this->db->simple_query("DELETE FROM siva WHERE id=$id ");
				//logusu('SIVA',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'siva');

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

		$edit->libro = new inputField('Libro','libro');
		$edit->libro->rule='';
		$edit->libro->size =3;
		$edit->libro->maxlength =1;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =4;
		$edit->tipo->maxlength =2;

		$edit->fuente = new inputField('Fuente','fuente');
		$edit->fuente->rule='';
		$edit->fuente->size =4;
		$edit->fuente->maxlength =2;

		$edit->sucursal = new inputField('Sucursal','sucursal');
		$edit->sucursal->rule='';
		$edit->sucursal->size =4;
		$edit->sucursal->maxlength =2;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =22;
		$edit->numero->maxlength =20;

		$edit->numhasta = new inputField('Numhasta','numhasta');
		$edit->numhasta->rule='';
		$edit->numhasta->size =22;
		$edit->numhasta->maxlength =20;

		$edit->caja = new inputField('Caja','caja');
		$edit->caja->rule='';
		$edit->caja->size =10;
		$edit->caja->maxlength =8;

		$edit->nfiscal = new inputField('Nfiscal','nfiscal');
		$edit->nfiscal->rule='';
		$edit->nfiscal->size =22;
		$edit->nfiscal->maxlength =20;

		$edit->nhfiscal = new inputField('Nhfiscal','nhfiscal');
		$edit->nhfiscal->rule='';
		$edit->nhfiscal->size =22;
		$edit->nhfiscal->maxlength =20;

		$edit->referen = new inputField('Referen','referen');
		$edit->referen->rule='';
		$edit->referen->size =22;
		$edit->referen->maxlength =20;

		$edit->planilla = new inputField('Planilla','planilla');
		$edit->planilla->rule='';
		$edit->planilla->size =22;
		$edit->planilla->maxlength =20;

		$edit->clipro = new inputField('Clipro','clipro');
		$edit->clipro->rule='';
		$edit->clipro->size =14;
		$edit->clipro->maxlength =12;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =202;
		$edit->nombre->maxlength =200;

		$edit->contribu = new inputField('Contribu','contribu');
		$edit->contribu->rule='';
		$edit->contribu->size =4;
		$edit->contribu->maxlength =2;

		$edit->rif = new inputField('Rif','rif');
		$edit->rif->rule='';
		$edit->rif->size =16;
		$edit->rif->maxlength =14;

		$edit->registro = new inputField('Registro','registro');
		$edit->registro->rule='';
		$edit->registro->size =4;
		$edit->registro->maxlength =2;

		$edit->nacional = new inputField('Nacional','nacional');
		$edit->nacional->rule='';
		$edit->nacional->size =3;
		$edit->nacional->maxlength =1;

		$edit->exento = new inputField('Exento','exento');
		$edit->exento->rule='numeric';
		$edit->exento->css_class='inputnum';
		$edit->exento->size =19;
		$edit->exento->maxlength =17;

		$edit->general = new inputField('General','general');
		$edit->general->rule='numeric';
		$edit->general->css_class='inputnum';
		$edit->general->size =19;
		$edit->general->maxlength =17;

		$edit->geneimpu = new inputField('Geneimpu','geneimpu');
		$edit->geneimpu->rule='numeric';
		$edit->geneimpu->css_class='inputnum';
		$edit->geneimpu->size =19;
		$edit->geneimpu->maxlength =17;

		$edit->adicional = new inputField('Adicional','adicional');
		$edit->adicional->rule='numeric';
		$edit->adicional->css_class='inputnum';
		$edit->adicional->size =19;
		$edit->adicional->maxlength =17;

		$edit->adicimpu = new inputField('Adicimpu','adicimpu');
		$edit->adicimpu->rule='numeric';
		$edit->adicimpu->css_class='inputnum';
		$edit->adicimpu->size =19;
		$edit->adicimpu->maxlength =17;

		$edit->reducida = new inputField('Reducida','reducida');
		$edit->reducida->rule='numeric';
		$edit->reducida->css_class='inputnum';
		$edit->reducida->size =19;
		$edit->reducida->maxlength =17;

		$edit->reduimpu = new inputField('Reduimpu','reduimpu');
		$edit->reduimpu->rule='numeric';
		$edit->reduimpu->css_class='inputnum';
		$edit->reduimpu->size =19;
		$edit->reduimpu->maxlength =17;

		$edit->stotal = new inputField('Stotal','stotal');
		$edit->stotal->rule='numeric';
		$edit->stotal->css_class='inputnum';
		$edit->stotal->size =19;
		$edit->stotal->maxlength =17;

		$edit->impuesto = new inputField('Impuesto','impuesto');
		$edit->impuesto->rule='numeric';
		$edit->impuesto->css_class='inputnum';
		$edit->impuesto->size =19;
		$edit->impuesto->maxlength =17;

		$edit->gtotal = new inputField('Gtotal','gtotal');
		$edit->gtotal->rule='numeric';
		$edit->gtotal->css_class='inputnum';
		$edit->gtotal->size =19;
		$edit->gtotal->maxlength =17;

		$edit->reiva = new inputField('Reiva','reiva');
		$edit->reiva->rule='numeric';
		$edit->reiva->css_class='inputnum';
		$edit->reiva->size =19;
		$edit->reiva->maxlength =17;

		$edit->fechal = new dateonlyField('Fechal','fechal');
		$edit->fechal->rule='chfecha';
		$edit->fechal->calendar=false;
		$edit->fechal->size =10;
		$edit->fechal->maxlength =8;

		$edit->fafecta = new dateonlyField('Fafecta','fafecta');
		$edit->fafecta->rule='chfecha';
		$edit->fafecta->calendar=false;
		$edit->fafecta->size =10;
		$edit->fafecta->maxlength =8;

		$edit->afecta = new inputField('Afecta','afecta');
		$edit->afecta->rule='';
		$edit->afecta->size =12;
		$edit->afecta->maxlength =10;

		$edit->comprobante = new inputField('Comprobante','comprobante');
		$edit->comprobante->rule='';
		$edit->comprobante->size =22;
		$edit->comprobante->maxlength =20;

		$edit->fechacomp = new dateonlyField('Fechacomp','fechacomp');
		$edit->fechacomp->rule='chfecha';
		$edit->fechacomp->calendar=false;
		$edit->fechacomp->size =10;
		$edit->fechacomp->maxlength =8;

		$edit->fecharece = new dateonlyField('Fecharece','fecharece');
		$edit->fecharece->rule='chfecha';
		$edit->fecharece->calendar=false;
		$edit->fecharece->size =10;
		$edit->fecharece->maxlength =8;

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->serial = new inputField('Serial','serial');
		$edit->serial->rule='';
		$edit->serial->size =14;
		$edit->serial->maxlength =12;

		$edit->cierrez = new inputField('Cierrez','cierrez');
		$edit->cierrez->rule='';
		$edit->cierrez->size =17;
		$edit->cierrez->maxlength =15;

		$edit->serie = new inputField('Serie','serie');
		$edit->serie->rule='';
		$edit->serie->size =22;
		$edit->serie->maxlength =20;

		$edit->manual = new inputField('Manual','manual');
		$edit->manual->rule='';
		$edit->manual->size =3;
		$edit->manual->maxlength =1;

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
			//$data['content']  =  $this->load->view('view_siva', $conten, false);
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

	function instalar(){
		if (!$this->db->table_exists('siva')) {
			$mSQL="CREATE TABLE `siva` (
			  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
			  `libro` char(1) NOT NULL DEFAULT '',
			  `tipo` char(2) NOT NULL DEFAULT '',
			  `fuente` char(2) DEFAULT NULL,
			  `sucursal` char(2) DEFAULT NULL,
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `numero` varchar(20) DEFAULT NULL,
			  `numhasta` varchar(20) DEFAULT NULL,
			  `caja` varchar(8) DEFAULT NULL,
			  `nfiscal` varchar(20) DEFAULT NULL,
			  `nhfiscal` varchar(20) DEFAULT NULL,
			  `referen` varchar(20) DEFAULT NULL,
			  `planilla` varchar(20) DEFAULT NULL,
			  `clipro` varchar(12) DEFAULT NULL,
			  `nombre` varchar(200) DEFAULT NULL,
			  `contribu` char(2) DEFAULT NULL,
			  `rif` varchar(14) DEFAULT NULL,
			  `registro` char(2) DEFAULT NULL,
			  `nacional` char(1) DEFAULT 'S',
			  `exento` decimal(17,2) DEFAULT '0.00',
			  `general` decimal(17,2) DEFAULT '0.00',
			  `geneimpu` decimal(17,2) DEFAULT '0.00',
			  `adicional` decimal(17,2) DEFAULT '0.00',
			  `adicimpu` decimal(17,2) DEFAULT '0.00',
			  `reducida` decimal(17,2) DEFAULT '0.00',
			  `reduimpu` decimal(17,2) DEFAULT '0.00',
			  `stotal` decimal(17,2) DEFAULT '0.00',
			  `impuesto` decimal(17,2) DEFAULT '0.00',
			  `gtotal` decimal(17,2) DEFAULT '0.00',
			  `reiva` decimal(17,2) DEFAULT '0.00',
			  `fechal` date NOT NULL DEFAULT '0000-00-00',
			  `fafecta` date DEFAULT '0000-00-00',
			  `afecta` varchar(10) DEFAULT NULL,
			  `comprobante` varchar(20) DEFAULT NULL,
			  `fechacomp` date DEFAULT NULL,
			  `fecharece` date DEFAULT NULL,
			  `hora` time DEFAULT '00:00:00',
			  `serial` char(12) DEFAULT NULL,
			  `cierrez` varchar(15) DEFAULT NULL,
			  `serie` varchar(20) DEFAULT NULL,
			  `manual` char(1) DEFAULT 'N' COMMENT 'Indica si el documento fue realizado manual o por sistema',
			  PRIMARY KEY (`id`),
			  KEY `Fechal` (`fechal`)
			) ENGINE=MyISAM AUTO_INCREMENT=329 DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('siva');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
