<?php error_reporting(0);
class C_pedido extends Controller {

    function __construct(){
		parent::__construct();
		$this->load->library('path');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/inventario/Image');
		$this->upload_path =$path->getPath().'/';
	}  

		function validalogin() {
		if(!$this->session->userdata('logged_in')) {
			redirect('portalcli/');
			} 
		}

		public function mostrarpedidos(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$pedidostemp=$this->m_pedido->listarpedidos();
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$a['user']=$user;	

			$cont=0;

			$salida='<table class="w3-table-all w3-left-align w3-hoverable">

			<tr class="w3-barras">
			<th>Medicamento</th>
  			<th>Precio</th>
			<th>Cantidad</th>
			<th>Iva</th>
			<th>Desc</th>
			<th>VIP</th>
  			<th>Sub.Total</th>
			<th>Total</th>
			<th></th>
			</tr>';
  			
			$dt2=0;
			$sudtbs=0;
			$sudtd=0;
			$iva=0;
			$ivad=0;
			$tdesbs=0;
			$tdesd=0;
			$totalbs=0;
			$totald=0;
			$totvipbs=0;
			$totvipd=0;
			
			$tasa=$this->db->query("SELECT oficial FROM monecam ORDER BY fecha desc")->row();
			
			foreach ($pedidostemp as $dt2){
				$cont=$cont+1;
				$elim_id_pedido= 'elim_id_pedido'.$cont.'';
				$salida.='
				<tr>
				<td>'.$dt2->descrip.'</td>
				<td class="w3-right-align">'.$dt2->precio.' Bs '.round($dt2->precio/$tasa->oficial,2).' $</td>
				<td class="w3-center">'.$dt2->cant.'</td>
				<td class="w3-right-align">'.$dt2->tivabs.' Bs '.round($dt2->tivabs/$tasa->oficial,2).' $</td>
				<td class="w3-right-align"><p class="w3-round-medium w3-fondodroid">'.$dt2->tdescbs.' Bs '.round($dt2->tdescbs/$tasa->oficial,2).' $</p></td>
				<td class="w3-right-align">'.$dt2->dvipbs.' Bs '.round($dt2->dvipbs/$tasa->oficial).' $</td>
				<td class="w3-right-align">'.$dt2->bssiniva.' Bs '.round($dt2->bssiniva/$tasa->oficial,2).' $</td>
				<td class="w3-right-align">'.ROUND($dt2->totalbs-$dt2->dvipbs).' Bs '.round(($dt2->totalbs/$tasa->oficial)-($dt2->dvipbs/$tasa->oficial),2).' $</td>
				<input type="hidden" id="'.$elim_id_pedido.'" value="'.$dt2->id_pedido.'">
				<td><a onclick="elim_pedido($(\'#'.$elim_id_pedido.'\').val());return false;"><img src="images/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
				</tr>';
				$sudtbs+=$dt2->bssiniva;
				$sudtd+=round($dt2->bssiniva/$tasa->oficial,2);
				$iva+=$dt2->tivabs;
				$ivad+=round($dt2->tivabs/$tasa->oficial,2);
				$tdesbs+=$dt2->tdescbs;
				$tdesd+=round($dt2->tdescbs/$tasa->oficial,2);
				$totalbs+=$dt2->totalbs;
				$totald+=round($dt2->totalbs/$tasa->oficial,2);
				$totvipbs+=$dt2->dvipbs;
				$totvipd+=round($dt2->dvipbs/$tasa->oficial,2);
			} 
			$salida.='</table>';

			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$credito=$this->db->query("SELECT f.mmargen FROM scli AS f WHERE f.cliente='$user'")->row();
			If($credito->mmargen>0) {
				$margen=$credito->mmargen/100; $tcreditobs=$totalbs*$margen; $tcreditod=$totald*$margen;
			} else {
				$tcreditobs=0; $tcreditod=0;
			}

			$tbs=$totalbs-ROUND($tcreditobs,2);
			$tdol=$totald-ROUND($tcreditod,2);
			$salida.='<table class="w3-table-all w3-left-align w3-hoverable" style="font-size: 14px">
			<tr>
			<td>Sub.Total</td>
			<td class="w3-barras w3-right-align">'.$sudtbs.' Bs</td>
			<td class="w3-barras w3-right-align">'.$sudtd.' $</td>
			</tr>
			<tr>
			<td>Iva</td>
			<td class="w3-barras w3-right-align">+ '.$iva.' Bs</td>
			<td class="w3-barras w3-right-align">+ '.$ivad.' $</td>
			</tr>
			<tr>
			<td>Descuento Proveedor</td>
			<td class="w3-barras w3-right-align">- '.$tdesbs.' Bs</td>
			<td class="w3-barras w3-right-align">- '.$tdesd.' $</td>
			</tr>
			<tr>
			<td>Descuento VIP '.$credito->mmargen.'</td>
			<td class="w3-barras w3-right-align">- '.ROUND($tcreditobs,2).' Bs</td>
			<td class="w3-barras w3-right-align">- '.ROUND($tcreditod,2).' $</td>
			</tr>
			<tr>
			<td>Total</td>
			<td class="w3-barras w3-right-align">'.$tbs.' Bs</td>
			<td class="w3-barras w3-right-align">'.$tdol.' $</td>
			</tr>
			</table><br>';
			
			if ($cont > 0){
			$salida.='<input type="submit" name="Submit" onclick="alerta();" value="Enviar Factura" class="w3-button w3-round-xxlarge w3-centered w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca"/>';
			}

			$salida.='<p class="w3-barras" style="font-size: 16px;">Ultimo 10 Movimientos: </p>
  			<table class="w3-table-all w3-left-align w3-hoverable">
    		<tr class="w3-barras">
			<th>ID</th>
			<th>Fecha</th>
			<th>Sub Total</th>
			<th>IVA</th>
			<th>Importe</th>
			<th>Unidades</th>
			<th>Estatus</th>
			<th></th>
    		</tr>';
			$historial=$this->m_pedido->historial();
			$cont=0;
 			foreach ( $historial as $dt3){
				$fecha=$dt3['fecha'];
				$ftotals=number_format($dt3['totals'],'2',',','.');
				$fiva=number_format($dt3['iva'],'2',',','.');
				$ftotalg=number_format($dt3['totalg'],'2',',','.');
				$cont=$cont+1;
 				$elim_id_wfac= 'elim_id_wfac'.$cont.'';
				 if ($dt3['status']=='E') {
   					  $status='Enviado';
   					  $color='w3-yellow';
   					}elseif ($dt3['status']=='N') {
   					  $status='Pendiente';
   					  $color='w3-red';
   					}elseif ($dt3['status']=='A') {
				   $status='Autorizada';
				   $color='w3-orange';
				  } elseif ($dt3['status']=='P') {
				   $status='Preparada';
				   $color='w3-blue';
				  } elseif ($dt3['status']=='D') {
				   $status='Despachada';
				   $color='w3-green';
				  } elseif ($dt3['status']=='C') {
					$status='Cerrado';
					$color='w3-dark-grey';
				   }
   			$salida.='<tr>
			<td>'.$dt3['numero'].'</td>
    		<td>'.date_format(new DateTime ($fecha), "d/m/Y").'</td>
    		<td class="w3-right-align">'.$ftotals.'</td>
    		<td class="w3-right-align">'.$fiva.'</td>
			<td class="w3-right-align">'.$ftotalg.'</td>
    		<td class="w3-right-align">'.$dt3['unidades'].'</td>
			<td class="'.$color.'">'.$status.'</td>
			<input type="hidden" id="'.$elim_id_wfac.'" name="id[]" value="'.$dt3['numero'].'">
			<td class="'.$color.'"><a onclick="veritwfac($(\'#'.$elim_id_wfac.'\').val());document.getElementById(\'info\').style.display=\'block\';"><img src="images/buscar.png" alt="Ver" title="Ver" style="width:16px;height:16px;border:0;"></a></td>';
    		$salida.='</tr>';
			}//cierre de foreach
			 $salida.='</table><br>';

			if (isset($datosnomimg)) {
				foreach ($datosnomimg as $nomimg) {
					$salida.='<div class="w3-content w3-section" style="max-width: 360px"> 
					<img class="w3-image mySlides w3-round w3-border w3-border-greendrocerca w3-animate-fading" src="uploads/publicidad/'.$nomimg['nom_img'].'.'.$nomimg['tip_img'].'" style="width: 360px; height: 240px">
					</div>';
				}
			}
				
			echo $salida;	
		}

