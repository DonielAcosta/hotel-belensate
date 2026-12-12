<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);


class C_cliente_movil extends Controller {

    public function login() {
        Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed

		$user =$this->input->post('user');
		$pass=$this->input->post('pass');
        $data= array(
            "user" => $user,
            "pass" => $pass
        );
        $this->load->model('m_cliente_movil');
        $resp=$this->m_cliente_movil->login($data);
        
        echo json_encode($resp);
		$this->instalar();
    }

    public function factura() {
        Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
        $user =$this->input->post('user');
        $data=array(
            "user" => $user
        );
        $this->load->model('m_cliente_movil');
        $resp2=$this->m_cliente_movil->facturas($data);
        echo $resp2;
    }

    public function facdescrip(){
        Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$factura='';
		$tipo_doc=$this->input->post('tipo_doc');
		$numero=$this->input->post('numero');
        $rows=$this->input->post('rows');
        
        for ($i=0; $i < $rows; $i++) { 

            if ($numero[$i] > 0) {
               $factura.=''.$tipo_doc[$i].''.$numero[$i].''."\n";
            }
            
        }

        $datos=array(
            "factura" => $factura
        );
      
        echo json_encode($datos);
        
		}

		public function montofac(){
        Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
        Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
        Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$monto=$this->input->post('monto');
        $total=array_sum($monto);
		echo $total;
		}


		public function montodfac(){
        Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
        Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
        Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$dolar=$this->input->post('dolar');
		$total=array_sum($dolar);
		echo $total;
		}

        public function regpagos(){
            Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
            Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
            Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$this->load->model('m_cliente_movil');
			$descrip = $this->input->post("descrip");
			$bancocli = $this->input->post("bancocli");
			$codbanc = $this->input->post("codbanc");
			$monto = $this->input->post("monto");
			$numero = $this->input->post("numero");
			$fbanco = $this->input->post("fbanco");
			$m_dolar = $this->input->post("m_dolar");
			$user=$this->input->post('user');
			$data['user']=$user;
			$data['descrip']=$descrip;
			$data['bancocli']=$codbanc;
			$data['codbanc']=$codbanc;
			$data['monto']=$monto;
			$data['numero']=$numero;
			$data['fbanco']=$fbanco;
			$data['m_dolar']=$m_dolar;
			$resp=$this->m_cliente_movil->regpagado($data);
			if ($resp > 0) {
				echo '<script>swal(\':)\',\'Su pago se registro con exito!\',\'success\')</script>';
			}
			$this->mostrar_historialpagos($user);
		}

        public function regpagos2(){
            Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
            Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
            Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$this->load->model('m_cliente_movil');
			$descrip = $this->input->post("descrip2");
			$bancocli = $this->input->post("bancocli");
			$codbanc = $this->input->post("codbanc2");
			$monto = $this->input->post("m2");
			$numero = $this->input->post("n2");
			$fbanco = $this->input->post("fbanco2");
			$m_dolar = $this->input->post("m_dolar2");
			$user=$this->input->post('user');
			$data['user']=$user;
			$data['descrip']=$descrip;
			$data['bancocli']=$codbanc;
			$data['codbanc']=$codbanc;
			$data['monto']=$monto;
			$data['numero']=$numero;
			$data['fbanco']=$fbanco;
			$data['m_dolar']=$m_dolar;
			$resp=$this->m_cliente_movil->regpagado($data);
			if ($resp > 0) {
				echo '<script>swal(\':)\',\'Su pago se registro con exito!\',\'success\')</script>';
			}
			$this->mostrar_historialpagos($user);   

		}

