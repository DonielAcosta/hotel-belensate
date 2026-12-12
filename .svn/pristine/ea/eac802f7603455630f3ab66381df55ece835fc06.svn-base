<?php

class C_portalasp extends Controller {

	function __construct()
	{
		parent::__construct();	
	}
	
	function index()
	{
		$this->load->library('rapyd');
		$this->load->model('m_portalasp');
		$resp=$this->m_portalasp->educa();
		$datos=array(
			"educa" => $resp['educa'],
			"prof" => $resp['prof']
		);
		$this->load->view('v_portalasp',$datos);
	}

	public function curriculum() {
		$cedula=$this->input->post('cedula'); $nomape=$this->input->post('nomape'); $nac=$this->input->post('nac');
		$dirr=$this->input->post('dirr'); $edu=$this->input->post('edu'); $prof=$this->input->post('prof');
		$emp=$this->input->post('emp'); $carg=$this->input->post('carg'); $dsd=$this->input->post('dsd');
		$hst=$this->input->post('hst'); $tar=$this->input->post('tar'); $emp2=$this->input->post('emp2'); $carg2=$this->input->post('carg2'); $dsd2=$this->input->post('dsd2');
		$hst2=$this->input->post('hst2'); $comp=$this->input->post('comp');
		$telf=$this->input->post('telf'); $mail=$this->input->post('correo'); $fech=$this->input->post('fech_ed');

		$bd=$this->db->query("INSERT INTO pasp (ci, nomape_p, telf_p, dirr_p, nac_p, mail_p, id_edu, id_prof, comp, fech_ed) 
		VALUES ('$cedula','$nomape','$telf', '$dirr','$nac','$mail', '$edu','$prof','$comp','$fech')");

		if ($bd>0) {
			$id=$this->db->query("SELECT MAX(id) id FROM pasp")->row_array();
			$this->db->query("INSERT INTO easp (id_p, emp_e, carg_e, tar_e, dsd_e, hst_e) VALUES ('".$id['id']."','$emp','$carg','$tar','$dsd','$hst')");
			$this->db->query("INSERT INTO easp (id_p, emp_e, carg_e, tar_e, dsd_e, hst_e) VALUES ('".$id['id']."','$emp2','$carg2','$tar','$dsd2','$hst2')");
			echo 1;
		}
		
	}

	public function soportes($cedula) {
		$conteo = count($_FILES["archivos"]["name"]);
		for ($i = 0; $i < $conteo; $i++) {
			$ubicacionTemporal = $_FILES["archivos"]["tmp_name"][$i];
			$nombreArchivo = $_FILES["archivos"]["name"][$i];
			$extension = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
			// Renombrar archivo
			$nuevoNombre = sprintf("%s_%d.%s", $nombreArchivo.'_'.$cedula, $i, $extension);
			//guardar table
			$bd=$this->db->query("SELECT id FROM pasp WHERE ci LIKE '%$cedula%'")->row(); $datos=array('id_p'=>$bd->id,'file'=>$nuevoNombre);
			$this->db->insert('fasp',$datos);
			// Mover del temporal al directorio actual
			mkdir('uploads/rhh/',0777);
			move_uploaded_file($ubicacionTemporal, 'uploads/rhh/'.$nuevoNombre);
		}

		echo json_encode(true);
	}

}
?>