    	public function eliminarpedido() {
		$this->load->model('m_pedido');
		$id = $this->input->post("elim_id_pedido");
		$data['id']=$id;
		$this->m_pedido->eliminarpedido($data);
		$this->mostrarpedidos();

    	}

    	public function buscarmedicamento(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$id_tipo = $this->input->post("id_tipo");
			$id_marca=$this->input->post("id_marca");
			$id_cpactivo=$this->input->post("id_cpactivo");
			$like_med = $this->input->post("like_med");
			$compag=$this->input->post("pag"); $labtemp=$this->input->post("lab"); $lab=$this->m_pedido->codlab($labtemp);
			if ($compag=='') 
			{$compag=1;} 
			$data['id_tipo']=$id_tipo;
			$data['id_marca']=$id_marca;
			$data['id_cpactivo']=$id_cpactivo;
			$data['like_med']=$like_med;
			$data['num_pag']=$compag; $data['lab']=$lab; $data['dcredito']=$_POST['dcredito'];
			$CantidadMostrar=30;
			$TotalReg=$this->m_pedido->totalmed($data);
			$TotalRegistro=ceil($TotalReg/$CantidadMostrar);
			$data['CantidadMostrar']=$CantidadMostrar;
			$datos=$this->m_pedido->mostrarmed($data);
			$salida='
			
			<table class="w3-table-all w3-left-align w3-hoverable" id="myTable">

			<tr class="w3-barras">
			<th>Medicamento</th>
			<th onclick="w3.sortHTML(\'#myTable\', \'.item\', \'td:nth-child(2)\')" style="cursor:pointer" >Precio</th>
			<th>Desc</th>
			<th>Ext.Merida</th>
			<th>Ext.Caracas</th>
			<th>Laboratorio</th>
			<th>Vence</th>
			<th></th>
			<th></th>
			<th></th>
			</tr>'; 
			$cont=0;

			$tasa=$this->db->query("SELECT oficial FROM monecam ORDER BY fecha desc")->row();

  				foreach ($datos as $dt){
					
					$vence=$this->db->query("SELECT c.nombre,min(a.vence) vence FROM lotesinv AS a
					JOIN sinv AS b ON a.codigo=b.codigo
					JOIN sprv AS c ON (c.proveed=b.prov1 || c.proveed=b.prov2 || c.proveed=b.prov3)
					 WHERE a.codigo='".$dt['codigo']."' && a.existen>0")->row();
    				
      				$cont=$cont+1;
      				$id_med='id_med'.$cont.'';
      				$id='id'.$cont.'';
      				$cant= 'cant'.$cont.'';
      				$fprecio=number_format($dt['precio'],'2',',','.'); $fpreciodes=number_format($dt['predescu'],'2',',','.');
					$fpreciod=number_format(($dt['precio']/$tasa->oficial),'2',',','.'); $fpreciodesd=number_format($dt['predescu']/$tasa->oficial,'2',',','.');
 
			$salida.='
			<tr class="item">
			<td>'.$dt['descrip'].' <label class="w3-text-green"><b>'.$dt['dias'].'</b></label></td>
			<td class="w3-right-align">'.$fprecio.' Bs '.$fpreciod.' $</td>
			<td class="w3-right-align">'.$fpreciodes.' Bs '.$fpreciodesd.' $</td>
			<td class="w3-right-align">'.$dt['existen'].'</td>
			<td class="w3-right-align">'.$dt['exccs'].'</td>
			<td style="font-size: 9px">'.$vence->nombre.'</td>
			<td class="w3-right-align">'.date_format(new DateTime ($vence->vence), "d/m/Y").'</td>
			<input type="hidden" id="'.$id.'" value="'.$dt['id'].'">
			<input type="hidden" id="'.$id_med.'" value="'.$dt['codigo'].'">
			<td><input class="w3-input" name="cant" type="text" id="'.$cant.'" maxlength="5" placeholder="Cantidad" pattern="[0-9]{1,5}" title="*Max cinco(05) Digitos *Numeros" required/></td>
			<td><a onclick="verimg($(\'#'.$id.'\').val());document.getElementById(\'infoimg\').style.display=\'block\';return false;"><img src="images/ojo.png" alt="Ver" title="Ver" style="width:16px;height:16px;border:0;"></td>
		    <td><a onclick="reg_pedido_temp($(\'#'.$id_med.'\').val(),$(\'#'.$cant.'\').val());return false;"><img src="images/registrar.png" alt="Registrar" title="Registrar" style="width:16px;height:16px;border:0;"></a></td>
			</tr>';		

			 }

			$salida.='</table>';
			
			//Operacion matematica para botón siguiente y atrás 
  				$IncrimentNum =(($compag +1)<=$TotalRegistro)?($compag +1):1;
   			 	$DecrementNum =(($compag -1))<1?1:($compag -1);
			
			$salida.='<div class="w3-bar w3-border w3-barras">
			<input type="hidden" id="DecrementNum" value="'.$DecrementNum.'">
 			 <a onclick="DecrementNum();" class="w3-bar-item w3-button">&laquo;</a>';
  			  //Se resta y suma con el numero de pag actual con el cantidad de 
  			  //números  a mostrar
    		 $Desde=$compag-(ceil($CantidadMostrar/2)-1);
     		$Hasta=$compag+(ceil($CantidadMostrar/2)-1);
     
    		 //Se valida
    		 $Desde=($Desde<1)?1: $Desde;
    		 $Hasta=($Hasta<$CantidadMostrar)?$CantidadMostrar:$Hasta;
			 $count=0;
    		 //Se muestra los números de paginas
    		 for($i=$Desde; $i<=$Hasta;$i++){
				 $id='idpagina'.$i;
     		 //Se valida la paginacion total
     		 //de registros
     		 if($i<=$TotalRegistro){
       		 //Validamos la pag activo
       		 if($i==$compag){
            $salida.='
			<input type="hidden" id="'.$id.'" value="'.$i.'">
			<a onclick="numpag($(\'#'.$id.'\').val());" class="w3-bar-item w3-button">'.$i.'</a>';
       		 }else {
           $salida.='<input type="hidden" id="'.$id.'" value="'.$i.'">
		   <a onclick="numpag($(\'#'.$id.'\').val());" class="w3-bar-item w3-button">'.$i.'</a>';
       		 }         
      		}
    		 }
  
			 $salida.='<input type="hidden" id="IncrimentNum" value="'.$IncrimentNum.'">
			 <a onclick="IncrimentNum();" class="w3-bar-item w3-button">&raquo;</a>

        		</div> ';

			echo $salida;
			
    	}

		public function buscarzonag(){
			$this->load->model('m_pedido');
			$datos=$this->m_pedido->mostrarmed2();
			$salida='
			
			<table class="w3-table-all w3-left-align w3-hoverable" id="myTable">

			<tr class="w3-barras">
			<th>Medicamento</th>
			<th onclick="w3.sortHTML(\'#myTable\', \'.item\', \'td:nth-child(2)\')" style="cursor:pointer" >Precio</th>
			<th onclick="w3.sortHTML(\'#myTable\', \'.item\', \'td:nth-child(3)\')" style="cursor:pointer" >Desc</th>
			<th>Ext.Merida</th>
			<th>Ext.Caracas</th>
			<th></th>
			</tr>'; 
			$cont=0;

  				foreach ($datos as $dt){
					
    				
      				$cont=$cont+1;
      				$id_med='id_med'.$cont.'';
      				$id='id'.$cont.'';
      				$cant= 'cant'.$cont.'';
      				$fprecio=number_format($dt['precio'],'2',',','.');
					$fpreciod=number_format($dt['preciod'],'2',',','.');
			$salida.='
			<tr class="item">
			<td>'.$dt['descrip'].' <label class="w3-text-green"><b>'.$dt['dias'].'</b></label></td>
			<td class="w3-right-align">'.$fprecio.' Bs '.$fpreciod.' $</td>
			<td class="w3-right-align">'.$dt['predescu'].' Bs '.$dt['predescud'].' $</td>
			<td class="w3-right-align">'.$dt['existen'].'</td>
			<td class="w3-right-align">'.$dt['exccs'].'</td>
			<input type="hidden" id="'.$id.'" value="'.$dt['id'].'">
			<input type="hidden" id="'.$id_med.'" value="'.$dt['codigo'].'">
			<td><a onclick="verimg($(\'#'.$id.'\').val());document.getElementById(\'infoimg\').style.display=\'block\';return false;"><img src="images/ojo.png" alt="Ver" title="Ver" style="width:16px;height:16px;border:0;"></td>
			</tr>';		
					
			 }

			$salida.='</table>';

			echo $salida;
			
    	}

		public function regpedidotemp(){
			
			$this->validalogin();
			$this->load->model('m_pedido');
			$id_med = $this->input->post("id_med");
			$cant = $this->input->post("cant");
			$data['id_med']=$id_med;
			$data['cant']=$cant;
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$resp=0;
			$resp=$this->m_pedido->validarcant($data);

			foreach ($resp as $validacion) { 
				$cant_existen=$validacion->existen;
				$cant_exccs=$validacion->exccs;

			}

			$rpt_totalcant=$cant_existen+$cant_exccs;
			
			if ($cant <= $rpt_totalcant) {
				$rpt_registo=$this->m_pedido->regpedidotemp($data);
				if ($rpt_registo=='no') {
							
							echo '<script>swal(\';(\',\'Ya existe un pedido para este medicamento!\',\'error\');</script>';

							}			
			} else {
				echo '<script>swal(\';(\',\'Cantidad mayor a existencia!\',\'error\');</script>';
			}
			
			$this->mostrarpedidos();
		}

		public function regpedido(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$resp=$this->m_pedido->regpedido($data);

			if ($resp>0) {
				echo 1;
			}
		
		}

		public function enviarfac() {
			$this->validalogin(); $this->load->model('m_pedido'); $usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1); $this->m_pedido->enviarfac($user);
			
				$this->mostrarpedidos();
			
		}

