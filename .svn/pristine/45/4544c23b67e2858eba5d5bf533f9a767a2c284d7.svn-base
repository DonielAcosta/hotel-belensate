<?php
/**
 * ProteoERP
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
 */
class Foliador extends Controller {

	function Foliador(){
		parent::Controller();
		$this->load->library('rapyd');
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

		$size=20;

		$form->desde = new inputField('Desde-Hasta', 'desde');
		$form->desde->rule='required|numeric|mayorcero';
		$form->desde->group='Numeraci&oacute;n';
		$form->desde->size=10;
		$form->desde->css_class = 'inputnum';
		$form->desde->autocomplete=false;
		$form->desde->append('-');

		$form->hasta = new inputField('Hasta', 'hasta');
		$form->hasta->rule='required|numeric|callback_chmayor|mayorcero';
		$form->hasta->group='Numeraci&oacute;n';
		$form->hasta->size=10;
		$form->hasta->in = 'desde';
		$form->hasta->css_class = 'inputnum';
		$form->hasta->autocomplete=false;

		$form->encab = new containerField('encab','');
		$form->encab->group='Encabezado de p&aacute;gina';
		$form->ei = new inputField('ei', 'ei'); $form->ei->size=$size; $form->ei->in='encab';
		$form->ec = new inputField('ec', 'ec'); $form->ec->size=$size; $form->ec->in='encab';
		$form->ed = new inputField('ed', 'ed'); $form->ed->size=$size; $form->ed->in='encab';

		$form->pie = new containerField('pie','');
		$form->pie->group='Pie de p&aacute;gina';
		$form->pi = new inputField('pi', 'pi'); $form->pi->size=$size; $form->pi->in='pie';
		$form->pc = new inputField('pc', 'pc'); $form->pc->size=$size; $form->pc->in='pie';
		$form->pd = new inputField('pd', 'pd'); $form->pd->size=$size; $form->pd->in='pie';

		$rango=range(6,24,2);
		$form->letra = new dropdownField('Tama&ntilde;o de letra', 'letra');
		$form->letra->options($rango);
		$form->letra->style='width:60px;';
		$form->letra->rule  = 'required|integer';
		$form->letra->group = 'Opciones';

		$form->formato = new dropdownField('Formato', 'formato');
		$form->formato->option('pdf','PDF');
		$form->formato->style='width:80px;';
		$form->formato->rule  = 'required|enum[pdf,prn]';
		$form->formato->group = 'Opciones';

		$form->instru = new containerField('instru','Dejar vacios los campos que no desea utilizar, la etiqueta <b id="ipag" style="cursor:pointer;color:navy">&lt;#pag#&gt;</b> se reemplazara por el n&uacute;mero de p&aacute;gina y <b id="ilpag" style="cursor:pointer;color:navy">&lt;#lpag#&gt;</b> por el n&uacute;mero de p&aacute;gina en letras.');
		$form->submit = new submitField('Generar','btn_submit');
		$form->submit->in='formato';
		$form->submit->group = 'Opciones';

		$form->build_form();

		if($form->on_success()){
			$desde = intval($form->desde->newValue);
			$hasta = intval($form->hasta->newValue);
			$indle = intval($form->letra->newValue);
			$letra = (isset($rango[$indle])) ? $rango[$indle] : 10;
			$diff  = $hasta - $desde;

			if($diff >= 0){
				$esc = '"\'';
				$ei = addcslashes($form->ei->newValue, $esc);
				$ec = addcslashes($form->ec->newValue, $esc);
				$ed = addcslashes($form->ed->newValue, $esc);
				$pi = addcslashes($form->pi->newValue, $esc);
				$pc = addcslashes($form->pc->newValue, $esc);
				$pd = addcslashes($form->pd->newValue, $esc);

				$enca = '"'.implode('","', array($ei, $ec, $ed)).'"';
				$piso = '"'.implode('","', array($pi, $pc, $pd)).'"';

				if($form->formato->newValue == 'pdf'){
					$this->load->plugin('numletra');
					$this->load->library('dompdf/cidompdf');
					
					$cont = '';
					for($i = 0; $i <= $diff; $i++){
						$cont .= '<div style="page-break-after: always; height:10px;">&nbsp;</div>';
					}

					$html = '<html><head><style>@page { margin: 0px; } body{font-family:Verdana;}</style></head><body>
					<script type="text/php">
						if (isset($pdf)) {
							$pdf->page_script(\'
								$P_VAL = $PAGE_NUM + '.($desde - 1).';
								$L_VAL = function_exists("numletra_entero") ? trim(numletra_entero($P_VAL)) : "FOLIO ".$P_VAL;
								
								$font = $fontMetrics->get_font("Verdana", "normal");
								$size = '.$letra.'; 
								$w = $pdf->get_width();
								$h = $pdf->get_height();
								$m = 40;

								$E = array('.$enca.');
								$P = array('.$piso.');

								// Dibujar Encabezado (Arriba)
								$colW = ($w - (2 * $m)) / 3;
								foreach($E as $i => $t) {
									if(!empty($t)) {
										$t = str_replace(["<#pag#>", "<#lpag#>"], [$P_VAL, $L_VAL], $t);
										$tw = $fontMetrics->get_text_width($t, $font, $size);
										$pdf->text($m + ($i * $colW) + ($colW / 2) - ($tw / 2), 35, $t, $font, $size);
									}
								}

								// Dibujar Pie (Abajo)
								foreach($P as $i => $t) {
									if(!empty($t)) {
										$t = str_replace(["<#pag#>", "<#lpag#>"], [$P_VAL, $L_VAL], $t);
										$tw = $fontMetrics->get_text_width($t, $font, $size);
										$pdf->text($m + ($i * $colW) + ($colW / 2) - ($tw / 2), $h - 45, $t, $font, $size);
									}
								}
							\');
						}
					</script>'.$cont.'</body></html>';

					$this->cidompdf->html2pdf($html, 'foliador.pdf', true);
				}
			}
		}

		$data['content'] = $form->output;
		$data['head']    = $this->rapyd->get_head().script('jquery.pack.js').script('plugins/jquery.numeric.pack.js');
		$data['title']   = heading('Foliador');
		$this->load->view('view_ventanas', $data);
	}

	function chmayor($hasta){
		$desde = intval($this->input->post('desde'));
		if(intval($hasta) >= $desde) return true;
		$this->validation->set_message('chmayor', 'El campo %s debe ser mayor');
		return false;
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'608','titulo'=>'Foliador','mensaje'=>'Generador de folios','panel'=>'GENERADOR','ejecutar'=>'/contabilidad/foliador','target'=>'popu','visible'=>'S','pertenece'=>'6','ancho'=>800,'alto'=>600));
	}
}
