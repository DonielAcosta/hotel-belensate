<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once 'vendor/autoload.php';

class Foliador extends Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('cidompdf');
		$this->load->plugin('numletra');
	}

	function index() {
		$this->instalar();

		$script= '
		var focfr=false;
		$(function(){
			$(".inputnum").numeric(".");
			$("#ilpag,#ipag").click(function (){
				if(focfr != false){
					var valor = $(focfr).val();
					valor = valor+$(this).text();
					$(focfr).val(valor);
					$(focfr).focus();
				}
			});

			$("#ei,#ec,#ed,#pi,#pc,#pd").blur(function(){ focfr=this; });
		});';


		$this->rapyd->load('datagrid','dataform');

		$form = new DataForm('contabilidad/foliador/index/process');
		$form->script($script);
		//$form->title('Fecha para la ejecuci&oacute;n');

		$size = 22;

		$form->desde = new inputField('Desde-Hasta', 'desde');
		$form->desde->rule='required|numeric|mayorcero';
		$form->desde->group='Numeraci&oacute;n';
		$form->desde->size=10;
		$form->desde->css_class = 'inputnum';
		$form->desde->autocomplete=false;
		$form->desde->append(' -');

		$form->hasta = new inputField('Hasta', 'hasta');
		$form->hasta->rule='required|numeric|callback_chmayor|mayorcero';
		$form->hasta->group='Numeraci&oacute;n';
		$form->hasta->size=10;
		$form->hasta->in = 'desde';
		$form->hasta->css_class = 'inputnum';
		$form->hasta->autocomplete=false;

		$form->encab = new containerField('encab','');
		$form->encab->group='Encabezado de p&aacute;gina';

		$form->ei = new inputField('ei', 'ei');
		$form->ei->size=$size;
		$form->ei->in='encab';

		$form->ec = new inputField('ec', 'ec');
		$form->ec->size=$size+30;
		$form->ec->in='encab';

		$form->ed = new inputField('ed', 'ed');
		$form->ed->size=$size;
		$form->ed->in = 'encab';
		$form->ed->insertValue = '<#lpag#> - <#pag#>';

		$form->pie = new containerField('pie','');
		$form->pie->group='Pie de p&aacute;gina';

		$form->pi = new inputField('pi', 'pi');
		$form->pi->size=$size;
		$form->pi->in='pie';

		$form->pc = new inputField('pc', 'pc');
		$form->pc->size=$size+30;
		$form->pc->in='pie';
		$form->pc->insertValue = '<#pag#> - LIBRO MAYOR '.$this->datasis->traevalor('TITULO1').' RIF. '.$this->datasis->traevalor('RIF');

		$form->pd = new inputField('pd', 'pd');
		$form->pd->size=$size;
		$form->pd->in='pie';

		$rango=range(6,24,2);
		$form->letra = new dropdownField('Tama&ntilde;o de letra', 'letra');
		$form->letra->options($rango);
		$form->letra->option('2',10);
		$form->letra->style='width:60px;';
		$form->letra->rule  = 'required|integer';
		$form->letra->group = 'Opciones';

		$form->formato = new dropdownField('Formato', 'formato');
		$form->formato->option('pdf','PDF');
		//$form->formato->option('prn','PRN');
		$form->formato->style='width:80px;';
		$form->formato->rule  = 'required|enum[pdf,prn]';
		$form->formato->group = 'Opciones';

		$form->instru = new containerField('instru','Dejar vacios los campos que no desea utilizar, la etiqueta <b id="ipag" style="cursor:pointer;color:navy">&lt;#pag#&gt;</b> se reemplazara por el n&uacute;mero de p&aacute;gina y <b id="ilpag" style="cursor:pointer;color:navy">&lt;#lpag#&gt;</b> por el n&uacute;mero de p&aacute;gina en letras.');
		$form->submit = new submitField('Generar','btn_submit');
		$form->submit->in='formato';
		$form->submit->group = 'Opciones';
		$form->build_form();


		if($form->on_success()){
			$desde= intval($form->desde->newValue);
			$hasta= intval($form->hasta->newValue);

			$indle= intval($form->letra->newValue);
			if(isset($rango[$indle])){
				$letra = $rango[$indle];
			}
			$diff = $hasta-$desde+1;

			if($diff>0){
				$esc= '"\'';
				$ei = (!empty($form->ei->newValue))? addcslashes($form->ei->newValue,$esc): null;
				$ec = (!empty($form->ec->newValue))? addcslashes($form->ec->newValue,$esc): null;
				$ed = (!empty($form->ed->newValue))? addcslashes($form->ed->newValue,$esc): null;
				$pi = (!empty($form->pi->newValue))? addcslashes($form->pi->newValue,$esc): null;
				$pc = (!empty($form->pc->newValue))? addcslashes($form->pc->newValue,$esc): null;
				$pd = (!empty($form->pd->newValue))? addcslashes($form->pd->newValue,$esc): null;

				$ei = (preg_match('//u', $ei))? utf8_encode($ei) :$ei;
				$ec = (preg_match('//u', $ec))? utf8_encode($ec) :$ec;
				$ed = (preg_match('//u', $ed))? utf8_encode($ed) :$ed;
				$pi = (preg_match('//u', $pi))? utf8_encode($pi) :$pi;
				$pc = (preg_match('//u', $pc))? utf8_encode($pc) :$pc;
				$pd = (preg_match('//u', $pd))? utf8_encode($pd) :$pd;

				$enca = '"'.implode('","',array($ei,$ec,$ed)).'"';
				$piso = '"'.implode('","',array($pi,$pc,$pd)).'"';

				if($form->formato->newValue=='pdf'){
					$cont='';
					for($i=0;$i<$diff;$i++){
						$PAGE_NUM  = $i+$desde;
						$LPAGE_NUM = ucfirst(trim(numletra_entero($PAGE_NUM)));

						$xei = str_replace("<#pag#>" ,$PAGE_NUM ,$ei);
						$xec = str_replace("<#pag#>" ,$PAGE_NUM ,$ec);
						$xed = str_replace("<#pag#>" ,$PAGE_NUM ,$ed);
						
						$xei = str_replace("<#lpag#>",$LPAGE_NUM,$xei);
						$xec = str_replace("<#lpag#>",$LPAGE_NUM,$xec);
						$xed = str_replace("<#lpag#>",$LPAGE_NUM,$xed);
						
						$xpi = str_replace("<#pag#>" ,$PAGE_NUM ,$pi);
						$xpc = str_replace("<#pag#>" ,$PAGE_NUM ,$pc);
						$xpd = str_replace("<#pag#>" ,$PAGE_NUM ,$pd);
						$xpi = str_replace("<#lpag#>",$LPAGE_NUM,$xpi);
						$xpc = str_replace("<#lpag#>",$LPAGE_NUM,$xpc);
						$xpd = str_replace("<#lpag#>",$LPAGE_NUM,$xpd);

						$cont.='
						<div style="height:700pt;font-size:'.$letra.'">
							<table style="width:100%;">
								<tr>
									<td align="left"  >'.$xei.'</td>
									<td align="center">'.$xec.'</td>
									<td align="right" >'.$xed.'</td>
								</tr>
							</table>
						</div>';
						$cont.='
						<div style="font-size:'.$letra.'">
							<table style="width:100%;text-align:center;">
								<tr>
									<td align="left"  >'.$xpi.'</td>
									<td align="center">'.$xpc.'</td>
									<td align="right" >'.$xpd.'</td>
								</tr>
							</table>
						</div>';
						if ($i < $diff-1)
						$cont.='<div style="page-break-before: always;"></div>';
					}



					$html='<!DOCTYPE html>
					<html>
					<body>
					<script type="text/php">
						if(isset($pdf)){
							$pdf->page_script(\'
							$PAGE_NUM=$PAGE_NUM+'.($desde-1).';
							$LPAGE_NUM=trim(numletra_entero($PAGE_NUM));

							$texto = array();
							$font  = Font_Metrics::get_font("verdana");
							$size  = '.$letra.'; //Tamanio del texto en los cuadros
							$color = array(0,0,0);
							$text_height = Font_Metrics::get_font_height($font, $size);
							$w     = $pdf->get_width();
							$h     = $pdf->get_height();
							$y     = $h - $text_height - 24;

							//***Inicio cuadro
							//**************VARIABLES MODIFICABLES***************
							$texto = array('.$enca.');
							$ptext = array('.$piso.');

							$cuadros = 0;   //Cantidad de cuadros (en caso de ser 0 calcula la cantidad)
							$margenh = 40;  //Distancia desde el borde derecho e izquierdo
							$margenv = $h;  //Distancia desde el borde inferior
							$alto    = 50;  //Altura de los cuadros
							$color   = array(0,0,0); //Color del marco
							$lcolor  = array(0,0,0); //Color de la letra
							////**************************************************

							$cuadro  = $pdf->open_object();

							$cuadros = ($cuadros>0) ? $cuadros : count($texto);
							$margenl = $margenv-$alto+$text_height+5;    //Margen de la letra desde el borde inferior
							$ancho   = intval(($w-2*$margenh)/$cuadros); //Ancho de cada cuadro
							for($i=0;$i<$cuadros;$i++){
								if(isset($texto[$i])){
									$texto[$i] = str_replace("<#pag#>" ,$PAGE_NUM ,$texto[$i]);
									$texto[$i] = str_replace("<#lpag#>",$LPAGE_NUM,$texto[$i]);
									$width = Font_Metrics::get_text_width($texto[$i],$font,$size);
									$pdf->text($margenh+$i*$ancho+intval($ancho/2)-intval($width/2), $h-$margenl, $texto[$i], $font, $size, $lcolor);
								}
							}

							$margenv = 80;
							$cuadros = ($cuadros>count($ptext)) ? $cuadros : count($ptext);
							$margenl = $margenv-$alto+$text_height+5;    //Margen de la letra desde el borde inferior
							$ancho   = intval(($w-2*$margenh)/$cuadros); //Ancho de cada cuadro
							for($i=0;$i<$cuadros;$i++){
								if(isset($texto[$i])){
									$ptext[$i] = str_replace("<#pag#>" ,$PAGE_NUM ,$ptext[$i]);
									$ptext[$i] = str_replace("<#lpag#>",$LPAGE_NUM,$ptext[$i]);
									$width = Font_Metrics::get_text_width($ptext[$i],$font,$size);
									$pdf->text($margenh+$i*$ancho+intval($ancho/2)-intval($width/2), $h-$margenl, $ptext[$i], $font, $size, $lcolor);
								}
							}
							// ***Fin del cuadro

							$pdf->close_object();
							$pdf->add_object($cuadro,"add");

							\');
						}
					</script>'.$cont.'
					</body>
					</html>';
//echo $html;
					$this->cidompdf->html2pdf($html,'foliador.pdf',true);

				}elseif($form->formato->newValue=='prn'){


				}
			}
		}

		//$data['script']="<script type='text/javascript'></script>";

		$data['content'] = $form->output;
		$data['head']    = $this->rapyd->get_head().script('jquery.pack.js').script('plugins/jquery.numeric.pack.js');
		$data['title']   = heading('Foliador');
		$this->load->view('view_ventanas', $data);
	}

	function chmayor($hasta){

		$desde=intval($this->input->post('desde'));
		$hasta=intval($hasta);
		if($hasta>$desde){
			return true;
		}else{
			$this->validation->set_message('chmayor', 'El campo "%s" debe ser mayor');
			return false;
		}
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'608','titulo'=>'Foliador','mensaje'=>'Generador de folios','panel'=>'GENERADOR','ejecutar'=>'/contabilidad/foliador','target'=>'popu','visible'=>'S','pertenece'=>'6','ancho'=>800,'alto'=>600));
	}

}