		public function eliminarwfac(){
			$this->load->model('m_pedido');
			$elim_id_wfac=$this->input->post('elim_id_wfac');
			foreach ($elim_id_wfac as $data) {
			$this->m_pedido->elimwfac($data);
			}
			$this->mostrarpedidos();
		}

		public function mostrar_historialpagos(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$bduser['user']=$user;
			$historialpagos=$this->m_pedido->historial_pagos($bduser);
			$valnoenvia=$this->m_pedido->valnoenvia2($bduser);	

    		
			$salida='<p class="w3-barras" style="font-size: 16px;">Ultimo 10 Movimientos: </b><br>

			<table class="w3-table-all w3-hoverable w3-left-align">
			<tr class="w3-barras">
			<th>Fecha</th>
			<th>Descripcion</th>
			<th>Referencia</th>
			<th>Monto.BS</th>
			<th>Monto.$</th>
			<th></th>
			<th></th>
			</tr>';
			$cont=0;
			foreach ($historialpagos as $dthistorial) {
				$cont=$cont+1;
 				$elim_id_pago= 'elim_id_pago'.$cont.'';
			$salida.='<tr>
			<td>'.$dthistorial['fbanco'].'</td>
			<td>'.$dthistorial['descrip'].'</td>
			<td>'.$dthistorial['numero'].'</td>
			<td>'.$dthistorial['monto'].'</td>
			<td>'.$dthistorial['mdolar'].'</td>
			<input type="hidden" id="'.$elim_id_pago.'" value="'.$dthistorial['id'].'">';
  			if ($dthistorial['status']!='E') {
  			$salida.='<td><a onclick="enviarpago($(\'#'.$elim_id_pago.'\').val());"><img src="images/cobrado.png" alt="Enviar" title="Enviar" style="width:16px;height:16px;border:0;"></a></td>

  			<td><a onclick="elim_pago($(\'#'.$elim_id_pago.'\').val());return false;"><img src="images/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>';
  			 } else { 
  				$salida.='<td></td>
  				<td></td>';
			 } 
			$salida.='</tr>';
			  }
			 $salida.='</table>';
			 if ($valnoenvia>0) {
			 	$salida.='<div class="w3-content w3-section w3-animate-fading w3-border w3-border-greendrocerca w3-barras" style="max-width:360px" id="noenviado">
        <h2>¡ALERTA!</h2>
        <label class="w3-xlarge">Clic para enviar su pago con éxito. <img src="images/cobrado.png" alt="Enviar" title="Enviar" style="width:50px;height:50px;border:0;"></label></b>
      </div>';
			 }

			 echo $salida;
		}

