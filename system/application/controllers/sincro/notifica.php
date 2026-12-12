<?php
// Es necesario para que funciona las siguiesnte slibrerias de pear
// pear install Mail
// pear install Net_SMTP
// pear install Mail_mime
// pear install Auth_SASL

date_default_timezone_set('America/Caracas');
class Notifica extends controller {

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->config->load('notifica');
		$this->error='';
		$this->adjuntos=null;
		$this->embededimage=array();
		$this->msj='';
		$this->tipo='txt';
		$this->nmonit=true; //Colocar en false para obmitir el mensaje de cuenta no monitoreada
		$this->instalar();
	}

	function index(){
		$this->datasis->modulo_id('923',1);
		$list[]=anchor('sincro/notifica/sms','Mensajes SMS');
		$list[]=anchor('sincro/notifica/email','E-Mail');
		$attributes = array('class' => 'boldlist','id'    => 'mylist');
		$out=ul($list, $attributes);

		$data['content'] = $out;
		$data['title']   = '<h1>Env&iacute;os de mensajes</h1>';
		$data['head']    = '';
		$this->load->view('view_ventanas', $data);
	}

	function sms(){
		$this->datasis->modulo_id('923',1);
		$this->rapyd->load('dataform');

		$form = new DataForm('sincro/notifica/sms/process');

		$form->codigo = new dropdownField('N&uacute;mero', 'codigo');
		$form->codigo->option('414','0414');
		$form->codigo->option('424','0424');
		$form->codigo->rule = 'required';
		$form->codigo->style = 'width:80px';

		$form->numero = new inputField('N&uacute;mero', 'numero');
		$form->numero->rule = 'numeric|required|max_length[7]|min_length[7]';
		$form->numero->maxlength =7;
		$form->numero->size =10;
		$form->numero->in = 'codigo';

		$form->msg = new textareaField('Mensaje', 'msg');
		$form->msg->rule = 'required|max_length[104]';
		$form->msg->rows = 6;
		$form->msg->cols = 20;

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		if ($form->on_success()){
			$cod=$form->codigo->newValue;
			$num=$form->numero->newValue;
			$msg=$form->msg->newValue;

			$rt=$this->_enviar($cod,$num,$msg);

			if(!$rt){
				$form->error_string=$this->error;
				$form->build_form();
				$salida=$form->output.br();
			}else{
				$salida=$form->output.br().'Tu mensaje ha sido enviado satisfactoriamente';
			}
		}else{
			$salida=$form->output;
		}

		$this->rapyd->jquery[]='$(".inputnum").numeric(".");';
		$data['content'] = $salida;
		$data['title']   = '<h1>Env&iacute;os de mensajes de texto SMS</h1>';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function email(){
		$this->datasis->modulo_id('923',1);
		$this->rapyd->load('dataform');

		$form = new DataForm('sincro/notifica/email/process');

		$form->to = new inputField('Destinatario', 'to');
		$form->to->rule = 'valid_emails|required';
		//$form->to->maxlength =7;
		//$form->to->size =20;

		$form->subject = new inputField('Asunto', 'subject');
		//$form->subject->size =20;

		$form->body = new textareaField('Mensaje', 'body');
		$form->body->rule = 'required';

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		if ($form->on_success()){
			$to      = $form->to->newValue;
			$subject = (empty($form->subject->newValue)) ? 'Sin asunto' : $form->subject->newValue;
			$body    = $form->body->newValue;

			$rt=$this->_mail($to,$subject,$body);

			if(!$rt){
				$form->error_string=$this->error;
				$form->build_form();
				$salida=$form->output.br();
			}else{
				$salida=$form->output.br().'Tu mensaje ha sido enviado satisfactoriamente';
			}
		}else{
			$salida=$form->output;
		}

		$this->rapyd->jquery[]='$(".inputnum").numeric(".");';
		$data['content'] = $salida;
		$data['title']   = '<h1>Env&iacute;os de correos electr&oacute;nicos</h1>';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function bashmail($to,$subject=null,$body=null){
		session_write_close();
		if(empty($subject) ||empty($body)){
			echo 'Faltan parametros';
			return true;
		}

		$to      = urldecode($to);
		$subject = urldecode($subject);
		$body    = urldecode($body);
		//echo "Para: ${to}. Sujeto: ${subject}. Cuerpo: ${body}";

		if($this->secu->es_shell()){
			$rt=$this->_mail($to,$subject,$body);
			if(!$rt){
				echo $this->error;
				return true;
			}else{
				echo 'Tu mensaje ha sido enviado satisfactoriamente';
				return false;
			}
		}else{
			echo 'Este metodo solo se puede ejecutar por bash';
		}
	}

	function _enviar($cod,$num,$msg){
		if($cod=='414' or $cod=='424'){
			$rt=$this->_movistar($cod,$num,$msg);
		}elseif($cod=='412'){
			$rt=$this->_digitel($cod,$num,$msg);
		}elseif($cod=='416' or $cod=='426'){
			$rt=$this->_movilnet($cod,$num,$msg);
		}else{
			$this->error='M&eacute;todo no definido para ese c&oacute;digo';
			$rt=false;
		}
		return $rt;
	}

	function eventos(){
		$this->datasis->modulo_id('923',1);

		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();

		$filter = new DataFilter('Filtro de Eventos', 'eventos');

		$filter->nombre = new inputField('Nombre del evento', 'nombre');
		$filter->nombre->size=15;
		$filter->nombre->maxsize=12;

		$filter->activo = new dropdownField('Activos','activo');
		$filter->activo->option('','Todos');
		$filter->activo->option('S','S&iacute;' );
		$filter->activo->option('N','No');

		$filter->buttons('reset','search');
		$filter->build();

		$grid = new DataGrid('Eventos programados');
		$grid->per_page = 10;

		$uri = anchor('sincro/notifica/dataediteventos/show/<#id#>','<#nombre#>');
		$ur2 = anchor('sincro/notifica/testejecutor/<#id#>','Probar');
		$grid->column_orderby('Nombre'      ,$uri,'nombre');
		$grid->column_orderby('Activo'      ,'activo','activo');
		$grid->column_orderby('Fecha'        ,'<dbdate_to_human><#fechahora#></dbdate_to_human>','fechahora');
		$grid->column_orderby('Concurrencia' ,'concurrencia'  ,'concurrencia');
		$grid->column_orderby('U. Ejecuci&oacute;n','disparo','disparos');
		$grid->column(''      ,$ur2);
		$grid->add('sincro/notifica/dataediteventos/create');
		$grid->build();

		$data['content'] = $filter->output.$grid->output;
		$data['title']   = heading('Gestor de eventos');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function ejecutor(){
		session_write_close();
		if($this->secu->es_shell()){
			$mSQL='SELECT *,UNIX_TIMESTAMP(`disparo`) AS utime FROM eventos WHERE activo="S" AND concurrencia<>"I"';
			$query = $this->db->query($mSQL);
			$time=time();
			$not  =0;
			$far  =0;
			if ($query->num_rows() > 0){
				foreach ($query->result() as $__row){
					$__codigo = $__row->nombre;
					switch($__row->concurrencia){
						case 'D':
							$tt=24*3600;
							$far=1;
							break;
						case 'S':
							$tt=7*24*3600;
							break;
						case 'M':
							$fect = explode('-',substr($__row->fechahora,0,10));
							$hor  = explode(':',substr($__row->fechahora,11  ));
							if($__row->utime>0){
								$tt=mktime(intval($hor[0]),intval($hor[1]), intval($hor[2]), date('n',$__row->utime)+1,intval($fect[2]))-$__row->utime;
							}else{
								$tt=30*24*3600;
							}
							break;
						case 'A':
							$tt=365*24*3600;
							break;
						default:
							$tt=0;
					}

					if($time-$__row->utime>=$tt){
						$error=0;
						$pte=explode(' ',$__row->fechahora);
						$pte=explode(':',$pte[1]);
						$this->updfecha = date('Y-m-d H:i:s',mktime($pte[0], $pte[1], $pte[2],date('n'),date('j')));
						$this->utime    = $__row->utime;

						$activa=$this->meval($__row->activador);
						if($activa){

							$msj=$this->meval($__row->accion);
							if(empty($msj) && is_null($this->adjuntos)) continue;

							preg_match_all("/(?<para>[0-9]{4}\-[0-9]{7})/" ,$__row->para,$matches);
							$telefonos= $matches['para'];
							if(count($telefonos)>0){
								foreach($telefonos as $telefono){
									$telef=explode('-',$telefono);
									$rt=$this->_enviar($telef[0],$telef[1],$msj);
									if(!$rt){
										echo "Error enviando mensaje al telefono $telef[0]-$telef[1] \n";
										$error++;
									}
								}
							}

							preg_match_all("/(?<para>[\w-\.]+@([\w-]+\.)+[\w-]{2,4})/" ,$__row->para,$matches);
							$correos  = $matches['para'];

							$titulo=$this->datasis->traevalor('TITULO1');
							if(count($correos)>0){
								foreach($correos as $correo){
									$rt=$this->_mail($correo,'Notificacion ProteoERP::'.$titulo,$msj);
									if(!$rt){
										echo $this->error."Error enviando correo ${correo} \n";
										logusu('notifica',"${__codigo}:: ".$this->error."Error enviando correo ${correo}");
										$error++;
									}else{
										logusu('notifica',"${__codigo}:: Correo ${correo} enviado");
									}
								}
							}

							if($error==0){
								$not++;
								if(!empty($__row->postaccion)){
									$prt=$this->meval($__row->postaccion);
								}
							}
							//echo $msj.' '.strlen($msj);
						}

						if($error==0){
							$updfecha = $this->db->escape($this->updfecha);
							$this->db->simple_query("UPDATE eventos SET disparo=${updfecha} WHERE id=".$__row->id);
						}
						$this->adjuntos = null;
						$this->embededimage=array();
					}
				}
			}
			echo "Se enviaron ${not} notificaciones \n";
		}
	}

	function testejecutor($id){
		$id = intval($id);
		if($id>0){
			$this->adjuntos = null;
			$this->embededimage=array();

			$mSQL  = "SELECT *,UNIX_TIMESTAMP(`disparo`) AS utime FROM eventos WHERE id=${id}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$__row = $query->row();
				$this->utime    = $__row->utime;

				$activa = $this->meval($__row->activador);
				$msj    = $this->meval($__row->accion);

				if($this->tipo=='html'){
					if(count($this->embededimage)>0){
						foreach($this->embededimage as $adj){
							if(!empty($adj[0])){
								$strbus = 'cid:'.$adj[4];

								if(defined('PHP_MAJOR_VERSION') && PHP_MAJOR_VERSION>=7){
									$strrem = 'data:'.$adj[1].';base64,'.$adj[0];
								}else{
									$strrem = 'data:'.$adj[1].';base64,'.base64_encode(file_get_contents($adj[0]));
								}


								$msj = str_replace($strbus,$strrem,$msj);
								//$mailer->AddEmbeddedImage($adj[0],$adj[4],$adj[2]);
							}
						}
					}

					$pos = strpos($msj, '<html>');
					if($pos === false){
						$hbody = '<!DOCTYPE html><html><head><title></title>';
						$hbody.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />';
						$hbody.= '</head>';
						$hbody.= '<body style=\'background-color:#FFFFFF\'>';
						$hbody.= $msj;
						$hbody.= '</body></html>';

						$msj = $hbody;
					}
				}else{
					$hbody = '<!DOCTYPE html><html><head><title></title>';
					$hbody.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />';
					$hbody.= '</head>';
					$hbody.= '<body><pre>';
					$hbody.= $msj;
					$hbody.= '</pre></body></html>';

					$msj = $hbody;
				}

				echo $msj;
			}else{
				echo 'Notificacion no encontrada';
			}
		}
	}

	function meval($code){
		return eval($code);
	}

	function dataediteventos(){
		$this->datasis->modulo_id('923',1);
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Programador de eventos', 'eventos');
		$edit->pre_process('insert','_pre_insert');
		$edit->back_url = site_url('sincro/notifica/eventos');

		$edit->nombre = new inputField('Nombre del evento','nombre');
		$edit->nombre->rule='max_length[100]';
		$edit->nombre->maxlength =100;

		$edit->comenta = new inputField('Comentario','comenta');
		$edit->comenta->rule='max_length[100]';
		$edit->comenta->maxlength =100;

		$edit->activo = new dropdownField('Activo','activo');
		$edit->activo->rule = 'required|max_length[1]';
		$edit->activo->option('','Seleccionar');
		$edit->activo->option('S','S&iacute;' );
		$edit->activo->option('N','No');

		$edit->fechahora = new dateField('Fecha de arranque','fechahora','d/m/Y H:i:s');
		$edit->fechahora->rule='chfecha|max_length[19]';
		$edit->fechahora->size =20;
		$edit->fechahora->insertValue=date('Y-m-d H:i:s');
		$edit->fechahora->calendar=false;
		$edit->fechahora->maxlength =19;
		$edit->fechahora->autocomplete=false;
		$edit->fechahora->append('Si el evento tiene concurrencia se va a ejecutar desde la fecha data a la misma hora');

		$edit->concurrencia = new dropdownField('Concurrencia','concurrencia');
		$edit->concurrencia->option('D','Diaria' );
		$edit->concurrencia->option('S','Semanal');
		$edit->concurrencia->option('M','Mensual');
		$edit->concurrencia->option('A','Anual'  );
		$edit->concurrencia->option('F','Funci&oacute;n activadora');
		$edit->concurrencia->option('I','Disparador');
		$edit->concurrencia->rule='max_length[1]';

		$edit->trigger = new dropdownField('Disparador','trigger');
		$edit->trigger->option(''         ,'No aplica' );
		$edit->trigger->option('post_sfac','Despues de facturar' );
		$edit->trigger->option('post_prmo','Despues otros mov. banc');
		$edit->trigger->option('post_snte','Despues de NE Cliente');

		$edit->activador = new textareaField('Funcion activadora','activador');
		$edit->activador->cols = 70;
		$edit->activador->rows = 6;

		$edit->para = new textareaField('Destinatarios','para');
		$edit->para->cols = 70;
		$edit->para->rows = 3;
		$edit->para->append(br().'Correos electr&oacute;nicos o n&uacute;mero de tel&eacute;fonos, Ej 9999-9999999 correo@dominio.com');

		$edit->accion = new textareaField('Acci&oacute;n','accion');
		$edit->accion->cols = 70;
		$edit->accion->rows = 8;

		$edit->postaccion = new textareaField('Post- Acci&oacute;n','postaccion');
		$edit->postaccion->cols = 70;
		$edit->postaccion->rows = 5;

		$edit->disparo = new dateField('Fecha de la &uacute;ltima ejecuci&oacute;n','disparo','d/m/Y H:i:s');
		$edit->disparo->rule = 'chfecha|max_length[19]';
		$edit->disparo->size = 20;
		$edit->disparo->insertValue=date('Y-m-d H:i:s');
		$edit->disparo->calendar  = false;
		$edit->disparo->maxlength = 19;
		$edit->disparo->autocomplete=false;
		$edit->disparo->when=array('show','modify');

		$edit->usuario  = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa  = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->buttons('modify', 'save', 'undo', 'delete', 'back');
		$edit->build();
		/*$this->rapyd->jquery[]='$("#fechahora").AnyTime_picker({
			format: "%d/%m/%Y %H:%i:%s%#",
			formatUtcOffset: "%: (%@)",
			hideInput: true,
			labelHour: "Horas",
			labelMinute: "Minutos",
			labelMonth: "Mes",
			labelSecond: "Segundos",
			labelYear: "A&ntilde;o",
			labelDayOfMonth: "D&iacute;a del mes",
			dayAbbreviations:Array("Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa", "Do"),
			monthAbbreviations: Array("Ene", "Feb", "Mar", "Abr", "Mayo", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"),
			monthNames: Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"),
			placement: "inline",
			labelTitle: "Seleccione el d&iacute;a y la hora"
		});';*/

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head().style('anytimec.css').script('plugins/anytimec.js');
		$data['title']   = heading('Programador de eventos');
		$this->load->view('view_ventanas', $data);
	}

	function _pre_insert($do){
		$codigo = $do->get('nombre');
		$fecha  = $do->get('fechahora');
		$do->set('disparo',$fecha );
		logusu('notifica',"EVENTO $codigo CREADO");
	}

	function _movistar($codigo,$numero,$msg){
		$host ='https://sms.mipunto.com/servlet/ServletAutenticacion';

		$usr  = $this->config->item('movistar_usr'); //usuario en mipunto.com
		$clave= $this->config->item('movistar_pwd'); //clave   en mipunto.com

		$data = array(
			'urlExito'         => '/punto_movil/sms/expressSend.do?option=showExpressSend&urlExito=expressSend.do?option=showExpressSend',
			'urlError'         => '/punto_movil/sms/index.jsp',
			'urlAutenticacion' => '/punto_movil/sms/index.jsp',
			'option'           => '',
			'login'            => $usr,
			'password'         => $clave,
			'login_cookie'     => '1',
			'from'             => 'index',
			'imageField.x'     => '28',
			'imageField.y'     => '7'
		);

		$cookie = tempnam(sys_get_temp_dir(), 'mipunto');
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $host);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
		curl_setopt($ch, CURLOPT_COOKIEJAR , $cookie);
		curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
		curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.3) Gecko/20070309 Firefox/2.0.0.3');
		$output = curl_exec($ch);
		$error  = curl_errno($ch);
		$this->error=curl_error($ch);
		curl_close($ch);

		if($error==0){
			if (preg_match("/Ha ocurrido el siguiente error/i", $output)) {
				$this->error='Usuario o clave incorrecta';
				$error=1;
			}
		}
		//$info  = curl_getinfo($ch);

		if($error==0){
			$data = array(
				'exMessage'     => substr($msg,0,103),
				'exCountryCode' => '+58',
				'exCityCode'    => $codigo,
				'exCellNumber'  => $numero
			);
			$data['count']=strlen($data['exMessage']);

			$host ='https://sms.mipunto.com/punto_movil/sms/expressSend.do?option=expressSend';
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $host);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);

			$output = curl_exec($ch);
			$error  = curl_errno($ch);
			$this->error=curl_error($ch);
			curl_close($ch);
			unlink($cookie);

			if($error==0){
				if (preg_match("/Tu mensaje ha sido enviado satisfactoriamente/i", $output)) {
					return true;
				}else{
					$this->error='Tu mensaje no se pudo enviar, por favor intente mas tarde';
				}
			}
			//echo '<pre>'.htmlspecialchars($output).'</pre>';
		}
		return false;
	}

	function _movilnet($codigo,$numero,$msg){
		$this->error='M&eacute;todo no definido';
		return false;
	}

	function _digitel($codigo,$numero,$msg){
		$this->error='M&eacute;todo no definido';
		return false;
	}

	function mailimage($file,$alt='',$c_type='application/octet-stream',$name='',$isfile=true,$content_id=null){
		if(empty($content_id)){
            $content_id = md5(uniqid(time()));
        }
		$this->embededimage[]=array($file,$c_type,$name,$isfile,$content_id);
		return "<img alt='${alt}' src='cid:${content_id}' />";
	}

	function _mail($to,$subject,$body,$reply=''){
		$this->load->library('mailer');

		$mailer = new PHPMailer;
		//$mailer->SMTPDebug = 3;
		$mailer->SMTPOptions = array(
			'ssl' => array(
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true
			)
		);

		$mailer->isSMTP();

		$from = $this->config->item('mail_smtp_from');
		$host = $this->config->item('mail_smtp_host');
		$secu = $this->config->item('mail_smtp_secure');

		//Soporte para configuracion legado
		if($secu===false){
			$pattern = '/<?(?P<secu>[a-zA-Z0-9]+):\/\/(?P<host>[a-zA-Z0-9-\.]+)>?/';
			if(preg_match($pattern,$host,$match)>0){
				$secu = $match['secu'];
				$host = $match['host'];
			}

		}

		$mailer->SMTPAuth   = true;
		$mailer->Host       = $host;
		$mailer->SMTPSecure = $secu;
		$mailer->Username   = $this->config->item('mail_smtp_usr');
		$mailer->Password   = $this->config->item('mail_smtp_pwd');
		$mailer->Port       = $this->config->item('mail_smtp_port');

		$pattern = '/<?(?P<mail>([a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+))>?/';
		if(preg_match($pattern,$from,$match)){
			$emailfrom = $match['mail'];
			$fromquien = trim(preg_replace($pattern,'',$from));

			if(!empty($reply)){
				if(is_array($reply)){
					$mailer->addReplyTo($reply[0],$reply[1]);
					$mailer->Sender = $reply[0];
				}else{
					$mailer->addReplyTo($reply);
					$mailer->Sender = $reply;
				}
			}

			$mailer->setFrom($emailfrom ,$fromquien);

			$mailer->addAddress($to);

			$mailer->Subject = $subject;

			if($this->tipo=='html'){
				$mailer->isHTML(true);
				if(count($this->embededimage)>0){
					foreach($this->embededimage as $adj){
						if(defined('PHP_MAJOR_VERSION') && PHP_MAJOR_VERSION>=7){
							$mailer->addStringEmbeddedImage(base64_decode($adj[0]),$adj[4],$adj[2], 'base64', 'image/png');
						}else{
							$mailer->AddEmbeddedImage($adj[0],$adj[4],$adj[2]);
						}
					}
				}
				$pos = strpos($body, '<!DOCTYPE html><html>');
				if($pos === false){
					$hbody = '<!DOCTYPE html><html><head><title></title>';
					$hbody.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />';
					$hbody.= '</head>';
					$hbody.= '<body  style="background-color:white">';
					$hbody.= $body;
					$hbody.= '</body></html>';
					$mailer->Body = $hbody;
				}else{
					$mailer->Body = $body;
				}

				if($this->nmonit){
					$mailer->AltBody = "\n\nEsta es una cuenta de correo no monitoreada. Por favor no responda o reenvíe mensajes a esta cuenta.";
				}
			}else{
				if($this->nmonit){
					$body .= "\n\nEsta es una cuenta de correo no monitoreada. Por favor no responda o reenvíe mensajes a esta cuenta.";
				}
				$mailer->Body = $body;
			}

			if(!$mailer->send()){
				$this->error = 'Mailer Error: ' . $mailer->ErrorInfo;
				return false;
			}else{
				return true;
			}
		}else{
			$this->error = 'Remitente invalido '.$from;
			return false;
		}
	}

	function _mailPear($to,$subject,$body){
		if(!@include_once 'Mail.php'){
			$this->error='Problemas al cargar la clase Mail, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			return false;
		}
		if(!@include_once 'Mail/mime.php'){
			$this->error='Problemas al cargar la clase Mail_mime, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			return false;
		}

		$message = new Mail_mime();

		$from = $this->config->item('mail_smtp_from');
		$host = $this->config->item('mail_smtp_host');
		$port = $this->config->item('mail_smtp_port');
		$user = $this->config->item('mail_smtp_usr');
		$pass = $this->config->item('mail_smtp_pwd');

		$extraheaders =  array (
			'From'    => $from,
			'To'      => $to,
			'Subject' => $subject
		);

		if(count($this->embededimage)>0){
			foreach($this->embededimage as $adj){
				$message->addHTMLImage($adj[0],$adj[1],$adj[2],$adj[3],$adj[4]);
			}
		}

		if(is_array($this->adjuntos)){
			foreach($this->adjuntos as $adj){
				$message->addAttachment($adj);
			}
		}

		$parr=array (
			'host'     => $host,
			'port'     => $port,
			'auth'     => true,
			'username' => $user,
			'password' => $pass
		);

		if($this->tipo=='html'){
			$hbody = '<!DOCTYPE html><html><head><title></title>';
			$hbody.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />';
			$hbody.= '</head>';
			$hbody.= '<body>';
			$hbody.= $body;
			$hbody.= '</body></html>';
			$message->setHTMLBody($hbody);
			if($this->nmonit){
				$message->setTXTBody("\n\nEsta es una cuenta de correo no monitoreada. Por favor no responda o reenvíe mensajes a esta cuenta.");
			}
		}else{
			if($this->nmonit){
				$body .= "\n\nEsta es una cuenta de correo no monitoreada. Por favor no responda o reenvíe mensajes a esta cuenta.";
			}
			$message->setTXTBody($body);
		}
		$sbody = $message->get();
		$headers = $message->headers($extraheaders);

		$smtp = Mail::factory('smtp',$parr);
		$mail = $smtp->send($to, $headers, $sbody);
		if (PEAR::isError($mail)) {
			$this->error=$mail->getMessage();
			return false;
		} else {
			return true;
		}
	}

	function _traermonventas($id=null){
		if(is_null($id)) return null; else $id=$this->db->escape($id);

		$config=$this->datasis->damerow("SELECT proveed,grupo,puerto,proteo,url,usuario,clave,tipo,depo,margen1,margen2,margen3,margen4,margen5 FROM b2b_config WHERE id=$id");
		if(count($config)==0) return null;

		$er=0;
		$this->load->helper('url');
		$server_url = reduce_double_slashes($config['url'].'/'.$config['proteo'].'/'.'rpcserver');

		$this->load->library('xmlrpc');
		$this->xmlrpc->xmlrpc_defencoding=$this->config->item('charset');
		//$this->xmlrpc->set_debug(TRUE);
		$puerto= (empty($config['puerto'])) ? 80 : $config['puerto'];

		$this->xmlrpc->server($server_url , $puerto);
		$this->xmlrpc->method('montven');

		$fecha   = date('Ymd');
		$request = array($fecha,'****');
		$this->xmlrpc->request($request);

		if (!$this->xmlrpc->send_request()){
			memowrite($this->xmlrpc->display_error(),'notifica');
			return null;
		}else{
			$res=$this->xmlrpc->display_response();
			return $res;
		}
		return null;
	}

	function _get_cacatua($nombre=null){
		if(empty($nombre)) return false;

		$this->db->select(array('indices'));
		$this->db->from('cacatua');
		$this->db->where('nombre',$nombre);

		$query = $this->db->get();
		if ($query->num_rows() > 0){
			$row = $query->row();
			$rt=unserialize($row->indices);
			return $rt;
		}
		return false;
	}

	function _set_cacatua($nombre,$indices){
		if(empty($nombre) || empty($indices)) return false;
		$dbind=$this->db->escape(serialize($indices));
		$dbnom=$this->db->escape($nombre);

		$mSQL="REPLACE INTO cacatua (nombre,indices) VALUES (${dbnom} , ${dbind})";
		$rt=$this->db->simple_query($mSQL);
		return !$rt;
	}

	//Para enviar formatos y reportes.
	function sendmail($type='text'){
		$to     = $this->input->post('fcorreo');
		$subject= $this->input->post('fasunto');
		$body   = $this->input->post('fbody');

		if(preg_match_all('/(?P<correos>[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6})/i', $to, $matches)){
			$to = $matches['correos'];
		}else{
			$rt['status']='B';
			$rt['msj']   ='Correos no validos';
			echo json_encode($rt);
			return '';
		}

		if(empty($body)){
			$rt['status']='B';
			$rt['msj']   ='Correos sin contenido';
			echo json_encode($rt);
			return '';
		}

		if(empty($subject)){
			$subject = 'Sin asunto';
		}

		$rt=array();
		if($type='html'){
			$this->load->library('cisimplehtmldom');
			$phtml=$this->cisimplehtmldom->getstr($body);
			if($phtml!==false){
				ob_start();
					foreach($phtml->find('img') as $element){
						$file= file_get_contents('http://localhost'.$element->src);
						$content_id = md5(uniqid(time()));
						$this->mailimage($file,$element->alt,'application/octet-stream',basename($element->src),false,$content_id);
						$element->src = 'cid:'.$content_id;
					}
					echo $phtml;
					$_html=ob_get_contents();
				@ob_end_clean();
			}else{
				$_html=$body;
			}
			$rt['prog']= '';
		}

		session_write_close();
		$ban = $this->_sendmail($to,$subject,$_html,$type);

		if($ban){
			$rt['status']='A';
			$rt['msj']   ='Correo enviado';
		}else{
			$rt['status']='B';
			$rt['msj']   =$this->error;
		}
		echo json_encode($rt);
	}

	function _sendmail($to, $subject, $body, $type='text'){
		if(!@include_once 'Mail.php'){
			$this->error='Problemas al cargar la clase Mail, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			return false;
		}
		if(!@include_once 'Mail/mime.php'){
			$this->error='Problemas al cargar la clase Mail_mime, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			return false;
		}

		$message = new Mail_mime();

		$from = $this->config->item('mail_smtp_from');
		$host = $this->config->item('mail_smtp_host');
		$port = $this->config->item('mail_smtp_port');
		$user = $this->config->item('mail_smtp_usr');
		$pass = $this->config->item('mail_smtp_pwd');

		$extraheaders =  array (
			'From'    => $from,
			'To'      => $to,
			'Subject' => $subject,
			'Content-type' => "text/html; charset=UTF-8\r\n\r\n",
		);

		foreach($this->embededimage as $adj){
			$message->addHTMLImage($adj[0],$adj[1],$adj[2],$adj[3],$adj[4]);
		}

		if(is_array($this->adjuntos)){
			foreach($this->adjuntos as $adj){
				$message->addAttachment($adj);
			}
		}

		$parr=array (
			'host'     => $host,
			'port'     => $port,
			'auth'     => true,
			'username' => $user,
			'password' => $pass
		);

		if($type=='html'){
			$message->setHTMLBody($body);
		}else{
			$message->setTXTBody($body);
		}
		$mimeparams=array();
		$mimeparams['text_encoding']='8bit';
		$mimeparams['text_charset'] ='UTF-8';
		$mimeparams['html_charset'] ='UTF-8';
		$mimeparams['head_charset'] ='UTF-8';

		$sbody   = $message->get($mimeparams);
		$headers = $message->headers($extraheaders);

		$smtp = Mail::factory('smtp',$parr);
		$mail = $smtp->send($to, $headers, $sbody);
		if (PEAR::isError($mail)) {
			$this->error=$mail->getMessage();
			return false;
		} else {
			return true;
		}
	}

	//******************************************************************
	// Notificar por Correo
	function notifact(){
		$puede = $this->datasis->traevalor('SFACMAILBATCH','Activa el envio de correos por lotes');
		if ( $puede != 'S' ) return;
		$mSQL = 'SELECT id FROM sfac WHERE envmail="N" AND fecha=curdate()';
		//$mSQL = 'SELECT id FROM sfac WHERE id = 89338';

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0 ){
			foreach ($query->result() as $itrow){
				$id = intval($itrow->id);
		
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
				$this->db->query('UPDATE sfac SET envmail="S" WHERE id='.$id);
			}
		}
	}
		

	// Calcula inventario
	function sinvprecios(){
		$this->datasis->sinvprecios(); 
		echo 'Calculo concluido';
	}

	function instalar(){
		if (!$this->db->table_exists('cacatua')) {
			$mSQL="CREATE TABLE `cacatua` (
			`nombre` VARCHAR(50) NULL,
			`indices` VARCHAR(100) NULL,
			`fecha` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (`nombre`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		if (!$this->db->table_exists('eventos')) {
			$mSQL="CREATE TABLE `eventos` (
			`id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			`nombre` varchar(100) NOT NULL,
			`comenta` varchar(100) NOT NULL COMMENT 'Comentario del evento',
			`fechahora` datetime NOT NULL,
			`activador` text NOT NULL COMMENT 'Funcion a evaluar, si devuelve verdadero se dispara',
			`concurrencia` char(1) NOT NULL COMMENT 'S semanal, D diario, H cada hora,',
			`para` tinytext NOT NULL COMMENT 'a quienes se les notifica',
			`accion` text NOT NULL,
			`disparo` datetime NOT NULL,
			`activo` char(1) NOT NULL DEFAULT 'N',
			`usuario` varbinary(10) NOT NULL,
			`estampa` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			UNIQUE KEY `nombre` (`nombre`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1 COMMENT='Tabla que guarda las acciones por eventos'";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('eventos');
		if(!in_array('postaccion',$campos)){
			$mSQL="ALTER TABLE eventos ADD COLUMN postaccion TEXT NOT NULL AFTER accion";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('trigger',$campos)){
			$mSQL="ALTER TABLE `eventos` ADD COLUMN `trigger` VARCHAR(100) NOT NULL AFTER `activador`";
			$this->db->simple_query($mSQL);
		}

	}

}