		public function like_med(){
			Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
            Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
            Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$this->load->model('m_cliente_movil');
			$like_med = $this->input->post("med");
			$compag=$this->input->post("pag");
			if ($compag=='') 
			{$compag=1;} 
			$data['like_med']=$like_med;
			$data['num_pag']=$compag;
			$CantidadMostrar=30;
			$TotalReg=$this->m_cliente_movil->totalmed($data);
			$TotalRegistro=ceil($TotalReg/$CantidadMostrar);
			$data['CantidadMostrar']=$CantidadMostrar;
			$datos=$this->m_cliente_movil->mostrarmed($data);
			$salida='
			
			<table class="w3-table-all w3-left-align w3-hoverable" id="myTable">

			<tr class="w3-barras">
			<th>Medicamento</th>
			<th onclick="w3.sortHTML(\'#myTable\', \'.item\', \'td:nth-child(2)\')" style="cursor:pointer" >Precio.Bs</th>
			<th onclick="w3.sortHTML(\'#myTable\', \'.item\', \'td:nth-child(3)\')" style="cursor:pointer" >Precio.$</th>
			<th></th>
			<th></th>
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
			<tr class="item w3-text-black">
			<td>'.$dt['descrip'].' <label class="w3-text-green"><b>'.$dt['dias'].'</b></label></td>
			<td class="w3-right-align">'.$fprecio.'</td>
			<td class="w3-right-align">'.$fpreciod.'</td>
			<input type="hidden" id="'.$id.'" value="'.$dt['id'].'">
			<input type="hidden" id="'.$id_med.'" value="'.$dt['codigo'].'">
			<td><input class="w3-input" name="cant" type="text" id="'.$cant.'" maxlength="5" placeholder="Cantidad" pattern="[0-9]{1,5}" title="*Max cinco(05) Digitos *Numeros" required/></td>
			<td><a onclick="verimg($(\'#'.$id.'\').val());document.getElementById(\'infoimg\').style.display=\'block\';return false;"><img src="../img/ojo.png" alt="Ver" title="Ver" style="width:16px;height:16px;border:0;"></td>
		    <td><a onclick="reg_pedido_temp($(\'#'.$id_med.'\').val(),$(\'#'.$cant.'\').val());return false;"><img src="../img/registrar.png" alt="Registrar" title="Registrar" style="width:16px;height:16px;border:0;"></a></td>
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

		public function pedidos_movil() {
			Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
			Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
			Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$user=$this->input->post('cliente');
			$this->mostrarpedidos($user);
		}

		public function mostrarpedidos($user){
			
			$this->load->model('m_cliente_movil');
			$a['user']=$user;
			$pedidostemp=$this->m_cliente_movil->listarpedidos($a);
			$valnoenvia=$this->m_cliente_movil->valnoenvia($a);	

			$cont=0;$total_gen=0;$totald_gen=0;$totalbs=0;$totald=0;$ftotal_gen=0;$ftotald_gen=0;$fecha=date('Y-m-d');
			$iva=0;$tiva=0;$ivad=0;$tivad=0;$fiva=0;$fivad=0;

			$salida='<table class="w3-table-all w3-left-align w3-hoverable">

			<tr class="w3-barras">
			<th>Medicamento</th>
  			<th>Precio.Bs</th>
			<th>Precio.$</th>
			<th>Cantidad</th>
  			<th>Total.Bs</th>
			<th>Total.$</th>
			<th></th>
			</tr>';
  			
			$dt2=0;
			foreach ($pedidostemp as $dt2){
				$cont=$cont+1;
				$elim_id_pedido= 'elim_id_pedido'.$cont.'';
				$total_ind=$dt2['cant']*$dt2['precio'];
				$totald_ind=$dt2['cant']*$dt2['preciod'];
				$total_gen=$total_gen+$total_ind;
				$totald_gen=$totald_gen+$totald_ind;
				$ftotal_gen=number_format($total_gen,'2',',','.');
				$ftotald_gen=number_format($totald_gen,'2',',','.');
				$fprecio=number_format($dt2['precio'],'2',',','.');
				$fpreciod=number_format($dt2['preciod'],'2',',','.');
				$ftotal_ind=number_format($total_ind,'2',',','.');
				$ftotald_ind=number_format($totald_ind,'2',',','.');
				$id=$dt2['id_pedido'];

				$civa=$dt2['iva'];
    			if ($civa != '0' ) {
				$tiva=($dt2['precio']*0.16)*$dt2['cant'];
				$tivad=($dt2['preciod']*0.16)*$dt2['cant'];

    				} 
    			$iva+=$tiva;
    			$ivad+=$tivad;
    			$fiva=number_format($iva,'2',',','.');
    			$fivad=number_format($ivad,'2',',','.');

				$totalbs=$total_gen+$iva;
				$totald=$totald_gen+$ivad;
				$totalbs=number_format($totalbs,'2',',','.');
				$totald=number_format($totald,'2',',','.');
				$salida.='
				<tr>
				<td>'.$dt2['descrip'].'</td>
				<td class="w3-right-align">'.$fprecio.'</td>
				<td class="w3-right-align">'.$fpreciod.'</td>
				<td class="w3-right-align">'.$dt2['cant'].'</td>
				<td class="w3-right-align">'.$ftotal_ind.'</td>
				<td class="w3-right-align">'.$ftotald_ind.'</td>
				<input type="hidden" id="'.$elim_id_pedido.'" value="'.$id.'">
				<td><a onclick="elim_pedido($(\'#'.$elim_id_pedido.'\').val());return false;"><img src="../img/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
				</tr>';
			} 
			$salida.='</table>

			<table class="w3-table-all w3-left-align w3-hoverable" style="font-size: 14px">
			<td>Sub.Total</td>
			<td class="w3-barras w3-right-align">'.$ftotal_gen.' Bs</td>
			<td class="w3-barras w3-right-align">'.$ftotald_gen.' $</td>
			</tr>
			<tr>
			<td>Iva</td>
			<td class="w3-barras w3-right-align">'.$fiva.' Bs</td>
			<td class="w3-barras w3-right-align">'.$fivad.' $</td>
			</tr>
			<tr>
			<td>Total</td>
			<td class="w3-barras w3-right-align">'.$totalbs.' Bs</td>
			<td class="w3-barras w3-right-align">'.$totald.' $</td>
			</tr>
			</table><br>';
			
			if ($dt2 > 0){

			$salida.='<input type="submit" name="Submit" onclick="reg_pedido();" value="CERRAR" class="w3-button w3-centered w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca"/>';
			}

			$salida.='<p class="w3-barras" style="font-size: 16px;">Ultimo 10 Movimientos: </p>
  			<table class="w3-table-all w3-left-align w3-hoverable">
    		<tr class="w3-barras">
    		<th></th>
			<th>ID</th>
			<th>Fecha</th>
			<th>Sub Total</th>
			<th>IVA</th>
			<th>Importe</th>
			<th>Unidades</th>
			<th>Estatus</th>
			<th></th>
    		</tr>';
			$historial=$this->m_cliente_movil->historial($a);
			$cont=0;
 			foreach ( $historial as $dt3){
				$fecha=$dt3['fecha'];
				$ftotals=number_format($dt3['totals'],'2',',','.');
				$fiva=number_format($dt3['iva'],'2',',','.');
				$ftotalg=number_format($dt3['totalg'],'2',',','.');
				$cont=$cont+1;
 				$elim_id_wfac= 'elim_id_wfac'.$cont.'';
				 if ($dt3['status']=='C') {
   					 $status='Cerrado';
   					 $color='w3-dark-grey';
   					} elseif ($dt3['status']=='E') {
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
				  }
   			$salida.='
			<tr>';
			if ($status=='Cerrado'){
				$salida.='<td><input type="checkbox" name="check[]" value="s"></td>';
			} else {
				$salida.='<td></td>';
			}
    		$salida.='<td>'.$dt3['numero'].'</td>
    		<td>'.date_format(new DateTime ($fecha), "d/m/Y").'</td>
    		<td class="w3-right-align">'.$ftotals.'</td>
    		<td class="w3-right-align">'.$fiva.'</td>
			<td class="w3-right-align">'.$ftotalg.'</td>
    		<td class="w3-right-align">'.$dt3['unidades'].'</td>
			<td class="'.$color.'">'.$status.'</td>
			<input type="hidden" id="'.$elim_id_wfac.'" name="id[]" value="'.$dt3['numero'].'">
			<td class="'.$color.'"><a onclick="veritwfac($(\'#'.$elim_id_wfac.'\').val());document.getElementById(\'info\').style.display=\'block\';"><img src="../img/buscar.png" alt="Ver" title="Ver" style="width:16px;height:16px;border:0;"></a></td>';
    		$salida.='</tr>';
			}//cierre de foreach
			 $salida.='</table><br>
			 <a onclick="enviarfac();"><img src="../img/cobrado.png" alt="Enviar" title="Enviar"  style="width:30px;height:30px;border:0;"></a>
			 <a onclick="editarfac();"><img src="../img/editar.png"  alt="Modificar" title="Modificar" style="width:30px;height:30px;border:0;"></a>
			 <a onclick="elim_wfac();return false;"><img src="../img/borrar.png" alt="Eliminar"  title="Eliminar"  style="width:30px;height:30px;border:0;"></a>';

			 if ($valnoenvia>0) {

			 $salida.='
			 <div class="w3-content w3-section w3-animate-fading w3-border w3-border-greendrocerca w3-barras" style="max-width:360px" id="noenviado">
			 <h2>¡ALERTA!</h2>
			 <label class="w3-xlarge">Clic para enviar su pedido con éxito. <img src="../img/cobrado.png" alt="Enviar" title="Enviar" style="width:50px;height:50px;border:0;"></label></b>
			 </div>';
				}
				
			echo $salida;	
		}


		public function regpedidotemp(){
			Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
			Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
			Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$this->load->model('m_cliente_movil');
			$id_med = $this->input->post("id_med");
			$cant = $this->input->post("cant");
			$user=$this->input->post("cliente");
			$data['id_med']=$id_med;
			$data['cant']=$cant;
			$data['user']=$user;
			$resp=0;
			$resp=$this->m_cliente_movil->validarcant($data);

			foreach ($resp as $validacion) { 
				$cant_existen=$validacion->existen;
				$cant_exccs=$validacion->exccs;

			}

			$rpt_totalcant=$cant_existen+$cant_exccs;
			
			if ($cant <= $rpt_totalcant) {
				$rpt_registo=$this->m_cliente_movil->regpedidotemp($data);
				if ($rpt_registo=='no') {
							
							echo '<script>swal(\';(\',\'Ya existe un pedido para este medicamento!\',\'error\');</script>';

							}	else {
								echo '<script>swal(\':)\',\'Su pedido fue registrado con exito!\',\'success\');</script>';
							}		
			} else {
				echo '<script>swal(\';(\',\'Cantidad mayor a existencia!\',\'error\');</script>';
			}
			
			$this->mostrarpedidos($user);
		}

		public function obtenerimg(){
			Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
			Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
			Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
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

		public function regpedido(){
			Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
			Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
			Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$this->load->model('m_cliente_movil');
			$user=$this->input->post('cliente');
			$data['user']=$user;
			$this->m_cliente_movil->regpedido($data);

	
				echo '<script>swal(\':)\',\'Su pedido se registro con exito!\',\'success\');</script>';
		

			$this->mostrarpedidos($user);
			
		}

		public function eliminarpedido() {
			Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
			Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
			Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
			$this->load->model('m_cliente_movil');
			$id = $this->input->post("elim_id_pedido");
			$user = $this->input->post("cliente");
			$data['id']=$id;
			$this->m_cliente_movil->eliminarpedido($data);
			$this->mostrarpedidos($user);
			
			}

			public function enviarfac(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$elim_id_wfac=$this->input->post('elim_id_wfac');
				$user=$this->input->post('cliente');
				foreach ($elim_id_wfac as $data) {
					$resp=$this->m_cliente_movil->enviarfac($data);
				}
				$this->mostrarpedidos($user);
	
				if ($resp>0) {
				
				echo '<script>swal(\':)\',\'Su Factura fue enviada satisfactoriamente!\',\'success\');</script>';
	
				} else {
	
				echo '<script>swal(\';(\',\'No hay Conexion intente mas tarde!\',\'error\');</script>';
	
				}
				
			}

			public function enviarpago(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$elim_id_wfac=$this->input->post('elim_id_pago');
				$user=$this->input->post('cliente');
				$data['id']=$elim_id_wfac;
				$resp=$this->m_cliente_movil->enviarpago($data);
				$this->mostrar_historialpagos($user);
	
				if ($resp>0) {
				
				echo '<script>swal(\':)\',\'Su pago fue enviado satisfactoriamente!\',\'success\');</script>';
	
				} else {
	
				echo '<script>swal(\';(\',\'No hay Conexion intente mas tarde!\',\'error\');</script>';
	
				}
			}

			public function editarfac(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$elim_id_wfac=$this->input->post('elim_id_wfac');
				$user=$this->input->post('cliente');
				$data['user']=$user;
				foreach ($elim_id_wfac as $data['id']) {
						$this->m_cliente_movil->editarfac($data);
					}
				$this->mostrarpedidos($user);
			}

			public function eliminarwfac(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$elim_id_wfac=$this->input->post('elim_id_wfac');
				$user=$this->input->post('cliente');
				foreach ($elim_id_wfac as $data) {
				$this->m_cliente_movil->elimwfac($data);
				}
				$this->mostrarpedidos($user);
			}

			public function cveritwfac(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$id=$this->input->post('elim_id_wfac');
				$data['id']=$id;
				$datos=$this->m_cliente_movil->mveritwfac($data);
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

			public function cuenta_movil() {
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$user=$this->input->post('cliente');
				$this->vistacuentas($user);
			}

			public function vistacuentas($user){
				$this->load->model('m_cliente_movil');
				$bduser['user']=$user;
				$mcuenta=$this->m_cliente_movil->mcuenta($bduser);
				$banco=$this->m_cliente_movil->bancoscli();
	
				$salida='<table id="table" class="w3-table-all w3-hoverable w3-centered">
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
				<td><a onclick="elimcuenta($(\'#'.$id.'\').val());return false;"><img src="../img/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
				</tr>';
				}
				$salida.='</table><br>
				<a onclick="w3.show(\'#registrarcuenta\')"><img src="../img/registrar.png" alt="Registrar" title="Registrar" style="width:30px;height:30px;border:0;"></a>
				
				<div id=\'registrarcuenta\' style="display:none" >
				<br>
				<table id="table" class="w3-table-all w3-centered w3-hoverable">
				
				<tr>
					<td class="w3-barras">Banco</td>
					<td><select class="w3-select" id="banco">
						<option value="" selected disable>Seleccione</option>';
						foreach ($banco as $dtbanco) {
							$salida.='<option value="'.$dtbanco['cod_banc'].'">'.$dtbanco['nomb_banc'].'</option>';
						} 
						$salida.='</select></td>
				</tr>
				<tr>
					<td class="w3-barras">Cuenta</td>
					<td><input class="w3-input" type="text" id="cuenta" maxlength="20" placeholder="Solo 20 Digitos"></td>
				</tr>
				</table><br>
					
				<button onclick="regcuenta();" class="w3-button w3-green w3-hover-white w3-border w3-hover-border-green">Procesar</button>
				</div>';
	
				echo $salida;
			}

			public function regcuenta(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$user=$this->input->post('cliente');
				$banco=$this->input->post('banco');
				$cuenta=$this->input->post('cuenta');
				$data=array(
					'user' => $user,
					'cuenta' => $cuenta,
					'banco' => $banco
				);
				$resp=$this->m_cliente_movil->regcuenta($data);
				echo '<script>swal(\':)\',\'Su cuenta se registro con exito!\',\'success\');</script>';
				$this->vistacuentas($user);
			}

			public function eliminarcuenta(){
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$id=$this->input->post('id');
				$user=$this->input->post('cliente');
				$data['id']=$id;
				$this->m_cliente_movil->elimcuenta($data);
				$this->vistacuentas($user);

			}

			public function bancos_movil() {
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$user=$this->input->post('cliente');
				$bduser['user']=$user;
				$bd1 = $this->m_cliente_movil->mcuenta($bduser);
				$bd2 = $this->m_cliente_movil->bancos();

				$bancocli='';
				$bancocli.='<option value="" disabled selected>Seleccione</option>';
				foreach ($bd1 as $dt1) {
					$bancocli.='<option value="'.$dt1['cod_banc'].'">'.$dt1['nomb_banc'].'</option>';
				}

				$bancos='';
				$bancos.='<option value="" disabled selected>Seleccione</option>';
				foreach ($bd2 as $dt2) {
					$bancos.='<option value="'.$dt2['cod_banc'].'">'.$dt2['nomb_banc'].'</option>';
				}

				$resp=array(
					'bancocli' => $bancocli,
					'banco' => $bancos
				);

				echo json_encode($resp);

			}

			public function listadobanco_movil() {
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$user=$this->input->post('cliente');
				$this->mostrar_historialpagos($user);
			}

			public function mostrar_historialpagos($user){
			
				$this->load->model('m_cliente_movil');
				$bduser['user']=$user;
				$historialpagos=$this->m_cliente_movil->historial_pagos($bduser);
				$valnoenvia=$this->m_cliente_movil->valnoenvia2($bduser);	
	
				
				$salida='<p class="w3-barras" style="font-size: 16px;">Ultimo 10 Movimientos: </b><br>
	
				<table id="table" class="w3-table-all w3-hoverable w3-left-align">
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
				  $salida.='<td><a onclick="enviarpago($(\'#'.$elim_id_pago.'\').val());"><img src="../img/cobrado.png" alt="Enviar" title="Enviar" style="width:16px;height:16px;border:0;"></a></td>
	
				  <td><a onclick="elim_pago($(\'#'.$elim_id_pago.'\').val());return false;"><img src="../img/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>';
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
			<label class="w3-xlarge">Clic para enviar su pago con éxito. <img src="../img/cobrado.png" alt="Enviar" title="Enviar" style="width:50px;height:50px;border:0;"></label></b>
		  </div>';
				 }
	
				 echo $salida;
			}

			public function eliminarpago() {
				Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
				Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
				Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
				$this->load->model('m_cliente_movil');
				$id = $this->input->post("elim_id_pago");
				$user=$this->input->post('cliente');
				$data['id']=$id;
				$this->m_cliente_movil->eliminarpago($data);
				$this->mostrar_historialpagos($user);
	
				}

	
				function instalar(){
					
				
					if (!$this->db->table_exists('tem_mpedido')) {
						$mSQL="		
						CREATE TABLE tem_mpedido (
						id_pedido INT(11)     NOT NULL AUTO_INCREMENT,
						id_med    VARCHAR(15) NOT NULL DEFAULT '',
						cod_cli   VARCHAR(5)  NOT NULL DEFAULT '',
						cant      INT(11)     NOT NULL,
						PRIMARY KEY (id_pedido),
						INDEX FK_tem_pedido_scli (cod_cli),
						INDEX FK_tem_pedido_sinv (id_med)
						)
						ENGINE=MyISAM";
						$this->db->query($mSQL);
					}
			
					if (!$this->db->table_exists('mecli')) {
						$mSQL="		
						CREATE TABLE mecli (
						cliente 	VARCHAR(5) NOT NULL COMMENT 'Id Origen',
						tabla   	VARCHAR(15) NULL DEFAULT '',
						descrip 	VARCHAR(255) NOT NULL,
						codbanc 	CHAR(3) NOT NULL,
						tipo_op 	CHAR(2) NULL,
						monto   	DECIMAL(19,2) NULL,
						numero  	VARCHAR(30) NOT NULL,
						fbanco  	DATE NOT NULL,
						status  	CHAR(1) NULL DEFAULT 'A' COMMENT 'Abierto,  Cerrado, Nulo',
						usuario 	VARCHAR(20) NULL,
						sigue   	DATE NULL,
						fecha   	TIMESTAMP NOT NULL DEFAULT current_timestamp(),
						bancocli    VARCHAR(30) NOT NULL,
						respuesta   MEDIUMTEXT NULL,
						frespuesta  DATETIME NULL,
						mdolar      DECIMAL(10,2) NULL DEFAULT '0.00',
						id      	INT(11) NOT NULL AUTO_INCREMENT,
						PRIMARY KEY (id),
						INDEX   FK_wecli_scli (cliente) 
						)
						ENGINE=MyISAM
						ROW_FORMAT=DYNAMIC";
						$this->db->query($mSQL);
					}
			
					if (!$this->db->table_exists('mfac')) {
						$mSQL="		
						CREATE TABLE `mfac` (
							`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
							`fecha` DATE NULL DEFAULT '0000-00-00',
							`vence` DATE NULL DEFAULT NULL,
							`vd` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`cod_cli` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`rifci` CHAR(13) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`nombre` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`direc` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`dire1` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`referen` CHAR(12) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`totals` DECIMAL(18,2) NULL DEFAULT NULL,
							`iva` DECIMAL(18,2) NULL DEFAULT NULL,
							`totalg` DECIMAL(18,2) NULL DEFAULT NULL,
							`status` CHAR(1) NOT NULL DEFAULT 'T' COLLATE 'utf8_general_ci',
							`observa` CHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`observ1` CHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`cajero` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`peso` DECIMAL(17,2) NULL DEFAULT NULL,
							`factura` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`snte` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`usuario` CHAR(12) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`estampa` DATE NULL DEFAULT NULL,
							`hora` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`transac` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`zona` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`ciudad` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`presup` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`anticipo` DOUBLE(17,2) NULL DEFAULT '0.00',
							`entregar` DATE NULL DEFAULT '0000-00-00',
							`numant` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
							`ftoma` DATE NULL DEFAULT '0000-00-00',
							`fenvia` DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido',
							`faplica` DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos',
							`reserva` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
							`id` INT(11) NOT NULL AUTO_INCREMENT,
							`bultos` INT(10) NULL DEFAULT '1',
							`autoriza` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
							`producir` CHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Enviar a Produccion' COLLATE 'utf8_general_ci',
							`ordprod` VARCHAR(8) NOT NULL DEFAULT '' COMMENT 'Nro de orden de Produccion' COLLATE 'utf8_general_ci',
							`impresa` VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa' COLLATE 'utf8_general_ci',
							`lat` FLOAT NULL DEFAULT NULL,
							`lon` FLOAT NULL DEFAULT NULL,
							`acc` FLOAT NULL DEFAULT NULL,
							`cprecio` CHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
							`prepara` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
							`imprepa` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
							`fprepa` DATETIME NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
							`fimpre` DATETIME NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
							`impfis` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Si esta en fisico' COLLATE 'utf8_general_ci',
							`preparador` INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
							`errores` INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
							`piquero` VARCHAR(20) NULL DEFAULT NULL COMMENT 'Usuario piquero' COLLATE 'utf8_general_ci',
							`piqini` DATETIME NULL DEFAULT NULL COMMENT 'inicio de pique',
							`piqfin` DATETIME NULL DEFAULT NULL COMMENT 'fin de pique',
							`descuento` DECIMAL(10,2) NULL DEFAULT '0.00',
							`aprobado` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Aprobado por supervisor' COLLATE 'utf8_general_ci',
							`hautoriza` DATETIME NULL DEFAULT NULL COMMENT 'Hora de autorizacion',
							`promotor` VARCHAR(5) NULL DEFAULT NULL COMMENT 'Promotor' COLLATE 'utf8_general_ci',
							`unidades` DECIMAL(10,2) NULL DEFAULT '0.00',
							PRIMARY KEY (`id`) ,
							UNIQUE INDEX `numero` (`numero`) ,
							INDEX `factura` (`factura`) ,
							INDEX `cliente` (`cod_cli`) 
						)
						COLLATE='utf8_general_ci'
						ENGINE=MyISAM;
						
						";
						$this->db->query($mSQL);
					}
			
			
					if (!$this->db->table_exists('itmfac')) {
						$mSQL="		
						CREATE TABLE `itmfac` (
							`tipoa`   CHAR(1) NULL ,
							`numa`    CHAR(8) NOT NULL ,
							`codigoa` CHAR(15) NOT NULL,
							`desca`   CHAR(45) NULL,
							`cana`    DECIMAL(12,3) NOT NULL,
							`preca`   DECIMAL(19,2) NULL,
							`tota`    DECIMAL(19,2) NOT NULL,
							`iva`     DECIMAL(6,2) NULL,
							`fecha`   DATE NOT NULL,
							`vendedor` CHAR(5) NULL,
							`costo` DECIMAL(19,2) NULL,
							`entregado` DECIMAL(13,2) NULL,
							`pos` INT(3) NULL,
							`pvp` DECIMAL(19,2) NULL,
							`comision` DECIMAL(5,2) NULL,
							`cajero` CHAR(5) NULL,
							`mostrado` DECIMAL(19,2) NULL,
							`usuario` CHAR(12) NULL,
							`estampa` DATE NULL,
							`hora` CHAR(8) NULL,
							`transac` CHAR(8) NULL,
							`id` INT(11) UNSIGNED NULL AUTO_INCREMENT,
							`dxapli` VARCHAR(20) NULL COMMENT 'descuento por aplicar',
							`producido` DECIMAL(12,3) NULL COMMENT 'Cantidad producida',
							`lote` VARCHAR(12) NULL COMMENT 'Lote',
							`bonifica` DECIMAL(12,3) NULL COMMENT 'Bonificacion por unidades',
							`combo` VARCHAR(15) NULL COMMENT 'Codigo del Combo',
							PRIMARY KEY (`id`),
							INDEX `codigo` (`codigoa`),
							INDEX `numa` (`numa`, `codigoa`)
						)
						ENGINE=MyISAM";
						$this->db->query($mSQL);
					}
			
					
			
				}

				

}