		public function regpagos(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$descrip = $this->input->post("descrip");
			$bancocli = $this->input->post("bancocli");
			$codbanc = $this->input->post("codbanc");
			$monto = $this->input->post("monto");
			$numero = $this->input->post("numero");
			$fbanco = $this->input->post("fbanco");
			$m_dolar = $this->input->post("m_dolar");
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$data['descrip']=$descrip;
			$data['bancocli']=$codbanc;
			$data['codbanc']=$codbanc;
			$data['monto']=$monto;
			$data['numero']=$numero;
			$data['fbanco']=$fbanco;
			$data['m_dolar']=$m_dolar;
			$this->m_pedido->regpagado($data);
			echo '<script>swal(\':)\',\'Su pago se registro con exito!\',\'success\');</script>';
			$this->mostrar_historialpagos();
		
		}

		public function regpagos2(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$descrip = $this->input->post("descrip2");
			$bancocli = $this->input->post("bancocli2");
			$codbanc = $this->input->post("codbanc2");
			$monto = $this->input->post("m2");
			$numero = $this->input->post("n2");
			$fbanco = $this->input->post("fbanco2");
			$m_dolar = $this->input->post("m_dolar2");
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$data['descrip']=$descrip;
			$data['bancocli']=$codbanc;
			$data['codbanc']=$codbanc;
			$data['monto']=$monto;
			$data['numero']=$numero;
			$data['fbanco']=$fbanco;
			$data['m_dolar']=$m_dolar;
			$this->m_pedido->regpagado($data);
			echo '<script>swal(\':)\',\'Su pago se registro con exito!\',\'success\');</script>';
			$this->mostrar_historialpagos();
		
		}

		public function eliminarpago() {
			$this->load->model('m_pedido');
			$id = $this->input->post("elim_id_pago");
			$data['id']=$id;
			$this->m_pedido->eliminarpago($data);
			$this->mostrar_historialpagos();

			}

		public function vistacuentas(){
			$this->load->model('m_pedido');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$bduser['user']=$user;
			$mcuenta=$this->m_pedido->mcuenta($bduser);
			$banco=$this->m_pedido->bancoscli();
			
			$salida='<table class="w3-table-all w3-left-align w3-hoverable">
			<caption class="w3-barras w3-border w3-center">Cuentas de Banco</caption>
			<tr class="w3-barras">
			<th>Banco</th>
			<th>Nro. Cuenta</th>
			<th></th>
			<th></th>
			</tr>';
			$count=0; foreach ($mcuenta as $dt2) {
				$count++;
				$id='id'.$count.'';

			$salida.='<tr>
			<td>'.$dt2['nomb_banc'].'</td>
			<td>'.$dt2['cuenta'].'</td>
			<td><input type="hidden" id="'.$id.'" value="'.$dt2['id'].'"></td>
			<td><a onclick="elimcuenta($(\'#'.$id.'\').val());return false;"><img src="images/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
			</tr>';
			}
			$salida.='</table><br>
			<a onclick="w3.show(\'#registrarcuenta\')"><img src="images/registrar.png" alt="Registrar" title="Registrar" style="width:30px;height:30px;border:0;"></a>
			
			<div id=\'registrarcuenta\' style="display:none" >
			<br>
			<table class="w3-table-all w3-left-align w3-hoverable">
			
			<tr>
				<td class="w3-barras">Banco</td>
				<td><select id="banco">
					<option value="" selected disable>Seleccione</option>';
					foreach ($banco as $dtbanco) {
						$salida.='<option value="'.$dtbanco['cod_banc'].'">'.$dtbanco['nomb_banc'].'</option>';
					} 
					$salida.='</select></td>
			</tr>
			<tr>
				<td class="w3-barras">Cuenta</td>
				<td><input type="text" id="cuenta" maxlength="20"></td>
			</tr>
			</table><br>
				
			<button onclick="regcuenta();" class="w3-button w3-round-xxlarge w3-green w3-hover-white w3-border w3-hover-border-green">Procesar</button>
			</div>';

			echo $salida;
		}

		public function regcuenta(){
			$this->load->model('m_pedido');
			$banco=$this->input->post('banco');
			$cuenta=$this->input->post('cuenta');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$data['banco']=$banco;
			$data['cuenta']=$cuenta;
			$this->m_pedido->regmcuenta($data);
			echo '<script>swal(\':)\',\'Su cuenta se registro con exito!\',\'success\');</script>';
			$this->vistacuentas();
		}

		public function eliminarcuenta(){
			$this->load->model('m_pedido');
			$id=$this->input->post('id');
			$data['id']=$id;
			$this->m_pedido->elimcuentam($data);
			$this->vistacuentas();

		}

		public function cveritwfac(){
			$this->load->model('m_pedido');
			$id=$this->input->post('elim_id_wfac');
			$data['id']=$id;
			$datos=$this->m_pedido->mveritwfac($data);
			$salida='<br><table class="w3-table-all w3-left-align w3-hoverable" style="font-size: 10px">
			<tr class="w3-barras">
			<th>Medicamento</th>
			<th>Cantidad</th>
			<th>Total</th>
			</tr>';
			foreach ($datos as $dt) {
				$fcana=number_format($dt['cana'],'2',',','.');
				$ftota=number_format($dt['tota'],'2',',','.');
				$salida.='<tr>
			<td>'.$dt['descrip'].'</td>
			<td>'.$fcana.'</td>
			<td>'.$ftota.'</td>
			</tr>';
		}
		$salida.='</table><br><br><br><br>';
		echo $salida;

		}

		public function consultacli(){
			$this->load->model('m_pedido');
			$desde=$this->input->post('desde');
			$hasta=$this->input->post('hasta');
			$tipo=$this->input->post('tipo');

			$data=array(
				'desde'=>''.$desde.'',
				'hasta'=>''.$hasta.''
			);

			if ($tipo == 'Pedidos') {
				

			$salida='<table class="w3-table-all w3-left-align w3-hoverable">
    		<tr class="w3-barras">
    		<th>ID</th>
    		<th>Fecha</th>
    		<th>Total Sin Iva</th>
    		<th>IVA</th>
    		<th>Total Con Iva</th>
    		<th>Cantidad</th>
			<th></th>
    		</tr>';
			$historial=$this->m_pedido->consultapedidos($data);
			$cont=0;
 			foreach ( $historial as $dt3){
				$fecha=$dt3['fecha'];
				$ftotals=number_format($dt3['totals'],'2',',','.');
				$fiva=number_format($dt3['iva'],'2',',','.');
				$ftotalg=number_format($dt3['totalg'],'2',',','.');
				$cont=$cont+1;
 				$elim_id_wfac= 'elim_id_wfac'.$cont.'';
   			$salida.='
			<tr>
    		<td>'.$dt3['id'].'</td>
    		<td>'.date_format(new DateTime ($fecha), "d/m/Y").'</td>
    		<td>'.$ftotals.'</td>
    		<td>'.$fiva.'</td>
			<td>'.$ftotalg.'</td>
    		<td>'.$dt3['unidades'].'</td>
			<td><a href="'.base_url().' c_pedido/generarpdf/'.$dt3['numero'].'/'.$tipo.'"><img src="images/impresora.png" alt="Imprimir" title="Imprimir" style="width:16px;height:16px;border:0;"></a></td>
    		</tr>';
			 }
			 $salida.='</table>';
			} else {

			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$historialpagos=$this->m_pedido->historialpagosfull($data);
    		
			$salida='<br>
			<a href="'.base_url().' c_pedido/generarpdf/'.$desde.'/'.$hasta.'"><img src="images/impresora.png" alt="Imprimir" title="Imprimir" style="width:30px;height:30px;border:0;"></a><br><br>
			<table class="w3-table-all w3-hoverable w3-left-align">
			<tr class="w3-barras">
			<th>Fecha</th>
			<th>Descripcion</th>
			<th>Referencia</th>
			<th>Monto BS</th>
			<th>Monto $</th>
		
			</tr>';
			$cont=0;
			foreach ($historialpagos as $dthistorial) {
				$cont=$cont+1;
 				$elim_id_pago= 'elim_id_pago'.$cont.'';
			$salida.='<tr>
			<td>'.$dthistorial['fbanco'].'</td>
			<td>'.$dthistorial['descrip'].'</td>
			<td>'.$dthistorial['numero'].'</td>
			<td>'.$dthistorial['monto'].'</td>
			<td>'.$dthistorial['mdolar'].'</td>
			</tr>';
			 }
			 $salida.='</table>';

			}

			echo $salida;

		}

		public function generarpdf($dato1, $dato2){

		$this->load->library('pdfgenerator');
		$this->load->model('m_pedido');
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);

		if ($dato2 == 'Pedidos') {
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$nombre = $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($cod_cli));
		$id['id']=$dato1;
		$data['nombre']=$nombre;
		$data['pedidosid']=$this->m_pedido->pdfpedido($id);
		$html = $this->load->view('pdf/pedidospdf',$data, true);	
		$filename = 'Factura_'.$dato1.'';
		$this->pdfgenerator->generate($html, $filename, true, 'Letter', 'portrait');
		} else {
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$nombre = $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($cod_cli));
		 $data['desde']=$dato1;
		 $data['hasta']=$dato2;
		 $data['user']=$user;
		$data['historialpagos']=$this->m_pedido->historialpagosfull($data);
		$data['nombre']=$nombre;
		$html = $this->load->view('pdf/pagospdf',$data, true);	
		$filename = 'Pagos_desde_'.$dato1.'_hasta_'.$dato2.'';
		$this->pdfgenerator->generate($html, $filename, true, 'Letter', 'portrait');
		} 


		}

		public function facdescrip(){
		$factura='';
		$tipo_doc=$this->input->post('tipo_doc');
		$numero=$this->input->post('numero');
		$factura.=''.$tipo_doc.''.$numero.'';
		echo 'Cod: '.$factura.'';

		}

		public function montofac(){
		$monto=$this->input->post('monto');
		echo $monto;
		}


		public function montodfac(){
		$dolar=$this->input->post('dolar');
		echo $dolar;
		}

		public function enviarpago(){
			$this->load->model('m_pedido');
			$elim_id_wfac=$this->input->post('elim_id_pago');
			$data['id']=$elim_id_wfac;
			$resp=$this->m_pedido->enviarpago($data);
			$this->mostrar_historialpagos();

			if ($resp=='1') {
			
			echo '<script>swal(\':)\',\'Su pago fue enviado satisfactoriamente!\',\'success\');</script>';

			} else {

			echo '<script>swal(\';(\',\'No hay Conexion intente mas tarde!\',\'error\');</script>';

			}
		}

		public function editarfac(){
			$this->load->model('m_pedido');
			$elim_id_wfac=$this->input->post('elim_id_wfac');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			foreach ($elim_id_wfac as $data['id']) {
					$this->m_pedido->editarfac($data);
				}
			$this->mostrarpedidos();
		}

		public function regsugiere(){
			$this->load->model('m_pedido');
			$a=$this->input->post('sugiere');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$data['a']=$a;
			$resp=$this->m_pedido->regsugire($data);
			$this->load->view('v_suger');
			
			if ($resp>0) {
			
			echo '<script>swal(\':)\',\'Su Sugerencia fue enviada satisfactoriamente!\',\'success\');</script>';

			} else {

			echo '<script>swal(\';(\',\'No hay Conexion intente mas tarde!\',\'error\');</script>';

			}

		}

	
	public function obtenerimg(){
		$id=$this->input->post('id');
		$nombre=$this->datasis->dameval("SELECT nombre FROM sinvfot WHERE sinv_id='${id}' LIMIT 1");
		$this->mostrar($nombre);
	}

	// Devuelve l foto como imagen
	public function mostrar($nombre){

		$path=new Path();
		$path->setPath($_SERVER['DOCUMENT_ROOT']);
		$path->append($this->upload_path);
		$path->append($nombre);
		$tipo =$this->datasis->traevalor('SINVIMG','Especifica el tipo de imagenes jpg o png');
		if(empty($tipo)) $tipo='jpg';

		if(!empty($nombre) && file_exists($path->getPath())){
			header('Content-type: image/'.$tipo);
			$data = file_get_contents($path->getPath());
		}else{
			header('Content-type: image/'.$tipo);
			$path=new Path();
			$path->setPath($_SERVER['DOCUMENT_ROOT']);
			$path->append($this->config->item('base_url'));
			$path->append('images/ndisp.jpg');
			$data = file_get_contents($path->getPath());
		}
		echo base64_encode($data);
	}

	public function registro_portal(){

		$this->load->library('email');

		$emailcli=$this->input->post('email');

		$bd=$this->db->query("SELECT cliente, nombre, rifci FROM scli WHERE email='$emailcli'");
		 
		if ($bd->num_rows() > 0) {

			$login='';
			foreach ($bd->result_array() as $dt) {
				$user='W'.$dt['cliente']; $clave=$dt['rifci']; $nom=$dt['nombre']; 
				$login.='
				<p>Sr(a): <b>'.$nom.'</b></p> 

				<p>Su solicitud de acceso para ingresar al Portal Drocerca se ha completado satisfactoriamente.<p>

				<p>Usuario: <b>'.$user.'</b> </p>
				<p>Clave: <b>'.$clave.'</b> </p>
				';

			$this->db->query("UPDATE scli set clave='$clave', web='S' WHERE cliente='".$dt['cliente']."'");

			$valscli=$this->db->query("SELECT NULL FROM scliuser WHERE cliente='".$dt['cliente']."'")->num_rows();

			if($valscli > 0) {
				$bd2=$this->db->query("UPDATE scliuser set clave='$clave', web='S' WHERE cliente='".$dt['cliente']."'");

			} else {
				$bd2=$this->db->query("INSERT INTO scliuser (cliente, clave , web) VALUES ('".$dt['cliente']."','$clave', 'S')");
			}

			}
			
			if ($bd2 > 0) {

				$config['protocol']    = 'smtp';
				$config['smtp_host']    = 'ssl://mail.drocerca.com';
				$config['smtp_port']    = '465';
				$config['smtp_timeout'] = '7';
				$config['smtp_user']    = 'tecnologia@drocerca.com';
				$config['smtp_pass']    = 'SysDro2021';
				$config['charset']    = 'utf-8';
				$config['newline']    = "\r\n";
				$config['mailtype'] = 'html'; // or html
				$config['validation'] = TRUE; // bool whether to validate email or not      

				$this->email->initialize($config);
				

				$html='
				<img class="w3-image w3-round" src="https://i.ibb.co/pjsCWGb/logoemail.jpg" alt="Drocerca">
				<div class="w3-large w3-left-align">
				
				'.$login.'

				<p><b>Importante:</b> Por su seguridad, recomendamos cambiar su Contrasena periodicamente. El presente correo es enviado automaticamente por nuestro sistema, por favor, no responda ni reenvie mensajes a esta direccion.</p>
				</div>
				';

				$this->email->from('tecnologia@drocerca.com', 'DROCERCA');
				$this->email->to($emailcli);
				$this->email->subject('Registro de Usuario');
				$this->email->message($html);  

				$validar=$this->email->send();

				if ($validar==true) {
					echo '1';
				} else {

					//echo $this->email->print_debugger();
					
				}

			}

		}
	
		
	}

	function newclave() {
		$this->validalogin();
		$user=$this->input->post('user');
		$clave=$this->input->post('clave');
		//$correo=$this->input->post('correo');

		$bd=$this->db->query("UPDATE scliuser SET clave='$clave' WHERE cliente='$user'");
		$this->db->query("UPDATE scli SET clave='$clave' WHERE cliente='$user'");

		if ($bd>0) {

			$this->datosclientes($user);
		}
	}

	function datosclientes($user) {
		$html='';
		$this->load->model('m_pedido');
		$bduser['user']=$user;
		$bd=$this->m_pedido->mcliente($bduser);
		
		foreach ($bd as $dt1) {

		$html.='
		<table class="w3-table-all w3-center w3-hoverable">
		<?php foreach ($mcliente as $dt1) {?>
		<tr>
		<td class="w3-barras">Usuario</td>
		<td>W'.$dt1['cliente'].'</td>
		</tr>
		<tr>
		<td class="w3-barras">Nombre</td>
		<td>'.$dt1['nombre'].'</td>
		</tr>
		<tr>
		<td class="w3-barras">RIF</td>
		<td>'.$dt1['rifci'].'</td>
		</tr>
		<tr>
		<td class="w3-barras">Contacto</td>
		<td>'.$dt1['contacto'].'</td>
		</tr>
		<tr>
		<td class="w3-barras">Telefono</td>
		<td>'.$dt1['telefono'].'</td>
		</tr>
		<tr>
		<td class="w3-barras">Correo</td>
		<td>'.$dt1['email'].'</td>
		</tr>';
		 } 
		
		$html.='</table><br>

		<button onclick="w3.show(\'#formclave\');temail();" class="w3-button w3-round-xxlarge w3-greendrocerca w3-border w3-border-greendrocerca w3-hover-white">Actualizar Datos</button><br><br>

		<div id="formclave" style="display: none;">
		<input type="hidden" id="coduser" value="'.$dt1['cliente'].'">
		<input type="hidden" id="clavorg" value="'.$dt1['clave'].'">
		<table class="w3-table-all w3-hoverable w3-centered">
		<tr>
		<td class="w3-barras">Clave Anterior:</td>
		<td><input class="w3-input" type="password" placeholder="ingrese su clave anterior" id="clave"></td>
		</tr>
		<tr>
		<tr>
		<td class="w3-barras">Nueva Clave:</td>
		<td><input class="w3-input" type="password" placeholder="ingrese su nueva clave" id="newclave1"></td>
		</tr>
		<tr>
		<td class="w3-barras">Confirme Nueva Clave:</td>
		<td><input class="w3-input" type="password" placeholder="confirme su nueva clave" id="newclave2"></td>
		</tr>
		<tr>
		<td class="w3-barras">Correo:</td>
		<td><input class="w3-input" type="text" placeholder="ingrese su correo" value="'.$dt1['email'].'" id="correo"></td>
		</tr>
		</table><br>

		<button onclick="newclave()" class="w3-button w3-round-xxlarge w3-greendrocerca w3-border w3-border-greendrocerca w3-hover-white">Guardar</button>
		';

		echo $html;
	}

	function noti_cambiarclave() {
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$bd=$this->db->query("SELECT NULL FROM scli as a JOIN scliuser as b ON a.rifci=b.clave WHERE a.cliente='$user'");

		if($bd->num_rows()>0) {
			echo '1';
		}
	}

	public function cargarinv() {
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$inv=json_decode($_POST['inv'],true); $this->load->model('m_pedido'); 
		$resp=$this->m_pedido->cargarinv($inv["inv"]);
		if($resp > 0) { echo '1'; } else { echo $inv["inv"]; }
	}

	public function droidpublic() {

		$this->load->model('m_pedido'); $resp=$this->m_pedido->publicidad();
		echo json_encode($resp);
		
	}

}
